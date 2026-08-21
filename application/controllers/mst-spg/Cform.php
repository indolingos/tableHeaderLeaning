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
    public $i_menu = "2010308";

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->id_company = $this->session->id_company;

        $this->load->model($this->global['folder'].'/mmaster');
    }
    

    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vform', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu,$this->global['folder']);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
        );

        $this->Logger->write('Membuka Menu Tambah Data '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $i_spg = strtoupper($this->input->post('i_spg', TRUE));
        $e_spg_name = $this->input->post('e_spg_name', TRUE);
        $id_area = $this->input->post('id_area', TRUE);
        $e_telepon = $this->input->post('e_telepon', TRUE);
        $e_alamat = $this->input->post('e_alamat', TRUE);

        if ($this->mmaster->cek_spg($i_spg) > 0) {
            echo json_encode([
                'sukses' => false,
                'message'  => 'Kode SPG sudah terdaftar.'
            ]);
            return;
        }

        $this->db->trans_begin();

        $this->mmaster->simpan($i_spg, $e_spg_name, $id_area, $e_telepon, $e_alamat);

        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message'  => 'Data SPG Gagal Diperbarui :('
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses' => true,
                'message'  => 'Data SPG Berhasil Diperbarui.'
            );
        }

        echo json_encode($data); 
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->getData($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformupdate', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $i_spg = strtoupper($this->input->post('i_spg', TRUE));
        $e_spg_name = $this->input->post('e_spg_name', TRUE);
        $id_area = $this->input->post('id_area', TRUE);
        $e_telepon = $this->input->post('e_telepon', TRUE);
        $e_alamat = $this->input->post('e_alamat', TRUE);;

        if ($this->mmaster->cek_spg($i_spg, $id) > 0) {
            echo json_encode([
                'sukses' => false,
                'message'  => 'Kode SPG sudah terdaftar.'
            ]);
            return;
        }

        $this->db->trans_begin();

        $this->mmaster->update($id, $i_spg, $e_spg_name, $id_area, $e_telepon, $e_alamat);

        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Master SPG Gagal Diperbarui :('
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Update Data '.$this->global['title']);
            $data = array(
                'sukses' => true,
                'message' => 'Data Master SPG Berhasil Diperbarui.'
            );
        }

        echo json_encode($data); 
    }

    public function view()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->getData($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id=='') {
            $id = $this->uri->segment(4);
        }
        if ($id!='') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if($this->db->trans_status()=== False){
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status '.$this->global['title'].' Id : '.$id);
                echo json_encode($data);
            }
        }
    }

    public function getArea()
    {
        $filter = [];
        
        $cari = $this->input->get('q');

        $data = $this->mmaster->getArea($cari);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_area . ' - ' . $row->e_area,
                    'datas' => $row
                );
            }
        }

        echo json_encode($filter);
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
            ->setCellValue("A2", "TEMPLATE SPG")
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
            'Kode SPG',
            'Nama SPG',
            'Area',
            'Telp',
            'Alamat',
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h3", "Keterangan: Baris berwarna KUNING adalah contoh pengisian, Lanjukan Pengisian Data Dibaris Kedua dst.");
        $sheet->mergeCells("A$h3:" . $abjad[count($header)-1] . $h3);
        $sheet->getStyle("A$h3")->getFont()->setItalic(true);
        $sheet->getStyle("A$h3")->getFont()->setSize(9);

        $sheet->setCellValue("A$h4", "Informasi: Kolom Area Diwajibkan Copy Paste Dari Sheet Area yang tersedia");
        $sheet->mergeCells("A$h4:" . $abjad[count($header)-1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(9);

        $sheet->setCellValue("A$h5", "Pastikan Kode SPG Belum Pernah Terdaftar Sebelumnya.");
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
        $sheet->setTitle('SPG');
        
        /* SET WIDTH */
        $widths = [5,20,30,20,15,55];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /* CONTOH */
        $x = 8;   
        $y = 38; // BATAS BARIS YANG DI SIAPKAN UNTUK DI ISI USER

        $contoh = [
            1,
            'SPG001',
            'Puan Maharani',
            '34 - JAWA BARAT',
            '0812XXXXXXX',
            'Jl. Industri I No.1, Utama, Kec. Cimahi Sel., Kota Cimahi, Jawa Barat 40234'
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
        $sheet->getStyle("$abjad[1]$x:$abjad[5]$y")
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);


        /** SHEET 2 AREA */
        $sheetArea = $spreadsheet->createSheet();
        $sheetArea->setTitle('AREA');

        /* TITLE */
        $sheetArea->setCellValue('A1', 'DAFTAR AREA');
        $sheetArea->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetArea->setCellValue('A3', 'List Area');

        /* QUERY */
        $area = $this->db->query("
            select i_area, concat(id, ' - ', e_area) as e_area
            from tr_area
            where {$this->id_company} = any(id_company)
            and f_status is true
        ");

        /* DATA */
        $rowArea = 4;
        foreach ($area->result() as $r) {
            $sheetArea->setCellValueExplicit(
                "A$rowArea",
                $r->e_area,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowArea++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowArea > 4) {

            $sheetArea->duplicateStyle(
                $sharedStyle2,
                "A3:A" . ($rowArea-1)
            );

            $sheetArea->getStyle("A4:A" . ($rowArea-1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetArea->getStyle('A3:A3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetArea->getStyle('A3:A3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetArea->getColumnDimension('A')->setWidth(35);

        /** KUNCI */
        $protection = $sheetArea->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 2 AREA */

        $spreadsheet->setActiveSheetIndex(0);

        $nama_file = "Template_SPG.xls";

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
        
            $i_spg      = trim($sheet->getCell("B$row")->getValue());
            $e_spg_name = trim($sheet->getCell("C$row")->getValue());
            $area       = trim($sheet->getCell("D$row")->getValue());
            $telp       = trim($sheet->getCell("E$row")->getValue());
            $address    = trim($sheet->getCell("F$row")->getValue());

            if ($i_spg == '' && $e_spg_name == '' && $area == '') continue;
        
            /* ================= VALIDASI KODE SPG ================= */
            if ($i_spg != '') {

                $check = $this->db->query("
                    select id, i_spg
                    from tr_spg
                    where i_spg = ?
                    and id_company = ?
                ", [$i_spg, $this->id_company]);

                if ($check->num_rows() > 0) {
                    $f_valid = 'f';
                }

            } else {
                $f_valid = 'f';
            }

            $id_area = null;
            if ($area != '') {
                $areas = explode(' - ', $area);
                $id_area = trim($areas[0] ?? '');
                $area = trim($areas[1] ?? '');
        
                $cekArea = $this->db->query(
                    "select id from tr_area where id = ?",
                    [$id_area]
                );
        
                if ($cekArea->num_rows() == 0) {
                    $f_valid = 'f';
                }
            } else {
                $f_valid = 'f';
            }

            if ($e_spg_name == '') {
                $f_valid = 'f';
            }
        
            /* ================= SIMPAN KE ARRAY ================= */
        
            $data[] = [
                'row'         => $row,
                'i_spg'       => $i_spg,
                'e_spg_name'  => $e_spg_name,
                'id_area'     => $id_area,
                'area'        => $area,
                'e_telepon'   => $telp,
                'e_alamat'    => $address,
                'f_valid'     => $f_valid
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

        $f_valid    = $this->input->post('f_valid');
        $i_spg      = $this->input->post('i_spg');
        $e_spg_name = $this->input->post('e_spg_name');
        $id_area    = $this->input->post('id_area');
        $e_telepon = $this->input->post('e_telepon');
        $e_alamat   = $this->input->post('e_alamat');
        
        $this->db->trans_begin();

        foreach ($i_spg as $i => $harga) {

            if ($f_valid[$i] != 't') continue;

            $insert = [
                'id_company' => $this->id_company,
                'i_spg'      => $i_spg[$i],
                'e_spg_name' => $e_spg_name[$i],
                'id_area'    => $id_area[$i],
                'e_telepon'  => $e_telepon[$i],
                'e_alamat'   => $e_alamat[$i],
            ];

            $this->db->insert('tr_spg', $insert);
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data SPG Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data SPG Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }
}

/* End of file Cform.php */