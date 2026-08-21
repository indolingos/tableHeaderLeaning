<?php
defined('BASEPATH') OR exit('No direct script access allowed');


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class Cform extends CI_Controller {

    public $global = array();
    // public $i_menu = '210150501';
    public $i_menu = '2040206';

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
        $this->id_company = $this->session->userdata('id_company');
        $this->load->library('fungsi');

        $this->load->model($this->global['folder'].'/mmaster');
    }   

    public function index()
    {
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom' => date('Y-m-01'),
            'dto' => date('Y-m-d'),
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformmain', $data);
    }

    public function get_list_area(){
        $filter = [];

        $search = str_replace("'", "", $this->input->get('search'));
        $data = $this->mmaster->get_list_area($this->id_company, $search);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => "$row->i_area - $row->e_area",
            );
        }
        echo json_encode($filter);
    }

    

    public function view(){

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $id_company = $this->session->userdata('id_company');
        $ibagian    = $this->input->post("ibagian",true);
        $jnsbarang  = $this->input->post("jnsbarang",true);
        $ikelompok  = $this->input->post("ikelompok",true);

        $awal = DateTime::createFromFormat('d-m-Y', $this->input->post("dfrom",true));
        $akhir   = DateTime::createFromFormat('d-m-Y', $this->input->post("dto",true));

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
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'bagian'        => $this->mmaster->bacabagian($ibagian)->row(),
            'dfrom'         => $this->input->post("dfrom",true),
            'dto'           => $this->input->post("dto",true),
            'kategori'      => $this->mmaster->kategoribarang($ikelompok, $id_company)->row(),
            'jenis'         => $this->mmaster->jenisbarang($jnsbarang, $id_company)->row(),
            'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang)->result(),
        );
        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function cetak(){

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $id_company = $this->session->userdata('id_company');
        $ibagian    = $this->uri->segment(4);
        $bagian = ($ibagian=='null') ? '' : $ibagian ;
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
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'bagian'        => $this->mmaster->bacabagian($ibagian)->row(),
            'i_bagian'      => $bagian,
            'dfrom'         => $this->uri->segment(7),
            'dto'           => $this->uri->segment(8),
            'kategori'      => $this->mmaster->kategoribarang($ikelompok, $id_company)->row(),
            'jenis'         => $this->mmaster->jenisbarang($jnsbarang, $id_company)->row(),
            'data'          => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $bagian, $ikelompok, $jnsbarang),
            'saldo'         => $this->mmaster->get_saldo($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $bagian)->row(),
            // 'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $bagian, $ikelompok, $jnsbarang)->result(),
        );
        $this->Logger->write('Membuka Menu Cetak '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformprint', $data);
    }

    public function data()
    {
        $dfrom = $this->uri->segment(4);
        $dfrom = date('Y-m-d', strtotime($dfrom));

        $dto = $this->uri->segment(5);
        $dto = date('Y-m-d', strtotime($dto));

        $id_area = $this->uri->segment(6);

        if (intval($id_area) <= 0) {
            $id_area = 0;
        }

        echo $this->mmaster->data($dfrom, $dto, $id_area);
    }

    public function export()    
    {
        $dfrom = $this->uri->segment(4);
        $dto = $this->uri->segment(5);
        $text_periode = "$dfrom s/d $dto";
        $text_area = "Semua Area";
        
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));

        $id_area = $this->uri->segment(6);

        if (intval($id_area) <= 0) {
            $id_area = 0;
        }

        if ($id_area > 0) {
            $query = $this->mmaster->get_area($id_area);
            $text_area = 'Area ' . $query->row()->e_area;
        }

        $company = $this->mmaster->get_company($this->id_company)->row();        
        $query =  $this->mmaster->export($dfrom, $dto, $id_area);
        
        $spreadsheet  = new Spreadsheet;
        $sharedStyleTitle = new Style();
        $sharedStyleHeader = new Style();
        $sharedStyleBody = new Style();

        $sharedStyleTitle->applyFromArray(
            [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
          );

        $sharedStyleHeader->applyFromArray(
          [
            'borders' => 
            [
              'bottom' => ['borderStyle' => Border::BORDER_HAIR],
              'right' => ['borderStyle' => Border::BORDER_HAIR],
              'left' => ['borderStyle' => Border::BORDER_HAIR],
              'top' => ['borderStyle' => Border::BORDER_HAIR]
            ],
            'font' => [
                'bold'  => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFACEAA4']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
          ]
        );

        $sharedStyleBody->applyFromArray(
            [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'bottom' => ['borderStyle' => Border::BORDER_HAIR],
                    'right' => ['borderStyle' => Border::BORDER_HAIR],
                    'left' => ['borderStyle' => Border::BORDER_HAIR],
                    'top' => ['borderStyle' => Border::BORDER_HAIR]
                ],
            ]
        );
        

        $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A1', 'Laporan Kartu Piutang')
                    ->setCellValue('A2', "Periode $text_periode, $text_area")
                    ->setCellValue('A3', $company->name)
                    ->setCellValue('A5', 'No.')
                    ->setCellValue('B5', 'Kode Lang')
                    ->setCellValue('C5', 'Customer')
                    ->setCellValue('D5', 'Saldo Awal')
                    ->setCellValue('E5', 'Penjualan')
                    ->setCellValue('F5', 'Alokasi BM')
                    ->setCellValue('G5', 'Alokasi KN Retur')
                    ->setCellValue('H5', 'Alokasi KN')
                    ->setCellValue('I5', 'Alokasi HL')
                    ->setCellValue('J5', 'Saldo Akhir');

        $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:J2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:J3");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyleTitle, 'A1:J1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyleTitle, 'A2:J2');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyleTitle, 'A3:J3');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyleHeader, 'A5:J5');

        $kolom = 6;
        $nomor = 1;
        $nol = 0;
        foreach($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $kolom, $nol +1)
                        ->setCellValue('B' . $kolom, $row->i_customer)
                        ->setCellValue('C' . $kolom, $row->e_customer_name)
                        ->setCellValue('D' . $kolom, $row->v_saldo_awal)
                        ->setCellValue('E' . $kolom, $row->v_nota)
                        ->setCellValue('F' . $kolom, $row->v_alokasi_bm)
                        ->setCellValue('G' . $kolom, $row->v_alokasi_kn_retur)
                        ->setCellValue('H' . $kolom, $row->v_alokasi_kn)
                        ->setCellValue('I' . $kolom, $row->v_alokasi_hl)
                        ->setCellValue('J' . $kolom, $row->v_saldo_akhir);

            $spreadsheet
                ->getActiveSheet()
                ->duplicateStyle($sharedStyleBody, "A$kolom:J$kolom");

            $spreadsheet
                ->getActiveSheet()
                ->getStyle("D$kolom:J$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

            $kolom++;
            $nomor++;
            $nol++;
        }

        /** summary */
        $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $kolom, '#')
                        ->setCellValue('B' . $kolom, 'Total')
                        ->setCellValue('C' . $kolom, '')
                        ->setCellValue('D' . $kolom, "=SUM(D5:D".($kolom-1).")")
                        ->setCellValue('E' . $kolom, "=SUM(E5:E".($kolom-1).")")
                        ->setCellValue('F' . $kolom, "=SUM(F5:F".($kolom-1).")")
                        ->setCellValue('G' . $kolom, "=SUM(G5:G".($kolom-1).")")
                        ->setCellValue('H' . $kolom, "=SUM(H5:H".($kolom-1).")")
                        ->setCellValue('I' . $kolom, "=SUM(I5:I".($kolom-1).")")
                        ->setCellValue('J' . $kolom, "=SUM(J5:J".($kolom-1).")");
        $spreadsheet
            ->getActiveSheet()
            ->duplicateStyle($sharedStyleHeader, "A$kolom:J$kolom");

        $spreadsheet
            ->getActiveSheet()
            ->getStyle("D$kolom:J$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

        
        foreach(range('A','J') as $columnID) {
            $spreadsheet->getActiveSheet()
            ->getColumnDimension($columnID)
            ->setAutoSize(true);
        }

        $writer = new Xls($spreadsheet);

        $nama_file = "laporan_kartu_piutang_".$text_periode.".xlsx";

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename='.$nama_file.'');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

}
/* End of file Cform.php */