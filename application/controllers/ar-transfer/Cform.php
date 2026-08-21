<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '204021301';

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
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $bank_data = $this->mmaster->bank();

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'bagian' => $this->mmaster->bagian()->result(),
            'number' => "TF-" . date('ym') . "-0001",
            'dfrom' => $this->uri->segment(4),
            'dto' => $this->uri->segment(5),
            'area' => $this->mmaster->area()->result(),
            'bank' => $bank_data,
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('i_bagian', TRUE), $this->input->post('i_area', TRUE), $this->input->post('id', TRUE));
        }
        echo json_encode($number);
    }

    public function cek_kode_ku()
    {
        $i_kum_id_manual = _post('i_kum_id_manual');
        $return = false;
        if ($i_kum_id_manual != '') {
            $return = $this->mmaster->cek_kode_ku($i_kum_id_manual);
        }
        echo json_encode($return);
    }

    /*----------  CARI CUSTOMER  ----------*/

    public function customer()
    {
        $filter = [];
        $data = $this->mmaster->customer(str_replace("'", "", $this->input->get('q')), $this->input->get('i_area'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->name
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI CUSTOMER  ----------*/

    public function salesman()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $i_area = $this->input->get('i_area');
        $i_customer = $this->input->get('i_customer');
        $d_kum = $this->input->get('d_kum');
        if (strlen($d_kum) > 0) {
            $d_kum = formatYm($d_kum);
        } else {
            $d_kum = date('Ym');
        }
        $data = $this->mmaster->salesman($cari, $i_area, $i_customer, $d_kum);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->name
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI DT  ----------*/

    public function dt()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $i_area = $this->input->get('i_area');
        $i_customer = $this->input->get('i_customer');
        $data = $this->mmaster->dt($cari, $i_area, $i_customer);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->name
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Tidak Ada Data"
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

        $i_bagian = $this->input->post('i_bagian');
        $i_kum_id = $this->input->post('i_kum_id');
        $i_kum_id_manual = $this->input->post('i_kum_id_manual');
        $d_kum = $this->input->post('d_kum');
        if (strlen($d_kum) > 0) {
            $d_kum = formatYmd($d_kum);
        } else {
            $d_kum = date('Y-m-d');
        }
        $i_area = $this->input->post('i_area');
        $i_customer = $this->input->post('i_customer');
        $i_salesman = $this->input->post('i_salesman');
        $i_dt = $this->input->post('i_dt');
        $i_bank = $this->input->post('i_bank');
        $v_jumlah = str_replace(",", "", $this->input->post('v_jumlah'));
        $e_send_name = $this->input->post('e_send_name');
        $e_remark = $this->input->post('e_remark');
        if ($i_bagian != '' && $d_kum != '' && $i_customer != '' && $i_area != '' && $v_jumlah > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->create($id, $i_kum_id, $i_bagian, $i_area, $i_customer, $i_salesman, $i_bank, $i_dt, $d_kum, $v_jumlah, $e_remark, $e_send_name, $i_kum_id_manual);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_kum_id,
                    'id' => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }

        $this->load->view('pesan2', $data);
    }

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $bank_data = $this->mmaster->bank();

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'area' => $this->mmaster->area()->result(),
            'bank' => $bank_data,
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
        $i_bagian = $this->input->post('i_bagian');
        $i_kum_id = $this->input->post('i_kum_id');
        $i_kum_id_manual = $this->input->post('i_kum_id_manual');
        $d_kum = $this->input->post('d_kum');
        if (strlen($d_kum) > 0) {
            $d_kum = formatYmd($d_kum);
        } else {
            $d_kum = date('Y-m-d');
        }
        $i_area = $this->input->post('i_area');
        $i_customer = $this->input->post('i_customer');
        $i_salesman = $this->input->post('i_salesman');
        $i_dt = $this->input->post('i_dt');
        $i_dt = (strlen(trim($i_dt)) > 0) ? $i_dt : null;
        $i_bank = $this->input->post('i_bank');
        $v_jumlah = str_replace(",", "", $this->input->post('v_jumlah'));
        $e_send_name = $this->input->post('e_send_name');
        $e_remark = $this->input->post('e_remark');
        if ($i_bagian != '' && $d_kum != '' && $i_customer != '' && $i_area != '' && $v_jumlah > 0) {
            $this->db->trans_begin();
            $this->mmaster->update($id, $i_kum_id, $i_bagian, $i_area, $i_customer, $i_salesman, $i_bank, $i_dt, $d_kum, $v_jumlah, $e_remark, $e_send_name, $i_kum_id_manual);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_kum_id,
                    'id' => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function changestatus()
    {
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
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode(true);
        }
    }

    /*----------  MEMBUKA MENU Approve  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $bank_data = $this->mmaster->bank();

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'area' => $this->mmaster->area()->result(),
            'bank' => $bank_data,
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $bank_data = $this->mmaster->bank();

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Lihat " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'area' => $this->mmaster->area()->result(),
            'bank' => $bank_data,
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }
}
/* End of file Cform.php */