<?php
defined("BASEPATH") or exit("No direct script access allowed");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;*/
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class Cform extends CI_Controller
{
    public $global = [];
    public $i_menu = "2010212";

    public $LIST_COLOR;
    public $LIST_DIVISI;
    public $LIST_KATEGORI;
    public $LIST_SUB_KATEGORI;
    public $LIST_SIZE;
    public $LIST_BRAND; 
    public $LIST_SERIES;
    public $LIST_STATUS_PRODUKSI;
    public $LIST_CLASS_PRODUCT;

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $this->id_company = $this->session->id_company;
        $this->global["folder"] = $data[0]["e_folder"];
        $this->global["title"] = $data[0]["e_menu"];

        $this->load->model($this->global["folder"] . "/mmaster");

        // init list_xxx
        $this->init_list();
    }

    public function index()
    {
        $data = [
            "folder" => $this->global["folder"],
            "title" => $this->global["title"],
        ];

        $this->Logger->write("Membuka Menu " . $this->global["title"]);

        $this->load->view($this->global["folder"] . "/vformlist", $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global["folder"]);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $id = $this->input->post("id", true);
        if ($id == "") {
            $id = $this->uri->segment(4);
        }
        if ($id != "") {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write(
                    "Update status " . $this->global["title"] . " Id : " . $id
                );
                echo json_encode($data);
            }
        }
    }

    public function status_pareto()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $id = $this->input->post("id", true);
        if ($id == "") {
            $id = $this->uri->segment(4);
        }
        if ($id != "") {
            $this->db->trans_begin();

            $this->db->select('f_pareto');
            $this->db->from('tr_product_base');
            $this->db->where('id', $id);
            $query = $this->db->get();
            if ($query->num_rows() > 0) {
                $row    = $query->row();
                $status = $row->f_pareto;
                if ($status == 't') {
                    $stat = 'f';
                } else {
                    $stat = 't';
                }
            }
            $data = array(
                'f_pareto' => $stat
            );
            $this->db->where('id', $id);
            $this->db->update('tr_product_base', $data);

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();

                echo json_encode([
                    'success' => false
                ]);
            } else {
                $this->db->trans_commit();
                $this->Logger->write(
                    "Update status Pareto" . $this->global["title"] . " ID : " . $id
                );

                echo json_encode([
                    'success' => true
                ]);
            }
        }
    }

    public function cekkode()
    {
        $kode = $this->input->post("kode");
        $iproductbaseold = $this->input->post("iproductbaseold");
        $query = $this->mmaster->cekkode($kode, $iproductbaseold);
        if ($query->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $data = [
            "folder" => $this->global["folder"],
            "title" => "Tambah " . $this->global["title"],
            "title_list" => "List " . $this->global["title"],
            "class" => $this->db->get("tr_class_product")->result(),
        ];

        $this->Logger->write("Membuka Menu Tambah " . $this->global["title"]);

        $this->load->view($this->global["folder"] . "/vformadd", $data);
    }

    public function getdivisi()
    {
        $filter = [];
        $cari = strtoupper($this->input->get("q"));
        $data = $this->mmaster->getdivisi($cari);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" => $row->i_kode_divisi . " || " . $row->e_nama_divisi,
            ];
        }
        echo json_encode($filter);
    }

    public function getgroupdivisi()
    {
        $cari = strtoupper($this->input->get("q"));
        $data = $this->mmaster->getdivisi($cari);
        if ($data->num_rows() > 0) {
            $c = "";
            $spb = $data->result();
            foreach ($spb as $row) {
                $c .=
                    "<option value=" .
                    $row->id .
                    " >" .
                    $row->i_kode_divisi . " || " . $row->e_nama_divisi .
                    "</option>";
            }
            $kop =
                "<option value=\"\"> -- Pilih Divisi -- " .
                $c .
                "</option>";
            echo json_encode([
                "kop" => $kop,
            ]);
        } else {
            $kop = "<option value=\"\">Data Kosong</option>";
            echo json_encode([
                "kop" => $kop,
                "kosong" => "kopong",
            ]);
        }
    }

    public function getgroup()
    {
        $filter = [];
        $cari = strtoupper($this->input->get("q"));
        $data = $this->mmaster->getgroup($cari);
        foreach ($data->result() as $igroup) {
            $filter[] = [
                "id" => $igroup->i_kode_group_barang,
                "text" => $igroup->e_nama_group_barang,
            ];
        }
        echo json_encode($filter);
    }

    public function getkelompok()
    {
        $igroupbrg = $this->input->post("igroupbrg");
        $idivisi = $this->input->post("idivisi");
        $query = $this->mmaster->getkelompok($igroupbrg, $idivisi);
        if ($query->num_rows() > 0) {
            $c = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .=
                    "<option value=" .
                    $row->i_kode_kelompok .
                    " >" .
                    $row->e_nama_kelompok .
                    "</option>";
            }
            $kop =
                "<option value=\"\"> -- Pilih Kategori barang -- " . "</option>" .
                $c;
            echo json_encode([
                "kop" => $kop,
            ]);
        } else {
            $kop = "<option value=\"\">Data Kosong</option>";
            echo json_encode([
                "kop" => $kop,
                "kosong" => "kopong",
            ]);
        }
    }

    public function getkelompokedit()
    {
        $filter = [];
        $cari = strtoupper($this->input->post("q"));
        $igroupbrg = $this->input->post("igroupbrg");
        $idivisi = $this->input->post("idivisi");
        $data = $this->mmaster->getkelompokedit($cari, $igroupbrg, $idivisi);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->i_kode_kelompok,
                "text" => $row->e_nama_kelompok,
            ];
        }
        echo json_encode($filter);
    }

    public function getjenisedit()
    {
        $filter = [];
        $ikelompok = $this->input->get("ikelompok");
        $q = $this->input->get('q');
        $data = $this->mmaster->getjenis($ikelompok, $q);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->i_type_code,
                "text" => $row->e_type_name,
            ];
        }
        echo json_encode($filter);
    }

    public function get_product()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_product($cari);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" => $row->text,
            ];
        }
        echo json_encode($filter);
    }

    public function getjenis()
    {
        $ikelompok = $this->input->post("ikelompok");
        $query = $this->mmaster->getjenis($ikelompok);
        if ($query->num_rows() > 0) {
            $c = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .=
                    "<option value=" .
                    $row->i_type_code .
                    " >" .
                    $row->e_type_name .
                    "</option>";
            }
            $kop =
                "<option value=\"\"> -- Pilih Jenis barang -- " .
                $c .
                "</option>";
            echo json_encode([
                "kop" => $kop,
            ]);
        } else {
            $kop = "<option value=\"\">Data Kosong</option>";
            echo json_encode([
                "kop" => $kop,
                "kosong" => "kopong",
            ]);
        }
    }

    public function getdatawip()
    {
        $iproductwip = explode("|", $this->input->post("iproductwip"));
        $i_productwip = $iproductwip[0];
        $i_product_wip = $iproductwip[1];

        $iproductbasenew = "";
        $wip = strlen($i_productwip);
        if ($wip == "7") {
            $qwarna = $this->db->query(
                "SELECT i_product_base FROM tr_product_base where i_product_wip='$i_productwip' ORDER BY i_product_base DESC LIMIT 1"
            );
            if ($qwarna->num_rows() > 0) {
                $row_warna = $qwarna->row();
                $iproductbase2 = $row_warna->i_product_base;
                $imotif = substr($iproductbase2, 8, 1);
                $imotif2 = substr($iproductbase2, 0, 8);
                $ikodemotif = $imotif + 1;
                $iproductbasenew = $imotif2 . $ikodemotif;
            } else {
                $iproductbasenew = $i_productwip . "00";
            }
        } else {
            $iproductbasenew = $i_productwip;
        }

        $query = $this->mmaster->getkodebarang($i_productwip);
        if ($query->num_rows() > 0) {
            $c = "";
            $spb = $query->result();
            foreach ($spb as $row) {
                $c .=
                    "<option value=" .
                    $row->i_status_produksi .
                    " >" .
                    $row->e_status_produksi .
                    "</option>";
            }
            $kop =
                "<option value=" .
                $row->i_status_produksi .
                " >" .
                $row->e_status_produksi .
                "</option>";
            $warna =
                "<option value=" .
                $row->i_color .
                " >" .
                $row->e_color_name .
                "</option>";
            $style =
                "<option value=" .
                $row->i_style .
                " >" .
                $row->e_style_name .
                "</option>";
            $brand =
                "<option value=" .
                $row->i_brand .
                " >" .
                $row->e_brand_name .
                "</option>";
            $satuan =
                "<option value=" .
                $row->i_satuan_code .
                " >" .
                $row->e_satuan_name .
                "</option>";
            $iproductbase = $iproductbasenew;
            echo json_encode([
                "kop" => $kop,
                "warna" => $warna,
                "style" => $style,
                "brand" => $brand,
                "satuan" => $satuan,
                "iproductbase" => $iproductbase,
            ]);
        } else {
            $kop = "<option value=\"\">Data Kosong</option>";
            $warna = "<option value=\"\">Data Kosong</option>";
            $style = "<option value=\"\">Data Kosong</option>";
            $brand = "<option value=\"\">Data Kosong</option>";
            $satuan = "<option value=\"\">Data Kosong</option>";
            $iproductbase = $iproductbasenew;
            echo json_encode([
                "kop" => $kop,
                "warna" => $warna,
                "style" => $style,
                "brand" => $brand,
                "satuan" => $satuan,
                "iproductbase" => $iproductbase,
                "kosong" => "kopong",
            ]);
        }
    }

    public function getbrand()
    {
        $filter = [];
        $cari = strtoupper($this->input->get("q"));
        $data = $this->mmaster->getbrand($cari);
        foreach ($data->result() as $key) {
            $filter[] = [
                "id" => $key->i_brand,
                "text" => $key->e_brand_name,
            ];
        }
        echo json_encode($filter);
    }

    public function getstyle()
    {
        $filter = [];
        $cari = strtoupper($this->input->get("q"));
        $ibrand = strtoupper($this->input->get("ibrand"));
        $data = $this->mmaster->getstyle($cari, $ibrand);
        foreach ($data->result() as $key) {
            $filter[] = [
                "id" => $key->i_style,
                "text" => $key->e_style_name,
            ];
        }
        echo json_encode($filter);
    }

    public function getsatuanbarang()
    {
        $filter = [];
        $cari = strtoupper($this->input->get("q"));
        $data = $this->mmaster->getsatuanbarang($cari);
        foreach ($data->result() as $key) {
            $filter[] = [
                "id" => $key->i_satuan_code,
                "text" => $key->e_satuan_name,
            ];
        }
        echo json_encode($filter);
    }

    public function getstatusproduksi()
    {
        $filter = [];
        $cari = strtoupper($this->input->get("q"));
        $data = $this->mmaster->getstatusproduksi($cari);
        foreach ($data->result() as $key) {
            $filter[] = [
                "id" => $key->i_status_produksi,
                "text" => $key->e_status_produksi,
            ];
        }
        echo json_encode($filter);
    }

    public function getbarangwip()
    {
        $filter = [];
        $cari = strtoupper($this->input->get("q"));
        $data = $this->mmaster->getbarangwip($cari);

        foreach ($data->result() as $key) {
            $filter[] = [
                "id" => $key->i_product_wip . "|" . $key->i_color,
                "text" => $key->i_product_wip . "-" . $key->e_product_wipname,
            ];
        }
        echo json_encode($filter);
    }

    public function getkodebarang()
    {
        header("Content-Type: application/json", true);
        $iproductwip = explode("|", $this->input->post("iproductwip"));
        $i_productwip = $iproductwip[0];
        $i_product_wip = $iproductwip[1];

        $data = $this->mmaster->getkodebarang($i_productwip)->result_array();
        echo json_encode($data);
    }

    public function getwarnamotif()
    {
        $filter = [];
        $cari = strtoupper($this->input->get("q"));
        $i_product_base = $this->input->get("i_product_base");
        $data = $this->mmaster->getwarnamotif($cari, $i_product_base);

        foreach ($data->result() as $icolor) {
            $filter[] = [
                "id" => $icolor->i_color,
                "text" => $icolor->e_color_name,
            ];
        }
        echo json_encode($filter);
    }

    public function getwarnamotif_edit()
    {
        $filter = [];
        $cari = strtoupper($this->input->get("q"));
        $i_product_base = $this->input->get("i_product_base");
        $id_size = $this->input->get("id_size");
        $data = $this->mmaster->getwarnamotif_edit($cari, $i_product_base, $id_size);

        foreach ($data->result() as $icolor) {
            $filter[] = [
                "id" => $icolor->i_color,
                "text" => $icolor->e_color_name,
            ];
        }
        echo json_encode($filter);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $iproductbase = $this->input->post("iproductbase", true);

        $idivisi = $this->input->post("idivisi", true);

        $ikodegroupbarang = $this->input->post("igroupbrg", true);
        $ikodekelompok = $this->input->post("ikelompok", true);
        $istyle = $this->input->post("istyle", true);
        /* $iproductwip = explode("|", $this->input->post("iproductwip"));
        $i_productwip = $iproductwip[0];
        $i_product_wip_color = $iproductwip[1]; */
        // $icolor = $this->input->post("iwarna", true);
        $icolor = $this->input->post("iwarna[]", true);
        $isatuancode = $this->input->post("isatuan", true);

        $f_beli            = $this->input->post('f_beli', TRUE);

        if ($f_beli == "on") {
            $f_beli = 't';
        } else {
            $f_beli = 'f';
        }

        $f_jual            = $this->input->post('f_jual', TRUE);

        if ($f_jual == "on") {
            $f_jual = 't';
        } else {
            $f_jual = 'f';
        }

        /** default satuan set ke PCS */
        if ($isatuancode == null) {
            $isatuancode = 'PCS';
        }

        $dateproductregister = $this->input->post("dproductregister", true);
        if ($dateproductregister) {
            $tmp = explode("-", $dateproductregister);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $yearmonth = $year . $month;
            $dproductregister = $year . "-" . $month . "-" . $day;
        }
        $istatusproduksi = $this->input->post("istatusproduksi", true);
        $datetanggalpenawaran = $this->input->post("dtanggalpenawaran", true);
        if ($datetanggalpenawaran) {
            $tmp = explode("-", $datetanggalpenawaran);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $yearmonth = $year . $month;
            $dsuratpenawaran = $year . "-" . $month . "-" . $day;
        }
        $datelaunching = $this->input->post("dlaunching", true);
        if ($datelaunching) {
            $tmp = explode("-", $datelaunching);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $yearmonth = $year . $month;
            $dlaunch = $year . "-" . $month . "-" . $day;
        } else {
            $dlaunch = null;
        }
        $datestp = $this->input->post("dstp", true);
        if ($datestp) {
            $tmp = explode("-", $datestp);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $yearmonth = $year . $month;
            $dstp = $year . "-" . $month . "-" . $day;
        } else {
            $dstp = null;
        }
        $esuratpenawaran = $this->input->post("esuratpenawaran", true);
        $eremark = $this->input->post("edeskripsi", true);
        $itypecode = $this->input->post("ijenisbrg", true);
        $iclass = $this->input->post("ikelasbrg", true);
        $ibrand = $this->input->post("ibrand", true);
        $eproductbasename = $this->input->post("eproductbasename", true);
        $npanjang = $this->input->post("npanjang", true);
        $nlebar = $this->input->post("nlebar", true);
        $ntinggi = $this->input->post("ntinggi", true);
        $isatuanukuran = $this->input->post("isatuanukuran", true);
        $nberat = $this->input->post("nberat", true);
        $isatuanberat = $this->input->post("isatuanberat", true);
        $id_product_base = $this->input->post("id_product_base", true);
        $id_product_base = ($id_product_base == '') ? null : $id_product_base;
        $vhjp = str_replace(",", "", $this->input->post("ehjp", true));
        $vgrosir = str_replace(
            ",",
            "",
            $this->input->post("fhargagrosir", true)
        );
        if ($vhjp == "" || $vhjp == null) {
            $vhjp = 0;
        }
        if ($vgrosir == "" || $vgrosir == null) {
            $vgrosir = 0;
        }

        /**@params Array $id_size */
        $array_id_size = $this->input->post('id_size');

        $this->db->trans_begin();
        if (
            /* $iproductwip != "" && */
            $iproductbase != "" &&
            $eproductbasename != ""
        ) {
            $cekkode = $this->mmaster->cekkode($iproductbase);
            if ($cekkode->num_rows() > 0) {
                $data = [
                    "sukses" => false,
                    "kode" => $iproductbase,
                    "ada" => true
                ];
            } else {
                $this->Logger->write(
                    "Simpan Data " .
                        $this->global["title"] .
                        " Kode : " .
                        $iproductbase
                );

                if (is_array($icolor) || is_object($icolor)) {
                    foreach ($icolor as $color) {

                        $color_res = $this->db->query("SELECT i_color, e_color_name from tr_color where i_color = '$color' and id_company = $this->id_company and f_status = 't'")->row();

                        /** iterasi size */
                        foreach ($array_id_size as $id_size) {
                            $size = $this->db->query("SELECT i_size, e_size_name from tr_size where id = '$id_size' and id_company = $this->id_company and f_status = 't'")->row();
                            $id_product_base_new = $this->mmaster->insert($iproductbase, $eproductbasename,/* $i_productwip,$i_product_wip_color, */ $color, $isatuancode, $ikodegroupbarang, $ikodekelompok, $itypecode, $ibrand, $istyle, $istatusproduksi, $vhjp, $vgrosir, $esuratpenawaran, $dsuratpenawaran, $npanjang, $nlebar, $ntinggi, $isatuanukuran, $nberat, $isatuanberat, $eremark, $dproductregister, $iclass, $dlaunch, $dstp, $id_product_base, $id_size, $f_beli, $f_jual);
                            if ($f_beli == 't') {
                                $id_material = $this->mmaster->insert_material($iproductbase, $itypecode, $isatuancode, $eproductbasename, $eremark, $ikodekelompok, $npanjang, $nlebar, $ntinggi, $nberat, $isatuanberat, $isatuanukuran, $ikodegroupbarang, $ibrand, $istyle, $istatusproduksi, $dlaunch, $id_product_base_new, $color_res->e_color_name, $size->e_size_name, $color_res->i_color, $size->i_size);
                            }
                        }
                    }
                }
                if ($this->db->trans_status() === false) {
                    $this->db->trans_rollback();
                    $data = [
                        "sukses" => false,
                    ];
                } else {
                    $this->db->trans_commit();
                    $data = [
                        "sukses" => true,
                        "kode" => $iproductbase,
                    ];
                }
            }
            $this->load->view("pesan", $data);
        }
    }

    public function view()
    {
        $iproductbase = $this->uri->segment(4);
        $id = $this->uri->segment(5);

        $data = [
            "folder" => $this->global["folder"],
            "title" => "View " . $this->global["title"],
            "title_list" => "List " . $this->global["title"],
            "data" => $this->mmaster->cek_data($iproductbase, $id)->row(),
            "class" => $this->db->get("tr_class_product")->result(),
        ];

        $this->Logger->write("Membuka Menu View " . $this->global["title"]);
        $this->load->view($this->global["folder"] . "/vformview", $data);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        // $iproductbase = $this->uri->segment(4);
        $id = $this->uri->segment(5);

        $data = [
            "folder" => $this->global["folder"],
            "title" => "Edit " . $this->global["title"],
            "title_list" => "List " . $this->global["title"],
            "data" => $this->mmaster->cek_data($iproductbase = null, $id)->row(),
            "class" => $this->db->get("tr_class_product")->result(),
        ];
        $this->Logger->write("Membuka Menu Edit " . $this->global["title"]);

        $this->load->view($this->global["folder"] . "/vformedit", $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), "refresh");
        }

        $iproductbase = $this->input->post("iproductbase", true);
        $iproductbaseold = $this->input->post("iproductbaseold", true);
        /* $cekkode = $this->mmaster->cekkode($iproductbase, $iproductbaseold);
        if ($cekkode->num_rows() > 0) {
            $data = [
                "sukses" => false,
                "kode" => $iproductbase,
            ];
            $this->load->view("pesan", $data);
            return;
        } */
        $id = $this->input->post("id", true);

        $idivisi = $this->input->post("idivisi", true);

        $f_beli            = $this->input->post('f_beli', TRUE);

        if ($f_beli == "on") {
            $f_beli = 't';
        } else {
            $f_beli = 'f';
        }

        $f_jual            = $this->input->post('f_jual', TRUE);

        if ($f_jual == "on") {
            $f_jual = 't';
        } else {
            $f_jual = 'f';
        }

        $ikodegroupbarang = $this->input->post("igroupbrg", true);
        $ikodekelompok = $this->input->post("ikelompok", true);
        $istyle = $this->input->post("istyle", true);
        $icolor = $this->input->post("iwarna", true);
        $icolor_old = $this->input->post("iwarna_old", true);
        $isatuancode = $this->input->post("isatuan", true);
        $dateproductregister = $this->input->post("dproductregister", true);
        if ($dateproductregister) {
            $tmp = explode("-", $dateproductregister);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $yearmonth = $year . $month;
            $dproductregister = $year . "-" . $month . "-" . $day;
        } else {
            $dproductregister = NULL;
        }
        $istatusproduksi = $this->input->post("istatusproduksi", true);
        if ($istatusproduksi == null) {
            $istatusproduksi = 'STP0002'; // default status produksi
        }
        $datetanggalpenawaran = $this->input->post("dtanggalpenawaran", true);
        if ($datetanggalpenawaran) {
            $tmp = explode("-", $datetanggalpenawaran);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $yearmonth = $year . $month;
            $dsuratpenawaran = $year . "-" . $month . "-" . $day;
        } else {
            $dsuratpenawaran = NULL;
        }
        $datelaunching = $this->input->post("dlaunching", true);
        if ($datelaunching) {
            $tmp = explode("-", $datelaunching);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $yearmonth = $year . $month;
            $dlaunch = $year . "-" . $month . "-" . $day;
        } else {
            $dlaunch = null;
        }
        $datestp = $this->input->post("dstp", true);
        if ($datestp) {
            $tmp = explode("-", $datestp);
            $day = $tmp[0];
            $month = $tmp[1];
            $year = $tmp[2];
            $yearmonth = $year . $month;
            $dstp = $year . "-" . $month . "-" . $day;
        } else {
            $dstp = null;
        }
        $esuratpenawaran = $this->input->post("esuratpenawaran", true);
        $eremark = $this->input->post("edeskripsi", true);
        $itypecode = $this->input->post("ijenisbrg", true);
        $iclass = $this->input->post("ikelasbrg", true);
        $ibrand = $this->input->post("ibrand", true);
        $eproductbasename = $this->input->post("eproductbasename", true);
        $id_product_base = $this->input->post("id_product_base", true);
        $id_product_base = ($id_product_base == '') ? null : $id_product_base;
        $npanjang = $this->input->post("npanjang", true);
        if (!$npanjang) {
            $npanjang = 0;
        }
        $nlebar = $this->input->post("nlebar", true);
        if (!$nlebar) {
            $nlebar = 0;
        }
        $ntinggi = $this->input->post("ntinggi", true);
        if (!$ntinggi) {
            $ntinggi = 0;
        }
        $isatuanukuran = $this->input->post("isatuanukuran", true);
        $nberat = $this->input->post("nberat", true);
        if (!$nberat) {
            $nberat = 0;
        }
        $isatuanberat = $this->input->post("isatuanberat", true);
        $vhjp = str_replace(",", "", $this->input->post("ehjp", true));
        $vgrosir = str_replace(
            ",",
            "",
            $this->input->post("fhargagrosir", true)
        );
        if ($vhjp == "" || $vhjp == null) {
            $vhjp = 0;
        }
        if ($vgrosir == "" || $vgrosir == null) {
            $vgrosir = 0;
        }

        $id_size = $this->input->post("id_size", true);
        $id_size_old = $this->input->post("id_size_old", true);

        if ($icolor != "" && $eproductbasename != "") {
            $this->mmaster->update(
                $id,
                $eproductbasename,
                $iproductbase,
                $icolor,
                $icolor_old,
                $isatuancode,
                $ikodegroupbarang,
                $ikodekelompok,
                $itypecode,
                $ibrand,
                $istyle,
                $istatusproduksi,
                $vhjp,
                $vgrosir,
                $esuratpenawaran,
                $dsuratpenawaran,
                $npanjang,
                $nlebar,
                $ntinggi,
                $isatuanukuran,
                $nberat,
                $isatuanberat,
                $eremark,
                $dproductregister,
                $iclass,
                $dlaunch,
                $dstp,
                $id_product_base,
                $id_size,
                $id_size_old,
                $f_beli,
                $f_jual
            );
            $data = [
                "sukses" => true,
                "kode" => $iproductbase,
            ];
        } else {
            $data = [
                "sukses" => false,
            ];
        }
        $this->load->view("pesan", $data);
    }

    public function export()
    {
        /* $data = check_role($this->i_menu, 6);
        if(!$data){
            redirect(base_url(),'refresh');
        } */

        $query = $this->mmaster->data_export();
        $spreadsheet = new Spreadsheet();
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $spreadsheet
            ->getActiveSheet()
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
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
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
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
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
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "P") as $columnID) {
            $spreadsheet
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->mergeCells("A1:P3");
        /* $spreadsheet->getActiveSheet()->mergeCells("K2:P3"); */
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:P3");
        /* $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "K2:L3"); */
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "MASTER " . strtoupper($this->global["title"]))
            ->setCellValue("A5", "No")
            ->setCellValue("B5", "ID")
            ->setCellValue("C5", "Kode Barang")
            ->setCellValue("D5", "Nama Barang")
            ->setCellValue("E5", "Kode Warna")
            ->setCellValue("F5", "Warna")
            ->setCellValue("G5", "Kode Size")
            ->setCellValue("H5", "Size")
            ->setCellValue("I5", "Kode Gabungan")
            ->setCellValue("J5", "Divisi")
            ->setCellValue("K5", "Kategori")
            ->setCellValue("L5", "Sub Kategori")
            ->setCellValue("M5", "Brand")
            ->setCellValue("N5", "Series")
            ->setCellValue("O5", "Kategori Penjualan")
            ->setCellValue("P5", "Status Produksi")
            /* ->setCellValue("I5", "ID Kategori Penjualan") */;
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:P5");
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
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $data = $this->db
                    ->query(
                        "SELECT string_agg(e_class_name,', ') AS name FROM tr_class_product"
                    )
                    ->row()->name;
                $sheet = $spreadsheet->getActiveSheet();
                $validation = $sheet->getCell("O" . $kolom)->getDataValidation();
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

                $spreadsheet
                    ->setActiveSheetIndex(0)
                    ->setCellValue("A" . $kolom, $no)
                    ->setCellValue("B" . $kolom, $row->id)
                    ->setCellValue("C" . $kolom, $row->i_product_base)
                    ->setCellValue("D" . $kolom, $row->e_product_basename)
                    ->setCellValue("E" . $kolom, $row->i_color)
                    ->setCellValue("F" . $kolom, $row->e_color_name)
                    ->setCellValue("G" . $kolom, $row->i_size)
                    ->setCellValue("H" . $kolom, $row->e_size_remark)
                    ->setCellValue("I" . $kolom, $row->kode_gabungan)
                    ->setCellValue("J" . $kolom, $row->e_nama_divisi)
                    ->setCellValue("K" . $kolom, $row->e_nama_kelompok)
                    ->setCellValue("L" . $kolom, $row->e_type_name)
                    ->setCellValue("M" . $kolom, $row->brand)
                    ->setCellValue("N" . $kolom, $row->series)
                    ->setCellValue("O" . $kolom, $row->e_class_name)
                    ->setCellValue("P" . $kolom, $row->e_status_produksi)
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;
                $spreadsheet
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":P" . $kolom
                    );
                $kolom++;
                $no++;
            }
        }

        $sheet->setDataValidation("M6:P" . $kolom, $validation);
        $spreadsheet
            ->getActiveSheet()
            ->duplicateStyle($sharedStylex, "A" . $kolom . ":P" . $kolom);

        /* $kolom = 6;
        $sql = $this->db->get("tr_class_product");
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
                $spreadsheet
                    ->setActiveSheetIndex(0)
                    ->setCellValue("K" . $kolom, $row->id)
                    ->setCellValue("L" . $kolom, $row->e_class_name);
                $spreadsheet
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "K" . $kolom . ":L" . $kolom
                    );
                $kolom++;
            }
        }
        $spreadsheet
            ->getActiveSheet()
            ->duplicateStyle($sharedStylex, "K" . $kolom . ":L" . $kolom); */
        $writer = new Xlsx($spreadsheet);
        $nama_file = "Master_Barang_Jadi_" . date('Ymd_His') . ".xlsx";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
        /* }else{
            echo "<center><h1> Tidak Ada Data :(</h1></center>";
        } */
    }

    public function form_upload()
    {
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $import = $this->input->get('import');
        if ($import != null && $import == 1) {
            $this->load->view($this->global['folder'] . '/vformmain_import', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformmain', $data);
        }
    }

    public function load()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $filename = $_FILES['userfile']['name'];

        $config = array(
            'upload_path'   => "./import/master/",
            'allowed_types' => "xlsx",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            // $data = array('upload_data' => $this->upload->data());
            $inputFileName = './import/master/' . $filename;
            $spreadsheet   = IOFactory::load($inputFileName);
            $worksheet     = $spreadsheet->getActiveSheet();
            $sheet         = $spreadsheet->getSheet(0);
            $hrow          = $sheet->getHighestDataRow('A');
            for ($n = 6; $n <= $hrow; $n++) {
                $id_product = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
                $name       = strtolower($spreadsheet->getActiveSheet()->getCell('L' . $n)->getValue());
                if (($id_product != '' || $id_product != null) && ($name != '' || $name != null)) {
                    $id = $this->mmaster->get_kategori_penjualan($name);
                    if ($id->num_rows() > 0) {
                        $this->mmaster->update_product($id_product, $id->row()->id);
                    }
                }
            }
            $param =  array(
                'status' => 'berhasil'
            );
            echo json_encode($param);
        } else {
            $param =  array(
                'status' => 'gagal'
            );
            echo json_encode($param);
        }
    }

    public function get_sizes()
    {
        /** default sm */
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $data = $this->mmaster->get_sizes($cari);
        foreach ($data->result() as $row) {
            $filter[] = [
                "id" => $row->id,
                "text" => $row->e_size_name,
            ];
        }
        echo json_encode($filter);
    }

    public function get_template_import()
    {
        // $query = $this->mmaster->get_template_import();
        $spreadsheet = new Spreadsheet();
        $sheet2 = $spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle11 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStylex = new Style();

        $spreadsheet
            ->getActiveSheet()
            ->setTitle('Tambah')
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
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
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
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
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
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "U") as $columnID) {
            $spreadsheet
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $spreadsheet->getActiveSheet()->mergeCells("A1:U3");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:U3");
        $spreadsheet
            ->setActiveSheetIndex(0)
            ->setCellValue("A1", "IMPORT " . strtoupper($this->global["title"]))
            ->setCellValue("A5", "Kode Barang")
            ->setCellValue("B5", "Nama Barang")
            ->setCellValue("C5", "Warna")
            ->setCellValue("D5", "Size")
            ->setCellValue("E5", "Divisi")
            ->setCellValue("F5", "Kategori")
            ->setCellValue("G5", "Sub Kategori")
            ->setCellValue("H5", "Brand")
            ->setCellValue("I5", "Series")
            ->setCellValue("J5", "Status Produksi")
            ->setCellValue("K5", "Kategori Penjualan")
            ->setCellValue("L5", "Tgl SPH")
            ->setCellValue("M5", "Tgl Launching SPH")
            ->setCellValue("N5", "Tgl STP")
            ->setCellValue("O5", "Surat Penawaran")
            ->setCellValue("P5", "Beli")
            ->setCellValue("Q5", "Jual")
            ->setCellValue("R5", "Pareto")
            ->setCellValue("S5", "HJP")
            ->setCellValue("T5", "Harga Grosir")
            ->setCellValue("U5", "Keterangan");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:U5");

        /** coba validasi */
        $sheet = $spreadsheet->getActiveSheet();
        for ($row = 6; $row <= 1000; $row++) {
            $cell_p = "P$row";
            $cell_q = "R$row";

            $validation = $sheet->getCell($cell_p)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"Ya,Tidak"');

            $validation = $sheet->getCell($cell_q)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"Ya,Tidak"');
        }
        $spreadsheet->getActiveSheet()->getStyle("A6:U" . $row)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);

        /** Sheet update */
        $sheet2
            ->createSheet()
            ->setTitle("Update")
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

        $sheet2
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);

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
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                "left" => ["borderStyle" => Border::BORDER_THIN],
                "right" => ["borderStyle" => Border::BORDER_THIN],
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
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
            ],
            "alignment" => [
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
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
                "horizontal" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                "vertical" =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet2
            ->getDefaultStyle()
            ->getFont()
            ->setName("Calibri")
            ->setSize(9);
        foreach (range("A", "X") as $columnID) {
            $sheet2
                ->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $sheet2->getActiveSheet()->mergeCells("A1:X3");
        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle3, "A1:X3");
        $sheet2
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "UPDATE " . strtoupper($this->global["title"]))
            ->setCellValue("A5", "ID")
            ->setCellValue("B5", "Kode Barang")
            ->setCellValue("C5", "Nama Barang")
            ->setCellValue("D5", "Warna")
            ->setCellValue("E5", "Size")
            ->setCellValue("F5", "Divisi")
            ->setCellValue("G5", "Kategori")
            ->setCellValue("H5", "Sub Kategori")
            ->setCellValue("I5", "Brand")
            ->setCellValue("J5", "Series")
            ->setCellValue("K5", "Status Produksi")
            ->setCellValue("L5", "Kategori Penjualan")
            ->setCellValue("M5", "Tgl Daftar")
            ->setCellValue("N5", "Tgl SPH")
            ->setCellValue("O5", "Tgl Launching SPH")
            ->setCellValue("P5", "Tgl STP")
            ->setCellValue("Q5", "Surat Penawaran")
            ->setCellValue("R5", "Beli")
            ->setCellValue("S5", "Jual")
            ->setCellValue("T5", "Pareto")
            ->setCellValue("U5", "HJP")
            ->setCellValue("V5", "Harga Grosir")
            ->setCellValue("W5", "Keterangan")
            ->setCellValue("X5", "Act");

        $sheet2->getActiveSheet()->duplicateStyle($sharedStyle1, "A5:X5");

        $kolom = 6;
        $no = 1;
        $query = $this->mmaster->get_list_product($this->id_company);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {

                $sheet2
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $row->id)
                    ->setCellValue("B" . $kolom, $row->i_product_base)
                    ->setCellValue("C" . $kolom, $row->e_product_basename)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->e_size_name)
                    ->setCellValue("F" . $kolom, $row->e_nama_divisi)
                    ->setCellValue("G" . $kolom, $row->e_nama_kelompok)
                    ->setCellValue("H" . $kolom, $row->e_type_name)
                    ->setCellValue("I" . $kolom, $row->e_brand_name)
                    ->setCellValue("J" . $kolom, $row->e_style_name)
                    ->setCellValue("K" . $kolom, $row->e_status_produksi)
                    ->setCellValue("L" . $kolom, $row->e_class_name)
                    ->setCellValue("M" . $kolom, $row->d_daftar)
                    ->setCellValue("N" . $kolom, $row->d_surat_penawaran)
                    ->setCellValue("O" . $kolom, $row->d_launching)
                    ->setCellValue("P" . $kolom, $row->d_stp)
                    ->setCellValue("Q" . $kolom, $row->e_surat_penawaran)
                    ->setCellValue("R" . $kolom, $row->f_beli)
                    ->setCellValue("S" . $kolom, $row->f_jual)
                    ->setCellValue("T" . $kolom, $row->f_pareto)
                    ->setCellValue("U" . $kolom, $row->v_unitprice)
                    ->setCellValue("V" . $kolom, $row->v_grosir)
                    ->setCellValue("W" . $kolom, $row->e_remark)
                    ->setCellValue("X" . $kolom, '-'); // Unchecked
                    /* ->setCellValue("I" . $kolom, $row->id_class_product) */;

                $sheet2
                    ->getActiveSheet()
                    ->duplicateStyle(
                        $sharedStyle2,
                        "A" . $kolom . ":X" . $kolom
                    );

                $sheet = $sheet2->getActiveSheet();
                $validationInputUpdate = $sheet->getCell("R" . $kolom)->getDataValidation();
                $validationInputUpdate->setType(DataValidation::TYPE_LIST);
                $validationInputUpdate->setErrorStyle(DataValidation::STYLE_STOP);
                $validationInputUpdate->setAllowBlank(true);
                $validationInputUpdate->setShowInputMessage(true);
                $validationInputUpdate->setShowErrorMessage(true);
                $validationInputUpdate->setShowDropDown(true);
                $validationInputUpdate->setFormula1('"Ya,Tidak"');

                $validationInputUpdate = $sheet->getCell("S" . $kolom)->getDataValidation();
                $validationInputUpdate->setType(DataValidation::TYPE_LIST);
                $validationInputUpdate->setErrorStyle(DataValidation::STYLE_STOP);
                $validationInputUpdate->setAllowBlank(true);
                $validationInputUpdate->setShowInputMessage(true);
                $validationInputUpdate->setShowErrorMessage(true);
                $validationInputUpdate->setShowDropDown(true);
                $validationInputUpdate->setFormula1('"Ya,Tidak"');

                $validationInputUpdate = $sheet->getCell("T" . $kolom)->getDataValidation();
                $validationInputUpdate->setType(DataValidation::TYPE_LIST);
                $validationInputUpdate->setErrorStyle(DataValidation::STYLE_STOP);
                $validationInputUpdate->setAllowBlank(true);
                $validationInputUpdate->setShowInputMessage(true);
                $validationInputUpdate->setShowErrorMessage(true);
                $validationInputUpdate->setShowDropDown(true);
                $validationInputUpdate->setFormula1('"Ya,Tidak"');

                $validationInputUpdate = $sheet->getCell("X" . $kolom)->getDataValidation();
                $validationInputUpdate->setType(DataValidation::TYPE_LIST);
                $validationInputUpdate->setErrorStyle(DataValidation::STYLE_STOP);
                $validationInputUpdate->setAllowBlank(true);
                $validationInputUpdate->setShowInputMessage(true);
                $validationInputUpdate->setShowErrorMessage(true);
                $validationInputUpdate->setShowDropDown(true);
                $validationInputUpdate->setFormula1('"update,-"');

                $kolom++;
                $no++;
            }

            $sheet2->getActiveSheet()->getProtection()->setSheet(true);
            $sheet2->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            $sheet2->getActiveSheet()->getStyle("C5:L" . $kolom)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $sheet2->getActiveSheet()->getStyle("N5:X" . $kolom)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

            $sheet2->getActiveSheet()->getStyle("M5:Q" . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        }

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Import_Barang_Jadi_" . date('Ymd_His') . ".xlsx";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment;filename=" . $nama_file . "");
        header("Cache-Control: max-age=0");
        ob_end_clean();
        ob_start();
        $writer->save("php://output");
    }

    public function load_import()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $filename = $_FILES['userfile']['name'];

        $config = array(
            'upload_path'   => "./import/master/",
            'allowed_types' => "xlsx",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            // $data = array('upload_data' => $this->upload->data());
            $inputFileName = './import/master/' . $filename;
            $spreadsheet   = IOFactory::load($inputFileName);

            /** sheet tambah */
            $sheet0 = $spreadsheet->getSheet(0);
            $spreadsheet->setActiveSheetIndex(0);
            $hrow = $sheet0->getHighestDataRow('A');
            $src = [];
            for ($n = 6; $n <= $hrow; $n++) {
                $id_temp = $n;
                $i_product = strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $n)->getFormattedValue());
                $e_product_basename = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue());
                $e_color_name = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue());
                $e_size_name = strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue());
                $e_nama_divisi = strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue());
                $e_nama_kelompok = strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue());
                $e_type_name = strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue());
                $e_brand_name = strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue());
                $e_style_name = strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue());
                $e_status_produksi = strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue());
                $e_class_name = strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getFormattedValue());
                // $d_daftar = strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getFormattedValue());
                $d_sph = strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getFormattedValue());
                $d_launching = strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getFormattedValue());
                $d_stp = strtoupper($spreadsheet->getActiveSheet()->getCell('N' . $n)->getFormattedValue());
                $e_surat_penawaran = strtoupper($spreadsheet->getActiveSheet()->getCell('O' . $n)->getFormattedValue());
                $f_beli = strtoupper($spreadsheet->getActiveSheet()->getCell('P' . $n)->getFormattedValue());
                $f_jual = strtoupper($spreadsheet->getActiveSheet()->getCell('Q' . $n)->getFormattedValue());
                $f_pareto = strtoupper($spreadsheet->getActiveSheet()->getCell('R' . $n)->getFormattedValue());
                $v_unitprice = strtoupper($spreadsheet->getActiveSheet()->getCell('S' . $n)->getFormattedValue());
                $v_grosir = strtoupper($spreadsheet->getActiveSheet()->getCell('T' . $n)->getFormattedValue());
                $e_remark = strtoupper($spreadsheet->getActiveSheet()->getCell('U' . $n)->getFormattedValue());

                /** jika kode, warna & size kosong maka skip */
                if ($i_product == '' && $e_color_name == '' && $e_size_name == '') {
                    break;
                }

                $src[] = [
                    'id_temp' => $id_temp,
                    'i_product' => $i_product,
                    'e_product_basename' => $e_product_basename,
                    'e_color_name' => $e_color_name,
                    'e_size_name' => $e_size_name,
                    'e_nama_divisi' => $e_nama_divisi,
                    'e_nama_kelompok' => $e_nama_kelompok,
                    'e_type_name' => $e_type_name,
                    'e_brand_name' => $e_brand_name,
                    'e_style_name' => $e_style_name,
                    'e_status_produksi' => $e_status_produksi,
                    'e_class_name' => $e_class_name,
                    // 'd_daftar' => $d_daftar,
                    'd_daftar' => date('Y-m-d'),
                    'd_sph' => $d_sph,
                    'd_launching' => $d_launching,
                    'd_stp' => $d_stp,
                    'e_surat_penawaran' => $e_surat_penawaran,
                    'f_beli' => $f_beli,
                    'f_jual' => $f_jual,
                    'f_pareto' => $f_pareto,
                    'v_unitprice' => $v_unitprice,
                    'v_grosir' => $v_grosir,
                    'e_remark' => $e_remark,
                    'errors' => [],
                    'data' => []
                ];
            }
            // echo '<pre>'; var_dump($src); echo '</pre>'; die();

            foreach ($src as $index => $item) {
                foreach ($item as $key => $value) {
                    switch ($key) {
                        case 'e_color_name': {
                                $result = $this->validate_e_color_name($value);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_size_name': {
                                $result = $this->validate_e_size_name($value);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_nama_divisi': {
                                $result = $this->validate_e_nama_divisi($value);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_nama_kelompok': {
                                $result = $this->validate_e_nama_kelompok($value, $item['e_nama_divisi']);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_type_name': {
                                $result = $this->validate_e_type_name($value, $item['e_nama_kelompok'], $item['e_nama_divisi']);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_brand_name': {
                                $result = $this->validate_e_brand_name($value);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_style_name': {
                                $result = $this->validate_e_style_name($value, $item['e_brand_name']);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_status_produksi': {
                                $result = $this->validate_e_status_produksi($value);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_class_name': {
                                $result = $this->validate_e_class_name($value);
                                if ($result == '') {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                            /* case 'i_product': {
                                $result = $this->mmaster->cekkode($value);
                                if ($result->num_rows() > 0) {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $value;
                                }
                                break;
                            } */

                        default:
                            break;
                    }
                }
            }


            /** sheet update */
            $sheet1 = $spreadsheet->getSheet(1);
            $spreadsheet->setActiveSheetIndex(1);
            $hrow = $sheet1->getHighestDataRow('A');
            $src_update = [];
            for ($n = 6; $n <= $hrow; $n++) {
                $is_update = strtoupper($spreadsheet->getActiveSheet()->getCell('X' . $n)->getFormattedValue());
                if ($is_update != 'UPDATE') {
                    continue;
                }

                $id = strtoupper($spreadsheet->getActiveSheet()->getCell('A' . $n)->getFormattedValue());
                $i_product = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue());
                $e_product_basename = strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue());
                $e_color_name = strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue());
                $e_size_name = strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue());
                $e_nama_divisi = strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue());
                $e_nama_kelompok = strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue());
                $e_type_name = strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue());
                $e_brand_name = strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue());
                $e_style_name = strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue());
                $e_status_produksi = strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getFormattedValue());
                $e_class_name = strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getFormattedValue());
                $d_daftar = strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getFormattedValue());
                $d_sph = strtoupper($spreadsheet->getActiveSheet()->getCell('N' . $n)->getFormattedValue());
                $d_launching = strtoupper($spreadsheet->getActiveSheet()->getCell('O' . $n)->getFormattedValue());
                $d_stp = strtoupper($spreadsheet->getActiveSheet()->getCell('P' . $n)->getFormattedValue());
                $e_surat_penawaran = strtoupper($spreadsheet->getActiveSheet()->getCell('Q' . $n)->getFormattedValue());
                $f_beli = strtoupper($spreadsheet->getActiveSheet()->getCell('R' . $n)->getFormattedValue());
                $f_jual = strtoupper($spreadsheet->getActiveSheet()->getCell('S' . $n)->getFormattedValue());
                $f_pareto = strtoupper($spreadsheet->getActiveSheet()->getCell('T' . $n)->getFormattedValue());
                $v_unitprice = strtoupper($spreadsheet->getActiveSheet()->getCell('U' . $n)->getFormattedValue());
                $v_grosir = strtoupper($spreadsheet->getActiveSheet()->getCell('V' . $n)->getFormattedValue());
                $e_remark = strtoupper($spreadsheet->getActiveSheet()->getCell('W' . $n)->getFormattedValue());

                $src_update[] = [
                    'id' => $id,
                    'i_product' => $i_product,
                    'e_product_basename' => $e_product_basename,
                    'e_color_name' => $e_color_name,
                    'e_size_name' => $e_size_name,
                    'e_nama_divisi' => $e_nama_divisi,
                    'e_nama_kelompok' => $e_nama_kelompok,
                    'e_type_name' => $e_type_name,
                    'e_brand_name' => $e_brand_name,
                    'e_style_name' => $e_style_name,
                    'e_status_produksi' => $e_status_produksi,
                    'e_class_name' => $e_class_name,
                    'd_daftar' => $d_daftar,
                    'd_sph' => $d_sph,
                    'd_launching' => $d_launching,
                    'd_stp' => $d_stp,
                    'e_surat_penawaran' => $e_surat_penawaran,
                    'f_beli' => $f_beli,
                    'f_jual' => $f_jual,
                    'f_pareto' => $f_pareto,
                    'v_unitprice' => $v_unitprice,
                    'v_grosir' => $v_grosir,
                    'e_remark' => $e_remark,
                    'errors' => [],
                    'data' => []
                ];
            }

            foreach ($src_update as $index => $item) {
                foreach ($item as $key => $value) {
                    switch ($key) {
                        case 'e_color_name': {
                                $result = $this->validate_e_color_name($value);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_size_name': {
                                $result = $this->validate_e_size_name($value);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_nama_divisi': {
                                $result = $this->validate_e_nama_divisi($value);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_nama_kelompok': {
                                $result = $this->validate_e_nama_kelompok($value, $item['e_nama_divisi']);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_type_name': {
                                $result = $this->validate_e_type_name($value, $item['e_nama_kelompok'], $item['e_nama_divisi']);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_brand_name': {
                                $result = $this->validate_e_brand_name($value);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_style_name': {
                                $result = $this->validate_e_style_name($value, $item['e_brand_name']);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_status_produksi': {
                                $result = $this->validate_e_status_produksi($value);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                        case 'e_class_name': {
                                $result = $this->validate_e_class_name($value);
                                if ($result == '') {
                                    $src_update[$index]['errors'][] = $key;
                                } else {
                                    $src_update[$index]['data'][$key] = $result;
                                }
                                break;
                            }

                            /* case 'i_product': {
                                $result = $this->mmaster->cekkode($value);
                                if ($result->num_rows() > 0) {
                                    $src[$index]['errors'][] = $key;
                                } else {
                                    $src[$index]['data'][$key] = $value;
                                }
                                break;
                            } */

                        default:
                            break;
                    }
                }
            }

            $param =  array(
                'status' => 'berhasil',
                'data' => [
                    'tambah' => $src,
                    'update' => $src_update
                ]
            );
            echo json_encode($param);
        } else {
            $param =  array(
                'status' => 'gagal'
            );
            echo json_encode($param);
        }
    }

    protected function init_list()
    {
        $query = $this->mmaster->get_list_color($asArray = false);
        $this->LIST_COLOR = $query->result_array();

        $query = $this->mmaster->get_list_divisi($asArray = false);
        $this->LIST_DIVISI = $query->result_array();

        $query = $this->mmaster->get_list_kategori($asArray = false);
        $this->LIST_KATEGORI = $query->result_array();

        $query = $this->mmaster->get_list_sub_kategori($asArray = false);
        $this->LIST_SUB_KATEGORI = $query->result_array();

        $query = $this->mmaster->get_list_size($asArray = false);
        $this->LIST_SIZE = $query->result_array();

        $query = $this->mmaster->get_list_brand($asArray = false);
        $this->LIST_BRAND = $query->result_array();

        $query = $this->mmaster->get_list_series($asArray = false);
        $this->LIST_SERIES = $query->result_array();

        $query = $this->mmaster->get_list_status_produksi($asArray = false);
        $this->LIST_STATUS_PRODUKSI = $query->result_array();

        $query = $this->mmaster->get_list_class_product($asArray = false);
        $this->LIST_CLASS_PRODUCT = $query->result_array();        
    }

    private function normalize_text($text)
    {
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/\x{00A0}/u', ' ', $text); // nbsp
        $text = preg_replace('/\s+/', ' ', $text);

        return trim(mb_strtolower($text));
    }

    private function validate_e_color_name($e_color_name)
    {        
        foreach (@$this->LIST_COLOR as $item) {
            if (trim(strtolower($item['e_color_name'])) == trim(strtolower($e_color_name))) {
                return $item['i_color'];
            }
        }
        return '';
    }

    private function validate_e_nama_divisi($e_nama_divisi)
    {
        foreach (@$this->LIST_DIVISI as $item) {
            if (trim(strtolower($item['e_nama_divisi'])) == trim(strtolower($e_nama_divisi))) {
                return $item['i_kode_divisi'];
            }
        }
        return '';
    }

    private function validate_e_nama_kelompok($e_nama_kelompok, $e_nama_divisi)
    {
        foreach (@$this->LIST_KATEGORI as $item) {
            if (
                (trim(strtolower($item['e_nama_kelompok'])) == trim(strtolower($e_nama_kelompok)))
                &&
                (trim(strtolower($item['e_nama_divisi'])) == trim(strtolower($e_nama_divisi)))
            ) {
                return $item['i_kode_kelompok'];
            }
        }
        return '';
    }

    private function validate_e_type_name($e_type_name, $e_nama_kelompok, $e_nama_divisi)
    {
        foreach (@$this->LIST_SUB_KATEGORI as $item) {
            if (
                (trim(strtolower($item['e_type_name'])) == trim(strtolower($e_type_name)))
                &&
                ((trim(strtolower($item['e_nama_kelompok'])) == trim(strtolower($e_nama_kelompok))))
                &&
                ((trim(strtolower($item['e_nama_divisi'])) == trim(strtolower($e_nama_divisi))))
            ) {
                return $item['i_type_code'];
            }
        }
        return '';
    }

    private function validate_e_size_name($e_size_name)
    {
        foreach (@$this->LIST_SIZE as $item) {
            if (trim(strtolower($item['e_size_name'])) == trim(strtolower($e_size_name))) {
                // return $item['i_size'];
                return $item['id'];
            }
        }
        return '';
    }

    private function validate_e_brand_name($e_brand_name)
    {
        foreach (@$this->LIST_BRAND as $item) {
            if (trim(strtolower($item['e_brand_name'])) == trim(strtolower($e_brand_name))) {
                return $item['i_brand'];
            }
        }
        return '';
    }

    private function validate_e_style_name($e_style_name, $e_brand_name)
    {
        foreach (@$this->LIST_SERIES as $item) {
            if (
                (trim(strtolower($item['e_style_name'])) == trim(strtolower($e_style_name)))
                &&
                (trim(strtolower($item['e_brand_name'])) == trim(strtolower($e_brand_name)))
            ) {
                return $item['i_style'];
            }
        }
        return '';
    }

    private function validate_e_status_produksi($e_status_produksi)
    {
        foreach (@$this->LIST_STATUS_PRODUKSI as $item) {
            if (trim(strtolower($item['e_status_produksi'])) == trim(strtolower($e_status_produksi))) {
                return $item['i_status_produksi'];
            }
        }
        return '';
    }

    private function validate_e_class_name($e_class_name)
    {
        foreach (@$this->LIST_CLASS_PRODUCT as $item) {
            $_e_class_name = preg_replace('/^\d+\.\s*/', '', $e_class_name);
            if (trim(strtolower($item['e_class_name'])) == trim(strtolower($_e_class_name))) {
                return $item['id'];
            }
        }
        return '';
    }

    public function import()
    {
        $response = [
            "status" => false,
        ];

        $query = $this->input->post('query');
        $items = $this->input->post('items');

        $this->db->trans_begin();

        /** import tambah data */
        foreach (@$items as $item) {
            $id = @$item['id'] ?? null;
            $i_product = $item['i_product'];
            $e_product_basename = $item['e_product_basename'];
            $i_color = $item['i_color'];
            $i_brand = $item['i_brand'];
            $id_class_product = $item['id_class_product'];
            $i_kode_kelompok = $item['i_kode_kelompok'];
            $i_type_code = $item['i_type_code'];
            $i_style = $item['i_style'];
            $id_size = $item['id_size'];
            $i_status_produksi = $item['i_status_produksi'];

            $d_daftar = null;
            if (intval(@$item['d_daftar']) > 0) {
                $d_daftar = $item['d_daftar'];
            }

            $d_launching = null;
            if (intval(@$item['d_launching']) > 0) {
                $d_launching = $item['d_launching'];
            }

            $d_sph = null;
            if (intval(@$item['d_sph']) > 0) {
                $d_sph = $item['d_sph'];
            }

            $d_stp = null;
            if (intval(@$item['d_stp']) > 0) {
                $d_stp = $item['d_stp'];
            }

            $e_surat_penawaran = $item['e_surat_penawaran'];
            $f_beli = 'f';
            if (@$item['f_beli'] != null && strtolower($item['f_beli']) == 'ya') {
                $f_beli = 't';
            }
            $f_jual = 'f';
            if (@$item['f_jual'] != null && strtolower($item['f_jual']) == 'ya') {
                $f_jual = 't';
            }

            $f_pareto = 'f';
            if (@$item['f_pareto'] != null && strtolower($item['f_pareto']) == 'ya') {
                $f_pareto = 't';
            }

            $v_unitprice = 0;
            $_v_unitprice = str_replace(",", "", $item['v_unitprice']);
            if ((int) $_v_unitprice > 0) {
                $v_unitprice = $_v_unitprice;
            }

            $v_grosir = 0;
            $_v_grosir = str_replace(",", "", $item['v_grosir']);
            if ((int) $_v_grosir > 0) {
                $v_grosir = $_v_grosir;
            }

            $e_remark = $item['e_remark'];

            /** default params */
            $i_satuan_code = 'PCS';
            $i_kode_group_barang = 'GRB0003';

            if (strtolower($query) == 'add') {
                /* $cekkode = $this->mmaster->cekkode($i_product);
                if ($cekkode->num_rows() > 0) {
                    $response['status'] = false;
                    $response['message'] = "Kode Barang $i_product sudah ada";
                    echo json_encode($response);
                    return;
                } */
                $this->mmaster->insert(
                    $i_product,
                    $e_product_basename,
                    $i_color,
                    $i_satuan_code,
                    $i_kode_group_barang,
                    $i_kode_kelompok,
                    $i_type_code,
                    $i_brand,
                    $i_style,
                    $i_status_produksi,
                    $v_unitprice,
                    $v_grosir,
                    $e_surat_penawaran,
                    $dsuratpenawaran = $d_sph,
                    $npanjang = null,
                    $nlebar = null,
                    $ntinggi = null,
                    $isatuanukuran = null,
                    $nberat = null,
                    $isatuanberat = null,
                    $e_remark,
                    $d_daftar,
                    $id_class_product,
                    $d_launching,
                    $d_stp,
                    $id_product_base = null,
                    $id_size,
                    $f_beli,
                    $f_jual,
                    $f_pareto
                );
            }

            if (@$id != null && strtolower($query) == 'update') {
                $this->mmaster->update_skip(
                    $id,
                    $e_product_basename,
                    $i_product,
                    $i_color,
                    null,
                    $i_satuan_code,
                    $i_kode_group_barang,
                    $i_kode_kelompok,
                    $i_type_code,
                    $i_brand,
                    $i_style,
                    $i_status_produksi,
                    $v_unitprice,
                    $v_grosir,
                    $e_surat_penawaran,
                    $dsuratpenawaran = $d_sph,
                    $npanjang = null,
                    $nlebar = null,
                    $ntinggi = null,
                    $isatuanukuran = null,
                    $nberat = null,
                    $isatuanberat = null,
                    $e_remark,
                    $d_daftar,
                    $id_class_product,
                    $d_launching,
                    $d_stp,
                    $id_product_base = null,
                    $id_size,
                    $id_size_old = null,
                    $f_beli,
                    $f_jual,
                    $f_pareto
                );
                //     $this->mmaster->insert_conflict($id, $e_product_basename, $i_product, $i_color, null, $i_satuan_code,
                //         $i_kode_group_barang, $i_kode_kelompok, $i_type_code, $i_brand, $i_style, $i_status_produksi,
                //         $v_unitprice, $v_grosir, $e_surat_penawaran, $dsuratpenawaran=$d_sph,
                //         $npanjang=0, $nlebar=0, $ntinggi=0, $isatuanukuran=null, $nberat=0,
                //         $isatuanberat=null, $e_remark,
                //         $d_daftar, $id_class_product, $d_launching,
                //         $d_stp, $id_product_base=null, $id_size,
                //         $id_size_old=null, $f_beli, $f_jual, $this->id_company
                //     );
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write("Import master produk " . $this->global["title"]);

            $response = [
                "status" => true,
            ];
        }
        echo json_encode($response);
    }

    public function remove_older_product_wip()
    {
        $result = [
            'data' => [],
            'status' => 'error',
            'message' => 'Unknown Error'
        ];

        $query = $this->mmaster->get_duplicate_product_wip($this->id_company);
        if ($query->num_rows() >= 1) {

            $this->db->trans_begin();

            $counter = 0;
            $data = [];

            foreach ($query->result() as $row) {
                $_data = [
                    'id_product_wip_old' => $row->id_product_wip_old,
                    'id_product_wip_new' => $row->id_product_wip_new
                ];
                $query = $this->mmaster->remove_older_product_wip($row->id_product_wip_old, $row->id_product_wip_new);

                $data[] = $_data;
                $counter += 1;
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write(
                    "remove_older_product_wip "
                );

                $result['data'] = $data;
                $result['status'] = 'success';
                $result['message'] = "$counter product successfully updated";
            }
        }

        echo json_encode($result);
    }
}

/* End of file Cform.php */
