<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2050230';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->doc_qe = $data[0]['doc_qe'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    /*----------  DEFAULT CONTROLLERS  ----------*/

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

        $cekPrefixBarcode = $this->db->query("SELECT prefix_barcode FROM public.company WHERE id = $this->id_company")->row();

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'barcode'   => $cekPrefixBarcode->prefix_barcode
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

    /*----------  RUNNING NO DOKUMEN  ----------*/
    public function number()
    {
        $number = "";
        $date = $this->input->post('tgl', TRUE);
        if ($date != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($date)), $this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }
    /*----------  RUNNING NO DOKUMEN  ----------*/

    /*--------------  SIMPAN DATA  --------------*/
    public function tambah()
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
            'title'     => 'Tambah ' . $this->global['title'],
            'title_list'=> 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'bagian'    => $this->mmaster->bagian()->result(),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** HEADER */
        $i_bagian = $this->input->post('ibagian', TRUE);
        $i_document = $this->input->post('idocument', TRUE);
        $d_document = $this->input->post('ddocument', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $id_material = $this->input->post('id_material', TRUE);
        $e_remark = $this->input->post('eremark', TRUE);

        /** ITEM */
        $id_material_items = $this->input->post('id_material_item', TRUE);
        $id_product_items = $this->input->post('id_product_item', TRUE);
        $qty_items = $this->input->post('qty_item', TRUE);
        $e_remark_items = $this->input->post('e_remark_item', TRUE);
        $jml = $this->input->post('jml', TRUE);

        /* override nomor dokumen */
        $i_document = $this->mmaster->runningnumber(date('ym', strtotime($d_document)), $this->input->post('i_bagian', TRUE));

        $id = $this->mmaster->runningid();

        if ($i_bagian != '' && $i_document != ''  && $d_document != '' && $jml > 0) {

            $this->db->trans_begin();

            /** INSERT HEADER */
            $this->mmaster->simpan($id, $i_bagian, $i_document, $d_document, $id_material, $e_remark);

            /** INSERT ITEM */
            foreach ($id_material_items as $key => $id_material_item) {
                $id_product_item = $id_product_items[$key];
                $qty_item = $qty_items[$key];
                $e_remark_item = $e_remark_items[$key];
                
                if (!empty($id_material_item) && !empty($id_product_item) && $qty_item > 0) {
                    $this->mmaster->simpanitem($id, $id_material_item, $id_product_item, $qty_item, $e_remark_item);
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $i_document,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' ID : ' . $id . ', Kode : ' . $i_document);
            }
        } else {
            $data = array(
                'kode'      => $i_document,
                'sukses'    => false,
                'id'        => $id,
            );
        }
        echo json_encode($data);
    }
    /*--------------  SIMPAN DATA  --------------*/

    /*--------------  UPDATE DATA  --------------*/
    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->getDataHeader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->getDataItem($this->uri->segment(4)),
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

        /** HEADER */
        $id         = $this->input->post('id', TRUE);
        $i_document = $this->input->post('idocument', TRUE);
        $d_document = $this->input->post('ddocument', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $id_material = $this->input->post('id_material', TRUE);
        $e_remark = $this->input->post('eremark', TRUE);

        /** ITEM */
        $id_material_items = $this->input->post('id_material_item', TRUE);
        $id_product_items = $this->input->post('id_product_item', TRUE);
        $qty_items = $this->input->post('qty_item', TRUE);
        $e_remark_items = $this->input->post('e_remark_item', TRUE);
        $jml = $this->input->post('jml', TRUE);

        if ($id && $jml > 0) {

            $this->db->trans_begin();

            /** UPDATE HEADER */
            $this->mmaster->update($id, $d_document, $id_material, $e_remark);

            /** DELETE ITEM */
            $this->mmaster->deleteItem($id);

            /** INSERT ITEM */
            foreach ($id_material_items as $key => $id_material_item) {
                $id_product_item = $id_product_items[$key];
                $qty_item = $qty_items[$key];
                $e_remark_item = $e_remark_items[$key];
                
                if (!empty($id_material_item) && !empty($id_product_item) && $qty_item > 0) {
                    $this->mmaster->simpanitem($id, $id_material_item, $id_product_item, $qty_item, $e_remark_item);
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $i_document,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $i_document);
            }
        } else {
            $data = array(
                'kode'      => $i_document,
                'sukses'    => false,
                'id'        => $id,
            );
        }

        echo json_encode($data);
    }
    /*--------------  UPDATE DATA  --------------*/


    /*----------  MEMBUKA MENU FORM VIEW  ----------*/
    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->getDataHeader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->getDataItem($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }
    /*----------  MEMBUKA MENU FORM VIEW  ----------*/

    /*----------  MEMBUKA MENU FORM APPROVE  ----------*/
    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->getDataHeader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->getDataItem($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function checkbarcode()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Check Barcode " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformcheck', $data);
    }

    public function getCheckBarcode()
    {
        $barcode = $this->input->post('barcode', true);

        $id_header = $this->db->query("
            select b.id_header from tm_konv_barcode_material_code a
            inner join tm_konv_barcode_material_item b on a.id_konv_item = b.id
            where a.i_barcode = '$barcode'
        ")->row()->id_header;

        $dataHeader = null;
        $dataItem = null;
        $dataBarcode = null;
        
        if ($id_header) {
            $header = $this->mmaster->getDataHeader($id_header);
            $item = $this->mmaster->getDataItem($id_header);
            $dataBarcode = $this->mmaster->getBarcode($id_header)->result();
            
            if ($header->num_rows() > 0) {
                $dataHeader = $header->row();
            }
    
            if ($item->num_rows() > 0) {
                $dataItem = $item->result();
            }
        }

        $data = [
            'dataHeader' => $dataHeader,
            'dataItem' => $dataItem,
            'dataBarcode' => $dataBarcode
        ];

        echo json_encode($data);
    }
    /*----------  MEMBUKA MENU FORM APPROVE  ----------*/

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;

        if ($istatus == '6') {
            $check = $this->mmaster->cekStockMaterialApprove($id);
            if ($check == false) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Total Kuantitas Material Pada Item Melebihi Stok Material!!' 
                ]);
                return;
            }
        }
        
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => '' 
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => '' 
            ]);
        }
    }

    public function statusPrint()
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
            $data = $this->mmaster->statusPrint($id);
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write(
                    "Update status Print" . $this->global["title"] . " Id : " . $id
                );
                echo json_encode($data);
            }
        }
    }

    /** GET DATA SELECT2 */
    public function get_list_material()
    {
        $cari = $this->input->post('q');
        $material = $this->input->post('material_header');

        $filter = [];

        $data = $this->mmaster->get_list_material($cari, $material);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->i_material . ' - ' . $key->e_material_name
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data."
            );
        }

        echo json_encode($filter);
    }

    public function cekStockMaterial()
    {
        $id_material = $this->input->post('id_material');
        $ibagian = $this->input->post('ibagian');

        $cekstok = $this->mmaster->cekStockMaterial($id_material, $ibagian);
        
        if ($cekstok->num_rows() > 0) {
            echo json_encode($cekstok->row()->n_stock);
        } else {
            echo json_encode(0);
        }
    }

    public function get_list_product()
    {
        $cari = $this->input->get('q');
        $id_material_item = $this->input->post('id_material_item');

        $filter = [];

        $data = $this->mmaster->get_list_product($cari, $id_material_item);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' - ' . $key->e_size_name
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data."
            );
        }

        echo json_encode($filter);
    }

    public function getProductByMaterial()
    {
        $id_material_item = $this->input->post('id_material_item');

        // CEK APAKAH MATERIAL MEMILIKI IDPRODUCT BASE
        $id_product_base = $this->mmaster->getProductByMaterial($id_material_item)->row()->id_product_base;

        // JIKA MEMILIKI MAKA CHECK PRODUCT NYA ADA ATAU TIDAK
        if ($id_product_base != NULL || $id_product_base != '') {
            $check = $this->mmaster->getProduct($id_product_base);

            // JIKA ADA MAKA KEMBALIKAN NILAI PRODUCT NYA
            if ($check->num_rows() > 0) {
                $dataProduct = $check->row();

                echo json_encode($dataProduct);
            } else {
                echo json_encode(null);
            }
        } else {
            echo json_encode(null);
        }
    }

    public function getBarcode()
    {
        $id = $this->input->get('id');

        $getBarcode = $this->mmaster->getBarcode($id);

        if ($getBarcode->num_rows() > 0) {
            echo json_encode($getBarcode->result());
        } else {
            echo json_encode(["error" => "Barcode tidak ditemukan"]);
        }
    }

    public function export_laporan()
    {
        /** Parameter */
        $dfrom = formatYmd($this->input->post('dfrom'));
        $dto = formatYmd($this->input->post('dto'));
        /** End Parameter */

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
                    // 'horizontal' => Alignment::HORIZONTAL_CENTER,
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

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN KONVERSI MATERIAL KE BARCODE")
            ->setCellValue("A3", "Periode : $dfrom s/d $dto");

        $spreadsheet->getActiveSheet()->mergeCells('A1:I1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:I3');
        $spreadsheet->getActiveSheet()->mergeCells('A2:I2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:I3');

        $spreadsheet->getActiveSheet()->setTitle('Data');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'No Dokumen')
            ->setCellValue('C5', 'Tanggal')
            ->setCellValue('D5', 'Bagian')
            ->setCellValue('E5', 'Material')
            ->setCellValue('F5', 'Jumlah Konversi')
            ->setCellValue('G5', 'Keterangan')
            ->setCellValue('H5', 'Print')
            ->setCellValue('I5', 'Status');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:I5');

        $rowIndex = 6;
        $no = 1;

        $query = $this->mmaster->exportSheet1($dfrom, $dto);

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$rowIndex", $no)
                ->setCellValue("B$rowIndex", $row->i_document)
                ->setCellValue("C$rowIndex", $row->d_document)
                ->setCellValue("D$rowIndex", $row->e_bagian_name)
                ->setCellValue("E$rowIndex", $row->material)
                ->setCellValue("F$rowIndex", $row->jumlah_konversi)
                ->setCellValue("G$rowIndex", $row->e_remark)
                ->setCellValue("H$rowIndex", $row->info_print)
                ->setCellValue("I$rowIndex", $row->e_status_name);

                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A$rowIndex:I$rowIndex");
            
                $rowIndex++;
                $no++;
            }
        }

        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(4);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(14);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(12);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(16);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(32);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(14);
        $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(16);
        $spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(16);

        /** SHEET2 */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(1);

        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN DETAIL KONVERSI MATERIAL KE BARCODE")
            ->setCellValue("A3", "Periode : $dfrom s/d $dto");

        $spreadsheet->getActiveSheet()->mergeCells('A1:I1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:I3');
        $spreadsheet->getActiveSheet()->mergeCells('A2:I2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:I3');

        $spreadsheet->getActiveSheet()->setTitle('Detail');

        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'No Dokumen')
            ->setCellValue('C5', 'Kode Material')
            ->setCellValue('D5', 'Material')
            ->setCellValue('E5', 'Kode Product')
            ->setCellValue('F5', 'Product')
            ->setCellValue('G5', 'Qty')
            ->setCellValue('H5', 'Keterangan')
            ->setCellValue('I5', 'barcode');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:I5'); 

        $query2 = $this->mmaster->exportSheet2($dfrom, $dto);
        $rowIndex2 = 6;
        $no2 = 1;

        if ($query2->num_rows() > 0) {
            foreach ($query2->result() as $row) {
                $spreadsheet->getActiveSheet()
                    ->setCellValue("A$rowIndex2", $no2)
                    ->setCellValue("B$rowIndex2", $row->i_document)
                    ->setCellValue("C$rowIndex2", $row->i_material)
                    ->setCellValue("D$rowIndex2", $row->material_item)
                    ->setCellValue("E$rowIndex2", $row->i_product_base)
                    ->setCellValue("F$rowIndex2", $row->product_item)
                    ->setCellValue("G$rowIndex2", $row->n_qty)
                    ->setCellValue("H$rowIndex2", $row->e_remark)
                    ->setCellValue("I$rowIndex2", $row->barcode);

                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A$rowIndex2:I$rowIndex2");

                $rowIndex2++;
                $no2++;
            }
        }

        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(4);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(14);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(14);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(32);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(14);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(32);
        $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(6);
        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(32);
        
        $nama_file = "KonversiMaterialBarcode" . $dfrom . "_" . $dto . ".xls";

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