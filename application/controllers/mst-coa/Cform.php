<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010108';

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

        $this->id_company = $this->session->userdata('id_company');

        $this->load->model($this->global['folder'] . '/mmaster');
    }


    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    public function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function groupcoa()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->groupcoa($cari);
        foreach ($data->result() as  $key) {
            $filter[] = array(
                'id'   => $key->i_coa_ledger,
                'text' => $key->e_coa_ledger_name,
                'name' => $key->e_coa_type_name
            );
        }
        echo json_encode($filter);
    }

    public function gettype()
    {
        $id = $this->input->post('id');
        $query = $this->mmaster->gettype($id);
        if ($query->num_rows() > 0) {
            $c  = "";
            $itype = $query->result();
            foreach ($itype as $row) {
                $icoatype = $row->i_coa_type;
                $idcoatype = $row->id_coa_type;
                $ecoatype = $row->e_coa_type_name;
            }
            echo json_encode(array(
                'icoatype' => $icoatype,
                'idcoatype' => $idcoatype,
                'ecoatype' => $ecoatype,
            ));
        }
    }

    public function cekkode()
    {
        $kode = $this->input->post('kode');
        $query = $this->mmaster->cekkode($kode);
        if ($query->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => "Tambah " . $this->global['title'],
            'title_list'        => 'List ' . $this->global['title'],
            'number'            => "110-000000",

        );


        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $icoa          = $this->input->post('icoa', TRUE);
        $ecoaname      = $this->input->post('ecoaname', TRUE);
        $icoagroup     = $this->input->post('icoagroup', TRUE);
        $icoatype      = $this->input->post('icoatype', TRUE);
        $idcoatype     = $this->input->post('idcoatype', TRUE);


        if ($icoa != '') {
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $icoa);
            $this->mmaster->insert($icoa, $ecoaname, $icoagroup, $icoatype, $idcoatype);
            $data = array(
                'sukses'    => true,
                'kode'      => $icoa
            );
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $icoa = $this->uri->segment('4');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->cek_data($icoa)->row()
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

        $id         = $this->input->post('id', TRUE);
        $icoa       = $this->input->post('icoa', TRUE);
        $ecoaname   = $this->input->post('ecoaname', TRUE);
        $icoagroup  = $this->input->post('icoagroup', TRUE);
        $icoatype   = $this->input->post('icoatype', TRUE);
        $idcoatype  = $this->input->post('idcoatype', TRUE);

        if ($icoa != '') {
            $this->mmaster->update($id, $icoa, $ecoaname, $icoagroup, $icoatype, $idcoatype);
            $data = array(
                'sukses'    => true,
                'kode'      => $icoa
            );
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }


    public function view()
    {

        $icoa = $this->uri->segment(4);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'data'              => $this->mmaster->cek_data($icoa)->row()
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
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

    public function setting()
    {
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Setting " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'data'          => $this->mmaster->get_data()->result()
        );

        $this->Logger->write('Membuka Menu Setting ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_setting', $data);
    }

    public function update_setting()
    {
        $data = check_role($this->i_menu, 3);

        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $icoa       = $this->input->post('icoa', TRUE);
        $fstatus    = $this->input->post('fstatus', TRUE);
        $fbank      = $this->input->post('fbank', TRUE);
        $fkasbesar  = $this->input->post('fkasbesar', TRUE);
        $fkaskecil  = $this->input->post('fkaskecil', TRUE);

        $id_company = $this->id_company;

        if (!empty($icoa)) {

            $this->db->trans_begin();

            for ($i = 0; $i < count($icoa); $i++) {

                if ($fstatus[$i] == 't') {

                    $dataUpdate = [
                        'f_kas_bank'  => ($fbank[$i] == 't'),
                        'f_kas_besar' => ($fkasbesar[$i] == 't'),
                        'f_kas_kecil' => ($fkaskecil[$i] == 't')
                    ];

                    $cek = $this->db
                        ->where('i_coa', $icoa[$i])
                        ->where('id_company', $id_company)
                        ->get('produksi.tr_coa_cover');

                    if ($cek->num_rows() > 0) {

                        $this->db
                            ->where('i_coa', $icoa[$i])
                            ->where('id_company', $id_company)
                            ->update('produksi.tr_coa_cover', $dataUpdate);
                    } else {

                        $dataUpdate['i_coa']      = $icoa[$i];
                        $dataUpdate['id_company'] = $id_company;

                        $this->db->insert('produksi.tr_coa_cover', $dataUpdate);
                    }
                } else {

                    $this->db
                        ->where('i_coa', $icoa[$i])
                        ->where('id_company', $id_company)
                        ->delete('produksi.tr_coa_cover');
                }
            }

            if ($this->db->trans_status() === FALSE) {

                $this->db->trans_rollback();

                $data = [
                    'sukses' => false
                ];
            } else {

                $this->db->trans_commit();

                $data = [
                    'sukses' => true,
                    'kode'   => 'SETTING COA'
                ];
            }
        } else {

            $data = [
                'sukses' => false
            ];
        }

        $this->load->view('pesan', $data);
    }
}

/* End of file Cform.php */
