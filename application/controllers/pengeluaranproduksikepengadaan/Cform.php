<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2050303';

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
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'].'/mmaster');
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
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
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
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "STB-".date('ym')."-000001",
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
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    public function partner(){
        $filter = [];
        $data = $this->mmaster->partner(str_replace("'","",$this->input->get('q')));
        if ($data->num_rows()>0) {
            foreach($data->result() as $key){
                $filter[] = array(
                    'id'   => $key->id,  
                    'text' => $key->e_name,
                );
            }   
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data Partner di Memo"
            );
        }
        echo json_encode($filter);
    }

    public function referensi(){
        $filter = [];
        $partner     = $this->input->get('ipartner', TRUE);        
        if ($partner != '' || $partner != null) {
            $data   = $this->mmaster->referensi(str_replace("'","",$this->input->get('q')), $partner);            
            if ($data->num_rows()>0) {
                foreach($data->result() as $key){
                    $filter[] = array(
                        'id'   => $key->id,  
                        'text' => $key->i_document,
                    );
                }   
            }else{
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data"
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Pilih Partner Terlebih Dahulu!"
            );   
        }
        echo json_encode($filter);
    }

    public function getdetailrefeks(){
        header("Content-Type: application/json", true);
        $id     = $this->input->post('id');

        $query  = array(
            'head'   => $this->mmaster->getdetailrefeks($id)->row(),
            'detail' => $this->mmaster->getdetailrefeks($id)->result_array()
        );
        echo json_encode($query);  
    }

    public function simpan(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $ibagian    = $this->input->post("ibagian", TRUE);
        $ikeluar    = $this->input->post("ikeluar", TRUE);
        $dkeluar    = $this->input->post("dkeluar",TRUE);
        if ($dkeluar) {
            $tmp = explode('-', $dkeluar);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $datekeluar = $year . '-' . $month . '-' . $day;
        }
        $imemo      = $this->input->post('imemo', TRUE);
        $partner    = $this->input->post('ipartner', TRUE);   
        $eremark    = $this->input->post('eremark', TRUE);
        $jml        = $this->input->post('jml', TRUE); 
        $id         = $this->mmaster->runningid();

        $i_material        = $this->input->post('idmaterial[]', TRUE);    
        $n_quantity_memo   = $this->input->post('nquantitymemo[]', TRUE);
        $n_sisa            = $this->input->post('sisa[]', TRUE);
        $n_quantity        = str_replace(',','',$this->input->post('nquantity[]', TRUE));
        $e_desc            = $this->input->post('edesc[]', TRUE); 

        if ($ikeluar!='' && $jml>0) {        
            $this->db->trans_begin();
            $this->mmaster->insertheader($id, $ibagian, $ikeluar, $datekeluar, $imemo, $partner, $eremark);

            $no = 0;
            foreach ($i_material as $imaterial) {
                $imaterial     = $imaterial;
                $nquantitymemo = $n_quantity_memo[$no];
                $nsisa         = $n_sisa[$no];
                $nquantity     = $n_quantity[$no];
                $edesc         = $e_desc[$no];    
                
                 $this->mmaster->insertdetail($id, $imaterial, $nquantitymemo, $nsisa, $nquantity, $edesc, $imemo);

                 $no++;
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
                    'kode'   => $ikeluar,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan2', $data); 
    }

    public function changestatus(){

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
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

    public function edit(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'number'        => "STB-".date('ym')."-000001",
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id)->result(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $ibagian    = $this->input->post("ibagian", TRUE);
        $id         = $this->input->post("id", TRUE);
        $ikeluar    = $this->input->post("ikeluar", TRUE);
        $dkeluar    = $this->input->post("dkeluar",true);
        if ($dkeluar) {
            $tmp    = explode('-', $dkeluar);
            $day    = $tmp[0];
            $month  = $tmp[1];
            $year   = $tmp[2];
            $datekeluar = $year . '-' . $month . '-' . $day;
        }
        $dback = $this->input->post("dback",true);
        if ($dback) {
            $tmp    = explode('-', $dback);
            $day    = $tmp[0];
            $month  = $tmp[1];
            $year   = $tmp[2];
            $dateback = $year . '-' . $month . '-' . $day;
        }
        $imemo      = $this->input->post('imemo', TRUE);
        $partner    = $this->input->post('ipartner', TRUE);   
        $eremark    = $this->input->post('eremark', TRUE);
        $jml        = $this->input->post('jml', TRUE);

        $i_material        = $this->input->post('idmaterial[]', TRUE);    
        $n_quantity_memo   = $this->input->post('nquantitymemo[]', TRUE);
        $n_sisa            = $this->input->post('sisa[]', TRUE);
        $n_quantity        = str_replace(',','',$this->input->post('nquantity[]', TRUE));
        $e_desc            = $this->input->post('edesc[]', TRUE); 

        $this->db->trans_begin();
        $this->mmaster->updateheader($id, $ibagian, $ikeluar, $datekeluar, $imemo,  $partner, $eremark);
        $this->mmaster->deletedetail($id);
            $no = 0;
            foreach ($i_material as $imaterial) {
                $imaterial     = $imaterial;
                $nquantitymemo = $n_quantity_memo[$no];
                $nsisa         = $n_sisa[$no];
                $nquantity     = $n_quantity[$no];
                $edesc         = $e_desc[$no];    
                
                 $this->mmaster->insertdetail($id, $imaterial, $nquantitymemo, $nsisa, $nquantity, $edesc, $imemo);

                 $no++;
            }
            if ($this->db->trans_status() === FALSE){
                $this->db->trans_rollback();
                    $data = array(
                        'sukses'    => false,
                        
                    );
            }else{
                $this->db->trans_commit();
                $this->Logger->write('Update Data '.$this->global['title'].' Kode : '.$ikeluar);
                $data = array(
                    'sukses' => true,
                    'kode'   => $ikeluar,
                    'id'     => $id
                );
        }
        $this->load->view('pesan2', $data);
    }

    public function view(){
        $data = check_role($this->i_menu, 2);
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
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id)->result(),
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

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
            'title'         => "Approve ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id)->result(),
            );
    
            $this->Logger->write('Membuka Menu Approve '.$this->global['title']);
    
            $this->load->view($this->global['folder'].'/vformapprove', $data);
    }
}
/* End of file Cform.php */