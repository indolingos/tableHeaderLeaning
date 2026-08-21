<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2040221';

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
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');
    }


    public function index()
    {
        $id_area = $this->input->post('id_area', TRUE);
        if ($id_area == '') {
            $id_area = $this->uri->segment(4);
        }
        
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

        $data = array(
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'all_area' => $this->mmaster->area()->result(),
            'id_area' => $id_area,
            'dfrom' => $dfrom,
            'dto' => $dto,
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        $id_area = $this->input->post('id_area', TRUE);
        if ($id_area == '') {
            $id_area = $this->uri->segment(4);
        }
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(5);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(6);
        }
        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $id_area, $dfrom, $dto);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'bagian' => $this->mmaster->bagian()->result(),
            'number' => "TTD-" . date('ym') . "-0001",
            'id_area' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'f_mode' => 'on',
            'f_filter' => 'on',
            'i_nota_mulai' => '',
            'i_nota_akhir' => '',
            'i_nota_id_mulai' => '',
            'i_nota_id_akhir' => '',
            'i_nota_satuan' => '',
            'all_area' => $this->mmaster->area()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }
    
	/** Get Data Nota */
	public function get_nota()
	{
		$filter = [];
		$cari   = str_replace("'", "", $this->input->get('q'));
		$i_area = $this->input->get('id_area');
		$periode = $this->input->get('periode');
		$awal_nota = $this->input->get('awal_nota');
		$isAkhir = $this->input->get('isAkhir');

		if($isAkhir == 'true' && $awal_nota == null) {
			$filter[] = array(
				'id'   => null,
				'text' =>'Pilih Awal Nota',
			);
			echo json_encode($filter);
			return;
		}

		if (($periode != '' || $periode != null)) {
			$data = $this->mmaster->get_nota($cari, $i_area, $periode, $awal_nota);
			foreach ($data->result() as $row) {
				$filter[] = array(
					'id'   => $row->i_nota_id,
					'text' => $row->i_nota,
				);
			}
		} else {
			$filter[] = array(
				'id'   => null,
				'text' => 'Pilih Periode',
			);
		}
		echo json_encode($filter);
	}
    
    public function get_nota_x()
    {
        $filter = [];
        $id_area = $this->input->get('id_area');
        $periode = $this->input->get('periode');
        $data = $this->mmaster->get_nota_x($id_area, $periode);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->i_nota_id,
                'text' => $row->i_nota,
            );
        }

        echo json_encode($filter);
    }

	/** Get Detail Nota */
	public function get_detail_nota_render()
	{
		header("Content-Type: application/json", true);
		$nota_satuan = $this->input->post('nota_satuan', TRUE);
		$awal_nota = $this->input->post('awal_nota', TRUE);
		$akhir_nota = $this->input->post('akhir_nota', TRUE);
		$id_area = $this->input->post('id_area', TRUE);
		$f_filter = $this->input->post('f_filter', TRUE);
		$query  = array(
			'detail' => $this->mmaster->get_detail_nota_render($id_area, $nota_satuan, $awal_nota, $akhir_nota, $f_filter)->result_array()
		);
		echo json_encode($query);
	}

	/** Get Detail Nota */
	public function get_detail_nota()
	{
		header("Content-Type: application/json", true);
		$id = $this->input->post('id', TRUE);
		$query  = array(
			'detail' => $this->mymodel->get_detail_nota($id)->result_array()
		);
		echo json_encode($query);
	}
    
    public function get_list_document()
    {
        $filter = [];
        $cari   = $this->input->post('q');
        $cari = trim($cari);
        $periode = $this->input->post('periode');
        $id_area   = $this->input->post('id_area');

        $id_company = $this->session->userdata('id_company');
        $data   = $this->mmaster->get_list_document($id_company, $d_from, $d_to, $id_area, $cari);
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_document,
                'text' => $key->i_document,
            );
        }
        echo json_encode($filter);
    }

    

    /*----------  MEMBUAT NOMOR DOKUMEN  ----------*/
    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $id_area =  $this->input->post('id_area', TRUE);
            $number = $this->mmaster->runningnumber($tgl, $ibagian, $id_area);
        }
        echo json_encode($number);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function cekkodeedit()
    {
        $data = $this->mmaster->cek_kodeedit($this->input->post('kode', TRUE), $this->input->post('kodeold', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  CARI BARANG  ----------*/

    public function nota()
    {
        $filter = [];
        $data = $this->mmaster->nota(str_replace("'", "", $this->input->get('q')), $this->input->get('id_area'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->i_document . ' - ' . $row->e_customer_name
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL NOTA  ----------*/

    public function detailnota()
    {
        header("Content-Type: application/json", true);
        $query = array(
            'detail' => $this->mmaster->detailnota($this->input->post('id'))->result_array()
        );
        echo json_encode($query);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->input->post('ibagian');
        $i_document = $this->input->post('i_document');
        $d_document = $this->input->post('d_document');
        if (strlen($d_document) > 0) {
            $d_document = formatYmd($d_document);
        } else {
            $d_document = date('Y-m-d');
        }
        $id_area = $this->input->post('id_area');
        $v_jumlah = $this->input->post('v_jumlah');
        $jml = $this->input->post('jml');

        if ($ibagian != '' && $d_document != '' && $ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->create_header($id, $i_document, $ibagian, $id_area, $d_document, $v_jumlah);
            $no = 0;
            for ($x = 1; $x <= $jml; $x++) {
                $id_nota = $this->input->post('id_nota' . $x);

                if ($id_nota != "" || $id_nota != NULL || strlen($id_nota) > 0) {
                    $no++;
                    $d_nota = $this->input->post('d_nota' . $x);
                    $v_bayar = str_replace(",", ".", $this->input->post('v_nota_' . $x));
                    $e_remark = $this->input->post('e_remark_' . $x);
                    $this->mmaster->create_detail($id, $id_nota, $d_nota, $v_bayar, $e_remark, $no);
                }
            }
            //die();
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                //$this->db->trans_rollback();
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_document,
                    'id' => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }

        $this->load->view('pesan2', $data);
    }


    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'id_area' => $this->uri->segment(5),
            'dfrom' => $this->uri->segment(6),
            'dto' => $this->uri->segment(7),
            'f_mode' => 'on',
            'f_filter' => 'on',
            'i_nota_mulai' => '',
            'i_nota_akhir' => '',
            'i_nota_id_mulai' => '',
            'i_nota_id_akhir' => '',
            'i_nota_satuan' => '',
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area' => $this->mmaster->area()->result(),
            'doc' => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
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

        $id = $this->input->post('id', TRUE);
        $ibagian = $this->input->post('ibagian');
        $i_document = $this->input->post('i_document');
        $d_document = $this->input->post('d_document');
        if (strlen($d_document) > 0) {
            $d_document = formatYmd($d_document);
        } else {
            $d_document = date('Y-m-d');
        }
        $id_area = $this->input->post('id_area');
        $v_jumlah = $this->input->post('v_jumlah');
        $jml = $this->input->post('jml');

        if ($ibagian != '' && $d_document != '' && $ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update_header($id, $i_document, $ibagian, $id_area, $d_document, $v_jumlah);
            $this->mmaster->delete($id);
            $no = 0;
            for ($x = 1; $x <= $jml; $x++) {
                $id_nota = $this->input->post('id_nota' . $x);
                if ($id_nota != "" || $id_nota != NULL || strlen($id_nota) > 0) {
                    $no++;
                    $d_nota = $this->input->post('d_nota' . $x);
                    $v_bayar = str_replace(",", ".", $this->input->post('v_nota_' . $x));
                    $e_remark = $this->input->post('e_remark_' . $x);
                    $this->mmaster->create_detail($id, $id_nota, $d_nota, $v_bayar, $e_remark, $no);
                }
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
                    'id' => $id
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode(true);
        }
    }

    /*----------  MEMBUKA MENU Approve  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'id_area'       => $this->uri->segment(5),
            'dfrom'         => $this->uri->segment(6),
            'dto'           => $this->uri->segment(7),
            'iapproveurutan'=> $this->i_approve_urutan,
            'ilevel'        => $this->i_level,
            'idepartment'   => $this->i_departement,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area'          => $this->mmaster->area()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'id_area'       => $this->uri->segment(5),
            'dfrom'         => $this->uri->segment(6),
            'dto'           => $this->uri->segment(7),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area'          => $this->mmaster->area()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function receive()
    {

        $data = check_role($this->i_menu, 9);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Receive " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'id_area'       => $this->uri->segment(5),
            'dfrom'         => $this->uri->segment(6),
            'dto'           => $this->uri->segment(7),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area'          => $this->mmaster->area()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
        );

        $this->Logger->write('Membuka Menu Receive ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformreceive', $data);
    }

    public function update_receive()
    {
        $data = check_role($this->i_menu, 9);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_receive = $this->input->post('d_receive');
        $jml = $this->input->post('jml');
        if (strlen($d_receive) > 0) {
            $d_receive = formatYmd($d_receive);
        } else {
            $d_receive = date('Y-m-d');
        }
        $this->db->trans_begin();
        $this->mmaster->update_receive($id, $d_receive);
        for ($x = 1; $x <= $jml; $x++) {
            $id = $this->input->post('id_ttb_item' . $x);
            $id_nota = $this->input->post('id_nota' . $x);
            $f_receive = $this->input->post('f_check'.$x) == 'on' ? 't' : 'f';
            $this->mmaster->update_receive_detail($id, $id_nota, $f_receive);
        }
        $data = array(
            'sukses' => true,
            'kode' => $i_document,
            'id' => $id
        );
        $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
        $this->db->trans_commit();
        //$this->db->trans_rollback();
        $this->load->view('pesan2', $data);
    }


}
/* End of file Cform.php */