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
    public $i_menu = "2110704";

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

    function data_list()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        
        echo $this->mmaster->data_list($dfrom, $dto);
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
        
        // var_dump($_POST); die;
        
        $d_document = date('Y-m-d');
        $e_remark   = $this->input->post('e_remark', TRUE);
        $id_bon_konsinyasis = $this->input->post('id_bon_konsinyasi', TRUE);

        $id_bon_konsinyasi = implode(",", $id_bon_konsinyasis);
        
        $sql = "
            WITH cte As (
                SELECT 
                    b.id as id_bon_item, a.id_customer, b.id_product, b.n_quantity,
                    b.id_price, d.i_price, b.v_price, b.n_discount1, b.n_discount2, b.n_discount3,
                    b.v_discount_rp, b.e_remark,
                    DENSE_RANK() OVER (
                        PARTITION BY a.id_customer, b.id_product
                        ORDER by b.id_price, b.v_price, b.n_discount1, b.n_discount2, b.n_discount3
                    ) AS spb_rank,
                    case
                        when x.id_bon_item is not null then false
                        else true
                    end as f_insert
                FROM tm_bon_konsinyasi a
                inner join tm_bon_konsinyasi_item b on (a.id = b.id_document)
                inner join tr_product_price_konsinyasi c on b.id_price = c.id
                inner join tr_price_group_konsinyasi d on c.id_price_group = d.id
                left join (
                    select a.id_bon_item from tm_spb_konsinyasi_item a
                    inner join tm_spb_konsinyasi b on a.id_document = b.id
                    where b.id_company = $this->id_company and b.i_status in ('1', '2', '3', '6')
                ) x on b.id = x.id_bon_item
                where a.id in ($id_bon_konsinyasi)
                ORDER by a.id_customer, spb_rank, b.id_product
            ) SELECT * FROM CTE WHERE f_insert = true
        ";

        $data = $this->db->query($sql)->result();

        $header = [];
        $documents_created = [];
        $log = 'Simpan Data SPB Konsinyasi ID ';

        $thbl = date('ym', strtotime($d_document));
        $current_no  = $this->mmaster->get_last_running($thbl) ?? 0;

        $this->db->trans_begin();

        foreach ($data as $row) {

            $key = $row->id_customer . '_' . $row->spb_rank;

            if (!isset($header[$key])) {

            $current_no++;
            $i_document = 'SPB-' . $thbl . '-' . $row->i_price . str_pad($current_no, 6, '0', STR_PAD_LEFT);

            $this->db->insert('tm_spb_konsinyasi', [
                'id_company'    => $this->id_company,
                'i_document'   => $i_document,
                'd_document'   => $d_document,
                'id_customer'   => $row->id_customer,
                'e_remark'     => $e_remark
            ]);
            
            $header[$key] = $this->db->insert_id();
            $documents_created[] = $i_document;
            $log .= ', ' . $header[$key];
            }

            $this->db->insert('tm_spb_konsinyasi_item', [
                'id_document'   => $header[$key],
                'id_bon_item'   => $row->id_bon_item,
                'id_product'    => $row->id_product,
                'id_price'      => $row->id_price,
                'v_price'       => $row->v_price,
                'n_quantity'    => $row->n_quantity,
                'n_discount1'   => $row->n_discount1,
                'n_discount2'   => $row->n_discount2,
                'n_discount3'   => $row->n_discount3,
                'v_discount_rp' => $row->v_discount_rp,
                'e_remark'      => $row->e_remark
            ]);
        }

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message'  => 'Data SPB Konsinyasi Gagal Simpan :(',
                'i_document' => null
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write($this->id_company, $this->username, $log);
            $data = array(
                'sukses' => true,
                'message'  => count($documents_created) . ' Data SPB Konsinyasi Berhasil Simpan',
                'i_document' => implode(', ', $documents_created)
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
        
        $id = $this->input->post('id', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);

        $this->db->trans_begin();

        $this->mmaster->update($id, $e_remark);

        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message'  => 'Data SPB Konsinyasi Gagal Diperbarui :('
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Update Data '.$this->global['title']);
            $data = array(
                'sukses' => true,
                'message'  => 'Data SPB Konsinyasi Berhasil Diperbarui.'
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
            'detail'     => $this->mmaster->getDetail($id)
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

    public function changestatus()
    {

        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        
        if ($istatus == '6') {
            
            // AMBIL LIST BON ITEM DARI DOKUMEN YANG MAU DI APPROVE
            $listBonItem = $this->db->query("
                select id_bon_item from tm_spb_konsinyasi_item where id_document = $id
            ")->result();

            // CEK APAKAH ADA ID BON ITEM YANG SUDAH DI APPROVE
            foreach ($listBonItem as $row) {

                $id_bon_item = $row->id_bon_item;
                $check = $this->mmaster->checkBonItem($id_bon_item);

                if ($check->num_rows() > 0) {
                    $data = $check->row();
                    echo json_encode([
                        'status'  => 'order',
                        'message' => "Produk $data->i_product_base Dengan Kode Bon Konsinyasi $data->i_document_bon Sudah Selesai di Dokumen SPB Konsinyasi $data->i_document"
                    ]);
                    return;
                }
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => '' 
            ]);
        }
    }

    public function transferSPB()
    {
        $id = $this->input->post('id');
        $d_document = date('Y-m-d');
        
        // RUNNING ID SPB
        $id_spb = $this->mmaster->runningid();
        
        // GET DATA HEADER SPB KONSINYASI BUAT DI INSERT KE SPB
        $header = $this->mmaster->dataInsertHeaderSPB($id)->row();

        if (!$header) {
            echo json_encode([
                'status' => false,
                'message' => 'Data SPB Konsinyasi tidak ditemukan.'
            ]);
            return;
        }

        // JIKA TIDAK ADA BAGIAN KONSINYASI, TIDAK DAPAT TRANSFER DATA
        if (!$header->i_bagian) {
            echo json_encode([
                'status' => false,
                'message' => 'Bagian Konsinyasi Tidak Ditemukan.'
            ]);
            return;
        }

        // JIKA TIDAK ADA KODE HARGA, TIDAK DAPAT TRANSFER DATA
        if (!$header->id_harga_kode) {
            echo json_encode([
                'status' => false,
                'message' => 'Customer Belum Memiliki Kode Harga.'
            ]);
            return;
        }

        // ID BAGIAN DAN CUSTOMER HASIL GET DATA SPB KONSINYASI
        $i_bagian = $header->i_bagian;
        $id_customer = $header->id_customer;

        // GENERATE NO DOKUMEN
        $i_document = $this->mmaster->runningnumber(date('ym', strtotime($d_document)), date('Y', strtotime($d_document)), $i_bagian, $id_customer);
        
        $this->db->trans_begin();
        
        // INSERT HEADER
        $insertHeader = "
            INSERT INTO produksi.tm_spb (
                id, id_company, i_document, d_document, i_bagian, id_customer, id_harga_kode, id_area, id_salesman, e_remark, 
                i_status, d_approve, e_approve, e_jenis_spb, id_jenis_barang_keluar, n_ppn, f_spb_stockdaerah, f_kons, f_jasa
            ) VALUES ( 
                $id_spb, $this->id_company, '$i_document', '$d_document', '$i_bagian', $id_customer, $header->id_harga_kode, $header->id_area, $header->id_salesman,
                {$this->db->escape($header->e_remark)}, '6', '$d_document', '$this->username', 'Transfer', '1', $header->n_ppn, FALSE, TRUE, FALSE
            )
        ";
        $this->db->query($insertHeader);

        // INSERT ITEM
        $insertItem = "
            INSERT INTO produksi.tm_spb_item (id_company, id_document, id_product, n_quantity, n_quantity_default, n_quantity_sisa, v_price, n_diskon1, n_diskon2, n_diskon3, v_diskon_tambahan, e_remark)
            select
                b.id_company,
                $id_spb as id_document,
                a.id_product,
                sum(a.n_quantity) as n_quantity,
                sum(a.n_quantity) as n_quantity_default,
                sum(a.n_quantity) as n_quantity_sisa,
                a.v_price,
                a.n_discount1,
                a.n_discount2,
                a.n_discount3,
                sum(a.v_discount_rp) as v_discount_rp,
                string_agg(a.e_remark::text, ' , ') as e_remark
            from tm_spb_konsinyasi_item a
            inner join tm_spb_konsinyasi b on a.id_document = b.id 
            where a.id_document = $id
            group by 1,2,3,7,8,9,10
        ";
        $this->db->query($insertItem);

        // UPDATE SPB KONSINYASI
        $data = array(
            'd_transfer' => $d_document,
            'id_spb' => $id_spb
        );
        $this->db->where('id', $id);
        $this->db->update('tm_spb_konsinyasi', $data);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => 'Transfer SPB Gagal.' 
            ]);
            return;
        } else {
            $this->db->trans_commit();
            $this->Logger->write("Transfer SPB Konsinyasi $id ke Dokumen SPB $id_spb Oleh $this->username");
            echo json_encode([
                'status' => true,
                'message' => 'Transfer SPB Berhasil.' 
            ]);
            return;
        }
    }

    public function get_customer()
    {
        $filter = [];
        
        $cari = $this->input->get('q');

        $data = $this->M_custom->getCustomerKonsinyasi($cari, $this->id_company, $this->username);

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

    public function get_price()
    {
        $filter = [];
        
        $cari = $this->input->get('q');
        $id_product = $this->input->get('id_product');
        $id_customer = $this->input->get('id_customer');
        $d_document = $this->input->get('d_document');

        $data = $this->mmaster->get_price($cari, $id_product, $id_customer, $d_document);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_name,
                    'v_price' => $row->v_price,
                    'n_ppn' => $row->n_ppn,
                );
            }
        }

        echo json_encode($filter);
    }

    public function get_product()
    {
        $filter = [];
        
        $cari = $this->input->get('q');

        $data = $this->mmaster->get_product($cari);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_name
                );
            }
        }

        echo json_encode($filter);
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
            ->setCellValue("A1", "SPB KONSINYASI - $cabang")
            ->setCellValue("A2", 'Periode ' . $dfrom . " s/d " . $dto)
            ->setCellValue("A3", "");

        $h1 = 1;
        $h2 = 2;
        $h3 = 3;
        $h4 = 4;

        $header = [
            'No',
            'No. Dok',
            'Tgl. Dok',
            'Kode Customer',
            'Nama Customer',
            'Gross',
            'Discount',
            'DPP',
            'PPN',
            'Netto',
            'No. Bon K',
            'Keterangan',
            'Status',
            'Tgl. Transfer',
            'Entry'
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
        $spreadsheet->getActiveSheet()->setTitle('SPB KONSINYASI');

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
                    $row->i_document, 
                    $row->d_document, 
                    $row->i_customer,
                    $row->e_customer_name, 
                    $row->v_bruto, 
                    $row->v_discount, 
                    $row->v_dpp, 
                    $row->v_ppn, 
                    $row->v_netto, 
                    $row->i_document_bon, 
                    $row->e_remark, 
                    $row->f_status, 
                    $row->d_transfer, 
                    $row->d_entry
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->getActiveSheet()->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2,$abjad[0] . $j . ':' . $abjad[count($header) - 1] . $j);                    
                }
                $j++;
            }

            $spreadsheet->getActiveSheet()
                    ->getStyle($abjad[5] . $x . ':' . $abjad[9] . $j)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }

        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
        }


		/** SHEET 2 */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue("A1", "DETAIL SPB KONSINYASI - $cabang")
            ->setCellValue("A2", 'Periode ' . $dfrom . " s/d " . $dto)
            ->setCellValue("A3", "");

        $header2 = [
            'No',
            'No. Dok',
            'Kode Product',
            'Nama Product',
            'Qty',
            'Harga',
            '% Disc 1',
            'Rp Disc 1',
            '% Disc 2',
            'Rp Disc 2',
            '% Disc 3',
            'Rp Disc 3',
            'Disc Rupiah',
            'Gross',
            'Total Discount',
            'DPP',
            'PPN',
            'Netto',
            'Keterangan',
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
                    $row->i_document,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->n_quantity,
                    $row->v_price,
                    $row->n_discount1,
                    $row->v_discount1,
                    $row->n_discount2,
                    $row->v_discount2,
                    $row->n_discount3,
                    $row->v_discount3,
                    $row->v_discount_rp,
                    $row->v_bruto,
                    $row->v_discount_total,
                    $row->v_dpp,
                    $row->v_ppn,
                    $row->v_netto,
                    $row->e_remark,
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->getActiveSheet()->setCellValue($abjad[$i] . $j2, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2,$abjad[0] . $j2 . ':' . $abjad[count($header2) - 1] . $j2);                    
                }
                $j2++;
            }

            // FORMAT RUPIAH
            $currencyColumns = ['F', 'H', 'J', 'L', 'M', 'N', 'O', 'P', 'Q', 'R'];
            foreach ($currencyColumns as $col) {
                $spreadsheet->getActiveSheet()
                    ->getStyle($col . $x . ':' . $col . $j2)
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            }

            $percentColumns = ['G','I','K'];
            foreach ($percentColumns as $col) {
                $spreadsheet->getActiveSheet()
                    ->getStyle($col . $x . ':' . $col . $j2)
                    ->getNumberFormat()
                    ->setFormatCode('0.00"%"');
            }
        }

        for ($i = 0; $i < count($header2); $i++) {
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
        }
        
        $nama_file = "SPB KONSINYASI" . $dfrom . "_" . $dto . ".xls";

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