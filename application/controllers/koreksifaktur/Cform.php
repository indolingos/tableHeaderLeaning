<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2040230';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_departement = $this->session->i_departement;
        $this->id_company    = $this->session->id_company;
        $this->i_level       = $this->session->i_level;
        $this->username      = $this->session->username;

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

        $iop = $this->uri->segment('4');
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
        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto);
    }

    public function referensi()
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

        $iop = $this->uri->segment('4');
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    // function awalnext(){

    //     echo $this->mmaster->awalnext();
    // }

    function get_referensi_faktur()
    {
        $id_company = $this->session->userdata('id_company');

        echo $this->mmaster->get_referensi_faktur($id_company);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    function getipayment()
    {
        header("Content-Type: application/json", true);
        $isupplier = $this->input->post('isupplier');
        $this->db->select("a.i_jenis_pembelian, case a.i_jenis_pembelian when '0' then 'Cash' when '1' then 'Kredit' end as epayment
                    from duta_prod.tr_supplier a
                    where i_supplier='$isupplier'");
        $data = $this->db->get();
        echo json_encode($data->result_array());
    }

    public function proses()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $isupplier      = $this->input->post('isupplier', TRUE);
        $iop            = $this->input->post('id', TRUE);
        $ibtb           = $this->input->post('ibtb', TRUE);
        $isj            = $this->input->post('isj', TRUE);
        //var_dump($iop);
        //var_dump($ibtb);
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'datasup'    => $this->mmaster->cek_sup($isupplier)->row(),
            'data'       => $this->mmaster->get_btbitem($isupplier)->row(),
            'data1'      => $this->mmaster->get_item2($isupplier, $iop, $ibtb)->result(),
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => $this->mmaster->runningnumber(date('ym')),
        );
        $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    /*---------- Proses List Jadi Input  ----------*/
    public function proses2()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $arr_customer = array();
        $arr_sj = array();

        if ($this->input->post('jml', true) > 0) {
            for ($i = 1; $i <= $this->input->post('jml', true); $i++) {
                $check = $this->input->post('chk' . $i, true);
                $id    = $this->input->post('id' . $i, true);
                $id_customer   = $this->input->post('id_customer' . $i, true);

                if ($check == 'on') {
                    array_push($arr_customer, $id_customer);
                    array_push($arr_sj, $id);
                }
            }
        }
        $arr_customer = array_unique($arr_customer);
        $arr_sj = array_unique($arr_sj);
        $id_sj =  "'" . implode("', '", $arr_sj) . "'"; //implode(",", $arr_sj);
        // $idbtb = implode(",", ."'".$idbtb."'");
        $id_customer = implode(",", $arr_customer);
        if (count($arr_customer) == 1) {
            $head = $this->mmaster->get_customer($id_sj, $id_customer)->row();
            $data = array(
                'folder'     => $this->global['folder'],
                'title'      => "Tambah " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'head'       => $this->mmaster->get_customer($id_sj, $id_customer)->row(),
                'detail'     => $this->mmaster->get_item2($id_sj)->result(),
                'dfrom'      => $this->input->post('dfrom', true),
                'dto'        => $this->input->post('dto', true),
                'bagian'     => $this->mmaster->bagian()->result(),
                'number'     => "FP-" . date('ym') . "-123456",
            );
            $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vforminput', $data);
        } else {
            $data = array(
                'sukses' => false,
                'kode' => "Customer Tidak Boleh Beda"
            );
            $this->load->view('pesan2', $data);
        }
    }

    /*----------  CEK KODE SUDAH ADA / BELUM  ----------*/
    public function cekkode()
    {
        if ($this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE))->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    /*----------  SIMPAN DATA  ----------*/
    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);

        $id_customer     = $this->input->post('id_customer', TRUE);
        $e_customer_name = $this->input->post('e_customer_name', TRUE);
        $f_pkp           = $this->input->post('f_pkp', TRUE);
        $n_customer_toplength     = $this->input->post('n_customer_toplength', TRUE);
        $ipajak      = $this->input->post('ipajak', TRUE);
        $dpajak      = $this->input->post('dpajak', TRUE);
        if ($dpajak != '') {
            $dpajak  = date('Y-m-d', strtotime($dpajak));
        } else {
            $dpajak = null;
        }

        $dreceivefaktur      = $this->input->post('dreceivefaktur', TRUE);
        if ($dreceivefaktur != '') {
            $dreceivefaktur  = date('Y-m-d', strtotime($dreceivefaktur));
        } else {
            $dreceivefaktur = null;
        }

        $djatuhtempo      = $this->input->post('djatuhtempo', TRUE);
        if ($djatuhtempo != '') {
            $djatuhtempo  = date('Y-m-d', strtotime($djatuhtempo));
        }

        $eremark        = $this->input->post('eremark', TRUE);
        $vkotor         = str_replace(",", "", $this->input->post('nkotor', TRUE));
        $vdiskon        = str_replace(",", "", $this->input->post('ndiskontotal', TRUE));
        $vdpp           = str_replace(",", "", $this->input->post('vdpp', TRUE));
        $vppn           = str_replace(",", "", $this->input->post('vppn', TRUE));
        $vbersih        = str_replace(",", "", $this->input->post('nbersih', TRUE));
        $jml            = $this->input->post('jml', TRUE);

        if ($idocument != '' && $ddocument != '' && $ibagian != '' && $id_customer != '' && $jml > 0) {
            $cekkode = $this->mmaster->cek_kode($idocument, $ibagian);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $idocument,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id, $idocument, $ddocument, $ibagian, $id_customer, $e_customer_name, $f_pkp, $n_customer_toplength, $dreceivefaktur, $ipajak, $dpajak, $djatuhtempo, $eremark, $vkotor, $vdiskon, $vdpp, $vppn, $vbersih);
                for ($i = 1; $i <= $jml; $i++) {
                    $id_document  = $this->input->post('id_referensi_item' . $i, TRUE);
                    $id_product   = $this->input->post('id_product' . $i, TRUE);
                    $e_product    = $this->input->post('e_product' . $i, TRUE);
                    $nquantity    = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                    $vprice       = str_replace(",", "", $this->input->post('vharga' . $i, TRUE));
                    $ndiskon1     = str_replace(",", "", $this->input->post('ndisc1' . $i, TRUE));
                    $ndiskon2     = str_replace(",", "", $this->input->post('ndisc2' . $i, TRUE));
                    $ndiskon3     = str_replace(",", "", $this->input->post('ndisc3' . $i, TRUE));
                    $vdiskon1     = str_replace(",", "", $this->input->post('vdisc1' . $i, TRUE));
                    $vdiskon2     = str_replace(",", "", $this->input->post('vdisc2' . $i, TRUE));
                    $vdiskon3     = str_replace(",", "", $this->input->post('vdisc3' . $i, TRUE));
                    $vdiskonplus  = str_replace(",", "", $this->input->post('vdiscount' . $i, TRUE));
                    $vtotal       = str_replace(",", "", $this->input->post('vtotal' . $i, TRUE));
                    $vtotaldiskon = str_replace(",", "", $this->input->post('vtotaldiskon' . $i, TRUE));
                    $eremark      = str_replace("'", "", $this->input->post('eremark' . $i, TRUE));
                    //if ($nquantity > 0 && ($idproduct!=null || $idproduct!='')) {
                    $this->mmaster->insertdetail($id, $id_document, $id_product, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark);
                    //}
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $idocument,
                        'id'     => $id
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
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $idocument,
                'id'     => null
            );
        }
        echo json_encode($data);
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

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian()->result(),
            'head'       => $this->mmaster->get_head_edit($id)->row(),
            'detail'     => $this->mmaster->get_item_edit($id)->result(),
            'number'     => "FP-" . date('ym') . "-123456",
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

        // CHECK NOTA
        $checkNota = $this->mmaster->checkNota($id);

        if ($checkNota->num_rows() > 0) {
            $nota = $checkNota->row()->i_alokasi;

            echo json_encode([
                'sukses' => 'gagal',
                'kode'   => "Nota Sudah Digunakan $nota",
                'id'     => null
            ]);
            return;
        }

        $idocumentold   = $this->input->post('idocumentold', TRUE);
        $ibagianold     = $this->input->post('ibagianold', TRUE);

        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);

        $id_customer    = $this->input->post('id_customer', TRUE);
        $e_customer_name  = $this->input->post('e_customer_name', TRUE);
        $f_pkp            = $this->input->post('f_pkp', TRUE);
        $n_customer_toplength     = $this->input->post('n_customer_toplength', TRUE);
        $ipajak      = $this->input->post('ipajak', TRUE);
        $dpajak      = $this->input->post('dpajak', TRUE);
        if ($dpajak != '') {
            $dpajak  = date('Y-m-d', strtotime($dpajak));
        } else {
            $dpajak = null;
        }

        $dreceivefaktur      = $this->input->post('dreceivefaktur', TRUE);
        if ($dreceivefaktur != '') {
            $dreceivefaktur  = date('Y-m-d', strtotime($dreceivefaktur));
        } else {
            $dreceivefaktur = null;
        }

        $djatuhtempo      = $this->input->post('djatuhtempo', TRUE);
        if ($djatuhtempo != '') {
            $djatuhtempo  = date('Y-m-d', strtotime($djatuhtempo));
        }

        $eremark        = $this->input->post('eremark', TRUE);
        $vkotor         = str_replace(",", "", $this->input->post('nkotor', TRUE));
        $vdiskon        = str_replace(",", "", $this->input->post('ndiskontotal', TRUE));
        $vdpp           = str_replace(",", "", $this->input->post('vdpp', TRUE));
        $vppn           = str_replace(",", "", $this->input->post('vppn', TRUE));
        $vbersih        = str_replace(",", "", $this->input->post('nbersih', TRUE));
        $jml            = $this->input->post('jml', TRUE);

        $e_koreksi_alasan = $this->input->post('e_koreksi_alasan');

        // initialisasi semua item SJ
        $all_referensi_sj_old = $this->mmaster->get_all_referensi_sj($id, $asArray = true);
        // var_dump($all_referensi_item_old); die();


        // var_dump($id, $idocument, $ddocument, $ibagian, $id_customer, $jml);
        // die();
        if ($id != '' && $idocument != '' && $ddocument != '' && $ibagian != '' && $id_customer != '' && $jml > 0 && $e_koreksi_alasan != '') {
            $cekkode = $this->mmaster->cek_kode_edit($idocument, $ibagian, $idocumentold, $ibagianold);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $idocument,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();

                if (($ipajak != null and strpos($ipajak, '010') !== false)) {
                    $faktur_pengganti = str_replace('010', '011', $ipajak);
                    $ipajak = $faktur_pengganti;
                }

                $this->mmaster->updateheader_koreksi(
                    $id,
                    $idocument,
                    $ddocument,
                    $ibagian,
                    $id_customer,
                    $e_customer_name,
                    $f_pkp,
                    $n_customer_toplength,
                    $dreceivefaktur,
                    $ipajak,
                    $dpajak,
                    $djatuhtempo,
                    $eremark,
                    $vkotor,
                    $vdiskon,
                    $vdpp,
                    $vppn,
                    $vbersih,
                    $e_koreksi_alasan
                );

                // delete item
                // $this->mmaster->delete($id);

                // insert item baru
                for ($i = 0; $i <= $jml; $i++) {
                    // antisipasi jika baris kosong
                    $id_document  = $this->input->post('id_document_refferensi' . $i, TRUE);
                    if ($id_document == null or $id_document == '') {
                        continue;
                    }

                    // jika ada pada referensi old, maka hapus dari var
                    $key = array_search($id_document, $all_referensi_sj_old);
                    if ($key !== false) {
                        unset($all_referensi_sj_old[$key]);
                    }

                    $id_product   = $this->input->post('id_product' . $i, TRUE);
                    $e_product    = $this->input->post('e_product' . $i, TRUE);
                    $nquantity    = (float) str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                    $vprice       = (float) str_replace(",", "", $this->input->post('vharga' . $i, TRUE));
                    $ndiskon1     = (float) str_replace(",", "", $this->input->post('ndisc1' . $i, TRUE));
                    $ndiskon2     = (float) str_replace(",", "", $this->input->post('ndisc2' . $i, TRUE));
                    $ndiskon3     = (float) str_replace(",", "", $this->input->post('ndisc3' . $i, TRUE));
                    $vdiskon1     = (float) str_replace(",", "", $this->input->post('vdisc1' . $i, TRUE));
                    $vdiskon2     = (float) str_replace(",", "", $this->input->post('vdisc2' . $i, TRUE));
                    $vdiskon3     = (float) str_replace(",", "", $this->input->post('vdisc3' . $i, TRUE));
                    $vdiskonplus  = (float) str_replace(",", "", $this->input->post('vdiscount' . $i, TRUE));
                    $vtotal       = (float) str_replace(",", "", $this->input->post('vtotal' . $i, TRUE));
                    $vtotaldiskon = (float) str_replace(",", "", $this->input->post('vtotaldiskon' . $i, TRUE));
                    $eremark      = str_replace("'", "", $this->input->post('eremark' . $i, TRUE));
                    //if ($nquantity > 0 && ($idproduct!=null || $idproduct!='')) {
                    // $this->mmaster->insertdetail($id, $id_document, $id_product,$nquantity,$vprice,$ndiskon1,$ndiskon2,$ndiskon3,$vdiskon1,$vdiskon2,$vdiskon3,$vdiskonplus,$vtotaldiskon,$vtotal,$eremark);
                    $this->mmaster->updatedetail(
                        $id,
                        $id_document,
                        $id_product,
                        $nquantity,
                        $vprice,
                        $ndiskon1,
                        $ndiskon2,
                        $ndiskon3,
                        $vdiskon1,
                        $vdiskon2,
                        $vdiskon3,
                        $vdiskonplus,
                        $vtotaldiskon,
                        $vtotal,
                        $eremark
                    );
                    //}
                }

                // update item nota jika tidak ada update
                foreach ($all_referensi_sj_old as $id_sj_item) {
                    $this->mmaster->update_nota_penjualan_item($id, $id_sj_item);
                }


                // update success then update SJ and update SPB
                $all_referensi_spb_old = [];
                $all_referensi_stb_old = [];
                // update SJ yg tidak di update atau tersisa di all_referensi_item_old
                foreach ($all_referensi_sj_old as $id_sj_item) {
                    $query = $this->mmaster->get_item_sj($id_sj_item);
                    $item_sj = $query->row();

                    if ($item_sj->f_jasa == 't') {
                        $all_referensi_stb_old[] = [
                            'id' => $item_sj->id_document,
                            'id_product' => $item_sj->id_product
                        ];
                    } else {
                        $all_referensi_spb_old[] = [
                            'id' => $item_sj->id_document_reff,
                            'id_product' => $item_sj->id_product
                        ];
                    }

                    $this->mmaster->update_sj_item($id_sj_item);
                }

                // update juga SPB item berdasarkan item SJ yg diupdate
                foreach ($all_referensi_spb_old as $spb) {
                    $id_spb = $spb['id'];
                    $id_product = $spb['id_product'];
                    $this->mmaster->update_spb_item($id_spb, $id_product);
                }

                // update juga STB item berdasarkan item SJ yg diupdate
                foreach ($all_referensi_stb_old as $stb) {
                    $id_stb_sj = $stb['id'];
                    $id_product = $stb['id_product'];
                    $this->mmaster->update_stb_masuk_item($id_stb_sj, $id_product);
                    $this->mmaster->update_stb_keluar_item($id_stb_sj, $id_product);
                }

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => $idocument,
                        'id'     => $id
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
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $idocument,
                'id'     => null
            );
        }
        echo json_encode($data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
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
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function changestatus_koreksi()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }

        if (is_array($id)) {
            foreach ($id as $_id) {
                $checkNota = $this->mmaster->checkNota($_id);
                if ($checkNota->num_rows() > 0) {
                    $nota = $checkNota->row()->i_alokasi;

                    echo json_encode([
                        'status' => false,
                        'message' => "Nota Sudah Digunakan $nota"
                    ]);
                    return;
                }
            }
        } else {
            $checkNota = $this->mmaster->checkNota($id);
            if ($checkNota->num_rows() > 0) {
                $nota = $checkNota->row()->i_alokasi;

                echo json_encode([
                    'status' => false,
                    'message'   => "Nota Sudah Digunakan $nota"
                ]);
                return;
            }
        }

        $this->db->trans_begin();
        $this->mmaster->changestatus_koreksi($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => "Terjadi Kesalahan"
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status Koreksi ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' Id : ' . json_encode($id));
            echo json_encode([
                'status' => true,
                'message' => "Dokumen dapat diakses untuk dikoreksi"
            ]);
        }
    }

    public function approve_edit()
    {
        $id = $this->input->post('id', true);

        $this->db->trans_begin();
        $this->mmaster->approve_edit($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status Koreksi ' . $this->global['folder'] . ' Menjadi : Approve, Id : ' . json_encode($id));
            echo json_encode(true);
        }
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

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'head'       => $this->mmaster->get_head_edit($id)->row(),
            'detail'     => $this->mmaster->get_item_edit($id)->result(),
            'number'     => "FP-" . date('ym') . "-123456",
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

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'head'       => $this->mmaster->get_head_edit($id)->row(),
            'detail'     => $this->mmaster->get_item_edit($id)->result(),
            'number'     => "FP-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    /*----------  CETAK NOTA  ----------*/
    /*
    * Jika type = 'y' maka cetak yang harga;
    * Jika type = 't' maka cetak yang non harga;
    */

    public function cetak()
    {
        $id         = $this->uri->segment(4);
        $type       = $this->uri->segment(5);
        $id_customer = $this->uri->segment(6);
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'id'            => $id,
            'data'          => $this->mmaster->baca_header($id, $id_customer),
            'datadetail'    => $this->mmaster->baca_detail_cetak_grouped($id),
        );

        if ($type == 'y') {
            $this->Logger->write('Cetak ' . $this->global['title'] . ' + Harga, ID : ' . $id);
            // layout per item
            // $this->load->view($this->global['folder'] . '/vformprint', $data);

            // layout item grouped
            $this->load->view($this->global['folder'] . '/vformprint2', $data);
        } /* else {
            $this->Logger->write('Cetak ' . $this->global['title'] . ' Non Harga, ID : ' . $id);
            $this->load->view($this->global['folder'] . '/vformprintnonharga', $data);
        } */
    }

    /*----------  GET PPN  ----------*/

    public function get_ppn()
    {
        $ppn = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $ppn = $this->mmaster->get_ppn(formatYmd($this->input->post('tgl', TRUE)));
        }
        echo json_encode($ppn);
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

    public function product()
    {
        $filter = [];
        $q = $this->input->get('q');
        $id_customer = $this->input->get('id_customer');

        $data = $this->mmaster->product($id_customer, $q);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_product_base . ' - ' . $row->e_product_basename,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak Ada Data Barang',
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL BARANG  ----------*/

    public function getproduct()
    {
        $id_product = $this->input->post('idproduct');
        $d_document = $this->input->post('ddocument');
        $id_customer = $this->input->post('idcustomer');

        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->getproduct($id_product, $d_document, $id_customer)->result_array());
    }
}
/* End of file Cform.php */