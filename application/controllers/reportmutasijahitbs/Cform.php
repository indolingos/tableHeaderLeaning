<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '210150403';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->id_company = $this->session->userdata('id_company');
        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    public function index()
    {
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    public function gudang()
    {
        $filter = [];
        // $filter[] = array(
        //     'id'    => 'null',
        //     'name' => '',
        //     'text'  => 'SEMUA UNIT JAHIT',
        // );
        $search = str_replace("'", "", $this->input->get('search'));
        $data = $this->mmaster->getbagian($search);
        // $data = $this->mmaster->getbagian();

        /** option semua bagian pada company */
        $data_company = $this->mmaster->getbagian('', $group_company=true);
        foreach ($data_company->result() as $company) {
            $filter[] = array(
                'id'    => $company->id_company . '-0' ,
                'text'  => "SEMUA BAGIAN - $company->name",
                'name' => $company->name,
            );
        }

        /** option masing-masing bagian per company */
        foreach ($data->result() as $ibagian) {
            $filter[] = array(
                'id'    => $ibagian->id_company . '-' . $ibagian->id,
                'text'  => $ibagian->e_bagian_name,
                'name' => $ibagian->name,
            );
        }       

        echo json_encode($filter);
    }

    public function getkategori()
    {
        $filter = [];
        $filter[] = array(
            'id'    => 'null',
            'text'  => 'SEMUA KATEGORI',
        );
        $search = str_replace("'", "", $this->input->get('search'));
        $data = $this->mmaster->getkategori($search);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->i_kode_kelompok,
                'text'  => $row->e_nama_kelompok,
            );
        }
        echo json_encode($filter);
    }

    public function getkategori_old()
    {
        $ibagian = $this->input->post('ibagian');
        $query = $this->mmaster->getkategori();
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->i_kode_kelompok . " >" . $row->e_nama_kelompok . "</option>";
            }
            $kop  = "<option value=\"KTB\">  Semua Kategori Barang  " . $c . "</option>";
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

    public function getjenis()
    {
        $filter = [];
        $filter[] = array(
            'id'    => 'null',
            'text'  => 'SEMUA SUB KATEGORI',
        );
        $search = str_replace("'", "", $this->input->get('search'));
        $kodekelompok = $this->input->get('ikodekelompok');
        $data = $this->mmaster->getjenis($kodekelompok,$search);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->i_type_code,
                'text'  => $row->e_type_name,
            );
        }
        echo json_encode($filter);
    }

    public function getjenis_old()
    {
        $ikelompok = $this->input->post('ikelompok');
        $ibagian = $this->input->post('ibagian');
        $query = $this->mmaster->getjenis($ikelompok, $ibagian);
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->i_type_code . " >" . $row->e_type_name . "</option>";
            }
            $kop  = "<option value=\"JNB\">  Semua Jenis Barang  " . $c . "</option>";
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
        $filter[] = array(
            'id'    => 'null',
            'text'  => 'SEMUA BARANG',
        );
        $search = str_replace("'", "", $this->input->get('search'));
        $i_kategori = $this->input->get('kategori');
        $i_sub_kategori = $this->input->get('sub_kategori');
        $data = $this->mmaster->get_product($i_kategori, $i_sub_kategori, $search);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => $row->i_product . ' - ' . $row->e_product_name,
            );
        }
        echo json_encode($filter);
    }

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id_company = $this->session->userdata('id_company');
        $ibagian    = $this->input->post("ibagian", true);
        $jnsbarang  = $this->input->post("jnsbarang", true);
        $ikelompok  = $this->input->post("ikelompok", true);

        $awal = DateTime::createFromFormat('d-m-Y', $this->input->post("dfrom", true));
        $akhir   = DateTime::createFromFormat('d-m-Y', $this->input->post("dto", true));

        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bacabagian($ibagian)->row(),
            'dfrom'         => $this->input->post("dfrom", true),
            'dto'           => $this->input->post("dto", true),
            'kategori'      => $this->mmaster->kategoribarang($ikelompok, $id_company)->row(),
            'jenis'         => $this->mmaster->jenisbarang($jnsbarang, $id_company)->row(),
            'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang)->result(),
        );
        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function cetak()
    {
        // ini_set("memory_limit", -1);
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        // $id_company = $this->session->userdata('id_company');
        
        // $bagian = ($ibagian == 'null') ? '' : $ibagian;
        $bagian = $this->uri->segment(4);
        $array_bagian = explode('-', $bagian);
        $id_company = $array_bagian[0];
        $id_bagian = $array_bagian[1];

        $jnsbarang  = $this->uri->segment(5);
        $ikelompok  = $this->uri->segment(6);
        $i_product  = $this->uri->segment(9);

        $awal = DateTime::createFromFormat('d-m-Y', $this->uri->segment(7));
        $akhir   = DateTime::createFromFormat('d-m-Y', $this->uri->segment(8));

        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'bagian' => $this->mmaster->get_bagian_by_id($id_bagian)->row(),
            'company' => $this->mmaster->get_company_by_id($id_company)->row(),       
            'id_bagian' => $id_bagian,
            'dfrom' => $this->uri->segment(7),
            'dto' => $this->uri->segment(8),
            'kategori' => $this->mmaster->kategoribarang($ikelompok, $id_company)->row(),
            'jenis' => $this->mmaster->jenisbarang($jnsbarang, $id_company)->row(),
            'data' => $this->mmaster->cek_datadet(
                                    $id_company, $id_bagian, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ikelompok, $jnsbarang, $i_product
                                )
            // 'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $bagian, $ikelompok, $jnsbarang)->result(),
        );
        $this->Logger->write('Membuka Menu Cetak ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }
}
/* End of file Cform.php */