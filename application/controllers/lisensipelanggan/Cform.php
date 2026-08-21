<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Cform extends CI_Controller
{
    public $global = [];
    public $i_menu = "2110601";

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->id_company = $this->session->userdata('id_company');

        $this->load->model($this->global['folder'].'/mmaster');
    }
    

    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vform', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu,$this->global['folder']);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],                
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan()
    {
        $this->db->trans_begin();

        $id_company = $this->session->userdata("id_company");
        
        $id_customer_sps  = $this->input->post('id_customer_sps', TRUE);
        $e_customer_sps_marketplace_name = $this->input->post('e_customer_sps_marketplace_name', TRUE);
        $e_lisensi_customer_sps_name = $this->input->post('e_lisensi_customer_sps_name', TRUE);
        $id_marketplace = $this->input->post('id_marketplace', TRUE);
        $id_brands = $this->input->post('id_brand', TRUE);
        $d_verifikasi  = $this->input->post('d_verifikasi', TRUE);

        foreach ($id_marketplace as $key => $marketplace) {
            
            $marketplace_name = $e_customer_sps_marketplace_name[$key];
            $lisensi_name = $e_lisensi_customer_sps_name[$key];
            $verifikasi = $d_verifikasi[$key];

            /** CARI ID BRAND */
            $brand_key = array_keys($id_brands)[$key] ?? null;

            /** JIKA KEY DITEMUKAN AMBIL ARRAY BRAND */
            $brand_array = $brand_key !== null ? $id_brands[$brand_key] : [];

            /** CEK APAKAH ARRAY BRAND TIDAK KOSONG */
            if (!empty($brand_array)) {
                $brand_string = '{' . implode(',', $brand_array) . '}';
            } else {
                $brand_string = '{}';
            }

            $data = [
                'id_customer_sps' => $id_customer_sps,
                'e_customer_sps_marketplace_name' => $marketplace_name,
                'e_lisensi_customer_sps_name' => $lisensi_name,
                'id_marketplace' => $marketplace,
                'id_brand' => $brand_string,
                'd_verifikasi' => date('Y-m-d', strtotime($verifikasi)),
                'id_company' => $id_company 
            ];
            $this->db->insert('tm_customer_sps_license', $data);
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Lisensi Pelanggan Gagal Disimpan.'
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Lisensi Pelanggan Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->getData($id)->row(),
            'market'     => $this->mmaster->getDataMarketplace($id),
            'sp'         => $this->mmaster->getDataSP($id, true)
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformupdate', $data);
    }

    public function update()
    {
        $this->db->trans_begin();

        $id_company = $this->session->userdata("id_company");
        
        $id_customer_sps  = $this->input->post('id_customer_sps', TRUE);

        /** MARKETPLACE */
        $id_serial_marketplace = $this->input->post('id_serial_marketplace', TRUE);
        $e_customer_sps_marketplace_name = $this->input->post('e_customer_sps_marketplace_name', TRUE);
        $e_lisensi_customer_sps_name = $this->input->post('e_lisensi_customer_sps_name', TRUE);
        $id_marketplace = $this->input->post('id_marketplace', TRUE);
        $id_brands = $this->input->post('id_brand', TRUE);
        $d_verifikasi  = $this->input->post('d_verifikasi', TRUE);

        foreach ($id_marketplace as $key => $marketplace) {
            
            $id_serial = $id_serial_marketplace[$key];
            $marketplace_name = $e_customer_sps_marketplace_name[$key];
            $lisensi_name = $e_lisensi_customer_sps_name[$key];
            $verifikasi = $d_verifikasi[$key];

            /** CARI ID BRAND */
            $brand_key = array_keys($id_brands)[$key] ?? null;

            /** JIKA KEY DITEMUKAN AMBIL ARRAY BRAND */
            $brand_array = $brand_key !== null ? $id_brands[$brand_key] : [];

            /** CEK APAKAH ARRAY BRAND TIDAK KOSONG */
            if (!empty($brand_array)) {
                $brand_string = '{' . implode(',', $brand_array) . '}';
            } else {
                $brand_string = '{}';
            }

            /** KONDISI JIKA MEMILIKI ID SERIAL MARKETPLACE MAKA UPDATE DATA JIKA TIDAK MAKA INSERT DATA */
            if (!empty($id_serial)) {
                $data = [
                    'e_customer_sps_marketplace_name' => $marketplace_name,
                    'e_lisensi_customer_sps_name' => $lisensi_name,
                    'id_marketplace' => $marketplace,
                    'id_brand' => $brand_string,
                    'd_verifikasi' => date('Y-m-d', strtotime($verifikasi))
                ];
                $this->db->where('id', $id_serial);
                $this->db->update('tm_customer_sps_license', $data);
            } else {
                $data = [
                    'id_customer_sps' => $id_customer_sps,
                    'e_customer_sps_marketplace_name' => $marketplace_name,
                    'e_lisensi_customer_sps_name' => $lisensi_name,
                    'id_marketplace' => $marketplace,
                    'id_brand' => $brand_string,
                    'd_verifikasi' => date('Y-m-d', strtotime($verifikasi)),
                    'id_company' => $id_company 
                ];
                $this->db->insert('tm_customer_sps_license', $data);
            }
        }
        /** MARKETPLACE */

        /** SP */
        $id_serial_sp = $this->input->post("id_serial_sp", TRUE);
        $jmlSP  = $this->input->post('jmlSP', TRUE);
        
        if ($jmlSP > 0) {
            $f_cancelleds = $this->input->post('f_cancelled', TRUE);
            $d_customer_sps_sp_removes = $this->input->post('d_customer_sps_sp_remove', TRUE);
            $e_customer_sps_sp_remark_removes = $this->input->post('e_customer_sps_sp_remark_remove', TRUE);
            $id_sps = $this->input->post('id_sp', TRUE);
            $d_sps = $this->input->post('d_sp', TRUE);
            $e_customer_sps_sp_remarks = $this->input->post('e_remark_sp', TRUE);
            $e_bukti_old = $this->input->post('e_bukti_old', TRUE);
            $id_brand_sp = $this->input->post('id_brand_sp', TRUE);
            $id_marketplace_sp = $this->input->post('id_marketplace_sp', TRUE);
            $link_etalase = $this->input->post('link_etalase', TRUE);

            foreach ($id_serial_sp as $key => $id_serial) {
                if (empty($id_brand_sp[$key]) || empty($id_marketplace_sp[$key]) || empty($link_etalase[$key]) || empty($d_sps[$key])) {
                    $data = array(
                        'sukses' => false,
                        'message' => "Lengkapi Form Detail Surat Peringatan."
                    );
                    echo json_encode($data);
                    return;
                }
            }

            foreach ($id_serial_sp as $key => $id_serial) {

                /** UPLOAD */
                $allowed_mime = [
                    'image/jpeg',
                    'image/png',
                    'image/jpg',
                    'image/webp'
                ];

                $path_file = $e_bukti_old[$key] ?? null;
                $file_type = $_FILES["sp_file"]["type"][$key] ?? null;

                $file_tmp = $_FILES["sp_file"]["tmp_name"][$key];
                if ($file_tmp) {

                    if (!in_array($file_type, $allowed_mime)) {
                        echo json_encode([
                            'sukses' => false,
                            'message' => 'File bukti harus berupa gambar (JPG, JPEG, PNG, WEBP).'
                        ]);
                        return;
                    }

                    $upload = $this->mmaster->uploadDocument($key, $path_file);
                    
                    if ($upload['status'] == 200) {
                        $path_file = $upload['filename'];
                    }
                }
    
                /** UPLOAD */

                /** CEK APAKAH MEMILIKI ID SP ATAU TIDAK, JIKA IYA MAKA UPDATE DATA JIKA TIDAK MAKA INSERT DATA */
                if (!empty($id_serial)) {
                    $f_cancelled = isset($f_cancelleds[$key]) ? $f_cancelleds[$key] : 'f';
                    /** CEK APAKAH SP DIBATALKAN ATAU TIDAK JIKA IYA MAKA UPDATE STATUS MENJADI FALSE DAN UPDATE KETERANGAN DAN TANGGAL PEMBATALAN */
                    if ($f_cancelled == 't') {

                        // FORMAT TANGGAL KE Y-m-d
                        $dateObj = DateTime::createFromFormat('d-m-Y', $d_customer_sps_sp_removes[$key]);
                        $d_customer_sps_sp_remove = $dateObj ? $dateObj->format('Y-m-d') : null;

                        $data = [
                            'f_customer_sps_sp_status' => FALSE,
                            'd_customer_sps_sp_remove' => $d_customer_sps_sp_remove,
                            'e_customer_sps_sp_remark_remove' => $e_customer_sps_sp_remark_removes[$key]
                        ];
                        $this->db->where('id', $id_serial);
                        $this->db->update('tr_customer_sps_sp', $data);
                    } else {
                        $data = [
                            'id_sp' => $id_sps[$key],
                            'd_customer_sps_sp' => date('Y-m-d', strtotime($d_sps[$key])),
                            'e_customer_sps_sp_remark' => $e_customer_sps_sp_remarks[$key],
                            'e_bukti' => $path_file,
                            'id_brand' => $id_brand_sp[$key],
                            'id_customer_sps_license' => $id_marketplace_sp[$key],
                            'link_etalase' => $link_etalase[$key],
                        ];
                        $this->db->where('id', $id_serial);
                        $this->db->update('tr_customer_sps_sp', $data);
                    }
                } else {
                    $kode_sp = $this->mmaster->generateNomorSP($id_brand_sp[$key]);

                    $data = [
                        'id_customer_sps' => $id_customer_sps,
                        'id_sp' => $id_sps[$key],
                        'd_customer_sps_sp' => date('Y-m-d', strtotime($d_sps[$key])),
                        'e_customer_sps_sp_no' => $kode_sp,
                        'e_customer_sps_sp_remark' => $e_customer_sps_sp_remarks[$key],
                        'e_bukti' => $path_file,
                        'id_brand' => $id_brand_sp[$key],
                        'id_customer_sps_license' => $id_marketplace_sp[$key],
                        'link_etalase' => $link_etalase[$key],
                    ];
                    $this->db->insert('tr_customer_sps_sp', $data);
                }
            }
        }
        /** SP */

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Lisensi Pelanggan Gagal Diperbarui.'
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Lisensi Pelanggan Berhasil Diperbarui.'
            );
        }

        echo json_encode($data);
    }

    public function view()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->getData($id)->row(),
            'market'     => $this->mmaster->getDataMarketplace($id),
            'sp'         => $this->mmaster->getDataSP($id, false)
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function cetakSP()
    {
        $id_company = $this->session->userdata("id_company");
        $id_sp = $this->input->get('SelectedSP');
		$id_customer_sps = $this->input->get('idcustomerSPS');

        $data_sp = $this->mmaster->get_data_sp_by_id($id_sp, $id_customer_sps)->row();
        $kop_stempel = $this->db->query("SELECT e_path_kop_surat, e_path_stempel FROM public.company WHERE id = $id_company")->row();

        $data = array(
            'sp' => $data_sp,
			'file'  => $data_sp->e_path_read_server . $data_sp->e_bukti,
			'kop_stempel' => $kop_stempel
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/print', $data);
    }

    public function get_customer_sps()
    {
        $filter = [];
        
        $cari = $this->input->get('q');

        $data = $this->mmaster->get_customer_sps($cari);

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_customer_sps_id . ' - ' . $row->e_customer_sps_name,
                    'datas' => $row
                );
            }
        }

        echo json_encode($filter);
    }

    public function get_marketplace()
    {
        $filter = [];
		$data = $this->mmaster->get_marketplace(str_replace("'", "", $this->input->get('q')));
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->e_marketplace_name,
                'url' => $row->e_marketplace_url,
				'icon' => $row->e_marketplace_icon
			);
		}
		echo json_encode($filter);
    }

    public function get_brand()
	{
		$filter = [];
		$data = $this->mmaster->get_brand(str_replace("'", "", $this->input->get('q')));
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->e_brand_name
			);
		}
		echo json_encode($filter);
	}

    public function get_brand_id()
    {
        $filter = [];

        $id = $this->input->get('id');
        $cari = str_replace("'", "", $this->input->get('q'));
        
		$data = $this->mmaster->get_brand_id($id, $cari);
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->e_brand_name
			);
		}
		echo json_encode($filter);
    }

    public function get_marketplace_by_brand()
    {
        $filter = [];

        $id = $this->input->get('id');
        $id_brand = $this->input->get('id_brand');
        $cari = str_replace("'", "", $this->input->get('q'));
        
		$data = $this->mmaster->get_marketplace_by_brand($id, $id_brand, $cari);
        
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->e_customer_sps_marketplace_name,
				'icon' => $row->e_marketplace_icon
			);
		}
		echo json_encode($filter);
    }

    public function get_sp()
    {
        $filter = [];
		$data = $this->mmaster->get_sp(str_replace("'", "", $this->input->get('q')));
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->i_sp_id . ' - ' . $row->e_sp_name,
				'note' => $row->e_sp_note,
				'f_sp_order' => $row->f_sp_order,
			);
		}
		echo json_encode($filter);
    }

    public function get_lisensi()
    {
        $filter = [];

        $cari = str_replace("'", "", $this->input->get('q'));
        $id = $this->input->get('id');
        $id_brand = $this->input->get('id_brand');
        
		$data = $this->mmaster->get_lisensi($cari, $id, $id_brand);
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->e_lisensi_customer_sps_name
			);
		}
		echo json_encode($filter);
    }

    public function encryptQRLicense()
    {
        $type = $this->input->post('type');
        $licenseEncrypt = $this->input->post('url');
        $id_brand = $this->input->post('id_brand');

        if ($type == 'copylink') {
            $result = encryptQR($licenseEncrypt);
            $data = [
                'success'	=> true,
                'result'	=> $result
            ]; 
            echo json_encode($data);
        }

        if ($type == 'lisensi') {
            if ($licenseEncrypt) {
                $result = encryptQR($licenseEncrypt);
                $data = [
                    'success'	=> true,
                    'result'	=> $result
                ];
            } else {
                $data = [
                    'success'	=> false,
                    'result'	=> null
                ]; 
            }
            echo json_encode($data);
        }

        if ($type == 'email') {
			if ($licenseEncrypt) {
				$brand =  $this->db->query("SELECT e_brand_name, e_icon FROM tr_brand WHERE id = $id_brand")->row();
				
				$brand_name = $brand->e_brand_name;
				$e_icon = $brand->e_icon;
				$result = encryptQR($licenseEncrypt);

				$data = [
					'success' => true,
					'brand_name' => $brand_name,
					'e_icon' => $e_icon,
					'result' => $result
				];

				echo json_encode($data);
			} else {
				$data = [
					'success'	=> false,
					'message'	=> 'Data tidak terkirim!'
				];
				echo json_encode($data);
			}
		}
    }

    public function setLogEmail()
	{
		$email = $this->input->post('email');
		$e_brand_name = $this->input->post('e_brand_name');

		$data = [
			'success'	=> true,
			'message'	=> 'Email Berhasil Terkirim!'
		];
		$this->Logger->write('Mengirim Email Lisensi Pelanggan Brand ' . $e_brand_name . ' kepada ' . $email);
		echo json_encode($data);
	}

    public function get_sp_id()
	{
		$id = $this->input->get('id');
		$q = $this->input->get('q');

        $id_company = $this->session->userdata("id_company");

		$filter = [];
		$data = $this->db->query("
            SELECT a.*, b.e_sp_name FROM tr_customer_sps_sp a
            INNER JOIN tr_sp b ON a.id_sp = b.id 
            INNER JOIN tr_brand c ON a.id_brand = c.id
            WHERE a.id_customer_sps = $id
            AND c.id_company = $id_company
            AND a.f_customer_sps_sp_status = TRUE
            AND b.e_sp_name ILIKE '%$q%'
        ");

		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->e_customer_sps_sp_no . ' - ' . $row->e_sp_name
			);
		}
		echo json_encode($filter);
	}
}

/* End of file Cform.php */