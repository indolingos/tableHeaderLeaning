<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2050113';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->departement      = $this->session->i_departement;
        $this->company          = $this->session->id_company;
        $this->level            = $this->session->i_level;
        $this->username         = $this->session->username;
        $this->f_include_print  = $this->session->f_include_print;
        $this->i_level          = $this->session->userdata('i_level');
        $this->i_departement    = $this->session->userdata('i_departement');
        $this->id_company       = $this->session->userdata('id_company');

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
        // var_dump(get_flag_number());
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

        $i_supplier_group = $this->input->post('i_supplier_group') ?? $this->uri->segment(6);
        if ($i_supplier_group == null || $i_supplier_group == 'undefined') {
            $i_supplier_group = '';
        }

        $list_supplier_group = $this->mmaster->get_list_supplier_group();

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'list_supplier_group' => $list_supplier_group,
            'i_supplier_group' => $i_supplier_group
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
        $i_supplier_group = $this->uri->segment(6);

        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto, $i_supplier_group);
    }

    /*----------  REDIRECT KE FORM TAMBAH  ----------*/

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $i_supplier_group = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');
        $is_rfid = $this->M_custom->is_rfid($idcompany);

        $cekPrefixBarcode = $this->db->query("SELECT prefix_barcode FROM public.company WHERE id = $this->id_company")->row()->prefix_barcode;

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "SJ-" . date('ym') . "-000001",
            'i_supplier_group' => $i_supplier_group,
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        // if (!empty($cekPrefixBarcode)) {
        //     $this->load->view($this->global['folder'] . '/vformadd_scan', $data);
        // } else {
        //     $this->load->view($this->global['folder'] . '/vformadd', $data);
        // }

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function tambah_barcode()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $idcompany  = $this->session->userdata('id_company');
        $this->M_custom->is_rfid($idcompany);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "SJ-" . date('ym') . "-000001",
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd_barcode', $data);
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->running_number_new(date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE) , $this->input->post('iarea', TRUE));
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
        $i_bagian     = $this->input->post('i_bagian');
        $query  = array(
            'head'   => $this->mmaster->getdetailrefeks($id, $i_customer, $i_bagian)->row(),
            'detail' => $this->mmaster->getdetailrefeks($id, $i_customer, $i_bagian, $d_document)->result_array()
        );
        echo json_encode($query);
    }

    public function getdetailrefeks_scan()
    {
        header("Content-Type: application/json", true);
        $id     = $this->input->post('id');
        $d_document     = $this->input->post('d_document');
        $i_customer     = $this->input->post('i_customer');
        $i_bagian     = $this->input->post('i_bagian');
        $query  = array(
            'head'   => $this->mmaster->getdetailrefeks_scan($id, $i_customer, $i_bagian)->row(),
            'detail' => $this->mmaster->getdetailrefeks_scan($id, $i_customer, $i_bagian, $d_document)->result_array()
        );
        echo json_encode($query);
    }

    public function getProductBarcode()
    {
        $product = $this->input->post('list_product');
        $list_product = implode(', ', $product);

        $listData = $this->db->query("
            select b.id_product_base, a.i_barcode from tm_konv_barcode_material_code a 
            left join tm_konv_barcode_material_item b on a.id_konv_item = b.id
            where b.id_product_base in ($list_product)
        ");

        if ($listData->num_rows() > 0) {
            $response = [
                'status' => true,
                'data' => $listData->result(),
            ];
        } else {
            $response = [
                'status' => false,
                'data' => null,
            ];
        }

        echo json_encode($response);
    }

    /*----------  SIMPAN DATA SJ  ----------*/

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian          = $this->input->post("ibagian", TRUE);
        $isj              = $this->input->post("isj", TRUE);
        $ddocument        = $this->input->post("ddocument", TRUE);
        if ($ddocument) {
            $datedocument = date('Y-m-d', strtotime($ddocument));
        }
        $idharga          = $this->input->post('idharga', TRUE);
        $idarea           = $this->input->post('iarea', TRUE);
        $icustomer        = $this->input->post('icustomer', TRUE);
        $ecustomer        = $this->input->post('ecustomer', TRUE);
        $ncustop          = $this->input->post('ncustop', TRUE);
        $ireferensi       = $this->input->post('ireferensi', TRUE);
        $eremark          = $this->input->post('eremark', TRUE);
        $fjasa          = $this->input->post('fjasa', TRUE);
        $jml              = $this->input->post('jml', TRUE);

        $processedBarcode = json_decode($this->input->post('processedBarcode', TRUE), true);

        if ($idharga != '' && $ibagian != '' && $icustomer != '' && $jml > 0) {
            /* $cekkode = $this->mmaster->cek_kode($isj, $ibagian);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $isj,
                    'id'     => null
                );
            } else { */

            /** validasi ulang nomor referensi */
            if ($this->mmaster->is_referensi_exists($ireferensi)) {
                $data = array(
                    'sukses' => false,
                    'kode'   => 'Gagal',
                    'id'     => null
                );
                echo json_encode($data);
                return;
            }

            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $isj = $this->mmaster->runningnumber(format_ym($datedocument), format_Y($datedocument), $ibagian);
            $i_document_new = $this->mmaster->insertheader($id, $isj, $datedocument, $ibagian, $ireferensi, $icustomer, $ecustomer, $ncustop, $idarea, $idharga, $eremark, $fjasa);
            $no = 0;
            foreach ($this->input->post('idproduct[]', TRUE) as $iproduct) {
                $nquantity     = str_replace(',', '', $this->input->post('nquantity[]', TRUE))[$no];
                $vprice        = str_replace(',', '', $this->input->post('vprice[]', TRUE))[$no];
                $ndiskon1      = str_replace(',', '', $this->input->post('ndiskon1[]', TRUE))[$no];
                $ndiskon2      = str_replace(',', '', $this->input->post('ndiskon2[]', TRUE))[$no];
                $ndiskon3      = str_replace(',', '', $this->input->post('ndiskon3[]', TRUE))[$no];
                $vdiskonplus   = str_replace(',', '', $this->input->post('vdiskonplus[]', TRUE))[$no];
                $edesc         = $this->input->post('edesc[]', TRUE)[$no];
                $id_barcodes = $this->input->post("tagsinput$no");

                // var_dump($id_barcodes); die();
                if (/* $nquantity > 0 &&  */($iproduct != null || $iproduct != '')) {
                    if ((int) $vdiskonplus <= 0) {
                        $vdiskonplus = 0;
                    }

                    $jumlah         = $nquantity * $vprice;
                    $vdiskon1       = $jumlah * ($ndiskon1 / 100);
                    $vdiskon2       = ($jumlah - $vdiskon1) * ($ndiskon2 / 100);
                    $vdiskon3       = ($jumlah - $vdiskon1 - $vdiskon2) * ($ndiskon3 / 100);
                    $vdiskontotal   = $vdiskon1 + $vdiskon2 + $vdiskon3 + $vdiskonplus;
                    $vtotal         = $jumlah - $vdiskontotal;

                    $iditem = $this->mmaster->insertdetail($id, $ireferensi, $iproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vdiskontotal, $vtotal, $edesc, $id_barcodes);

                    if (!empty($processedBarcode)) {
                        foreach ($processedBarcode as $barcode) {
                            if ($barcode['id_product_base'] == $iproduct && $barcode['f_valid'] == 't') {
                                $this->mmaster->insertbarcode($iditem, $barcode['barcode']);
                            }
                        }
                    }
                }
                $no++;
            }

            if ($this->db->trans_status() === FALSE/*  || $this->mmaster->is_referensi_exists($ireferensi) */) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'kode'   => $i_document_new,
                    'id'     => $id
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document_new,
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
        $i_supplier_group = $this->uri->segment(9);
        $is_rfid = $this->M_custom->is_rfid($this->id_company);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'number'        => "BBK-" . date('ym') . "-000001",
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document)->result(),
            'i_supplier_group' => $i_supplier_group,
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit_barcode', $data);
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
        $isj              = $this->input->post("isj", TRUE);
        $isjold           = $this->input->post("isjold", TRUE);
        $ddocument        = $this->input->post("ddocument", TRUE);
        if ($ddocument) {
            $datedocument = date('Y-m-d', strtotime($ddocument));
        }
        $idharga          = $this->input->post('idharga', TRUE);
        $idarea           = $this->input->post('iarea', TRUE);
        $icustomer        = $this->input->post('icustomer', TRUE);
        $ecustomer        = $this->input->post('ecustomer', TRUE);
        $ncustop          = $this->input->post('ncustop', TRUE);
        $ireferensi       = $this->input->post('ireferensi', TRUE);
        $eremark          = $this->input->post('eremark', TRUE);
        $jml              = $this->input->post('jml', TRUE);

        $id_barcodes = $this->input->post("tagsinput1");
        // var_dump($id_barcodes); die();

        if ($id != '' && $idharga != '' && $ibagian != '' && $icustomer != '' && $jml > 0) {
            $cekkode = $this->mmaster->cek_kode_edit($isj, $ibagian, $isjold, $ibagianold);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $isj,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                $this->mmaster->updateheader($id, $isj, $datedocument, $ibagian, $ireferensi, $icustomer, $ecustomer, $ncustop, $idarea, $idharga, $eremark);
                $this->mmaster->deletedetail($id);
                $no = 0;
                foreach ($this->input->post('idproduct[]', TRUE) as $iproduct) {
                    $nquantity     = str_replace(',', '', $this->input->post('nquantity[]', TRUE))[$no];
                    $vprice        = str_replace(',', '', $this->input->post('vprice[]', TRUE))[$no];
                    $ndiskon1      = str_replace(',', '', $this->input->post('ndiskon1[]', TRUE))[$no];
                    $ndiskon2      = str_replace(',', '', $this->input->post('ndiskon2[]', TRUE))[$no];
                    $ndiskon3      = str_replace(',', '', $this->input->post('ndiskon3[]', TRUE))[$no];
                    $vdiskonplus   = str_replace(',', '', $this->input->post('vdiskonplus[]', TRUE))[$no];
                    $edesc         = $this->input->post('edesc[]', TRUE)[$no];
                    $id_barcodes = $this->input->post("tagsinput$no");

                    if (/* $nquantity > 0 &&  */($iproduct != null || $iproduct != '')) {
                        $jumlah         = $nquantity * $vprice;
                        $vdiskon1       = $jumlah * ($ndiskon1 / 100);
                        if (floatval($vdiskon1) <= 0) {
                            $vdiskon1 = 0;
                        }
                        $vdiskon2       = ($jumlah - $vdiskon1) * ($ndiskon2 / 100);
                        if (floatval($vdiskon2) <= 0) {
                            $vdiskon2 = 0;
                        }
                        $vdiskon3       = ($jumlah - $vdiskon1 - $vdiskon2) * ($ndiskon3 / 100);
                        if (floatval($vdiskon3) <= 0) {
                            $vdiskon3 = 0;
                        }
                        if (floatval($vdiskonplus) <= 0) {
                            $vdiskonplus = 0;
                        }
                        $vdiskontotal   = $vdiskon1 + $vdiskon2 + $vdiskon3 + $vdiskonplus;
                        $vtotal         = $jumlah - $vdiskontotal;
                        $this->mmaster->insertdetail($id, $ireferensi, $iproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vdiskontotal, $vtotal, $edesc, $id_barcodes);
                    }
                    $no++;
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $isj,
                        'id'     => $id
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $isj,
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
        $i_supplier_group  = $this->uri->segment(9);
        $is_rfid = $this->M_custom->is_rfid($this->id_company);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Detail " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document)->result(),
            'i_supplier_group' => $i_supplier_group,
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview_barcode', $data);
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
        $i_supplier_group = $this->uri->segment(9);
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
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document)->result(),
            'i_supplier_group' => $i_supplier_group,
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        // $this->load->view($this->global['folder'] . '/vformapprove_barcode', $data);
        $this->load->view($this->global['folder'] . '/vform_approve_new', $data);
    }

    public function receive()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $d_document = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);
        // $idtypespb  = $this->uri->segment(8);
        $i_supplier_group = $this->uri->segment(9);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Receive " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->baca_header($id)->row(),
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document)->result(),
            'i_supplier_group' => $i_supplier_group
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformreceive', $data);
    }

    public function receive_save()
    {
        $response = false;

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id');
        $d_receive = $this->input->post('d_receive');

        if ($id != null and $d_receive != null) {
            // reformat date
            $d_receive = date('Y-m-d', strtotime($d_receive));

            $this->db->trans_begin();
            $this->mmaster->receive_save($id, $d_receive);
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

    public function changestatus_new($id, $istatus = '6')
    {
        $estatus = $this->mmaster->estatus($istatus);
        $this->db->trans_begin();
        $this->mmaster->changestatus_new($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['title'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
        }
    }

    public function changestatus($id = null, $istatus = null)
    {
        $id = _post('id');
        $istatus = _post('istatus');
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level && $this->i_level != 1) {
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!'
                ]);
                return;
            }

            /** dokumen dengan produk jasa tidak validasi stok */
            /* $is_document_has_item_jasa = $this->mmaster->is_document_has_item_jasa($id);
            
            if ($is_document_has_item_jasa) {
                $ceksaldo = true;
            } else {
                $ceksaldo = $this->mmaster->cekStokProductMaterial($id);
            }

            if ($ceksaldo !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Kuantitas Produk ' .$ceksaldo. ' Melebihi Saldo Akhir' 
                ]);
                return;
            } */
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => 'Gagal'
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['title'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => 'Berhasil'
            ]);
        }
    }

    /* VALIDASI SJ */
    public function validasi_sj()
    {
        $id = _post('id');
        $isJasa = _post('isJasa');

        $table = $this->e_database;
        $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
        if ($this->i_level != $awal->i_level && $this->i_level != 1) {
            echo json_encode([
                'status' => 'level',
                'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!'
            ]);
            return;
        }

        if ($isJasa == 'f') {
            $cek_stock = $this->mmaster->cekStokProduct($id);
            if ($cek_stock !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Kuantitas Produk <br><b style="color:red">' . $cek_stock . '</b><br> Melebihi Saldo Akhir'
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

        $cek_turunan = $this->mmaster->cekTurunan($id);
        if ($cek_turunan !== true) {
            echo json_encode([
                'status' => false,
                'message' => 'Kuantitas Produk <br><b style="color:red">' . $cek_turunan . '</b><br> Belum Terpenuhi!'
            ]);
            return;
        }

        echo json_encode([
            'status' => true,
            'message' => ''
        ]);
    }

    public function insertspbnew()
    {
        $id = _post('id');
        $id_spb = _post('id_spb');
        $d_spb = formatYmd(_post('d_spb'));
        if ($id != '' && $id_spb != '' && $d_spb != '') {
            $this->db->trans_begin();
            $cek_spb_turunan = $this->mmaster->cek_turunan_new($id);
            if ($cek_spb_turunan->num_rows() > 0) {
                $this->db->trans_rollback();
                $response = [
                    "status" => false,
                    "message" => "SPB Turunan hanya bisa 1x dari 1 SPB."
                ];
                echo json_encode($response);
                return;
            } else {
                $id_spb_new = $this->mmaster->runningidspb();
                $id_area = $this->db->query("SELECT id_area FROM tm_spb WHERE id IN ($id_spb)")->row()->id_area;
                $idocument  = $this->mmaster->runningnumberspb(format_to_ym($d_spb), format_Y($d_spb), $id_area);
                $this->mmaster->create_spb_turunan($id, $id_spb, $id_spb_new, $idocument);
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $response = [
                    "status" => false,
                    "message" => "Gagal Insert SPB Turunan"
                ];
                echo json_encode($response);
                return;
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Insert SPB Turunan Baru Berdasarkan ID SJ : ' . $id);
                $this->changestatus_new($id, '6');
                $response = [
                    "status" => true,
                    "message" => "Insert SPB Turunan Berhasil"
                ];
                echo json_encode($response);
            }
        } else {
            $response = [
                "status" => false,
                "message" => "Ada kesalahan Data :("
            ];
            echo json_encode($response);
            return;
        }
    }

    /*----------  SIMPAN SPB TURUNAN  ----------*/

    public function insertspbnew_old()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        // var_dump($_POST);
        // die;

        $id             = $this->input->post('id', TRUE);
        $ibagian        = $this->input->post('ibagianreff', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument) {
            $tmp = explode('-', $ddocument);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $datedocument = $year . '-' . $month . '-' . $day;
        }
        // $ijenis         = $this->input->post('ijenis', TRUE);
        // default $ijenis = 1, tm_spb_ds & tm_spb_distributor sudah tidak dipakai
        $ijenis = 1;
        $iarea          = $this->input->post('iarea', TRUE);
        $icustomer      = $this->input->post('icustomer', TRUE);
        $ireferensi     = $this->input->post('ireferensi', TRUE);
        $dreferensi     = $this->input->post('dreferensi', TRUE);
        if ($dreferensi) {
            $datereferensi = date('Y-m-d', strtotime($dreferensi));
        }
        $ndiskontotal   = $this->input->post('ndiskontotal', TRUE);
        $nkotor         = $this->input->post('nkotor', TRUE);
        $nbersih        = $this->input->post('nbersih', TRUE);
        $vdpp           = $this->input->post('vdpp', TRUE);
        $vppn           = $this->input->post('vppn', TRUE);

        $nkotorold      = $this->input->post('nkotorold', TRUE);
        $nbersihold     = $this->input->post('nbersihold', TRUE);
        $vdppold        = $this->input->post('vdppold', TRUE);
        $vppnold        = $this->input->post('vppnold', TRUE);
        $eremark        = $this->input->post('eremark', TRUE);
        $idkodeharga    = $this->input->post('idkodeharga', TRUE);
        $ejenisspb      = $this->input->post('ejenisspb', TRUE);
        $jml            = $this->input->post('jml', TRUE);

        $i_product      = $this->input->post('idproduct[]', TRUE);
        $n_sisa         = str_replace(',', '', $this->input->post('sisa[]', TRUE));
        $n_sisab        = str_replace(',', '', $this->input->post('sisab[]', TRUE));
        $n_quantity     = str_replace(',', '', $this->input->post('nquantity[]', TRUE));
        $v_price        = $this->input->post('vprice[]', TRUE);
        $_1_ndiskon     = $this->input->post('1ndiskon[]', TRUE);
        $_2_ndiskon     = $this->input->post('2ndiskon[]', TRUE);
        $_3_ndiskon     = $this->input->post('3ndiskon[]', TRUE);
        $_1_vdiskon     = $this->input->post('1vdiskon[]', TRUE);
        $_2_vdiskon     = $this->input->post('2vdiskon[]', TRUE);
        $_3_vdiskon     = $this->input->post('3vdiskon[]', TRUE);
        $v_diskonadd    = $this->input->post('vdiskonadd[]', TRUE);
        $vt_diskon      = $this->input->post('vtdiskon[]', TRUE);
        $v_total        = $this->input->post('vtotal[]', TRUE);
        $v_totalbersih  = $this->input->post('vtotalbersih[]', TRUE);

        $v_totalold        = $this->input->post('vtotalold[]', TRUE);
        $v_totalbersihold  = $this->input->post('vtotalbersihold[]', TRUE);
        $e_desc            = $this->input->post('edesc[]', TRUE);

        $this->db->trans_begin();
        $cek_spb_turunan = $this->mmaster->cek_turunan($ireferensi);
        if ($cek_spb_turunan->num_rows() > 0) {
            $this->db->trans_rollback();
            $response = [
                "status" => false,
                "message" => "SPB Turunan hanya bisa 1x dari 1 SPB."
            ];
            echo json_encode($response);
            die;
        } else {
            $idbaru     = $this->mmaster->runningidspb($ijenis);
            $idocument  = $this->mmaster->runningnumberspb(date('ym', strtotime($this->input->post('ddocument', TRUE))), date('Y', strtotime($this->input->post('ddocument', TRUE))), $this->input->post('ibagianreff', TRUE), $ijenis);
            $data  = $this->mmaster->insertspbnew($idbaru, $ibagian, $idocument, $datedocument, $iarea, $icustomer, $ireferensi, $datereferensi, $ndiskontotal, $nkotor, $nbersih, $vdpp, $vppn, $eremark, $ijenis, $idkodeharga, $ejenisspb);
            $data2 = '';
            $data3 = $this->mmaster->updateheaderspbold($ireferensi, $datereferensi, $nkotorold, $nbersihold, $vdppold, $vppnold, $ijenis);
            $data5 = $this->mmaster->updatestatus($id);

            $no = 0;
            foreach ($i_product as $iproduct) {
                $iproduct           = $iproduct;
                $nsisa              = $n_sisa[$no];
                $nsisab             = $n_sisab[$no];
                $nquantity          = $n_quantity[$no];
                $vprice             = $v_price[$no];
                $_1ndiskon          = $_1_ndiskon[$no];
                $_2ndiskon          = $_2_ndiskon[$no];
                $_3ndiskon          = $_3_ndiskon[$no];
                $_1vdiskon          = $_1_vdiskon[$no];
                $_2vdiskon          = $_2_vdiskon[$no];
                $_3vdiskon          = $_3_vdiskon[$no];
                $vdiskonadd         = $v_diskonadd[$no];
                $vtdiskon           = $vt_diskon[$no];
                $vtotal             = $v_total[$no];
                $vtotalbersih       = $v_totalbersih[$no];

                $vtotalold          = $v_totalold[$no];
                $vtotalbersihold    = $v_totalbersihold[$no];
                $edesc              = $e_desc[$no];

                if ((int) $vdiskonadd <= 0) {
                    $vdiskonadd = 0;
                }

                if ($nsisab > 0) {
                    $data2 = $this->mmaster->insertdetailspb($idbaru, $iproduct, $nsisa, $vprice, $_1ndiskon, $_2ndiskon, $_3ndiskon, $_1vdiskon, $_2vdiskon, $_3vdiskon, $vdiskonadd, $vtdiskon, $vtotal, $vtotalbersih, $edesc, $nsisab, $ijenis);
                }
                $data4 = $this->mmaster->updatedetailspbold($ireferensi, $iproduct, $nquantity, $vtotalold, $vtotalbersihold, $ijenis);
                $no++;
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Insert SPB Turunan Baru' . $ireferensi);
            echo json_encode($data, $data2);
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

        $d_document = formatYmd($header->row()->d_document);

        $is_show_meterai = false;
        try {
            // kondisi tampilkan dan tambah meterai
            $company = $this->mmaster->get_company()->row();
            $is_company_meterai = $company->f_plus_meterai;

            $company_meterai_limit = $company->v_meterai_limit;
            $is_over_limit = ((float) $header->row()->v_kotor > (float) $company_meterai_limit) ? TRUE : FALSE;

            $is_customer_meterai = $this->mmaster->get_customer($header->row()->id_customer)->row()->f_meterai;

            if ($is_company_meterai == 't' and $is_over_limit and $is_customer_meterai == 't') {
                $is_show_meterai = true;
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'id'            => $id,
            'data'          => $header,
            // 'datadetail'    => $this->mmaster->baca_detail($id, $jenisspb),
            'datadetail'    => $this->mmaster->baca_detail_grouped($id, $jenisspb, $d_document),
            'company' => $company,
            'is_show_meterai' => $is_show_meterai,
            'current_tax' => $this->mmaster->get_current_tax($d_document)
        );

        if ($type == 'y') {
            $this->Logger->write('Cetak ' . $this->global['title'] . ' + Harga, ID : ' . $id);

            // layout per item
            // $this->load->view($this->global['folder'] . '/vformprintharga', $data);

            // layout item grouped
            $view_file = '/vformprintharga2';
            if ($d_document >= '2025-01-01' /* && $d_document < '2025-02-01' */) {
                $view_file = '/vformprintharga5';
                // $view_file = '/maintenance';
            }
            /* if ($d_document >= '2025-02-01') {
                $view_file = '/maintenance';
            } */
            $this->load->view($this->global['folder'] . $view_file, $data);
        } else {
            $this->Logger->write('Cetak ' . $this->global['title'] . ' Non Harga, ID : ' . $id);
            // $this->load->view($this->global['folder'] . '/vformprintnonharga', $data);

            $this->load->view($this->global['folder'] . '/vformprintnonharga3', $data);
        }
    }

    public function cetak_include()
    {
        $id         = $this->uri->segment(4);
        $type       = $this->uri->segment(5);
        $jenisspb   = $this->uri->segment(6);

        // data header
        $header = $this->mmaster->baca_header($id, $jenisspb);

        $d_document = formatYmd($header->row()->d_document);

        $is_show_meterai = false;
        try {
            // kondisi tampilkan dan tambah meterai
            $company = $this->mmaster->get_company()->row();
            $is_company_meterai = $company->f_plus_meterai;

            $company_meterai_limit = $company->v_meterai_limit;
            $is_over_limit = ((float) $header->row()->v_kotor > (float) $company_meterai_limit) ? TRUE : FALSE;

            $is_customer_meterai = $this->mmaster->get_customer($header->row()->id_customer)->row()->f_meterai;

            if ($is_company_meterai == 't' and $is_over_limit and $is_customer_meterai == 't') {
                $is_show_meterai = true;
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'id'            => $id,
            'data'          => $header,
            // 'datadetail'    => $this->mmaster->baca_detail($id, $jenisspb),
            'datadetail'    => $this->mmaster->baca_detail_grouped($id, $jenisspb, $d_document),
            'company' => $company,
            'is_show_meterai' => $is_show_meterai
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' + Harga Include, ID : ' . $id);

        // layout item grouped
        $this->load->view($this->global['folder'] . '/vformprintharga3', $data);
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
            $this->Logger->write('Print ' . $this->global['title'] . ' Id : ' . $id);
            echo $id;
        }
    }

    public function verifikasi_barcode()
    {
        $id = $this->input->post('id');
        $id_reff = $this->input->post('id_reff');
        $id_penjualan = $this->input->post('id_penjualan', TRUE);

        $result = [
            'status' => false,
            'message' => 'Item tidak ditemukan',
            'data' => []
        ];

        //TODO: Input barcode sementara tidak aktif
        echo json_encode($result);
        return;

        if ($id == null or $id_reff == null) {
            echo json_encode($result);
            return;
        }

        $query = $this->mmaster->verifikasi_barcode($id);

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

                if ($id_barcodes and in_array($id, $id_barcodes)) {

                    /** validasi hanya kondisi edit */
                    if ($id_penjualan != null and $id_penjualan == $row->id) {
                        break;
                    }

                    $result['status'] = false;
                    $result['message'] = "Item sudah digunakan dokumen lain";
                }
            }
        }

        echo json_encode($result);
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
}
/* End of file Cform.php */