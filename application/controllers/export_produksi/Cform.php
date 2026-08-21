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
    public $i_menu = '21204';

    public $FINISHING = '23';
    public $PENGESETAN = '08';
    public $PENGADAAN = '09';
    public $JAHIT = '10';
    public $PACKING = '12';
    public $CUTTING = '07';
    public $WARPING = '26';
    public $KNITTING = '29';
    public $GREY = '34';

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
            'title'         => "Export All " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $all_bagian,
            'all_role'      => $this->mmaster->get_all_role()
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        /** load template filter */
        $this->load->view('_template_filter_export', $data);
        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    public function export_laporan()
    {
        ini_set('memory_limit', -1);
        set_time_limit(300);

        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $i_bagian = $this->input->post('i_bagian');
        $i_supplier = $this->input->post('i_supplier');
        $i_type = $this->input->post('i_type');
        $laporan = $this->input->post('laporan');
        $i_status = decrypt_url($this->input->post('check'));
        $filter_packing = $this->input->post('filter_packing');
        $filter_cutting = $this->input->post('filter_cutting');
        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);
        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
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
        if ($laporan == 'exp_mutasi') {
            $param_excel = [
                'abjad' => $abjad,
                'satu' => $satu,
                'dua' => $dua,
                'tiga' => $tiga,
                'lima' => $lima,
                'sharedStyle1' => $sharedStyle1,
                'sharedStyle2' => $sharedStyle2,
                'sharedStyle3' => $sharedStyle3
            ];

            $list_bagian_unit_jahit = $this->mmaster->list_bagian_unit_jahit;
            $list_bagian_unit_packing = $this->mmaster->list_bagian_unit_packing;
            $list_bagian_unit_cutting = $this->mmaster->list_bagian_unit_cutting;

            switch (true) {
                case in_array($i_bagian, /* ['PACK01', 'UP001', 'PCK001', 'PCK002', 'JHB01'] */ $list_bagian_unit_packing):
                    $nama_file = $this->set_spreadsheet_mutasi_packing(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel,
                        $filter_packing,
                        $filter_cutting
                    );
                    break;

                case in_array($i_bagian, $this->get_list_i_bagian($this->PENGESETAN)):
                    $nama_file = $this->set_spreadsheet_mutasi_pengesetan(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel
                    );
                    break;

                case in_array($i_bagian, $this->get_list_i_bagian($this->PENGADAAN)):
                    $nama_file = $this->set_spreadsheet_mutasi_pengadaan(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel
                    );
                    break;

                case in_array($i_bagian, $this->get_list_i_bagian($this->FINISHING)):
                    $nama_file = $this->set_spreadsheet_mutasi_finishing(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel
                    );
                    break;

                case in_array($i_bagian, $list_bagian_unit_jahit):
                    $nama_file = $this->set_spreadsheet_mutasi_unit_jahit(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel
                    );
                    break;

                case in_array($i_bagian, $this->get_list_i_bagian($this->WARPING));
                    $nama_file = $this->set_spreadsheet_mutasi_warping(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel
                    );
                    break;

                case in_array($i_bagian, $this->get_list_i_bagian($this->KNITTING));
                    $nama_file = $this->set_spreadsheet_mutasi_knitting(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel
                    );
                    break;

                case in_array($i_bagian, $this->get_list_i_bagian($this->GREY));
                    $nama_file = $this->set_spreadsheet_mutasi_grey(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel
                    );
                    break;

                case in_array($i_bagian, /* $this->get_list_i_bagian($this->CUTTING) */ $list_bagian_unit_cutting);
                    $nama_file = $this->set_spreadsheet_mutasi_cutting(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel,
                        $filter_packing,
                        $filter_cutting
                    );
                    break;

                default:
                    $nama_file = 'data_tidak_ditemukan';
                    break;
            }
        } else if ($laporan == 'exp_mutasi_makloon') {
            $param_excel = [
                'abjad' => $abjad,
                'satu' => $satu,
                'dua' => $dua,
                'tiga' => $tiga,
                'lima' => $lima,
                'sharedStyle1' => $sharedStyle1,
                'sharedStyle2' => $sharedStyle2,
                'sharedStyle3' => $sharedStyle3
            ];

            $list_bagian_unit_jahit = $this->mmaster->list_bagian_unit_jahit;
            $list_bagian_unit_packing = $this->mmaster->list_bagian_unit_packing;
            $list_bagian_unit_cutting = $this->mmaster->list_bagian_unit_cutting;

            switch (true) {
                case $i_type == $this->JAHIT:
                    $nama_file = $this->set_spreadsheet_mutasi_makloon_jahit(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel,
                        $filter_packing,
                        $filter_cutting,
                        $i_supplier,
                        $i_type
                    );
                    break;

                case $i_type == $this->PACKING:
                    $nama_file = $this->set_spreadsheet_mutasi_makloon_packing(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel,
                        $filter_packing,
                        $filter_cutting,
                        $i_supplier,
                        $i_type
                    );
                    break;

                case $i_type == $this->GREY:
                    $nama_file = $this->set_spreadsheet_mutasi_makloon_grey(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel,
                        $filter_packing,
                        $filter_cutting,
                        $i_supplier,
                        $i_type
                    );
                    break;

                case $i_type == $this->PENGESETAN:
                    $nama_file = $this->set_spreadsheet_mutasi_makloon_pengesetan(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel,
                        $filter_packing,
                        $filter_cutting,
                        $i_supplier,
                        $i_type
                    );
                    break;

                case $i_type == $this->FINISHING:
                    $nama_file = $this->set_spreadsheet_mutasi_makloon_finishing(
                        $spreadsheet,
                        $date_from,
                        $date_to,
                        $i_periode,
                        $d_jangka_awal,
                        $d_jangka_akhir,
                        $dfrom,
                        $dto,
                        $i_bagian,
                        $i_status,
                        $laporan,
                        $param_excel,
                        $filter_packing,
                        $filter_cutting,
                        $i_supplier,
                        $i_type
                    );
                    break;

                default:
                    $nama_file = 'data_tidak_ditemukan';
                    break;
            }
        } else if ($laporan == 'exp_mutasi_material') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI AKSESORIS")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Packing');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
            $h = 5;
            $header = [
                'No',
                'Kode',
                'Nama Barang',
                'Saldo Awal',
                'Masuk',
                'Masuk Returan',
                'Keluar',
                'Keluar Ke Gudang Acc',
                'Keluar Dari Returan',
                'Saldo Akhir',
                'SO',
                'Selisih',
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
                        $row->i_material,
                        $row->e_material_name,
                        $row->n_saldo_awal,
                        $row->n_masuk_1,
                        $row->n_masuk_2,
                        $row->n_keluar_1,
                        $row->n_keluar_2,
                        $row->n_keluar_3,
                        $row->n_saldo_akhir,
                        $row->n_so,
                        $row->n_saldo_akhir,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j - 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[2] . $y);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
            for ($t = 3; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Mutasi-Material" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_transaction') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRANSAKSI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting);

            $i_type = $this->mmaster->get_row_bagian($this->id_company, $i_bagian, 'i_type');
            $report_type_product = [$this->FINISHING, $this->PACKING, $this->JAHIT];
            $report_type_material = [$this->CUTTING, $this->PENGESETAN, $this->GREY, $this->WARPING, $this->KNITTING];
            $report_type = 'product';
            if (in_array($i_type, $report_type_product)) {
                $report_type = 'product';
            }
            if (in_array($i_type, $report_type_material)) {
                $report_type = 'material';
            }

            /** override by pengadaan */
            if ($i_type == $this->PENGADAAN) {
                return $this->export_laporan_pengadaan();
            }

            /** override by pengesetan */
            if ($i_type == $this->PENGESETAN) {
                return $this->export_laporan_pengesetan();
            }

            /** override by finishing */
            if ($i_type == $this->FINISHING) {
                return $this->export_laporan_finishing();
            }

            /** override by cutting */
            if ($i_bagian == 'CUT00') {
                return $this->export_laporan_cutting();
            }

            /** override by knitting */
            if ($i_type == $this->KNITTING) {
                return $this->export_laporan_knitting();
            }

            if ($i_bagian == 'UJ000') {
                $report_type = 'product';
            }

            if ($report_type == 'product') {
                $header = [
                    'No',
                    'IN/OUT',
                    'Bagian',
                    'No. Dokumen',
                    'Tgl. Dokumen',
                    'No. Referensi',
                    'No. SJ Supplier',
                    'Tgl SJ Supplier',
                    'Pengirim / Penerima',
                    'Jenis Barang',
                    'Keterangan',
                    'Kode Barang',
                    'Nama Barang',
                    'Warna',
                    'Size',
                    'keterangan (Item)',
                    'Quantity',
                    'Satuan',
                    'Alasan (Retur)'
                ];
            }

            if ($report_type == 'material') {
                $header = [
                    'No',
                    'Perusahaan',
                    'IN/OUT',
                    'Bagian',
                    'No. Dokumen',
                    'Tgl. Dokumen',
                    'No. Referensi',
                    'No. SJ Supplier',
                    'Tgl SJ Supplier',
                    'Pengirim / Penerima',
                    'Jenis Barang',
                    'Kode Material',
                    'Nama Material',
                    'keterangan (Item)',
                    'Quantity',
                    'Satuan'
                ];
            }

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
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;

                    if ($report_type == 'product') {
                        $isi = [
                            $no,
                            $row->jenis_transaksi,
                            $row->e_bagian_name,
                            $row->i_document,
                            $row->d_document,
                            $row->i_referensi,
                            $row->i_sj_supplier,
                            $row->d_sj_supplier,
                            $row->bagian_tujuan,
                            @$row->e_jenis_name,
                            $row->e_remark,
                            $row->i_product_base,
                            $row->e_product_basename,
                            $row->e_color_name,
                            $row->e_size_name,
                            $row->e_remark_item,
                            $row->n_quantity,
                            $row->e_satuan_name,
                            @$row->e_alasan_name
                        ];
                    }

                    if ($report_type == 'material') {
                        $isi = [
                            $no,
                            $row->company,
                            $row->jenis_transaksi,
                            $row->e_bagian_name,
                            $row->i_document,
                            $row->d_document,
                            $row->i_referensi,
                            $row->i_sj_supplier,
                            $row->i_sj_supplier,
                            $row->bagian_tujuan,
                            $row->e_jenis_name,
                            $row->i_material,
                            $row->e_material_name,
                            $row->e_remark_item,
                            $row->n_quantity,
                            $row->e_satuan_name
                        ];
                    }

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $nama_file = "Transaksi_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_transaction_makloon') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRANSAKSI MAKLOON")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting, $i_supplier, $i_type);

            $header = [
                'No',
                'IN/OUT',
                'Bagian',
                'No. Dokumen',
                'Tgl. Dokumen',
                'No. OM',
                'No. Referensi',
                'No. SJ Supplier',
                'Tgl SJ Supplier',
                'Pengirim / Penerima',
                'Jenis Barang',
                'Keterangan',
                'Kode Barang',
                'Nama Barang',
                'Warna',
                'Size',
                'keterangan (Item)',
                'Quantity',
                'Qty Tolerance/Susut',
                'Qty Roll',
                'Satuan',
                'Alasan (Retur)'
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
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;

                    $isi = [
                        $no,
                        $row->jenis_transaksi,
                        $row->e_bagian_name,
                        $row->i_document,
                        $row->d_document,
                        $row->i_document_om,
                        $row->i_referensi,
                        $row->i_sj_supplier,
                        $row->d_sj_supplier,
                        $row->bagian_tujuan,
                        @$row->e_jenis_name,
                        $row->e_remark,
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->e_color_name,
                        $row->e_size_name,
                        $row->e_remark_item,
                        $row->n_quantity,
                        $row->n_quantity_tolerance_susut,
                        $row->n_quantity_roll,
                        $row->e_satuan_name,
                        @$row->e_alasan_name
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $nama_file = "Transaksi_Makloon_" . $i_supplier . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_tracing') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRACING")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Tracing');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
            $h = 5;
            $header = [
                'No',
                'Kode Barang',
                'Nama Barang',
                'Kategori Penjualan',
                'Kategori Produk',
                'Sub Kategori Produk',
                'Brand',
                'FC Distributor',
                'FC Produksi',
                'Uraian FC Jahit',
                'Posisi Pengesetan',
                'Posisi Pengadaan',
                'Posisi Unit Jahit',
                'Posisi Finishing',
                'Posisi Packing',
                'Posisi Gudang Jadi',
                'Sisa Forecast',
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
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->e_color_name,
                        $row->e_status_produksi,
                        $row->e_type_name,
                        $row->e_brand_name,
                        $row->n_fc_distributor,
                        $row->n_fc_produksi,
                        $row->n_uraian_fc_jahit,
                        $row->n_posisi_pengesetan,
                        $row->n_posisi_pengadaan,
                        $row->n_posisi_unit_jahit,
                        $row->n_posisi_finishing,
                        $row->n_posisi_packing,
                        $row->n_posisi_gudang_jadi,
                        $row->n_sisa_forecast,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[2] . $y);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
            for ($t = 3; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Tracing" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_produksi_unit') {

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PRODUKSI & UNIT")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Produksi & Unit');

            $data = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);

            /** SHEET 1 */
            /** TABEL 1 */
            $h = 5;
            $header = [
                'No',
                'Nama Unit',
                'Saldo Awal',
                'A. FC Jahit (Pabrikan)',
                'B. FC Jahit (Unit)',
                'C1. Kirim Bahan Baku (Awal)',
                'C2. Terima Retur BB (Untuk Dilengkapi)',
                'C3. Kirim Retur BB (Sudah Dilengkapi)',
                'C4. Kirim Bahan Baku Final',
                'D. Terima Hasil Jahit',
                'X. Kirim Retur (Untuk Diperbaiki)',
                'Y. Terima Retur (Hasil Perbaikan)',
                '% Uraian FC Jahit vs FC Jahit',
                '% Kirim Bahan Baku (Final) vs Uraian FC Jahit',
                '% Terima Barang Jadi',
                '% Retur vs Terima Barang Jadi',
                'F Saldo Akhir Unit',
            ];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = 6;
            $x = 6;
            $no = 0;

            if ($data['sheet1_query1']->num_rows() > 0) {
                foreach ($data['sheet1_query1']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->nama_unit,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header) - 1] . $y);
            /** TABEL 1 */


            /** TABEL 2 */
            $h = $y + 3;

            $header = [
                'No',
                'Nama Unit',
                'Saldo Awal',
                'A. FC Jahit (Pabrikan)',
                'B. FC Jahit (Unit)',
                'C1. Kirim Bahan Baku (Awal)',
                'C2. Terima Retur BB (Untuk Dilengkapi)',
                'C3. Kirim Retur BB (Sudah Dilengkapi)',
                'C4. Kirim Bahan Baku Final',
                'D. Terima Hasil Jahit',
                'X. Kirim Retur (Untuk Diperbaiki)',
                'Y. Terima Retur (Hasil Perbaikan)',
                '% Uraian FC Jahit vs FC Jahit',
                '% Kirim Bahan Baku (Final) vs Uraian FC Jahit',
                '% Terima Barang Jadi',
                '% Retur vs Terima Barang Jadi',
                'F Saldo Akhir Unit',
            ];

            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = $h + 1;
            $no = 0;

            if ($data['sheet1_query2']->num_rows() > 0) {
                foreach ($data['sheet1_query2']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->nama_unit,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header) - 1] . $y);
            /** TABEL 2 */

            /** TABEL 3 */
            $h = $y + 3;

            $header = [
                'No',
                'Kategori Penjualan',
                'Saldo Awal',
                'A. FC Jahit (Pabrikan)',
                'B. FC Jahit (Unit)',
                'C1. Kirim Bahan Baku (Awal)',
                'C2. Terima Retur BB (Untuk Dilengkapi)',
                'C3. Kirim Retur BB (Sudah Dilengkapi)',
                'C4. Kirim Bahan Baku Final',
                'D. Terima Hasil Jahit',
                'X. Kirim Retur (Untuk Diperbaiki)',
                'Y. Terima Retur (Hasil Perbaikan)',
                '% Uraian FC Jahit vs FC Jahit',
                '% Kirim Bahan Baku (Final) vs Uraian FC Jahit',
                '% Terima Barang Jadi',
                '% Retur vs Terima Barang Jadi',
                'F Saldo Akhir Unit',
            ];

            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = $h + 1;
            $no = 0;

            if ($data['sheet1_query3']->num_rows() > 0) {
                foreach ($data['sheet1_query3']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->penjualan,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header) - 1] . $y);
            /** TABEL 3 */

            /** TABEL 4 */
            $h = $y + 3;

            $header = [
                'No',
                'Kategori Produk',
                'Saldo Awal',
                'A. FC Jahit (Pabrikan)',
                'B. FC Jahit (Unit)',
                'C1. Kirim Bahan Baku (Awal)',
                'C2. Terima Retur BB (Untuk Dilengkapi)',
                'C3. Kirim Retur BB (Sudah Dilengkapi)',
                'C4. Kirim Bahan Baku Final',
                'D. Terima Hasil Jahit',
                'X. Kirim Retur (Untuk Diperbaiki)',
                'Y. Terima Retur (Hasil Perbaikan)',
                '% Uraian FC Jahit vs FC Jahit',
                '% Kirim Bahan Baku (Final) vs Uraian FC Jahit',
                '% Terima Barang Jadi',
                '% Retur vs Terima Barang Jadi',
                'F Saldo Akhir Unit',
            ];

            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = $h + 1;
            $no = 0;

            if ($data['sheet1_query4']->num_rows() > 0) {
                foreach ($data['sheet1_query4']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->kategori,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header) - 1] . $y);
            /** TABEL 4 */

            /** TABEL 5 */
            $h = $y + 3;

            $header = [
                'No',
                'Nama Produk',
                'Saldo Awal',
                'A. FC Jahit (Pabrikan)',
                'B. FC Jahit (Unit)',
                'C1. Kirim Bahan Baku (Awal)',
                'C2. Terima Retur BB (Untuk Dilengkapi)',
                'C3. Kirim Retur BB (Sudah Dilengkapi)',
                'C4. Kirim Bahan Baku Final',
                'D. Terima Hasil Jahit',
                'X. Kirim Retur (Untuk Diperbaiki)',
                'Y. Terima Retur (Hasil Perbaikan)',
                '% Uraian FC Jahit vs FC Jahit',
                '% Kirim Bahan Baku (Final) vs Uraian FC Jahit',
                '% Terima Barang Jadi',
                '% Retur vs Terima Barang Jadi',
                'F Saldo Akhir Unit',
            ];

            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = $h + 1;
            $no = 0;

            if ($data['sheet1_query5']->num_rows() > 0) {
                foreach ($data['sheet1_query5']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->nama_product,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header) - 1] . $y);
            /** TABEL 5 */

            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[0])->setWidth(5);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . '6:' . $abjad[0] . $y)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . '6:' . $abjad[0] . $y)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            /** SHEET 1 */


            /** SHEET 2 */
            /** TABEL 1 */
            $sheet2 = $spreadsheet->createSheet();
            $spreadsheet->setActiveSheetIndex(1);
            $sheet2->setTitle('Data & Analisa');
            $sheet2->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PRODUKSI & UNIT (FINISHING)")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");


            $h = 5;
            $header2 = [
                'No',
                'Brand',
                'Fc Jan',
                'Op Feb',
                'Do Jan',
                'Pend Jan',
                'Stok Gudang Jadi Jan',
                'Stok Gudang (Kp) Jan',
                'Stok Packing Jan',
                'Stok Qc/Wip Jan',
                'Stok Jahit Jan',
                'Stok Pengadaan Jan',
                'Stok Qc Setting',
                'Total Stok Sup Jan',
                '% Do Vs Target',
                '% Op Vs Fc',
                '% Do Vs Fc',
                '% Do Vs Op',
            ];

            for ($i = 0; $i < count($header2); $i++) {
                $sheet2->setCellValue($abjad[$i] . $h, $header2[$i]);
            }
            $sheet2->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header2) - 1] . $lima);
            $sheet2->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header2) - 1] . $satu);
            $sheet2->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header2) - 1] . $dua);
            $sheet2->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header2) - 1] . $tiga);

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h);
            $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = 6;
            $x = 6;
            $no = 0;

            if ($data['sheet2_query1']->num_rows() > 0) {
                foreach ($data['sheet2_query1']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->x,
                        99,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $sheet2->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $sheet2->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $sheet2->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header2); $t++) {
                $sheet2->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header2) - 1] . $y);
            /** TABEL 1 */


            /** TABEL 2 */
            $h = $y + 3;

            $header2 = [
                'No',
                'Kategori Penjualan',
                'Fc Jan',
                'Op Feb',
                'Do Jan',
                'Pend Jan',
                'Stok Gudang Jadi Jan',
                'Stok Gudang (Kp) Jan',
                'Stok Packing Jan',
                'Stok Qc/Wip Jan',
                'Stok Jahit Jan',
                'Stok Pengadaan Jan',
                'Stok Qc Setting',
                'Total Stok Sup Jan',
                '% Do Vs Target',
                '% Op Vs Fc',
                '% Do Vs Fc',
                '% Do Vs Op',
            ];

            for ($i = 0; $i < count($header2); $i++) {
                $sheet2->setCellValue($abjad[$i] . $h, $header2[$i]);
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h);
            $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = $h + 1;
            $no = 0;

            if ($data['sheet2_query2']->num_rows() > 0) {
                foreach ($data['sheet2_query2']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->x,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $sheet2->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $sheet2->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $sheet2->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header2); $t++) {
                $sheet2->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header2) - 1] . $y);
            /** TABEL 2 */


            /** TABEL 3 */
            $h = $y + 3;

            $header2 = [
                'No',
                'Kategori Barang',
                'Fc Jan',
                'Op Feb',
                'Do Jan',
                'Pend Jan',
                'Stok Gudang Jadi Jan',
                'Stok Gudang (Kp) Jan',
                'Stok Packing Jan',
                'Stok Qc/Wip Jan',
                'Stok Jahit Jan',
                'Stok Pengadaan Jan',
                'Stok Qc Setting',
                'Total Stok Sup Jan',
                '% Do Vs Target',
                '% Op Vs Fc',
                '% Do Vs Fc',
                '% Do Vs Op',
            ];

            for ($i = 0; $i < count($header2); $i++) {
                $sheet2->setCellValue($abjad[$i] . $h, $header2[$i]);
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h);
            $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = $h + 1;
            $no = 0;

            if ($data['sheet2_query3']->num_rows() > 0) {
                foreach ($data['sheet2_query3']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->x,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $sheet2->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $sheet2->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $sheet2->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header2); $t++) {
                $sheet2->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header2) - 1] . $y);
            /** TABEL 3 */

            /** TABEL 4 */
            $h = $y + 3;

            $header2 = [
                'No',
                'Series Barang',
                'Fc Jan',
                'Op Feb',
                'Do Jan',
                'Pend Jan',
                'Stok Gudang Jadi Jan',
                'Stok Gudang (Kp) Jan',
                'Stok Packing Jan',
                'Stok Qc/Wip Jan',
                'Stok Jahit Jan',
                'Stok Pengadaan Jan',
                'Stok Qc Setting',
                'Total Stok Sup Jan',
                '% Do Vs Target',
                '% Op Vs Fc',
                '% Do Vs Fc',
                '% Do Vs Op',
            ];

            for ($i = 0; $i < count($header2); $i++) {
                $sheet2->setCellValue($abjad[$i] . $h, $header2[$i]);
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h);
            $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = $h + 1;
            $no = 0;

            if ($data['sheet2_query4']->num_rows() > 0) {
                foreach ($data['sheet2_query4']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->x,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $sheet2->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $sheet2->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $sheet2->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header2); $t++) {
                $sheet2->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header2) - 1] . $y);
            /** TABEL 4 */

            /** TABEL 5 */
            $h = $y + 3;

            $header2 = [
                'No',
                'Series Barang',
                'Fc Jan',
                'Op Feb',
                'Do Jan',
                'Pend Jan',
                'Stok Gudang Jadi Jan',
                'Stok Gudang (Kp) Jan',
                'Stok Packing Jan',
                'Stok Qc/Wip Jan',
                'Stok Jahit Jan',
                'Stok Pengadaan Jan',
                'Stok Qc Setting',
                'Total Stok Sup Jan',
                '% Do Vs Target',
                '% Op Vs Fc',
                '% Do Vs Fc',
                '% Do Vs Op',
            ];

            for ($i = 0; $i < count($header2); $i++) {
                $sheet2->setCellValue($abjad[$i] . $h, $header2[$i]);
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h);
            $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = $h + 1;
            $no = 0;

            if ($data['sheet2_query5']->num_rows() > 0) {
                foreach ($data['sheet2_query5']->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->x,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $sheet2->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $sheet2->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                    }
                    $j++;
                }
            }

            $y = $j;
            $sheet2->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header2); $t++) {
                $sheet2->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[1] . $y);
            $sheet2->duplicateStyle($sharedStyle2, $abjad[2] . $y . ":" . $abjad[count($header2) - 1] . $y);
            /** TABEL 5 */
            $sheet2->getColumnDimension($abjad[0])->setWidth(5);
            $sheet2->getStyle($abjad[0] . '6:' . $abjad[0] . $y)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet2->getStyle($abjad[0] . '6:' . $abjad[0] . $y)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            /** SHEET 2 */


            /** End Sheet */
            $nama_file = "Mutasi-Produksi-Unit" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_mutasi_stok_pg_gdjd') {

            $periode_from = date("F Y", strtotime($dfrom));
            $periode_to = date("F Y", strtotime($dto));


            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI STOK PENGADAAN - GUDANG JADI")
                ->setCellValue("A3", "Periode : $periode_from s/d $periode_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan');
            $spreadsheet->getActiveSheet()->freezePane('A8');
            $spreadsheet->getActiveSheet()->freezePane('G8');


            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[5] . $tiga);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[5] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[5] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[5] . $tiga);

            $dfrom = date("Ym", strtotime($dfrom));
            $dto = date("Ym", strtotime($dto));

            $data = $this->mmaster->data_exp_mutasi_stok_pg_gdjd($dfrom, $dto);
            $grouped = [];
            foreach ($data->result() as $row) {
                $grouped[$row->i_periode][] = $row;
            }

            $rowHeader = 6;
            $jarakKolom = 1;
            $startColIndex = 0;

            $types = ['Pengadaan', 'Unit Jahit', 'Finishing', 'Unit Packing', 'Gudang Jadi'];

            foreach ($grouped as $periode => $rows) {
                // Set kolom awal setiap periode
                $col = $startColIndex;
                $sheet = $spreadsheet->getActiveSheet();

                // Judul tabel setiap Periode
                $judulCell = $abjad[$col] . ($rowHeader - 1);
                $sheet->setCellValue($judulCell, "Mutasi Stok Bulan " . $rows[0]->e_periode);

                $header = ['No', 'Kode Barang', 'Nama Barang', 'Warna', 'Size', 'Satuan'];
                if ($startColIndex == 0) {
                    foreach ($header as $i => $text) {
                        $sheet->setCellValue($abjad[$col + $i] . $rowHeader, $text);
                        $sheet->mergeCells($abjad[$col + $i] . $rowHeader . ':' . $abjad[$col + $i] . ($rowHeader + 1)); // Merge baris 6-7
                    }
                    $currentCol = $col + count($header);
                } else {
                    $currentCol = $col;
                }


                // Header dinamis berdasarkan tipe: Pengadaan, Unit Jahit, dst.
                foreach ($types as $type) {
                    // Set Judul Kolom  lalu merge untuk sub header Saldo Awal, Masuk, Keluar, Saldo Akhir
                    $sheet->setCellValue($abjad[$currentCol] . $rowHeader, $type); // G6

                    $sheet->mergeCells($abjad[$currentCol] . $rowHeader . ':' . $abjad[$currentCol + 3] . $rowHeader); // G6 - J6

                    // sub header (baris ke-7)
                    $sheet->setCellValue($abjad[$currentCol] . ($rowHeader + 1), 'Saldo Awal'); // G7
                    $sheet->setCellValue($abjad[$currentCol + 1] . ($rowHeader + 1), 'Masuk'); // H7
                    $sheet->setCellValue($abjad[$currentCol + 2] . ($rowHeader + 1), 'Keluar'); // I7
                    $sheet->setCellValue($abjad[$currentCol + 3] . ($rowHeader + 1), 'Saldo Akhir'); // J7

                    // kolom berikutnya
                    $currentCol += 4; // 10 (J)
                }

                // style untuk seluruh header tabel (baris 6 dan 7)
                $rangeHeader = $abjad[$col] . $rowHeader . ':' . $abjad[$currentCol - 1] . ($rowHeader + 1);
                $sheet->duplicateStyle($sharedStyle3, $rangeHeader);

                // Mulai menulis data dari baris setelah header (baris ke-8)
                $rowExcel = $rowHeader + 2;
                $no = 1;
                foreach ($rows as $row) {
                    $currentCol = $col;

                    // Data utama produk (kolom statis)
                    if ($startColIndex == 0) {
                        // Tulis kolom statis hanya di tabel pertama
                        $data = [
                            $no++,
                            $row->i_product_base,
                            $row->e_product_basename,
                            $row->e_color_name,
                            $row->e_size_name,
                            $row->i_satuan_code,
                        ];
                        foreach ($data as $val) {
                            $sheet->setCellValue($abjad[$currentCol++] . $rowExcel, $val);
                        }
                    }

                    // Decode data_by_type_periode (JSON ke array of object)
                    $dataType = json_decode($row->data_by_type_periode);

                    // Loop per type dan cari datanya
                    foreach ($types as $typeName) {
                        $typeData = null;
                        foreach ($dataType as $item) {
                            if ($item->e_type_name == $typeName) {
                                $typeData = $item;
                                break;
                            }
                        }

                        // Tulis saldo awal, masuk, keluar, saldo akhir
                        $sheet->setCellValue($abjad[$currentCol++] . $rowExcel, $typeData->awal);
                        $sheet->setCellValue($abjad[$currentCol++] . $rowExcel, $typeData->masuk);
                        $sheet->setCellValue($abjad[$currentCol++] . $rowExcel, $typeData->keluar);
                        $sheet->setCellValue($abjad[$currentCol++] . $rowExcel, $typeData->akhir);
                    }

                    // Geser ke baris selanjutnya
                    $rowExcel++;
                }

                $sheet->duplicateStyle($sharedStyle2, $abjad[$startColIndex] . ($rowHeader + 2) . ':' . $abjad[$currentCol - 1] . ($rowExcel - 1));

                // Tambah jarak kolom antar periode
                $startColIndex = $currentCol + $jarakKolom;
            }
            $sheet->getColumnDimension($abjad[0])->setWidth(4);
            $rangeAutoFilter = $abjad[0] . ($rowHeader + 1) . ':' . $abjad[$currentCol - 1] . ($rowHeader + 1);
            $sheet->setAutoFilter($rangeAutoFilter);

            $nama_file = "Mutasi-Produksi-Unit" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_ppic') {

            $query = $this->mmaster->data_exp_ppic_export($dfrom, $dto, $d_jangka_awal, $d_jangka_akhir, $i_periode);

            /** SHEET 1 MONTHLY */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PPIC MONTHLY")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Monthly');

            $h = 5;
            $header = [
                'No',
                'Periode',
                'Forecast Produksi',
                'Saldo Awal Unit',
                'STB Pengadaan',
                'Terima Retur Dari Pabrikan',
                'Dari Finishing Ke Unit Jahit',
                'Penerimaan Finishing',
                'Sisa Stok Unit',
                'Adjustment',
                '% Kirim Bahan Baku vs FC Produksi',
                '% Terima Barang Jadi vs Kirim Bahan Baku'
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

            $total_c4 = 0;
            $total_fc = 0;
            $total_d = 0;
            $total_adjusment = 0;
            
            if ($query['data_monthly']->num_rows() > 0) {
                foreach ($query['data_monthly']->result() as $row) {

                    $total_d += $row->d;
                    $total_c4 += $row->c4;
                    $total_fc += $row->fc;
                    $total_adjusment += $row->n_adjustment;

                    $no++;
                    $isi = [
                        $no,
                        $row->periode,
                        $row->fc,
                        $row->sawal,
                        $row->c1,
                        $row->c2,
                        $row->c3,
                        $row->d,
                        $row->sahir,
                        $row->n_adjustment,
                        $row->c4_fc,
                        $row->d_c4
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }

                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "TOTAL");

            for ($t = 2; $t < count($header) - 2; $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

            // var_dump(($total_c4 / $total_fc) * 100); die;

            $spreadsheet->getActiveSheet()->getStyle($abjad[10] . $x . ':' . $abjad[11] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            $spreadsheet->getActiveSheet()->getStyle($abjad[2] . $x . ':' . $abjad[9] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[10] . $y, ($total_c4 / $total_fc)); // hitung persen
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[11] . $y, ($total_d / $total_c4)); // hitung persen
            
            /** END SHEET 1 MONTHLY */

            /** SHEET 2 UNIT */

            $sheet2 = $spreadsheet->createSheet();
            $spreadsheet->setActiveSheetIndex(1);

            $sheet2->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PPIC PER UNIT")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $sheet2->setTitle('Unit');

            $h = 5;
            $sheet2_header = [
                'No',
                'Nama Unit',
                'Saldo Awal Unit',
                //'FC Produksi Pabrikan',
                'Uraian FC Jahit',
                'C1 Kirim Bahan Baku Awal',
                'C2 Terima Retur BB',
                'C3 Kirim Retur BB',
                'C4 Kirim Bahan Baku',
                'D Terima Barang Jadi',
                'X Kirim Retur Untuk Diperbaiki',
                'Y Terima Retur (Hasil Perbaikan)',
                'Adjustment',
                //'% Uraian Jahit vs FC Produksi',
                '% Kirim Bahan Baku vs Uraian FC Jahit',
                '% Realisasi Hasil Jahit',
                '% Retur vs Realisasi',
                'F Saldo Akhir Unit'
            ];

            for ($i = 0; $i < count($sheet2_header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $sheet2_header[$i]);
            }

            $sheet2->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($sheet2_header) - 1] . $lima);
            $sheet2->mergeCells($abjad[0] . $satu . ":" . $abjad[count($sheet2_header) - 1] . $satu);
            $sheet2->mergeCells($abjad[0] . $dua . ":" . $abjad[count($sheet2_header) - 1] . $dua);
            $sheet2->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($sheet2_header) - 1] . $tiga);
            $sheet2->freezePane($abjad[0] . ($h + 1));
            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($sheet2_header) - 1] . $h);
            $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($sheet2_header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($sheet2_header) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = 6;
            $x = 6;
            $no = 0;

            $total_e = 0;
            $total_a = 0;
            $total_b = 0;
            $total_c1 = 0;
            $total_c2 = 0;
            $total_c3 = 0;
            $total_c4 = 0;
            $total_d = 0;
            $total_x = 0;
            $total_y = 0;
            $total_adjusment = 0;
            $total_saldo_akhir = 0;

            if ($query['data_unit']->num_rows() > 0) {
                foreach ($query['data_unit']->result() as $row) {

                    $total_e += $row->sawal;
                    $total_a += $row->fc;
                    $total_b += $row->urai;
                    $total_c1 += $row->c1;
                    $total_c2 += $row->c2;
                    $total_c3 += $row->c3;
                    $total_c4 += $row->c4;
                    $total_d += $row->d;
                    $total_x += $row->x;
                    $total_y += $row->y;
                    $total_adjusment += $row->n_adjustment;
                    $total_saldo_akhir += $row->sahir;

                    $no++;
                    $isi = [
                        $no,
                        $row->type_ppic,
                        $row->sawal,
                        //$row->fc,
                        $row->urai,
                        $row->c1,
                        $row->c2,
                        $row->c3,
                        $row->c4,
                        $row->d,
                        $row->x,
                        $row->y,
                        $row->n_adjustment,
                        //$row->fc_urai,
                        $row->c4_urai,
                        $row->d_c4,
                        $row->x_d,
                        $row->sahir
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $sheet2->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($sheet2_header) - 1] . $j);
                    }

                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j;
            $sheet2->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $y, "TOTAL");

            // 2 saldo awal adjustment 12
            for ($t = 2; $t <= 12; $t++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($sheet2_header) - 1] . $y);
            $sheet2->getStyle($abjad[0] . $y . ":" . $abjad[count($sheet2_header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $sheet2->getStyle($abjad[0] .  $y . ":" . $abjad[count($sheet2_header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

            // FORMAT PERSEN KOLOM M-P
            for ($t = 12; $t <= 14; $t++) {
                $sheet2->getStyle($abjad[$t] . $x . ':' . $abjad[$t] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            }

            $sheet2->getStyle($abjad[2] . $x . ':' . $abjad[10] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED);
            //$spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[12] . $y, $total_a != 0 ? ($total_b / $total_a) : 0); // Hitung Persen  Uraian Jahit vs FC Produksi
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[12] . $y, $total_b != 0 ? ($total_c4 / $total_b) : 0); // Hitung Persen Kirim Bahan Baku vs Uraian FC Jahit
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[13] . $y, ($total_c4 + $total_e) != 0 ? ($total_d / ($total_c4 + $total_e)) : 0); // Hitung Persen Realisasi Hasil Jahit
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[14] . $y, $total_d != 0 ? ($total_x / $total_d) : 0); // Hitung Persen Retur vs Realisasi
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[15] . $y, $total_saldo_akhir); // Hitung Total Saldo Akhir

            /** END SHEET 2 UNIT */


            /** SHEET 3 KATEGORI PENJUALAN */

            $sheet3 = $spreadsheet->createSheet();
            $spreadsheet->setActiveSheetIndex(2);

            $sheet3->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(2)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PPIC PER KATEGORI PENJUALAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $sheet3->setTitle('Kategori Penjualan');

            $h = 5;
            $sheet3_header = [
                'No',
                'Kategori Penjualan',
                'Saldo Awal Unit',
                'FC Produksi Pabrikan',
                'Uraian FC Jahit',
                'C1 Kirim Bahan Baku Awal',
                'C2 Terima Retur BB',
                'C3 Kirim Retur BB',
                'C4 Kirim Bahan Baku',
                'D Terima Barang Jadi',
                'X Kirim Retur Untuk Diperbaiki',
                'Y Terima Retur (Hasil Perbaikan)',
                'Adjustment',
                '% Uraian Jahit vs FC Produksi',
                '% Kirim Bahan Baku vs Uraian FC Jahit',
                '% Realisasi Hasil Jahit',
                '% Retur vs Realisasi',
                'F Saldo Akhir Unit'
            ];

            for ($i = 0; $i < count($sheet3_header); $i++) {
                $spreadsheet->setActiveSheetIndex(2)->setCellValue($abjad[$i] . $h, $sheet3_header[$i]);
            }

            $sheet3->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($sheet3_header) - 1] . $lima);
            $sheet3->mergeCells($abjad[0] . $satu . ":" . $abjad[count($sheet3_header) - 1] . $satu);
            $sheet3->mergeCells($abjad[0] . $dua . ":" . $abjad[count($sheet3_header) - 1] . $dua);
            $sheet3->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($sheet3_header) - 1] . $tiga);
            $sheet3->freezePane($abjad[0] . ($h + 1));
            $sheet3->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($sheet3_header) - 1] . $h);
            $sheet3->getStyle($abjad[0] . $h . ":" . $abjad[count($sheet3_header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $sheet3->getStyle($abjad[0] . $h . ":" . $abjad[count($sheet3_header) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = 6;
            $x = 6;
            $no = 0;

            $total_e = 0;
            $total_a = 0;
            $total_b = 0;
            $total_c1 = 0;
            $total_c2 = 0;
            $total_c3 = 0;
            $total_c4 = 0;
            $total_d = 0;
            $total_x = 0;
            $total_y = 0;
            $total_adjusment = 0;
            $total_saldo_akhir = 0;

            if ($query['data_kategoripenjualan']->num_rows() > 0) {
                foreach ($query['data_kategoripenjualan']->result() as $row) {

                    $total_e += $row->sawal;
                    $total_a += $row->fc;
                    $total_b += $row->urai;
                    $total_c1 += $row->c1;
                    $total_c2 += $row->c2;
                    $total_c3 += $row->c3;
                    $total_c4 += $row->c4;
                    $total_d += $row->d;
                    $total_x += $row->x;
                    $total_y += $row->y;
                    $total_adjusment += $row->n_adjustment;
                    $total_saldo_akhir += $row->sahir;

                    $no++;
                    $isi = [
                        $no,
                        $row->kategoripenjualan,
                        $row->sawal,
                        $row->fc,
                        $row->urai,
                        $row->c1,
                        $row->c2,
                        $row->c3,
                        $row->c4,
                        $row->d,
                        $row->x,
                        $row->y,
                        $row->n_adjustment,
                        $row->fc_urai,
                        $row->c4_urai,
                        $row->d_c4,
                        $row->x_d,
                        $row->sahir
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(2)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $sheet3->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($sheet3_header) - 1] . $j);
                    }

                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j;
            $sheet3->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(2)->setCellValue($abjad[0] . $y, "TOTAL");

            // 2 saldo awal unit 11 Y
            for ($t = 2; $t <= 12; $t++) {
                $spreadsheet->setActiveSheetIndex(2)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $sheet3->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($sheet3_header) - 1] . $y);
            $sheet3->getStyle($abjad[0] . $y . ":" . $abjad[count($sheet3_header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $sheet3->getStyle($abjad[0] .  $y . ":" . $abjad[count($sheet3_header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

            $sheet3->getStyle($abjad[2] . $x . ':' . $abjad[12] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED);

            // FORMAT PERSEN KOLOM M-P
            for ($t = 13; $t <= 16; $t++) {
                $sheet3->getStyle($abjad[$t] . $x . ':' . $abjad[$t] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            }
            $spreadsheet->setActiveSheetIndex(2)->setCellValue($abjad[13] . $y, $total_a != 0 ? ($total_b / $total_a) : 0); // Hitung Persen  Uraian Jahit vs FC Produksi
            $spreadsheet->setActiveSheetIndex(2)->setCellValue($abjad[14] . $y, $total_b != 0 ? ($total_c4 / $total_b) : 0); // Hitung Persen Kirim Bahan Baku vs Uraian FC Jahit
            $spreadsheet->setActiveSheetIndex(2)->setCellValue($abjad[15] . $y, ($total_c4 + $total_e) != 0 ? ($total_d / ($total_c4 + $total_e)) : 0); // Hitung Persen Realisasi Hasil Jahit
            $spreadsheet->setActiveSheetIndex(2)->setCellValue($abjad[16] . $y, $total_d != 0 ? ($total_x / $total_d) : 0); // Hitung Persen Retur vs Realisasi

            $spreadsheet->setActiveSheetIndex(2)->setCellValue($abjad[17] . $y, $total_saldo_akhir); // Hitung Total Saldo Akhir

            /** END SHEET 3 KATEGORI PENJUALAN */


            /** SHEET 4 SUB KATEGORI */

            $sheet4 = $spreadsheet->createSheet();
            $spreadsheet->setActiveSheetIndex(3);

            $sheet4->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(3)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PPIC PER SUBKATEGORI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $sheet4->setTitle('Sub Kategori');

            $h = 5;
            $sheet4_header = [
                'No',
                'Sub Kategori',
                'Saldo Awal Unit',
                'FC Produksi Pabrikan',
                'Uraian FC Jahit',
                'C1 Kirim Bahan Baku Awal',
                'C2 Terima Retur BB',
                'C3 Kirim Retur BB',
                'C4 Kirim Bahan Baku',
                'D Terima Barang Jadi',
                'X Kirim Retur Untuk Diperbaiki',
                'Y Terima Retur (Hasil Perbaikan)',
                'Adsjutment',
                '% Uraian Jahit vs FC Produksi',
                '% Kirim Bahan Baku vs Uraian FC Jahit',
                '% Realisasi Hasil Jahit',
                '% Retur vs Realisasi',
                'F Saldo Akhir Unit'
            ];

            for ($i = 0; $i < count($sheet4_header); $i++) {
                $spreadsheet->setActiveSheetIndex(3)->setCellValue($abjad[$i] . $h, $sheet4_header[$i]);
            }

            $sheet4->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($sheet4_header) - 1] . $lima);
            $sheet4->mergeCells($abjad[0] . $satu . ":" . $abjad[count($sheet4_header) - 1] . $satu);
            $sheet4->mergeCells($abjad[0] . $dua . ":" . $abjad[count($sheet4_header) - 1] . $dua);
            $sheet4->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($sheet4_header) - 1] . $tiga);
            $sheet4->freezePane($abjad[0] . ($h + 1));
            $sheet4->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($sheet4_header) - 1] . $h);
            $sheet4->getStyle($abjad[0] . $h . ":" . $abjad[count($sheet4_header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $sheet4->getStyle($abjad[0] . $h . ":" . $abjad[count($sheet4_header) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = 6;
            $x = 6;
            $no = 0;

            $total_e = 0;
            $total_a = 0;
            $total_b = 0;
            $total_c1 = 0;
            $total_c2 = 0;
            $total_c3 = 0;
            $total_c4 = 0;
            $total_d = 0;
            $total_x = 0;
            $total_y = 0;
            $total_adjusment = 0;
            $total_saldo_akhir = 0;

            if ($query['data_subkategori']->num_rows() > 0) {
                foreach ($query['data_subkategori']->result() as $row) {

                    $total_e += $row->sawal;
                    $total_a += $row->fc;
                    $total_b += $row->urai;
                    $total_c1 += $row->c1;
                    $total_c2 += $row->c2;
                    $total_c3 += $row->c3;
                    $total_c4 += $row->c4;
                    $total_d += $row->d;
                    $total_x += $row->x;
                    $total_y += $row->y;
                    $total_adjusment += $row->n_adjustment;
                    $total_saldo_akhir += $row->sahir;

                    $no++;
                    $isi = [
                        $no,
                        $row->subkategori,
                        $row->sawal,
                        $row->fc,
                        $row->urai,
                        $row->c1,
                        $row->c2,
                        $row->c3,
                        $row->c4,
                        $row->d,
                        $row->x,
                        $row->y,
                        $row->n_adjustment,
                        $row->fc_urai,
                        $row->c4_urai,
                        $row->d_c4,
                        $row->x_d,
                        $row->sahir
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(3)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $sheet4->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($sheet4_header) - 1] . $j);
                    }

                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j;
            $sheet4->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(3)->setCellValue($abjad[0] . $y, "TOTAL");

            // 2 saldo awal unit 11 Y
            for ($t = 2; $t <= 12; $t++) {
                $spreadsheet->setActiveSheetIndex(3)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $sheet4->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($sheet4_header) - 1] . $y);
            $sheet4->getStyle($abjad[0] . $y . ":" . $abjad[count($sheet4_header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $sheet4->getStyle($abjad[0] .  $y . ":" . $abjad[count($sheet4_header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

            $sheet4->getStyle($abjad[2] . $x . ':' . $abjad[12] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED);

            // FORMAT PERSEN KOLOM M-P
            for ($t = 13; $t <= 16; $t++) {
                $sheet4->getStyle($abjad[$t] . $x . ':' . $abjad[$t] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            }
            $spreadsheet->setActiveSheetIndex(3)->setCellValue($abjad[13] . $y, $total_a != 0 ? ($total_b / $total_a) : 0); // Hitung Persen  Uraian Jahit vs FC Produksi
            $spreadsheet->setActiveSheetIndex(3)->setCellValue($abjad[14] . $y, $total_b != 0 ? ($total_c4 / $total_b) : 0); // Hitung Persen Kirim Bahan Baku vs Uraian FC Jahit
            $spreadsheet->setActiveSheetIndex(3)->setCellValue($abjad[15] . $y, ($total_c4 + $total_e) != 0 ? ($total_d / ($total_c4 + $total_e)) : 0); // Hitung Persen Realisasi Hasil Jahit
            $spreadsheet->setActiveSheetIndex(3)->setCellValue($abjad[16] . $y, $total_d != 0 ? ($total_x / $total_d) : 0); // Hitung Persen Retur vs Realisasi

            $spreadsheet->setActiveSheetIndex(3)->setCellValue($abjad[17] . $y, $total_saldo_akhir); // Hitung Total Saldo Akhir

            /** END SHEET 4 SUB KATEGORI */


            /** SHEET 5 BRAND */

            $sheet5 = $spreadsheet->createSheet();
            $spreadsheet->setActiveSheetIndex(4);

            $sheet5->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(4)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PPIC PER BRAND")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $sheet5->setTitle('Brand');

            $h = 5;
            $sheet5_header = [
                'No',
                'Nama Brand',
                'Saldo Awal Unit',
                'FC Produksi Pabrikan',
                'Uraian FC Jahit',
                'C1 Kirim Bahan Baku Awal',
                'C2 Terima Retur BB',
                'C3 Kirim Retur BB',
                'C4 Kirim Bahan Baku',
                'D Terima Barang Jadi',
                'X Kirim Retur Untuk Diperbaiki',
                'Y Terima Retur (Hasil Perbaikan)',
                'Adjustment',
                '% Uraian Jahit vs FC Produksi',
                '% Kirim Bahan Baku vs Uraian FC Jahit',
                '% Realisasi Hasil Jahit',
                '% Retur vs Realisasi',
                'F Saldo Akhir Unit'
            ];

            for ($i = 0; $i < count($sheet5_header); $i++) {
                $spreadsheet->setActiveSheetIndex(4)->setCellValue($abjad[$i] . $h, $sheet5_header[$i]);
            }

            $sheet5->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($sheet5_header) - 1] . $lima);
            $sheet5->mergeCells($abjad[0] . $satu . ":" . $abjad[count($sheet5_header) - 1] . $satu);
            $sheet5->mergeCells($abjad[0] . $dua . ":" . $abjad[count($sheet5_header) - 1] . $dua);
            $sheet5->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($sheet5_header) - 1] . $tiga);
            $sheet5->freezePane($abjad[0] . ($h + 1));
            $sheet5->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($sheet5_header) - 1] . $h);
            $sheet5->getStyle($abjad[0] . $h . ":" . $abjad[count($sheet5_header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $sheet5->getStyle($abjad[0] . $h . ":" . $abjad[count($sheet5_header) - 1] . $h)->getAlignment()->setWrapText(true);

            $j = 6;
            $x = 6;
            $no = 0;

            $total_e = 0;
            $total_a = 0;
            $total_b = 0;
            $total_c1 = 0;
            $total_c2 = 0;
            $total_c3 = 0;
            $total_c4 = 0;
            $total_d = 0;
            $total_x = 0;
            $total_y = 0;
            $total_adjusment = 0;
            $total_saldo_akhir = 0;

            if ($query['data_brand']->num_rows() > 0) {
                foreach ($query['data_brand']->result() as $row) {

                    $total_e += $row->sawal;
                    $total_a += $row->fc;
                    $total_b += $row->urai;
                    $total_c1 += $row->c1;
                    $total_c2 += $row->c2;
                    $total_c3 += $row->c3;
                    $total_c4 += $row->c4;
                    $total_d += $row->d;
                    $total_x += $row->x;
                    $total_y += $row->y;
                    $total_adjusment += $row->n_adjustment;
                    $total_saldo_akhir += $row->sahir;

                    $no++;
                    $isi = [
                        $no,
                        $row->e_brand_name,
                        $row->sawal,
                        $row->fc,
                        $row->urai,
                        $row->c1,
                        $row->c2,
                        $row->c3,
                        $row->c4,
                        $row->d,
                        $row->x,
                        $row->y,
                        $row->n_adjustment,
                        $row->fc_urai,
                        $row->c4_urai,
                        $row->d_c4,
                        $row->x_d,
                        $row->sahir
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(4)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $sheet5->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($sheet5_header) - 1] . $j);
                    }

                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j;
            $sheet5->mergeCells($abjad[0] . $y . ":" . $abjad[1] . $y);
            $spreadsheet->setActiveSheetIndex(4)->setCellValue($abjad[0] . $y, "TOTAL");

            // 2 saldo awal unit 11 Y
            for ($t = 2; $t <= 12; $t++) {
                $spreadsheet->setActiveSheetIndex(4)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }

            $sheet5->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($sheet5_header) - 1] . $y);
            $sheet5->getStyle($abjad[0] . $y . ":" . $abjad[count($sheet5_header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $sheet5->getStyle($abjad[0] .  $y . ":" . $abjad[count($sheet5_header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

            $sheet5->getStyle($abjad[2] . $x . ':' . $abjad[12] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED);

            // FORMAT PERSEN KOLOM M-P
            for ($t = 13; $t <= 16; $t++) {
                $sheet5->getStyle($abjad[$t] . $x . ':' . $abjad[$t] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            }
            $spreadsheet->setActiveSheetIndex(4)->setCellValue($abjad[13] . $y, $total_a != 0 ? ($total_b / $total_a) : 0); // Hitung Persen  Uraian Jahit vs FC Produksi
            $spreadsheet->setActiveSheetIndex(4)->setCellValue($abjad[14] . $y, $total_b != 0 ? ($total_c4 / $total_b) : 0); // Hitung Persen Kirim Bahan Baku vs Uraian FC Jahit
            $spreadsheet->setActiveSheetIndex(4)->setCellValue($abjad[15] . $y, ($total_c4 + $total_e) != 0 ? ($total_d / ($total_c4 + $total_e)) : 0); // Hitung Persen Realisasi Hasil Jahit
            $spreadsheet->setActiveSheetIndex(4)->setCellValue($abjad[16] . $y, $total_d != 0 ? ($total_x / $total_d) : 0); // Hitung Persen Retur vs Realisasi

            $spreadsheet->setActiveSheetIndex(4)->setCellValue($abjad[17] . $y, $total_saldo_akhir); // Hitung Total Saldo Akhir

            /** END SHEET 5 BRAND */

            /** End Sheet */
            $nama_file = "Laporan PPIC" . '_' . $date_from . "_" . $date_to . ".xlsx";
        }

        $writer = new Xlsx($spreadsheet);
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
            'data'      => $ada_data,
        );
        die(json_encode($response));
    }

    public function view_laporan()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->get('date_from'));

        $date_input = $this->input->get('date_to');
        $date = new DateTime($date_input);
        // $date->modify('last day of this month');
        $date_to = $date->format('Y-m-d');

        $i_bagian = $this->input->get('i_bagian');
        $i_supplier = $this->input->get('i_supplier');
        $laporan = $this->input->get('laporan');
        $check = $this->input->get('check');
        $filter_packing = $this->input->get('filter_packing[i_bagian]');
        $filter_cutting = $this->input->get('filter_cutting[i_bagian]');
        $title = replace_space($this->input->get('title'));

        // tipe laporan transaksi
        $report_type = null;
        $i_type = $this->mmaster->get_row_bagian($this->id_company, $i_bagian, 'i_type');
        $report_type_product = [$this->FINISHING, $this->PACKING, $this->JAHIT];
        $report_type_material = [$this->CUTTING, $this->PENGESETAN, $this->GREY, $this->WARPING];
        if (in_array($i_type, $report_type_product)) {
            $report_type = 'product';
        } else if (in_array($i_type, $report_type_material)) {
            $report_type = 'material';
        }

        if ($i_bagian == 'UJ000' || $i_bagian == 'PACK00') {
            $report_type = 'product';
        }

        /* Khusus Cutting */
        if ($i_bagian == 'CUT00') {
            $report_type = 'product_material_2';
        }

        // khusus pengadaan
        if ($i_type == $this->PENGADAAN || $i_type == $this->FINISHING) {
            $report_type = 'product_material';
        }

        // khusus pengesetan
        if ($i_type == $this->PENGESETAN) {
            $report_type = 'pengesetan';
        }

        // khusus knitting
        if ($i_type == $this->KNITTING) {
            $report_type = 'knitting';
        }

        if ($this->input->get('i_type')) {
            $i_type = $this->input->get('i_type');
            $title = $title . ' ' . $this->mmaster->get_type_name($i_type);
        }

        $list_bagian_unit_jahit = $this->mmaster->list_bagian_unit_jahit;
        $list_bagian_unit_packing = $this->mmaster->list_bagian_unit_packing;
        $list_bagian_unit_cutting = $this->mmaster->list_bagian_unit_cutting;
        $list_bagian_unit_pengesetan = $this->mmaster->list_bagian_unit_pengesetan;
        $list_bagian_unit_pengadaan = $this->mmaster->list_bagian_unit_pengadaan;
        $list_bagian_unit_finishing = $this->mmaster->list_bagian_unit_finishing;
        $list_bagian_grey = $this->mmaster->list_bagian_grey;
        $list_bagian_warping = $this->mmaster->list_bagian_warping;
        $list_bagian_knitting = $this->mmaster->list_bagian_knitting;

        $response =  array(
            'folder'    => $this->global['folder'],
            'laporan'   => $laporan,
            'title'     => $title,
            'd_from'    => $date_from,
            'd_to'      => $date_to,
            'i_bagian'  => $i_bagian,
            'i_supplier'  => $i_supplier,
            'i_type'    => $i_type,
            'check'     => $check,
            'filter_packing' => $filter_packing,
            'filter_cutting' => $filter_cutting,
            'report_type' => $report_type,
            'list_bagian_unit_jahit' => $list_bagian_unit_jahit,
            'list_bagian_unit_packing' => $list_bagian_unit_packing,
            'list_bagian_unit_cutting' => $list_bagian_unit_cutting,
            'list_bagian_unit_pengesetan' => $list_bagian_unit_pengesetan,
            'list_bagian_unit_pengadaan' => $list_bagian_unit_pengadaan,
            'list_bagian_unit_finishing' => $list_bagian_unit_finishing,
            'list_bagian_grey' => $list_bagian_grey,
            'list_bagian_warping' => $list_bagian_warping,
            'list_bagian_knitting' => $list_bagian_knitting
        );

        if ($laporan == 'exp_transaction') {
            $this->load->view($this->global['folder'] . '/vform_laporan_transaction', $response);
        } else if ($laporan == 'exp_transaction_makloon') {
            $this->load->view($this->global['folder'] . '/vform_laporan_transaction_makloon', $response);
        } else if ($laporan == 'exp_mutasi_stok_pg_gdjd') {
            $this->load->view($this->global['folder'] . '/vform_laporan_mutasi_stok_pg_gdjd', $response);
        } else if ($laporan == 'exp_ppic') {
            $this->load->view($this->global['folder'] . '/vform_laporan_ppic', $response);
        } else {
            $this->load->view($this->global['folder'] . '/vform_laporan', $response);
        }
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
        $i_type = $this->input->get('i_type');
        $i_supplier = $this->input->get('i_supplier');
        $i_bagian = $this->input->get('i_bagian');
        $laporan = $this->input->get('laporan');
        $filter_packing = $this->input->get('filter_packing');
        $filter_cutting = $this->input->get('filter_cutting');
        $i_status = decrypt_url($this->input->get('check'));
        $periode = $this->input->get('periode');
        /** End Parameter */


        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);

        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }

        if ($periode && $laporan == 'exp_mutasi_stok_pg_gdjd') {
            $i_periode = $periode;
        }


        $data   = [];
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, true, $filter_packing, $filter_cutting, $i_supplier, $i_type);

        $detail = [];
        if ($laporan == 'exp_mutasi') {
            if ($query->num_rows() > 0) {
                // kondisi menurut bagian
                $list_bagian_unit_jahit = $this->mmaster->list_bagian_unit_jahit;
                $list_bagian_unit_packing = $this->mmaster->list_bagian_unit_packing;
                $list_bagian_unit_cutting = $this->mmaster->list_bagian_unit_cutting;

                switch (true) {
                    case in_array($i_bagian, $list_bagian_unit_packing):
                        $detail = $this->detail_exp_mutasi_packing($sql, $query, [], $dfrom, $dto, $i_bagian);
                        break;

                    case in_array($i_bagian, $this->get_list_i_bagian($this->PENGESETAN)):
                        if (@$_GET['report_type'] != null and $_GET['report_type'] == 'product') {
                            $detail = $this->detail_exp_mutasi_pengesetan_product($sql, $query, [], $dfrom, $dto, $i_bagian);
                        } else {
                            $detail = $this->detail_exp_mutasi_pengesetan($sql, $query, [], $dfrom, $dto, $i_bagian);
                        }
                        break;

                    case in_array($i_bagian, $this->get_list_i_bagian($this->PENGADAAN)):
                        if (@$_GET['report_type'] != null and $_GET['report_type'] == 'material') {
                            $detail = $this->detail_exp_mutasi_pengadaan_material($sql, $query, [], $dfrom, $dto, $i_bagian);
                        } else {
                            $detail = $this->detail_exp_mutasi_pengadaan_product($sql, $query, [], $dfrom, $dto, $i_bagian);
                        }
                        break;

                    case in_array($i_bagian, $this->get_list_i_bagian($this->FINISHING)):
                        if (@$_GET['report_type'] != null and $_GET['report_type'] == 'material') {
                            $detail = $this->detail_exp_mutasi_finishing_material($sql, $query, [], $dfrom, $dto, $i_bagian);
                        } else {
                            $detail = $this->detail_exp_mutasi_finishing($sql, $query, [], $dfrom, $dto, $i_bagian, $laporan, $i_status);
                        }
                        break;

                    case in_array($i_bagian, $list_bagian_unit_jahit);
                        if (@$_GET['jahit_type'] != null and $_GET['jahit_type'] == 'bs') {
                            $detail = $this->detail_exp_mutasi_jahit_bs($sql, $query, [], $dfrom, $dto, $i_bagian);
                        } else {
                            $detail = $this->detail_exp_mutasi_jahit($sql, $query, [], $dfrom, $dto, $i_bagian);
                        }
                        break;

                    case in_array($i_bagian, $this->get_list_i_bagian($this->WARPING)):
                        $detail = $this->detail_exp_mutasi_warping($sql, $query, [], $dfrom, $dto, $i_bagian);
                        break;

                    case in_array($i_bagian, $this->get_list_i_bagian($this->KNITTING)):
                        /** laporan mutasi tampilkan sebagan item benang */
                        if (@$_GET['report_type'] == 'benang') {
                            $detail = $this->detail_exp_mutasi_knitting_category_benang($sql, $query, [], $dfrom, $dto, $i_bagian);
                        }
                        /** laporan mutasi tampilkan sebagan item kain/grey */
                        if (@$_GET['report_type'] == 'grey') {
                            $detail = $this->detail_exp_mutasi_knitting_category_grey($sql, $query, [], $dfrom, $dto, $i_bagian);
                        }

                        break;

                    case in_array($i_bagian, $this->get_list_i_bagian($this->GREY)):
                        $detail = $this->detail_exp_mutasi_grey($sql, $query, [], $dfrom, $dto, $i_bagian);
                        break;

                    case in_array($i_bagian, /* $this->get_list_i_bagian($this->CUTTING) */ $list_bagian_unit_cutting):
                        $detail = $this->detail_exp_mutasi_cutting($sql, $query, [], $dfrom, $dto, $i_bagian);
                        break;

                    default:
                        break;
                }
            }
        } elseif ($laporan == 'exp_mutasi_makloon') {
            if ($query->num_rows() > 0) {
                // kondisi menurut bagian
                $list_bagian_unit_jahit = $this->mmaster->list_bagian_unit_jahit;
                $list_bagian_unit_packing = $this->mmaster->list_bagian_unit_packing;
                $list_bagian_unit_cutting = $this->mmaster->list_bagian_unit_cutting;
                $list_bagian_grey = $this->mmaster->list_bagian_grey;

                switch (true) {
                    case $i_type == $this->JAHIT:
                        $detail = $this->detail_exp_mutasi_makloon_jahit($sql, $query, [], $dfrom, $dto, $i_bagian, $i_type, $i_supplier);
                        break;

                    case $i_type == $this->PACKING:
                        $detail = $this->detail_exp_mutasi_makloon_packing($sql, $query, [], $dfrom, $dto, $i_bagian, $i_type, $i_supplier);
                        break;

                    case $i_type == $this->GREY:
                        $detail = $this->detail_exp_mutasi_makloon_grey($sql, $query, [], $dfrom, $dto, $i_bagian, $i_type, $i_supplier);
                        break;

                    case $i_type == $this->PENGESETAN:
                        $detail = $this->detail_exp_mutasi_makloon_pengesetan($sql, $query, [], $dfrom, $dto, $i_bagian, $i_type, $i_supplier);
                        break;

                    case $i_type == $this->FINISHING:
                        $detail = $this->detail_exp_mutasi_makloon_finishing($sql, $query, [], $dfrom, $dto, $i_bagian, $i_type, $i_supplier);
                        break;

                    default:
                        break;
                }
            }
        } elseif ($laporan == 'exp_mutasi_material') {
            $t_saldo_awal = 0;
            $t_masuk = 0;
            $t_masuk_2 = 0;
            $t_keluar = 0;
            $t_keluar_2 = 0;
            $t_keluar_3 = 0;
            $t_saldo_akhir = 0;
            $t_so = 0;
            $t_selisih = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $t_saldo_awal += $row['n_saldo_awal'];
                    $t_masuk += $row['n_masuk_1'];
                    $t_masuk_2 += $row['n_masuk_2'];
                    $t_keluar += $row['n_keluar_1'];
                    $t_keluar_2 += $row['n_keluar_2'];
                    $t_keluar_3 += $row['n_keluar_3'];
                    $t_saldo_akhir += $row['n_saldo_akhir'];
                    $t_so += $row['n_so'];
                    $t_selisih += $row['n_selisih'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $row_total = [
                "e_material_name" => "TOTAL", // Use a unique identifier for the total row
                "n_saldo_awal" => round($t_saldo_awal, 4), // Total value from your server-side calculation
                "n_masuk_1" => round($t_masuk, 4),
                "n_masuk_2" => round($t_masuk_2, 4),
                "n_keluar_1" => round($t_keluar, 4),
                "n_keluar_2" => round($t_keluar_2, 4),
                "n_keluar_3" => round($t_keluar_3, 4),
                "n_saldo_akhir" => round($t_saldo_akhir, 4),
                "n_so" => round($t_so, 4),
                "n_selisih" => round($t_selisih, 4),
            ];

            array_unshift($detail, $row_total);
        } else if ($laporan == 'exp_tracing') {
            $g_fc_distributor = 0;
            $g_fc_produksi = 0;
            $g_uraian_fc_jahit = 0;
            $g_posisi_pengesetan = 0;
            $g_posisi_pengadaan = 0;
            $g_posisi_unit_jahit = 0;
            $g_posisi_finishing = 0;
            $g_posisi_packing = 0;
            $g_posisi_gudang_jadi = 0;
            $g_sisa_forecast = 0;

            if (@$query->num_rows() > 0) {
                $no = 1;
                foreach ($query->result() as $row) {
                    $g_fc_distributor += $row->n_fc_distributor;
                    $g_fc_produksi += $row->n_fc_produksi;
                    $g_uraian_fc_jahit += $row->n_uraian_fc_jahit;
                    $g_posisi_pengesetan += $row->n_posisi_pengesetan;
                    $g_posisi_pengadaan += $row->n_posisi_pengadaan;
                    $g_posisi_unit_jahit += $row->n_posisi_unit_jahit;
                    $g_posisi_finishing += $row->n_posisi_finishing;
                    $g_posisi_packing += $row->n_posisi_packing;
                    $g_posisi_gudang_jadi += $row->n_posisi_gudang_jadi;
                    $g_sisa_forecast += $row->n_sisa_forecast;
                    $row->no = $no;
                    $detail[] = $row;

                    $no++;
                }
            }

            $row_total = [
                'e_brand_name' => 'TOTAL PERHALAMAN',
                'n_fc_distributor' => $g_fc_distributor,
                'n_fc_produksi' => $g_fc_produksi,
                'n_uraian_fc_jahit' => $g_uraian_fc_jahit,
                'n_posisi_pengesetan' => $g_posisi_pengesetan,
                'n_posisi_pengadaan' => $g_posisi_pengadaan,
                'n_posisi_unit_jahit' => $g_posisi_unit_jahit,
                'n_posisi_finishing' => $g_posisi_finishing,
                'n_posisi_packing' => $g_posisi_packing,
                'n_posisi_gudang_jadi' => $g_posisi_gudang_jadi,
                'n_sisa_forecast' => $g_sisa_forecast,
            ];

            array_unshift($detail, $row_total);
        } else if ($laporan == 'exp_mutasi_stok_pg_gdjd') {

            if (@$query->num_rows() > 0) {
                $index = 0;

                $proses = [
                    'Pengadaan'    => 'pengadaan',
                    'Unit Jahit'   => 'jahit',
                    'Finishing'    => 'finishing',
                    'Unit Packing' => 'packing',
                    'Gudang Jadi'  => 'gdjd',
                ];

                foreach ($query->result_array() as $row) {

                    $data_by_type = json_decode($row['data_by_type'], true);
                    $map = [];
                    foreach ($data_by_type as $item) {
                        $map[$item['e_type_name']] = $item;
                    }

                    $_detail['id'] = $index + 1;
                    $_detail['i_product_base'] = $row['i_product_base'];
                    $_detail['e_product_basename'] = $row['e_product_basename'];
                    $_detail['e_color_name'] = $row['e_color_name'];
                    $_detail['e_size_name'] = $row['e_size_name'];
                    $_detail['i_satuan_code'] = $row['i_satuan_code'];

                    foreach ($proses as $nama => $field) {
                        $_detail["saldoawal_{$field}"] = $map[$nama]['awal'] ?? null;
                        $_detail["masuk_{$field}"] = $map[$nama]['masuk'] ?? null;
                        $_detail["keluar_{$field}"] = $map[$nama]['keluar'] ?? null;
                        $_detail["saldoakhir_{$field}"] = $map[$nama]['akhir'] ?? null;
                    }

                    $detail[] = $_detail;
                    $index++;
                }
            }
        }

        $data = array(
            'total' => $sql->num_rows(),
            'totalNotFiltered' => $sql->num_rows(),
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function data_ppic()
    {
        header('Content-type: application/json; charset=utf-8');

        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $laporan = $this->input->get('laporan');
        /** End Parameter */


        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);
        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');

        $i_periode = $awal->format('Ym');

        $d_jangka_awal = $awal->format('Y-m-01');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }

        $type = $_GET['report_type'];

        $sql    = $this->mmaster->data_exp_ppic($search, $offset, $limit, $dfrom, $dto, $type, false, $d_jangka_awal, $d_jangka_akhir, $i_periode);
        $query  = $this->mmaster->data_exp_ppic($search, $offset, $limit, $dfrom, $dto, $type, true, $d_jangka_awal, $d_jangka_akhir, $i_periode);

        $data   = [];
        $detail = [];

        if ($type == 'perbrand') {
            $total_e = 0;
            $total_a = 0;
            $total_b = 0;
            $total_c1 = 0;
            $total_c2 = 0;
            $total_c3 = 0;
            $total_c4 = 0;
            $total_d = 0;
            $total_x = 0;
            $total_y = 0;
            $total_adjusment = 0;

            $total_saldo_akhir = 0;

            $no = 0;
            foreach ($query->result() as $key) {
                $no++;
                $total_e += $key->sawal;
                $total_a += $key->fc;
                $total_b += $key->urai;
                $total_c1 += $key->c1;
                $total_c2 += $key->c2;
                $total_c3 += $key->c3;
                $total_c4 += $key->c4;
                $total_d += $key->d;
                $total_x += $key->x;
                $total_y += $key->y;
                $total_adjusment += $key->n_adjustment;

                $total_saldo_akhir += $key->sahir;


                $detail[] = array(
                    'id' => $no,
                    'brand' => $key->type_ppic,
                    'e' => formatRoundOrInt($key->sawal, 2),
                    'a' => formatRoundOrInt($key->fc, 2),
                    'b' => formatRoundOrInt($key->urai, 2),
                    'c1' => formatRoundOrInt($key->c1, 2),
                    'c2' => formatRoundOrInt($key->c2, 2),
                    'c3' => formatRoundOrInt($key->c3, 2),
                    'c4' => formatRoundOrInt($key->c4, 2),
                    'd' => formatRoundOrInt($key->d, 2),
                    'x' => formatRoundOrInt($key->x, 2),
                    'y' => formatRoundOrInt($key->y, 2),
                    'n_adjustment' => formatRoundOrInt($key->n_adjustment, 2),
                    'uraian_jahit_vs_fc_produksi' => "$key->fc_urai%",
                    'kirim_bahan_baku_vs_uraian_fc_jahit' => "$key->c4_urai%",
                    'realisasi_hasil_jahit' => "$key->d_c4%",
                    'retur_vs_realisasi' => "$key->x_d%",
                    'saldo_akhir_unit' => formatRoundOrInt($key->sahir, 2),
                );
            }
            $detail[] = array(
                'id' => '',
                'brand' => '<b>TOTAL</b>',
                'e' => '<b>' . formatRoundOrInt($total_e, 2) . '</b>',
                'a' => '<b>' . formatRoundOrInt($total_a, 2) . '</b>',
                'b' => '<b>' . formatRoundOrInt($total_b, 2) . '</b>',
                'c1' => '<b>' . formatRoundOrInt($total_c1, 2) . '</b>',
                'c2' => '<b>' . formatRoundOrInt($total_c2, 2) . '</b>',
                'c3' => '<b>' . formatRoundOrInt($total_c3, 2) . '</b>',
                'c4' => '<b>' . formatRoundOrInt($total_c4, 2) . '</b>',
                'd' => '<b>' . formatRoundOrInt($total_d, 2) . '</b>',
                'x' => '<b>' . formatRoundOrInt($total_x, 2) . '</b>',
                'y' => '<b>' . formatRoundOrInt($total_y, 2) . '</b>',
                'n_adjustment' => '<b>' . formatRoundOrInt($total_adjusment, 2) . '</b>',
                'uraian_jahit_vs_fc_produksi' => '<b>' . (
                    $total_a != 0 ? round(($total_b / $total_a) * 100, 2) : 0
                ) . '%</b>',

                'kirim_bahan_baku_vs_uraian_fc_jahit' => '<b>' . (
                    $total_b != 0 ? round(($total_c4 / $total_b) * 100, 2) : 0
                ) . '%</b>',

                'realisasi_hasil_jahit' => '<b>' . (
                    ($total_c4 + $total_e) != 0 ? round(($total_d / ($total_c4 + $total_e)) * 100, 2) : 0
                ) . '%</b>',

                'retur_vs_realisasi' => '<b>' . (
                    $total_d != 0 ? round(($total_x / $total_d) * 100, 2) : 0
                ) . '%</b>',
                'saldo_akhir_unit' => '<b>' . formatRoundOrInt($total_saldo_akhir, 2) . '</b>',
            );
        } else if ($type == 'persubkategori') {
            $total_e = 0;
            $total_a = 0;
            $total_b = 0;
            $total_c1 = 0;
            $total_c2 = 0;
            $total_c3 = 0;
            $total_c4 = 0;
            $total_d = 0;
            $total_x = 0;
            $total_y = 0;
            $total_adjusment = 0;

            $total_saldo_akhir = 0;

            $no = 0;
            foreach ($query->result() as $key) {
                $no++;
                $total_e += $key->sawal;
                $total_a += $key->fc;
                $total_b += $key->urai;
                $total_c1 += $key->c1;
                $total_c2 += $key->c2;
                $total_c3 += $key->c3;
                $total_c4 += $key->c4;
                $total_d += $key->d;
                $total_x += $key->x;
                $total_y += $key->y;
                $total_adjusment += $key->n_adjustment;

                $total_saldo_akhir += $key->sahir;


                $detail[] = array(
                    'id' => $no,
                    'subkategori' => $key->type_ppic,
                    'e' => formatRoundOrInt($key->sawal, 2),
                    'a' => formatRoundOrInt($key->fc, 2),
                    'b' => formatRoundOrInt($key->urai, 2),
                    'c1' => formatRoundOrInt($key->c1, 2),
                    'c2' => formatRoundOrInt($key->c2, 2),
                    'c3' => formatRoundOrInt($key->c3, 2),
                    'c4' => formatRoundOrInt($key->c4, 2),
                    'd' => formatRoundOrInt($key->d, 2),
                    'x' => formatRoundOrInt($key->x, 2),
                    'y' => formatRoundOrInt($key->n_adjustment, 2),
                    'n_adjustment' => formatRoundOrInt($key->y, 2),
                    'uraian_jahit_vs_fc_produksi' => "$key->fc_urai%",
                    'kirim_bahan_baku_vs_uraian_fc_jahit' => "$key->c4_urai%",
                    'realisasi_hasil_jahit' => "$key->d_c4%",
                    'retur_vs_realisasi' => "$key->x_d%",
                    'saldo_akhir_unit' => formatRoundOrInt($key->sahir, 2),
                );
            }
            $detail[] = array(
                'id' => '',
                'subkategori' => '<b>TOTAL</b>',
                'e' => '<b>' . formatRoundOrInt($total_e, 2) . '</b>',
                'a' => '<b>' . formatRoundOrInt($total_a, 2) . '</b>',
                'b' => '<b>' . formatRoundOrInt($total_b, 2) . '</b>',
                'c1' => '<b>' . formatRoundOrInt($total_c1, 2) . '</b>',
                'c2' => '<b>' . formatRoundOrInt($total_c2, 2) . '</b>',
                'c3' => '<b>' . formatRoundOrInt($total_c3, 2) . '</b>',
                'c4' => '<b>' . formatRoundOrInt($total_c4, 2) . '</b>',
                'd' => '<b>' . formatRoundOrInt($total_d, 2) . '</b>',
                'x' => '<b>' . formatRoundOrInt($total_x, 2) . '</b>',
                'y' => '<b>' . formatRoundOrInt($total_y, 2) . '</b>',
                'n_adjustment' => '<b>' . formatRoundOrInt($total_adjusment, 2) . '</b>',
                'uraian_jahit_vs_fc_produksi' => '<b>' . (
                    $total_a != 0 ? round(($total_b / $total_a) * 100, 2) : 0
                ) . '%</b>',

                'kirim_bahan_baku_vs_uraian_fc_jahit' => '<b>' . (
                    $total_b != 0 ? round(($total_c4 / $total_b) * 100, 2) : 0
                ) . '%</b>',

                'realisasi_hasil_jahit' => '<b>' . (
                    ($total_c4 + $total_e) != 0 ? round(($total_d / ($total_c4 + $total_e)) * 100, 2) : 0
                ) . '%</b>',

                'retur_vs_realisasi' => '<b>' . (
                    $total_d != 0 ? round(($total_x / $total_d) * 100, 2) : 0
                ) . '%</b>',
                'saldo_akhir_unit' => '<b>' . formatRoundOrInt($total_saldo_akhir, 2) . '</b>',
            );
        } else if ($type == 'perkategoripenjualan') {
            $total_e = 0;
            $total_a = 0;
            $total_b = 0;
            $total_c1 = 0;
            $total_c2 = 0;
            $total_c3 = 0;
            $total_c4 = 0;
            $total_d = 0;
            $total_x = 0;
            $total_y = 0;
            $total_adjusment = 0;

            $total_saldo_akhir = 0;

            $no = 0;
            foreach ($query->result() as $key) {
                $no++;
                $total_e += $key->sawal;
                $total_a += $key->fc;
                $total_b += $key->urai;
                $total_c1 += $key->c1;
                $total_c2 += $key->c2;
                $total_c3 += $key->c3;
                $total_c4 += $key->c4;
                $total_d += $key->d;
                $total_x += $key->x;
                $total_y += $key->y;
                $total_adjusment += $key->n_adjustment;

                $total_saldo_akhir += $key->sahir;


                $detail[] = array(
                    'id' => $no,
                    'kategoripenjualan' => $key->type_ppic,
                    'e' => formatRoundOrInt($key->sawal, 2),
                    'a' => formatRoundOrInt($key->fc, 2),
                    'b' => formatRoundOrInt($key->urai, 2),
                    'c1' => formatRoundOrInt($key->c1, 2),
                    'c2' => formatRoundOrInt($key->c2, 2),
                    'c3' => formatRoundOrInt($key->c3, 2),
                    'c4' => formatRoundOrInt($key->c4, 2),
                    'd' => formatRoundOrInt($key->d, 2),
                    'x' => formatRoundOrInt($key->x, 2),
                    'y' => formatRoundOrInt($key->y, 2),
                    'n_adjustment' => formatRoundOrInt($key->n_adjustment, 2),
                    'uraian_jahit_vs_fc_produksi' => "$key->fc_urai%",
                    'kirim_bahan_baku_vs_uraian_fc_jahit' => "$key->c4_urai%",
                    'realisasi_hasil_jahit' => "$key->d_c4%",
                    'retur_vs_realisasi' => "$key->x_d%",
                    'saldo_akhir_unit' => formatRoundOrInt($key->sahir, 2),
                );
            }
            $detail[] = array(
                'id' => '',
                'kategoripenjualan' => '<b>TOTAL</b>',
                'e' => '<b>' . formatRoundOrInt($total_e, 2) . '</b>',
                'a' => '<b>' . formatRoundOrInt($total_a, 2) . '</b>',
                'b' => '<b>' . formatRoundOrInt($total_b, 2) . '</b>',
                'c1' => '<b>' . formatRoundOrInt($total_c1, 2) . '</b>',
                'c2' => '<b>' . formatRoundOrInt($total_c2, 2) . '</b>',
                'c3' => '<b>' . formatRoundOrInt($total_c3, 2) . '</b>',
                'c4' => '<b>' . formatRoundOrInt($total_c4, 2) . '</b>',
                'd' => '<b>' . formatRoundOrInt($total_d, 2) . '</b>',
                'x' => '<b>' . formatRoundOrInt($total_x, 2) . '</b>',
                'y' => '<b>' . formatRoundOrInt($total_y, 2) . '</b>',
                'n_adjustment' => '<b>' . formatRoundOrInt($total_adjusment, 2) . '</b>',
                'uraian_jahit_vs_fc_produksi' => '<b>' . (
                    $total_a != 0 ? round(($total_b / $total_a) * 100, 2) : 0
                ) . '%</b>',

                'kirim_bahan_baku_vs_uraian_fc_jahit' => '<b>' . (
                    $total_b != 0 ? round(($total_c4 / $total_b) * 100, 2) : 0
                ) . '%</b>',

                'realisasi_hasil_jahit' => '<b>' . (
                    ($total_c4 + $total_e) != 0 ? round(($total_d / ($total_c4 + $total_e)) * 100, 2) : 0
                ) . '%</b>',

                'retur_vs_realisasi' => '<b>' . (
                    $total_d != 0 ? round(($total_x / $total_d) * 100, 2) : 0
                ) . '%</b>',
                'saldo_akhir_unit' => '<b>' . formatRoundOrInt($total_saldo_akhir, 2) . '</b>',
            );
        } else if ($type == 'perunit') {
            $total_e = 0;
            $total_a = 0;
            $total_b = 0;
            $total_c1 = 0;
            $total_c2 = 0;
            $total_c3 = 0;
            $total_c4 = 0;
            $total_d = 0;
            $total_x = 0;
            $total_y = 0;
            $total_adjusment = 0;

            $total_saldo_akhir = 0;

            $no = 0;
            foreach ($query->result() as $key) {
                $no++;
                $total_e += $key->sawal;
                $total_a += $key->fc;
                $total_b += $key->urai;
                $total_c1 += $key->c1;
                $total_c2 += $key->c2;
                $total_c3 += $key->c3;
                $total_c4 += $key->c4;
                $total_d += $key->d;
                $total_x += $key->x;
                $total_y += $key->y;
                $total_adjusment += $key->n_adjustment;

                $total_saldo_akhir += $key->sahir;


                $detail[] = array(
                    'id' => $no,
                    'e_bagian_name' => $key->type_ppic,
                    'e' => formatRoundOrInt($key->sawal, 2),
                    'a' => formatRoundOrInt($key->fc, 2),
                    'b' => formatRoundOrInt($key->urai, 2),
                    'c1' => formatRoundOrInt($key->c1, 2),
                    'c2' => formatRoundOrInt($key->c2, 2),
                    'c3' => formatRoundOrInt($key->c3, 2),
                    'c4' => formatRoundOrInt($key->c4, 2),
                    'd' => formatRoundOrInt($key->d, 2),
                    'x' => formatRoundOrInt($key->x, 2),
                    'y' => formatRoundOrInt($key->y, 2),
                    'n_adjustment' => formatRoundOrInt($key->n_adjustment, 2),
                    'uraian_jahit_vs_fc_produksi' => "$key->fc_urai%",
                    'kirim_bahan_baku_vs_uraian_fc_jahit' => "$key->c4_urai%",
                    'realisasi_hasil_jahit' => "$key->d_c4%",
                    'retur_vs_realisasi' => "$key->x_d%",
                    'saldo_akhir_unit' => formatRoundOrInt($key->sahir, 2),
                );
            }
            $detail[] = array(
                'id' => '',
                'e_bagian_name' => '<b>TOTAL</b>',
                'e' => '<b>' . formatRoundOrInt($total_e, 2) . '</b>',
                'a' => '<b>' . formatRoundOrInt($total_a, 2) . '</b>',
                'b' => '<b>' . formatRoundOrInt($total_b, 2) . '</b>',
                'c1' => '<b>' . formatRoundOrInt($total_c1, 2) . '</b>',
                'c2' => '<b>' . formatRoundOrInt($total_c2, 2) . '</b>',
                'c3' => '<b>' . formatRoundOrInt($total_c3, 2) . '</b>',
                'c4' => '<b>' . formatRoundOrInt($total_c4, 2) . '</b>',
                'd' => '<b>' . formatRoundOrInt($total_d, 2) . '</b>',
                'x' => '<b>' . formatRoundOrInt($total_x, 2) . '</b>',
                'y' => '<b>' . formatRoundOrInt($total_y, 2) . '</b>',
                'n_adjustment' => '<b>' . formatRoundOrInt($total_adjusment, 2) . '</b>',
                'uraian_jahit_vs_fc_produksi' => '<b>' . (
                    $total_a != 0 ? round(($total_b / $total_a) * 100, 2) : 0
                ) . '%</b>',

                'kirim_bahan_baku_vs_uraian_fc_jahit' => '<b>' . (
                    $total_b != 0 ? round(($total_c4 / $total_b) * 100, 2) : 0
                ) . '%</b>',

                'realisasi_hasil_jahit' => '<b>' . (
                    ($total_c4 + $total_e) != 0 ? round(($total_d / ($total_c4 + $total_e)) * 100, 2) : 0
                ) . '%</b>',

                'retur_vs_realisasi' => '<b>' . (
                    $total_d != 0 ? round(($total_x / $total_d) * 100, 2) : 0
                ) . '%</b>',
                'saldo_akhir_unit' => '<b>' . formatRoundOrInt($total_saldo_akhir, 2) . '</b>',
            );
        } else if ($type == 'monthly') {

            $total_b = 0;
            $total_e = 0;
            $total_c1 = 0;
            $total_c2 = 0;
            $total_c3 = 0;
            $total_d = 0;
            $total_sahir = 0;
            $total_c4 = 0;
            $total_fc = 0;
            $total_adjusment = 0;

            $no = 0;
            foreach ($query->result() as $key) {
                $no++;

                $total_b += $key->fc;
                $total_e += $key->sawal;
                $total_c1 += $key->c1;
                $total_c2 += $key->c2;
                $total_c3 += $key->c3;
                $total_d += $key->d;
                $total_sahir += $key->sahir;
                $total_c4 += $key->c4;
                $total_fc += $key->fc;
                $total_adjusment += $key->n_adjustment;

                $detail[] = array(
                    'id' => $no,
                    'periode' => $key->periode,
                    'b' => formatRoundOrInt($key->fc, 2),
                    'e' => formatRoundOrInt($key->sawal, 2),
                    'c1' => formatRoundOrInt($key->c1, 2),
                    'c2' => formatRoundOrInt($key->c2, 2),
                    'c3' => formatRoundOrInt($key->c3, 2),
                    'd' => formatRoundOrInt($key->d, 2),
                    'saldo_akhir_unit' => formatRoundOrInt($key->sahir, 2),
                    'n_adjustment' => formatRoundOrInt($key->n_adjustment, 2),
                    'c4_fc' => $key->c4_fc . '%',
                    'd_c4' => $key->d_c4 . '%'
                );
            }
            $detail[] = array(
                'id' => '',
                'periode' => '<b>TOTAL</b>',
                'b' => formatRoundOrInt($total_b, 2),
                'e' => formatRoundOrInt($total_e, 2),
                'c1' => formatRoundOrInt($total_c1, 2),
                'c2' => formatRoundOrInt($total_c2, 2),
                'c3' => formatRoundOrInt($total_c3, 2),
                'd' => formatRoundOrInt($total_d, 2),
                'saldo_akhir_unit' => formatRoundOrInt($total_sahir, 2),
                'n_adjustment' => formatRoundOrInt($total_adjusment, 2),
                'c4_fc' => round(($total_c4 / $total_fc) * 100, 2) . '%',
                'd_c4' => round(($total_d / $total_c4) * 100, 2) . '%'
            );
        }


        $data = array(
            'total' => $sql->num_rows(),
            'totalNotFiltered' => $sql->num_rows(),
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function data_transaction()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $i_bagian = $this->input->get('i_bagian');
        $i_supplier = $this->input->get('i_supplier');
        $i_type = $this->input->get('i_type');
        $filter_packing = $this->input->get('filter_packing');
        $filter_cutting = $this->input->get('filter_cutting');
        $laporan = $this->input->get('laporan');
        $i_status = decrypt_url($this->input->get('check'));
        /** End Parameter */


        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);

        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }

        $data   = [];
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, true, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $detail = [];

        $report_type_product = [$this->FINISHING, $this->PACKING, $this->JAHIT, $this->PENGADAAN];
        $report_type_material = [$this->CUTTING, $this->PENGESETAN, $this->GREY, $this->WARPING, $this->KNITTING];
        $i_type = $this->mmaster->get_row_bagian($this->id_company, $i_bagian, 'i_type');
        $report_type = null;
        if (in_array($i_type, $report_type_product)) {
            $report_type = 'product';
        }
        if (in_array($i_type, $report_type_material)) {
            $report_type = 'material';
        }

        if ($i_bagian == 'UJ000' || $i_bagian == 'PACK00') {
            $report_type = 'product';
        }

        if ($i_bagian == 'CUT00') {
            $report_type = 'product_material';
        }

        /** override report_type, by pengadaan or pengesetan or finishing */
        if (@$this->input->get('report_type') != null) {
            $report_type = $this->input->get('report_type');
        }

        /*============================= transaksi product ===============================*/
        if ($query->num_rows() > 0 and $report_type == 'product') {

            // $g_total_quantity = 0;
            // foreach ($sql->result() as $row) {
            //     if (strtolower($row->jenis_transaksi) == 'masuk') {
            //         $g_total_quantity += $row->n_quantity;
            //     } else {
            //         $g_total_quantity -= $row->n_quantity;
            //     }
            // }

            $no = 0;
            $t_total_quantity = 0;
            $t_total_quantity_tolerance_susut = 0;
            $t_total_quantity_roll = 0;
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'id' => $no,
                    'jenis_transaksi' => $key->jenis_transaksi,
                    'e_bagian_name' => $key->e_bagian_name,
                    'i_document' => $key->i_document,
                    'i_document_om' => @$key->i_document_om,
                    'd_document' => $key->d_document,
                    'i_referensi' => $key->i_referensi,
                    'i_sj_supplier' => $key->i_sj_supplier,
                    'd_sj_supplier' => $key->d_sj_supplier,
                    'e_remark' => $key->e_remark,
                    'bagian_tujuan' => $key->bagian_tujuan,
                    'e_jenis_name' => $key->e_jenis_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'e_remark_item' => $key->e_remark_item,
                    'n_quantity' => $key->n_quantity,
                    'n_quantity_tolerance_susut' => $key->n_quantity_tolerance_susut,
                    'n_quantity_roll' => $key->n_quantity_roll,
                    'e_satuan_name' => $key->e_satuan_name,
                    'e_alasan_name' => @$key->e_alasan_name
                );

                if (strtolower($key->jenis_transaksi) == 'masuk') {
                    $t_total_quantity += $key->n_quantity;
                    $t_total_quantity_tolerance_susut += $key->n_quantity_tolerance_susut;
                    $t_total_quantity_roll += $key->n_quantity_roll;
                } else {
                    $t_total_quantity -= $key->n_quantity;
                    $t_total_quantity_tolerance_susut -= $key->n_quantity_tolerance_susut;
                    $t_total_quantity_roll -= $key->n_quantity_roll;
                }
            }

            // total per pagei pak @Alghifary dialogue, bapak punten kemarin teh JAB kan sempet ada perubahan nomor SJ ya pak. Dipenerimaan nya sudah terlanjur diterima, kalau mau dibantu dirubahin boleh ya pak￼
            // $extra_row = [];
            // $extra_row[] = [
            //     "id" => "#",
            //     'jenis_transaksi' => 'Total Per Page',
            //     'e_bagian_name' => '',
            //     'i_document' => '',
            //     'd_document' => '',
            //     'i_referensi' => '',
            //     'e_remark' => '',
            //     'bagian_tujuan' => '',
            //     'i_product_base' => '',
            //     'e_product_basename' => '',
            //     'e_color_name' => '',
            //     'e_size_name' => '',
            //     'e_remark_item' => '',
            //     'n_quantity' => $t_total_quantity,
            //     'e_satuan_name' => '',
            // ];

            // $extra_row[] = [
            //     "id" => "#",
            //     'jenis_transaksi' => 'Grand Total',
            //     'e_bagian_name' => '',
            //     'i_document' => '',
            //     'd_document' => '',
            //     'i_referensi' => '',
            //     'e_remark' => '',
            //     'bagian_tujuan' => '',
            //     'i_product_base' => '',
            //     'e_product_basename' => '',
            //     'e_color_name' => '',
            //     'e_size_name' => '',
            //     'e_remark_item' => '',
            //     'n_quantity' => $g_total_quantity,
            //     'e_satuan_name' => '',
            // ];

            // foreach ($extra_row as $row) {
            //     array_unshift($detail, $row);
            // }

        } else if (
            $query->num_rows() > 0 and
            ($report_type == 'material' || $report_type == 'benang' || $report_type == 'grey')
        ) {
            /*============================= transaksi material ===============================*/
            $no = 0;
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'id' => $no,
                    'jenis_transaksi' => $key->jenis_transaksi,
                    'e_bagian_name' => $key->e_bagian_name,
                    'i_document' => $key->i_document,
                    'i_document_om' => $key->i_document_om,
                    'd_document' => $key->d_document,
                    'i_referensi' => $key->i_referensi,
                    'i_sj_supplier' => $key->i_sj_supplier,
                    'd_sj_supplier' => $key->d_sj_supplier,
                    'e_remark' => $key->e_remark,
                    'bagian_tujuan' => $key->bagian_tujuan,
                    'e_jenis_name' => $key->e_jenis_name,
                    'i_material' => $key->i_material,
                    'e_material_name' => $key->e_material_name,
                    'e_remark_item' => $key->e_remark_item,
                    'n_quantity' => formatRoundOrInt($key->n_quantity, 2),
                    'n_quantity_tolerance_susut' => formatRoundOrInt($key->n_quantity_tolerance_susut, 2),
                    'n_quantity_roll' => formatRoundOrInt($key->n_quantity_roll, 2),
                    'e_satuan_name' => $key->e_satuan_name,
                    'company' => @$_SESSION['short'] ?? ''
                );
            }
        } else if ($query->num_rows() > 0 and $report_type == 'pengesetan' && @$this->input->get('is_barang_jadi') == '1') {
            $no = 0;
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'id' => $no,
                    'jenis_transaksi' => $key->jenis_transaksi,
                    'e_bagian_name' => $key->e_bagian_name,
                    'i_document' => $key->i_document,
                    'i_document_om' => $key->i_document_om,
                    'd_document' => $key->d_document,
                    'i_referensi' => $key->i_referensi,
                    'i_sj_supplier' => $key->i_sj_supplier,
                    'd_sj_supplier' => $key->d_sj_supplier,
                    'e_remark' => $key->e_remark,
                    'bagian_tujuan' => $key->bagian_tujuan,
                    'e_jenis_name' => $key->e_jenis_name,
                    'e_type_makloon_name' => $key->e_type_makloon_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'n_quantity' => formatRoundOrInt($key->n_quantity, 2),
                    'n_quantity_tolerance_susut' => formatRoundOrInt($key->n_quantity_tolerance_susut, 2),
                    'n_quantity_roll' => formatRoundOrInt($key->n_quantity_roll, 2),
                    'e_remark_item' => $key->e_remark_item,
                    'e_satuan_name' => $key->e_satuan_name,
                );
            }
        } else if ($query->num_rows() > 0 and $report_type == 'pengesetan') {
            $no = 0;
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'id' => $no,
                    'jenis_transaksi' => $key->jenis_transaksi,
                    'e_bagian_name' => $key->e_bagian_name,
                    'i_document' => $key->i_document,
                    'i_document_om' => $key->i_document_om,
                    'd_document' => $key->d_document,
                    'i_referensi' => $key->i_referensi,
                    'i_sj_supplier' => $key->i_sj_supplier,
                    'd_sj_supplier' => $key->d_sj_supplier,
                    'e_remark' => $key->e_remark,
                    'bagian_tujuan' => $key->bagian_tujuan,
                    'e_jenis_name' => $key->e_jenis_name,
                    'e_type_makloon_name' => $key->e_type_makloon_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'bagian' => $key->bagian,
                    'i_material' => $key->i_material,
                    'e_material_name' => $key->e_material_name,
                    'e_remark_item' => $key->e_remark_item,
                    'n_quantity' => formatRoundOrInt($key->n_quantity, 2),
                    'n_quantity_tolerance_susut' => formatRoundOrInt($key->n_quantity_tolerance_susut, 2),
                    'n_quantity_roll' => formatRoundOrInt($key->n_quantity_roll, 2),
                    'e_satuan_name' => $key->e_satuan_name,
                );
            }
        } else if ($query->num_rows() > 0 and $report_type == 'product_material') {
            /*============================= transaksi material ===============================*/
            $no = 0;
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'id' => $no,
                    'company' => $key->e_company_name,
                    'jenis_transaksi' => $key->e_jenis_transaksi,
                    'e_bagian_name' => $key->e_bagian_name,
                    'i_document' => $key->i_document,
                    'i_document_om' => $key->i_document_om,
                    'd_document' => $key->d_document,
                    'd_referensi' => $key->d_referensi,
                    'i_referensi' => $key->i_referensi,
                    'e_pengirim_penerima' => $key->e_pengirim_penerima,
                    'i_product' => $key->i_product,
                    'e_product_name' => $key->e_product_name,
                    'i_material' => $key->i_material,
                    'e_material_name' => $key->e_material_name,
                    'v_gelar' => formatRoundOrInt($key->v_gelar, 2),
                    'n_quantity_gelaran' => formatRoundOrInt($key->n_quantity_gelaran, 2),
                    'v_set' => formatRoundOrInt($key->v_set, 2),
                    'v_set_total' => formatRoundOrInt($key->v_set_total, 2),
                    'n_quantity' => formatRoundOrInt($key->n_quantity, 2),
                    'n_quantity_tolerance_susut' => formatRoundOrInt($key->n_quantity_tolerance_susut, 2),
                    'n_quantity_roll' => formatRoundOrInt($key->n_quantity_roll, 2),
                    'jumlah_komponen' => formatRoundOrInt($key->jumlah_komponen, 2),
                );
            }
        }

        $data = array(
            'total' => $sql->num_rows(),
            'totalNotFiltered' => $sql->num_rows(),
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function data_transaction_makloon()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $i_bagian = $this->input->get('i_bagian');
        $i_supplier = $this->input->get('i_supplier');
        $i_type = $this->input->get('i_type');
        $filter_packing = $this->input->get('filter_packing');
        $filter_cutting = $this->input->get('filter_cutting');
        $laporan = $this->input->get('laporan');
        $i_status = decrypt_url($this->input->get('check'));
        /** End Parameter */


        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);

        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }

        $data   = [];
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, true, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $detail = [];

        /*============================= transaksi product ===============================*/
        if ($query->num_rows() > 0) {
            $no = 0;
            $t_total_quantity = 0;
            $t_total_quantity_tolerance_susut = 0;
            $t_total_quantity_roll = 0;
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'id' => $no,
                    'jenis_transaksi' => $key->jenis_transaksi,
                    'e_bagian_name' => $key->e_bagian_name,
                    'i_document' => $key->i_document,
                    'i_document_om' => @$key->i_document_om,
                    'd_document' => $key->d_document,
                    'i_referensi' => $key->i_referensi,
                    'i_sj_supplier' => $key->i_sj_supplier,
                    'd_sj_supplier' => $key->d_sj_supplier,
                    'e_remark' => $key->e_remark,
                    'bagian_tujuan' => $key->bagian_tujuan,
                    'e_jenis_name' => $key->e_jenis_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'e_remark_item' => $key->e_remark_item,
                    'n_quantity' => $key->n_quantity,
                    'n_quantity_tolerance_susut' => $key->n_quantity_tolerance_susut,
                    'n_quantity_roll' => $key->n_quantity_roll,
                    'e_satuan_name' => $key->e_satuan_name,
                    'e_alasan_name' => @$key->e_alasan_name
                );

                if (strtolower($key->jenis_transaksi) == 'masuk') {
                    $t_total_quantity += $key->n_quantity;
                    $t_total_quantity_tolerance_susut += $key->n_quantity_tolerance_susut;
                    $t_total_quantity_roll += $key->n_quantity_roll;
                } else {
                    $t_total_quantity -= $key->n_quantity;
                    $t_total_quantity_tolerance_susut -= $key->n_quantity_tolerance_susut;
                    $t_total_quantity_roll -= $key->n_quantity_roll;
                }
            }
        }

        $data = array(
            'total' => $sql->num_rows(),
            'totalNotFiltered' => $sql->num_rows(),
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
                    'debet_tunai'       => "<span class='text-right'>" . formatRoundOrInt($key->debet_tunai, 2) . "</span>",
                    'debet_giro'        => "<span class='text-right'>" . formatRoundOrInt($key->debet_giro, 2) . "</span>",
                    'credit_tunai'      => "<span class='text-right'>" . formatRoundOrInt($key->credit_tunai, 2) . "</span>",
                    'credit_giro'       => "<span class='text-right'>" . formatRoundOrInt($key->credit_giro, 2) . "</span>",
                    'saldo_akhir_tunai' => "<span class='text-right'>" . formatRoundOrInt($key->saldo_akhir_tunai, 2) . "</span>",
                    'saldo_akhir_giro'  => "<span class='text-right'>" . formatRoundOrInt($key->saldo_akhir_giro, 2) . "</span>",
                );
            }

            $data = [
                'company' => $company->row(),
                'd_from' => $d_from,
                'd_to' => $d_to,
                'detail' => $detail
            ];
            return $this->load->view($this->global['folder'] . '/vform_print_exp_ikhp', $data);
        }


        $this->load->view($this->global['folder'] . '/vform_error');
    }

    public function download_template()
    {
        $e_mutasi_periode = $this->input->get('e_mutasi_periode');
        $i_bagian = $this->input->get('i_bagian');
        $i_supplier = $this->input->get('i_supplier');
        $i_type = $this->input->get('i_type');
        $id_laporan = $this->input->get('id_laporan');
        $title = $this->input->get('title');

        switch ($id_laporan) {
            case 'exp_packing':
                $this->excel_exp_packing();
                break;

            case 'exp_mutasi':
                $this->export_template_excel_mutasi($i_bagian, $e_mutasi_periode);
                break;

            case 'exp_mutasi_makloon':
                $this->export_template_excel_mutasi_makloon($i_supplier, $i_type, $e_mutasi_periode);
                break;

            default:
                break;
        }
    }

    public function upload_template()
    {
        ini_set('memory_limit', '1024M');

        $e_mutasi_periode = $this->input->post('e_mutasi_periode');
        $e_mutasi_periode = str_replace("-", "", $e_mutasi_periode);
        $i_bagian = $this->input->post('i_bagian');
        $i_supplier = $this->input->post('i_supplier');
        $id_laporan = $this->input->post('id_laporan');
        $i_type = $this->input->post('i_type');

        $config = array(
            'upload_path'   => "./import/fcproduksi/",
            'allowed_types' => "xlsx",
            'file_name'     => "UPLOAD_FILE_MUTASI_STOK.xlsx",
            'overwrite'     => true,
            'detect_mime'   => true
        );

        $this->load->library('upload', $config);
        // Override the MIME types in the upload library
        // $this->upload->mimes = $custom_mimes;

        if (!$this->upload->do_upload("file")) {
            var_dump($this->upload->error_msg);
            echo 'error';
            return;
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        switch ($id_laporan) {
            case 'exp_packing':
                $response = $this->import_exp_packing($config, $response, $i_bagian, $e_mutasi_periode);
                break;

            case 'exp_mutasi':
                $response = $this->import_exp_mutasi($config, $response, $i_bagian, $e_mutasi_periode);
                break;

            case 'exp_mutasi_makloon':
                $response = $this->import_exp_mutasi_makloon($config, $response, $i_supplier, $i_type, $e_mutasi_periode);
                break;

            default:
                break;
        }

        echo json_encode($response);
    }

    private function excel_exp_packing()
    {
        $spreadsheet = new Spreadsheet;
        $sharedStyle = new Style();
        $sharedStyle->applyFromArray(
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

        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('A', 'G') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $validation = $spreadsheet->getActiveSheet()->getCell("F1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(1);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Barang')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')
            ->setCellValue('G1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product($this->id_company);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_product_base)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_remark)
                ->setCellValue("G$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:G$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("G2:G$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("G2:G$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_import_mutasi_stok_packing.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    private function import_exp_packing($config, $response, $i_bagian, $e_mutasi_periode)
    {
        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('A');

        $dataUpload = [];
        for ($n = 2; $n <= $hrow; $n++) {
            $id_product = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
            $i_product_base = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue());
            $n_saldo_awal = $spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue();
            $n_saldo_awal_repair = $spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue();

            if (!is_numeric($n_saldo_awal)) $n_saldo_awal = '';

            if (!is_numeric($n_saldo_awal_repair)) $n_saldo_awal = '';

            if (($n_saldo_awal == '' or $n_saldo_awal == null)
                and
                ($n_saldo_awal_repair == '' or $n_saldo_awal_repair == null)
            ) {
                continue;
            }

            $item = [
                'id_product' => $id_product,
                'i_product_base' => $i_product_base,
                'n_saldo_awal' => $n_saldo_awal,
                'n_saldo_awal_repair' => $n_saldo_awal_repair
            ];

            $dataUpload[] = $item;
        }
        // var_dump($dataUpload); die();

        if (!empty($dataUpload)) {
            $this->db->trans_begin();
            $this->mmaster->update_exp_packing($dataUpload, $this->id_company, $i_bagian, $e_mutasi_periode);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Mutasi Stok Packing, Company:' . $this->id_company . ', Bagian:' . $i_bagian, ', periode:', $e_mutasi_periode);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
            }
        }

        return $response;
    }

    public function import_exp_mutasi($config, $response, $i_bagian, $e_mutasi_periode)
    {
        $data_product = [];
        $data_material = [];

        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);

        $total_sheet = $spreadsheet->getSheetCount();

        for ($i = 0; $i < $total_sheet; $i++) {

            $spreadsheet->setActiveSheetIndex($i);
            $spreadsheet->getSheet($i);
            $sheetname = $spreadsheet->getSheetNames()[$i];

            $sheet = $spreadsheet->getSheet($i);
            $hrow = $sheet->getHighestDataRow('A');

            if (strtolower($sheetname) == 'produk') {
                for ($n = 2; $n <= $hrow; $n++) {
                    $id_product = $spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue();
                    $i_product = $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue();
                    $n_saldo_awal = $spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue();

                    if (!is_numeric($n_saldo_awal)) $n_saldo_awal = '';

                    // kondisi khusus pengesetan
                    $n_saldo_awal_pengesetan = $spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue();
                    if ($n_saldo_awal_pengesetan != '') {
                        $n_saldo_awal = $n_saldo_awal_pengesetan;
                    }

                    $n_saldo_awal_repair = $spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue();
                    if (!is_numeric($n_saldo_awal_repair)) $n_saldo_awal_repair = '';
                    // var_dump($n_saldo_awal, $n_saldo_awal_repair);

                    if (($n_saldo_awal == '' or $n_saldo_awal == null)
                        and
                        ($n_saldo_awal_repair == '' or $n_saldo_awal_repair == null)
                    ) {
                        continue;
                    }

                    $item = [
                        'id_product' => $id_product,
                        'i_product' => $i_product,
                        'n_saldo_awal' => $n_saldo_awal,
                        'n_saldo_awal_repair' => $n_saldo_awal_repair
                    ];

                    $data_product[] = $item;
                }
            }

            if (strtolower($sheetname) == 'material') {
                for ($n = 2; $n <= $hrow; $n++) {
                    $id_material = $spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue();
                    $i_material = $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue();

                    // if ($n_saldo_awal <= 0) {
                    if ($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue() == '') {
                        continue;
                    }

                    $n_saldo_awal = (float) $spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue();


                    $item = [
                        'id_material' => $id_material,
                        'i_material' => $i_material,
                        'n_saldo_awal' => $n_saldo_awal
                    ];

                    $data_material[] = $item;
                }
            }
        }

        $response['message'] = 'Data Kosong';

        if (!empty($data_product) || !empty($data_material)) {
            $this->db->trans_begin();

            switch ($i_bagian) {
                case in_array($i_bagian, $this->get_list_i_bagian($this->PENGADAAN)): {
                        $this->mmaster->import_saldo_pengadaan($data_product, $this->id_company, $i_bagian, $e_mutasi_periode);
                        $this->mmaster->import_saldo_material($data_material, $this->id_company, $i_bagian, $e_mutasi_periode);
                        break;
                    }

                case in_array($i_bagian, $this->get_list_i_bagian($this->FINISHING)): {
                        $this->mmaster->import_saldo_finishing($data_product, $this->id_company, $i_bagian, $e_mutasi_periode);
                        $this->mmaster->import_saldo_material($data_material, $this->id_company, $i_bagian, $e_mutasi_periode);
                        break;
                    }

                case in_array($i_bagian, /* ['PACK01', 'UP001', 'PCK002', 'PCK001', 'JHB01'] */ $this->mmaster->list_bagian_unit_packing): {
                        $this->mmaster->import_saldo_packing($data_product, $this->id_company, $i_bagian, $e_mutasi_periode);
                        break;
                    }

                case in_array($i_bagian, $this->get_list_i_bagian($this->PENGESETAN)): {
                        $this->mmaster->import_saldo_pengesetan($data_product, $this->id_company, $i_bagian, $e_mutasi_periode);
                        break;
                    }

                case in_array($i_bagian, $this->mmaster->list_bagian_unit_jahit): {
                        $this->mmaster->import_saldo_jahit($data_product, $this->id_company, $i_bagian, $e_mutasi_periode);
                        break;
                    }

                default:
                    break;
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Import mutaasi, Company:' . $this->id_company . ', Bagian:' . $i_bagian, ', periode:', $e_mutasi_periode);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
            }
        }

        return $response;
    }

    public function import_exp_mutasi_makloon($config, $response, $i_supplier, $i_type, $e_mutasi_periode)
    {
        $data_product = [];
        $data_material = [];

        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);

        $total_sheet = $spreadsheet->getSheetCount();

        for ($i = 0; $i < $total_sheet; $i++) {

            $spreadsheet->setActiveSheetIndex($i);
            $spreadsheet->getSheet($i);
            $sheetname = $spreadsheet->getSheetNames()[$i];

            $sheet = $spreadsheet->getSheet($i);
            $hrow = $sheet->getHighestDataRow('A');

            if (strtolower($sheetname) == 'produk') {
                for ($n = 2; $n <= $hrow; $n++) {
                    $id_product = $spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue();
                    $i_product = $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue();
                    $n_saldo_awal = $spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue();

                    $item = [
                        'id_product' => $id_product,
                        'i_product' => $i_product,
                        'n_saldo_awal' => $n_saldo_awal,
                    ];

                    $data_product[] = $item;
                }
            }
        }

        $response['message'] = 'Data Kosong';

        if (!empty($data_product)) {
            $this->db->trans_begin();

            /* switch ($i_supplier) {
                case $i_type == $this->JAHIT: {
                    $this->mmaster->import_saldo_makloon($data_product, $this->id_company, $i_supplier, $i_type, $e_mutasi_periode);
                    break;
                }

                case $i_type == $this->PACKING: {
                    $this->mmaster->import_saldo_makloon($data_product, $this->id_company, $i_supplier, $i_type, $e_mutasi_periode);
                    break;
                }

                default:break;
            }   */

            $this->mmaster->import_saldo_makloon($data_product, $this->id_company, $i_supplier, $i_type, $e_mutasi_periode);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Import mutaasi, Company:' . $this->id_company . ', Supplier:' . $i_supplier, ', periode:', $e_mutasi_periode);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
            }
        }

        return $response;
    }

    public function export_laporan_pengadaan()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $i_bagian = $this->input->post('i_bagian');
        $laporan = $this->input->post('laporan');
        $i_status = decrypt_url($this->input->post('check'));
        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);
        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
        $nama_file = "";
        $ada_data = true;
        /** End Parameter */

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet();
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

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $lima = 5;

        $headers = [];
        $headers[] = [
            'No',
            'IN/OUT',
            'Bagian',
            'No. Dokumen',
            'No. Dokumen OM',
            'Tgl. Dokumen',
            'No. Referensi',
            'No. SJ Supplier',
            'Tgl SJ Supplier',
            'Pengirim / Penerima',
            'Jenis Barang',
            'Keterangan',
            'Kode Barang',
            'Nama Barang',
            'Warna',
            'Size',
            'keterangan (Item)',
            'Quantity',
            'Satuan'
        ];
        $headers[] = [
            'No',
            'IN/OUT',
            'Bagian',
            'No. Dokumen',
            'Tgl. Dokumen',
            'No. Referensi',
            'No. SJ Supplier',
            'Tgl SJ Supplier',
            'Pengirim / Penerima',
            'Jenis Barang',
            'Kode Material',
            'Nama Material',
            'keterangan (Item)',
            'Quantity',
            'Satuan'
        ];

        $index_sheet = 0;
        foreach ($headers as $header) {

            $sheettitle = 'product';
            if ($index_sheet == 1) {
                $spreadsheet->createSheet($index_sheet);
                $_GET['report_type'] = 'material';
                $sheettitle = 'material';
            }

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex($index_sheet)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRANSAKSI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle($sheettitle);

            $h = 5;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex($index_sheet)->setCellValue($abjad[$i] . $h, $header[$i]);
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

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;

                    if (in_array('Kode Barang', $header)) {
                        $isi = [
                            $no,
                            $row->jenis_transaksi,
                            $row->e_bagian_name,
                            $row->i_document,
                            $row->i_document_om,
                            $row->d_document,
                            $row->i_referensi,
                            $row->i_sj_supplier,
                            $row->d_sj_supplier,
                            $row->bagian_tujuan,
                            $row->e_jenis_name,
                            $row->e_remark,
                            $row->i_product_base,
                            $row->e_product_basename,
                            $row->e_color_name,
                            $row->e_size_name,
                            $row->e_remark_item,
                            $row->n_quantity,
                            $row->e_satuan_name
                        ];
                    } else {
                        $isi = [
                            $no,
                            $row->jenis_transaksi,
                            $row->e_bagian_name,
                            $row->i_document,
                            $row->d_document,
                            $row->i_referensi,
                            $row->i_sj_supplier,
                            $row->d_sj_supplier,
                            $row->bagian_tujuan,
                            $row->e_jenis_name,
                            $row->i_material,
                            $row->e_material_name,
                            $row->e_remark_item,
                            $row->n_quantity,
                            $row->e_satuan_name
                        ];
                    }

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex($index_sheet)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            }

            $index_sheet++;
        }


        $nama_file = "Transaksi_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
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

    public function export_laporan_pengesetan()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $i_bagian = $this->input->post('i_bagian');
        $laporan = $this->input->post('laporan');
        $i_status = decrypt_url($this->input->post('check'));
        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);
        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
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

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $lima = 5;

        $header = [
            'No',
            'IN/OUT',
            'Bagian',
            'No. Dokumen',
            'No. Dokumen OM',
            'Tgl. Dokumen',
            'No. Referensi',
            'No. SJ Supplier',
            'Tgl SJ Supplier',
            'Pengirim / Penerima',
            'Jenis Barang',
            'Jenis Makloon',
            'Kode Barang',
            'Nama Barang',
            'Warna',
            'Size',
            'Bagian',
            'Kode Material',
            'Material',
            'keterangan (Item)',
            'Quantity',
            'Satuan'
        ];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN TRANSAKSI")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Panel');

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

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $isi = [
                    $no,
                    $row->jenis_transaksi,
                    $row->e_bagian_name,
                    $row->i_document,
                    @$row->i_document_om,
                    $row->d_document,
                    $row->i_referensi,
                    $row->i_sj_supplier,
                    $row->d_sj_supplier,
                    $row->bagian_tujuan,
                    $row->e_jenis_name,
                    $row->e_type_makloon_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->bagian,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_remark_item,
                    $row->n_quantity,
                    $row->e_satuan_name
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                }
                $j++;
            }
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $j);

        /** sheet barang jadi */
        $spreadsheet->createSheet(1);
        $spreadsheet->setActiveSheetIndex(1);
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN TRANSAKSI PENGESETAN BARANG JADI")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('barang_jadi');

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $lima = 5;

        $header = [
            'No',
            'IN/OUT',
            'Bagian',
            'No. Dokumen',
            'No. Dokumen OM',
            'Tgl. Dokumen',
            'No. Referensi',
            'No. SJ Supplier',
            'Tgl SJ Supplier',
            'Pengirim / Penerima',
            'Jenis Barang',
            'Jenis Makloon',
            'Kode Barang',
            'Nama Barang',
            'Warna',
            'Size',
            'Quantity',
            'Satuan',
            'keterangan (Item)'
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
        $j = 6;
        $x = 6;
        $no = 0;

        $_GET['is_barang_jadi'] = 1;
        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $isi = [
                    $no,
                    $row->jenis_transaksi,
                    $row->e_bagian_name,
                    $row->i_document,
                    @$row->i_document_om,
                    $row->d_document,
                    $row->i_referensi,
                    $row->i_sj_supplier,
                    $row->d_sj_supplier,
                    $row->bagian_tujuan,
                    $row->e_jenis_name,
                    $row->e_type_makloon_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->n_quantity,
                    $row->e_satuan_name,
                    $row->e_remark_item
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                }
                $j++;
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $j);
        }

        $nama_file = "Transaksi_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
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

    public function export_laporan_finishing()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $i_bagian = $this->input->post('i_bagian');
        $laporan = $this->input->post('laporan');
        $i_status = decrypt_url($this->input->post('check'));
        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);
        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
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

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $lima = 5;

        $headers = [];
        $headers[] = [
            'No',
            'IN/OUT',
            'Bagian',
            'No. Dokumen',
            'No. Dokumen OM',
            'Tgl. Dokumen',
            'No. Referensi',
            'No. SJ Supplier',
            'Tgl SJ Supplier',
            'Pengirim / Penerima',
            'Jenis Barang',
            'Keterangan',
            'Kode Barang',
            'Nama Barang',
            'Warna',
            'Size',
            'keterangan (Item)',
            'Quantity',
            'Satuan',
            'Alasan (Retur)'
        ];
        $headers[] = [
            'No',
            'IN/OUT',
            'Bagian',
            'No. Dokumen',
            'No. Dokumen OM',
            'Tgl. Dokumen',
            'No. Referensi',
            'No. SJ Supplier',
            'Tgl SJ Supplier',
            'Pengirim / Penerima',
            'Jenis Barang',
            'Kode Material',
            'Nama Material',
            'keterangan (Item)',
            'Quantity',
            'Satuan'
        ];

        $index_sheet = 0;
        foreach ($headers as $header) {

            $sheettitle = 'product';
            if ($index_sheet == 1) {
                $spreadsheet->createSheet($index_sheet);
                $_GET['report_type'] = 'material';
                $sheettitle = 'material';
            }

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex($index_sheet)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRANSAKSI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle($sheettitle);

            $h = 5;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex($index_sheet)->setCellValue($abjad[$i] . $h, $header[$i]);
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

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;

                    if (in_array('Kode Barang', $header)) {
                        $isi = [
                            $no,
                            $row->jenis_transaksi,
                            $row->e_bagian_name,
                            $row->i_document,
                            $row->i_document_om,
                            $row->d_document,
                            $row->i_referensi,
                            $row->i_sj_supplier,
                            $row->d_sj_supplier,
                            $row->bagian_tujuan,
                            $row->e_jenis_name,
                            $row->e_remark,
                            $row->i_product_base,
                            $row->e_product_basename,
                            $row->e_color_name,
                            $row->e_size_name,
                            $row->e_remark_item,
                            $row->n_quantity,
                            $row->e_satuan_name,
                            @$row->e_alasan_name
                        ];
                    } else {
                        $isi = [
                            $no,
                            $row->jenis_transaksi,
                            $row->e_bagian_name,
                            $row->i_document,
                            $row->i_document_om,
                            $row->d_document,
                            $row->i_referensi,
                            $row->i_sj_supplier,
                            $row->d_sj_supplier,
                            $row->bagian_tujuan,
                            $row->e_jenis_name,
                            $row->i_material,
                            $row->e_material_name,
                            $row->e_remark_item,
                            $row->n_quantity,
                            $row->e_satuan_name
                        ];
                    }

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex($index_sheet)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            }

            $index_sheet++;
        }


        $nama_file = "Transaksi_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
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

    public function export_laporan_cutting()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $i_bagian = $this->input->post('i_bagian');
        $laporan = $this->input->post('laporan');
        $i_status = decrypt_url($this->input->post('check'));
        $filter_packing = $this->input->post('filter_packing');
        $filter_cutting = $this->input->post('filter_cutting');
        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);
        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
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

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $lima = 5;

        $headers = [];
        $headers[] = [
            'No',
            'Perusahaan',
            'IN/OUT',
            'Bagian',
            'No. Dokumen',
            'Tgl. Dokumen',
            'Tgl. Referensi',
            'No. Referensi',
            'Pengirim / Penerima',
            'Kode Barang',
            'Nama Barang',
            'Kode Material',
            'Nama Material',
            'Panjanga Gelaran',
            'Quantity Gelaran',
            'Qty Set Per Marker',
            'Total Qty Set',
            'Total Qty Marker',
            'Jumlah Komponen'
        ];

        $index_sheet = 0;
        foreach ($headers as $header) {

            $sheettitle = 'product';

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex($index_sheet)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRANSAKSI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle($sheettitle);

            $h = 5;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex($index_sheet)->setCellValue($abjad[$i] . $h, $header[$i]);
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

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;

                    $isi = [
                        $no,
                        $row->e_company_name,
                        $row->e_jenis_transaksi,
                        $row->e_bagian_name,
                        $row->i_document,
                        $row->d_document,
                        $row->d_referensi,
                        $row->i_referensi,
                        $row->e_pengirim_penerima,
                        $row->i_product,
                        $row->e_product_name,
                        $row->i_material,
                        $row->e_material_name,
                        $row->v_gelar,
                        $row->n_quantity_gelaran,
                        $row->v_set,
                        @$row->v_set_total,
                        $row->n_quantity,
                        $row->jumlah_komponen
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex($index_sheet)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            }

            $index_sheet++;
        }


        $nama_file = "Transaksi_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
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

    private function detail_exp_mutasi_makloon_jahit($sql, $query, $detail = [], $dfrom = '', $dto = '', $i_bagian = '', $i_type = '', $i_supplier = '')
    {
        if ($query->num_rows() > 0) {
            $no = 0;
            $g_total_saldo_awal = 0;
            $g_total_masuk = 0;
            $g_total_keluar = 0;
            $g_total_retur = 0;
            $g_total_saldo_akhir = 0;
            $g_total_so = 0;
            $g_total_selisih = 0;
            foreach ($sql->result() as $key) {
                $g_total_saldo_awal += (float) $key->n_saldo_awal;
                $g_total_masuk += (float) $key->n_masuk;
                $g_total_keluar += (float) $key->n_keluar;
                $g_total_retur += (float) $key->n_retur;
                $g_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $g_total_so += (float) $key->n_so;
                $g_total_selisih += (float) $key->n_selisih;
            }
            $t_total_saldo_awal = 0;
            $t_total_masuk = 0;
            $t_total_keluar = 0;
            $t_total_retur = 0;
            $t_total_saldo_akhir = 0;
            $t_total_so = 0;
            $t_total_selisih = 0;
            foreach ($query->result() as $key) {
                $no++;
                /** action detail */
                $params = [];
                if ($dfrom != '' && $dto != '' && ($i_bagian != '' || $i_type != '')) {
                    $params = [
                        'id_product_material_panel' => $key->id_product_base,
                        'd_from'                    => $dfrom,
                        'd_to'                      => $dto,
                        'i_bagian'                  => $i_bagian,
                        'i_type'                    => $i_type,
                        'i_supplier'                => $key->id_supplier,
                        'report_type'               => null,
                        'laporan'                   => null,
                        'check'                     => null,
                    ];
                }
                $params = json_encode($params);

                $html = <<<HTML
                    <span><a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail_external($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
                HTML;

                $detail[] = array(
                    'id' => $no,
                    'e_supplier_name' => $key->e_supplier_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal, 2),
                    'n_masuk' => formatRoundOrInt($key->n_masuk, 2),
                    'n_keluar' => formatRoundOrInt($key->n_keluar, 2),
                    'n_retur' => formatRoundOrInt($key->n_retur, 2),
                    'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir, 2),
                    'n_so' => formatRoundOrInt($key->n_so, 2),
                    'n_selisih' => formatRoundOrInt($key->n_selisih, 2),
                    'action' => $html,
                );

                $t_total_saldo_awal += (float) $key->n_saldo_awal;
                $t_total_masuk += (float) $key->n_masuk;
                $t_total_keluar += (float) $key->n_keluar;
                $t_total_retur += (float) $key->n_retur;
                $t_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $t_total_so += (float) $key->n_so;
                $t_total_selisih += (float) $key->n_selisih;
            }

            // total per page
            $extra_row = [];
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Total Per Page',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($t_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($t_total_masuk, 2),
                'n_keluar' => formatRoundOrInt($t_total_keluar, 2),
                'n_retur' => formatRoundOrInt($t_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($t_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($t_total_so, 2),
                'n_selisih' => formatRoundOrInt($t_total_selisih, 2),
                'action' => '',
            ];

            // Grand total
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Grand Total',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($g_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($g_total_masuk, 2),
                'n_keluar' => formatRoundOrInt($g_total_keluar, 2),
                'n_retur' => formatRoundOrInt($g_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($g_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($g_total_so, 2),
                'n_selisih' => formatRoundOrInt($g_total_selisih, 2),
                'action' => '',
            ];

            foreach ($extra_row as $row) {
                array_unshift($detail, $row);
            }
        }

        return $detail;
    }

    private function detail_exp_mutasi_makloon_packing($sql, $query, $detail = [], $dfrom = '', $dto = '', $i_bagian = '', $i_type = '', $i_supplier = '')
    {
        if ($query->num_rows() > 0) {
            $no = 0;
            $g_total_saldo_awal = 0;
            $g_total_masuk = 0;
            $g_total_keluar = 0;
            $g_total_retur = 0;
            $g_total_saldo_akhir = 0;
            $g_total_so = 0;
            $g_total_selisih = 0;
            foreach ($sql->result() as $key) {
                $g_total_saldo_awal += (float) $key->n_saldo_awal;
                $g_total_masuk += (float) $key->n_masuk;
                $g_total_keluar += (float) $key->n_keluar;
                $g_total_retur += (float) $key->n_retur;
                $g_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $g_total_so += (float) $key->n_so;
                $g_total_selisih += (float) $key->n_selisih;
            }
            $t_total_saldo_awal = 0;
            $t_total_masuk = 0;
            $t_total_keluar = 0;
            $t_total_retur = 0;
            $t_total_saldo_akhir = 0;
            $t_total_so = 0;
            $t_total_selisih = 0;
            foreach ($query->result() as $key) {
                $no++;
                /** action detail */
                $params = [];
                if ($dfrom != '' && $dto != '' && $i_type != '') {
                    $params = [
                        'id_product_material_panel' => $key->id_product_base,
                        'd_from'                    => $dfrom,
                        'd_to'                      => $dto,
                        'i_bagian'                  => $i_bagian,
                        'i_type'                    => $i_type,
                        'i_supplier'                => $key->id_supplier,
                        'report_type'               => null,
                        'laporan'                   => null,
                        'check'                     => null,
                    ];
                }
                $params = json_encode($params);

                $html = <<<HTML
                    <span><a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail_external($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
                HTML;

                $detail[] = array(
                    'id' => $no,
                    'e_supplier_name' => $key->e_supplier_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal, 2),
                    'n_masuk' => formatRoundOrInt($key->n_masuk, 2),
                    'n_keluar' => formatRoundOrInt($key->n_keluar, 2),
                    'n_retur' => formatRoundOrInt($key->n_retur, 2),
                    'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir, 2),
                    'n_so' => formatRoundOrInt($key->n_so, 2),
                    'n_selisih' => formatRoundOrInt($key->n_selisih, 2),
                    'action' => $html,
                );

                $t_total_saldo_awal += (float) $key->n_saldo_awal;
                $t_total_masuk += (float) $key->n_masuk;
                $t_total_keluar += (float) $key->n_keluar;
                $t_total_retur += (float) $key->n_retur;
                $t_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $t_total_so += (float) $key->n_so;
                $t_total_selisih += (float) $key->n_selisih;
            }

            // total per page
            $extra_row = [];
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Total Per Page',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($t_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($t_total_masuk, 2),
                'n_keluar' => formatRoundOrInt($t_total_keluar, 2),
                'n_retur' => formatRoundOrInt($t_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($t_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($t_total_so, 2),
                'n_selisih' => formatRoundOrInt($t_total_selisih, 2),
                'action' => '',
            ];

            // Grand total
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Grand Total',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($g_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($g_total_masuk, 2),
                'n_keluar' => formatRoundOrInt($g_total_keluar, 2),
                'n_retur' => formatRoundOrInt($g_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($g_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($g_total_so, 2),
                'n_selisih' => formatRoundOrInt($g_total_selisih, 2),
                'action' => '',
            ];

            foreach ($extra_row as $row) {
                array_unshift($detail, $row);
            }
        }

        return $detail;
    }

    private function detail_exp_mutasi_makloon_grey($sql, $query, $detail = [], $dfrom = '', $dto = '', $i_bagian = '', $i_type = '', $i_supplier = '')
    {
        if ($query->num_rows() > 0) {
            $no = 0;
            $g_total_saldo_awal = 0;
            $g_total_masuk = 0;
            $g_total_masuk_lain = 0;
            $g_total_keluar = 0;
            $g_total_keluar_lain = 0;
            $g_total_retur = 0;
            $g_total_saldo_akhir = 0;
            $g_total_so = 0;
            $g_total_selisih = 0;
            foreach ($sql->result() as $key) {
                $g_total_saldo_awal += (float) $key->n_saldo_awal;
                $g_total_masuk += (float) $key->n_masuk;
                $g_total_masuk_lain += (float) $key->n_masuk_lain;
                $g_total_keluar += (float) $key->n_keluar;
                $g_total_keluar_lain += (float) $key->n_keluar_lain;
                $g_total_retur += (float) $key->n_retur;
                $g_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $g_total_so += (float) $key->n_so;
                $g_total_selisih += (float) $key->n_selisih;
            }
            $t_total_saldo_awal = 0;
            $t_total_masuk = 0;
            $t_total_masuk_lain = 0;
            $t_total_keluar = 0;
            $t_total_keluar_lain = 0;
            $t_total_retur = 0;
            $t_total_saldo_akhir = 0;
            $t_total_so = 0;
            $t_total_selisih = 0;
            foreach ($query->result() as $key) {
                $no++;
                /** action detail */
                $params = [];
                if ($dfrom != '' && $dto != '' && $i_type != '') {
                    $params = [
                        'id_product_material_panel' => $key->id_product_base,
                        'd_from'                    => $dfrom,
                        'd_to'                      => $dto,
                        'i_bagian'                  => $i_bagian,
                        'i_type'                    => $i_type,
                        'i_supplier'                => $key->id_supplier,
                        'report_type'               => null,
                        'laporan'                   => null,
                        'check'                     => null,
                    ];
                }
                $params = json_encode($params);

                $html = <<<HTML
                    <span><a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail_external($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
                HTML;

                $detail[] = array(
                    'id' => $no,
                    'e_supplier_name' => $key->e_supplier_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal, 2),
                    'n_masuk' => formatRoundOrInt($key->n_masuk, 2),
                    'n_masuk_lain' => formatRoundOrInt($key->n_masuk_lain, 2),
                    'n_keluar' => formatRoundOrInt($key->n_keluar, 2),
                    'n_keluar_lain' => formatRoundOrInt($key->n_keluar_lain, 2),
                    'n_retur' => formatRoundOrInt($key->n_retur, 2),
                    'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir, 2),
                    'n_so' => formatRoundOrInt($key->n_so, 2),
                    'n_selisih' => formatRoundOrInt($key->n_selisih, 2),
                    'action' => $html,
                );

                $t_total_saldo_awal += (float) $key->n_saldo_awal;
                $t_total_masuk += (float) $key->n_masuk;
                $t_total_masuk_lain += (float) $key->n_masuk_lain;
                $t_total_keluar += (float) $key->n_keluar;
                $t_total_keluar_lain += (float) $key->n_keluar_lain;
                $t_total_retur += (float) $key->n_retur;
                $t_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $t_total_so += (float) $key->n_so;
                $t_total_selisih += (float) $key->n_selisih;
            }

            // total per page
            $extra_row = [];
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Total Per Page',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($t_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($t_total_masuk, 2),
                'n_masuk_lain' => formatRoundOrInt($t_total_masuk_lain, 2),
                'n_keluar' => formatRoundOrInt($t_total_keluar, 2),
                'n_keluar_lain' => formatRoundOrInt($t_total_keluar_lain, 2),
                'n_retur' => formatRoundOrInt($t_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($t_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($t_total_so, 2),
                'n_selisih' => formatRoundOrInt($t_total_selisih, 2),
                'action' => '',
            ];

            // Grand total
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Grand Total',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($g_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($g_total_masuk, 2),
                'n_masuk_lain' => formatRoundOrInt($g_total_masuk_lain, 2),
                'n_keluar' => formatRoundOrInt($g_total_keluar, 2),
                'n_keluar_lain' => formatRoundOrInt($g_total_keluar_lain, 2),
                'n_retur' => formatRoundOrInt($g_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($g_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($g_total_so, 2),
                'n_selisih' => formatRoundOrInt($g_total_selisih, 2),
                'action' => '',
            ];

            foreach ($extra_row as $row) {
                array_unshift($detail, $row);
            }
        }

        return $detail;
    }

    private function detail_exp_mutasi_makloon_pengesetan($sql, $query, $detail = [], $dfrom = '', $dto = '', $i_bagian = '', $i_type = '', $i_supplier = '')
    {
        if ($query->num_rows() > 0) {
            $no = 0;
            $g_total_saldo_awal = 0;
            $g_total_masuk = 0;
            $g_total_keluar = 0;
            $g_total_retur = 0;
            $g_total_saldo_akhir = 0;
            $g_total_so = 0;
            $g_total_selisih = 0;
            foreach ($sql->result() as $key) {
                $g_total_saldo_awal += (float) $key->n_saldo_awal;
                $g_total_masuk += (float) $key->n_masuk;
                $g_total_keluar += (float) $key->n_keluar;
                $g_total_retur += (float) $key->n_retur;
                $g_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $g_total_so += (float) $key->n_so;
                $g_total_selisih += (float) $key->n_selisih;
            }
            $t_total_saldo_awal = 0;
            $t_total_masuk = 0;
            $t_total_keluar = 0;
            $t_total_retur = 0;
            $t_total_saldo_akhir = 0;
            $t_total_so = 0;
            $t_total_selisih = 0;
            foreach ($query->result() as $key) {
                $no++;
                /** action detail */
                $params = [];
                if ($dfrom != '' && $dto != '' && $i_type != '') {
                    $params = [
                        'id_product_material_panel' => $key->id_product_base,
                        'd_from'                    => $dfrom,
                        'd_to'                      => $dto,
                        'i_bagian'                  => $i_bagian,
                        'i_type'                    => $i_type,
                        'i_supplier'                => $key->id_supplier,
                        'report_type'               => null,
                        'laporan'                   => null,
                        'check'                     => null,
                    ];
                }
                $params = json_encode($params);

                $html = <<<HTML
                    <span><a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail_external($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
                HTML;

                $detail[] = array(
                    'id' => $no,
                    'e_supplier_name' => $key->e_supplier_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal, 2),
                    'n_masuk' => formatRoundOrInt($key->n_masuk, 2),
                    'n_keluar' => formatRoundOrInt($key->n_keluar, 2),
                    'n_retur' => formatRoundOrInt($key->n_retur, 2),
                    'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir, 2),
                    'n_so' => formatRoundOrInt($key->n_so, 2),
                    'n_selisih' => formatRoundOrInt($key->n_selisih, 2),
                    'action' => $html,
                );

                $t_total_saldo_awal += (float) $key->n_saldo_awal;
                $t_total_masuk += (float) $key->n_masuk;
                $t_total_keluar += (float) $key->n_keluar;
                $t_total_retur += (float) $key->n_retur;
                $t_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $t_total_so += (float) $key->n_so;
                $t_total_selisih += (float) $key->n_selisih;
            }

            // total per page
            $extra_row = [];
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Total Per Page',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($t_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($t_total_masuk, 2),
                'n_keluar' => formatRoundOrInt($t_total_keluar, 2),
                'n_retur' => formatRoundOrInt($t_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($t_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($t_total_so, 2),
                'n_selisih' => formatRoundOrInt($t_total_selisih, 2),
                'action' => '',
            ];

            // Grand total
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Grand Total',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($g_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($g_total_masuk, 2),
                'n_keluar' => formatRoundOrInt($g_total_keluar, 2),
                'n_retur' => formatRoundOrInt($g_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($g_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($g_total_so, 2),
                'n_selisih' => formatRoundOrInt($g_total_selisih, 2),
                'action' => '',
            ];

            foreach ($extra_row as $row) {
                array_unshift($detail, $row);
            }
        }

        return $detail;
    }

    private function detail_exp_mutasi_makloon_finishing($sql, $query, $detail = [], $dfrom = '', $dto = '', $i_bagian = '', $i_type = '', $i_supplier = '')
    {
        if ($query->num_rows() > 0) {
            $no = 0;
            $g_total_saldo_awal = 0;
            $g_total_masuk = 0;
            $g_total_keluar = 0;
            $g_total_retur = 0;
            $g_total_saldo_akhir = 0;
            $g_total_so = 0;
            $g_total_selisih = 0;
            foreach ($sql->result() as $key) {
                $g_total_saldo_awal += (float) $key->n_saldo_awal;
                $g_total_masuk += (float) $key->n_masuk;
                $g_total_keluar += (float) $key->n_keluar;
                $g_total_retur += (float) $key->n_retur;
                $g_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $g_total_so += (float) $key->n_so;
                $g_total_selisih += (float) $key->n_selisih;
            }
            $t_total_saldo_awal = 0;
            $t_total_masuk = 0;
            $t_total_keluar = 0;
            $t_total_retur = 0;
            $t_total_saldo_akhir = 0;
            $t_total_so = 0;
            $t_total_selisih = 0;
            foreach ($query->result() as $key) {
                $no++;
                /** action detail */
                $params = [];
                if ($dfrom != '' && $dto != '' && $i_type != '') {
                    $params = [
                        'id_product_material_panel' => $key->id_product_base,
                        'd_from'                    => $dfrom,
                        'd_to'                      => $dto,
                        'i_bagian'                  => $i_bagian,
                        'i_type'                    => $i_type,
                        'i_supplier'                => $key->id_supplier,
                        'report_type'               => null,
                        'laporan'                   => null,
                        'check'                     => null,
                    ];
                }
                $params = json_encode($params);

                $html = <<<HTML
                    <span><a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail_external($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
                HTML;

                $detail[] = array(
                    'id' => $no,
                    'e_supplier_name' => $key->e_supplier_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal, 2),
                    'n_masuk' => formatRoundOrInt($key->n_masuk, 2),
                    'n_keluar' => formatRoundOrInt($key->n_keluar, 2),
                    'n_retur' => formatRoundOrInt($key->n_retur, 2),
                    'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir, 2),
                    'n_so' => formatRoundOrInt($key->n_so, 2),
                    'n_selisih' => formatRoundOrInt($key->n_selisih, 2),
                    'action' => $html,
                );

                $t_total_saldo_awal += (float) $key->n_saldo_awal;
                $t_total_masuk += (float) $key->n_masuk;
                $t_total_keluar += (float) $key->n_keluar;
                $t_total_retur += (float) $key->n_retur;
                $t_total_saldo_akhir += (float) $key->n_saldo_akhir;
                $t_total_so += (float) $key->n_so;
                $t_total_selisih += (float) $key->n_selisih;
            }

            // total per page
            $extra_row = [];
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Total Per Page',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($t_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($t_total_masuk, 2),
                'n_keluar' => formatRoundOrInt($t_total_keluar, 2),
                'n_retur' => formatRoundOrInt($t_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($t_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($t_total_so, 2),
                'n_selisih' => formatRoundOrInt($t_total_selisih, 2),
                'action' => '',
            ];

            // Grand total
            $extra_row[] = [
                'id' => '#',
                'e_supplier_name' => 'Grand Total',
                'i_product_jasa' => '',
                'e_product_jasa_name' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'n_saldo_awal' => formatRoundOrInt($g_total_saldo_awal, 2),
                'n_masuk' => formatRoundOrInt($g_total_masuk, 2),
                'n_keluar' => formatRoundOrInt($g_total_keluar, 2),
                'n_retur' => formatRoundOrInt($g_total_retur, 2),
                'n_saldo_akhir' => formatRoundOrInt($g_total_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($g_total_so, 2),
                'n_selisih' => formatRoundOrInt($g_total_selisih, 2),
                'action' => '',
            ];

            foreach ($extra_row as $row) {
                array_unshift($detail, $row);
            }
        }

        return $detail;
    }

    private function detail_exp_mutasi_packing($sql, $query, $detail = [], $dfrom = '', $dto = '', $i_bagian = '')
    {
        $g_saldo_awal = 0;
        $g_saldo_awal_repair = 0;
        $g_masuk_bagus = 0;
        $g_masuk_repair = 0;
        $g_masuk_pengadaan_bagus = 0;
        $g_masuk_pengadaan_repair = 0;
        $g_masuk_retur = 0;
        $g_masuk_makloon = 0;
        $g_masuk_konversi_bagus = 0;
        $g_keluar_bagus = 0;
        $g_keluar_repair = 0;
        $g_keluar_retur_bagus = 0;
        $g_keluar_retur_repair = 0;
        $g_keluar_makloon = 0;
        $g_keluar_konversi_repair = 0;
        $g_adjustment = 0;
        $g_saldo_akhir = 0;
        $g_saldo_akhir_repair = 0;
        $g_so = 0;
        $g_so_repair = 0;
        $g_selisih = 0;
        $g_selisih_repair = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_saldo_awal_repair += (float) $key->n_saldo_awal_repair;
            $g_masuk_bagus += (float) $key->n_masuk_bagus;
            $g_masuk_repair += (float) $key->n_masuk_repair;
            $g_masuk_pengadaan_bagus += (float) $key->n_masuk_pengadaan_bagus;
            $g_masuk_pengadaan_repair += (float) $key->n_masuk_pengadaan_repair;
            $g_masuk_retur += (float) $key->n_masuk_retur;
            $g_masuk_makloon += (float) $key->n_masuk_makloon;
            $g_masuk_konversi_bagus += (float) $key->n_masuk_konversi_bagus;
            $g_keluar_bagus += (float) $key->n_keluar_bagus;
            $g_keluar_repair += (float) $key->n_keluar_repair;
            $g_keluar_retur_bagus += (float) $key->n_keluar_retur_bagus;
            $g_keluar_retur_repair += (float) $key->n_keluar_retur_repair;
            $g_keluar_makloon += (float) $key->n_keluar_makloon;
            $g_keluar_konversi_repair += (float) $key->n_keluar_konversi_repair;
            $g_adjustment += (float) @$key->n_adjustment;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_saldo_akhir_repair += (float) $key->n_saldo_akhir_repair;
            $g_so += (float) $key->n_so;
            $g_so_repair += (float) $key->n_so_repair;
            $g_selisih += (float) $key->n_selisih;
            $g_selisih_repair += (float) $key->n_selisih_repair;
        }


        $no = 0;
        $t_saldo_awal = 0;
        $t_saldo_awal_repair = 0;
        $t_masuk_bagus = 0;
        $t_masuk_repair = 0;
        $t_masuk_pengadaan_bagus = 0;
        $t_masuk_pengadaan_repair = 0;
        $t_masuk_retur = 0;
        $t_masuk_makloon = 0;
        $t_masuk_konversi_bagus = 0;
        $t_keluar_bagus = 0;
        $t_keluar_repair = 0;
        $t_keluar_retur_bagus = 0;
        $t_keluar_retur_repair = 0;
        $t_keluar_makloon = 0;
        $t_keluar_konversi_repair = 0;
        $t_adjustment = 0;
        $t_saldo_akhir = 0;
        $t_saldo_akhir_repair = 0;
        $t_so = 0;
        $t_so_repair = 0;
        $t_selisih = 0;
        $t_selisih_repair = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id_product_base,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type'               => 'produk',
                    'laporan'                   => null,
                    'check'                     => null,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->kode<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id'                    => $no,
                'kode'                  => $html,
                'nama'                  => $key->nama,
                'nama_bagian'           => $key->i_bagian . ' - ' . $key->nama_bagian,
                'warna'                 => $key->warna,
                'size'                  => $key->size,
                'kategori'              => $key->kategori,
                'n_saldo_awal'          => formatRoundOrInt($key->n_saldo_awal, 2),
                'n_saldo_awal_repair'   => formatRoundOrInt($key->n_saldo_awal_repair, 2),
                'n_masuk_bagus'         => formatRoundOrInt($key->n_masuk_bagus, 2),
                'n_masuk_repair'        => formatRoundOrInt($key->n_masuk_repair, 2),
                'n_masuk_pengadaan_bagus'         => formatRoundOrInt($key->n_masuk_pengadaan_bagus, 2),
                'n_masuk_pengadaan_repair'        => formatRoundOrInt($key->n_masuk_pengadaan_repair, 2),
                'n_masuk_retur'         => formatRoundOrInt($key->n_masuk_retur, 2),
                'n_masuk_makloon'       => formatRoundOrInt($key->n_masuk_makloon, 2),
                'n_masuk_konversi_bagus'       => formatRoundOrInt($key->n_masuk_konversi_bagus, 2),
                'n_keluar_bagus'        => formatRoundOrInt($key->n_keluar_bagus, 2),
                'n_keluar_repair'       => formatRoundOrInt($key->n_keluar_repair, 2),
                'n_keluar_retur_bagus'  => formatRoundOrInt($key->n_keluar_retur_bagus, 2),
                'n_keluar_retur_repair' => formatRoundOrInt($key->n_keluar_retur_repair, 2),
                'n_keluar_makloon'      => formatRoundOrInt($key->n_keluar_makloon, 2),
                'n_keluar_konversi_repair'      => formatRoundOrInt($key->n_keluar_konversi_repair, 2),
                'n_adjustment'          => formatRoundOrInt(@$key->n_adjustment, 2),
                'n_saldo_akhir'         => formatRoundOrInt($key->n_saldo_akhir, 2),
                'n_saldo_akhir_repair'  => formatRoundOrInt($key->n_saldo_akhir_repair, 2),
                'n_so'                  => formatRoundOrInt($key->n_so, 2),
                'n_so_repair'           => formatRoundOrInt($key->n_so_repair, 2),
                'n_selisih'             => formatRoundOrInt($key->n_selisih, 2),
                'n_selisih_repair'      => formatRoundOrInt($key->n_selisih_repair, 2),
            );

            $t_saldo_awal += (float) $key->n_saldo_awal;
            $t_saldo_awal_repair += (float) $key->n_saldo_awal_repair;
            $t_masuk_bagus += (float) $key->n_masuk_bagus;
            $t_masuk_repair += (float) $key->n_masuk_repair;
            $t_masuk_pengadaan_bagus += (float) $key->n_masuk_pengadaan_bagus;
            $t_masuk_pengadaan_repair += (float) $key->n_masuk_pengadaan_repair;
            $t_masuk_retur += (float) $key->n_masuk_retur;
            $t_masuk_makloon += (float) $key->n_masuk_makloon;
            $t_masuk_konversi_bagus += (float) $key->n_masuk_konversi_bagus;
            $t_keluar_bagus += (float) $key->n_keluar_bagus;
            $t_keluar_repair += (float) $key->n_keluar_repair;
            $t_keluar_retur_bagus += (float) $key->n_keluar_retur_bagus;
            $t_keluar_retur_repair += (float) $key->n_keluar_retur_repair;
            $t_keluar_makloon += (float) $key->n_keluar_makloon;
            $t_keluar_konversi_repair += (float) $key->n_keluar_konversi_repair;
            $t_adjustment += (float) @$key->n_adjustment;
            $t_saldo_akhir += (float) $key->n_saldo_akhir;
            $t_saldo_akhir_repair += (float) $key->n_saldo_akhir_repair;
            $t_so += (float) $key->n_so;
            $t_so_repair += (float) $key->n_so_repair;
            $t_selisih += (float) $key->n_selisih;
            $t_selisih_repair += (float) $key->n_selisih_repair;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            "nama" => "Total Per Page",
            "n_saldo_awal" => $t_saldo_awal,
            "n_saldo_awal_repair" => $t_saldo_awal_repair,
            "n_masuk_bagus" => $t_masuk_bagus,
            "n_masuk_repair" => $t_masuk_repair,
            "n_masuk_pengadaan_bagus" => $t_masuk_pengadaan_bagus,
            "n_masuk_pengadaan_repair" => $t_masuk_pengadaan_repair,
            "n_masuk_retur" => $t_masuk_retur,
            "n_masuk_makloon" => $t_masuk_makloon,
            "n_masuk_konversi_bagus" => $t_masuk_konversi_bagus,
            "n_keluar_bagus" => $t_keluar_bagus,
            "n_keluar_repair" => $t_keluar_repair,
            "n_keluar_retur_bagus" => $t_keluar_retur_bagus,
            "n_keluar_retur_repair" => $t_keluar_retur_repair,
            "n_keluar_makloon" => $t_keluar_makloon,
            "n_keluar_konversi_repair" => $t_keluar_konversi_repair,
            "n_adjustment" => $t_adjustment,
            "n_saldo_akhir" => $t_saldo_akhir,
            "n_saldo_akhir_repair" => $t_saldo_akhir_repair,
            "n_so" => $t_so,
            "n_so_repair" => $t_so_repair,
            "n_selisih" => $t_selisih,
            "n_selisih_repair" => $t_selisih_repair,
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            "nama" => "Grand Total",
            "n_saldo_awal" => $g_saldo_awal,
            "n_saldo_awal_repair" => $g_saldo_awal_repair,
            "n_masuk_bagus" => $g_masuk_bagus,
            "n_masuk_repair" => $g_masuk_repair,
            "n_masuk_retur" => $g_masuk_retur,
            "n_masuk_makloon" => $g_masuk_makloon,
            "n_masuk_konversi_bagus" => $g_masuk_konversi_bagus,
            "n_keluar_bagus" => $g_keluar_bagus,
            "n_keluar_repair" => $g_keluar_repair,
            "n_keluar_retur_bagus" => $g_keluar_retur_bagus,
            "n_keluar_retur_repair" => $g_keluar_retur_repair,
            "n_keluar_makloon" => $g_keluar_makloon,
            "n_keluar_konversi_repair" => $g_keluar_konversi_repair,
            "n_adjustment" => $g_adjustment,
            "n_saldo_akhir" => $g_saldo_akhir,
            "n_saldo_akhir_repair" => $g_saldo_akhir_repair,
            "n_so" => $g_so,
            "n_so_repair" => $g_so_repair,
            "n_selisih" => $g_selisih,
            "n_selisih_repair" => $g_selisih_repair,
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }


    private function detail_exp_mutasi_pengesetan($sql, $query, $detail = [], $dfrom = '', $dto = '', $i_bagian = '')
    {
        $g_saldo_awal = 0;
        $g_masuk_cutting_bagus = 0;
        $g_masuk_cutting_repair = 0;
        $g_masuk_retur_pengadaan = 0;
        $g_masuk_makloon = 0;
        $g_masuk_konversi = 0;
        $g_keluar_cutting_baru = 0;
        $g_keluar_cutting_ganti = 0;
        $g_keluar_makloon = 0;
        $g_keluar_konversi = 0;
        $g_adjustment = 0;
        $g_git = 0;
        $g_saldo_akhir = 0;
        $g_so = 0;
        $g_so_repair = 0;
        $g_selisih = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_masuk_cutting_bagus += (float) $key->n_masuk_cutting_bagus;
            $g_masuk_cutting_repair += (float) $key->n_masuk_cutting_repair;
            $g_masuk_retur_pengadaan += (float) $key->n_masuk_retur_pengadaan;
            $g_masuk_makloon += (float) $key->n_masuk_makloon;
            $g_masuk_konversi += (float) $key->n_masuk_konversi;
            $g_keluar_cutting_baru += (float) $key->n_keluar_cutting_baru;
            $g_keluar_cutting_ganti += (float) $key->n_keluar_cutting_ganti;
            $g_keluar_makloon += (float) $key->n_keluar_makloon;
            $g_keluar_konversi += (float) $key->n_keluar_konversi;
            $g_adjustment += (float) @$key->n_adjustment;
            $g_git += (float) $key->n_git;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_so += (float) $key->n_so_bagus;
            $g_so_repair += (float) $key->n_so_repair;
            $g_selisih += (float) $key->n_saldo_akhir - (float) $key->n_so_bagus;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_masuk_cutting_bagus = 0;
        $t_masuk_cutting_repair = 0;
        $t_masuk_retur_pengadaan = 0;
        $t_masuk_makloon = 0;
        $t_masuk_konversi = 0;
        $t_keluar_cutting_baru = 0;
        $t_keluar_cutting_ganti = 0;
        $t_keluar_makloon = 0;
        $t_keluar_konversi = 0;
        $t_adjustment = 0;
        $t_git = 0;
        $t_saldo_akhir = 0;
        $t_so = 0;
        $t_so_repair = 0;
        $t_selisih = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => "$key->id_product_wip|$key->i_panel",
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type'               => null,
                    'laporan'                   => null,
                    'check'                     => null,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_wip<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_product_wip' => $html,
                'e_product_basename' => $key->e_product_basename,
                'e_color_name' => $key->e_color_name,
                'e_size_name' => $key->e_size_name,
                'e_class_name' => $key->e_class_name,
                'i_panel' => $key->i_panel,
                'bagian' => $key->bagian,
                'e_marker_name' => $key->e_marker_name,
                'e_material_name' => $key->e_material_name,
                'n_saldo_awal' => (float) $key->n_saldo_awal,
                'n_masuk_cutting_bagus' => (float) $key->n_masuk_cutting_bagus,
                'n_masuk_cutting_repair' => (float) $key->n_masuk_cutting_repair,
                'n_masuk_retur_pengadaan' => (float) $key->n_masuk_retur_pengadaan,
                'n_masuk_makloon' => (float) $key->n_masuk_makloon,
                'n_masuk_konversi' => (float) $key->n_masuk_konversi,
                'n_keluar_cutting_baru' => (float) $key->n_keluar_cutting_baru,
                'n_keluar_cutting_ganti' => (float) $key->n_keluar_cutting_ganti,
                'n_keluar_makloon' => (float) $key->n_keluar_makloon,
                'n_keluar_konversi' => (float) $key->n_keluar_konversi,
                'n_adjustment' => (float) @$key->n_adjustment,
                'n_git' => (float) $key->n_git,
                'n_saldo_akhir' => (float) $key->n_saldo_akhir,
                'n_so' => (float) $key->n_so_bagus,
                'n_so_repair' => (float) $key->n_so_repair,
                'n_selisih' => (float) $key->n_saldo_akhir - (float) $key->n_so_bagus
            );

            $t_saldo_awal += (float) $key->n_saldo_awal;
            $t_masuk_cutting_bagus += (float) $key->n_masuk_cutting_bagus;
            $t_masuk_cutting_repair += (float) $key->n_masuk_cutting_repair;
            $t_masuk_retur_pengadaan += (float) $key->n_masuk_retur_pengadaan;
            $t_masuk_makloon += (float) $key->n_masuk_makloon;
            $t_masuk_konversi += (float) $key->n_masuk_konversi;
            $t_keluar_cutting_baru += (float) $key->n_keluar_cutting_baru;
            $t_keluar_cutting_ganti += (float) $key->n_keluar_cutting_ganti;
            $t_keluar_makloon += (float) $key->n_keluar_makloon;
            $t_keluar_konversi += (float) $key->n_keluar_konversi;
            $t_adjustment += (float) @$key->n_adjustment;
            $t_git += (float) $key->n_git;
            $t_saldo_akhir += (float) $key->n_saldo_akhir;
            $t_so += (float) $key->n_so_bagus;
            $t_so_repair += (float) $key->n_so_repair;
            $t_selisih += (float) $key->n_saldo_akhir - $key->n_so_bagus;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            "i_product_wip" => "Total Per Page",
            "n_saldo_awal" => $t_saldo_awal,
            "n_masuk_cutting_bagus" => $t_masuk_cutting_bagus,
            "n_masuk_cutting_repair" => $t_masuk_cutting_repair,
            "n_masuk_retur_pengadaan" => $t_masuk_retur_pengadaan,
            "n_masuk_makloon" => $t_masuk_makloon,
            "n_masuk_konversi" => $t_masuk_konversi,
            "n_keluar_cutting_baru" => $t_keluar_cutting_baru,
            "n_keluar_cutting_ganti" => $t_keluar_cutting_ganti,
            "n_keluar_makloon" => $t_keluar_makloon,
            "n_keluar_konversi" => $t_keluar_konversi,
            "n_adjustment" => $t_adjustment,
            "n_git" => $t_git,
            "n_saldo_akhir" => $t_saldo_akhir,
            "n_so" => $t_so,
            "n_so_repair" => $t_so_repair,
            "n_selisih" => $t_selisih,
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            "i_product_wip" => "Grand Total",
            "n_saldo_awal" => $g_saldo_awal,
            "n_masuk_cutting_bagus" => $g_masuk_cutting_bagus,
            "n_masuk_cutting_repair" => $g_masuk_cutting_repair,
            "n_masuk_retur_pengadaan" => $g_masuk_retur_pengadaan,
            "n_masuk_makloon" => $g_masuk_makloon,
            "n_masuk_konversi" => $g_masuk_konversi,
            "n_keluar_cutting_baru" => $g_keluar_cutting_baru,
            "n_keluar_cutting_ganti" => $g_keluar_cutting_ganti,
            "n_keluar_makloon" => $g_keluar_makloon,
            "n_keluar_konversi" => $g_keluar_konversi,
            "n_adjustment" => $g_adjustment,
            "n_git" => $g_git,
            "n_saldo_akhir" => $g_saldo_akhir,
            "n_so" => $g_so,
            "n_so_repair" => $g_so_repair,
            "n_selisih" => $g_selisih,
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_pengesetan_product($sql, $query, $detail = [], $dfrom, $dto, $i_bagian)
    {
        $g_saldo_awal = 0;
        $g_masuk_cutting_bagus = 0;
        $g_masuk_cutting_repair = 0;
        $g_masuk_retur_pengadaan = 0;
        $g_masuk_makloon = 0;
        $g_keluar_cutting_baru = 0;
        $g_keluar_cutting_ganti = 0;
        $g_keluar_makloon = 0;
        $g_adjustment = 0;
        $g_git = 0;
        $g_saldo_akhir = 0;
        $g_so = 0;
        $g_so_repair = 0;
        $g_selisih = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_masuk_cutting_bagus += (float) $key->n_masuk_cutting_bagus;
            $g_masuk_cutting_repair += (float) $key->n_masuk_cutting_repair;
            $g_masuk_retur_pengadaan += (float) $key->n_masuk_retur_pengadaan;
            $g_masuk_makloon += (float) $key->n_masuk_makloon;
            $g_keluar_cutting_baru += (float) $key->n_keluar_cutting_baru;
            $g_keluar_cutting_ganti += (float) $key->n_keluar_cutting_ganti;
            $g_keluar_makloon += (float) $key->n_keluar_makloon;
            $g_adjustment += (float) @$key->n_adjustment;
            $g_git += (float) $key->n_git;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_so += (float) $key->n_so_bagus;
            $g_so_repair += (float) $key->n_so_repair;
            $g_selisih += (float) $key->n_saldo_akhir - (float) $key->n_so_bagus;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_masuk_cutting_bagus = 0;
        $t_masuk_cutting_repair = 0;
        $t_masuk_retur_pengadaan = 0;
        $t_masuk_makloon = 0;
        $t_keluar_cutting_baru = 0;
        $t_keluar_cutting_ganti = 0;
        $t_keluar_makloon = 0;
        $t_adjustment = 0;
        $t_git = 0;
        $t_saldo_akhir = 0;
        $t_so = 0;
        $t_so_repair = 0;
        $t_selisih = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id_product_wip,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type'               => 'produk',
                    'laporan'                   => null,
                    'check'                     => null,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_base<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_product_wip' => $html,
                'e_product_basename' => $key->e_product_basename,
                'e_color_name' => $key->e_color_name,
                'e_size_name' => $key->e_size_name,
                'n_saldo_awal' => (float) $key->n_saldo_awal,
                'n_masuk_cutting_bagus' => (float) $key->n_masuk_cutting_bagus,
                'n_masuk_cutting_repair' => (float) $key->n_masuk_cutting_repair,
                'n_masuk_retur_pengadaan' => (float) $key->n_masuk_retur_pengadaan,
                'n_masuk_makloon' => (float) $key->n_masuk_makloon,
                'n_keluar_cutting_baru' => (float) $key->n_keluar_cutting_baru,
                'n_keluar_cutting_ganti' => (float) $key->n_keluar_cutting_ganti,
                'n_keluar_makloon' => (float) $key->n_keluar_makloon,
                'n_adjustment' => (float) @$key->n_adjustment,
                'n_git' => (float) $key->n_git,
                'n_saldo_akhir' => (float) $key->n_saldo_akhir,
                'n_so' => (float) $key->n_so_bagus,
                'n_so_repair' => (float) $key->n_so_repair,
                'n_selisih' => (float) $key->n_saldo_akhir - (float) $key->n_so_bagus
            );

            $t_saldo_awal += (float) $key->n_saldo_awal;
            $t_masuk_cutting_bagus += (float) $key->n_masuk_cutting_bagus;
            $t_masuk_cutting_repair += (float) $key->n_masuk_cutting_repair;
            $t_masuk_retur_pengadaan += (float) $key->n_masuk_retur_pengadaan;
            $t_masuk_makloon += (float) $key->n_masuk_makloon;
            $t_keluar_cutting_baru += (float) $key->n_keluar_cutting_baru;
            $t_keluar_cutting_ganti += (float) $key->n_keluar_cutting_ganti;
            $t_keluar_makloon += (float) $key->n_keluar_makloon;
            $t_adjustment += (float) @$key->n_adjustment;
            $t_git += (float) $key->n_git;
            $t_saldo_akhir += (float) $key->n_saldo_akhir;
            $t_so += (float) $key->n_so_bagus;
            $t_so_repair += (float) $key->n_so_repair;
            $t_selisih += (float) $key->n_saldo_akhir - $key->n_so_bagus;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            "i_product_wip" => "Total Per Page",
            "n_saldo_awal" => $t_saldo_awal,
            "n_masuk_cutting_bagus" => $t_masuk_cutting_bagus,
            "n_masuk_cutting_repair" => $t_masuk_cutting_repair,
            "n_masuk_retur_pengadaan" => $t_masuk_retur_pengadaan,
            "n_masuk_makloon" => $t_masuk_makloon,
            "n_keluar_cutting_baru" => $t_keluar_cutting_baru,
            "n_keluar_cutting_ganti" => $t_keluar_cutting_ganti,
            "n_keluar_makloon" => $t_keluar_makloon,
            "n_adjustment" => $t_adjustment,
            "n_git" => $t_git,
            "n_saldo_akhir" => $t_saldo_akhir,
            "n_so" => $t_so,
            "n_so_repair" => $t_so_repair,
            "n_selisih" => $t_selisih,
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            "i_product_wip" => "Grand Total",
            "n_saldo_awal" => $g_saldo_awal,
            "n_masuk_cutting_bagus" => $g_masuk_cutting_bagus,
            "n_masuk_cutting_repair" => $g_masuk_cutting_repair,
            "n_masuk_retur_pengadaan" => $g_masuk_retur_pengadaan,
            "n_masuk_makloon" => $g_masuk_makloon,
            "n_keluar_cutting_baru" => $g_keluar_cutting_baru,
            "n_keluar_cutting_ganti" => $g_keluar_cutting_ganti,
            "n_keluar_makloon" => $g_keluar_makloon,
            "n_adjustment" => $g_adjustment,
            "n_git" => $g_git,
            "n_saldo_akhir" => $g_saldo_akhir,
            "n_so" => $g_so,
            "n_so_repair" => $g_so_repair,
            "n_selisih" => $g_selisih,
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_pengadaan_product($sql, $query, $detail = [], $dfrom, $dto, $i_bagian)
    {
        $g_saldo_awal = 0;
        $g_masuk_set_bagus = 0;
        $g_masuk_set_repair = 0;
        $g_masuk_retur_jahit = 0;
        $g_keluar_jahit = 0;
        $g_keluar_retur_jahit = 0;
        $g_keluar_packing = 0;
        $g_keluar_retur_packing = 0;
        $g_keluar_retur_set = 0;
        $g_adjustment = 0;
        $g_git = 0;
        $g_saldo_akhir = 0;
        $g_so_bagus = 0;
        $g_so_repair = 0;
        $g_selisih = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_masuk_set_bagus += (float) $key->n_masuk_set_bagus;
            $g_masuk_set_repair += (float) $key->n_masuk_set_repair;
            $g_masuk_retur_jahit += (float) $key->n_masuk_retur_jahit;
            $g_keluar_jahit += (float) $key->n_keluar_jahit;
            $g_keluar_retur_jahit += (float) $key->n_keluar_retur_jahit;
            $g_keluar_packing += (float) $key->n_keluar_packing;
            $g_keluar_retur_packing += (float) $key->n_keluar_retur_packing;
            $g_keluar_retur_set += (float) $key->n_keluar_retur_set;
            $g_adjustment += (float) @$key->n_adjustment;
            $g_git += (float) $key->n_git;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_so_bagus += (float) $key->n_so_bagus;
            $g_so_repair += (float) $key->n_so_repair;
            $g_selisih += (float) $key->n_saldo_akhir - (float) $key->n_so_bagus;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_masuk_set_bagus = 0;
        $t_masuk_set_repair = 0;
        $t_masuk_retur_jahit = 0;
        $t_keluar_jahit = 0;
        $t_keluar_retur_jahit = 0;
        $t_keluar_packing = 0;
        $t_keluar_retur_packing = 0;
        $t_keluar_retur_set = 0;
        $t_adjustment = 0;
        $t_git = 0;
        $t_saldo_akhir = 0;
        $t_so_bagus = 0;
        $t_so_repair = 0;
        $t_selisih = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id_product_wip,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type'               => 'produk',
                    'laporan'                   => null,
                    'check'                     => null,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_wip<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_product_wip' => $html,
                'e_product_wipname' => $key->e_product_wipname,
                'e_color_name' => $key->e_color_name,
                'e_size_name' => $key->e_size_name,
                'e_class_name' => $key->e_class_name,
                'n_saldo_awal' => (float) $key->n_saldo_awal,
                'n_masuk_set_bagus' => (float) $key->n_masuk_set_bagus,
                'n_masuk_set_repair' => (float) $key->n_masuk_set_repair,
                'n_masuk_retur_jahit' => (float) $key->n_masuk_retur_jahit,
                'n_keluar_jahit' => (float) $key->n_keluar_jahit,
                'n_keluar_retur_jahit' => (float) $key->n_keluar_retur_jahit,
                'n_keluar_packing' => (float) $key->n_keluar_packing,
                'n_keluar_retur_packing' => (float) $key->n_keluar_retur_packing,
                'n_keluar_retur_set' => (float) $key->n_keluar_retur_set,
                'n_adjustment' => (float) @$key->n_adjustment,
                'n_git' => (float) $key->n_git,
                'n_saldo_akhir' => (float) $key->n_saldo_akhir,
                'n_so_bagus' => (float) $key->n_so_bagus,
                'n_so_repair' => (float) $key->n_so_repair,
                'n_selisih' => (float) $key->n_saldo_akhir - (float) $key->n_so_bagus
            );

            $t_saldo_awal += (float) $key->n_saldo_awal;
            $t_masuk_set_bagus += (float) $key->n_masuk_set_bagus;
            $t_masuk_set_repair += (float) $key->n_masuk_set_repair;
            $t_masuk_retur_jahit += (float) $key->n_masuk_retur_jahit;
            $t_keluar_jahit += (float) $key->n_keluar_jahit;
            $t_keluar_retur_jahit += (float) $key->n_keluar_retur_jahit;
            $t_keluar_packing += (float) $key->n_keluar_packing;
            $t_keluar_retur_packing += (float) $key->n_keluar_retur_packing;
            $t_keluar_retur_set += (float) $key->n_keluar_retur_set;
            $t_adjustment += (float) @$key->n_adjustment;
            $t_git += (float) $key->n_git;
            $t_saldo_akhir += (float) $key->n_saldo_akhir;
            $t_so_bagus += (float) $key->n_so_bagus;
            $t_so_repair += (float) $key->n_so_repair;
            $t_selisih += (float) $key->n_saldo_akhir - $key->n_so_bagus;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            "e_product_wipname" => "Total Per Page",
            'n_saldo_awal' => $t_saldo_awal,
            'n_masuk_set_bagus' => $t_masuk_set_bagus,
            'n_masuk_set_repair' => $t_masuk_set_repair,
            'n_masuk_retur_jahit' => $t_masuk_retur_jahit,
            'n_keluar_jahit' => $t_keluar_jahit,
            'n_keluar_retur_jahit' => $t_keluar_retur_jahit,
            'n_keluar_packing' => $t_keluar_packing,
            'n_keluar_retur_packing' => $t_keluar_retur_packing,
            'n_keluar_retur_set' => $t_keluar_retur_set,
            'n_adjustment' => $t_adjustment,
            'n_git' => $t_git,
            'n_saldo_akhir' => $t_saldo_akhir,
            'n_so_bagus' => $t_so_bagus,
            'n_so_repair' => $t_so_repair,
            'n_selisih' => $t_selisih
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            "e_product_wipname" => "Grand Total",
            'n_saldo_awal' => $g_saldo_awal,
            'n_masuk_set_bagus' => $g_masuk_set_bagus,
            'n_masuk_set_repair' => $g_masuk_set_repair,
            'n_masuk_retur_jahit' => $g_masuk_retur_jahit,
            'n_keluar_jahit' => $g_keluar_jahit,
            'n_keluar_retur_jahit' => $g_keluar_retur_jahit,
            'n_keluar_packing' => $g_keluar_packing,
            'n_keluar_retur_packing' => $g_keluar_retur_packing,
            'n_keluar_retur_set' => $g_keluar_retur_set,
            'n_adjustment' => $g_adjustment,
            'n_git' => $g_git,
            'n_saldo_akhir' => $g_saldo_akhir,
            'n_so_bagus' => $g_so_bagus,
            'n_so_repair' => $g_so_repair,
            'n_selisih' => $g_selisih
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_pengadaan_material($sql, $query, $detail = [], $dfrom, $dto, $i_bagian)
    {
        $g_saldo_awal = 0;
        $g_masuk_1 = 0;
        $g_masuk_2 = 0;
        $g_keluar_1 = 0;
        $g_keluar_2 = 0;
        $g_keluar_3 = 0;
        $g_adjustment = 0;
        $g_git = 0;
        $g_saldo_akhir = 0;
        $g_so = 0;
        $g_selisih = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_masuk_1 += (float) $key->n_masuk_1;
            $g_masuk_2 += (float) $key->n_masuk_2;
            $g_keluar_1 += (float) $key->n_keluar_1;
            $g_keluar_2 += (float) $key->n_keluar_2;
            $g_keluar_3 += (float) $key->n_keluar_3;
            $g_adjustment += (float) @$key->n_adjustment;
            $g_git += (float) $key->n_git;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_so += (float) $key->n_so;
            $g_selisih += (float) $key->n_saldo_akhir - (float) $key->n_so;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_masuk_1 = 0;
        $t_masuk_2 = 0;
        $t_keluar_1 = 0;
        $t_keluar_2 = 0;
        $t_keluar_3 = 0;
        $t_adjustment = 0;
        $t_git = 0;
        $t_saldo_akhir = 0;
        $t_so = 0;
        $t_selisih = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id_material,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type'               => 'material',
                    'laporan'                   => null,
                    'check'                     => null,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_material<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $selisih = (float) $key->n_saldo_akhir - (float) $key->n_so;

            $detail[] = array(
                'id' => $no,
                'i_material' => $html,
                'e_material_name' => $key->e_material_name,
                'e_satuan_name' => $key->e_satuan_name,
                'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal, 4),
                'n_masuk_1' => formatRoundOrInt($key->n_masuk_1, 4),
                'n_masuk_2' => formatRoundOrInt($key->n_masuk_2, 4),
                'n_keluar_1' => formatRoundOrInt($key->n_keluar_1, 4),
                'n_keluar_2' => formatRoundOrInt($key->n_keluar_2, 4),
                'n_keluar_3' => formatRoundOrInt($key->n_keluar_3, 4),
                'n_adjustment' => formatRoundOrInt(@$key->n_adjustment, 4),
                'n_git' => formatRoundOrInt($key->n_git, 4),
                'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir, 4),
                'n_so' => formatRoundOrInt($key->n_so, 4),
                'n_selisih' => formatRoundOrInt($selisih, 4)
            );

            $t_saldo_awal += $key->n_saldo_awal;
            $t_masuk_1 += $key->n_masuk_1;
            $t_masuk_2 += $key->n_masuk_2;
            $t_keluar_1 += $key->n_keluar_1;
            $t_keluar_2 += $key->n_keluar_2;
            $t_keluar_3 += $key->n_keluar_3;
            $t_adjustment += @$key->n_adjustment;
            $t_git += $key->n_git;
            $t_saldo_akhir += $key->n_saldo_akhir;
            $t_so += $key->n_so;
            $t_selisih += $key->n_saldo_akhir - $key->n_so;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Total Per Page',
            'n_saldo_awal' => formatRoundOrInt($t_saldo_awal, 4),
            'n_masuk_1' => formatRoundOrInt($t_masuk_1, 4),
            'n_masuk_2' => formatRoundOrInt($t_masuk_2, 4),
            'n_keluar_1' => formatRoundOrInt($t_keluar_1, 4),
            'n_keluar_2' => formatRoundOrInt($t_keluar_2, 4),
            'n_keluar_3' => formatRoundOrInt($t_keluar_3, 4),
            'n_adjustment' => formatRoundOrInt($t_adjustment, 4),
            'n_git' => formatRoundOrInt($t_git, 4),
            'n_saldo_akhir' => formatRoundOrInt($t_saldo_akhir, 4),
            'n_so' => formatRoundOrInt($t_so, 4),
            'n_selisih' => formatRoundOrInt($t_selisih, 4)
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Grand Total',
            'n_saldo_awal' => formatRoundOrInt($g_saldo_awal, 4),
            'n_masuk_1' => formatRoundOrInt($g_masuk_1, 4),
            'n_masuk_2' => formatRoundOrInt($g_masuk_2, 4),
            'n_keluar_1' => formatRoundOrInt($g_keluar_1, 4),
            'n_keluar_2' => formatRoundOrInt($g_keluar_2, 4),
            'n_keluar_3' => formatRoundOrInt($g_keluar_3, 4),
            'n_adjustment' => formatRoundOrInt($g_adjustment, 4),
            'n_git' => formatRoundOrInt($g_git, 4),
            'n_saldo_akhir' => formatRoundOrInt($g_saldo_akhir, 4),
            'n_so' => formatRoundOrInt($g_so, 4),
            'n_selisih' => formatRoundOrInt($g_selisih, 4)
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_finishing($sql, $query, $detail = [], $dfrom, $dto, $i_bagian, $laporan, $check)
    {
        $g_saldo_awal = 0;
        $g_saldo_awal_repair = 0;
        $g_masuk_1 = 0;
        $g_masuk_2 = 0;
        $g_masuk_3 = 0;
        $g_masuk_4 = 0;
        $g_masuk_5 = 0;
        $g_masuk_6 = 0;
        $g_masuk_7 = 0;
        $g_masuk_8 = 0;
        $g_keluar_1 = 0;
        $g_keluar_2 = 0;
        $g_keluar_3 = 0;
        $g_keluar_4 = 0;
        $g_keluar_5 = 0;
        $g_keluar_6 = 0;
        $g_keluar_7 = 0;
        $g_keluar_8 = 0;
        $g_keluar_9 = 0;
        $g_adjustment = 0;
        $g_git = 0;
        $g_saldo_akhir = 0;
        $g_saldo_akhir_repair = 0;
        $g_so = 0;
        $g_so_repair = 0;
        $g_selisih = 0;
        $g_selisih_repair = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_saldo_awal_repair += (float) $key->n_saldo_awal_repair;
            $g_masuk_1 += (float) $key->n_masuk_1;
            $g_masuk_2 += (float) $key->n_masuk_2;
            $g_masuk_3 += (float) $key->n_masuk_3;
            $g_masuk_4 += (float) $key->n_masuk_4;
            $g_masuk_5 += (float) $key->n_masuk_5;
            $g_masuk_6 += (float) $key->n_masuk_6;
            $g_masuk_7 += (float) $key->n_masuk_7;
            $g_masuk_8 += (float) $key->n_masuk_8;
            $g_keluar_1 += (float) $key->n_keluar_1;
            $g_keluar_2 += (float) $key->n_keluar_2;
            $g_keluar_3 += (float) $key->n_keluar_3;
            $g_keluar_4 += (float) $key->n_keluar_4;
            $g_keluar_5 += (float) $key->n_keluar_5;
            $g_keluar_6 += (float) $key->n_keluar_6;
            $g_keluar_7 += (float) $key->n_keluar_7;
            $g_keluar_8 += (float) $key->n_keluar_8;
            $g_keluar_9 += (float) $key->n_keluar_9;
            $g_adjustment += (float) @$key->n_adjustment;
            $g_git += (float) $key->n_git;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_saldo_akhir_repair += (float) $key->n_saldo_akhir_repair;
            $g_so += (float) $key->n_so;
            $g_so_repair += (float) $key->n_so_repair;
            $g_selisih += (float) $key->n_selisih;
            $g_selisih_repair += (float) $key->n_selisih_repair;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_saldo_awal_repair = 0;
        $t_masuk_1 = 0;
        $t_masuk_2 = 0;
        $t_masuk_3 = 0;
        $t_masuk_4 = 0;
        $t_masuk_5 = 0;
        $t_masuk_6 = 0;
        $t_masuk_7 = 0;
        $t_masuk_8 = 0;
        $t_keluar_1 = 0;
        $t_keluar_2 = 0;
        $t_keluar_3 = 0;
        $t_keluar_4 = 0;
        $t_keluar_5 = 0;
        $t_keluar_6 = 0;
        $t_keluar_7 = 0;
        $t_keluar_8 = 0;
        $t_keluar_9 = 0;
        $t_adjustment = 0;
        $t_git = 0;
        $t_saldo_akhir = 0;
        $t_saldo_akhir_repair = 0;
        $t_so = 0;
        $t_so_repair = 0;
        $t_selisih = 0;
        $t_selisih_repair = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id_product_base,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type'               => 'produk',
                    'laporan'                   => $laporan,
                    'check'                     => $check,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_wip<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_product_wip' => $html,
                'e_product_basename' => $key->e_product_basename,
                'e_class_name' => $key->e_class_name,
                'e_color_name' => $key->e_color_name,
                'e_size_name' => $key->e_size_name,
                'n_saldo_awal' => $key->n_saldo_awal,
                'n_saldo_awal_repair' => $key->n_saldo_awal_repair,
                'n_masuk_1' => $key->n_masuk_1,
                'n_masuk_2' => $key->n_masuk_2,
                'n_masuk_3' => $key->n_masuk_3,
                'n_masuk_4' => $key->n_masuk_4,
                'n_masuk_5' => $key->n_masuk_5,
                'n_masuk_6' => $key->n_masuk_6,
                'n_masuk_7' => $key->n_masuk_7,
                'n_masuk_8' => $key->n_masuk_8,
                'n_keluar_1' => $key->n_keluar_1,
                'n_keluar_2' => $key->n_keluar_2,
                'n_keluar_3' => $key->n_keluar_3,
                'n_keluar_4' => $key->n_keluar_4,
                'n_keluar_5' => $key->n_keluar_5,
                'n_keluar_6' => $key->n_keluar_6,
                'n_keluar_7' => $key->n_keluar_7,
                'n_keluar_8' => $key->n_keluar_8,
                'n_keluar_9' => $key->n_keluar_9,
                'n_adjustment' => @$key->n_adjustment,
                'n_git' => $key->n_git,
                'n_saldo_akhir' => $key->n_saldo_akhir,
                'n_saldo_akhir_repair' => $key->n_saldo_akhir_repair,
                'n_so' => $key->n_so,
                'n_so_repair' => $key->n_so_repair,
                'n_selisih' => $key->n_selisih,
                'n_selisih_repair' => $key->n_selisih_repair,
            );

            $t_saldo_awal += $key->n_saldo_awal;
            $t_saldo_awal_repair += $key->n_saldo_awal_repair;
            $t_masuk_1 += $key->n_masuk_1;
            $t_masuk_2 += $key->n_masuk_2;
            $t_masuk_3 += $key->n_masuk_3;
            $t_masuk_4 += $key->n_masuk_4;
            $t_masuk_5 += $key->n_masuk_5;
            $t_masuk_6 += $key->n_masuk_6;
            $t_masuk_7 += $key->n_masuk_7;
            $t_masuk_8 += $key->n_masuk_8;
            $t_keluar_1 += $key->n_keluar_1;
            $t_keluar_2 += $key->n_keluar_2;
            $t_keluar_3 += $key->n_keluar_3;
            $t_keluar_4 += $key->n_keluar_4;
            $t_keluar_5 += $key->n_keluar_5;
            $t_keluar_6 += $key->n_keluar_6;
            $t_keluar_7 += $key->n_keluar_7;
            $t_keluar_8 += $key->n_keluar_8;
            $t_keluar_9 += $key->n_keluar_9;
            $t_adjustment += @$key->n_adjustment;
            $t_git += $key->n_git;
            $t_saldo_akhir += $key->n_saldo_akhir;
            $t_saldo_akhir_repair += $key->n_saldo_akhir_repair;
            $t_so += $key->n_so;
            $t_so_repair += $key->n_so_repair;
            $t_selisih += $key->n_selisih;
            $t_selisih_repair += $key->n_selisih_repair;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_product_basename' => 'Total Per Page',
            'n_saldo_awal' => $t_saldo_awal,
            'n_saldo_awal_repair' => $t_saldo_awal_repair,
            'n_masuk_1' => $t_masuk_1,
            'n_masuk_2' => $t_masuk_2,
            'n_masuk_3' => $t_masuk_3,
            'n_masuk_4' => $t_masuk_4,
            'n_masuk_5' => $t_masuk_5,
            'n_masuk_6' => $t_masuk_6,
            'n_masuk_7' => $t_masuk_7,
            'n_masuk_8' => $t_masuk_8,
            'n_keluar_1' => $t_keluar_1,
            'n_keluar_2' => $t_keluar_2,
            'n_keluar_3' => $t_keluar_3,
            'n_keluar_4' => $t_keluar_4,
            'n_keluar_5' => $t_keluar_5,
            'n_keluar_6' => $t_keluar_6,
            'n_keluar_7' => $t_keluar_7,
            'n_keluar_8' => $t_keluar_8,
            'n_keluar_9' => $t_keluar_9,
            'n_adjustment' => $t_adjustment,
            'n_git' => $t_git,
            'n_saldo_akhir' => $t_saldo_akhir,
            'n_saldo_akhir_repair' => $t_saldo_akhir_repair,
            'n_so' => $t_so,
            'n_so_repair' => $t_so_repair,
            'n_selisih' => $t_selisih,
            'n_selisih_repair' => $t_selisih_repair,
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_product_basename' => 'Grand Total',
            'n_saldo_awal' => $g_saldo_awal,
            'n_saldo_awal_repair' => $g_saldo_awal_repair,
            'n_masuk_1' => $g_masuk_1,
            'n_masuk_2' => $g_masuk_2,
            'n_masuk_3' => $g_masuk_3,
            'n_masuk_4' => $g_masuk_4,
            'n_masuk_5' => $g_masuk_5,
            'n_masuk_6' => $g_masuk_6,
            'n_masuk_7' => $g_masuk_7,
            'n_masuk_8' => $g_masuk_8,
            'n_keluar_1' => $g_keluar_1,
            'n_keluar_2' => $g_keluar_2,
            'n_keluar_3' => $g_keluar_3,
            'n_keluar_4' => $g_keluar_4,
            'n_keluar_5' => $g_keluar_5,
            'n_keluar_6' => $g_keluar_6,
            'n_keluar_7' => $g_keluar_7,
            'n_keluar_8' => $g_keluar_8,
            'n_keluar_9' => $g_keluar_9,
            'n_adjustment' => $g_adjustment,
            'n_git' => $g_git,
            'n_saldo_akhir' => $g_saldo_akhir,
            'n_saldo_akhir_repair' => $g_saldo_akhir_repair,
            'n_so' => $g_so,
            'n_so_repair' => $g_so_repair,
            'n_selisih' => $g_selisih,
            'n_selisih_repair' => $g_selisih_repair,
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_finishing_material($sql, $query, $detail = [], $dfrom, $dto, $i_bagian)
    {
        $g_saldo_awal = 0;
        $g_masuk_1 = 0;
        $g_masuk_2 = 0;
        $g_keluar_1 = 0;
        $g_keluar_2 = 0;
        $g_keluar_3 = 0;
        $g_adjustment = 0;
        $g_git = 0;
        $g_saldo_akhir = 0;
        $g_so = 0;
        $g_selisih = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_masuk_1 += (float) $key->n_masuk_1;
            $g_masuk_2 += (float) $key->n_masuk_2;
            $g_keluar_1 += (float) $key->n_keluar_1;
            $g_keluar_2 += (float) $key->n_keluar_2;
            $g_keluar_3 += (float) $key->n_keluar_3;
            $g_adjustment += (float) @$key->n_adjustment;
            $g_git += (float) $key->n_git;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_so += (float) $key->n_so;
            $g_selisih += (float) $key->n_saldo_akhir - (float) $key->n_so;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_masuk_1 = 0;
        $t_masuk_2 = 0;
        $t_keluar_1 = 0;
        $t_keluar_2 = 0;
        $t_keluar_3 = 0;
        $t_adjustment = 0;
        $t_git = 0;
        $t_saldo_akhir = 0;
        $t_so = 0;
        $t_selisih = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id_material,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type'               => 'material',
                    'laporan'                   => null,
                    'check'                     => null,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_material<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_material' => $html,
                'e_material_name' => $key->e_material_name,
                'e_satuan_name' => $key->e_satuan_name,
                'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal, 4),
                'n_masuk_1' => formatRoundOrInt($key->n_masuk_1, 4),
                'n_masuk_2' => formatRoundOrInt($key->n_masuk_2, 4),
                'n_keluar_1' => formatRoundOrInt($key->n_keluar_1, 4),
                'n_keluar_2' => formatRoundOrInt($key->n_keluar_2, 4),
                'n_keluar_3' => formatRoundOrInt($key->n_keluar_3, 4),
                'n_adjustment' => formatRoundOrInt(@$key->n_adjustment, 4),
                'n_git' => formatRoundOrInt($key->n_git, 4),
                'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir, 4),
                'n_so' => formatRoundOrInt($key->n_so, 4),
                'n_selisih' => formatRoundOrInt((float) $key->n_saldo_akhir - (float) $key->n_so, 4)
            );

            $t_saldo_awal += $key->n_saldo_awal;
            $t_masuk_1 += $key->n_masuk_1;
            $t_masuk_2 += $key->n_masuk_2;
            $t_keluar_1 += $key->n_keluar_1;
            $t_keluar_2 += $key->n_keluar_2;
            $t_keluar_3 += $key->n_keluar_3;
            $t_adjustment += @$key->n_adjustment;
            $t_git += $key->n_git;
            $t_saldo_akhir += $key->n_saldo_akhir;
            $t_so += $key->n_so;
            $t_selisih += $key->n_saldo_akhir - $key->n_so;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Total Per Page',
            'n_saldo_awal' => formatRoundOrInt($t_saldo_awal, 4),
            'n_masuk_1' => formatRoundOrInt($t_masuk_1, 4),
            'n_masuk_2' => formatRoundOrInt($t_masuk_2, 4),
            'n_keluar_1' => formatRoundOrInt($t_keluar_1, 4),
            'n_keluar_2' => formatRoundOrInt($t_keluar_2, 4),
            'n_keluar_3' => formatRoundOrInt($t_keluar_3, 4),
            'n_adjustment' => formatRoundOrInt($t_adjustment, 4),
            'n_git' => formatRoundOrInt($t_git, 4),
            'n_saldo_akhir' => formatRoundOrInt($t_saldo_akhir, 4),
            'n_so' => formatRoundOrInt($t_so, 4),
            'n_selisih' => formatRoundOrInt($t_selisih, 4)
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Grand Total',
            'n_saldo_awal' => formatRoundOrInt($g_saldo_awal, 4),
            'n_masuk_1' => formatRoundOrInt($g_masuk_1, 4),
            'n_masuk_2' => formatRoundOrInt($g_masuk_2, 4),
            'n_keluar_1' => formatRoundOrInt($g_keluar_1, 4),
            'n_keluar_2' => formatRoundOrInt($g_keluar_2, 4),
            'n_keluar_3' => formatRoundOrInt($g_keluar_3, 4),
            'n_adjustment' => formatRoundOrInt($g_adjustment, 4),
            'n_git' => formatRoundOrInt($g_git, 4),
            'n_saldo_akhir' => formatRoundOrInt($g_saldo_akhir, 4),
            'n_so' => formatRoundOrInt($g_so, 4),
            'n_selisih' => formatRoundOrInt($g_selisih, 4)
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_jahit($sql, $query, $detail = [], $dfrom, $dto, $i_bagian)
    {
        $g_saldo_awal = 0;
        $g_saldo_awal_repair = 0;
        $g_masuk = 0;
        $g_retur = 0;
        $g_tolakan = 0;
        $g_sample = 0;
        $g_k_keluar = 0;
        $g_k_retur = 0;
        $g_k_reject = 0;
        $g_adjustment = 0;
        $g_saldo_akhir = 0;
        $g_saldo_akhir_repair = 0;
        $g_so = 0;
        $g_so_repair = 0;
        $g_selisih = 0;
        $g_selisih_repair = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->saldoawal;
            $g_saldo_awal_repair += (float) $key->saldoawal_repair;
            $g_masuk += (float) $key->m_masuk;
            $g_retur += (float) $key->m_retur;
            $g_tolakan += (float) $key->m_tolakan;
            $g_sample += (float) $key->m_sample;
            $g_k_keluar += (float) $key->k_keluar;
            $g_k_retur += (float) $key->k_retur;
            $g_k_reject += (float) $key->k_reject;
            $g_adjustment += (float) @$key->adjustment;
            $g_saldo_akhir += (float) $key->saldo_akhir;
            $g_saldo_akhir_repair += (float) $key->saldo_akhir_repair;
            $g_so += (float) $key->so;
            $g_so_repair += (float) $key->so_repair;
            $g_selisih += (float) $key->selisih;
            $g_selisih_repair += (float) $key->selisih_repair;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_saldo_awal_repair = 0;
        $t_masuk = 0;
        $t_retur = 0;
        $t_tolakan = 0;
        $t_sample = 0;
        $t_k_keluar = 0;
        $t_k_retur = 0;
        $t_k_reject = 0;
        $t_adjustment = 0;
        $t_saldo_akhir = 0;
        $t_saldo_akhir_repair = 0;
        $t_so = 0;
        $t_so_repair = 0;
        $t_selisih = 0;
        $t_selisih_repair = 0;

        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id_product_base,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type'               => 'produk',
                    'laporan'                   => null,
                    'check'                     => null,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_base<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_product_wip' => $html,
                'e_product_basename' => $key->e_product_basename,
                'e_class_name' => $key->e_class_name,
                'e_color_name' => $key->e_color_name,
                'e_size_name' => $key->e_size_name,
                'e_bagian_name' => $key->e_bagian_name,
                'n_saldo_awal' => $key->saldoawal,
                'n_saldo_awal_repair' => $key->saldoawal_repair,
                'm_masuk' => $key->m_masuk,
                'm_retur' => $key->m_retur,
                'm_tolakan' => $key->m_tolakan,
                'm_sample' => $key->m_sample,
                'k_keluar' => $key->k_keluar,
                'k_retur' => $key->k_retur,
                'k_reject' => $key->k_reject,
                'n_adjustment' => @$key->n_adjustment,
                'saldo_akhir' => $key->saldo_akhir,
                'saldo_akhir_repair' => $key->saldo_akhir_repair,
                'so' => $key->so,
                'so_repair' => $key->so_repair,
                'selisih' => $key->selisih,
                'selisih_repair' => $key->selisih_repair,
            );

            $t_saldo_awal += $key->saldoawal;
            $t_saldo_awal_repair += $key->saldoawal_repair;
            $t_masuk += $key->m_masuk;
            $t_retur += $key->m_retur;
            $t_tolakan += $key->m_tolakan;
            $t_sample += $key->m_sample;
            $t_k_keluar += $key->k_keluar;
            $t_k_retur += $key->k_retur;
            $t_k_reject += $key->k_reject;
            $t_adjustment += @$key->n_adjustment;
            $t_saldo_akhir += $key->saldo_akhir;
            $t_saldo_akhir_repair += $key->saldo_akhir_repair;
            $t_so += $key->so;
            $t_so_repair += $key->so_repair;
            $t_selisih += $key->selisih;
            $t_selisih_repair += $key->selisih_repair;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_product_basename' => 'Total Per Page',
            'n_saldo_awal' => $t_saldo_awal,
            'n_saldo_awal_repair' => $t_saldo_awal_repair,
            'm_masuk' => $t_masuk,
            'm_retur' => $t_retur,
            'm_tolakan' => $t_tolakan,
            'm_sample' => $t_sample,
            'k_keluar' => $t_k_keluar,
            'k_retur' => $t_k_retur,
            'k_reject' => $t_k_reject,
            'n_adjustment' => $t_adjustment,
            'saldo_akhir' => $t_saldo_akhir,
            'saldo_akhir_repair' => $t_saldo_akhir_repair,
            'so' => $t_so,
            'so_repair' => $t_so_repair,
            'selisih' => $t_selisih,
            'selisih_repair' => $t_selisih_repair,
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_product_basename' => 'Grand Total',
            'n_saldo_awal' => formatRoundOrInt($g_saldo_awal, 2),
            'n_saldo_awal_repair' => formatRoundOrInt($g_saldo_awal_repair, 2),
            'm_masuk' => formatRoundOrInt($g_masuk, 2),
            'm_retur' => formatRoundOrInt($g_retur, 2),
            'm_tolakan' => formatRoundOrInt($g_tolakan, 2),
            'm_sample' => formatRoundOrInt($g_sample, 2),
            'k_keluar' => formatRoundOrInt($g_k_keluar, 2),
            'k_retur' => formatRoundOrInt($g_k_retur, 2),
            'k_reject' => formatRoundOrInt($g_k_reject, 2),
            'n_adjustment' => formatRoundOrInt($g_adjustment, 2),
            'saldo_akhir' => formatRoundOrInt($g_saldo_akhir, 2),
            'saldo_akhir_repair' => formatRoundOrInt($g_saldo_akhir_repair, 2),
            'so' => formatRoundOrInt($g_so, 2),
            'so_repair' => formatRoundOrInt($g_so_repair, 2),
            'selisih' => formatRoundOrInt($g_selisih, 2),
            'selisih_repair' => formatRoundOrInt($g_selisih_repair, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_jahit_bs($sql, $query, $detail = [])
    {
        $g_saldo_awal = 0;
        $g_jahit_bs_bagus = 0;
        $g_jahit_bs_perbaikan = 0;
        $g_konversi_bs = 0;
        $g_pengadaan = 0;
        $g_adjustment = 0;
        $g_saldo_akhir = 0;
        $g_so = 0;
        $g_selisih = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_jahit_bs_bagus += (float) $key->m_jahit_bs_bagus;
            $g_jahit_bs_perbaikan += (float) $key->m_jahit_bs_perbaikan;
            $g_konversi_bs += (float) $key->m_konversi_bs;
            $g_pengadaan += (float) $key->k_pengadaan;
            $g_adjustment += (float) @$key->n_adjustment;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_so += (float) $key->n_so;
            $g_selisih += (float) $key->n_selisih;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_jahit_bs_bagus = 0;
        $t_jahit_bs_perbaikan = 0;
        $t_konversi_bs = 0;
        $t_pengadaan = 0;
        $t_adjustment = 0;
        $t_saldo_akhir = 0;
        $t_so = 0;
        $t_selisih = 0;

        foreach ($query->result() as $key) {
            $no++;
            $detail[] = array(
                'id' => $no,
                'i_product_base' => $key->i_product_base,
                'e_product_basename' => $key->e_product_basename,
                'e_color_name' => $key->e_color_name,
                'e_size_name' => $key->e_size_name,
                'e_bagian_name' => $key->e_bagian_name,
                'n_saldo_awal' => $key->n_saldo_awal,
                'm_jahit_bs_bagus' => $key->m_jahit_bs_bagus,
                'm_jahit_bs_perbaikan' => $key->m_jahit_bs_perbaikan,
                'm_konversi_bs' => $key->m_konversi_bs,
                'k_pengadaan' => $key->k_pengadaan,
                'n_adjustment' => @$key->n_adjustment,
                'n_saldo_akhir' => $key->n_saldo_akhir,
                'n_so' => $key->n_so,
                'n_selisih' => $key->n_selisih,
            );

            $t_saldo_awal += $key->n_saldo_awal;
            $t_jahit_bs_bagus += $key->m_jahit_bs_bagus;
            $t_jahit_bs_perbaikan += $key->m_jahit_bs_perbaikan;
            $t_konversi_bs += $key->m_konversi_bs;
            $t_pengadaan += $key->k_pengadaan;
            $t_adjustment += @$key->n_adjustment;
            $t_saldo_akhir += $key->n_saldo_akhir;
            $t_so += $key->n_so;
            $t_selisih += $key->n_selisih;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_product_basename' => 'Total Per Page',
            'n_saldo_awal' => $t_saldo_awal,
            'm_jahit_bs_bagus' => $t_jahit_bs_bagus,
            'm_jahit_bs_perbaikan' => $t_jahit_bs_perbaikan,
            'm_konversi_bs' => $t_konversi_bs,
            'k_pengadaan' => $t_pengadaan,
            'n_adjustment' => $t_adjustment,
            'n_saldo_akhir' => $t_saldo_akhir,
            'n_so' => $t_so,
            'n_selisih' => $t_selisih,
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_product_basename' => 'Grand Total',
            'n_saldo_awal' => $g_saldo_awal,
            'm_jahit_bs_bagus' => $g_jahit_bs_bagus,
            'm_jahit_bs_perbaikan' => $g_jahit_bs_perbaikan,
            'm_konversi_bs' => $g_konversi_bs,
            'k_pengadaan' => $g_pengadaan,
            'n_adjustment' => $g_adjustment,
            'n_saldo_akhir' => $g_saldo_akhir,
            'n_so' => $g_so,
            'n_selisih' => $g_selisih,
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_warping($sql, $query, $detail = [], $dfrom, $dto, $i_bagian)
    {
        $g_saldo_awal = 0;
        $g_masuk_1 = 0;
        $g_masuk_2 = 0;
        $g_keluar_1 = 0;
        $g_keluar_2 = 0;
        $g_keluar_3 = 0;
        $g_saldo_akhir = 0;
        $g_so = 0;
        $g_selisih = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_masuk_1 += (float) $key->n_masuk_1;
            $g_masuk_2 += (float) $key->n_masuk_2;
            $g_keluar_1 += (float) $key->n_keluar_1;
            $g_keluar_2 += (float) $key->n_keluar_2;
            $g_keluar_3 += (float) $key->n_keluar_3;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_so += (float) $key->n_so;
            $g_selisih += (float) $key->n_selisih;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_masuk_1 = 0;
        $t_masuk_2 = 0;
        $t_keluar_1 = 0;
        $t_keluar_2 = 0;
        $t_keluar_3 = 0;
        $t_saldo_akhir = 0;
        $t_so = 0;
        $t_selisih = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_material<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_material' => $html,
                'e_material_name' => $key->e_material_name,
                'n_saldo_awal' => $key->n_saldo_awal,
                'n_masuk_1' => $key->n_masuk_1,
                'n_masuk_2' => $key->n_masuk_2,
                'n_keluar_1' => $key->n_keluar_1,
                'n_keluar_2' => $key->n_keluar_2,
                'n_keluar_3' => $key->n_keluar_3,
                'n_saldo_akhir' => $key->n_saldo_akhir,
                'n_so' => $key->n_so,
                'n_selisih' => $key->n_selisih,
            );

            $t_saldo_awal += $key->n_saldo_awal;
            $t_masuk_1 += $key->n_masuk_1;
            $t_masuk_2 += $key->n_masuk_2;
            $t_keluar_1 += $key->n_keluar_1;
            $t_keluar_2 += $key->n_keluar_2;
            $t_keluar_3 += $key->n_keluar_3;
            $t_saldo_akhir += $key->n_saldo_akhir;
            $t_so += $key->n_so;
            $t_selisih += $key->n_selisih;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Total Per Page',
            'n_saldo_awal' => $t_saldo_awal,
            'n_masuk_1' => $t_masuk_1,
            'n_masuk_2' => $t_masuk_2,
            'n_keluar_1' => $t_keluar_1,
            'n_keluar_2' => $t_keluar_2,
            'n_keluar_3' => $t_keluar_3,
            'n_saldo_akhir' => $t_saldo_akhir,
            'n_so' => $t_so,
            'n_selisih' => $t_selisih,
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Grand Total',
            'n_saldo_awal' => $g_saldo_awal,
            'n_masuk_1' => $g_masuk_1,
            'n_masuk_2' => $g_masuk_2,
            'n_keluar_1' => $g_keluar_1,
            'n_keluar_2' => $g_keluar_2,
            'n_keluar_3' => $g_keluar_3,
            'n_saldo_akhir' => $g_saldo_akhir,
            'n_so' => $g_so,
            'n_selisih' => $g_selisih,
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_knitting_category_benang($sql, $query, $detail = [], $dfrom, $dto, $i_bagian)
    {
        $g_saldo_awal = 0;
        $g_masuk_1 = 0;
        $g_masuk_2 = 0;
        $g_keluar_1 = 0;
        $g_keluar_2 = 0;
        $g_keluar_4 = 0;
        $g_adjustment = 0;
        $g_saldo_akhir = 0;
        $g_so = 0;
        $g_selisih = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_masuk_1 += (float) $key->n_masuk_1;
            $g_masuk_2 += (float) $key->n_masuk_2;
            $g_keluar_1 += (float) $key->n_keluar_1;
            $g_keluar_2 += (float) $key->n_keluar_2;
            $g_keluar_4 += (float) $key->n_keluar_4;
            $g_adjustment += (float) $key->n_adjustment;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_so += (float) $key->n_so;
            $g_selisih += (float) $key->n_selisih;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_masuk_1 = 0;
        $t_masuk_2 = 0;
        $t_keluar_1 = 0;
        $t_keluar_2 = 0;
        $t_keluar_4 = 0;
        $t_adjustment = 0;
        $t_saldo_akhir = 0;
        $t_so = 0;
        $t_selisih = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_material<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_material' => $html,
                'e_material_name' => $key->e_material_name,
                'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal),
                'n_masuk_1' => formatRoundOrInt($key->n_masuk_1),
                'n_masuk_2' => formatRoundOrInt($key->n_masuk_2),
                'n_keluar_1' => formatRoundOrInt($key->n_keluar_1),
                'n_keluar_2' => formatRoundOrInt($key->n_keluar_2),
                'n_keluar_4' => formatRoundOrInt($key->n_keluar_4),
                'n_adjustment' => formatRoundOrInt($key->n_adjustment),
                'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir),
                'n_so' => formatRoundOrInt($key->n_so),
                'n_selisih' => formatRoundOrInt($key->n_selisih),
            );

            $t_saldo_awal += $key->n_saldo_awal;
            $t_masuk_1 += $key->n_masuk_1;
            $t_masuk_2 += $key->n_masuk_2;
            $t_keluar_1 += $key->n_keluar_1;
            $t_keluar_2 += $key->n_keluar_2;
            $t_keluar_4 += $key->n_keluar_4;
            $t_adjustment += $key->n_adjustment;
            $t_saldo_akhir += $key->n_saldo_akhir;
            $t_so += $key->n_so;
            $t_selisih += $key->n_selisih;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Total Per Page',
            'n_saldo_awal' => formatRoundOrInt($t_saldo_awal),
            'n_masuk_1' => formatRoundOrInt($t_masuk_1),
            'n_masuk_2' => formatRoundOrInt($t_masuk_2),
            'n_keluar_1' => formatRoundOrInt($t_keluar_1),
            'n_keluar_2' => formatRoundOrInt($t_keluar_2),
            'n_keluar_4' => formatRoundOrInt($t_keluar_4),
            'n_adjustment' => formatRoundOrInt($t_adjustment),
            'n_saldo_akhir' => formatRoundOrInt($t_saldo_akhir),
            'n_so' => formatRoundOrInt($t_so),
            'n_selisih' => formatRoundOrInt($t_selisih),
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Grand Total',
            'n_saldo_awal' => formatRoundOrInt($g_saldo_awal),
            'n_masuk_1' => formatRoundOrInt($g_masuk_1),
            'n_masuk_2' => formatRoundOrInt($g_masuk_2),
            'n_keluar_1' => formatRoundOrInt($g_keluar_1),
            'n_keluar_2' => formatRoundOrInt($g_keluar_2),
            'n_keluar_4' => formatRoundOrInt($g_keluar_4),
            'n_adjustment' => formatRoundOrInt($g_adjustment),
            'n_saldo_akhir' => formatRoundOrInt($g_saldo_akhir),
            'n_so' => formatRoundOrInt($g_so),
            'n_selisih' => formatRoundOrInt($g_selisih),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_knitting_category_grey($sql, $query, $detail = [], $dfrom, $dto, $i_bagian)
    {
        $g_saldo_awal = 0;
        $g_masuk_1 = 0;
        $g_masuk_2 = 0;
        $g_keluar_1 = 0;
        $g_keluar_2 = 0;
        $g_saldo_akhir = 0;
        $g_so = 0;
        $g_selisih = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_masuk_1 += (float) $key->n_masuk_1;
            $g_masuk_2 += (float) $key->n_masuk_2;
            $g_keluar_1 += (float) $key->n_keluar_1;
            $g_keluar_2 += (float) $key->n_keluar_2;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_so += (float) $key->n_so;
            $g_selisih += (float) $key->n_selisih;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_masuk_1 = 0;
        $t_masuk_2 = 0;
        $t_keluar_1 = 0;
        $t_keluar_2 = 0;
        $t_saldo_akhir = 0;
        $t_so = 0;
        $t_selisih = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type' => 'grey'
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_material<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_material' => $html,
                'e_material_name' => $key->e_material_name,
                'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal, 2),
                'n_masuk_1' => formatRoundOrInt($key->n_masuk_1, 2),
                'n_masuk_2' => formatRoundOrInt($key->n_masuk_2, 2),
                'n_keluar_1' => formatRoundOrInt($key->n_keluar_1, 2),
                'n_keluar_2' => formatRoundOrInt($key->n_keluar_2, 2),
                'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir, 2),
                'n_so' => formatRoundOrInt($key->n_so, 2),
                'n_selisih' => formatRoundOrInt($key->n_selisih, 2),
            );

            $t_saldo_awal += $key->n_saldo_awal;
            $t_masuk_1 += $key->n_masuk_1;
            $t_masuk_2 += $key->n_masuk_2;
            $t_keluar_1 += $key->n_keluar_1;
            $t_keluar_2 += $key->n_keluar_2;
            $t_saldo_akhir += $key->n_saldo_akhir;
            $t_so += $key->n_so;
            $t_selisih += $key->n_selisih;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Total Per Page',
            'n_saldo_awal' => formatRoundOrInt($t_saldo_awal, 2),
            'n_masuk_1' => formatRoundOrInt($t_masuk_1, 2),
            'n_masuk_2' => formatRoundOrInt($t_masuk_2, 2),
            'n_keluar_1' => formatRoundOrInt($t_keluar_1, 2),
            'n_keluar_2' => formatRoundOrInt($t_keluar_2, 2),
            'n_saldo_akhir' => formatRoundOrInt($t_saldo_akhir, 2),
            'n_so' => formatRoundOrInt($t_so, 2),
            'n_selisih' => formatRoundOrInt($t_selisih, 2),
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Grand Total',
            'n_saldo_awal' => formatRoundOrInt($g_saldo_awal, 2),
            'n_masuk_1' => formatRoundOrInt($g_masuk_1, 2),
            'n_masuk_2' => formatRoundOrInt($g_masuk_2, 2),
            'n_keluar_1' => formatRoundOrInt($g_keluar_1, 2),
            'n_keluar_2' => formatRoundOrInt($g_keluar_2, 2),
            'n_saldo_akhir' => formatRoundOrInt($g_saldo_akhir, 2),
            'n_so' => formatRoundOrInt($g_so, 2),
            'n_selisih' => formatRoundOrInt($g_selisih, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_grey($sql, $query, $detail = [], $dfrom, $dto, $i_bagian)
    {
        $g_saldo_awal = 0;
        $g_saldo_awal_roll = 0;
        $g_masuk_1 = 0;
        $g_masuk_1_roll = 0;
        $g_masuk_2 = 0;
        $g_masuk_2_roll = 0;
        $g_keluar_1 = 0;
        $g_keluar_1_roll = 0;
        $g_keluar_2 = 0;
        $g_keluar_2_roll = 0;
        $g_adjustment = 0;
        $g_saldo_akhir = 0;
        $g_saldo_akhir_roll = 0;
        $g_so = 0;
        $g_so_roll = 0;
        $g_selisih = 0;
        $g_selisih_roll = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->n_saldo_awal;
            $g_saldo_awal_roll += (float) $key->n_saldo_awal_roll;
            $g_masuk_1 += (float) $key->n_masuk_1;
            $g_masuk_1_roll += (float) $key->n_masuk_1_roll;
            $g_masuk_2 += (float) $key->n_masuk_2;
            $g_masuk_2_roll += (float) $key->n_masuk_2_roll;
            $g_keluar_1 += (float) $key->n_keluar_1;
            $g_keluar_1_roll += (float) $key->n_keluar_1_roll;
            $g_keluar_2 += (float) $key->n_keluar_2;
            $g_keluar_2_roll += (float) $key->n_keluar_2_roll;
            $g_adjustment += (float) $key->n_adjustment;
            $g_saldo_akhir += (float) $key->n_saldo_akhir;
            $g_saldo_akhir_roll += (float) $key->n_saldo_akhir_roll;
            $g_so += (float) $key->n_so;
            $g_so_roll += (float) $key->n_so_roll;
            $g_selisih += (float) $key->n_selisih;
            $g_selisih_roll += (float) $key->n_selisih_roll;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_saldo_awal_roll = 0;
        $t_masuk_1 = 0;
        $t_masuk_1_roll = 0;
        $t_masuk_2 = 0;
        $t_masuk_2_roll = 0;
        $t_keluar_1 = 0;
        $t_keluar_1_roll = 0;
        $t_keluar_2 = 0;
        $t_adjustment = 0;
        $t_keluar_2_roll = 0;
        $t_saldo_akhir = 0;
        $t_saldo_akhir_roll = 0;
        $t_so = 0;
        $t_so_roll = 0;
        $t_selisih = 0;
        $t_selisih_roll = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                ];
            }
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_material<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $detail[] = array(
                'id' => $no,
                'i_material' => $html,
                'e_material_name' => $key->e_material_name,
                'e_satuan_name' => $key->e_satuan_name,
                'e_nama_group_barang' => $key->e_nama_group_barang,
                'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal),
                'n_saldo_awal_roll' => formatRoundOrInt($key->n_saldo_awal_roll),
                'n_masuk_1' => formatRoundOrInt($key->n_masuk_1),
                'n_masuk_1_roll' => formatRoundOrInt($key->n_masuk_1_roll),
                'n_masuk_2' => formatRoundOrInt($key->n_masuk_2),
                'n_masuk_2_roll' => formatRoundOrInt($key->n_masuk_2_roll),
                'n_keluar_1' => formatRoundOrInt($key->n_keluar_1),
                'n_keluar_1_roll' => formatRoundOrInt($key->n_keluar_1_roll),
                'n_keluar_2' => formatRoundOrInt($key->n_keluar_2),
                'n_adjustment' => formatRoundOrInt($key->n_adjustment),
                'n_keluar_2_roll' => formatRoundOrInt($key->n_keluar_2_roll),
                'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir),
                'n_saldo_akhir_roll' => formatRoundOrInt($key->n_saldo_akhir_roll),
                'n_so' => formatRoundOrInt($key->n_so),
                'n_so_roll' => formatRoundOrInt($key->n_so_roll),
                'n_selisih' => formatRoundOrInt($key->n_selisih),
                'n_selisih_roll' => formatRoundOrInt($key->n_selisih_roll),
            );

            $t_saldo_awal += $key->n_saldo_awal;
            $t_saldo_awal_roll += $key->n_saldo_awal_roll;
            $t_masuk_1 += $key->n_masuk_1;
            $t_masuk_1_roll += $key->n_masuk_1_roll;
            $t_masuk_2 += $key->n_masuk_2;
            $t_masuk_2_roll += $key->n_masuk_2_roll;
            $t_keluar_1 += $key->n_keluar_1;
            $t_keluar_1_roll += $key->n_keluar_1_roll;
            $t_keluar_2 += $key->n_keluar_2;
            $t_keluar_2_roll += $key->n_keluar_2_roll;
            $t_adjustment += $key->n_adjustment;
            $t_saldo_akhir += $key->n_saldo_akhir;
            $t_saldo_akhir_roll += $key->n_saldo_akhir_roll;
            $t_so += $key->n_so;
            $t_so_roll += $key->n_so_roll;
            $t_selisih += $key->n_selisih;
            $t_selisih_roll += $key->n_selisih_roll;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Total Per Page',
            'n_saldo_awal' => formatRoundOrInt($t_saldo_awal),
            'n_saldo_awal_roll' => formatRoundOrInt($t_saldo_awal_roll),
            'n_masuk_1' => formatRoundOrInt($t_masuk_1),
            'n_masuk_1_roll' => formatRoundOrInt($t_masuk_1_roll),
            'n_masuk_2' => formatRoundOrInt($t_masuk_2),
            'n_masuk_2_roll' => formatRoundOrInt($t_masuk_2_roll),
            'n_keluar_1' => formatRoundOrInt($t_keluar_1),
            'n_keluar_1_roll' => formatRoundOrInt($t_keluar_1_roll),
            'n_keluar_2' => formatRoundOrInt($t_keluar_2),
            'n_adjustment' => formatRoundOrInt($t_adjustment),
            'n_keluar_2_roll' => formatRoundOrInt($t_keluar_2_roll),
            'n_saldo_akhir' => formatRoundOrInt($t_saldo_akhir),
            'n_saldo_akhir_roll' => formatRoundOrInt($t_saldo_akhir_roll),
            'n_so' => formatRoundOrInt($t_so),
            'n_so_roll' => formatRoundOrInt($t_so_roll),
            'n_selisih' => formatRoundOrInt($t_selisih),
            'n_selisih_roll' => formatRoundOrInt($t_selisih_roll),
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Grand Total',
            'n_saldo_awal' => formatRoundOrInt($g_saldo_awal),
            'n_saldo_awal_roll' => formatRoundOrInt($g_saldo_awal_roll),
            'n_masuk_1' => formatRoundOrInt($g_masuk_1),
            'n_masuk_1_roll' => formatRoundOrInt($g_masuk_1_roll),
            'n_masuk_2' => formatRoundOrInt($g_masuk_2),
            'n_masuk_2_roll' => formatRoundOrInt($g_masuk_2_roll),
            'n_keluar_1' => formatRoundOrInt($g_keluar_1),
            'n_keluar_1_roll' => formatRoundOrInt($g_keluar_1_roll),
            'n_keluar_2' => formatRoundOrInt($g_keluar_2),
            'n_keluar_2_roll' => formatRoundOrInt($g_keluar_2_roll),
            'n_adjustment' => formatRoundOrInt($g_adjustment),
            'n_saldo_akhir' => formatRoundOrInt($g_saldo_akhir),
            'n_saldo_akhir_roll' => formatRoundOrInt($g_saldo_akhir_roll),
            'n_so' => formatRoundOrInt($g_so),
            'n_so_roll' => formatRoundOrInt($g_so_roll),
            'n_selisih' => formatRoundOrInt($g_selisih),
            'n_selisih_roll' => formatRoundOrInt($g_selisih_roll),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function detail_exp_mutasi_cutting($sql, $query, $detail = [], $dfrom = '', $dto = '', $i_bagian = '')
    {
        $g_saldo_awal = 0;
        $g_masuk = 0;
        $g_stb = 0;
        $g_retur = 0;
        $g_sahir = 0;
        $g_sahir_product = 0;
        foreach ($sql->result() as $key) {
            $g_saldo_awal += (float) $key->sawal;
            $g_masuk += (float) $key->n_masuk;
            $g_stb += (float) $key->n_stb;
            $g_retur += (float) $key->n_retur;
            $g_sahir += (float) $key->sahir;
            $g_sahir_product += (float) $key->sahir_product;
        }

        $no = 0;
        $t_saldo_awal = 0;
        $t_masuk = 0;
        $t_stb = 0;
        $t_retur = 0;
        $t_sahir = 0;
        $t_sahir_product = 0;

        foreach ($query->result() as $key) {
            $no++;

            $params = [];
            if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                $params = [
                    'id_product_material_panel' => $key->id_material,
                    'd_from'                    => $dfrom,
                    'd_to'                      => $dto,
                    'i_bagian'                  => $i_bagian,
                    'report_type'               => null,
                    'laporan'                   => null,
                    'check'                     => null,
                ];
            }
            $params = json_encode($params);

            // $html = <<<HTML
            //     <span>$key->i_material<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            // HTML;

            $detail[] = array(
                'id' => $no,
                'pengirim' => $key->short,
                'i_product_wip' => $key->i_product_wip,
                'e_product_name' => $key->e_product_name,
                'e_bagian_name' => $key->e_bagian_name,
                'i_material' => $key->i_material,
                'e_material_name' => $key->e_material_name,
                'e_satuan_name' => $key->e_satuan_name,
                'n_saldo_awal' => formatRoundOrInt($key->sawal, 2),
                'n_masuk' => formatRoundOrInt($key->n_masuk, 2),
                'n_stb' => formatRoundOrInt($key->n_stb, 2),
                'n_retur' => formatRoundOrInt($key->n_retur, 2),
                'n_sahir' => formatRoundOrInt($key->sahir, 2),
                'n_sahir_product' => formatRoundOrInt($key->sahir_product, 2),
            );

            $t_saldo_awal += $key->sawal;
            $t_masuk += $key->n_masuk;
            $t_stb += $key->n_stb;
            $t_retur += $key->n_retur;
            $t_sahir += $key->sahir;
            $t_sahir_product += $key->sahir_product;
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Total Per Page',
            'n_saldo_awal' => formatRoundOrInt($t_saldo_awal, 2),
            'n_masuk' => formatRoundOrInt($t_masuk, 2),
            'n_stb' => formatRoundOrInt($t_stb, 2),
            'n_retur' => formatRoundOrInt($t_retur, 2),
            'n_sahir' => formatRoundOrInt($t_sahir, 2),
            'n_sahir_product' => formatRoundOrInt($t_sahir_product, 2),
        ];

        // Grand total
        $extra_row[] = [
            "id" => "#",
            'e_material_name' => 'Grand Total',
            'n_saldo_awal' => formatRoundOrInt($g_saldo_awal, 2),
            'n_masuk' => formatRoundOrInt($g_masuk, 2),
            'n_stb' => formatRoundOrInt($g_stb, 2),
            'n_retur' => formatRoundOrInt($g_retur, 2),
            'n_sahir' => formatRoundOrInt($g_sahir, 2),
            'n_sahir_product' => formatRoundOrInt($g_sahir_product, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function set_spreadsheet_mutasi_makloon_jahit($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [], $filter_packing, $filter_cutting, $i_supplier, $i_type)
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];


        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI MAKLOON JAHIT")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Makloon Jahit');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $h = 5;
        $header = [
            'No',
            'Nama Supplier',
            'Kode',
            'Nama Barang',
            'Warna',
            'Ukuran',
            'Saldo Awal',
            'Masuk',
            'Keluar',
            'Retur',
            'Saldo Akhir',
            'Stock Opname',
            'Selisih',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->e_supplier_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->n_saldo_awal,
                    $row->n_masuk,
                    $row->n_keluar,
                    $row->n_retur,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    $row->n_selisih,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        } else {
            $ada_data = false;
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */
        $nama_file = "Mutasi-Makloon-Jahit" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_makloon_packing($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [], $filter_packing, $filter_cutting, $i_supplier, $i_type)
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];


        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI MAKLOON PACKING")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Makloon Packing');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $h = 5;
        $header = [
            'No',
            'Nama Supplier',
            'Kode',
            'Nama Barang',
            'Warna',
            'Ukuran',
            'Saldo Awal',
            'Masuk',
            'Keluar',
            'Retur',
            'Saldo Akhir',
            'Stock Opname',
            'Selisih',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->e_supplier_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->n_saldo_awal,
                    $row->n_masuk,
                    $row->n_keluar,
                    $row->n_retur,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    $row->n_selisih,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        } else {
            $ada_data = false;
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */
        $nama_file = "Mutasi-Makloon-Packing" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_makloon_grey($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [], $filter_packing, $filter_cutting, $i_supplier, $i_type)
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];


        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI MAKLOON GREY")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Makloon Grey');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $h = 5;
        $header = [
            'No',
            'Nama Supplier',
            'Kode',
            'Nama Barang',
            'Warna',
            'Ukuran',
            'Saldo Awal',
            'Masuk',
            'Masuk Lain (Toleransi)',
            'Keluar',
            'Keluar Lain (Susut)',
            'Retur',
            'Saldo Akhir',
            'Stock Opname',
            'Selisih',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->e_supplier_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->n_saldo_awal,
                    $row->n_masuk,
                    $row->n_masuk_lain,
                    $row->n_keluar,
                    $row->n_keluar_lain,
                    $row->n_retur,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    $row->n_selisih,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        } else {
            $ada_data = false;
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */
        $nama_file = "Mutasi-Makloon-Grey" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_makloon_pengesetan($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [], $filter_packing, $filter_cutting, $i_supplier, $i_type)
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];


        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI MAKLOON PENGESETAN")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Makloon Set');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $h = 5;
        $header = [
            'No',
            'Nama Supplier',
            'Kode',
            'Nama Barang',
            'Warna',
            'Ukuran',
            'Saldo Awal',
            'Masuk',
            'Keluar',
            'Retur',
            'Saldo Akhir',
            'Stock Opname',
            'Selisih',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->e_supplier_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->n_saldo_awal,
                    $row->n_masuk,
                    $row->n_keluar,
                    $row->n_retur,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    $row->n_selisih,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        } else {
            $ada_data = false;
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */
        $nama_file = "Mutasi-Makloon-Pengesetan" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_makloon_finishing($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [], $filter_packing, $filter_cutting, $i_supplier, $i_type)
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];


        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI MAKLOON FINISHING")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Makloon Fin');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting, $i_supplier, $i_type);
        $h = 5;
        $header = [
            'No',
            'Nama Supplier',
            'Kode',
            'Nama Barang',
            'Warna',
            'Ukuran',
            'Saldo Awal',
            'Masuk',
            'Keluar',
            'Retur',
            'Saldo Akhir',
            'Stock Opname',
            'Selisih',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->e_supplier_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->n_saldo_awal,
                    $row->n_masuk,
                    $row->n_keluar,
                    $row->n_retur,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    $row->n_selisih,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        } else {
            $ada_data = false;
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */
        $nama_file = "Mutasi-Makloon-Finishing" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_packing($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [], $filter_packing, $filter_cutting)
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];


        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI PACKING")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Packing');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Bagian',
            'Warna',
            'Size',
            'Kategori Penjualan',
            'Sawal Bagus',
            'Sawal Perbaikan',
            'Masuk dari Finishing (Bagus)',
            'Masuk dari Finishing (Hasil Perbaikan)',
            'Masuk dari Pengadaan (Bagus)',
            'Masuk dari Pengadaan (Hasil Perbaikan)',
            'Masuk dari Gudang Jadi (Retur)',
            'Masuk dari Makloon',
            'Masuk dari Konversi Repair',
            'Keluar ke Gudang Jadi (Bagus)',
            'Keluar ke Gudang Jadi (Hasil Perbaikan)',
            'Keluar ke Finishing (Retur Bagus)',
            'Keluar ke Finishing (Retur Repair)',
            'Keluar ke Makloon',
            'Keluar ke Konversi Bagus',
            'Adjustment (Bagus)',
            'Sakhir (Bagus)',
            'Sakhir (Hasil Perbaikan)',
            'SO (Bagus)',
            'SO (Perbaikan)',
            'Selisih (Bagus)',
            'Selisih (Perbaikan)',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->kode,
                    $row->nama,
                    $row->i_bagian . ' - ' . $row->nama_bagian,
                    $row->warna,
                    $row->size,
                    $row->kategori,
                    $row->n_saldo_awal,
                    $row->n_saldo_awal_repair,
                    $row->n_masuk_bagus,
                    $row->n_masuk_repair,
                    $row->n_masuk_pengadaan_bagus,
                    $row->n_masuk_pengadaan_repair,
                    $row->n_masuk_retur,
                    $row->n_masuk_makloon,
                    $row->n_masuk_konversi_bagus,
                    $row->n_keluar_bagus,
                    $row->n_keluar_repair,
                    $row->n_keluar_retur_bagus,
                    $row->n_keluar_retur_repair,
                    $row->n_keluar_makloon,
                    $row->n_keluar_konversi_repair,
                    @$row->n_adjustment ?? 0,
                    $row->n_saldo_akhir,
                    $row->n_saldo_akhir_repair,
                    $row->n_so,
                    $row->n_so_repair,
                    $row->n_selisih,
                    $row->n_selisih_repair,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        } else {
            $ada_data = false;
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */
        $nama_file = "Mutasi-Packing" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_pengesetan($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [])
    {
        ini_set('max_execution_time', 300);

        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI PENGESETAN")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Pengesetan');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Warna',
            'Size',
            'Kategori Penjualan',
            'Kode Panel',
            'Bagian',
            'Marker',
            'Jenis kain',
            'Sawal bagus',
            'Masuk dari Cutting',
            'Masuk dari Cutting Pihak Pengesetan',
            'Masuk dari Pengadaan',
            'Masuk dari Makloon',
            'Masuk Konversi',
            'Keluar ke Pengadaan Set (Baru)',
            'Keluar ke Pengadaan Set (Pengganti)',
            'Keluar ke Makloon',
            'Keluar Konversi',
            'Adjusment (Bagus)',
            'GIT',
            'Sakhir (Bagus)',
            'SO',
            'Selisih',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_product_wip,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->e_class_name,
                    $row->i_panel,
                    $row->bagian,
                    $row->e_marker_name,
                    $row->e_material_name,
                    $row->n_saldo_awal,
                    $row->n_masuk_cutting_bagus,
                    $row->n_masuk_cutting_repair,
                    $row->n_masuk_retur_pengadaan,
                    $row->n_masuk_makloon,
                    $row->n_masuk_konversi,
                    $row->n_keluar_cutting_baru,
                    $row->n_keluar_cutting_ganti,
                    $row->n_keluar_makloon,
                    $row->n_keluar_konversi,
                    @$row->n_adjustment ?? 0,
                    $row->n_git,
                    $row->n_saldo_akhir,
                    $row->n_so_bagus,
                    ((float) $row->n_saldo_akhir - (float) $row->n_so_bagus),
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                }
                $j++;
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $j);
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */

        // sheet barang jadi
        $spreadsheet->createSheet(1);
        $_GET['report_type'] = 'product';

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI PENGESETAN PRODUK")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('product');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Warna',
            'Size',
            'Sawal bagus',
            'Masuk dari Cutting',
            'Masuk dari Cutting Pihak Pengesetan',
            'Masuk dari Pengadaan',
            'Masuk dari Makloon',
            'Masuk Konversi',
            'Keluar ke Pengadaan Set (Baru)',
            'Keluar ke Pengadaan Set (Pengganti)',
            'Keluar ke Makloon',
            'Keluar Konversi',
            'Adjustment (Bagus)',
            'GIT',
            'Sakhir (Bagus)',
            'SO',
            'Selisih',
        ];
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
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->n_saldo_awal,
                    $row->n_masuk_cutting_bagus,
                    $row->n_masuk_cutting_repair,
                    $row->n_masuk_retur_pengadaan,
                    $row->n_masuk_makloon,
                    $row->n_masuk_konversi,
                    $row->n_keluar_cutting_baru,
                    $row->n_keluar_cutting_ganti,
                    $row->n_keluar_makloon,
                    $row->n_keluar_konversi,
                    @$row->n_adjustment ?? 0,
                    $row->n_git,
                    $row->n_saldo_akhir,
                    $row->n_so_bagus,
                    ((float) $row->n_saldo_akhir - (float) $row->n_so_bagus),
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                }
                $j++;
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $j);
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */


        $nama_file = "Mutasi-Pengesetan" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_pengadaan($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [])
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        // SHEET PRODUK
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI PENGADAAN")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('produk');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Warna',
            'Size',
            'Kategori Penjualan',
            'Sawal bagus',
            'Masuk dari Pengesetan (Baru)',
            'Masuk dari Pengesetan (Pengganti)',
            'Masuk dari Unit Jahit (Retur BB)',
            'Keluar ke Unit Jahit (BB Lengkap)',
            'Keluar ke Unit Jahit Kirim Retur BB (Sudah dilengkapi)',
            'Keluar ke Unit Packing (BB Lengkap)',
            'Keluar ke Unit Packing Kirim Retur BB (Sudah dilengkapi)',
            'Retur ke Pengesetan',
            'Adjustment (Bagus)',
            'GIT',
            'Sakhir (Bagus)',
            'SO',
            'Selisih',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_product_wip,
                    $row->e_product_wipname,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->e_class_name,
                    (float) $row->n_saldo_awal,
                    (float) $row->n_masuk_set_bagus,
                    (float) $row->n_masuk_set_repair,
                    (float) $row->n_masuk_retur_jahit,
                    (float) $row->n_keluar_jahit,
                    (float) $row->n_keluar_retur_jahit,
                    (float) $row->n_keluar_packing,
                    (float) $row->n_keluar_retur_packing,
                    (float) $row->n_keluar_retur_set,
                    (float) @$row->n_adjustment,
                    (float) $row->n_git,
                    (float) $row->n_saldo_akhir,
                    (float) $row->n_so_bagus,
                    ((float) $row->n_saldo_akhir - (float) $row->n_so_bagus)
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
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */

        $spreadsheet->createSheet(1);
        $_GET['report_type'] = 'material';
        // SHEET MATERIAL
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI PENGADAAN MATERIAL")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('material');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Material',
            'Satuan',
            'Saldo Awal',
            'Masuk dari Gudang Set Lengkap',
            'Masuk dari Retur Jahit',
            'Keluar STB Pengadaan',
            'Keluar Retur Pengadaan Ke Gudang Acc',
            'Keluar dari Retur Jahit (Rusak)',
            'Adjustment (Bagus)',
            'GIT',
            'Sakhir (Bagus)',
            'SO',
            'Selisih',
        ];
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
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_satuan_name,
                    $row->n_saldo_awal,
                    $row->n_masuk_1,
                    $row->n_masuk_2,
                    $row->n_keluar_1,
                    $row->n_keluar_2,
                    $row->n_keluar_3,
                    @$row->n_adjustment ?? 0,
                    $row->n_git,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    (float) $row->n_saldo_akhir - (float) $row->n_so
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */

        $nama_file = "Mutasi-Pengadaan" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_unit_jahit($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [])
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        // SHEET JAHIT
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI JAHIT")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('mutasi jahit');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Warna',
            'Size',
            'Kategori Penjualan',
            'Bagian',
            'Sawal bagus',
            'Sawal repair',
            'Masuk dari Pengadaan Terima BB',
            'Masuk dari Pengadaan Terima Retur BB',
            'Masuk dari Finishing Terima Repair',
            'Masuk dari Finishing Terima Sample',
            'Keluar ke Finishing Kirim BJ',
            'Keluar ke Finishing Kirim Repair',
            'Keluar ke Pengadaan Retur BB',
            'Adjustment (Bagus)',
            'Sakhir (Bagus)',
            'Sakhir (repair)',
            'SO (Bagus)',
            'SO (repair)',
            'Selisih (Bagus)',
            'Selisih (Repair)',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_class_name,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->e_bagian_name,
                    $row->saldoawal,
                    $row->saldoawal_repair,
                    $row->m_masuk,
                    $row->m_tolakan,
                    $row->m_retur,
                    $row->m_sample,
                    $row->k_keluar,
                    $row->k_retur,
                    $row->k_reject,
                    @$row->n_adjustment ?? 0,
                    $row->saldo_akhir,
                    $row->saldo_akhir_repair,
                    $row->so,
                    $row->so_repair,
                    $row->selisih,
                    $row->selisih_repair,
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
        for ($t = 7; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */

        $spreadsheet->createSheet(1);
        $_GET['jahit_type'] = 'bs';
        // SHEET JAHIT BS
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI JAHIT BS")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('bs');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Warna',
            'Size',
            'Bagian',
            'Saldo Awal',
            'Masuk Penerimaan Jahit Hasil Bagus',
            'Masuk Penerimaan Jahit Hasil Perbaikan',
            'Konversi Bagus ke BS',
            'Ke Pengadaan Kirim BS',
            'Adjustment',
            'Sakhir',
            'SO',
            'Selisih',
        ];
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
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            // var_dump($query->result());
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->e_bagian_name,
                    $row->n_saldo_awal,
                    $row->m_jahit_bs_bagus,
                    $row->m_jahit_bs_perbaikan,
                    $row->m_konversi_bs,
                    $row->k_pengadaan,
                    @$row->n_adjustment ?? 0,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    $row->n_selisih,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }

            $y = $j;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $y, "Saldo Akhir");
            for ($t = 7; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            /** End Sheet */
        }

        $nama_file = "Mutasi-Jahit" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_finishing($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [])
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        // SHEET Produk
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI FINISHING")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Finishing');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Warna',
            'Size',
            'Kategori Penjualan',
            'Sawal Bagus',
            'Sawal Perbaikan',
            'Masuk dari Supplier',
            'Masuk dari Unit Jahit Terima BJ',
            'Masuk dari Unit Jahit Terima Perbaikan',
            'Masuk dari Gudang Jadi',
            'Masuk dari Packing Bagus',
            'Masuk dari Packing Perbaikan',
            'Masuk dari Makloon',
            'Masuk dari Konversi Bagus',
            'Keluar Retur ke Supplier',
            'Keluar ke Packing Bagus',
            'Keluar ke Packing Perbaikan',
            'Keluar ke Gudang Jadi',
            'Keluar ke Gudang Jadi Grade B',
            'Keluar ke Unit Jahit',
            'Keluar ke Lain-lain',
            'Keluar ke Makloon',
            'Keluar ke Konversi Perbaikan',
            'Adjustment (Bagus)',
            'GIT',
            'Sakhir (Bagus)',
            'Sakhir (Perbaikan)',
            'SO (Bagus)',
            'SO (Perbaikan)',
            'Selisih (Bagus)',
            'Selisih (Perbaikan)',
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_product_wip,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->e_class_name,
                    $row->n_saldo_awal,
                    $row->n_saldo_awal_repair,
                    $row->n_masuk_8,
                    $row->n_masuk_1,
                    $row->n_masuk_2,
                    $row->n_masuk_3,
                    $row->n_masuk_6,
                    $row->n_masuk_4,
                    $row->n_masuk_5,
                    $row->n_masuk_7,
                    $row->n_keluar_9,
                    $row->n_keluar_1,
                    $row->n_keluar_7,
                    $row->n_keluar_2,
                    $row->n_keluar_3,
                    $row->n_keluar_4,
                    $row->n_keluar_5,
                    $row->n_keluar_6,
                    $row->n_keluar_8,
                    @$row->n_adjustment ?? 0,
                    $row->n_git,
                    $row->n_saldo_akhir,
                    $row->n_saldo_akhir_repair,
                    $row->n_so,
                    $row->n_so_repair,
                    $row->n_selisih,
                    $row->n_selisih_repair,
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
        for ($t = 6; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */

        $spreadsheet->createSheet(1);
        $_GET['report_type'] = 'material';
        // SHEET MATERIAL
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI FINISHING MATERIAL")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('material');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Material',
            'Satuan',
            'Saldo Awal',
            'Masuk dari Acc Packing',
            'Masuk dari Retur Packing',
            'Keluar STB Finishing',
            'Keluar Retur Finishing Ke Gudang Acc',
            'Keluar Retur Packing (Rusak)',
            'Adjustment',
            'GIT',
            'Saldo Akhir',
            'SO',
            'Selisih',
        ];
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
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_satuan_name,
                    $row->n_saldo_awal,
                    $row->n_masuk_1,
                    $row->n_masuk_2,
                    $row->n_keluar_1,
                    $row->n_keluar_2,
                    $row->n_keluar_3,
                    @$row->n_adjustment ?? 0,
                    $row->n_git,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    (float) $row->n_saldo_akhir - (float) $row->n_so
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[3] . $y);
        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */

        $nama_file = "Mutasi-Finishing" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_warping($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [])
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI WARPING")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Warping');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Saldo Awal',
            'Masuk dari Gudang Benang',
            'Penyesuaian Oli',
            'Keluar ke Knitting',
            'Keluar ke Gudang Benang (Retur)',
            'Konvers BS',
            'Saldo Akhir',
            'SO',
            'Selisih'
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_material,
                    $row->e_material_name,
                    $row->n_saldo_awal,
                    $row->n_masuk_1,
                    $row->n_masuk_2,
                    $row->n_keluar_1,
                    $row->n_keluar_2,
                    $row->n_keluar_3,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    $row->n_selisih,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[2] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        /** End Sheet */
        $nama_file = "Mutasi-Warping" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_knitting($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [])
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KNITTING")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Knitting');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Saldo Awal',
            'Masuk dari Gudang Benang',
            'Masuk dari warping',
            'Keluar ke Grey',
            'Keluar ke Gudang Benang (Retur)',
            'Keluar Konversi ke BS',
            'Saldo Akhir',
            'SO',
            'Selisih'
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_material,
                    $row->e_material_name,
                    $row->n_saldo_awal,
                    $row->n_masuk_1,
                    $row->n_masuk_2,
                    $row->n_keluar_1,
                    $row->n_keluar_2,
                    $row->n_keluar_4,
                    $row->n_saldo_akhir,
                    $row->n_so,
                    $row->n_selisih,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[2] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        // /** End Sheet */
        $nama_file = "Mutasi-Knitting" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_cutting($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [], $filter_packing, $filter_cutting)
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI CUTTING")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Cutting');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $filter_packing, $filter_cutting);
        $h = 5;
        $header = [
            'No',
            'Pengirim',
            'Kode Barang',
            'Nama Barang',
            'Bagian',
            'Kode Material',
            'Nama Material',
            'Satuan',
            'Saldo Awal',
            'Masuk dari Gudang Bahan Baku',
            'Keluar STB Cutting',
            'Keluar Retur ke Gudang Bahan Baku',
            'Saldo Akhir Material',
            'Saldo Akhir Barang'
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->short,
                    $row->i_product_wip,
                    $row->e_product_name,
                    $row->e_bagian_name,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_satuan_name,
                    $row->sawal,
                    $row->n_masuk,
                    $row->n_stb,
                    $row->n_retur,
                    $row->sahir,
                    $row->sahir_product
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $nama_file = "Mutasi-Cutting" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    private function set_spreadsheet_mutasi_grey($spreadsheet, $date_from, $date_to, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, $param_excel = [])
    {
        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI GREY")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Grey');

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $h = 5;
        $header = [
            'No',
            'Kode',
            'Nama Barang',
            'Satuan',
            'Group Barang',
            'Saldo Awal',
            'Saldo Awal Roll',
            'Masuk dari Knitting',
            'Masuk dari Knitting Roll',
            'Masuk dari Makloon',
            'Masuk dari Makloon Roll',
            'Keluar ke Makloon',
            'Keluar ke Makloon Roll',
            'Keluar ke Gudang Bahan Baku',
            'Keluar ke Gudang Bahan Baku Roll',
            'Saldo Akhir',
            'Saldo Akhir Roll',
            'SO',
            'SO Roll',
            'Selisih',
            'Selisih Roll'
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
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_satuan_name,
                    $row->e_nama_group_barang,
                    $row->n_saldo_awal,
                    $row->n_saldo_awal_roll,
                    $row->n_masuk_1,
                    $row->n_masuk_1_roll,
                    $row->n_masuk_2,
                    $row->n_masuk_2_roll,
                    $row->n_keluar_2,
                    $row->n_keluar_2_roll,
                    $row->n_keluar_1,
                    $row->n_keluar_1_roll,
                    $row->n_saldo_akhir,
                    $row->n_saldo_akhir_roll,
                    $row->n_so,
                    $row->n_so_roll,
                    $row->n_selisih,
                    $row->n_selisih_roll
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $nama_file = "Mutasi-Grey" . '_' . $date_from . "_" . $date_to . ".xlsx";

        return $nama_file;
    }

    public function export_template_excel_mutasi_makloon($i_supplier, $i_type, $e_mutasi_periode)
    {
        ini_set('memory_limit', '1024M');

        $spreadsheet = new Spreadsheet;
        $nama_file = '';

        switch ($i_supplier) {
            case $i_type == $this->JAHIT:
                $nama_file = $this->template_upload_excel_mutasi_makloon_jahit($spreadsheet, $i_supplier);
                break;

            case $i_type == $this->PACKING:
                $nama_file = $this->template_upload_excel_mutasi_makloon_packing($spreadsheet, $i_supplier);
                break;

            default:
                break;
        }

        if ($nama_file == '') {
            die('Terjadi kesalahan, hubungi bagian MIS');
        }

        $writer = new Xlsx($spreadsheet);
        /** xls file
         *
         * header('Content-Type: application/vnd.ms-excel');
         */
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    // download template
    public function export_template_excel_mutasi($i_bagian, $e_mutasi_periode)
    {
        ini_set('memory_limit', '1024M');

        $spreadsheet = new Spreadsheet;
        $nama_file = '';

        switch ($i_bagian) {
            case in_array($i_bagian, $this->get_list_i_bagian($this->PENGADAAN)):
                $nama_file = $this->template_upload_excel_mutasi_pengadaan($spreadsheet, $i_bagian);
                break;

            case in_array($i_bagian, $this->get_list_i_bagian($this->FINISHING)):
                $nama_file = $this->template_upload_excel_mutasi_finishing($spreadsheet, $i_bagian);
                break;

            case in_array($i_bagian, /* ['PACK01', 'UP001', 'PCK002', 'PCK001', 'JHB01'] */ $this->mmaster->list_bagian_unit_packing):
                $nama_file = $this->template_upload_excel_mutasi_packing($spreadsheet, $i_bagian);
                break;

            case in_array($i_bagian, $this->get_list_i_bagian($this->PENGESETAN)):
                $nama_file = $this->template_upload_excel_mutasi_pengesetan($spreadsheet, $i_bagian);
                break;

            case in_array($i_bagian, $this->mmaster->list_bagian_unit_jahit):
                $nama_file = $this->template_upload_excel_mutasi_jahit($spreadsheet, $i_bagian);
                break;

            default:
                break;
        }

        if ($nama_file == '') {
            die('Terjadi kesalahan, hubungi bagian MIS');
        }

        $writer = new Xlsx($spreadsheet);
        /** xls file
         *
         * header('Content-Type: application/vnd.ms-excel');
         */
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    private function template_upload_excel_mutasi_makloon_jahit($spreadsheet, $i_supplier)
    {
        $spreadsheet->getActiveSheet()->setTitle('Produk');
        $sharedStyle = new Style();
        $sharedStyle->applyFromArray(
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

        /* sheet produk */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('A', 'G') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $validation = $spreadsheet->getActiveSheet()->getCell("F1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Barang')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')
            ->setCellValue('G1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product($this->id_company);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_product_base)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_remark)
                ->setCellValue("G$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:G$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("G2:G$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("G2:G$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $nama_file = "Template_import_mutasi_stok_makloon_jahit.xlsx";
        return $nama_file;
    }

    private function template_upload_excel_mutasi_makloon_packing($spreadsheet, $i_supplier)
    {
        $spreadsheet->getActiveSheet()->setTitle('Produk');
        $sharedStyle = new Style();
        $sharedStyle->applyFromArray(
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

        /* sheet produk */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('A', 'G') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $validation = $spreadsheet->getActiveSheet()->getCell("F1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Barang')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')
            ->setCellValue('G1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product($this->id_company);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_product_wip)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_remark)
                ->setCellValue("G$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:G$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("G2:G$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("G2:G$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $nama_file = "Template_import_mutasi_stok_makloon_packing.xlsx";
        return $nama_file;
    }

    private function template_upload_excel_mutasi_pengadaan($spreadsheet, $i_bagian)
    {
        $spreadsheet->getActiveSheet()->setTitle('Produk');
        $sharedStyle = new Style();
        $sharedStyle->applyFromArray(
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

        /* sheet produk */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('A', 'G') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $validation = $spreadsheet->getActiveSheet()->getCell("F1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Barang')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')
            ->setCellValue('G1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product($this->id_company);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_product_wip)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_remark)
                ->setCellValue("G$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:G$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("G2:G$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("G2:G$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        /* sheet material */
        $spreadsheet->createSheet(1);
        $spreadsheet->setActiveSheetIndex(1);
        $spreadsheet->getActiveSheet()->setTitle('material');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);

        $validation = $spreadsheet->getActiveSheet()->getCell("E1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_DECIMAL);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Material')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Material')
            ->setCellValue('E1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_material($this->id_company, $i_bagian);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id)
                ->setCellValue("C$row", $_row->i_material)
                ->setCellValue("D$row", $_row->e_material_name)
                ->setCellValue("E$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:E$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("E2:E$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("E2:E$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        foreach (range('A', 'E') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $nama_file = "Template_import_mutasi_stok_pengadaan.xlsx";
        return $nama_file;
    }

    private function template_upload_excel_mutasi_finishing($spreadsheet, $i_bagian)
    {
        $spreadsheet->getActiveSheet()->setTitle('Produk');
        $sharedStyle = new Style();
        $sharedStyle->applyFromArray(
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

        /* sheet produk */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('A', 'G') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $validation = $spreadsheet->getActiveSheet()->getCell("F1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Barang')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')
            ->setCellValue('G1', 'Quantity')
            ->setCellValue('H1', 'Quantity Repair');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product($this->id_company);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_product_wip)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_remark)
                ->setCellValue("G$row", "")
                ->setCellValue("H$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:H$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("G2:H$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("G2:H$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        /* sheet material */
        $spreadsheet->createSheet(1);
        $spreadsheet->setActiveSheetIndex(1);
        $spreadsheet->getActiveSheet()->setTitle('material');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);

        $validation = $spreadsheet->getActiveSheet()->getCell("E1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_DECIMAL);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Material')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Material')
            ->setCellValue('E1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_material($this->id_company, $i_bagian);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id)
                ->setCellValue("C$row", $_row->i_material)
                ->setCellValue("D$row", $_row->e_material_name)
                ->setCellValue("E$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:E$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("E2:E$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("E2:E$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        foreach (range('A', 'E') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $nama_file = "Template_import_mutasi_stok_finishing.xlsx";
        return $nama_file;
    }

    private function template_upload_excel_mutasi_packing($spreadsheet, $i_bagian)
    {
        $spreadsheet->getActiveSheet()->setTitle('Produk');
        $sharedStyle = new Style();
        $sharedStyle->applyFromArray(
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

        /* sheet produk */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('A', 'H') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $validation = $spreadsheet->getActiveSheet()->getCell("G1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Barang')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')
            ->setCellValue('G1', 'Quantity')
            ->setCellValue('H1', 'Quantity Repair');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product($this->id_company);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_product_base)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_remark)
                ->setCellValue("G$row", "")
                ->setCellValue("H$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:H$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("G2:H$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("G2:H$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $nama_file = "Template_import_mutasi_stok_packing.xlsx";
        return $nama_file;
    }

    private function template_upload_excel_mutasi_pengesetan($spreadsheet, $i_bagian)
    {
        $spreadsheet->getActiveSheet()->setTitle('Produk');
        $sharedStyle = new Style();
        $sharedStyle->applyFromArray(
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

        /* sheet produk */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('A', 'H') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $validation = $spreadsheet->getActiveSheet()->getCell("H1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Panel')
            ->setCellValue('C1', 'Kode')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')
            ->setCellValue('G1', 'Bagian')
            ->setCellValue('H1', 'Kode Material')
            ->setCellValue('I1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product_pengesetan($this->id_company);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_panel_item)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_name)
                ->setCellValue("G$row", $_row->bagian)
                ->setCellValue("H$row", $_row->i_material)
                ->setCellValue("I$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:I$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("I2:I$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("I2:I$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $nama_file = "Template_import_mutasi_stok_pengesetan.xlsx";
        return $nama_file;
    }

    private function template_upload_excel_mutasi_jahit($spreadsheet, $i_bagian)
    {
        $spreadsheet->getActiveSheet()->setTitle('Produk');
        $sharedStyle = new Style();
        $sharedStyle->applyFromArray(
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

        /* sheet produk */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('A', 'H') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $validation = $spreadsheet->getActiveSheet()->getCell("F1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Barang')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')
            ->setCellValue('G1', 'Quantity')
            ->setCellValue('H1', 'Perbaikan');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product($this->id_company);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_product_wip)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_remark)
                ->setCellValue("G$row", "")
                ->setCellValue("H$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:H$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("G2:H$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("G2:H$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $nama_file = "Template_import_mutasi_stok_jahit.xlsx";
        return $nama_file;
    }

    public function kartu_stock()
    {
        /** segment 4 menampung id material/ id panel item */
        $id_product_material_panel = $this->input->post('id_product_material_panel');
        $d_from = $this->input->post('d_from');
        $d_to = $this->input->post('d_to');
        $i_bagian = $this->input->post('i_bagian');
        $report_type = $this->input->post('report_type');
        $laporan = $this->input->post('laporan');
        $check = $this->input->post('check');

        $text_bagian = $this->mmaster->get_text_bagian($i_bagian);
        $title = 'Kartu Stock ' . ucwords($text_bagian);

        /** default parameter */
        $awal = DateTime::createFromFormat('Y-m-d', $d_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $d_to);

        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $d_from) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }

        $query = $this->mmaster->get_lokasi($i_bagian);
        $lokasi = $query->row();

        $product = null;
        switch (true) {
            case in_array($i_bagian, $this->get_list_i_bagian($this->PENGESETAN)): {
                    if (@$report_type == 'produk') {
                        $query = $this->mmaster->get_panel_item($id_panel_item = null, $id_product_wip = $id_product_material_panel);
                    } else {
                        $query = $this->mmaster->get_panel_item($id_panel_item = $id_product_material_panel, $id_product_wip = null);
                    }
                    $product = $query->row();
                    break;
                }
            case in_array($i_bagian, $this->get_list_i_bagian($this->PENGADAAN)) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = null, $id_product_wip = $id_product_material_panel);
                    $product = $query->row();
                    break;
                }
            case in_array($i_bagian, $this->get_list_i_bagian($this->FINISHING)) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                    $product = $query->row();
                    break;
                }
            case in_array($i_bagian, $this->get_list_i_bagian($this->JAHIT)) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                    $product = $query->row();
                    break;
                }
            case in_array($i_bagian, $this->get_list_i_bagian($this->PACKING)) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                    $product = $query->row();
                    break;
                }
            default: // sebagai material
                $query = $this->mmaster->get_material($id_product_material_panel);
                $product = $query->row();
                break;
        }


        // $query = $this->mmaster->get_kartu_stock($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $i_bagian, $i_status = '6', $id_product_base);
        $detail = $this->mmaster->get_kartu_stock($i_bagian, $d_from, $d_to, $id_product_material_panel);

        $ibagian = $this->db->query("SELECT f_pusat FROM tr_bagian WHERE i_bagian = '$i_bagian' AND i_type = '04' AND id_company = $this->id_company", FALSE);

        $data = [
            'title' => $title,
            'laporan'   => $laporan,
            'check'     => $check,
            'd_from' => $d_from,
            'd_to' => $d_to,
            'lokasi' => $lokasi,
            'product' => $product,
            'detail' => $detail->result(),
            'f_pusat' => ($ibagian->num_rows() > 0) ? $ibagian->row()->f_pusat : 'f',
            'i_bagian' => $i_bagian,
            'report_type' => $report_type
        ];

        echo json_encode($data);
    }

    public function kartu_stock_external()
    {
        /** segment 4 menampung id material/ id panel item */
        $id_product_material_panel = $this->input->post('id_product_material_panel');
        $d_from = $this->input->post('d_from');
        $d_to = $this->input->post('d_to');
        $i_bagian = $this->input->post('i_bagian');
        $i_supplier = $this->input->post('i_supplier');
        $i_type = $this->input->post('i_type');
        $report_type = $this->input->post('report_type');
        $laporan = $this->input->post('laporan');
        $check = $this->input->post('check');

        $text_type = $this->mmaster->get_type_name($i_type);
        $title = 'Kartu Stock ' . ucwords($text_type);

        $product = null;
        switch (true) {
            case in_array($i_type, [$this->JAHIT]) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                    $product = $query->row();
                    break;
                }
            case in_array($i_type, [$this->PACKING]) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                    $product = $query->row();
                    break;
                }
            case in_array($i_type, [$this->GREY]) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                    $product = $query->row();
                    break;
                }
            case in_array($i_type, [$this->PENGESETAN]) && @$report_type == 'panel': {
                    $query = $this->mmaster->get_panel_item($id_product_base = $id_product_material_panel, $id_product_wip = null);
                    $product = $query->row();
                    break;
                }
            case in_array($i_type, [$this->FINISHING]) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                    $product = $query->row();
                    break;
                }
            default: // sebagai product
                $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                $product = $query->row();
                break;
        }

        $detail = $this->mmaster->get_kartu_stock_external($i_supplier, $d_from, $d_to, $id_product_material_panel, $i_type);

        $data = [
            'title' => $title,
            'laporan'   => $laporan,
            'check'     => $check,
            'd_from' => $d_from,
            'd_to' => $d_to,
            'product' => $product,
            'detail' => $detail->result(),
            'i_bagian' => $i_bagian,
            'i_supplier' => $i_supplier,
            'i_type' => $i_type,
            'report_type' => $report_type
        ];

        echo json_encode($data);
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
        $query = $this->mmaster->get_supplier($q);
        foreach ($query->result() as $row) {
            $all_supplier[] = [
                'id' => $row->id,
                'text' => $row->i_supplier . ' - ' . $row->e_supplier_name,
                'name' => $row->e_supplier_name
            ];
        }

        if ($query->num_rows() > 0) {
            $all_supplier[] = [
                'id' => 0,
                'text' => 'SEMUA SUPPLIER',
                'name' => 'SEMUA SUPPLIER'
            ];
        }

        usort($all_supplier, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

        if (count($all_supplier) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_supplier;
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

        /* if($query->num_rows() > 0) {
            $all_type[] = [
                'id' => '00',
                'text' => 'SEMUA TIPE',
                'name' => 'SEMUA TIPE'
            ];
        } */

        usort($all_type, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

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

        /* $all_bagian[] = [
            'id' => 'UJ000',
            'text' => 'UNIT JAHIT (ALL)',
            'name' => 'UNIT JAHIT'
        ];

        $all_bagian[] = [
            'id' => 'PACK00',
            'text' => 'UNIT PACKING (ALL)',
            'name' => 'UNIT PACKING'
        ]; */

        $all_bagian[] = [
            'id' => 'CUT00',
            'text' => 'CUTTING (ALL)',
            'name' => 'CUTTING'
        ];

        $all_bagian[] = [
            'id' => 'UJ00',
            'text' => 'UNIT JAHIT (ALL)',
            'name' => 'UNIT JAHIT'
        ];

        usort($all_bagian, function ($a, $b) use ($q) {
            if (strval($q) == '') {
                return strcmp($a['name'], $b['name']);
            } else {
                if (strpos($a['name'], $q, 0) !== false || strpos($a['text'], $q, 0) !== false) {
                    return strcmp($a['name'], $b['name']);
                }
            }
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
    /** filter function */
    // public function get_list_i_bagian($i_type=null)
    // {
    //     if ($i_type == null) {
    //         $i_type = $this->PENGESETAN;
    //     }

    //     $query = $this->mmaster->get_list_i_bagian($i_type);
    //     if ($query->num_rows() >= 1) {
    //         $array = [];
    //         foreach ($query->result() as $row)  {
    //             $array[] = $row->i_bagian;
    //         }
    //         // var_dump($array); die();
    //         return $array;
    //     }

    //     return [];
    // }

    public function get_list_i_bagian($i_type = null)
    {
        return $this->mmaster->get_list_i_bagian($i_type);
    }

    public function get_list_type_import()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all type */
        $all_type = [];
        $query = $this->mmaster->get_type_import($q);
        foreach ($query->result() as $row) {
            $all_type[] = [
                'id' => $row->i_type,
                'text' => $row->i_type . ' - ' . $row->e_type_name,
                'name' => $row->e_type_name
            ];
        }

        usort($all_type, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        if (count($all_type) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_type;
        }

        echo json_encode($response);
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

    public function get_list_supplier_import()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all supplier */
        $all_supplier = [];
        $query = $this->mmaster->get_supplier_import($q);
        foreach ($query->result() as $row) {
            $all_supplier[] = [
                'id' => $row->id,
                'text' => $row->i_supplier . ' - ' . $row->e_supplier_name,
                'name' => $row->e_supplier_name
            ];
        }

        usort($all_supplier, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        if (count($all_supplier) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_supplier;
        }

        echo json_encode($response);
    }

    public function export_kartu_stock()
    {
        ini_set('memory_limit', -1);
        set_time_limit(300);

        /** Parameter */
        $id_product_material_panel = $this->input->post('id_product_material_panel');
        $d_from = $this->input->post('d_from');
        $d_to = $this->input->post('d_to');
        $i_bagian = $this->input->post('i_bagian');
        $i_type = $this->input->post('i_type');
        $i_supplier = $this->input->post('i_supplier');
        $report_type = $this->input->post('report_type');
        $laporan = $this->input->post('laporan');
        $check = $this->input->post('check');

        $text_bagian = $this->mmaster->get_text_bagian($i_bagian);
        $title = 'Kartu Stock ' . ucwords($text_bagian);

        /** default parameter */
        $awal = DateTime::createFromFormat('Y-m-d', $d_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $d_to);

        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $d_from) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }

        $query = $this->mmaster->get_lokasi($i_bagian);
        $lokasi = $query->row();

        $product = null;
        switch (true) {
            case in_array($i_bagian, $this->get_list_i_bagian($this->PENGESETAN)): {
                    if (@$report_type == 'produk') {
                        $query = $this->mmaster->get_panel_item($id_panel_item = null, $id_product_wip = $id_product_material_panel);
                    } else {
                        $query = $this->mmaster->get_panel_item($id_panel_item = $id_product_material_panel, $id_product_wip = null);
                    }
                    $product = $query->row();
                    break;
                }
            case in_array($i_bagian, $this->get_list_i_bagian($this->PENGADAAN)) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = null, $id_product_wip = $id_product_material_panel);
                    $product = $query->row();
                    break;
                }
            case in_array($i_bagian, $this->get_list_i_bagian($this->FINISHING)) && @$report_type == 'produk': {
                    $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                    $product = $query->row();
                    break;
                }
            default: // sebagai material
                $query = $this->mmaster->get_material($id_product_material_panel);
                $product = $query->row();
                break;
        }

        if (in_array($i_type, [$this->GREY, $this->JAHIT, $this->PACKING, $this->PENGESETAN, $this->FINISHING])) {
            $detail = $this->mmaster->get_kartu_stock_external($i_supplier, $d_from, $d_to, $id_product_material_panel, $i_type);
            if ($this->PENGESETAN == $i_type) {
                $query = $this->mmaster->get_panel_item($id_panel_item = $id_product_material_panel, $id_product_wip = null);
                $product = $query->row();
            } else {
                $query = $this->mmaster->get_product($id_product_base = $id_product_material_panel, $id_product_wip = null);
                $product = $query->row();
            }
        } else {
            $detail = $this->mmaster->get_kartu_stock($i_bagian, $d_from, $d_to, $id_product_material_panel);
        }

        $ibagian = $this->db->query("SELECT f_pusat FROM tr_bagian WHERE i_bagian = '$i_bagian' AND i_type = '04' AND id_company = $this->id_company", FALSE);

        $f_pusat = ($ibagian->num_rows() > 0) ? $ibagian->row()->f_pusat : 'f';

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
            case in_array($i_bagian, $this->mmaster->list_bagian_unit_cutting): {
                    $nama_file = $this->_cutting_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    break;
                }

            case in_array($i_bagian, $this->mmaster->list_bagian_unit_pengesetan): {
                    $nama_file = $this->_pengesetan_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    break;
                }

            case in_array($i_bagian, $this->mmaster->list_bagian_unit_pengadaan): {
                    if (@$report_type != null && @$report_type != '' && @$report_type == 'material') {
                        $nama_file = $this->_pengadaan_material_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    } else {
                        $nama_file = $this->_pengadaan_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    }
                    break;
                }

            case in_array($i_bagian, $this->mmaster->list_bagian_unit_finishing): {
                    if (@$report_type != null && @$report_type != '' && @$report_type == 'material') {
                        $nama_file = $this->_finishing_material_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    } else {
                        $nama_file = $this->_finishing_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    }
                    break;
                }

            case in_array($i_bagian, $this->mmaster->list_bagian_grey): {
                    $nama_file = $this->_grey_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    break;
                }

            case in_array($i_bagian, $this->mmaster->list_bagian_warping): {
                    $nama_file = $this->_warping_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    break;
                }

            case in_array($i_bagian, $this->mmaster->list_bagian_knitting): {
                    $nama_file = $this->_knitting_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    break;
                }

            case in_array($i_type, [$this->PENGESETAN]): {
                    $nama_file = $this->_pengesetan_external_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    break;
                }

            case in_array($i_type, [$this->FINISHING]): {
                    $nama_file = $this->_finishing_external_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check);
                    break;
                }

            default:
                break;
        }

        $writer = new Xlsx($spreadsheet);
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
            'data'      => $ada_data,
        );
        die(json_encode($response));
    }

    public function _pengesetan_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = ($report_type != null && $report_type == 'produk') ? "$product->i_product_wip - $product->e_product_wipname" : "$product->bagian - $product->e_material_name [$product->i_material]";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK PENGESETAN KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "GIT",
            "Saldo\nBagus",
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

        $q_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_git,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 6, ''), $q_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Pengesetan_Produk_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _cutting_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_material - $product->e_material_name";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK CUTTING KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "Saldo\nBagus",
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

        $q_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 5, ''), $q_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[5] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Cutting_Produk_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _pengadaan_material_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_material - $product->e_material_name";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK PENGADAAN MATERIAL KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "GIT",
            "Saldo\nBagus",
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

        $q_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_git,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 6, ''), $q_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Pengadaan_Material_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _pengadaan_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_product_wip - $product->e_product_wipname [$product->e_color_name]";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK PENGADAAN KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "GIT",
            "Saldo\nBagus",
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

        $q_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_git,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 6, ''), $q_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Pengadaan_Kode_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _finishing_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_product_wip - $product->e_product_wipname [$product->e_color_name]";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK FINISHING KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Masuk\nRepair",
            "Keluar\nBagus",
            "Keluar\nRepair",
            "GIT",
            "Saldo\nBagus",
            "Saldo\nRepair",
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

        $q_saldo_akhir = 0;
        $q_saldo_akhir_repair = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                    $q_saldo_akhir_repair = $row->n_saldo_repair;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_masuk_repair,
                    $row->n_keluar_bagus,
                    $row->n_keluar_repair,
                    $row->n_git,
                    $row->n_saldo_bagus,
                    $row->n_saldo_repair,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 8, ''), $q_saldo_akhir, $q_saldo_akhir_repair];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[8] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Finishing_Kode_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _finishing_material_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_material - $product->e_material_name";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK FINISHING MATERIAL KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "GIT",
            "Saldo\nBagus",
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

        $q_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_git,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 6, ''), $q_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Finishing_Material_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _grey_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_material - $product->e_material_name";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK GREY KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Masuk\nBagus Roll",
            "Keluar\nBagus",
            "Keluar\nBagus Roll",
            "GIT",
            "Saldo\nBagus",
            "Saldo\nBagus Roll",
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

        $q_saldo_akhir = 0;
        $q_saldo_akhir_roll = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                    $q_saldo_akhir_roll = $row->n_saldo_bagus_roll;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_masuk_bagus_roll,
                    $row->n_keluar_bagus,
                    $row->n_keluar_bagus_roll,
                    $row->n_git_internal,
                    $row->n_saldo_bagus,
                    $row->n_saldo_bagus_roll,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 8, ''), $q_saldo_akhir, $q_saldo_akhir_roll];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Grey_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _warping_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_material - $product->e_material_name";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK WARPING KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "GIT",
            "Saldo\nBagus",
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

        $q_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_git_internal,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 6, ''), $q_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Warping_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _knitting_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_material - $product->e_material_name";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK KNITTING KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "GIT",
            "Saldo\nBagus",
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

        $q_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_git_internal,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 6, ''), $q_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Knitting_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function export_laporan_knitting()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $i_bagian = $this->input->post('i_bagian');
        $laporan = $this->input->post('laporan');
        $i_status = decrypt_url($this->input->post('check'));
        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);
        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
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

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $lima = 5;

        $header = [
            'No',
            'Perusahaan',
            'IN/OUT',
            'Bagian',
            'No. Dokumen',
            'Tgl. Dokumen',
            'No. Referensi',
            'No. SJ Supplier',
            'Tgl SJ Supplier',
            'Pengirim / Penerima',
            'Jenis Barang',
            'Kode Material',
            'Nama Material',
            'keterangan (Item)',
            'Quantity',
            'Satuan'
        ];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN TRANSAKSI MATERIAL (BENANG)")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('benang');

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

        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $isi = [
                    $no,
                    $row->company,
                    $row->jenis_transaksi,
                    $row->e_bagian_name,
                    $row->i_document,
                    $row->d_document,
                    $row->i_referensi,
                    $row->i_sj_supplier,
                    $row->i_sj_supplier,
                    $row->bagian_tujuan,
                    $row->e_jenis_name,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_remark_item,
                    $row->n_quantity,
                    $row->e_satuan_name
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        /** sheet material kain */
        $spreadsheet->createSheet(1);
        $spreadsheet->setActiveSheetIndex(1);
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN TRANSAKSI MATERIAL (KAIN)")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");
        $spreadsheet->getActiveSheet()->setTitle('kain');

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $lima = 5;

        $header = [
            'No',
            'Perusahaan',
            'IN/OUT',
            'Bagian',
            'No. Dokumen',
            'Tgl. Dokumen',
            'No. Referensi',
            'No. SJ Supplier',
            'Tgl SJ Supplier',
            'Pengirim / Penerima',
            'Jenis Barang',
            'Kode Material',
            'Nama Material',
            'keterangan (Item)',
            'Quantity',
            'Satuan'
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
        $j = 6;
        $x = 6;
        $no = 0;

        $_GET['report_type'] = 'grey';
        $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $isi = [
                    $no,
                    $row->company,
                    $row->jenis_transaksi,
                    $row->e_bagian_name,
                    $row->i_document,
                    $row->d_document,
                    $row->i_referensi,
                    $row->i_sj_supplier,
                    $row->i_sj_supplier,
                    $row->bagian_tujuan,
                    $row->e_jenis_name,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_remark_item,
                    $row->n_quantity,
                    $row->e_satuan_name
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $nama_file = "Transaksi_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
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

    public function _pengesetan_external_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_panel - $product->bagian";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK PENGESETAN EXTERNAL KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "GIT",
            "Saldo\nBagus",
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

        $q_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_git,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 6, ''), $q_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Pengesetan_External_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _finishing_external_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $report_type, $f_pusat, $i_bagian, $laporan, $check)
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
        $product_name = "$product->i_material - $product->e_material_name";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK FINISHING EXTERNAL KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "GIT",
            "Saldo\nBagus",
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

        $q_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;

                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_git,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 6, ''), $q_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Finishing_External_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }
}
/* End of file Cform.php */
