<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2050129';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'].'/mmaster');
        $this->load->model('M_custom');
    }
    
    /*----------  DEFAULT CONTROLLERS  ----------*/
    
    public function index()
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
        $istatus = $this->input->post('istatus', TRUE);
        if ($istatus == '') {
            $istatus = decrypt_url($this->uri->segment(6));
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => formatdmY($dfrom),
            'dto'       => formatdmY($dto),
            'istatus'   => $istatus,
            'status'    => $this->mmaster->getStatus($this->global['folder'],$this->i_menu,formatdmY($dfrom),formatdmY($dto))->result(),
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    /*----------  DAFTAR DATA PB  ----------*/
    
    public function data()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        $istatus = $this->input->post('istatus', TRUE);
        if ($istatus == '') {
            $istatus = decrypt_url($this->uri->segment(6));
        }

        echo $this->mmaster->data($this->global['folder'],$this->i_menu,$dfrom,$dto,$istatus);
    }

    /*----------  REDIRECT KE FORM TAMBAH  ----------*/

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'bagian'     => $this->mmaster->bagian()->result(),
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'istatus'    => $this->uri->segment(6),
            'bagian_pusat' => $this->db->query("SELECT i_bagian, id, e_bagian_name FROM tr_bagian WHERE id_company = '$this->company' AND i_type = '04' AND f_pusat = 't'", FALSE)->row(),
            'number'     => "PB-".date('ym')."-123456",
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }
    
    /*----------  RUNNING NUMBER DOKUMEN  ----------*/

    public function number() 
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }
    
    /*----------  GET PPN  ----------*/

    public function get_ppn() 
    {
        $ppn = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $ppn = $this->mmaster->get_ppn(formatYmd($this->input->post('tgl', TRUE)));
        }
        echo json_encode($ppn);
    }

    /*----------  CEK KODE SUDAH ADA / BELUM  ----------*/

    public function cekkode() {
        if ($this->mmaster->cek_kode($this->input->post('kode',TRUE),$this->input->post('ibagian',TRUE))->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }    

    /*----------  CARI AREA  ----------*/
    
    public function area()
    {
        $filter = [];
        $ibagian  = $this->input->get('ibagian');
        if($ibagian != null) {
            $data   = $this->mmaster->area(str_replace("'", "", $this->input->get('q')),$ibagian);
            if ($data->num_rows()>0) {
                foreach($data->result() as  $key){
                    $filter[] = array(
                        'id'   => $key->id,  
                        'text' => $key->e_area
                    );
                }          
            }else{
                $filter[] = array(
                    'id'   => null,  
                    'text' => 'Pelanggan Tidak Ada',
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,  
                'text' => 'Pilih Bagian Dahulu',
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET BARANG JADI  ----------*/    

    public function product()
    {
        $filter = [];
        $q = str_replace("'","",$this->input->get('q'));
        $ibagian = $this->input->get('ibagian');
        $data = $this->mmaster->product($q, $ibagian);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_product_base.' - '.$row->e_product_basename,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak Ada Data Barang',
            );   
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL BARANG  ----------*/    

    public function getproduct()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->getproduct($this->input->post('idproduct'),$this->input->post('ddocument'),$this->input->post('ibagian'))->result_array());
    }

    /*----------  SIMPAN DATA  ----------*/    

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);
        $idarea         = $this->input->post('iarea', TRUE);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $jml            = $this->input->post('jml', TRUE);
        $ibagianreceive = $this->input->post('ibagianreceive', TRUE);

        if ($idocument!='' && $ddocument!='' && $ibagian!='' && $jml>0) {
            $cekkode = $this->mmaster->cek_kode($idocument,$ibagian);
            if ($cekkode->num_rows()>0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $idocument,
                    'id'     => null
                );
            }else{
                $this->db->trans_begin();
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id,$idocument,$ddocument,$ibagian,$idarea,$eremarkh,$ibagianreceive);
                for ($i = 0; $i < $jml; $i++) {
                    $idproduct    = $this->input->post('idproduct'.$i, TRUE);
                    $nquantity    = str_replace(",","",$this->input->post('nquantity'.$i, TRUE));
                    $nquantityacc = str_replace(",","",$this->input->post('nquantityacc'.$i, TRUE));
                    $vprice       = str_replace(",","",$this->input->post('vharga'.$i, TRUE));
                    $eremark      = str_replace("'","",$this->input->post('eremark'.$i, TRUE));
                    if ($nquantity > 0 && ($idproduct!=null || $idproduct!='')) {
                        $this->mmaster->insertdetail($id,$idproduct,$nquantity,$nquantityacc,$vprice,$eremark,$idarea);
                    }
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $idocument,
                        'id'     => $id
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $idocument,
                        'id'     => $id
                    );
                    $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        }else{
            $data = array(
                'sukses' => false,
                'kode'   => $idocument,
                'id'     => null
            );
        }
        echo json_encode($data);
    }

    /*----------  MEMBUKA MENU EDIT  ----------*/
    
    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'istatus'    => $this->uri->segment(7),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
            'number'     => "SJPR-".date('ym')."-123456",
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update() {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id             = $this->input->post('id', TRUE);
        $idocumentold   = $this->input->post('idocumentold', TRUE);
        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);
        $ibagianold     = $this->input->post('ibagianold', TRUE);
        $idarea         = $this->input->post('iarea', TRUE);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $jml            = $this->input->post('jml', TRUE);
        $ibagianreceive = $this->input->post('ibagianreceive', TRUE);

        if ($id!='' && $idocument!='' && $ddocument!='' && $ibagian!='' && $jml>0) {
            $cekkode = $this->mmaster->cek_kode_edit($idocument,$ibagian,$idocumentold,$ibagianold);
            if ($cekkode->num_rows()>0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $idocument,
                    'id'     => null
                );
            }else{
                $this->db->trans_begin();
                $this->mmaster->updateheader($id,$idocument,$ddocument,$ibagian,$idarea,$eremarkh,$ibagianreceive);
                $this->mmaster->delete($id);
                for ($i = 1; $i <= $jml; $i++) {
                    $idproduct    = $this->input->post('idproduct'.$i, TRUE);
                    $nquantity    = str_replace(",","",$this->input->post('nquantity'.$i, TRUE));
                    $nquantityacc = str_replace(",","",$this->input->post('nquantityacc'.$i, TRUE));
                    $vprice       = str_replace(",","",$this->input->post('vharga'.$i, TRUE));
                    $eremark      = str_replace("'","",$this->input->post('eremark'.$i, TRUE));
                    if ($nquantity > 0 && ($idproduct!=null || $idproduct!='')) {
                        $this->mmaster->insertdetail($id,$idproduct,$nquantity,$nquantityacc,$vprice,$eremark,$idarea);
                    }
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $idocument,
                        'id'     => $id
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $idocument,
                        'id'     => $id
                    );
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        }else{
            $data = array(
                'sukses' => false,
                'kode'   => $idocument,
                'id'     => null
            );
        }
        echo json_encode($data);
    }

     /*----------  MEMBUKA MENU APPROVE  ----------*/
    
    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'istatus'    => $this->uri->segment(8),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu Approve '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformapprove', $data);
    }

    public function approval_receive()
    {

        $data = check_role($this->i_menu, 7);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'istatus'    => $this->uri->segment(8),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu Approve '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformapprove_receive', $data);
    }

    /*----------  MEMBUKA FORM DETAIL  ----------*/
    
    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'istatus'    => $this->uri->segment(8),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
        );
        
        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function receive()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $d_document = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);
        // $idtypespb  = $this->uri->segment(8);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Receive " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->editheader($id)->row(),
            'datadetail'    => $this->mmaster->edititem($id),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformreceive', $data);
    }

    public function receive_save()
    {
        $response = false; 

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id');
        $d_receive = $this->input->post('d_receive');

        $data_item = json_decode($this->input->post('data'));

        if ($id != null and $d_receive != null) {
            // reformat date
            $d_receive = date('Y-m-d', strtotime($d_receive));

            $this->db->trans_begin();
            
            /** support RFID */
            if (is_rfid()) {
                $this->mmaster->receive_save_rfid($id, $d_receive, $data_item);
            } else {
                $this->mmaster->receive_save($id, $d_receive, $data_item);
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Receive SJ ' . $this->global['folder'] . ' Tanggal : ' . $d_receive . ' Id : ' . $id);
                $response = true;
            }
        }

        echo json_encode($response);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/    

    public function changestatus() 
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $nacc = $this->input->post('nacc', true);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus, $nacc);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode (false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function changestatus_receive()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus_receive($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }


    /*----------  CHECK REFERENSI ----------*/    
    public function checkreferensi() {

            $dataop        = $this->input->post('dataop', TRUE);

            $and   = "AND i_referensi IN (" . $dataop . ")";
            
            $cek = $this->db->query("
                SELECT string_agg(i_referensi, ',') as i_referensi from tm_pb where id_company = $this->company and i_status in ('1','2','3', '6') $and
            ", FALSE);

            if ($cek->row()->i_referensi == null) {
                $data = array(
                    'sukses' => true,
                    'kode'   => ''
                );    
            } else {
                $data = array(
                    'sukses' => false,
                    'kode'   => $cek->row()->i_referensi
                );    
            }
            echo json_encode($data);
    }

    /*----------  GET DETAIL CUSTOMER & REFERENSI  ----------*/
    
    public function getdetailref()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'head'   => $this->mmaster->getdetailcustomer($this->input->post('idcustomer'))->row(),
            'detail' => $this->mmaster->getdetailforecast($this->input->post('idcustomer'),$this->input->post('ireferensi'))->result_array(),
        );
        echo json_encode($query);  
    }

    /*----------  REDIRECT KE FORM CETAK  ----------*/
    
    public function cetak()
    {
        $data = check_role($this->i_menu, 5);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Cetak ".$this->global['title'],
            'id'         => $this->uri->segment(4),
            'data'       => $this->mmaster->editheader($this->uri->segment(4)),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu Cetak '.$this->global['title']);

        // layout item per masing-masing warna
        $this->load->view($this->global['folder'].'/vformprint', $data);

        // layout item warna di gabung
        // $this->load->view($this->global['folder'].'/vformprint2', $data);
    }

    /*----------  UPDATE STATUS PRINT  ----------*/
    
    public function updateprint(){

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