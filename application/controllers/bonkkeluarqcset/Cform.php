<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2090202';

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

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "STB-" . date('ym') . "-0001",
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            // $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE));
            // $number = $this->mmaster->generate_nomor_dokumen(
            //     $this->input->post('tgl', TRUE), 
            //     $this->input->post('ibagian', TRUE)
            // );

            $tgl = $this->input->post('tgl', TRUE);
            $i_bagian = $this->input->post('ibagian', TRUE);
            $number = $this->mmaster->running_number($tgl, $i_bagian);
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
            $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')));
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

    /*-------------- CARI REMARK ------------- */
    public function marker()
    {
        $filter = [];
        $data = $this->mmaster->marker(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('id_product_wip')));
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

    /*----------  GET DETAIL BARANG  ----------*/

    public function detailproduct()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'detail' => $this->mmaster->detailproduct($this->input->post('id', TRUE), $this->input->post('i_bagian', TRUE), $this->input->post('id_marker', TRUE))->result_array()
        );
        echo json_encode($query);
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
        $ijenis      = $this->input->post('ijenis', TRUE);
        $eremarkh     = $this->input->post('eremarkh', TRUE);
        $jml          = $this->input->post('jml', TRUE);

        if ($ibonk != '' && $datebonk != '' && $ibagian != '' && $jml > 0) {
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $eremarkh, $ijenis);

            for ($x = 1; $x <= $jml; $x++) {
                $idproduct = $this->input->post('idproduct' . $x, TRUE);
                $idmarker = $this->input->post('idmarker' . $x, TRUE);
                $nquantitywip = str_replace(",", ".", $this->input->post('nquantity' . $x, TRUE));
                $i  = 0;
                if ($idproduct != "" || $idproduct != NULL) {
                    foreach ($this->input->post("idproductwip[]", TRUE) as $idproductwip) {
                        if ($idproduct == $idproductwip) {
                            $idmaterial     = $this->input->post("idmaterial[]", TRUE)[$i];
                            //$nquantitymat   = str_replace(",",".",$this->input->post("nquantity[]", TRUE)[$i]);
                            $npenyusun      = str_replace(",", ".", $this->input->post("npenyusun[]", TRUE)[$i]);
                            $nqtysisa       = str_replace(",", ".", $this->input->post("nqtysisa[]", TRUE)[$i]);
                            $idpanel        = str_replace(",", ".", $this->input->post("idpanel[]", TRUE)[$i]);
                            $edesc          = $this->input->post("eremark[]", TRUE)[$i];
                            if ($nqtysisa > 0) {
                                $this->mmaster->insertdetail($id, $idproductwip, $idmarker, $idpanel, $nquantitywip, $npenyusun, $nqtysisa, $edesc);
                            }
                            //var_dump($id,$idproductwip,$idmaterial,$nquantitywip,$nquantitymat, $eremark);
                        }
                        $i++;
                    }
                }
            }

            //die();
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'status' => false,
                    'message' => 'Terjadi Kesalahan / Stok tidak valid!',
                    'data' => []
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'status' => true,
                    'message' => 'sukses',
                    'data' => array(
                        'id'     => $id,
                        'kode'    => $ibonk
                    )
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }

        $this->load->view('pesan3', $data);
    }

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idcompany  = $this->session->userdata('id_company');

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
            'number'        => "STB-" . date('ym') . "-1234",
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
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
        $ijenis      = $this->input->post('ijenis', TRUE);
        $eremarkh      = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);

        // var_dump($id_company, $ibagian, $ippap, $dppap, $partner, $drppap, $jumlah,$remark);
        // die();

        if ($ibonk != '' && $datebonk != '' && $ibagian != '' && $jml > 0) {
            $cekdata     = $this->mmaster->cek_kode($ibonkold, $ibagian);
            if ($cekdata->num_rows() == 0) {
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_begin();
                $this->mmaster->updateheader($id, $ibonk, $datebonk, $ibagian, $itujuan, $eremarkh, $ijenis);
                $this->mmaster->deletedetail($id);

                for ($x = 1; $x <= $jml; $x++) {
                    $idproduct = $this->input->post('idproduct' . $x, TRUE);
                    $idmarker = $this->input->post('idmarker' . $x, TRUE);
                    $nquantitywip = str_replace(",", ".", $this->input->post('nquantity' . $x, TRUE));
                    $i  = 0;
                    if ($idproduct != "" || $idproduct != NULL) {
                        foreach ($this->input->post("idproductwip[]", TRUE) as $idproductwip) {
                            if ($idproduct == $idproductwip) {
                                $idmaterial     = $this->input->post("idmaterial[]", TRUE)[$i];
                                //+$nquantitymat   = str_replace(",",".",$this->input->post("nquantity[]", TRUE)[$i]);
                                $npenyusun      = str_replace(",", ".", $this->input->post("npenyusun[]", TRUE)[$i]);
                                $nqtysisa       = str_replace(",", ".", $this->input->post("nqtysisa[]", TRUE)[$i]);
                                $idpanel        = str_replace(",", ".", $this->input->post("idpanel[]", TRUE)[$i]);
                                $edesc          = $this->input->post("eremark[]", TRUE)[$i];
                                if ($nqtysisa > 0) {
                                    $this->mmaster->insertdetail($id, $idproductwip, $idmarker, $idpanel, $nquantitywip, $npenyusun, $nqtysisa, $edesc);
                                }
                                //var_dump($id,$idproductwip,$idmaterial,$nquantitywip,$nquantitymat, $eremark);
                            }
                            $i++;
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
                        'kode'   => $ibonk,
                        'id'     => $id
                    );
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        } else {
            $data = array(
                'sukses' => false,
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
            if ($this->i_level != $awal->i_level) {
                echo json_encode('level');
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
            'number'        => "BBK-" . date('ym') . "-123456",
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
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
            'number'        => "BBK-" . date('ym') . "-123456",
            'tujuan'        => $this->mmaster->tujuan($this->i_menu, $idcompany)->result(),
            'jenisbarang'   => $this->mmaster->jeniskeluar()->result(),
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

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        $_data = $this->mmaster->dataedit($id)->row();
        $no_urut = $this->generate_nomor_urut_cetak($_data->i_keluar_qcset, $ibagian);

        $data = [            
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit_print($id)->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($id, $ibagian)->result(),
            'company' => $this->mmaster->session_company()->row(),
            'no_urut' => $no_urut,
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint3', $data);
    }

    public function generate_nomor_urut_cetak($i_document=null, $i_bagian=null)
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

    public function cetak_sheet()
    {
        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        // $_data = $this->mmaster->dataedit($id)->row();
        // $no_urut = $this->generate_nomor_urut_cetak($_data->i_keluar_qcset, $ibagian);

        $_result = [];
        $query = $this->mmaster->dataeditdetail($id, $ibagian);
        foreach ($query->result() as $row) {

            if (isset($_result[$row->id_product_wip])) {
                $_result[$row->id_product_wip]['detail'][] = $row;

                // hitung unik material
                $i_material_values = array_column($_result[$row->id_product_wip]['detail'], 'i_material');
                $unique_materials = array_unique($i_material_values);

                $_result[$row->id_product_wip]['header']['jumlah_jenis_material'] = count($unique_materials);
                continue;
            }

            $__header = [
                'i_product_wip' => $row->i_product_wip,
                'e_product_wipname' => $row->e_product_wipname,
                'e_color_name' => $row->e_color_name,
                'jumlah_jenis_material' => 1,
                'n_quantity_product_wip' => $row->n_quantity_product_wip
            ];
            $__detail = [$row];

            $_result[$row->id_product_wip] = [
                'header' => $__header,
                'detail' => $__detail
            ] ;
        }

        $data = [            
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit_print($id)->row(),
            'datadetail'    => $_result,
            'company' => $this->mmaster->session_company()->row(),
            // 'no_urut' => $no_urut,
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint_sheet', $data);
    }

}
/* End of file Cform.php */