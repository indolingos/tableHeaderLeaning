<?php
defined('BASEPATH') or exit('No direct script access allowed');

// require_once APPPATH . '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '20406';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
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
        $istatus = $this->input->post('istatus', TRUE);
        if ($istatus == '') {
            $istatus = decrypt_url($this->uri->segment(6));
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => formatdmY($dfrom),
            'dto'       => formatdmY($dto),
            'istatus'   => $istatus,
            'status'    => $this->mmaster->getStatus($this->global['folder'], $this->i_menu, formatdmY($dfrom), formatdmY($dto))->result(),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    /*----------  DAFTAR DATA ALOKASI BIAYA PPH  ----------*/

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
        $istatus = $this->input->post('istatus', TRUE);
        if ($istatus == '') {
            $istatus = decrypt_url($this->uri->segment(6));
        }

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto, $istatus);
    }

    /*----------  REDIRECT KE FORM TAMBAH  ----------*/

    public function serverside_list_nota()
    {
        $id_supplier_customer = $this->input->post('id_supplier_customer');
        $f_jenis_alokasi = ($this->input->post('f_jenis_alokasi') == 'true') ? true : false;
        $i_alokasi = $this->input->post('i_alokasi');

        echo $this->mmaster->serverside_list_nota($id_supplier_customer, $f_jenis_alokasi, $i_alokasi);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'istatus'    => $this->uri->segment(6),
            'number'     => "AH-" . date('ym') . "-123456",
            'i_menu'     => $this->i_menu
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd_new', $data);
    }

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        $f_jenis_alokasi = ($this->input->post('f_jenis_alokasi') == 'true') ? 't' : 'f';
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $f_jenis_alokasi);
        }
        echo json_encode($number);
    }

    /*----------  CEK KODE SUDAH ADA / BELUM  ----------*/

    public function cekkode()
    {
        if ($this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE))->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function supplier_customer()
    {
        $filter = [];
        $q = str_replace("'", "", $this->input->get('q'));
        $f_jenis_alokasi = ($this->input->get('f_jenis_alokasi') == 'true') ? true : false;
        $name = ($f_jenis_alokasi) ? 'Pelanggan' : 'Supplier';
        $data = $this->mmaster->supplier_customer($q, $f_jenis_alokasi);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_supplier_customer . ' - ' . $row->e_supplier_customer_name,
                    'userdata' => [
                        'e_table_name' => $row->e_table_name
                    ]
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak Ada Data ' . $name,
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET BARANG JADI  ----------*/

    public function nota()
    {
        $filter = [];
        $q = str_replace("'", "", $this->input->get('q'));
        $f_jenis_alokasi = ($this->input->get('f_jenis_alokasi') == 'true') ? true : false;
        $id_supplier_customer = $this->input->get('id_supplier_customer');
        $data = $this->mmaster->nota($q, $f_jenis_alokasi, $id_supplier_customer);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_document . ' - ' . $row->d_document,
                    'userdata' => [
                        'd_document' => $row->d_document,
                        'v_nota_netto' => $row->v_nota_netto,
                        'v_nota_sisa' => $row->v_nota_sisa,
                        'v_nota_dpp' => $row->v_nota_dpp,
                        'v_biaya_pph' => $row->v_biaya_pph,
                        'e_table_name' => $row->e_table_name,
                    ]
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak Ada Data Nota',
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL BARANG  ----------*/

    public function getproduct()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->getproduct($this->input->post('idproduct'), $this->input->post('ddocument'))->result_array());
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        // $i_alokasi_id      = $this->input->post('i_alokasi_id', TRUE);
        $d_alokasi      = $this->input->post('d_alokasi', TRUE);
        if ($d_alokasi != '') {
            $d_alokasi  = formatYmd($d_alokasi);
        }
        $d_bukti_potong      = $this->input->post('d_bukti_potong', TRUE);
        if ($d_bukti_potong != '') {
            $d_bukti_potong  = formatYmd($d_bukti_potong);
        }
        $f_jenis_alokasi = $this->input->post('f_jenis_alokasi');
        if ($f_jenis_alokasi == 'on') {
            $f_jenis_alokasi = 't';
            $i_type = '14'; /* AR */
        } else {
            $f_jenis_alokasi = 'f';
            $i_type = '15'; /* AP */
        }
        $ibagian        = $this->mmaster->bagian($i_type);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $id_supplier_customer       = $this->input->post('id_supplier_customer', TRUE);
        $e_table_name       = $this->input->post('e_table_name', TRUE);
        $i_bukti       = $this->input->post('i_bukti', TRUE);
        $v_bukti_potong       = str_replace(',', '', $this->input->post('v_bukti_potong', TRUE));
        $v_bayar       = str_replace(',', '', $this->input->post('v_bayar', TRUE));
        $v_sisa       = str_replace(',', '', $this->input->post('v_sisa', TRUE));
        $jml            = $this->input->post('jml', TRUE);
        $items            = $this->input->post('items', TRUE);

        /** generate ulang nomor dokumen */
        $i_alokasi_id = $this->mmaster->runningnumber(
            date('ym', strtotime($d_alokasi)),
            date('Y', strtotime($d_alokasi)),
            $f_jenis_alokasi
        );

        if ($i_alokasi_id != '' && $d_alokasi != '' && $ibagian->num_rows() > 0 && $jml > 0) {
            $cekkode = $this->mmaster->cek_kode($i_alokasi_id, $ibagian->row()->id);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $i_alokasi_id,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id, $i_alokasi_id, $d_alokasi, $d_bukti_potong, $f_jenis_alokasi, $ibagian->row()->id, $id_supplier_customer, $e_table_name, $i_bukti, $v_bukti_potong, $v_bayar, $v_sisa, $eremarkh);
                $no = 1;
                foreach ($items as $row) {
                    $idnota = $row['idnota'];
                    $etablename = $row['etablename'];
                    $dnota = formatYmd($row['dnota']);
                    $vnotanetto = str_replace(",", "", $row['vnotanetto']);
                    $vbiayapph = str_replace(",", "", $row['vbiayapph']);
                    $vnotasisa = str_replace(",", "", $row['vnotasisa']);
                    $eremark = $row['eremark'];
                    if ($idnota != null || $idnota != '') {
                        $this->mmaster->insertdetail($id, $idnota, $etablename, $dnota, $vnotanetto, $vbiayapph, $vnotasisa, $eremark, $no);
                        $no++;
                    }
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $i_alokasi_id,
                        'id'     => $id
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $i_alokasi_id,
                        'id'     => $id
                    );
                    $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $i_alokasi_id,
                'id'     => null
            );
        }
        echo json_encode($data);
    }

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'istatus'    => $this->uri->segment(7),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
            'number'     => "AH-" . date('ym') . "-123456",
            'i_menu'     => $this->i_menu
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit_new', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id             = $this->input->post('id', TRUE);
        $i_alokasi_id      = $this->input->post('i_alokasi_id', TRUE);
        $i_alokasi_id_old      = $this->input->post('i_alokasi_id_old', TRUE);
        $ibagianold      = $this->input->post('ibagianold', TRUE);
        $d_alokasi      = $this->input->post('d_alokasi', TRUE);
        if ($d_alokasi != '') {
            $d_alokasi  = formatYmd($d_alokasi);
        }
        $d_bukti_potong      = $this->input->post('d_bukti_potong', TRUE);
        if ($d_bukti_potong != '') {
            $d_bukti_potong  = formatYmd($d_bukti_potong);
        }
        $f_jenis_alokasi = $this->input->post('f_jenis_alokasi');
        if ($f_jenis_alokasi == 'on') {
            $f_jenis_alokasi = 't';
            $i_type = '14'; /* AR */
        } else {
            $f_jenis_alokasi = 'f';
            $i_type = '15'; /* AP */
        }
        $ibagian        = $this->mmaster->bagian($i_type);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $id_supplier_customer       = $this->input->post('id_supplier_customer', TRUE);
        $e_table_name       = $this->input->post('e_table_name', TRUE);
        $i_bukti       = $this->input->post('i_bukti', TRUE);
        $v_bukti_potong       = str_replace(',', '', $this->input->post('v_bukti_potong', TRUE));
        $v_bayar       = str_replace(',', '', $this->input->post('v_bayar', TRUE));
        $v_sisa       = str_replace(',', '', $this->input->post('v_sisa', TRUE));
        $jml            = $this->input->post('jml', TRUE);
        $items            = $this->input->post('items', TRUE);

        /** generate ulang nomor dokumen */
        /* $i_alokasi_id = $this->mmaster->runningnumber(
            date('ym', strtotime($d_alokasi)),
            date('Y', strtotime($d_alokasi)),
            $f_jenis_alokasi
        ); */

        if ($id != '' && $i_alokasi_id != '' && $d_alokasi != '' && $ibagian->num_rows() > 0 && $jml > 0) {
            $cekkode = $this->mmaster->cek_kode_edit($i_alokasi_id, $ibagian->row()->id, $i_alokasi_id_old, $ibagianold);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $i_alokasi_id,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                // $id = $this->mmaster->runningid();
                $this->mmaster->updateheader($id, $i_alokasi_id, $d_alokasi, $d_bukti_potong, $f_jenis_alokasi, $ibagian->row()->id, $id_supplier_customer, $e_table_name, $i_bukti, $v_bukti_potong, $v_bayar, $v_sisa, $eremarkh);
                $this->mmaster->delete($id);
                $no = 1;
                foreach ($items as $row) {
                    $idnota = $row['idnota'];
                    $etablename = $row['etablename'];
                    $dnota = formatYmd($row['dnota']);
                    $vnotanetto = str_replace(",", "", $row['vnotanetto']);
                    $vbiayapph = str_replace(",", "", $row['vbiayapph']);
                    $vnotasisa = str_replace(",", "", $row['vnotasisa']);
                    $eremark = $row['eremark'];
                    if ($idnota != null || $idnota != '') {
                        $this->mmaster->insertdetail($id, $idnota, $etablename, $dnota, $vnotanetto, $vbiayapph, $vnotasisa, $eremark, $no);
                        $no++;
                    }
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $i_alokasi_id,
                        'id'     => $id
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $i_alokasi_id,
                        'id'     => $id
                    );
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $i_alokasi_id,
                'id'     => null
            );
        }
        echo json_encode($data);
    }

    /*----------  MEMBUKA MENU APPROVE  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'istatus'    => $this->uri->segment(8),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    /*----------  MEMBUKA FORM DETAIL  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'istatus'    => $this->uri->segment(8),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
        $this->db->trans_begin();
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

    /*======================================================
     *  FITUR UPLOAD TEMPLATE EXCEL - ALOKASI BIAYA PPH
     *====================================================== */

    /**
     * Kolom wajib pada template excel (baris header harus persis salah satu dari nama ini,
     * boleh diapit spasi, tidak case sensitive). Disesuaikan dengan sheet
     * "Rekap Makloon JAB" yang dilampirkan user.
     */
    private $template_columns = array(
        'NAMA',
        'NOMOR NOTA',
        'NOMOR FAKTUR',
        'TANGGAL FAKTUR',
        'NOMOR BUKTI POTONG',
        'JUMLAH BUKTI POTONG',
        'TANGGAL BUKTI POTONG',
        'JENIS',
        'MASA',
        'TAHUN',
        'STATUS FAKTUR',
        'HARGA JUAL/DPP',
        'DPP NILAI LAIN',
        'PPN',
        'NILAI POTONG',
        'MASA PEMOTONGAN',
        'KETERANGAN',
    );

    /*----------  DOWNLOAD TEMPLATE EXCEL (OPSIONAL)  ----------*/

    public function downloadtemplate()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Makloon');

        $col = 'A';
        foreach ($this->template_columns as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        // Baris contoh (boleh dihapus user sebelum diisi)
        $contoh = array('JASA ANAK BANGSA', 'FP-2604-0000044', '04002600153386315', '02-04-2026', 'A0001', '150000000', '01-04-2026', 'BELI', '04', '2026', 'CREDITED', '1500000', '1450000', '150000', '15000', '6', 'Contoh baris, silakan hapus');
        $col = 'A';
        foreach ($contoh as $val) {
            $sheet->setCellValue($col . '2', $val);
            $col++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Template_Upload_Alokasi_Biaya_PPh_' . date('Ymd') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        // $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
        exit;
    }

    /*----------  PROSES UPLOAD & VALIDASI, TAMPILKAN PREVIEW  ----------*/

    public function upload()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom   = $this->input->post('dfrom', TRUE);
        $dto     = $this->input->post('dto', TRUE);
        $istatus = $this->input->post('istatus', TRUE);

        if (empty($_FILES['file_upload']['name'])) {
            echo $this->_render_upload_error('Silakan pilih file excel terlebih dahulu.', $dfrom, $dto, $istatus);
            return;
        }

        $file_tmp  = $_FILES['file_upload']['tmp_name'];
        $file_name = $_FILES['file_upload']['name'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, array('xls', 'xlsx'))) {
            echo $this->_render_upload_error('Format file harus .xls atau .xlsx', $dfrom, $dto, $istatus);
            return;
        }

        try {
            $spreadsheet = IOFactory::load($file_tmp);
        } catch (\Exception $e) {
            echo $this->_render_upload_error('File excel tidak dapat dibaca : ' . $e->getMessage(), $dfrom, $dto, $istatus);
            return;
        }

        $sheet = $spreadsheet->getSheetByName('Rekap Makloon JAB');
        if (!$sheet) {
            // fallback: coba cari sheet dengan header yang cocok, kalau tidak ketemu pakai sheet aktif
            $sheet = $spreadsheet->getSheetByName('Rekap Makloon') ?: $spreadsheet->getActiveSheet();
        }

        $rows = $sheet->toArray(null, true, true, true); // key kolom = 'A','B', dst

        /*----------  CARI BARIS HEADER (BERISI 'NAMA' & 'NOMOR BUKTI POTONG')  ----------*/
        $header_row_no = null;
        $col_map = array(); // nama_kolom_template => index kolom excel ('A','B',...)
        foreach ($rows as $rowno => $rowval) {
            $found = 0;
            $tmp_map = array();
            foreach ($rowval as $colkey => $cellval) {
                $clean = strtoupper(trim(preg_replace('/\s+/', ' ', (string) $cellval)));
                foreach ($this->template_columns as $expected) {
                    if ($clean === $expected) {
                        $tmp_map[$expected] = $colkey;
                        $found++;
                    }
                }
            }
            // minimal kolom kunci (NAMA, NOMOR BUKTI POTONG, NOMOR NOTA, JENIS) harus ketemu
            if (isset($tmp_map['NAMA']) && isset($tmp_map['NOMOR BUKTI POTONG']) && isset($tmp_map['NOMOR NOTA']) && isset($tmp_map['JENIS'])) {
                $header_row_no = $rowno;
                $col_map = $tmp_map;
                break;
            }
        }

        if ($header_row_no === null) {
            echo $this->_render_upload_error('Format template tidak dikenali. Pastikan kolom header (NAMA, NOMOR NOTA, NOMOR BUKTI POTONG, JENIS, dst) sesuai template.', $dfrom, $dto, $istatus);
            return;
        }

        /*----------  BACA BARIS DATA  ----------*/
        $uniqueJenis = array();
        $raw_rows = array();
        foreach ($rows as $rowno => $rowval) {
            if ($rowno <= $header_row_no) continue;

            $nama = trim((string) ($rowval[$col_map['NAMA']] ?? ''));
            $nomor_bukti = trim((string) ($rowval[$col_map['NOMOR BUKTI POTONG']] ?? ''));
            $tanggal_bukti = $this->_excel_cell_to_date($sheet, $col_map['TANGGAL BUKTI POTONG'] . $rowno);
            $nomor_nota = trim((string) ($rowval[$col_map['NOMOR NOTA']] ?? ''));
            $jenis = strtoupper(trim((string) ($rowval[$col_map['JENIS']] ?? '')));

            // baris kosong = akhir data
            if ($nama === '' && $nomor_bukti === '' && $nomor_nota === '') {
                continue;
            }
            if ($nomor_bukti === '' || $nomor_nota === '') {
                continue; // baris tidak lengkap, skip (tidak dianggap error fatal)
            }
            if ($jenis != '') {
                $uniqueJenis[] = $jenis;
            }
            if (date('Y-m-d', strtotime($tanggal_bukti)) > date('Y-m-d', strtotime('2026-07-31'))) {
                echo $this->_render_upload_error('Tanggal bukti potong tidak boleh lebih dari tanggal 31 Juli 2026', $dfrom, $dto, $istatus);
                return;
            }

            $raw_rows[] = array(
                'nama'              => $nama,
                'nomor_nota'        => $nomor_nota,
                'nomor_faktur'      => trim((string) ($rowval[$col_map['NOMOR FAKTUR']] ?? '')),
                'tanggal_faktur'    => $this->_excel_cell_to_date($sheet, $col_map['TANGGAL FAKTUR'] . $rowno),
                'nomor_bukti'       => $nomor_bukti,
                'jumlah_bukti'      => $this->_to_number($rowval[$col_map['JUMLAH BUKTI POTONG']] ?? 0),
                'tanggal_bukti'     => $tanggal_bukti,
                'jenis'             => strtoupper(trim((string) ($rowval[$col_map['JENIS']] ?? ''))),
                'nilai_potong'      => $this->_to_number($rowval[$col_map['NILAI POTONG']] ?? 0),
                'keterangan'        => trim((string) ($rowval[$col_map['KETERANGAN']] ?? '')),
            );
        }

        if (empty($raw_rows)) {
            echo $this->_render_upload_error('Tidak ada baris data yang terbaca dari file excel.', $dfrom, $dto, $istatus);
            return;
        }

        $uniquejenis = array_unique($uniqueJenis);
        if (count($uniquejenis) > 1) {
            echo $this->_render_upload_error('Jenis barang tidak boleh berbeda dalam satu file excel.', $dfrom, $dto, $istatus);
            return;
        }

        /*----------  GROUPING PER NOMOR BUKTI POTONG  ----------*/
        $groups = array();
        foreach ($raw_rows as $r) {
            $key = $r['nomor_bukti'];
            if (!isset($groups[$key])) {
                $groups[$key] = array(
                    'nama'          => $r['nama'],
                    'nomor_bukti'   => $r['nomor_bukti'],
                    'jumlah_bukti'  => $r['jumlah_bukti'],
                    'tanggal_bukti' => $r['tanggal_bukti'],
                    'jenis'         => $r['jenis'],
                    'items'         => array(),
                );
            }
            $groups[$key]['items'][] = $r;
        }

        /*----------  VALIDASI & LOOKUP KE DATABASE PER GROUP  ----------*/
        $preview = array();
        $batch_id = uniqid('alokasipph_', true);
        $server_batch = array(); // yang benar-benar dipakai saat simpan (id sudah divalidasi)

        $no = 1;
        foreach ($groups as $g) {
            $errors = array();

            $f_jenis_alokasi = ($g['jenis'] === 'JUAL' || $g['jenis'] === 'PENJUALAN') ? 't' : 'f';
            $i_type = ($f_jenis_alokasi == 't') ? '14' : '15';

            // cari supplier / customer berdasarkan NAMA
            $supcust = $this->mmaster->cari_supplier_customer_by_name($g['nama'], $f_jenis_alokasi);
            if (!$supcust) {
                $errors[] = "Supplier/Customer '{$g['nama']}' tidak ditemukan di master data.";
            }

            // cari bagian pembuat (id_bagian) sesuai jenis
            $ibagian = $this->mmaster->bagian($i_type);
            if ($ibagian->num_rows() == 0) {
                $errors[] = "Bagian (departemen) untuk jenis '{$g['jenis']}' tidak ditemukan / user tidak punya akses.";
            }

            $item_rows = array();
            $total_biaya_pph = 0;
            foreach ($g['items'] as $it) {
                $item_error = null;
                $notafound = null;
                if ($supcust) {
                    $notafound = $this->mmaster->cari_nota_by_document($it['nomor_nota'], $supcust->id, $f_jenis_alokasi);
                }

                if (!$notafound) {
                    $item_error = 'Nota/Faktur tidak ditemukan, sudah dialokasikan, atau belum lunas status dokumennya.';
                } else {
                    $selisih = round($notafound->v_biaya_pph_sistem) - round($it['nilai_potong']);
                    if (abs($selisih) > 1) {
                        // hanya warning, tidak menggagalkan baris - nilai excel yang dipakai (sumber resmi bukti potong)
                        $item_error = 'PERINGATAN: nilai potong excel (' . number_format($it['nilai_potong']) . ') berbeda dengan hitungan sistem (' . number_format($notafound->v_biaya_pph_sistem) . ').';
                    }
                }

                $v_biaya_pph = $it['nilai_potong'];
                $total_biaya_pph += $v_biaya_pph;

                $item_rows[] = array(
                    'nomor_nota'    => $it['nomor_nota'],
                    'nomor_faktur'  => $it['nomor_faktur'],
                    'tanggal_faktur' => $it['tanggal_faktur'],
                    'v_nota_netto'  => $notafound->v_nota_netto ?? null,
                    'v_nota_sisa'   => $notafound ? ($notafound->v_nota_sisa - $v_biaya_pph) : null,
                    'v_biaya_pph'   => $v_biaya_pph,
                    'keterangan'    => $it['keterangan'],
                    'error'         => $item_error,
                    // data server-trusted untuk proses simpan
                    '_id_nota'      => $notafound->id_nota ?? null,
                    '_e_table_name' => $notafound->e_table_name ?? null,
                );

                if ($item_error !== null && $notafound === null) {
                    $errors[] = "Nota '{$it['nomor_nota']}': " . $item_error;
                }
            }

            $v_bukti_potong = $g['jumlah_bukti'];
            $v_bayar = $total_biaya_pph;
            $v_sisa = $v_bukti_potong - $v_bayar;
            if ($v_sisa < 0) {
                $errors[] = 'Sisa bukti potong minus (jumlah bukti potong lebih kecil dari total nilai potong item).';
            }

            $has_error = count($errors) > 0;

            $preview[] = array(
                'no'                => $no,
                'nomor_bukti'       => $g['nomor_bukti'],
                'tanggal_bukti'     => $g['tanggal_bukti'],
                'nama'              => $g['nama'],
                'jenis'             => ($f_jenis_alokasi == 't') ? 'Penjualan' : 'Pembelian',
                'v_bukti_potong'    => $v_bukti_potong,
                'v_bayar'           => $v_bayar,
                'v_sisa'            => $v_sisa,
                'jml_item'          => count($item_rows),
                'errors'            => $errors,
                'has_error'         => $has_error,
                'items'             => $item_rows,
            );

            if (!$has_error) {
                $server_batch[] = array(
                    'i_bukti'               => $g['nomor_bukti'],
                    'd_bukti_potong'        => $g['tanggal_bukti'],
                    'f_jenis_alokasi'       => $f_jenis_alokasi,
                    'id_bagian'             => $ibagian->row()->id,
                    'id_supplier_customer'  => $supcust->id,
                    'e_table_name'          => $supcust->e_table_name,
                    'v_bukti_potong'        => $v_bukti_potong,
                    'v_bayar'               => $v_bayar,
                    'v_sisa'                => $v_sisa,
                    'e_remark'              => "Uploaded by " . $this->username . " on " . date('Y-m-d H:i:s'),
                    'items'                 => array_map(function ($it) {
                        return array(
                            'id_nota'       => $it['_id_nota'],
                            'e_table_name'  => $it['_e_table_name'],
                            'd_nota'        => $it['tanggal_faktur'],
                            'v_jumlah'      => $it['v_nota_netto'],
                            'v_biaya_pph'   => $it['v_biaya_pph'],
                            'v_sisa'        => $it['v_nota_sisa'],
                            'e_remark'      => $it['keterangan'],
                        );
                    }, $item_rows),
                );
            }

            $no++;
        }

        // simpan batch tervalidasi ke session untuk dipakai saat 'simpanbatch'
        $this->session->set_userdata('upload_alokasi_pph_' . $batch_id, $server_batch);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => 'Preview Upload ' . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'istatus'    => $istatus,
            'batch_id'   => $batch_id,
            'preview'    => $preview,
            'total_ok'   => count($server_batch),
            'total_error' => count($preview) - count($server_batch),
        );

        $this->Logger->write('Upload Template Excel ' . $this->global['title'] . ' (' . count($preview) . ' dokumen)');

        $this->load->view($this->global['folder'] . '/vformuploadpreview', $data);
    }

    /*----------  SIMPAN BATCH HASIL UPLOAD (SETELAH DIKONFIRMASI USER)  ----------*/

    public function simpanbatch()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $batch_id = $this->input->post('batch_id', TRUE);
        $session_key = 'upload_alokasi_pph_' . $batch_id;
        $batch = $this->session->userdata($session_key);

        if (empty($batch)) {
            echo json_encode(array('sukses' => false, 'pesan' => 'Data upload sudah kadaluarsa, silakan upload ulang.'));
            return;
        }

        $hasil = array();
        $this->db->trans_begin();

        foreach ($batch as $header) {
            // $d_alokasi = date('Y-m-d'); // tanggal simpan, sesuai ketentuan
            $d_bukti_potong = $header['d_bukti_potong'];
            $d_alokasi = $d_bukti_potong;

            $i_alokasi_id = $this->mmaster->runningnumber(
                date('ym', strtotime($d_alokasi)),
                date('Y', strtotime($d_alokasi)),
                $header['f_jenis_alokasi']
            );

            $cekkode = $this->mmaster->cek_kode($i_alokasi_id, $header['id_bagian']);
            if ($cekkode->num_rows() > 0) {
                $hasil[] = array('i_bukti' => $header['i_bukti'], 'sukses' => false, 'pesan' => 'Nomor dokumen ' . $i_alokasi_id . ' sudah ada, coba lagi.');
                continue;
            }

            $id = $this->mmaster->runningid();
            $this->mmaster->insertheader(
                $id,
                $i_alokasi_id,
                $d_alokasi,
                $d_bukti_potong,
                $header['f_jenis_alokasi'],
                $header['id_bagian'],
                $header['id_supplier_customer'],
                $header['e_table_name'],
                $header['i_bukti'],
                $header['v_bukti_potong'],
                $header['v_bayar'],
                $header['v_sisa'],
                $header['e_remark']
            );

            $no = 1;
            foreach ($header['items'] as $it) {
                if (empty($it['id_nota'])) continue;
                $this->mmaster->insertdetail(
                    $id,
                    $it['id_nota'],
                    $it['e_table_name'],
                    $it['d_nota'],
                    $it['v_jumlah'],
                    $it['v_biaya_pph'],
                    $it['v_sisa'],
                    $it['e_remark'],
                    $no
                );
                $no++;
            }

            $hasil[] = array('i_bukti' => $header['i_bukti'], 'sukses' => true, 'kode' => $i_alokasi_id, 'id' => $id);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode(array('sukses' => false, 'pesan' => 'Gagal menyimpan data, transaksi dibatalkan.', 'detail' => $hasil));
            return;
        }

        $this->db->trans_commit();
        $this->session->unset_userdata($session_key);
        $this->Logger->write('Simpan Batch Upload ' . $this->global['title'] . ' (' . count($hasil) . ' dokumen)');

        echo json_encode(array('sukses' => true, 'pesan' => count($hasil) . ' dokumen berhasil disimpan.', 'detail' => $hasil));
    }

    /*----------  HELPER  ----------*/

    private function _render_upload_error($pesan, $dfrom, $dto, $istatus)
    {
        // dikembalikan sebagai fragment kecil supaya bisa ditampilkan lewat swal di JS pemanggil
        return json_encode(array('sukses' => false, 'pesan' => $pesan));
    }

    private function _to_number($val)
    {
        if ($val === null || $val === '') return 0;
        $val = str_replace(array(',', ' '), '', (string) $val);
        return (float) $val;
    }

    private function _excel_cell_to_date(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet, $coordinate)
    {
        $cell = $sheet->getCell($coordinate);
        $value = $cell->getValue();
        if ($value === null || $value === '') return null;

        if (is_numeric($value) && ExcelDate::isDateTime($cell)) {
            return ExcelDate::excelToDateTimeObject($value)->format('Y-m-d');
        }

        $ts = strtotime((string) $value);
        return $ts ? date('Y-m-d', $ts) : null;
    }
}
/* End of file Cform.php */
