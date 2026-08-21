<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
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
    public $i_menu = '210150301';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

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
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    public function gudang()
    {
        $filter = [];
        /* $filter[] = array(
            'id'    => 'null',
            'text'  => 'SEMUA BAGIAN',
        ); */
        $search = str_replace("'", "", $this->input->get('search'));
        $data = $this->mmaster->getbagian($search);
        foreach ($data->result() as $ibagian) {
            $filter[] = array(
                'id'    => $ibagian->i_bagian,
                'text'  => $ibagian->e_bagian_name,
            );
        }
        echo json_encode($filter);
    }

    public function getkategori()
    {
        $filter = [];
        $filter[] = array(
            'id'    => 'null',
            'text'  => 'SEMUA KATEGORI',
        );
        $search = str_replace("'", "", $this->input->get('search'));
        $data = $this->mmaster->getkategori($search);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->i_kode_kelompok,
                'text'  => $row->e_nama_kelompok,
            );
        }
        echo json_encode($filter);
    }

    public function getkategori_old()
    {
        $ibagian = $this->input->post('ibagian');
        $query = $this->mmaster->getkategori();
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->i_kode_kelompok . " >" . $row->e_nama_kelompok . "</option>";
            }
            $kop  = "<option value=\"KTB\">  Semua Kategori Barang  " . $c . "</option>";
            echo json_encode(array(
                'kop'   => $kop
            ));
        } else {
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function getjenis()
    {
        $filter = [];
        $filter[] = array(
            'id'    => 'null',
            'text'  => 'SEMUA SUB KATEGORI',
        );
        $search = str_replace("'", "", $this->input->get('search'));
        $kodekelompok = $this->input->get('ikodekelompok');
        $data = $this->mmaster->getjenis($kodekelompok,$search);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->i_type_code,
                'text'  => $row->e_type_name,
            );
        }
        echo json_encode($filter);
    }

    public function getjenis_old()
    {
        $ikelompok = $this->input->post('ikelompok');
        $ibagian = $this->input->post('ibagian');
        $query = $this->mmaster->getjenis($ikelompok, $ibagian);
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->i_type_code . " >" . $row->e_type_name . "</option>";
            }
            $kop  = "<option value=\"JNB\">  Semua Jenis Barang  " . $c . "</option>";
            echo json_encode(array(
                'kop'   => $kop
            ));
        } else {
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id_company = $this->session->userdata('id_company');
        $ibagian    = $this->input->post("ibagian", true);
        $jnsbarang  = $this->input->post("jnsbarang", true);
        $ikelompok  = $this->input->post("ikelompok", true);

        $awal = DateTime::createFromFormat('d-m-Y', $this->input->post("dfrom", true));
        $akhir   = DateTime::createFromFormat('d-m-Y', $this->input->post("dto", true));

        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bacabagian($ibagian)->row(),
            'dfrom'         => $this->input->post("dfrom", true),
            'dto'           => $this->input->post("dto", true),
            'kategori'      => $this->mmaster->kategoribarang($ikelompok, $id_company)->row(),
            'jenis'         => $this->mmaster->jenisbarang($jnsbarang, $id_company)->row(),
            'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang),
        );
        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function cetak()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id_company = $this->session->userdata('id_company');
        $ibagian    = $this->uri->segment(4);
        $bagian = ($ibagian == 'null') ? '' : $ibagian;
        $jnsbarang  = $this->uri->segment(5);
        $ikelompok  = $this->uri->segment(6);

        $awal = DateTime::createFromFormat('d-m-Y', $this->uri->segment(7));
        $akhir   = DateTime::createFromFormat('d-m-Y', $this->uri->segment(8));

        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bacabagian($ibagian)->row(),
            'i_bagian'      => $bagian,
            'dfrom'         => $this->uri->segment(7),
            'dto'           => $this->uri->segment(8),
            'kategori'      => $this->mmaster->kategoribarang($ikelompok, $id_company)->row(),
            'jenis'         => $this->mmaster->jenisbarang($jnsbarang, $id_company)->row(),
            'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $bagian, $ikelompok, $jnsbarang),
        );
        $this->Logger->write('Membuka Menu Cetak ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    /** import */
    public function download_template()
    {
        ini_set('memory_limit', -1);
        $i_bagian = $this->uri->segment(4);
        $e_mutasi_periode = $this->uri->segment(5);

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

        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('A', 'H') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $validation = $spreadsheet->getActiveSheet()->getCell("H1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(0);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Panel')
            ->setCellValue('C1', 'Kode')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')            
            ->setCellValue('G1', 'Bagian')
            ->setCellValue('H1', 'Kode Material')
            ->setCellValue('I1', 'Quantity');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product($this->id_company);        
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_panel_item)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_name)
                ->setCellValue("G$row", $_row->bagian)
                ->setCellValue("H$row", $_row->i_material)
                ->setCellValue("I$row", "");

            $spreadsheet->getActiveSheet()
                        ->duplicateStyle($sharedStyle, "A$row:I$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("I2:I$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("I2:I$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_import_mutasi_stok_pengesetan.xlsx";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function upload_template()
    {
        ini_set('memory_limit', '1024M');

        $i_bagian = $this->input->post('i_bagian');
        $e_mutasi_periode = $this->input->post('e_mutasi_periode');
        $e_mutasi_periode = str_replace("-", "", $e_mutasi_periode);

        $config = array(
            'upload_path'   => "./import/fcproduksi/",
            'allowed_types' => "xls|xlsx",
            'file_name'     => "UPLOAD_FILE_MUTASI_STOK.xlsx",
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("file")) {
            echo $this->upload->display_errors();
            return;
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('A');

        $dataUpload = [];
        for ($n = 2; $n <= $hrow; $n++) {
            $id_panel = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
            $i_product_base = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue());
            $n_saldo_awal = $spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue();
            if ($n_saldo_awal == '' or $n_saldo_awal == null) {
                continue;
            }

            $item = [
                'id_panel' => $id_panel,
                'i_product_base' => $i_product_base,
                'n_saldo_awal' => $n_saldo_awal
            ];

            $dataUpload[] = $item;
        }

        if (!empty($dataUpload)) {
            $this->db->trans_begin();
            $this->mmaster->upload_template($dataUpload, $this->id_company, $i_bagian, $e_mutasi_periode);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Mutasi Stok Pengesettan, Company:' . $this->id_company . ', Bagian:' . $i_bagian, ', periode:', $e_mutasi_periode);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
            }
        }

        echo json_encode($response);
    }


}
/* End of file Cform.php */
