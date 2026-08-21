<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Dom\Text;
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
    public $i_menu = '2010205';

    public $data_brand = null;
    public $data_style = null;

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->load->model($this->global['folder'] . '/mmaster');

        $this->init();
    }

    protected function init()
    {
        if ($this->data_brand == null) {
            $result = [];
            $query = $this->mmaster->get_data_brand();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_brand))])) {
                    $result[trim(strtoupper($row->i_brand))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_brand = $result;
            }
        }

        if ($this->data_style == null) {
            $result = [];
            $query = $this->mmaster->get_data_style();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_style))])) {
                    $result[trim(strtoupper($row->i_style))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_style = $result;
            }
        }
    }

    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        $data = $this->mmaster->data($this->i_menu, $this->global['folder']);
        echo $data;
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                echo json_encode($data);
            }
        }
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'brand'      => $this->mmaster->getbrand()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function getbrand()
    {
        $query = $this->mmaster->getbrand();
        if ($query->num_rows() > 0) {
            $c  = "";
            $brand = $query->result();
            foreach ($brand as $row) {
                $ebrandname  = $row->e_brand_name;
                $ibrand  = $row->i_brand;
            }
            echo json_encode(array(
                'ibrand'        => $ibrand,
                'ebrandname'    => $ebrandname
            ));
        }
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $istyle         = $this->input->post('istyle', TRUE);
        $estylename     = $this->input->post('estylename', TRUE);
        $ibrand      = $this->input->post('ibrand', TRUE);

        if ($istyle != '' && $estylename != '') {
            $cekada = $this->mmaster->cek_kode($istyle);
            if ($cekada->num_rows() > 0) {
                $data = array(
                    'sukses' => false
                );
            } else {
                $this->db->trans_begin();
                $this->mmaster->insert($istyle, $estylename, $ibrand);
                if ($this->db->trans_status() === False) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                    );
                } else {
                    $this->db->trans_commit();
                    $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $istyle);
                    $data = array(
                        'sukses'  => true,
                        'kode'    => $istyle
                    );
                }
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->cek_data($id)->row(),
            'brand'      => $this->mmaster->getbrand()->result(),

        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id             = $this->input->post('id', TRUE);
        $istyle         = $this->input->post('istyle', TRUE);
        $estylename     = $this->input->post('estylename', TRUE);
        $ibrand     = $this->input->post('ibrand', TRUE);

        if ($id != '' && $istyle != '' && $estylename != '') {
            $this->db->trans_begin();
            $this->mmaster->update($id, $istyle, $estylename, $ibrand);
            if ($this->db->trans_status() === False) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $istyle);
                $data = array(
                    'sukses' => true,
                    'kode'   => $istyle
                );
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function view()
    {

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->cek_data($id)->row()
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function download_template()
    {
        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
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


        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        );
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('B', 'D') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Master Series')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
        ;

        $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'Kode Series')
            ->setCellValue('C7', 'Nama Series')
            ->setCellValue('D7', 'Kode Brand');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:D2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '1')
            ->setCellValue('B8', 'SERI001')
            ->setCellValue('C8', 'ANIMAL SERIES')
            ->setCellValue('D8', 'BRND001');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:D7');

        /** sheet brand sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Brand");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode Brand")
            ->setCellValue("C1", "Nama Brand");

        foreach (range('A', 'C') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_brand($this->session->userdata('id_company'));
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_brand)
                    ->setCellValue("C" . $kolom, $row->e_brand_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet brand */

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_series.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();

        $data = array(
            'file' => "data:application/vnd.ms-excel;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
        );

        $response['status'] = 'success';
        $response['data'] = $data;

        die(json_encode($response));
    }

    public function import()
    {
        $tmpFilePath = $_FILES['uploadFile']['tmp_name'];
        $nameFile = $_FILES['uploadFile']['name'];
        $uploaddir = "./export/";

        // buat folder jika belum ada
        if (!is_dir($uploaddir)) {
            mkdir($uploaddir, 0777, true);
        }

        $uploadFile = $uploaddir . $nameFile;
        if (!move_uploaded_file($tmpFilePath, $uploadFile)) {
            echo json_encode(['status' => false, 'message' => 'Gagal upload file']);
            return;
        }

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($uploadFile);
        $sheet = $spreadsheet->getActiveSheet();
        $data = [];

        // baris data mulai dari baris ke-9 (karena 1-8 judul, header, contoh dll)
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        $data_valid = [];
        $data_invalid = [];
        $duplicate_excel = [];
        for ($n = 9; $n <= $highestRow; $n++) {
            $_data = [
                'i_style' => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue()),
                'e_style_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue()),
                'i_brand' => strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getValue()),
            ];

            if ($_data['i_style'] == '') {
                break;
            }

            $is_item_valid = true;
            /** cek supplier */
            /* if ($_data['i_style'] == null || !array_key_exists(trim(strtoupper($_data['i_style'])), $this->data_style)) {
                $_data['errors'] = 'i_style';
                $is_item_valid = false;
            } */

            $key_style = trim(strtoupper($_data['i_style']));

            if (empty($key_style) || isset($this->data_style[$key_style])) {
                $_data['errors'] = 'i_style';
                $is_item_valid = false;
            }

            if ($_data['i_brand'] == null || !array_key_exists(trim(strtoupper($_data['i_brand'])), $this->data_brand)) {
                $_data['errors'] = 'i_brand';
                $is_item_valid = false;
            }

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_style'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($is_item_valid) {
                $_data['id_brand'] = $this->data_brand[trim(strtoupper($_data['i_brand']))]['id'];

                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }

        /* $count_before = count($data_valid) + count($data_invalid);

        $data_valid = $this->remove_duplicate($data_valid);
        $data_invalid = $this->remove_duplicate($data_invalid);

        $count_after = count($data_valid) + count($data_invalid); */

        $viewdata = [
            'folder' => $this->global['folder'],
            'title' => 'Review Import',
            'title_list' => 'List ' . $this->global['title'],
            'data' => [
                'valid' => $data_valid,
                'invalid' => $data_invalid,
                /* 'count_before' => $count_before,
                'count_after' => $count_after */
            ]
        ];

        if (file_exists($uploadFile)) {
            unlink($uploadFile);
        }

        echo $this->load->view(
            $this->global['folder'] . '/vformreview_import',
            $viewdata,
            true
        );
    }

    public function simpan_upload()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $items = $this->input->post('items');
        if (empty($items)) {
            echo json_encode($response);
            return;
        }

        $this->db->trans_begin();

        foreach ($items as $item) {
            $istyle = $item['i_style'];
            $estylename = $item['e_style_name'];
            $id_brand = $item['id_brand'];
            $this->mmaster->insert($istyle, $estylename, $id_brand);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response['message'] = "Error model";
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Upload Master Brand, Company:' . $this->session->userdata('id_company'));

            $response['status'] = 'success';
            $response['message'] = "Data uploaded successfully!";
        }

        echo json_encode($response);
    }

    private function remove_duplicate($data)
    {
        $grouped = [];

        foreach ($data as $row) {

            $key = json_encode([
                $row['i_style'],
                $row['i_brand'],
            ]);

            if (!isset($grouped[$key])) {
                // pertama kali ketemu → simpan semua data
                $grouped[$key] = $row;
                // $grouped[$key]['n_quantity'] = (int) $row['n_quantity'];
            } /* else {
                // kalau sudah ada → tambah quantity
                // $grouped[$key]['n_quantity'] += (int) $row['n_quantity'];
            } */
        }

        // reset index numeric
        $result = array_values($grouped);

        return $result;
    }
}

/* End of file Cform.php */
