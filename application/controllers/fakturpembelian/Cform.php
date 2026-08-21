<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
/* use PhpOffice\PhpSpreadsheet\Style\Fill; */
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment; */
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2040101';

    /** dipakai untuk validasi data upload */
    public $I_TYPE_AP = '15';
    public $I_TYPE_PEMBELIAN = '05';
    public $data_supplier = null;
    public $data_material = null;
    public $data_bagian_gudang = null;
    public $data_satuan = null;
    public $data_item_unique = null;
    public $default_i_bagian_upload = null;
    public $default_i_bagian_pembelian = null;
    public $default_i_bagian_ap = null;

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

        $this->init();
    }

    protected function init()
    {
        $query = $this->mmaster->get_list_supplier();
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            foreach ($query->result() as $row) {
                if (!isset($result[$row->i_supplier])) {
                    $result[$row->i_supplier] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_supplier = $result;
            }
        }

        $query = $this->mmaster->get_list_material();
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            foreach ($query->result() as $row) {
                if (!isset($result[$row->i_material])) {
                    $result[$row->i_material] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_material = $result;
            }
        }

        $query = $this->mmaster->get_list_bagian_gudang();
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            foreach ($query->result() as $row) {
                if (!isset($result[$row->i_bagian])) {
                    $result[$row->i_bagian] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_bagian_gudang = $result;
            }
        }

        $query = $this->mmaster->default_i_bagian_upload();
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $this->default_i_bagian_upload = $result->i_bagian;
        }

        $query = $this->mmaster->default_i_bagian_pembelian();
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $this->default_i_bagian_pembelian = $result->i_bagian;
        }

        $query = $this->mmaster->default_i_bagian_ap();
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $this->default_i_bagian_ap = $result->i_bagian;
        }

        $query = $this->mmaster->get_list_satuan();
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            foreach ($query->result() as $row) {
                if (!isset($result[$row->i_satuan_code])) {
                    $result[$row->i_satuan_code] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_satuan = $result;
            }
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
        $search_product = @$this->input->post('search_product', TRUE);
        if ($search_product == '') {
            $search_product = strval($this->uri->segment('6'));
            if ($search_product == 'undefined') {
                $search_product = '';
            }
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

        $iop = $this->uri->segment('4');
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    function awalnext()
    {

        echo $this->mmaster->awalnext();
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
            'number'     => 'FP-' . date('Ym') . '-123456(optional)',
        );
        $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('dnota', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('dnota', TRUE))), date('Y', strtotime($this->input->post('dnota', TRUE))), $this->input->post('ibagian', TRUE));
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

        $ibagian      = $this->input->post('ibagian', TRUE);
        $ifaktur      = $this->input->post('ifaktur', TRUE);
        $inota        = $this->input->post('inota', TRUE);
        $isupplier    = $this->input->post("isupplier", TRUE);
        $isuppliername = $this->input->post("isuppliername", TRUE);
        $fsupplierpkp = $this->input->post("fsupplierpkp");
        $dnota        = $this->input->post('dnota', TRUE);
        if ($dnota) {
            $tmp   = explode('-', $dnota);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonthh = $year . $month;
            $datenota = $year . '-' . $month . '-' . $day;
        }
        $ipajak       = $this->input->post("ipajak", TRUE);
        $dpajak       = $this->input->post('dpajak', TRUE);
        if ($dpajak) {
            $tmp   = explode('-', $dpajak);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datepajak = $year . '-' . $month . '-' . $day;
        } else {
            $datepajak = null;
        }
        $dreceivefaktur = $this->input->post('dreceivefaktur', TRUE);
        if ($dreceivefaktur) {
            $tmp   = explode('-', $dreceivefaktur);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datereceivefaktur = $year . '-' . $month . '-' . $day;
        } else {
            $datereceivefaktur = date('Y-m-d');
        }
        $dfsupp = $this->input->post('dfsupp', TRUE);
        if ($dfsupp) {
            $tmp   = explode('-', $dfsupp);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datefsupp = $year . '-' . $month . '-' . $day;
        }
        $djatuhtempo  = $this->input->post('djatuhtempo', TRUE);
        if ($djatuhtempo) {
            $tmp   = explode('-', $djatuhtempo);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datejatuhtempo = $year . '-' . $month . '-' . $day;
        }
        $ntop         = $this->input->post('ntop', TRUE);
        $vdiskon      = $this->input->post('vdiskon', TRUE);
        $fpkp         = $this->input->post('fsupplierpkp', TRUE);
        $vtotaldpp    = (float) str_replace(',', '', $this->input->post("vtotaldpp", TRUE));
        $vtotalppn    = (float) str_replace(',', '', $this->input->post("vtotalppn", TRUE));
        $vtotal       = (float) str_replace(',', '', $this->input->post("vtotalfa", TRUE));
        $vsisa        = (float) str_replace(',', '', $this->input->post("vtotalfa", TRUE));
        $vtotaldis    = (float) str_replace(',', '', $this->input->post("vtotaldis", TRUE));
        $vtotalbruto  = (float) str_replace(',', '', $this->input->post("vtotalbruto", TRUE));
        $vtotalnet    = (float) str_replace(',', '', $this->input->post("vtotalnet", TRUE));
        // $vdiskontotal = (float) str_replace(',', '', $this->input->post("vdiskontotal", TRUE));
        $vdiskontotal = (float) str_replace(',', '', $this->input->post("v_diskon_grand_total", TRUE));
        $vdiskonsup   = (float) str_replace(',', '', $this->input->post("vdiskonsup", TRUE));
        $vdiskon      = (float) str_replace(',', '', $this->input->post("vdiskon", TRUE));
        $v_pembulatan = (float) str_replace(',', '', $this->input->post("v_pembulatan", TRUE));
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);

        //$inota = $this->mmaster->runningnumber($yearmonthh);
        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $inota);
        $id       = $this->mmaster->runningid();
        $this->mmaster->insert($id, $inota, $datenota, $ipajak, $datepajak, $isupplier, $datereceivefaktur, $vdiskon, $vtotaldpp, $vtotalppn, $vtotal, $eremark, $datefsupp, $vtotaldis, $vtotalbruto, $vtotalnet, $ibagian, $ntop, $isuppliername, $vsisa, $datejatuhtempo, $ifaktur, $vdiskontotal, $vdiskonsup, $vdiskon, $v_pembulatan);
        //var_dump($jml);
        for ($i = 1; $i <= $jml; $i++) {
            if ($this->input->post('cek' . $i) == 'on') {
                // var_dump($jml);
                $idpp           = $this->input->post('idpp' . $i, TRUE);
                $idiop          = $this->input->post('idiop' . $i, TRUE);
                $idbtb          = $this->input->post('idbtb' . $i, TRUE);
                $isj            = $this->input->post('isj' . $i, TRUE);
                $dsj            = $this->input->post('dsj' . $i, TRUE);
                $ibtb           = $this->input->post('ibtb' . $i, TRUE);
                $iop            = $this->input->post('iop' . $i, TRUE);
                $imaterial      = $this->input->post('imaterial' . $i, TRUE);
                $f_toleransi    = $this->input->post('plus' . $i, TRUE);
                $f_toleransi = ($f_toleransi == 'on') ? TRUE : FALSE;
                $nquantitybtb   = str_replace(',', '', $this->input->post('qty' . $i, TRUE));
                $toleransi      = str_replace(',', '', $this->input->post('toleransi' . $i, TRUE));
                $nquantity      = str_replace(',', '', $this->input->post('nquantity' . $i, TRUE));
                $vprice         = str_replace(',', '', $this->input->post('vharga' . $i, TRUE));
                $vprice_manual  = str_replace(',', '', $this->input->post('vharga_manual' . $i, TRUE));
                $vdpp           = str_replace(',', '', $this->input->post('vdpp' . $i, TRUE));
                $vppn           = str_replace(',', '', $this->input->post('vppn' . $i, TRUE));
                $vtotalsem      = str_replace(',', '', $this->input->post('vtotalsem' . $i, TRUE));
                $v_pembulatan_item = str_replace(',', '', $this->input->post('v_pembulatan_item' . $i, TRUE));
                $itipe          = $this->input->post('itipe' . $i, TRUE);
                //$inoitem  = $i;
                $n_diskon = (float) str_replace(',', '', $this->input->post('n_diskon_1_' . $i, TRUE));
                $v_diskon = (float) str_replace(',', '', $this->input->post('v_diskon_1_' . $i, TRUE));
                $n_diskon_2 = (float) str_replace(',', '', $this->input->post('n_diskon_2_' . $i, TRUE));
                $v_diskon_2 = (float) str_replace(',', '', $this->input->post('v_diskon_2_' . $i, TRUE));
                $n_diskon_3 = (float) str_replace(',', '', $this->input->post('n_diskon_3_' . $i, TRUE));
                $v_diskon_3 = (float) str_replace(',', '', $this->input->post('v_diskon_3_' . $i, TRUE));

                $this->mmaster->insertdetail($id, $isj, $dsj, $idbtb, $idiop, $imaterial, $nquantity, $vprice, $vprice_manual, $vdpp, $vppn, $vtotalsem, $itipe, $fpkp, $idpp, $f_toleransi, $nquantitybtb, $toleransi, $v_pembulatan_item, $n_diskon, $v_diskon, $n_diskon_2, $v_diskon_2, $n_diskon_3, $v_diskon_3, $vdiskontotal);
                $this->mmaster->updatestatus($idbtb, $idiop, $imaterial, $idpp);
                //$this->mmaster->updatestatusop($idiop, $imaterial);
            }
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,

            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $ifaktur,
                'id'     => $id,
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

        $id         = $this->uri->segment('4');
        $isupplier  = $this->uri->segment('5');
        $dfrom      = $this->uri->segment('6');
        $dto        = $this->uri->segment('7');
        $search_product = $this->uri->segment('8');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_data($id)->row(),
            'date'       => $this->mmaster->get_date($id)->row(),
            'data1'      => $this->mmaster->get_itemm($id, $isupplier)->result(),
            'ppnop'      => $this->mmaster->get_ppn_op_edit($id)->row(),
            'search_product' => $search_product,
            'datasup'    => $this->mmaster->cek_sup($isupplier)->row(),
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

        $id         = $this->input->post('id', TRUE);
        $inota      = $this->input->post('inota', TRUE);
        $dnota      = $this->input->post('dnota', TRUE);
        $ifaktur      = $this->input->post('ifaktur', TRUE);
        $i_bagian = $this->input->post('ibagian', TRUE);
        if ($dnota) {
            $tmp   = explode('-', $dnota);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datenota = $year . '-' . $month . '-' . $day;
        }
        $datereceivefaktur      = formatYmd($this->input->post('dreceivefaktur', TRUE));
        /* if ($dreceivefaktur) {
            $tmp   = explode('-', $dreceivefaktur);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datereceivefaktur = $year . '-' . $month . '-' . $day;
        } */
        $dpajak      = $this->input->post('dpajak', TRUE);
        if ($dpajak) {
            $tmp   = explode('-', $dpajak);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datepajak = $year . '-' . $month . '-' . $day;
        } else {
            $datepajak = null;
        }

        $dfsupp = formatYmd($this->input->post('dfsupp', TRUE));

        $djatuhtempo  = $this->input->post('djatuhtempo', TRUE);
        if ($djatuhtempo) {
            $tmp   = explode('-', $djatuhtempo);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datejatuhtempo = $year . '-' . $month . '-' . $day;
        }
        $ipajak       = $this->input->post("ipajak", TRUE);
        $isupplier    = $this->input->post("isupplier", TRUE);
        $vdiskon      = ($this->input->post("vdiskon", TRUE));
        $vtotal       = (float) str_replace(',', '', $this->input->post("vtotalfa", TRUE));
        $vsisa        = (float) str_replace(',', '', $this->input->post("vtotalfa", TRUE));
        $vtotaldis    = (float) str_replace(',', '', $this->input->post("vtotaldis", TRUE));
        // $vdiskontotal = (float) str_replace(',', '', $this->input->post("vdiskontotal", TRUE));
        $vdiskontotal = (float) str_replace(',', '', $this->input->post("v_diskon_grand_total", TRUE));
        $vdiskonsup   = (float) str_replace(',', '', $this->input->post("vdiskonsup", TRUE));
        $vdiskon      = (float) str_replace(',', '', $this->input->post("vdiskon", TRUE));


        $vtotaldpp    = (float) str_replace(',', '', $this->input->post("vtotaldpp", TRUE));
        $vtotalppn    = (float) str_replace(',', '', $this->input->post("vtotalppn", TRUE));
        $vtotal       = (float) str_replace(',', '', $this->input->post("vtotalfa", TRUE));
        $vsisa        = (float) str_replace(',', '', $this->input->post("vtotalfa", TRUE));
        $vtotaldis    = (float) str_replace(',', '', $this->input->post("vtotaldis", TRUE));
        $vtotalbruto  = (float) str_replace(',', '', $this->input->post("vtotalbruto", TRUE));
        $vtotalnet    = (float) str_replace(',', '', $this->input->post("vtotalnet", TRUE));
        // $vdiskontotal = (float) str_replace(',', '', $this->input->post("vdiskontotal", TRUE));
        $vdiskonsup   = (float) str_replace(',', '', $this->input->post("vdiskonsup", TRUE));
        $vdiskon      = (float) str_replace(',', '', $this->input->post("vdiskon", TRUE));
        $v_pembulatan = (float) str_replace(',', '', $this->input->post("v_pembulatan", TRUE));

        $eremark      = ($this->input->post("eremark", TRUE));
        $jml          = $this->input->post('jml', TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $inota);
        $this->mmaster->update($id, $i_bagian, $inota, $datenota, $ipajak, $isupplier, $vtotal, $vsisa, $datereceivefaktur, $datepajak, $vdiskon, $eremark, $datejatuhtempo, $ifaktur, $vtotaldis, $vdiskontotal, $vdiskonsup, $vdiskon, $vtotaldpp, $vtotalppn, $vtotalbruto, $vtotalnet, $v_pembulatan, $dfsupp);
        // $this->mmaster->deletenotasj($id);

        // for($i=1;$i<=$jml;$i++){   
        //      if($this->input->post('cek'.$i)=='cek'){  
        //         $isj      = $this->input->post('isj'.$i, TRUE);
        //         $dsj      = $this->input->post('dsj'.$i, TRUE);
        //         $ibtb     = $this->input->post('ibtb'.$i, TRUE);
        //         $iop      = $this->input->post('iop'.$i, TRUE);
        //         $imaterial= $this->input->post('imaterial'.$i, TRUE);
        //         $nquantity= $this->input->post('nquantity'.$i, TRUE);
        //         $isatuan  = $this->input->post('isatuan'.$i, TRUE);
        //         $vprice   = str_replace(',','',$this->input->post('vharga'.$i,TRUE));
        //         $vdpp     = str_replace(',','',$this->input->post('vdpp'.$i,TRUE));
        //         $vppn     = str_replace(',','',$this->input->post('vppn'.$i,TRUE));
        //         $vtotalsem= str_replace(',','',$this->input->post('vtotalsem'.$i,TRUE));
        //         $inoitem  = $i;

        //         $this->mmaster->insertdetail($inota, $isj, $dsj, $ibtb, $iop, $imaterial, $nquantity, $isatuan, $vprice, $vdpp, $vppn, $vtotalsem, $inoitem);
        //        // $this->mmaster->updatesj($isj);
        //     //}
        // }

        // update harga manual only
        if ((int) $jml >= 1) {
            for ($i = 1; $i <= $jml; $i++) {
                $id_item = $this->input->post('id_item_' . $i);
                $v_harga_manual = $this->input->post('vharga_manual' . $i);

                $f_toleransi = 'f';
                if (@$this->input->post('plus' . $i) == 'on') {
                    $f_toleransi = 't';
                }

                $v_dpp = $this->input->post('vdpp' . $i);
                $v_dpp = (float) str_replace(',', '', $v_dpp);

                $v_ppn = $this->input->post('vppn' . $i);
                $v_ppn = (float) str_replace(',', '', $v_ppn);

                $v_total = $this->input->post('vtotalsem' . $i);
                $v_total = (float) str_replace(',', '', $v_total);

                $n_diskon = $this->input->post('n_diskon_1_' . $i, TRUE);
                $v_diskon = (float) str_replace(',', '', $this->input->post('v_diskon_1_' . $i, TRUE));


                $idiop = $this->input->post('idiop' . $i, TRUE);
                $idbtb = $this->input->post('idbtb' . $i, TRUE);
                $imaterial = $this->input->post('imaterial' . $i, TRUE);

                if ($id_item && $v_harga_manual) {
                    $this->mmaster->update_harga_manual($id_item, $v_harga_manual, $f_toleransi, $v_dpp, $v_ppn, $v_total, $n_diskon, $v_diskon);
                }
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,

            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'      => $ifaktur,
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

        $id         = $this->uri->segment('4');
        $isupplier  = $this->uri->segment('5');
        $dfrom      = $this->uri->segment('6');
        $dto        = $this->uri->segment('7');
        $search_product = $this->uri->segment('8');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_data($id)->row(),
            'data1'      => $this->mmaster->get_itemm($id, $isupplier)->result(),
            'ppnop'      => $this->mmaster->get_ppn_op_edit($id)->row(),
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

        $id         = $this->uri->segment('4');
        $isupplier  = $this->uri->segment('5');
        $dfrom      = $this->uri->segment('6');
        $dto        = $this->uri->segment('7');
        $search_product = $this->uri->segment('8');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_data($id)->row(),
            'data1'      => $this->mmaster->get_itemm($id, $isupplier)->result(),
            'ppnop'      => $this->mmaster->get_ppn_op_edit($id)->row(),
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

        $xnoop = '';
        $supplier = array();
        $idbtb = array();
        if ($this->input->post('jml', true) > 0) {
            for ($i = 1; $i <= $this->input->post('jml', true); $i++) {
                $check = $this->input->post('chk' . $i, true);
                $id    = $this->input->post('id' . $i, true);
                $btb   = $this->input->post('btb' . $i, true);
                $isupplier   = $this->input->post('isupplier' . $i, true);
                if ($check == 'on') {
                    //$this->mmaster->closing($id);
                    //$xnoop .= $iop." - ";
                    array_push($supplier, $isupplier);
                    array_push($idbtb, $btb);
                }
            }
        }
        $supplier = array_unique($supplier);
        $idbtb = array_unique($idbtb);

        $isupplier = implode(",", $supplier);
        // $idbtb = implode(",", ."'".$idbtb."'");
        $idbtb = "'" . implode("', '", $idbtb) . "'";
        // var_dump();
        // die();

        $d_document_ref = $this->input->post('d_document_ref');
        if ($d_document_ref != null) {
            $d_document_ref = formatYmd($d_document_ref);
        }

        if (count($supplier) == 1) {
            $data = array(
                'folder'     => $this->global['folder'],
                'title'      => "Tambah " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'datasup'    => $this->mmaster->cek_sup($isupplier)->row(),
                'data'       => $this->mmaster->get_btbitem($isupplier, $idbtb)->row(),
                'data1'      => $this->mmaster->get_item2($isupplier, $idbtb)->result(),
                'ppnop'      => $this->mmaster->get_ppn_op($idbtb)->row(),
                'dfrom'      => $this->input->post('dfrom', true),
                'dto'        => $this->input->post('dto', true),
                'bagian'     => $this->mmaster->bagian()->result(),
                'number'     => 'FP-' . date('Ym') . '-123456(optional)',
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
            'number'     => 'FP-' . date('Ym') . '-123456(optional)',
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

        $id         = $this->uri->segment('4');
        $isupplier  = $this->uri->segment('5');
        $dfrom      = $this->uri->segment('6');
        $dto        = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit PAJAK " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_data($id)->row(),
            'data1'      => $this->mmaster->get_itemm($id, $isupplier)->result(),
            'ppnop'      => $this->mmaster->get_ppn_op_edit($id)->row(),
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

        $id         = $this->input->post('id', TRUE);
        $inota      = $this->input->post('inota', TRUE);
        $ipajak     = $this->input->post('ipajak', TRUE);
        $dpajak     = $this->input->post('dpajak', TRUE);
        $ifaktur    = $this->input->post('ifaktur', TRUE);
        if ($dpajak) {
            $tmp   = explode('-', $dpajak);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $dpajak = $year . '-' . $month . '-' . $day;
        } else {
            $dpajak = null;
        }
        $this->db->trans_begin();
        $this->mmaster->update_pajak($id, $ipajak, $dpajak);
        $this->Logger->write('Update Data Faktur Pajak ' . $this->global['title'] . ' Kode : ' . $inota);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'  => false,

            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $ifaktur,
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

    public function import()
    {
        $data = check_role($this->i_menu, 9);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Import " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
        );

        $this->Logger->write('Membuka Menu Import ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformimport', $data);
    }

    public function download_template()
    {
        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        );


        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        );
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('B', 'U') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Generate Nota Pembelian ')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
            ->setCellValue('A5', '* 1 dokumen Nota berisi 1 Nomor Faktur,  Jika terdapat 2 nomor SJ Supplier berbeda dalam 1 faktur akan membuat 2 dokumen BTB. Selanjutnya BTB akan menjadi acuan OP dan PP')
            ->setCellValue('A6', '* Kriteria dengan nilai sama antara Nomor Faktur, Kode Supplier, SJ Supplier, Kode Gudang akan tergabung dalam 1 PP')
        ;
        $spreadsheet->getActiveSheet()->mergeCells("A1:U1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'Nomor Faktur')
            ->setCellValue('C7', 'Tanggal Faktur')
            ->setCellValue('D7', 'Tanggal Terima')
            ->setCellValue('E7', 'Kode Supplier')
            ->setCellValue('F7', 'Nomor Pajak')
            ->setCellValue('G7', 'Tanggal Pajak')
            ->setCellValue('H7', 'Tanggal Jatuh Tempo')
            ->setCellValue('I7', 'Keterangan')
            ->setCellValue('J7', 'SJ Supplier')
            ->setCellValue('K7', 'Kode Gudang')
            ->setCellValue('L7', 'Kode Barang')
            ->setCellValue('M7', 'Satuan Terima')
            ->setCellValue('N7', 'Quantity')
            ->setCellValue('O7', 'Toleransi')
            ->setCellValue('P7', 'Harga')
            ->setCellValue('Q7', 'Sub Total')
            ->setCellValue('R7', 'Diskon (Rp)')
            ->setCellValue('S7', 'DPP')
            ->setCellValue('T7', 'PPN')
            ->setCellValue('U7', 'Netto');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:M2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("M8:U2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '1')
            ->setCellValue('B8', '202503052')
            ->setCellValue('C8', '2025-05-21')
            ->setCellValue('D8', '2025-05-29')
            ->setCellValue('E8', 'A11')
            ->setCellValue('F8', '4002500176357546')
            ->setCellValue('G8', '2025-05-21')
            ->setCellValue('H8', '2025-06-20')
            ->setCellValue('I8', 'CONTOH')
            ->setCellValue('J8', 'SJ-2505-000001')
            ->setCellValue('K8', 'GBB01')
            ->setCellValue('L8', 'WJA112000')
            ->setCellValue('M8', 'PCS')
            ->setCellValue('N8', '12')
            ->setCellValue('O8', '0')
            ->setCellValue('P8', '11750')
            ->setCellValue('Q8', '141000')
            ->setCellValue('R8', '0')
            ->setCellValue('S8', '141000')
            ->setCellValue('T8', '15510')
            ->setCellValue('U8', '156510');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A9', '2')
            ->setCellValue('B9', '202503052')
            ->setCellValue('C9', '2025-05-21')
            ->setCellValue('D9', '2025-05-29')
            ->setCellValue('E9', 'A11')
            ->setCellValue('F9', '4002500176357546')
            ->setCellValue('G9', '2025-05-21')
            ->setCellValue('H9', '2025-06-20')
            ->setCellValue('I9', 'CONTOH')
            ->setCellValue('J9', 'SJ-2505-000001')
            ->setCellValue('K9', 'GBB01')
            ->setCellValue('L9', 'WJK203000')
            ->setCellValue('M9', 'PCS')
            ->setCellValue('N9', '2')
            ->setCellValue('O9', '0')
            ->setCellValue('P9', '17000')
            ->setCellValue('Q9', '34000')
            ->setCellValue('R9', '0')
            ->setCellValue('S9', '34000')
            ->setCellValue('T9', '3740')
            ->setCellValue('U9', '37740');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:U7');

        /** sheet supplier sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Supplier");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Supplier")
            ->setCellValue("D1", "PKP");

        foreach (range('A', 'D') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_supplier();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_supplier)
                    ->setCellValue("C" . $kolom, $row->e_supplier_name)
                    ->setCellValue("D" . $kolom, (@$row->f_pkp) == 't' ? 'TRUE' : 'FALSE');

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet supplier */

        /** sheet material sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Material");

        $sheet
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Barang")
            ->setCellValue("D1", "Satuan");

        foreach (range('A', 'D') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_material();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->i_satuan_code);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet supplier */

        /** sheet bagian sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Gudang");

        $sheet
            ->setActiveSheetIndex(3)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Gudang")
            ->setCellValue("D1", "Tipe")
            ->setCellValue("E1", "Lokasi");

        foreach (range('A', 'D') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_bagian_gudang();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(3)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_bagian)
                    ->setCellValue("C" . $kolom, $row->e_bagian_name)
                    ->setCellValue("D" . $kolom, $row->e_type_name)
                    ->setCellValue("E" . $kolom, $row->e_lokasi_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet bagian */

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_upload_generate_nota_pembelian.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function upload_template()
    {
        $data = check_role($this->i_menu, 9);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $config = array(
            'upload_path'   => "./import/notapembelian/",
            'allowed_types' => "xlsx",
            'file_name'     => "UPLOAD_NOTA_PEMBELIAN.xlsx",
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("userfile")) {
            echo 'error guys';
            return;
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('A');

        /** load data pndukukng */
        if ($this->data_supplier == null || $this->data_material == null || $this->data_bagian_gudang == null || $this->data_satuan == null) {
            $this->init();
        }

        $data_valid = [];
        $data_invalid = [];
        for ($n = 8; $n <= $hrow; $n++) {
            $_data = [
                'i_faktur_supplier' => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue()),
                'd_faktur_supplier' => strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue()),
                'd_terima_faktur' => strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue()),
                'i_supplier' => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue())),
                'i_pajak' => strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getValue()),
                'd_pajak' => strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue()),
                'd_jatuh_tempo' => strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue()),
                'e_remark' => strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getValue()),
                'i_sj_supplier' => strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getValue()),
                'i_bagian_gudang' => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getValue())),
                'i_material' => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getValue())),
                'i_satuan_code' => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getValue())),
                'n_quantity' => $spreadsheet->getActiveSheet()->getCell('N' . $n)->getFormattedValue(),
                'n_toleransi' => $spreadsheet->getActiveSheet()->getCell('O' . $n)->getFormattedValue(),
                'v_price' => $spreadsheet->getActiveSheet()->getCell('P' . $n)->getFormattedValue(),
                'v_bruto' => $spreadsheet->getActiveSheet()->getCell('Q' . $n)->getFormattedValue(),
                'v_discount' => $spreadsheet->getActiveSheet()->getCell('R' . $n)->getFormattedValue(),
                'v_dpp' => $spreadsheet->getActiveSheet()->getCell('S' . $n)->getFormattedValue(),
                'v_ppn' => $spreadsheet->getActiveSheet()->getCell('T' . $n)->getFormattedValue(),
                'v_netto' => $spreadsheet->getActiveSheet()->getCell('U' . $n)->getFormattedValue()
            ];        

            /** refine params */
            $_data['v_price'] = str_replace(',', '', $_data['v_price']);
            $_data['v_bruto'] = str_replace(',', '', $_data['v_bruto']);
            $_data['v_discount'] = str_replace(',', '', $_data['v_discount']);
            $_data['v_dpp'] = str_replace(',', '', $_data['v_dpp']);
            $_data['v_ppn'] = str_replace(',', '', $_data['v_ppn']);
            $_data['v_netto'] = str_replace(',', '', $_data['v_netto']);

            if (@$_data['i_supplier'] == '') {
                break;
            }

            $is_item_valid = true;
            /** cek supplier */
            if ($_data['i_supplier'] == null || !isset($this->data_supplier[$_data['i_supplier']])) {
                $_data['errors'] = 'i_supplier';
                $is_item_valid = false;
            }

            /** cek material */
            if ($_data['i_material'] == null || !isset($this->data_material[$_data['i_material']])) {
                $_data['errors'] = 'i_material';
                $is_item_valid = false;
            }

            /** cek bagian gudang */
            if ($_data['i_bagian_gudang'] == null || !isset($this->data_bagian_gudang[$_data['i_bagian_gudang']])) {
                $_data['errors'] = 'i_bagian_gudang';
                $is_item_valid = false;
            }

            /** cek satuan */
            if ($_data['i_satuan_code'] == null || !isset($this->data_satuan[$_data['i_satuan_code']])) {
                $_data['errors'] = 'i_satuan_code';
                $is_item_valid = false;
            }

            if ($is_item_valid) {
                $_data['i_bagian'] = $this->default_i_bagian_upload;
                $_data['i_bagian_pembelian'] = $this->default_i_bagian_pembelian;
                $_data['e_supplier_name'] = $this->data_supplier[$_data['i_supplier']]['e_supplier_name'];
                $_data['i_type_pajak'] = $this->data_supplier[$_data['i_supplier']]['i_type_pajak'];
                $_data['n_supplier_toplength'] = $this->data_supplier[$_data['i_supplier']]['n_supplier_toplength'];
                $_data['f_pkp'] = $this->data_supplier[$_data['i_supplier']]['f_pkp'];
                $_data['jenis_pembelian'] = $this->data_supplier[$_data['i_supplier']]['jenis_pembelian'];
                $_data['i_bagian_ap'] = $this->default_i_bagian_ap;
                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }


        /** check for duplicate items */
        $data_valid_new = [];
        if (!empty($data_valid)) {
            $query = $this->mmaster->data_duplicate_check($data_valid);
            if ($query->num_rows() >= 1) {
                foreach ($query->result() as $row) {
                    // echo'<pre>'; var_dump($row); echo'</pre>'; die();
                    /** revert object from json_string*/
                    $_data = (array) json_decode($row->string_json);
                    if ((int) $row->id > 0) {
                        $_data['errors'] = 'row';
                        $data_invalid[] = $_data;
                    } else {
                        $data_valid_new[] = $_data;
                    }
                }
            }
        }

        if (!empty($data_valid_new)) {
            $response['status'] = 'success';
            $response['message'] = "Load Data successfully!";
            $response['data'] = [
                'data_valid' => $data_valid_new,
                'data_invalid' => $data_invalid
            ];
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
            $response['data'] = [
                'data_invalid' => $data_invalid
            ];
        }

        echo json_encode($response);
    }


    public function simpan_upload()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $data_valid = [];
        $data_invalid = [];
        $items = $this->input->post('items');
        foreach ($items as $n => $item) {
            $_data = [
                'i_faktur_supplier' => $item['i_faktur_supplier'],
                'd_faktur_supplier' => $item['d_faktur_supplier'],
                'd_terima_faktur' => $item['d_terima_faktur'],
                'i_supplier' => $item['i_supplier'],
                'i_pajak' => $item['i_pajak'],
                'd_pajak' => $item['d_pajak'],
                'd_jatuh_tempo' => $item['d_jatuh_tempo'],
                'e_remark' => $item['e_remark'],
                'i_sj_supplier' => $item['i_sj_supplier'],
                'i_bagian_gudang' => $item['i_bagian_gudang'],
                'i_material' => $item['i_material'],
                'i_satuan_code' => $item['i_satuan_code'],
                'n_quantity' => $item['n_quantity'],
                'n_toleransi' => (float) $item['n_toleransi'] ?? 0,
                'v_price' => (float) $item['v_price'] ?? 0,
                'v_bruto' => (float) $item['v_bruto'] ?? 0,
                'v_discount' => (float) $item['v_discount'] ?? 0,
                'v_dpp' => (float) $item['v_dpp'] ?? 0,
                'v_ppn' => (float) $item['v_ppn'] ?? 0,
                'v_netto' => (float) $item['v_netto'] ?? 0,
            ];
            /** tambahan param */
            $_data['i_bagian'] = $this->default_i_bagian_upload;
            $_data['i_bagian_pembelian'] = $this->default_i_bagian_pembelian;
            $_data['e_supplier_name'] = $this->data_supplier[$_data['i_supplier']]['e_supplier_name'];
            $_data['i_type_pajak'] = $this->data_supplier[$_data['i_supplier']]['i_type_pajak'];
            $_data['n_supplier_toplength'] = $this->data_supplier[$_data['i_supplier']]['n_supplier_toplength'];
            $_data['f_pkp'] = $this->data_supplier[$_data['i_supplier']]['f_pkp'];
            $_data['jenis_pembelian'] = $this->data_supplier[$_data['i_supplier']]['jenis_pembelian'];
            $_data['i_bagian_ap'] = $this->default_i_bagian_ap;
            $data_valid[] = $_data;
        }

        if (!empty($data_valid)) {
            $this->db->trans_begin();
            $this->mmaster->simpan_upload($data_valid);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Faktur Pembelian, Company:' . $this->id_company);

                $response['status'] = 'success';
                $response['message'] = "Data uploaded successfully!";
                $response['data'] = [
                    'data_valid' => $data_valid,
                    'data_invalid' => $data_invalid
                ];
            }
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
            $response['data'] = [
                'data_invalid' => $data_invalid
            ];
        }

        echo json_encode($response);
    }
}
/* End of file Cform.php */