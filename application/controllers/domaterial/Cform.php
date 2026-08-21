<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2050225';

    /** referensi di public.company, sebagai penanda untuk perusahaan yg punya fitur tambah packing list saat buat DO Material */
    public $is_company_packing_list = false;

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

        $this->init();
    }

    /*----------  DEFAULT CONTROLLERS  ----------*/

    protected function init()
    {
        $this->is_company_packing_list = $this->mmaster->is_company_packing_list();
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
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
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

    /*----------  REDIRECT KE FORM TAMBAH  ----------*/

    public function tambah()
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
            'is_company_packing_list' => $this->is_company_packing_list,

        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $cekBarcode = $this->db->query("SELECT f_barcode_roll, d_barcode_roll FROM public.company where id = '$this->id_company'")->row();

        if ($cekBarcode->f_barcode_roll == 't' && date('Y-m-d') >= $cekBarcode->d_barcode_roll) {
            $this->load->view($this->global['folder'] . '/vformadd_new', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformadd', $data);
        }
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
            $number = $this->mmaster->running_number_new(date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('iarea', TRUE));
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
        $i_bagian = $this->input->post('i_bagian');
        $d_document     = $this->input->post('d_document');
        $i_customer     = $this->input->post('i_customer');
        $query  = array(
            'head'   => $this->mmaster->getdetailrefeks($id, $i_customer)->row(),
            'detail' => $this->mmaster->getdetailrefeks($id, $i_customer, $d_document, $i_bagian)->result_array()
        );
        echo json_encode($query);
    }

    /** BARCODE */

    public function getDataBarcode()
    {
        $kode_barcode = $this->input->post('kodebarcode');
        $id_barcode = $this->db->query("select * from reconvert_barcode_roll('$kode_barcode')")->row()->reconvert_barcode_roll;

        $dataBarcode = $this->db->query("
            select
                a.id, d.id as id_material_barcode, a.i_material,
                a.n_qty_prod,
                b.e_satuan_name,
                c.qty_sisa as sisa
            from tm_btb_barcode a
            inner join tr_satuan b on a.i_satuan_code_prod = b.i_satuan_code and a.id_company = b.id_company
            left join f_stock_btb_barcode($this->id_company) c on c.id_barcode = a.id
            left join tr_material d on a.i_material = d.i_material and a.id_company = d.id_company 
            where a.id = $id_barcode
        ")->row();

        echo json_encode($dataBarcode);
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
        $jml              = $this->input->post('jml', TRUE);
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
            $i_document_new = $this->mmaster->insertheader($id, $isj, $datedocument, $ibagian, $ireferensi, $icustomer, $ecustomer, $ncustop, $idarea, $idharga, $eremark);
            $no = 0;

            $barcodeData = json_decode($this->input->post('barcode_json'), true);

            foreach ($this->input->post('idproduct[]', TRUE) as $iproduct) {

                $nquantity     = str_replace(',', '', $this->input->post('nquantity[]', TRUE))[$no];
                $vprice        = str_replace(',', '', $this->input->post('vprice[]', TRUE))[$no];
                $ndiskon1      = str_replace(',', '', $this->input->post('ndiskon1[]', TRUE))[$no];
                $ndiskon2      = str_replace(',', '', $this->input->post('ndiskon2[]', TRUE))[$no];
                $ndiskon3      = str_replace(',', '', $this->input->post('ndiskon3[]', TRUE))[$no];
                $vdiskonplus   = str_replace(',', '', $this->input->post('vdiskonplus[]', TRUE))[$no];
                $edesc         = $this->input->post('edesc[]', TRUE)[$no];
                $id_barcodes = $this->input->post("tagsinput$no");

                $barcode = isset($barcodeData[$iproduct]) ? $barcodeData[$iproduct] : [];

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
                    $this->mmaster->insertdetail($id, $ireferensi, $iproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vdiskontotal, $vtotal, $edesc, $id_barcodes, $barcode);
                }
                $no++;
            }

            /** Simpan Packing List */
            if ($this->is_company_packing_list) {
                $items = $this->input->post('items');
                if (!empty($items)) {
                    foreach (@$items as $item) {
                        $e_deskripsi = $item['e_deskripsi'];
                        $n_quantity = $item['n_quantity'];
                        $e_satuan = $item['e_satuan'];
                        $w_bruto = @$item['w_bruto'] ?? 0;
                        $w_netto = @$item['w_netto'] ?? 0;
                        $id_product = $item['id_product'];
                        $this->mmaster->insert_packing_list($id, $e_deskripsi, $n_quantity, $e_satuan, $w_bruto, $w_netto, $id_product);
                    }
                }
            }

            if ($this->db->trans_status() === FALSE) {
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

        $data_header = $this->mmaster->baca_header($id)->row();
        $i_bagian = $data_header->i_bagian;

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'number'        => "BBK-" . date('ym') . "-000001",
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $data_header,
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document, $i_bagian)->result(),
            'is_company_packing_list' => $this->is_company_packing_list,
            'packing_list' => $this->mmaster->get_packing_list($id)->result()
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $cekBarcode = $this->db->query("SELECT f_barcode_roll, d_barcode_roll FROM public.company where id = '$this->id_company'")->row();

        if ($cekBarcode->f_barcode_roll == 't' && date('Y-m-d') >= $cekBarcode->d_barcode_roll) {
            $this->load->view($this->global['folder'] . '/vformedit_new', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformedit_barcode', $data);
        }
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
                        $vdiskon2       = ($jumlah - $vdiskon1) * ($ndiskon2 / 100);
                        $vdiskon3       = ($jumlah - $vdiskon1 - $vdiskon2) * ($ndiskon3 / 100);
                        $vdiskontotal   = $vdiskon1 + $vdiskon2 + $vdiskon3 + $vdiskonplus;
                        $vtotal         = $jumlah - $vdiskontotal;
                        $this->mmaster->insertdetail($id, $ireferensi, $iproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vdiskontotal, $vtotal, $edesc, $id_barcodes);
                    }
                    $no++;
                }

                /** Simpan Packing List */
                if ($this->is_company_packing_list) {
                    $this->mmaster->delete_packing_list($id_document = $id);
                    $items = $this->input->post('items') ?? [];
                    foreach ($items as $item) {
                        $e_deskripsi = $item['e_deskripsi'];
                        $n_quantity = $item['n_quantity'];
                        $e_satuan = $item['e_satuan'];
                        $w_bruto = @$item['w_bruto'] ?? 0;
                        $w_netto = @$item['w_netto'] ?? 0;
                        $id_product = $item['id_product'];
                        $this->mmaster->insert_packing_list($id, $e_deskripsi, $n_quantity, $e_satuan, $w_bruto, $w_netto, $id_product);
                    }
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

    public function update_new()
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

        $barcodeData = json_decode($this->input->post('barcode_json'), true);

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

                // DELETE BARCODE
                foreach ($this->input->post('idproduct', TRUE) as $key => $iproduct) {
                    $id_item = $this->input->post('id_item', TRUE)[$key];
                    if ($id_item) {
                        $this->mmaster->deleteBarcode($id_item);
                    }
                }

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

                    $barcode = isset($barcodeData[$iproduct]) ? $barcodeData[$iproduct] : [];

                    if (/* $nquantity > 0 &&  */($iproduct != null || $iproduct != '')) {
                        $jumlah         = $nquantity * $vprice;
                        $vdiskon1       = $jumlah * ($ndiskon1 / 100);
                        $vdiskon2       = ($jumlah - $vdiskon1) * ($ndiskon2 / 100);
                        $vdiskon3       = ($jumlah - $vdiskon1 - $vdiskon2) * ($ndiskon3 / 100);
                        $vdiskontotal   = $vdiskon1 + $vdiskon2 + $vdiskon3 + $vdiskonplus;
                        $vtotal         = $jumlah - $vdiskontotal;
                        $this->mmaster->insertdetail($id, $ireferensi, $iproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vdiskontotal, $vtotal, $edesc, $id_barcodes, $barcode);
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
        // $idtypespb  = $this->uri->segment(8);

        $data_header = $this->mmaster->baca_header($id)->row();
        $i_bagian = $data_header->i_bagian;

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Detail " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'data'          => $data_header,
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document, $i_bagian)->result(),
            'packing_list' => $this->mmaster->get_packing_list($id)->result(),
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

        $data_header = $this->mmaster->baca_header($id)->row();
        $i_bagian = $data_header->i_bagian;

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $data_header,
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document, $i_bagian)->result(),
            'is_company_packing_list' => $this->is_company_packing_list,
            'packing_list' => $this->mmaster->get_packing_list($id)->result()
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove_barcode', $data);
    }

    public function receive()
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
        $data_header = $this->mmaster->baca_header($id)->row();
        $i_bagian = $data_header->i_bagian;

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Receive " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $data_header,
            'datadetail'    => $this->mmaster->baca_detail($id, $d_document, $i_bagian)->result(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformreceive', $data);
    }

    public function receive_save()
    {
        $response = false;

        $data = check_role($this->i_menu, 7);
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

    public function cekStok()
    {
        $id = $this->input->post('id');

        $cekStokMaterial = $this->mmaster->cekStokMaterial($id);
        if ($cekStokMaterial['result'] == false) {
            echo json_encode([
                'status' => false,
                'message' => $cekStokMaterial['message']
            ]);
            return;
        }

        echo json_encode([
            'status'  => true,
            'message' => ''
        ]);
    }

    public function changestatus()
    {

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            // if ($this->i_level != $awal->i_level) {
            //     echo json_encode([
            //         'status' => 'level',
            //         'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!'
            //     ]);
            //     return;
            // }

            $cekStokMaterial = $this->mmaster->cekStokMaterial($id);
            if ($cekStokMaterial['result'] == false) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => $cekStokMaterial['message']
                ]);
                return;
            }

            $cekStokBarcode = $this->mmaster->cekStokBarcode($id);
            if ($cekStokBarcode['result'] == false) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => $cekStokBarcode['message']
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

    /*----------  SIMPAN SPB TURUNAN  ----------*/

    public function insertspbnew()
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
        $idbaru     = $this->mmaster->runningidspb($ijenis);
        $idocument  = $this->mmaster->runningnumberspb(date('ym', strtotime($this->input->post('ddocument', TRUE))), date('Y', strtotime($this->input->post('ddocument', TRUE))), $this->input->post('ibagianreff', TRUE), $ijenis, $iarea);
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

            if ($nsisab > 0) {
                $data2 = $this->mmaster->insertdetailspb($idbaru, $iproduct, $nsisa, $vprice, $_1ndiskon, $_2ndiskon, $_3ndiskon, $_1vdiskon, $_2vdiskon, $_3vdiskon, $vdiskonadd, $vtdiskon, $vtotal, $vtotalbersih, $edesc, $nsisab, $ijenis);
            }
            $data4 = $this->mmaster->updatedetailspbold($ireferensi, $iproduct, $nquantity, $vtotalold, $vtotalbersihold, $ijenis);
            $no++;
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
            'datadetail'    => $this->mmaster->baca_detail_grouped_cetak($id, $jenisspb),
            'company' => $company,
            'is_show_meterai' => $is_show_meterai,
            'current_tax' => $this->mmaster->get_current_tax($d_document)
        );

        if ($type == 'packing_list') {
            $this->Logger->write('Cetak ' . $this->global['title'] . ' + Packing List, ID: ' . $id);
            $data['title'] = 'Cetak Packing List';
            $data['packing_list'] = $this->mmaster->get_packing_list($id)->result();
            $this->load->view($this->global['folder'] . '/vformprint_packing_list', $data);
            return;
        }

        if ($type == 'y') {
            $this->Logger->write('Cetak ' . $this->global['title'] . ' + Harga, ID : ' . $id);

            // layout per item
            // $this->load->view($this->global['folder'] . '/vformprintharga', $data);

            // layout item grouped
            $view_file = '/vformprintharga2';
            if ($d_document >= '2025-01-01') {
                $view_file = '/vformprintharga4';
            }
            $this->load->view($this->global['folder'] . $view_file, $data);
        } else {
            $this->Logger->write('Cetak ' . $this->global['title'] . ' Non Harga, ID : ' . $id);
            // $this->load->view($this->global['folder'] . '/vformprintnonharga', $data);

            $this->load->view($this->global['folder'] . '/vformprintnonharga3', $data);
        }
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


    public function get_list_product_sj()
    {
        $filter = [];
        $id_referensi = $this->input->get('id_referensi');
        $data = $this->mmaster->get_list_product_sj($id_referensi);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' - ' . $key->e_size_name,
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
}
/* End of file Cform.php */