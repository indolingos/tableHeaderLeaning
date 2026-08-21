<?php
defined('BASEPATH') OR exit('No direct script access allowed');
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

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010220';
   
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

        $this->load->model($this->global['folder'].'/mmaster');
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

    function data(){
		echo $this->mmaster->data($this->i_menu, $this->global['folder']);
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
    
    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $username  = $this->session->userdata('username');
        $idcompany = $this->session->userdata('id_company');

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => "Tambah ".$this->global['title'],
            'title_list'        => 'List '.$this->global['title'],
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function getgroup(){
        $filter = [];
        $idcompany = $this->session->userdata('id_company');
        $cari      = str_replace("'", "", $this->input->get('q'));
        $data      = $this->mmaster->getgroup($cari, $idcompany);
        if ($data->num_rows()>0) {
            foreach($data->result() as  $igroup){
                $filter[] = array(
                    'id'   => $igroup->i_kode_group_barang,  
                    'text' => $igroup->e_nama_group_barang,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,  
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function get_satuan_konversi(){
        $filter = [];
        $idcompany = $this->session->userdata('id_company');
        $cari      = str_replace("'", "", $this->input->get('q'));
        $data      = $this->mmaster->get_satuan_konversi($cari, $idcompany);
        if ($data->num_rows()>0) {
            foreach($data->result() as $row){
                $filter[] = array(
                    'id'   => $row->i_satuan_code,  
                    'text' => $row->e_satuan_name,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,  
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function getkategori(){
        $filter = [];
        $cari      = str_replace("'", "", $this->input->get('q'));
        $igroup    = $this->input->get('igroup');
        $idcompany = $this->session->userdata('id_company');

        $data   = $this->mmaster->getkategori($cari, $igroup, $idcompany);
        if ($data->num_rows()>0) {
            foreach($data->result() as $row){
                $filter[] = array(
                    'id'   => $row->i_kode_kelompok,  
                    'text' => $row->e_nama_kelompok,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,  
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function getjenis(){
        $filter = [];
        $cari      = str_replace("'", "", $this->input->get('q'));
        $idcompany = $this->session->userdata('id_company');
        $ikategori    = $this->input->get('ikategori');

        $data   = $this->mmaster->getjenis($cari, $ikategori, $idcompany);
        if ($data->num_rows()>0) {
            foreach($data->result() as $row){
                $filter[] = array(
                    'id'   => $row->i_type_code,  
                    'text' => $row->e_type_name,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,  
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }
    
    public function style(){
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->style($cari, $idcompany);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->i_style,  
                'text' => $key->e_style_name,
            );
        }          
        echo json_encode($filter);
    }

    public function brand(){
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->brand($cari, $idcompany);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->i_brand,  
                'text' => $key->e_brand_name
            );
        }          
        echo json_encode($filter);
    }

    public function satuan(){
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->satuan($cari, $idcompany);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->i_satuan_code,  
                'text' => $key->e_satuan_name,
            );
        }          
        echo json_encode($filter);
    }

    public function supplier(){
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->supplier($cari, $idcompany);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->i_supplier,  
                'text' => "$key->i_supplier - $key->e_supplier_name",
            );
        }          
        echo json_encode($filter);
    }

    public function statusproduksi(){
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $data = $this->mmaster->statusproduksi($cari);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->i_status_produksi,  
                'text' => $key->e_status_produksi,
            );
        }          
        echo json_encode($filter);
    }

    public function divisi(){
        $filter = [];
        $cari       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');
        $data = $this->mmaster->divisi($cari, $idcompany);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->i_kode_divisi,  
                'text' => $key->e_nama_divisi,
            );
        }          
        echo json_encode($filter);
    }

    public function cekkode(){
        $kode = $this->input->post('kode');
        $idcompany  = $this->session->userdata('id_company');
        $query = $this->mmaster->cekkode($kode, $idcompany);
        if($query->num_rows() > 0){
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function getkode(){
        $ijenisbrg = $this->input->post('ijenisbrg', TRUE);
        if ($ijenisbrg != '') {
            $ikode      = $this->mmaster->getkode($ijenisbrg);
            if($ikode != null || $ikode != ''){                
                $awal  =  substr($ikode, 0, 3);
                $akhir = (substr($ikode, 3, 4))+1;
                switch(strlen($akhir)) {
                    case "1": $akhir_new = "000".$akhir;
                    break;
                    case "2": $akhir_new = "00".$akhir;
                    break;  
                    case "3": $akhir_new = "0".$akhir;
                    break;
                    case "4": $akhir_new = $akhir;
                    break;  
                }
                $ikode_new = "$awal".$akhir_new;
            }else{
                $ikode_new = '';
            }
        }
        echo json_encode($ikode_new);
    }

    public function simpan(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id_company = $this->session->userdata('id_company');
        $id_material = $this->input->post('id_material');
        $e_remark = $this->input->post('e_remark');
        /* @params $item Array */
        $all_item = $this->input->post('item');
        
        if ($this->mmaster->is_exist($id_material, $id_company)) {
            return $this->load->view('pesan', [
                'sukses' => false,
            ]);  
        }
        
        $this->db->trans_begin();
        // returning new id_material
        $this->mmaster->insert($id_material, $e_remark, $id_company);
        $insert_id = $this->db->insert_id();

        foreach ($all_item as $item) {
            $id_material = $item['id_material'];
            $n_persen = $item['n_persen'];
            $e_remark = $item['e_remark'];
            $this->mmaster->insert_item($insert_id, $id_material, $n_persen, $e_remark);
        }                          

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$insert_id);
            $data = array(
                'sukses'    => true,
                'kode'      => $insert_id
            );
        }

        $this->load->view('pesan', $data);  
    }

    public function edit(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment(4);
        $igroupbrg  = $this->uri->segment(5);
        $ikategori  = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => "Edit ".$this->global['title'],
            'title_list'        => 'List '.$this->global['title'],
            'data'              => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'            => $this->mmaster->cek_data_detail($id, $idcompany),
            'bisbisan'          => $this->mmaster->cek_data_detail_bisbisan($id, $idcompany),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $id = $this->input->post('id', TRUE);
        $id_company = $this->session->userdata('id_company');
        $id_material = $this->input->post('id_material');
        $e_remark = $this->input->post('e_remark');
        /* @params $item Array */
        $all_item = $this->input->post('item');
        
        $this->db->trans_begin();
        // returning new id_material
        $this->mmaster->update($id, $id_material, $e_remark, $id_company);

        $this->mmaster->delete_item($id);

        foreach ($all_item as $item) {
            $id_material = $item['id_material'];
            $n_persen = $item['n_persen'];
            $e_remark = $item['e_remark'];
            $this->mmaster->insert_item($id, $id_material, $n_persen, $e_remark);
        }                          

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$id);
            $data = array(
                'sukses'    => true,
                'kode'      => $id
            );
        }

        $this->load->view('pesan', $data);  
    }


    public function view(){
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        } 

        $id = $this->uri->segment(4);
        $idcompany = $this->session->userdata('id_company');

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => "View ".$this->global['title'],
            'title_list'        => 'List '.$this->global['title'],
            'data'              => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'            => $this->mmaster->cek_data_detail($id, $idcompany)
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function get_material_benang(){
        $filter = [];
        $cari      = str_replace("'", "", $this->input->get('q'));
        $idcompany = $this->session->userdata('id_company');

        $data   = $this->mmaster->get_material_benang($cari, $idcompany);
        if ($data->num_rows()>0) {
            foreach($data->result() as $row){
                $filter[] = array(
                    'id'   => $row->id,  
                    'text' => "$row->i_material - $row->e_material_name",
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,  
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function get_material(){
        $id_company = $this->session->userdata('id_company');
        $cari = str_replace("'", "", $this->input->get('q'));
        $id_material = $this->input->post('id_material)');
        
        $filter = [];
        $data = $this->mmaster->get_material($cari, $id_company, $id_material);
        if ($data->num_rows()>0) {
            foreach($data->result() as $row){
                $filter[] = array(
                    'id'   => $row->id,  
                    'text' => "$row->i_material - $row->e_material_name",
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,  
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }
    

}

/* End of file Cform.php */