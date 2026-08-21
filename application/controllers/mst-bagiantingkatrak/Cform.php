<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '201040504';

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

        $this->lang->load('app_lang', 'indonesia');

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

    function data()
    {
        echo $this->mmaster->data($this->i_menu,$this->global['folder']);
    }

    public function statusPrint()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $id = $this->input->post("id", true);
        if ($id == "") {
            $id = $this->uri->segment(4);
        }
        if ($id != "") {
            $this->db->trans_begin();
            $data = $this->mmaster->statusPrint($id);
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write(
                    "Update status Print" . $this->global["title"] . " Id : " . $id
                );
                echo json_encode($data);
            }
        }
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

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function rak()
    {
        $filter = [];
        //$lokasi = $this->input->get('lokasi');
            $data = $this->mmaster->rak($this->input->get('q'));
            foreach($data->result() as $key){
                $filter[] = array(
                    'id'   => $key->id,  
                    'text' => '[' . $key->e_bagian_name . ' - ' . $key->e_zona_name . ' - ' . $key->e_lorong_name . '] ' . $key->i_rak . ' - ' . $key->e_rak_name,
                    'id_zona' => $key->id_zona,
                    'id_bagian' => $key->id_bagian,
                );
            }
            echo json_encode($filter);
    }

    public function parent()
    {
        $filter = [];
        //$lokasi = $this->input->get('lokasi');
            $data = $this->mmaster->parent($this->input->get('q'), $this->input->get('rak'));
            foreach($data->result() as $key){
                $filter[] = array(
                    'id'   => $key->id,  
                    'text' => '[' . $key->i_bagian . ' - ' . $key->i_zona . ' - ' . $key->i_lorong . ' - ' . $key->i_rak . '] ' . $key->i_tingkat_rak . ' - ' . $key->e_tingkat_rak_name,
                );
            }
            echo json_encode($filter);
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

        $ftingkatrak   = $this->input->post('ftingkatrak', TRUE);
        $enama     = $this->input->post('enama', TRUE);
        $irak   = $this->input->post('irak', TRUE);
        $ibagian   = $this->input->post('ibagian', TRUE);
        $izona   = $this->input->post('izona', TRUE);
        $itingkatrakrfid   = $this->input->post('itingkatrakrfid', TRUE);
        $iparent   = $this->input->post('iparent', TRUE);
        
        if ($enama != '' && $irak != ''){
            $ikode = $this->mmaster->generate_kode($ftingkatrak, $ibagian, $izona);
            $this->db->trans_begin();
            $id = $this->mmaster->insert($ikode,$enama,$irak,$itingkatrakrfid,$iparent,$ftingkatrak);
            
            if($this->db->trans_status() === False){
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            }else{
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$ikode);
                $data = array(
                    'sukses'  => true,
                    'kode'    => $ikode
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

        $id     = $this->uri->segment(4);
        $kode   = $this->uri->segment(5);

        $data   = $this->mmaster->cek_data($id)->row();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $data,
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id        = $this->input->post('id', TRUE);
        $ftingkatrak   = $this->input->post('ftingkatrak', TRUE);
        $enama     = $this->input->post('enama', TRUE);
        $irak   = $this->input->post('irak', TRUE);
        $ibagian   = $this->input->post('ibagian', TRUE);
        $izona   = $this->input->post('izona', TRUE);
        $itingkatrakrfid = $this->input->post('itingkatrakrfid', true);
        $iparent   = $this->input->post('iparent', TRUE);

        if ($id != '' && $enama != ''  && $irak != ''){
            $ikode = $this->mmaster->generate_kode($ftingkatrak, $ibagian, $izona, $id);
            $this->db->trans_begin();
            $this->mmaster->update($id,$ikode,$enama,$irak,$itingkatrakrfid,$iparent,$ftingkatrak);
            if($this->db->trans_status() === False){
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            }else{
                $this->db->trans_commit();
                $this->Logger->write('Update Data '.$this->global['title'].' Kode : '.$ikode);
                $data = array(
                    'sukses' => true,
                    'kode'   => $ikode
                );
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id     = $this->uri->segment(4);
        $kode   = $this->uri->segment(5);

        $data   = $this->mmaster->cek_data($id)->row();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $data,
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }
}

/* End of file Cform.php */