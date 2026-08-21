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
    public $i_menu = "2090232";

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

    public function get_list_product_wip()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_list_product_wip($cari);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" => "$row->i_product_wip - $row->e_product_wipname - $row->e_color_name - $row->e_size_name",
                "userdata" => $row
            ];
        }
        echo json_encode($filter);
    }

    public function get_list_material()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $id_product_wip = (int) $this->input->get('id_product_wip');
        $query = $this->mmaster->get_list_material($id_product_wip, $cari);
        foreach ($query->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" => "$row->i_material - $row->e_material_name",
                "userdata" => $row
            ];
        }
        echo json_encode($filter);
    }

    public function get_list_bagian_panel()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $id_product_wip = (int) $this->input->get('id_product_wip');
        $id_material = (int) $this->input->get('id_material');
        $d_document = $this->input->get('d_document');
        $d_document = formatYmd($d_document);
        $i_bagian = $this->input->get('i_bagian');
        $query = $this->mmaster->get_list_bagian_panel($id_product_wip, $id_material, $d_document, $i_bagian, $cari);
        foreach ($query->result() as $row) {
            $filter[] = [
                "id" => $row->bagian,
                "text" => "$row->bagian",
                "userdata" => $row
            ];
        }
        echo json_encode($filter);
    }

    public function get_list_marker()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $id_product_wip = (int) $this->input->get('id_product_wip');
        $id_material = (int) $this->input->get('id_material');
        $bagian = $this->input->get('bagian');
        $query = $this->mmaster->get_list_marker($id_product_wip, $id_material, $bagian, $cari);
        foreach ($query->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" => "$row->e_marker_name"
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

        $i_document = $this->input->post('i_document');
        $d_document = formatYmd($this->input->post('d_document'));
        $i_bagian = $this->input->post('i_bagian');
        $e_remark = $this->input->post('e_remark');
        $id_product_wip = $this->input->post('id_product_wip');
        $id_material = $this->input->post('id_material');
        $bagian = $this->input->post('bagian');
        $i_panel = $this->input->post('i_panel');
        $n_quantity = $this->input->post('n_quantity');
        $id_marker = $this->input->post('id_marker');

        /** override running number */
        $i_document = $this->mmaster->running_number($d_document, $i_bagian);
        // $file = $_FILES['file'];

        /**@params Array $item */
        $items = $this->input->post('items');

        // 2. Konfigurasi Upload File
        $config['upload_path']   = "./import/panel_konversi/"; // Pastikan folder ini sudah ada dan writable
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 2048; // Maksimal 2MB (dalam Kilobyte)
        $config['encrypt_name']  = TRUE; // Opsional: Ubah nama file jadi random string agar tidak bentrok

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        $file_name = null;

        // 3. Proses Upload File
        if (!empty($_FILES['e_file_path']['name'])) {
            if ($this->upload->do_upload('e_file_path')) {
                $upload_data = $this->upload->data();
                $file_name   = $upload_data['file_name']; // Nama file yang berhasil diupload
            } else {
                // Jika upload gagal, return error ke frontend
                $error = $this->upload->display_errors('', '');
                echo json_encode(array(
                    'sukses'    => false,
                    'kode'      => $i_document,
                    'error_msg' => 'Gagal Upload: ' . $error
                ));
                return;
            }
        }

        if ($file_name == null) {
            echo json_encode(array(
                'sukses'    => false,
                'kode'      => $i_document,
                'error_msg' => 'File PDF Gagal diupload!'
            ));
            return;
        }

        $this->db->trans_begin(); 

        $this->mmaster->insert_header($i_bagian, $i_document, $d_document, $id_product_wip, $i_panel, $n_quantity, $e_remark, $file_name, $id_marker);
        $id_document = $this->db->insert_id();
        foreach ($items as $item) {
            $id_product_wip_item = $item['id_product_wip'];
            $i_panel_item = $item['i_panel'];
            $n_quantity_item = $item['n_quantity'];
            $id_marker = $item['id_marker'];
            $this->mmaster->insert_item($id_document, $id_product_wip_item, $i_panel_item, $n_quantity_item, $id_marker);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = [
                "sukses" => false,
            ];
        } else {
            $this->db->trans_commit();

            $data = [
                "sukses" => true,
                "kode" => "$i_document",
                "id" => $id_document,
            ];
            $this->Logger->write("Simpan Data " . $this->global["title"] . " id : " . $id_document);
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
        $i_document = $this->input->post('i_document');
        $d_document = formatYmd($this->input->post('d_document'));
        $i_bagian = $this->input->post('i_bagian');
        $e_remark = $this->input->post('e_remark');
        $id_product_wip = $this->input->post('id_product_wip');
        $id_material = $this->input->post('id_material');
        $bagian = $this->input->post('bagian');
        $i_panel = $this->input->post('i_panel');
        $n_quantity = $this->input->post('n_quantity');
        $id_marker = $this->input->post('id_marker');

        /**@params Array $item */
        $items = $this->input->post('items');

        // 2. Tangkap inputan untuk manajemen file
        $current_file = $this->input->post('current_file', TRUE);
        $delete_file  = $this->input->post('delete_file', TRUE);
        
        // Default: Set file_name dengan file lama
        $file_name    = $current_file; 
        $upload_path  = "./import/panel_konversi/"; // Pastikan path ini sama dengan saat fungsi Simpan/Add

        // ----------------------------------------------------
        // LOGIKA A: Jika user menekan tombol "Bersihkan"
        // ----------------------------------------------------
        if ($delete_file == '1') {
            // Hapus file fisik lama di server jika filenya ada
            if (!empty($current_file) && file_exists($upload_path . $current_file)) {
                unlink($upload_path . $current_file);
            }
            $file_name = null; // Set variabel ke null untuk disimpan di database
        }

        // ----------------------------------------------------
        // LOGIKA B: Jika user memilih/mengupload file BARU
        // ----------------------------------------------------
        if (!empty($_FILES['e_file_path']['name'])) {
            
            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'pdf';
            $config['max_size']      = 2048; // Maksimal 2MB
            $config['encrypt_name']  = TRUE; // Opsional: encrypt nama file

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('e_file_path')) {
                // Upload sukses. HAPUS file lama agar tidak menumpuk di server
                if (!empty($current_file) && file_exists($upload_path . $current_file)) {
                    unlink($upload_path . $current_file);
                }
                
                // Timpa variabel $file_name dengan nama file yang baru diupload
                $upload_data = $this->upload->data();
                $file_name   = $upload_data['file_name']; 
            } else {
                // Jika upload gagal, kembalikan pesan error ke frontend
                $error = $this->upload->display_errors('', '');
                echo json_encode(array(
                    'sukses'    => false,
                    'kode'      => $i_document,
                    'error_msg' => 'Gagal Upload: ' . $error
                ));
                return;
            }
        }

        $this->db->trans_begin();

        $this->mmaster->update_header($id, $i_bagian, $i_document, $d_document, $id_product_wip, $i_panel, $n_quantity, $e_remark, $file_name, $id_marker);
        $this->mmaster->delete_detail($id);
        foreach ($items as $item) {
            $id_product_wip_item = $item['id_product_wip'];
            $i_panel_item = $item['i_panel'];
            $n_quantity_item = $item['n_quantity'];
            $id_marker = $item['id_marker'];
            $this->mmaster->insert_item($id, $id_product_wip_item, $i_panel_item, $n_quantity_item, $id_marker);
        }


        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = [
                "sukses" => false,
            ];
        } else {
            $this->db->trans_commit();

            $data = [
                "sukses" => true,
                "kode" => "$i_document",
                "id" => $id,
            ];
            $this->Logger->write("Simpan Data " . $this->global["title"] . " id : " . $id);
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

    public function number()
    {
        $number = "";
        if ($this->input->post('d_document', TRUE) != '') {
            $d_document = $this->input->post('d_document', TRUE);
            $i_bagian = $this->input->post('i_bagian', TRUE);
            $number = $this->mmaster->running_number($d_document, $i_bagian);
        }
        echo json_encode($number);
    }
}

/* End of file Cform.php */