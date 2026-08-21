<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Dom\Text;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010704';

    public $COMPANY_JASA = 'jasa';

    public $data_supplier = null;
    public $data_makloon = null;
    public $data_product = null;

    public function __construct()
    {

        parent::__construct();
        cek_session();
        $this->load->library('fungsi');
        $this->load->library('pagination');

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->load->model($this->global['folder'] . '/mmaster');

        $this->init();
    }

    protected function init()
    {
        if ($this->data_supplier == null) {
            $result = [];
            $query = $this->mmaster->get_data_supplier();
            foreach ($query->result() as $row) {
                if (!isset($result[$row->i_supplier])) {
                    $result[$row->i_supplier] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_supplier = $result;
            }
        }

        if ($this->data_makloon == null) {
            $result = [];
            $query = $this->mmaster->get_data_makloon();
            foreach ($query->result() as $row) {
                if (!isset($result[$row->e_type_makloon_name])) {
                    $result[$row->e_type_makloon_name] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_makloon = $result;
            }
        }

        if ($this->data_product == null) {
            $result = [];
            $query = $this->mmaster->get_data_product();
            foreach ($query->result() as $row) {
                $unique = $row->i_product_base . '-' . $row->e_color_name . '-' . $row->e_size_name . '-' . $row->e_satuan_name;
                if (!isset($result[$unique])) {
                    $result[$unique] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_product = $result;
            }
        }
    }

    public function index($offset = NULL)
    {

        $d_berlaku = $this->input->post('d_berlaku');
        // if ($d_berlaku == null || $d_berlaku == '') {
        //     if ($this->uri->segment(4) != null) {
        //         $d_berlaku = date('d-m-Y', strtotime($this->uri->segment(4)));
        //     } else {
        //         $d_berlaku = date('01-m-Y');
        //     }
        // }

        $f_active = 'f';
        if (@$this->input->post('f_active') != null && $this->input->post('f_active') == 'on') {
            $f_active = 't';
        }

        $id_supplier = $this->input->post('id_supplier');
        if ($id_supplier == null || $id_supplier == '' || $id_supplier == 'ALL') {
            $id_supplier = 'ALL';
        }

        $id_company  = $this->session->userdata('id_company');

        $supplier = null;
        if ($id_supplier != null and $id_supplier != 'ALL') {
            $query = $this->mmaster->get_supplier($id_supplier);
            $supplier = $query->row();
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($d_berlaku)),
            'id_supplier' => $id_supplier,
            'd_berlaku' => $d_berlaku,
            'supplier' => $supplier,
            'f_active' => $f_active
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
    {
        $f_active = $this->uri->segment(4);
        $id_supplier = $this->uri->segment(5);
        echo $this->mmaster->data($d_berlaku = null, $id_supplier, $this->i_menu, $this->global['folder'], $f_active);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);

        $id = $this->input->post('id', TRUE);

        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                echo json_encode($data);
            }
        }
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $no = 0;
        $no = (int)$no + 1;
        $num = sprintf("%04d", $no);
        $str = "SC-" . date("ym") . "-" . $num;

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'format'     => $str,
            'bagian'     => $this->mmaster->bagian()->result(),
            'periode'    => $this->mmaster->getperiode()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function tambah_dari_penerimaan_jasa()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $no = 0;
        $no = (int)$no + 1;
        $num = sprintf("%04d", $no);
        $str = "SC-" . date("ym") . "-" . $num;

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah Harga Makloon WIP dari Penerimaan Jasa",
            'title_list' => 'List ' . $this->global['title'],
            'format'     => $str,
            'bagian'     => $this->mmaster->bagian()->result(),
            'periode'    => $this->mmaster->getperiode()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd_jasa', $data);
    }

    public function supplier()
    {
        $filter     = [];
        $q       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');

        $data = $this->mmaster->get_list_supplier($idcompany, $q);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->id,
                'text' => "$key->i_supplier - $key->e_supplier_name",
                'ppn'  => $key->i_type_pajak
            );
        }
        echo json_encode($filter);
    }

    public function get_makloon_type()
    {
        $filter     = [];
        $id_supplier = strtoupper($this->input->get('id_supplier'));

        if ($id_supplier != null) {

            $data = $this->mmaster->get_makloon_type($id_supplier);
            foreach ($data->result() as  $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => "$key->e_type_makloon_name",
                    'userdata'  => $key
                );
            }
        }

        echo json_encode($filter);
    }

    public function proses()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $isupplier     = $this->input->post('isupplier', true);
        $ikodekelompok = $this->input->post('ikodekelompok', true);
        $ikodejenis    = $this->input->post('ikodejenis', true);
        $imaterial     = $this->input->post('imaterial', true);
        $idcompany     = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'isupplier'     => $isupplier,
            'ikodekelompok' => $ikodekelompok,
            'ikodejenis'    => $ikodejenis,
            'imaterial'     => $imaterial,
            'datasup'       => $this->mmaster->getnamasupplier($isupplier, $idcompany)->row(),
            'proses'        => $this->mmaster->getinput($ikodekelompok, $ikodejenis, $isupplier, $imaterial, $idcompany),
            'satuan'        => $this->mmaster->getsatuan($idcompany),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_supplier = $this->input->post('id_supplier');
        $id_type_makloon = $this->input->post('id_type_makloon');
        // $e_remark = $this->input->post('e_remark');

        /**@params Array $items */
        $items = $this->input->post('item');

        /** info */
        $supplier = $this->mmaster->get_supplier($id_supplier)->row();

        /** validasi item (harga, jenis makloon, supplier, harga, d_berlaku) exists */
        if ($this->validasi_item_exists($id_supplier, $id_type_makloon, $items)) {
            return;
        };

        $this->db->trans_begin();

        $insert_ids = [];
        foreach ($items as $item) {
            $id_product_base = $item['id_product_base'];
            $v_price = $item['v_price'];
            $v_price = str_replace(",", "", $v_price);
            $d_berlaku = date('Y-m-d', strtotime($item['d_berlaku']));
            $i_product_supplier = strtoupper($item['i_product_supplier']);

            $e_table_name = 'tr_product_base';
            if (@$item['e_table_name'] != '') {
                $e_table_name = $item['e_table_name'];
            }

            $i_product_jasa = null;
            if (@$item['i_product_jasa'] != '') {
                $i_product_jasa = $item['i_product_jasa'];
            }

            /* check by unique constraint */
            if ($this->mmaster->is_unique_exists($id_supplier, $id_type_makloon, $id_product_base, $d_berlaku, $v_price, $e_table_name, '6')) {
                continue;
            }

            $this->mmaster->insert($id_supplier, $id_product_base, $d_berlaku, $n_qty = 0, $v_price, $e_remark = '', $i_status = null, $id_type_makloon, $i_product_supplier, $e_table_name, $i_product_jasa);
            $insert_ids[] = $this->db->insert_id();
        }

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode' => "$supplier->i_supplier - $supplier->e_supplier_name",
                'id' => implode(",", $insert_ids)
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode Supplier : ' . $supplier->i_supplier);
        }

        $this->load->view('pesan2', $data);
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $idcompany = $this->session->userdata('id_company');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id,
            'data' => $this->mmaster->get_data($id)->row(),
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

        $id = $this->input->post('id', TRUE);
        $d_berlaku = $this->input->post('d_berlaku', TRUE);
        $d_berlaku = date('Y-m-d', strtotime($d_berlaku));

        $v_price = $this->input->post('v_price', TRUE);
        $v_price = str_replace(",", "", $v_price);

        $i_material = $this->input->post('i_material');
        $id_company = $this->session->userdata('id_company');

        $i_product_supplier = $this->input->post('i_product_supplier');

        $this->db->trans_begin();

        $this->mmaster->update_item($id, $d_berlaku, $v_price, $i_product_supplier);

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode' => $i_material,
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' id material makloon item : ' . $id);
        }

        $this->load->view('pesan', $data);
    }

    public function view()
    {

        $id = $this->uri->segment(4);
        $idcompany = $this->session->userdata('id_company');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id,
            'data' => $this->mmaster->get_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function approval()
    {

        $id = $this->uri->segment(4);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id,
            'data' => $this->mmaster->get_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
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
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);

            /** update harga lama dari ini. karena data sudah commit */
            $this->mmaster->update_d_akhir_harga_lama($id);
            echo json_encode(true);
        }
    }

    public function change_status_item_by_header()
    {
        $id = $this->input->post('id', true);
        $i_status = $this->input->post('i_status', true);

        $this->db->trans_begin();

        $this->mmaster->change_status_item_by_header($id, $i_status);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $i_status . ' Id : ' . $this->input->post('id', true));
            echo json_encode(true);
        }
    }

    public function get_list_product()
    {
        $filter = [];

        $q = $this->input->get('q');
        $id_company  = $this->session->userdata('id_company');

        $query = $this->mmaster->get_list_product($id_company, $q);

        foreach ($query->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => "$row->i_product_base - $row->e_product_basename - $row->e_color_name - $row->i_size",
                'userdata' => $row
            );
        }

        echo json_encode($filter);
    }

    public function get_list_product_penerimaan_jasa()
    {
        $filter = [];

        $q = $this->input->get('q');
        $id_company  = $this->session->userdata('id_company');

        $query = $this->mmaster->get_list_product_penerimaan_jasa($id_company, $q);

        foreach ($query->result() as $row) {
            $filter[] = array(
                'id'   => $row->id_product,
                'text' => "$row->i_product_jasa - $row->e_product_jasa_name - $row->e_color_name $row->e_size_name",
                'userdata' => $row
            );
        }

        echo json_encode($filter);
    }

    public function get_list_supplier()
    {
        $filter = [];
        $q         = strtoupper($this->input->get('q'));
        $id_company    = $this->session->userdata('id_company');

        $data = $this->mmaster->get_list_supplier($id_company, $q);
        $filter[] = array(
            'id'   => 'ALL',
            'text' => 'All Supplier',
        );
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->id,
                'text' => "$key->i_supplier - $key->e_supplier_name",
            );
        }
        echo json_encode($filter);
    }

    public function changestatusarray()
    {
        $id = explode(',', $this->input->post('id', true));
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $this->db->trans_begin();
        foreach ($id as $i) {
            $this->mmaster->changestatus($i, $istatus);
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();

            foreach ($id as $i) {
                /** update harga lama dari ini. karena data sudah commit */
                $this->mmaster->update_d_akhir_harga_lama($i);
                $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $i);
            }

            echo json_encode(true);
        }
    }

    public function check_multi_approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approval Dokumen " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
        );

        $this->Logger->write('Membuka Form Approval ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist_approve', $data);
    }

    public function data_list_approval()
    {
        echo $this->mmaster->data_list_approval($this->global['folder']);
    }

    public function export_harga()
    {
        ini_set('memory_limit', -1);
        set_time_limit(300);

        /** Parameter */
        $f_active = $this->input->post('f_active');
        $id_supplier = $this->input->post('id_supplier');
        $date_now = date('Y-m-d_H-i-s');
        $nama_file = "";
        $ada_data = true;
        /** End Parameter */


        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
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
                    'size'   => 26
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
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
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]

        );

        $sharedStyle3->applyFromArray(
            [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'color' => ['rgb' => warna_rgb()],
                ],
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
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        // $abjad  = range('A', 'Z');
        $abjad = [];
        foreach (excelColumnRange('A', 'ZZ') as $row) {
            $abjad[] = $row;
        }
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $empat = 4;
        $lima = 5;

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "MASTER HARGA MAKLOON WIP PER SUPPLIER")
            ->setCellValue("A3", "Periode Export : $date_now");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $query = $this->mmaster->data_export($id_supplier, $f_active);

        $header = [
            'No',
            'Supplier',
            'Jenis Makloon',
            'Kode Produk',
            'Nama Produk',
            'Harga',
            'Warna',
            'Size',
            'Satuan',
            'Kode Produk Supplier',
            'Tanggal Berlaku',
            'Tanggal Akhir',
        ];

        $h = 5;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $isi = [
                    $no,
                    $row->e_supplier_name,
                    $row->e_type_makloon_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->v_price,
                    $row->e_color_name,
                    $row->i_size,
                    $row->e_satuan_name,
                    $row->i_product_supplier,
                    $row->d_berlaku,
                    $row->d_akhir,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[5] . $x . ":" . $abjad[5] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        } else {
            $ada_data = false;
        }

        $nama_file = "Master_Harga_Makloon_WIP_Persupplier_" . $id_supplier . '_' . $date_now . ".xlsx";
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();
        $response =  array(
            'file'      => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
            'data'      => $ada_data,
        );
        die(json_encode($response));
    }

    private function validasi_item_exists($id_supplier, $id_type_makloon, $items = [])
    {
        $err_data = [];
        $response = [
            'status' => false,
            'message' => 'Terjadi Kesalahan, hubungi Administrator',
            'data' => $err_data
        ];

        $is_exists = false;

        foreach ($items as $item) {
            $id_product_base = $item['id_product_base'];
            $v_price = $item['v_price'];
            $v_price = str_replace(",", "", $v_price);
            $d_berlaku = date('Y-m-d', strtotime($item['d_berlaku']));

            /** validasi item (harga, jenis makloon, supplier, harga, d_berlaku) exists */
            $e_table_name = 'tr_product_base';
            if (@$item['e_table_name'] != '') {
                $e_table_name = $item['e_table_name'];
            }
            $item_info = $this->mmaster->validasi_item_exists(@$id_supplier, @$id_type_makloon, $id_product_base, $v_price, $d_berlaku, $e_table_name);
            if (@$item_info->id != null) {
                $is_exists = true;

                $harga = number_format($item_info->v_price, 2);
                $tanggal = date('d-m-Y', strtotime($item_info->d_berlaku));

                $err_data['item'][] = <<<TEXT
                {$item_info->i_product_base} {$item_info->e_color_name} {$item_info->e_size_name}, Harga: {$harga},
                Tgl: {$tanggal}
                TEXT;
                break;
            }
        }

        if ($is_exists) {
            $response = [
                'status' => false,
                'message' => 'Item berikut sudah ada!',
                'data' => $err_data
            ];

            $this->load->view('pesan3', $response);

            return true;
        }
    }

    public function download_template()
    {
        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        );


        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        );
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('B', 'K') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Master Harga Makloon WIP Per Supplier')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
        ;

        $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'Kode Supplier')
            ->setCellValue('C7', 'Jenis Makloon')
            ->setCellValue('D7', 'Kode Produk')
            ->setCellValue('E7', 'Nama Produk')
            ->setCellValue('F7', 'Motif/Warna')
            ->setCellValue('G7', 'Size')
            ->setCellValue('H7', 'Satuan')
            ->setCellValue('I7', 'Harga')
            ->setCellValue('J7', 'Tanggal Berlaku')
            ->setCellValue('K7', 'Kode Produk Supplier');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:H2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("I8:I2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()->getStyle("J8:K2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '1')
            ->setCellValue('B8', 'A11')
            ->setCellValue('C8', 'JAHIT')
            ->setCellValue('D8', 'WJS512000')
            ->setCellValue('E8', 'SOFA BAYI SAILOR (59X58X12)')
            ->setCellValue('F8', 'TIDAK ADA')
            ->setCellValue('G8', 'ALL SIZE')
            ->setCellValue('H8', 'PIECES')
            ->setCellValue('I8', 2150)
            ->setCellValue('J8', '2026-01-02')
            ->setCellValue('K8', 'WJS512000JH - CONTOH');

        $sheet = $spreadsheet->getActiveSheet();

        for ($i = 8; $i <= 500; $i++) {
            $validation = $sheet->getCell('J' . $i)->getDataValidation();
            $validation->setType(DataValidation::TYPE_CUSTOM);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setErrorTitle('Input Error');
            $validation->setError('Format tanggal harus YYYY-MM-DD');
            $validation->setPromptTitle('Format Tanggal');
            $validation->setPrompt('Masukkan tanggal dengan format YYYY-MM-DD');

            // Validasi format YYYY-MM-DD
            $validation->setFormula1('=AND(LEN(J' . $i . ')=10, MID(J' . $i . ',5,1)="-", MID(J' . $i . ',8,1)="-")');
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:K7');
        // $spreadsheet->getActiveSheet()->getColumnDimension('J')->setVisible(false);

        /** sheet supplier sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Supplier");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Supplier")
            ->setCellValue("D1", "PKP");

        foreach (range('A', 'D') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_supplier($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_supplier)
                    ->setCellValue("C" . $kolom, $row->e_supplier_name)
                    ->setCellValue("D" . $kolom, (@$row->f_pkp) == 't' ? 'TRUE' : 'FALSE');

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet supplier */

        /** sheet material sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Product");

        $sheet
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Barang")
            ->setCellValue("D1", "Motif/Warna")
            ->setCellValue("E1", "Size")
            ->setCellValue("F1", "Satuan");

        foreach (range('A', 'F') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_product_makloon();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_product_base)
                    ->setCellValue("C" . $kolom, $row->e_product_basename)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->e_size_name)
                    ->setCellValue("F" . $kolom, $row->e_satuan_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet supplier */

        /** sheet makloon sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Makloon");

        $sheet
            ->setActiveSheetIndex(3)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Nama Makloon")
            ->setCellValue("C1", "Nama Jasa")
            ->setCellValue("D1", "ID Tipe Makloon");;

        foreach (range('A', 'D') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_makloon();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(3)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->e_type_makloon_name)
                    ->setCellValue("C" . $kolom, $row->e_nama_jasa)
                    ->setCellValue("D" . $kolom, $row->id_type_makloon);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet makloon sebagai referensi */

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_harga_makloon_wip.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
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

        $data_valid = [];
        $data_invalid = [];
        $duplicate_excel = [];

        $existing_harga_makloon_wip = $this->mmaster->get_all_harga_makloon_wip_exists($this->id_company)->result();
        $existing_harga_makloon_wip = array_column($existing_harga_makloon_wip, 'key_value');

        for ($n = 9; $n <= $highestRow; $n++) {
            $_data = [
                'i_supplier' => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue()),
                'e_type_makloon_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue()),
                'i_product_base' => strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue()),
                'e_product_basename' => strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue()),
                'e_color_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue()),
                'e_size_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue()),
                'e_satuan_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue()),
                'v_price' => strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue()),
                'd_berlaku' => strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue()) /* date('Y-m-d') */,
                'i_product_supplier' => strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getFormattedValue()),
            ];

            if ($_data['i_supplier'] == '') {
                break;
            }

            $is_item_valid = true;
            /** cek supplier */
            if ($_data['i_supplier'] == null || !isset($this->data_supplier[$_data['i_supplier']])) {
                $_data['errors'][] = 'i_supplier';
                $is_item_valid = false;
            }

            /** cek product */
            $unique = $_data['i_product_base'] . '-' . $_data['e_color_name'] . '-' . $_data['e_size_name'] . '-' . $_data['e_satuan_name'];
            if (!isset($this->data_product[$unique])) {
                $_data['errors'][] = 'i_product_base';
                $is_item_valid = false;
            }

            /** cek type makloon */
            if ($_data['e_type_makloon_name'] == null || !isset($this->data_makloon[$_data['e_type_makloon_name']])) {
                $_data['errors'][] = 'e_type_makloon_name';
                $is_item_valid = false;
            }

            if (in_array($_data['i_supplier'] . $_data['e_type_makloon_name'] . $_data['i_product_base'] . $_data['e_color_name'] . $_data['e_size_name'] . $_data['e_satuan_name'] . $_data['v_price'] . $_data['d_berlaku'], $existing_harga_makloon_wip)) {
                $_data['errors'][] = 'duplicate';
                $is_item_valid = false;
            }

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_supplier'] . '|' . $_data['e_type_makloon_name'] . '|' . $_data['i_product_base'] . '|' . $_data['e_color_name'] . '|' . $_data['e_size_name'] . '|' . $_data['e_satuan_name'] . '|' . $_data['v_price'] . '|' . $_data['d_berlaku'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'][] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($_data['d_berlaku'] == null || (strlen($_data['d_berlaku']) != 10 || (substr($_data['d_berlaku'], 4, 1) != '-' && substr($_data['d_berlaku'], 7, 1) != '-'))) {
                $_data['errors'][] = 'd_berlaku';
                $is_item_valid = false;
            }

            if ($is_item_valid) {
                $_data['id_product_base'] = $this->data_product[$unique]['id'];
                $_data['id_type_makloon'] = $this->data_makloon[$_data['e_type_makloon_name']]['id_type_makloon'];
                $_data['id_supplier'] = $this->data_supplier[$_data['i_supplier']]['id'];

                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }

        /** check for duplicate items */
        /* $data_valid_new = [];
        if (!empty($data_valid)) {
            $query = $this->mmaster->data_duplicate_check($data_valid);
            if ($query->num_rows() >= 1) {
                foreach ($query->result() as $row) {
                    $_data = (array) json_decode($row->string_json);
                    if ((int) $row->id > 0) {
                        $_data['errors'][] = 'row';
                        $data_invalid[] = $_data;
                    } else {
                        $data_valid_new[] = $_data;
                    }
                }
            }
        } */

        $viewdata = [
            'folder' => $this->global['folder'],
            'title' => 'Review Import',
            'title_list' => 'List ' . $this->global['title'],
            'data' => [
                'valid' => $data_valid,
                'invalid' => $data_invalid
            ]
        ];

        if (file_exists($uploadFile)) {
            unlink($uploadFile);
        }

        echo $this->load->view(
            $this->global['folder'] . '/vformreview_import',
            $viewdata,
            true
        );
    }

    public function simpan_upload()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $items = $this->input->post('items');
        if (empty($items)) {
            echo json_encode($response);
            return;
        }

        $this->db->trans_begin();

        foreach ($items as $item) {
            $id_supplier = $item['id_supplier'];
            $id_product_base = $item['id_product_base'];
            $d_berlaku = $item['d_berlaku'];
            $v_price = $item['v_price'];
            /* default status langsung wait approve */
            $i_status = '2';
            $id_type_makloon = $item['id_type_makloon'];
            $i_product_supplier = $item['i_product_supplier'];
            $this->mmaster->insert($id_supplier, $id_product_base, $d_berlaku, $n_qty = 0, $v_price, $e_remark = '', $i_status, $id_type_makloon, $i_product_supplier, $e_table_name = null);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response['message'] = "Error model";
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Upload Harga Makloon Material, Company:' . $this->id_company);

            $response['status'] = 'success';
            $response['message'] = "Data uploaded successfully!";
        }

        echo json_encode($response);
    }
}

/* End of file Cform.php */
