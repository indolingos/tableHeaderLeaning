<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2040126';

    protected $is_superadmin = false;
    
    public $I_TYPE_AP = '15';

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

        if ($this->username = 'superadmin_erp') {
            $this->is_superadmin = true;
        }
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
        $search_product = $this->input->post('search_product', TRUE);
        if ($search_product == '') {
            $search_product = $this->uri->segment('6') ?? '';
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'search_product' => $search_product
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
        $search_product = $this->input->post('search_product', TRUE);
        if ($search_product == '') {
            $search_product = $this->uri->segment(6);
        }

        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto, $search_product);
    }

    public function awal()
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
        $search_product = $this->input->post('search_product', TRUE);
        if ($search_product == '') {
            $search_product = $this->uri->segment(6);
        }
        
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('Y-m-d', strtotime($dfrom)),
            'dto'       => date('Y-m-d', strtotime($dto)),
            'search_product' => $search_product
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    function data_referensi()
    {
        $id = $this->input->get('id');
        $id_btb = $this->input->get('id_btb');
        if ($id != null && $id_btb != null) {
            echo $this->mmaster->data_referensi_edit($id, $id_btb);
            return;
        }

        echo $this->mmaster->data_referensi();
    }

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
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    public function awaltransfer()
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
            'title_list' => 'List Faktur Supplier',
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu List Faktur Supplier di ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmaintransfer', $data);
    }

    function awalnexttransfer()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }

        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        echo $this->mmaster->awalnexttransfer($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function supplier()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->bacasupplier($cari);
        foreach ($data->result() as  $ikode) {
            $filter[] = array(
                'id'   => $ikode->i_supplier,
                'text' => $ikode->i_supplier . '-' . $ikode->e_supplier_name,
            );
        }
        echo json_encode($filter);
    }

    public function getiop()
    {
        $cari       = strtoupper($this->input->get('q'));
        $isupplier  = $this->input->post('isupplier');
        $query      = $this->mmaster->getiop($isupplier, $cari);
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->id_op . " >" . $row->i_op . "</option>";
            }
            $kop  = "<option value=\"IOP\"> -- Pilih Order Pembelian -- " . $c . "</option>";
            echo json_encode(array(
                'kop'   => $kop
            ));
        } else {
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function getibtb()
    {
        $cari       = strtoupper($this->input->get('q'));
        $id         = $this->input->post('id');
        $isupplier  = $this->input->post('isupplier');
        $iop        = $this->input->post('iop');

        $query = $this->mmaster->getibtb($id, $isupplier, $iop, $cari);
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->id . " >" . $row->i_btb . "</option>";
            }
            $kop  = "<option value=\"IBTB\"> -- Semua Bukti Terima Barang -- " . $c . "</option>";
            echo json_encode(array(
                'kop'   => $kop
            ));
        } else {
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function btb()
    {
        $query = $this->mmaster->btb();
        if ($query->num_rows() > 0) {
            $c  = "";
            $ibtb = $query->result();
            foreach ($ibtb as $row) {
                $c .= "<option value=" . $row->id . " >" . $row->i_btb . "</option>";
            }
            $kop  = "<option value=\"all\">Semua Nomor Bukti Terima Barang" . $c . "</option>";
            $kop = $c;
            echo json_encode(array(
                'kop'   => $kop
            ));
        } else {
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function getidoksup()
    {
        $cari       = strtoupper($this->input->get('q'));
        $isupplier  = $this->input->post('isupplier');
        $iop        = $this->input->post('iop');
        $ibtb       = $this->input->post('ibtb');
        $query      = $this->mmaster->getidoksup($isupplier, $iop, $ibtb, $cari);
        if ($query->num_rows() > 0) {
            $c  = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->i_sj_supplier . " >" . $row->i_sj_supplier . "</option>";
            }
            $kop  = "<option value=\"ISJ\"> -- Semua No Dok Supplier -- " . $c . "</option>";
            echo json_encode(array(
                'kop'   => $kop
            ));
        } else {
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    function getipayment()
    {
        header("Content-Type: application/json", true);
        $isupplier = $this->input->post('isupplier');
        $this->db->select("a.i_jenis_pembelian, case a.i_jenis_pembelian when '0' then 'Cash' when '1' then 'Kredit' end as epayment
                    from duta_prod.tr_supplier a
                    where i_supplier='$isupplier'");
        $data = $this->db->get();
        echo json_encode($data->result_array());
    }

    public function proses()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $isupplier      = $this->input->post('isupplier', TRUE);
        $iop            = $this->input->post('id', TRUE);
        $ibtb           = $this->input->post('ibtb', TRUE);
        $isj            = $this->input->post('isj', TRUE);
        //var_dump($iop);
        //var_dump($ibtb);
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'datasup'    => $this->mmaster->cek_sup($isupplier)->row(),
            'data'       => $this->mmaster->get_btbitem($isupplier)->row(),
            'data1'      => $this->mmaster->get_item2($isupplier, $iop, $ibtb)->result(),
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => 'FP-'.date('Ym').'-123456(optional)',
        );
        $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    public function number(){
        $number = "";
        if ($this->input->post('d_document', TRUE) != '') {
            $thbl = date('ym', strtotime($this->input->post('d_document')));
            $tahun = date('Y', strtotime($this->input->post('d_document')));
            $i_bagian = $this->input->post('i_bagian');
            $number = $this->mmaster->runningnumber($thbl, $tahun, $i_bagian);
        }
        echo json_encode($number);
    }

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

        $id_company = $this->id_company;
        $i_bagian = $this->input->post('i_bagian');
        // $i_document = $this->input->post('i_document');
        $d_document = $this->input->post('d_document');
        $d_document = date('Y-m-d', strtotime($d_document));

        $d_nota_supplier = $this->input->post('d_nota_supplier');
        $d_nota_supplier = date('Y-m-d', strtotime($d_nota_supplier));

        $id_supplier = $this->input->post('id_supplier');
        $i_nota_supplier = $this->input->post('i_nota_supplier');
        $n_top = $this->input->post('n_top');
        $i_pajak = $this->input->post('i_pajak');
        $d_pajak = $this->input->post('d_pajak');
        if (strval($d_pajak) == '') {
            $d_pajak = null;
        } else {
            $d_pajak = date('Y-m-d', strtotime($d_pajak));
        }

        $d_jatuh_tempo = $this->input->post('d_jatuh_tempo');
        $d_jatuh_tempo = date('Y-m-d', strtotime($d_jatuh_tempo));

        $e_remark = $this->input->post('e_remark');

        /* generate ulang nomor dokumen */
        $thbl = date('ym', strtotime($d_document));
        $tahun = date('Y', strtotime($d_document));
        $i_document = $this->mmaster->runningnumber($thbl, $tahun, $i_bagian);

        $v_total = $this->input->post('v_grand_total_bruto');
        $v_total = (float) str_replace(",", "", $v_total);

        $v_diskon = $this->input->post('v_grand_total_diskon');
        $v_diskon = (float) str_replace(",", "", $v_diskon);

        $v_dpp = $this->input->post('v_grand_total_dpp');
        $v_dpp = (float) str_replace(",", "", $v_dpp);

        $v_dpp_lain = $this->input->post('v_grand_total_dpp_lain');
        $v_dpp_lain = (float) str_replace(",", "", $v_dpp_lain);

        $v_ppn = $this->input->post('v_grand_total_ppn');
        $v_ppn = (float) str_replace(",", "", $v_ppn);

        $v_netto = $this->input->post('v_grand_total_netto');
        $v_netto = (float) str_replace(",", "", $v_netto);

        $n_ppn_op = $this->input->post('ppn_op');

        $items = $this->input->post('items');        

        $this->db->trans_begin();
        $this->mmaster->insert_header(
            $id_company, $i_bagian, $i_document, $d_document, $i_nota_supplier, $i_pajak, $d_pajak, $d_jatuh_tempo, $id_supplier, $n_top, $e_remark,
            $v_total, $v_diskon, $v_dpp, $v_dpp_lain, $v_ppn, $v_netto,
            $n_ppn_op, $d_nota_supplier
        );
        $insert_id = $this->db->insert_id();
        
        foreach ($items as $item) {
            $id_btb = $item['id_btb'];
            $id_op_distributor = $item['id_op_distributor'];
            $f_pkp = $item['f_pkp'];
            $id_product = $item['id_product'];
            $n_quantity = (int) $item['n_quantity'];
            $v_price = (float) str_replace(",", "", $item['v_price']);

            /** default v_price manual adal v_price */
            // $v_price_manual = (float) str_replace(",", "", $item['v_price_manual']);
            $v_price_manual = $v_price;

            $v_total = (float) str_replace(",", "", $item['v_total']);
            $n_diskon_1 = (float) str_replace(",", "", $item['n_diskon_1']);
            $v_diskon_1 = (float) str_replace(",", "", $item['v_diskon_1']);
            $n_diskon_2 = (float) str_replace(",", "", $item['n_diskon_2']);
            $v_diskon_2 = (float) str_replace(",", "", $item['v_diskon_2']);
            $n_diskon_3 = (float) str_replace(",", "", $item['n_diskon_3']);
            $v_diskon_3 = (float) str_replace(",", "", $item['v_diskon_3']);
            $v_total_diskon = (float) str_replace(",", "", $item['v_diskon_total']);
            $v_dpp = (float) str_replace(",", "", $item['v_dpp']);
            $v_dpp_lain = (float) str_replace(",", "", $item['r_dpp_lain']);
            $v_ppn = (float) str_replace(",", "", $item['v_ppn']);
            $v_netto = (float) str_replace(",", "", $item['v_netto']);

            $this->mmaster->insert_detail($insert_id, $id_btb, $id_op_distributor, $f_pkp, $id_product, $n_quantity, 
                $v_price, $v_price_manual, $v_total, $n_diskon_1, $v_diskon_1, $n_diskon_2, $v_diskon_2, $n_diskon_3, $v_diskon_3, $v_total_diskon, $v_dpp, $v_dpp_lain, $v_ppn, $v_netto
            );
        }
                
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,

            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_document);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $insert_id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function send()
    {
        header("Content-Type: application/json", true);
        $kode = $this->input->post('kode');
        $this->mmaster->send($kode);
    }

    public function changestatus()
    {

        /* $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        } */

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level && !$this->is_superadmin) {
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

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');
        $dfrom = $this->uri->segment('5');
        $dto = $this->uri->segment('6');
        $search_product = $this->uri->segment('7');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'id' => $id,
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->get_data_header($id)->row(),
            'detail' => $this->mmaster->get_data_item($id)->result(),
            'search_product' => $search_product,
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit2', $data);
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
        $id_supplier = $this->input->post('id_supplier');
        $i_nota_supplier = $this->input->post('i_nota_supplier');
        $d_nota_supplier = $this->input->post('d_nota_supplier');
        $d_nota_supplier = date('Y-m-d', strtotime($d_nota_supplier));
        $n_top = $this->input->post('n_top');
        $i_pajak = $this->input->post('i_pajak');
        $d_pajak = $this->input->post('d_pajak');
        if (strval($d_pajak) == '') {
            $d_pajak = null;
        } else {
            $d_pajak = date('Y-m-d', strtotime($d_pajak));
        }

        $d_jatuh_tempo = $this->input->post('d_jatuh_tempo');
        $d_jatuh_tempo = date('Y-m-d', strtotime($d_jatuh_tempo));

        $e_remark = $this->input->post('e_remark');

        $v_total = $this->input->post('v_grand_total_bruto');
        $v_total = (float) str_replace(",", "", $v_total);

        $v_diskon = $this->input->post('v_grand_total_diskon');
        $v_diskon = (float) str_replace(",", "", $v_diskon);

        $v_dpp = $this->input->post('v_grand_total_dpp');
        $v_dpp = (float) str_replace(",", "", $v_dpp);

        $v_dpp_lain = $this->input->post('v_grand_total_dpp_lain');
        $v_dpp_lain = (float) str_replace(",", "", $v_dpp_lain);

        $v_ppn = $this->input->post('v_grand_total_ppn');
        $v_ppn = (float) str_replace(",", "", $v_ppn);

        $v_netto = $this->input->post('v_grand_total_netto');
        $v_netto = (float) str_replace(",", "", $v_netto);

        $n_ppn_op = $this->input->post('ppn_op');

        $items = $this->input->post('items');   

        $this->db->trans_begin();
        $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $id);
        $this->mmaster->update_header(
            $id,
            $this->id_company, $i_bagian, $i_document, $d_document, $i_nota_supplier, $i_pajak, $d_pajak, $d_jatuh_tempo, $id_supplier, $n_top, $e_remark,
            $v_total, $v_diskon, $v_dpp, $v_dpp_lain, $v_ppn, $v_netto,
            $n_ppn_op, $d_nota_supplier
        );

        $this->mmaster->delete_item($id);

        foreach ($items as $item) {
            $id_btb = $item['id_btb'];
            
            $f_pkp = $item['f_pkp'];
            $id_product = $item['id_product'];
            $n_quantity = (int) $item['n_quantity'];
            $v_price = (float) str_replace(",", "", $item['v_price']);

            /** default v_price manual adal v_price */
            // $v_price_manual = (float) str_replace(",", "", $item['v_price_manual']);
            $v_price_manual = $v_price;

            $v_total = (float) str_replace(",", "", $item['v_total']);
            $n_diskon_1 = (float) str_replace(",", "", $item['n_diskon_1']);
            $v_diskon_1 = (float) str_replace(",", "", $item['v_diskon_1']);
            $n_diskon_2 = (float) str_replace(",", "", $item['n_diskon_2']);
            $v_diskon_2 = (float) str_replace(",", "", $item['v_diskon_2']);
            $n_diskon_3 = (float) str_replace(",", "", $item['n_diskon_3']);
            $v_diskon_3 = (float) str_replace(",", "", $item['v_diskon_3']);
            $v_total_diskon = (float) str_replace(",", "", $item['v_diskon_total']);
            $v_dpp = (float) str_replace(",", "", $item['v_dpp']);
            $v_dpp_lain = (float) str_replace(",", "", $item['r_dpp_lain']);
            $v_ppn = (float) str_replace(",", "", $item['v_ppn']);
            $v_netto = (float) str_replace(",", "", $item['v_netto']);

            $this->mmaster->insert_detail($id, $id_btb, $id_op_distributor=null, $f_pkp, $id_product, $n_quantity, 
                $v_price, $v_price_manual, $v_total, $n_diskon_1, $v_diskon_1, $n_diskon_2, $v_diskon_2, $n_diskon_3, $v_diskon_3, $v_total_diskon, $v_dpp, $v_dpp_lain, $v_ppn, $v_netto
            );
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
                'kode' => $i_document,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function sendd()
    {
        header("Content-Type: application/json", true);
        $inota = $this->input->post('inota');
        $this->mmaster->sendd($inota);
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');
        $dfrom = $this->uri->segment('5');
        $dto = $this->uri->segment('6');
        $search_product = $this->uri->segment('7');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'id' => $id,
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->get_data_header($id)->row(),
            'detail' => $this->mmaster->get_data_item($id)->result(),
            'search_product' => $search_product
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview2', $data);
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');
        $dfrom = $this->uri->segment('5');
        $dto = $this->uri->segment('6');
        $search_product = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->get_data_header($id)->row(),
            'detail' => $this->mmaster->get_data_item($id)->result(),
            'search_product' => $search_product
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove2', $data);
    }

    public function delete()
    {
        $data = check_role($this->i_menu, 4);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $inota        = $this->input->post('inota', TRUE);

        $this->db->trans_begin();
        $data = $this->mmaster->cancel($inota);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Cancel Faktur Pembelian ' . $inota);
            echo json_encode($data);
        }
    }


    public function proses2()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        
        $arr_i_supplier = array();
        $arr_id_btb = array();
        if ($this->input->post('jml', true) > 0) {
            for ($i = 1; $i <= $this->input->post('jml', true); $i++) {
                $check = $this->input->post('chk' . $i, true);
                $id_op_distributor = $this->input->post('id_op_distributor' . $i, true);
                $id = $this->input->post('id' . $i, true);
                $i_supplier   = $this->input->post('i_supplier' . $i, true);
                if ($check == 'on') {                    
                    array_push($arr_i_supplier, $i_supplier);
                    array_push($arr_id_btb, $id);
                }
            }
        }

        $u_i_supplier = array_unique($arr_i_supplier);
        $u_id_btb = array_unique($arr_id_btb);

        $i_supplier = join("','", $u_i_supplier);
        $id_btb = join(",", $u_id_btb);

        if (count($u_i_supplier) == 1) {
            $d_document_ref = $this->input->post('d_document_ref');
            if ($d_document_ref != null) {
                $d_document_ref = formatYmd($d_document_ref);
            }

            $data = array(
                'folder' => $this->global['folder'],
                'title' => "Tambah " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'datasup' => $this->mmaster->cek_sup($i_supplier)->row(),
                'data' => $this->mmaster->get_data_ref($i_supplier, $id_btb)->row(),
                'detail' => $this->mmaster->get_item2($i_supplier, $id_btb)->result(),
                'ppnop' => $this->mmaster->get_ppn_op($id_btb)->row(),
                'dfrom' => $this->input->post('dfrom', true),
                'dto' => $this->input->post('dto', true),
                'bagian' => $this->mmaster->bagian()->result(),
                'number' => 'FP-'.date('Ym').'-123456(optional)',
                'd_document_ref' => $d_document_ref
            );            
            $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vforminput2', $data);
        } else {
            $data = array(
                'sukses' => false,
                'kode' => "Supplier Tidak Boleh Beda"
            );
            $this->load->view('pesan2', $data);
        }
    }

    public function proses2transfer()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idbtb = decrypt_url($this->uri->segment(4));
        $isupplier = $this->uri->segment(5);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'datasup'    => $this->mmaster->cek_sup($isupplier)->row(),
            'data'       => $this->mmaster->get_btbitem_transfer($isupplier, $idbtb)->row(),
            'data1'      => $this->mmaster->get_item2_transfer($isupplier, $idbtb)->result(),
            'ppnop'      => $this->mmaster->get_ppn_op($idbtb)->row(),
            'dfrom'      => $this->input->post('dfrom', true),
            'dto'        => $this->input->post('dto', true),
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => 'FP-'.date('Ym').'-123456(optional)',
        );            
        $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vforminput2transfer', $data);
    }

    public function editpajak()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');
        $dfrom = $this->uri->segment('5');
        $dto = $this->uri->segment('6');
        $search_product = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit PAJAK " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->get_data_header($id)->row(),
            'detail' => $this->mmaster->get_data_item($id)->result(),
            'search_product' => $search_product,
        );

        $this->Logger->write('Membuka Menu Edit Pajak ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformeditpajak2', $data);
    }

    public function update_pajak()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $i_pajak = $this->input->post('i_pajak', TRUE);
        $d_pajak = $this->input->post('d_pajak', TRUE);
        $d_pajak = date('Y-m-d', strtotime($d_pajak));

        $this->db->trans_begin();
        $this->mmaster->update_pajak($id, $i_pajak, $d_pajak);
        $this->Logger->write('Update Data Faktur Pajak ' . $this->global['title'] . ' Kode : ' . $id);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'  => false,

            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_pajak,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function get_list_harga()
    {
        $filter = [];
        $i_supplier = $this->input->get('i_supplier');
        $i_material = $this->input->get('i_material');
        $i_satuan = $this->input->get('i_satuan');
        $query = $this->mmaster->get_list_harga($this->id_company, $i_supplier, $i_material, $i_satuan);
        if ($query->num_rows() >= 1) {
            foreach ($query->result() as  $row) {
                $filter[] = array(
                    'id'   => $row->v_price,
                    'text' => number_format($row->v_price, 4),
                );
            }
        }
        echo json_encode($filter);
    }

    public function get_data_item()
    {
        $response = [
            'data' => [],
            'message' => 'Unknown Error',
            'status' => false
        ];

        /** format joined string contoh: "16,17" */
        $i_supplier = $this->input->post('i_supplier');
        $id_btb = $this->input->post('id_btb');
        $query = $this->mmaster->get_item2($i_supplier, $id_btb);
        if ($query->num_rows() >= 1) {
            $response['data'] = $query->result();
            $response['message'] = 'Success';
            $response['status'] = true;

        }
        echo json_encode($response);
    }

}
/* End of file Cform.php */