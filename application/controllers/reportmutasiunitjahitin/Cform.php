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
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '210150401';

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
        // $filter[] = array(
        //     'id'    => 'null',
        //     'name' => '',
        //     'text'  => 'SEMUA UNIT JAHIT',
        // );
        $search = str_replace("'", "", $this->input->get('search'));
        $data = $this->mmaster->getbagian($search);
        // $data = $this->mmaster->getbagian();

        /** option semua bagian pada company */
        $data_company = $this->mmaster->getbagian('', $group_company=true);
        foreach ($data_company->result() as $company) {
            
            $filter[] = array(
                'id'    => $company->id_company . '-0' ,
                'text'  => "SEMUA BAGIAN",
                'name' => $company->name,
            );
        }

        /** option masing-masing bagian per company */
        foreach ($data->result() as $ibagian) {
            $filter[] = array(
                'id'    => $ibagian->id_company . '-' . $ibagian->i_bagian,
                'text'  => $ibagian->e_bagian_name,
                'name' => $ibagian->name,
            );
        }       

        echo json_encode($filter);
    }

    public function gudang_import()
    {
        $filter = [];
        $search = str_replace("'", "", $this->input->get('search'));
        $data = $this->mmaster->getbagian($search);
        /** option masing-masing bagian per company */
        foreach ($data->result() as $ibagian) {
            $filter[] = array(
                'id'    => $ibagian->id_company . '-' . $ibagian->i_bagian,
                'text'  => $ibagian->e_bagian_name,
                'name' => $ibagian->name,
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

    public function get_product()
    {
        $filter = [];
        $filter[] = array(
            'id'    => 'null',
            'text'  => 'SEMUA BARANG',
        );
        $search = str_replace("'", "", $this->input->get('search'));
        $i_kategori = $this->input->get('kategori');
        $i_sub_kategori = $this->input->get('sub_kategori');
        $data = $this->mmaster->get_product($i_kategori, $i_sub_kategori, $search);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => $row->i_product . ' - ' . $row->e_product_name,
            );
        }
        echo json_encode($filter);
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
            'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang)->result(),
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
        // $id_company = $this->session->userdata('id_company');
        
        // $bagian = ($ibagian == 'null') ? '' : $ibagian;
        $bagian = $this->uri->segment(4);
        $array_bagian = explode('-', $bagian);
        $id_company = $array_bagian[0];
        $ibagian = ($array_bagian[1] == '0' ? '' : $array_bagian[1]);

        $jnsbarang  = $this->uri->segment(5);
        $ikelompok  = $this->uri->segment(6);
        $i_product  = $this->uri->segment(9);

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
            'bagian'        => $this->mmaster->bacabagian($ibagian, $id_company)->row(),
            'i_bagian'      => $ibagian,
            'dfrom'         => $this->uri->segment(7),
            'dto'           => $this->uri->segment(8),
            'kategori'      => $this->mmaster->kategoribarang($ikelompok, $id_company)->row(),
            'jenis'         => $this->mmaster->jenisbarang($jnsbarang, $id_company)->row(),
            'data'          => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang, $i_product),
            // 'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $bagian, $ikelompok, $jnsbarang)->result(),
        );
        $this->Logger->write('Membuka Menu Cetak ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function tujuan_by_bagian()
    {
        $filter = [];
        
        $q = $this->input->get('q');
        $ibagian = $this->input->get('ibagian');
        
        if ($ibagian != null) {
            $data = $this->mmaster->tujuan_by_bagian($ibagian, $q);
            foreach($data->result() as $bagian){       
                $filter[] = array(
                    'id'    => "$bagian->id_company|$bagian->i_bagian",
                    'text'  => $bagian->e_bagian_name,
                    'name'  => $bagian->name,
                );    
            }              
        }

        echo json_encode($filter);
    }

    /** import */
    public function download_template()
    {
        $company_bagian = $this->uri->segment(4);
        $company_bagian = explode("-", $company_bagian);
        $id_company = $company_bagian[0];
        $i_bagian = $company_bagian[1];
        $e_mutasi_periode = $this->uri->segment(5);

        /** override id_company */
        $id_company= $this->session->userdata('id_company');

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

        $validation = $spreadsheet->getActiveSheet()->getCell("F1")->getDataValidation();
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
            ->setCellValue('B1', 'ID Barang')
            ->setCellValue('C1', 'KODE')
            ->setCellValue('D1', 'Nama Barang')
            ->setCellValue('E1', 'Warna')
            ->setCellValue('F1', 'Size')
            ->setCellValue('G1', 'Quantity')
            ->setCellValue('H1', 'Perbaikan');

        $index = 1;
        $row = 2;

        $query = $this->mmaster->get_list_product($id_company);        
        foreach ($query->result() as $_row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $_row->id_product_wip)
                ->setCellValue("C$row", $_row->i_product_base)
                ->setCellValue("D$row", $_row->e_product_basename)
                ->setCellValue("E$row", $_row->e_color_name)
                ->setCellValue("F$row", $_row->e_size_remark)
                ->setCellValue("G$row", "")
                ->setCellValue("H$row", "");

            $spreadsheet->getActiveSheet()
                        ->duplicateStyle($sharedStyle, "A$row:H$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("G2:H$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("G2:H$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $writer = new Xls($spreadsheet);
        $nama_file = "Template_import_mutasi_stok_jahit.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function upload_template()
    {
        $company_bagian = $this->input->post('i_bagian');
        $company_bagian = explode("-", $company_bagian);
        $id_company = $company_bagian[0];
        $i_bagian = $company_bagian[1];

        $e_mutasi_periode = $this->input->post('e_mutasi_periode');
        $e_mutasi_periode = str_replace("-", "", $e_mutasi_periode);

        $config = array(
            'upload_path'   => "./import/fcproduksi/",
            'allowed_types' => "xls",
            'file_name'     => "UPLOAD_FILE_MUTASI_STOK.xls",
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
            $id_product = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
            $i_product_base = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue());
            $n_saldo_awal = $spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue();
            $n_saldo_awal_repair = $spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue();
            
            if ((int) $n_saldo_awal <= 0) {
                $n_saldo_awal = 0;
            }

            if ((int) $n_saldo_awal_repair <= 0) {
                $n_saldo_awal_repair = 0;
            }

            if ($n_saldo_awal == 0 and $n_saldo_awal_repair == 0) {
                continue;
            }

            $item = [
                'id_product' => $id_product,
                'i_product_base' => $i_product_base,
                'n_saldo_awal' => $n_saldo_awal,
                'n_saldo_awal_repair' => $n_saldo_awal_repair,
            ];

            $dataUpload[] = $item;
        }

        if (!empty($dataUpload)) {
            $this->db->trans_begin();
            $this->mmaster->upload_template($dataUpload, $id_company, $i_bagian, $e_mutasi_periode);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Mutasi Stok Jahit, Company:' . $id_company . ', Bagian:' . $i_bagian, ', periode:', $e_mutasi_periode);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
            }
        }

        echo json_encode($response);
    }


}
/* End of file Cform.php */