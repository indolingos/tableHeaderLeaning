<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    // public $i_menu = '2050118';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        /* $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        } */

        $data = check_role_folder($this->uri->segment(1), 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->i_menu = $data[0]['i_menu'];
        // var_dump($this->i_menu); die();
        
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

    function data(){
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
                echo json_encode('level');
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

        $is_rfid = $this->mmaster->is_rfid($idcompany);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "RTK-".date('ym')."-000001",
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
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
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $id_tujuan = $this->input->post('id_tujuan', TRUE);
            $number = $this->mmaster->running_number($tgl, $ibagian, $id_tujuan);
        }
        echo json_encode($number);
    }
    public function dataproduct(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $itujuan = $this->input->get('itujuan');
        $data = $this->mmaster->dataproduct($cari, $itujuan);
        if ($data->num_rows()>0) {
            foreach($data->result() as $product){       
                $filter[] = array(
                    'id'    => $product->id,
                    'name'  => $product->e_product_basename,
                    'text'  => "$product->i_product_base - $product->e_product_basename - $product->e_color_name $product->e_size_remark",
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }   
        echo json_encode($filter);
    }  

    /*-------------- CARI MARKER ------------- */
    public function marker()
    {
        $filter = [];
        if($this->input->get('id_product_wip')) {
            $data = $this->mmaster->marker(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('id_product_wip')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id'   => $row->id_marker,
                        'text' => $row->e_marker_name
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Silahkan pilih barang terlebih dahulu"
            );
        }
        echo json_encode($filter);
    }

    public function getproduct(){
        header("Content-Type: application/json", true);

        $data = [];

        $eproduct = $this->input->post('eproduct');
        $emarker = $this->input->post('emarker');
        $ibagian = $this->input->post('ibagian');        
        $dretur = $this->input->post('dretur');        
        $itujuan = $this->input->post('itujuan');
        $ijenis = $this->input->post('ijenis');

        if (!empty($eproduct) and $eproduct != '') {
            $query = $this->mmaster->getproduct($eproduct, $emarker, $ibagian, $itujuan, $ijenis, $dretur);
            if($emarker == '' || $emarker == null) {
                $emarker = $query->row()->id_marker;
            }
            $data = [
                'data' => $query->result_array(),
                'detail' => $this->mmaster->getproduct_material($eproduct, $emarker)->result_array(),
            ];

            $id_company = $this->session->userdata('id_company');
            $q_bagian = $this->mmaster->get_bagian($ibagian, $id_company)->row();
            $params = [
                'id_product' => $eproduct,
                'id_bagian' => $q_bagian->id,
            ];
    
            /* $stock_repair = $this->mmaster->get_stock_repair($params);
            $data[0]['stok_repair'] = $stock_repair; */
        }        

        echo json_encode($data);
    }

    public function simpan(){
        $data = check_role($this->i_menu, 1);
        if(!$data){
            die;
            redirect(base_url(),'refresh');
        }
        
        $ibagian     = $this->input->post('ibagian', TRUE);
        $iretur      = $this->input->post('iretur', TRUE);
        $dretur      = $this->input->post('dretur', TRUE);
        if($dretur){
             $tmp   = explode('-', $dretur);
             $day   = $tmp[0];
             $month = $tmp[1];
             $year  = $tmp[2];
             $yearmonth = $year.$month;
             $dateretur = $year.'-'.$month.'-'.$day;
        }
        
        $itujuan      = $this->input->post('itujuan', TRUE);
        $ijenis      = $this->input->post('ijenis', TRUE);
        $eremarkh     = $this->input->post('eremarkh', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        $id           = $this->mmaster->runningid();

        $i_product    = $this->input->post('idproduct[]',TRUE);
        $id_marker    = $this->input->post('idmarker[]', TRUE);
        $i_color      = $this->input->post('idcolorproduct[]',TRUE);
        $n_qtyproduct = $this->input->post('nquantity[]',TRUE);
        $n_qtyproduct = str_replace(',','',$n_qtyproduct);
        $e_desc       = $this->input->post('edesc[]',TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$iretur);
        $this->mmaster->insertheader($id, $iretur, $ibagian, $dateretur, $itujuan, $eremarkh, $ijenis);  
        
        $no=0;
        foreach ($i_product as $iproduct) {     
            $iproduct    = $iproduct;
            $imarker    = $id_marker[$no];
            $icolor      = $i_color[$no];
            $nqtyproduct = $n_qtyproduct[$no];
            $edesc       = $e_desc[$no];

            $this->mmaster->insertdetail($id, $iproduct, $imarker, $icolor, $nqtyproduct, $edesc); 

            $no++;
        }     

        $id_product_base = $this->input->post("id_product[]");
        $i = 0;
        foreach ($id_product_base as $id_product) {
            $id_material = $this->input->post("id_material[]")[$i];
            $v_gelar = $this->input->post("v_gelar[]")[$i];
            $v_set = $this->input->post("v_set[]")[$i];
            $n_quantity_bagus = str_replace(",", "", $this->input->post("n_quantity_bagus[]")[$i]);
            $n_quantity_rusak = str_replace(",", "", $this->input->post("n_quantity_rusak[]")[$i]);
            $this->mmaster->insert_item_detail($id, $id_product, $id_material, $n_quantity_rusak, $n_quantity_bagus, $v_gelar, $v_set);
            $i++;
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
                'kode'   => $iretur,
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
        $ibagian    = $this->uri->segment('7');
        $idcompany  = $this->session->userdata('id_company');

        $is_rfid = $this->mmaster->is_rfid($idcompany);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'number'        => "RTK-".date('ym')."-000001",
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'data'          => $this->mmaster->cek_data($id, $idcompany)->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($id, $ibagian)->result(),
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update(){
        $data = check_role($this->i_menu, 3);
        if(!$data){
            //die;
            redirect(base_url(),'refresh');
        }

        $id           = $this->input->post('id', TRUE);
        $iretur       = $this->input->post('iretur', TRUE);       
        $dretur       = $this->input->post('dretur', TRUE);
        if($dretur){
             $tmp   = explode('-', $dretur);
             $day   = $tmp[0];
             $month = $tmp[1];
             $year  = $tmp[2];
             $dateretur  = $year.'-'.$month.'-'.$day;
        }
        $ibagian      = $this->input->post('ibagian', TRUE);
        $itujuan      = $this->input->post('itujuan', TRUE);
        $ijenis      = $this->input->post('ijenis', TRUE);
        $eremarkh     = $this->input->post('eremarkh', TRUE);
        $jml          = $this->input->post('jml', TRUE);

        $i_product    = $this->input->post('idproduct[]',TRUE);
        $id_marker    = $this->input->post('id_marker[]', TRUE) ?? null;
        $i_color      = $this->input->post('idcolorproduct[]',TRUE);
        $n_qtyproduct = $this->input->post('nquantity[]',TRUE);
        $n_qtyproduct = str_replace(',','',$n_qtyproduct);
        $e_desc       = $this->input->post('edesc[]',TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$iretur);

        $this->mmaster->updateheader($id, $iretur, $dateretur, $ibagian, $itujuan, $eremarkh, $ijenis);
        $this->mmaster->deletedetail($id);
        
        $no=0;
        foreach ($i_product as $iproduct) {     
            $iproduct    = $iproduct;
            $imarker    = $id_marker[$no];
            $icolor      = $i_color[$no];
            $nqtyproduct = $n_qtyproduct[$no];
            $edesc       = $e_desc[$no];

            $this->mmaster->insertdetail($id, $iproduct, $imarker, $icolor, $nqtyproduct, $edesc); 

            $no++;
        }    

        $id_product_base = $this->input->post("id_product[]");
        $i = 0;
        foreach ($id_product_base as $id_product) {
            $id_material = $this->input->post("id_material[]")[$i];
            $v_gelar = $this->input->post("v_gelar[]")[$i];
            $v_set = $this->input->post("v_set[]")[$i];
            $n_quantity_bagus = str_replace(",", "", $this->input->post("n_quantity_bagus[]")[$i]);
            $n_quantity_rusak = str_replace(",", "", $this->input->post("n_quantity_rusak[]")[$i]);
            $this->mmaster->insert_item_detail($id, $id_product, $id_material, $n_quantity_rusak, $n_quantity_bagus, $v_gelar, $v_set);
            $i++;
        }

        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,
                    
                );
        }else{
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $iretur,
                'id'     => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function approval(){

        $data = check_role($this->i_menu, 7);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $ibagian    = $this->uri->segment('7');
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
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'data'          => $this->mmaster->cek_data($id, $idcompany)->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($id,$ibagian)->result(),
        );

        $this->Logger->write('Membuka Menu Approve '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformapprove', $data);
    }   

    public function view(){
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $ibagian    = $this->uri->segment('7');
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'data'          => $this->mmaster->cek_data($id, $idcompany)->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($id,$ibagian)->result(),
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function get_stock_repair()
    {
        $id_product = $this->input->post('id_product');
        $id_bagian = $this->input->post('id_bagian');

        if ($id_bagian == null) {
            $i_bagian = $this->input->post('ibagian');
            return;
        }

        return;

        $params = [
            'id_product' => $id_product,
            'id_bagian' => $id_bagian,
        ];

        $qty = $this->mmaster->get_stock_repair($params);

        $result = [
            'id_product' => $id_product,
            'qty' => $qty
        ];
        
        return json_encode($result);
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
        $ibagian = $this->uri->segment(7);

        $id_company = $this->session->userdata('id_company');

        $_data = $this->mmaster->cek_data_print($id, $id_company)->row();
        $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);

        $data = [            
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $_data,
            'datadetail' => $this->mmaster->dataeditdetail_print($id, $ibagian)->result(),
            'company' => $this->mmaster->session_company()->row(),
            'no_urut' => $no_urut,
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function cetak_sheet()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id = decrypt_url($this->uri->segment(4));
        $ibagian = decrypt_url($this->uri->segment(5));
        $data = array(
            'id' => $id, 
            'title' => "STB Finishing", 
            'data' => $this->mmaster->dataeditdetail_print2($id, $ibagian),
        );

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint_sheet', $data);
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

}
/* End of file Cform.php */