<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '2090501';
    public $i_menu1 = '2090609';

    public $DB_UNITY = 'dbunit';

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
        $this->idcompany = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['folder1'] = 'bonmasukpackingfgudang';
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
            'folder1'       => $this->global['folder1'],
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => date('d-m-Y', strtotime($dfrom)),
            'dto'           => date('d-m-Y', strtotime($dto)),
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
        echo $this->mmaster->data($this->i_menu, $this->i_menu1, $this->global['folder'], $this->global['folder1'], $dfrom, $dto);
    }

    /* public function bagianpengirim()
    {
        $filter = [];
        $imenu = $this->input->get('imenu');
        $ibagian = $this->input->get('ibagian');
        $data   = $this->mmaster->bagianpengirim(replace_kutip($this->input->get('q')),$imenu, $ibagian);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->i_bagian,
                'text'  => $row->e_bagian_name,
            );
        }
        echo json_encode($filter);
    } */

    public function bagianpengirim()
    {
        $filter = [];
            $cari = replace_kutip($this->input->get('q'));
            $ibagian = $this->input->get('ibagian');
            $data = $this->mmaster->bagianpengirim($cari, $ibagian);
            if ($data->num_rows()>0) {
                $group   = [];
                $arr     = [];
                foreach ($data->result() as $key) {
                    $arr[] = $key->company_name;
                }
                $unique_data = array_unique($arr);
                foreach($unique_data as $val) {
                    $child  = [];
                    foreach ($data->result() as $row) {
                        if ($val==$row->company_name) {
                            $child[] = array(
                                'id' => $row->i_bagian.'|'.$row->id_company, 
                                'text' => $row->e_bagian_name, 
                                'title' => $row->company_name,
                            );
                        }
                    }
                    $filter[] = array(
                        'id' => 0,
                        'text' => strtoupper($val),
                        'children' => $child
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

    public function referensi()
    {
        $filter = [];
        $data   = $this->mmaster->referensi(strtoupper($this->input->get('q')),$this->input->get('iasal'), $this->input->get('ibagian'));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id, 
                'text'  => $row->i_document.' - '.$row->e_jenis_name . ' | ' . $row->e_remark . ' | ' . @$row->i_document_om,
                'userdata' => $row
            );
        }
        echo json_encode($filter);
    }

    public function getdataitem()
    {
        header("Content-Type: application/json", true);
        $idreff    = $this->input->post('idreff');
        $ipengirim = $this->input->post('ipengirim');
        $ibagian   = $this->input->post('ibagian');
        $jml = $this->mmaster->getdataitem($idreff, $ipengirim, $ibagian);
        $data = array(
            'datahead'   => $this->mmaster->getdataheader($idreff, $ipengirim)->row(),
            'jmlitem'    => $jml->num_rows(),
            'dataitem'   => $this->mmaster->getdataitem($idreff, $ipengirim, $ibagian)->result_array()
        );
        echo json_encode($data);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $is_rfid = $this->mmaster->is_rfid($this->id_company);

        $data = array(
            'folder'       => $this->global['folder'],
            'title'        => "Tambah " . $this->global['title'],
            'title_list'   => ' List ' . $this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'imenu'         => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagianpembuat()->result(),
            'number'        => "BBM-".date('ym')."-1234",
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode',TRUE),$this->input->post('ibagian',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $i_document_ref = $this->input->post('i_document_ref', TRUE);
            $number = $this->mmaster->running_number($tgl, $ibagian, $i_document_ref);
        }
        echo json_encode($number);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibonm        = $this->input->post('idocument', TRUE);
        $ikodemaster  = $this->input->post('ibagian', TRUE);
        $dbonm        = $this->input->post('ddocument', TRUE);
        if ($dbonm) {
            $tmp   = explode('-', $dbonm);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datebonm = $year . '-' . $month . '-' . $day;
        }

        $iasal            = $this->input->post('ipengirim', TRUE);
        $ireff            = $this->input->post('ireff', TRUE);
        $jref             = $this->input->post('jreferensi', TRUE);
        $eremark          = $this->input->post('eremark', TRUE);
        $jml              = $this->input->post('jml', TRUE);
        $i_sj_supplier = $this->input->post('i_sj_supplier', TRUE);

        $id_product       = $this->input->post('idproduct[]', TRUE);
        $id_color         = $this->input->post('idcolor[]', TRUE);
        $n_quantity       = $this->input->post('nquantity[]', TRUE);
        $n_quantitymasuk  = $this->input->post('nquantitymasuk[]', TRUE);
        $e_desc           = $this->input->post('edesc[]', TRUE);

        $i_document_om = $this->input->post('i_document_om');

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $ibonm);
        $id = $this->mmaster->runningid();
        $this->mmaster->insertheader($id, $ibonm, $datebonm, $ikodemaster, $iasal, $ireff, $eremark, $jref, $i_sj_supplier, $i_document_om);

        $no = 0;

        foreach ($id_product as $idproduct) {
            $idproduct           = $idproduct;
            $idcolor             = $id_color[$no];
            $nquantity           = $n_quantity[$no];
            $nquantitymasuk      = $n_quantitymasuk[$no];
            $edesc               = $e_desc[$no];

            $this->mmaster->insertdetail($id, $ireff, $ibonm, $idproduct, $idcolor, $nquantity, $nquantitymasuk, $edesc);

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
                'kode'   => $ibonm,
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

        $id         = $this->uri->segment(4);
        $ibagian    = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);

        $is_rfid = $this->mmaster->is_rfid($this->id_company);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom, 
            'dto'        => $dto,
            'data'       => $this->mmaster->cek_data($id, $ibagian)->row(),
            'datadetail' => $this->mmaster->cek_datadetail($id, $ibagian)->result(),
            'is_rfid' => $is_rfid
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

        $id           = $this->input->post('id', TRUE);
        $ibonm        = $this->input->post('idocument', TRUE);
        $ikodemaster  = $this->input->post('ibagian', TRUE);
        $dbonm        = $this->input->post('ddocument', TRUE);
        if ($dbonm) {
            $tmp   = explode('-', $dbonm);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datebonm = $year . '-' . $month . '-' . $day;
        }

        $iasal        = $this->input->post('ipengirim', TRUE);
        $ireff        = $this->input->post('ireff', TRUE);
        $jref         = $this->input->post('jreferensi', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        $i_sj_supplier = $this->input->post('i_sj_supplier', TRUE);

        $id_product       = $this->input->post('idproduct[]', TRUE);
        $id_color         = $this->input->post('idcolor[]', TRUE);
        $n_quantitymasuk  = $this->input->post('nquantitymasuk[]', TRUE);
        $e_desc           = $this->input->post('edesc[]', TRUE);

        $i_document_om = $this->input->post('i_document_om');

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $ibonm);
        $this->mmaster->updateheader($id, $ikodemaster, $ibonm, $datebonm, $eremark, $iasal, $ireff, $jref, $i_sj_supplier, $i_document_om);
        $this->mmaster->deletedetail($id);

        // var_dump($n_quantitymasuk);
        // die();
        $no = 0;
        foreach ($id_product as $idproduct) {
            $idproduct           = $idproduct;
            $idcolor             = $id_color[$no];
            $nquantity           = $n_quantitymasuk[$no];
            $nquantitymasuk      = $n_quantitymasuk[$no];
            $edesc               = $e_desc[$no];

           $this->mmaster->insertdetail($id, $ireff, $ibonm, $idproduct, $idcolor, $nquantity, $nquantitymasuk, $edesc);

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
                'kode'   => $ibonm,
                'id'     => $id,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $ibagian    = $this->uri->segment(5);
        $dfrom      = $this->uri->segment(6);
        $dto        = $this->uri->segment(7);

        $data = array(
            'folder'     => $this->global['folder'],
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
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode (false);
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
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(6),
            'dto'        => $this->uri->segment(7),
            'data'       => $this->mmaster->cek_data($id, $ibagian)->row(),
            'datadetail' => $this->mmaster->cek_datadetail($id, $ibagian)->result()

        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function generate()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment(4);
        $ibagian    = $this->uri->segment(5);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Generate " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(6),
            'dto'        => $this->uri->segment(7),
            'data'       => $this->mmaster->cek_data($id, $ibagian)->row(),
            'datadetail' => $this->mmaster->cek_datadetail($id, $ibagian)->result()
        );

        $this->Logger->write('Membuka Menu Generate ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformgenerate', $data);
    }

    public function act_generate()
    {
        $id                 = $this->input->post('id', TRUE);
        $ibagian            = $this->input->post('ibagian', TRUE);
        $i_keluar_jahit     = $this->input->post('i_keluar_jahit', TRUE);
        $idproduct          = $this->input->post('idproduct', TRUE);
        
        $id_items           = $this->input->post('id_item', TRUE);
        $qty_sudah_generate = $this->input->post('qty_sudah_generate', TRUE);
        $qty_generate       = $this->input->post('qty_generate', TRUE);
        $id_marker       = $this->input->post('id_marker', TRUE);
        
        $this->db->trans_begin();

        foreach ($id_items as $index => $id_item) {

            $sudah_genarate = (int)$qty_sudah_generate[$index];
            $generate       = (int)$qty_generate[$index];
            $total_generate     = $sudah_genarate + $generate;

            $quantity = $this->db->query("
                select n_quantity from tm_masuk_qc_item where id = $id_item
            ")->row()->n_quantity;

            if ($total_generate <= $quantity) {
                $update = [
                    'n_quantity_memo' => $total_generate
                ];
                $this->db->where('id', $id_item);
                $this->db->update('tm_masuk_qc_item', $update);
            }
        }

        $memo = $this->mmaster->saveMemo($id, $i_keluar_jahit, $ibagian, $idproduct, $qty_generate, $id_marker);
        
        // looping id product, cek ada product gagal atau tidak, jika ada kembalikan nilainya ke semula.
        if (!empty($memo['product_gagal'])) {
            foreach ($idproduct as $i => $product_id) {
                if (in_array($product_id, $memo['product_gagal'])) {
                    $this->db->update('tm_masuk_qc_item', [
                        'n_quantity_memo' => (int) $qty_sudah_generate[$i]
                    ], ['id' => $id_items[$i]]);
                }
            }
        }

        if ($memo['insert_memo'] == 0 && $memo['i_document'] == NULL) {
            $this->db->trans_rollback();
            $response = [
                'status' => false,
                'message' => 'Generate Data Gagal, Redaksi Tidak Ditemukan !!'
            ];
        } else {

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response = [
                    'status' => false,
                    'message' => 'Generate Data Gagal !!'
                ];
            } else {
                $this->db->trans_commit();
                $response = [
                    'status' => true,
                    'message' => 'Generate Data Berhasil, Dokumen : ' . $memo['i_document']
                ];
            }
        }

        echo json_encode($response); 
    }

    public function getMarker()
    {
        $cari       = str_replace("'", "", $this->input->get('q'));
        $id_product = $this->input->get('idproduct');
        $id_product_wip = $this->db->query("
            select id from tr_product_wip where id_company = $this->id_company and id_product_base = $id_product
        ")->row()->id;

        $filter = [];
        $data = $this->mmaster->getMarker($cari, $id_product_wip);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id_marker,
                    'text' => $row->e_marker_name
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

    
    public function get_list_bagian()
    {
        // $response = [
        //     'message' => 'error',
        //     'data' => []
        // ];

        // $q = replace_kutip($this->input->get('q'));
        // /** custom all bagian */
        // $all_bagian = [];
        // $query = $this->mmaster->get_bagian($q);
        // foreach ($query->result() as $row) {
        //     $all_bagian[] = [
        //         'id' => $row->id,
        //         'text' => $row->i_bagian .' - ' .$row->e_bagian_name,
        //         'name' => $row->e_company_name
        //     ];
        // }

        // /* usort($all_bagian, function ($a, $b) {
        //     return strcmp($a['name'], $b['name']);
        // }); */

        // if (count($all_bagian) > 0) {
        //     $response['message'] = 'success';
        //     $response['data'] = $all_bagian;
        // }

        // echo json_encode($response);

        $filter = [];
        $q = replace_kutip($this->input->get('q'));
        $query = $this->mmaster->get_bagian($q);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->short.' ~ '.$row->e_company_name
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
    

    public function get_surat_jalan()
    {
        $data['data'] = false;
        $id_company = _post('i_bagian');
        $i_sj = _post('i_sj');
        $this->db->trans_begin();
        $query = $this->db->get_where("produksi.tr_link_db", ['f_status'=>'true', 'id_company_tujuan'=>$this->id_company , 'id_company'=>$id_company]);
        if ($query->num_rows()>0) {
            foreach ($query->result() as $key) {
                $id_company_duta = $key->id_company_tujuan;
                /******** SIMPAN UNIT JAHIT *********/
                $this->db->query(
                    "SELECT setval('produksi.tm_keluar_jahit_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_jahit), 1), false);
                    WITH sj AS (
                        SELECT * FROM produksi.dblink(
                            'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                            $$
                            select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj, regexp_replace(c.i_product_supplier, 'JH$', '') AS i_product,
                            replace(b.e_product_name, 'JASA JAHIT ', '') as e_product_name, 
                            replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, b.n_deliver, b.n_item_no, e.i_spb_po
                            from tm_sj a 
                            inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                            inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                            inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
                            LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
                            WHERE a.i_sj_type = '02' AND b.n_deliver > 0
                                AND a.i_customer_id = '$key->id_company_from' AND a.i_company = '$key->id_company_unity' 
                                and (
                                    b.i_product like '%J' OR b.i_product like '%N' 
                                    OR b.i_product LIKE '%DOT' 
                                    OR b.i_product LIKE '%JP' 
                                    OR b.i_product LIKE '%JPE' 
                                    OR b.i_product LIKE '%PJ'
                                    OR b.i_product LIKE '%BT'
                                    OR b.i_product LIKE '%BK'
                                    OR b.i_product LIKE '%BB'
                                    OR b.i_product LIKE '%EB'
                                    OR b.i_product LIKE '%HJ'
                                    OR b.i_product LIKE '%JH'
                                    OR b.i_product LIKE '%JD'
                                    OR b.i_product LIKE '%PD'
                                    OR b.i_product LIKE '%PB'
                                    OR b.i_product LIKE '%JP'
                                    OR b.i_product LIKE '%JA')
                            AND a.i_sj IN ($i_sj)
                            order by a.d_sj desc, n_item_no asc
                            $$
                        ) AS get_data (
                            i_company int,
                            i_store varchar(10),
                            i_customer_id int,
                            i_sj varchar(50),
                            d_sj date,
                            i_product varchar(50),
                            e_product_name text,
                            e_product_motifname varchar(30),
                            d_sj_entry timestamp WITHOUT time ZONE,
                            n_deliver NUMERIC,
                            n_item_no int,
                            i_spb_po varchar
                        )	
                    ),
                    a AS (
                        INSERT INTO produksi.tm_keluar_jahit
                        (id_company, i_keluar_jahit, d_keluar_jahit, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian)
                        select DISTINCT ON (id_company, i_sj, d_sj) id_company, i_sj, d_sj, i_bagian, 
                        l1.i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian from ( 
                            select $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, 
                            c.i_bagian as i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 
                            1 AS id_jenis_barang_keluar, $id_company_duta AS id_company_bagian,  COUNT(*) OVER (PARTITION BY i_sj, d_sj, c.i_bagian) AS count_wip
                            FROM sj a
                            INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                            left JOIN (
                                SELECT distinct on (b.id,  c.id) b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name, d.i_bagian
                                FROM produksi.tr_product_base b 
                                INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                                left join produksi.tr_bagian d on (d.i_type = '23' and d.id_company = b.id_company and b.i_brand  = any(d.id_brand_cover))
                                WHERE b.id_company = $id_company_duta 
                                order by b.id,  c.id, d.i_bagian 
                            ) c ON (c.i_product = a.i_product AND trim(upper(a.e_product_motifname)) = trim(upper(c.e_color_name)) and c.i_bagian is not null)
                            WHERE b.id_company = $key->id_company AND b.i_type = '10'
                            order by 2 desc
                        ) as x
                        , lateral (select case when $id_company_duta in (12) and i_tujuan is not null then i_tujuan else (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = $id_company_duta AND i_type = '23' ORDER BY id asc LIMIT 1) end as i_tujuan) as l1
                        ORDER BY id_company, i_sj, d_sj, count_wip DESC
                        ON CONFLICT (id_company, i_keluar_jahit, d_keluar_jahit, i_bagian, i_tujuan, d_entry) DO UPDATE SET d_update = now()
                        RETURNING id, i_keluar_jahit, d_keluar_jahit
                    ),
                    b (i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname, n_item_no, i_spb_po) AS (
                        SELECT distinct i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname, n_item_no, i_spb_po
                        FROM sj a
                        INNER JOIN (
                            SELECT b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name FROM produksi.tr_product_base b 
                            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                            WHERE b.id_company = $id_company_duta AND b.f_status = true
                        ) b ON ((b.i_product = a.i_product OR b.i_product = a.i_product||'00') AND trim(upper(a.e_product_motifname)) = trim(upper(b.e_color_name)))
                    ), delete_item as (
                        delete from produksi.tm_keluar_jahit_item where id_keluar_jahit in (select id from a)
                    )
                    INSERT INTO produksi.tm_keluar_jahit_item
                    (id_company, id_keluar_jahit, id_product, id_color, n_quantity_product, n_sisa, e_remark, no_urut_unity, i_document_om)
                    SELECT $key->id_company AS id_company, a.id AS id_keluar_jahit, b.id_product, b.id_color, b.n_deliver AS n_quantity_product, b.n_deliver AS n_sisa, b.e_product_motifname AS e_remark, b.n_item_no, i_spb_po
                    FROM a
                    INNER JOIN b ON (b.i_sj = a.i_keluar_jahit AND a.d_keluar_jahit = b.d_sj)
                    ON CONFLICT (id_company,id_keluar_jahit,id_product) DO UPDATE 
                        SET n_quantity_product = excluded.n_quantity_product, n_sisa = excluded.n_sisa, no_urut_unity=EXCLUDED.no_urut_unity, i_document_om=EXCLUDED.i_document_om;"
                );
            }
        }
        if ($this->db->trans_status() === false || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data['data'] = false;
        } else {
            $this->db->trans_commit();
            $data['data'] = true;

        }
        echo json_encode($data);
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
        $id_bagian_pengirim = null;
        $dfrom = null;
        $dto = null;
        $selected = [];
        foreach ($items as $item) {
            if (@$item['chk'] != null && $item['chk'] == 'on') {
                $id_bagian_pengirim = $item['id_bagian_pengirim'];
                $dfrom = $item['dfrom'];
                $dto = $item['dto'];
                $selected[] = $item;
            }
        }
        // var_dump($id_bagian_pengirim); die();

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'bagian' => $this->mmaster->bagianpembuat()->result(),
            'bagian_pengirim' => $this->mmaster->query_bagian($id_bagian_pengirim)->row(),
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
       
        $ibagian        = $this->input->post('ibagian', TRUE);
        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        $idocumentsup   = $this->input->post('idocumentsup', TRUE);
        $id_bagian_pengirim = $this->input->post('id_bagian_pengirim', TRUE);
        $id_document_ref = $this->input->post('id_document_ref', TRUE);
        $i_document_om = $this->input->post('i_document_om', TRUE);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $jml            = $this->input->post('jml', TRUE);
       
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }

        /** default id_jenis _barang = 1 */
        $id_jenis_barang_keluar = 1;

        $this->db->trans_begin();

        /** array */
        $items = $this->input->post('items');

        /** ID Document Ref adalah ID STB WIP ke Packing */
        /** generate auto insert STB packing ke Gudang jadi */
        $bagian_pengirim = $this->mmaster->query_bagian($id_bagian_pengirim);            
        $i_bagian_pengirim = $bagian_pengirim->row()->i_bagian;
        $id_company_pengirim = $bagian_pengirim->row()->id_company;
        $_POST['i_sj'] = "'$idocumentsup'";
        $_POST['i_bagian'] = $id_company_pengirim;
        
        $this->get_surat_jalan();
        /** ambil id keluar jahit */
        $id_document_ref_new = $this->mmaster->get_last_surat_jalan_id($_POST['i_sj'], $_POST['i_bagian']);

        if ($id_document_ref_new == null) {
            /** ambil id dari SJ hasil jasa */
            $this->get_surat_jalan_hasil_jasa($id_company_pengirim, $idocumentsup);
            $id_document_ref_new = $this->mmaster->get_last_surat_jalan_id($_POST['i_sj'], $_POST['i_bagian']);
        }

        if ($id_document_ref_new == null) {
            die('invalid Surat Jalan');
        }
        
        $id = $this->mmaster->runningid();
        $this->mmaster->insertheader($id, $idocument, $ddocument, $ibagian, $i_bagian_pengirim, $id_document_ref_new,
            $eremarkh, $id_jenis_barang_keluar, $idocumentsup, $i_document_om);
        
        foreach ($items as $item) {
            $id_document_reff = $item['id_document_ref'];
            $id_product = $item['id_product_base'];
            $id_color = $item['id_color'];
            $i_document_sj_kirim = $item['i_sj'];
            $n_quantity_sj_kirim = $item['n_deliver'];
            $nquantity = $item['n_quantity'] ;
            $eremark = $item['e_remark'] ;
            $i_document_om = $item['i_spb_po'];

            if ($nquantity > 0 && $nquantity != null) {
                $this->mmaster->insertdetail($id, $id_document_ref_new, $ibonm=null, $id_product, $id_color, $nquantity, $nquantity, $eremark);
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
                'kode'   => $idocument,
                'id'     => $id
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
        }

        $this->load->view('pesan2', $data);
    }

    public function get_surat_jalan_hasil_jasa($id_company_pengirim, $i_document)
    {

        $this->db->trans_begin();

        $sql = <<<SQL
            WITH SJ AS (
                INSERT INTO produksi.tm_keluar_jahit (
                    id_company, i_keluar_jahit, d_keluar_jahit, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian
                )
                SELECT DISTINCT ON (id_company, i_keluar_jahit, d_keluar_jahit)
                        x.id_company, i_keluar_jahit, d_keluar_jahit, i_bagian, l1.i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian
                FROM (
                        SELECT  
                            a.id_company, i_document AS i_keluar_jahit, d_document AS d_keluar_jahit, b.i_bagian, d.i_bagian AS i_tujuan, a.i_status, a.e_approve, a.d_approve, a.e_remark, a.d_entry, 1 AS id_jenis_barang_keluar, d.id_company AS id_company_bagian 
                        FROM tm_sj a 
                        INNER JOIN tm_sj_item aa ON aa.id_document = a.id
                        INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                        INNER JOIN tr_customer c ON c.id = a.id_customer AND c.id_company_customer = $this->id_company
                        INNER JOIN tr_bagian d ON d.id_company = c.id_company_customer AND d.i_type = '23'
                            AND d.f_status = 't' /*AND d.f_pusat = 't'*/
                        LEFT JOIN (
                            SELECT DISTINCT ON (b.id, c.id) b.id AS id_product,
                                i_product_base AS i_product,
                                c.id AS id_color,
                                c.e_color_name,
                                d.i_bagian
                            FROM produksi.tr_product_base b
                            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                            LEFT JOIN produksi.tr_bagian d ON (d.i_type = '04' AND d.id_company = b.id_company AND b.i_brand = ANY(d.id_brand_cover))
                            WHERE b.id_company = $this->id_company
                            ORDER BY b.id, c.id, d.i_bagian	
                        ) cc ON cc.id_product = aa.id_product
                        WHERE a.id_company = $id_company_pengirim AND i_document = '$i_document' AND a.i_status = '6'
                ) x,
                LATERAL (
                        SELECT  
                            CASE 
                                WHEN $this->id_company in (12, 9) and i_tujuan is not null 
                                    THEN i_tujuan
                                    ELSE (
                                            SELECT i_bagian 
                                            FROM produksi.tr_bagian 
                                            WHERE id_company IN ($this->id_company)
                                                AND i_type = '23' 
                                                AND f_pusat = TRUE ORDER BY id asc LIMIT 1
                                    ) 
                                END AS i_tujuan    
                ) l1
                ON CONFLICT (id_company, i_keluar_jahit, d_keluar_jahit, i_bagian, i_tujuan, d_entry) 
                DO UPDATE SET d_update = now()
                RETURNING id, i_keluar_jahit, d_keluar_jahit
            ),
            DELETE_ITEM AS (
                DELETE FROM produksi.tm_keluar_jahit_item WHERE id_keluar_jahit IN (SELECT id FROM SJ)
            )
            INSERT INTO produksi.tm_keluar_jahit_item (
                id_company, id_keluar_jahit, id_product, id_color, n_quantity_product, n_sisa, e_remark, no_urut_unity, i_document_om
            )
            SELECT
                aa.id_company, a.id AS id_keluar_jahit, b.id_product, d.id AS id_color, b.n_quantity AS n_quantity_product, b.n_quantity AS n_sisa, d.e_color_name AS e_remark, b.id AS n_item_no, e.i_referensi_om
            FROM SJ a
            INNER JOIN tm_sj aa ON aa.i_document = a.i_keluar_jahit AND aa.d_document = a.d_keluar_jahit
            INNER JOIN tm_sj_item b ON b.id_document = aa.id
            INNER JOIN tr_product_base c ON c.id = b.id_product AND b.e_table_name = 'tr_product_base' AND c.f_status = 't'
            INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company 
            INNER JOIN tm_spj e ON e.id = aa.id_document_reff AND aa.e_table_name = 'tm_spj' 
            WHERE aa.id_company = $id_company_pengirim 
                AND aa.i_document = '$i_document' 
                AND aa.i_status = '6'
            ON CONFLICT (id_company,id_keluar_jahit,id_product) 
            DO UPDATE SET n_quantity_product = excluded.n_quantity_product, n_sisa = excluded.n_sisa, no_urut_unity=EXCLUDED.no_urut_unity, i_document_om=EXCLUDED.i_document_om
        SQL;
        // var_dump($sql); die();
        $this->db->query($sql);

        if ($this->db->trans_status() === false || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }
    }
    
}
/* End of file Cform.php */
