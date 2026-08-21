<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '20406';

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

    /*----------  DAFTAR DATA ALOKASI BIAYA PPH  ----------*/
    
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
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'istatus'    => $this->uri->segment(6),
            'number'     => "AH-".date('ym')."-123456",
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }
    
    /*----------  RUNNING NUMBER DOKUMEN  ----------*/

    public function number() 
    {
        $number = "";
        $f_jenis_alokasi = ($this->input->post('f_jenis_alokasi') == 'true') ? 't' : 'f';
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$f_jenis_alokasi);
        }
        echo json_encode($number);
    }

    /*----------  CEK KODE SUDAH ADA / BELUM  ----------*/

    public function cekkode() {
        if ($this->mmaster->cek_kode($this->input->post('kode',TRUE),$this->input->post('ibagian',TRUE))->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function supplier_customer()
    {
        $filter = [];
        $q = str_replace("'","",$this->input->get('q'));
        $f_jenis_alokasi = ($this->input->get('f_jenis_alokasi') == 'true') ? true : false;
        $name = ($f_jenis_alokasi) ? 'Pelanggan' : 'Supplier';
        $data = $this->mmaster->supplier_customer($q, $f_jenis_alokasi);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_supplier_customer.' - '.$row->e_supplier_customer_name,
                    'userdata' => [
                        'e_table_name' => $row->e_table_name
                    ]
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak Ada Data ' . $name,
            );   
        }
        echo json_encode($filter);
    }

    /*----------  GET BARANG JADI  ----------*/    

    public function nota()
    {
        $filter = [];
        $q = str_replace("'","",$this->input->get('q'));
        $f_jenis_alokasi = ($this->input->get('f_jenis_alokasi') == 'true') ? true : false;
        $id_supplier_customer = $this->input->get('id_supplier_customer');
        $data = $this->mmaster->nota($q, $f_jenis_alokasi, $id_supplier_customer);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_document.' - '.$row->d_document . $row->i_faktur_supplier,
                    'userdata' => [
                        'd_document' => $row->d_document,
                        'v_nota_netto' => $row->v_nota_netto,
                        'v_nota_sisa' => $row->v_nota_sisa,
                        'v_nota_dpp' => $row->v_nota_dpp,
                        'v_biaya_pph' => $row->v_biaya_pph,
                        'e_table_name' => $row->e_table_name,
                    ]
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak Ada Data Nota',
            );   
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL BARANG  ----------*/    

    public function getproduct()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->getproduct($this->input->post('idproduct'),$this->input->post('ddocument'))->result_array());
    }

    /*----------  SIMPAN DATA  ----------*/    

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        // $i_alokasi_id      = $this->input->post('i_alokasi_id', TRUE);
        $d_alokasi      = $this->input->post('d_alokasi', TRUE);
        if ($d_alokasi != '') {
            $d_alokasi  = formatYmd($d_alokasi);
        }
        $d_bukti_potong      = $this->input->post('d_bukti_potong', TRUE);
        if ($d_bukti_potong != '') {
            $d_bukti_potong  = formatYmd($d_bukti_potong);
        }
        $f_jenis_alokasi = $this->input->post('f_jenis_alokasi');
        if($f_jenis_alokasi == 'on') {
            $f_jenis_alokasi = 't';
            $i_type = '14'; /* AR */
        } else {
            $f_jenis_alokasi = 'f';
            $i_type = '15'; /* AP */
        }
        $ibagian        = $this->mmaster->bagian($i_type);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $id_supplier_customer       = $this->input->post('id_supplier_customer', TRUE);
        $e_table_name       = $this->input->post('e_table_name', TRUE);
        $i_bukti       = $this->input->post('i_bukti', TRUE);
        $v_bukti_potong       = str_replace(',', '', $this->input->post('v_bukti_potong', TRUE));   
        $v_bayar       = str_replace(',', '', $this->input->post('v_bayar', TRUE));   
        $v_sisa       = str_replace(',', '', $this->input->post('v_sisa', TRUE));   
        $jml            = $this->input->post('jml', TRUE);
        $items            = $this->input->post('items', TRUE);

        /** generate ulang nomor dokumen */
        $i_alokasi_id = $this->mmaster->runningnumber(
            date('ym', strtotime($d_alokasi)),
            date('Y', strtotime($d_alokasi)),
            $f_jenis_alokasi
        );

        if ($i_alokasi_id!='' && $d_alokasi!='' && $ibagian->num_rows() > 0 && $jml>0) {
            $cekkode = $this->mmaster->cek_kode($i_alokasi_id,$ibagian->row()->id);
            if ($cekkode->num_rows()>0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $i_alokasi_id,
                    'id'     => null
                );
            }else{
                $this->db->trans_begin();
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id,$i_alokasi_id,$d_alokasi,$d_bukti_potong,$f_jenis_alokasi,$ibagian->row()->id,$id_supplier_customer,$e_table_name,$i_bukti,$v_bukti_potong,$v_bayar,$v_sisa,$eremarkh);
                $no = 1;
                foreach($items as $row) {
                    $idnota = $row['idnota'];
                    $etablename = $row['etablename'];
                    $dnota = formatYmd($row['dnota']);
                    $vnotanetto = str_replace(",","",$row['vnotanetto']);
                    $vbiayapph = str_replace(",","",$row['vbiayapph']);
                    $vnotasisa = str_replace(",","",$row['vnotasisa']);
                    $eremark = $row['eremark'];
                    if($idnota != null || $idnota != '') {
                        $this->mmaster->insertdetail($id,$idnota,$etablename,$dnota,$vnotanetto,$vbiayapph,$vnotasisa,$eremark,$no);
                        $no++;
                    }
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $i_alokasi_id,
                        'id'     => $id
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $i_alokasi_id,
                        'id'     => $id
                    );
                    $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        }else{
            $data = array(
                'sukses' => false,
                'kode'   => $i_alokasi_id,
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
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
            'number'     => "AH-".date('ym')."-123456",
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
        $i_alokasi_id      = $this->input->post('i_alokasi_id', TRUE);
        $i_alokasi_id_old      = $this->input->post('i_alokasi_id_old', TRUE);
        $ibagianold      = $this->input->post('ibagianold', TRUE);
        $d_alokasi      = $this->input->post('d_alokasi', TRUE);
        if ($d_alokasi != '') {
            $d_alokasi  = formatYmd($d_alokasi);
        }
        $d_bukti_potong      = $this->input->post('d_bukti_potong', TRUE);
        if ($d_bukti_potong != '') {
            $d_bukti_potong  = formatYmd($d_bukti_potong);
        }
        $f_jenis_alokasi = $this->input->post('f_jenis_alokasi');
        if($f_jenis_alokasi == 'on') {
            $f_jenis_alokasi = 't';
            $i_type = '14'; /* AR */
        } else {
            $f_jenis_alokasi = 'f';
            $i_type = '15'; /* AP */
        }
        $ibagian        = $this->mmaster->bagian($i_type);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $id_supplier_customer       = $this->input->post('id_supplier_customer', TRUE);
        $e_table_name       = $this->input->post('e_table_name', TRUE);
        $i_bukti       = $this->input->post('i_bukti', TRUE);
        $v_bukti_potong       = str_replace(',', '', $this->input->post('v_bukti_potong', TRUE));   
        $v_bayar       = str_replace(',', '', $this->input->post('v_bayar', TRUE));   
        $v_sisa       = str_replace(',', '', $this->input->post('v_sisa', TRUE));   
        $jml            = $this->input->post('jml', TRUE);
        $items            = $this->input->post('items', TRUE);

        /** generate ulang nomor dokumen */
        /* $i_alokasi_id = $this->mmaster->runningnumber(
            date('ym', strtotime($d_alokasi)),
            date('Y', strtotime($d_alokasi)),
            $f_jenis_alokasi
        ); */

        if ($id != '' && $i_alokasi_id!='' && $d_alokasi!='' && $ibagian->num_rows() > 0 && $jml>0) {
            $cekkode = $this->mmaster->cek_kode_edit($i_alokasi_id,$ibagian->row()->id,$i_alokasi_id_old,$ibagianold);
            if ($cekkode->num_rows()>0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $i_alokasi_id,
                    'id'     => null
                );
            }else{
                $this->db->trans_begin();
                // $id = $this->mmaster->runningid();
                $this->mmaster->updateheader($id,$i_alokasi_id,$d_alokasi,$d_bukti_potong,$f_jenis_alokasi,$ibagian->row()->id,$id_supplier_customer,$e_table_name,$i_bukti,$v_bukti_potong,$v_bayar,$v_sisa,$eremarkh);
                $this->mmaster->delete($id);
                $no = 1;
                foreach($items as $row) {
                    $idnota = $row['idnota'];
                    $etablename = $row['etablename'];
                    $dnota = formatYmd($row['dnota']);
                    $vnotanetto = str_replace(",","",$row['vnotanetto']);
                    $vbiayapph = str_replace(",","",$row['vbiayapph']);
                    $vnotasisa = str_replace(",","",$row['vnotasisa']);
                    $eremark = $row['eremark'];
                    if($idnota != null || $idnota != '') {
                        $this->mmaster->insertdetail($id,$idnota,$etablename,$dnota,$vnotanetto,$vbiayapph,$vnotasisa,$eremark,$no);
                        $no++;
                    }
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $i_alokasi_id,
                        'id'     => $id
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $i_alokasi_id,
                        'id'     => $id
                    );
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        }else{
            $data = array(
                'sukses' => false,
                'kode'   => $i_alokasi_id,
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
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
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
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4)),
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
}
/* End of file Cform.php */