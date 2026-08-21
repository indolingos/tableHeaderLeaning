<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2040317';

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
        $i_area = $this->input->post('i_area', TRUE);
        if ($i_area == '') {
            $i_area = $this->uri->segment(6);
            if ($i_area == '') {
                $i_area = 'all';
            }
        }
        $i_pv_type = $this->input->post('i_pv_type', TRUE);
        if ($i_pv_type == '') {
            $i_pv_type = $this->uri->segment(6);
            if ($i_pv_type == '') {
                $i_pv_type = 'all';
            }
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'i_area' => $i_area,
            'area' => $this->mmaster->area()->result(),
            'i_pv_type' => $i_pv_type,
            'pvtype' => $this->mmaster->pvtype()->result(),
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
        $i_area = $this->input->post('i_area', TRUE);
        if ($i_area == '') {
            $i_area = $this->uri->segment(6);
            if ($i_area == '') {
                $i_area = 'all';
            }
        }
        $i_pv_type = $this->input->post('i_pv_type', TRUE);
        if ($i_pv_type == '') {
            $i_pv_type = $this->uri->segment(7);
            if ($i_pv_type == '') {
                $i_pv_type = 'all';
            }
        }

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto, $i_area, $i_pv_type);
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
            'number' => "PV-" . date('ym') . "-0001",
            'dfrom' => $this->uri->segment(4),
            'dto' => $this->uri->segment(5),
            'area' => $this->mmaster->area()->result(),
            'pvtype' => $this->mmaster->pvtype()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function number()
    {
        $number = "";
        $d_pv = $this->input->post('d_pv');
        $i_bagian = $this->input->post('i_bagian');
        $i_area = $this->input->post('i_area');
        $i_pv_type = $this->input->post('i_pv_type');
        $i_coa = $this->input->post('i_coa');
        $id = $this->input->post('id');
        if (strlen($d_pv) > 0 && $i_coa != null) {
            $number = $this->mmaster->runningnumber(format_ym($d_pv), format_Y($d_pv), $i_bagian, $i_area, $i_pv_type, $i_coa, $id);
            // $number = $this->mmaster->generate_nomor_dokumen($i_bagian, $i_tujuan=null, $d_pv);
            // $number = $this->mmaster->runningnumber($d_pv, $i_bagian, $i_area, $i_pv_type, $i_coa);
        }
        echo json_encode($number);
    }

    /*----------  CARI BARANG  ----------*/

    public function coa_type()
    {
        $filter = [];
        $i_area = _get('i_area');
        $i_pv_type = _get('i_pv_type');
        $date_document = (_get('date_document') == '') ? date('Y-m-d') : formatYmd(_get('date_document'));
        if ($i_area != '' && $i_pv_type != '') {
            $data = $this->mmaster->coa_type(str_replace("'", "", $this->input->get('q')), $i_pv_type, $i_area, $date_document);
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id' => $row->i_coa,
                        'text' => $row->i_coa_id . ' ~ ' . $row->e_coa_name,
                        'userdata' => [
                            'i_coa' => $row->i_coa_id,
                            'f_ayat_silang' => $row->f_ayat_silang,
                        ]
                    );
                }
            } else {
                $filter[] = array(
                    'id' => null,
                    'text' => "Tidak Ada Data"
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

    /*----------  CARI BARANG  ----------*/

    public function type()
    {
        $filter = [];
        $q = replace_kutip(_get('q'));
        $i_area = replace_kutip(_get('i_area'));
        $data = $this->mmaster->get_type($q, $i_area);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->i_pv_type,
                    'text' => $row->i_pv_type_id . ' - ' . $row->e_pv_type_name,
                    'userdata' => [
                        'i_pv_type_id' => $row->i_pv_type_id
                    ]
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

    /*----------  CARI AREA  ----------*/

    public function area()
    {
        $filter = [];
        $data = $this->mmaster->get_area(str_replace("'", "", $this->input->get('q')));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id' => $row->id,
                'text' => $row->i_area . ' - ' . $row->e_area,
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI COA  ----------*/

    public function coa()
    {
        $filter = [];
        $i_pv_type = $this->input->get('i_pv_type');
        if ($i_pv_type != '') {
            $data = $this->mmaster->coa(str_replace("'", "", $this->input->get('q')), $i_pv_type);
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->i_coa,
                    'text' => $row->i_coa_id . ' - ' . $row->e_coa_name,
                    'param' => $row->f_alokasi_hutang_lain,
                    'name' => $row->name,
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => 'Pilih Jenis',
            );
        }
        echo json_encode($filter);
    }

    public function get_hll()
	{

		$filter = [];
		$cari   = replace_kutip($this->input->get('q'));
		$f_alokasi_hl   = replace_kutip($this->input->get('f_alokasi_hl'));
        if($f_alokasi_hl == 't') {
            $data = $this->mmaster->get_hll($cari);
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->name,
                    'param' => $row
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih CoA Hutang Lain-lain Piutang Dagang',
                'param' => null
            );
        }
		echo json_encode($filter);
	}

    public function referensi_type()
    {
        $filter = [];
        $data = $this->mmaster->reference_type(str_replace("'", "", $this->input->get('q')));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id' => $row->i_pv_refference_type,
                'text' => $row->e_pv_refference_type_name,
            );
        }
        echo json_encode($filter);
    }

    public function referensi()
    {
        $filter = [];
        $i_pv_refference_type = $this->input->get('i_pv_refference_type');
        $i_area = $this->input->get('i_area');
        if ($i_pv_refference_type != '') {
            $data = $this->mmaster->referensi(str_replace("'", "", $this->input->get('q')), $i_pv_refference_type);
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->kode . ' - ' . $row->v_jumlah,
                );
            }
        } else {
            $filter[] = array(
                'id' => null,
                'text' => 'Pilih Tunai/Giro/Transfer',
            );
        }
        echo json_encode($filter);
    }

    public function get_detail_referensi()
    {
        header("Content-Type: application/json", true);
        $id = $this->input->post('id', true);
        $i_pv_refference_type = $this->input->post('i_pv_refference_type', true);
        $data = '';
        if (strlen($id) > 0 && strlen($i_pv_refference_type) > 0) {
            $data = array(
                'detail' => $this->mmaster->get_detail_referensi($id, $i_pv_refference_type)->result_array()
            );
        }
        echo json_encode($data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_bagian = $this->input->post('i_bagian');
        $i_pv_id = $this->input->post('i_pv_id');
        $d_pv = $this->input->post('d_pv');
        if (strlen($d_pv) > 0) {
            $d_pv = formatYmd($d_pv);
        } else {
            $d_pv = date('Y-m-d');
        }
        $i_area = $this->input->post('i_area');
        $i_pv_type = $this->input->post('i_pv_type');
        $i_coa = $this->input->post('i_coa');
        $e_remark = $this->input->post('e_remark');
        $v_pv = str_replace(",", "", $this->input->post('v_pv'));
        $jml = $this->input->post('jml');
        if ($i_bagian != '' && $d_pv != '' && $i_pv_id != '' && $i_pv_type != '' && $i_coa != '' && $v_pv > 0 && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->create_header($id, $i_bagian, $i_pv_id, $i_pv_type, $i_area, $i_coa, $d_pv, $v_pv, $e_remark);
            $no = 0;
            for ($x = 1; $x <= $jml; $x++) {
                $i_coa_item = $this->input->post('i_coa_item_' . $x);
                $d_bukti = $this->input->post('d_bukti_' . $x);
                if (strlen($d_bukti) > 0) {
                    $d_bukti = formatYmd($d_bukti);
                } else {
                    $d_bukti = date('Y-m-d');
                }
                $i_area_item = $this->input->post('i_area_item_' . $x);
                $i_pv_refference_type = $this->input->post('i_pv_refference_type_' . $x);
                $i_pv_refference_type = (strlen($i_pv_refference_type) > 0) ? $i_pv_refference_type : NULL;
                $i_pv_refference = $this->input->post('i_pv_refference_' . $x);
                $i_pv_refference = (strlen($i_pv_refference) > 0) ? $i_pv_refference : NULL ;
                $i_hl_refference = $this->input->post('i_hl_refference_' . $x);
                $i_hl_refference = (strlen($i_hl_refference) > 0) ? $i_hl_refference : NULL ;
                $table_name = $this->input->post('table_name_' . $x);
                $table_name = (strlen($table_name) > 0) ? $table_name : NULL ;
                $e_remark_item = $this->input->post('e_remark_item_' . $x);
                $v_pv_item = str_replace(",", "", $this->input->post('v_pv_item_' . $x));
                $e_coa_name = $this->db->query("SELECT e_coa_name FROM tr_coa WHERE id = '$i_coa' ")->row()->e_coa_name;
                if ($i_coa_item != "" && $d_bukti != "" && $i_area_item != "") {
                    $no++;
                    $this->mmaster->create_detail($id, $i_area_item, $i_coa_item, $d_bukti, $e_coa_name, $v_pv_item, $e_remark_item, $no, $i_pv_refference_type, $i_pv_refference, $i_hl_refference, $table_name);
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
                    'kode' => $i_pv_id,
                    'id' => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode' => $i_pv_id,
                'id' => null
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
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area' => $this->mmaster->area()->result(),
            'pvtype' => $this->mmaster->pvtype()->result(),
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
        $i_bagian = $this->input->post('i_bagian');
        $i_pv_id = $this->input->post('i_pv_id');
        $d_pv = $this->input->post('d_pv');
        if (strlen($d_pv) > 0) {
            $d_pv = formatYmd($d_pv);
        } else {
            $d_pv = date('Y-m-d');
        }
        $i_area = $this->input->post('i_area');
        $i_pv_type = $this->input->post('i_pv_type');
        $i_coa = $this->input->post('i_coa');
        $e_remark = $this->input->post('e_remark');
        $v_pv = str_replace(",", "", $this->input->post('v_pv'));
        $jml = $this->input->post('jml');
        if ($i_bagian != '' && $d_pv != '' && $i_pv_id != '' && $i_pv_type != '' && $i_coa != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update_header($id, $i_bagian, $i_pv_id, $i_pv_type, $i_area, $i_coa, $d_pv, $v_pv, $e_remark);
            $this->mmaster->delete($id);
            $no = 0;
            for ($x = 1; $x <= $jml; $x++) {
                $i_coa_item = $this->input->post('i_coa_item_' . $x);
                $d_bukti = $this->input->post('d_bukti_' . $x);
                if (strlen($d_bukti) > 0) {
                    $d_bukti = formatYmd($d_bukti);
                } else {
                    $d_bukti = date('Y-m-d');
                }
                $i_area_item = $this->input->post('i_area_item_' . $x);
                $i_pv_refference_type = $this->input->post('i_pv_refference_type_' . $x);
                $i_pv_refference_type = (strlen($i_pv_refference_type) > 0) ? $i_pv_refference_type : NULL;
                $i_pv_refference = $this->input->post('i_pv_refference_' . $x);
                $i_pv_refference = (strlen($i_pv_refference) > 0) ? $i_pv_refference : NULL ;
                $i_hl_refference = $this->input->post('i_hl_refference_' . $x);
                $i_hl_refference = (strlen($i_hl_refference) > 0) ? $i_hl_refference : NULL ;
                $table_name = $this->input->post('table_name_' . $x);
                $table_name = (strlen($table_name) > 0) ? $table_name : NULL ;
                $e_remark_item = $this->input->post('e_remark_item_' . $x);
                $v_pv_item = str_replace(",", "", $this->input->post('v_pv_item_' . $x));
                $e_coa_name = $this->db->query("SELECT e_coa_name FROM tr_coa WHERE id = '$i_coa' ")->row()->e_coa_name;
                if ($i_coa_item != "" && $d_bukti != "" && $i_area_item != "") {
                    $no++;
                    $this->mmaster->create_detail($id, $i_area_item, $i_coa_item, $d_bukti, $e_coa_name, $v_pv_item, $e_remark_item, $no, $i_pv_refference_type, $i_pv_refference, $i_hl_refference, $table_name);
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
                    'kode' => $i_pv_id,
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

            $saldo = $this->mmaster->cek_saldo($id);
            if ($saldo !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Nilai Voucher '.$saldo
                ]);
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
            'folder' => $this->global['folder'],
            'title' => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area' => $this->mmaster->area()->result(),
            'pvtype' => $this->mmaster->pvtype()->result(),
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
            'folder' => $this->global['folder'],
            'title' => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area' => $this->mmaster->area()->result(),
            'pvtype' => $this->mmaster->pvtype()->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function cetak()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id = decrypt_url($this->uri->segment(4));
        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id,
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'data' => $this->mmaster->dataedit($id)->row(),
            'data_detail' => $this->mmaster->dataeditdetail($id)->result(),
            'company' => $this->db->get_where('public.company', ['id' => $this->id_company])->row(),
        );

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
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

    public function coa_get_saldo()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $i_bagian = $this->input->post('i_bagian');
        $i_coa = $this->input->post('i_coa');
        $d_pv = $this->input->post('d_pv');

        if ($i_bagian != '' and $i_coa != '') {
            /** params */
            $id_company = $this->id_company;

            $today1 = date('Y-m-01', strtotime($d_pv));
            $today2 = date('Y-m-d', strtotime($d_pv));
            $e_periode = date('Ym', strtotime($d_pv));

            $jangka_awal = date('1970-01-01');
            $jangka_akhir = date('1970-01-01');

            // $today = date('Y-m-d');
            // $e_periode = date('Ym', strtotime($today));

            // $jangka_awal = date('1970-01-01');
            // $jangka_akhir = date('Y-m-d', strtotime("-1 days"));

            // /** jika tanggal ditentukan, maka hitung saldo sampai dengan tanggal tersebut */
            // if ($d_entry != null) {
            //     $today = $d_entry;
            //     $e_periode = date('Ym', strtotime($d_entry));
            //     $jangka_akhir = date('Y-m-d', strtotime("$d_entry -1 days"));
            // }

            $data = $this->mmaster->coa_get_saldo($id_company, $i_bagian, $e_periode, $i_coa, $jangka_awal, $jangka_akhir, $today1, $today2);

            $response['message'] = 'success';
            $response['data'] = $data->row();
        }

        echo json_encode($response);
    }

    public function refresh_ulang()
    {
        $response = [
            'status' => 'error',
            'message' => 'An error occured'
        ];

        $id = decrypt_url($this->input->post('id', true));
        // $id = $this->input->post('id', true);

        $check = $this->mmaster->validasi_refresh($id);

        if ($check->num_rows() > 0) {
            echo json_encode([
                'status' => 'failed',
                'message' => 'Dokumen Sudah Di Alokasikan',
                'alokasi' => $check->row()->i_alokasi
            ]);
            return;
        }

        $this->db->trans_begin();
        $this->mmaster->refresh_ulang($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Refresh Ulang ' . $this->global['folder'] . ' Id : ' . $id);

            $response['status'] = 'success';
            $response['message'] = 'Refresh ulang FC berhasil';
        }

        echo json_encode($response);
    }

    public function revisi_pv()
    {
        $data = [
            'folder' => $this->global['folder'],
            'title' => 'Revisi PV',
            'response' => []
        ];

        $_post = $this->input->post();
        if ($_post != null) {
            $id_company = $_post['id_company'];
            $text_i_pv_id = $_post['text_i_pv_id'];

            if (strpos($text_i_pv_id, ",") !== false) {
                $arr_i_pv_id = explode(",", $text_i_pv_id);
                foreach ($arr_i_pv_id as $i_pv_id) {
                    $_i_pv_id = $this->sanitize_input($i_pv_id);
                    $result = $this->revisi_pv_exec($id_company, $_i_pv_id);
                    $data['response'][] = $result;
                }
            } else {
                $i_pv_id = $this->sanitize_input($text_i_pv_id);
                $result = $this->revisi_pv_exec($id_company, $i_pv_id);
                $data['response'][] = $result;
            }
        }

        $this->load->view($this->global['folder'] . '/vform_revisi', $data);
    }

    protected function revisi_pv_exec($id_company, $i_pv_id)
    {
        $result = [
            'data' => [],
            'status' => 'false',
            'message' => 'Parameter salah'
        ];

        if ($id_company != '' && $i_pv_id != '') {
            $count_error = 0;
            /** validasi pv: status harus 6 */
            $is_valid = $this->mmaster->is_pv_valid($id_company, $i_pv_id);
            if (!$is_valid) {
                ++$count_error;
                $result['message'] = $i_pv_id . ' Voucher Tidak valid';
            }

            /** validasi alokasi: status harus 6 */
            $is_valid = $this->mmaster->is_alokasi_hutang_valid($id_company, $i_pv_id);
            if (!$is_valid) {
                ++$count_error;
                $result['message'] = $i_pv_id . ' Alokasi Tidak valid';
            }

            if ($count_error > 0) {
                return $result;
            }

            /** Batalkan alokasi, kemudian kembalikan Nilai voucher dan nilai Nota */
            $this->db->trans_begin();
            $this->mmaster->revisi_pv_exec($id_company, $i_pv_id);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $result['message'] = $this->db->error();
            } else {
                $this->db->trans_commit();
                $result['status'] = 'true';
                $result['message'] = $i_pv_id . ' success';
            }
        }

        return $result;
    }

    private function sanitize_input($i_pv_id)
    {
        $text = str_replace(",", "", $i_pv_id);
        $text = str_replace("'", "", $text);
        return trim($text);
    }
}
/* End of file Cform.php */
