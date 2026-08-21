<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    /*----------  Created By A  ----------*/

    public $global = array();
    public $i_menu = '2050109';

    public function __construct()
    {
        parent::__construct();

        /*----------  Cek Session Di Helper  ----------*/
        cek_session();

        /*----------  Cek Menu Di Helper  ----------*/
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /*----------  Deklarasi Session, Folder dan Nama / Judul Menu  ----------*/
        $this->company          = $this->session->id_company;
        $this->id_company       = $this->session->id_company;
        $this->departement      = $this->session->i_departement;
        $this->i_departement    = $this->session->i_departement;
        $this->username         = $this->session->username;
        $this->level            = $this->session->i_level;
        $this->i_level          = $this->session->i_level;
        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title']  = $data[0]['e_menu'];


        /*----------  Load Model  ----------*/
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

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => $dfrom,
            'dto'       => $dto,
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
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

    /*----------  REDIRECT KE FORM TAMBAH  ----------*/

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'bagian'     => $this->mmaster->bagian()->result(),
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'number'     => "BBM-" . date('ym') . "-123456",
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/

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

    /*----------  CEK KODE SUDAH ADA / BELUM  ----------*/

    public function cekkode()
    {
        if ($this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE))->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  CARI AREA  ----------*/

    public function area()
    {
        $filter = [];
        $data   = $this->mmaster->area(str_replace("'", "", $this->input->get('q')));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_area . " (" . $key->i_area . ") "
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Area Tidak Ada',
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI PELANGGAN  ----------*/

    public function customer()
    {
        $filter = [];
        if ($this->input->get('iarea') != '') {
            $data   = $this->mmaster->customer(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('iarea')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->e_customer_name . " (" . $key->i_customer . ") "
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => 'Pelanggan Tidak Ada',
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih area terlebih dahulu',
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI SALES  ----------*/

    public function sales()
    {
        $filter = [];
        if ($this->input->get('iarea') != '' && $this->input->get('icustomer') != '') {
            $data   = $this->mmaster->sales(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('iarea')), str_replace("'", "", $this->input->get('icustomer')), formatYmd($this->input->get('ddocument')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->e_sales . " (" . $key->i_sales . ") "
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => 'Sales Tidak Ada',
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih area dan pelanggan terlebih dahulu',
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET REFERENSI BERDASARKAN CUSTOMER  ----------*/

    public function referensi()
    {
        $filter = [];
        if ($this->input->get('icustomer') != '') {
            $data   = $this->mmaster->referensi(str_replace("'", "", $this->input->get('q')), $this->input->get('icustomer'));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->i_document,
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => 'Tidak Ada Data!',
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pelanggan Tidak Boleh Kosong!',
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL CUSTOMER & REFERENSI  ----------*/

    public function getdetailref()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'head'   => $this->mmaster->getheadref($this->input->post('id'))->row(),
            'detail' => $this->mmaster->getdetailref($this->input->post('id'))->result_array(),
        );
        echo json_encode($query);
    }

    /*----------  GET REFERENSI BERDASARKAN CUSTOMER  ----------*/

    public function product()
    {
        $filter = [];
        if ($this->input->get('ireferensi') != '') {
            $data   = $this->mmaster->product(str_replace("'", "", $this->input->get('q')), $this->input->get('ireferensi'));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->i_product . ' - ' . $key->e_product,
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => 'Tidak Ada Data!',
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'No Referensi Tidak Boleh Kosong!',
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL CUSTOMER & REFERENSI  ----------*/

    public function getdetailproduct()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->getproduct($this->input->post('idproduct'), $this->input->post('id'))->result_array());
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);
        $idarea     = $this->input->post('iarea', TRUE);
        $idcustomer     = $this->input->post('icustomer', TRUE);
        $idsales     = $this->input->post('isales', TRUE);
        $ireferensi     = $this->input->post('ireferensi', TRUE);
        $vdiskon        = str_replace(",", "", $this->input->post('ndiskontotal', TRUE));
        $vkotor         = str_replace(",", "", $this->input->post('nkotor', TRUE));
        $vppn           = str_replace(",", "", $this->input->post('vppn', TRUE));
        $vbersih        = str_replace(",", "", $this->input->post('nbersih', TRUE));
        $vdpp           = str_replace(",", "", $this->input->post('vdpp', TRUE));
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $jml            = $this->input->post('jml', TRUE);
        if ($idocument != '' && $ddocument != '' && $ibagian != '' && $idarea != '' && $idcustomer != '' && $idsales != '' && $jml > 0) {
            $cekkode = $this->mmaster->cek_kode($idocument, $ibagian);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $idocument,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id, $idocument, $ireferensi, $ddocument, $ibagian, $idarea, $idcustomer, $idsales, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp);
                for ($i = 0; $i < $jml; $i++) {
                    $iddocument   = $this->input->post('iddocument' . $i, TRUE);
                    $iddocumentdetail = $this->input->post('iddocumentdetail' . $i, TRUE);
                    $idproductttb = $this->input->post('idproductttb' . $i, TRUE);
                    $idproductbbm = $this->input->post('idproductbbm' . $i, TRUE);
                    $nquantity    = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                    $vprice       = str_replace(",", "", $this->input->post('vharga' . $i, TRUE));
                    $ndiskon1     = str_replace(",", "", $this->input->post('ndisc1' . $i, TRUE));
                    $ndiskon2     = str_replace(",", "", $this->input->post('ndisc2' . $i, TRUE));
                    $ndiskon3     = str_replace(",", "", $this->input->post('ndisc3' . $i, TRUE));
                    $vdiskon1     = str_replace(",", "", $this->input->post('vdisc1' . $i, TRUE));
                    $vdiskon2     = str_replace(",", "", $this->input->post('vdisc2' . $i, TRUE));
                    $vdiskon3     = str_replace(",", "", $this->input->post('vdisc3' . $i, TRUE));
                    $nppn         = str_replace(",", "", $this->input->post('nppn' . $i, TRUE));
                    $vdiskonplus  = str_replace(",", "", $this->input->post('vdiscount' . $i, TRUE));
                    $vtotal       = str_replace(",", "", $this->input->post('vtotal' . $i, TRUE));
                    $vtotaldiskon = str_replace(",", "", $this->input->post('vtotaldiskon' . $i, TRUE));
                    $eremark      = str_replace("'", "", $this->input->post('eremark' . $i, TRUE));
                    if ($nquantity > 0 && ($idproductttb != null || $idproductttb != '') && ($idproductbbm != null || $idproductbbm != '') && ($iddocument != null || $iddocument != '')) {
                        $this->mmaster->insertdetail($id, $iddocument, $idproductbbm, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark, $nppn, $iddocumentdetail);
                        $this->mmaster->updatettb($iddocument, $idproductttb, $idproductbbm, $nquantity);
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
                    $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
                }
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
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4))->result(),
            'number'     => "BBM-" . date('ym') . "-123456",
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    /*----------  UPDATE DATA  ----------*/

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id             = $this->input->post('id', TRUE);
        $idocumentold   = $this->input->post('idocumentold', TRUE);
        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);
        $ibagianold     = $this->input->post('ibagianold', TRUE);
        $idarea     = $this->input->post('iarea', TRUE);
        $idcustomer     = $this->input->post('icustomer', TRUE);
        $idsales     = $this->input->post('isales', TRUE);
        $ialasan        = $this->input->post('ialasan', TRUE);
        $ireferensi     = $this->input->post('ireferensi', TRUE);
        $vdiskon        = str_replace(",", "", $this->input->post('ndiskontotal', TRUE));
        $vkotor         = str_replace(",", "", $this->input->post('nkotor', TRUE));
        $vppn           = str_replace(",", "", $this->input->post('vppn', TRUE));
        $vbersih        = str_replace(",", "", $this->input->post('nbersih', TRUE));
        $vdpp           = str_replace(",", "", $this->input->post('vdpp', TRUE));
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $jml            = $this->input->post('jml', TRUE);
        if ($id != '' && $idocument != '' && $ddocument != '' && $ibagian != '' && $idarea != '' && $idcustomer != '' && $idsales != '' && $jml > 0) {
            $cekkode = $this->mmaster->cek_kode_edit($idocument, $ibagian, $idocumentold, $ibagianold);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $idocument,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                $this->mmaster->updateheader($id, $idocument, $ireferensi, $ddocument, $ibagian, $idarea, $idcustomer, $idsales, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp);
                $this->mmaster->delete($id);
                for ($i = 0; $i < $jml; $i++) {
                    $iddocument   = $this->input->post('iddocument' . $i, TRUE);
                    $iddocumentdetail = $this->input->post('iddocumentdetail' . $i, TRUE);
                    $idproductttb = $this->input->post('idproductttb' . $i, TRUE);
                    $idproductbbm = $this->input->post('idproductbbm' . $i, TRUE);
                    $nquantity    = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                    $vprice       = str_replace(",", "", $this->input->post('vharga' . $i, TRUE));
                    $ndiskon1     = str_replace(",", "", $this->input->post('ndisc1' . $i, TRUE));
                    $ndiskon2     = str_replace(",", "", $this->input->post('ndisc2' . $i, TRUE));
                    $ndiskon3     = str_replace(",", "", $this->input->post('ndisc3' . $i, TRUE));
                    $vdiskon1     = str_replace(",", "", $this->input->post('vdisc1' . $i, TRUE));
                    $vdiskon2     = str_replace(",", "", $this->input->post('vdisc2' . $i, TRUE));
                    $vdiskon3     = str_replace(",", "", $this->input->post('vdisc3' . $i, TRUE));
                    $nppn         = str_replace(",", "", $this->input->post('nppn' . $i, TRUE));
                    $vdiskonplus  = str_replace(",", "", $this->input->post('vdiscount' . $i, TRUE));
                    $vtotal       = str_replace(",", "", $this->input->post('vtotal' . $i, TRUE));
                    $vtotaldiskon = str_replace(",", "", $this->input->post('vtotaldiskon' . $i, TRUE));
                    $eremark      = str_replace("'", "", $this->input->post('eremark' . $i, TRUE));
                    if ($nquantity > 0 && ($idproductttb != null || $idproductttb != '') && ($idproductbbm != null || $idproductbbm != '') && ($iddocument != null || $iddocument != '')) {
                        $this->mmaster->insertdetail($id, $iddocument, $idproductbbm, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark, $nppn, $iddocumentdetail);
                        $this->mmaster->updatettb($iddocument, $idproductttb, $idproductbbm, $nquantity);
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
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
                }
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
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4))->result(),
            'is_rfid' => $this->M_custom->is_rfid()
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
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
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $is_rfid = $this->M_custom->is_rfid();

        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }

        $this->db->trans_begin();
        if ($istatus == '6' && !$is_rfid) {
            $this->mmaster->updatesisa($id);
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
}
/* End of file Cform.php */