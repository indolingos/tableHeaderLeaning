<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2090302';

    public $I_TYPE_PENGADAAN = '09';
    public $I_TYPE_JAHIT = '10';
    public $I_TYPE_GUDANG_JASA = '36';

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
            'dfrom'     => $dfrom,
            'dto'       => $dto,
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

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $idcompany = $this->session->userdata('id_company');

        $is_rfid = $this->mmaster->is_rfid($idcompany);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "SJ-" . date('ym') . "-0001",
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('itujuan', TRUE), $this->input->post('id', TRUE));
            $tgl = $this->input->post('tgl');
            $ibagian = $this->input->post('ibagian');
            $itujuan = $this->input->post('itujuan');
            // $number = $this->mmaster->generate_nomor_dokumen($tgl, $ibagian, $itujuan);
            $number = $this->mmaster->running_number($tgl, $ibagian, $itujuan);
        }
        echo json_encode($number);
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

    public function cekkodeedit()
    {
        $data = $this->mmaster->cek_kodeedit($this->input->post('kode', TRUE), $this->input->post('kodeold', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  CARI BARANG  ----------*/

    public function product()
    {
        $filter = [];
        if ($this->input->get('q') != '') {

            $q = $this->input->get('q');
            $ibagian = $this->input->get('ibagian');

            $tujuan = explode('|', $this->input->get('itujuan'));
            $ibagian_tujuan = $tujuan[1];
            $id_company_tujuan = $tujuan[0];

            // var_dump($ibagian_tujuan, $id_company_tujuan); die();

            $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')), $this->input->get('ibagian'));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id'   => $row->id . '-' . $row->id_color,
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

    /*----------  GET DETAIL BARANG  ----------*/

    public function detailproduct()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'detail' => $this->mmaster->detailmaterial($this->input->post('id', TRUE), $this->input->post('ibagian', TRUE), $this->input->post('f_plus_packing', TRUE))->result_array()
        );
        echo json_encode($query);
    }

    public function getstok()
    {
        header("Content-Type: application/json", true);
        $produk = explode('-', $this->input->post('idproduct'));
        $ibagian = $this->input->post('ibagian');
        $data = '';
        if ($produk[0] != '') {
            $data = $this->mmaster->getstok($produk[0], $ibagian)->row();
        }

        echo json_encode($data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian     = $this->input->post('ibagian', TRUE);
        $itujuan      = $this->input->post('itujuan', TRUE);

        /** regenerate nomor dokumen */
        // $ibonk       = $this->input->post('ibonk', TRUE);
        $dbonk       = $this->input->post('dbonk', TRUE);

        // $ibonk = $this->mmaster->generate_nomor_dokumen($dbonk, $ibagian, $itujuan);
        $ibonk = $this->mmaster->running_number($dbonk, $ibagian, $itujuan);

        if ($dbonk) {
            $tmp   = explode('-', $dbonk);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $yearmonth = $year . $month;
            $datebonk  = $year . '-' . $month . '-' . $day;
        }

        $ijenis       = $this->input->post('ijenis', TRUE);
        $f_plus_packing     = $this->input->post('f_plus_packing', TRUE);
        $eremarkh     = $this->input->post('eremarkh', TRUE);
        $jml          = $this->input->post('jml', TRUE);

        $id_type_makloon = $this->input->post('id_type_makloon');

        if ($ibonk != '' && $datebonk != '' && $ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $f_plus_packing, $eremarkh, $id_type_makloon);

            $is_stok_valid = true;

            for ($x = 1; $x <= $jml; $x++) {
                $idproduct = $this->input->post('idproduct' . $x, TRUE);

                if ($idproduct != "" || $idproduct != NULL) {
                    $product = explode('-', $idproduct);
                    $produk = $product[0];
                    $color = $product[1];
                    $nquantitywip = str_replace(",", ".", $this->input->post('nquantity' . $x, TRUE));
                    $i_periode = $this->input->post('periode' . $x) . '-01';
                    $detailproduk = $this->mmaster->detailproduct($produk, $color)->result();
                    $edesc     = $this->input->post("eremark" . $x, TRUE);

                    /** check stok */
                    $is_stok_valid = $this->mmaster->is_stok_valid($produk, $nquantitywip, $ibagian);
                    if (!$is_stok_valid) {
                        break;
                    }

                    $i_kode_jasa = $this->input->post('i_kode_jasa' . $x, TRUE);

                    foreach ($detailproduk as $rowdetail) {
                        $this->mmaster->insertdetail($id, $rowdetail->id_product_wip, $color, $nquantitywip, $nquantitywip, $edesc, $i_periode, $i_kode_jasa);
                    }
                }
            }
            //die();
            if ($this->db->trans_status() === FALSE || !$is_stok_valid) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'kode' => '',
                    'id' => '',
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $ibonk,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode' => '',
                'id' => ''
            );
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

        $idcompany  = $this->session->userdata('id_company');

        $is_rfid = $this->mmaster->is_rfid($idcompany);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
            // 'number'        => "SJ-".date('ym')."-123456",
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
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
        $ibonk        = $this->input->post('ibonk', TRUE);
        $ibonkold     = $this->input->post('ibonkold', TRUE);
        $dbonk        = $this->input->post('dbonk', TRUE);
        if ($dbonk) {
            $tmp   = explode('-', $dbonk);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $datebonk  = $year . '-' . $month . '-' . $day;
        }
        $ibagian      = $this->input->post('ibagian', TRUE);
        $itujuan      = $this->input->post('itujuan', TRUE);
        $ijenis       = $this->input->post('ijenis', TRUE);
        $f_plus_packing     = $this->input->post('f_plus_packing', TRUE);
        $eremarkh     = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);

        // var_dump($id_company, $ibagian, $ippap, $dppap, $partner, $drppap, $jumlah,$remark);
        // die();

        /* var_dump($ibonk, $datebonk, $ibagian, $jml);
        die; */
        if ($ibonk != '' && $datebonk != '' && $ibagian != '' && $jml > 0) {
            $cekdata     = $this->mmaster->cek_kode($ibonkold, $ibagian);
            if ($cekdata->num_rows() == 0) {
                $data = array(
                    'sukses' => false,
                    'kode'   => 'Ada',
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                $this->mmaster->updateheader($id, $ibonk, $datebonk, $ibagian, $itujuan, $ijenis, $f_plus_packing, $eremarkh);
                $this->mmaster->deletedetail($id);

                $is_stok_valid = true;

                for ($x = 1; $x <= $jml; $x++) {
                    $idproduct = $this->input->post('idproduct' . $x, TRUE);

                    if ($idproduct != "" || $idproduct != NULL) {
                        $product = explode('-', $idproduct);
                        $produk = $product[0];
                        $color = $product[1];
                        $nquantitywip = str_replace(",", ".", $this->input->post('nquantity' . $x, TRUE));
                        $i_periode = $this->input->post('periode' . $x) . '-01';
                        $detailproduk = $this->mmaster->detailproduct($produk, $color)->result();
                        $edesc = $this->input->post("eremark" . $x, TRUE);

                        /** check stok */
                        /* $is_stok_valid = $this->mmaster->is_stok_valid($produk, $nquantitywip);
                        if (!$is_stok_valid) {
                            break;
                        } */

                        $i_kode_jasa = $this->input->post('i_kode_jasa' . $x, TRUE);

                        foreach ($detailproduk as $rowdetail) {
                            $this->mmaster->insertdetail($id, $rowdetail->id_product_wip, $color, $nquantitywip, $nquantitywip, $edesc, $i_periode, $i_kode_jasa);
                        }
                    }
                }
                if ($this->db->trans_status() === FALSE || !$is_stok_valid) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => 'Gagal',
                        'id'     => null
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $ibonk,
                        'id'     => $id
                    );
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => 'Data Header tidak lengkap',
                'id'     => null
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level && $this->i_level != 1) {
                echo json_encode([
                    'status' => 'level',
                    'message' => 'Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!'
                ]);
                return;
            }

            $ceksaldo = $this->mmaster->cekStokProductMaterial($id);

            if ($ceksaldo !== true) {
                echo json_encode([
                    'status' => 'saldo',
                    'message' => 'Kuantitas Produk Atau Material ' . $ceksaldo . ' Melebihi Saldo Akhir'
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

    public function insertProses($id)
    {
        $keluarpengadaanitem = $this->mmaster->getpengadaanitembyidkeluar($id)->result();
        $maxId = $this->mmaster->getmaxidtrproses()->row();
        $data = array();
        foreach ($keluarpengadaanitem as $row) {
            for ($i = 0; $i < $row->n_quantity_product_wip; $i++) {
                array_push($data, [
                    'id' => ++$maxId->id,
                    'id_product_base' => $row->id_product_base,
                    'id_product_wip' => $row->id_product_wip,
                    'id_keluar_pengadaan' => $row->id_keluar_pengadaan
                ]);
            }
        }
        $this->db->trans_begin();
        $this->mmaster->inserttrproses($data);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Insert proses keluar pengadaan,id keluar pengadaan: ' . $id);
            return true;
        }
    }

    /*----------  MEMBUKA MENU Approve  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Approve " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
            'number'        => "SJ-" . date('ym') . "-1234",
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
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

        $idcompany  = $this->session->userdata('id_company');

        $is_rfid = $this->mmaster->is_rfid($idcompany);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4), $this->uri->segment(7))->result(),
            'number'        => "SJ-" . date('ym') . "-1234",
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
            'doc'           => $this->mmaster->doc($this->i_menu)->row()->doc_qe,
            'is_rfid' => $is_rfid
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function cetak()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id = decrypt_url($this->uri->segment(4));
        $data = array(
            'id' => $id,
            'title' => "STB Pengadaan",
            'data' => $this->mmaster->get_print($id),
        );

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function cetak2()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id = decrypt_url($this->uri->segment(4));
        $data = array(
            'id' => $id,
            'title' => "STB Pengadaan",
            'data_product' => $this->mmaster->get_print_product($id),
            'data_barcode' => $this->mmaster->get_print_barcode($id),
        );

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprintbarcode', $data);
    }

    public function cetak3()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id = decrypt_url($this->uri->segment(4));
        $data = array(
            'id' => $id,
            'title' => "STB Pengadaan",
            'data_product' => $this->mmaster->get_print_product($id),
            'data_barcode' => $this->mmaster->get_print_barcode($id),
        );

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprintqrcode', $data);
    }

    public function cetak4()
    {
        $id = str_replace('%20', ' ', $this->uri->segment(4));

        $event = $this->load->database('event', TRUE);
        $query = $event->query("
            select id, e_participant_name from tr_participant where e_participant_company = '$id' or idcabang::text = '$id'
        ");

        $data = array(
            'id' => $id,
            'title' => $id,
            'data_barcode' => $query,
        );

        $this->load->view($this->global['folder'] . '/vformprintevent', $data);
    }

    public function cetakevent()
    {

        $event = $this->load->database('event', TRUE);
        // $query = $event->query("
        //     select id, e_company, e_name, e_ruangan from tr_participant_new order by e_company, e_name asc
        // ");

        $query = $event->query("
            select id, e_company, e_name, e_ruangan from tr_participant_new  where d_entry::date = current_date order by e_company, e_name asc
        ");

        $data = array(
            'data_barcode' => $query,
        );

        $this->load->view($this->global['folder'] . '/vformprinteventnew', $data);
    }

    public function cetak_v2()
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

        $_data = $this->mmaster->dataedit_print($id)->row();
        // $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);
        $jenis = (strpos($_data->i_document, 'STB') !== false) ? 'STB' : 'SJ';

        $data = [
            'folder' => $this->global['folder'],
            'title' => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $dfrom,
            'dto' => $dto,
            'id' => $id,
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $_data,
            'datadetail' => $this->mmaster->dataeditdetail_print($id)->result(),
            'company' => $this->mmaster->session_company()->row(),
            // 'no_urut' => $no_urut,
            'jenis' => $jenis
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint_v3', $data);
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

    public function tujuan_by_bagian()
    {
        $filter = [];

        $q = $this->input->get('q');
        $ibagian = $this->input->get('ibagian');

        if ($ibagian != null) {
            $data = $this->mmaster->tujuan_by_bagian($ibagian, $q);
            foreach ($data->result() as $bagian) {
                $filter[] = array(
                    'id'    => "$bagian->id_company|$bagian->i_bagian",
                    'text'  => $bagian->e_bagian_name,
                    'name'  => $bagian->name,
                );
            }
        }

        echo json_encode($filter);
    }

    public function get_list_kode_jasa()
    {
        $filter = [];

        $q = $this->input->get('q');
        $itujuan = $this->input->get('itujuan');
        // $id_product = $this->input->get('id_product');

        if ($itujuan != null) {
            $array = explode('|', $itujuan);
            $id_company_tujuan = $array[0];
            $i_bagian_tujuan = $array[1];

            // $array = explode('-', $id_product);
            // $id_product = $array[0];

            $data = $this->mmaster->get_list_kode_jasa($id_company_tujuan, $i_bagian_tujuan, $id_product = null, $q);
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->i_kode_jasa,
                    'text'  => "$row->i_kode_jasa - $row->e_nama_jasa",
                );
            }
        }

        echo json_encode($filter);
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

    public function tujuan_by_jasa()
    {
        $filter = [];

        $q = $this->input->get('q');
        $ibagian = $this->input->get('ibagian');

        if ($ibagian != null) {
            $data = $this->mmaster->tujuan_by_jasa($ibagian, $q);
            foreach ($data->result() as $bagian) {
                $filter[] = array(
                    'id'    => "$bagian->id_company|$bagian->i_bagian",
                    'text'  => $bagian->e_bagian_name,
                    'name'  => $bagian->name,
                );
            }
        }

        echo json_encode($filter);
    }

    public function get_list_bagian_id_type_makloon()
    {
        $filter = [];
        $q = $this->input->get('q');
        $data = $this->mmaster->get_list_bagian_id_type_makloon($q);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->i_bagian,
                'text' => $row->e_bagian_name,
                'userdata' => $row
            );
        }
        echo json_encode($filter);
    }
}
/* End of file Cform.php */
