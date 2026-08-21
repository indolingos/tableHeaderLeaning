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
    public $i_menu = '20410';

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
        $periode = $this->input->post('periode', TRUE);
        if ($periode == '') {
            $periode = $this->uri->segment(4);
        }

        if ($periode == null || $periode == '') {
            $periode = date('Ym');
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'data_scheme_type' => $this->mmaster->get_scheme_type(),
            'data'  => $this->mmaster->data($this->global['folder'], $this->i_menu, $periode),
            'periode' => $periode,
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        $periode = $this->input->post('periode', TRUE);
        if ($periode == '') {
            $periode = $this->uri->segment(4);
        }        

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $periode);
    }

    /* update penjualan */
    public function simpanpenjualan()
    {
        $periode = $this->input->post('periode');
        $this->db->trans_begin();
        $this->mmaster->simpanpenjualan($periode);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data update penjualan menu ' . $this->global['title']);
            $data = array(
                'sukses' => true,
            );
        }
        echo json_encode($data);
    }

    /* update kunjungan */
    public function simpankunjungan()
    {
        $dfrom = $this->input->post('dfrom');
        $dto = $this->input->post('dto');
        $lamaorder = $this->input->post('lamaorder');
        $this->db->trans_begin();
        $this->mmaster->simpankunjungan($dfrom, $dto, $lamaorder);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data update penjualan menu ' . $this->global['title']);
            $data = array(
                'sukses' => true,
            );
        }
        echo json_encode($data);
    }

    /** Export Hitung Plafon */
    public function export()
    {
        /** Parameter From Ajax Post */
        $periode = $this->input->post('periode');

        $e_company_name = $this->db->get_where('public.company', ['f_status' => true, 'id' => $this->id_company])->row()->name;

        /** Query Get Data */
        $query = $this->mmaster->data($this->global['folder'], $this->i_menu, $periode);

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
        /* foreach (range('A', 'K') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        } */

        $abjad = array();
        foreach (excelColumnRange('A', 'ZZ') as $value) {
            array_push($abjad, $value);
        }

        $scheme_type = $this->mmaster->get_scheme_type();

        $h = 5;
        $j = 6;
        $header1 = ["No.", "Salesman"];
        $schetype = [];
        if ($scheme_type->num_rows() > 0) {
            foreach ($scheme_type->result() as $d) {
                if($d->i_scheme_label == 3) {
                    $aa = 1;
                } else {
                    $aa = 2;
                }
                for ($a = 1; $a <= $aa; $a++) {

                    array_push($schetype, ($a == 1) ? '%' . $d->e_scheme_label : 'Ins' . $d->e_scheme_label);
                }
            }
        }
        $header1 = array_merge($header1, $schetype, ['Gugur', 'Total']);
        for ($i = 0; $i < count($header1); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header1[$i]);
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
        }
        $highestCol = $spreadsheet->getActiveSheet()->getHighestColumn();
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", "Hitung Insentif");
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A2", "$e_company_name Periode $periode");
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A3", "Periode $periode");
        $spreadsheet->getActiveSheet()->mergeCells("A1:".$highestCol."1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:".$highestCol."2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:".$highestCol."3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:".$highestCol."4");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:A4");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "A$h:".$highestCol.$h);

        if ($query->num_rows() > 0) {
            $i = 0;
            $no = 0;
            $formatCode = NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED;
            foreach ($query->result() as $row) {
                $no++;
                $total_insentif = 0;
                $n_pengurang = 0;
                $f_gugur = false;
                $isi = [
                    $no,
                    $row->e_salesman_name
                ];
                if ($scheme_type->num_rows() > 0) {
                    foreach ($scheme_type->result() as $riw) {
                        $columnName = strtolower(str_replace(' ', '_', 's' . $riw->i_scheme_label));
                        $values = json_decode($row->$columnName);
                        if (is_array($values)) {
                            foreach ($values as $index => $value) {
                                if ($riw->i_scheme_label != 3 && $index < 2) {
                                    array_push($isi, $value);
                                } elseif ($riw->i_scheme_label == 3 && $index == 0) {
                                    array_push($isi, $value);
                                }
                                if ($index == 1) {
                                    $total_insentif += $value;
                                }
                                if ($index == 4 && $value) {
                                    $f_gugur = true;
                                }
                                if ($index == 3) {
                                    $n_pengurang = $value;
                                }
                            }
                        }
                    }
                }
                $i++;
                $akhir = count($isi);
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[$i] . $j);

                    if (($i > 1 && $i < 7 && $i % 2 == 1) || ($i >= 7 && $i % 2 == 0)) {
                        $spreadsheet->getActiveSheet()->getStyle($abjad[$i] . $j)->getNumberFormat()->setFormatCode($formatCode);
                    }
                }
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$akhir] . $j, $f_gugur ? 'Gugur' : 'Tidak Gugur');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$akhir + 1] . $j, !$f_gugur
                    ? ($n_pengurang > 0
                        ? number_format($total_insentif - ($total_insentif * $n_pengurang / 100))
                        : number_format($total_insentif))
                    : '0');
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[$akhir] . $j . ":" . $abjad[$akhir + 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[$akhir + 1] . $j)->getNumberFormat()->setFormatCode($formatCode);
                $j++;
            }
        }

        $writer = new Xls($spreadsheet);
        $nama_file = $this->global['title'] . "_" . $e_company_name . "_" .  $periode . ".xls";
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
        );

        die(json_encode($response));
    }

    public function get_detail_insentif()
    {
        $id_sales = $this->input->post('id_sales', TRUE);
        $id_scheme = $this->input->post('id_scheme', TRUE);
        $periode = $this->input->post('periode', TRUE);
        $data = $this->mmaster->get_detail_insentif($id_sales, $id_scheme, $periode)->result();
        echo json_encode($data);
    }
}
/* End of file Cform.php */