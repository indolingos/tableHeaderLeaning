<?php
defined('BASEPATH') or exit('No direct script access allowed');



class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '2020902';
    // public $i_menu_penerimaan_order_spj = '2093601';
    public $i_menu_Spj = '2093601';
    public $i_menu_spj = '20720';


    protected $MODEL_CODE = 'ordermakloonmaterial';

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

        $this->load->model($this->global['folder'] . '/Mmodel', 'mmaster');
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

        $refresh = 0;
        if (@$this->uri->segment(6) == 'refresh') {
            $refresh = 1;
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'refresh' => $refresh
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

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
        $refresh = $this->uri->segment(6);
        if (@$refresh == 1) {
            $this->refresh_generate_order_makloon_barang_jadi($dfrom, $dto);
        }
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = $this->input->post('dfrom');
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto');
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        if ($dfrom) {
            $tmp   = explode('-', $dfrom);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $dfrom1 = $year . '-' . $month . '-' . $day;
        }
        if ($dto) {
            $tmp   = explode('-', $dto);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $dto1 = $year . '-' . $month . '-' . $day;
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom1,
            'dto'        => $dto1,
            'dfrom1'     => $dfrom,
            'dto1'       => $dto
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }


    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $thbl = date('ym', strtotime($this->input->post('tgl', TRUE)));
            $tgl = strtotime($this->input->post('tgl', TRUE));
            $number = $this->mmaster->runningnumber($thbl, date('Y', $tgl));
        }
        echo json_encode($number);
    }


    public function simpan()
    {
        /** fungsi simpan dipanggli atau di-generate dari modul
         * STB Pengadaan
         * STB Finishing
         * Pengeluaran SJ Makloon Finishing
         * Pengeluaran Makloon packing
         * STB Gudang Material Cutting
         *
         */

        return;
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'data' => $this->mmaster->get_data_header($id)->row(),
            'detail' => $this->mmaster->get_data_detail($id),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit2', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** fungsi update untuk tanggal dan harga */

        $id = $this->input->post('id', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        $d_document = formatYmd($d_document);
        $e_remark = $this->input->post('e_remark', TRUE);

        $items = $this->input->post('items');

        $this->db->trans_begin();
        $this->mmaster->update_header($id, $d_document, $e_remark);

        foreach ($items as $item) {
            $id_item = $item['id'];

            $v_price = $item['v_price'];
            $v_price = str_replace(",", "", $v_price);

            $v_price_manual = $item['v_price_manual'];
            $v_price_manual = str_replace(",", "", $v_price_manual);

            /** kondisi sementara v_price_manual hidden, makan nilai ambil dari v_price */
            if ((int) $v_price_manual <= 0 && (int) $v_price > 0) {
                $v_price_manual = $v_price;
            }

            $v_total = $item['v_total'];
            $v_total = str_replace(",", "", $v_total);

            $v_diskon_1 = $item['v_diskon_1'];
            $v_diskon_1 = str_replace(",", "", $v_diskon_1);

            $v_dpp = $item['v_dpp'];
            $v_dpp = str_replace(",", "", $v_dpp);

            $v_dpp_lain = $item['r_dpp_lain'];
            $v_dpp_lain = str_replace(",", "", $v_dpp_lain);

            $v_ppn = $item['v_ppn'];
            $v_ppn = str_replace(",", "", $v_ppn);

            $v_netto = $item['v_netto'];
            $v_netto = str_replace(",", "", $v_netto);

            $e_remark = $item['e_remark'];
            $this->mmaster->update_detail($id_item, $v_price_manual, $v_total, $v_diskon_1, $v_dpp, $v_dpp_lain, $v_ppn, $v_netto, $e_remark);
        }

        $this->mmaster->update_header_total($id);

        $data = array(
            'sukses' => true,
            'kode'   => $i_document,
            'id'     => $id,
        );
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id,
            );

            $this->Logger->write('Update detail ' . $this->global['folder'] . 'Id : ' . $id);
        }

        $this->load->view('pesan', $data);
    }

    public function update_remark_gudang()
    {
        $items = $this->input->post('items');

        $this->db->trans_begin();

        foreach ($items as $item) {

            $id = $item['id'];
            $remark = $item['e_remark_gudang'];

            $this->db->where('id', $id);
            $this->db->update('tm_order_makloon_material_item', [
                'e_remark_gudang' => $remark
            ]);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode([
                'status'  => false,
                'message' => 'Keterangan Pembelian Gagal Diperbarui.'
            ]);
        } else {
            $this->db->trans_commit();
            echo json_encode([
                'status'  => true,
                'message' => 'Keterangan Pembelian Berhasil Diperbarui.'
            ]);
        }

    }


    public function changestatus()
    {
        $id      = $this->input->post('id', true);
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $idcompany = $this->session->userdata('id_company');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'data' => $this->mmaster->get_data_header($id)->row(),
            'detail' => $this->mmaster->get_data_detail($id),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove2', $data);
    }


    public function view()
    {
        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'data' => $this->mmaster->get_data_header($id)->row(),
            'detail' => $this->mmaster->get_data_detail($id),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview2', $data);
    }

    public function cetak()
    {
        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'data' => $this->mmaster->get_data_header_cetak($id)->row(),
            'detail' => $this->mmaster->get_data_detail($id),
            'id' => $id,
            'company' => $this->mmaster->get_company()->row(),
            'company_jasa' => $this->mmaster->get_company_jasa($id)->row()
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' No : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint2', $data);
    }

    public function cetak_V3()
    {
        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'data' => $this->mmaster->get_data_header_cetak($id)->row(),
            'detail' => $this->mmaster->get_data_detail($id),
            'id' => $id
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' No : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint3', $data);
    }

    /*----------  UPDATE STATUS PRINT  ----------*/

    public function updateprint()
    {
        $id = $this->input->post('id', true);
        $this->db->trans_begin();
        $this->mmaster->updateprint($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo 'fail';
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Print ' . $this->global['folder'] . ' Id : ' . $id);
            echo $id;
        }
    }

    public function refresh_generate_order_makloon_barang_jadi($dfrom=null, $dto=null)
    {
        require_once APPPATH . 'libraries/Generator_order_makloon.php';

        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);

        $all_order = $this->mmaster->get_all_order($dfrom, $dto);
        foreach ($all_order->result() as $row) {
            $generator = new Generator_order_makloon($this->id_company, null, null, $row->table_name);
            $generator->generate($row->id);
        }
    }

    public function cetak_ulang()
    {
        $response = [
            'status' => 'error',
            'message' => 'An error occured'
        ];

        $id = $this->input->post('id', true);
        $this->db->trans_begin();
        $this->mmaster->cetak_ulang($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Cetak Ulang ' . $this->global['folder'] . ' Id : ' . $id);

            $response['status'] = 'success';
            $response['message'] = 'Cetak ulang berhasil';
        }

        echo json_encode($response);
    }

    public function generate_ulang()
    {
        $response = [
            'status' => 'error',
            'message' => 'An error occured'
        ];

        $id = $this->input->post('id', true);
        $this->db->trans_begin();

        /** periksa dan update harga */
        $this->mmaster->check_update_makloon_price($id);

        require_once APPPATH . 'libraries/Generator_order_makloon.php';
        $table_name = $this->mmaster->get_tablename($id);
        $generator = new Generator_order_makloon($this->id_company, null, null, $table_name);
        $generator->generate($id);

        // $this->mmaster->generate_ulang($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Cetak Ulang ' . $this->global['folder'] . ' Id : ' . $id);

            $response['status'] = 'success';
            $response['message'] = 'Cetak ulang berhasil';
        }

        echo json_encode($response);
    }

    public function generate_ulang_all()
    {
        $response = [
            'status' => false,
            'message' => 'Invalid parameters'
        ];

        $d_from = $this->uri->segment(4);
        $d_to = $this->uri->segment(5);

        if ($d_from != null && $d_to != null) {
            $this->db->trans_begin();

            require_once APPPATH . 'libraries/Generator_order_makloon.php';
            $generator = new Generator_order_makloon_all($this->id_company, $d_from, $d_to, $this->MODEL_CODE);
            $generator->generate_all();

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Generate Ulang ' . $this->global['folder']);

                $response['status'] = 'success';
                $response['message'] = 'Generate ulang berhasil';
            }
        }

        echo json_encode($response);
    }

}
/* End of file Cform.php */
