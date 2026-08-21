<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2093605';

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
            'list_title' => 'List Referensi SJ Keluar',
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

    public function daftarsjkeluar()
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
            'title'      => 'List Referensi SJ Keluar',
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu Daftar Referensi SJ ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlistsjkeluar', $data);
    }

    function datasjkeluar()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }

        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        echo $this->mmaster->datasjkeluar($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $id_sjkeluar = $this->uri->segment(5);

        $detail = $this->mmaster->getdatasjkeluaritem($id, $id_sjkeluar)->result();

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id,
            'id_sjkeluar' => $id_sjkeluar,
            'dfrom'      => $this->uri->segment(6),
            'dto'        => $this->uri->segment(7),
            'bagian'     => $this->mmaster->gudang()->result(),
            'number'     => "BTM-" . date('ym') . "-123456",
            'data'       => $this->mmaster->getdatasjkeluar($id, $id_sjkeluar)->row(),
            'detail'     => $detail,
        );

        $this->Logger->write('Membuka Menu Input ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function bagian()
    {
        $filter = [];
        if ($this->input->get('ibagian') != '') {
            $data = $this->mmaster->bagian(str_replace("'", "", $this->input->get('q')), $this->input->get('ibagian'));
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
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function cekdocumentsupplier()
    {
        $data = $this->mmaster->cek_document_supplier($this->input->post('idocumentsupplier', TRUE), $this->input->post('isupplier', TRUE), $this->input->post('id', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    public function number_supplier()
    {
        $number = "";
        $tgl = date('Y-m-d', strtotime($this->input->post('tgl')));

        // custom helper
        $tgl_cut_off = get_date_cutoff_nomor_dokumen_sj_masuk_makloon();

        if ($tgl != '' && $tgl > $tgl_cut_off) {
            $periode = date('ym', strtotime($tgl));
            $id_supplier = $this->input->post('isupplier');
            $number = $this->mmaster->runningnumber_supplier($periode, $id_supplier, 't');
        }
        echo json_encode($number);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument      = $this->input->post('idocument', true);
        $ddocument      = date('Y-m-d', strtotime($this->input->post('ddocument', true)));
        $idocumentsupplier      = $this->input->post('idocumentsupplier', true);
        $ddocumentsupplier      = date('Y-m-d', strtotime($this->input->post('ddocumentsupplier', true)));
        $thbl      = date('ym', strtotime($ddocument));
        $tahun     = date('Y', strtotime($ddocument));
        $idreferensisj = $this->input->post('idreferensisj', true);
        $idreferensiom = $this->input->post('idreferensiom', true);
        $etablename = $this->input->post('etablename', true);
        $idtypemakloon      = $this->input->post('idtypemakloon', true);
        $isupplier   = $this->input->post('isupplier', true);
        $igudang   = $this->input->post('igudang', true);
        $remark    = $this->input->post('remark', true);
        $jml       = $this->input->post('jml', true);
        $idocument      = $this->mmaster->runningnumber($thbl, $tahun, $igudang);

        $date_cut_off = get_date_cutoff_nomor_dokumen_sj_masuk_makloon();
        if ($ddocument > $date_cut_off) {
            $idocumentsupplier = $this->mmaster->runningnumber_supplier($thbl, $isupplier, 't');
        }

        $id_bagian_penerima = $this->input->post('id_bagian_penerima');

        if ($idreferensisj != '' && $idreferensiom != '' && $idocument != '' && $ddocument != '' && $idtypemakloon != '' && $jml > 0) {
            $items = $this->input->post('items');
            /* $iproductjasa       = $this->input->post('iproductjasa[]', true);
            $eproductjasa       = $this->input->post('eproductjasa[]', true);
            $idproduct          = $this->input->post('idproduct[]', true);
            $idsatuan           = $this->input->post('idsatuan[]', true);
            $nquantity          = str_replace(',', '', $this->input->post('nquantity[]', true));
            $e_note             = $this->input->post('e_note[]', true);
            $idocumentom             = $this->input->post('idocumentom[]', true);
            $idocumentsj             = $this->input->post('idocumentsj[]', true); */
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->insertheader($id, $idocument, $ddocument, $idtypemakloon, $etablename, $isupplier, $remark, $idreferensiom, $igudang, $idreferensisj, $idocumentsupplier, $ddocumentsupplier, $id_bagian_penerima);
            $no = 0;
            foreach ($items as $key => $item) {
                if (@$item['chk'] != null && $item['chk'] == 'on') {
                    $id_product    = $item['idproduct'];
                    $i_product_jasa = $item['iproductjasa'];
                    $e_product_jasa = $item['eproductjasa'];
                    $id_satuan     = $item['idsatuan'];
                    $n_quantity    = $item['nquantity'];
                    $note     = $item['e_note'];
                    $i_document_om     = $item['idocumentom'];
                    $i_document_sj     = $item['idocumentsj'];
                    $e_table_name    = $item['etablename'];
                    if (($id_product != '' || $id_product != null) && $n_quantity > 0) {
                        $this->mmaster->insertdetail($id, $id_product, $i_product_jasa, $e_product_jasa, $id_satuan, $n_quantity, $note, $i_document_om, $i_document_sj, $e_table_name);
                    }
                }
                $no++;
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
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $idocument . ' Id : ' . $id);
                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id,
                );
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => '',
                'id'     => '',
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
                echo json_encode('level');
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
        $d_document = $this->db->query("SELECT d_document FROM tm_sj_masuk_makloon_jasa WHERE id = $id")->row()->d_document;
        $detail = $this->mmaster->getdataitem($id)->result();

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'number'     => "BTM-" . date('ym') . "-123456",
            'bagian'     => $this->mmaster->gudang()->result(),
            'data'       => $this->mmaster->getdata($id)->row(),
            'detail'     => $detail,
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

        $id        = $this->input->post('id', true);
        $idocumentold      = $this->input->post('idocumentold', true);
        $idocument      = $this->input->post('idocument', true);
        $ddocument      = date('Y-m-d', strtotime($this->input->post('ddocument', true)));
        $idocumentsupplier      = $this->input->post('idocumentsupplier', true);
        $ddocumentsupplier      = date('Y-m-d', strtotime($this->input->post('ddocumentsupplier', true)));
        $idreferensisj = $this->input->post('idreferensisj', true);
        $idreferensiom = $this->input->post('idreferensiom', true);
        $etablename = $this->input->post('etablename', true);
        $idtypemakloon      = $this->input->post('idtypemakloon', true);
        $isupplier   = $this->input->post('isupplier', true);
        $igudang   = $this->input->post('igudang', true);
        $igudangold   = $this->input->post('igudangold', true);
        $remark    = $this->input->post('remark', true);
        $jml       = $this->input->post('jml', true);

        $id_bagian_penerima = $this->input->post('id_bagian_penerima');

        if ($id != '' && $idreferensisj != '' && $idreferensiom != '' && $idocument != '' && $ddocument != '' && $idtypemakloon != '' && $jml > 0) {
            $items = $this->input->post('items');
            /* $iproductjasa       = $this->input->post('iproductjasa[]', true);
            $eproductjasa       = $this->input->post('eproductjasa[]', true);
            $idproduct          = $this->input->post('idproduct[]', true);
            $idsatuan           = $this->input->post('idsatuan[]', true);
            $nquantity          = str_replace(',', '', $this->input->post('nquantity[]', true));
            $e_note             = $this->input->post('e_note[]', true);
            $idocumentom             = $this->input->post('idocumentom[]', true);
            $idocumentsj             = $this->input->post('idocumentsj[]', true); */
            $cekdata         = $this->mmaster->cek_kode($idocumentold, $igudangold);
            if ($cekdata->num_rows() > 0) {
                //echo "string";
                $this->db->trans_begin();
                $this->mmaster->updateheader($id, $idocument, $ddocument, $idtypemakloon, $etablename, $isupplier, $remark, $idreferensiom, $igudang, $idreferensisj, $idocumentsupplier, $ddocumentsupplier, $id_bagian_penerima);
                $this->mmaster->deletedetail($id);
                $no = 0;
                foreach ($items as $key => $item) {
                    if (@$item['chk'] != null && $item['chk'] == 'on') {
                        $id_product    = $item['idproduct'];
                        $i_product_jasa = $item['iproductjasa'];
                        $e_product_jasa = $item['eproductjasa'];
                        $id_satuan     = $item['idsatuan'];
                        $n_quantity    = $item['nquantity'];
                        $note     = $item['e_note'];
                        $i_document_om     = $item['idocumentom'];
                        $i_document_sj     = $item['idocumentsj'];
                        $e_table_name    = $item['etablename'];
                        if (($id_product != '' || $id_product != null) && $n_quantity > 0) {
                            $this->mmaster->insertdetail($id, $id_product, $i_product_jasa, $e_product_jasa, $id_satuan, $n_quantity, $note, $i_document_om, $i_document_sj, $e_table_name);
                        }
                    }
                    $no++;
                }
                if ($this->db->trans_status() === false) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => '',
                    );
                } else {
                    $this->db->trans_commit();
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $idocument . ' Id : ' . $id);
                    $data = array(
                        'sukses' => true,
                        'kode'   => $idocument,
                        'id'     => $id,
                    );
                }
            } else {
                $data = array(
                    'sukses' => false,
                    'kode'   => '',
                );
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => '',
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

    public function cetak()
    {

        $data = array(
            'folder' => $this->global['folder'],
            'title'  => "Cetak " . $this->global['title'],
            'id'     => $this->uri->segment(4),
            'data'   => $this->mmaster->dataheader($this->uri->segment(4)),
            'detail' => $this->mmaster->datadetail($this->uri->segment(4)),
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' Id : ' . $this->uri->segment(4));

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function cetaknonharga()
    {
        $id        = $this->uri->segment(4);
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'data'          => $this->mmaster->cetak($id)->result(),
            'data2'         => $this->mmaster->cetak_item($id)->result(),
            'approve'       => $this->mmaster->get_approve($id),
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' No : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprintnonharga', $data);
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

    public function get_list_gudang_penerima()
    {
        $filter = [];
        $data = $this->mmaster->get_list_gudang_penerima(str_replace("'", "", $this->input->get('q')));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->e_bagian_name,
            );
        }
        echo json_encode($filter);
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
