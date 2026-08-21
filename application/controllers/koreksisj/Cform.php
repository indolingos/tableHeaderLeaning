<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2050139';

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
        $this->i_approve_urutan = 'i_approve_urutan_koreksi';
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

        $this->load->view($this->global['folder'] . '/vform_list', $data);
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

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_referensi', $data);
    }

    // function awalnext(){

    //     echo $this->mmaster->awalnext();
    // }

    function get_referensi()
    {
        $id_company = $this->session->userdata('id_company');

        echo $this->mmaster->get_referensi($id_company);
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
        $i_bagian   = $this->uri->segment('7');
        $date       = $this->uri->segment('8');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'head'       => $this->mmaster->get_head_edit($id)->row(),
            'detail'     => $this->mmaster->get_item_edit_new($id, $i_bagian, $date)->result(),
            'number'     => "FP-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_edit', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id                 = _post('id');
        $i_document         = _post('i_document');
        $e_koreksi_alasan   = _post('e_koreksi_alasan');
        $jml                = _post('jml');
        if ($id != '' && $e_koreksi_alasan != '') {
            $this->db->trans_begin();

            $this->mmaster->updateheader($id, $e_koreksi_alasan);
            // insert item baru
            for ($i = 1; $i <= $jml; $i++) {
                // antisipasi jika baris kosong
                $id_item  = _post('id_item_' . $i);
                if ($id_item == null or $id_item == '') {
                    continue;
                }

                $nquantity    = (float) replace_coma(_post('nquantity_' . $i));
                $eremark      = replace_kutip(_post('edesc_' . $i));
                $this->mmaster->updatedetail($id_item, $nquantity, $eremark);
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'kode'   => $i_document,
                    'id'     => $id
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => $i_document,
                    'id'     => $id
                );
                $this->Logger->write('Update ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $i_document,
                'id'     => null
            );
        }
        echo json_encode($data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    public function changestatus($id = null, $istatus = null)
    {
        $id = _post('id');
        $istatus = _post('istatus');
        $estatus = $this->mmaster->estatus($istatus);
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

            /** dokumen dengan produk jasa tidak validasi stok */
            $is_document_has_item_jasa = $this->mmaster->is_document_has_item_jasa($id);

            if ($is_document_has_item_jasa === false) {
                $cek_stock = $this->mmaster->cekStokProduct($id);
                if ($cek_stock !== true) {
                    echo json_encode([
                        'status' => 'saldo',
                        'message' => 'Kuantitas Produk <br><b style="color:red">' . $cek_stock . '</b><br> Melebihi Saldo Akhir'
                    ]);
                    return;
                }

                $cek_sisa = $this->mmaster->cekStokProduct($id, true);
                if ($cek_sisa !== true) {
                    echo json_encode([
                        'status' => 'order',
                        'message' => 'Kuantitas Produk <br><b style="color:red">' . $cek_sisa . '</b><br> Melebihi Order'
                    ]);
                    return;
                }
            }
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => false,
                'message' => 'Gagal'
            ]);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['title'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode([
                'status' => true,
                'message' => 'Berhasil'
            ]);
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
        $this->db->trans_begin();
        $this->mmaster->changestatus_koreksi($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status Koreksi ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' Id : ' . json_encode($id));
            echo json_encode(true);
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
        $i_bagian   = $this->uri->segment('7');
        $date       = $this->uri->segment('8');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'head'       => $this->mmaster->get_head_edit($id)->row(),
            'detail'     => $this->mmaster->get_item_edit_new($id, $i_bagian, $date)->result(),
            'number'     => "FP-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_view', $data);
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
        $i_bagian   = $this->uri->segment('7');
        $date       = $this->uri->segment('8');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'head'       => $this->mmaster->get_head_edit($id)->row(),
            'detail'     => $this->mmaster->get_item_edit_new($id, $i_bagian, $date)->result(),
            'number'     => "FP-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_approve', $data);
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