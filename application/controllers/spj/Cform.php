<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '20720';
    public $i_menu_om_barang_jadi = '2020901';
    public $i_menu_om_material = '2020902';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->i_level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');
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

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => formatdmY($dfrom),
            'dto'       => formatdmY($dto),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_list', $data);
    }

    /*----------  DAFTAR DATA SPB  ----------*/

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

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto);
    }


    /* PER JASA MAKLOONAN */
    public function transfer()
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

        $customer = $this->input->post('idcustomer');
        if ($customer == '') {
            $customer  = $this->uri->segment(6);
            if ($customer == '') {
                $customer = 'ALL';
            }
        }
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
            'idcustomer' => $customer,
            'customer'   => $this->mmaster->customer_list()->result(),
        );

        $this->Logger->write('Membuka Menu List Transfer Makloon Jasa ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_referensi', $data);
    }

    /*----------  DAFTAR DATA TRANSFER OP  ----------*/

    public function data_referensi()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        $icustomer = $this->input->post('idcustomer', TRUE);
        if ($icustomer == '') {
            $icustomer = $this->uri->segment(6);
        }

        echo $this->mmaster->data_referensi($this->global['folder'], $this->i_menu, $dfrom, $dto, $icustomer);
    }

    public function save_transfer()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom    = $this->input->post('dfrom', true);
        $dto      = $this->input->post('dto', true);
        $idx      = $this->input->post('id');
        if ($idx) {
            $this->db->trans_begin();
            $data_om = explode(',', $idx);
            foreach ($data_om as $key) {
                $this->mmaster->save_transfer_makloon($key);
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                echo '<script>
                swal({
                    title: "Maaf :(",
                    text: "Data Gagal Disimpan",
                    showConfirmButton: true,
                    type: "error",
                    },function(){
                        show("' . $this->global['folder'] . '/cform/transfer/' . $dfrom . '/' . $dto . '","#main");
                        });
                </script>';
            } else {
                $this->db->trans_commit();
                echo '<script>
                swal({
                    title: "Yay :)",
                    text: "Data berhasil disimpan..",
                    showConfirmButton: true,
                    type: "success",
                    },function(){
                        show("' . $this->global['folder'] . '/cform/transfer/' . $dfrom . '/' . $dto . '","#main");
                        });
                </script>';
                $this->Logger->write('Simpan Data ' . $this->global['title']);
            }
        } else {
            echo '<script>
            swal({
                title: "Maaf :(",
                text: "Distributor Tidak Boleh Beda!",
                showConfirmButton: true,
                type: "error",
                },function(){
                    show("' . $this->global['folder'] . '/cform/transfer/' . $dfrom . '/' . $dto . '","#main");
                    });
            </script>';
        }
    }

    public function get_view()
    {
        header("Content-Type: application/json", true);
        $idx = _post('id');
        $data = [];
        if ($idx) {
            $explode = explode('|', $idx);
            $id = $explode[0];
            $table_name = $explode[1];
            $data = [
                'data' => $this->mmaster->get_data_header_om($id, $table_name)->row(),
                'detail' => $this->mmaster->get_data_detail_om($id, $table_name)->result(),
            ];
        }
        echo json_encode($data);
    }

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_edit', $data);
    }

    /*----------  MEMBUKA MENU APPROVE  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'istatus'    => $this->uri->segment(8),
            'ijenis'    => $this->uri->segment(10),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4))->result(),
            'i_supplier_group' => $this->uri->segment(9),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_approve', $data);
    }

    /*----------  MEMBUKA FORM DETAIL  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_view', $data);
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
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function cetak_om()
    {
        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);

        $query = $this->mmaster->get_data_om($id);
        if ($query->num_rows() == null) {
            return;
        }
        $id_om = $query->row()->id_referensi_makloon;
        $e_table_name = $query->row()->e_table_name;

        $query = $this->mmaster->get_company_customer($id_om, $e_table_name);
        if ($query->num_rows() == 0) {
            return;
        }
        $company_customer = $query->row();

        $query = $this->mmaster->get_company_customer_constant($company_customer->id);
        if ($query->num_rows() == 0) {
            return;
        }
        $company_customer_constant = [];
        foreach ($query->result() as $row) {
            $company_customer_constant[$row->constant] = $row->detail_constant;
        }

        if ($e_table_name == 'tm_order_makloon_barang_jadi') {
            $data_header = $this->mmaster->get_data_header_cetak_om_barang_jadi($id_om, $company_customer->id)->row();
            $detail = $this->mmaster->get_data_detail_om_barang_jadi($id_om);
        } else {
            $data_header = $this->mmaster->get_data_header_cetak_om_material($id_om, $company_customer->id)->row();
            $detail = $this->mmaster->get_data_detail_om_material($id_om);
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'data' => $data_header,
            'detail' => $detail,
            'id' => $id,
            'company' => $this->mmaster->get_company()->row(),
            'company_customer' => $company_customer,
            'company_customer_constant' => $company_customer_constant
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' No : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint_om', $data);
    }
}
/* End of file Cform.php */
