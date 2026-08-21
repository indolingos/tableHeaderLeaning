<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2093604';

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
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'list_title' => 'List Order Penerimaan',
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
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
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function daftarom()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }

        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => 'List Order Makloon',
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu Daftar OM ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlistom', $data);
    }

    function dataom()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }

        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        echo $this->mmaster->dataom($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $id_om = $this->uri->segment(5);

        $detail = $this->mmaster->getdataomitem($id, $id_om)->result();

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'id_om'      => $id_om,
            'dfrom'      => $this->uri->segment(6),
            'dto'        => $this->uri->segment(7),
            'bagian'     => $this->mmaster->gudang()->result(),
            'number'     => "STB-" . date('ym') . "-123456",
            'data'       => $this->mmaster->getdataom($id, $id_om)->row(),
            'detail'     => $detail,
            'satuan'     => $this->mmaster->satuan()->result(),
        );

        $this->Logger->write('Membuka Menu Input ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function bagian()
    {
        $filter = [];
        if ($this->input->get('id_bagian_pembuat') != '') {
            $data = $this->mmaster->bagian(str_replace("'", "", $this->input->get('q')), $this->input->get('id_bagian_pembuat'));
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_bagian_name,
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('id_bagian_pembuat', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function get_satuan()
    {
        $filter = [];

        $q = str_replace("'", "", $this->input->get('q'));

        $data = $this->db->query("select * from tr_satuan ts where id_company = '$this->id_company' and f_status = true and e_satuan_name ILIKE '%$q%'");
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->i_satuan_code,
                    'text' => $row->i_satuan_code . ' - ' . $row->e_satuan_name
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

    public function number()
    {
        $number = "";
        if ($this->input->post('d_document', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('d_document', TRUE))), date('Y', strtotime($this->input->post('d_document', TRUE))), $this->input->post('id_bagian_pembuat', TRUE));
        }
        echo json_encode($number);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_document      = $this->input->post('i_document', true);
        $d_document      = date('Y-m-d', strtotime($this->input->post('d_document', true)));
        $thbl      = date('ym', strtotime($d_document));
        $tahun     = date('Y', strtotime($d_document));
        $i_referensi_om = $this->input->post('i_referensi_om', true);
        $d_referensi_om = $this->input->post('d_referensi_om', true);
        $id_document_om = $this->input->post('id_document_om', true);
        $e_table_name = $this->input->post('e_table_name', true);
        // $id_type_makloon      = $this->input->post('id_type_makloon', true);
        $id_type_makloon_base      = $this->input->post('id_type_makloon_base', true);
        $id_bagian_pembuat   = $this->input->post('id_bagian_pembuat', true);
        $id_supplier   = $this->input->post('id_supplier', true);
        $e_remark    = $this->input->post('e_remark', true);
        $jml       = $this->input->post('jml', true);

        $id_bagian_realisasi = $this->input->post('id_bagian_realisasi');

        $all_item = $this->input->post('item');

        /** TODO: Validasi saat simpan perlu juga menghitung quantity pada dokumen gantung (status 1,2,4) lanjut? */
        // $this->simpan_validasi_stock($id_bagian_realisasi, $id_type_makloon_base, $d_document, $all_item);

        /** generate ulang nomor dokumen */
        $i_document = $this->mmaster->runningnumber($thbl, $tahun, $id_bagian_pembuat);

        $this->db->trans_begin();
        // $this->mmaster->insertheader($id, $i_document, $d_document, $id_type_makloon, $e_table_name, $id_bagian_pembuat, $e_remark, $id_referensi_om, $id_supplier);
        $this->mmaster->insertheader($i_document, $d_document, $id_type_makloon_base, $e_table_name, $id_bagian_pembuat, $e_remark, $id_document_om, $id_supplier, $id_bagian_realisasi);
        $insert_id = $this->db->insert_id();

        foreach ($all_item as $item) {
            // uncheck maka lewati
            $cb = @$item['cb'];
            if ($cb == null || strtolower($cb) != 'on') {
                continue;
            }

            $id_product = $item['id_product'];
            $e_table_name = $item['e_table_name'];
            $i_product_jasa = $item['i_product_jasa'];
            $e_product_jasa_name = $item['e_product_jasa_name'];
            $id_satuan = $item['id_satuan'];
            $n_quantity = $item['n_quantity'];
            if ((int) $n_quantity <= 0) {
                continue;
            }
            $n_quantity_sisa = $item['n_quantity'];
            $e_remark = $item['e_remark'];
            $this->mmaster->insertdetail($insert_id, $id_product, $i_product_jasa, $e_product_jasa_name, $id_satuan, $n_quantity, $n_quantity_sisa, $e_remark, $e_table_name);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'kode'   => '',
                'id'     => '',
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_document . ' Id : ' . $insert_id);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $insert_id,
            );
        }

        $this->load->view('pesan2', $data);
    }

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        $this->db->trans_begin();
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!'
                ]);
                return;
            }

            /** validasi stok */
            $is_stock_valid = $this->mmaster->validasi_stok($id);
            if ($is_stock_valid !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Kuantitas Produk Melebihi Saldo Akhir'
                ]);
                return;
            }
        }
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
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->gudang()->result(),
            'data'       => $this->mmaster->getdata($this->uri->segment(4))->row(),
            'detail'     => $this->mmaster->getdataitem($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'number'     => "BTB-" . date('ym') . "-123456",
            'bagian'     => $this->mmaster->gudang()->result(),
            'data'       => $this->mmaster->getdata($id)->row(),
            'detail'     => $this->mmaster->getdataitem($id)->result(),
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

        $id = $this->input->post('id');
        $i_document = $this->input->post('i_document', true);
        $d_document = date('Y-m-d', strtotime($this->input->post('d_document', true)));
        $thbl = date('ym', strtotime($d_document));
        $tahun = date('Y', strtotime($d_document));
        $i_referensi_om = $this->input->post('i_referensi_om', true);
        $d_referensi_om = $this->input->post('d_referensi_om', true);
        $id_document_om = $this->input->post('id_document_om', true);
        $e_table_name = $this->input->post('e_table_name', true);
        // $id_type_makloon = $this->input->post('id_type_makloon', true);
        $id_type_makloon_base = $this->input->post('id_type_makloon_base', true);
        $id_bagian_pembuat = $this->input->post('id_bagian_pembuat', true);
        $id_supplier = $this->input->post('id_supplier', true);
        $e_remark = $this->input->post('e_remark', true);

        $all_item = $this->input->post('item');

        $this->db->trans_begin();
        $this->mmaster->updateheader($id, $i_document, $d_document, $id_type_makloon_base, $e_table_name, $id_bagian_pembuat, $e_remark, $id_document_om, $id_supplier);

        $this->mmaster->deletedetail($id);
        foreach ($all_item as $item) {
            // uncheck maka lewati
            $cb = @$item['cb'];
            if ($cb == null || strtolower($cb) != 'on') {
                continue;
            }

            $id_product = $item['id_product'];
            $e_table_name = $item['e_table_name'];
            $i_product_jasa = $item['i_product_jasa'];
            $e_product_jasa_name = $item['e_product_jasa_name'];
            $id_satuan = $item['id_satuan'];
            $n_quantity = $item['n_quantity'];
            if ((int) $n_quantity <= 0) {
                continue;
            }
            $n_quantity_sisa = $item['n_quantity'];
            $e_remark = $item['e_remark'];
            $this->mmaster->insertdetail($id, $id_product, $i_product_jasa, $e_product_jasa_name, $id_satuan, $n_quantity, $n_quantity_sisa, $e_remark, $e_table_name);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'kode'   => '',
                'id'     => '',
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_document . ' Id : ' . $id);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id,
            );
        }

        $this->load->view('pesan2', $data);
    }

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
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->gudang()->result(),
            'data'       => $this->mmaster->getdata($this->uri->segment(4))->row(),
            'detail'     => $this->mmaster->getdataitem($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function cetak_sj()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data_header = $this->mmaster->getdata($this->uri->segment(4))->row();

        $data = array(
            'folder' => $this->global['folder'],
            'title'  => "Cetak " . $this->global['title'],
            'id'     => $this->uri->segment(4),
            'data'   => $data_header,
            'detail'     => $this->mmaster->getdataitem($this->uri->segment(4)),
            'company' => $this->mmaster->session_company()->row(),
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' Id : ' . $this->uri->segment(4));

        $this->load->view($this->global['folder'] . '/vformprintsj', $data);
    }

    public function get_list_supplier()
    {
        $filter = [];
        $q = $this->input->get('q');
        $data = $this->mmaster->get_list_supplier(str_replace("'", "", $q), $this->id_company);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->i_supplier . ' - ' . $row->e_supplier_name,
            );
        }
        echo json_encode($filter);
    }

    public function get_list_type_makloon_base()
    {
        $filter = [];
        $q = $this->input->get('q');
        $data = $this->mmaster->get_list_type_makloon_base(str_replace("'", "", $q), $this->id_company);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->i_type_makloon . ' - ' . $row->e_type_makloon_name,
            );
        }
        echo json_encode($filter);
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

    public function get_stock_jasa()
    {
        $response = [
            'status' => 'false',
            'message' => 'unknown error',
            'data' => []
        ];

        /** param */
        $d_document = $this->input->get('d_document');
        $d_document = date('Y-m-d', strtotime($d_document));
        $id_bagian_realisasi = $this->input->get('id_bagian_realisasi');
        $id_product = $this->input->get('id_product');
        $e_table_name = $this->input->get('e_table_name');
        $id_type_makloon = $this->input->get('id_type_makloon');

        $query = $this->mmaster->get_stock_jasa($d_document, $id_type_makloon, $id_bagian_realisasi, $id_product, $e_table_name);
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $response = [
                'status' => 'true',
                'message' => 'success',
                'data' => $result
            ];
        }

        echo json_encode($response);
    }

    public function get_status()
    {
        header("Content-Type: application/json", true);
        $response = [
            'status' => false,
            'message' => 'unknown error',
            'data' => 'Tidak Tersedia'
        ];

        /** param */
        $d_document = $this->input->get('d_document');
        $d_document = date('Y-m-d', strtotime($d_document));
        $id_supplier = $this->input->get('id_supplier');
        $id_product = $this->input->get('id_product');
        $e_table_name = $this->input->get('e_table_name');
        $id_type_makloon = $this->input->get('id_type_makloon');

        $query = $this->mmaster->get_status_harga($d_document, $id_type_makloon, $id_supplier, $id_product, $e_table_name);
        if ($query->num_rows() > 0) {
            $response = [
                'status' => true,
                'message' => 'success',
                'data' => 'Tersedia'
            ];
        }

        echo json_encode($response);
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

    public function refresh_generate_stb_keluar_masuk()
    {
        $response = [
            'status' => false,
            'message' => 'Error',
            'data' => []
        ];

        $result_array = $this->mmaster->refresh_generate_stb_keluar_masuk();
        if ($this->db->affected_rows() >= 1) {
            $response = [
                'status' => true,
                'message' => 'Success',
                'data' => $result_array
            ];
        }

        echo json_encode($response);
    }


    private function simpan_validasi_stock($id_bagian_realisasi, $id_type_makloon_base, $d_document, $items = [])
    {
        if (!empty($items)) {
            /** get list stock */
            $list_product_stock = [];
            $query = $this->mmaster->get_list_stock($id_bagian_realisasi, $id_type_makloon_base, $d_document);
            if ($query->num_rows() >= 1) {
                foreach ($query->result() as $row) {
                    $list_product_stock[$row->id_product] = $row->n_saldo_akhir;
                }
            }

            $is_valid = true;
            foreach ($items as $item) {
                if (@$item['id_product'] != null) {
                    $qty_kirim = (float) @$item['n_quantity'];
                    if ((float) $list_product_stock[$item['id_product']] < $qty_kirim) {
                        $is_valid = false;
                    }
                }
            }

            if ($is_valid) {
                /** kembali ke fungsi utama */
                return;
            }
        }

        /** jika item kosong kembalikan error */
        $response = [
            'sukses' => false,
            'kode'   => '',
            'id'     => '',
        ];

        $this->load->view('pesan2', $response);
        exit();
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
}
/* End of file Cform.php */
