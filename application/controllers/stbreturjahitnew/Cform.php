<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2090406';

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
        $this->global['title']  = $data[0]['e_menu'];

        $this->doc_qe = $data[0]['doc_qe'];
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

        $search = $this->input->post('search', TRUE);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => date('d-m-Y', strtotime($dfrom)),
            'dto'           => date('d-m-Y', strtotime($dto)),
            'search' => trim($search)
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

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

        $search = $this->uri->segment(6);
        $search = decrypt_url($search);

        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto, $search);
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
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!' 
                ]);
                return;
            }

            /** validasi stok */
            $is_stock_valid = $this->mmaster->validasi_stok($id);            
            if ($is_stock_valid !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Quantity Item Melebihi Saldo Akhir!'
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => '' 
            ]);
        }
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "SJ-" . date('ym') . "-000001",
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function get_bagian_tujuan()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $ibagian = $this->input->get('ibagian');

        $data = $this->mmaster->get_bagian_tujuan($ibagian, $cari);
        foreach ($data->result() as $bagian) {
            $filter[] = array(
                'id'    => $bagian->id,
                'text'  => $bagian->e_bagian_name,
                'name'  => $bagian->name,
            );
        }
        echo json_encode($filter);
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
            $tgl = $this->input->post('tgl', TRUE);
            $i_bagian = $this->input->post('ibagian', TRUE);
            $id_tujuan = $this->input->post('itujuan', TRUE);
            $number = $this->mmaster->running_number($tgl, $i_bagian, $id_tujuan);
        }
        echo json_encode($number);
    }

    public function dataproduct()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $id_bagian_tujuan = $this->input->get('id_bagian_tujuan');

        $data = $this->mmaster->dataproduct($id_bagian_tujuan, $cari);
        foreach ($data->result() as $product) {
            $filter[] = array(
                'id'    => $product->id,
                'name'  => $product->e_product_basename,
                'text'  => "$product->i_product_base - $product->e_product_basename - $product->e_color_name $product->e_size_remark",
                'userdata' => [
                    'id' => $product->id,
                    'i_product_base' => $product->i_product_base,
                    'id_color' => $product->id_color,
                    'e_color_name' => $product->e_color_name,
                    'e_size_remark' => $product->e_size_remark
                ]
            );
        }
        echo json_encode($filter);
    }

    /*-------------- CARI MARKER ------------- */
    public function marker()
    {
        $filter = [];
        if ($this->input->get('id_product_base')) {
            $data = $this->mmaster->marker(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('id_product_base')));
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
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Silahkan pilih barang terlebih dahulu"
            );
        }
        echo json_encode($filter);
    }

    public function get_reject()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->db->query("select id, e_reject_name, e_group, e_remark from tr_reject where f_status = true and e_reject_name ilike '%$cari%'", FALSE);

        //$this->db->get_where('tr_reject',['f_status'=>'t']);

        if ($data->num_rows() > 0) {
            $group   = [];
            $arr     = [];
            foreach ($data->result() as $key) {
                $arr[] = $key->e_group;
            }
            $unique_data = array_unique($arr);
            foreach ($unique_data as $val) {
                $child  = [];
                foreach ($data->result() as $row) {
                    if ($val == $row->e_group) {
                        $child[] = array(
                            'id' => $row->id,
                            'text' => $row->e_reject_name,
                            'title' => $row->e_remark,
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

        // foreach($data->result() as $row){       
        //     $filter[] = array(
        //         'id'    => $row->id,
        //         'text'  => $row->e_reject_name,
        //     );
        // }   
        echo json_encode($filter);
    }

    public function getproduct()
    {
        header("Content-Type: application/json", true);
        $data = $this->mmaster->getproduct($this->input->post('eproduct'));

        echo json_encode($data->result_array());
    }

    public function getproductmaterial()
    {
        header("Content-Type: application/json", true);
        $data = $this->mmaster->getproductmaterial($this->input->post('id_product_base'));

        echo json_encode($data->result_array());
    }

    public function getdataitem()
    {
        header("Content-Type: application/json", true);
        $ibagian  = $this->input->post('ibagian');
        $dfrom  = date('Y-m-d', strtotime($this->input->post('dfrom')));
        $dto    = date('Y-m-d', strtotime($this->input->post('dto')));
        $data = array(
            'dataitem' => $this->mmaster->getdataitem($ibagian, $dfrom, $dto)->result_array()
        );
        echo json_encode($data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian     = $this->input->post('ibagian', TRUE);
        $ibonk       = $this->input->post('ibonk', TRUE);
        $dbonk       = $this->input->post('dbonk', TRUE);
        if ($dbonk) {
            $tmp   = explode('-', $dbonk);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datebonk  = $year . '-' . $month . '-' . $day;
        }

        $itujuan      = $this->input->post('itujuan', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);
        $id           = $this->mmaster->runningid();

        $i_product    = $this->input->post('idproduct[]', TRUE);
        $id_marker    = $this->input->post('idmarker[]', TRUE);
        $i_color      = $this->input->post('idcolorproduct[]', TRUE);
        $n_qtyawal    = $this->input->post('nquantityawal[]', TRUE);
        $n_qtyawal    = str_replace(',', '', $n_qtyawal);
        $n_qtyproduct = $this->input->post('nquantity[]', TRUE);
        $n_qtyproduct = str_replace(',', '', $n_qtyproduct);
        $e_desc       = $this->input->post('edesc[]', TRUE);
        $bagian       = $this->input->post('bagian[]', TRUE);
        $id_reject    = $this->input->post('id_reject[]', TRUE);
        $detail_reject = $this->input->post('detail_reject[]', TRUE);
        $idreference = $this->input->post('idreference[]', TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $ibonk);
        $this->mmaster->insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $eremark);

        $no = 0;
        foreach ($i_product as $iproduct) {
            if ($n_qtyproduct[$no] > 0) {
                $iproduct    = $iproduct;
                $imarker      = $id_marker[$no];
                $icolor      = $i_color[$no];
                $nqtyawal    = null; //$n_qtyawal[$no];
                $nqtyproduct = $n_qtyproduct[$no];
                $edesc       = null; //$e_desc[$no];
                // $edesc       = null;
                $e_bagian    = $bagian[$no];
                $reject      = $id_reject[$no];
                $det_reject  = $detail_reject[$no];
                $id_reff  = null; //$idreference[$no];

                $this->mmaster->insertdetail($id, $iproduct, $imarker, $icolor, $nqtyproduct, $edesc, $e_bagian, $reject, $det_reject, $id_reff, $nqtyawal);
            }
            $no++;
        }

        $id_product_base = $this->input->post("id_product[]");
        $i = 0;
        if (!empty($id_product_base) && is_array($id_product_base)) {
            foreach ($id_product_base as $id_product) {
                $id_material = $this->input->post("id_material[]")[$i];
                $v_gelar = $this->input->post("v_gelar[]")[$i];
                $v_set = $this->input->post("v_set[]")[$i];
                $n_quantity_bagus = str_replace(",", "", $this->input->post("n_quantity_bagus[]")[$i]);
                $n_quantity_rusak = str_replace(",", "", $this->input->post("n_quantity_rusak[]")[$i]);
                $this->mmaster->insert_item_detail($id, $id_product, $id_material, $n_quantity_rusak, $n_quantity_bagus, $v_gelar, $v_set);
                $i++;
            }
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
                'kode'   => $ibonk,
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

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $ibagian        = $this->uri->segment('7');
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'number'        => "SJ-" . date('ym') . "-000001",
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'data'          => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'        => $this->mmaster->cek_datadetail($id, $idcompany, $ibagian)->result(),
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

        $id          = $this->input->post('id', TRUE);
        $ibagian     = $this->input->post('ibagian', TRUE);
        $ibonk       = $this->input->post('ibonk', TRUE);
        $dbonk       = $this->input->post('dbonk', TRUE);
        if ($dbonk) {
            $tmp   = explode('-', $dbonk);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datebonk  = $year . '-' . $month . '-' . $day;
        }

        $itujuan      = $this->input->post('itujuan', TRUE);
        $eremark      = $this->input->post('eremark', TRUE);
        $jml          = $this->input->post('jml', TRUE);

        $i_product    = $this->input->post('idproduct[]', TRUE);
        $id_marker    = $this->input->post('idmarker[]', TRUE);
        $i_color      = $this->input->post('idcolorproduct[]', TRUE);
        $n_qtyawal    = $this->input->post('nquantityawal[]', TRUE);
        $n_qtyawal    = str_replace(',', '', $n_qtyawal);
        $n_qtyproduct = $this->input->post('nquantity[]', TRUE);
        $n_qtyproduct = str_replace(',', '', $n_qtyproduct);
        $e_desc       = $this->input->post('edesc[]', TRUE);
        $bagian       = $this->input->post('bagian[]', TRUE);
        $id_reject    = $this->input->post('id_reject[]', TRUE);
        $detail_reject = $this->input->post('detail_reject[]', TRUE);
        $idreference = $this->input->post('idreference[]', TRUE);

        $this->db->trans_begin();
        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $ibonk);
        $this->mmaster->updateheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $eremark);
        $this->mmaster->deletedetail($id);

        $no = 0;
        foreach ($i_product as $iproduct) {
            if ($n_qtyproduct[$no] > 0) {
                $iproduct    = $iproduct;
                $imarker      = $id_marker[$no];
                $icolor      = $i_color[$no];
                $nqtyawal    = null; //$n_qtyawal[$no];
                $nqtyproduct = $n_qtyproduct[$no];
                $edesc       = null; //$e_desc[$no];
                $e_bagian    = $bagian[$no];
                $reject      = $id_reject[$no];
                $det_reject  = $detail_reject[$no];
                $id_reff  = null; //$idreference[$no];

                $this->mmaster->insertdetail($id, $iproduct, $imarker, $icolor, $nqtyproduct, $edesc, $e_bagian, $reject, $det_reject, $id_reff, $nqtyawal);
            }
            $no++;
        }

        $id_product_base = $this->input->post("id_product[]");        
        if (@$id_product_base != null) {
            $i = 0;
            foreach (@$id_product_base as $id_product) {
                $id_material = $this->input->post("id_material[]")[$i];
                $v_gelar = $this->input->post("v_gelar[]")[$i];
                $v_set = $this->input->post("v_set[]")[$i];
                $n_quantity_bagus = str_replace(",", "", $this->input->post("n_quantity_bagus[]")[$i]);
                $n_quantity_rusak = str_replace(",", "", $this->input->post("n_quantity_rusak[]")[$i]);
                $this->mmaster->insert_item_detail($id, $id_product, $id_material, $n_quantity_rusak, $n_quantity_bagus, $v_gelar, $v_set);
                $i++;
            }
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
                'kode'   => $ibonk,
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

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $ibagian        = $this->uri->segment('7');
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'data'          => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'        => $this->mmaster->cek_datadetail($id, $idcompany, $ibagian)->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $ibagian        = $this->uri->segment('7');
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'bagian'        => $this->mmaster->bagian()->result(),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'data'          => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'        => $this->mmaster->cek_datadetail($id, $idcompany, $ibagian)->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformapprove', $data);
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

        $_data = $this->mmaster->cek_data_print($id, $id_company)->row();
        $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);

        $data = [
            'folder' => $this->global['folder'],
            'title' => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'id' => $id,
            'bagian' => $this->mmaster->bagian()->result(),
            'tujuan' => $this->mmaster->tujuan($this->i_menu, $id_company)->result(),
            'data' => $_data,
            'datadetail' => $this->mmaster->cek_datadetail_print($id, $id_company)->result(),
            'company' => $this->mmaster->session_company()->row(),
            // 'no_urut'   => $no_urut
            'is_retur' => 'retur'
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function generate_nomor_urut_cetak($i_document = null, $i_bagian = null)
    {
        $array = explode('-', $i_document);
        $_urutan = $array[2];

        $_ym = $array[1];
        $ym = str_split($_ym, 2);
        $y = $ym[0];
        $m = $ym[1];

        $kode_lokasi = null;
        $query = $this->mmaster->get_kode_lokasi_bagian($i_bagian);

        if ($query->row() != null) {
            $kode_lokasi = $query->row()->e_kode_lokasi;
        }

        $bulan = angkaRomawi($m);

        return "$_urutan-$kode_lokasi-$bulan-$y";
        // return $text;
    }

    public function get_stok()
    {
        header("Content-Type: application/json", true);

        $id_company = $this->session->userdata('id_company');
        $ibagian = $this->input->post('ibagian');
        $id_product = $this->input->post('id_product_base');
        $tanggal = $this->input->post('tanggal');

        $query_bagian = $this->mmaster->get_bagian_by_ibagian($ibagian, $id_company);
        $id_bagian = $query_bagian->row()->id;

        $query_stok = $this->mmaster->getstok($id_product, $id_bagian, $tanggal);

        $data = $query_stok->row();

        echo json_encode($data);
    }
}
/* End of file Cform.php */