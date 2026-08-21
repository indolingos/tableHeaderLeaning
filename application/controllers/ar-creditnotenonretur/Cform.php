<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    /*----------  Created By A  ----------*/

    public $global = array();
    public $i_menu = '2040218';

    public function __construct()
    {
        parent::__construct();

        /*----------  Cek Session Di Helper  ----------*/
        cek_session();

        /*----------  Cek Menu Di Helper  ----------*/
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        /*----------  Deklarasi Session, Folder dan Nama / Judul Menu  ----------*/        
        $this->company          = $this->session->id_company;
        $this->departement      = $this->session->i_departement;
        $this->username         = $this->session->username;
        $this->level            = $this->session->i_level;
        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title']  = $data[0]['e_menu'];


        /*----------  Load Model  ----------*/        
        $this->load->model($this->global['folder'].'/mmaster');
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

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    /*----------  DAFTAR DATA SPB  ----------*/
    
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

        echo $this->mmaster->data($this->global['folder'],$this->i_menu,$dfrom,$dto);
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
            'number'     => "KNR-".date('ym')."-123456",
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

    /*----------  CEK KODE SUDAH ADA / BELUM  ----------*/

    public function cekkode() 
    {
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
        $data   = $this->mmaster->area(str_replace("'", "", $this->input->get('q')));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_area . " (" . $key->i_area . ") "
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Area Tidak Ada',
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI PELANGGAN  ----------*/

    public function customer()
    {
        $filter = [];
        if($this->input->get('iarea') != '') {
            $data   = $this->mmaster->customer(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('iarea')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->e_customer_name . " (" . $key->i_customer . ") "
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => 'Pelanggan Tidak Ada',
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih area terlebih dahulu',
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI SALES  ----------*/

    public function sales()
    {
        $filter = [];
        if($this->input->get('iarea') != '' && $this->input->get('icustomer') != '') {
            $data   = $this->mmaster->sales(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('iarea')), str_replace("'", "", $this->input->get('icustomer')), formatYmd($this->input->get('ddocument')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->e_sales . " (" . $key->i_sales . ") "
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => 'Sales Tidak Ada',
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih area dan pelanggan terlebih dahulu',
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET REFERENSI BERDASARKAN CUSTOMER  ----------*/    

    public function referensi()
    {
        $filter = [];
        if ($this->input->get('icustomer')!='') {
            $data   = $this->mmaster->referensi(str_replace("'", "", $this->input->get('q')),$this->input->get('icustomer'));
            if ($data->num_rows()>0) {
                foreach($data->result() as  $key){
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->i_document,
                    );
                }          
            }else{
                $filter[] = array(
                    'id'   => null,  
                    'text' => 'Tidak Ada Data!',
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,  
                'text' => 'Pelanggan Tidak Boleh Kosong!',
            );   
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL CUSTOMER & REFERENSI  ----------*/
    
    public function getdetailref()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'head'   => $this->mmaster->getheadref($this->input->post('id'))->row(),
            'detail' => $this->mmaster->getdetailref($this->input->post('id'))->result_array(),
        );
        echo json_encode($query);  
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
        $idarea     = $this->input->post('iarea', TRUE);
        $idcustomer     = $this->input->post('icustomer', TRUE);
        $idsales     = $this->input->post('isales', TRUE);
        $d_referensi     = $this->input->post('d_referensi', TRUE);
        $e_referensi     = $this->input->post('e_referensi', TRUE);

        $f_masalah     = $this->input->post('f_masalah');
        if ($f_masalah != null and $f_masalah == 'on') {
            $f_masalah = 't';
        }
        $f_insentif     = $this->input->post('f_insentif');
        if ($f_insentif != null and $f_insentif == 'on') {
            $f_insentif = 't';
        }

        $v_diskon        = str_replace(",","",$this->input->post('v_diskon', TRUE));
        if ((int) $v_diskon <= 0) {
            $v_diskon = 0;
        }
        $v_kotor         = str_replace(",","",$this->input->post('v_kotor', TRUE));
        if ((int) $v_kotor <= 0) {
            $v_kotor = 0;
        }
        $v_bersih        = str_replace(",","",$this->input->post('v_bersih', TRUE));
        if ((int) $v_bersih <= 0) {
            $v_bersih = 0;
        }
        $v_sisa           = str_replace(",","",$this->input->post('v_sisa', TRUE));
        if ((int) $v_sisa <= 0) {
            $v_sisa = 0;
        }
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        
        if ($idocument!='' && $ddocument!='' && $ibagian!='' && $idarea!='' && $idcustomer!='' && $idsales!='' && $v_bersih>0) {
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
                $this->mmaster->insertheader(
                    $this->company, $idocument, $ddocument, $ibagian, $idarea, $idcustomer, $idsales, $e_referensi, $d_referensi, $f_masalah, $f_insentif, $v_kotor, $v_diskon, $v_bersih, $v_sisa, $eremarkh
                );
                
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
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4))->result(),
            'number'     => "KNR-".date('ym')."-123456",
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    /*----------  UPDATE DATA  ----------*/
    
    public function update() 
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $i_document      = $this->input->post('i_document', TRUE);
        $d_document      = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document  = date('Y-m-d', strtotime($d_document));
        }
        $i_bagian        = $this->input->post('i_bagian', TRUE);
        $id_area     = $this->input->post('id_area', TRUE);
        $id_customer     = $this->input->post('id_customer', TRUE);
        $id_sales     = $this->input->post('id_sales', TRUE);
        $d_referensi     = $this->input->post('d_referensi', TRUE);
        $e_referensi     = $this->input->post('e_referensi', TRUE);

        $f_masalah     = $this->input->post('f_masalah');
        if ($f_masalah != null and $f_masalah == 'on') {
            $f_masalah = 't';
        }
        $f_insentif     = $this->input->post('f_insentif');
        if ($f_insentif != null and $f_insentif == 'on') {
            $f_insentif = 't';
        }

        // $v_diskon = (int) str_replace(",","",$this->input->post('v_diskon', TRUE));
        // $v_kotor = (int) str_replace(",","",$this->input->post('v_kotor', TRUE));
        // $v_bersih = (int) str_replace(",","",$this->input->post('v_bersih', TRUE));
        // $v_sisa = (int) str_replace(",","",$this->input->post('v_sisa', TRUE));
        $v_diskon        = str_replace(",","",$this->input->post('v_diskon', TRUE));
        if ((int) $v_diskon <= 0) {
            $v_diskon = 0;
        }
        $v_kotor         = str_replace(",","",$this->input->post('v_kotor', TRUE));
        if ((int) $v_kotor <= 0) {
            $v_kotor = 0;
        }
        $v_bersih        = str_replace(",","",$this->input->post('v_bersih', TRUE));
        if ((int) $v_bersih <= 0) {
            $v_bersih = 0;
        }
        $v_sisa           = str_replace(",","",$this->input->post('v_sisa', TRUE));
        if ((int) $v_sisa <= 0) {
            $v_sisa = 0;
        }
        $eremarkh = $this->input->post('eremarkh', TRUE);
        
        if ($id!='' and $i_document!='' and $d_document!='' and $i_bagian!='' and $id_area!='' and $id_customer!='' and $id_sales!='' and $v_bersih > 0) {
            $this->db->trans_begin();
            $this->mmaster->updateheader(
                $id, $this->company, $i_document, $d_document, $i_bagian, $id_area, $id_customer, $id_sales, $e_referensi, $d_referensi, $f_masalah, $f_insentif, $v_kotor, $v_diskon, $v_bersih, $v_sisa, $eremarkh
            );
            
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'kode'   => $i_document,
                    'id'     => $id
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document,
                    'id'     => $id
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        }else{
            die('not if');
            $data = array(
                'sukses' => false,
                'kode'   => $i_document,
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
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu Approve '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformapprove', $data);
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
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
        );
        
        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/    

    public function changestatus() 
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
        if ($istatus=='6') {
            $this->mmaster->updatesisa($id);
        }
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

}
/* End of file Cform.php */