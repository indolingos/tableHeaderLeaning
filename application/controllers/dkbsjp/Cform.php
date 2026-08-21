<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2050133';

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

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $dfrom      = $this->uri->segment(4);
        $dto        = $this->uri->segment(5);
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => "DN-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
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

    public function number()
    {
        $number = "";
        if ($this->input->post('d_document', TRUE) != '') {
            $d_document = $this->input->post('d_document');
            $d_document = date('Y-m-d', strtotime($d_document));
            $i_bagian = $this->input->post('i_bagian');
            $i_area = $this->input->post('i_area');
            $number = $this->mmaster->runningnumber($d_document, $i_bagian, $i_area);
        }
        echo json_encode($number);
    }

    public function supplier()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->supplier($cari);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $ikode) {
                $filter[] = array(
                    'id'   => $ikode->id,
                    'text' => $ikode->e_supplier_name,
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

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_bagian = $this->input->post('i_bagian');
        // $i_document = $this->input->post('i_document');
        $d_document = $this->input->post('d_document');
        $d_document = date('Y-m-d', strtotime($d_document));
        $id_area = $this->input->post('id_area');
        $id_shipment_list = $this->input->post('id_shipment_list');
        $id_shipment_list_via = $this->input->post('id_shipment_list_via');
        $e_sopir_name = $this->input->post('e_sopir_name');
        $e_nomor_polisi = $this->input->post('e_nomor_polisi');

        $e_remark = $this->input->post('e_remark');
        $v_total = $this->input->post('grand_total_sjp');
        $v_total = (float) str_replace(",", "", $v_total);

        // generate ulang nomor dokumen
        $i_document = $this->mmaster->runningnumber($d_document, $i_bagian, $id_area);

        $items = $this->input->post('items');
        $items_ekspedisi = $this->input->post('items_ekspedisi');

        $this->db->trans_begin();
        $this->mmaster->insertheader($this->id_company, $i_bagian, $i_document, $d_document, $id_area, $id_shipment_list, $id_shipment_list_via, $e_sopir_name, $e_nomor_polisi,  $e_remark, $v_total);
        $insert_id = $this->db->insert_id();

        // ITEM
        $counter = 1;
        foreach (@$items as $item) {
            $id_document_ref = $item['id_document_ref'];
            $id_bagian_terima = $item['id_bagian_terima'];
            $v_total = $item['v_total'];
            $v_total = (float) str_replace(",", "", $v_total);
            $e_remark = $item['e_remark'];
            $n_item_no = $counter;
            $this->mmaster->insert_item_sjp($insert_id, $id_document_ref, $id_bagian_terima, $v_total, $e_remark, $n_item_no);
            $counter++;
        }

        // ITEM Ekspedisi
        $counter = 1;
        if ($items_ekspedisi) {
            foreach (@$items_ekspedisi as $item) {
                $id_shipment_list_ekspedisi = $item['id_shipment_list_ekspedisi'];
                $e_remark = $item['e_remark'];
                $n_item_no = $counter;
                $this->mmaster->insert_item_ekspedisi($insert_id, $id_shipment_list_ekspedisi, $e_remark, $n_item_no);
                $counter++;
            }
        }

        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $insert_id);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $insert_id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom       = $this->uri->segment('4');
        $dto         = $this->uri->segment('5');
        $id          = $this->uri->segment('6');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'number'     => "DN-" . date('ym') . "-123456",
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->data_header($id)->row(),
            'datadetail' => $this->mmaster->data_detail($id)->result(),
            'datadetail_ekspedisi' => $this->mmaster->data_detail_ekspedisi($id)->result(),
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

        $id = $this->input->post('id', TRUE);
        $i_bagian = $this->input->post('i_bagian');
        $i_document = $this->input->post('i_document');
        $d_document = $this->input->post('d_document');
        $d_document = date('Y-m-d', strtotime($d_document));
        $id_area = $this->input->post('id_area');
        $id_shipment_list = $this->input->post('id_shipment_list');
        $id_shipment_list_via = $this->input->post('id_shipment_list_via');
        $e_sopir_name = $this->input->post('e_sopir_name');
        $e_nomor_polisi = $this->input->post('e_nomor_polisi');

        $e_remark = $this->input->post('e_remark');
        $v_total = $this->input->post('grand_total_sjp');
        $v_total = (float) str_replace(",", "", $v_total);

        $items = $this->input->post('items');
        $items_ekspedisi = $this->input->post('items_ekspedisi');

        $this->db->trans_begin();
        $this->mmaster->updateheader($id, $this->id_company, $i_bagian, $i_document, $d_document, $id_area, $id_shipment_list, $id_shipment_list_via, $e_sopir_name, $e_nomor_polisi, $e_remark, $v_total);

        // ITEM
        $this->mmaster->delete_item_sjp($id);
        $counter = 1;
        foreach (@$items as $item) {
            $id_document_ref = $item['id_document_ref'];
            $id_bagian_terima = $item['id_bagian_terima'];
            $v_total = $item['v_total'];
            $v_total = (float) str_replace(",", "", $v_total);
            $e_remark = $item['e_remark'];
            $n_item_no = $counter;
            $this->mmaster->insert_item_sjp($id, $id_document_ref, $id_bagian_terima, $v_total, $e_remark, $n_item_no);
            $counter++;
        }

        // ITEM Ekspedisi
        $this->mmaster->delete_item_ekspedisi($id);
        $counter = 1;
        if ($items_ekspedisi) {
            foreach (@$items_ekspedisi as $item) {
                $id_shipment_list_ekspedisi = $item['id_shipment_list_ekspedisi'];
                $e_remark = $item['e_remark'];
                $n_item_no = $counter;
                $this->mmaster->insert_item_ekspedisi($id, $id_shipment_list_ekspedisi, $e_remark, $n_item_no);
                $counter++;
            }
        }

        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $id);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,

            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function view()
    {
        $dfrom       = $this->uri->segment('4');
        $dto         = $this->uri->segment('5');
        $id          = $this->uri->segment('6');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->data_header($id)->row(),
            'datadetail' => $this->mmaster->data_detail($id)->result(),
            'datadetail_ekspedisi' => $this->mmaster->data_detail_ekspedisi($id)->result(),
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

        $dfrom       = $this->uri->segment('4');
        $dto         = $this->uri->segment('5');
        $id          = $this->uri->segment('6');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->data_header($id)->row(),
            'datadetail' => $this->mmaster->data_detail($id)->result(),
            'datadetail_ekspedisi' => $this->mmaster->data_detail_ekspedisi($id)->result(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function changestatus()
    {
        $id         = $this->input->post('id', true);
        $istatus    = $this->input->post('istatus', true);
        $estatus    = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        // if ($istatus == '6') {
        //     $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
        //     if ($this->i_level != $awal->i_level) {
        //         echo json_encode('level');
        //         return;
        //     }
        // }
        $this->db->trans_begin();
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

    public function cetak()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->data_header($id)->row(),
            'datadetail' => $this->mmaster->data_detail($id)->result(),
            'datadetail_ekspedisi' => $this->mmaster->data_detail_ekspedisi($id)->result(),
            'company' => $this->mmaster->get_company()->row()
        );

        $this->Logger->write('Membuka Menu Cetak ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function get_list_area()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->get_list_area($cari);
        foreach (@$data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->e_area,
                'userdata' => $row
            );
        }
        echo json_encode($filter);
    }

    public function get_list_customer()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $id_area = $this->input->get('id_area');
        $data = $this->mmaster->get_list_customer($cari, $id_area);
        foreach (@$data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->e_customer_name,
                'userdata' => $row
            );
        }
        echo json_encode($filter);
    }

    public function get_list_shipment_list()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->get_list_shipment_list($cari);
        foreach (@$data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->e_shipment_list_name,
                'userdata' => $row
            );
        }
        echo json_encode($filter);
    }

    public function get_list_shipment_list_via()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->get_list_shipment_list_via($cari);
        foreach (@$data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->e_shipment_list_via_name,
                'userdata' => $row
            );
        }
        echo json_encode($filter);
    }

    public function get_list_document_ref()
    {
        $filter = [];
        $q = strtoupper($this->input->get('q'));
        $id_area = strtoupper($this->input->get('id_area'));
        if ($id_area != null) {
            $data = $this->mmaster->get_list_document_ref($q, $id_area);
            foreach (@$data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_document . ' [' . date('d-m-Y', strtotime($row->d_document)) . ']',
                    'userdata' => $row
                );
            }
        }
        echo json_encode($filter);
    }

    public function get_list_shipment_list_ekspedisi()
    {
        $filter = [];
        $q = strtoupper($this->input->get('q'));
        $data = $this->mmaster->get_list_shipment_list_ekspedisi($q);
        foreach (@$data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->text_ekspedisi,
                'userdata' => $row
            );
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