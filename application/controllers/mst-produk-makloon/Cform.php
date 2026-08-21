<?php
defined("BASEPATH") or exit("No direct script access allowed");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
/* use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;*/
use PhpOffice\PhpSpreadsheet\IOFactory;

class Cform extends CI_Controller
{
    public $global = [];
    public $i_menu = "2010222";

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $this->id_company = $this->session->id_company;
        $this->global["folder"] = $data[0]["e_folder"];
        $this->global["title"] = $data[0]["e_menu"];

        $this->load->model($this->global["folder"] . "/mmaster");
    }

    public function index()
    {
        $search = $this->input->post('search', TRUE);

        $data = [
            "folder" => $this->global["folder"],
            "title" => $this->global["title"],
            'search' => trim($search)
        ];

        $this->Logger->write("Membuka Menu " . $this->global["title"]);

        $this->load->view($this->global["folder"] . "/vformlist", $data);
    }

    function data()
    {
        $search = $this->uri->segment(4);
        $search = decrypt_url($search);

        echo $this->mmaster->data($this->i_menu, $this->global["folder"], $search);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $id = $this->input->post("id", true);
        if ($id == "") {
            $id = $this->uri->segment(4);
        }
        if ($id != "") {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write(
                    "Update status " . $this->global["title"] . " Id : " . $id
                );
                echo json_encode($data);
            }
        }
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $search = $this->uri->segment(4);
        $search = decrypt_url($search);

        $data = [
            "folder" => $this->global["folder"],
            "title" => "Tambah " . $this->global["title"],
            "title_list" => "List " . $this->global["title"],
            "class" => $this->db->get("tr_class_product")->result(),
            'search' => trim($search)
        ];

        $this->Logger->write("Membuka Menu Tambah " . $this->global["title"]);

        $this->load->view($this->global["folder"] . "/vformadd", $data);
    }

    public function get_product()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $limit = str_replace("'", "", $this->input->get('per_page'));
        $page = str_replace("'", "", $this->input->get('page'));
        $id_product_base = str_replace("'", "", $this->input->get('id_product_base'));
        $id_company_customer = str_replace("'", "", $this->input->get('id_company_customer'));
        $id_type_makloon = str_replace("'", "", $this->input->get('id_type_makloon'));
        $header = str_replace("'", "", $this->input->get('header'));
        if ($header != '') {
            if ($id_type_makloon  == '') {
                $filter[] = [
                    "id" => null,
                    "text" => 'Pilih tipe makloon terlebih dahulu',
                ];
                echo json_encode($filter);
            } else {
                if ($id_company_customer == '') {
                    $filter[] = [
                        "id" => null,
                        "text" => 'Pilih perusahaan terlebih dahulu',
                    ];
                    echo json_encode($filter);
                } else {
                    $data = $this->mmaster->get_product_customer($cari, $id_company_customer, $id_type_makloon, $id_product_base, $limit, $page);
                    $total = $this->mmaster->get_product_customer($cari, $id_company_customer, $id_type_makloon, $id_product_base)->num_rows();
                    foreach ($data->result() as $row) {
                        $filter[] = [
                            "id" => $row->id,
                            "text" => $row->text,
                            'e_tabel_name' => $row->tabel_name
                        ];
                    }
                    echo json_encode([
                        'incomplete_results' => false,
                        'items' => $filter,
                        'total' => $total
                    ]);
                }
            }
        } else {
            $data = $this->mmaster->get_product($cari, $limit, $page);
            $total = $this->mmaster->get_product($cari)->num_rows();
            foreach ($data->result() as $row) {
                $filter[] = [
                    "id" => $row->id,
                    "text" => $row->text,
                ];
            }
            echo json_encode([
                'incomplete_results' => false,
                'items' => $filter,
                'total' => $total
            ]);
        }
    }

    public function get_company()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_company($cari);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" => $row->text,
            ];
        }
        echo json_encode($filter);
    }

    public function get_type_makloon()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_type_makloon($cari);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" => $row->text,
            ];
        }
        echo json_encode($filter);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $id_product_base = $this->input->post('id_product_base');
        $id_type_makloon =  $this->input->post('id_type_makloon');

        /**@params Array $item */
        $items = $this->input->post('item');

        $this->db->trans_begin();

        /** info */
        $query_product = $this->mmaster->get_product_base($id_product_base);
        $product_base = $query_product->row();
        $id_company = $this->id_company;

        $arr_id = [];

        foreach ($items as $item) {
            $id_product_customer = $item['id_product_customer'];
            $id_company_customer = $item['id_company_customer'];
            $e_tabel_name = $item['e_tabel_name'];
            $insert_id = $this->mmaster->insert_header($id_product_base, $id_type_makloon, $id_company, $id_product_customer, $id_company_customer, $e_tabel_name);
            // $insert_id = $this->db->insert_id();
            array_push($arr_id, $insert_id);
        }

        $ids = to_pg_array($arr_id);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = [
                "sukses" => false,
            ];
        } else {
            $this->db->trans_commit();

            $data = [
                "sukses" => true,
                "kode" => "$product_base->i_product_base"
            ];
            $this->Logger->write("Simpan Data " . $this->global["title"] . " id_product_mapping : " . $ids);
        }
        $this->load->view("pesan", $data);
    }

    public function view()
    {
        $id = $this->uri->segment(4);

        $search = $this->uri->segment(5);
        $search = decrypt_url($search);

        $data_header = $this->mmaster->get_data_header($id)->result();

        $data = [
            "folder" => $this->global["folder"],
            "title" => "View " . $this->global["title"],
            "title_list" => "List " . $this->global["title"],
            "data_header" => $data_header,
            'search' => trim($search)
        ];

        $this->Logger->write("Membuka Menu View " . $this->global["title"]);
        $this->load->view($this->global["folder"] . "/vformview", $data);
    }

    public function edit()
    {
        $id = $this->uri->segment(4);
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $search = $this->uri->segment(5);
        $search = decrypt_url($search);

        $data_header = $this->mmaster->get_data_header($id)->result();

        $data = [
            "folder" => $this->global["folder"],
            "title" => "View " . $this->global["title"],
            "title_list" => "List " . $this->global["title"],
            "data_header" => $data_header,
            'search' => trim($search)
        ];

        $this->Logger->write("Membuka Menu Edit " . $this->global["title"]);

        $this->load->view($this->global["folder"] . "/vformedit", $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $id_product_base = $this->input->post('id_product_base');
        $id_type_makloon =  $this->input->post('id_type_makloon');
        $id_company = $this->id_company;

        $arr_id = [];

        /**@params Array $item */
        $items = $this->input->post('item');

        $this->db->trans_begin();

        /** info */
        $query_product = $this->mmaster->get_product_base($id_product_base);
        $product_base = $query_product->row();

        $this->mmaster->delete_all($id_product_base);

        foreach ($items as $item) {
            $id_product_customer = $item['id_product_customer'];
            $id_company_customer = $item['id_company_customer'];
            $e_tabel_name = $item['e_tabel_name'];
            $id = $this->mmaster->insert_header($id_product_base, $id_type_makloon, $id_company, $id_product_customer, $id_company_customer, $e_tabel_name);
            // $id = $this->db->insert_id();
            /* $id = $item['id'];
            if($id != '') {
                $this->mmaster->update_header($id, $id_product_base, $id_type_makloon, $id_company, $id_product_customer, $id_company_customer, $e_tabel_name);
            } else {
                $this->mmaster->insert_header($id_product_base, $id_type_makloon, $id_company, $id_product_customer, $id_company_customer, $e_tabel_name);
                $id = $this->db->insert_id();
            } */
            array_push($arr_id, $id);
        }
        $ids = to_pg_array($arr_id);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = [
                "sukses" => false,
            ];
        } else {
            $this->db->trans_commit();

            $data = [
                "sukses" => true,
                "kode" => "$product_base->i_product_base"
            ];
            $this->Logger->write("Update Data " . $this->global["title"] . " id_product_mapping : " . $ids);
        }
        $this->load->view("pesan", $data);
    }

    public function export()
    {
        /* $data = check_role($this->i_menu, 6);
        if(!$data){
            redirect(base_url(),'refresh');
        } */

        $query = $this->mmaster->data_export();
        $spreadsheet = new Spreadsheet();
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $spreadsheet
            ->getActiveSheet()
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sharedStyle1->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "DFF1D0"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle11->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "f7a19a"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle2->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                /* 'top'    => ['borderStyle' => Border::BORDER_THIN],
                 'bottom' => ['borderStyle' => Border::BORDER_THIN], */
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStylex->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                /* 'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN] */
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStyle3->applyFromArray([
            "font" => [
                "name" => "Times New Roman",
                "bold" => true,
                "italic" => false,
                "size" => 12,
            ],
            "alignment" => [
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "L") as $columnID) {
            $spreadsheet
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->mergeCells("A1:L3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:L3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "MASTER " . strtoupper($this->global["title"]))
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "ID")
            ->setCellValue("C5", "Kode Barang")
            ->setCellValue("D5", "Nama Barang")
            ->setCellValue("E5", "Warna")
            ->setCellValue("F5", "Size")
            ->setCellValue("G5", "Divisi")
            ->setCellValue("H5", "Kategori")
            ->setCellValue("I5", "Sub Kategori")
            ->setCellValue("J5", "Brand")
            ->setCellValue("K5", "Series")
            ->setCellValue("L5", "Kategori Penjualan")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:L5");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "I5");
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("K2", "KATEGORI PENJUALAN")
            ->setCellValue("K5", "ID Kategori")
            ->setCellValue("L5", "Nama Kategori");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "L5");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "K5"); */



        $kolom = 6;
        $no = 1;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $data = $this->db
                    ->query(
                        "SELECT string_agg(e_class_name,', ') AS name FROM tr_class_product"
                    )
                    ->row()->name;
                $sheet = $spreadsheet->getActiveSheet();
                $validation = $sheet->getCell("L" . $kolom)->getDataValidation();
                $validation
                    ->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST)
                    ->setFormula1('"' . $data . '"')
                    ->setAllowBlank(false)
                    ->setShowDropDown(true)
                    ->setShowInputMessage(true)
                    ->setPromptTitle("Note")
                    ->setPrompt("Must select one from the drop down options.")
                    ->setShowErrorMessage(true)
                    ->setErrorStyle(
                        \PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP
                    )
                    ->setErrorTitle("Invalid option")
                    ->setError("Select one from the drop down list.");

                $spreadsheet
                    ->setActiveSheetIndex(0)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->id)
                    ->setCellValue("C" . $kolom, $row->i_product_base)
                    ->setCellValue("D" . $kolom, $row->e_product_basename)
                    ->setCellValue("E" . $kolom, $row->e_color_name)
                    ->setCellValue("F" . $kolom, $row->e_size_remark)
                    ->setCellValue("G" . $kolom, $row->e_nama_divisi)
                    ->setCellValue("H" . $kolom, $row->e_nama_kelompok)
                    ->setCellValue("I" . $kolom, $row->e_type_name)
                    ->setCellValue("J" . $kolom, $row->brand)
                    ->setCellValue("K" . $kolom, $row->series)
                    ->setCellValue("L" . $kolom, $row->e_class_name)
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $spreadsheet
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":L" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }

        $sheet->setDataValidation("L6:L" . $kolom, $validation);
        $spreadsheet
            ->getActiveSheet()
            ->duplicateStyle($sharedStylex, "A" . $kolom . ":L" . $kolom);

        /* $kolom = 6;
        $sql = $this->db->get("tr_class_product");
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
                $spreadsheet
                    ->setActiveSheetIndex(0)
                    ->setCellValue("K" . $kolom, $row->id)
                    ->setCellValue("L" . $kolom, $row->e_class_name);
                $spreadsheet
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "K" . $kolom . ":L" . $kolom
                    );
                $kolom++;
            }
        }
        $spreadsheet
            ->getActiveSheet()
            ->duplicateStyle($sharedStylex, "K" . $kolom . ":L" . $kolom); */
        $writer = new Xls($spreadsheet);
        $nama_file = "Master_Barang_Jadi_" . date('Ymd_His') . ".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
        /* }else{
            echo "<center><h1> Tidak Ada Data :(</h1></center>";
        } */
    }

    public function form_upload()
    {
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    public function load()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $filename = $_FILES['userfile']['name'];

        $config = array(
            'upload_path'   => "./import/master/",
            'allowed_types' => "xls",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            $data = array('upload_data' => $this->upload->data());
            $inputFileName = './import/master/' . $filename;
            $spreadsheet   = IOFactory::load($inputFileName);
            $worksheet     = $spreadsheet->getActiveSheet();
            $sheet         = $spreadsheet->getSheet(0);
            $hrow          = $sheet->getHighestDataRow('A');
            for ($n = 6; $n <= $hrow; $n++) {
                $id_product = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
                $name       = strtolower($spreadsheet->getActiveSheet()->getCell('K' . $n)->getValue());
                if (($id_product != '' || $id_product != null) && ($name != '' || $name != null)) {
                    $id = $this->mmaster->get_kategori_penjualan($name);
                    if ($id->num_rows() > 0) {
                        $this->mmaster->update_product($id_product, $id->row()->id);
                    }
                }
            }
            $param =  array(
                'status' => 'berhasil'
            );
            echo json_encode($param);
        } else {
            $param =  array(
                'status' => 'gagal'
            );
            echo json_encode($param);
        }
    }

    public function validate_mapping_product()
    {
        $id_product_base = $this->input->get('id_product_base');

        $result = [
            'status' => true,
        ];

        $query = $this->mmaster->validate_mapping_product($id_product_base);
        if ($query->num_rows() >= 1) {

            $product = $query->row();

            $result = [
                'status' => false,
                'message' => "Mapping untuk produk [$product->i_product_base $product->e_product_basename] sudah ada"
            ];
        }

        echo json_encode($result);
    }

    public function export_product()
    {
        /** Parameter */
        ini_set('memory_limit', -1);
        set_time_limit(300);

        /** Parameter */
        $id_company = _post('id_customer');
        $jenis_barang = _post('jenis_barang');
        $nama_file = "";
        $ada_data = true;
        /** End Parameter */


        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        /* $conditional3 = new Conditional(); */
        $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
            [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'size'   => 26
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => false,
                    'italic' => false,
                    'size'   => 11
                ],
                'borders' => [
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]

        );

        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 11,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        $abjad  = range('A', 'Z');
        $zero = 1;
        $satu = 2;
        $dua = 3;

        $abjadBanyak = array();
        foreach (excelColumnRange('A', 'ZZ') as $value) {
            array_push($abjadBanyak, $value);
        }

        // START SHEET JAHIT
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "Mapping Product Makloon");
        $spreadsheet->getActiveSheet()->setTitle('Mapping Product');

        $query = $this->mmaster->data_product($id_company, $jenis_barang);
        $h = 5;
        $header = [
            'No',
            'Perusahaan',
            'Kode Product Customer',
            'Nama Product Customer',
            'Kode Product',
            'Nama Product',
        ];
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $zero . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $zero . ":" . $abjad[count($header) - 1] . $zero);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;
                $isi = [
                    $no,
                    $row->short,
                    $row->i_product_customer,
                    $row->e_product_name_customer,
                    $row->i_product,
                    $row->e_product_name,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                }
                $j++;
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . ($j-1));
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $j . ":" . $abjad[count($header) - 1] .  $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        } else {
            $ada_data = false;
        }
        /** End Sheet */

        $writer = new Xlsx($spreadsheet);
        $short = $this->db->get_where('public.company', ['id' => $id_company])->row()->short;
        $nama_file = "Product_Makloon_" . $short . ".xlsx";

        /** bersihkan buffer */
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        /** tampung excel ke memory */
        ob_start();

        $writer->save('php://output');

        $exceldata = ob_get_clean();

        /** response json */
        $response = array(
            'file'      => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
            'data'      => $ada_data,
        );

        header('Content-Type: application/json');

        echo json_encode($response);
        exit;
    }
}

/* End of file Cform.php */
