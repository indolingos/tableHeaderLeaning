<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2093601';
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
            'dto'       => formatdmY($dto)
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    /*----------  DAFTAR DATA SPJ  ----------*/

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

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $items = $this->input->post('items');

        $this->db->trans_begin();
        $data_bagian_gudangjasa = $this->mmaster->get_bagian_gudangjasa()->row();
        foreach ($items as $key => $item) {
            if (@$item['chk'] != null && $item['chk'] == 'on') {
                $idocumentreff = $item['idocument'];
                $iddocumentreff = $item['id'];
                $id_bagian_penerima = $item['id_bagian_penerima'];
                $d_receive = $item['d_receive'];

                $cekkode = $this->mmaster->cek_kode($iddocumentreff);
                if ($cekkode->num_rows() > 0) {
                    $data = array(
                        'sukses' => 'ada',
                        'kode'   => $idocumentreff,
                        'id'     => null
                    );
                    echo json_encode($data);
                    return;
                } else {
                    $id = $this->mmaster->runningid();
                    $idocument      = $this->mmaster->runningnumber(date('ym'), date('Y'), $data_bagian_gudangjasa->id);
                    $ddocument      = date('Y-m-d');
                    $data_header    = $this->mmaster->get_header_spj($iddocumentreff)->row();
                    $data_detail    = $this->mmaster->get_detail_spj($iddocumentreff)->result();
                    $this->mmaster->insertheader($id, $data_bagian_gudangjasa->id, $id_bagian_penerima, $iddocumentreff, $data_header->id_type_makloon, $data_header->id_referensi_makloon, $data_header->e_table_name, $idocument, $ddocument, $data_header->e_remark, $d_receive);
                    foreach ($data_detail as $row) {
                        $this->mmaster->insertdetail($id, $row->id_product, $row->i_product_jasa, $row->e_product_jasa_name, $row->id_satuan, $row->n_quantity, $row->n_quantity_sisa, $row->e_remark, $row->e_table_name);
                    }
                }
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'kode'   => $idocumentreff,
                'id'     => $id
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $idocument,
                'id'     => $id
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
        }

        echo json_encode($data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id');
        $id_bagian_penerima = $this->input->post('id_bagian_penerima');
        $idocument = $this->input->post('i_document');

        $this->db->trans_begin();
        $this->mmaster->update_bagian_penerima($id, $id_bagian_penerima);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'kode'   => $idocument,
                'id'     => $id
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $idocument,
                'id'     => $id
            );
            $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
        }

        echo json_encode($data);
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

    /*----------  REDIRECT KE FORM TRANSFER  ----------*/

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

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu List Order SPJ ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlistop', $data);
    }

    /*----------  DAFTAR DATA TRANSFER OP  ----------*/

    public function datatransfer()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        echo $this->mmaster->datatransfer($this->global['folder'], $this->i_menu, $dfrom, $dto);
    }

    public function generate_stb_keluar_masuk()
    {
        $id = $this->input->get('id');
        if ($id != null) {
            /** konvert id to array */
            $array_id = explode(',', $id);
            foreach ($array_id as $_id) {
                $this->mmaster->changestatus($_id, '6');
            }
            echo 'sussces';
            die();
        }

        echo 'error! ;(';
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
        $id_om = $query->row()->id_document_om;
        $e_table_name = $query->row()->e_table_name;

        $query = $this->mmaster->get_company_customer($id_om);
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