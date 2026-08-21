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
    public $i_menu = '2010503';

    public $COMPANY_JASA = 'jasa';

    public $data_harga_kode = null;
    public $data_jenis_barang_keluar = null;
    public $data_product = null;
    public $data_satuan = null;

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
        if ($this->data_harga_kode == null) {
            $result = [];
            $query = $this->mmaster->get_data_harga_kode();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_harga))])) {
                    $result[trim(strtoupper($row->i_harga))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_harga_kode = $result;
            }
        }

        if ($this->data_jenis_barang_keluar == null) {
            $result = [];
            $query = $this->mmaster->get_data_jenis_barang_keluar();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->e_jenis_name))])) {
                    $result[trim(strtoupper($row->e_jenis_name))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_jenis_barang_keluar = $result;
            }
        }

        if ($this->data_satuan == null) {
            $result = [];
            $query = $this->mmaster->get_data_satuan();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->e_satuan_name))])) {
                    $result[trim(strtoupper($row->e_satuan_name))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_satuan = $result;
            }
        }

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
    }


    public function index($offset = NULL)
    {

        $dberlaku = $this->input->post('dberlaku', TRUE);
        // if ($dberlaku == '') {
        //     $dberlaku = $this->uri->segment(4);
        //     if ($dberlaku == '') {
        //         $dberlaku = date('d-m-Y');
        //     }
        // }

        $f_active = 'f';
        if (@$this->input->post('f_active') != null && $this->input->post('f_active') == 'on') {
            $f_active = 't';
        }

        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['offset'] = $offset;
        $this->pagination->initialize($config);
        $data["links"] = $this->pagination->create_links();
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dberlaku)),
            'f_active' => $f_active
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
    {
        $f_active = $this->uri->segment(4);
        echo $this->mmaster->data($dberlaku = null, $this->i_menu, $this->global['folder'], $f_active);
    }

    public function view2()
    {
        $dberlaku     = $this->input->post('dberlaku');
        $idcompany    = $this->session->userdata('id_company');

        // if ($dberlaku == '') {
        //     $dberlaku = $this->uri->segment(4);
        // }

        $f_active = 'f';
        if (@$this->input->post('f_active') != null && $this->input->post('f_active') == 'on') {
            $f_active = 't';
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => $dberlaku,
            'f_active' => $f_active

        );
        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);

        $id = $this->input->post('id', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        $str = explode('|', $id);
        $id        = $str[0];
        $iproduct  = $str[1];

        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id, $iproduct);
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
        $group_supplier   = $this->session->userdata('group_supplier');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title']
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function kategoribarang()
    {
        $filter     = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');

        $data = $this->mmaster->kategoribarang($cari, $idcompany);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->id . '|' . $key->i_kode_kelompok,
                'text' => $key->e_nama_kelompok,
            );
        }
        echo json_encode($filter);
    }

    public function getjenisbarang()
    {
        $kodekelompok   = explode('|', $this->input->post('ikodekelompok'));
        $idkodekelompok = $kodekelompok[0];
        $ikodekelompok  = $kodekelompok[1];
        $idcompany      = $this->session->userdata('id_company');

        $query = $this->mmaster->getjenisbarang($ikodekelompok, $idcompany);
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->id . " >" . $row->e_type_name . "</option>";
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

    public function getproduct()
    {
        $ikodejenis     = $this->input->post('ikodejenis');
        $kodekelompok   = explode('|', $this->input->post('ikodekelompok'));
        $idkodekelompok  = $kodekelompok[0];
        $ikodekelompok = $kodekelompok[1];
        $idcompany      = $this->session->userdata('id_company');

        $query = $this->mmaster->getproduct($ikodejenis, $idkodekelompok, $idcompany);
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->id_product . " >" . $row->i_product_base . " - " . $row->e_product_basename . " - " . $row->e_color_name . "</option>";
            }
            $kop  = "<option value=\"BRG\"> -- Semua Barang -- " . $c . "</option>";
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

    public function proses()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ikodekelompok = $this->input->post('ikodekelompok', true);
        $ikodejenis    = $this->input->post('ikodejenis', true);
        $iproduct      = $this->input->post('iproduct', true);
        $idcompany     = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'ikodekelompok' => $ikodekelompok,
            'ikodejenis'    => $ikodejenis,
            'iproduct'      => $iproduct,
            'proses'        => $this->mmaster->getinput($ikodekelompok, $ikodejenis, $iproduct, $idcompany),
            'kodeharga'     => $this->mmaster->getkodeharga($idcompany),
            'grade'         => $this->db->get_where('tr_jenis_barang_keluar', ['id <> ' => '2']),
            'satuan'        => $this->db->get_where('tr_satuan', ['id_company' => $idcompany, 'f_status' => 't']),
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

        $ikodekelompok   = $this->input->post('ikodekelompok', TRUE);
        $ikodejenis      = $this->input->post('ikodejenis', TRUE);
        $jml             = $this->input->post('jml', TRUE);

        $ikodebrg = '';
        if ($ikodekelompok != '') {
            for ($i = 1; $i <= $jml; $i++) {
                if ($this->input->post('cek' . $i) == 'cek') {
                    $kodebrg                = $this->input->post('kodebrg' . $i, TRUE);
                    $ikodebrg               = $this->input->post('ikodebrg' . $i, TRUE);
                    $ekodebrg               = $this->input->post('namabrg' . $i, TRUE);
                    $id_jenis_barang_keluar = $this->input->post('id_jenis_barang_keluar' . $i, TRUE);
                    $id_satuan              = $this->input->post('id_satuan' . $i, TRUE);
                    $harga                  = $this->input->post('harga' . $i, TRUE);
                    $harga                  = str_replace(',', '', $harga);
                    $ikodeharga             = $this->input->post('ikodeharga' . $i, TRUE);
                    $dberlaku               = $this->input->post('dberlaku' . $i, TRUE);
                    if ($dberlaku) {
                        $tmp   = explode('-', $dberlaku);
                        $day   = $tmp[0];
                        $month = $tmp[1];
                        $year  = $tmp[2];
                        $dateberlaku = $year . '-' . $month . '-' . $day;
                    }

                    if (!isset($dateberlaku)) {
                        $dateberlaku = date('Y-m-d');
                    }
                    $this->mmaster->insert($kodebrg, $harga, $dateberlaku, $ikodeharga, $id_jenis_barang_keluar, $id_satuan);
                    $this->Logger->write('Simpan Harga Jual ID : ' . $kodebrg . ', ID Harga : ' . $ikodebrg);
                }
            }
            $data = array(
                'sukses'    => true,
                'kode'      => $ikodebrg,
            );
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $kodebrg    = $this->uri->segment(5);
        $dberlaku   = $this->uri->segment(6);
        $dfrom      = $this->uri->segment(7);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dberlaku'      => $dberlaku,
            'dfrom'         => $dfrom,
            'kodebrg'       => $kodebrg,
            'id'            => $id,
            'data'          => $this->mmaster->cek_data($kodebrg, $id, $idcompany)->row(),
            'kodeharga'     => $this->mmaster->getkodeharga($idcompany),
            'jenisbarang'   => $this->db->get_where('tr_jenis_barang_keluar', ['id <> ' => '2']),
            'satuan'        => $this->db->get_where('tr_satuan', ['id_company' => $idcompany, 'f_status' => 't']),
        );
        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function upsert()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id              = $this->input->post('id', TRUE);
        $kodebrg         = $this->input->post('kodebrg', TRUE);
        $dberlakusebelum = date('Y-m-d', strtotime($this->input->post('dberlakusebelum', TRUE)));
        $dakhirsebelum   = date('Y-m-d', strtotime($this->input->post('dakhirsebelum', TRUE)));
        $dfrom           = date('Y-m-d', strtotime($this->input->post('dfrom', TRUE)));
        $ikodeharga      = $this->input->post('ikodeharga', TRUE);
        $harga           = $this->input->post('harga', TRUE);
        $harga           = str_replace(',', '', $harga);
        $dberlaku        = date('Y-m-d', strtotime($this->input->post('dberlaku', TRUE)));
        $id_jenis_barang_keluar = $this->input->post('id_jenis_barang_keluar', TRUE);
        $id_satuan       = $this->input->post('id_satuan', TRUE);
        $idcompany       = $this->session->userdata('id_company');

        $ikodehargaold = $this->input->post('ikodehargaold', TRUE);
        $hargaold = $this->input->post('hargaold', TRUE);
        $hargaold = str_replace(',', '', $hargaold);
        $dberlakuold = date('Y-m-d', strtotime($this->input->post('dberlakuold', TRUE)));
        $id_jenis_barang_keluardold = $this->input->post('id_jenis_barang_keluardold', TRUE);
        $id_satuanold = $this->input->post('id_satuanold', TRUE);

        $this->db->trans_begin();
        if ($ikodeharga != $ikodehargaold || $harga != $hargaold || $id_jenis_barang_keluar != $id_jenis_barang_keluardold || $id_satuan != $id_satuanold) {
            if ($dberlaku != $dberlakuold) {
                $text = 'disimpan';
                $id =  $this->mmaster->updatetglakhir($id, $kodebrg, $ikodeharga, $harga, $dberlaku, $dberlakuold, $idcompany, $id_jenis_barang_keluar, $id_satuan);
            } else {
                $text = 'diubah';
                $id =  $this->mmaster->update($id, $kodebrg, $ikodeharga, $harga, $dberlaku, $idcompany, $id_jenis_barang_keluar, $id_satuan);
            }
        } else {
            $data = array(
                'sukses' => false,
                'msg' => 'Tidak ada perubahan',
                'id' => $id,
            );
            echo json_encode($data);
            return;
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'msg' => 'Data gagal diubah',
                'id' => $id,
            );
            echo json_encode($data);
        } else {
            $this->db->trans_commit();
            $this->Logger->write($text . ' Harga Jual Barang Jadi : ' . $kodebrg);
            $data = array(
                'sukses' => true,
                'msg' => 'Data berhasil diubah',
                'id' => $id,
            );
            echo json_encode($data);
        }
    }

    public function ubahtanggalberlaku()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id              = $this->input->post('id', TRUE);
        $kodebrg         = $this->input->post('kodebrg', TRUE);
        $ikodeharga      = $this->input->post('ikodeharga', TRUE);
        $harga           = $this->input->post('harga', TRUE);
        $harga           = str_replace(',', '', $harga);
        $dberlaku        = $this->input->post('dberlaku', TRUE);
        $dberlakusebelum = $this->input->post('dberlakusebelum', TRUE);
        $dakhirsebelum   = $this->input->post('dakhirsebelum', TRUE);
        $dfrom           = $this->input->post('dfrom', TRUE);
        $id_jenis_barang_keluar = $this->input->post('id_jenis_barang_keluar', TRUE);
        $id_satuan              = $this->input->post('id_satuan', TRUE);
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
        $data =  $this->mmaster->update($id, $kodebrg, $ikodeharga, $harga, $dateberlaku, $idcompany, $id_jenis_barang_keluar, $id_satuan);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Ubah Harga Jual Barang Jadi : ' . $kodebrg);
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
        $kodebrg         = $this->input->post('kodebrg', TRUE);
        $ikodeharga      = $this->input->post('ikodeharga', TRUE);
        $harga           = $this->input->post('harga', TRUE);
        $harga           = str_replace(',', '', $harga);
        $dberlaku        = $this->input->post('dberlaku', TRUE);
        $dberlakusebelum = $this->input->post('dberlakusebelum', TRUE);
        $dakhirsebelum   = $this->input->post('dakhirsebelum', TRUE);
        $dfrom           = $this->input->post('dfrom', TRUE);
        $id_jenis_barang_keluar = $this->input->post('id_jenis_barang_keluar', TRUE);
        $id_satuan              = $this->input->post('id_satuan', TRUE);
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
        $data =  $this->mmaster->updatetglakhir($id, $kodebrg, $ikodeharga, $harga, $dateberlaku, $dateberlakusebelum, $idcompany, $id_jenis_barang_keluar, $id_satuan);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Ubah Harga Jual Barang Jadi : ' . $kodebrg);
            echo json_encode($data);
        }
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $kodebrg    = $this->uri->segment(5);
        $dberlaku   = $this->uri->segment(6);
        $dfrom      = $this->uri->segment(7);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dberlaku'      => $dberlaku,
            'dfrom'         => $dfrom,
            'kodebrg'       => $kodebrg,
            'id'            => $id,
            'data'          => $this->mmaster->cek_data($kodebrg, $id, $idcompany)->row(),
            'kodeharga'     => $this->mmaster->getkodeharga($idcompany),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $kodebrg    = $this->uri->segment(5);
        $dberlaku   = $this->uri->segment(6);
        $dfrom      = $this->uri->segment(7);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dberlaku'      => $dberlaku,
            'dfrom'         => $dfrom,
            'kodebrg'       => $kodebrg,
            'id'            => $id,
            'data'          => $this->mmaster->cek_data($kodebrg, $id, $idcompany)->row(),
            'kodeharga'     => $this->mmaster->getkodeharga($idcompany),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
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


    /** import */
    /* public function import()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Import " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'marker'     => $this->db->get_where('tr_marker',['f_status'=>'t']),
        );

        $this->Logger->write('Membuka Menu Import ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformupload', $data);
    } */

    public function upload_template_validation()
    {
        $config = array(
            'upload_path'   => "./import/fcproduksi/",
            'allowed_types' => "xls",
            'file_name'     => "UPLOAD_FILE_MUTASI_STOK.xls",
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("userfile")) {
            echo 'error: ' . $this->upload->display_errors()();
            return;
        }

        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);

        $array_product = [];
        $sheet = $spreadsheet->getSheet(0);
        $spreadsheet->setActiveSheetIndex(0);
        $hrow = $sheet->getHighestDataRow('A');
        for ($i = 2; $i <= $hrow; $i++) {
            $_product = [
                "id" => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $i)->getValue())),
                "v_price" => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $i)->getValue())),
                "d_berlaku" => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $i)->getValue()))
            ];
            $array_product[] = $_product;
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => '0 Data',
            'data' => []
        ];

        if (count($array_product) > 0) {
            $this->db->trans_begin();

            $count = 0;
            foreach ($array_product as $product) {
                $d_berlaku = @$product['d_berlaku'];
                if ($d_berlaku == null) {
                    $d_berlaku = date('Y-m-d');
                }

                $data = [
                    'id_company' => $this->id_company,
                    'id_product_base' => $product['id'],
                    'v_price' => $product['v_price'],
                    'd_berlaku' => $d_berlaku
                ];

                try {
                    $this->mmaster->update_harga_produk($data);
                    $count += 1;
                } catch (\Throwable $th) {
                    continue;
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model " . $this->db->error();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Harga Produk, Company:' . $this->id_company);

                $response['status'] = 'success';
                $response['message'] = "$count Data updated successfully!";
            }
        }


        /** response */
        echo json_encode($response);
    }

    public function export_harga()
    {
        ini_set('memory_limit', -1);
        set_time_limit(300);

        /** Parameter */
        $f_active = $this->input->post('f_active');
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
            ->setCellValue("A2", "MASTER HARGA JUAL PRODUKSI (SPH)")
            ->setCellValue("A3", "Periode Export : $date_now");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $query = $this->mmaster->data_export($f_active);

        $header = [
            'No',
            'Kategori Barang',
            'Jenis Barang',
            'Kode Barang',
            'Nama Barang',
            'Warna',
            'Size',
            'Satuan',
            'Grade Barang',
            'Kode Harga',
            'Harga',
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
                    $row->e_nama_kelompok,
                    $row->e_type_name,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->e_satuan_name,
                    $row->e_jenis_name,
                    $row->e_harga,
                    $row->v_price,
                    $row->d_berlaku,
                    $row->d_akhir,
                ];

                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[8] . $x . ":" . $abjad[8] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        } else {
            $ada_data = false;
        }

        $nama_file = "Master_Harga_Jual_Produksi_" . $date_now . ".xlsx";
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
        foreach (range('B', 'K') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Master Harga Jual Produksi (SPH)')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
        ;

        $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'Kode Produk')
            ->setCellValue('C7', 'Nama Produk')
            ->setCellValue('D7', 'Motif/Warna')
            ->setCellValue('E7', 'Size')
            ->setCellValue('F7', 'Satuan')
            ->setCellValue('G7', 'Harga')
            ->setCellValue('H7', 'Tanggal Berlaku')
            ->setCellValue('I7', 'Kode Harga')
            ->setCellValue('J7', 'Jenis Barang Keluar');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:F2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("G8:G2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()->getStyle("H8:J2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '1')
            ->setCellValue('B8', 'WJS512000')
            ->setCellValue('C8', 'SOFA BAYI SAILOR (59X58X12)')
            ->setCellValue('D8', 'TIDAK ADA')
            ->setCellValue('E8', 'ALL SIZE')
            ->setCellValue('F8', 'PIECES')
            ->setCellValue('G8', 2150)
            ->setCellValue('H8', '2026-01-02')
            ->setCellValue('I8', '00')
            ->setCellValue('J8', 'Bagus');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:J7');
        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setVisible(false);

        /** sheet harga_kode sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Harga Kode");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode Harga")
            ->setCellValue("C1", "Nama Harga Kode");

        foreach (range('A', 'C') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_harga_kode($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_harga)
                    ->setCellValue("C" . $kolom, $row->e_harga);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet harga_kode */

        /** sheet jenis_barang_keluar sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Jenis Barang Keluar");

        $sheet
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Nama Jenis Barang Keluar");

        foreach (range('A', 'B') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_jenis_barang_keluar($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->e_jenis_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet jenis_barang_keluar */

        /** sheet satuan sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Satuan");

        $sheet
            ->setActiveSheetIndex(3)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Nama Satuan");

        foreach (range('A', 'B') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_satuan($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(3)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->e_satuan_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet satuan */

        /** sheet product sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Product");

        $sheet
            ->setActiveSheetIndex(4)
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
                    ->setActiveSheetIndex(4)
                    ->setCellValue("A" . $kolom, $kolom - 1)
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

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_harga_jual_produksi_sph.xlsx";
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
        for ($n = 9; $n <= $highestRow; $n++) {
            $_data = [
                'i_product_base' => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue()),
                'e_product_basename' => strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue()),
                'e_color_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue()),
                'e_size_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue()),
                'e_satuan_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue()),
                'v_price' => $spreadsheet->getActiveSheet()->getCell('G' . $n)->getValue(),
                'd_berlaku' => /* strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue()) */ date('Y-m-d'),
                'i_harga_kode' => strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue()),
                'e_jenis_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue()),
            ];

            if ($_data['i_product_base'] == '') {
                break;
            }

            $is_item_valid = true;
            /** cek supplier */
            if ($_data['i_harga_kode'] == null || !isset($this->data_harga_kode[trim(strtoupper($_data['i_harga_kode']))])) {
                $_data['errors'] = 'i_harga_kode';
                $is_item_valid = false;
            }

            /** cek jenis barang keluar */
            if ($_data['e_jenis_name'] == null || !isset($this->data_jenis_barang_keluar[trim(strtoupper($_data['e_jenis_name']))])) {
                $_data['errors'] = 'e_jenis_name';
                $is_item_valid = false;
            }

            /** cek satuan */
            if ($_data['e_satuan_name'] == null || !isset($this->data_satuan[trim(strtoupper($_data['e_satuan_name']))])) {
                $_data['errors'] = 'e_satuan_name';
                $is_item_valid = false;
            }

            /** cek product */
            $unique = trim(strtoupper($_data['i_product_base'])) . '-' . trim(strtoupper($_data['e_color_name'])) . '-' . trim(strtoupper($_data['e_size_name']));
            if (!isset($this->data_product[$unique])) {
                $_data['errors'] = 'i_product_base';
                $is_item_valid = false;
            }

            /** cek harga */
            if ($_data['v_price'] == null || $_data['v_price'] <= 0) {
                $_data['errors'] = 'v_price';
                $is_item_valid = false;
            }

            /** cek tanggal berlaku */
            if ($_data['d_berlaku'] == null) {
                $_data['errors'] = 'd_berlaku';
                $is_item_valid = false;
            }

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_product_base'] . '|' . $_data['e_color_name'] . '|' . $_data['e_size_name'] . '|' . $_data['v_price'] . '|' . $_data['d_berlaku'] . '|' . $_data['i_harga_kode'] . '|' . $_data['e_jenis_name'] . '|' . $_data['e_satuan_name'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($is_item_valid) {
                $_data['id_product_base'] = $this->data_product[$unique]['id'];
                $_data['id_harga_kode'] = $this->data_harga_kode[trim($_data['i_harga_kode'])]['id'];
                $_data['id_jenis_barang_keluar'] = $this->data_jenis_barang_keluar[trim(strtoupper($_data['e_jenis_name']))]['id'];
                $_data['id_satuan'] = $this->data_satuan[trim(strtoupper($_data['e_satuan_name']))]['id'];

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
            $id_harga_kode = $item['id_harga_kode'];
            $id_product_base = $item['id_product_base'];
            $d_berlaku = $item['d_berlaku'];
            $v_price = $item['v_price'];
            /* default status langsung wait approve */
            $id_jenis_barang_keluar = $item['id_jenis_barang_keluar'];
            $id_satuan = $item['id_satuan'];

            if ($d_berlaku == null) {
                $d_berlaku = date('Y-m-d');
            }

            $this->mmaster->update_berlaku_produk($this->id_company, $id_product_base, $v_price, $d_berlaku, $id_harga_kode, $id_satuan);

            $this->mmaster->insert($id_product_base, $v_price, $d_berlaku, $id_harga_kode, $id_jenis_barang_keluar, $id_satuan);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response['message'] = "Error model";
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Upload Harga Jual Produksi (SPH), Company:' . $this->id_company);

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
                $row['v_price'],
                $row['d_berlaku'],
                $row['i_harga_kode'],
                $row['e_jenis_name'],
                $row['e_satuan_name'],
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
