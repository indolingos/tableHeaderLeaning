<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2090207';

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

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    /*----------  DAFTAR SJ MAKLOON  ----------*/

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

    /*----------  MASUK FORM TAMBAH DATA  ----------*/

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
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'kategori'      => $this->db->get('tr_kategori_jahit')->result(),
            'bagian'        => $this->mmaster->bagian()->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'number'        => "SJ-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd2', $data);
    }

    /*----------  CEK NO DOK  ----------*/

    public function cekkode()
    {

        $data = $this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  GET NO DOK  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '' && $this->input->post('ibagian', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('itujuan', TRUE));
            // $tgl = date('ym', strtotime($this->input->post('tgl', TRUE)));
            $year = date('Y', strtotime($this->input->post('tgl', TRUE)));
            $tgl = $this->input->post('tgl', TRUE);
            $ibagian = $this->input->post('ibagian', TRUE);
            $itujuan = $this->input->post('itujuan', TRUE);

            $number = $this->mmaster->running_number($tgl, $ibagian, $itujuan);
        }
        echo json_encode($number);
    }

    /*----------  CARI SUPPLIER  ----------*/

    public function partner()
    {
        $filter = [];
        if ($this->input->get('itype') != '') {
            $data = $this->mmaster->partner(str_replace("'", "", $this->input->get('q')), $this->input->get('itype'), $this->input->get('itujuan'));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id'   => $row->id,
                        'text' => $row->e_supplier_name
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Type Makloon Harus Dipilih!"
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI BARANG  ----------*/

    public function product()
    {
        
        $filter = [];

        $itype =  $this->input->get('itype');

        
        $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')), $this->input->get('ipartner'), $this->input->get('ddocument'),$itype,$this->input->get('id_marker'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_panel . ' - ' . $row->bagian . ' - ' . $row->e_color_name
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

    /*-------------- CARI MARKER ------------- */
    public function marker()
    {
        $filter = [];
        /** params */
        $cari = str_replace("'", "", $this->input->get('q'));
        $id_product_wip = $this->input->get('id_product_wip');

        if ($id_product_wip == null) {
            $filter[] = [
                'id'   => null,
                'text' => "Pilih Kode Product!"
            ];
            echo json_encode($filter); 
            return;
        }

        $data = $this->mmaster->marker($id_product_wip, $cari);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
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

    public function price()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->price($this->input->post('id'), $this->input->post('itype'), $this->input->post('ipartner'), $this->input->post('ddocument'), $this->input->post('ibagian'))->result_array());
    }

    public function getqty()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->getqty($this->input->post('id'),$this->input->post('bagian'))->row());
    }

    /*----------  SIMPAN DATA  ----------*/

    /** backup 20250726 */
    // public function simpan()
    // {
    //     $data = check_role($this->i_menu, 1);
    //     if (!$data) {
    //         redirect(base_url(), 'refresh');
    //     }

    //     $ibagian    = $this->input->post('ibagian', TRUE);
    //     $idocument  = $this->input->post('idocument', TRUE);
    //     $ddocument  = $this->input->post('ddocument', TRUE);
    //     if ($ddocument != '') {
    //         $ddocument = date('Y-m-d', strtotime($ddocument));
    //     }
    //     $itype      = $this->input->post('itype', TRUE);
    //     $ipartner   = $this->input->post('ipartner', TRUE);
    //     $itujuan    = $this->input->post('itujuan', TRUE);
    //     /* $iforecast  = $this->input->post('iforecast', TRUE);
    //     $dforecast  = $this->input->post('dforecast', TRUE); */
    //     /* if ($dforecast != '') {
    //         $dforecast = date('Y-m-d', strtotime($dforecast));
    //     } */
    //     $eremarkh   = $this->input->post('eremarkh', TRUE);
    //     $jml        = $this->input->post('jml', TRUE);
    //     if ($idocument != '' && $ddocument != '' && $ibagian != '' && $itype != '' && $ipartner != '' && $jml > 0) {
    //         $this->db->trans_begin();
    //         $id = $this->mmaster->runningid();
    //         $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $itype, $ipartner/* , $iforecast, $dforecast */, $eremarkh, $itujuan);
    //         for ($i = 1; $i <= $jml; $i++) {
    //             $idproduct = $this->input->post('idproduct' . $i, TRUE);
    //             $idmarker = $this->input->post('idmarker' . $i, TRUE);
    //             $nquantity = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
    //             $eremark   = $this->input->post('eremark' . $i, TRUE);
    //             if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
    //                 $this->mmaster->simpandetail($id, $idproduct, $nquantity, $eremark, $idmarker);
    //             }
    //         }
    //         if ($this->db->trans_status() === FALSE) {
    //             $this->db->trans_rollback();
    //             $data = array(
    //                 'sukses' => false,
    //             );
    //         } else {
    //             $this->db->trans_commit();
    //             $data = array(
    //                 'sukses' => true,
    //                 'kode'   => $idocument,
    //                 'id'     => $id
    //             );
    //             $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
    //         }
    //     } else {
    //         $data = array(
    //             'sukses' => false,
    //         );
    //     }

    //     $this->load->view('pesan2', $data);
    // }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian    = $this->input->post('ibagian', TRUE);
        $idocument  = $this->input->post('idocument', TRUE);
        $ddocument  = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $itype      = $this->input->post('itype', TRUE);
        $ipartner   = $this->input->post('ipartner', TRUE);
        $itujuan    = $this->input->post('itujuan', TRUE);
        /* $iforecast  = $this->input->post('iforecast', TRUE);
        $dforecast  = $this->input->post('dforecast', TRUE); */
        /* if ($dforecast != '') {
            $dforecast = date('Y-m-d', strtotime($dforecast));
        } */
        $eremarkh   = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);
        

        /** generate ulang nomor dokumen */
        $idocument = $this->mmaster->running_number($ddocument, $ibagian, $itujuan);

        $this->db->trans_begin();
        $id = $this->mmaster->runningid();
        $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $itype, $ipartner/* , $iforecast, $dforecast */, $eremarkh, $itujuan);
        
        /** array id_panel */
        $all_item = $this->input->post('items') ?? [];
        foreach ($all_item as $item) {
            $id_panel_item = $item['idpanel'];
            $nquantity = $item['nqtysisa'];
            $eremark = $item['eremark'];
            $id_marker = $item['id_marker'];
            $id_product_wip = $item['idproductwip'];
            $n_qty_penyusun = $item['npenyusun'];
            $this->mmaster->simpandetail($id, $id_panel_item, $nquantity, $eremark, $id_marker, $id_product_wip, $n_qty_penyusun);
        }

        
        if (count($all_item) <= 0 && @$this->input->post('jml') > 0) {
            for ($i = 1; $i <= $jml; $i++) {
                $idproduct = $this->input->post('idproduct' . $i, TRUE);
                $idmarker = $this->input->post('idmarker' . $i, TRUE);
                $nquantity = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                $eremark   = $this->input->post('eremark' . $i, TRUE);
                if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
                    $this->mmaster->simpandetail($id, $idproduct, $nquantity, $eremark, $idmarker);
                }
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

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_product_wip = $this->uri->segment(8);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'kategori'      => $this->db->get('tr_kategori_jahit')->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4),$this->uri->segment(7))->result(),
            'number'        => "SJ-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        /** tampiilan produk per panel */
        $view = '/vformedit2';
        if ((int) @$id_product_wip > 0) {
            /** tampilan produk per set */
            $view = '/vformedit2';
        } 
        $this->load->view($this->global['folder'] . $view, $data);
    }

    /*----------  UPDATE DATA  ----------*/

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id', TRUE);
        $ibagian    = $this->input->post('ibagian', TRUE);
        // $idocument  = $this->input->post('idocument', TRUE);
        $idocument  = $this->input->post('ibonk', TRUE);
        // $ddocument  = $this->input->post('ddocument', TRUE);
        $ddocument  = $this->input->post('dbonk', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $itype      = $this->input->post('itype', TRUE);
        $ipartner   = $this->input->post('ipartner', TRUE);
        $itujuan    = $this->input->post('itujuan', TRUE);
        /* $iforecast  = $this->input->post('iforecast', TRUE);
        $dforecast  = $this->input->post('dforecast', TRUE);
        if ($dforecast != '') {
            $dforecast = date('Y-m-d', strtotime($dforecast));
        } */
        $eremarkh   = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);
        
        $this->db->trans_begin();
        $this->mmaster->update($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, /* $iforecast, $dforecast, */ $eremarkh,$itujuan);
        $this->mmaster->delete($id);
        // for ($i = 1; $i <= $jml; $i++) {
        //     $idproduct = $this->input->post('idproduct' . $i, TRUE);
        //     $idmarker = $this->input->post('idmarker' . $i, TRUE);
        //     $nquantity = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
        //     $eremark   = $this->input->post('eremark' . $i, TRUE);
        //     if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
        //         $this->mmaster->simpandetail($id, $idproduct, $nquantity, $eremark, $idmarker);
        //     }
        // }

        /** array id_panel */
        $all_item = $this->input->post('items') ?? [];
        foreach ($all_item as $item) {
            $id_panel_item = $item['idpanel'];
            $nquantity = $item['nqtysisa'];
            $eremark = $item['eremark'];
            $id_marker = $item['idmarker'];
            $id_product_wip = $item['idproductwip'];
            $n_qty_penyusun = $item['n_qty_penyusun'];
            $this->mmaster->simpandetail($id, $id_panel_item, $nquantity, $eremark, $id_marker, $id_product_wip, $n_qty_penyusun);
        }

        if (count($all_item) <= 0 && @$this->input->post('jml') > 0) {
            for ($i = 1; $i <= $jml; $i++) {
                $idproduct = $this->input->post('idproduct' . $i, TRUE);
                $idmarker = $this->input->post('idmarker' . $i, TRUE);
                $nquantity = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                $eremark   = $this->input->post('eremark' . $i, TRUE);
                if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
                    $this->mmaster->simpandetail($id, $idproduct, $nquantity, $eremark, $idmarker);
                }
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
            $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
        }

        $this->load->view('pesan2', $data);
    }

    /*----------  MEMBUKA MENU VIEW  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_product_wip = $this->uri->segment(8);
        
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "VIEW " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4),$this->uri->segment(7))->result(),
            'number'        => "SJ-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        /** tampiilan produk per panel */
        $view = '/vformview';
        if ((int) @$id_product_wip > 0) {
            /** tampilan produk per set */
            $view = '/vformview2';
        } 
        $this->load->view($this->global['folder'] . $view, $data);
    }

    /*----------  MEMBUKA MENU APPROVE  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_product_wip = $this->uri->segment(8);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4),$this->uri->segment(7))->result(),
            'number'        => "SJ-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);        

        /** tampiilan produk per panel */
        $view = '/vformapprove';
        if ((int) @$id_product_wip > 0) {
            /** tampilan produk per set */
            $view = '/vformapprove2';
        } 
        $this->load->view($this->global['folder'] . $view, $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level tidak sesuai!' 
                ]);
                return;
            }

            /** validasi stok */
            $is_stock_valid = $this->mmaster->validasi_stok($id);            
            if ($is_stock_valid !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Quantity Item Panel Melebihi Saldo Akhir!' 
                ]);
                return;
            }
        }
        
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => '' 
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => '' 
            ]);
        }
    }

    public function cetak()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);

        $data = [            
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'type'          => $this->mmaster->typemakloon($this->i_menu)->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4),$this->uri->segment(7))->result(),
            'detail_print' => $this->mmaster->detail_print($this->uri->segment(4),$this->uri->segment(7))->result(),
            'company' => $this->mmaster->session_company()->row(),
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        // $this->load->view($this->global['folder'] . '/vformprint', $data);
        $this->load->view($this->global['folder'] . '/vformprint2', $data);
    }

    public function cetak_sheet()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_company = $this->session->userdata('id_company');

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        // $ibagian = $this->uri->segment(7);

        // $_data = $this->mmaster->get_data_headers_print($id)->row();
        // // $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);
        
        // $_result = [];
        // $query = $this->mmaster->get_data_items_print($id);
        // foreach ($query->result() as $row) {
        //     $id = $row->id_product_wip;

        //     if (isset($_result[$id])) {
        //         $_result[$id]['detail'][] = $row;

        //         // hitung unik material
        //         $i_material_values = array_column($_result[$row->id_product_wip]['detail'], 'i_material');
        //         $unique_materials = array_unique($i_material_values);

        //         $_result[$row->id_product_wip]['header']['jumlah_jenis_material'] = count($unique_materials);
        //         continue;
        //     }

        //     $__header = [
        //         'i_product_wip' => $row->i_product_wip,
        //         'e_product_wipname' => $row->e_product_wipname,
        //         'e_color_name' => $row->e_color_name,
        //         'jumlah_jenis_material' => 1
        //     ];
        //     $__detail = [$row];

        //     $_result[$id] = [
        //         'header' => $__header,
        //         'detail' => $__detail
        //     ] ;
        // }

        // echo '<pre>';print_r($_result);echo '</pre>'; die();

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->dataedit($id)->row(),
            'detail'     => $this->mmaster->detail_sheet($id)->result(),
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),            
            'company' => $this->mmaster->session_company()->row(),
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint_sheet', $data);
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

    public function product_wip()
    {
        $filter = [];
        if ($this->input->get('q') != '') {
            $data = $this->mmaster->product_wip(str_replace("'", "", $this->input->get('q')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id'   => $row->id,
                        'text' => $row->i_product_wip . ' - ' . $row->e_product_wipname . ' - ' . $row->e_color_name . ' - ' . $row->e_remark
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data"
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Cari Barang Berdasarkan Nama / Kode"
            );
        }
        echo json_encode($filter);
    }

    public function detailproduct()
    {
        header("Content-Type: application/json", true);
        $id_product_wip = $this->input->post('id', TRUE);
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $id_marker = $this->input->post('id_marker', TRUE);
        $id_type_makloon = $this->input->post('id_type_makloon', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if (strval($d_document) == '') {
            $d_document = date('Y-m-d');
        }
        $query  = array(
            'detail' => $this->mmaster->detailproduct(
                $id_product_wip, $i_bagian, $id_marker, $id_type_makloon, $d_document
                )->result_array()
        );
        echo json_encode($query);
    }

}
/* End of file Cform.php */