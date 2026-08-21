<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2090603';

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

    public function changestatus(){

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!' 
                ]);
                return;
            }

            $ceksaldo = $this->mmaster->cekStokProductMaterial($id);
            if ($ceksaldo !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Kuantitas Produk ' .$ceksaldo. ' Melebihi Saldo Akhir' 
                ]);
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => '' 
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => '' 
            ]);
        }
    }

    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $idcompany  = $this->session->userdata('id_company');

        $is_rfid = $this->mmaster->is_rfid($idcompany);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "STB-".date('ym')."-0001",
            'tujuan'        => [] /*$this->mmaster->tujuan($this->i_menu, $idcompany)->result()*/,
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
            'is_rfid' => $is_rfid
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
            $tgl = $this->input->post('tgl');
            $tgl = date('Y-m-d', strtotime($tgl));       

            $ibagian = $this->input->post('ibagian', TRUE);
            $itujuan = $this->input->post('itujuan', TRUE);
            
            // $number = $this->mmaster->runningnumber($thbl, $tahun, $ibagian, $itujuan);
            // $number = $this->mmaster->generate_nomor_dokumen($ibagian, $itujuan, $tgl);
            $number = $this->mmaster->running_number($tgl, $ibagian, $itujuan);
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
                'name'  => $product->i_product_base.' - '.$product->e_product_basename.' - '.$product->e_color_name . ' ' . $product->e_size_remark,
                'text'  => $product->i_product_base.' - '.$product->e_product_basename.' - '.$product->e_color_name . ' ' . $product->e_size_remark,
            );
        }   
        echo json_encode($filter);
    }  

    public function getproduct(){
        header("Content-Type: application/json", true);
        $eproduct = $this->input->post('eproduct');
        $ibagian = $this->input->post('ibagian');
        if (!$eproduct) {
            return;
        } 

        $data = [
            'data' => $this->mmaster->getproduct($this->input->post('eproduct'))->result_array(),
            'detail_bundling' => $this->mmaster->getproduct_bundling($this->input->post('eproduct'),$ibagian)->result_array(),
        ];

        echo json_encode($data);
    }

    public function getstok(){
        header("Content-Type: application/json", true);
        $produk = $this->input->post('idproduct');
        $bagian = $this->input->post('ibagian');
        $itujuan = $this->input->post('itujuan');
        $ijenis = $this->input->post('ijenis');
        $dbonk = $this->input->post('dbonk');
        if (!$produk) {
            return;
        }

        $query = $this->mmaster->getstok($produk, $bagian, $itujuan, $ijenis, $dbonk);
        $result = $query->row();
        $n_saldo_akhir = (float) $result->n_saldo_akhir;
        if ($ijenis == 2) {
            $n_saldo_akhir = $result->n_saldo_akhir_repair;
        }

        $response = [
            'id' => $result->id,
            'saldo_akhir' => $n_saldo_akhir
        ];

        echo json_encode($response);
    }

    public function simpan(){
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $ibagian     = $this->input->post('ibagian', TRUE);
        // $ibonk       = $this->input->post('ibonk', TRUE);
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

        /* $i_product    = $this->input->post('idproduct[]',TRUE);
        $i_color      = $this->input->post('idcolorproduct[]',TRUE);
        $n_qtyproduct = $this->input->post('nquantity[]',TRUE);
        $n_qtyproduct = str_replace(',','',$n_qtyproduct);
        $e_desc       = $this->input->post('edesc[]',TRUE); */

        /** regenerate nomor dokumen */
        $ibonk = $this->mmaster->running_number($datebonk, $ibagian, $itujuan);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$ibonk);
        $this->mmaster->insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark);  
        // echo json_encode([$id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark]);  
        
        // $no=count($i_product)-1;;
        // $no2 = 1;
        for ($a = 1; $a <= $jml; $a++/* $a = $no; $a>=0; $a-- */) {  
            $iproduct       = $this->input->post("idproduct$a", TRUE);
            $icolor         = $this->input->post("idcolorproduct$a", TRUE);
            $nqtyproduct    = str_replace(',', '', $this->input->post("nquantity$a", TRUE));
            $edesc          = $this->input->post("edesc$a", TRUE);
            if(($iproduct != '' && $nqtyproduct != 0) || ($iproduct != null && $nqtyproduct != null)){
                $this->mmaster->insertdetail($id, $iproduct, $icolor, $nqtyproduct, $edesc); 
            }
            $iditem = $this->mmaster->runningiditem();
            for($i = 1; $i <= $jml_item; $i++) {
                $eproduct_bundle = $this->input->post("eproduct_bundle$a$i");
                $n_qty_bundle = $this->input->post("n_qty_bundle$a$i");
                if(($eproduct_bundle != '' && $n_qty_bundle != 0) || ($eproduct_bundle != null && $n_qty_bundle != null)) {
                    $this->mmaster->insertbundling($id, $iditem, $eproduct_bundle, $n_qty_bundle);
                }
            }
            // $no++;
            // $no2++;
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

    public function edit(){
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $idcompany  = $this->session->userdata('id_company');

        $is_rfid = $this->mmaster->is_rfid($idcompany);

        $header = $this->mmaster->cek_data($id, $idcompany)->row();
        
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
            'data'          => $header,
            'detail'        => $this->mmaster->cek_datadetail($id, $idcompany)->result(),            
            'bundling'      => $this->mmaster->view_databundling($id, $idcompany, $header->i_bagian)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update(){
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

        /* $i_product    = $this->input->post('idproduct[]',TRUE);
        $i_color      = $this->input->post('idcolorproduct[]',TRUE);
        $n_qtyproduct = $this->input->post('nquantity[]',TRUE);
        $n_qtyproduct = str_replace(',','',$n_qtyproduct);
        $e_desc       = $this->input->post('edesc[]',TRUE); */

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$ibonk);
        $this->mmaster->updateheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark);  
        $this->mmaster->deletebundling($id);
        $this->mmaster->deletedetail($id);
        
        // $no=0;
        // $no2 = 1;
        for ($a = 1; $a <= $jml; $a++/* $a = 0; $a<count($i_product); $a++ */) {     
            $iproduct       = $this->input->post("idproduct$a", TRUE);
            $icolor         = $this->input->post("idcolorproduct$a", TRUE);
            $nqtyproduct    = str_replace(',', '', $this->input->post("nquantity$a", TRUE));
            $edesc          = $this->input->post("edesc$a", TRUE);
            if(($iproduct != '' && $nqtyproduct != 0) || ($iproduct != null && $nqtyproduct != null)){
                $this->mmaster->insertdetail($id, $iproduct, $icolor, $nqtyproduct, $edesc);
            }
            // $no++;
            $iditem = $this->mmaster->runningiditem();
            for($i = 1; $i <= $jml_item; $i++) {
                $eproduct_bundle = $this->input->post("eproduct_bundle$a$i");
                $n_qty_bundle = $this->input->post("n_qty_bundle$a$i");
                if(($eproduct_bundle != '' && $n_qty_bundle != 0) || ($eproduct_bundle != null && $n_qty_bundle != null)) {
                    $this->mmaster->insertbundling($id, $iditem, $eproduct_bundle, $n_qty_bundle);
                }
            }
            // $no2++;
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

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $idcompany  = $this->session->userdata('id_company');

        $header = $this->mmaster->cek_data($id, $idcompany)->row();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'data'          => $header,
            'detail'        => $this->mmaster->cek_datadetail($id, $idcompany)->result(),            
            'bundling'      => $this->mmaster->view_databundling($id, $idcompany, $header->i_bagian)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),   
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe, 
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
        $header = $this->mmaster->cek_data($id, $idcompany)->row();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'data'          => $header,
            'detail'        => $this->mmaster->cek_datadetail($id, $idcompany)->result(),            
            'bundling'      => $this->mmaster->view_databundling($id, $idcompany, $header->i_bagian)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(), 
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,   
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformapprove', $data);
    }

    /** format periode yyyy-mm */
    public function reindex_nomor_dokumen()
    {
        $periode = $this->input->get('periode');
        $periode = date('Y-m', strtotime($periode));        
        $current = date('Y-m');

        // var_dump($periode, $current);
        if ($current == $periode){
            die('periode masih berjalan');
        }

        $all_data = $this->mmaster->get_all_dokumen($periode);

        $start = 0;
        $stb = 0;
        $sj = 0;
        foreach ($all_data->result() as $data) {
            $id = $data->id;

            $prefix = "STB";
            
            if (strpos($data->i_keluar_qc, $prefix) === false) {
                $prefix = "SJ";
                $sj++;
                $start = $sj;
            } else {
                $stb++;
                $start = $stb;
            }

            $e_periode = date('ym', strtotime($data->d_keluar_qc));
            $new_document = "$prefix-$e_periode-" . sprintf('%04d', $start);

            $this->mmaster->update_dokumen($new_document, $id);
            
            // sprintf('%04d', $e_periode);
            // if ($start >= 3) break;
        }

        echo ($stb + $sj) . " rows updated";
    }

    public function cetak()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_company = $this->session->userdata('id_company');

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        $_data = $this->mmaster->cek_data_print($id, $id_company)->row();
        $_datadetail = [];
        $query = $this->mmaster->cek_datadetail($id, $id_company);
        foreach ($query->result() as $item) {            
            $_bundling = [];
            $query_bundling = $this->mmaster->get_item_bundling($id_item=$item->id);
            foreach ($query_bundling->result() as $b) {
                $_bundling[] = $b;
            }
            $item->bundling = $_bundling;
            $_datadetail[] = $item;
        }

        $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);
        
        $data = [
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $id_company)->result(),
            'data'          => $_data,
            'datadetail' => $_datadetail,
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),   
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
            'company' => $this->mmaster->session_company()->row(),
            'no_urut'   => $no_urut
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function generate_nomor_urut_cetak($i_document=null, $i_bagian=null)
    {
        $array = explode('-', $i_document);
        $_urutan = $array[2];
        
        $_ym = $array[1];
        $ym = str_split($_ym, 2);
        $y = $ym[0];
        $m = $ym[1];

        $kode_lokasi = null;
        $query = $this->mmaster->get_kode_lokasi_bagian($i_bagian);
        
        if ($query->row() != null) {
            $kode_lokasi = $query->row()->e_kode_lokasi;
        }

        $bulan = angkaRomawi($m);
        
        return "$_urutan-$kode_lokasi-$bulan-$y"; 
        // return $text;
    }

    public function cetak_barcode()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_company = $this->session->userdata('id_company');

        $id = $this->uri->segment(4);

        $_data = $this->mmaster->get_data_proses_detail($id);
        
        $data = [
            'folder'        => $this->global['folder'],
            'title'         => "Print ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $_data,
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprintbarcode', $data);
    }

    public function get_list_tujuan()
    {
        
        $filter = [];
        $i_bagian = $this->input->get('ibagian');
        $q = $this->input->get('q');

        $data = $this->mmaster->get_list_tujuan($q, $i_bagian, $this->id_company, $this->i_menu);
        foreach($data->result() as $key){
            $filter[] = array(
                'id'    => $key->id_bagian,
                'text'  => $key->e_bagian_name,
                'name'  => $key->name,
            );
        }   
        echo json_encode($filter);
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

}
/* End of file Cform.php */