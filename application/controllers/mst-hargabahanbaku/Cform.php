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
    public $i_menu = '2010501';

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
    }


    public function index($offset = NULL)
    {

        $dberlaku = $this->input->post('dberlaku', TRUE);
        // if (strlen($dberlaku) <= 0) {
        //     $dberlaku = $this->uri->segment(4);
        //     if (strlen($dberlaku) <= 0) {
        //         // var_dump($dberlaku);
        //         $dberlaku = date('d-m-Y');
        //     }
        // }

        $f_active = 'f';
        if (@$this->input->post('f_active') != null && $this->input->post('f_active') == 'on') {
            $f_active = 't';
        }

        $isupplier = $this->input->post('isupplier', TRUE);

        $e_supplier = "Semua Supplier";
        if ($isupplier == '' || $isupplier == NULL) {
            $isupplier = 'ALL';
        }

        if ($isupplier != "" && $isupplier != NULL && $isupplier != 'ALL') {
            $supplier = $this->db->query("SELECT i_supplier, concat(i_supplier, ' - ', e_supplier_name) as e_supplier_name FROM tr_supplier WHERE i_supplier = '$isupplier' AND id_company = $this->id_company")->row();
            $isupplier = $supplier->i_supplier;
            $e_supplier = $supplier->e_supplier_name;
        }

        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['offset'] = $offset;
        $this->pagination->initialize($config);
        $data["links"] = $this->pagination->create_links();
        $idcompany  = $this->session->userdata('id_company');

        $dberlaku = ($dberlaku == 'undefined') ? date('d-m-Y') : $dberlaku;

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dberlaku)),
            'isupplier' => $isupplier,
            'esupplier' => $e_supplier, // $this->mmaster->getnamasupplier($isupplier, $idcompany)->result(),
            'f_active' => $f_active
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
    {
        // $dberlaku = $this->uri->segment(4);
        $f_active = $this->uri->segment(4);
        $isupplier = $this->uri->segment(5);

        echo $this->mmaster->data($dberlaku = null, $isupplier, $this->i_menu, $this->global['folder'], $f_active);
    }

    /** VIEW2 UDAH GA DIPAKE LAGI YAAKK, PUSYINGG AKOOO :') */
    public function view2()
    {
        $dberlaku     = $this->input->post('dberlaku');
        $isupplier    = $this->input->post('isupplier');
        $idcompany    = $this->session->userdata('id_company');
        $f_active     = $this->input->post('f_active');

        // if($dberlaku == ''){
        //     $dberlaku = $this->uri->segment(4);
        // }

        $f_active = 'f';
        if (@$this->input->post('f_active') != null && $this->input->post('f_active') == 'on') {
            $f_active = 't';
        }

        $e_supplier = "Semua Supplier";
        if ($isupplier == '' || $isupplier == NULL) {
            $isupplier = 'ALL';
        }

        if ($isupplier != "" && $isupplier != NULL && $isupplier != 'ALL') {
            $supplier = $this->db->query("SELECT i_supplier, concat(i_supplier, ' - ', e_supplier_name) as e_supplier_name FROM tr_supplier WHERE i_supplier = '$isupplier' AND id_company = $this->id_company")->row();
            $isupplier = $supplier->i_supplier;
            $e_supplier = $supplier->e_supplier_name;
        }
        // if($isupplier == ''){
        //     $isupplier =  $this->uri->segment(5);
        // }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => $dberlaku,
            'isupplier' => $isupplier,
            'esupplier' => $e_supplier, // $this->mmaster->getnamasupplier($isupplier, $idcompany)->row(),
            'f_active' => $f_active
        );
        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function supplierlist()
    {
        $filter = [];
        $cari         = strtoupper($this->input->get('q'));
        $idcompany    = $this->session->userdata('id_company');

        $data = $this->mmaster->supplierlist($cari, $idcompany);
        $filter[] = array(
            'id'   => 'ALL',
            'text' => 'Semua Supplier',
        );
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->i_supplier,
                'text' => "$key->i_supplier - $key->e_supplier_name",
            );
        }
        echo json_encode($filter);
    }


    public function status()
    {
        $data = check_role($this->i_menu, 3);

        $id = $this->input->post('id', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        $str = explode('|', $id);
        $isupplier = $str[0];
        $imaterial = $str[1];
        $id        = $str[2];

        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($isupplier, $imaterial, $id);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                echo json_encode($data);
            }
        }
    }

    public function tambahold()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $group_supplier   = $this->session->userdata('group_supplier');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title']
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $format = $this->mmaster->getformat();
        if ($format->num_rows() < 1) {
            $no = 0;
        } else {
            $format = $format->row();
            $no  = substr($format->i_document, 8);
        }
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

        $this->load->view($this->global['folder'] . '/vformaddnew', $data);
    }

    public function supplier()
    {
        $filter     = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');

        $data = $this->mmaster->supplier($cari, $idcompany);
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
        $isupplier = $this->input->post('id');
        $idcompany = $this->session->userdata('id_company');
        $query     = $this->mmaster->getkelompokbarang($isupplier, $idcompany);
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

    public function getjenisbarang()
    {
        $ikodekelompok = $this->input->post('ikodekelompok');
        $idcompany     = $this->session->userdata('id_company');

        $query = $this->mmaster->getjenisbarang($ikodekelompok, $idcompany);
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->i_type_code . " >" . $row->e_type_name . "</option>";
            }
            $kop  = "<option value=\"AJB\"> -- Semua Jenis Barang -- " . $c . "</option>";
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

    public function getmaterial()
    {
        $cari = $this->input->get('q');
        $isupplier      = $this->input->get('isupplier');
        $isubkategori     = $this->input->get('isubkategori');
        $ikategori  = $this->input->get('ikategori');
        $idcompany      = $this->session->userdata('id_company');
        $filter = [];

        if (empty($isupplier)) {
            $isupplier = '';
        }
        if (empty($isubkategori)) {
            $isubkategori = '';
        }
        if (empty($ikategori)) {
            $ikategori = '';
        }

        $query = $this->mmaster->getmaterial($cari, $isupplier, $isubkategori, $ikategori, $idcompany);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as  $row) {
                $filter[] = array(
                    'id'   => $row->i_material,
                    'text' => $row->i_material . " - " . $row->e_material_name,
                    'satuancode' => $row->i_satuan_code,
                    'satuanname' => $row->e_satuan_name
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

    public function satuan()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));

        $data = $this->mmaster->getsatuan($cari, $this->id_company);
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
        $idcompany    = $this->session->userdata('id_company');

        $query        = $this->mmaster->getrumus($satuan_awal, $satuan_akhir, $idcompany);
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
        $idcompany    = $this->session->userdata('id_company');

        $query     = $this->mmaster->getrumus($satuan_awal, $satuan_akhir, $idcompany);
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

        $isupplier       = $this->input->post('isupplier', TRUE);
        $ikategori   = $this->input->post('kategori', TRUE);
        $isubkategori      = $this->input->post('subkategori', TRUE);
        $ppn            = $this->input->post('ppn', TRUE);
        $jml             = $this->input->post('jml', TRUE);

        //var_dump($_POST);
        if ($isupplier != '') {
            $this->db->trans_begin();
            $tampungId = [];
            for ($i = 1; $i <= $jml; $i++) {
                //if($this->input->post('cek'.$i)=='cek'){
                $barang            = $this->input->post('namabrg' . $i, TRUE);
                if ($ppn == 'Include') {
                    $fppn = 't';
                } else if ($ppn == 'Exclude') {
                    $fppn = 'f';
                }
                $isatuansupp        = $this->input->post('isatuansupplier' . $i, TRUE);
                $hargakonversi      = $this->input->post('hargakonversi' . $i, TRUE);
                $hargakonversi      = str_replace(',', '', $hargakonversi);

                $harga = $hargakonversi;

                $norder             = $this->input->post('norder' . $i, TRUE);
                $imaterialsupplier  = $this->input->post('imaterialsupplier' . $i, TRUE);
                if ($norder == '' || $norder == null) {
                    $norder = '0';
                }
                $dberlaku       = $this->input->post('dberlaku' . $i, TRUE);
                $dateberlaku    = date('Y-m-d', strtotime($dberlaku));

                /** validasi before insert */
                $is_valid = true;
                if ($isatuansupp == '') {
                    $is_valid = false;
                }

                if ($dberlaku == '' || $dberlaku == '1970-01-01') {
                    $is_valid = false;
                }

                if ((int) $harga <= 0) {
                    $is_valid = false;
                }

                if ($is_valid) {
                    $this->mmaster->insert($isupplier, $barang, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $dateberlaku, $fppn);
                    $id = $this->mmaster->getId($isupplier, $barang, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $dateberlaku)->row();
                    array_push($tampungId, $id->id);
                }
                //}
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
                    'kode'    => $isupplier,
                    'id'      => to_pg_array($tampungId)
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode Supplier : ' . $isupplier);
            }
            // $data = array(
            //     'sukses'    => true,
            //     'kode'      => $isupplier
            // );
        } else {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $kodebrg    = decrypt_url($this->uri->segment(6));
        $isupplier  = $this->uri->segment(5);
        $dberlaku   = $this->uri->segment(7);
        $suppfilter = $this->uri->segment(8);
        $dfrom      = $this->uri->segment(9);
        $idcompany  = $this->session->userdata('id_company');

        // var_dump($id);
        // die();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dberlaku'      => $dberlaku,
            'suppfilter'    => $suppfilter,
            'dfrom'         => $dfrom,
            'kodebrg'       => $kodebrg,
            'isupplier'     => $isupplier,
            'id'            => $id,
            'data'          => $this->mmaster->cek_data($isupplier, $kodebrg, $id, $idcompany)->row(),
            'satuan'        => $this->mmaster->getsatuan(null, $idcompany),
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
        $isupplier       = $this->input->post('isupplier', TRUE);
        $kodebrg         = $this->input->post('kodebrg', TRUE);
        $harga           = str_replace(',', '', $this->input->post('harga', TRUE));
        $norder          = $this->input->post('norder', TRUE);
        $imaterialsupplier = $this->input->post('imaterialsupplier', TRUE);
        $isatuansupp     = $this->input->post('isatuansupp', TRUE);
        $hargakonversi   = $this->input->post('hargakonversi', TRUE);
        $hargakonversi   = str_replace(',', '', $hargakonversi);
        $fppn            = $this->input->post('fppn', TRUE);
        $dberlaku        = $this->input->post('dberlaku', TRUE);
        $dberlakusebelum = $this->input->post('dberlakusebelum', TRUE);
        $dakhirsebelum   = $this->input->post('dakhirsebelum', TRUE);
        $dfrom           = $this->input->post('dfrom', TRUE);
        $idcompany       = $this->session->userdata('id_company');

        $tmp   = explode('-', $dberlaku);
        $day   = $tmp[0];
        $month = $tmp[1];
        $year  = $tmp[2];
        $yearmonth = $year . $month;
        $dateberlaku = $year . '-' . $month . '-' . $day;

        $tmp   = explode('-', $dberlakusebelum);
        $day   = $tmp[0];
        $month = $tmp[1];
        $year  = $tmp[2];
        $dateberlakusebelum = $year . '-' . $month . '-' . $day;

        $this->db->trans_begin();
        $data =  $this->mmaster->update($id, $isupplier, $kodebrg, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $dateberlaku, $fppn, $idcompany);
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
        $isupplier       = $this->input->post('isupplier', TRUE);
        $kodebrg         = $this->input->post('kodebrg', TRUE);
        $harga           = str_replace(',', '', $this->input->post('harga', TRUE));
        $norder          = $this->input->post('norder', TRUE);
        $imaterialsupplier = $this->input->post('imaterialsupplier', TRUE);
        $isatuansupp     = $this->input->post('isatuansupp', TRUE);
        $hargakonversi   = $this->input->post('hargakonversi', TRUE);
        $hargakonversi   = str_replace(',', '', $hargakonversi);
        $fppn            = $this->input->post('fppn', TRUE);
        $dberlaku        = $this->input->post('dberlaku', TRUE);
        $dberlakusebelum = $this->input->post('dberlakusebelum', TRUE);
        $dakhirsebelum   = $this->input->post('dakhirsebelum', TRUE);
        $dfrom           = $this->input->post('dfrom', TRUE);
        $idcompany       = $this->session->userdata('id_company');

        $tmp   = explode('-', $dberlaku);
        $day   = $tmp[0];
        $month = $tmp[1];
        $year  = $tmp[2];
        $yearmonth = $year . $month;
        $dateberlaku = $year . '-' . $month . '-' . $day;

        $tmp   = explode('-', $dberlakusebelum);
        $day   = $tmp[0];
        $month = $tmp[1];
        $year  = $tmp[2];
        $dateberlakusebelum = $year . '-' . $month . '-' . $day;

        $this->db->trans_begin();
        $data =  $this->mmaster->updatetglakhir($id, $isupplier, $kodebrg, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $fppn, $dateberlaku, $dateberlakusebelum, $idcompany);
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

        $id             = $this->input->post('id', TRUE);
        $isupplier         = $this->input->post('isupplier', TRUE);
        $kodebrg         = $this->input->post('kodebrg', TRUE);
        $harga             = replace_coma($this->input->post('harga', TRUE));
        $norder         = $this->input->post('norder', TRUE);
        $imaterialsupplier = $this->input->post('imaterialsupplier', TRUE);
        $isatuansupp    = $this->input->post('isatuansupplier', TRUE);
        $hargakonversi  = $this->input->post('hargakonversi', TRUE);
        $hargakonversi  = str_replace(',', '', $hargakonversi);
        $konversiharga  = $this->input->post('konversiharga', TRUE);
        $konversiharga  = str_replace(',', '', $konversiharga);
        $angkafaktor    = $this->input->post('angkafaktor', TRUE);
        $fppn            = $this->input->post('ippn', TRUE);
        if ($fppn == 1) {
            $fppn = 't';
        } else if ($fppn == 0) {
            $fppn = 'f';
        }
        $dberlaku       = $this->input->post('dberlaku', TRUE);
        if ($dberlaku) {
            $tmp   = explode('-', $dberlaku);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $dateberlaku = $year . '-' . $month . '-' . $day;
        }
        $dberlakusebelum = $this->input->post('dberlakusebelum', TRUE);
        if ($dberlakusebelum) {
            $tmp   = explode('-', $dberlaku);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $dateberlakusebelum = $year . '-' . $month . '-' . $day;
        }
        $idcompany       = $this->session->userdata('id_company');

        /** validasi backend */
        $is_valid = true;
        if ($isatuansupp == '') {
            $is_valid = false;
        }

        if ((int) $hargakonversi <= 0) {
            $is_valid = false;
        }

        if ($isupplier != '' && $harga != '' && $is_valid) {
            $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $kodebrg);

            if ($dateberlaku == $dateberlakusebelum) {
                $this->mmaster->update($id, $isupplier, $kodebrg, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $dateberlaku, $fppn, $idcompany);
            } else {
                $this->mmaster->insert($isupplier, $kodebrg, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $dateberlaku, $fppn);
                $this->mmaster->updatetglakhir($id, $isupplier, $kodebrg, $dateberlakusebelum, $dateberlaku, $idcompany);
            }
            $data = array(
                'sukses'    => true,
                'kode'      => $kodebrg
            );
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function view()
    {

        $id         = $this->uri->segment(4);
        $kodebrg    = decrypt_url($this->uri->segment(6));
        $isupplier  = $this->uri->segment(5);
        $dberlaku   = $this->uri->segment(7);
        $suppfilter = $this->uri->segment(8);
        $dfrom      = $this->uri->segment(9);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dberlaku'      => $dberlaku,
            'suppfilter'    => $suppfilter,
            'dfrom'         => $dfrom,
            'kodebrg'       => $kodebrg,
            'isupplier'     => $isupplier,
            'id'            => $id,
            'data'          => $this->mmaster->cek_data($isupplier, $kodebrg, $id, $idcompany)->row(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function approval()
    {

        $id         = $this->uri->segment(4);
        $kodebrg    = decrypt_url($this->uri->segment(6));
        $isupplier  = $this->uri->segment(5);
        $dberlaku   = $this->uri->segment(7);
        $suppfilter = $this->uri->segment(8);
        $dfrom      = $this->uri->segment(9);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dberlaku'      => $dberlaku,
            'suppfilter'    => $suppfilter,
            'dfrom'         => $dfrom,
            'kodebrg'       => $kodebrg,
            'isupplier'     => $isupplier,
            'id'            => $id,
            'data'          => $this->mmaster->cek_data($isupplier, $kodebrg, $id, $idcompany)->row(),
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

    public function kategori()
    {
        $filter = [];
        $data = $this->mmaster->getkategori($this->input->get('isupplier'), str_replace("'", "", $this->input->get('q')));
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_kode_kelompok,
                'text' => ucwords(strtolower($key->e_nama_kelompok)),
            );
        }
        echo json_encode($filter);
    }

    public function subkategori()
    {
        $filter = [];
        if ($this->input->get('ikategori') != '') {
            $data = $this->mmaster->getsubkategori($this->input->get('ikategori'), str_replace("'", "", $this->input->get('q')));
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->i_type_code,
                    'text' => ucwords(strtolower($key->e_type_name)),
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
        $isupplier    = $this->input->post('idreff');
        $kategori    = $this->input->post('kategori');
        $subkategori    = $this->input->post('subkategori');
        // $ipengirim = $this->input->post('ipengirim');
        $jml = $this->mmaster->getinputnew($isupplier, $kategori, $subkategori);
        $data = array(
            'jmlitem'    => $jml->num_rows(),
            'dataitem'   => $this->mmaster->getinputnew($isupplier, $kategori, $subkategori)->result_array(),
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
        $isupplier = $this->input->post('isupplier');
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
            ->setCellValue("A2", "MASTER HARGA MATERIAL & SPAREPART PER SUPPLIER")
            ->setCellValue("A3", "Periode Export : $date_now");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $query = $this->mmaster->data_export($isupplier, $f_active);

        $header = [
            'No',
            'Supplier',
            'Kategori Barang',
            'Jenis Barang',
            'Kode Barang',
            'Nama Barang',
            'Include PPN',
            'Min Order',
            'Harga Exclude',
            'Satuan Pembelian',
            'Kode Material Supplier',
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
                    $row->i_material,
                    $row->e_material_name,
                    $fppn,
                    $row->n_order,
                    $row->v_price,
                    $row->e_satuan_name,
                    $row->i_material_supplier,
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

        $nama_file = "Master_Harga_Material_Persupplier_" . $isupplier . '_' . $date_now . ".xlsx";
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

    public function export()
    {
        $cabang = $this->db->get_where('public.company', ['id' => $this->id_company])->row()->name;

        /** Style And Create New Spreedsheet */
        $spreadsheet = new Spreadsheet();
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'size' => 16
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'italic' => false,
                    'size' => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name' => 'Arial',
                    'bold' => false,
                    'italic' => false,
                    'size' => 11
                ],
                'borders' => [
                    'top' => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]
        );

        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'italic' => false,
                    'size' => 11,
                ],
                'borders' => [
                    'top' => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        /** Start Sheet */
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->setShowGridlines(false);
        $sheet = $spreadsheet->getActiveSheet();

        $abjad = range('A', 'Z');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", $cabang)
            ->setCellValue("A2", "Template Harga Material & Sparepart Per Supplier")
            ->setCellValue("A3", "");

        $h1 = 1;
        $h2 = 2;
        $h3 = 3;
        $h4 = 4;
        $h5 = 5;
        $h6 = 6;
        $h7 = 7;

        $header = [
            'No',
            'Kode Supplier',
            'Supplier',
            'Kode Barang',
            'Barang',
            'Satuan',
            'Harga Barang',
            'Minimal Order',
            'Tanggal Berlaku',
            'Kode Material Supplier'
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h3", "Keterangan: Baris berwarna KUNING adalah contoh pengisian, Lanjukan Pengisian Data Dibaris Kedua dst.");
        $sheet->mergeCells("A$h3:" . $abjad[count($header) - 1] . $h3);
        $sheet->getStyle("A$h3")->getFont()->setItalic(true);
        $sheet->getStyle("A$h3")->getFont()->setSize(9);

        $sheet->setCellValue("A$h4", "Informasi: Kolom Kode Supplier Dan Kode Barang diwajibkan copy paste dari sheet Supplier & Barang yang tersedia.");
        $sheet->mergeCells("A$h4:" . $abjad[count($header) - 1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(9);

        $sheet->setCellValue("A$h5", "Ketentuan : Format tanggal berlaku diwajibkan dd-mm-yyyy (Contoh : 17-08-1945).");
        $sheet->mergeCells("A$h5:" . $abjad[count($header) - 1] . $h5);
        $sheet->getStyle("A$h5")->getFont()->setItalic(true);
        $sheet->getStyle("A$h5")->getFont()->setSize(9);

        /* STYLE HEADER */
        $sheet->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->duplicateStyle($sharedStyle3, $abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7);
        $sheet->getStyle($abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FF92D050');

        /* SET HEADER */
        for ($i = 0; $i < count($header); $i++) {
            $sheet->setCellValue($abjad[$i] . $h7, $header[$i]);
        }
        $sheet->mergeCells($abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h1);
        $sheet->mergeCells($abjad[0] . $h2 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->setTitle('Template');

        /* SET WIDTH */
        $widths = [5, 15, 25, 15, 25, 15, 15, 15, 15, 20];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /** LIST DATA VALIDATION ROLE */
        $satuan = $this->mmaster->getsatuan($cari = '', $this->id_company);
        $listSatuan = [];
        foreach ($satuan as $r) {
            $listSatuan[] = $r->i_satuan_code . ' ~ ' . str_replace(',', ' ', $r->e_satuan_name);
        }
        /** LIST DATA VALIDATION ROLE */

        /* CONTOH */
        $x = 8;
        $y = 500; // BATAS BARIS YANG DI SIAPKAN UNTUK DI ISI USER

        $contoh = [
            1,
            'MJ001',
            'Anugerah Abadi Guna, PT',
            'KIC0363',
            'KAIN PE SOFT COKELAT SEDANG 63',
            'RL ~ ROLL',
            'Rp 51,090',
            '5',
            '17-08-1945',
            'KAINPE'
        ];

        foreach ($contoh as $i => $val) {
            $sheet->setCellValue($abjad[$i] . $x, $val);
        }

        /* STYLE ISI */
        $sheet->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);

        /** CONTOH WARNA KUNING */
        $sheet->getStyle($abjad[0] . $x . ":" . $abjad[count($header) - 1] . $x)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        /** FORMAT DI UBAH TEXT */
        $sheet->getStyle($abjad[1] . $x . ":" . $abjad[count($header) - 1] . $y)
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

        $format_rp = 'Rp #,##0';
        $sheet->getStyle("$abjad[6]$x:$abjad[6]$y")
            ->getNumberFormat()->setFormatCode($format_rp);

        /** DATA VALIDATION KOLOM JENIS ROLE */
        $formulaSatuan = '"' . implode(',', $listSatuan) . '"';

        $validation = $sheet->getCell("$abjad[5]$x")->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Input Salah');
        $validation->setError('Harus pilih dari daftar.');
        $validation->setPromptTitle('Pilih Role');
        $validation->setPrompt('Silakan pilih dari dropdown.');
        $validation->setFormula1($formulaSatuan);

        for ($i = $x; $i <= $y; $i++) {
            $sheet->getCell("$abjad[5]$i")->setDataValidation(clone $validation);
        }
        /** DATA VALIDATION KOLOM JENIS ROLE */

        /* HIDE TANGGAL BERLAKU */
        $spreadsheet->getActiveSheet()->getColumnDimension('I')->setVisible(false);

        /** SHEET 1 SUPPLIER */
        $sheetSupplier = $spreadsheet->createSheet();
        $sheetSupplier->setTitle('Supplier');

        /* TITLE */
        $sheetSupplier->setCellValue('A1', 'DAFTAR SUPPLIER');
        $sheetSupplier->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetSupplier->setCellValue('A3', 'KODE SUPPLIER');
        $sheetSupplier->setCellValue('B3', 'SUPPLIER');

        /* QUERY */
        $supplier = $this->mmaster->supplier($cari = '', $this->id_company);

        /* DATA */
        $rowSupplier = 4;
        foreach ($supplier->result() as $r) {
            $sheetSupplier->setCellValueExplicit(
                "A$rowSupplier",
                $r->i_supplier,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $sheetSupplier->setCellValueExplicit(
                "B$rowSupplier",
                $r->e_supplier_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowSupplier++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowSupplier > 4) {

            $sheetSupplier->duplicateStyle(
                $sharedStyle2,
                "A3:B" . ($rowSupplier - 1)
            );

            $sheetSupplier->getStyle("A4:B" . ($rowSupplier - 1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetSupplier->getStyle('A3:B3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetSupplier->getStyle('A3:B3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetSupplier->getColumnDimension('A')->setWidth(15);
        $sheetSupplier->getColumnDimension('B')->setWidth(25);

        /** KUNCI */
        $protection = $sheetSupplier->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 1 SUPPLIER */

        /** SHEET 2 MATERIAL */
        $sheetMaterial = $spreadsheet->createSheet();
        $sheetMaterial->setTitle('Material');

        /* TITLE */
        $sheetMaterial->setCellValue('A1', 'DAFTAR MATERIAL');
        $sheetMaterial->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetMaterial->setCellValue('A3', 'KODE MATERIAL');
        $sheetMaterial->setCellValue('B3', 'NAMA MATERIAL');
        $sheetMaterial->setCellValue('C3', 'SATUAN');

        /* QUERY */
        $material = $this->mmaster->listMaterial($this->id_company);

        /* DATA */
        $rowMaterial = 4;
        foreach ($material->result() as $r) {
            $sheetMaterial->setCellValueExplicit(
                "A$rowMaterial",
                $r->i_material,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $sheetMaterial->setCellValueExplicit(
                "B$rowMaterial",
                $r->e_material_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $sheetMaterial->setCellValueExplicit(
                "C$rowMaterial",
                $r->i_satuan_code . ' ~ ' . $r->e_satuan_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowMaterial++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowMaterial > 4) {

            $sheetMaterial->duplicateStyle(
                $sharedStyle2,
                "A3:C" . ($rowMaterial - 1)
            );

            $sheetMaterial->getStyle("A4:C" . ($rowMaterial - 1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetMaterial->getStyle('A3:C3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetMaterial->getStyle('A3:C3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetMaterial->getColumnDimension('A')->setWidth(15);
        $sheetMaterial->getColumnDimension('B')->setWidth(35);
        $sheetMaterial->getColumnDimension('C')->setWidth(15);

        /** KUNCI */
        $protection = $sheetMaterial->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 2 MATERIAL */

        /** SHEET 3 SATUAN */
        $sheetSatuan = $spreadsheet->createSheet();
        $sheetSatuan->setTitle('Satuan');

        /* TITLE */
        $sheetSatuan->setCellValue('A1', 'DAFTAR SATUAN');
        $sheetSatuan->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetSatuan->setCellValue('A3', 'SATUAN');

        /* DATA */
        $rowSatuan = 4;
        foreach ($satuan as $r) {
            $sheetSatuan->setCellValueExplicit(
                "A$rowSatuan",
                $r->i_satuan_code . ' ~ ' . str_replace(',', ' ', $r->e_satuan_name),
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowSatuan++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowSatuan > 4) {

            $sheetSatuan->duplicateStyle(
                $sharedStyle2,
                "A3:A" . ($rowSatuan - 1)
            );

            $sheetSatuan->getStyle("A4:A" . ($rowSatuan - 1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetSatuan->getStyle('A3:A3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetSatuan->getStyle('A3:A3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetSatuan->getColumnDimension('A')->setWidth(20);

        /** KUNCI */
        $protection = $sheetSatuan->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 3 SATUAN */

        $spreadsheet->setActiveSheetIndex(0);

        $nama_file = "Template_HargaMaterialPerSupplier.xls";

        $writer = new Xlsx($spreadsheet);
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
        $duplicate_excel = [];

        for ($row = 9; $row <= $highestRow; $row++) {

            $f_valid = 't';
            $keterangan = '';

            $i_supplier            = trim($sheet->getCell("B$row")->getValue());
            $e_supplier            = trim($sheet->getCell("C$row")->getValue());
            $i_material            = trim($sheet->getCell("D$row")->getValue());
            $e_material            = trim($sheet->getCell("E$row")->getValue());
            $satuan                = trim($sheet->getCell("F$row")->getValue());
            $v_price               = trim($sheet->getCell("G$row")->getValue());
            $min_order             = trim($sheet->getCell("H$row")->getValue());
            $d_berlaku_ori         = /* trim($sheet->getCell("I$row")->getValue()) */ '';
            $imaterialsupplier     = trim($sheet->getCell("J$row")->getValue());

            if ($i_supplier == '' && $i_material == '' && $satuan == '' && $d_berlaku_ori == '') continue;


            /** VALIDASI SUPPLIER */
            $err_supplier = 'f';
            if ($i_supplier != '') {

                $check = $this->db->query("
                    select 1
                    from tr_supplier
                    where i_supplier = ?
                    and id_company = ?
                ", [$i_supplier, $this->id_company]);

                if ($check->num_rows() <= 0) {
                    $f_valid = 'f';
                    $err_supplier = 't';
                    $keterangan .= '- Kode Supplier Tidak Terdaftar<br>';
                }
            } else {
                $f_valid = 'f';
                $err_supplier = 't';
                $keterangan .= '- Kode Supplier Tidak Ditemukan<br>';
            }

            /** VALIDASI MATERIAL */
            $err_material = 'f';
            if ($i_material != '') {

                // CEK ADA MATERIAL NYA ADA ATAU ENGGAK DI DATABASE
                $cekMaterial = $this->db->query("
                    select 1
                    from tr_material
                    where i_material = ?
                    and id_company = ?
                ", [$i_material, $this->id_company]);

                if ($cekMaterial->num_rows() <= 0) {
                    $f_valid = 'f';
                    $err_material = 't';
                    $keterangan .= '- Kode Barang/Material Tidak Terdaftar<br>';
                }
            } else {
                $f_valid = 'f';
                $err_material = 't';
                $keterangan .= '- Kode Barang/Material Tidak Ditemukan<br>';
            }

            /** VALIDASI SATUAN */
            $err_satuan = 'f';
            $i_satuan = '';
            if ($satuan != '') {

                $satuans = explode(' ~ ', $satuan);
                $i_satuan = trim($satuans[0] ?? '');

                // CEK ADA SATUAN NYA ATAU ENGGAK DI DATABASE
                $cekSatuan = $this->db->query("
                    select 1
                    from tr_satuan
                    where i_satuan_code = ?
                    and id_company = ?
                ", [$i_satuan, $this->id_company]);

                if ($cekSatuan->num_rows() <= 0) {
                    $f_valid = 'f';
                    $err_satuan = 't';
                    $keterangan .= '- Satuan Tidak Terdaftar<br>';
                }
            } else {
                $f_valid = 'f';
                $err_satuan = 't';
                $keterangan .= '- Satuan Tidak Ditemukan<br>';
            }

            /** VALIDASI TGL BERLAKU */
            /*$err_tgl = 'f';
            $d_berlaku = $d_berlaku_ori;

            // CEK TANGGAL BERLAKU ADA ATAU TIDAK
            if ($d_berlaku_ori == '') {
                $f_valid = 'f';
                $err_tgl = 't';
                $keterangan .= '- Tanggal Berlaku Tidak Ditemukan<br>';

                // JIKA ADA
            } else {
                // CEK APAKAH FORMATNYA SUDAH SESUAI
                $dberlaku = DateTime::createFromFormat('d-m-Y', $d_berlaku_ori);
                if ($dberlaku && $dberlaku->format('d-m-Y') === $d_berlaku_ori) {
                    $d_berlaku = $dberlaku->format('Y-m-d');
                } else {
                    $f_valid = 'f';
                    $err_tgl = 't';
                    $keterangan .= '- Format Tanggal Berlaku Tidak Sesuai<br>';
                }
            }*/

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $err_duplikatexcel = 'f';
            $key = $i_supplier . '|' . $i_material . '|' . $i_satuan/* . '|' . $d_berlaku*/;
            if (isset($duplicate_excel[$key])) {
                $f_valid = 'f';
                $err_duplikatexcel = 't';
                $keterangan .= '- Data Duplikat<br>';
            } else {
                $duplicate_excel[$key] = true;
            }


            /* JIKA LOLOS SEMUA VALIDASI, TERAKHIR CEK DUPLIKAT DI DATABASE */
            $err_duplikatsistem = 'f';
            if ($f_valid == 't') {
                $cekDuplikat = $this->db->query("
                    select 1
                    from tr_supplier_materialprice
                    where i_supplier = ?
                    and i_material = ?
                    and i_satuan_konversi = ?
                    and d_berlaku = ?
                    and id_company = ?
                ", [
                    $i_supplier,
                    $i_material,
                    $i_satuan,
                    date('Y-m-d'),
                    $this->id_company
                ]);

                if ($cekDuplikat->num_rows() > 0) {
                    $f_valid = 'f';
                    $err_duplikatsistem = 't';
                    $keterangan .= '- Data Sudah Terdaftar Didalam Sistem<br>';
                }
            }

            if ($keterangan == '') {
                $keterangan = 'Valid';
            }

            /* ================= SIMPAN KE ARRAY ================= */

            $data[] = [
                'row'               => $row,
                'i_supplier'        => $i_supplier,
                'e_supplier'        => $e_supplier,
                'i_material'        => $i_material,
                'e_material'        => $e_material,
                'i_satuan'          => $i_satuan,
                'satuan'            => $satuan,
                'v_price'           => $v_price != '' ? $v_price : 0,
                'min_order'         => $min_order,
                'd_berlaku'         => /*$d_berlaku,*/ '',
                'd_berlaku_ori'     => /*$d_berlaku_ori,*/ date('d-m-Y'),
                'imaterialsupplier' => $imaterialsupplier,
                'f_valid'           => $f_valid,
                'keterangan'        => $keterangan,

                'err_supplier'      => $err_supplier,
                'err_material'      => $err_material,
                'err_satuan'        => $err_satuan,
                'err_tgl'           => /*$err_tgl*/ '',
                'err_duplikatexcel' => $err_duplikatexcel,
                'err_duplikatsistem' => $err_duplikatsistem,
            ];
        }

        $viewdata = [
            'folder'        => $this->global['folder'],
            'title'         => 'Review Import',
            'title_list'    => 'List ' . $this->global['title'],
            'rows'          => $data
        ];

        if (file_exists($uploadFile)) {
            unlink($uploadFile);
        }

        echo $this->load->view(
            $this->global['folder'] . '/vformreviewexport',
            $viewdata,
            true
        );
    }

    public function actUpload()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $f_valid            = $this->input->post('f_valid');
        $i_supplier         = $this->input->post('i_supplier');
        $i_material         = $this->input->post('i_material');
        $v_price            = $this->input->post('v_price');
        $i_satuan           = $this->input->post('i_satuan');
        $n_order            = $this->input->post('min_order');
        $d_berlaku          = $this->input->post('d_berlaku');
        $imaterialsupplier  = $this->input->post('imaterialsupplier');

        if (!in_array('t', $f_valid)) {
            echo json_encode([
                'sukses' => false,
                'message' => 'Tidak ada data valid yang dapat disimpan.'
            ]);
            return;
        }

        $this->db->trans_begin();

        foreach ($i_supplier as $i => $supplier) {

            if ($f_valid[$i] != 't') continue;

            $n_order = $n_order[$i];
            $n_order = ($n_order == '') ? '0' : $n_order;

            $insert = [
                'i_supplier'        => $supplier,
                'i_material'        => $i_material[$i],
                'v_price'           => $v_price[$i],
                'i_satuan_konversi' => $i_satuan[$i],
                'v_harga_konversi'  => $v_price[$i],
                'n_order'           => $n_order,
                'd_berlaku'         => /*$d_berlaku[$i],*/ date('Y-m-d'),
                'i_material_supplier' => $imaterialsupplier[$i],
                'i_status'          => '2', // DEFAULT WAIT APPROVE
                'id_company'        => $this->id_company
            ];
            $this->db->insert('tr_supplier_materialprice', $insert);
        }

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Material Per Supplier Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Upload Data ' . $this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Material Per Supplier Berhasil Disimpan.'
            );
        }

        echo json_encode($data);
    }
}

/* End of file Cform.php */
