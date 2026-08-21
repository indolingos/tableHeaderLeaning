<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Dom\Text;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
/* use PhpOffice\PhpSpreadsheet\Style\Fill; */
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment; */
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010216';

    public $COMPANY_JASA = 'jasa';

    public $data_product = null;
    public $data_material = null;
    public $data_marker = null;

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
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');
        $this->init();
    }

    protected function init()
    {
        if ($this->data_product == null) {
            $result = [];
            $query = $this->mmaster->get_data_product();
            foreach ($query->result() as $row) {
                $unique = trim(strtoupper($row->i_product_base)) . '-' . trim(strtoupper($row->e_color_name)) . '-' . trim(strtoupper($row->e_size_name));
                if (!isset($result[$unique])) {
                    $result[$unique] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_product = $result;
            }
        }

        if ($this->data_material == null) {
            $result = [];
            $query = $this->mmaster->get_data_material();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_material))])) {
                    $result[trim(strtoupper($row->i_material))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_material = $result;
            }
        }

        if ($this->data_marker == null) {
            $result = [];
            $query = $this->mmaster->get_data_marker();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->e_marker_name))])) {
                    $result[trim(strtoupper($row->e_marker_name))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_marker = $result;
            }
        }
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
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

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

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $idcompany = $this->session->userdata('id_company');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $this->uri->segment(4),
            'dto' => $this->uri->segment(5),
            'doc' => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('itujuan', TRUE));
        }
        echo json_encode($number);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function cekkodeedit()
    {
        $data = $this->mmaster->cek_kodeedit($this->input->post('kode', TRUE), $this->input->post('kodeold', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  CARI BARANG  ----------*/

    public function product()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id' => $row->id . '-' . $row->i_product_wip . '-' . $row->i_color . '-' . $row->e_color_name,
                        'text' => $row->i_product_wip . ' - ' . $row->e_product_wipname . ' - ' . $row->e_color_name . ' ' . $row->e_size_remark,
                        'i_kode' => $row->i_product_wip . '_' . $row->e_color_name . '_' . $row->e_size_name,
                    );
                }
            } else {
                $filter[] = array(
                    'id' => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Cari Barang Berdasarkan Nama / Kode"
            );
        }
        echo json_encode($filter);
    }

    /*-------------- CARI MARKER ------------- */
    public function marker()
    {
        $filter = [];
        $data = $this->mmaster->marker(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('i_color')), str_replace("'", "", $this->input->get('id_product_wip')));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->e_marker_name
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function material()
    {
        $filter = [];
        $data = $this->mmaster->material(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('idmarker')), str_replace("'", "", $this->input->get('idproduct')));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->i_material . ' - ' . $row->e_material_name,
                    'e_type_name' => $row->e_type_name
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL BARANG  ----------*/

    public function detailproduct()
    {
        header("Content-Type: application/json", true);
        $query = array(
            'detail' => $this->mmaster->detailproduct($this->input->post('id', TRUE), $this->input->post('color', TRUE))->result_array()
        );
        echo json_encode($query);
    }

    public function getstok()
    {
        header("Content-Type: application/json", true);
        $produk = explode('-', $this->input->post('idproduct'));
        $ibagian = $this->input->post('ibagian');
        $data = $this->mmaster->getstok($produk[0], $ibagian);

        echo json_encode($data->row());
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idproduct = $this->input->post('idproduct', TRUE);
        $eremarkh = $this->input->post('eremarkh', TRUE);
        $idmarker = $this->input->post('idmarker', TRUE);
        $jml = $this->input->post('jml', TRUE);

        if ($jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->insertheader($id, $idproduct, $eremarkh, $idmarker);

            for ($x = 1; $x <= $jml; $x++) {
                $imaterial = $this->input->post('imaterial' . $x, TRUE);

                if ($imaterial != '' || $imaterial != NULL) {
                    $ebagian = strtoupper($this->input->post('ebagian' . $x, TRUE));
                    $ipanel = $this->input->post('ipanel' . $x, TRUE);
                    $edesc = $this->input->post("eremark" . $x, TRUE);
                    $n_qty_penyusun = $this->input->post("n_qty_penyusun" . $x, TRUE);
                    $n_panjang_cm = $this->input->post("n_panjang_cm" . $x, TRUE);
                    $n_lebar_cm = $this->input->post("n_lebar_cm" . $x, TRUE);

                    $n_pg_cm = $this->input->post("n_pg_cm" . $x, TRUE);
                    $n_lg_cm = $this->input->post("n_lg_cm" . $x, TRUE);
                    $n_hg_set = $this->input->post("n_hg_set" . $x, TRUE);
                    $n_efficiency = $this->input->post("n_efficiency" . $x, TRUE);

                    $imaterialmakloon = $this->input->post('imaterialmakloon' . $x, TRUE);

                    if (null !== $this->input->post("print" . $x, TRUE)) {
                        $print = true;
                    } else {
                        $print = false;
                    }

                    if (null !== $this->input->post("bordir" . $x, TRUE)) {
                        $bordir = true;
                    } else {
                        $bordir = false;
                    }

                    if (null !== $this->input->post("f_khusus_pengadaan" . $x, TRUE)) {
                        $f_khusus_pengadaan = true;
                    } else {
                        $f_khusus_pengadaan = false;
                    }

                    // if ($imaterialmakloon == null) {
                    //     $imaterialmakloon = $imaterial;
                    // }

                    $this->mmaster->insertdetail($idproduct, $idmarker, $imaterial, $ebagian, $ipanel, $edesc, $n_qty_penyusun, $n_panjang_cm, $n_lebar_cm, $print, $bordir, $n_pg_cm, $n_lg_cm, $n_hg_set, $n_efficiency, $f_khusus_pengadaan, $imaterialmakloon);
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
                    'kode' => $idproduct,
                    'id' => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }

        $this->load->view('pesan2', $data);
    }

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idcompany = $this->session->userdata('id_company');
        // var_dump($this->uri->segment(4), $this->uri->segment(7)); die;
        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'data' => $this->mmaster->dataedit($this->uri->segment(4), $this->uri->segment(7))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
            'doc' => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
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
        $idproduct = $this->input->post('idproduct', TRUE);
        $idmarker = $this->input->post('idmarker', TRUE);
        $eremarkh = $this->input->post('eremarkh');
        $jml = $this->input->post('jml', TRUE);

        if ($jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->updateheader($id, $eremarkh);
            // $this->mmaster->deletedetail($idproduct);

            for ($x = 1; $x <= $jml; $x++) {
                $imaterial = $this->input->post('imaterial' . $x, TRUE);

                if ($imaterial != '' || $imaterial != NULL) {
                    $iditem = $this->input->post('iditem' . $x, TRUE);
                    $ebagian = strtoupper($this->input->post('ebagian' . $x, TRUE));
                    $ipanel = $this->input->post('ipanel' . $x, TRUE);
                    $edesc = $this->input->post("eremark" . $x, TRUE);
                    $n_qty_penyusun = $this->input->post("n_qty_penyusun" . $x, TRUE);
                    $n_panjang_cm = $this->input->post("n_panjang_cm" . $x, TRUE);
                    $n_lebar_cm = $this->input->post("n_lebar_cm" . $x, TRUE);

                    $n_pg_cm = $this->input->post("n_pg_cm" . $x, TRUE);
                    $n_lg_cm = $this->input->post("n_lg_cm" . $x, TRUE);
                    $n_hg_set = $this->input->post("n_hg_set" . $x, TRUE);
                    $n_efficiency = $this->input->post("n_efficiency" . $x, TRUE);
                    if ((int) $n_efficiency <= 0) {
                        $n_efficiency = 0;
                    }

                    $status = $this->input->post('status' . $x);
                    if (null !== $this->input->post("print" . $x, TRUE)) {
                        $print = true;
                    } else {
                        $print = false;
                    }
                    if (null !== $this->input->post("bordir" . $x, TRUE)) {
                        $bordir = true;
                    } else {
                        $bordir = false;
                    }

                    $imaterialmakloon = $this->input->post('imaterialmakloon' . $x, TRUE);

                    if (null !== $this->input->post("f_khusus_pengadaan" . $x, TRUE)) {
                        $f_khusus_pengadaan = true;
                    } else {
                        $f_khusus_pengadaan = false;
                    }

                    // if ($imaterialmakloon == null) {
                    //     $imaterialmakloon = $imaterial;
                    // }

                    if ($iditem != null || $iditem != '') {
                        $this->mmaster->updatedetail($iditem, $idproduct, $idmarker, $imaterial, $ebagian, $ipanel, $edesc, $n_qty_penyusun, $n_panjang_cm, $n_lebar_cm, $status, $print, $bordir, $n_pg_cm, $n_lg_cm, $n_hg_set, $n_efficiency, $f_khusus_pengadaan, $imaterialmakloon);
                    } else {
                        if (($imaterial != null || $imaterial != '') && ($idproduct != null || $idproduct != '')) {
                            $this->mmaster->insertdetail($idproduct, $idmarker, $imaterial, $ebagian, $ipanel, $edesc, $n_qty_penyusun, $n_panjang_cm, $n_lebar_cm, $print, $bordir, $n_pg_cm, $n_lg_cm, $n_hg_set, $n_efficiency, $f_khusus_pengadaan, $imaterialmakloon);
                        }

                    }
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
                    'kode' => $idproduct,
                    'id' => $id
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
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
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode(true);
        }
    }

    /*----------  MEMBUKA MENU Approve  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idcompany = $this->session->userdata('id_company');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'number' => "SJ-" . date('ym') . "-123456",
            'tujuan' => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'doc' => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idcompany = $this->session->userdata('id_company');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4), $this->uri->segment(5))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(5))->result(),
            'number' => "SJ-" . date('ym') . "-123456",
            'tujuan' => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang' => $this->mmaster->jeniskeluar()->result(),
            'doc' => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function load()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idproduct = $this->input->post('idproduct');
        $idmarker = $this->input->post('idmarker');
        $filename = $this->id_company . "_Panel_" . $idproduct . '_' . $idmarker . ".xlsx";
        $aray = array();

        $config = array(
            'upload_path' => "./import/panel/",
            'allowed_types' => "xlsx",
            'file_name' => $filename,
            'overwrite' => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            $data = array('upload_data' => $this->upload->data());

            $inputFileName = "./import/panel/" . $filename;
            // $worksheet = $spreadsheet->getActiveSheet();
            $spreadsheet = IOFactory::load($inputFileName);
            $sheet = $spreadsheet->getSheet(0);
            $hrow = $sheet->getHighestDataRow('B');
            $i = 0;

            foreach ($spreadsheet->getActiveSheet()->getDrawingCollection() as $drawing) {
                if ($drawing instanceof MemoryDrawing) {
                    ob_start();
                    call_user_func(
                        $drawing->getRenderingFunction(),
                        $drawing->getImageResource()
                    );
                    $imageContents = ob_get_contents();
                    ob_end_clean();
                    switch ($drawing->getMimeType()) {
                        case MemoryDrawing::MIMETYPE_PNG:
                            $extension = 'png';
                            break;
                        case MemoryDrawing::MIMETYPE_GIF:
                            $extension = 'gif';
                            break;
                        case MemoryDrawing::MIMETYPE_JPEG:
                            $extension = 'jpg';
                            break;
                    }
                } else {
                    if ($drawing->getPath()) {
                        // Check if the source is a URL or a file path
                        if ($drawing->getIsURL()) {
                            $imageContents = file_get_contents($drawing->getPath());
                            $filePath = tempnam(sys_get_temp_dir(), 'Drawing');
                            file_put_contents($filePath, $imageContents);
                            $mimeType = mime_content_type($filePath);
                            // You could use the below to find the extension from mime type.
                            // https://gist.github.com/alexcorvi/df8faecb59e86bee93411f6a7967df2c#gistcomment-2722664
                            $extension = File::mime2ext($mimeType);
                            unlink($filePath);
                        } else {
                            $zipReader = fopen($drawing->getPath(), 'r');
                            $imageContents = '';
                            while (!feof($zipReader)) {
                                $imageContents .= fread($zipReader, 1024);
                            }
                            fclose($zipReader);
                            $extension = $drawing->getExtension();
                        }
                    }
                }
                $myFileName = '00_Image_' . ++$i . '.' . $extension;
                file_put_contents($myFileName, $imageContents);
            }
            $id_product_marker_excel = explode('_',$spreadsheet->getActiveSheet()->getCell('C1')->getValue());
            $id_product = $id_product_marker_excel[0];
            $id_marker = $id_product_marker_excel[1];
            if($id_product == $idproduct && $id_marker == $idmarker) {
                $this->db->trans_begin();
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id, $idproduct, null, $idmarker);
                $data = [];
                $aray = [];
                for ($n = 10; $n <= $hrow; $n++) {
                    $i_material = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
                    $bagian_panel = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue());
                    $kode_panel = strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getOldCalculatedValue());
                    $qty_penyusun = strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue());
                    $panjang = strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getValue());
                    $lebar = strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getValue());
                    $panjang_gelar = strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getValue());
                    $lebar_gelar = strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getValue());
                    $hasil_gelar = strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getValue());
                    $efficiency = strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getValue());
                    $print = strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getValue());
                    if(strlen($print) > 0) {
                        $print = true;
                    } else {
                        $print = false;
                    }
                    $bordir = strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getValue());
                    if(strlen($bordir) > 0) {
                        $bordir = true;
                    } else {
                        $bordir = false;
                    }
                    $image = $spreadsheet->getActiveSheet()->getCell('N' . $n)->getValue();
                    if($i_material != '') {
                        // check material
                        $res = $this->db->query("SELECT * FROM tr_material WHERE i_material = '$i_material' AND id_company = '$this->id_company'");
                        if($res->num_rows() > 0) {

                            // $gambar = $spreadsheet->getActiveSheet()->getDrawingCollection();
                            // var_dump($i_material, $bagian_panel, $kode_panel, $qty_penyusun, $panjang, $lebar, $panjang_gelar, $hasil_gelar, $efficiency, $print, $bordir, $image);
                            $this->mmaster->insertdetail($idproduct, $idmarker, $res->row()->id, $bagian_panel, $kode_panel, null, $qty_penyusun, $panjang, $lebar, $print, $bordir, $panjang_gelar, $lebar_gelar | 0, $hasil_gelar, $efficiency, true, '');
                            if ($this->db->trans_status() === FALSE) {
                                $this->db->trans_rollback();
                                $aray = array(
                                    'sukses' => false,
                                );
                            } else {
                                $this->db->trans_commit();
                                $this->Logger->write('Insert Data ' . $this->global['title'] . ' Id : ' . $id);
                            }
                        } else {
                            array_push($aray, ['i_material' => $i_material, 'baris_excel' => $n]);
                        }
                    }
                }
                $param = array(
                    'status' => 'berhasil',
                    'datadetail' => $aray,
                    'sama' => false
                );
                echo json_encode($param);
            } else {
                // array_push($aray, $i_material);
                $param = array(
                    'status' => 'gagal id_product tidak cocok',
                    'datadetail' => 'id_product dan id_marker harus sama dengan id_marker dan id_product di file excel',
                    'sama' => false
                );
                echo json_encode($param);
            }
        } else {
            $param = array(
                'status' => 'gagal',
                'datadetail' => 'upload gagal, pilih file terlebih dahulu',
                'sama' => false
            );
            echo json_encode($param);
        }
    }

    public function load_edit()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idproduct = $this->input->post('idproduct');
        $idmarker = $this->input->post('idmarker');
        $filename = $this->id_company . "_Panel_" . $idproduct . '_' . $idmarker . ".xlsx";
        $aray = array();

        $config = array(
            'upload_path' => "./import/panel/",
            'allowed_types' => "xlsx",
            'file_name' => $filename,
            'overwrite' => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            $data = array('upload_data' => $this->upload->data());

            $inputFileName = "./import/panel/" . $filename;
            // $worksheet = $spreadsheet->getActiveSheet();
            $spreadsheet = IOFactory::load($inputFileName);
            $sheet = $spreadsheet->getSheet(0);
            $hrow = $sheet->getHighestDataRow('B');
            $i = 0;

            foreach ($spreadsheet->getActiveSheet()->getDrawingCollection() as $drawing) {
                if ($drawing instanceof MemoryDrawing) {
                    ob_start();
                    call_user_func(
                        $drawing->getRenderingFunction(),
                        $drawing->getImageResource()
                    );
                    $imageContents = ob_get_contents();
                    ob_end_clean();
                    switch ($drawing->getMimeType()) {
                        case MemoryDrawing::MIMETYPE_PNG:
                            $extension = 'png';
                            break;
                        case MemoryDrawing::MIMETYPE_GIF:
                            $extension = 'gif';
                            break;
                        case MemoryDrawing::MIMETYPE_JPEG:
                            $extension = 'jpg';
                            break;
                    }
                } else {
                    if ($drawing->getPath()) {
                        // Check if the source is a URL or a file path
                        if ($drawing->getIsURL()) {
                            $imageContents = file_get_contents($drawing->getPath());
                            $filePath = tempnam(sys_get_temp_dir(), 'Drawing');
                            file_put_contents($filePath, $imageContents);
                            $mimeType = mime_content_type($filePath);
                            // You could use the below to find the extension from mime type.
                            // https://gist.github.com/alexcorvi/df8faecb59e86bee93411f6a7967df2c#gistcomment-2722664
                            $extension = File::mime2ext($mimeType);
                            unlink($filePath);
                        } else {
                            $zipReader = fopen($drawing->getPath(), 'r');
                            $imageContents = '';
                            while (!feof($zipReader)) {
                                $imageContents .= fread($zipReader, 1024);
                            }
                            fclose($zipReader);
                            $extension = $drawing->getExtension();
                        }
                    }
                }
                $myFileName = '00_Image_' . ++$i . '.' . $extension;
                file_put_contents($myFileName, $imageContents);
            }
            $id_product_marker_excel = explode('_',$spreadsheet->setActiveSheetIndex(0)->getCell('C1')->getValue());
            $id_product = $id_product_marker_excel[0];
            $id_marker = $id_product_marker_excel[1];
            if($id_product == $idproduct && $id_marker == $idmarker) {
                $this->db->trans_begin();
                $id = $this->mmaster->runningid();
                $data = [];
                $aray = [];
                for ($n = 10; $n <= $hrow; $n++) {
                    $i_material = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
                    $bagian_panel = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue());
                    $kode_panel = strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getOldCalculatedValue());
                    $qty_penyusun = strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue());
                    $panjang = strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getValue());
                    $lebar = strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getValue());
                    $panjang_gelar = strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getValue());
                    $lebar_gelar = strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getValue());
                    $hasil_gelar = strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getValue());
                    $efficiency = strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getValue());
                    $iditem = strtoupper($spreadsheet->getActiveSheet()->getCell('P' . $n)->getValue());
                    $status = strtoupper($spreadsheet->getActiveSheet()->getCell('O' . $n)->getValue());
                    if(strlen($status) > 0) {
                        $status = true;
                    } else {
                        $status = false;
                    }
                    $print = strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getValue());
                    if(strlen($print) > 0) {
                        $print = true;
                    } else {
                        $print = false;
                    }
                    $bordir = strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getValue());
                    if(strlen($bordir) > 0) {
                        $bordir = true;
                    } else {
                        $bordir = false;
                    }
                    $image = $spreadsheet->getActiveSheet()->getCell('N' . $n)->getValue();
                    if($i_material != '') {
                        // check material
                        $res = $this->db->query("SELECT * FROM tr_material WHERE i_material = '$i_material' AND id_company = '$this->id_company'");
                        if($res->num_rows() > 0) {

                            // $gambar = $spreadsheet->getActiveSheet()->getDrawingCollection();
                            // var_dump($i_material, $bagian_panel, $kode_panel, $qty_penyusun, $panjang, $lebar, $panjang_gelar, $hasil_gelar, $efficiency, $print, $bordir, $image);
                            if ($status) {
                                if ($iditem != null || $iditem != '') {
                                    $this->mmaster->updatedetail($iditem, $idproduct, $idmarker, $res->row()->id, $bagian_panel, $kode_panel, null, $qty_penyusun, $panjang, $lebar, $status, $print, $bordir, $panjang_gelar, $lebar_gelar | 0, $hasil_gelar, $efficiency, true, '');
                                } else {
                                    $this->mmaster->insertdetail($idproduct, $idmarker, $res->row()->id, $bagian_panel, $kode_panel, null, $qty_penyusun, $panjang, $lebar, $print, $bordir, $panjang_gelar, $lebar_gelar | 0, $hasil_gelar, $efficiency, true, '');
                                }
                            } else {
                                if ($iditem != null || $iditem != '') {
                                    $this->mmaster->updatestatus($iditem, $status);
                                } else {
                                    $this->mmaster->insertdetail($idproduct, $idmarker, $res->row()->id, $bagian_panel, $kode_panel, null, $qty_penyusun, $panjang, $lebar, $print, $bordir, $panjang_gelar, $lebar_gelar | 0, $hasil_gelar, $efficiency, true, '');
                                }
                            }
                            if ($this->db->trans_status() === FALSE) {
                                $this->db->trans_rollback();
                                $aray = array(
                                    'sukses' => false,
                                );
                            } else {
                                $this->db->trans_commit();
                                $this->Logger->write('Insert Data ' . $this->global['title'] . ' Id : ' . $id);
                            }
                        } else {
                            array_push($aray, ['i_material' => $i_material, 'baris_excel' => $n]);
                        }
                    }
                }
                $param = array(
                    'status' => 'berhasil',
                    'datadetail' => $aray,
                    'sama' => false
                );
                echo json_encode($param);
            } else {
                // array_push($aray, $i_material);
                $param = array(
                    'status' => 'gagal id_product tidak cocok',
                    'datadetail' => 'id_product dan id_marker harus sama dengan id_marker dan id_product di file excel',
                    'sama' => false
                );
                echo json_encode($param);
            }
        } else {
            $param = array(
                'status' => 'gagal',
                'datadetail' => 'upload gagal, pilih file terlebih dahulu',
                'sama' => false
            );
            echo json_encode($param);
        }
    }

    public function download()
    {
        $this->load->helper('download');
        /** Parameter */
        $idproduct = $this->uri->segment(4);
        $idmarker = $this->uri->segment(5);
        /** End Parameter */
        $nama_file = $this->id_company . "_Panel_" . $idproduct . '_' . $idmarker . ".xls";

        if(file_exists('import/panel/' . $nama_file)) {
            force_download('import/panel/' . $nama_file, null);
        } else {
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
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
                ]
            );

            $sharedTitle->applyFromArray(
                [
                    'alignment' => [
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                        'top'    => ['borderStyle' => Border::BORDER_THIN],
                        'bottom' => ['borderStyle' => Border::BORDER_THIN],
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
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]
            );

            $sharedStyle4->applyFromArray(
                [
                    'font' => [
                        'name'   => 'Arial',
                        'italic' => false,
                        'size'   => 11,
                    ],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_THIN],
                        'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN]
                    ],
                ]
            );
            /** End Style */


            /** SHEET 1 */
            $abjad  = range('A', 'Z');
            $zero = 1;
            $satu = 2;
            $dua = 3;
            $tiga = 4;
            $empat = 5;
            $lima = 6;
            $enam = 7;

            // $validation = $spreadsheet->getActiveSheet()->getCell("AZ1")->getDataValidation();
            // $validation->setType(DataValidation::TYPE_DECIMAL);
            // $validation->setErrorStyle(DataValidation::STYLE_STOP);
            // $validation->setAllowBlank(true);
            // $validation->setShowInputMessage(true);
            // $validation->setShowErrorMessage(true);
            // $validation->setErrorTitle('Input error');
            // $validation->setError('Input is not allowed!');
            // $validation->setPromptTitle('Allowed input');
            // $validation->setPrompt("Only Number Value allowed");

            /** Start Sheet */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setAutoSize(true);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("B$zero", "ID")
                ->setCellValue("B$satu", "Kode Product")
                ->setCellValue("B$dua", "Nama Product")
                ->setCellValue("B$tiga", "Marker")
                ->setCellValue("B$empat", "Warna")
                ->setCellValue("B$lima", "Brand")
                ->setCellValue("B$enam", "Series");
            $spreadsheet->getActiveSheet()->setTitle('Upload');

            $sql = $this->mmaster->dataedit($idproduct, $idmarker)->row();
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("C$zero", $sql->id_product_wip . '_' . $sql->id_marker)
                ->setCellValue("C$satu", $sql->i_product_wip)
                ->setCellValue("C$dua", $sql->e_product_wipname)
                ->setCellValue("C$tiga", $sql->e_marker_name)
                ->setCellValue("C$empat", $sql->e_color_name)
                ->setCellValue("C$lima", $sql->e_brand_name)
                ->setCellValue("C$enam", $sql->e_style_name);

            $validation = $spreadsheet->getActiveSheet()->getCell('K1')->getDataValidation();
            $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_DECIMAL);
            $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setErrorTitle('Input error');
            $validation->setError('Number is not allowed!');
            $validation->setPromptTitle('Allowed input');
            $validation->setPrompt("Only Value number allowed");

            $validation2 = $spreadsheet->getActiveSheet()->getCell('B5')->getDataValidation();
            $validation2->setType( \PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST );
            $validation2->setErrorStyle( \PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION );
            $validation2->setAllowBlank(false);
            $validation2->setShowInputMessage(true);
            $validation2->setShowErrorMessage(true);
            $validation2->setShowDropDown(true);
            $validation2->setErrorTitle('Input error');
            $validation2->setError('Value is not in list.');
            $validation2->setPromptTitle('Pick from list');
            $validation2->setPrompt('Please pick a value from the drop-down list.');
            $validation2->setFormula1('"FALSE,TRUE"');

            $h = 8;
            $header = [
                "No",
                "Kode Material",
                "Bagian Panel",
                "Kode Panel",
                "Qty\nPenyusun",
                "Panjang\n(cm)",
                "Lebar\n(cm)",
                "Panjang",
                "Lebar",
                "Hasil",
                "Efficiency",
                "Print",
                "Bordir",
                "Image",
            ];
            $header2 = [
                "Gelaran\n(cm)",
                "Gelaran\n(cm)",
                "Gelaran\n(set)",
                "Marker\n(%)",
            ];
            $a = 0;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
                if($i > 6 && $i < 11) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . ($h+1), $header2[$a]);
                    $a++;
                }
                if($abjad[$i] == 'D') {
                    $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setWidth(30);
                } else if($abjad[$i] == 'I') {
                    $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setWidth(0);
                } else {
                    $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
                }
            }


            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . $h . ":N" . $h);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . ($h + 1) . ":N" . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "B1:C7");
            $spreadsheet->getActiveSheet()->mergeCells('A' . $h . ':A' .  ($h+1));
            $spreadsheet->getActiveSheet()->mergeCells('B' . $h . ':B' .  ($h+1));
            $spreadsheet->getActiveSheet()->mergeCells('C' . $h . ':C' .  ($h+1));
            $spreadsheet->getActiveSheet()->mergeCells('D' . $h . ':D' .  ($h+1));
            $spreadsheet->getActiveSheet()->mergeCells('E' . $h . ':E' .  ($h+1));
            $spreadsheet->getActiveSheet()->mergeCells('F' . $h . ':F' .  ($h+1));
            $spreadsheet->getActiveSheet()->mergeCells('G' . $h . ':G' .  ($h+1));
            $spreadsheet->getActiveSheet()->mergeCells('L' . $h . ':L' .  ($h+1));
            $spreadsheet->getActiveSheet()->mergeCells('M' . $h . ':M' .  ($h+1));
            $spreadsheet->getActiveSheet()->mergeCells('N' . $h . ':N' .  ($h+1));
            $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':N' . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle('H' . ($h + 1) . ':K' . ($h + 1))->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 2));
            $spreadsheet->getActiveSheet()->getStyle('A8:N9')->getAlignment()->setWrapText(true);

            $sql_item = $this->mmaster->dataeditdetail($idproduct, $idmarker);
            if($sql_item->num_rows() > 0) {
                $no = 1;
                $i = 10;
                foreach ($sql_item->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('A' . $i, $no);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('B' . $i, $row->i_material);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('C' . $i, $row->bagian);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('D'.$i, '=IF(ISBLANK(B' . $i . '), "", CONCATENATE($C$2, "_", B' . $i . ', "_", C' . $i . '))');
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('E' . $i, $row->n_qty_penyusun);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('F' . $i, $row->n_panjang_cm);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('G' . $i, $row->n_lebar_cm);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('H' . $i, $row->n_panjang_gelar);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('I' . $i, $row->n_lebar_gelar);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('J' . $i, $row->n_hasil_gelar);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('K' . $i, $row->n_efficiency);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('L' . $i, ($row->f_print == 't') ? 'TRUE' : 'FALSE');
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('M' . $i, ($row->f_bordir == 't') ? 'TRUE' : 'FALSE');
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue('N' . $i, '');
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $i . ":N" . $i);
                    $spreadsheet->getActiveSheet()->setDataValidation("E".$i, $validation);
                    $spreadsheet->getActiveSheet()->setDataValidation("F".$i, $validation);
                    $spreadsheet->getActiveSheet()->setDataValidation("G".$i, $validation);
                    $spreadsheet->getActiveSheet()->setDataValidation("H".$i, $validation);
                    $spreadsheet->getActiveSheet()->setDataValidation("I".$i, $validation);
                    $spreadsheet->getActiveSheet()->setDataValidation("J".$i, $validation);
                    $spreadsheet->getActiveSheet()->setDataValidation("L".$i, $validation2);
                    $spreadsheet->getActiveSheet()->setDataValidation("M".$i, $validation2);
                    $i++;
                    $no++;
                }
                $spreadsheet->getActiveSheet()->getStyle('E10:K100')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            }

            /** SHEET 2 */
            $abjad  = range('A', 'Z');
            $zero = 1;
            $satu = 2;
            $dua = 3;
            $tiga = 4;
            $empat = 5;
            $lima = 6;

            $spreadsheet->createSheet();
            // Zero based, so set the second tab as active sheet
            $spreadsheet->setActiveSheetIndex(1);

            /** Start Sheet */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setAutoSize(true);
            $spreadsheet->getActiveSheet()->setTitle('Master 2');

            $h = 1;
            $header = [
                "No",
                "Kode Barang",
                "Nama Barang",
                "Satuan",
                "Sub Kategori",
                "Kategori",
                "Grup Barang",
            ];
            $a = 0;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
                $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . $h . ":G" . $h);
            $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':G' . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':G' . $h)->getAlignment()->setWrapText(true);

            $j = 2;
            $i = 0;
            $no = 1;
            $sql = $this->mmaster->get_material();
            if ($sql->num_rows() > 0) {
                foreach($sql->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue("A". $j, $no);
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue("B". $j, $row->i_material);
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue("C". $j, $row->e_material_name);
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue("D". $j, $row->e_satuan_name);
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue("E". $j, $row->e_type_name);
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue("F". $j, $row->e_nama_kelompok);
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue("G". $j, $row->e_nama_group_barang);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $j . ":G". $j);
                    $j++;
                    $no++;
                    $i++;
                }
            }
            /* $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
            $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            $hrow = $spreadsheet->getActiveSheet(0)->getHighestDataRow('A'); */

            /* $spreadsheet->getActiveSheet()->getStyle("H6:H" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $spreadsheet->getActiveSheet()->getStyle("I6:I" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $spreadsheet->getActiveSheet()->getStyle("A4:I4")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED); */

            /** End Sheet */

            $writer = new Xls($spreadsheet);
            $nama_file = $this->id_company . "_Panel_" . $idproduct . "_" . $idmarker . ".xls";
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename=' . $nama_file . '');
            header('Cache-Control: max-age=0');
            ob_end_clean();
            ob_start();
            $writer->save('php://output');
        }
    }

    public function export()
    {
        /** Parameter */
        $dfrom = $this->uri->segment(4);
        $dto = $this->uri->segment(5);
        $idproduct = $this->uri->segment(6);
        $idmarker = $this->uri->segment(7);
        $nama_file = "";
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
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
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
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );

        $sharedStyle4->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'italic' => false,
                    'size'   => 11,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]
        );
        /** End Style */


        /** SHEET 1 */
        $abjad  = range('A', 'Z');
        $zero = 1;
        $satu = 2;
        $dua = 3;
        $tiga = 4;
        $empat = 5;
        $lima = 6;
        $enam = 7;

        // $validation = $spreadsheet->getActiveSheet()->getCell("AZ1")->getDataValidation();
        // $validation->setType(DataValidation::TYPE_WHOLE);
        // $validation->setErrorStyle(DataValidation::STYLE_STOP);
        // $validation->setAllowBlank(true);
        // $validation->setShowInputMessage(true);
        // $validation->setShowErrorMessage(true);
        // $validation->setErrorTitle('Input error');
        // $validation->setError('Input is not allowed!');
        // $validation->setPromptTitle('Allowed input');
        // $validation->setPrompt("Only Number Value allowed");

        /** Start Sheet */
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setAutoSize(true);
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("B$zero", "ID")
            ->setCellValue("B$satu", "Kode Product")
            ->setCellValue("B$dua", "Nama Product")
            ->setCellValue("B$tiga", "Marker")
            ->setCellValue("B$empat", "Warna_Size")
            ->setCellValue("B$lima", "Brand")
            ->setCellValue("B$enam", "Series");
        $spreadsheet->getActiveSheet()->setTitle('Upload');

        $sql = $this->mmaster->get_header_print($idproduct, $idmarker);
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("C$zero", $sql->id . '_' . $sql->id_marker)
            ->setCellValue("C$satu", $sql->i_product_wip)
            ->setCellValue("C$dua", $sql->e_product_wipname)
            ->setCellValue("C$tiga", $sql->e_marker_name)
            ->setCellValue("C$empat", $sql->e_color_name . '_' . $sql->e_size_name)
            ->setCellValue("C$lima", $sql->e_brand_name)
            ->setCellValue("C$enam", $sql->e_style_name);

        $validation = $spreadsheet->getActiveSheet()->getCell('K1')->getDataValidation();
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_DECIMAL);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Number is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Value number allowed");

        $validation2 = $spreadsheet->getActiveSheet()->getCell('B5')->getDataValidation();
        $validation2->setType( \PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST );
        $validation2->setErrorStyle( \PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION );
        $validation2->setAllowBlank(false);
        $validation2->setShowInputMessage(true);
        $validation2->setShowErrorMessage(true);
        $validation2->setShowDropDown(true);
        $validation2->setErrorTitle('Input error');
        $validation2->setError('Value is not in list.');
        $validation2->setPromptTitle('Pick from list');
        $validation2->setPrompt('Please pick a value from the drop-down list.');
        $validation2->setFormula1('"FALSE,TRUE"');

        $h = 8;
        $header = [
            "No",
            "Kode Material",
            "Bagian Panel",
            "Kode Panel",
            "Qty\nPenyusun",
            "Panjang\n(cm)",
            "Lebar\n(cm)",
            "Panjang",
            "Lebar",
            "Hasil",
            "Efficiency",
            "Print",
            "Bordir",
            "Image",
        ];
        $header2 = [
            "Gelaran\n(cm)",
            "Gelaran\n(cm)",
            "Gelaran\n(set)",
            "Marker\n(%)",
        ];
        $a = 0;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            if($i > 6 && $i < 11) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . ($h+1), $header2[$a]);
                $a++;
            }
            if($abjad[$i] == 'D') {
                $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setWidth(30);
            } else if($abjad[$i] == 'I') {
                $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setWidth(0);
            } else {
                $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
            }
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . $h . ":N" . $h);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . ($h + 1) . ":N" . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "B1:C7");
        $spreadsheet->getActiveSheet()->mergeCells('A' . $h . ':A' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('B' . $h . ':B' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('C' . $h . ':C' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('D' . $h . ':D' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('E' . $h . ':E' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('F' . $h . ':F' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('G' . $h . ':G' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('L' . $h . ':L' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('M' . $h . ':M' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('N' . $h . ':N' .  ($h+1));
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':N' . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle('H' . ($h + 1) . ':K' . ($h + 1))->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 2));
        $spreadsheet->getActiveSheet()->getStyle('A8:N9')->getAlignment()->setWrapText(true);

        for ($i = 10; $i <= 100; $i++) {
            // $spreadsheet->setActiveSheetIndex(0)->setCellValue('D'.$i, '=IF(ISBLANK(B' . $i . '), "", CONCATENATE($C$2, "_", B' . $i . ', "_", C' . $i . '))');
            $spreadsheet->setActiveSheetIndex(0)->setCellValue('D'.$i, '=IF(ISBLANK(B' . $i . '), "", CONCATENATE($C$2, "_", $C$5, "_", VLOOKUP(B' . $i . ',' . "'" . 'Master 2' . "'" . '!B:E,4,FALSE),"_", C' . $i . '))');
            $spreadsheet->setActiveSheetIndex(0)->setCellValue('I' . $i, 0);
            $spreadsheet->getActiveSheet()->setDataValidation("E".$i, $validation);
            $spreadsheet->getActiveSheet()->setDataValidation("F".$i, $validation);
            $spreadsheet->getActiveSheet()->setDataValidation("G".$i, $validation);
            $spreadsheet->getActiveSheet()->setDataValidation("H".$i, $validation);
            $spreadsheet->getActiveSheet()->setDataValidation("I".$i, $validation);
            $spreadsheet->getActiveSheet()->setDataValidation("J".$i, $validation);
            $spreadsheet->getActiveSheet()->setDataValidation("L".$i, $validation2);
            $spreadsheet->getActiveSheet()->setDataValidation("M".$i, $validation2);
        }

        $spreadsheet->getActiveSheet()->getStyle('E10:K100')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);

        /** SHEET 2 */
        $abjad  = range('A', 'Z');
        $zero = 1;
        $satu = 2;
        $dua = 3;
        $tiga = 4;
        $empat = 5;
        $lima = 6;

        $spreadsheet->createSheet();
        // Zero based, so set the second tab as active sheet
        $spreadsheet->setActiveSheetIndex(1);

        /** Start Sheet */
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setAutoSize(true);
        $spreadsheet->getActiveSheet()->setTitle('Master 2');

        $h = 1;
        $header = [
            "No",
            "Kode Barang",
            "Nama Barang",
            "Satuan",
            "Sub Kategori",
            "Kategori",
            "Grup Barang",
        ];
        $a = 0;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . $h . ":G" . $h);
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':G' . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':G' . $h)->getAlignment()->setWrapText(true);

        $j = 2;
        $i = 0;
        $no = 1;
        $sql = $this->mmaster->get_material();
        if ($sql->num_rows() > 0) {
            foreach($sql->result() as $row) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("A". $j, $no);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("B". $j, $row->i_material);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("C". $j, $row->e_material_name);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("D". $j, $row->e_satuan_name);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("E". $j, $row->e_type_name);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("F". $j, $row->e_nama_kelompok);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("G". $j, $row->e_nama_group_barang);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $j . ":G". $j);
                $j++;
                $no++;
                $i++;
            }
        }
        /* $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $hrow = $spreadsheet->getActiveSheet(0)->getHighestDataRow('A'); */

        /* $spreadsheet->getActiveSheet()->getStyle("H6:H" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle("I6:I" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle("A4:I4")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED); */

        /** End Sheet */

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Format_Panel_$idproduct_$idmarker.xlsx";
        // header('Content-Type: application/vnd.ms-excel');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function export_edit()
    {
        /** Parameter */
        $dfrom = $this->uri->segment(4);
        $dto = $this->uri->segment(5);
        $idproduct = $this->uri->segment(6);
        $idmarker = $this->uri->segment(7);
        $nama_file = "";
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
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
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
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );

        $sharedStyle4->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'italic' => false,
                    'size'   => 11,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]
        );
        /** End Style */


        /** SHEET 1 */
        $abjad  = range('A', 'Z');
        $zero = 1;
        $satu = 2;
        $dua = 3;
        $tiga = 4;
        $empat = 5;
        $lima = 6;
        $enam = 7;

        // $validation = $spreadsheet->getActiveSheet()->getCell("AZ1")->getDataValidation();
        // $validation->setType(DataValidation::TYPE_WHOLE);
        // $validation->setErrorStyle(DataValidation::STYLE_STOP);
        // $validation->setAllowBlank(true);
        // $validation->setShowInputMessage(true);
        // $validation->setShowErrorMessage(true);
        // $validation->setErrorTitle('Input error');
        // $validation->setError('Input is not allowed!');
        // $validation->setPromptTitle('Allowed input');
        // $validation->setPrompt("Only Number Value allowed");

        /** Start Sheet */
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setAutoSize(true);
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("B$zero", "ID")
            ->setCellValue("B$satu", "Kode Product")
            ->setCellValue("B$dua", "Nama Product")
            ->setCellValue("B$tiga", "Marker")
            ->setCellValue("B$empat", "Warna_Size")
            ->setCellValue("B$lima", "Brand")
            ->setCellValue("B$enam", "Series");
        $spreadsheet->getActiveSheet()->setTitle('Upload');

        $sql = $this->mmaster->dataedit($idproduct, $idmarker)->row();
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("C$zero", $sql->id_product_wip . '_' . $sql->id_marker)
            ->setCellValue("C$satu", $sql->i_product_wip)
            ->setCellValue("C$dua", $sql->e_product_wipname)
            ->setCellValue("C$tiga", $sql->e_marker_name)
            ->setCellValue("C$empat", $sql->e_color_name . '_' . $sql->e_size_name)
            ->setCellValue("C$lima", $sql->e_brand_name)
            ->setCellValue("C$enam", $sql->e_style_name);

        $validation = $spreadsheet->getActiveSheet()->getCell('K1')->getDataValidation();
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_DECIMAL);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Number is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Value number allowed");

        $validation2 = $spreadsheet->getActiveSheet()->getCell('K2')->getDataValidation();
        $validation2->setType( \PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST );
        $validation2->setErrorStyle( \PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION );
        $validation2->setAllowBlank(false);
        $validation2->setShowInputMessage(true);
        $validation2->setShowErrorMessage(true);
        $validation2->setShowDropDown(true);
        $validation2->setErrorTitle('Input error');
        $validation2->setError('Value is not in list.');
        $validation2->setPromptTitle('Pick from list');
        $validation2->setPrompt('Please pick a value from the drop-down list.');
        $validation2->setFormula1('"FALSE,TRUE"');

        $h = 8;
        $header = [
            "No",
            "Kode Material",
            "Bagian Panel",
            "Kode Panel",
            "Qty\nPenyusun",
            "Panjang\n(cm)",
            "Lebar\n(cm)",
            "Panjang",
            "Lebar",
            "Hasil",
            "Efficiency",
            "Print",
            "Bordir",
            "Image",
            "Status",
            "ID Panel"
        ];
        $header2 = [
            "Gelaran\n(cm)",
            "Gelaran\n(cm)",
            "Gelaran\n(set)",
            "Marker\n(%)",
        ];
        $a = 0;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            if($i > 6 && $i < 11) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . ($h+1), $header2[$a]);
                $a++;
            }
            if($abjad[$i] == 'D') {
                $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setWidth(30);
            } else if($abjad[$i] == 'I') {
                $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setWidth(0);
            } else {
                $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
            }
        }

        $spreadsheet->setActiveSheetIndex(0)->setCellValue("D$dua", 'Jika ingin menghapus kode material, silahkan ubah kolom status menjadi FALSE!');
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("D$tiga", 'Kosongkan kolom ID Panel, jika akan menambah material baru!');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "D$dua:H$tiga");
        $spreadsheet->getActiveSheet()->getStyle("D$dua:H$tiga")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('E9C200');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . $h . ":P" . $h);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . ($h + 1) . ":P" . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "B1:C7");
        $spreadsheet->getActiveSheet()->mergeCells('A' . $h . ':A' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('B' . $h . ':B' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('C' . $h . ':C' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('D' . $h . ':D' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('E' . $h . ':E' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('F' . $h . ':F' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('G' . $h . ':G' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('L' . $h . ':L' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('M' . $h . ':M' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('N' . $h . ':N' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('O' . $h . ':O' .  ($h+1));
        $spreadsheet->getActiveSheet()->mergeCells('P' . $h . ':P' .  ($h+1));
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':P' . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle('H' . ($h + 1) . ':K' . ($h + 1))->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 2));
        $spreadsheet->getActiveSheet()->getStyle('A8:P9')->getAlignment()->setWrapText(true);

        $sql_item = $this->mmaster->dataeditdetail($idproduct, $idmarker);
        if($sql_item->num_rows() > 0) {
            $no = 1;
            $i = 10;
            foreach ($sql_item->result() as $row) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('A' . $i, $no);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('B' . $i, $row->i_material);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('C' . $i, $row->bagian);
                // $spreadsheet->setActiveSheetIndex(0)->setCellValue('D'.$i, '=IF(ISBLANK(B' . $i . '), "", CONCATENATE($C$2, "_", B' . $i . ', "_", C' . $i . '))');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('D'.$i, '=IF(ISBLANK(B' . $i . '), "", CONCATENATE($C$2, "_", $C$5, "_", VLOOKUP(B' . $i . ',' . "'" . 'Master 2' . "'" . '!B:E,4,FALSE),"_", C' . $i . '))');
                // $spreadsheet->setActiveSheetIndex(0)->setCellValue('D'.$i, '=IF(ISBLANK(B'.$i.'),"",CONCATENATE($C$2,"_",$C$5,"_",VLOOKUP(B'.$i.',\'Master 2\'!B:E,4,FALSE),"_",C'.$i.'))');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('E' . $i, $row->n_qty_penyusun);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('F' . $i, $row->n_panjang_cm);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('G' . $i, $row->n_lebar_cm);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('H' . $i, $row->n_panjang_gelar);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('I' . $i, $row->n_lebar_gelar);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('J' . $i, $row->n_hasil_gelar);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('K' . $i, $row->n_efficiency);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('L' . $i, ($row->f_print == 't') ? 'TRUE' : 'FALSE');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('M' . $i, ($row->f_bordir == 't') ? 'TRUE' : 'FALSE');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('N' . $i, '');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('O' . $i, ($row->f_status == 't') ? 'TRUE' : 'FALSE');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('P' . $i, $row->id);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $i . ":P" . $i);
                // $spreadsheet->getActiveSheet()->setDataValidation("E".$i, $validation);
                // $spreadsheet->getActiveSheet()->setDataValidation("F".$i, $validation);
                // $spreadsheet->getActiveSheet()->setDataValidation("G".$i, $validation);
                // $spreadsheet->getActiveSheet()->setDataValidation("H".$i, $validation);
                // $spreadsheet->getActiveSheet()->setDataValidation("I".$i, $validation);
                // $spreadsheet->getActiveSheet()->setDataValidation("J".$i, $validation);
                $spreadsheet->getActiveSheet()->setDataValidation("L".$i, $validation2);
                $spreadsheet->getActiveSheet()->setDataValidation("M".$i, $validation2);
                $spreadsheet->getActiveSheet()->setDataValidation("O".$i, $validation2);
                $i++;
                $no++;
            }
            $spreadsheet->getActiveSheet()->getStyle('E10:K100')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            // $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
            // $spreadsheet->getDefaultStyle()->getProtection()->setLocked(FALSE);
            // $spreadsheet->getActiveSheet()->getStyle("B10:B".$i)->getProtection()->setLocked(Protection::PROTECTION_PROTECTED);
            for ($a = $i; $a <= 100; $a++) {
                // $spreadsheet->setActiveSheetIndex(0)->setCellValue('D'.$a, '=IF(ISBLANK(B' . $a . '), "", CONCATENATE($C$2, "_", B' . $a . ', "_", C' . $a . '))');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('D'.$a, '=IF(ISBLANK(B' . $a . '), "", CONCATENATE($C$2, "_", $C$5, "_", VLOOKUP(B' . $a . ',' . "'" . 'Master 2' . "'" . '!B:E,4,FALSE),"_", C' . $a . '))');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue('I' . $a, 0);
                $spreadsheet->getActiveSheet()->setDataValidation("E".$a, $validation);
                $spreadsheet->getActiveSheet()->setDataValidation("F".$a, $validation);
                $spreadsheet->getActiveSheet()->setDataValidation("G".$a, $validation);
                $spreadsheet->getActiveSheet()->setDataValidation("H".$a, $validation);
                $spreadsheet->getActiveSheet()->setDataValidation("I".$a, $validation);
                $spreadsheet->getActiveSheet()->setDataValidation("J".$a, $validation);
                $spreadsheet->getActiveSheet()->setDataValidation("L".$a, $validation2);
                $spreadsheet->getActiveSheet()->setDataValidation("M".$a, $validation2);
                $spreadsheet->getActiveSheet()->setDataValidation("O".$a, $validation2);
            }
        }

        /** SHEET 2 */
        $abjad  = range('A', 'Z');
        $zero = 1;
        $satu = 2;
        $dua = 3;
        $tiga = 4;
        $empat = 5;
        $lima = 6;

        $spreadsheet->createSheet();
        // Zero based, so set the second tab as active sheet
        $spreadsheet->setActiveSheetIndex(1);

        /** Start Sheet */
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setAutoSize(true);
        $spreadsheet->getActiveSheet()->setTitle('Master 2');

        $h = 1;
        $header = [
            "No",
            "Kode Barang",
            "Nama Barang",
            "Satuan",
            "Sub Kategori",
            "Kategori",
            "Grup Barang",
        ];
        $a = 0;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . $h . ":G" . $h);
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':G' . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':G' . $h)->getAlignment()->setWrapText(true);

        $j = 2;
        $i = 0;
        $no = 1;
        $sql = $this->mmaster->get_material();
        if ($sql->num_rows() > 0) {
            foreach($sql->result() as $row) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("A". $j, $no);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("B". $j, $row->i_material);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("C". $j, $row->e_material_name);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("D". $j, $row->e_satuan_name);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("E". $j, $row->e_type_name);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("F". $j, $row->e_nama_kelompok);
                $spreadsheet->setActiveSheetIndex(1)->setCellValue("G". $j, $row->e_nama_group_barang);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $j . ":G". $j);
                $j++;
                $no++;
                $i++;
            }
        }
        /* $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $hrow = $spreadsheet->getActiveSheet(0)->getHighestDataRow('A'); */

        /* $spreadsheet->getActiveSheet()->getStyle("H6:H" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle("I6:I" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle("A4:I4")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED); */

        /** End Sheet */

        $writer = new Xlsx($spreadsheet);
        $nama_file = $this->id_company . "_Panel_" . $idproduct . "_" . $idmarker . ".xlsx";
        // header('Content-Type: application/vnd.ms-excel');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function get_data_referensi()
    {
        $response = [
            'status' => false,
            'message' => "error",
            'data' => []
        ];

        /** parameter */
        $id_product_ref = $this->input->post('id_product_ref');
        $marker_ref = $this->input->post('marker_ref');

        $query = $this->mmaster->get_data_referensi($id_product_ref, $marker_ref);
        if ($query->num_rows() >= 1) {
            $response = [
                'status' => true,
                'message' => 'success',
                'data' => $query->result()
            ];
        }

        echo json_encode($response);
    }

    public function marker_ref()
    {
        $filter = [];
        $data = $this->mmaster->marker_ref($this->input->get('id_product_wip'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->e_marker_name
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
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
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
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
        foreach (range('B', 'R') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Master Panel')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
            ;

        $spreadsheet->getActiveSheet()->mergeCells("A1:R1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'Kode Produk')
            ->setCellValue('C7', 'Nama Produk')
            ->setCellValue('D7', 'Motif/Warna')
            ->setCellValue('E7', 'Size')
            ->setCellValue('F7', 'Marker')
            ->setCellValue('G7', 'Material')
            ->setCellValue('H7', 'Bagian Panel')
            ->setCellValue('I7', 'Qty Penyusun')
            ->setCellValue('J7', 'Panjang Panel')
            ->setCellValue('K7', 'Lebar Panel')
            ->setCellValue('L7', 'Panjang Gelaran')
            ->setCellValue('M7', 'Lebar Gelaran')
            ->setCellValue('N7', 'Hasil Gelaran')
            ->setCellValue('O7', 'Efficiency Gelaran')
            ->setCellValue('P7', 'Print')
            ->setCellValue('Q7', 'Bordir')
            ->setCellValue('R7', 'Makloon');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:H2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("I8:O2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()->getStyle("P8:R2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '')
            ->setCellValue('B8', 'WJS512000')
            ->setCellValue('C8', 'SOFA BAYI SAILOR (59X58X12)')
            ->setCellValue('D8', 'TIDAK ADA')
            ->setCellValue('E8', 'ALL SIZE')
            ->setCellValue('F8', 'Marker A')
            ->setCellValue('G8', 'MK00201')
            ->setCellValue('H8', 'BAGIAN SUMSUM TULANG')
            ->setCellValue('I8', '10')
            ->setCellValue('J8', '10')
            ->setCellValue('K8', '10')
            ->setCellValue('L8', '10')
            ->setCellValue('M8', '10')
            ->setCellValue('N8', '10')
            ->setCellValue('O8', '10')
            ->setCellValue('P8', 'TRUE')
            ->setCellValue('Q8', 'FALSE')
            ->setCellValue('R8', 'MK00301')
            ;

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A9', '')
            ->setCellValue('B9', 'WJS512000')
            ->setCellValue('C9', 'SOFA BAYI SAILOR (59X58X12)')
            ->setCellValue('D9', 'TIDAK ADA')
            ->setCellValue('E9', 'ALL SIZE')
            ->setCellValue('F9', 'Marker A')
            ->setCellValue('G9', 'MK00202')
            ->setCellValue('H9', 'BAGIAN DADA DEPAN')
            ->setCellValue('I9', '5')
            ->setCellValue('J9', '5')
            ->setCellValue('K9', '5')
            ->setCellValue('L9', '5')
            ->setCellValue('M9', '5')
            ->setCellValue('N9', '5')
            ->setCellValue('O9', '5')
            ->setCellValue('P9', 'FALSE')
            ->setCellValue('Q9', 'TRUE')
            ->setCellValue('R9', 'MK00302')
            ;

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:R7');

        /** sheet product sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Product");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Barang")
            ->setCellValue("D1", "Motif/Warna")
            ->setCellValue("E1", "Size");

        foreach (range('A', 'F') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_product();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $kolom -1)
                    ->setCellValue("B" . $kolom, $row->i_product_base)
                    ->setCellValue("C" . $kolom, $row->e_product_basename)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->e_size_name);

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
            ->setTitle("Material");

        $sheet
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode Material")
            ->setCellValue("C1", "Nama Material");

        foreach (range('A', 'C') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_material($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $kolom -1)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet material */

        /** sheet marker sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Marker");

        $sheet
            ->setActiveSheetIndex(3)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Nama Marker");

        foreach (range('A', 'B') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_marker($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(3)
                    ->setCellValue("A" . $kolom, $kolom -1)
                    ->setCellValue("B" . $kolom, $row->e_marker_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet marker */

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_panel.xlsx";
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
        for ($n = 10; $n <= $highestRow; $n++) {
            $_data = [
                'i_product_base' => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue()),
                'e_product_basename' => strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue()),
                'e_color_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue()),
                'e_size_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue()),
                'e_marker_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue()),
                'i_material' => strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue()),
                'bagian_panel' => strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue()),
                'qty_penyusun' => strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue()),
                'panjang_panel' => strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue()),
                'lebar_panel' => strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getFormattedValue()),
                'panjang_gelaran' => strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getFormattedValue()),
                'lebar_gelaran' => strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getFormattedValue()),
                'hasil_gelaran' => strtoupper($spreadsheet->getActiveSheet()->getCell('N' . $n)->getFormattedValue()),
                'efficiency_gelaran' => strtoupper($spreadsheet->getActiveSheet()->getCell('O' . $n)->getFormattedValue()),
                'print' => strtoupper($spreadsheet->getActiveSheet()->getCell('P' . $n)->getFormattedValue()),
                'bordir' => strtoupper($spreadsheet->getActiveSheet()->getCell('Q' . $n)->getFormattedValue()),
                'makloon' => strtoupper($spreadsheet->getActiveSheet()->getCell('R' . $n)->getFormattedValue()),
            ];

            if ($_data['i_product_base'] == '' && $_data['e_product_basename'] == '' && $_data['e_color_name'] == '' && $_data['e_size_name'] == '' && $_data['e_marker_name'] == '' && $_data['i_material'] == '' && $_data['bagian_panel'] == '') {
                break;
            }

            $is_item_valid = true;
            /** cek material */
            if ($_data['i_material'] == null || !isset($this->data_material[trim(strtoupper($_data['i_material']))])) {
                $_data['errors'] = 'i_material';
                $is_item_valid = false;
            }

            /** cek marker */
            if ($_data['e_marker_name'] == null || !isset($this->data_marker[trim(strtoupper($_data['e_marker_name']))])) {
                $_data['errors'] = 'e_marker_name';
                $is_item_valid = false;
            }

            /** cek product */
            $unique = trim($_data['i_product_base']) . '-' . trim(strtoupper($_data['e_color_name'])) . '-' . trim(strtoupper($_data['e_size_name']));
            if (!isset($this->data_product[$unique])) {
                $_data['errors'] = 'i_product_base';
                $is_item_valid = false;
            }

            /** cek product di panel */
            $unique_panel = trim($_data['i_product_base']) . '-' . trim(strtoupper($_data['e_color_name'])) . '-' . trim(strtoupper($_data['e_size_name'])) . '-' . trim(strtoupper($_data['e_marker_name']));
            $cek_panel = $this->mmaster->cek_product_panel($unique_panel);
            if ($cek_panel->num_rows() > 0) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            }

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_product_base'] . '|' . $_data['e_color_name'] . '|' . $_data['e_size_name'] . '|' . $_data['e_marker_name'] . '|' . $_data['i_material'] . '|' . $_data['bagian_panel'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($is_item_valid) {
                $_data['id_product_base'] = $this->data_product[$unique]['id'];
                $_data['id_material'] = $this->data_material[trim($_data['i_material'])]['id'];
                $_data['id_marker'] = $this->data_marker[trim($_data['e_marker_name'])]['id'];
                // $_data['id_material_makloon'] = $this->data_material[trim($_data['makloon'])]['id'];
                $_data['id_material_makloon'] = '';
                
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
            $this->global['folder'].'/vformreview_import',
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

        $group = '';
        foreach ($items as $item) {
            $id_material = $item['id_material'];
            $id_product_base= $item['id_product_base'];
            $id_marker = $item['id_marker'];
            $id_material_makloon = $item['id_material_makloon'];
            $bagian_panel = $item['bagian_panel'];
            $qty_penyusun = $item['qty_penyusun'];
            $panjang_panel = $item['panjang_panel'];
            $lebar_panel = $item['lebar_panel'];
            $panjang_gelaran = $item['panjang_gelaran'];
            $lebar_gelaran = $item['lebar_gelaran'];
            $hasil_gelaran = $item['hasil_gelaran'];
            $efficiency_gelaran = $item['efficiency_gelaran'];
            $print = (bool) $item['print'];
            $bordir = (bool) $item['bordir'];
            // $kode_panel = $item['i_product_base'] . '_' . $item['i_material'] . '_' . $bagian_panel;

            $sub_ketegori = $this->db->query("
                select e_type_name from produksi.tr_material a
                inner join tr_item_type b on a.i_type_code = b.i_type_code and a.id_company = b.id_company
                where a.id = $id_material 
            ")->row()->e_type_name;
            $kode_panel = $item['i_product_base'] . '_' . $item['e_color_name'] . '_' . $item['e_size_name'] . '_' . $sub_ketegori . '_' . $bagian_panel;
            
            $id = $this->mmaster->runningid();
            if($group != $id_product_base.$id_marker) {
                $this->mmaster->insertheader($id, $id_product_base, 'Generate Upload', $id_marker);
            }
            $this->mmaster->insertdetail($id_product_base, $id_marker, $id_material, $bagian_panel, $kode_panel, 'Generate Upload', $qty_penyusun, $panjang_panel, $lebar_panel, $print, $bordir, $panjang_gelaran, $lebar_gelaran, $hasil_gelaran, $efficiency_gelaran, false, $id_material_makloon);
            $group = $id_product_base.$id_marker;
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response['message'] = "Error model";
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Upload Master Panel, Company:' . $this->id_company);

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
                $row['i_product_base'],
                $row['e_color_name'],
                $row['e_size_name'],
                $row['e_marker_name'],
                $row['bagian_panel'],
                $row['i_material'],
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
