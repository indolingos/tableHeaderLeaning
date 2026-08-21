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
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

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
            // 'bank'          => $this->mmaster->get_CoA(),
            // 'area'          => $this->mmaster->get_area($this->id_company),
            // 'customer'      => $this->mmaster->get_customer($this->id_company),
            // 'all_role' => $this->mmaster->get_all_role(),
            // 'list_supplier_group' => $this->mmaster->get_list_supplier_group()
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        $this->load->view('_template_filter_export', $data);
        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    public function export_laporan()
    {
        /** Parameter dengan default dfrom dan dto */
        $date_from = formatYmd($this->input->post('date_from') ?? date('Y-m-01'));
        $date_to = formatYmd($this->input->post('date_to') ?? date('Y-m-d'));
        $date_to_nota = $this->input->get('date_to_nota');
        $date_to_nota = ($date_to_nota == '') ? formatYmd($date_from) : formatYmd($date_to_nota);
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
        $i_brand = $this->input->get('i_brand');
        $i_brand = encrypt_url(array_to_string($i_brand));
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
        if ($laporan == 'exp_kas_bank') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN " . @trim($e_coa_name))
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");

            $spreadsheet->getActiveSheet()->setTitle(substr('Laporan ' . @$e_coa_name, 0, 30));

            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false);
            $h = 5;
            $header = ['No', 'Area', 'No. Voucher', 'Tgl. Voucher', 'Keterangan Header', 'Tgl. Bukti', 'Area Transaksi', 'Keterangan Item', 'Kode CoA', 'Nama CoA', 'Debet', 'Kredit', 'Saldo'];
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
                        trim($row->e_remark_head),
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
                        $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $j . ":" . $abjad[5] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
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

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota);
            $h = 5;
            $header = ['Bln', 'Post', 'Area', 'Tanggal', 'Tanggal Bukti', 'No. Bukti', 'Keterangan', 'Kode Perk', 'Nama Perk', 'Debet', 'Kredit', 'Saldo'];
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
                        Date::PHPToExcel($row->tanggal_bukti),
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
            $a = 13;
            for ($i = 0; $i < count($header2); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . $h, $header2[$i]);
                $a++;
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[13] . $h . ":" . $abjad[17] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[13] . $h . ":" . $abjad[17] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[13] . $h . ":" . $abjad[17] . $h)->getAlignment()->setWrapText(true);

            for ($i = 0; $i < count($data_type); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[13] . $x, "$data_type[$i]")
                    ->setCellValue($abjad[14] . $x, "=" . $abjad[11] . $data_awalrow[$i])
                    ->setCellValue($abjad[15] . $x, "=SUM(" . $abjad[9] . $data_awalrow[$i] . ":" . $abjad[9] . ($data_akhirrow[$i] - 2) . ")")
                    ->setCellValue($abjad[16] . $x, "=SUM(" . $abjad[10] . $data_awalrow[$i] . ":" . $abjad[10] . ($data_akhirrow[$i] - 2) . ")")
                    ->setCellValue($abjad[17] . $x, "=" . $abjad[11] . ($data_akhirrow[$i] - 1));
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[13] . $x . ":" . $abjad[17] . $x);
                $spreadsheet->getActiveSheet()->getStyle($abjad[13] . $x . ":" . $abjad[17] . $x)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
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
                ->setCellValue('A1', "LAPORAN OPNAME NOTA (PIUTANG)")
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
            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode = null, $i_supplier_group);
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
        } else if ($laporan == 'exp_opname_nota_hutang') {
            $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
            /* foreach (range('A', 'K') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            } */
            $spreadsheet->getActiveSheet()->mergeCells("A1:O1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:O2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:O3");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN OPNAME NOTA (HUTANG)")
                ->setCellValue('A2', ($check_nota == 'nota') ? "Berdasarkan : Tanggal Nota ($date_to_nota)" : "Berdasarkan : Tanggal Jatuh Tempo ($date_to_nota)")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Nama Pemasok')
                ->setCellValue('C' . $h, 'Kode Pemasok')
                ->setCellValue('D' . $h, 'PKP')
                ->setCellValue('E' . $h, 'TOP')
                ->setCellValue('F' . $h, 'No. Pesanan')
                ->setCellValue('G' . $h, 'Tgl. Pesanan')
                ->setCellValue('H' . $h, 'No. Penerimaan')
                ->setCellValue('I' . $h, 'Tgl. Penerimaan')
                ->setCellValue('J' . $h, 'Nota Pembelian')
                ->setCellValue('K' . $h, 'Tgl. Nota Pembelian')
                ->setCellValue('L' . $h, 'Tgl. Jatuh Tempo')
                ->setCellValue('M' . $h, 'Nilai Nota')
                ->setCellValue('N' . $h, 'Sisa Nota')
                ->setCellValue('O' . $h, 'Status')
                ->setCellValue('P' . $h, 'Umur Hutang');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:P4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':P' . $h);
            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode = null, $i_supplier_group);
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
                    $pecah1 = explode("-", $row->d_to);
                    $date1  = $pecah1[2];
                    $month1 = $pecah1[1];
                    $year1  = $pecah1[0];
                    $jd1    = GregorianToJD($month1, $date1, $year1);
                    $pecah2 = explode('-', $row->d_jatuh_tempo);
                    $date2  = $pecah2[2];
                    $month2 = $pecah2[1];
                    $year2  = $pecah2[0];
                    $jd2    = GregorianToJD($month2, $date2, $year2);
                    $lama   = $jd1 - $jd2;
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_supplier_name)
                        ->setCellValue('C' . $i, $row->i_supplier)
                        ->setCellValue('D' . $i, $row->pkp)
                        ->setCellValue('E' . $i, $row->n_top)
                        ->setCellValue('F' . $i, $row->i_op)
                        ->setCellValue('G' . $i, ($row->d_op != null) ? Date::PHPToExcel($row->d_op) : '-')
                        ->setCellValue('H' . $i, $row->i_btb)
                        ->setCellValue('I' . $i, ($row->d_btb != null) ? Date::PHPToExcel($row->d_btb) : '-')
                        ->setCellValue('J' . $i, $row->i_nota)
                        ->setCellValue('K' . $i, ($row->d_nota != null) ? Date::PHPToExcel($row->d_nota) : '-')
                        ->setCellValue('L' . $i, ($row->d_jatuh_tempo != null) ? Date::PHPToExcel($row->d_jatuh_tempo) : '-')
                        ->setCellValue('M' . $i, $row->v_total)
                        ->setCellValue('N' . $i, $row->v_sisa)
                        ->setCellValue('O' . $i, $row->status)
                        ->setCellValue('P' . $i, $lama);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':P' . $i);
                    if ($lama > 0 && $lama <= 7) {
                        $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':P' . $i)->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('ACEAA4');
                    } elseif ($lama >= 8 && $lama <= 15) {
                        $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':O' . $i)->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('F0E680');
                    } elseif ($lama > 15) {
                        $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':O' . $i)->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('EAA4A5');
                    }
                    $totalsaldonya += $row->v_sisa;

                    if ($lama > 90) {
                        $saldonya90 += $row->v_sisa;
                    } elseif ($lama >= 61 && $lama <= 90) {
                        $saldonya60 += $row->v_sisa;
                    } elseif ($lama >= 31 && $lama <= 60) {
                        $saldonya30 += $row->v_sisa;
                    } elseif ($lama >= 0 && $lama <= 30) {
                        $saldonya0 += $row->v_sisa;
                    } elseif ($lama < 0) {
                        $saldojalan += $row->v_sisa;
                    }

                    $saldonyajtp  = ($totalsaldonya - $saldojalan);
                    $p90          = ($saldonya90 / $totalsaldonya);
                    $p60          = ($saldonya60 / $totalsaldonya);
                    $p30          = ($saldonya30 / $totalsaldonya);
                    $p0           = ($saldonya0 / $totalsaldonya);
                    $pjtp         = ($saldonyajtp / $totalsaldonya);
                    $pj           = ($saldojalan / $totalsaldonya);
                    $ptot         = ($totalsaldonya / $totalsaldonya);

                    $tot = $tot + $row->v_sisa;
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('K' . $x . ':L' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('M' . $x . ':N' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $i = $i + 2;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Kategori Keterlambatan')
                    ->setCellValue('C' . $i, 'Nilai Hutang')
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
                    ->setCellValue('B' . $i, 'Total Hutang Jatuh Tempo')
                    ->setCellValue('C' . $i, $saldonyajtp)
                    ->setCellValue('D' . $i, $pjtp);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Hutang Berjalan')
                    ->setCellValue('C' . $i, $saldojalan)
                    ->setCellValue('D' . $i, $pj);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Total Hutang Keseluruhan')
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
            $nama_file = 'OPNAME_NOTA_(HUTANG)_' . @trim($e_area_name) . '_' . $date_to_nota . ".xls";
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
            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode = null, $i_supplier_group);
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
                ->setCellValue('E' . $h, 'Nama Salesman')
                ->setCellValue('F' . $h, 'No Nota')
                ->setCellValue('G' . $h, 'Tgl Nota')
                ->setCellValue('H' . $h, 'TOP')
                ->setCellValue('I' . $h, 'Tgl Receive')
                ->setCellValue('J' . $h, 'Tgl Jth Tempo')
                ->setCellValue('K' . $h, 'Jenis Pembayaran')
                ->setCellValue('L' . $h, 'Transfer')
                ->setCellValue('M' . $h, 'Tunai')
                ->setCellValue('N' . $h, 'Giro')
                ->setCellValue('O' . $h, 'No. Receive Voucher')
                ->setCellValue('P' . $h, 'Tgl Terima Voucher')
                ->setCellValue('Q' . $h, 'No Alokasi')
                ->setCellValue('R' . $h, 'Tgl Alokasi')
                ->setCellValue('S' . $h, 'Jumlah Terima Voucher')
                ->setCellValue('T' . $h, 'Jumlah Alokasi')
                ->setCellValue('U' . $h, 'Lebih')
                ->setCellValue('V' . $h, 'Jumlah Nota')
                ->setCellValue('W' . $h, 'Sisa Nota')
                ->setCellValue('X' . $h, 'Keterangan :')
                ->setCellValue('Y' . $h, 'No. DT');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:Y4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':Y' . $h);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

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
                        ->setCellValue('E' . $i, $row->e_sales)
                        ->setCellValue('F' . $i, $row->i_document)
                        ->setCellValue('G' . $i, Date::PHPToExcel($row->d_document))
                        ->setCellValue('H' . $i, $row->n_customer_toplength)
                        ->setCellValue('I' . $i, Date::PHPToExcel($row->d_receive))
                        ->setCellValue('J' . $i, Date::PHPToExcel($row->d_jatuh_tempo))
                        ->setCellValue('K' . $i, $row->e_rv_refference_type_name)
                        ->setCellValue('L' . $i, $row->tf)
                        ->setCellValue('M' . $i, $row->tn)
                        ->setCellValue('N' . $i, $row->gr)
                        ->setCellValue('O' . $i, $row->i_rv_id)
                        ->setCellValue('P' . $i, Date::PHPToExcel($row->d_rv))
                        ->setCellValue('Q' . $i, $row->i_alokasi_id)
                        ->setCellValue('R' . $i, Date::PHPToExcel($row->d_alokasi))
                        ->setCellValue('S' . $i, $row->jumlahbm)
                        ->setCellValue('T' . $i, $row->jumlahalokasi)
                        ->setCellValue('U' . $i, $row->v_lebih)
                        ->setCellValue('V' . $i, $row->jumlah_nota)
                        ->setCellValue('W' . $i, $row->sisa_nota)
                        ->setCellValue('X' . $i, $row->e_remark)
                        ->setCellValue('Y' . $i, $row->i_dt_id);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':Y' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':J' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('P' . $x . ':P' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('R' . $x . ':R' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('S' . $x . ':W' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'Y') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'LaporanAlokasiBM' . @trim($e_area_name) . '_' . $date_from . "_" . $date_to . ".xls";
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
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false);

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

            $spreadsheet->getActiveSheet()->mergeCells("A1:L1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:L2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:L3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:L4");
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
                ->setCellValue('K' . $h, 'Alokasi PPH')
                ->setCellValue('L' . $h, 'Saldo Akhir');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:L4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':L' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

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
                        ->setCellValue('K' . $i, $row->v_alokasi_pph)
                        ->setCellValue('L' . $i, $row->v_saldo_akhir);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':L' . $i);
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
                    ->setCellValue('K' . $i, "=SUM(K6:K$i)")
                    ->setCellValue('L' . $i, "=SUM(L6:L$i)");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':L' . $i);
                $spreadsheet->getActiveSheet()->mergeCells("A$i:D$i");

                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':L' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'L') as $columnID) {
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

            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode, $i_supplier_group);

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

            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode, $i_supplier_group);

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
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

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
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);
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
        } else if ($laporan == 'setor_tunai') {
            $index = 0;
            $title = 'Setor Tunai';
            $spreadsheet->setActiveSheetIndex($index);
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->getActiveSheet()->setTitle($title);
            $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
            $spreadsheet->getActiveSheet()->mergeCells("A1:P1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:P2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:P3");
            $h = 5;
            $spreadsheet->setActiveSheetIndex($index)
                ->setCellValue('A1', $title)
                ->setCellValue('A2', check_constant('NmPerusahaan'))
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
            $spreadsheet->getActiveSheet()->freezePane("A6");
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);
            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex($index)
                        ->setCellValue('A' . $i, $nomor)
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
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                // TOTAL
                $xx = $i - 1;
                $spreadsheet->setActiveSheetIndex($index)
                    ->setCellValue('A' . $i, "GRAND TOTAL")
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
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            }
            $nama_file = 'Laporan_Setor_Tunai_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'keterlambatan_percustomer') {
            $index = 0;
            $title = 'Keterlambatan Percustomer';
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
            $spreadsheet->getActiveSheet()->freezePane("A6");
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);
            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex($index)
                        ->setCellValue('A' . $i, $nomor)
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
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                // TOTAL
                $xx = $i - 1;
                $spreadsheet->setActiveSheetIndex($index)
                    ->setCellValue('A' . $i, "GRAND TOTAL")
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
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            }
            /** End Sheet */
            $nama_file = 'Laporan_Keterlambatan_Percustomer' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'giro_pelanggan') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:M1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:M2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:M3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:M4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN GIRO PELANGGAN " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'NO Dokumen')
                ->setCellValue('C' . $h, 'Tgl Dokumen')
                ->setCellValue('D' . $h, 'Area')
                ->setCellValue('E' . $h, 'Kode Pelanggan')
                ->setCellValue('F' . $h, 'Nama Pelanggan')
                ->setCellValue('G' . $h, 'Terima')
                ->setCellValue('H' . $h, 'Tanggal Cair')
                ->setCellValue('I' . $h, 'Tanggal Tolak')
                ->setCellValue('J' . $h, 'Jatuh Tempo')
                ->setCellValue('K' . $h, 'Bank')
                ->setCellValue('L' . $h, 'Jumlah')
                ->setCellValue('M' . $h, 'Keterangan');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':M' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_giro_id)
                        ->setCellValue('C' . $i, $row->d_giro)
                        ->setCellValue('D' . $i, $row->e_area)
                        ->setCellValue('E' . $i, $row->i_customer)
                        ->setCellValue('F' . $i, $row->e_customer_name)
                        ->setCellValue('G' . $i, $row->d_giro_terima)
                        ->setCellValue('H' . $i, $row->d_giro_cair)
                        ->setCellValue('I' . $i, $row->d_giro_tolak)
                        ->setCellValue('J' . $i, $row->d_giro_duedate)
                        ->setCellValue('K' . $i, $row->e_giro_bank)
                        ->setCellValue('L' . $i, $row->jml)
                        ->setCellValue('M' . $i, $row->e_giro_description);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':M' . $i);
                    $i++;
                    $nomor++;
                }

                /*$xx = $i - 1;
                
                $spreadsheet->getActiveSheet()
                    ->setCellValue('A' . $i, "TOTAL")
                    ->setCellValue('K' . $i, "=SUM(K$x:K$xx)");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':M' . $i);
                $spreadsheet->getActiveSheet()->mergeCells("A$i:K$i");*/

                $spreadsheet->getActiveSheet()
                    ->getStyle('L' . $x . ':L' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Giro_Pelanggan_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'stockhargabeli') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:G1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:G2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:G3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:G4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN STOCK + HARGA BELI " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Kode Produk')
                ->setCellValue('C' . $h, 'Nama Produk')
                ->setCellValue('D' . $h, 'Warna')
                ->setCellValue('E' . $h, 'Stock')
                ->setCellValue('F' . $h, 'Harga')
                ->setCellValue('G' . $h, 'Gudang');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:G4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':G' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_product_base)
                        ->setCellValue('C' . $i, $row->e_product_basename)
                        ->setCellValue('D' . $i, $row->e_color_name)
                        ->setCellValue('E' . $i, $row->n_saldo_akhir)
                        ->setCellValue('F' . $i, $row->v_price)
                        ->setCellValue('G' . $i, $row->e_bagian_name);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':G' . $i);
                    $i++;
                    $nomor++;
                }

                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':F' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Stock_Harga_Beli_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'itembarang_pertoko') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:L1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:L2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:L3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:L4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN STOCK + HARGA BELI " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No Nota')
                ->setCellValue('C' . $h, 'Kode Pelanggan')
                ->setCellValue('D' . $h, 'Nama Pelanggan')
                ->setCellValue('E' . $h, 'Kode Produk')
                ->setCellValue('F' . $h, 'Nama Produk')
                ->setCellValue('G' . $h, 'Kelompok Harga')
                ->setCellValue('H' . $h, 'Harga Jual')
                ->setCellValue('I' . $h, 'Qty')
                ->setCellValue('J' . $h, 'Jumlah')
                ->setCellValue('K' . $h, 'Diskon')
                ->setCellValue('L' . $h, 'Total');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:L4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':L' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document)
                        ->setCellValue('C' . $i, $row->i_customer)
                        ->setCellValue('D' . $i, $row->e_customer_name)
                        ->setCellValue('E' . $i, $row->i_product_base)
                        ->setCellValue('F' . $i, $row->e_product_basename)
                        ->setCellValue('G' . $i, $row->e_harga)
                        ->setCellValue('H' . $i, $row->v_price)
                        ->setCellValue('I' . $i, $row->n_quantity)
                        ->setCellValue('J' . $i, $row->jumlah)
                        ->setCellValue('K' . $i, $row->diskon)
                        ->setCellValue('L' . $i, $row->total);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':L' . $i);
                    $i++;
                    $nomor++;
                }

                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':H' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':L' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $lastRow = $i;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('I' . $lastRow, 'TOTAL')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')')
                    ->setCellValue('L' . $lastRow, '=SUM(L' . $x . ':L' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':L' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('I' . $lastRow . ':L' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $lastRow . ':L' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Stock_Harga_Beli_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'info_kum') {
            $index = 0;
            $title = 'Laporan KUM';
            $spreadsheet->setActiveSheetIndex($index);
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->getActiveSheet()->setTitle($title);
            $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
            $spreadsheet->getActiveSheet()->mergeCells("A1:P1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:P2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:P3");
            $h = 5;
            $spreadsheet->setActiveSheetIndex($index)
                ->setCellValue('A1', $title)
                ->setCellValue('A2', check_constant('NmPerusahaan'))
                ->setCellValue('A3', "$date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Area')
                ->setCellValue('C' . $h, 'No. Dokumen')
                ->setCellValue('D' . $h, 'No. KU')
                ->setCellValue('E' . $h, 'Tgl. Dokumen')
                ->setCellValue('F' . $h, 'Nama Pelanggan')
                ->setCellValue('G' . $h, 'Salesman')
                ->setCellValue('H' . $h, 'Jumlah');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:H4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:H$h");
            $spreadsheet->getActiveSheet()->freezePane("A6");
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);
            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex($index)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area)
                        ->setCellValue('C' . $i, $row->i_kum_id)
                        ->setCellValue('D' . $i, $row->i_kum_id_manual)
                        ->setCellValue('E' . $i, ($row->d_kum) ? Date::PHPToExcel($row->d_kum) : '')
                        ->setCellValue('F' . $i, trim($row->e_customer_name))
                        ->setCellValue('G' . $i, trim($row->e_sales))
                        ->setCellValue('H' . $i, $row->v_jumlah);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':H' . ($i - 1));
                $spreadsheet->getActiveSheet()
                    ->getStyle('E' . $x . ':E' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                // TOTAL
                $xx = $i - 1;
                $spreadsheet->setActiveSheetIndex($index)
                    ->setCellValue('A' . $i, "GRAND TOTAL")
                    ->setCellValue('H' . $i, "=SUM(H$x:H$xx)");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':H' . $i);
                $spreadsheet->getActiveSheet()->mergeCells("A$i:H$i");

                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':J' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                foreach (range('A', 'H') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            }
            $nama_file = 'Laporan_Info_KUM_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'alokasi_hl') {
            $title = 'LAPORAN ALOKASI HUTANG LAIN-LAIN PIUTANG DAGANG ';
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:X1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:X2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:X3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:X4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', $title . @trim($e_coa_name))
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
                ->setCellValue('J' . $h, 'No. Receive Voucher')
                ->setCellValue('K' . $h, 'Tgl Terima Voucher')
                ->setCellValue('L' . $h, 'No Alokasi')
                ->setCellValue('M' . $h, 'Tgl Alokasi')
                ->setCellValue('N' . $h, 'Jumlah Terima Voucher')
                ->setCellValue('O' . $h, 'Jumlah Alokasi')
                ->setCellValue('P' . $h, 'Lebih')
                ->setCellValue('Q' . $h, 'Jumlah Nota')
                ->setCellValue('R' . $h, 'Sisa Nota')
                ->setCellValue('S' . $h, 'Keterangan :');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:S4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':S' . $h);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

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
                        ->setCellValue('J' . $i, $row->i_rv_id)
                        ->setCellValue('K' . $i, Date::PHPToExcel($row->d_rv))
                        ->setCellValue('L' . $i, $row->i_alokasi_id)
                        ->setCellValue('M' . $i, Date::PHPToExcel($row->d_alokasi))
                        ->setCellValue('N' . $i, $row->jumlahbm)
                        ->setCellValue('O' . $i, $row->jumlahalokasi)
                        ->setCellValue('P' . $i, $row->v_lebih)
                        ->setCellValue('Q' . $i, $row->jumlah_nota)
                        ->setCellValue('R' . $i, $row->sisa_nota)
                        ->setCellValue('S' . $i, $row->e_remark);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':S' . $i);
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
                    ->getStyle('K' . $x . ':K' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('M' . $x . ':M' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $x . ':R' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'S') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Laporan Alokasi Hutang Lain-Lain' . '_' . @trim($e_area_name) . '_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'info_dt') {
            $title = 'LAPORAN DAFTAR TAGIHAN ';
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:E1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:E2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:E3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:E4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', $title . @trim($e_coa_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Nama Area')
                ->setCellValue('C' . $h, 'No DT')
                ->setCellValue('D' . $h, 'Tgl DT')
                ->setCellValue('E' . $h, 'Jumlah');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:E4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':E' . $h);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area_name)
                        ->setCellValue('C' . $i, $row->i_dt_id)
                        ->setCellValue('D' . $i, Date::PHPToExcel($row->d_dt))
                        ->setCellValue('E' . $i, $row->jumlah);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':E' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('E' . $x . ':E' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'E') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Laporan_DT_' . @trim($e_area_name) . '_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'info_dt_detail') {
            $title = 'LAPORAN DAFTAR TAGIHAN DETAIL ';
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:X1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:X2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:X3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:X4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', $title . @trim($e_coa_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Nama Area')
                ->setCellValue('C' . $h, 'No DT')
                ->setCellValue('D' . $h, 'Tgl DT')
                ->setCellValue('E' . $h, 'Kode Pelanggan')
                ->setCellValue('F' . $h, 'Nama Pelanggan')
                ->setCellValue('G' . $h, 'No Nota')
                ->setCellValue('H' . $h, 'Tgl Nota')
                ->setCellValue('I' . $h, 'Tgl Jatuh Tempo')
                ->setCellValue('J' . $h, 'Jumlah Nota')
                ->setCellValue('K' . $h, 'Sisa Nota');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:K4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':K' . $h);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area_name)
                        ->setCellValue('C' . $i, $row->i_dt_id)
                        ->setCellValue('D' . $i, Date::PHPToExcel($row->d_dt))
                        ->setCellValue('E' . $i, $row->codee)
                        ->setCellValue('F' . $i, $row->e_customer_name)
                        ->setCellValue('G' . $i, $row->i_document)
                        ->setCellValue('H' . $i, Date::PHPToExcel($row->d_document))
                        ->setCellValue('I' . $i, Date::PHPToExcel($row->d_jatuh_tempo))
                        ->setCellValue('J' . $i, $row->jumlah_nota)
                        ->setCellValue('K' . $i, $row->sisa_nota);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':K' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':K' . $i)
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
            $nama_file = 'Laporan_DT_Detail_' . @trim($e_area_name) . '_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'penjualan_vs_collection') {
            $text = '';
            $_bulan = format_bulan($periode);
            $_bulan = substr($_bulan, 2);
            $text = 'Periode :' . $_bulan;

            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:R1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:R2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:R3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:R4");
            $h = 5;
            $h1 = $h + 1;
            $h2 = $h + 2;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "PENJUALAN VS COLLECTION SALESMAN")
                ->setCellValue('A2', "$text")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Area')
                ->setCellValue('C' . $h, 'Sales')
                ->setCellValue('D' . $h, 'PENJUALAN')
                ->setCellValue('D' . $h1, 'Target')
                ->setCellValue('E' . $h1, 'SPB')
                ->setCellValue('F' . $h1, 'Retur')
                ->setCellValue('G' . $h1, 'Nota')
                ->setCellValue('H' . $h1, 'Persen')
                ->setCellValue('I' . $h1, 'Insentif')
                ->setCellValue('J' . $h1, 'Pendingan')
                ->setCellValue('K' . $h1, 'Persen')
                ->setCellValue('L' . $h, 'PELUNASAN')
                ->setCellValue('L' . $h1, 'Target')
                ->setCellValue('M' . $h1, 'Pelunasan')
                ->setCellValue('N' . $h1, 'Persen')
                ->setCellValue('O' . $h1, 'Insentif')
                ->setCellValue('P' . $h1, 'Nota>90 Hari')
                ->setCellValue('Q' . $h, 'Total Insentif')
                ->setCellValue('R' . $h, 'Status');

            $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h1");
            $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h1");
            $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h1");
            $spreadsheet->getActiveSheet()->mergeCells("Q$h:Q$h1");
            $spreadsheet->getActiveSheet()->mergeCells("R$h:R$h1");
            $spreadsheet->getActiveSheet()->mergeCells("D$h:K$h");
            $spreadsheet->getActiveSheet()->mergeCells("L$h:P$h");

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:R6');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:R$h2");

            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 7;
                $x = 7;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $vtargetjual = $row->v_target_jual;
                    $vtargetcoll = $row->v_target_coll;
                    $vnota90 = $row->v_nota90;
                    $npersen1 = $vtargetjual == 0 ? 0 : $row->v_nota / $row->v_target_jual;
                    $npersen2 = $vtargetcoll == 0 ? 0 : $row->v_coll / $row->v_target_coll;
                    $estatus  = $vnota90 == 0 ? 'TIDAK' : 'YA';

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, trim($row->e_area))
                        ->setCellValue('C' . $i, trim($row->e_sales))
                        ->setCellValue('D' . $i, $row->v_target_jual)
                        ->setCellValue('E' . $i, $row->v_spb)
                        ->setCellValue('F' . $i, $row->v_retur)
                        ->setCellValue('G' . $i, $row->v_nota)
                        ->setCellValue('H' . $i, $npersen1)
                        ->setCellValue('L' . $i, $row->v_target_coll)
                        ->setCellValue('M' . $i, $row->v_coll)
                        ->setCellValue('N' . $i, $npersen2)
                        ->setCellValue('P' . $i, $row->v_nota90)
                        ->setCellValue('R' . $i, $estatus);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':R' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':G' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('L' . $x . ':M' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('P' . $x . ':P' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $x . ':N' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);

                foreach (range('A', 'R') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Penjualan_VS_Collection_' . $text . ".xls";
        } else if ($laporan == 'alokasi_retur') {
            $title = 'LAPORAN DAFTAR ALOKASI RETUR ';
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
                ->setCellValue('A1', $title . @trim($e_coa_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Nama Area')
                ->setCellValue('C' . $h, 'No Alokasi')
                ->setCellValue('D' . $h, 'Tgl Alokasi')
                ->setCellValue('E' . $h, 'Kode Pelanggan')
                ->setCellValue('F' . $h, 'Nama Pelanggan')
                ->setCellValue('G' . $h, 'Salesman')
                ->setCellValue('H' . $h, 'No Nota')
                ->setCellValue('I' . $h, 'Tgl Nota')
                ->setCellValue('J' . $h, 'Tgl Jth Tempo')
                ->setCellValue('K' . $h, 'No KN')
                ->setCellValue('L' . $h, 'Nilai KN')
                ->setCellValue('M' . $h, 'Jumlah Nota')
                ->setCellValue('N' . $h, 'Jumlah Alokasi')
                ->setCellValue('O' . $h, 'Keterangan :');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:O4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':O' . $h);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area_name)
                        ->setCellValue('C' . $i, $row->i_document)
                        ->setCellValue('D' . $i, Date::PHPToExcel($row->d_document))
                        ->setCellValue('E' . $i, $row->codee)
                        ->setCellValue('F' . $i, $row->e_customer_name)
                        ->setCellValue('G' . $i, $row->e_salesman_name)
                        ->setCellValue('H' . $i, $row->i_nota)
                        ->setCellValue('I' . $i, Date::PHPToExcel($row->d_nota))
                        ->setCellValue('J' . $i, Date::PHPToExcel($row->d_jatuh_tempo))
                        ->setCellValue('K' . $i, $row->i_kn)
                        ->setCellValue('L' . $i, $row->jumlah_kn)
                        ->setCellValue('M' . $i, $row->jumlah_nota)
                        ->setCellValue('N' . $i, $row->jumlah_bayar)
                        ->setCellValue('O' . $i, $row->e_remark);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':O' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':J' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('L' . $x . ':N' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'O') as $columnID) {
                    $spreadsheet->getActiveSheet()
                        ->getColumnDimension($columnID)
                        ->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Laporan_Alokasi_Retur_Detail_' . @trim($e_area_name) . '_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'alokasi_bk') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);
            /* foreach (range('A', 'K') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            } */
            $spreadsheet->getActiveSheet()->mergeCells("A1:O1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:O2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:O3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:O4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN ALOKASI BANK KELUAR" . @trim($e_coa_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Nama Pemasok')
                ->setCellValue('C' . $h, 'No. Pembayaran Voucher')
                ->setCellValue('D' . $h, 'Tgl Pembayaran Voucher')
                ->setCellValue('E' . $h, 'Jumlah Pembayaran Voucher')
                ->setCellValue('F' . $h, 'No Alokasi')
                ->setCellValue('G' . $h, 'Tgl Alokasi')
                ->setCellValue('H' . $h, 'No Nota')
                ->setCellValue('I' . $h, 'Tgl Nota')
                ->setCellValue('J' . $h, 'Tgl Jth Tempo')
                ->setCellValue('K' . $h, 'Jumlah Alokasi')
                ->setCellValue('L' . $h, 'Jumlah Nota')
                ->setCellValue('M' . $h, 'Sisa Nota')
                ->setCellValue('N' . $h, 'No. Nota Pemasok')
                ->setCellValue('O' . $h, 'Keterangan :');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:O4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':O' . $h);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_supplier_name)
                        ->setCellValue('C' . $i, $row->i_pv_id)
                        ->setCellValue('D' . $i, Date::PHPToExcel($row->d_pv))
                        ->setCellValue('E' . $i, $row->jumlahbk)
                        ->setCellValue('F' . $i, $row->i_alokasi_id)
                        ->setCellValue('G' . $i, Date::PHPToExcel($row->d_alokasi))
                        ->setCellValue('H' . $i, $row->i_nota)
                        ->setCellValue('I' . $i, Date::PHPToExcel($row->d_nota))
                        ->setCellValue('J' . $i, Date::PHPToExcel($row->d_jatuh_tempo))
                        ->setCellValue('K' . $i, $row->jumlahalokasi)
                        ->setCellValue('L' . $i, $row->jumlah_nota)
                        ->setCellValue('M' . $i, $row->sisa_nota)
                        ->setCellValue('N' . $i, $row->i_faktur_supplier)
                        ->setCellValue('O' . $i, $row->e_remark);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':O' . $i);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':J' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('E' . $x . ':E' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('K' . $x . ':M' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Laporan_Alokasi_BK_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'alokasimeterai') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:O1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:O2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:O3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:O4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN ALOKASI METERAI " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No Nota')
                ->setCellValue('C' . $h, 'Tgl Nota')
                ->setCellValue('D' . $h, 'Tgl Jatuh Tempo')
                ->setCellValue('E' . $h, 'Area')
                ->setCellValue('F' . $h, 'Kota')
                ->setCellValue('G' . $h, 'Nama Pelanggan')
                ->setCellValue('H' . $h, 'TOP')
                ->setCellValue('I' . $h, 'Nama Sales')
                ->setCellValue('J' . $h, 'Nilai Nota')
                ->setCellValue('K' . $h, 'Sisa Nota')
                ->setCellValue('L' . $h, 'Nilai Meterai')
                ->setCellValue('M' . $h, 'Sisa Meterai')
                ->setCellValue('N' . $h, 'No Alokasi')
                ->setCellValue('O' . $h, 'Jenis Bayar');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:O4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':O' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document)
                        ->setCellValue('C' . $i, $row->d_document)
                        ->setCellValue('D' . $i, $row->d_jatuh_tempo)
                        ->setCellValue('E' . $i, $row->e_area)
                        ->setCellValue('F' . $i, $row->e_city_name)
                        ->setCellValue('G' . $i, $row->e_customer_name)
                        ->setCellValue('H' . $i, $row->n_customer_toplength)
                        ->setCellValue('I' . $i, $row->e_sales)
                        ->setCellValue('J' . $i, $row->v_nota_netto)
                        ->setCellValue('K' . $i, $row->v_sisa)
                        ->setCellValue('L' . $i, $row->v_jumlah)
                        ->setCellValue('M' . $i, $row->v_meterai_sisa)
                        ->setCellValue('N' . $i, $row->i_document_alokasi)
                        ->setCellValue('O' . $i, $row->jenis_bayar);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':O' . $i);
                    $i++;
                    $nomor++;
                }

                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':M' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:I$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')')
                    ->setCellValue('L' . $lastRow, '=SUM(L' . $x . ':L' . ($i - 1) . ')')
                    ->setCellValue('M' . $lastRow, '=SUM(M' . $x . ':M' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':O' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':O' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $lastRow . ':M' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Alokasi_Meterai_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'kreditnotaretur') {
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
                ->setCellValue('A1', "Kredit Nota Retur " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No KN Retur')
                ->setCellValue('C' . $h, 'Tgl KN Retur')
                ->setCellValue('D' . $h, 'No BBM')
                ->setCellValue('E' . $h, 'Tgl BBM')
                ->setCellValue('F' . $h, 'Area')
                ->setCellValue('G' . $h, 'Kode Pelanggan')
                ->setCellValue('H' . $h, 'Nama Pelanggan')
                ->setCellValue('I' . $h, 'Nama Sales')
                ->setCellValue('J' . $h, 'Nilai Bersih')
                ->setCellValue('K' . $h, 'SIsa Nota');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:K4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':K' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            $id_bbm = [];

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $id_bbm[] = $row->id_bbm;

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document)
                        ->setCellValue('C' . $i, $row->d_document)
                        ->setCellValue('D' . $i, $row->i_document_bbm)
                        ->setCellValue('E' . $i, $row->d_document_bbm)
                        ->setCellValue('F' . $i, $row->e_area)
                        ->setCellValue('G' . $i, $row->i_customer)
                        ->setCellValue('H' . $i, $row->e_customer_name)
                        ->setCellValue('I' . $i, $row->e_sales)
                        ->setCellValue('J' . $i, $row->v_bersih)
                        ->setCellValue('K' . $i, $row->v_sisa);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':K' . $i);
                    $i++;
                    $nomor++;
                }

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:I$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':K' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':K' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':K' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** SHEET 2 */
            $spreadsheet->createSheet();
            $spreadsheet->setActiveSheetIndex(1);
            $sheet2 = $spreadsheet->getActiveSheet();
            $sheet2->setTitle('Detail');

            $sheet2->mergeCells("A1:K1");
            $sheet2->mergeCells("A2:K2");
            $sheet2->mergeCells("A3:K3");
            $sheet2->mergeCells("A4:K4");

            $h2 = 5;
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue('A1', "DETAIL KREDIT NOTA RETUR")
                ->setCellValue('A2', "$date_from s/d $date_to")
                ->setCellValue('A' . $h2, 'No')
                ->setCellValue('B' . $h2, 'Kode Barang')
                ->setCellValue('C' . $h2, 'Nama Barang')
                ->setCellValue('D' . $h2, 'Disc 1')
                ->setCellValue('E' . $h2, 'Disc 2')
                ->setCellValue('F' . $h2, 'Disc 3')
                ->setCellValue('G' . $h2, 'Qty')
                ->setCellValue('H' . $h2, 'Harga')
                ->setCellValue('I' . $h2, 'Nomor Pajak')
                ->setCellValue('J' . $h2, 'Tanggal Pajak')
                ->setCellValue('K' . $h2, 'Keterangan');

            $sheet2->duplicateStyle($sharedStyle1, 'A1:K4');
            $sheet2->duplicateStyle($sharedStyle3, 'A' . $h2 . ':K' . $h2);

            /* -------- ISI DATA -------- */
            $queryDetail = $this->mmaster->kreditnotaretur_detail_export($id_bbm);

            if ($queryDetail->num_rows() > 0) {
                $i2 = 6;
                $x2 = 6;
                $nomor2 = 1;

                foreach ($queryDetail->result() as $row) {

                    $sheet2->setCellValue('A' . $i2, $nomor2)
                        ->setCellValue('B' . $i2, $row->i_product_base)
                        ->setCellValue('C' . $i2, $row->e_product_basename)
                        ->setCellValue('D' . $i2, $row->n_diskon1)
                        ->setCellValue('E' . $i2, $row->n_diskon2)
                        ->setCellValue('F' . $i2, $row->n_diskon3)
                        ->setCellValue('G' . $i2, $row->n_quantity)
                        ->setCellValue('H' . $i2, $row->v_price)
                        ->setCellValue('I' . $i2, $row->i_pajak)
                        ->setCellValue('J' . $i2, $row->d_pajak)
                        ->setCellValue('K' . $i2, $row->e_remark);

                    $sheet2->duplicateStyle($sharedStyle2, 'A' . $i2 . ':K' . $i2);
                    $i2++;
                    $nomor2++;
                }

                $sheet2
                    ->getStyle('H' . $x2 . ':H' . $i2)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            foreach (range('A', 'D') as $col) {
                $sheet2->getColumnDimension($col)->setAutoSize(true);
            }
            /** END SHEET 2 */

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Kredit_Nota_Retur_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'kreditnotanonretur') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:H1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:H2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:H3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:H4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "Kredit Nota Retur " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No KN Retur')
                ->setCellValue('C' . $h, 'Tgl KN Retur')
                // ->setCellValue('D' . $h, 'No Nota')
                // ->setCellValue('E' . $h, 'Tgl Nota')
                ->setCellValue('D' . $h, 'Area')
                ->setCellValue('E' . $h, 'Kode Pelanggan')
                ->setCellValue('F' . $h, 'Nama Pelanggan')
                ->setCellValue('G' . $h, 'Nama Sales')
                ->setCellValue('H' . $h, 'Nilai Bersih');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:H4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':H' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document)
                        ->setCellValue('C' . $i, $row->d_document)
                        // ->setCellValue('D' . $i, $row->i_document_nota)
                        // ->setCellValue('E' . $i, $row->d_document_nota)
                        ->setCellValue('D' . $i, $row->e_area)
                        ->setCellValue('E' . $i, $row->i_customer)
                        ->setCellValue('F' . $i, $row->e_customer_name)
                        ->setCellValue('G' . $i, $row->e_sales)
                        ->setCellValue('H' . $i, $row->v_bersih);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':H' . $i);
                    $i++;
                    $nomor++;
                }

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:G$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('H' . $lastRow, '=SUM(H' . $x . ':H' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':H' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':H' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':H' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Kredit_Nota_Non_Retur_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'ttdnota') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:L1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:L2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:L3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:L4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "TTD NOTA " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Area')
                ->setCellValue('C' . $h, 'Kode Pelanggan')
                ->setCellValue('D' . $h, 'Nama Pelanggan')
                ->setCellValue('E' . $h, 'Nama Sales')
                ->setCellValue('F' . $h, 'No SJ')
                ->setCellValue('G' . $h, 'Tgl SJ')
                ->setCellValue('H' . $h, 'No Nota')
                ->setCellValue('I' . $h, 'Tgl Nota')
                ->setCellValue('J' . $h, 'Nilai Bersih')
                ->setCellValue('K' . $h, 'Sisa Nota')
                ->setCellValue('L' . $h, 'Status Cetak');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:L4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':L' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document_sj)
                        ->setCellValue('C' . $i, $row->d_document_sj)
                        ->setCellValue('D' . $i, $row->i_document)
                        ->setCellValue('E' . $i, $row->d_document)
                        ->setCellValue('F' . $i, $row->e_area)
                        ->setCellValue('G' . $i, $row->i_customer)
                        ->setCellValue('H' . $i, $row->e_customer_name)
                        ->setCellValue('I' . $i, $row->e_sales)
                        ->setCellValue('J' . $i, $row->v_bersih)
                        ->setCellValue('K' . $i, $row->v_sisa)
                        ->setCellValue('L' . $i, $row->n_print);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':L' . $i);
                    $i++;
                    $nomor++;
                }

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:I$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':L' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':L' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':K' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_TTD_Nota_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_alokasi_non_retur') {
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
                ->setCellValue('A1', "LAPORAN ALOKASI NON RETUR " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Area')
                ->setCellValue('C' . $h, 'No. Alokasi')
                ->setCellValue('D' . $h, 'Tgl. Alokasi')
                ->setCellValue('E' . $h, 'No. Referensi')
                ->setCellValue('F' . $h, 'Tgl. Referensi')
                ->setCellValue('G' . $h, 'KodeLang')
                ->setCellValue('H' . $h, 'Nama Pelanggan')
                ->setCellValue('I' . $h, 'Keterangan')
                ->setCellValue('J' . $h, 'Jumlah Alokasi')
                ->setCellValue('K' . $h, 'Lebih')
                ->setCellValue('L' . $h, 'No. Nota')
                ->setCellValue('M' . $h, 'Tgl. Nota')
                ->setCellValue('N' . $h, 'Sisa Nota');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:N4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':N' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area_name)
                        ->setCellValue('C' . $i, $row->i_alokasi)
                        ->setCellValue('D' . $i, $row->d_alokasi)
                        ->setCellValue('E' . $i, $row->i_kn)
                        ->setCellValue('F' . $i, $row->d_kn)
                        ->setCellValue('G' . $i, $row->i_customer)
                        ->setCellValue('H' . $i, $row->e_customer_name)
                        ->setCellValue('I' . $i, $row->e_remark)
                        ->setCellValue('J' . $i, $row->v_jumlah)
                        ->setCellValue('K' . $i, $row->v_lebih)
                        ->setCellValue('L' . $i, $row->i_nota_id)
                        ->setCellValue('M' . $i, $row->d_nota)
                        ->setCellValue('N' . $i, $row->v_sisa);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':N' . $i);
                    $i++;
                    $nomor++;
                }

                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':K' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $x . ':N' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:I$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')')
                    ->setCellValue('N' . $lastRow, '=SUM(N' . $x . ':N' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':N' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':N' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $lastRow . ':K' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('N' . $lastRow . ':N' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Alokasi_Non_Retur_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'revisibatalnota') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);
            /* foreach (range('A', 'K') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            } */
            $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:J2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:J3");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN REVISI BATAL")
                ->setCellValue('A2', "Area : " . ucwords(strtolower($e_area_name)))
                ->setCellValue('A3', "Periode : < $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Status Batal')
                ->setCellValue('C' . $h, 'Tgl Batal / Revisi')
                ->setCellValue('D' . $h, 'No Nota')
                ->setCellValue('E' . $h, 'Tgl Nota')
                ->setCellValue('F' . $h, 'Kode Pelanggan')
                ->setCellValue('G' . $h, 'Nama Pelanggan')
                ->setCellValue('H' . $h, 'Nilai Sebelum')
                ->setCellValue('I' . $h, 'Nilai Sesudah')
                ->setCellValue('J' . $h, 'Keterangan Batal');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:J4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':J' . $h);

            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i              = 6;
                $x              = 6;
                $nomor          = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->status_batal)
                        ->setCellValue('C' . $i, $row->d_entry)
                        ->setCellValue('D' . $i, $row->i_document)
                        ->setCellValue('E' . $i, /* Date::PHPToExcel( */ $row->d_document/* ) */)
                        ->setCellValue('F' . $i, $row->i_customer)
                        ->setCellValue('G' . $i, $row->e_customer_name)
                        ->setCellValue('H' . $i, $row->v_bersih_old)
                        ->setCellValue('I' . $i, $row->v_bersih)
                        ->setCellValue('J' . $i, $row->e_alasan_name);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':J' . $i);
                    $i++;
                    $nomor++;
                }

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:G$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('H' . $lastRow, '=SUM(H' . $x . ':H' . ($i - 1) . ')')
                    ->setCellValue('I' . $lastRow, '=SUM(I' . $x . ':I' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':J' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':J' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':I' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Revisi_Batal_Nota_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_stock_nas_harga_beli') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:G1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:G2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:G3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:G4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN STOCK NASIONAL + HARGA BELI")
                ->setCellValue('A2', "Periode : $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Kode Produk')
                ->setCellValue('C' . $h, 'Nama Produk')
                ->setCellValue('D' . $h, 'Warna')
                ->setCellValue('E' . $h, 'Stock')
                ->setCellValue('F' . $h, 'Harga')
                ->setCellValue('G' . $h, 'Gudang');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:G4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':G' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_product_base)
                        ->setCellValue('C' . $i, $row->e_product_basename)
                        ->setCellValue('D' . $i, $row->e_color_name)
                        ->setCellValue('E' . $i, $row->n_saldo_akhir)
                        ->setCellValue('F' . $i, $row->v_price)
                        ->setCellValue('G' . $i, $row->e_bagian_name);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':G' . $i);
                    $i++;
                    $nomor++;
                }

                $spreadsheet->getActiveSheet()
                    ->getStyle('F' . $x . ':F' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Stock_Nas_Harga_Beli_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_cash_opname') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN CASH OPNAME")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan CASH OPNAME');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota);
            $h = 5;
            $header = ['No', 'No Dokumen', 'Tanggal Dokumen', 'Area', 'Perkiraan (CoA)', 'Saldo', 'Total Cash Opname', 'Selisih', 'Keterangan'];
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
                        $row->i_document,
                        Date::PHPToExcel($row->d_document),
                        trim($row->e_area_name),
                        trim($row->e_coa_name),
                        $row->v_saldo,
                        $row->v_total,
                        $row->v_selisih,
                        trim($row->e_remark),
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[2] . $j . ":" . $abjad[2] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[5] . $j . ":" . $abjad[7] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'CASH_OPNAME_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'biaya_vs_omset') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->setTitle('BIAYA VS OMSET');
            $spreadsheet->getActiveSheet()->mergeCells("A1:I1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:I2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:I3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:I4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "BIAYA VS OMSET")
                ->setCellValue('A2', 'Periode : ' . format_bulan_tahun($date_from) . ' s/d ' . format_bulan_tahun($date_to))
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Kode Area')
                ->setCellValue('C' . $h, 'Area')
                ->setCellValue('D' . $h, 'Biaya Kas Kecil')
                ->setCellValue('E' . $h, 'Biaya Kas Besar')
                ->setCellValue('F' . $h, 'Biaya Bank')
                ->setCellValue('G' . $h, 'Jumlah Biaya')
                ->setCellValue('H' . $h, 'Omset')
                ->setCellValue('I' . $h, 'Persentase');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:I4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':I' . ($h + 1));

            $query = $this->mmaster->dataExportBiayaVsOmset($date_from, $date_to);

            if ($query['sheet1']->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query['sheet1']->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValueExplicit('B' . $i, $row->i_area, DataType::TYPE_STRING)
                        ->setCellValue('C' . $i, $row->e_area)
                        ->setCellValue('D' . $i, $row->v_kas_kecil)
                        ->setCellValue('E' . $i, $row->v_kas_besar)
                        ->setCellValue('F' . $i, $row->v_kas_bank)
                        ->setCellValue('G' . $i, $row->v_total_biaya)
                        ->setCellValue('H' . $i, $row->v_omset)
                        ->setCellValue('I' . $i, $row->n_percent);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':I' . $i);
                    $i++;
                    $nomor++;
                }

                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $x . ':H' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);

                $lastRow = $i;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('D' . $lastRow, '=SUM(D' . $x . ':D' . ($i - 1) . ')')
                    ->setCellValue('E' . $lastRow, '=SUM(E' . $x . ':E' . ($i - 1) . ')')
                    ->setCellValue('F' . $lastRow, '=SUM(F' . $x . ':F' . ($i - 1) . ')')
                    ->setCellValue('G' . $lastRow, '=SUM(G' . $x . ':G' . ($i - 1) . ')')
                    ->setCellValue('H' . $lastRow, '=SUM(H' . $x . ':H' . ($i - 1) . ')')
                    ->setCellValue('I' . $lastRow, '=IFERROR(H' . $lastRow . '/(D' . $lastRow . '+E' . $lastRow . '+F' . $lastRow . '),0)');

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:C$lastRow");

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':I' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('I' . $lastRow . ':I' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $lastRow . ':H' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $lastRow . ':I' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            } else {
                $ada_data = false;
            }

            foreach (range('A', 'I') as $col) {
                $spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
            }

            /** SHEET 2 */
            $spreadsheet->createSheet();
            $spreadsheet->setActiveSheetIndex(1);
            $sheet2 = $spreadsheet->getActiveSheet();
            $sheet2->setTitle('Nasional');

            $sheet2->mergeCells("A1:D1");
            $sheet2->mergeCells("A2:D2");
            $sheet2->mergeCells("A3:D3");
            $sheet2->mergeCells("A4:D4");

            $h2 = 5;
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue('A1', "BIAYA VS OMSET NASIONAL")
                ->setCellValue('A2', 'Periode : ' . format_bulan_tahun($date_from) . ' s/d ' . format_bulan_tahun($date_to))
                ->setCellValue('A' . $h2, 'No')
                ->setCellValue('B' . $h2, 'Kode CoA')
                ->setCellValue('C' . $h2, 'Nama CoA')
                ->setCellValue('D' . $h2, 'Total Biaya');

            $sheet2->duplicateStyle($sharedStyle1, 'A1:D4');
            $sheet2->duplicateStyle($sharedStyle3, 'A' . $h2 . ':D' . $h2);

            /* -------- ISI DATA -------- */
            if ($query['sheet2']->num_rows() > 0) {
                $i2 = 6;
                $x2 = 6;
                $nomor2 = 1;

                foreach ($query['sheet2']->result() as $row) {

                    $sheet2->setCellValue('A' . $i2, $nomor2)
                        ->setCellValue('B' . $i2, $row->i_coa)
                        ->setCellValue('C' . $i2, $row->e_coa_name)
                        ->setCellValue('D' . $i2, $row->v_pv);

                    $sheet2->duplicateStyle($sharedStyle2, 'A' . $i2 . ':D' . $i2);
                    $i2++;
                    $nomor2++;
                }

                $sheet2
                    ->getStyle('D' . $x2 . ':D' . $i2)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $lastRow2 = $i2;
                $spreadsheet->setActiveSheetIndex(1)
                    ->setCellValue('A' . $lastRow2, 'TOTAL')
                    ->setCellValue('D' . $lastRow2, '=SUM(D' . $x2 . ':D' . ($i2 - 1) . ')');

                $sheet2->mergeCells("A$lastRow2:C$lastRow2");

                $sheet2->duplicateStyle($sharedStyle3, 'A' . $lastRow2 . ':D' . $lastRow2);
                $sheet2->getStyle('D' . $lastRow2 . ':D' . $lastRow2)->getFont()->setBold(true);

                $sheet2
                    ->getStyle('D' . $lastRow2 . ':D' . $lastRow2)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            foreach (range('A', 'D') as $col) {
                $sheet2->getColumnDimension($col)->setAutoSize(true);
            }
            /** END SHEET 2 */

            /** SHEET 3 */
            $spreadsheet->createSheet();
            $spreadsheet->setActiveSheetIndex(2);
            $sheet3 = $spreadsheet->getActiveSheet();
            $sheet3->setTitle('Area');

            $sheet3->mergeCells("A1:F1");
            $sheet3->mergeCells("A2:F2");
            $sheet3->mergeCells("A3:F3");
            $sheet3->mergeCells("A4:F4");

            $h3 = 5;
            $spreadsheet->setActiveSheetIndex(2)
                ->setCellValue('A1', "BIAYA VS OMSET PER AREA")
                ->setCellValue('A2', 'Periode : ' . format_bulan_tahun($date_from) . ' s/d ' . format_bulan_tahun($date_to))
                ->setCellValue('A' . $h3, 'No')
                ->setCellValue('B' . $h3, 'kode Area')
                ->setCellValue('C' . $h3, 'Nama Area')
                ->setCellValue('D' . $h3, 'Kode CoA')
                ->setCellValue('E' . $h3, 'Nama CoA')
                ->setCellValue('F' . $h3, 'Total Biaya');

            $sheet3->duplicateStyle($sharedStyle1, 'A1:F4');
            $sheet3->duplicateStyle($sharedStyle3, 'A' . $h3 . ':F' . $h3);

            /* -------- ISI DATA -------- */
            if ($query['sheet3']->num_rows() > 0) {
                $i3 = 6;
                $x3 = 6;
                $nomor3 = 1;

                foreach ($query['sheet3']->result() as $row) {

                    $sheet3->setCellValue('A' . $i3, $nomor3)
                        ->setCellValueExplicit('B' . $i3, $row->i_area, DataType::TYPE_STRING)
                        ->setCellValue('C' . $i3, $row->e_area)
                        ->setCellValue('D' . $i3, $row->i_coa)
                        ->setCellValue('E' . $i3, $row->e_coa_name)
                        ->setCellValue('F' . $i3, $row->v_pv);

                    $sheet3->duplicateStyle($sharedStyle2, 'A' . $i3 . ':F' . $i3);
                    $i3++;
                    $nomor3++;
                }

                $sheet3
                    ->getStyle('F' . $x3 . ':F' . $i3)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $lastRow3 = $i3;
                $spreadsheet->setActiveSheetIndex(2)
                    ->setCellValue('A' . $lastRow3, 'TOTAL')
                    ->setCellValue('F' . $lastRow3, '=SUM(F' . $x3 . ':F' . ($i3 - 1) . ')');

                $sheet3->mergeCells("A$lastRow3:E$lastRow3");

                $sheet3->duplicateStyle($sharedStyle3, 'A' . $lastRow3 . ':F' . $lastRow3);
                $sheet3->getStyle('F' . $lastRow3 . ':F' . $lastRow3)->getFont()->setBold(true);

                $sheet3
                    ->getStyle('F' . $lastRow3 . ':F' . $lastRow3)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            foreach (range('A', 'F') as $col) {
                $sheet3->getColumnDimension($col)->setAutoSize(true);
            }
            /** END SHEET 3 */

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Biaya_vs_Omset_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'pemakaian_meterai') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:O1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:O2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:O3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:O4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN PEMAKAIAN METERAI " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No. Nota')
                ->setCellValue('C' . $h, 'Tgl. Nota')
                ->setCellValue('D' . $h, 'Tgl. Jth Tempo')
                ->setCellValue('E' . $h, 'Area')
                ->setCellValue('F' . $h, 'KdLang')
                ->setCellValue('G' . $h, 'NmLang')
                ->setCellValue('H' . $h, 'TOP')
                ->setCellValue('I' . $h, 'Sales')
                ->setCellValue('J' . $h, 'Nilai Nota')
                ->setCellValue('K' . $h, 'Sisa Nota')
                ->setCellValue('L' . $h, 'Nilai Meterai')
                ->setCellValue('M' . $h, 'Jumlah Dibayar')
                ->setCellValue('N' . $h, 'No. Alokasi')
                ->setCellValue('O' . $h, 'Tgl. Alokasi');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:O4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':O' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $d_document = ($row->d_document) ? Date::PHPToExcel($row->d_document) : '';
                    $d_jatuh_tempo = ($row->d_jatuh_tempo) ? Date::PHPToExcel($row->d_jatuh_tempo) : '';
                    $d_alokasi = ($row->d_alokasi) ? Date::PHPToExcel($row->d_alokasi) : '';
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document)
                        ->setCellValue('C' . $i, $d_document)
                        ->setCellValue('D' . $i, $d_jatuh_tempo)
                        ->setCellValue('E' . $i, trim($row->e_area))
                        ->setCellValue('F' . $i, trim($row->i_customer))
                        ->setCellValue('G' . $i, trim($row->e_customer_name))
                        ->setCellValue('H' . $i, $row->n_customer_toplength)
                        ->setCellValue('I' . $i, trim($row->e_sales))
                        ->setCellValue('J' . $i, $row->v_bersih)
                        ->setCellValue('K' . $i, $row->v_sisa)
                        ->setCellValue('L' . $i, $row->v_meterai)
                        ->setCellValue('M' . $i, $row->v_alokasi)
                        ->setCellValue('N' . $i, $row->i_alokasi)
                        ->setCellValue('O' . $i, $d_alokasi);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':O' . $i);
                    $i++;
                    $nomor++;
                }
                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:I$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')')
                    ->setCellValue('L' . $lastRow, '=SUM(L' . $x . ':L' . ($i - 1) . ')')
                    ->setCellValue('M' . $lastRow, '=SUM(M' . $x . ':M' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':O' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':O' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()->getStyle('J' . $x . ':M' . $lastRow)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()->getStyle('C' . $x . ':D' . $lastRow)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()->getStyle('O' . $x . ':O' . $lastRow)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Pemakaian_Meterai_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_hitung_nilai_stock_hpp') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:H1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:H2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:H3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:H4");
            $h = 5;

            /** text periode */
            $text_periode = getBulan()[date('m', strtotime(@$periode . '-01'))] . ' ' . date('Y', strtotime(@$periode, '-01'));

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "INFORMASI HITUNG NILAI STOCK (HPP) ")
                ->setCellValue('A2', "Periode : $text_periode")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Kode Barang')
                ->setCellValue('C' . $h, 'Nama Barang')
                ->setCellValue('D' . $h, 'Motif/Warna')
                ->setCellValue('E' . $h, 'Beli')
                ->setCellValue('F' . $h, 'Saldo Akhir')
                ->setCellValue('G' . $h, 'Harga')
                ->setCellValue('H' . $h, 'Total');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:H4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':H' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', null, null, null, null, null, $laporan, null, null, false, null, $periode, null);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $v_total = ($row->v_price_manual * $row->n_quantity_sisa) - $row->v_total_diskon;

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_product_base)
                        ->setCellValue('C' . $i, $row->e_product_basename . ' ' . $row->e_size_name)
                        ->setCellValue('D' . $i, $row->e_color_name)
                        ->setCellValue('E' . $i, $row->n_quantity_beli)
                        ->setCellValue('F' . $i, $row->n_quantity_sisa)
                        ->setCellValue('G' . $i, $row->v_price_manual)
                        ->setCellValue('H' . $i, $v_total);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':H' . $i);
                    $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(18);
                    $i++;
                    $nomor++;
                }
                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:D$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('E' . $lastRow, '=SUM(E' . $x . ':E' . ($i - 1) . ')')
                    ->setCellValue('F' . $lastRow, '=SUM(F' . $x . ':F' . ($i - 1) . ')')
                    ->setCellValue('H' . $lastRow, '=SUM(H' . $x . ':H' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':H' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':H' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()->getStyle('G' . $x . ':H' . $lastRow)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Hitung_nilai_stock_(hpp)_' . $periode . ".xls";
        } else if ($laporan == 'saldo_hllpd') {
            $text = '';
            $_bulan = format_bulan($periode);
            $_bulan = substr($_bulan, 2);
            $text = 'Periode :' . $_bulan;

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "SALDO HLLPD")
                ->setCellValue("A3", "Periode : $text");
            $spreadsheet->getActiveSheet()->setTitle('Saldo HLLPD');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode);
            $h = 5;
            $header = ['No', 'Area', 'No Dokumen', 'Tanggal', 'Bank', 'No. Voucher', 'Tgl. Voucher', 'Debet', 'Kredit', 'Saldo'];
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
                        $no,
                        $row->area,
                        $row->i_document,
                        Date::PHPToExcel($row->d_document),
                        $row->e_coa_name_header,
                        $row->no_voucher,
                        Date::PHPToExcel($row->tanggal_voucher),
                        $row->debet,
                        $row->credit,
                        $row->balance
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[7] . $j . ":" . $abjad[9] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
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
            $a = 13;
            for ($i = 0; $i < count($header2); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . $h, $header2[$i]);
                $a++;
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[13] . $h . ":" . $abjad[17] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[13] . $h . ":" . $abjad[17] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[13] . $h . ":" . $abjad[17] . $h)->getAlignment()->setWrapText(true);

            for ($i = 0; $i < count($data_type); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[13] . $x, "$data_type[$i]")
                    ->setCellValue($abjad[14] . $x, "=" . $abjad[11] . $data_awalrow[$i])
                    ->setCellValue($abjad[15] . $x, "=SUM(" . $abjad[9] . $data_awalrow[$i] . ":" . $abjad[9] . ($data_akhirrow[$i] - 2) . ")")
                    ->setCellValue($abjad[16] . $x, "=SUM(" . $abjad[10] . $data_awalrow[$i] . ":" . $abjad[10] . ($data_akhirrow[$i] - 2) . ")")
                    ->setCellValue($abjad[17] . $x, "=" . $abjad[11] . ($data_akhirrow[$i] - 1));
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[13] . $x . ":" . $abjad[17] . $x);
                $spreadsheet->getActiveSheet()->getStyle($abjad[13] . $x . ":" . $abjad[17] . $x)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $x++;
            }
            /** End Sheet */
            $nama_file = 'HLLPD_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'umur_piutang') {
            $nbln = (int) substr($date_to_nota, 5, 2);
            $sbln = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $h = 4;
            $ncol = 12;
            $colLetter = 'L';
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN UMUR PIUTANG")
                ->setCellValue('A2', ($check_nota == 'nota') ? "Berdasarkan : Tanggal Nota ($date_to_nota)" : "Berdasarkan : Tanggal Jatuh Tempo ($date_to_nota)")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Nama Area')
                ->setCellValue('C' . $h, 'Kode Pelanggan')
                ->setCellValue('D' . $h, 'Nama Pelanggan')
                ->setCellValue('E' . $h, 'Total Piutang')
                ->setCellValue('F' . $h, '0-30')
                ->setCellValue('G' . $h, '31-60')
                ->setCellValue('H' . $h, '61-90')
                ->setCellValue('I' . $h, '90')
                ->setCellValue('J' . $h, 'Piutang Berjalan')
                ->setCellValue('K' . $h, 'Tahun Lalu');

            for ($i = 1; $i <= 12; $i++) {
                $colLetter = Coordinate::stringFromColumnIndex($ncol);
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($colLetter . $h, $sbln[$i - 1]);
                $ncol++;
            }

            $spreadsheet->getActiveSheet()->mergeCells("A1:" . $colLetter . "1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:" . $colLetter . "2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:" . $colLetter . "3");

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:' . $colLetter . '4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':' . $colLetter . $h);
            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode = null, $i_supplier_group);
            $no = 0;
            $i = $h + 1;
            $x = $i;
            if ($query->num_rows() > 0) {
                $nomor    = 1;
                $ntotal   = 0;
                $ntotkat1 = 0;
                $ntotkat2 = 0;
                $ntotkat3 = 0;
                $ntotkat4 = 0;
                $ntotkat5 = 0;
                foreach ($query->result() as $row) {
                    $no++;
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->e_area_name)
                        ->setCellValue('C' . $i, $row->i_customer)
                        ->setCellValue('D' . $i, $row->e_customer_name)
                        ->setCellValue('E' . $i, $row->total)
                        ->setCellValue('F' . $i, $row->kategori1)
                        ->setCellValue('G' . $i, $row->kategori2)
                        ->setCellValue('H' . $i, $row->kategori3)
                        ->setCellValue('I' . $i, $row->kategori4)
                        ->setCellValue('J' . $i, $row->kategori5)
                        ->setCellValue('K' . $i, $row->bln0)
                        ->setCellValue('L' . $i, $row->bln1)
                        ->setCellValue('M' . $i, $row->bln2)
                        ->setCellValue('N' . $i, $row->bln3)
                        ->setCellValue('O' . $i, $row->bln4)
                        ->setCellValue('P' . $i, $row->bln5)
                        ->setCellValue('Q' . $i, $row->bln6)
                        ->setCellValue('R' . $i, $row->bln7)
                        ->setCellValue('S' . $i, $row->bln8)
                        ->setCellValue('T' . $i, $row->bln9)
                        ->setCellValue('U' . $i, $row->bln10)
                        ->setCellValue('V' . $i, $row->bln11)
                        ->setCellValue('W' . $i, $row->bln12);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':W' . $i);
                    $spreadsheet->getActiveSheet()
                        ->getStyle('E' . $i . ':W' . $i)
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                    $ntotal   += $row->total;
                    $ntotkat1 += $row->kategori1;
                    $ntotkat2 += $row->kategori2;
                    $ntotkat3 += $row->kategori3;
                    $ntotkat4 += $row->kategori4;
                    $ntotkat5 += $row->kategori5;
                    $i++;
                    $nomor++;
                }

                $ntotjt       = $ntotkat1 + $ntotkat2 + $ntotkat3 + $ntotkat4;
                $ntotpersen   = $ntotal == 0 ? 0 : ($ntotal / $ntotal);
                $ntotjtpersen = $ntotal == 0 ? 0 : ($ntotjt / $ntotal);
                $nkat1persen  = $ntotal == 0 ? 0 : ($ntotkat1 / $ntotal);
                $nkat2persen  = $ntotal == 0 ? 0 : ($ntotkat2 / $ntotal);
                $nkat3persen  = $ntotal == 0 ? 0 : ($ntotkat3 / $ntotal);
                $nkat4persen  = $ntotal == 0 ? 0 : ($ntotkat4 / $ntotal);
                $nkat5persen  = $ntotal == 0 ? 0 : ($ntotkat5 / $ntotal);

                $lastRow = $i;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('E' . $lastRow, '=SUM(E' . $x . ':E' . ($i - 1) . ')')
                    ->setCellValue('F' . $lastRow, '=SUM(F' . $x . ':F' . ($i - 1) . ')')
                    ->setCellValue('G' . $lastRow, '=SUM(G' . $x . ':G' . ($i - 1) . ')')
                    ->setCellValue('H' . $lastRow, '=SUM(H' . $x . ':H' . ($i - 1) . ')')
                    ->setCellValue('I' . $lastRow, '=SUM(I' . $x . ':I' . ($i - 1) . ')')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')')
                    ->setCellValue('L' . $lastRow, '=SUM(L' . $x . ':L' . ($i - 1) . ')')
                    ->setCellValue('M' . $lastRow, '=SUM(M' . $x . ':M' . ($i - 1) . ')')
                    ->setCellValue('N' . $lastRow, '=SUM(N' . $x . ':N' . ($i - 1) . ')')
                    ->setCellValue('O' . $lastRow, '=SUM(O' . $x . ':O' . ($i - 1) . ')')
                    ->setCellValue('P' . $lastRow, '=SUM(P' . $x . ':P' . ($i - 1) . ')')
                    ->setCellValue('Q' . $lastRow, '=SUM(Q' . $x . ':Q' . ($i - 1) . ')')
                    ->setCellValue('R' . $lastRow, '=SUM(R' . $x . ':R' . ($i - 1) . ')')
                    ->setCellValue('S' . $lastRow, '=SUM(S' . $x . ':S' . ($i - 1) . ')')
                    ->setCellValue('T' . $lastRow, '=SUM(T' . $x . ':T' . ($i - 1) . ')')
                    ->setCellValue('U' . $lastRow, '=SUM(U' . $x . ':U' . ($i - 1) . ')')
                    ->setCellValue('V' . $lastRow, '=SUM(V' . $x . ':V' . ($i - 1) . ')')
                    ->setCellValue('W' . $lastRow, '=SUM(W' . $x . ':W' . ($i - 1) . ')');

                $spreadsheet->getActiveSheet()->mergeCells('A' . $lastRow . ':D' . $lastRow);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $lastRow . ':W' . $i);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':W' . $lastRow)->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()
                    ->getStyle('E' . $x . ':W' . $i)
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
                    ->setCellValue('C' . $i, $ntotkat4)
                    ->setCellValue('D' . $i, $nkat4persen);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "61-90 Hari")
                    ->setCellValue('C' . $i, $ntotkat3)
                    ->setCellValue('D' . $i, $nkat3persen);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "31-60 Hari")
                    ->setCellValue('C' . $i, $ntotkat2)
                    ->setCellValue('D' . $i, $nkat2persen);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, "0-30 Hari	")
                    ->setCellValue('C' . $i, $ntotkat1)
                    ->setCellValue('D' . $i, $nkat1persen);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Total Piutang Jatuh Tempo')
                    ->setCellValue('C' . $i, $ntotjt)
                    ->setCellValue('D' . $i, $ntotjtpersen);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Piutang Berjalan')
                    ->setCellValue('C' . $i, $ntotkat5)
                    ->setCellValue('D' . $i, $nkat5persen);

                $i = $i + 1;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, 'Total Piutang Keseluruhan')
                    ->setCellValue('C' . $i, $ntotal)
                    ->setCellValue('D' . $i, $ntotpersen);


                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'B' . $z . ':D' . $i);
                $spreadsheet->getActiveSheet()
                    ->getStyle('C' . $z . ':C' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('D' . $z . ':D' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);

                foreach (range('A', 'W') as $columnID) {
                    $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'UMUR_PIUTANG_' . @trim($e_area_name) . '_' . $date_to_nota . ".xls";
        } else if ($laporan == 'dnap_retur') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:L1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:L2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:L3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:L4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Debet Note AP(Retur)')
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Kode Supplier')
                ->setCellValue('C' . $h, 'Nama Supplier')
                ->setCellValue('D' . $h, 'No DN')
                ->setCellValue('E' . $h, 'Tgl DN')
                ->setCellValue('F' . $h, 'No. BBK')
                ->setCellValue('G' . $h, 'Tgl. BBK')
                ->setCellValue('H' . $h, 'Nilai Kotor')
                ->setCellValue('I' . $h, 'Diskon')
                ->setCellValue('J' . $h, 'Nilai Bersih')
                ->setCellValue('K' . $h, 'Sisa')
                ->setCellValue('L' . $h, 'Keterangan')
            ;

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:L4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':L' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_supplier)
                        ->setCellValue('C' . $i, $row->e_supplier_name)
                        ->setCellValue('D' . $i, $row->i_document)
                        ->setCellValue('E' . $i, Date::PHPToExcel($row->d_document))
                        ->setCellValue('F' . $i, $row->i_document_bbm)
                        ->setCellValue('G' . $i, Date::PHPToExcel($row->d_document_bbm))
                        ->setCellValue('H' . $i, $row->v_gross)
                        ->setCellValue('I' . $i, $row->v_discount)
                        ->setCellValue('J' . $i, $row->v_netto)
                        ->setCellValue('K' . $i, $row->v_sisa)
                        ->setCellValue('L' . $i, $row->e_remark);

                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':L' . $i);

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:G$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('H' . $lastRow, '=SUM(H' . $x . ':H' . ($i - 1) . ')')
                    ->setCellValue('I' . $lastRow, '=SUM(I' . $x . ':I' . ($i - 1) . ')')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':L' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':L' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':K' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('E' . $x . ':E' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);

                foreach (range('A', 'L') as $columnID) {
                    $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Nota_Debet_AP_Retur_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'alokasidnap_retur') {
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
                ->setCellValue('A1', "LAPORAN ALOKASI DN AP (RETUR)")
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'Kode Supplier')
                ->setCellValue('C' . $h, 'Nama Pemasok')
                ->setCellValue('D' . $h, 'No. Alokasi')
                ->setCellValue('E' . $h, 'Tgl. Alokasi')
                ->setCellValue('F' . $h, 'No. DN')
                ->setCellValue('G' . $h, 'Tgl. DN')
                ->setCellValue('H' . $h, 'Jml Pembayaran')
                ->setCellValue('I' . $h, 'No. Nota')
                ->setCellValue('J' . $h, 'Tgl. Nota')
                ->setCellValue('K' . $h, 'Tgl. Jatuh Tempo')
                ->setCellValue('L' . $h, 'No Nota Pemasok')
                ->setCellValue('M' . $h, 'Nilai Alokasi')
                ->setCellValue('N' . $h, 'Jml Nota')
                ->setCellValue('O' . $h, 'Sisa Nota')
                ->setCellValue('P' . $h, 'Keterangan');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:P4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':P' . $h);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_supplier)
                        ->setCellValue('C' . $i, $row->e_supplier_name)
                        ->setCellValue('D' . $i, $row->i_document)
                        ->setCellValue('E' . $i, Date::PHPToExcel($row->d_document))
                        ->setCellValue('F' . $i, $row->i_dn)
                        ->setCellValue('G' . $i, Date::PHPToExcel($row->d_dn))
                        ->setCellValue('H' . $i, $row->v_dn)
                        ->setCellValue('I' . $i, $row->i_nota)
                        ->setCellValue('J' . $i, Date::PHPToExcel($row->d_nota))
                        ->setCellValue('K' . $i, Date::PHPToExcel($row->d_jatuh_tempo))
                        ->setCellValue('L' . $i, $row->i_faktur_supplier)
                        ->setCellValue('M' . $i, $row->v_alokasi)
                        ->setCellValue('N' . $i, $row->v_jumlah_nota)
                        ->setCellValue('O' . $i, $row->v_sisa_nota)
                        ->setCellValue('P' . $i, $row->e_remark);
                    $i++;
                    $nomor++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':P' . $i);
                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:G$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('H' . $lastRow, '=SUM(H' . $x . ':H' . ($i - 1) . ')')
                    ->setCellValue('M' . $lastRow, '=SUM(M' . $x . ':M' . ($i - 1) . ')')
                    ->setCellValue('N' . $lastRow, '=SUM(N' . $x . ':N' . ($i - 1) . ')')
                    ->setCellValue('O' . $lastRow, '=SUM(O' . $x . ':O' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':P' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':L' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('H' . $x . ':H' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('M' . $x . ':O' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('E' . $x . ':E' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('G' . $x . ':G' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':K' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);

                foreach (range('A', 'P') as $columnID) {
                    $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Laporan_Alokasi_DNAP_RETUR_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'dnap_nonretur') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:N1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:N2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:N3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:N4");
            $h = 5;

            $date_from_formatted = date('d F Y', strtotime($date_from));
            $date_to_formatted   = date('d F Y', strtotime($date_to));

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "Nota Debet AP (Non Retur)")
                ->setCellValue('A2', "Periode : $date_from_formatted s/d $date_to_formatted")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No DN Non Retur')
                ->setCellValue('C' . $h, 'Tgl DN Non Retur')
                ->setCellValue('D' . $h, 'Kode Supplier')
                ->setCellValue('E' . $h, 'Nama Supplier')
                ->setCellValue('F' . $h, 'No CoA')
                ->setCellValue('G' . $h, 'Nama CoA')
                ->setCellValue('H' . $h, 'No Referensi')
                ->setCellValue('I' . $h, 'Tgl Referensi')
                ->setCellValue('J' . $h, 'Kotor')
                ->setCellValue('K' . $h, 'Potongan')
                ->setCellValue('L' . $h, 'Nilai Bersih')
                ->setCellValue('M' . $h, 'Nilai Sisa')
                ->setCellValue('N' . $h, 'Keterangan');

            $sheet = $spreadsheet->getActiveSheet();

            $sheet->getColumnDimension('A')->setWidth(6);   // No
            $sheet->getColumnDimension('B')->setWidth(22);  // No DN Non Retur
            $sheet->getColumnDimension('C')->setWidth(22);  // Tgl DN Non Retur
            $sheet->getColumnDimension('D')->setWidth(16);  // Kode Supplier
            $sheet->getColumnDimension('E')->setWidth(28);  // Nama Supplier
            $sheet->getColumnDimension('F')->setWidth(15);  // No CoA
            $sheet->getColumnDimension('G')->setWidth(35);  // Nama CoA
            $sheet->getColumnDimension('H')->setWidth(20);  // No Referensi
            $sheet->getColumnDimension('I')->setWidth(22);  // Tgl Referensi
            $sheet->getColumnDimension('J')->setWidth(18);  // Kotor
            $sheet->getColumnDimension('K')->setWidth(18);  // Potongan
            $sheet->getColumnDimension('L')->setWidth(20);  // Nilai Bersih
            $sheet->getColumnDimension('M')->setWidth(20);  // Nilai Sisa
            $sheet->getColumnDimension('N')->setWidth(50);  // Keterangan

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:N4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':N' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document)
                        ->setCellValue('C' . $i, Date::PHPToExcel($row->d_document))
                        ->setCellValue('D' . $i, $row->i_supplier)
                        ->setCellValue('E' . $i, $row->e_supplier_name)
                        ->setCellValue('F' . $i, $row->i_coa)
                        ->setCellValue('G' . $i, $row->e_coa_name)
                        ->setCellValue('H' . $i, $row->i_referensi)
                        ->setCellValue('I' . $i, Date::PHPToExcel($row->d_referensi))
                        ->setCellValue('J' . $i, $row->v_gross)
                        ->setCellValue('K' . $i, $row->v_disc)
                        ->setCellValue('L' . $i, $row->v_total)
                        ->setCellValue('M' . $i, $row->v_sisa)
                        ->setCellValue('N' . $i, $row->e_remark);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':N' . $i);
                    $i++;
                    $nomor++;
                }

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:I$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')')
                    ->setCellValue('L' . $lastRow, '=SUM(L' . $x . ':L' . ($i - 1) . ')')
                    ->setCellValue('M' . $lastRow, '=SUM(M' . $x . ':M' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':N' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':N' . $lastRow)->getFont()->setBold(true);

                $spreadsheet->getActiveSheet()
                    ->getStyle('C' . $x . ':C' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':I' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':M' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()
                    ->getStyle('J' . $x . ':M' . $lastRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $spreadsheet->getActiveSheet()
                    ->getStyle('A' . $x . ':A' . ($lastRow - 1))
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Nota_Debet_AP_NonRetur_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'alokasidnap_nonretur') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);
            /* foreach (range('A', 'K') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            } */
            $spreadsheet->getActiveSheet()->mergeCells("A1:Q1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:Q2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:Q3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:Q4");
            $h = 5;

            $date_from_formatted = date('d F Y', strtotime($date_from));
            $date_to_formatted   = date('d F Y', strtotime($date_to));

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN ALOKASI DN AP (NON RETUR)")
                ->setCellValue('A2', "Periode : $date_from_formatted s/d $date_to_formatted")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No. Alokasi')
                ->setCellValue('C' . $h, 'Tgl. Alokasi')
                ->setCellValue('D' . $h, 'No. DN Non Retur')
                ->setCellValue('E' . $h, 'Tgl. DN Non Retur')
                ->setCellValue('F' . $h, 'Kode Supplier')
                ->setCellValue('G' . $h, 'Nama Supplier')
                ->setCellValue('H' . $h, 'Nama CoA')
                ->setCellValue('I' . $h, 'Jml Alokasi Total')
                ->setCellValue('J' . $h, 'Jml Alokasi Total Lebih')
                ->setCellValue('K' . $h, 'No. Nota')
                ->setCellValue('L' . $h, 'Tgl. Nota')
                ->setCellValue('M' . $h, 'Nilai Nota')
                ->setCellValue('N' . $h, 'Nilai Bayar')
                ->setCellValue('O' . $h, 'Nilai Sisa Nota')
                ->setCellValue('P' . $h, 'Tgl. Jatuh Tempo')
                ->setCellValue('Q' . $h, 'No. Faktur Supplier');
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->getColumnDimension('A')->setWidth(5);   // No
            $sheet->getColumnDimension('B')->setWidth(18);  // No. Alokasi
            $sheet->getColumnDimension('C')->setWidth(18);  // Tgl. Alokasi
            $sheet->getColumnDimension('D')->setWidth(18);  // No. DN Non Retur
            $sheet->getColumnDimension('E')->setWidth(15);  // Tgl. DN Non Retur
            $sheet->getColumnDimension('F')->setWidth(15);  // Kode Supplier
            $sheet->getColumnDimension('G')->setWidth(25);  // Nama Supplier
            $sheet->getColumnDimension('H')->setWidth(32);  // Nama CoA
            $sheet->getColumnDimension('I')->setWidth(18);  // Jml Alokasi Total
            $sheet->getColumnDimension('J')->setWidth(22);  // Jml Alokasi Total Lebih
            $sheet->getColumnDimension('K')->setWidth(18);  // No. Nota
            $sheet->getColumnDimension('L')->setWidth(15);  // Tgl. Nota
            $sheet->getColumnDimension('M')->setWidth(18);  // Nilai Nota
            $sheet->getColumnDimension('N')->setWidth(18);  // Nilai Bayar
            $sheet->getColumnDimension('O')->setWidth(20);  // Nilai Sisa Nota
            $sheet->getColumnDimension('P')->setWidth(18);  // Tgl. Jatuh Tempo
            $sheet->getColumnDimension('Q')->setWidth(22);  // No. Faktur Supplier

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:Q4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':Q' . $h);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document)
                        ->setCellValue('C' . $i, Date::PHPToExcel($row->d_document))
                        ->setCellValue('D' . $i, $row->i_document_ref)
                        ->setCellValue('E' . $i, Date::PHPToExcel($row->d_document_ref))
                        ->setCellValue('F' . $i, $row->i_supplier)
                        ->setCellValue('G' . $i, $row->e_supplier_name)
                        ->setCellValue('H' . $i, $row->e_coa_name)
                        ->setCellValue('I' . $i, $row->v_alokasi_total)
                        ->setCellValue('J' . $i, $row->v_alokasi_total_lebih)
                        ->setCellValue('K' . $i, $row->i_nota)
                        ->setCellValue('L' . $i, Date::PHPToExcel($row->d_nota))
                        ->setCellValue('M' . $i, $row->v_nota_alokasi)
                        ->setCellValue('N' . $i, $row->v_jumlah)
                        ->setCellValue('O' . $i, $row->v_sisa_nota)
                        ->setCellValue('P' . $i, Date::PHPToExcel($row->d_jatuh_tempo))
                        ->setCellValue('Q' . $i, $row->i_faktur_supplier);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':Q' . $i);
                    $i++;
                    $nomor++;
                }
                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:L$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('M' . $lastRow, '=SUM(M' . $x . ':M' . ($i - 1) . ')')
                    ->setCellValue('N' . $lastRow, '=SUM(N' . $x . ':N' . ($i - 1) . ')')
                    ->setCellValue('O' . $lastRow, '=SUM(O' . $x . ':O' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':Q' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':Q' . $lastRow)->getFont()->setBold(true);

                $spreadsheet->getActiveSheet()
                    ->getStyle('M' . $x . ':O' . $lastRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $spreadsheet->getActiveSheet()
                    ->getStyle('A' . $x . ':A' . ($lastRow - 1))
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $spreadsheet->getActiveSheet()
                    ->getStyle('C' . $x . ':C' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('E' . $x . ':E' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('L' . $x . ':L' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('Q' . $x . ':Q' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()
                    ->getStyle('I' . $x . ':J' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()
                    ->getStyle('M' . $x . ':O' . $i)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Laporan_Alokasi_DNAP_NONRETUR_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'cnap') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:F1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:F2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:F3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:F4");
            $h = 5;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "Nota Kredit AP")
                ->setCellValue('A2', "Periode : $date_from s/d $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'No CN AP')
                ->setCellValue('C' . $h, 'Tgl CN AP')
                ->setCellValue('D' . $h, 'Nama Supplier')
                ->setCellValue('E' . $h, 'Nilai')
                ->setCellValue('F' . $h, 'Sisa Nota');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:F4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':F' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 6;
                $x = 6;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_document)
                        ->setCellValue('C' . $i, $row->d_document)
                        ->setCellValue('D' . $i, $row->e_supplier_name)
                        ->setCellValue('E' . $i, $row->v_bersih)
                        ->setCellValue('F' . $i, $row->v_sisa);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':F' . $i);
                    $i++;
                    $nomor++;
                }

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:D$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('E' . $lastRow, '=SUM(E' . $x . ':E' . ($i - 1) . ')')
                    ->setCellValue('F' . $lastRow, '=SUM(F' . $x . ':F' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':F' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':F' . $lastRow)->getFont()->setBold(true);

                // Format total sebagai currency
                $spreadsheet->getActiveSheet()
                    ->getStyle('E' . $x . ':F' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                foreach (range('A', 'F') as $columnID) {
                    $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = 'Nota_Kredit_AP_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'cash_flow') {
            $tahun  = substr($periode, 0, 4);
            $nbln   = (int) substr($periode, 5, 2);
            $tahunx = (int)$tahun - 1;
            $ntot   = $nbln;
            $sbln   = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
            $judul  = "CASH FLOW PERIODE " . $sbln[$nbln - 1] . " " . $tahun;

            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $h = 3;
            $ncol = 3;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN CASH FLOW")
                ->setCellValue('A2', $judul)
                ->setCellValue('A' . $h, 'Kode CoA')
                ->setCellValue('B' . $h, 'Nama CoA');

            for ($i = 0; $i <= $ntot; $i++) {
                $colLetter = Coordinate::stringFromColumnIndex($ncol);
                if ($i == 0) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue($colLetter . $h, $sbln[11] . ' ' . $tahunx);
                } else {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue($colLetter . $h, $sbln[$i - 1] . ' ' . $tahun);
                }
                $ncol++;
            }

            $spreadsheet->getActiveSheet()->mergeCells("A1:" . $colLetter . "1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:" . $colLetter . "2");

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:' . $colLetter . $h);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':' . $colLetter . $h);


            $h = 4;
            $ncol = 3;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $h, 'PENERIMAAN')
                ->setCellValue('B' . $h, '');
            for ($i = 0; $i <= $ntot; $i++) {
                $colLetter = Coordinate::stringFromColumnIndex($ncol);
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($colLetter . $h, '');
                $ncol++;
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
            $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);

            $h++;

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode, $i_supplier_group);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $ncol = 3;
                    for ($i = 0; $i <= $ntot; $i++) {
                        $colLetter = Coordinate::stringFromColumnIndex($ncol);
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue('A' . $h, $row->i_coa)
                            ->setCellValue('B' . $h, $row->e_coa_name);
                        if ($i == 0) {
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($colLetter . $h, $row->bln00);
                        } else {
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($colLetter . $h, $row->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                        }
                        $ncol++;
                    }
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                    $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                    $h++;
                }
            } else {
                $ada_data = false;
            }

            $query  = $this->mmaster->cf_kasmasuk_total($periode);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $h, 'TOTAL PENERIMAAN')
                        ->setCellValue('B' . $h, '')
                        ->setCellValue($colLetter . $h, $row->bln00);
                    $ncol = 3;
                    for ($i = 0; $i <= $ntot; $i++) {
                        $colLetter = Coordinate::stringFromColumnIndex($ncol);
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue($colLetter . $h, $row->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                        $ncol++;
                    }
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                    $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                    $h++;
                }
            } else {
                $ada_data = false;
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
            $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);

            $h++;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
            $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);

            // PENGELUARAN
            $isikk    = $this->mmaster->cf_kaskeluar($periode);
            $isikktot = $this->mmaster->cf_kaskeluar_total($periode);
            $isikmkk  = $this->mmaster->cf_kasmasukkeluar_total($periode);
            $isitot1  = $this->mmaster->cf_kaskeluartotal1($periode);
            $isitot2  = $this->mmaster->cf_kaskeluartotal2($periode);
            $isitot3  = $this->mmaster->cf_kaskeluartotal3($periode);
            $isitot4  = $this->mmaster->cf_kaskeluartotal4($periode);
            $isisaldokb = $this->mmaster->cf_saldokasbank($periode);
            $isisaldokb_sel = $this->mmaster->cf_saldokasbank_sel($periode);
            $isisaldokb_tot = $this->mmaster->cf_saldokasbank_total($periode);
            $isisaldokb_tot_sel = $this->mmaster->cf_saldokasbank_total_selisih($periode);

            // Judul Pengeluaran
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $h, 'PENGELUARAN')
                ->setCellValue('B' . $h, '');
            for ($i = 0; $i <= $ntot; $i++) {
                $colLetter = Coordinate::stringFromColumnIndex($ncol);
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($colLetter . $h, '');
                $ncol++;
            }

            // Detail Pengeluaran
            $ikat1 = '';
            $ikat2 = '';
            $ikat3 = '';
            $ikat4 = '';
            $ikat21 = '';
            $ikat31 = '';
            $ikat41 = '';
            $ekategori1 = '';
            $ekategori2 = '';
            $ekategori3 = '';
            $ekategori4 = '';
            $ekategori11 = '';
            $ekategori21 = '';
            $ekategori31 = '';
            $ekategori41 = '';

            foreach ($isitot1->result() as $row1) {
                $ikat1 = $row1->i_kategori1;
                $ekategori1 = $row1->e_kategori1_name;
                foreach ($isitot2->result() as $row2) {
                    $ikat2 = $row2->i_kategori1 . $row2->i_kategori2;
                    $ekategori2 = $row2->e_kategori2_name;
                    if ($ikat1 == $row2->i_kategori1) {
                        $h++;
                        $ikat21 = $row2->i_kategori1 . $row2->i_kategori2;
                        $ekategori11 = $row2->e_kategori1_name;
                        $ekategori21 = $row2->e_kategori2_name;
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue('A' . $h, $ekategori2)
                            ->setCellValue('B' . $h, '')
                            ->setCellValue('C' . $h, '');
                        $ncol = 3;
                        for ($i = 0; $i <= $ntot; $i++) {
                            $colLetter = Coordinate::stringFromColumnIndex($ncol);
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($colLetter . $h, '');
                            $ncol++;
                        }
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);

                        foreach ($isitot3->result() as $row3) {
                            $ikat3 = $row3->i_kategori1 . $row3->i_kategori2 . $row3->i_kategori3;
                            $ekategori3 = $row3->e_kategori3_name;
                            if ($ikat2 == $row3->i_kategori1 . $row3->i_kategori2) {
                                $ikat31 = $row3->i_kategori1 . $row3->i_kategori2 . $row3->i_kategori3;
                                $ekategori31 = $row3->e_kategori3_name;
                                if ($ekategori2 <> $ekategori3) {
                                    $h++;
                                    $spreadsheet->setActiveSheetIndex(0)
                                        ->setCellValue('A' . $h, $ekategori3)
                                        ->setCellValue('B' . $h, '')
                                        ->setCellValue('C' . $h, '');
                                    $ncol = 3;
                                    for ($i = 0; $i <= $ntot; $i++) {
                                        $colLetter = Coordinate::stringFromColumnIndex($ncol);
                                        $spreadsheet->setActiveSheetIndex(0)
                                            ->setCellValue($colLetter . $h, '');
                                        $ncol++;
                                    }
                                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                                    $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                                }
                                foreach ($isitot4->result() as $row4) {
                                    $ikat4 = $row4->i_kategori1 . $row4->i_kategori2 . $row4->i_kategori3 . $row4->i_kategori4;
                                    $ekategori4 = $row4->e_kategori4_name;
                                    if ($ikat3 == $row4->i_kategori1 . $row4->i_kategori2 . $row4->i_kategori3) {
                                        $ikat41 = $row4->i_kategori1 . $row4->i_kategori2 . $row4->i_kategori3 . $row4->i_kategori4;
                                        $ekategori41 = $row4->e_kategori4_name;
                                        if ($ekategori3 <> $ekategori4) {
                                            $h++;
                                            $spreadsheet->setActiveSheetIndex(0)
                                                ->setCellValue('A' . $h, $ekategori4)
                                                ->setCellValue('B' . $h, '')
                                                ->setCellValue('C' . $h, '');
                                            $ncol = 3;
                                            for ($i = 0; $i <= $ntot; $i++) {
                                                $colLetter = Coordinate::stringFromColumnIndex($ncol);
                                                $spreadsheet->setActiveSheetIndex(0)
                                                    ->setCellValue($colLetter . $h, '');
                                                $ncol++;
                                            }
                                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                                            $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                                                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                                        }

                                        foreach ($isikk->result() as $row) {
                                            if ($ikat4 == $row->i_kategori1 . $row->i_kategori2 . $row->i_kategori3 . $row->i_kategori4) {
                                                if ($ikat4 == $row->i_kategori1 . $row->i_kategori2 . $row->i_kategori3 . $row->i_kategori4) {
                                                    $h++;
                                                    $spreadsheet->setActiveSheetIndex(0)
                                                        ->setCellValue('A' . $h, $row->i_coa)
                                                        ->setCellValue('B' . $h, $row->e_coa_name)
                                                        ->setCellValue('C' . $h, $row->bln00);
                                                    $ncol = 3;
                                                    for ($i = 0; $i <= $ntot; $i++) {
                                                        $colLetter = Coordinate::stringFromColumnIndex($ncol);
                                                        $spreadsheet->setActiveSheetIndex(0)
                                                            ->setCellValue($colLetter . $h, $row->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                                                        $ncol++;
                                                    }
                                                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                                                    $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                                                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                                                }
                                            }
                                        }

                                        foreach ($isitot4->result() as $row41) {
                                            if ($ikat41 == $row41->i_kategori1 . $row41->i_kategori2 . $row41->i_kategori3 . $row41->i_kategori4) {
                                                $h++;
                                                $spreadsheet->setActiveSheetIndex(0)
                                                    ->setCellValue('A' . $h, 'TOTAL ' . $ekategori41)
                                                    ->setCellValue('B' . $h, '')
                                                    ->setCellValue('C' . $h, $row41->bln00);
                                                $ncol = 3;
                                                for ($i = 0; $i <= $ntot; $i++) {
                                                    $colLetter = Coordinate::stringFromColumnIndex($ncol);
                                                    $spreadsheet->setActiveSheetIndex(0)
                                                        ->setCellValue($colLetter . $h, $row41->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                                                    $ncol++;
                                                }
                                                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                                                $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                                                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                                            }
                                        }
                                    }
                                }
                                if ($ekategori3 <> $ekategori41) {
                                    foreach ($isitot3->result() as $row31) {
                                        if ($ikat31 == $row31->i_kategori1 . $row31->i_kategori2 . $row31->i_kategori3) {
                                            $h++;
                                            $spreadsheet->setActiveSheetIndex(0)
                                                ->setCellValue('A' . $h, 'TOTAL ' . $ekategori31)
                                                ->setCellValue('B' . $h, '')
                                                ->setCellValue('C' . $h, $row31->bln00);
                                            $ncol = 3;
                                            for ($i = 0; $i <= $ntot; $i++) {
                                                $colLetter = Coordinate::stringFromColumnIndex($ncol);
                                                $spreadsheet->setActiveSheetIndex(0)
                                                    ->setCellValue($colLetter . $h, $row31->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                                                $ncol++;
                                            }
                                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                                            $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                                                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                                        }
                                    }
                                }
                            }
                        }
                        if ($ekategori2 <> $ekategori31) {
                            foreach ($isitot2->result() as $row21) {
                                if ($ikat21 == $row21->i_kategori1 . $row21->i_kategori2) {
                                    $h++;
                                    $spreadsheet->setActiveSheetIndex(0)
                                        ->setCellValue('A' . $h, 'TOTAL ' . $ekategori21)
                                        ->setCellValue('B' . $h, '')
                                        ->setCellValue('C' . $h, $row21->bln00);
                                    $ncol = 3;
                                    for ($i = 0; $i <= $ntot; $i++) {
                                        $colLetter = Coordinate::stringFromColumnIndex($ncol);
                                        $spreadsheet->setActiveSheetIndex(0)
                                            ->setCellValue($colLetter . $h, $row21->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                                        $ncol++;
                                    }
                                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                                    $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                                }
                            }
                        }
                    }
                }
                $h++;
            }
            if ($ekategori1 <> $ekategori21) {
                foreach ($isitot1->result() as $row11) {
                    if ($ikat1 == $row11->i_kategori1) {
                        $h++;
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue('A' . $h, 'TOTAL ' . $ekategori11)
                            ->setCellValue('B' . $h, '')
                            ->setCellValue('C' . $h, $row11->bln00);
                        $ncol = 3;
                        for ($i = 0; $i <= $ntot; $i++) {
                            $colLetter = Coordinate::stringFromColumnIndex($ncol);
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($colLetter . $h, $row11->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                            $ncol++;
                        }
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                    }
                }
            }

            // Total Pengeluaran
            foreach ($isikktot->result() as $tot) {
                $h++;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $h, 'TOTAL PENGELUARAN')
                    ->setCellValue('B' . $h, '')
                    ->setCellValue('C' . $h, $tot->bln00);
                $ncol = 3;
                for ($i = 0; $i <= $ntot; $i++) {
                    $colLetter = Coordinate::stringFromColumnIndex($ncol);
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue($colLetter . $h, $tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                    $ncol++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            }

            $h++;

            // Total Kas Bersih
            $total = [];
            foreach ($isikmkk->result() as $tot) {
                $h++;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $h, '')
                    ->setCellValue('B' . $h, '(+)/(-) KAS BERSIH')
                    ->setCellValue('C' . $h, $tot->bln00);
                $ncol = 3;
                for ($i = 0; $i <= $ntot; $i++) {
                    $colLetter = Coordinate::stringFromColumnIndex($ncol);
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue($colLetter . $h, $tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                    $ncol++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            }

            $h++;

            // Saldo Kas Bank
            foreach ($isisaldokb->result() as $tot) {
                $h++;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $h, '')
                    ->setCellValue('B' . $h, $tot->e_coa_name)
                    ->setCellValue('C' . $h, $tot->bln00);
                $ncol = 3;
                for ($i = 0; $i <= $ntot; $i++) {
                    $colLetter = Coordinate::stringFromColumnIndex($ncol);
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue($colLetter . $h, $tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                    $ncol++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            }

            $h++;
            // Judul Cross check Cash Flow
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $h, '')
                ->setCellValue('B' . $h, 'Cross check Cash Flow')
                ->setCellValue('C' . $h, '');
            $ncol = 3;
            for ($i = 0; $i <= $ntot; $i++) {
                $colLetter = Coordinate::stringFromColumnIndex($ncol);
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($colLetter . $h, '');
                $ncol++;
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            }

            $h++;

            // +/- Saldo Kas Bank
            foreach ($isisaldokb_sel->result() as $tot) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $h, '')
                    ->setCellValue('B' . $h, $tot->e_coa_name)
                    ->setCellValue('C' . $h, $tot->bln00);
                $ncol = 3;
                for ($i = 0; $i <= $ntot; $i++) {
                    $colLetter = Coordinate::stringFromColumnIndex($ncol);
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue($colLetter . $h, $tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                    $ncol++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            }

            // Baris kosong
            $h++;

            // Total +/- Kas Bank
            foreach ($isisaldokb_tot->result() as $tot) {
                $h++;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $h, '')
                    ->setCellValue('B' . $h, 'Total +/- Kas Bank')
                    ->setCellValue('C' . $h, $tot->bln00);
                $ncol = 3;
                for ($i = 0; $i <= $ntot; $i++) {
                    $colLetter = Coordinate::stringFromColumnIndex($ncol);
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue($colLetter . $h, $tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                    $ncol++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            }

            // Baris kosong
            $h++;

            // Selisih
            foreach ($isisaldokb_tot_sel->result() as $tot) {
                $h++;
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $h, '')
                    ->setCellValue('B' . $h, 'Selisih')
                    ->setCellValue('C' . $h, $tot->bln00);
                $ncol = 3;
                for ($i = 0; $i <= $ntot; $i++) {
                    $colLetter = Coordinate::stringFromColumnIndex($ncol);
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue($colLetter . $h, $tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)});
                    $ncol++;
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $h . ':' . $colLetter . $h);
                $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':' . $colLetter . $h)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            }

            $spreadsheet->getActiveSheet()
                ->getStyle('C4' . ':' . $colLetter . $h)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

            foreach (range('A', $colLetter) as $columnID) {
                $spreadsheet->getActiveSheet()
                    ->getColumnDimension($columnID)
                    ->setAutoSize(true);
            }

            /** End Sheet */
            $nama_file = 'CASH_FLOW_' . $periode . ".xls";
        } else if ($laporan == 'opname_giro') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:M1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:M2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:M3");

            $h = 4;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "LAPORAN OPNAME GIRO " . @trim($e_area_name))
                ->setCellValue('A2', "s.d Tgl : $date_to")
                ->setCellValue('A' . $h, 'No')
                ->setCellValue('B' . $h, 'NO Dokumen')
                ->setCellValue('C' . $h, 'Tgl Dokumen')
                ->setCellValue('D' . $h, 'Area')
                ->setCellValue('E' . $h, 'Kode Pelanggan')
                ->setCellValue('F' . $h, 'Nama Pelanggan')
                ->setCellValue('G' . $h, 'Terima')
                ->setCellValue('H' . $h, 'Tanggal Cair')
                ->setCellValue('I' . $h, 'Tanggal Tolak')
                ->setCellValue('J' . $h, 'Jatuh Tempo')
                ->setCellValue('K' . $h, 'Bank')
                ->setCellValue('L' . $h, 'Jumlah')
                ->setCellValue('M' . $h, 'Keterangan');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':M' . ($h + 1));
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota = null, $periode = null, $i_supplier_group);

            if ($query->num_rows() > 0) {
                $i = 5;
                $x = 5;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_giro_id)
                        ->setCellValue('C' . $i, $row->d_giro)
                        ->setCellValue('D' . $i, $row->e_area)
                        ->setCellValue('E' . $i, $row->i_customer)
                        ->setCellValue('F' . $i, $row->e_customer_name)
                        ->setCellValue('G' . $i, $row->d_giro_terima)
                        ->setCellValue('H' . $i, $row->d_giro_cair)
                        ->setCellValue('I' . $i, $row->d_giro_tolak)
                        ->setCellValue('J' . $i, $row->d_giro_duedate)
                        ->setCellValue('K' . $i, $row->e_giro_bank)
                        ->setCellValue('L' . $i, $row->jml)
                        ->setCellValue('M' . $i, $row->e_giro_description);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':M' . $i);
                    $i++;
                    $nomor++;
                }

                $spreadsheet->getActiveSheet()
                    ->getStyle('L' . $x . ':L' . $i)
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
            $nama_file = 'Opname_Giro_' . @trim($e_area_name) . '_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'mutasi_nilai_stock_hpp') {
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);

            $spreadsheet->getActiveSheet()->mergeCells("A1:V1");
            $spreadsheet->getActiveSheet()->mergeCells("A2:V2");
            $spreadsheet->getActiveSheet()->mergeCells("A3:V3");
            $spreadsheet->getActiveSheet()->mergeCells("A4:V4");

            $h5 = 5;
            $h6 = 6;
            $h7 = 7;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $h5, 'No')
                ->setCellValue('B' . $h5, 'Kode Produk')
                ->setCellValue('C' . $h5, 'Nama Produk')
                ->setCellValue('D' . $h5, 'Harga');
            $spreadsheet->getActiveSheet()->mergeCells("A{$h5}:A{$h7}");
            $spreadsheet->getActiveSheet()->mergeCells("B{$h5}:B{$h7}");
            $spreadsheet->getActiveSheet()->mergeCells("C{$h5}:C{$h7}");
            $spreadsheet->getActiveSheet()->mergeCells("D{$h5}:D{$h7}");

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('E' . $h5, 'Saldo Awal')
                ->setCellValue('G' . $h5, 'Masuk')
                ->setCellValue('M' . $h5, 'Keluar')
                ->setCellValue('U' . $h5, 'Saldo Akhir');
            $spreadsheet->getActiveSheet()->mergeCells("E{$h5}:F{$h5}");
            $spreadsheet->getActiveSheet()->mergeCells("G{$h5}:L{$h5}");
            $spreadsheet->getActiveSheet()->mergeCells("M{$h5}:T{$h5}");
            $spreadsheet->getActiveSheet()->mergeCells("U{$h5}:V{$h5}");

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('E' . $h6, 'Qty') // QTY Saldo Awal
                ->setCellValue('F' . $h6, 'RP'); // RP saldo awal
            $spreadsheet->getActiveSheet()->mergeCells("E{$h6}:E{$h7}");
            $spreadsheet->getActiveSheet()->mergeCells("F{$h6}:F{$h7}");

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('G' . $h6, 'Beli') // Beli Masuk
                ->setCellValue('I' . $h6, 'Retur') // Retur Masuk
                ->setCellValue('K' . $h6, 'Retur Cabang'); // Retur Cabang Masuk
            $spreadsheet->getActiveSheet()->mergeCells("G{$h6}:H{$h6}");
            $spreadsheet->getActiveSheet()->mergeCells("I{$h6}:J{$h6}");
            $spreadsheet->getActiveSheet()->mergeCells("K{$h6}:L{$h6}");

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('M' . $h6, 'Jual') // Jual keluar
                ->setCellValue('O' . $h6, 'Retur') // Retur keluar
                ->setCellValue('Q' . $h6, 'Retur Cabang') // Retur cabang keluar
                ->setCellValue('S' . $h6, 'BBKH'); // BBKH keluar
            $spreadsheet->getActiveSheet()->mergeCells("M{$h6}:N{$h6}");
            $spreadsheet->getActiveSheet()->mergeCells("O{$h6}:P{$h6}");
            $spreadsheet->getActiveSheet()->mergeCells("Q{$h6}:R{$h6}");
            $spreadsheet->getActiveSheet()->mergeCells("S{$h6}:T{$h6}");

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('U' . $h6, 'Qty') // QTY Saldo akhir
                ->setCellValue('V' . $h6, 'RP'); // RP saldo akhir
            $spreadsheet->getActiveSheet()->mergeCells("U{$h6}:U{$h7}");
            $spreadsheet->getActiveSheet()->mergeCells("V{$h6}:V{$h7}");

            $text_periode = getBulan()[date('m', strtotime(@$periode . '-01'))] . ' ' . date('Y', strtotime(@$periode, '-01'));

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', "Mutasi Nilai Stock (HPP) " . @trim($e_area_name))
                ->setCellValue('A2', "Periode : $text_periode")
                ->setCellValue('G' . $h7, 'Qty') // QTY beli masuK
                ->setCellValue('H' . $h7, 'RP') // RP beli masuk
                ->setCellValue('I' . $h7, 'Qty') // QTY retur masuk
                ->setCellValue('J' . $h7, 'RP') // RP retur masuk
                ->setCellValue('K' . $h7, 'QTY') // QTY retur cabang masuk
                ->setCellValue('L' . $h7, 'RP') // RP retur cabang masuk
                ->setCellValue('M' . $h7, 'Qty') // QTY jual keluar
                ->setCellValue('N' . $h7, 'RP') // RP jual keluar
                ->setCellValue('O' . $h7, 'Qty') // QTY retur keluar
                ->setCellValue('P' . $h7, 'RP') // RP retur keluar
                ->setCellValue('Q' . $h7, 'Qty') // QTY retur cabang keluar
                ->setCellValue('R' . $h7, 'RP') // RP retur cabang keluar
                ->setCellValue('S' . $h7, 'QTY') // QTY BBKH keluar
                ->setCellValue('T' . $h7, 'RP'); // RP BBKH keluar

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:V4');
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h5 . ':V' . $h7);
            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', null, null, null, null, null, $laporan, null, null, false, null, $periode, null);

            if ($query->num_rows() > 0) {
                $i = 8;
                $x = 8;
                $nomor = 1;
                foreach ($query->result() as $row) {

                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, $nomor)
                        ->setCellValue('B' . $i, $row->i_product_base)
                        ->setCellValue('C' . $i, $row->e_product_basename)
                        ->setCellValue('D' . $i, $row->v_price_manual)
                        ->setCellValue('E' . $i, $row->n_saldoawal)
                        ->setCellValue('F' . $i, $row->v_saldoawal)
                        ->setCellValue('G' . $i, $row->n_qty_beli_masuk)
                        ->setCellValue('H' . $i, $row->v_beli_masuk)
                        ->setCellValue('I' . $i, $row->n_qty_retur_masuk)
                        ->setCellValue('J' . $i, $row->v_retur_masuk)
                        ->setCellValue('K' . $i, $row->n_qty_retur_masuk_cab)
                        ->setCellValue('L' . $i, $row->v_retur_masuk_cab)
                        ->setCellValue('M' . $i, $row->n_qty_jual_keluar)
                        ->setCellValue('N' . $i, $row->v_jual_keluar)
                        ->setCellValue('O' . $i, $row->n_qty_retur_keluar)
                        ->setCellValue('P' . $i, $row->v_retur_keluar)
                        ->setCellValue('Q' . $i, $row->n_qty_retur_keluar_cab)
                        ->setCellValue('R' . $i, $row->v_retur_keluar_cab)
                        ->setCellValue('S' . $i, $row->n_qty_bbkh_keluar)
                        ->setCellValue('T' . $i, $row->v_bbkh_keluar)
                        ->setCellValue('U' . $i, $row->n_quantity_sisa)
                        ->setCellValue('V' . $i, $row->v_saldo_akhir);

                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':V' . $i);
                    $i++;
                    $nomor++;
                }

                $lastRow = $i;

                $spreadsheet->getActiveSheet()->mergeCells("A$lastRow:C$lastRow");

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $lastRow, 'TOTAL')
                    ->setCellValue('E' . $lastRow, '=SUM(E' . $x . ':E' . ($i - 1) . ')')
                    ->setCellValue('F' . $lastRow, '=SUM(F' . $x . ':F' . ($i - 1) . ')')
                    ->setCellValue('G' . $lastRow, '=SUM(G' . $x . ':G' . ($i - 1) . ')')
                    ->setCellValue('H' . $lastRow, '=SUM(H' . $x . ':H' . ($i - 1) . ')')
                    ->setCellValue('I' . $lastRow, '=SUM(I' . $x . ':I' . ($i - 1) . ')')
                    ->setCellValue('J' . $lastRow, '=SUM(J' . $x . ':J' . ($i - 1) . ')')
                    ->setCellValue('K' . $lastRow, '=SUM(K' . $x . ':K' . ($i - 1) . ')')
                    ->setCellValue('L' . $lastRow, '=SUM(L' . $x . ':L' . ($i - 1) . ')')
                    ->setCellValue('M' . $lastRow, '=SUM(M' . $x . ':M' . ($i - 1) . ')')
                    ->setCellValue('N' . $lastRow, '=SUM(N' . $x . ':N' . ($i - 1) . ')')
                    ->setCellValue('O' . $lastRow, '=SUM(O' . $x . ':O' . ($i - 1) . ')')
                    ->setCellValue('P' . $lastRow, '=SUM(P' . $x . ':P' . ($i - 1) . ')')
                    ->setCellValue('Q' . $lastRow, '=SUM(Q' . $x . ':Q' . ($i - 1) . ')')
                    ->setCellValue('R' . $lastRow, '=SUM(R' . $x . ':R' . ($i - 1) . ')')
                    ->setCellValue('S' . $lastRow, '=SUM(S' . $x . ':S' . ($i - 1) . ')')
                    ->setCellValue('T' . $lastRow, '=SUM(T' . $x . ':T' . ($i - 1) . ')')
                    ->setCellValue('U' . $lastRow, '=SUM(U' . $x . ':U' . ($i - 1) . ')')
                    ->setCellValue('V' . $lastRow, '=SUM(V' . $x . ':V' . ($i - 1) . ')');

                // Style total baris
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $lastRow . ':V' . $lastRow);
                $spreadsheet->getActiveSheet()->getStyle('A' . $lastRow . ':V' . $lastRow)->getFont()->setBold(true);

                // Format currency
                $currencyColumns = ['D', 'F', 'H', 'J', 'L', 'N', 'P', 'R', 'T', 'V'];
                foreach ($currencyColumns as $col) {
                    $spreadsheet->getActiveSheet()
                        ->getStyle($col . $x . ':' . $col . $lastRow)
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = @trim($e_area_name) . '_Mutasi_HPP_' . $text_periode . ".xls";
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
        /** Parameter  with default dfrom dto*/
        $date_from = formatYmd($this->input->get('date_from') ?? date('Y-m-01'));
        $date_to = formatYmd($this->input->get('date_to') ?? date('Y-m-d'));
        $date_to_nota = $this->input->get('date_to_nota');
        $date_to_nota = ($date_to_nota == '') ? formatYmd($date_from) : formatYmd($date_to_nota);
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
        $date_to_nota = ($date_to_nota == '') ? $date_from : $date_to_nota;
        // var_dump($date_to_nota);die;
        $i_coa = $this->input->get('i_coa');
        $i_area = $this->input->get('i_area');
        $check = decrypt_url($this->input->get('check'));
        $check_nota = $this->input->get('check_nota');
        $laporan = $this->input->get('laporan');
        $type = $this->input->get('type');
        $periode = $this->input->get('periode');
        $i_brand = $this->input->get('i_brand');
        $i_brand = encrypt_url(array_to_string($i_brand));

        /* var_dump($periode);
        die; */
        $i_supplier_group = $this->input->get('i_supplier_group');
        /** End Parameter */

        $data   = [];
        $rows   = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode, $i_supplier_group)->num_rows();
        $query  = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, true, $check_nota, $periode, $i_supplier_group);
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
                        'e_remark_head' => $key->e_remark_head,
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
                        'tanggal_bukti' => $key->tanggal_bukti,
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
            } else if ($laporan == 'exp_opname_nota_hutang') {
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
                    $pecah1 = explode("-", $key->d_to);
                    $date1  = $pecah1[2];
                    $month1 = $pecah1[1];
                    $year1  = $pecah1[0];
                    $jd1    = GregorianToJD($month1, $date1, $year1);

                    $pecah2 = explode('-', $key->d_jatuh_tempo);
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
                        'id'               => $no,
                        'e_supplier_name'  => $key->e_supplier_name,
                        'i_supplier'       => $key->i_supplier,
                        'pkp'              => $key->pkp,
                        'n_top'            => $key->n_top,
                        'i_op'             => $key->i_op,
                        'd_op'             => $key->d_op,
                        'i_btb'            => $key->i_btb,
                        'd_btb'            => $key->d_btb,
                        'i_nota'           => $key->i_nota,
                        'd_nota'           => $key->d_nota,
                        'd_jatuh_tempo'    => $key->d_jatuh_tempo,
                        'v_total'          => 'Rp ' . number_format((float) $key->v_total),
                        'v_sisa'           => 'Rp ' . number_format((float) $key->v_sisa),
                        'status'           => $key->status,
                        'v_lama'           => $data,
                    );
                    $totalsaldonya += $key->v_sisa;

                    if ($lama > 90) {
                        $saldonya90 += $key->v_sisa;
                    } elseif ($lama >= 61 && $lama <= 90) {
                        $saldonya60 += $key->v_sisa;
                    } elseif ($lama >= 31 && $lama <= 60) {
                        $saldonya30 += $key->v_sisa;
                    } elseif ($lama >= 0 && $lama <= 30) {
                        $saldonya0 += $key->v_sisa;
                    } elseif ($lama < 0) {
                        $saldojalan += $key->v_sisa;
                    }

                    $saldonyajtp  = ($totalsaldonya - $saldojalan);
                    $p90          = ($saldonya90 / $totalsaldonya) * 100;
                    $p60          = ($saldonya60 / $totalsaldonya) * 100;
                    $p30          = ($saldonya30 / $totalsaldonya) * 100;
                    $p0           = ($saldonya0 / $totalsaldonya) * 100;
                    $pjtp         = ($saldonyajtp / $totalsaldonya);
                    $pj           = ($saldojalan / $totalsaldonya) * 100;
                    $ptot         = ($totalsaldonya / $totalsaldonya) * 100;

                    $tot = $tot + $key->v_sisa;
                }

                $data = [
                    [
                        'id'                    => '#',
                        'e_supplier_name'       => '<strong>Kategori Keterlambatan</strong>',
                        'i_supplier'            => '',
                        'pkp'                   => '',
                        'n_top'                 => '',
                        'i_op'                  => '<strong>Nilai Hutang</strong>',
                        'd_op'                  => '<strong>Persentase</strong>',
                    ],
                    [
                        'id'                    => '',
                        'e_supplier_name'       => '> 90 Hari',
                        'i_supplier'            => '',
                        'pkp'                   => '',
                        'n_top'                 => ':',
                        'i_op'                  => number_format($saldonya90),
                        'd_op'                  => round($p90, 0) . '%',
                    ],
                    [
                        'id'                    => '',
                        'e_supplier_name'       => '61-90 Hari',
                        'i_supplier'            => '',
                        'pkp'                   => '',
                        'n_top'                 => ':',
                        'i_op'                  => number_format($saldonya60),
                        'd_op'                  => round($p60, 0) . '%',
                    ],
                    [
                        'id'                    => '',
                        'e_supplier_name'       => '31-60 Hari',
                        'i_supplier'            => '',
                        'pkp'                   => '',
                        'n_top'                 => ':',
                        'i_op'                  => number_format($saldonya30),
                        'd_op'                  => round($p30, 0) . '%',
                    ],
                    [
                        'id'                    => '',
                        'e_supplier_name'       => '0-30 Hari',
                        'i_supplier'            => '',
                        'pkp'                   => '',
                        'n_top'                 => ':',
                        'i_op'                  => number_format($saldonya0),
                        'd_op'                  => round($p0, 0) . '%',
                    ],
                    [
                        'id'                    => '',
                        'e_supplier_name'       => 'Total Hutang Jatuh Tempo',
                        'i_supplier'            => '',
                        'pkp'                   => '',
                        'n_top'                 => ':',
                        'i_op'                  => number_format($saldonyajtp),
                        'd_op'                  => round($pjtp, 0) . '%',
                    ],
                    [
                        'id'                    => '',
                        'e_supplier_name'       => 'Hutang Berjalan',
                        'i_supplier'            => '',
                        'pkp'                   => '',
                        'n_top'                 => ':',
                        'i_op'                  => number_format($saldojalan),
                        'd_op'                  => round($pj, 0) . '%',
                    ],
                    [
                        'id'                    => '',
                        'e_supplier_name'       => 'Total Hutang Keseluruhan',
                        'i_supplier'            => '',
                        'pkp'                   => '',
                        'n_top'                 => ':',
                        'i_op'                  => number_format($tot),
                        'd_op'                  => round($ptot, 0) . '%',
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
                        'nama_sales'                => $key->e_sales,
                        'n_top'                     => $key->n_customer_toplength,
                        'i_nota'                    => $key->i_document,
                        'd_nota'                    => $key->d_document,
                        'd_receive'                 => $key->d_receive,
                        'd_jatuh_tempo'             => $key->d_jatuh_tempo,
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
                $t_alokasi_pph = 0;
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
                        'v_alokasi_pph' => "<span class='text-right'>" . number_format($key->v_alokasi_pph) . "</span>",
                        'v_saldo_akhir' => "<span class='text-right'>" . number_format($key->v_saldo_akhir) . "</span>",
                    );

                    $t_saldo_awal += $key->v_saldo_awal;
                    $t_nota += $key->v_nota;
                    $t_alokasi_bm += $key->v_alokasi_bm;
                    $t_alokasi_kn_retur += $key->v_alokasi_kn_retur;
                    $t_alokasi_kn += $key->v_alokasi_kn;
                    $t_alokasi_hl += $key->v_alokasi_hl;
                    $t_alokasi_pph += $key->v_alokasi_pph;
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
                    'v_alokasi_pph' => "<span class='text-right'>" . number_format($t_alokasi_pph) . "</span>",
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
            } else if ($laporan == 'setor_tunai') {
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
                }


                $total = [
                    'id' => '#',
                    'e_area' => 'Total',
                    'v_setor' => "Rp. " . number_format($v_setor),
                    'v_tunai' => "Rp. " . number_format($v_tunai),
                    'v_alokasi' => "Rp. " . number_format($v_alokasi),
                    'v_netto' => "Rp. " . number_format($v_netto),
                ];

                array_unshift($detail, $total);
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
                }


                $total = [
                    'id' => '#',
                    'e_area' => 'Total',
                    'sisa_piutang' => "Rp. " . number_format($t_sisa_piutang),
                    'n_jt' => "Rp. " . number_format($t_jt),
                    'n_1_7' => "Rp. " . number_format($t_1_7),
                    'n_8_30' => "Rp. " . number_format($t_8_30),
                    'n_31_60' => "Rp. " . number_format($t_31_60),
                    'n_61_90' => "Rp. " . number_format($t_61_90),
                    'n_greater_90' => "Rp. " . number_format($t_greater_90),
                ];

                array_unshift($detail, $total);
            } else if ($laporan == 'giro_pelanggan') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'            => $no,
                        'i_giro_id'     => $key->i_giro_id,
                        'd_giro'        => $key->d_giro,
                        'e_area'        => $key->e_area,
                        'i_customer'    => $key->i_customer,
                        'e_customer_name' => $key->e_customer_name,
                        'd_giro_terima' => $key->d_giro_terima,
                        'd_giro_cair'   => $key->d_giro_cair,
                        'd_giro_tolak'  => $key->d_giro_tolak,
                        'd_giro_duedate' => $key->d_giro_duedate,
                        'e_giro_bank'   => $key->e_giro_bank,
                        'jml'           => $key->jml,
                        'e_giro_description' => $key->e_giro_description,
                    );
                }
            } else if ($laporan == 'stockhargabeli') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                => $no,
                        'i_product_base'    => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename,
                        'e_color_name'      => $key->e_color_name,
                        'n_saldo_akhir'     => $key->n_saldo_akhir,
                        'v_price'           => "Rp. " . number_format($key->v_price),
                        'e_bagian_name'     => $key->e_bagian_name
                    );
                }
            } else if ($laporan == 'itembarang_pertoko') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'        => $no,
                        'i_document' => $key->i_document,
                        'i_customer' => $key->i_customer,
                        'e_customer_name' => $key->e_customer_name,
                        'i_product_base' => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename,
                        'e_harga'   => $key->e_harga,
                        'v_price'   => "Rp. " . number_format($key->v_price),
                        'n_quantity' => $key->n_quantity,
                        'jumlah'    => "Rp. " . number_format($key->jumlah),
                        'diskon'    => "Rp. " . number_format($key->diskon),
                        'total'     => "Rp. " . number_format($key->total),
                    );
                }
            } else if ($laporan == 'info_kum') {
                // summary
                $v_jumlah = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'e_area' => $key->e_area,
                        'd_kum' => $key->d_kum,
                        'i_kum_id' => $key->i_kum_id,
                        'v_jumlah' => "Rp. " . number_format($key->v_jumlah),
                        'e_customer_name' => $key->e_customer_name,
                        'e_sales' => $key->e_sales,
                        'i_document' => $key->i_kum_id,
                    );

                    $v_jumlah += $key->v_jumlah;
                }


                $total = [
                    'id' => '#',
                    'e_area' => 'Total',
                    'v_jumlah' => "Rp. " . number_format($v_jumlah),
                ];

                array_unshift($detail, $total);
            } else if ($laporan == 'alokasi_hl') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                        => $no,
                        'area'                      => $key->e_area_name,
                        'kode'                      => $key->codee,
                        'nama'                      => $key->e_customer_name,
                        'i_nota'                    => $key->i_document,
                        'd_nota'                    => $key->d_document,
                        'i_rv_id'                   => $key->i_rv_id,
                        'd_rv'                      => $key->d_rv,
                        'i_alokasi_id'              => $key->i_alokasi_id,
                        'd_alokasi'                 => $key->d_alokasi,
                        'jumlahbm'                  => number_format($key->jumlahbm),
                        'jumlahalokasi'             => number_format($key->jumlahalokasi),
                        'v_lebih'                   => number_format($key->v_lebih),
                        'jumlah_nota'               => number_format($key->jumlah_nota),
                        'sisa_nota'                 => number_format($key->sisa_nota),
                        'e_remark'                  => $key->e_remark
                    );
                }
            } else if ($laporan == 'info_dt') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                  => $no,
                        'area'                => $key->e_area_name,
                        'i_dt_id'             => $key->i_dt_id,
                        'd_dt'                => $key->d_dt,
                        'jumlah'              => number_format($key->jumlah)
                    );
                }
            } else if ($laporan == 'info_dt_detail') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                        => $no,
                        'area'                      => $key->e_area_name,
                        'nama'                      => '(' . $key->codee . ') ' . $key->e_customer_name,
                        'i_nota'                    => $key->i_document,
                        'd_nota'                    => $key->d_document,
                        'i_dt_id'                   => $key->i_dt_id,
                        'd_dt'                      => $key->d_dt,
                        'jumlah_nota'               => number_format($key->jumlah_nota),
                        'sisa_nota'                 => number_format($key->sisa_nota),
                        'e_remark'                  => $key->e_remark
                    );
                }
            } else if ($laporan == 'penjualan_vs_collection') {
                // summary
                $t_target_jual = 0;
                $t_spb = 0;
                $t_retur = 0;
                $t_nota = 0;
                $t_target_coll = 0;
                $t_coll = 0;
                $t_nota90 = 0;

                foreach ($query->result() as $key) {
                    $no++;
                    $vtargetjual = $key->v_target_jual;
                    $vtargetcoll = $key->v_target_coll;
                    $npersen1 = $vtargetjual == 0 ? 0 : $key->v_nota / $key->v_target_jual * 100;
                    $npersen2 = 0;
                    $npersen3 = $vtargetcoll == 0 ? 0 : $key->v_coll / $key->v_target_coll * 100;
                    $vnota90 = $key->v_nota90;
                    $estatus = $vnota90 == 0 ? 'TIDAK' : 'YA';
                    $detail[] = array(
                        'id' => $no,
                        'e_area' => '[' . $key->i_area . '] ' . $key->e_area,
                        'e_sales' => $key->e_sales,
                        'e_status' => $estatus,
                        'v_target_jual' => "<span class='text-right'>" . number_format($vtargetjual) . "</span>",
                        'v_spb' => "<span class='text-right'>" . number_format($key->v_spb) . "</span>",
                        'v_retur' => "<span class='text-right'>" . number_format($key->v_retur) . "</span>",
                        'v_nota' => "<span class='text-right'>" . number_format($key->v_nota) . "</span>",
                        'n_persen1' => "<span class='text-right'>" . number_format($npersen1, 2) . "</span>",
                        'n_persen2' => "<span class='text-right'>" . number_format($npersen2, 2) . "</span>",
                        'n_persen3' => "<span class='text-right'>" . number_format($npersen3, 2) . "</span>",
                        'v_target_coll' => "<span class='text-right'>" . number_format($key->v_target_coll) . "</span>",
                        'v_coll' => "<span class='text-right'>" . number_format($key->v_coll) . "</span>",
                        'v_nota90' => "<span class='text-right'>" . number_format($key->v_nota90) . "</span>",
                    );

                    $t_target_jual += $key->v_target_jual;
                    $t_spb += $key->v_spb;
                    $t_retur += $key->v_retur;
                    $t_nota += $key->v_nota;
                    $t_target_coll += $key->v_target_coll;
                    $t_coll += $key->v_coll;
                    $t_nota90 += $key->v_nota90;
                }

                $npersen1_total = $t_target_jual == 0 ? 0 : $t_nota / $t_target_jual * 100;
                $npersen2_total = 0;
                $npersen3_total = $t_target_coll == 0 ? 0 : $t_coll / $t_target_coll * 100;
                $total = [
                    'id' => '#',
                    'e_area' => '',
                    'v_target_jual' => "<span class='text-right'>" . number_format($t_target_jual) . "</span>",
                    'v_spb' => "<span class='text-right'>" . number_format($t_spb) . "</span>",
                    'v_retur' => "<span class='text-right'>" . number_format($t_retur) . "</span>",
                    'v_nota' => "<span class='text-right'>" . number_format($t_nota) . "</span>",
                    'n_persen1' => "<span class='text-right'>" . number_format($npersen1_total, 2) . "</span>",
                    'n_persen2' => "<span class='text-right'>" . number_format($npersen2_total, 2) . "</span>",
                    'n_persen3' => "<span class='text-right'>" . number_format($npersen3_total, 2) . "</span>",
                    'v_target_coll' => "<span class='text-right'>" . number_format($t_target_coll) . "</span>",
                    'v_coll' => "<span class='text-right'>" . number_format($t_coll) . "</span>",
                    'v_nota90' => "<span class='text-right'>" . number_format($t_nota90) . "</span>",
                ];

                array_unshift($detail, $total);
            } else if ($laporan == 'alokasi_retur') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                        => $no,
                        'area'                      => $key->e_area_name,
                        'i_document'                => $key->i_document,
                        'd_document'                => $key->d_document,
                        'i_nota'                    => $key->i_nota,
                        'd_nota'                    => $key->d_nota,
                        'nama'                      => '(' . $key->codee . ') ' . $key->e_customer_name,
                        'salesman'                  => $key->e_salesman_name,
                        'i_kn'                      => $key->i_kn,
                        'jumlah_kn'                 => number_format($key->jumlah_kn),
                        'jumlah_nota'               => number_format($key->jumlah_nota),
                        'jumlah_bayar'              => number_format($key->jumlah_bayar),
                        'sisa_nota'                 => number_format($key->sisa_nota),
                        'e_remark'                  => $key->e_remark
                    );
                }
            } else if ($laporan == 'alokasi_bk') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                        => $no,
                        'nama'                      => $key->e_supplier_name,
                        'i_nota'                    => $key->i_nota,
                        'd_nota'                    => $key->d_nota,
                        'i_pv_id'                   => $key->i_pv_id,
                        'd_pv'                      => $key->d_pv,
                        'i_alokasi_id'              => $key->i_alokasi_id,
                        'd_alokasi'                 => $key->d_alokasi,
                        'jumlahbk'                  => number_format($key->jumlahbk),
                        'jumlahalokasi'             => number_format($key->jumlahalokasi),
                        'jumlah_nota'               => number_format($key->jumlah_nota),
                        'sisa_nota'                 => number_format($key->sisa_nota),
                        'i_faktur_supplier'         => $key->i_faktur_supplier,
                        'e_remark'                  => $key->e_remark,
                    );
                }
            } else if ($laporan == 'alokasimeterai') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'        => $no,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'd_jatuh_tempo' => $key->d_jatuh_tempo,
                        'e_area' => $key->e_area,
                        'e_city_name' => $key->e_city_name,
                        'e_customer_name'   => $key->e_customer_name,
                        'n_customer_toplength' => $key->n_customer_toplength,
                        'e_sales' => $key->e_sales,
                        'v_nota_netto'   => "Rp. " . number_format($key->v_nota_netto),
                        'v_sisa'    => "Rp. " . number_format($key->v_sisa),
                        'v_jumlah'    => "Rp. " . number_format($key->v_jumlah),
                        'v_meterai_sisa'     => "Rp. " . number_format($key->v_meterai_sisa),
                        'i_document_alokasi' => $key->i_document_alokasi,
                        'jenis_bayar' => $key->jenis_bayar,
                    );
                }
            } else if ($laporan == 'kreditnotaretur') {
                foreach ($query->result() as $key) {

                    $url = base_url('export_keuangan/cform/target_kreditnotaretur_detail');
                    $action = '';
                    $action .= "<a href=\"$url/$key->id_bbm\" target=\"_blank\" title='Detail Nota Retur'><i class='ti-eye text-success me-2 fa-lg'></i></a>";

                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_document_bbm' => $key->i_document_bbm,
                        'd_document_bbm' => $key->d_document_bbm,
                        'e_area' => $key->e_area,
                        'i_customer' => $key->i_customer,
                        'e_customer_name'   => $key->e_customer_name,
                        'e_sales' => $key->e_sales,
                        'v_bersih'   => "Rp. " . number_format($key->v_bersih),
                        'v_sisa'    => "Rp. " . number_format($key->v_sisa),
                        'action'    => $action
                    );
                }
            } else if ($laporan == 'kreditnotanonretur') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        // 'i_document_nota' => $key->i_document_nota,
                        // 'd_document_nota' => $key->d_document_nota,
                        'e_area' => $key->e_area,
                        'i_customer' => $key->i_customer,
                        'e_customer_name'   => $key->e_customer_name,
                        'e_sales' => $key->e_sales,
                        'v_bersih'   => "Rp. " . number_format($key->v_bersih),
                        // 'v_sisa'    => "Rp. " . number_format($key->v_sisa)
                    );
                }
            } else if ($laporan == 'ttdnota') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'e_area' => $key->e_area,
                        'i_customer' => $key->i_customer,
                        'e_customer_name'   => $key->e_customer_name,
                        'e_sales' => $key->e_sales,
                        'i_document_sj' => $key->i_document_sj,
                        'd_document_sj' => $key->d_document_sj,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'v_bersih'   => "Rp. " . number_format($key->v_bersih),
                        'v_sisa'    => "Rp. " . number_format($key->v_sisa),
                        'n_print' => "<span class='label label-" . ($key->n_print == 'Sudah' ? 'success' : 'danger') . " label-rouded text-white'>$key->n_print</span>",
                    );
                }
            } else if ($laporan == 'exp_alokasi_non_retur') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'        => $no,
                        'e_area_name' => $key->e_area_name,
                        'i_alokasi' => $key->i_alokasi,
                        'd_alokasi' => $key->d_alokasi,
                        'i_kn' => $key->i_kn,
                        'd_kn' => $key->d_kn,
                        'i_customer'   => $key->i_customer,
                        'e_customer_name' => $key->e_customer_name,
                        'e_remark' => $key->e_remark,
                        'v_jumlah' => "Rp. " . number_format($key->v_jumlah),
                        'v_lebih' => "Rp. " . number_format($key->v_lebih),
                        'i_nota_id' => $key->i_nota_id,
                        'd_nota' => $key->d_nota,
                        'v_sisa' => "Rp. " . number_format($key->v_sisa),
                    );
                }
            } else if ($laporan == 'revisibatalnota') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'        => $no,
                        'status_batal' => $key->status_batal,
                        'd_entry' => $key->d_entry,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_customer' => $key->i_customer,
                        'e_customer_name' => $key->e_customer_name,
                        'v_bersih_old' => "Rp. " . number_format($key->v_bersih_old),
                        'v_bersih' => "Rp. " . number_format($key->v_bersih),
                        'e_alasan_name' => $key->e_alasan_name,
                    );
                }
            } else if ($laporan == 'exp_stock_nas_harga_beli') {
                if (@$query->num_rows() > 0) {
                    $index = 0;
                    foreach ($query->result() as $row) {

                        /** action detail */
                        $url = base_url('export_keuangan/cform/exp_stock_nas_harga_beli_view/');
                        $params = [
                            'url' => $url,
                            'id' => $row->id
                        ];
                        $params = urlencode(json_encode($params));
                        $action = "<a href='javascript:void(0)' class='Load_$row->id' onclick='show_detail_stock_nas_harga_beli(\"$params\"); return false;' title='Detail'><i class='ti-eye text-success me-2 fa-lg'></i></a>";

                        $_detail = [
                            'id' => $index + 1,
                            'i_product_base' => $row->i_product_base,
                            'e_product_basename' => $row->e_product_basename,
                            'e_color_name' => $row->e_color_name,
                            'n_saldo_akhir' => $row->n_saldo_akhir,
                            'v_price' => "Rp. " . number_format($row->v_price),
                            'e_bagian_name' => $row->e_bagian_name,
                            'action' => $action,
                        ];

                        $detail[] = $_detail;
                        $index++;
                    }
                }
            } else if ($laporan == 'exp_cash_opname') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                        => $no,
                        'i_document'            => $key->i_document,
                        'd_document' => $key->d_document,
                        'e_area_name'          => $key->e_area_name,
                        'e_coa_name'       => $key->e_coa_name,
                        'v_saldo'         => number_format($key->v_saldo),
                        'v_total'        => number_format($key->v_total),
                        'v_selisih'       => number_format($key->v_selisih),
                        'e_remark'       => $key->e_remark,
                    );
                }
            } else if ($laporan == 'biaya_vs_omset') {

                $v_kas_kecil = 0;
                $v_kas_besar = 0;
                $v_kas_bank = 0;
                $v_total_biaya = 0;
                $v_omset = 0;

                $url = base_url('export_keuangan/cform/target_biaya_vs_omset_detail');

                foreach ($query->result() as $key) {
                    $action = '';
                    $action .= "<a href=\"$url/$key->id_area/$date_from/$date_to\" target=\"_blank\" title='Detail'><i class='ti-eye text-success me-2 fa-lg'></i></a>";

                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'i_area' => $key->i_area,
                        'e_area' => $key->e_area,
                        'v_kas_kecil' => "Rp. " . number_format($key->v_kas_kecil),
                        'v_kas_besar' => "Rp. " . number_format($key->v_kas_besar),
                        'v_kas_bank' => "Rp. " . number_format($key->v_kas_bank),
                        'v_total_biaya' => "Rp. " . number_format($key->v_total_biaya),
                        'v_omset' => "Rp. " . number_format($key->v_omset),
                        'n_percent' => $key->n_percent,
                        'action' => $action
                    );

                    $v_kas_kecil += $key->v_kas_kecil;
                    $v_kas_besar += $key->v_kas_besar;
                    $v_kas_bank += $key->v_kas_bank;
                    $v_total_biaya += $key->v_total_biaya;
                    $v_omset += $key->v_omset;
                }

                /** TOTAL PER PAGE */
                $v_pembagi = $v_kas_kecil + $v_kas_besar + $v_kas_bank;
                if ($v_pembagi > 0) {
                    $n_percent = ($v_omset / $v_pembagi) * 100;
                } else {
                    $n_percent = 0;
                }

                $total = [
                    'id' => '#',
                    'e_area' => '<b>Total Per Halaman</b>',
                    'v_kas_kecil' => "<b>Rp. " . number_format($v_kas_kecil) . "</b>",
                    'v_kas_besar' => "<b>Rp. " . number_format($v_kas_besar) . "</b>",
                    'v_kas_bank' => "<b>Rp. " . number_format($v_kas_bank) . "</b>",
                    'v_total_biaya' => "<b>Rp. " . number_format($v_total_biaya) . "</b>",
                    'v_omset' => "<b>Rp. " . number_format($v_omset) . "</b>",
                    'n_percent' => "<b>" . round($n_percent, 2) . "</b>"
                ];
                /** TOTAL PER PAGE */

                /** TOTAL KESELURUHAN */
                $sql  = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check, false, $check_nota, $periode, $i_supplier_group);
                $t_kas_kecil = 0;
                $t_kas_besar = 0;
                $t_kas_bank = 0;
                $t_total_biaya = 0;
                $t_omset = 0;
                foreach ($sql->result() as $tot) {
                    $t_kas_kecil += $tot->v_kas_kecil;
                    $t_kas_besar += $tot->v_kas_besar;
                    $t_kas_bank += $tot->v_kas_bank;
                    $t_total_biaya += $tot->v_total_biaya;
                    $t_omset += $tot->v_omset;
                }

                $t_pembagi = $t_kas_kecil + $t_kas_besar + $t_kas_bank;
                if ($t_pembagi > 0) {
                    $t_n_percent = ($t_omset / $t_pembagi) * 100;
                } else {
                    $t_n_percent = 0;
                }

                $total_keseluruhan = [
                    'id' => '<b>#</b>',
                    'e_area' => '<b>Total Keseluruhan</b>',
                    'v_kas_kecil' => "<b>Rp. " . number_format($t_kas_kecil) . "</b>",
                    'v_kas_besar' => "<b>Rp. " . number_format($t_kas_besar) . "</b>",
                    'v_kas_bank' => "<b>Rp. " . number_format($t_kas_bank) . "</b>",
                    'v_total_biaya' => "<b>Rp. " . number_format($t_total_biaya) . "</b>",
                    'v_omset' => "<b>Rp. " . number_format($t_omset) . "</b>",
                    'n_percent' => "<b>" . round($t_n_percent, 2) . "</b>",
                    'action' => "<a href=\"$url/null/$date_from/$date_to\" target=\"_blank\" title='Detail'><i class='ti-eye text-success me-2 fa-lg'></i></a>"
                ];

                array_unshift($detail, $total_keseluruhan, $total);
            } else if ($laporan == 'pemakaian_meterai') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'        => $no,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'd_jatuh_tempo' => $key->d_jatuh_tempo,
                        'e_area' => $key->e_area,
                        'i_customer' => $key->i_customer,
                        'e_customer_name'   => $key->e_customer_name,
                        'n_customer_toplength' => $key->n_customer_toplength,
                        'e_sales' => $key->e_sales,
                        'v_bersih' => "Rp. " . number_format($key->v_bersih),
                        'v_sisa' => "Rp. " . number_format($key->v_sisa),
                        'v_meterai' => "Rp. " . number_format($key->v_meterai),
                        'v_alokasi' => "Rp. " . number_format($key->v_alokasi),
                        'i_alokasi' => $key->i_alokasi,
                        'd_alokasi' => $key->d_alokasi,
                    );
                }
            } else if ($laporan == 'exp_hitung_nilai_stock_hpp') {
                $index = 0;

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
                    $v_total = ($row->v_price_manual * $row->n_quantity_sisa) - $row->v_total_diskon;
                    $t_v_total += (float) $v_total;

                    $v_total = formatRoundOrInt($v_total, 2);
                    if ($row->v_total_diskon > 0) {
                        $total_diskon = formatRoundOrInt($row->v_total_diskon, 2);
                        $v_total = <<<HTML
                            <i class="fa fa-exclamation-circle text-secondary" tabindex="0"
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
                        'n_saldo_akhir' => $row->n_quantity_sisa,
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

                foreach ($extra_row as $row) {
                    array_unshift($detail, $row);
                }
            } else if ($laporan == 'saldo_hllpd') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                => $no,
                        'area'              => $key->area,
                        'bank'              => $key->e_coa_name_header,
                        'i_document'        => $key->i_document,
                        'd_document'        => $key->d_document,
                        'no_voucher'        => $key->no_voucher,
                        'tanggal_voucher'   => $key->tanggal_voucher,
                        'debet'             => number_format($key->debet, 2),
                        'credit'            => number_format($key->credit, 2),
                        'balance'           => number_format($key->balance, 2),
                    );
                }
            } else if ($laporan == 'umur_piutang') {
                $ntotal   = 0;
                $ntotkat1 = 0;
                $ntotkat2 = 0;
                $ntotkat3 = 0;
                $ntotkat4 = 0;
                $ntotkat5 = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'              => $no,
                        'e_area_name'     => $key->e_area_name,
                        'codee'           => $key->i_customer,
                        'e_customer_name' => $key->e_customer_name,
                        'total'           => number_format($key->total),
                        'kat1'           => number_format($key->kategori1),
                        'kat2'           => number_format($key->kategori2),
                        'kat3'           => number_format($key->kategori3),
                        'kat4'           => number_format($key->kategori4),
                        'kat5'           => number_format($key->kategori5),
                        'bln0'            => number_format($key->bln0),
                        'bln1'            => number_format($key->bln1),
                        'bln2'            => number_format($key->bln2),
                        'bln3'            => number_format($key->bln3),
                        'bln4'            => number_format($key->bln4),
                        'bln5'            => number_format($key->bln5),
                        'bln6'            => number_format($key->bln6),
                        'bln7'            => number_format($key->bln7),
                        'bln8'            => number_format($key->bln8),
                        'bln9'            => number_format($key->bln9),
                        'bln10'           => number_format($key->bln10),
                        'bln11'           => number_format($key->bln11),
                        'bln12'           => number_format($key->bln12),
                    );
                    $ntotal   += $key->total;
                    $ntotkat1 += $key->kategori1;
                    $ntotkat2 += $key->kategori2;
                    $ntotkat3 += $key->kategori3;
                    $ntotkat4 += $key->kategori4;
                    $ntotkat5 += $key->kategori5;
                }

                $ntotpersen = $ntotal == 0 ? 0 : ($ntotal / $ntotal) * 100;
                $nkat1persen = $ntotal == 0 ? 0 : ($ntotkat1 / $ntotal) * 100;
                $nkat2persen = $ntotal == 0 ? 0 : ($ntotkat2 / $ntotal) * 100;
                $nkat3persen = $ntotal == 0 ? 0 : ($ntotkat3 / $ntotal) * 100;
                $nkat4persen = $ntotal == 0 ? 0 : ($ntotkat4 / $ntotal) * 100;
                $nkat5persen = $ntotal == 0 ? 0 : ($ntotkat5 / $ntotal) * 100;

                $data = [
                    [
                        'id'                    => '',
                        'e_area_name'           => '<strong>Kategori Keterlambatan</strong>',
                        'codee'                 => '<strong>Nilai Piutang</strong>',
                        'e_customer_name'       => '<strong>Persentase</strong>',
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '> 90 Hari',
                        'codee'                 => number_format($ntotkat4),
                        'e_customer_name'       => number_format($nkat4persen, 2),
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '61-90 Hari',
                        'codee'                 => number_format($ntotkat3),
                        'e_customer_name'       => number_format($nkat3persen, 2),
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '31-60 Hari',
                        'codee'                 => number_format($ntotkat2),
                        'e_customer_name'       => number_format($nkat2persen, 2),
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => '0-30 Hari',
                        'codee'                 => number_format($ntotkat1),
                        'e_customer_name'       => number_format($nkat1persen, 2),
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => 'Piutang Berjalan',
                        'codee'                 => number_format($ntotkat5),
                        'e_customer_name'       => number_format($nkat5persen, 2),
                    ],
                    [
                        'id'                    => '',
                        'e_area_name'           => 'Total Piutang Keseluruhan',
                        'codee'                 => number_format($ntotal),
                        'e_customer_name'       => number_format($ntotpersen, 2),
                    ],
                ];

                $detail = array_merge($detail, $data);
            } else if ($laporan == 'dnap_retur') {
                $total_gross = 0;
                $total_discount = 0;
                $total_netto = 0;
                $total_sisa = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $total_gross += $key->v_gross;
                    $total_discount += $key->v_discount;
                    $total_netto += $key->v_netto;
                    $total_sisa += $key->v_sisa;
                    $detail[] = array(
                        'id' => $no,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_document_bbm' => $key->i_document_bbm,
                        'd_document_bbm' => $key->d_document_bbm,
                        'v_gross' => "Rp. " . formatRoundOrInt($key->v_gross),
                        'v_discount' => "Rp. " . formatRoundOrInt($key->v_discount),
                        'v_netto' => "Rp. " . formatRoundOrInt($key->v_netto),
                        'v_sisa' => "Rp. " . formatRoundOrInt($key->v_sisa),
                        'e_remark' => $key->e_remark,
                    );
                }

                $total = [
                    'id' => '#',
                    'd_document_bbm' => 'Total',
                    'v_gross' => "Rp. " . formatRoundOrInt($total_gross),
                    'v_discount' => "Rp. " . formatRoundOrInt($total_discount),
                    'v_netto' => "Rp. " . formatRoundOrInt($total_netto),
                    'v_sisa' => "Rp. " . formatRoundOrInt($total_sisa),
                ];

                array_unshift($detail, $total);
            } else if ($laporan == 'alokasidnap_retur') {
                $total_dn = 0;
                $total_alokasi = 0;
                $total_jumlah_nota = 0;
                $total_sisa_nota = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $total_dn += $key->v_dn;
                    $total_alokasi += $key->v_alokasi;
                    $total_jumlah_nota += $key->v_jumlah_nota;
                    $total_sisa_nota += $key->v_sisa_nota;
                    $detail[] = array(
                        'id' => $no,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'i_alokasi_id' => $key->i_document,
                        'd_alokasi' => $key->d_document,
                        'i_dn' => $key->i_dn,
                        'd_dn' => $key->d_dn,
                        'v_dn' => "Rp. " . formatRoundOrInt($key->v_dn),
                        'i_nota' => $key->i_nota,
                        'd_nota' => $key->d_nota,
                        'd_jatuh_tempo' => $key->d_jatuh_tempo,
                        'i_faktur_supplier' => $key->i_faktur_supplier,
                        'v_alokasi' => "Rp. " . formatRoundOrInt($key->v_alokasi),
                        'v_jumlah_nota' => "Rp. " . formatRoundOrInt($key->v_jumlah_nota),
                        'v_sisa_nota' => "Rp. " . formatRoundOrInt($key->v_sisa_nota),
                        'e_remark' => $key->e_remark,
                    );
                }

                $total = [
                    'id' => '#',
                    'd_dn' => 'Total',
                    'v_dn' => "Rp. " . formatRoundOrInt($total_dn),
                    'v_alokasi' => "Rp. " . formatRoundOrInt($total_alokasi),
                    'v_jumlah_nota' => "Rp. " . formatRoundOrInt($total_jumlah_nota),
                    'v_sisa_nota' => "Rp. " . formatRoundOrInt($total_sisa_nota),
                ];

                array_unshift($detail, $total);
            } else if ($laporan == 'dnap_nonretur') {
                $total_gross = 0;
                $total_discount = 0;
                $total_netto = 0;
                $total_sisa = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $total_gross += $key->v_gross;
                    $total_discount += $key->v_disc;
                    $total_netto += $key->v_total;
                    $total_sisa += $key->v_sisa;
                    $detail[] = array(
                        'id' => $no,
                        'i_document'        => $key->i_document,
                        'd_document'        => $key->d_document,
                        'i_supplier'        => $key->i_supplier,
                        'e_supplier_name'   => $key->e_supplier_name,
                        'i_coa'             => $key->i_coa,
                        'e_coa_name'        => $key->e_coa_name,
                        'i_referensi'       => $key->i_referensi,
                        'd_referensi'       => $key->d_referensi,
                        'v_gross'           => "Rp. " . formatRoundOrInt($key->v_gross),
                        'v_disc'            => "Rp. " . formatRoundOrInt($key->v_disc),
                        'v_total'           => "Rp. " . formatRoundOrInt($key->v_total),
                        'v_sisa'            => "Rp. " . formatRoundOrInt($key->v_sisa),
                        'e_remark'          => $key->e_remark,
                    );
                }
                $total = [
                    'id' => '#',
                    'd_referensi' => 'Total',
                    'v_gross' => "Rp. " . formatRoundOrInt($total_gross),
                    'v_disc' => "Rp. " . formatRoundOrInt($total_discount),
                    'v_total' => "Rp. " . formatRoundOrInt($total_netto),
                    'v_sisa' => "Rp. " . formatRoundOrInt($total_sisa),
                ];
                array_unshift($detail, $total);
            } else if ($laporan == 'alokasidnap_nonretur') {
                $total_nota_alokasi = 0;
                $total_jumlah = 0;
                $total_sisa = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $total_nota_alokasi += $key->v_nota_alokasi;
                    $total_jumlah += $key->v_jumlah;
                    $total_sisa += $key->v_sisa_nota;
                    $detail[] = array(
                        'id' => $no,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_document_ref' => $key->i_document_ref,
                        'd_document_ref' => $key->d_document_ref,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'e_coa_name' => $key->e_coa_name,
                        'v_alokasi_total' => "Rp. " . formatRoundOrInt($key->v_alokasi_total),
                        'v_alokasi_total_lebih' => "Rp. " . formatRoundOrInt($key->v_alokasi_total_lebih),
                        'i_nota' => $key->i_nota,
                        'd_nota' => $key->d_nota,
                        'v_nota_alokasi' => "Rp. " . formatRoundOrInt($key->v_nota_alokasi),
                        'v_jumlah' => "Rp. " . formatRoundOrInt($key->v_jumlah),
                        'v_sisa_nota' => "Rp. " . formatRoundOrInt($key->v_sisa_nota),
                        'd_jatuh_tempo' => $key->d_jatuh_tempo,
                        'i_faktur_supplier' => $key->i_faktur_supplier,
                    );
                }
                $total = [
                    'id' => '#',
                    'd_nota' => 'Total',
                    'v_nota_alokasi' => "Rp. " . formatRoundOrInt($total_nota_alokasi),
                    'v_jumlah' => "Rp. " . formatRoundOrInt($total_jumlah),
                    'v_sisa_nota' => "Rp. " . formatRoundOrInt($total_sisa),
                ];
                array_unshift($detail, $total);
            } else if ($laporan == 'cnap') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'e_supplier_name'   => $key->e_supplier_name,
                        'v_bersih'   => "Rp. " . number_format($key->v_bersih),
                        'v_sisa'    => "Rp. " . number_format($key->v_sisa),
                    );
                }
            } else if ($laporan == 'cash_flow') {
                $tahun  = substr($periode, 0, 4);
                $nbln   = (int) substr($periode, 5, 2);
                $tahunx = (int)$tahun - 1;
                $ntot   = $nbln;
                $sbln   = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
                $detail = [];

                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'icoa' => $key->i_coa,
                        'ecoaname' => $key->e_coa_name,
                        'bln00' => number_format($key->bln00)
                    );
                    for ($i = 1; $i <= $ntot; $i++) {
                        $data = [
                            ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($key->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                        ];
                        $detail[$no - 1] = array_merge($detail[$no - 1], $data);
                    }
                }

                $judul1 = [
                    'icoa' => "<span style='color:black' class='text-left'>" . '<strong>' . 'PENERIMAAN' . '</strong>' . "</span>",
                    'ecoaname' => '',
                    'bln00' => ""
                ];
                $no = 0;
                for ($i = 1; $i <= $ntot; $i++) {
                    $no++;
                    $data = [
                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                    ];
                    $judul1[$no - 1] = array_merge($detail[$no - 1], $data);
                }
                array_unshift($detail, $judul1);

                $sql  = $this->mmaster->cf_kasmasuk_total($periode);
                $total = [];
                foreach ($sql->result() as $tot) {
                    $total = [
                        'icoa' => "<span style='color:black' class='text-left'>" . '<strong>' . 'TOTAL PENERIMAAN' . '</strong>' . "</span>",
                        'ecoaname' => '',
                        'bln00' => number_format($tot->bln00)
                    ];
                    for ($i = 1; $i <= $ntot; $i++) {
                        $data = [
                            ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                        ];
                        $total = array_merge($total, $data);
                    }
                }
                $detail[] = $total;

                // PENGELUARAN
                $isikk    = $this->mmaster->cf_kaskeluar($periode);
                $isikktot = $this->mmaster->cf_kaskeluar_total($periode);
                $isikmkk  = $this->mmaster->cf_kasmasukkeluar_total($periode);
                $isitot1  = $this->mmaster->cf_kaskeluartotal1($periode);
                $isitot2  = $this->mmaster->cf_kaskeluartotal2($periode);
                $isitot3  = $this->mmaster->cf_kaskeluartotal3($periode);
                $isitot4  = $this->mmaster->cf_kaskeluartotal4($periode);
                $isisaldokb = $this->mmaster->cf_saldokasbank($periode);
                $isisaldokb_sel = $this->mmaster->cf_saldokasbank_sel($periode);
                $isisaldokb_tot = $this->mmaster->cf_saldokasbank_total($periode);
                $isisaldokb_tot_sel = $this->mmaster->cf_saldokasbank_total_selisih($periode);

                // Judul Pengeluaran
                $judul2 = [
                    'icoa' => "<span style='color:black' class='text-left'>" . '<strong>' . 'PENGELUARAN' . '</strong>' . "</span>",
                    'ecoaname' => '',
                    'bln00' => ""
                ];
                for ($i = 1; $i <= $ntot; $i++) {
                    $data = [
                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                    ];
                    $judul2 = array_merge($judul2, $data);
                }
                $detail[] = $judul2;

                // Detail Pengeluaran
                $ikat1 = '';
                $ikat2 = '';
                $ikat3 = '';
                $ikat4 = '';
                $ikat21 = '';
                $ikat31 = '';
                $ikat41 = '';
                $ekategori1 = '';
                $ekategori2 = '';
                $ekategori3 = '';
                $ekategori4 = '';
                $ekategori11 = '';
                $ekategori21 = '';
                $ekategori31 = '';
                $ekategori41 = '';
                $no = 0;
                $data = [];
                foreach ($isitot1->result() as $row1) {
                    $no++;
                    $ikat1 = $row1->i_kategori1;
                    $ekategori1 = $row1->e_kategori1_name;
                    foreach ($isitot2->result() as $row2) {
                        $ikat2 = $row2->i_kategori1 . $row2->i_kategori2;
                        $ekategori2 = $row2->e_kategori2_name;
                        if ($ikat1 == $row2->i_kategori1) {
                            $ikat21 = $row2->i_kategori1 . $row2->i_kategori2;
                            $ekategori11 = $row2->e_kategori1_name;
                            $ekategori21 = $row2->e_kategori2_name;
                            $detail[] = array(
                                'icoa' => $ekategori2,
                                'ecoaname' => '',
                                'bln00' => ''
                            );
                            for ($i = 1; $i <= $ntot; $i++) {
                                $data = [
                                    ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                                ];
                                $last = count($detail) - 1;
                                $detail[$last] = array_merge($detail[$last], $data);
                            }
                            foreach ($isitot3->result() as $row3) {
                                $ikat3 = $row3->i_kategori1 . $row3->i_kategori2 . $row3->i_kategori3;
                                $ekategori3 = $row3->e_kategori3_name;
                                if ($ikat2 == $row3->i_kategori1 . $row3->i_kategori2) {
                                    $ikat31 = $row3->i_kategori1 . $row3->i_kategori2 . $row3->i_kategori3;
                                    $ekategori31 = $row3->e_kategori3_name;
                                    if ($ekategori2 <> $ekategori3) {
                                        $detail[] = array(
                                            'icoa' => $ekategori3,
                                            'ecoaname' => '',
                                            'bln00' => ''
                                        );
                                        for ($i = 1; $i <= $ntot; $i++) {
                                            $data = [
                                                ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                                            ];
                                            $last = count($detail) - 1;
                                            $detail[$last] = array_merge($detail[$last], $data);
                                        }
                                    }
                                    foreach ($isitot4->result() as $row4) {
                                        $ikat4 = $row4->i_kategori1 . $row4->i_kategori2 . $row4->i_kategori3 . $row4->i_kategori4;
                                        $ekategori4 = $row4->e_kategori4_name;
                                        if ($ikat3 == $row4->i_kategori1 . $row4->i_kategori2 . $row4->i_kategori3) {
                                            $ikat41 = $row4->i_kategori1 . $row4->i_kategori2 . $row4->i_kategori3 . $row4->i_kategori4;
                                            $ekategori41 = $row4->e_kategori4_name;
                                            if ($ekategori3 <> $ekategori4) {
                                                $detail[] = array(
                                                    'icoa' => $ekategori4,
                                                    'ecoaname' => '',
                                                    'bln00' => ''
                                                );
                                                for ($i = 1; $i <= $ntot; $i++) {
                                                    $data = [
                                                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                                                    ];
                                                    $last = count($detail) - 1;
                                                    $detail[$last] = array_merge($detail[$last], $data);
                                                }
                                            }

                                            foreach ($isikk->result() as $row) {
                                                if ($ikat4 == $row->i_kategori1 . $row->i_kategori2 . $row->i_kategori3 . $row->i_kategori4) {
                                                    if ($ikat4 == $row->i_kategori1 . $row->i_kategori2 . $row->i_kategori3 . $row->i_kategori4) {
                                                        $detail[] = array(
                                                            'icoa' => $row->i_coa,
                                                            'ecoaname' => $row->e_coa_name,
                                                            'bln00' => number_format($row->bln00)
                                                        );
                                                        for ($i = 1; $i <= $ntot; $i++) {
                                                            $data = [
                                                                ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($row->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                                                            ];
                                                            $last = count($detail) - 1;
                                                            $detail[$last] = array_merge($detail[$last], $data);
                                                        }
                                                    }
                                                }
                                            }

                                            foreach ($isitot4->result() as $row41) {
                                                if ($ikat41 == $row41->i_kategori1 . $row41->i_kategori2 . $row41->i_kategori3 . $row41->i_kategori4) {
                                                    $detail[] = array(
                                                        'icoa' => 'TOTAL ' . $ekategori41,
                                                        'ecoaname' => '',
                                                        'bln00' => number_format($row41->bln00)
                                                    );
                                                    for ($i = 1; $i <= $ntot; $i++) {
                                                        $data = [
                                                            ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($row41->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                                                        ];
                                                        $last = count($detail) - 1;
                                                        $detail[$last] = array_merge($detail[$last], $data);
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    if ($ekategori3 <> $ekategori41) {
                                        foreach ($isitot3->result() as $row31) {
                                            if ($ikat31 == $row31->i_kategori1 . $row31->i_kategori2 . $row31->i_kategori3) {
                                                $detail[] = array(
                                                    'icoa' => 'TOTAL ' . $ekategori31,
                                                    'ecoaname' => '',
                                                    'bln00' => number_format($row31->bln00)
                                                );
                                                for ($i = 1; $i <= $ntot; $i++) {
                                                    $data = [
                                                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($row31->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                                                    ];
                                                    $last = count($detail) - 1;
                                                    $detail[$last] = array_merge($detail[$last], $data);
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            if ($ekategori2 <> $ekategori31) {
                                foreach ($isitot2->result() as $row21) {
                                    if ($ikat21 == $row21->i_kategori1 . $row21->i_kategori2) {
                                        $detail[] = array(
                                            'icoa' => 'TOTAL ' . $ekategori21,
                                            'ecoaname' => '',
                                            'bln00' => number_format($row21->bln00)
                                        );
                                        for ($i = 1; $i <= $ntot; $i++) {
                                            $data = [
                                                ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($row21->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                                            ];
                                            $last = count($detail) - 1;
                                            $detail[$last] = array_merge($detail[$last], $data);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                if ($ekategori1 <> $ekategori21) {
                    foreach ($isitot1->result() as $row11) {
                        if ($ikat1 == $row11->i_kategori1) {
                            $detail[] = array(
                                'icoa' => 'TOTAL ' . $ekategori11,
                                'ecoaname' => '',
                                'bln00' => number_format($row11->bln00)
                            );
                            for ($i = 1; $i <= $ntot; $i++) {
                                $data = [
                                    ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($row11->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                                ];
                                $last = count($detail) - 1;
                                $detail[$last] = array_merge($detail[$last], $data);
                            }
                        }
                    }
                }

                // Total Pengeluaran
                $total = [];
                foreach ($isikktot->result() as $tot) {
                    $total = [
                        'icoa' => "<span style='color:black' class='text-left'>" . '<strong>' . 'TOTAL PENGELUARAN' . '</strong>' . "</span>",
                        'ecoaname' => '',
                        'bln00' => number_format($tot->bln00)
                    ];
                    for ($i = 1; $i <= $ntot; $i++) {
                        $data = [
                            ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                        ];
                        $total = array_merge($total, $data);
                    }
                }
                $detail[] = $total;

                // Baris kosong
                $judul2 = [
                    'icoa' => '',
                    'ecoaname' => '',
                    'bln00' => ""
                ];
                for ($i = 1; $i <= $ntot; $i++) {
                    $data = [
                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                    ];
                    $judul2 = array_merge($judul2, $data);
                }
                $detail[] = $judul2;

                // Total Kas Bersih
                $total = [];
                foreach ($isikmkk->result() as $tot) {
                    $total = [
                        'icoa' => '',
                        'ecoaname' => "<span style='color:black' class='text-left'>" . '<strong>' . '(+)/(-) KAS BERSIH' . '</strong>' . "</span>",
                        'bln00' => number_format($tot->bln00)
                    ];
                    for ($i = 1; $i <= $ntot; $i++) {
                        $data = [
                            ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                        ];
                        $total = array_merge($total, $data);
                    }
                }
                $detail[] = $total;

                // Baris kosong
                $judul2 = [
                    'icoa' => '',
                    'ecoaname' => '',
                    'bln00' => ""
                ];
                for ($i = 1; $i <= $ntot; $i++) {
                    $data = [
                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                    ];
                    $judul2 = array_merge($judul2, $data);
                }
                $detail[] = $judul2;

                // Saldo Kas Bank
                foreach ($isisaldokb->result() as $tot) {
                    $detail[] = array(
                        'icoa' => '',
                        'ecoaname' => "<span style='color:black' class='text-left'>" . '<strong>' . $tot->e_coa_name  . '</strong>' . "</span>",
                        'bln00' => number_format($tot->bln00)
                    );
                    for ($i = 1; $i <= $ntot; $i++) {
                        $data = [
                            ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                        ];
                        $last = count($detail) - 1;
                        $detail[$last] = array_merge($detail[$last], $data);
                    }
                }

                // Baris kosong
                $judul2 = [
                    'icoa' => '',
                    'ecoaname' => '',
                    'bln00' => ""
                ];
                for ($i = 1; $i <= $ntot; $i++) {
                    $data = [
                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                    ];
                    $judul2 = array_merge($judul2, $data);
                }
                $detail[] = $judul2;

                // Judul Cross check Cash Flow
                $judul2 = [
                    'icoa' => '',
                    'ecoaname' => "<span style='color:black' class='text-left'>" . '<strong>' . 'Cross check Cash Flow' . '</strong>' . "</span>",
                    'bln00' => ""
                ];
                for ($i = 1; $i <= $ntot; $i++) {
                    $data = [
                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                    ];
                    $judul2 = array_merge($judul2, $data);
                }
                $detail[] = $judul2;

                // +/- Saldo Kas Bank
                foreach ($isisaldokb_sel->result() as $tot) {
                    $detail[] = array(
                        'icoa' => '',
                        'ecoaname' => "<span style='color:black' class='text-left'>" . '<strong>' . $tot->e_coa_name  . '</strong>' . "</span>",
                        'bln00' => number_format($tot->bln00)
                    );
                    for ($i = 1; $i <= $ntot; $i++) {
                        $data = [
                            ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                        ];
                        $last = count($detail) - 1;
                        $detail[$last] = array_merge($detail[$last], $data);
                    }
                }

                // Baris kosong
                $judul2 = [
                    'icoa' => '',
                    'ecoaname' => '',
                    'bln00' => ""
                ];
                for ($i = 1; $i <= $ntot; $i++) {
                    $data = [
                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                    ];
                    $judul2 = array_merge($judul2, $data);
                }
                $detail[] = $judul2;

                // Total +/- Kas Bank
                foreach ($isisaldokb_tot->result() as $tot) {
                    $detail[] = array(
                        'icoa' => '',
                        'ecoaname' => "<span style='color:black' class='text-left'>" . '<strong>Total +/- Kas Bank</strong>' . "</span>",
                        'bln00' => number_format($tot->bln00)
                    );
                    for ($i = 1; $i <= $ntot; $i++) {
                        $data = [
                            ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                        ];
                        $last = count($detail) - 1;
                        $detail[$last] = array_merge($detail[$last], $data);
                    }
                }

                // Baris kosong
                $judul2 = [
                    'icoa' => '',
                    'ecoaname' => '',
                    'bln00' => ""
                ];
                for ($i = 1; $i <= $ntot; $i++) {
                    $data = [
                        ($i < 10 ? 'bln0' . $i : 'bln' . $i) => ""
                    ];
                    $judul2 = array_merge($judul2, $data);
                }
                $detail[] = $judul2;

                // Selisih
                foreach ($isisaldokb_tot_sel->result() as $tot) {
                    $detail[] = array(
                        'icoa' => '',
                        'ecoaname' => "<span style='color:black' class='text-left'>" . '<strong>Selisih</strong>' . "</span>",
                        'bln00' => number_format($tot->bln00)
                    );
                    for ($i = 1; $i <= $ntot; $i++) {
                        $data = [
                            ($i < 10 ? 'bln0' . $i : 'bln' . $i) => number_format($tot->{($i < 10 ? 'bln0' . $i : 'bln' . $i)})
                        ];
                        $last = count($detail) - 1;
                        $detail[$last] = array_merge($detail[$last], $data);
                    }
                }
            } else if ($laporan == 'opname_giro') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'            => $no,
                        'i_giro_id'     => $key->i_giro_id,
                        'd_giro'        => $key->d_giro,
                        'e_area'        => $key->e_area,
                        'i_customer'    => $key->i_customer,
                        'e_customer_name' => $key->e_customer_name,
                        'd_giro_terima' => $key->d_giro_terima,
                        'd_giro_cair'   => $key->d_giro_cair,
                        'd_giro_tolak'  => $key->d_giro_tolak,
                        'd_giro_duedate' => $key->d_giro_duedate,
                        'e_giro_bank'   => $key->e_giro_bank,
                        'jml'           => number_format($key->jml),
                        'e_giro_description' => $key->e_giro_description,
                    );
                }
            } else if ($laporan == 'mutasi_nilai_stock_hpp') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        // 'i_periode' => $key->i_periode,
                        'i_product_base' => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename,
                        'v_price' => $key->v_price_manual,
                        // SALDO AWAL
                        'n_qty_saldo_awal' => $key->n_saldoawal,
                        'v_saldo_awal' => "Rp. " . number_format($key->v_saldoawal),
                        // MASUK
                        'n_qty_beli_masuk'   => $key->n_qty_beli_masuk,
                        'v_beli_masuk' => "Rp. " . number_format($key->v_beli_masuk),
                        'n_qty_retur_masuk'   => $key->n_qty_retur_masuk,
                        'v_retur_masuk' => "Rp. " . number_format($key->v_retur_masuk),
                        'n_qty_retur_masuk_cab'   => $key->n_qty_retur_masuk_cab,
                        'v_retur_masuk_cab' => "Rp. " . number_format($key->v_retur_masuk_cab),
                        // KELUAR
                        'n_qty_jual_keluar'   => $key->n_qty_jual_keluar,
                        'v_jual_keluar' => "Rp. " . number_format($key->v_jual_keluar),
                        'n_qty_retur_keluar'   => $key->n_qty_retur_keluar,
                        'v_retur_keluar' => "Rp. " . number_format($key->v_retur_keluar),
                        'n_qty_retur_keluar_cab'   => $key->n_qty_retur_keluar_cab,
                        'v_retur_keluar_cab' => "Rp. " . number_format($key->v_retur_keluar_cab),
                        'n_qty_bbkh_keluar'   => $key->n_qty_bbkh_keluar,
                        'v_bbkh_keluar' => "Rp. " . number_format($key->v_bbkh_keluar),
                        // SALDO AKHIR
                        'n_qty_saldo_akhir' => $key->n_quantity_sisa,
                        'v_saldo_akhir' => "Rp. " . number_format($key->v_saldo_akhir),
                    );
                }
            }
        }  // end if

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
        $i_periode = $this->uri->segment(9);
        $i_brand = $this->uri->segment(10);
        $i_brand = decrypt_url($i_brand);

        if ($laporan == 'exp_ikhp') {
            $company = $this->mmaster->get_company($this->id_company);
            // $area = $this->mmaster->get_area_by_id($i_area);
            $area = $this->mmaster->get_area_by_i_area($i_area);

            $query = $this->mmaster->data('', null, null, $d_from, $d_to, null, null, $i_area, $i_brand, $laporan, null, '6', false);
            $no = 0;
            $detail = [];
            foreach ($query->result() as $key) {
                // var_dump($key->e_remark);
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
        } else if ($laporan == 'exp_kas_bank') {
            $company = $this->mmaster->get_company($this->id_company);
            $area = $this->mmaster->get_area_by_coa($i_coa);
            $query = $this->mmaster->data('', null, null, $d_from, $d_to, null, $i_coa, $i_area, $i_brand, $laporan, null, '6', false);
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
        } else if ($laporan == 'exp_stock_nas_harga_beli') {
            $company = $this->mmaster->get_company($this->id_company);
            $query = $this->mmaster->data('', null, null, $d_from, $d_to, null, $i_coa, $i_area, $i_brand, $laporan, null, '6', false);
            $no = 0;
            $detail = [];
            foreach ($query->result() as $row) {
                $no++;
                $detail[] = array(
                    'no' => $no,
                    'i_product_base' => $row->i_product_base,
                    'e_product_basename' => $row->e_product_basename,
                    'e_size_name' => $row->e_size_name,
                    'e_color_name' => $row->e_color_name,
                    'e_bagian_name' => $row->e_bagian_name,
                    'n_saldo_akhir' => $row->n_saldo_akhir,
                    'v_price' => $row->v_price,
                    'v_total' => ($row->n_saldo_akhir * $row->v_price),
                );
            }

            $data = [
                'company' => $company->row(),
                'detail' => $detail
            ];
            return $this->load->view($this->global['folder'] . '/vform_print_exp_stock_nas_harga_beli', $data);
        } else if ($laporan == 'exp_hitung_nilai_stock_hpp') {
            $company = $this->mmaster->get_company($this->id_company);
            $query  = $this->mmaster->data('', null, null, null, null, null, null, null, $laporan, null, null, true, null, $i_periode, null);
            $index = 0;
            $detail = [];
            foreach (@$query->result() as $row) {
                $v_total = (float) ($row->v_price_manual * $row->n_quantity_sisa) - $row->v_total_diskon;
                $_detail = [
                    'id' => $index + 1,
                    'i_product_base' => $row->i_product_base,
                    'e_product_basename' => $row->e_product_basename,
                    'e_size_name' => $row->e_size_name,
                    'e_color_name' => $row->e_color_name,
                    'n_quantity_beli' => $row->n_quantity_beli,
                    'n_saldo_akhir' => $row->n_quantity_sisa,
                    'v_price_manual' => $row->v_price_manual,
                    'v_total_diskon' => $row->v_total_diskon,
                    'v_total' => $v_total
                ];

                $detail[] = $_detail;
                $index++;
            }

            $data = [
                'company' => $company->row(),
                'detail' => $detail,
                'i_periode' => $i_periode
            ];
            return $this->load->view($this->global['folder'] . '/vform_print_exp_hitung_nilai_stock_hpp', $data);
        }


        $this->load->view($this->global['folder'] . '/vform_error');
    }

    public function target_kreditnotaretur_detail()
    {
        $id_bbm = $this->uri->segment(4);

        $detail = $this->db->query("SELECT i_document, e_customer_name FROM tm_bbm_retur WHERE id = ?", [$id_bbm])->row();

        $title = 'Detail Kredit Nota Retur';

        $data = [
            'id_bbm' => $id_bbm,
            'title' => $title,
            'i_document' => $detail->i_document,
            'e_customer_name' => $detail->e_customer_name
        ];

        $this->load->view($this->global['folder'] . '/_target_kreditnotaretur_detail', $data);
    }

    public function kreditnotaretur_detail_ajax()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $id_bbm = $this->input->get('id_bbm');
        /** End Parameter */

        $data   = [];
        $rows   = $this->mmaster->kreditnotaretur_detail($search, $offset, $limit, $id_bbm, false)->num_rows();
        $query  = $this->mmaster->kreditnotaretur_detail($search, $offset, $limit, $id_bbm, true);

        // summary
        $no = 0;

        foreach ($query->result() as $key) {
            $no++;

            $detail[] = array(
                'id'                => $no,
                'i_product_base'    => $key->i_product_base,
                'e_product_basename' => $key->e_product_basename,
                'n_diskon1'         => $key->n_diskon1,
                'n_diskon2'         => $key->n_diskon2,
                'n_diskon3'         => $key->n_diskon3,
                'n_quantity'        => $key->n_quantity,
                'v_price'           => "Rp. " . number_format($key->v_price),
                'i_pajak'           => $key->i_pajak,
                'd_pajak'           => $key->d_pajak,
                'e_remark'          => $key->e_remark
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

    public function target_biaya_vs_omset_detail()
    {
        $id_area = $this->uri->segment(4);
        $d_from = $this->uri->segment(5);
        $d_to = $this->uri->segment(6);

        if ($id_area != 'null') {
            $e_area = $this->db->query("SELECT UPPER(e_area) as e_area FROM tr_area WHERE id = ?", [$id_area])->row()->e_area;
        } else {
            $e_area = "NASIONAL";
        }

        $title = 'BIAYA VS OMSET';

        $data = [
            'id_area' => $id_area,
            'title' => $title,
            'e_area' => $e_area,
            'd_from' => $d_from,
            'd_to' => $d_to
        ];

        $this->load->view($this->global['folder'] . '/_target_biayavsomset_detail', $data);
    }

    public function target_biaya_vs_omset_detail_ajax()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $id_area = $this->input->get('id_area');
        $d_from = $this->input->get('d_from');
        $d_to = $this->input->get('d_to');
        /** End Parameter */

        $data   = [];
        $rows   = $this->mmaster->biaya_vs_omset_detail($search, $offset, $limit, $id_area, $d_from, $d_to, false)->num_rows();
        $query  = $this->mmaster->biaya_vs_omset_detail($search, $offset, $limit, $id_area, $d_from, $d_to, true);

        // summary
        $no = 0;

        foreach ($query->result() as $key) {
            $no++;

            $detail[] = array(
                'id'         => $no,
                'i_coa'      => $key->i_coa,
                'e_coa_name' => $key->e_coa_name,
                'v_pv'       => "Rp. " . number_format($key->v_pv),
            );
        }

        /** TOTAL KESELURUHAN */
        $sql  = $this->mmaster->biaya_vs_omset_detail($search, $offset, $limit, $id_area, $d_from, $d_to, false);
        $v_pv = 0;
        foreach ($sql->result() as $tot) {
            $v_pv += $tot->v_pv;
        }

        $total_keseluruhan = [
            'id' => '<b>#</b>',
            'e_coa_name' => '<b>Total</b>',
            'v_pv' => "<b>Rp. " . number_format($v_pv) . "</b>",
        ];

        array_unshift($detail, $total_keseluruhan);

        $data = array(
            'total' => $rows,
            'totalNotFiltered' => $rows,
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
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

    public function exp_stock_nas_harga_beli_view()
    {
        $id = $this->input->post('id');

        $response = [
            'data' => [],
            'status' => false,
            'message' => 'Unknown Error'
        ];

        if ((int) $id > 0) {
            $query = $this->mmaster->exp_stock_nas_harga_beli_view($id);
            $response['data'] = $query->result();
            $response['status'] = true;
            $response['message'] = 'Success';
        }

        // mode download
        if ($this->input->get('id') != null && (int) @$this->input->get('export') == 1) {
            $get_id = $this->input->get('id');
            return $this->exp_stock_nas_harga_beli_download($get_id);
        }

        echo json_encode($response);
    }

    private function exp_stock_nas_harga_beli_download($id)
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
        foreach (range('A', 'H') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'NO')
            ->setCellValue('B1', 'KODE BARANG')
            ->setCellValue('C1', 'NAMA BARANG')
            ->setCellValue('D1', 'MOTIF/WARNA')
            ->setCellValue('E1', 'GUDANG')
            ->setCellValue('F1', 'STOCK')
            ->setCellValue('G1', 'HARGA BELI')
            ->setCellValue('H1', 'JUMLAH');
        $spreadsheet->getActiveSheet()
            ->duplicateStyle($sharedStyleHeader, "A1:H1");

        $index = 0;
        $row = 2;

        $periode = date('d-m-Y');

        $query = $this->mmaster->exp_stock_nas_harga_beli_view($id);
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index + 1)
                ->setCellValue("B$row", $_row->i_product_base)
                ->setCellValue("C$row", $_row->e_product_basename . ' - ' . $_row->e_size_name)
                ->setCellValue("D$row", $_row->e_color_name)
                ->setCellValue("E$row", $_row->e_bagian_name)
                ->setCellValue("F$row", $_row->n_saldo_akhir)
                ->setCellValue("G$row", $_row->v_price)
                ->setCellValue("H$row", $_row->v_total);

            $spreadsheet->getActiveSheet()
                ->duplicateStyle($sharedStyle, "A$row:H$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->mergeCells("A$row:E$row");
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$row", "TOTAL");
        $rown = (int) $row - 1;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("F$row", "=sum(F2:F$rown)");
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("G$row", "=sum(G2:G$rown)");
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("H$row", "=sum(H2:H$rown)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyleHeader, "A$row:H$row");

        $writer = new Xls($spreadsheet);
        $nama_file = "Stock_nas_harga_beli_$periode.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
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

    public function get_list_coa()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all bagian */
        $result = [];
        $query = $this->mmaster->get_CoA($q);
        foreach ($query->result() as $row) {
            $result[] = [
                'id' => $row->i_coa,
                'text' => "$row->i_coa_id - $row->e_coa_name",
            ];
        }

        if (count($result) > 0) {
            $response['message'] = 'success';
            $response['data'] = $result;
        }

        echo json_encode($response);
    }

    public function get_list_supplier_group()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all bagian */
        $all_group[] = [
            'id' => '0',
            'text' => 'ALL - SEMUA GROUP',
        ];
        $query = $this->mmaster->get_list_supplier_group($this->id_company);
        foreach ($query->result() as $row) {
            $all_group[] = [
                'id' => $row->i_supplier_group,
                'text' => $row->i_supplier_group . ' - ' . $row->e_supplier_group_name,
            ];
        }


        if (count($all_group) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_group;
        }

        echo json_encode($response);
    }

    public function get_list_area()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all bagian */
        $all_area[] = [
            'id' => '0',
            'text' => 'ALL - SEMUA AREA',
        ];
        $query = $this->mmaster->get_area_cover($this->id_company, null, $q, $this->username);
        foreach ($query->result() as $row) {
            $all_area[] = [
                'id' => $row->i_area,
                'text' => $row->i_area . ' - ' . $row->e_area,
            ];
        }


        if (count($all_area) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_area;
        }

        echo json_encode($response);
    }
}
/* End of file Cform.php */