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
    public $i_menu = '2010810';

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
        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->load->model($this->global['folder'] . '/mmaster');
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
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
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

    public function statuschange()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $i_status = $this->input->post('i_status', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->statuschange($id, $i_status);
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
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            'i_group'       => $this->mmaster->get_group(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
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

        $i_kode_group_bayar = $this->input->post('i_kode_group_bayar', TRUE);
        $e_kode_group_bayar_name = $this->input->post('e_kode_group_bayar_name', TRUE);

        $data = [
            'sukses' => false,
            'kode' => $i_kode_group_bayar,
        ];

        $is_valid = $this->mmaster->insert_validate($this->id_company, $i_kode_group_bayar, $e_kode_group_bayar_name);
        if (!$is_valid) {
            return $this->load->view('pesan2', $data);
        }

        $this->db->trans_begin();

        $this->mmaster->insert($this->id_company, $i_kode_group_bayar, $e_kode_group_bayar_name);
        $id = $this->db->insert_id();

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_kode_group_bayar);

            $data = array(
                'sukses'    => true,
                'kode'      => $i_kode_group_bayar,
                'id'        => $id,
            );
        }

        $this->load->view('pesan2', $data);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'data'          => $this->mmaster->get_data($id)->row(),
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

        $id = $this->input->post('id', TRUE);
        $i_kode_group_bayar = $this->input->post('i_kode_group_bayar', TRUE);
        $e_kode_group_bayar_name = $this->input->post('e_kode_group_bayar_name', TRUE);

        $data = [
            'sukses' => false,
            'kode' => $i_kode_group_bayar,
        ];

        $is_valid = $this->mmaster->update_validate($id, $this->id_company, $i_kode_group_bayar, $e_kode_group_bayar_name);
        if (!$is_valid) {
            return $this->load->view('pesan2', $data);
        }

        $this->db->trans_begin();

        $this->mmaster->update($id, $this->id_company, $i_kode_group_bayar, $e_kode_group_bayar_name);

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_kode_group_bayar);

            $data = array(
                'sukses'    => true,
                'kode'      => $i_kode_group_bayar,
                'id'        => $id,
            );
        }

        $this->load->view('pesan2', $data);
    }

    public function view()
    {

        $id             = $this->uri->segment(4);
        $iarea          = $this->uri->segment(5);
        $icustomergroup = $this->uri->segment(6);
        $ilevelcompany  = $this->uri->segment(7);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'data'          => $this->mmaster->get_data($id)->row(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            'customergroup' => $this->mmaster->get_group(),
            'kepalapusat'   => $this->mmaster->getpusat($icustomergroup, $ilevelcompany)->result()
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function export()
    {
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
            ->setCellValue("A2", "Template Group Bayar")
            ->setCellValue("A3", "");

        $h1 = 1;
        $h2 = 2;
        $h3 = 3;
        $h4 = 4;
        $h5 = 5;
        $h6 = 6;
        $h7 = 7;

        $header = [
            'No',
            'Kode',
            'Nama Group Bayar'
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h3", "Keterangan: Baris berwarna KUNING adalah contoh pengisian, Lanjukan Pengisian Data Dibaris Kedua dst.");
        $sheet->mergeCells("A$h3:" . $abjad[count($header) - 1] . $h3);
        $sheet->getStyle("A$h3")->getFont()->setItalic(true);
        $sheet->getStyle("A$h3")->getFont()->setSize(9);

        $sheet->setCellValue("A$h4", "Informasi: Standar Kode terdiri dari 5 (lima) kombinasi huruf dan angka (Susunan huruf dapat diambil dari singkatan Nama)");
        $sheet->mergeCells("A$h4:" . $abjad[count($header) - 1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(9);

        $sheet->setCellValue("A$h5", "Susunan angka dapat dikombinasikan antara angka 0 (nol) dengan nomor urutan terakhir pada kode sebelumnya.");
        $sheet->mergeCells("A$h5:" . $abjad[count($header) - 1] . $h5);
        $sheet->getStyle("A$h5")->getFont()->setItalic(true);
        $sheet->getStyle("A$h5")->getFont()->setSize(9);

        /* STYLE HEADER */
        $sheet->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->duplicateStyle($sharedStyle3, $abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7);
        $sheet->getStyle($abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FF92D050');

        /* SET HEADER */
        for ($i = 0; $i < count($header); $i++) {
            $sheet->setCellValue($abjad[$i] . $h7, $header[$i]);
        }
        $sheet->mergeCells($abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h1);
        $sheet->mergeCells($abjad[0] . $h2 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->setTitle('Template Group Bayar');

        /* SET WIDTH */
        $widths = [5, 15, 60];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /* CONTOH */
        $x = 8;
        $y = 48; // BATAS BARIS YANG DI SIAPKAN UNTUK DI ISI USER

        $contoh = [
            1,
            'BYR01',
            'Group Bayar 1 (Contoh)'
        ];

        foreach ($contoh as $i => $val) {
            $sheet->setCellValue($abjad[$i] . $x, $val);
        }

        /* STYLE ISI */
        $sheet->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);

        /** CONTOH WARNA KUNING */
        $sheet->getStyle($abjad[0] . $x . ":" . $abjad[count($header) - 1] . $x)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        /** FORMAT DI UBAH TEXT */
        $sheet->getStyle("$abjad[1]$x:$abjad[3]$y")
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

        $spreadsheet->setActiveSheetIndex(0);

        $nama_file = "Template_GroupBayar.xls";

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

        for ($row = 9; $row <= $highestRow; $row++) {

            $f_valid = 't';

            $i_kode_group_bayar    = trim($sheet->getCell("B$row")->getValue());
            $e_kode_group_bayar    = trim($sheet->getCell("C$row")->getValue());

            if ($i_kode_group_bayar == '' && $e_kode_group_bayar == '') continue;

            /* ================= CHECK DUPLIKAT ================= */

            if ($i_kode_group_bayar != '') {

                $check = $this->db->query("
                    select 1
                    from tm_group_bayar
                    where i_kode_group_bayar = ?
                    and id_company = ?
                ", [$i_kode_group_bayar, $this->id_company]);

                if ($check->num_rows() > 0) {
                    $f_valid = 'f';
                }
            } else {
                $f_valid = 'f';
            }

            if ($e_kode_group_bayar != '') {
                $check = $this->db->query("
                    select 1
                    from tm_group_bayar
                    where e_kode_group_bayar_name = ?
                    and id_company = ?
                ", [$e_kode_group_bayar, $this->id_company]);

                if ($check->num_rows() > 0) {
                    $f_valid = 'f';
                }
            } else {
                $f_valid = 'f';
            }

            /* ================= SIMPAN KE ARRAY ================= */

            $data[] = [
                'row'                   => $row,
                'i_kode_group_bayar'    => $i_kode_group_bayar,
                'e_kode_group_bayar'    => $e_kode_group_bayar,
                'f_valid'               => $f_valid
            ];
        }

        $viewdata = [
            'folder'        => $this->global['folder'],
            'title'         => 'Review Import',
            'title_list'    => 'List ' . $this->global['title'],
            'rows'          => $data
        ];

        if (file_exists($uploadFile)) {
            unlink($uploadFile);
        }

        echo $this->load->view(
            $this->global['folder'] . '/vformreviewexport',
            $viewdata,
            true
        );
    }

    public function actUpload()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $f_valid            = $this->input->post('f_valid');
        $i_kode_group_bayar = $this->input->post('i_kode_group_bayar');
        $e_kode_group_bayar = $this->input->post('e_kode_group_bayar');

        $this->db->trans_begin();

        foreach ($i_kode_group_bayar as $i => $kode) {

            if ($f_valid[$i] != 't') continue;

            $insert = [
                'i_kode_group_bayar'        => $kode,
                'e_kode_group_bayar_name'   => $e_kode_group_bayar[$i],
                'id_company'                => $this->id_company
            ];
            $this->db->insert('tm_group_bayar', $insert);
        }

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Group Bayar Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Group Bayar Berhasil Disimpan.'
            );
        }

        echo json_encode($data);
    }
}
/* End of file Cform.php */