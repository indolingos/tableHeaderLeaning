<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '2090105';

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
        $this->global['title'] = $data[0]['e_menu'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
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
            'dfrom'     => formatdmY($dfrom),
            'dto'       => formatdmY($dto)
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
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom = $this->input->post('dfrom');
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto');
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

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
        echo $this->mmaster->data_referensi($dfrom, $dto);
    }

    public function proses()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom  = $this->input->post('d_from', true);
        $dto    = $this->input->post('d_to', true);
        $jml    = $this->input->post('jml', true);

        $company  = [];
        $realisasi = [];
        if ($jml > 0) {
            for ($i = 1; $i <= $jml; $i++) {
                $check       = $this->input->post('chk' . $i, true);
                $id_realisasi = $this->input->post('id' . $i, true);
                $id_company_referensi = $this->input->post('id_company_referensi' . $i, true);
                if ($check == 'on') {
                    array_push($company, $id_company_referensi);
                    array_push($realisasi, $id_realisasi);
                }
            }
        }
        $company     = array_unique($company);
        $realisasi    = array_unique($realisasi);
        $id_company  = implode(",", $company);
        $id_realisasi = "'" . implode("', '", $realisasi) . "'";
        
        if (count($company) == 1) {
            $data = array(
                'folder'     => $this->global['folder'],
                'title'      => "Transfer " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'company'    => $this->db->get_where('public.company', ['id' => $id_company])->row(),
                'dfrom'      => $dfrom,
                'dto'        => $dto,
                'bagian'     => $this->mmaster->bagian(),
                'jenis'      => $this->db->get_where('tr_jenis_barang_keluar', ['id <>' => '3']),
                'bagian_tujuan' => $this->mmaster->bagian_tujuan($id_company),
                'data_detail' => $this->mmaster->data_detail($id_realisasi),
            );
            $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vformadd', $data);

        } else {

            echo '<script>
            swal({
                title: "Maaf :(",
                text: "Perusahaan Tidak Boleh Beda!",
                showConfirmButton: true,
                type: "error",
                },function(){
                    show("' . $this->global['folder'] . '/cform/tambah/' . $dfrom . '/' . $dto . '","#main");
                    });
            </script>';
        }

    }

    public function number()
    {
        $number = "";
        $tgl = $this->input->post('tgl');
        $i_bagian = $this->input->post('i_bagian');
        $id_company_tujuan = $this->input->post('id_company_tujuan');
        $i_bagian_tujuan = $this->input->post('i_bagian_tujuan');
        $id_jenis_barang_keluar = $this->input->post('id_jenis_barang_keluar');

        if ($tgl != '' && $id_company_tujuan != '') {
            $number = $this->mmaster->running_number($tgl, $i_bagian, $id_company_tujuan, $i_bagian_tujuan, $id_jenis_barang_keluar);
        }
        echo json_encode($number);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_bagian_tujuan = $this->input->post('i_bagian_tujuan', TRUE);
        $id_company_tujuan = $this->input->post('id_company_tujuan', TRUE);
        $id_jenis_barang_keluar = $this->input->post('id_jenis_barang_keluar', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
        
        $jml = $this->input->post('jml', TRUE);

        /** OVERRIDE NOMOR DOKUMEN */
        // $i_document = $this->mmaster->running_number($d_document, $i_bagian, $id_company_tujuan);
        $i_document = $this->mmaster->running_number($d_document, $i_bagian, $id_company_tujuan, $i_bagian_tujuan, $id_jenis_barang_keluar);
        $id = $this->mmaster->runningid();
        
        if (!empty($i_bagian) && !empty($i_document) && !empty($i_bagian_tujuan) && !empty($id_company_tujuan) && !empty($d_document) && $jml > 0) {
            $this->db->trans_begin();

            // INSERT HEADER
            $this->mmaster->simpan_header($id, $i_document, $d_document, $i_bagian, $i_bagian_tujuan, $id_company_tujuan, $e_remark, $id_jenis_barang_keluar);

            // INSERT ITEM
            for ($i = 1; $i <= $jml; $i++) {
                $id_realisasi_item = $this->input->post('id_realisasi_item' . $i, TRUE);
                $id_panel_item = $this->input->post('id_panel_item' . $i, TRUE);
                $n_quantity = str_replace(",", "", $this->input->post('n_quantity' . $i, TRUE));
                $e_remark_item = str_replace(",", "", $this->input->post('e_remark_item' . $i, TRUE));

                if ($id_realisasi_item != '' && $id_panel_item != '') {
                    $this->mmaster->simpan_item($id, $id_realisasi_item, $id_panel_item, $n_quantity, $e_remark_item);
                }
            }
            
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $i_document,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $i_document);
            }
        } else {
            $data = array(
                'kode'      => $i_document,
                'sukses'    => false,
                'id'        => $id,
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

        
        $id  = $this->uri->segment(4);
        $id_company = $this->db->query("SELECT id_company_tujuan FROM tm_stb_cutting_new WHERE id = $id")->row()->id_company_tujuan;
        
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->get_data_headers($id)->row(),
            'data_detail' => $this->mmaster->get_data_items($id),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'bagian_tujuan' => $this->mmaster->bagian_tujuan($id_company),
            'jenis'      => $this->db->get_where('tr_jenis_barang_keluar', ['id <>' => '3']),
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

        $id         = $this->input->post('id', TRUE);

        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        if ($d_document != '') {
            $d_document = formatYmd($d_document);
        }
        $i_bagian_tujuan = $this->input->post('i_bagian_tujuan', TRUE);
        $id_jenis_barang_keluar = $this->input->post('id_jenis_barang_keluar', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);

        $jml = $this->input->post('jml', TRUE);
        
        if (!empty($id) && !empty($i_bagian_tujuan) && !empty($i_document) && !empty($d_document) && $jml > 0) {
            
            $this->db->trans_begin();

            // UPDATE HEADER
            $this->mmaster->update_header($id, $d_document, $i_bagian_tujuan, $id_jenis_barang_keluar, $e_remark);
            
            // UPDATE ITEM
            for ($i = 1; $i <= $jml; $i++) {

                $id_item = $this->input->post('id_item' . $i, TRUE);
                $id_realisasi_item = $this->input->post('id_realisasi_item' . $i, TRUE);
                $id_panel_item = $this->input->post('id_panel_item' . $i, TRUE);
                $n_quantity = str_replace(",", "", $this->input->post('n_quantity' . $i, TRUE));
                $e_remark_item = str_replace(",", "", $this->input->post('e_remark_item' . $i, TRUE));
                
                if (!empty($id_realisasi_item) && !empty($id_panel_item)) {
                    $this->mmaster->update_item($id_item, $n_quantity, $e_remark_item);
                }
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'kode'   => $i_document,
                    'sukses' => false,
                    'id'     => $id,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'kode'   => $i_document,
                    'sukses' => true,
                    'id'     => $id
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id . ', Kode : ' . $i_document);
            }
        } else {
            $data = array(
                'kode'      => $i_document,
                'sukses'    => false,
                'id'        => $id,
            );
        }
        echo json_encode($data);
    }

    public function changestatus()
    {
        $id      = $this->input->post('id', true);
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

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id  = $this->uri->segment(4);
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->get_data_headers($id)->row(),
            'data_detail' => $this->mmaster->get_data_items($id),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function view()
    {
        $id  = $this->uri->segment(4);
        $id_company = $this->db->query("SELECT id_company_tujuan FROM tm_stb_cutting_new WHERE id = $id")->row()->id_company_tujuan;
        
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->get_data_headers($id)->row(),
            'data_detail' => $this->mmaster->get_data_items($id),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
            'bagian_tujuan' => $this->mmaster->bagian_tujuan($id_company),
            'jenis'      => $this->db->get_where('tr_jenis_barang_keluar', ['id <>' => '3']),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function view_old()
    {
        $id  = $this->uri->segment(4);
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $this->mmaster->get_data_headers_old($id)->row(),
            'data_detail' => $this->mmaster->get_data_items_view_old($id),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview_old', $data);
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

        $_data = $this->mmaster->get_data_headers_print($id)->row();
        // $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);
        $_detail = $this->mmaster->get_data_items_cetak($id, $is_sum=true)->result();
        // if ($_data->d_document >= get_date_cutoff_cutting()) {
        //     $_detail = $this->mmaster->get_data_items_cetak_new($id, $is_sum=true)->result();
        // }

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $_data,
            'datadetail' => $_detail,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),            
            'company' => $this->mmaster->session_company()->row(),
            // 'no_urut'   => $no_urut
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint2', $data);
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
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_company = $this->session->userdata('id_company');

        $id = $this->uri->segment(4);
        $dfrom = $this->uri->segment(5);
        $dto = $this->uri->segment(6);
        $ibagian = $this->uri->segment(7);

        $_data = $this->mmaster->get_data_headers_print($id)->row();
        // $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);
        
        $_result = [];
        $query = $this->mmaster->get_data_items_view($id);
        foreach ($query->result() as $row) {
            $id = $row->id_product_wip;

            if (isset($_result[$id])) {
                $_result[$id]['detail'][] = $row;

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
                'jumlah_jenis_material' => 1
            ];
            $__detail = [$row];

            $_result[$id] = [
                'header' => $__header,
                'detail' => $__detail
            ] ;
        }

        // echo '<pre>';print_r($_result);echo '</pre>'; die();

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $_data,
            'datadetail' => $_result,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),            
            'company' => $this->mmaster->session_company()->row(),
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint_sheet', $data);
    }


    // old function 
    public function cetak_old()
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

        $_data = $this->mmaster->get_data_headers_print_old($id)->row();

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $_data,
            'datadetail' => $this->mmaster->get_data_items_cetak_old($id, $is_sum=true)->result(),
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),            
            'company' => $this->mmaster->session_company()->row(),
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint2_old', $data);
    }

    public function cetak_sheet_old()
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

        $_data = $this->mmaster->get_data_headers_print_old($id)->row();
        // $no_urut = $this->generate_nomor_urut_cetak($_data->i_document, $ibagian);
        
        $_result = [];
        $query = $this->mmaster->get_data_items_view_old($id);
        foreach ($query->result() as $row) {
            $id = $row->id_product_wip;

            if (isset($_result[$id])) {
                $_result[$id]['detail'][] = $row;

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
                'jumlah_jenis_material' => 1
            ];
            $__detail = [$row];

            $_result[$id] = [
                'header' => $__header,
                'detail' => $__detail
            ] ;
        }

        // echo '<pre>';print_r($_result);echo '</pre>'; die();

        $data = [
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'data'       => $_data,
            'datadetail' => $_result,
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian(),            
            'company' => $this->mmaster->session_company()->row(),
        ];

        $this->Logger->write('Cetak Data ' . $this->global['title'].' Id : '.$id);

        $this->load->view($this->global['folder'] . '/vformprint_sheet_old', $data);
    }

}
/* End of file Cform.php */
