<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2050228';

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
        $this->global['title'] = $data[0]['e_menu'];
        $this->doc_qe = $data[0]['doc_qe'];

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    /*----------  INDEX  ----------*/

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

    /*---------- LIST DATA INDEX (DATATABLE)  ----------*/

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

    /*----------  LIST DATA PROSES  ----------*/

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'bagian'     => $this->mmaster->bagian(),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        $date = $this->input->post('tgl', TRUE);
        if ($date != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($date)), $this->input->post('i_bagian', TRUE));
        }
        echo json_encode($number);
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_document_reff = $this->input->post('i_referensi', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);

        $jml = $this->input->post('jml', TRUE);

        /* override nomor dokumen */
        $i_document = $this->mmaster->runningnumber(date('ym', strtotime($d_document)), $this->input->post('i_bagian', TRUE));

        $id = $this->mmaster->runningid();

        if ($i_document && $d_document && $i_bagian && $i_document_reff && $jml > 0) {

            $this->db->trans_begin();

            /** INSERT HEADER */
            $this->mmaster->simpan($id, $i_document, $d_document, $i_bagian, $i_document_reff, $e_remark);

            /** INSERT ITEM */
            for ($i = 0; $i < $jml; $i++) {
                
                $id_cutting_retur_item = $this->input->post('id_cutting_retur_item' . $i, TRUE);
                $id_product_wip = $this->input->post('id_product_wip' . $i, TRUE);
                $id_material = $this->input->post('id_material' . $i, TRUE);
                $n_quantity_retur = str_replace(",","",$this->input->post('n_quantity_retur' . $i, TRUE));
                $n_quantity_gelar_retur = str_replace(",","",$this->input->post('n_quantity_gelar_retur' . $i, TRUE));
                $n_quantity_terima = str_replace(",","",$this->input->post('n_quantity_terima' . $i, TRUE));
                $n_quantity_gelar_terima = str_replace(",","",$this->input->post('n_quantity_gelar_terima' . $i, TRUE));
                $n_quantity_product = str_replace(",","",$this->input->post('n_quantity_product' . $i, TRUE));
                $v_gelar = str_replace(",","",$this->input->post('v_gelar' . $i, TRUE));
                $v_set = str_replace(",","",$this->input->post('v_set' . $i, TRUE));
                $e_remark_item = $this->input->post('e_remark_item' . $i, TRUE);

                if ($id_material && $id_product_wip && $n_quantity_terima > 0) {
                    $this->mmaster->simpandetail($id, $id_cutting_retur_item, $id_product_wip, $id_material, $n_quantity_retur, $n_quantity_gelar_retur, $n_quantity_terima, $n_quantity_gelar_terima, $n_quantity_product, $v_gelar, $v_set, $e_remark_item);
                }

            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $i_document,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $i_document);
            }
        } else {
            $data = array(
                'kode'      => $i_document,
                'sukses'    => false,
                'id'        => $id,
            );
        }
        echo json_encode($data);
    }

    /*----------  MEMBUKA FORM EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->dataeditheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4)),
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
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $e_remark   = $this->input->post('e_remark', TRUE);

        $jml = $this->input->post('jml', TRUE);

        if ($id && $jml > 0) {

            $this->db->trans_begin();

            $this->mmaster->update($id, $d_document, $e_remark);

            for ($i = 0; $i < $jml; $i++) {

                $id_cutting_retur_item = $this->input->post('id_cutting_retur_item' . $i, TRUE);
                $n_quantity_terima = str_replace(",","",$this->input->post('n_quantity_terima' . $i, TRUE));
                $n_quantity_gelar_terima = str_replace(",","",$this->input->post('n_quantity_gelar_terima' . $i, TRUE));
                $e_remark_item = $this->input->post('e_remark_item' . $i, TRUE);

                if ($id_cutting_retur_item && $n_quantity_terima && $n_quantity_gelar_terima) {
                    $this->mmaster->updatedetail($id_cutting_retur_item, $n_quantity_terima, $n_quantity_gelar_terima, $e_remark_item);
                }
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $i_document,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $i_document);
            }
        } else {
            $data = array(
                'kode'      => $i_document,
                'sukses'    => false,
                'id'        => $id,
            );
        }

        echo json_encode($data);
    }

    /*----------  MEMBUKA MENU FORM VIEW  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->dataeditheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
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
            'data'       => $this->mmaster->dataeditheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {

        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $this->db->trans_begin();
        if ($istatus) {
            $this->mmaster->changestatus($id, $istatus);
            
        } else {
            $this->db->trans_rollback();
            echo json_encode(false);
            die;

        } 
        
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode(true);
        }
    }

    /*----------  DATA REFERENSI  ----------*/

    public function referensi_pengirim()
    {
        $filter = [];
        $data   = $this->mmaster->referensi_pengirim(
            str_replace("'", "", $this->input->get('q'))
        );

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->i_bagian,
                    'text' => $key->e_bagian_name,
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

    public function data_referensi()
    {
        $filter = [];
        $data = $this->mmaster->data_referensi(str_replace("'", "", $this->input->get('q')), $this->input->get('i_bagian'), $this->input->get('i_pengirim'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->i_document
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data."
            );
        }
        echo json_encode($filter);
    }

    public function detail_referensi()
    {
        header("Content-Type: application/json", true);
        
        $query  = array(
            'detail' => $this->mmaster->detail_referensi($this->input->post('id', TRUE))->result_array()
        );
        echo json_encode($query);
    }

}

/* End of file Cform.php */