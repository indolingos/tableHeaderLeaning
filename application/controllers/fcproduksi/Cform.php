<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
/* use PhpOffice\PhpSpreadsheet\Style\Fill; */
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment; */
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2090701';

    public $LIST_KATEGORI_PRODUKSI = [
        1 => 'Reguler',
        2 => 'New',
        3 => 'STP'
    ];

    private $E_TYPE_CODE = 'PPIC';
    public $I_TYPE_CODE;

    public function __construct()
    {
        parent::__construct();
        cek_session();
        require_once("php/fungsi.php");

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;
        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];


        $this->load->model($this->global['folder'] . '/mmaster');

        $this->set_i_type_code();
    }

    public function index()
    {

        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-01-' . date('Y');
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
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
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

    public function index2()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => "List " . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'list_kategori_produksi' => $this->LIST_KATEGORI_PRODUKSI,
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    public function overbudget()
    {
        $dfrom = $this->uri->segment(4);
        $dto = $this->uri->segment(5);        

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'].' Over Budget',
            'title_list'    => "List " . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'list_kategori' => $this->LIST_KATEGORI_PRODUKSI, //
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vforminput_overbudget', $data);
    }

    public function load()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->input->post('ibagian', TRUE);
        $periode = $this->input->post('periode', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $e_remark = encrypt_url($e_remark);
        $filename = $this->id_company."_FC_Produksi_" . $ibagian . $periode . ".xlsx";

        $config = array(
            'upload_path'   => "./import/fcproduksi/",
            'allowed_types' => "xlsx",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            $data = array('upload_data' => $this->upload->data());
            $this->Logger->write('Upload File Forecast Produksi ' . $ibagian . ' Periode : ' . $periode);

            $param =  array(
                'ibagian'   => $ibagian,
                'periode'     => $periode,
                'e_remark' => $e_remark,
                'status'    => 'berhasil'
            );
            echo json_encode($param);
        } else {
            $param =  array(
                'status' => 'gagal'
            );
            echo json_encode($param);
        }
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }        

        $id_company = $this->session->userdata('id_company');
        $ibagian = $this->input->post("ibagian", true);
        $periode = $this->input->post("periode", true);
        $periode = str_replace('-', '', $periode);
        $dfrom = $this->input->post("dfrom", true);
        $dto = $this->input->post("dto", true);
        $e_remark = $this->input->post("e_remark", true);

        $ibagian    = $this->input->post("ibagian", true);
        $tahun      = $this->input->post("tahun", true);
        $bulan      = $this->input->post("bulan", true);
        $dfrom      = $this->input->post("dfrom", true);
        $dto        = $this->input->post("dto", true);
        $id         = $this->input->post("id", true);

        if ($ibagian == "") $ibagian = $this->uri->segment(4);
        if ($tahun == "") $tahun = $this->uri->segment(5);
        if ($bulan == "") $bulan = $this->uri->segment(6);


        if ($dfrom == "") $dfrom = $this->uri->segment(7);
        if ($dto == "") $dto = $this->uri->segment(8);

        if ($id == "") $id = $this->uri->segment(9);

        // var_dump($ibagian, $tahun, $bulan, $dfrom, $dto, $id);
        // die();

        
        /** kondisi immanuel check bagian apakah termasuk fashion / toys 
         *  kondisi KKN check bagian apakah termasuk omiland / ottieland
         */
        if ($id_company == '9' or $id_company == '12') {
            $data_header = $this->mmaster->dataheader($id_company, $periode, $ibagian)->row();
            $data_detail = $this->mmaster->datadetail($id_company, $periode, $id=null, $ibagian)->result_array();
        }else{
            $data_header = $this->mmaster->dataheader($this->company, $periode)->row();
            $data_detail = $this->mmaster->datadetail($this->company, $periode, $id=null)->result_array();
        }
        
        // $data_detail = $this->mmaster->datadetail_ref($this->company, $periode, $id, $id_referensi)->result_array();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Input " . $this->global['title'],
            'title_list'    => "List " . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'periode' => $periode,
            'bagian'        => $this->mmaster->get_bagian($ibagian, $id_company)->row(),
            'head'          => $data_header,
            'datadetail'    => $data_detail,
            'e_remark' => $e_remark
        );
        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    public function export_template()
    {
        $data = check_role($this->i_menu, 6);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->uri->segment(4);
        $periode = $this->uri->segment(5);
        $periode = str_replace('-', '', $periode);
        $dfrom = $this->uri->segment(6);
        $dto = $this->uri->segment(7);
        $id = $this->uri->segment(8);

        // $query = $this->mmaster->datadetail($this->company, $periode, $id);
        $query = $this->mmaster->datadetail($this->company, $periode, $id, $ibagian);

        if ($query) {

            $spreadsheet = new Spreadsheet;
            $sharedStyle1 = new Style();
            $sharedStyle2 = new Style();
            $sharedStyle3 = new Style();
            $conditional3 = new Conditional();
            $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
                [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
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
            foreach (range('A', 'V') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }
            $validation = $spreadsheet->getActiveSheet()->getCell("W1")->getDataValidation();
            $validation->setType(DataValidation::TYPE_WHOLE);
            $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setErrorTitle('Input error');
            $validation->setError('Input is not allowed!');
            $validation->setPromptTitle('Allowed input');
            $validation->setPrompt("Only Number Value allowed");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Forcast Periode : ' . $periode);
            $spreadsheet->getActiveSheet()->setTitle('FC' . $periode);
            $spreadsheet->getActiveSheet()->mergeCells("A1:W1");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A2', 'No')
                ->setCellValue('B2', 'ID PRODUK')
                ->setCellValue('C2', 'Kode Barang')
                ->setCellValue('D2', 'Nama Barang')
                ->setCellValue('E2', 'Warna')
                ->setCellValue('F2', 'Size')
                ->setCellValue('G2', 'Kategori Penjualan')
                ->setCellValue('H2', 'Sub Kategori')
                ->setCellValue('I2', 'Brand')
                ->setCellValue('J2', 'Series')
                ->setCellValue('K2', 'FC Bulan Berjalan')
                ->setCellValue('L2', 'DO Bulan Berjalan')
                ->setCellValue('M2', 'FC Distributor')
                ->setCellValue('N2', 'FC Bulan Selanjutnya')
                ->setCellValue('O2', 'Stok Jadi')
                ->setCellValue('P2', 'Stok WIP')
                ->setCellValue('Q2', 'Stok Jahit')
                ->setCellValue('R2', 'Stok Pengadaan')
                ->setCellValue('S2', 'Stok Packing')
                ->setCellValue('T2', 'Sisa FC Produksi Bulan Berjalan')
                ->setCellValue('U2', 'Jumlah FC Produksi Perhitungkan')
                ->setCellValue('V2', 'Up Qty')
                ->setCellValue('W2', 'Jumlah FC Produksi yang di Budgeting')
                ->setCellValue('X2', 'Keterangan');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A2:V2');

            $kolom = 3;
            $nomor = 1;
            foreach ($query->result() as $row) {

                $n_fc_berjalan_sisa = @$row->n_dibudgetkan - $row->n_keluar_pengadaan;
                $n_fc_berjalan_sisa = ($n_fc_berjalan_sisa >= 0) ? $n_fc_berjalan_sisa : 0;

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $nomor)
                    ->setCellValue('B' . $kolom, $row->id_product_base)
                    ->setCellValue('C' . $kolom, removeEmoji($row->i_product_base))
                    ->setCellValue('D' . $kolom, removeEmoji($row->e_product_basename))
                    ->setCellValue('E' . $kolom, removeEmoji($row->e_color_name))
                    ->setCellValue('F' . $kolom, removeEmoji($row->e_size_remark))
                    ->setCellValue('G' . $kolom, removeEmoji($row->kategori))
                    ->setCellValue('H' . $kolom, removeEmoji($row->sub_kategori))
                    ->setCellValue('I' . $kolom, removeEmoji($row->brand))
                    ->setCellValue('J' . $kolom, removeEmoji($row->style))
                    ->setCellValue('K' . $kolom, $row->n_fc_berjalan)
                    ->setCellValue('L' . $kolom, $row->qty_do)
                    ->setCellValue('M' . $kolom, $row->n_quantity_fc)
                    ->setCellValue('N' . $kolom, $row->n_fc_next)
                    ->setCellValue('O' . $kolom, $row->n_quantity_stock)
                    ->setCellValue('P' . $kolom, $row->n_quantity_wip)
                    ->setCellValue('Q' . $kolom, $row->n_quantity_unitjahit)
                    ->setCellValue('R' . $kolom, $row->n_quantity_pengadaan)
                    ->setCellValue('S' . $kolom, $row->n_packing)
                    ->setCellValue('T' . $kolom, $n_fc_berjalan_sisa);


                    /** ->setCellValue('T' . $kolom, $row->n_quantity) */
                $formula_perhitungkan = "MAX(K$kolom,L$kolom)+M$kolom+N$kolom-MAX(O$kolom,0)-MAX(P$kolom,0)-MAX(Q$kolom,0)-MAX(R$kolom,0)-MAX(S$kolom,0)-MAX(T$kolom,0)";
                $formula_perhitungkan = "MAX($formula_perhitungkan, 0)";
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellvalue('U' . $kolom, "=$formula_perhitungkan")
                    ->setCellValue('V' . $kolom, 0)
                    ->setCellValue('W' . $kolom, "=SUM(U$kolom,V$kolom)")
                    ->setCellValue('X' . $kolom, $row->e_remark);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':X' . $kolom);

                $kolom++;
                $nomor++;
            }
            $x = 3;
            $y = $kolom - 1;

            $spreadsheet->getActiveSheet()->setDataValidation("T$x:T$y", $validation);
            $spreadsheet->getActiveSheet()->setDataValidation("V$x:V$y", $validation);
            $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
            $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            $spreadsheet->getActiveSheet()->getStyle("T$x:T$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $spreadsheet->getActiveSheet()->getStyle("V$x:V$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $spreadsheet->getActiveSheet()->getStyle("X$x:X$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

            $writer = new Xlsx($spreadsheet);
            $nama_file = "FC_Produksi_" . $periode . ".xlsx";
            // header('Content-Type: application/vnd.ms-excel');
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename=' . $nama_file . '');
            header('Cache-Control: max-age=0');
            ob_end_clean();
            ob_start();
            $writer->save('php://output');
        }
    }


    public function edit()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom      = $this->input->post("dfrom", true);
        $dto        = $this->input->post("dto", true);
        $id         = $this->input->post("id", true);


        if ($dfrom == "") $dfrom = $this->uri->segment(4);
        if ($dto == "") $dto = $this->uri->segment(5);

        if ($id == "") $id = $this->uri->segment(6);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Update " . $this->global['title'],
            'title_list'    => "List " . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'head'          => $this->mmaster->dataheader_edit($id)->row(),
            'datadetail'    => $this->mmaster->datadetail_edit($id)->result_array(),
        );
        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    /*----------  CARI BARANG  ----------*/

    public function product()
    {
        $filter = [];
        if ($this->input->get('q') != '') {

            // $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')));
            $this->load->model('M_Custom');
            $data = $this->M_Custom->get_list_product($this->input->get('q'));

            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id'        => $row->id,
                        'text'      => $row->i_product_base . ' - ' . $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_remark
                    );
                }
            } else {
                $filter[] = array(
                    'id'        => null,
                    'text'      => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id'        => null,
                'text'      => "Cari Berdasarkan Nama / Kode Barang!"
            );
        }
        echo json_encode($filter);
    }

    public function classproduct()
    {
        $idproduct = $this->input->post('idproduct');
        $query = $this->mmaster->getclassproduct($idproduct);
        if ($query->num_rows() > 0) {
            $c  = "";
            $eclass = $query->result();
            foreach ($eclass as $row) {
                $eclassname  = $row->kategori;
            }
            echo json_encode(array(
                'eclassname'    => $eclassname
            ));
        }
    }

    public function loadview()
    {
        $periode = $this->uri->segment(4);
        $ibagian = $this->uri->segment(5);        
        $dfrom = $this->uri->segment(6);
        $dto = $this->uri->segment(7);
        $filename = $this->id_company."_FC_Produksi_" . $ibagian . $periode . ".xlsx";
        $periode = str_replace('-', '', $periode);

        $inputFileName = './import/fcproduksi/' . $filename;
        $spreadsheet   = IOFactory::load($inputFileName);
        $worksheet     = $spreadsheet->getActiveSheet();
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('B');
        $totalqty = 0;
        $id = 0;
        $aray = array();
        for ($n = 3; $n <= $hrow; $n++) {
            $idproduct = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
            $qty  = $spreadsheet->getActiveSheet()->getCell('V' . $n)->getValue();
            $n_fc_sisa_produksi_bln_berjalan = $spreadsheet->getActiveSheet()->getCell('T'. $n)->getValue();
            
            $cek_produk = $this->mmaster->cek_produk($idproduct);
            if ($cek_produk->num_rows() > 0) {
                $data = array(
                    'id_product_base'  => $idproduct,
                    'n_persen_up'      => $qty,
                    'n_sisa_fc_produksi_bln_berjalan' => $n_fc_sisa_produksi_bln_berjalan,
                    'id_company' => $this->company,
                    'i_bagian' => $ibagian
                );
                $this->db->insert("tm_forecast_produksi_item_tmp", $data);
            }

        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Input " . $this->global['title'],
            'title_list'    => "List " . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'periode' => $periode,
            'bagian'        => $this->mmaster->get_bagian($ibagian, $this->company)->row(),
            'head'          => $this->mmaster->dataheader($this->company, $periode)->row(),
            'datadetail'    => $this->mmaster->datadetail($this->company, $periode, $id, $ibagian)->result_array(),
        );
        $this->db->query("delete from tm_forecast_produksi_item_tmp where id_company = $this->company AND i_bagian= '$ibagian'",FALSE);
        $this->Logger->write('Membuka Menu Upload ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    public function barang() {
        $filter = [];
        $data = $this->mmaster->barang(str_replace("'","",$this->input->get('q')),$this->input->get('ibagian'), $this->input->get('ddocument') );
        if ($data->num_rows()>0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_product_wip.' - '.$row->e_product_wipname.' ('.$row->e_color_name.') ' . $row->e_remark
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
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

        $id         = $this->input->post('id', TRUE);
        $ibagian    = $this->input->post('ibagian', TRUE);
        $periode     = $this->input->post('periode', TRUE);
        $periode     = str_replace('-', '', $periode);
        $eremarkh   = $this->input->post('e_remark', TRUE);
        $f_over_budget = $this->input->post('f_over_budget', TRUE);
        $f_over_budget = ($f_over_budget=='t') ? 't' : 'f' ;
        $i_kategori_produksi = $this->input->post('i_kategori_produksi', TRUE);
        $_id_referensi = $this->input->post('_id_referensi', TRUE);
        $id_referensi = '{}';
        if($_id_referensi != null) {
            $id_referensi = '{' . join(",", $_id_referensi) . '}';
        }
        $idcompany  = $this->company;
        $thbl       = substr($periode, 2, 4);
        $jml        = $this->input->post('jml', FALSE);
        // $query = $this->db->query("SELECT periode FROM tm_forecast_produksi WHERE periode = '$periode' AND f_over_budget = 'f' AND id_company = '$this->id_company' AND i_status IN ('1', '2', '3', '6')", FALSE);

        $query = $this->mmaster->checkfcproduksi($periode, $idcompany, $ibagian);

        // $xperiode = '"' . $periode . '"';
        if ($query->num_rows() > 0 && $f_over_budget == 'f') {
            echo '<script>
            swal({
                title: "Peringatan!",
                text: "Dokumen FC Produksi Periode tersebut sedang dalam proses" ,
                type: "warning",
                showConfirmButton: false,
                timer: 2500
            });      
            </script>';
        } else {
            $this->db->trans_begin();
            // if($istatus == '4' || $istatus == '3' || $istatus == '9'){
            //     $this->mmaster->changestatus($id, 1);
            // }
            // if ($id == "" || $id == NULL)
            $id = $this->mmaster->runningid();
            $idocument = $this->mmaster->runningnumber($thbl, $periode, $ibagian);
            if($i_kategori_produksi != null) {
                $values = "('$id', '$idcompany', '$ibagian', '$periode', '$eremarkh', '$idocument','$f_over_budget', $i_kategori_produksi, '$id_referensi')";
            } else {
                $values = "('$id', '$idcompany', '$ibagian', '$periode', '$eremarkh', '$idocument','$f_over_budget', null, '$id_referensi')";
            }
            $this->mmaster->simpan($values);
            $this->mmaster->hapusdetail($idcompany, $id);
            $cte_values = 'VALUES ';
            for ($i = 1; $i <= $jml; $i++) {
                $idproduct  = $this->input->post('idproduct' . $i, TRUE);
                $id_forecast  = "{".$this->input->post('id_forecast' . $i, TRUE)."}";
                $persen_up = str_replace(",", "", $this->input->post('persen_up' . $i, TRUE));
                $persen_up = ($persen_up=='') ? '0' : $persen_up ;
                $qty = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                $qty = ($qty=='') ? '0' : $qty ;
                $qty_fc = str_replace(",", "", $this->input->post('nquantity_fc' . $i));
                $qty_fc = ($qty_fc=='') ? '0' : $qty_fc ;
                $qty_stock = str_replace(",", "", $this->input->post('nquantity_stock' . $i));
                $qty_stock = ($qty_stock=='') ? '0' : $qty_stock ;
                $n_fc_berjalan = str_replace(",", "", $this->input->post('n_fc_berjalan' . $i));
                $n_fc_berjalan = ($n_fc_berjalan=='') ? '0' : $n_fc_berjalan ;
                $n_fc_berjalan_sisa = str_replace(",", "", $this->input->post('n_fc_berjalan_sisa' . $i));
                $n_fc_berjalan_sisa = ($n_fc_berjalan_sisa=='') ? '0' : $n_fc_berjalan_sisa ;
                $estimasi = str_replace(",", "", $this->input->post('estimasi' . $i));
                $estimasi = ($estimasi=='') ? '0' : $estimasi ;
                $n_fc_next = str_replace(",", "", $this->input->post('n_fc_next' . $i));
                $n_fc_next = ($n_fc_next=='') ? '0' : $n_fc_next ;
                $nquantity_stock_wip  = str_replace(",", "", $this->input->post('nquantity_stock_wip' . $i));
                $nquantity_stock_wip = ($nquantity_stock_wip=='') ? '0' : $nquantity_stock_wip ;
                $nquantity_stock_jahit  = str_replace(",", "", $this->input->post('nquantity_stock_jahit' . $i));
                $nquantity_stock_jahit = ($nquantity_stock_jahit=='') ? '0' : $nquantity_stock_jahit ;
                $nquantity_stock_pengadaan  = str_replace(",", "", $this->input->post('nquantity_stock_pengadaan' . $i));
                $nquantity_stock_pengadaan = ($nquantity_stock_pengadaan=='') ? '0' : $nquantity_stock_pengadaan ;
                $nquantity_stock_packing  = str_replace(",", "", $this->input->post('nquantity_stock_packing' . $i));
                $nquantity_stock_packing = ($nquantity_stock_packing=='') ? '0' : $nquantity_stock_packing ;
                $nquantity_tmp  = str_replace(",", "", $this->input->post('nquantity_tmp' . $i));
                $nquantity_tmp = ($nquantity_tmp=='') ? '0' : $nquantity_tmp ;

                $eremark    = $this->input->post('eremark' . $i, TRUE);
                if (($idproduct != null || $idproduct != '')) {
                    if($qty > 0) {
                        $cte_values .= "($idcompany, $id, $idproduct, $persen_up, $qty, $qty, $qty_fc, $qty_stock, '$eremark', $nquantity_stock_wip, $nquantity_stock_jahit, $nquantity_stock_pengadaan, $nquantity_stock_packing, $estimasi, $n_fc_berjalan, $n_fc_berjalan_sisa, $n_fc_next, '$id_forecast', '$f_over_budget'), ";
                    }
                }
            }
            $cte_values = rtrim($cte_values, ', ');
            $this->mmaster->simpandetail_new($cte_values);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $periode,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
            }

            $this->load->view('pesan2', $data);
        }
    }


    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id', TRUE);
        $ibagian    = $this->input->post('ibagian', TRUE);
        $icustomer  = $this->input->post('icustomer', TRUE);
        $periode     = $this->input->post('periode', TRUE);
        $periode     = str_replace('-', '', $periode);
        $eremarkh   = $this->input->post('eremarkh', TRUE);
        $idcompany  = $this->company;
        $jml        = $this->input->post('jml', FALSE);
        $this->db->trans_begin();

        $this->mmaster->update($id, $idcompany, $ibagian, $eremarkh);
        $this->mmaster->hapusdetail($idcompany, $id);
        for ($i = 1; $i <= $jml; $i++) {
            $idproduct  = $this->input->post('idproduct' . $i, TRUE);
            $id_forecast  = $this->input->post('id_forecast' . $i, TRUE);
            $persen_up    = str_replace(",", "", $this->input->post('persen_up' . $i, TRUE));
            $qty        = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
            $qty_fc     = str_replace(",", "", $this->input->post('nquantity_fc' . $i));
            $qty_stock  = str_replace(",", "", $this->input->post('nquantity_stock' . $i));
            if ((int) $qty_stock <= 0) {
                $qty_stock = 0;
            }
            $n_fc_berjalan  = str_replace(",", "", $this->input->post('n_fc_berjalan' . $i));
            $n_fc_berjalan_sisa  = str_replace(",", "", $this->input->post('n_fc_berjalan_sisa' . $i));
            $estimasi  = str_replace(",", "", $this->input->post('estimasi' . $i));
            $n_fc_next  = str_replace(",", "", $this->input->post('n_fc_next' . $i));
            $nquantity_stock_wip  = str_replace(",", "", $this->input->post('nquantity_stock_wip' . $i));
            if ((int) $nquantity_stock_wip <= 0) {
                $nquantity_stock_wip = 0;
            }
            $nquantity_stock_jahit  = str_replace(",", "", $this->input->post('nquantity_stock_jahit' . $i));
            if ((int) $nquantity_stock_jahit <= 0) {
                $nquantity_stock_jahit = 0;
            }
            $nquantity_stock_pengadaan  = str_replace(",", "", $this->input->post('nquantity_stock_pengadaan' . $i));
            if ((int) $nquantity_stock_pengadaan <= 0) {
                $nquantity_stock_pengadaan = 0;
            }
            $nquantity_stock_packing  = str_replace(",", "", $this->input->post('nquantity_stock_packing' . $i));
            if ((int) $nquantity_stock_packing <= 0) {
                $nquantity_stock_packing = 0;
            }
            $nquantity_tmp  = str_replace(",", "", $this->input->post('nquantity_tmp' . $i));

            $eremark    = $this->input->post('eremark' . $i, TRUE);
            if (($idproduct != null || $idproduct != '')) {
                $this->mmaster->simpandetail(
                    $idcompany, $id, $idproduct, $persen_up, $qty, $eremark, $qty_fc, $qty_stock, 
                    $n_fc_berjalan, $n_fc_berjalan_sisa, $estimasi, $n_fc_next, 
                    $nquantity_stock_wip, $nquantity_stock_jahit, $nquantity_stock_pengadaan, $nquantity_stock_packing, $nquantity_tmp, $id_forecast
                );
            }
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $periode,
                'id'     => $id
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
        }

        $this->load->view('pesan2', $data);
    }

    public function export()
    {
        $data = check_role($this->i_menu, 6);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $query = $this->mmaster->cek_datadet($this->company)->result();

        if ($query) {

            $spreadsheet = new Spreadsheet;
            $sharedStyle1 = new Style();
            $sharedStyle2 = new Style();
            $sharedStyle3 = new Style();
            $conditional3 = new Conditional();
            $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
                [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
                ]
            );

            $sharedStyle1->applyFromArray(
                [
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
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]
            );


            $sharedStyle3->applyFromArray(
                [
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
            foreach (range('A', 'G') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                $conditional3->getStyle()->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            }
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'ID Barang')
                ->setCellValue('B1', 'Kode Barang')
                ->setCellValue('C1', 'Nama Barang')
                ->setCellValue('D1', 'Warna')
                ->setCellValue('E1', 'QTY FC')
                ->setCellValue('F1', 'Harga Barang')
                ->setCellValue('G1', 'Keterangan');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:H1');

            $kolom = 2;
            $nomor = 1;
            foreach ($query as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $row->id_product_base)
                    ->setCellValue('B' . $kolom, removeEmoji($row->i_product_base))
                    ->setCellValue('C' . $kolom, removeEmoji($row->e_product_basename))
                    ->setCellValue('D' . $kolom, removeEmoji($row->e_color_name))
                    ->setCellValue('E' . $kolom, $row->n_quantity)
                    ->setCellValue('F' . $kolom, $row->v_harga)
                    ->setCellValue('G' . $kolom, $row->e_remark);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':G' . $kolom);

                $kolom++;
                $nomor++;
            }
            $writer = new Xlsx($spreadsheet);
            $nama_file = "FC_Produksi" . ".xlsx";
            // header('Content-Type: application/vnd.ms-excel');
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');            
            header('Content-Disposition: attachment;filename=' . $nama_file . '');
            header('Cache-Control: max-age=0');
            ob_end_clean();
            ob_start();
            $writer->save('php://output');
        }
    }

    public function export_excel()
    {
        $data = check_role($this->i_menu, 6);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian    = $this->input->post("ibagian", true);
        $tahun      = $this->input->post("tahun", true);
        $bulan      = $this->input->post("bulan", true);

        $dfrom      = $this->input->post("dfrom", true);
        $dto        = $this->input->post("dto", true);

        $id         = $this->input->post("id", true);

        if ($ibagian == "") $ibagian = $this->uri->segment(4);
        if ($tahun == "") $tahun = $this->uri->segment(5);
        if ($bulan == "") $bulan = $this->uri->segment(6);

        if ($dfrom == "") $dfrom = $this->uri->segment(7);
        if ($dto == "") $dto = $this->uri->segment(8);

        if ($id == "") $id = $this->uri->segment(9);

        // $query = $this->mmaster->datadetail($this->company, $tahun . $bulan, $id);
        $query = $this->mmaster->datadetail_edit($id);

        if ($query) {

            $spreadsheet = new Spreadsheet;
            $sharedStyle1 = new Style();
            $sharedStyle2 = new Style();
            $sharedStyle3 = new Style();
            $conditional3 = new Conditional();
            $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
                [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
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
            foreach (range('A', 'W') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Forcast Periode : ' . $tahun . $bulan);
            $spreadsheet->getActiveSheet()->setTitle('FC' . $tahun . $bulan);
            $spreadsheet->getActiveSheet()->mergeCells("A1:U1");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A2', 'No')
                ->setCellValue('B2', 'Kode Barang')
                ->setCellValue('C2', 'Nama Barang')
                ->setCellValue('D2', 'Warna')
                ->setCellValue('E2', 'Size')
                ->setCellValue('F2', 'Kategori Penjualan')
                ->setCellValue('G2', 'Sub Kategori')
                ->setCellValue('H2', 'Brand')
                ->setCellValue('I2', 'Series')
                ->setCellValue('J2', 'FC Bulan Berjalan')
                ->setCellValue('K2', 'DO Bulan Berjalan')
                ->setCellValue('L2', 'FC Distributor')
                ->setCellValue('M2', 'FC Bulan Selanjutnya')
                ->setCellValue('N2', 'Stok Jadi')
                ->setCellValue('O2', 'Stok WIP')
                ->setCellValue('P2', 'Stok Jahit')
                ->setCellValue('Q2', 'Stok Pengadaan')
                ->setCellValue('R2', 'Stok Packing')
                ->setCellValue('S2', 'Sisa FC Bulan Berjalan')
                ->setCellValue('T2', 'Jumlah FC Produksi Perhitungkan')
                ->setCellValue('U2', 'Up Qty')
                ->setCellValue('V2', 'Jumlah FC Produksi yang di Budgeting')
                ->setCellValue('W2', '% Up')
                ->setCellValue('X2', 'Keterangan');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A2:W2');

            $kolom = 3;
            $nomor = 1;
            foreach ($query->result() as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $nomor)
                    ->setCellValue('B' . $kolom, removeEmoji($row->i_product_base))
                    ->setCellValue('C' . $kolom, removeEmoji($row->e_product_basename))
                    ->setCellValue('D' . $kolom, removeEmoji($row->e_color_name))
                    ->setCellValue('E' . $kolom, removeEmoji($row->e_size_remark))
                    ->setCellValue('F' . $kolom, removeEmoji($row->kategori))
                    ->setCellValue('G' . $kolom, removeEmoji($row->sub_kategori))
                    ->setCellValue('H' . $kolom, removeEmoji($row->brand))
                    ->setCellValue('I' . $kolom, removeEmoji($row->style))
                    ->setCellValue('J' . $kolom, $row->n_fc_berjalan)
                    ->setCellValue('K' . $kolom, $row->qty_do)
                    ->setCellValue('L' . $kolom, $row->n_quantity_fc)
                    ->setCellValue('M' . $kolom, $row->n_fc_next)
                    ->setCellValue('N' . $kolom, $row->n_quantity_stock)
                    ->setCellValue('O' . $kolom, $row->n_quantity_wip)
                    ->setCellValue('P' . $kolom, $row->n_quantity_unitjahit)
                    ->setCellValue('Q' . $kolom, $row->n_quantity_pengadaan)
                    ->setCellValue('R' . $kolom, $row->n_quantity_packing)
                    ->setCellValue('S' . $kolom, $row->n_fc_berjalan_sisa)
                    ->setCellValue('T' . $kolom, $row->n_quantity_tmp)
                    ->setCellValue('U' . $kolom, $row->persen_up)
                    ->setCellValue('V' . $kolom, $row->n_quantity)
                    ->setCellValue('W' . $kolom, number_format(($row->persen_up > 0 && $row->n_quantity_tmp > 0) ? ($row->persen_up * 100 / $row->n_quantity_tmp) : 0, 0) . ' %')
                    ->setCellValue('X' . $kolom, $row->e_remark);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':X' . $kolom);

                $kolom++;
                $nomor++;
            }
            $writer = new Xlsx($spreadsheet);
            $nama_file = "FC_Produksi_" . $tahun . $bulan . ".xlsx";
            // header('Content-Type: application/vnd.ms-excel');
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename=' . $nama_file . '');
            header('Cache-Control: max-age=0');
            ob_end_clean();
            ob_start();
            $writer->save('php://output');
        }
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian    = $this->input->post("ibagian", true);
        $tahun      = $this->input->post("tahun", true);
        $bulan      = $this->input->post("bulan", true);

        $dfrom      = $this->input->post("dfrom", true);
        $dto        = $this->input->post("dto", true);

        $id         = $this->input->post("id", true);

        if ($ibagian == "") $ibagian = $this->uri->segment(4);
        if ($tahun == "") $tahun = $this->uri->segment(5);
        if ($bulan == "") $bulan = $this->uri->segment(6);

        if ($dfrom == "") $dfrom = $this->uri->segment(7);
        if ($dto == "") $dto = $this->uri->segment(8);

        if ($id == "") $id = $this->uri->segment(9);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => "List " . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'tahun'         => $tahun,
            'bulan'         => $bulan,
            'bagian'        => $this->mmaster->get_bagian($ibagian, $this->company)->row(),
            'head'          => $this->mmaster->dataheader_edit($id)->row(),
            'datadetail'    => $this->mmaster->datadetail_edit($id)->result_array(),
        );

        $this->Logger->write('Membuka Menu Lihat  ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian    = $this->input->post("ibagian", true);
        $tahun      = $this->input->post("tahun", true);
        $bulan      = $this->input->post("bulan", true);

        $dfrom      = $this->input->post("dfrom", true);
        $dto        = $this->input->post("dto", true);

        $id         = $this->input->post("id", true);

        if ($ibagian == "") $ibagian = $this->uri->segment(4);
        if ($tahun == "") $tahun = $this->uri->segment(5);
        if ($bulan == "") $bulan = $this->uri->segment(6);

        if ($dfrom == "") $dfrom = $this->uri->segment(7);
        if ($dto == "") $dto = $this->uri->segment(8);

        if ($id == "") $id = $this->uri->segment(9);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approval " . $this->global['title'],
            'title_list'    => "List " . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'tahun'         => $tahun,
            'bulan'         => $bulan,
            'bagian'        => $this->mmaster->get_bagian($ibagian, $this->company)->row(),
            'head'          => $this->mmaster->dataheader_edit($id)->row(),
            'datadetail'    => $this->mmaster->datadetail_edit($id)->result_array(),
        );

        $this->Logger->write('Membuka Menu Approve  ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        $this->db->trans_begin();
        if ($istatus=='6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode ('level');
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


    public function checkfcproduksi()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id_company = $this->session->userdata('id_company');
        $periode = $this->input->post('periode', TRUE);
        $periode = str_replace("-", "", $periode);

        $i_bagian = $this->input->post('ibagian');
        $i_kategori_produksi = $this->input->post('i_kategori_produksi');

        $query = $this->mmaster->checkfcproduksi($periode, $id_company, $i_bagian, $i_kategori_produksi);

        if ($query->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /** overbudget */
    public function export_template_overbudget()
    {
        $data = check_role($this->i_menu, 6);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_bagian = $this->uri->segment(4);
        $periode = $this->uri->segment(5);
        $i_kategori_produksi = $this->uri->segment(6);
        $e_kategori_produksi = '';
        if ($i_kategori_produksi != null) {
            $e_kategori_produksi = $this->LIST_KATEGORI_PRODUKSI[$i_kategori_produksi];
        }
        $_id_referensi = $this->uri->segment(7);
        $_id_referensi = urldecode($_id_referensi);

        $query = $this->mmaster->get_list_barang_template_overbudget($i_bagian, $periode, $i_kategori_produksi, $_id_referensi);
        $allBarang = $query->result();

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
        foreach (range('A', 'I') as $columnID) {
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
        $validation->setFormula1(1);
        $validation->setFormula2(999999999);

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', '#')
            ->setCellValue('B1', 'ID Forecast')
            ->setCellValue('C1', 'ID Barang')
            ->setCellValue('D1', 'KODE')
            ->setCellValue('E1', 'Nama Barang')
            ->setCellValue('F1', 'Warna')
            ->setCellValue('G1', 'Size')
            ->setCellValue('H1', 'Quantity FC Dist')
            ->setCellValue('I1', 'Quantity')
            ->setCellValue('J1', 'Keterangan');

        $index = 1;
        $row = 2;
        foreach ($allBarang as $barang) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$row", $index)
                ->setCellValue("B$row", $barang->id_forecast)
                ->setCellValue("C$row", $barang->id_product)
                ->setCellValue("D$row", $barang->i_product_wip)
                ->setCellValue("E$row", $barang->e_product_wipname)
                ->setCellValue("F$row", $barang->e_color_name)
                ->setCellValue("G$row", $barang->e_size_remark)
                ->setCellValue("H$row", $barang->qty)
                ->setCellValue("I$row", $barang->qty)
                ->setCellValue("J$row", $barang->keterangan);

                // Tambahkan validasi di kolom I (tidak boleh lebih dari H)
                $validation2 = $spreadsheet->getActiveSheet()->getCell("I$row")->getDataValidation();
                $validation2->setType(DataValidation::TYPE_WHOLE);
                $validation2->setOperator(DataValidation::OPERATOR_LESSTHANOREQUAL);
                $validation2->setFormula1("H$row");
                $validation2->setAllowBlank(true);
                $validation2->setShowInputMessage(true);
                $validation2->setPromptTitle('Validasi Quantity');
                $validation2->setPrompt('Nilai I tidak boleh lebih besar dari kolom H');
                $validation2->setShowErrorMessage(true);
                $validation2->setErrorTitle('Nilai tidak valid');
                $validation2->setError("Kolom I$row tidak boleh lebih besar dari kolom H$row");

            $spreadsheet->getActiveSheet()
                        ->duplicateStyle($sharedStyle, "A$row:J$row");

            $index++;
            $row++;
        }

        $spreadsheet->getActiveSheet()->setDataValidation("H2:H$row", $validation);
        // $spreadsheet->getActiveSheet()->setDataValidation("H2:H$row", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("I2:J$row")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Format_Upload_Forecast_Overbudget_".$periode . "_" . $e_kategori_produksi .".xlsx";
        // header('Content-Type: application/vnd.ms-excel');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function read_data_from_excel()
    {
        $i_bagian = $this->input->post('ibagian');
        $periode = $this->input->post('periode');
        $i_kategori_produksi = $this->input->post('i_kategori_produksi');
        $_id_referensi = $this->input->post('_id_referensi');
        $_id_referensi = urldecode($_id_referensi);

        $config = array(
            'upload_path'   => "./import/fcproduksi/",
            'allowed_types' => "xlsx",
            'file_name'     => "TEST_UPLOAD_FILE_OVERBUDGET.xlsx",
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("file")) {
            echo json_encode([
                'message' => 'error',
                'length' => 0
            ]);
            return;
        }

        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('A');

        $bagian = @$this->input->get('bagian') ?? 'PPIC';
        $query = $this->mmaster->get_list_barang_template_overbudget($i_bagian, $periode, $i_kategori_produksi, $_id_referensi);
        $allBarang = $query->result();

        $dataUpload = [];
        for ($n = 2; $n <= $hrow; $n++) {
            $id_forecast = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
            $id_product = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue());
            $qty = (int)$spreadsheet->getActiveSheet()->getCell('I' . $n)->getValue();
            $keterangan = $spreadsheet->getActiveSheet()->getCell('J' . $n)->getValue();

            foreach ($allBarang as $barang) {
                if ($qty <= 0) {
                    continue;
                }
                if ($barang->id_product == $id_product) {
                    $item = [
                        'id_forecast' => $id_forecast,
                        'id_product' => $id_product,
                        'qty' => $qty,
                        'keterangan' => $keterangan
                    ];
                    $text = $barang->i_product_wip.' - '.$barang->e_product_wipname.' ('.$barang->e_color_name.')' . ' ' . $barang->e_size_remark;
                    $item['text'] = $text;

                    $dataUpload[] = $item;
                }
            }
        }
        echo json_encode($dataUpload);
    }

    public function cetak_barcode()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_company = $this->session->userdata('id_company');

        $id = $this->uri->segment(4);
        $list_id_barcode = $this->uri->segment(5);
        $list_id_barcode = explode("-", $list_id_barcode);

        $_data = $this->mmaster->get_data_proses($id, $list_id_barcode);

        /** update status f_cetak */
        $this->mmaster->update_status_cetak($id, $list_id_barcode);
        
        $data = [
            'folder'        => $this->global['folder'],
            'title'         => "Print ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $_data,
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprintbarcode_sample_test', $data);
    }

    public function test()
    {
        require_once APPPATH . 'libraries/Konverter.php';
        $sequence = Konverter::buildSequence();

        // $id = Konverter::konvertIdBarcode(9223372036854775807, $sequence);

        // //9999999999999999999

        // var_dump($id);

        $rid = Konverter::revertIdBarcode('ZZZZZZZ', $sequence);

        var_dump($rid);

        // echo '<pre>'; var_dump($sequence); echo '</pre>';

        // $this->mmaster->generate_tr_proses(1);
        
    }

    public function get_data_product_barcode()
    {
        $response = [
            'status' => 200,
            'message' => 'error',
            'data' => [],
        ];

        $id = $this->input->post('id');
        if ($id != null) {
            $data = $this->mmaster->get_data_proses_summary($id);

            $response['message'] = 'success';
            $response['data'] = $data->result_array();
        }


        echo json_encode($response);
    }

    public function get_list_referensi()
    {
        $response = [
            'status' => 200,
            'message' => 'error',
            'data' => [],
        ];

        $result = [];
        $q = $this->input->get('q');     
        $i_kategori_produksi = $this->input->get('i_kategori_produksi');   
        $periode = $this->input->get('periode');   
        $query = $this->mmaster->get_list_referensi($q, $i_kategori_produksi, $this->id_company, $periode);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $result[] = [
                    'id' => $row->id,
                    'text' => trim($row->e_customer_name) . ' ' . trim($row->periode) . ' ' . trim($row->e_remark)
                ];
            }

            $response['message'] = 'success';
            $response['data'] = $result;
        }


        echo json_encode($response);
    }

    public function getforecast()
    {
        $id_forecast = to_pg_array($this->input->post('id_forecast[]'));
        $data = $this->mmaster->get_list_barang_template_overbudget(null, null, null, $id_forecast);
        echo json_encode($data->result());
    }

    public function get_i_type_code()
    {
        if ($this->I_TYPE_CODE == null) {
            $this->set_i_type_code();
        }
        return $this->I_TYPE_CODE;
    }

    public function set_i_type_code()
    {
        if ($this->I_TYPE_CODE == null) {
            $query = $this->mmaster->get_i_type_code($this->E_TYPE_CODE);
            $this->I_TYPE_CODE = @$query->row()->i_type ?? null;
        }
    }

}
/* End of file Cform.php */
