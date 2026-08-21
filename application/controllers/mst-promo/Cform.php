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
    public $i_menu = '2010306';
    public $data_customer = null;
    public $data_product = null;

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

        $this->id_company = $this->session->id_company;
        $this->username = $this->session->username;
        $this->i_level = $this->session->i_level;
        $this->i_departement = $this->session->i_departement;
        $this->folder = $this->global['folder'];

        $this->load->model($this->global['folder'] . '/mmaster');

        $this->init();
    }

    protected function init()
    {
        if ($this->data_customer == null) {
            $result = [];
            $query = $this->mmaster->get_customer();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_customer))])) {
                    $result[trim(strtoupper($row->i_customer))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_customer = $result;
            }
        }

        if ($this->data_product == null) {
            $result = [];
            $query = $this->mmaster->get_product();

            foreach ($query->result() as $row) {

                $base  = trim(strtoupper($row->i_product_base));
                $motif = trim(strtoupper($row->i_product_motif));
                $full  = normalize_text(trim(strtoupper($row->i_product_full)));

                // BASE
                if (!isset($result[$base])) {
                    $result[$base] = (array) $row;
                }

                // MOTIF
                if (!isset($result[$motif])) {
                    $result[$motif] = (array) $row;
                }

                // FULL
                if (!isset($result[$full])) {
                    $result[$full] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_product = $result;
            }
        }
    }

    public function index()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => date('d-m-Y', strtotime($dfrom)),
            'dto'           => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto);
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

    /** Get Data Type */
    public function get_type()
    {
        $filter = [];
        $data = $this->mmaster->get_type(str_replace("'", "", $this->input->get('q')));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id_promo_type,
                'text' => $row->e_promo_type_name,
            );
        }
        echo json_encode($filter);
    }

    /** Get Validasi */
    public function get_valid()
    {
        header("Content-Type: application/json", true);
        $i_promo_type = $this->input->post('id_promo_type', TRUE);
        $query  = array(
            'valid' => $this->mmaster->get_valid($i_promo_type)->result()
        );
        echo json_encode($query);
    }

    /** Get Data Group */
    public function get_group()
    {
        $filter = [];
        $data = $this->mmaster->get_group(str_replace("'", "", $this->input->get('q')));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->i_harga . ' - ' . $row->e_harga,
            );
        }
        echo json_encode($filter);
    }

    public function tambah()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'promo'     => $this->mmaster->bacajenis(),
            'group'     => $this->mmaster->bacagroup()
        );
        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function getgroup()
    {
        $filter = [];
        if ($this->input->get('q') != '' && $this->input->get('ipromotype') != '') {
            $filter     = [];
            $cari       = strtoupper($this->input->get('q'));
            $ipromotype = strtoupper($this->input->get('ipromotype', FALSE));
            $data       = $this->mmaster->getgroup($cari, $ipromotype);
            foreach ($data->result() as $kuy) {
                $filter[] = array(
                    'id'    => $kuy->i_price_group,
                    'text'  => $kuy->i_price_group
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }

    public function product()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $filter  = [];
            $cari    = strtoupper($this->input->get('q'));
            $data    = $this->mmaster->product($cari);
            foreach ($data->result() as $kuy) {
                $filter[] = array(
                    'id'    => $kuy->kode,
                    'text'  => $kuy->nama
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }

    public function get_detail_product()
    {
        /* header("Content-Type: application/json", true);
        $iproduct = strtoupper($this->input->post('i_product', FALSE));
        $data = $this->mmaster->getproduct($iproduct);
        echo json_encode($data->result_array());   */
        header("Content-Type: application/json", true);
        $i_product = $this->input->post('i_product', TRUE);
        $i_price_group = $this->input->post('i_price_group', TRUE);
        $id_harga = $this->input->post('id_harga', TRUE);
        $d_promo = $this->input->post('d_promo', TRUE);
        if ($d_promo != '') {
            $d_promo = formatYmd($d_promo);
        }
        $query  = array(
            'detail' => $this->mmaster->get_detail_product($i_product, $id_harga, $d_promo)->result_array()
        );
        echo json_encode($query);
    }

    public function get_customer()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $filter  = [];
            $cari    = strtoupper($this->input->get('q'));
            $data    = $this->mmaster->customer($cari);
            foreach ($data->result() as $kuy) {
                $filter[] = array(
                    'id'    => $kuy->id,
                    'text'  => $kuy->i_customer . " - " . $kuy->e_customer_name
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }

    public function get_detail_customer()
    {
        /* header("Content-Type: application/json", true);
        $icustomer = strtoupper($this->input->post('i_customer', FALSE));
        $data = $this->mmaster->getcustomer($icustomer);
        echo json_encode($data->result_array());   */
        header("Content-Type: application/json", true);
        $i_customer = $this->input->post('i_customer', TRUE);
        $query  = array(
            'detail' => $this->mmaster->get_detail_customer($i_customer)->result_array()
        );
        echo json_encode($query);
    }

    public function get_area()
    {
        $filter = [];
        $filter  = [];
        $cari    = strtoupper($this->input->get('q'));
        $data    = $this->mmaster->get_area($cari);
        foreach ($data->result() as $kuy) {
            $filter[] = array(
                'id'    => $kuy->i_area,
                'text'  => $kuy->kode . " - " . $kuy->e_area_name
            );
        }
        echo json_encode($filter);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->form_validation->set_rules('d_promo', 'd_promo', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('id_promo_type', 'id_promo_type', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('e_promo_name', 'e_promo_name', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('d_promo_start', 'd_promo_start', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('d_promo_finish', 'd_promo_finish', 'trim|required|min_length[0]');
        if ($this->form_validation->run() == true) {
            $this->db->trans_begin();
            $ipromo = $this->mmaster->runningnumber();
            $this->mmaster->save($ipromo);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Input Promo No:' . $ipromo);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $ipromo
                );
            }
        } else {
            $data = array(
                'sukses' => false
            );
        }
        echo json_encode($data);
        /* $this->load->view('pesan', $data); */
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');
        $dfrom       = $this->uri->segment('5');
        $dto         = $this->uri->segment('6');
        $status_edit = $this->uri->segment('7');

        $data = array(
            'dfrom' => $dfrom,
            'dto' => $dto,
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->get_data($id)->row(),
            'detail'     => $this->mmaster->get_data_detail($id),
            'customer'      => $this->mmaster->get_data_customer($id),
            'area'          => $this->mmaster->get_data_area($id),
            'status_edit' => $status_edit
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');

        $data = array(
            'dfrom' => $dfrom,
            'dto' => $dto,
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->get_data($id)->row(),
            'detail'     => $this->mmaster->get_data_detail($id),
            'customer'      => $this->mmaster->get_data_customer($id),
            'area'          => $this->mmaster->get_data_area($id),
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_promo_code = $this->input->post('i_promo_code');
        $this->form_validation->set_rules('id', 'id', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('d_promo', 'd_promo', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('id_promo_type', 'id_promo_type', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('e_promo_name', 'e_promo_name', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('d_promo_start', 'd_promo_start', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('d_promo_finish', 'd_promo_finish', 'trim|required|min_length[0]');
        if ($this->form_validation->run() == true) {
            $this->db->trans_begin();
            $this->mmaster->update();
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Promo No:' . $i_promo_code);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $i_promo_code
                );
            }
        } else {
            $data = array(
                'sukses' => false
            );
        }
        echo json_encode($data);
        /* $this->load->view('pesan', $data); */
    }

    public function export_template()
    {
        $jenisUpload = _post('jenisUpload');
        $kodeHarga = _post('kodeHarga');
        $nama_file = "";

        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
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
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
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
                    'vertical' => Alignment::VERTICAL_CENTER,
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
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]
        );
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);

        foreach (range('B', 'D') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $title = ($jenisUpload == 'product') ? 'Product' : 'Customer';

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload ' . $title)
            ->setCellValue('A2', 'Cara Pengisian:')
            ->setCellValue('A3', '* Format angka jika ada koma pakenya tanda titik (.) contoh: 123500.70')
            ->setCellValue('B4', '* Contoh jangan dihapus!')
            ->setCellValue('A5', 'Jenis : ' . $jenisUpload)
        ;

        if ($jenisUpload == 'product') {
            setFillColorByRange($spreadsheet, 'A4:A4');
            $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A8', 'No')
                ->setCellValue('B8', 'Kode Barang')
                ->setCellValue('C8', 'Nama Barang')
                ->setCellValue('D8', 'Warna / Motif')
                ->setCellValue('E8', 'Size')
                ->setCellValue('F8', 'Harga')
                ->setCellValue('G8', 'Minimum Order');

            /** formatting cells */
            $spreadsheet->getActiveSheet()->getStyle("B9:E2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            $spreadsheet->getActiveSheet()->getStyle("F9:F2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle("G9:G2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);


            /** kasih contoh */
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A9', '#')
                ->setCellValue('B9', 'BRG0001')
                ->setCellValue('C9', 'GENDONGAN BAYI BESAR') // ini cuma contoh, nanti di excelnya diisi nama supplier yang sesuai dengan kode suppliernya
                ->setCellValue('D9', 'HIJAU DAUN')
                ->setCellValue('E9', 'ALL SIZE')
                ->setCellValue('F9', '10000.50')
                ->setCellValue('G9', '1');

            // tambah fill color A8:C8
            setFillColorByRange($spreadsheet, 'A9:G9');


            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A8:G8');
            /** sheet master sebagai referensi */
            $sheet = $spreadsheet;
            $sheet
                ->createSheet()
                ->setTitle("Master Barang");

            $sheet
                ->setActiveSheetIndex(1)
                ->setCellValue("A1", "No")
                ->setCellValue("B1", "Kode Barang")
                ->setCellValue("C1", "Nama Barang")
                ->setCellValue("D1", "Warna / Motif")
                ->setCellValue("E1", "Size")
                ->setCellValue("F1", "Harga");

            foreach (range('A', 'F') as $columnID) {
                $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }
            $query = $this->mmaster->get_product($kodeHarga);
            if ($query->num_rows() > 0) {
                $kolom = 2;
                foreach ($query->result() as $row) {
                    $sheet
                        ->setActiveSheetIndex(1)
                        ->setCellValue("A" . $kolom, $kolom - 1)
                        ->setCellValue("B" . $kolom, $row->i_product_base)
                        ->setCellValue("C" . $kolom, $row->e_product_basename)
                        ->setCellValue("D" . $kolom, $row->e_color_name)
                        ->setCellValue("E" . $kolom, $row->e_size_name)
                        ->setCellValue("F" . $kolom, $row->v_unit_price);

                    $kolom++;
                }

                $sheet->getActiveSheet()->getStyle("A2:E$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $sheet->getActiveSheet()->getStyle("F2:F$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $sheet->getActiveSheet()->getProtection()->setSheet(true);
                $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            }
            /** sheet master */
        } else {

            setFillColorByRange($spreadsheet, 'A4:A4');

            $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A7', 'No')
                ->setCellValue('B7', 'Kode Customer')
                ->setCellValue('C7', 'Nama Customer');

            /** formatting cells */
            $spreadsheet->getActiveSheet()->getStyle("B7:C2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);


            /** kasih contoh */
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A8', '#')
                ->setCellValue('B8', 'C00001')
                ->setCellValue('C8', 'Nama Customer');

            // tambah fill color A8:C8
            setFillColorByRange($spreadsheet, 'A8:C8');


            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:C7');

            /** sheet Customer sebagai referensi */
            $sheet = $spreadsheet;
            $sheet
                ->createSheet()
                ->setTitle("Master Customer");

            $sheet
                ->setActiveSheetIndex(1)
                ->setCellValue("A1", "No")
                ->setCellValue("B1", "Kode Customer")
                ->setCellValue("C1", "Nama Customer");

            foreach (range('A', 'C') as $columnID) {
                $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $query = $this->mmaster->get_customer();
            if ($query->num_rows() > 0) {
                $kolom = 2;
                foreach ($query->result() as $row) {
                    $sheet
                        ->setActiveSheetIndex(1)
                        ->setCellValue("A" . $kolom, $kolom - 1)
                        ->setCellValue("B" . $kolom, $row->i_customer)
                        ->setCellValue("C" . $kolom, $row->e_customer_name);

                    $kolom++;
                }

                $sheet->getActiveSheet()->getStyle("A2:C$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $sheet->getActiveSheet()->getProtection()->setSheet(true);
                $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            }
        }

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");
        $nama_file = "Template_Upload_" . $title . ".xlsx";
        $writer = new Xlsx($spreadsheet);
        $nama_file = preg_replace('/[^\w\s\-\(\)\.]/u', '', $nama_file);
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
            'data'      => true,
        );
        die(json_encode($response));
    }

    public function import()
    {
        header('Content-Type: application/json');

        $tmpFilePath = $_FILES['file_upload']['tmp_name'] ?? null;
        $nameFile    = $_FILES['file_upload']['name'] ?? null;

        $uploaddir     = "./import/";
        $jenisUpload   = _post('jenisUpload');

        if (!$tmpFilePath) {
            echo json_encode([
                'status' => false,
                'message' => 'File tidak ditemukan'
            ]);
            return;
        }

        // Validasi ekstensi file
        $extension = strtolower(pathinfo($nameFile, PATHINFO_EXTENSION));

        if ($extension !== 'xlsx') {
            echo json_encode([
                'status' => false,
                'message' => 'Format file harus .xlsx'
            ]);
            return;
        }

        if (!is_dir($uploaddir)) {
            mkdir($uploaddir, 0777, true);
        }

        $uploadFile = $uploaddir . time() . '_' . $nameFile;

        if (!move_uploaded_file($tmpFilePath, $uploadFile)) {
            echo json_encode([
                'status' => false,
                'message' => 'Gagal upload file'
            ]);
            return;
        }

        try {
            $spreadsheet = IOFactory::load($uploadFile);
            $sheet = $spreadsheet->getActiveSheet();

            $highestRow = $sheet->getHighestRow();

            $data_valid = [];
            $data_invalid = [];
            $duplicate_excel = [];

            if ($jenisUpload == 'product') {

                $jenis_template = $sheet->getCell('A5')->getValue();
                $jenis_template = trim(str_replace('Jenis : ', '', $jenis_template));

                if ($jenis_template != $jenisUpload) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Jenis upload tidak sesuai dengan template'
                    ]);
                    return;
                }

                for ($n = 10; $n <= $highestRow; $n++) {
                    $i_product_base = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));
                    $e_color = strtoupper(trim($sheet->getCell('D' . $n)->getValue()));
                    $e_size = strtoupper(trim($sheet->getCell('E' . $n)->getValue()));
                    $i_product_motif = $i_product_base . '|' . $e_color;
                    $i_product_full = $i_product_base . '|' . $e_color . '|' . strtoupper($e_size);
                    $i_product_full = normalize_text($i_product_full);

                    if ($i_product_base == '' && $e_color == '' && $e_size == '') {
                        break;
                    }

                    $row = [
                        'i_product_full'        => $i_product_full,
                        'i_product_motif'       => $i_product_motif,
                        'i_product_base'        => $i_product_base,
                        'e_product_basename'    => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                        'e_color_name'          => $e_color,
                        'e_size_name'           => $e_size,
                        'v_unit_price'          => (float) $sheet->getCell('F' . $n)->getValue(),
                        'n_minimum_order'       => (float) $sheet->getCell('G' . $n)->getValue(),
                        'errors'                => [],
                    ];

                    $is_valid = true;

                    /* VALIDASI BARANG */

                    if (empty($i_product_base) || !isset($this->data_product[$i_product_base])) {
                        $row['errors']['i_product_base'] = 'Kode Barang : ' . $i_product_base . ' tidak ditemukan di database / tidak aktif';
                        $is_valid = false;
                    }

                    if (empty($i_product_motif) || !isset($this->data_product[$i_product_motif])) {
                        $row['errors']['i_product_motif'] = 'Warna / Motif : ' . $e_color . ' tidak ditemukan di database kode :' . $i_product_base;
                        $is_valid = false;
                    }

                    if (empty($i_product_full) || !isset($this->data_product[$i_product_full])) {
                        $row['errors']['i_product_full'] = 'Size : ' . $e_size . ' tidak ditemukan di database kode : ' . $i_product_base . ' warna / motif : ' . $e_color;
                        $is_valid = false;
                    }

                    /* DUPLIKAT DI EXCEL */
                    if (isset($duplicate_excel[$i_product_full])) {
                        $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode, motif, size yang sama di dalam excel';
                        $is_valid = false;
                    } else {
                        $duplicate_excel[$i_product_full] = true;
                    }

                    /* MASUKKAN KE LIST */
                    if ($is_valid) {
                        $row['id_product_base'] = $this->data_product[$i_product_full]['id'] ?? null;
                        $data_valid[] = $row;
                    } else {
                        $data_invalid[] = $row;
                    }
                }
            } elseif ($jenisUpload == 'customer') {
                $jenis_template = $sheet->getCell('A5')->getValue();
                $jenis_template = trim(str_replace('Jenis : ', '', $jenis_template));

                if ($jenis_template != $jenisUpload) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Jenis upload tidak sesuai dengan template'
                    ]);
                    return;
                }

                for ($n = 9; $n <= $highestRow; $n++) {

                    $i_customer = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));

                    if ($i_customer == '') {
                        break;
                    }

                    $row = [
                        'i_customer'      => $i_customer,
                        'e_customer_name' => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                        'errors'          => [],
                    ];

                    $is_valid = true;

                    /* VALIDASI CUSTOMER */
                    if (empty($row['i_customer']) || !isset($this->data_customer[$row['i_customer']])) {
                        $row['errors']['i_customer'] = 'Kode Customer tidak ditemukan di database / tidak aktif';
                        $is_valid = false;
                    }

                    /* DUPLIKAT DI EXCEL */
                    if (isset($duplicate_excel[$i_customer])) {
                        $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode customer yang sama di dalam excel';
                        $is_valid = false;
                    } else {
                        $duplicate_excel[$i_customer] = true;
                    }

                    /* MASUKKAN KE LIST */
                    if ($is_valid) {
                        $row['id_customer'] = $this->data_customer[trim(strtoupper($row['i_customer']))]['id'];
                        $row['e_customer_address'] = $this->data_customer[trim(strtoupper($row['i_customer']))]['e_customer_address'];
                        $data_valid[] = $row;
                    } else {
                        $data_invalid[] = $row;
                    }
                }
            } else {
                echo json_encode([
                    'status' => false,
                    'message' => 'Laporan tidak dikenali'
                ]);
                return;
            }

            /* =========================
            RESPONSE VIEW
            ========================== */

            $viewdata = [
                'folder'     => $this->global['folder'],
                'title'      => 'Review Import ' . ucwords($jenisUpload),
                'title_list' => 'List ' . $this->global['title'],
                'jenisUpload' => $jenisUpload,
                'data'       => [
                    'valid'   => $data_valid,
                    'invalid' => $data_invalid
                ]
            ];

            /* cleanup file */
            if (file_exists($uploadFile)) {
                unlink($uploadFile);
            }

            echo json_encode([
                'status' => true,
                'data'   => $viewdata
            ]);
            return;
        } catch (Exception $e) {

            if (file_exists($uploadFile)) {
                unlink($uploadFile);
            }

            echo json_encode([
                'status' => false,
                'message' => $e->getMessage()
            ]);
            return;
        }
    }
}
/* End of file Cform.php */
