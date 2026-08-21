<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{
    public $global = array();
    // TODO: ganti ke kode i_menu asli hasil registrasi menu "Konversi ke BS - Knitting"
    public $i_menu = '2093204';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_level       = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username      = $this->session->userdata('username');
        $this->id_company    = $this->session->userdata('id_company');

        $this->global['folder']   = $data[0]['e_folder'];
        $this->e_database         = $data[0]['e_database'];
        $this->id_primary         = $data[0]['id_primary'];
        $this->i_approve_urutan   = $data[0]['i_approve_urutan'];
        $this->global['title']    = $data[0]['e_menu'];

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

        // $search = $this->input->post('search', TRUE);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
            // 'search'     => trim($search),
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

        // $search = $this->uri->segment(6);
        // $search = decrypt_url($search);

        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function changestatus()
    {
        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $table   = $this->e_database;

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

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'          => $this->global['folder'],
            'title'           => "Tambah " . $this->global['title'],
            'title_list'      => 'List ' . $this->global['title'],
            'dfrom'           => $this->uri->segment(4),
            'dto'             => $this->uri->segment(5),
            'bagian'          => $this->mmaster->bagian()->result(),
            'proses_penyebab' => $this->mmaster->proses_penyebab()->result(),
            'number'          => "KVK-" . date('ym') . "-0001",
            'doc'             => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function generate_nomor_dokumen()
    {
        $number    = "";
        $id_bagian = $this->input->post('id_bagian', TRUE);
        $tanggal   = $this->input->post('tgl');

        if ($id_bagian != '') {
            $number = $this->mmaster->generate_nomor_dokumen($id_bagian, null, $tanggal);
        }

        echo json_encode($number);
    }

    /**
     * Sumber select2 "Pilih Nama Benang"
     */
    public function datamaterial_mutasi()
    {
        $filter    = [];
        $cari      = strtoupper($this->input->get('q'));
        $id_bagian = $this->input->get('id_bagian');
        $proses_penyebab = $this->input->get('proses_penyebab');

        if ($proses_penyebab != '') {
            $data = $this->mmaster->datamaterial_mutasi_benang($cari, $id_bagian);
            foreach ($data->result() as $material) {
                $filter[] = array(
                    'id'   => $material->id_material,
                    'text' => $material->i_material . ' - ' . $material->e_material_name,
                    'i_material' => $material->i_material,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih Proses Penyebab Terlebih Dahulu',
                'i_material' => null,
            );
        }
        echo json_encode($filter);
    }

    /**
     * Ambil stock (meter & kg) + rasio untuk 1 benang - dipanggil tiap
     * benang dipilih di form.
     */
    public function getstok()
    {
        header("Content-Type: application/json", true);
        $produk      = $this->input->post('id_material');
        $ibagian     = $this->input->post('id_bagian');
        $d_document  = $this->input->post('d_document');
        $d_document  = date('Y-m-d', strtotime($d_document));

        $data = $this->mmaster->getstok($produk, $ibagian, $d_document);
        echo json_encode($data->row());
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_bagian  = $this->input->post('id_bagian');
        $d_document = $this->input->post('d_document');
        $i_document = $this->mmaster->generate_nomor_dokumen($id_bagian, NULL, $d_document);
        $d_document = formatYmd($d_document);
        $e_remark   = $this->input->post('e_remark');
        $items      = $this->input->post('items');

        $result = [
            'sukses' => false,
            'pesan'  => '-',
            'kode'   => '-',
            'id'     => '-',
        ];

        if (empty($items)) {
            $result['pesan'] = 'Isi data item minimal 1 !!!';
            $this->load->view('pesan2', $result);
            return;
        }

        /**
         * Validasi FINAL di server: quantity (dikonversi ke meter) tidak
         * boleh melebihi stock Bagus tersedia. Ini WAJIB dicek di sini
         * juga (bukan cuma JS onblur), karena requirement no.4 bilang
         * "berlaku untuk semua role, tidak ada override".
         */
        foreach ($items as $item) {
            if (empty($item['id_proses_penyebab'])) {
                $result['pesan'] = 'Proses Penyebab wajib diisi untuk setiap item !!!';
                $this->load->view('pesan2', $result);
                return;
            }

            $stok  = $this->mmaster->getstok($item['id_material'], $id_bagian, $d_document)->row();
            $qty   = $item['n_quantity'];
            $saldo = $stok ? $stok->n_saldo_akhir : 0;

            if ($qty > $saldo) {
                $result['pesan'] = 'Quantity melebihi stock Bagus tersedia untuk salah satu item !!!';
                $this->load->view('pesan2', $result);
                return;
            }
        }

        $this->db->trans_begin();

        $insert_id = $this->mmaster->insert_konversi($id_bagian, $i_document, $d_document, $e_remark);

        foreach ($items as $item) {
            $this->mmaster->insert_konversi_item(
                $insert_id,
                $item['id_material'],
                $item['id_proses_penyebab'],
                $item['n_quantity'],
                $item['e_remark'],
            );
        }

        if ($this->db->trans_status()) {
            $this->db->trans_commit();
            $result = [
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $insert_id,
            ];
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $insert_id);
        } else {
            $this->db->trans_rollback();
        }

        $this->load->view('pesan2', $result);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id');
        $id_bagian  = $this->input->post('id_bagian');
        $i_document = $this->input->post('i_document');
        $d_document = $this->input->post('d_document');
        $d_document = formatYmd($d_document);
        $e_remark   = $this->input->post('e_remark');
        $items      = $this->input->post('items');

        $result = [
            'sukses' => false,
            'pesan'  => '-',
            'kode'   => '-',
            'id'     => '-',
        ];

        if (empty($items)) {
            $result['pesan'] = 'Isi data item minimal 1 !!!';
            $this->load->view('pesan2', $result);
            return;
        }

        foreach ($items as $item) {
            if (empty($item['id_proses_penyebab'])) {
                $result['pesan'] = 'Proses Penyebab wajib diisi untuk setiap item !!!';
                $this->load->view('pesan2', $result);
                return;
            }

            $stok  = $this->mmaster->getstok($item['id_material'], $id_bagian, $d_document)->row();
            $qty   = $item['n_quantity'];
            $saldo = $stok ? $stok->n_saldo_akhir : 0;

            if ($qty > $saldo) {
                $result['pesan'] = 'Quantity melebihi stock Bagus tersedia untuk salah satu item !!!';
                $this->load->view('pesan2', $result);
                return;
            }
        }

        $this->db->trans_begin();

        $this->mmaster->update_konversi($id_bagian, $i_document, $d_document, $e_remark, $id);
        $this->mmaster->delete_konversi_item($id);

        foreach ($items as $item) {
            $this->mmaster->insert_konversi_item(
                $id,
                $item['id_material'],
                $item['id_proses_penyebab'],
                $item['n_quantity'],
                $item['e_remark'],
            );
        }

        if ($this->db->trans_status()) {
            $this->db->trans_commit();
            $result = [
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id,
            ];
            $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
        } else {
            $this->db->trans_rollback();
        }

        $this->load->view('pesan2', $result);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id    = $this->uri->segment('4');
        $dfrom = $this->uri->segment('5');
        $dto   = $this->uri->segment('6');

        $detail = $this->mmaster->cek_datadetail_with_stock($id)->result();

        $data = array(
            'folder'          => $this->global['folder'],
            'title'           => "Edit " . $this->global['title'],
            'title_list'      => 'List ' . $this->global['title'],
            'dfrom'           => $dfrom,
            'dto'             => $dto,
            'id'              => $id,
            'bagian'          => $this->mmaster->bagian()->result(),
            'proses_penyebab' => $this->mmaster->proses_penyebab()->result(),
            'data'            => $this->mmaster->cek_data($id)->row(),
            'detail'          => $detail,
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id    = $this->uri->segment('4');
        $dfrom = $this->uri->segment('5');
        $dto   = $this->uri->segment('6');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->cek_data($id)->row(),
            'detail'     => $this->mmaster->cek_datadetail($id)->result(),
            'dfrom'      => $dfrom,
            'dto'        => $dto,
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id    = $this->uri->segment('4');
        $dfrom = $this->uri->segment('5');
        $dto   = $this->uri->segment('6');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'data'       => $this->mmaster->cek_data($id)->row(),
            'detail'     => $this->mmaster->cek_datadetail($id)->result(),
        );

        $this->Logger->write('Membuka Menu Approval ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }
}
/* End of file Cform.php */
