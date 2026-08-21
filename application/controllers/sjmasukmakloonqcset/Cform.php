<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2090208';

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
            'dfrom'     => $dfrom,
            'dto'       => $dto,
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
            'bagian'        => $this->mmaster->bagian()->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'number'        => "SJ-" . date('ym') . "-0001",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformadd3', $data);
    }

    /*----------  GET NO DOK  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE),$this->input->post('itype', TRUE));
            $tgl = $this->input->post('tgl', TRUE);
            $i_bagian = $this->input->post('ibagian', TRUE);
            $number = $this->mmaster->running_number($tgl, $i_bagian);
        }
        echo json_encode($number);
    }

    /*----------  CARI SUPPLIER  ----------*/

    public function partner()
    {
        $filter = [];
        $data = $this->mmaster->partner(str_replace("'", "", $this->input->get('q')));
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
        echo json_encode($filter);
    }

    public function refeksternal()
    {
        $filter = [];
        if ($this->input->get('ipartner') != '' && $this->input->get('itype') != '') {
            $data   = $this->mmaster->referensieks(
                str_replace("'", "", $this->input->get('q')),
                $this->input->get('ipartner'),
                $this->input->get('itype')
            );
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->i_document . ' | ' . $key->d_document,
                        'userdata' => $key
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
                'text' => "Partner & Tipe Makloon Belum dipilih"
            );
        }
        echo json_encode($filter);
    }

    public function getdetailrefeks()
    {
        header("Content-Type: application/json", true);
        $id     = $this->input->post('id');

        $query  = array(
            'detail' => $this->mmaster->getdetailrefeks($id)->result_array()
        );
        echo json_encode($query);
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
        $idocumentsup  = $this->input->post('idocumentsup', TRUE);
        $dsup       = $this->input->post('dsupplier', TRUE);
        $ipartner   = $this->input->post('ipartner', TRUE);
        $itype      = $this->input->post('itype', TRUE);
        $eremarkh   = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);

        $i_document_om = $this->input->post('i_document_om');

        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }

        if ($dsup != '') {
            $dsup = date('Y-m-d', strtotime($dsup));
        }

        /* generate ulang */
        $idocument = $this->mmaster->running_number($ddocument, $ibagian);

        if ($idocument != '' && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, $idocumentsup, $eremarkh, $dsup, $i_document_om);

            for ($i = 1; $i <= $jml; $i++) {
                $id_document_reff = $this->input->post('id_document' . $i, TRUE);
                $idpanel = $this->input->post('id_panel_item' . $i, TRUE);
                $idproduct = $this->input->post('idproductwip' . $i, TRUE);
                $nquantity = str_replace(",", ".", $this->input->post('nquantity' . $i, TRUE));
                $qty_penyusun = str_replace(",", ".", $this->input->post('qty_penyusun' . $i, TRUE));
                $nquantityproduct = $nquantity / $qty_penyusun;
                $eremark   = $this->input->post('eremark' . $i, TRUE);
                $idmarker   = $this->input->post('idmarker' . $i, TRUE);
                $i_document_om = $this->input->post('i_document_om_' . $i, TRUE);
                $i_document_sj_kirim = $idocumentsup;

                if ($nquantity > 0 && $nquantity != null) {
                    $this->mmaster->simpandetail($id, $id_document_reff, $idpanel, $nquantity, $eremark, $idmarker, $i_document_om, $i_document_sj_kirim, $nquantityproduct, $idproduct, $qty_penyusun);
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

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {

        $id = $this->input->post('id', true);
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
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'number'        => "SJ-" . date('ym') . "-0001",
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformedit3', $data);
    }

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
        $idocumentsup  = $this->input->post('idocumentsup', TRUE);
        $dsup       = $this->input->post('dsupplier', TRUE);
        $ipartner   = $this->input->post('ipartner', TRUE);
        $itype      = $this->input->post('itype', TRUE);
        $eremarkh   = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);

        $i_document_om = $this->input->post('i_document_om', TRUE);

        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }

        if ($dsup != '') {
            $dsup = date('Y-m-d', strtotime($dsup));
        }


        if ($idocument != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, $idocumentsup, $eremarkh, $dsup, $i_document_om);
            $this->mmaster->delete($id);
            for ($i = 1; $i <= $jml; $i++) {
                $id_document_reff = $this->input->post('id_document' . $i, TRUE);
                $idpanel = $this->input->post('id_panel_item' . $i, TRUE);
                $idproduct = $this->input->post('idproductwip' . $i, TRUE);
                $nquantity = str_replace(",", ".", $this->input->post('nquantity' . $i, TRUE));
                $qty_penyusun = str_replace(",", ".", $this->input->post('qty_penyusun' . $i, TRUE));
                $nquantityproduct = $nquantity / $qty_penyusun;
                $eremark   = $this->input->post('eremark' . $i, TRUE);
                $idmarker   = $this->input->post('idmarker' . $i, TRUE);
                $i_document_om = $this->input->post('i_document_om_' . $i, TRUE);
                $i_document_sj_kirim = $idocumentsup;

                if ($nquantity > 0 && $nquantity != null) {
                    $this->mmaster->simpandetail($id, $id_document_reff, $idpanel, $nquantity, $eremark, $idmarker, $i_document_om, $i_document_sj_kirim, $nquantityproduct, $idproduct, $qty_penyusun);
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


    public function approval()
    {
        $data = check_role($this->i_menu, 7);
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
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'number'        => "SJ-" . date('ym') . "-000001",
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformapprove3', $data);
    }


    public function approve()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id', TRUE);
        $ibagian    = $this->input->post('ibagian', TRUE);
        $idocument  = $this->input->post('idocument', TRUE);
        $jml        = $this->input->post('jml', TRUE);

        if ($idocument != '' && $jml > 0) {
            $this->db->trans_begin();
            $check = $this->mmaster->changestatus($id, '6');
            if (@$check['status'] === false) {
                return $this->load->view('pesan3', $check);
            }

            for ($i = 1; $i <= $jml; $i++) {
                $id_document_reff = $this->input->post('id_document' . $i, TRUE);
                $idpanel = $this->input->post('id_panel_item' . $i, TRUE);
                $nquantity = str_replace(",", ".", $this->input->post('nquantity' . $i, TRUE));
                $eremark   = $this->input->post('eremark' . $i, TRUE);

                $this->mmaster->updatekeluar($id_document_reff, $idpanel, $nquantity);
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


    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'number'        => "SJ-" . date('ym') . "-000001",
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview3', $data);
    }

    public function cekkode()
    {
        return;
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE), $this->input->post('itype', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function cekkodeedit()
    {
        return;
        $data = $this->mmaster->cek_kodeedit($this->input->post('kode', TRUE), $this->input->post('kodeold', TRUE), $this->input->post('ibagian', TRUE), $this->input->post('itype', TRUE), $this->input->post('itypeold', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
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

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu List Transfer ' . $this->global['title']);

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

        $id_supplier = null;
        $dfrom = null;
        $dto = null;
        $selected = [];
        foreach ($items as $item) {
            if (@$item['chk'] != null && $item['chk'] == 'on') {

                $id_supplier = $item['id_supplier'];
                $dfrom = $item['dfrom'];
                $dto = $item['dto'];
                $selected[] = $item;
            }
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => date('d-m-Y', strtotime($dfrom)),
            'dto' => date('d-m-Y', strtotime($dto)),
            'bagian' => $this->mmaster->bagian()->result(),
            'supplier' => $this->mmaster->get_supplier($id_supplier)->row(),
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
        $ipartner       = $this->input->post('ipartner', TRUE);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $itype          = $this->input->post('itype', TRUE);
        $i_spb_po       = $this->input->post('i_spb_po', TRUE);
        $jml            = $this->input->post('jml', TRUE);
        $dsup           = @$this->input->post('dsupplier', TRUE) ?? '';
        if ($dsup != '') {
            $dsup = date('Y-m-d', strtotime($dsup));
        }

        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }

        /* generate ulang */
        $idocument = $this->mmaster->running_number($ddocument, $ibagian);

        $this->db->trans_begin();
        $id = $this->mmaster->runningid();
        $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, $idocumentsup, $eremarkh, $dsup, $i_spb_po);

        $cancel_transaction = false;
        /** array */
        $items = $this->input->post('items');
        foreach ($items as $item) {
            $id_document_reff = $item['id_document_ref'];
            $id_product = $item['id_product_wip'];
            $id_panel_item = $item['id_panel_item'];
            $id_marker = $item['id_marker'];
            $i_document_sj_kirim = $item['i_sj'];
            $n_deliver = $item['n_deliver'];
            $n_quantity_sj_kirim = $item['n_quantity'];
            $nqtysisa = $item['nqtysisa'];
            $eremark = $item['e_remark'];
            $i_document_om = $item['i_spb_po'];
            $n_qty_penyusun = $item['n_qty_penyusun'];

            /** validasi penerimaan by id_product_wip */
            if ($id_product == '') {
                $cancel_transaction = true;
            }

            if ($nqtysisa > 0 && $nqtysisa != null) {
                $this->mmaster->simpandetail($id, $id_document_reff, $id_panel_item, $nqtysisa, $eremark, $id_marker, $i_document_om, $i_document_sj_kirim, $n_quantity_sj_kirim, $id_product, $n_qty_penyusun);
            }
        }

        if ($this->db->trans_status() === FALSE || $cancel_transaction) {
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
}
/* End of file Cform.php */