<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2050128';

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
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;
        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');
        $this->load->model('M_custom');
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

        $is_rfid = $this->M_custom->is_rfid($this->id_company);

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    /*----------  LIST DATA SJ  ----------*/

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

    public function awal()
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

        $iop = $this->uri->segment('4');
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    function awalnext()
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
        echo $this->mmaster->awalnext($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    /*----------  REDIRECT KE FORM TAMBAH  ----------*/

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $idcompany  = $this->session->userdata('id_company');
        $is_rfid = $this->M_custom->is_rfid($idcompany);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'data'          => $this->mmaster->get_spmb($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->get_spmb_detail($this->uri->segment(4)),
            'bagian'        => $this->mmaster->bagian()->result(),
            'dfrom'         => $this->uri->segment(5),
            'dto'         => $this->uri->segment(6),
            'number'        => "SJP-" . date('ym') . "-000001",
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function getstok()
    {
        
        $ibagian = $this->input->post('ibagian', TRUE);
        $id = $this->input->post('id', TRUE);
        $data = $this->mmaster->get_stok_data($ibagian, $id)->result();
        echo json_encode($data);
    }

    public function tambah_barcode()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "SJ-" . date('ym') . "-000001",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd_barcode', $data);
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE));
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $number = $this->mmaster->running_number($tgl, $ibagian);
        }
        echo json_encode($number);
    }

    /*----------  CEK NO DOKUMENT SUDAH ADA  ----------*/

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  CARI AREA BERDASARKAN JENIS SPB  ----------*/

    public function area()
    {
        $filter = [];
        $data   = $this->mmaster->area(str_replace("'", "", $this->input->get('q')));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->i_area . ' - ' . $key->e_area,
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

    /*----------  CARI CUSTOMER BERDASARKAN JENIS SPB DAN AREA  ----------*/

    public function customer()
    {
        $filter = [];
        $iarea  = $this->input->get('iarea', TRUE);
        if (($iarea != '' || $iarea != null)) {
            $data   = $this->mmaster->customer(str_replace("'", "", $this->input->get('q')), $iarea);
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => '(' . $key->i_customer . ') - ' . $key->e_customer_name,
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Area Harus Dipilih!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI REFERENSI BERDASARKAN JENIS SPB DAN CUSTOMER  ----------*/

    public function referensi()
    {
        $filter      = [];
        $ibagian = $this->input->get('ibagian', TRUE);
        $icustomer   = $this->input->get('icustomer', TRUE);
        $iarea       = $this->input->get('iarea', TRUE);
        if (($ibagian != '' || $ibagian != null) && ($icustomer != '' || $icustomer != null) && ($iarea != '' || $iarea != null)) {
            $data   = $this->mmaster->referensi(str_replace("'", "", $this->input->get('q')), $icustomer, $iarea, $ibagian);
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->i_document,
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Area dan Pelanggan Harus Dipilih!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL REFERENSI  ----------*/

    public function getdetailrefeks()
    {
        header("Content-Type: application/json", true);
        $id     = $this->input->post('id');
        $d_document     = $this->input->post('d_document');
        $i_customer     = $this->input->post('i_customer');
        $query  = array(
            'head'   => $this->mmaster->getdetailrefeks($id,$i_customer)->row(),
            'detail' => $this->mmaster->getdetailrefeks($id,$i_customer,$d_document)->result_array()
        );
        echo json_encode($query);
    }

    /*----------  SIMPAN DATA SJ  ----------*/

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian          = $this->input->post("ibagian", TRUE);
        $isjp              = $this->input->post("isjp", TRUE);
        $ddocument        = $this->input->post("ddocument", TRUE);
        if ($ddocument) {
            $datedocument = date('Y-m-d', strtotime($ddocument));
        }
        $idarea           = $this->input->post('iarea', TRUE);
        $ireferensi       = $this->input->post('ireferensi', TRUE);
        $eremark          = $this->input->post('eremark', TRUE);
        $totalharga       = str_replace(",","",$this->input->post('totalharga', TRUE));
        $jml              = $this->input->post('jml', TRUE);
        if ($ibagian != '' && $jml > 0) {
            /* $cekkode = $this->mmaster->cek_kode($isj, $ibagian);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $isj,
                    'id'     => null
                );
            } else { */
                $this->db->trans_begin();
                $id = $this->mmaster->runningid();
                // $isjp = $this->mmaster->runningnumber(format_ym($datedocument), format_Y($datedocument), $ibagian);
                $isjp = $this->mmaster->running_number($datedocument, $ibagian);
                $this->mmaster->insertheader($id, $isjp, $datedocument, $ibagian, $ireferensi, $idarea, $eremark, $totalharga);
                $no = 0;
                foreach ($this->input->post('idproduct[]', TRUE) as $iproduct) {
                    $ndeliver     = str_replace(',', '', $this->input->post('ndeliver[]', TRUE))[$no];
                    $vprice        = str_replace(',', '', $this->input->post('vprice[]', TRUE))[$no];
                    $eremarkitem         = $this->input->post('eremarkitem[]', TRUE)[$no];

                    // var_dump($id_barcodes); die();
                    if (/* $nquantity > 0 &&  */($iproduct != null || $iproduct != '')) {
                        $jumlah         = $ndeliver * $vprice;
                        $this->mmaster->insertdetail($id, $ireferensi, $iproduct, $ndeliver, $vprice, $jumlah, $eremarkitem);
                    }
                    $no++;
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $isjp,
                        'id'     => $id
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $isjp,
                        'id'     => $id
                    );
                    $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            // }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => 'Gagal',
                'id'     => null
            );
        }
        echo json_encode($data);
    }

    /*----------  REDIRECT KE FORM EDIT ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $d_document = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);
        $is_rfid = $this->M_custom->is_rfid($this->id_company);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'number'        => "SJP-" . date('ym') . "-000001",
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id,$d_document),
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    /*----------  UPDATE DATA SJ  ----------*/

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id               = $this->input->post("id", TRUE);
        $ibagian          = $this->input->post("ibagian", TRUE);
        $ibagianold       = $this->input->post("xbagian", TRUE);
        $isjp              = $this->input->post("isjp", TRUE);
        $isjpold           = $this->input->post("isjpold", TRUE);
        $ddocument        = $this->input->post("ddocument", TRUE);
        if ($ddocument) {
            $datedocument = date('Y-m-d', strtotime($ddocument));
        }
        $idarea           = $this->input->post('iarea', TRUE);
        $ireferensi       = $this->input->post('ireferensi', TRUE);
        $eremark          = $this->input->post('eremark', TRUE);
        $totalharga       = str_replace(",","",$this->input->post('totalharga', TRUE));
        $jml              = $this->input->post('jml', TRUE);
        // var_dump($id_barcodes); die();

        if ($id != '' && $ibagian != '' && $jml > 0) {
            $cekkode = $this->mmaster->cek_kode_edit($isjp, $ibagian, $isjpold, $ibagianold);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $isjp,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                $this->mmaster->updateheader($id, $isjp, $datedocument, $ibagian, $ireferensi, $idarea, $eremark, $totalharga);
                $this->mmaster->deletedetail($id);
                $no = 0;
                foreach ($this->input->post('idproduct[]', TRUE) as $iproduct) {
                    $ndeliver     = str_replace(',', '', $this->input->post('ndeliver[]', TRUE))[$no];
                    $vprice        = str_replace(',', '', $this->input->post('vprice[]', TRUE))[$no];
                    $eremarkitem         = $this->input->post('eremarkitem[]', TRUE)[$no];

                    if (/* $nquantity > 0 &&  */($iproduct != null || $iproduct != '')) {
                        $jumlah         = $ndeliver * $vprice;
                        $this->mmaster->insertdetail($id, $ireferensi, $iproduct, $ndeliver, $vprice, $jumlah, $eremarkitem);
                    }
                    $no++;
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $isjp,
                        'id'     => $id
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $isjp,
                        'id'     => $id
                    );
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => 'Gagal',
                'id'     => null
            );
        }
        echo json_encode($data);
    }

    /*----------  REDIRECT KE FORM DETAIL ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }


        $id         = $this->uri->segment(4);
        $d_document = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);
        // $idtypespb  = $this->uri->segment(8);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Detail " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document),
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    /*----------  REDIRECT KE FORM APPROVE ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $d_document = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);
        // $idtypespb  = $this->uri->segment(8);

        $is_rfid = $this->M_custom->is_rfid($this->id_company);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document),
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function approval_receive()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $d_document = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);
        // $idtypespb  = $this->uri->segment(8);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove_receive', $data);
    }

    public function receive()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $d_document = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);
        // $idtypespb  = $this->uri->segment(8);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Receive " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document),
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformreceive', $data);
    }

    public function receive_save()
    {
        $response = false; 

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id');
        $d_receive = $this->input->post('d_receive');
        $totalhargareceive = str_replace(",","",$this->input->post('totalhargareceive'));

        $is_rfid = $this->input->post('is_rfid');

        $data_item = json_decode($this->input->post('data'));

        if ($id != null and $d_receive != null) {
            // reformat date
            $d_receive = date('Y-m-d', strtotime($d_receive));

            $this->db->trans_begin();
            if (is_rfid() && $is_rfid) {
                $this->mmaster->receive_save_rfid($id, $d_receive, $data_item, $totalhargareceive);
            } else {
                $this->mmaster->receive_save($id, $d_receive, $data_item, $totalhargareceive);
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Receive SJ ' . $this->global['folder'] . ' Tanggal : ' . $d_receive . ' Id : ' . $id);
                $response = true;
            }
        }

        echo json_encode($response);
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
            if ($this->i_level != $awal->i_level) {
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!' 
                ]);
                return;
            }

            $ceksaldo = $this->mmaster->cekStokProductMaterial($id);
            if ($ceksaldo !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Kuantitas Produk ' .$ceksaldo. ' Melebihi Saldo Akhir' 
                ]);
                return;
            } else {
                $cek_sisa = $this->mmaster->cekStokSisa($id);
                
                if ($cek_sisa !== true) {
                    echo json_encode([
                        'status' => 'saldo',
                        'message' => 'Kuantitas Produk ' .$cek_sisa. ' Melebihi Sisa SPMB' 
                    ]);
                    return;
                }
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

    public function changestatus_receive()
    {

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus_receive($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    /*----------  CETAK SJ HARGA DAN NON HARGA  ----------*/
    /*
    * Jika type = 'y' maka cetak yang harga;
    * Jika type = 't' maka cetak yang non harga;
    */

    public function cetak()
    {
        $id         = $this->uri->segment(4);
        $type       = $this->uri->segment(5);
        $jenisspb   = $this->uri->segment(6);

        // data header
        $header = $this->mmaster->baca_header($id, $jenisspb);
        $company = $this->mmaster->session_company()->row();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'id'            => $id,
            'data'          => $header,
            // 'datadetail'    => $this->mmaster->baca_detail($id, $jenisspb),
            'datadetail'    => $this->mmaster->baca_detail_grouped($id, $jenisspb),
            'company' => $company
        );
        $this->Logger->write('Cetak ' . $this->global['title'] . ' Non Harga, ID : ' . $id);
        // $this->load->view($this->global['folder'] . '/vformprintnonharga', $data);

        $this->load->view($this->global['folder'] . '/vformprintnonharga3_new', $data);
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
}
/* End of file Cform.php */