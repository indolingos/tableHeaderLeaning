<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '2090508';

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
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => date('d-m-Y', strtotime($dfrom)),
            'dto'           => date('d-m-Y', strtotime($dto)),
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

    public function bagianpengirim()
    {
        $filter = [];
        $q = strtoupper($this->input->get('q'));
        $ibagian = $this->input->get('ibagian');

        $data   = $this->mmaster->bagianpengirim($q, $ibagian);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id' => $row->id,
                'kode' => $row->i_bagian,
                'text' => $row->e_bagian_name,
                'name' => $row->name,
            );
        }
        echo json_encode($filter);
    }

    public function referensi()
    {
        $filter = [];
        $q = $this->input->get('q');
        $iasal = $this->input->get('iasal');
        $itujuan = $this->input->get('itujuan');        

        $data   = $this->mmaster->referensi(strtoupper($q), $iasal, $itujuan);

        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id, 
                'text'  => $row->i_document,
            );
        }
        echo json_encode($filter);
    }

    public function getdataitem()
    {
        header("Content-Type: application/json", true);
        $idreff    = $this->input->post('idreff');
        $ipengirim = $this->input->post('ipengirim');
        $jml = $this->mmaster->getdataitem($idreff, $ipengirim);
        $jmlbundling = $this->mmaster->getdatabundling($idreff, $ipengirim);
        $data = array(
            'datahead'   => $this->mmaster->getdataheader($idreff, $ipengirim)->row(),
            'jmlitem'    => $jml->num_rows(),
            'jmlbundling'    => $jmlbundling->num_rows(),
            'dataitem'   => $this->mmaster->getdataitem($idreff, $ipengirim)->result_array(),
            'databundling'   => $this->mmaster->getdatabundling($idreff, $ipengirim)->result_array(),
        );
        echo json_encode($data);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $is_rfid = $this->mmaster->is_rfid($this->id_company);

        $data = array(
            'folder'       => $this->global['folder'],
            'title'        => "Tambah " . $this->global['title'],
            'title_list'   => ' List ' . $this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagianpembuat()->result(),
            'number'        => "BBM-".date('ym')."-123456",
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode',TRUE),$this->input->post('ibagian',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $number = $this->mmaster->running_number($tgl, $ibagian);
        }
        echo json_encode($number);
    }

    public function generate_nomor_dokumen()
    {
        $number = "";

        if ($this->input->post('tgl', TRUE) != '') {
            $id_bagian = $this->input->post('ibagian');
            $number = $this->mmaster->generate_nomor_dokumen($id_bagian);
        }

        echo json_encode($number);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibonm        = $this->input->post('idocument', TRUE);
        $ikodemaster  = $this->input->post('ibagian', TRUE);

        /** konversi dari id bagian ke ibagian */
        if (intval($ikodemaster) >= 0) {
            $query_bagian = $this->get_bagian_by_id(($ikodemaster));
            $ikodemaster = $query_bagian->i_bagian;
        }

        $dbonm        = $this->input->post('ddocument', TRUE);
        if ($dbonm) {
            $tmp   = explode('-', $dbonm);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datebonm = $year . '-' . $month . '-' . $day;
        }

        $iasal            = $this->input->post('ipengirim', TRUE);
        $ireff            = $this->input->post('ireff', TRUE);
        $eremark          = $this->input->post('eremark', TRUE);
        $jml              = $this->input->post('jml', TRUE);

        $id_product       = $this->input->post('idproduct[]', TRUE);
        $id_marker    = $this->input->post('idmarker[]', TRUE);
        $id_color         = $this->input->post('idcolor[]', TRUE);
        $n_quantity       = $this->input->post('nquantity[]', TRUE);
        $n_quantitymasuk  = $this->input->post('nquantitymasuk[]', TRUE);
        $e_desc           = $this->input->post('edesc[]', TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $ibonm);
        $id = $this->mmaster->runningid();
        $this->mmaster->insertheader($id, $ibonm, $datebonm, $ikodemaster, $iasal, $ireff, $eremark);

        $no = 0;

        foreach ($id_product as $idproduct) {
            $idproduct           = $idproduct;
            $imarker             = $id_marker[$no];
            // $idcolor             = $id_color[$no];
            $idcolor             = null;
            $nquantity           = $n_quantity[$no];
            $nquantitymasuk      = $n_quantitymasuk[$no];
            $edesc               = $e_desc[$no];

            $this->mmaster->insertdetail($id, $ireff, $ibonm, $idproduct, $imarker, $idcolor, $nquantity, $nquantitymasuk, $edesc);

            $no++;
        }

        $id_product_wip = $this->input->post("id_product_wip[]");
        $i = 0;
        foreach ($id_product_wip as $id_product) {
            $id_material = $this->input->post("id_material[]")[$i];
            $v_gelar = $this->input->post("v_gelar[]")[$i];
            $v_set = $this->input->post("v_set[]")[$i];
            $n_quantity_bagus = str_replace(",", "", $this->input->post("n_quantity_bagus[]")[$i]);
            $n_quantity_rusak = str_replace(",", "", $this->input->post("n_quantity_rusak[]")[$i]);
            $n_quantity_terima_bagus = str_replace(",", "", $this->input->post("n_quantity_terima_bagus[]")[$i]);
            $n_quantity_terima_rusak = str_replace(",", "", $this->input->post("n_quantity_terima_rusak[]")[$i]);
            $this->mmaster->insert_item_detail($id, $id_product, $id_material, $n_quantity_rusak, $n_quantity_bagus, $n_quantity_terima_rusak, $n_quantity_terima_bagus, $v_gelar, $v_set);
            $i++;
        }

        $id_product_in_bundling = $this->input->post("id_product_in_bundling[]");
        $a = 0;
        foreach ($id_product_in_bundling as $id_product_item) {
            $id_product_bundling = $this->input->post("id_product_bundling[]")[$a];
            $n_qty_bundle_master = $this->input->post("n_qty_bundle_master[]")[$a];
            $n_qty_bundle_kirim = $this->input->post("n_qty_bundle_kirim[]")[$a];
            $n_qty_bundle_terima = $this->input->post("n_qty_bundle_terima[]")[$a];
            $this->mmaster->insert_bundling($id, $id_product_item, $id_product_bundling, $n_qty_bundle_kirim, $n_qty_bundle_terima, $n_qty_bundle_master);
            $a++;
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
                'kode'   => $ibonm,
                'id'     => $id,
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

        $id         = $this->uri->segment(4);
        $ibagian    = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);

        $is_rfid = $this->mmaster->is_rfid($this->id_company);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom, 
            'dto'        => $dto,
            'data'       => $this->mmaster->cek_data($id, $ibagian)->row(),
            'datadetail' => $this->mmaster->cek_datadetail($id, $ibagian)->result(),
            'databundling' => $this->mmaster->cek_databundling($id, $ibagian)->result(),
            'is_rfid' => $is_rfid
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

        $id           = $this->input->post('id', TRUE);
        $ibonm        = $this->input->post('idocument', TRUE);
        $ikodemaster  = $this->input->post('ibagian', TRUE);
        $dbonm        = $this->input->post('ddocument', TRUE);
        if ($dbonm) {
            $tmp   = explode('-', $dbonm);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datebonm = $year . '-' . $month . '-' . $day;
        }

        $iasal        = $this->input->post('ipengirim', TRUE);
        $ireff        = $this->input->post('ireff', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);

        $id_product       = $this->input->post('idproduct[]', TRUE);
        $id_marker    = $this->input->post('idmarker[]', TRUE);
        $id_color         = $this->input->post('idcolor[]', TRUE);
        $n_quantity       = $this->input->post('nquantity[]', TRUE);
        $n_quantitymasuk  = $this->input->post('nquantitymasuk[]', TRUE);
        $e_desc           = $this->input->post('edesc[]', TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $ibonm);
        $this->mmaster->updateheader($id, $ikodemaster, $ibonm, $datebonm, $eremark, $iasal, $ireff);
        $this->mmaster->deletedetail($id);
        $this->mmaster->deletebundling($id);

        $no = 0;
        foreach ($id_product as $idproduct) {
            $idproduct           = $idproduct;
            $imarker             = $id_marker[$no];
            $idcolor             = null;
            // $idcolor             = $id_color[$no];
            $nquantity           = $n_quantity[$no];
            $nquantitymasuk      = $n_quantitymasuk[$no];
            $edesc               = $e_desc[$no];

            $this->mmaster->insertdetail($id, $ireff, $ibonm, $idproduct, $imarker, $idcolor, $nquantity, $nquantitymasuk, $edesc);

            $no++;
        }

        $id_product_wip = $this->input->post("id_product_wip[]");
        $i = 0;
        foreach ($id_product_wip as $id_product) {
            $id_material = $this->input->post("id_material[]")[$i];
            $v_gelar = $this->input->post("v_gelar[]")[$i];
            $v_set = $this->input->post("v_set[]")[$i];
            $n_quantity_bagus = str_replace(",", "", $this->input->post("n_quantity_bagus[]")[$i]);
            $n_quantity_rusak = str_replace(",", "", $this->input->post("n_quantity_rusak[]")[$i]);
            $n_quantity_terima_bagus = str_replace(",", "", $this->input->post("n_quantity_terima_bagus[]")[$i]);
            $n_quantity_terima_rusak = str_replace(",", "", $this->input->post("n_quantity_terima_rusak[]")[$i]);
            $this->mmaster->insert_item_detail($id, $id_product, $id_material, $n_quantity_rusak, $n_quantity_bagus, $n_quantity_terima_rusak, $n_quantity_terima_bagus, $v_gelar, $v_set);
            $i++;
        }

        $id_product_in_bundling = $this->input->post("id_product_in_bundling[]");
        $a = 0;
        foreach ($id_product_in_bundling as $id_product_item) {
            $id_product_bundling = $this->input->post("id_product_bundling[]")[$a];
            $n_qty_bundle_master = $this->input->post("n_qty_bundle_master[]")[$a];
            $n_qty_bundle_kirim = $this->input->post("n_qty_bundle_kirim[]")[$a];
            $n_qty_bundle_terima = $this->input->post("n_qty_bundle_terima[]")[$a];
            $this->mmaster->insert_bundling($id, $id_product_item, $id_product_bundling, $n_qty_bundle_kirim, $n_qty_bundle_terima, $n_qty_bundle_master);
            $a++;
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
                'kode'   => $ibonm,
                'id'     => $id,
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

        $id         = $this->uri->segment(4);
        $ibagian    = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);

        $is_rfid = $this->mmaster->is_rfid($this->id_company);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'data'       => $this->mmaster->cek_data($id, $ibagian)->row(),
            'datadetail' => $this->mmaster->cek_datadetail($id, $ibagian)->result(),
            'databundling' => $this->mmaster->cek_databundling($id, $ibagian)->result(),
            'is_rfid' => $is_rfid
        );
        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function changestatus()
    {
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
            echo json_encode (false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $ibagian    = $this->uri->segment(5);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(6),
            'dto'        => $this->uri->segment(7),
            'data'       => $this->mmaster->cek_data($id, $ibagian)->row(),
            'datadetail' => $this->mmaster->cek_datadetail($id, $ibagian)->result(),
            'databundling' => $this->mmaster->cek_databundling($id, $ibagian)->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function get_bagian_by_id($id_bagian)
    {
        $query = $this->mmaster->get_bagian_by_id($id_bagian);

        return $query->row();
    }
    
}
/* End of file Cform.php */