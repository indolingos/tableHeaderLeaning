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
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '21205';

    public $GUDANG_BAHAN_BAKU = '01';
    public $GUDANG_ACC_JAHIT = '02';
    public $GUDANG_ACC_PACKING = '03';
    public $GUDANG_JADI = '04';
    public $GUDANG_SPAREPART = '19';
    public $GUDANG_PERLENGKAPAN = '35';
    public $GUDANG_BENANG = '27';

    public $GROUP_MATERIAL = 'GRB0001';
    public $GROUP_BARANG_JADI = 'GRB0003';
    public $GROUP_ACC_PACKING = 'GRB0004';
    public $GROUP_ACC_JAHIT = 'GRB0005';
    public $GROUP_SPAREPART = 'GRB0006';
    public $GROUP_PERLENGKAPAN_PRODUKSI = 'GRB0007';
    public $GROUP_TEKSTIL = 'GRB0008';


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
        $all_bagian = [];
        $query = $this->mmaster->get_bagian();
        foreach ($query->result() as $row) {
            $all_bagian[] = [
                'i_bagian' => $row->i_bagian,
                'e_bagian_name' => $row->e_bagian_name
            ];
        }

        $all_bagian[] = [
            'i_bagian' => 'GDJD00',
            'e_bagian_name' => 'GUDANG JADI (ALL)'
        ];

        usort($all_bagian, function ($a, $b) {
            return strcmp($a['i_bagian'], $b['i_bagian']);
        });

        // echo '<pre>'; var_dump($all_bagian); echo '</pre>'; die();

        $list_supplier_group = $this->mmaster->get_list_supplier_group();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Export All " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $all_bagian,
            'all_role'      => $this->mmaster->get_all_role(),
            'list_supplier_group' => $list_supplier_group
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
        $i_bagian = $this->input->post('i_bagian');
        $i_supplier = $this->input->post('i_supplier');
        $i_type = $this->input->post('i_type');
        $laporan = $this->input->post('laporan');
        $i_status = decrypt_url($this->input->post('check'));
        $i_supplier_group = $this->input->post('i_supplier_group');
        $awal = DateTime::createFromFormat('Y-m-d', $date_from);
        $akhir = DateTime::createFromFormat('Y-m-d', $date_to);
        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        /** reformat parameter gudang */
        if ($laporan == 'exp_gudang_jadi_material_benang') {
            $laporan = $this->reformat_parameter_gudang($laporan, $i_bagian, $return_name = 'laporan');
            $title = $this->reformat_parameter_gudang($laporan, $i_bagian, $return_name = 'title');
        }

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
        $nama_file = "";
        $ada_data = true;

        // default response
        $response = [
            'status' => 'error',
            'data' => []
        ];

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

        $abjad = [];
        foreach (excelColumnRange('A', 'ZZ') as $row) {
            $abjad[] = $row;
        }
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $empat = 4;
        $lima = 5;
        if ($laporan == 'exp_gudang_jadi') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI GUDANG JADI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Gudang Jadi');

            $query = $this->db->query("SELECT f_pusat FROM tr_bagian WHERE i_bagian = '$i_bagian' AND i_type = '04' AND id_company = '$this->id_company'", FALSE);
            $f_pusat = ($query->num_rows() > 0) ? $query->row()->f_pusat : '';

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
            $h = 5;

            if ($f_pusat == 't') {
                $label_in = ['Retur (Bagus)'];
                $label_out = ['SJP (Bagus)'];
                $label_git = ['GIT Internal'];
            } elseif ($f_pusat == 'f') {
                $label_in = ['SJP (Bagus)'];
                $label_out = ['Retur (Bagus)'];
                $label_git = ['GIT Internal'];
            } else {
                $label_in = ['Retur (Bagus)', 'SJP (Bagus)'];
                $label_out = ['SJP (Bagus)', 'Retur (Bagus)'];
                $label_git = ['GIT Internal Pusat', 'GIT Internal Cabang'];
            }

            $header = [
                'No',
                'Kode',
                'Nama Barang',
                'Warna',
                'Size',
                'Kategori Penjualan',
                'Bagian',
                'Sawal Bagus',
                'Sawal Grade B',
                'Masuk dari Supplier',
                'Masuk dari Packing (Bagus)',
                'Masuk dari Packing (Hasil Perbaikan)',
                'Masuk dari Finishing (Grade B)',
                'Masuk dari Pelanggan (Retur)',
                ...$label_in,
                'Masuk dari Konversi Stock',
                'Keluar ke Pelanggan (Bagus)',
                'Keluar ke Pelanggan (Grade B)',
                'Keluar ke Packing (Retur Bagus)',
                'Keluar ke Endorse',
                ...$label_out,
                'Keluar ke Konversi Stock',
                'GIT Penjualan',
                ...$label_git,
                'Adjustment',
                'Sakhir (Bagus)',
                'Sakhir (Grade B)',
                'SO (Bagus)',
                'SO (Grade B)',
                'Selisih (Bagus)',
                'Selisih (Grade B)'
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

                    if ($f_pusat == 't') {
                        $sjp_bagus = [$row->n_masuk_retur_pusat];
                        $retur_bagus = [$row->n_keluar_sjp_pusat];
                        $git_internal = [$row->n_git_internal_pusat];
                    } else if ($f_pusat == 'f') {
                        $sjp_bagus = [$row->n_masuk_sjp_cabang];
                        $retur_bagus = [$row->n_keluar_retur_cabang];
                        $git_internal = [$row->n_git_internal_cabang];
                    } else {
                        $sjp_bagus = [$row->n_masuk_retur_pusat, $row->n_masuk_sjp_cabang];
                        $retur_bagus = [$row->n_keluar_sjp_pusat, $row->n_keluar_retur_cabang];
                        $git_internal = [$row->n_git_internal_pusat, $row->n_git_internal_cabang];
                    }

                    $isi = [
                        $no,
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->e_color_name,
                        $row->e_size_remark,
                        $row->e_class_name,
                        $row->e_bagian_name,
                        $row->n_saldo_awal,
                        $row->n_saldo_awal_gradeb,
                        $row->n_masuk_supplier,
                        $row->n_masuk_bagus,
                        $row->n_masuk_repair,
                        $row->n_masuk_gradeb,
                        $row->n_masuk_retur,
                        ...$sjp_bagus,
                        $row->n_masuk_konversi,
                        $row->n_keluar_bagus,
                        $row->n_keluar_gradeb,
                        $row->n_keluar_retur_bagus,
                        $row->n_keluar_endorse,
                        ...$retur_bagus,
                        $row->n_keluar_konversi,
                        $row->n_git_penjualan,
                        ...$git_internal,
                        $row->n_adjustment,
                        $row->n_saldo_akhir,
                        $row->n_saldo_akhir_gradeb,
                        $row->n_so,
                        $row->n_so_gradeb,
                        $row->n_selisih,
                        $row->n_selisih_gradeb,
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
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[5] . $j);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "Saldo Akhir");
            for ($t = 7; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $j, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y) . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Mutasi-Gudang-Jadi" . '_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_mutasi_makloon') {
            $e_type_name = $this->mmaster->get_type_name($i_type);
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI MAKLOON GUDANG MATERIAL $e_type_name")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, null, $i_supplier, $i_type);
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
            $nama_file = "Mutasi-Makloon-Gudang-Material- " . $e_type_name . '_' . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_service_level') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN SERVICE LEVEL GUDANG JADI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Gudang Jadi');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
            $h = 5;
            $header = [
                'No',
                'QTY SPB',
                'WAKTU PEMENUHAN',
                'QTY PENDING',
                'QTY SJ',
                '% PEMENUHAN'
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
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->qty_spb,
                        $row->hari,
                        $row->qty_pending,
                        $row->qty_sj,
                        trim(str_replace("%", "", $row->persen)) / 100
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $qty_spb = $row->qty_spb;
                    $qty_pending = $row->qty_pending;
                    $qty_sj += $row->qty_sj;
                }
            } else {
                $ada_data = false;
            }

            $qty_sj_per_spb = 0;
            if ((int) $qty_spb > 0) {
                $qty_sj_per_spb = $qty_sj / $qty_spb;
            }

            $y = $j - 1;
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "TOTAL");
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[1] . $j, $qty_spb);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[3] . $j, $qty_pending);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[4] . $j, $qty_sj);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $qty_sj_per_spb);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "Service-Level-Gudang-Jadi" . '_' . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_service_level_all') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN SERVICE LEVEL GUDANG JADI PERPELANGGAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Mutasi Gudang Jadi');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'No',
                'PELANGGAN',
                'QTY SPB',
                'WAKTU PEMENUHAN',
                'QTY PENDING',
                'QTY SJ',
                '% PEMENUHAN'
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
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->customer,
                        $row->qty_spb,
                        $row->hari,
                        $row->qty_pending,
                        $row->qty_sj,
                        trim(str_replace("%", "", $row->persen)) / 100
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $qty_spb = $row->qty_spb;
                    $qty_pending = $row->qty_pending;
                    $qty_sj += $row->qty_sj;
                }
            } else {
                $ada_data = false;
            }


            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "Service-Level-Gudang-Jadi-Perpelanggan" . '_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_transaction') {
            /** kondisi Gudang CIA */
            if ($i_bagian == 'GDJD00') {
                $i_type = $this->GUDANG_JADI;
            } else {
                $i_type = $this->mmaster->get_row_bagian($this->id_company, $i_bagian, 'i_type');
            }

            if ($i_type == null) return;

            if ($i_type == $this->GUDANG_JADI) {
                /**================== excel laporan transaksi gudang jadi =======================================*/
                $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                    ->setCellValue("A2", "LAPORAN TRANSAKSI ")
                    ->setCellValue("A3", "Periode : $date_from s/d $date_to");
                $spreadsheet->getActiveSheet()->setTitle($i_bagian);

                $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
                $h = 5;
                $header = [
                    'No',
                    'IN/OUT',
                    'Bagian',
                    'No. Dokumen',
                    'No. Dokumen OM',
                    'Tgl. Dokumen',
                    'No. Referensi',
                    'Keterangan',
                    'Pengirim / Penerima',
                    'Jenis Barang',
                    'Kode Barang',
                    'Nama Barang',
                    'Warna',
                    'Size',
                    'keterangan (Item)',
                    'Quantity',
                    'Satuan'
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
                            $row->jenis_transaksi,
                            $row->e_bagian_name,
                            $row->i_document,
                            $row->i_document_om,
                            $row->d_document,
                            $row->i_referensi,
                            $row->e_remark,
                            $row->bagian_tujuan,
                            $row->e_jenis_name,
                            $row->i_product_base,
                            $row->e_product_basename,
                            $row->e_color_name,
                            $row->e_size_name,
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

                $nama_file = "Transaksi_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
            } else if ($i_type == $this->GUDANG_BAHAN_BAKU || $i_type == $this->GUDANG_ACC_JAHIT || $i_type == $this->GUDANG_ACC_PACKING || $i_type == $this->GUDANG_SPAREPART || $i_type == $this->GUDANG_PERLENGKAPAN || $i_type == $this->GUDANG_BENANG) {
                /**================== excel laporan transaksi gudang material =======================================*/
                $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                    ->setCellValue("A2", "LAPORAN TRANSAKSI MATERIAL")
                    ->setCellValue("A3", "Periode : $date_from s/d $date_to");
                $spreadsheet->getActiveSheet()->setTitle($i_bagian);

                $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
                $h = 5;
                $header = [
                    'No',
                    'IN/OUT',
                    'Bagian',
                    'No. Dokumen',
                    'No. Dokumen OM',
                    'Tgl. Dokumen',
                    'No. Referensi',
                    'No. SJ Supplier',
                    'Tgl. SJ Supplier',
                    'Pengirim / Penerima',
                    'Jenis Barang',
                    'Kode Material',
                    'Nama Material',
                    'keterangan (Item)',
                    'Quantity',
                    'Satuan'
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
                        for ($i = 0; $i < count($isi); $i++) {
                            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        }
                        $j++;
                    }
                }

                if ($i_type != $this->GUDANG_BENANG) {
                    /** sheet transaksi material as product */
                    $spreadsheet->createSheet(1);
                    $spreadsheet->setActiveSheetIndex(1);
                    $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                        ->setCellValue("A2", "LAPORAN TRANSAKSI PRODUK")
                        ->setCellValue("A3", "Periode : $date_from s/d $date_to");
                    $spreadsheet->getActiveSheet()->setTitle('produk');

                    $_GET['report_type'] = 'product';
                    $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
                    $h = 5;
                    $header = [
                        'No',
                        'IN/OUT',
                        'Bagian',
                        'No. Dokumen',
                        'Tgl. Dokumen',
                        'No. Referensi',
                        'No. SJ Supplier',
                        'Tgl. SJ Supplier',
                        'Pengirim / Penerima',
                        'Jenis Barang',
                        'Kode',
                        'Nama',
                        'Warna',
                        'Size',
                        'keterangan (Item)',
                        'Quantity',
                        'Satuan'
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
                                $row->jenis_transaksi,
                                $row->e_bagian_name,
                                $row->i_document,
                                $row->d_document,
                                $row->i_referensi,
                                $row->i_sj_supplier,
                                $row->d_sj_supplier,
                                $row->bagian_tujuan,
                                $row->e_jenis_name,
                                $row->i_product_base,
                                $row->e_product_basename,
                                $row->e_color_name,
                                $row->e_size_name,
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
                } // end sheet kondisi bukan gudang benang

                $nama_file = "Transaksi_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
            }
        } else if ($laporan == 'exp_gudang_material') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI MATERIAL")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Mutasi');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
            $h = 5;
            $header = [
                'No',
                'Kode',
                'Nama Barang',
                'Satuan Pemakaian',
                'Brand',
                'Saldo Awal',
                'Masuk dari Grey',
                'Masuk dari Supplier',
                'Masuk dari Makloon',
                'Masuk dari Proses',
                'Masuk dari Gudang Lain',
                'Masuk dari Retur Penjualan',
                'Masuk dari Pengadaan/Finishing',
                'Masuk dari Retur Cutting',
                'Keluar ke Supplier',
                'Keluar ke Makloon',
                'Keluar ke Proses Internal',
                'Keluar ke Proses STB Material',
                'Ke Cutting',
                'Ke Gudang Jadi',
                'Ke Pelanggan',
                'Ke Penggunaan',
                'GIT Penjualan',
                'GIT Internal',
                'Adjustment (Bagus)',
                'Saldo Akhir (Bagus)',
                'SO (Bagus)',
                'Selisih (Bagus)'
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
                        $row->e_brand_name,
                        $row->n_saldo_awal,
                        $row->n_masuk_6,
                        $row->n_masuk_1,
                        $row->n_masuk_2,
                        $row->n_masuk_3,
                        $row->n_masuk_4,
                        $row->n_masuk_5,
                        $row->n_masuk_7,
                        $row->n_masuk_8,
                        $row->n_keluar_1,
                        $row->n_keluar_2,
                        $row->n_keluar_3,
                        $row->n_keluar_4,
                        $row->n_keluar_5,
                        $row->n_keluar_6,
                        $row->n_keluar_7,
                        $row->n_keluar_8,
                        $row->n_git_penjualan,
                        $row->n_git_internal,
                        $row->n_adjustment,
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
                $spreadsheet->getActiveSheet()->getStyle($abjad[5] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            } else {
                $ada_data = false;
            }

            $y = $j - 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "Saldo Akhir");
            for ($t = 5; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $j, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y) . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Mutasi-Material" . '_' . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_spb_vs_sj') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN SPB VS SJ")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SPB vs SJ');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'KDLANG',
                'NAMA PELANGGAN',
                'GROUP',
                'NO. REFERENSI',
                'NO. SPB',
                'TGL. SPB',
                'KETERANGAN SPB',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA',
                'KATEGORI',
                'SUB KATEGORI',
                'QTY SPB',
                'KETERANGAN SPB ITEM',
                'NO. SJ',
                'TGL. SJ',
                'KETERANGAN SJ',
                'QTY SJ',
                'UMUR SPB',
                'PENDINGAN',
                'NO. NOTA',
                'TGL. NOTA',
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
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_customer),
                        trim($row->e_customer_name),
                        trim($row->e_jenis),
                        trim($row->i_referensi),
                        trim($row->i_document),
                        trim($row->d_document),
                        trim($row->e_remark),
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        trim($row->e_color_name),
                        trim($row->e_nama_kelompok),
                        trim($row->e_type_name),
                        $row->qty_spb,
                        trim($row->e_remark_item),
                        $row->i_document_sj,
                        $row->d_document_sj,
                        $row->e_remark_sj,
                        $row->qty_sj,
                        $row->umur_spb,
                        $row->qty_pending,
                        $row->i_document_nota,
                        $row->d_document_nota,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $qty_spb += $row->qty_spb;
                    $qty_pending += $row->qty_pending;
                    $qty_sj += $row->qty_sj;
                }
            } else {
                $ada_data = false;
            }


            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[12] . $j, "TOTAL")
                ->setCellValue($abjad[13] . $j, $qty_spb)
                ->setCellValue($abjad[18] . $j, $qty_sj)
                ->setCellValue($abjad[20] . $j, $qty_pending);
            // $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "SPB_vs_SJ_Perwarna" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_spb_vs_sj_group') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN SPB VS SJ")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SPB vs SJ');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'KDLANG',
                'NAMA PELANGGAN',
                'GROUP',
                'NO. REFERENSI',
                'NO. SPB',
                'TGL. SPB',
                'KETERANGAN SPB',
                'KODE BARANG',
                'NAMA BARANG',
                'KATEGORI',
                'SUB KATEGORI',
                'QTY SPB',
                'NO. SJ',
                'TGL. SJ',
                'KETERANGAN SJ',
                'QTY SJ',
                'UMUR SPB',
                'PENDINGAN',
                'NO. NOTA',
                'TGL. NOTA',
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
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_customer),
                        trim($row->e_customer_name),
                        trim($row->e_jenis),
                        trim($row->i_referensi),
                        trim($row->i_document),
                        trim($row->d_document),
                        trim($row->e_remark),
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        trim($row->e_nama_kelompok),
                        trim($row->e_type_name),
                        $row->qty_spb,
                        $row->i_document_sj,
                        $row->d_document_sj,
                        $row->e_remark_sj,
                        $row->qty_sj,
                        $row->umur_spb,
                        $row->qty_pending,
                        $row->i_document_nota,
                        $row->d_document_nota,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $qty_spb += $row->qty_spb;
                    $qty_pending += $row->qty_pending;
                    $qty_sj += $row->qty_sj;
                }
            } else {
                $ada_data = false;
            }


            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[11] . $j, "TOTAL")
                ->setCellValue($abjad[12] . $j, $qty_spb)
                ->setCellValue($abjad[16] . $j, $qty_sj)
                ->setCellValue($abjad[18] . $j, $qty_pending);
            // $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "SPB_vs_SJ_Tanpa_Warna" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_spb_vs_sj_global') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN SPB VS SJ GLOBAL")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SPB vs SJ Global');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA',
                'QTY SPB',
                'QTY SJ',
                'PENDINGAN'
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
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        trim($row->e_color_name),
                        $row->qty_spb,
                        $row->qty_sj,
                        $row->qty_pending
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $qty_spb += $row->qty_spb;
                    $qty_pending += $row->qty_pending;
                    $qty_sj += $row->qty_sj;
                }
            } else {
                $ada_data = false;
            }


            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 3] . $j, $qty_spb)
                ->setCellValue($abjad[count($header) - 2] . $j, $qty_sj)
                ->setCellValue($abjad[count($header) - 1] . $j, $qty_pending);
            // $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "SPB_vs_SJ_Global" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_barcode_btb') {

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN STOCK BARCODE BTB");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Stock Barcode BTB');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 4;
            $header = [
                'NO',
                'KODE BTB',
                'TANGGAL BTB',
                'SUPPLIER',
                'KODE BARCODE',
                'KODE MATERIAL',
                'NAMA MATERIAL',
                'SATUAN PER BARCODE',
                'QTY BTB',
                'STB MATERIAL KE CUTTING',
                'SJ MATERIAL',
                'MAKLOON KELUAR',
                'SISA',
                'SATUAN PRODUKSI'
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
            $j = 5;
            $x = 5;
            $no = 0;

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->i_btb,
                        $row->d_btb,
                        $row->e_supplier_name,
                        $row->barcode,
                        trim($row->i_material),
                        trim($row->e_material_name),
                        $row->satuan_per_barcode,
                        $row->qty_awal,
                        $row->qty_stb,
                        $row->qty_sj,
                        $row->qty_makloon,
                        $row->qty_sisa,
                        $row->satuan_produksi
                    ];
                    // for ($i = 0; $i < count($isi); $i++) {
                    //     $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    //     $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    // }
                    for ($i = 0; $i < count($isi); $i++) {
                        $col = $abjad[$i] . $j;
                        if ($i == 4) { // index ke-4 = kolom "KODE BARCODE" FORMAT TEXT
                            $spreadsheet->getActiveSheet()
                                ->setCellValueExplicit($col, $isi[$i], DataType::TYPE_STRING);
                        } else {
                            $spreadsheet->getActiveSheet()->setCellValue($col, $isi[$i]);
                        }
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j - 1;

            // $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "Stok_Barcode_BTB.xlsx";
        } elseif ($laporan == 'exp_barcode_btb_detail') {

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN DETAIL BARCODE BTB")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Detail Barcode BTB');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'JENIS DOKUMEN',
                'KODE DOKUMEN',
                'TANGGAL DOKUMEN',
                'BAGIAN',
                'KODE BARCODE',
                'KODE MATERIAL',
                'MATERIAL',
                'QTY DIGUNAKAN',
                'SATUAN'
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
                        $row->jenis_dokumen,
                        $row->no_dokumen,
                        $row->tanggal_dokumen,
                        $row->e_bagian_name,
                        $row->barcode,
                        $row->i_material,
                        $row->e_material_name,
                        $row->qty_digunakan,
                        $row->e_satuan_name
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

            // $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "Detail BTB Barcode.xlsx";
        } elseif ($laporan == 'exp_sjp') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN SJP")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SJP');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'KODE AREA',
                'NAMA AREA',
                'NO. SPMB',
                'TGL. SPMB',
                'NO. SJP',
                'TGL. SJP',
                'TGL. APPROVE',
                'TGL. TERIMA',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA',
                'KETERANGAN',
                'QTY SPMB',
                'QTY SJP',
                'QTY TERIMA'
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
            $qty_spmb = 0;
            $qty_sjp = 0;
            $qty_receive = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_area),
                        trim($row->e_area),
                        trim($row->no_spmb),
                        trim($row->tgl_spmb),
                        trim($row->no_sjp),
                        trim($row->tgl_sjp),
                        trim($row->d_approve),
                        trim($row->tgl_terima),
                        trim($row->kode),
                        trim($row->nama),
                        trim($row->warna),
                        trim($row->e_remark),
                        $row->qty_spmb,
                        $row->qty_kirim,
                        $row->qty_terima
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $qty_spmb += $row->qty_spmb;
                    $qty_sjp += $row->qty_kirim;
                    $qty_receive += $row->qty_terima;
                }
            } else {
                $ada_data = false;
            }


            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 3] . $j, $qty_spmb)
                ->setCellValue($abjad[count($header) - 2] . $j, $qty_sjp)
                ->setCellValue($abjad[count($header) - 1] . $j, $qty_receive);
            // $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "Laporan_SJP" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_spmb') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN SPMB")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SPMB');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'KODE AREA',
                'NAMA AREA',
                'NO. SPMB',
                'TGL. SPMB',
                'TGL. APPROVE',
                'KETERANGAN',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA',
                'QTY',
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
            $qty = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_area),
                        trim($row->e_area),
                        trim($row->i_document),
                        trim($row->d_document),
                        trim($row->d_approve),
                        trim($row->e_remark),
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        trim($row->e_color_name),
                        $row->n_quantity,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $qty += $row->n_quantity;
                }
            } else {
                $ada_data = false;
            }


            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[count($header) - 2] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 1] . $j, $qty);
            // $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "Laporan_SPMB" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_memo_vs_gudang') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MEMO PERMINTAAN vs PEMENUHAN GUDANG")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Memo vs Gudang');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'NO. DOKUMEN MEMO',
                'BAGIAN PEMBUAT MEMO',
                'TGL MEMO',
                'TJUJAN MEMO',
                'NO. DOK STB GUDANG',
                'TGL STB',
                'KODE BARANG',
                'NAMA BARANG',
                'KODE AKSESORIS',
                'NAMA AKSESORIS',
                'SATUAN',
                'QTY MEMO',
                'QTY STB',
                'KEKURANGAN',
                'KETERANGAN'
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
            $qty = 0;
            $qty_stb = 0;
            $n_kekurangan = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_document),
                        trim($row->e_bagian_name),
                        trim($row->d_document),
                        trim($row->e_type_name),
                        trim($row->i_document_stb),
                        trim($row->d_document_stb),
                        trim($row->i_product_wip),
                        trim($row->e_product_wipname),
                        trim($row->i_material),
                        trim($row->e_material_name),
                        trim($row->e_satuan_name),
                        $row->n_quantity,
                        $row->n_quantity_stb,
                        $row->n_kekurangan,
                        trim($row->e_remark),
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $qty += $row->n_quantity;
                    $qty_stb += $row->n_quantity_stb;
                    $n_kekurangan += $row->n_kekurangan;
                }
            } else {
                $ada_data = false;
            }


            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[count($header) - 5] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 4] . $j, $qty)
                ->setCellValue($abjad[count($header) - 3] . $j, $qty_stb)
                ->setCellValue($abjad[count($header) - 2] . $j, $n_kekurangan);
            // $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "Laporan_Memo" . '_vs_Pemenuhan_Gudang_' . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_bapb_sjp') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN BAPB SJP")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan BAPB SJP');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'BAGIAN PEMBUAT',
                'AREA',
                'NO. BAPB SJP',
                'TGL BAPB SJP',
                'NILAI'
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
                        trim($row->e_bagian_name),
                        trim($row->e_area),
                        trim($row->i_document),
                        trim($row->d_document),
                        trim($row->v_total),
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
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

            foreach (range('A', 'F') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $nama_file = "Laporan_BAPB_SJP" . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_spmb_not_realisasi') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN SPMB TIDAK REALISASI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SPMB');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'KODE AREA - PROVINSI',
                'NO. SPMB',
                'TGL. SPMB',
                'KODE BARANG',
                'NAMA BARANG',
                'WANRA BARANG',
                'STATUS BARANG',
                'KATEGORI BARANG',
                'SUB KATEGORI BARANG',
                'JML PESAN',
                'JML ACC',
                'JMK KIRIM',
                'JML STOCK',
                'KETERANGAN'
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
            $qty = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->e_area_name),
                        trim($row->i_document),
                        trim($row->d_document),
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        trim($row->e_color_name),
                        trim($row->e_status_produksi),
                        trim($row->e_nama_kelompok),
                        trim($row->e_type_name),
                        $row->n_order,
                        $row->n_acc,
                        $row->n_deliver,
                        $row->n_stock,
                        trim($row->e_remark),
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

            /** End Sheet */
            $nama_file = "Laporan_SPMB_Tidak_Realisasi" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_so') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN STOCK OPNAME")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SO');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'NO DOKUMEN',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA BARANG',
                'SIZE',
                'JUMLAH BAGUS',
                'JUMLAH GRADE B'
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
            $total = 0;
            $total_gradeb = 0;

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_document),
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        trim($row->e_color_name),
                        trim($row->e_size_name),
                        $row->n_quantity,
                        $row->n_quantity_gradeb,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $total += $row->n_quantity;
                    $total_gradeb += $row->n_quantity_gradeb;
                }
            } else {
                $ada_data = false;
            }

            $y = $j - 1;

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[count($header) - 3] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 2] . $j, $total)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_gradeb);

            /** End Sheet */
            $nama_file = "Laporan_Stock_Opname" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_realisasiitem') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN REALISASI ITEM SPB")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SO');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'NO DOKUMEN',
                'NO DOKUMEN SJ',
                'NAMA PELANGGAN',
                'AREA',
                'SALES',
                'PEMENUHAN',
                'KODE BARANG',
                'NAMA BARANG',
                'QTY'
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
            $total = 0;

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_document),
                        trim($row->i_document_sj),
                        trim($row->e_customer_name),
                        trim($row->e_area),
                        trim($row->e_sales),
                        trim($row->e_pemenuhan),
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        $row->n_quantity,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $total += $row->n_quantity;
                }
            } else {
                $ada_data = false;
            }

            $y = $j - 1;

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[count($header) - 2] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 1] . $j, $total);

            /** End Sheet */
            $nama_file = "Laporan_Realisasi_Item_SPB" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_stock_oh_nasional') {

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN STOCK ON HAND NASIONAL")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Stock On Hand Nasional');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'KATEGORI PENJUALAN',
                'GUDANG BAGIAN',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA',
                'GRADE',
                'JUMLAH'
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
                        trim($row->kategori_penjualan),
                        trim($row->e_bagian_name),
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        trim($row->e_color_name),
                        trim($row->grade),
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

            /** End Sheet */
            $nama_file = "Laporan_Stock_OnHand_Nasional" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_stock_nasional') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI STOCK NASIONAL (SEMUA BAGIAN)")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Stock On Hand Nasional');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'KATEGORI PENJUALAN',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA',
                'KATEGORI BARANG',
                'SUBKATEGORI BARANG',
                'SERIES',
                'STOCK'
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
                        trim($row->kategori_penjualan),
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        trim($row->e_color_name),
                        trim($row->e_nama_kelompok),
                        trim($row->e_type_name),
                        trim($row->e_style_name),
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

            /** End Sheet */
            $nama_file = "Laporan_Stock_Nasional" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_bbm') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN BUKTI BARANG MASUK (RETUR PENJUALAN)")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan BBM');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'BAGIAN',
                'NO BBM',
                'TGL BBM',
                'AREA',
                'KODELANG',
                'CUSTOMER',
                'NO TTB',
                'TGL TTB',
                'SALESMAN',
                'KODE BARANG',
                'NAMA BARANG',
                'QTY',
                'KETERANGAN'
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
                        trim($row->e_bagian),
                        trim($row->i_document),
                        trim($row->d_document),
                        trim($row->e_area),
                        trim($row->i_customer),
                        trim($row->e_customer_name),
                        trim($row->i_document_ref),
                        trim($row->d_document_ref),
                        trim($row->e_sales),
                        trim($row->i_product_base),
                        trim($row->e_product),
                        trim($row->n_quantity),
                        trim($row->e_remark),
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

            /** End Sheet */
            $nama_file = "Laporan_BBM_Retur" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_spmb_acc') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN SPMB Acc")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SPMB Acc');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'KODE AREA',
                'NAMA AREA',
                'NO. SPMB',
                'TGL. SPMB',
                'KETERANGAN',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA BARANG',
                'UKURAN BARANG',
                'QTY PESAN',
                'QTY ACC',
                'QTY REALISASI',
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
            $n_order = 0;
            $n_acc = 0;
            $n_deliver = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_area),
                        trim($row->e_area),
                        trim($row->i_document),
                        trim($row->d_document),
                        trim($row->e_remark),
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        trim($row->e_color_name),
                        trim($row->e_size_name),
                        $row->n_order,
                        $row->n_acc,
                        $row->n_deliver,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                    $n_order += $row->n_order;
                    $n_acc += $row->n_acc;
                    $n_deliver += $row->n_deliver;
                }
            } else {
                $ada_data = false;
            }


            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[count($header) - 2] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 3] . $j, $n_order)
                ->setCellValue($abjad[count($header) - 2] . $j, $n_acc)
                ->setCellValue($abjad[count($header) - 1] . $j, $n_deliver);
            // $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            /** End Sheet */
            $nama_file = "Laporan_SPMB_Acc" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } elseif ($laporan == 'exp_surat_jalan') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "INFORMASI SURAT JALAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Surat Jalan');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);
            $h = 5;
            $header = [
                'NO',
                'BAGIAN',
                'NO. DOK',
                'TGL. DOK',
                'KODE LANG',
                'NAMA LANG',
                'AREA',
                'KOTA',
                'PEMENUHAN',
                'GUDANG',
                'NO. PESANAN',
                'TGL. PESANAN',
                'TGL. TERIMA',
                'TGL. TERIMA > TGL. DOK',
                'NO. DKB',
                'TGL. DKB',
                'EKSPEDISI',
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
            $n_order = 0;
            $n_acc = 0;
            $n_deliver = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $row->d_document = ($row->d_document != '') ? Date::PHPToExcel($row->d_document) : '';
                    $row->d_document_spb = ($row->d_document_spb != '') ? Date::PHPToExcel($row->d_document_spb) : '';
                    $row->d_receive = ($row->d_receive != '') ? Date::PHPToExcel($row->d_receive) : '';
                    $row->d_document_dkb = ($row->d_document_dkb != '') ? Date::PHPToExcel($row->d_document_dkb) : '';
                    $no++;
                    $isi = [
                        $no,
                        trim($row->e_bagian),
                        trim($row->i_document),
                        trim($row->d_document),
                        trim($row->i_customer),
                        trim($row->e_customer_name),
                        trim($row->e_area),
                        trim($row->e_city_name),
                        trim($row->e_pemenuhan),
                        trim($row->e_lokasi_name),
                        trim($row->i_document_spb),
                        trim($row->d_document_spb),
                        trim($row->d_receive),
                        trim($row->d_receive_to_sj),
                        trim($row->i_document_dkb),
                        trim($row->d_document_dkb),
                        trim($row->ekspedisi)
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $j = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $x . ":" . $abjad[3] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[11] . $x . ":" . $abjad[12] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[15] . $x . ":" . $abjad[15] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
            /** End Sheet */
            $nama_file = "Informasi_Surat_Jalan" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_konsinyasi') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI KONSINYASI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan SO');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group);

            $h5 = 5;
            $h = 6;

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $h5, 'No')
                ->setCellValue('B' . $h5, 'Kode Barang')
                ->setCellValue('C' . $h5, 'Nama Barang')
                ->setCellValue('D' . $h5, 'Saldo Awal')
                ->setCellValue('E' . $h5, 'Masuk') // MERGE SAMA F
                ->setCellValue('G' . $h5, 'Keluar') // MERGE SAMA H
                ->setCellValue('I' . $h5, 'Saldo Akhir')
                ->setCellValue('J' . $h5, 'Git Masuk')
                ->setCellValue('K' . $h5, 'Git Keluar');

            $spreadsheet->getActiveSheet()->mergeCells("A{$h5}:A{$h}");
            $spreadsheet->getActiveSheet()->mergeCells("B{$h5}:B{$h}");
            $spreadsheet->getActiveSheet()->mergeCells("C{$h5}:C{$h}");
            $spreadsheet->getActiveSheet()->mergeCells("D{$h5}:D{$h}");
            $spreadsheet->getActiveSheet()->mergeCells("E{$h5}:F{$h5}");
            $spreadsheet->getActiveSheet()->mergeCells("G{$h5}:H{$h5}");
            $spreadsheet->getActiveSheet()->mergeCells("I{$h5}:I{$h}");
            $spreadsheet->getActiveSheet()->mergeCells("J{$h5}:J{$h}");
            $spreadsheet->getActiveSheet()->mergeCells("K{$h5}:K{$h}");

            $header = [
                '', // MERGE NO
                '', // MERGE KODE BARANG
                '', // MERGE NAMA BARANG
                '', // MERGE SALDO AWAL
                'SJP Receive',
                'SJRPB Receive',
                'SJPB',
                'SJP Retur',
                '', // MERGE SALDO AKHIR
                '', // MERGE GIT MASUK
                '' // MERGE GIT KELUAR
            ];

            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h5 . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h5 . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h5 . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 7;
            $x = 7;
            $no = 0;

            $total_saldo_awal = 0;
            $total_sjp_receive = 0;
            $total_sjrpb_receive = 0;
            $total_sjpb = 0;
            $total_sjp_retur = 0;
            $total_n_sahir = 0;
            $total_git_in = 0;
            $total_git_out = 0;

            if ($query->num_rows() > 0) {

                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        trim($row->i_product_base),
                        trim($row->e_product_basename),
                        $row->n_saldo_awal,
                        $row->sjp_receive,
                        $row->sjrpb_receive,
                        $row->sjpb,
                        $row->sjp_retur,
                        $row->n_sahir,
                        $row->git_in,
                        $row->git_out,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;

                    $total_saldo_awal += $row->n_saldo_awal;
                    $total_sjp_receive += $row->sjp_receive;
                    $total_sjrpb_receive += $row->sjrpb_receive;
                    $total_sjpb += $row->sjpb;
                    $total_sjp_retur += $row->sjp_retur;
                    $total_n_sahir += $row->n_sahir;
                    $total_git_in += $row->git_in;
                    $total_git_out += $row->git_out;
                }
            } else {
                $ada_data = false;
            }

            $y = $j - 1;

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, "TOTAL")
                ->setCellValue($abjad[3] . $j, $total_saldo_awal)
                ->setCellValue($abjad[4] . $j, $total_sjp_receive)
                ->setCellValue($abjad[5] . $j, $total_sjrpb_receive)
                ->setCellValue($abjad[6] . $j, $total_sjpb)
                ->setCellValue($abjad[7] . $j, $total_sjp_retur)
                ->setCellValue($abjad[8] . $j, $total_n_sahir)
                ->setCellValue($abjad[9] . $j, $total_git_in)
                ->setCellValue($abjad[10] . $j, $total_git_out);

            $spreadsheet->getActiveSheet()->mergeCells("$abjad[0]$j:$abjad[2]$j");

            /** End Sheet */
            $nama_file = "Laporan_Mutasi_Konsinyasi" . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_gudang_benang') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI MATERIAL TEKSTIL")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Mutasi');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
            $h = 5;
            $header = [
                'No',
                'Kode',
                'Nama Barang',
                'Satuan Pemakaian',
                'Saldo Awal',
                'Masuk dari Pembelian',
                'Masuk dari Warping (Retur)',
                'Masuk dari Knitting (Retur)',
                'Masuk dari Makloon',
                'Keluar ke Warping',
                'Keluar ke Knitting',
                'Keluar ke Makloon',
                'Adjustment (Bagus)',
                'Saldo Akhir (Bagus)',
                'SO (Bagus)',
                'Selisih (Bagus)'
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
                        $row->n_saldo_awal,
                        $row->n_masuk_1,
                        $row->n_masuk_2,
                        $row->n_masuk_3,
                        $row->n_masuk_4,
                        $row->n_keluar_1,
                        $row->n_keluar_2,
                        $row->n_keluar_3,
                        @$row->n_adjustment ?? 0,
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
                // $spreadsheet->getActiveSheet()->getStyle($abjad[5] . $x . ':' . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            } else {
                $ada_data = false;
            }

            $y = $j - 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "Saldo Akhir");
            for ($t = 5; $t < count($header); $t++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $j, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y) . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Mutasi-Material-Tekstil" . '_' . $date_from . "_" . $date_to . ".xlsx";
        }

        $writer = new Xlsx($spreadsheet);
        // header('Content-Type: application/vnd.ms-excel');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();
        /*
        $response =  array(
            'file'      => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
            'data'      => $ada_data,
            'status'      => 'success',
        );
        */

        // $data = array(
        //     'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($exceldata),
        //     'nama_file' => $nama_file,
        // );

        // $response['status'] = $ada_data == true ? 'success' : 'error';
        // $response['data'] = $data;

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
        $i_bagian = $this->input->get('i_bagian');
        $i_supplier = $this->input->get('i_supplier');
        $laporan = $this->input->get('laporan');
        $check = $this->input->get('check');
        $title = replace_space($this->input->get('title'));
        $ibagian = $this->db->query("SELECT f_pusat FROM tr_bagian WHERE i_bagian = '$i_bagian' AND i_type = '04' AND id_company = '$this->id_company'", FALSE);
        $i_supplier_group = $this->input->get('i_supplier_group');
        $periode = $this->input->get('periode');
        $i_type = $this->mmaster->get_detail_bagian($i_bagian, 'i_type');

        /** reformat parameter gudang */
        if ($laporan == 'exp_gudang_jadi_material_benang') {
            $laporan = $this->reformat_parameter_gudang($laporan, $i_bagian, $return_name = 'laporan');
            $title = $this->reformat_parameter_gudang($laporan, $i_bagian, $return_name = 'title');
        }

        if ($this->input->get('i_type')) {
            $i_type = $this->input->get('i_type');
            $title = $title . ' ' . $this->mmaster->get_type_name($i_type);
        }

        $response =  array(
            'folder'    => $this->global['folder'],
            'laporan'   => $laporan,
            'title'     => $title,
            'd_from'    => $date_from,
            'd_to'      => $date_to,
            'i_bagian'  => $i_bagian,
            'f_pusat'   => ($ibagian->num_rows() > 0) ? $ibagian->row()->f_pusat : '',
            'check'     => $check,
            'i_supplier_group' => $i_supplier_group,
            'periode' => $periode,
            'i_supplier'  => $i_supplier,
            'i_type' => $i_type
        );

        /** kondisi CIA, tampilkan semua Gudang */
        if (($ibagian->num_rows() > 0 || $i_bagian == 'GDJD00') && $laporan != 'exp_bapb_sjp') {
            $this->load->view($this->global['folder'] . '/vform_laporan_gdjadi', $response);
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
        $i_bagian = $this->input->get('i_bagian');
        $i_supplier = $this->input->get('i_supplier');
        $i_type = $this->input->get('i_type');
        $laporan = $this->input->get('laporan');
        $i_status = decrypt_url($this->input->get('check'));
        $i_supplier_group = $this->input->get('i_supplier_group');
        /** End Parameter */

        /** reformat parameter gudang */
        if ($laporan == 'exp_gudang_jadi_material_benang') {
            die('here');
        }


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
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false, $i_supplier_group, $i_supplier, $i_type);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, true, $i_supplier_group, $i_supplier, $i_type);
        $detail = [];
        if ($laporan == 'exp_gudang_jadi') {
            if ($query->num_rows() > 0) {
                $g_saldo_awal = 0;
                $g_saldo_awal_gradeb = 0;
                $g_masuk_supplier = 0;
                $g_masuk_bagus = 0;
                $g_masuk_repair = 0;
                $g_masuk_gradeb = 0;
                $g_masuk_retur = 0;
                $g_masuk_sjp_cabang = 0;
                $g_masuk_retur_pusat = 0;
                $g_masuk_konversi = 0;
                $g_keluar_bagus = 0;
                $g_keluar_gradeb = 0;
                $g_keluar_retur_bagus = 0;
                $g_keluar_endorse = 0;
                $g_keluar_retur_cabang = 0;
                $g_keluar_sjp_pusat = 0;
                $g_keluar_konversi = 0;
                $g_adjustment = 0;
                $g_saldo_akhir = 0;
                $g_saldo_akhir_gradeb = 0;
                $g_so = 0;
                $g_so_gradeb = 0;
                $g_selisih = 0;
                $g_selisih_gradeb = 0;
                $g_git_penjualan = 0;
                $g_git_internal_cabang = 0;
                $g_git_internal_pusat = 0;
                foreach ($sql->result() as $key) {
                    $g_saldo_awal += (float) $key->n_saldo_awal;
                    $g_saldo_awal_gradeb += (float) $key->n_saldo_awal_gradeb;
                    $g_masuk_supplier += (float) $key->n_masuk_supplier;
                    $g_masuk_bagus += (float) $key->n_masuk_bagus;
                    $g_masuk_repair += (float) $key->n_masuk_repair;
                    $g_masuk_gradeb += (float) $key->n_masuk_gradeb;
                    $g_masuk_retur += (float) $key->n_masuk_retur;
                    $g_masuk_sjp_cabang += (float) $key->n_masuk_sjp_cabang;
                    $g_masuk_retur_pusat += (float) $key->n_masuk_retur_pusat;
                    $g_masuk_konversi += (float) $key->n_masuk_konversi;
                    $g_keluar_bagus += (float) $key->n_keluar_bagus;
                    $g_keluar_gradeb += (float) $key->n_keluar_gradeb;
                    $g_keluar_retur_bagus += (float) $key->n_keluar_retur_bagus;
                    $g_keluar_endorse += (float) $key->n_keluar_endorse;
                    $g_keluar_retur_cabang += (float) $key->n_keluar_retur_cabang;
                    $g_keluar_sjp_pusat += (float) $key->n_keluar_sjp_pusat;
                    $g_keluar_konversi += (float) $key->n_keluar_konversi;
                    $g_adjustment += (float) $key->n_adjustment;
                    $g_saldo_akhir += (float) $key->n_saldo_akhir;
                    $g_saldo_akhir_gradeb += (float) $key->n_saldo_akhir_gradeb;
                    $g_so += (float) $key->n_so;
                    $g_so_gradeb += (float) $key->n_so_gradeb;
                    $g_selisih += (float) $key->n_selisih;
                    $g_selisih_gradeb += (float) $key->n_selisih_gradeb;
                    $g_git_penjualan += (float) $key->n_git_penjualan;
                    $g_git_internal_cabang += (float) $key->n_git_internal_cabang;
                    $g_git_internal_pusat += (float) $key->n_git_internal_pusat;
                }

                $no = 0;
                $t_saldo_awal = 0;
                $t_saldo_awal_gradeb = 0;
                $t_masuk_supplier = 0;
                $t_masuk_bagus = 0;
                $t_masuk_repair = 0;
                $t_masuk_gradeb = 0;
                $t_masuk_retur = 0;
                $t_masuk_sjp_cabang = 0;
                $t_masuk_retur_pusat = 0;
                $t_masuk_konversi = 0;
                $t_keluar_bagus = 0;
                $t_keluar_gradeb = 0;
                $t_keluar_retur_bagus = 0;
                $t_keluar_endorse = 0;
                $t_keluar_retur_cabang = 0;
                $t_keluar_sjp_pusat = 0;
                $t_keluar_konversi = 0;
                $t_adjustment = 0;
                $t_saldo_akhir = 0;
                $t_saldo_akhir_gradeb = 0;
                $t_so = 0;
                $t_so_gradeb = 0;
                $t_selisih = 0;
                $t_selisih_gradeb = 0;
                $t_git_penjualan = 0;
                $t_git_internal_cabang = 0;
                $t_git_internal_pusat = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $_i_status = str_replace(",", "", $i_status);

                    $params = [];
                    if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                        $params = [
                            'id_product_material_panel' => $key->id_product_base,
                            'd_from'                    => $dfrom,
                            'd_to'                      => $dto,
                            'i_bagian'                  => $i_bagian,
                            'i_status'                  => $i_status,
                        ];
                    }
                    $params = json_encode($params);

                    $html = <<<HTML
                        <span>$key->i_product_base<a href='javascript:void(0)' class='p-1 no-underline' onclick='_show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
                    HTML;

                    $detail[] = array(
                        'id'                    => $no,
                        'kode'                  => $html,
                        'nama'                  => $key->e_product_basename,
                        'warna'                 => $key->e_color_name,
                        'size'                  => $key->e_size_remark,
                        'kategori'              => $key->e_class_name,
                        'e_bagian_name'         => $key->e_bagian_name,
                        'n_saldo_awal'          => number_format($key->n_saldo_awal),
                        'n_saldo_awal_gradeb'   => number_format($key->n_saldo_awal_gradeb),
                        'n_masuk_supplier'         => number_format($key->n_masuk_supplier),
                        'n_masuk_bagus'         => number_format($key->n_masuk_bagus),
                        'n_masuk_repair'        => number_format($key->n_masuk_repair),
                        'n_masuk_gradeb'        => number_format($key->n_masuk_gradeb),
                        'n_masuk_retur'         => number_format($key->n_masuk_retur),
                        'n_masuk_sjp_cabang'    => number_format($key->n_masuk_sjp_cabang),
                        'n_masuk_retur_pusat'   => number_format($key->n_masuk_retur_pusat),
                        'n_masuk_konversi'      => number_format($key->n_masuk_konversi),
                        'n_keluar_bagus'        => number_format($key->n_keluar_bagus),
                        'n_keluar_gradeb'       => number_format($key->n_keluar_gradeb),
                        'n_keluar_retur_bagus'  => number_format($key->n_keluar_retur_bagus),
                        'n_keluar_endorse'      => number_format($key->n_keluar_endorse),
                        'n_keluar_retur_cabang' => number_format($key->n_keluar_retur_cabang),
                        'n_keluar_sjp_pusat'    => number_format($key->n_keluar_sjp_pusat),
                        'n_keluar_konversi'     => number_format($key->n_keluar_konversi),
                        'n_adjustment'         => number_format($key->n_adjustment),
                        'n_saldo_akhir'         => number_format($key->n_saldo_akhir),
                        'n_saldo_akhir_gradeb'  => number_format($key->n_saldo_akhir_gradeb),
                        'n_so'                  => number_format($key->n_so),
                        'n_so_gradeb'           => number_format($key->n_so_gradeb),
                        'n_selisih'             => number_format($key->n_selisih),
                        'n_selisih_gradeb'      => number_format($key->n_selisih_gradeb),
                        'n_git_penjualan' => number_format($key->n_git_penjualan),
                        'n_git_internal_cabang' => number_format($key->n_git_internal_cabang),
                        'n_git_internal_pusat' => number_format($key->n_git_internal_pusat),
                    );

                    $t_saldo_awal += (float) $key->n_saldo_awal;
                    $t_saldo_awal_gradeb += (float) $key->n_saldo_awal_gradeb;
                    $t_masuk_supplier += (float) $key->n_masuk_supplier;
                    $t_masuk_bagus += (float) $key->n_masuk_bagus;
                    $t_masuk_repair += (float) $key->n_masuk_repair;
                    $t_masuk_gradeb += (float) $key->n_masuk_gradeb;
                    $t_masuk_retur += (float) $key->n_masuk_retur;
                    $t_masuk_sjp_cabang += (float) $key->n_masuk_sjp_cabang;
                    $t_masuk_retur_pusat += (float) $key->n_masuk_retur_pusat;
                    $t_masuk_konversi += (float) $key->n_masuk_konversi;
                    $t_keluar_bagus += (float) $key->n_keluar_bagus;
                    $t_keluar_gradeb += (float) $key->n_keluar_gradeb;
                    $t_keluar_retur_bagus += (float) $key->n_keluar_retur_bagus;
                    $t_keluar_endorse += (float) $key->n_keluar_endorse;
                    $t_keluar_retur_cabang += (float) $key->n_keluar_retur_cabang;
                    $t_keluar_sjp_pusat += (float) $key->n_keluar_sjp_pusat;
                    $t_keluar_konversi += (float) $key->n_keluar_konversi;
                    $t_adjustment += (float) $key->n_adjustment;
                    $t_saldo_akhir += (float) $key->n_saldo_akhir;
                    $t_saldo_akhir_gradeb += (float) $key->n_saldo_akhir_gradeb;
                    $t_so += (float) $key->n_so;
                    $t_so_gradeb += (float) $key->n_so_gradeb;
                    $t_selisih += (float) $key->n_selisih;
                    $t_selisih_gradeb += (float) $key->n_selisih_gradeb;
                    $t_git_penjualan += (float) $key->n_git_penjualan;
                    $t_git_internal_cabang += (float) $key->n_git_internal_cabang;
                    $t_git_internal_pusat += (float) $key->n_git_internal_pusat;
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    "id" => "#",
                    "nama" => "Total Per Page",
                    "n_saldo_awal"          => (float)$t_saldo_awal,
                    "n_saldo_awal_gradeb"   => (float)$t_saldo_awal_gradeb,
                    "n_masuk_supplier"      => (float)$t_masuk_supplier,
                    "n_masuk_bagus"         => (float)$t_masuk_bagus,
                    "n_masuk_repair"        => (float)$t_masuk_repair,
                    "n_masuk_gradeb"        => (float)$t_masuk_gradeb,
                    "n_masuk_retur"         => (float)$t_masuk_retur,
                    "n_masuk_sjp_cabang"    => (float)$t_masuk_sjp_cabang,
                    "n_masuk_retur_pusat"   => (float)$t_masuk_retur_pusat,
                    "n_masuk_konversi"      => (float)$t_masuk_konversi,
                    "n_keluar_bagus"        => (float)$t_keluar_bagus,
                    "n_keluar_gradeb"       => (float)$t_keluar_gradeb,
                    "n_keluar_retur_bagus"  => (float)$t_keluar_retur_bagus,
                    "n_keluar_endorse"      => (float)$t_keluar_endorse,
                    "n_keluar_retur_cabang" => (float)$t_keluar_retur_cabang,
                    "n_keluar_sjp_pusat"      => (float)$t_keluar_sjp_pusat,
                    "n_keluar_konversi"      => (float)$t_keluar_konversi,
                    "n_adjustment"         => (float)$t_adjustment,
                    "n_saldo_akhir"         => (float)$t_saldo_akhir,
                    "n_saldo_akhir_gradeb"  => (float)$t_saldo_akhir_gradeb,
                    "n_so"                  => (float)$t_so,
                    "n_so_gradeb"           => (float)$t_so_gradeb,
                    "n_selisih"             => (float)$t_selisih,
                    "n_selisih_gradeb"      => (float)$t_selisih_gradeb,
                    "n_git_penjualan" => (float) $t_git_penjualan,
                    "n_git_internal_cabang" => (float) $t_git_internal_cabang,
                    "n_git_internal_pusat" => (float) $t_git_internal_pusat,
                ];

                $extra_row[] = [
                    "id" => "#",
                    "nama" => "Grand Total",
                    "n_saldo_awal"          => (float)$g_saldo_awal,
                    "n_saldo_awal_gradeb"   => (float)$g_saldo_awal_gradeb,
                    "n_masuk_supplier"      => (float)$g_masuk_supplier,
                    "n_masuk_bagus"         => (float)$g_masuk_bagus,
                    "n_masuk_repair"        => (float)$g_masuk_repair,
                    "n_masuk_gradeb"        => (float)$g_masuk_gradeb,
                    "n_masuk_retur"         => (float)$g_masuk_retur,
                    "n_masuk_sjp_cabang"    => (float)$g_masuk_sjp_cabang,
                    "n_masuk_retur_pusat"   => (float)$g_masuk_retur_pusat,
                    "n_masuk_konversi"   => (float)$g_masuk_konversi,
                    "n_keluar_bagus"        => (float)$g_keluar_bagus,
                    "n_keluar_gradeb"       => (float)$g_keluar_gradeb,
                    "n_keluar_retur_bagus"  => (float)$g_keluar_retur_bagus,
                    "n_keluar_endorse"      => (float)$g_keluar_endorse,
                    "n_keluar_retur_cabang" => (float)$g_keluar_retur_cabang,
                    "n_keluar_sjp_pusat"    => (float)$g_keluar_sjp_pusat,
                    "n_keluar_konversi"    => (float)$g_keluar_konversi,
                    "n_adjustment"         => (float)$g_adjustment,
                    "n_saldo_akhir"         => (float)$g_saldo_akhir,
                    "n_saldo_akhir_gradeb"  => (float)$g_saldo_akhir_gradeb,
                    "n_so"                  => (float)$g_so,
                    "n_so_gradeb"           => (float)$g_so_gradeb,
                    "n_selisih"             => (float)$g_selisih,
                    "n_selisih_gradeb"      => (float)$g_selisih_gradeb,
                    "n_git_penjualan" => (float) $g_git_penjualan,
                    "n_git_internal_cabang" => (float) $g_git_internal_cabang,
                    "n_git_internal_pusat" => (float) $g_git_internal_pusat,
                ];

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
                }
            }
        } elseif ($laporan == 'exp_mutasi_makloon') {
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
                        'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal),
                        'n_masuk' => formatRoundOrInt($key->n_masuk),
                        'n_keluar' => formatRoundOrInt($key->n_keluar),
                        'n_retur' => formatRoundOrInt($key->n_retur),
                        'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir),
                        'n_so' => formatRoundOrInt($key->n_so),
                        'n_selisih' => formatRoundOrInt($key->n_selisih),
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
                    'n_saldo_awal' => formatRoundOrInt($t_total_saldo_awal),
                    'n_masuk' => formatRoundOrInt($t_total_masuk),
                    'n_keluar' => formatRoundOrInt($t_total_keluar),
                    'n_retur' => formatRoundOrInt($t_total_retur),
                    'n_saldo_akhir' => formatRoundOrInt($t_total_saldo_akhir),
                    'n_so' => formatRoundOrInt($t_total_so),
                    'n_selisih' => formatRoundOrInt($t_total_selisih),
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
                    'n_saldo_awal' => formatRoundOrInt($g_total_saldo_awal),
                    'n_masuk' => formatRoundOrInt($g_total_masuk),
                    'n_keluar' => formatRoundOrInt($g_total_keluar),
                    'n_retur' => formatRoundOrInt($g_total_retur),
                    'n_saldo_akhir' => formatRoundOrInt($g_total_saldo_akhir),
                    'n_so' => formatRoundOrInt($g_total_so),
                    'n_selisih' => formatRoundOrInt($g_total_selisih),
                    'action' => '',
                ];

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
                }
            }
        } elseif ($laporan == 'exp_service_level') {
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $qty_spb = $row['qty_spb'];
                    $qty_pending = $row['qty_pending'];
                    $qty_sj += $row['qty_sj'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }


            $n_persen = 0;
            if ((int) $qty_spb > 0) {
                $n_persen = round(($qty_sj / $qty_spb) * 100, 2);
            }

            $row_total = [
                "id" => "TOTAL", // Use a unique identifier for the total row
                "qty_spb" => $qty_spb, // Total value from your server-side calculation
                "qty_pending" => $qty_pending,
                "qty_sj" => $qty_sj,
                "persen" => $n_persen . "%"
            ];

            array_unshift($detail, $row_total);
        } elseif ($laporan == 'exp_service_level_all') {
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    /* $qty_spb = $row['qty_spb'];
                    $qty_pending = $row['qty_pending'];
                    $qty_sj += $row['qty_sj']; */
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            /* $row_total = [
                "id" => "TOTAL", // Use a unique identifier for the total row
                "qty_spb" => $qty_spb, // Total value from your server-side calculation
                "qty_pending" => $qty_pending,
                "qty_sj" => $qty_sj,
                "persen" => round(($qty_sj / $qty_spb) * 100,2)."%"
            ];

            array_unshift($detail, $row_total); */
        } elseif ($laporan == 'exp_spb_vs_sj_global') {
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $qty_spb += $row['qty_spb'];
                    $qty_pending += $row['qty_pending'];
                    $qty_sj += $row['qty_sj'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $row_total = [
                "id" => "TOTAL", // Use a unique identifier for the total row
                "qty_spb" => $qty_spb, // Total value from your server-side calculation
                "qty_pending" => $qty_pending,
                "qty_sj" => $qty_sj,
            ];

            array_unshift($detail, $row_total);
        } elseif ($laporan == 'exp_barcode_btb') {

            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            array_unshift($detail);
        } elseif ($laporan == 'exp_barcode_btb_detail') {

            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            array_unshift($detail);
        } elseif ($laporan == 'exp_spb_vs_sj') {
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $qty_spb += $row['qty_spb'];
                    $qty_pending += $row['qty_pending'];
                    $qty_sj += $row['qty_sj'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $row_total = [
                "id" => "TOTAL", // Use a unique identifier for the total row
                "qty_spb" => $qty_spb, // Total value from your server-side calculation
                "qty_pending" => $qty_pending,
                "qty_sj" => $qty_sj,
            ];

            array_unshift($detail, $row_total);
        } elseif ($laporan == 'exp_spb_vs_sj_group') {
            $qty_spb = 0;
            $qty_pending = 0;
            $qty_sj = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $qty_spb += $row['qty_spb'];
                    $qty_pending += $row['qty_pending'];
                    $qty_sj += $row['qty_sj'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $row_total = [
                "id" => "TOTAL", // Use a unique identifier for the total row
                "qty_spb" => $qty_spb, // Total value from your server-side calculation
                "qty_pending" => $qty_pending,
                "qty_sj" => $qty_sj,
            ];

            array_unshift($detail, $row_total);
        } elseif ($laporan == 'exp_sjp') {
            $qty_spmb = 0;
            $qty_kirim = 0;
            $qty_terima = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $qty_spmb += $row['qty_spmb'];
                    $qty_kirim += $row['qty_kirim'];
                    $qty_terima += $row['qty_terima'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $row_total = [
                "id" => "TOTAL", // Use a unique identifier for the total row
                "qty_spmb" => $qty_spmb, // Total value from your server-side calculation
                "qty_kirim" => $qty_kirim,
                "qty_terima" => $qty_terima,
            ];

            array_unshift($detail, $row_total);
        } elseif ($laporan == 'exp_spmb') {
            $qty = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $qty += $row['n_quantity'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $row_total = [
                "id" => "TOTAL", // Use a unique identifier for the total row
                "n_quantity" => $qty,
            ];

            array_unshift($detail, $row_total);
        } elseif ($laporan == 'exp_memo_vs_gudang') {
            $qty_memo = 0;
            $qty_stb = 0;
            $n_kekurangan = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $qty_memo += $row['n_quantity'];
                    $qty_stb += $row['n_quantity_stb'];
                    $n_kekurangan += $row['n_kekurangan'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $row_total = [
                "id" => "TOTAL", // Use a unique identifier for the total row
                "n_quantity" => number_format($qty_memo, 2),
                "n_quantity_stb" => number_format($qty_stb, 2),
                "n_kekurangan" => number_format($n_kekurangan, 2),
            ];

            array_unshift($detail, $row_total);
        } elseif ($laporan == 'exp_bapb_sjp') {
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            array_unshift($detail);
        } elseif ($laporan == 'exp_spmb_not_realisasi') {
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            array_unshift($detail);
        } elseif ($laporan == 'exp_so') {
            $total = 0;
            $total_gradeb = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $total += $row['n_quantity'];
                    $total_gradeb += $row['n_quantity_gradeb'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $detail[] = [
                "e_size_name" => 'TOTAL',
                "n_quantity" => $total,
                "n_quantity_gradeb" => $total_gradeb
            ];

            array_unshift($detail);
        } elseif ($laporan == 'exp_realisasiitem') {
            $total = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $total += $row['n_quantity'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $detail[] = [
                "e_product_basename" => 'TOTAL',
                "n_quantity" => $total,
            ];

            array_unshift($detail);
        } else if ($laporan == 'exp_stock_oh_nasional') {
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            array_unshift($detail);
        } else if ($laporan == 'exp_stock_nasional') {
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            array_unshift($detail);
        } else if ($laporan == 'exp_bbm') {
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            array_unshift($detail);
        } else if ($laporan == 'exp_surat_jalan') {
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result() as $row) {

                    /** action detail */
                    $url = base_url('export_gudang/cform/exp_surat_jalan_view/');
                    $params = [
                        'url' => $url,
                        'id' => $row->id
                    ];
                    $params = urlencode(json_encode($params));
                    $action = "<a href='javascript:void(0)' onclick='show_detail(\"$params\"); return false;' title='Detail'><i class='ti-eye text-success me-2 fa-lg'></i></a>";

                    $_detail = [
                        'id' => $index + 1,
                        'e_bagian' => $row->e_bagian,
                        'i_document' => $row->i_document,
                        'd_document' => $row->d_document,
                        'i_customer' => $row->i_customer,
                        'e_customer_name' => $row->e_customer_name,
                        'e_area' => $row->e_area,
                        'e_city_name' => $row->e_city_name,
                        'e_pemenuhan' => $row->e_pemenuhan,
                        'e_lokasi_name' => $row->e_lokasi_name,
                        'i_document_spb' => $row->i_document_spb,
                        'd_document_spb' => $row->d_document_spb,
                        'd_receive' => $row->d_receive,
                        'd_receive_to_sj' => $row->d_receive_to_sj,
                        'i_document_dkb' => $row->i_document_dkb,
                        'd_document_dkb' => $row->d_document_dkb,
                        'ekspedisi' => $row->ekspedisi,
                        'action' => $action,
                    ];

                    $detail[] = $_detail;
                    $index++;
                }
            }

            array_unshift($detail);
        } elseif ($laporan == 'exp_spmb_acc') {
            $n_order = 0;
            $n_acc = 0;
            $n_deliver = 0;
            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $n_order += $row['n_order'];
                    $n_acc += $row['n_acc'];
                    $n_deliver += $row['n_deliver'];
                    $_detail = $row;
                    $_detail['id'] = $index + 1;
                    $detail[] = $_detail;
                    $index++;
                }
            }

            $row_total = [
                "id" => "TOTAL", // Use a unique identifier for the total row
                "n_order" => $n_order,
                "n_acc" => $n_acc,
                "n_deliver" => $n_deliver,
            ];

            array_unshift($detail, $row_total);
        } else if ($laporan == 'exp_hitung_nilai_stock_hpp') {
            $index = 0;

            // init variable untuk grand total
            $g_n_quantity_beli = 0;
            $g_n_quantity_sisa = 0;
            $g_v_price_manual = 0;
            $g_v_total_diskon = 0;
            $g_v_total = 0;
            foreach (@$sql->result() as $row) {
                // populate data untuk grand total
                $g_n_quantity_beli += (float) $row->n_quantity_beli;
                $g_n_quantity_sisa += (float) $row->n_quantity_sisa;
                $g_v_price_manual += (float) $row->v_price_manual;
                $g_v_total_diskon += (float) $row->v_total_diskon;
                $v_total = ($row->v_price_manual * $row->n_quantity_beli) - $row->v_total_diskon;
                $g_v_total += (float) $v_total;
            }

            // init variable untuk total perhalaman
            $t_n_quantity_beli = 0;
            $t_n_quantity_sisa = 0;
            $t_v_price_manual = 0;
            $t_v_total_diskon = 0;
            $t_v_total = 0;
            foreach (@$query->result() as $row) {
                // populate data untuk total perhalaman
                $t_n_quantity_beli += (float) $row->n_quantity_beli;
                $t_n_quantity_sisa += (float) $row->n_quantity_sisa;
                $t_v_price_manual += (float) $row->v_price_manual;
                $t_v_total_diskon += (float) $row->v_total_diskon;
                $v_total = ($row->v_price_manual * $row->n_quantity_beli) - $row->v_total_diskon;
                $t_v_total += (float) $v_total;

                $v_total = formatRoundOrInt($v_total, 2);
                if ($row->v_total_diskon > 0) {
                    $total_diskon = formatRoundOrInt($row->v_total_diskon, 2);
                    $v_total = <<<HTML
                        <i class="fa fa-exclamation-circle text-secondary" tabindex="0" data-trigger="focus" 
                            class="btn btn-default" style="float: left; position:relative; top: 0px; left: 0px;"                                
                            data-bs-toggle="popover" 
                            data-bs-placement="left" 
                            data-bs-trigger="hover" 
                            data-bs-content="Harga Total Memiliki Diskon Sebesar Rp. $total_diskon">
                        </i>
                        $v_total
                    HTML;
                }

                $_detail = [
                    'id' => $index + 1,
                    'i_product_base' => $row->i_product_base,
                    'e_product' => $row->e_product_basename . ' - ' . $row->e_size_name,
                    'e_color_name' => $row->e_color_name,
                    'n_quantity_beli' => $row->n_quantity_beli,
                    'n_quantity_sisa' => $row->n_quantity_sisa,
                    'v_price_manual' => formatRoundOrInt($row->v_price_manual, 2),
                    'v_total_diskon' => formatRoundOrInt($row->v_total_diskon, 2),
                    'v_total' => $v_total
                ];

                $detail[] = $_detail;
                $index++;
            }

            // baris total tambahan
            $extra_row = [];
            $extra_row[] = [
                'id' => '#',
                'i_product_base' => 'Total Per Page',
                'n_quantity_beli' => formatRoundOrInt($t_n_quantity_beli, 2),
                'n_quantity_sisa' => formatRoundOrInt($t_n_quantity_sisa, 2),
                // 'v_price_manual' => formatRoundOrInt($t_v_price_manual, 2),
                'v_total_diskon' => formatRoundOrInt($t_v_total_diskon, 2),
                'v_total' => formatRoundOrInt($t_v_total, 2)
            ];

            $extra_row[] = [
                'id' => '#',
                'i_product_base' => 'Grand Total',
                'n_quantity_beli' => formatRoundOrInt($g_n_quantity_beli, 2),
                'n_quantity_sisa' => formatRoundOrInt($g_n_quantity_sisa, 2),
                // 'v_price_manual' => formatRoundOrInt($g_v_price_manual, 2),
                'v_total_diskon' => formatRoundOrInt($g_v_total_diskon, 2),
                'v_total' => formatRoundOrInt($g_v_total, 2)
            ];

            foreach ($extra_row as $row) {
                array_unshift($detail, $row);
            }
        } else if ($laporan == 'exp_konsinyasi') {
            $t_saldo_awal = 0;
            $t_sjp_receive = 0;
            $t_sjrpb_receive = 0;
            $t_sjpb = 0;
            $t_sjp_retur = 0;
            $t_saldo_akhir = 0;
            $t_git_in = 0;
            $t_git_out = 0;

            if (@$query->num_rows() > 0) {
                $index = 0;
                foreach ($query->result_array() as $row) {
                    $t_saldo_awal += $row['n_saldo_awal'];
                    $t_sjp_receive += $row['sjp_receive'];
                    $t_sjrpb_receive += $row['sjrpb_receive'];
                    $t_sjpb += $row['sjpb'];
                    $t_sjp_retur += $row['sjp_retur'];
                    $t_saldo_akhir += $row['n_sahir'];
                    $t_git_in += $row['git_in'];
                    $t_git_out += $row['git_out'];

                    $url = base_url('export_gudang/cform/detail_konsinyasi_git');
                    $action_in = "
                        <a href='{$url}?id_product_base={$row['id_product_base']}&tipe=IN&i_bagian={$i_bagian}&dfrom={$dfrom}&dto={$dto}'
                        title='Detail IN' target='_blank'>
                        <i class='ti-eye text-success me-2 fa-lg'></i>
                        </a>";

                    $action_out = "
                        <a href='{$url}?id_product_base={$row['id_product_base']}&tipe=OUT&i_bagian={$i_bagian}&dfrom={$dfrom}&dto={$dto}'
                        title='Detail OUT' target='_blank'>
                        <i class='ti-eye text-danger me-2 fa-lg'></i>
                        </a>";

                    $_detail = array(
                        'id' => $index + 1,
                        'i_product_base' => $row['i_product_base'],
                        'e_product_basename' => $row['e_product_basename'],
                        'n_saldo_awal' => number_format($row['n_saldo_awal']),
                        'sjp_receive' => number_format($row['sjp_receive']),
                        'sjrpb_receive' => number_format($row['sjrpb_receive']),
                        'sjpb' => number_format($row['sjpb']),
                        'sjp_retur' => number_format($row['sjp_retur']),
                        'n_sahir' => number_format($row['n_sahir']),
                        'git_in' => $action_in . number_format($row['git_in']),
                        'git_out' => $action_out . number_format($row['git_out']),
                    );

                    $detail[] = $_detail;
                    $index++;
                }
            }


            /** TOTAL PER HALALAMAN ATAU PAGE */
            $detail[] = [
                "e_product_basename" => 'PAGE / FILTER TOTAL',
                "n_saldo_awal" => number_format($t_saldo_awal),
                "sjp_receive" => number_format($t_sjp_receive),
                "sjrpb_receive" => number_format($t_sjrpb_receive),
                "sjpb" => number_format($t_sjpb),
                "sjp_retur" => number_format($t_sjp_retur),
                "n_sahir" => number_format($t_saldo_akhir),
                "git_in" => number_format($t_git_in),
                "git_out" => number_format($t_git_out)
            ];

            /** TOTAL KESELURUHAN */
            $tk_saldo_awal = 0;
            $tk_sjp_receive = 0;
            $tk_sjrpb_receive = 0;
            $tk_sjpb = 0;
            $tk_sjp_retur = 0;
            $tk_saldo_akhir = 0;
            $tk_git_in = 0;
            $tk_git_out = 0;

            foreach ($sql->result() as $tot) {
                $tk_saldo_awal += $tot->n_saldo_awal;
                $tk_sjp_receive += $tot->sjp_receive;
                $tk_sjrpb_receive += $tot->sjrpb_receive;
                $tk_sjpb += $tot->sjpb;
                $tk_sjp_retur += $tot->sjp_retur;
                $tk_saldo_akhir += $tot->n_sahir;
                $tk_git_in += $tot->git_in;
                $tk_git_out += $tot->git_out;
            }

            $detail[] = [
                "e_product_basename" => 'ALL TOTAL',
                "n_saldo_awal" => number_format($tk_saldo_awal),
                "sjp_receive" => number_format($tk_sjp_receive),
                "sjrpb_receive" => number_format($tk_sjrpb_receive),
                "sjpb" => number_format($tk_sjpb),
                "sjp_retur" => number_format($tk_sjp_retur),
                "n_sahir" => number_format($tk_saldo_akhir),
                "git_in" => number_format($tk_git_in),
                "git_out" => number_format($tk_git_out)
            ];

            array_unshift($detail);
        }

        $data = array(
            'total' => $sql->num_rows(),
            'totalNotFiltered' => $sql->num_rows(),
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function detail_konsinyasi_git()
    {
        $id_product_base = $this->input->get('id_product_base');
        $tipe            = $this->input->get('tipe');
        $i_bagian        = $this->input->get('i_bagian');
        $dfrom        = $this->input->get('dfrom');
        $dto        = $this->input->get('dto');

        if ($tipe == 'IN') {
            $title = "Data GIT Masuk";
        } else {
            $title = "Data Git Keluar";
        }

        $detail = $this->db->query("
            SELECT a.i_product_base, concat(a.e_product_basename, ' ~ ', b.e_color_name, ' ~ ', c.e_size_name) as e_product_basename
            FROM tr_product_base a
            LEFT JOIN tr_color b on a.i_color = b.i_color and a.id_company = b.id_company
            LEFT JOIN tr_size c on a.id_size = c.id
            WHERE a.id = ?
        ", [$id_product_base])->row();

        $data = [
            'id_product_base' => $id_product_base,
            'tipe'  => $tipe,
            'i_bagian' => $i_bagian,
            'dfrom' => $dfrom,
            'dto' => $dto,
            'title' => $title,
            'i_product_base' => $detail->i_product_base,
            'e_product_basename' => $detail->e_product_basename
        ];

        $this->load->view($this->global['folder'] . '/_detail_konsinyasi_git', $data);
    }

    public function detail_konsinyasi_git_ajax()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $tipe = $this->input->get('tipe');
        $id_product_base = $this->input->get('id_product_base');
        $i_bagian = $this->input->get('i_bagian');
        $dfrom = $this->input->get('dfrom');
        $dto = $this->input->get('dto');
        /** End Parameter */

        $detail = [];
        $data   = [];

        $rows   = $this->mmaster->konsinyasi_git_detail($search, $offset, $limit, $tipe, $id_product_base, $i_bagian, $dfrom, $dto, false)->num_rows();
        $query  = $this->mmaster->konsinyasi_git_detail($search, $offset, $limit, $tipe, $id_product_base, $i_bagian, $dfrom, $dto, true);

        // summary
        $no = 0;

        foreach ($query->result() as $key) {
            $no++;

            $detail[] = array(
                'id'            => $no,
                'e_type'        => $key->e_type,
                'e_bagian_name' => $key->e_bagian_name,
                'i_document'    => $key->i_document,
                'd_document'    => $key->d_document,
                'n_git'         => $key->n_git,
            );
        }

        array_unshift($detail);

        $data = array(
            'total' => $rows,
            'totalNotFiltered' => $rows,
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function data_material()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $i_bagian = $this->input->get('i_bagian');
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
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, true);

        $detail = [];
        if ($query->num_rows() > 0) {

            $g_saldo_awal = 0;
            $g_masuk_supplier = 0;
            $g_masuk_makloon = 0;
            $g_masuk_proses = 0;
            $g_masuk_gudang_lain = 0;
            $g_masuk_gudang_jadi = 0;
            $g_masuk_grey = 0;
            $g_masuk_pengadaan_finishing = 0;
            $g_masuk_retur_cutting = 0;
            $g_total_masuk = 0;

            $g_keluar_supplier = 0;
            $g_keluar_makloon = 0;
            $g_keluar_proses_internal = 0;
            $g_keluar_proses_STB_material = 0;
            $g_keluar_cutting = 0;
            $g_keluar_gudang_jadi = 0;
            $g_keluar_pelanggan = 0;
            $g_keluar_penggunaan = 0;
            $g_total_keluar = 0;
            $g_adjustment = 0;
            $g_saldo_akhir = 0;
            $g_so = 0;
            $g_selisih = 0;
            $g_git_penjualan = 0;
            $g_git_internal = 0;

            foreach ($sql->result() as $key) {
                $g_saldo_awal += (float) $key->n_saldo_awal;
                $g_masuk_supplier += (float) $key->n_masuk_1;
                $g_masuk_makloon += (float) $key->n_masuk_2;
                $g_masuk_proses += (float) $key->n_masuk_3;
                $g_masuk_gudang_lain += (float) $key->n_masuk_4;
                $g_masuk_gudang_jadi += (float) $key->n_masuk_5;
                $g_masuk_grey += (float) $key->n_masuk_6;
                $g_masuk_pengadaan_finishing += (float) $key->n_masuk_7;
                $g_masuk_retur_cutting += (float) $key->n_masuk_8;
                $g_total_masuk += (float) $key->n_masuk_total;
                $g_keluar_supplier += (float) $key->n_keluar_1;
                $g_keluar_makloon += (float) $key->n_keluar_2;
                $g_keluar_proses_internal += (float) $key->n_keluar_3;
                $g_keluar_proses_STB_material += (float) $key->n_keluar_4;
                $g_keluar_cutting += (float) $key->n_keluar_5;
                $g_keluar_gudang_jadi += (float) $key->n_keluar_6;
                $g_keluar_pelanggan += (float) $key->n_keluar_7;
                $g_keluar_penggunaan += (float) $key->n_keluar_8;
                $g_total_keluar += (float) $key->n_keluar_total;
                $g_adjustment += (float) @$key->n_adjustment;
                $g_saldo_akhir += (float) $key->n_saldo_akhir;
                $g_so += (float) $key->n_so;
                $g_selisih += (float) $key->n_selisih;
                $g_git_penjualan += (float) $key->n_git_penjualan;
                $g_git_internal += (float) $key->n_git_internal;
            }

            $no = 0;
            $t_saldo_awal = 0;
            $t_masuk_supplier = 0;
            $t_masuk_makloon = 0;
            $t_masuk_proses = 0;
            $t_masuk_gudang_lain = 0;
            $t_masuk_gudang_jadi = 0;
            $t_masuk_grey = 0;
            $t_masuk_pengadaan_finishing = 0;
            $t_masuk_retur_cutting = 0;
            $t_total_masuk = 0;
            $t_keluar_supplier = 0;
            $t_keluar_makloon = 0;
            $t_keluar_proses_internal = 0;
            $t_keluar_proses_STB_material = 0;
            $t_keluar_cutting = 0;
            $t_keluar_gudang_jadi = 0;
            $t_keluar_pelanggan = 0;
            $t_keluar_penggunaan = 0;
            $t_total_keluar = 0;
            $t_adjustment = 0;
            $t_saldo_akhir = 0;
            $t_so = 0;
            $t_selisih = 0;
            $t_git_penjualan = 0;
            $t_git_internal = 0;

            if ($laporan == 'exp_gudang_material') {
                foreach ($query->result() as $key) {
                    $no++;
                    $_i_status = str_replace(",", "", $i_status);

                    $params = [];
                    if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                        $params = [
                            'id_product_material_panel' => $key->id_material,
                            'd_from'                    => $dfrom,
                            'd_to'                      => $dto,
                            'i_bagian'                  => $i_bagian,
                            'i_status'                  => $i_status,
                        ];
                    }
                    $params = json_encode($params);

                    $html = <<<HTML
                        <span>$key->i_material<a href='javascript:void(0)' class='p-1 no-underline' onclick='_show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
                    HTML;

                    $detail[] = array(
                        'id' => $no,
                        'i_material' => $html,
                        'e_material_name' => $key->e_material_name,
                        'e_satuan_name' => $key->e_satuan_name,
                        'e_brand_name' => $key->e_brand_name,
                        'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal, 3),
                        'n_masuk_supplier' => formatRoundOrInt($key->n_masuk_1, 3),
                        'n_masuk_makloon' => formatRoundOrInt($key->n_masuk_2, 3),
                        'n_masuk_proses' => formatRoundOrInt($key->n_masuk_3, 3),
                        'n_masuk_gudang_lain' => formatRoundOrInt($key->n_masuk_4, 3),
                        'n_masuk_gudang_jadi' => formatRoundOrInt($key->n_masuk_5, 3),
                        'n_masuk_grey' => formatRoundOrInt($key->n_masuk_6, 3),
                        'n_masuk_pengadaan_finishing' => formatRoundOrInt($key->n_masuk_7, 3),
                        'n_masuk_retur_cutting' => formatRoundOrInt($key->n_masuk_8, 3),
                        'n_total_masuk' => formatRoundOrInt($key->n_masuk_total, 3),
                        'n_keluar_supplier' => formatRoundOrInt($key->n_keluar_1, 3),
                        'n_keluar_makloon' => formatRoundOrInt($key->n_keluar_2, 3),
                        'n_keluar_proses_internal' => formatRoundOrInt($key->n_keluar_3, 3),
                        'n_keluar_proses_STB_material' => formatRoundOrInt($key->n_keluar_4, 3),
                        'n_keluar_cutting' => formatRoundOrInt($key->n_keluar_5, 3),
                        'n_keluar_gudang_jadi' => formatRoundOrInt($key->n_keluar_6, 3),
                        'n_keluar_pelanggan' => formatRoundOrInt($key->n_keluar_7, 3),
                        'n_keluar_penggunaan' => formatRoundOrInt($key->n_keluar_8, 3),
                        'n_total_keluar' => formatRoundOrInt($key->n_keluar_total, 3),
                        'n_adjustment' => formatRoundOrInt(@$key->n_adjustment, 3),
                        'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir, 3),
                        'n_so' => formatRoundOrInt($key->n_so, 3),
                        'n_selisih' => formatRoundOrInt($key->n_selisih, 3),
                        'n_git_penjualan' => formatRoundOrInt($key->n_git_penjualan, 3),
                        'n_git_internal' => formatRoundOrInt($key->n_git_internal, 3),
                    );

                    $t_saldo_awal += $key->n_saldo_awal;
                    $t_masuk_supplier += $key->n_masuk_1;
                    $t_masuk_makloon += $key->n_masuk_2;
                    $t_masuk_proses += $key->n_masuk_3;
                    $t_masuk_gudang_lain += $key->n_masuk_4;
                    $t_masuk_gudang_jadi += $key->n_masuk_5;
                    $t_masuk_grey += $key->n_masuk_6;
                    $t_masuk_pengadaan_finishing += $key->n_masuk_7;
                    $t_masuk_retur_cutting += $key->n_masuk_8;
                    $t_total_masuk += $key->n_masuk_total;
                    $t_keluar_supplier += $key->n_keluar_1;
                    $t_keluar_makloon += $key->n_keluar_2;
                    $t_keluar_proses_internal += $key->n_keluar_3;
                    $t_keluar_proses_STB_material += $key->n_keluar_4;
                    $t_keluar_cutting += $key->n_keluar_5;
                    $t_keluar_gudang_jadi += $key->n_keluar_6;
                    $t_keluar_pelanggan += $key->n_keluar_7;
                    $t_keluar_penggunaan += $key->n_keluar_8;
                    $t_total_keluar += $key->n_keluar_total;
                    $t_adjustment += @$key->n_adjustment;
                    $t_saldo_akhir += $key->n_saldo_akhir;
                    $t_so += $key->n_so;
                    $t_selisih += $key->n_selisih;
                    $t_git_penjualan += $key->n_git_penjualan;
                    $t_git_internal += $key->n_git_internal;
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    "id" => "#",
                    "i_material" => "Total Per Page",
                    "n_saldo_awal" => formatRoundOrInt($t_saldo_awal, 3),
                    "n_masuk_supplier" => formatRoundOrInt($t_masuk_supplier, 3),
                    "n_masuk_makloon" => formatRoundOrInt($t_masuk_makloon, 3),
                    "n_masuk_proses" => formatRoundOrInt($t_masuk_proses, 3),
                    "n_masuk_gudang_lain" => formatRoundOrInt($t_masuk_gudang_lain, 3),
                    "n_masuk_gudang_jadi" => formatRoundOrInt($t_masuk_gudang_jadi, 3),
                    "n_masuk_grey" => formatRoundOrInt($t_masuk_grey, 3),
                    "n_masuk_pengadaan_finishing" => formatRoundOrInt($t_masuk_pengadaan_finishing, 3),
                    "n_masuk_retur_cutting" => formatRoundOrInt($t_masuk_retur_cutting, 3),
                    "n_total_masuk" => formatRoundOrInt($t_total_masuk, 3),
                    "n_keluar_supplier" => formatRoundOrInt($t_keluar_supplier, 3),
                    "n_keluar_makloon" => formatRoundOrInt($t_keluar_makloon, 3),
                    "n_keluar_proses_internal" => formatRoundOrInt($t_keluar_proses_internal, 3),
                    "n_keluar_proses_STB_material" => formatRoundOrInt($t_keluar_proses_STB_material, 3),
                    "n_keluar_cutting" => formatRoundOrInt($t_keluar_cutting, 3),
                    "n_keluar_gudang_jadi" => formatRoundOrInt($t_keluar_gudang_jadi, 3),
                    "n_keluar_pelanggan" => formatRoundOrInt($t_keluar_pelanggan, 3),
                    "n_keluar_penggunaan" => formatRoundOrInt($t_keluar_penggunaan, 3),
                    "n_total_keluar" => formatRoundOrInt($t_total_keluar, 3),
                    "n_adjustment" => formatRoundOrInt($t_adjustment, 3),
                    "n_saldo_akhir" => formatRoundOrInt($t_saldo_akhir, 3),
                    "n_so" => formatRoundOrInt($t_so, 3),
                    "n_selisih" => formatRoundOrInt($t_selisih, 3),
                    "n_git_penjualan" => formatRoundOrInt($t_git_penjualan, 3),
                    "n_git_internal" => formatRoundOrInt($t_git_internal, 3),
                ];

                $extra_row[] = [
                    "id" => "#",
                    "i_material" => "Grand Total",
                    "n_saldo_awal" =>  formatRoundOrInt($g_saldo_awal, 3),
                    "n_masuk_supplier" => formatRoundOrInt($g_masuk_supplier, 3),
                    "n_masuk_makloon" => formatRoundOrInt($g_masuk_makloon, 3),
                    "n_masuk_proses" => formatRoundOrInt($g_masuk_proses, 3),
                    "n_masuk_gudang_lain" => formatRoundOrInt($g_masuk_gudang_lain, 3),
                    "n_masuk_gudang_jadi" => formatRoundOrInt($g_masuk_gudang_jadi, 3),
                    "n_masuk_grey" => formatRoundOrInt($g_masuk_grey, 3),
                    "n_masuk_pengadaan_finishing" => formatRoundOrInt($g_masuk_pengadaan_finishing, 3),
                    "n_masuk_retur_cutting" => formatRoundOrInt($g_masuk_retur_cutting, 3),
                    "n_total_masuk" => formatRoundOrInt($g_total_masuk, 3),
                    "n_keluar_supplier" => formatRoundOrInt($g_keluar_supplier, 3),
                    "n_keluar_makloon" => formatRoundOrInt($g_keluar_makloon, 3),
                    "n_keluar_proses_internal" => formatRoundOrInt($g_keluar_proses_internal, 3),
                    "n_keluar_proses_STB_material" => formatRoundOrInt($g_keluar_proses_STB_material, 3),
                    "n_keluar_cutting" => formatRoundOrInt($g_keluar_cutting, 3),
                    "n_keluar_gudang_jadi" => formatRoundOrInt($g_keluar_gudang_jadi, 3),
                    "n_keluar_pelanggan" => formatRoundOrInt($g_keluar_pelanggan, 3),
                    "n_keluar_penggunaan" => formatRoundOrInt($g_keluar_penggunaan, 3),
                    "n_total_keluar" => formatRoundOrInt($g_total_keluar, 3),
                    "n_adjustment" => formatRoundOrInt($g_adjustment, 3),
                    "n_saldo_akhir" => formatRoundOrInt($g_saldo_akhir, 3),
                    "n_so" => formatRoundOrInt($g_so, 3),
                    "n_selisih" => formatRoundOrInt($g_selisih, 3),
                    "n_git_penjualan" => formatRoundOrInt($g_git_penjualan, 3),
                    "n_git_internal" => formatRoundOrInt($g_git_internal, 3),
                ];

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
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

    public function data_material_tekstil()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $i_bagian = $this->input->get('i_bagian');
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
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, true);
        $detail = [];
        if ($laporan == 'exp_gudang_benang') {
            if ($query->num_rows() > 0) {
                $g_saldo_awal = 0;
                $g_masuk_warping = 0;
                $g_masuk_knitting = 0;
                $g_masuk_makloon = 0;
                $g_masuk_pembelian = 0;
                $g_total_masuk = 0;

                $g_keluar_warping = 0;
                $g_keluar_knitting = 0;
                $g_keluar_makloon = 0;;
                $g_total_keluar = 0;
                $g_saldo_akhir = 0;
                $g_so = 0;
                $g_selisih = 0;

                foreach ($sql->result() as $key) {
                    $g_saldo_awal += (float) $key->n_saldo_awal;
                    $g_masuk_warping += (float) $key->n_masuk_1;
                    $g_masuk_knitting += (float) $key->n_masuk_2;
                    $g_masuk_makloon += (float) $key->n_masuk_3;
                    $g_masuk_pembelian += (float) $key->n_masuk_4;
                    $g_total_masuk += (float) $key->n_masuk_total;
                    $g_keluar_warping += (float) $key->n_keluar_1;
                    $g_keluar_knitting += (float) $key->n_keluar_2;
                    $g_keluar_makloon += (float) $key->n_keluar_3;
                    $g_total_keluar += (float) $key->n_keluar_total;
                    $g_saldo_akhir += (float) $key->n_saldo_akhir;
                    $g_so += (float) $key->n_so;
                    $g_selisih += (float) $key->n_selisih;
                }

                $no = 0;
                $t_saldo_awal = 0;
                $t_masuk_warping = 0;
                $t_masuk_knitting = 0;
                $t_masuk_makloon = 0;
                $t_masuk_pembelian = 0;
                $t_total_masuk = 0;
                $t_keluar_warping = 0;
                $t_keluar_knitting = 0;
                $t_keluar_makloon = 0;
                $t_total_keluar = 0;
                $t_saldo_akhir = 0;
                $t_so = 0;
                $t_selisih = 0;

                foreach ($query->result() as $key) {
                    $no++;

                    $params = [];
                    if ($dfrom != '' && $dto != '' && $i_bagian != '') {
                        $params = [
                            'id_product_material_panel' => $key->id_material,
                            'd_from' => $dfrom,
                            'd_to' => $dto,
                            'i_bagian' => $i_bagian,
                            'i_status' => $i_status,
                        ];
                    }
                    $params = json_encode($params);

                    $html = <<<HTML
                        <span>$key->i_material<a href='javascript:void(0)' class='p-1 no-underline' onclick='_show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
                    HTML;

                    $detail[] = array(
                        'id' => $no,
                        'i_material' => $html,
                        'e_material_name' => $key->e_material_name,
                        'e_satuan_name' => $key->e_satuan_name,
                        'n_saldo_awal' => number_format($key->n_saldo_awal),
                        'n_masuk_warping' => number_format($key->n_masuk_1),
                        'n_masuk_knitting' => number_format($key->n_masuk_2),
                        'n_masuk_makloon' => number_format($key->n_masuk_3),
                        'n_masuk_pembelian' => number_format($key->n_masuk_4),
                        'n_total_masuk' => number_format($key->n_masuk_total),
                        'n_keluar_warping' => number_format($key->n_keluar_1),
                        'n_keluar_knitting' => number_format($key->n_keluar_2),
                        'n_keluar_makloon' => number_format($key->n_keluar_3),
                        'n_total_keluar' => number_format($key->n_keluar_total),
                        'n_saldo_akhir' => number_format($key->n_saldo_akhir),
                        'n_so' => number_format($key->n_so),
                        'n_selisih' => number_format($key->n_selisih),
                    );

                    $t_saldo_awal += (float) $key->n_saldo_awal;
                    $t_masuk_warping += (float) $key->n_masuk_1;
                    $t_masuk_knitting += (float) $key->n_masuk_2;
                    $t_masuk_makloon += (float) $key->n_masuk_3;
                    $t_masuk_pembelian += (float) $key->n_masuk_4;
                    $t_total_masuk += (float) $key->n_masuk_total;
                    $t_keluar_warping += (float) $key->n_keluar_1;
                    $t_keluar_knitting += (float) $key->n_keluar_2;
                    $t_keluar_makloon += (float) $key->n_keluar_3;
                    $t_total_keluar += (float) $key->n_keluar_total;
                    $t_saldo_akhir += (float) $key->n_saldo_akhir;
                    $t_so += (float) $key->n_so;
                    $t_selisih += (float) $key->n_selisih;
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    "id" => "#",
                    "i_material" => "Total Per Page",
                    "n_saldo_awal" => formatRoundOrInt($t_saldo_awal, 2),
                    "n_masuk_warping" => formatRoundOrInt($t_masuk_warping, 2),
                    "n_masuk_knitting" => formatRoundOrInt($t_masuk_knitting, 2),
                    "n_masuk_makloon" => formatRoundOrInt($t_masuk_makloon, 2),
                    "n_masuk_pembelian" => formatRoundOrInt($t_masuk_pembelian, 2),
                    "n_total_masuk" => formatRoundOrInt($t_total_masuk, 2),
                    "n_keluar_warping" => formatRoundOrInt($t_keluar_warping, 2),
                    "n_keluar_knitting" => formatRoundOrInt($t_keluar_knitting, 2),
                    "n_keluar_makloon" => formatRoundOrInt($t_keluar_makloon, 2),
                    "n_saldo_akhir" => formatRoundOrInt($t_saldo_akhir, 2),
                    "n_so" => formatRoundOrInt($t_so, 2),
                    "n_selisih" => formatRoundOrInt($t_selisih, 2),
                ];

                $extra_row[] = [
                    "id" => "#",
                    "i_material" => "Grand Total",
                    "n_saldo_awal" => formatRoundOrInt($g_saldo_awal, 2),
                    "n_masuk_warping" => formatRoundOrInt($g_masuk_warping),
                    "n_masuk_knitting" => formatRoundOrInt($g_masuk_knitting),
                    "n_masuk_makloon" => formatRoundOrInt($g_masuk_makloon),
                    "n_masuk_pembelian" => formatRoundOrInt($g_masuk_pembelian),
                    "n_total_masuk" => formatRoundOrInt($g_total_masuk),
                    "n_keluar_warping" => formatRoundOrInt($g_keluar_warping),
                    "n_keluar_knitting" => formatRoundOrInt($g_keluar_knitting),
                    "n_keluar_makloon" => formatRoundOrInt($g_keluar_makloon),
                    "n_saldo_akhir" => formatRoundOrInt($g_saldo_akhir, 2),
                    "n_so" => formatRoundOrInt($g_so, 2),
                    "n_selisih" => formatRoundOrInt($g_selisih, 2),
                ];

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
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
                'd_from' => $d_from,
                'd_to' => $d_to,
                'detail' => $detail
            ];
            return $this->load->view($this->global['folder'] . '/vform_print_exp_ikhp', $data);
        }


        $this->load->view($this->global['folder'] . '/vform_error');
    }

    public function kartu_stock()
    {
        $id_product_material_panel = $this->input->post('id_product_material_panel');
        $d_from = $this->input->post('d_from');
        $d_to = $this->input->post('d_to');
        $i_bagian = $this->input->post('i_bagian');
        $i_status = $this->input->post('i_status');

        /** kartu stok produk jadi & material */
        /** cek bagian apakah termasuk grup barang jadi? */
        $i_kode_group_barang = $this->mmaster->get_detail_bagian($i_bagian, 'i_kode_group_barang');
        if (in_array($i_kode_group_barang, ['GRB0003']) || $i_bagian == 'GDJD00') {
            $title = 'Kartu Stock Gudang Jadi';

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

            $query = $this->mmaster->get_product($id_product_material_panel);
            $product = $query->row();

            $query = $this->mmaster->get_kartu_stock($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $i_bagian, $i_status, $id_product_material_panel);
            $detail = $query->result();

            $ibagian = $this->db->query("SELECT f_pusat FROM tr_bagian WHERE i_bagian = '$i_bagian' AND i_type = '04' AND id_company = $this->id_company", FALSE);

            $data = [
                'title' => $title,
                'd_from' => $d_from,
                'd_to' => $d_to,
                'lokasi' => $lokasi,
                'product' => $product,
                'detail' => $detail,
                'f_pusat' => ($ibagian->num_rows() > 0) ? $ibagian->row()->f_pusat : '',
            ];
        }

        /** kartu stock material */
        if (in_array($i_kode_group_barang, ['GRB0001', 'GRB0004', 'GRB0005', 'GRB0006'])) {
            $title = 'Kartu Stock Material';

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

            $query = $this->mmaster->get_material($id_material = $id_product_material_panel);
            $product = $query->row();

            $query = $this->mmaster->get_kartu_stock_material($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $i_bagian, $i_status, $id_product_material_panel);
            $detail = $query->result();

            $ibagian = $this->db->query("SELECT f_pusat FROM tr_bagian WHERE i_bagian = '$i_bagian' AND i_type = '04' AND id_company = $this->id_company", FALSE);

            $data = [
                'title' => $title,
                'd_from' => $d_from,
                'd_to' => $d_to,
                'lokasi' => $lokasi,
                'product' => $product,
                'detail' => $detail,
                'f_pusat' => ($ibagian->num_rows() > 0) ? $ibagian->row()->f_pusat : '',
            ];
        }

        /** kartu stock material tekstil */
        /** kartu stock material */
        if (in_array($i_kode_group_barang, ['GRB0008'])) {
            $title = 'Kartu Stock Material Tekstil';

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

            $query = $this->mmaster->get_material($id_material = $id_product_material_panel);
            $product = $query->row();

            $query = $this->mmaster->get_kartu_stock_material_tekstil($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $i_bagian, $i_status, $id_product_material_panel);
            $detail = $query->result();

            $ibagian = $this->db->query("SELECT f_pusat FROM tr_bagian WHERE i_bagian = '$i_bagian' AND i_type = '04' AND id_company = $this->id_company", FALSE);

            $data = [
                'title' => $title,
                'd_from' => $d_from,
                'd_to' => $d_to,
                'lokasi' => $lokasi,
                'product' => $product,
                'detail' => $detail,
                'f_pusat' => ($ibagian->num_rows() > 0) ? $ibagian->row()->f_pusat : '',
            ];
        }

        echo json_encode($data, JSON_PRETTY_PRINT);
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

        $query = $this->mmaster->get_material($id_product_material_panel);
        $product = $query->row();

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

    public function export_kartu_stock()
    {
        $id_product_material_panel = $this->input->post('id_product_material_panel');
        $d_from = $this->input->post('d_from');
        $d_to = $this->input->post('d_to');
        $i_bagian = $this->input->post('i_bagian');
        $i_type = $this->input->post('i_type');
        $i_supplier = $this->input->post('i_supplier');
        $i_status = $this->input->post('i_status');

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


        if (in_array($i_type, [$this->GUDANG_BAHAN_BAKU, $this->GUDANG_ACC_JAHIT, $this->GUDANG_ACC_PACKING, $this->GUDANG_BENANG])) {
            $query = $this->mmaster->get_type_name($i_type);
            $type_name = $query;

            $query = $this->mmaster->get_material($id_product_material_panel);
            $material = $query->row();

            $query = $this->mmaster->get_kartu_stock_external($i_supplier, $d_from, $d_to, $id_product_material_panel, $i_type);
            $detail = $query;

            $nama_file = $this->_gudang_material_external_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $type_name, $material, $detail, $i_bagian, $i_type, $i_supplier);
        }

        /** kartu stok produk jadi & material */
        /** cek bagian apakah termasuk grup barang jadi? */
        $i_kode_group_barang = $this->mmaster->get_detail_bagian($i_bagian, 'i_kode_group_barang');
        if (in_array($i_kode_group_barang, ['GRB0003']) || $i_bagian == 'GDJD00') {
            $title = 'Kartu Stock Gudang Jadi';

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

            $query = $this->mmaster->get_product($id_product_material_panel);
            $product = $query->row();

            $query = $this->mmaster->get_kartu_stock($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $i_bagian, $i_status, $id_product_material_panel);
            $detail = $query;

            $ibagian = $this->db->query("SELECT f_pusat FROM tr_bagian WHERE i_bagian = '$i_bagian' AND i_type = '04' AND id_company = $this->id_company", FALSE);

            $f_pusat = ($ibagian->num_rows() > 0) ? $ibagian->row()->f_pusat : '';

            $nama_file = $this->_gudang_jadi_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $f_pusat, $i_bagian);
        }

        /** kartu stock material */
        if (in_array($i_kode_group_barang, ['GRB0001', 'GRB0004', 'GRB0005', 'GRB0006', 'GRB0008'])) {
            $title = 'Kartu Stock Material';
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

            $query = $this->mmaster->get_material($id_material = $id_product_material_panel);
            $product = $query->row();

            if ($i_kode_group_barang == 'GRB0008') {
                $query = $this->mmaster->get_kartu_stock_material_tekstil($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $i_bagian, $i_status, $id_product_material_panel);
                $detail = $query;
            } else {
                $query = $this->mmaster->get_kartu_stock_material($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $i_bagian, $i_status, $id_product_material_panel);
                $detail = $query;
            }


            $ibagian = $this->db->query("SELECT f_pusat FROM tr_bagian WHERE i_bagian = '$i_bagian' AND i_type = '04' AND id_company = $this->id_company", FALSE);

            $f_pusat = ($ibagian->num_rows() > 0) ? $ibagian->row()->f_pusat : '';

            $nama_file = $this->_gudang_material_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $f_pusat, $i_bagian);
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

    public function _gudang_jadi_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $f_pusat, $i_bagian)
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
        $product_name = "$product->i_product_base - $product->e_product_basename [$product->e_color_name]";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK GUDANG JADI KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Masuk\nGrade B",
            "Keluar\nBagus",
            "Keluar\nGrade B",
            "Git\nPenjualan",
            "Git\nInternal",
            "Saldo\nBagus",
            "Saldo\nGrade B",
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
        $q_saldo_akhir_gradeb = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;
                if ((count($detail->result()) - 1) == $key) {
                    $q_saldo_akhir = $row->n_saldo_bagus;
                    $q_saldo_akhir_gradeb = $row->n_saldo_gradeb;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_masuk_gradeb,
                    $row->n_keluar_bagus,
                    $row->n_keluar_gradeb,
                    $row->n_git_penjualan,
                    $row->n_git_internal,
                    $row->n_saldo_bagus,
                    $row->n_saldo_gradeb,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 9, ''), $q_saldo_akhir, $q_saldo_akhir_gradeb];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[9] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Gudang_Jadi_Kode_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function _gudang_material_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $lokasi, $product, $detail, $f_pusat, $i_bagian)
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
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK GUDANG MATERIAL KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor\nDokumen",
            "Nomor\nReferensi",
            "Keterangan",
            "Masuk\nBagus",
            "Keluar\nBagus",
            "Git\nPenjualan",
            "Git\nInternal",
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


        $t_saldo_akhir = 0;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $key => $row) {
                $no++;
                if ((count($detail->result()) - 1) == $key) {
                    $t_saldo_akhir = $row->n_saldo_bagus;
                }
                $isi = [
                    $row->d_document,
                    $row->i_document,
                    $row->i_document_referensi,
                    $row->e_remark,
                    $row->n_masuk_bagus,
                    $row->n_keluar_bagus,
                    $row->n_git_penjualan,
                    $row->n_git_internal,
                    $row->n_saldo_bagus,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;

                if ($key == (count($detail->result()) - 1)) {
                    $isu = ['Saldo Akhir', ...array_fill(0, 7, ''), $t_saldo_akhir];

                    for ($i = 0; $i < count($isu); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[7] . $j);
                    $j++;
                }
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        } else {
            $ada_data = false;
        }

        $nama_file = "Mutasi_Kartu_Stok_Gudang_Material_Kode_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    public function download_template()
    {
        $e_mutasi_periode = $this->input->get('e_mutasi_periode');
        $i_bagian = $this->input->get('i_bagian');
        $id_laporan = $this->input->get('id_laporan');
        $title = $this->input->get('title');

        switch ($id_laporan) {
            case 'exp_gudang_jadi':
                $this->excel_exp_gudang_jadi();
                break;

            case 'exp_gudang_material':
                $this->excel_exp_gudang_material($i_bagian);
                break;

            case 'exp_gudang_benang':
                $this->excel_exp_gudang_benang($i_bagian);
                break;

            default:
                break;
        }
    }

    public function upload_template()
    {
        $e_mutasi_periode = $this->input->post('e_mutasi_periode');
        $e_mutasi_periode = str_replace("-", "", $e_mutasi_periode);
        $i_bagian = $this->input->post('i_bagian');
        $id_laporan = $this->input->post('id_laporan');
        $i_bagian = $this->input->post('i_bagian');
        $config = array(
            'upload_path'   => "./import/fcproduksi/",
            'allowed_types' => "xls",
            'file_name'     => "UPLOAD_FILE_MUTASI_STOK.xls",
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("file")) {
            echo 'error';
            return;
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        switch ($id_laporan) {
            case 'exp_gudang_jadi':
                $response = $this->import_exp_gudang_jadi($config, $response, $i_bagian, $e_mutasi_periode);
                break;

            case 'exp_gudang_material':
                $response = $this->import_exp_gudang_material($config, $response, $i_bagian, $e_mutasi_periode);
                break;

            case 'exp_gudang_benang':
                $response = $this->import_exp_gudang_benang($config, $response, $i_bagian, $e_mutasi_periode);
                break;

            default:
                break;
        }

        echo json_encode($response);
    }

    private function excel_exp_gudang_jadi()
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

        $writer = new Xls($spreadsheet);
        $nama_file = "Template_import_mutasi_stok_produk.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    private function excel_exp_gudang_material($i_bagian)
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

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Material')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Material')
            ->setCellValue('E1', 'Group Barang')
            ->setCellValue('F1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_material($this->id_company, $i_bagian);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_material)
                ->setCellValue("C$row", $_row->i_material)
                ->setCellValue("D$row", $_row->e_material_name)
                ->setCellValue("E$row", $_row->e_nama_group_barang)
                ->setCellValue("F$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:F$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("F2:F$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("F2:F$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $writer = new Xls($spreadsheet);
        $nama_file = "Template_import_mutasi_stok_material.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    private function excel_exp_gudang_benang($i_bagian)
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
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Material')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Material')
            ->setCellValue('E1', 'Group Barang')
            ->setCellValue('F1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_material($this->id_company, $i_bagian, 'GRB0008');
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_material)
                ->setCellValue("C$row", $_row->i_material)
                ->setCellValue("D$row", $_row->e_material_name)
                ->setCellValue("E$row", $_row->e_nama_group_barang)
                ->setCellValue("F$row", "");

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:F$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("F2:F$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("F2:F$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $writer = new Xls($spreadsheet);
        $nama_file = "Template_import_mutasi_stok_benang.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }


    private function import_exp_gudang_jadi($config, $response, $i_bagian, $e_mutasi_periode)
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
            if ($n_saldo_awal == '' or $n_saldo_awal == null) {
                continue;
            }

            $item = [
                'id_product' => $id_product,
                'i_product_base' => $i_product_base,
                'n_saldo_awal' => $n_saldo_awal
            ];

            $dataUpload[] = $item;
        }

        if (!empty($dataUpload)) {
            $this->db->trans_begin();
            $this->mmaster->update_exp_gudang_jadi($dataUpload, $this->id_company, $i_bagian, $e_mutasi_periode);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Mutasi Stok Gudang, Company:' . $this->id_company . ', Bagian:' . $i_bagian, ', periode:', $e_mutasi_periode);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
            }
        }

        return $response;
    }

    private function import_exp_gudang_material($config, $response, $i_bagian, $e_mutasi_periode)
    {
        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('A');

        $dataUpload = [];
        for ($n = 2; $n <= $hrow; $n++) {
            $id_material = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
            $i_material = $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue();
            $n_saldo_awal = $spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue();
            if ($n_saldo_awal == '' or $n_saldo_awal == NULL) {
                continue;
            }

            $item = [
                'id_material' => $id_material,
                'i_material' => $i_material,
                'n_saldo_awal' => $n_saldo_awal
            ];

            $dataUpload[] = $item;
        }

        if (!empty($dataUpload)) {
            $this->db->trans_begin();
            $this->mmaster->update_exp_gudang_material($dataUpload, $this->id_company, $i_bagian, $e_mutasi_periode);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Mutasi Stok Material, Company:' . $this->id_company . ', Bagian:' . $i_bagian, ', periode:', $e_mutasi_periode);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
            }
        }

        return $response;
    }

    private function import_exp_gudang_benang($config, $response, $i_bagian, $e_mutasi_periode)
    {
        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('A');

        $dataUpload = [];
        for ($n = 2; $n <= $hrow; $n++) {
            $id_material = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
            $i_material = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue());
            $n_saldo_awal = $spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue();
            if ($n_saldo_awal == '' or $n_saldo_awal == NULL) {
                continue;
            }

            $item = [
                'id_material' => $id_material,
                'i_material' => $i_material,
                'n_saldo_awal' => $n_saldo_awal
            ];

            $dataUpload[] = $item;
        }

        if (!empty($dataUpload)) {
            $this->db->trans_begin();
            $this->mmaster->update_exp_gudang_benang($dataUpload, $this->id_company, $i_bagian, $e_mutasi_periode);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Mutasi Stok Material, Company:' . $this->id_company . ', Bagian:' . $i_bagian, ', periode:', $e_mutasi_periode);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
            }
        }

        return $response;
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
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, true);
        $detail = [];
        if ($query->num_rows() > 0) {

            /*============================= transaksi gudang jadi ===============================*/
            $g_total_quantity = 0;
            foreach ($sql->result() as $row) {
                if (strtolower($row->jenis_transaksi) == 'masuk') {
                    $g_total_quantity += $row->n_quantity;
                } else {
                    $g_total_quantity -= $row->n_quantity;
                }
            }

            $no = 0;
            $t_total_quantity = 0;
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'id' => $no,
                    'jenis_transaksi' => $key->jenis_transaksi,
                    'e_bagian_name' => $key->e_bagian_name,
                    'i_document' => $key->i_document,
                    'd_document' => $key->d_document,
                    'i_referensi' => $key->i_referensi,
                    'e_remark' => $key->e_remark,
                    'bagian_tujuan' => $key->bagian_tujuan,
                    'e_jenis_name' => $key->e_jenis_name,
                    'i_product_base' => $key->i_product_base,
                    'e_product_basename' => $key->e_product_basename,
                    'e_color_name' => $key->e_color_name,
                    'e_size_name' => $key->e_size_name,
                    'e_remark_item' => $key->e_remark_item,
                    'n_quantity' => formatRoundOrInt($key->n_quantity, 2),
                    'e_satuan_name' => $key->e_satuan_name,
                );

                if (strtolower($key->jenis_transaksi) == 'masuk') {
                    $t_total_quantity += $key->n_quantity;
                } else {
                    $t_total_quantity -= $key->n_quantity;
                }
            }

            // total per page
            $extra_row = [];
            $extra_row[] = [
                "id" => "#",
                'jenis_transaksi' => 'Total Per Page',
                'e_bagian_name' => '',
                'i_document' => '',
                'd_document' => '',
                'i_referensi' => '',
                'e_remark' => '',
                'bagian_tujuan' => '',
                'e_jenis_name' => '',
                'i_product_base' => '',
                'e_product_basename' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'e_remark_item' => '',
                'n_quantity' => $t_total_quantity,
                'e_satuan_name' => '',
            ];

            $extra_row[] = [
                "id" => "#",
                'jenis_transaksi' => 'Grand Total',
                'e_bagian_name' => '',
                'i_document' => '',
                'd_document' => '',
                'i_referensi' => '',
                'e_remark' => '',
                'bagian_tujuan' => '',
                'e_jenis_name' => '',
                'i_product_base' => '',
                'e_product_basename' => '',
                'e_color_name' => '',
                'e_size_name' => '',
                'e_remark_item' => '',
                'n_quantity' => $g_total_quantity,
                'e_satuan_name' => '',
            ];

            // foreach ($extra_row as $row) {
            //     array_unshift($detail, $row);
            // }

        }
        $data = array(
            'total' => $sql->num_rows(),
            'totalNotFiltered' => $sql->num_rows(),
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }


    public function data_transaction_material()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $i_bagian = $this->input->get('i_bagian');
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
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, false);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_status, $laporan, true);
        $detail = [];
        $g_total_quantity = 0;
        if ($query->num_rows() > 0) {

            /*============================= transaksi gudang material ===============================*/
            foreach ($sql->result() as $row) {
                if (strtolower($row->jenis_transaksi) == 'masuk') {
                    $g_total_quantity += $row->n_quantity;
                } else {
                    $g_total_quantity -= $row->n_quantity;
                }
            }

            if (@$_GET['report_type'] != null && $_GET['report_type'] == 'product') {
                /** result as product */
                $no = 0;
                $t_total_quantity = 0;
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
                        'd_referensi' => $key->d_referensi,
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
                        'n_quantity' => formatRoundOrInt($key->n_quantity, 2),
                        'e_satuan_name' => $key->e_satuan_name,
                    );

                    if (strtolower($key->jenis_transaksi) == 'masuk') {
                        $t_total_quantity += $key->n_quantity;
                    } else {
                        $t_total_quantity -= $key->n_quantity;
                    }
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    "id" => "#",
                    'jenis_transaksi' => 'Total Per Page',
                    'e_bagian_name' => '',
                    'i_document' => '',
                    'd_document' => '',
                    'i_referensi' => '',
                    'd_referensi' => '',
                    'i_sj_supplier' => '',
                    'd_sj_supplier' => '',
                    'e_remark' => '',
                    'bagian_tujuan' => '',
                    'e_jenis_name' => '',
                    'i_product_base' => '',
                    'e_product_basename' => '',
                    'e_color_name' => '',
                    'e_size_name' => '',
                    'e_remark_item' => '',
                    'n_quantity' => $t_total_quantity,
                    'e_satuan_name' => '',
                ];

                $extra_row[] = [
                    "id" => "#",
                    'jenis_transaksi' => 'Grand Total',
                    'e_bagian_name' => '',
                    'i_document' => '',
                    'd_document' => '',
                    'i_referensi' => '',
                    'd_referensi' => '',
                    'i_sj_supplier' => '',
                    'd_sj_supplier' => '',
                    'e_remark' => '',
                    'bagian_tujuan' => '',
                    'e_jenis_name' => '',
                    'i_product_base' => '',
                    'e_product_basename' => '',
                    'e_color_name' => '',
                    'e_size_name' => '',
                    'e_remark_item' => '',
                    'n_quantity' => $g_total_quantity,
                    'e_satuan_name' => '',
                ];
            } else {
                /** result as material */
                $no = 0;
                $t_total_quantity = 0;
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
                        'd_referensi' => $key->d_referensi,
                        'i_sj_supplier' => $key->i_sj_supplier,
                        'd_sj_supplier' => $key->d_sj_supplier,
                        'e_remark' => $key->e_remark,
                        'bagian_tujuan' => $key->bagian_tujuan,
                        'e_jenis_name' => $key->e_jenis_name,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_remark_item' => $key->e_remark_item,
                        'n_quantity' => formatRoundOrInt($key->n_quantity, 2),
                        'e_satuan_name' => $key->e_satuan_name,
                    );

                    if (strtolower($key->jenis_transaksi) == 'masuk') {
                        $t_total_quantity += $key->n_quantity;
                    } else {
                        $t_total_quantity -= $key->n_quantity;
                    }
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    "id" => "#",
                    'jenis_transaksi' => 'Total Per Page',
                    'e_bagian_name' => '',
                    'i_document' => '',
                    'd_document' => '',
                    'i_referensi' => '',
                    'd_referensi' => '',
                    'i_sj_supplier' => '',
                    'd_sj_supplier' => '',
                    'e_remark' => '',
                    'bagian_tujuan' => '',
                    'e_jenis_name' => '',
                    'i_material' => '',
                    'e_material_name' => '',
                    'e_remark_item' => '',
                    'n_quantity' => $t_total_quantity,
                    'e_satuan_name' => '',
                ];

                $extra_row[] = [
                    "id" => "#",
                    'jenis_transaksi' => 'Grand Total',
                    'e_bagian_name' => '',
                    'i_document' => '',
                    'd_document' => '',
                    'i_referensi' => '',
                    'd_referensi' => '',
                    'i_sj_supplier' => '',
                    'd_sj_supplier' => '',
                    'e_remark' => '',
                    'bagian_tujuan' => '',
                    'e_jenis_name' => '',
                    'i_material' => '',
                    'e_material_name' => '',
                    'e_remark_item' => '',
                    'n_quantity' => $g_total_quantity,
                    'e_satuan_name' => '',
                ];
            }
        }
        $data = array(
            'total' => $sql->num_rows(),
            'totalNotFiltered' => $sql->num_rows(),
            "rows" => $detail,
            "g_total_qty" => $g_total_quantity
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function exp_surat_jalan_view()
    {
        $id = $this->input->post('id');

        $response = [
            'data' => [],
            'status' => false,
            'message' => 'Unknown Error'
        ];

        if ((int) $id > 0) {
            $query = $this->mmaster->exp_surat_jalan_view($id);
            $response['data'] = $query->result();
            $response['status'] = true;
            $response['message'] = 'Success';
        }

        // mode download
        if ($this->input->get('id') != null && (int) @$this->input->get('export') == 1) {
            $get_id = $this->input->get('id');
            return $this->exp_surat_jalan_download($get_id);
        }

        echo json_encode($response);
    }

    private function exp_surat_jalan_download($id)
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

        $sharedStyleHeader = new Style();
        $sharedStyleHeader->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => TRUE,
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
        foreach (range('A', 'J') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'NO')
            ->setCellValue('B1', 'NO SJ')
            ->setCellValue('C1', 'KODE LANG')
            ->setCellValue('D1', 'CUSTOMER')
            ->setCellValue('E1', 'AREA')
            ->setCellValue('F1', 'KOTA')
            ->setCellValue('G1', 'KODE BARANG')
            ->setCellValue('H1', 'NAMA BARANG')
            ->setCellValue('I1', 'MOTIF/WARNA')
            ->setCellValue('J1', 'QTY');
        $spreadsheet->getActiveSheet()
            ->duplicateStyle($sharedStyleHeader, "A1:J1");

        $index = 0;
        $row = 2;

        $title_i_document = '';

        $query = $this->mmaster->exp_surat_jalan_view($id);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index + 1)
                ->setCellValue("B$row", $_row->i_document)
                ->setCellValue("C$row", $_row->i_customer)
                ->setCellValue("D$row", $_row->e_customer_name)
                ->setCellValue("E$row", $_row->i_area . ' - ' . $_row->e_area)
                ->setCellValue("F$row", $_row->e_city_name)
                ->setCellValue("G$row", $_row->i_product_base)
                ->setCellValue("H$row", $_row->e_product_basename)
                ->setCellValue("I$row", $_row->e_color_name)
                ->setCellValue("J$row", $_row->n_quantity);

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:J$row");

            $index++;
            $row++;

            if ($title_i_document == '') {
                $title_i_document = $_row->i_document;
            }
        }

        $spreadsheet->getActiveSheet()->mergeCells("A$row:I$row");
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$row", "TOTAL");
        $rown = (int) $row - 1;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("J$row", "=sum(J2:J$rown)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyleHeader, "A$row:J$row");

        $writer = new Xls($spreadsheet);
        $nama_file = "Surat_jalan_$title_i_document.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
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

    public function get_list_bagian_konsinyasi()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all bagian */
        $all_bagian = [];
        $query = $this->mmaster->get_bagian_konsinyasi($q);
        foreach ($query->result() as $row) {
            $all_bagian[] = [
                'id' => $row->id,
                'text' => $row->e_bagian_name,
                'name' => $row->e_type_name
            ];
        }

        $all_bagian[] = [
            'id' => '00',
            'text' => 'SEMUA GUDANG KONSINYASI',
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

    public function hitung_hpp()
    {
        $response = array(
            'status' => false,
            'message' => 'Terjadi Kesalahan!',
            "data" => [],
        );

        /* params */
        $i_periode = $this->input->post('i_periode');
        if ($i_periode != null) {
            $this->mmaster->hitung_hpp($i_periode);
            $response['status'] = true;
            $response['message'] = 'Berhasil Hitung HPP';
            $response['data'] = $this->db->affected_rows() . ' Data berhasil update!';
        }

        echo json_encode($response, JSON_PRETTY_PRINT);
    }

    public function hitungMutasiHPP()
    {
        $response = array(
            'status' => false,
            'message' => 'Terjadi Kesalahan!',
            "data" => [],
        );

        $periode = $this->input->post('periode');

        if ($periode != null) {
            $this->mmaster->hitungMutasiHPP($periode);
            $response['status'] = true;
            $response['message'] = 'Hitung Mutasi HPP Berhasil!';
            $response['data'] = $this->db->affected_rows() . ' Data berhasil update!';
        }

        echo json_encode($response, JSON_PRETTY_PRINT);
    }

    public function get_list_bagian_gudang()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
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

        if (@$all_bagian['id']['GDJD00'] == null) {
            $all_bagian[] = [
                'id' => 'GDJD00',
                'text' => 'GUDANG JADI (ALL)',
                'name' => 'GUDANG JADI'
            ];
        }

        usort($all_bagian, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

        if (count($all_bagian) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_bagian;
        }

        echo json_encode($response);
    }

    /** gabungan dari 3 method yg dibungkus oleh 1 method
     * exp_gudang_jadi, exp_gudang_material, exp_gudang_benang
     */
    private function reformat_parameter_gudang($laporan, $i_bagian, $return_name = 'laporan')
    {
        $i_type = $this->mmaster->get_detail_bagian($i_bagian, 'i_type');
        /** jenis gudang jadi all -> override */
        if ($i_bagian == 'GDJD00') {
            $i_type = $this->GUDANG_JADI;
        }
        $title = $return_name;

        switch ($i_type) {
            case $this->GUDANG_ACC_JAHIT:
            case $this->GUDANG_ACC_PACKING:
            case $this->GUDANG_BAHAN_BAKU:
            case $this->GUDANG_SPAREPART:
            case $this->GUDANG_PERLENGKAPAN: {
                    $laporan = 'exp_gudang_material';
                    $title = 'Laporan Mutasi Gudang Material';
                    break;
                }

            case $this->GUDANG_JADI: {
                    $laporan = 'exp_gudang_jadi';
                    $title = 'Laporan Mutasi Gudang Jadi';
                    break;
                }

            case $this->GUDANG_BENANG: {
                    $laporan = 'exp_gudang_benang';
                    $title = 'Laporan Mutasi Gudang Benang';
                    break;
                }

            default:
                break;
        }

        if ($return_name == 'laporan') {
            return $laporan;
        }

        if ($return_name == 'title') {
            return $title;
        }

        return $return_name;
    }

    public function _gudang_material_external_export_kartu_stock($spreadsheet, $param_excel, $d_from, $d_to, $type_name, $material, $detail, $i_bagian, $i_type, $i_supplier)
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
        $material_name = "$material->i_material - $material->e_material_name";
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK GUDANG MATERIAL $type_name EXTERNAL KODE : $material_name")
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

        $nama_file = "Mutasi_Kartu_Stok_Gudang_Material_" . $type_name . "_External_" . $material_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }
}
/* End of file Cform.php */