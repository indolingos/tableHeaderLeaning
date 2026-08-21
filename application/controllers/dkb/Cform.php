<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2050125';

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

        $iop = $this->uri->segment('4');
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
        if ($this->input->post('d_sl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('d_sl', TRUE))),date('Y', strtotime($this->input->post('d_sl', TRUE))),$this->input->post('ibagian', TRUE));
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

    public function ekspedisi()
    {
        $filter = [];
        $data = $this->mmaster->ekspedisi(str_replace("'","",$this->input->get('q')),$this->input->get('iarea'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_sl_ekspedisi.' - '.$row->e_sl_ekspedisi .' ['.$row->e_sl_ekspedisi_address.']',
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak Ada Data Ekspedisi',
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

        $ibagian      = $this->input->post('ibagian', TRUE);
        // $i_sl      = $this->input->post('i_sl', TRUE);
        $d_sl        = $this->input->post('d_sl', TRUE);
        
        /** generate ulang nomor dokumen */
        $i_sl = $this->mmaster->runningnumber(
            date('ym', strtotime($this->input->post('d_sl', TRUE))),
            date('Y', strtotime($this->input->post('d_sl', TRUE))),
            $this->input->post('ibagian', TRUE)
        );
        
        $iarea    = $this->input->post("iarea", TRUE);
        $n_bal      = $this->input->post('n_bal', TRUE);
        $i_sl_via    = $this->input->post("i_sl_via", TRUE);
        $i_sl_kirim    = $this->input->post("i_sl_kirim", TRUE);
        $e_sopir_name    = $this->input->post("e_sopir_name", TRUE);
        $i_kendaraan    = $this->input->post("i_kendaraan", TRUE);
        $v_grandtotal    = str_replace(',', '',$this->input->post("v_grandtotal", TRUE));
        if ($d_sl) {
            $tmp   = explode('-', $d_sl);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonthh = $year . $month;
            $date_sl = $year . '-' . $month . '-' . $day;
        }
        $jml          = $this->input->post('jml', TRUE);
        $jmlx          = $this->input->post('jmlx', TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_sl);
        $id       = $this->mmaster->runningid();
        $this->mmaster->insert($id, $i_sl, $date_sl, $i_sl_via, $i_sl_kirim, $e_sopir_name, $i_kendaraan, $iarea, $v_grandtotal, $ibagian, $n_bal);
        //var_dump($jml);
        for ($i = 1; $i <= $jml; $i++) {
            $v_jumlah          = str_replace(',', '',$this->input->post('v_jumlah' . $i, TRUE));
            $e_remark          = $this->input->post('e_remark' . $i, TRUE);
            $idsj            = $this->input->post('idsj' . $i, TRUE);
            $isj            = $this->input->post('isj' . $i, TRUE);
            $dsj            = $this->input->post('dsj' . $i, TRUE);

            $this->mmaster->insertdetail($id, $idsj, $date_sl, $dsj, $v_jumlah, $e_remark, $i);
            // $this->mmaster->updatestatus($idbtb, $idiop, $imaterial, $idpp);
        }
        for ($i = 1; $i <= $jmlx; $i++) {
            $e_remark_ekspedisi          = $this->input->post('e_remark_ekspedisi' . $i, TRUE);
            $idekspedisi            = $this->input->post('idekspedisi' . $i, TRUE);
            if($idekspedisi != '' || $idekspedisi != null) {
                $this->mmaster->insertdetailekspedisi($id, $idekspedisi, $e_remark_ekspedisi, $i);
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
                'kode'   => $i_sl,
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
        $this->db->trans_begin();
        if ($istatus=='6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode ('level');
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

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'datakirimvia'    => $this->mmaster->get_kirim_via()->result(),
            'datakirimke'    => $this->mmaster->get_kirim_ke()->result(),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_data($id)->row(),
            'detail'      => $this->mmaster->get_item($id)->result(),
            'detail_ekspedisi'      => $this->mmaster->get_itemm($id)->result(),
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

        $id         = $this->input->post('id', TRUE);
        $ibagian      = $this->input->post('ibagian', TRUE);
        $i_sl      = $this->input->post('i_sl', TRUE);
        $d_sl        = $this->input->post('d_sl', TRUE);
        $iarea    = $this->input->post("iarea", TRUE);
        $i_sl_via    = $this->input->post("i_sl_via", TRUE);
        $i_sl_kirim    = $this->input->post("i_sl_kirim", TRUE);
        $n_bal    = $this->input->post("n_bal", TRUE);
        $e_sopir_name    = $this->input->post("e_sopir_name", TRUE);
        $i_kendaraan    = $this->input->post("i_kendaraan", TRUE);
        $v_grandtotal    = str_replace(',', '',$this->input->post("v_grandtotal", TRUE));
        if ($d_sl) {
            $tmp   = explode('-', $d_sl);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonthh = $year . $month;
            $date_sl = $year . '-' . $month . '-' . $day;
        }
        $jml          = $this->input->post('jml', TRUE);
        $jmlx          = $this->input->post('jmlx', TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_sl);
        $this->mmaster->update($id, $i_sl, $date_sl, $i_sl_via, $i_sl_kirim, $e_sopir_name, $i_kendaraan, $iarea, $v_grandtotal, $ibagian, $n_bal);
        $this->mmaster->deletedetailekspedisi($id);
        $this->mmaster->deletedetail($id);
        //var_dump($jml);
        for ($i = 1; $i <= $jml; $i++) {
            $v_jumlah          = str_replace(',', '',$this->input->post('v_jumlah' . $i, TRUE));
            $e_remark          = $this->input->post('e_remark' . $i, TRUE);
            $idsj            = $this->input->post('idsj' . $i, TRUE);
            $isj            = $this->input->post('isj' . $i, TRUE);
            $dsj            = $this->input->post('dsj' . $i, TRUE);

            $this->mmaster->insertdetail($id, $idsj, $date_sl, $dsj, $v_jumlah, $e_remark, $i);
            // $this->mmaster->updatestatus($idbtb, $idiop, $imaterial, $idpp);
        }
        for ($i = 1; $i <= $jmlx; $i++) {
            $e_remark_ekspedisi          = $this->input->post('e_remark_ekspedisi' . $i, TRUE);
            $idekspedisi            = $this->input->post('idekspedisi' . $i, TRUE);
            if($idekspedisi != '' || $idekspedisi != null) {
                $this->mmaster->insertdetailekspedisi($id, $idekspedisi, $e_remark_ekspedisi, $i);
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
                'kode'      => $i_sl,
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
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'datakirimvia'    => $this->mmaster->get_kirim_via()->result(),
            'datakirimke'    => $this->mmaster->get_kirim_ke()->result(),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_data($id)->row(),
            'detail'      => $this->mmaster->get_item($id)->result(),
            'detail_ekspedisi'      => $this->mmaster->get_itemm($id)->result(),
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

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'datakirimvia'    => $this->mmaster->get_kirim_via()->result(),
            'datakirimke'    => $this->mmaster->get_kirim_ke()->result(),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_data($id)->row(),
            'detail'      => $this->mmaster->get_item($id)->result(),
            'detail_ekspedisi'      => $this->mmaster->get_itemm($id)->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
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

    public function cetak()
    {
        $data = check_role($this->i_menu, 5);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'datakirimvia'    => $this->mmaster->get_kirim_via()->result(),
            'datakirimke'    => $this->mmaster->get_kirim_ke()->result(),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_data($id)->row(),
            'detail'      => $this->mmaster->get_item($id)->result(),
            'detail_ekspedisi'      => $this->mmaster->get_itemm($id)->result(),
            'company' => $this->db->get_where('public.company', ['id' => $this->id_company])->row(),
        );

        $this->Logger->write('Membuka Menu Cetak '.$this->global['title']);

        // layout item warna di gabung
        $this->load->view($this->global['folder'].'/vformprint', $data);
    }


    // public function proses2()
    // {
    //     $data = check_role($this->i_menu, 1);
    //     if (!$data) {
    //         redirect(base_url(), 'refresh');
    //     }

    //     $xnoop = '';
    //     $area = array();
    //     $id = array();
    //     if ($this->input->post('jml', true) > 0) {
    //         for ($i = 1; $i <= $this->input->post('jml', true); $i++) {
    //             $check = $this->input->post('chk' . $i, true);
    //             $idsj    = $this->input->post('id' . $i, true);
    //             $iarea   = $this->input->post('iarea' . $i, true);
    //             if ($check == 'on') {
    //                 array_push($area, $iarea);
    //                 array_push($id, $idsj);
    //             }
    //         }
    //     }
    //     $area = array_unique($area);
    //     $id = array_unique($id);

    //     $iarea = implode(",", $area);
    //     $id = "'" . implode("', '", $id) . "'";

    //     if (count($area) == 1) {
    //         $data = array(
    //             'folder'     => $this->global['folder'],
    //             'title'      => "Tambah " . $this->global['title'],
    //             'title_list' => 'List ' . $this->global['title'],
    //             'dataarea'    => $this->mmaster->cek_area($iarea)->row(),
    //             'datakirimvia'    => $this->mmaster->get_kirim_via()->result(),
    //             'datakirimke'    => $this->mmaster->get_kirim_ke()->result(),
    //             'data'       => $this->mmaster->get_sjitem($iarea, $id)->result(),
    //             'dfrom'      => $this->input->post('dfrom', true),
    //             'dto'        => $this->input->post('dto', true),
    //             'bagian'     => $this->mmaster->bagian()->result(),
    //             'number'     => 'FP-'.date('Ym').'-123456(optional)',
    //         );
    //         $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
    //         $this->load->view($this->global['folder'] . '/vforminput', $data);
    //     } else {
    //         $data = array(
    //             'sukses' => false,
    //             'kode' => "area Tidak Boleh Beda"
    //         );
    //         $this->load->view('pesan2', $data);
    //     }
    // }

    public function proses2()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idsj    = $this->input->post('id', true);
        $iarea   = $this->input->post('iarea', true);

        $arrarea = explode(',', $iarea);
        $arrid = explode(',', $idsj);

        $area = array_unique($arrarea);
        $id = array_unique($arrid);

        $iarea = implode(",", $area);
        $id = "'" . implode("', '", $id) . "'";

        if (count($area) == 1) {
            $data = array(
                'folder'     => $this->global['folder'],
                'title'      => "Tambah " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'dataarea'    => $this->mmaster->cek_area($iarea)->row(),
                'datakirimvia'    => $this->mmaster->get_kirim_via()->result(),
                'datakirimke'    => $this->mmaster->get_kirim_ke()->result(),
                'data'       => $this->mmaster->get_sjitem($iarea, $id)->result(),
                'dfrom'      => $this->input->post('dfrom', true),
                'dto'        => $this->input->post('dto', true),
                'bagian'     => $this->mmaster->bagian()->result(),
                'number'     => 'FP-'.date('Ym').'-123456(optional)',
            );
            $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vforminput', $data);
        } else {
            $data = array(
                'sukses' => false,
                'kode' => "area Tidak Boleh Beda"
            );
            $this->load->view('pesan2', $data);
        }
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

        $this->load->view($this->global['folder'] . '/vformeditpajak', $data);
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
                'kode'   => $inota,
            );
        }
        $this->load->view('pesan', $data);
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