<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2093606';
    public $ID_COMPANY_JHB = 25;
    public $i_bagian_gudang_jasa = 'GJS01';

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

    /* PER SPJ */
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
        );

        $this->Logger->write('Membuka Menu List Referensi SPJ');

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

    /*----------  REDIRECT KE FORM TAMBAH  ----------*/

    public function proses()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->get_data_head($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->get_data_item($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_create', $data);
    }

    public function get_view()
    {
        header("Content-Type: application/json", true);
        $id = _post('id');
        $data = [];
        if ($id) {
            $data = [
                'data' => $this->mmaster->get_data_header_spj($id)->row(),
                'detail' => $this->mmaster->get_data_detail_spj($id)->result(),
            ];
        }
        echo json_encode($data);
    }


    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_spj = _post('idspj');
        $i_bagian = _post('i_bagian');

        /** Temporary action
         * i_bagian harus GJS01 jika pengirim adalah JHB
         */
        if ($this->id_company == $this->ID_COMPANY_JHB) {
            $i_bagian = $this->i_bagian_gudang_jasa;
        }

        $id_bagian_realisasi = _post('id_bagian_realisasi');
        $e_remark = replace_kutip(_post('e_remark'));
        $jml = _post('jml');
        if ($id_spj != '' && $jml > 0 && $id_bagian_realisasi != '') {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $idocument = $this->mmaster->running_number();
            $this->mmaster->create_header($id_spj, $id, $idocument, $i_bagian, $e_remark, $id_bagian_realisasi);
            for ($i = 1; $i <= $jml; $i++) {
                $id_spj_item   = _post('id_spj_item_' . $i);
                $n_quantity    = replace_coma(_post('n_quantity_realisasi_' . $i));
                $e_remark_item = replace_kutip(_post('e_remark_item_' . $i));
                $f_check = _post('check_' . $i);
                if ($n_quantity > 0 && ($id_spj_item != null || $id_spj_item != '') && $f_check == 'on') {
                    $this->mmaster->create_item($id, $id_spj_item, $n_quantity, $e_remark_item);
                }
            }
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
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' No Dokumen : ' . $idocument . ', Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => null,
                'id'     => null
            );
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
            'dfrom'      => $this->uri->segment(6),
            'dto'        => $this->uri->segment(7),
            'data'       => $this->mmaster->get_data_edit_header($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->get_data_edit_item($this->uri->segment(4), $this->uri->segment(5))->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_update', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = _post('id');
        // var_dump($id);exit;
        $idocument = _post('idocument');
        $id_spj = _post('idspj');
        $e_remark = replace_kutip(_post('e_remark_head'));
        $jml = _post('jml');
        if ($id_spj != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update_header($id, $e_remark);
            for ($i = 1; $i <= $jml; $i++) {
                $id_sj_item   = _post('id_sj_item_' . $i);
                $n_quantity    = replace_coma(_post('n_quantity_realisasi_' . $i));
                $e_remark_item = replace_kutip(_post('e_remark_item_' . $i));
                $f_check = _post('check_' . $i);
                if (($id_sj_item != null && $id_sj_item != '') && $f_check == 'on') {
                    $this->mmaster->update_item($id_sj_item, $n_quantity, $e_remark_item);
                } else {
                    if (($id_sj_item != null && $id_sj_item != '') && $f_check == '') {
                        $this->mmaster->delete_item($id_sj_item);
                    }
                }
            }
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
                $this->Logger->write('Update Data ' . $this->global['title'] . ' No Dokumen : ' . $idocument . ', Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $idocument,
                'id'     => null
            );
        }
        echo json_encode($data);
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
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(6),
            'dto'        => $this->uri->segment(7),
            'data'       => $this->mmaster->get_data_edit_header($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->get_data_edit_item($this->uri->segment(4), $this->uri->segment(5))->result(),
        );

        $this->Logger->write('Membuka Menu Lihat Detail ' . $this->global['title']);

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
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(6),
            'dto'        => $this->uri->segment(7),
            'data'       => $this->mmaster->get_data_edit_header($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->get_data_edit_item($this->uri->segment(4), $this->uri->segment(5))->result(),
        );

        $this->Logger->write('Membuka Menu Lihat Detail ' . $this->global['title']);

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
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!'
                ]);
                return;
            }

            $ceksaldo = $this->mmaster->cekStokProduct($id);

            if ($ceksaldo !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Kuantitas Produk <br><b style="color:red">' . $ceksaldo . '</b><br> Melebihi Saldo Akhir'
                ]);
                return;
            }

            $cek_sisa = $this->mmaster->cekStokProduct($id, true);
            if ($cek_sisa !== true) {
                echo json_encode([
                    'status' => 'order',
                    'message' => 'Kuantitas Produk <br><b style="color:red">' . $cek_sisa . '</b><br> Melebihi Order'
                ]);
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => ''
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => ''
            ]);
        }
    }

    public function cetak()
    {
        $id = _uri(4);
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'data'       => $this->mmaster->get_data_edit_header($id)->row(),
            'datadetail' => $this->mmaster->get_data_cetak_item($id)->result(),
        );

        $this->Logger->write('Membuka Cetak ' . $this->global['title'] . ', ID :' . $id);

        $this->load->view($this->global['folder'] . '/vform_print', $data);
    }

    public function cetak_copy()
    {
        $id = _uri(4);
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'data'       => $this->mmaster->get_data_edit_header($id)->row(),
            'datadetail' => $this->mmaster->get_data_cetak_item($id)->result(),
        );

        $this->Logger->write('Membuka Cetak ' . $this->global['title'] . ', ID :' . $id);

        $this->load->view($this->global['folder'] . '/vform_print_copy', $data);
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

    public function get_list_bagian_realisasi()
    {
        $filter = [];
        $data = $this->mmaster->get_list_bagian_realisasi(str_replace("'", "", $this->input->get('q')));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->i_bagian . ' - ' . $row->e_bagian_name,
            );
        }
        echo json_encode($filter);
    }

    public function get_stock_by_gudang()
    {
        $id_spj  = _post('id_spj');
        $id_bagian_realisasi  = _post('id_bagian');
        $id_product = _post('id_product');
        $d_document = _post('d_document');

        // Panggil ke model
        $stok = $this->mmaster->get_stock_by_gudang($id_spj, $id_bagian_realisasi, $d_document, $id_product);

        if ($stok && count($stok) > 0) {
            $result = [];
            foreach ($stok as $row) {
                $result[$row->id_product] = (float) $row->n_saldo_akhir;
            }

            echo json_encode([
                'success' => true,
                'data'    => $result
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Stok tidak ditemukan'
            ]);
        }
    }
}
/* End of file Cform.php */