<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2050203';

    public $DB_UNITY = 'dbunit';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_level = $this->session->i_level;
        $this->i_departement = $this->session->i_departement;
        $this->username = $this->session->username;
        $this->id_company = $this->session->id_company;

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    /*----------  DEFAULT CONTROLLERS  ----------*/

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

    /*----------  DAFTAR DATA SJ MASUK MAKLOON  ----------*/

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

    /*----------  MEMBUKA FORM TAMBAH DATA  ----------*/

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
            'type'          => $this->mmaster->type($this->i_menu),
            'bagian'        => $this->mmaster->bagian(),
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'number'        => "SJ-" . date('ym') . "-1234",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('i_jenis'));
        }
        echo json_encode($number);
    }

    /*----------  CEK NO DOKUMEN  ----------*/

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  DATA PARTNER SESUAI TYPE MAKLOON  ----------*/

    public function partner()
    {
        $filter = [];
        $data = $this->mmaster->partner($this->input->get('idtype'), str_replace("'", "", $this->input->get('q')));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_name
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

    /*----------  DATA REFERENSI SESUAI PARTNER  ----------*/

    public function referensi()
    {
        $filter = [];

        $isValid = true;
        // eksternal = 2, jika eksternal harus isi partner
        if ($this->input->get('i_jenis') == '2' and $this->input->get('idpartner') == '') {
            $isValid = false;
        }

        if ($isValid) {
            $q = str_replace("'", "", $this->input->get('q'));
            $idpartner = $this->input->get('idpartner');
            $idtype = $this->input->get('idtype');
            $i_jenis = $this->input->get('i_jenis');
            $data = $this->mmaster->datareferensi($q, $idpartner, $idtype, $i_jenis);
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => 'Nomor : ' . $key->i_document . ', Tanggal : ' . $key->d_document
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data."
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Partner Tidak Boleh Kosong!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  DETAIL ITEM REFERENSI  ----------*/

    public function detailreferensi()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'data'   => $this->mmaster->ref($this->input->post('id', TRUE))->row(),
            'detail' => $this->mmaster->detailreferensi($this->input->post('id', TRUE))->result_array(),
        );
        echo json_encode($query);
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument    = $this->input->post('idocument', TRUE);
        $ddocument    = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian      = $this->input->post('ibagian', TRUE);
        $idtype       = $this->input->post('idtype');
        $idpartner    = $this->input->post('idpartner', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $idocumentsup  = $this->input->post('idocumentsup', TRUE);
        $dsup       = $this->input->post('dsupplier', TRUE);
        if ($dsup != '')  {
            $dsup = date('Y-m-d', strtotime($dsup));
        }
        $jml          = $this->input->post('jml', TRUE);

        $i_document_om = $this->input->post('i_document_om');
        
        $id           = $this->mmaster->runningid();
        if ($ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->simpan($id,$idocument,$ddocument,$ibagian,$idtype,$idpartner,$eremark,$idocumentsup,$dsup, $i_document_om);
            for ($i = 0; $i < $jml; $i++) {
                $idreferensiitem = $this->input->post('idreferensiitem' . $i, TRUE);
                $iddocument      = $this->input->post('iddocument' . $i, TRUE);
                $idmateriallist  = $this->input->post('idmateriallist' . $i, TRUE);
                $nqtylist        = $this->input->post('nqtylist' . $i, TRUE);
                $eremark         = $this->input->post('eremark' . $i, TRUE);

                $nqty = $this->input->post('nqty'.$i, TRUE);
                $n_qty_masuk_keuangan = null;
                // $n_qty_masuk_keuangan = $this->input->post('n_qty_masuk_keuangan'. $i, TRUE);
                // if ($n_qty_masuk_keuangan == null && (int) $nqty > 0) {
                //     $n_qty_masuk_keuangan = $nqty;
                // }

                /**
                 * Jika tipe makloon bis-bisan maka untuk quantity masuk keuangan, ambil dari quantity keluar
                 * 
                */
                $n_qty_keluar = $this->input->post('n_qty_keluar' . $i, TRUE);
                $e_type_makloon_name = $this->input->post('e_type_makloon_name' . $i, TRUE);
                if (@$e_type_makloon_name != null && strpos(strtolower($e_type_makloon_name), "bis-bisan") !== false) {
                    $n_qty_masuk_keuangan = $n_qty_keluar;
                }

                if (($iddocument != '' || $iddocument != null) && ($idmateriallist != '' || $idmateriallist != null) && $nqtylist > 0) {
                    $this->mmaster->simpandetail($id,$iddocument,$idreferensiitem,$idmateriallist,$nqtylist,$eremark, $n_qty_masuk_keuangan);
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $idocument,
                    'sukses' => false,
                    'id'     => $id,
                    'error' => $this->db->error()
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $idocument);
            }
        } else {
            $data = array(
                'kode'      => $idocument,
                'sukses'    => false,
                'id'        => $id,
            );
        }
        // $this->load->view('pesan2', $data);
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
            'number'     => "SJ-" . date('ym') . "-123456",
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'data'       => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'referensi'  => $this->mmaster->dataeditreferensi($this->uri->segment(4)),
            'tanggal'    => $this->mmaster->tanggalreferensi($this->uri->segment(4)),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'referensi_sj' => $this->mmaster->data_referensi_by_id($this->id_company, $this->uri->segment(4))
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit_transfer', $data);
    }

    /*----------  UPDATE DATA  ----------*/

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id           = $this->input->post('id', TRUE);
        $idocument    = $this->input->post('idocument', TRUE);
        $ddocument    = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian      = $this->input->post('ibagian', TRUE);
        $idtype       = $this->input->post('idtype', TRUE);
        $idpartner    = $this->input->post('idpartner', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $idocumentsup  = $this->input->post('idocumentsup', TRUE);
        $dsup       = $this->input->post('dsupplier', TRUE);
        $dsup = date('Y-m-d', strtotime($dsup));

        $i_document_om = $this->input->post('i_document_om');

        $jml          = $this->input->post('jml', TRUE);
        if ($id != '' && $ibagian != '' && $idtype != '' && $idpartner != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->update($id, $idocument, $ddocument, $ibagian, $idtype, $idpartner, $eremark,$idocumentsup,$dsup, $i_document_om);
            $this->mmaster->delete($id);
            for ($i = 0; $i < $jml; $i++) {
                $idreferensiitem = $this->input->post('idreferensiitem' . $i, TRUE);
                $iddocument      = $this->input->post('iddocument' . $i, TRUE);
                $idmateriallist  = $this->input->post('idmateriallist' . $i, TRUE);
                $nqtylist        = $this->input->post('nqtylist' . $i, TRUE);
                $eremark         = $this->input->post('eremark' . $i, TRUE);

                $nqty = $this->input->post('nqty'.$i, TRUE);
                $n_qty_masuk_keuangan = $this->input->post('n_qty_masuk_keuangan'. $i, TRUE);
                if ((float) $n_qty_masuk_keuangan == 0 && (float) $nqty > 0) {
                    $n_qty_masuk_keuangan = $nqty;
                }

                if (!$this->is_type_bisbisan($idtype)) {
                    $n_qty_masuk_keuangan = null;
                }
                /**
                 * Jika tipe makloon bis-bisan maka untuk quantity masuk keuangan, ambil dari quantity keluar
                 * 
                */
                // $n_qty_keluar = $this->input->post('n_qty_keluar' . $i, TRUE);
                // $e_type_makloon_name = $this->input->post('e_type_makloon_name' . $i, TRUE);
                // if (@$e_type_makloon_name != null && strpos(strtolower($e_type_makloon_name), "bis-bisan") !== false) {
                //     $n_qty_masuk_keuangan = $n_qty_keluar;
                // }

                if (($iddocument != '' || $iddocument != null) && ($idmateriallist != '' || $idmateriallist != null) && $nqtylist > 0) {
                    $this->mmaster->simpandetail($id,$iddocument,$idreferensiitem,$idmateriallist,$nqtylist,$eremark, $n_qty_masuk_keuangan);
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $idocument,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $idocument);
            }
        } else {
            $data = array(
                'kode'      => $idocument,
                'sukses'    => false,
                'id'        => $id,
            );
        }

        echo json_encode($data);
        // $this->load->view('pesan2', $data);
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
            'data'       => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'referensi'  => $this->mmaster->dataeditreferensi($this->uri->segment(4)),
            'tanggal'    => $this->mmaster->tanggalreferensi($this->uri->segment(4)),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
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
            'data'       => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'referensi'  => $this->mmaster->dataeditreferensi($this->uri->segment(4)),
            'tanggal'    => $this->mmaster->tanggalreferensi($this->uri->segment(4)),
            'datadetail' => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {

        $id      = $this->input->post('id', true);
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
        /* if ($istatus == '6') {
            $update = $this->mmaster->updatesisa($id);
            if ($update=="gagal") {
                $this->db->trans_rollback();
                echo json_encode(false);
                die;
            }else{
                // $this->mmaster->simpanjurnal($id, $this->global['title']);
                $this->mmaster->changestatus($id, $istatus);
            }
        } else {
            $this->mmaster->changestatus($id, $istatus);
        } */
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

    public function get_kategori_jahit()
    {
        $filter = [];
        $q = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_kategori_jahit($q);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_name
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

    public function list_referensi()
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

        if ($this->input->post('items') != null) {
            return $this->list_referensi_proses();
        }
        
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu List Transfer Makloon Jasa ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist_referensi', $data);
    }

    public function data_referensi()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $query = $this->mmaster->data_referensi($this->id_company, date('Y-m-d', strtotime($dfrom)), date('Y-m-d', strtotime($dto)), $this->i_menu);

        echo $query;
    }

    public function list_referensi_proses()
    {        
        $items = $this->input->post('items');
        
        /** override variable */
        $dfrom = null;
        $dto = null;
        $id_supplier = null;
        $referensi_header = [];
        $i_document_sj = null;
        $d_document_sj = null;
        $i_document_om = null;
        $id_type_makloon = null;
        $e_type_makloon_name = null;
        $id_referensi = null; $i_document_ref = null; $d_document_ref = null; 

        $selected = [];
        foreach ($items as $item) {
            if (@$item['chk'] != null && $item['chk'] == 'on') {
                $dfrom = $item['dfrom'];
                $dto = $item['dto'];
                $id_supplier = $item['id_supplier'];
                $i_document_sj = $item['i_document_sj'];
                $d_document_sj = $item['d_document_sj'];
                $i_document_om = $item['i_document_om'];
                $id_type_makloon = $item['id_type_makloon'];
                $e_type_makloon_name = trim(str_replace("MAKLOON", "", $item['e_type_makloon_name']));

                $id_referensi =  $item['id_referensi'];
                $i_document_ref = $item['i_document_ref'];
                $d_document_ref = $item['d_document_ref'];

                /** override variable */
                $json = json_decode($item['data_json']);
                // foreach ($json as $key) {
                //     /** override variable, tambah key */
                //     $item['i_product_base'] = $key->i_product_base;
                //     $item['e_product_basename'] = $key->e_product_basename;
                //     $item['e_color_name'] = $key->e_color_name;
                //     $item['e_size_name'] = $key->e_size_name;
                // }
                // $selected[] = $item;
                
                /**
                 *  kondisi beda produk, tapi material sama
                 *  jadi array-nya dipecah dan digabung ulang 
                 * 
                */
                if (count($json) == 1) {
                    foreach ($json as $key) {
                        /** override variable, tambah key */
                        $item['id_product_base'] = $key->id_product_base;
                        $item['i_product_base'] = $key->i_product_base;
                        $item['e_product_basename'] = $key->e_product_basename;
                        $item['e_color_name'] = $key->e_color_name;
                        $item['e_size_name'] = $key->e_size_name;
                        $item['data_json'] = [$key];
                    }
                    $selected[] = $item;
                } else {          
                    
                    /** array of object */
                    $item_unique = [];
                    $referensi_unique = [];
                    foreach ($json as $key) {
                        $new_json = [];
                        /** override variable, tambah key */
                        $new_item['id_product_base'] = $key->id_product_base;
                        $new_item['i_document_sj'] = $key->i_document_sj;
                        $new_item['i_product_base'] = $key->i_product_base;
                        $new_item['e_product_basename'] = $key->e_product_basename;
                        $new_item['e_color_name'] = $key->e_color_name;
                        $new_item['e_size_name'] = $key->e_size_name;
                        
                        
                        if (!in_array(("$key->id_product_base$key->id_material_masuk$key->n_quantity_keluar"), $item_unique)) {
                            $item_unique[] = "$key->id_product_base$key->id_material_masuk$key->n_quantity_keluar";
                            
                            if (!in_array("$key->id_product_base$key->id_referensi$key->id_referensi_item$key->n_quantity_keluar", $referensi_unique)) {
                                $referensi_unique[] = "$key->id_product_base$key->id_referensi$key->id_referensi_item$key->n_quantity_keluar";
                                if(empty($new_json)) $new_json[] = $key;
                            }
                            
                            $new_item['data_json'] = $new_json;
                            $selected[] = $new_item;
                        }
                    }
                }
            }
        }
        // echo '<pre>'; var_dump($selected); echo '<pre>'; die();

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'i_document_sj' => $i_document_sj,
            'd_document_sj' => $d_document_sj,
            'i_document_om' => $i_document_om,
            'id_type_makloon' => $id_type_makloon,
            'e_type_makloon_name' => $e_type_makloon_name,
            'id_referensi' => $id_referensi,
            'i_document_ref' => $i_document_ref,
            'd_document_ref' => $d_document_ref,
            'bagian' => $this->mmaster->ge_bagian_referensi($id_referensi),
            'referensi_header' => $referensi_header,
            'supplier' => $this->mmaster->query_supplier($id_supplier)->row(),
            'items' => $selected
        );

        $this->Logger->write('Membuka Menu Tambah dari transfer '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformadd_transfer', $data);                
    }

    public function simpan_transfer()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument    = $this->input->post('idocument', TRUE);
        $ddocument    = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian      = $this->input->post('ibagian', TRUE);
        $idtype       = $this->input->post('idtype');
        $idpartner    = $this->input->post('idpartner', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $idocumentsup  = $this->input->post('idocumentsup', TRUE);
        $dsup       = $this->input->post('dsupplier', TRUE);
        if ($dsup != '')  {
            $dsup = date('Y-m-d', strtotime($dsup));
        }
        $jml          = $this->input->post('jml', TRUE);

        $i_document_om = $this->input->post('i_document_om');
        
        $id = $this->mmaster->runningid();
        if ($ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian,$idtype,$idpartner,$eremark,$idocumentsup,$dsup, $i_document_om);
            for ($i = 0; $i < $jml; $i++) {
                $idreferensiitem = $this->input->post('idreferensiitem' . $i, TRUE);
                $iddocument      = $this->input->post('iddocument' . $i, TRUE);
                $idmateriallist  = $this->input->post('idmateriallist' . $i, TRUE);
                $nqtylist        = $this->input->post('nqtylist' . $i, TRUE);
                $eremark         = $this->input->post('eremark' . $i, TRUE);

                $nqty = $this->input->post('nqty'.$i, TRUE);
                $n_qty_masuk_keuangan = null;
                // $n_qty_masuk_keuangan = $this->input->post('n_qty_masuk_keuangan'. $i, TRUE);
                // if ($n_qty_masuk_keuangan == null && (int) $nqty > 0) {
                //     $n_qty_masuk_keuangan = $nqty;
                // }

                /**
                 * Jika tipe makloon bis-bisan maka untuk quantity masuk keuangan, ambil dari quantity keluar
                 * 
                */
                $n_qty_keluar = $this->input->post('n_qty_keluar' . $i, TRUE);
                $e_type_makloon_name = $this->input->post('e_type_makloon_name' . $i, TRUE);
                if (@$e_type_makloon_name != null && strpos(strtolower($e_type_makloon_name), "bis-bisan") !== false) {
                    $n_qty_masuk_keuangan = $n_qty_keluar;
                }

                if (($iddocument != '' || $iddocument != null) && ($idmateriallist != '' || $idmateriallist != null) && $nqtylist > 0) {
                    $this->mmaster->simpandetail($id,$iddocument,$idreferensiitem,$idmateriallist,$nqtylist,$eremark, $n_qty_masuk_keuangan);
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $idocument,
                    'sukses' => false,
                    'id'     => $id,
                    'error' => $this->db->error()
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $idocument);
            }
        } else {
            $data = array(
                'kode'      => $idocument,
                'sukses'    => false,
                'id'        => $id,
            );
        }
        // $this->load->view('pesan2', $data);
        echo json_encode($data);
    }

    public function is_type_bisbisan($idtype)
    {
        $sql = <<<SQL
            SELECT f_bis_bisan FROM tr_type_makloon WHERE id=$idtype
        SQL;
        $query = $this->db->query($sql);
        if (@$query->row()->f_bis_bisan == 't') {
            return true;
        }

        return false;
    }

}

/* End of file Cform.php */