<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2090511';
    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            $data = check_role($this->i_menu, 7);
            if (!$data) {
                redirect(base_url(), 'refresh');
            }
        }

        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');
        $this->idcompany = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['folder1'] = 'bonmasukqc';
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

        if ($dfrom == '01-01-1970') {
            $dfrom = date('01-m-Y');
        }

        if ($dto == '01-01-1970') {
            $dto = date('d-m-Y');
        }

        $search = $this->input->post('search', TRUE);

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => formatdmY($dfrom),
            'dto'       => formatdmY($dto),
            'search' => trim($search)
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

        $search = $this->uri->segment(6);

        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto, $search);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'folder1'       => $this->global['folder1'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => ' List ' . $this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagianpembuat()->result(),
            'number'        => "BBM-" . date('ym') . "-1234"
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function bagianpengirim()
    {
        $q = $this->input->get('q');
        $i_menu = $this->i_menu;
        $data   = $this->mmaster->bagianpengirim($q, $i_menu);

        $filters = [];
        foreach ($data->result() as $row) {

            $group = [
                'id' => $row->id,
                'text' => $row->e_bagian_name,
                'name' => trim($row->name)
            ];

            $filters[] = $group;
        }

        // var_dump($filters); die();
        echo json_encode($filters);
    }

    public function referensi()
    {
        $filter = [];
        $q = $this->input->get('q');
        $ibagian = $this->input->get('ibagian');
        $ipengirim = $this->input->get('ipengirim');

        $data   = $this->mmaster->referensi(strtoupper($q), $ibagian, $ipengirim);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => $row->i_document,
            );
        }
        echo json_encode($filter);
    }

    public function getdataitem()
    {
        header("Content-Type: application/json", true);
        $idreff    = $this->input->post('idreff');

        $data_head = $this->mmaster->get_data_header($idreff)->row();
        $query_items = $this->mmaster->get_data_item($idreff);
        $data_items = $query_items->result_array();
        $total = $query_items->num_rows();

        $result = [
            'datahead' => $data_head,
            'dataitem' => $data_items,
            'jmlitem' => $total,
        ];

        echo json_encode($result);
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
        $tgl = $this->input->post('tgl', TRUE);
        $ibagian = $this->input->post('ibagian', TRUE);
        $number = $this->mmaster->running_number($tgl, $ibagian);

        echo json_encode($number);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian        = $this->input->post('ibagian', TRUE);

        // $idocument      = $this->input->post('idocument', TRUE);
        /** re-generate nomor dokumen */
        // $idocument = $this->mmaster->generate_nomor_dokumen($ibagian);

        $ddocument      = $this->input->post('ddocument', TRUE);
        $idocument = $this->mmaster->running_number($ddocument, $ibagian);

        if ($ddocument) {
            $tmp   = explode('-', $ddocument);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datedocument = $year . '-' . $month . '-' . $day;
        }

        $ipengirim      = $this->input->post('ipengirim', TRUE);
        $ireff          = $this->input->post('ireff', TRUE);
        $eremark        = $this->input->post('eremark', TRUE);
        $jml            = $this->input->post('jml', TRUE);

        $i_material        = $this->input->post('idmaterial[]', TRUE);
        $n_quantity        = str_replace(',', '', $this->input->post('nquantitymasuk[]', TRUE));
        $e_desc            = $this->input->post('edesc[]', TRUE);
        $id_item_stb       = $this->input->post('id_item_stb[]', TRUE);

        if ($ibagian != ''  && $idocument != '' && $ipengirim != '' && $ireff != '') {
            $cekkode = $this->mmaster->cek_kode($idocument, $ibagian);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_begin();
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $idocument);
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id, $idocument, $datedocument, $ibagian, $ipengirim, $ireff, $eremark);

                $error_message = '';

                $no = 0;
                foreach ($i_material as $imaterial) {
                    $imaterial     = $imaterial;
                    $nquantity     = $n_quantity[$no];
                    $edesc         = $e_desc[$no];
                    $iditemstb     = $id_item_stb[$no];

                    /** check quantity sisa */
                    $is_valid = $this->is_valid_quantity_sisa_referensi($iditemstb, $nquantity);
                    if (!$is_valid) {
                        $error_message = 'Error Simpan! Sisa Quantity Melebihi Batas!';
                        break;
                    }

                    $this->mmaster->insertdetail($id, $imaterial, $nquantity, $edesc, $iditemstb);
                    $no++;
                }

                if ($error_message != '') {
                    $this->db->trans_rollback();
                    $data = array(
                        'kode'   => $error_message,
                        'sukses' => false,
                        'id'     => $id,
                    );

                    $this->load->view('pesan2', $data);
                    return;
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
                        'kode'   => $idocument,
                        'id'     => $id,
                    );
                }
            }
        } else {
            $data = array(
                'sukses' => false,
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

        $id         = $this->uri->segment(4);
        $ibagian    = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);

        $data = array(
            'folder'     => $this->global['folder'],
            'folder1'    => $this->global['folder1'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'data'       => $this->mmaster->cek_data($id)->row(),
            'datadetail' => $this->mmaster->cek_datadetail($id)->result()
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
        $ibagian        = $this->input->post('ibagian', TRUE);
        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument) {
            $tmp   = explode('-', $ddocument);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datedocument = $year . '-' . $month . '-' . $day;
        }

        $ipengirim      = $this->input->post('ipengirim', TRUE);
        $ireff          = $this->input->post('ireff', TRUE);
        $eremark        = $this->input->post('eremark', TRUE);
        $jml            = $this->input->post('jml', TRUE);

        $i_material        = $this->input->post('idmaterial[]', TRUE);
        $n_quantity        = str_replace(',', '', $this->input->post('nquantitymasuk[]', TRUE));
        $e_desc            = $this->input->post('edesc[]', TRUE);

        if ($ibagian != ''  && $idocument != '') {
            $this->db->trans_begin();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $idocument);
            $this->mmaster->updateheader($id, $idocument, $datedocument, $ibagian, $ipengirim, $ireff, $eremark);
            $this->mmaster->deletedetail($id);

            $no = 0;
            foreach ($i_material as $imaterial) {
                $imaterial     = $imaterial;
                $nquantity     = $n_quantity[$no];
                $edesc         = $e_desc[$no];

                $this->mmaster->insertdetail($id, $imaterial, $nquantity, $edesc, $ireff);
                $no++;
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
                    'kode'   => $idocument,
                    'id'     => $id,
                );
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function view()
    {
        /* $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        } */

        $id         = $this->uri->segment(4);
        $ibagian    = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);

        $data = array(
            'folder'     => $this->global['folder'],
            'folder1'    => $this->global['folder1'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'data'       => $this->mmaster->cek_data($id, $ibagian)->row(),
            'datadetail' => $this->mmaster->cek_datadetail($id, $ibagian)->result()
        );
        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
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

        /** validasi sisa */
        if (!$this->validasi_sisa_stb_kirim($id)) {
            $error_message = 'Error Simpan! Sisa Quantity Melebihi Batas!';
            echo json_encode($error_message);
            return;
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
        $ibagian    = $this->uri->segment(5);

        $data = array(
            'folder'     => $this->global['folder'],
            'folder1'    => $this->global['folder1'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'data'       => $this->mmaster->cek_data($id, $ibagian)->row(),
            'datadetail' => $this->mmaster->cek_datadetail($id, $ibagian)->result()

        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    protected function is_valid_quantity_sisa_referensi($id_item_stb, $n_quantity = 0)
    {
        $query = $this->mmaster->check_quantity_sisa_referensi($id_item_stb);
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $n_quantity_sisa = (float) $result->n_quantity_sisa;
            /** sisa habis */
            if ($n_quantity_sisa <= 0) {
                return false;
            }

            /** sisa minus */
            if (($n_quantity_sisa - $n_quantity) < 0) {
                return false;
            }
        } else {
            return false;
        }

        return true;
    }

    protected function validasi_sisa_stb_kirim($id)
    {
        $query = $this->mmaster->validasi_sisa_stb_kirim($id);
        if ($query->num_rows() >= 1) {
            foreach ($query->result() as $row) {
                if ($row->n_quantity_sisa <= 0) {
                    return false;
                }

                if (($row->n_quantity_sisa - $row->n_quantity) < 0) {
                    return false;
                }
            }
        }

        return true;
    }
}
/* End of file Cform.php */