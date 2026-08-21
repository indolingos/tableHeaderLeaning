<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2090510';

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
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    /*----------  DAFTAR SJ MAKLOON  ----------*/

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

    /*----------  MASUK FORM TAMBAH DATA  ----------*/

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'kategori'      => $this->db->get('tr_kategori_jahit')->result(),
            'bagian'        => $this->mmaster->bagian()->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'number'        => "SJ-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    /*----------  CEK NO DOK  ----------*/

    public function cekkode()
    {

        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  GET NO DOK  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '' && $this->input->post('ibagian', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('itujuan', TRUE));
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $itujuan = $this->input->post('itujuan', TRUE);
            $number = $this->mmaster->running_number($tgl, $ibagian, $itujuan);
        }
        echo json_encode($number);
    }

    /*----------  CARI SUPPLIER  ----------*/

    public function partner()
    {
        $filter = [];
        if ($this->input->get('itype') != '') {
            $data = $this->mmaster->partner(str_replace("'", "", $this->input->get('q')), $this->input->get('itype'), $this->input->get('itujuan'));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id'   => $row->id,
                        'text' => $row->e_supplier_name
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
                'text' => "Type Makloon Harus Dipilih!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI BARANG  ----------*/

    public function product()
    {
        /* $filter = [];
        if ($this->input->get('itype') != '' && $this->input->get('ipartner') != '' && $this->input->get('ddocument') != '') {
            $data = $this->mmaster->product(str_replace("'","",$this->input->get('q')),$this->input->get('itype'),$this->input->get('ipartner'),$this->input->get('ddocument'));
            if ($data->num_rows()>0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id'   => $row->id_product,
                        'text' => $row->i_product . ' - ' . $row->e_product.' - '.$row->e_color_name
                    );
                }
            }else{
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Type Makloon, Partner & Tgl Dok Tidak Boleh Kosong!"
            );
        }
        echo json_encode($filter); */
        $filter = [];
        $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')), $this->input->get('itype'), $this->input->get('ipartner'), $this->input->get('ddocument'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id_product,
                    'text' => $row->i_product . ' - ' . $row->e_product . ' - ' . $row->e_color_name . ' ' . $row->e_size_remark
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

    public function price()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->price($this->input->post('id'), $this->input->post('itype'), $this->input->post('ipartner'), $this->input->post('ddocument'), $this->input->post('ibagian'))->result_array());
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian    = $this->input->post('ibagian', TRUE);
        $idocument  = $this->input->post('idocument', TRUE);
        $ddocument  = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $itype      = $this->input->post('itype', TRUE);
        $ipartner   = $this->input->post('ipartner', TRUE);
        $itujuan    = $this->input->post('itujuan', TRUE);
        /* $iforecast  = $this->input->post('iforecast', TRUE);
        $dforecast  = $this->input->post('dforecast', TRUE); */
        /* if ($dforecast != '') {
            $dforecast = date('Y-m-d', strtotime($dforecast));
        } */
        $eremarkh   = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);


        /** generate ulang nomor dokumen */
        $idocument = $this->mmaster->running_number($ddocument, $ibagian, $itujuan);

        if ($idocument != '' && $ddocument != '' && $ibagian != '' && $itype != '' /* && $ipartner != '' */ && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $itype, $ipartner/* , $iforecast, $dforecast */, $eremarkh, $itujuan);
            for ($i = 1; $i <= $jml; $i++) {
                $idproduct = $this->input->post('idproduct' . $i, TRUE);
                $nquantity = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                $vprice    = str_replace(",", "", $this->input->post('vprice' . $i, TRUE));
                $eremark   = $this->input->post('eremark' . $i, TRUE);
                $i_kode_jasa   = $this->input->post('i_kode_jasa' . $i, TRUE);
                if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
                    $this->mmaster->simpandetail($id, $idproduct, $nquantity, $eremark, $vprice, $i_kode_jasa);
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
        } else {
            $data = array(
                'sukses' => false,
            );
        }

        $this->load->view('pesan2', $data);
    }

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'kategori'      => $this->db->get('tr_kategori_jahit')->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
            'number'        => "SJ-" . date('ym') . "-123456",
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

        $id         = $this->input->post('id', TRUE);
        $ibagian    = $this->input->post('ibagian', TRUE);
        $idocument  = $this->input->post('idocument', TRUE);
        $ddocument  = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $itype      = $this->input->post('itype', TRUE);
        $ipartner   = $this->input->post('ipartner', TRUE);
        $itujuan    = $this->input->post('itujuan', TRUE);
        /* $iforecast  = $this->input->post('iforecast', TRUE);
        $dforecast  = $this->input->post('dforecast', TRUE);
        if ($dforecast != '') {
            $dforecast = date('Y-m-d', strtotime($dforecast));
        } */
        $eremarkh   = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);
        if ($id != '' && $idocument != '' && $ddocument != '' && $ibagian != '' && $itype != '' /* && $ipartner != '' */ && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, /* $iforecast, $dforecast, */ $eremarkh, $itujuan);
            $this->mmaster->delete($id);
            for ($i = 1; $i <= $jml; $i++) {
                $idproduct = $this->input->post('idproduct' . $i, TRUE);
                $nquantity = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                $vprice    = str_replace(",", "", $this->input->post('vprice' . $i, TRUE));
                $eremark   = $this->input->post('eremark' . $i, TRUE);
                $i_kode_jasa   = $this->input->post('i_kode_jasa' . $i, TRUE);
                if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
                    $this->mmaster->simpandetail($id, $idproduct, $nquantity, $eremark, $vprice, $i_kode_jasa);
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
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }

        $this->load->view('pesan2', $data);
    }

    /*----------  MEMBUKA MENU VIEW  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "VIEW " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
            'number'        => "SJ-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    /*----------  MEMBUKA MENU APPROVE  ----------*/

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
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
            'number'        => "SJ-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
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
                    'message' => 'Kuantitas Produk ' . $ceksaldo . ' Melebihi Saldo Akhir'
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => ''
            ]);
        }
    }

    public function cetak()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        $_data = $this->mmaster->dataedit($id)->row();

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $_data,
            'company' => $this->mmaster->session_company()->row(),
            'datadetail' => $this->mmaster->dataprintdetail($id)->result(),
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function get_list_kode_jasa()
    {
        $filter = [];

        $q = $this->input->get('q');
        $ipartner = $this->input->get('ipartner');
        $itype = $this->input->get('itype');

        if ($itype != null && $ipartner != null) {
            $data = $this->mmaster->get_list_kode_jasa($id_company_tujuan = null, $i_bagian_tujuan = null, $id_product = null, $q, $itype, $ipartner);
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->i_kode_jasa,
                    'text'  => "$row->i_kode_jasa - $row->e_nama_jasa",
                );
            }
        }

        echo json_encode($filter);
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
}
/* End of file Cform.php */