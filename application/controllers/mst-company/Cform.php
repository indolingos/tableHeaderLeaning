<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010910';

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

    public function status()
    {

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

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'jenis_pph'     => $this->mmaster->get_jenis_pph()->result(),
        );


        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $icompany     = $this->mmaster->runningid();
        $short = $this->input->post('short', TRUE);         
        $ecompany = $this->input->post('ecompany', TRUE);  
        $ecompanyaddress = $this->input->post('ecompanyaddress', TRUE);         
        $ntarif = $this->input->post('ntarif', TRUE);         
        $idjenispph = $this->input->post('idjenispph', TRUE);    

        if ($icompany != '' && $short != '' && $ecompany != ''){
            $cekada = $this->mmaster->cek_data($icompany);
            if($cekada->num_rows() > 0){
                $data = array(
                    'sukses' => false
                );
            }else{
                $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$icompany);
                $this->mmaster->insert($icompany, $short, $ecompany, $ecompanyaddress, $ntarif, $idjenispph);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $ecompany
                );
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $icompany = $this->uri->segment('4');

        $list_e_jenis_company = [
            'jasa', 'produksi', 'tekstil'
        ];

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'jenis_pph'     => $this->mmaster->get_jenis_pph()->result(),
            'data'          => $this->mmaster->cek_data($icompany)->row(),
            'list_e_jenis_company' => $list_e_jenis_company,
            'list_key_constant' => $this->mmaster->get_list_key_constant()
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit-company', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $icompany     = $this->input->post('icompany', TRUE); 
        $short = $this->input->post('short', TRUE);         
        $ecompany = $this->input->post('ecompany', TRUE);         
        $ecompanyaddress = $this->input->post('ecompanyaddress', TRUE);         
        $ntarif = $this->input->post('ntarif', TRUE);         
        $idjenispph = $this->input->post('idjenispph', TRUE);         

        if ($icompany != '' && $short != '' && $ecompany != ''){
            $cekada = $this->mmaster->cek_data($icompany);
            if($cekada->num_rows() > 0){                
                $this->mmaster->update($icompany, $short, $ecompany, $ecompanyaddress, $ntarif, $idjenispph);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $icompany
                );
            }else{
                $data = array(
                    'sukses' => false
                );
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }

    public function update_company()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $icompany     = $this->input->post('icompany', TRUE);
        $short = $this->input->post('short', TRUE);
        $ecompany = $this->input->post('ecompany', TRUE);
        $ecompanyaddress = $this->input->post('ecompanyaddress', TRUE);         
        $ntarif = $this->input->post('ntarif', TRUE);         
        $id_jenis_pph = $this->input->post('id_jenis_pph', TRUE);
        $e_jenis_company = $this->input->post('e_jenis_company', TRUE);
        $f_jasa = 'f';
        if (@$this->input->post('f_jasa') == 'on') {
            $f_jasa = 't';
        }

        $f_plus_ppn = 'f';
        if (@$this->input->post('f_plus_ppn') == 'on') {
            $f_plus_ppn = 't';
        }

        $f_stock_gudang_jadi = 'f';
        if (@$this->input->post('f_stock_gudang_jadi') == 'on') {
            $f_stock_gudang_jadi = 't';
        }

        $f_plus_meterai = 'f';
        if (@$this->input->post('f_plus_meterai') == 'on') {
            $f_plus_meterai = 't';
        }

        $f_hitungan_jahit = 'f';
        if (@$this->input->post('f_hitungan_jahit') == 'on') {
            $f_hitungan_jahit = 't';
        }

        $f_rfid = 'f';
        if (@$this->input->post('f_rfid') == 'on') {
            $f_rfid = 't';
        }

        $v_meterai_limit = str_replace(",", "", $this->input->post('v_meterai_limit'));
        $v_meterai_limit = (int) $v_meterai_limit;
        
        $v_meterai = str_replace( "," ,"", $this->input->post('v_meterai'));
        $v_meterai = (int) $v_meterai;
        
        $this->db->trans_begin();

        /** update image */
        $this->update_stempel();
        $this->update_kop_surat();
        /** update image */

        $this->mmaster->update_company(
            $icompany,
            $ecompanyaddress,
            $ntarif,
            $id_jenis_pph,
            $e_jenis_company,
            $f_jasa,
            $f_plus_ppn,
            $f_stock_gudang_jadi,
            $f_hitungan_jahit,
            $f_rfid,
            $f_plus_meterai,
            $v_meterai_limit,
            $v_meterai
        );

        /** update constant */
        $items = $this->input->post('items');
        $this->mmaster->update_constant($items);

        if(($this->db->trans_status()=== False)){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update status '.$this->global['title'].' Id : '.$icompany);
            $data = array(
                'sukses' => true,
                'kode' => $short
            );
        }

        $this->load->view('pesan', $data);  
    }

    private function update_stempel()
    {
        $company = $this->mmaster->get_company($this->id_company)->row();
        $data_update = [];

        // $file_stempel = $this->input->post('e_path_stempel', TRUE);
        $file_stempel = $_FILES['e_path_stempel']['name'];
        if (!empty($file_stempel)) {
            if (isset($config['upload_path'])) {
                $config['upload_path'] = null;
            }
            $config['upload_path'] = './assets/stempel/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if ($this->upload->do_upload('e_path_stempel')) {
                $upload = $this->upload->data();
                // remove old file
                if (!empty($company->e_path_stempel)) {
                    $old = FCPATH . 'assets/stempel/' . $company->e_path_stempel;

                    if (file_exists($old)) {
                        unlink($old);
                    }
                }

                $data_update['e_path_stempel'] = $upload['file_name'];
            }

        }

        if ($this->input->post('delete_stempel') == 1 && empty($_FILES['e_path_stempel']['name'])) {
            if (!empty($company->e_path_stempel)) {
                $old = FCPATH . 'assets/stempel/' . $company->e_path_stempel;
                if (file_exists($old)) {
                    unlink($old);
                }
            }
            $data_update['e_path_stempel'] = null;
        }

        $this->mmaster->update_e_path_stempel($this->id_company, $data_update);
    }

    private function update_kop_surat()
    {
        $company = $this->mmaster->get_company($this->id_company)->row();
        $data_update = [];

        // $file_stempel = $this->input->post('e_path_stempel', TRUE);
        $file_stempel = $_FILES['e_path_kop_surat']['name'];
        if (!empty($file_stempel)) {
            if (isset($config['upload_path'])) {
                $config['upload_path'] = null;
            }
            $config['upload_path'] = './assets/kopsurat/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if ($this->upload->do_upload('e_path_kop_surat')) {
                $upload = $this->upload->data();
                // remove old file
                if (!empty($company->e_path_kop_surat)) {
                    $old = FCPATH . 'assets/kopsurat/' . $company->e_path_kop_surat;

                    if (file_exists($old)) {
                        unlink($old);
                    }
                }

                $data_update['e_path_kop_surat'] = $upload['file_name'];
            }

        }

        if ($this->input->post('delete_kop_surat') == 1 && empty($_FILES['e_path_kop_surat']['name'])) {
            if (!empty($company->e_path_kop_surat)) {
                $old = FCPATH . 'assets/kopsurat/' . $company->e_path_kop_surat;
                if (file_exists($old)) {
                    unlink($old);
                }
            }
            $data_update['e_path_kop_surat'] = null;
        }

        $this->mmaster->update_e_path_kop_surat($this->id_company, $data_update);
    }


}
/* End of file Cform.php */