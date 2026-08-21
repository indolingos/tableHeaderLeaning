<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '204021302';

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

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'bagian' => $this->mmaster->bagian()->result(),
            'number' => "DT-" . date('ym') . "-0001",
            'dfrom' => $this->uri->segment(4),
            'dto' => $this->uri->segment(5),
            'all_area' => $this->mmaster->area()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('i_area', TRUE), $this->input->post('id', TRUE));
        }
        echo json_encode($number);
    }

    public function generate_nomor_dokumen()
    {
        $number = "";

        if ($this->input->post('tgl', TRUE) != '') {
            $id_bagian = $this->input->post('ibagian');
            $tanggal = $this->input->post('tgl');
            $number = $this->mmaster->generate_nomor_dokumen($id_bagian, $tanggal);
        }

        echo json_encode($number);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function cekkodeedit()
    {
        $data = $this->mmaster->cek_kodeedit($this->input->post('kode', TRUE), $this->input->post('kodeold', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  CARI BARANG  ----------*/

    public function nota()
    {
        $filter = [];
        $data = $this->mmaster->nota(str_replace("'", "", $this->input->get('q')), $this->input->get('i_area'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->i_document . ' - ' . $row->e_customer_name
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

    /*----------  GET DETAIL NOTA  ----------*/

    public function detailnota()
    {
        header("Content-Type: application/json", true);
        $query = array(
            'detail' => $this->mmaster->detailnota($this->input->post('id'))->result_array()
        );
        echo json_encode($query);
    }

    public function __simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->input->post('ibagian');
        $i_dt_id = $this->input->post('i_dt_id');
        $d_dt = $this->input->post('d_dt');
        if (strlen($d_dt) > 0) {
            $d_dt = formatYmd($d_dt);
        } else {
            $d_dt = date('Y-m-d');
        }
        $i_area = $this->input->post('i_area');
        $v_jumlah = $this->input->post('v_jumlah');
        $jml = $this->input->post('jml');

        if ($ibagian != '' && $d_dt != '' && $ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->create_header($id, $i_dt_id, $ibagian, $i_area, $d_dt, $v_jumlah);
            $no = 0;
            for ($x = 1; $x <= $jml; $x++) {
                $i_nota = $this->input->post('i_nota' . $x);

                if ($i_nota != "" || $i_nota != NULL || strlen($i_nota) > 0) {
                    $no++;
                    $d_nota = $this->input->post('d_nota_' . $x);
                    $v_bayar = str_replace(",", ".", $this->input->post('v_nota_' . $x));
                    $v_sisa = str_replace(",", ".", $this->input->post('v_sisa_' . $x));
                    $this->mmaster->create_detail($id, $i_nota, $d_nota, $v_sisa, $v_bayar, $no);
                }
            }
            //die();
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_dt_id,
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

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_bagian = $this->input->post('ibagian');
        $i_dt_id = $this->input->post('i_dt_id');
        $d_dt = $this->input->post('d_dt');
        /** reformat tanggal */
        $d_dt = formatYmd($d_dt);

        $id_area = $this->input->post('id_area');
        $id_customer = $this->input->post('id_customer');
        $id_salesman = $this->input->post('id_salesman');
        $id_daftar_tagihan = $this->input->post('id_daftar_tagihan');
        $keterangan = $this->input->post('keterangan');
        $items = $this->input->post('items');

        $grand_total = $this->input->post('grand_total');
        $grand_total = str_replace(".", "", $grand_total);

        $i_kode_group_bayar = $this->input->post('i_kode_group_bayar');

        $result = [
            'sukses' => false,
            'kode' => '-',
            'id' => '-'
        ];

        /** insert table */
        $this->db->trans_begin();
        // $this->mmaster->create_header($id, $i_dt_id, $ibagian, $i_area, $d_dt, $v_jumlah);
        $this->mmaster->insert_tunai(
            $i_dt_id,
            $d_dt,
            $id_bagian,
            $id_company = null,
            $id_area,
            $id_customer,
            $id_salesman,
            $id_daftar_tagihan,
            $keterangan,
            $grand_total
        );

        $insert_id = $this->db->insert_id();

        foreach ($items as $item) {
            $i_nota = $item['i_nota'];
            $v_jumlah = $item['bayar'];
            $v_jumlah = str_replace(".", "", $v_jumlah);
            $this->mmaster->insert_tunai_item($insert_id, $i_nota, $v_jumlah, null, $i_kode_group_bayar);
        }

        if ($this->db->trans_status()) {
            $this->db->trans_commit();
            $result = [
                'sukses' => true,
                'kode' => $i_dt_id,
                'id' => $insert_id
            ];
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $insert_id);
        } else {
            $this->db->trans_rollback();
        }

        $this->load->view('pesan2', $result);
    }

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'all_area' => $this->mmaster->area()->result(),
            'all_customer' => $this->mmaster->get_all_customer()->result(),
            'all_salesman' => $this->mmaster->get_all_salesman()->result()
            // 'doc' => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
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

        $id = $this->input->post('id');
        $id_bagian = $this->input->post('ibagian');
        $i_tunai_id = $this->input->post('i_tunai_id');
        $d_dt = $this->input->post('d_dt');
        /** reformat tanggal */
        $d_dt = formatYmd($d_dt);

        $id_area = $this->input->post('id_area');
        $id_customer = $this->input->post('id_customer');
        $id_sales = $this->input->post('id_sales');
        $id_daftar_tagihan = $this->input->post('id_daftar_tagihan');
        $keterangan = $this->input->post('keterangan');
        $items = $this->input->post('items');

        $grand_total = $this->input->post('grand_total');
        $grand_total = str_replace(".", "", $grand_total);

        $result = [
            'sukses' => false,
            'kode' => '-',
            'id' => '-'
        ];

        /** insert table */
        $this->db->trans_begin();
        // $this->mmaster->create_header($id, $i_dt_id, $ibagian, $i_area, $d_dt, $v_jumlah);
        $this->mmaster->update_tunai(
            $i_tunai_id,
            $d_dt,
            $id_bagian,
            $id_company = null,
            $id_area,
            $id_customer,
            $id_sales,
            $id_daftar_tagihan,
            $keterangan,
            $grand_total,
            $id
        );

        $this->mmaster->delete_tunai_item($id);

        foreach ($items as $item) {
            $i_nota = $item['i_nota'];
            $v_jumlah = $item['bayar'];
            $v_jumlah = str_replace(".", "", $v_jumlah);
            $this->mmaster->insert_tunai_item($id, $i_nota, $v_jumlah, null);
        }

        if ($this->db->trans_status()) {
            $this->db->trans_commit();
            $result = [
                'sukses' => true,
                'kode' => $i_tunai_id,
                'id' => $id
            ];
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
        }

        $this->db->trans_rollback();
        $this->load->view('pesan2', $result);
    }

    public function __update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $ibagian = $this->input->post('ibagian');
        $i_dt_id = $this->input->post('i_dt_id');
        $d_dt = $this->input->post('d_dt');
        if (strlen($d_dt) > 0) {
            $d_dt = formatYmd($d_dt);
        } else {
            $d_dt = date('Y-m-d');
        }
        $i_area = $this->input->post('i_area');
        $v_jumlah = $this->input->post('v_jumlah');
        $jml = $this->input->post('jml');

        if ($ibagian != '' && $d_dt != '' && $ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update_header($id, $i_dt_id, $ibagian, $i_area, $d_dt, $v_jumlah);
            $this->mmaster->delete($id);
            $no = 0;
            for ($x = 1; $x <= $jml; $x++) {
                $i_nota = $this->input->post('i_nota' . $x);
                if ($i_nota != "" || $i_nota != NULL || strlen($i_nota) > 0) {
                    $no++;
                    $d_nota = $this->input->post('d_nota_' . $x);
                    $v_bayar = str_replace(",", ".", $this->input->post('v_nota_' . $x));
                    $v_sisa = str_replace(",", ".", $this->input->post('v_sisa_' . $x));
                    $this->mmaster->create_detail($id, $i_nota, $d_nota, $v_sisa, $v_bayar, $no);
                }
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_dt_id,
                    'id' => $id
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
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

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area'          => $this->mmaster->area()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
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

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Lihat " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area'          => $this->mmaster->area()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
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
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'company'       => $this->db->get_where('public.company', ['id' => $this->id_company])->row(),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($id)->row(),
            'detail'        => $this->mmaster->dataeditdetail($id)->result(),
        );

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/print', $data);
    }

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

    public function get_all_customer()
    {
        $q = $this->input->get('q');
        $id_area = $this->input->get('id_area');

        $data = [];

        $query = $this->mmaster->get_all_customer(str_replace("'", "", $q), $id_area);

        foreach ($query->result() as $result) {
            $data[] = array(
                'id' => $result->id,
                'text' => $result->i_customer . ' - ' . $result->e_customer_name,
                'userdata' => $result
            );
        }
        echo json_encode($data);
    }

    public function get_all_salesman()
    {
        $q = $this->input->get('q');
        $id_area = $this->input->get('id_area');
        $id_customer = $this->input->get('id_customer');

        $data = [];

        $query = $this->mmaster->get_all_salesman(str_replace("'", "", $q), $id_area, $id_customer);

        foreach ($query->result() as $result) {
            $data[] = array(
                'id' => $result->id,
                'text' => $result->e_sales
            );
        }
        echo json_encode($data);
    }

    public function get_all_daftar_tagihan()
    {
        $q = $this->input->get('q');
        $id_area = $this->input->get('id_area');
        $id_customer = $this->input->get('id_customer');

        $data = [];
        $query = $this->mmaster->get_all_daftar_tagihan(str_replace("'", "", $q), $id_area, $id_customer);

        foreach ($query->result() as $result) {
            $data[] = array(
                'id' => $result->i_dt,
                'text' => $result->i_dt_id
            );
        }
        echo json_encode($data);
    }

    public function get_all_nota_penjualan()
    {
        $q = $this->input->get('q');
        $id_daftar_tagihan = $this->input->get('id_daftar_tagihan');
        $f_kode_group_bayar = $this->input->get('f_kode_group_bayar');
        // default kode group bayar
        if ($f_kode_group_bayar == null || $f_kode_group_bayar == '') {
            $f_kode_group_bayar = 't';
        }
        $id_customer = $this->input->get('id_customer');

        $data = ['err'];

        // if ($id_daftar_tagihan == null) {
        //     echo json_encode($data);
        //     return;
        // }

        $query = $this->mmaster->get_all_nota_penjualan(str_replace("'", "", $q), $id_daftar_tagihan, $f_kode_group_bayar, $id_customer);

        foreach ($query->result() as $result) {
            $data[] = array(
                'id' => $result->id,
                'text' => $result->i_document
            );
        }
        echo json_encode($data);
    }
}
/* End of file Cform.php */