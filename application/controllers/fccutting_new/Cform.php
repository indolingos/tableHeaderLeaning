<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;

use function PHPSTORM_META\map;

/* use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\IOFactory; */

class Cform extends CI_Controller
{

    /*----------  Created By A  ----------*/

    public $global = array();
    public $i_menu = '2090100';

    public function __construct()
    {
        parent::__construct();

        /*----------  Cek Session Di Helper  ----------*/
        cek_session();

        /*----------  Cek Menu Di Helper  ----------*/
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /*----------  Deklarasi Session, Folder dan Nama / Judul Menu  ----------*/
        $this->company          = $this->session->id_company;
        $this->departement      = $this->session->i_departement;
        $this->username         = $this->session->username;
        $this->level            = $this->session->i_level;
        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->global['title']  = $data[0]['e_menu'];

        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];

        /*----------  Load Model Lama ----------*/
        $this->load->model('fccutting/Mmaster_old', 'mmaster_old');

        /*----------  Load Model  ----------*/
        $this->load->model($this->global['folder'] . '/mmaster', 'mmaster');

        /*----------  Load Librabry  ----------*/
        $this->load->library('fungsi');

        /* var_dump($this->uri->segment(1)); */
    }

    /*----------  DEFAULT CONTROLLERS  ----------*/

    public function index()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-01-' . date('Y');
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

    /*----------  DAFTAR DATA  ----------*/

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

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto);
    }

    /*----------  REDIRECT LIST REFERENSI  ----------*/

    public function indexx()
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

        $this->load->view($this->global['folder'] . '/vformlistreferensi', $data);
    }

    /*----------  DAFTAR DATA REFERENSI  ----------*/

    public function datareferensi()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        echo $this->mmaster->datareferensi($this->global['folder'], $this->i_menu, $dfrom, $dto);
    }

    /*----------  PROSES DATA  ----------*/

    public function prosesdata()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = $this->input->post('d_from', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('d_to', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        $tahun = '';
        $bulan = '';
        $periode  = [];
        $schedule = [];
        $jml = (int)$this->input->post('jml', true);
        if ($jml > 0) {
            for ($i = 1; $i <= $jml; $i++) {
                $check = $this->input->post('chk' . $i, true);
                if ($check == 'on') {
                    $id_schedule = $this->input->post('id' . $i, true);
                    $i_periode   = $this->input->post('i_periode' . $i, true);
                    $tahun       = $this->input->post('tahun' . $i, true);
                    $bulan       = $this->input->post('bulan' . $i, true);
                    // var_dump($i_periode, $tahun, $bulan);
                    array_push($periode, $i_periode);
                    array_push($schedule, $id_schedule);
                }
            }
        }
        $periode     = array_unique($periode);
        $schedule    = array_unique($schedule);
        // $id_periode  = implode(",", $periode);
        $id_schedule  = implode(",", $schedule);
        // $id_schedule = "'" . implode("', '", $schedule) . "'";

        // var_dump($periode[0]);

        if (count($periode) == 1) {
            $data = array(
                'folder'     => $this->global['folder'],
                'title'      => "Tambah " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'id'         => $id_schedule,
                'id_schedule' => encrypt_url($id_schedule),
                'dfrom'      => $dfrom,
                'dto'        => $dto,
                'tahun'      => $tahun,
                'bulan'      => $bulan,
                'bagian'     => $this->mmaster->bagian()->result(),
                'datadetail' => $this->mmaster->datadetail(substr($periode[0], 0, 4), substr($periode[0], 4, 2), $id_schedule)->result(),
                // 'datadetail' => $this->mmaster->datadetail($this->uri->segment(4))->result(),
                // 'datadetaill'=> $this->mmaster->datadetaill($this->uri->segment(4))->result(),
                // 'bisbisan'   => $this->mmaster->datadetailbisbisan($this->uri->segment(4))->result(),
                'number'     => "FC-" . date('ym') . "-1234",
                'cek'        => $this->mmaster->cek_gifset()->num_rows(),
            );
            $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vformadd', $data);
        } else {
            echo
            '<script>
                swal({
                    title: "Maaf :(",
                    text: "Periode Schedule Tidak Boleh Beda!",
                    showConfirmButton: true,
                    type: "error",
                    },function(){
                        show("' . $this->global['folder'] . '/cform/indexx/' . $dfrom . '/' . $dto . '","#main");
                    });
            </script>';
        }
    }

    public function view_report()
    {
        $periode = str_replace("-", "", $this->input->post('i_periode'));

        $template = $this->db->query(
            "SELECT string_agg(DISTINCT id::varchar, ',') AS id
            FROM tm_fccutting_new
            WHERE i_periode = '$periode'
            AND id_company = '$this->id_company'
            AND i_status NOT IN ('5','9','4')"
        )->row();

        $query = $this->mmaster->detailmaterial($template->id);

        $data = [];
        $no   = 1;

        foreach ($query->result() as $row) {

            $hitung = ($row->v_gelar > 0)
                ? ($row->n_quantity / $row->v_gelar)
                : 0;

            $data[] = [
                'no'                => $no++,
                'i_document'        => $row->i_document,
                'i_product_wip'     => $row->i_product_wip,
                'e_product_wipname' => $row->e_product_wipname,
                'e_color_name'      => $row->e_color_name,
                'n_fc_cutting'      => $row->n_fc_cutting,
                'i_material'        => $row->i_material,
                'e_material_name'   => $row->e_material_name,
                'e_satuan_name'     => $row->e_satuan_name,
                'e_bagian'          => $row->e_bagian,
                'v_gelar'           => $row->v_gelar,
                'v_set'             => $row->v_set,
                'hitung'            => formatRoundOrInt($hitung),
                'n_quantity'        => $row->n_quantity,
                'n_quantity_sisa'   => $row->n_quantity_sisa,
                'stb_material'      => $row->stb_material,
            ];
        }

        echo json_encode([
            'data' => $data
        ]);
    }

    public function view_report_detail()
    {
        $id = $this->input->post('id');

        if (!$id) {
            echo json_encode([
                'status'  => false,
                'message' => 'ID tidak ditemukan'
            ]);
            return;
        }

        /* ===========================
     * Header Dokumen
     * =========================== */

        $header = $this->db->select("
            id,
            i_document,
            to_char(d_document,'DD-MM-YYYY') AS d_document,
            i_periode,
            i_status,
            e_remark
        ")
            ->from('tm_fccutting_new')
            ->where('id', $id)
            ->get()
            ->row();


        /* ===========================
     * Detail Forecast (Sheet 1)
     * =========================== */

        $forecast = [];

        $query = $this->mmaster->edititembase($id);

        $no = 1;

        foreach ($query->result() as $row) {

            $forecast[] = [

                'no'                              => $no++,

                'i_product_wip'                   => $row->i_product_wip,

                'e_product_wipname'               => $row->e_product_wipname,

                'e_color_name'                    => $row->e_color_name,

                'e_size_remark'                   => $row->e_size_remark,

                'n_sisa_schedule_berjalan'        => $row->n_sisa_schedule_berjalan,

                'n_stock_pengadaan'               => $row->n_stock_pengadaan,

                'n_stock_pengesetan'              => $row->n_stock_pengesetan,

                'n_sisa_permintaan_cutting'       => $row->n_sisa_permintaan_cutting,

                'n_kondisi_stock'                 => $row->n_kondisi_stock,

                'n_schedule_jahit'                => $row->n_schedule_jahit,

                'n_fc_produksi_perhitungan'       => @$row->n_fc_produksi_perhitungan,

                'n_total_sisa'                    => $row->n_total_sisa,

                'n_qty_up'                        => $row->n_qty_up,

                'n_fc_cutting'                    => $row->n_fc_cutting,

                'n_fc_cutting_suggest_down'       => $row->n_fc_cutting_suggest_down,

                'n_fc_cutting_suggest_up'         => $row->n_fc_cutting_suggest_up,

                'e_remark'                        => $row->e_remark

            ];
        }


        /* ===========================
     * Detail Material (Sheet 2)
     * =========================== */

        $material = [];

        $query2 = $this->mmaster->detailmaterial($id);

        $no = 1;

        foreach ($query2->result() as $row) {

            $v_gelar = (float)$row->v_gelar;

            if ($v_gelar <= 0) {
                $v_gelar = 1;
            }

            $material[] = [

                'no'                => $no++,

                'i_product_wip'     => $row->i_product_wip,

                'e_product_wipname' => $row->e_product_wipname,

                'e_color_name'      => $row->e_color_name,

                'n_fc_cutting'      => $row->n_fc_cutting,

                'i_material'        => $row->i_material,

                'e_material_name'   => $row->e_material_name,

                'e_satuan_name'     => $row->e_satuan_name,

                'e_bagian'          => $row->e_bagian,

                'v_gelar'           => formatRoundOrInt($v_gelar),

                'v_set'             => $row->v_set,

                'jml_gelar'         => formatRoundOrInt($row->n_quantity / $v_gelar),

                'n_quantity'        => $row->n_quantity,

                'n_quantity_sisa'   => $row->n_quantity_sisa,

                'stb_material'      => $row->stb_material

            ];
        }


        echo json_encode([

            'status' => true,

            'header' => $header,

            'forecast' => $forecast,

            'material' => $material

        ]);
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

    /*----------  CEK KODE SUDAH ADA / BELUM  ----------*/

    public function cekkode()
    {
        if ($this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE))->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument          = $this->input->post('idocument', TRUE);
        $idreferensi        = $this->input->post('idforecast', TRUE);
        $iperiode           = $this->input->post('iperiode', TRUE);

        $ddocument          = $this->input->post('ddocument', TRUE);
        if ($ddocument     != "") {
            $ddocument      = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian            = $this->input->post('ibagian', TRUE);
        $eremark            = $this->input->post('eremark', TRUE);
        $jml                = $this->input->post('jml', TRUE);
        $jmlx               = $this->input->post('jmlx', TRUE);


        /* $a = $this->input->post('n_sisa_schedule_berjalan1');
        $b = $this->input->post('n_sisa_permintaan_cutting1');
        $c = $this->input->post('n_up_qty1');

        var_dump($_POST['n_fc_cutting1']);
        die; */

        if ($idocument != '' && $ddocument != '' && $ibagian != '' && $idreferensi != '' && $jml > 0) {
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
                /** Simpan Data Header */
                $this->mmaster->insertheader($id, $idocument, $ddocument, $ibagian, $idreferensi, $iperiode, $eremark);

                /** Simpan Data Detail Yang Barang Jadi */
                // for ($i = 1; $i <= $jml; $i++) {
                //     $id_product_wip                 = $this->input->post('id_product_wip' . $i, TRUE);
                //     $n_fc_perhitungan               = str_replace(",", "", $this->input->post('fc_produksi' . $i, TRUE));
                //     //$n_schedule_jahit               = str_replace(",", "", $this->input->post('schedule_jahit' . $i, TRUE));
                //     $n_schedule_jahit               = NULL;
                //     //$n_bahan_baku                   = str_replace(",", "", $this->input->post('bahan_baku' . $i, TRUE));
                //     $n_bahan_baku                   = NULL;
                //     //$n_sisa_schedule                = str_replace(",", "", $this->input->post('sisa_scedule' . $i, TRUE));
                //     $n_sisa_schedule                = NULL;
                //     //$n_stock_pengadaan              = str_replace(",", "", $this->input->post('n_stock_pengadaan' . $i, TRUE));
                //     $n_stock_pengadaan              = NULL;
                //     $n_stock_pengesetan             = str_replace(",", "", $this->input->post('n_stock_pengesetan' . $i, TRUE));
                //     //$n_pendingan_permintaan_cutting = str_replace(",", "", $this->input->post('pendingan_bulan_sebelumnya' . $i, TRUE));
                //     $n_pendingan_permintaan_cutting = NULL;
                //     //$n_kondisi_stock                = str_replace(",", "", $this->input->post('kondisi_stock' . $i, TRUE));
                //     $n_kondisi_stock                = NULL;
                //     $n_permintaan_cutting           = str_replace(",", "", $this->input->post('permintaan_cutting' . $i, TRUE));
                //     //$n_up_cutting                   = str_replace(",", "", $this->input->post('up_cutting' . $i, TRUE));
                //     $n_up_cutting                   = NULL;
                //     $n_fc_cutting                   = str_replace(",", "", $this->input->post('fc_cutting' . $i, TRUE));
                //     $e_remark                       = $this->input->post('remark' . $i, TRUE);
                //     if ($n_fc_perhitungan > 0 && ($id_product_wip != null || $id_product_wip != '')) {
                //         $this->mmaster->insertdetailbase($id, $id_product_wip, $n_fc_perhitungan, $n_schedule_jahit, $n_bahan_baku, $n_sisa_schedule, $n_stock_pengadaan, $n_stock_pengesetan, $n_pendingan_permintaan_cutting, $n_kondisi_stock, $n_permintaan_cutting, $n_up_cutting, $n_fc_cutting, $e_remark);
                //     }
                // }

                /** Simpan Data Detail */
                for ($i = 1; $i <= $jml; $i++) {
                    $id_product_wip = $this->input->post('id_product_wip' . $i, TRUE);
                    $n_sisa_schedule_berjalan = str_replace(",", "", $this->input->post('n_sisa_schedule_berjalan' . $i, TRUE));
                    $n_schedule_jahit = str_replace(",", "", $this->input->post('n_fc_produksi_perhitungan' . $i, TRUE));
                    // $n_stb_pengadaan = str_replace(",", "", $this->input->post('n_stb_pengadaan' . $i, TRUE));
                    $n_stb_pengadaan = null;
                    $n_stock_pengadaan = str_replace(",", "", $this->input->post('n_stock_pengadaan' . $i, TRUE));
                    $n_stock_pengesetan = str_replace(",", "", $this->input->post('n_stock_pengesetan' . $i, TRUE));
                    $n_sisa_permintaan_cutting = str_replace(",", "", $this->input->post('n_sisa_permintaan_cutting' . $i, TRUE));
                    $n_kondisi_stock = str_replace(",", "", $this->input->post('n_kondisi_stock' . $i, TRUE));
                    $n_fc_produksi_perhitungan = str_replace(",", "", $this->input->post('n_total_sisa' . $i, TRUE));
                    $n_up_cutting = str_replace(",", "", $this->input->post('n_up_qty' . $i, TRUE));
                    $n_fc_cutting = str_replace(",", "", $this->input->post('n_fc_cutting' . $i, TRUE));
                    $v_set = str_replace(",", "", $this->input->post('v_set' . $i, TRUE));
                    $n_jumlah_gelar = str_replace(",", "", $this->input->post('v_gelar' . $i, TRUE));
                    $n_total_sisa = str_replace(",", "", $this->input->post('n_total_sisa' . $i, TRUE));
                    $n_suggest1 = str_replace(",", "", $this->input->post('n_suggest1_' . $i, TRUE));
                    $n_suggest2 = str_replace(",", "", $this->input->post('n_suggest2_' . $i, TRUE));
                    $e_remark = $this->input->post('remark' . $i, TRUE);
                    $id_material = $this->input->post('id_material' . $i, TRUE);
                    if ($id_material == "") $id_material = null;
                    $n_fc_yang_dibutgetkan = str_replace(",", "", $this->input->post('n_fc_yang_dibutgetkan' . $i, TRUE));
                    $n_total_qty_kain_utama = str_replace(",", "", $this->input->post('n_total_qty_kain_utama' . $i, TRUE));
                    $check = $this->input->post('check_' . $i);
                    if ($n_fc_cutting > 0 && ($id_product_wip != null || $id_product_wip != '')) {
                        // var_dump($n_up_cutting, $n_fc_cutting);
                        if ($check == 'on') {
                            $this->mmaster->insert_detail(
                                $id,
                                $id_product_wip,
                                replace_coma($n_sisa_schedule_berjalan),
                                replace_coma($n_schedule_jahit),
                                replace_coma($n_stb_pengadaan),
                                replace_coma($n_stock_pengadaan),
                                replace_coma($n_stock_pengesetan),
                                replace_coma($n_sisa_permintaan_cutting),
                                replace_coma($n_kondisi_stock),
                                replace_coma($n_fc_produksi_perhitungan),
                                replace_coma($n_up_cutting),
                                replace_coma($n_fc_cutting),
                                $e_remark,
                                replace_coma($v_set),
                                replace_coma($n_jumlah_gelar),
                                $id_material,
                                replace_coma($n_fc_yang_dibutgetkan),
                                replace_coma($n_total_qty_kain_utama),
                                replace_coma($n_total_sisa),
                                replace_coma($n_suggest1),
                                replace_coma($n_suggest2)
                            );
                        }
                    }
                }
                // die;

                // /** Simpan Data Detail Yang Material */
                // for ($i = 1; $i <= $jml_item; $i++) {
                //     $id_material_item       = $this->input->post('id_material_item'.$i, TRUE);
                //     $i_satuan_konversi      = $this->input->post('i_satuan_konversi'.$i, TRUE);
                //     $nilai_kebutuhan_item   = str_replace(",","",$this->input->post('nilai_kebutuhan_item'.$i, TRUE));
                //     $nilai_mutasi           = str_replace(",","",$this->input->post('nilai_mutasi'.$i, TRUE));
                //     $nilai_budgeting        = str_replace(",","",$this->input->post('nilai_budgeting'.$i, TRUE));
                //     $nilai_estimasi         = str_replace(",","",$this->input->post('nilai_estimasi'.$i, TRUE));
                //     $nilai_op_sisa          = str_replace(",","",$this->input->post('nilai_op_sisa'.$i, TRUE));
                //     $ket                    = $this->input->post('ket'.$i, TRUE);
                //     $up                     = str_replace(",","",$this->input->post('up'.$i, TRUE));
                //     if ($nilai_budgeting > 0 && ($id_material_item!=null || $id_material_item!='')) {
                //         $this->mmaster->insertdetailmaterial($id,$idreferensi,$id_material_item,$nilai_kebutuhan_item,$nilai_mutasi,$nilai_budgeting,$i_satuan_konversi,$up,$ket,$nilai_estimasi,$nilai_op_sisa);
                //     }
                // }

                /** Simpan Data Detail Yang Gifset */
                // var_dump($jmlx);die;
                for ($j = 1; $j <= $jmlx; $j++) {
                    $id_barang_gifset       = $this->input->post('id_barang_gifset_' . $j, TRUE);
                    $n_schedule_gifset      = $this->input->post('n_schedule_gifset_' . $j, TRUE);
                    $e_remark_gifset        = $this->input->post('e_remark_gifset_' . $j, TRUE);
                    if ($n_schedule_gifset > 0 && ($id_barang_gifset != null || $id_barang_gifset != '')) {
                        $this->mmaster->insert_detail(
                            $id,
                            $id_barang_gifset,
                            0,
                            $n_schedule_gifset,
                            0,
                            0,
                            0,
                            0,
                            0,
                            $n_schedule_gifset,
                            0,
                            $n_schedule_gifset,
                            $e_remark_gifset,
                            0,
                            0,
                            0,
                            0,
                            0,
                            0,
                            0,
                            0
                        );
                    }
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

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititembase($this->uri->segment(4), $this->uri->segment(7))->result(),
            // 'datadetaill'=> $this->mmaster->edititemmaterial($this->uri->segment(4))->result(),
            // 'bisbisan'   => $this->mmaster->editdatadetailbisbisan($this->uri->segment(4))->result(),
            'number'     => "FC-" . date('ym') . "-123456",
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

        $id                 = $this->input->post('id', TRUE);
        $idocumentold       = $this->input->post('idocumentold', TRUE);
        $ibagianold         = $this->input->post('ibagianold', TRUE);

        $idocument          = $this->input->post('idocument', TRUE);
        $idreferensi        = $this->input->post('idforecast', TRUE);
        $iperiode           = $this->input->post('iperiode', TRUE);

        $ddocument          = $this->input->post('ddocument', TRUE);
        if ($ddocument     != "") {
            $ddocument      = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian            = $this->input->post('ibagian', TRUE);
        $eremark            = $this->input->post('eremark', TRUE);
        $jml                = $this->input->post('jml', TRUE);
        $n_up_cutting4      = $this->input->post('n_up_cutting4', TRUE);
        /* var_dump($n_up_cutting4);
        die; */


        if ($id != '' && $idocument != '' && $ddocument != '' && $ibagian != '' && $idreferensi != '' && $jml > 0) {
            $cekkode = $this->mmaster->cek_kode_edit($idocument, $ibagian, $idocumentold, $ibagianold);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $idocument,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                /** Update Header */
                $this->mmaster->updateheader($id, $idocument, $ddocument, $ibagian, $idreferensi, $iperiode, $eremark);

                /** Delete Item Sebelum Insert */
                //$this->mmaster->delete($id);

                /** Simpan Data Detail Yang Barang Jadi */
                /* for ($i = 1; $i <= $jml; $i++) {
                    $id_product_wip                 = $this->input->post('id_product_wip' . $i, TRUE);
                    $n_fc_perhitungan               = str_replace(",", "", $this->input->post('fc_produksi' . $i, TRUE));
                    $n_schedule_jahit               = str_replace(",", "", $this->input->post('schedule_jahit' . $i, TRUE));
                    $n_bahan_baku                   = str_replace(",", "", $this->input->post('bahan_baku' . $i, TRUE));
                    $n_sisa_schedule                = str_replace(",", "", $this->input->post('sisa_scedule' . $i, TRUE));
                    $n_stock_pengadaan              = str_replace(",", "", $this->input->post('n_stock_pengadaan' . $i, TRUE));
                    $n_stock_pengesetan             = str_replace(",", "", $this->input->post('n_stock_pengesetan' . $i, TRUE));
                    $n_pendingan_permintaan_cutting = str_replace(",", "", $this->input->post('pendingan_bulan_sebelumnya' . $i, TRUE));
                    $n_kondisi_stock                = str_replace(",", "", $this->input->post('kondisi_stock' . $i, TRUE));
                    $n_permintaan_cutting           = str_replace(",", "", $this->input->post('permintaan_cutting' . $i, TRUE));
                    $n_up_cutting                   = str_replace(",", "", $this->input->post('up_cutting' . $i, TRUE));
                    $n_fc_cutting                   = str_replace(",", "", $this->input->post('fc_cutting' . $i, TRUE));
                    $e_remark                       = $this->input->post('remark' . $i, TRUE);
                    if ($n_fc_perhitungan > 0 && ($id_product_wip != null || $id_product_wip != '')) {
                        $this->mmaster->updatedetailbase($id, $id_product_wip, $n_fc_perhitungan, $n_schedule_jahit, $n_bahan_baku, $n_sisa_schedule, $n_stock_pengadaan, $n_stock_pengesetan, $n_pendingan_permintaan_cutting, $n_kondisi_stock, $n_permintaan_cutting, $n_up_cutting, $n_fc_cutting, $e_remark);
                    }
                } */

                /* for ($i = 1; $i <= $jml; $i++) {
                    $id_product_wip = $this->input->post('id_product_wip' . $i, TRUE);
                    $n_sisa_schedule_berjalan = str_replace(",", "", $this->input->post('n_sisa_schedule_berjalan' . $i, TRUE));
                    $n_schedule_jahit = str_replace(",", "", $this->input->post('n_schedule_jahit' . $i, TRUE));
                    $n_stb_pengadaan = str_replace(",", "", $this->input->post('n_stb_pengadaan' . $i, TRUE));
                    $n_stock_pengadaan = str_replace(",", "", $this->input->post('n_stock_pengadaan' . $i, TRUE));
                    $n_stock_pengesetan = str_replace(",", "", $this->input->post('n_stock_pengesetan' . $i, TRUE));
                    $n_sisa_permintaan_cutting = str_replace(",", "", $this->input->post('n_sisa_permintaan_cutting' . $i, TRUE));
                    $n_kondisi_stock = str_replace(",", "", $this->input->post('n_kondisi_stock' . $i, TRUE));
                    $n_fc_produksi_perhitungan = str_replace(",", "", $this->input->post('n_fc_produksi_perhitungan' . $i, TRUE));
                    $n_up_cutting = str_replace(",", "", $this->input->post('n_up_cutting' . $i, TRUE));
                    $n_fc_cutting = str_replace(",", "", $this->input->post('n_fc_cutting' . $i, TRUE));
                    $e_remark = $this->input->post('remark' . $i, TRUE);
                    if ($n_fc_cutting > 0 && ($id_product_wip != null || $id_product_wip != '')) {
                        $this->mmaster->update_detail(
                            $id,
                            $id_product_wip,
                            $n_sisa_schedule_berjalan,
                            $n_schedule_jahit,
                            $n_stb_pengadaan,
                            $n_stock_pengadaan,
                            $n_stock_pengesetan,
                            $n_sisa_permintaan_cutting,
                            $n_kondisi_stock,
                            $n_fc_produksi_perhitungan,
                            $n_up_cutting,
                            $n_fc_cutting,
                            $e_remark
                        );
                    }
                } */
                for ($i = 1; $i <= $jml; $i++) {
                    $id_product_wip = $this->input->post('id_product_wip' . $i, TRUE);
                    $n_sisa_schedule_berjalan = str_replace(",", "", $this->input->post('n_sisa_schedule_berjalan' . $i, TRUE));
                    $n_schedule_jahit = str_replace(",", "", $this->input->post('n_fc_produksi_perhitungan' . $i, TRUE));
                    // $n_stb_pengadaan = str_replace(",", "", $this->input->post('n_stb_pengadaan' . $i, TRUE));
                    $n_stb_pengadaan = null;
                    $n_stock_pengadaan = str_replace(",", "", $this->input->post('n_stock_pengadaan' . $i, TRUE));
                    $n_stock_pengesetan = str_replace(",", "", $this->input->post('n_stock_pengesetan' . $i, TRUE));
                    $n_sisa_permintaan_cutting = str_replace(",", "", $this->input->post('n_sisa_permintaan_cutting' . $i, TRUE));
                    $n_kondisi_stock = str_replace(",", "", $this->input->post('n_kondisi_stock' . $i, TRUE));
                    $n_fc_produksi_perhitungan = str_replace(",", "", $this->input->post('n_total_sisa' . $i, TRUE));
                    $n_up_cutting = str_replace(",", "", $this->input->post('n_up_cutting' . $i, TRUE));
                    $n_fc_cutting = str_replace(",", "", $this->input->post('n_fc_cutting' . $i, TRUE));
                    $v_set = str_replace(",", "", $this->input->post('v_set' . $i, TRUE));
                    $n_jumlah_gelar = str_replace(",", "", $this->input->post('v_gelar' . $i, TRUE));
                    $n_total_sisa = str_replace(",", "", $this->input->post('n_total_sisa' . $i, TRUE));
                    $n_suggest1 = str_replace(",", "", $this->input->post('n_suggest1_' . $i, TRUE));
                    $n_suggest2 = str_replace(",", "", $this->input->post('n_suggest2_' . $i, TRUE));
                    $e_remark = $this->input->post('remark' . $i, TRUE);
                    $id_material = $this->input->post('id_material' . $i, TRUE);
                    if ($id_material == "") $id_material = null;
                    $n_fc_yang_dibutgetkan = str_replace(",", "", $this->input->post('n_fc_yang_dibutgetkan' . $i, TRUE));
                    $n_total_qty_kain_utama = str_replace(",", "", $this->input->post('n_total_qty_kain_utama' . $i, TRUE));
                    if ($n_fc_cutting > 0 && ($id_product_wip != null || $id_product_wip != '')) {
                        $this->mmaster->update_detail(
                            $id,
                            $id_product_wip,
                            $n_sisa_schedule_berjalan,
                            $n_schedule_jahit,
                            $n_stb_pengadaan,
                            $n_stock_pengadaan,
                            $n_stock_pengesetan,
                            $n_sisa_permintaan_cutting,
                            $n_kondisi_stock,
                            $n_fc_produksi_perhitungan,
                            $n_up_cutting,
                            $n_fc_cutting,
                            $e_remark,
                            $v_set,
                            $n_jumlah_gelar,
                            $id_material,
                            $n_fc_yang_dibutgetkan,
                            $n_total_qty_kain_utama,
                            $n_total_sisa,
                            $n_suggest1,
                            $n_suggest2
                        );
                    }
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
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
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

    /*----------  MEMBUKA MENU APPROVE  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            // 'datadetail' => $this->mmaster->edititembase($this->uri->segment(4))->result(),
            'datadetail' => $this->mmaster->edititembase($this->uri->segment(4), $this->uri->segment(7))->result(),
            // 'datadetaill'=> $this->mmaster->edititemmaterial($this->uri->segment(4))->result(),
            // 'bisbisan'   => $this->mmaster->editdatadetailbisbisan($this->uri->segment(4))->result(),
            'number'     => "FC-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    /*----------  MEMBUKA FORM DETAIL  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            // 'datadetail' => $this->mmaster->edititembase($this->uri->segment(4))->result(),
            'datadetail' => $this->mmaster->edititembase($this->uri->segment(4), $this->uri->segment(7))->result(),
            // 'datadetaill'=> $this->mmaster->edititemmaterial($this->uri->segment(4))->result(),
            // 'bisbisan'   => $this->mmaster->editdatadetailbisbisan($this->uri->segment(4))->result(),
            'number'     => "FC-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $statusparam = $this->input->post('statusparam', true);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
        if ($statusparam != null && $statusparam != '') {
            return $this->changestatus_fccutting_old();
        }

        $estatus = $this->mmaster->estatus($istatus);
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        // $this->mmaster->insertDetailMaterial($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function export_excel_20221111()
    {
        $data = check_role($this->i_menu, 6);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $dfrom      = $this->input->post("dfrom", true);
        $dto        = $this->input->post("dto", true);
        $id         = $this->input->post("id", true);
        $periode    = $this->input->post("periode", true);
        if ($id == "") $id = $this->uri->segment(4);
        if ($dfrom == "") $dfrom = $this->uri->segment(5);
        if ($dto == "") $dto = $this->uri->segment(6);
        if ($periode == "") $periode = $this->uri->segment(7);

        // $query = $this->mmaster->datadetail($this->company, $tahun . $bulan, $id);
        $query = $this->mmaster->edititembase($id, $periode);

        if ($query->num_rows() > 0) {

            $spreadsheet = new Spreadsheet;
            $title = new Style();
            $sharedStyle1 = new Style();
            $sharedStyle2 = new Style();
            $sharedStyle3 = new Style();
            $conditional3 = new Conditional();
            $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
                [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'textRotation' => 0,
                    'wrapText' => TRUE
                ]
            );

            $sharedStyle1->applyFromArray(
                [
                    'font' => [
                        'name'  => 'Calibri',
                        'bold'  => false,
                        'italic' => false,
                        'size'  => 10,
                    ],
                    'alignment' => [
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_THIN],
                        'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN]
                    ],
                ]
            );

            $title->applyFromArray(
                [
                    'font' => [
                        'name'  => 'Calibri',
                        'bold'  => true,
                        'italic' => false,
                        'size'  => 12
                    ],
                ]
            );

            $sharedStyle2->applyFromArray(
                [
                    'font' => [
                        'name'  => 'Calibri',
                        'bold'  => false,
                        'italic' => false,
                        'size'  => 10
                    ],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_THIN],
                        'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN]
                    ],
                    'alignment' => [
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]
            );


            $sharedStyle3->applyFromArray(
                [
                    'font' => [
                        'name'  => 'Calibri',
                        'bold'  => false,
                        'italic' => false,
                        'size'  => 10
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]
            );
            $spreadsheet->getDefaultStyle()
                ->getFont()
                ->setName('Calibri')
                ->setSize(9);
            /* foreach (range('A', 'R') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            } */

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Permintaan Cutting');
            $spreadsheet->getActiveSheet()->duplicateStyle($title, 'A1');
            $spreadsheet->getActiveSheet()->setTitle('Permintaan Cutting');
            $spreadsheet->getActiveSheet()->mergeCells("A1:O1");
            $spreadsheet->setActiveSheetIndex(0)

                ->setCellValue('A2', 'No')
                ->setCellValue('B2', 'Kode Barang')
                ->setCellValue('C2', 'Nama Barang')
                ->setCellValue('D2', 'Warna')
                ->setCellValue('E2', 'Brand')
                ->setCellValue('F2', 'Series')
                ->setCellValue('G2', 'Sisa Schedule Berjalan')
                ->setCellValue('H2', 'Stock Pengadaan')
                ->setCellValue('I2', 'Stock Pengesetan')
                ->setCellValue('J2', 'Sisa Permintaan Cutting')
                ->setCellValue('K2', 'Kondisi Stock Persiapan Cutting')
                ->setCellValue('L2', 'FC Produksi yang Diperhitungkan')
                ->setCellValue('M2', 'Up Qty')
                ->setCellValue('N2', 'FC Cutting')
                ->setCellValue('O2', 'Keterangan');

            $spreadsheet->getActiveSheet()->getRowDimension('2')->setRowHeight(40);
            foreach (range('G2', 'K2') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setWidth(15);
            }
            $spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(40);
            foreach (range('A', 'F') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A2:O2');
            /* $spreadsheet->getActiveSheet()->getStyle('A2:R2')->getActiveSheet()->getHighestRow()->getAlignment()->setWrapText(true); */
            $spreadsheet->getActiveSheet()->getStyle('A2:O2')->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle('G2:I2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CCFFFF');
            $spreadsheet->getActiveSheet()->getStyle('L2:L2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CCFFFF');
            $spreadsheet->getActiveSheet()->getStyle('K2:K2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFE5CC');
            $spreadsheet->getActiveSheet()->getStyle('J2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('E5FFCC');
            $spreadsheet->getActiveSheet()->getStyle('M2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('E5FFCC');
            $spreadsheet->getActiveSheet()->getStyle('O2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('E5FFCC');
            $spreadsheet->getActiveSheet()->getStyle('N2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('404040');
            $spreadsheet->getActiveSheet()->getStyle('N2')->getFont()->getColor()->setRGB('FFFFFF');

            $kolom = 3;
            $nomor = 1;
            foreach ($query->result() as $row) {

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A' . $kolom, $nomor)
                    ->setCellValue('B' . $kolom, removeEmoji($row->i_product_wip))
                    ->setCellValue('C' . $kolom, removeEmoji($row->e_product_wipname))
                    ->setCellValue('D' . $kolom, removeEmoji($row->e_color_name))
                    ->setCellValue('E' . $kolom, removeEmoji($row->e_brand_name))
                    ->setCellValue('F' . $kolom, removeEmoji($row->e_style_name))
                    ->setCellValue('G' . $kolom, $row->n_sisa_schedule_berjalan)
                    ->setCellValue('H' . $kolom, $row->n_stock_pengadaan)
                    ->setCellValue('I' . $kolom, $row->n_stock_pengesetan)
                    ->setCellValue('J' . $kolom, $row->n_sisa_permintaan_cutting)
                    ->setCellValue('K' . $kolom, $row->n_kondisi_stock)
                    ->setCellValue('L' . $kolom, $row->n_fc_produksi_perhitungan)
                    ->setCellValue('M' . $kolom, $row->n_up_cutting)
                    ->setCellValue('N' . $kolom, $row->n_fc_cutting)
                    ->setCellValue('O' . $kolom, $row->e_remark);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':O' . $kolom);

                $kolom++;
                $nomor++;
            }
            $writer = new Xls($spreadsheet);
            $nama_file = "Permintaan_Cutting.xls";
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename=' . $nama_file . '');
            header('Cache-Control: max-age=0');
            ob_end_clean();
            ob_start();
            $writer->save('php://output');
        } else {
            echo "<center><h1>Tidak Ada Data :)</h1></center>";
        }
    }

    public function export_excel()
    {
        /** Parameter */
        $data = check_role($this->i_menu, 6);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $dfrom      = $this->input->post("dfrom", true);
        $dto        = $this->input->post("dto", true);
        $id         = $this->input->post("id", true);
        $periode    = $this->input->post("periode", true);
        if ($id == "") $id = $this->uri->segment(4);
        if ($dfrom == "") $dfrom = $this->uri->segment(5);
        if ($dto == "") $dto = $this->uri->segment(6);
        if ($periode == "") $periode = $this->uri->segment(7);

        // $query = $this->mmaster->datadetail($this->company, $tahun . $bulan, $id);
        $template = $this->db->query(
            "select
                i_document,
                to_char(d_document, 'DD FMMonth YYYY') AS d_document,
                to_char(to_date(i_periode,'yyyymm'), 'FMMonth YYYY') AS i_periode
            from tm_fccutting_new where id = $id"
        )->row();

        $query = $this->mmaster->edititembase($id, $periode);

        if ($query->num_rows() > 0) {
            /** End Parameter */

            /** Style And Create New Spreedsheet */
            $spreadsheet  = new Spreadsheet;
            $sharedTitle = new Style();
            $sharedStyle1 = new Style();
            $sharedStyle2 = new Style();
            $sharedStyle3 = new Style();
            /* $conditional3 = new Conditional(); */
            $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
                [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'textRotation' => 0,
                    'wrapText' => TRUE
                ]
            );

            $sharedTitle->applyFromArray(
                [
                    'alignment' => [
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                    'font' => [
                        'name'   => 'Arial',
                        'bold'   => true,
                        'size'   => 26
                    ],
                ]
            );

            $sharedStyle1->applyFromArray(
                [
                    'alignment' => [
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                    'font' => [
                        'name'   => 'Arial',
                        'bold'   => true,
                        'italic' => false,
                        'size'   => 14
                    ],
                ]
            );

            $sharedStyle2->applyFromArray(
                [
                    'font' => [
                        'name'   => 'Arial',
                        'bold'   => false,
                        'italic' => false,
                        'size'   => 11
                    ],
                    'borders' => [
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN]
                    ],
                ]

            );

            $sharedStyle3->applyFromArray(
                [
                    'font' => [
                        'name'   => 'Arial',
                        'bold'   => true,
                        'italic' => false,
                        'size'   => 11,
                    ],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_THIN],
                        'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN]
                    ],
                    'alignment' => [
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        // 'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]
            );
            /** End Style */

            $abjad  = range('A', 'Z');
            $zero = 1;
            $satu = 2;
            $dua = 3;
            /** Start Sheet */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$satu", strtoupper($this->session->e_company_name))
                ->setCellValue("A$dua", "PERMINTAAN CUTTING")
                ->setCellValue("A4", "Kode Document")
                ->setCellValue("A5", "Tanggal Document")
                ->setCellValue("A6", "Periode Forecast")
                ->setCellValue("C4", ": $template->i_document")
                ->setCellValue("C5", ": $template->d_document")
                ->setCellValue("C6", ": $template->i_periode");
            $spreadsheet->getActiveSheet()->setTitle('Permintaan Cutting');
            /* $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getStyle('A5')->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle('B10')->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED); */

            /* $validation = $spreadsheet->getActiveSheet()->getCell("A1")->getDataValidation();
            $validation->setType(DataValidation::TYPE_WHOLE);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setErrorTitle('Input error');
            $validation->setError('Input is not allowed!');
            $validation->setPromptTitle('Allowed input');
            $validation->setPrompt("Only Number Value allowed"); */
            /* $validation->setFormula1($id);
        $validation->setFormula2($id); */

            $h = 8;
            $header = [
                '#',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA',
                'SIZE',
                'SISA SCHEDULE BERJALAN',
                'STOK PENGADAAN',
                'STOK PENGESETAN',
                'SISA PERMINTAAN CUTTING',
                'KONDISI STOK PERSIAPAN CUTTING',
                'SCHEDULE JAHIT',
                'FC PRODUKSI DIPERHITUNGKAN',
                'TOTAL SISA',
                'UP QTY',
                'FC CUTTING',
                'SUGGEST KE BAWAH',
                'SUGGEST KE ATAS',
                'KETERANGAN'
            ];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->mergeCells("A4:B4");
            $spreadsheet->getActiveSheet()->mergeCells("A5:B5");
            $spreadsheet->getActiveSheet()->mergeCells("A6:B6");

            $spreadsheet->getActiveSheet()->mergeCells("C4:" . $abjad[count($header) - 1] . "4");
            $spreadsheet->getActiveSheet()->mergeCells("C5:" . $abjad[count($header) - 1] . "5");
            $spreadsheet->getActiveSheet()->mergeCells("C6:" . $abjad[count($header) - 1] . "6");


            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 9;
            $x = 9;
            $no = 0;

            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . ($j - 1) . ":" . $abjad[count($header) - 1] . ($j - 1))->getAlignment()->setWrapText(true);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->i_product_wip,
                        $row->e_product_wipname,
                        $row->e_color_name,
                        $row->e_size_remark,
                        $row->n_sisa_schedule_berjalan,
                        $row->n_stock_pengadaan,
                        $row->n_stock_pengesetan,
                        $row->n_sisa_permintaan_cutting,
                        $row->n_kondisi_stock,
                        $row->n_schedule_jahit,
                        @$row->n_fc_produksi_perhitungan,
                        $row->n_total_sisa,
                        $row->n_qty_up,
                        $row->n_fc_cutting,
                        $row->n_fc_cutting_suggest_down,
                        $row->n_fc_cutting_suggest_up,
                        $row->e_remark
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            // $spreadsheet->getActiveSheet()->getStyle('A2:B2')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

            /* $spreadsheet->getActiveSheet()->setDataValidation("F$x:F$y", $validation);
            $spreadsheet->getActiveSheet()->setDataValidation("I$x:I$y", $validation);
            $spreadsheet->getActiveSheet()->setDataValidation("M$x:M$y", $validation); */
            $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
            $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            $spreadsheet->getActiveSheet()->getProtection()->setAutoFilter(true);
            /* $spreadsheet->getActiveSheet()->getStyle("F$x:F$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $spreadsheet->getActiveSheet()->getStyle("I$x:I$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $spreadsheet->getActiveSheet()->getStyle("M$x:M$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $spreadsheet->getActiveSheet()->getStyle("T$x:T$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED); */
            // $spreadsheet->getDefaultStyle()->getProtection()->setLocked(false);
            // $spreadsheet->getStyle('G5:G10')->getProtection()->setLocked(Protection::PROTECTION_PROTECTED);
            // $spreadsheet->getActiveSheet()->getStyle('G5:G10')->getProtection()->setLocked(Protection::PROTECTION_PROTECTED);

            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[0])->setWidth(8);   // #
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[1])->setWidth(10);  // KODE BARANG
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[2])->setWidth(20);  // NAMA BARANG
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[3])->setWidth(10);  // WARNA
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[4])->setWidth(10);  // SIZE
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[5])->setWidth(15);  // SISA SCHEDULE BERJALAN
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[6])->setWidth(15);  // STOK PENGADAAN
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[7])->setWidth(15);  // STOK PENGESETAN
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[8])->setWidth(20);  // SISA PERMINTAAN CUTTING
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[9])->setWidth(20);  // KONDISI STOK PERSIAPAN CUTTING
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[10])->setWidth(15); // SCHEDULE JAHIT
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[11])->setWidth(20); // FC PRODUKSI DIPERHITUNGKAN
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[12])->setWidth(10); // TOTAL SISA
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[13])->setWidth(10); // UP QTY
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[14])->setWidth(10); // FC CUTTING
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[15])->setWidth(15); // SUGGEST KE BAWAH
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[16])->setWidth(15); // SUGGEST KE ATAS
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[17])->setWidth(20); // KETERANGAN
            /** End Sheet */

            /** Sheet 2: Detail Material */
            $spreadsheet->createSheet();
            $spreadsheet->setActiveSheetIndex(1)->setTitle('Detail Material');

            $spreadsheet->setActiveSheetIndex(1)->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue("A$satu", strtoupper($this->session->e_company_name))
                ->setCellValue("A$dua", "DETAIL MATERIAL");

            $header_material = [
                'NO',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA BARANG',
                'JUMLAH FORECAST CUTTING',
                'KODE MATERIAL',
                'MATERIAL',
                'SATUAN',
                'BAGIAN',
                'P GELAR',
                'V SET',
                'JML GELAR',
                'KUANTITAS',
                'KUANTITAS SISA',
                'STB MATERIAL'
            ];

            $h = 4;
            for ($i = 0; $i < count($header_material); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header_material[$i]);
            }

            $spreadsheet->setActiveSheetIndex(1)->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->setActiveSheetIndex(1)->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header_material) - 1] . $dua);
            $spreadsheet->setActiveSheetIndex(1)->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header_material) - 1] . $satu);
            $spreadsheet->setActiveSheetIndex(1)->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header_material) - 1] . $dua);
            $spreadsheet->setActiveSheetIndex(1)->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header_material) - 1] . $h);
            $spreadsheet->setActiveSheetIndex(1)->getStyle($abjad[0] . $h . ":" . $abjad[count($header_material) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');

            $query2 = $this->mmaster->detailmaterial($id);

            $j = 5;
            $no = 0;

            $spreadsheet->setActiveSheetIndex(1)->getStyle($abjad[0] . ($j - 1) . ":" . $abjad[count($header) - 1] . ($j - 1))->getAlignment()->setWrapText(true);


            foreach ($query2->result() as $row) {
                if ((float) @$row->v_gelar <= 0) {
                    $row->v_gelar = 1;
                }

                $no++;
                $isi_material = [
                    $no,
                    $row->i_product_wip,
                    $row->e_product_wipname,
                    $row->e_color_name,
                    $row->n_fc_cutting,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_satuan_name,
                    $row->e_bagian,
                    $row->v_gelar,
                    $row->v_set,
                    ($row->n_quantity / $row->v_gelar),
                    $row->n_quantity,
                    $row->n_quantity_sisa,
                    $row->stb_material
                ];
                for ($i = 0; $i < count($isi_material); $i++) {
                    $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi_material[$i]);
                }
                $j++;
            }

            $spreadsheet->setActiveSheetIndex(1)->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header_material) - 1] . $y);
            $spreadsheet->setActiveSheetIndex(1)->getStyle($abjad[0] . $j . ":" . $abjad[count($header_material) - 1] . $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

            /* $spreadsheet->setActiveSheetIndex(1)->getProtection()->setSheet(true);
            $spreadsheet->setActiveSheetIndex(1)->getProtection()->setPassword('THEPASSWORD'); */

            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[0])->setWidth(8);   // NO
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[1])->setWidth(15);  // KODE BARANG
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[2])->setWidth(20);  // NAMA BARANG
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[3])->setWidth(20);  // WARNA BARANG
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[4])->setWidth(18);  // JUMLAH FORECAST CUTTING
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[5])->setWidth(12);  // KODE MATERIAL
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[6])->setWidth(25);  // MATERIAL
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[7])->setWidth(10);  // SATUAN
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[8])->setWidth(15);  // BAGIAN
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[9])->setWidth(10);  // P GELAR
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[10])->setWidth(10); // V SET
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[11])->setWidth(10); // JML GELAR
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[12])->setWidth(15); // KUANTITAS
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[13])->setWidth(20); // KUANTITAS SISA
            $spreadsheet->setActiveSheetIndex(1)->getColumnDimension($abjad[14])->setWidth(20); // STB MATERIAL


            $writer = new Xls($spreadsheet);
            $nama_file = "Permintaan_Cutting.xls";
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename=' . $nama_file . '');
            header('Cache-Control: max-age=0');
            ob_end_clean();
            ob_start();
            $writer->save('php://output');
        } else {
            echo "<center><h1>Tidak Ada Data :)</h1></center>";
        }
    }

    public function export_fc()
    {
        ini_set('memory_limit', '1024M'); // atau '1G'
        /** Parameter */
        $data = check_role($this->i_menu, 6);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ada_data = true;
        $xperiode  = $this->input->post("i_periode", true);
        $periode  = $this->input->post("i_periode", true);

        if ($periode == "") $periode = date('Y-m');

        $periode = formatYm($periode);
        $template = $this->db->query(
            "SELECT string_agg(DISTINCT id::varchar,',') AS id
            from tm_fccutting_new where i_periode = '$periode' AND id_company = '$this->id_company'
            AND i_status NOT IN ('5','9','4')"
        )->row();

        $query = $this->mmaster->edititembase($template->id, $periode = '');

        if ($query->num_rows() > 0) {
            /** End Parameter */

            /** Style And Create New Spreedsheet */
            $spreadsheet  = new Spreadsheet;
            $sharedTitle = new Style();
            $sharedStyle1 = new Style();
            $sharedStyle2 = new Style();
            $sharedStyle3 = new Style();
            /* $conditional3 = new Conditional(); */
            $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
                [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'textRotation' => 0,
                    'wrapText' => TRUE
                ]
            );

            $sharedTitle->applyFromArray(
                [
                    'alignment' => [
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                    'font' => [
                        'name'   => 'Arial',
                        'bold'   => true,
                        'size'   => 26
                    ],
                ]
            );

            $sharedStyle1->applyFromArray(
                [
                    'alignment' => [
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                    'font' => [
                        'name'   => 'Arial',
                        'bold'   => true,
                        'italic' => false,
                        'size'   => 14
                    ],
                ]
            );

            $sharedStyle2->applyFromArray(
                [
                    'font' => [
                        'name'   => 'Arial',
                        'bold'   => false,
                        'italic' => false,
                        'size'   => 11
                    ],
                    'borders' => [
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN]
                    ],
                ]

            );

            $sharedStyle3->applyFromArray(
                [
                    'font' => [
                        'name'   => 'Arial',
                        'bold'   => true,
                        'italic' => false,
                        'size'   => 11,
                    ],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_THIN],
                        'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                        'right'  => ['borderStyle' => Border::BORDER_THIN]
                    ],
                    'alignment' => [
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        // 'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]
            );
            /** End Style */

            $abjad  = range('A', 'Z');
            $zero = 1;
            $satu = 2;
            $dua = 3;

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setTitle('Detail Material');

            $spreadsheet->setActiveSheetIndex(0)->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$satu", strtoupper($this->session->e_company_name))
                ->setCellValue("A$dua", "DETAIL MATERIAL");

            $header_material = [
                'NO',
                'NO DOKUMEN',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA BARANG',
                'JUMLAH FORECAST CUTTING',
                'KODE MATERIAL',
                'MATERIAL',
                'SATUAN',
                'BAGIAN',
                'P GELAR',
                'V SET',
                'JML GELAR',
                'KUANTITAS',
                'KUANTITAS SISA',
                'STB MATERIAL'
            ];

            $h = 4;
            for ($i = 0; $i < count($header_material); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header_material[$i]);
            }

            $spreadsheet->setActiveSheetIndex(0)->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->setActiveSheetIndex(0)->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header_material) - 1] . $dua);
            $spreadsheet->setActiveSheetIndex(0)->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header_material) - 1] . $satu);
            $spreadsheet->setActiveSheetIndex(0)->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header_material) - 1] . $dua);
            $spreadsheet->setActiveSheetIndex(0)->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header_material) - 1] . $h);
            $spreadsheet->setActiveSheetIndex(0)->getStyle($abjad[0] . $h . ":" . $abjad[count($header_material) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');

            $query2 = $this->mmaster->detailmaterial($template->id);

            $j = 5;
            $x = 5;
            $no = 0;

            $spreadsheet->setActiveSheetIndex(0)->getStyle($abjad[0] . ($j - 1) . ":" . $abjad[count($header_material) - 1] . ($j - 1))->getAlignment()->setWrapText(true);

            foreach ($query2->result() as $row) {
                $hitung = ($row->v_gelar > 0) ? ($row->n_quantity / $row->v_gelar) : 0;
                $no++;
                $isi_material = [
                    $no,
                    $row->i_document,
                    $row->i_product_wip,
                    $row->e_product_wipname,
                    $row->e_color_name,
                    $row->n_fc_cutting,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_satuan_name,
                    $row->e_bagian,
                    $row->v_gelar,
                    $row->v_set,
                    $hitung,
                    $row->n_quantity,
                    $row->n_quantity_sisa,
                    $row->stb_material
                ];
                for ($i = 0; $i < count($isi_material); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi_material[$i]);
                }
                $j++;
            }
            $y = $j - 1;

            $spreadsheet->setActiveSheetIndex(0)->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header_material) - 1] . $y);
            $spreadsheet->setActiveSheetIndex(0)->getStyle($abjad[0] . $j . ":" . $abjad[count($header_material) - 1] . $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

            /* $spreadsheet->setActiveSheetIndex(0)->getProtection()->setSheet(true);
            $spreadsheet->setActiveSheetIndex(0)->getProtection()->setPassword('THEPASSWORD'); */

            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[0])->setWidth(8);   // NO
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[1])->setWidth(15);  // KODE BARANG
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[2])->setWidth(20);  // NAMA BARANG
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[3])->setWidth(20);  // WARNA BARANG
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[4])->setWidth(18);  // JUMLAH FORECAST CUTTING
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[5])->setWidth(12);  // KODE MATERIAL
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[6])->setWidth(25);  // MATERIAL
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[7])->setWidth(10);  // SATUAN
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[8])->setWidth(15);  // BAGIAN
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[9])->setWidth(10);  // P GELAR
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[10])->setWidth(10); // V SET
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[11])->setWidth(10); // JML GELAR
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[12])->setWidth(15); // KUANTITAS
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[13])->setWidth(20); // KUANTITAS SISA
            $spreadsheet->setActiveSheetIndex(0)->getColumnDimension($abjad[14])->setWidth(20); // STB MATERIAL

            $writer = new Xlsx($spreadsheet);
            $nama_file = "Permintaan_Cutting_" . $xperiode . ".xlsx";
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename=' . $nama_file . '');
            header('Cache-Control: max-age=0');
            ob_start();
            $writer->save('php://output');
            $exceldata = ob_get_contents();
            ob_end_clean();
            $response =  array(
                'file'      => "data:application/vnd.ms-excel;base64," . base64_encode($exceldata),
                'nama_file' => $nama_file,
                'data'      => $ada_data,
            );
            die(json_encode($response));
        } else {
            echo "<center><h1>Tidak Ada Data :)</h1></center>";
        }
    }

    public function export()
    {
        /** Parameter */
        $tahun = $this->uri->segment(4);
        $bulan = $this->uri->segment(5);
        $id = decrypt_url($this->uri->segment(6));
        $nama_file = "";
        /** End Parameter */

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        /* $conditional3 = new Conditional(); */
        $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
            [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'size'   => 26
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => false,
                    'italic' => false,
                    'size'   => 11
                ],
                'borders' => [
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]

        );

        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 11,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    // 'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        $abjad  = range('A', 'Z');
        $zero = 1;
        $satu = 2;
        $dua = 3;
        /** Start Sheet */
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A$satu", strtoupper($this->session->e_company_name))
            ->setCellValue("A$dua", "FORMAT UPLOAD FC CUTTING");
        $spreadsheet->getActiveSheet()->setTitle('Format Fc Cutting');
        /* $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getStyle('A5')->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle('B10')->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED); */

        $validation = $spreadsheet->getActiveSheet()->getCell("A1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");
        /* $validation->setFormula1($id);
        $validation->setFormula2($id); */

        $h = 4;
        $header = [
            '#',
            'ID BARANG',
            'KODE BARANG',
            'NAMA BARANG',
            'WARNA',
            'SIZE',
            'SISA SCHEDULE BERJALAN',
            'STOK PENGADAAN',
            'STOK PENGESETAN',
            'SISA PERMINTAAN CUTTING',
            'KONDISI STOK PERSIAPAN CUTTING',
            'SCHEDULE JAHIT',
            'TOTAL SISA',
            'UP QTY',
            'FC CUTTING',
            'SET',
            'JML GELAR',
            /*'MATERIAL',*/
            'FC YG DIBUDGETKAN',
            'TOTAL QTY KAIN UTAMA',
            'KETERANGAN'
        ];
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 5;
        $x = 5;
        $no = 0;
        $sql = $this->mmaster->datadetail($tahun, $bulan, $id);
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
                $no++;
                $sisa_schedule = 0;
                $stok_pengadaan = $row->n_stock_pengadaan;
                $stok_pengesetan = $row->n_stock_pengesetan;
                $sisa_permintaan = 0;
                $kondisi_stock = ($stok_pengadaan + $stok_pengesetan + $sisa_permintaan) - $sisa_schedule;
                $schedule_jahit = $row->n_schedule_jahit;
                $total_sisa = $schedule_jahit - ($kondisi_stock);
                if ($total_sisa < 0) {
                    $total_sisa = 0;
                }
                $up_qty = 0;
                $fc_cutting = $total_sisa + $up_qty;
                $v_set = @$row->v_set ?? $row->n_kpk;
                $v_gelar = 0;
                if ($v_set > 0) {
                    $v_gelar = $fc_cutting / $v_set;
                }
                $isi = [
                    $no,
                    $row->id_product_wip,
                    $row->i_product_wip,
                    $row->e_product_wipname,
                    $row->e_color_name,
                    $row->e_size_remark,
                    0,
                    $row->n_stock_pengadaan,
                    $row->n_stock_pengesetan,
                    0,
                    "=sum(H$j:J$j)-G$j",
                    $schedule_jahit,
                    "=MAX(L$j-K$j,0)",
                    0,
                    "=M$j+N$j",
                    $v_set,
                    $v_gelar,
                    ''/*$row->material*/,
                    $row->n_quantity_dibudgetkan,
                    $v_gelar,
                    ''
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                }
                $j++;
            }
        }
        $y = $j - 1;
        // $spreadsheet->getActiveSheet()->getStyle('A2:B2')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

        $spreadsheet->getActiveSheet()->setDataValidation("G$x:G$y", $validation);
        $spreadsheet->getActiveSheet()->setDataValidation("J$x:J$y", $validation);
        $spreadsheet->getActiveSheet()->setDataValidation("N$x:N$y", $validation);
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $spreadsheet->getActiveSheet()->getStyle("G$x:G$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle("J$x:J$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle("N$x:N$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle("U$x:U$y")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        // $spreadsheet->getDefaultStyle()->getProtection()->setLocked(false);
        // $spreadsheet->getStyle('G5:G10')->getProtection()->setLocked(Protection::PROTECTION_PROTECTED);
        // $spreadsheet->getActiveSheet()->getStyle('G5:G10')->getProtection()->setLocked(Protection::PROTECTION_PROTECTED);
        /** End Sheet */

        $writer = new Xls($spreadsheet);
        $nama_file = "Format_FC_Cutting_$tahun$bulan.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function load()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $id_schedule = str_replace(",", "_", $this->input->post('idforecast'));
        if (strlen($id_schedule) > 200) {
            $id_schedule = substr($id_schedule, 0, 200);
        }
        $filename = $this->id_company . "_FC_Cutting_" . $id_schedule . ".xls";
        $aray = array();

        $config = array(
            'upload_path'   => "./import/fccutting/",
            'allowed_types' => "xls",
            'file_name'     => $filename,
            'overwrite'     => true
        );
        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            $data = array('upload_data' => $this->upload->data());
            $zfile = $data['upload_data']['full_path'];
            chmod($zfile, 0777);
            $inputFileName = "./import/fccutting/" . $filename;
            $spreadsheet   = IOFactory::load($inputFileName);
            // $worksheet     = $spreadsheet->getActiveSheet();
            $sheet         = $spreadsheet->getSheet(0);
            $hrow          = $sheet->getHighestDataRow('A');
            for ($n = 5; $n <= $hrow; $n++) {
                $id_product = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
                $n_sisa_schedule_berjalan  = (int)$spreadsheet->getActiveSheet()->getCell('G' . $n)->getValue();
                $n_sisa_permintaan_cutting = (int)$spreadsheet->getActiveSheet()->getCell('J' . $n)->getValue();
                $n_Up_cutting = (int)$spreadsheet->getActiveSheet()->getCell('N' . $n)->getValue();
                $e_remark = $spreadsheet->getActiveSheet()->getCell('U' . $n)->getValue();
                $e_remark = ($e_remark == null) ? '' : $e_remark;
                if ($id_product != "") {
                    $aray[] = array(
                        'id_product'                => $id_product,
                        'n_sisa_schedule_berjalan'  => $n_sisa_schedule_berjalan,
                        'n_sisa_permintaan_cutting' => $n_sisa_permintaan_cutting,
                        'n_up_cutting'              => $n_Up_cutting,
                        'e_remark'                  => $e_remark,
                    );
                }
            }
            // usort($aray, function ($b, $a) {
            //     return $b['d_schedule'] <=> $a['d_schedule'];
            // });
            $param = array(
                'status'     => 'berhasil',
                'datadetail' => $aray,
            );
            echo json_encode($param);
        } else {
            $param =  array(
                'status'     => 'gagal',
                'datadetail' => $aray,
            );
            echo json_encode($param);
        }
    }

    public function product_gifset()
    {
        $filter = [];
        $id_barang_wip = $this->input->get('id_barang_wip');
        $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')), $id_barang_wip);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->name,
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

    public function detail_product_gifset()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->getproduct($this->input->post('id'))->result_array());
    }

    public function refresh_ulang()
    {
        $response = [
            'status' => 'error',
            'message' => 'An error occured'
        ];

        $id = $this->input->post('id', true);
        $this->db->trans_begin();
        $this->mmaster->refresh_ulang($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Refresh Ulang ' . $this->global['folder'] . ' Id : ' . $id);

            $response['status'] = 'success';
            $response['message'] = 'Refresh ulang FC berhasil';
        }

        echo json_encode($response);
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
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'id'            => $id,
            'detail' => $this->mmaster->edititembase_cetak($id)
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'] . ' Id : ' . $id);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function get_info()
    {
        $fc = _post('fc');
        $kpk = _post('kpk');
        $id_product_wip = _post('id_product_wip');
        $data = $this->mmaster->get_info($id_product_wip, $fc, $kpk)->result();
        echo json_encode($data);
    }

    /***
     *
     * fungsi FC Cutting lama
     *
     */
    public function view_fccutting_old()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster_old->bagian()->result(),
            'data'       => $this->mmaster_old->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster_old->edititembase($this->uri->segment(4), $this->uri->segment(7))->result(),
            'number'     => "FC-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview_fccutting_old', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus_fccutting_old()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster_old->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster_old->changestatus($id, $istatus);
        $this->mmaster_old->insertDetailMaterial($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status fccutting_old' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function edit_fccutting_old()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster_old->bagian()->result(),
            'data'       => $this->mmaster_old->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster_old->edititembase($this->uri->segment(4), $this->uri->segment(7))->result(),
            'number'     => "FC-" . date('ym') . "-123456",
            'is_fccutting_old' => 't'
        );

        $this->Logger->write('Membuka Menu Edit fccutting_old' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit_fccutting_old', $data);
    }

    /*----------  UPDATE DATA  ----------*/

    public function update_fccutting_old()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id                 = $this->input->post('id', TRUE);
        $idocumentold       = $this->input->post('idocumentold', TRUE);
        $ibagianold         = $this->input->post('ibagianold', TRUE);

        $idocument          = $this->input->post('idocument', TRUE);
        $idreferensi        = $this->input->post('idforecast', TRUE);
        $iperiode           = $this->input->post('iperiode', TRUE);

        $ddocument          = $this->input->post('ddocument', TRUE);
        if ($ddocument     != "") {
            $ddocument      = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian            = $this->input->post('ibagian', TRUE);
        $eremark            = $this->input->post('eremark', TRUE);
        $jml                = $this->input->post('jml', TRUE);
        $n_up_cutting4      = $this->input->post('n_up_cutting4', TRUE);

        if ($id != '' && $idocument != '' && $ddocument != '' && $ibagian != '' && $idreferensi != '' && $jml > 0) {
            $cekkode = $this->mmaster_old->cek_kode_edit($idocument, $ibagian, $idocumentold, $ibagianold);
            if ($cekkode->num_rows() > 0) {
                $data = array(
                    'sukses' => 'ada',
                    'kode'   => $idocument,
                    'id'     => null
                );
            } else {
                $this->db->trans_begin();
                /** Update Header */
                $this->mmaster_old->updateheader($id, $idocument, $ddocument, $ibagian, $idreferensi, $iperiode, $eremark);

                /** Delete Item Sebelum Insert */
                //$this->mmaster_old->delete($id);

                /** Simpan Data Detail Yang Barang Jadi */
                for ($i = 1; $i <= $jml; $i++) {
                    $id_product_wip = $this->input->post('id_product_wip' . $i, TRUE);
                    $n_sisa_schedule_berjalan = str_replace(",", "", $this->input->post('n_sisa_schedule_berjalan' . $i, TRUE));
                    $n_schedule_jahit = str_replace(",", "", $this->input->post('n_fc_produksi_perhitungan' . $i, TRUE));
                    // $n_stb_pengadaan = str_replace(",", "", $this->input->post('n_stb_pengadaan' . $i, TRUE));
                    $n_stb_pengadaan = null;
                    $n_stock_pengadaan = str_replace(",", "", $this->input->post('n_stock_pengadaan' . $i, TRUE));
                    $n_stock_pengesetan = str_replace(",", "", $this->input->post('n_stock_pengesetan' . $i, TRUE));
                    $n_sisa_permintaan_cutting = str_replace(",", "", $this->input->post('n_sisa_permintaan_cutting' . $i, TRUE));
                    $n_kondisi_stock = str_replace(",", "", $this->input->post('n_kondisi_stock' . $i, TRUE));
                    $n_fc_produksi_perhitungan = str_replace(",", "", $this->input->post('n_total_sisa' . $i, TRUE));
                    $n_up_cutting = str_replace(",", "", $this->input->post('n_up_cutting' . $i, TRUE));
                    $n_fc_cutting = str_replace(",", "", $this->input->post('n_fc_cutting' . $i, TRUE));
                    $v_set = str_replace(",", "", $this->input->post('v_set' . $i, TRUE));
                    $n_jumlah_gelar = str_replace(",", "", $this->input->post('v_gelar' . $i, TRUE));
                    $e_remark = $this->input->post('remark' . $i, TRUE);
                    $id_material = $this->input->post('id_material' . $i, TRUE);
                    if ($id_material == "") $id_material = null;
                    $n_fc_yang_dibutgetkan = str_replace(",", "", $this->input->post('n_fc_yang_dibutgetkan' . $i, TRUE));
                    $n_total_qty_kain_utama = str_replace(",", "", $this->input->post('n_total_qty_kain_utama' . $i, TRUE));
                    if ($n_fc_cutting > 0 && ($id_product_wip != null || $id_product_wip != '')) {
                        $this->mmaster_old->update_detail(
                            $id,
                            $id_product_wip,
                            $n_sisa_schedule_berjalan,
                            $n_schedule_jahit,
                            $n_stb_pengadaan,
                            $n_stock_pengadaan,
                            $n_stock_pengesetan,
                            $n_sisa_permintaan_cutting,
                            $n_kondisi_stock,
                            $n_fc_produksi_perhitungan,
                            $n_up_cutting,
                            $n_fc_cutting,
                            $e_remark,
                            $v_set,
                            $n_jumlah_gelar,
                            $id_material,
                            $n_fc_yang_dibutgetkan,
                            $n_total_qty_kain_utama
                        );
                    }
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
                    $this->Logger->write('Update Data fccutting_old Id : ' . $id);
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

    /*----------  MEMBUKA MENU APPROVE  ----------*/

    public function approval_fccutting_old()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster_old->bagian()->result(),
            'data'       => $this->mmaster_old->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster_old->edititembase($this->uri->segment(4), $this->uri->segment(7))->result(),
            'number'     => "FC-" . date('ym') . "-123456",
            'is_fccutting_old' => 't'
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove_fccutting_old', $data);
    }

    public function manual_refresh_cutting()
    {
        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $periode = $this->uri->segment(7);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Manual Refresh FC Cutting " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'periode' => $periode,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            // 'datadetail' => $this->mmaster->edititembase($this->uri->segment(4), $this->uri->segment(7))->result(),
            'datadetail' => $this->mmaster->detailmaterial_refresh($id),
            'number'     => "FC-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Manual refresh cutting ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit_manual_refresh_cutting', $data);
    }

    public function refresh_data_cutting()
    {
        $response = [
            'data' => [],
            'message' => 'An Error has occurred'
        ];

        $id_document = $this->input->post('id_document');
        $id_product_wip = $this->input->post('id_product_wip');
        $key = $this->input->post('key');
        $value = $this->input->post('value');

        if ($key != '' && $value != '') {
            $result = null;
            $key = strtolower($key);
            switch ($key) {
                case 'product': {
                        $query = $this->mmaster->refresh_data_cutting_product($id_forecast = $id_document, $id_product_wip = $value);
                        if ($query->num_rows() > 0) {
                            $result = $query->result();
                        }
                        break;
                    }

                case 'material': {
                        $query = $this->mmaster->refresh_data_cutting_product($id_forecast = $id_document, $id_product_wip = $id_product_wip, $id_material = $value);
                        if ($query->num_rows() > 0) {
                            $result = $query->result();
                        }
                        break;
                    }

                case 'document': {
                        break;
                    }

                default:
                    break;
            }

            $response['message'] = 'Success';
            $response['data'] = $result;
        }

        echo json_encode($response);
    }

    public function refresh_data_cutting_delete_insert()
    {
        $response = [
            'data' => [],
            'message' => 'An Error has occurred'
        ];

        $id_document = $this->input->post('id_document');
        $id_product_wip = $this->input->post('id_product_wip');

        $query = $this->mmaster->refresh_data_cutting_delete_insert($id_document, $id_product_wip);
        if ($query->num_rows() > 0) {
            $response['data'] = $query->result();
            $response['message'] = 'Success';
        }

        echo json_encode($response);
    }

    public function refresh_data_cutting_get_source()
    {
        $response = [
            'data' => [
                'product' => [],
                'fc_cutting' => [],
                'redaksi' => []
            ]
        ];

        $id_document = $this->input->post('id_document');
        $id_product_wip = $this->input->post('id_product_wip');
        $key = $this->input->post('key');
        $value = $this->input->post('value');

        // ambil data product
        $query = $this->mmaster->get_product_wip($id_product_wip);
        if ($query->num_rows() > 0) {
            $response['data']['product'] = $query->row();
        }

        // ambil data fc cutting
        $query = $this->mmaster->refresh_data_cutting_get_source($id_document, $id_product_wip, $source_master = 0);
        if ($query->num_rows() > 0) {
            $fc_cutting = $query->result();
            $response['data']['fc_cutting'] = $fc_cutting;
        }

        // ambil data redaksi
        $query = $this->mmaster->refresh_data_cutting_get_source($id_document, $id_product_wip, $source_master = 1);
        if ($query->num_rows() > 0) {
            $redaksi = $query->result();
            $response['data']['redaksi'] = $redaksi;
        }


        echo json_encode($response);
    }

    public function replace_material_cutting()
    {
        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $periode = $this->uri->segment(7);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Ganti Material FC Cutting " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $id,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'periode' => $periode,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            // 'datadetail' => $this->mmaster->edititembase($this->uri->segment(4), $this->uri->segment(7))->result(),
            'datadetail' => $this->mmaster->detailmaterial_replace($id),
            'number'     => "FC-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Manual refresh cutting ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit_replace_material_cutting', $data);
    }

    public function replace_data_cutting_get_source()
    {
        $response = [
            'data' => [
                'product' => [],
                'fc_cutting' => [],
                'redaksi' => []
            ]
        ];

        $id_document = $this->input->post('id_document');
        $id_product_wip = $this->input->post('id_product_wip');
        $key = $this->input->post('key');
        $id_material = $this->input->post('value');
        $v_gelar = $this->input->post('v_gelar');
        $v_set = $this->input->post('v_set');

        // ambil data product
        $query = $this->mmaster->get_product_wip($id_product_wip);
        if ($query->num_rows() > 0) {
            $response['data']['product'] = $query->row();
        }

        // ambil data fc cutting
        $query = $this->mmaster->replace_data_cutting_get_source($id_document, $id_product_wip, $source_master = 0, $id_material, $v_gelar, $v_set);
        if ($query->num_rows() > 0) {
            $fc_cutting = $query->result();
            $response['data']['fc_cutting'] = $fc_cutting;
        }

        // ambil data redaksi
        $query = $this->mmaster->replace_data_cutting_get_source($id_document, $id_product_wip, $source_master = 1, $id_material);
        if ($query->num_rows() > 0) {
            $redaksi = $query->result();
            $response['data']['redaksi'] = $redaksi;
        }


        echo json_encode($response);
    }

    public function replace_data_cutting_insert_update()
    {
        $response = [
            'data' => [],
            'message' => 'An Error has occurred'
        ];

        $id_document = $this->input->post('id_document');
        $id_product_wip = $this->input->post('id_product_wip');
        $id_material = $this->input->post('value');
        $v_gelar = $this->input->post('v_gelar') ?? null;
        $v_set = $this->input->post('v_set') ?? null;
        $id_material_new = $this->input->post('id_material_new');
        $v_gelar_new = $this->input->post('v_gelar_new');
        $v_set_new = $this->input->post('v_set_new');

        $query = $this->mmaster->replace_data_cutting_insert_update($id_document, $id_product_wip, $id_material, $v_gelar, $v_set, $id_material_new, $v_gelar_new, $v_set_new);
        if ($query->num_rows() > 0) {
            $response['data'] = $query->result();
            $response['message'] = 'Success';
        }

        echo json_encode($response);
    }
}
/* End of file Cform.php */
