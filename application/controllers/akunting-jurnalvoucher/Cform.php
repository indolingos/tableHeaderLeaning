<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '20303';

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


    public function index()
    {
        $dfrom = (_post('dfrom')=='') ? _uri(4) : _post('dfrom') ;
        $dto = (_post('dto')=='') ? _uri(5) : _post('dto') ;
        $dfrom = ($dfrom=='') ? date('01-m-Y') : $dfrom ;
        $dto = ($dto=='') ? date('d-m-Y') : $dto ;
        $data = array(
            'title'    => $this->global['title'],
            'folder'   => $this->global['folder'],
            'dfrom'    => date('d-m-Y', strtotime($dfrom)),
            'dto'      => date('d-m-Y', strtotime($dto)),
        );
        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    /** List Data */
    public function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    /** Redirect ke Form Tambah */
    public function add()
    {
        /** Cek Hak Akses, Apakah User Bisa Create */
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = decrypt_url(_uri(3));
        $dto = decrypt_url(_uri(4));
        $data = array(
            'title'      => $this->global['title'],
            'title_list' => $this->global['title'],
            'folder'     => $this->global['folder'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => $this->mmaster->running_number(date('ym'), date('Y'), date('m')),
        );
        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    /** Get Number */
    public function number()
    {
        $tanggal = $this->input->post('d_document', TRUE);
        if ($tanggal != '') {
            $number = $this->mmaster->running_number(date('ym', strtotime($tanggal)), date('Y', strtotime($tanggal)), date('m', strtotime($tanggal)));
        } else {
            $number = $this->mmaster->running_number(date('ym'), date('Y'), date('m'));
        }
        echo json_encode($number);
    }

    /** Get Data CoA */
    public function get_CoA()
    {
        $filter = [];
        $cari   = replace_kutip(_get('q'));
        $i_coa   = _get('i_coa');
        $data = $this->mmaster->get_CoA($cari, $i_coa);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->i_coa,
                'text' => $row->coa,
            );
        }
        echo json_encode($filter);
    }

    /** Simpan Data */
    public function save()
    {
        /** Cek Hak Akses, Apakah User Bisa Create */
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->form_validation->set_rules('i_document', 'i_document', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('d_document', 'd_document', 'trim|required|min_length[0]');
        $i_document = _post('i_document');
        $id = '';
        if ($this->form_validation->run() == false) {
            $data = array(
                'sukses' => false,
                'kode' => 'No Dokumen / Tanggal Dokumen ada yang kosong!',
                'id' => $id
            );
        } else {
            /** Jika Belum Ada Simpan Data */
            $this->db->trans_begin();
            $id = $this->mmaster->save();
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_document,
                    'id' => $id
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' No Dokumen : ' . $i_document);
                $data = array(
                    'sukses' => true,
                    'kode' => $i_document,
                    'id' => encrypt_url($id)
                );
            }
        }
        $this->load->view('pesan2', $data);
    }

    /** Redirect ke Form Edit */
    public function edit()
    {
        /** Cek Hak Akses, Apakah User Bisa Edit */
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = decrypt_url(_uri(4));
        $dfrom = decrypt_url(_uri(5));
        $dto = decrypt_url(_uri(6));
        $data = array(
            'title'      => $this->global['title'],
            'title_list' => $this->global['title'],
            'folder'     => $this->global['folder'],
            'data'       => $this->mmaster->get_data($id)->row(),
            'detail'     => $this->mmaster->get_data_detail($id)->result(),
            'bagian'     => $this->mmaster->bagian()->result(),
            'dfrom'      => $dfrom,
            'dto'        => $dto,
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    /** Update Data */
    public function update()
    {
        /** Cek Hak Akses, Apakah User Bisa Edit */
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->form_validation->set_rules('id', 'id', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('i_document', 'i_document', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('d_document', 'd_document', 'trim|required|min_length[0]');

        $id = _post('id');
        $i_document = _post('i_document');
        if ($this->form_validation->run() == false) {
            $data = array(
                'sukses' => false,
                'kode' => 'No Dokumen / Tanggal Dokumen ada yang kosong!',
                'id' => $id
            );
        } else {
            $this->db->trans_begin();
            $this->mmaster->update();
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_document,
                    'id' => $id
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Data ' . $this->global['title'] . ' No Dokumen : ' . $i_document);
                $data = array(
                    'sukses' => true,
                    'kode' => $i_document,
                    'id' => encrypt_url($id)
                );
            }
        }
        $this->load->view('pesan2', $data);
    }

    /** Cancel */
    public function delete()
    {
        /** Cek Hak Akses, Apakah User Bisa Hapus */
        $data = check_role($this->i_menu, 4);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->form_validation->set_rules('id', 'id', 'trim|required|min_length[0]');
        $id = $this->input->post('id', TRUE);
        if ($this->form_validation->run() == false) {
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_begin();
            $this->mmaster->cancel($id);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $this->logger->write('Cancel Data ' . $this->title . ' Id : ' . $id);
                $data = array(
                    'sukses' => true,
                );
            }
        }
        echo json_encode($data);
    }

    /** Redirect ke Form View */
    public function view()
    {
        /** Cek Hak Akses, Apakah User Bisa View */
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = decrypt_url(_uri(4));
        $dfrom = decrypt_url(_uri(5));
        $dto = decrypt_url(_uri(6));
        $data = array(
            'title'      => $this->global['title'],
            'title_list' => $this->global['title'],
            'folder'     => $this->global['folder'],
            'data'       => $this->mmaster->get_data($id)->row(),
            'detail'     => $this->mmaster->get_data_detail($id)->result(),
            'bagian'     => $this->mmaster->bagian()->result(),
            'dfrom'      => $dfrom,
            'dto'        => $dto,
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    /** Redirect ke Form View */
    public function approval()
    {
        /** Cek Hak Akses, Apakah User Bisa View */
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = decrypt_url(_uri(4));
        $dfrom = decrypt_url(_uri(5));
        $dto = decrypt_url(_uri(6));
        $data = array(
            'title'      => $this->global['title'],
            'title_list' => $this->global['title'],
            'folder'     => $this->global['folder'],
            'data'       => $this->mmaster->get_data($id)->row(),
            'detail'     => $this->mmaster->get_data_detail($id)->result(),
            'bagian'     => $this->mmaster->bagian()->result(),
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => encrypt_url($id),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function changestatus()
    {
        $id = decrypt_url(_post('id', true));
        $istatus = $this->input->post('istatus', true);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level && $this->i_level != 1) {
                echo json_encode('level');
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode(true);
        }
    }

    public function cetak()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id = decrypt_url($this->uri->segment(4));
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'data'          => $this->mmaster->get_data($id)->row(),
            'data_detail'   => $this->mmaster->get_data_detail($id)->result(),
            'company'       => $this->db->get_where('public.company', ['id' => $this->id_company])->row(),
        );

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }
}
/* End of file Cform.php */
