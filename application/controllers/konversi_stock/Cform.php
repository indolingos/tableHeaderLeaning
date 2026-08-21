<?php
defined("BASEPATH") or exit("No direct script access allowed");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;*/
use PhpOffice\PhpSpreadsheet\IOFactory;

class Cform extends CI_Controller
{
    public $global = [];
    public $i_menu = "2050131";

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $this->departement      = $this->session->i_departement;
        $this->company          = $this->session->id_company;
        $this->level            = $this->session->i_level;
        $this->username         = $this->session->username;
        $this->i_level          = $this->session->userdata('i_level');
        $this->i_departement    = $this->session->userdata('i_departement');
        $this->id_company       = $this->session->userdata('id_company');

        $this->e_database       = $data[0]['e_database'];
        $this->id_primary       = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title']  = $data[0]['e_menu'];
        $this->global["folder"] = $data[0]["e_folder"];
        $this->global["title"]  = $data[0]["e_menu"];

        $this->load->model($this->global["folder"] . "/mmaster");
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
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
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

    public function get_jenis()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_jenis($cari);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" => $row->text,
            ];
        }
        echo json_encode($filter);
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

        $data = [
            "folder" => $this->global["folder"],
            "title" => "Tambah " . $this->global["title"],
            "title_list" => "List " . $this->global["title"],
            'bagian' => $this->mmaster->bagian()->result(),
            "jenis" => $this->db->get("tr_jenis_konversi")->result(),
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
        ];

        $this->Logger->write("Membuka Menu Tambah " . $this->global["title"]);

        $this->load->view($this->global["folder"] . "/vformadd", $data);
    }

    public function get_stock()
    {
        header("Content-Type: application/json", true);
        $id_product     = $this->input->post('id_product');
        $d_document     = $this->input->post('d_document');
        $ibagian     = $this->input->post('ibagian');
        $data = $this->mmaster->get_stock($id_product, $ibagian, $d_document);
        $query  = array(
            'n_stock' => ($data->num_rows() > 0) ? $data->row()->n_saldo_akhir : 0,
        );
        echo json_encode($query);
    }

    public function get_product()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $products = to_pg_array(json_decode($this->input->get('products')));
        $data = $this->mmaster->get_product($cari, $products);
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

        $d_document =  formatYmd($this->input->post('d_document'));
        $ibagian =  $this->input->post('ibagian');
        // $e_remark =  $this->input->post('e_remark');

        /**@params Array $item */
        $items = $this->input->post('item');

        $this->db->trans_begin();

        /** info */
        $id_company = $this->id_company;

        $list_id_product_header = [];
        $list_id_header = [];
        
        foreach ($items as $item) {
            $id_jenis_konversi = $item['id_jenis_konversi'];
            $index_header_based_jenis_konversi = ($id_jenis_konversi == '1') ? 0 : 1;
            $index_item_based_jenis_konversi = ($id_jenis_konversi == '1') ? 1 : 0;
            $e_info = $item[$index_header_based_jenis_konversi][0]['e_info'];
            $id_product_base = $item[$index_header_based_jenis_konversi][0]["id_product_base$e_info"];
            $n_qty = $item[$index_header_based_jenis_konversi][0]["n_qty$e_info"];
            $e_remark = $item[$index_header_based_jenis_konversi][0]["e_remark$e_info"];

            $i_document = $this->mmaster->runningnumber(date('ym', strtotime($d_document)), $ibagian);

            array_push($list_id_product_header, $id_product_base);
            
            $this->mmaster->insert_header($id_product_base, $id_jenis_konversi, $i_document, $d_document, $ibagian, $n_qty, $e_remark, $id_company);
            $insert_id = $this->db->insert_id();

            array_push($list_id_header, $insert_id);
            
            foreach($item[$index_item_based_jenis_konversi] as $row) {
                $e_info_item = $row['e_info'];
                $id_product_base_item = $row["id_product_base$e_info_item"];
                $n_qty_item = $row["n_qty$e_info_item"];
                $e_remark_item = $row["e_remark$e_info_item"];
                $this->mmaster->insert_item($insert_id, $id_product_base_item, $n_qty_item, $e_remark_item);
            }
        }

        $query_product = $this->mmaster->get_product_base(to_pg_array($list_id_product_header));
        $product_base = $query_product->row();
        $id_string_agg = to_pg_array($list_id_header);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = [
                "sukses" => false,
            ];
        } else {
            $this->db->trans_commit();

            $data = [
                "sukses" => true,
                "kode" => "$product_base->i_product_base",
                "id" => $id_string_agg,
            ];
            $this->Logger->write("Simpan Data " . $this->global["title"] . " id : " . $id_string_agg);
        }
        echo json_encode($data);
        // $this->load->view("pesan", $data);
    }

    public function view()
    {
        $id = $this->uri->segment(4);

        $data_header = $this->mmaster->get_data_header($id)->row();
        $data_detail = $this->mmaster->get_data_detail($id)->result();

        $data = [
            "folder" => $this->global["folder"],
            "title" => "View " . $this->global["title"],
            "title_list" => "List " . $this->global["title"],
            'bagian' => $this->mmaster->bagian()->result(),
            "jenis" => $this->db->get("tr_jenis_konversi")->result(),
            "data_header" => $data_header,
            "data_detail" => $data_detail,
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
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

        $data_header = $this->mmaster->get_data_header($id)->row();
        $data_detail = $this->mmaster->get_data_detail($id)->result();

        $data = [
            "folder" => $this->global["folder"],
            "title" => "View " . $this->global["title"],
            "title_list" => "List " . $this->global["title"],
            'bagian' => $this->mmaster->bagian()->result(),
            "jenis" => $this->db->get("tr_jenis_konversi")->result(),
            "data_header" => $data_header,
            "data_detail" => $data_detail,
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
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

        $id = $this->input->post('id');
        $i_document =  $this->input->post('i_document');
        $d_document =  formatYmd($this->input->post('d_document'));
        $ibagian =  $this->input->post('ibagian');
        // $e_remark =  $this->input->post('e_remark');

        /**@params Array $item */
        $items = $this->input->post('item');

        $this->db->trans_begin();

        /** info */
        $id_company = $this->id_company;

        $list_id_product_header = [];
        $list_id_header = [];
        
        foreach ($items as $item) {
            $id_jenis_konversi = $item['id_jenis_konversi'];
            $index_header_based_jenis_konversi = ($id_jenis_konversi == '1') ? 0 : 1;
            $index_item_based_jenis_konversi = ($id_jenis_konversi == '1') ? 1 : 0;
            $e_info = $item[$index_header_based_jenis_konversi][0]['e_info'];
            $id_product_base = $item[$index_header_based_jenis_konversi][0]["id_product_base$e_info"];
            $n_qty = $item[$index_header_based_jenis_konversi][0]["n_qty$e_info"];
            $e_remark = $item[$index_header_based_jenis_konversi][0]["e_remark$e_info"];

            // $i_document = $this->mmaster->runningnumber(date('ym', strtotime($d_document)), $ibagian);

            array_push($list_id_product_header, $id_product_base);
            
            $this->mmaster->update_header($id, $id_product_base, $id_jenis_konversi, $i_document, $d_document, $ibagian, $n_qty, $e_remark, $id_company);

            array_push($list_id_header, $id);

            $this->mmaster->delete_detail($id);
            
            foreach($item[$index_item_based_jenis_konversi] as $row) {
                $e_info_item = $row['e_info'];
                $id_product_base_item = $row["id_product_base$e_info_item"];
                $n_qty_item = $row["n_qty$e_info_item"];
                $e_remark_item = $row["e_remark$e_info_item"];
                $this->mmaster->insert_item($id, $id_product_base_item, $n_qty_item, $e_remark_item);
            }
        }

        $query_product = $this->mmaster->get_product_base(to_pg_array($list_id_product_header));
        $product_base = $query_product->row();
        $id_string_agg = to_pg_array($list_id_header);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = [
                "sukses" => false,
            ];
        } else {
            $this->db->trans_commit();

            $data = [
                "sukses" => true,
                "kode" => "$product_base->i_product_base",
                "id" => $id_string_agg,
            ];
            $this->Logger->write("Simpan Data " . $this->global["title"] . " id : " . $id_string_agg);
        }
        echo json_encode($data);
        // $this->load->view("pesan", $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {

        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
        $this->db->trans_begin();
        /* if ($istatus == '6') {
            $this->mmaster->updatesisa($id);
            $this->mmaster->simpanjurnal($id, $this->global['title']);
        } */
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode(true);
        }
    }

    /*----------  MEMBUKA MENU FORM APPROVE  ----------*/

    public function approval()
    {
        $id = $this->uri->segment(4);
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data_header = $this->mmaster->get_data_header($id)->row();
        $data_detail = $this->mmaster->get_data_detail($id)->result();

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            "jenis" => $this->db->get("tr_jenis_konversi")->result(),
            "data_header" => $data_header,
            "data_detail" => $data_detail,
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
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

    public function validate_bundling_product()
    {
        $id_product_base = $this->input->get('id_product_base');

        $result = [
            'status' => true,
        ];

        $query = $this->mmaster->validate_bundling_product($id_product_base);
        if ($query->num_rows() >= 1) {

            $product = $query->row();

            $result = [
                'status' => false,
                'message' => "Bundling untuk produk [$product->i_product_base $product->e_product_basename] sudah ada"
            ];
        }

        echo json_encode($result);
    }
}

/* End of file Cform.php */