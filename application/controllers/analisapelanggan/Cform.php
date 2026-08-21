<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '20405';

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
        $periode = $this->input->post('periode', TRUE);
        if ($periode == '') {
            $periode = $this->uri->segment(4);
        }

        if ($periode == null || $periode == '') {
            $periode = date('Y');
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'periode' => $periode,
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        $periode = $this->input->post('periode', TRUE);
        if ($periode == '') {
            $periode = $this->uri->segment(4);
        }        

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $periode);
    }

    public function view()
    {        
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_customer = $this->uri->segment(4);
        $year = $this->uri->segment(5);

        /** get customer */
        $customer = $this->mmaster->get_customer($id_customer)->row();

        $detail = [];

        /** get min max order by bulan */
        $result = $this->mmaster->get_min_max($year, $id_customer)->row();
        $min = $result->min;
        $max = $result->max ?? 0;
        if ($min == $max) {
            $min = 0;
        }
        $detail['jumlah_order_min'] = $min;
        $detail['jumlah_order_max'] = $max;

        /** get rata-rata order */
        $result = $this->mmaster->get_avg($year, $id_customer)->row();
        $detail['rata_rata_order'] = $result->avg ?? 0;

        /** get min max avg lama bayar */
        $result = $this->mmaster->get_lama_bayar($year, $id_customer)->row();
        $detail['lama_bayar_min'] = $result->min ?? '-';
        $detail['lama_bayar_max'] = $result->max ?? '-';
        $detail['lama_bayar_avg'] = $result->avg ?? '-';
        
        /** get min max nota */
        $result = $this->mmaster->get_min_max_nota($year, $id_customer)->row();
        $min = $result->min;
        $max = $result->max ?? 0;
        if ($min == $max) {
            $min = 0;
        }
        $detail['nota_order_min'] = $min;
        $detail['nota_order_max'] = $max;


        /** cara_bayar & PKP*/
        $result = $this->mmaster->get_cara_bayar($year, $id_customer)->row();
        $detail['cara_bayar'] = $result->cara_bayar ?? '-';
        $detail['pkp'] = $customer->f_pkp == 't' ? 'PKP' : 'NON PKP';

        /** get last order */
        $result = $this->mmaster->get_last_order($year, $id_customer)->row();
        $detail['last_order_total'] = $result->v_bersih ?? 0;
        $detail['last_order_date'] = $result->d_document ?? '-';

        /** summary per bulan */
        $result_monthly = $this->mmaster->get_summary_monthly($year, $id_customer);
        $detail['monthly'] = $result_monthly;

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Lihat " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id_customer,
            'periode' => $this->uri->segment(5),
            'customer' => $customer,
            'detail' => (object) $detail
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }    

}
/* End of file Cform.php */