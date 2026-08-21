<?php
defined("BASEPATH") or exit("No direct script access allowed");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class Cform extends CI_Controller
{
    public $global = [];
    public $i_menu = "2010508";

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
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');

        $this->load->model($this->global['folder'] . '/mmaster');
    }


    public function index()
    {
        $d_berlaku = $this->input->post('d_berlaku', TRUE);
        if ($d_berlaku == '') {
            $d_berlaku = $this->uri->segment(4);
            if ($d_berlaku == '') {
                $d_berlaku = '01-01-' . date('Y');
            }
        }

        $id_price_group = $this->input->post('id_price_group', TRUE);

        $e_price_name = "Semua Kode Harga";
        if ($id_price_group == '') {
            $id_price_group = '0';
        }

        if ($id_price_group != 0 || $id_price_group != '0') {
            $price_group = $this->db->query("SELECT id, CONCAT(i_price, ' - ', e_price_name, ' (Margin : ', n_margin, '%)') AS e_name FROM tr_price_group_konsinyasi WHERE id = $id_price_group")->row();
            $id_price_group = $price_group->id;
            $e_price_name = $price_group->e_name;
        }

        $data = array(
            'i_menu'    => $this->i_menu,
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'd_berlaku' => $d_berlaku,
            'id_price_group' => $id_price_group,
            'e_price_name' => $e_price_name
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    function data()
    {
        $d_berlaku = $this->uri->segment(4);
        $id_price_group = $this->uri->segment(5);

        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $d_berlaku, $id_price_group);
    }

    public function serverside_history()
    {
        echo $this->mmaster->serverside_history($this->input->post('id'));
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
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_price_group  = $this->input->post('id_price_group', TRUE);
        $d_berlaku  = date('Y-m-d', strtotime($this->input->post('d_berlaku', TRUE)));
        $id_product  = $this->input->post('id_product', TRUE);
        $v_price = str_replace(",", "", $this->input->post('v_price', TRUE));
        $v_price_counter = str_replace(",", "", $this->input->post('v_price_counter', TRUE));


        $this->db->trans_begin();

        $this->mmaster->insert($id_price_group, $d_berlaku, $id_product, $v_price, $v_price_counter);

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message'  => 'Harga Barang Konsinyasi Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title']);
            $data = array(
                'sukses' => true,
                'message'  => 'Harga Barang Konsinyasi Berhasil Disimpan.'
            );
        }

        echo json_encode($data);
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
            'data'       => $this->mmaster->getData($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformupdate', $data);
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
            if ($this->db->trans_status() === False) {

                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'message'  => 'Status Kelompok Harga Konsinyasi Gagal Diperbarui :('
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                $data = array(
                    'sukses' => true,
                    'message'  => 'Status Kelompok Harga Konsinyasi Berhasil Diperbarui.'
                );
            }
        } else {
            $data = array(
                'sukses' => false,
                'message'  => 'Terjadi Kesalahan, Data Tidak Ditemukan.'
            );
        }

        echo json_encode($data);
    }

    public function getPriceGroup()
    {
        $filter = [];

        $cari = $this->input->get('q');

        $data = $this->mmaster->getPriceGroup($cari);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_name
                );
            }
        }

        echo json_encode($filter);
    }

    public function getPriceGroupUnion()
    {
        $filter = [];

        $cari = $this->input->get('q');

        $data = $this->mmaster->getPriceGroupUnion($cari);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_name
                );
            }
        }

        echo json_encode($filter);
    }

    public function getProduct()
    {
        $filter = [];

        $cari = $this->input->get('q');

        $data = $this->mmaster->getProduct($cari);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_name
                );
            }
        }

        echo json_encode($filter);
    }

    public function export()
    {

        $id_price_group = $this->input->post('id_price_group');

        $cabang = $this->db->get_where('public.company', ['id' => $this->id_company])->row()->name;

        /** Style And Create New Spreedsheet */
        $spreadsheet = new Spreadsheet();
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'size' => 16
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'italic' => false,
                    'size' => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name' => 'Arial',
                    'bold' => false,
                    'italic' => false,
                    'size' => 11
                ],
                'borders' => [
                    'top' => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]
        );

        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'italic' => false,
                    'size' => 11,
                ],
                'borders' => [
                    'top' => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        /** Start Sheet */
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->setShowGridlines(false);
        $sheet = $spreadsheet->getActiveSheet();

        $abjad = range('A', 'Z');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", $cabang)
            ->setCellValue("A2", "Template Harga Konsinyasi")
            ->setCellValue("A3", "");

        $h1 = 1;
        $h2 = 2;
        $h3 = 3;
        $h4 = 4;
        $h5 = 5;
        $header = [
            'No',
            'ID Comp',
            'ID Price',
            'Kode Harga',
            'Nama Harga',
            'Kode Produk',
            'Nama Produk',
            'Tgl. Berlaku',
            'Harga',
            'Harga Counter',
            'Status',
            'Last Update',
        ];

        /* STYLE HEADER */
        $sheet->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h3);
        $sheet->duplicateStyle($sharedStyle3, $abjad[0] . $h4 . ":" . $abjad[count($header) - 1] . $h4);
        $sheet->setAutoFilter($abjad[0] . $h4 . ":" . $abjad[count($header) - 1] . $h4);

        /* SET HEADER */
        for ($i = 0; $i < count($header); $i++) {
            $sheet->setCellValue($abjad[$i] . $h4, $header[$i]);
        }
        $sheet->mergeCells($abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h1);
        $sheet->mergeCells($abjad[0] . $h2 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->mergeCells($abjad[0] . $h3 . ":" . $abjad[count($header) - 1] . $h3);
        $sheet->setTitle('Template Harga Konsinyasi');

        /* SET WIDTH */
        $widths = [5, 5, 5, 15, 20, 12, 50, 12, 12, 12, 10, 40];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /* ISI */
        $j = 5;
        $x = 5;
        $no = 0;
        $query = $this->mmaster->export($id_price_group);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isActive = ($row->f_status === 't');
                $isi = [
                    $no,
                    $row->id_company,
                    $row->id_price_group,
                    $row->i_price,
                    $row->e_price_name,
                    $row->id_product_base,
                    $row->e_product_basename,
                    $row->d_berlaku,
                    $row->v_price,
                    $row->v_price_counter,
                    $isActive,
                    $row->last_update
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $sheet->setCellValue($abjad[$i] . $j, $isi[$i]);
                }
                $j++;
            }
        }
        $y = $j - 1;

        /* STYLE ISI */
        $sheet->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);

        /* ============================
           🔒 PROTECTION & FORMATTING
           ============================ */

        // Aktifkan proteksi sheet
        $protection = $sheet->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');

        // Semua kolom dikunci dulu
        $sheet->getStyle($abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y)
            ->getProtection()
            ->setLocked(Protection::PROTECTION_PROTECTED);

        // Tentukan kolom yang boleh diedit
        $kolom_tanggal = $abjad[7];  // Tgl. Berlaku
        $kolom_harga = $abjad[8];    // Harga
        $kolom_harga_counter = $abjad[9]; // Harga Counter
        $kolom_status = $abjad[10];  // Status

        // Buka proteksi hanya kolom tertentu
        $sheet->getStyle("$kolom_tanggal$x:$kolom_tanggal$y")
            ->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $sheet->getStyle("$kolom_harga$x:$kolom_harga$y")
            ->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $sheet->getStyle("$kolom_harga_counter$x:$kolom_harga_counter$y")
            ->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $sheet->getStyle("$kolom_status$x:$kolom_status$y")
            ->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        /* ============================
           📅 FORMAT & VALIDASI DATA
           ============================ */

        // Format tanggal
        $sheet->getStyle("$kolom_tanggal$x:$kolom_tanggal$y")
            ->getNumberFormat()
            ->setFormatCode('dd-mm-yyyy');

        // Format harga
        $format_rp = 'Rp #,##0';
        $sheet->getStyle("$kolom_harga$x:$kolom_harga$y")
            ->getNumberFormat()->setFormatCode($format_rp);
        $sheet->getStyle("$kolom_harga_counter$x:$kolom_harga_counter$y")
            ->getNumberFormat()->setFormatCode($format_rp);

        // Data validation untuk kolom Status
        $validation = $sheet->getCell("$kolom_status$x")->getDataValidation();
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Input Salah');
        $validation->setError('Gunakan hanya TRUE atau FALSE.');
        $validation->setPromptTitle('Pilih Status');
        $validation->setPrompt('Silakan pilih TRUE atau FALSE.');
        $validation->setFormula1('"TRUE,FALSE"');

        // Terapkan ke seluruh baris status
        for ($r = $x; $r <= $y; $r++) {
            $sheet->getCell("$kolom_status$r")->setDataValidation(clone $validation);
        }

        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setVisible(false);

        /* ============================ 💾 OUTPUT FILE ============================ */
        $nama_file = "Template_HargaKonsinyasi.xls";

        $writer = new Xls($spreadsheet);
        header('Content-Type: application/vnd.ms-excel');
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
        // ---- Upload File ----
        $tmpFilePath = $_FILES['userfile']['tmp_name'];
        $nameFile = $_FILES['userfile']['name'];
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

        // ---- Load Spreadsheet ----
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($uploadFile);
        $sheet = $spreadsheet->getActiveSheet();
        $data = [];

        // baris data mulai dari baris ke-5 (karena 1-4 header)
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        for ($row = 5; $row <= $highestRow; $row++) {
            $id_company = trim($sheet->getCell("B$row")->getValue());
            $id_price_group = trim($sheet->getCell("C$row")->getValue());
            $id_product = trim($sheet->getCell("F$row")->getValue());
            $tglBerlaku = /* trim($sheet->getCell("H$row")->getFormattedValue()) */ date('d-m-Y');
            $harga = trim($sheet->getCell("I$row")->getValue());
            $hargaCounter = trim($sheet->getCell("J$row")->getValue());
            $status = $sheet->getCell("K$row")->getValue();

            // validasi company
            if ($id_company != $this->id_company) {
                continue;
            }

            // skip jika tanggal kosong
            if (empty($tglBerlaku)) {
                continue;
            }

            // validasi format tanggal (harus dd-mm-yyyy)
            $tglObj = \DateTime::createFromFormat('d-m-Y', $tglBerlaku);
            if (!$tglObj) {
                continue; // skip jika format tidak valid
            }

            // ubah ke format yyyy-mm-dd untuk database
            $tglFinal = $tglObj->format('Y-m-d');

            $rowData = [
                'id_company' => $id_company,
                'id_price_group' => $id_price_group,
                'id_product' => $id_product,
                'd_berlaku' => $tglFinal,
                'f_status' => ($status === true || $status === 'TRUE' || $status === 't' || $status === '1') ? 't' : 'f',
                'username' => $this->username,
                'v_price' => $harga,
                'v_price_counter' => $hargaCounter,
            ];

            $data[] = $rowData;
        }

        // ---- Dump hasil parsing dulu ----
        // echo "<pre>";
        // var_dump($data);
        // echo "</pre>";

        if (!empty($data)) {
            $this->mmaster->upload($data);
        }

        unlink($uploadFile);

        echo json_encode([
            'status' => true,
            'message' => 'Upload dan proses data berhasil',
            'total' => count($data)
        ]);
    }
}

/* End of file Cform.php */