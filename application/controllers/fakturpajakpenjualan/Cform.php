<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '20706';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->id_company = $this->session->userdata('id_company');
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');
    }

    public function index()
    {
        $id_company = $this->session->userdata('id_company');
        $data = array(
            'folder' => $this->global['folder'],
            'title' => "" . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'all_seri_pajak' => $this->mmaster->get_all_seri_pajak($id_company)
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');
        $data = array(
            'folder' => $this->global['folder'],
            'title' => "" . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data' => $this->mmaster->get_seri_pajak($id)->row()
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_company = $this->session->userdata('id_company');
        $id = $this->input->post('id');
        $e_kode_awal = $this->input->post('e_kode_awal');
        $n_urut_awal = $this->input->post('n_urut_awal');
        $n_urut_akhir = $this->input->post('n_urut_akhir');
        $n_tahun = $this->input->post('n_tahun');

        $this->db->trans_begin();
        $this->mmaster->update_seri_pajak($id, $id_company, $e_kode_awal, $n_urut_awal, $n_urut_akhir, $n_tahun);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $id);
            $data = array(
                'sukses' => true,
                'kode'   => $e_kode_awal,
                'id'     => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function getiseri()
    {
        $ipajak = "";
        if ($this->input->post('ijenis', TRUE) != '') {
            $ipajak = $this->mmaster->getiseri($this->input->post('ijenis', TRUE));
        }
        echo json_encode($ipajak);
    }

    public function getnota()
    {
        $filter = [];
        $ijenis = $this->input->get('ijenis', TRUE);
        $dawal  = $this->input->get('jtawal', TRUE);
        $dakhir = $this->input->get('jtakhir', TRUE);
        $data   = $this->mmaster->getnota($ijenis, $dawal, $dakhir);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->i_document . ' || ' . $key->d_document,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function getdetail()
    {
        header("Content-Type: application/json", true);
        $ijenis     = $this->input->post('ijenis', FALSE);
        $jtawal     = $this->input->post('jtawal', FALSE);
        $jtakhir    = $this->input->post('jtakhir', FALSE);
        // $inotafrom  = $this->input->post('inotafrom', FALSE);
        // $inotato    = $this->input->post('inotato', FALSE);

        $query  = array(
            'detail' => $this->mmaster->getdetail($ijenis, $jtawal, $jtakhir)->result_array()
        );
        echo json_encode($query);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idcompany  = $this->session->userdata('id_company');
        $e_kode_awal = $this->input->post('e_kode_awal');
        $n_urut_awal = $this->input->post('n_urut_awal');
        $n_urut_akhir = $this->input->post('n_urut_akhir');
        $n_tahun = $this->input->post('n_tahun');

        $this->db->trans_begin();
        $this->mmaster->insert_seri_pajak($idcompany, $e_kode_awal, $n_urut_awal, $n_urut_akhir, $n_tahun);
        $insert_id = $this->db->insert_id();

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $insert_id);
            $data = array(
                'sukses' => true,
                'kode'   => $e_kode_awal,
                'id'     => $insert_id,
            );
        }

        $this->load->view('pesan2', $data);
    }
}   
/* End of file Cform.php */