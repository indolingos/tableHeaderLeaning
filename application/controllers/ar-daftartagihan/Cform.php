<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2040212';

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
        $this->global['title2'] = 'Kontra Bon';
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

        $data = array(
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'title2' => $this->global['title2'],
            'dfrom' => $dfrom,
            'dto' => $dto,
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

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto);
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
            'number' => "DT-" . date('ym') . "-0001",
            'dfrom' => $this->uri->segment(4),
            'dto' => $this->uri->segment(5),
            'area' => $this->mmaster->area()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function tambah2()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title2'],
            'title_list' => 'List ' . $this->global['title2'],
            'bagian' => $this->mmaster->bagian()->result(),
            'number' => "KTR-" . date('ym') . "-0001",
            'dfrom' => $this->uri->segment(4),
            'dto' => $this->uri->segment(5),
            'area' => $this->mmaster->area()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title2']);

        $this->load->view($this->global['folder'] . '/vformadd2', $data);
    }

    /*----------  CARI PELANGGAN  ----------*/

    public function customer()
    {
        $filter = [];
        $iarea  = $this->input->get('iarea');
        $data   = $this->mmaster->customer(str_replace("'", "", $this->input->get('q')), $iarea);
        // if($iarea!=''){
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_customer_name . " (" . $key->i_customer . ") "
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pelanggan Tidak Ada',
            );
        }
        // }else{
        //     $filter[] = array(
        //         'id'   => null,  
        //         'text' => 'Pilih Area',
        //     );
        // }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL PELANGGAN  ----------*/

    public function getdetailcustomer()
    {
        header("Content-Type: application/json", true);
        if ($this->input->post('idcustomer', TRUE) != '') {
            echo json_encode($this->mmaster->getdetailcustomer($this->input->post('idcustomer'))->result_array());
        } else {
            echo json_encode(0);
        }
    }

    /*----------  MEMBUAT NOMOR DOKUMEN  ----------*/
    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('i_area', TRUE), $this->input->post('id', TRUE));
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $i_area =  $this->input->post('i_area', TRUE);
            $number = $this->mmaster->runningnumber($tgl, $ibagian, $i_area);
        }
        echo json_encode($number);
    }

    /*----------  MEMBUAT NOMOR DOKUMEN  ----------*/
    public function number2()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('i_area', TRUE), $this->input->post('id', TRUE));
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $i_area =  $this->input->post('i_area', TRUE);
            $number = $this->mmaster->runningnumber2($tgl, $ibagian, $i_area);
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
        $data = $this->mmaster->nota(str_replace("'", "", $this->input->get('q')), $this->input->get('i_area'));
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

    /*----------  CARI BARANG  ----------*/

    public function nota2()
    {
        $filter = [];
        $data = $this->mmaster->nota2(str_replace("'", "", $this->input->get('q')), $this->input->get('i_area'), $this->input->get('icustomer'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->i_document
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
        $i_dt_id = $this->input->post('i_dt_id');
        $d_dt = $this->input->post('d_dt');
        if (strlen($d_dt) > 0) {
            $d_dt = formatYmd($d_dt);
        } else {
            $d_dt = date('Y-m-d');
        }
        $i_area = $this->input->post('i_area');
        $v_jumlah = $this->input->post('v_jumlah');
        $jml = $this->input->post('jml');

        /** opsional, ID Salesman */
        $arr_id_salesman = $this->input->post('arr_id_salesman');

        if ($ibagian != '' && $d_dt != '' && $ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->create_header($id, $i_dt_id, $ibagian, $i_area, $d_dt, $v_jumlah, $f_kontra_bon='f', $arr_id_salesman);
            $no = 0;
            for ($x = 1; $x <= $jml; $x++) {
                $i_nota = $this->input->post('i_nota' . $x);

                if ($i_nota != "" || $i_nota != NULL || strlen($i_nota) > 0) {
                    $no++;
                    $d_nota = $this->input->post('d_nota_' . $x);
                    $v_bayar = str_replace(",", ".", $this->input->post('v_nota_' . $x));
                    $v_sisa = str_replace(",", ".", $this->input->post('v_sisa_' . $x));
                    $this->mmaster->create_detail($id, $i_nota, $d_nota, $v_sisa, $v_bayar, $no);
                }
            }
            //die();
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_dt_id,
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

    public function simpan2()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian = $this->input->post('ibagian');
        $i_dt_id = $this->input->post('i_dt_id');
        $d_dt = $this->input->post('d_dt');
        if (strlen($d_dt) > 0) {
            $d_dt = formatYmd($d_dt);
        } else {
            $d_dt = date('Y-m-d');
        }
        $i_area = $this->input->post('i_area');
        $v_jumlah = $this->input->post('v_jumlah');
        $jml = $this->input->post('jml');

        if ($ibagian != '' && $d_dt != '' && $ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->create_header($id, $i_dt_id, $ibagian, $i_area, $d_dt, $v_jumlah,'t');
            $no = 0;
            for ($x = 1; $x <= $jml; $x++) {
                $i_nota = $this->input->post('i_nota' . $x);

                if ($i_nota != "" || $i_nota != NULL || strlen($i_nota) > 0) {
                    $no++;
                    $d_nota = $this->input->post('d_nota_' . $x);
                    $v_bayar = str_replace(",", ".", $this->input->post('v_nota_' . $x));
                    $v_sisa = str_replace(",", ".", $this->input->post('v_sisa_' . $x));
                    $this->mmaster->create_detail($id, $i_nota, $d_nota, $v_sisa, $v_bayar, $no);
                }
            }
            //die();
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_dt_id,
                    'id' => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title2'] . ' Id : ' . $id);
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
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area' => $this->mmaster->area()->result(),
            'doc' => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
            'list_salesman' => $this->mmaster->get_list_salesman()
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
        $i_dt_id = $this->input->post('i_dt_id');
        $d_dt = $this->input->post('d_dt');
        if (strlen($d_dt) > 0) {
            $d_dt = formatYmd($d_dt);
        } else {
            $d_dt = date('Y-m-d');
        }
        $i_area = $this->input->post('i_area');
        $v_jumlah = $this->input->post('v_jumlah');
        $jml = $this->input->post('jml');

        /** opsional, ID Salesman */
        $arr_id_salesman = null;
        if (@$this->input->post('arr_id_salesman') != null) {
            $arr_id_salesman = $this->input->post('arr_id_salesman');
        }

        if ($ibagian != '' && $d_dt != '' && $ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update_header($id, $i_dt_id, $ibagian, $i_area, $d_dt, $v_jumlah, $arr_id_salesman);
            $this->mmaster->delete($id);
            $no = 0;
            for ($x = 1; $x <= $jml; $x++) {
                $i_nota = $this->input->post('i_nota' . $x);
                if ($i_nota != "" || $i_nota != NULL || strlen($i_nota) > 0) {
                    $no++;
                    $d_nota = $this->input->post('d_nota_' . $x);
                    $v_bayar = str_replace(",", ".", $this->input->post('v_nota_' . $x));
                    $v_sisa = str_replace(",", ".", $this->input->post('v_sisa_' . $x));
                    $this->mmaster->create_detail($id, $i_nota, $d_nota, $v_sisa, $v_bayar, $no);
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
                    'kode' => $i_dt_id,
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
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area'          => $this->mmaster->area()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
            'list_salesman' => $this->mmaster->get_list_salesman()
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
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'area'          => $this->mmaster->area()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
            'list_salesman' => $this->mmaster->get_list_salesman()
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
        $param = $this->uri->segment(5);
        $customer = $this->mmaster->data_customer($id);
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'company'       => $this->db->get_where('public.company',['id'=>$this->id_company])->row(),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($id)->row(),
            'detail'        => $this->mmaster->dataeditdetail($id)->result(),
            'customer'      => $customer->row(),
            'jml_customer'  => $customer->num_rows()
        );

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        if ($param == 't') {
            $this->load->view($this->global['folder'] . '/print2', $data);
        }else{
            $this->load->view($this->global['folder'] . '/print3', $data);
        }
    }

    public function updateprint()
    {

        $id = $this->input->post('id', true);
        $f_kontra_bon = $this->input->post('f_kontra_bon', false);
        $this->db->trans_begin();
        $this->mmaster->updateprint($id);
        if (@$f_kontra_bon != null && $f_kontra_bon == 't') {
            $this->mmaster->update_f_kontrabon($id);
        }
        // $this->mmaster->update_f_kontrabon($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo 'fail';
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Print ' . $this->global['folder'] . ' Id : ' . $id);
            echo $id;
        }
    }

    public function refresh_ulang()
    {
        $response = [
            'status' => 'error',
            'message' => 'An error occured'
        ];

        $id = decrypt_url($this->input->post('id', true));
        $this->db->trans_begin();
        $this->mmaster->refresh_ulang($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Refresh Ulang ' . $this->global['folder'] . ' Id : ' . $id);
            
            $response['status'] = 'success';
            $response['message'] = 'Refresh ulang DT berhasil';
        } 

        echo json_encode($response);
    }

    public function get_list_salesman()
    {
        $filter = [];
        $data = $this->mmaster->get_list_salesman(str_replace("'", "", $this->input->get('q')), $this->input->get('i_area'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id' => $row->id,
                    'text' => $row->i_sales . ' - ' . $row->e_sales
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

}
/* End of file Cform.php */