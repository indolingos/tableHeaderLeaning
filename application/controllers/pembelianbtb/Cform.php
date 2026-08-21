<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '20207';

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
            'list_title' => 'List Order Pembelian',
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
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function daftarop()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }

        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => 'List Order Pembelian',
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu Daftar OP ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlistop', $data);
    }

    function dataop()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }

        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        echo $this->mmaster->dataop($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $cekBarcode = $this->db->query("SELECT f_barcode_roll, d_barcode_roll FROM public.company where id = '$this->id_company'")->row();

        $id = $this->uri->segment(4);
        $id_pp = $this->uri->segment(5);

        if ($cekBarcode->f_barcode_roll == 't' && date('Y-m-d') >= $cekBarcode->d_barcode_roll) {
            $detail = $this->mmaster->getdataopitem_new($id, $id_pp)->result();
        } else {
            $detail = $this->mmaster->getdataopitem($id, $id_pp)->result();
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id' => $id,
            'id_pp' => $id_pp,
            'dfrom'      => $this->uri->segment(6),
            'dto'        => $this->uri->segment(7),
            'bagian'     => $this->mmaster->gudang()->result(),
            'number'     => "BTB-" . date('ym') . "-123456",
            'data'       => $this->mmaster->getdataop($id, $id_pp)->row(),
            'detail'     => $detail,
            'satuan'     => $this->mmaster->satuan()->result(),
        );

        $this->Logger->write('Membuka Menu Input ' . $this->global['title']);

        if ($cekBarcode->f_barcode_roll == 't' && date('Y-m-d') >= $cekBarcode->d_barcode_roll) {
            $this->load->view($this->global['folder'] . '/vformadd_new', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformadd', $data);
        }
    }

    public function daftaroptransfer()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }

        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => 'List Order Pembelian SJ Transfer',
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu Daftar OP Transfer ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlistoptransfer', $data);
    }

    function dataoptransfer()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }

        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        echo $this->mmaster->dataoptransfer($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function tambahtransfer()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $cekBarcode = $this->db->query("SELECT f_barcode_roll, d_barcode_roll FROM public.company where id = '$this->id_company'")->row();

        $id_sj = $this->uri->segment(4);
        $id = $this->uri->segment(5);
        $id_pp = decrypt_url($this->uri->segment(6));

        if ($cekBarcode->f_barcode_roll == 't' && date('Y-m-d') >= $cekBarcode->d_barcode_roll) {
            $detail = $this->mmaster->getdataopitemtransfer_new($id, $id_pp, $id_sj)->result();
        } else {
            $detail = $this->mmaster->getdataopitemtransfer($id, $id_pp, $id_sj)->result();
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id_sj' => $id_sj,
            'id' => $id,
            'id_pp' => $id_pp,
            'dfrom'      => $this->uri->segment(7),
            'dto'        => $this->uri->segment(8),
            'bagian'     => $this->mmaster->gudang()->result(),
            'number'     => "BTB-" . date('ym') . "-123456",
            'data'       => $this->mmaster->getdataoptransfer($id, $id_pp, $id_sj)->row(),
            'detail'     => $detail,
            'satuan'     => $this->mmaster->satuan()->result(),
        );

        $this->Logger->write('Membuka Menu Input ' . $this->global['title']);

        if ($cekBarcode->f_barcode_roll == 't' && date('Y-m-d') >= $cekBarcode->d_barcode_roll) {
            $this->load->view($this->global['folder'] . '/vformadd_transfer_new', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformadd_transfer', $data);
        }
    }

    public function bagian()
    {
        $filter = [];
        if ($this->input->get('ibagian') != '') {
            $data = $this->mmaster->bagian(str_replace("'", "", $this->input->get('q')), $this->input->get('ibagian'));
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->i_bagian,
                    'text' => $row->e_bagian_name,
                );
            }
            echo json_encode($filter);
        } else {
            echo json_encode($filter);
        }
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

    public function get_satuan()
    {
        $filter = [];

        $q = str_replace("'", "", $this->input->get('q'));

        $data = $this->db->query("select * from tr_satuan ts where id_company = '$this->id_company' and f_status = true and e_satuan_name ILIKE '%$q%'");
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->i_satuan_code,
                    'text' => $row->i_satuan_code . ' - ' . $row->e_satuan_name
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

    public function generatebarcode()
    {
        $this->db->trans_begin();

        $header = $this->input->post('header');
        $detail = $this->input->post('detail');

        $id_header = $header['id_btb'];

        // JIKA TIDAK MEMILIKI ID BTB ATAU HEADER MAKA INSERT DATA
        if ($id_header == '' || $id_header == null) {
            $id_header = $this->mmaster->runningid();

            $ibtb      = $header['ibtb'];
            $dbtb = date('Y-m-d', strtotime($header['dbtb']));
            $isj       = $header['isj'];
            $dsj  = date('Y-m-d', strtotime($header['dsj']));
            $isupplier = $header['isupplier'];
            $esupplier = $header['esupplier'];
            $igudang   = $header['igudang'];
            $remark   = $header['remark'];

            $data = array(
                'id'                => $id_header,
                'i_btb'             => $ibtb,
                'd_btb'             => $dbtb,
                'i_sj_supplier'     => $isj,
                'd_sj_supplier'     => $dsj,
                'i_supplier'        => $isupplier,
                'i_bagian'          => $igudang,
                'e_supplier_name'   => $esupplier,
                'bagian_pembuat'    => $igudang,
                'e_remark'          => $remark,
                'id_company'        => $this->id_company,
                'd_entry'           => current_datetime(),
            );
            $this->db->insert('tm_btb', $data);
        }

        // insert barcode
        $i_material                 = $detail['i_material'];
        $i_satuan_barcode           = $detail['i_satuan_barcode'];
        $n_qty_btb                  = $detail['qty_btb'];
        $i_satuan_btb_barcode       = $detail['i_satuan_btb_barcode'];
        $n_qty_prod                 = $detail['qty_produksi'];
        $i_satuan_produksi_barcode  = $detail['i_satuan_produksi_barcode'];

        // simpan ke tabel barcode
        $sql = "INSERT INTO tm_btb_barcode (
                    id_btb, id_company, i_material, i_satuan_code_barcode,
                    n_qty_btb, i_satuan_code_btb, n_qty_prod, i_satuan_code_prod
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                RETURNING id";

        $query = $this->db->query($sql, array(
            $id_header,
            $this->id_company,
            $i_material,
            $i_satuan_barcode,
            $n_qty_btb,
            $i_satuan_btb_barcode,
            $n_qty_prod,
            $i_satuan_produksi_barcode
        ));
        $id_barcode = $query->row()->id;

        $kode_barcode = $this->db->query("select * from convert_barcode_roll($id_barcode)")->row()->convert_barcode_roll;

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            echo json_encode([
                'success' => false,
                'kode_barcode' => null,
                'id_btb' => null
            ]);
        } else {
            $this->db->trans_commit();

            echo json_encode([
                'success' => true,
                'kode_barcode' => $kode_barcode,
                'id_btb' => $id_header
            ]);
        }
    }

    public function deletebarcode()
    {
        $kode_barcode = $this->input->post('kode_barcode', true);

        $id_barcode = $this->db->query("select * from reconvert_barcode_roll('$kode_barcode')")->row()->reconvert_barcode_roll;

        $this->db->where('id', $id_barcode);
        $deleted = $this->db->delete('tm_btb_barcode');

        if ($deleted) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibtb      = $this->input->post('ibtb', true);
        $dbtb      = date('Y-m-d', strtotime($this->input->post('dbtb', true)));
        $thbl      = date('ym', strtotime($dbtb));
        $tahun     = date('Y', strtotime($dbtb));
        $isupplier = $this->input->post('isupplier', true);
        $esupplier = $this->input->post('esupplier', true);
        $isj       = $this->input->post('isj', true);
        $dsj       = date('Y-m-d', strtotime($this->input->post('dsj', true)));
        $idop      = $this->input->post('idop', true);
        $ibagian   = $this->input->post('ibagian', true);
        $igudang   = $this->input->post('igudang', true);
        $remark    = $this->input->post('remark', true);
        $jml       = $this->input->post('jml', true);
        $ibtb      = $this->mmaster->runningnumber($thbl, $tahun, $igudang);
        if ($isupplier != '' && $ibtb != '' && $dbtb != '' && $idop != '' && $jml > 0) {
            $i_material      = $this->input->post('imaterial[]', true);
            $id_pp           = $this->input->post('idpp[]', true);
            $i_satuan_eks    = $this->input->post('isatuaneks[]', true);
            $n_quantity_eks  = str_replace(',', '', $this->input->post('nquantityeks[]', true));
            $i_satuan        = $this->input->post('isatuan[]', true);
            $e_note          = $this->input->post('e_note[]', true);
            $n_quantity      = str_replace(',', '', $this->input->post('nquantity[]', true));
            $hargaop         = str_replace(',', '', $this->input->post('hrgop[]', true));
            $toleransi       = str_replace(',', '', $this->input->post('toleransi[]', true));
            $e_operator      = $this->input->post('eoperator[]', true);
            $n_faktor        = $this->input->post('nfaktor[]', true);
            $i_konversi      = $this->input->post('ikonversi[]', true);
            // $cekdata         = $this->mmaster->cek_kode($ibtb,$igudang);
            /* if ($cekdata->num_rows()>0) {
                $data = array(
                    'sukses' => false,
                    'kode'   => '',
                    'id'     => '',
                );
            }else{ */
            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $this->mmaster->insertheader($id, $ibtb, $dbtb, $isj, $dsj, $isupplier, $ibagian, $remark, $esupplier, $igudang);
            $no = 0;
            $valid_detail = 0;
            foreach ($i_material as $imaterial) {
                $imaterial    = $imaterial;
                $idpp         = $id_pp[$no];
                $isatuaneks   = $i_satuan_eks[$no];
                $nquantityeks = $n_quantity_eks[$no];
                $isatuan      = $i_satuan[$no];
                if (!empty($e_note[$no])) {
                    $note     = $e_note[$no];
                } else {
                    $note     = null;
                }
                $nquantity    = $n_quantity[$no];
                $price        = $hargaop[$no];
                $n_toleransi  = $toleransi[$no];
                $eoperator    = !strlen($e_operator[$no]) ? '*' : $e_operator[$no];
                $nfaktor      = !strlen($n_faktor[$no]) ? 1 : $n_faktor[$no];
                $ikonversi    = !strlen($i_konversi[$no]) ? 'LM' : $i_konversi[$no];
                // if (($imaterial != '' || $imaterial != null) && $nquantity > 0) {
                if (!empty($imaterial) && $nquantity > 0) {
                    // var_dump($id,$idop,$imaterial,$isatuaneks,$nquantityeks,$isatuan,$nquantity,$price,$idpp,$note,$n_toleransi);
                    $this->mmaster->insertdetail($id, $idop, $imaterial, $isatuaneks, $nquantityeks, $isatuan, $nquantity, $price, $idpp, $note, $n_toleransi, $eoperator, $nfaktor, $ikonversi);
                    $valid_detail++;
                }
                $no++;
            }
            // die;
            if ($this->db->trans_status() === false || $valid_detail == 0) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'kode'   => '',
                    'id'     => '',
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $ibtb . ' Id : ' . $id);
                $data = array(
                    'sukses' => true,
                    'kode'   => $ibtb,
                    'id'     => $id,
                );
            }
            /* } */
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => '',
                'id'     => '',
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function simpan_new()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_btb      = $this->input->post('id_btb', true);

        $ibtb      = $this->input->post('ibtb', true);
        $dbtb      = date('Y-m-d', strtotime($this->input->post('dbtb', true)));
        $thbl      = date('ym', strtotime($dbtb));
        $tahun     = date('Y', strtotime($dbtb));
        $isupplier = $this->input->post('isupplier', true);
        $esupplier = $this->input->post('esupplier', true);
        $isj       = $this->input->post('isj', true);
        $dsj       = date('Y-m-d', strtotime($this->input->post('dsj', true)));
        $idop      = $this->input->post('idop', true);
        $ibagian   = $this->input->post('ibagian', true);
        $igudang   = $this->input->post('igudang', true);
        $remark    = $this->input->post('remark', true);
        $jml       = $this->input->post('jml', true);
        $ibtb      = $this->mmaster->runningnumber($thbl, $tahun, $igudang);
        if ($isupplier != '' && $ibtb != '' && $dbtb != '' && $idop != '' && $jml > 0) {
            $i_material      = $this->input->post('imaterial[]', true);
            $id_pp           = $this->input->post('idpp[]', true);
            $i_satuan_eks    = $this->input->post('isatuaneks[]', true);
            $n_quantity_eks  = str_replace(',', '', $this->input->post('nquantityeks[]', true));
            $i_satuan        = $this->input->post('i_satuan_btb[]', true);
            $e_note          = $this->input->post('e_note[]', true);
            $n_quantity      = str_replace(',', '', $this->input->post('nquantity[]', true));
            $hargaop         = str_replace(',', '', $this->input->post('hrgop[]', true));
            $toleransi       = str_replace(',', '', $this->input->post('toleransi[]', true));
            $e_operator      = $this->input->post('eoperator[]', true);
            $n_faktor        = $this->input->post('nfaktor[]', true);
            $i_konversi      = $this->input->post('i_satuan_produksi[]', true);

            $this->db->trans_begin();

            $id = $id_btb;
            if (!$id || $id == '') {
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id, $ibtb, $dbtb, $isj, $dsj, $isupplier, $ibagian, $remark, $esupplier, $igudang);
            } else {
                $this->mmaster->updateheader($id, $ibtb, $dbtb, $isj, $dsj, $isupplier, $ibagian, $remark, $esupplier, $igudang);
            }

            $no = 0;
            foreach ($i_material as $imaterial) {
                $imaterial    = $imaterial;
                $idpp         = $id_pp[$no];
                $isatuaneks   = $i_satuan_eks[$no];
                $nquantityeks = $n_quantity_eks[$no];
                $isatuan      = $i_satuan[$no];
                if (!empty($e_note[$no])) {
                    $note     = $e_note[$no];
                } else {
                    $note     = null;
                }
                $nquantity    = $n_quantity[$no];
                $price        = $hargaop[$no];
                $n_toleransi  = $toleransi[$no];
                $eoperator    = !strlen($e_operator[$no]) ? '*' : $e_operator[$no];
                $nfaktor      = !strlen($n_faktor[$no]) ? 1 : $n_faktor[$no];
                $ikonversi    = !strlen($i_konversi[$no]) ? 'LM' : $i_konversi[$no];
                if (($imaterial != '' || $imaterial != null) && $nquantity > 0) {
                    $this->mmaster->insertdetail($id, $idop, $imaterial, $isatuaneks, $nquantityeks, $isatuan, $nquantity, $price, $idpp, $note, $n_toleransi, $eoperator, $nfaktor, $ikonversi);
                }
                $no++;
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'kode'   => '',
                    'id'     => '',
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $ibtb . ' Id : ' . $id);
                $data = array(
                    'sukses' => true,
                    'kode'   => $ibtb,
                    'id'     => $id,
                );
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => '',
                'id'     => '',
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function changestatus()
    {

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        $this->db->trans_begin();
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->i_level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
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
            'bagian'     => $this->mmaster->gudang()->result(),
            'data'       => $this->mmaster->getdata($this->uri->segment(4))->row(),
            'detail'     => $this->mmaster->getdataitem($this->uri->segment(4))->result(),
            'satuan'     => $this->mmaster->satuan()->result(),
        );

        $this->Logger->write('Membuka Menu Detail ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $d_document = $this->db->query("SELECT d_btb FROM tm_btb WHERE id = $id")->row()->d_btb;
        $cekBarcode = $this->db->query("SELECT f_barcode_roll, d_barcode_roll FROM public.company where id = '$this->id_company'")->row();

        if ($cekBarcode->f_barcode_roll == 't' && $d_document >= $cekBarcode->d_barcode_roll) {
            $detail = $this->mmaster->getdataitem_new($this->uri->segment(4))->result();
        } else {
            $detail = $this->mmaster->getdataitem($this->uri->segment(4))->result();
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'number'     => "BTB-" . date('ym') . "-123456",
            'bagian'     => $this->mmaster->gudang()->result(),
            'data'       => $this->mmaster->getdata($this->uri->segment(4))->row(),
            'detail'     => $detail,
            'satuan'     => $this->mmaster->satuan()->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        if ($cekBarcode->f_barcode_roll == 't' && $d_document >= $cekBarcode->d_barcode_roll) {
            $this->load->view($this->global['folder'] . '/vformedit_new', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformedit', $data);
        }
    }

    public function update_new()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id        = $this->input->post('id', true);
        $ibtb      = $this->input->post('ibtb', true);
        $ibtbold   = $this->input->post('ibtbold', true);
        $dbtb      = date('Y-m-d', strtotime($this->input->post('dbtb', true)));
        $isupplier = $this->input->post('isupplier', true);
        $esupplier = $this->input->post('esupplier', true);
        $isj       = $this->input->post('isj', true);
        $dsj       = date('Y-m-d', strtotime($this->input->post('dsj', true)));
        $idop      = $this->input->post('idop', true);
        $ibagian   = $this->input->post('ibagian', true);
        $igudang   = $this->input->post('igudang', true);
        $igudangold = $this->input->post('igudangold', true);
        $remark    = $this->input->post('remark', true);
        $jml       = $this->input->post('jml', true);
        if ($id != '' && $ibagian != '' && $isupplier != '' && $ibtb != '' && $dbtb != '' && $idop != '' && $jml > 0) {
            $i_material      = $this->input->post('imaterial[]', true);
            $id_pp           = $this->input->post('idpp[]', true);
            $i_satuan_eks    = $this->input->post('isatuaneks[]', true);
            $n_quantity_eks  = str_replace(',', '', $this->input->post('nquantityeks[]', true));
            $i_satuan        = $this->input->post('i_satuan_btb[]', true);
            $e_note          = $this->input->post('e_note[]', true);
            $n_quantity      = str_replace(',', '', $this->input->post('nquantity[]', true));
            $hargaop         = str_replace(',', '', $this->input->post('hrgop[]', true));
            $toleransi       = str_replace(',', '', $this->input->post('toleransi[]', true));
            $e_operator      = $this->input->post('eoperator[]', true);
            $n_faktor        = $this->input->post('nfaktor[]', true);
            $i_konversi      = $this->input->post('i_satuan_produksi[]', true);
            $cekdata         = $this->mmaster->cek_kode($ibtbold, $igudangold);
            if ($cekdata->num_rows() > 0) {
                //echo "string";
                $this->db->trans_begin();
                $this->mmaster->updateheader($id, $ibtb, $dbtb, $isj, $dsj, $isupplier, $ibagian, $remark, $esupplier, $igudang);
                $this->mmaster->deletedetail($id);
                $no = 0;
                foreach ($i_material as $imaterial) {
                    $imaterial    = $imaterial;
                    $idpp         = $id_pp[$no];
                    $isatuaneks   = $i_satuan_eks[$no];
                    $nquantityeks = $n_quantity_eks[$no];
                    $isatuan      = $i_satuan[$no];
                    if (!empty($e_note[$no])) {
                        $note     = $e_note[$no];
                    } else {
                        $note     = null;
                    }
                    $nquantity    = $n_quantity[$no];
                    $price        = $hargaop[$no];
                    $n_toleransi  = $toleransi[$no];
                    $eoperator    = !strlen($e_operator[$no]) ? '*' : $e_operator[$no];
                    $nfaktor      = !strlen($n_faktor[$no]) ? 1 : $n_faktor[$no];
                    $ikonversi    = !strlen($i_konversi[$no]) ? 'LM' : $i_konversi[$no];
                    if (($imaterial != '' || $imaterial != null) && $nquantity > 0) {
                        $this->mmaster->insertdetail($id, $idop, $imaterial, $isatuaneks, $nquantityeks, $isatuan, $nquantity, $price, $idpp, $note, $n_toleransi, $eoperator, $nfaktor, $ikonversi);
                    }
                    $no++;
                }
                if ($this->db->trans_status() === false) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => '',
                    );
                } else {
                    $this->db->trans_commit();
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $ibtb . ' Id : ' . $id);
                    $data = array(
                        'sukses' => true,
                        'kode'   => $ibtb,
                        'id'     => $id,
                    );
                }
            } else {
                $data = array(
                    'sukses' => false,
                    'kode'   => '',
                );
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => '',
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id        = $this->input->post('id', true);
        $ibtb      = $this->input->post('ibtb', true);
        $ibtbold   = $this->input->post('ibtbold', true);
        $dbtb      = date('Y-m-d', strtotime($this->input->post('dbtb', true)));
        $isupplier = $this->input->post('isupplier', true);
        $esupplier = $this->input->post('esupplier', true);
        $isj       = $this->input->post('isj', true);
        $dsj       = date('Y-m-d', strtotime($this->input->post('dsj', true)));
        $idop      = $this->input->post('idop', true);
        $ibagian   = $this->input->post('ibagian', true);
        $igudang   = $this->input->post('igudang', true);
        $igudangold = $this->input->post('igudangold', true);
        $remark    = $this->input->post('remark', true);
        $jml       = $this->input->post('jml', true);
        if ($id != '' && $ibagian != '' && $isupplier != '' && $ibtb != '' && $dbtb != '' && $idop != '' && $jml > 0) {
            $i_material      = $this->input->post('imaterial[]', true);
            $id_pp           = $this->input->post('idpp[]', true);
            $i_satuan_eks    = $this->input->post('isatuaneks[]', true);
            $n_quantity_eks  = str_replace(',', '', $this->input->post('nquantityeks[]', true));
            $i_satuan        = $this->input->post('isatuan[]', true);
            $e_note          = $this->input->post('e_note[]', true);
            $n_quantity      = str_replace(',', '', $this->input->post('nquantity[]', true));
            $hargaop         = str_replace(',', '', $this->input->post('hrgop[]', true));
            $toleransi       = str_replace(',', '', $this->input->post('toleransi[]', true));
            $e_operator      = $this->input->post('eoperator[]', true);
            $n_faktor        = $this->input->post('nfaktor[]', true);
            $i_konversi      = $this->input->post('ikonversi[]', true);
            $cekdata         = $this->mmaster->cek_kode($ibtbold, $igudangold);
            if ($cekdata->num_rows() > 0) {
                //echo "string";
                $this->db->trans_begin();
                $this->mmaster->updateheader($id, $ibtb, $dbtb, $isj, $dsj, $isupplier, $ibagian, $remark, $esupplier, $igudang);
                $this->mmaster->deletedetail($id);
                $no = 0;
                foreach ($i_material as $imaterial) {
                    $imaterial    = $imaterial;
                    $idpp         = $id_pp[$no];
                    $isatuaneks   = $i_satuan_eks[$no];
                    $nquantityeks = $n_quantity_eks[$no];
                    $isatuan      = $i_satuan[$no];
                    if (!empty($e_note[$no])) {
                        $note     = $e_note[$no];
                    } else {
                        $note     = null;
                    }
                    $nquantity    = $n_quantity[$no];
                    $price        = $hargaop[$no];
                    $n_toleransi  = $toleransi[$no];
                    $eoperator    = !strlen($e_operator[$no]) ? '*' : $e_operator[$no];
                    $nfaktor      = !strlen($n_faktor[$no]) ? 1 : $n_faktor[$no];
                    $ikonversi    = !strlen($i_konversi[$no]) ? 'LM' : $i_konversi[$no];
                    if (($imaterial != '' || $imaterial != null) && $nquantity > 0) {
                        $this->mmaster->insertdetail($id, $idop, $imaterial, $isatuaneks, $nquantityeks, $isatuan, $nquantity, $price, $idpp, $note, $n_toleransi, $eoperator, $nfaktor, $ikonversi);
                    }
                    $no++;
                }
                if ($this->db->trans_status() === false) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'kode'   => '',
                    );
                } else {
                    $this->db->trans_commit();
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $ibtb . ' Id : ' . $id);
                    $data = array(
                        'sukses' => true,
                        'kode'   => $ibtb,
                        'id'     => $id,
                    );
                }
            } else {
                $data = array(
                    'sukses' => false,
                    'kode'   => '',
                );
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => '',
            );
        }
        $this->load->view('pesan2', $data);
    }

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
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->gudang()->result(),
            'data'       => $this->mmaster->getdata($this->uri->segment(4))->row(),
            'detail'     => $this->mmaster->getdataitem_new($this->uri->segment(4))->result(),
            'satuan'     => $this->mmaster->satuan()->result(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function cetak()
    {

        $data = array(
            'folder' => $this->global['folder'],
            'title'  => "Cetak " . $this->global['title'],
            'id'     => $this->uri->segment(4),
            'data'   => $this->mmaster->dataheader($this->uri->segment(4)),
            'detail' => $this->mmaster->datadetail($this->uri->segment(4)),
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' Id : ' . $this->uri->segment(4));

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    public function cetaknonharga()
    {
        $idbtb        = $this->uri->segment(4);
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'data'          => $this->mmaster->cetak_btb($idbtb)->result(),
            'data2'         => $this->mmaster->cetak_item_btb($idbtb)->result(),
            'approve'       => $this->mmaster->get_approve($idbtb),
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' No : ' . $idbtb);

        $this->load->view($this->global['folder'] . '/vformprintnonharga', $data);
    }

    public function edit_sj()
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
            'number'     => "BTB-" . date('ym') . "-123456",
            'bagian'     => $this->mmaster->gudang()->result(),
            'data'       => $this->mmaster->getdata($this->uri->segment(4))->row(),
            'detail'     => $this->mmaster->getdataitem($this->uri->segment(4))->result(),
            'satuan'     => $this->mmaster->satuan()->result(),
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit_sj', $data);
    }

    public function update_sj()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibtb      = $this->input->post('ibtb', true);
        $id        = $this->input->post('id', true);
        $isj       = $this->input->post('isj', true);
        $dsj       = date('Y-m-d', strtotime($this->input->post('dsj', true)));
        if ($id != '' && $isj != '') {
            $this->db->trans_begin();
            $this->mmaster->update_sj($id, $isj, $dsj);
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'kode'   => '',
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $ibtb . ' Id : ' . $id);
                $data = array(
                    'sukses' => true,
                    'kode'   => $ibtb,
                    'id'     => $id,
                );
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => '',
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function approve_validation()
    {
        $id = $this->input->post('id');
        // $query = $this->mmaster->get_sisa($id);
        $query = $this->mmaster->getdataitem_new($id);
        $data = [];
        $sisa = 0;
        $i_material = '';

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                if ($key->n_quantity > $key->n_sisa) {
                    $sisa = 1;
                    $i_material = $key->i_material;
                    break;
                }

                // cek material yang memiliki barcode
                $cek_barcode_material = $this->db->query("
                    select f_barcode_roll from tr_material
                    where i_material = '$key->i_material'
                    and id_company = '$this->id_company'
                ")->row()->f_barcode_roll;

                // jika material memiliki barcode maka cek jumlah qty barcode nya sama tidak dengan qty op
                if ($cek_barcode_material == 't') {
                    $qty_barcode = $this->db->query("select sum(n_qty_btb) as n_qty_btb from tm_btb_barcode where i_material = '$key->i_material' and id_btb = $id")->row()->n_qty_btb;
                    $qty = $key->n_quantity + $key->toleransi;

                    if ((int)$qty_barcode !== (int)$qty) {
                        $sisa = 2;
                        $i_material = $key->i_material;
                        break;
                    }
                }
            }
        }

        $data = array(
            'sisa' => $sisa,
            'material' => $i_material
        );
        echo json_encode($data);
    }

    public function cetak_stb()
    {
        $idbtb        = $this->uri->segment(4);
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'data'       => $this->mmaster->getdata($this->uri->segment(4))->row(),
            'datadetail'         => $this->mmaster->cetak_item_btb($idbtb)->result(),
            'approve'       => $this->mmaster->get_approve($idbtb),
        );

        $this->Logger->write('Cetak ' . $this->global['title'] . ' No : ' . $idbtb);

        $this->load->view($this->global['folder'] . '/vformprintstb', $data);
    }

    public function statusPrint()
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
            $data = $this->mmaster->statusPrint($id);
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write(
                    "Update status Print" . $this->global["title"] . " ID : " . $id
                );
                echo json_encode($data);
            }
        }
    }
}
/* End of file Cform.php */
