<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;*/
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\DataValidator;
use PhpOffice\PhpSpreadsheet\Comment;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Style\Protection;

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010502';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 11);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        /* validasi tambahan, cek selain MIS maka redirect */
        /* if($_SESSION['i_departement'] != '1'){
            redirect(base_url(),'refresh');
        } */

        $this->id_company = $this->session->id_company;

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->load->model($this->global['folder'].'/mmaster');
    }  

    public function index(){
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

        // $list_product_wip = $this->mmaster->get_list_product_wip($q='');
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => $dfrom,
            'dto'       => $dto,
            // 'list_product_wip' => $list_product_wip
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    function data(){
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

    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => ' List '.$this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagianpembuat()->result(),
            'number'        => "TF-".date('ym')."-123456"            
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function cekkode(){
        $data = $this->mmaster->cek_kode($this->input->post('kode',TRUE),$this->input->post('ibagian',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function number(){
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    public function kasbank(){
        $filter = [];
        $data   = $this->mmaster->kasbank(strtoupper($this->input->get('q')));
        if ($data->num_rows()>0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->id,
                    'text'  => $row->e_kas_name.' ('.$row->e_coa_name.')',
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

    public function kasbanktujuan(){
        $ikasbankaw = $this->input->post('ikasbankaw', TRUE);
        $query = $this->mmaster->kasbanktujuan($ikasbankaw);
        if($query->num_rows()>0) {
            $c  = "";
            $jenis = $query->result();
            foreach($jenis as $row) {
                $c.="<option value=".$row->id." >".$row->e_kas_name.' ('.$row->e_coa_name.')'."</option>";
            }
            $kop  = $c;
            echo json_encode(array(
                'kop'   => $kop
            ));
        }else{
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }


    public function simpan(){
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian        = $this->input->post('ibagian', TRUE);
        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument) {
            $tmp   = explode('-', $ddocument);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datedocument = $year . '-' . $month . '-' . $day;
        }
        $ikasbankaw      = $this->input->post('ikasbankaw', TRUE);
        $ikasbankak      = $this->input->post('ikasbankak', TRUE);
        $vnilai         = str_replace(',','',$this->input->post('vnilai',TRUE));
        $eremark      = $this->input->post('eremark', TRUE);

        if($ibagian != ''  && $idocument != ''){
            $cekkode = $this->mmaster->cek_kode($idocument, $ibagian);
            if($cekkode->num_rows()>0){
                $data = array(
                    'sukses' => false,
                    'kode' => "",
                );
            }else{
                $this->db->trans_begin();
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $idocument);
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id, $idocument, $datedocument, $ibagian, $ikasbankaw, $ikasbankak, $vnilai, $eremark);

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode' => "",
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $idocument,
                        'id'     => $id,
                    );
                }
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $dfrom      = $this->uri->segment(5);
        $dto        = $this->uri->segment(6);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],    
            'head'       => $this->mmaster->cek_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

     public function getcustomeredit(){
        $filter = [];

        $data   = $this->mmaster->customer(strtoupper($this->input->get('q')));
        if ($data->num_rows()>0) {
            $filter[] = array(
                    'id'    => 'ALL',
                    'text'  => "Semua Customer",
            );
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->id,
                    'text'  => $row->e_customer_name,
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

    function getitemcustomer_edit(){
        header("Content-Type: application/json", true);
        $icustomer      = $this->input->post('icustomer');
        $id            = $this->input->post('id');
        
        $data = $this->mmaster->getitemcustomer_edit($icustomer, $id);


        $dataa = array(
            'data'       => $data->result_array(),
            'dataitem'   => $this->mmaster->getitemcustomer_edit($icustomer, $id)->result_array(),
        );
        echo json_encode($dataa);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id             = $this->input->post('id', TRUE);
        $ibagian        = $this->input->post('ibagian', TRUE);
        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument) {
            $tmp   = explode('-', $ddocument);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datedocument = $year . '-' . $month . '-' . $day;
        }
        $ikasbankaw      = $this->input->post('ikasbankaw', TRUE);
        $ikasbankak      = $this->input->post('ikasbankak', TRUE);
        $vnilai         = str_replace(',','',$this->input->post('vnilai',TRUE));
        $eremark      = $this->input->post('eremark', TRUE);


        if($ibagian != ''  && $idocument != '' ){
            $this->db->trans_begin();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $idocument);
            $this->mmaster->updateheader($id, $idocument, $datedocument, $ibagian, $ikasbankaw, $ikasbankak, $vnilai, $eremark);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id,
                );
            }
            
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode (false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);

        $item_bahan_baku = []; $item_acc_jahit = []; $item_acc_packing = []; $item_jasa = []; $item_operasional = [];
        $item = $this->mmaster->get_data_item($id);
        foreach (@$item->result() as $row) {
            if ($row->i_kode_group_barang == 'GRB0001') {
                $item_bahan_baku[] = $row;
            }

            if ($row->i_kode_group_barang == 'GRB0005') {
                $item_acc_jahit[] = $row;
            }

            if ($row->i_kode_group_barang == 'GRB0004') {
                $item_acc_packing[] = $row;
            }
        }

        $data = [
            'id' => $id,
            'data' => $this->mmaster->get_data_header($id)->row(),
            'item' => $item,
            'item_bahan_baku' => $item_bahan_baku,
            'item_acc_jahit' => $item_acc_jahit,
            'item_acc_packing' => $item_acc_packing,
            'item_jasa' => $item_jasa,
            'item_operasional' => $item_operasional,
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto
        ];

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        
        $id         = $this->uri->segment(4);
        $dfrom      = $this->uri->segment(5);
        $dto        = $this->uri->segment(6);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom, 
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagianpembuat()->result(),
            'number'     => "TF-".date('ym')."-123456",          
            'head'       => $this->mmaster->cek_data($id)->row(),
        );


        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function export_excel()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);

        $spreadsheet = new Spreadsheet();
        $sharedStyleTitle = new Style();
        $sharedStyleTableHeader = new Style();
        
        $sharedStyleTitle->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 12,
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

        $sharedStyleTableHeader->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                    \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);


        $this->plot_data_excel($id, $spreadsheet);
    
        /* product identity for naming file */
        $query = $this->mmaster->get_data_header($id);
        $header = $query->row();
        $product = "$header->i_product_base $header->e_color_name $header->e_size_name $header->e_marker_name";
        $product = str_replace(" ", "_", $product);

               
        $writer = new Xlsx($spreadsheet);
        $nama_file = "HPP_" . $product . ".xlsx";
        // header("Content-Type: application/vnd.ms-excel");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");      
    }

    public function export_excel_rekap()
    {
        $spreadsheet = new Spreadsheet();
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();
        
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

        $query = $this->mmaster->export_excel_rekap();
        $spreadsheet->getActiveSheet()->setTitle("rekap");
       
        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);

        $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:J1");

        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "Harga Pokok Produksi (HPP)")
            ->setCellValue("A2", "Nomor HPP")
            ->setCellValue("B2", "Tanggal HPP")
            ->setCellValue("C2", "Kode")
            ->setCellValue("D2", "Nama Barang")
            ->setCellValue("E2", "Warna/Motif")
            ->setCellValue("F2", "Size")
            ->setCellValue("G2", "Marker")
            ->setCellValue("H2", "Nilai")
            ->setCellValue("I2", "Status")
            ->setCellValue("J2", "Status Harga")
            ->setCellValue("K2", "Tanggal Generate");

        $kolom = 3;
        $no = 1;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $status_harga = '';
                if ((int) $row->status_harga > 0) {
                    $status_harga = 'Harga Kosong : (' . $row->status_harga . ')';
                };

                $spreadsheet
                    ->setActiveSheetIndex(0)
                    ->setCellValue("A" . $kolom, $row->i_document)
                    ->setCellValue("B" . $kolom, $row->d_document)
                    ->setCellValue("C" . $kolom, $row->i_product_base)
                    ->setCellValue("D" . $kolom, $row->e_product_basename)
                    ->setCellValue("E" . $kolom, $row->e_color_name)
                    ->setCellValue("F" . $kolom, $row->e_size_name)
                    ->setCellValue("G" . $kolom, $row->e_marker_name)
                    ->setCellValue("H" . $kolom, $row->v_price)
                    ->setCellValue("I" . $kolom, $row->status)
                    ->setCellValue("J" . $kolom, $status_harga)
                    ->setCellValue("K" . $kolom, $row->d_entry);
               
                $kolom++;
                $no++;
            }
        }
        
        /** autofilter */
        $spreadsheet->getActiveSheet()->setAutoFilter("A2:J2");
       
        $writer = new Xlsx($spreadsheet);
        $nama_file = "Master_HPP_Rekap_" . date('Ymd_His') . ".xlsx";
        // header("Content-Type: application/vnd.ms-excel");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output"); 
    }

    public function get_list_product_wip()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->get_list_product_wip($cari);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->i_product_base. " ". $row->e_color_name . " " . $row->e_size_name . " " . $row->e_marker_name, 
                'userdata' => $row
            );
        }
        echo json_encode($filter);
    }

    public function get_list_product_marker()
    {
        $filter = [];
        $q = strtoupper($this->input->get('q'));
        // should be an array
        $id_product_wip = $this->input->get('id_product_wip');        
        $id_product_wip = join(',', $id_product_wip);

        $data = $this->mmaster->get_list_product_marker($q, $id_product_wip);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id_marker,
                'text' => $row->e_marker_name,
                'userdata' => $row
            );
        }
        echo json_encode($filter);
    }

    public function export_excel_rekap_detail()
    {
        // $id_product_wip = $this->input->get('id_product_wip'); // array
        // $id_marker = $this->input->get('id_marker');      // array
        $id_product_hpp = $this->input->get('id_product_hpp');
        $status = $this->input->get('status');
        
        // $id_product_wip = join(',', $id_product_wip);
        $id_product_hpp = join(',', $id_product_hpp);
        // $id_marker = join(',', $id_marker);
        
        // $query = $this->mmaster->get_list_export_excel_rekap_detail($id_product_wip, $id_marker, $status);
        $query = $this->mmaster->get_list_export_excel_rekap_detail_2($id_product_hpp, $status);
        if ($query->num_rows() <= 0) {
            return false;
        }

        /** init excel spreadsheet */
        $spreadsheet = new Spreadsheet();
        $sharedStyleTitle = new Style();
        $sharedStyleTableHeader = new Style();
        
        $sharedStyleTitle->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 12,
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

        $sharedStyleTableHeader->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                    \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $init_worksheet = true;
        foreach ($query->result() as $row) {
            $id_product_wip = $row->id_product_wip;
            $array_id = json_decode($row->array_id, true);
            if (count($array_id) > 1) {
                foreach ($array_id as $__id) {
                    $this->plot_data_excel($__id, $spreadsheet, $id_product_wip, $init_worksheet);
                    $init_worksheet = false;
                }
            } else {
                $this->plot_data_excel($array_id[0], $spreadsheet, $id_product_wip, $init_worksheet);
                $init_worksheet = false;
            }
        }
     
        $list_id_product = [];
        foreach ($query->result() as $row) {
            $list_id_product[] = $row->id_product_wip;
        }
        if (count($list_id_product) > 1) {
            $this->plot_data_excel_index($list_id_product, $spreadsheet);
        }

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Master_HPP_Rekap_Detail" . date('Ymd_His') . ".xlsx";
        // header("Content-Type: application/vnd.ms-excel");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");   

    }

    private function plot_data_excel($id, $spreadsheet, $id_product_wip=null, $init_worksheet=true)
    {
        /** styling and formatting */
        $style_title_label = new Style();
        $style_title_label->applyFromArray([
            "font" => ["bold" => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => '8DB4E2', // Note: PhpSpreadsheet uses ARGB (Alpha + Hex)
                ],
            ],
        ]);
        $style_bold = new Style();
        $style_bold->applyFromArray(
            ["font" => ["bold" => true]]
        );
        $style_table_header_1 = new Style();
        $style_table_header_1->applyFromArray(
            [
                "font" => ["bold" => true],
                "borders" => [
                    "top" => ["borderStyle" => Border::BORDER_THIN],
                    "bottom" => ["borderStyle" => Border::BORDER_THIN],
                    "left" => ["borderStyle" => Border::BORDER_THIN],
                    "right" => ["borderStyle" => Border::BORDER_THIN],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FABF8F', // Note: PhpSpreadsheet uses ARGB (Alpha + Hex)
                    ],
                ],
            ],
        );
        $style_border = new Style();
        $style_border->applyFromArray(
            [
                "borders" => [
                    "top" => ["borderStyle" => Border::BORDER_THIN],
                    "bottom" => ["borderStyle" => Border::BORDER_THIN],
                    "left" => ["borderStyle" => Border::BORDER_THIN],
                    "right" => ["borderStyle" => Border::BORDER_THIN],
                ],
            ],
        );


        /** data header */
        $query = $this->mmaster->get_data_header($id);
        $header = $query->row();
        // $product = "$header->i_product_base $header->e_color_name $header->e_size_name $header->e_marker_name";
        // $product = str_replace(" ", "_", $product);

        /** data item */
        $item_bahan_baku = []; $item_acc_jahit = []; $item_acc_packing = []; $item_jasa = []; $item_operasional = [];
        $item = $this->mmaster->get_data_item($id);
        foreach (@$item->result() as $row) {
            if ($row->i_kode_group_barang == 'GRB0001') {
                $item_bahan_baku[] = $row;
            }

            if ($row->i_kode_group_barang == 'GRB0005') {
                $item_acc_jahit[] = $row;
            }

            if ($row->i_kode_group_barang == 'GRB0004') {
                $item_acc_packing[] = $row;
            }
        }
        
        $index_sheet = 0;
        if ($id_product_wip != null) {
            $sheet_exists = $spreadsheet->getSheetByName($id_product_wip);
            if ($sheet_exists) {
                $index_sheet = $spreadsheet->getIndex($sheet_exists);
            } else {
                // init worksheet, sheet pertama kali dibuka sebagai default
                if ($init_worksheet) {
                    $index_sheet = 0;
                } else {
                    $new_sheet = $spreadsheet->createSheet();
                    $index_sheet = $spreadsheet->getIndex($new_sheet);
                }
            }
        }
        $spreadsheet->setActiveSheetIndex($index_sheet);

        $sheetname = $header->id_product_wip.$header->id_marker;
        if ($id_product_wip != null) {
            $sheetname = $id_product_wip;
        }

        $spreadsheet->getActiveSheet()->setTitle($sheetname);

        // $start_row
        $start_row = 1;
        $highest_row = $spreadsheet->getActiveSheet()->getHighestRow();
        if ($highest_row > 1) {
            $start_row = $highest_row + 3;
        }
        $row = $start_row;        
        
        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri");
            
        $spreadsheet->getActiveSheet()->mergeCells("A$row:I$row");
        // $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyleTitle, "A1:I1");

        /** header */
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "Detail HPP") 
            ->setCellValue("A".($row+1), "Nomor HPP") ->setCellValue("B".($row+1), $header->i_document)
            ->setCellValue("A".($row+2), "Tanggal HPP") ->setCellValue("B".($row+2), $header->d_document)
            ->setCellValue("A".($row+3), "Kode Produk") ->setCellValue("B".($row+3), $header->i_product_base)
            ->setCellValue("A".($row+4), "Nama Produk") ->setCellValue("B".($row+4), $header->e_product_basename)
            ->setCellValue("A".($row+5), "Warna/Motif") ->setCellValue("B".($row+5), $header->e_color_name)
            ->setCellValue("A".($row+6), "Size") ->setCellValue("B".($row+6), $header->e_size_name)
            ->setCellValue("A".($row+7), "Marker") ->setCellValue("B".($row+7), $header->e_marker_name);
        $spreadsheet->getActiveSheet()->duplicateStyle($style_title_label, "A$row");
        $row += 9;


        // A. PEMAKAIAN BAHAN BAKU
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "A. PEMAKAIAN BAHAN BAKU") 
            ->setCellValue("A".($row+1), "No")
            ->setCellValue("B".($row+1), "Kode")
            ->setCellValue("C".($row+1), "Material")
            ->setCellValue("D".($row+1), "Gelar")
            ->setCellValue("E".($row+1), "Satuan")
            ->setCellValue("F".($row+1), "Set")
            ->setCellValue("G".($row+1), "Harga")
            ->setCellValue("H".($row+1), "Subtotal");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row");
        $row += 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($style_table_header_1, "A$row:H$row");
        
        $index_bahan_baku = 0; $total_bahan_baku = 0;
        foreach (@$item_bahan_baku as $item) {
            $row +=1;
            $subtotal = (1/$item->v_set) * $item->v_gelar * $item->v_price; 
            $total_bahan_baku += $subtotal;

            $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", $index_bahan_baku+1)
                ->setCellValue("B$row", $item->i_material)
                ->setCellValue("C$row", $item->e_material_name)
                ->setCellValue("D$row", $item->v_gelar)
                ->setCellValue("E$row", $item->e_satuan_name)
                ->setCellValue("F$row", $item->v_set)
                ->setCellValue("G$row", $item->v_price)
                ->setCellValue("H$row", $subtotal);
            
            $index_bahan_baku++;
        }

        $row += 1;
        $sum_start = $row -$index_bahan_baku; $sum_end = $row -1;
        $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", "TOTAL BAHAN BAKU")
                ->setCellValue("H$row", "=SUM(H$sum_start:H$sum_end)"); 
        $total_bahan_baku_cell = "H$row";
        $spreadsheet->getActiveSheet()->duplicateStyle($style_border, "A$sum_start:H$sum_end");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row:H$row");

        // B. PEMAKAIAN AKSESORIS JAHIT
        $row += 2;
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "B. PEMAKAIAN AKSESORIS JAHIT")
            ->setCellValue("A".($row+1), "No")
            ->setCellValue("B".($row+1), "Kode")
            ->setCellValue("C".($row+1), "Material")
            ->setCellValue("D".($row+1), "Gelar")
            ->setCellValue("E".($row+1), "Satuan")
            ->setCellValue("F".($row+1), "Set")
            ->setCellValue("G".($row+1), "Harga")
            ->setCellValue("H".($row+1), "Subtotal");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row");
        $row += 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($style_table_header_1, "A$row:H$row");
        
        $index_acc_jahit = 0; $total_acc_jahit = 0;
        foreach (@$item_acc_jahit as $item) {
            $row +=1;
            $subtotal = (1/$item->v_set) * $item->v_gelar * $item->v_price; 
            $total_acc_jahit += $subtotal;

            $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", $index_acc_jahit+1)
                ->setCellValue("B$row", $item->i_material)
                ->setCellValue("C$row", $item->e_material_name)
                ->setCellValue("D$row", $item->v_gelar)
                ->setCellValue("E$row", $item->e_satuan_name)
                ->setCellValue("F$row", $item->v_set)
                ->setCellValue("G$row", $item->v_price)
                ->setCellValue("H$row", $subtotal);
            
            $index_acc_jahit++;
        }

        $row += 1;
        $sum_start = $row -$index_acc_jahit; $sum_end = $row -1;
        $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", "TOTAL AKSESORIS JAHIT")
                ->setCellValue("H$row", "=SUM(H$sum_start:H$sum_end)"); 
        $total_acc_jahit_cell = "H$row";
        $spreadsheet->getActiveSheet()->duplicateStyle($style_border, "A$sum_start:H$sum_end");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row:H$row");

        // C. PEMAKAIAN AKSESORIS PACKING
        $row += 2;
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "C. PEMAKAIAN AKSESORIS PACKING")
            ->setCellValue("A".($row+1), "No")
            ->setCellValue("B".($row+1), "Kode")
            ->setCellValue("C".($row+1), "Material")
            ->setCellValue("D".($row+1), "Gelar")
            ->setCellValue("E".($row+1), "Satuan")
            ->setCellValue("F".($row+1), "Set")
            ->setCellValue("G".($row+1), "Harga")
            ->setCellValue("H".($row+1), "Subtotal");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row");
        $row += 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($style_table_header_1, "A$row:H$row");
        
        $index_acc_packing = 0; $total_acc_packing = 0;
        foreach (@$item_acc_packing as $item) {
            $row +=1;
            $subtotal = (1/$item->v_set) * $item->v_gelar * $item->v_price; 
            $total_acc_packing += $subtotal;

            $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", $index_acc_packing+1)
                ->setCellValue("B$row", $item->i_material)
                ->setCellValue("C$row", $item->e_material_name)
                ->setCellValue("D$row", $item->v_gelar)
                ->setCellValue("E$row", $item->e_satuan_name)
                ->setCellValue("F$row", $item->v_set)
                ->setCellValue("G$row", $item->v_price)
                ->setCellValue("H$row", $subtotal);
            
            $index_acc_packing++;
        }

        $row += 1;
        $sum_start = $row -$index_acc_packing; $sum_end = $row -1;
        $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", "TOTAL AKSESORIS PACKING")
                ->setCellValue("H$row", "=SUM(H$sum_start:H$sum_end)");
        $total_acc_packing_cell = "H$row"; 
        $spreadsheet->getActiveSheet()->duplicateStyle($style_border, "A$sum_start:H$sum_end");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row:H$row");

        // D. BIAYA JASA
        $row += 2;
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "D. BIAYA JASA")
            ->setCellValue("A".($row+1), "No")
            ->setCellValue("B".($row+1), "Kode")
            ->setCellValue("C".($row+1), "Material")
            ->setCellValue("D".($row+1), "Gelar")
            ->setCellValue("E".($row+1), "Satuan")
            ->setCellValue("F".($row+1), "Set")
            ->setCellValue("G".($row+1), "Harga")
            ->setCellValue("H".($row+1), "Subtotal");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row");
        $row += 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($style_table_header_1, "A$row:H$row");
        
        $index_jasa = 0; $total_jasa = 0;
        foreach (@$item_jasa as $item) {
            $row +=1;
            $subtotal = (1/$item->v_set) * $item->v_gelar * $item->v_price; 
            $total_jasa += $subtotal;

            $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", $index_jasa+1)
                ->setCellValue("B$row", $item->i_material)
                ->setCellValue("C$row", $item->e_material_name)
                ->setCellValue("D$row", $item->v_gelar)
                ->setCellValue("E$row", $item->e_satuan_name)
                ->setCellValue("F$row", $item->v_set)
                ->setCellValue("G$row", $item->v_price)
                ->setCellValue("H$row", $subtotal);
            
            $index_jasa++;
        }

        $row += 1;
        $sum_start = $row -$index_jasa; $sum_end = $row -1;
        $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", "TOTAL JASA")
                ->setCellValue("H$row", "=SUM(H$sum_start:H$sum_end)"); 
        $total_jasa_cell = "H$row";
        $spreadsheet->getActiveSheet()->duplicateStyle($style_border, "A$sum_start:H$sum_end");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row:H$row");

        // E. BIAYA OPERASIONAL
        $row += 2;
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "E. BIAYA OPERASIONAL")
            ->setCellValue("A".($row+1), "No")
            ->setCellValue("B".($row+1), "Kode")
            ->setCellValue("C".($row+1), "Material")
            ->setCellValue("D".($row+1), "Gelar")
            ->setCellValue("E".($row+1), "Satuan")
            ->setCellValue("F".($row+1), "Set")
            ->setCellValue("G".($row+1), "Harga")
            ->setCellValue("H".($row+1), "Subtotal");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row");
        $row += 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($style_table_header_1, "A$row:H$row");
        
        $index_operasional = 0; $total_operasional = 0;
        foreach (@$item_operasional as $item) {
            $row +=1;
            $subtotal = (1/$item->v_set) * $item->v_gelar * $item->v_price; 
            $total_operasional += $subtotal;

            $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", $index_operasional+1)
                ->setCellValue("B$row", $item->i_material)
                ->setCellValue("C$row", $item->e_material_name)
                ->setCellValue("D$row", $item->v_gelar)
                ->setCellValue("E$row", $item->e_satuan_name)
                ->setCellValue("F$row", $item->v_set)
                ->setCellValue("G$row", $item->v_price)
                ->setCellValue("H$row", $subtotal);
            
            $index_operasional++;
        }

        $row += 1;
        $sum_start = $row -$index_operasional; $sum_end = $row -1;
        $spreadsheet
                ->setActiveSheetIndex($index_sheet)
                ->setCellValue("A$row", "TOTAL OPERASIONAL")
                ->setCellValue("H$row", "=SUM(H$sum_start:H$sum_end)");
        $total_operasional_cell = "H$row";
        $spreadsheet->getActiveSheet()->duplicateStyle($style_border, "A$sum_start:H$sum_end");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row:H$row");

        // HARGA STOK
        $row += 2;
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "HARGA STOK")
            ->setCellValue("A".($row+1), "GROUP BARANG")
            ->setCellValue("B".($row+1), "GUDANG BAHAN BAKU")
            ->setCellValue("C".($row+1), "CUTTING")
            ->setCellValue("D".($row+1), "PENGESETAN")
            ->setCellValue("E".($row+1), "PENGADAAN")
            ->setCellValue("F".($row+1), "JAHIT")
            ->setCellValue("G".($row+1), "WIP")
            ->setCellValue("H".($row+1), "PACKING")
            ->setCellValue("I".($row+1), "GUDANG JADI");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row");
        $row += 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($style_table_header_1, "A$row:I$row");


        // pengisisan sesuai contoh format dari user
        // harga stok bahan baku
        $row += 1;
        $gudang_jadi_formula = "$total_bahan_baku_cell+$total_acc_jahit_cell+$total_acc_packing_cell+$total_jasa_cell+$total_operasional_cell";
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "BAHAN BAKU")
            ->setCellValue("B$row", "=$total_bahan_baku_cell")
            ->setCellValue("C$row", "=B$row")
            ->setCellValue("D$row", "=C$row")
            ->setCellValue("E$row", "=D$row")
            ->setCellValue("F$row", "=E$row")
            ->setCellValue("G$row", "=F$row")
            ->setCellValue("H$row", "=G$row")
            ->setCellValue("I$row", "=$gudang_jadi_formula");

        // harga stok aksesoris jahit;
        $row += 1;
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "AKSESORIS JAHIT")
            ->setCellValue("B$row", "")
            ->setCellValue("C$row", "")
            ->setCellValue("D$row", "")
            ->setCellValue("E$row", "=$total_acc_jahit_cell")
            ->setCellValue("F$row", "=E$row")
            ->setCellValue("G$row", "=F$row")
            ->setCellValue("H$row", "=G$row")
            ->setCellValue("I$row", "");

        // harga stok aksesoris packing;
        $row += 1;
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "AKSESORIS PACKING")
            ->setCellValue("B$row", "")
            ->setCellValue("C$row", "")
            ->setCellValue("D$row", "")
            ->setCellValue("E$row", "=$total_acc_packing_cell")
            ->setCellValue("F$row", "=E$row")
            ->setCellValue("G$row", "=F$row")
            ->setCellValue("H$row", "=G$row")
            ->setCellValue("I$row", "");
        
        // harga stok grand total;
        $row += 1;
        /** -3 dihitung dari banyak nya baris:
         * BAHAN BAKU, AKSESORIS JAHIT, AKSESORIS PACKING
         */
        $sum_start = $row -3; $sum_end = $row -1;
        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A$row", "TOTAL")
            ->setCellValue("B$row", "=SUM(B$sum_start:B$sum_end)")
            ->setCellValue("C$row", "=SUM(C$sum_start:C$sum_end)")
            ->setCellValue("D$row", "=SUM(D$sum_start:D$sum_end)")
            ->setCellValue("E$row", "=SUM(E$sum_start:E$sum_end)")
            ->setCellValue("F$row", "=SUM(F$sum_start:F$sum_end)")
            ->setCellValue("G$row", "=SUM(G$sum_start:G$sum_end)")
            ->setCellValue("H$row", "=SUM(H$sum_start:H$sum_end)")
            ->setCellValue("I$row", "=SUM(I$sum_start:I$sum_end)");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_border, "A$sum_start:I$sum_end");
        $spreadsheet->getActiveSheet()->duplicateStyle($style_bold, "A$row:I$row");
    }

    private function plot_data_excel_index($list_id_product=null, $__spreadsheet=null)
    {
        $spreadsheet = new Spreadsheet();
        if ($__spreadsheet != null) {
            $spreadsheet = $__spreadsheet;
        }
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();
        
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
        
        $query = $this->mmaster->export_excel_rekap($list_id_product);

        $index_sheet = 0;
        $spreadsheet->createSheet()->setTitle("rekap");
        $sheet_exists = $spreadsheet->getSheetByName("rekap");
        if ($sheet_exists) {
            $index_sheet = $spreadsheet->getIndex($sheet_exists);
        }

        $spreadsheet->setActiveSheetIndex($index_sheet);
       
        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri");

        $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:J1");

        $spreadsheet
            ->setActiveSheetIndex($index_sheet)
            ->setCellValue("A1", "Harga Pokok Produksi (HPP)")
            ->setCellValue("A2", "Nomor HPP")
            ->setCellValue("B2", "Tanggal HPP")
            ->setCellValue("C2", "Kode")
            ->setCellValue("D2", "Nama Barang")
            ->setCellValue("E2", "Warna/Motif")
            ->setCellValue("F2", "Size")
            ->setCellValue("G2", "Marker")
            ->setCellValue("H2", "Nilai")
            ->setCellValue("I2", "Status")
            ->setCellValue("J2", "Tanggal Generate");

        $kolom = 3;
        $no = 1;
        if ($query->num_rows() > 0) {            
            foreach ($query->result() as $row) {
                $spreadsheet
                    ->setActiveSheetIndex($index_sheet)
                    ->setCellValue("A" . $kolom, $row->i_document)
                    ->setCellValue("B" . $kolom, $row->d_document)
                    ->setCellValue("C" . $kolom, $row->i_product_base)
                    ->setCellValue("D" . $kolom, $row->e_product_basename)
                    ->setCellValue("E" . $kolom, $row->e_color_name)
                    ->setCellValue("F" . $kolom, $row->e_size_name)
                    ->setCellValue("G" . $kolom, $row->e_marker_name)
                    ->setCellValue("H" . $kolom, $row->v_price)
                    ->setCellValue("I" . $kolom, $row->status)
                    ->setCellValue("J" . $kolom, $row->d_entry);
               
                $kolom++;
                $no++;
            }
        }
    }

    public function get_detail_price()
    {
        $response = [
            'data' => [],
            'message' => 'Unknown Error',
            'status' => false
        ];

        $id = $this->input->post('id');
        if ($id != null) {
            $query = $this->mmaster->get_detail_price($id); 
            $detail = $query->row();

            $material = $this->mmaster->get_material($detail->id_material);
            $material_konversi = $this->mmaster->get_material_konversi($detail->id_material);

            $harga_supplier = null;
            if ($detail->id_document_ref_supplier_materialprice != null) {
                $harga_supplier = $this->mmaster
                                            ->get_harga_supplier($detail->id_document_ref_supplier_materialprice)
                                            ->row();
            }

            $btb = null;
            if ($detail->id_document_ref_btb != null) {
                $btb = $this->mmaster
                                ->get_btb($detail->id_document_ref_btb, $detail->id_material)
                                ->row();
            }

            $result = [
                'detail' => $detail,
                'material' => $material->row(),
                'material_konversi' => $material_konversi->result(),
                'harga_supplier' => $harga_supplier,
                'btb' => $btb
            ];

            $response = [
                'data' => $result,
                'message' => 'success',
                'status' => true
            ];
        }

        echo json_encode($response);
    }

}
/* End of file Cform.php */