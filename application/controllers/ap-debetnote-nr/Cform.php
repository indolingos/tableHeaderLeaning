<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2040130';

    public $I_TYPE_AP = '15';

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
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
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
        $dfrom      = $this->uri->segment(4);
        $dto        = $this->uri->segment(5);
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => "DNNR-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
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
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE));
            $date = DateTime::createFromFormat('d-m-Y', $this->input->post('tgl', TRUE));
            $number = $this->mmaster->runningnumber(
                $date->format('ym'),
                $date->format('Y'),
                $this->input->post('ibagian', TRUE)
            );
        }
        echo json_encode($number);
    }

    public function supplier()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->supplier($cari);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $ikode) {
                $filter[] = array(
                    'id'   => $ikode->id,
                    'text' => $ikode->i_supplier. " - ".$ikode->e_supplier_name,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function coa()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->coa($cari);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $ikode) {
                $filter[] = array(
                    'id'   => $ikode->id,
                    'text' => $ikode->i_coa." - ".$ikode->e_coa_name,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian        = $this->input->post('ibagian', TRUE);
        $d_dn_nr     = $this->input->post('d_dn_nr', TRUE);

        $date = DateTime::createFromFormat('d-m-Y', $d_dn_nr);
        if (!$date) {
            echo json_encode(['sukses' => false, 'message' => 'Format tanggal salah']);
            return;
        }

        $i_dn_nr = $this->mmaster->runningnumber(
            $date->format('ym'),
            $date->format('Y'),
            $ibagian
        );

        $d_dn_nr =  $date->format('Y-m-d');


        $dreferensi = $this->input->post('dreferensi', TRUE);
        if (!empty($dreferensi)) {
            $date_referensi = DateTime::createFromFormat('d-m-Y', $dreferensi);

            if ($date_referensi) {
                $dreferensi = $date_referensi->format('Y-m-d');
            } else {
                $dreferensi = null;
            }
        } else {
            $dreferensi = null;
        }



        $isupplier  = $this->input->post("isupplier", TRUE);
        $id_coa     = $this->input->post("id_coa", TRUE);
        $ireferensi = $this->input->post("ireferensi", TRUE);

        $vgross = (float) str_replace(',', '', $this->input->post("vgross", TRUE));
        $vdisc  = (float) str_replace(',', '', $this->input->post("vdisc", TRUE));
        $vtotal = $vgross - $vdisc;
        
        if ($vtotal < 0) {
            $vtotal = 0;
        }

        $eremark    = $this->input->post("eremark", TRUE);

        $id         = $this->mmaster->runningid();
        $this->db->trans_begin();
        $this->mmaster->insertheader($id, $i_dn_nr, $d_dn_nr, $ibagian, $isupplier, $id_coa, $ireferensi, $vtotal, $eremark, $dreferensi, $vgross, $vdisc);

        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_dn_nr);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,

            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_dn_nr,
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

        $dfrom       = $this->uri->segment('4');
        $dto         = $this->uri->segment('5');
        $id          = $this->uri->segment('6');
        $idsupplier  = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'number'     => "DNNR-" . date('ym') . "-123456",
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_header($id, $idsupplier)->row(),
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

        $id             = $this->input->post('id', TRUE);
        // $ibagian        = $this->input->post('ibagian', TRUE);
        $i_dn_nr     = $this->input->post('i_dn_nr', TRUE);
        $d_dn_nr     = $this->input->post('d_dn_nr', TRUE);
        if ($d_dn_nr) {
            $tmp   = explode('-', $d_dn_nr);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $d_dn_nr = $year . '-' . $month . '-' . $day;
        }
        $isupplier  = $this->input->post("isupplier", TRUE);
        $id_coa     = $this->input->post("id_coa", TRUE);
        $ireferensi = $this->input->post("ireferensi", TRUE);
        $eremark    = $this->input->post("eremark", TRUE);

        $dreferensi = $this->input->post('dreferensi', TRUE);
        if (!empty($dreferensi)) {
            $date_referensi = DateTime::createFromFormat('d-m-Y', $dreferensi);

            if ($date_referensi) {
                $dreferensi = $date_referensi->format('Y-m-d');
            } else {
                $dreferensi = null;
            }
        } else {
            $dreferensi = null;
        }


        $vgross = (float) str_replace(',', '', $this->input->post("vgross", TRUE));
        $vdisc  = (float) str_replace(',', '', $this->input->post("vdisc", TRUE));
        $vtotal = $vgross - $vdisc;
        if ($vtotal < 0) {
            $vtotal = 0;
        }


        $this->db->trans_begin();
        $this->mmaster->updateheader($id, $d_dn_nr, $isupplier, $id_coa, $ireferensi, $vtotal, $eremark, $dreferensi, $vgross, $vdisc);
        
        // $this->mmaster->deletedetail($id);
        // for ($i = 1; $i <= $jml; $i++) {
        //     $idnotaretur    = $this->input->post('idnotaretur' . $i, TRUE);
        //     $idmaterial     = $this->input->post('idmaterial' . $i, TRUE);
        //     $nquantity      = $this->input->post('nquantity' . $i, TRUE);
        //     $vprice         = str_replace(',', '', $this->input->post('vprice' . $i, TRUE));
        //     $vpricetotal    = str_replace(',', '', $this->input->post('vpricetotal' . $i, TRUE));
        //     $this->mmaster->insertdetail($id, $idnotaretur, $idmaterial, $nquantity, $vprice, $vpricetotal);
        // }
        $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $i_dn_nr);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,

            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_dn_nr,
                'id'     => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function view()
    {

        $dfrom       = $this->uri->segment('4');
        $dto         = $this->uri->segment('5');
        $id          = $this->uri->segment('6');
        $idsupplier  = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_header($id, $idsupplier)->row(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom       = $this->uri->segment('4');
        $dto         = $this->uri->segment('5');
        $id          = $this->uri->segment('6');
        $idsupplier  = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_header($id, $idsupplier)->row(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function changestatus()
    {

        $id         = $this->input->post('id', true);
        $istatus    = $this->input->post('istatus', true);
        $estatus    = $this->mmaster->estatus($istatus);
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

    public function cetak()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->cek_header_print($id)->row(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformprint2', $data);
    }
}
/* End of file Cform.php */