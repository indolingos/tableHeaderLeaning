<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
/*use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;*/
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\DataValidator;
use PhpOffice\PhpSpreadsheet\Comment;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Style\Protection;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010214';

    public $I_KODE_GROUP_BARANG_BAHAN_BAKU = 'GRB0001';
    public $I_KODE_GROUP_BARANG_ACC_JAHIT = 'GRB0005';
    public $I_KODE_GROUP_BARANG_ACC_PACKING = 'GRB0004';

    public $I_DEPARTEMENT_MIS = '1';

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

        $this->load->model($this->global['folder'] . '/mmaster');
    }


    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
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
        /* $iproductcolor = explode('|', $id);
        $iproduct = $iproductcolor[0];
        $icolor   = $iproductcolor[1]; */
        /*$id       = $iproductcolor[2];*/

        $id_marker = $this->input->post('id_marker');

        if ($id != '') {
            $this->db->trans_begin();

            /** perbaikan toggle button aktif non aktif */
            if ((int) @$id_marker != 0) {
                $data = $this->mmaster->status_redaksi($id_product_wip=$id, $id_marker);
            } else {
                $data = $this->mmaster->status(/* $iproduct, $icolor, */$id);
            }

            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' ID : ' . $id);
                echo json_encode($data);
            }
        }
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
            'marker'     => $this->db->get_where('tr_marker',['f_status'=>'t']),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function productwip()
    {
        $filter = [];
        $data   = $this->mmaster->productwip(str_replace("'", "", $this->input->get('q')));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $row) {
                $filter[] = array(
                    'id'   => $row->i_product_wip . '|' . $row->i_color . '|' . $row->id,
                    'text' => $row->i_product_wip . ' - ' . $row->e_product_wipname . ' - [' . $row->e_color_name . '] ' . $row->e_remark,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function productwipref()
    {
        $filter         = [];
        $cari           = str_replace("'", "", $this->input->get('q'));
        $i_product_wip  = explode('|', $this->input->get('i_product_wip', TRUE))[0];
        $i_color        = explode('|', $this->input->get('i_product_wip', TRUE))[1];
        $id_marker      = $this->input->get('id_marker', TRUE);
        $data           = $this->mmaster->productwipref($cari, $i_product_wip, $i_color, $id_marker);
        if ($i_product_wip != '') {
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $row) {
                    $filter[] = array(
                        'id'   => $row->i_product_wip . '|' . $row->i_color,
                        'text' => $row->i_product_wip . ' - ' . $row->e_product_wipname . ' - [' . $row->e_color_name . '] - [' . $row->i_size . ']',
                        'userdata' => $row
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data",
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Pilih Product WIP",
            );
        }
        echo json_encode($filter);
    }

    public function get_bisbisan()
    {
        $filter         = [];
        $cari           = str_replace("'", "", $this->input->get('q'));
        $i_material     = $this->input->get('i_material', false);
        $data           = $this->mmaster->get_bisbisan($cari, $i_material);
        if ($i_material != '') {
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $row) {
                    $filter[] = array(
                        'id'   => $row->id,
                        'text' => $row->n_bisbisan . ' - ' . $row->e_jenis_potong,
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data",
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Pilih Product Terlebih Dahulu",
            );
        }
        echo json_encode($filter);
    }

    public function get_type_makloon()
    {
        $filter         = [];
        $cari           = str_replace("'", "", $this->input->get('q'));
        $data           = $this->mmaster->get_type_makloon($cari);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->name,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET DETAIL REFERENSI  ----------*/

    public function getdetailref()
    {
        header("Content-Type: application/json", true);
        $i_product_wip  = explode('|', $this->input->post('i_product_wip', TRUE))[0];
        $i_color        = explode('|', $this->input->post('i_product_wip', TRUE))[1];
        $id_marker      = $this->input->post('id_marker', TRUE);
        $id_product_wip_ref = $this->input->post('id_product_wip_ref', TRUE);
        $query  = array(
            'detail' => $this->mmaster->getdetailref($i_product_wip, $i_color, $id_marker, $id_product_wip_ref)->result_array(),
        );
        echo json_encode($query);
    }

    /*----------  GET DETAIL MATERIAL  ----------*/

    public function getdetailmaterial()
    {
        header("Content-Type: application/json", true);
        $i_material  = $this->input->post('i_material', TRUE);
        $query  = array(
            'detail' => $this->mmaster->getdetailmaterial($i_material)->result_array(),
        );
        echo json_encode($query);
    }

    public function material()
    {
        $filter = [];
        $data   = $this->mmaster->material(str_replace("'", "", $this->input->get('q')));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $row) {
                $filter[] = array(
                    'id'   => $row->i_material,
                    'text' => $row->i_material . ' - ' . $row->e_material_name . ' - ' . $row->e_satuan_name,
                    'userdata' => $row
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $iproductcolor  = explode('|', $this->input->post('iproductwip', TRUE));
        $id_marker      = $this->input->post('id_marker', TRUE);
        $f_marker_utama = $this->input->post('f_marker_utama', TRUE);
        if ($f_marker_utama == 'on') {
            $f_marker_utama = 't';
        } else {
            $f_marker_utama = 'f';
        }
        $cek            = $this->input->post('cek', TRUE);
        $jml            = $this->input->post('jml', TRUE);
        if ($iproductcolor != '' && $jml > 0) {
            $this->db->trans_begin();
            $iproduct       = $iproductcolor[0];
            $icolor         = $iproductcolor[1];
            $id_product_wip = $iproductcolor[2];
            $this->mmaster->delete($iproduct, $icolor, $cek, $id_marker, $id_product_wip);
            // $this->mmaster->deletewip($iproduct, $icolor);
            for ($i = 1; $i <= $jml; $i++) {
                $imaterial  = $this->input->post('imaterial' . $i, TRUE);
                $vtoset     = $this->input->post('vtoset' . $i, TRUE);
                $vgelar     = $this->input->post('vgelar' . $i, TRUE);
                $vset       = $this->input->post('vset' . $i, TRUE);
                $bagian     = $this->input->post('bagian' . $i, TRUE);
                $bis3       = $this->input->post('bis3' . $i, TRUE);
                $bis4       = $this->input->post('bis4' . $i, TRUE);
                $id_bisbisan = $this->input->post('id_bisbisan' . $i, TRUE);
                $id_type_makloon = $this->input->post('id_type_makloon' . $i.'[]', TRUE);
                // $id_type_makloon = to_pg_array($id_type_makloon);
                $f_cutting  = $this->input->post('f_cutting' . $i, TRUE);
                $autocutter = $this->input->post('autocutter' . $i, TRUE);
                $badan      = $this->input->post('badan' . $i, TRUE);
                $print      = $this->input->post('print' . $i, TRUE);
                $bordir     = $this->input->post('bordir' . $i, TRUE);
                $quilting   = $this->input->post('quilting' . $i, TRUE);
                $f_kain_utama   = $this->input->post('f_kain_utama' . $i, TRUE);
                $f_budgeting   = $this->input->post('f_budgeting' . $i, TRUE);
                $f_jahit   = $this->input->post('f_jahit' . $i, TRUE);
                $f_packing   = $this->input->post('f_packing' . $i, TRUE);
                if ($f_kain_utama == 'on') {
                    $f_kain_utama = 't';
                } else {
                    $f_kain_utama = 'f';
                }
                if ($f_budgeting == 'on') {
                    $f_budgeting = 't';
                } else {
                    $f_budgeting = 'f';
                }
                if ($f_jahit == 'on') {
                    $f_jahit = 't';
                } else {
                    $f_jahit = 'f';
                }
                if ($f_packing == 'on') {
                    $f_packing = 't';
                } else {
                    $f_packing = 'f';
                }
                if ($f_cutting == 'on') {
                    $f_cutting = 't';
                } else {
                    $f_cutting = 'f';
                }
                if ($autocutter == 'on') {
                    $autocutter = 't';
                } else {
                    $autocutter = 'f';
                }
                if ($badan == 'on') {
                    $badan = 't';
                } else {
                    $badan = 'f';
                }
                if ($print == 'on') {
                    $print = 't';
                } else {
                    $print = 'f';
                }
                if ($bordir == 'on') {
                    $bordir = 't';
                } else {
                    $bordir = 'f';
                }
                if ($quilting == 'on') {
                    $quilting = 't';
                } else {
                    $quilting = 'f';
                }
                if ($id_bisbisan == '') $id_bisbisan = "NULL";
                $this->input->post('fbis' . $i, TRUE) == 'on' ? $fbis = 't' : $fbis = 'f';
                if ($fbis == 't') {
                    $n_bagibis = '1.00';
                } else {
                    $n_bagibis = '0.00';
                    $n_bagibis = '0.00';
                }
                /* var_dump($imaterial,$vtoset,$vgelar,$vset,$fbis,$iproduct,$icolor,$n_bagibis,$bagian,$bis3,$bis4);
                if ($this->mmaster->cekdata($iproduct,$icolor,$imaterial)->num_rows()>0) {
                    $data = array(
                        'sukses' => false,
                    );
                }else{ */
                if ($vset == 0) {
                    $vset = 1;
                }
                if (($imaterial != '' || $imaterial != null) && ($vgelar > 0 || $bis3 > 0)) {
                    $this->mmaster->insertdetail($imaterial, $vgelar, $vset, $iproduct, $icolor, $bagian, $bis3, $id_bisbisan, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting,$id_type_makloon, $f_kain_utama, $f_budgeting, $f_jahit, $f_packing, $id_marker,$f_marker_utama, $id_product_wip);
                    /* $n_quantity = ((1 / $vset) * $vgelar) + ($bis3 * (6/270)) + ($bis4 * (6/180)); */

                    /* $finalbis = 0;
                    if ($id_bisbisan = "NULL") {
                        $id_bisbisan = "NULL";
                    } else {
                        $v_panjang_bis = $this->db->query("SELECT v_panjang_bis FROM tr_material_bisbisan WHERE id = '$id_bisbisan' ", FALSE);
                        $finalbis = $bis3 / $v_panjang_bis->row()->v_panjang_bis;
                    }
                    $n_quantity = ((1 / $vset) * $vgelar) + $finalbis; */
                    // $this->mmaster->insertdetailwip($iproduct, $imaterial, $n_quantity, $bagian, $icolor, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting,$id_type_makloon, $f_kain_utama, $f_budgeting);
                }
                /* } */
            }
            if ($this->db->trans_status() === False) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses'  => true,
                    'kode'    => $iproduct
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode WIP : ' . $iproduct);
            }
        } else {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,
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

        $query_header = $this->mmaster->datawip($this->uri->segment(4), $this->uri->segment(5), $this->uri->segment(6), $this->uri->segment(7))->row();
        $query_detail = $this->mmaster->detail($this->uri->segment(4), $this->uri->segment(5),$this->uri->segment(6), $this->uri->segment(7));

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'marker'     => $this->db->get_where('tr_marker',['f_status'=>'t']),
            'data'       => $query_header,
            'detail'     => $query_detail->result(),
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

        $iproductcolorold   = explode('|', $this->input->post('iproductcolor', TRUE));
        $iproductcolor      = explode('|', $this->input->post('iproductwip', TRUE));
        $id_marker          = $this->input->post('id_marker', TRUE);
        $f_marker_utama     = $this->input->post('f_marker_utama', TRUE);
        if ($f_marker_utama == 'on') {
            $f_marker_utama = 't';
        } else {
            $f_marker_utama = 'f';
        }
        $cek               = $this->input->post('cek', TRUE);
        $jml               = $this->input->post('jml', TRUE);
        if ($iproductcolor != '' && $jml > 0) {
            $this->db->trans_begin();
            $iproductold    = $iproductcolorold[0];
            $icolorold      = $iproductcolorold[1];

            /* $this->mmaster->delete($iproductold,$icolorold); */
            // $this->mmaster->deletewip($iproductold, $icolorold);
            $iproduct       = $iproductcolor[0];
            $icolor         = $iproductcolor[1];
            $id_product_wip = $iproductcolor[2];

            // aksi delete dari form UI
            // $this->mmaster->delete($iproductold, $icolorold, $cek, $id_marker, $id_product_wip);

            /* for ($i=1; $i <= $jml; $i++) {
                $imaterial  = $this->input->post('imaterial'.$i, TRUE);
                $vtoset     = $this->input->post('vtoset'.$i, TRUE);
                $vgelar     = $this->input->post('vgelar'.$i, TRUE);
                $vset       = $this->input->post('vset'.$i, TRUE);
                $this->input->post('fbis'.$i, TRUE) == 'on' ? $fbis = 't' : $fbis = 'f';
                if ($this->mmaster->cekdata($iproduct,$icolor,$imaterial)->num_rows()>0) {
                    $data = array(
                        'sukses' => false,
                    );
                }else{
                    if (($imaterial!='' || $imaterial != null) && $vtoset > 0 && $vgelar > 0 && $vset > 0) {
                        $this->mmaster->insertdetail($imaterial,$vtoset,$vgelar,$vset,$fbis,$iproduct,$icolor);
                    }
                }
            } */
            for ($i = 1; $i <= $jml; $i++) {
                $imaterial  = $this->input->post('imaterial' . $i, TRUE);
                $vtoset     = $this->input->post('vtoset' . $i, TRUE);
                $vgelar     = $this->input->post('vgelar' . $i, TRUE);
                $vset       = $this->input->post('vset' . $i, TRUE);
                $bagian     = $this->input->post('bagian' . $i, TRUE);
                $bis3       = $this->input->post('bis3' . $i, TRUE);
                $bis4       = $this->input->post('bis4' . $i, TRUE);
                $id_bisbisan = $this->input->post('id_bisbisan' . $i, TRUE);
                $id_type_makloon = $this->input->post('id_type_makloon' . $i.'[]', TRUE);
                $f_cutting  = $this->input->post('f_cutting' . $i, TRUE);
                $autocutter = $this->input->post('autocutter' . $i, TRUE);
                $badan      = $this->input->post('badan' . $i, TRUE);
                $print      = $this->input->post('print' . $i, TRUE);
                $bordir     = $this->input->post('bordir' . $i, TRUE);
                $quilting   = $this->input->post('quilting' . $i, TRUE);
                $f_kain_utama   = $this->input->post('f_kain_utama' . $i, TRUE);
                $f_budgeting   = $this->input->post('f_budgeting' . $i, TRUE);
                $f_jahit   = $this->input->post('f_jahit' . $i, TRUE);
                $f_packing   = $this->input->post('f_packing' . $i, TRUE);
                $id_item = null;
                if (@$this->input->post('id_item' . $i) != null) {
                    $id_item = @$this->input->post('id_item' . $i);
                }
                if ($f_cutting == 'on') {
                    $f_cutting = 't';
                } else {
                    $f_cutting = 'f';
                }
                if ($f_kain_utama == 'on') {
                    $f_kain_utama = 't';
                } else {
                    $f_kain_utama = 'f';
                }
                if ($f_budgeting == 'on') {
                    $f_budgeting = 't';
                } else {
                    $f_budgeting = 'f';
                }
                if ($f_jahit == 'on') {
                    $f_jahit = 't';
                } else {
                    $f_jahit = 'f';
                }
                if ($f_packing == 'on') {
                    $f_packing = 't';
                } else {
                    $f_packing = 'f';
                }
                if ($id_bisbisan == '') $id_bisbisan = null;
                $this->input->post('fbis' . $i, TRUE) == 'on' ? $fbis = 't' : $fbis = 'f';
                if ($fbis == 't') {
                    $n_bagibis = '1.00';
                } else {
                    $n_bagibis = '0.00';
                    $n_bagibis = '0.00';
                }
                /* var_dump($imaterial,$vtoset,$vgelar,$vset,$fbis,$iproduct,$icolor,$n_bagibis,$bagian,$bis3,$bis4);
                if ($this->mmaster->cekdata($iproduct,$icolor,$imaterial)->num_rows()>0) {
                    $data = array(
                        'sukses' => false,
                    );
                }else{ */

                if ($vset == 0) {
                    $vset = 1;
                }
                if (($imaterial != '' || $imaterial != null) && ($vgelar > 0 || $bis3 > 0)) {
                    $finalbis = 0;
                    if ($id_bisbisan != null || $id_bisbisan != "") {
                        $v_panjang_bis = $this->db->query("SELECT v_panjang_bis FROM tr_material_bisbisan WHERE id = '$id_bisbisan' ", FALSE);
                        if ($v_panjang_bis->num_rows() >= 1 && (int) @$v_panjang_bis->row()->v_panjang_bis > 0) {
                            $finalbis = $bis3 / $v_panjang_bis->row()->v_panjang_bis;
                        }
                    }
                    $n_quantity = ((1 / $vset) * $vgelar) + $finalbis;
                    if ($cek != 'on') {
                        $this->mmaster->updatedetail($imaterial, $vtoset, $vgelar, $vset, $fbis, $iproduct, $icolor, $n_bagibis, $bagian, $bis3, $bis4, $id_bisbisan, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting, $id_type_makloon, $f_kain_utama, $f_budgeting, $f_jahit, $f_packing, $id_marker,$f_marker_utama, $id_product_wip, $id_item);
                        // $this->mmaster->insertdetailwip($iproduct, $imaterial, $n_quantity, $bagian, $icolor, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting, $id_type_makloon, $f_kain_utama, $f_budgeting);
                    } else {
                        $this->mmaster->updatedetailall($imaterial, $vtoset, $vgelar, $vset, $fbis, $iproduct, $icolor, $n_bagibis, $bagian, $bis3, $bis4, $id_bisbisan, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting, $id_type_makloon, $f_kain_utama, $f_budgeting, $f_jahit, $f_packing, $id_marker,$f_marker_utama);
                        // $this->mmaster->insertdetailwipall($iproduct, $imaterial, $n_quantity, $bagian, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting, $id_type_makloon, $f_kain_utama, $f_budgeting);
                    }
                }
                /* } */
            }

            /* pastikan marker utama di ceklis semua, sesuai id_marker nya */
            $this->mmaster->update_f_marker_utama($id_product_wip, $id_marker, $f_marker_utama);

            if ($this->db->trans_status() === False) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses'  => true,
                    'kode'    => $iproduct
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode WIP : ' . $iproduct);
            }
        } else {
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_product = $this->uri->segment(4);
        $i_color = $this->uri->segment(5);
        $id_marker = $this->uri->segment(6);
        $id_size = $this->uri->segment(7);

        $query_detail = $this->mmaster->detail($i_product, $i_color, $id_marker, $id_size);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->datawip($i_product, $i_color, $id_marker, $id_size)->row(),
            'detail'     => $query_detail->result(),
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function checkmarkerutama()
    {
        $iproductwip = explode('|',$this->input->post('iproductwip'));
        $res = $this->mmaster->checkmarkerutama($iproductwip[2])->num_rows();
        echo json_encode($res);
    }




    public function export_1()
    {
        // ini_set('memory_limit', -1);
        /* $data = check_role($this->i_menu, 6);
        if(!$data){
            redirect(base_url(),'refresh');
        } */
        ini_set('max_execution_time', 0);

        $query          = $this->mmaster->get_dataheader();
        $idmaterial     = $this->mmaster->get_dataheader()->result_array();
        $idmaterial     = array_column($idmaterial,"id");
        $idmaterial     = implode("','",$idmaterial);
        $detail         = $this->mmaster->get_datamaterial($idmaterial);
        $bisbisan       = $this->mmaster->get_databisbisan($idmaterial);
        $spreadsheet = new Spreadsheet();
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $sheet_produk = $spreadsheet;
        $sheet1 = $spreadsheet;
        $sheet2 = $spreadsheet;
        $sheet3 = $spreadsheet;
        $sheet_redaksi = $spreadsheet;
        $sheet_panel = $spreadsheet;
        $sheet_gabungan = $spreadsheet;

        $sharedStyle1->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "DFF1D0"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle11->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "f7a19a"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle2->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                /* 'top'    => ['borderStyle' => Border::BORDER_THIN],
                 'bottom' => ['borderStyle' => Border::BORDER_THIN], */
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStylex->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                /* 'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN] */
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStyle3->applyFromArray([
            "font" => [
                "name" => "Times New Roman",
                "bold" => true,
                "italic" => false,
                "size" => 12,
            ],
            "alignment" => [
                "horizontal" => Alignment::HORIZONTAL_CENTER,
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);


        // START OF PRODUK

        $query_produk = $this->mmaster->data_export();
        $sheet_produk
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "L") as $columnID) {
        //     $sheet_produk
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet_produk->getActiveSheet()->setTitle("Master Produk");
        $sheet_produk->getActiveSheet()->mergeCells("A1:L3");
        /* $sheet_produk->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:L3");
        /* $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet_produk
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "MASTER PRODUK")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "ID")
            ->setCellValue("C5", "Kode Barang")
            ->setCellValue("D5", "Nama Barang")
            ->setCellValue("E5", "Warna")
            ->setCellValue("F5", "Size")
            ->setCellValue("G5", "Divisi")
            ->setCellValue("H5", "Kategori")
            ->setCellValue("I5", "Sub Kategori")
            ->setCellValue("J5", "Brand")
            ->setCellValue("K5", "Series")
            ->setCellValue("L5", "Kategori Penjualan")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:L5");
        /* $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle11, "I5");
        $sheet_produk
            ->setActiveSheetIndex(0)
            ->setCellValue("K2", "KATEGORI PENJUALAN")
            ->setCellValue("K5", "ID Kategori")
            ->setCellValue("L5", "Nama Kategori");
        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle1, "L5");
        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle11, "K5"); */



        $data = $this->db
            ->query(
                "SELECT string_agg(e_class_name,', ') AS name FROM tr_class_product"
            )
            ->row()->name;
        $kolom_awal = 6;
        $kolom = 6;
        $no = 1;
        if ($query_produk->num_rows() > 0) {
            foreach ($query_produk->result() as $row) {
                $sheet = $sheet_produk->getActiveSheet();
                $validation = $sheet->getCell("L".$kolom)->getDataValidation();
                $validation
                    ->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST)
                    ->setFormula1('"' . $data . '"')
                    ->setAllowBlank(false)
                    ->setShowDropDown(true)
                    ->setShowInputMessage(true)
                    ->setPromptTitle("Note")
                    ->setPrompt("Must select one from the drop down options.")
                    ->setShowErrorMessage(true)
                    ->setErrorStyle(
                        \PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP
                    )
                    ->setErrorTitle("Invalid option")
                    ->setError("Select one from the drop down list.");

                $sheet_produk
                    ->setActiveSheetIndex(0)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->id)
                    ->setCellValue("C" . $kolom, $row->i_product_base)
                    ->setCellValue("D" . $kolom, $row->e_product_basename)
                    ->setCellValue("E" . $kolom, $row->e_color_name)
                    ->setCellValue("F" . $kolom, $row->i_size)
                    ->setCellValue("G" . $kolom, $row->e_nama_divisi)
                    ->setCellValue("H" . $kolom, $row->e_nama_kelompok)
                    ->setCellValue("I" . $kolom, $row->e_type_name)
                    ->setCellValue("J" . $kolom, $row->brand)
                    ->setCellValue("K" . $kolom, $row->series)
                    ->setCellValue("L" . $kolom, $row->e_class_name)
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;

                $kolom++;
                $no++;
            }
        }

        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $kolom_awal . ":L" . $kolom);

        $sheet->setDataValidation("L6:L" . $kolom, $validation);
        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStylex, "A" . $kolom . ":L" . $kolom);
        // END OF PRODUK

        // ->getActiveSheet()
        $sheet1
        ->createSheet()
        ->setTitle("Master Material & Spare part")
        ->getStyle("B2")
        ->getAlignment()
        ->applyFromArray([
            "horizontal" => Alignment::HORIZONTAL_CENTER,
            "vertical" => Alignment::VERTICAL_CENTER,
            "textRotation" => 0,
            "wrapText" => true,
        ]);

        $sheet1
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "J") as $columnID) {
        //     $sheet1
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet1->getActiveSheet()->mergeCells("A1:I3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet1->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:I3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet1
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "MATERIAL & SPARE PART")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Satuan")
            ->setCellValue("E5", "Sub Kategori")
            ->setCellValue("F5", "Kategori")
            ->setCellValue("G5", "Grup Barang")
            ->setCellValue("H5", "Supplier Utama")
            ->setCellValue("I5", "Tanggal Daftar")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $sheet1->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:I5");

        $kolom = 6;
        $no = 1;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {

                $sheet1
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->e_satuan_name)
                    ->setCellValue("E" . $kolom, $row->e_type_name)
                    ->setCellValue("F" . $kolom, $row->e_nama_kelompok)
                    ->setCellValue("G" . $kolom, $row->e_nama_group_barang)
                    ->setCellValue("H" . $kolom, $row->e_supplier_name)
                    ->setCellValue("I" . $kolom, $row->d_register)
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $kolom++;
                $no++;
            }
        }


        $sheet1->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $kolom_awal . ":I" . $kolom);
        // check point sheet1

        $sheet2
            ->createSheet()
            ->setTitle("Master Bisbisan")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
            "horizontal" => Alignment::HORIZONTAL_CENTER,
            "vertical" => Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet2
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "M") as $columnID) {
        //     $sheet2
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet2->getActiveSheet()->mergeCells("A1:J3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:L3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet2
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "BISBISAN")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Ukuran Bisbisan")
            ->setCellValue("E5", "Lebar Kain")
            ->setCellValue("F5", "Jenis Potong")
            ->setCellValue("G5", "% Hilang Lebar Kain")
            ->setCellValue("H5", "Lebar Kain Jadi")
            ->setCellValue("I5", "Jml Roll")
            ->setCellValue("J5", "% Tambah Panjang Kain")
            ->setCellValue("K5", "Panjang Bisbisan")
            ->setCellValue("L5", "Panjang Bisbisan per 1m")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:L5");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "I5");
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("K2", "KATEGORI PENJUALAN")
            ->setCellValue("K5", "ID Kategori")
            ->setCellValue("L5", "Nama Kategori");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "L5");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "K5"); */



        $kolom = 6;
        $no = 1;
        if ($bisbisan->num_rows() > 0) {
            foreach ($bisbisan->result() as $row) {

                $sheet2
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->n_bisbisan)
                    ->setCellValue("E" . $kolom, $row->v_lebar_kain_awal)
                    ->setCellValue("F" . $kolom, $row->e_jenis_potong)
                    ->setCellValue("G" . $kolom, $row->n_hilang_lebar)
                    ->setCellValue("H" . $kolom, $row->v_lebar_kain_akhir)
                    ->setCellValue("I" . $kolom, number_format($row->v_jumlah_roll,4))
                    ->setCellValue("J" . $kolom, $row->n_tambah_panjang)
                    ->setCellValue("K" . $kolom, $row->n_panjang_bis)
                    ->setCellValue("L" . $kolom, number_format($row->v_panjang_bis,4))
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $no++;
            }
        }


        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $kolom_awal . ":L" . $kolom);
        $kolom++;
        // check point sheet2

        $sheet3
            ->createSheet()
            ->setTitle("Konversi Material")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
            "horizontal" => Alignment::HORIZONTAL_CENTER,
            "vertical" => Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet3
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "G") as $columnID) {
        //     $sheet3
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet3->getActiveSheet()->mergeCells("A1:H3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet3->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:H3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet3
            ->setActiveSheetIndex(3)
            ->setCellValue("A1", "KONVERSI MATERIAL")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Satuan Produksi")
            ->setCellValue("E5", "Operator")
            ->setCellValue("F5", "Faktor")
            ->setCellValue("G5", "Satuan Pembelian")
            ->setCellValue("H5", "Di Pakai Pembelian");
        $sheet3->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:H5");

        $kolom = 6;
        $no = 1;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $row) {

                $sheet3
                    ->setActiveSheetIndex(3)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->e_satuan_name)
                    ->setCellValue("E" . $kolom, $row->e_operator)
                    ->setCellValue("F" . $kolom, $row->n_faktor)
                    ->setCellValue("G" . $kolom, $row->e_satuan_name_konversi)
                    ->setCellValue("H" . $kolom, $row->f_default)
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $kolom++;
                $no++;
            }
        }

        $sheet3->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $kolom_awal . ":H" . $kolom);

        // START OF REDAKSI
        $query_redaksi = $this->mmaster->data_export_redaksi();
        $sheet_redaksi
            ->createSheet()
            ->setTitle("Marker")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
            "horizontal" => Alignment::HORIZONTAL_CENTER,
            "vertical" => Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet_redaksi
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "O") as $columnID) {
        //     $sheet_redaksi
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet_redaksi->getActiveSheet()->mergeCells("A1:T3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet_redaksi->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:T3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet_redaksi
            ->setActiveSheetIndex(4)
            ->setCellValue("A1", "MARKER")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Produk")
            ->setCellValue("C5", "Nama Produk")
            ->setCellValue("D5", "Warna")
            ->setCellValue("E5", "Size")
            ->setCellValue("F5", "Kode Material")
            ->setCellValue("G5", "Nama Material")
            ->setCellValue("H5", "Group")
            ->setCellValue("I5", "Bagian")
            ->setCellValue("J5", "Gelar")
            ->setCellValue("K5", "Set")
            ->setCellValue("L5", "Ukuran Bisbisan")
            ->setCellValue("M5", "Kebutuhan Bisbisan (Per Satuan Bisbisan)")
            ->setCellValue("N5", "Jenis Potong")
            ->setCellValue("O5", "Lebar Kain Awal")
            ->setCellValue("P5", "Kebutuhan Bisbisan (Per 1 Meter Bahan)")
            ->setCellValue("Q5", "Kebutuhan Bisbisan (Per 1 PCS Produk)")
            ->setCellValue("R5", "Jasa Proses")
            ->setCellValue("S5", "Kebutuhan Dalam 1 PCS Produk")
            ->setCellValue("T5", "Satuan");

        //$sheet_redaksi->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setHeight(30);

        $sheet_redaksi->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:T5");
        $sheet_redaksi->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
        $sheet_redaksi->getActiveSheet()->getStyle('A1:T5')->getAlignment()->setWrapText(true);

        $kolom = 6;
        $no = 1;
        if ($query_redaksi->num_rows() > 0) {
            foreach ($query_redaksi->result() as $row) {

                $sheet_redaksi
                    ->setActiveSheetIndex(4)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_product_wip)
                    ->setCellValue("C" . $kolom, $row->e_product_wipname)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->i_size)
                    ->setCellValue("F" . $kolom, $row->i_material)
                    ->setCellValue("G" . $kolom, $row->e_material_name)
                    ->setCellValue("H" . $kolom, $row->e_nama_group_barang)
                    ->setCellValue("I" . $kolom, $row->e_bagian)
                    ->setCellValue("J" . $kolom, $row->v_gelar)
                    ->setCellValue("K" . $kolom, $row->v_set)
                    ->setCellValue("L" . $kolom, $row->n_bisbisan)
                    ->setCellValue("M" . $kolom, $row->v_bisbisan)
                    ->setCellValue("N" . $kolom, $row->jenis_potong)
                    ->setCellValue("O" . $kolom, $row->v_lebar_kain_awal)
                    ->setCellValue("P" . $kolom, $row->v_panjang_bis_bahan)
                    ->setCellValue("Q" . $kolom, $row->v_panjang_bis_produk)
                    ->setCellValue("R" . $kolom, $row->e_type_makloon_name)
                    ->setCellValue("S" . $kolom, $row->total)
                    ->setCellValue("T" . $kolom, $row->e_satuan_name)

                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $kolom++;
                $no++;
            }
        }
        // END OF REDAKSI

        $sheet_redaksi
            ->getActiveSheet()
            ->duplicateStyle(
                $sharedStyle2,
                "A" . $kolom_awal . ":T" . $kolom
            );


        // START OF PANEL
        $query_panel = $this->mmaster->data_export_panel();
        $sheet_panel
            ->createSheet()
            ->setTitle("Panel")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
            "horizontal" => Alignment::HORIZONTAL_CENTER,
            "vertical" => Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet_panel
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);

        $sheet_panel->getActiveSheet()->mergeCells("A1:S3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet_panel->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:S3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */

        $sheet_panel
            ->setActiveSheetIndex(5)
            ->setCellValue("A1", "PANEL")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Produk")
            ->setCellValue("C5", "Nama Produk")
            ->setCellValue("D5", "Warna")
            ->setCellValue("E5", "Size")
            ->setCellValue("F5", "Series")
            ->setCellValue("G5", "Kode Material")
            ->setCellValue("H5", "Nama Material")
            ->setCellValue("I5", "Kode Panel")
            ->setCellValue("J5", "Bagian")
            ->setCellValue("K5", "Qty Penyusun")
            ->setCellValue("L5", "Panjang (CM)")
            ->setCellValue("M5", "Lebar (CM)")
            ->setCellValue("N5", "Panjang Gelaran (CM)")
            ->setCellValue("O5", "Lebar Gelaran (CM)")
            ->setCellValue("P5", "Hasil Gelaran (Set)")
            ->setCellValue("Q5", "Efficiency Marker")
            ->setCellValue("R5", "Print")
            ->setCellValue("S5", "Bordir");

        //$sheet_panel->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setHeight(30);

        $sheet_panel->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:S5");
        $sheet_panel->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
        $sheet_panel->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setWrapText(true);


        $kolom = 6;
        $no = 1;
        if ($query_panel->num_rows() > 0) {
            foreach ($query_panel->result() as $row) {

                $sheet_panel
                    ->setActiveSheetIndex(5)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_product_wip)
                    ->setCellValue("C" . $kolom, $row->e_product_wipname)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->i_size)
                    ->setCellValue("F" . $kolom, $row->e_series_name)
                    ->setCellValue("G" . $kolom, $row->i_material)
                    ->setCellValue("H" . $kolom, $row->e_material_name)
                    ->setCellValue("I" . $kolom, $row->i_panel)
                    ->setCellValue("J" . $kolom, $row->bagian)
                    ->setCellValue("K" . $kolom, $row->n_qty_penyusun)
                    ->setCellValue("L" . $kolom, $row->n_panjang_cm)
                    ->setCellValue("M" . $kolom, $row->n_lebar_cm)
                    ->setCellValue("N" . $kolom, $row->n_panjang_gelar)
                    ->setCellValue("O" . $kolom, $row->n_lebar_gelar)
                    ->setCellValue("P" . $kolom, $row->n_hasil_gelar)
                    ->setCellValue("Q" . $kolom, $row->n_efficiency)
                    ->setCellValue("R" . $kolom, $row->print)
                    ->setCellValue("S" . $kolom, $row->bordir)

                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $kolom++;
                $no++;
            }
        }


        $sheet_panel->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . $kolom_awal . ":S" . $kolom);
        // END OF PANEL



        // START OF Gabungan
        // $query_gabungan = $this->mmaster->data_export_gabungan();
        // $sheet_gabungan
        //     ->createSheet()
        //     ->setTitle("Gabungan")
        //     ->getStyle("B2")
        //     ->getAlignment()
        //     ->applyFromArray([
        //         "horizontal" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        //         "vertical" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //         "textRotation" => 0,
        //         "wrapText" => true,
        //     ]);

        // $sheet_gabungan
        //     ->getDefaultStyle()
        //     ->getFont()
        //     ->setName("Calibri")
        //     ->setSize(9);

        // $sheet_gabungan->getActiveSheet()->mergeCells("A1:P3");
        // /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        // $sheet_gabungan->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:P3");
        // /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */

        // $sheet_gabungan
        //     ->setActiveSheetIndex(6)
        //     ->setCellValue("A1", "GABUNGAN MARKER & PANEL")
        //     ->setCellValue("A5", "No")
        //     ->setCellValue("B5", "Kode Produk")
        //     ->setCellValue("C5", "Nama Produk")
        //     ->setCellValue("D5", "Warna")
        //     ->setCellValue("E5", "Series")
        //     ->setCellValue("F5", "Kode Material")
        //     ->setCellValue("G5", "Nama Material")
        //     ->setCellValue("H5", "Gelar (CM)")
        //     ->setCellValue("I5", "Set")
        //     ->setCellValue("J5", "Kode Panel")
        //     ->setCellValue("K5", "Bagian")
        //     ->setCellValue("L5", "QTY Penyusun")
        //     ->setCellValue("M5", "Panjang (CM)")
        //     ->setCellValue("N5", "Lebar (CM)")
        //     ->setCellValue("O5", "Panjang Gelaran (CM)")
        //     ->setCellValue("P5", "Hasil Gelaran (Set)");

        // //$sheet_panel->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setHeight(30);

        // $sheet_gabungan->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:P5");
        // $sheet_gabungan->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
        // $sheet_gabungan->getActiveSheet()->getStyle('A1:P5')->getAlignment()->setWrapText(true);


        // $kolom = 6;
        // $no = 1;
        // if ($query_gabungan->num_rows() > 0) {
        //     foreach ($query_gabungan->result() as $row) {

        //         $sheet_gabungan
        //             ->setActiveSheetIndex(6)
        //             ->setCellValue("A" . $kolom, $no)
        //             ->setCellValue("B" . $kolom, $row->i_product_wip)
        //             ->setCellValue("C" . $kolom, $row->e_product_wipname)
        //             ->setCellValue("D" . $kolom, $row->e_color_name)
        //             ->setCellValue("E" . $kolom, $row->e_style_name)
        //             ->setCellValue("F" . $kolom, $row->i_material)
        //             ->setCellValue("G" . $kolom, $row->e_material_name)
        //             ->setCellValue("H" . $kolom, $row->v_gelar)
        //             ->setCellValue("I" . $kolom, $row->v_set)
        //             ->setCellValue("J" . $kolom, $row->i_panel)
        //             ->setCellValue("K" . $kolom, $row->bagian)
        //             ->setCellValue("L" . $kolom, $row->n_qty_penyusun)
        //             ->setCellValue("M" . $kolom, $row->n_panjang_cm)
        //             ->setCellValue("N" . $kolom, $row->n_lebar_cm)
        //             ->setCellValue("O" . $kolom, $row->n_panjang_gelar)
        //             ->setCellValue("P" . $kolom, $row->n_hasil_gelar)

        //             /* ->setCellValue("I" . $kolom, $row->id_class_product) */;

        //         $kolom++;
        //         $no++;
        //     }
        // }
        // $sheet_gabungan
        //             ->getActiveSheet()
        //             ->duplicateStyle(
        //                 $sharedStyle2,
        //                 "A6".":P" . ($kolom-1)
        //             );

        // END OF GABUNGAN

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Master_Data_" . date('Ymd_His') . ".xlsx";
        /* header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0"); */

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $nama_file . '"');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
        /* }else{
            echo "<center><h1> Tidak Ada Data :(</h1></center>";
        } */
    }

    public function export_2()
    {
        // ini_set('memory_limit', -1);
        /* $data = check_role($this->i_menu, 6);
        if(!$data){
            redirect(base_url(),'refresh');
        } */
        ini_set('max_execution_time', 0);


        $query          = $this->mmaster->get_dataheader();
        $idmaterial     = $this->mmaster->get_dataheader()->result_array();
        $idmaterial     = array_column($idmaterial,"id");
        $idmaterial     = implode("','",$idmaterial);
        $detail         = $this->mmaster->get_datamaterial($idmaterial);
        $bisbisan       = $this->mmaster->get_databisbisan($idmaterial);
        $spreadsheet = new Spreadsheet();
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $sheet_produk = $spreadsheet;
        $sheet1 = $spreadsheet;
        $sheet2 = $spreadsheet;
        $sheet3 = $spreadsheet;
        $sheet_redaksi = $spreadsheet;
        $sheet_panel = $spreadsheet;
        $sheet_gabungan = $spreadsheet;

        $sharedStyle1->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "DFF1D0"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle11->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "f7a19a"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle2->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                /* 'top'    => ['borderStyle' => Border::BORDER_THIN],
                 'bottom' => ['borderStyle' => Border::BORDER_THIN], */
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStylex->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                /* 'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN] */
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStyle3->applyFromArray([
            "font" => [
                "name" => "Times New Roman",
                "bold" => true,
                "italic" => false,
                "size" => 12,
            ],
            "alignment" => [
                "horizontal" => Alignment::HORIZONTAL_CENTER,
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);


        // START OF PRODUK

        // $query_produk = $this->mmaster->data_export();
        // $sheet_produk
        //     ->getDefaultStyle()
        //     ->getFont()
        //     ->setName("Calibri")
        //     ->setSize(9);
        // // foreach (range("A", "L") as $columnID) {
        // //     $sheet_produk
        // //         ->getActiveSheet()
        // //         ->getColumnDimension($columnID)
        // //         ->setAutoSize(true);
        // // }
        // $sheet_produk->getActiveSheet()->setTitle("Master Produk");
        // $sheet_produk->getActiveSheet()->mergeCells("A1:K3");
        // /* $sheet_produk->getActiveSheet()->mergeCells("K2:L3"); */
        // $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:K3");
        // /* $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        // $sheet_produk
        //     ->setActiveSheetIndex(0)
        //     ->setCellValue("A1", "MASTER PRODUK")
        //     ->setCellValue("A5", "No")
        //     ->setCellValue("B5", "ID")
        //     ->setCellValue("C5", "Kode Barang")
        //     ->setCellValue("D5", "Nama Barang")
        //     ->setCellValue("E5", "Warna")
        //     ->setCellValue("F5", "Divisi")
        //     ->setCellValue("G5", "Kategori")
        //     ->setCellValue("H5", "Sub Kategori")
        //     ->setCellValue("I5", "Brand")
        //     ->setCellValue("J5", "Series")
        //     ->setCellValue("K5", "Kategori Penjualan")
        //     /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        // $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:K5");
        // /* $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle11, "I5");
        // $sheet_produk
        //     ->setActiveSheetIndex(0)
        //     ->setCellValue("K2", "KATEGORI PENJUALAN")
        //     ->setCellValue("K5", "ID Kategori")
        //     ->setCellValue("L5", "Nama Kategori");
        // $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle1, "L5");
        // $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle11, "K5"); */



        // $kolom = 6;
        // $no = 1;
        // if ($query_produk->num_rows() > 0) {
        //     foreach ($query_produk->result() as $row) {
        //         $data = $this->db
        //             ->query(
        //                 "SELECT string_agg(e_class_name,', ') AS name FROM tr_class_product"
        //             )
        //             ->row()->name;
        //         $sheet = $sheet_produk->getActiveSheet();
        //         $validation = $sheet->getCell("K".$kolom)->getDataValidation();
        //         $validation
        //             ->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST)
        //             ->setFormula1('"' . $data . '"')
        //             ->setAllowBlank(false)
        //             ->setShowDropDown(true)
        //             ->setShowInputMessage(true)
        //             ->setPromptTitle("Note")
        //             ->setPrompt("Must select one from the drop down options.")
        //             ->setShowErrorMessage(true)
        //             ->setErrorStyle(
        //                 \PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP
        //             )
        //             ->setErrorTitle("Invalid option")
        //             ->setError("Select one from the drop down list.");

        //         $sheet_produk
        //             ->setActiveSheetIndex(0)
        //             ->setCellValue("A" . $kolom, $no)
        //             ->setCellValue("B" . $kolom, $row->id)
        //             ->setCellValue("C" . $kolom, $row->i_product_base)
        //             ->setCellValue("D" . $kolom, $row->e_product_basename)
        //             ->setCellValue("E" . $kolom, $row->e_color_name)
        //             ->setCellValue("F" . $kolom, $row->e_nama_divisi)
        //             ->setCellValue("G" . $kolom, $row->e_nama_kelompok)
        //             ->setCellValue("H" . $kolom, $row->e_type_name)
        //             ->setCellValue("I" . $kolom, $row->brand)
        //             ->setCellValue("J" . $kolom, $row->series)
        //             ->setCellValue("K" . $kolom, $row->e_class_name)
        //             /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
        //         $sheet_produk
        //             ->getActiveSheet()
        //             ->duplicateStyle(
        //                 $sharedStyle2,
        //                 "A" . $kolom . ":K" . $kolom
        //             );
        //         $kolom++;
        //         $no++;
        //     }
        // }

        // $sheet->setDataValidation("K6:K" . $kolom, $validation);
        // $sheet_produk
        //     ->getActiveSheet()
        //     ->duplicateStyle($sharedStylex, "A" . $kolom . ":K" . $kolom);
        // // END OF PRODUK

        // // ->getActiveSheet()
        // $sheet1
        // ->createSheet()
        // ->setTitle("Master Material & Spare part")
        // ->getStyle("B2")
        // ->getAlignment()
        // ->applyFromArray([
        //     "horizontal" =>
        //         \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        //     "vertical" =>
        //         \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //     "textRotation" => 0,
        //     "wrapText" => true,
        // ]);

        // $sheet1
        //     ->getDefaultStyle()
        //     ->getFont()
        //     ->setName("Calibri")
        //     ->setSize(9);
        // // foreach (range("A", "J") as $columnID) {
        // //     $sheet1
        // //         ->getActiveSheet()
        // //         ->getColumnDimension($columnID)
        // //         ->setAutoSize(true);
        // // }
        // $sheet1->getActiveSheet()->mergeCells("A1:I3");
        // /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        // $sheet1->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:I3");
        // /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        // $sheet1
        //     ->setActiveSheetIndex(1)
        //     ->setCellValue("A1", "MATERIAL & SPARE PART")
        //     ->setCellValue("A5", "No")
        //     ->setCellValue("B5", "Kode Barang")
        //     ->setCellValue("C5", "Nama Barang")
        //     ->setCellValue("D5", "Satuan")
        //     ->setCellValue("E5", "Sub Kategori")
        //     ->setCellValue("F5", "Kategori")
        //     ->setCellValue("G5", "Grup Barang")
        //     ->setCellValue("H5", "Supplier Utama")
        //     ->setCellValue("I5", "Tanggal Daftar")
        //     /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        // $sheet1->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:I5");

        // $kolom = 6;
        // $no = 1;
        // if ($query->num_rows() > 0) {
        //     foreach ($query->result() as $row) {

        //         $sheet1
        //             ->setActiveSheetIndex(1)
        //             ->setCellValue("A" . $kolom, $no)
        //             ->setCellValue("B" . $kolom, $row->i_material)
        //             ->setCellValue("C" . $kolom, $row->e_material_name)
        //             ->setCellValue("D" . $kolom, $row->e_satuan_name)
        //             ->setCellValue("E" . $kolom, $row->e_type_name)
        //             ->setCellValue("F" . $kolom, $row->e_nama_kelompok)
        //             ->setCellValue("G" . $kolom, $row->e_nama_group_barang)
        //             ->setCellValue("H" . $kolom, $row->e_supplier_name)
        //             ->setCellValue("I" . $kolom, $row->d_register)
        //             /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
        //         $sheet1
        //             ->getActiveSheet()
        //             ->duplicateStyle(
        //                 $sharedStyle2,
        //                 "A" . $kolom . ":I" . $kolom
        //             );
        //         $kolom++;
        //         $no++;
        //     }
        // }

        // // check point sheet1

        // $sheet2
        //     ->createSheet()
        //     ->setTitle("Master Bisbisan")
        //     ->getStyle("B2")
        //     ->getAlignment()
        //     ->applyFromArray([
        //         "horizontal" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        //         "vertical" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //         "textRotation" => 0,
        //         "wrapText" => true,
        //     ]);

        // $sheet2
        //     ->getDefaultStyle()
        //     ->getFont()
        //     ->setName("Calibri")
        //     ->setSize(9);
        // // foreach (range("A", "M") as $columnID) {
        // //     $sheet2
        // //         ->getActiveSheet()
        // //         ->getColumnDimension($columnID)
        // //         ->setAutoSize(true);
        // // }
        // $sheet2->getActiveSheet()->mergeCells("A1:J3");
        // /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        // $sheet2->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:L3");
        // /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        // $sheet2
        //     ->setActiveSheetIndex(2)
        //     ->setCellValue("A1", "BISBISAN")
        //     ->setCellValue("A5", "No")
        //     ->setCellValue("B5", "Kode Barang")
        //     ->setCellValue("C5", "Nama Barang")
        //     ->setCellValue("D5", "Ukuran Bisbisan")
        //     ->setCellValue("E5", "Lebar Kain")
        //     ->setCellValue("F5", "Jenis Potong")
        //     ->setCellValue("G5", "% Hilang Lebar Kain")
        //     ->setCellValue("H5", "Lebar Kain Jadi")
        //     ->setCellValue("I5", "Jml Roll")
        //     ->setCellValue("J5", "% Tambah Panjang Kain")
        //     ->setCellValue("K5", "Panjang Bisbisan")
        //     ->setCellValue("L5", "Panjang Bisbisan per 1m")
        //     /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        // $sheet2->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:L5");
        // /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "I5");
        // $spreadsheet
        //     ->setActiveSheetIndex(0)
        //     ->setCellValue("K2", "KATEGORI PENJUALAN")
        //     ->setCellValue("K5", "ID Kategori")
        //     ->setCellValue("L5", "Nama Kategori");
        // $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "L5");
        // $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "K5"); */



        // $kolom = 6;
        // $no = 1;
        // if ($bisbisan->num_rows() > 0) {
        //     foreach ($bisbisan->result() as $row) {

        //         $sheet2
        //             ->setActiveSheetIndex(2)
        //             ->setCellValue("A" . $kolom, $no)
        //             ->setCellValue("B" . $kolom, $row->i_material)
        //             ->setCellValue("C" . $kolom, $row->e_material_name)
        //             ->setCellValue("D" . $kolom, $row->n_bisbisan)
        //             ->setCellValue("E" . $kolom, $row->v_lebar_kain_awal)
        //             ->setCellValue("F" . $kolom, $row->e_jenis_potong)
        //             ->setCellValue("G" . $kolom, $row->n_hilang_lebar)
        //             ->setCellValue("H" . $kolom, $row->v_lebar_kain_akhir)
        //             ->setCellValue("I" . $kolom, number_format($row->v_jumlah_roll,4))
        //             ->setCellValue("J" . $kolom, $row->n_tambah_panjang)
        //             ->setCellValue("K" . $kolom, $row->n_panjang_bis)
        //             ->setCellValue("L" . $kolom, number_format($row->v_panjang_bis,4))
        //             /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
        //         $sheet2
        //             ->getActiveSheet()
        //             ->duplicateStyle(
        //                 $sharedStyle2,
        //                 "A" . $kolom . ":L" . $kolom
        //             );
        //         $kolom++;
        //         $no++;
        //     }
        // }

        // // check point sheet2

        // $sheet3
        //     ->createSheet()
        //     ->setTitle("Konversi Material")
        //     ->getStyle("B2")
        //     ->getAlignment()
        //     ->applyFromArray([
        //         "horizontal" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        //         "vertical" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //         "textRotation" => 0,
        //         "wrapText" => true,
        //     ]);

        // $sheet3
        //     ->getDefaultStyle()
        //     ->getFont()
        //     ->setName("Calibri")
        //     ->setSize(9);
        // // foreach (range("A", "G") as $columnID) {
        // //     $sheet3
        // //         ->getActiveSheet()
        // //         ->getColumnDimension($columnID)
        // //         ->setAutoSize(true);
        // // }
        // $sheet3->getActiveSheet()->mergeCells("A1:H3");
        // /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        // $sheet3->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:H3");
        // /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        // $sheet3
        //     ->setActiveSheetIndex(3)
        //     ->setCellValue("A1", "KONVERSI MATERIAL")
        //     ->setCellValue("A5", "No")
        //     ->setCellValue("B5", "Kode Barang")
        //     ->setCellValue("C5", "Nama Barang")
        //     ->setCellValue("D5", "Satuan Produksi")
        //     ->setCellValue("E5", "Operator")
        //     ->setCellValue("F5", "Faktor")
        //     ->setCellValue("G5", "Satuan Pembelian")
        //     ->setCellValue("H5", "Di Pakai Pembelian");
        // $sheet3->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:H5");

        // $kolom = 6;
        // $no = 1;
        // if ($detail->num_rows() > 0) {
        //     foreach ($detail->result() as $row) {

        //         $sheet3
        //             ->setActiveSheetIndex(3)
        //             ->setCellValue("A" . $kolom, $no)
        //             ->setCellValue("B" . $kolom, $row->i_material)
        //             ->setCellValue("C" . $kolom, $row->e_material_name)
        //             ->setCellValue("D" . $kolom, $row->e_satuan_name)
        //             ->setCellValue("E" . $kolom, $row->e_operator)
        //             ->setCellValue("F" . $kolom, number_format($row->n_faktor,4))
        //             ->setCellValue("G" . $kolom, $row->e_satuan_name_konversi)
        //             ->setCellValue("H" . $kolom, $row->f_default)
        //             /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
        //         $sheet3
        //             ->getActiveSheet()
        //             ->duplicateStyle(
        //                 $sharedStyle2,
        //                 "A" . $kolom . ":H" . $kolom
        //             );
        //         $kolom++;
        //         $no++;
        //     }
        // }

        // // START OF REDAKSI
        // $query_redaksi = $this->mmaster->data_export_redaksi();
        // $sheet_redaksi
        //     ->createSheet()
        //     ->setTitle("Marker")
        //     ->getStyle("B2")
        //     ->getAlignment()
        //     ->applyFromArray([
        //         "horizontal" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        //         "vertical" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //         "textRotation" => 0,
        //         "wrapText" => true,
        //     ]);

        // $sheet_redaksi
        //     ->getDefaultStyle()
        //     ->getFont()
        //     ->setName("Calibri")
        //     ->setSize(9);
        // // foreach (range("A", "O") as $columnID) {
        // //     $sheet_redaksi
        // //         ->getActiveSheet()
        // //         ->getColumnDimension($columnID)
        // //         ->setAutoSize(true);
        // // }
        // $sheet_redaksi->getActiveSheet()->mergeCells("A1:S3");
        // /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        // $sheet_redaksi->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:S3");
        // /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        // $sheet_redaksi
        //     ->setActiveSheetIndex(4)
        //     ->setCellValue("A1", "MARKER")
        //     ->setCellValue("A5", "No")
        //     ->setCellValue("B5", "Kode Produk")
        //     ->setCellValue("C5", "Nama Produk")
        //     ->setCellValue("D5", "Warna")
        //     ->setCellValue("E5", "Kode Material")
        //     ->setCellValue("F5", "Nama Material")
        //     ->setCellValue("G5", "Group")
        //     ->setCellValue("H5", "Bagian")
        //     ->setCellValue("I5", "Gelar")
        //     ->setCellValue("J5", "Set")
        //     ->setCellValue("K5", "Ukuran Bisbisan")
        //     ->setCellValue("L5", "Kebutuhan Bisbisan (Per Satuan Bisbisan)")
        //     ->setCellValue("M5", "Jenis Potong")
        //     ->setCellValue("N5", "Lebar Kain Awal")
        //     ->setCellValue("O5", "Kebutuhan Bisbisan (Per 1 Meter Bahan)")
        //     ->setCellValue("P5", "Kebutuhan Bisbisan (Per 1 PCS Produk)")
        //     ->setCellValue("Q5", "Jasa Proses")
        //     ->setCellValue("R5", "Kebutuhan Dalam 1 PCS Produk")
        //     ->setCellValue("S5", "Satuan");

        // //$sheet_redaksi->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setHeight(30);

        // $sheet_redaksi->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:S5");
        // $sheet_redaksi->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
        // $sheet_redaksi->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setWrapText(true);

        // $kolom = 6;
        // $no = 1;
        // if ($query_redaksi->num_rows() > 0) {
        //     foreach ($query_redaksi->result() as $row) {

        //         $sheet_redaksi
        //             ->setActiveSheetIndex(4)
        //             ->setCellValue("A" . $kolom, $no)
        //             ->setCellValue("B" . $kolom, $row->i_product_wip)
        //             ->setCellValue("C" . $kolom, $row->e_product_wipname)
        //             ->setCellValue("D" . $kolom, $row->e_color_name)
        //             ->setCellValue("E" . $kolom, $row->i_material)
        //             ->setCellValue("F" . $kolom, $row->e_material_name)
        //             ->setCellValue("G" . $kolom, $row->e_nama_group_barang)
        //             ->setCellValue("H" . $kolom, $row->e_bagian)
        //             ->setCellValue("I" . $kolom, $row->v_gelar)
        //             ->setCellValue("J" . $kolom, $row->v_set)
        //             ->setCellValue("K" . $kolom, $row->n_bisbisan)
        //             ->setCellValue("L" . $kolom, $row->v_bisbisan)
        //             ->setCellValue("M" . $kolom, $row->jenis_potong)
        //             ->setCellValue("N" . $kolom, $row->v_lebar_kain_awal)
        //             ->setCellValue("O" . $kolom, $row->v_panjang_bis_bahan)
        //             ->setCellValue("P" . $kolom, $row->v_panjang_bis_produk)
        //             ->setCellValue("Q" . $kolom, $row->e_type_makloon_name)
        //             ->setCellValue("R" . $kolom, $row->total)
        //             ->setCellValue("S" . $kolom, $row->e_satuan_name)

        //             /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
        //         $sheet_redaksi
        //             ->getActiveSheet()
        //             ->duplicateStyle(
        //                 $sharedStyle2,
        //                 "A" . $kolom . ":S" . $kolom
        //             );
        //         $kolom++;
        //         $no++;
        //     }
        // }
        // // END OF REDAKSI



        // // START OF PANEL
        // $query_panel = $this->mmaster->data_export_panel();
        // $sheet_panel
        //     ->createSheet()
        //     ->setTitle("Panel")
        //     ->getStyle("B2")
        //     ->getAlignment()
        //     ->applyFromArray([
        //         "horizontal" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        //         "vertical" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //         "textRotation" => 0,
        //         "wrapText" => true,
        //     ]);

        // $sheet_panel
        //     ->getDefaultStyle()
        //     ->getFont()
        //     ->setName("Calibri")
        //     ->setSize(9);

        // $sheet_panel->getActiveSheet()->mergeCells("A1:R3");
        // /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        // $sheet_panel->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:R3");
        // /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */

        // $sheet_panel
        //     ->setActiveSheetIndex(5)
        //     ->setCellValue("A1", "PANEL")
        //     ->setCellValue("A5", "No")
        //     ->setCellValue("B5", "Kode Produk")
        //     ->setCellValue("C5", "Nama Produk")
        //     ->setCellValue("D5", "Warna")
        //     ->setCellValue("E5", "Series")
        //     ->setCellValue("F5", "Kode Material")
        //     ->setCellValue("G5", "Nama Material")
        //     ->setCellValue("H5", "Kode Panel")
        //     ->setCellValue("I5", "Bagian")
        //     ->setCellValue("J5", "Qty Penyusun")
        //     ->setCellValue("K5", "Panjang (CM)")
        //     ->setCellValue("L5", "Lebar (CM)")
        //     ->setCellValue("M5", "Panjang Gelaran (CM)")
        //     ->setCellValue("N5", "Lebar Gelaran (CM)")
        //     ->setCellValue("O5", "Hasil Gelaran (Set)")
        //     ->setCellValue("P5", "Efficiency Marker")
        //     ->setCellValue("Q5", "Print")
        //     ->setCellValue("R5", "Bordir");

        // //$sheet_panel->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setHeight(30);

        // $sheet_panel->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:R5");
        // $sheet_panel->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
        // $sheet_panel->getActiveSheet()->getStyle('A1:R5')->getAlignment()->setWrapText(true);


        // $kolom = 6;
        // $no = 1;
        // if ($query_panel->num_rows() > 0) {
        //     foreach ($query_panel->result() as $row) {

        //         $sheet_panel
        //             ->setActiveSheetIndex(5)
        //             ->setCellValue("A" . $kolom, $no)
        //             ->setCellValue("B" . $kolom, $row->i_product_wip)
        //             ->setCellValue("C" . $kolom, $row->e_product_wipname)
        //             ->setCellValue("D" . $kolom, $row->e_color_name)
        //             ->setCellValue("E" . $kolom, $row->e_series_name)
        //             ->setCellValue("F" . $kolom, $row->i_material)
        //             ->setCellValue("G" . $kolom, $row->e_material_name)
        //             ->setCellValue("H" . $kolom, $row->i_panel)
        //             ->setCellValue("I" . $kolom, $row->bagian)
        //             ->setCellValue("J" . $kolom, $row->n_qty_penyusun)
        //             ->setCellValue("K" . $kolom, $row->n_panjang_cm)
        //             ->setCellValue("L" . $kolom, $row->n_lebar_cm)
        //             ->setCellValue("M" . $kolom, $row->n_panjang_gelar)
        //             ->setCellValue("N" . $kolom, $row->n_lebar_gelar)
        //             ->setCellValue("O" . $kolom, $row->n_hasil_gelar)
        //             ->setCellValue("P" . $kolom, $row->n_efficiency)
        //             ->setCellValue("Q" . $kolom, $row->print)
        //             ->setCellValue("R" . $kolom, $row->bordir)

        //             /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
        //         $sheet_panel
        //             ->getActiveSheet()
        //             ->duplicateStyle(
        //                 $sharedStyle2,
        //                 "A" . $kolom . ":R" . $kolom
        //             );
        //         $kolom++;
        //         $no++;
        //     }
        // }

        // END OF PANEL



        // START OF Gabungan
        $query_gabungan = $this->mmaster->data_export_gabungan();
        $sheet_produk->getActiveSheet()->setTitle("Gabungan");
        // $sheet_gabungan
        //     ->createSheet()
        //     ->setTitle("Gabungan")
        //     ->getStyle("B2")
        //     ->getAlignment()
        //     ->applyFromArray([
        //         "horizontal" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        //         "vertical" =>
        //             \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //         "textRotation" => 0,
        //         "wrapText" => true,
        //     ]);

        $sheet_gabungan
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);

        $sheet_gabungan->getActiveSheet()->mergeCells("A1:R3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet_gabungan->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:R3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */

        $sheet_gabungan
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "GABUNGAN MARKER & PANEL")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Produk")
            ->setCellValue("C5", "Nama Produk")
            ->setCellValue("D5", "Warna")
            ->setCellValue("E5", "Size")
            ->setCellValue("F5", "Series")
            ->setCellValue("G5", "Kode Material")
            ->setCellValue("H5", "Nama Material")
            ->setCellValue("I5", "Gelar Redaksi (CM)")
            ->setCellValue("J5", "Set Redaksi")
            ->setCellValue("K5", "Kode Panel")
            ->setCellValue("L5", "Bagian")
            ->setCellValue("M5", "QTY Penyusun")
            ->setCellValue("N5", "Panjang (CM)")
            ->setCellValue("O5", "Lebar (CM)")
            ->setCellValue("P5", "Gelar Panel (CM)")
            ->setCellValue("Q5", "Set Panel")
            ->setCellValue("R5", "Cutting")
            ->setCellValue("S5", "MARKER");

        //$sheet_panel->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setHeight(30);

        $sheet_gabungan->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:S5");
        $spreadsheet->getActiveSheet()->freezePane('A6');
        $sheet_gabungan->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
        $sheet_gabungan->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setWrapText(true);


        $kolom = 6;
        $kolom_awal = 6;
        $no = 1;
        if ($query_gabungan->num_rows() > 0) {
            foreach ($query_gabungan->result() as $row) {

                $sheet_gabungan
                    ->setActiveSheetIndex(0)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_product_wip)
                    ->setCellValue("C" . $kolom, $row->e_product_wipname)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->i_size)
                    ->setCellValue("F" . $kolom, $row->e_style_name)
                    ->setCellValue("G" . $kolom, $row->i_material)
                    ->setCellValue("H" . $kolom, $row->e_material_name)
                    ->setCellValue("I" . $kolom, $row->v_gelar)
                    ->setCellValue("J" . $kolom, $row->v_set)
                    ->setCellValue("K" . $kolom, $row->i_panel)
                    ->setCellValue("K" . $kolom, $row->bagian)
                    ->setCellValue("M" . $kolom, $row->n_qty_penyusun)
                    ->setCellValue("N" . $kolom, $row->n_panjang_cm)
                    ->setCellValue("O" . $kolom, $row->n_lebar_cm)
                    ->setCellValue("P" . $kolom, $row->n_panjang_gelar)
                    ->setCellValue("Q" . $kolom, $row->n_hasil_gelar)
                    ->setCellValue("R" . $kolom, $row->note_cutting)
                    ->setCellValue("S" . $kolom, $row->e_marker_name)

                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;

                $kolom++;
                $no++;
            }
        }
        $sheet_gabungan
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A6".":S" . ($kolom-1)
                    );

        // END OF GABUNGAN

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Master_Data_Gabungan_" . date('Ymd_His') . ".xlsx";
        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
        /* }else{
            echo "<center><h1> Tidak Ada Data :(</h1></center>";
        } */
    }

    /** download template */
    public function export_3()
    {
        // ini_set('memory_limit', -1);
        ini_set('max_execution_time', 0);


        $spreadsheet = new Spreadsheet();
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $sharedStyle1->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "DFF1D0"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle11->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "f7a19a"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle2->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                /* 'top'    => ['borderStyle' => Border::BORDER_THIN],
                 'bottom' => ['borderStyle' => Border::BORDER_THIN], */
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStylex->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                /* 'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN] */
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStyle3->applyFromArray([
            "font" => [
                "name" => "Times New Roman",
                "bold" => true,
                "italic" => false,
                "size" => 12,
            ],
            "alignment" => [
                "horizontal" => Alignment::HORIZONTAL_CENTER,
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // START OF Gabungan
        $query = $this->mmaster->data_export_template();
        $spreadsheet->getActiveSheet()->setTitle("Template");

        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);

        $spreadsheet->getActiveSheet()->mergeCells("A1:AA1");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:AA1");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */

        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "Template Master Redaksi")
            ->setCellValue("A2", "i_product_wip")
            ->setCellValue("B2", "e_product_wipname")
            ->setCellValue("C2", "e_color_name")
            ->setCellValue("D2", "kode_size")
            ->setCellValue("E2", "i_material")
            ->setCellValue("F2", "e_material_name")
            ->setCellValue("G2", "e_satuan_name")
            ->setCellValue("H2", "id_redaksi")
            ->setCellValue("I2", "id_company")
            ->setCellValue("J2", "id_product_wip")
            ->setCellValue("K2", "id_material")
            ->setCellValue("L2", "e_bagian")
            ->setCellValue("M2", "v_gelar")
            ->setCellValue("N2", "v_set")
            ->setCellValue("O2", "v_bisbisan")
            ->setCellValue("P2", "id_bisbisan")
            ->setCellValue("Q2", "f_status")
            ->setCellValue("R2", "d_entry")
            ->setCellValue("S2", "f_cutting")
            ->setCellValue("T2", "id_type_makloon")
            ->setCellValue("U2", "f_kain_utama")
            ->setCellValue("V2", "f_budgeting")
            ->setCellValue("W2", "f_status_kirim_produksi")
            ->setCellValue("X2", "id_marker")
            ->setCellValue("Y2", "f_marker_utama")
            ->setCellValue("Z2", "f_jahit")
            ->setCellValue("AA2", "f_packing")
            ->setCellValue("AB2", "e_marker_name");

        //$sheet_panel->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setHeight(30);

        // $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:P5");
        // $spreadsheet->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
        // $spreadsheet->getActiveSheet()->getStyle('A1:P5')->getAlignment()->setWrapText(true);


        $kolom = 3;
        $no = 1;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {

                $spreadsheet
                    ->setActiveSheetIndex(0)
                    ->setCellValue("A" . $kolom, $row->i_product_wip)
                    ->setCellValue("B" . $kolom, $row->e_product_wipname)
                    ->setCellValue("C" . $kolom, $row->e_color_name)
                    ->setCellValue("D" . $kolom, $row->i_size)
                    ->setCellValue("E" . $kolom, $row->i_material)
                    ->setCellValue("F" . $kolom, $row->e_material_name)
                    ->setCellValue("G" . $kolom, $row->e_satuan_name)
                    ->setCellValue("H" . $kolom, $row->id_redaksi)
                    ->setCellValue("I" . $kolom, $row->id_company)
                    ->setCellValue("J" . $kolom, $row->id_product_wip)
                    ->setCellValue("K" . $kolom, $row->id_material)
                    ->setCellValue("L" . $kolom, $row->e_bagian)
                    ->setCellValue("M" . $kolom, $row->v_gelar)
                    ->setCellValue("N" . $kolom, $row->v_set)
                    ->setCellValue("O" . $kolom, $row->v_bisbisan)
                    ->setCellValue("P" . $kolom, $row->id_bisbisan)
                    ->setCellValue("Q" . $kolom, $row->f_status)
                    ->setCellValue("R" . $kolom, $row->d_entry)
                    ->setCellValue("S" . $kolom, $row->f_cutting)
                    ->setCellValue("T" . $kolom, $row->id_type_makloon)
                    ->setCellValue("U" . $kolom, $row->f_kain_utama)
                    ->setCellValue("V" . $kolom, $row->f_budgeting)
                    ->setCellValue("W" . $kolom, $row->f_status_kirim_produksi)
                    ->setCellValue("X" . $kolom, $row->id_marker)
                    ->setCellValue("Y" . $kolom, $row->f_marker_utama)
                    ->setCellValue("Z" . $kolom, $row->f_jahit)
                    ->setCellValue("AA" . $kolom, $row->f_packing)
                    ->setCellValue("AB" . $kolom, $row->e_marker_name);

                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;

                $kolom++;
                $no++;
            }
        }
        // $spreadsheet
        //             ->getActiveSheet()
        //             ->duplicateStyle(
        //                 $sharedStyle2,
        //                 "A3".":P" . ($kolom-1)
        //             );

        /** autofilter */
        $spreadsheet->getActiveSheet()->setAutoFilter("A2:AA2");

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Master_Data_Template_" . date('Ymd_His') . ".xlsx";
        // header("Content-Type: application/vnd.ms-excel");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
    }

    /** import */
    public function import()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Import " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'marker'     => $this->db->get_where('tr_marker',['f_status'=>'t']),
        );

        $this->Logger->write('Membuka Menu Import ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformupload', $data);
    }

    public function import_rnd()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Import " . $this->global['title'] . " (RND)",
            'title_list' => 'List ' . $this->global['title'],
            'marker'     => $this->db->get_where('tr_marker',['f_status'=>'t']),
        );

        $this->Logger->write('Membuka Menu Import ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformupload_rnd', $data);
    }

    public function download_template()
    {
        $spreadsheet = new Spreadsheet();
        /** sheet utama */
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "Kode Barang")
            ->setCellValue("B1", "Warna")
            ->setCellValue("C1", "Size")
            ->setCellValue("D1", "Kode Material")
            ->setCellValue("E1", "Bagian")
            ->setCellValue("F1", "Panjang Gelaran")
            ->setCellValue("G1", "Set")
            ->setCellValue("H1", "Kebutuhan Bis-bisan")
            ->setCellValue("I1", "Ukuran Bis-bisan")
            ->setCellValue("J1", "Tipe Makloon")
            ->setCellValue("K1", "Kain Utama")
            ->setCellValue("L1", "Dibudgetkan")
            ->setCellValue("M1", "Jahit")
            ->setCellValue("N1", "Packing")
            ->setCellValue("O1", "Marker")
            ->setCellValue("P1", "Marker Utama");

        // contoh input
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("A2", "CONTOH")
            ->setCellValue("B2", "TIDAK ADA")
            ->setCellValue("C2", "ALL Size")
            ->setCellValue("D2", "M1234")
            ->setCellValue("E2", "Baris ini boleh dihapus")
            ->setCellValue("F2", "100")
            ->setCellValue("G2", "1")
            ->setCellValue("H2", "4")
            ->setCellValue("I2", "3 - Lurus")
            ->setCellValue("J2", "AUTOCUTTER,JAHIT")
            ->setCellValue("K2", "TRUE")
            ->setCellValue("L2", "TRUE")
            ->setCellValue("M2", "FALSE")
            ->setCellValue("N2", "FALSE")
            ->setCellValue("O2", "A")
            ->setCellValue("P2", "FALSE");

        foreach (range('A', 'P') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            // $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setWidth(10);
            // $spreadsheet->getActiveSheet()->getStyle($columnID. '10')->getAlignment()->setWrapText(true);
        }

        /** sheet produk */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Produk");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "ID Barang")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Barang")
            ->setCellValue("D1", "Warna")
            ->setCellValue("E1", "Size");

        $highest_row_product = 2;

        foreach (range('A', 'E') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        /** @array_ dipakai untuk cell data validasi */
        $array_warna = [];
        $array_size = [];
        $array_bisbisan = [];

        $query = $this->mmaster->get_list_product($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $row->id_product_wip)
                    ->setCellValue("B" . $kolom, $row->i_product_base)
                    ->setCellValue("C" . $kolom, $row->e_product_basename)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->e_size_name);

                $array_warna[] = $row->e_color_name;
                $array_size[] = $row->e_size_name;

                $kolom++;
            }
            $highest_row_product = $kolom -1;

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }

        /** sheet material */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Material");

        $sheet
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "ID Material")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Material");

        foreach (range('A', 'C') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $highest_row_material = 2;

        $query = $this->mmaster->get_list_material($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $row->id_material)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name);

                $kolom++;
            }
            $highest_row_material = $kolom -1;

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }

        /** sheet Bis-bisan */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Bisbisan");

        $sheet
            ->setActiveSheetIndex(3)
            ->setCellValue("A1", "ID Bis-bisan")
            ->setCellValue("B1", "ID Material")
            ->setCellValue("C1", "Nama Material")
            ->setCellValue("D1", "Jenis Potong")
            ->setCellValue("E1", "Ukuran Bis-bisan")
            ->setCellValue("F1", "Lebar Kain")
            ->setCellValue("G1", "Concat");

        foreach (range('A', 'G') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $highest_row_bisbisan = 1;

        $query = $this->mmaster->get_list_bisbisan($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(3)
                    ->setCellValue("A" . $kolom, $row->id_bisbisan)
                    ->setCellValue("B" . $kolom, $row->id_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->e_jenis_potong)
                    ->setCellValue("E" . $kolom, $row->n_bisbisan)
                    ->setCellValue("F" . $kolom, $row->v_lebar_kain_awal)
                    ->setCellValue("G" . $kolom, "$row->n_bisbisan - $row->e_jenis_potong");

                $array_bisbisan[] = "$row->n_bisbisan - $row->e_jenis_potong";

                $kolom++;
            }
            $highest_row_bisbisan = $kolom -1;

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }

        /** sheet makloon */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Makloon");

        $sheet
            ->setActiveSheetIndex(4)
            ->setCellValue("A1", "ID Makloon")
            ->setCellValue("B1", "Makloon")
            ->setCellValue("C1", "Info:")
            ->setCellValue("C2", "Untuk pengisisan pada worksheet, jika makloon lebih dari satu maka gunakan tanda koma (,) sebagai pemisah.")
            ->setCellValue("C3", "Contoh: AUTOCUTTER,JAHIT");

        foreach (range('A', 'B') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_makloon($this->id_company);
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $_makloon = str_replace("MAKLOON", "", $row->e_type_makloon_name);
                $_makloon = trim($_makloon);

                $sheet
                    ->setActiveSheetIndex(4)
                    ->setCellValue("A" . $kolom, $row->id_type_makloon)
                    ->setCellValue("B" . $kolom, $_makloon);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }

        /** sheet color */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Color");

        $sheet->setActiveSheetIndex(5)->setCellValue("A1", "Warna");
        $array_warna = array_unique(array_map(function($item) {
            return $item;
        }, $array_warna));

        $highest_row_color = 2;
        if (!empty($array_warna)) {
            $kolom = 2;
            foreach ($array_warna as $color) {
                $sheet
                    ->setActiveSheetIndex(5)
                    ->setCellValue("A" . $kolom, $color);

                $kolom++;
            }
            $highest_row_color = $kolom -1;

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }

        /** sheet size */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Size");

        $sheet->setActiveSheetIndex(6)->setCellValue("A1", "Size");
        $array_size = array_unique(array_map(function($item) {
            return $item;
        }, $array_size));

        $highest_row_size = 2;
        if (!empty($array_size)) {
            $kolom = 2;
            foreach ($array_size as $color) {
                $sheet
                    ->setActiveSheetIndex(6)
                    ->setCellValue("A" . $kolom, $color);

                $kolom++;
            }
            $highest_row_size = $kolom -1;

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }

        /** sheet referensi bisbisan */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("RBisbisan");

        $sheet->setActiveSheetIndex(7)->setCellValue("A1", "Bis-bisan");
        $array_bisbisan = array_unique(array_map(function($item) {
            return $item;
        }, $array_bisbisan));

        $highest_row_bisbisan = 2;
        if (!empty($array_bisbisan)) {
            $kolom = 2;
            foreach ($array_bisbisan as $bis) {
                $sheet
                    ->setActiveSheetIndex(7)
                    ->setCellValue("A" . $kolom, $bis);

                $kolom++;
            }
            $highest_row_bisbisan = $kolom -1;

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }

        /** kembali ke sheet awal */
        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();

        // validasi bis-bisan
        $bisbisan_sheet = 'RBisbisan';
        $sourceRange = $bisbisan_sheet . '!$A$2:$A$' . $highest_row_bisbisan;

        $bisbisanValidation = new DataValidation();
        $bisbisanValidation->setType(DataValidation::TYPE_LIST);
        $bisbisanValidation->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $bisbisanValidation->setAllowBlank(true);
        $bisbisanValidation->setShowInputMessage(true);
        $bisbisanValidation->setShowErrorMessage(true);
        $bisbisanValidation->setShowDropDown(true);
        $bisbisanValidation->setFormula1($sourceRange);

        $column_ukuran_bisbisan = 'I2:I65536';
        if ($highest_row_bisbisan >= 2) {
            $sheet->setDataValidation($column_ukuran_bisbisan, $bisbisanValidation);
        }

        // validasi true false
        $dataValidation = new DataValidation();
        $dataValidation->setType(DataValidation::TYPE_LIST);
        $dataValidation->setErrorStyle(DataValidation::STYLE_STOP);
        $dataValidation->setAllowBlank(false);
        $dataValidation->setShowDropDown(true);
        $dataValidation->setFormula1('"TRUE,FALSE"');

        $markerValidation = new DataValidation();
        $markerValidation->setType(DataValidation::TYPE_LIST);
        $markerValidation->setErrorStyle(DataValidation::STYLE_STOP);
        $markerValidation->setAllowBlank(false);
        $markerValidation->setShowDropDown(true);
        $markerValidation->setFormula1('"A,B,C,D,E"');

        // Apply the data validation to the cell
        $column_kain_utama = 'K2:K65536';
        $column_dibudgetkan = 'L2:L65536';
        $column_jahit = 'M2:M65536';
        $column_packing = 'N2:N65536';
        $column_marker = 'O2:O65536';
        $column_marker_utama = 'P2:P65536';
        $sheet->setDataValidation($column_kain_utama, $dataValidation);
        $sheet->setDataValidation($column_dibudgetkan, $dataValidation);
        $sheet->setDataValidation($column_jahit, $dataValidation);
        $sheet->setDataValidation($column_packing, $dataValidation);
        $sheet->setDataValidation($column_marker, $markerValidation);
        $sheet->setDataValidation($column_marker_utama, $dataValidation);

        // Create a DataValidation object for numeric values
        $decimalValidation = new DataValidation();
        $decimalValidation->setType(DataValidation::TYPE_DECIMAL);
        $decimalValidation->setErrorStyle(DataValidation::STYLE_STOP);
        $decimalValidation->setAllowBlank(false);
        $decimalValidation->setShowInputMessage(true);
        $decimalValidation->setShowErrorMessage(true);
        $decimalValidation->setErrorTitle('Input error');
        $decimalValidation->setError('Only decimal numbers are allowed!');
        $decimalValidation->setPromptTitle('Allowed input');
        $decimalValidation->setPrompt('Only decimal numbers are allowed in this cell.');
        $decimalValidation->setFormula1('0'); // Minimum value (inclusive)
        $decimalValidation->setFormula2('1000000');

        // Apply the numeric data validation to the range
        $column_panjang_gelaran = 'F2:F65536';
        $column_set = 'G2:G65536';
        $column_kebutuhan_bisbisan = 'H2:H65536';
        $sheet->setDataValidation($column_panjang_gelaran, $decimalValidation);
        $sheet->setDataValidation($column_set, $decimalValidation);
        $sheet->setDataValidation($column_kebutuhan_bisbisan, $decimalValidation);

        // create data validation by references
        $product_sheet = 'Produk';
        $sourceRange = $product_sheet . '!$B$2:$B$' . $highest_row_product;

        $dataValidation = new DataValidation();
        $dataValidation->setType(DataValidation::TYPE_LIST);
        $dataValidation->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $dataValidation->setAllowBlank(false);
        $dataValidation->setShowInputMessage(true);
        $dataValidation->setShowErrorMessage(true);
        $dataValidation->setShowDropDown(true);
        $dataValidation->setFormula1($sourceRange);

        $column_product = 'A2:A65536';
        $sheet->setDataValidation($column_product, $dataValidation);

        // validasi warna
        $color_sheet = 'Color';
        $sourceRange = $color_sheet . '!$A$2:$A$' . $highest_row_color;
        $colorValidation = new DataValidation();
        $colorValidation->setType(DataValidation::TYPE_LIST);
        $colorValidation->setErrorStyle(DataValidation::STYLE_STOP);
        $colorValidation->setAllowBlank(false);
        $colorValidation->setShowDropDown(true);
        $colorValidation->setFormula1($sourceRange);
        $column_warna = 'B2:B65536';
        $sheet->setDataValidation($column_warna, $colorValidation);

        // validasi size
        $size_sheet = 'Size';
        $sourceRange = $size_sheet . '!$A$2:$A$' . $highest_row_size;
        $dataValidation = new DataValidation();
        $dataValidation->setType(DataValidation::TYPE_LIST);
        $dataValidation->setErrorStyle(DataValidation::STYLE_STOP);
        $dataValidation->setAllowBlank(false);
        $dataValidation->setShowDropDown(true);
        $dataValidation->setFormula1($sourceRange);
        $column_warna = 'C2:C65536';
        if (!empty($array_size)) {
            $sheet->setDataValidation($column_warna, $dataValidation);
        }

        // validasi material
        $material_sheet = 'Material';
        $sourceRange = $material_sheet . '!$B$2:$B$' . $highest_row_material;

        $dataValidation = new DataValidation();
        $dataValidation->setType(DataValidation::TYPE_LIST);
        $dataValidation->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $dataValidation->setAllowBlank(false);
        $dataValidation->setShowInputMessage(true);
        $dataValidation->setShowErrorMessage(true);
        $dataValidation->setShowDropDown(true);
        $dataValidation->setFormula1($sourceRange);

        $column_material = 'D2:D65536';
        $sheet->setDataValidation($column_material, $dataValidation);

        $writer = new Xls($spreadsheet);
        $nama_file = "Template_import_redaksi_2025.xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
    }

    public function upload_template_validation()
    {
        $config = array(
            'upload_path'   => "./import/fcproduksi/",
            'allowed_types' => "xls",
            'file_name'     => "UPLOAD_FILE_MUTASI_STOK.xls",
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("userfile")) {
            echo 'error: '. $this->upload->display_errors()();
            return;
        }

        $inputFileName = $config['upload_path'] . $config['file_name'];
        $spreadsheet   = IOFactory::load($inputFileName);

        /** sheet references product */
        $array_product = [];
        $sheet = $spreadsheet->getSheet(1);
        $spreadsheet->setActiveSheetIndex(1);
        $hrow = $sheet->getHighestDataRow('A');
        for ($i = 2; $i <= $hrow; $i++) {
            $_product = [
                           "id" => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $i)->getFormattedValue())),
                           "i_product_base" => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $i)->getFormattedValue())),
                           "e_color_name" => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $i)->getFormattedValue())),
                           "e_size" => trim(strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $i)->getFormattedValue()))
                        ];
            $array_product[] = $_product;
        }

        /** sheet references material */
        $array_material = [];
        $sheet = $spreadsheet->getSheet(2);
        $spreadsheet->setActiveSheetIndex(2);
        $hrow = $sheet->getHighestDataRow('A');
        for ($i = 2; $i <= $hrow; $i++) {
            $_material = [
                            "id" => strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $i)->getFormattedValue()),
                            "i_material" => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $i)->getFormattedValue()),
                        ];
            $array_material[] = $_material;
        }

        /** sheet references bis-bisan */
        $array_bisbisan = [];
        $sheet = $spreadsheet->getSheet(3);
        $spreadsheet->setActiveSheetIndex(3);
        $hrow = $sheet->getHighestDataRow('A');
        for ($i = 2; $i <= $hrow; $i++) {
            $_bisbisan = [
                            "id" => strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $i)->getFormattedValue()),
                            "id_material" => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $i)->getFormattedValue()),
                            "e_jenis_potong" => strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $i)->getFormattedValue()),
                            "v_bisbisan" => strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $i)->getFormattedValue()),
                            'concat' => strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $i)->getFormattedValue()),
                        ];
            $array_bisbisan[] = $_bisbisan;
        }

        /** sheet references makloon */
        $array_type_makloon = [];
        $sheet = $spreadsheet->getSheet(4);
        $spreadsheet->setActiveSheetIndex(4);
        $hrow = $sheet->getHighestDataRow('A');
        for ($i = 2; $i <= $hrow; $i++) {
            $_type_makloon = [
                "id" => strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $i)->getformattedValue()),
                "name" => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $i)->getformattedValue()),
            ];
            $array_type_makloon[] = $_type_makloon;
        }

        /** check apakah input bernilai true atau false */
        $is_valid_true_false = function ($param) {
            return ($param == '1' or (int) $param == 1 or strtolower($param) == 'true' or strtolower($param) == 'false') or $param == '';
        };

        /** get ID of Abjad marker */
        $id_of_abjad_marker = function($char) {
            $map = [
                'a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5
            ];

            $char = strtolower($char);
            return $map[$char] ?? null; // null if not found
        };


        /** sheet working */
        $sheet = $spreadsheet->getSheet(0);
        $spreadsheet->setActiveSheetIndex(0);
        $hrow = $sheet->getHighestDataRow('A');

        $data_valid = [];
        $data_invalid = [];

        /** cek baris contoh */
        $start = 2;
        $is_contoh = strtoupper($spreadsheet->getActiveSheet()->getCell('A2')->getValue()) == 'CONTOH';
        if ($is_contoh) {
            $start = 3;
        }

        for ($n = $start; $n <= $hrow; $n++) {
            $i_product = trim(strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $n)->getFormattedValue()));
            $e_warna = trim(strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue()));
            $e_size = trim(strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue()));

            $i_material = trim(strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue()));
            $e_bagian = trim(strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue()));

            $v_gelar = strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue());
            $v_set = strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue());

            $v_bisbisan = strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue());
            $jenis_potong = strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue());

            $input_type_makloon = strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue());

            $f_kain_utama = strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getFormattedValue());
            $f_budgeting = strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getFormattedValue());
            $f_jahit = strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getFormattedValue());
            $f_packing = strtoupper($spreadsheet->getActiveSheet()->getCell('N' . $n)->getFormattedValue());
            $e_marker = strtoupper($spreadsheet->getActiveSheet()->getCell('O' . $n)->getFormattedValue());
            $f_marker_utama = strtoupper($spreadsheet->getActiveSheet()->getCell('P' . $n)->getFormattedValue());

            $item = [
                'i_product' => $i_product,
                'e_warna' => $e_warna,
                'e_size' => $e_size,
                'e_bagian' => $e_bagian,
                'v_gelar' => $v_gelar,
                'v_set' => $v_set,
                'i_material' => $i_material,
                'v_bisbisan' => $v_bisbisan,
                'jenis_potong' => $jenis_potong,
                'f_kain_utama' => $f_kain_utama,
                'f_budgeting' => $f_budgeting,
                'f_jahit' => $f_jahit,
                'f_packing' => $f_packing,
                'input_type_makloon' => $input_type_makloon,
                'id_type_makloon' => '{}',
                'e_marker' => $e_marker,
                'f_marker_utama' => $f_marker_utama,
            ];
            if ($i_product == '' or $e_warna == '' or $e_size == '') {
                $item['error'] = 'Kode/Warna/Size produk tidak valid';
                $data_invalid[] = $item;

                continue;
            }

            // check product
            $params = [
                'i_product_base' => $i_product,
                'e_color_name' => $e_warna,
                'e_size' => $e_size
            ];
            $id_product = $this->search_id($array_product, $params);

            if ($id_product == '' or $id_product == null) {
                $item['error'] = 'ID Product tidak ditemukan';
                $data_invalid[] = $item;
                continue;
            }

            $item['id_product_wip'] = $id_product;


            // check material
            $params = [
                'i_material' => $i_material
            ];
            $id_material = $this->search_id($array_material, $params);

            if ($id_material == '' or $id_material == null) {
                $item['error'] = 'ID Material tidak ditemukan';
                $data_invalid[] = $item;
                continue;
            }
            $item['id_material'] = $id_material;

            // check panjang gelaran & set
            $count_invalid = 0;
            $count_invalid += (float) $v_gelar >= 0 ? 0 : 1;
            $count_invalid += (float) $v_set >= 0 ? 0 : 1;

            if ($count_invalid >=1) {
                $item['error'] = 'Panjang gelaran/Set tidak valid';
                $data_invalid[] = $item;
                continue;
            }

            /**
             * check bis-bisan valid
             * valid jika tidak kosong dan bernilai "LURUS" atau "SERONG"
             *
             */

            $item['id_bisbisan'] = 'NULL';
            $item['v_bisbisan'] = 'NULL';
            if ($jenis_potong != '' and (
                strpos(strtolower($jenis_potong), 'lurus') !== false
                or strpos(strtolower($jenis_potong), 'serong') !== false
            )) {
                $params = [
                    'id_material' => $id_material,
                    'concat' => $jenis_potong,
                ];

                $id_bisbisan = $this->search_id($array_bisbisan, $params);

                if ($id_bisbisan != '' and $id_bisbisan != null) {
                    $item['id_bisbisan'] = $id_bisbisan;
                    $item['v_bisbisan'] = $v_bisbisan;
                }
            }

            /** check tipe makloon */
            $_id_type_makloon = [];
            if ($input_type_makloon != '' and $input_type_makloon != null) {
                $is_makloon_valid = true;
                /** validasi nama makloon */
                $input_type_makloon = explode(",", $input_type_makloon);
                foreach ($input_type_makloon as $type_makloon) {
                    $params = [
                        'name' => strtoupper($type_makloon)
                    ];
                    $result_id = $this->search_id($array_type_makloon, $params);

                    if ($result_id != '' and $result_id != null) {
                        $_id_type_makloon[] = $result_id;
                    } else {
                        $is_makloon_valid = false;
                        break; // break dari iterasi tipe makloon
                    }
                }

                if ($is_makloon_valid == false) {
                    $item['error'] = 'ID Makloon tidak valid';
                    $data_invalid[] = $item;
                    continue;
                }
            }
            $_id_type_makloon = join(",", $_id_type_makloon);
            $item['id_type_makloon'] = '{'.$_id_type_makloon.'}';

            /** input bertipe boolean */
            $item['f_kain_utama'] = $is_valid_true_false($f_kain_utama) && (strtolower($f_kain_utama) == 'true' or $f_kain_utama == '1') ? 't' : 'f';
            $item['f_budgeting'] = $is_valid_true_false($f_budgeting) && (strtolower($f_budgeting) == 'true' or $f_budgeting == '1') ? 't' : 'f';
            $item['f_jahit'] = $is_valid_true_false($f_jahit) && (strtolower($f_jahit) == 'true' or $f_jahit == '1') ? 't' : 'f';
            $item['f_packing'] = $is_valid_true_false($f_packing) && (strtolower($f_packing) == 'true' or $f_packing == '1') ? 't' : 'f';
            $item['e_marker'] = $id_of_abjad_marker($e_marker);
            $item['f_marker_utama'] = $is_valid_true_false($f_marker_utama) && (strtolower($f_marker_utama) == 'true' or $f_marker_utama == '1') ? 't' : 'f';

            $data_valid[] = $item;
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured',
            'data' => [
                // 'valid' => $data_valid,
                'invalid' => $data_invalid
            ]
        ];

        if (!empty($data_valid)) {
            $this->db->trans_begin();
            $this->mmaster->upload_redaksi($data_valid, $this->id_company);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model " . $this->db->error();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Redaksi, Company:' . $this->id_company );

                $affected_rows = $this->db->affected_rows();

                $response['status'] = 'success';
                $response['message'] = " Data updated successfully!";
            }
        }

        if (!empty($data_invalid)) {
            $response['data'] = [
                'invalid' => $data_invalid
            ];
        }

        /** response */
        echo json_encode($response);
    }

    private function search_id($data, $criteria) {
        $filteredData = array_filter($data, function ($item) use ($criteria) {
            foreach ($criteria as $key => $value) {
                if (!isset($item[$key]) || $item[$key] !== $value) {
                    return false;
                }
            }
            return true;
        });

        if (!empty($filteredData)) {
            // If there's a match, return the ID value
            $result = array_values($filteredData)[0];
            return $result['id'];
        }

        // Return null if no match is found
        return null;
    }

    public function export_1_xlsx()
    {
        ini_set('memory_limit', -1);
        ini_set('max_execution_time', 300);

        // remove old files
        $this->removeOldDownloadFile("Master_Data_", './export/') ;

        $query          = $this->mmaster->get_dataheader();
        $idmaterial     = $this->mmaster->get_dataheader()->result_array();
        $idmaterial     = array_column($idmaterial,"id");
        $idmaterial     = implode("','",$idmaterial);
        $detail         = $this->mmaster->get_datamaterial($idmaterial);
        $bisbisan       = $this->mmaster->get_databisbisan($idmaterial);
        $spreadsheet = new Spreadsheet();
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $sheet_produk = $spreadsheet;
        $sheet1 = $spreadsheet;
        $sheet2 = $spreadsheet;
        $sheet3 = $spreadsheet;
        $sheet_redaksi = $spreadsheet;
        $sheet_panel = $spreadsheet;
        $sheet_gabungan = $spreadsheet;

        $sharedStyle1->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "DFF1D0"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle11->applyFromArray([
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "color" => ["rgb" => "f7a19a"],
            ],
            "font" => [
                "name" => "Arial",
                "bold" => true,
                "italic" => false,
                "size" => 10,
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                "bottom" => ["borderStyle" => Border::BORDER_THIN],
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
        ]);

        $sharedStyle2->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                /* 'top'    => ['borderStyle' => Border::BORDER_THIN],
                 'bottom' => ['borderStyle' => Border::BORDER_THIN], */
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStylex->applyFromArray([
            "font" => [
                "name" => "Arial",
                "bold" => false,
                "italic" => false,
                "size" => 10,
            ],
            "borders" => [
                "top" => ["borderStyle" => Border::BORDER_THIN],
                /* 'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN] */
            ],
            "alignment" => [
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sharedStyle3->applyFromArray([
            "font" => [
                "name" => "Times New Roman",
                "bold" => true,
                "italic" => false,
                "size" => 12,
            ],
            "alignment" => [
                "horizontal" => Alignment::HORIZONTAL_CENTER,
                "vertical" => Alignment::VERTICAL_CENTER,
            ],
        ]);


        // START OF PRODUK

        $query_produk = $this->mmaster->data_export();
        $sheet_produk
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "L") as $columnID) {
        //     $sheet_produk
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet_produk->getActiveSheet()->setTitle("Master Produk");
        $sheet_produk->getActiveSheet()->mergeCells("A1:L3");
        /* $sheet_produk->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:L3");
        /* $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet_produk
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "MASTER PRODUK")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "ID")
            ->setCellValue("C5", "Kode Barang")
            ->setCellValue("D5", "Nama Barang")
            ->setCellValue("E5", "Warna")
            ->setCellValue("F5", "Size")
            ->setCellValue("G5", "Divisi")
            ->setCellValue("H5", "Kategori")
            ->setCellValue("I5", "Sub Kategori")
            ->setCellValue("J5", "Brand")
            ->setCellValue("K5", "Series")
            ->setCellValue("L5", "Kategori Penjualan")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:L5");
        /* $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle11, "I5");
        $sheet_produk
            ->setActiveSheetIndex(0)
            ->setCellValue("K2", "KATEGORI PENJUALAN")
            ->setCellValue("K5", "ID Kategori")
            ->setCellValue("L5", "Nama Kategori");
        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle1, "L5");
        $sheet_produk->getActiveSheet()->duplicateStyle($sharedStyle11, "K5"); */



        $kolom = 6;
        $no = 1;
        if ($query_produk->num_rows() > 0) {
            foreach ($query_produk->result() as $row) {
                $data = $this->db
                    ->query(
                        "SELECT string_agg(e_class_name,', ') AS name FROM tr_class_product"
                    )
                    ->row()->name;
                $sheet = $sheet_produk->getActiveSheet();
                $validation = $sheet->getCell("L".$kolom)->getDataValidation();
                $validation
                    ->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST)
                    ->setFormula1('"' . $data . '"')
                    ->setAllowBlank(false)
                    ->setShowDropDown(true)
                    ->setShowInputMessage(true)
                    ->setPromptTitle("Note")
                    ->setPrompt("Must select one from the drop down options.")
                    ->setShowErrorMessage(true)
                    ->setErrorStyle(
                        \PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP
                    )
                    ->setErrorTitle("Invalid option")
                    ->setError("Select one from the drop down list.");

                $sheet_produk
                    ->setActiveSheetIndex(0)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->id)
                    ->setCellValue("C" . $kolom, $row->i_product_base)
                    ->setCellValue("D" . $kolom, $row->e_product_basename)
                    ->setCellValue("E" . $kolom, $row->e_color_name)
                    ->setCellValue("F" . $kolom, $row->i_size)
                    ->setCellValue("G" . $kolom, $row->e_nama_divisi)
                    ->setCellValue("H" . $kolom, $row->e_nama_kelompok)
                    ->setCellValue("I" . $kolom, $row->e_type_name)
                    ->setCellValue("J" . $kolom, $row->brand)
                    ->setCellValue("K" . $kolom, $row->series)
                    ->setCellValue("L" . $kolom, $row->e_class_name)
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $sheet_produk
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":L" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }

        $sheet->setDataValidation("L6:L" . $kolom, $validation);
        $sheet_produk
            ->getActiveSheet()
            ->duplicateStyle($sharedStylex, "A" . $kolom . ":L" . $kolom);
        // END OF PRODUK

        // ->getActiveSheet()
        $sheet1
        ->createSheet()
        ->setTitle("Master Material & Spare part")
        ->getStyle("B2")
        ->getAlignment()
        ->applyFromArray([
            "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            "textRotation" => 0,
            "wrapText" => true,
        ]);

        $sheet1
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "J") as $columnID) {
        //     $sheet1
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet1->getActiveSheet()->mergeCells("A1:I3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet1->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:I3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet1
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "MATERIAL & SPARE PART")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Satuan")
            ->setCellValue("E5", "Sub Kategori")
            ->setCellValue("F5", "Kategori")
            ->setCellValue("G5", "Grup Barang")
            ->setCellValue("H5", "Supplier Utama")
            ->setCellValue("I5", "Tanggal Daftar")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $sheet1->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:I5");

        $kolom = 6;
        $no = 1;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {

                $sheet1
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->e_satuan_name)
                    ->setCellValue("E" . $kolom, $row->e_type_name)
                    ->setCellValue("F" . $kolom, $row->e_nama_kelompok)
                    ->setCellValue("G" . $kolom, $row->e_nama_group_barang)
                    ->setCellValue("H" . $kolom, $row->e_supplier_name)
                    ->setCellValue("I" . $kolom, $row->d_register)
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $sheet1
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":I" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }

        // check point sheet1

        $sheet2
            ->createSheet()
            ->setTitle("Master Bisbisan")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
            "horizontal" => Alignment::HORIZONTAL_CENTER,
            "vertical" => Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet2
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "M") as $columnID) {
        //     $sheet2
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet2->getActiveSheet()->mergeCells("A1:J3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:L3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet2
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "BISBISAN")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Ukuran Bisbisan")
            ->setCellValue("E5", "Lebar Kain")
            ->setCellValue("F5", "Jenis Potong")
            ->setCellValue("G5", "% Hilang Lebar Kain")
            ->setCellValue("H5", "Lebar Kain Jadi")
            ->setCellValue("I5", "Jml Roll")
            ->setCellValue("J5", "% Tambah Panjang Kain")
            ->setCellValue("K5", "Panjang Bisbisan")
            ->setCellValue("L5", "Panjang Bisbisan per 1m")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:L5");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "I5");
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("K2", "KATEGORI PENJUALAN")
            ->setCellValue("K5", "ID Kategori")
            ->setCellValue("L5", "Nama Kategori");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "L5");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle11, "K5"); */



        $kolom = 6;
        $no = 1;
        if ($bisbisan->num_rows() > 0) {
            foreach ($bisbisan->result() as $row) {

                $sheet2
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->n_bisbisan)
                    ->setCellValue("E" . $kolom, $row->v_lebar_kain_awal)
                    ->setCellValue("F" . $kolom, $row->e_jenis_potong)
                    ->setCellValue("G" . $kolom, $row->n_hilang_lebar)
                    ->setCellValue("H" . $kolom, $row->v_lebar_kain_akhir)
                    ->setCellValue("I" . $kolom, number_format($row->v_jumlah_roll,4))
                    ->setCellValue("J" . $kolom, $row->n_tambah_panjang)
                    ->setCellValue("K" . $kolom, $row->n_panjang_bis)
                    ->setCellValue("L" . $kolom, number_format($row->v_panjang_bis,4))
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $sheet2
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":L" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }

        // check point sheet2

        $sheet3
            ->createSheet()
            ->setTitle("Konversi Material")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
            "horizontal" => Alignment::HORIZONTAL_CENTER,
            "vertical" => Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet3
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "G") as $columnID) {
        //     $sheet3
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet3->getActiveSheet()->mergeCells("A1:H3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet3->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:H3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet3
            ->setActiveSheetIndex(3)
            ->setCellValue("A1", "KONVERSI MATERIAL")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Satuan Produksi")
            ->setCellValue("E5", "Operator")
            ->setCellValue("F5", "Faktor")
            ->setCellValue("G5", "Satuan Pembelian")
            ->setCellValue("H5", "Di Pakai Pembelian");
        $sheet3->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:H5");

        $kolom = 6;
        $no = 1;
        if ($detail->num_rows() > 0) {
            foreach ($detail->result() as $row) {

                $sheet3
                    ->setActiveSheetIndex(3)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name)
                    ->setCellValue("D" . $kolom, $row->e_satuan_name)
                    ->setCellValue("E" . $kolom, $row->e_operator)
                    ->setCellValue("F" . $kolom, $row->n_faktor)
                    ->setCellValue("G" . $kolom, $row->e_satuan_name_konversi)
                    ->setCellValue("H" . $kolom, $row->f_default)
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $sheet3
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":H" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }

        // START OF REDAKSI
        $query_redaksi = $this->mmaster->data_export_redaksi();
        $sheet_redaksi
            ->createSheet()
            ->setTitle("Marker")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
            "horizontal" => Alignment::HORIZONTAL_CENTER,
            "vertical" => Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet_redaksi
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        // foreach (range("A", "O") as $columnID) {
        //     $sheet_redaksi
        //         ->getActiveSheet()
        //         ->getColumnDimension($columnID)
        //         ->setAutoSize(true);
        // }
        $sheet_redaksi->getActiveSheet()->mergeCells("A1:T3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet_redaksi->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:T3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $sheet_redaksi
            ->setActiveSheetIndex(4)
            ->setCellValue("A1", "MARKER")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Produk")
            ->setCellValue("C5", "Nama Produk")
            ->setCellValue("D5", "Warna")
            ->setCellValue("E5", "Size")
            ->setCellValue("F5", "Kode Material")
            ->setCellValue("G5", "Nama Material")
            ->setCellValue("H5", "Group")
            ->setCellValue("I5", "Bagian")
            ->setCellValue("J5", "Gelar")
            ->setCellValue("K5", "Set")
            ->setCellValue("L5", "Ukuran Bisbisan")
            ->setCellValue("M5", "Kebutuhan Bisbisan (Per Satuan Bisbisan)")
            ->setCellValue("N5", "Jenis Potong")
            ->setCellValue("O5", "Lebar Kain Awal")
            ->setCellValue("P5", "Kebutuhan Bisbisan (Per 1 Meter Bahan)")
            ->setCellValue("Q5", "Kebutuhan Bisbisan (Per 1 PCS Produk)")
            ->setCellValue("R5", "Jasa Proses")
            ->setCellValue("S5", "Kebutuhan Dalam 1 PCS Produk")
            ->setCellValue("T5", "Satuan");

        //$sheet_redaksi->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setHeight(30);

        $sheet_redaksi->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:T5");
        $sheet_redaksi->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
        $sheet_redaksi->getActiveSheet()->getStyle('A1:T5')->getAlignment()->setWrapText(true);

        $kolom = 6;
        $no = 1;
        if ($query_redaksi->num_rows() > 0) {
            foreach ($query_redaksi->result() as $row) {

                $sheet_redaksi
                    ->setActiveSheetIndex(4)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_product_wip)
                    ->setCellValue("C" . $kolom, $row->e_product_wipname)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->i_size)
                    ->setCellValue("F" . $kolom, $row->i_material)
                    ->setCellValue("G" . $kolom, $row->e_material_name)
                    ->setCellValue("H" . $kolom, $row->e_nama_group_barang)
                    ->setCellValue("I" . $kolom, $row->e_bagian)
                    ->setCellValue("J" . $kolom, $row->v_gelar)
                    ->setCellValue("K" . $kolom, $row->v_set)
                    ->setCellValue("L" . $kolom, $row->n_bisbisan)
                    ->setCellValue("M" . $kolom, $row->v_bisbisan)
                    ->setCellValue("N" . $kolom, $row->jenis_potong)
                    ->setCellValue("O" . $kolom, $row->v_lebar_kain_awal)
                    ->setCellValue("P" . $kolom, $row->v_panjang_bis_bahan)
                    ->setCellValue("Q" . $kolom, $row->v_panjang_bis_produk)
                    ->setCellValue("R" . $kolom, $row->e_type_makloon_name)
                    ->setCellValue("S" . $kolom, $row->total)
                    ->setCellValue("T" . $kolom, $row->e_satuan_name)

                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $sheet_redaksi
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":T" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }
        // END OF REDAKSI

        // START OF PANEL
        $query_panel = $this->mmaster->data_export_panel();
        $sheet_panel
            ->createSheet()
            ->setTitle("Panel")
            ->getStyle("B2")
            ->getAlignment()
            ->applyFromArray([
            "horizontal" => Alignment::HORIZONTAL_CENTER,
            "vertical" => Alignment::VERTICAL_CENTER,
                "textRotation" => 0,
                "wrapText" => true,
            ]);

        $sheet_panel
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);

        $sheet_panel->getActiveSheet()->mergeCells("A1:S3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:L3"); */
        $sheet_panel->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:S3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */

        $sheet_panel
            ->setActiveSheetIndex(5)
            ->setCellValue("A1", "PANEL")
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "Kode Produk")
            ->setCellValue("C5", "Nama Produk")
            ->setCellValue("D5", "Warna")
            ->setCellValue("E5", "Size")
            ->setCellValue("F5", "Series")
            ->setCellValue("G5", "Kode Material")
            ->setCellValue("H5", "Nama Material")
            ->setCellValue("I5", "Kode Panel")
            ->setCellValue("J5", "Bagian")
            ->setCellValue("K5", "Qty Penyusun")
            ->setCellValue("L5", "Panjang (CM)")
            ->setCellValue("M5", "Lebar (CM)")
            ->setCellValue("N5", "Panjang Gelaran (CM)")
            ->setCellValue("O5", "Lebar Gelaran (CM)")
            ->setCellValue("P5", "Hasil Gelaran (Set)")
            ->setCellValue("Q5", "Efficiency Marker")
            ->setCellValue("R5", "Print")
            ->setCellValue("S5", "Bordir");

        //$sheet_panel->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setHeight(30);

        $sheet_panel->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:S5");
        $sheet_panel->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
        $sheet_panel->getActiveSheet()->getStyle('A1:S5')->getAlignment()->setWrapText(true);


        $kolom = 6;
        $no = 1;
        if ($query_panel->num_rows() > 0) {
            foreach ($query_panel->result() as $row) {

                $sheet_panel
                    ->setActiveSheetIndex(5)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->i_product_wip)
                    ->setCellValue("C" . $kolom, $row->e_product_wipname)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->i_size)
                    ->setCellValue("F" . $kolom, $row->e_series_name)
                    ->setCellValue("G" . $kolom, $row->i_material)
                    ->setCellValue("H" . $kolom, $row->e_material_name)
                    ->setCellValue("I" . $kolom, $row->i_panel)
                    ->setCellValue("J" . $kolom, $row->bagian)
                    ->setCellValue("K" . $kolom, $row->n_qty_penyusun)
                    ->setCellValue("L" . $kolom, $row->n_panjang_cm)
                    ->setCellValue("M" . $kolom, $row->n_lebar_cm)
                    ->setCellValue("N" . $kolom, $row->n_panjang_gelar)
                    ->setCellValue("O" . $kolom, $row->n_lebar_gelar)
                    ->setCellValue("P" . $kolom, $row->n_hasil_gelar)
                    ->setCellValue("Q" . $kolom, $row->n_efficiency)
                    ->setCellValue("R" . $kolom, $row->print)
                    ->setCellValue("S" . $kolom, $row->bordir)

                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $sheet_panel
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":S" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }

        // END OF PANEL

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Master_Data_" . date('Ymd_His') . ".xlsx";
        $writer->save("./export/". $nama_file);

        header("Content-Type: application/vnd.ms-excel");
        // header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
        exit;
        /* }else{
            echo "<center><h1> Tidak Ada Data :(</h1></center>";
        } */
    }

    protected function removeOldDownloadFile($searchString, $path)
    {
        $directory = '/path/to/your/directory/';
        if ($path != null) {
            $directory = $path;
        }

        $files = scandir($directory); // Get all files in the directory

        foreach ($files as $file) {
            if (strpos($file, $searchString) !== false) { // Check if the filename contains the string
                $filePath = $directory . $file;
                if (is_file($filePath)) { // Ensure it's a file, not a directory
                    unlink($filePath); // Delete the file
                    echo "Deleted: $file\n";
                }
            }
        }
    }

    public function delete_item_detail()
    {
        $response = [
            'status' => 'error',
            'data' => []
        ];

        $id = $this->input->post('id');
        if ($id != null) {
            $this->mmaster->delete_item_detail($id);
            $response['status'] = 'success';
        }

        echo json_encode($response);
    }

    public function get_list_product_base_wip()
    {
        $filter = [];
        $q = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_list_product_base_wip($q);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $row) {
                $filter[] = array(
                    'id'   => $row->id_product_wip,
                    'text' => $row->i_product_base . ' - ' . $row->e_product_basename . ' - [' . $row->e_color_name . '] ' . $row->e_size_name,
                    'userdata' => $row
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function get_list_marker()
    {
        $filter = [];
        $q = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_list_marker($q);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_marker_name,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }


    public function upload_template_validation_rnd()
    {
        $config = array(
            'upload_path'   => "./import/fcproduksi/",
            'allowed_types' => "xls|xlsx",
            'file_name'     => "UPLOAD_REDAKSI_RND.xlsx",
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("userfile")) {
            echo 'error: '. $this->upload->display_errors()();
            return;
        }

        $inputFileName = $config['upload_path'] . $config['file_name'];

        require_once APPPATH . 'libraries/Excel_redaksi_reader.php';
        $reader = new Excel_redaksi_reader();
        $reader->load($inputFileName);

        /** data excel */
        $src_bahan_baku = $reader->extract_bahan_baku();
        $src_rincian_marker = $reader->extract_rincian_marker();
        $bahan_baku = $reader::mergeArraysByKeys($src_bahan_baku, $src_rincian_marker, ['kode_bahan_baku', 'panel']);
        $src_redaksi_bahan_baku = $reader::stringAggArray($bahan_baku, ['kode_bahan_baku', 'panjang_gelaran', 'hasil_gelaran'], 'panel');

        $acc_jahit = $reader->extract_acc_jahit();
        $acc_packing = $reader->extract_acc_packing();

        /** data untuk validasi */
        $data_material = $this->mmaster->get_list_material($this->id_company, $asArray=true);
        $result_bahan_baku = $reader->validasi_material($src_redaksi_bahan_baku, $data_material);

        $result_acc_jahit = $reader->validasi_material($acc_jahit, $data_material, $this->I_KODE_GROUP_BARANG_ACC_JAHIT);
        $result_acc_packing = $reader->validasi_material($acc_packing, $data_material, $this->I_KODE_GROUP_BARANG_ACC_PACKING);

        $result_panel = $reader->validasi_material($bahan_baku, $data_material);


        /** response */
        $response = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                'redaksi' => [
                    'bahan_baku' => $result_bahan_baku,
                    'acc_jahit' => $result_acc_jahit,
                    'acc_packing' => $result_acc_packing
                ],
                'panel' => $result_panel
            ]
        ];

        /** response */
        echo json_encode($response);
    }

    public function save_template_validation_rnd()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** header */
        $id_product = $this->input->post('id_product');
        $i_product = $this->input->post('i_product');
        $id_marker = $this->input->post('id_marker');
        $f_marker_utama = 'f';
        if (@$this->input->post('f_marker_utama') == 'on') {
            $f_marker_utama = 't';
        }

        $this->db->trans_begin();

        if ($f_marker_utama == 't') {
            /** jika marker utama, maka non aktifkan semua marker existing */
            $this->mmaster->set_marker_utama_non_aktif($this->id_company, $id_product);
        }

        /** redaksi, delete insert */
        $this->mmaster->delete_redaksi_by_product_wip($this->id_company, $id_product, $id_marker);

        $items = $this->input->post('items');
        foreach ($items as $item) {
            if ((int) @$item['id_material'] <= 0) {
                continue;
            }

            $panjang_gelaran = (float) str_replace(",", "", $item['panjang_gelaran']);
            $hasil_gelaran = (float) str_replace(",", "", $item['hasil_gelaran']);
            /* cek konversi satuan pemakaian
            satuan default dari template excel adalah CM
            */
            if (@strtolower($item['i_satuan_code']) == 'm') {
                $panjang_gelaran = (float) $panjang_gelaran / 100;
            }

            $id_type_makloon = '{}';
            if(count(@$item['id_type_makloon'] ?? []) >= 1) {
                $id_type_makloon = '{';
                $id_type_makloon .= join(',', $item['id_type_makloon']);
                $id_type_makloon .= '}';
            }

            $_upload = [
                'id_product_wip' => $id_product,
                'id_material' => $item['id_material'],
                'e_bagian' => $item['panel'],
                'v_gelar' => $panjang_gelaran,
                'v_set' => $hasil_gelaran,
                'id_bisbisan' => null,
                'v_bisbisan' => 0,
                'id_type_makloon' => $id_type_makloon,
                'f_kain_utama' => (@$item['f_kain_utama'] == 'on') ? 't' : 'f',
                'f_budgeting' => (@$item['f_budgeting'] == 'on') ? 't' : 'f',
                'f_jahit' => (@$item['f_jahit'] == 'on') ? 't' : 'f',
                'f_packing' => (@$item['f_packing'] == 'on') ? 't' : 'f',
                'f_cutting' => 'f',
                'f_marker_utama' => $f_marker_utama,
                'id_marker' => $id_marker
            ];
            $this->mmaster->upload_redaksi_rnd($_upload, $this->id_company);
        }

        /** panel */
        $this->mmaster->insert_update_header_panel($id_product, $e_remark='', $this->id_company, $id_marker);
        $this->mmaster->delete_panel_by_product_wip($id_product, $id_marker);

        $items_panel = $this->input->post('items_panel');
        foreach ($items_panel as $item) {
            if ((int) @$item['id_material'] <= 0) {
                continue;
            }

            $id_material = $item['id_material'];
            $bagian = $item['panel'];
            $e_remark = '';
            $i_panel = $item['i_kode_panel'];
            $n_qty_penyusun = (float) str_replace(",", "",  $item['panel_qty']);
            $n_panjang_cm = (float) str_replace(",", "",  $item['panel_panjang_cm']);
            $n_lebar_cm = (float) str_replace(",", "",  $item['panel_lebar_cm']);
            $f_status = 't';

            $f_print = 'f';
            if (@$item['f_print'] == 'on') {
                $f_print = 't';
            }

            $f_bordir = 'f';
            if (@$item['f_border'] == 'on') {
                $f_bordir = 't';
            }

            $n_panjang_gelar = (float) str_replace(",", "", $item['panjang_gelaran']);
            $n_lebar_gelar = (float) str_replace(",", "", $item['lebar_gelaran']);
            $n_hasil_gelar = (float) str_replace(",", "", $item['hasil_gelaran']);
            $n_qty_per_gelar = (float) str_replace(",", "", $item['qty_dalam_1_gelaran']);
            $n_efficiency = (float) str_replace(",", "", $item['efficiency_marker']);
            $f_khusus_pengadaan = 'f';

            $this->mmaster->insert_item_panel(
                $id_product,
                $id_material,
                $bagian,
                $e_remark,
                $i_panel,
                $n_qty_penyusun,
                $n_panjang_cm,
                $n_lebar_cm,
                $f_status, $f_print, $f_bordir,
                $n_panjang_gelar, $n_lebar_gelar, $n_hasil_gelar, $n_qty_per_gelar, $n_efficiency,
                $f_khusus_pengadaan, $id_marker
            );
        }

        if ($this->db->trans_status() === False) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode' => $i_product
            );
            $this->Logger->write('Upload Data Redaksi & Panel RND ' . $this->global['title'] . ' id Kode WIP : ' . $i_product);
        }

        $this->load->view('pesan', $data);
    }

    public function generate_hpp()
    {
        /* *check role generate */
        $data = check_role($this->i_menu, 11);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $response = [
            'status' => 'false',
            'message' => 'Unknown error',
            'data' => []
        ];

        $id_product_wip = $this->uri->segment(4);
        $id_marker = $this->uri->segment(5);

        if ($id_product_wip && $id_marker) {
            $this->mmaster->generate_hpp($id_product_wip, $id_marker);

            $response['status'] = true;
            $response['message'] = "Success";
            $response['data'] = [];
        }

        echo json_encode($response);
    }

    public function generate_hpp_all()
    {
        /** hanya MIS */
        if ($this->i_departement != 1) {
            redirect(base_url(), 'refresh');
        }

        if (@$this->input->post('process') == 1
            &&
            $this->input->post('id_process') != null
        ) {
            return $this->generate_hpp_all_process($this->input->post('id_process'));
        }

        if (
            @$this->input->post('monitoring') == 1
            &&
            $this->input->post('id_process') != null
        ) {
            return $this->generate_hpp_all_monitoring($this->input->post('id_process'));
        }

        /* generate id process untuk unique trigger */
        $timestamp = dechex(time()); // 8 chars
        $random = substr(bin2hex(random_bytes(2)), 0, 2); // 2 extra chars
        $id_process = $timestamp . $random;

        $total_row = $this->mmaster->generate_hpp_all_process_get_total_row() ?? 0;

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'marker'     => $this->db->get_where('tr_marker',['f_status'=>'t']),
            'id_process' => $id_process,
            'total_row' => $total_row
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformgenerate_hpp_all', $data);
    }

    private function generate_hpp_all_process($id_process = null)
    {
        $CI =& get_instance();

        // 🔓 RELEASE SESSION LOCK ASAP
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        // Optional: allow script to continue even if client disconnects
        ignore_user_abort(true);
        set_time_limit(0);

        // 🔥 Run heavy process
        $CI->mmaster->generate_hpp_all_process($id_process);

        // ✅ Response (fast response pattern)
        $response = [
            'status' => true,
            'message' => 'processing generate hpp all',
            'data' => [
                'id_process' => $id_process,
                'status' => 'done',
            ]
        ];

        echo json_encode($response);
    }

    private function generate_hpp_all_monitoring($id_process)
    {
        $response = [
            'status' => true,
            'message' => 'monitoring generate hpp all process',
            'data' => [
                'id_process' => $id_process,
                'status' => 'monitoring',
                'current_row' => 1
            ]
        ];

        $query = $this->mmaster->generate_hpp_all_monitoring($id_process);
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $data_json = json_decode($result->data_json, true);
            $current_row = $data_json['data']['last_row'];
            $response['data']['current_row'] = $current_row;

            $total_row = $this->mmaster->generate_hpp_all_process_get_total_row();
            if ($current_row >= $total_row) {
                $response['message'] = 'done ' . $total_row . ' - ' . $current_row ;
            }

        }

        echo json_encode($response);
    }

}
/* End of file Cform.php */
