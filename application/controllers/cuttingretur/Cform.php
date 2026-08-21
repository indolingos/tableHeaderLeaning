<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2090118';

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
        $this->global['title'] = $data[0]['e_menu'];
        $this->doc_qe = $data[0]['doc_qe'];

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    /*----------  INDEX  ----------*/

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

    /*---------- LIST DATA INDEX (DATATABLE)  ----------*/

    public function data()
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

    /*----------  LIST DATA PROSES  ----------*/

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
            'title'     => 'List ' . $this->global['title'],
            'title_list'=> 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist_proses', $data);
    }

    /*----------  MEMBUKA FORM CREATE SETELAH DI PROSES  ----------*/

    public function proses()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = $this->input->post('d_from', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('d_to', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $jumlah = $this->input->post('jumlah');
        
        $id = '';
        $company  = [];
        $pengirim = [];
        if ($jumlah > 0) {
            for ($i=1; $i <= $jumlah; $i++) { 

                $check = $this->input->post("chk$i");
                $id_penerimaan = $this->input->post("id$i");
                $id_company_referensi = $this->input->post('id_company_referensi' . $i, true);
                $i_pengirim = $this->input->post('i_pengirim' . $i, true);

                if ($check=='on') {
                    $id .= $id_penerimaan."','";
                    array_push($company, $id_company_referensi);
                    array_push($pengirim, $i_pengirim);
                }
            }
        }
        $company     = array_unique($company);
        $pengirim    = array_unique($pengirim);
        $id = "'".substr($id,0,-2);
        
        if (count($company) == 1 && count($pengirim) == 1) {
            
            $id_company = implode("", $company);
            $i_bagian = implode("", $pengirim);
            
            $data   = array(
                'folder'     => $this->global['folder'],
                'title'      => "Tambah " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'number'     => "SJ-" . date('ym') . "-1234",
                'dfrom'      => $dfrom,
                'dto'        => $dto,
                'bagian'     => $this->mmaster->bagian(),
                'company'    => $this->db->query("SELECT * FROM public.company WHERE id = '$id_company'")->row(),
                'bagian_tujuan' => $this->db->query("SELECT * FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = '$id_company'")->row(),
                'datadetail' => $this->mmaster->datadetail_create($id),
            );

            $this->Logger->write('Membuka Menu Tambah Retur Cutting Ke Gudang Bahan Baku ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vformadd', $data);
        } else {
            echo '<script>
            swal({
                title: "Maaf :(",
                text: "Perusahaan dan Pengirim Tidak Boleh Beda!",
                showConfirmButton: true,
                type: "error",
                },function(){
                    show("' . $this->global['folder'] . '/cform/tambah/' . $dfrom . '/' . $dto . '","#main");
                    });
            </script>';
        }
    }

    /*----------  LIST DATA PROSES (DATATABLE)  ----------*/

    public function list_data_retur()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        echo $this->mmaster->list_data_retur($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        $date = $this->input->post('tgl', TRUE);
        if ($date != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($date)), $this->input->post('i_bagian', TRUE));
        }
        echo json_encode($number);
    }

    /*----------  DATA REFERENSI  ----------*/

    public function get_pic_cutting()
    {
        $filter = [];
        $f_cutting = 't';
        $f_gelar = 'f';
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_pic($cari, $f_cutting, $f_gelar);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_pic_name
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data."
            );
        }
        echo json_encode($filter);
    }

    public function get_pic_gelar()
    {
        $filter = [];
        $f_cutting = 'f';
        $f_gelar = 't';
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_pic($cari, $f_cutting, $f_gelar);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_pic_name
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data."
            );
        }
        echo json_encode($filter);
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $id_company_tujuan = $this->input->post('id_company_tujuan', TRUE);
        $i_bagian_tujuan = $this->input->post('i_bagian_tujuan', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);

        $jml = $this->input->post('jml', TRUE);

        /* override nomor dokumen */
        $i_document = $this->mmaster->runningnumber(date('ym', strtotime($d_document)), $this->input->post('i_bagian', TRUE));

        $id = $this->mmaster->runningid();

        if ($i_bagian && $i_document && $d_document && $id_company_tujuan && $i_bagian_tujuan && $jml > 0) {

            $this->db->trans_begin();

            /** INSERT HEADER */
            $this->mmaster->simpan($id, $i_document, $d_document, $i_bagian, $id_company_tujuan, $i_bagian_tujuan, $e_remark);

            /** INSERT ITEM */
            for ($i = 0; $i < $jml; $i++) {
                
                $id_masuk_material_cutting_item = $this->input->post('id_masuk_material_cutting_item' . $i, TRUE);
                $id_product_wip = $this->input->post('id_product_wip' . $i, TRUE);
                $id_material = $this->input->post('id_material' . $i, TRUE);
                $n_quantity_retur = str_replace(",","",$this->input->post('n_quantity_retur' . $i, TRUE));
                $n_quantity_gelaran_retur = str_replace(",","",$this->input->post('n_quantity_gelaran_retur' . $i, TRUE));
                $n_quantity_product = str_replace(",","",$this->input->post('n_quantity_product' . $i, TRUE));
                $v_gelar = str_replace(",","",$this->input->post('v_gelar' . $i, TRUE));
                $v_set = str_replace(",","",$this->input->post('v_set' . $i, TRUE));
                $e_remark_item = $this->input->post('e_remark_item' . $i, TRUE);

                if (($id_material != '' || $id_material != null) && ($id_product_wip != '' || $id_product_wip != null) && $n_quantity_retur > 0) {
                    $this->mmaster->simpandetail($id, $id_masuk_material_cutting_item, $id_product_wip, $id_material, $n_quantity_retur, $n_quantity_gelaran_retur, $n_quantity_product, $v_gelar, $v_set, $e_remark_item);
                }

            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $i_document,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $i_document);
            }
        } else {
            $data = array(
                'kode'      => $i_document,
                'sukses'    => false,
                'id'        => $id,
            );
        }
        echo json_encode($data);
    }

    /*----------  MEMBUKA FORM EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->dataeditheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    /*----------  UPDATE DATA  ----------*/

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $e_remark   = $this->input->post('e_remark', TRUE);

        $jml = $this->input->post('jml', TRUE);

        if ($id && $jml > 0) {

            $this->db->trans_begin();

            $this->mmaster->update($id, $d_document, $e_remark);

            for ($i = 0; $i < $jml; $i++) {

                $id_item = $this->input->post('id_item' . $i, TRUE);
                $n_quantity_retur = str_replace(",","",$this->input->post('n_quantity_retur' . $i, TRUE));
                $n_quantity_gelaran_retur = str_replace(",","",$this->input->post('n_quantity_gelaran_retur' . $i, TRUE));
                $e_remark_item = $this->input->post('e_remark_item' . $i, TRUE);

                if ($id_item && $n_quantity_retur && $n_quantity_gelaran_retur) {
                    $this->mmaster->updatedetail($id_item, $n_quantity_retur, $n_quantity_gelaran_retur, $e_remark_item);
                }
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $i_document,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $i_document);
            }
        } else {
            $data = array(
                'kode'      => $i_document,
                'sukses'    => false,
                'id'        => $id,
            );
        }

        echo json_encode($data);
    }

    /*----------  MEMBUKA MENU FORM VIEW  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->dataeditheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    /*----------  MEMBUKA MENU FORM APPROVE  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data   = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->dataeditheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4)),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {

        $id      = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $this->db->trans_begin();
        if ($istatus == '6') {
            $update = $this->mmaster->updatesisa($id);

            if ($update == "gagal") {
                $this->db->trans_rollback();
                echo json_encode(false);
                die;
            } else {
                $this->mmaster->changestatus($id, $istatus);
            }
        } else {
            $this->mmaster->changestatus($id, $istatus);
        }
        
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode(true);
        }
    }

    public function cetak()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_company = $this->session->userdata('id_company');

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        $_data = $this->mmaster->dataeditheader_print($id)->row();
        // $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);
        
        $data = [ 
            'folder' => $this->global['folder'],
            'title' => "Cetak ".$this->global['title'], 
            'title_list' => 'List '.$this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'id' => $id,
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $_data,
            'datadetail' => $this->mmaster->dataeditdetail_print($id)->result_array(),
            'company' => $this->mmaster->session_company()->row(),
            // 'no_urut'   => $no_urut
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

}

/* End of file Cform.php */