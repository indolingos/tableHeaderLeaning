<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010816';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->load->model($this->global['folder'] . '/mmaster');
    }


    public function index()
    {
        $data = array(
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'i_menu' => $this->i_menu
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                echo json_encode($data);
            }
        }
    }

    public function statuschange()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $i_status = $this->input->post('i_status', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->statuschange($id, $i_status);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                echo json_encode($data);
            }
        }
    }

    // toggle status aktif / tidak aktif
    public function statuschange_aktif()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);

        $this->db->trans_begin();
        $data = $this->mmaster->statuschange_aktif($id);
        if (($this->db->trans_status() === False)) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
            echo json_encode($data);
        }
    }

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
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    /** Get Data provinsi */
	public function get_list_customer()
	{
		$filter = [];
        $q = $this->input->post('q');
        $q = str_replace("'", "", $q);
        $f_unknown_pelanggan = $this->input->post('f_unknown_pelanggan');

        if ($f_unknown_pelanggan == 't') {
            echo json_encode($filter); return;
        }

		$data = $this->mmaster->get_list_customer($q);
		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->id,
				'text' => $row->e_customer_name. ' - ' .$row->i_customer,
                'userdata' => $row
			);
		}
		echo json_encode($filter);
	}

	public function get_kota()
	{
		$filter = [];
		if($this->input->get('param1')) {
			$data = $this->mmaster->get_kota($this->input->get('q'), $this->input->get('param1'));
			if($data->num_rows() > 0) {
				foreach ($data->result() as $row) {
					$filter[] = array(
						'id'   => $row->id,
						'text' => $row->i_kode_id . ' - ' . $row->e_kota_name,
					);
				}
			} else {
				$filter[] = array(
					'text' => 'Tidak ada data',
				);
			}
		} else {
			$filter[] = array(
				'text' => 'Pilih provinsi terlebih dahulu',
			);
		}

		echo json_encode($filter);
	}

	public function get_kecamatan()
	{
		$filter = [];
		if($this->input->get('param1')) {
			if($this->input->get('param2')) {
				$data = $this->mmaster->get_kecamatan($this->input->get('q'), $this->input->get('param1'), $this->input->get('param2'));
				if($data->num_rows() > 0) {
					foreach ($data->result() as $row) {
						$filter[] = array(
							'id'   => $row->id,
							'text' => $row->i_kode_id . ' - ' . $row->e_kecamatan_name,
						);
					}
				} else {
					$filter[] = array(
						'text' => 'Tidak ada data',
					);
				}
			} else {
				$filter[] = array(
					'text' => 'Pilih kota terlebih dahulu',
				);
			}
		} else {
			$filter[] = array(
				'text' => 'Pilih provinsi terlebih dahulu',
			);
		}

		echo json_encode($filter);
	}

	public function get_kelurahan()
	{
		$filter = [];
		if($this->input->get('param1')) {
			if($this->input->get('param2')) {
				if($this->input->get('param3')) {
					$data = $this->mmaster->get_kelurahan($this->input->get('q'), $this->input->get('param1'), $this->input->get('param2'), $this->input->get('param3'));
					if($data->num_rows() > 0) {
						foreach ($data->result() as $row) {
							$filter[] = array(
								'id'   => $row->id,
								'text' => $row->i_kode_id . ' - ' . $row->e_kelurahan_name,
							);
						}
					} else {
						$filter[] = array(
							'text' => 'Tidak ada data',
						);
					}
				} else {
					$filter[] = array(
						'text' => 'Pilih kelurahan terlebih dahulu',
					);
				}
			} else {
				$filter[] = array(
					'text' => 'Pilih kota terlebih dahulu',
				);
			}
		} else {
			$filter[] = array(
				'text' => 'Pilih provinsi terlebih dahulu',
			);
		}

		echo json_encode($filter);
	}

	public function get_pro_kot_kec_kel()
	{
		$res = $this->input->post('res');
		$provinsi = isset($res['state']) ? $res['state'] : '';
		$kota = '';
		if(isset($res['city_district']) && $res['city'] == 'Daerah Khusus Jakarta') {
			$kota = isset($res['city_district']) ? 'KOTA '.$res['city_district'] : 'KABUPATEN '.$res['county'];
		} else {
			$kota = isset($res['city']) ? 'KOTA '.$res['city'] : 'KABUPATEN '.$res['county'];
		}
		$kecamatan = isset($res['subdistrict']) ? $res['subdistrict'] : '';
		$kelurahan = isset($res['village']) ? $res['village'] : '';
		$data = $this->mmaster->get_pro_kot_kec_kel($provinsi, $kota, $kecamatan, $kelurahan);
		echo json_encode($data->row());
	}

    public function cekkode()
    {
        $data = $this->mmaster->cek_data($this->input->post('kode', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function getpusat()
    {
        $isuppliergroup = $this->input->post('isuppliergroup');
        $ilevelcompany  = $this->input->post('ilevelcompany');

        if ($ilevelcompany == 'PLV01') {
            $query = $this->mmaster->getpusat($isuppliergroup, 'PLV00');
            if ($query->num_rows() > 0) {
                $c      = "";
                $jenis  = $query->result();
                foreach ($jenis as $row) {
                    $c .= "<option value=" . $row->i_kepala_pusat . " >" . $row->e_pusat . "</option>";
                }
                // $kop  = "<option value=\"\"> -- Pilih Kepala Group -- ".$c."</option>";
                $kop = $c;
                echo json_encode(array(
                    'kop'   => $kop
                ));
            } else {
                $kop  = "<option value=\"\">Kepala Group Kosong</option>";
                echo json_encode(array(
                    'kop'    => $kop,
                    'kosong' => 'kopong'
                ));
            }
        } else {
            $kop  = "<option value=\"\"></option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function getcity()
    {
        $iarea = $this->input->post('iarea');

        $query = $this->mmaster->getcity($iarea);
        if ($query->num_rows() > 0) {
            $c      = "";
            $jenis  = $query->result();
            foreach ($jenis as $row) {
                $c .= "<option value=" . $row->id . " >" . $row->e_city_name . "</option>";
            }
            $kop = $c;
            echo json_encode(array(
                'kop'   => $kop
            ));
        } else {
            $kop  = "<option value=\"\">Tidak Ada Data</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $e_penyetor_name = $this->input->post('e_penyetor_name');
        $n_telepon_penyetor = $this->input->post('n_telepon_penyetor');
        $n_rekening_penyetor = $this->input->post('n_rekening_penyetor');
        $e_alamat_penyetor = $this->input->post('e_alamat_penyetor');

        // generate i_penyetor
        $i_penyetor = $this->mmaster->running_number($e_penyetor_name);

        $f_unknown_pelanggan = 'f';
        if (@$this->input->post('f_unknown_pelanggan') == 'on') {
            $f_unknown_pelanggan = 't';
        }

        /** array */
        $items = $this->input->post('items');

        $this->db->trans_begin();

        $this->mmaster->insert_header($i_penyetor, $e_penyetor_name, $n_telepon_penyetor, $n_rekening_penyetor, $e_alamat_penyetor, $f_unknown_pelanggan);
        $insert_id = $this->db->insert_id();

        foreach ($items as $item) {
            $id_customer = $item['id_customer'];

            // check and auto generate customer xx
            if (strtolower($id_customer) == 'xx') {
                $id_customer = $this->mmaster->check_dummy_customer_xx();
                $this->mmaster->check_dummy_salesman_xx();
            }
            $this->mmaster->insert_item($insert_id, $id_customer);
        }

        if(($this->db->trans_status()=== False)){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_penyetor);
            $data = array(
                'sukses'    => true,
                'kode'      => $i_penyetor,
                'id'        => $insert_id,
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

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id,
            'data' => $this->mmaster->get_data($id)->row(),
            'detail' => $this->mmaster->get_detail($id)->result(),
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

        $id = $this->input->post('id');
        $e_penyetor_name = $this->input->post('e_penyetor_name');
        $n_telepon_penyetor = $this->input->post('n_telepon_penyetor');
        $n_rekening_penyetor = $this->input->post('n_rekening_penyetor');
        $e_alamat_penyetor = $this->input->post('e_alamat_penyetor');

        // i_penyetor tidak di update
        $i_penyetor = $this->input->post('i_penyetor');

        $f_unknown_pelanggan = 'f';
        if (@$this->input->post('f_unknown_pelanggan') == 'on') {
            $f_unknown_pelanggan = 't';
        }

        /** array */
        $items = $this->input->post('items');

        $this->db->trans_begin();
        // kode penyetor tidak di update
        $this->mmaster->update_header($id, $i_penyetor=null, $e_penyetor_name, $n_telepon_penyetor, $n_rekening_penyetor, $e_alamat_penyetor, $f_unknown_pelanggan);
        $this->mmaster->delete_detail($id);

        foreach ($items as $item) {
            $id_customer = $item['id_customer'];

            // check and auto generate customer xx
            if (strtolower($id_customer) == 'xx') {
                $id_customer = $this->mmaster->check_dummy_customer_xx();
            }
            
            $this->mmaster->insert_item($id, $id_customer);
        }

        if(($this->db->trans_status()=== False)){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $i_penyetor);
            $data = array(
                'sukses'    => true,
                'kode'      => $i_penyetor,
                'id'        => $id,
            );
        }
        
        $this->load->view('pesan2', $data);
    }

    public function view()
    {
        $id = $this->uri->segment(4);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id,
            'data' => $this->mmaster->get_data($id)->row(),
            'detail' => $this->mmaster->get_detail($id)->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function cetak()
    {

        $id             = $this->uri->segment(4);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'row'          => $this->mmaster->get_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformrpt', $data);
    }

    public function download()
    {
        $query = $this->mmaster->data_download();
        $spreadsheet = new Spreadsheet();
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $spreadsheet
            ->getActiveSheet()
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sharedStyle1->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "DFF1D0"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle11->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "f7a19a"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle2->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStylex->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStyle3->applyFromArray([
            "font" => [
                "name" => "Times New Roman",
                "bold" => true,
                "italic" => false,
                "size" => 12,
            ],
            "alignment" => [
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "I") as $columnID) {
            $spreadsheet
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->mergeCells("A1:I3");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:I3");
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "MASTER DATA PENYETOR")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Nama Penyetor")
            ->setCellValue("C5", "Telepon Penyetor")
            ->setCellValue("D5", "Alamat Penyetor")
            ->setCellValue("E5", "Rekening Penyetor")
            ->setCellValue("F5", "Toko Belum Diketahui")
            ->setCellValue("G5", "Status")
            ->setCellValue("H5", "Nama Customer")
            ->setCellValue("I5", "Area Customer");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:I5");

        $kolom = 6;
        $no = 1;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $spreadsheet
                    ->setActiveSheetIndex(0)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_penyetor . " - " . $row->e_penyetor_name)
                    ->setCellValue("C" . $kolom, $row->n_telepon_penyetor)
                    ->setCellValue("D" . $kolom, $row->e_alamat_penyetor)
                    ->setCellValue("E" . $kolom, $row->n_rekening_penyetor)
                    ->setCellValue("F" . $kolom, ($row->f_unknown_pelanggan == 't') ? 'Sudah Diketahui' : 'Belum Diketahui')
                    ->setCellValue("G" . $kolom, ($row->f_status == 't') ? 'Aktif' : 'Tidak Aktif')
                    ->setCellValue("H" . $kolom, $row->i_customer . ' - ' . $row->e_customer_name)
                    ->setCellValue("I" . $kolom, $row->e_area);
                $spreadsheet
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":I" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }
        
        $spreadsheet
            ->getActiveSheet()
            ->duplicateStyle($sharedStylex, "A" . $kolom . ":I" . $kolom);

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Master_Barang_Jadi_" . date('Ymd_His') . ".xlsx";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
    }

    public function export()
    {
        $cabang = $this->db->get_where('public.company', ['id' => $this->id_company])->row()->name;

        /** Style And Create New Spreedsheet */
        $spreadsheet = new Spreadsheet();
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'size' => 16
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'italic' => false,
                    'size' => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name' => 'Arial',
                    'bold' => false,
                    'italic' => false,
                    'size' => 11
                ],
                'borders' => [
                    'top' => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]
        );

        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'italic' => false,
                    'size' => 11,
                ],
                'borders' => [
                    'top' => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        /** Start Sheet */
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->setShowGridlines(false);
        $sheet = $spreadsheet->getActiveSheet();

        $abjad = range('A', 'Z');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", $cabang)
            ->setCellValue("A2", "TEMPLATE CUSTOMER PENYETOR")
            ->setCellValue("A3", "");

        $h1 = 1;
        $h2 = 2;
        $h3 = 3;
        $h4 = 4;
        $h5 = 5;
        $h6 = 6;
        $h7 = 7;
        
        $header = [
            'No',
            'Nama Penyetor',
            'Telepon Penyetor',
            'Rekening Penyetor',
            'Toko Belum Diketahui',
            'Alamat Penyetor',
            'Kode Pelanggan'
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h3", "Keterangan: Baris berwarna KUNING adalah contoh pengisian, Lanjukan Pengisian Data Dibaris Kedua dst.");
        $sheet->mergeCells("A$h3:" . $abjad[count($header)-1] . $h3);
        $sheet->getStyle("A$h3")->getFont()->setItalic(true);
        $sheet->getStyle("A$h3")->getFont()->setSize(9);

        $sheet->setCellValue("A$h4", "Informasi: Kolom Kode Pelanggan Diwajibkan Copy Paste Dari Sheet Pelanggan yang tersedia. Jika Pelanggan Lebih Dari 1 (satu), Isi kode pelanggan seperti yang sudah dicontohkan");
        $sheet->mergeCells("A$h4:" . $abjad[count($header)-1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(9);

        $sheet->setCellValue("A$h5", "Jika Toko/Pelanggan Belum Diketahui, Set Nilai True Pada Kolom & Kosongkan Kolom Kode Pelanggan.");
        $sheet->mergeCells("A$h5:" . $abjad[count($header)-1] . $h5);
        $sheet->getStyle("A$h5")->getFont()->setItalic(true);
        $sheet->getStyle("A$h5")->getFont()->setSize(9);

        /* STYLE HEADER */
        $sheet->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->duplicateStyle($sharedStyle3, $abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7);
        $sheet->getStyle($abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FF92D050');

        /* SET HEADER */
        for ($i = 0; $i < count($header); $i++) {
            $sheet->setCellValue($abjad[$i] . $h7, $header[$i]);
        }
        $sheet->mergeCells($abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h1);
        $sheet->mergeCells($abjad[0] . $h2 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->setTitle('CUSTOMER PENYETOR');
        
        /* SET WIDTH */
        $widths = [5,20,15,15,17,40,25];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /* CONTOH */
        $x = 8;   
        $y = 38; // BATAS BARIS YANG DI SIAPKAN UNTUK DI ISI USER

        $contoh = [
            1,
            'Sisi',
            '08123023316',
            '67567809',
            'FALSE',
            'Jl. Industri I No.1, Kota Cimahi, Jawa Barat 40234',
            'CXXX01,CXXX02,CXXX03'
        ];

        foreach ($contoh as $i => $val) {
            $sheet->setCellValue($abjad[$i] . $x, $val);
        }

        /* STYLE ISI */
        $sheet->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);

        /** CONTOH WARNA KUNING */
        $sheet->getStyle($abjad[0] . $x . ":" . $abjad[count($header) - 1] . $x)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        /** FORMAT DI UBAH TEXT */
        $sheet->getStyle("$abjad[1]$x:$abjad[5]$y")
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

        // Data validation untuk kolom Toko Belum Diketahui
        $validation = $sheet->getCell("$abjad[4]$x")->getDataValidation();
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Input Salah');
        $validation->setError('Gunakan hanya TRUE atau FALSE.');
        $validation->setPromptTitle('Pilih Status');
        $validation->setPrompt('Silakan pilih TRUE atau FALSE.');
        $validation->setFormula1('"TRUE,FALSE"');

        // Terapkan ke seluruh baris status
        for ($r = $x; $r <= $y; $r++) {
            $sheet->getCell("$abjad[4]$r")->setDataValidation(clone $validation);
        }


        /** SHEET 2 CUSTOMER */
        $sheetCustomer = $spreadsheet->createSheet();
        $sheetCustomer->setTitle('PELANGGAN');

        /* TITLE */
        $sheetCustomer->setCellValue('A1', 'DAFTAR PELANGGAN/CUSTOMER');
        $sheetCustomer->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheetCustomer->mergeCells("A1:C1");

        /* HEADER */
        $sheetCustomer->setCellValue('A3', 'Kode Pelanggan');
        $sheetCustomer->setCellValue('B3', 'Nama Pelanggan');
        $sheetCustomer->setCellValue('C3', 'Area');

        /* QUERY */
        $customer = $this->db->query("
            select i_customer, e_customer_name, b.e_area
            from tr_customer a
            inner join tr_area b on a.id_area = b.id
            where a.id_company = $this->id_company
            and a.f_status is true
            order by 2 asc
        ");

        /* DATA */
        $rowCustomer = 4;
        foreach ($customer->result() as $r) {
            $sheetCustomer->setCellValueExplicit(
                "A$rowCustomer",
                $r->i_customer,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $sheetCustomer->setCellValueExplicit(
                "B$rowCustomer",
                $r->e_customer_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $sheetCustomer->setCellValueExplicit(
                "C$rowCustomer",
                $r->e_area,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowCustomer++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowCustomer > 4) {

            $sheetCustomer->duplicateStyle(
                $sharedStyle2,
                "A3:A" . ($rowCustomer-1)
            );

            $sheetCustomer->duplicateStyle(
                $sharedStyle2,
                "B3:B" . ($rowCustomer-1)
            );

            $sheetCustomer->duplicateStyle(
                $sharedStyle2,
                "C3:C" . ($rowCustomer-1)
            );

            $sheetCustomer->getStyle("A4:C" . ($rowCustomer-1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetCustomer->getStyle('A3:C3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetCustomer->getStyle('A3:C3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetCustomer->getColumnDimension('A')->setWidth(15);
        $sheetCustomer->getColumnDimension('B')->setWidth(25);
        $sheetCustomer->getColumnDimension('C')->setWidth(20);

        /** KUNCI */
        $protection = $sheetCustomer->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 2 AREA */

        $spreadsheet->setActiveSheetIndex(0);

        $nama_file = "Template_Penyetor.xls";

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

    public function import()
    {
        $tmpFilePath = $_FILES['uploadFile']['tmp_name'];
        $nameFile = $_FILES['uploadFile']['name'];
        $uploaddir = "./export/";

        // buat folder jika belum ada
        if (!is_dir($uploaddir)) {
            mkdir($uploaddir, 0777, true);
        }

        $uploadFile = $uploaddir . $nameFile;
        if (!move_uploaded_file($tmpFilePath, $uploadFile)) {
            echo json_encode(['status' => false, 'message' => 'Gagal upload file']);
            return;
        }

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($uploadFile);
        $sheet = $spreadsheet->getActiveSheet();
        $data = [];

        // baris data mulai dari baris ke-9 (karena 1-8 judul, header, contoh dll)
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        
        for ($row = 9; $row <= $highestRow; $row++) {

            $f_valid = 't';
        
            $e_penyetor_name     = trim($sheet->getCell("B$row")->getValue());
            $n_telepon_penyetor  = trim($sheet->getCell("C$row")->getValue());
            $n_rekening_penyetor  = trim($sheet->getCell("D$row")->getValue());
            $f_unknown_pelanggan = trim($sheet->getCell("E$row")->getValue());
            $e_alamat_penyetor   = trim($sheet->getCell("F$row")->getValue());
            $customer_penyetor   = trim($sheet->getCell("G$row")->getValue());

            if ($e_penyetor_name == '' && $f_unknown_pelanggan == '' && $e_alamat_penyetor == '') continue;

            /* ================= CHECK NAMA PENYETOR ================= */
            if ($e_penyetor_name == '') {
                $f_valid = 'f';
            }

            // JIKA PELANGGAN TIDAK DIKETAHUI BERNILAI FALSE TETAPI TIDAK ADA KODE PELANGGAN MAKA TIDAK VALID
            if (($f_unknown_pelanggan == 'FALSE' || $f_unknown_pelanggan == 'f' || $f_unknown_pelanggan == 'false') && $customer_penyetor == '') {
                $f_valid = 'f';
            }

            /* ================= AMBIL DETAIL CUSTOMER ================= */
            $detailCustomers = [];
            if ($customer_penyetor != '') {

                $listCustomer = explode(',', $customer_penyetor);
                foreach ($listCustomer as $cust) {

                    if ($cust === '') {
                        $f_valid = 'f';
                        continue;
                    }

                    $detail = $this->db->query("
                        SELECT 
                            a.i_customer,
                            a.e_customer_name,
                            b.e_area
                        FROM tr_customer a
                        INNER JOIN tr_area b ON a.id_area = b.id
                        WHERE a.i_customer = ?
                        AND a.id_company = ?
                    ", [$cust, $this->id_company])->row();

                    if ($detail) {
                        $detailCustomers[] = $detail;
                    } else {
                        $f_valid = 'f';
                    }
                }
            }

        
            $data[] = [
                'row' => $row,
                'e_penyetor_name'     => $e_penyetor_name,
                'n_telepon_penyetor'  => $n_telepon_penyetor,
                'n_rekening_penyetor' => $n_rekening_penyetor,
                'f_unknown_pelanggan' => $f_unknown_pelanggan,
                'e_alamat_penyetor'   => $e_alamat_penyetor,
                'customer_penyetor'   => $customer_penyetor,
                'detail_customers'    => $detailCustomers,
                'f_valid'             => $f_valid
            ];
        }

        $viewdata = [
            'folder'        => $this->global['folder'],
            'title'         => 'Review Import',
            'title_list'    => 'List ' . $this->global['title'],
            'rows'          => $data
        ];

        if (file_exists($uploadFile)) {
            unlink($uploadFile);
        }

        echo $this->load->view(
            $this->global['folder'].'/vformreviewexport',
            $viewdata,
            true
        );
    }

    public function actUpload()
    {
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $f_valid    = $this->input->post('f_valid');
        $e_penyetor_name      = $this->input->post('e_penyetor_name');
        $n_telepon_penyetor = $this->input->post('n_telepon_penyetor');
        $n_rekening_penyetor    = $this->input->post('n_rekening_penyetor');
        $f_unknown_pelanggan = $this->input->post('f_unknown_pelanggan');
        $e_alamat_penyetor   = $this->input->post('e_alamat_penyetor');
        $customer_penyetor   = $this->input->post('customer_penyetor');

        $this->db->trans_begin();

        foreach ($e_penyetor_name as $i => $penyetor) {

            if ($f_valid[$i] != 't') continue;

            $i_penyetor = $this->mmaster->running_number($penyetor);

            $insert = [
                'id_company' => $this->id_company,
                'i_penyetor' => $i_penyetor,
                'e_penyetor_name'      => $e_penyetor_name[$i],
                'n_telepon_penyetor' => $n_telepon_penyetor[$i],
                'n_rekening_penyetor'    => $n_rekening_penyetor[$i],
                'f_unknown_pelanggan'  => $f_unknown_pelanggan[$i],
                'e_alamat_penyetor'   => $e_alamat_penyetor[$i],
            ];
            $this->db->insert('tr_penyetor', $insert);
            $id_penyetor = $this->db->insert_id();

            // JIKA TOKO/PELANGGAN TIDAK DIKETAHUI BERNILAI TRUE, MAKA LAKUKAN PENGECEKAN XX SESUAI FUNGSI INSERT BAWAANYA
            if ($f_unknown_pelanggan[$i] == 'TRUE' || $f_unknown_pelanggan[$i] == 't' || $f_unknown_pelanggan[$i] == 'true') {
                $id_customer = $this->mmaster->check_dummy_customer_xx();
                $this->mmaster->check_dummy_salesman_xx();

                $this->mmaster->insert_item($id_penyetor, $id_customer);
                
            } else {
                $listCustomer = explode(',', $customer_penyetor[$i]);
                foreach ($listCustomer as $cust) {
                    if ($cust == '') continue;
    
                    $idcust = $this->db->query("
                        SELECT id 
                        FROM tr_customer
                        WHERE i_customer = ?
                        AND id_company = ?
                    ", [$cust, $this->id_company])->row();
        
                    if ($idcust) {
                        $this->mmaster->insert_item($id_penyetor, $idcust->id);
                    }
                }
            }

        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Customer Penyetor Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Customer Penyetor Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }
}
/* End of file Cform.php */