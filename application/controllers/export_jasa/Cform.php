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
    public $i_menu = '21208';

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
        $this->load->view('_template_filter_export_jasa', $data);
        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    public function export_laporan()
    {
        ini_set('memory_limit', -1);
        set_time_limit(300);

        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $id_supplier = $this->input->post('id_supplier');
        $i_type = $this->input->post('i_type');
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
        if ($laporan == 'exp_om_detail') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN BUKU ORDER MAKLOON DETAIL")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);

            $header = [
                'No',
                'Pelanggan',
                'Gudang',
                'Gudang Cabang',
                'No SJTB',
                'Tgl SJTB',
                'No OM',
                'Tgl OM',
                'No SJ',
                'Tgl SJ',
                'No Nota',
                'Tgl Nota',
                'Kode',
                'Nama Barang/Jasa',
                'Nama Motif',
                'Size',
                'QTY Pesanan',
                'QTY Realisasi',
                'QTY Retur',
                'QTY Sisa',
                'Persen',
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
                        $row->e_customer_name,
                        $row->e_bagian_pembuat,
                        $row->e_bagian_penerima,
                        $row->i_document,
                        $row->d_document,
                        $row->i_referensi_om,
                        $row->d_referensi_om,
                        $row->i_sj,
                        $row->d_sj,
                        $row->i_nota,
                        $row->d_nota,
                        $row->i_product_jasa,
                        $row->e_product_jasa_name,
                        $row->e_color_name,
                        $row->e_size_name,
                        $row->n_quantity,
                        $row->n_realisasi,
                        $row->n_retur,
                        $row->n_sisa,
                        $row->p_realisasi,
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "Grand Total");
                $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[15] . $j);
                for ($a = 16; $a <= 19; $a++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . $j, "=SUM(" . $abjad[$a] . $x . ":" . $abjad[$a] . ($j - 1) . ")");
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[16] . $x . ":" . $abjad[19] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            } else {
                $ada_data = false;
            }

            $nama_file = "Buku_Order_Makloon_Detail_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_transaction_sj_detail') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRANSAKSI SJ DETAIL")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);

            $header = [
                'No',
                'Gudang',
                'Gudang Cabang',
                'No SJ',
                'Tgl SJ',
                'No Faktur',
                'Tgl Faktur',
                'No OM',
                'Pelanggan',
                'Kode',
                'Nama Barang',
                'Motif',
                'Ukuran',
                'Keterangan (Header)',
                'Keterangan (Detail)',
                'QTY',
                'Satuan',
                'Entry Date',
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
                        $row->bagian_name,
                        $row->bagian_tujuan,
                        $row->i_document,
                        $row->d_document,
                        $row->i_faktur,
                        $row->d_faktur,
                        $row->i_referensi_om,
                        $row->e_customer_name,
                        $row->i_product_jasa,
                        $row->e_product_jasa_name,
                        $row->e_color_name,
                        $row->e_size_name,
                        $row->e_remark,
                        $row->e_remark_item,
                        $row->n_quantity,
                        $row->e_satuan_name,
                        $row->d_entry,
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

            $nama_file = "Transaksi_SJ_Detail" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_transaction_stb_kirim_detail') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRANSAKSI STB KIRIM DETAIL")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);

            $header = [
                'No',
                'Gudang Kirim',
                'Gudang Terima',
                'No STB',
                'No OM',
                'Tgl STB',
                'Tgl STB Terima',
                'Kode',
                'Nama Barang',
                'Motif',
                'Ukuran',
                'QTY Kirim',
                'Satuan',
                'Keterangan',
                'Tgl Buat Dokumen',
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
                        $row->bagian_name,
                        $row->bagian_tujuan,
                        $row->i_document,
                        $row->i_referensi_om,
                        $row->d_document,
                        $row->d_document,
                        $row->i_product_jasa,
                        $row->e_product_jasa_name,
                        $row->e_color_name,
                        $row->e_size_name,
                        $row->n_quantity,
                        $row->e_satuan_name,
                        $row->e_remark,
                        $row->d_entry,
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

            $nama_file = "Transaksi_STB_Kirim_Detail" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_transaction_stb_terima_detail') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRANSAKSI STB TERIMA DETAIL")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);

            $header = [
                'No',
                'Gudang Terima',
                'Gudang Kirim',
                'No STB',
                'No OM',
                'Tgl STB',
                'Tgl STB Terima',
                'Kode',
                'Nama Barang',
                'Motif',
                'Ukuran',
                'QTY',
                'Satuan',
                'Keterangan',
                'Tgl Buat'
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
                        $row->bagian_name,
                        $row->bagian_tujuan,
                        $row->i_document,
                        $row->i_referensi_om,
                        $row->d_document,
                        $row->d_document,
                        $row->i_product_jasa,
                        $row->e_product_jasa_name,
                        $row->e_color_name,
                        $row->e_size_name,
                        $row->n_quantity,
                        $row->e_satuan_name,
                        $row->e_remark,
                        $row->d_entry,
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

            $nama_file = "Transaksi_STB_Terima_Detail" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_transaction_ganda_campuran') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN TRANSAKSI SJTB/STB/SJ/SJ Hasil Jasa")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);

            $header = [
                'No',
                'Jenis Transaksi',
                'IN/OUT',
                'Gudang Kirim',
                'No SJ',
                'Tgl SJ',
                'No OM',
                'No Referensi',
                'Supplier',
                'Keterangan',
                'Nama Langganan',
                'Gudang Terima',
                'Kode Brg',
                'Nama Barang',
                'Motif',
                'Ukuran',
                'Keterangan (Item)',
                'QTY',
                'Satuan'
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
                        $row->in_out,
                        $row->bagian_name,
                        $row->i_document,
                        $row->d_document,
                        $row->i_referensi_om,
                        $row->i_referensi_sj,
                        $row->nama_supplier,
                        $row->e_remark,
                        $row->e_customer_name,
                        $row->bagian_tujuan,
                        $row->i_product_jasa,
                        $row->e_product_jasa_name,
                        $row->e_color_name,
                        $row->e_size_name,
                        $row->e_remark_item,
                        $row->n_quantity,
                        $row->e_satuan_name,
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

            $nama_file = "Transaksi_SJTB_STB_SJ_SJ_Hasil_Jasa" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_omset_pergudang') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OMSET PER GUDANG")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);
            $headerr = [
                'No',
                'Nama Gudang Jasa',
                'Qty (pcs)',
                '',
                'Omset Exclude/DPP (Rp)',
                '',
                'Omset Include/Netto (Rp)',
                ''
            ];

            $header = [
                '',
                '',
                'DO/SJ',
                'Nota',
                'DO/SJ',
                'Nota',
                'DO/SJ',
                'Nota'
            ];

            $g = 4;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $g, $headerr[$i]);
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
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $g . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $g . ":" . $abjad[0] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $g . ":" . $abjad[1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[2] . $g . ":" . $abjad[3] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[4] . $g . ":" . $abjad[5] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[6] . $g . ":" . $abjad[7] . $g);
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
                        $row->e_bagian_name,
                        $row->n_qty_sj,
                        $row->n_qty_nota,
                        $row->v_dpp_sj,
                        $row->v_dpp_nota,
                        $row->v_netto_sj,
                        $row->v_netto_nota
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "Grand Total");
                $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[1] . $j);
                for ($a = 2; $a <= 7; $a++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . $j, "=SUM(" . $abjad[$a] . $x . ":" . $abjad[$a] . ($j - 1) . ")");
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[2] . $x . ":" . $abjad[3] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
                $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[7] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            $nama_file = "Omset_Pergudang_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_omset_perpelanggan') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OMSET PER PELANGGAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);
            $headerr = [
                'No',
                'Nama Pelanggan',
                'Qty (pcs)',
                '',
                '',
                'Omset Exclude/DPP (Rp)',
                '',
                '',
                'Omset Include/Netto (Rp)',
                '',
                '',
            ];

            $header = [
                '',
                '',
                'Bahan Baku Masuk',
                'DO/SJ',
                'Nota',
                'Bahan Baku Masuk',
                'DO/SJ',
                'Nota',
                'Bahan Baku Masuk',
                'DO/SJ',
                'Nota',
            ];

            $g = 4;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $g, $headerr[$i]);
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
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $g . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $g . ":" . $abjad[0] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $g . ":" . $abjad[1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[2] . $g . ":" . $abjad[4] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $g . ":" . $abjad[7] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[8] . $g . ":" . $abjad[10] . $g);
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
                        $row->e_customer_name,
                        $row->n_qty_spj,
                        $row->n_qty_sj,
                        $row->n_qty_nota,
                        $row->v_dpp_spj,
                        $row->v_dpp_sj,
                        $row->v_dpp_nett,
                        $row->v_netto_spj,
                        $row->v_netto_sj,
                        $row->v_netto_nota,
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "Grand Total");
                $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[1] . $j);
                for ($a = 2; $a <= 10; $a++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . $j, "=SUM(" . $abjad[$a] . $x . ":" . $abjad[$a] . ($j - 1) . ")");
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[2] . $x . ":" . $abjad[4] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
                $spreadsheet->getActiveSheet()->getStyle($abjad[5] . $x . ":" . $abjad[10] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            $nama_file = "Omset_Perpelanggan" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_omset_pergudang_perpelanggan') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OMSET PER GUDANG PER PELANGGAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);
            $headerr = [
                'No',
                'Nama Gudang Jasa',
                'Nama Pelanggan',
                'Qty (pcs)',
                '',
                'Omset Exclude/DPP (Rp)',
                '',
                'Omset Include/Netto (Rp)',
                ''
            ];

            $header = [
                '',
                '',
                '',
                'DO/SJ',
                'Nota',
                'DO/SJ',
                'Nota',
                'DO/SJ',
                'Nota'
            ];

            $g = 4;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $g, $headerr[$i]);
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
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $g . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $g . ":" . $abjad[0] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $g . ":" . $abjad[1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[2] . $g . ":" . $abjad[2] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[3] . $g . ":" . $abjad[4] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $g . ":" . $abjad[6] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[7] . $g . ":" . $abjad[8] . $g);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $bagian = '';
            if ($query->num_rows() > 0) {
                $g_total_qty_sj = 0;
                $g_total_qty_nota = 0;
                $g_total_dpp_sj = 0;
                $g_total_dpp_nota = 0;
                $g_total_netto_sj = 0;
                $g_total_netto_nota = 0;
                foreach ($query->result() as $key) {
                    $g_total_qty_sj += (float) $key->n_qty_sj;
                    $g_total_qty_nota += (float) $key->n_qty_nota;
                    $g_total_dpp_sj += (float) $key->v_dpp_sj;
                    $g_total_dpp_nota += (float) $key->v_dpp_nota;
                    $g_total_netto_sj += (float) $key->v_netto_sj;
                    $g_total_netto_nota += (float) $key->v_netto_nota;
                }
                $s_total_qty_sj = 0;
                $s_total_qty_nota = 0;
                $s_total_dpp_sj = 0;
                $s_total_dpp_nota = 0;
                $s_total_netto_sj = 0;
                $s_total_netto_nota = 0;
                foreach ($query->result() as $row) {
                    $no++;

                    if ($bagian != $row->e_bagian_name && $bagian != '') {
                        $no = 1;
                        $isu = [
                            'Sub Total ' . $bagian,
                            '',
                            '',
                            $s_total_qty_sj,
                            $s_total_qty_nota,
                            $s_total_dpp_sj,
                            $s_total_dpp_nota,
                            $s_total_netto_sj,
                            $s_total_netto_nota,
                        ];
                        for ($i = 0; $i < count($isu); $i++) {
                            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        }
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[2] . $j);
                        $j++;
                        $s_total_qty_sj = 0;
                        $s_total_qty_nota = 0;
                        $s_total_dpp_sj = 0;
                        $s_total_dpp_nota = 0;
                        $s_total_netto_sj = 0;
                        $s_total_netto_nota = 0;
                    }
                    $bagian = $row->e_bagian_name;
                    $s_total_qty_sj += (float) $row->n_qty_sj;
                    $s_total_qty_nota += (float) $row->n_qty_nota;
                    $s_total_dpp_sj += (float) $row->v_dpp_sj;
                    $s_total_dpp_nota += (float) $row->v_dpp_nota;
                    $s_total_netto_sj += (float) $row->v_netto_sj;
                    $s_total_netto_nota += (float) $row->v_netto_nota;

                    $isi = [
                        $no,
                        $row->e_bagian_name,
                        $row->e_customer_name,
                        $row->n_qty_sj,
                        $row->n_qty_nota,
                        $row->v_dpp_sj,
                        $row->v_dpp_nota,
                        $row->v_netto_sj,
                        $row->v_netto_nota
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
                /* for($a = 2; $a <= 7; $a++) {
                } */
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "Grand Total");
                $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[2] . $j);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[3] . $j, $g_total_qty_sj);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[4] . $j, $g_total_qty_nota);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $g_total_dpp_sj);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[6] . $j, $g_total_dpp_nota);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[7] . $j, $g_total_netto_sj);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[8] . $j, $g_total_netto_nota);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $x . ":" . $abjad[4] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
                $spreadsheet->getActiveSheet()->getStyle($abjad[5] . $x . ":" . $abjad[8] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            $nama_file = "Omset_Pergudang_Perpelanggan_" . $i_bagian . '_' . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_mutasi_makloon') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI MAKLOON")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);
            $headerr = [
                'No',
                'Nama Supplier',
                'Nama Pelanggan',
                'Kode',
                'Nama Barang',
                'Warna',
                'Ukuran',
                'Saldo Awal',
                'Masuk',
                'Keluar',
                'Saldo Akhir',
                '',
                ''
            ];

            $header = [
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'Sawal (Bagus)',
                'Terima BBK (Bagus)',
                'Kirim Ke Supplier',
                'Sahir (Bagus)',
                'Stock Opname',
                'Selisih'
            ];

            $g = 4;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $g, $headerr[$i]);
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
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $g . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $g . ":" . $abjad[0] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $g . ":" . $abjad[1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[2] . $g . ":" . $abjad[2] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[3] . $g . ":" . $abjad[3] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[4] . $g . ":" . $abjad[4] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $g . ":" . $abjad[5] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[6] . $g . ":" . $abjad[6] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[10] . $g . ":" . $abjad[12] . $g);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $bagian = '';
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;

                    $isi = [
                        $no,
                        $row->e_supplier_name,
                        $row->e_company_name,
                        $row->i_product_jasa,
                        $row->e_product_jasa_name,
                        $row->e_color_name,
                        $row->e_size_name,
                        $row->n_saldo_awal,
                        $row->n_masuk_1,
                        $row->n_keluar_1,
                        $row->n_saldo_akhir,
                        $row->n_stockopname,
                        $row->n_selisih,
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
                /* for($a = 2; $a <= 7; $a++) {
                } */
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "Grand Total");
                $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                for ($a = 7; $a <= 12; $a++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . $j, "=SUM(" . $abjad[$a] . $x . ":" . $abjad[$a] . ($j - 1) . ")");
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[7] . $x . ":" . $abjad[12] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            } else {
                $ada_data = false;
            }

            $nama_file = "Laporan_Mutasi_Makloon_" . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_mutasi_internal') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI INTERNAL")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);
            $header1 = [
                'No',
                'Nama Gudang',
                'Nama Pelanggan',
                'Kode',
                'Nama Barang',
                'Warna',
                'Ukuran',
                'Saldo Awal',
                '',
                'Masuk',
                '',
                '',
                'Keluar',
                '',
                '',
                '',
                'Saldo Akhir',
                '',
                '',
                ''
            ];

            $header2 = [
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'Saldo Awal',
                'GIT Awal',
                'Terima dari Supplier',
                'Terima dari Gudang Lain',
                'Terima dari Makloon',
                'Kirim barang jadi ke Supplier',
                'Retur Bahan Baku ke Supplier',
                'Keluar ke Gudang Lain',
                'Kirim Bahan baku ke Makloon',
                'Saldo Akhir',
                'Stock Opname',
                'GIT',
                'Selisih'
            ];

            $g = 4;
            for ($i = 0; $i < count($header1); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $g, $header1[$i]);
            }

            $h = 5;
            for ($i = 0; $i < count($header2); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header2[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header1) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header2) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header2) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header2) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $g . ":" . $abjad[count($header2) - 1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $g . ":" . $abjad[0] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $g . ":" . $abjad[1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[2] . $g . ":" . $abjad[2] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[3] . $g . ":" . $abjad[3] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[4] . $g . ":" . $abjad[4] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $g . ":" . $abjad[5] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[6] . $g . ":" . $abjad[6] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[7] . $g . ":" . $abjad[8] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[9] . $g . ":" . $abjad[11] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[12] . $g . ":" . $abjad[15] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[16] . $g . ":" . $abjad[19] . $g);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header1) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header1) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $bagian = '';
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;

                    $isi = [
                        $no,
                        $row->e_bagian_name,
                        $row->e_company_name,
                        $row->i_product_jasa,
                        $row->e_product_jasa_name,
                        $row->e_color_name,
                        $row->e_size_name,
                        $row->n_saldo_awal,
                        $row->n_git_awal,
                        $row->n_masuk_1,
                        $row->n_masuk_2,
                        $row->n_masuk_3,
                        $row->n_keluar_1,
                        $row->n_keluar_2,
                        $row->n_keluar_3,
                        $row->n_keluar_4,
                        $row->n_saldo_akhir,
                        $row->n_stockopname,
                        $row->n_git,
                        $row->n_selisih,
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                    }
                    $j++;
                }

                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "Grand Total");
                $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[6] . $j);
                for ($a = 7; $a <= 19; $a++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . $j, "=SUM(" . $abjad[$a] . $x . ":" . $abjad[$a] . ($j - 1) . ")");
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[7] . $x . ":" . $abjad[19] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            } else {
                $ada_data = false;
            }

            $nama_file = "Laporan_Mutasi_Internal_" . $date_from . "_" . $date_to . ".xlsx";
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
        $date_to = formatYmd($this->input->get('date_to'));
        $id_supplier = $this->input->get('id_supplier');
        $i_type = $this->input->get('i_type');
        $i_bagian = $this->input->get('i_bagian');
        $laporan = $this->input->get('laporan');
        $check = $this->input->get('check');
        $filter_packing = $this->input->get('filter_packing[i_bagian]');
        $filter_cutting = $this->input->get('filter_cutting[i_bagian]');
        $title = replace_space($this->input->get('title'));

        $list_bagian_unit_jahit = $this->mmaster->list_bagian_unit_jahit;
        $list_bagian_unit_packing = $this->mmaster->list_bagian_unit_packing;
        $list_bagian_unit_cutting = $this->mmaster->list_bagian_unit_cutting;
        $list_bagian_unit_pengesetan = $this->mmaster->list_bagian_unit_pengesetan;

        $response =  array(
            'folder'    => $this->global['folder'],
            'laporan'   => $laporan,
            'title'     => $title,
            'd_from'    => $date_from,
            'd_to'      => $date_to,
            'i_bagian'  => $i_bagian,
            'id_supplier'  => $id_supplier,
            'i_type'  => $i_type,
            'check'     => $check,
            'filter_packing' => $filter_packing,
            'filter_cutting' => $filter_cutting,
            'list_bagian_unit_jahit' => $list_bagian_unit_jahit,
            'list_bagian_unit_packing' => $list_bagian_unit_packing,
            'list_bagian_unit_cutting' => $list_bagian_unit_cutting,
            'list_bagian_unit_pengesetan' => $list_bagian_unit_pengesetan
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
        $id_supplier = $this->input->get('id_supplier');
        $i_type = $this->input->get('i_type');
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

        $data   = [];
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, true, $filter_packing, $filter_cutting);

        $detail = [];
        if ($laporan == 'exp_om_detail') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $g_total_quantity = 0;
                $g_total_realisasi = 0;
                $g_total_retur = 0;
                $g_total_sisa = 0;
                foreach ($sql->result() as $key) {
                    $g_total_quantity += (float) $key->n_quantity;
                    $g_total_realisasi += (float) $key->n_realisasi;
                    $g_total_retur += (float) $key->n_retur;
                    $g_total_sisa += (float) $key->n_sisa;
                }
                $t_total_quantity = 0;
                $t_total_realisasi = 0;
                $t_total_retur = 0;
                $t_total_sisa = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'e_customer_name' => $key->e_customer_name,
                        'e_bagian_pembuat' => $key->e_bagian_pembuat,
                        'e_bagian_penerima' => $key->e_bagian_penerima,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_referensi_om' => $key->i_referensi_om,
                        'd_referensi_om' => $key->d_referensi_om,
                        'i_sj' => $key->i_sj,
                        'd_sj' => $key->d_sj,
                        'i_nota' => $key->i_nota,
                        'd_nota' => $key->d_nota,
                        'i_product_jasa' => $key->i_product_jasa,
                        'e_product_jasa_name' => $key->e_product_jasa_name,
                        'e_color_name' => $key->e_color_name,
                        'e_size_name' => $key->e_size_name,
                        'n_quantity' => formatRoundOrInt($key->n_quantity),
                        'n_realisasi' => formatRoundOrInt($key->n_realisasi),
                        'n_retur' => formatRoundOrInt($key->n_retur),
                        'n_sisa' => formatRoundOrInt($key->n_sisa),
                        'p_realisasi' => $key->p_realisasi . '%',
                    );

                    $t_total_quantity += (float) $key->n_quantity;
                    $t_total_realisasi += (float) $key->n_realisasi;
                    $t_total_retur += (float) $key->n_retur;
                    $t_total_sisa += (float) $key->n_sisa;
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    'id' => '#',
                    'e_customer_name' => 'Total Per Page',
                    'e_bagian_pembuat' => '',
                    'e_bagian_penerima' => '',
                    'i_document' => '',
                    'd_document' => '',
                    'i_referensi_om' => '',
                    'd_referensi_om' => '',
                    'i_sj' => '',
                    'd_sj' => '',
                    'i_nota' => '',
                    'd_nota' => '',
                    'i_product_jasa' => '',
                    'e_product_jasa_name' => '',
                    'e_color_name' => '',
                    'e_size_name' => '',
                    'n_quantity' => formatRoundOrInt($t_total_quantity),
                    'n_realisasi' => formatRoundOrInt($t_total_realisasi),
                    'n_retur' => formatRoundOrInt($t_total_retur),
                    'n_sisa' => formatRoundOrInt($t_total_sisa),
                    'p_realisasi' => '',
                ];

                // Grand total
                $extra_row[] = [
                    'id' => '#',
                    'e_customer_name' => 'Grand Total',
                    'e_bagian_pembuat' => '',
                    'e_bagian_penerima' => '',
                    'i_document' => '',
                    'd_document' => '',
                    'i_referensi_om' => '',
                    'd_referensi_om' => '',
                    'i_sj' => '',
                    'd_sj' => '',
                    'i_nota' => '',
                    'd_nota' => '',
                    'i_product_jasa' => '',
                    'e_product_jasa_name' => '',
                    'e_color_name' => '',
                    'e_size_name' => '',
                    'n_quantity' => formatRoundOrInt($g_total_quantity),
                    'n_realisasi' => formatRoundOrInt($g_total_realisasi),
                    'n_retur' => formatRoundOrInt($g_total_retur),
                    'n_sisa' => formatRoundOrInt($g_total_sisa),
                    'p_realisasi' => '',
                ];

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
                }
            }
        } else if ($laporan == 'exp_omset_pergudang') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $g_total_qty_sj = 0;
                $g_total_qty_nota = 0;
                $g_total_dpp_sj = 0;
                $g_total_dpp_nota = 0;
                $g_total_netto_sj = 0;
                $g_total_netto_nota = 0;
                foreach ($sql->result() as $key) {
                    $g_total_qty_sj += (float) $key->n_qty_sj;
                    $g_total_qty_nota += (float) $key->n_qty_nota;
                    $g_total_dpp_sj += (float) $key->v_dpp_sj;
                    $g_total_dpp_nota += (float) $key->v_dpp_nota;
                    $g_total_netto_sj += (float) $key->v_netto_sj;
                    $g_total_netto_nota += (float) $key->v_netto_nota;
                }
                $t_total_qty_sj = 0;
                $t_total_qty_nota = 0;
                $t_total_dpp_sj = 0;
                $t_total_dpp_nota = 0;
                $t_total_netto_sj = 0;
                $t_total_netto_nota = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'e_bagian_name' => $key->e_bagian_name,
                        'n_qty_sj' => formatRoundOrInt($key->n_qty_sj),
                        'n_qty_nota' => formatRoundOrInt($key->n_qty_nota),
                        'v_dpp_sj' => formatRoundOrInt($key->v_dpp_sj),
                        'v_dpp_nota' => formatRoundOrInt($key->v_dpp_nota),
                        'v_netto_sj' => formatRoundOrInt($key->v_netto_sj),
                        'v_netto_nota' => formatRoundOrInt($key->v_netto_nota),
                    );

                    $t_total_qty_sj += (float) $key->n_qty_sj;
                    $t_total_qty_nota += (float) $key->n_qty_nota;
                    $t_total_dpp_sj += (float) $key->v_dpp_sj;
                    $t_total_dpp_nota += (float) $key->v_dpp_nota;
                    $t_total_netto_sj += (float) $key->v_netto_sj;
                    $t_total_netto_nota += (float) $key->v_netto_nota;
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    'id' => '#',
                    'e_bagian_name' => 'Total Per Page',
                    'n_qty_sj' => formatRoundOrInt($t_total_qty_sj),
                    'n_qty_nota' => formatRoundOrInt($t_total_qty_nota),
                    'v_dpp_sj' => formatRoundOrInt($t_total_dpp_sj),
                    'v_dpp_nota' => formatRoundOrInt($t_total_dpp_nota),
                    'v_netto_sj' => formatRoundOrInt($t_total_netto_sj),
                    'v_netto_nota' => formatRoundOrInt($t_total_netto_nota),
                ];

                // Grand total
                $extra_row[] = [
                    'id' => '#',
                    'e_bagian_name' => 'Grand Total',
                    'n_qty_sj' => formatRoundOrInt($g_total_qty_sj),
                    'n_qty_nota' => formatRoundOrInt($g_total_qty_nota),
                    'v_dpp_sj' => formatRoundOrInt($g_total_dpp_sj),
                    'v_dpp_nota' => formatRoundOrInt($g_total_dpp_nota),
                    'v_netto_sj' => formatRoundOrInt($g_total_netto_sj),
                    'v_netto_nota' => formatRoundOrInt($g_total_netto_nota),
                ];

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
                }
            }
        } else if ($laporan == 'exp_omset_perpelanggan') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $g_total_qty_spj = 0;
                $g_total_qty_sj = 0;
                $g_total_qty_nota = 0;
                $g_total_dpp_spj = 0;
                $g_total_dpp_sj = 0;
                $g_total_dpp_nett = 0;
                $g_total_netto_spj = 0;
                $g_total_netto_sj = 0;
                $g_total_netto_nota = 0;
                foreach ($sql->result() as $key) {
                    $g_total_qty_spj += (float) $key->n_qty_spj;
                    $g_total_qty_sj += (float) $key->n_qty_sj;
                    $g_total_qty_nota += (float) $key->n_qty_nota;
                    $g_total_dpp_spj += (float) $key->v_dpp_spj;
                    $g_total_dpp_sj += (float) $key->v_dpp_sj;
                    $g_total_dpp_nett += (float) $key->v_dpp_nett;
                    $g_total_netto_spj += (float) $key->v_netto_spj;
                    $g_total_netto_sj += (float) $key->v_netto_sj;
                    $g_total_netto_nota += (float) $key->v_netto_nota;
                }
                $t_total_qty_spj = 0;
                $t_total_qty_sj = 0;
                $t_total_qty_nota = 0;
                $t_total_dpp_spj = 0;
                $t_total_dpp_sj = 0;
                $t_total_dpp_nett = 0;
                $t_total_netto_spj = 0;
                $t_total_netto_sj = 0;
                $t_total_netto_nota = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'e_customer_name' => $key->e_customer_name,
                        'n_qty_spj' => formatRoundOrInt($key->n_qty_spj),
                        'n_qty_sj' => formatRoundOrInt($key->n_qty_sj),
                        'n_qty_nota' => formatRoundOrInt($key->n_qty_nota),
                        'v_dpp_spj' => formatRoundOrInt($key->v_dpp_spj),
                        'v_dpp_sj' => formatRoundOrInt($key->v_dpp_sj),
                        'v_dpp_nett' => formatRoundOrInt($key->v_dpp_nett),
                        'v_netto_spj' => formatRoundOrInt($key->v_netto_spj),
                        'v_netto_sj' => formatRoundOrInt($key->v_netto_sj),
                        'v_netto_nota' => formatRoundOrInt($key->v_netto_nota),
                    );

                    $t_total_qty_spj += (float) $key->n_qty_spj;
                    $t_total_qty_sj += (float) $key->n_qty_sj;
                    $t_total_qty_nota += (float) $key->n_qty_nota;
                    $t_total_dpp_spj += (float) $key->v_dpp_spj;
                    $t_total_dpp_sj += (float) $key->v_dpp_sj;
                    $t_total_dpp_nett += (float) $key->v_dpp_nett;
                    $t_total_netto_spj += (float) $key->v_netto_spj;
                    $t_total_netto_sj += (float) $key->v_netto_sj;
                    $t_total_netto_nota += (float) $key->v_netto_nota;
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    'id' => '#',
                    'e_customer_name' => 'Total Per Page',
                    'n_qty_spj' => formatRoundOrInt($t_total_qty_spj),
                    'n_qty_sj' => formatRoundOrInt($t_total_qty_sj),
                    'n_qty_nota' => formatRoundOrInt($t_total_qty_nota),
                    'v_dpp_spj' => formatRoundOrInt($t_total_dpp_spj),
                    'v_dpp_sj' => formatRoundOrInt($t_total_dpp_sj),
                    'v_dpp_nett' => formatRoundOrInt($t_total_dpp_nett),
                    'v_netto_spj' => formatRoundOrInt($t_total_netto_spj),
                    'v_netto_sj' => formatRoundOrInt($t_total_netto_sj),
                    'v_netto_nota' => formatRoundOrInt($t_total_netto_nota),
                ];

                // Grand total
                $extra_row[] = [
                    'id' => '#',
                    'e_customer_name' => 'Grand Total',
                    'n_qty_spj' => formatRoundOrInt($g_total_qty_spj),
                    'n_qty_sj' => formatRoundOrInt($g_total_qty_sj),
                    'n_qty_nota' => formatRoundOrInt($g_total_qty_nota),
                    'v_dpp_spj' => formatRoundOrInt($g_total_dpp_spj),
                    'v_dpp_sj' => formatRoundOrInt($g_total_dpp_sj),
                    'v_dpp_nett' => formatRoundOrInt($g_total_dpp_nett),
                    'v_netto_spj' => formatRoundOrInt($g_total_netto_spj),
                    'v_netto_sj' => formatRoundOrInt($g_total_netto_sj),
                    'v_netto_nota' => formatRoundOrInt($g_total_netto_nota),
                ];

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
                }
            }
        } else if ($laporan == 'exp_omset_pergudang_perpelanggan') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $g_total_qty_sj = 0;
                $g_total_qty_nota = 0;
                $g_total_dpp_sj = 0;
                $g_total_dpp_nota = 0;
                $g_total_netto_sj = 0;
                $g_total_netto_nota = 0;
                foreach ($sql->result() as $key) {
                    $g_total_qty_sj += (float) $key->n_qty_sj;
                    $g_total_qty_nota += (float) $key->n_qty_nota;
                    $g_total_dpp_sj += (float) $key->v_dpp_sj;
                    $g_total_dpp_nota += (float) $key->v_dpp_nota;
                    $g_total_netto_sj += (float) $key->v_netto_sj;
                    $g_total_netto_nota += (float) $key->v_netto_nota;
                }
                $t_total_qty_sj = 0;
                $t_total_qty_nota = 0;
                $t_total_dpp_sj = 0;
                $t_total_dpp_nota = 0;
                $t_total_netto_sj = 0;
                $t_total_netto_nota = 0;

                $s_total_qty_sj = 0;
                $s_total_qty_nota = 0;
                $s_total_dpp_sj = 0;
                $s_total_dpp_nota = 0;
                $s_total_netto_sj = 0;
                $s_total_netto_nota = 0;
                $bagian = '';
                foreach ($query->result() as $key) {
                    $no++;
                    if ($bagian != $key->e_bagian_name && $bagian != '') {
                        $no = 1;
                        $detail[] = array(
                            'id' => '',
                            'e_bagian_name' => 'Sub Total ' . $bagian,
                            'e_customer_name' => '',
                            'n_qty_sj' => formatRoundOrInt($s_total_qty_sj),
                            'n_qty_nota' => formatRoundOrInt($s_total_qty_nota),
                            'v_dpp_sj' => formatRoundOrInt($s_total_dpp_sj),
                            'v_dpp_nota' => formatRoundOrInt($s_total_dpp_nota),
                            'v_netto_sj' => formatRoundOrInt($s_total_netto_sj),
                            'v_netto_nota' => formatRoundOrInt($s_total_netto_nota),
                        );
                        $s_total_qty_sj = 0;
                        $s_total_qty_nota = 0;
                        $s_total_dpp_sj = 0;
                        $s_total_dpp_nota = 0;
                        $s_total_netto_sj = 0;
                        $s_total_netto_nota = 0;
                    }
                    $bagian = $key->e_bagian_name;
                    $s_total_qty_sj += (float) $key->n_qty_sj;
                    $s_total_qty_nota += (float) $key->n_qty_nota;
                    $s_total_dpp_sj += (float) $key->v_dpp_sj;
                    $s_total_dpp_nota += (float) $key->v_dpp_nota;
                    $s_total_netto_sj += (float) $key->v_netto_sj;
                    $s_total_netto_nota += (float) $key->v_netto_nota;
                    $detail[] = array(
                        'id' => $no,
                        'e_bagian_name' => $key->e_bagian_name,
                        'e_customer_name' => $key->e_customer_name,
                        'n_qty_sj' => formatRoundOrInt($key->n_qty_sj),
                        'n_qty_nota' => formatRoundOrInt($key->n_qty_nota),
                        'v_dpp_sj' => formatRoundOrInt($key->v_dpp_sj),
                        'v_dpp_nota' => formatRoundOrInt($key->v_dpp_nota),
                        'v_netto_sj' => formatRoundOrInt($key->v_netto_sj),
                        'v_netto_nota' => formatRoundOrInt($key->v_netto_nota),
                    );

                    $t_total_qty_sj += (float) $key->n_qty_sj;
                    $t_total_qty_nota += (float) $key->n_qty_nota;
                    $t_total_dpp_sj += (float) $key->v_dpp_sj;
                    $t_total_dpp_nota += (float) $key->v_dpp_nota;
                    $t_total_netto_sj += (float) $key->v_netto_sj;
                    $t_total_netto_nota += (float) $key->v_netto_nota;
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    'id' => '#',
                    'e_bagian_name' => 'Total Per Page',
                    'e_customer_name' => '',
                    'n_qty_sj' => formatRoundOrInt($t_total_qty_sj),
                    'n_qty_nota' => formatRoundOrInt($t_total_qty_nota),
                    'v_dpp_sj' => formatRoundOrInt($t_total_dpp_sj),
                    'v_dpp_nota' => formatRoundOrInt($t_total_dpp_nota),
                    'v_netto_sj' => formatRoundOrInt($t_total_netto_sj),
                    'v_netto_nota' => formatRoundOrInt($t_total_netto_nota),
                ];

                // Grand total
                $extra_row[] = [
                    'id' => '#',
                    'e_bagian_name' => 'Grand Total',
                    'e_customer_name' => '',
                    'n_qty_sj' => formatRoundOrInt($g_total_qty_sj),
                    'n_qty_nota' => formatRoundOrInt($g_total_qty_nota),
                    'v_dpp_sj' => formatRoundOrInt($g_total_dpp_sj),
                    'v_dpp_nota' => formatRoundOrInt($g_total_dpp_nota),
                    'v_netto_sj' => formatRoundOrInt($g_total_netto_sj),
                    'v_netto_nota' => formatRoundOrInt($g_total_netto_nota),
                ];

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
                }
            }
        } else if ($laporan == 'exp_mutasi_makloon') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $g_total_saldo_awal = 0;
                $g_total_masuk_1 = 0;
                $g_total_keluar_1 = 0;
                $g_total_saldo_akhir = 0;
                $g_total_stockopname = 0;
                $g_total_selisih = 0;
                foreach ($sql->result() as $key) {
                    $g_total_saldo_awal += (float) $key->n_saldo_awal;
                    $g_total_masuk_1 += (float) $key->n_masuk_1;
                    $g_total_keluar_1 += (float) $key->n_keluar_1;
                    $g_total_saldo_akhir += (float) $key->n_saldo_akhir;
                    $g_total_stockopname += (float) $key->n_stockopname;
                    $g_total_selisih += (float) $key->n_selisih;
                }
                $t_total_saldo_awal = 0;
                $t_total_masuk_1 = 0;
                $t_total_keluar_1 = 0;
                $t_total_saldo_akhir = 0;
                $t_total_stockopname = 0;
                $t_total_selisih = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    /** action detail */
                    $action = "<a href=\"#\" onclick='show_detail(\"$key->id_product\", \"$key->e_table_name\", \"$i_periode\", \"$d_jangka_awal\", \"$d_jangka_akhir\", \"$dfrom\", \"$dto\", \"$i_bagian\", \"$i_type\", \"$key->id_supplier\", \"$i_status\", \"$laporan\", \"$key->i_product_jasa\", \"$key->e_product_jasa_name\"); return false;' title='Detail'><i class='ti-eye text-success me-2 fa-lg'></i></a>";
                    $detail[] = array(
                        'id' => $no,
                        'e_supplier_name' => $key->e_supplier_name,
                        'e_company_name' => $key->e_company_name,
                        'i_product_jasa' => $key->i_product_jasa,
                        'e_product_jasa_name' => $key->e_product_jasa_name,
                        'e_color_name' => $key->e_color_name,
                        'e_size_name' => $key->e_size_name,
                        'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal),
                        'n_masuk_1' => formatRoundOrInt($key->n_masuk_1),
                        'n_keluar_1' => formatRoundOrInt($key->n_keluar_1),
                        'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir),
                        'n_stockopname' => formatRoundOrInt($key->n_stockopname),
                        'n_selisih' => formatRoundOrInt($key->n_selisih),
                        'action' => $action,
                    );

                    $t_total_saldo_awal += (float) $key->n_saldo_awal;
                    $t_total_masuk_1 += (float) $key->n_masuk_1;
                    $t_total_keluar_1 += (float) $key->n_keluar_1;
                    $t_total_saldo_akhir += (float) $key->n_saldo_akhir;
                    $t_total_stockopname += (float) $key->n_stockopname;
                    $t_total_selisih += (float) $key->n_selisih;
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    'id' => '#',
                    'e_supplier_name' => 'Total Per Page',
                    'e_company_name' => '',
                    'i_product_jasa' => '',
                    'e_product_jasa_name' => '',
                    'e_color_name' => '',
                    'e_size_name' => '',
                    'n_saldo_awal' => formatRoundOrInt($t_total_saldo_awal),
                    'n_masuk_1' => formatRoundOrInt($t_total_masuk_1),
                    'n_keluar_1' => formatRoundOrInt($t_total_keluar_1),
                    'n_saldo_akhir' => formatRoundOrInt($t_total_saldo_akhir),
                    'n_stockopname' => formatRoundOrInt($t_total_stockopname),
                    'n_selisih' => formatRoundOrInt($t_total_selisih),
                    'action' => '',
                ];

                // Grand total
                $extra_row[] = [
                    'id' => '#',
                    'e_supplier_name' => 'Grand Total',
                    'e_company_name' => '',
                    'i_product_jasa' => '',
                    'e_product_jasa_name' => '',
                    'e_color_name' => '',
                    'e_size_name' => '',
                    'n_saldo_awal' => formatRoundOrInt($g_total_saldo_awal),
                    'n_masuk_1' => formatRoundOrInt($g_total_masuk_1),
                    'n_keluar_1' => formatRoundOrInt($g_total_keluar_1),
                    'n_saldo_akhir' => formatRoundOrInt($g_total_saldo_akhir),
                    'n_stockopname' => formatRoundOrInt($g_total_stockopname),
                    'n_selisih' => formatRoundOrInt($g_total_selisih),
                    'action' => '',
                ];

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
                }
            }
        } else if ($laporan == 'exp_mutasi_internal') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $g_total_saldo_awal = 0;
                $g_total_git_awal = 0;
                $g_total_masuk_1 = 0;
                $g_total_masuk_2 = 0;
                $g_total_masuk_3 = 0;
                $g_total_keluar_1 = 0;
                $g_total_keluar_2 = 0;
                $g_total_keluar_3 = 0;
                $g_total_keluar_4 = 0;
                $g_total_saldo_akhir = 0;
                $g_total_stockopname = 0;
                $g_total_git = 0;
                $g_total_selisih = 0;
                foreach ($sql->result() as $key) {
                    $g_total_saldo_awal += (float) $key->n_saldo_awal;
                    $g_total_git_awal += (float) $key->n_git_awal;
                    $g_total_masuk_1 += (float) $key->n_masuk_1;
                    $g_total_masuk_2 += (float) $key->n_masuk_2;
                    $g_total_masuk_3 += (float) $key->n_masuk_3;
                    $g_total_keluar_1 += (float) $key->n_keluar_1;
                    $g_total_keluar_2 += (float) $key->n_keluar_2;
                    $g_total_keluar_3 += (float) $key->n_keluar_3;
                    $g_total_keluar_4 += (float) $key->n_keluar_4;
                    $g_total_saldo_akhir += (float) $key->n_saldo_akhir;
                    $g_total_stockopname += (float) $key->n_stockopname;
                    $g_total_git += (float) $key->n_git;
                    $g_total_selisih += (float) $key->n_selisih;
                }
                $t_total_saldo_awal = 0;
                $t_total_git_awal = 0;
                $t_total_masuk_1 = 0;
                $t_total_masuk_2 = 0;
                $t_total_masuk_3 = 0;
                $t_total_keluar_1 = 0;
                $t_total_keluar_2 = 0;
                $t_total_keluar_3 = 0;
                $t_total_keluar_4 = 0;
                $t_total_saldo_akhir = 0;
                $t_total_stockopname = 0;
                $t_total_git = 0;
                $t_total_selisih = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    /** action detail */
                    $action = "<a href=\"#\" onclick='show_detail_mutasi_internal(\"$key->id_product\", \"$key->e_table_name\", \"$i_periode\", \"$d_jangka_awal\", \"$d_jangka_akhir\", \"$dfrom\", \"$dto\", \"$key->i_bagian\", \"$key->id_type_makloon_base\", \"$id_supplier\", \"$i_status\", \"$laporan\", \"$key->i_product_jasa\", \"$key->e_product_jasa_name\"); return false;' title='Detail'><i class='ti-eye text-success me-2 fa-lg'></i></a>";
                    $detail[] = array(
                        'id' => $no,
                        'e_bagian_name' => $key->e_bagian_name,
                        'e_company_name' => $key->e_company_name,
                        'i_product_jasa' => $key->i_product_jasa,
                        'e_product_jasa_name' => $key->e_product_jasa_name,
                        'e_color_name' => $key->e_color_name,
                        'e_size_name' => $key->e_size_name,
                        'n_saldo_awal' => formatRoundOrInt($key->n_saldo_awal),
                        'n_git_awal' => formatRoundOrInt($key->n_git_awal),
                        'n_masuk_1' => formatRoundOrInt($key->n_masuk_1),
                        'n_masuk_2' => formatRoundOrInt($key->n_masuk_2),
                        'n_masuk_3' => formatRoundOrInt($key->n_masuk_3),
                        'n_keluar_1' => formatRoundOrInt($key->n_keluar_1),
                        'n_keluar_2' => formatRoundOrInt($key->n_keluar_2),
                        'n_keluar_3' => formatRoundOrInt($key->n_keluar_3),
                        'n_keluar_4' => formatRoundOrInt($key->n_keluar_4),
                        'n_saldo_akhir' => formatRoundOrInt($key->n_saldo_akhir),
                        'n_stockopname' => formatRoundOrInt($key->n_stockopname),
                        'n_git' => formatRoundOrInt($key->n_git),
                        'n_selisih' => formatRoundOrInt($key->n_selisih),
                        'action' => $action,
                    );

                    $t_total_saldo_awal += (float) $key->n_saldo_awal;
                    $t_total_git_awal += (float) $key->n_git_awal;
                    $t_total_masuk_1 += (float) $key->n_masuk_1;
                    $t_total_masuk_2 += (float) $key->n_masuk_2;
                    $t_total_masuk_3 += (float) $key->n_masuk_3;
                    $t_total_keluar_1 += (float) $key->n_keluar_1;
                    $t_total_keluar_2 += (float) $key->n_keluar_2;
                    $t_total_keluar_3 += (float) $key->n_keluar_3;
                    $t_total_keluar_4 += (float) $key->n_keluar_4;
                    $t_total_saldo_akhir += (float) $key->n_saldo_akhir;
                    $t_total_stockopname += (float) $key->n_stockopname;
                    $t_total_git += (float) $key->n_git;
                    $t_total_selisih += (float) $key->n_selisih;
                }

                // total per page
                $extra_row = [];
                $extra_row[] = [
                    'id' => '#',
                    'e_bagian_name' => 'Total Per Page',
                    'e_company_name' => '',
                    'i_product_jasa' => '',
                    'e_product_jasa_name' => '',
                    'e_color_name' => '',
                    'e_size_name' => '',
                    'n_saldo_awal' => formatRoundOrInt($t_total_saldo_awal),
                    'n_git_awal' => formatRoundOrInt($t_total_git_awal),
                    'n_masuk_1' => formatRoundOrInt($t_total_masuk_1),
                    'n_masuk_2' => formatRoundOrInt($t_total_masuk_2),
                    'n_masuk_3' => formatRoundOrInt($t_total_masuk_3),
                    'n_keluar_1' => formatRoundOrInt($t_total_keluar_1),
                    'n_keluar_2' => formatRoundOrInt($t_total_keluar_2),
                    'n_keluar_3' => formatRoundOrInt($t_total_keluar_3),
                    'n_keluar_4' => formatRoundOrInt($t_total_keluar_4),
                    'n_saldo_akhir' => formatRoundOrInt($t_total_saldo_akhir),
                    'n_stockopname' => formatRoundOrInt($t_total_stockopname),
                    'n_git' => formatRoundOrInt($t_total_git),
                    'n_selisih' => formatRoundOrInt($t_total_selisih),
                    'action' => '',
                ];

                // Grand total
                $extra_row[] = [
                    'id' => '#',
                    'e_supplier_name' => 'Grand Total',
                    'e_company_name' => '',
                    'i_product_jasa' => '',
                    'e_product_jasa_name' => '',
                    'e_color_name' => '',
                    'e_size_name' => '',
                    'n_saldo_awal' => formatRoundOrInt($g_total_saldo_awal),
                    'n_git_awal' => formatRoundOrInt($g_total_git_awal),
                    'n_masuk_1' => formatRoundOrInt($g_total_masuk_1),
                    'n_masuk_2' => formatRoundOrInt($g_total_masuk_2),
                    'n_masuk_3' => formatRoundOrInt($g_total_masuk_3),
                    'n_keluar_1' => formatRoundOrInt($g_total_keluar_1),
                    'n_keluar_2' => formatRoundOrInt($g_total_keluar_2),
                    'n_keluar_3' => formatRoundOrInt($g_total_keluar_3),
                    'n_keluar_4' => formatRoundOrInt($g_total_keluar_4),
                    'n_saldo_akhir' => formatRoundOrInt($g_total_saldo_akhir),
                    'n_stockopname' => formatRoundOrInt($g_total_stockopname),
                    'n_git' => formatRoundOrInt($g_total_git),
                    'n_selisih' => formatRoundOrInt($g_total_selisih),
                    'action' => '',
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

    public function data_transaction()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $id_supplier = $this->input->get('id_supplier');
        $i_type = $this->input->get('i_type');
        $i_bagian = $this->input->get('i_bagian');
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
        $sql    = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, false, $filter_packing, $filter_cutting);
        $query  = $this->mmaster->data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan, true, $filter_packing, $filter_cutting);
        $detail = [];

        if ($laporan == 'exp_transaction_sj_detail') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $t_total_quantity = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        // 'jenis_transaksi' => $key->jenis_transaksi,
                        'bagian_name' => $key->bagian_name,
                        'bagian_tujuan' => $key->bagian_tujuan,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_faktur' => $key->i_faktur,
                        'd_faktur' => $key->d_faktur,
                        'i_referensi_om' => @$key->i_referensi_om,
                        'e_customer_name' => $key->e_customer_name,
                        'i_product_jasa' => $key->i_product_jasa,
                        'e_product_jasa_name' => $key->e_product_jasa_name,
                        'e_color_name' => $key->e_color_name,
                        'e_size_name' => $key->e_size_name,
                        'e_remark' => $key->e_remark,
                        'e_remark_item' => $key->e_remark_item,
                        'n_quantity' => formatRoundOrInt($key->n_quantity),
                        'e_satuan_name' => $key->e_satuan_name,
                        'd_entry' => $key->d_entry,
                    );

                    /* if (strtolower($key->jenis_transaksi) == 'masuk') {
                        $t_total_quantity += $key->n_quantity;
                    } else {
                        $t_total_quantity -= $key->n_quantity;
                    } */
                }
            }
        } else if ($laporan == 'exp_transaction_stb_kirim_detail') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $t_total_quantity = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        // 'jenis_transaksi' => $key->jenis_transaksi,
                        'bagian_name' => $key->bagian_name,
                        'bagian_tujuan' => $key->bagian_tujuan,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_referensi_om' => @$key->i_referensi_om,
                        'i_product_jasa' => $key->i_product_jasa,
                        'e_product_jasa_name' => $key->e_product_jasa_name,
                        'e_color_name' => $key->e_color_name,
                        'e_size_name' => $key->e_size_name,
                        'e_remark' => $key->e_remark,
                        'n_quantity' => formatRoundOrInt($key->n_quantity),
                        'e_satuan_name' => $key->e_satuan_name,
                        'd_entry' => $key->d_entry,
                    );

                    /* if (strtolower($key->jenis_transaksi) == 'masuk') {
                        $t_total_quantity += $key->n_quantity;
                    } else {
                        $t_total_quantity -= $key->n_quantity;
                    } */
                }
            }
        } else if ($laporan == 'exp_transaction_stb_terima_detail') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $t_total_quantity = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        // 'jenis_transaksi' => $key->jenis_transaksi,
                        'bagian_name' => $key->bagian_name,
                        'bagian_tujuan' => $key->bagian_tujuan,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_referensi_om' => @$key->i_referensi_om,
                        'i_product_jasa' => $key->i_product_jasa,
                        'e_product_jasa_name' => $key->e_product_jasa_name,
                        'e_color_name' => $key->e_color_name,
                        'e_size_name' => $key->e_size_name,
                        'e_remark' => $key->e_remark,
                        'n_quantity' => formatRoundOrInt($key->n_quantity),
                        'e_satuan_name' => $key->e_satuan_name,
                        'd_entry' => $key->d_entry,
                    );

                    /* if (strtolower($key->jenis_transaksi) == 'masuk') {
                        $t_total_quantity += $key->n_quantity;
                    } else {
                        $t_total_quantity -= $key->n_quantity;
                    } */
                }
            }
        } else if ($laporan == 'exp_transaction_ganda_campuran') {
            if ($query->num_rows() > 0) {
                $no = 0;
                $t_total_quantity = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'jenis_transaksi' => $key->jenis_transaksi,
                        'in_out' => $key->in_out,
                        'bagian_name' => $key->bagian_name,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_referensi_om' => @$key->i_referensi_om,
                        'i_referensi_sj' => @$key->i_referensi_sj,
                        'e_supplier_name' => @$key->nama_supplier,
                        'e_remark' => $key->e_remark,
                        'e_customer_name' => $key->e_customer_name,
                        'bagian_tujuan' => $key->bagian_tujuan,
                        'i_product_jasa' => $key->i_product_jasa,
                        'e_product_jasa_name' => $key->e_product_jasa_name,
                        'e_color_name' => $key->e_color_name,
                        'e_size_name' => $key->e_size_name,
                        'e_remark_item' => $key->e_remark_item,
                        'n_quantity' => formatRoundOrInt($key->n_quantity),
                        'e_satuan_name' => $key->e_satuan_name,
                    );

                    /* if (strtolower($key->jenis_transaksi) == 'masuk') {
                        $t_total_quantity += $key->n_quantity;
                    } else {
                        $t_total_quantity -= $key->n_quantity;
                    } */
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

        if ($query->num_rows() > 0) {
            $all_type[] = [
                'id' => '00',
                'text' => 'SEMUA TIPE',
                'name' => 'SEMUA TIPE'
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
        $i_type = $this->input->get('i_type');
        /** custom all bagian */
        $all_bagian = [];
        $query = $this->mmaster->get_bagian($q, $i_type);
        foreach ($query->result() as $row) {
            $all_bagian[] = [
                'id' => $row->i_bagian,
                'text' => $row->i_bagian . ' - ' . $row->e_bagian_name,
                'name' => $row->e_type_name
            ];
        }

        if ($query->num_rows() > 0) {
            $all_bagian[] = [
                'id' => '00',
                'text' => 'SEMUA BAGIAN',
                'name' => 'SEMUA BAGIAN'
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

    public function get_detail()
    {
        $id_product = _post('id_product');
        $e_table_name = _post('e_table_name');
        $i_periode = _post('i_periode');
        $d_jangka_awal = _post('d_jangka_awal');
        $d_jangka_akhir = _post('d_jangka_akhir');
        $dfrom = _post('dfrom');
        $dto = _post('dto');
        $i_bagian = _post('i_bagian');
        $i_type = _post('i_type');
        $id_supplier = _post('id_supplier');
        $i_status = _post('i_status');
        $laporan = _post('laporan');
        $data = $this->mmaster->get_detail($id_product, $e_table_name, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan)->result();
        echo json_encode($data);
    }

    public function get_detail_mutasi_internal()
    {
        $id_product = _post('id_product');
        $e_table_name = _post('e_table_name');
        $i_periode = _post('i_periode');
        $d_jangka_awal = _post('d_jangka_awal');
        $d_jangka_akhir = _post('d_jangka_akhir');
        $dfrom = _post('dfrom');
        $dto = _post('dto');
        $i_bagian = _post('i_bagian');
        $i_type = _post('i_type');
        $id_supplier = _post('id_supplier');
        $i_status = _post('i_status');
        $laporan = _post('laporan');
        $data = $this->mmaster->get_detail_mutasi_internal($id_product, $e_table_name, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan)->result();
        echo json_encode($data);
    }

    public function export_kartu_stock()
    {
        ini_set('memory_limit', -1);
        set_time_limit(300);

        /** Parameter */
        $id_product = _post('id_product');
        $e_table_name = _post('e_table_name');
        $i_periode = _post('i_periode');
        $d_jangka_awal = _post('d_jangka_awal');
        $d_jangka_akhir = _post('d_jangka_akhir');
        $dfrom = _post('dfrom');
        $dto = _post('dto');
        $i_bagian = _post('i_bagian');
        $i_type = _post('i_type');
        $id_supplier = _post('id_supplier');
        $i_status = _post('i_status');
        $laporan = _post('laporan');
        $i_product_jasa = _post('i_product_jasa');
        $e_product_jasa_name = _post('e_product_jasa_name');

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
        if ($laporan == 'exp_mutasi_makloon') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK KODE PRODUK JASA : $i_product_jasa")
                ->setCellValue("A3", "Periode : $dfrom s/d $dto");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->get_detail($id_product, $e_table_name, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan);

            $header = [
                'No',
                'No Dokumen',
                'Tgl Dokumen',
                'Masuk',
                'Keluar',
                'Saldo',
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
                foreach ($query->result() as $key => $row) {
                    $no++;

                    if ($key == 0) {
                        $isu = [
                            '#',
                            'Saldo Awal',
                            '',
                            '',
                            '',
                            $row->n_saldo_awal,
                        ];

                        for ($i = 0; $i < count($isu); $i++) {
                            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        }
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $j . ":" . $abjad[4] . $j);
                        $j++;
                    }

                    if ($row->n_masuk_1 > 0 || $row->n_keluar_1 > 0) {
                        $isi = [
                            $no,
                            $row->i_document,
                            $row->d_document,
                            $row->n_masuk_1,
                            $row->n_keluar_1,
                            $row->n_saldo_akhir,
                        ];

                        for ($i = 0; $i < count($isi); $i++) {
                            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        }
                        $j++;
                    }

                    if ($key == (count($query->result()) - 1)) {
                        $isu = [
                            '#',
                            'Saldo Akhir',
                            '',
                            '',
                            '',
                            $row->n_saldo_akhir,
                        ];

                        for ($i = 0; $i < count($isu); $i++) {
                            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isu[$i]);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        }
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $j . ":" . $abjad[4] . $j);
                        $j++;
                    }
                }
                $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $x . ":" . $abjad[5] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            } else {
                $ada_data = false;
            }

            $nama_file = "Mutasi_Makloon_Kartu_Stok_Produk_Jasa_" . $i_product_jasa . '_' . $dfrom . "_" . $dto . ".xlsx";
        } else if ($laporan == 'exp_mutasi_internal') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI KARTU STOK KODE PRODUK JASA : $i_product_jasa")
                ->setCellValue("A3", "Periode : $dfrom s/d $dto");
            $spreadsheet->getActiveSheet()->setTitle('sheet1');

            $query = $this->mmaster->get_detail_mutasi_internal($id_product, $e_table_name, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan);

            $header1 = [
                'No',
                'No Dokumen',
                'Tgl Dokumen',
                'Masuk',
                '',
                '',
                'Keluar',
                '',
                '',
                '',
                'Saldo',
            ];

            $header2 = [
                '',
                '',
                '',
                'Terima Dari Supplier',
                'Terima Dari Gudang Lain',
                'Terima Dari Makloon',
                'Kirim Ke Supplier',
                'Retur BB Ke Supplier',
                'Keluar Ke Gudang Lain',
                'Kirim BB Ke Makloon',
                'Saldo',
            ];

            $g = 4;
            for ($i = 0; $i < count($header1); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $g, $header1[$i]);
            }

            $h = 5;
            for ($i = 0; $i < count($header2); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header2[$i]);
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header1) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header2) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header2) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header2) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $g . ":" . $abjad[count($header2) - 1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $g . ":" . $abjad[0] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $g . ":" . $abjad[1] . $h);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[2] . $g . ":" . $abjad[2] . $h);

            $spreadsheet->getActiveSheet()->mergeCells($abjad[3] . $g . ":" . $abjad[5] . $g);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[6] . $g . ":" . $abjad[9] . $g);

            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header1) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header1) - 1] . $h)->getAlignment()->setWrapText(true);


            $j = 6;
            $x = 6;
            $no = 0;
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key => $row) {
                    $no++;

                    if ($key == 0) {
                        $header = [
                            '#',
                            'Saldo Awal',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            $row->n_saldo_awal,
                        ];

                        for ($i = 0; $i < count($header); $i++) {
                            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $header[$i]);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                        }
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $j . ":" . $abjad[9] . $j);
                        $j++;
                    }

                    $isi = [
                        $no,
                        $row->i_document,
                        $row->d_document,
                        $row->n_masuk_1,
                        $row->n_masuk_2,
                        $row->n_masuk_3,
                        $row->n_keluar_1,
                        $row->n_keluar_2,
                        $row->n_keluar_3,
                        $row->n_keluar_4,
                        $row->n_saldo_akhir,
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                    }
                    $j++;

                    if ($key == (count($query->result()) - 1)) {
                        $header = [
                            '#',
                            'Saldo Akhir',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            $row->n_saldo_akhir,
                        ];

                        for ($i = 0; $i < count($header); $i++) {
                            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $header[$i]);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header2) - 1] . $j);
                        }
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[1] . $j . ":" . $abjad[9] . $j);
                        $j++;
                    }
                }
                $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $x . ":" . $abjad[10] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            } else {
                $ada_data = false;
            }

            $nama_file = "Mutasi_Internal_Kartu_Stok_Produk_Jasa_" . $i_product_jasa . '_' . $dfrom . "_" . $dto . ".xlsx";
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
}
/* End of file Cform.php */