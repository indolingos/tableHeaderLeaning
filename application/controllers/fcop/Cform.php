<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
    public $i_menu = '20210';

    public $LIST_KATEGORI_PRODUKSI = [
        1 => 'Reguler',
        2 => 'New',
        3 => 'STP'
    ];

    private $E_TYPE_CODE = 'MARKETING';
    public $I_TYPE_CODE;

    public function __construct()
    {
        parent::__construct();
        cek_session();
        require_once("php/fungsi.php");

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_menu = '20210';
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

        $this->set_i_type_code();
    }

    public function index()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-01-' . date('Y');
            }
        }

        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
            if ($dto == '') {
                $dto = '31-12-' . date('Y');
            }
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist', $data);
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
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function index2()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'supplier'      => $this->mmaster->supplier($this->session->userdata('id_company'))->result(),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    public function gudang()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $filter = [];
            $cari = strtoupper($this->input->get('q'));
            $this->db->select('*');
            $this->db->from('tr_master_gudang');
            $this->db->where('i_kode_jenis', 'JNG0006');
            //$this->db->like("UPPER(i_kode_master)", $cari);
            //$this->db->or_like("UPPER(e_nama_master)", $cari);
            $data = $this->db->get();
            foreach ($data->result() as $itype) {
                $filter[] = array(
                    'id' => $itype->i_kode_master,
                    'text' => $itype->e_nama_master,

                );
            }

            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }

    public function getbarang()
    {
        $ikodemaster = $this->input->post('ikodemaster');
        $query = $this->mmaster->getbarang($ikodemaster);
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->i_material . " >" . $row->i_material . "-" . $row->e_material_name . "</option>";
            }
            $kop  = "<option value=\"BRG\" selected>  Semua Barang  " . $c . "</option>";
            echo json_encode(array(
                'kop'   => $kop
            ));
        } else {
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function load()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }        

        $ibagian  = $this->input->post('ibagian', TRUE);
        $id_supplier  = $this->input->post('id_supplier', TRUE);
        $periode  = $this->input->post('periode', TRUE);
        $e_remark  = $this->input->post('e_remark', TRUE);
        $e_remark = encrypt_url($e_remark);
        $i_kategori_produksi = $this->input->post('i_kategori_produksi', TRUE) ?? '';
        $dfrom = $this->input->post('dfrom',TRUE);
        $dto = $this->input->post('dto',TRUE);
        $filename = "FC_Supplier_" . $id_supplier . "_" . $periode . ".xlsx";
        
        $config = array(
            'upload_path'   => "./import/fcdistributor/",
            'allowed_types' => "xlsx",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            $data = array('upload_data' => $this->upload->data());
            $this->Logger->write('Upload File Forecast Supplier : ' . $id_supplier . "Periode : " . $periode);

            $param =  array(
                'ibagian' => $ibagian,
                'id_supplier' => $id_supplier,
                'periode' => $periode,
                'e_remark' => $e_remark,
                'i_kategori_produksi' => $i_kategori_produksi,
                'dfrom' => $dfrom,
                'dto' => $dto,
                'status' => 'berhasil',
            );

            echo json_encode($param);
        } else {
            $param =  array(
                'status' => 'gagal',
                'data' => $this->upload->display_errors()
            );
            echo json_encode($param);
            //echo 'gagal';
        }
    }

    public function load_warna()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian  = $this->input->post('ibagian', TRUE);
        $id_supplier  = $this->input->post('id_supplier', TRUE);
        $periode  = $this->input->post('periode', TRUE);
        $e_remark  = $this->input->post('e_remark', TRUE);
        $e_remark = encrypt_url($e_remark);
        $i_kategori_produksi = $this->input->post('i_kategori_produksi', TRUE) ?? '';
        $dfrom = $this->input->post('dfrom',TRUE);
        $dto = $this->input->post('dto',TRUE);
        $filename = "FC_Supplier_Warna_" . $id_supplier . "_" . $periode . ".xlsx";

        $config = array(
            'upload_path'   => "./import/fcdistributor/",
            'allowed_types' => "xlsx",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile_warna")) {
            $data = array('upload_data' => $this->upload->data());
            $this->Logger->write('Upload File Forecast Per Warna Supplier : ' . $id_supplier . "Periode : " . $periode);

            $param =  array(
                'ibagian' => $ibagian,
                'id_supplier' => $id_supplier,
                'periode' => $periode,
                'e_remark' => $e_remark,
                'i_kategori_produksi' => $i_kategori_produksi,
                'dfrom' => $dfrom,
                'dto' => $dto,
                'status' => 'berhasil',
            );

            echo json_encode($param);
        } else {
            $param =  array(
                'status' => 'gagal',
                'message' => $this->upload->display_errors()
            );
            echo json_encode($param);
            //echo 'gagal';
        }
    }


    public function tambah()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian    = $this->input->post("ibagian", true);
        $idsupplier = $this->input->post("id_supplier", true);
        $tahun      = $this->input->post("tahun", true) ?? date('Y');
        $bulan      = $this->input->post("bulan", true) ?? date('m');
        $dfrom      = $this->input->post("dfrom", true);
        $dto        = $this->input->post("dto", true);
        $id         = $this->input->post("id", true);
        $e_remark = $this->input->post('e_remark', TRUE);
        $f_over_budget = $this->input->post('f_over_budget', TRUE);

        if ($f_over_budget == "on") {
            $f_over_budget = 't';
        } else {
            $f_over_budget = 'f';
        }

        $periode = $this->input->post("periode", true);
        if ($periode != null) {
            $_periode = explode("-", $periode);
            $tahun = $_periode[0];
            $bulan = $_periode[1];
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Input " . $this->global['title'],
            'title_list'    => $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->get_bagian($ibagian, $this->session->userdata('id_company'))->row(),
            'supplier'      => $this->mmaster->get_supplier($idsupplier, $this->session->userdata('id_company'), $periode)->row(),
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'periode'       => $periode,
            'e_remark'      => $e_remark,
            'f_over_budget' => $f_over_budget
        );
        
        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    /*----------  CARI BARANG  ----------*/

    public function product()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $q = $this->input->get('q');
            $id_supplier = $this->input->get('id_supplier');
            $data = $this->mmaster->get_list_product($this->id_company, $id_supplier, $q);

            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id'   => $row->id,
                        'text' => "$row->i_product_base - $row->e_product_basename - $row->e_color_name $row->e_remark"
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Cari Berdasarkan Nama / Kode Barang!"
            );
        }
        echo json_encode($filter);
    }

    public function get_product_detail()
    {
        header("Content-Type: application/json", true);
        $id = $this->input->post('id');
        $id_supplier = $this->input->post('id_supplier');

        $data = $this->db->query(
            " SELECT COALESCE (b.v_price, 0) AS v_unitprice
            FROM tr_product_base a
            JOIN tr_supplier_product_price b ON (b.id_product_base = a.id AND b.id_company = a.id_company)
            JOIN tr_supplier ts on ts.id=$id_supplier
            WHERE a.id = '$id'",false);
        echo json_encode($data->result_array());
    }


    public function loadview_warna()
    {
        $idsupplier    = $this->uri->segment(4);
        $periode    = $this->uri->segment(5);
        $ibagian  = $this->uri->segment(6);
        $e_remark_header  = $this->uri->segment(7);
        $e_remark_header = decrypt_url($e_remark_header);
        $dfrom = $this->uri->segment(8);
        $dto = $this->uri->segment(9);

        $filename = "FC_Supplier_Warna_" . $idsupplier . "_" . $periode . ".xlsx";

        $inputFileName = './import/fcdistributor/' . $filename;
        $spreadsheet   = IOFactory::load($inputFileName);
        $worksheet     = $spreadsheet->getActiveSheet();
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('B');

        /** validasi template yang diupload sesuai dengan supplier yang dipilih
         * baca dari Cell P1
         */
        $sheet_id_supplier = $spreadsheet->getActiveSheet()->getCell('P1')->getValue();
        if ($sheet_id_supplier != $idsupplier) {
            $data = [
                'folder' => $this->global['folder'],
                'dfrom'=> $dfrom,
                'dto' => $dto,
                'title' => 'Upload',
                'message' => 'ID Supplier tidak sama!'
            ];
            return $this->load->view($this->global['folder'] . '/vformupload_error', $data);
        }

        $aray = array();
        $aray_notfound = array();
        for ($n = 2; $n <= $hrow; $n++) {
            $idproduct = strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $n)->getValue());
            $i_product = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
            
            $v_harga = $spreadsheet->getActiveSheet()->getCell('K' . $n)->getValue();
            
            $rata2  = $spreadsheet->getActiveSheet()->getCell('L' . $n)->getValue();
            $qty  = $spreadsheet->getActiveSheet()->getCell('M' . $n)->getCalculatedValue();
            $e_remark  = $spreadsheet->getActiveSheet()->getCell('N' . $n)->getValue();

            if ($qty > 0 && $idproduct != "") {
                $cek_produk = $this->mmaster->cek_produk($idsupplier, $idproduct, $i_product, $i_kategori_produksi=null);
                if ($cek_produk->num_rows() > 0) {
                    $aray[] = array(
                        'id_product_base'       => $idproduct,
                        'i_product_base'        => $i_product,
                        'e_product_basename'    => $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue(),
                        'e_nama_divisi'         => $spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue(),
                        'e_class_name'          => $spreadsheet->getActiveSheet()->getCell('J' . $n)->getValue(),
                        'v_harga'               => $v_harga,
                        'n_rata2'               => $rata2,
                        'n_quantity'            => $qty,
                        'n_quantity_sisa'       => $qty,
                        'e_remark'              => $e_remark,
                        'e_color_name'          => $spreadsheet->getActiveSheet()->getCell('D' . $n)->getValue(),
                        'e_size_remark'         => $spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue(),
                    );
                } else {
                    $aray_notfound[] = array(
                        'id_product_base'       => null,
                        'i_product_base'        => $i_product,
                        'e_product_basename'    => $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue(),
                        'e_nama_divisi'         => $spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue(),
                        'e_class_name'          => $spreadsheet->getActiveSheet()->getCell('J' . $n)->getValue(),
                        'v_harga'               => $v_harga,
                        'n_rata2'               => $rata2,
                        'n_quantity'            => $qty,
                        'n_quantity_sisa'       => $qty,
                        'e_remark'              => $e_remark,
                        'e_color_name'          => $spreadsheet->getActiveSheet()->getCell('D' . $n)->getValue(),
                        'e_size_remark'          => $spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue(),
                    );
                }
            } else if ($qty > 0) {
                $aray_notfound[] = array(
                    'id_product_base'       => null,
                    'i_product_base'        => $i_product,
                    'e_product_basename'    => $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue(),
                    'e_nama_divisi'         => $spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue(),
                    'e_class_name'          => $spreadsheet->getActiveSheet()->getCell('J' . $n)->getValue(),
                    'v_harga'               => $v_harga,
                    'n_rata2'               => $rata2,
                    'n_quantity'            => $qty,
                    'n_quantity_sisa'       => $qty,
                    'e_remark'              => $e_remark,
                    'e_color_name'          => $spreadsheet->getActiveSheet()->getCell('D' . $n)->getValue(),
                    'e_size_remark'         => $spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue(),
                );
            }
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Input " . $this->global['title'],
            'title_list'    => $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->get_bagian($ibagian, $this->session->userdata('id_company'))->row(),
            'supplier'      => $this->mmaster->get_supplier($idsupplier, $this->session->userdata('id_company'), $periode)->row(),
            'datadetail'    => $aray,
            'datadetailnon' => $aray_notfound,
            'periode'       => $periode,
            'e_remark'      => $e_remark_header
        );
        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformupload', $data);
    }


    function is_decimal($val)
    {
        return is_numeric($val) && floor($val) != $val;
    }

    function order_by_array($a, $b)
    {
        /*return $b['weight'] > $a['weight'] ? 1 : -1;*/
        return $this->is_decimal($b['n_quantity']) == true and $this->is_decimal($a['n_quantity']) == false ? 1 : 0;
    }

    public function loadview()
    {
        $id_supplier = $this->uri->segment(4);
        $periode = $this->uri->segment(5);
        $ibagian  = $this->uri->segment(6);
        $e_remark_header  = $this->uri->segment(7);
        $e_remark_header = decrypt_url($e_remark_header);
        $dfrom = $this->uri->segment(8);
        $dto = $this->uri->segment(9);

        $filename = "FC_Supplier_" . $id_supplier . "_" . $periode . ".xlsx";

        $inputFileName = './import/fcdistributor/' . $filename;
        $spreadsheet   = IOFactory::load($inputFileName);
        $worksheet     = $spreadsheet->getActiveSheet();
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('B');

        /** validasi template yang diupload sesuai dengan supplier yang dipilih
         * baca dari Cell M1
         */
        $sheet_id_supplier = $spreadsheet->getActiveSheet()->getCell('M1')->getValue();
        if ($sheet_id_supplier != $id_supplier) {
            $data = [
                'folder' => $this->global['folder'],
                'dfrom'=> $dfrom,
                'dto' => $dto,
                'title' => 'Upload',
                'message' => 'ID Supplier tidak sama!'
            ];
            return $this->load->view($this->global['folder'] . '/vformupload_error', $data);
        }

        $aray = array();
        $aray_notfound = array();
        for ($n = 2; $n <= $hrow; $n++) {
            $i_product = strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $n)->getValue());
            $v_harga = $spreadsheet->getActiveSheet()->getCell('H' . $n)->getValue();

            $rata2 = $spreadsheet->getActiveSheet()->getCell('I' . $n)->getValue();
            $qty = $spreadsheet->getActiveSheet()->getCell('J' . $n)->getCalculatedValue();
            $e_remark  = $spreadsheet->getActiveSheet()->getCell('K' . $n)->getValue();

            if ($qty > 0 && $i_product != "") {
                $cek_produk = $this->mmaster->cek_produk_warna($id_supplier, $i_product, $i_kategori_produksi=null);
                if ($cek_produk->num_rows() > 0) {
                    foreach ($cek_produk->result() as $row) {
                        $quantity = $qty / $cek_produk->num_rows();
                        $aray[] = array(
                            'id_product_base'       => $row->id,
                            'i_product_base'        => $row->i_product_base,
                            'e_product_basename'    => $row->e_product_basename,
                            'e_nama_divisi'         => $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue(),
                            'e_class_name'          => $spreadsheet->getActiveSheet()->getCell('H' . $n)->getValue(),
                            'v_harga'               => $v_harga,
                            'n_rata2'               => $rata2,
                            'n_quantity'            => $quantity,
                            'n_quantity_sisa'       => $quantity,
                            'e_remark'              => $e_remark,
                            'e_color_name'          => $row->e_color_name,
                            'e_size_remark'          => $row->e_size_remark,
                        );
                    }
                } else {
                    $aray_notfound[] = array(
                        'id_product_base'       => null,
                        'i_product_base'        => $i_product,
                        'e_product_basename'    => $spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue(),
                        'e_nama_divisi'         => $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue(),
                        'e_class_name'          => $spreadsheet->getActiveSheet()->getCell('H' . $n)->getValue(),
                        'v_harga'               => $v_harga,
                        'n_rata2'               => $rata2,
                        'n_quantity'            => $qty,
                        'n_quantity_sisa'       => $qty,
                        'e_remark'              => $e_remark,
                        'e_color_name'          => "",
                        'e_size_remark'          => "",
                    );
                }
            } else if ($qty > 0) {
                $aray_notfound[] = array(
                    'id_product_base'       => null,
                    'i_product_base'        => $i_product,
                    'e_product_basename'    => $spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue(),
                    'e_nama_divisi'         => $spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue(),
                    'e_class_name'          => $spreadsheet->getActiveSheet()->getCell('H' . $n)->getValue(),
                    'v_harga'               => $v_harga,
                    'n_rata2'               => $rata2,
                    'n_quantity'            => $qty,
                    'n_quantity_sisa'       => $qty,
                    'e_remark'              => $e_remark,
                    'e_color_name'          => "",
                    'e_size_remark'          => "",
                );
            }
        }

        usort($aray, function ($b, $a) {
            return strlen($a['n_quantity']) <=> strlen($b['n_quantity']) ?: $a['n_quantity'] <=> $b['n_quantity'] ?: $a['i_product_base'] <=> $b['i_product_base'] ?: $b['e_color_name'] <=> $a['e_color_name'];
        });

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Input " . $this->global['title'],
            'title_list'    => $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->get_bagian($ibagian, $this->session->userdata('id_company'))->row(),
            'supplier'      => $this->mmaster->get_supplier($id_supplier, $this->session->userdata('id_company'), $periode)->row(),
            'datadetail'    => $aray,
            'datadetailnon' => $aray_notfound,
            'periode' => $periode,
            'e_remark' => $e_remark_header
        );
        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformupload', $data);
    }

    
    public function datamaterial()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $filter = [];
            $cari = strtoupper($this->input->get('q'));
            $data = $this->db->query("
                select a.*,b.e_satuan from tr_material a, tr_satuan b 
                where a.i_satuan_code=b.i_satuan_code 
                and (a.i_kode_kelompok='KTB0004' or a.i_kode_kelompok='KTB0005')
                and (a.i_material like '%$cari%' or a.e_material_name like '%$cari%') order by a.i_material");
            foreach ($data->result() as $material) {
                $filter[] = array(
                    'id'   => $material->i_material,
                    'name' => $material->e_material_name,
                    'text' => $material->i_material . ' - ' . $material->e_material_name,
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }

    public function getmaterial()
    {
        header("Content-Type: application/json", true);
        $ematerialname = $this->input->post('ematerialname');
        $this->db->select("a.*,b.i_satuan, b.e_satuan");
        $this->db->from("tr_material a");
        $this->db->join("tr_satuan b", "a.i_satuan_code=b.i_satuan_code");
        $this->db->where("UPPER(i_material)", $ematerialname);
        $this->db->order_by('a.i_material', 'ASC');
        $data = $this->db->get();
        echo json_encode($data->result_array());
    }

    public function datawip()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $filter = [];
            $cari = strtoupper($this->input->get('q'));
            $data = $this->db->query("
                select x.*, c.e_color_name from (
                    select a.i_product, b.e_namabrg, a.i_color  from tr_polacutting a
                    inner join tm_barang_wip b on (b.i_kodebrg = a.i_product)
                    group by  a.i_product,b.e_namabrg, a.i_color 
                ) as x 
                left join tr_color c on (x.i_color = c.i_color)
                where x.e_namabrg ilike '%$cari%' or x.i_product ilike '%$cari%'
                order by x.e_namabrg");
            foreach ($data->result() as $data) {
                $filter[] = array(
                    'id'   => $data->i_product . "|" . $data->i_color,
                    'name' => $data->e_namabrg,
                    'text' => $data->i_product . ' - ' . $data->e_namabrg . ' - ' . $data->e_color_name,
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }

    public function getwip()
    {
        header("Content-Type: application/json", true);
        $iwip = $this->input->post('iwip');
        $icolor = $this->input->post('icolor');
        $data = $this->db->query("
                select x.*, c.e_color_name from (
                    select a.i_product, b.e_namabrg, a.i_color  from tr_polacutting a
                    inner join tm_barang_wip b on (b.i_kodebrg = a.i_product)
                    where a.i_product = '$iwip' and a.i_color = '$icolor'
                    group by  a.i_product,b.e_namabrg, a.i_color 
                ) as x 
                left join tr_color c on (x.i_color = c.i_color)
                order by x.e_namabrg");
        echo json_encode($data->result_array());
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id    = $this->input->post('id', TRUE);
        $ibagian    = $this->input->post('ibagian', TRUE);
        $id_supplier  = $this->input->post('id_supplier', TRUE);
        $ibulan  = $this->input->post('ibulan', TRUE);
        $tahun  = $this->input->post('tahun', TRUE);
        $e_remark  = $this->input->post('e_remark', TRUE);

        $periode = $this->input->post('periode', TRUE);
        if ($periode != null) {
            $_periode = explode("-", $periode);
            $tahun = $_periode[0];
            $ibulan = $_periode[1];
        }

        $f_over_budget = $this->input->post('f_over_budget', TRUE);

        $i_kategori_produksi  = $this->input->post('i_kategori_produksi', TRUE);
        $idcompany = $this->session->userdata('id_company');
        $periode = $tahun . $ibulan;

        $jml  = $this->input->post('jml', TRUE);

        $this->db->trans_begin();
        if ($id == "" || $id == NULL) $id = $this->mmaster->runningid();
        $this->mmaster->simpan($id, $idcompany, $ibagian, $id_supplier, $periode, $i_kategori_produksi, $f_over_budget, $e_remark);
        /* $this->mmaster->hapusdetail($idcompany, $id); */
        for ($i = 1; $i <= $jml; $i++) {
            $idproduct = $this->input->post('idproduct' . $i, TRUE);
            $v_harga = str_replace(",", "", $this->input->post('price' . $i, TRUE));
            $rata = str_replace(",", "", $this->input->post('rata' . $i, TRUE));
            $qty = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
            $eremark   = $this->input->post('eremark' . $i, TRUE);
            if ($qty > 0 && ($idproduct != null || $idproduct != '')) {
                $this->mmaster->simpandetail($idcompany, $id, $idproduct, $v_harga, $qty, $eremark, $rata);
            }
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $periode,
                'id'     => $id
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
        }

        echo json_encode($data);
        //$this->load->view('pesan2', $data);
    }

    public function export_warna()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $periode = $this->uri->segment(4);
        $year = date('Y');
        $month = date('m');
        $periode = $this->input->post('periode', TRUE);
        if ($periode != null) {
            $_periode = explode("-", $periode);
            $year = $_periode[0];
            $month = $_periode[1];
        }
        $id_supplier = $this->uri->segment(5);

        /** header */
        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'textRotation' => 0,
                    'wrapText' => TRUE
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
                    'name'  => 'Arial',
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
        foreach (range('A', 'N') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            $conditional3->getStyle()->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'ID Barang')
            ->setCellValue('B1', 'Kode Barang')
            ->setCellValue('C1', 'Nama Barang')
            ->setCellValue('D1', 'Warna')
            ->setCellValue('E1', 'Size')
            ->setCellValue('F1', 'Divisi')
            ->setCellValue('G1', 'Kategori')
            ->setCellValue('H1', 'Sub Kategori')
            ->setCellValue('I1', 'Brand')
            ->setCellValue('J1', 'Series')
            ->setCellValue('K1', 'Harga')
            ->setCellValue('L1', 'Rata2')
            ->setCellValue('M1', 'Jumlah FC')
            ->setCellValue('N1', 'Keterangan');

        /** ID supplier simpan di file excel */
        $spreadsheet->setActiveSheetIndex(0)->setCellValue('P1', $id_supplier);
        $spreadsheet->setActiveSheetIndex(0)->getStyle('P1')->getFont()->getColor()->setRGB('FFFFFF'); // White color

        /* data */
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:N1');
        $query = $this->mmaster->cek_datadet($this->session->userdata('id_company'), $year, $month, $id_supplier)->result();
        $kolom = 2;
        if ($query) {

            $nomor = 1;
            foreach ($query as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $row->id_product_base)
                    ->setCellValue('B' . $kolom, $row->i_product_base)
                    ->setCellValue('C' . $kolom, $row->e_product_basename)
                    ->setCellValue('D' . $kolom, $row->e_color_name)
                    ->setCellValue('E' . $kolom, $row->e_size_remark)
                    ->setCellValue('F' . $kolom, $row->e_nama_divisi)
                    ->setCellValue('G' . $kolom, $row->e_nama_kelompok)
                    ->setCellValue('H' . $kolom, $row->e_type_name)
                    ->setCellValue('I' . $kolom, $row->e_brand_name)
                    ->setCellValue('J' . $kolom, $row->e_style_name)
                    ->setCellValue('K' . $kolom, $row->v_price)
                    ->setCellValue('L' . $kolom, $row->n_rata2)
                    ->setCellValue('M' . $kolom, $row->n_quantity)
                    ->setCellValue('N' . $kolom, $row->e_remark);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':N' . $kolom);

                $kolom++;
                $nomor++;
            }
        }

        $kolom = $kolom -1;
        /** validation */
        $validation = $spreadsheet->getActiveSheet()->getCell("M1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(1);
        $validation->setFormula2(999999999);

        /** kunci cell */
        $spreadsheet->getActiveSheet()->setDataValidation("M2:M$kolom", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("M2:N$kolom")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $writer = new Xlsx($spreadsheet);
        $nama_file = "FC_OP_Supplier_Warna_" . $text_kategori . ".xlsx";
        // header('Content-Type: application/vnd.ms-excel');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function export()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $periode = $this->uri->segment(4);
        $id_supplier = $this->uri->segment(5);
        
        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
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
                    'name'  => 'Arial',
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
        foreach (range('A', 'L') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            $conditional3->getStyle()->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Kode Barang')
            ->setCellValue('B1', 'Nama Barang')
            ->setCellValue('C1', 'Divisi')
            ->setCellValue('D1', 'Kategori')
            ->setCellValue('E1', 'Sub Kategori')
            ->setCellValue('F1', 'Brand')
            ->setCellValue('G1', 'Series')
            ->setCellValue('H1', 'Harga')
            ->setCellValue('I1', 'Rata-rata OP')
            ->setCellValue('J1', 'Jumlah FC')
            ->setCellValue('K1', 'Keterangan');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:K1');

        /** ID supplier simpan di file excel */
        $spreadsheet->setActiveSheetIndex(0)->setCellValue('M1', $id_supplier);
        $spreadsheet->setActiveSheetIndex(0)->getStyle('M1')->getFont()->getColor()->setRGB('FFFFFF'); // White color

        /* data */
        $id_company= $this->session->userdata('id_company');
        $query = $this->mmaster->get_data_export($id_company, $periode, $id_supplier)->result();
        $kolom = 2;
        if ($query) {

            $nomor = 1;
            foreach ($query as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $row->i_product_base)
                    ->setCellValue('B' . $kolom, $row->e_product_basename)
                    ->setCellValue('C' . $kolom, $row->e_nama_divisi)
                    ->setCellValue('D' . $kolom, $row->e_nama_kelompok)
                    ->setCellValue('E' . $kolom, $row->e_type_name)
                    ->setCellValue('F' . $kolom, $row->e_brand_name)
                    ->setCellValue('G' . $kolom, $row->e_style_name)
                    ->setCellValue('H' . $kolom, $row->v_price)
                    ->setCellValue('I' . $kolom, $row->n_rata2)
                    ->setCellValue('J' . $kolom, $row->n_quantity)
                    ->setCellValue('K' . $kolom, $row->e_remark);
                //$objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(40);          
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':K' . $kolom);

                $kolom++;
                $nomor++;
            }
        }

        $kolom = $kolom - 1 ;
        /** validation */
        $validation = $spreadsheet->getActiveSheet()->getCell("I1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(1);
        $validation->setFormula2(999999999);

        /** kunci cell */
        $spreadsheet->getActiveSheet()->setDataValidation("J2:J$kolom", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("J2:K$kolom")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $writer = new Xlsx($spreadsheet);
        $nama_file = "FC_OP_Supplier_Tanpa_Warna_" . $periode . $text_kategori . ".xlsx";
        // header('Content-Type: application/vnd.ms-excel');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');            
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
        die();
    }

    public function export_data()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->uri->segment(4);
        $idsupplier = $this->uri->segment(5);
        $periode = $this->uri->segment(6);
        $dfrom = $this->uri->segment(7);
        $dto = $this->uri->segment(8);
        $id = $this->uri->segment(9);

        $iclass = $this->uri->segment(10);
        if ($iclass == null || $iclass == '') {
            $iclass = 'all';
        }

        $bagian = $this->mmaster->get_bagian($ibagian, $this->session->userdata('id_company'))->row();
        $supplier = $this->mmaster->get_supplier($idsupplier, $this->session->userdata('id_company'), $periode)->row();
        $head = $this->mmaster->dataheader($this->session->userdata('id_company'), $idsupplier, $periode, $id)->row();
        $query = $this->mmaster->dataexport($this->session->userdata('id_company'), $idsupplier, $periode, $id, $iclass)->result_array();
        if ($query) {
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
                        'name'  => 'Arial',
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
            foreach (range('A', 'M') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                $conditional3->getStyle()->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            }
            /*$spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'C5:R95');*/
            // $spreadsheet->getActiveSheet()->mergeCells("A1:G1");
            // $spreadsheet->getActiveSheet()->mergeCells("A2:G2");
            // $spreadsheet->getActiveSheet()->mergeCells("A3:G3");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'No')
                ->setCellValue('B1', 'Kode Barang')
                ->setCellValue('C1', 'Nama Barang')
                ->setCellValue('D1', 'Warna')
                ->setCellValue('E1', 'Size')
                ->setCellValue('F1', 'Divisi')
                ->setCellValue('G1', 'Kategori')
                ->setCellValue('H1', 'Sub Kategori')
                ->setCellValue('I1', 'Kategori Penjualan')
                ->setCellValue('J1', 'Harga')
                ->setCellValue('K1', 'Jumlah FC')
                ->setCellValue('L1', 'Keterangan');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:L1');

            $kolom = 2;
            $nomor = 1;
            foreach ($query as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $nomor)
                    ->setCellValue('B' . $kolom, $row['i_product_base'])
                    ->setCellValue('C' . $kolom, $row['e_product_basename'])
                    ->setCellValue('D' . $kolom, $row['e_color_name'])
                    ->setCellValue('E' . $kolom, $row['e_size_remark'])
                    ->setCellValue('F' . $kolom, $row['e_nama_divisi'])
                    ->setCellValue('G' . $kolom, $row['e_nama_kelompok'])
                    ->setCellValue('H' . $kolom, $row['e_type_name'])
                    ->setCellValue('I' . $kolom, $row['e_class_name'])
                    ->setCellValue('J' . $kolom, $row['v_harga'])
                    ->setCellValue('K' . $kolom, $row['n_quantity'])
                    ->setCellValue('L' . $kolom, $row['e_remark']);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':L' . $kolom);

                $kolom++;
                $nomor++;
            }

            $writer = new Xlsx($spreadsheet);
            $nama_file = "FC_OP.xls";
            // header('Content-Type: application/vnd.ms-excel');
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');            
            header('Content-Disposition: attachment;filename=' . $nama_file . '');
            header('Cache-Control: max-age=0');
            ob_end_clean();
            ob_start();
            $writer->save('php://output');
        }
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->uri->segment(4);
        $idsupplier = $this->uri->segment(5);
        $periode = $this->uri->segment(6);
        $dfrom = $this->uri->segment(7);
        $dto = $this->uri->segment(8);
        $id = $this->uri->segment(9);
        // override iclass
        $iclass = 'all';

        $header = $this->mmaster->dataheader($id)->row();
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Detail " . $this->global['title'],
            'title_list'    => $this->global['title'],
            'ibagian'       => $ibagian,
            'idsupplier'    => $idsupplier,
            'periode' => $periode,
            'id'            => $id,
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'iclass'        => $iclass,
            'class'         => $this->db->get('tr_class_product'),
            'bagian'        => $this->mmaster->get_bagian($ibagian, $this->session->userdata('id_company'))->row(),
            'supplier'      => $this->mmaster->get_supplier($idsupplier, $this->session->userdata('id_company'), $periode)->row(),
            'head'          => $header,
            'datadetail'    => $this->mmaster->datadetail($this->session->userdata('id_company'), $idsupplier, $periode, $id, $iclass)->result_array(),
            'list_kategori_produksi' => $this->LIST_KATEGORI_PRODUKSI
        );
        
        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        $this->db->trans_begin();
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level && $this->i_level != 1) {
                echo json_encode('level');
                return;
            }
        }
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }


    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->uri->segment(4);
        $idsupplier = $this->uri->segment(5);
        $periode = $this->uri->segment(6);
        //get dto and dfrom
        $dfrom = $this->uri->segment(7);
        $dto = $this->uri->segment(8);
        //get id forecast
        $id = $this->uri->segment(9);

        // $i_kategori_produksi = $this->uri->segment(11);
        // $e_kategori_produksi = '';
        // if ($i_kategori_produksi != null) {
        //     $e_kategori_produksi = $this->LIST_KATEGORI_PRODUKSI[(int) $i_kategori_produksi];
        // }

        // if ($iclass == NULL || $iclass == '') {
        //     $iclass = $this->uri->segment(11);
        //     if ($iclass == null || $iclass == '') {
        //         $iclass = 'all';
        //     }
        // }
        // override iclass
        $iclass = 'all';

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => $this->global['title'],
            'ibagian'       => $ibagian,
            'idsupplier'    => $idsupplier,
            'periode'       => $periode,
            'id'            => $id,
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'iclass'        => $iclass,
            'class'         => $this->db->get('tr_class_product'),
            'bagian'        => $this->mmaster->get_bagian($ibagian, $this->session->userdata('id_company'))->row(),
            'supplier'      => $this->mmaster->get_supplier($idsupplier, $this->session->userdata('id_company'), $periode)->row(),
            'head'          => $this->mmaster->dataheader($id)->row(),
            'datadetail'    => $this->mmaster->datadetail($this->session->userdata('id_company'), $idsupplier, $periode, $id, $iclass)->result_array(),            
        );

        $this->Logger->write('Membuka Menu Approval ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function approve()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => "Approval " . $this->global['title'],
            'tahun'     => date('Y'),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id             = $this->input->post('id', TRUE);
        $ibagian        = $this->input->post('ibagian', TRUE);
        $isupplier      = $this->input->post('id_supplier', TRUE);
        $periode        = $this->input->post('periode', TRUE);
        $periode = str_replace("-", "", $periode);
        $e_remark        = $this->input->post('e_remark', TRUE);
        $jml            = $this->input->post('jml', TRUE);
        $idcompany      = $this->id_company;

        $this->Logger->write('Edit Data ' . $this->global['title'] . ' Kode : ' . $id . ' Periode : ' . $periode);
        $this->mmaster->updatedataheader($id, $ibagian, $isupplier, $periode, $e_remark);
        $this->mmaster->deletedatadetail($id);

        for ($i = 1; $i <= $jml; $i++) {
            $idproduct  = $this->input->post('idproduct' . $i, TRUE);
            $vprice     = $this->input->post('price' . $i, TRUE);
            $nrata      = $this->input->post('rata' . $i, TRUE);
            $nqty       = $this->input->post('nquantity' . $i, TRUE);
            $eremark    = $this->input->post('eremark' . $i, TRUE);
            //$this->mmaster->updatedatadetail($idproduct, $vprice, $nqty, $eremark, $id);
            if ($nqty > 0 && ($idproduct != null || $idproduct != '')) {
                $this->mmaster->simpandetail($idcompany, $id, $idproduct, $vprice, $nqty, $eremark, $nrata);
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,

            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses'    => true,
                'kode'      => $id,
            );
        }

        $this->Logger->write('Edit Data ' . $this->global['title'] . ' Kode : ' . $id . ' Periode : ' . $periode);
        echo json_encode($data);
        //$this->load->view('pesan', $data);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->uri->segment(4);
        $idsupplier = $this->uri->segment(5);
        $periode = $this->uri->segment(6);
        $dfrom = $this->uri->segment(7);
        $dto = $this->uri->segment(8);
        $id = $this->uri->segment(9);

        $header = $this->mmaster->dataheader($id)->row();
        
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->get_bagian($ibagian, $this->session->userdata('id_company'))->row(),
            'supplier'      => $this->mmaster->get_supplier($idsupplier, $this->session->userdata('id_company'), $periode)->row(),
            'head'          => $header,
            'datadetail'    => $this->mmaster->datadetail($this->session->userdata('id_company'), $idsupplier, $periode, $id, 'all')->result_array(),
            'list_kategori_produksi' => $this->LIST_KATEGORI_PRODUKSI
        );

        
        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    function validasi_tambah_forecast()
    {
        $result = [
            'status' => true,
            'message' => 'success'
        ];

        $i_bagian = $this->input->post('i_bagian');
        $id_supplier = $this->input->post('id_supplier');
        $periode = $this->input->post('periode');
        $periode = str_replace("-", "", $periode);
        $f_over_budget = $this->input->post('f_over_budget');

        if ($f_over_budget == "t") {
            echo json_encode($result);
            return;
        }
        
        // forecast utama
        $is_valid = $this->mmaster->validasi_tambah_forecast($id_supplier, $periode, $i_bagian);
        if (!$is_valid) {      
            $text_periode = periode_format($periode);      
            $result['status'] = false;
            $result['message'] = 'Forecast Periode '. $text_periode.' Sudah Ada!'. PHP_EOL . '(maks. 1x per periode)';
        }
        
        echo json_encode($result);
    }

    public function overbudget()
    {   
        $dfrom = $this->uri->segment(4);
        $dto = $this->uri->segment(5);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'].' Over Budget',
            'title_list'    => "List " . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'supplier'      => $this->mmaster->supplier($this->session->userdata('id_company'))->result(),
            'list_kategori_produksi' => $this->LIST_KATEGORI_PRODUKSI
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vforminput_overbudget', $data);
    }

    /** template upload over budget, hanya untuk produk reguler */
    public function export_template_overbudget($i_kategori_produksi='1')
    {
        $id_supplier = $this->uri->segment(4);
        $periode  = $this->uri->segment(5);
        $_periode = explode('-', $periode);
        $year = $_periode[0];
        $month = $_periode[1];

        $i_kategori_produksi  = $this->uri->segment(6);

        $text_kategori = '';
        if ((int) $i_kategori_produksi > 0) {
            $text_kategori = $this->LIST_KATEGORI_PRODUKSI[(int) $i_kategori_produksi];
        }

        /** header */
        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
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
                    'name'  => 'Arial',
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
        foreach (range('A', 'N') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            $conditional3->getStyle()->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'ID Barang')
            ->setCellValue('B1', 'Kode Barang')
            ->setCellValue('C1', 'Nama Barang')
            ->setCellValue('D1', 'Warna')
            ->setCellValue('E1', 'Size')
            ->setCellValue('F1', 'Divisi')
            ->setCellValue('G1', 'Kategori')
            ->setCellValue('H1', 'Sub Kategori')
            ->setCellValue('I1', 'Brand')
            ->setCellValue('J1', 'Series')
            ->setCellValue('K1', 'Kategori Penjualan')
            ->setCellValue('L1', 'Harga')
            ->setCellValue('M1', 'Rata-rata OP')
            ->setCellValue('N1', 'Jumlah FC')
            ->setCellValue('O1', 'Keterangan');

        /** ID supplier simpan di file excel */
        $spreadsheet->setActiveSheetIndex(0)->setCellValue('P1', $id_supplier);
        $spreadsheet->setActiveSheetIndex(0)->getStyle('P1')->getFont()->getColor()->setRGB('FFFFFF'); // White color

        /** ID Kategori Produksi simpan di file excel */
        $spreadsheet->setActiveSheetIndex(0)->setCellValue('Q1', $i_kategori_produksi);
        $spreadsheet->setActiveSheetIndex(0)->getStyle('Q1')->getFont()->getColor()->setRGB('FFFFFF'); // White color

        /* data */
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:N1');
        $query = $this->mmaster->cek_datadet($this->session->userdata('id_company'), $year, $month, $i_kategori_produksi, $id_supplier)->result();

        $kolom = 2;
        $nomor = 1;
        
        if ($query) {
            foreach ($query as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $row->id_product_base)
                    ->setCellValue('B' . $kolom, $row->i_product_base)
                    ->setCellValue('C' . $kolom, $row->e_product_basename)
                    ->setCellValue('D' . $kolom, $row->e_color_name)
                    ->setCellValue('E' . $kolom, $row->e_size_remark)
                    ->setCellValue('F' . $kolom, $row->e_nama_divisi)
                    ->setCellValue('G' . $kolom, $row->e_nama_kelompok)
                    ->setCellValue('H' . $kolom, $row->e_type_name)
                    ->setCellValue('I' . $kolom, $row->e_brand_name)
                    ->setCellValue('J' . $kolom, $row->e_style_name)
                    ->setCellValue('K' . $kolom, $row->e_class_name)
                    ->setCellValue('L' . $kolom, $row->v_price)
                    ->setCellValue('M' . $kolom, $row->n_rata2)
                    ->setCellValue('N' . $kolom, $row->n_quantity)
                    ->setCellValue('O' . $kolom, $row->e_remark);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':O' . $kolom);

                $kolom++;
                $nomor++;
            }
        }

        /** validation */
        $validation = $spreadsheet->getActiveSheet()->getCell("M1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        $validation->setFormula1(1);
        $validation->setFormula2(999999999);

        /** kunci cell */
        $spreadsheet->getActiveSheet()->setDataValidation("M2:N$kolom", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("M2:N$kolom")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);


        $writer = new Xlsx($spreadsheet);
        $nama_file = "FC_Distributor_Warna_Overbudget_".$text_kategori. "_" .$periode.".xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function read_data_from_excel()
    {
        $config = array(
            'upload_path'   => "./import/fcdistributor/",
            'allowed_types' => "xlsx",
            'file_name'     => "UPLOAD_FILE_OVERBUDGET.xlsx",
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("file")) {
            echo 'error';
            return;
        }

        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('A');

        $ibagian = @$this->input->post('ibagian');
        $i_kategori_produksi = $this->input->post('i_kategori_produksi');
        $id_supplier = $this->input->post('id_supplier');

        /** validasi template yang diupload sesuai dengan supplier yang dipilih
         * baca dari Cell P1
         */
        $sheet_id_supplier = $spreadsheet->getActiveSheet()->getCell('P1')->getValue();
        if ($sheet_id_supplier != $id_supplier) {
            $data = [
                'status' => 'error',
                'message' => 'ID Customer tidak sama!'
            ];
            echo json_encode($data);
            return ;
        }

        /** validasi template yang diupload sesuai dengan kategori yang dipilih
         * baca dari Cell Q1
         */        
        $sheet_i_kategori_produksi = $spreadsheet->getActiveSheet()->getCell('Q1')->getValue();
        if ($sheet_i_kategori_produksi != $i_kategori_produksi) {
            $data = [
                'status' => 'error',
                'message' => 'Kategori Forecast Tidak Sama!',
                'data' => [
                    'sheet_i_kategori_produksi' => $sheet_i_kategori_produksi,
                    'i_kategori_produksi' => $i_kategori_produksi
                ]
            ];
            echo json_encode($data);
            return ;
        }
        
        /* ambil semua ID product by kategori */
        $allBarang = $this->mmaster->get_list_barang_template_overbudget($this->id_company, $i_kategori_produksi);

        $dataUpload = [];
        for ($n = 2; $n <= $hrow; $n++) {
            $id_product = strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $n)->getValue());
            $i_product_base = strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $n)->getValue());
            
            $rata_rata_op = (int) $spreadsheet->getActiveSheet()->getCell('M' . $n)->getValue();
            $jumlah_fc = (int) $spreadsheet->getActiveSheet()->getCell('N' . $n)->getValue();
            $keterangan = $spreadsheet->getActiveSheet()->getCell('O' . $n)->getValue();
            
            if ($rata_rata_op <= 0 && $jumlah_fc <= 0) {
                continue;
            }

            foreach ($allBarang->result() as $barang) {
                
                if ($barang->id == $id_product) {
                    $item = [
                        'id_product' => $id_product,
                        'rata_rata_op' => $rata_rata_op,
                        'jumlah_fc' => $jumlah_fc,
                        'keterangan' => $keterangan
                    ];
                    $text = $barang->i_product_base.' - '.$barang->e_product_basename.' ('.$barang->e_color_name.')' . ' ' . $barang->e_size_remark;
                    $item['text'] = $text;
        
                    $dataUpload[] = $item;
                }
            }
        }
        echo json_encode($dataUpload);
    }

    public function get_i_type_code()
    {
        if ($this->I_TYPE_CODE == null) {
            $this->set_i_type_code();
        }
        return $this->I_TYPE_CODE;
    }

    public function set_i_type_code()
    {
        if ($this->I_TYPE_CODE == null) {
            $query = $this->mmaster->get_i_type_code($this->E_TYPE_CODE);
            $this->I_TYPE_CODE = @$query->row()->i_type ?? null;
        }
    }
}
/* End of file Cform.php */