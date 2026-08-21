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
    public $i_menu = '2010506';
    public $I_KODE_GROUP_BARANG_JADI = 'GRB0003';

    protected $is_superadmin = false;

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

        if ($this->username == 'superadmin_erp') {
            $this->is_superadmin = true;
        }
    }


    public function index($offset = NULL)
    {

        $d_berlaku = $this->input->post('d_berlaku', TRUE);

        $f_active = 'f';
        if (@$this->input->post('f_active') != null && $this->input->post('f_active') == 'on') {
            $f_active = 't';
        }

        $i_supplier = $this->input->post('i_supplier', TRUE);
        if ($i_supplier == NULL || $i_supplier == "") {
            $i_supplier = $this->uri->segment(6);
            //var_dump($i_supplier);
            if ($i_supplier == NULL || $i_supplier == "") {
                $i_supplier = 'ALL';
            }
        }

        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['offset'] = $offset;
        $this->pagination->initialize($config);
        $data["links"] = $this->pagination->create_links();


        $d_berlaku = ($d_berlaku == 'undefined') ? date('d-m-Y') : $d_berlaku;

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'd_from'     => date('d-m-Y', strtotime($d_berlaku)),
            'i_supplier' => $i_supplier,
            'supplier' => $this->mmaster->getnamasupplier($i_supplier, $this->id_company)->result(),
            'f_active' => $f_active
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
    {
        // $d_berlaku = $this->uri->segment(4);
        $f_active = $this->uri->segment(4);
        $i_supplier = $this->uri->segment(5);
        echo $this->mmaster->data($d_berlaku = null, $i_supplier, $this->i_menu, $this->global['folder'], $f_active);
    }

    public function view2()
    {
        $d_berlaku     = $this->input->post('d_berlaku');
        $i_supplier    = $this->input->post('i_supplier');
        $f_active     = $this->input->post('f_active');

        $f_active = 'f';
        if (@$this->input->post('f_active') != null && $this->input->post('f_active') == 'on') {
            $f_active = 't';
        }

        if ($i_supplier == '') {
            $i_supplier =  $this->uri->segment(5);
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'd_from'     => $d_berlaku,
            'i_supplier' => $i_supplier,
            'supplier' => $this->mmaster->getnamasupplier($i_supplier, $this->id_company)->row(),
            'f_active' => $f_active

        );
        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function get_list_supplier()
    {
        $filter = [];
        $q = strtoupper($this->input->get('q'));
        $option = strtoupper($this->input->get('option'));
        $data = $this->mmaster->get_list_supplier($q, $this->id_company);

        if (strtoupper(@$option) == 'ALL') {
            $filter[] = array(
                'id'   => 'ALL',
                'text' => 'All Supplier',
            );
        }
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_supplier,
                'text' => "$key->e_supplier_name ($key->i_supplier)",
                'userdata' => $key
            );
        }
        echo json_encode($filter);
    }


    public function toggle_status()
    {
        $id = $this->input->post('id', TRUE);

        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->toggle_status($id);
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

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function supplier()
    {
        $filter     = [];
        $q = strtoupper($this->input->get('q'));
        $data = $this->mmaster->supplier($q, $this->id_company);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->i_supplier,
                'text' => "$key->i_supplier - $key->e_supplier_name",
                'ppn'  => $key->i_type_pajak
            );
        }
        echo json_encode($filter);
    }

    public function getkelompokbarang()
    {
        $i_supplier = $this->input->post('id');

        $query     = $this->mmaster->getkelompokbarang($i_supplier, $this->id_company);
        if ($query->num_rows() > 0) {
            $c   = "";
            $kelompokbarang = $query->result();
            foreach ($kelompokbarang as $row) {
                $c .= "<option value=" . $row->i_kode_kelompok . " >" . $row->e_nama_kelompok . "</option>";
            }
            $kop  =  "<option value=\"\">Pilih Kategori Barang" . $c . "</option>";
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

    public function get_product()
    {
        $filter = [];

        $q = $this->input->get('q');
        $i_supplier = $this->input->get('i_supplier');
        if (strval($i_supplier) == '') {
            $filter[] = array(
                'id'   => null,
                'text' => 'Supplier Tidak Boleh Kosong!',
            );
            echo json_encode($filter);
            return;
        }

        $i_type_code = $this->input->get('i_type_code');
        /** explode */
        $arr_i_type_code = explode(',', $i_type_code);
        $str_i_type_code = join("','", $arr_i_type_code);

        $i_kode_kelompok = $this->input->get('i_kode_kelompok');
        /** explode */
        $arr_i_kode_kelompok = explode(',', $i_kode_kelompok);
        $str_i_kode_kelompok = join("','", $arr_i_kode_kelompok);


        $query = $this->mmaster->get_product($q, $i_supplier, $str_i_type_code, $str_i_kode_kelompok);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as  $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_product_base . " - " . $row->e_product_basename . " [$row->e_color_name $row->e_size_name]",
                    'userdata' => $row
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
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

        $i_supplier     = $this->input->post('isupplier', true);
        $ikodekelompok = $this->input->post('ikodekelompok', true);
        $ikodejenis    = $this->input->post('ikodejenis', true);
        $imaterial     = $this->input->post('imaterial', true);


        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'isupplier'     => $i_supplier,
            'ikodekelompok' => $ikodekelompok,
            'ikodejenis'    => $ikodejenis,
            'imaterial'     => $imaterial,
            'datasup'       => $this->mmaster->getnamasupplier($i_supplier, $this->id_company)->row(),
            'proses'        => $this->mmaster->getinput($ikodekelompok, $ikodejenis, $i_supplier, $imaterial, $this->id_company),
            'satuan'        => $this->mmaster->getsatuan($this->id_company),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    public function satuan()
    {
        $filter = [];
        $q = strtoupper($this->input->get('q'));
        $data = $this->mmaster->getsatuan($q, $this->id_company);
        foreach ($data as $ikode) {
            $filter[] = array(
                'id'   => $ikode->i_satuan_code,
                'text' => $ikode->e_satuan_name,

            );
        }

        echo json_encode($filter);
    }

    public function getrumus()
    {
        $satuan_awal  = $this->input->post('satuan_awal');
        $satuan_akhir = $this->input->post('satuan_akhir');


        $query        = $this->mmaster->getrumus($satuan_awal, $satuan_akhir, $this->id_company);
        if ($query->num_rows() > 0) {
            $c   = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->i_rumus_konversi . " >" . $row->i_rumus_konversi . "</option>";
            }
            $kop  = "<option value=" . $row->i_rumus_konversi . " >" . $row->i_rumus_konversi . "</option>";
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

    public function getrumusfaktor()
    {
        $satuan_awal  = $this->input->post('satuan_awal');
        $satuan_akhir = $this->input->post('satuan_akhir');


        $query     = $this->mmaster->getrumus($satuan_awal, $satuan_akhir, $this->id_company);
        if ($query->num_rows() > 0) {
            $c   = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->i_rumus_konversi . " >" . $row->i_rumus_konversi . "</option>";
            }
            $kop  = "<option value=" . $row->n_angka_faktor_konversi . " >" . $row->n_angka_faktor_konversi . "</option>";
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

    public function simpan()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        //var_dump($_POST);
        $this->db->trans_begin();

        $arr_id = [];
        $i_supplier = $this->input->post('i_supplier', TRUE);
        $i_type_pajak = $this->input->post('i_type_pajak', TRUE);

        $items = $this->input->post('items');
        foreach ($items as $item) {
            $id_product_base = $item['id_product_base'];
            $v_price = $item['v_price'];
            $v_price = (float) str_replace(",", "", $v_price);

            $i_satuan_code = $item['i_satuan_code'];
            $n_order = $item['n_order'];

            $d_berlaku = $item['d_berlaku'];
            $d_berlaku = date('Y-m-d', strtotime($d_berlaku));

            $i_product_base_supplier = $item['i_product_base_supplier'];
            $f_ppn = 'f';
            if (strtolower($i_type_pajak) == 'i') {
                $f_ppn = 't';
            }

            $this->mmaster->insert($i_supplier, $id_product_base, $v_price, $i_satuan_code, $n_order, $i_product_base_supplier, $d_berlaku, $f_ppn);
            array_push($arr_id, $this->db->insert_id());
        }

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses'  => true,
                'kode'    => $i_supplier,
                'id'      => to_pg_array($arr_id)
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode Supplier : ' . $i_supplier);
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

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id,
            'data' => $this->mmaster->cek_data($id)->row(),
        );
        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function ubahtanggalberlaku()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id              = $this->input->post('id', TRUE);
        $i_supplier       = $this->input->post('i_supplier', TRUE);
        $kodebrg         = $this->input->post('kodebrg', TRUE);
        $harga           = str_replace(',', '', $this->input->post('harga', TRUE));
        $norder          = $this->input->post('norder', TRUE);
        $imaterialsupplier = $this->input->post('imaterialsupplier', TRUE);
        $isatuansupp     = $this->input->post('isatuansupp', TRUE);
        $hargakonversi   = $this->input->post('hargakonversi', TRUE);
        $hargakonversi   = str_replace(',', '', $hargakonversi);
        $fppn            = $this->input->post('fppn', TRUE);
        $d_berlaku        = $this->input->post('dberlaku', TRUE);
        $d_berlakusebelum = $this->input->post('dberlakusebelum', TRUE);
        $dakhirsebelum   = $this->input->post('dakhirsebelum', TRUE);
        $dfrom           = $this->input->post('dfrom', TRUE);


        $tmp   = explode('-', $d_berlaku);
        $day   = $tmp[0];
        $month = $tmp[1];
        $year  = $tmp[2];
        $yearmonth = $year . $month;
        $dateberlaku = $year . '-' . $month . '-' . $day;

        $tmp   = explode('-', $d_berlakusebelum);
        $day   = $tmp[0];
        $month = $tmp[1];
        $year  = $tmp[2];
        $dateberlakusebelum = $year . '-' . $month . '-' . $day;

        $this->db->trans_begin();
        $data =  $this->mmaster->update($id, $i_supplier, $kodebrg, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $dateberlaku, $fppn, $this->id_company);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Ubah Harga Bahan Baku dan Bahan Pembantu by Supplier ' . $kodebrg);
            echo json_encode($data);
        }
    }

    public function inserttanggalberlaku()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id              = $this->input->post('id', TRUE);
        $i_supplier       = $this->input->post('isupplier', TRUE);
        $kodebrg         = $this->input->post('kodebrg', TRUE);
        $harga           = str_replace(',', '', $this->input->post('harga', TRUE));
        $norder          = $this->input->post('norder', TRUE);
        $imaterialsupplier = $this->input->post('imaterialsupplier', TRUE);
        $isatuansupp     = $this->input->post('isatuansupp', TRUE);
        $hargakonversi   = $this->input->post('hargakonversi', TRUE);
        $hargakonversi   = str_replace(',', '', $hargakonversi);
        $fppn            = $this->input->post('fppn', TRUE);
        $d_berlaku        = $this->input->post('dberlaku', TRUE);
        $d_berlakusebelum = $this->input->post('dberlakusebelum', TRUE);
        $dakhirsebelum   = $this->input->post('dakhirsebelum', TRUE);
        $dfrom           = $this->input->post('dfrom', TRUE);


        $tmp   = explode('-', $d_berlaku);
        $day   = $tmp[0];
        $month = $tmp[1];
        $year  = $tmp[2];
        $yearmonth = $year . $month;
        $dateberlaku = $year . '-' . $month . '-' . $day;

        $tmp   = explode('-', $d_berlakusebelum);
        $day   = $tmp[0];
        $month = $tmp[1];
        $year  = $tmp[2];
        $dateberlakusebelum = $year . '-' . $month . '-' . $day;

        $this->db->trans_begin();
        $data =  $this->mmaster->updatetglakhir($id, $i_supplier, $kodebrg, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $fppn, $dateberlaku, $dateberlakusebelum, $this->id_company);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Ubah Harga Bahan Baku dan Bahan Pembantu by Supplier ' . $kodebrg);
            echo json_encode($data);
        }
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $n_order = $this->input->post('n_order', TRUE);
        $v_price = $this->input->post('v_price', TRUE);
        $v_price = (float) str_replace(",", "", $v_price);

        $i_product_base = $this->input->post('i_product_base', TRUE);
        $i_product_base_supplier = $this->input->post('i_product_base_supplier', TRUE);

        $d_akhir = $this->input->post('d_akhir', TRUE);
        $d_akhir = date('Y-m-d', strtotime($d_akhir));
        if ($d_akhir <= '1970-01-01') {
            $d_akhir = NULL;
        }

        $i_supplier = $this->input->post('i_supplier', TRUE);
        $d_berlaku = $this->input->post('d_berlaku', TRUE);
        $d_berlaku = date('Y-m-d', strtotime($d_berlaku));
        if ($d_berlaku <= '1970-01-01') {
            $d_berlaku = NULL;
        }

        $this->db->trans_begin();

        $this->mmaster->update($id, $n_order, $v_price, $i_product_base_supplier, $d_akhir, $i_supplier, $d_berlaku);

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses'  => true,
                'kode'    => $i_product_base,
                'id'      => $id
            );
            $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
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
            'data' => $this->mmaster->cek_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function approval()
    {
        $id = $this->uri->segment(4);
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'data'          => $this->mmaster->cek_data($id)->row(),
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
            echo json_encode(true);
        }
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
            echo json_encode(true);
        }
    }

    public function get_list_kategori()
    {
        $filter = [];

        $i_supplier = $this->input->get('i_supplier');
        $q = str_replace("'", "", $this->input->get('q'));

        if (strval($i_supplier) != '') {
            $data = $this->mmaster->get_list_kategori($i_supplier, $q);
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->i_kode_kelompok,
                    'text' => ucwords(strtolower($key->e_nama_kelompok)),
                    'userdata' => $key
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Supplier Tidak Boleh Kosong!',
            );
        }

        echo json_encode($filter);
    }

    public function get_list_sub_kategori()
    {
        $filter = [];
        $i_kode_kelompok = $this->input->get('i_kode_kelompok');
        $i_supplier = $this->input->get('i_supplier');
        $q = $this->input->get('q');

        if (strval($i_kode_kelompok) != '') {
            /** explode */
            $arr_i_kode_kelompok = explode(',', $i_kode_kelompok);
            $str_i_kode_kelompok = join("','", $arr_i_kode_kelompok);

            $data = $this->mmaster->get_list_sub_kategori($i_supplier, $str_i_kode_kelompok, $q);
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->i_type_code,
                    'text' => ucwords(strtolower($key->e_type_name)),
                    'userdata' => $key
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Kategori Tidak Boleh Kosong!',
            );
        }
        echo json_encode($filter);
    }

    /* referensi schedule cutting */

    public function getdataitem()
    {
        header("Content-Type: application/json", true);
        $i_supplier    = $this->input->post('idreff');
        $kategori    = $this->input->post('kategori');
        $subkategori    = $this->input->post('subkategori');
        // $ipengirim = $this->input->post('ipengirim');
        $jml = $this->mmaster->getinputnew($i_supplier, $kategori, $subkategori);
        $data = array(
            'jmlitem'    => $jml->num_rows(),
            'dataitem'   => $this->mmaster->getinputnew($i_supplier, $kategori, $subkategori)->result_array(),
        );
        echo json_encode($data);
    }

    public function check_harga()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approval Harga " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
        );

        $this->Logger->write('Membuka Form Approval ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist_harga', $data);
    }

    public function data_list_harga()
    {
        echo $this->mmaster->data_list_harga($this->global['folder']);
    }

    public function export_harga()
    {
        ini_set('memory_limit', -1);
        set_time_limit(300);

        /** Parameter */
        $f_active = $this->input->post('f_active');
        $i_supplier = $this->input->post('i_supplier');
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
            ->setCellValue("A2", "MASTER HARGA BELI PRODUK PER SUPPLIER")
            ->setCellValue("A3", "Periode Export : $date_now");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $query = $this->mmaster->data_export($i_supplier, $f_active);

        $header = [
            'No',
            'Supplier',
            'Kategori Barang',
            'Jenis Barang',
            'Kode Barang',
            'Nama Barang',
            'Warna',
            'Size',
            'Status Produksi',
            'Include PPN',
            'Min Order',
            'Harga Exclude',
            'Satuan Pembelian',
            'Kode product Supplier',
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

                if ($row->f_ppn == 't') {
                    $fppn = 'Ya';
                } else {
                    $fppn = 'Tidak';
                }

                $isi = [
                    $no,
                    $row->e_supplier_name,
                    $row->e_nama_kelompok,
                    $row->e_type_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->e_status_produksi,
                    $fppn,
                    $row->n_order,
                    $row->v_price,
                    $row->e_satuan_name,
                    $row->i_product_base_supplier,
                    $row->d_berlaku,
                    $row->d_akhir,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[7] . $x . ":" . $abjad[7] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            $spreadsheet->getActiveSheet()->getStyle($abjad[8] . $x . ":" . $abjad[8] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        } else {
            $ada_data = false;
        }

        $nama_file = "Master_Harga_Beli_Produk_Persupplier" . $i_supplier . '_' . $date_now . ".xlsx";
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
}

/* End of file Cform.php */
