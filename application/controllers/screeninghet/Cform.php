<?php
defined("BASEPATH") or exit("No direct script access allowed");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class Cform extends CI_Controller
{
    public $global = [];
    public $i_menu = "2110602";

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

        $this->load->model($this->global['folder'].'/mmaster');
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

        $id_marketplace = $this->input->post('id_marketplace', TRUE);
        $e_marketplace_name = 'Semua Marketplace';
        if ($id_marketplace == '') {
            $id_marketplace = 0;
        }

        if ($id_marketplace != 0 || $id_marketplace != '0') {
            $marketplace = $this->db->query("SELECT * FROM tr_marketplace WHERE id = $id_marketplace")->row();
            $id_marketplace = $marketplace->id;
            $e_marketplace_name = $marketplace->e_marketplace_name;
        }

        $filter_sps = $this->input->post('filter_sps', TRUE);
        if ($filter_sps == '') {
            $filter_sps = '0';
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'id_marketplace' => $id_marketplace,
            'e_marketplace_name' => $e_marketplace_name,
            'filter_sps' => $filter_sps
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vform', $data);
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

        $id_marketplace = $this->uri->segment(6);
        $filter_sps = $this->uri->segment(7);

        echo $this->mmaster->data($this->i_menu,$this->global['folder'], $dfrom, $dto, $id_marketplace, $filter_sps);
    }

    public function serverside_list_het()
    {
        echo $this->mmaster->serverside_list_het();
    }

    public function tambah()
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
            'title_list'=> 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function simpan()
    {
        $this->db->trans_begin();

        $id_company = $this->session->userdata("id_company");
        
        $id_customer_sps_license  = $this->input->post('id_customer_sps_license', TRUE);
        $id_marketplace = $this->input->post('id_marketplace_value', TRUE);
        $e_marketplace_name = $this->input->post('e_marketplace_name', TRUE);
        $e_etalase_name = $this->input->post('e_etalase_name', TRUE);
        $e_etalase_link = $this->input->post('e_etalase_link', TRUE);
        $e_remark  = $this->input->post('e_remark', TRUE);

        $data = [
            'id_customer_sps_license' => $id_customer_sps_license ?? NULL,
            'id_marketplace' => $id_marketplace,
            'e_marketplace_name' => $e_marketplace_name,
            'e_etalase_name' => $e_etalase_name,
            'e_etalase_link' => $e_etalase_link,
            'e_remark' => $e_remark,
			'id_company'	=> $id_company,
        ];
        $this->db->insert('tr_customer_sps_screening', $data);
        $id_customer_sps_screening = $this->db->insert_id();

        $id_customer_sps_hets = $this->input->post('id_customer_sps_het');
        $v_price_het = $this->input->post('v_price_het');
        $v_price_etalase = $this->input->post('v_price_etalase');
        $id_status_het = $this->input->post('id_status_het');
        $e_remark_item = $this->input->post('e_remark_item');
        $username = $this->session->userdata("username");
        $id_customer_sps_het_name = $this->input->post("id_customer_sps_het_name");

        foreach ($id_customer_sps_hets as $key => $id_customer_sps_het) {

            /** UPLOAD */
            $path_file = null;
            $file_tmp = $_FILES["e_path_bukti"]["tmp_name"][$key];
            if ($file_tmp) {
                $upload = $this->mmaster->uploadDocument($key, $path_file);
                
                if ($upload['status'] == 200) {
                    $path_file = $upload['filename'];
                } else {
                    echo json_encode([
                        'sukses' => false,
                        'message' => "Maaf, Bukti File $id_customer_sps_het_name[$key] Gagal di Upload."
                    ]); 
                    return;
                }
            }
            /** END UPLOAD */

            $dataItem = [
				'id_customer_sps_screening' => $id_customer_sps_screening,
				'id_customer_sps_het' => $id_customer_sps_het,
                'username' => $username,
                'v_price_het' => str_replace(',', '', $v_price_het[$key]),
                'v_price_etalase' => str_replace(',', '', $v_price_etalase[$key]),
                'id_status_het' => $id_status_het[$key],
                'e_remark' => $e_remark_item[$key],
                'e_path_bukti' => $path_file
            ];
            $this->db->insert('tr_customer_sps_screening_item', $dataItem);
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Screening HET Gagal Disimpan.'
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Screening HET Berhasil Disimpan.'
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
            'item'       => $this->mmaster->getDataItem($id),
            'user_login' => $this->session->userdata("username")
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformupdate', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        
        $this->db->trans_begin();

        $id_company = $this->session->userdata("id_company");
        
        /** HEADER */
        $id  = $this->input->post('id', TRUE);
        $id_customer_sps_license  = $this->input->post('id_customer_sps_license', TRUE);
        $id_marketplace = $this->input->post('id_marketplace_value', TRUE);
        $e_marketplace_name = $this->input->post('e_marketplace_name', TRUE);
        $e_etalase_name = $this->input->post('e_etalase_name', TRUE);
        $e_etalase_link = $this->input->post('e_etalase_link', TRUE);
        $e_remark  = $this->input->post('e_remark', TRUE);

        $data = [
            'id_customer_sps_license' => $id_customer_sps_license ?? NULL,
            'id_marketplace' => $id_marketplace,
            'e_marketplace_name' => $e_marketplace_name,
            'e_etalase_name' => $e_etalase_name,
            'e_etalase_link' => $e_etalase_link,
            'e_remark' => $e_remark
        ];
        $this->db->where('id', $id);
        $this->db->update('tr_customer_sps_screening', $data);
        /** END HEADER */

        /** ITEM */
        $deleteItem = $this->input->post('deleteItem', TRUE);
        if ($deleteItem) {
            $deleteItems = explode(',', $deleteItem);

			foreach ($deleteItems as $deleteItem) {
				$this->db->where('id', $deleteItem);
				$this->db->update('tr_customer_sps_screening_item', ['f_cancel' => true]);
			}
		}

        $id_customer_sps_hets = $this->input->post('id_customer_sps_het');
        $v_price_het = $this->input->post('v_price_het');
        $v_price_etalase = $this->input->post('v_price_etalase');
        $id_status_het = $this->input->post('id_status_het');
        $e_remark_item = $this->input->post('e_remark_item');
        $username = $this->session->userdata("username");
        $id_customer_sps_het_name = $this->input->post("id_customer_sps_het_name");

        $e_path_bukti_old = $this->input->post("e_path_bukti_old");
        $id_customer_sps_screening_item = $this->input->post('id_customer_sps_screening_item');

        foreach ($id_customer_sps_hets as $key => $id_customer_sps_het) {

            $path_file = $e_path_bukti_old[$key];
            
            /** CEK APAKAH MEMILIKI ID ITEM ATAU TIDAK, JIKA IYA MAKA UPDATE DATA, JIKA TIDAK MAKA INSERT DATA */
            if ($id_customer_sps_screening_item[$key]) {
                
                /** UPLOAD */                
                $file_tmp = $_FILES["e_path_bukti"]["tmp_name"][$key];
                if ($file_tmp) {
                    $upload = $this->mmaster->uploadDocument($key, $path_file);
                    
                    if ($upload['status'] == 200) {
                        $path_file = $upload['filename'];
                    } else {
                        echo json_encode([
                            'sukses' => false,
                            'message' => "Maaf, Bukti File $id_customer_sps_het_name[$key] Gagal di Upload."
                        ]); 
                        return;
                    }
                }
                /** END UPLOAD */

                $dataItem = [
					'id_customer_sps_screening' => $id,
                    'id_customer_sps_het' => $id_customer_sps_het,
                    'username' => $username,
                    'v_price_het' => str_replace(',', '', $v_price_het[$key]),
                    'v_price_etalase' => str_replace(',', '', $v_price_etalase[$key]),
                    'id_status_het' => $id_status_het[$key],
                    'e_remark' => $e_remark_item[$key],
                    'e_path_bukti' => $path_file,
					'd_update' => date('Y-m-d H:i:s')
				];
				$this->db->where('id', $id_customer_sps_screening_item[$key]);
        		$this->db->update('tr_customer_sps_screening_item', $dataItem);

            } else {

                /** UPLOAD */
                $file_tmp = $_FILES["e_path_bukti"]["tmp_name"][$key];
                if ($file_tmp) {
                    $upload = $this->mmaster->uploadDocument($key, $path_file);
                    
                    if ($upload['status'] == 200) {
                        $path_file = $upload['filename'];
                    } else {
                        echo json_encode([
                            'sukses' => false,
                            'message' => "Maaf, Bukti File $id_customer_sps_het_name[$key] Gagal di Upload."
                        ]); 
                        return;
                    }
                }
                /** END UPLOAD */

                $dataItem = [
                    'id_customer_sps_screening' => $id_customer_sps_screening,
                    'id_customer_sps_het' => $id_customer_sps_het,
                    'username' => $username,
                    'v_price_het' => str_replace(',', '', $v_price_het[$key]),
                    'v_price_etalase' => str_replace(',', '', $v_price_etalase[$key]),
                    'id_status_het' => $id_status_het[$key],
                    'e_remark' => $e_remark_item[$key],
                    'e_path_bukti' => $path_file
                ];
                $this->db->insert('tr_customer_sps_screening_item', $dataItem);
            }
        }
        /** END ITEM */

        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Screening HET Gagal Disimpan.'
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Update Data '.$this->global['title']);
            $data = array(
                'sukses' => true,
                'message' => 'Data Screening HET Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }

    public function view()
    {
        $id = $this->uri->segment(4);

        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(5);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(6);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }
        
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
            'data'       => $this->mmaster->getData($id)->row(),
            'item'       => $this->mmaster->getDataItem($id),
            'user_login' => $this->session->userdata("username")
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function dataview()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $id = $this->uri->segment(6);

        echo $this->mmaster->dataview($id, $dfrom, $dto);
    }

    public function get_customer_license()
    {
        $filter = [];
        $data = $this->mmaster->get_customer_license(str_replace("'", "", $this->input->get('q')));
        
        foreach ($data->result() as $row) {
            $marketplaces = json_decode($row->marketplace, true);
            $options = [];

            foreach ($marketplaces as $marketplace) {
                $options[] = array(
                    'id'   => $marketplace['id'],
                    'text' => $marketplace['e_marketplace_name'] . ' - ' . $marketplace['e_customer_sps_marketplace_name'],
					'e_customer_sps_name' => $row->e_customer_sps_name,
                    'id_marketplace' => $marketplace['id_marketplace'],
                    'e_marketplace_name' => $marketplace['e_marketplace_name'],
                    'e_customer_sps_marketplace_name' => $marketplace['e_customer_sps_marketplace_name']
                );
            }

            $filter[] = array(
                'text'     => $row->i_customer_sps_id . ' - ' . $row->e_customer_sps_name,
                'children' => $options
            );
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
			);
		}
		echo json_encode($filter);
	}

    public function get_marketplace_index()
    {
        $filter = [];
		$data = $this->mmaster->get_marketplace(str_replace("'", "", $this->input->get('q')));

        if ($data->num_rows() > 1) {
            $filter[] = array(
                'id' => 0,
                'text' => 'Semua Marketplace',
            );
        }

		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->e_marketplace_name
			);
		}
		echo json_encode($filter);
    }

    public function get_status_het()
	{
		$filter = [];
		$data = $this->mmaster->get_status_het(str_replace("'", "", $this->input->get('q')));
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->e_status_het_name,
			);
		}
		echo json_encode($filter);
	}
    
    public function export()
    {
        /** Parameter */
        $dfrom = formatYmd($this->input->post('dfrom'));
        $dto = formatYmd($this->input->post('dto'));
        $id_marketplace = $this->input->post('id_marketplace');
        $filter_sps = $this->input->post('filter_sps');
        /** End Parameter */

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStyle4 = new Style();
        /* $conditional3 = new Conditional(); */
        $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
            [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'size'   => 14
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => false,
                    'italic' => false,
                    'size'   => 11
                ],
                'borders' => [
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]

        );

        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 11,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    // 'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFCEE7FF'
                    ]
                ]
            ]
        );

        $sharedStyle4->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 11,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ]
            ]
        );
        /** End Style */

        $response = [
            'status' => 'error',
            'data' => []
        ];

        $spreadsheet->getActiveSheet()->mergeCells("A1:U2");
		$spreadsheet->getActiveSheet()->mergeCells("A3:U3");
		$spreadsheet->getActiveSheet()->mergeCells("A4:U4");
        $h = 5;

        $spreadsheet->setActiveSheetIndex(0)
			->setCellValue('A1', 'Riwayat ' . $this->global['title'] . " - " . $this->session->e_company_name)
			->setCellValue('A3', 'Periode ' . $dfrom . " s/d " . $dto)
			->setCellValue('A' . $h, 'No')
			->setCellValue('B' . $h, 'Customer SPS')
			->setCellValue('C' . $h, 'Customer SPS Name')
			->setCellValue('D' . $h, 'Marketplace')
			->setCellValue('E' . $h, 'Nama Marketplace')
			->setCellValue('F' . $h, 'Tanggal SP')
			->setCellValue('G' . $h, 'Jenis SP')
			->setCellValue('H' . $h, 'Status Order')
			->setCellValue('I' . $h, 'Nama Etalase')
			->setCellValue('J' . $h, 'Etalase')
			->setCellValue('K' . $h, 'Keterangan')
			->setCellValue('L' . $h, 'Yang Membuat')
			->setCellValue('M' . $h, 'Nama HET')
			->setCellValue('N' . $h, 'Harga HET')
			->setCellValue('O' . $h, 'Harga Etalase')
			->setCellValue('P' . $h, 'Status HET')
			->setCellValue('Q' . $h, 'Status Screening')
			->setCellValue('R' . $h, 'Keterangan HET')
			->setCellValue('S' . $h, 'Tanggal Submit')
			->setCellValue('T' . $h, 'Jam Submit')
			->setCellValue('U' . $h, 'Keterangan Bukti');

		$spreadsheet->getActiveSheet()->setTitle('Riwayat Screening');
		$spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:U4');
		$spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':U' . $h);

        $query      = $this->mmaster->getDataExport($dfrom, $dto, $id_marketplace, $filter_sps);
        
		if ($query->num_rows() > 0) {
			$i = 6;
			$x = 6;
			$nomor = 1;
			foreach ($query->result() as $row) {
				$spreadsheet->setActiveSheetIndex(0)
					->setCellValue('A' . $i, $nomor)
					->setCellValue('B' . $i, $row->customer_sps)
					->setCellValue('C' . $i, $row->e_customer_sps_name)
					->setCellValue('D' . $i, $row->e_marketplace_name)
					->setCellValue('E' . $i, $row->nama_marketplace)
					->setCellValue('F' . $i, $row->d_customer_sps_sp)
					->setCellValue('G' . $i, $row->e_sp_name)
					->setCellValue('H' . $i, $row->e_sp_note)
					->setCellValue('I' . $i, $row->e_etalase_name)
					->setCellValue('J' . $i, $row->e_etalase_link)
					->setCellValue('K' . $i, $row->e_remark)
					->setCellValue('L' . $i, $row->e_name)
					->setCellValue('M' . $i, $row->e_customer_sps_het_name)
					->setCellValue('N' . $i, $row->v_price_het)
					->setCellValue('O' . $i, $row->v_price_etalase)
					->setCellValue('P' . $i, $row->e_status_het_name)
					->setCellValue('Q' . $i, $row->status_screening)
					->setCellValue('R' . $i, $row->e_remark_item)
					->setCellValue('S' . $i, $row->perubahan)
					->setCellValue('T' . $i, $row->jam_perubahan)
					->setCellValue('U' . $i, $row->bukti);
				$spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':U' . $i);
				$i++;
				$nomor++;
			}

			$spreadsheet->getActiveSheet()
				->getStyle('N' . $x . ':O' . $i)
				->getNumberFormat()
				->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
		}

		// SET WIDHT
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(5);   // Kolom No
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);  // Kolom Customer SPS
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(25);  // Kolom Customer SPS Name
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);  // Kolom Marketplace
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);  // Kolom Nama Marketplace
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);  // Kolom Tanggal SP
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(10);  // Kolom Jenis SP
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(15);  // Kolom Status Order
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(20);  // Kolom Nama Etalase
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(25);  // Kolom Etalase
		$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(30);  // Kolom Remark
		$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(20);  // Kolom Yang Membuat
		$spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(25);  // Kolom Nama HET
		$spreadsheet->getActiveSheet()->getColumnDimension('N')->setWidth(15);  // Kolom Harga HET
		$spreadsheet->getActiveSheet()->getColumnDimension('O')->setWidth(15);  // Kolom Harga Etalase
		$spreadsheet->getActiveSheet()->getColumnDimension('P')->setWidth(15);  // Kolom Status HET
		$spreadsheet->getActiveSheet()->getColumnDimension('Q')->setWidth(15);  // Kolom Status Screening
		$spreadsheet->getActiveSheet()->getColumnDimension('R')->setWidth(30);  // Kolom Keterangan HET
		$spreadsheet->getActiveSheet()->getColumnDimension('S')->setWidth(15);  // Kolom Tanggal Submit
		$spreadsheet->getActiveSheet()->getColumnDimension('T')->setWidth(15);  // Kolom Jam Submit
		$spreadsheet->getActiveSheet()->getColumnDimension('U')->setWidth(25);  // Kolom Keterangan Bukti


		/** SHEET 2 */
		$query2      = $this->mmaster->getDataExport2();

		$spreadsheet->createSheet();
		$spreadsheet->setActiveSheetIndex(1);
		$spreadsheet->getActiveSheet()->setTitle('Screening Terakhir');

		$spreadsheet->getActiveSheet()->mergeCells("A1:U2");
		$spreadsheet->getActiveSheet()->mergeCells("A3:U3");
		$spreadsheet->getActiveSheet()->mergeCells("A4:U4");
		$h2 = 5;
		$spreadsheet->setActiveSheetIndex(1)
			->setCellValue('A1', '' . $this->global['title'] . " Terakhir - " . $this->session->e_company_name)
			->setCellValue('A3', 'Periode ' . $dfrom . " s/d " . $dto)
			->setCellValue('A' . $h2, 'No')
			->setCellValue('B' . $h2, 'Customer SPS')
			->setCellValue('C' . $h2, 'Customer SPS Name')
			->setCellValue('D' . $h2, 'Marketplace')
			->setCellValue('E' . $h2, 'Nama Marketplace')
			->setCellValue('F' . $h2, 'Tanggal SP')
			->setCellValue('G' . $h2, 'Jenis SP')
			->setCellValue('H' . $h2, 'Status Order')
			->setCellValue('I' . $h2, 'Nama Etalase')
			->setCellValue('J' . $h2, 'Etalase')
			->setCellValue('K' . $h2, 'Keterangan')
			->setCellValue('L' . $h2, 'Yang Membuat')
			->setCellValue('M' . $h2, 'Nama HET')
			->setCellValue('N' . $h2, 'Harga HET')
			->setCellValue('O' . $h2, 'Harga Etalase')
			->setCellValue('P' . $h2, 'Status HET')
			->setCellValue('Q' . $h, 'Status Screening')
			->setCellValue('R' . $h2, 'Keterangan HET')
			->setCellValue('S' . $h2, 'Tanggal Submit')
			->setCellValue('T' . $h2, 'Jam Submit')
			->setCellValue('U' . $h2, 'Keterangan Bukti');

		$spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:U4');
		$spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h2 . ':U' . $h2);

		if ($query2->num_rows() > 0) {
			$i2 = 6;
			$nomor2 = 1;
			foreach ($query2->result() as $row) {
				$spreadsheet->setActiveSheetIndex(1)
					->setCellValue('A' . $i2, $nomor2)
					->setCellValue('B' . $i2, $row->customer_sps)
					->setCellValue('C' . $i2, $row->e_customer_sps_name)
					->setCellValue('D' . $i2, $row->e_marketplace_name)
					->setCellValue('E' . $i2, $row->nama_marketplace)
					->setCellValue('F' . $i2, $row->d_customer_sps_sp)
					->setCellValue('G' . $i2, $row->e_sp_name)
					->setCellValue('H' . $i2, $row->e_sp_note)
					->setCellValue('I' . $i2, $row->e_etalase_name)
					->setCellValue('J' . $i2, $row->e_etalase_link)
					->setCellValue('K' . $i2, $row->e_remark)
					->setCellValue('L' . $i2, $row->e_name)
					->setCellValue('M' . $i2, $row->e_customer_sps_het_name)
					->setCellValue('N' . $i2, $row->v_price_het)
					->setCellValue('O' . $i2, $row->v_price_etalase)
					->setCellValue('P' . $i2, $row->e_status_het_name)
					->setCellValue('Q' . $i2, $row->status_screening)
					->setCellValue('R' . $i2, $row->e_remark_item)
					->setCellValue('S' . $i2, $row->perubahan)
					->setCellValue('T' . $i2, $row->jam_perubahan)
					->setCellValue('U' . $i2, $row->bukti);
				$spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i2 . ':U' . $i2);
				$i2++;
				$nomor2++;
			}

			$spreadsheet->getActiveSheet()
				->getStyle('N' . $h2 . ':O' . $i2)
				->getNumberFormat()
				->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
		}

		// SET WIDHT
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(5);   // Kolom No
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);  // Kolom Customer SPS
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(25);  // Kolom Customer SPS Name
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);  // Kolom Marketplace
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);  // Kolom Nama Marketplace
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);  // Kolom Tanggal SP
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(10);  // Kolom Jenis SP
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(15);  // Kolom Status Order
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(20);  // Kolom Nama Etalase
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(25);  // Kolom Etalase
		$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(30);  // Kolom Remark
		$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(20);  // Kolom Yang Membuat
		$spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(25);  // Kolom Nama HET
		$spreadsheet->getActiveSheet()->getColumnDimension('N')->setWidth(15);  // Kolom Harga HET
		$spreadsheet->getActiveSheet()->getColumnDimension('O')->setWidth(15);  // Kolom Harga Etalase
		$spreadsheet->getActiveSheet()->getColumnDimension('P')->setWidth(15);  // Kolom Status HET
		$spreadsheet->getActiveSheet()->getColumnDimension('Q')->setWidth(15);  // Kolom Status Screening
		$spreadsheet->getActiveSheet()->getColumnDimension('R')->setWidth(30);  // Kolom Keterangan HET
		$spreadsheet->getActiveSheet()->getColumnDimension('S')->setWidth(15);  // Kolom Tanggal Submit
		$spreadsheet->getActiveSheet()->getColumnDimension('T')->setWidth(15);  // Kolom Jam Submit
		$spreadsheet->getActiveSheet()->getColumnDimension('U')->setWidth(25);  // Kolom Keterangan Bukti
        
        $nama_file = "ScreeningHET" . $dfrom . "_" . $dto . ".xls";

        $writer = new Xls($spreadsheet);
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();

        $data = array(
            'file' => "data:application/vnd.ms-excel;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
        );

        $response['status'] = 'success';
        $response['data'] = $data;

        die(json_encode($response));
    }
}

/* End of file Cform.php */