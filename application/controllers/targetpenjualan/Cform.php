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
    public $i_menu = '21102';
    public $data_customer = null;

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
    }

    public function index()
    {
        $periode = $this->input->post('periode', TRUE);
        if ($periode == '') {
            $periode = $this->uri->segment(4);
            if ($periode == '') {
                $periode = date('m-Y');
            }
        }
        $prev = date('m-Y', strtotime("01-" . $periode . '-1 month'));
        $next = date('m-Y', strtotime("01-" . $periode . '+1 month'));
        $jenis = $this->input->post('jenis', TRUE);
        if ($jenis == '') {
            $jenis = $this->uri->segment(5);
        }

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => $this->global['title'],
            'periode'           => $periode,
            'prev'              => $prev,
            'next'              => $next,
            'jenis'             => $jenis,
            'data_customer'     => $this->mmaster->get_data_eksisting(formatYm("01-" . $periode))->result(),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        $periode = $this->input->post('periode', TRUE);
        if ($periode == '') {
            $periode = $this->uri->segment(4);
            if ($periode == '') {
                $periode = date('m-Y');
            }
        }

        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $periode);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bagian()->result(),
            'kodearea'      => $this->mmaster->kodearea()->result(),
            // 'kodesalesman'  => $this->mmaster->kodesalesman()->result(),
            'periode'       => $this->uri->segment(4),
            'id'            => $this->mmaster->runningid()
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    public function datarencana()
    {
        $filter = [];
        $cari   = strtoupper($this->input->get('q'));
        $data   = $this->mmaster->datarencana($cari);
        foreach ($data->result() as $rencana) {
            $filter[] = array(
                'id'    => $rencana->id_rencana,
                'name'  => $rencana->nama_rencana,
                'text'  => $rencana->id_rencana . ' - ' . $rencana->nama_rencana
            );
        }
        echo json_encode($filter);
    }

    public function datacustomer()
    {
        $filter = [];
        $cari   = strtoupper($this->input->get('q'));
        $data   = $this->mmaster->datacustomer($cari);
        foreach ($data->result() as $customer) {
            $filter[] = array(
                'id'    => $customer->id_customer,
                'name'  => $customer->e_customer_name,
                'text'  => $customer->i_customer . ' - ' . $customer->e_customer_name . ' - ' . $customer->area
            );
        }
        echo json_encode($filter);
    }

    public function getarea()
    {
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $data       = $this->mmaster->getarea($this->id_company, $cari);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => $row->e_area
            );
        }
        echo json_encode($filter);
    }

    public function getsalesman($area)
    {
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $iarea      = $area;
        $data       = $this->mmaster->getsalesman($iarea, $cari);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => $row->i_sales . " - " . $row->e_sales
            );
        }
        echo json_encode($filter);
    }

    public function customer_datatable()
    {
        $id_customer = $this->input->post('id_customer');
        $cari       = strtoupper($this->input->post('q'));
        $data       = $this->mmaster->get_customer($cari, $id_customer)->result();
        /* foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => $row->i_customer . " - " . $row->e_customer_name
            );
        } */
        // echo json_encode($data->result());
        echo json_encode([
            'data' => $data
        ]);
    }

    /**
     * SAVE — tambah data target customer baru
     */
    public function save_customer()
    {
        $id_customer = $this->input->post('id_customer');
        $v_target    = str_replace(',', '.', $this->input->post('v_target'));
        $n_target    = str_replace(',', '.', $this->input->post('n_target'));
        $periode     = formatYm("01-" . $this->input->post('periode'));

        if (empty($id_customer) || empty($periode)) {
            echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        // cek duplikat
        $exists = $this->mmaster->cek_customer($id_customer, $periode);
        if ($exists) {
            echo json_encode(['status' => false, 'message' => 'Customer sudah ada di periode ini']);
            return;
        }
        $id = null;
        if ($v_target != 0 || $n_target != 0) {
            $id = $this->mmaster->insert_target($periode, $id_customer, $v_target, $n_target);
        }

        if (!$id) {
            echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data']);
            return;
        }

        echo json_encode(['status' => true, 'id' => $id]);
    }

    /**
     * UPDATE — edit target customer (inline edit)
     */
    public function update_customer()
    {
        $id         =  $this->input->post('id');
        $v_target    = (float) $this->input->post('v_target');
        $n_target    = (float) $this->input->post('n_target');

        if ($v_target <= 0) {
            echo json_encode(['status' => false, 'message' => 'Target (Rp) tidak boleh 0']);
            return;
        }

        if ($n_target <= 0) {
            echo json_encode(['status' => false, 'message' => 'Target (Qty) tidak boleh 0']);
            return;
        }

        if (empty($id)) {
            echo json_encode(['status' => false, 'message' => 'ID tidak ditemukan']);
            return;
        }

        $data = [
            'd_updated' => current_datetime(),
        ];

        // hanya update field yang dikirim
        if ($v_target !== null && $v_target !== '') {
            $data['v_target'] = str_replace(',', '.', $v_target);
        }

        if ($n_target !== null && $n_target !== '') {
            $data['n_target'] = str_replace(',', '.', $n_target);
        }

        if (!empty($id_customer)) {
            $data['id_customer'] = $id_customer; // ← tambahkan ini
        }

        $ok = $this->mmaster->update_customer($id, $data);

        echo json_encode(['status' => (bool) $ok]);
    }

    /**
     * DELETE — hapus data target customer
     */
    public function delete_customer()
    {
        $id = $this->input->post('id');

        if (empty($id)) {
            echo json_encode(['status' => false, 'message' => 'ID tidak ditemukan']);
            return;
        }

        $ok = $this->mmaster->delete_customer($id);

        echo json_encode(['status' => (bool) $ok]);
    }

    public function getcity($area)
    {
        $filter     = [];
        $cari       = strtoupper($this->input->get('q'));
        $iarea      = $area;
        $data       = $this->mmaster->getcity($cari, $iarea);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => $row->i_city . " - " . $row->e_city_name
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

        $id_company = $this->session->userdata('id_company');
        $i_bagian = $this->input->post('ibagian', TRUE);
        $bulan = $this->input->post('bulan', TRUE);
        $bulan = date("m", strtotime($bulan));
        $tahun = $this->input->post('tahun', TRUE);
        $id_area = $this->input->post('id_area', TRUE);

        $periode = $this->input->post('periode', TRUE);
        $e_periode = strtotime($periode);
        $e_periode = date("Ym", $e_periode);

        $v_total = $this->input->post('total', TRUE);

        $items = $this->input->post('items');

        /** is data exists */
        $is_data_exists = $this->mmaster->is_data_exists($id_company, $id_area, $e_periode);
        if ($is_data_exists) {
            $data = [
                "sukses" => false,
                "kode" => $e_periode . " - " . $id_area,
            ];
            return $this->load->view("pesan", $data);
        }

        $this->db->trans_begin();

        $v_total = str_replace(",", "", $v_total);

        $this->mmaster->insert_header($id_company, $i_bagian, $e_periode, $id_area, $v_total);
        $id_target = $this->db->insert_id();

        foreach ($items as $item) {
            $v_target = $item['v_target'];
            $v_target = str_replace(",", "", $v_target);
            $id_city = $item['id_city'];
            $id_salesman = $item['id_salesman'];

            $this->mmaster->insert_item($id_target, $id_city, $id_salesman, $v_target);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = [
                "sukses" => false,
                "kode" => $e_periode . " - " . $id_area,
            ];
        } else {
            $this->db->trans_commit();
            $data = [
                "sukses" => true,
                "periode" => $e_periode,
                "kode" => $e_periode . " - " . $id_area,
            ];
            $this->Logger->write(
                "Simpan Data " .
                    $this->global["title"] .
                    " Periode : " .
                    $e_periode
            );
        }
        $this->load->view("pesan", $data);
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');
        $periode = $this->uri->segment('5');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'periode' => $periode,
            'data' => $this->mmaster->get_data_header($id)->row(),
            'detail' => $this->mmaster->get_data_detail($id)->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');
        $periode = $this->uri->segment('5');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'periode' => $periode,
            'data' => $this->mmaster->get_data_header($id)->row(),
            'detail' => $this->mmaster->get_data_detail($id)->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id');
        $id_company = $this->session->userdata('id_company');
        $i_bagian = $this->input->post('i_bagian', TRUE);

        $periode = $this->input->post('periode', TRUE);
        $e_periode = strtotime($periode);
        $e_periode = date("Ym", $e_periode);

        $id_area = $this->input->post('id_area', TRUE);
        $v_total = $this->input->post('total', TRUE);

        $items = $this->input->post('items');

        $this->db->trans_begin();

        $v_total = str_replace(",", "", $v_total);

        $this->mmaster->update_header($id, $id_company, $i_bagian, $e_periode, $id_area, $v_total);
        $this->mmaster->delete_item($id);

        foreach ($items as $item) {
            $v_target = $item['v_target'];
            $v_target = str_replace(",", "", $v_target);
            $id_city = $item['id_city'];
            $id_salesman = $item['id_salesman'];

            $this->mmaster->insert_item($id, $id_city, $id_salesman, $v_target);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = [
                "sukses" => false,
                "kode" => $e_periode . " - " . $id_area,
            ];
        } else {
            $this->db->trans_commit();
            $data = [
                "sukses" => true,
                "periode" => $e_periode,
                "kode" => $e_periode . " - " . $id_area,
            ];
        }
        $this->load->view("pesan", $data);
    }

    public function changestatus()
    {

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        $this->db->trans_begin();
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function export_template()
    {
        $periode = _post('periode') ?? date('m-Y');
        $periode = formatYm("01-" . $periode);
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

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Target Penjualan Customer')
            ->setCellValue('A2', 'Cara Pengisian:')
            ->setCellValue('A3', '* Format angka jika ada koma pakenya tanda titik (.) contoh: 123500.70')
            ->setCellValue('B4', '* Contoh jangan dihapus!')
            ->setCellValue('A5', 'Periode : ' . $periode)
        ;
        setFillColorByRange($spreadsheet, 'A4:A4');

        $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'Kode Customer')
            ->setCellValue('C7', 'Nama Customer')
            ->setCellValue('D7', 'Nilai Target (Rp)')
            ->setCellValue('E7', 'Nilai Target (Qty)');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("B7:C2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("D7:D2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("E7:E2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '#')
            ->setCellValue('B8', 'C00001')
            ->setCellValue('C8', 'Nama Customer') // ini cuma contoh, nanti di excelnya diisi nama customer yang sesuai dengan kode customernya
            ->setCellValue('D8', '5000000')
            ->setCellValue('E8', '5000');

        // tambah fill color A8:C8
        setFillColorByRange($spreadsheet, 'A8:E8');


        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:E7');
        $get_data_eksisting = $this->mmaster->get_data_eksisting($periode);
        if ($get_data_eksisting->num_rows() > 0) {
            $kolom = 9;
            $no = 1;
            foreach ($get_data_eksisting->result() as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $no)
                    ->setCellValue('B' . $kolom, $row->i_customer)
                    ->setCellValue('C' . $kolom, $row->e_customer_name)
                    ->setCellValue('D' . $kolom, $row->v_target)
                    ->setCellValue('E' . $kolom, $row->n_target);
                $kolom++;
                $no++;
            }
        }

        /** sheet Customer sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Customer");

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
        /** sheet brand */

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");
        $nama_file = "Template_Target_Penjualan_Customer_" . $periode . ".xlsx";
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

        $uploaddir = "./import/";
        $periode = _post('periode') ?? date('m-Y');
        $peiode_param = $periode;
        $periode = formatYm("01-" . $periode);
        if (!$tmpFilePath) {
            echo json_encode([
                'status' => false,
                'message' => 'File tidak ditemukan'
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

            /* =========================
            HANDLE KEY: upload_piutang
            ========================== */
            $periode_template = $sheet->getCell('A5')->getValue();
            $periode_template = trim(str_replace('Periode : ', '', $periode_template));

            if ($periode_template != $periode) {
                echo json_encode([
                    'status' => false,
                    'message' => 'Periode tidak sesuai dengan template'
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
                    'v_target'         => (float) $sheet->getCell('D' . $n)->getValue(),
                    'n_target'         => (float) $sheet->getCell('E' . $n)->getValue(),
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
                    $data_valid[] = $row;
                } else {
                    $data_invalid[] = $row;
                }
            }

            /* =========================
            RESPONSE VIEW
            ========================== */

            $viewdata = [
                'folder'     => $this->global['folder'],
                'title'      => 'Review Import ' . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'periode'    => $periode,
                'periode_param' => $peiode_param,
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
                'html'   => $this->load->view(
                    $this->global['folder'] . '/vformreview_import',
                    $viewdata,
                    true
                )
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

    public function simpan_upload()
    {
        $data = check_role($this->i_menu, 9);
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
        $periode = _post('periode');
        if ($periode != '' && $periode != null) {
            $periode = str_replace('-', '', $periode);
        }

        if ($items) {
            $this->mmaster->delete_target($periode);
        }
        foreach ($items as $item) {
            $id_customer = $item['id_customer'];
            $v_target = replace_kutip($item['v_target']);
            $n_target = replace_kutip($item['n_target']);
            if ($v_target != 0 || $n_target != 0) {
                $this->mmaster->insert_target($periode, $id_customer, $v_target, $n_target);
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response['message'] = "Error model";
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Upload ' .  $this->global['title'] . ' Periode : ' . $periode);
            $response['status'] = 'success';
            $response['message'] = "Data uploaded successfully!";
        }

        echo json_encode($response);
    }
}
/* End of file Cform.php */
