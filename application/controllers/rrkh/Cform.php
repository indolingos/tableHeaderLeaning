<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '21101';
    public $data_customer = null;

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
        $this->init();
    }

    protected function init()
    {
        if ($this->data_customer == null) {
            $result = [];
            $query = $this->mmaster->get_customer();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_customer))])) {
                    $result[trim(strtoupper($row->i_customer))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_customer = $result;
            }
        }
    }

    /*
    public function index(){
        $username  = $this->session->userdata('username');
        $idcompany = $this->session->userdata('id_company');
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'area'      => $this->mmaster->bacaarea(),
            'kunjungan' => $this->mmaster->bacakunjungan()
        );
        $this->Logger->write('Membuka Menu '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vform', $data);

    }
 */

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
            // 'dfrom'     => $dfrom,
            // 'dto'       => $dto,
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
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

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $idcompany = $this->session->userdata('id_company');
        $kodesales = $this->mmaster->kodesalesman()->result();
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bagian()->result(),
            'kodearea'      => $this->mmaster->kodearea()->result(),
            'kodesalesman'  => $kodesales,
            'id_salesman_upline'   => (!empty($kodesales)) ? $kodesales[0]->id_upline : null,
            'i_sales_upline'       => (!empty($kodesales)) ? $kodesales[0]->i_sales_upline : null,
            'e_sales_upline'       => (!empty($kodesales)) ? $kodesales[0]->e_sales_upline : null,
            'number'        => "RRKH-" . date('ym') . "-000001",
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            // 'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function getsalesmanupline()
    {
        $data = $this->mmaster->getsalesmanupline($this->input->post('kode', true));
        if ($data->num_rows() > 0) {
            echo json_encode($data->row());
        } else {
            echo json_encode(null);
        }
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

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    public function datarencana()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->datarencana($cari);
        foreach ($data->result() as $rencana) {
            $filter[] = array(
                'id'    => $rencana->id_rencana,
                'name'  => $rencana->nama_rencana,
                'text'  => $rencana->id_rencana . ' - ' . $rencana->nama_rencana
            );
        }
        echo json_encode($filter);
    }

    public function datacustomer()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $iarea = strtoupper($this->input->get('iarea'));
        $data = $this->mmaster->datacustomer($cari, $iarea);
        foreach ($data->result() as $customer) {
            $filter[] = array(
                'id'    => $customer->id_customer,
                'name'  => $customer->e_customer_name,
                'text'  => $customer->i_customer . ' - ' . $customer->e_customer_name . ' - ' . $customer->area
            );
        }
        echo json_encode($filter);
    }

    public function getcustomergenerate()
    {
        header("Content-Type: application/json", true);
        $date = formatYmd($this->input->post('date', true));
        $area = $this->input->post('area', true);
        $salesman = $this->input->post('salesman', true);
        $data = $this->mmaster->getcustomergenerate($date, $area, $salesman);
        // if($data->num_rows()>0) {
        echo json_encode($data->result());
        // }
    }

    public function getsalesman()
    {
        $filter = [];
        if ($this->input->get('q') != '' && $this->input->get('iarea') != '') {
            $filter     = [];
            $cari       = strtoupper($this->input->get('q'));
            $iarea      = $this->input->get('iarea', FALSE);
            $data       = $this->mmaster->getsalesman($cari, $iarea);
            foreach ($data->result() as $kuy) {
                $filter[] = array(
                    'id'    => $kuy->i_salesman,
                    'text'  => $kuy->i_salesman . " - " . $kuy->e_salesman_name
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }

    public function getcustomer()
    {
        /* $filter = [];
        if($this->input->get('q') != '' && $this->input->get('iarea') !='') {
            $filter     = [];
            $cari       = strtoupper($this->input->get('q'));
            $iarea      = $this->input->get('iarea', FALSE);
            $data       = $this->mmaster->getcustomer($cari,$iarea);
            foreach($data->result() as $kuy){
                $filter[] = array(
                    'id'    => $kuy->i_customer,
                    'text'  => $kuy->i_customer." - ".$kuy->e_customer_name
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        } */
        header("Content-Type: application/json", true);
        $data = $this->mmaster->getcustomer($this->input->post('ecust'));

        echo json_encode($data->result_array());
    }

    public function getcity()
    {
        $filter = [];
        if ($this->input->get('q') != '' && $this->input->get('iarea') != '') {
            $filter     = [];
            $cari       = strtoupper($this->input->get('q'));
            $iarea      = $this->input->get('iarea', FALSE);
            $data       = $this->mmaster->getcity($cari, $iarea);
            foreach ($data->result() as $kuy) {
                $filter[] = array(
                    'id'    => $kuy->i_city,
                    'text'  => $kuy->i_city . " - " . $kuy->e_city_name
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $folder     = $this->global['folder'];
        $ibagian     = $this->input->post('ibagian', TRUE);
        $dok_rrkh  = $this->input->post('dok_rrkh', TRUE);
        $drrkh      = $this->input->post('drrkh', TRUE);
        // $dreceive1  = $this->input->post('dreceive1', TRUE);

        // if($drrkh!=''){
        //     $tmp=explode("-",$drrkh);
        //     $th=$tmp[2];
        //     $bl=$tmp[1];
        //     $hr=$tmp[0];
        //     $drrkh=$th."-".$bl."-".$hr;
        // }

        if ($drrkh) {
            $tmp   = explode('-', $drrkh);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $drrkh  = $year . '-' . $month . '-' . $day;
        }

        $kode_area      = $this->input->post('kode_area', TRUE);
        $kode_salesman      = $this->input->post('kode_salesman', TRUE);
        $id_salesman_upline      = $this->input->post('id_salesman_upline', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        $id           = $this->mmaster->runningid();
        /*
        $idcust    = $this->input->post('idcust[]',TRUE);
        // $waktu_x      = $this->input->post('waktu[]',TRUE);
        $waktu_x      = $this->input->post('waktu[]',TRUE);
        $idrencana = $this->input->post('idrencana[]',TRUE);
        $real      = $this->input->post('real[]',TRUE);
        $bukti     = $this->input->post('bukti[]',TRUE);
        // $n_qtyproduct = str_replace(',','',$n_qtyproduct);
        $eremark       = $this->input->post('eremark[]',TRUE);
 */
        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $dok_rrkh);
        // var_dump($id, $dok_rrkh, $ibagian, $drrkh, $kode_area, $kode_salesman);
        $this->mmaster->insertheader($id, $dok_rrkh, $ibagian, $drrkh, $kode_area, $kode_salesman, $id_salesman_upline, $eremark);
        //    $waktu_xx = '22-01-2022';

        // var_dump($_POST);

        // $i=0;
        // foreach ($this->input->post('idcust') as $id_customer) {
        for ($i = 1; $i <= $jml; $i++) {
            /* $idcust    = $idcust;
            $idrencana = $idrencana[$no];
            $real      = $real[$no];
            $bukti     = $bukti[$no];


            $eremark   = $eremark[$no];*/


            // $eremark = $this->input->post('eremark[]')[$i];
            // $id_rencana = $this->input->post('idrencana[]')[$i];
            // $waktu = $this->input->post('waktu[]')[$i];
            $id_customer    = $this->input->post('idcust' . $i);
            $eremark = $this->input->post('eremark' . $i);
            $id_rencana = $this->input->post('idrencana' . $i);
            $waktu = $this->input->post('waktu' . $i);
            $waktu = date('Y-m-d', strtotime($waktu));
            $e_remark   = $this->input->post('e_remark' . $i, TRUE);

            // if ($i >= 1){
            //     $x = $i-1;
            $realx = $this->input->post('real' . $i);

            if ($realx == 'on') {
                $real = 't';
            } else {
                $real = 'f';
            }
            // }
            // $real = $this->input->post('real[]');
            // $real = $this->input->post('real[]', TRUE);


            // if ($i >= 1){
            //     $x = $i-1;
            $buktix = $this->input->post('bukti' . $i);

            if ($buktix == 'on') {
                $bukti = 't';
            } else {
                $bukti = 'f';
            }
            // }
            // $bukti = $this->input->post('bukti'.$i);
            // $bukti = $this->input->post('bukti[]');
            // $bukti = $this->input->post('bukti[]', TRUE)[$i];
            // if($bukti == 'on'){
            //     $bukti = 't';
            // }
            // else{
            //     $bukti = 'f';
            // }

            // if ( ! isset($this->input->post('real[]')[$i])) {
            //     $real = 'f';
            // }else{
            //     $real = $this->input->post('real[]')[$i];
            //     if($real == 'on'){
            //         $real = 't';
            //     }
            //     else{
            //         $real = 'f';
            //     }
            // }
            // if ( ! isset($this->input->post('bukti[]')[$i])) {
            //     $bukti = 'f';
            // }else{
            //     $bukti = $this->input->post('bukti[]')[$i];
            //     if($bukti == 'on'){
            //         $bukti = 't';
            //     }
            //     else{
            //         $bukti = 'f';
            //     }
            // }

            // var_dump($id, $id_customer, $waktu, $id_rencana, $real, $bukti, $eremark);
            if ($id_customer != '' && $waktu != '' && $id_rencana != '') {
                $check_excel_on_db_table = $this->mmaster->check_excel_on_db_table($id_customer, $waktu, $id_rencana);
                if ($check_excel_on_db_table->num_rows() > 0) {
                    $data = array(
                        'sukses' => false,
                        'ada' => true,
                        'message' => 'Data sudah ada di database',
                        'kode' => "<br> Dokumen : " . $check_excel_on_db_table->row()->i_document
                            . "<br> Pelanggan : " . $check_excel_on_db_table->row()->i_customer
                            . "<br> Waktu : " . $check_excel_on_db_table->row()->waktu
                            . "<br> Rencana : " . $check_excel_on_db_table->row()->nama_rencana
                    );
                    $this->load->view('pesan2', $data);
                    return;
                }
                $this->mmaster->insertdetail($id, $id_customer, $waktu, $id_rencana, $real, $bukti, $e_remark);
            }
            // $i++;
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
                'kode'   => $dok_rrkh,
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
        $id        = $this->uri->segment(4);
        $idcompany = $this->session->userdata('id_company');
        $kodesales = $this->mmaster->kodesalesman()->result();
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'kodearea'      => $this->mmaster->kodearea()->result(),
            'kodesalesman'  => $kodesales,
            // 'id_salesman_upline'   => (!empty($kodesales)) ? $kodesales[0]->id_upline : null,
            // 'i_sales_upline'       => (!empty($kodesales)) ? $kodesales[0]->i_sales_upline : null,
            // 'e_sales_upline'       => (!empty($kodesales)) ? $kodesales[0]->e_sales_upline : null,
            'data'          => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'        => $this->mmaster->cek_datadetail($id, $idcompany)->result(),
            'number'        => "RRKH-" . date('ym') . "-000001",
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            // 'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $folder     = $this->global['folder'];
        $id          = $this->input->post('id', TRUE);
        $ibagian     = $this->input->post('ibagian', TRUE);
        $dok_rrkh  = $this->input->post('dok_rrkh', TRUE);
        $drrkh      = $this->input->post('drrkh', TRUE);
        // $dreceive1  = $this->input->post('dreceive1', TRUE);

        // if($drrkh!=''){
        //     $tmp=explode("-",$drrkh);
        //     $th=$tmp[2];
        //     $bl=$tmp[1];
        //     $hr=$tmp[0];
        //     $drrkh=$th."-".$bl."-".$hr;
        // }

        if ($drrkh) {
            $tmp   = explode('-', $drrkh);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $drrkh  = $year . '-' . $month . '-' . $day;
        }

        $kode_area      = $this->input->post('kode_area', TRUE);
        $kode_salesman      = $this->input->post('kode_salesman', TRUE);
        $id_salesman_upline      = $this->input->post('id_salesman_upline', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        // $id           = $this->mmaster->runningid();
        /*
        $idcust    = $this->input->post('idcust[]',TRUE);
        // $waktu_x      = $this->input->post('waktu[]',TRUE);
        $waktu_x      = $this->input->post('waktu[]',TRUE);
        $idrencana = $this->input->post('idrencana[]',TRUE);
        $real      = $this->input->post('real[]',TRUE);
        $bukti     = $this->input->post('bukti[]',TRUE);
        // $n_qtyproduct = str_replace(',','',$n_qtyproduct);
        $eremark       = $this->input->post('eremark[]',TRUE);
 */
        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $dok_rrkh);
        // var_dump($id, $dok_rrkh, $ibagian, $drrkh, $kode_area, $kode_salesman);
        $this->mmaster->updateheader($id, $dok_rrkh, $ibagian, $drrkh, $kode_area, $kode_salesman, $id_salesman_upline, $eremark);
        $this->mmaster->deletedetail($id);
        //    $waktu_xx = '22-01-2022';

        // var_dump($_POST);

        // $i=0;
        // foreach ($this->input->post('idcust') as $id_customer) {
        for ($i = 1; $i <= $jml; $i++) {
            /* $idcust    = $idcust;
            $idrencana = $idrencana[$no];
            $real      = $real[$no];
            $bukti     = $bukti[$no];


            $eremark   = $eremark[$no];*/


            // $eremark = $this->input->post('eremark[]')[$i];
            // $id_rencana = $this->input->post('idrencana[]')[$i];
            // $waktu = $this->input->post('waktu[]')[$i];
            $id_customer    = $this->input->post('idcust' . $i);
            $eremark = $this->input->post('eremark' . $i);
            $id_rencana = $this->input->post('idrencana' . $i);
            $waktu = $this->input->post('waktu' . $i);
            $e_remark      = $this->input->post('e_remark' . $i, TRUE);
            $waktu = date('Y-m-d', strtotime($waktu));
            // if ($i >= 1){
            //     $x = $i-1;
            $realx = $this->input->post('real' . $i);

            if ($realx == 'on') {
                $real = 't';
            } else {
                $real = 'f';
            }
            // }
            // $real = $this->input->post('real[]');
            // $real = $this->input->post('real[]', TRUE);


            // if ($i >= 1){
            //     $x = $i-1;
            $buktix = $this->input->post('bukti' . $i);

            if ($buktix == 'on') {
                $bukti = 't';
            } else {
                $bukti = 'f';
            }
            // }
            // $bukti = $this->input->post('bukti'.$i);
            // $bukti = $this->input->post('bukti[]');
            // $bukti = $this->input->post('bukti[]', TRUE)[$i];
            // if($bukti == 'on'){
            //     $bukti = 't';
            // }
            // else{
            //     $bukti = 'f';
            // }

            // if ( ! isset($this->input->post('real[]')[$i])) {
            //     $real = 'f';
            // }else{
            //     $real = $this->input->post('real[]')[$i];
            //     if($real == 'on'){
            //         $real = 't';
            //     }
            //     else{
            //         $real = 'f';
            //     }
            // }
            // if ( ! isset($this->input->post('bukti[]')[$i])) {
            //     $bukti = 'f';
            // }else{
            //     $bukti = $this->input->post('bukti[]')[$i];
            //     if($bukti == 'on'){
            //         $bukti = 't';
            //     }
            //     else{
            //         $bukti = 'f';
            //     }
            // }
            // var_dump($id, $id_customer, $waktu, $id_rencana, $real, $bukti, $eremark);
            if ($id_customer != '' && $waktu != '' && $id_rencana != '') {
                $check_excel_on_db_table = $this->mmaster->check_excel_on_db_table($id_customer, $waktu, $id_rencana, $id);
                if ($check_excel_on_db_table->num_rows() > 0) {
                    $data = array(
                        'sukses' => false,
                        'ada' => true,
                        'message' => 'Data sudah ada di database',
                        'kode' => "<br> Dokumen : " . $check_excel_on_db_table->row()->i_document
                            . "<br> Pelanggan : " . $check_excel_on_db_table->row()->i_customer
                            . "<br> Waktu : " . $check_excel_on_db_table->row()->waktu
                            . "<br> Rencana : " . $check_excel_on_db_table->row()->nama_rencana
                    );
                    $this->load->view('pesan2', $data);
                    return;
                }
                $this->mmaster->insertdetail($id, $id_customer, $waktu, $id_rencana, $real, $bukti, $e_remark);
            }
            // $i++;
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
                'kode'   => $dok_rrkh,
                'id'     => $id,
            );
        }
        $this->load->view('pesan2', $data);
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

        $dataHeader = $this->mmaster->cek_data($id, $idcompany)->row();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $dataHeader,
            'detail'    => $this->mmaster->cek_datadetail($id, $idcompany)->result(),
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

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),

            'data'          => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'        => $this->mmaster->cek_datadetail($id, $idcompany)->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function export_template_v1_customer_unique()
    {
        $iarea = $this->input->post('iarea');
        $id    = $this->input->post('id') ?? 0;
        $nama_file = "";

        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]
        );


        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]
        );
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);

        foreach (range('B', 'I') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $rencana = $this->db->query("SELECT string_agg(concat(id_rencana, '-', nama_rencana),',') as nama_rencana FROM tr_rencana")->row()->nama_rencana;

        $validation = $spreadsheet->getActiveSheet()
            ->getCell('Z7')
            ->getDataValidation();

        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setFormula1('"' . $rencana . '"');

        $spreadsheet->getActiveSheet()->setDataValidation(
            'G8:G10000',
            clone $validation
        );

        $validation1 = $spreadsheet->getActiveSheet()
            ->getCell('Y7')
            ->getDataValidation();

        $validation1->setType(DataValidation::TYPE_LIST);
        $validation1->setErrorStyle(DataValidation::STYLE_STOP);
        $validation1->setAllowBlank(false);
        $validation1->setShowInputMessage(true);
        $validation1->setShowErrorMessage(true);
        $validation1->setShowDropDown(true);
        $validation1->setFormula1('"TRUE, FALSE"');

        $spreadsheet->getActiveSheet()->setDataValidation(
            'H8:I10000',
            clone $validation1
        );

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template RRKH')
            ->setCellValue('A2', 'Cara Pengisian:')
            ->setCellValue('B3', '* Format waktu format DD-MM-YYYY')
            ->setCellValue('B4', '* Rencana isi sesuai option yang tersedia')
            ->setCellValue('B5', '* Real dan bukti diisi TRUE atau false')
            ->setCellValue('A6', 'Area : ' . $iarea);
        // setFillColorByRange($spreadsheet, 'A4:A4');

        $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'ID Customer')
            ->setCellValue('C7', 'Kode Customer')
            ->setCellValue('D7', 'Nama Customer')
            ->setCellValue('E7', 'Waktu')
            ->setCellValue('F7', 'City')
            ->setCellValue('G7', 'Rencana')
            ->setCellValue('H7', 'Real')
            ->setCellValue('I7', 'Bukti')
            ->setCellValue('J7', 'Keterangan');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("B7:J10000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);


        /** kasih contoh */
        /* $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '#')
            ->setCellValue('B8', 'C00001')
            ->setCellValue('C8', 'Nama Customer') // ini cuma contoh, nanti di excelnya diisi nama customer yang sesuai dengan kode customernya
            ->setCellValue('D8', '5000000')
            ->setCellValue('E8', '5000'); */

        // tambah fill color A8:C8
        // setFillColorByRange($spreadsheet, 'A8:E8');


        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:J7');
        $get_data_customer = $this->mmaster->get_data_customer($iarea, $id);
        if ($get_data_customer->num_rows() > 0) {
            $kolom = 8;
            $no = 1;
            foreach ($get_data_customer->result() as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $no)
                    ->setCellValue('B' . $kolom, $row->id_customer)
                    ->setCellValue('C' . $kolom, $row->i_customer)
                    ->setCellValue('D' . $kolom, $row->e_customer_name)
                    ->setCellValue('E' . $kolom, $row->waktu)
                    ->setCellValue('F' . $kolom, $row->e_city_name)
                    ->setCellValue('G' . $kolom, $row->nama_rencana)
                    ->setCellValue('H' . $kolom, $row->f_real)
                    ->setCellValue('I' . $kolom, $row->f_bukti)
                    ->setCellValue('J' . $kolom, $row->keterangan);
                $kolom++;
                $no++;
            }
            $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
            $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');

            $hrow = $spreadsheet->getActiveSheet()->getHighestDataRow('A');
            $spreadsheet->getActiveSheet()->getStyle("E8:E" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $spreadsheet->getActiveSheet()->getStyle("G8:J" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        }


        $nama_file = "Template_RRKH_" . $iarea . ".xlsx";
        $writer = new Xlsx($spreadsheet);
        $nama_file = preg_replace('/[^\w\s\-\(\)\.]/u', '', $nama_file);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();
        $response =  array(
            'file'      => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
            'data'      => true,
        );
        die(json_encode($response));
    }

    public function import_v1_customer_unique()
    {
        header('Content-Type: application/json');

        $tmpFilePath = $_FILES['file_upload']['tmp_name'] ?? null;
        $nameFile    = $_FILES['file_upload']['name'] ?? null;

        $uploaddir = "./import/";
        $iarea = _post('iarea');
        $id = _post('id');
        if (!$tmpFilePath) {
            echo json_encode([
                'status' => false,
                'message' => 'File tidak ditemukan'
            ]);
            return;
        }

        if (!is_dir($uploaddir)) {
            mkdir($uploaddir, 0777, true);
        }

        $uploadFile = $uploaddir . time() . '_' . $nameFile;

        if (!move_uploaded_file($tmpFilePath, $uploadFile)) {
            echo json_encode([
                'status' => false,
                'message' => 'Gagal upload file'
            ]);
            return;
        }

        try {
            $spreadsheet = IOFactory::load($uploadFile);
            $sheet = $spreadsheet->getActiveSheet();

            $highestRow = $sheet->getHighestRow();

            $data_valid = [];
            $data_invalid = [];
            $duplicate_excel = [];

            $area_template = $sheet->getCell('A6')->getValue();
            $area_template = trim(str_replace('Area : ', '', $area_template));

            if ($area_template != $iarea) {
                echo json_encode([
                    'status' => false,
                    'message' => 'Area tidak sesuai dengan template'
                ]);
                return;
            }

            for ($n = 8; $n <= $highestRow; $n++) {

                $i_customer = strtoupper(trim($sheet->getCell('C' . $n)->getValue()));
                if (trim(strtoupper($sheet->getCell('E' . $n)->getValue())) == '' || trim(strtoupper($sheet->getCell('G' . $n)->getValue())) == '' || trim(strtoupper($sheet->getCell('H' . $n)->getValue())) == '' || trim(strtoupper($sheet->getCell('I' . $n)->getValue())) == '') {
                    continue;
                }

                $row = [
                    'id'              => $id,
                    'id_customer'     => strtoupper(trim($sheet->getCell('B' . $n)->getValue())),
                    'i_customer'      => $i_customer,
                    'e_customer_name' => strtoupper(trim($sheet->getCell('D' . $n)->getValue())),
                    'waktu'           => trim(strtoupper($sheet->getCell('E' . $n)->getValue())),
                    'id_city'         => explode('-', trim(strtoupper($sheet->getCell('F' . $n)->getValue())))[0],
                    'e_city_name'     => explode('-', trim(strtoupper($sheet->getCell('F' . $n)->getValue())))[1],
                    'id_rencana'      => explode('-', trim(strtoupper($sheet->getCell('G' . $n)->getValue())))[0],
                    'nama_rencana'    => explode('-', trim(strtoupper($sheet->getCell('G' . $n)->getValue())))[1],
                    'f_real'          => trim(strtoupper($sheet->getCell('H' . $n)->getValue())),
                    'f_bukti'         => trim(strtoupper($sheet->getCell('I' . $n)->getValue())),
                    'keterangan'      => trim(strtoupper($sheet->getCell('J' . $n)->getValue())),
                    'errors'          => [],
                ];

                $is_valid = true;

                /* VALIDASI CUSTOMER */
                if (empty($row['i_customer']) || !isset($this->data_customer[$row['i_customer']])) {
                    $row['errors']['i_customer'] = 'Kode Customer tidak ditemukan di database / tidak aktif';
                    $is_valid = false;
                }

                /* DUPLIKAT DI EXCEL */
                if (isset($duplicate_excel[$i_customer])) {
                    $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode customer yang sama di dalam excel';
                    $is_valid = false;
                } else {
                    $duplicate_excel[$i_customer] = true;
                }

                /* MASUKKAN KE LIST */
                if ($is_valid) {
                    $row['id_customer'] = $this->data_customer[trim(strtoupper($row['i_customer']))]['id'];
                    $data_valid[] = $row;
                } else {
                    $data_invalid[] = $row;
                }
            }

            /* $viewdata = [
                'folder'     => $this->global['folder'],
                'title'      => 'Review Import ' . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'iarea'    => $iarea,
                'id' => $id,
                'data'       => [
                    'valid'   => $data_valid,
                    'invalid' => $data_invalid
                ]
            ]; */

            /* cleanup file */
            if (file_exists($uploadFile)) {
                unlink($uploadFile);
            }

            echo json_encode([
                'status' => true,
                'data'   => $data_valid
            ]);
            return;
        } catch (Exception $e) {

            if (file_exists($uploadFile)) {
                unlink($uploadFile);
            }

            echo json_encode([
                'status' => false,
                'message' => $e->getMessage()
            ]);
            return;
        }
    }

    public function export_template()
    {
        $iarea = $this->input->post('iarea');
        $id    = $this->input->post('id') ?? 0;
        $nama_file = "";

        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]
        );


        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]
        );
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);

        foreach (range('B', 'I') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $rencana = $this->db->query("SELECT string_agg(concat(id_rencana, '-', nama_rencana),',') as nama_rencana FROM tr_rencana")->row()->nama_rencana;

        $validation = $spreadsheet->getActiveSheet()
            ->getCell('Z7')
            ->getDataValidation();

        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setFormula1('"' . $rencana . '"');

        $spreadsheet->getActiveSheet()->setDataValidation(
            'G8:G10000',
            clone $validation
        );

        $validation1 = $spreadsheet->getActiveSheet()
            ->getCell('Y7')
            ->getDataValidation();

        $validation1->setType(DataValidation::TYPE_LIST);
        $validation1->setErrorStyle(DataValidation::STYLE_STOP);
        $validation1->setAllowBlank(false);
        $validation1->setShowInputMessage(true);
        $validation1->setShowErrorMessage(true);
        $validation1->setShowDropDown(true);
        $validation1->setFormula1('"TRUE, FALSE"');

        $spreadsheet->getActiveSheet()->setDataValidation(
            'H8:I10000',
            clone $validation1
        );

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template RRKH')
            ->setCellValue('A2', 'Cara Pengisian:')
            ->setCellValue('B3', '* Format waktu format DD-MM-YYYY')
            ->setCellValue('B4', '* Rencana isi sesuai option yang tersedia')
            ->setCellValue('B5', '* Real dan bukti diisi TRUE atau false')
            ->setCellValue('A6', 'Area : ' . $iarea);
        // setFillColorByRange($spreadsheet, 'A4:A4');

        $spreadsheet->getActiveSheet()->mergeCells("A1:J1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'ID Customer')
            ->setCellValue('C7', 'Kode Customer')
            ->setCellValue('D7', 'Nama Customer')
            ->setCellValue('E7', 'Waktu')
            ->setCellValue('F7', 'City')
            ->setCellValue('G7', 'Rencana')
            ->setCellValue('H7', 'Real')
            ->setCellValue('I7', 'Bukti')
            ->setCellValue('J7', 'Keterangan');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("B7:J10000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '#')
            ->setCellValue('B8', '14045')
            ->setCellValue('C8', 'KFC001')
            ->setCellValue('D8', 'KUYA BATOK KALAPA') // ini cuma contoh, nanti di excelnya diisi nama customer yang sesuai dengan kode customernya
            ->setCellValue('E8', '11-06-2026')
            ->setCellValue('F8', 'PURWOKERTO')
            ->setCellValue('G8', '2-Packing')
            ->setCellValue('H8', 'TRUE')
            ->setCellValue('I8', 'TRUE')
            ->setCellValue('J8', 'TES KETERANGAN');

        // tambah fill color A8:J8
        setFillColorByRange($spreadsheet, 'A8:J8');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:J7');
        $get_data_eksisting = $this->mmaster->get_data_eksisting($iarea, $id);
        if ($get_data_eksisting->num_rows() > 0) {
            $kolom = 8;
            $no = 1;
            foreach ($get_data_eksisting->result() as $row) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $no)
                    ->setCellValue('B' . $kolom, $row->id_customer)
                    ->setCellValue('C' . $kolom, $row->i_customer)
                    ->setCellValue('D' . $kolom, $row->e_customer_name)
                    ->setCellValue('E' . $kolom, $row->waktu)
                    ->setCellValue('F' . $kolom, $row->e_city_name)
                    ->setCellValue('G' . $kolom, $row->nama_rencana)
                    ->setCellValue('H' . $kolom, $row->f_real)
                    ->setCellValue('I' . $kolom, $row->f_bukti)
                    ->setCellValue('J' . $kolom, $row->keterangan);
                $kolom++;
                $no++;
            }
        }

        /** sheet Customer sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Referensi Customer");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "ID Customer")
            ->setCellValue("C1", "Kode Customer")
            ->setCellValue("D1", "Nama Customer")
            ->setCellValue("F1", "City");

        foreach (range('A', 'F') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_data_customer_eksisting($iarea);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->id_customer)
                    ->setCellValue("C" . $kolom, $row->i_customer)
                    ->setCellValue("D" . $kolom, $row->e_customer_name)
                    ->setCellValue("F" . $kolom, $row->e_city_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getStyle("A2:F$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet customer */

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");


        $nama_file = "Template_RRKH_" . $this->id_company . "_" . $iarea . ".xlsx";
        $writer = new Xlsx($spreadsheet);
        $nama_file = preg_replace('/[^\w\s\-\(\)\.]/u', '', $nama_file);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();
        $response =  array(
            'file'      => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
            'data'      => true,
        );
        die(json_encode($response));
    }

    public function import()
    {
        header('Content-Type: application/json');

        $tmpFilePath = $_FILES['file_upload']['tmp_name'] ?? null;
        $nameFile    = $_FILES['file_upload']['name'] ?? null;

        $uploaddir = "./import/";
        $iarea = _post('iarea');
        $id = _post('id');
        if (!$tmpFilePath) {
            echo json_encode([
                'status' => false,
                'message' => 'File tidak ditemukan'
            ]);
            return;
        }

        if (!is_dir($uploaddir)) {
            mkdir($uploaddir, 0777, true);
        }

        $uploadFile = $uploaddir . time() . '_' . $nameFile;

        if (!move_uploaded_file($tmpFilePath, $uploadFile)) {
            echo json_encode([
                'status' => false,
                'message' => 'Gagal upload file'
            ]);
            return;
        }

        try {
            $spreadsheet = IOFactory::load($uploadFile);
            $sheet = $spreadsheet->getActiveSheet();

            $highestRow = $sheet->getHighestRow();

            $data_valid = [];
            $data_invalid = [];
            $duplicate_excel = [];

            $area_template = $sheet->getCell('A6')->getValue();
            $area_template = trim(str_replace('Area : ', '', $area_template));

            if ($area_template != $iarea) {
                echo json_encode([
                    'status' => false,
                    'message' => 'Area tidak sesuai dengan template',
                    'data' => []
                ]);
                return;
            }

            $drrkh_start = date('d-m-Y');
            // $days = 60 - date('d');
            $drrkh_end = date('t-m-Y', strtotime($drrkh_start . " + 1 months"));

            for ($n = 9; $n <= $highestRow; $n++) {

                $i_customer = strtoupper(trim($sheet->getCell('C' . $n)->getValue()));
                $waktu = strtoupper(trim($sheet->getCell('E' . $n)->getValue()));
                $id_rencana = strtoupper(trim($sheet->getCell('G' . $n)->getValue()));
                if (trim(strtoupper($sheet->getCell('E' . $n)->getValue())) == '' || trim(strtoupper($sheet->getCell('G' . $n)->getValue())) == '' || trim(strtoupper($sheet->getCell('H' . $n)->getValue())) == '' || trim(strtoupper($sheet->getCell('I' . $n)->getValue())) == '') {
                    continue;
                }

                $row = [
                    'id'              => $id,
                    'id_customer'     => strtoupper(trim($sheet->getCell('B' . $n)->getValue())),
                    'i_customer'      => $i_customer,
                    'e_customer_name' => strtoupper(trim($sheet->getCell('D' . $n)->getValue())),
                    'waktu'           => $waktu,
                    'id_city'         => explode('-', trim(strtoupper($sheet->getCell('F' . $n)->getValue())))[0],
                    'e_city_name'     => explode('-', trim(strtoupper($sheet->getCell('F' . $n)->getValue())))[1],
                    'id_rencana'      => explode('-', $id_rencana)[0],
                    'nama_rencana'    => explode('-', $id_rencana)[1],
                    'f_real'          => trim(strtoupper($sheet->getCell('H' . $n)->getValue())),
                    'f_bukti'         => trim(strtoupper($sheet->getCell('I' . $n)->getValue())),
                    'keterangan'      => trim(strtoupper($sheet->getCell('J' . $n)->getValue())),
                    'errors'          => [],
                ];

                $is_valid = true;

                /* VALIDASI CUSTOMER */
                if (empty($row['i_customer']) || !isset($this->data_customer[$row['i_customer']])) {
                    $row['errors']['i_customer'] = 'Kode Customer tidak ditemukan di database / tidak aktif';
                    $is_valid = false;
                }

                /* VALIDASI WAKTU */
                if (empty($row['waktu']) || (date('d-m-Y', strtotime($row['waktu'])) < $drrkh_start || date('d-m-Y', strtotime($row['waktu'])) > $drrkh_end)) {
                    $row['errors']['waktu'] = "Tanggal $waktu tidak boleh < $drrkh_start dan > $drrkh_end";
                    $is_valid = false;
                }

                /* DUPLIKAT DI EXCEL */
                if (isset($duplicate_excel[$i_customer . $waktu . $id_rencana])) {
                    $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode customer, waktu, dan rencana yang sama di dalam excel';
                    $is_valid = false;
                } else {
                    $duplicate_excel[$i_customer . $waktu . $id_rencana] = true;
                }

                /* MASUKKAN KE LIST */
                if ($is_valid) {
                    $row['id_customer'] = $this->data_customer[trim(strtoupper($row['i_customer']))]['id'];
                    $data_valid[] = $row;
                } else {
                    $data_invalid[] = $row;
                }
            }

            if ($data_invalid) {
                echo json_encode([
                    'status' => false,
                    'message' => 'Data invalid',
                    'data' => $data_invalid
                ]);
                return;
            }

            /* $viewdata = [
                'folder'     => $this->global['folder'],
                'title'      => 'Review Import ' . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'iarea'    => $iarea,
                'id' => $id,
                'data'       => [
                    'valid'   => $data_valid,
                    'invalid' => $data_invalid
                ]
            ]; */

            /* cleanup file */
            if (file_exists($uploadFile)) {
                unlink($uploadFile);
            }

            echo json_encode([
                'status' => true,
                'message' => 'Data valid',
                'data'   => $data_valid
            ]);
            return;
        } catch (Exception $e) {

            if (file_exists($uploadFile)) {
                unlink($uploadFile);
            }

            echo json_encode([
                'status' => false,
                'message' => $e->getMessage(),
                'data'  => [],
            ]);
            return;
        }
    }
}
/* End of file Cform.php */
