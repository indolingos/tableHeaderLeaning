<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2050138';

    protected $is_superadmin = false;

    public $KODE_DOKUMEN = 'BBK';
    public $TIPE_GUDANG_JADI = '04';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title']  = $data[0]['e_menu'];

        $this->load->library('fungsi');
        $this->load->model($this->global['folder'].'/mmaster');

        if ($this->username == 'superadmin_erp') {
            $this->is_superadmin = true;
        }
    }
    

    public function index(){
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
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => 'List Nota Pembelian',
            'dfrom'         => date('d-m-Y', strtotime($dfrom)),
            'dto'           => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    public function data(){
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

    public function changestatus(){

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level && !$this->is_superadmin) {
                echo json_encode('level');
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode (false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'dfrom' => $this->uri->segment(4),
            'dto' => $this->uri->segment(5),
            'bagian' => $this->mmaster->bagian()->result(),
            'bagian_tujuan' => $this->mmaster->bagian_tujuan($idcompany, null)->result(), // override by ajax
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function cekkode(){
        $data = $this->mmaster->cek_kode($this->input->post('kode',TRUE),$this->input->post('ibagian',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function number(){
        $number = "";
        if ($this->input->post('d_document', TRUE) != '') {
            $d_document = $this->input->post('d_document', TRUE);
            $i_bagian = $this->input->post('i_bagian');
            $number = $this->mmaster->generate_nomor_dokumen($d_document, $i_bagian);
        }
        echo json_encode($number);
    }

    public function dataproduct(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->dataproduct($cari);
        foreach($data->result() as $product){       
            $filter[] = array(
                'id'    => $product->id,
                'name'  => $product->e_product_basename,
                'text'  => "$product->i_product_base - $product->e_product_basename - $product->e_color_name $product->e_size_remark",
            );
        }   
        echo json_encode($filter);
    }

    public function data_material(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $i_bagian = $this->input->get('i_bagian');
        $data = $this->mmaster->data_material($i_bagian, $cari);
        foreach($data->result() as $row){       
            $filter[] = array(
                'id'    => $row->id,
                'name'  => "$row->i_material - $row->e_material_name",
                'text'  => "$row->i_material - $row->e_material_name",
                'userdata' => $row
            );
        }   
        echo json_encode($filter);
    }

    public function bagian(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $xbagian = strtoupper($this->input->get('xbagian'));
        $data = $this->mmaster->bagian_cari($cari);
        foreach($data->result() as $row){       
            $filter[] = array(
                'id'    => $row->i_bagian,
                'name'  => $row->e_bagian_name,
                'text'  => $row->e_bagian_name,
            );
        }   
        echo json_encode($filter);
    }

    public function getstok(){
        header("Content-Type: application/json", true);
        $produk = $this->input->post('idproduct');
        $bagian = $this->input->post('ibagian');
        $data = $this->mmaster->getstok($produk,$bagian);

        echo json_encode($data->row());
    }

    public function getproduct(){
        header("Content-Type: application/json", true);
        $data = $this->mmaster->getproduct($this->input->post('eproduct'));

        echo json_encode($data->result_array());
    }

    public function simpan(){
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        $d_document = date('Y-m-d', strtotime($d_document));        
        // $i_document = $this->input->post('i_document', TRUE);
        /** re-generate */
        $i_document = $this->mmaster->generate_nomor_dokumen($d_document, $i_bagian);
        
        $id_supplier = $this->input->post('id_supplier', TRUE);
        $id_document_ref = $this->input->post('id_document_ref', TRUE);

        $e_remark = $this->input->post('e_remark', TRUE);
        
        /** array */
        $items = $this->input->post('items', TRUE);

        $this->db->trans_begin();
        
        $this->mmaster->insert_header($this->id_company, $i_document, $d_document, $i_bagian, $id_supplier, $id_document_ref, $e_remark);
        $insert_id = $this->db->insert_id();
        
        foreach ($items as $item) {
            $id_product_base = $item['id_product_base'];
            $n_quantity = $item['n_quantity'];
            $e_remark = $item['e_remark'];

            $this->mmaster->insert_detail($insert_id, $id_product_base, $n_quantity, $e_remark);
        }    

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,                    
                );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$i_document);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $insert_id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function edit(){
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->get_header($id)->row(),
            'detail'        => $this->mmaster->get_detail($id)->result(), 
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
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        $d_document = date('Y-m-d', strtotime($d_document));
        $i_document = $this->input->post('i_document', TRUE);
        $id_supplier = $this->input->post('id_supplier', TRUE);
        $id_document_ref = $this->input->post('id_document_ref', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);

        /** array */
        $items = $this->input->post('items', TRUE);

        $this->db->trans_begin();
        
        $this->mmaster->update_header($id, $this->id_company, $i_document, $d_document, $i_bagian, $id_supplier, $id_document_ref, $e_remark);
        $this->mmaster->delete_detail($id);
        
        foreach ($items as $item) {
            $id_product_base = $item['id_product_base'];
            $n_quantity = $item['n_quantity'];
            $e_remark = $item['e_remark'];

            $this->mmaster->insert_detail($id, $id_product_base, $n_quantity, $e_remark);
        }    

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,
                    
                );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$i_document);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function view(){
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment('4');
        $dfrom = $this->uri->segment('5');
        $dto = $this->uri->segment('6');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'id' => $id,
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->get_header($id)->row(),
            'detail' => $this->mmaster->get_detail($id)->result(),
        );        

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformview', $data);
    }
   
    public function approval(){
       $data = check_role($this->i_menu, 7);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->get_header($id, $idcompany)->row(),
            'detail'        => $this->mmaster->get_detail($id, $idcompany)->result(), 
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformapprove', $data);
    }

    public function cetak()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        
        $data = [ 
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'id' => $id,
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->get_header($id)->row(),
            'datadetail' => $this->mmaster->get_detail($id)->result(),
            'company' => $this->mmaster->session_company()->row(),
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function updateprint()
    {
        $id = $this->input->post('id', true);
        $this->db->trans_begin();
        $this->mmaster->updateprint($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo 'fail';
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Print ' . $this->global['folder'] . ' Id : ' . $id);
            echo $id;
        } 
    }

    public function cetak_ulang()
    {
        $response = [
            'status' => 'error',
            'message' => 'An error occured'
        ];

        $id = $this->input->post('id', true);
        $this->db->trans_begin();
        $this->mmaster->cetak_ulang($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Cetak Ulang ' . $this->global['folder'] . ' Id : ' . $id);
            
            $response['status'] = 'success';
            $response['message'] = 'Cetak ulang berhasil';
        } 

        echo json_encode($response);
    }
    
    public function list_pengirim()
    {
        $filter = [];
        
        $q = $this->input->get('q');
        $i_bagian = $this->input->get('i_bagian');
        
        if ($i_bagian != null) {
            $data = $this->mmaster->bagian_tujuan($this->id_company, $q, $i_bagian);
            foreach($data->result() as $bagian){       
                $filter[] = array(
                    'id'    => "$bagian->id",
                    'text'  => $bagian->e_bagian_name,
                    'name'  => $bagian->name,
                );    
            }              
        }

        echo json_encode($filter);
    }

    public function list_document_ref()
    {
        $filter = [];
        
        $q = $this->input->get('q');
        $i_bagian = $this->input->get('i_bagian');
        $id_bagian_tujuan = $this->input->get('id_bagian_tujuan');
        
        if ($id_bagian_tujuan != null) {
            $data = $this->mmaster->list_document_ref($this->id_company, $q, $i_bagian, $id_bagian_tujuan);
            foreach($data->result() as $row){
                $filter[] = array(
                    'id'    => $row->id,
                    'text'  => "$row->i_document | $row->e_remark",
                    'userdata' => $row
                );
            }              
        }

        echo json_encode($filter);
    }

    public function get_document_ref()
    {
        $response = [
            'status' => 'error',
            'message' => 'An error occured',
            'data' => []
        ];

        $id = $this->input->post('id_document_ref');
        $id_bagian_tujuan = $this->input->post('id_bagian_tujuan');
        $query = $this->mmaster->get_document_ref($id, $id_bagian_tujuan);
        if ($query->num_rows() >= 1) {
            $response['data'] = $query->result_array();
            $response['status'] = 'success';
            $response['message'] = '';
        }        

        echo json_encode($response);

    }

    public function index_ref() 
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
        $id_supplier = $this->input->post('id_supplier', TRUE);
        if ($id_supplier == '') {
            $id_supplier = $this->uri->segment(6);
            if ($id_supplier == '') {
                $id_supplier = 'ALL';
            }
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'id_supplier' => $id_supplier,
            'list_supplier' => $this->mmaster->get_list_supplier()
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformref', $data);
    }

    public function data_referensi()
    {
        $dfrom = $this->uri->segment(4);
        $dfrom = date('Y-m-d', strtotime($dfrom));

        $dto = $this->uri->segment(5);
        $dto = date('Y-m-d', strtotime($dto));

        $id_supplier = $this->uri->segment(6);

        echo $this->mmaster->data_referensi($dfrom, $dto, $id_supplier);
    }

    public function data_referensi_proses()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = $this->uri->segment(6);
        $dto = date('Y-m-d', strtotime($dto));

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'id' => $id,
            'data' => $this->mmaster->get_ref_header($id)->row(),
            'detail' => $this->mmaster->get_ref_detail($id)->result(), 
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

}
/* End of file Cform.php */