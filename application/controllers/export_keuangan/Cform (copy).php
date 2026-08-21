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
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '21202';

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
            'bank'          => $this->mmaster->get_CoA(),
            'area'          => $this->mmaster->get_area($this->id_company),
            'all_role' => $this->mmaster->get_all_role(),
            'list_supplier_group' => $this->mmaster->get_list_supplier_group()
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    public function export_laporan()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $date_to_nota = formatYmd($this->input->post('date_to_nota'));
        $check_nota = $this->input->post('check_nota');
        $i_coa = $this->input->post('i_coa');
        if ($i_coa != null || $i_coa != '') {
            $e_coa_name = $this->db->query("SELECT replace(trim(e_coa_name),' ','-') AS e_coa_name FROM tr_coa WHERE id = '$i_coa'")->row()->e_coa_name;
        }
        $i_area = $this->input->post('i_area');
        if ($i_area != 0) {
            $e_area_name = $this->db->query("SELECT replace(trim(e_area),' ','-') AS e_area_name FROM tr_area WHERE id = '$i_area'")->row()->e_area_name;
        } else {
            $e_area_name = 'All Area';
        }
        $laporan = $this->input->post('laporan');
        $type = $this->input->post('type');
        $check = decrypt_url($this->input->post('check'));
        $nama_file = "";
        $ada_data = true;
        $periode = $this->input->post('periode');
        $i_supplier_group = $this->input->post('i_supplier_group');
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
        $empat = 4;
        $lima = 5;
        if ($laporan == 'exp_kas_bank') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN " . @trim($e_coa_name))
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan ' . @$e_coa_name);

            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false);
            $h = 5;
            $header = ['No', 'Area', 'No. Voucher', 'Tgl. Voucher', 'Tgl. Bukti', 'Area Transaksi', 'Keterangan', 'Kode CoA', 'Nama CoA', 'Debet', 'Kredit', 'Saldo'];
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
                        $row->area,
                        $row->kode,
                        Date::PHPToExcel($row->tanggal),
                        Date::PHPToExcel($row->tanggal_bukti),
                        trim($row->area_item),
                        trim($row->e_remark),
                        $row->i_coa,
                        trim($row->e_coa_name),
                        $row->debet,
                        $row->credit,
                        $row->belance
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $j . ":" . $abjad[4] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[9] . $j . ":" . $abjad[11] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j - 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[count($header) - 4] . $y);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
            $columcredit = $abjad[count($header) - 2];
            $columdebet = $abjad[count($header) - 3];
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($columcredit . $y, "=sum(" . $columcredit . $x . ":" . $columcredit . ($y - 1) . ")");
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($columdebet . $y, "=sum(" . $columdebet . $x . ":" . $columdebet . ($y - 1) . ")");
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($columdebet . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = @trim($e_coa_name) . '_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_kas_all') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN ALL KAS / BANK")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan ALL KAS - BANK');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota);
            $h = 5;
            $header = ['Bln', 'Post', 'Area', 'Tanggal', 'No. Bukti', 'Keterangan', 'Kode Perk', 'Nama Perk', 'Debet', 'Kredit', 'Saldo'];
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
            $group = '';
            $group2 = '';
            // $akhir_bm = 0;
            // $akhir_kb = 0;
            // $akhir_kk = 0;
            $data_akhirrow = [];
            $data_awalrow = [];
            $data_type = [];
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $row->bln,
                        $row->e_coa_name_header,
                        $row->area,
                        Date::PHPToExcel($row->tanggal),
                        $row->kode,
                        trim($row->e_remark),
                        $row->i_coa,
                        trim($row->e_coa_name),
                        $row->debet,
                        $row->credit,
                        $row->belance
                    ];
                    // if ($row->i_rv_type_id == 'BM') {
                    //     $akhir_bm = $j;
                    // } else if ($row->i_rv_type_id == 'KB') {
                    //     $akhir_kb = $j;
                    // } else {
                    //     $akhir_kk = $j;
                    // }
                    if ($group == '') {
                        $group = $row->i_coa_header;
                    }
                    if ($group != $row->i_coa_header) {
                        array_push($data_akhirrow, $j);
                    }
                    $group = $row->i_coa_header;

                    if ($group2 != $row->i_coa_header) {
                        array_push($data_awalrow, $j);
                    }
                    $group2 = $row->i_coa_header;
                    array_push($data_type, $row->e_coa_name_header);
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $j . ":" . $abjad[4] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[8] . $j . ":" . $abjad[10] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            array_push($data_akhirrow, $j);
            $data_type = array_unique($data_type);
            $data_type = array_values($data_type);

            // var_dump($data_akhirrow, $data_awalrow, $data_type); die;

            $y = $j - 1;

            $header2 = ['Type', 'Saldo Awal', 'Debit', 'Kredit', 'Saldo Akhir'];
            $a = 12;
            for ($i = 0; $i < count($header2); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . $h, $header2[$i]);
                $a++;
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[12] . $h . ":" . $abjad[16] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[12] . $h . ":" . $abjad[16] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[12] . $h . ":" . $abjad[16] . $h)->getAlignment()->setWrapText(true);

            for ($i = 0; $i < count($data_type); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[12] . $x, "$data_type[$i]")
                    ->setCellValue($abjad[13] . $x, "=" . $abjad[10] . $data_awalrow[$i])
                    ->setCellValue($abjad[14] . $x, "=SUM(" . $abjad[8] . $data_awalrow[$i] . ":" . $abjad[8] . ($data_akhirrow[$i] - 2) . ")")
                    ->setCellValue($abjad[15] . $x, "=SUM(" . $abjad[9] . $data_awalrow[$i] . ":" . $abjad[9] . ($data_akhirrow[$i] - 2) . ")")
                    ->setCellValue($abjad[16] . $x, "=" . $abjad[10] . ($data_akhirrow[$i] - 1));
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[12] . $x . ":" . $abjad[16] . $x);
                $spreadsheet->getActiveSheet()->getStyle($abjad[13] . $x . ":" . $abjad[16] . $x)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $x++;
            }
            /** End Sheet */
            $nama_file = 'KAS_BANK_ALL_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_opname_nota') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);
            /* foreach (range('A', 'K') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            } */
            $spreadsheet->getActiveSheet()->mergeCells("A1:R1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:R2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:R3");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN OPNAME NOTA")
                ->setCellValue('A2', ($check_nota == 'nota') ? "Berdasarkan : Tanggal Nota ($date_to_nota)" : "Berdasarkan : Tanggal Jatuh Tempo ($date_to_nota)")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Nama Area Provinsi')
                ->setCellValue('C' . $h, 'No SJ')
                ->setCellValue('D' . $h, 'Tgl SJ')
                ->setCellValue('E' . $h, 'Tgl Terima SJ')
                ->setCellValue('F' . $h, 'No Nota')
                ->setCellValue('G' . $h, 'Tgl Nota')
                ->setCellValue('H' . $h, 'TOP')
                ->setCellValue('I' . $h, 'Tgl Jatuh Tempo')
                ->setCellValue('J' . $h, 'Nama Salesman')
                ->setCellValue('K' . $h, 'Kode Pelanggan')
                ->setCellValue('L' . $h, 'Nama Pelanggan')
                ->setCellValue('M' . $h, 'PKP')
                ->setCellValue('N' . $h, 'Bersih')
                ->setCellValue('O' . $h, 'Nilai Sisa')
                ->setCellValue('P' . $h, 'Info')
                ->setCellValue('Q' . $h, 'Status')
                ->setCellValue('R' . $h, 'Lama');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:R4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':R' . $h);
            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota, $periode = null, $i_supplier_group);
            if ($query->num_rows() > 0) {
                $i              = 6;
                $x              = 6;
                $nomor          = 1;
                $lama           = 0;
                $tot            = 0;
                $saldonya0      = 0;
                $saldonya30     = 0;
                $saldonya60     = 0;
                $saldonya90     = 0;
                $totalsaldonya  = 0;
                $saldonyajtp    = 0;
                $saldojalan     = 0;
                foreach ($query->result() as $row) {
                    $pecah1 = explode("-", $row->dto);
                    $date1  = $pecah1[2];
                    $month1 = $pecah1[1];
                    $year1  = $pecah1[0];
                    $jd1    = GregorianToJD($month1, $date1, $year1);
                    // $pecah2 = explode('-', ($check_nota == 'nota') ? $row->d_nota : $row->d_jatuh_tempo_top);
                    $pecah2 = explode('-', $row->d_jatuh_tempo_top);
                    $date2  = $pecah2[2];
                    $month2 = $pecah2[1];
                    $year2  = $pecah2[0];
                    $jd2    = GregorianToJD($month2, $date2, $year2);
                    $lama   = $jd1 - $jd2;
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area_name)
                        ->setCellValue('C' . $i, $row->i_sj)
                        ->setCellValue('D' . $i, Date::PHPToExcel($row->d_sj))
                        ->setCellValue('E' . $i, ($row->d_receive != null) ? Date::PHPToExcel($row->d_receive) : '-')
                        ->setCellValue('F' . $i, $row->i_nota)
                        ->setCellValue('G' . $i, Date::PHPToExcel($row->d_nota))
                        ->setCellValue('H' . $i, $row->n_customer_toplength)
                        ->setCellValue('I' . $i, Date::PHPToExcel($row->d_jatuh_tempo_top))
                        ->setCellValue('J' . $i, $row->e_salesman_name)
                        ->setCellValue('K' . $i, $row->codee)
                        ->setCellValue('L' . $i, $row->e_customer_name)
                        ->setCellValue('M' . $i, $row->pkp)
                        ->setCellValue('N' . $i, $row->netto)
                        ->setCellValue('O' . $i, $row->sisa)
                        ->setCellValue('P' . $i, $row->e_remark)
                        ->setCellValue('Q' . $i, $row->status)
                        ->setCellValue('R' . $i, $lama);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':R' . $i);
                    if ($lama > 0 && $lama <= 7) {
                        $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':R' . $i)->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('ACEAA4');
                    } elseif ($lama >= 8 && $lama <= 15) {
                        $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':R' . $i)->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('F0E680');
                    } elseif ($lama > 15) {
                        $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':R' . $i)->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('EAA4A5');
                    }
                    $totalsaldonya += $row->sisa;

                    if ($lama > 90) {
                        $saldonya90 += $row->sisa;
                    } elseif ($lama >= 61 && $lama <= 90) {
                        $saldonya60 += $row->sisa;
                    } elseif ($lama >= 31 && $lama <= 60) {
                        $saldonya30 += $row->sisa;
                    } elseif ($lama >= 0 && $lama <= 30) {
                        $saldonya0 += $row->sisa;
                    } elseif ($lama < 0) {
                        $saldojalan += $row->sisa;
                    }

                    $saldonyajtp  = ($totalsaldonya - $saldojalan);
                    $p90          = ($saldonya90 / $totalsaldonya);
                    $p60          = ($saldonya60 / $totalsaldonya);
                    $p30          = ($saldonya30 / $totalsaldonya);
                    $p0           = ($saldonya0 / $totalsaldonya);
                    $pjtp         = ($saldonyajtp / $totalsaldonya);
                    $pj           = ($saldojalan / $totalsaldonya);
                    $ptot         = ($totalsaldonya / $totalsaldonya);

                    $tot = $tot + $row->sisa;
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':E' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $x . ':O' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $i = $i + 2;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Kategori Keterlambatan')
                    ->setCellValue('C' . $i, 'Nilai Piutang')
                    ->setCellValue('D' . $i, 'Persentase');
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'B' . $i . ':D' . $i);

                $i = $i + 1;
                $z = $i;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "> 90 Hari")
                    ->setCellValue('C' . $i, $saldonya90)
                    ->setCellValue('D' . $i, $p90);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "61-90 Hari")
                    ->setCellValue('C' . $i, $saldonya60)
                    ->setCellValue('D' . $i, $p60);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "31-60 Hari")
                    ->setCellValue('C' . $i, $saldonya30)
                    ->setCellValue('D' . $i, $p30);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "0-30 Hari	")
                    ->setCellValue('C' . $i, $saldonya0)
                    ->setCellValue('D' . $i, $p0);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Total Piutang Jatuh Tempo')
                    ->setCellValue('C' . $i, $saldonyajtp)
                    ->setCellValue('D' . $i, $pjtp);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Piutang Berjalan')
                    ->setCellValue('C' . $i, $saldojalan)
                    ->setCellValue('D' . $i, $pj);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Total Piutang Keseluruhan')
                    ->setCellValue('C' . $i, $tot)
                    ->setCellValue('D' . $i, $ptot);


                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'B' . $z . ':D' . $i);
                $spreadsheet->getActiveSheet()
                    ->getStyle('C' . $z . ':C' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $z . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'OPNAME_NOTA_' . @trim($e_area_name) . '_' . $date_to_nota . ".xls";
        } else if ($laporan == 'exp_opname_meterai') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);
            /* foreach (range('A', 'K') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            } */
            $spreadsheet->getActiveSheet()->mergeCells("A1:R1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:R2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:R3");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN OPNAME NOTA METERAI")
                ->setCellValue('A2', ($check_nota == 'nota') ? "Berdasarkan : Tanggal Nota ($date_to_nota)" : "Berdasarkan : Tanggal Jatuh Tempo ($date_to_nota)")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Nama Area Provinsi')
                ->setCellValue('C' . $h, 'No SJ')
                ->setCellValue('D' . $h, 'Tgl SJ')
                ->setCellValue('E' . $h, 'Tgl Terima SJ')
                ->setCellValue('F' . $h, 'No Nota')
                ->setCellValue('G' . $h, 'Tgl Nota')
                ->setCellValue('H' . $h, 'TOP')
                ->setCellValue('I' . $h, 'Tgl Jatuh Tempo')
                ->setCellValue('J' . $h, 'Nama Salesman')
                ->setCellValue('K' . $h, 'Kode Pelanggan')
                ->setCellValue('L' . $h, 'Nama Pelanggan')
                ->setCellValue('M' . $h, 'PKP')
                ->setCellValue('N' . $h, 'Bersih')
                ->setCellValue('O' . $h, 'Nilai Sisa')
                ->setCellValue('P' . $h, 'Info')
                ->setCellValue('Q' . $h, 'Status')
                ->setCellValue('R' . $h, 'Lama');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:R4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':R' . $h);
            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota, $periode = null, $i_supplier_group);
            if ($query->num_rows() > 0) {
                $i              = 6;
                $x              = 6;
                $nomor          = 1;
                $lama           = 0;
                $tot            = 0;
                $saldonya0      = 0;
                $saldonya30     = 0;
                $saldonya60     = 0;
                $saldonya90     = 0;
                $totalsaldonya  = 0;
                $saldonyajtp    = 0;
                $saldojalan     = 0;
                foreach ($query->result() as $row) {
                    $pecah1 = explode("-", $row->dto);
                    $date1  = $pecah1[2];
                    $month1 = $pecah1[1];
                    $year1  = $pecah1[0];
                    $jd1    = GregorianToJD($month1, $date1, $year1);
                    // $pecah2 = explode('-', ($check_nota == 'nota') ? $row->d_nota : $row->d_jatuh_tempo_top);
                    $pecah2 = explode('-', $row->d_jatuh_tempo_top);
                    $date2  = $pecah2[2];
                    $month2 = $pecah2[1];
                    $year2  = $pecah2[0];
                    $jd2    = GregorianToJD($month2, $date2, $year2);
                    $lama   = $jd1 - $jd2;
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area_name)
                        ->setCellValue('C' . $i, $row->i_sj)
                        ->setCellValue('D' . $i, Date::PHPToExcel($row->d_sj))
                        ->setCellValue('E' . $i, ($row->d_receive != null) ? Date::PHPToExcel($row->d_receive) : '-')
                        ->setCellValue('F' . $i, $row->i_nota)
                        ->setCellValue('G' . $i, Date::PHPToExcel($row->d_nota))
                        ->setCellValue('H' . $i, $row->n_customer_toplength)
                        ->setCellValue('I' . $i, Date::PHPToExcel($row->d_jatuh_tempo_top))
                        ->setCellValue('J' . $i, $row->e_salesman_name)
                        ->setCellValue('K' . $i, $row->codee)
                        ->setCellValue('L' . $i, $row->e_customer_name)
                        ->setCellValue('M' . $i, $row->pkp)
                        ->setCellValue('N' . $i, $row->netto)
                        ->setCellValue('O' . $i, $row->sisa)
                        ->setCellValue('P' . $i, $row->e_remark)
                        ->setCellValue('Q' . $i, $row->status)
                        ->setCellValue('R' . $i, $lama);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':R' . $i);
                    if ($lama > 0 && $lama <= 7) {
                        $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':R' . $i)->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('ACEAA4');
                    } elseif ($lama >= 8 && $lama <= 15) {
                        $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':R' . $i)->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('F0E680');
                    } elseif ($lama > 15) {
                        $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':R' . $i)->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('EAA4A5');
                    }
                    $totalsaldonya += $row->sisa;

                    if ($lama > 90) {
                        $saldonya90 += $row->sisa;
                    } elseif ($lama >= 61 && $lama <= 90) {
                        $saldonya60 += $row->sisa;
                    } elseif ($lama >= 31 && $lama <= 60) {
                        $saldonya30 += $row->sisa;
                    } elseif ($lama >= 0 && $lama <= 30) {
                        $saldonya0 += $row->sisa;
                    } elseif ($lama < 0) {
                        $saldojalan += $row->sisa;
                    }

                    $saldonyajtp  = ($totalsaldonya - $saldojalan);
                    $p90          = ($saldonya90 / $totalsaldonya);
                    $p60          = ($saldonya60 / $totalsaldonya);
                    $p30          = ($saldonya30 / $totalsaldonya);
                    $p0           = ($saldonya0 / $totalsaldonya);
                    $pjtp         = ($saldonyajtp / $totalsaldonya);
                    $pj           = ($saldojalan / $totalsaldonya);
                    $ptot         = ($totalsaldonya / $totalsaldonya);

                    $tot = $tot + $row->sisa;
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':E' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $x . ':O' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $i = $i + 2;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Kategori Keterlambatan')
                    ->setCellValue('C' . $i, 'Nilai Meterai')
                    ->setCellValue('D' . $i, 'Persentase');
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'B' . $i . ':D' . $i);

                $i = $i + 1;
                $z = $i;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "> 90 Hari")
                    ->setCellValue('C' . $i, $saldonya90)
                    ->setCellValue('D' . $i, $p90);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "61-90 Hari")
                    ->setCellValue('C' . $i, $saldonya60)
                    ->setCellValue('D' . $i, $p60);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "31-60 Hari")
                    ->setCellValue('C' . $i, $saldonya30)
                    ->setCellValue('D' . $i, $p30);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "0-30 Hari	")
                    ->setCellValue('C' . $i, $saldonya0)
                    ->setCellValue('D' . $i, $p0);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Total Meterai Jatuh Tempo')
                    ->setCellValue('C' . $i, $saldonyajtp)
                    ->setCellValue('D' . $i, $pjtp);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Meterai Berjalan')
                    ->setCellValue('C' . $i, $saldojalan)
                    ->setCellValue('D' . $i, $pj);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Total Meterai Keseluruhan')
                    ->setCellValue('C' . $i, $tot)
                    ->setCellValue('D' . $i, $ptot);


                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'B' . $z . ':D' . $i);
                $spreadsheet->getActiveSheet()
                    ->getStyle('C' . $z . ':C' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $z . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'OPNAME_NOTA_METERAI_' . @trim($e_area_name) . '_' . $date_to_nota . ".xls";
        } else if ($laporan == 'alokasi_bm') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);
            /* foreach (range('A', 'K') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            } */
            $spreadsheet->getActiveSheet()->mergeCells("A1:X1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:X2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:X3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:X4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN ALOKASI BANK MASUK" . @trim($e_coa_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Nama Area Provinsi')
                ->setCellValue('C' . $h, 'Kode Pelanggan')
                ->setCellValue('D' . $h, 'Nama Pelanggan')
                ->setCellValue('E' . $h, 'No Nota')
                ->setCellValue('F' . $h, 'Tgl Nota')
                ->setCellValue('G' . $h, 'TOP')
                ->setCellValue('H' . $h, 'Tgl Receive')
                ->setCellValue('I' . $h, 'Tgl Jth Tempo')
                ->setCellValue('J' . $h, 'Jenis Pembayaran')
                ->setCellValue('K' . $h, 'Transfer')
                ->setCellValue('L' . $h, 'Tunai')
                ->setCellValue('M' . $h, 'Giro')
                ->setCellValue('N' . $h, 'No. Recive Voucher')
                ->setCellValue('O' . $h, 'Tgl Terima Voucher')
                ->setCellValue('P' . $h, 'No Alokasi')
                ->setCellValue('Q' . $h, 'Tgl Alokasi')
                ->setCellValue('R' . $h, 'Jumlah Terima Voucher')
                ->setCellValue('S' . $h, 'Jumlah Alokasi')
                ->setCellValue('T' . $h, 'Lebih')
                ->setCellValue('U' . $h, 'Jumlah Nota')
                ->setCellValue('V' . $h, 'Sisa Nota')
                ->setCellValue('W' . $h, 'Keterangan :')
                ->setCellValue('X' . $h, 'No. DT');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:X4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':X' . $h);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area_name)
                        ->setCellValue('C' . $i, $row->codee)
                        ->setCellValue('D' . $i, $row->e_customer_name)
                        ->setCellValue('E' . $i, $row->i_document)
                        ->setCellValue('F' . $i, Date::PHPToExcel($row->d_document))
                        ->setCellValue('G' . $i, $row->n_customer_toplength)
                        ->setCellValue('H' . $i, Date::PHPToExcel($row->d_receive))
                        ->setCellValue('I' . $i, Date::PHPToExcel($row->d_jatuh_tempo))
                        ->setCellValue('J' . $i, $row->e_rv_refference_type_name)
                        ->setCellValue('K' . $i, $row->tf)
                        ->setCellValue('L' . $i, $row->tn)
                        ->setCellValue('M' . $i, $row->gr)
                        ->setCellValue('N' . $i, $row->i_rv_id)
                        ->setCellValue('O' . $i, Date::PHPToExcel($row->d_rv))
                        ->setCellValue('P' . $i, $row->i_alokasi_id)
                        ->setCellValue('Q' . $i, Date::PHPToExcel($row->d_alokasi))
                        ->setCellValue('R' . $i, $row->jumlahbm)
                        ->setCellValue('S' . $i, $row->jumlahalokasi)
                        ->setCellValue('T' . $i, $row->v_lebih)
                        ->setCellValue('U' . $i, $row->jumlah_nota)
                        ->setCellValue('V' . $i, $row->sisa_nota)
                        ->setCellValue('W' . $i, $row->e_remark)
                        ->setCellValue('X' . $i, $row->i_dt_id);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':X' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':F' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('O' . $x . ':O' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('Q' . $x . ':Q' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('R' . $x . ':V' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_ikhp') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);
            /* foreach (range('A', 'K') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            } */
            $spreadsheet->getActiveSheet()->mergeCells("A1:P1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:P2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:P3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:P4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN IKHP " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Tanggal DT')
                ->setCellValue('C' . $h, 'Tanggal Bayar')
                ->setCellValue('D' . $h, 'No. Referensi')
                ->setCellValue('E' . $h, 'No/Keterangan DT')
                ->setCellValue('F' . $h, 'Uraian')
                ->setCellValue('G' . $h, 'No. Perk')
                ->setCellValue('H' . $h, 'Penerimaan')
                ->setCellValue('J' . $h, 'Pengeluaran')
                ->setCellValue('L' . $h, 'Saldo Akhir')
                ->setCellValue('H' . ($h + 1), 'Tunai')
                ->setCellValue('I' . ($h + 1), 'Giro')
                ->setCellValue('J' . ($h + 1), 'Tunai')
                ->setCellValue('K' . ($h + 1), 'Giro')
                ->setCellValue('L' . ($h + 1), 'Tunai')
                ->setCellValue('M' . ($h + 1), 'Giro');
            $spreadsheet->getActiveSheet()->mergeCells("A$h:A" . ($h + 1));
            $spreadsheet->getActiveSheet()->mergeCells("B$h:B" . ($h + 1));
            $spreadsheet->getActiveSheet()->mergeCells("C$h:C" . ($h + 1));
            $spreadsheet->getActiveSheet()->mergeCells("D$h:D" . ($h + 1));
            $spreadsheet->getActiveSheet()->mergeCells("E$h:E" . ($h + 1));
            $spreadsheet->getActiveSheet()->mergeCells("F$h:F" . ($h + 1));
            $spreadsheet->getActiveSheet()->mergeCells("G$h:G" . ($h + 1));
            $spreadsheet->getActiveSheet()->mergeCells("H$h:I$h");
            $spreadsheet->getActiveSheet()->mergeCells("J$h:K$h");
            $spreadsheet->getActiveSheet()->mergeCells("L$h:M$h");

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':M' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false);

            if ($query->num_rows() > 0) {
                $i = 7;
                $x = 7;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, ($row->d_dt) ? Date::PHPToExcel($row->d_dt) : '')
                        ->setCellValue('C' . $i, Date::PHPToExcel($row->tanggal))
                        ->setCellValue('D' . $i, $row->kode)
                        ->setCellValue('E' . $i, $row->i_dt_id)
                        ->setCellValue('F' . $i, $row->e_remark)
                        ->setCellValue('G' . $i, $row->i_coa_area)
                        ->setCellValue('H' . $i, $row->debet_tunai)
                        ->setCellValue('I' . $i, $row->debet_giro)
                        ->setCellValue('J' . $i, $row->credit_tunai)
                        ->setCellValue('K' . $i, $row->credit_giro)
                        ->setCellValue('L' . $i, $row->saldo_akhir_tunai)
                        ->setCellValue('M' . $i, $row->saldo_akhir_giro);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':M' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('B' . $x . ':C' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':M' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_IKHP_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'ar-reportkartupiutang') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:K2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:K3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:K4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN KARTU PIUTANG " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Area')
                ->setCellValue('C' . $h, 'Kode Lang')
                ->setCellValue('D' . $h, 'Customer')
                ->setCellValue('E' . $h, 'Saldo Awal')
                ->setCellValue('F' . $h, 'Penjualan')
                ->setCellValue('G' . $h, 'Alokasi BM')
                ->setCellValue('H' . $h, 'Alokasi KN Retur')
                ->setCellValue('I' . $h, 'Alokasi KN')
                ->setCellValue('J' . $h, 'Alokasi HL')
                ->setCellValue('K' . $h, 'Saldo Akhir');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:K4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':K' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area)
                        ->setCellValue('C' . $i, $row->i_customer)
                        ->setCellValue('D' . $i, $row->e_customer_name)
                        ->setCellValue('E' . $i, $row->v_saldo_awal)
                        ->setCellValue('F' . $i, $row->v_nota)
                        ->setCellValue('G' . $i, $row->v_alokasi_bm)
                        ->setCellValue('H' . $i, $row->v_alokasi_kn_retur)
                        ->setCellValue('I' . $i, $row->v_alokasi_kn)
                        ->setCellValue('J' . $i, $row->v_alokasi_hl)
                        ->setCellValue('K' . $i, $row->v_saldo_akhir);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':K' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $i, "GRAND TOTAL")
                    ->setCellValue('E' . $i, "=SUM(E6:E$i)")
                    ->setCellValue('F' . $i, "=SUM(F6:F$i)")
                    ->setCellValue('G' . $i, "=SUM(G6:G$i)")
                    ->setCellValue('H' . $i, "=SUM(H6:H$i)")
                    ->setCellValue('I' . $i, "=SUM(I6:I$i)")
                    ->setCellValue('J' . $i, "=SUM(J6:J$i)")
                    ->setCellValue('K' . $i, "=SUM(K6:K$i)");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':K' . $i);
                $spreadsheet->getActiveSheet()->mergeCells("A$i:D$i");

                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':K' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'K') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_kartu_piutang_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'targetcollection') {
            $text = '';
            $_bulan = format_bulan($periode);
            $_bulan = substr($_bulan, 2);
            $text = 'Periode :' . $_bulan;

            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:J2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:J3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:J4");
            $h = 5;
            $h1 = $h + 1;
            $h2 = $h + 2;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "TARGET COLLECTION ")
                ->setCellValue('A2', "$text")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Area')
                ->setCellValue('C' . $h, 'Target')
                ->setCellValue('D' . $h, 'Belum Bayar')
                ->setCellValue('E' . $h, 'Realisasi')
                ->setCellValue('E' . $h1, 'Tidak Telat')
                ->setCellValue('G' . $h1, 'Telat')
                ->setCellValue('I' . $h1, 'Total')
                ->setCellValue('E' . $h2, 'Jumlah')
                ->setCellValue('F' . $h2, 'Persen')
                ->setCellValue('G' . $h2, 'Jumlah')
                ->setCellValue('H' . $h2, 'Persen')
                ->setCellValue('I' . $h2, 'Jumlah')
                ->setCellValue('J' . $h2, 'Persen');

            $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
            $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
            $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
            $spreadsheet->getActiveSheet()->mergeCells("D$h:D$h2");
            $spreadsheet->getActiveSheet()->mergeCells("E$h:J$h");
            $spreadsheet->getActiveSheet()->mergeCells("E$h1:F$h1");
            $spreadsheet->getActiveSheet()->mergeCells("G$h1:H$h1");
            $spreadsheet->getActiveSheet()->mergeCells("I$h1:J$h1");

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:J6');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:J$h2");

            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota, $periode, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 8;
                $x = 8;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area)
                        ->setCellValue('C' . $i, $row->v_target)
                        ->setCellValue('D' . $i, $row->v_belum_bayar)
                        ->setCellValue('E' . $i, $row->v_bayar)
                        ->setCellValue('F' . $i, $row->n_persen_bayar / 100)
                        ->setCellValue('G' . $i, $row->v_bayar_telat)
                        ->setCellValue('H' . $i, $row->n_persen_bayar_telat / 100)
                        ->setCellValue('I' . $i, $row->v_total)
                        ->setCellValue('J' . $i, $row->n_persen_total / 100);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':J' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('C' . $x . ':E' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':F' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':H' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':J' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);

                foreach (range('A', 'J') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'target_collection_' . $text . ".xls";
        } else if ($laporan == 'targetcollectionsalesman') {
            $text = '';
            $_bulan = format_bulan($periode);
            $_bulan = substr($_bulan, 2);
            $text = 'Periode :' . $_bulan;

            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:J2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:J3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:J4");
            $h = 5;
            $h1 = $h + 1;
            $h2 = $h + 2;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "TARGET COLLECTION SALESMAN")
                ->setCellValue('A2', "$text")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Sales')
                ->setCellValue('C' . $h, 'Target')
                ->setCellValue('D' . $h, 'Belum Bayar')
                ->setCellValue('E' . $h, 'Realisasi')
                ->setCellValue('E' . $h1, 'Tidak Telat')
                ->setCellValue('G' . $h1, 'Telat')
                ->setCellValue('I' . $h1, 'Total')
                ->setCellValue('E' . $h2, 'Jumlah')
                ->setCellValue('F' . $h2, 'Persen')
                ->setCellValue('G' . $h2, 'Jumlah')
                ->setCellValue('H' . $h2, 'Persen')
                ->setCellValue('I' . $h2, 'Jumlah')
                ->setCellValue('J' . $h2, 'Persen');

            $spreadsheet->getActiveSheet()->mergeCells("E$h:J$h");
            $spreadsheet->getActiveSheet()->mergeCells("E$h1:F$h1");
            $spreadsheet->getActiveSheet()->mergeCells("G$h1:H$h1");
            $spreadsheet->getActiveSheet()->mergeCells("I$h1:J$h1");

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:J6');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:J$h2");

            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota, $periode, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 8;
                $x = 8;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, trim($row->e_sales))
                        ->setCellValue('C' . $i, $row->v_target)
                        ->setCellValue('D' . $i, $row->v_sisa)
                        ->setCellValue('E' . $i, $row->v_tidak_telat)
                        ->setCellValue('F' . $i, $row->p_tidak_telat / 100)
                        ->setCellValue('G' . $i, $row->v_telat)
                        ->setCellValue('H' . $i, $row->p_telat / 100)
                        ->setCellValue('I' . $i, $row->v_realisasi)
                        ->setCellValue('J' . $i, $row->p_realisasi / 100);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':J' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('C' . $x . ':E' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':F' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':H' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':J' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);

                foreach (range('A', 'J') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Target_Collection_Salesman_' . $text . ".xls";
        } else if ($laporan == 'hitungplafon') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:N1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:N2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:N3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:N4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN HITUNG PLAFON")
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Area')
                ->setCellValue('C' . $h, 'Kode Customer')
                ->setCellValue('D' . $h, 'Customer')
                ->setCellValue('E' . $h, 'Tgl Join')
                ->setCellValue('F' . $h, 'TOP')
                ->setCellValue('G' . $h, 'Kategori')
                ->setCellValue('H' . $h, 'Index')
                ->setCellValue('I' . $h, 'Rata Telat')
                ->setCellValue('J' . $h, 'Total Penjualan')
                ->setCellValue('K' . $h, 'Max Penjualan')
                ->setCellValue('L' . $h, 'Rata Penjualan')
                ->setCellValue('M' . $h, 'Plafon Program')
                ->setCellValue('N' . $h, 'Plafon Sebelumnya');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:N4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':N' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area)
                        ->setCellValue('C' . $i, $row->i_customer)
                        ->setCellValue('D' . $i, $row->e_customer_name)
                        ->setCellValue('E' . $i, $row->d_signin)
                        ->setCellValue('F' . $i, $row->n_customer_toplength)
                        ->setCellValue('G' . $i, $row->e_kategori)
                        ->setCellValue('H' . $i, $row->n_index)
                        ->setCellValue('I' . $i, $row->n_ratatelat)
                        ->setCellValue('J' . $i, $row->v_totalpenjualan)
                        ->setCellValue('K' . $i, $row->v_maxpenjualan)
                        ->setCellValue('L' . $i, $row->v_ratapenjualan)
                        ->setCellValue('M' . $i, $row->v_plafonn)
                        ->setCellValue('N' . $i, $row->v_plafonsblmnya);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':N' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':N' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'M') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'laporan_hitung_plafon' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'daftar_bayar') {
            $index = 0;
            $title = 'Daftar Bayar';
            $spreadsheet->setActiveSheetIndex($index);
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->getActiveSheet()->setTitle($title);
            $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
            $spreadsheet->getActiveSheet()->mergeCells("A1:L1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:L2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:L3");
            $h = 5;
            $spreadsheet->setActiveSheetIndex($index)
                ->setCellValue('A1', $title)
                ->setCellValue('A2', check_constant('NmPerusahaan'))
                ->setCellValue('A3', "$date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Area')
                ->setCellValue('C' . $h, 'No. Nota')
                ->setCellValue('D' . $h, 'Tgl. Nota')
                ->setCellValue('E' . $h, 'No. SJ')
                ->setCellValue('F' . $h, 'Tgl. SJ')
                ->setCellValue('G' . $h, 'No. SPB')
                ->setCellValue('H' . $h, 'Tgl. SPB')
                ->setCellValue('I' . $h, 'Customer')
                ->setCellValue('J' . $h, 'Diskon')
                ->setCellValue('K' . $h, 'Nilai Nota')
                ->setCellValue('L' . $h, 'Sisa Nota');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:L4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:L$h");
            $spreadsheet->getActiveSheet()->freezePane("A6");
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);
            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex($index)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area)
                        ->setCellValue('C' . $i, $row->i_nota)
                        ->setCellValue('D' . $i, ($row->d_nota) ? Date::PHPToExcel($row->d_nota) : '')
                        ->setCellValue('E' . $i, $row->i_sj)
                        ->setCellValue('F' . $i, ($row->d_sj) ? Date::PHPToExcel($row->d_sj) : '')
                        ->setCellValue('G' . $i, $row->i_spb)
                        ->setCellValue('H' . $i, ($row->d_spb) ? Date::PHPToExcel($row->d_spb) : '')
                        ->setCellValue('I' . $i, trim($row->e_customer))
                        ->setCellValue('J' . $i, $row->v_diskon)
                        ->setCellValue('K' . $i, $row->v_bersih)
                        ->setCellValue('L' . $i, $row->v_sisa);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':L' . ($i - 1));
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':F' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':H' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                // TOTAL
                $xx = $i - 1;
                $spreadsheet->setActiveSheetIndex($index)
                    ->setCellValue('A' . $i, "GRAND TOTAL")
                    ->setCellValue('J' . $i, "=SUM(J$x:J$xx)")
                    ->setCellValue('K' . $i, "=SUM(K$x:K$xx)")
                    ->setCellValue('L' . $i, "=SUM(L$x:L$xx)");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':L' . $i);
                $spreadsheet->getActiveSheet()->mergeCells("A$i:I$i");

                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':L' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'L') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            }



            $index = 1;
            $spreadsheet->createSheet();
            $title = 'Daftar Bayar Detail';
            $spreadsheet->setActiveSheetIndex($index);
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->getActiveSheet()->setTitle($title);
            $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
            $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:J2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:J3");
            $h = 5;
            $spreadsheet->setActiveSheetIndex($index)
                ->setCellValue('A1', $title)
                ->setCellValue('A2', check_constant('NmPerusahaan'))
                ->setCellValue('A3', "$date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No. Nota')
                ->setCellValue('C' . $h, 'Tgl. Nota')
                ->setCellValue('D' . $h, 'Jumlah')
                ->setCellValue('E' . $h, 'No. Alokasi')
                ->setCellValue('F' . $h, 'Tgl. Alokasi')
                ->setCellValue('G' . $h, 'No. Referensi')
                ->setCellValue('H' . $h, 'Bank')
                ->setCellValue('I' . $h, 'Jumlah Bayar')
                ->setCellValue('J' . $h, 'Sisa');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:J4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:J$h");
            $spreadsheet->getActiveSheet()->freezePane("A6");
            $query = $this->mmaster->get_info($id_nota = 0, $date_from, $date_to);
            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex($index)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document)
                        ->setCellValue('C' . $i, ($row->d_document) ? Date::PHPToExcel($row->d_document) : '')
                        ->setCellValue('D' . $i, $row->v_bersih)
                        ->setCellValue('E' . $i, $row->i_alokasi_id)
                        ->setCellValue('F' . $i, ($row->d_alokasi) ? Date::PHPToExcel($row->d_alokasi) : '')
                        ->setCellValue('G' . $i, $row->i_rv_id)
                        ->setCellValue('H' . $i, trim($row->e_coa_name))
                        ->setCellValue('I' . $i, $row->v_jumlah)
                        ->setCellValue('J' . $i, $row->v_sisa);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':J' . ($i - 1));
                $spreadsheet->getActiveSheet()
                    ->getStyle('C' . $x . ':C' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':F' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                // TOTAL
                $xx = $i - 1;
                $spreadsheet->setActiveSheetIndex($index)
                    ->setCellValue('A' . $i, "GRAND TOTAL")
                    ->setCellValue('D' . $i, "=SUM(D$x:D$xx)")
                    ->setCellValue('I' . $i, "=SUM(I$x:I$xx)")
                    ->setCellValue('J' . $i, "=SUM(J$x:J$xx)");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':J' . $i);
                $spreadsheet->getActiveSheet()->mergeCells("A$i:C$i");

                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':J' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'J') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            }
            /** End Sheet */
            $nama_file = 'Laporan_Daftar_Bayar' . $date_from . "_" . $date_to . ".xls";
<<<<<<< HEAD
        } else if ($laporan == 'setor_tunai') {
            $index = 0;
            $title = 'Setor Tunai';
=======
        } else if ($laporan == 'keterlambatan_percustomer') {
            $index = 0;
            $title = 'Keterlambatan Percustomer';
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
            $spreadsheet->setActiveSheetIndex($index);
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->getActiveSheet()->setTitle($title);
            $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
<<<<<<< HEAD
            $spreadsheet->getActiveSheet()->mergeCells("A1:P1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:P2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:P3");
=======
            $spreadsheet->getActiveSheet()->mergeCells("A1:L1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:L2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:L3");
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
            $h = 5;
            $spreadsheet->setActiveSheetIndex($index)
                ->setCellValue('A1', $title)
                ->setCellValue('A2', check_constant('NmPerusahaan'))
<<<<<<< HEAD
                ->setCellValue('A3', "$date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Kode Area')
                ->setCellValue('C' . $h, 'Nama Area')
                ->setCellValue('D' . $h, 'Tgl. Setor')
                ->setCellValue('E' . $h, 'No. Setor')
                ->setCellValue('F' . $h, 'No. Tunai')
                ->setCellValue('G' . $h, 'Tgl. Tunai')
                ->setCellValue('H' . $h, 'Jumlah Setor')
                ->setCellValue('I' . $h, 'Jumlah Tunai')
                ->setCellValue('J' . $h, 'Jumlah Alokasi')
                ->setCellValue('K' . $h, 'Nama Pelanggan')
                ->setCellValue('L' . $h, 'No. Nota')
                ->setCellValue('M' . $h, 'Nilai Nota')
                ->setCellValue('N' . $h, 'Keterangan')
                ->setCellValue('O' . $h, 'Tanggal Input Setor')
                ->setCellValue('P' . $h, 'Tanggal Input Tunai');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:P4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:P$h");
=======
                ->setCellValue('A3', ($check_nota == 'nota') ? "Berdasarkan : Tanggal Nota ($date_to_nota)" : "Berdasarkan : Tanggal Jatuh Tempo ($date_to_nota)")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Kode Pelanggan')
                ->setCellValue('C' . $h, 'Nama Pelanggan')
                ->setCellValue('D' . $h, 'TOP')
                ->setCellValue('E' . $h, 'Saldo Piutang')
                ->setCellValue('F' . $h, 'Belum JT')
                ->setCellValue('G' . $h, '1-7')
                ->setCellValue('H' . $h, '8-30')
                ->setCellValue('I' . $h, '31-60')
                ->setCellValue('J' . $h, '61-90')
                ->setCellValue('K' . $h, '>90')
                ->setCellValue('L' . $h, 'Jenis Pelanggan');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:L4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:L$h");
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
            $spreadsheet->getActiveSheet()->freezePane("A6");
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);
            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex($index)
                        ->setCellValue('A' . $i, $nomor)
<<<<<<< HEAD
                        ->setCellValue('B' . $i, $row->i_area)
                        ->setCellValue('C' . $i, $row->e_area)
                        ->setCellValue('D' . $i, ($row->d_st) ? Date::PHPToExcel($row->d_st) : '')
                        ->setCellValue('E' . $i, $row->i_st_id)
                        ->setCellValue('F' . $i, ($row->d_tunai) ? Date::PHPToExcel($row->d_tunai) : '')
                        ->setCellValue('G' . $i, $row->i_tunai_id)
                        ->setCellValue('H' . $i, $row->v_setor)
                        ->setCellValue('I' . $i, $row->v_tunai)
                        ->setCellValue('J' . $i, $row->v_alokasi)
                        ->setCellValue('K' . $i, trim($row->e_customer_name))
                        ->setCellValue('L' . $i, $row->i_document)
                        ->setCellValue('M' . $i, $row->v_netto)
                        ->setCellValue('N' . $i, $row->e_remark)
                        ->setCellValue('O' . $i, $row->d_entry_setor)
                        ->setCellValue('P' . $i, $row->d_entry_tunai);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':P' . ($i - 1));
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':F' . $i)
=======
                        ->setCellValue('B' . $i, $row->codee)
                        ->setCellValue('C' . $i, $row->e_customer_name)
                        ->setCellValue('D' . $i, $row->n_customer_toplength)
                        ->setCellValue('E' . $i, $row->sisa)
                        ->setCellValue('F' . $i, $row->n_jt)
                        ->setCellValue('G' . $i, $row->n_1_7)
                        ->setCellValue('H' . $i, $row->n_8_30)
                        ->setCellValue('I' . $i, $row->n_31_60)
                        ->setCellValue('J' . $i, $row->n_61_90)
                        ->setCellValue('K' . $i, $row->n_greater_90)
                        ->setCellValue('L' . $i, $row->e_type_industry_name);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':L' . ($i - 1));
                // TOTAL
                $xx = $i - 1;
                $spreadsheet->setActiveSheetIndex($index)
                    ->setCellValue('A' . $i, "GRAND TOTAL")
                    ->setCellValue('E' . $i, "=SUM(E$x:E$xx)")
                    ->setCellValue('F' . $i, "=SUM(F$x:F$xx)")
                    ->setCellValue('G' . $i, "=SUM(G$x:G$xx)")
                    ->setCellValue('H' . $i, "=SUM(H$x:H$xx)")
                    ->setCellValue('I' . $i, "=SUM(I$x:I$xx)")
                    ->setCellValue('J' . $i, "=SUM(J$x:J$xx)")
                    ->setCellValue('K' . $i, "=SUM(K$x:K$xx)");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':L' . $i);
                $spreadsheet->getActiveSheet()->mergeCells("A$i:I$i");

                $spreadsheet->getActiveSheet()
                    ->getStyle('E' . $x . ':K' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'L') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            }



            $index = 1;
            $spreadsheet->createSheet();
            $title = 'Keterlamb. Percustomer Detail';
            $spreadsheet->setActiveSheetIndex($index);
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->getActiveSheet()->setTitle($title);
            $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
            $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:J2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:J3");
            $h = 5;
            $spreadsheet->setActiveSheetIndex($index)
                ->setCellValue('A1', $title)
                ->setCellValue('A2', check_constant('NmPerusahaan'))
                ->setCellValue('A3', ($check_nota == 'nota') ? "Berdasarkan : Tanggal Nota ($date_to_nota)" : "Berdasarkan : Tanggal Jatuh Tempo ($date_to_nota)")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No. Nota')
                ->setCellValue('C' . $h, 'Tgl. Nota')
                ->setCellValue('D' . $h, 'Tgl. JT')
                ->setCellValue('E' . $h, 'No. SJ')
                ->setCellValue('F' . $h, 'Jumlah Bayar')
                ->setCellValue('G' . $h, 'Sisa')
                ->setCellValue('H' . $h, 'Lama')
                ->setCellValue('I' . $h, 'TOP')
                ->setCellValue('J' . $h, 'Jenis');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:J4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:J$h");
            $spreadsheet->getActiveSheet()->freezePane("A6");
            $query = $this->mmaster->get_info_keterlambatan_percustomer(null, $date_to_nota, $check_nota, $check);
            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex($index)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_nota)
                        ->setCellValue('C' . $i, ($row->d_nota) ? Date::PHPToExcel($row->d_nota) : '')
                        ->setCellValue('D' . $i, ($row->d_jatuh_tempo_top) ? Date::PHPToExcel($row->d_jatuh_tempo_top) : '')
                        ->setCellValue('E' . $i, $row->i_sj)
                        ->setCellValue('F' . $i, $row->netto)
                        ->setCellValue('G' . $i, $row->sisa)
                        ->setCellValue('H' . $i, $row->lama)
                        ->setCellValue('I' . $i, $row->n_customer_toplength)
                        ->setCellValue('J' . $i, $row->e_type_industry_name);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':J' . ($i - 1));
                $spreadsheet->getActiveSheet()
                    ->getStyle('C' . $x . ':C' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':D' . $i)
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                // TOTAL
                $xx = $i - 1;
                $spreadsheet->setActiveSheetIndex($index)
                    ->setCellValue('A' . $i, "GRAND TOTAL")
<<<<<<< HEAD
                    ->setCellValue('H' . $i, "=SUM(H$x:H$xx)")
                    ->setCellValue('I' . $i, "=SUM(I$x:I$xx)")
                    ->setCellValue('J' . $i, "=SUM(J$x:J$xx)")
                    ->setCellValue('M' . $i, "=SUM(M$x:M$xx)");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':P' . $i);
                $spreadsheet->getActiveSheet()->mergeCells("A$i:G$i");

                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':J' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('M' . $x . ':M' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'M') as $columnID) {
=======
                    ->setCellValue('F' . $i, "=SUM(F$x:F$xx)")
                    ->setCellValue('G' . $i, "=SUM(G$x:G$xx)");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':J' . $i);
                $spreadsheet->getActiveSheet()->mergeCells("A$i:C$i");

                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':F' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'J') as $columnID) {
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            }
<<<<<<< HEAD
            $nama_file = 'Laporan_Setor_Tunai_' . $date_from . "_" . $date_to . ".xls";
=======
            /** End Sheet */
            $nama_file = 'Laporan_Keterlambatan_Percustomer' . $date_from . "_" . $date_to . ".xls";
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
        }

        $writer = new Xls($spreadsheet);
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
        $date_to_nota = formatYmd($this->input->get('date_to_nota'));
        $i_coa = $this->input->get('i_coa');
        $i_area = $this->input->get('i_area');
        $laporan = $this->input->get('laporan');
        $title = replace_space($this->input->get('title'));
        $check = $this->input->get('check');
        $check_nota = $this->input->get('check_nota');
        $periode = $this->input->get('periode');
        $i_supplier_group = $this->input->get('i_supplier_group');
        $response =  array(
            'folder' => $this->global['folder'],
            'laporan' => $laporan,
            'title' => $title,
            'd_from' => $date_from,
            'd_to' => $date_to,
            'd_to_nota' => $date_to_nota,
            'i_coa' => $i_coa,
            'i_area' => $i_area,
            'check' => $check,
            'check_nota' => $check_nota,
            'periode' => $periode,
            'i_supplier_group' => $i_supplier_group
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
        $date_to_nota = $this->input->get('date_to_nota');
        $i_coa = $this->input->get('i_coa');
        $i_area = $this->input->get('i_area');
        $check = decrypt_url($this->input->get('check'));
        $check_nota = $this->input->get('check_nota');
        $laporan = $this->input->get('laporan');
        $type = $this->input->get('type');
        $periode = $this->input->get('periode');
        $i_supplier_group = $this->input->get('i_supplier_group');
        /** End Parameter */

        $data   = [];
        $rows   = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, false, $check_nota, $periode, $i_supplier_group)->num_rows();
        $query  = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check, true, $check_nota, $periode, $i_supplier_group);
        $detail = [];
        if ($query->num_rows() > 0) {
            $no = 0;
            if ($laporan == 'exp_kas_bank') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'            => $no,
                        'area'          => $key->area,
                        'kode'          => $key->kode,
                        'tanggal'       => $key->tanggal,
                        'tanggal_bukti' => $key->tanggal_bukti,
                        'area_item'     => $key->area_item,
                        'e_remark'      => $key->e_remark,
                        'i_coa'         => $key->i_coa,
                        'e_coa_name'    => $key->e_coa_name,
                        'debet'         => number_format($key->debet),
                        'credit'        => number_format($key->credit),
                        'belance'       => number_format($key->belance),
                    );
                }
            } else if ($laporan == 'exp_kas_all') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'bln'            => $key->bln,
                        'e_coa_name_header' => $key->e_coa_name_header,
                        'area'          => $key->area,
                        'tanggal'       => $key->tanggal,
                        'kode'          => $key->kode,
                        'e_remark'      => $key->e_remark,
                        'i_coa'         => $key->i_coa,
                        'e_coa_name'    => $key->e_coa_name,
                        'debet'         => number_format($key->debet),
                        'credit'        => number_format($key->credit),
                        'belance'       => number_format($key->belance),
                    );
                }
            } else if ($laporan == 'exp_opname_nota') {
                $tot            = 0;
                $saldonya0      = 0;
                $saldonya30     = 0;
                $saldonya60     = 0;
                $saldonya90     = 0;
                $totalsaldonya  = 0;
                $saldonyajtp    = 0;
                $saldojalan     = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $pecah1 = explode("-", $key->dto);
                    $date1  = $pecah1[2];
                    $month1 = $pecah1[1];
                    $year1  = $pecah1[0];
                    $jd1    = GregorianToJD($month1, $date1, $year1);
                    // $pecah2 = explode('-', ($check_nota == 'nota') ? $key->d_nota : $key->d_jatuh_tempo_top);
                    $pecah2 = explode('-', $key->d_jatuh_tempo_top);
                    $date2  = $pecah2[2];
                    $month2 = $pecah2[1];
                    $year2  = $pecah2[0];
                    $jd2    = GregorianToJD($month2, $date2, $year2);
                    $lama   = $jd1 - $jd2;
                    if ($lama > 0 && $lama <= 7) {
                        $data = "<span class='badge rounded-pill bg-success'>" . $lama . "</span>";
                    } elseif ($lama >= 8 && $lama <= 15) {
                        $data = "<span class='badge rounded-pill bg-warning'>" . $lama . "</span>";
                    } elseif ($lama > 15) {
                        $data = "<span class='badge rounded-pill bg-danger'>" . $lama . "</span>";
                    } else {
                        $data = "<span class='badge rounded-pill bg-secondary'>" . $lama . "</span>";
                    }
                    $detail[] = array(
                        'id'                    => $no,
                        'e_area_name'           => $key->e_area_name,
                        'i_sj'                  => $key->i_sj,
                        'd_sj'                  => $key->d_sj,
                        'i_nota'                => $key->i_nota,
                        'd_nota'                => $key->d_nota,
                        'n_customer_toplength'  => $key->n_customer_toplength,
                        'n_toleransi_pusat'     => $key->n_toleransi_pusat,
                        'd_jatuh_tempo_top'     => $key->d_jatuh_tempo_top,
                        'e_salesman_name'       => $key->e_salesman_name,
                        'codee'                 => $key->codee,
                        'e_customer_name'       => $key->e_customer_name,
                        'pkp'                   => $key->pkp,
                        'netto'                 => 'Rp ' . number_format((float) $key->netto),
                        'sisa'                  => 'Rp ' . number_format((float) $key->sisa),
                        'e_remark'              => $key->e_remark,
                        'status'                => $key->status,
                        'v_lama'                => $data,
                        'd_receive'             => $key->d_receive
                    );
                    $totalsaldonya += $key->sisa;

                    if ($lama > 90) {
                        $saldonya90 += $key->sisa;
                    } elseif ($lama >= 61 && $lama <= 90) {
                        $saldonya60 += $key->sisa;
                    } elseif ($lama >= 31 && $lama <= 60) {
                        $saldonya30 += $key->sisa;
                    } elseif ($lama >= 0 && $lama <= 30) {
                        $saldonya0 += $key->sisa;
                    } elseif ($lama < 0) {
                        $saldojalan += $key->sisa;
                    }

                    $saldonyajtp  = ($totalsaldonya - $saldojalan);
                    $p90          = ($saldonya90 / $totalsaldonya) * 100;
                    $p60          = ($saldonya60 / $totalsaldonya) * 100;
                    $p30          = ($saldonya30 / $totalsaldonya) * 100;
                    $p0           = ($saldonya0 / $totalsaldonya) * 100;
                    $pjtp         = ($saldonyajtp / $totalsaldonya);
                    $pj           = ($saldojalan / $totalsaldonya) * 100;
                    $ptot         = ($totalsaldonya / $totalsaldonya) * 100;

                    $tot = $tot + $key->sisa;
                }

                $data = [
                    [
                        'id'                    => '',
                        'e_area_name'           => '<strong>Kategori Keterlambatan</strong>',
                        'i_sj'                  => '<strong>Nilai Piutang</strong>',
                        'd_sj'                  => '<strong>Persentase</strong>',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '> 90 Hari',
                        'i_sj'                  => number_format($saldonya90),
                        'd_sj'                  => round($p90, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '61-90 Hari',
                        'i_sj'                  => number_format($saldonya60),
                        'd_sj'                  => round($p60, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '31-60 Hari',
                        'i_sj'                  => number_format($saldonya30),
                        'd_sj'                  => round($p30, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '0-30 Hari',
                        'i_sj'                  => number_format($saldonya0),
                        'd_sj'                  => round($p0, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => 'Total Piutang Jatuh Tempo',
                        'i_sj'                  => number_format($saldonyajtp),
                        'd_sj'                  => round($pjtp, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => 'Piutang Berjalan',
                        'i_sj'                  => number_format($saldojalan),
                        'd_sj'                  => round($pj, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => 'Total Piutang Keseluruhan',
                        'i_sj'                  => number_format($tot),
                        'd_sj'                  => round($ptot, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                ];

                $detail = array_merge($detail, $data);
            } else if ($laporan == 'exp_opname_meterai') {
                $tot            = 0;
                $saldonya0      = 0;
                $saldonya30     = 0;
                $saldonya60     = 0;
                $saldonya90     = 0;
                $totalsaldonya  = 0;
                $saldonyajtp    = 0;
                $saldojalan     = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $pecah1 = explode("-", $key->dto);
                    $date1  = $pecah1[2];
                    $month1 = $pecah1[1];
                    $year1  = $pecah1[0];
                    $jd1    = GregorianToJD($month1, $date1, $year1);
                    // $pecah2 = explode('-', ($check_nota == 'nota') ? $key->d_nota : $key->d_jatuh_tempo_top);
                    $pecah2 = explode('-', $key->d_jatuh_tempo_top);
                    $date2  = $pecah2[2];
                    $month2 = $pecah2[1];
                    $year2  = $pecah2[0];
                    $jd2    = GregorianToJD($month2, $date2, $year2);
                    $lama   = $jd1 - $jd2;
                    if ($lama > 0 && $lama <= 7) {
                        $data = "<span class='badge rounded-pill bg-success'>" . $lama . "</span>";
                    } elseif ($lama >= 8 && $lama <= 15) {
                        $data = "<span class='badge rounded-pill bg-warning'>" . $lama . "</span>";
                    } elseif ($lama > 15) {
                        $data = "<span class='badge rounded-pill bg-danger'>" . $lama . "</span>";
                    } else {
                        $data = "<span class='badge rounded-pill bg-secondary'>" . $lama . "</span>";
                    }
                    $detail[] = array(
                        'id'                    => $no,
                        'e_area_name'           => $key->e_area_name,
                        'i_sj'                  => $key->i_sj,
                        'd_sj'                  => $key->d_sj,
                        'i_nota'                => $key->i_nota,
                        'd_nota'                => $key->d_nota,
                        'n_customer_toplength'  => $key->n_customer_toplength,
                        'n_toleransi_pusat'     => $key->n_toleransi_pusat,
                        'd_jatuh_tempo_top'     => $key->d_jatuh_tempo_top,
                        'e_salesman_name'       => $key->e_salesman_name,
                        'codee'                 => $key->codee,
                        'e_customer_name'       => $key->e_customer_name,
                        'pkp'                   => $key->pkp,
                        'netto'                 => 'Rp ' . number_format((float) $key->netto),
                        'sisa'                  => 'Rp ' . number_format((float) $key->sisa),
                        'e_remark'              => $key->e_remark,
                        'status'                => $key->status,
                        'v_lama'                => $data,
                        'd_receive'             => $key->d_receive
                    );
                    $totalsaldonya += $key->sisa;

                    if ($lama > 90) {
                        $saldonya90 += $key->sisa;
                    } elseif ($lama >= 61 && $lama <= 90) {
                        $saldonya60 += $key->sisa;
                    } elseif ($lama >= 31 && $lama <= 60) {
                        $saldonya30 += $key->sisa;
                    } elseif ($lama >= 0 && $lama <= 30) {
                        $saldonya0 += $key->sisa;
                    } elseif ($lama < 0) {
                        $saldojalan += $key->sisa;
                    }

                    $saldonyajtp  = ($totalsaldonya - $saldojalan);
                    $p90          = ($saldonya90 / $totalsaldonya) * 100;
                    $p60          = ($saldonya60 / $totalsaldonya) * 100;
                    $p30          = ($saldonya30 / $totalsaldonya) * 100;
                    $p0           = ($saldonya0 / $totalsaldonya) * 100;
                    $pjtp         = ($saldonyajtp / $totalsaldonya);
                    $pj           = ($saldojalan / $totalsaldonya) * 100;
                    $ptot         = ($totalsaldonya / $totalsaldonya) * 100;

                    $tot = $tot + $key->sisa;
                }

                $data = [
                    [
                        'id'                    => '',
                        'e_area_name'           => '<strong>Kategori Keterlambatan</strong>',
                        'i_sj'                  => '<strong>Nilai Meterai</strong>',
                        'd_sj'                  => '<strong>Persentase</strong>',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '> 90 Hari',
                        'i_sj'                  => number_format($saldonya90),
                        'd_sj'                  => round($p90, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '61-90 Hari',
                        'i_sj'                  => number_format($saldonya60),
                        'd_sj'                  => round($p60, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '31-60 Hari',
                        'i_sj'                  => number_format($saldonya30),
                        'd_sj'                  => round($p30, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '0-30 Hari',
                        'i_sj'                  => number_format($saldonya0),
                        'd_sj'                  => round($p0, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => 'Total Meterai Jatuh Tempo',
                        'i_sj'                  => number_format($saldonyajtp),
                        'd_sj'                  => round($pjtp, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => 'Meterai Berjalan',
                        'i_sj'                  => number_format($saldojalan),
                        'd_sj'                  => round($pj, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => 'Total Meterai Keseluruhan',
                        'i_sj'                  => number_format($tot),
                        'd_sj'                  => round($ptot, 0) . '%',
                        'i_nota'                => '',
                        'd_nota'                => '',
                        'n_customer_toplength'  => '',
                        'n_toleransi_pusat'     => '',
                        'd_jatuh_tempo_top'     => '',
                        'e_salesman_name'       => '',
                        'codee'                 => '',
                        'e_customer_name'       => '',
                        'pkp'                   => '',
                        'netto'                 => '',
                        'sisa'                  => '',
                        'e_remark'              => '',
                        'status'                => '',
                        'v_lama'                => '',
                    ],
                ];

                $detail = array_merge($detail, $data);
            } else if ($laporan == 'exp_ikhp') {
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
            } else if ($laporan == 'alokasi_bm') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                        => $no,
                        'area'                      => $key->e_area_name,
                        'kode'                      => $key->codee,
                        'nama'                      => $key->e_customer_name,
                        'i_nota'                    => $key->i_document,
                        'd_nota'                    => $key->d_document,
                        'e_rv_refference_type_name' => $key->e_rv_refference_type_name,
                        'tf'                        => $key->tf,
                        'tn'                        => $key->tn,
                        'gr'                        => $key->gr,
                        'i_rv_id'                   => $key->i_rv_id,
                        'd_rv'                      => $key->d_rv,
                        'i_alokasi_id'              => $key->i_alokasi_id,
                        'd_alokasi'                 => $key->d_alokasi,
                        'jumlahbm'                  => number_format($key->jumlahbm),
                        'jumlahalokasi'             => number_format($key->jumlahalokasi),
                        'v_lebih'                   => number_format($key->v_lebih),
                        'jumlah_nota'               => number_format($key->jumlah_nota),
                        'sisa_nota'                 => number_format($key->sisa_nota),
                        'e_remark'                  => $key->e_remark,
                        'i_dt_id'                   => $key->i_dt_id,
                    );
                }
            } else if ($laporan == 'ar-reportkartupiutang') {
                // summary
                $t_saldo_awal = 0;
                $t_nota = 0;
                $t_alokasi_bm = 0;
                $t_alokasi_kn_retur = 0;
                $t_alokasi_kn = 0;
                $t_alokasi_hl = 0;
                $t_saldo_akhir = 0;

                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'e_area' => $key->e_area,
                        'i_customer' => $key->i_customer,
                        'e_customer_name' => $key->e_customer_name,
                        'v_saldo_awal' => "<span class='text-right'>" . number_format($key->v_saldo_awal) . "</span>",
                        'v_nota' => "<span class='text-right'>" . number_format($key->v_nota) . "</span>",
                        'v_alokasi_bm' => "<span class='text-right'>" . number_format($key->v_alokasi_bm) . "</span>",
                        'v_alokasi_kn_retur' => "<span class='text-right'>" . number_format($key->v_alokasi_kn_retur) . "</span>",
                        'v_alokasi_kn' => "<span class='text-right'>" . number_format($key->v_alokasi_kn) . "</span>",
                        'v_alokasi_hl' => "<span class='text-right'>" . number_format($key->v_alokasi_hl) . "</span>",
                        'v_saldo_akhir' => "<span class='text-right'>" . number_format($key->v_saldo_akhir) . "</span>",
                    );

                    $t_saldo_awal += $key->v_saldo_awal;
                    $t_nota += $key->v_nota;
                    $t_alokasi_bm += $key->v_alokasi_bm;
                    $t_alokasi_kn_retur += $key->v_alokasi_kn_retur;
                    $t_alokasi_kn += $key->v_alokasi_kn;
                    $t_alokasi_hl += $key->v_alokasi_hl;
                    $t_saldo_akhir += $key->v_saldo_akhir;
                }

                $total = [
                    'id' => '#',
                    'e_area' => 'Total',
                    'i_customer' => '',
                    'e_customer_name' => '',
                    'v_saldo_awal' => "<span class='text-right'>" . number_format($t_saldo_awal) . "</span>",
                    'v_nota' => "<span class='text-right'>" . number_format($t_nota) . "</span>",
                    'v_alokasi_bm' => "<span class='text-right'>" . number_format($t_alokasi_bm) . "</span>",
                    'v_alokasi_kn_retur' => "<span class='text-right'>" . number_format($t_alokasi_kn_retur) . "</span>",
                    'v_alokasi_kn' => "<span class='text-right'>" . number_format($t_alokasi_kn) . "</span>",
                    'v_alokasi_hl' => "<span class='text-right'>" . number_format($t_alokasi_hl) . "</span>",
                    'v_saldo_akhir' => "<span class='text-right'>" . number_format($t_saldo_akhir) . "</span>",
                ];

                array_unshift($detail, $total);
            } else if ($laporan == 'targetcollection') {
                // summary
                $t_target = 0;
                $t_belum_bayar = 0;
                $t_bayar = 0;
                $t_bayar_telat = 0;
                $t_total = 0;

                foreach ($query->result() as $key) {
                    $no++;

                    /** action detail */
                    $url = base_url('export_keuangan/cform/target_collection_detail');
                    $action = '';
                    $action .= "<a href=\"$url/$key->id_area/$periode/nota\" target=\"_blank\" title='Detail Per Nota'><i class='ti-folder text-success me-2 fa-lg'></i></a>";
                    $action .= "<a href=\"$url/$key->id_area/$periode/sales\" target=\"_blank\" title='Detail Per Sales'><i class='ti-user text-success me-2 fa-lg'></i></a>";

                    $detail[] = array(
                        'id' => $no,
                        'e_area' => $key->e_area,
                        'v_target' => "<span class='text-right'>Rp. " . number_format($key->v_target) . "</span>",
                        'v_belum_bayar' => "<span class='text-right'>Rp. " . number_format($key->v_belum_bayar) . "</span>",
                        'v_bayar' => "<span class='text-right'>Rp. " . number_format($key->v_bayar) . "</span>",
                        'n_persen_bayar' => "<span class='text-right'>" . number_format($key->n_persen_bayar, 2) . "%</span>",
                        'v_bayar_telat' => "<span class='text-right'>Rp. " . number_format($key->v_bayar_telat) . "</span>",
                        'n_persen_bayar_telat' => "<span class='text-right'>" . number_format($key->n_persen_bayar_telat, 2) . "%</span>",
                        'v_total' => "<span class='text-right'>Rp. " . number_format($key->v_total) . "</span>",
                        'n_persen_total' => "<span class='text-right'>" . number_format($key->n_persen_total, 2) . "%</span>",
                        'action' => $action
                    );

                    $t_target += $key->v_target;
                    $t_belum_bayar += $key->v_belum_bayar;
                    $t_bayar += $key->v_bayar;
                    $t_bayar_telat += $key->v_bayar_telat;
                    $t_total += $key->v_total;
                }

                /** fix error division by zero */
                if ($t_target <= 0) {
                    $t_target = 1;
                }

                $total = [
                    'id' => '#',
                    'e_area' => '',
                    'v_target' => "<span class='text-right'>Rp. " . number_format($t_target) . "</span>",
                    'v_belum_bayar' => "<span class='text-right'>Rp. " . number_format($t_belum_bayar) . "</span>",
                    'v_bayar' => "<span class='text-right'>Rp. " . number_format($t_bayar) . "</span>",
                    'n_persen_bayar' => "<span class='text-right'>" . number_format(100 * $t_bayar / $t_target, 2) . "%</span>",
                    'v_bayar_telat' => "<span class='text-right'>Rp. " . number_format($t_bayar_telat) . "</span>",
                    'n_persen_bayar_telat' => "<span class='text-right'>" . number_format(100 * $t_bayar_telat / $t_target, 2) . "%</span>",
                    'v_total' => "<span class='text-right'>Rp. " . number_format($t_total) . "</span>",
                    'n_persen_total' => "<span class='text-right'>" . number_format(100 * $t_total / $t_target, 2) . "%</span>",
                ];

                array_unshift($detail, $total);
            } else if ($laporan == 'targetcollectionsalesman') {
                // summary
                $t_target = 0;
                $t_belum_bayar = 0;
                $t_bayar = 0;
                $t_bayar_telat = 0;
                $t_total = 0;

                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'e_area' => $key->e_sales,
                        'v_target' => "<span class='text-right'>" . number_format($key->v_target) . "</span>",
                        'v_belum_bayar' => "<span class='text-right'>" . number_format($key->v_sisa) . "</span>",
                        'v_bayar' => "<span class='text-right'>" . number_format($key->v_tidak_telat) . "</span>",
                        'n_persen_bayar' => "<span class='text-right'>" . number_format($key->p_tidak_telat, 2) . "</span>",
                        'v_bayar_telat' => "<span class='text-right'>" . number_format($key->v_telat) . "</span>",
                        'n_persen_bayar_telat' => "<span class='text-right'>" . number_format($key->p_telat, 2) . "</span>",
                        'v_total' => "<span class='text-right'>" . number_format($key->v_realisasi) . "</span>",
                        'n_persen_total' => "<span class='text-right'>" . number_format($key->p_realisasi, 2) . "</span>"
                    );

                    $t_target += $key->v_target;
                    $t_belum_bayar += $key->v_sisa;
                    $t_bayar += $key->v_tidak_telat;
                    $t_bayar_telat += $key->v_telat;
                    $t_total += $key->v_realisasi;
                }

                /** fix error division by zero */
                if ($t_target <= 0) {
                    $t_target = 1;
                }

                $total = [
                    'id' => '#',
                    'e_area' => '',
                    'v_target' => "<span class='text-right'>" . number_format($t_target) . "</span>",
                    'v_belum_bayar' => "<span class='text-right'>" . number_format($t_belum_bayar) . "</span>",
                    'v_bayar' => "<span class='text-right'>" . number_format($t_bayar) . "</span>",
                    'n_persen_bayar' => "<span class='text-right'>" . number_format(100 * $t_bayar / $t_target, 2) . "</span>",
                    'v_bayar_telat' => "<span class='text-right'>" . number_format($t_bayar_telat) . "</span>",
                    'n_persen_bayar_telat' => "<span class='text-right'>" . number_format(100 * $t_bayar_telat / $t_target, 2) . "</span>",
                    'v_total' => "<span class='text-right'>" . number_format($t_total) . "</span>",
                    'n_persen_total' => "<span class='text-right'>" . number_format(100 * $t_total / $t_target, 2) . "</span>",
                ];

                array_unshift($detail, $total);
            } else if ($laporan == 'hitungplafon') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id_area' => $no,
                        'e_area' => $key->e_area,
                        'i_customer' => $key->i_customer,
                        'e_customer_name' => $key->e_customer_name,
                        'd_signin' => $key->d_signin,
                        'n_customer_toplength' => "<span class='text-right'>" . $key->n_customer_toplength . "</span>",
                        'e_kategori' => "<span class='text-right'>" . $key->e_kategori . "</span>",
                        'n_index' => "<span class='text-right'>" . $key->n_index . "</span>",
                        'n_ratatelat' => "<span class='text-right'>" . $key->n_ratatelat . "</span>",
                        'v_totalpenjualan' => "<span class='text-right'>" . number_format($key->v_totalpenjualan) . "</span>",
                        'v_maxpenjualan' => "<span class='text-right'>" . number_format($key->v_maxpenjualan, 2) . "</span>",
                        'v_ratapenjualan' => "<span class='text-right'>" . number_format($key->v_ratapenjualan) . "</span>",
                        'v_plafonn' => "<span class='text-right'>" . number_format($key->v_plafonn, 2) . "</span>",
                        'v_plafonsblmnya' => "<span class='text-right'>" . number_format($key->v_plafonsblmnya, 2) . "</span>"
                    );
                }
            } else if ($laporan == 'daftar_bayar') {
                // summary
                $t_diskon = 0;
                $t_bersih = 0;
                $t_sisa = 0;

                foreach ($query->result() as $key) {
                    $no++;

                    /** action detail */
                    $url = base_url('export_keuangan/cform/target_collection_detail');
                    $action = '';
                    $action .= "<a href=\"#\" onclick='show_detail(\"$key->id\", \"$key->i_nota\"); return false;' title='Detail'><i class='ti-eye text-success me-2 fa-lg'></i></a>";

                    $detail[] = array(
                        'id' => $no,
                        'e_area' => $key->e_area,
                        'i_nota' => $key->i_nota,
                        'd_nota' => $key->d_nota,
                        'i_sj' => $key->i_sj,
                        'd_sj' => $key->d_sj,
                        'i_spb' => $key->i_spb,
                        'd_spb' => $key->d_spb,
                        'e_customer' => $key->e_customer,
                        'v_diskon' => "Rp. " . number_format($key->v_diskon),
                        'v_bersih' => "Rp. " . number_format($key->v_bersih),
                        'v_sisa' => "Rp. " . number_format($key->v_sisa),
                        'action' => $action
                    );

                    $t_diskon += $key->v_diskon;
                    $t_bersih += $key->v_bersih;
                    $t_sisa += $key->v_sisa;
                }


                $total = [
                    'id' => '#',
                    'e_area' => 'Total',
                    'v_diskon' => "Rp. " . number_format($t_diskon),
                    'v_bersih' => "Rp. " . number_format($t_bersih),
                    'v_sisa' => "Rp. " . number_format($t_sisa),
                ];

                array_unshift($detail, $total);
<<<<<<< HEAD
            }  else if ($laporan == 'setor_tunai') {
                // summary
                $v_setor = 0;
                $v_tunai = 0;
                $v_alokasi = 0;
                $v_netto = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'i_area' => $key->i_area,
                        'e_area' => $key->e_area,
                        'd_st' => $key->d_st,
                        'i_st_id' => $key->i_st_id,
                        'd_tunai' => $key->d_tunai,
                        'i_tunai_id' => $key->i_tunai_id,
                        'v_setor' => "Rp. " . number_format($key->v_setor),
                        'v_tunai' => "Rp. " . number_format($key->v_tunai),
                        'v_alokasi' => "Rp. " . number_format($key->v_alokasi),
                        'e_customer_name' => $key->e_customer_name,
                        'i_document' => $key->i_document,
                        'v_netto' => "Rp. " . number_format($key->v_netto),
                        'e_remark' => $key->e_remark,
                        'd_entry_setor' => $key->d_entry_setor,
                        'd_entry_tunai' => $key->d_entry_tunai,
                    );

                    $v_setor += $key->v_setor;
                    $v_tunai += $key->v_tunai;
                    $v_alokasi += $key->v_alokasi;
                    $v_netto += $key->v_netto;
=======
            } else if ($laporan == 'keterlambatan_percustomer') {
                // summary
                $t_sisa_piutang = 0;
                $t_jt = 0;
                $t_1_7 = 0;
                $t_8_30 = 0;
                $t_31_60 = 0;
                $t_61_90 = 0;
                $t_greater_90 = 0;

                foreach ($query->result() as $key) {
                    $no++;

                    /** action detail */
                    $action = '';
                    $action .= "<a href=\"#\" onclick='show_detail_keterlambatan_percustomer(\"$key->id_customer\", \"$key->codee\", \"$key->e_customer_name\", \"$date_to_nota\", \"$check_nota\", \"$check\"); return false;' title='Detail'><i class='ti-eye text-success me-2 fa-lg'></i></a>";

                    $detail[] = array(
                        'id' => $no,
                        'i_customer' => $key->codee,
                        'e_customer_name' => $key->e_customer_name,
                        'n_customer_toplength' => $key->n_customer_toplength,
                        'sisa_piutang' => "Rp. " . number_format($key->sisa),
                        'n_jt' => "Rp. " . number_format($key->n_jt),
                        'n_1_7' => "Rp. " . number_format($key->n_1_7),
                        'n_8_30' => "Rp. " . number_format($key->n_8_30),
                        'n_31_60' => "Rp. " . number_format($key->n_31_60),
                        'n_61_90' => "Rp. " . number_format($key->n_61_90),
                        'n_greater_90' => "Rp. " . number_format($key->n_greater_90),
                        'e_type_industry_name' => $key->e_type_industry_name,
                        'action' => $action
                    );

                    $t_sisa_piutang += $key->sisa;
                    $t_jt += $key->n_jt;
                    $t_1_7 += $key->n_1_7;
                    $t_8_30 += $key->n_8_30;
                    $t_31_60 += $key->n_31_60;
                    $t_61_90 += $key->n_61_90;
                    $t_greater_90 += $key->n_greater_90;
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
                }


                $total = [
                    'id' => '#',
                    'e_area' => 'Total',
<<<<<<< HEAD
                    'v_setor' => "Rp. " . number_format($v_setor),
                    'v_tunai' => "Rp. " . number_format($v_tunai),
                    'v_alokasi' => "Rp. " . number_format($v_alokasi),
                    'v_netto' => "Rp. " . number_format($v_netto),
=======
                    'sisa_piutang' => "Rp. " . number_format($t_sisa_piutang),
                    'n_jt' => "Rp. " . number_format($t_jt),
                    'n_1_7' => "Rp. " . number_format($t_1_7),
                    'n_8_30' => "Rp. " . number_format($t_8_30),
                    'n_31_60' => "Rp. " . number_format($t_31_60),
                    'n_61_90' => "Rp. " . number_format($t_61_90),
                    'n_greater_90' => "Rp. " . number_format($t_greater_90),
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
                ];

                array_unshift($detail, $total);
            } // end if            
        }

        if ($query->num_rows() <= 0 and $laporan == 'exp_ikhp') {
            $detail[] = [
                'no' => '-',
                'd_dt' => '',
                'tanggal' => '',
                'kode' => '',
                'i_dt_id' => '',
                'e_remark' => 'SALDO AWAL (TUNAI & GIRO)',
                'i_coa_area' => '',
                'debet_tunai' => 0,
                'debet_giro' => 0,
                'credit_tunai' => 0,
                'credit_giro' => 0,
                'saldo_akhir_tunai' => 0,
                'saldo_akhir_giro' => 0,
            ];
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
        $i_coa = $this->uri->segment(8);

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
        }else if ($laporan == 'exp_kas_bank') {
            $company = $this->mmaster->get_company($this->id_company);
            $area = $this->mmaster->get_area_by_coa($i_coa);
            $query = $this->mmaster->data('', null, null, $d_from, $d_to, null, $i_coa, $i_area, $laporan, null, '6', false);
            $no = 0;
            $detail = [];
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'no'         => $no,
                    'tanggal'    => $key->tanggal_bukti,
                    'e_remark'   => $key->e_remark,
                    'debet'      => number_format($key->debet),
                    'credit'     => number_format($key->credit),
                    'belance'    => number_format($key->belance),
                );
            }

            $data = [
                'company' => $company->row(),
                'area' => $area->row(),
                'd_from' => $d_from,
                'd_to' => $d_to,
                'detail' => $detail
            ];
            return $this->load->view($this->global['folder'] . '/vform_print_exp_lkh', $data);
        }


        $this->load->view($this->global['folder'] . '/vform_error');
    }

    public function target_collection_detail()
    {
        $id_area = $this->uri->segment(4);
        $periode = $this->uri->segment(5);
        $type = $this->uri->segment(6);

        $title = 'Detail Target Collection By ' . ucwords($type);

        $data = [
            'id_area' => $id_area,
            'periode' => $periode,
            'type' => $type,
            'title' => $title
        ];

        $this->load->view($this->global['folder'] . '/_target_collection_detail', $data);
    }

    public function target_collection_detail_ajax()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $id_area = $this->input->get('id_area');
        $type = $this->input->get('type');
        $periode = $this->input->get('periode');
        /** End Parameter */

        $data   = [];
        $rows   = $this->mmaster->target_collection_detail($search, $offset, $limit, $date_from = null, $date_to = null, $date_to_nota = null, $i_coa = null, $id_area, $laporan = null, $type, $check = null, false, $check_nota = null, $periode)->num_rows();
        $query  = $this->mmaster->target_collection_detail($search, $offset, $limit, $date_from = null, $date_to = null, $date_to_nota = null, $i_coa = null, $id_area, $laporan = null, $type, $check = null, true, $check_nota = null, $periode);

        // summary
        $no = 0;
        $t_target = 0;
        $t_belum_bayar = 0;
        $t_bayar = 0;
        $t_bayar_telat = 0;
        $t_total = 0;

        // result type nota
        if ($type == 'nota') {
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'id' => $no,
                    'e_area' => $key->e_area,
                    'e_customer_name' => $key->e_customer_name,
                    'd_document' => $key->d_document,
                    'i_document' => $key->i_document,
                    'v_target' => "<span class='text-right'>" . number_format($key->v_target) . "</span>",
                    'v_belum_bayar' => "<span class='text-right'>" . number_format($key->v_belum_bayar) . "</span>",
                    'v_bayar' => "<span class='text-right'>" . number_format($key->v_bayar) . "</span>",
                    'n_persen_bayar' => "<span class='text-right'>" . number_format($key->n_persen_bayar, 2) . "</span>",
                    'v_bayar_telat' => "<span class='text-right'>" . number_format($key->v_bayar_telat) . "</span>",
                    'n_persen_bayar_telat' => "<span class='text-right'>" . number_format($key->n_persen_bayar_telat, 2) . "</span>",
                    'v_total' => "<span class='text-right'>" . number_format($key->v_total) . "</span>",
                    'n_persen_total' => "<span class='text-right'>" . number_format($key->n_persen_total, 2) . "</span>"
                );

                $t_target += $key->v_target;
                $t_belum_bayar += $key->v_belum_bayar;
                $t_bayar += $key->v_bayar;
                $t_bayar_telat += $key->v_bayar_telat;
                $t_total += $key->v_total;
            }

            $total = [
                'id' => '#',
                'e_area' => '',
                'e_customer_name' => '',
                'd_document' => '',
                'i_document' => '',
                'v_target' => "<span class='text-right'>" . number_format($t_target) . "</span>",
                'v_belum_bayar' => "<span class='text-right'>" . number_format($t_belum_bayar) . "</span>",
                'v_bayar' => "<span class='text-right'>" . number_format($t_bayar) . "</span>",
                'n_persen_bayar' => "<span class='text-right'>" . number_format(100 * $t_bayar / $t_target, 2) . "</span>",
                'v_bayar_telat' => "<span class='text-right'>" . number_format($t_bayar_telat) . "</span>",
                'n_persen_bayar_telat' => "<span class='text-right'>" . number_format(100 * $t_bayar_telat / $t_target, 2) . "</span>",
                'v_total' => "<span class='text-right'>" . number_format($t_total) . "</span>",
                'n_persen_total' => "<span class='text-right'>" . number_format(100 * $t_total / $t_target, 2) . "</span>",
            ];
        } else {
            /** result type sales */
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'id' => $no,
                    'e_area' => $key->e_area,
                    'e_sales' => $key->e_sales,
                    'v_target' => "<span class='text-right'>" . number_format($key->v_target) . "</span>",
                    'v_belum_bayar' => "<span class='text-right'>" . number_format($key->v_belum_bayar) . "</span>",
                    'v_bayar' => "<span class='text-right'>" . number_format($key->v_bayar) . "</span>",
                    'n_persen_bayar' => "<span class='text-right'>" . number_format($key->n_persen_bayar, 2) . "</span>",
                    'v_bayar_telat' => "<span class='text-right'>" . number_format($key->v_bayar_telat) . "</span>",
                    'n_persen_bayar_telat' => "<span class='text-right'>" . number_format($key->n_persen_bayar_telat, 2) . "</span>",
                    'v_total' => "<span class='text-right'>" . number_format($key->v_total) . "</span>",
                    'n_persen_total' => "<span class='text-right'>" . number_format($key->n_persen_total, 2) . "</span>"
                );

                $t_target += $key->v_target;
                $t_belum_bayar += $key->v_belum_bayar;
                $t_bayar += $key->v_bayar;
                $t_bayar_telat += $key->v_bayar_telat;
                $t_total += $key->v_total;
            }

            $total = [
                'id' => '#',
                'e_area' => '',
                'e_sales' => '',
                'v_target' => "<span class='text-right'>" . number_format($t_target) . "</span>",
                'v_belum_bayar' => "<span class='text-right'>" . number_format($t_belum_bayar) . "</span>",
                'v_bayar' => "<span class='text-right'>" . number_format($t_bayar) . "</span>",
                'n_persen_bayar' => "<span class='text-right'>" . number_format(100 * $t_bayar / $t_target, 2) . "</span>",
                'v_bayar_telat' => "<span class='text-right'>" . number_format($t_bayar_telat) . "</span>",
                'n_persen_bayar_telat' => "<span class='text-right'>" . number_format(100 * $t_bayar_telat / $t_target, 2) . "</span>",
                'v_total' => "<span class='text-right'>" . number_format($t_total) . "</span>",
                'n_persen_total' => "<span class='text-right'>" . number_format(100 * $t_total / $t_target, 2) . "</span>",
            ];
        }

        array_unshift($detail, $total);

        $data = array(
            'total' => $rows,
            'totalNotFiltered' => $rows,
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }


    public function get_info()
    {
        $id_nota = _post('id_nota');
        $data = $this->mmaster->get_info($id_nota)->result();
        echo json_encode($data);
    }

    public function get_info_keterlambatan_percustomer()
    {
        $id_customer = _post('id_customer');
        $date_to_nota = _post('date_to_nota');
        $check_nota = _post('check_nota');
        $check = _post('check');
        $data = $this->mmaster->get_info_keterlambatan_percustomer($id_customer, $date_to_nota, $check_nota, $check)->result();
        echo json_encode($data);
    }
}
/* End of file Cform.php */