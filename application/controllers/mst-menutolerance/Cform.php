<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010913';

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
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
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
            'menu'          => $this->mmaster->menu()->result(),
            'reftype'       => $this->mmaster->get_reference_types()->result()
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $imenu     = $this->input->post('imenu', TRUE);
        $eremark   = $this->input->post('eremark', TRUE);

        $items = $this->input->post('items', TRUE);
        $jml = $this->input->post('jml', TRUE);

        if ($imenu != '') {
            $this->db->trans_begin();

            $id_header = $this->mmaster->insert_header($imenu, $eremark);

            if (is_array($items) && count($items) > 0) {
                foreach ($items as $row) {
                    $v_priority = $row['npriority'];
                    $v_reftype = $row['ereferencetype'];
                    $v_idref = (array_key_exists('idreference', $row)) ? $row['idreference'] : '';
                    $v_toltype = $row['etolerancetype'];
                    $v_tolerance = $row['ntolerance'];

                    if ($v_reftype != '' && $v_toltype != '') {
                        $this->mmaster->insert_item($id_header, $v_priority, $v_reftype, $v_idref, $v_toltype, $v_tolerance);
                    }
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode Menu : ' . $imenu);
                $data = array(
                    'sukses' => true,
                    'kode'   => $imenu,
                    'id'     => $id_header,
                );
            }
        } else {
            $data = array('sukses' => false);
        }
        $this->load->view('pesan2', $data);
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
            'id'            => $id,
            'data'          => $this->mmaster->get_header($id)->row(),
            'detail'        => $this->mmaster->get_items($id)->result(),
            'reftype'       => $this->mmaster->get_reference_types()->result()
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

        $id        = $this->input->post('id', TRUE);
        $imenu     = $this->input->post('imenu', TRUE);
        $eremark   = $this->input->post('eremark', TRUE);

        $items = $this->input->post('items', TRUE);
        $jml = $this->input->post('jml', TRUE);

        if ($id != '') {
            $this->db->trans_begin();

            $this->mmaster->update_header($id, $eremark);
            $this->mmaster->delete_items($id);

            if (is_array($items) && count($items) > 0) {
                foreach ($items as $row) {
                    $v_priority = $row['npriority'];
                    $v_reftype = $row['ereferencetype'];
                    $v_idref = (array_key_exists('idreference', $row)) ? $row['idreference'] : '';
                    $v_toltype = $row['etolerancetype'];
                    $v_tolerance = $row['ntolerance'];

                    if ($v_reftype != '' && $v_toltype != '') {
                        $this->mmaster->insert_item($id, $v_priority, $v_reftype, $v_idref, $v_toltype, $v_tolerance);
                    }
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Data ' . $this->global['title'] . ' ID : ' . $id);
                $data = array(
                    'sukses' => true,
                    'kode'   => $imenu,
                    'id'     => $id,
                );
            }
        } else {
            $data = array('sukses' => false);
        }
        $this->load->view('pesan2', $data);
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'data'          => $this->mmaster->get_header($id)->row(),
            'detail'        => $this->mmaster->get_items($id)->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function referencetype()
    {
        $filter = [];
        $q = $this->input->get('q', TRUE);
        $data = $this->mmaster->get_reference_types($q);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->i_code,
                    'text' => $row->e_name,
                    'data' => json_encode($row),
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak ada data reference type',
            );
        }
        echo json_encode($filter);
    }

    public function reference()
    {
        $filter = [];
        $table = $this->input->get('e_table_name', TRUE);
        $q = $this->input->get('q', TRUE);
        $data = $this->mmaster->get_reference($table, $q);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_code . ' - ' . $row->e_name,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak ada data reference',
            );
        }
        echo json_encode($filter);
    }
}
/* End of file Cform.php */
