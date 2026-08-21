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

    public $global = [];
    public $i_menu = '20306';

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

        $data = [
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'dto'    => $dto,
            'prev'   => $prev,
            'next'   => $next,
            'data' => $this->mmaster->get_data($dto),
        ];

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
    {
        $dfrom = _uri(4);
        $dto = _uri(5);
        // var_dump($dfrom, $dto);
        echo $this->mmaster->data($dfrom, $dto);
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

        $ada_data = false;

        /** Query Get Data */
        $query = $this->mmaster->get_data($dto);
        $dto = formatYm("01-" . $dto);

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

        $spreadsheet->getActiveSheet()->mergeCells("A1:C1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:C2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:C3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:C4");
        $h = 6;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "")
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', $this->global['title'])
            ->setCellValue('A4', "Periode : " . $dto)
            ->setCellValue('A' . $h, 'NO. PERK')
            ->setCellValue('B' . $h, 'NAMA PERK')
            ->setCellValue('C' . $h, 'JUMLAH');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A1:C5');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A' . $h . ':C' . $h);

        $i = 7;
        $x = 7;
        $current_group = '';
        $group_total = 0;
        $grand_total = 0;

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $grand_total += $row->v_jumlah;

                // === NEW GROUP ===
                if ($current_group != $row->e_group_name) {

                    // print subtotal before changing group
                    if ($current_group != '') {
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue('A' . $i, '')
                            ->setCellValue('B' . $i, 'TOTAL ' . strtoupper($current_group))
                            ->setCellValue('C' . $i, $group_total);

                        // style subtotal
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A' . $i . ':C' . $i);

                        $i++;
                        $group_total = 0;
                    }

                    // === GROUP HEADER ROW ===
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $i, '')
                        ->setCellValue('B' . $i, strtoupper($row->e_group_name))
                        ->setCellValue('C' . $i, '');

                    // style group header
                    // $spreadsheet->getActiveSheet()->mergeCells('A' . $i . ':B' . $i);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A' . $i . ':C' . $i);

                    $current_group = $row->e_group_name;
                    $i++;
                }

                // === DETAIL ROW ===
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $i, trim($row->i_coa))
                    ->setCellValue('B' . $i, trim($row->e_coa_name))
                    ->setCellValue('C' . $i, $row->v_jumlah);

                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':C' . $i);

                $group_total += $row->v_jumlah;
                $i++;
            }

            // === LAST GROUP TOTAL ===
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, '')
                ->setCellValue('B' . $i, 'TOTAL ' . strtoupper($current_group))
                ->setCellValue('C' . $i, $group_total);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A' . $i . ':C' . $i);
            $i = $i + 1;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, '')
                ->setCellValue('B' . $i, 'TOTAL BIAYA-BIAYA')
                ->setCellValue('C' . $i, $grand_total);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A' . $i . ':C' . $i);

            // currency format
            $spreadsheet->getActiveSheet()
                ->getStyle('C7:C' . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

            $ada_data = true;
        }


        $writer = new Xlsx($spreadsheet);
        $nama_file = $this->short . "_" . str_replace(" ", "_", $this->global['title']) . "_" . str_replace(" ", "_", $dto) . ".xlsx";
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