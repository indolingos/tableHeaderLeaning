<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as ReaderXlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010806';

    public $f_jasa = null;

    /* untuk validasi upload */
    public $data_bank = null;
    public $data_type_pajak = null;
    public $data_supplier_group = null;
    public $data_type_industry = null;
    public $data_level_perusahaan = null;
    public $data_kepala_pusat = null;
    public $data_kategori_jahit = null;
    public $data_company_erp = null;
    public $data_jenis_pph = null;
    public $data_type_makloon = null;

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->load->model($this->global['folder'].'/mmaster');

        $this->f_jasa = $this->mmaster->get_f_jasa();

        $this->init();
    }

    private function set_global_variable($query, $data_variable)
    {
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            if ($query->row()->result == null || $query->row()->result == '') {
                $this->{$data_variable} = [];
                return;
            }
            foreach (json_decode($query->row()->result, true) as $key=>$row) {
                foreach($row as $k=>$v) {
                    if (!array_key_exists($v, $result)) {
                        $result[$v] = (array) $v;
                    }
                }
            }

            if (!empty($result)) {
                $this->{$data_variable} = $result;
            }
        }
    }

    protected function init()
    {
        $query = $this->mmaster->get_list_bank();
        $this->set_global_variable($query, 'data_bank');

        $query = $this->mmaster->get_list_type_pajak();
        $this->set_global_variable($query, 'data_type_pajak');

        $query = $this->mmaster->get_list_supplier_group();
        $this->set_global_variable($query, 'data_supplier_group');

        $query = $this->mmaster->get_list_type_industry();
        $this->set_global_variable($query, 'data_type_industry');

        $query = $this->mmaster->get_list_level_perusahaan();
        $this->set_global_variable($query, 'data_level_perusahaan');

        $query = $this->mmaster->get_list_kepala_pusat();
        $this->set_global_variable($query, 'data_kepala_pusat');

        $query = $this->mmaster->get_list_kategori_jahit();
        $this->set_global_variable($query, 'data_kategori_jahit');

        $query = $this->mmaster->get_list_company_erp();
        $this->set_global_variable($query, 'data_company_erp');

        $query = $this->mmaster->get_list_jenis_pph();
        $this->set_global_variable($query, 'data_jenis_pph');

        $query = $this->mmaster->get_list_type_makloon();
        $this->set_global_variable($query, 'data_type_makloon');
    }


    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    public function getsuppliergroup(){
        header("Content-Type: application/json", true);
        $id   = $this->input->post('id');

        $query  = array(
            'isi' => $this->mmaster->getsuppliergroup($id)->row(),
        );
        echo json_encode($query);
    }

    public function getkategoriproduct(){
        $ijenismakloon = $this->input->post('ijenismakloon');
        $idcompany     = $this->session->userdata('id_company');

        $query = $this->mmaster->getkategoriproduct($ijenismakloon, $idcompany);
        if($query->num_rows()>0) {
            $c  = "";
            $kategoriproduct = $query->result();
            foreach($kategoriproduct as $row) {
                $c.="<option value=".$row->i_kode_kelompok." >".$row->e_nama."</option>";
            }
            // $kop  = "<option value=\"all\">Semua Kategori Barang".$c."</option>";
            $kop = $c;
            echo json_encode(array(
                'kop'   => $kop
            ));
        }else{
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function getkategoriproduct2(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');

        $data = $this->mmaster->getkategoriproduct2($cari, $idcompany);
        foreach ($data->result() as $ma) {
            $filter[] = array(
                'id'    => $ma->i_kode_kelompok,
                'name'  => $ma->e_nama,
                    'text'  => $ma->e_nama
            );
        }
        echo json_encode($filter);
    }

    public function getmakloon2(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));

        $data = $this->mmaster->getmakloon2($cari);
        foreach ($data->result() as $ma) {
            $filter[] = array(
                'id'    => $ma->i_type_makloon,
                'name'  => $ma->e_nama,
                    'text'  => $ma->e_nama
            );
        }
        echo json_encode($filter);
    }

    public function getjenisindustry(){
        $isuppliergroup = $this->input->post('isuppliergroup');
        $idcompany  = $this->session->userdata('id_company');

        $query = $this->mmaster->getjenisindustry($isuppliergroup, $idcompany);
        if($query->num_rows()>0) {
            $c  = "";
            $jenisindustry = $query->result();
            foreach($jenisindustry as $row) {
                $c.="<option value=".$row->i_type_industry." >".$row->e_type_industry_name."</option>";
            }
            $kop  = "<option value=\"\">Pilih Jenis Partner".$c."</option>";
            echo json_encode(array(
                'kop'   => $kop
            ));
        }else{
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function getkategoripembelian(){
        $query = $this->mmaster->getkategoripembelian();
        if($query->num_rows()>0) {
            $c  = "";
            $kategoriproduct = $query->result();
            foreach($kategoriproduct as $row) {
                $c.="<option value=".$row->i_kode_kelompok." >".$row->e_nama."</option>";
            }
            // $kop  = "<option value=\"all\">Semua Kategori Barang".$c."</option>";
            $kop = $c;
            echo json_encode(array(
                'kop'   => $kop
            ));
        }else{
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    function data(){
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'bank'          => $this->mmaster->get_bank($idcompany),
            'typepajak'     => $this->mmaster->get_type_pajak(),
            'suppliergroup' => $this->mmaster->getsupplier_group($idcompany),
            'jenis_pph'     => $this->mmaster->get_jenis_pph()->result(),
            //'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company($idcompany)->result(),
            'jahit'         => $this->db->get('tr_kategori_jahit'),

        );


        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function status(){
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id=='') {
            $id = $this->uri->segment(4);
        }
        if ($id!='') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if(($this->db->trans_status()=== False)){
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status '.$this->global['title'].' Id : '.$id);
                echo json_encode($data);
            }
        }
    }

    public function getjenissupplier(){
            $isuppliergroup = $this->input->post('isuppliergroup');

        $query = $this->mmaster->getjenissupplier($isuppliergroup);
            if($query->num_rows()>0) {
                $c  = "";
                $spb = $query->result();
                foreach($spb as $row) {
                    $c.="<option value=".$row->i_type." >".$row->e_type_name."</option>";
                }
                $kop  = "<option value=\"\"> -- Pilih Jenis Barang Supplier -- ".$c."</option>";
                echo json_encode(array(
                    'kop'   => $kop
                ));
            }else{
                $kop  = "<option value=\"\">Data Kosong</option>";
                echo json_encode(array(
                    'kop'    => $kop,
                    'kosong' => 'kopong'
                ));
            }
    }

    public function jenismakloon(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');

        $this->db->select("a.i_type_makloon, a.e_type_makloon_name");
        $this->db->from("tr_type_makloon a");
        $this->db->where("a.e_type_makloon_name ilike '%$cari%'");
        $this->db->where("a.id_company", $idcompany);
        $this->db->order_by("a.i_type_makloon");
        $data = $this->db->get();
        foreach ($data->result() as $itype) {
            $filter[] = array(
                'id' => $itype->i_type_makloon,
                'text' => $itype->e_type_makloon_name,
            );
        }
        echo json_encode($filter);
    }

    public function getpusat(){
        $isuppliergroup = $this->input->post('isuppliergroup');
        $ilevelcompany  = $this->input->post('ilevelcompany');
        $idcompany  = $this->session->userdata('id_company');

        if($ilevelcompany == 'PLV01'){
            $query = $this->mmaster->getpusat($isuppliergroup,'PLV00', $idcompany);
            if($query->num_rows()>0) {
                $c      = "";
                $jenis  = $query->result();
                foreach($jenis as $row) {
                    $c.="<option value=".$row->i_kepala_pusat." >".$row->e_pusat."</option>";
                }
                // $kop  = "<option value=\"\"> -- Pilih Kepala Group -- ".$c."</option>";
                $kop = $c;
                echo json_encode(array(
                    'kop'   => $kop
                ));
            }else{
                $kop  = "<option value=\"\">Kepala Group Kosong</option>";
                echo json_encode(array(
                    'kop'    => $kop,
                    'kosong' => 'kopong'
                ));
            }
        }else{
            $kop  = "<option value=\"\"></option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_data($this->input->post('kode',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function cekkodeedit() {
        $data = $this->mmaster->cek_data_edit($this->input->post('kode',TRUE), $this->input->post('kodeold',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function simpan(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $isupplier              = $this->input->post('isupplier', TRUE);
        $isuppliergroup         = $this->input->post('isuppliergroup', TRUE);
        $isuppliername          = $this->input->post('isuppliername', TRUE);
        $isupplieraddres        = $this->input->post('isupplieraddres', TRUE);
        $isupplierpostalcode    = $this->input->post('isupplierpostalcode', TRUE);
        $isupplierphone         = $this->input->post('isupplierphone', TRUE);
        $isupplierfax           = $this->input->post('isupplierfax', TRUE);
        $isuppliernpwp          = $this->input->post('isuppliernpwp', TRUE);
        $esuppliernpwpname      = $this->input->post('esuppliernpwpname', TRUE);
        $esupplierownername     = $this->input->post('esupplierownername', TRUE);
        $ftipepajak             = $this->input->post('ftipepajak', TRUE);
        $isuppliertoplength     = $this->input->post('isuppliertoplength', TRUE);
        $ijenispembelian        = $this->input->post('ijenispembelian', TRUE);
        $isupplierpkp           = $this->input->post('isupplierpkp', TRUE);
        if (isset($isupplierpkp)) {
            $pkp='t';
        } else {
            $pkp='f';
        }
        $isuppliercity          = $this->input->post('isuppliercity', TRUE);
        $isuppliernpwpaddress   = $this->input->post('isuppliernpwpaddress', TRUE);
        $itypeindustry          = $this->input->post('itypeindustry', TRUE);
        $ilevelcompany          = $this->input->post('ilevelcompany', TRUE);
        $i_kategori_produk      = $this->input->post('ikategoriproduk[]', TRUE);
        $i_jenis_makloon        = $this->input->post('ijenismakloon[]', TRUE);
        $inorekening            = $this->input->post('inorekening', TRUE);
        $enamarekening          = $this->input->post('enamarekening', TRUE);
        $enamabank              = $this->input->post('ibank', TRUE);
        $isupplierdiskon        = $this->input->post('isupplierdiskon', TRUE);
        $ikepalapusat           = $this->input->post('ikepalapusat', TRUE);
        $inter_exter            = $this->input->post('inter_exter', TRUE);
        $idcompany              = $this->session->userdata('id_company');
        $e_supplier_origin      = _post('e_supplier_origin');
        $e_supplier_kelompok    = _post('e_supplier_kelompok');
        $jml                    = $this->input->post('jml', TRUE);

        $id_company_erp = $this->input->post('id_company_erp');
        $ntarif = $this->input->post('ntarif');
        $idjenispph = $this->input->post('idjenispph');

        $this->db->trans_begin();
        $this->mmaster->insert($isupplier, $isuppliername, $isupplieraddres, $esupplierownername, $isupplierphone, $isupplierfax, $isupplierpostalcode, $isuppliercity, $pkp, $ftipepajak, $isuppliernpwp, $esuppliernpwpname, $isuppliernpwpaddress, $isuppliertoplength, $isuppliergroup, $itypeindustry, $ilevelcompany, $enamabank, $inorekening, $enamarekening, $isupplierdiskon, $ikepalapusat, $idcompany, $this->input->post('jenis_pembelian', TRUE), $inter_exter, $id_company_erp, $ntarif, $idjenispph, $e_supplier_origin, $e_supplier_kelompok);

        if ($i_kategori_produk) {
            foreach($i_kategori_produk as $ikategoriproduk){
                    $ikategoriproduk = $ikategoriproduk;
                    $this->mmaster->insert_kelompokbarang($isupplier, $ikategoriproduk, $idcompany);
            }
        }

        if ($isuppliergroup == 'KTG02') {
            foreach($i_jenis_makloon as $ijenismakloon){
                $ijenismakloon = $ijenismakloon;
                $this->mmaster->insert_makloon($isupplier, $ijenismakloon, $idcompany);
            }
        }

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
                $data = array(
                'sukses'    => false,
                );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$isupplier);
            $data = array(
                'sukses' => true,
                'kode'   => $isupplier,
            );
        }

        $this->load->view('pesan', $data);
    }

    public function edit(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id             = $this->uri->segment(4);
        $isupplier      = $this->uri->segment(5);
        $isuppliergroup = $this->uri->segment(6);
        $ipusat         = $this->uri->segment(7);
        $ilevelcompany  = $this->uri->segment(8);
        $idcompany      = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $this->mmaster->get_data($id)->row(),
            'typeindustry'  => $this->mmaster->get_type_industry($idcompany)->result(),
            'levelcompany'  => $this->mmaster->get_level_company($idcompany)->result(),
            'bank'          => $this->mmaster->get_bank($idcompany),
            'typepajak'     => $this->mmaster->get_type_pajak(),
            'suppliergroup' => $this->mmaster->getsupplier_group($idcompany),
            'makloon'       => $this->mmaster->getmakloon($isupplier, $idcompany)->result(),
            'kategori'      => $this->mmaster->getbarang($isupplier, $idcompany)->result(),
            'kepalapusat'   => $this->mmaster->getpusat($isuppliergroup,$ilevelcompany, $idcompany)->result(),
            'jenis_pph'     => $this->mmaster->get_jenis_pph()->result(),
            'jahit'         => $this->db->get('tr_kategori_jahit'),
        );

        // var_dump($data['data']); die();

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function getbarangsupplier(){
        header("Content-Type: application/json", true);
        $isupplier     = $this->input->post('isupplier', FALSE);
        $query  = array(
            'detail' => $this->mmaster->getbarangsupplier($isupplier)->result_array()
        );
        echo json_encode($query);
    }

    public function delete()
    {
        $data = check_role($this->i_menu, 4);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $isupplier = $this->input->post('i_supplier', true);

        $this->db->trans_begin();
        $data = $this->mmaster->cancel($isupplier);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        }else {
            $this->db->trans_commit();
            $this->Logger->write('Cancel Supplier ' . $isupplier);
            echo json_encode($data);
        }
    }

    public function update(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id                     = $this->input->post('id', TRUE);
        $isupplierold           = $this->input->post('isupplierold', TRUE);
        $isupplier              = $this->input->post('isupplier', TRUE);
        $isuppliergroup         = $this->input->post('isuppliergroup', TRUE);
        $isuppliername          = $this->input->post('isuppliername', TRUE);
        $isupplieraddres        = $this->input->post('isupplieraddres', TRUE);
        $isupplierpostalcode    = $this->input->post('isupplierpostalcode', TRUE);
        $isupplierphone         = $this->input->post('isupplierphone', TRUE);
        $isupplierfax           = $this->input->post('isupplierfax', TRUE);
        $isuppliernpwp          = $this->input->post('isuppliernpwp', TRUE);
        $esuppliernpwpname      = $this->input->post('esuppliernpwpname', TRUE);
        $esupplierownername     = $this->input->post('esupplierownername', TRUE);
        $ftipepajak             = $this->input->post('ftipepajak', TRUE);
        $isuppliertoplength     = $this->input->post('isuppliertoplength', TRUE);
        $ijenispembelian        = $this->input->post('ijenispembelian', TRUE);
        $isupplierpkp           = $this->input->post('isupplierpkp', TRUE);
        if (isset($isupplierpkp)) {
            $pkp='t';
        } else {
            $pkp='f';
        }
        $isuppliercity          = $this->input->post('isuppliercity', TRUE);
        $isuppliernpwpaddress   = $this->input->post('isuppliernpwpaddress', TRUE);
        $itypeindustry          = $this->input->post('itypeindustry', TRUE);
        $ilevelcompany          = $this->input->post('ilevelcompany', TRUE);
        $i_kategori_produk      = $this->input->post('ikategoriproduk[]', TRUE);
        $i_jenis_makloon        = $this->input->post('ijenismakloon[]', TRUE);
        $inorekening            = $this->input->post('inorekening', TRUE);
        $enamarekening          = $this->input->post('enamarekening', TRUE);
        $enamabank              = $this->input->post('ibank', TRUE);
        $isupplierdiskon        = $this->input->post('isupplierdiskon', TRUE);
        $ikepalapusat           = $this->input->post('ikepalapusat', TRUE);
        $inter_exter            = $this->input->post('inter_exter', TRUE);
        $idcompany              = $this->session->userdata('id_company');
        $e_supplier_origin      = _post('e_supplier_origin');
        $e_supplier_kelompok    = _post('e_supplier_kelompok');
        $jml                    = $this->input->post('jml', TRUE);

        $id_company_erp = $this->input->post('id_company_erp');
        $ntarif = $this->input->post('ntarif');
        $idjenispph = $this->input->post('idjenispph');

        $this->db->trans_begin();
        $this->mmaster->deletedetail($isupplierold, $idcompany);
        $this->mmaster->update($id, $isupplierold, $isupplier, $isuppliername, $isupplieraddres, $esupplierownername, $isupplierphone, $isupplierfax, $isupplierpostalcode, $isuppliercity, $pkp, $ftipepajak, $isuppliernpwp, $esuppliernpwpname, $isuppliernpwpaddress, $isuppliertoplength, $isuppliergroup, $itypeindustry, $ilevelcompany, $enamabank, $inorekening, $enamarekening, $isupplierdiskon, $ikepalapusat, $idcompany, $this->input->post('jenis_pembelian', TRUE), $inter_exter, $id_company_erp, $ntarif, $idjenispph, $e_supplier_origin, $e_supplier_kelompok);

        if ($i_kategori_produk) {
            foreach($i_kategori_produk as $ikategoriproduk){
                $ikategoriproduk = $ikategoriproduk;
                $this->mmaster->insert_kelompokbarang($isupplier, $ikategoriproduk, $idcompany);
            }
        }

        if ($isuppliergroup == 'KTG02') {
            foreach($i_jenis_makloon as $ijenismakloon){
                $ijenismakloon = $ijenismakloon;
                $this->mmaster->insert_makloon($isupplier, $ijenismakloon, $idcompany);
            }
        }

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
                $data = array(
                'sukses'    => false,
                );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Update Data '.$this->global['title'].' Kode : '.$isupplier);
            $data = array(
                'sukses' => true,
                'kode'      => $isupplier,
            );
        }

        $this->load->view('pesan', $data);
    }


    public function view(){

        $id             = $this->uri->segment(4);
        $isupplier      = $this->uri->segment(5);
        $isuppliergroup = $this->uri->segment(6);
        $ipusat         = $this->uri->segment(7);
        $ilevelcompany  = $this->uri->segment(8);
        $idcompany      = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $this->mmaster->get_data($id)->row(),
            'typeindustry'  => $this->mmaster->get_type_industry($idcompany)->result(),
            'levelcompany'  => $this->mmaster->get_level_company($idcompany)->result(),
            'bank'          => $this->mmaster->get_bank($idcompany),
            'typepajak'     => $this->mmaster->get_type_pajak(),
            'suppliergroup' => $this->mmaster->getsupplier_group($idcompany),
            'makloon'       => $this->mmaster->getmakloon($isupplier, $idcompany)->result(),
            'kategori'      => $this->mmaster->getbarang($isupplier, $idcompany)->result(),
            'kepalapusat'   => $this->mmaster->getpusat($isuppliergroup,$ilevelcompany, $idcompany)->result(),
            'jahit'         => $this->db->get('tr_kategori_jahit'),
            'jenis_pph'     => $this->mmaster->get_jenis_pph()->result(),
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function get_list_perusahaan_erp(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));

        $data = $this->mmaster->get_list_perusahaan_erp($cari);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                    'text'  => "$row->name ($row->short)",
            );
        }
        echo json_encode($filter);
    }

    private function data_example()
    {
        return [
            [
                'Kode Supplier*' => 'MR22',
                'Nama Supplier*' => 'CV RULIS BHAKTI PERSADA',
                'Alamat*' => 'JL.SEKEPANJANG IV N0.171 RT.004/RW.011, CIKUTRA, CIBEUNYING KIDUL',
                'Nama Pemilik' => 'CV RULIS BHAKTI PERSADA',
                'Nomor Telepon' => '081312668568',
                'Fax' => '',
                'Kode Pos' => '',
                'Kota*' => 'BANDUNG',
                'PKP*' => FALSE,
                'Type Pajak*' => 'E',
                'Nomor NPWP' => '',
                'Nama NPWP' => '',
                'Alamat NPWP' => '',
                'TOP*' => 30,
                'Kategori Partner' => 'KTG02',
                'Jenis Partner' => '',
                'Level' => 'PERORANGAN',
                'Kode Bank' => 'BCA01',
                'Nomor Rekening 1' => '1488336699',
                'Nama Rekening 1' => 'CV RULIS BHAKTI PERSADA',
                'Diskon 1' => 0,
                'Kode Kepala Partner' => 'MJ05',
                'Jenis Pembelian' => 'credit',
                'Kategori Jahit' => 'Internal',
                'Kode Perusahaan ERP' => 'DSG',
                'Nominal Tarif PPh' => 1250000,
                'Nilai Tarif PPh' => 2.5,
                'Jenis PPh' => 'PPh Pasal 21',
                'Type Makloon' => 'MAKLOON PRINTING',
                'Kelompok Supplier (P/B/F)' => 'P',
                'Asal Supplier (I/L)' => 'I',
            ],
            [
                'Kode Supplier*' => 'MK01',
                'Nama Supplier*' => 'KABAWA KONVEKSI',
                'Alamat*' => 'JL. CIHANJUANG GG H. SYAFEL NO 134 RT 002 RW 019 CIBABAT, CIMAHI UTARA',
                'Nama Pemilik' => 'KARSITO SIMANUNGKALIT',
                'Nomor Telepon' => '081299731829',
                'Fax' => '',
                'Kode Pos' => '',
                'Kota*' => 'CIMAHI',
                'PKP*' => TRUE,
                'Type Pajak*' => 'I',
                'Nomor NPWP' => '04.364.223.494.22.000',
                'Nama NPWP' => 'KABAWA KONVEKSI',
                'Alamat NPWP' => 'JALAN OTTO ISKANDARDINATA NO 171 RT 000 RW 000 BALONG GEDE, REGOL',
                'TOP*' => 30,
                'Kategori Partner' => 'KTG01',
                'Jenis Partner' => '',
                'Level' => 'PERUSAHAAN',
                'Kode Bank' => 'BCA01',
                'Nomor Rekening 1' => '0088777860',
                'Nama Rekening 1' => 'KARSITO SIMANUNGKALIT',
                'Diskon 1' => 0,
                'Kode Kepala Partner' => 'MJ05',
                'Jenis Pembelian' => 'cash',
                'Kategori Jahit' => 'Eksternal',
                'Kode Perusahaan ERP' => 'TPN',
                'Nominal Tarif PPh' => 1250000,
                'Nilai Tarif PPh' => 2.5,
                'Jenis PPh' => 'PPh Pasal 21',
                'Type Makloon' => 'MAKLOON SUBLIM',
                'Kelompok Supplier (P/B/F)' => 'B',
                'Asal Supplier (I/L)' => 'L',
            ],
        ];
    }

    public function import()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'Import ' . $this->global['title'],
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformimport', $data);
    }

    public function export()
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
        $abjad = [];
        foreach (excelColumnRange('A', 'ZZ') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            $abjad[] = $columnID;
        }

        $data_example = $this->data_example();

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Generate Supplier ')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
            ->setCellValue('A5', '* Gunakan Kode Berdasarkan data di sheet referensi masing-masing master')
            ->setCellValue('A6', '* Kriteria kdoelang dengan nilai sama akan diabaikan')
            ;
        $spreadsheet->getActiveSheet()->mergeCells("A1:AE1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:AE2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:AE3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:AE4");
        $spreadsheet->getActiveSheet()->mergeCells("A5:AE5");
        $spreadsheet->getActiveSheet()->mergeCells("A6:AE6");

        $a = 0;
        foreach ($data_example[0] as $key => $value) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a].'7', $key);
            $a++;
        }

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:AE2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("A7:AE7")->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle("A7:AE7")->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getRowDimension(7)->setRowHeight(45);
        /** kasih contoh */
        foreach ($data_example as $key => $value) {
            $key = $key + 8;
            foreach($value as $kolom => $isi) {
                $kolom_index = array_search($kolom, array_keys($data_example[0]));
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($abjad[$kolom_index].$key, $isi);
            }
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:AE7');

        /** sheet bank sebagai referensi */
        $query = $this->mmaster->get_list_bank();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 1);
        /** sheet bank */

        /** sheet type_pajak sebagai referensi */
        $query = $this->mmaster->get_list_type_pajak();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 2);
        /** sheet type_pajak */

        /** sheet supplier group sebagai referensi */
        $query = $this->mmaster->get_list_supplier_group();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 3);
        /** sheet supplier group */

        /** sheet type industry sebagai referensi */
        $query = $this->mmaster->get_list_type_industry();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 4);
        /** sheet type industry */

        /** sheet level perusahaan sebagai referensi */
        $query = $this->mmaster->get_list_level_perusahaan();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 5);
        /** sheet level perusahaan */

        /** sheet kepala pusat sebagai referensi */
        $query = $this->mmaster->get_list_kepala_pusat();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 6);
        /** sheet kepala pusat */

        /** sheet kategori jahit sebagai referensi */
        $query = $this->mmaster->get_list_kategori_jahit();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 7);
        /** sheet kategori jahit */

        /** sheet company erp sebagai referensi */
        $query = $this->mmaster->get_list_company_erp();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 8);
        /** sheet company erp */

        /** sheet jenis pph sebagai referensi */
        $query = $this->mmaster->get_list_jenis_pph();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 9);
        /** sheet jenis pph */

        /** sheet type makloon sebagai referensi */
        $query = $this->mmaster->get_list_type_makloon();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 10);
        /** sheet type makloon */

        /** sheet Kelompok supplier sebagai referensi */
        $query = $this->mmaster->get_list_kelompok_supplier();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 11);
        /** sheet Kelompok supplier */

        /** sheet asal supplier sebagai referensi */
        $query = $this->mmaster->get_list_asal_supplier();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 12);
        /** sheet asal supplier */

        /** kembali ke sheet awal */
        $spreadsheet->setActiveSheetIndex(0);
        $spreadsheet->getActiveSheet()->setSelectedCell("A1");

        $spreadsheet->getActiveSheet()->getColumnDimension('Z')->setVisible(false);

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_upload_generate_supplier.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    private function referensi_sheet($spreadsheet, $abjad, $query, $sheetActive = 1)
    {
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle($query->title);

        $a = 0;
        $satu = 1;
        foreach(@json_decode($query->result)[0] as $key=>$row) {
            $sheet->setActiveSheetIndex($sheetActive)->setCellValue($abjad[$a].$satu, $key);
            $a++;
        }

        foreach (excelColumnRange('A', 'ZZ') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $kolom = 2;
        foreach (json_decode($query->result) as $key=>$row) {
            foreach($row as $k=>$v) {
                $col_index = array_search($k, array_keys((array) $row));
                $sheet
                    ->setActiveSheetIndex($sheetActive)
                    ->setCellValue($abjad[$col_index].$kolom, $v);
            }
            $kolom++;
        }

        $sheet->getActiveSheet()->getProtection()->setSheet(true);
        $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
    }

    public function upload_template()
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        if (!isset($_FILES['userfile']) || $_FILES['userfile']['error'] != 0) {
            echo "No file uploaded or upload error";
            return;
        }

        $ext = strtolower(pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['xls', 'xlsx'])) {
            echo "Invalid file type";
            return;
        }

        $upload_path = FCPATH . 'import/supplier/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0775, true);
        }

        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => '*', // kita handle manual
            'file_name'     => 'UPLOAD_SUPPLIER_' . date('Ymd_His') . '.' . $ext,
            'overwrite'     => false,
            'detect_mime'   => false
        ];

        $this->load->library('upload');
        $this->upload->initialize($config);

        if (!$this->upload->do_upload("userfile")) {
            echo '<pre>';
            print_r($_FILES);
            echo $this->upload->display_errors();
            return;
        }

        $data = $this->upload->data();

        $response = [
            'status'  => 'success',
            'message' => 'Upload berhasil',
            'file'    => $data['file_name']
        ];

        $inputFileName = $config['upload_path'] . $config['file_name'];
        // $spreadsheet   = IOFactory::load($inputFileName);
        $reader = new ReaderXlsx();
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('C');

        /** load data pndukukng */
        if ($this->data_bank == null || $this->data_type_pajak == null || $this->data_supplier_group == null || $this->data_type_industry == null || $this->data_level_perusahaan == null || $this->data_kepala_pusat == null || $this->data_kategori_jahit == null || $this->data_company_erp == null || $this->data_jenis_pph == null) {
            $this->init();
        }

        $data_valid = [];
        $data_invalid = [];
        $duplicate_excel = [];

        $activeSheet = $spreadsheet->getActiveSheet();

        $existing_supplier = $this->mmaster->get_all_supplier_exists($this->id_company)->result();

        $existing_supplier = array_column($existing_supplier, 'i_supplier');

        for ($n = 10; $n <= $hrow; $n++) {
            $_data = [
                'i_supplier' => strtoupper($activeSheet->getCell('A' . $n)->getValue()),
                'e_supplier_name' => strtoupper($activeSheet->getCell('B' . $n)->getValue()),
                'e_supplier_address' => strtoupper($activeSheet->getCell('C' . $n)->getValue()),
                'e_supplier_ownername' => strtoupper($activeSheet->getCell('D' . $n)->getValue()),
                'e_supplier_phone' => strtoupper($activeSheet->getCell('E' . $n)->getValue()),
                'e_supplier_fax' => strtoupper($activeSheet->getCell('F' . $n)->getValue()),
                'e_supplier_postalcode' => strtoupper($activeSheet->getCell('G' . $n)->getValue()),
                'e_supplier_city' => strtoupper($activeSheet->getCell('H' . $n)->getValue()),
                'f_pkp' => strtoupper($activeSheet->getCell('I' . $n)->getValue()),
                'i_type_pajak' => strtoupper($activeSheet->getCell('J' . $n)->getValue()),
                'i_supplier_npwp' => strtoupper($activeSheet->getCell('K' . $n)->getValue()),
                'e_npwp_name' => strtoupper($activeSheet->getCell('L' . $n)->getValue()),
                'e_npwp_address' => strtoupper($activeSheet->getCell('M' . $n)->getValue()),
                'n_supplier_toplength' => str_replace(',', '', strtoupper($activeSheet->getCell('N' . $n)->getValue())),
                'i_supplier_group' => strtoupper($activeSheet->getCell('O' . $n)->getValue()),
                'i_type_industry' => strtoupper($activeSheet->getCell('P' . $n)->getValue()),
                'i_level' => strtoupper($activeSheet->getCell('Q' . $n)->getValue()),
                'i_bank' => strtoupper($activeSheet->getCell('R' . $n)->getValue()),
                'i_no_rekening' => strtoupper($activeSheet->getCell('S' . $n)->getValue()),
                'e_nama_rekening' => strtoupper($activeSheet->getCell('T' . $n)->getValue()),
                'n_diskon' => str_replace(',', '', strtoupper($activeSheet->getCell('U' . $n)->getValue())),
                'i_kepala_pusat' => strtoupper($activeSheet->getCell('V' . $n)->getValue()),
                'id_company' => $this->id_company,
                'jenis_pembelian' => strtoupper($activeSheet->getCell('W' . $n)->getValue()),
                'id_kategori_jahit' => strtoupper($activeSheet->getCell('X' . $n)->getValue()),
                'id_company_erp' => strtoupper($activeSheet->getCell('Y' . $n)->getValue()),
                'v_tarif_pph' => strtoupper($activeSheet->getCell('Z' . $n)->getValue()),
                'n_tarif' => str_replace(',', '', strtoupper($activeSheet->getCell('AA' . $n)->getValue())),
                'id_jenis_pph' => strtoupper($activeSheet->getCell('AB' . $n)->getValue()),
                'id_type_makloon' => strtoupper($activeSheet->getCell('AC' . $n)->getValue()),
                'e_supplier_kelompok' => strtoupper($activeSheet->getCell('AD' . $n)->getValue()),
                'e_supplier_origin' => strtoupper($activeSheet->getCell('AE' . $n)->getValue()),
            ];

            if (empty(@$_data['i_supplier'])) {
                continue;
            }

            $is_item_valid = true;
            /** cek bank */
            if ($_data['i_bank'] != null && !array_key_exists($_data['i_bank'], $this->data_bank)) {
                $_data['errors'][] = 'i_bank';
                $is_item_valid = false;
            }

            /** cek type_pajak */
            if ($_data['i_type_pajak'] == null || !array_key_exists($_data['i_type_pajak'], $this->data_type_pajak)) {
                $_data['errors'][] = 'i_type_pajak';
                $is_item_valid = false;
            }

            /** cek supplier_group */
            if ($_data['i_supplier_group'] == null || !array_key_exists($_data['i_supplier_group'], $this->data_supplier_group)) {
                $_data['errors'][] = 'i_supplier_group';
                $is_item_valid = false;
            }

            /** cek type_industry */
            /* if ($_data['i_type_industry'] == null || !array_key_exists($_data['i_type_industry'], $this->data_type_industry)) {
                $_data['errors'][] = 'i_type_industry';
                $is_item_valid = false;
            } */

            /** cek level_perusahaan */
            if ($_data['i_level'] == null || !array_key_exists($_data['i_level'], $this->data_level_perusahaan)) {
                $_data['errors'][] = 'i_level';
                $is_item_valid = false;
            }

            /** cek kepala pusat */
            if ($_data['i_kepala_pusat'] != null && !array_key_exists($_data['i_kepala_pusat'], $this->data_kepala_pusat)) {
                $_data['errors'][] = 'i_kepala_pusat';
                $is_item_valid = false;
            }

            /** cek kategori jahit */
            if ($_data['id_kategori_jahit'] == null || !array_key_exists($_data['id_kategori_jahit'], $this->data_kategori_jahit)) {
                $_data['errors'][] = 'id_kategori_jahit';
                $is_item_valid = false;
            }

            /** cek kode company erp */
            if ($_data['id_company_erp'] != null && !array_key_exists($_data['id_company_erp'], $this->data_company_erp)) {
                $_data['errors'][] = 'id_company_erp';
                $is_item_valid = false;
            }

            /** cek kode jenis pph */
            if ($_data['id_jenis_pph'] != null && !array_key_exists($_data['id_jenis_pph'], $this->data_jenis_pph)) {
                $_data['errors'][] = 'id_jenis_pph';
                $is_item_valid = false;
            }

            /** cek kode type_makloon */
            if ($_data['id_type_makloon'] != null && !array_key_exists($_data['id_type_makloon'], $this->data_type_makloon)) {
                $_data['errors'][] = 'id_type_makloon';
                $is_item_valid = false;
            }

            /** cek supplier is exists */
            if (in_array($_data['i_supplier'], $existing_supplier)) {
                $_data['errors'][] = 'i_supplier';
                $is_item_valid = false;
            }

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_supplier'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($is_item_valid) {
                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }

        /* $data_valid = $this->remove_duplicate($data_valid);
        $data_invalid = $this->remove_duplicate($data_invalid); */

        if (!empty($data_valid)) {
            /* $this->db->trans_begin();
            $this->mmaster->upload_template($data_valid);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Generate Supplier, Company:' . $this->id_company);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
                $response['data'] = [
                    'data_valid' => $data_valid,
                    'data_invalid' => $data_invalid
                ];
            } */

            $response['status'] = 'success';
            $response['message'] = "Data uploaded successfully!";
            $response['data'] = [
                'data_valid' => $data_valid,
                'data_invalid' => $data_invalid
            ];
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
            $response['data'] = [
                'data_invalid' => $data_invalid
            ];
        }

        echo json_encode($response);
    }

    /*----------  SIMPAN DATA UPLOAD  ----------*/
    public function simpan_upload()
    {
        $data = check_role($this->i_menu, 9);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $data_valid = [];
        $data_invalid = [];
        $items = $this->input->post('items');
        foreach ($items as $n => $item) {
            $_data = [
                'i_supplier' => strtoupper($item['i_supplier']),
                'e_supplier_name' => strtoupper($item['e_supplier_name']),
                'e_supplier_address' => strtoupper($item['e_supplier_address']),
                'e_supplier_ownername' => strtoupper($item['e_supplier_ownername']),
                'e_supplier_phone' => strtoupper($item['e_supplier_phone']),
                'e_supplier_fax' => strtoupper($item['e_supplier_fax']),
                'e_supplier_postalcode' => strtoupper($item['e_supplier_postalcode']),
                'e_supplier_city' => strtoupper($item['e_supplier_city']),
                'f_pkp' => strtoupper($item['f_pkp']),
                'i_type_pajak' => strtoupper($item['i_type_pajak']),
                'i_supplier_npwp' => strtoupper($item['i_supplier_npwp']),
                'e_npwp_name' => strtoupper($item['e_npwp_name']),
                'e_npwp_address' => strtoupper($item['e_npwp_address']),
                'n_supplier_toplength' => strtoupper($item['n_supplier_toplength']),
                'i_supplier_group' => strtoupper($item['i_supplier_group']),
                'i_type_industry' => strtoupper($item['i_type_industry']),
                'i_level' => strtoupper($item['i_level']),
                'i_bank' => strtoupper($item['i_bank']),
                'i_no_rekening' => strtoupper($item['i_no_rekening']),
                'e_nama_rekening' => strtoupper($item['e_nama_rekening']),
                'n_diskon' => strtoupper($item['n_diskon']),
                'i_kepala_pusat' => strtoupper($item['i_kepala_pusat']),
                'id_company' => $this->id_company,
                'jenis_pembelian' => strtoupper($item['jenis_pembelian']),
                'id_kategori_jahit' => strtoupper($item['id_kategori_jahit']),
                'id_company_erp' => strtoupper($item['id_company_erp']),
                'v_tarif_pph' => strtoupper($item['v_tarif_pph']),
                'n_tarif' => strtoupper($item['n_tarif']),
                'id_jenis_pph' => strtoupper($item['id_jenis_pph']),
                'id_type_makloon' => strtoupper($item['id_type_makloon']),
                'e_supplier_kelompok' => strtoupper($item['e_supplier_kelompok']),
                'e_supplier_origin' => strtoupper($item['e_supplier_origin'])
            ];
            $data_valid[] = $_data;
        }

        if (!empty($data_valid)) {
            $this->db->trans_begin();
            $this->mmaster->simpan_upload($data_valid);
            $this->mmaster->restart_sequence();

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Generate Supplier, Company:' . $this->id_company);

                $response['status'] = 'success';
                $response['message'] = "Data uploaded successfully!";
                $response['data'] = [
                    'data_valid' => $data_valid,
                    'data_invalid' => $data_invalid
                ];
            }
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
            $response['data'] = [
                'data_invalid' => $data_invalid
            ];
        }

        echo json_encode($response);
    }

    private function remove_duplicate($data)
    {
        $grouped = [];

        foreach ($data as $row) {

            $key = json_encode([
                $row['i_supplier'],
            ]);

            if (!isset($grouped[$key])) {
                // pertama kali ketemu → simpan semua data
                $grouped[$key] = $row;
            }
        }

        // reset index numeric
        $result = array_values($grouped);

        return $result;
    }
}
/* End of file Cform.php */
