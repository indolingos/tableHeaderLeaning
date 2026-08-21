<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2040220';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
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
        $this->load->model($this->global['folder'] . '/mmaster');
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

        $iop = $this->uri->segment('4');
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

    public function changestatus(){

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Id : ' . $id);  
            echo json_encode(true);
        }
    }

    public function index_ref_edit() 
    {
        $id = $this->uri->segment(4);
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(5);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(6);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'data'       => $this->mmaster->data_header($id)->row(),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformrefedit', $data);
    }

    public function index_ref_view() 
    {
        $id = $this->uri->segment(4);
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(5);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(6);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'data'       => $this->mmaster->data_header($id)->row(),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformrefview', $data);
    }

    public function index_ref_approve() 
    {
        $id = $this->uri->segment(4);
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(5);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(6);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'data'       => $this->mmaster->data_header($id)->row(),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformrefapprove', $data);
    }

    public function list_referensi_data_edit()
    {        
        $id = $this->uri->segment(4);
        $d_from = $this->uri->segment(5);
        $d_from = date('Y-m-d', strtotime($d_from));

        $d_to = $this->uri->segment(6);
        $d_to = date('Y-m-d', strtotime($d_to));

        echo $this->mmaster->list_referensi_data_edit($this->id_company, $id, $d_from, $d_to);
    }

    public function list_referensi_data_view()
    {        
        $id = $this->uri->segment(4);
        $d_from = $this->uri->segment(5);
        $d_from = date('Y-m-d', strtotime($d_from));

        $d_to = $this->uri->segment(6);
        $d_to = date('Y-m-d', strtotime($d_to));

        echo $this->mmaster->list_referensi_data_view($this->id_company, $id, $d_from, $d_to);
    }

    public function proses_edit()
    {
        /* $selected = [];

        $items = $this->input->post('items');
        foreach ($items as $item) {
            if (@$item['chk'] != null and $item['chk'] == 'on') {
                $selected[] = [
                    'i_rv_item' => $item['i_rv_item'],
                ];
            }
        } */

        $id = $this->input->post('id');
        $d_document = $this->input->post('d_document');
        $i_document = $this->input->post('i_document');

        $items = $this->input->post('items');

        $this->db->trans_begin();
        $this->mmaster->update_header(
            $id, $i_document, $d_document, $this->id_company
        );

        $this->mmaster->delete_detail($id);

        foreach ($items as $key=>$item) {
            if (@$item['chk'] != null && $item['chk'] == 'on') {
                $id_nota = $item['id_nota'];
                $v_meterai_sisa = $item['v_meterai_sisa'];
    
                $this->mmaster->insert_detail(
                    $id, $id_nota, $v_meterai_sisa, $key
                );
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $i_document);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id,
            );
        }

        $this->load->view('pesan2', $data);
    }

    public function index_ref() 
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
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformref', $data);
    }

    public function list_referensi_data()
    {        
        $d_from = $this->uri->segment(4);
        $d_from = date('Y-m-d', strtotime($d_from));

        $d_to = $this->uri->segment(5);
        $d_to = date('Y-m-d', strtotime($d_to));

        echo $this->mmaster->list_referensi_data($this->id_company, $d_from, $d_to);
    }

    public function proses()
    {
        /* $selected = [];

        $items = $this->input->post('items');
        foreach ($items as $item) {
            if (@$item['chk'] != null and $item['chk'] == 'on') {
                $selected[] = [
                    'i_rv_item' => $item['i_rv_item'],
                ];
            }
        } */

        $d_document = date('Y-m-d');
        $i_document = $this->mmaster->generate_nomor_dokumen($d_document);

        $items = $this->input->post('items');
     
        $this->db->trans_begin();
        $id = $this->mmaster->runningid();
        $this->mmaster->insert_header(
            $id, $i_document, $d_document, $this->id_company
        );

        foreach ($items as $key=>$item) {
            if (@$item['chk'] != null && $item['chk'] == 'on') {
                $id_nota = $item['id_nota'];
                $v_meterai_sisa = $item['v_meterai_sisa'];
    
                $this->mmaster->insert_detail(
                    $id, $id_nota, $v_meterai_sisa, $key
                );
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_document);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id,
            );
        }

        $this->load->view('pesan2', $data);
    }
}
/* End of file Cform.php */