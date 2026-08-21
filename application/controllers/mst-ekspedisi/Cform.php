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
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Cform extends CI_Controller
{
    public $global = [];
    public $i_menu = "2010307";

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
        $data = [
            "folder" => $this->global["folder"],
            "title" => $this->global["title"],
        ];

        $this->Logger->write("Membuka Menu " . $this->global["title"]);

        $this->load->view($this->global["folder"] . "/vformlist", $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global["folder"]);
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
            "area" => $this->db->get("tr_area")->result(),
        ];

        $this->Logger->write("Membuka Menu Tambah " . $this->global["title"]);

        $this->load->view($this->global["folder"] . "/vformadd", $data);
    }

    public function get_area()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_area_all($cari);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" =>  $row->i_area . ' - ' . $row->e_area,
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

        $i_sl_ekspedisi = $this->input->post('i_sl_ekspedisi');
        $e_sl_ekspedisi = $this->input->post('e_sl_ekspedisi');
        $e_sl_ekspedisi_address = $this->input->post('e_sl_ekspedisi_address');
        $e_sl_ekspedisi_city = $this->input->post('e_sl_ekspedisi_city');
        $e_sl_ekspedisi_phone = $this->input->post('e_sl_ekspedisi_phone');
        $e_sl_ekspedisi_fax = $this->input->post('e_sl_ekspedisi_fax');

        /**@params Array $item */
        $items = $this->input->post('item');

        $this->db->trans_begin();

        /** info */
        $id_company = $this->id_company;

        $this->mmaster->insert_header($i_sl_ekspedisi, $e_sl_ekspedisi, $e_sl_ekspedisi_address, $e_sl_ekspedisi_city, $e_sl_ekspedisi_phone, $e_sl_ekspedisi_fax, $id_company);
        $insert_id = $this->db->insert_id();

        foreach ($items as $item) {
            $id_area = $item['id_area'];
            $this->mmaster->insert_item($insert_id, $id_area);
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
                "kode" => $i_sl_ekspedisi
            ];
            $this->Logger->write("Simpan Data " . $this->global["title"] . " id_sl_ekspedisi : " . $insert_id);
            
        }
        $this->load->view("pesan", $data);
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
            "data_header" => $data_header,
            "data_detail" => $data_detail,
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
            "data_header" => $data_header,
            "data_detail" => $data_detail,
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
        $i_sl_ekspedisi = $this->input->post('i_sl_ekspedisi');
        $e_sl_ekspedisi = $this->input->post('e_sl_ekspedisi');
        $e_sl_ekspedisi_address = $this->input->post('e_sl_ekspedisi_address');
        $e_sl_ekspedisi_city = $this->input->post('e_sl_ekspedisi_city');
        $e_sl_ekspedisi_phone = $this->input->post('e_sl_ekspedisi_phone');
        $e_sl_ekspedisi_fax = $this->input->post('e_sl_ekspedisi_fax');
        $id_company = $this->id_company;

        /**@params Array $item */
        $items = $this->input->post('item');

        $this->db->trans_begin();

        /** info */
        $this->mmaster->update_header($id, $i_sl_ekspedisi, $e_sl_ekspedisi, $e_sl_ekspedisi_address, $e_sl_ekspedisi_city, $e_sl_ekspedisi_phone, $e_sl_ekspedisi_fax, $id_company);

        $this->mmaster->delete_detail($id);


        foreach ($items as $item) {
            $id_area = $item['id_area'];
            $this->mmaster->insert_item($id, $id_area);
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
                "kode" => $i_sl_ekspedisi
            ];
            $this->Logger->write("Update Data " . $this->global["title"] . " id_sl_ekspedisi : " . $id);
            
        }
        $this->load->view("pesan", $data);
    }

    public function validate_area()
    {
        $id_area = $this->input->get('id_area');

        $result = [
            'status' => true,
        ];

        $query = $this->mmaster->validate_area($id_area);
        if ($query->num_rows() >= 1) {

            $area = $query->row();

            $result = [
                'status' => false,
                'message' => "Area [$area->e_area] sudah ada"
            ];
        }

        echo json_encode($result);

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
            ->setCellValue("A2", "Template Master Ekspedisi")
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
            'Kode Ekspedisi',
            'Nama Ekspedisi',
            'Alamat Ekspedisi',
            'Kota Ekspedisi',
            'Telp Ekspedisi',
            'Fax Ekspedisi',
            'Kode Area'
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h3", "Keterangan: Baris berwarna KUNING adalah contoh pengisian, Lanjukan Pengisian Data Dibaris Kedua dst.");
        $sheet->mergeCells("A$h3:" . $abjad[count($header)-1] . $h3);
        $sheet->getStyle("A$h3")->getFont()->setItalic(true);
        $sheet->getStyle("A$h3")->getFont()->setSize(9);

        $sheet->setCellValue("A$h4", "Informasi: Kode Ekspedisi Bersifat Unik (Tidak Boleh Duplikat)");
        $sheet->mergeCells("A$h4:" . $abjad[count($header)-1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(9);

        $sheet->setCellValue("A$h5", "Ketentuan: Kolom Kode Area di isi oleh kode area yang tersedia di sheet area, jika memiliki lebih dari 1 area, maka pisahkan oleh koma(,) seperti pada contoh.");
        $sheet->mergeCells("A$h5:" . $abjad[count($header)-1] . $h5);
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
        $sheet->setTitle('Template Master Ekspedisi');
        
        /* SET WIDTH */
        $widths = [5,15,25,30,20,15,15,20,25];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /* CONTOH */
        $x = 8;   
        $y = 48; // BATAS BARIS YANG DI SIAPKAN UNTUK DI ISI USER

        $contoh = [
            1,
            'EKSB0001',
            'PT BARAKA SARANA TAMA',
            'Bandung Desa Kopo Kec. Bojongloa Kaler Kab. Bandung Prov. Jawa Barat',
            'Bandung',
            '081313724646',
            0,
            '01,02'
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

        /** FORMAT TANGGAL DI UBAH TEXT */
        $sheet->getStyle("$abjad[1]$x:$abjad[3]$y")
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        $sheet->getStyle("$abjad[7]$x:$abjad[7]$y")
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

        /** SHEET 2 AREA */
        $sheetArea = $spreadsheet->createSheet();
        $sheetArea->setTitle('Area');

        /* TITLE */
        $sheetArea->setCellValue('A1', 'DAFTAR AREA');
        $sheetArea->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheetArea->mergeCells("A1:B1");

        /* HEADER */
        $sheetArea->setCellValue('A3', 'Kode AREA');
        $sheetArea->setCellValue('B3', 'Nama AREA');

        /* QUERY */
        $area = $this->db->query("
            select i_area, e_area as e_area_name, concat(id, ' ~ ', e_area) as e_area from tr_area where $this->id_company = any(id_company) and f_status is true
        ");

        /* DATA */
        $rowArea = 4;
        foreach ($area->result() as $r) {
            $sheetArea->setCellValueExplicit(
                "A$rowArea",
                $r->i_area,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $sheetArea->setCellValueExplicit(
                "B$rowArea",
                $r->e_area_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowArea++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowArea > 4) {

            $sheetArea->duplicateStyle(
                $sharedStyle2,
                "A3:B" . ($rowArea-1)
            );

            $sheetArea->getStyle("A4:B" . ($rowArea-1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetArea->getStyle('A3:B3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetArea->getStyle('A3:B3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetArea->getColumnDimension('A')->setWidth(10);
        $sheetArea->getColumnDimension('B')->setWidth(40);

        /** KUNCI */
        $protection = $sheetArea->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 2 AREA */

        $spreadsheet->setActiveSheetIndex(0);

        $nama_file = "Template_MasterEkspedisi.xls";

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
        
            $i_ekspedisi    = trim($sheet->getCell("B$row")->getValue());
            $e_ekspedisi    = trim($sheet->getCell("C$row")->getValue());
            $e_address      = trim($sheet->getCell("D$row")->getValue());
            $e_city      = trim($sheet->getCell("E$row")->getValue());
            $e_telp      = trim($sheet->getCell("F$row")->getValue());
            $e_fax      = trim($sheet->getCell("G$row")->getValue());
            $area      = trim($sheet->getCell("H$row")->getValue());
            
            if ($i_ekspedisi == '' && $e_ekspedisi == '') continue;
        
            /* ================= CHECK DUPLIKAT ================= */
            
            if ($i_ekspedisi != '') {

                $check = $this->db->query("
                    select 1
                    from tr_sl_ekspedisi
                    where i_sl_ekspedisi = ?
                    and id_company = ?
                ", [$i_ekspedisi, $this->id_company]);

                if ($check->num_rows() > 0) {
                    $f_valid = 'f';
                }
            } else {
                $f_valid = 'f';
            }

            /** AREA */
            $detailArea = [];
            if ($area != '') {

                $areas = explode(',', $area);
                foreach ($areas as $a) {

                    if ($a === '') {
                        $f_valid = 'f';
                        continue;
                    }

                    $detail = $this->db->query("
                        SELECT 
                            a.id,
                            a.i_area,
                            a.e_area
                        FROM tr_area a
                        WHERE a.i_area = ?
                        AND ? = any(a.id_company)
                    ", [$a, $this->id_company])->row();

                    if ($detail) {
                        $detailArea[] = $detail;
                    } else {
                        $f_valid = 'f';
                    }
                }
            } else {
                $f_valid = 'f';
            }
        
            /* ================= SIMPAN KE ARRAY ================= */
        
            $data[] = [
                'row'           => $row,
                'detailArea'    => $detailArea,
                'area'          => $area,
                'i_ekspedisi'   => $i_ekspedisi,
                'e_ekspedisi'   => $e_ekspedisi,
                'e_address'     => $e_address,
                'e_city'        => $e_city,
                'e_telp'        => $e_telp,
                'e_fax'         => $e_fax,
                'f_valid'       => $f_valid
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
            $this->global['folder'].'/vformreviewexport',
            $viewdata,
            true
        );
    }

    public function actUpload()
    {
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $f_valid        = $this->input->post('f_valid');
        $i_ekspedisi    = $this->input->post('i_ekspedisi');
        $e_ekspedisi    = $this->input->post('e_ekspedisi');
        $e_address      = $this->input->post('e_address');
        $e_city         = $this->input->post('e_city');
        $e_telp         = $this->input->post('e_telp');
        $e_fax          = $this->input->post('e_fax');
        $area           = $this->input->post('area');
        
        $this->db->trans_begin();
    
        foreach ($i_ekspedisi as $i => $ekspedisi) {

            if ($f_valid[$i] != 't') continue;
    
            $insert = [
                'i_sl_ekspedisi'            => $ekspedisi,
                'e_sl_ekspedisi'            => $e_ekspedisi[$i],
                'e_sl_ekspedisi_address'    => $e_address[$i],
                'e_sl_ekspedisi_city'       => $e_city[$i],
                'e_sl_ekspedisi_phone'      => $e_telp[$i],
                'e_sl_ekspedisi_fax'        => $e_fax[$i],
                'id_company'                => $this->id_company,
                'd_entry'                   => 'now()'
            ];
            $this->db->insert('tr_sl_ekspedisi', $insert);
            $id = $this->db->insert_id();

            if (!empty($area[$i])) {
                $areas = explode(',', $area[$i]);
            
                foreach ($areas as $a) {

                    $idarea = $this->db->query("
                        SELECT id 
                        FROM tr_area
                        WHERE i_area = ?
                        AND ? = ANY(id_company)
                    ", [$a, $this->id_company])->row();

                    if (!$idarea) continue;

                    $item = [
                        'id_sl_ekspedisi' => $id,
                        'id_area' => $idarea->id
                    ];
                    $this->db->insert('tr_sl_ekspedisi_item', $item);
                }
            }
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Master Ekspedisi Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Master Ekspedisi Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }
}

/* End of file Cform.php */