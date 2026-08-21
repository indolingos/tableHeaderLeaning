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
    public $i_menu = '20304';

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
        $dfrom = set_filter_date_from(_post('dfrom'));
        $dto = set_filter_date_to(_post('dto'));
        $i_coa = _post('i_coa');
        if ($i_coa == '') {
            $i_coa = _uri(6);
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
            'title' => $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'i_coa' => $i_coa,
            'coa' => $this->mmaster->get_CoA()->result(),
            'e_coa' => $e_coa
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
    {
        $dfrom = _uri(4);
        $dto = _uri(5);
        $i_coa = _post('i_coa');
        if ($i_coa == '') {
            $i_coa = _uri(6);
            if ($i_coa == '') {
                $i_coa = '0';
            }
        }
        // var_dump($dfrom, $dto);
        echo $this->mmaster->data($dfrom, $dto, $i_coa);
    }


    /** Export Data */
    public function export()
    {
        $data = check_role($this->i_menu, 6);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** Parameter From Ajax Post */
        $dfrom      = _post('dfrom', TRUE);
        $dto        = _post('dto', TRUE);
        $i_coa      = _post('i_coa', TRUE);
        if ($i_coa != 0) {
            $e_coa = $this->db->query("SELECT trim(i_coa||' ~ '||e_coa_name) AS e_coa FROM tr_coa WHERE id = '$i_coa'")->row()->e_coa;
        } else {
            $e_coa = '';
        }

        $ada_data = false;

        /** Query Get Data */
        $query      = $this->mmaster->get_data($dfrom, $dto, $i_coa);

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

        $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:K2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:K3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:K4");
        $h = 6;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', $this->global['title'])
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', $e_coa)
            ->setCellValue('A4', "Periode : " . format_indo($dfrom) . " s/d " . format_indo($dto))
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Jenis Dokumen')
            ->setCellValue('C' . $h, 'No Dokumen')
            ->setCellValue('D' . $h, 'Tgl Dokumen')
            ->setCellValue('E' . $h, 'Ket Dokumen')
            ->setCellValue('F' . $h, 'CoA Lawan')
            ->setCellValue('G' . $h, 'Keterangan CoA Lawan')
            ->setCellValue('H' . $h, 'Nilai Transaksi')
            ->setCellValue('I' . $h, 'Debet')
            ->setCellValue('J' . $h, 'Kredit')
            ->setCellValue('K' . $h, 'Saldo');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A1:K5');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A' . $h . ':K' . $h);

        if ($query->num_rows() > 0) {
            $i = 7;
            $x = 7;
            $nomor = 1;
            foreach ($query->result() as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $i, $nomor)
                    ->setCellValue('B' . $i, $row->e_transaction_type)
                    ->setCellValue('C' . $i, trim($row->i_transaction_id))
                    ->setCellValue('D' . $i, Date::PHPToExcel($row->d_transaction))
                    ->setCellValue('E' . $i, $row->e_transaction_note)
                    ->setCellValue('F' . $i, $row->i_coa_id)
                    ->setCellValue('G' . $i, trim($row->e_coa_name))
                    ->setCellValue('H' . $i, $row->v_total)
                    ->setCellValue('I' . $i, $row->v_debet)
                    ->setCellValue('J' . $i, $row->v_credit)
                    ->setCellValue('K' . $i, $row->v_saldo_akhir);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':K' . $i);
                $i++;
                $nomor++;
            }
            $j = $i - 1;
            $spreadsheet->getActiveSheet()->mergeCells('A' . $i . ':G' . $i);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A' . $i . ':K' . $i);
            $spreadsheet->getActiveSheet()->setCellValue('A' . $i, 'TOTAL');
            $spreadsheet->getActiveSheet()->setCellValue('H' . $i, "=SUM(H$x:H$j)");
            $spreadsheet->getActiveSheet()->setCellValue('I' . $i, "=SUM(I$x:I$j)");
            $spreadsheet->getActiveSheet()->setCellValue('J' . $i, "=SUM(J$x:J$j)");
            $spreadsheet->getActiveSheet()->setCellValue('K' . $i, "=K$j");
            $ada_data = true;
        }
        $spreadsheet->getActiveSheet()
            ->getStyle('H' . $x . ':K' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle('D' . $x . ':D' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);

        $writer = new Xlsx($spreadsheet);
        $nama_file = str_replace(" ", "_", $this->global['title']) . "_" . str_replace(" ", "_", $e_coa) . ".xlsx";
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