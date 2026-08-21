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
    public $i_menu = '2010705';

    public $COMPANY_JASA = 'jasa';

    public $data_customer = null;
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
        if ($this->data_customer == null) {
            $result = [];
            $query = $this->mmaster->get_data_customer();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_customer))])) {
                    $result[trim(strtoupper($row->i_customer))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_customer = $result;
            }
        }

        if ($this->data_makloon == null) {
            $result = [];
            $query = $this->mmaster->get_data_makloon();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->e_type_makloon_name))])) {
                    $result[trim(strtoupper($row->e_type_makloon_name))] = (array) $row;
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
                $unique = trim(strtoupper($row->i_product_base)) . trim(strtoupper($row->e_color_name)) . trim(strtoupper($row->e_size_name));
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
        $f_active = 'f';
        if (@$this->input->post('f_active') != null && $this->input->post('f_active') == 'on') {
            $f_active = 't';
        }

        $id_company_customer = $this->input->post('id_company_customer');
        $customer = null;
        if ($id_company_customer == null || $id_company_customer == '' || $id_company_customer == 'ALL') {
            $id_company_customer = 'ALL';
        } else {
            $customer = $this->mmaster->get_customer($this->id_company, $id_company_customer);
        }

        $id_company  = $this->session->userdata('id_company');

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'id_company_customer' => $id_company_customer,
            'customer' => $customer,
            'f_active' => $f_active
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
    {
        $f_active = $this->uri->segment(4);
        $id_company_customer = $this->uri->segment(5);
        echo $this->mmaster->data($id_company_customer, $f_active);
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
                'userdata'  => $key
            );
        }
        echo json_encode($filter);
    }

    public function get_list_type_makloon_base()
    {
        $filter     = [];
        $q = $this->input->get('q');
        $data = $this->mmaster->get_list_type_makloon_base($q);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->id,
                'text' => "$key->e_type_makloon_name",
                'userdata'  => $key
            );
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

        $id_company_customer = $this->input->post('id_company_customer');
        $id_customer = $this->input->post('id_customer');
        $id_type_makloon_base = $this->input->post('id_type_makloon_base');
        // $e_remark = $this->input->post('e_remark');

        /**@params Array $items */
        $items = $this->input->post('item');

        $this->db->trans_begin();

        $insert_ids = [];
        foreach ($items as $item) {
            $id_product = $item['id_product'];
            $table_name = $item['table_name'];
            $v_price = $item['v_price'];
            $v_price = str_replace(",", "", $v_price);
            $d_berlaku = date('Y-m-d', strtotime($item['d_berlaku']));

            $this->mmaster->insert($this->id_company, $id_customer, $id_product, $id_type_makloon_base, $v_price, $d_berlaku, $table_name);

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
                'kode' => implode(",", $insert_ids),
                'id' => implode(",", $insert_ids)
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . implode(",", $insert_ids));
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

        $d_akhir = $this->input->post('d_akhir', TRUE);
        $d_akhir = date('Y-m-d', strtotime($d_akhir));
        if ($d_akhir == '1970-01-01') {
            $d_akhir = null;
        }

        $v_price = $this->input->post('v_price', TRUE);
        $v_price = str_replace(",", "", $v_price);

        $this->db->trans_begin();

        $this->mmaster->update_item($id, $d_akhir, $v_price, $d_berlaku);

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode' => $id,
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' id material makloon item : ' . $id);
        }

        $this->load->view('pesan', $data);
    }

    public function view()
    {

        $id = $this->uri->segment(4);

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
        die('y');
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
        $limit = $this->input->get('per_page');
        $page = $this->input->get('page');
        $id_company_customer = $this->input->get('id_company_customer');

        $query = $this->mmaster->get_list_product($q, $id_company_customer, $limit, $page);
        $total = $this->mmaster->get_list_product($q, $id_company_customer)->num_rows();
        foreach ($query->result() as $row) {
            $_filter = [
                'id' => $row->id,
                'text' => "$row->i_product - $row->e_product - $row->e_color_name $row->e_size_name",
                'userdata' => $row
            ];

            if ($row->d_berlaku_start != null) {
                $_filter['userdata']->d_berlaku_start_dmy = date('d-m-Y', strtotime($row->d_berlaku_start));
            }

            $filter[] = $_filter;
        }
        echo json_encode([
            'incomplete_results' => false,
            'items' => $filter,
            'total' => $total
        ]);
    }

    public function get_list_customer()
    {
        $filter = [];
        $q         = strtoupper($this->input->get('q'));
        $id_company    = $this->session->userdata('id_company');

        $data = $this->mmaster->get_list_customer($id_company, $q);
        $filter[] = array(
            'id'   => 'ALL',
            'text' => 'All Customer',
        );
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->id_company_customer,
                'text' => "$key->i_customer - $key->e_customer_name",
                'f_pkp'  => $key->f_pkp,
                'id_customer' => $key->id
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $this->input->post('id', true));
            /** update harga lama dari ini. karena data sudah commit */
            foreach ($id as $i) {
                $this->mmaster->update_d_akhir_harga_lama($i);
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
        $id_company_customer = $this->input->post('id_company_customer');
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
            ->setCellValue("A2", "MASTER HARGA PRODUK MAKLOON")
            ->setCellValue("A3", "Periode Export : $date_now");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $query = $this->mmaster->data_export($id_company_customer, $f_active);

        $header = [
            'No',
            'Customer (ERP)',
            'Kode Makloon',
            'Jenis Makloon',
            'Kode Jasa',
            'Nama Jasa',
            'Harga',
            'Tgl Berlaku',
            'Tgl Akhir',
            'Kode Produk',
            'Nama Produk',
            'Motif Produk',
            'Size Produk',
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
                    $row->e_customer_name,
                    $row->i_type_makloon,
                    $row->e_type_makloon_name,
                    $row->i_kode_jasa,
                    $row->e_nama_jasa,
                    $row->v_price,
                    $row->d_berlaku,
                    $row->d_akhir,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[6] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        } else {
            $ada_data = false;
        }

        $nama_file = "Master_Harga_Produk_Makloon_" . $id_company_customer . '_' . $date_now . ".xlsx";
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
        foreach (range('B', 'J') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Master Harga Produk Makloon')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
        ;

        $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'Kode Customer')
            ->setCellValue('C7', 'Jenis Makloon')
            ->setCellValue('D7', 'Kode Produk')
            ->setCellValue('E7', 'Nama Produk')
            ->setCellValue('F7', 'Motif/Warna')
            ->setCellValue('G7', 'Size')
            ->setCellValue('H7', 'Satuan')
            ->setCellValue('I7', 'Harga')
            ->setCellValue('J7', 'Tanggal Berlaku');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:H2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("I8:I2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()->getStyle("J8:J2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '1')
            ->setCellValue('B8', 'CIA')
            ->setCellValue('C8', 'JAHIT')
            ->setCellValue('D8', 'WJS512000')
            ->setCellValue('E8', 'SOFA BAYI SAILOR (59X58X12)')
            ->setCellValue('F8', 'TIDAK ADA')
            ->setCellValue('G8', 'ALL SIZE')
            ->setCellValue('H8', 'PIECES')
            ->setCellValue('I8', 2150)
            ->setCellValue('J8', '2026-01-02');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:J7');
        $spreadsheet->getActiveSheet()->getColumnDimension('J')->setVisible(false);

        /** sheet customer sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Customer");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Customer");

        foreach (range('A', 'C') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_data_customer($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_customer)
                    ->setCellValue("C" . $kolom, $row->e_customer_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet customer */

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

        $query = $this->mmaster->get_data_product();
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
        /** sheet material */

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

        $query = $this->mmaster->get_data_makloon();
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
        $nama_file = "Template_harga_produk_makloon.xlsx";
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

        /** load data pndukukng */
        if ($this->data_customer == null || $this->data_product == null || $this->data_makloon == null) {
            $this->init();
        }

        $data_valid = [];
        $data_invalid = [];
        $duplicate_excel = [];
        for ($n = 9; $n <= $highestRow; $n++) {
            $_data = [
                'i_customer' => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue()),
                'e_type_makloon_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue()),
                'i_product_base' => strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue()),
                'e_product_basename' => strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue()),
                'e_color_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue()),
                'e_size_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue()),
                'e_satuan_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue()),
                'v_price' => strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue()),
                'd_berlaku' => /* strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue()) */ date('Y-m-d'),
            ];

            if ($_data['i_customer'] == '') {
                break;
            }

            $is_item_valid = true;
            /** cek customer */
            if ($_data['i_customer'] == null || !array_key_exists(trim(strtoupper($_data['i_customer'])), $this->data_customer)) {
                $_data['errors'] = 'i_customer';
                $is_item_valid = false;
            }

            /** cek product */
            $unique = trim(strtoupper($_data['i_product_base'])) . trim(strtoupper($_data['e_color_name'])) . trim(strtoupper($_data['e_size_name']));
            if (!array_key_exists($unique, $this->data_product)) {
                $_data['errors'] = 'i_product_base';
                $is_item_valid = false;
            }

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_customer'] . '|' . $_data['e_type_makloon_name'] . '|' . $_data['i_product_base'] . '|' . $_data['e_color_name'] . '|' . $_data['e_size_name'] . '|' . $_data['e_satuan_name'] . '|' . $_data['v_price'] . '|' . $_data['d_berlaku'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($is_item_valid) {
                $_data['id_product_base'] = $this->data_product[$unique]['id'];
                $_data['table_name'] = $this->data_product[$unique]['table_name'];
                $_data['id_type_makloon'] = $this->data_makloon[trim(strtoupper($_data['e_type_makloon_name']))]['id_type_makloon'];
                $_data['id_customer'] = $this->data_customer[trim(strtoupper($_data['i_customer']))]['id'];

                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }

        /* $count_before = count($data_valid) + count($data_invalid);

        $data_valid = $this->remove_duplicate($data_valid);
        $data_invalid = $this->remove_duplicate($data_invalid);

        $count_after = count($data_valid) + count($data_invalid); */

        $viewdata = [
            'folder' => $this->global['folder'],
            'title' => 'Review Import',
            'title_list' => 'List ' . $this->global['title'],
            'data' => [
                'valid' => $data_valid,
                'invalid' => $data_invalid,
                /* 'count_before' => $count_before,
                'count_after' => $count_after, */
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
            $id_customer = $item['id_customer'];
            $id_product_base = $item['id_product_base'];
            $d_berlaku = $item['d_berlaku'];
            $v_price = $item['v_price'];
            $table_name = $item['table_name'];
            /* default status langsung wait approve */
            $i_status = '2';
            $id_type_makloon = $item['id_type_makloon'];
            $this->mmaster->insert($this->id_company, $id_customer, $id_product_base, $id_type_makloon, $v_price, $d_berlaku, $table_name);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response['message'] = "Error model";
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Upload Harga Produk Makloon, Company:' . $this->id_company);

            $response['status'] = 'success';
            $response['message'] = "Data uploaded successfully!";
        }

        echo json_encode($response);
    }

    private function remove_duplicate($data)
    {
        $grouped = [];

        foreach ($data as $row) {

            $key = json_encode([
                $row['i_customer'],
                $row['e_type_makloon_name'],
                $row['i_product_base'],
                $row['e_color_name'],
                $row['e_size_name'],
                $row['e_satuan_name'],
                $row['v_price'],
                $row['d_berlaku'],
            ]);

            if (!isset($grouped[$key])) {
                // pertama kali ketemu → simpan semua data
                $grouped[$key] = $row;
                // $grouped[$key]['n_quantity'] = (int) $row['n_quantity'];
            } /* else {
                // kalau sudah ada → tambah quantity
                // $grouped[$key]['n_quantity'] += (int) $row['n_quantity'];
            } */
        }

        // reset index numeric
        $result = array_values($grouped);

        return $result;
    }
}

/* End of file Cform.php */
