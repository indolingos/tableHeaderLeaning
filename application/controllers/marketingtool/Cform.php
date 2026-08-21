<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '21105';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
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
        $this->load->library('upload');
        $this->load->helper('download');

        $this->load->model($this->global['folder'].'/mmaster');
    }  

    public function index(){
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
            // 'dfrom'     => $dfrom,
            // 'dto'       => $dto,
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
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

    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $idcompany = $this->session->userdata('id_company');
        $kodesales = $this->mmaster->kodesalesman()->result();
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'bagian'        => $this->mmaster->bagian()->result(),
            'kodecustomer'      => $this->mmaster->kodecustomer()->result(),
            'kodesalesman'  => $kodesales,
            'mkt_jenis'            => $this->mmaster->mkt_jenis(),
            'number'        => "MKT-".date('ym')."-000001",
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            // 'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function mkt_jenis_promo()
	{
		$mkt_jenis_promo = $this->mmaster->mkt_jenis_promo()->result();
		echo json_encode($mkt_jenis_promo);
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
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    /** Get Data Marketing Type */
	public function get_mkt_type()
	{
		$filter = [];
		$data = $this->mmaster->get_mkt_type(str_replace("'", "", $this->input->get('q')));
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->i_mkt_type,
				'text' => /* $row->i_mkt_type_id . ' - ' .  */ $row->e_mkt_name,
			);
		}
		echo json_encode($filter);
	}

	/** Get Data Loyalitas Type */
	public function get_loyalitas_type()
	{
		$filter = [];
		$data = $this->mmaster->get_loyalitas_type(str_replace("'", "", $this->input->get('q')));
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->i_mkt_type,
				'text' => /* $row->i_mkt_type_id . ' - ' .  */ $row->e_mkt_name,
			);
		}
		echo json_encode($filter);
	}

	/** Get Data Promo Evidence Type */
	public function get_promo_type_evidence()
	{
		$filter = [];
		$data = $this->mmaster->get_promo_type_evidence(str_replace("'", "", $this->input->get('q')));
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->i_mkt_type,
				'text' => /* $row->i_mkt_type_id . ' - ' .  */ $row->e_mkt_name . ' - (' . $row->e_remark . ')',
			);
		}
		echo json_encode($filter);
	}

    public function simpan(){
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $folder     = $this->global['folder'];
        $ibagian     = $this->input->post('ibagian', TRUE);
        $dok_mkt  = $this->input->post('dok_mkt', TRUE);
        $dmkt      = formatYMD($this->input->post('dmkt', TRUE));
        
        $kode_customer      = $this->input->post('kode_customer', TRUE);
        $kode_salesman      = $this->input->post('kode_salesman', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $id           = $this->mmaster->runningid();

        /* Proses Upload Coy */
        $input_files = $_FILES;
        $arr_attach_mkttools1 = [];
        $arr_attach_mkttools2 = [];
        if(isset($input_files['attachment_mkttools1'])) {
            $attach_mkttools1 = $input_files['attachment_mkttools1'];
            $data1 = $this->upload_process($attach_mkttools1);
            if(!$data1['status']) {
                $data = array(
                    'sukses' => false,
                    'kode'   => $data1['data'],
                );
                echo json_encode($data);
                return;
            }
            array_push($arr_attach_mkttools1, $data1['data']);
        }
        
        if(isset($input_files['attachment_mkttools2'])) {
            $attach_mkttools2 = $input_files['attachment_mkttools2'];
            $data2 = $this->upload_process($attach_mkttools2);
            if(!$data2['status']) {
                $data = array(
                    'sukses' => false,
                    'kode'   => $data2['data'],
                );
                echo json_encode($data);
                return;
            }
            array_push($arr_attach_mkttools2, $data2['data']);
        }

        $attachArr1 = "{".to_pg_array($arr_attach_mkttools1)."}";
        $attachArr2 = "{".to_pg_array($arr_attach_mkttools2)."}";

        $ym = date('ym', strtotime($dmkt));
        $Y = date('Y', strtotime($dmkt));

        $i_document = $this->mmaster->runningnumber($ym, $Y, $ibagian);

        $mkt_jenis = $this->input->post('mkt_jenis');
        $v_biaya_eta = str_replace(",", "", $this->input->post('v_biaya_eta'));
        $id_mkt_type = '';
        if($mkt_jenis == 1) {
            $id_mkt_type = $this->input->post('id_loyalitas_type');
            $n_mkt_condition = $v_biaya_eta;
            $data = [
                'id_loyalitas_type'      => $id_mkt_type,
            ];
        } else if($mkt_jenis == 2) {
            $id_promo_type = $this->input->post('id_promo_type');
            $n_diskon = str_replace(",", "", $this->input->post('n_diskon'));
            $data = [
                'id_promo_type'          => $id_promo_type,
                'n_diskon_request'       => $n_diskon,
                'v_target'               => str_replace(",", "", $this->input->post('v_target')),
                'id_promo_type_evidence' => $this->input->post('id_promo_type_evidence'),
            ];
            $id_mkt_type = $id_promo_type;
            if($id_promo_type == 2) {
                $n_mkt_condition = $n_diskon;
            } else {
                $n_mkt_condition = $v_biaya_eta;
            }
        } else {
            $id_mkt_type = $this->input->post('id_mkt_type');
            $n_mkt_condition = $v_biaya_eta;
            $data = [
                'id_mkt_type'           => $id_mkt_type,
                'n_panjang'             => str_replace(",", "", $this->input->post('n_panjang')),
                'n_lebar'               => str_replace(",", "", $this->input->post('n_lebar')),
                'n_tinggi'              => str_replace(",", "", $this->input->post('n_tinggi')),
                'e_ukuran_lainnya'      => str_replace(",", "", $this->input->post('e_ukuran_lainnya')),
                'n_qty'                 => str_replace(",", "", $this->input->post('n_qty')),
            ];
        }

        $header = array(
            'id_company'             => $this->id_company,
            'id'                     => $id,
            'id_bagian'              => $ibagian,
            'i_document'             => $i_document,
            'd_document'             => $dmkt,
            'id_customer'            => $kode_customer,
            'id_sales'               => $kode_salesman,
            'id_mkt_jenis'           => $mkt_jenis,
            'v_biaya_eta'            => $v_biaya_eta,
            'e_remark'               => $eremark,
            'e_attach1'              => $attachArr1,
            'e_attach2'              => $attachArr2,
        );

        $header = array_merge($header, $data);

        $this->db->trans_begin();
        $this->mmaster->insertheader($header);
        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,
            );
        }else{
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$dok_mkt);
            $this->mmaster->delete_insert_menu_approve($id, $mkt_jenis, $id_mkt_type, $n_mkt_condition);
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $dok_mkt,
                'id'     => $id,
            );
        }
        echo json_encode($data);
    }

    public function upload_process($attach)
	{
		$config = [
			'upload_path'	=> FCPATH . '/import/marketingtool/',
			'allowed_types' => 'jpg|png|jpeg|doc|docx|xls|xlsx|pdf',
			'max_size'		=> 2000
		];
		$data = [];
		for($key = 0; $key < count($attach['name']); $key++) {
            if($attach['error'][$key] !== 1 && $attach['size'][$key] > 0) {
                $random_str = bin2hex(random_bytes(8));
                $image = str_replace(' ', '_', $attach['name'][$key]);
                $filename = time().$random_str.'.'.strtolower(pathinfo($image, PATHINFO_EXTENSION));
                $_FILES['file']['name']= $image;
                $_FILES['file']['type']= $attach['type'][$key];
                $_FILES['file']['tmp_name']= $attach['tmp_name'][$key];
                $_FILES['file']['error']= $attach['error'][$key];
                $_FILES['file']['size']= $attach['size'][$key];
                $config['file_name'] = $filename;

                $this->upload->initialize($config);
                if (!$this->upload->do_upload('file')) {
                    return [
                        'status' => false,
                        'data' => $this->upload->error_msg[0]
                    ];
                } else {
                    $this->upload->data();
                    @chmod(FCPATH . '/import/marketingtool/' . $filename, 0777);
                    array_push($data, $filename);
                }
            }
		}
		return [
            'status' => true,
            'data' => $data
        ];
	}

    public function edit(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $id        = $this->uri->segment(4);
        $idcompany = $this->session->userdata('id_company');
        $kodesales = $this->mmaster->kodesalesman()->result();
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'kodecustomer'      => $this->mmaster->kodecustomer()->result(),
            'kodesalesman'  => $kodesales,
            'mkt_jenis'            => $this->mmaster->mkt_jenis(),
            'mkt_jenis_promo'            => $this->mmaster->mkt_jenis_promo(),
            'data'          => $this->mmaster->cek_data($id)->row(),
            'number'        => "MKT-".date('ym')."-000001",
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update(){
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $folder     = $this->global['folder'];
        $ibagian     = $this->input->post('ibagian', TRUE);
        $dok_mkt  = $this->input->post('dok_mkt', TRUE);
        $dmkt      = formatYMD($this->input->post('dmkt', TRUE));
        
        $kode_customer      = $this->input->post('kode_customer', TRUE);
        $kode_salesman      = $this->input->post('kode_salesman', TRUE);
        // $id_salesman_upline      = $this->input->post('id_salesman_upline', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $id           = $this->input->post('id', TRUE);

        /* Proses Upload Coy */
        $input_files = $_FILES;
        $arr_attach_mkttools1 = [];
        $arr_attach_mkttools2 = [];

        $foverwrite1      = $this->input->post('foverwrite1', TRUE);
        $foverwrite2      = $this->input->post('foverwrite2', TRUE);

        $old_attachment_mkttools1      = $this->input->post('old_attachment_mkttools1', TRUE);
        $old_attachment_mkttools2      = $this->input->post('old_attachment_mkttools2', TRUE);

        $old_attachment_mkttools1 = trim($old_attachment_mkttools1, '{}');
        $old_attachment_mkttools1 = $old_attachment_mkttools1 !== '' ? explode(',', $old_attachment_mkttools1) : [];
        if($foverwrite1 == 'on') {
            foreach(@$old_attachment_mkttools1 as $tai) {
                if(file_exists(FCPATH. '/import/marketingtool/' . $tai)) {
                    unlink(FCPATH. '/import/marketingtool/' . $tai);
                }
            }
        } else {
            $arr_attach_mkttools1 = array_merge(...array_filter([$old_attachment_mkttools1, $arr_attach_mkttools1], function($a) {
                return count($a) > 0; // hanya ambil array yang tidak kosong
            }));
        }

        $old_attachment_mkttools2 = trim($old_attachment_mkttools2, '{}');
        $old_attachment_mkttools2 = $old_attachment_mkttools2 !== '' ? explode(',', $old_attachment_mkttools2) : [];
        if($foverwrite2 == 'on') {
            foreach(@$old_attachment_mkttools2 as $tai) {
                if(file_exists(FCPATH. '/import/marketingtool/' . $tai)) {
                    unlink(FCPATH. '/import/marketingtool/' . $tai);
                }
            }
        } else {
            $arr_attach_mkttools2 = array_merge(...array_filter([$old_attachment_mkttools2, $arr_attach_mkttools2], function($a) {
                return count($a) > 0; // hanya ambil array yang tidak kosong
            }));
        }
        
        if(isset($input_files['attachment_mkttools1'])) {
            $attach_mkttools1 = $input_files['attachment_mkttools1'];
            $data1 = $this->upload_process($attach_mkttools1);
            if(!$data1['status']) {
                $data = array(
                    'sukses' => false,
                    'kode'   => $data1['data'],
                );
                echo json_encode($data);
                return;
            }
            if(count($data1['data']) > 0) {
                array_push($arr_attach_mkttools1, $data1['data']);
            }
        }
        
        if(isset($input_files['attachment_mkttools2'])) {
            $attach_mkttools2 = $input_files['attachment_mkttools2'];
            $data2 = $this->upload_process($attach_mkttools2);
            if(!$data2['status']) {
                $data = array(
                    'sukses' => false,
                    'kode'   => $data2['data'],
                );
                echo json_encode($data);
                return;
            }
            if(count($data2['data']) > 0) {
                array_push($arr_attach_mkttools2, $data2['data']);
            }
        }

        $attachArr1 = "{".to_pg_array($arr_attach_mkttools1)."}";
        $attachArr2 = "{".to_pg_array($arr_attach_mkttools2)."}";

        $ym = date('ym', strtotime($dmkt));
        $Y = date('Y', strtotime($dmkt));

        // $i_document = $this->mmaster->runningnumber($ym, $Y, $ibagian);

        $mkt_jenis = $this->input->post('mkt_jenis');
        $v_biaya_eta = str_replace(",", "", $this->input->post('v_biaya_eta'));
        $id_mkt_type = '';
        if($mkt_jenis == 1) {
            $id_mkt_type = $this->input->post('id_loyalitas_type');
            $n_mkt_condition = $v_biaya_eta;
            $data = [
                'id_loyalitas_type'      => $id_mkt_type,

                /* kosongkan promo */
                'id_promo_type'          => null,
                'n_diskon_request'       => null,
                'v_target'               => null,
                'id_promo_type_evidence' => null,

                /* kosongkan marketing tool */
                'id_mkt_type'           => null,
                'n_panjang'             => null,
                'n_lebar'               => null,
                'n_tinggi'              => null,
                'e_ukuran_lainnya'      => null,
                'n_qty'                 => null,
            ];
        } else if($mkt_jenis == 2) {
            $id_promo_type = $this->input->post('id_promo_type');
            $n_diskon = str_replace(",", "", $this->input->post('n_diskon'));
            $data = [
                'id_promo_type'          => $id_promo_type,
                'n_diskon_request'       => $n_diskon,
                'v_target'               => str_replace(",", "", $this->input->post('v_target')),
                'id_promo_type_evidence' => $this->input->post('id_promo_type_evidence'),

                /* kosongkan loyalitas */
                'id_loyalitas_type'      => null,

                /* kosongkan marketing tool */
                'id_mkt_type'           => null,
                'n_panjang'             => null,
                'n_lebar'               => null,
                'n_tinggi'              => null,
                'e_ukuran_lainnya'      => null,
                'n_qty'                 => null,
            ];
            $id_mkt_type = $id_promo_type;
            if($id_promo_type == 2) {
                $n_mkt_condition = $n_diskon;
            } else {
                $n_mkt_condition = $v_biaya_eta;
            }
        } else {
            $id_mkt_type = $this->input->post('id_mkt_type');
            $n_mkt_condition = $v_biaya_eta;
            $data = [
                'id_mkt_type'           => $id_mkt_type,
                'n_panjang'             => str_replace(",", "", $this->input->post('n_panjang')),
                'n_lebar'               => str_replace(",", "", $this->input->post('n_lebar')),
                'n_tinggi'              => str_replace(",", "", $this->input->post('n_tinggi')),
                'e_ukuran_lainnya'      => str_replace(",", "", $this->input->post('e_ukuran_lainnya')),
                'n_qty'                 => str_replace(",", "", $this->input->post('n_qty')),


                /* kosongkan loyalitas */
                'id_loyalitas_type'      => null,


                /* kosongkan promo */
                'id_promo_type'          => null,
                'n_diskon_request'       => null,
                'v_target'               => null,
                'id_promo_type_evidence' => null,
            ];
        }

        $header = array(
            'id_company'             => $this->id_company,
            'id'                     => $id,
            'id_bagian'              => $ibagian,
            'i_document'             => $dok_mkt,
            'd_document'             => $dmkt,
            'id_customer'            => $kode_customer,
            'id_sales'               => $kode_salesman,
            'id_mkt_jenis'           => $mkt_jenis,
            'v_biaya_eta'            => $v_biaya_eta,
            'e_remark'               => $eremark,
            'e_attach1'              => $attachArr1,
            'e_attach2'              => $attachArr2,
        );

        $header = array_merge($header, $data);

        $this->db->trans_begin();
        $this->mmaster->updateheader($id, $header); 
        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
                $data = array(
                    'sukses'    => false,
                    
                );
        }else{
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$dok_mkt);
            $this->mmaster->delete_insert_menu_approve($id, $mkt_jenis, $id_mkt_type, $n_mkt_condition);
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $dok_mkt,
                'id'     => $id,
            );
        }
        echo json_encode($data);
    }

    public function changestatus()
    {

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data_mkt_approve($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            $hasDept = !empty($awal->i_departement);
            if($hasDept) {
                if ($this->i_level != $awal->i_level && $this->i_departement != $awal->i_departement) {
                    echo json_encode('level_departement');
                    return;
                }
            } else {
                if ($this->i_level != $awal->i_level) {
                    echo json_encode('level_departement');
                    return;
                }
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

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $dfrom      = $this->uri->segment(5);
        $dto        = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');
        // $idtypespb  = $this->uri->segment(8);

        $kodesales = $this->mmaster->kodesalesman()->result();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'kodecustomer'      => $this->mmaster->kodecustomer()->result(),
            'kodesalesman'  => $kodesales,
            'mkt_jenis'            => $this->mmaster->mkt_jenis(),
            'mkt_jenis_promo'            => $this->mmaster->mkt_jenis_promo(),
            'data'          => $this->mmaster->cek_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function view(){
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $idcompany  = $this->session->userdata('id_company');
        $kodesales = $this->mmaster->kodesalesman()->result();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'kodecustomer'      => $this->mmaster->kodecustomer()->result(),
            'kodesalesman'  => $kodesales,
            'mkt_jenis'            => $this->mmaster->mkt_jenis(),
            'mkt_jenis_promo'            => $this->mmaster->mkt_jenis_promo(),
            'data'          => $this->mmaster->cek_data($id)->row(),    
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function cetak()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment('4');

        require_once Thirdparty . 'tcpdf/tcpdf.php';

        $pdf = new \TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);

		$pdf->setTitle('Print Marketing Tool');
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);
		$pdf->setDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		$pdf->setMargins(7, 8, 8);
		$pdf->setAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		$pdf->setFontSubsetting(true);
		$pdf->setFont('dejavusans', '', 7, '', true);
		$pdf->AddPage();

		$data = [
			'id'    => $id,
			'isi'     => $this->mmaster->bacaprint($id),
			'year'    => $this->mmaster->getyear($id),
			'netto'   => $this->mmaster->nettolast3y($id),
			'ytarget' => $this->mmaster->targetlast3y($id),
			'biayath' => $this->mmaster->biayath($id),
			'mtarget' => $this->mmaster->targetmlast3y($id)
		];

		$html = $this->load->view($this->global['folder'].'/vformprint1', $data, true);
		$data2 = [
			'id'    => $id,
			'history' => $this->mmaster->history($id)
		];

		$html2 = $this->load->view($this->global['folder'].'/vformprint2', $data2, true);

		$pdf->writeHTMLCell(140 , '', '', '', $html  , false, 0, 0, true, '' , true);
		$pdf->writeHTMLCell(140 , '', '', '', $html2 , false, 0, 0, true, '' , true);

        if (ob_get_length()) ob_end_clean();
		$pdf->Output('Print Marketing Tool.pdf', 'I');

        $this->Logger->write('Membuka Menu Cetak ' . $this->global['title']);
    }

    public function download($filename) {
        $path = FCPATH . 'import/marketingtool/' . basename($filename);

        if (file_exists($path)) {
            $data = file_get_contents($path); // ambil isi file
            force_download($filename, $data); // paksa download
        } else {
            show_404();
        }
    }

    public function realisasi()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $dfrom      = $this->uri->segment(5);
        $dto        = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');
        // $idtypespb  = $this->uri->segment(8);

        $kodesales = $this->mmaster->kodesalesman()->result();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Realisasi " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'kodecustomer'      => $this->mmaster->kodecustomer()->result(),
            'kodesalesman'  => $kodesales,
            'mkt_jenis'            => $this->mmaster->mkt_jenis(),
            'mkt_jenis_promo'            => $this->mmaster->mkt_jenis_promo(),
            'data'          => $this->mmaster->cek_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu Realisasi ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformrealisasi', $data);
    }

    /** Get Data Promo Master */
	public function get_promo_master()
	{
		$filter = [];
		$data = $this->mmaster->get_promo_master(str_replace("'", "", $this->input->get('q')));
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->i_promo_code,
				'text' => /* $row->i_mkt_type_id . ' - ' .  */ $row->i_promo_code . ' - ' . $row->e_promo_name .' - (' . $row->e_promo_type_name . ')',
                'id_promo' => $row->id_promo
			);
		}
		echo json_encode($filter);
	}

    public function get_realisasi_nota_by_id_promo()
    {
        $v_biaya_realisasi = 0;
        if ($this->input->post('id_promo', TRUE) != '') {
            $v_biaya_realisasi = $this->mmaster->get_realisasi_nota_by_id_promo($this->input->post('id_promo', TRUE));
        }
        echo json_encode($v_biaya_realisasi);
    }

    public function update_realisasi(){
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->input->post('id');
        $dok_mkt  = $this->input->post('dok_mkt', TRUE);

        /* Proses Upload Coy */
        $input_files = $_FILES;
        $arr_attach_mkttools_realisasi = [];
        if(isset($input_files['attachment_mkttools_realisasi'])) {
            $attach_mkttools_realisasi = $input_files['attachment_mkttools_realisasi'];
            $data_realisasi = $this->upload_process($attach_mkttools_realisasi);
            if(!$data_realisasi['status']) {
                $data = array(
                    'sukses' => false,
                    'kode'   => $data_realisasi['data'],
                );
                echo json_encode($data);
                return;
            }
            array_push($arr_attach_mkttools_realisasi, $data_realisasi['data']);
        }

        $attachArrRealisasi = "{".to_pg_array($arr_attach_mkttools_realisasi)."}";

        $i_promo = $this->input->post('i_promo');
        $v_biaya_realisasi = str_replace(",", "", $this->input->post('v_biaya_realisasi'));

        $header = array(
            'i_promo'                => $i_promo,
            'v_biaya_realisasi'      => $v_biaya_realisasi,
            'e_attach_realisasi'     => $attachArrRealisasi,
            'd_realisasi'            => date('Y-m-d H:i:s'),
        );

        $this->db->trans_begin();
        $this->mmaster->updaterealisasi($id, $header);
        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,
            );
        }else{
            $this->Logger->write('Realisasi Data '.$this->global['title'].' Id : '.$dok_mkt);
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $dok_mkt,
                'id'     => $id,
            );
        }
        echo json_encode($data);
    }
}
/* End of file Cform.php */
