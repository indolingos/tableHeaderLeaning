<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2040318';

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
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    /*----------  DAFTAR DATA CASH OPNAME  ----------*/
    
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
            'area'       => $this->mmaster->area()->result(),
            'denominasi' => $this->mmaster->denominasi()->result(),
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'istatus'    => $this->uri->segment(6),
            'number'     => "CO-".date('ym')."-00-123456",
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }
    
    /*----------  RUNNING NUMBER DOKUMEN  ----------*/

    public function number() 
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE),$this->input->post('iarea', TRUE));
        }
        echo json_encode($number);
    }

    public function coa_type()
    {
        $filter = [];
        $iarea = _get('iarea');
        $ddocument = (_get('ddocument')=='') ? date('Y-m-d') : formatYmd(_get('ddocument')) ;
        if($this->input->get('itype') != null) {
            $data = $this->mmaster->coa_type(str_replace("'", "", $this->input->get('q')), $this->input->get('itype'), $iarea, $ddocument);
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id' => $row->i_coa,
                        'text' => $row->i_coa_id . ' ~ ' . $row->e_coa_name,
                        'userdata' => [
                            'i_coa' => $row->i_coa_id
                        ]
                    );
                }
            } else {
                $filter[] = array(
                    'id' => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Pilih jenis dulu"
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI BARANG  ----------*/

    public function type()
    {
        $filter = [];
        $q = replace_kutip(_get('q'));
        $iarea = replace_kutip(_get('iarea'));
        if($iarea != null) {
            $data = $this->mmaster->get_type($q, $iarea);
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id' => $row->i_rv_type,
                        'text' => $row->i_rv_type_id . ' - ' . $row->e_rv_type_name,
                        'userdata' => [
                            'i_rv_type_id' => $row->i_rv_type_id
                        ]
                    );
                }
            } else {
                $filter[] = array(
                    'id' => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Pilih area dulu"
            );
        }
        echo json_encode($filter);
    }

    public function coa_get_saldo()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $ibagian = $this->input->post('ibagian');
        $icoa = $this->input->post('icoa');
        $ddocument = $this->input->post('ddocument');

        if ($ibagian != '' and $icoa != '') {
            /** params */
            $id_company = $this->id_company;

            $today1 = date('Y-m-01', strtotime($ddocument));
            $today2 = date('Y-m-d', strtotime($ddocument));
            $e_periode = date('Ym', strtotime($ddocument));

            $jangka_awal = date('1970-01-01');
            $jangka_akhir = date('1970-01-01');

            $data = $this->mmaster->coa_get_saldo($id_company, $ibagian, $e_periode, $icoa, $jangka_awal, $jangka_akhir, $today1, $today2);
            
            $response['message'] = 'success';
            $response['data'] = $data->row();
        }

        echo json_encode($response);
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
                    'text' => 'Area Tidak Ada',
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
        $idtype         = $this->input->post('itype', TRUE);
        $idcoa         = $this->input->post('icoa', TRUE);
        $vsaldo         = replace_coma($this->input->post('vsaldo', TRUE));
        $vtotal         = replace_coma($this->input->post('vtotal', TRUE));
        $vselisih         = replace_coma($this->input->post('vselisih', TRUE));
        $vsimpanan         = replace_coma($this->input->post('vsimpanan', TRUE));
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $jml            = $this->input->post('jml', TRUE);

        $items_denominasi = $this->input->post('items_denominasi', TRUE);
        $items_kasbon = $this->input->post('items_kasbon', TRUE);

        /** generate ulang nomor dokumen */
        $idocument = $this->mmaster->runningnumber(
            date('ym', strtotime($ddocument)),
            date('Y', strtotime($ddocument)),
            $ibagian,
            $idarea
        );

        if ($idocument!='' && $ddocument!='' && $ibagian!='' && $idarea!='' && $idtype!='' && $idcoa!='') {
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
                $this->mmaster->insertheader($id,$idocument,$ddocument,$ibagian,$idarea,$idtype,$idcoa,$vsaldo,$vtotal,$vselisih,$vsimpanan,$eremarkh);
                if($items_denominasi != '' && $items_denominasi != null) {
                    foreach(@$items_denominasi as $iden) {
                        $id_denominasi = $iden['id_denominasi'];
                        $v_denominasi = replace_coma($iden['v_denominasi']);
                        $n_qty = replace_coma($iden['n_qty']);
                        $v_total = replace_coma($iden['v_total']);
                        $this->mmaster->insertdetaildenominasi($id,$id_denominasi,$v_denominasi,$n_qty,$v_total);
                    }
                }
                if($items_kasbon != '' && $items_kasbon != null) {
                    foreach(@$items_kasbon as $ibon) {
                        $dkasbon = formatYmd($ibon['dkasbon']);
                        $enama = $ibon['enama'];
                        $eremark = $ibon['eremark'];
                        $vjumlah = replace_coma($ibon['vjumlah']);
                        if($vjumlah > 0) {
                            $this->mmaster->insertdetailkasbon($id,$dkasbon,$enama,$eremark,$vjumlah);
                        }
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
        $this->load->view('pesan2', $data);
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
            'area'       => $this->mmaster->area()->result(),
            'denominasi' => $this->mmaster->denominasi()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetaildenominasi' => $this->mmaster->edititemdenominasi($this->uri->segment(4)),
            'datadetailkasbon' => $this->mmaster->edititemkasbon($this->uri->segment(4)),
            'number'     => "CO-".date('ym')."-00-123456",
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
        $idtype         = $this->input->post('itype', TRUE);
        $idcoa         = $this->input->post('icoa', TRUE);
        $vsaldo         = replace_coma($this->input->post('vsaldo', TRUE));
        $vtotal         = replace_coma($this->input->post('vtotal', TRUE));
        $vselisih         = replace_coma($this->input->post('vselisih', TRUE));
        $vsimpanan         = replace_coma($this->input->post('vsimpanan', TRUE));
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $jml            = $this->input->post('jml', TRUE);

        $items_denominasi = $this->input->post('items_denominasi', TRUE);
        $items_kasbon = $this->input->post('items_kasbon', TRUE);

        if ($id!='' && $idocument!='' && $ddocument!='' && $ibagian!='' && $idarea!='' && $idtype!='' && $idcoa!='') {
            $cekkode = $this->mmaster->cek_kode_edit($idocument,$ibagian,$idocumentold,$ibagianold);
            if ($cekkode->num_rows()>0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $idocument,
                    'id'     => null
                );
            }else{
                $this->db->trans_begin();
                $this->mmaster->updateheader($id,$idocument,$ddocument,$ibagian,$idarea,$idtype,$idcoa,$vsaldo,$vtotal,$vselisih,$vsimpanan,$eremarkh);
                $this->mmaster->deletedenominasi($id);
                $this->mmaster->deletekasbon($id);
                if($items_denominasi != '' && $items_denominasi != null) {
                    foreach(@$items_denominasi as $iden) {
                        $id_denominasi = $iden['id_denominasi'];
                        $v_denominasi = replace_coma($iden['v_denominasi']);
                        $n_qty = replace_coma($iden['n_qty']);
                        $v_total = replace_coma($iden['v_total']);
                        $this->mmaster->insertdetaildenominasi($id,$id_denominasi,$v_denominasi,$n_qty,$v_total);
                    }
                }
                if($items_kasbon != '' && $items_kasbon != null) {
                    foreach(@$items_kasbon as $ibon) {
                        $dkasbon = formatYmd($ibon['dkasbon']);
                        $enama = $ibon['enama'];
                        $eremark = $ibon['eremark'];
                        $vjumlah = replace_coma($ibon['vjumlah']);
                        if($vjumlah > 0) {
                            $this->mmaster->insertdetailkasbon($id,$dkasbon,$enama,$eremark,$vjumlah);
                        }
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
        $this->load->view('pesan2', $data);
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
            'area'       => $this->mmaster->area()->result(),
            'denominasi' => $this->mmaster->denominasi()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetaildenominasi' => $this->mmaster->edititemdenominasi($this->uri->segment(4)),
            'datadetailkasbon' => $this->mmaster->edititemkasbon($this->uri->segment(4)),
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
            'istatus'    => $this->uri->segment(8),
            'bagian'     => $this->mmaster->bagian()->result(),
            'area'       => $this->mmaster->area()->result(),
            'denominasi' => $this->mmaster->denominasi()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetaildenominasi' => $this->mmaster->edititemdenominasi($this->uri->segment(4)),
            'datadetailkasbon' => $this->mmaster->edititemkasbon($this->uri->segment(4)),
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