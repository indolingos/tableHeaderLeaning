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


class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '20307';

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
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');
    }


    public function index()
    {
        $dto = _post('dto');
        if ($dto == '') {
            $dto = _uri(4);
            if ($dto == '') {
                $dto = date('m-Y');
            }
        }

        $prev = date('m-Y', strtotime("01-" . $dto . '-1 month'));
        $next = date('m-Y', strtotime("01-" . $dto . '+1 month'));

        $i_coa = _post('i_coa');
        if ($i_coa == '') {
            $i_coa = _uri(5);
            if ($i_coa == '') {
                $i_coa = '0';
            }
        }

        if ($i_coa != '0') {
            $e_coa = $this->db->query("SELECT i_coa||' ~ '||e_coa_name AS e_coa FROM tr_coa WHERE id = '$i_coa'")->row()->e_coa;
        } else {
            $e_coa = '';
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title'  => $this->global['title'],
            'dto'    => $dto,
            'prev'   => $prev,
            'next'   => $next,
            'i_coa'  => $i_coa,
            'coa'    => $this->mmaster->get_CoA()->result(),
            'e_coa'  => $e_coa
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
    {
        $dto = _uri(4);
        $i_coa = _post('i_coa');
        if ($i_coa == '') {
            $i_coa = _uri(5);
            if ($i_coa == '') {
                $i_coa = '0';
            }
        }
        echo $this->mmaster->data($dto, $i_coa);
    }


    /** Export Data */
    public function export()
    {
        $data = check_role($this->i_menu, 6);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** Parameter From Ajax Post */
        $dto        = _post('dto', TRUE);
        $i_coa      = _post('i_coa', TRUE);
        if ($i_coa != 0) {
            $e_coa = $this->db->query("SELECT trim(i_coa||' ~ '||e_coa_name) AS e_coa FROM tr_coa WHERE id = '$i_coa'")->row()->e_coa;
        } else {
            $e_coa = '';
        }

        $ada_data = false;

        /** Query Get Data */
        $query      = $this->mmaster->get_data($dto, $i_coa);
        $dto = formatYm("01-".$dto);

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();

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
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'color' => ['rgb' => warna_rgb()],
                ],
                'font' => [
                    'name'  => 'Arial',
                    'bold'  => true,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'  => 'Arial',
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
                    'name'  => 'Times New Roman',
                    'bold'  => true,
                    'italic' => false,
                    'size'  => 12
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

        $spreadsheet->getActiveSheet()->mergeCells("A1:I1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:I2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:I3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:I4");
        $h = 6;
        $hh = $h + 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "LAPORAN TRIAL BALANCE")
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', $this->global['title'])
            ->setCellValue('A4', "Periode : " . $dto)
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'NO')->setCellValue('B' . $hh, 'PERK')
            ->setCellValue('C' . $h, 'NAMA PERKIRAAN')
            ->setCellValue('D' . $h, 'NERACA SALDO AWAL')->setCellValue('D' . $hh, 'DEBET')
            ->setCellValue('E' . $hh, 'KREDIT')
            ->setCellValue('F' . $h, 'M U T A S I')->setCellValue('F' . $hh, 'DEBET')
            ->setCellValue('G' . $hh, 'KREDIT')
            ->setCellValue('H' . $h, 'NERACA SALDO AKHIR')->setCellValue('H' . $hh, 'DEBET')
            ->setCellValue('I' . $hh, 'KREDIT');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$hh");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$hh");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:E$h");
        $spreadsheet->getActiveSheet()->mergeCells("F$h:G$h");
        $spreadsheet->getActiveSheet()->mergeCells("H$h:I$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A1:I5');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A' . $h . ':I' . $hh);

        $i = 8;
        $x = 8;
        if ($query->num_rows() > 0) {
            $nomor = 1;
            foreach ($query->result() as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $i, $nomor)
                    ->setCellValue('B' . $i, trim($row->i_coa))
                    ->setCellValue('C' . $i, trim($row->e_coa_name))
                    ->setCellValue('D' . $i, $row->v_saldo_awal_debet)
                    ->setCellValue('E' . $i, $row->v_saldo_awal_credit)
                    ->setCellValue('F' . $i, $row->v_debet)
                    ->setCellValue('G' . $i, $row->v_credit)
                    ->setCellValue('H' . $i, $row->v_saldo_akhir_debet)
                    ->setCellValue('I' . $i, $row->v_saldo_akhir_credit);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':I' . $i);
                $i++;
                $nomor++;
            }
            $j = $i - 1;
            $spreadsheet->getActiveSheet()->mergeCells('A' . $i . ':C' . $i);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A' . $i . ':I' . $i);
            $spreadsheet->getActiveSheet()->setCellValue('A' . $i, 'TOTAL');
            $spreadsheet->getActiveSheet()->setCellValue('D' . $i, "=SUM(D$x:D$j)");
            $spreadsheet->getActiveSheet()->setCellValue('E' . $i, "=SUM(E$x:E$j)");
            $spreadsheet->getActiveSheet()->setCellValue('F' . $i, "=SUM(F$x:F$j)");
            $spreadsheet->getActiveSheet()->setCellValue('G' . $i, "=SUM(G$x:G$j)");
            $spreadsheet->getActiveSheet()->setCellValue('H' . $i, "=SUM(H$x:H$j)");
            $spreadsheet->getActiveSheet()->setCellValue('I' . $i, "=SUM(I$x:I$j)");
            $ada_data = true;
        }
        $spreadsheet->getActiveSheet()
            ->getStyle('D' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $writer = new Xlsx($spreadsheet);
        $nama_file = str_replace(" ", "_", $this->global['title']) . "_" . str_replace(" ", "_", $dto) . ".xlsx";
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
}
/* End of file Cform.php */