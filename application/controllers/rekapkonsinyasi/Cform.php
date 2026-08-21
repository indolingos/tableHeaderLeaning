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
    public $i_menu = "2110702";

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
        $this->i_department = $this->session->userdata('i_departement');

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

    public function list_tambah()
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
            'title'     =>  $this->global['title'],
            'title_list'=> 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'id_rekap'  => null
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function list_edit()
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
            'd_min_order' => $this->uri->segment(7),
            'd_max_order' => $this->uri->segment(8),
            'list_order' => $this->mmaster->list_order($id)->result(),
            'id_rekap'   => $id
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data_list()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $list_order = $this->input->post('list_order'); 
        if ($list_order == null) $list_order = [];

        echo $this->mmaster->data_list($dfrom, $dto, $list_order);
    }

    public function proses()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = $this->input->post('d_from', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('d_to', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $jumlah = $this->input->post('jumlah');
        $id_rekap = $this->input->post('id_rekap');

        $id_order = [];
        $doc = [];

        for ($i=1; $i <= $jumlah; $i++) { 
            $check = $this->input->post("chk$i");
            $id_order_konsinyasi = $this->input->post("id_order$i");
            $i_document = $this->input->post("i_document$i");

            if ($check=='on') {
                 $id_order[] = $id_order_konsinyasi;
                 $doc[] = $i_document;
            }
        }
        
        $id_order_string = "'" . implode("','", $id_order) . "'";
        $i_document = implode(', ', $doc);

        $dataheader = '';
        if ($id_rekap) {
            $dataheader = $this->db->query("
                select d_document, e_remark, i_status 
                from tm_rekap_konsinyasi 
                where id = $id_rekap
            ")->row();
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id_order_kons' => $id_order,
            'i_document' => $i_document,
            'data'       => $dataheader,     
            'detail'     => $this->mmaster->listDetail($id_order_string),
            'id'         => $id_rekap
        );

        $this->Logger->write('Membuka Menu Tambah Rekap Konsinyasi ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id', TRUE);
        $e_remark   = $this->input->post('e_remark', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        $i_document = $this->mmaster->running_number($d_document);
        $id_order_konsinyasi = $this->input->post('id_order_konsinyasi', TRUE);

        $this->db->trans_begin();

        if ($id) {

            $i_document = $this->db->query("
                SELECT i_document 
                FROM produksi.tm_rekap_konsinyasi 
                WHERE id = '$id'
            ")->row()->i_document;

            // UPDATE
            $header = [
                'e_remark'  => $e_remark,
                'd_update'  => current_datetime(),
            ];
            $this->db->where('id', $id);
            $this->db->update('produksi.tm_rekap_konsinyasi', $header);
    
            // DELETE ITEM
            $this->db->where('id_rekap_konsinyasi', $id);
            $this->db->delete('produksi.tm_rekap_konsinyasi_item');
    
            // INSERT ITEM
            foreach ($id_order_konsinyasi as $id_order) {
                $data_item = [
                    'id_rekap_konsinyasi' => $id,
                    'id_order_konsinyasi' => $id_order
                ];
                $this->db->insert('produksi.tm_rekap_konsinyasi_item', $data_item);
            }
        } else {
            // INSERT HEADER
            $header = [
                'id_company' => $this->id_company,
                'i_document' => $i_document,
                'd_document' => date('Y-m-d', strtotime($d_document)),
                'e_remark'   => $e_remark
            ];
            $this->db->insert('produksi.tm_rekap_konsinyasi', $header);
            $id = $this->db->insert_id();

            foreach ($id_order_konsinyasi as $id_order) {
                $data_item = [
                    'id_rekap_konsinyasi' => $id,
                    'id_order_konsinyasi' => $id_order
                ];
                $this->db->insert('produksi.tm_rekap_konsinyasi_item', $data_item);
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

        echo json_encode($data);
    }

    public function view()
    {
        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'i_menu'     => $this->i_menu,
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->getData($id)->row(),
            'detail'     => $this->mmaster->getDataDetail($id)
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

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
            'detail'     => $this->mmaster->getDataDetail($id)
        );

        $this->Logger->write('Membuka Menu Approve '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformapprove', $data);
    }

    public function changestatus()
    {
        $table = $this->e_database;

        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        
        $this->db->trans_begin();
        
        // Check apakah ada id order yang sudah di approve sebelumnya
        if ($istatus == '6') {

            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            
            if ($this->i_level != $awal->i_level && $this->i_level != 1) {
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!'
                ]);
                return;
            }

            // CEK DEPARTMENT MO ATAU BUKAN
            if ($this->i_department != '57' && $this->i_level != 1) {
                
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Rekap Konsinyasi Hanya Dapat Di Approve Oleh Department MO.'
                ]);
                return;
            }

            // ambil list order
            $listOrder = $this->db->query("
                select id_order_konsinyasi from tm_rekap_konsinyasi_item where id_rekap_konsinyasi = $id
            ")->result();

            // check apakah ada id order konsinyasi yang sudah approve
            foreach ($listOrder as $row) {

                $id_order = $row->id_order_konsinyasi;
                $check = $this->mmaster->checkOrder($id_order);

                if ($check->num_rows() > 0) {
                    $data = $check->row();
                    echo json_encode([
                        'status'  => 'order',
                        'message' => "Dokumen Order Konsinyasi $data->i_document_order Sudah Selesai Di Dokumen Rekap $data->i_document_rekap"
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
            ->setCellValue("A1", "REKAP KONSINYASI - $cabang")
            ->setCellValue("A2", 'Periode ' . $dfrom . " s/d " . $dto)
            ->setCellValue("A3", "");

        $h1 = 1;
        $h2 = 2;
        $h3 = 3;
        $h4 = 4;

        $header = [
            'No',
            'No Dokumen',
            'Tgl Dokumen',
            'Keterangan',
            'No Order',
            'Status Dokumen',
            'Entry',
            'Last Update',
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
        $spreadsheet->getActiveSheet()->setTitle('Rekap Konsinyasi');

        /** ISI */
        $j = 5;
        $x = 5;
        $no = 0;

        $query = $this->mmaster->export($dfrom, $dto);

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $isi = [
                    $no,
                    $row->i_document, 
                    $row->d_document, 
                    $row->e_remark, 
                    $row->i_document_order, 
                    $row->e_status_name,
                    $row->d_entry,
                    $row->d_update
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
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[1])->setWidth(15);  // Kolom No Dokumen
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[2])->setWidth(10);  // Kolom Tgl Dokumen
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[3])->setWidth(20);  // Kolom Keterangan
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[4])->setWidth(15);  // Kolom Dokumen Order
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[5])->setWidth(15);  // Kolom Status Dokumen
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[6])->setWidth(15);  // Kolom Entry
		$spreadsheet->getActiveSheet()->getColumnDimension($abjad[7])->setWidth(15);  // Kolom Update

        $nama_file = "RekapKonsinyasi" . $dfrom . "_" . $dto . ".xls";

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