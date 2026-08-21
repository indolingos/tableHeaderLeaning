<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '2021001';
    public $I_TYPE_PEMBELIAN = '05';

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
        $this->id_primary = 'id';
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

        $iop = $this->uri->segment('4');
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => $dfrom,
            'dto'       => $dto
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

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

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = $this->input->post('dfrom');
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto');
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        if ($dfrom) {
            $tmp   = explode('-', $dfrom);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $dfrom1 = $year . '-' . $month . '-' . $day;
        }
        if ($dto) {
            $tmp   = explode('-', $dto);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $dto1 = $year . '-' . $month . '-' . $day;
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom1,
            'dto'        => $dto1,
            'dfrom1'     => $dfrom,
            'dto1'       => $dto
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        // $this->load->view($this->global['folder'] . '/vformadd', $data);
        $this->load->view($this->global['folder'] . '/vformadd_header', $data);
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
        echo $this->mmaster->data_referensi($this->global['folder'], $dfrom, $dto);
    }

    public function data_referensi_header()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        echo $this->mmaster->data_referensi_header($this->global['folder'], $dfrom, $dto);
    }

    public function proses1()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        
        $i_supplier = $this->input->post('i_supplier');
        $id_spmb_item = $this->input->post('id_spmb_item');
        $id_spb_item = $this->input->post('id_spb_item');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'i_supplier'     => $i_supplier,
            'dfrom'         => $this->input->post('dfrom'),
            'dto'           => $this->input->post('dto'),
            'datasup'       => $this->mmaster->cek_sup($i_supplier)->row(),
            'data'          => $this->mmaster->get_head($id_spmb_item, $id_spb_item, $i_supplier)->row(),
            'data2'         => $this->mmaster->get_harga1($id_spmb_item, $id_spb_item, $i_supplier)->result(),
            // 'datatotal'     => $this->mmaster->get_total($id_spmb_item, $id_spb_item, $i_supplier)->result(),
            'bagian'        => $this->mmaster->bagian()->result(),            
            'number'        => $this->mmaster->runningnumber(date('ym'), date('Y'))
        );

        $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    public function proses_header()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        
        $i_supplier = $this->input->post('i_supplier');
        $id_spmb_item = $this->input->post('id_spmb_item');
        $id_spb_item = $this->input->post('id_spb_item');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'i_supplier'     => $i_supplier,
            'dfrom'         => $this->input->post('dfrom'),
            'dto'           => $this->input->post('dto'),
            'datasup'       => $this->mmaster->cek_sup($i_supplier)->row(),
            'data'          => $this->mmaster->get_head($id_spmb_item, $id_spb_item, $i_supplier)->row(),
            'data2'         => $this->mmaster->get_harga2($id_spmb_item, $id_spb_item, $i_supplier)->result(),
            // 'datatotal'     => $this->mmaster->get_total($id_spmb_item, $id_spb_item, $i_supplier)->result(),
            'bagian'        => $this->mmaster->bagian()->result(),            
            'number'        => $this->mmaster->runningnumber(date('ym'), date('Y'))
        );

        $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vforminput_header', $data);
    }

    /* proses header tanpa supplier */
    public function proses_header_new()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
                
        $dfrom = $this->input->post('dfrom');
        $dto = $this->input->post('dto');
        $id_spmb = $this->input->post('id_spmb');
        $id_spb = $this->input->post('id_spb');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'id_spb' => $id_spb,
            'id_spmb' => $id_spmb,
            'data' => $this->mmaster->get_head_new($id_spmb, $id_spb)->row(),
            'data2' => $this->mmaster->get_harga2_new($id_spmb, $id_spb),
            'bagian' => $this->mmaster->bagian()->result(),            
            'number' => $this->mmaster->runningnumber(date('ym'), date('Y'))
        );

        $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vforminput_header_new', $data);
    }

    public function importancestatus()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->importancestatus($cari);
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_status_op,
                'text' => $key->e_status_op
            );
        }
        echo json_encode($filter);
    }

    public function get_supplier()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->db->query("SELECT
                DISTINCT 
                b.id,
                b.i_supplier,
                b.e_supplier_name
            FROM
                tr_supplier_materialprice a
            INNER JOIN tr_supplier b ON
                (b.i_supplier = a.i_supplier
                    AND a.id_company = b.id_company)
            WHERE
                a.f_status = 't'
                AND b.f_status = 't'
                AND b.i_supplier ILIKE '%$cari%'
                AND b.e_supplier_name ILIKE '%$cari%'
                AND a.id_company = '$this->id_company'
            ORDER BY
                b.e_supplier_name ASC");
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_supplier,
                'text' => $key->i_supplier . ' - ' . $key->e_supplier_name
            );
        }
        echo json_encode($filter);
    }

    public function getmaterialprice()
    {
        header("Content-Type: application/json", true);
        $i_supplier = $this->input->post('i_supplier', TRUE);
        $i_material = $this->input->post('i_material', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        echo json_encode($this->mmaster->getmaterialprice($i_supplier, $i_material, $d_document)->result_array());
    }

    /*public function paymenttype()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->paymenttype($cari);
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_payment_type,
                'text' => $key->e_payment_type_name
            );
        }
        echo json_encode($filter);
    }*/

    /*public function sup()
    {
        $filter = [];
        $ipp = $this->input->post('ipp');
        $data = $this->mmaster->getsup($ipp);

        foreach ($data->result() as $ikode) {
            $filter[] = array(
                'id'   => $ikode->i_supplier,
                'text' => $ikode->e_supplier_name,
            );
        }
        echo json_encode($filter);
    }*/

    public function getsup()
    {
        $filter = [];

        $id_product = $this->input->post('id_product');
        $query = $this->mmaster->getsup($id_product);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $filter[] = array(
                    'id'   => $row->i_supplier,
                    'text' => "$row->e_supplier_name ($row->i_supplier)" ,
                    'userdata' => $row,
                );
            }
        } 
        echo json_encode($filter);
    }

    public function getsup_new()
    {
        $filter = [];

        $id_spb = $this->input->post('id_spb');
        $id_spmb = $this->input->post('id_spmb');
        $query = $this->mmaster->getsup_new($id_spb, $id_spmb);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $filter[] = array(
                    'id'   => $row->i_supplier,
                    'text' => "$row->e_supplier_name ($row->i_supplier)" ,
                    'userdata' => $row,
                );
            }
        } 
        echo json_encode($filter);
    }

    /*function getop()
    {
        header("Content-Type: application/json", true);
        $dfrom     = $this->input->post('dfrom');
        $dto       = $this->input->post('dto');
        $isupplier = $this->input->post('isupplier');
        $igudang   = $this->input->post('igudang');
        $ipp       = $this->input->post('ipp');
        $query   = $this->mmaster->get_pp_item($dfrom, $dto, $igudang, $isupplier, $ipp);

        $dataa = array(
            'jmlitem' => $query->num_rows(),
            'brgop'   => $this->mmaster->get_pp_item($dfrom, $dto, $igudang, $isupplier, $ipp)->result_array(),
        );
        echo json_encode($dataa);
    }*/

    /*public function supplier()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $filter = [];
            $cari = strtoupper($this->input->get('q'));
            $this->db->select("*");
            $this->db->from("tr_supplier");
            $this->db->like("UPPER(i_supplier)", $cari);
            $this->db->or_like("UPPER(e_supplier_name)", $cari);
            $data = $this->db->get();
            foreach ($data->result() as $icolor) {
                $filter[] = array(
                    'id'   => $icolor->i_supplier,
                    'text' => $icolor->i_supplier . '-' . $icolor->e_supplier_name,
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))));
        }
        echo json_encode($number);
    }

    /*public function ipp()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $filter = [];
            $cari = strtoupper($this->input->get('q'));
            $data = $this->db->query("select * from tm_pp where (i_pp like '%$cari%')");
            foreach ($data->result() as $pp) {
                $filter[] = array(
                    'id'   => $pp->i_pp,
                    'text' => $pp->i_pp,
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }*/

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_bagian = $this->input->post('i_bagian', true);
        $i_supplier = $this->input->post('i_supplier', TRUE);
        $d_document = $this->input->post('d_document');
        $d_document = date('Y-m-d', strtotime($d_document));
        // regenerate iop
        $i_document = $this->mmaster->runningnumber(date('ym', strtotime($d_document)), date('Y', strtotime($d_document)));

        $d_batas_pemenuhan = $this->input->post('d_batas_pemenuhan');
        $d_batas_pemenuhan = date('Y-m-d', strtotime($d_batas_pemenuhan));
        
        $i_status_op = $this->input->post('i_status_op', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $i_type_pajak = $this->input->post('i_type_pajak', TRUE);        
        
        $f_pkp = $this->input->post('f_pkp', TRUE);
        $n_top = $this->input->post('n_top', TRUE);
        $jenis_pembelian = $this->input->post('jenis_pembelian', TRUE);

        /** array */
        $items = $this->input->post('items');

        $this->db->trans_begin();
        $this->mmaster->insert_header(
            $i_bagian, $i_document, $d_document, $d_batas_pemenuhan, $i_supplier, $n_top, $i_type_pajak, $f_pkp, $jenis_pembelian, $i_status_op, $e_remark
        );
        $insert_id = $this->db->insert_id();

        foreach ($items as $item) {
            $id_spmb = '';
            if ((int) $item['id_spmb'] > 0) {
                $id_spmb = $item['id_spmb'];
            }
            $id_spb = '';
            if ((int) $item['id_spb'] > 0) {
                $id_spb = $item['id_spb'];
            }
            $id_product = $item['id_product'];
            $e_remark = $item['e_remark'];
            $i_satuan_code = $item['i_satuan_code'];
            $n_quantity = $item['n_quantity_request_pemenuhan'];
            $v_price = $item['v_price'];
            $v_price = (float) str_replace(",","", $v_price);

            $v_gross = $item['v_gross'];
            $v_gross = (float) str_replace(",","", $v_gross);

            $n_diskon_1 = $item['n_diskon_1'];
            $n_diskon_1 = (float) str_replace(",","", $n_diskon_1);
            $n_diskon_2 = $item['n_diskon_2'];
            $n_diskon_2 = (float) str_replace(",","", $n_diskon_2);
            $n_diskon_3 = $item['n_diskon_3'];
            $n_diskon_3 = (float) str_replace(",","", $n_diskon_3);

            $v_diskon_1 = $item['v_diskon_1'];
            $v_diskon_1 = (float) str_replace(",","", $v_diskon_1);
            $v_diskon_2 = $item['v_diskon_2'];
            $v_diskon_2 = (float) str_replace(",","", $v_diskon_2);
            $v_diskon_3 = $item['v_diskon_3'];
            $v_diskon_3 = (float) str_replace(",","", $v_diskon_3);

            $v_total = $item['v_total'];
            $v_total = (float) str_replace(",","", $v_total);

            $this->mmaster->insert_detail(
                $insert_id, $id_spmb, $id_product, $e_remark, $n_quantity, $n_quantity_sisa=$n_quantity, $i_satuan_code, $v_price, $v_gross,
                $n_diskon_1, $n_diskon_2, $n_diskon_3,
                $v_diskon_1, $v_diskon_2, $v_diskon_3,
                $v_total, $id_spb
            );
        }
        
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_document);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $insert_id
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

        $id = $this->uri->segment(4);
        $d_from = $this->uri->segment(5);
        $d_to = $this->uri->segment(6);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'd_from' => $d_from,
            'd_to' => $d_to,
            'data' => $this->mmaster->cek_data($id)->row(),
            'data2' => $this->mmaster->get_item($id)->result(),
            'bagian' => $this->mmaster->bagian()->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        // $this->load->view($this->global['folder'] . '/vformedit', $data);
        $this->load->view($this->global['folder'] . '/vformedit_new', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id');
        $i_bagian = $this->input->post('i_bagian', true);
        $i_supplier = $this->input->post('i_supplier', TRUE);
        $d_document = $this->input->post('d_document');
        $d_document = date('Y-m-d', strtotime($d_document));        
        $i_document = $this->input->post('i_document');

        $d_batas_pemenuhan = $this->input->post('d_batas_pemenuhan');
        $d_batas_pemenuhan = date('Y-m-d', strtotime($d_batas_pemenuhan));
        
        $i_status_op = $this->input->post('i_status_op', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $i_type_pajak = $this->input->post('i_type_pajak', TRUE);        
        
        $f_pkp = $this->input->post('f_pkp', TRUE);
        $n_top = $this->input->post('n_top', TRUE);
        $jenis_pembelian = $this->input->post('jenis_pembelian', TRUE);

        /** array */
        $items = $this->input->post('items');

        $this->db->trans_begin();        
        $this->mmaster->update_header(
            $id, $i_bagian, $i_document, $d_document, $d_batas_pemenuhan, $i_supplier, $n_top, $i_type_pajak, $f_pkp, $jenis_pembelian, $i_status_op, $e_remark
        );
        $this->mmaster->delete_detail($id);

        foreach ($items as $item) {
            $id_spmb = $item['id_spmb'];
            $id_spb = $item['id_spb'];
            $id_product = $item['id_product'];
            $e_remark = $item['e_remark'];
            $i_satuan_code = $item['i_satuan_code'];
            $n_quantity = $item['n_quantity_request_pemenuhan'];
            $v_price = $item['v_price'];
            $v_price = (float) str_replace(",","", $v_price);

            $v_gross = $item['v_gross'];
            $v_gross = (float) str_replace(",","", $v_gross);

            $n_diskon_1 = $item['n_diskon_1'];
            $n_diskon_1 = (float) str_replace(",","", $n_diskon_1);
            $n_diskon_2 = $item['n_diskon_2'];
            $n_diskon_2 = (float) str_replace(",","", $n_diskon_2);
            $n_diskon_3 = $item['n_diskon_3'];
            $n_diskon_3 = (float) str_replace(",","", $n_diskon_3);

            $v_diskon_1 = $item['v_diskon_1'];
            $v_diskon_1 = (float) str_replace(",","", $v_diskon_1);
            $v_diskon_2 = $item['v_diskon_2'];
            $v_diskon_2 = (float) str_replace(",","", $v_diskon_2);
            $v_diskon_3 = $item['v_diskon_3'];
            $v_diskon_3 = (float) str_replace(",","", $v_diskon_3);

            $v_total = $item['v_netto'];
            $v_total = (float) str_replace(",","", $v_total);

            $this->mmaster->insert_detail(
                $id, $id_spmb, $id_product, $e_remark, $n_quantity, $n_quantity_sisa=$n_quantity, $i_satuan_code, $v_price, $v_gross,
                $n_diskon_1, $n_diskon_2, $n_diskon_3,
                $v_diskon_1, $v_diskon_2, $v_diskon_3,
                $v_total, $id_spb
            );
        }

        $data = array(
            'sukses' => true,
            'kode'   => $i_document,
            'id'     => $id,
        );
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_document);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id,
            );
        }

        $this->load->view('pesan', $data);
    }

    public function editharga()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $iop   = $this->uri->segment(4);
        $idpp  = $this->uri->segment(5);
        $idop  = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->cek_data($idop)->row(),
            'data2'      => $this->mmaster->get_item($idpp, $idop, $idcompany)->result(),
            'datatotal'     => $this->mmaster->get_item_total($idop, $idcompany)->result(),
            'dfrom'      => $this->uri->segment(7),
            'dto'        => $this->uri->segment(8),
            'jenis'      => strtolower($this->uri->segment(9)),
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => $this->mmaster->runningnumber(date('ym'), date('Y'))
        );

        $this->Logger->write('Membuka Menu Edit Harga ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformeditharga', $data);
    }

    public function updateharga()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id             = $this->input->post('id', TRUE);
        $iop            = $this->input->post('iop', TRUE);
        /*$ibagian        = $this->input->post('ibagian', TRUE);
        $isupplier      = $this->input->post('isupplier', TRUE);
        $esuppliername  = $this->input->post('esuppliername', TRUE);
        $ipp            = $this->input->post('ipp', TRUE);
        $dop            = $this->input->post('dop', TRUE);
        if ($dop) {
            $tmp   = explode('-', $dop);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $thbl = $year . $month;
            $dateop = $year . '-' . $month . '-' . $day;
        }
        $ddeliv = $this->input->post('dbp', TRUE);
        if ($ddeliv) {
            $tmp   = explode('-', $ddeliv);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datedeliv = $year . '-' . $month . '-' . $day;
        }
        $istatus = $this->input->post('istatus');
        if ($istatus != '6') {
            $importantstatus = $this->input->post('importantstatus', TRUE);
        } else if ($istatus == '6') {
            $importantstatus = $this->input->post('importantstatusharga', TRUE);
        }
        $eremark        = $this->input->post('eremarkh', TRUE);
        $fppn           = $this->input->post('fppn', TRUE);
        if ($fppn == 't') {
            $itypepajak = 'I';
        } else if ($fppn == 'f') {
            $itypepajak = 'E';
        }
        $ndiskon        = $this->input->post('ndiskon', TRUE);
        $fpkp           = $this->input->post('fpkp', TRUE);
        $ntop           = $this->input->post('ntop', TRUE);*/
        $jml            = $this->input->post('jml', TRUE);

        $this->db->trans_begin();
        /*$this->mmaster->update(
            $id,
            $iop,
            $dateop,
            $ibagian,
            $isupplier,
            $ntop,
            $ndiskon,
            $itypepajak,
            $importantstatus,
            $datedeliv,
            $eremark,
            $fpkp,
            $esuppliername
        );*/

        for ($i = 1; $i <= $jml; $i++) {
            $ipp            = $this->input->post('ipp' . $i, TRUE);
            $idpp           = $this->input->post('idpp' . $i, TRUE);
            $imaterial      = $this->input->post('imaterial' . $i, TRUE);
            $nquantity      = $this->input->post('nquantity' . $i, TRUE);
            $nsisa          = $nquantity;
            $vprice         = str_replace(",", "", $this->input->post('vprice' . $i, TRUE));
            $vpriceppn         = str_replace(",", "", $this->input->post('vpriceppn' . $i, TRUE));
            $remark         = $this->input->post('eremark' . $i, TRUE);

            $vpricedefault = str_replace(",", "", $this->input->post('vpricedefault' . $i, TRUE));
            $minorder      = $this->input->post('minorder' . $i, TRUE);

            if ($imaterial != '' && $vprice > 0) {
                $this->mmaster->updateharga($id, $imaterial, $nquantity, $vprice, $vpricedefault, $minorder, $vpriceppn);
            }
        }
        $data = array(
            'sukses' => true,
            'kode'   => $iop,
            'id'     => $id,
        );
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $iop,
                'id'     => $id,
            );
            $this->Logger->write('Update Data Harga ' . $this->global['title'] . ' Kode : ' . $iop);
        }

        $this->load->view('pesan', $data);
    }

    public function changestatus()
    {
        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level && $this->username != 'superadmin_erp') {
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function changestatusx()
    {

        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $this->db->trans_begin();
        $this->mmaster->changestatusx($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status Harga ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $d_from = $this->uri->segment(5);
        $d_to = $this->uri->segment(6);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'd_from' => $d_from,
            'd_to' => $d_to,
            'data' => $this->mmaster->cek_data($id)->row(),
            'data2' => $this->mmaster->get_item($id)->result(),
            'bagian' => $this->mmaster->bagian()->result()
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove_new', $data);
    }

    public function approvalharga()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $iop   = $this->uri->segment(4);
        $idpp  = $this->uri->segment(5);
        $idop  = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(7),
            'dto'        => $this->uri->segment(8),
            'jenis'      => strtolower($this->uri->segment(9)),
            'data'       => $this->mmaster->cek_data($idop)->row(),
            'data2'      => $this->mmaster->get_item($idpp, $idop, $idcompany)->result(),
            'datatotal'     => $this->mmaster->get_item_total($idop, $idcompany)->result(),
        );

        $this->Logger->write('Membuka Menu Approve 2 ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove2', $data);
    }

    public function view()
    {
        $id = $this->uri->segment(4);
        $d_from = $this->uri->segment(5);
        $d_to = $this->uri->segment(6);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'd_from' => $d_from,
            'd_to' => $d_to,
            'data' => $this->mmaster->cek_data($id)->row(),
            'data2' => $this->mmaster->get_item($id)->result(),
            'bagian' => $this->mmaster->bagian()->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        // $this->load->view($this->global['folder'] . '/vformview', $data);
        $this->load->view($this->global['folder'] . '/vformview_new', $data);
    }

    /*public function delete()
    {
        $data = check_role($this->i_menu, 4);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $iop = $this->input->post('iop', TRUE);

        $this->db->trans_begin();
        $data = $this->mmaster->cancel($iop);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Cancel Order Pembelian ' . $iop);
            echo json_encode($data);
        }
    }*/

    public function cetak()
    {
        $id = $this->uri->segment(4);
        $d_from = $this->uri->segment(5);
        $d_to = $this->uri->segment(6);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'd_from' => $d_from,
            'd_to' => $d_to,
            'data' => $this->mmaster->cek_data($id)->row(),
            'data2' => $this->mmaster->get_item($id)->result(),
            'bagian' => $this->mmaster->bagian()->result(),
            'company' => $this->mmaster->get_company()->row()
        );        

        $this->Logger->write('Cetak ' . $this->global['title'] . ' ID : ' . $id);

        // $this->load->view($this->global['folder'] . '/vformprint', $data);
        /** format cetak seperti OP material */
        // $this->load->view($this->global['folder'] . '/vformprint3', $data);

        /** format Cetak seperti OM */
        $this->load->view($this->global['folder'] . '/vformprint2', $data);
    }

    public function cetaknonharga()
    {
        $iop        = $this->uri->segment(4);
        $idpp       = $this->uri->segment(5);
        $idop       = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'iop'           => $iop,
            'id'            => $idop,
            'data'          => $this->mmaster->cetakop($idop)->result(),
            'data2'         => $this->mmaster->get_item_cetak($idpp, $idop, $idcompany)->result(),
            'cekcetak'      => $this->mmaster->get_cetakid()->row(),
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' No : ' . $iop);

        $this->load->view($this->global['folder'] . '/vformprintnonharga', $data);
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

    public function edit_supplier()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $iop   = $this->uri->segment(4);
        $idpp  = $this->uri->segment(5);
        $idop  = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->cek_data($idop)->row(),
            'data2'      => $this->mmaster->get_item_sisa($idpp, $idop, $idcompany)->result(),
            'datatotal'  => $this->mmaster->get_item_total($idop, $idcompany)->result(),
            'dfrom'      => $this->uri->segment(7),
            'dto'        => $this->uri->segment(8),
            'jenis'      => strtolower($this->uri->segment(9)),
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => $this->mmaster->runningnumber(date('ym'), date('Y'))
        );

        $this->Logger->write('Membuka Menu Edit Harga ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformeditsupplier', $data);
    }

    public function update_supplier()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id             = $this->input->post('id', TRUE);
        $iop            = $this->input->post('iop', TRUE);
        $jml            = $this->input->post('jml', TRUE);

        $this->db->trans_begin();
        $this->mmaster->update_item_pp($id);
        for ($i = 1; $i <= $jml; $i++) {
            $id_op_item     = $this->input->post('id_op_item' . $i, TRUE);
            $ipp            = $this->input->post('ipp' . $i, TRUE);
            $idpp           = $this->input->post('idpp' . $i, TRUE);
            $imaterial      = $this->input->post('imaterial' . $i, TRUE);
            $i_satuan_code  = $this->input->post('i_satuan_code' . $i, TRUE);
            $n_qty_sisa = str_replace(",", "", $this->input->post('n_qty_sisa' . $i, TRUE));
            $n_qty_revisi = str_replace(",", "", $this->input->post('n_qty_revisi' . $i, TRUE));
            $e_note_subtitution = str_replace("'", "", $this->input->post('e_note_subtitution' . $i, TRUE));

            if ($imaterial != '' && $n_qty_revisi > 0) {
                $this->mmaster->update_item_supplier($ipp, $idpp, $id, $imaterial, $n_qty_sisa, $n_qty_revisi, $i_satuan_code, $e_note_subtitution, $id_op_item);
            }
        }
        /* check apakah sum item op > 0 */
        $sum_op = $this->mmaster->check_sum_op_item($id);
        if($sum_op <= 0) {
            $this->mmaster->batal_dokumen_op($id);
        }
        $data = array(
            'sukses' => true,
            'kode'   => $iop,
            'id'     => $id,
        );
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $iop,
                'id'     => $id,
            );
            $this->Logger->write('Update Item Rubah Supplier ' . $this->global['title'] . ' Kode : ' . $iop);
        }

        $this->load->view('pesan', $data);
    }

    public function approve_validation()
    {
        $id = $this->input->post('id');
        
        $data = [];
        $sisa = true;

        $query = $this->mmaster->get_sisa_pp_konversi($id);
        if ($query->num_rows() > 0) {
            $sisa = false;
        }
        $data = array(
            'sisa' => $sisa,
        );
        echo json_encode($data);
    }

    public function get_satuan_konversi()
    {
        $filter = [];

        $i_material = $this->input->post('i_material');
        $id_company = $this->session->id_company;
        $i_supplier = $this->input->post('i_supplier');

        $data = $this->mmaster->get_satuan_konversi($i_material, $id_company);

        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_satuan_code_konversi,
                'text' => $key->e_satuan_name,
                'userdata' => $key,
            );
        }
        echo json_encode($filter);
    }

    public function get_harga_konversi()
    {
        $filter = [];

        $i_material = $this->input->post('i_material');
        $id_company = $this->session->id_company;
        $i_supplier = $this->input->post('i_supplier');
        $i_satuan = $this->input->post('i_satuan');

        $data = $this->mmaster->get_harga_konversi($i_material, $id_company, $i_supplier, $i_satuan);

        if ($data->num_rows() > 0) {
            $filter = $data->row();
        }

        echo json_encode($filter);
    }

    public function get_qty_konversi()
    {
        $i_material = $this->input->post('i_material');
        $id_company = $this->session->id_company;
        $i_satuan = $this->input->post('i_satuan');
        $i_satuan_beli = $this->input->post('i_satuan_beli');
        $n_quantity = $this->input->post('n_quantity');

        $result = $this->mmaster->konversi_nilai_satuan($i_material, $i_satuan, $n_quantity, $i_satuan_beli);

        $params['result'] = $result;

        echo json_encode($params);
    }

    public function get_data_item()
    {
        $response = [
            'status' => false,
            'message' => 'Unknown Error',
            'data' => []
        ] ;

        /** params */
        $id_spb = $this->input->get('id_spb');
        $id_spmb = $this->input->get('id_spmb');
        $i_supplier = $this->input->get('i_supplier');
        $query = $this->mmaster->get_harga2_new($id_spmb, $id_spb, $i_supplier);
        // if ($query->num_rows() >= 1) {
        if ($query) {
            $response['status'] = true;
            $response['message'] = 'Success';
            $response['data'] = $query->result();
        }
        echo json_encode($response);
    }

}
/* End of file Cform.php */
