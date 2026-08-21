<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2093303';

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
        $this->doc_qe = $data[0]['doc_qe'];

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

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'type'          => $this->mmaster->type($this->i_menu),
            'jenis'         => $this->mmaster->jenis(),
            'bagian'        => $this->mmaster->bagian(),
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'number'        => "SJ-" . date('ym') . "-1234",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $thbl = date('ym', strtotime($this->input->post('tgl', TRUE)));
            $tahun = date('Y', strtotime($this->input->post('tgl', TRUE)));
            $i_bagian = $this->input->post('i_bagian', TRUE);
            $id_kategori_jahit = $this->input->post('id_kategori_jahit', TRUE);
            $number = $this->mmaster->runningnumber($thbl, $tahun, $i_bagian, $id_kategori_jahit);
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

    /*----------  DATA PARTNER SESUAI TYPE MAKLOON  ----------*/

    public function partner()
    {
        $filter = [];
        if ($this->input->get('id_type_makloon') != '') {
            $data = $this->mmaster->partner($this->input->get('id_type_makloon'), str_replace("'", "", $this->input->get('q')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->e_name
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
                'text' => "Tipe Makloon Tidak Boleh Kosong!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  DETAIL PARTNER  ----------*/

    public function detailsupplier()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->detailpartner($this->input->post('idsupplier', TRUE))->row());
    }

    /*----------  DATA REFERENSI SESUAI PARTNER  ----------*/

    public function referensi()
    {
        $filter = [];
        if ($this->input->get('idpartner') != '') {
            $data = $this->mmaster->datareferensi(str_replace("'", "", $this->input->get('q')), $this->input->get('idpartner'));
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
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Partner Tidak Boleh Kosong!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  DETAIL ITEM REFERENSI  ----------*/

    public function detailreferensi()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'data'   => $this->mmaster->ref($this->input->post('id', TRUE))->row(),
            'detail' => $this->mmaster->detailreferensi($this->input->post('id', TRUE), $this->input->post('tgl', TRUE))->result_array(),
        );
        echo json_encode($query);
    }


    /*----------  DATA REFERENSI SESUAI PARTNER  ----------*/

    public function product_wip()
    {
        $filter = [];
        $data = $this->mmaster->product_wip(str_replace("'", "", $this->input->get('q')), $this->input->get('dfrom'), $this->input->get('dto'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => "[$key->i_product_wip] - $key->e_product_wipname $key->e_color_name $key->e_size_remark"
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


    /*----------  DATA REFERENSI SESUAI PARTNER  ----------*/

    public function product_material()
    {
        $filter = [];
        $data = $this->mmaster->product_material(str_replace("'", "", $this->input->get('q')), $this->input->get('dfrom'), $this->input->get('dto'), $this->input->get('id_wip'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => '[' . $key->i_material . '] - ' . $key->e_material_name . ' - ' . $key->e_satuan_name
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


    /*----------  DATA REFERENSI SESUAI PARTNER  ----------*/

    public function product()
    {
        $filter = [];
        $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')), $this->input->get('dfrom'), $this->input->get('dto'), $this->input->get('idtype'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => '[' . $key->i_material . '] - ' . $key->e_material_name . ' - ' . $key->e_satuan_name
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

    /*----------  DETAIL ITEM REFERENSI  ----------*/

    public function detail_product()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'detail' => $this->mmaster->detail_product($this->input->post('id_material', TRUE), $this->input->post('dfrom', TRUE), $this->input->post('dto', TRUE))->result_array(),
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

        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);      
        $d_document = date('Y-m-d', strtotime($d_document));
        $id_kategori_jahit =  $this->input->post('id_kategori_jahit', TRUE);
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $id_type_makloon = $this->input->post('id_type_makloon', TRUE);
        $id_supplier = $this->input->post('id_supplier', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $items = $this->input->post('items', TRUE);

        $this->db->trans_begin();

        $this->mmaster->insert_header($this->id_company, $i_bagian, $i_document, $d_document, $d_estimate=null, $i_bagian_receive=null, $id_type_makloon, $id_supplier, $e_remark, $id_kategori_jahit);
        $insert_id = $this->db->insert_id();

        foreach ($items as $item) {
            $id_material_out = $item['id_material_out'];
            $n_quantity_out = $item['n_quantity_out'];
            $n_quantity_out = str_replace(',', '', $n_quantity_out);
            $n_quantity_out_roll = $item['n_quantity_out_roll'];
            $n_quantity_out_roll = str_replace(',', '', $n_quantity_out_roll);
            
            $i_satuan_code_out = $item['i_satuan_code_out'];
            $id_material_in = $item['id_material_in'];
            
            $n_quantity_in = $item['n_quantity_in'];
            $n_quantity_in = str_replace(',', '', $n_quantity_in);
            $n_quantity_in_roll = $item['n_quantity_in_roll'];
            $n_quantity_in_roll = str_replace(',', '', $n_quantity_in_roll);

            $i_satuan_code_in = $item['i_satuan_code_in'];
            $e_remark = $item['e_remark'];

            $this->mmaster->insert_detail($insert_id, $id_material_out, $n_quantity_out, $i_satuan_code_out, $id_material_in, $n_quantity_in, $i_satuan_code_in, $v_unit_price=null, $e_remark, $n_quantity_out_roll, $n_quantity_in_roll);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'kode'   => $i_document,
                'sukses' => false,
                'id'     => $insert_id,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $insert_id
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $insert_id . ', Kode : ' . $i_document);
        }

        echo json_encode($data);
        // $this->load->view('pesan2', $data);
    }

    /*----------  MEMBUKA FORM EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder' => $this->global['folder'],
            'title' => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'number' => "SJ-" . date('ym') . "-1234",
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'jenis' => $this->mmaster->jenis(),
            'type' => $this->mmaster->type($this->i_menu),
            'bagian' => $this->mmaster->bagian(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'detail' => $this->mmaster->dataedit_detail($this->uri->segment(4))->result(),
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

        $id = $this->input->post('id', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);      
        $d_document = date('Y-m-d', strtotime($d_document));
        $id_kategori_jahit =  $this->input->post('id_kategori_jahit', TRUE);
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $id_type_makloon = $this->input->post('id_type_makloon', TRUE);
        $id_supplier = $this->input->post('id_supplier', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $items = $this->input->post('items', TRUE);

        $this->db->trans_begin();

        $this->mmaster->update_header($id, $this->id_company, $i_bagian, $i_document, $d_document, $d_estimate=null, $i_bagian_receive=null, $id_type_makloon, $id_supplier, $e_remark, $id_kategori_jahit);
        
        $this->mmaster->delete_detail($id);

        foreach ($items as $item) {
            $id_material_out = $item['id_material_out'];
            $n_quantity_out = $item['n_quantity_out'];
            $n_quantity_out = str_replace(',', '', $n_quantity_out);
            $n_quantity_out_roll = $item['n_quantity_out_roll'];
            $n_quantity_out_roll = str_replace(',', '', $n_quantity_out_roll);

            $i_satuan_code_out = $item['i_satuan_code_out'];
            $id_material_in = $item['id_material_in'];
            $n_quantity_in = $item['n_quantity_in'];
            $n_quantity_in = str_replace(',', '', $n_quantity_in);
            $n_quantity_in_roll = $item['n_quantity_in_roll'];
            $n_quantity_in_roll = str_replace(',', '', $n_quantity_in_roll);

            $i_satuan_code_in = $item['i_satuan_code_in'];
            $e_remark = $item['e_remark'];

            $this->mmaster->insert_detail($id, $id_material_out, $n_quantity_out, $i_satuan_code_out, $id_material_in, $n_quantity_in, $i_satuan_code_in, $v_unit_price=null, $e_remark, $n_quantity_out_roll, $n_quantity_in_roll);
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

        echo json_encode($data);
        // $this->load->view('pesan2', $data);
    }

    /*----------  MEMBUKA MENU FORM VIEW  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder' => $this->global['folder'],
            'title' => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian(),
            'jenis' => $this->mmaster->jenis(),
            'type' => $this->mmaster->type($this->i_menu),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'detail' => $this->mmaster->dataedit_detail($this->uri->segment(4))->result(),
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
            'folder' => $this->global['folder'],
            'title' => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian(),
            'jenis' => $this->mmaster->jenis(),
            'type' => $this->mmaster->type($this->i_menu),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'detail' => $this->mmaster->dataedit_detail($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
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

    public function get_list_material_grey_garment()
    {
        $filter = [];
        $q = $this->input->get('q');
        $q = str_replace("'", "", $q);
        $q = trim($q);
        $in_out_type = 'in';
        if ($this->input->get('inOutType') != null) {
            $in_out_type = $this->input->get('inOutType');
        }
        $id_material_keluar = null;
        if ($this->input->get('idMaterialOut') != null) {
            $id_material_keluar = $this->input->get('idMaterialOut');
        }
        
        $data = $this->mmaster->get_list_material_grey_garment($q, $in_out_type, $id_material_keluar);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {

                $filter[] = array(
                    'id'   => $key->id,
                    'text' => '[' . $key->i_material . '] - ' . $key->e_material_name . ' - ' . $key->e_satuan_name,
                    'userdata'  => $key,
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
        $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);

        $data = [            
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $_data,
            'company' => $this->mmaster->session_company()->row(),
            'datadetail' => $this->mmaster->dataeditdetailkeluarmasuk($id)->result(),
            'no_urut' => $no_urut,
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function generate_nomor_urut_cetak($i_document=null, $i_bagian=null)
    {
        $array = explode('-', $i_document);
        $_urutan = $array[2];
        
        $_ym = $array[1];
        $ym = str_split($_ym, 2);
        $y = $ym[0];
        $m = $ym[1];

        $kode_lokasi = null;
        $query = $this->mmaster->get_kode_lokasi_bagian($i_bagian);
        if ($query->row() != null) {
            $kode_lokasi = $query->row()->e_kode_lokasi;
        }

        $bulan = angkaRomawi($m);
        
        return "$_urutan-$kode_lokasi-$bulan-$y"; 
        // return $text;
    }

    public function get_stock()
    {
        $response = [
            'data' => [],
            'message' => 'unknown error',
            'status' => false
        ];

        $i_bagian = $this->input->post('i_bagian');
        $d_document = $this->input->post('d_document');
        $id_material = $this->input->post('id_material');
        
        $query = $this->mmaster->get_stock($id_material, $d_document, $i_bagian);
        if ($query->num_rows() >= 1) {
            $response['data'] = $query->row();
            $response['message'] = 'success';
            $response['status'] = true;
        }

        echo json_encode($response);
    }

}

/* End of file Cform.php */