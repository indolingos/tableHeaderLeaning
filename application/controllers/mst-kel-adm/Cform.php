<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2011204';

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
        $this->global['title']  = $data[0]['e_menu'];


        $this->id_company = $this->session->userdata('id_company');

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                echo json_encode($data);
            }
        }
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode_kelurahan', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'provinsi'      => $this->db->order_by(2)->get_where('tr_provinsi',['f_status'=> 't'])->result(),
        );


        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function get_kota()
    {
        $filter = [];
        $cari = replace_kutip(_get('q'));
        $provinsi = replace_kutip(_get('provinsi'));
        if ($provinsi != '') {
            $data = $this->mmaster->get_kota($provinsi, $cari);
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id' => $row->id,
                        'text' => $row->i_kode . ' ~ ' . $row->e_kota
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
                'text' => "Pilih Provinsi Terlebih Dahulu!"
            );
        }
        echo json_encode($filter);
    }

    public function get_kecamatan()
    {
        $filter = [];
        $cari = replace_kutip(_get('q'));
        $provinsi = replace_kutip(_get('provinsi'));
        $kota = replace_kutip(_get('kota'));
        if ($provinsi != '' && $kota != '') {
            $data = $this->mmaster->get_kecamatan($provinsi,$kota, $cari);
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id' => $row->id,
                        'text' => $row->i_kode . ' ~ ' . $row->e_kecamatan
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
                'text' => "Pilih Provinsi dan Kota Terlebih Dahulu!"
            );
        }
        echo json_encode($filter);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $provinsi        = $this->input->post('provinsi', TRUE);
        $kota            = $this->input->post('kota', TRUE);
        $kecamatan       = $this->input->post('kecamatan', TRUE);
        $kode_kelurahan  = $this->input->post('kode_kelurahan', TRUE);
        $nama_kelurahan  = $this->input->post('nama_kelurahan', TRUE);

        if ($kode_kelurahan != '' && $nama_kelurahan != '' && $kecamatan != '' && $kota != '' && $provinsi != '') {
            $cekada = $this->mmaster->cek_kode($kode_kelurahan);
            if ($cekada->num_rows() > 0) {
                $data = array(
                    'sukses' => false,
                    'kode'    => 'kode sudah ada'
                );
            } else {
                $this->db->trans_begin();
                $this->mmaster->insert($kode_kelurahan, $nama_kelurahan, $kecamatan, $kota, $provinsi);
                if ($this->db->trans_status() === False) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode' => $kode_kelurahan
                    );
                } else {
                    $this->db->trans_commit();
                    $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $kode_kelurahan);
                    $data = array(
                        'sukses'  => true,
                        'kode'    => $kode_kelurahan
                    );
                }
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $kode_kelurahan
            );
        }
        $this->load->view('pesan', $data);
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'data'          => $this->mmaster->cek_data($id)->row(),
            'provinsi'      => $this->db->order_by(2)->get_where('tr_provinsi',['f_status'=> 't'])->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $provinsi        = $this->input->post('provinsi', TRUE);
        $kota            = $this->input->post('kota', TRUE);
        $kecamatan       = $this->input->post('kecamatan', TRUE);
        $kode_kelurahan  = $this->input->post('kode_kelurahan', TRUE);
        $nama_kelurahan  = $this->input->post('nama_kelurahan', TRUE);

        if ($id != '' && $kode_kelurahan != '' && $nama_kelurahan != '' && $kecamatan != '' && $kota != '' && $provinsi != '') {
            $this->db->trans_begin();
            $this->mmaster->update($id, $kode_kelurahan, $nama_kelurahan, $kecamatan, $kota, $provinsi);
            if ($this->db->trans_status() === False) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $kode_kelurahan);
                $data = array(
                    'sukses' => true,
                    'kode'   => $kode_kelurahan
                );
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->cek_data($id)->row()
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }
}

/* End of file Cform.php */