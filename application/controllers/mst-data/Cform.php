<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Query;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;*/
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;*/
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;


class Cform extends CI_Controller
{

    public $LIST_GROUP_BARANG;
    public $LIST_KATEGORI;
    public $LIST_SUB_KATEGORI;
    public $LIST_BRAND;
    public $LIST_SERIES;
    public $LIST_STATUS_PRODUKSI;
    public $LIST_CLASS_PRODUCT;
    public $LIST_SUPPLIER;
    public $LIST_SATUAN;

    public $global = array();
    public $i_menu = '2010210';

    public $custom_departement = ['7', '26', '4', '33', '1'];

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->id_company = $this->session->id_company;

        $this->load->model($this->global['folder'] . '/mmaster');

        // init list_xxx
        $this->init_list();
    }


    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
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
        $username  = $this->session->userdata('username');
        $idcompany = $this->session->userdata('id_company');
        $i_department = $this->session->userdata('i_departement');

        $barcode_btb = $this->db->query("select f_barcode_roll from public.company where id = $idcompany")->row()->f_barcode_roll;

        /** cover untuk material grey ke kain motif */
        $i_sub_kategori_grey = null;
        // $query = $this->mmaster->get_i_sub_kategori_grey();
        // if ($query->num_rows() >= 1) {
        //     $i_sub_kategori_grey = $query->row()->i_type_code;
        // }

        /** cover untuk kain motif ke kain grey */
        $i_kelompok_kain = [];
        $query = $this->mmaster->get_i_kelompok_kain();
        if ($query->num_rows() >= 1) {
            $result = $query->row()->i_kode_kelompok;
            $i_kelompok_kain = explode(',', $result);
        }

        $is_allowed_departement = in_array($i_department, $this->custom_departement) == true ? 't' : 'f';

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => "Tambah " . $this->global['title'],
            'title_list'        => 'List ' . $this->global['title'],
            'i_department'      => $i_department,
            'barcode_btb'       => $barcode_btb,
            'i_sub_kategori_grey' => $i_sub_kategori_grey,
            'i_kelompok_kain' => $i_kelompok_kain,
            'is_allowed_departement' => $is_allowed_departement,
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function getgroup()
    {
        $filter = [];
        $idcompany = $this->session->userdata('id_company');
        $cari      = str_replace("'", "", $this->input->get('q'));
        $data      = $this->mmaster->getgroup($cari, $idcompany);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $igroup) {
                $filter[] = array(
                    'id'   => $igroup->i_kode_group_barang,
                    'text' => $igroup->e_nama_group_barang,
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

    public function get_satuan_konversi()
    {
        $filter = [];
        $idcompany = $this->session->userdata('id_company');
        $cari      = str_replace("'", "", $this->input->get('q'));
        $isatuanmaterial      = /* str_replace("'", "",  */ $this->input->get('isatuanmaterial')/* ) */;
        $data      = $this->mmaster->get_satuan_konversi($cari, $idcompany, $isatuanmaterial);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->i_satuan_code,
                    'text' => $row->e_satuan_name,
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

    public function getkategori()
    {
        $filter = [];
        $cari      = str_replace("'", "", $this->input->get('q'));
        $igroup    = $this->input->get('igroup');
        $idcompany = $this->session->userdata('id_company');

        $data   = $this->mmaster->getkategori($cari, $igroup, $idcompany);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->i_kode_kelompok,
                    'text' => $row->e_nama_kelompok,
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

    public function getjenis()
    {
        $filter = [];
        $cari      = str_replace("'", "", $this->input->get('q'));
        $idcompany = $this->session->userdata('id_company');
        $ikategori    = $this->input->get('ikategori');

        $data   = $this->mmaster->getjenis($cari, $ikategori, $idcompany);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->i_type_code,
                    'text' => $row->e_type_name,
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

    public function style()
    {
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $ibrand = strtoupper($this->input->get('ibrand'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->style($cari, $idcompany, $ibrand);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->i_style,
                'text' => $key->e_style_name,
            );
        }
        echo json_encode($filter);
    }

    public function brand()
    {
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->brand($cari, $idcompany);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->i_brand,
                'text' => $key->e_brand_name
            );
        }
        echo json_encode($filter);
    }

    public function satuan()
    {
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->satuan($cari, $idcompany);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->i_satuan_code,
                'text' => $key->e_satuan_name,
            );
        }
        echo json_encode($filter);
    }

    public function supplier()
    {
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->supplier($cari, $idcompany);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->i_supplier,
                'text' => "$key->i_supplier - $key->e_supplier_name",
            );
        }
        echo json_encode($filter);
    }

    public function statusproduksi()
    {
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $data = $this->mmaster->statusproduksi($cari);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->i_status_produksi,
                'text' => $key->e_status_produksi,
            );
        }
        echo json_encode($filter);
    }

    public function divisi()
    {
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->divisi($cari, $idcompany);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->i_kode_divisi,
                'text' => $key->e_nama_divisi,
            );
        }
        echo json_encode($filter);
    }

    public function cekkode()
    {
        $kode = $this->input->post('kode');
        $idcompany  = $this->session->userdata('id_company');
        $query = $this->mmaster->cekkode($kode, $idcompany);
        if ($query->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /* public function getkelompok1(){
        $typecode = $this->input->post('itypecode');
        $query = $this->mmaster->getkelompokbarang($typecode);
        if($query->num_rows()>0) {
            $c  = "";
            $ikelompok = $query->result();
            foreach($ikelompok as $row) {
                $itype       = $row->i_type_code;
                $eitype      = $row->e_type_name;
                $ikategori   = $row->i_kode_kelompok;
                $ekategori   = $row->e_kategori;
                $igroup      = $row->i_kode_group_barang;
                $egroupname  = $row->e_nama_group_barang;
            }
            echo json_encode(array(
                'itype'         => $itype,
                'eitype'        => $eitype,
                'ikategori'     => $ikategori,
                'ekategori'     => $ekategori,
                'igroup'        => $igroup,
                'egroupname'    => $egroupname,
            ));
        }
    }*/

    public function getkode()
    {
        $ijenisbrg = $this->input->post('ijenisbrg', TRUE);
        if ($ijenisbrg != '') {
            $ikode      = $this->mmaster->getkode($ijenisbrg);
            if ($ikode != null || $ikode != '') {
                $awal  =  substr($ikode, 0, 3);
                $akhir = (substr($ikode, 3, 4)) + 1;
                switch (strlen($akhir)) {
                    case "1":
                        $akhir_new = "000" . $akhir;
                        break;
                    case "2":
                        $akhir_new = "00" . $akhir;
                        break;
                    case "3":
                        $akhir_new = "0" . $akhir;
                        break;
                    case "4":
                        $akhir_new = $akhir;
                        break;
                }
                $ikode_new = "$awal" . $akhir_new;
            } else {
                $ikode_new = '';
            }
        }
        echo json_encode($ikode_new);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ikodebrg           = $this->input->post('ikodebrg', TRUE);
        $ikelompok          = $this->input->post('ikategori', TRUE);
        $ijenisbrg          = $this->input->post('ijenisbrg', TRUE);
        $isatuan            = $this->input->post('isatuan', TRUE);
        $enamabrg           = $this->input->post('enamabrg', TRUE);
        $edeskripsi         = $this->input->post('edeskripsi', TRUE);
        $isupplier          = $this->input->post('isupplier', TRUE);
        $igroupbrg          = $this->input->post('igroupbrg', TRUE);
        $npanjang           = $this->input->post('npanjang', TRUE);
        $nlebar             = $this->input->post('nlebar', TRUE);
        $ntinggi            = $this->input->post('ntinggi', TRUE);
        $nberat             = $this->input->post('nberat', TRUE);
        $isatuanberat       = $this->input->post('isatuanberat', TRUE);
        $isatuanukuran      = $this->input->post('isatuanukuran', TRUE);
        $ibrand             = $this->input->post('ibrand', TRUE);
        $istyle             = $this->input->post('istyle', TRUE);
        $istatusproduksi    = $this->input->post('istatusproduksi', TRUE);
        //$idivisi            = $this->input->post('idivisi', TRUE);
        $dregister          = $this->input->post('dregister', TRUE);
        $dateregister = date('Y-m-d'); // default date register
        if ($dregister) {
            $tmp   = explode('-', $dregister);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $dateregister = $year . '-' . $month . '-' . $day;
        }

        $f_barcode_roll = 'f';
        if (@$this->input->post('f_barcode_roll') == 'on') {
            $f_barcode_roll = 't';
        }

        $f_jual = 'f';
        if (@$this->input->post('f_jual') == 'on') {
            $f_jual = 't';
        }

        $f_bahan_mentah = 'f';
        if (@$this->input->post('f_bahan_mentah') == 'on') {
            $f_bahan_mentah = 't';
        }

        $f_usage_sparepart = !empty($this->input->post('f_usage_sparepart')) ? 't' : 'f';

        if ($this->input->post('f_bahan_hasil_barcode') == 'bahan') {
            $bahan = 't';
            $hasil = 'f';
        } else if ($this->input->post('f_bahan_hasil_barcode') == 'hasil') {
            $hasil = 't';
            $bahan = 'f';
        } else {
            $hasil = 'f';
            $bahan = 'f';
        }

        $f_bikin_sendiri = 'f';
        if (@$this->input->post('f_bikin_sendiri') == 'on') {
            $f_bikin_sendiri = 't';
        }

        $n_toleransi_bs = $this->input->post('n_toleransi_bs');
        $n_toleransi_bs = (float) str_replace(',', '', $n_toleransi_bs);

        $id_supplier_makloon_default = $this->input->post('id_supplier_makloon_default');
        $id_type_makloon_default = $this->input->post('id_type_makloon_default');

        /** grey material raw cover
         * @Array
         */
        $id_material_raw = $this->input->post('id_material_raw');
        $i_satuan_code_tekstil = $this->input->post('isatuan_tekstil') ?? '';

        /** v price standard */
        $v_standard_price = 0;
        if ($this->input->post('v_standard_price') != null) {
            $v_standard_price = $this->input->post('v_standard_price');
            $v_standard_price = (float) str_replace(',', '', $v_standard_price);
        }

        if ($ikodebrg != '' && $ijenisbrg != '' && $ikelompok != '' && $isatuan != '') {
            $this->db->trans_begin();
            /** insert material mengembalikan id_material */
            $id_material = $this->mmaster->insert(
                $ikodebrg,
                $ijenisbrg,
                $isatuan,
                $enamabrg,
                $edeskripsi,
                $ikelompok,
                $isupplier,
                $npanjang,
                $nlebar,
                $ntinggi,
                $nberat,
                $isatuanberat,
                $isatuanukuran,
                $igroupbrg,
                $ibrand,
                $istyle,
                $istatusproduksi,
                $dateregister,
                $f_barcode_roll,
                $f_jual,
                $f_bahan_mentah,
                $bahan,
                $hasil,
                $f_usage_sparepart,
                $id_material_raw,
                $i_satuan_code_tekstil,
                $v_standard_price,
                $f_bikin_sendiri,
                $n_toleransi_bs,
                $id_supplier_makloon_default,
                $id_type_makloon_default
            );

            // otomatis buat produk dari material material
            // var_dump($id_material);
            if ($f_jual == 't') {
                $id_company = $this->session->userdata('id_company');
                $this->mmaster->create_product_base($id_material, $id_company, $igroupbrg);
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $ikodebrg);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $ikodebrg
                );
            }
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
        $igroupbrg  = $this->uri->segment(5);
        $ikategori  = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');
        $i_department = $this->session->userdata('i_departement');

        $barcode_btb = $this->db->query("select f_barcode_roll from public.company where id = $idcompany")->row()->f_barcode_roll;

        /** cover untuk material grey ke kain motif */
        $i_sub_kategori_grey = null;
        // $query = $this->mmaster->get_i_sub_kategori_grey();
        // if ($query->num_rows() >= 1) {
        //     $i_sub_kategori_grey = $query->row()->i_type_code;
        // }

        /** cover untuk kain motif ke kain grey */
        $i_kelompok_kain = [];
        $query = $this->mmaster->get_i_kelompok_kain();
        if ($query->num_rows() >= 1) {
            $result = $query->row()->i_kode_kelompok;
            $i_kelompok_kain = explode(',', $result);
        }

        $is_allowed_departement = in_array($i_department, $this->custom_departement) == true ? 't' : 'f';

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => "Edit " . $this->global['title'],
            'title_list'        => 'List ' . $this->global['title'],
            'data'              => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'            => $this->mmaster->cek_data_detail($id, $idcompany),
            'detail_tekstil' => $this->mmaster->cek_data_detail_tekstil($id, $idcompany, 'view'),
            'bisbisan'          => $this->mmaster->cek_data_detail_bisbisan($id, $idcompany),
            'i_department'      => $i_department,
            'barcode_btb'       => $barcode_btb,
            'data_grey_cover' => $this->mmaster->data_grey_cover($id),
            'i_sub_kategori_grey' => $i_sub_kategori_grey,
            'i_kelompok_kain' => $i_kelompok_kain,
            'is_allowed_departement' => $is_allowed_departement,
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

        $id                 = $this->input->post('id', TRUE);

        $query = $this->mmaster->old_data($id);
        $old_data = $query->row();

        $ikodebrg           = $this->input->post('ikodebrg', TRUE);
        $ikelompok          = $this->input->post('ikategori', TRUE);
        $ijenisbrg          = $this->input->post('ijenisbrg', TRUE);
        $isatuan            = $this->input->post('isatuan', TRUE);
        $enamabrg           = $this->input->post('enamabrg', TRUE);
        $edeskripsi         = $this->input->post('edeskripsi', TRUE);
        $isupplier          = $this->input->post('isupplier', TRUE);
        $igroupbrg          = $this->input->post('igroupbrg', TRUE);
        $npanjang           = $this->input->post('npanjang', TRUE);
        $nlebar             = $this->input->post('nlebar', TRUE);
        $ntinggi            = $this->input->post('ntinggi', TRUE);
        $nberat             = $this->input->post('nberat', TRUE);
        $isatuanberat       = $this->input->post('isatuanberat', TRUE);
        $isatuanukuran      = $this->input->post('isatuanukuran', TRUE);
        $ibrand             = $this->input->post('ibrand', TRUE);
        $istyle             = $this->input->post('istyle', TRUE);
        $istatusproduksi    = $this->input->post('istatusproduksi', TRUE);
        //$idivisi           = $this->input->post('idivisi', TRUE);
        $dregister          = $this->input->post('dregister', TRUE);
        if ($dregister) {
            $tmp   = explode('-', $dregister);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $dateregister = $year . '-' . $month . '-' . $day;
        }
        if ($npanjang == '' || $nlebar == '' ||  $ntinggi == '' ||  $nberat == '') {
            $npanjang       = 0;
            $nlebar         = 0;
            $ntinggi        = 0;
            $nberat         = 0;
        }

        // if($istatusproduksi == ''){
        //     $istatusproduksi = null;
        // }

        // if($ibrand == ''){
        //     $ibrand = null;
        // }

        // if($istyle == ''){
        //     $istyle = null;
        // }

        // if($isupplier == ''){
        //     $isupplier = null;
        // }

        $f_barcode_roll = 'f';
        if (@$this->input->post('f_barcode_roll') == 'on') {
            $f_barcode_roll = 't';
        }

        $f_jual = 'f';
        if (@$this->input->post('f_jual') == 'on') {
            $f_jual = 't';
        }

        $f_bahan_mentah = 'f';
        if (@$this->input->post('f_bahan_mentah') == 'on') {
            $f_bahan_mentah = 't';
        }

        $f_usage_sparepart = !empty($this->input->post('f_usage_sparepart')) ? 't' : 'f';

        if ($this->input->post('f_bahan_hasil_barcode') == 'bahan') {
            $bahan = true;
            $hasil = false;
        } else if ($this->input->post('f_bahan_hasil_barcode') == 'hasil') {
            $hasil = true;
            $bahan = false;
        } else {
            $hasil = false;
            $bahan = false;
        }

        $f_bikin_sendiri = 'f';
        if (@$this->input->post('f_bikin_sendiri') == 'on') {
            $f_bikin_sendiri = 't';
        }

        $n_toleransi_bs = $this->input->post('n_toleransi_bs');
        $n_toleransi_bs = (float) str_replace(',', '', $n_toleransi_bs);

        $id_supplier_makloon_default = $this->input->post('id_supplier_makloon_default');
        $id_type_makloon_default = $this->input->post('id_type_makloon_default');

        /** grey material raw cover
         * @Array
         */
        $id_material_raw = $this->input->post('id_material_raw') ?? '';

        $i_satuan_code_tekstil = $this->input->post('isatuan_tekstil');

        /** v price standard */
        $v_standard_price = 0;
        if ($this->input->post('v_standard_price') != null) {
            $v_standard_price = $this->input->post('v_standard_price');
            $v_standard_price = (float) str_replace(',', '', $v_standard_price);
        }

        if ($ikodebrg != '' && $ikelompok != '' && $ijenisbrg != '' && $isatuan != '' && $igroupbrg != '') {
            $this->db->trans_begin();
            // $this->mmaster->update($id, $ikodebrg, $ijenisbrg, $isatuan, $enamabrg, $edeskripsi, $ikelompok, $isupplier, $npanjang, $nlebar, $ntinggi, $nberat, $isatuanberat, $isatuanukuran, $igroupbrg, $ibrand, $istyle, $istatusproduksi, $dateregister, $f_barcode_roll, $f_jual, $f_bahan_mentah, $bahan, $hasil, $f_usage_sparepart, $id_material_raw, $i_satuan_code_tekstil, $v_standard_price);

            $id_parent = $this->input->post('id_parent');
            if ($id_parent != null) {
                $this->mmaster->update_parent($id, $id_parent);
            }

            /** jika termasuk material dijual, maka cek produk base */
            /** update f_status product base */
            $id_company = $this->session->userdata('id_company');
            $id_product_base = $this->input->post('id_product_base');
            if ($f_jual == 't') {
                $this->mmaster->update_fstatus_product($id, $ikodebrg, $igroupbrg, $id_company, $f_jual, $id_product_base);
            }

            // update di pindah kesini karena ada fungsi pada iterasi item yg tertimpa, oleh update_fstatus_product
            $this->mmaster->update(
                $id,
                $ikodebrg,
                $ijenisbrg,
                $isatuan,
                $enamabrg,
                $edeskripsi,
                $ikelompok,
                $isupplier,
                $npanjang,
                $nlebar,
                $ntinggi,
                $nberat,
                $isatuanberat,
                $isatuanukuran,
                $igroupbrg,
                $ibrand,
                $istyle,
                $istatusproduksi,
                $dateregister,
                $f_barcode_roll,
                $f_jual,
                $f_bahan_mentah,
                $bahan,
                $hasil,
                $f_usage_sparepart,
                $id_material_raw,
                $i_satuan_code_tekstil,
                $v_standard_price,
                $f_bikin_sendiri,
                $n_toleransi_bs,
                $id_supplier_makloon_default,
                $id_type_makloon_default
            );

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $ikodebrg);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $ikodebrg
                );
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }


    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $igroupbrg  = $this->uri->segment(5);
        $ikategori  = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');
        $i_department = $this->session->userdata('i_departement');

        $barcode_btb = $this->db->query("select f_barcode_roll from public.company where id = $idcompany")->row()->f_barcode_roll;

        $is_allowed_departement = in_array($i_department, $this->custom_departement) == true ? 't' : 'f';

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => "View " . $this->global['title'],
            'title_list'        => 'List ' . $this->global['title'],
            'data'              => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'            => $this->mmaster->cek_data_detail($id, $idcompany, 'view'),
            'detail_tekstil'            => $this->mmaster->cek_data_detail_tekstil($id, $idcompany, 'view'),
            'bisbisan'          => $this->mmaster->cek_data_detail_bisbisan($id, $idcompany),
            'i_department'      => $i_department,
            'barcode_btb'       => $barcode_btb,
            'data_grey_cover' => $this->mmaster->data_grey_cover($id),
            'is_allowed_departement' => $is_allowed_departement,
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function get_jenis_potong()
    {
        $filter = [];
        //$idcompany = $this->session->userdata('id_company');
        $cari      = str_replace("'", "", $this->input->get('q'));
        $data      = $this->mmaster->get_jenis_potong($cari);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_jenis_potong,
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

    /** Get Jenis Potong Detail */
    public function get_jenis_potong_detail()
    {
        header("Content-Type: application/json", true);
        $id = $this->input->post('id', TRUE);
        $query  = array(
            'data' => $this->mmaster->get_jenis_potong_detail($id)->row()
        );
        echo json_encode($query);
    }

    public function export()
    {
        /* $data = check_role($this->i_menu, 6);
        if(!$data){
            redirect(base_url(),'refresh');
        } */

        $query          = $this->mmaster->get_dataheader();
        $idmaterial     = $this->mmaster->get_dataheader()->result_array();
        $idmaterial     = array_column($idmaterial, "id");
        $idmaterial     = implode("','", $idmaterial);
        $detail         = $this->mmaster->get_datamaterial($idmaterial);
        $bisbisan       = $this->mmaster->get_databisbisan($idmaterial);
        $spreadsheet = new Spreadsheet();
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $sheet1 = $spreadsheet;
        $sheet2 = $spreadsheet;
        $sheet3 = $spreadsheet;

        $sheet1
            ->getActiveSheet()
            ->setTitle("Master Material & Spare part")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sharedStyle1->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "DFF1D0"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle11->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "f7a19a"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle2->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                /* 'top'    => ['borderStyle' => Border::BORDER_THIN],
                 'bottom' => ['borderStyle' => Border::BORDER_THIN], */
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStylex->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                /* 'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN] */
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStyle3->applyFromArray([
            "font" => [
                "name" => "Times New Roman",
                "bold" => true,
                "italic" => false,
                "size" => 12,
            ],
            "alignment" => [
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet1
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "J") as $columnID) {
            $sheet1
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $sheet1->getActiveSheet()->mergeCells("A1:K3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet1->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:K3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet1
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "MATERIAL & SPARE PART")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Satuan")
            ->setCellValue("E5", "Sub Kategori")
            ->setCellValue("F5", "Kategori")
            ->setCellValue("G5", "Grup Barang")
            ->setCellValue("H5", "Supplier Utama")
            ->setCellValue("I5", "Tanggal Daftar")
            ->setCellValue("J5", "Kode Grey")
            ->setCellValue("K5", "Nama Grey")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $sheet1->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:K5");
        $sheet1->getActiveSheet()->freezePane('E6');
        $sheet1->getActiveSheet()->setAutoFilter('A5:K5');
        $sheet1->getActiveSheet()->getSheetView()->setZoomScale(75);

        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "I5");
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("K2", "KATEGORI PENJUALAN")
            ->setCellValue("K5", "ID Kategori")
            ->setCellValue("L5", "Nama Kategori");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "L5");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "K5"); */



        $kolom = 6;
        $kolom_awal = 6;
        $no = 1;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {

                $sheet1
                    ->setActiveSheetIndex(0)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, trim($row->i_material))
                    ->setCellValue("C" . $kolom, trim($row->e_material_name))
                    ->setCellValue("D" . $kolom, $row->e_satuan_name)
                    ->setCellValue("E" . $kolom, $row->e_type_name)
                    ->setCellValue("F" . $kolom, $row->e_nama_kelompok)
                    ->setCellValue("G" . $kolom, $row->e_nama_group_barang)
                    ->setCellValue("H" . $kolom, $row->e_supplier_name)
                    ->setCellValue("I" . $kolom, trim($row->d_register))
                    ->setCellValue("J" . $kolom, trim($row->i_material_grey))
                    ->setCellValue("K" . $kolom, trim($row->e_material_grey_name))
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $kolom++;
                $no++;
            }
            $sheet1
                ->getActiveSheet()
                ->duplicateStyle(
                    $sharedStyle2,
                    "A" . $kolom_awal . ":K" . $kolom
                );
        }

        // check point sheet1

        $sheet2
            ->createSheet()
            ->setTitle("Master Bisbisan")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet2
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "M") as $columnID) {
            $sheet2
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $sheet2->getActiveSheet()->mergeCells("A1:L3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:L3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet2
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "BISBISAN")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Ukuran Bisbisan")
            ->setCellValue("E5", "Lebar Kain")
            ->setCellValue("F5", "Jenis Potong")
            ->setCellValue("G5", "% Hilang Lebar Kain")
            ->setCellValue("H5", "Lebar Kain Jadi")
            ->setCellValue("I5", "Jml Roll")
            ->setCellValue("J5", "% Tambah Panjang Kain")
            ->setCellValue("K5", "Panjang Bisbisan")
            ->setCellValue("L5", "Panjang Bisbisan per 1m")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:L5");
        $sheet2->getActiveSheet()->freezePane('D6');
        $sheet2->getActiveSheet()->setAutoFilter('A5:L5');
        $sheet2->getActiveSheet()->getSheetView()->setZoomScale(75);
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "I5");
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("K2", "KATEGORI PENJUALAN")
            ->setCellValue("K5", "ID Kategori")
            ->setCellValue("L5", "Nama Kategori");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "L5");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "K5"); */



        $kolom = 6;
        $no = 1;
        if ($bisbisan->num_rows() > 0) {
            foreach ($bisbisan->result() as $row) {

                $sheet2
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->n_bisbisan)
                    ->setCellValue("E" . $kolom, $row->v_lebar_kain_awal)
                    ->setCellValue("F" . $kolom, $row->e_jenis_potong)
                    ->setCellValue("G" . $kolom, $row->n_hilang_lebar)
                    ->setCellValue("H" . $kolom, $row->v_lebar_kain_akhir)
                    ->setCellValue("I" . $kolom, number_format($row->v_jumlah_roll, 4))
                    ->setCellValue("J" . $kolom, $row->n_tambah_panjang)
                    ->setCellValue("K" . $kolom, $row->n_panjang_bis)
                    ->setCellValue("L" . $kolom, number_format($row->v_panjang_bis, 4))
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $sheet2
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":L" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }

        // check point sheet2

        $sheet3
            ->createSheet()
            ->setTitle("Konversi Material")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet3
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "G") as $columnID) {
            $sheet3
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $sheet3->getActiveSheet()->mergeCells("A1:H3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet3->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:H3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet3
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "KONVERSI MATERIAL")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Satuan Produksi")
            ->setCellValue("E5", "Operator")
            ->setCellValue("F5", "Faktor")
            ->setCellValue("G5", "Satuan Pembelian")
            ->setCellValue("H5", "Default");
        $sheet3->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:H5");
        $sheet3->getActiveSheet()->freezePane('E6');
        $sheet3->getActiveSheet()->setAutoFilter('A5:H5');
        $sheet3->getActiveSheet()->getSheetView()->setZoomScale(75);


        $kolom = 6;
        $no = 1;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $row) {

                $sheet3
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->e_satuan_name)
                    ->setCellValue("E" . $kolom, $row->e_operator)
                    ->setCellValue("F" . $kolom, $row->n_faktor, 4)
                    ->setCellValue("G" . $kolom, $row->e_satuan_name_konversi)
                    ->setCellValue("H" . $kolom, $row->f_default)
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $sheet3
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":H" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }


        $writer = new Xls($spreadsheet);
        $nama_file = "Master_Barang_Jadi_" . date('Ymd_His') . ".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
        /* }else{
            echo "<center><h1> Tidak Ada Data :(</h1></center>";
        } */
    }

    public function generate_product_base_from_material()
    {
        $params = [];
        $id_company = $this->input->get('id_company');
        if ($id_company == '' || !isset($id_company)) {
            $id_company = $this->session->userdata('id_company');
        }
        $params['id_company'] = $id_company;

        $e_remark = $this->input->get('e_remark');
        if ($e_remark == '' || !isset($e_remark)) {
            echo 'Invalid e_remark';
            die();
        }
        $e_remark = urldecode($e_remark);
        $params['e_remark'] = $e_remark;

        // ambil semua material yg akan dijual
        $query = $this->mmaster->get_all_material_jual($params);
        if ($query->num_rows() <= 0) {
            echo 'No records found';
            die();
        }

        foreach ($query->result() as $row) {
            $id_material = $row->id;
            $id_company = $row->id_company;
            $i_kode_group_barang = $row->i_kode_group_barang;
            $this->mmaster->create_product_base($id_material, $id_company, $i_kode_group_barang);
        }

        echo 'success';
    }

    public function get_list_kain_utama()
    {
        $filter = [];
        $q = $this->input->get('q');
        $id_company  = $this->session->userdata('id_company');
        $query = $this->mmaster->get_list_kain_utama($q, $id_company);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => "$row->i_material - $row->e_material_name",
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

    public function form_upload()
    {
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $import = $this->input->get('import');
        if ($import != null && $import == 1) {
            $this->load->view($this->global['folder'] . '/vformmain_import', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformmain', $data);
        }
    }

    public function get_template_import()
    {
        // $query = $this->mmaster->get_template_import();
        $spreadsheet = new Spreadsheet();
        $sheet2 = $spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $spreadsheet
            ->getActiveSheet()
            ->setTitle('Tambah')
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sharedStyle1->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "DFF1D0"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle11->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "f7a19a"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle2->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStylex->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStyle3->applyFromArray([
            "font" => [
                "name" => "Times New Roman",
                "bold" => true,
                "italic" => false,
                "size" => 12,
            ],
            "alignment" => [
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "T") as $columnID) {
            $spreadsheet
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->mergeCells("A1:T3");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:T3");
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "IMPORT " . strtoupper($this->global["title"]))
            ->setCellValue("A5", "Kode")
            ->setCellValue("B5", "Nama Barang")
            ->setCellValue("C5", "Group Barang")
            ->setCellValue("D5", "Kategori")
            ->setCellValue("E5", "Sub Kategori")
            ->setCellValue("F5", "Satuan")
            ->setCellValue("G5", "Panjang (CM)")
            ->setCellValue("H5", "Lebar (CM)")
            ->setCellValue("I5", "Tinggi (CM)")
            ->setCellValue("J5", "Berat (Gram)")
            ->setCellValue("K5", "Status Produksi")
            ->setCellValue("L5", "Brand")
            ->setCellValue("M5", "Series")
            ->setCellValue("N5", "Supplier Utama")
            ->setCellValue("O5", "Keterangan")
            ->setCellValue("P5", "Material Dijual")
            ->setCellValue("Q5", "Perlengkapan Produksi")
            ->setCellValue("R5", "Bahan Barcode")
            ->setCellValue("S5", "Hasil Barcode")
            ->setCellValue("T5", "Barcode BTB");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:T5");

        /** coba validasi */
        $sheet = $spreadsheet->getActiveSheet();
        for ($row = 6; $row <= 1000; $row++) {
            $cell_p = "P$row";
            $cell_q = "Q$row";
            $cell_t = "T$row";

            $validation = $sheet->getCell($cell_p)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"Ya,Tidak"');

            $validation = $sheet->getCell($cell_q)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"Ya,Tidak"');

            $validation = $sheet->getCell($cell_t)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"Ya,Tidak"');
        }
        $spreadsheet->getActiveSheet()->getStyle("A6:T" . $row)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);

        /** Sheet update */
        $sheet2
            ->createSheet()
            ->setTitle("Update")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet2
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);

        $sharedStyle1->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "DFF1D0"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle11->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "f7a19a"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle2->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStylex->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStyle3->applyFromArray([
            "font" => [
                "name" => "Times New Roman",
                "bold" => true,
                "italic" => false,
                "size" => 12,
            ],
            "alignment" => [
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet2
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "V") as $columnID) {
            $sheet2
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $sheet2->getActiveSheet()->mergeCells("A1:V3");
        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:V3");
        $sheet2
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "UPDATE " . strtoupper($this->global["title"]))
            ->setCellValue("A5", "ID")
            ->setCellValue("B5", "Kode")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Group Barang")
            ->setCellValue("E5", "Kategori")
            ->setCellValue("F5", "Sub Kategori")
            ->setCellValue("G5", "Satuan")
            ->setCellValue("H5", "Panjang (CM)")
            ->setCellValue("I5", "Lebar (CM)")
            ->setCellValue("J5", "Tinggi (CM)")
            ->setCellValue("K5", "Berat (Gram)")
            ->setCellValue("L5", "Status Produksi")
            ->setCellValue("M5", "Brand")
            ->setCellValue("N5", "Series")
            ->setCellValue("O5", "Supplier Utama")
            ->setCellValue("P5", "Keterangan")
            ->setCellValue("Q5", "Material Dijual")
            ->setCellValue("R5", "Perlengkapan Produksi")
            ->setCellValue("S5", "Bahan Barcode")
            ->setCellValue("T5", "Hasil Barcode")
            ->setCellValue("U5", "Barcode BTB")
            ->setCellValue("V5", "Act");

        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:V5");

        $kolom = 6;
        $no = 1;
        $query = $this->mmaster->get_list_material($this->id_company);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {

                $sheet2
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $row->id)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->e_nama_group_barang)
                    ->setCellValue("E" . $kolom, $row->e_nama_kelompok)
                    ->setCellValue("F" . $kolom, $row->e_type_name)
                    ->setCellValue("G" . $kolom, $row->e_satuan_name)
                    ->setCellValue("H" . $kolom, $row->n_panjang)
                    ->setCellValue("I" . $kolom, $row->n_lebar)
                    ->setCellValue("J" . $kolom, $row->n_tinggi)
                    ->setCellValue("K" . $kolom, $row->n_berat)
                    ->setCellValue("L" . $kolom, $row->e_status_produksi)
                    ->setCellValue("M" . $kolom, $row->e_brand_name)
                    ->setCellValue("N" . $kolom, $row->e_style_name)
                    ->setCellValue("O" . $kolom, $row->e_supplier_name)
                    ->setCellValue("P" . $kolom, $row->e_remark)
                    ->setCellValue("Q" . $kolom, $row->f_jual)
                    ->setCellValue("R" . $kolom, $row->f_usage_sparepart)
                    ->setCellValue("S" . $kolom, $row->f_bahan_barcode)
                    ->setCellValue("T" . $kolom, $row->f_hasil_barcode)
                    ->setCellValue("U" . $kolom, $row->f_barcode_roll);

                $sheet2
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":V" . $kolom
                    );

                $qrst = ['Q', 'R', 'S', 'T', 'U'];
                foreach ($qrst as $abjad) {
                    $sheet = $sheet2->getActiveSheet();
                    $validationInputUpdate = $sheet->getCell("$abjad" . $kolom)->getDataValidation();
                    $validationInputUpdate->setType(DataValidation::TYPE_LIST);
                    $validationInputUpdate->setErrorStyle(DataValidation::STYLE_STOP);
                    $validationInputUpdate->setAllowBlank(true);
                    $validationInputUpdate->setShowInputMessage(true);
                    $validationInputUpdate->setShowErrorMessage(true);
                    $validationInputUpdate->setShowDropDown(true);
                    $validationInputUpdate->setFormula1('"Ya,Tidak"');
                }

                $validationInputUpdate = $sheet->getCell("V" . $kolom)->getDataValidation();
                $validationInputUpdate->setType(DataValidation::TYPE_LIST);
                $validationInputUpdate->setErrorStyle(DataValidation::STYLE_STOP);
                $validationInputUpdate->setAllowBlank(true);
                $validationInputUpdate->setShowInputMessage(true);
                $validationInputUpdate->setShowErrorMessage(true);
                $validationInputUpdate->setShowDropDown(true);
                $validationInputUpdate->setFormula1('"update,-"');

                $kolom++;
                $no++;
            }

            $sheet2->getActiveSheet()->getProtection()->setSheet(true);
            $sheet2->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            $sheet2->getActiveSheet()->getStyle("B5:V" . $kolom)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $sheet2->getActiveSheet()->getStyle("B5:P" . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        }

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Import_Material_" . date('Ymd_His') . ".xlsx";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
    }

    public function load_import()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $filename = $_FILES['userfile']['name'];

        $config = array(
            'upload_path'   => "./import/master/",
            'allowed_types' => "xlsx",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            // $data = array('upload_data' => $this->upload->data());
            $inputFileName = './import/master/' . $filename;
            $spreadsheet   = IOFactory::load($inputFileName);

            /** sheet tambah */
            $sheet0 = $spreadsheet->getSheet(0);
            $spreadsheet->setActiveSheetIndex(0);
            $hrow = $sheet0->getHighestDataRow('A');
            $src = [];
            for ($n = 6; $n <= $hrow; $n++) {
                $id_temp = $n;
                $i_material = strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $n)->getFormattedValue());
                $e_material_name = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue());
                $e_nama_group_barang = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue());
                $e_nama_kelompok = strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue());
                $e_type_name = strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue());
                $e_satuan_name = strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue());
                $n_panjang = strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue());
                $n_lebar = strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue());
                $n_tinggi = strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue());
                $n_berat = strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue());
                $e_status_produksi = strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getFormattedValue());
                $e_brand_name = strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getFormattedValue());
                $e_style_name = strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getFormattedValue());
                $e_supplier_name = strtoupper($spreadsheet->getActiveSheet()->getCell('N' . $n)->getFormattedValue());
                $e_remark = strtoupper($spreadsheet->getActiveSheet()->getCell('O' . $n)->getFormattedValue());
                $f_jual = strtoupper($spreadsheet->getActiveSheet()->getCell('P' . $n)->getFormattedValue());
                $f_usage_sparepart = strtoupper($spreadsheet->getActiveSheet()->getCell('Q' . $n)->getFormattedValue());
                $f_bahan_barcode = strtoupper($spreadsheet->getActiveSheet()->getCell('R' . $n)->getFormattedValue());
                $f_hasil_barcode = strtoupper($spreadsheet->getActiveSheet()->getCell('S' . $n)->getFormattedValue());
                $f_barcode_roll = strtoupper($spreadsheet->getActiveSheet()->getCell('T' . $n)->getFormattedValue());

                /** jika kode maka skip */
                if ($i_material == '') {
                    break;
                }

                $src[] = [
                    'id_temp' => $id_temp,
                    'i_material' => $i_material,
                    'e_material_name' => $e_material_name,
                    'e_nama_group_barang' => $e_nama_group_barang,
                    'e_nama_kelompok' => $e_nama_kelompok,
                    'e_type_name' => $e_type_name,
                    'e_satuan_name' => $e_satuan_name,
                    'n_panjang' => $n_panjang,
                    'n_lebar' => $n_lebar,
                    'n_tinggi' => $n_tinggi,
                    'n_berat' => $n_berat,
                    'e_status_produksi' => $e_status_produksi,
                    'e_brand_name' => $e_brand_name,
                    'e_style_name' => $e_style_name,
                    'e_supplier_name' => $e_supplier_name,
                    'e_remark' => $e_remark,
                    'f_jual' => $f_jual,
                    'f_usage_sparepart' => $f_usage_sparepart,
                    'f_bahan_barcode' => $f_bahan_barcode,
                    'f_hasil_barcode' => $f_hasil_barcode,
                    'f_barcode_roll' => $f_barcode_roll,
                    'errors' => [],
                    'warnings' => [],
                    'data' => []
                ];
            }
            // echo '<pre>'; var_dump($src); echo '</pre>'; die();

            foreach ($src as $index => $item) {
                foreach ($item as $key => $value) {
                    switch ($key) {
                        case 'e_nama_group_barang': {
                                $result = $this->validate_e_nama_group_barang($value);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_nama_kelompok': {
                                $result = $this->validate_e_nama_kelompok($value, $item['e_nama_group_barang']);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_type_name': {
                                $result = $this->validate_e_type_name($value, $item['e_nama_kelompok'], $item['e_nama_group_barang']);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_satuan_name': {
                                $result = $this->validate_e_satuan_name($value);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        /** error opsional */
                        case 'e_brand_name': {
                                $result = $this->validate_e_brand_name($value);
                                if ($result == '') {
                                    $src[$index]['warnings'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        /** error opsional */
                        case 'e_style_name': {
                                $result = $this->validate_e_style_name($value, $item['e_brand_name']);
                                if ($result == '') {
                                    $src[$index]['warnings'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        /** error opsional */
                        case 'e_status_produksi': {
                                $result = $this->validate_e_status_produksi($value);
                                if ($result == '') {
                                    $src[$index]['warnings'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        /** error opsional */
                        case 'e_supplier_name': {
                                $result = $this->validate_e_supplier_name($value);
                                if ($result == '') {
                                    $src[$index]['warnings'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        default:
                            break;
                    }
                }
            }


            /** sheet update */
            $sheet1 = $spreadsheet->getSheet(1);
            $spreadsheet->setActiveSheetIndex(1);
            $hrow = $sheet1->getHighestDataRow('A');
            $src_update = [];
            for ($n = 6; $n <= $hrow; $n++) {
                $is_update = strtoupper($spreadsheet->getActiveSheet()->getCell('V' . $n)->getFormattedValue());
                if ($is_update != 'UPDATE') {
                    continue;
                }

                $id = strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $n)->getFormattedValue());
                $i_material = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue());
                $e_material_name = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue());
                $e_nama_group_barang = strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue());
                $e_nama_kelompok = strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue());
                $e_type_name = strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue());
                $e_satuan_name = strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue());
                $n_panjang = strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue());
                $n_lebar = strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue());
                $n_tinggi = strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue());
                $n_berat = strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getFormattedValue());
                $e_status_produksi = strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getFormattedValue());
                $e_brand_name = strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getFormattedValue());
                $e_style_name = strtoupper($spreadsheet->getActiveSheet()->getCell('N' . $n)->getFormattedValue());
                $e_supplier_name = strtoupper($spreadsheet->getActiveSheet()->getCell('O' . $n)->getFormattedValue());
                $e_remark = strtoupper($spreadsheet->getActiveSheet()->getCell('P' . $n)->getFormattedValue());
                $f_jual = strtoupper($spreadsheet->getActiveSheet()->getCell('Q' . $n)->getFormattedValue());
                $f_usage_sparepart = strtoupper($spreadsheet->getActiveSheet()->getCell('R' . $n)->getFormattedValue());
                $f_bahan_barcode = strtoupper($spreadsheet->getActiveSheet()->getCell('S' . $n)->getFormattedValue());
                $f_hasil_barcode = strtoupper($spreadsheet->getActiveSheet()->getCell('T' . $n)->getFormattedValue());
                $f_barcode_roll = strtoupper($spreadsheet->getActiveSheet()->getCell('U' . $n)->getFormattedValue());

                $src_update[] = [
                    'id' => $id,
                    'i_material' => $i_material,
                    'e_material_name' => $e_material_name,
                    'e_nama_group_barang' => $e_nama_group_barang,
                    'e_nama_kelompok' => $e_nama_kelompok,
                    'e_type_name' => $e_type_name,
                    'e_satuan_name' => $e_satuan_name,
                    'n_panjang' => $n_panjang,
                    'n_lebar' => $n_lebar,
                    'n_tinggi' => $n_tinggi,
                    'n_berat' => $n_berat,
                    'e_status_produksi' => $e_status_produksi,
                    'e_brand_name' => $e_brand_name,
                    'e_style_name' => $e_style_name,
                    'e_supplier_name' => $e_supplier_name,
                    'e_remark' => $e_remark,
                    'f_jual' => $f_jual,
                    'f_usage_sparepart' => $f_usage_sparepart,
                    'f_bahan_barcode' => $f_bahan_barcode,
                    'f_hasil_barcode' => $f_hasil_barcode,
                    'f_barcode_roll' => $f_barcode_roll,
                    'errors' => [],
                    'warnings' => [],
                    'data' => []
                ];
            }

            foreach ($src_update as $index => $item) {
                foreach ($item as $key => $value) {
                    switch ($key) {
                        case 'e_nama_group_barang': {
                                $result = $this->validate_e_nama_group_barang($value);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_nama_kelompok': {
                                $result = $this->validate_e_nama_kelompok($value, $item['e_nama_group_barang']);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_type_name': {
                                $result = $this->validate_e_type_name($value, $item['e_nama_kelompok'], $item['e_nama_group_barang']);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_satuan_name': {
                                $result = $this->validate_e_satuan_name($value);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        /** error opsional */
                        case 'e_brand_name': {
                                $result = $this->validate_e_brand_name($value);
                                if ($result == '') {
                                    $src_update[$index]['warnings'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        /** error opsional */
                        case 'e_style_name': {
                                $result = $this->validate_e_style_name($value, $item['e_brand_name']);
                                if ($result == '') {
                                    $src_update[$index]['warnings'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        /** error opsional */
                        case 'e_status_produksi': {
                                $result = $this->validate_e_status_produksi($value);
                                if ($result == '') {
                                    $src_update[$index]['warnings'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        /** error opsional */
                        case 'e_supplier_name': {
                                $result = $this->validate_e_supplier_name($value);
                                if ($result == '') {
                                    $src_update[$index]['warnings'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        default:
                            break;
                    }
                }
            }

            $param =  array(
                'status' => 'berhasil',
                'data' => [
                    'tambah' => $src,
                    'update' => $src_update
                ]
            );
            echo json_encode($param);
        } else {
            $param =  array(
                'status' => 'gagal'
            );
            echo json_encode($param);
        }
    }

    protected function init_list()
    {
        $query = $this->mmaster->get_list_group_barang($asArray = false);
        $this->LIST_GROUP_BARANG = $query->result_array();

        $query = $this->mmaster->get_list_kategori($asArray = false);
        $this->LIST_KATEGORI = $query->result_array();

        $query = $this->mmaster->get_list_sub_kategori($asArray = false);
        $this->LIST_SUB_KATEGORI = $query->result_array();

        $query = $this->mmaster->get_list_brand($asArray = false);
        $this->LIST_BRAND = $query->result_array();

        $query = $this->mmaster->get_list_series($asArray = false);
        $this->LIST_SERIES = $query->result_array();

        $query = $this->mmaster->get_list_status_produksi($asArray = false);
        $this->LIST_STATUS_PRODUKSI = $query->result_array();

        $query = $this->mmaster->get_list_class_product($asArray = false);
        $this->LIST_CLASS_PRODUCT = $query->result_array();

        $query = $this->mmaster->get_list_supplier($asArray = false);
        $this->LIST_SUPPLIER = $query->result_array();

        $query = $this->mmaster->get_list_satuan($asArray = false);
        $this->LIST_SATUAN = $query->result_array();
    }

    private function validate_e_nama_group_barang($e_nama_group_barang)
    {
        foreach (@$this->LIST_GROUP_BARANG as $item) {
            if (
                (trim(strtolower($item['e_nama_group_barang'])) == trim(strtolower($e_nama_group_barang)))
            ) {
                return $item['i_kode_group_barang'];
            }
        }
        return '';
    }

    private function validate_e_nama_kelompok($e_nama_kelompok, $e_nama_group_barang)
    {
        foreach (@$this->LIST_KATEGORI as $item) {
            if (
                (trim(strtolower($item['e_nama_kelompok'])) == trim(strtolower($e_nama_kelompok)))
                &&
                (trim(strtolower($item['e_nama_group_barang'])) == trim(strtolower($e_nama_group_barang)))
            ) {
                return $item['i_kode_kelompok'];
            }
        }
        return '';
    }

    private function validate_e_type_name($e_type_name, $e_nama_kelompok, $e_nama_group_barang)
    {
        foreach (@$this->LIST_SUB_KATEGORI as $item) {
            if (
                (trim(strtolower($item['e_type_name'])) == trim(strtolower($e_type_name)))
                &&
                ((trim(strtolower($item['e_nama_kelompok'])) == trim(strtolower($e_nama_kelompok))))
                &&
                ((trim(strtolower($item['e_nama_group_barang'])) == trim(strtolower($e_nama_group_barang))))
            ) {
                return $item['i_type_code'];
            }
        }
        return '';
    }

    private function validate_e_style_name($e_style_name, $e_brand_name)
    {
        foreach (@$this->LIST_SERIES as $item) {
            if (
                (trim(strtolower($item['e_style_name'])) == trim(strtolower($e_style_name)))
                &&
                (trim(strtolower($item['e_brand_name'])) == trim(strtolower($e_brand_name)))
            ) {
                return $item['i_style'];
            }
        }
        return '';
    }

    private function validate_e_brand_name($e_brand_name)
    {
        foreach (@$this->LIST_BRAND as $item) {
            if (trim(strtolower($item['e_brand_name'])) == trim(strtolower($e_brand_name))) {
                return $item['i_brand'];
            }
        }
        return '';
    }

    private function validate_e_status_produksi($e_status_produksi)
    {
        foreach (@$this->LIST_STATUS_PRODUKSI as $item) {
            if (trim(strtolower($item['e_status_produksi'])) == trim(strtolower($e_status_produksi))) {
                return $item['i_status_produksi'];
            }
        }
        return '';
    }

    private function validate_e_class_name($e_class_name)
    {
        foreach (@$this->LIST_CLASS_PRODUCT as $item) {
            if (trim(strtolower($item['e_class_name'])) == trim(strtolower($e_class_name))) {
                return $item['id'];
            }
        }
        return '';
    }

    private function validate_e_supplier_name($e_supplier_name)
    {
        foreach (@$this->LIST_SUPPLIER as $item) {
            if (trim(strtolower($item['e_supplier_name'])) == trim(strtolower($e_supplier_name))) {
                return $item['i_supplier'];
            }
        }
        return '';
    }

    private function validate_e_satuan_name($e_satuan_name)
    {
        foreach (@$this->LIST_SATUAN as $item) {
            if (trim(strtolower($item['e_satuan_name'])) == trim(strtolower($e_satuan_name))) {
                return $item['i_satuan_code'];
            }
        }
        return '';
    }

    public function import()
    {
        $response = [
            "status" => false,
        ];

        $query = $this->input->post('query');
        $items = $this->input->post('items');

        $this->db->db_debug = FALSE;
        $this->db->trans_begin();

        $count_add = 0;
        $count_update = 0;
        /** import tambah data */
        foreach (@$items as $item) {
            $id = @$item['id'] ?? null;
            $i_material = $item['i_material'];
            $e_material_name = $item['e_material_name'];
            $i_kode_group_barang = $item['i_kode_group_barang'];
            $i_kode_kelompok = $item['i_kode_kelompok'];
            $i_type_code = $item['i_type_code'];
            $i_satuan_code = $item['i_satuan_code'];
            $n_panjang = $item['n_panjang'];
            if ((int) $n_panjang <= 0) {
                $n_panjang = 0;
            }
            $n_lebar = $item['n_lebar'];
            if ((int) $n_lebar <= 0) {
                $n_lebar = 0;
            }
            $n_tinggi = $item['n_tinggi'];
            if ((int) $n_tinggi <= 0) {
                $n_tinggi = 0;
            }
            $n_berat = $item['n_berat'];
            if ((int) $n_berat <= 0) {
                $n_berat = 0;
            }
            $i_status_produksi = 'STP0003';
            if (@$item['i_status_produksi'] != null && $item['i_status_produksi'] != '') {
                $i_status_produksi = $item['i_status_produksi'];
            }
            $i_brand = $item['i_brand'] ?? '';
            $i_style = $item['i_style'] ?? '';
            $i_supplier = $item['i_supplier'] ?? '';
            $e_remark = $item['e_remark'] ?? '';

            $f_barcode_roll = 'f';
            if (@$item['f_barcode_roll'] != '' && strtolower($item['f_barcode_roll']) == 'ya') {
                $f_barcode_roll = 't';
            }

            $f_jual = 'f';
            if (@$item['f_jual'] != '' && strtolower($item['f_jual']) == 'ya') {
                $f_jual = 't';
            }

            $f_usage_sparepart = 'f';
            if (@$item['f_usage_sparepart'] != '' && strtolower($item['f_usage_sparepart']) == 'ya') {
                $f_usage_sparepart = 't';
            }

            $f_bahan_barcode = 'f';
            if (@$item['f_bahan_barcode'] != '' && strtolower($item['f_bahan_barcode']) == 'ya') {
                $f_bahan_barcode = 't';
            }

            $f_hasil_barcode = 'f';
            if (@$item['f_hasil_barcode'] != '' && strtolower($item['f_hasil_barcode']) == 'ya') {
                $f_hasil_barcode = 't';
            }

            /** default params */
            $i_satuan_ukuran = 'CM';
            $i_satuan_berat = 'GR';
            $d_register = date('Y-m-d');

            if (strtolower($query) == 'add') {
                // harus sama dengan fungsi simpan
                try {
                    /** insert material mengembalikan id_material */
                    $id_material = $this->mmaster->insert(
                        $i_material,
                        $i_type_code,
                        $i_satuan_code,
                        $e_material_name,
                        $e_remark,
                        $i_kode_kelompok,
                        $i_supplier,
                        $n_panjang,
                        $n_lebar,
                        $n_tinggi,
                        $n_berat,
                        $i_satuan_berat,
                        $i_satuan_ukuran,
                        $i_kode_group_barang,
                        $i_brand,
                        $i_style,
                        $i_status_produksi,
                        $d_register,
                        $f_barcode_roll,
                        $f_jual,
                        $f_bahan_mentah = 'f',
                        $f_bahan_barcode,
                        $f_hasil_barcode,
                        $f_usage_sparepart
                    );

                    // otomatis buat produk dari material material
                    // var_dump($id_material);
                    if ($f_jual == 't') {
                        $id_company = $this->session->userdata('id_company');
                        $this->mmaster->create_product_base($id_material, $id_company, $i_kode_group_barang);
                    }

                    $count_add += 1;
                } catch (\Throwable $th) {
                    //throw $th;
                }
            }

            if (@$id != null && strtolower($query) == 'update') {
                $this->mmaster->update(
                    $id,
                    $i_material,
                    $i_type_code,
                    $i_satuan_code,
                    $e_material_name,
                    $e_remark,
                    $i_kode_kelompok,
                    $i_supplier,
                    $n_panjang,
                    $n_lebar,
                    $n_tinggi,
                    $n_berat,
                    $i_satuan_berat,
                    $i_satuan_ukuran,
                    $i_kode_group_barang,
                    $i_brand,
                    $i_style,
                    $i_status_produksi,
                    $d_register,
                    $f_barcode_roll,
                    $f_jual,
                    $f_bahan_mentah = 'f',
                    $f_bahan_barcode,
                    $f_hasil_barcode,
                    $f_usage_sparepart
                );

                $count_update += 1;
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $response = [
                "status" => false,
                "data" => [],
                "message" => $this->db->error()
            ];
        } else {
            $this->db->trans_commit();
            $this->Logger->write("Import master produk " . $this->global["title"]);

            $response = [
                "status" => true,
                "data" => [
                    'count_add' => $count_add,
                    'count_update' => $count_update
                ]
            ];
        }
        $this->db->db_debug = TRUE;

        echo json_encode($response);
    }

    public function get_list_material_raw()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->get_list_material_raw($cari);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->id,
                'text' => $key->i_material . ' - ' . $key->e_material_name,
            );
        }
        echo json_encode($filter);
    }

    public function get_list_material_grey()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->get_list_material_grey($cari);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->id,
                'text' => $key->i_material . ' - ' . $key->e_material_name,
                'userdata' => $key
            );
        }
        echo json_encode($filter);
    }

    public function list_supplier_makloon()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->list_supplier_makloon($cari);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->id,
                'text' => $key->i_supplier . ' - ' . $key->e_supplier_name,
            );
        }
        echo json_encode($filter);
    }

    public function list_type_makloon()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $id_supplier = strtoupper($this->input->get('id_supplier'));
        $data = $this->mmaster->list_type_makloon($id_supplier, $cari);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->id,
                'text' => $key->e_type_makloon_name,
            );
        }
        echo json_encode($filter);
    }
}

/* End of file Cform.php */
