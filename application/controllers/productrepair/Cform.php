<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2090611';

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
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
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

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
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
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "STB-".date('ym')."-0001",
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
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
            // $thbl = date('ym', strtotime($this->input->post('tgl', TRUE)));
            // $tahun = date('Y', strtotime($this->input->post('tgl', TRUE)));
            $ibagian = $this->input->post('ibagian', TRUE);
            $itujuan = $this->input->post('itujuan', TRUE);
            
            // $number = $this->mmaster->runningnumber($thbl, $tahun, $ibagian, $itujuan);
            $number = $this->mmaster->generate_nomor_dokumen($ibagian, $itujuan);
        }
        echo json_encode($number);
    }

    public function dataproduct(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $itujuan = $this->input->get('itujuan');
        $data = $this->mmaster->dataproduct($cari, $itujuan);
        foreach($data->result() as $product){       
            $filter[] = array(
                'id'    => $product->id,
                'name'  => $product->e_product_basename,
                'text'  => $product->i_product_base.' - '.$product->e_product_basename.' - '.$product->e_color_name . ' ' . $product->e_size_remark,
            );
        }   
        echo json_encode($filter);
    }  

    public function data_product_penerimaan()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $id_bagian = $this->input->get('id_bagian');

        $data = $this->mmaster->data_product_penerimaan($cari, $id_bagian);
        foreach($data->result() as $product){       
            $filter[] = [
                'id'    => $product->id,
                'text'  => $product->i_product_base.' - '.$product->e_product_basename.' - '.$product->e_color_name,
                'userdata' => [
                    'i_product_base' => $product->i_product_base,
                    'e_product_base_name' => $product->e_product_basename,
                    'e_color_name' => $product->e_color_name
                ]
            ];
        }   
        echo json_encode($filter);
    }

    public function getproduct(){
        header("Content-Type: application/json", true);
        $eproduct = $this->input->post('eproduct');
        if (!$eproduct) {
            return;
        } 

        $data = $this->mmaster->getproduct($this->input->post('eproduct'));

        echo json_encode($data->result_array());
    }

    public function getstok(){
        header("Content-Type: application/json", true);
        $id_product = $this->input->post('id_product');
        $id_bagian = $this->input->post('id_bagian');
        if (!$id_product) {
            return;
        }

        $data = $this->mmaster->getstok($id_product, $id_bagian);

        echo json_encode($data->row());
    }

    public function __simpan(){
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $ibagian     = $this->input->post('ibagian', TRUE);
        $ibonk       = $this->input->post('ibonk', TRUE);
        $dbonk       = $this->input->post('dbonk', TRUE);
        if($dbonk){
             $tmp   = explode('-', $dbonk);
             $day   = $tmp[0];
             $month = $tmp[1];
             $year  = $tmp[2];
             $yearmonth = $year.$month;
             $datebonk  = $year.'-'.$month.'-'.$day;
        }
        
        $itujuan      = $this->input->post('itujuan', TRUE);
        $ijenis       = $this->input->post('ijenis',TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        $jml_item     = $this->input->post('jml_item', TRUE);
        $id           = $this->mmaster->runningid();

        $i_product    = $this->input->post('idproduct[]',TRUE);
        $i_color      = $this->input->post('idcolorproduct[]',TRUE);
        $n_qtyproduct = $this->input->post('nquantity[]',TRUE);
        $n_qtyproduct = str_replace(',','',$n_qtyproduct);
        $e_desc       = $this->input->post('edesc[]',TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$ibonk);
        $this->mmaster->insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark);  
        // echo json_encode([$id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark]);  
        
        $no=count($i_product)-1;;
        $no2 = 1;
        for ($a = $no; $a>=0; $a--) {  
            $iproduct    = $i_product[$a];
            $icolor      = $i_color[$a];
            $nqtyproduct = $n_qtyproduct[$a];
            $edesc       = $e_desc[$a];
            if($nqtyproduct != 0 && $nqtyproduct != null){
                $this->mmaster->insertdetail($id, $iproduct, $icolor, $nqtyproduct, $edesc); 
                // echo json_encode([$id, $iproduct, $icolor, $nqtyproduct, $edesc]); 
            }
            $iditem = $this->mmaster->runningiditem();
            for($i = 1; $i <= $jml_item; $i++) {
                $eproduct_bundle = $this->input->post("eproduct_bundle$no2$i");
                $n_qty_bundle = $this->input->post("n_qty_bundle$no2$i");
                if(($eproduct_bundle != '' && $n_qty_bundle != 0) || ($eproduct_bundle != null && $n_qty_bundle != null)) {
                    $this->mmaster->insertbundling($id, $iditem, $eproduct_bundle, $n_qty_bundle);
                    // echo json_encode([$id, $iditem, $eproduct_bundle, $n_qty_bundle]);
                }
            }
            // $no++;
            $no2++;
        }

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,
                    
                );
        }else{
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $ibonk,
                'id'     => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_bagian = $this->input->post('id_bagian');
        // $i_document = $this->input->post('i_document');
        $i_document = $this->mmaster->generate_nomor_dokumen($id_bagian);

        $d_document = $this->input->post('d_document');
        /** reformat tanggal */
        $d_document = formatYmd($d_document);
        $e_remark = $this->input->post('e_remark');
        $items = $this->input->post('items');

        $result = [
            'sukses' => false,
            'kode' => '-',
            'id' => '-'
        ];

        /** insert table */
        $this->db->trans_begin();            
        $this->mmaster->insert_product_repair($id_bagian, $i_document, $d_document, $e_remark);

        $insert_id = $this->db->insert_id();

        foreach ($items as $item) {
            $id_product_repair = $insert_id;
            $id_product_base = $item['id_product'];
            $n_quantity = $item['n_quantity'];
            $e_remark = $item['e_remark'];
            $this->mmaster->insert_product_repair_item($id_product_repair, $id_product_base, $n_quantity, $e_remark);
        }        
            
        if ($this->db->trans_status()) {
            $this->db->trans_commit();
            $result = [
                'sukses' => true,
                'kode' => $i_document,
                'id' => $insert_id
            ];
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $insert_id);
        } else {
            $this->db->trans_rollback();
        }
        
        $this->load->view('pesan2', $result);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id');
        $id_bagian = $this->input->post('id_bagian');
        $i_document = $this->input->post('i_document');
        $d_document = $this->input->post('d_document');
        /** reformat tanggal */
        $d_document = formatYmd($d_document);
        $e_remark = $this->input->post('e_remark');
        $items = $this->input->post('items');

        $result = [
            'sukses' => false,
            'kode' => '-',
            'id' => '-'
        ];

        /** insert table */
        $this->db->trans_begin();            
        $this->mmaster->update_product_repair($id_bagian, $i_document, $d_document, $e_remark, $id);

        /** delete existing */
        $this->mmaster->delete_product_repair_item($id_product_repair=$id);

        foreach ($items as $item) {
            $id_product_repair = $id;
            $id_product_base = $item['id_product'];
            $n_quantity = $item['n_quantity'];
            $e_remark = $item['e_remark'];
            $this->mmaster->insert_product_repair_item($id_product_repair, $id_product_base, $n_quantity, $e_remark);
        }        
            
        if ($this->db->trans_status()) {
            $this->db->trans_commit();
            $result = [
                'sukses' => true,
                'kode' => $i_document,
                'id' => $id
            ];
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
        } else {
            $this->db->trans_rollback();
        }
        
        $this->load->view('pesan2', $result);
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
            'number'        => "STB-".date('ym')."-0001",
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'detail'        => $this->mmaster->cek_datadetail($id)->result(),
            'data'          => $this->mmaster->cek_data($id)->row(),
            'detail'        => $this->mmaster->cek_datadetail($id)->result(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function __update(){
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $id          = $this->input->post('id', TRUE);
        $ibagian     = $this->input->post('ibagian', TRUE);
        $ibonk       = $this->input->post('ibonk', TRUE);
        $dbonk       = $this->input->post('dbonk', TRUE);
        if($dbonk){
             $tmp   = explode('-', $dbonk);
             $day   = $tmp[0];
             $month = $tmp[1];
             $year  = $tmp[2];
             $yearmonth = $year.$month;
             $datebonk  = $year.'-'.$month.'-'.$day;
        }
        
        $itujuan      = $this->input->post('itujuan', TRUE);
        $ijenis       = $this->input->post('ijenis', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        $jml_item     = $this->input->post('jml_item', TRUE);

        $i_product    = $this->input->post('idproduct[]',TRUE);
        $i_color      = $this->input->post('idcolorproduct[]',TRUE);
        $n_qtyproduct = $this->input->post('nquantity[]',TRUE);
        $n_qtyproduct = str_replace(',','',$n_qtyproduct);
        $e_desc       = $this->input->post('edesc[]',TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$ibonk);
        $this->mmaster->updateheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark);  
        $this->mmaster->deletebundling($id);
        $this->mmaster->deletedetail($id);
        
        $no=0;
        $no2 = 1;
        for ($a = 0; $a<count($i_product); $a++) {     
            $iproduct    = $i_product[$a];
            $icolor      = $i_color[$a];
            $nqtyproduct = $n_qtyproduct[$a];
            $edesc       = $e_desc[$a];
            if($nqtyproduct != 0 && $nqtyproduct != null){
                $this->mmaster->insertdetail($id, $iproduct, $icolor, $nqtyproduct, $edesc);
                // echo json_encode([$id, $iproduct, $icolor, $nqtyproduct, $edesc]); 
            }
            // $no++;
            $iditem = $this->mmaster->runningiditem();
            for($i = 1; $i <= $jml_item; $i++) {
                $eproduct_bundle = $this->input->post("eproduct_bundle$no2$i");
                $n_qty_bundle = $this->input->post("n_qty_bundle$no2$i");
                if(($eproduct_bundle != '' && $n_qty_bundle != 0) || ($eproduct_bundle != null && $n_qty_bundle != null)) {
                    // var_dump($id, $iditem, $eproduct_bundle, $n_qty_bundle);
                    $this->mmaster->insertbundling($id, $iditem, $eproduct_bundle, $n_qty_bundle);
                    // echo json_encode([$id, $iditem, $eproduct_bundle, $n_qty_bundle]);
                }
            }
            $no2++;
        }     

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,
                    
                );
        }else{
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $ibonk,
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
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->cek_data($id)->row(),
            'detail'        => $this->mmaster->cek_datadetail($id)->result(),
            'dfrom'         => $dfrom,
            'dto'           => $dto,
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
            'title'         => "Approve ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'data'          => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'        => $this->mmaster->cek_datadetail($id, $idcompany)->result(), 
            'bundling'      => $this->mmaster->view_databundling($id, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(), 
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,   
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformapprove', $data);
    }

    public function generate_nomor_dokumen()
    {
        $number = "";
        $id_bagian = $this->input->post('id_bagian', TRUE);

        if ($id_bagian != '') {
            $number = $this->mmaster->generate_nomor_dokumen($id_bagian);
        }

        echo json_encode($number);
    }
}
/* End of file Cform.php */