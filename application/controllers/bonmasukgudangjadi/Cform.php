<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global  = array();
    public $i_menu  = '2050102';
    public $i_menu1 = '2050123';

    public $DB_UNITY = 'dbunit';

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

        $this->company = $this->session->id_company;

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];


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
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    /*----------  DAFTAR DATA MASUK INTERNAL  ----------*/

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
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    /*----------  MEMBUKA FORM TAMBAH DATA  ----------*/

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $is_rfid = $this->mmaster->is_rfid($this->id_company);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bagian(),
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'number'        => "BBM-" . date('ym') . "-1234",
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function tambah_barcode()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bagian(),
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'number'        => "BBM-" . date('ym') . "-1234",
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah Barcode ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd_barcode', $data);
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $i_document_ref = $this->input->post('i_document_ref', TRUE);
            $number = $this->mmaster->running_number($tgl, $ibagian, $i_document_ref);
        }
        echo json_encode($number);
    }

    /*----------  CEK NO DOKUMEN  ----------*/

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  DATA PENGIRIM SESUAI MENU DAN BAGIAN  ----------*/

    public function pengirim()
    {
        $filter = [];
        if ($this->input->get('ibagian') != '') {
            $q = $this->input->get('q');
            $q = str_replace("'", "", $q);
            $ibagian = $this->input->get('ibagian');
            $i_menu = $this->i_menu;

            $data = $this->mmaster->pengirim($i_menu, $ibagian, $q);

            if ($data->num_rows() > 0) {
                foreach ($data->result() as $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->e_bagian_name,
                        'name' => $key->name
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data."
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Bagian Pembuat tidak boleh kosong!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  DATA REFERENSI SESUAI SESUAI PENGIRIM  ----------*/

    public function referensi()
    {
        $filter = [];
        if ($this->input->get('ipengirim') != '' && $this->input->get('ibagian') != '') {

            $q = str_replace("'", "", $this->input->get('q'));
            $ipengirim = $this->input->get('ipengirim');
            $ibagian = $this->input->get('ibagian');

            $data = $this->mmaster->datareferensi($q, $ipengirim, $ibagian);

            if ($data->num_rows() > 0) {
                foreach ($data->result() as $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->i_document . ' - ' . $key->e_remark . ' - ' . $key->i_document_om,
                        'userdata' => $key
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data."
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Bagian Pengirim tidak boleh kosong!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  DETAIL ITEM REFERENSI  ----------*/

    public function detailreferensi()
    {
        $id = $this->input->post('id');
        $ipengirim = $this->input->post('ipengirim');
        $ibagian = $this->input->post('ibagian');

        header("Content-Type: application/json", true);

        $data = $this->mmaster->headerreferensi($id, $ipengirim, $ibagian)->result();
        $detail = $this->mmaster->detailreferensi($id, $ipengirim, $ibagian)->result_array();

        $result = [
            'data'   => $data,
            'detail' => $detail
        ];

        echo json_encode($result);
    }

    /*----------  DATA REFERENSI SESUAI SESUAI PENGIRIM  ----------*/

    public function product()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->i_product_base . ' - ' . $key->e_product_basename . ' ' . $key->e_color_name
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data."
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Cari Berdasarkan Kode / Nama!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument    = $this->input->post('idocument', TRUE);
        $ddocument    = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian      = $this->input->post('ibagian', TRUE);
        $ipengirim    = $this->input->post('ipengirim', TRUE);
        // $ijenis       = $this->input->post('ijenis',TRUE);
        $ijenis       = $this->input->post('id_jenis_barang', TRUE);
        /** default jenis terima */
        if ($ijenis == null || $ijenis == '') {
            $ijenis = 1;
        }
        $ireff        = $this->input->post('ireff', TRUE);
        $dspbb        = $this->input->post('dspbb', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);

        $i_sj_supplier = $this->input->post('i_sj_supplier', TRUE);

        $i_document_om = $this->input->post('i_document_om', TRUE);

        // validasi dokumen referensi sudah pernah dipakai
        $is_valid = $this->mmaster->is_valid($ireff);

        if ($ibagian != '' && $ipengirim != '' && $ireff != '' && $jml > 0 && $is_valid) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $ipengirim, $ijenis, $ireff, $eremark, $i_sj_supplier, $i_document_om);
            for ($i = 0; $i < $jml; $i++) {
                $idproduct     = $this->input->post('idproduct' . $i, TRUE);
                $nquantityreff = $this->input->post('nquantity' . $i, TRUE);
                $nquantity     = $this->input->post('npemenuhan' . $i, TRUE);
                $eremark       = $this->input->post('eremark' . $i, TRUE);
                $id_barcodes = $this->input->post('tagsinput' . $i, TRUE);
                if (($idproduct != '' || $idproduct != null) && $nquantity > 0) {
                    $this->mmaster->simpandetail($id, $ireff, $idproduct, $nquantity, $nquantityreff, $eremark, $id_barcodes);
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $idocument,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $idocument);
            }
        } else {
            $data = array(
                'kode'      => $idocument,
                'sukses'    => false,
                'id'        => @$id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    /*----------  MEMBUKA FORM EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $is_rfid = $this->mmaster->is_rfid($this->id_company);

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'number'     => "BBK-" . date('ym') . "-123456",
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'pengirim' => $this->mmaster->pengirim(),
            'data'       => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformupdate', $data);

        /* edit barcode tutup dulu sementara
        if ($this->uri->segment(7) == 0) {
            $this->load->view($this->global['folder'] . '/vformupdate', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformedit_barcode', $data);
        }
        */
    }

    /*----------  UPDATE DATA  ----------*/

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id           = $this->input->post('id', TRUE);
        $idocument    = $this->input->post('idocument', TRUE);
        $ddocument    = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian      = $this->input->post('ibagian', TRUE);
        $ipengirim    = $this->input->post('ipengirim', TRUE);
        $ijenis       = $this->input->post('id_jenis_barang', TRUE);
        if ($ijenis == null || strval($ijenis) == '') {
            $ijenis = '1';
        }
        $ireff        = $this->input->post('ireff', TRUE);
        $dspbb        = $this->input->post('dspbb', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        $i_sj_supplier = $this->input->post('i_sj_supplier', TRUE);
        $i_document_om = $this->input->post('i_document_om', TRUE);


        if ($id != '' && $ibagian != '' && $ipengirim != '' && $ireff != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update($id, $idocument, $ddocument, $ibagian, $ipengirim, $ijenis, $ireff, $eremark, $i_sj_supplier, $i_document_om);
            $this->mmaster->delete($id);
            for ($i = 0; $i < $jml; $i++) {
                $idproduct     = $this->input->post('idproduct' . $i, TRUE);
                $nquantityreff = $this->input->post('nquantity' . $i, TRUE);
                $nquantity     = $this->input->post('npemenuhan' . $i, TRUE);
                $eremark       = $this->input->post('eremark' . $i, TRUE);
                $id_barcodes = $this->input->post('tagsinput' . $i, TRUE);
                if (($idproduct != '' || $idproduct != null) && $nquantity > 0) {
                    $this->mmaster->simpandetail($id, $ireff, $idproduct, $nquantity, $nquantityreff, $eremark, $id_barcodes);
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $idocument);
            }
        } else {
            $data = array(
                'kode'      => $idocument,
                'sukses'    => false,
                'id'        => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    /*----------  MEMBUKA MENU FORM VIEW  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $is_rfid = $this->mmaster->is_rfid($this->id_company);

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview_barcode', $data);
    }

    /*----------  MEMBUKA MENU FORM APPROVE  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove_barcode', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode(true);
        }
    }

    /*----------  MEMBUKA FORM TAMBAH DATA TANPA REFERENSI  ----------*/

    public function tambahmanual()
    {
        $data = check_role($this->i_menu1, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bagian(),
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'number'        => "BBM-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title'] . ' Manual');

        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }



    /*----------  SIMPAN DATA MANUAL ----------*/

    public function simpanmanual()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument    = $this->input->post('idocument', TRUE);
        $ddocument    = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian      = $this->input->post('ibagian', TRUE);
        $ipengirim    = $this->input->post('ipengirim', TRUE);
        $ireff        = 0;
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        if ($ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $getidpengirim = $this->mmaster->idbagian($ibagian);
            if ($getidpengirim->num_rows() > 0) {
                $ipengirim = $getidpengirim->row()->id;
            } else {
                $ipengirim = 0;
            }

            // $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $ipengirim, $ireff, $eremark);
            $ijenis = 1;
            $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $ipengirim, $ijenis, $ireff, $eremark, $i_sj_supplier = null, $i_document_om = null);
            for ($i = 1; $i <= $jml; $i++) {
                $idproduct     = $this->input->post('idproduct' . $i, TRUE);
                $nquantityreff = $this->input->post('npemenuhan' . $i, TRUE);
                $nquantity     = $this->input->post('npemenuhan' . $i, TRUE);
                $eremark       = $this->input->post('eremark' . $i, TRUE);
                if (($idproduct != '' || $idproduct != null) && $nquantity > 0) {
                    $this->mmaster->simpandetail($id, $ireff, $idproduct, $nquantity, $nquantityreff, $eremark);
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $idocument,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ' Manual, Kode : ' . $idocument);
            }
        } else {
            $data = array(
                'kode'      => $idocument,
                'sukses'    => false,
                'id'        => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    /*----------  UPDATE DATA MANUAL  ----------*/

    public function updatemanual()
    {
        // $data = check_role($this->i_menu1, 3);
        // if (!$data) {
        //     redirect(base_url(), 'refresh');
        // }

        $id           = $this->input->post('id', TRUE);
        $idocument    = $this->input->post('idocument', TRUE);
        // periksa i_document yg suka kosong
        if ($idocument == '') {
            $data = array(
                'kode'      => $idocument . 'Tidak diketahui!',
                'sukses'    => false,
                'id'        => $id,
            );
            $this->load->view('pesan2', $data);
            return;
        };
        $ddocument    = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian      = $this->input->post('ibagian', TRUE);
        $ipengirim    = $this->input->post('ipengirim', TRUE);
        $ijenis       = $this->input->post('id_jenis_barang', TRUE);
        $ireff        = $this->input->post('id_document_reff', TRUE);
        $dspbb        = $this->input->post('dspbb', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        $i_sj_supplier = $this->input->post('i_sj_supplier', TRUE);
        $i_document_om = $this->input->post('i_document_om', TRUE);

        /** override id jenis barang keluar */
        if ($ijenis == null || strval($ijenis) == '') {
            $ijenis = '1';
        }

        if ($id != '' && $ibagian != '' && $ipengirim != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update($id, $idocument, $ddocument, $ibagian, $ipengirim, $ijenis, $ireff, $eremark, $i_sj_supplier, $i_document_om);
            $this->mmaster->delete($id);
            for ($i = 1; $i <= $jml; $i++) {
                $idproduct     = $this->input->post('idproduct' . $i, TRUE);
                $nquantityreff = $this->input->post('nquantity' . $i, TRUE);
                $nquantity     = $this->input->post('npemenuhan' . $i, TRUE);
                $eremark       = $this->input->post('eremark' . $i, TRUE);
                if (($idproduct != '' || $idproduct != null) && $nquantity > 0) {
                    $this->mmaster->simpandetail($id, $ireff, $idproduct, $nquantity, $nquantityreff, $eremark);
                }
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $idocument);
            }
        } else {
            $data = array(
                'kode'      => $idocument,
                'sukses'    => false,
                'id'        => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function verifikasi_barcode()
    {
        $id = $this->input->post('id');
        $id_reff = $this->input->post('id_reff');
        $id_penerimaan = $this->input->post('id_penerimaan', TRUE);

        $result = [
            'status' => false,
            'message' => 'Item tidak ditemukan, periksa kembali referensi dokumen',
            'data' => []
        ];

        if ($id == null or $id_reff == null) {
            echo json_encode($result);
            return;
        }

        $query = $this->mmaster->verifikasi_barcode($id, $id_reff);

        if ($query->num_rows() > 0) {

            $result = [
                'status' => true,
                'message' => 'success',
                'data' => $query->row()
            ];

            /** validasi item sudah di scan pada penerimaan dokumen lain */
            $query = $this->mmaster->get_status_document_reference($id_reff);
            foreach ($query->result() as $row) {
                $id_barcodes = json_decode($row->id_barcodes);

                if (in_array($id, $id_barcodes)) {

                    /** validasi hanya kondisi edit */
                    if ($id_penerimaan != null and $id_penerimaan == $row->id) {
                        break;
                    }

                    $result['status'] = false;
                    $result['message'] = "Item sudah digunakan dokumen lain";
                }
            }
        }

        echo json_encode($result);
    }


    public function get_list_bagian()
    {
        $filter = [];
        $q = replace_kutip($this->input->get('q'));
        $query = $this->mmaster->get_bagian($q);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->short . ' ~ ' . $row->e_company_name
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


    public function get_surat_jalan()
    {
        $data['data'] = false;
        $id_company = _post('i_bagian');
        $i_sj = _post('i_sj');
        $this->db->trans_begin();
        $query = $this->db->get_where("produksi.tr_link_db", ['f_status' => 'true', 'id_company_tujuan' => $this->id_company, 'id_company' => $id_company]);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                $id_company_duta = $key->id_company_tujuan;
                /******** SIMPAN UNIT JAHIT *********/
                $sql = "SELECT setval('produksi.tm_keluar_qc_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_qc), 1), false)";
                $this->db->query($sql);

                $sql_sj = "SELECT * FROM produksi.dblink(
                            'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                            $$
                            select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , LEFT(c.i_product_supplier,7) as i_product, replace(b.e_product_name, 'JASA PACKING ', '') as e_product_name, 
                            replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, /* sum(b.n_deliver) AS n_deliver, */ b.n_deliver, b.n_item_no, e.i_spb_po
                            from tm_sj a 
                            inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                            inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                            inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
                            LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
                            where a.i_sj_type = '02' and a.i_customer_id = '$key->id_company_from' 
                                AND a.i_company = '$key->id_company_unity' 
                                and (((
                                        b.i_product like '%P' OR b.i_product LIKE '%PE'
                                    ) and b.i_product not like '%JP') 
                                OR b.i_product LIKE '%PACK' OR b.i_product LIKE '%PG' OR b.i_product LIKE '%PR')
                                and a.f_sj_cancel = FALSE and b.n_deliver > 0
                            and a.i_sj IN ($i_sj)
                            ORDER by a.d_sj DESC, n_item_no asc
                            $$
                        ) AS get_data (
                            i_company int,
                            i_store varchar(10),
                            i_customer_id int,
                            i_sj varchar(50),
                            d_sj date,
                            i_product varchar(50),
                            e_product_name text,
                            e_product_motifname varchar(30),
                            d_sj_entry timestamp,
                            n_deliver NUMERIC,
                            n_item_no int,
                            i_spb_po varchar
                        )   ";

                $sql = "WITH sj AS ($sql_sj),
                    a AS (
                        INSERT INTO produksi.tm_keluar_qc
                        (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_tujuan)
                        /*select DISTINCT ON (id_company, i_sj, d_sj) id_company, i_sj, d_sj, i_bagian, 
                        l1.i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian from ( 
                            select $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, 
                            c.i_bagian as i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 
                            1 AS id_jenis_barang_keluar, $id_company_duta  AS id_company_bagian,  COUNT(*) OVER (PARTITION BY i_sj, d_sj, c.i_bagian) AS count_wip
                            FROM sj a
                            INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)) AND b.f_pusat = 't')
                            left JOIN (
                                SELECT distinct on (b.id,  c.id) b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name, d.i_bagian
                                FROM produksi.tr_product_base b 
                                INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                                left join produksi.tr_bagian d on (d.i_type = '04' and d.id_company = b.id_company and b.i_brand  = any(d.id_brand_cover))
                                WHERE b.id_company = $id_company_duta  
                                order by b.id,  c.id, d.i_bagian 
                            ) c ON (c.i_product = a.i_product AND a.e_product_motifname = c.e_color_name and c.i_bagian is not null)
                            WHERE b.id_company = $key->id_company AND b.i_type = '12'
                            order by 2 desc*/
                            select DISTINCT ON (id_company, i_sj, d_sj) id_company, i_sj, d_sj, i_bagian, 
                            l1.i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian from ( 
                            select $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, 
                            c.i_bagian as i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 
                            1 AS id_jenis_barang_keluar, $id_company_duta  AS id_company_bagian,  COUNT(*) OVER (PARTITION BY i_sj, d_sj, c.i_bagian) AS count_wip
                            FROM sj a
                            INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                            left JOIN (
                                SELECT distinct on (b.id,  c.id) b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name, d.i_bagian
                                FROM produksi.tr_product_base b 
                                INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                                left join produksi.tr_bagian d on (d.i_type = '04' and d.id_company = b.id_company and b.i_brand  = any(d.id_brand_cover))
                                WHERE b.id_company = $id_company_duta  
                                order by b.id,  c.id, d.i_bagian 
                            ) c ON (c.i_product = a.i_product AND a.e_product_motifname = c.e_color_name and c.i_bagian is not null)
                            WHERE b.id_company = $key->id_company AND b.i_type = '12'
                            order by 2 desc
                        ) as x
                        , lateral (select case when $id_company_duta in (12) and i_tujuan is not null then i_tujuan else (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = '$id_company_duta' AND i_type = '04' AND f_pusat = TRUE ORDER BY id asc LIMIT 1) end as i_tujuan) as l1
                        ORDER BY id_company, i_sj, d_sj, count_wip DESC
                        ON CONFLICT (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, d_entry) DO UPDATE SET d_update = now()
                        RETURNING id, i_keluar_qc, d_keluar_qc
                    ),
                    b (i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname, n_item_no, i_spb_po) AS (
                        SELECT i_sj, d_sj, id_product, id_color, sum(n_deliver) AS n_deliver, e_product_motifname, n_item_no, i_spb_po
                        FROM sj a
                        INNER JOIN (
                            SELECT b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name FROM produksi.tr_product_base b 
                            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                            WHERE b.id_company = $id_company_duta AND b.f_status = true
                        ) b ON (b.i_product = a.i_product AND a.e_product_motifname = b.e_color_name)
                        GROUP BY 1,2,3,4,6,7,8
                    ),
                    c AS (
                        INSERT INTO produksi.tm_keluar_qc_item
                        (id_keluar_qc, id_product, id_color, n_quantity_product, n_sisa, e_remark, id_company, id_marker, no_urut_unity, i_document_om)
                        SELECT a.id AS id_keluar_qc, b.id_product, b.id_color, b.n_deliver AS n_quantity_product, b.n_deliver AS n_sisa, b.e_product_motifname AS e_remark, $key->id_company AS id_company, 1 AS id_marker, b.n_item_no, i_spb_po
                        FROM a
                        INNER JOIN b ON (b.i_sj = a.i_keluar_qc AND a.d_keluar_qc = b.d_sj) 
                        ON CONFLICT (id_company,id_keluar_qc,id_product) DO UPDATE 
                        SET n_quantity_product = excluded.n_quantity_product, n_sisa = excluded.n_sisa, no_urut_unity=EXCLUDED.no_urut_unity, i_document_om = EXCLUDED.i_document_om
                    )
                    SELECT id FROM a";

                // var_dump($sql); die();

                $query = $this->db->query($sql);
            }
        }
        if ($this->db->trans_status() === false || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data['data'] = false;
        } else {
            $this->db->trans_commit();
            $data['data'] = true;
        }
        echo json_encode($data);
    }

    public function list_referensi()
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

        if ($this->input->post('items') != null) {
            return $this->list_referensi_proses();
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu List Transfer Makloon Jasa ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist_referensi', $data);
    }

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

        $query = $this->mmaster->data_referensi($this->id_company, date('Y-m-d', strtotime($dfrom)), date('Y-m-d', strtotime($dto)), $this->i_menu);

        echo $query;
    }

    public function list_referensi_proses()
    {
        $items = $this->input->post('items');
        $id_bagian_pengirim = null;
        $dfrom = null;
        $dto = null;
        $selected = [];
        foreach ($items as $item) {
            if (@$item['chk'] != null && $item['chk'] == 'on') {
                $id_bagian_pengirim = $item['id_bagian_pengirim'];
                $dfrom = $item['dfrom'];
                $dto = $item['dto'];
                $selected[] = $item;
            }
        }
        // var_dump($id_bagian_pengirim); die();

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'bagian' => $this->mmaster->bagian()->result(),
            'bagian_pengirim' => $this->mmaster->query_bagian($id_bagian_pengirim)->row(),
            'items' => $selected
        );

        $this->Logger->write('Membuka Menu Tambah dari transfer ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformadd_transfer', $data);
    }

    public function simpan_transfer()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian        = $this->input->post('ibagian', TRUE);
        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        $idocumentsup   = $this->input->post('idocumentsup', TRUE);
        $id_bagian_pengirim = $this->input->post('id_bagian_pengirim', TRUE);
        $id_document_ref = $this->input->post('id_document_ref', TRUE);
        $i_document_om = $this->input->post('i_document_om', TRUE);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $jml            = $this->input->post('jml', TRUE);

        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }

        /** default id_jenis _barang = 1 */
        $ijenis = 1;

        $this->db->trans_begin();

        /** array */
        $items = $this->input->post('items');

        /** ID Document Ref adalah ID STB WIP ke Packing */
        /** generate auto insert STB packing ke Gudang jadi */
        $bagian_pengirim = $this->mmaster->query_bagian($id_bagian_pengirim);
        $id_company_pengirim = $bagian_pengirim->row()->id_company;
        $_POST['i_sj'] = "'$idocumentsup'";
        $_POST['i_bagian'] = $id_company_pengirim;
        $this->get_surat_jalan();
        $id_document_ref_new = $this->mmaster->get_last_surat_jalan_id($_POST['i_sj'], $_POST['i_bagian']);

        if ($id_document_ref_new == null) {
            /** ambil id dari SJ hasil jasa */
            $this->get_surat_jalan_hasil_jasa($id_company_pengirim, $idocumentsup);
            $id_document_ref_new = $this->mmaster->get_last_surat_jalan_id($_POST['i_sj'], $_POST['i_bagian']);
        }

        $id = $this->mmaster->runningid();
        $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $id_bagian_pengirim, $ijenis, $id_document_ref_new, $eremarkh, $idocumentsup, $i_document_om);

        foreach ($items as $item) {
            $id_document_reff = $item['id_document_ref'];
            $id_product = $item['id_product_base'];
            $i_document_sj_kirim = $item['i_sj'];
            $n_quantity_sj_kirim = $item['n_deliver'];
            $nquantity = $item['n_quantity'];
            $eremark = $item['e_remark'];
            $i_document_om = $item['i_spb_po'];

            if ($nquantity > 0 && $nquantity != null) {
                $this->mmaster->simpandetail($id, $id_document_reff, $id_product, $nquantity, $nquantity, $eremark, $id_barcodes = []);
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
                'kode'   => $idocument,
                'id'     => $id
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
        }

        $this->load->view('pesan2', $data);
    }

    public function get_surat_jalan_hasil_jasa($id_company_pengirim, $i_document)
    {

        $this->db->trans_begin();

        $sql = "SELECT setval('produksi.tm_keluar_qc_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_qc), 1), false)";
        $this->db->query($sql);

        $sql = <<<SQL
            WITH SJ AS (
                INSERT INTO produksi.tm_keluar_qc (
                    id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_tujuan
                )                
                SELECT DISTINCT ON (id_company, i_keluar_qc, d_keluar_qc)
                    id_company, i_keluar_qc, d_keluar_qc, i_bagian, l1.i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar::int, id_company_tujuan
                FROM (
                        SELECT		
                            a.id_company,
                            a.i_document AS i_keluar_qc,
                            a.d_document AS d_keluar_qc,
                            a.i_bagian,
                            cc.i_bagian AS i_tujuan,
                            '6' AS i_status,
                            a.e_approve,
                            a.d_approve,
                            a.e_remark,
                            a.d_entry,
                            '1' AS id_jenis_barang_keluar,
                            d.id_company AS id_company_tujuan,
                            COUNT(*) OVER (PARTITION BY a.i_document, a.d_document, cc.i_bagian) AS count_wip
                        FROM tm_sj a 
                        INNER JOIN tm_sj_item aa ON aa.id_document = a.id
                        INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                        INNER JOIN tr_customer c ON c.id = a.id_customer AND c.id_company_customer = '$this->id_company'
                        INNER JOIN tr_bagian d ON d.id_company = c.id_company_customer AND d.i_type = '04' AND d.f_status = 't'
                        LEFT JOIN (		
                            SELECT DISTINCT ON (b.id, c.id) b.id AS id_product,
                                i_product_base AS i_product,
                                c.id AS id_color,
                                c.e_color_name,
                                d.i_bagian
                            FROM produksi.tr_product_base b
                            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                            LEFT JOIN produksi.tr_bagian d ON (d.i_type = '04' AND d.id_company = b.id_company AND b.i_brand = ANY(d.id_brand_cover))
                            WHERE b.id_company = $this->id_company
                            ORDER BY b.id, c.id, d.i_bagian			
                            ) cc ON (cc.id_product = aa.id_product) /*AND d.f_pusat = 't'*/
                        WHERE a.id_company = $id_company_pengirim AND i_document = '$i_document' AND a.i_status = '6'
                ) x,
                LATERAL (
                        SELECT  
                            CASE 
                                WHEN $this->id_company in (12, 9) and i_tujuan is not null 
                                    THEN i_tujuan
                                    ELSE (
                                            SELECT i_bagian 
                                            FROM produksi.tr_bagian 
                                            WHERE id_company IN ($this->id_company)
                                                AND i_type = '04' 
                                                AND f_pusat = TRUE ORDER BY id asc LIMIT 1
                                    ) 
                                END AS i_tujuan      
                    ) AS l1
                ORDER BY id_company, i_keluar_qc, d_keluar_qc, count_wip DESC
                ON CONFLICT (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, d_entry) 
                DO UPDATE SET d_update = now()			
                RETURNING id, i_keluar_qc, d_keluar_qc 
                ),
                DELETE_ITEM AS (
                DELETE
                FROM produksi.tm_keluar_qc_item
                WHERE id_keluar_qc IN (
                    SELECT id FROM SJ) 
                )
                INSERT INTO produksi.tm_keluar_qc_item (
                    id_keluar_qc, id_product, id_color, n_quantity_product, n_sisa, e_remark, id_company, id_marker, no_urut_unity, i_document_om
                )
                SELECT
                    a.id AS id_keluar_qc,
                    b.id_product,
                    d.id AS id_color,
                    b.n_quantity AS n_quantity_product,
                    b.n_quantity AS n_sisa,
                    aa.e_remark,
                    aa.id_company,
                    '1' AS id_marker,
                    aa.id AS no_urut_unity,
                    e.i_referensi_om AS i_document_om
                FROM SJ a
                INNER JOIN tm_sj aa ON aa.i_document = a.i_keluar_qc AND aa.d_document = a.d_keluar_qc
                INNER JOIN tm_sj_item b ON b.id_document = aa.id
                INNER JOIN tr_product_base c ON c.id = b.id_product AND b.e_table_name = 'tr_product_base' AND c.f_status = 't'
                INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company
                INNER JOIN tm_spj e ON e.id = aa.id_document_reff AND aa.e_table_name = 'tm_spj'
                WHERE aa.id_company = $id_company_pengirim
                    AND aa.i_document = '$i_document'
                    AND aa.i_status = '6'
                ON CONFLICT (id_company,id_keluar_qc,id_product) 
                DO UPDATE  
                SET n_quantity_product = excluded.n_quantity_product, n_sisa = excluded.n_sisa, no_urut_unity=EXCLUDED.no_urut_unity, i_document_om = EXCLUDED.i_document_om
        SQL;
        // var_dumP($sql); die();

        $this->db->query($sql);

        if ($this->db->trans_status() === false || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }
    }
}

/* End of file Cform.php */