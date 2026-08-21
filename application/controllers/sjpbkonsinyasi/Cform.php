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
    public $i_menu = "2050140";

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
        $this->i_level = $this->session->userdata('i_level');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');

        $this->load->model($this->global['folder'].'/mmaster');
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

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vform', $data);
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

        echo $this->mmaster->data($this->i_menu,$this->global['folder'], $dfrom, $dto);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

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
            'folder'     => $this->global['folder'],
            'title'      => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'i_menu'     => $this->i_menu,
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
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
        
        // Header
        $id_bagian = $this->input->post('id_bagian', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        $i_document = $this->mmaster->running_number($id_bagian, $d_document);
        $id_customer = $this->input->post('id_customer', TRUE);
        $id_order = $this->input->post('id_order', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);

        // Item
        $idproduct = $this->input->post('idproduct', TRUE);
        $nquantity     = str_replace(",", "", $this->input->post('nquantity', TRUE));
        $e_remark_item = $this->input->post('e_remark_item', TRUE);
        $item_checked = $this->input->post('item_checked', TRUE);

        $this->db->trans_begin();

        $id_header = $this->mmaster->simpan($id_bagian, $d_document, $i_document, $id_customer, $id_order, $e_remark);
        if (!empty($idproduct)) {

            foreach ($idproduct as $key => $id_product) {
    
                // JIKA ITEM TIDAK DIPILIH, JANGAN DI PROSES.
                if (!isset($item_checked[$key]) || $item_checked[$key] != 't') {
                    continue;
                }

                $n_quantity   = $nquantity[$key];
                $ket   = $e_remark_item[$key];
    
                $this->mmaster->simpan_item($id_header, $id_product, $n_quantity, $ket);
            }
        }

        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message'  => 'Data SJPB Gagal Simpan :('
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses' => true,
                'message'  => 'Data SJPB Berhasil Simpan, No Dokumen ' .  $i_document,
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
            'i_menu'     => $this->i_menu,
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->getData($id)->row(),
            'detail'     => $this->mmaster->getDetail($id)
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
        
        // Header
        $id = $this->input->post('id', TRUE);
        $id_customer = $this->input->post('id_customer', TRUE);
        $id_order = $this->input->post('id_order', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $item_checked = $this->input->post('item_checked', TRUE);

        // Item
        $idproduct = $this->input->post('idproduct', TRUE);
        $nquantity     = str_replace(",", "", $this->input->post('nquantity', TRUE));
        $e_remark_item = $this->input->post('e_remark_item', TRUE);

        $this->db->trans_begin();

        $this->mmaster->update($id, $id_customer, $id_order, $e_remark);
        
        // DELETE SEMUA ITEM
        $this->mmaster->deleteItem($id);

        // INSERT KEMBALI ITEM BARU
        if (!empty($idproduct)) {

            foreach ($idproduct as $key => $id_product) {
    
                // JIKA ITEM TIDAK DIPILIH, JANGAN DI PROSES.
                if (!isset($item_checked[$key]) || $item_checked[$key] != 't') {
                    continue;
                }

                $n_quantity   = $nquantity[$key];
                $ket   = $e_remark_item[$key];
    
                $this->mmaster->simpan_item($id, $id_product, $n_quantity, $ket);
            }
        }

        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message'  => 'Data SJPB Gagal Diperbarui :('
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Update Data '.$this->global['title']);
            $data = array(
                'sukses' => true,
                'message'  => 'Data SJPB Berhasil Diperbarui.'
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
            'i_menu'     => $this->i_menu,
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->getData($id)->row(),
            'detail'     => $this->mmaster->getDetailView($id)
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'i_menu'     => $this->i_menu,
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->getData($id)->row(),
            'detail'     => $this->mmaster->getDetail($id)
        );

        $this->Logger->write('Membuka Menu Approve '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformapprove', $data);
    }

    public function receive()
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
            'i_menu'     => $this->i_menu,
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->getData($id)->row(),
            'detail'     => $this->mmaster->getDetailView($id)
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformreceive', $data);
    }

    public function act_receive()
    {
        $id_item = $this->input->post('id_item', TRUE);
        $n_quantity_receive = str_replace(",", "", $this->input->post('n_quantity_receive', TRUE));

        $this->db->trans_begin();

        if (!empty($id_item)) {

            foreach ($id_item as $key => $item) {
    
                $data = array(
                    'n_quantity_receive' => $n_quantity_receive[$key],
                );
                $this->db->where('id', $item);
                $this->db->update('tm_sjpb_item', $data);
            }
        }

        // UPDATE TGL RECEIVE
        $id = $this->input->post('id');

        $this->db->where('id', $id);
        $this->db->update('tm_sjpb', ['d_receive' => date('Y-m-d')]);

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message'  => 'SJPB Gagal Diterima :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Receive '.$this->global['title']);
            $data = array(
                'sukses' => true,
                'message'  => 'SJPB Berhasil Diterima.'
            );
        }
        
        echo json_encode($data);
    }

    public function changestatus()
    {

        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        
        $this->db->trans_begin();
        
        // Check jumlah sisa order yang dapat di approve
        if ($istatus == '6') {

            // ambil list order
            $id_order = $this->db->query("
                select id_order from tm_sjpb where id = $id
            ")->row()->id_order;

            $items = $this->db->query("
                select id 
                from tm_sjpb_item 
                where id_document = $id
            ")->result();

            // cek tiap item apakah ada item yang melebihi sisa order
            foreach ($items as $row) {
                $check = $this->mmaster->checkSisaOrder($row->id, $id_order);
                if ($check['status'] == false) {
                    echo json_encode([
                        'status' => 'saldo',
                        'message' => $check['message']
                    ]);
                    return;
                }
            }
        }

        $this->mmaster->changestatus($id, $istatus);
        
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => '' 
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => '' 
            ]);
        }
    }

    public function get_bagian()
    {
        $filter = [];
        
        $cari = $this->input->get('q');

        $data = $this->mmaster->get_bagian($cari);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_bagian . ' - ' . $row->e_bagian_name
                );
            }
        }

        echo json_encode($filter);
    }

    public function get_customer()
    {
        $filter = [];
        
        $cari = $this->input->get('q');

        $data = $this->mmaster->get_customer($cari);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_customer . ' - ' . $row->e_customer_name
                );
            }
        }

        echo json_encode($filter);
    }

    public function get_order()
    {
        $filter = [];
        
        $cari = $this->input->get('q');
        $id_customer = $this->input->get('id_customer');

        $data = $this->mmaster->get_order($cari, $id_customer);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_document,
                    'd_document' => $row->d_document
                );
            }
        }

        echo json_encode($filter);
    }

    public function getDataOrder()
    {
        $id_order = $this->input->post('id_order');

        $dataOrder = $this->mmaster->getDataOrder($id_order)->result();

        echo json_encode($dataOrder);
    }

    public function export()
    {
        /** Parameter */
        $dfrom = formatYmd($this->input->post('dfrom'));
        $dto = formatYmd($this->input->post('dto'));
        /** End Parameter */

        /** Get Company Name */
        $cabang = $this->db->get_where('public.company', ['id' => $this->id_company])->row()->name;

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStyle4 = new Style();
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
                    'size'   => 14
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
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
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFCEE7FF'
                    ]
                ]
            ]
        );

        $sharedStyle4->applyFromArray(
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
                ]
            ]
        );
        /** End Style */

        $response = [
            'status' => 'error',
            'data' => []
        ];

        $abjad = range('A', 'Z');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", "SJPB - $cabang")
            ->setCellValue("A2", 'Periode ' . $dfrom . " s/d " . $dto)
            ->setCellValue("A3", "");

        $h1 = 1;
        $h2 = 2;
        $h3 = 3;
        $h4 = 4;

        $header = [
            'No',
            'Gudang',
            'No Dokumen',
            'Tgl Dokumen',
            'Kode Customer',
            'Nama Customer',
            'No Order',
            'Keterangan',
            'Status Dokumen',
            'Tgl Receive',
            'Entry',
            'Update'
        ];

        /** STYLE HEADER */
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h3);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h4 . ":" . $abjad[count($header) - 1] . $h4);
        $spreadsheet->getActiveSheet()->setAutoFilter($abjad[0] . $h4 . ":" . $abjad[count($header) - 1] . $h4);

        /** SET HEADER */
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->getActiveSheet()->setCellValue($abjad[$i] . $h4, $header[$i]);
        }

        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h1);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $h2 . ":" . $abjad[count($header) - 1] . $h2);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $h3 . ":" . $abjad[count($header) - 1] . $h3);
        $spreadsheet->getActiveSheet()->setTitle('SJPB');

        /** ISI */
        $j = 5;
        $x = 5;
        $no = 0;

        $query = $this->mmaster->export($dfrom, $dto);

        if ($query['sheet1']->num_rows() > 0) {
            foreach ($query['sheet1']->result() as $row) {
                $no++;

                $isi = [
                    $no,
                    $row->e_bagian_name,
                    $row->i_document, 
                    $row->d_document, 
                    $row->i_customer, 
                    $row->e_customer_name, 
                    $row->i_document_order,
                    $row->e_remark, 
                    $row->e_status_name, 
                    $row->d_receive,
                    $row->entry,
                    $row->updated
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->getActiveSheet()->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2,$abjad[0] . $j . ':' . $abjad[count($header) - 1] . $j);                    
                }
                $j++;
            }
        }

		// SET WIDHT
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[0])->setWidth(5);   // Kolom No
        $spreadsheet->getActiveSheet()->getColumnDimension($abjad[1])->setWidth(15);  // Kolom Gudang
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[2])->setWidth(15);  // Kolom No Dokumen
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[3])->setWidth(10);  // Kolom Tgl Dokumen
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[4])->setWidth(10);  // Kolom Kode Customer
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[5])->setWidth(20);  // Kolom Customer
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[6])->setWidth(15);  // Kolom No Order
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[7])->setWidth(20);  // Kolom Keterangan
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[8])->setWidth(10);  // Kolom Status Dokumen
        $spreadsheet->getActiveSheet()->getColumnDimension($abjad[9])->setWidth(10);  // Kolom Tgl Receive
        $spreadsheet->getActiveSheet()->getColumnDimension($abjad[10])->setWidth(15);  // Kolom Entry
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[11])->setWidth(15);  // Kolom Update


		/** SHEET 2 */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue("A1", "DETAIL SJPB - $cabang")
            ->setCellValue("A2", 'Periode ' . $dfrom . " s/d " . $dto)
            ->setCellValue("A3", "");

        $header2 = [
            'No',
            'Gudang',
            'No Dokumen',
            'Kode Produk',
            'Nama Produk',
            'Jumlah Kirim',
            'Jumlah Receive',
            'Keterangan'
        ];

        /** STYLE HEADER */
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header2) - 1] . $h3);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h4 . ":" . $abjad[count($header2) - 1] . $h4);
        $spreadsheet->getActiveSheet()->setAutoFilter($abjad[0] . $h4 . ":" . $abjad[count($header2) - 1] . $h4);

        /** SET HEADER */
        for ($i = 0; $i < count($header2); $i++) {
            $spreadsheet->getActiveSheet()->setCellValue($abjad[$i] . $h4, $header2[$i]);
        }

        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $h1 . ":" . $abjad[count($header2) - 1] . $h1);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $h2 . ":" . $abjad[count($header2) - 1] . $h2);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $h3 . ":" . $abjad[count($header2) - 1] . $h3);
        $spreadsheet->getActiveSheet()->setTitle('Detail');

        /** ISI */
        $j2 = 5;
        $x2 = 5;
        $no2 = 0;

        if ($query['sheet2']->num_rows() > 0) {
            foreach ($query['sheet2']->result() as $row) {
                $no2++;

                $isi = [
                    $no2,
                    $row->e_bagian_name,
                    $row->i_document, 
                    $row->i_product_base, 
                    $row->e_product_basename, 
                    $row->n_quantity, 
                    $row->n_quantity_receive,
                    $row->e_remark
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->getActiveSheet()->setCellValue($abjad[$i] . $j2, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2,$abjad[0] . $j2 . ':' . $abjad[count($header2) - 1] . $j2);                    
                }
                $j2++;
            }
        }

        for ($i = 0; $i < count($header2); $i++) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
        }
        
        $nama_file = "SJPB" . $dfrom . "_" . $dto . ".xls";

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
}

/* End of file Cform.php */