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
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Color;


class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010303';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->id_company = $this->session->id_company;
        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->username = $this->session->userdata('username');

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    public function index()
    {
        $year = $this->input->post('year');
        if ($year == null) {
            $year =  date('Y');
        }

        $month = $this->input->post('month');
        if ($month == null) {
            $month = date('m');
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'year'      => $year,
            'month'     => $month,
            'i_menu'    => $this->i_menu
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        $year = $this->uri->segment(4);
        $month = $this->uri->segment(5);
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $year, $month);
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
            'year' => $this->uri->segment(4),
            'month' => $this->uri->segment(5),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function area()
    {
        $filter = [];
        $cari      = str_replace("'", "", $this->input->get('q'));
        $data      = $this->mmaster->area($cari);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $ikode) {
                $filter[] = array(
                    'id'   => $ikode->id,
                    'text' => $ikode->e_area,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function customer()
    {
        $filter = [];
        $list = [];

        $idcompany = $this->session->userdata('id_company');
        $cari      = str_replace("'", "", $this->input->get('q'));

        $data      = $this->mmaster->customer($cari, $idcompany);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $ikode) {

                $group = $ikode->i_area . ' - ' . $ikode->e_area;

                $list[$group][] = array(
                    'id'   => $ikode->id,
                    'text' => $ikode->i_customer . ' - ' . $ikode->e_customer_name,
                );
            }

            foreach ($list as $sub => $value) {
                $filter[] = array(
                    'text' => $sub,
                    'children' => $value
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function salesman()
    {
        $filter = [];
        $idcompany = $this->session->userdata('id_company');
        $cari      = str_replace("'", "", $this->input->get('q'));
        $data      = $this->mmaster->salesman($cari, $idcompany);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $ikode) {
                $filter[] = array(
                    'id'   => $ikode->id,
                    'text' => $ikode->e_sales,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function brand()
    {
        $filter = [];
        $idcompany = $this->session->userdata('id_company');
        $cari      = str_replace("'", "", $this->input->get('q'));
        $data      = $this->mmaster->brand($cari, $idcompany);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $ikode) {
                $filter[] = array(
                    'id'   => $ikode->id,
                    'text' => $ikode->e_brand_name,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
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

        // $iarea             = $this->input->post('iarea', TRUE);
        $icustomer         = $this->input->post('icustomer[]', TRUE);
        $isalesman         = $this->input->post('id_salesman', TRUE);
        $ibrand         = $this->input->post('ibrand', TRUE);
        $bl             = $this->input->post('bulan', TRUE);
        $th             = $this->input->post('tahun', TRUE);
        $iperiode       = $th . $bl;
        $idcompany      = $this->session->userdata('id_company');
        $id             = '';
        $items = $this->input->post('items');

        $data = [
            'sukses'    => false,
            'kode'      => null
        ];

        if ((isset($items)) and (count($items) > 0)) {
            $this->mmaster->update_batch($id, /*$iarea,*/ $icustomer, $isalesman, $ibrand, $iperiode, $idcompany, $items);
            $data['sukses'] = true;
        } else {
            $this->db->trans_begin();

            if (is_array($icustomer) || is_object($icustomer)) {
                foreach ($icustomer as $customer) {
                    $cekada = $this->mmaster->cek_data(/*$iarea,*/ $customer, $isalesman, $ibrand, $iperiode, $idcompany);
                    if ($cekada->num_rows() > 0) {
                        $data = array(
                            'sukses' => false
                        );
                    } else {
                        $id = $this->mmaster->runningid();
                        $this->mmaster->insert($id, /*$iarea,*/ $customer, $isalesman, $ibrand, $iperiode, $idcompany);
                    }
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false
                );
            } else {
                $this->db->trans_commit();

                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $id);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $id
                );
            }
        }

        $this->load->view('pesan', $data);
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_salesman = $this->uri->segment('4');
        $e_periode     = $this->uri->segment('5');
        $idcompany   = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            // 'data'          => $this->mmaster->get_data($id, $idcompany)->row(),
            'data' => $this->mmaster->get_data($id_salesman, $e_periode)->row(),
            'detail' => $this->mmaster->get_all_customer_salesman($id_salesman, $e_periode),
            'periode'       => $e_periode,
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
        // $iarea          = $this->input->post('iarea', TRUE);
        $icustomer      = $this->input->post('icustomer', TRUE);
        $isalesman      = $this->input->post('id_salesman', TRUE);
        $ibrand         = $this->input->post('ibrand', TRUE);
        $bl             = $this->input->post('bulan', TRUE);
        $th             = $this->input->post('tahun', TRUE);
        $iperiode       = $th . $bl;
        $idcompany      = $this->session->userdata('id_company');
        $items = $this->input->post('items');
        
        if (/*$iarea != '' &&*/ $isalesman != '' && $iperiode != '') {
            $this->db->trans_begin();

            // $this->mmaster->update($id, $iarea, $icustomer, $isalesman, $ibrand, $iperiode, $idcompany);
            $this->mmaster->update_batch($id, /*$iarea,*/ $icustomer, $isalesman, $ibrand, $iperiode, $idcompany, $items);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $id);

                $data = array(
                    'sukses'    => true,
                    'kode'      => $id
                );
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function cancelData()
    {
        $data = check_role($this->i_menu, 4);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $idsalesman = $this->input->post('idsalesman', TRUE);
        $periode = $this->input->post('periode', TRUE);

        if ($idsalesman && $periode) {
            $this->db->trans_begin();

            $this->db->where('id_salesman', $idsalesman);
            $this->db->where('e_periode', $periode);
            $this->db->delete('tr_customer_salesman');

            if($this->db->trans_status()=== False){

                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write($this->username . 'Menghapus Data '. $this->global['title'] . 'Salesman : ' . $idsalesman . ' Periode : ' . $periode);
                $data = array(
                    'sukses' => true
                );
            }
        } else {
            $data = array(
                'sukses' => false
            );
        }

        echo json_encode($data);
    }

    public function view()
    {

        $id_salesman          = $this->uri->segment('4');
        $e_periode     = $this->uri->segment('5');
        $idcompany   = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            // 'data'          => $this->mmaster->get_data($id, $idcompany)->row(),
            'data' => $this->mmaster->get_data($id_salesman, $e_periode)->row(),
            'detail' => $this->mmaster->get_all_customer_salesman($id_salesman, $e_periode),
            'periode'       => $e_periode,
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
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

    private function get_text_periode($periode)
    {
        $year = substr($periode, 0, 4);
        $month = substr($periode, -2);

        $array_bulan = getBulan();

        return $array_bulan[$month] . ' ' . $year;
    }

    public function export()
    {
        $id_salesman = $this->input->get('id_salesman');
        $e_periode = $this->input->get('e_periode');
        $id_company = $this->session->userdata('id_company');

        $text_periode = $this->get_text_periode($e_periode);

        $query_salesman = $this->mmaster->get_salesman($id_salesman);
        $salesman = $query_salesman->row();

        $all_customer_salesman = $this->mmaster->get_all_customer_salesman($id_salesman, $e_periode);
        $all_customer = $this->mmaster->get_customer_export(null, $id_company);

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $spreadsheet->setActiveSheetIndex(0);
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        /* $conditional3 = new Conditional(); */
        $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray([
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
                'top'    => ['borderStyle' => Border::BORDER_THIN],
                'bottom' => ['borderStyle' => Border::BORDER_THIN],
                'left'   => ['borderStyle' => Border::BORDER_THIN],
                'right'  => ['borderStyle' => Border::BORDER_THIN]
            ],
        ]);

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

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", "FORMAT UPLOAD CUSTOMER SALESMAN")
            ->setCellValue("A2", "NAMA SALESMAN : $salesman->e_sales, PERIODE: $text_periode");

        $spreadsheet->getActiveSheet()->setTitle('Format Upload');
        $h = 3;
        $header = ['#', 'ID CUSTOMER', 'KODE CUSTOMER', 'NAMA CUSTOMER', 'AREA', 'KOTA', 'ALAMAT', 'PILIH'];
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }

        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)
            ->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('CEE7FF');

        $j = 4;
        $x = 4;
        $no = 0;


        foreach ($all_customer->result() as $row) {
            $no++;

            $default_pilih = 'NON AKTIF';
            foreach ($all_customer_salesman->result() as $result) {
                if ($result->id_customer == $row->id) {
                    $default_pilih = 'AKTIF';
                }
            }

            $isi = [
                $no,
                $row->id,
                $row->i_customer,
                $row->e_customer_name,
                $row->e_area,
                $row->e_city_name,
                $row->e_customer_address,
                $default_pilih
            ];
            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
            }
            $j++;
        }

        $y = $j - 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        foreach (range('A', 'H') as $col) {
            if ($col == 'G') {
                /** set width column address */
                $spreadsheet->getActiveSheet()->getColumnDimension($col)->setWidth(40);
                continue;
            }
            $spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
        }

        /** hide column id_customer */
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setCollapsed(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setVisible(false);

        /** input validation dropdown */
        $validation_dropdown = $spreadsheet->getActiveSheet()->getCell('H4')->getDataValidation();
        $validation_dropdown->setType(DataValidation::TYPE_LIST);
        $validation_dropdown->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $validation_dropdown->setAllowBlank(false);
        $validation_dropdown->setShowInputMessage(true);
        $validation_dropdown->setShowErrorMessage(true);
        $validation_dropdown->setShowDropDown(true);
        $validation_dropdown->setErrorTitle('Input error');
        $validation_dropdown->setError('Input Salah');
        $validation_dropdown->setPromptTitle('Pilih');
        $validation_dropdown->setPrompt('Pilih Status Aktif');
        $validation_dropdown->setFormula1('"NON AKTIF, AKTIF"');

        $spreadsheet->getActiveSheet()->setDataValidation("H5:H$y", $validation_dropdown);

        /** disable edit */
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getStyle("H4:H$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        /** set autofilter */
        $spreadsheet->getActiveSheet()->setAutoFilter("A3:H$y");

        $writer = new Xls($spreadsheet);
        $nama_file = "Format_Upload_Customer_salesman.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function load_view()
    {
        $filename = "Format_Upload_Customer_salesman.xls";

        $config = array(
            'upload_path'   => "./import/master/",
            'allowed_types' => "xls",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        $result = [
            'status' => 'gagal',
            'error' => $this->upload->display_errors(),
        ];

        if ($this->upload->do_upload("userfile") == false) {
            echo json_encode($result);
            return;
        }

        $inputFileName = "import/master/" . $filename;
        $spreadsheet   = IOFactory::load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('A');

        $data = [];
        for ($n = 4; $n <= $hrow; $n++) {
            $pilih = $spreadsheet->getActiveSheet()->getCell('H' . $n)->getValue();
            if (strtolower($pilih) != 'aktif') {
                continue;
            }

            $data[] = [
                'id_customer' => $spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue(),
                'i_customer' => $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue(),
                'e_customer_name' => $spreadsheet->getActiveSheet()->getCell('D' . $n)->getValue(),
                'e_area' => $spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue(),
                'e_city_name' => $spreadsheet->getActiveSheet()->getCell('F' . $n)->getValue(),
                'e_customer_address' => $spreadsheet->getActiveSheet()->getCell('G' . $n)->getValue() ?? '',
                'pilih' => $pilih
            ];
        }

        $result = [
            'status' => 'berhasil',
            'data' => $data
        ];

        echo json_encode($result);
    }

    public function download()
    {
        $id_salesman = _uri(4);
        $e_periode = _uri(5);
        $id_company = $this->session->userdata('id_company');

        $text_periode = $this->get_text_periode($e_periode);

        $query_salesman = $this->mmaster->get_salesman($id_salesman);
        $salesman = $query_salesman->row();

        $all_customer_salesman = $this->mmaster->get_all_customer_salesman($id_salesman, $e_periode);

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $spreadsheet->setActiveSheetIndex(0);
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        /* $conditional3 = new Conditional(); */
        $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray([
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
                'top'    => ['borderStyle' => Border::BORDER_THIN],
                'bottom' => ['borderStyle' => Border::BORDER_THIN],
                'left'   => ['borderStyle' => Border::BORDER_THIN],
                'right'  => ['borderStyle' => Border::BORDER_THIN]
            ],
        ]);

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

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", "CUSTOMER SALESMAN")
            ->setCellValue("A2", "NAMA SALESMAN : $salesman->e_sales, PERIODE: $text_periode");

        $spreadsheet->getActiveSheet()->setTitle('Format Upload');
        $h = 3;
        $header = ['#', 'ID CUSTOMER', 'KODE CUSTOMER', 'NAMA CUSTOMER', 'AREA', 'KOTA', 'ALAMAT'];
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }

        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)
            ->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('CEE7FF');

        $j = 4;
        $x = 4;
        $no = 0;


        foreach ($all_customer_salesman->result() as $row) {
            $no++;
            $isi = [
                $no,
                $row->id,
                $row->i_customer,
                $row->e_customer_name,
                $row->e_area,
                $row->e_city_name,
                $row->e_customer_address
            ];
            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
            }
            $j++;
        }

        $y = $j - 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        /** set autofilter */
        $spreadsheet->getActiveSheet()->setAutoFilter("A3:G$y");

        $writer = new Xls($spreadsheet);
        $nama_file = "Customer_" . $salesman->e_sales . "_" . $e_periode . ".xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function export_all()
    {
        $cabang = $this->db->get_where('public.company', ['id' => $this->id_company])->row()->name;

        $year  = $this->input->post('year');
        $month = $this->input->post('month');

        // echo json_encode([
        //     'status'  => 'error',
        //     'message' => "Year: $year, Month: $month"
        // ]);
        // return;
        // echo "Year: $year, Month: $month";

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
            ->setCellValue("A2", "Template Customer Per Salesman Periode " . month($month) . " " . $year)
            ->setCellValue("A3", "");

        $h1 = 1;
        $h2 = 2;
        $h3 = 3;
        $h4 = 4;
        $h5 = 5;
        $h6 = 6;
        $h7 = 7;
        $h8 = 8;

        $sheet->setCellValue("A$h7", $this->id_company);
        $sheet->setCellValue("B$h7", $year.$month);
        $sheet->getStyle("A$h7:"."B$h7")->getFont()->getColor()->setARGB(Color::COLOR_WHITE);

        $header = [
            'No',
            'Kode Sales',
            'Nama Sales',
            'Kode Customer',
            'Nama Customer',
            'Area Customer',
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h4", 
            "Keterangan: Baris berwarna KUNING merupakan contoh pengisian. Silakan lanjutkan pengisian data mulai baris kedua dan seterusnya."
        );
        $sheet->mergeCells("A$h4:" . $abjad[count($header)-1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(9);

        $sheet->setCellValue("A$h5", 
            "Informasi: Data existing periode ". month($month) . " " . $year . ". Silakan isi data baru atau perbarui data yang sudah ada."
        );
        $sheet->mergeCells("A$h5:" . $abjad[count($header)-1] . $h5);
        $sheet->getStyle("A$h5")->getFont()->setItalic(true);
        $sheet->getStyle("A$h5")->getFont()->setSize(9);

        $sheet->setCellValue("A$h6", "* Kolom bertanda bintang (*) wajib diisi.");
        $sheet->getStyle("A$h6")
            ->getFont()
            ->getColor()
            ->setARGB(Color::COLOR_RED);
        $sheet->getStyle("A$h6")->getFont()->setSize(9);
        $sheet->getStyle("A$h6")->getFont()->setItalic(true);

        /* STYLE HEADER */
        $sheet->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h3);
        $sheet->duplicateStyle($sharedStyle3, $abjad[0] . $h8 . ":" . $abjad[count($header) - 1] . $h8);
        $sheet->getStyle($abjad[0] . $h8 . ":" . $abjad[count($header) - 1] . $h8)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FF92D050');

        /* SET HEADER */
        for ($i = 0; $i < count($header); $i++) {
            $cell = $abjad[$i] . $h8;
            if (in_array($header[$i], ['Kode Sales', 'Kode Customer'])) {
                $sheet->setCellValue($cell, $header[$i] . ' *');
                $sheet->getStyle($cell)->getFont()->getColor()
                    ->setARGB(Color::COLOR_RED);
            } else {
                $sheet->setCellValue($cell, $header[$i]);
            }

            // $sheet->setCellValue($abjad[$i] . $h7, $header[$i]);
        }
        $sheet->mergeCells($abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h1);
        $sheet->mergeCells($abjad[0] . $h2 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->mergeCells($abjad[0] . $h3 . ":" . $abjad[count($header) - 1] . $h3);
        $sheet->setTitle('Customer Per Salesman');
        
        /* SET WIDTH */
        $widths = [5,12,25,15,35,30];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        $x = 9;   // baris contoh
        $y = 9;   // pointer baris aktif

        $contoh = [
            1,
            '00',
            'Salesman Office',
            'C0001',
            'Customer Office',
            'PUSAT'
        ];

        // isi contoh
        $sheet->fromArray([$contoh], NULL, "A$x");

        $dataExisting = $this->mmaster->get_customer_salesman_existing($this->id_company, $year.$month);
        $dataExcel = [];
        if ($dataExisting->num_rows() > 0) {
            $y++;        
            $no = 2;     
            foreach ($dataExisting->result() as $row) {
                $dataExcel[] = [
                    $no,
                    $row->i_sales,
                    $row->e_sales,
                    $row->i_customer,
                    $row->e_customer_name,
                    $row->e_area
                ];
                $no++;
            }
            $sheet->fromArray($dataExcel, NULL, "A$y");
            $y += count($dataExcel) - 1;
        }

        $endColumn = $abjad[count($header) - 1];

        $sheet->duplicateStyle($sharedStyle2,"A$x:{$endColumn}{$y}");

        /** CONTOH WARNA KUNING */
        $sheet->getStyle($abjad[0] . $x . ":" . $abjad[count($header) - 1] . $x)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheet->getStyle("B{$x}:B{$y}")
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_TEXT);

        $sheet->getStyle("D{$x}:D{$y}")
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_TEXT);

        $nama_file = "Template_Customer_Saleman_".$year. "" .$month.".xls";

        //SHEET 2
        $sheetSales = $spreadsheet->createSheet();
        $sheetSales->setTitle('MASTER_SALES');

        $sheetSales->setCellValue('A1', 'Kode Sales');
        $sheetSales->setCellValue('B1', 'Nama Sales');

        $dataSales = $this->mmaster->get_master_sales($this->id_company);
        $rowSales = 2;
        foreach ($dataSales->result() as $s) {
            $sheetSales->setCellValueExplicit(
                "A$rowSales",
                $s->i_sales,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );
            $sheetSales->setCellValue("B$rowSales", $s->e_sales);
            $rowSales++;
        }

        //SHEET 3
        $sheetCustomer = $spreadsheet->createSheet();
        $sheetCustomer->setTitle('MASTER_CUSTOMER');

        $sheetCustomer->setCellValue('A1', 'Kode Customer');
        $sheetCustomer->setCellValue('B1', 'Nama Customer');
        $sheetCustomer->setCellValue('C1', 'Area');
        $sheetCustomer->setCellValue('D1', 'Alamat');
        $sheetCustomer->setCellValue('E1', 'Kota');
        $sheetCustomer->setCellValue('F1', 'Kategori Customer');

        $dataCustomer = $this->mmaster->get_master_customer($this->id_company);

        $rowCustomer = 2;
        foreach ($dataCustomer->result() as $c) {
            $sheetCustomer->setCellValueExplicit(
                "A$rowCustomer",
                $c->i_customer,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );
            $sheetCustomer->setCellValue("B$rowCustomer", $c->e_customer_name);
            $sheetCustomer->setCellValue("C$rowCustomer", $c->e_area);
            $sheetCustomer->setCellValue("D$rowCustomer", $c->e_customer_address);
            $sheetCustomer->setCellValue("E$rowCustomer", $c->e_city_name);
            $sheetCustomer->setCellValue("F$rowCustomer", $c->e_supplier_group);
            $rowCustomer++;
        }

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
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        $dataSales = $this->mmaster->get_master_sales($this->id_company, 'f');
        $dataCustomer = $this->mmaster->get_master_customer($this->id_company, 'f');

        // index sales
        $arrSales = [];
        foreach ($dataSales->result() as $s) {
            $arrSales[trim($s->i_sales)] = $s;
        }

        // index customer
        $arrCustomer = [];
        foreach ($dataCustomer->result() as $c) {
            $arrCustomer[trim($c->i_customer)] = $c;
        }

        for ($row = 10; $row <= $highestRow; $row++) {
            $f_valid = 't';
            $i_sales    = trim($sheet->getCell("B$row")->getValue());
            $i_customer = trim($sheet->getCell("D$row")->getValue());
            $id_sales   = '';
            $id_customer   = '';
            $id_area   = '';

            if ($i_sales == '' || $i_customer == '') continue;

            if (isset($arrSales[$i_sales])) {
                $id_sales = $arrSales[$i_sales]->id;
                $e_sales = $arrSales[$i_sales]->e_sales;
            } else {
                $e_sales = 'Tidak Sesuai Master';
                $f_valid = 'f';
            }

            if (isset($arrCustomer[$i_customer])) {
                $id_customer = $arrCustomer[$i_customer]->id;
                $id_area = $arrCustomer[$i_customer]->id_area;
                $e_customer_name = $arrCustomer[$i_customer]->e_customer_name;
                $e_area     = $arrCustomer[$i_customer]->e_area;
            } else {
                $e_customer_name = 'Tidak Sesuai Master';
                $e_area     = 'Tidak Sesuai Master';
                $f_valid    = 'f';
            }

            $data[] = [
                'id_salesman'   => $id_sales,
                'id_customer'   => $id_customer,
                'id_area'       => $id_area,
                'i_sales'       => $i_sales,
                'e_sales'       => $e_sales,
                'i_customer'    => $i_customer,
                'e_customer'    => $e_customer_name,
                'e_area'        => $e_area,
                'f_valid'       => $f_valid
            ];
        }
        
        usort($data, function ($a, $b) {
            if ($a['f_valid'] !== $b['f_valid']) {
                return ($a['f_valid'] === 'f') ? -1 : 1;
            }
            if ($a['i_sales'] !== $b['i_sales']) {
                return strcmp($a['i_sales'], $b['i_sales']);
            }
            return strcmp($a['i_customer'], $b['i_customer']);
        });

        $total_error = count(array_filter($data, function($d){
            return $d['f_valid'] == 'f';
        }));

        $e_periode = trim($sheet->getCell("B7")->getValue());

        $this->session->unset_userdata('temp_import_mst-salesmancus');
        $this->session->set_userdata('temp_import_mst-salesmancus', [
            'e_periode' => $e_periode,
            'data'    => $data
        ]);
        
        $total_rows = count($data);
        $rows_display = array_slice($data, 0, 1000);

        $viewdata = [
            'folder'        => $this->global['folder'],
            'title'         => 'Review Import',
            'title_list'    => 'List ' . $this->global['title'],
            'rows'          => $rows_display,
            'total_rows'    => $total_rows,
            'total_error'   => $total_error,
            'e_periode'     => $e_periode
        ];

        if (file_exists($uploadFile)) {
            unlink($uploadFile);
        }

        echo $this->load->view(
            $this->global['folder'].'/vformreviewexport',
            $viewdata,
            true
        );
    }

    public function actUpload() {
        $temp = $this->session->userdata('temp_import_mst-salesmancus');

        // 1️⃣ Validasi session
        if (empty($temp)) {
            echo json_encode([
                'sukses'  => false,
                'message' => 'Session expired atau belum upload file.'
            ]);
            return;
        }

        $data    = $temp['data'];
        $e_periode = $temp['e_periode'] ?? '';

        if ( empty($e_periode) || !preg_match('/^[0-9]{6}$/', $e_periode)) {
            echo json_encode([
                'sukses'  => false,
                'message' => 'Format periode harus YYYYMM.'
            ]);
            return;
        }

        $tahun = substr($e_periode, 0, 4);
        $bulan = substr($e_periode, 4, 2);
        if ($bulan < '01' || $bulan > '12') {
            echo json_encode([
                'sukses'  => false,
                'message' => 'Bulan periode tidak valid.'
            ]);
            return;
        }

        if (empty($data)) {
            echo json_encode([
                'sukses'  => false,
                'message' => 'Data kosong.'
            ]);
            return;
        }

        $this->db->trans_begin();
        try {
            $this->db->query("DELETE FROM tr_customer_salesman WHERE id_company = ? AND e_periode = ?", [$this->id_company, $e_periode]);
            $insert_batch = [];
            foreach ($data as $row) {
                if ($row['f_valid'] === 't') {
                    $insert_batch[] = [
                        'id_company'   => $this->id_company,
                        'id_customer'  => $row['id_customer'],
                        'id_salesman'  => $row['id_salesman'],
                        'id_area'      => $row['id_area'],
                        'e_periode'    => $e_periode,
                        'd_entry'      => date('Y-m-d H:i:s'),
                    ];
                }
            }
            $chunk_size = 2000;
            foreach (array_chunk($insert_batch, $chunk_size) as $chunk) {
                $values = [];
                $params = [];
                foreach ($chunk as $row) {
                    $values[] = "(?, ?, ?, ?, ?, ?)";
                    $params[] = $row['id_company'];
                    $params[] = $row['id_customer'];
                    $params[] = $row['id_salesman'];
                    $params[] = $row['id_area'];
                    $params[] = $row['e_periode'];
                    $params[] = $row['d_entry'];
                }

                $sql = "
                    INSERT INTO tr_customer_salesman(id_company, id_customer, id_salesman, id_area, e_periode, d_entry)
                    VALUES " . implode(',', $values) . "
                    ON CONFLICT DO NOTHING
";

                $this->db->query($sql, $params);
            }

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal menyimpan data.');
            }
            $this->db->trans_commit();
            $this->session->unset_userdata('temp_import_mst-salesmancus');
            echo json_encode([
                'sukses'  => true,
                'message' => 'Data berhasil disimpan.'
            ]);
            $this->Logger->write($this->global['title'] . ' (All) P: ' . $e_periode);

        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode([
                'sukses'  => false,
                'message' => $e->getMessage()
            ]);
        }
    }

}
