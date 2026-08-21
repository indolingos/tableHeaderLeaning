<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '2050224';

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
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->doc_qe = $data[0]['doc_qe'];

        /*----------  Load Model Lama ----------*/
        $this->load->model('stbmaterialcutting/Mmaster_old', 'mmaster_old');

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

    public function tambah_kirim()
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

        $i_product_wip = $this->input->post('i_product_wip', TRUE);
        $i_material = $this->input->post('i_material', TRUE);
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => date('d-m-Y', strtotime($dfrom)),
            'dto'           => date('d-m-Y', strtotime($dto)),
            'i_product_wip' => $i_product_wip,
            'i_material'    => $i_material,
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist_schedule', $data);
    }

    /*----------  MEMBUKA FORM EDIT  ----------*/

    public function proses_kirim()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->input->post('ibagian', TRUE);
        $dfrom = $this->input->post('d_from', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('d_to', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $jml = $this->input->post('jml');
        $idx = $this->input->post('id');
        if ($idx) {
            $idx = int_to_string($idx);
        }
        $material = '';
        $wip = '';
        $typemk = '';
        $periode = '';
        $id = '';
        for ($i = 1; $i <= $jml; $i++) {
            $check = $this->input->post("chk$i");
            $id_material = $this->input->post("id_material$i");
            $id_product_wip = $this->input->post("id_product_wip$i");
            $id_type_makloon = $this->input->post("id_type_makloon$i");
            $i_periode = $this->input->post("i_periode$i");
            $id_schedule = $this->input->post("id$i");
            if ($check == 'on') {
                $material .= $id_material . ',';
                $wip .= $id_product_wip . ',';
                $typemk .= $id_type_makloon . ',';
                $id .= $id_schedule . "','";
                $periode .= $i_periode . "','";
            }
        }
        $id_material = substr($material, 0, -1);
        $id_product_wip = substr($wip, 0, -1);
        $id_type_makloon = substr($typemk, 0, -1);
        $id = "'" . substr($id, 0, -2);
        $i_periode = "'" . substr($periode, 0, -2);

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'number'     => "SJ-" . date('ym') . "-1234",
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),
            'bagian_receive' => $this->mmaster->bagian_receive_schedule(),
            'datadetail' => $this->mmaster->dataeditdetail_schedule($id_material, $id_product_wip, $ibagian, $i_periode, $idx)->result(),
            'ibagian'    => $this->mmaster->getbagbyid($ibagian)->row()
        );

        $this->Logger->write('Membuka Menu Tambah Dari ke Cutting ' . $this->global['title']);

        $cekBarcode = $this->db->query("SELECT f_barcode_roll, d_barcode_roll FROM public.company where id = '$this->id_company'")->row();

        if ($cekBarcode->f_barcode_roll == 't' && date('Y-m-d') >= $cekBarcode->d_barcode_roll) {
            $this->load->view($this->global['folder'] . '/vformadd_schedule_new', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformadd_schedule', $data);
        }
    }

    public function getDataBarcode()
    {
        $kode_barcode = $this->input->post('kodebarcode');
        $id_barcode = $this->db->query("select * from reconvert_barcode_roll('$kode_barcode')")->row()->reconvert_barcode_roll;
        
        $dataBarcode = $this->db->query("
            select
                a.id, a.i_material as i_material_barcode,
                a.n_qty_prod,
                b.e_satuan_name,
                c.qty_sisa as sisa
            from tm_btb_barcode a
            inner join tr_satuan b on a.i_satuan_code_prod = b.i_satuan_code and a.id_company = b.id_company
            left join f_stock_btb_barcode($this->id_company) c on c.id_barcode = a.id
            where a.id = $id_barcode
        ")->row();

        echo json_encode($dataBarcode);
        
    }

    /*----------        GET BAGIAN         ----------*/
    public function getbag()
    {
        $idmaterial = $this->input->post('idmaterial');
        $idproductwip = $this->input->post('idproductwip');
        $idtypemakloon = $this->input->post('idtypemakloon');
        // $stridtypemakloon = implode(',', $idtypemakloon);
        $query = $this->mmaster->getbag(/* $idmaterial, $idproductwip *//* $stridtypemakloon */);
        if ($query->num_rows() > 0) {
            $c = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .= "<option value=" . $row->id . " >" . $row->e_bagian_name . "</option>";
            }
            $kop = "<option value=\"\"> -- Pilih Bagian -- " . $c . "</option>";
            echo json_encode(
                array(
                    'kop' => $kop
                )
            );
        } else {
            $kop = "<option value=\"\">Data Kosong</option>";
            echo json_encode(
                array(
                    'kop'    => $kop,
                    'kosong' => 'kopong'
                )
            );
        }
    }

    /*----------  DAFTAR DATA MASUK INTERNAL  ----------*/

    public function data_schedule()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        echo $this->mmaster->data_schedule($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        $date = $this->input->post('tgl', TRUE);
        if ($date != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($date)), $this->input->post('i_bagian', TRUE), $this->input->post('i_bagian_receive'));
        }
        echo json_encode($number);
    }

    /*----------  DETAIL ITEM REFERENSI  ----------*/

    public function get_stock()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'detail' => $this->mmaster->get_stock($this->input->post('id_material', TRUE), $this->input->post('dfrom', TRUE), $this->input->post('dto', TRUE), $this->input->post('i_bagian', TRUE))->result_array(),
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
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_bagian_receive = $this->input->post('i_bagian_receive', TRUE);
        $id_company_receive = $this->input->post('id_company_receive', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $jml = $this->input->post('jml', TRUE);
        $id = '';
        $i_document = $this->mmaster->runningnumber(format_ym($d_document), $i_bagian, $i_bagian_receive);

        $barcodeData = json_decode($this->input->post('barcode_json'), true);
        
        if ($i_bagian != '' && $i_bagian_receive != '' && $i_document != ''  && $d_document != '') {
            $this->db->trans_begin();
            $id = $this->mmaster->simpan($i_document, $d_document, $i_bagian, $i_bagian_receive, $e_remark);
            for ($i = 1; $i <= $jml; $i++) {
                $id_fccutting_material_new   = $this->input->post('id_forecast' . $i, TRUE);
                $n_quantity_fc    = $this->input->post('n_quantity_fc' . $i, TRUE);
                $n_quantity    = $this->input->post('n_quantity' . $i, TRUE);
                $n_quantity_kebutuhan    = $this->input->post('n_quantity_kebutuhan' . $i, TRUE);
                $n_quantity_hasil_gelar    = $this->input->post('n_quantity_hasil_gelar' . $i, TRUE);
                $e_remark_item = $this->input->post('e_remark_item' . $i, TRUE);
                $n_quantity_gelaran = $this->input->post('n_gelaran' . $i, TRUE);

                $barcode = isset($barcodeData[$id_fccutting_material_new]) ? $barcodeData[$id_fccutting_material_new] : [];
                
                if (($id_fccutting_material_new != '' || $id_fccutting_material_new != null) && $n_quantity > 0) {
                    $this->mmaster->simpandetail($id, $id_fccutting_material_new, $n_quantity_fc, $n_quantity_kebutuhan, $n_quantity_hasil_gelar, $n_quantity, $e_remark_item, $n_quantity_gelaran, $barcode);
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
            'number'     => "SJ-" . date('ym') . "-1234",
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'bagian_receive' => $this->mmaster->bagian_receive_schedule(),
            'data'       => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $cekBarcode = $this->db->query("SELECT f_barcode_roll, d_barcode_roll FROM public.company where id = '$this->id_company'")->row();

        if ($cekBarcode->f_barcode_roll == 't' && date('Y-m-d') >= $cekBarcode->d_barcode_roll) {
            $this->load->view($this->global['folder'] . '/vformedit_new', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformedit', $data);
        }
    }

    /*----------  UPDATE DATA  ----------*/

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id_document', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_bagian_receive = $this->input->post('i_bagian_receive', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $jml = $this->input->post('iter', TRUE);
        if ($id != '' && $i_bagian != '' && $i_bagian_receive != '' && $i_document != ''  && $d_document != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update($id, $i_document, $d_document, $i_bagian, $i_bagian_receive, $e_remark);
            $this->mmaster->delete($id);
            for ($i = 1; $i <= $jml; $i++) {
                $id_fccutting_material_new   = $this->input->post('id_forecast_cutting' . $i, TRUE);
                $n_quantity_fc    = $this->input->post('n_quantity_fc' . $i, TRUE);
                $n_quantity    = $this->input->post('n_quantity' . $i, TRUE);
                $n_quantity_kebutuhan    = $this->input->post('n_quantity_kebutuhan' . $i, TRUE);
                $n_quantity_hasil_gelar    = $this->input->post('n_quantity_hasil_gelar' . $i, TRUE);
                $e_remark_item = $this->input->post('e_remark_item' . $i, TRUE);
                $n_quantity_gelaran = $this->input->post('n_gelaran' . $i, TRUE);
                // echo '<pre>';
                // var_dump($id, $id_fccutting_material_new, $n_quantity_fc, $n_quantity_kebutuhan, $n_quantity_hasil_gelar, $n_quantity, $e_remark_item, $n_quantity_gelaran);
                // echo '</pre>'; die();
                // if (($id_fccutting_material_new != '' && $id_fccutting_material_new != null) && $n_quantity > 0) {
                //     $this->mmaster->simpandetail($id, $id_fccutting_material_new, $n_quantity_fc, $n_quantity_kebutuhan, $n_quantity_hasil_gelar, $n_quantity, $e_remark_item, $n_quantity_gelaran);
                // }

                // sementara tidak pake kondisi, karena sering hilang
                if (($id_fccutting_material_new != '' || $id_fccutting_material_new != null) && $n_quantity > 0) {
                    $this->mmaster->simpandetail($id, $id_fccutting_material_new, $n_quantity_fc, $n_quantity_kebutuhan, $n_quantity_hasil_gelar, $n_quantity, $e_remark_item, $n_quantity_gelaran);
                }
            }
            /* die; */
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
        // $this->load->view('pesan2', $data);
    }

    public function update_new()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id_document', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_bagian_receive = $this->input->post('i_bagian_receive', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $jml = $this->input->post('iter', TRUE);
        $barcodeData = json_decode($this->input->post('barcode_json'), true);
        
        if ($id != '' && $i_bagian != '' && $i_bagian_receive != '' && $i_document != ''  && $d_document != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update($id, $i_document, $d_document, $i_bagian, $i_bagian_receive, $e_remark);

            // DELETE BARCODE
            for ($i = 1; $i <= $jml; $i++) {
                $id_item = $this->input->post('id_item' . $i, TRUE);
                if ($id_item) {
                    $this->mmaster->deleteBarcode($id_item);
                }
            }

            // DELETE ITEM
            $this->mmaster->delete($id);

            // INSERT ITEM & BARCODE
            for ($i = 1; $i <= $jml; $i++) {
                $id_fccutting_material_new   = $this->input->post('id_forecast_cutting' . $i, TRUE);
                $n_quantity_fc    = $this->input->post('n_quantity_fc' . $i, TRUE);
                $n_quantity    = $this->input->post('n_quantity' . $i, TRUE);
                $n_quantity_kebutuhan    = $this->input->post('n_quantity_kebutuhan' . $i, TRUE);
                $n_quantity_hasil_gelar    = $this->input->post('n_quantity_hasil_gelar' . $i, TRUE);
                $e_remark_item = $this->input->post('e_remark_item' . $i, TRUE);
                $n_quantity_gelaran = $this->input->post('n_gelaran' . $i, TRUE);

                $barcode = isset($barcodeData[$id_fccutting_material_new]) ? $barcodeData[$id_fccutting_material_new] : [];
                
                if (($id_fccutting_material_new != '' || $id_fccutting_material_new != null) && $n_quantity > 0) {
                    $this->mmaster->simpandetail($id, $id_fccutting_material_new, $n_quantity_fc, $n_quantity_kebutuhan, $n_quantity_hasil_gelar, $n_quantity, $e_remark_item, $n_quantity_gelaran, $barcode);
                }
            }
            /* die; */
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
            'data'       => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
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
            'data'       => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {
        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $statusparam = $this->input->post('statusparam', true);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            
            if ($this->i_level != $awal->i_level) {
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!'
                ]);
                return;
            }
            
            $cekStokMaterial = $this->mmaster->cekStokMaterial($id);

            if ($cekStokMaterial['result'] == false) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => $cekStokMaterial['message']
                ]);
                return;
            }

            $cekStokBarcode = $this->mmaster->cekStokBarcode($id);

            if ($cekStokBarcode['result'] == false) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => $cekStokBarcode['message']
                ]);
                return;
            }
        }

        if ($statusparam != null && $statusparam != '') {
            return $this->changestatus_old();
        }

        $this->db->trans_begin();
        
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => '' 
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => '' 
            ]);
        }
    }

    public function data_example()
    {
        header('Content-type: application/json; charset=utf-8');
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        // var_dump($search, $offset, $limit);

        $data = [];
        $rows = $this->mmaster->data_example($search, $offset, $limit)->num_rows();
        $query = $this->mmaster->data_example_limit($search, $offset, $limit);
        $detail = [];
        if ($query->num_rows() > 0)
            foreach ($query->result() as $key) {
                $detail[] = array(
                    'id'   => $key->id,
                    'name' => $key->e_product_wipname,
                    "qty" => floor($key->n_quantity)
                );
            }
        $data = array(
            'total'   => $rows,
            'totalNotFiltered' => $rows,
            "rows" => $detail,
        );
        // echo json_encode($data, JSON_PRETTY_PRINT);
        echo json_encode($data);
        // var_dump($this->mmaster->data_example($this->i_menu, $this->global['folder'], $dfrom, $dto));
        // echo $this->mmaster->data_example($this->i_menu, $this->global['folder'], $dfrom, $dto);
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

        $_data = $this->mmaster->dataedit_print($id)->row();
        // $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $_data,
            'datadetail' => $this->mmaster->dataeditdetail_print($id, $ibagian)->result(),
            'company' => $this->mmaster->session_company()->row(),
            // 'no_urut' => $no_urut,
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function generate_nomor_urut_cetak($i_document = null, $i_bagian = null)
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

    public function data_fccutting()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        $i_tujuan = $this->input->post('i_tujuan', TRUE);
        if ($i_tujuan == '') {
            $i_tujuan = $this->uri->segment(6);
        }
        $id_referensi_fc = $this->input->post('id_referensi_fc', TRUE);
        if ($id_referensi_fc == '') {
            $id_referensi_fc = decrypt_url($this->uri->segment(7));
        }

        echo $this->mmaster->data_fccutting($this->i_menu, $this->global['folder'], $dfrom, $dto, $i_tujuan, $id_referensi_fc);
    }

    public function cetak_sheet()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        $_data = $this->mmaster->dataedit_print($id)->row();

        $_result = [];
        $query = $this->mmaster->dataeditdetail_print_sheet($id, $ibagian);
        // $query = $this->mmaster->dataeditdetail($id, $ibagian);

        foreach ($query->result() as $row) {

            if (isset($_result[$row->id_product_wip])) {
                $_result[$row->id_product_wip]['detail'][] = $row;

                // hitung unik material
                $i_material_values = array_column($_result[$row->id_product_wip]['detail'], 'i_material');
                $unique_materials = array_unique($i_material_values);

                $_result[$row->id_product_wip]['header']['jumlah_jenis_material'] = count($unique_materials);
                continue;
            }

            $__header = [
                'i_product_wip' => $row->i_product_wip,
                'e_product_wipname' => $row->e_product_wipname,
                'e_color_name' => $row->e_color_name,
                'jumlah_jenis_material' => 1
            ];
            $__detail = [$row];

            $_result[$row->id_product_wip] = [
                'header' => $__header,
                'detail' => $__detail
            ];
        }

        // echo '<pre>';print_r($_result);echo '</pre>'; die();

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $_data,
            'datadetail' => $_result,
            'company' => $this->mmaster->session_company()->row(),
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint_sheet', $data);
    }

    public function get_v_gelar()
    {
        header("Content-Type: application/json", true);

        $id_product_wip = $this->input->post('id_product_wip');
        $id_material = $this->input->post('id_material');

        $result = [
            'v_gelar' => $this->mmaster->get_v_gelar($id_product_wip, $id_material)
        ];

        echo json_encode($result);
    }

    /** 
     * 
     * fungsi stbmaterial cutting lama
     * 
     */

    public function view_old()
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
            'bagian'     => $this->mmaster_old->bagian(),
            'data'       => $this->mmaster_old->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster_old->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview_old', $data);
    }

    public function edit_old()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'number'     => "SJ-" . date('ym') . "-1234",
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster_old->bagian(),
            'bagian_receive' => $this->mmaster_old->bagian_receive_schedule(),
            'data'       => $this->mmaster_old->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster_old->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
            'is_old' => 't'
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit_old', $data);
    }

    public function changestatus_old()
    {
        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!'
                ]);
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster_old->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => '' 
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => '' 
            ]);
        }
    }

    public function update_old()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id_document', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_bagian_receive = $this->input->post('i_bagian_receive', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        $jml = $this->input->post('jml', TRUE);
        if ($id != '' && $i_bagian != '' && $i_bagian_receive != '' && $i_document != ''  && $d_document != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster_old->update($id, $i_document, $d_document, $i_bagian, $i_bagian_receive, $e_remark);
            $this->mmaster_old->delete($id);
            for ($i = 1; $i <= $jml; $i++) {
                $id_material   = $this->input->post('id_material' . $i, TRUE);
                $id_product_wip   = $this->input->post('id_product_wip' . $i, TRUE);
                $n_quantity    = $this->input->post('n_quantity' . $i, TRUE);
                $e_remark_item = $this->input->post('e_remark_item' . $i, TRUE);
                $v_gelar = $this->input->post('v_gelar' . $i, TRUE);
                $id_forecast_cutting = $this->input->post('id_forecast_cutting' . $i, TRUE);

                if (($id_material != '' || $id_material != null) && ($id_product_wip != '' || $id_product_wip != null) && $n_quantity > 0) {
                    $this->mmaster_old->simpandetail($id, $id_material, $id_product_wip, $n_quantity, $e_remark_item, $v_gelar, $id_forecast_cutting);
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

    public function approval_old()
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
            'bagian'     => $this->mmaster_old->bagian(),
            'data'       => $this->mmaster_old->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster_old->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
            'is_old' => 't'
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove_old', $data);
    }

    public function cetak_old()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        $_data = $this->mmaster_old->dataedit_print($id)->row();
        $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster_old->bagian(),
            'data'       => $_data,
            'datadetail' => $this->mmaster_old->dataeditdetail_print($id, $ibagian)->result(),
            'company' => $this->mmaster_old->session_company()->row(),
            'no_urut' => $no_urut,
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint_old', $data);
    }

    public function cetak_sheet_old()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        $_data = $this->mmaster_old->dataedit_print($id)->row();

        $_result = [];
        $query = $this->mmaster_old->dataeditdetail_print_sheet($id, $ibagian);
        // $query = $this->mmaster_old->dataeditdetail($id, $ibagian);

        foreach ($query->result() as $row) {

            if (isset($_result[$row->id_product_wip])) {
                $_result[$row->id_product_wip]['detail'][] = $row;

                // hitung unik material
                $i_material_values = array_column($_result[$row->id_product_wip]['detail'], 'i_material');
                $unique_materials = array_unique($i_material_values);

                $_result[$row->id_product_wip]['header']['jumlah_jenis_material'] = count($unique_materials);
                continue;
            }

            $__header = [
                'i_product_wip' => $row->i_product_wip,
                'e_product_wipname' => $row->e_product_wipname,
                'e_color_name' => $row->e_color_name,
                'jumlah_jenis_material' => 1
            ];
            $__detail = [$row];

            $_result[$row->id_product_wip] = [
                'header' => $__header,
                'detail' => $__detail
            ];
        }

        // echo '<pre>';print_r($_result);echo '</pre>'; die();

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster_old->bagian(),
            'data'       => $_data,
            'datadetail' => $_result,
            'company' => $this->mmaster_old->session_company()->row(),
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint_sheet_old', $data);
    }

    public function cetak_khc()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        $_data = $this->mmaster->dataedit_print($id)->row();
        $_result = $this->mmaster->dataeditdetail_print_khc($id);

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $_data,
            'datadetail' => $_result,
            'company' => $this->mmaster->session_company()->row(),
        ];

        $this->Logger->write('Cetak KHC ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint_khc', $data);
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