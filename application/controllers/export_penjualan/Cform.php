<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '21203';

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
        // $all_area = $this->mmaster->get_area($this->id_company);
        $all_area = $this->mmaster->get_area_cover($this->id_company, $i_area = null, $q = '', $this->username);
        $list_supplier_group = $this->mmaster->get_list_supplier_group();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Export All " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'all_area'      => $all_area,
            'all_role' => $this->mmaster->get_all_role(),
            'list_supplier_group' => $list_supplier_group
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        $this->load->view('_template_filter_export', $data);
        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    public function view_laporan()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->get('date_from'));
        $date_to = formatYmd($this->input->get('date_to'));
        $i_area = $this->input->get('i_area');
        $e_area_name = $this->db->query("SELECT e_area FROM produksi.tr_area WHERE i_area = '$i_area' AND '$this->id_company' = any(id_company) LIMIT 1 ")->row();
        $e_area_name = ($e_area_name) ? $e_area_name->e_area : 'NASIONAL';
        $type = $this->input->get('type');
        $title = replace_space($this->input->get('title'));
        $i_status = decrypt_url($this->input->get('check'));
        $i_supplier_group = $this->input->get('i_supplier_group');
        $i_customer = $this->input->get('i_customer');
        $i_brand = $this->input->get('i_brand');
        $i_brand = encrypt_url(array_to_string($i_brand));

        $title_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $text = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $title_supplier_group = "Kategori Customer: $text";
        }

        $title_customer = '';
        if ($i_customer != null && $i_customer != '') {
            $text = $this->mmaster->get_e_customer_name($this->id_company, $i_customer);
            $title_customer = "Customer: $text";
        }

        $khusus = null;
        $data_customer_card = null;
        $per_salesman = null;

        // KHUSUS SPB PERBULAN SAJA
        if ($type == 'spb_perbulan') {
            $khusus = $this->mmaster->getSpbPerbulan($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        }

        if ($type == 'customer_card') {
            $data_customer_card = $this->mmaster->getDataCustomerCard($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        }

        if ($type == 'spb_persalesman') {
            $per_salesman = $this->mmaster->getSpbPerSalesman($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        }

        if ($type == 'pencapaian_pertoko') {
            $khusus = $this->mmaster->getNotaPerbulan($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        }

        if ($type == 'pencapaian_pertoko_pareto') {
            $khusus = $this->mmaster->getNotaPerbulan_pareto($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        }

        /* if ($type == 'retur_penjualan') {
            $retur_penjualan = $this->mmaster->getReturPenjualan($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        } else {
            $retur_penjualan = null;
        } */

        // var_dump($data_customer_card->result()); die;

        $response =  array(
            'folder' => $this->global['folder'],
            'title' => $title,
            'type' => $type,
            'd_from' => $date_from,
            'd_to' => $date_to,
            'i_area' => $i_area,
            'e_area_name' => $e_area_name,
            'i_status' => $i_status,
            'i_supplier_group' => $i_supplier_group,
            'i_customer' => $i_customer,
            'i_brand' => $i_brand,
            'title_supplier_group' => $title_supplier_group,
            'title_customer' => $title_customer,
            'khusus' => $khusus,
            'customer' => $data_customer_card,
            'salesman' => $per_salesman,
            // 'retur_penjualan' => $retur_penjualan,
        );

        switch (true) {
            case ($type == 'penjualan'): {
                    $this->load->view($this->global['folder'] . '/_penjualan', $response);
                }
                break;

            case ($type == 'realisasi_pemenuhan'): {
                    $this->load->view($this->global['folder'] . '/_realisasi_pemenuhan', $response);
                }
                break;

            case ($type == 'spb_perarea'): {
                    $this->load->view($this->global['folder'] . '/_spb_perarea', $response);
                }
                break;

            case ($type == 'spb_vs_sj'): {
                    $this->load->view($this->global['folder'] . '/_spb_vs_sj', $response);
                }
                break;

            case ($type == 'price_list'): {
                    $all_kode_harga = $this->mmaster->get_harga_kode($this->id_company);

                    $response['all_kode_harga'] = $all_kode_harga;

                    $this->load->view($this->global['folder'] . '/_price_list', $response);
                }
                break;

            case ($type == 'service_level'): {
                    $this->load->view($this->global['folder'] . '/_service_level', $response);
                }
                break;

            case ($type == 'spb_status'): {
                    $this->load->view($this->global['folder'] . '/_spb_status', $response);
                }
                break;

            case ($type == 'spb_nota'): {
                    $this->load->view($this->global['folder'] . '/_spb_nota', $response);
                }
                break;

            case ($type == 'exp_faktur_penjualan'): {
                    $this->load->view($this->global['folder'] . '/_exp_faktur_penjualan', $response);
                }
                break;

            case ($type == 'exp_faktur_penjualan_detail'): {
                    $this->load->view($this->global['folder'] . '/_exp_faktur_penjualan_detail', $response);
                }
                break;

            case ($type == 'target_real_sales'): {
                    $this->load->view($this->global['folder'] . '/_target_realisasi_salesman', $response);
                }
                break;

            case ($type == 'sales_report_toko'): {
                    $this->load->view($this->global['folder'] . '/_sales_performance', $response);
                }
                break;

            case ($type == 'sales_report_distributor'): {
                    $this->load->view($this->global['folder'] . '/_sales_report_distributor', $response);
                }
                break;

            case ($type == 'customer_list'): {
                    $this->load->view($this->global['folder'] . '/_customer_list', $response);
                }
                break;

            case ($type == 'spb_perbulan'): {
                    $this->load->view($this->global['folder'] . '/_spb_perbulan', $response);
                }
                break;

            case ($type == 'customer_card'): {
                    $this->load->view($this->global['folder'] . '/_customer_card', $response);
                }
                break;
            case ($type == 'spb_persalesman'): {
                    $this->load->view($this->global['folder'] . '/_spb_persalesman', $response);
                }
                break;

            case ($type == 'retur_penjualan'): {
                    $this->load->view($this->global['folder'] . '/_retur_penjualan', $response);
                }
                break;

            case ($type == 'pencapaian_omset'): {
                    $this->load->view($this->global['folder'] . '/_pencapaian_omset', $response);
                }
                break;

            case ($type == 'pencapaian_pertoko'): {
                    $this->load->view($this->global['folder'] . '/_pencapaian_pertoko', $response);
                }
                break;

            case ($type == 'pencapaian_pertoko_pareto'): {
                    $this->load->view($this->global['folder'] . '/_pencapaian_pertoko_pareto', $response);
                }
                break;

            case ($type == 'customer_spb'): {
                    $this->load->view($this->global['folder'] . '/_customer_spb', $response);
                }
                break;

            case ($type == 'customer_card_pareto'): {
                    $this->load->view($this->global['folder'] . '/_customer_card_pareto', $response);
                }
                break;
            case ($type == 'pencapaian_pertoko19'): {
                    $this->load->view($this->global['folder'] . '/_pencapaian_pertoko19', $response);
                }
                break;
            case ($type == 'pencapaian_pertoko_pareto10'): {
                    $this->load->view($this->global['folder'] . '/_pencapaian_pertoko_pareto10', $response);
                }
                break;

            case ($type == 'jumlah_sj_nota'): {
                    $this->load->view($this->global['folder'] . '/_jumlah_sj_nota', $response);
                }
                break;

            case ($type == 'penjualan_barang_area_spb'): {
                    $area = $this->mmaster->get_area_name($this->id_company);

                    $response['area'] = $area;

                    $this->load->view($this->global['folder'] . '/_penjualan_barang_area_spb', $response);
                }
                break;

            case ($type == 'penjualan_barang_area_nota'): {
                    $area = $this->mmaster->get_area_name($this->id_company);

                    $response['area'] = $area;

                    $this->load->view($this->global['folder'] . '/_penjualan_barang_area_nota', $response);
                }
                break;

            case ($type == 'spb_detail'): {
                    $this->load->view($this->global['folder'] . '/_spb_detail', $response);
                }
                break;

            case ($type == 'spb_vs_nota_perarea_salesman'): {
                    $this->load->view($this->global['folder'] . '/_spb_vs_nota_perarea_salesman', $response);
                }
                break;

            case ($type == 'customer_npwp'): {
                    $this->load->view($this->global['folder'] . '/_customer_npwp', $response);
                }
                break;

            case ($type == 'spbsjnota_perarea'): {
                    $this->load->view($this->global['folder'] . '/_spbsjnota_perarea', $response);
                }
                break;

            case ($type == 'doi'): {
                    $this->load->view($this->global['folder'] . '/_doi', $response);
                }
                break;

            default:
                $this->load->view($this->global['folder'] . '/vform_laporan', $response);
                break;
        }
    }

    public function data()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $i_area = $this->input->get('i_area');
        $type = $this->input->get('type');
        $type_laporan = $this->input->get('type_laporan');
        $i_status = $this->input->get('i_status');
        $i_supplier_group = $this->input->get('i_supplier_group');
        $i_customer = $this->input->get('i_customer');
        $i_brand = $this->input->get('i_brand');
        /** End Parameter */

        $rows = 0;
        $data = [];
        $detail = [];

        switch (true) {
            case ($type == 'penjualan'): {
                    $rows = $this->mmaster->get_data_spb($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_data_spb($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'realisasi_pemenuhan'): {
                    $rows = $this->mmaster->get_data_realisasi_pemenuhan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_data_realisasi_pemenuhan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'spb_perarea'): {
                    $rows = $this->mmaster->get_spb_perarea($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username)->num_rows();
                    $query = $this->mmaster->get_spb_perarea($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username);

                    $total_bruto = 0;
                    $total_netto = 0;
                    $total_qty = 0;
                    $total_target = 0;

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $total_bruto += $row['v_bruto'];
                            $total_netto += $row['v_netto'];
                            $total_qty += $row['n_qty'];
                            $total_target += $row['v_target'];

                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "i_area" => "Total", // Label for the total row (optional)
                        "v_bruto" => $total_bruto, // Total value from your server-side calculation
                        "v_netto" => $total_netto,
                        "n_qty" => $total_qty,
                        "v_target" => $total_target
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'spb_vs_sj'): {
                    $rows = $this->mmaster->get_spb_vs_sj($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_spb_vs_sj($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $total_spb = 0;
                    $total_sj = 0;
                    $total_nota = 0;
                    $total_target = 0;

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $total_spb += $row['v_spb'];
                            $total_sj += $row['v_sj'];
                            $total_nota += $row['v_nota'];
                            $total_target += $row['v_target'];

                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "e_area" => "Total", // Label for the total row (optional)
                        "v_target" => $total_target, // Total value from your server-side calculation
                        "v_spb" => $total_spb, // Total value from your server-side calculation
                        "v_sj" => $total_sj,
                        "v_nota" => $total_nota
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'price_list'): {
                    $rows = $this->mmaster->get_price_list($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_price_list($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $query->result_array(),
                    );
                }
                break;

            case ($type == 'service_level'): {
                    $rows = $this->mmaster->get_service_level($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_service_level($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'spb_status'): {
                    $rows = $this->mmaster->get_spb_status($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_spb_status($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'spb_nota'): {
                    $rows = $this->mmaster->get_spb_nota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_spb_nota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'exp_faktur_penjualan'): {
                    $rows = $this->mmaster->get_exp_faktur_penjualan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group, $i_customer)->num_rows();
                    $query = $this->mmaster->get_exp_faktur_penjualan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group, $i_customer);
                    $query_grand = $this->mmaster->get_exp_faktur_penjualan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group, $i_customer, $asGrandTotal = true);
                    $no = 0;
                    $total_kotor = 0;
                    $total_diskon = 0;
                    $total_dpp = 0;
                    $total_dpp_new = 0;
                    $total_ppn = 0;
                    $total_bersih = 0;
                    $total_tarif_pph = 0;

                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area_name' => $key->e_area_name,
                            'd_document' => $key->d_document,
                            'd_document_jatuh_tempo' => $key->d_document_jatuh_tempo,
                            'i_document' => $key->i_document,
                            'i_document_sj' => $key->i_document_sj,
                            'i_document_spb' => $key->i_document_spb,
                            'i_document_order' => $key->i_document_order,
                            'i_document_tagihan' => $key->i_document_tagihan,
                            'e_salesman_name' => $key->e_salesman_name,
                            'i_customer' => $key->i_customer,
                            'e_customer_name' => $key->e_customer_name,
                            'e_city_name' => $key->e_city_name,
                            'e_customer_address' => $key->e_customer_address,
                            'e_customer_phone' => $key->e_customer_phone,
                            'pkp' => $key->pkp,
                            'e_remark' => $key->e_remark,
                            'v_kotor' => 'Rp ' . number_format((float) $key->v_kotor),
                            'v_diskon' => 'Rp ' . number_format((float) $key->v_diskon),
                            'v_dpp' => 'Rp ' . number_format((float) $key->v_dpp),
                            'v_dpp_new' => 'Rp ' . number_format((float) $key->v_dpp_new),
                            'v_ppn' => 'Rp ' . number_format((float) $key->v_ppn),
                            'v_bersih' => 'Rp ' . number_format((float) $key->v_bersih),
                            'i_pajak' => $key->i_pajak,
                            'v_tarif_pph' => 'Rp ' . number_format((float) $key->v_tarif_pph)
                        );

                        $total_kotor += (float) $key->v_kotor;
                        $total_diskon += (float) $key->v_diskon;
                        $total_dpp += (float) $key->v_dpp;
                        $total_dpp_new += (float) $key->v_dpp_new;
                        $total_ppn += (float) $key->v_ppn;
                        $total_bersih += (float) $key->v_bersih;
                        $total_tarif_pph += (float) $key->v_tarif_pph;
                    }

                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_area_name" => "Total Per Page",
                        "v_kotor" => 'Rp ' . number_format((float) $total_kotor),
                        "v_diskon" => 'Rp ' . number_format((float) $total_diskon),
                        "v_dpp" => 'Rp ' . number_format((float) $total_dpp),
                        "v_dpp_new" => 'Rp ' . number_format((float) $total_dpp_new),
                        "v_ppn" => 'Rp ' . number_format((float) $total_ppn),
                        "v_bersih" => 'Rp ' . number_format((float) $total_bersih),
                        "v_tarif_pph" => 'Rp ' . number_format((float) $total_tarif_pph),
                    ];

                    // data grand total
                    $grand = $query_grand->row();
                    $extra_row[] = [
                        "id" => "#",
                        "e_area_name" => "Grand Total",
                        "v_kotor" => 'Rp ' . number_format((float) $grand->v_kotor),
                        "v_diskon" => 'Rp ' . number_format((float) $grand->v_diskon),
                        "v_dpp" => 'Rp ' . number_format((float) $grand->v_dpp),
                        "v_dpp_new" => 'Rp ' . number_format((float) $grand->v_dpp_new),
                        "v_ppn" => 'Rp ' . number_format((float) $grand->v_ppn),
                        "v_bersih" => 'Rp ' . number_format((float) $grand->v_bersih),
                        "v_tarif_pph" => 'Rp ' . number_format((float) $grand->v_tarif_pph),
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'exp_faktur_penjualan_detail'): {
                    $rows = $this->mmaster->get_exp_faktur_penjualan_detail($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group, $i_customer)->num_rows();
                    $query = $this->mmaster->get_exp_faktur_penjualan_detail($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group, $i_customer);
                    $query_grand = $this->mmaster->get_exp_faktur_penjualan_detail($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group, $i_customer, $asGrandTotal = true);
                    $no = 0;
                    $total_kotor = 0;
                    $total_diskon = 0;
                    $total_dpp = 0;
                    $total_dpp_new = 0;
                    $total_ppn = 0;
                    $total_bersih = 0;
                    $total_n_quantity = 0;
                    $total_pph = 0;

                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area_name' => $key->e_area_name,
                            'd_document' => $key->d_document,
                            'd_document_jatuh_tempo' => $key->d_document_jatuh_tempo,
                            'i_document' => $key->i_document,
                            'd_document_sj' => $key->d_document_sj,
                            'i_document_sj' => $key->i_document_sj,
                            'i_document_order' => $key->i_document_order,
                            'i_document_tagihan' => $key->i_document_tagihan,
                            'i_customer' => $key->i_customer,
                            'e_customer_name' => $key->e_customer_name,
                            'i_product_base' => $key->i_product_base,
                            'e_product_basename' => $key->e_product_basename,
                            'e_brand_name' => $key->e_brand_name,
                            'e_satuan_name' => $key->e_satuan_name,
                            'n_quantity' => $key->n_quantity,
                            'v_price' => 'Rp ' . number_format((float) $key->v_price),
                            'v_total' => 'Rp ' . number_format((float) $key->v_total),
                            'v_diskon_total' => 'Rp ' . number_format((float) $key->v_diskon_total),
                            'v_dpp' => 'Rp ' . number_format((float) $key->v_dpp),
                            'v_dpp_new' => 'Rp ' . number_format((float) $key->v_dpp_new),
                            'v_ppn' => 'Rp ' . number_format((float) $key->v_ppn),
                            'v_netto' => 'Rp ' . number_format((float) $key->v_netto),
                            'i_pajak' => $key->i_pajak,
                            'v_tarif_pph' => 'Rp ' . number_format((float) $key->v_tarif_pph)
                        );

                        $total_kotor += (float) $key->v_total;
                        $total_diskon += (float) $key->v_diskon_total;
                        $total_dpp += (float) $key->v_dpp;
                        $total_dpp_new += (float) $key->v_dpp_new;
                        $total_ppn += (float) $key->v_ppn;
                        $total_bersih += (float) $key->v_netto;
                        $total_n_quantity += (float) $key->n_quantity;
                        $total_pph += (float) $key->v_tarif_pph;
                    }

                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_area_name" => "Total Per Page",
                        "n_quantity" => number_format((float) $total_n_quantity),
                        "v_total" => 'Rp ' . number_format((float) $total_kotor),
                        "v_diskon_total" => 'Rp ' . number_format((float) $total_diskon),
                        "v_dpp" => 'Rp ' . number_format((float) $total_dpp),
                        "v_dpp_new" => 'Rp ' . number_format((float) $total_dpp_new),
                        "v_ppn" => 'Rp ' . number_format((float) $total_ppn),
                        "v_netto" => 'Rp ' . number_format((float) $total_bersih),
                        "v_tarif_pph" => 'Rp ' . number_format((float) $total_pph),
                    ];

                    // data grand total
                    $grand = $query_grand->row();
                    $extra_row[] = [
                        "id" => "#",
                        "e_area_name" => "Grand Total",
                        "n_quantity" => $grand->n_quantity,
                        "v_total" => 'Rp ' . number_format((float) $grand->v_total),
                        "v_diskon_total" => 'Rp ' . number_format((float) $grand->v_diskon_total),
                        "v_dpp" => 'Rp ' . number_format((float) $grand->v_dpp),
                        "v_dpp_new" => 'Rp ' . number_format((float) $grand->v_dpp_new),
                        "v_ppn" => 'Rp ' . number_format((float) $grand->v_ppn),
                        "v_netto" => 'Rp ' . number_format((float) $grand->v_netto),
                        "v_tarif_pph" => 'Rp ' . number_format((float) $grand->v_tarif_pph),
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'target_real_sales'): {
                    $rows = $this->mmaster->get_target_real_sales($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_target_real_sales($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $query_grand = $this->mmaster->get_target_real_sales($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group, $asGrandTotal = true);
                    $no = 0;
                    $v_target_total = 0;
                    $v_spb_gross_total = 0;
                    $v_spb_netto_total = 0;
                    $v_nota_gross_total = 0;
                    $v_nota_netto_total = 0;
                    $v_retur_gross_total = 0;
                    $v_retur_netto_total = 0;
                    foreach (@$query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area' => $key->e_area,
                            'e_sales' => $key->e_sales,
                            'v_target' => 'Rp. ' . number_format((float) $key->v_target),
                            'v_spb_gross' => 'Rp. ' . number_format((float) $key->v_spb_gross),
                            'n_spb_gross' => (float) $key->n_spb_gross . '%',
                            'v_spb_netto' => 'Rp. ' . number_format((float) $key->v_spb_netto),
                            'n_spb_netto' => (float) $key->n_spb_netto . '%',
                            'v_nota_gross' => 'Rp. ' . number_format((float) $key->v_nota_gross),
                            'n_nota_gross' => (float) $key->n_nota_gross . '%',
                            'v_nota_netto' => 'Rp. ' . number_format((float) $key->v_nota_netto),
                            'n_nota_netto' => (float) $key->n_nota_netto . '%',
                            'v_retur_gross' => 'Rp. ' . number_format((float) $key->v_retur_gross),
                            'n_retur_gross' => (float) $key->n_retur_gross . '%',
                            'v_retur_netto' => 'Rp. ' . number_format((float) $key->v_retur_netto),
                            'n_retur_netto' => (float) $key->n_retur_netto . '%',
                        );

                        $v_target_total += (float) $key->v_target;
                        $v_spb_gross_total += (float) $key->v_spb_gross;
                        $v_spb_netto_total += (float) $key->v_spb_netto;
                        $v_nota_gross_total += (float) $key->v_nota_gross;
                        $v_nota_netto_total += (float) $key->v_nota_netto;
                        $v_retur_gross_total += (float) $key->v_retur_gross;
                        $v_retur_netto_total += (float) $key->v_retur_netto;
                        $n_spb_gross_total = ($v_target_total == 0) ? 0 : number_format($v_spb_gross_total /  $v_target_total * 100, 2);
                        $n_spb_netto_total = ($v_target_total == 0) ? 0 : number_format($v_spb_netto_total /  $v_target_total * 100, 2);
                        $n_nota_gross_total = ($v_target_total == 0) ? 0 : number_format($v_nota_gross_total /  $v_target_total * 100, 2);
                        $n_nota_netto_total = ($v_target_total == 0) ? 0 : number_format($v_nota_netto_total /  $v_target_total * 100, 2);
                        $n_retur_gross_total = ($v_target_total == 0) ? 0 : number_format($v_retur_gross_total /  $v_target_total * 100, 2);
                        $n_retur_netto_total = ($v_target_total == 0) ? 0 : number_format($v_retur_netto_total /  $v_target_total * 100, 2);
                    }

                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_area" => "Total Per Page",
                        "v_target" => 'Rp ' . number_format((float) $v_target_total),
                        "v_spb_gross" => 'Rp ' . number_format((float) $v_spb_gross_total),
                        'n_spb_gross' => (float) @$n_spb_gross_total . '%',
                        "v_spb_netto" => 'Rp ' . number_format((float) $v_spb_netto_total),
                        'n_spb_netto' => (float) @$n_spb_netto_total . '%',
                        "v_nota_gross" => 'Rp ' . number_format((float) $v_nota_gross_total),
                        'n_nota_gross' => (float) @$n_nota_gross_total . '%',
                        "v_nota_netto" => 'Rp ' . number_format((float) $v_nota_netto_total),
                        'n_nota_netto' => (float) @$n_nota_netto_total . '%',
                        "v_retur_gross" => 'Rp ' . number_format((float) $v_retur_gross_total),
                        'n_retur_gross' => (float) @$n_retur_gross_total . '%',
                        "v_retur_netto" => 'Rp ' . number_format((float) $v_retur_netto_total),
                        'n_retur_netto' => (float) @$n_retur_netto_total . '%',
                    ];

                    // data grand total
                    $grand = $query_grand->row();
                    $extra_row[] = [
                        "id" => "#",
                        "e_area" => "Grand Total",
                        "v_target" => 'Rp ' . number_format((float) $grand->v_target),
                        "v_spb_gross" => 'Rp ' . number_format((float) $grand->v_spb_gross),
                        'n_spb_gross' => (float) $grand->n_spb_gross . '%',
                        "v_spb_netto" => 'Rp ' . number_format((float) $grand->v_spb_netto),
                        'n_spb_netto' => (float) $grand->n_spb_netto . '%',
                        "v_nota_gross" => 'Rp ' . number_format((float) $grand->v_nota_gross),
                        'n_nota_gross' => (float) $grand->n_nota_gross . '%',
                        "v_nota_netto" => 'Rp ' . number_format((float) $grand->v_nota_netto),
                        'n_nota_netto' => (float) $grand->n_nota_netto . '%',
                        "v_retur_gross" => 'Rp ' . number_format((float) $grand->v_retur_gross),
                        'n_retur_gross' => (float) $grand->n_retur_gross . '%',
                        "v_retur_netto" => 'Rp ' . number_format((float) $grand->v_retur_netto),
                        'n_retur_netto' => (float) $grand->n_retur_netto . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && ($type_laporan == '' || $type_laporan == null)): {
                    $rows = $this->mmaster->get_sales_performance($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $v_target_total = 0;
                    $v_spb_total = 0;
                    $v_sj_total = 0;
                    $v_nota_total = 0;
                    $v_lost_total = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_periode' => $key->periode,
                            'v_target' => 'Rp. ' . number_format((float) $key->v_target),
                            'v_spb' => 'Rp. ' . number_format((float) $key->v_spb),
                            'v_sj' => 'Rp. ' . number_format((float) $key->v_sj),
                            'v_nota' => 'Rp. ' . number_format((float) $key->v_nota),
                            'v_lost' => 'Rp. ' . number_format((float) $key->v_lost),
                            'n_nota_to_target' => (float) $key->n_nota_to_target . '%',
                        );

                        $v_target_total += (float) $key->v_target;
                        $v_spb_total += (float) $key->v_spb;
                        $v_sj_total += (float) $key->v_sj;
                        $v_nota_total += (float) $key->v_nota;
                        $v_lost_total += (float) $key->v_lost;
                        $n_nota_to_target_total = ($v_target_total == 0) ? 0 : number_format($v_nota_total /  $v_target_total * 100, 2);
                    }

                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_periode" => "T O T A L",
                        "v_target" => 'Rp ' . number_format((float) $v_target_total),
                        'v_spb' => 'Rp. ' . number_format((float) $v_spb_total),
                        'v_sj' => 'Rp. ' . number_format((float) $v_sj_total),
                        'v_nota' => 'Rp. ' . number_format((float) $v_nota_total),
                        'v_lost' => 'Rp. ' . number_format((float) $v_lost_total),
                        'n_nota_to_target' => (float) @$n_nota_to_target_total . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'pulau'): {
                    $rows = $this->mmaster->get_sales_performance_pulau($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_pulau($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $ob = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    $g_total_net = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area_island' => $key->e_area_island,
                            'ob' => number_format((float) $key->ob),
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $ob += (float) $key->ob;
                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        $p_ctr += (float) $key->p_ctr;
                    }
                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);


                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_area_island" => "T O T A L",
                        'ob' => number_format((float) $ob),
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'area'): {
                    $rows = $this->mmaster->get_sales_performance_area($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_area($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $ob = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area_name' => $key->e_area_name,
                            'e_area_island' => $key->e_area_island,
                            'ob' => number_format((float) $key->ob),
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $ob += (float) $key->ob;
                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }


                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);


                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_area_island" => "T O T A L",
                        'ob' => number_format((float) $ob),
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'kota'): {
                    $rows = $this->mmaster->get_sales_performance_kota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_kota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $ob = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_city_name' => $key->e_city_name,
                            'e_area_name' => $key->e_area_name,
                            'e_area_island' => $key->e_area_island,
                            'ob' => number_format((float) $key->ob),
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $ob += (float) $key->ob;
                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }

                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);


                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_area_island" => "T O T A L",
                        'ob' => number_format((float) $ob),
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'kecenderungan_toko_peritem'): {
                    $rows = $this->mmaster->get_sales_performance_kecenderungan_toko_peritem($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_kecenderungan_toko_peritem($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area_name' => $key->e_area_name,
                            'i_customer_id' => $key->i_customer_id,
                            'e_customer_name' => $key->e_customer_name,
                            'i_product_id' => $key->i_product_id,
                            'e_product_name' => $key->e_product_name,
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }


                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);


                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_product_name" => "T O T A L",
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'kecenderungan_toko'): {
                    $rows = $this->mmaster->get_sales_performance_kecenderungan_toko($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_kecenderungan_toko($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area_name' => $key->e_area_name,
                            'i_customer_id' => $key->i_customer_id,
                            'e_customer_name' => $key->e_customer_name,
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }

                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);


                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_customer_name" => "T O T A L",
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'klasifikasi_toko'): {
                    $rows = $this->mmaster->get_sales_performance_klasifikasi_toko($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_klasifikasi_toko($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $ob = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_customer_typename' => $key->e_customer_typename,
                            'ob' => number_format((float) $key->ob),
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $ob += (float) $key->ob;
                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }

                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);


                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_customer_typename" => "T O T A L",
                        'ob' => number_format((float) $ob),
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'bulanan'): {
                    $rows = $this->mmaster->get_sales_performance_bulanan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_bulanan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $ob = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_periode' => $key->e_periode,
                            'ob' => number_format((float) $key->ob),
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $ob += (float) $key->ob;
                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }

                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);


                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_periode" => "T O T A L",
                        'ob' => number_format((float) $ob),
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'merek'): {
                    $rows = $this->mmaster->get_sales_performance_merek($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_merek($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $ob = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_product_groupname' => $key->e_product_groupname,
                            'ob' => number_format((float) $key->ob),
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $ob += (float) $key->ob;
                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }

                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);


                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_product_groupname" => "T O T A L",
                        'ob' => number_format((float) $ob),
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'kategori'): {
                    $rows = $this->mmaster->get_sales_performance_kategori($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_kategori($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $ob = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_product_categoryname' => $key->e_product_categoryname,
                            'ob' => number_format((float) $key->ob),
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $ob += (float) $key->ob;
                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }

                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);


                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_product_categoryname" => "T O T A L",
                        'ob' => number_format((float) $ob),
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'barang'): {
                    $rows = $this->mmaster->get_sales_performance_barang($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_barang($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $ob = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'i_product_id' => $key->i_product_id,
                            'e_product_name' => $key->e_product_name,
                            'ob' => number_format((float) $key->ob),
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $ob += (float) $key->ob;
                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }

                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);

                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_product_name" => "T O T A L",
                        'ob' => number_format((float) $ob),
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'salesman'): {
                    $rows = $this->mmaster->get_sales_performance_salesman($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_salesman($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    $v_target_coll = 0;
                    $v_real_coll = 0;
                    $p_coll = 0;
                    $v_target = 0;
                    $v_realisasi = 0;
                    $p_target = 0;
                    $ob = 0;
                    $prev_oa = 0;
                    $oa = 0;
                    $p_oa = 0;
                    $prev_qty = 0;
                    $qty = 0;
                    $p_qty = 0;
                    $prev_nett = 0;
                    $nett = 0;
                    $p_nett = 0;
                    $p_ctr = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area_name' => $key->e_area_name,
                            'e_salesman_name' => $key->e_salesman_name,
                            'v_target_coll' => number_format((float) $key->v_target_coll),
                            'v_real_coll' => number_format((float) $key->v_real_coll),
                            'p_coll' => number_format((float) $key->p_coll),
                            'v_target' => number_format((float) $key->v_target),
                            'v_realisasi' => number_format((float) $key->v_realisasi),
                            'p_target' => number_format((float) $key->p_target),
                            'ob' => number_format((float) $key->ob),
                            'prev_oa' => number_format((float) $key->prev_oa),
                            'oa' => number_format((float) $key->oa),
                            'p_oa' => number_format((float) $key->p_oa) . '%',
                            'prev_qty' => number_format((float) $key->prev_qty),
                            'qty' => number_format((float) $key->qty),
                            'p_qty' => number_format((float) $key->p_qty) . '%',
                            'prev_nett' => 'Rp. ' . number_format((float) $key->prev_nett),
                            'nett' => 'Rp. ' . number_format((float) $key->nett),
                            'p_nett' => number_format((float) $key->p_nett) . '%',
                            'p_ctr' => number_format((float) $key->p_ctr) . '%',
                        );

                        $v_target_coll += (float) $key->v_target_coll;
                        $v_real_coll += (float) $key->v_real_coll;
                        $p_coll += (float) $key->p_coll;
                        $v_target += (float) $key->v_target;
                        $v_realisasi += (float) $key->v_realisasi;
                        $p_target += (float) $key->p_target;
                        $ob += (float) $key->ob;
                        $prev_oa += (float) $key->prev_oa;
                        $oa += (float) $key->oa;
                        // $p_oa += (float) $key->p_oa;
                        $prev_qty += (float) $key->prev_qty;
                        $qty += (float) $key->qty;
                        // $p_qty += (float) $key->p_qty;
                        $prev_nett += (float) $key->prev_nett;
                        $nett += (float) $key->nett;
                        // $p_nett += (float) $key->p_nett;
                        $p_ctr += (float) $key->p_ctr;
                    }

                    $p_oa   = safe_growth($oa,   $prev_oa);
                    $p_qty  = safe_growth($qty,  $prev_qty);
                    $p_nett = safe_growth($nett, $prev_nett);

                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_product_name" => "T O T A L",
                        'v_target_coll' => number_format((float) $v_target_coll),
                        'v_real_coll' => number_format((float) $v_real_coll),
                        'p_coll' => number_format((float) $p_coll),
                        'v_target' => number_format((float) $v_target),
                        'v_realisasi' => number_format((float) $v_realisasi),
                        'p_target' => number_format((float) $p_target),
                        'ob' => number_format((float) $ob),
                        'prev_oa' => number_format((float) $prev_oa),
                        'oa' => number_format((float) $oa),
                        'p_oa' => number_format((float) $p_oa) . '%',
                        'prev_qty' => number_format((float) $prev_qty),
                        'qty' => number_format((float) $qty),
                        'p_qty' => number_format((float) $p_qty) . '%',
                        'prev_nett' => 'Rp. ' . number_format((float) $prev_nett),
                        'nett' => 'Rp. ' . number_format((float) $nett),
                        'p_nett' => number_format((float) $p_nett) . '%',
                        'p_ctr' => number_format((float) $p_ctr) . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_toko' && $type_laporan == 'spb_vs_sj_nasional'): {
                    $rows = $this->mmaster->get_service_level($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_service_level($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_distributor' && ($type_laporan == '' || $type_laporan == null)): {
                    $rows = $this->mmaster->get_sales_performance_monthly($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_monthly($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $n_target = 0;
                    $v_target = 0;
                    $n_fc = 0;
                    $v_fc = 0;
                    $n_spb = 0;
                    $v_spb = 0;
                    $n_sj = 0;
                    $v_sj = 0;
                    $n_pending = 0;
                    $v_pending = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $n_target += $row['n_target'];
                            $v_target += $row['v_target'];
                            $n_fc += $row['n_fc'];
                            $v_fc += $row['v_fc'];
                            $n_spb += $row['n_spb'];
                            $v_spb += $row['v_spb'];
                            $n_sj += $row['n_sj'];
                            $v_sj += $row['v_sj'];
                            $n_pending += $row['n_pending'];
                            $v_pending += $row['v_pending'];
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $n_spb_to_target = ($n_target > 0) ? ($n_spb / $n_target) * 100 : 0;
                    $n_sj_to_target = ($n_target > 0) ? ($n_sj / $n_target) * 100 : 0;
                    $n_spb_to_fc = ($n_fc > 0) ? ($n_spb / $n_fc) * 100 : 0;
                    $n_sj_to_fc = ($n_fc > 0) ? ($n_sj / $n_fc) * 100 : 0;
                    $n_sj_to_spb = ($n_spb > 0) ? ($n_sj / $n_spb) * 100 : 0;
                    $n_pending_to_target = ($n_target > 0) ? ($n_pending / $n_target) * 100 : 0;
                    $n_pending_to_fc = ($n_fc > 0) ? ($n_pending / $n_fc) * 100 : 0;
                    $n_pending_to_spb = ($n_spb > 0) ? ($n_pending / $n_spb) * 100 : 0;

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "e_periode" => "TOTAL", // Use a unique identifier for the total row
                        "n_target" => $n_target,
                        "v_target" => $v_target,
                        "n_fc" => $n_fc,
                        "v_fc" => $v_fc,
                        "n_spb" => $n_spb,
                        "v_spb" => $v_spb,
                        "n_sj" => $n_sj,
                        "v_sj" => $v_sj,
                        "n_pending" => $n_pending,
                        "v_pending" => $v_pending,
                        "n_spb_to_target" => round($n_spb_to_target, 2),
                        "n_sj_to_target" => round($n_sj_to_target, 2),
                        "n_spb_to_fc" => round($n_spb_to_fc, 2),
                        "n_sj_to_fc" => round($n_sj_to_fc, 2),
                        "n_sj_to_spb" => round($n_sj_to_spb, 2),
                        "n_pending_to_target" => round($n_pending_to_target, 2),
                        "n_pending_to_fc" => round($n_pending_to_fc, 2),
                        "n_pending_to_spb" => round($n_pending_to_spb, 2),
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_distributor' && $type_laporan == 'omset'): {
                    $rows = $this->mmaster->get_sales_performance_omset($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_omset($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $n_target = 0;
                    $v_target = 0;
                    $n_fc = 0;
                    $v_fc = 0;
                    $n_spb = 0;
                    $v_spb = 0;
                    $n_sj = 0;
                    $v_sj = 0;
                    $n_pending = 0;
                    $v_pending = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $n_target += $row['n_target'];
                            $v_target += $row['v_target'];
                            $n_fc += $row['n_fc'];
                            $v_fc += $row['v_fc'];
                            $n_spb += $row['n_spb'];
                            $v_spb += $row['v_spb'];
                            $n_sj += $row['n_sj'];
                            $v_sj += $row['v_sj'];
                            $n_pending += $row['n_pending'];
                            $v_pending += $row['v_pending'];
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $n_spb_to_target = ($n_target > 0) ? ($n_spb / $n_target) * 100 : 0;
                    $n_sj_to_target = ($n_target > 0) ? ($n_sj / $n_target) * 100 : 0;
                    $n_spb_to_fc = ($n_fc > 0) ? ($n_spb / $n_fc) * 100 : 0;
                    $n_sj_to_fc = ($n_fc > 0) ? ($n_sj / $n_fc) * 100 : 0;
                    $n_sj_to_spb = ($n_spb > 0) ? ($n_sj / $n_spb) * 100 : 0;
                    $n_pending_to_target = ($n_target > 0) ? ($n_pending / $n_target) * 100 : 0;
                    $n_pending_to_fc = ($n_fc > 0) ? ($n_pending / $n_fc) * 100 : 0;
                    $n_pending_to_spb = ($n_spb > 0) ? ($n_pending / $n_spb) * 100 : 0;

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "e_customer_name" => "TOTAL", // Use a unique identifier for the total row
                        "n_target" => $n_target,
                        "v_target" => $v_target,
                        "n_fc" => $n_fc,
                        "v_fc" => $v_fc,
                        "n_spb" => $n_spb,
                        "v_spb" => $v_spb,
                        "n_sj" => $n_sj,
                        "v_sj" => $v_sj,
                        "n_pending" => $n_pending,
                        "v_pending" => $v_pending,
                        "n_spb_to_target" => round($n_spb_to_target, 2),
                        "n_sj_to_target" => round($n_sj_to_target, 2),
                        "n_spb_to_fc" => round($n_spb_to_fc, 2),
                        "n_sj_to_fc" => round($n_sj_to_fc, 2),
                        "n_sj_to_spb" => round($n_sj_to_spb, 2),
                        "n_pending_to_target" => round($n_pending_to_target, 2),
                        "n_pending_to_fc" => round($n_pending_to_fc, 2),
                        "n_pending_to_spb" => round($n_pending_to_spb, 2),
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_distributor' && $type_laporan == 'customer'): {
                    $rows = $this->mmaster->get_sales_performance_customer($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_customer($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $n_fc_last = 0;
                    $n_fc_now = 0;
                    $n_spb_last = 0;
                    $n_spb_now = 0;
                    $n_sj_last = 0;
                    $n_sj_now = 0;
                    $n_pending_last = 0;
                    $n_pending_now = 0;
                    $v_fc_last = 0;
                    $v_fc_now = 0;
                    $v_spb_last = 0;
                    $v_spb_now = 0;
                    $v_sj_last = 0;
                    $v_sj_now = 0;
                    $v_pending_last = 0;
                    $v_pending_now = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $n_fc_last += $row['n_fc_last'];
                            $n_fc_now += $row['n_fc_now'];
                            $n_spb_last += $row['n_spb_last'];
                            $n_spb_now += $row['n_spb_now'];
                            $n_sj_last += $row['n_sj_last'];
                            $n_sj_now += $row['n_sj_now'];
                            $n_pending_last += $row['n_pending_last'];
                            $n_pending_now += $row['n_pending_now'];
                            $v_fc_last += $row['v_fc_last'];
                            $v_fc_now += $row['v_fc_now'];
                            $v_spb_last += $row['v_spb_last'];
                            $v_spb_now += $row['v_spb_now'];
                            $v_sj_last += $row['v_sj_last'];
                            $v_sj_now += $row['v_sj_now'];
                            $v_pending_last += $row['v_pending_last'];
                            $v_pending_now += $row['v_pending_now'];
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $n_growth_fc = ($n_fc_last > 0) ? (($n_fc_now / $n_fc_last) - 1) * 100 : 0;
                    $n_growth_spb = ($n_spb_last > 0) ? (($n_spb_now / $n_spb_last) - 1) * 100 : 0;
                    $n_growth_sj = ($n_sj_last > 0) ? (($n_sj_now / $n_sj_last) - 1) * 100 : 0;
                    $n_growth_pending = ($n_pending_last > 0) ? (($n_pending_now / $n_pending_last) - 1) * 100 : 0;
                    $v_growth_fc = ($v_fc_last > 0) ? (($v_fc_now / $v_fc_last) - 1) * 100 : 0;
                    $v_growth_spb = ($v_spb_last > 0) ? (($v_spb_now / $v_spb_last) - 1) * 100 : 0;
                    $v_growth_sj = ($v_sj_last > 0) ? (($v_sj_now / $v_sj_last) - 1) * 100 : 0;
                    $v_growth_pending = ($v_pending_last > 0) ? (($v_pending_now / $v_pending_last) - 1) * 100 : 0;

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "e_customer_name" => "TOTAL", // Use a unique identifier for the total row
                        "n_fc_last" => $n_fc_last,
                        "n_fc_now" => $n_fc_now,
                        "n_growth_fc" => $n_growth_fc,
                        "n_spb_last" => $n_spb_last,
                        "n_spb_now" => $n_spb_now,
                        "n_growth_spb" => $n_growth_spb,
                        "n_sj_last" => $n_sj_last,
                        "n_sj_now" => $n_sj_now,
                        "n_growth_sj" => $n_growth_sj,
                        "n_pending_last" => $n_pending_last,
                        "n_pending_now" => $n_pending_now,
                        "n_growth_pending" => $n_growth_pending,
                        "v_fc_last" => $v_fc_last,
                        "v_fc_now" => $v_fc_now,
                        "v_growth_fc" => $v_growth_fc,
                        "v_spb_last" => $v_spb_last,
                        "v_spb_now" => $v_spb_now,
                        "v_growth_spb" => $v_growth_spb,
                        "v_sj_last" => $v_sj_last,
                        "v_sj_now" => $v_sj_now,
                        "v_growth_sj" => $v_growth_sj,
                        "v_pending_last" => $v_pending_last,
                        "v_pending_now" => $v_pending_now,
                        "v_growth_pending" => $v_growth_pending,
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_distributor' && $type_laporan == 'item'): {
                    $rows = $this->mmaster->get_sales_performance_item($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_item($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $n_fc_last = 0;
                    $n_fc_now = 0;
                    $n_spb_last = 0;
                    $n_spb_now = 0;
                    $n_sj_last = 0;
                    $n_sj_now = 0;
                    $n_pending_last = 0;
                    $n_pending_now = 0;
                    $v_fc_last = 0;
                    $v_fc_now = 0;
                    $v_spb_last = 0;
                    $v_spb_now = 0;
                    $v_sj_last = 0;
                    $v_sj_now = 0;
                    $v_pending_last = 0;
                    $v_pending_now = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $n_fc_last += $row['n_fc_last'];
                            $n_fc_now += $row['n_fc_now'];
                            $n_spb_last += $row['n_spb_last'];
                            $n_spb_now += $row['n_spb_now'];
                            $n_sj_last += $row['n_sj_last'];
                            $n_sj_now += $row['n_sj_now'];
                            $n_pending_last += $row['n_pending_last'];
                            $n_pending_now += $row['n_pending_now'];
                            $v_fc_last += $row['v_fc_last'];
                            $v_fc_now += $row['v_fc_now'];
                            $v_spb_last += $row['v_spb_last'];
                            $v_spb_now += $row['v_spb_now'];
                            $v_sj_last += $row['v_sj_last'];
                            $v_sj_now += $row['v_sj_now'];
                            $v_pending_last += $row['v_pending_last'];
                            $v_pending_now += $row['v_pending_now'];
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $n_growth_fc = ($n_fc_last > 0) ? (($n_fc_now / $n_fc_last) - 1) * 100 : 0;
                    $n_growth_spb = ($n_spb_last > 0) ? (($n_spb_now / $n_spb_last) - 1) * 100 : 0;
                    $n_growth_sj = ($n_sj_last > 0) ? (($n_sj_now / $n_sj_last) - 1) * 100 : 0;
                    $n_growth_pending = ($n_pending_last > 0) ? (($n_pending_now / $n_pending_last) - 1) * 100 : 0;
                    $v_growth_fc = ($v_fc_last > 0) ? (($v_fc_now / $v_fc_last) - 1) * 100 : 0;
                    $v_growth_spb = ($v_spb_last > 0) ? (($v_spb_now / $v_spb_last) - 1) * 100 : 0;
                    $v_growth_sj = ($v_sj_last > 0) ? (($v_sj_now / $v_sj_last) - 1) * 100 : 0;
                    $v_growth_pending = ($v_pending_last > 0) ? (($v_pending_now / $v_pending_last) - 1) * 100 : 0;

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "e_product_basename" => "TOTAL", // Use a unique identifier for the total row
                        "n_fc_last" => $n_fc_last,
                        "n_fc_now" => $n_fc_now,
                        "n_growth_fc" => $n_growth_fc,
                        "n_spb_last" => $n_spb_last,
                        "n_spb_now" => $n_spb_now,
                        "n_growth_spb" => $n_growth_spb,
                        "n_sj_last" => $n_sj_last,
                        "n_sj_now" => $n_sj_now,
                        "n_growth_sj" => $n_growth_sj,
                        "n_pending_last" => $n_pending_last,
                        "n_pending_now" => $n_pending_now,
                        "n_growth_pending" => $n_growth_pending,
                        "v_fc_last" => $v_fc_last,
                        "v_fc_now" => $v_fc_now,
                        "v_growth_fc" => $v_growth_fc,
                        "v_spb_last" => $v_spb_last,
                        "v_spb_now" => $v_spb_now,
                        "v_growth_spb" => $v_growth_spb,
                        "v_sj_last" => $v_sj_last,
                        "v_sj_now" => $v_sj_now,
                        "v_growth_sj" => $v_growth_sj,
                        "v_pending_last" => $v_pending_last,
                        "v_pending_now" => $v_pending_now,
                        "v_growth_pending" => $v_growth_pending,
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_distributor' && $type_laporan == 'itemcustomer'): {
                    $rows = $this->mmaster->get_sales_performance_itemcustomer($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_itemcustomer($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $n_fc_last = 0;
                    $n_fc_now = 0;
                    $n_spb_last = 0;
                    $n_spb_now = 0;
                    $n_sj_last = 0;
                    $n_sj_now = 0;
                    $n_pending_last = 0;
                    $n_pending_now = 0;
                    $v_fc_last = 0;
                    $v_fc_now = 0;
                    $v_spb_last = 0;
                    $v_spb_now = 0;
                    $v_sj_last = 0;
                    $v_sj_now = 0;
                    $v_pending_last = 0;
                    $v_pending_now = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $n_fc_last += $row['n_fc_last'];
                            $n_fc_now += $row['n_fc_now'];
                            $n_spb_last += $row['n_spb_last'];
                            $n_spb_now += $row['n_spb_now'];
                            $n_sj_last += $row['n_sj_last'];
                            $n_sj_now += $row['n_sj_now'];
                            $n_pending_last += $row['n_pending_last'];
                            $n_pending_now += $row['n_pending_now'];
                            $v_fc_last += $row['v_fc_last'];
                            $v_fc_now += $row['v_fc_now'];
                            $v_spb_last += $row['v_spb_last'];
                            $v_spb_now += $row['v_spb_now'];
                            $v_sj_last += $row['v_sj_last'];
                            $v_sj_now += $row['v_sj_now'];
                            $v_pending_last += $row['v_pending_last'];
                            $v_pending_now += $row['v_pending_now'];
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $n_growth_fc = ($n_fc_last > 0) ? (($n_fc_now / $n_fc_last) - 1) * 100 : 0;
                    $n_growth_spb = ($n_spb_last > 0) ? (($n_spb_now / $n_spb_last) - 1) * 100 : 0;
                    $n_growth_sj = ($n_sj_last > 0) ? (($n_sj_now / $n_sj_last) - 1) * 100 : 0;
                    $n_growth_pending = ($n_pending_last > 0) ? (($n_pending_now / $n_pending_last) - 1) * 100 : 0;
                    $v_growth_fc = ($v_fc_last > 0) ? (($v_fc_now / $v_fc_last) - 1) * 100 : 0;
                    $v_growth_spb = ($v_spb_last > 0) ? (($v_spb_now / $v_spb_last) - 1) * 100 : 0;
                    $v_growth_sj = ($v_sj_last > 0) ? (($v_sj_now / $v_sj_last) - 1) * 100 : 0;
                    $v_growth_pending = ($v_pending_last > 0) ? (($v_pending_now / $v_pending_last) - 1) * 100 : 0;

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "e_product_basename" => "TOTAL", // Use a unique identifier for the total row
                        "n_fc_last" => $n_fc_last,
                        "n_fc_now" => $n_fc_now,
                        "n_growth_fc" => $n_growth_fc,
                        "n_spb_last" => $n_spb_last,
                        "n_spb_now" => $n_spb_now,
                        "n_growth_spb" => $n_growth_spb,
                        "n_sj_last" => $n_sj_last,
                        "n_sj_now" => $n_sj_now,
                        "n_growth_sj" => $n_growth_sj,
                        "n_pending_last" => $n_pending_last,
                        "n_pending_now" => $n_pending_now,
                        "n_growth_pending" => $n_growth_pending,
                        "v_fc_last" => $v_fc_last,
                        "v_fc_now" => $v_fc_now,
                        "v_growth_fc" => $v_growth_fc,
                        "v_spb_last" => $v_spb_last,
                        "v_spb_now" => $v_spb_now,
                        "v_growth_spb" => $v_growth_spb,
                        "v_sj_last" => $v_sj_last,
                        "v_sj_now" => $v_sj_now,
                        "v_growth_sj" => $v_growth_sj,
                        "v_pending_last" => $v_pending_last,
                        "v_pending_now" => $v_pending_now,
                        "v_growth_pending" => $v_growth_pending,
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_distributor' && $type_laporan == 'category'): {
                    $rows = $this->mmaster->get_sales_performance_category($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_category($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $n_fc_last = 0;
                    $n_fc_now = 0;
                    $n_spb_last = 0;
                    $n_spb_now = 0;
                    $n_sj_last = 0;
                    $n_sj_now = 0;
                    $n_pending_last = 0;
                    $n_pending_now = 0;
                    $v_fc_last = 0;
                    $v_fc_now = 0;
                    $v_spb_last = 0;
                    $v_spb_now = 0;
                    $v_sj_last = 0;
                    $v_sj_now = 0;
                    $v_pending_last = 0;
                    $v_pending_now = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $n_fc_last += $row['n_fc_last'];
                            $n_fc_now += $row['n_fc_now'];
                            $n_spb_last += $row['n_spb_last'];
                            $n_spb_now += $row['n_spb_now'];
                            $n_sj_last += $row['n_sj_last'];
                            $n_sj_now += $row['n_sj_now'];
                            $n_pending_last += $row['n_pending_last'];
                            $n_pending_now += $row['n_pending_now'];
                            $v_fc_last += $row['v_fc_last'];
                            $v_fc_now += $row['v_fc_now'];
                            $v_spb_last += $row['v_spb_last'];
                            $v_spb_now += $row['v_spb_now'];
                            $v_sj_last += $row['v_sj_last'];
                            $v_sj_now += $row['v_sj_now'];
                            $v_pending_last += $row['v_pending_last'];
                            $v_pending_now += $row['v_pending_now'];
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $n_growth_fc = ($n_fc_last > 0) ? (($n_fc_now / $n_fc_last) - 1) * 100 : 0;
                    $n_growth_spb = ($n_spb_last > 0) ? (($n_spb_now / $n_spb_last) - 1) * 100 : 0;
                    $n_growth_sj = ($n_sj_last > 0) ? (($n_sj_now / $n_sj_last) - 1) * 100 : 0;
                    $n_growth_pending = ($n_pending_last > 0) ? (($n_pending_now / $n_pending_last) - 1) * 100 : 0;
                    $v_growth_fc = ($v_fc_last > 0) ? (($v_fc_now / $v_fc_last) - 1) * 100 : 0;
                    $v_growth_spb = ($v_spb_last > 0) ? (($v_spb_now / $v_spb_last) - 1) * 100 : 0;
                    $v_growth_sj = ($v_sj_last > 0) ? (($v_sj_now / $v_sj_last) - 1) * 100 : 0;
                    $v_growth_pending = ($v_pending_last > 0) ? (($v_pending_now / $v_pending_last) - 1) * 100 : 0;

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "e_product_basename" => "TOTAL", // Use a unique identifier for the total row
                        "n_fc_last" => $n_fc_last,
                        "n_fc_now" => $n_fc_now,
                        "n_growth_fc" => $n_growth_fc,
                        "n_spb_last" => $n_spb_last,
                        "n_spb_now" => $n_spb_now,
                        "n_growth_spb" => $n_growth_spb,
                        "n_sj_last" => $n_sj_last,
                        "n_sj_now" => $n_sj_now,
                        "n_growth_sj" => $n_growth_sj,
                        "n_pending_last" => $n_pending_last,
                        "n_pending_now" => $n_pending_now,
                        "n_growth_pending" => $n_growth_pending,
                        "v_fc_last" => $v_fc_last,
                        "v_fc_now" => $v_fc_now,
                        "v_growth_fc" => $v_growth_fc,
                        "v_spb_last" => $v_spb_last,
                        "v_spb_now" => $v_spb_now,
                        "v_growth_spb" => $v_growth_spb,
                        "v_sj_last" => $v_sj_last,
                        "v_sj_now" => $v_sj_now,
                        "v_growth_sj" => $v_growth_sj,
                        "v_pending_last" => $v_pending_last,
                        "v_pending_now" => $v_pending_now,
                        "v_growth_pending" => $v_growth_pending,
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'sales_report_distributor' && $type_laporan == 'brand'): {
                    $rows = $this->mmaster->get_sales_performance_brand($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_sales_performance_brand($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $n_fc_last = 0;
                    $n_fc_now = 0;
                    $n_spb_last = 0;
                    $n_spb_now = 0;
                    $n_sj_last = 0;
                    $n_sj_now = 0;
                    $n_pending_last = 0;
                    $n_pending_now = 0;
                    $v_fc_last = 0;
                    $v_fc_now = 0;
                    $v_spb_last = 0;
                    $v_spb_now = 0;
                    $v_sj_last = 0;
                    $v_sj_now = 0;
                    $v_pending_last = 0;
                    $v_pending_now = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $n_fc_last += $row['n_fc_last'];
                            $n_fc_now += $row['n_fc_now'];
                            $n_spb_last += $row['n_spb_last'];
                            $n_spb_now += $row['n_spb_now'];
                            $n_sj_last += $row['n_sj_last'];
                            $n_sj_now += $row['n_sj_now'];
                            $n_pending_last += $row['n_pending_last'];
                            $n_pending_now += $row['n_pending_now'];
                            $v_fc_last += $row['v_fc_last'];
                            $v_fc_now += $row['v_fc_now'];
                            $v_spb_last += $row['v_spb_last'];
                            $v_spb_now += $row['v_spb_now'];
                            $v_sj_last += $row['v_sj_last'];
                            $v_sj_now += $row['v_sj_now'];
                            $v_pending_last += $row['v_pending_last'];
                            $v_pending_now += $row['v_pending_now'];
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $n_growth_fc = ($n_fc_last > 0) ? (($n_fc_now / $n_fc_last) - 1) * 100 : 0;
                    $n_growth_spb = ($n_spb_last > 0) ? (($n_spb_now / $n_spb_last) - 1) * 100 : 0;
                    $n_growth_sj = ($n_sj_last > 0) ? (($n_sj_now / $n_sj_last) - 1) * 100 : 0;
                    $n_growth_pending = ($n_pending_last > 0) ? (($n_pending_now / $n_pending_last) - 1) * 100 : 0;
                    $v_growth_fc = ($v_fc_last > 0) ? (($v_fc_now / $v_fc_last) - 1) * 100 : 0;
                    $v_growth_spb = ($v_spb_last > 0) ? (($v_spb_now / $v_spb_last) - 1) * 100 : 0;
                    $v_growth_sj = ($v_sj_last > 0) ? (($v_sj_now / $v_sj_last) - 1) * 100 : 0;
                    $v_growth_pending = ($v_pending_last > 0) ? (($v_pending_now / $v_pending_last) - 1) * 100 : 0;

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "e_brand_name" => "TOTAL", // Use a unique identifier for the total row
                        "n_fc_last" => $n_fc_last,
                        "n_fc_now" => $n_fc_now,
                        "n_growth_fc" => $n_growth_fc,
                        "n_spb_last" => $n_spb_last,
                        "n_spb_now" => $n_spb_now,
                        "n_growth_spb" => $n_growth_spb,
                        "n_sj_last" => $n_sj_last,
                        "n_sj_now" => $n_sj_now,
                        "n_growth_sj" => $n_growth_sj,
                        "n_pending_last" => $n_pending_last,
                        "n_pending_now" => $n_pending_now,
                        "n_growth_pending" => $n_growth_pending,
                        "v_fc_last" => $v_fc_last,
                        "v_fc_now" => $v_fc_now,
                        "v_growth_fc" => $v_growth_fc,
                        "v_spb_last" => $v_spb_last,
                        "v_spb_now" => $v_spb_now,
                        "v_growth_spb" => $v_growth_spb,
                        "v_sj_last" => $v_sj_last,
                        "v_sj_now" => $v_sj_now,
                        "v_growth_sj" => $v_growth_sj,
                        "v_pending_last" => $v_pending_last,
                        "v_pending_now" => $v_pending_now,
                        "v_growth_pending" => $v_growth_pending,
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'customer_list'): {
                    $rows = $this->mmaster->get_customer_list($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_customer_list($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'retur_penjualan'): {
                    $grand_total_retur = 0;
                    $grand_total_quantity = 0;
                    $grand_total_quantity_terima = 0;
                    $grand_total_price = 0;
                    $grand_total_total = 0;
                    $grand_total_diskon_total = 0;
                    $grand_total_dpp = 0;
                    $grand_total_ppn = 0;
                    $grand_total_netto = 0;
                    $rows = $this->mmaster->getReturPenjualan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->getReturPenjualan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $grand_total_retur += $row['v_retur'];
                            $grand_total_quantity += $row['n_quantity'];
                            $grand_total_quantity_terima += $row['n_quantity_terima'];
                            $grand_total_price += $row['v_price'];
                            $grand_total_total += $row['v_total'];
                            $grand_total_diskon_total += $row['v_diskon_total'];
                            $grand_total_dpp += $row['v_dpp'];
                            $grand_total_ppn += $row['v_ppn'];
                            $grand_total_netto += $row['v_netto'];
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $row_total = [
                        "id" => "TOTAL", // Use a unique identifier for the total row
                        "v_retur" => $grand_total_retur,
                        "n_quantity" => $grand_total_quantity,
                        "n_quantity_terima" => $grand_total_quantity_terima,
                        "v_price" => $grand_total_price,
                        "v_total" => $grand_total_total,
                        "v_diskon_total" => $grand_total_diskon_total,
                        "v_dpp" => $grand_total_dpp,
                        "v_ppn" => $grand_total_ppn,
                        "v_netto" => $grand_total_netto,
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'pencapaian_omset'): {
                    $rows = $this->mmaster->get_pencapaian_omset($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_pencapaian_omset($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $query_grand = $this->mmaster->get_pencapaian_omset($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group, $asGrandTotal = true);
                    $no = 0;
                    $v_target_total = 0;
                    $v_spb_gross_total = 0;
                    $v_spb_netto_total = 0;
                    $v_nota_gross_total = 0;
                    $v_nota_netto_total = 0;
                    $v_retur_gross_total = 0;
                    $v_retur_netto_total = 0;
                    foreach (@$query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area' => $key->e_area,
                            'e_sales' => $key->e_sales,
                            'v_target' => 'Rp. ' . number_format((float) $key->v_target),
                            'v_spb_netto' => 'Rp. ' . number_format((float) $key->v_spb_netto),
                            'n_spb_netto' => (float) $key->n_spb_netto . '%',
                            'v_nota_netto' => 'Rp. ' . number_format((float) $key->v_nota_netto),
                            'n_nota_netto' => (float) $key->n_nota_netto . '%',
                        );

                        $v_target_total += (float) $key->v_target;
                        $v_spb_netto_total += (float) $key->v_spb_netto;
                        $v_nota_netto_total += (float) $key->v_nota_netto;
                        $n_spb_netto_total = ($v_target_total == 0) ? 0 : number_format($v_spb_netto_total /  $v_target_total * 100, 2);
                        $n_nota_netto_total = ($v_target_total == 0) ? 0 : number_format($v_nota_netto_total /  $v_target_total * 100, 2);
                    }

                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_area" => "Total Per Page",
                        "v_target" => 'Rp ' . number_format((float) $v_target_total),
                        "v_spb_netto" => 'Rp ' . number_format((float) $v_spb_netto_total),
                        'n_spb_netto' => (float) @$n_spb_netto_total . '%',
                        "v_nota_netto" => 'Rp ' . number_format((float) $v_nota_netto_total),
                        'n_nota_netto' => (float) @$n_nota_netto_total . '%',
                    ];

                    // data grand total
                    $grand = $query_grand->row();
                    $extra_row[] = [
                        "id" => "#",
                        "e_area" => "Grand Total",
                        "v_target" => 'Rp ' . number_format((float) $grand->v_target),
                        "v_spb_netto" => 'Rp ' . number_format((float) $grand->v_spb_netto),
                        'n_spb_netto' => (float) $grand->n_spb_netto . '%',
                        "v_nota_netto" => 'Rp ' . number_format((float) $grand->v_nota_netto),
                        'n_nota_netto' => (float) $grand->n_nota_netto . '%',
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'jumlah_sj_nota'): {
                    $rows = $this->mmaster->get_jumlah_sj_nota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_jumlah_sj_nota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $query_grand = $this->mmaster->get_jumlah_sj_nota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group, $asGrandTotal = true);
                    $no = 0;
                    $total_kotor_sj = 0;
                    $total_kotor = 0;
                    $total_diskon = 0;
                    $total_dpp = 0;
                    $total_dpp_new = 0;
                    $total_ppn = 0;
                    $total_bersih = 0;

                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'e_area_name' => $key->e_area_name,
                            'e_customer_name' => '[' . $key->i_customer . '] ' . $key->e_customer_name,
                            'i_document_sj' => $key->i_document_sj,
                            'i_document' => $key->i_document,
                            'd_document' => $key->d_document,
                            'v_kotor_sj' => 'Rp ' . number_format((float) $key->v_kotor_sj),
                            'v_kotor' => 'Rp ' . number_format((float) $key->v_kotor),
                            'v_diskon' => 'Rp ' . number_format((float) $key->v_diskon),
                            'v_dpp' => 'Rp ' . number_format((float) $key->v_dpp),
                            'v_dpp_new' => 'Rp ' . number_format((float) $key->v_dpp_new),
                            'v_ppn' => 'Rp ' . number_format((float) $key->v_ppn),
                            'v_bersih' => 'Rp ' . number_format((float) $key->v_bersih)
                        );

                        $total_kotor_sj += (float) $key->v_kotor_sj;
                        $total_kotor += (float) $key->v_kotor;
                        $total_diskon += (float) $key->v_diskon;
                        $total_dpp += (float) $key->v_dpp;
                        $total_dpp_new += (float) $key->v_dpp_new;
                        $total_ppn += (float) $key->v_ppn;
                        $total_bersih += (float) $key->v_bersih;
                    }

                    // total per page
                    $extra_row = [];
                    $extra_row[] = [
                        "id" => "#",
                        "e_area_name" => "Total Per Page",
                        "v_kotor_sj" => 'Rp ' . number_format((float) $total_kotor_sj),
                        "v_kotor" => 'Rp ' . number_format((float) $total_kotor),
                        "v_diskon" => 'Rp ' . number_format((float) $total_diskon),
                        "v_dpp" => 'Rp ' . number_format((float) $total_dpp),
                        "v_dpp_new" => 'Rp ' . number_format((float) $total_dpp_new),
                        "v_ppn" => 'Rp ' . number_format((float) $total_ppn),
                        "v_bersih" => 'Rp ' . number_format((float) $total_bersih),
                    ];

                    // data grand total
                    $grand = $query_grand->row();
                    $extra_row[] = [
                        "id" => "#",
                        "e_area_name" => "Grand Total",
                        "v_kotor_sj" => 'Rp ' . number_format((float) $grand->v_kotor_sj),
                        "v_kotor" => 'Rp ' . number_format((float) $grand->v_kotor),
                        "v_diskon" => 'Rp ' . number_format((float) $grand->v_diskon),
                        "v_dpp" => 'Rp ' . number_format((float) $grand->v_dpp),
                        "v_dpp_new" => 'Rp ' . number_format((float) $grand->v_dpp_new),
                        "v_ppn" => 'Rp ' . number_format((float) $grand->v_ppn),
                        "v_bersih" => 'Rp ' . number_format((float) $grand->v_bersih),
                    ];

                    foreach ($extra_row as $row) {
                        array_unshift($detail, $row);
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'customer_spb'): {
                    $rows = $this->mmaster->get_data_customer_spb($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_data_customer_spb($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'customer_card_pareto'): {
                    $rows = $this->mmaster->get_data_customer_card_pareto($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_data_customer_card_pareto($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'pencapaian_pertoko19'): {
                    $rows = $this->mmaster->get_data_pencapaian_pertoko19($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_data_pencapaian_pertoko19($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'pencapaian_pertoko_pareto10'): {
                    $rows = $this->mmaster->get_data_pencapaian_pertoko_pareto10($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_data_pencapaian_pertoko_pareto10($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'penjualan_barang_area_spb'): {
                    $rows = $this->mmaster->get_penjualan_barang_area_spb($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_penjualan_barang_area_spb($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $query->result_array(),
                    );
                }
                break;

            case ($type == 'penjualan_barang_area_nota'): {
                    $rows = $this->mmaster->get_penjualan_barang_area_nota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_penjualan_barang_area_nota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $query->result_array(),
                    );
                }
                break;

            case ($type == 'spb_detail'): {
                    $rows = $this->mmaster->get_data_spb_detail($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_data_spb_detail($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $i_status, $this->username, $i_supplier_group);

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'spb_vs_nota_perarea_salesman'): {
                    $rows = $this->mmaster->get_data_spb_vs_nota_perarea_salesman($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_data_spb_vs_nota_perarea_salesman($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);

                    $total_spb = 0;
                    $total_sj = 0;
                    $total_nota = 0;
                    $total_target = 0;

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $total_spb += $row['v_spb'];
                            $total_sj += $row['v_sj'];
                            $total_nota += $row['v_nota'];
                            $total_target += $row['v_target'];

                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "e_area" => "",
                        "e_sales" => "TOTAL",
                        "v_target" => $total_target, // Total value from your server-side calculation
                        "v_spb" => $total_spb, // Total value from your server-side calculation
                        "v_sj" => $total_sj,
                        "v_nota" => $total_nota
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            case ($type == 'customer_npwp'): {
                    $rows = $this->mmaster->get_customer_npwp($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username, $i_supplier_group)->num_rows();
                    $query = $this->mmaster->get_customer_npwp($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username, $i_supplier_group);
                    $no = 0;
                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;
            case ($type == 'spbsjnota_perarea'): {
                    $rows = $this->mmaster->get_spbsjnota_perarea($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, false, $this->id_company, $i_status, $this->username)->num_rows();
                    $query = $this->mmaster->get_spbsjnota_perarea($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, true, $this->id_company, $i_status, $this->username);

                    $total_qty_waiting = 0;
                    $total_qty_final = 0;
                    $total_dpp_waiting = 0;
                    $total_dpp_final = 0;
                    $total_netto_waiting = 0;
                    $total_netto_final = 0;
                    $total_sj_final = 0;
                    $total_nota_final = 0;
                    $total_kn_final = 0;
                    $total_target = 0;

                    if (@$query->num_rows() > 0) {
                        $index = 0;
                        foreach ($query->result_array() as $row) {
                            $total_qty_waiting += $row['n_qty_waiting'];
                            $total_qty_final += $row['n_qty_final'];
                            $total_dpp_waiting += $row['v_dpp_waiting'];
                            $total_dpp_final += $row['v_dpp_final'];
                            $total_netto_waiting += $row['v_netto_waiting'];
                            $total_netto_final += $row['v_netto_final'];
                            $total_sj_final += $row['v_netto_sj'];
                            $total_nota_final += $row['v_netto_nota'];
                            $total_kn_final += $row['v_netto_kn'];
                            $total_target += $row['v_target'];

                            $_detail = $row;
                            $_detail['id'] = $index + 1;
                            $detail[] = $_detail;
                            $index++;
                        }
                    }

                    $v_target_to_spb_waiting = ($total_target != 0) ? number_format(($total_netto_waiting / $total_target) * 100, 2) : 0;
                    $v_target_to_spb_final = ($total_target != 0) ? number_format(($total_netto_final / $total_target) * 100, 2) : 0;
                    $v_target_to_sj_final = ($total_target != 0) ? number_format(($total_sj_final / $total_target) * 100, 2) : 0;
                    $v_target_to_nota_final = ($total_target != 0) ? number_format(($total_nota_final / $total_target) * 100, 2) : 0;
                    $v_target_to_kn_final = ($total_target != 0) ? number_format(($total_kn_final / $total_target) * 100, 2) : 0;
                    $v_spb_to_nota = ($total_nota_final != 0) ? number_format((($total_netto_waiting + $total_netto_final) / $total_nota_final) * 100, 2) : 0;

                    $row_total = [
                        "id" => "#", // Use a unique identifier for the total row
                        "i_area" => "Total",
                        "n_qty_waiting" => $total_qty_waiting,
                        "n_qty_final" => $total_qty_final,
                        "v_dpp_waiting" => $total_dpp_waiting,
                        "v_dpp_final" => $total_dpp_final,
                        "v_netto_waiting" => $total_netto_waiting,
                        "v_netto_final" => $total_netto_final,
                        "v_target" => $total_target,
                        "v_netto_sj" => $total_sj_final,
                        "v_netto_nota" => $total_nota_final,
                        "v_netto_kn" => $total_kn_final,
                        "v_target_to_spb_waiting" => $v_target_to_spb_waiting,
                        "v_target_to_spb_final" => $v_target_to_spb_final,
                        "v_target_to_sj_final" => $v_target_to_sj_final,
                        "v_target_to_nota_final" => $v_target_to_nota_final,
                        "v_target_to_kn_final" => $v_target_to_kn_final,
                        'v_spb_to_nota_final' => $v_spb_to_nota
                    ];

                    array_unshift($detail, $row_total);

                    $data = array(
                        'total' => $rows,
                        'totalNotFiltered' => $rows,
                        "rows" => $detail,
                    );
                }
                break;

            default:
                break;
        }

        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function export_laporan()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $i_area = $this->input->post('i_area');
        $type = $this->input->post('type');
        $title = replace_space($this->input->post('title'));
        $i_status = decrypt_url($this->input->post('i_status'));
        $i_supplier_group = $this->input->post('i_supplier_group');
        $i_customer = $this->input->post('i_customer');
        $i_brand = $this->input->post('i_brand');
        $i_brand = encrypt_url(array_to_string($i_brand));
        /** End Parameter */

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedStyle4 = new Style();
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
                    'size'   => 14
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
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
                    // 'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFCEE7FF'
                    ]
                ]
            ]
        );

        $sharedStyle4->applyFromArray(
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
                ]
            ]
        );
        /** End Style */

        // default response
        $response = [
            'status' => 'error',
            'data' => []
        ];

        $shared_styles = [
            'sharedTitle'  => $sharedTitle,
            'sharedStyle1' => $sharedStyle1,
            'sharedStyle2' => $sharedStyle2,
            'sharedStyle3' => $sharedStyle3,
            'sharedStyle4' => $sharedStyle4
        ];

        switch (true) {
            case ($type == 'penjualan'): {
                    $this->get_data_excel_laporan_penjualan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'realisasi_pemenuhan'): {
                    $this->get_data_excel_realisasi_pemenuhan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'spb_perarea'): {
                    $this->get_data_excel_spb_perarea($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'spb_vs_sj'): {
                    $this->get_data_excel_spb_vs_sj($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'price_list'): {
                    $this->get_data_excel_price_list($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles);
                }
                break;

            case ($type == 'service_level'): {
                    $this->get_data_excel_service_level($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'spb_status'): {
                    $this->get_data_excel_spb_status($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'spb_nota'): {
                    $this->get_data_excel_spb_nota($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'exp_faktur_penjualan'): {
                    $this->get_exp_faktur_penjualan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group, $i_customer);
                }
                break;

            case ($type == 'exp_faktur_penjualan_detail'): {
                    $this->get_exp_faktur_penjualan_detail($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group, $i_customer);
                }
                break;

            case ($type == 'target_real_sales'): {
                    $this->target_real_sales($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'sales_report_toko'): {
                    $this->sales_report_toko($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'sales_report_distributor'): {
                    $this->sales_report_distributor($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'customer_list'): {
                    $this->customer_list($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'spb_perbulan'): {
                    $this->export_spb_perbulan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'customer_card'): {
                    $this->export_customer_card($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;
            case ($type == 'spb_persalesman'): {
                    $this->export_spb_persalesman($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;
            case ($type == 'retur_penjualan'): {
                    $this->export_retur_penjualan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'pencapaian_omset'): {
                    $this->pencapaian_omset($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'pencapaian_pertoko'): {
                    $this->export_pencapaian_pertoko($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'pencapaian_pertoko_pareto'): {
                    $this->export_pencapaian_pertoko_pareto($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'jumlah_sj_nota'): {
                    $this->get_jumlah_sj_nota($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'customer_spb'): {
                    $this->export_customer_spb($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'customer_card_pareto'): {
                    $this->export_customer_card_pareto($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'pencapaian_pertoko19'): {
                    $this->export_pencapaian_pertoko19($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'pencapaian_pertoko_pareto10'): {
                    $this->export_pencapaian_pertoko_pareto10($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'penjualan_barang_area_spb'): {
                    $this->get_data_excel_penjualan_barang_area_spb($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles);
                }
                break;

            case ($type == 'penjualan_barang_area_nota'): {
                    $this->get_data_excel_penjualan_barang_area_nota($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'spb_detail'): {
                    $this->export_spb_detail($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'spb_vs_nota_perarea_salesman'): {
                    $this->export_spb_vs_nota_perarea_salesman($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'customer_npwp'): {
                    $this->customer_npwp($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            case ($type == 'spbsjnota_perarea'): {
                    $this->get_data_excel_spbsjnota_perarea($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group);
                }
                break;

            default:
                break;
        }
        $title = str_replace(",", "-", $title);

        $nama_file = "Laporan-$title-" . $date_from . "_" . $date_to . ".xlsx";

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();

        $response = array(
            'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
            'data'      => true
        );

        /* $response['status'] = 'success';
        $response['data'] = $data; */

        die(json_encode($response));
    }

    private function get_data_excel_laporan_penjualan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';

        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN PENJUALAN" . $_title)
            ->setCellValue("A3", "Area : $e_area")
            ->setCellValue("A4", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan Penjualan');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A6', 'No')
            ->setCellValue('B6', 'Area')
            ->setCellValue('C6', 'K-Lang')
            ->setCellValue('D6', 'Nama Lang')
            ->setCellValue('E6', 'Jenis')
            ->setCellValue('F6', 'Salesman')
            ->setCellValue('G6', 'Pareto/Non')
            ->setCellValue('H6', 'Kategori Pareto')
            ->setCellValue('I6', 'Kode')
            ->setCellValue('J6', 'Produk')
            ->setCellValue('K6', 'Kategori')
            ->setCellValue('L6', 'Sub Kategori')
            ->setCellValue('M6', 'Status Produksi')
            ->setCellValue('N6', 'Nota')
            ->setCellValue('O6', 'Bulan')
            ->setCellValue('P6', 'Tahun');

        $spreadsheet->getActiveSheet()->mergeCells('A1:P1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:P1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:P2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:P3');
        $spreadsheet->getActiveSheet()->mergeCells('A4:P4');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A6:P6');

        $kolom = 7;
        $nomor = 1;

        $query = $this->mmaster->get_data_spb($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_area)
                ->setCellValue('C' . $kolom, $row->i_customer)
                ->setCellValue('D' . $kolom, $row->nama_lang)
                ->setCellValue('E' . $kolom, $row->e_jenis_spb)
                ->setCellValue('F' . $kolom, $row->e_sales)
                ->setCellValue('G' . $kolom, $row->is_pareto)
                ->setCellValue('H' . $kolom, $row->kategori_pareto)
                ->setCellValue('I' . $kolom, $row->i_product_base)
                ->setCellValue('J' . $kolom, $row->e_product_basename)
                ->setCellValue('K' . $kolom, $row->e_nama_kelompok)
                ->setCellValue('L' . $kolom, $row->e_type_name)
                ->setCellValue('M' . $kolom, $row->e_class_name)
                ->setCellValue('N' . $kolom, $row->jml_nota)
                ->setCellValue('O' . $kolom, $row->bulan)
                ->setCellValue('P' . $kolom, $row->tahun);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':P' . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', 'P') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function get_data_excel_realisasi_pemenuhan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN REALISASI PEMENUHAN" . $_title)
            ->setCellValue("A3", "Area : $e_area")
            ->setCellValue("A4", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan Realisasi');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A6', 'No')
            ->setCellValue('B6', 'Area')
            ->setCellValue('C6', 'Kota/Kab')
            ->setCellValue('D6', 'SPB')
            ->setCellValue('E6', 'Promo')
            ->setCellValue('F6', 'Tgl SPB')
            ->setCellValue('G6', 'Customer')
            ->setCellValue('H6', 'Salesman')
            ->setCellValue('I6', 'Divisi')
            ->setCellValue('J6', 'Kategori')
            ->setCellValue('K6', 'Sub Kategori')
            ->setCellValue('L6', 'Kode Produk')
            ->setCellValue('M6', 'Nama Produk')
            ->setCellValue('N6', 'Warna')
            ->setCellValue('O6', 'Pesan')
            ->setCellValue('P6', 'Kirim')
            ->setCellValue('Q6', '(Harga + PPN)')
            ->setCellValue('R6', 'SJ')
            ->setCellValue('S6', 'Nota')
            ->setCellValue('T6', 'Tgl Nota')
            ->setCellValue('U6', 'Diskon Nota')
            ->setCellValue('V6', 'Netto Nota');

        $spreadsheet->getActiveSheet()->mergeCells('A1:V1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:V1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:V2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:V3');
        $spreadsheet->getActiveSheet()->mergeCells('A4:V4');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A6:V6');

        $kolom = 7;
        $nomor = 1;

        $query = $this->mmaster->get_data_realisasi_pemenuhan($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_area)
                ->setCellValue('C' . $kolom, $row->e_city_name)
                ->setCellValue('D' . $kolom, $row->spb_i_document)
                ->setCellValue('E' . $kolom, $row->promo)
                ->setCellValue('F' . $kolom, $row->spb_d_document)
                ->setCellValue('G' . $kolom, $row->customer)
                ->setCellValue('H' . $kolom, $row->salesman)
                ->setCellValue('I' . $kolom, $row->e_nama_divisi)
                ->setCellValue('J' . $kolom, $row->i_type_code)
                ->setCellValue('K' . $kolom, $row->e_sub_category)
                ->setCellValue('L' . $kolom, $row->i_product_base)
                ->setCellValue('M' . $kolom, $row->e_product_basename)
                ->setCellValue('N' . $kolom, $row->e_color_name)
                ->setCellValue('O' . $kolom, $row->n_pesan)
                ->setCellValue('P' . $kolom, $row->n_kirim)
                ->setCellValue('Q' . $kolom, $row->v_price)
                ->setCellValue('R' . $kolom, $row->sj_i_document)
                ->setCellValue('S' . $kolom, @$row->nota_i_document ?? '-')
                ->setCellValue('T' . $kolom, @$row->nota_d_document ?? '-')
                ->setCellValue('U' . $kolom, $row->v_diskon_nota)
                ->setCellValue('V' . $kolom, $row->v_netto_nota);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':V' . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', 'V') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("Q7:Q$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("U7:V$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
    }

    private function get_data_excel_spb_perarea($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN SPB PER AREA" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan SPB Per Area');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Kode')
            ->setCellValue('C5', 'Area')
            ->setCellValue('D5', 'Target')
            ->setCellValue('E5', 'Harga Jual')
            ->setCellValue('F5', 'Nilai SPB')
            ->setCellValue('G5', 'Qty');

        $spreadsheet->getActiveSheet()->mergeCells('A1:G1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:G1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:G2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:G3');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:G5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->get_spb_perarea($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->i_area)
                ->setCellValue('C' . $kolom, $row->e_area)
                ->setCellValue('D' . $kolom, $row->v_target)
                ->setCellValue('E' . $kolom, $row->v_bruto)
                ->setCellValue('F' . $kolom, $row->v_netto)
                ->setCellValue('G' . $kolom, $row->n_qty);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':G' . $kolom);

            $kolom++;
            $nomor++;
        }

        // total
        $formula_end = $kolom - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $kolom, '#')
            ->setCellValue('B' . $kolom, 'Total')
            ->setCellValue('C' . $kolom, '')
            ->setCellValue('D' . $kolom, "=SUM(D6:D$formula_end)")
            ->setCellValue('E' . $kolom, "=SUM(E6:E$formula_end)")
            ->setCellValue('F' . $kolom, "=SUM(F6:F$formula_end)")
            ->setCellValue('G' . $kolom, "=SUM(G6:G$formula_end)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$kolom:G$kolom");


        foreach (range('A', 'Q') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("B6:B$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("D6:G$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
    }

    private function get_data_excel_spb_vs_sj($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN SPB PER AREA" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan SPB Per Area');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Area')
            ->setCellValue('C5', 'Nilai TARGET')
            ->setCellValue('D5', 'Nilai SPB')
            ->setCellValue('E5', 'Nilai SJ')
            ->setCellValue('F5', 'Nilai Nota');

        $spreadsheet->getActiveSheet()->mergeCells('A1:F1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:F1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:F2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:F3');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:F5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->get_spb_vs_sj($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_area)
                ->setCellValue('C' . $kolom, $row->v_target)
                ->setCellValue('D' . $kolom, $row->v_spb)
                ->setCellValue('E' . $kolom, $row->v_sj)
                ->setCellValue('F' . $kolom, $row->v_nota);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':F' . $kolom);

            $kolom++;
            $nomor++;
        }

        // total
        $formula_end = $kolom - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $kolom, '#')
            ->setCellValue('B' . $kolom, 'Total')
            ->setCellValue('C' . $kolom, "=SUM(C6:C$formula_end)")
            ->setCellValue('D' . $kolom, "=SUM(D6:D$formula_end)")
            ->setCellValue('E' . $kolom, "=SUM(E6:E$formula_end)")
            ->setCellValue('F' . $kolom, "=SUM(F6:F$formula_end)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$kolom:F$kolom");


        foreach (range('A', 'F') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("B6:B$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("C6:F$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
    }

    private function get_data_excel_price_list($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [])
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN PRICE LIST")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan price list');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Kode')
            ->setCellValue('C5', 'Nama')
            ->setCellValue('D5', 'Warna')
            ->setCellValue('E5', 'Size');

        // dynamic header
        $index = 0;
        $init_ranges = [];
        $last_range = 'Z';

        foreach (range('F', 'ZZ') as $columnID) {
            $init_ranges[] = $columnID;
        }

        $all_kode_harga = $this->mmaster->get_harga_kode($this->id_company);
        foreach ($all_kode_harga->result() as $row) {

            $range = $init_ranges[$index];
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("$range" . "5", ucwords($row->e_harga));

            $last_range = $range;
            $index++;
        }

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $last_range . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $last_range . '3');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:' . $last_range . '5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->get_price_list($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->i_product_base)
                ->setCellValue('C' . $kolom, $row->e_product_basename)
                ->setCellValue('D' . $kolom, $row->e_color_name)
                ->setCellValue('E' . $kolom, $row->e_size_name);

            $index = 0;
            foreach ($all_kode_harga->result() as $kode_harga) {

                $range = $init_ranges[$index];

                $header_name = $kode_harga->e_harga;
                $header_name = str_replace(" ", "_", $header_name);

                $spreadsheet->setActiveSheetIndex(0)->setCellValue("$range" . "$kolom", $row->{strtolower($header_name)});
                $index++;
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':' . $last_range . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', $last_range) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("B6:B$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("F6:$last_range" . "$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
    }

    private function get_data_excel_penjualan_barang_area_spb($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [])
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN PENJUALAN PER BARANG PER AREA SPB")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan Penjualan');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Kategori')
            ->setCellValue('C5', 'Kode')
            ->setCellValue('D5', 'Nama')
            ->setCellValue('E5', 'Warna')
            ->setCellValue('F5', 'Size');

        // dynamic header
        $index = 0;
        $init_ranges = [];
        $last_range = 'Z';

        foreach (excelColumnRange('G', 'ZZZ') as $columnID) {
            $init_ranges[] = $columnID;
        }

        $area = $this->mmaster->get_area_name($this->id_company);
        foreach ($area->result() as $row) {

            $range = $init_ranges[$index];
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("$range" . "5", ucwords($row->e_area));

            $last_range = $range;
            $index++;
        }

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $last_range . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $last_range . '3');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:' . $last_range . '5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->get_penjualan_barang_area_spb($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_nama_kelompok)
                ->setCellValue('C' . $kolom, $row->i_product_base)
                ->setCellValue('D' . $kolom, $row->e_product_basename)
                ->setCellValue('E' . $kolom, $row->e_color_name)
                ->setCellValue('F' . $kolom, $row->e_remark_size);

            $index = 0;
            foreach ($area->result() as $key) {

                $range = $init_ranges[$index];

                $header_name = $key->e_area;
                $header_name = str_replace(" ", "_", $header_name);

                $spreadsheet->setActiveSheetIndex(0)->setCellValue("$range" . "$kolom", $row->{strtolower($header_name)});
                $index++;
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':' . $last_range . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', $last_range) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("G6:$last_range" . "$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
    }

    private function get_data_excel_penjualan_barang_area_nota($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [])
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN PENJUALAN PER BARANG PER AREA NOTA")
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan Penjualan');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Kategori')
            ->setCellValue('C5', 'Kode')
            ->setCellValue('D5', 'Nama')
            ->setCellValue('E5', 'Warna')
            ->setCellValue('F5', 'Size');

        // dynamic header
        $index = 0;
        $init_ranges = [];
        $last_range = 'Z';

        foreach (excelColumnRange('G', 'ZZZ') as $columnID) {
            $init_ranges[] = $columnID;
        }

        $area = $this->mmaster->get_area_name($this->id_company);
        foreach ($area->result() as $row) {

            $range = $init_ranges[$index];
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("$range" . "5", ucwords($row->e_area));

            $last_range = $range;
            $index++;
        }

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $last_range . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $last_range . '3');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:' . $last_range . '5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->get_penjualan_barang_area_spb($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_nama_kelompok)
                ->setCellValue('C' . $kolom, $row->i_product_base)
                ->setCellValue('D' . $kolom, $row->e_product_basename)
                ->setCellValue('E' . $kolom, $row->e_color_name)
                ->setCellValue('F' . $kolom, $row->e_remark_size);

            $index = 0;
            foreach ($area->result() as $key) {

                $range = $init_ranges[$index];

                $header_name = $key->e_area;
                $header_name = str_replace(" ", "_", $header_name);

                $spreadsheet->setActiveSheetIndex(0)->setCellValue("$range" . "$kolom", $row->{strtolower($header_name)});
                $index++;
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':' . $last_range . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', $last_range) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("G6:$last_range" . "$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
    }

    private function get_data_excel_service_level($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN SERVICE LEVEL" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan service level');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'No. SPB')
            ->setCellValue('C5', 'Tgl. SPB')
            ->setCellValue('D5', 'Tgl. App Sls')
            ->setCellValue('E5', 'Tgl. App AR')
            ->setCellValue('F5', 'Sales')
            ->setCellValue('G5', 'Customer')
            ->setCellValue('H5', 'Area')
            ->setCellValue('I5', 'SPB (Rp)')
            ->setCellValue('J5', 'Nota (Rp)')
            ->setCellValue('K5', 'Pendingan (Rp)')
            ->setCellValue('L5', 'Pendingan (%)')
            ->setCellValue('M5', 'Status')
            ->setCellValue('N5', 'No. SJ')
            ->setCellValue('O5', 'Tgl. SJ')
            ->setCellValue('P5', 'Tgl. DKB')
            ->setCellValue('Q5', 'No. Nota')
            ->setCellValue('R5', 'Tgl. Nota')
            ->setCellValue('S5', 'Tgl. Terima Toko')
            ->setCellValue('T5', 'No. SPB SF')
            ->setCellValue('U5', 'No. SPB Turunan')
            ->setCellValue('V5', 'SPB ~ AR')
            ->setCellValue('W5', 'SPB ~ SJ')
            ->setCellValue('X5', 'SPB ~ DKB')
            ->setCellValue('Y5', 'SPB ~ SJR')
            ->setCellValue('Z5', 'SJ ~ DKB')
            ->setCellValue('AA5', 'DKB ~ SJR');


        // dynamic header
        $index = 0;
        $init_ranges = [];
        $last_range = 'AA';

        foreach (range('F', 'ZZ') as $columnID) {
            $init_ranges[] = $columnID;
        }

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $last_range . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $last_range . '3');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:' . $last_range . '5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->get_service_level($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->i_spb)
                ->setCellValue('C' . $kolom, $row->d_spb)
                ->setCellValue('D' . $kolom, $row->d_approve_sales)
                ->setCellValue('E' . $kolom, $row->d_approve_ar)
                ->setCellValue('F' . $kolom, $row->e_sales)
                ->setCellValue('G' . $kolom, $row->e_customer)
                ->setCellValue('H' . $kolom, $row->e_area)
                ->setCellValue('I' . $kolom, $row->v_spb)
                ->setCellValue('J' . $kolom, $row->v_nota)
                ->setCellValue('K' . $kolom, $row->v_pendingan)
                ->setCellValue('L' . $kolom, $row->persentase)
                ->setCellValue('M' . $kolom, $row->status)
                ->setCellValue('N' . $kolom, $row->i_sj)
                ->setCellValue('O' . $kolom, $row->d_sj)
                ->setCellValue('P' . $kolom, $row->d_dkb)
                ->setCellValue('Q' . $kolom, $row->i_nota)
                ->setCellValue('R' . $kolom, $row->d_nota)
                ->setCellValue('S' . $kolom, $row->d_receive)
                ->setCellValue('T' . $kolom, $row->i_reff_salesforce)
                ->setCellValue('U' . $kolom, $row->i_spb_turunan)
                ->setCellValue('V' . $kolom, $row->d_spb_ar)
                ->setCellValue('W' . $kolom, $row->d_spb_sj)
                ->setCellValue('X' . $kolom, $row->d_spb_dkb)
                ->setCellValue('Y' . $kolom, $row->d_spb_receive)
                ->setCellValue('Z' . $kolom, $row->d_sj_dkb)
                ->setCellValue('AA' . $kolom, $row->d_dkb_receive);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':' . $last_range . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', $last_range) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("B6:B$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("I6:I$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->freezePane('C6');
    }

    private function get_data_excel_spb_status($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN STATUS SPB" . $_title)
            ->setCellValue("A3", "AREA" . $e_area)
            ->setCellValue("A4", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan Status SPB');

        $h = 6;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Status')
            ->setCellValue('C' . $h, 'Periode')
            ->setCellValue('D' . $h, 'No. SPB')
            ->setCellValue('E' . $h, 'Tgl. SPB')
            ->setCellValue('F' . $h, 'Customer')
            ->setCellValue('G' . $h, 'Sales')
            ->setCellValue('H' . $h, 'Tgl. App Sls')
            ->setCellValue('I' . $h, 'Tgl. App AR')
            ->setCellValue('J' . $h, 'Area')
            ->setCellValue('K' . $h, 'Kota')
            ->setCellValue('L' . $h, 'Pemenuhan')
            ->setCellValue('M' . $h, 'SPB (Rp)')
            ->setCellValue('N' . $h, 'Nota (Rp)');


        // dynamic header
        $index = 0;
        $init_ranges = [];
        $last_range = 'N';

        foreach (range('F', 'ZZ') as $columnID) {
            $init_ranges[] = $columnID;
        }

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $last_range . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $last_range . '3');
        $spreadsheet->getActiveSheet()->mergeCells('A4:' . $last_range . '4');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A6:' . $last_range . '6');

        $kolom = 7;
        $kolomx = 7;
        $nomor = 1;

        $query = $this->mmaster->get_spb_status($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {
            $d_spb = ($row->d_spb) ? Date::PHPToExcel($row->d_spb) : '';
            $d_approve_sales = ($row->d_approve_sales) ? Date::PHPToExcel($row->d_approve_sales) : '';
            $d_approve_ar = ($row->d_approve_ar) ? Date::PHPToExcel($row->d_approve_ar) : '';
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->status)
                ->setCellValue('C' . $kolom, $row->i_periode)
                ->setCellValue('D' . $kolom, $row->i_spb)
                ->setCellValue('E' . $kolom, $d_spb)
                ->setCellValue('F' . $kolom, $row->e_customer)
                ->setCellValue('G' . $kolom, $row->e_sales)
                ->setCellValue('H' . $kolom, $d_approve_sales)
                ->setCellValue('I' . $kolom, $d_approve_ar)
                ->setCellValue('J' . $kolom, $row->e_area)
                ->setCellValue('K' . $kolom, $row->e_city_name)
                ->setCellValue('L' . $kolom, $row->e_pemenuhan)
                ->setCellValue('M' . $kolom, $row->v_spb)
                ->setCellValue('N' . $kolom, $row->v_nota);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':' . $last_range . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', $last_range) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        // $spreadsheet->getActiveSheet()->getStyle("M$kolomx:N$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("M$kolomx:N$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("E$kolomx:E$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        $spreadsheet->getActiveSheet()->getStyle("H$kolomx:I$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        $spreadsheet->getActiveSheet()->freezePane("D$kolomx");
    }

    private function get_data_excel_spb_nota($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN SPB VS NOTA" . $_title)
            ->setCellValue("A3", "AREA : " . $e_area)
            ->setCellValue("A4", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan SPB vs Nota');

        $h = 6;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'No. SPB')
            ->setCellValue('C' . $h, 'Tgl. SPB')
            ->setCellValue('D' . $h, 'Periode')
            ->setCellValue('E' . $h, 'Tgl. App Sls')
            ->setCellValue('F' . $h, 'Nama App Sls')
            ->setCellValue('G' . $h, 'Tgl. App AR')
            ->setCellValue('H' . $h, 'Nama App AR')
            ->setCellValue('I' . $h, 'Kode Lang')
            ->setCellValue('J' . $h, 'Nama Lang')
            ->setCellValue('K' . $h, 'Jenis Toko')
            ->setCellValue('L' . $h, 'TOP')
            ->setCellValue('M' . $h, 'Area')
            ->setCellValue('N' . $h, 'Kota')
            ->setCellValue('O' . $h, 'Sales')
            ->setCellValue('P' . $h, 'Kode Barang')
            ->setCellValue('Q' . $h, 'Nama Barang')
            ->setCellValue('R' . $h, 'Kategori')
            ->setCellValue('S' . $h, 'Sub Kategori')
            ->setCellValue('T' . $h, 'Seri')
            ->setCellValue('U' . $h, 'Brand')
            ->setCellValue('V' . $h, 'Tgl. Barang Terdaftar')
            ->setCellValue('W' . $h, 'Kategori Penjualan')
            ->setCellValue('X' . $h, 'Jml Pesan')
            ->setCellValue('Y' . $h, 'Jml Kirim')
            ->setCellValue('Z' . $h, 'Jml Nota')
            ->setCellValue('AA' . $h, 'Jml Pending')
            ->setCellValue('AB' . $h, 'Harga Jual')
            ->setCellValue('AC' . $h, 'Nilai SPB Kotor')
            ->setCellValue('AD' . $h, '% Diskon 1')
            ->setCellValue('AE' . $h, '% Diskon 2')
            ->setCellValue('AF' . $h, '% Diskon 3')
            ->setCellValue('AG' . $h, 'Rp. Diskon 1')
            ->setCellValue('AH' . $h, 'Rp. Diskon 2')
            ->setCellValue('AI' . $h, 'Rp. Diskon 3')
            ->setCellValue('AJ' . $h, 'Nilai Bersih SPB (+ PPN')
            ->setCellValue('AK' . $h, 'No. SJ')
            ->setCellValue('AL' . $h, 'Tgl. SJ')
            ->setCellValue('AM' . $h, 'No. Nota')
            ->setCellValue('AN' . $h, 'Tgl. Nota')
            ->setCellValue('AO' . $h, 'Nilai Nota Kotor')
            ->setCellValue('AP' . $h, '% Diskon 1')
            ->setCellValue('AQ' . $h, '% Diskon 2')
            ->setCellValue('AR' . $h, '% Diskon 3')
            ->setCellValue('AS' . $h, 'Rp. Diskon 1')
            ->setCellValue('AT' . $h, 'Rp. Diskon 2')
            ->setCellValue('AU' . $h, 'Rp. Diskon 3')
            ->setCellValue('AV' . $h, 'Nilai Bersih Nota (+ PPN')
            ->setCellValue('AW' . $h, 'Nilai Pending')
            ->setCellValue('AX' . $h, 'Status SPB')
            ->setCellValue('AY' . $h, 'Pemenuhan')
            ->setCellValue('AZ' . $h, 'Tgl. diterima Lang')
            ->setCellValue('BA' . $h, 'Referensi SPB Turunan')
            ->setCellValue('BB' . $h, 'Kode Promo')
            ->setCellValue('BC' . $h, 'Nama Promo')
            ->setCellValue('BD' . $h, 'Keterangan SPB Item')
            ->setCellValue('BE' . $h, 'Tanggal Entry');


        // dynamic header
        $index = 0;
        $init_ranges = [];
        $last_range = 'BE';

        /* foreach (range('F', 'ZZ') as $columnID) {
            $init_ranges[] = $columnID;
        } */

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $last_range . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $last_range . '3');
        $spreadsheet->getActiveSheet()->mergeCells('A4:' . $last_range . '4');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A6:' . $last_range . '6');

        $kolom = 7;
        $kolomx = 7;
        $nomor = 1;

        $query = $this->mmaster->get_spb_nota($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {
            $d_document_spb = ($row->d_document_spb) ? Date::PHPToExcel($row->d_document_spb) : '';
            $d_approve_as = ($row->d_approve_as) ? Date::PHPToExcel($row->d_approve_as) : '';
            $d_approve_keuangan = ($row->d_approve_keuangan) ? Date::PHPToExcel($row->d_approve_keuangan) : '';
            // $d_register = ($row->d_register) ? Date::PHPToExcel($row->d_register) : '';
            $d_document_sj = ($row->d_document_sj) ? Date::PHPToExcel($row->d_document_sj) : '';
            $d_document_invoice = ($row->d_document_invoice) ? Date::PHPToExcel($row->d_document_invoice) : '';
            $d_receive = ($row->d_receive) ? Date::PHPToExcel($row->d_receive) : '';
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->i_document_spb)
                ->setCellValue('C' . $kolom, $d_document_spb)
                ->setCellValue('D' . $kolom, $row->periode_spb)
                ->setCellValue('E' . $kolom, $d_approve_as)
                ->setCellValue('F' . $kolom, $row->e_approve_as)
                ->setCellValue('G' . $kolom, $d_approve_keuangan)
                ->setCellValue('H' . $kolom, $row->e_approve_keuangan)
                ->setCellValue('I' . $kolom, $row->i_customer)
                ->setCellValue('J' . $kolom, $row->e_customer_name)
                ->setCellValue('K' . $kolom, $row->e_jenis_customer)
                ->setCellValue('L' . $kolom, $row->n_customer_toplength)
                ->setCellValue('M' . $kolom, $row->e_area_name)
                ->setCellValue('N' . $kolom, $row->e_city_name)
                ->setCellValue('O' . $kolom, $row->e_sales_name)
                ->setCellValue('P' . $kolom, $row->i_product)
                ->setCellValue('Q' . $kolom, $row->e_product_name)
                ->setCellValue('R' . $kolom, $row->e_category_name)
                ->setCellValue('S' . $kolom, $row->e_sub_category_name)
                ->setCellValue('T' . $kolom, $row->e_seri_name)
                ->setCellValue('U' . $kolom, $row->e_brand_name)
                ->setCellValue('V' . $kolom, $row->d_register)
                ->setCellValue('W' . $kolom, $row->e_class_name)
                ->setCellValue('X' . $kolom, $row->n_order)
                ->setCellValue('Y' . $kolom, $row->n_deliver)
                ->setCellValue('Z' . $kolom, $row->n_invoice)
                ->setCellValue('AA' . $kolom, $row->n_pending)
                ->setCellValue('AB' . $kolom, $row->v_price)
                ->setCellValue('AC' . $kolom, $row->v_gross_spb)
                ->setCellValue('AD' . $kolom, $row->n_diskon1)
                ->setCellValue('AE' . $kolom, $row->n_diskon2)
                ->setCellValue('AF' . $kolom, $row->n_diskon3)
                ->setCellValue('AG' . $kolom, $row->v_discount1)
                ->setCellValue('AH' . $kolom, $row->v_discount2)
                ->setCellValue('AI' . $kolom, $row->v_discount3)
                ->setCellValue('AJ' . $kolom, $row->v_netto)
                ->setCellValue('AK' . $kolom, $row->i_document_sj)
                ->setCellValue('AL' . $kolom, $d_document_sj)
                ->setCellValue('AM' . $kolom, $row->i_document_invoice)
                ->setCellValue('AN' . $kolom, $d_document_invoice)
                ->setCellValue('AO' . $kolom, $row->v_gross_nota)
                ->setCellValue('AP' . $kolom, $row->n_diskon1)
                ->setCellValue('AQ' . $kolom, $row->n_diskon2)
                ->setCellValue('AR' . $kolom, $row->n_diskon3)
                ->setCellValue('AS' . $kolom, $row->v_discount_nota1)
                ->setCellValue('AT' . $kolom, $row->v_discount_nota2)
                ->setCellValue('AU' . $kolom, $row->v_discount_nota3)
                ->setCellValue('AV' . $kolom, $row->v_netto_nota)
                ->setCellValue('AW' . $kolom, $row->v_pending)
                ->setCellValue('AX' . $kolom, $row->status)
                ->setCellValue('AY' . $kolom, $row->e_pemenuhan)
                ->setCellValue('AZ' . $kolom, $d_receive)
                ->setCellValue('BA' . $kolom, $row->i_referensi_turunan)
                ->setCellValue('BB' . $kolom, $row->i_promo_code)
                ->setCellValue('BC' . $kolom, $row->e_promo_name)
                ->setCellValue('BD' . $kolom, $row->e_remark_item)
                ->setCellValue('BE' . $kolom, $row->d_entry);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':' . $last_range . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', $last_range) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $kolomy = $kolom - 1;

        if ($query->num_rows() > 0) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("W" . $kolom, "TOTAL")
                ->setCellValue("X" . $kolom, "=SUM(X$kolomx:X$kolomy)")
                ->setCellValue("Y" . $kolom, "=SUM(Y$kolomx:Y$kolomy)")
                ->setCellValue("Z" . $kolom, "=SUM(Z$kolomx:Z$kolomy)")
                ->setCellValue("AA" . $kolom, "=SUM(AA$kolomx:AA$kolomy)")
                ->setCellValue("AC" . $kolom, "=SUM(AC$kolomx:AC$kolomy)")
                ->setCellValue("AG" . $kolom, "=SUM(AG$kolomx:AG$kolomy)")
                ->setCellValue("AH" . $kolom, "=SUM(AH$kolomx:AH$kolomy)")
                ->setCellValue("AI" . $kolom, "=SUM(AI$kolomx:AI$kolomy)")
                ->setCellValue("AJ" . $kolom, "=SUM(AJ$kolomx:AJ$kolomy)")
                ->setCellValue("AO" . $kolom, "=SUM(AO$kolomx:AO$kolomy)")
                ->setCellValue("AS" . $kolom, "=SUM(AS$kolomx:AS$kolomy)")
                ->setCellValue("AT" . $kolom, "=SUM(AT$kolomx:AT$kolomy)")
                ->setCellValue("AU" . $kolom, "=SUM(AU$kolomx:AU$kolomy)")
                ->setCellValue("AV" . $kolom, "=SUM(AV$kolomx:AV$kolomy)")
                ->setCellValue("AW" . $kolom, "=SUM(AW$kolomx:AW$kolomy)");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$kolom:" . $last_range . $kolom);
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:" . $last_range . $kolom)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');

        $column_tanggal = ['C', 'E', 'G',/* 'V', */ 'AL', 'AN', 'AZ'];
        for ($n = 0; $n < count($column_tanggal); $n++) {
            $spreadsheet->getActiveSheet()->getStyle($column_tanggal[$n] . $kolomx . ':' . $column_tanggal[$n] . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        }

        $column_rp = ['AB', 'AC', 'AG', 'AH', 'AI', 'AJ', 'AO', 'AS', 'AT', 'AU', 'AV', 'AW'];
        for ($n = 0; $n < count($column_rp); $n++) {
            $spreadsheet->getActiveSheet()->getStyle($column_rp[$n] . $kolomx . ':' . $column_rp[$n] . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        $spreadsheet->getActiveSheet()->freezePane("D$kolomx");
    }

    private function get_exp_faktur_penjualan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group, $i_customer)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        /* excel faktur penjualan */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:Y1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:Y2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:Y3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:Y4");
        $h = 5;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "LAPORAN FAKTUR PENJUALAN" . $_title)
            ->setCellValue('A2', "Periode : $date_from s/d $date_to")
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Nama Area Provinsi')
            ->setCellValue('C' . $h, 'Tgl Nota')
            ->setCellValue('D' . $h, 'Tgl Jatuh Tempo')
            ->setCellValue('E' . $h, 'No Nota')
            ->setCellValue('F' . $h, 'No SJ')
            ->setCellValue('G' . $h, 'No SPB')
            ->setCellValue('H' . $h, 'No Order')
            ->setCellValue('I' . $h, 'No Tagihan')
            ->setCellValue('J' . $h, 'No Pajak')
            ->setCellValue('K' . $h, 'Nama Sales')
            ->setCellValue('L' . $h, 'Kode Customer')
            ->setCellValue('M' . $h, 'Nama Customer')
            ->setCellValue('N' . $h, 'Nama Kota/Kabupaten')
            ->setCellValue('O' . $h, 'Alamat Customer')
            ->setCellValue('P' . $h, 'Telepon')
            ->setCellValue('Q' . $h, 'PKP')
            ->setCellValue('R' . $h, 'Info')
            ->setCellValue('S' . $h, 'Total')
            ->setCellValue('T' . $h, 'Diskon')
            ->setCellValue('U' . $h, 'Harga Jual')
            ->setCellValue('V' . $h, 'DPP')
            ->setCellValue('W' . $h, 'PPN')
            ->setCellValue('X' . $h, 'PPH')
            ->setCellValue('Y' . $h, 'Nilai Faktur');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:Y4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':Y' . $h);
        $spreadsheet->getActiveSheet()->freezePane('A' . ($h + 1));
        $query = $this->mmaster->get_exp_faktur_penjualan($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group, $i_customer);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_area_name)
                ->setCellValue('C' . $i, Date::PHPToExcel($row->d_document))
                ->setCellValue('D' . $i, Date::PHPToExcel($row->d_document_jatuh_tempo))
                ->setCellValue('E' . $i, $row->i_document)
                ->setCellValue('F' . $i, $row->i_document_sj)
                ->setCellValue('G' . $i, $row->i_document_spb)
                ->setCellValue('H' . $i, $row->i_document_order)
                ->setCellValue('I' . $i, $row->i_document_tagihan)
                ->setCellValue('J' . $i, $row->i_pajak)
                ->setCellValue('K' . $i, $row->e_salesman_name)
                ->setCellValue('L' . $i, $row->i_customer)
                ->setCellValue('M' . $i, $row->e_customer_name)
                ->setCellValue('N' . $i, $row->e_city_name)
                ->setCellValue('O' . $i, $row->e_customer_address)
                ->setCellValue('P' . $i, $row->e_customer_phone)
                ->setCellValue('Q' . $i, $row->pkp)
                ->setCellValue('R' . $i, $row->e_remark)
                ->setCellValue('S' . $i, $row->v_kotor)
                ->setCellValue('T' . $i, $row->v_diskon)
                ->setCellValue('U' . $i, $row->v_dpp)
                ->setCellValue('V' . $i, $row->v_dpp_new)
                ->setCellValue('W' . $i, $row->v_ppn)
                ->setCellValue('X' . $i, $row->v_tarif_pph)
                ->setCellValue('Y' . $i, $row->v_bersih);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':Y' . $i);
            $i++;
            $nomor++;
        }

        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('R' . $i, 'TOTAL')
            ->setCellValue('S' . $i, "=SUM(S$x:S$last)")
            ->setCellValue('T' . $i, "=SUM(T$x:T$last)")
            ->setCellValue('U' . $i, "=SUM(U$x:U$last)")
            ->setCellValue('V' . $i, "=SUM(V$x:V$last)")
            ->setCellValue('W' . $i, "=SUM(W$x:W$last)")
            ->setCellValue('X' . $i, "=SUM(X$x:X$last)")
            ->setCellValue('Y' . $i, "=SUM(Y$x:Y$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':Y' . $i);

        $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':D' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        $spreadsheet->getActiveSheet()
            ->getStyle('S' . $x . ':Y' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function get_exp_faktur_penjualan_detail($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null, $i_customer = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        /** excel faktur penjualan detail */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:Z1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:Z2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:Z3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:Z4");
        $h = 5;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "LAPORAN FAKTUR PENJUALAN DETAIL" . $_title)
            ->setCellValue('A2', "Periode : $date_from s/d $date_to")
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Nama Area Provinsi')
            ->setCellValue('C' . $h, 'Tgl. Nota')
            ->setCellValue('D' . $h, 'Tgl. Jatuh Tempo')
            ->setCellValue('E' . $h, 'No. Nota')
            ->setCellValue('F' . $h, 'Tgl. SJ')
            ->setCellValue('G' . $h, 'No. SJ')
            ->setCellValue('H' . $h, 'No. Order')
            ->setCellValue('I' . $h, 'No. Tagihan')
            ->setCellValue('J' . $h, 'No. Pajak')
            ->setCellValue('K' . $h, 'Nama Sales')
            ->setCellValue('L' . $h, 'Kode Customer')
            ->setCellValue('M' . $h, 'Nama Customer')
            ->setCellValue('N' . $h, 'Kode Barang')
            ->setCellValue('O' . $h, 'Nama Barang')
            ->setCellValue('P' . $h, 'Brand')
            ->setCellValue('Q' . $h, 'Satuan')
            ->setCellValue('R' . $h, 'Quantity')
            ->setCellValue('S' . $h, 'Harga')
            ->setCellValue('T' . $h, 'Total')
            ->setCellValue('U' . $h, 'Diskon')
            ->setCellValue('V' . $h, 'Harga Jual')
            ->setCellValue('W' . $h, 'DPP')
            ->setCellValue('X' . $h, 'PPN')
            ->setCellValue('Y' . $h, 'PPH')
            ->setCellValue('Z' . $h, 'Nilai Faktur');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:Z4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':Z' . $h);
        $spreadsheet->getActiveSheet()->freezePane('A' . ($h + 1));
        $query = $this->mmaster->get_exp_faktur_penjualan_detail($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group, $i_customer);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_area_name)
                ->setCellValue('C' . $i, Date::PHPToExcel($row->d_document))
                ->setCellValue('D' . $i, Date::PHPToExcel($row->d_document_jatuh_tempo))
                ->setCellValue('E' . $i, $row->i_document)
                ->setCellValue('F' . $i, Date::PHPToExcel($row->d_document_sj))
                ->setCellValue('G' . $i, $row->i_document_sj)
                ->setCellValue('H' . $i, $row->i_document_order)
                ->setCellValue('I' . $i, $row->i_document_tagihan)
                ->setCellValue('J' . $i, $row->i_pajak)
                ->setCellValue('K' . $i, @$row->e_salesman_name)
                ->setCellValue('L' . $i, $row->i_customer)
                ->setCellValue('M' . $i, trim($row->e_customer_name))
                ->setCellValue('N' . $i, trim($row->i_product_base))
                ->setCellValue('O' . $i, trim($row->e_product_basename))
                ->setCellValue('P' . $i, trim($row->e_brand_name))
                ->setCellValue('Q' . $i, $row->e_satuan_name)
                ->setCellValue('R' . $i, $row->n_quantity)
                ->setCellValue('S' . $i, $row->v_price)
                ->setCellValue('T' . $i, $row->v_total)
                ->setCellValue('U' . $i, $row->v_diskon_total)
                ->setCellValue('V' . $i, $row->v_dpp)
                ->setCellValue('W' . $i, $row->v_dpp_new)
                ->setCellValue('X' . $i, $row->v_ppn)
                ->setCellValue('Y' . $i, $row->v_tarif_pph)
                ->setCellValue('Z' . $i, $row->v_netto);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':Z' . $i);
            $i++;
            $nomor++;
        }
        $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':D' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        $spreadsheet->getActiveSheet()->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);

        /** End Sheet */
        /** excel faktur penjualan detail */

        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('Q' . $i, 'TOTAL')
            ->setCellValue('R' . $i, "=SUM(R$x:R$last)")
            ->setCellValue('X' . $i, "=SUM(X$x:X$last)")
            ->setCellValue('Y' . $i, "=SUM(Y$x:Y$last)")
            ->setCellValue('Z' . $i, "=SUM(Z$x:Z$last)")
            ->setCellValue('T' . $i, "=SUM(T$x:T$last)")
            ->setCellValue('U' . $i, "=SUM(U$x:U$last)")
            ->setCellValue('V' . $i, "=SUM(V$x:V$last)")
            ->setCellValue('W' . $i, "=SUM(W$x:W$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':Z' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('S' . $x . ':Z' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function target_real_sales($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        /** excel faktur penjualan detail */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:P1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:P2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:P3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:P4");
        $h = 5;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "LAPORAN PERAREA PERSALESMAN VS REALISASI" . $_title)
            ->setCellValue('A2', "Periode : $date_from s/d $date_to")
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Area')
            ->setCellValue('C' . $h, 'Salesman')
            ->setCellValue('D' . $h, 'Target')
            ->setCellValue('E' . $h, 'SPB Gross (Rp)')
            ->setCellValue('F' . $h, 'SPB Gross (%)')
            ->setCellValue('G' . $h, 'SPB Netto (Rp)')
            ->setCellValue('H' . $h, 'SPB Netto (%)')
            ->setCellValue('I' . $h, 'Nota Gross (Rp)')
            ->setCellValue('J' . $h, 'Nota Gross (%)')
            ->setCellValue('K' . $h, 'Nota Netto (Rp)')
            ->setCellValue('L' . $h, 'Nota Netto (%)')
            ->setCellValue('M' . $h, 'Retur Gross (Rp)')
            ->setCellValue('N' . $h, 'Retur Gross (%)')
            ->setCellValue('O' . $h, 'Retur Netto (Rp)')
            ->setCellValue('P' . $h, 'Retur Netto (%)');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:P4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':P' . $h);
        $query = $this->mmaster->get_target_real_sales($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, trim($row->e_area))
                ->setCellValue('C' . $i, trim($row->e_sales))
                ->setCellValue('D' . $i, $row->v_target)
                ->setCellValue('E' . $i, $row->v_spb_gross)
                ->setCellValue('F' . $i, $row->n_spb_gross / 100)
                ->setCellValue('G' . $i, $row->v_spb_netto)
                ->setCellValue('H' . $i, $row->n_spb_netto / 100)
                ->setCellValue('I' . $i, $row->v_nota_gross)
                ->setCellValue('J' . $i, $row->n_nota_gross / 100)
                ->setCellValue('K' . $i, $row->v_nota_netto)
                ->setCellValue('L' . $i, $row->n_nota_netto / 100)
                ->setCellValue('M' . $i, $row->v_retur_gross)
                ->setCellValue('N' . $i, $row->n_retur_gross / 100)
                ->setCellValue('O' . $i, $row->v_retur_netto)
                ->setCellValue('P' . $i, $row->n_retur_netto / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':P' . $i);
            $i++;
            $nomor++;
        }
        /* $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':C' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        $spreadsheet->getActiveSheet()
            ->getStyle('R' . $x . ':R' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR); */

        /** End Sheet */
        /** excel faktur penjualan detail */

        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'Total')
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('I' . $i, "=SUM(I$x:I$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('M' . $i, "=SUM(M$x:M$last)")
            ->setCellValue('O' . $i, "=SUM(O$x:O$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':P' . $i);

        /* $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':C' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);*/
        $spreadsheet->getActiveSheet()
            ->getStyle('D' . $x . ':E' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':G' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('H' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':J' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('K' . $x . ':K' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('L' . $x . ':L' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('M' . $x . ':M' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('N' . $x . ':N' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('O' . $x . ':O' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('P' . $x . ':P' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);

        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function sales_report_toko($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        /** excel */
        /* START PERFORMA PENJUALAN */
        $spreadsheet->getActiveSheet()->setTitle('Sales Performance');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:H1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:H2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:H3");
        $h = 4;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "Sales Performance" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'BULAN')
            ->setCellValue('C' . $h, 'TARGET (Rp)')
            ->setCellValue('D' . $h, 'SPB (Rp)')
            ->setCellValue('E' . $h, 'SJ (Rp)')
            ->setCellValue('F' . $h, 'NOTA (Rp)')
            ->setCellValue('G' . $h, 'LOST (Rp)')
            ->setCellValue('H' . $h, 'NOTA TO TARGET (%)');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:H4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':H' . $h);
        $query = $this->mmaster->get_sales_performance($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 5;
        $x = 5;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, trim($row->periode))
                ->setCellValue('C' . $i, $row->v_target)
                ->setCellValue('D' . $i, $row->v_spb)
                ->setCellValue('E' . $i, $row->v_sj)
                ->setCellValue('F' . $i, $row->v_nota)
                ->setCellValue('G' . $i, $row->v_lost)
                ->setCellValue('H' . $i, $row->n_nota_to_target / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':H' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'TOTAL')
            ->setCellValue('C' . $i, "=SUM(C$x:C$last)")
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=SUM(F$x:F$last)")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=IFERROR(F$i/C$i,0)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':H' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':G' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('H' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END PERFORMA PENJUALAN */


        /* START BERDASARKAN PULAU */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(1);
        $spreadsheet->getActiveSheet()->setTitle('Island');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:M1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:M2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:M3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue('A1', "Sales Performance By Island" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'PULAU')
            ->setCellValue('C' . $h, 'OB')
            ->setCellValue('D' . $h, 'OA')
            ->setCellValue('D' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('E' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('F' . $h2, '%')
            ->setCellValue('G' . $h, 'SALES QTY (Unit)')
            ->setCellValue('G' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('H' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('I' . $h2, '%')
            ->setCellValue('J' . $h, 'NET SALES (Rp)')
            ->setCellValue('J' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('K' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('L' . $h2, '%')
            ->setCellValue('M' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("M$h:M$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:F$h");
        $spreadsheet->getActiveSheet()->mergeCells("G$h:I$h");
        $spreadsheet->getActiveSheet()->mergeCells("J$h:L$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':M' . $h2);
        $query = $this->mmaster->get_sales_performance_pulau($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_area_island)
                ->setCellValue('C' . $i, $row->ob)
                ->setCellValue('D' . $i, $row->prev_oa)
                ->setCellValue('E' . $i, $row->oa)
                ->setCellValue('F' . $i, $row->p_oa  / 100)
                ->setCellValue('G' . $i, $row->prev_qty)
                ->setCellValue('H' . $i, $row->qty)
                ->setCellValue('I' . $i, $row->p_qty  / 100)
                ->setCellValue('J' . $i, $row->prev_nett)
                ->setCellValue('K' . $i, $row->nett)
                ->setCellValue('L' . $i, $row->p_nett  / 100)
                ->setCellValue('M' . $i, $row->p_ctr  / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':M' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'TOTAL')
            ->setCellValue('C' . $i, "=SUM(C$x:C$last)")
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=IF(D$i=0, IF(E$i=0, 0, 0), (E$i/D$i-1))")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=IF(G$i=0, IF(H$i=0, 0, 0), (H$i/G$i-1))")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=IF(J$i=0, IF(K$i=0, 0, 0), (K$i/J$i-1))")
            ->setCellValue('M' . $i, "=SUM(M$x:M$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':M' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':E' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':K' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('L' . $x . ':M' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN PULAU */


        /* START BERDASARKAN AREA */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(2);
        $spreadsheet->getActiveSheet()->setTitle('Area');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:N1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:N2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:N3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(2)
            ->setCellValue('A1', "Sales Performance By Area" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'AREA')
            ->setCellValue('C' . $h, 'PULAU')
            ->setCellValue('D' . $h, 'OB')
            ->setCellValue('E' . $h, 'OA')
            ->setCellValue('E' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('F' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('G' . $h2, '%')
            ->setCellValue('H' . $h, 'SALES QTY (Unit)')
            ->setCellValue('H' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('I' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('J' . $h2, '%')
            ->setCellValue('K' . $h, 'NET SALES (Rp)')
            ->setCellValue('K' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('L' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('M' . $h2, '%')
            ->setCellValue('N' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:D$h2");
        $spreadsheet->getActiveSheet()->mergeCells("N$h:N$h2");
        $spreadsheet->getActiveSheet()->mergeCells("E$h:G$h");
        $spreadsheet->getActiveSheet()->mergeCells("H$h:J$h");
        $spreadsheet->getActiveSheet()->mergeCells("K$h:M$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:N4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':N' . $h2);
        $query = $this->mmaster->get_sales_performance_area($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(2)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_area_name)
                ->setCellValue('C' . $i, $row->e_area_island)
                ->setCellValue('D' . $i, $row->ob)
                ->setCellValue('E' . $i, $row->prev_oa)
                ->setCellValue('F' . $i, $row->oa)
                ->setCellValue('G' . $i, $row->p_oa  / 100)
                ->setCellValue('H' . $i, $row->prev_qty)
                ->setCellValue('I' . $i, $row->qty)
                ->setCellValue('J' . $i, $row->p_qty  / 100)
                ->setCellValue('K' . $i, $row->prev_nett)
                ->setCellValue('L' . $i, $row->nett)
                ->setCellValue('M' . $i, $row->p_nett  / 100)
                ->setCellValue('N' . $i, $row->p_ctr  / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':N' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(2)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('C' . $i, 'TOTAL')
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=SUM(F$x:F$last)")
            ->setCellValue('G' . $i, "=IF(E$i=0, IF(F$i=0, 0, 0), (F$i/E$i-1))")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=SUM(I$x:I$last)")
            ->setCellValue('J' . $i, "=IF(H$i=0, IF(I$i=0, 0, 0), (I$i/H$i-1))")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=SUM(L$x:L$last)")
            ->setCellValue('M' . $i, "=IF(K$i=0, IF(L$i=0, 0, 0), (L$i/K$i-1))")
            ->setCellValue('N' . $i, "=SUM(N$x:N$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':N' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('D' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('H' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('K' . $x . ':L' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':G' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':J' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('M' . $x . ':N' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN AREA */


        /* START BERDASARKAN KOTA */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(3);
        $spreadsheet->getActiveSheet()->setTitle('City');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:O1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:O2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:O3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(3)
            ->setCellValue('A1', "Sales Performance By City" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'KOTA')
            ->setCellValue('C' . $h, 'AREA')
            ->setCellValue('D' . $h, 'PULAU')
            ->setCellValue('E' . $h, 'OB')
            ->setCellValue('F' . $h, 'OA')
            ->setCellValue('F' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('G' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('H' . $h2, '%')
            ->setCellValue('I' . $h, 'SALES QTY (Unit)')
            ->setCellValue('I' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('J' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('K' . $h2, '%')
            ->setCellValue('L' . $h, 'NET SALES (Rp)')
            ->setCellValue('L' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('M' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('N' . $h2, '%')
            ->setCellValue('O' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:D$h2");
        $spreadsheet->getActiveSheet()->mergeCells("E$h:E$h2");
        $spreadsheet->getActiveSheet()->mergeCells("O$h:O$h2");
        $spreadsheet->getActiveSheet()->mergeCells("F$h:H$h");
        $spreadsheet->getActiveSheet()->mergeCells("I$h:K$h");
        $spreadsheet->getActiveSheet()->mergeCells("L$h:N$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:O4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':O' . $h2);
        $query = $this->mmaster->get_sales_performance_kota($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(3)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_city_name)
                ->setCellValue('C' . $i, $row->e_area_name)
                ->setCellValue('D' . $i, $row->e_area_island)
                ->setCellValue('E' . $i, $row->ob)
                ->setCellValue('F' . $i, $row->prev_oa)
                ->setCellValue('G' . $i, $row->oa)
                ->setCellValue('H' . $i, $row->p_oa  / 100)
                ->setCellValue('I' . $i, $row->prev_qty)
                ->setCellValue('J' . $i, $row->qty)
                ->setCellValue('K' . $i, $row->p_qty  / 100)
                ->setCellValue('L' . $i, $row->prev_nett)
                ->setCellValue('M' . $i, $row->nett)
                ->setCellValue('N' . $i, $row->p_nett  / 100)
                ->setCellValue('O' . $i, $row->p_ctr  / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':O' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(3)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('D' . $i, 'TOTAL')
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=SUM(F$x:F$last)")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=IF(F$i=0, IF(G$i=0, 0, 0), (G$i/F$i-1))")
            ->setCellValue('I' . $i, "=SUM(I$x:I$last)")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=IF(I$i=0, IF(J$i=0, 0, 0), (J$i/I$i-1))")
            ->setCellValue('L' . $i, "=SUM(L$x:L$last)")
            ->setCellValue('M' . $i, "=SUM(M$x:M$last)")
            ->setCellValue('N' . $i, "=IF(L$i=0, IF(M$i=0, 0, 0), (M$i/L$i-1))")
            ->setCellValue('O' . $i, "=SUM(O$x:O$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':O' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('E' . $x . ':G' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':J' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('L' . $x . ':M' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('H' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('K' . $x . ':K' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('N' . $x . ':O' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN KOTA */


        /* START BERDASARKAN SALES */
        /* END BERDASARKAN SALES */


        /* START BERDASARKAN KECENDERUNGAN TOKO PERITEM */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(4);
        $spreadsheet->getActiveSheet()->setTitle('Trend Toko Per Item');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:P1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:P2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:P3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(4)
            ->setCellValue('A1', "Sales Performance By Trend Toko Per Item" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'AREA')
            ->setCellValue('C' . $h, 'KODELANG')
            ->setCellValue('D' . $h, 'NAMA PELANGGAN')
            ->setCellValue('E' . $h, 'KODE BARANG')
            ->setCellValue('F' . $h, 'NAMA BARANG')
            ->setCellValue('G' . $h, 'OA')
            ->setCellValue('G' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('H' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('I' . $h2, '%')
            ->setCellValue('J' . $h, 'SALES QTY (Unit)')
            ->setCellValue('J' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('K' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('L' . $h2, '%')
            ->setCellValue('M' . $h, 'NET SALES (Rp)')
            ->setCellValue('M' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('N' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('O' . $h2, '%')
            ->setCellValue('P' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:D$h2");
        $spreadsheet->getActiveSheet()->mergeCells("E$h:E$h2");
        $spreadsheet->getActiveSheet()->mergeCells("F$h:F$h2");
        $spreadsheet->getActiveSheet()->mergeCells("P$h:P$h2");
        $spreadsheet->getActiveSheet()->mergeCells("G$h:H$h");
        $spreadsheet->getActiveSheet()->mergeCells("J$h:L$h");
        $spreadsheet->getActiveSheet()->mergeCells("M$h:O$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:P4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':P' . $h2);
        $query = $this->mmaster->get_sales_performance_kecenderungan_toko_peritem($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(4)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_area_name)
                ->setCellValue('C' . $i, $row->i_customer_id)
                ->setCellValue('D' . $i, $row->e_customer_name)
                ->setCellValue('E' . $i, $row->i_product_id)
                ->setCellValue('F' . $i, $row->e_product_name)
                ->setCellValue('G' . $i, $row->prev_oa)
                ->setCellValue('H' . $i, $row->oa)
                ->setCellValue('I' . $i, $row->p_oa  / 100)
                ->setCellValue('J' . $i, $row->prev_qty)
                ->setCellValue('K' . $i, $row->qty)
                ->setCellValue('L' . $i, $row->p_qty  / 100)
                ->setCellValue('M' . $i, $row->prev_nett)
                ->setCellValue('N' . $i, $row->nett)
                ->setCellValue('O' . $i, $row->p_nett  / 100)
                ->setCellValue('P' . $i, $row->p_ctr  / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':P' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(4)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('F' . $i, 'TOTAL')
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=IF(G$i=0, IF(H$i=0, 0, 0), (H$i/G$i-1))")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=IF(J$i=0, IF(K$i=0, 0, 0), (K$i/J$i-1))")
            ->setCellValue('M' . $i, "=SUM(M$x:M$last)")
            ->setCellValue('N' . $i, "=SUM(N$x:N$last)")
            ->setCellValue('O' . $i, "=IF(M$i=0, IF(N$i=0, 0, 0), (N$i/M$i-1))")
            ->setCellValue('P' . $i, "=SUM(P$x:P$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':P' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':K' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('M' . $x . ':N' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('L' . $x . ':L' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('O' . $x . ':P' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN KECENDERUNGAN TOKO PERITEM */


        /* START BERDASARKAN KECENDERUNGAN TOKO */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(5);
        $spreadsheet->getActiveSheet()->setTitle('Trend Toko');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:N1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:N2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:N3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(5)
            ->setCellValue('A1', "Sales Performance By Trend Toko" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'AREA')
            ->setCellValue('C' . $h, 'KODELANG')
            ->setCellValue('D' . $h, 'NAMA PELANGGAN')
            ->setCellValue('E' . $h, 'OA')
            ->setCellValue('E' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('F' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('G' . $h2, '%')
            ->setCellValue('H' . $h, 'SALES QTY (Unit)')
            ->setCellValue('H' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('I' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('J' . $h2, '%')
            ->setCellValue('K' . $h, 'NET SALES (Rp)')
            ->setCellValue('K' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('L' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('M' . $h2, '%')
            ->setCellValue('N' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:D$h2");
        $spreadsheet->getActiveSheet()->mergeCells("N$h:N$h2");
        $spreadsheet->getActiveSheet()->mergeCells("E$h:G$h");
        $spreadsheet->getActiveSheet()->mergeCells("H$h:J$h");
        $spreadsheet->getActiveSheet()->mergeCells("K$h:M$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:N4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':N' . $h2);
        $query = $this->mmaster->get_sales_performance_kecenderungan_toko($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(5)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_area_name)
                ->setCellValue('C' . $i, $row->i_customer_id)
                ->setCellValue('D' . $i, $row->e_customer_name)
                ->setCellValue('E' . $i, $row->prev_oa)
                ->setCellValue('F' . $i, $row->oa)
                ->setCellValue('G' . $i, $row->p_oa  / 100)
                ->setCellValue('H' . $i, $row->prev_qty)
                ->setCellValue('I' . $i, $row->qty)
                ->setCellValue('J' . $i, $row->p_qty  / 100)
                ->setCellValue('K' . $i, $row->prev_nett)
                ->setCellValue('L' . $i, $row->nett)
                ->setCellValue('M' . $i, $row->p_nett  / 100)
                ->setCellValue('N' . $i, $row->p_ctr  / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':N' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(5)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('D' . $i, 'TOTAL')
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=SUM(F$x:F$last)")
            ->setCellValue('G' . $i, "=IF(E$i=0, IF(F$i=0, 0, 0), (F$i/E$i-1))")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=SUM(I$x:I$last)")
            ->setCellValue('J' . $i, "=IF(H$i=0, IF(I$i=0, 0, 0), (I$i/H$i-1))")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=SUM(L$x:L$last)")
            ->setCellValue('M' . $i, "=IF(K$i=0, IF(L$i=0, 0, 0), (L$i/K$i-1))")
            ->setCellValue('N' . $i, "=SUM(N$x:N$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':N' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('E' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('H' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('K' . $x . ':L' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':G' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':J' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('M' . $x . ':N' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN KECENDERUNGAN TOKO */


        /* START BERDASARKAN KLASIFIKASI TOKO */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(6);
        $spreadsheet->getActiveSheet()->setTitle('Klasifikasi Outlet');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:M1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:M2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:M3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(6)
            ->setCellValue('A1', "Sales Performance By Klasifikasi Outlet" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'KLASIFIKASI TOKO')
            ->setCellValue('C' . $h, 'OB')
            ->setCellValue('D' . $h, 'OA')
            ->setCellValue('D' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('E' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('F' . $h2, '%')
            ->setCellValue('G' . $h, 'SALES QTY (Unit)')
            ->setCellValue('G' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('H' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('I' . $h2, '%')
            ->setCellValue('J' . $h, 'NET SALES (Rp)')
            ->setCellValue('J' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('K' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('L' . $h2, '%')
            ->setCellValue('M' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("M$h:M$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:F$h");
        $spreadsheet->getActiveSheet()->mergeCells("G$h:I$h");
        $spreadsheet->getActiveSheet()->mergeCells("J$h:L$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':M' . $h2);
        $query = $this->mmaster->get_sales_performance_klasifikasi_toko($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(6)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_customer_typename)
                ->setCellValue('C' . $i, $row->ob)
                ->setCellValue('D' . $i, $row->prev_oa)
                ->setCellValue('E' . $i, $row->oa)
                ->setCellValue('F' . $i, $row->p_oa  / 100)
                ->setCellValue('G' . $i, $row->prev_qty)
                ->setCellValue('H' . $i, $row->qty)
                ->setCellValue('I' . $i, $row->p_qty  / 100)
                ->setCellValue('J' . $i, $row->prev_nett)
                ->setCellValue('K' . $i, $row->nett)
                ->setCellValue('L' . $i, $row->p_nett  / 100)
                ->setCellValue('M' . $i, $row->p_ctr  / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':M' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(6)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'TOTAL')
            ->setCellValue('C' . $i, "=SUM(C$x:C$last)")
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=IF(D$i=0, IF(E$i=0, 0, 0), (E$i/D$i-1))")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=IF(G$i=0, IF(H$i=0, 0, 0), (H$i/G$i-1))")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=IF(J$i=0, IF(K$i=0, 0, 0), (K$i/J$i-1))")
            ->setCellValue('M' . $i, "=SUM(M$x:M$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':M' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':E' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':K' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('L' . $x . ':M' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN KLASIFIKASI TOKO */


        /* START BERDASARKAN BULANAN */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(7);
        $spreadsheet->getActiveSheet()->setTitle('Monthly');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:M1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:M2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:M3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(7)
            ->setCellValue('A1', "Sales Performance By Monthly" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'PERIODE')
            ->setCellValue('C' . $h, 'OB')
            ->setCellValue('D' . $h, 'OA')
            ->setCellValue('D' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('E' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('F' . $h2, '%')
            ->setCellValue('G' . $h, 'SALES QTY (Unit)')
            ->setCellValue('G' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('H' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('I' . $h2, '%')
            ->setCellValue('J' . $h, 'NET SALES (Rp)')
            ->setCellValue('J' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('K' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('L' . $h2, '%')
            ->setCellValue('M' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("M$h:M$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:F$h");
        $spreadsheet->getActiveSheet()->mergeCells("G$h:I$h");
        $spreadsheet->getActiveSheet()->mergeCells("J$h:L$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':M' . $h2);
        $query = $this->mmaster->get_sales_performance_bulanan($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(7)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_periode)
                ->setCellValue('C' . $i, $row->ob)
                ->setCellValue('D' . $i, $row->prev_oa)
                ->setCellValue('E' . $i, $row->oa)
                ->setCellValue('F' . $i, $row->p_oa  / 100)
                ->setCellValue('G' . $i, $row->prev_qty)
                ->setCellValue('H' . $i, $row->qty)
                ->setCellValue('I' . $i, $row->p_qty  / 100)
                ->setCellValue('J' . $i, $row->prev_nett)
                ->setCellValue('K' . $i, $row->nett)
                ->setCellValue('L' . $i, $row->p_nett  / 100)
                ->setCellValue('M' . $i, $row->p_ctr  / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':M' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(7)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'TOTAL')
            ->setCellValue('C' . $i, "=SUM(C$x:C$last)")
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=IF(D$i=0, IF(E$i=0, 0, 0), (E$i/D$i-1))")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=IF(G$i=0, IF(H$i=0, 0, 0), (H$i/G$i-1))")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=IF(J$i=0, IF(K$i=0, 0, 0), (K$i/J$i-1))")
            ->setCellValue('M' . $i, "=SUM(M$x:M$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':M' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':E' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':K' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('L' . $x . ':M' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN BULANAN */


        /* START BERDASARKAN MEREK */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(8);
        $spreadsheet->getActiveSheet()->setTitle('Brand');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:M1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:M2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:M3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(8)
            ->setCellValue('A1', "Sales Performance By Brand" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'BRAND')
            ->setCellValue('C' . $h, 'OB')
            ->setCellValue('D' . $h, 'OA')
            ->setCellValue('D' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('E' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('F' . $h2, '%')
            ->setCellValue('G' . $h, 'SALES QTY (Unit)')
            ->setCellValue('G' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('H' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('I' . $h2, '%')
            ->setCellValue('J' . $h, 'NET SALES (Rp)')
            ->setCellValue('J' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('K' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('L' . $h2, '%')
            ->setCellValue('M' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("M$h:M$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:F$h");
        $spreadsheet->getActiveSheet()->mergeCells("G$h:I$h");
        $spreadsheet->getActiveSheet()->mergeCells("J$h:L$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':M' . $h2);
        $query = $this->mmaster->get_sales_performance_merek($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(8)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_product_groupname)
                ->setCellValue('C' . $i, $row->ob)
                ->setCellValue('D' . $i, $row->prev_oa)
                ->setCellValue('E' . $i, $row->oa)
                ->setCellValue('F' . $i, $row->p_oa  / 100)
                ->setCellValue('G' . $i, $row->prev_qty)
                ->setCellValue('H' . $i, $row->qty)
                ->setCellValue('I' . $i, $row->p_qty  / 100)
                ->setCellValue('J' . $i, $row->prev_nett)
                ->setCellValue('K' . $i, $row->nett)
                ->setCellValue('L' . $i, $row->p_nett  / 100)
                ->setCellValue('M' . $i, $row->p_ctr  / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':M' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(8)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'TOTAL')
            ->setCellValue('C' . $i, "=SUM(C$x:C$last)")
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=IF(D$i=0, IF(E$i=0, 0, 0), (E$i/D$i-1))")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=IF(G$i=0, IF(H$i=0, 0, 0), (H$i/G$i-1))")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=IF(J$i=0, IF(K$i=0, 0, 0), (K$i/J$i-1))")
            ->setCellValue('M' . $i, "=SUM(M$x:M$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':M' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':E' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':K' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('L' . $x . ':M' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN MEREK */


        /* START BERDASARKAN KATEGORI */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(9);
        $spreadsheet->getActiveSheet()->setTitle('Category');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:M1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:M2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:M3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(9)
            ->setCellValue('A1', "Sales Performance By Category" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'KATEGORI')
            ->setCellValue('C' . $h, 'OB')
            ->setCellValue('D' . $h, 'OA')
            ->setCellValue('D' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('E' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('F' . $h2, '%')
            ->setCellValue('G' . $h, 'SALES QTY (Unit)')
            ->setCellValue('G' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('H' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('I' . $h2, '%')
            ->setCellValue('J' . $h, 'NET SALES (Rp)')
            ->setCellValue('J' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('K' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('L' . $h2, '%')
            ->setCellValue('M' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("M$h:M$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:F$h");
        $spreadsheet->getActiveSheet()->mergeCells("G$h:I$h");
        $spreadsheet->getActiveSheet()->mergeCells("J$h:L$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':M' . $h2);
        $query = $this->mmaster->get_sales_performance_kategori($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(9)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_product_categoryname)
                ->setCellValue('C' . $i, $row->ob)
                ->setCellValue('D' . $i, $row->prev_oa)
                ->setCellValue('E' . $i, $row->oa)
                ->setCellValue('F' . $i, $row->p_oa  / 100)
                ->setCellValue('G' . $i, $row->prev_qty)
                ->setCellValue('H' . $i, $row->qty)
                ->setCellValue('I' . $i, $row->p_qty  / 100)
                ->setCellValue('J' . $i, $row->prev_nett)
                ->setCellValue('K' . $i, $row->nett)
                ->setCellValue('L' . $i, $row->p_nett  / 100)
                ->setCellValue('M' . $i, $row->p_ctr  / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':M' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(9)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'TOTAL')
            ->setCellValue('C' . $i, "=SUM(C$x:C$last)")
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=IF(D$i=0, IF(E$i=0, 0, 0), (E$i/D$i-1))")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=IF(G$i=0, IF(H$i=0, 0, 0), (H$i/G$i-1))")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=IF(J$i=0, IF(K$i=0, 0, 0), (K$i/J$i-1))")
            ->setCellValue('M' . $i, "=SUM(M$x:M$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':M' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('C' . $x . ':E' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':K' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('L' . $x . ':M' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN KATEGORI */


        /* START BERDASARKAN BARANG */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(10);
        $spreadsheet->getActiveSheet()->setTitle('Product');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:N1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:N2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:N3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(10)
            ->setCellValue('A1', "Sales Performance By Item Product" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'KODE BARANG')
            ->setCellValue('C' . $h, 'NAMA BARANG')
            ->setCellValue('D' . $h, 'OB')
            ->setCellValue('E' . $h, 'OA')
            ->setCellValue('E' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('F' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('G' . $h2, '%')
            ->setCellValue('H' . $h, 'SALES QTY (Unit)')
            ->setCellValue('H' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('I' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('J' . $h2, '%')
            ->setCellValue('K' . $h, 'NET SALES (Rp)')
            ->setCellValue('K' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('L' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('M' . $h2, '%')
            ->setCellValue('N' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:D$h2");
        $spreadsheet->getActiveSheet()->mergeCells("N$h:N$h2");
        $spreadsheet->getActiveSheet()->mergeCells("E$h:G$h");
        $spreadsheet->getActiveSheet()->mergeCells("H$h:J$h");
        $spreadsheet->getActiveSheet()->mergeCells("K$h:M$h");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:N4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':N' . $h2);
        $query = $this->mmaster->get_sales_performance_barang($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(10)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->i_product_id)
                ->setCellValue('C' . $i, $row->e_product_name)
                ->setCellValue('D' . $i, $row->ob)
                ->setCellValue('E' . $i, $row->prev_oa)
                ->setCellValue('F' . $i, $row->oa)
                ->setCellValue('G' . $i, $row->p_oa / 100)
                ->setCellValue('H' . $i, $row->prev_qty)
                ->setCellValue('I' . $i, $row->qty)
                ->setCellValue('J' . $i, $row->p_qty / 100)
                ->setCellValue('K' . $i, $row->prev_nett)
                ->setCellValue('L' . $i, $row->nett)
                ->setCellValue('M' . $i, $row->p_nett / 100)
                ->setCellValue('N' . $i, $row->p_ctr / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':N' . $i);
            $i++;
            $nomor++;
        }

        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(10)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('C' . $i, 'TOTAL')
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=SUM(F$x:F$last)")
            ->setCellValue('G' . $i, "=IF(E$i=0, IF(F$i=0, 0, 0), (F$i/E$i-1))")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=SUM(I$x:I$last)")
            ->setCellValue('J' . $i, "=IF(H$i=0, IF(I$i=0, 0, 0), (I$i/H$i-1))")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=SUM(L$x:L$last)")
            ->setCellValue('M' . $i, "=IF(K$i=0, IF(L$i=0, 0, 0), (L$i/K$i-1))")
            ->setCellValue('N' . $i, "=SUM(N$x:N$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':N' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('D' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('H' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('K' . $x . ':L' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':G' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':J' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('M' . $x . ':N' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN BARANG */


        /* START BERDASARKAN SPB vs SJ Nasional */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(11);
        $spreadsheet->getActiveSheet()->setTitle('SPB vs SJ Nasional');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:S1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:S2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:S3");
        $spreadsheet->setActiveSheetIndex(11)
            ->setCellValue('A1', "SPB Vs SJ Nasional" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Customer')
            ->setCellValue('C5', 'Status')
            ->setCellValue('D5', 'Area')
            ->setCellValue('E5', 'Kota')
            ->setCellValue('F5', 'No. SPB')
            ->setCellValue('G5', 'Tgl. SPB')
            ->setCellValue('H5', 'Tgl. App Sls')
            ->setCellValue('I5', 'Tgl. App AR')
            ->setCellValue('J5', 'SPB ~ AS')
            ->setCellValue('K5', 'SPB ~ AR')
            ->setCellValue('L5', 'No. SJ')
            ->setCellValue('M5', 'Tgl. SJ')
            ->setCellValue('N5', 'SPB ~ SJ')
            ->setCellValue('O5', 'No. Nota')
            ->setCellValue('P5', 'Tgl. Nota')
            ->setCellValue('Q5', 'SPB ~ Nota')
            ->setCellValue('R5', 'SPB (Rp)')
            ->setCellValue('S5', 'Nota (Rp)');


        // dynamic header
        $index = 0;
        $init_ranges = [];
        $last_range = 'S';

        foreach (range('F', 'ZZ') as $columnID) {
            $init_ranges[] = $columnID;
        }

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $last_range . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:' . $last_range . '3');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $last_range . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $last_range . '3');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:' . $last_range . '5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->get_sales_performance_spb_vs_sj_nasional($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(11)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_customer)
                ->setCellValue('C' . $kolom, $row->status)
                ->setCellValue('D' . $kolom, $row->e_area)
                ->setCellValue('E' . $kolom, $row->e_city_name)
                ->setCellValue('F' . $kolom, $row->i_spb)
                ->setCellValue('G' . $kolom, $row->d_spb)
                ->setCellValue('H' . $kolom, $row->d_approve_sales)
                ->setCellValue('I' . $kolom, $row->d_approve_ar)
                ->setCellValue('J' . $kolom, $row->d_spb_as)
                ->setCellValue('K' . $kolom, $row->d_spb_ar)
                ->setCellValue('L' . $kolom, $row->i_sj)
                ->setCellValue('M' . $kolom, $row->d_sj)
                ->setCellValue('N' . $kolom, $row->d_spb_sj)
                ->setCellValue('O' . $kolom, $row->i_nota)
                ->setCellValue('P' . $kolom, $row->d_nota)
                ->setCellValue('Q' . $kolom, $row->d_spb_nota)
                ->setCellValue('R' . $kolom, $row->v_spb)
                ->setCellValue('S' . $kolom, $row->v_nota);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':' . $last_range . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', $last_range) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("R6:S$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->freezePane('C6');
        /* END BERDASARKAN SPB vs SJ Nasional */


        /* START BERDASARKAN SALES */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(12);
        $spreadsheet->getActiveSheet()->setTitle('Salesman');
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:T1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:T2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:T3");
        $h = 4;
        $h2 = 5;
        $spreadsheet->setActiveSheetIndex(12)
            ->setCellValue('A1', "Sales Performance By Salesman" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'NO')
            ->setCellValue('B' . $h, 'NAMA AREA')
            ->setCellValue('C' . $h, 'NAMA SALES')
            ->setCellValue('D' . $h, 'COLLECTION')
            ->setCellValue('D' . $h2, 'TARGET')
            ->setCellValue('E' . $h2, 'REALISASI')
            ->setCellValue('F' . $h2, '%')
            ->setCellValue('G' . $h, 'SELLING OUT')
            ->setCellValue('G' . $h2, 'TARGET')
            ->setCellValue('H' . $h2, 'REALISASI')
            ->setCellValue('I' . $h2, '%')
            ->setCellValue('J' . $h, 'OB')
            ->setCellValue('K' . $h, 'OA')
            ->setCellValue('K' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('L' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('M' . $h2, '%')
            ->setCellValue('N' . $h, 'SALES QTY (Unit)')
            ->setCellValue('N' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('O' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('P' . $h2, '%')
            ->setCellValue('Q' . $h, 'NET SALES (Rp)')
            ->setCellValue('Q' . $h2, date('Y', strtotime('-1 year', strtotime($date_from))))
            ->setCellValue('R' . $h2, date('Y', strtotime($date_from)))
            ->setCellValue('S' . $h2, '%')
            ->setCellValue('T' . $h, '% CTR NET SALES (Rp)');

        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$h2");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$h2");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$h2");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:F$h");
        $spreadsheet->getActiveSheet()->mergeCells("G$h:I$h");
        $spreadsheet->getActiveSheet()->mergeCells("J$h:J$h2");
        $spreadsheet->getActiveSheet()->mergeCells("K$h:M$h");
        $spreadsheet->getActiveSheet()->mergeCells("N$h:P$h");
        $spreadsheet->getActiveSheet()->mergeCells("Q$h:S$h");
        $spreadsheet->getActiveSheet()->mergeCells("T$h:T$h2");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:T4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':T' . $h2);
        $query = $this->mmaster->get_sales_performance_salesman($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(12)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_area_name)
                ->setCellValue('C' . $i, $row->e_salesman_name)
                ->setCellValue('D' . $i, $row->v_target_coll)
                ->setCellValue('E' . $i, $row->v_real_coll)
                ->setCellValue('F' . $i, $row->p_coll  / 100)
                ->setCellValue('G' . $i, $row->v_target)
                ->setCellValue('H' . $i, $row->v_realisasi)
                ->setCellValue('I' . $i, $row->p_target  / 100)
                ->setCellValue('J' . $i, $row->ob)
                ->setCellValue('K' . $i, $row->prev_oa)
                ->setCellValue('L' . $i, $row->oa)
                ->setCellValue('M' . $i, $row->p_oa / 100)
                ->setCellValue('N' . $i, $row->prev_qty)
                ->setCellValue('O' . $i, $row->qty)
                ->setCellValue('P' . $i, $row->p_qty / 100)
                ->setCellValue('Q' . $i, $row->prev_nett)
                ->setCellValue('R' . $i, $row->nett)
                ->setCellValue('S' . $i, $row->p_nett / 100)
                ->setCellValue('T' . $i, $row->p_ctr / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':T' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(12)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('C' . $i, 'TOTAL')
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=IF(D$i=0, IF(E$i=0, 0, 0), (E$i/D$i-1))")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=IF(G$i=0, IF(H$i=0, 0, 0), (H$i/G$i-1))")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=SUM(L$x:L$last)")
            ->setCellValue('M' . $i, "=IF(K$i=0, IF(L$i=0, 0, 0), (L$i/K$i-1))")
            ->setCellValue('N' . $i, "=SUM(N$x:N$last)")
            ->setCellValue('O' . $i, "=SUM(O$x:O$last)")
            ->setCellValue('P' . $i, "=IF(N$i=0, IF(O$i=0, 0, 0), (O$i/N$i-1))")
            ->setCellValue('Q' . $i, "=SUM(Q$x:Q$last)")
            ->setCellValue('R' . $i, "=SUM(R$x:R$last)")
            ->setCellValue('S' . $i, "=IF(Q$i=0, IF(R$i=0, 0, 0), (R$i/Q$i-1))")
            ->setCellValue('T' . $i, "=SUM(T$x:T$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':T' . $i);
        $spreadsheet->getActiveSheet()
            ->getStyle('D' . $x . ':E' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':L' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':L' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('N' . $x . ':O' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        $spreadsheet->getActiveSheet()
            ->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':I' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('M' . $x . ':M' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('P' . $x . ':P' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('Q' . $x . ':R' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('S' . $x . ':T' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        /* END BERDASARKAN SALES */
    }

    private function sales_report_distributor($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        /*** START SALES BY MONTHLY */
        $spreadsheet->getActiveSheet()->setTitle('BY MONTHLY');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:T1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:T2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:T3");
        $h = 4;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'SALES PERFORMANCE BY MONTHLY' . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'BULAN')
            ->setCellValue('C' . $h, 'Qty Target')
            ->setCellValue('D' . $h, 'Rp Target')
            ->setCellValue('E' . $h, 'Qty FC')
            ->setCellValue('F' . $h, 'Rp FC')
            ->setCellValue('G' . $h, 'Qty SPB')
            ->setCellValue('H' . $h, 'Rp SPB')
            ->setCellValue('I' . $h, 'Qty SJ')
            ->setCellValue('J' . $h, 'Rp SJ')
            ->setCellValue('K' . $h, 'Qty Pending')
            ->setCellValue('L' . $h, 'Rp Pending')
            ->setCellValue('M' . $h, '% SPB to Target')
            ->setCellValue('N' . $h, '% SJ to Target')
            ->setCellValue('O' . $h, '% SPB to FC')
            ->setCellValue('P' . $h, '% SJ to FC')
            ->setCellValue('Q' . $h, '% SJ to SPB')
            ->setCellValue('R' . $h, '% Pending to Target')
            ->setCellValue('S' . $h, '% Pending to FC')
            ->setCellValue('T' . $h, '% Pending to SPB');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:T4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':T' . $h);
        $spreadsheet->getActiveSheet()->freezePane("C" . ($h + 1));
        $query = $this->mmaster->get_sales_performance_monthly($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 5;
        $x = 5;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_periode)
                ->setCellValue('C' . $i, $row->n_target)
                ->setCellValue('D' . $i, $row->v_target)
                ->setCellValue('E' . $i, $row->n_fc)
                ->setCellValue('F' . $i, $row->v_fc)
                ->setCellValue('G' . $i, $row->n_spb)
                ->setCellValue('H' . $i, $row->v_spb)
                ->setCellValue('I' . $i, $row->n_sj)
                ->setCellValue('J' . $i, $row->v_sj)
                ->setCellValue('K' . $i, $row->n_pending)
                ->setCellValue('L' . $i, $row->v_pending)
                ->setCellValue('M' . $i, $row->n_spb_to_target / 100)
                ->setCellValue('N' . $i, $row->n_sj_to_target / 100)
                ->setCellValue('O' . $i, $row->n_spb_to_fc / 100)
                ->setCellValue('P' . $i, $row->n_sj_to_fc / 100)
                ->setCellValue('Q' . $i, $row->n_sj_to_spb / 100)
                ->setCellValue('R' . $i, $row->n_pending_to_target / 100)
                ->setCellValue('S' . $i, $row->n_pending_to_fc / 100)
                ->setCellValue('T' . $i, $row->n_pending_to_spb / 100)
            ;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':T' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'TOTAL')
            ->setCellValue('C' . $i, "=SUM(C$x:C$last)")
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=SUM(F$x:F$last)")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=SUM(I$x:I$last)")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=SUM(L$x:L$last)")
            ->setCellValue('M' . $i, "=IFERROR(G$i/D$i,0)")
            ->setCellValue('N' . $i, "=IFERROR(I$i/D$i,0)")
            ->setCellValue('O' . $i, "=IFERROR(G$i/E$i,0)")
            ->setCellValue('P' . $i, "=IFERROR(I$i/E$i,0)")
            ->setCellValue('Q' . $i, "=IFERROR(I$i/G$i,0)")
            ->setCellValue('R' . $i, "=IFERROR(K$i/C$i,0)")
            ->setCellValue('S' . $i, "=IFERROR(K$i/E$i,0)")
            ->setCellValue('T' . $i, "=IFERROR(K$i/G$i,0)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':T' . $i);
        $spreadsheet->getActiveSheet()->getStyle('C' . $x . ':C' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('D' . $x . ':D' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle('E' . $x . ':E' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('F' . $x . ':F' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle('G' . $x . ':G' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('H' . $x . ':H' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle('I' . $x . ':I' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('J' . $x . ':J' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle('K' . $x . ':K' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('L' . $x . ':L' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('M' . $x . ':T' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        /*** END SALES BY MONTHLY */

        /*** START SALES BY OMSET */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(1);
        $spreadsheet->getActiveSheet()->setTitle('BY OMSET');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:T1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:T2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:T3");
        $h = 4;
        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue('A1', 'SALES PERFORMANCE BY OMSET' . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Customer Name')
            ->setCellValue('C' . $h, 'Qty Target')
            ->setCellValue('D' . $h, 'Rp Target')
            ->setCellValue('E' . $h, 'Qty FC')
            ->setCellValue('F' . $h, 'Rp FC')
            ->setCellValue('G' . $h, 'Qty SPB')
            ->setCellValue('H' . $h, 'Rp SPB')
            ->setCellValue('I' . $h, 'Qty SJ')
            ->setCellValue('J' . $h, 'Rp SJ')
            ->setCellValue('K' . $h, 'Qty Pending')
            ->setCellValue('L' . $h, 'Rp Pending')
            ->setCellValue('M' . $h, '% SPB to Target')
            ->setCellValue('N' . $h, '% SJ to Target')
            ->setCellValue('O' . $h, '% SPB to FC')
            ->setCellValue('P' . $h, '% SJ to FC')
            ->setCellValue('Q' . $h, '% SJ to SPB')
            ->setCellValue('R' . $h, '% Pending to Target')
            ->setCellValue('S' . $h, '% Pending to FC')
            ->setCellValue('T' . $h, '% Pending to SPB');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:T4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':T' . $h);
        $spreadsheet->getActiveSheet()->freezePane("C" . ($h + 1));
        $query = $this->mmaster->get_sales_performance_omset($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 5;
        $x = 5;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_customer_name)
                ->setCellValue('C' . $i, $row->n_target)
                ->setCellValue('D' . $i, $row->v_target)
                ->setCellValue('E' . $i, $row->n_fc)
                ->setCellValue('F' . $i, $row->v_fc)
                ->setCellValue('G' . $i, $row->n_spb)
                ->setCellValue('H' . $i, $row->v_spb)
                ->setCellValue('I' . $i, $row->n_sj)
                ->setCellValue('J' . $i, $row->v_sj)
                ->setCellValue('K' . $i, $row->n_pending)
                ->setCellValue('L' . $i, $row->v_pending)
                ->setCellValue('M' . $i, $row->n_spb_to_target / 100)
                ->setCellValue('N' . $i, $row->n_sj_to_target / 100)
                ->setCellValue('O' . $i, $row->n_spb_to_fc / 100)
                ->setCellValue('P' . $i, $row->n_sj_to_fc / 100)
                ->setCellValue('Q' . $i, $row->n_sj_to_spb / 100)
                ->setCellValue('R' . $i, $row->n_pending_to_target / 100)
                ->setCellValue('S' . $i, $row->n_pending_to_fc / 100)
                ->setCellValue('T' . $i, $row->n_pending_to_spb / 100)
            ;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':T' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(1)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'TOTAL')
            ->setCellValue('C' . $i, "=SUM(C$x:C$last)")
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=SUM(F$x:F$last)")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=SUM(H$x:H$last)")
            ->setCellValue('I' . $i, "=SUM(I$x:I$last)")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=SUM(L$x:L$last)")
            ->setCellValue('M' . $i, "=IFERROR(G$i/D$i,0)")
            ->setCellValue('N' . $i, "=IFERROR(I$i/D$i,0)")
            ->setCellValue('O' . $i, "=IFERROR(G$i/E$i,0)")
            ->setCellValue('P' . $i, "=IFERROR(I$i/E$i,0)")
            ->setCellValue('Q' . $i, "=IFERROR(I$i/G$i,0)")
            ->setCellValue('R' . $i, "=IFERROR(K$i/C$i,0)")
            ->setCellValue('S' . $i, "=IFERROR(K$i/E$i,0)")
            ->setCellValue('T' . $i, "=IFERROR(K$i/G$i,0)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':T' . $i);
        $spreadsheet->getActiveSheet()->getStyle('C' . $x . ':C' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('D' . $x . ':D' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle('E' . $x . ':E' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('F' . $x . ':F' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle('G' . $x . ':G' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('H' . $x . ':H' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle('I' . $x . ':I' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('J' . $x . ':J' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle('K' . $x . ':K' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        $spreadsheet->getActiveSheet()->getStyle('L' . $x . ':L' . $i)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('M' . $x . ':T' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        /*** END SALES BY OMSET */

        /*** START SALES BY CUSTOMER */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(2);
        $spreadsheet->getActiveSheet()->setTitle('BY CUSTOMER');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:AA1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:AA2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:AA3");
        $h = 4;
        $hh = 5;
        $hhh = 6;
        $now = format_Y($date_from);
        $last = $now - 1;
        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:N$h");
        $spreadsheet->getActiveSheet()->mergeCells("C$hh:E$hh");
        $spreadsheet->getActiveSheet()->mergeCells("F$hh:H$hh");
        $spreadsheet->getActiveSheet()->mergeCells("I$hh:K$hh");
        $spreadsheet->getActiveSheet()->mergeCells("L$hh:N$hh");
        $spreadsheet->getActiveSheet()->mergeCells("O$hh:Q$hh");
        $spreadsheet->getActiveSheet()->mergeCells("R$hh:T$hh");
        $spreadsheet->getActiveSheet()->mergeCells("U$hh:W$hh");
        $spreadsheet->getActiveSheet()->mergeCells("X$hh:Z$hh");
        $spreadsheet->getActiveSheet()->mergeCells("O$h:Z$h");
        $spreadsheet->getActiveSheet()->mergeCells("AA$h:AA$hhh");
        $spreadsheet->setActiveSheetIndex(2)
            ->setCellValue('A1', 'SALES PERFORMANCE BY CUSTOMER' . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Customer Name')
            ->setCellValue('C' . $h, 'Sales Qty (Unit)')
            ->setCellValue('C' . $hh, 'FORECAST')
            ->setCellValue('C' . $hhh, $last)
            ->setCellValue('D' . $hhh, $now)
            ->setCellValue('E' . $hhh, 'Growth')
            ->setCellValue('F' . $hh, 'SPB')
            ->setCellValue('F' . $hhh, $last)
            ->setCellValue('G' . $hhh, $now)
            ->setCellValue('H' . $hhh, 'Growth')
            ->setCellValue('I' . $hh, 'SJ')
            ->setCellValue('I' . $hhh, $last)
            ->setCellValue('J' . $hhh, $now)
            ->setCellValue('K' . $hhh, 'Growth')
            ->setCellValue('L' . $hh, 'PENDING')
            ->setCellValue('L' . $hhh, $last)
            ->setCellValue('M' . $hhh, $now)
            ->setCellValue('N' . $hhh, 'Growth')
            ->setCellValue('O' . $h, 'Net Sales (Rp)')
            ->setCellValue('O' . $hh, 'FORECAST')
            ->setCellValue('O' . $hhh, $last)
            ->setCellValue('P' . $hhh, $now)
            ->setCellValue('Q' . $hhh, 'Growth')
            ->setCellValue('R' . $hh, 'SPB')
            ->setCellValue('R' . $hhh, $last)
            ->setCellValue('S' . $hhh, $now)
            ->setCellValue('T' . $hhh, 'Growth')
            ->setCellValue('U' . $hh, 'SJ')
            ->setCellValue('U' . $hhh, $last)
            ->setCellValue('V' . $hhh, $now)
            ->setCellValue('W' . $hhh, 'Growth')
            ->setCellValue('X' . $hh, 'PENDING')
            ->setCellValue('X' . $hhh, $last)
            ->setCellValue('Y' . $hhh, $now)
            ->setCellValue('Z' . $hhh, 'Growth')
            ->setCellValue('AA' . $h, '% Ctr Net Sales (Rp)');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:AA4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':AA' . $hhh);
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':AA' . $hhh)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->freezePane("C" . ($hhh + 1));
        $query = $this->mmaster->get_sales_performance_customer($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 7;
        $x = 7;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(2)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_customer_name)
                ->setCellValue('C' . $i, $row->n_fc_last)
                ->setCellValue('D' . $i, $row->n_fc_now)
                ->setCellValue('E' . $i, $row->n_growth_fc / 100)
                ->setCellValue('F' . $i, $row->n_spb_last)
                ->setCellValue('G' . $i, $row->n_spb_now)
                ->setCellValue('H' . $i, $row->n_growth_spb / 100)
                ->setCellValue('I' . $i, $row->n_sj_last)
                ->setCellValue('J' . $i, $row->n_sj_now)
                ->setCellValue('K' . $i, $row->n_growth_sj / 100)
                ->setCellValue('L' . $i, $row->n_pending_last)
                ->setCellValue('M' . $i, $row->n_pending_now)
                ->setCellValue('N' . $i, $row->n_growth_pending / 100)
                ->setCellValue('O' . $i, $row->v_fc_last)
                ->setCellValue('P' . $i, $row->v_fc_now)
                ->setCellValue('Q' . $i, $row->v_growth_fc / 100)
                ->setCellValue('R' . $i, $row->v_spb_last)
                ->setCellValue('S' . $i, $row->v_spb_now)
                ->setCellValue('T' . $i, $row->v_growth_spb / 100)
                ->setCellValue('U' . $i, $row->v_sj_last)
                ->setCellValue('V' . $i, $row->v_sj_now)
                ->setCellValue('W' . $i, $row->v_growth_sj / 100)
                ->setCellValue('X' . $i, $row->v_pending_last)
                ->setCellValue('Y' . $i, $row->v_pending_now)
                ->setCellValue('Z' . $i, $row->v_growth_pending / 100)
                ->setCellValue('AA' . $i, $row->net / 100)
            ;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':AA' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(2)->setCellValue('A' . $i, '#')->setCellValue('B' . $i, 'TOTAL');
        $column_sum = ['C', 'D', 'F', 'G', 'I', 'J', 'L', 'M', 'O', 'P', 'R', 'S', 'U', 'V', 'X', 'Y'];
        foreach ($column_sum as $column) {
            $spreadsheet->setActiveSheetIndex(2)->setCellValue($column . $i, "=SUM(" . $column . $x . ":" . $column . $last . ")");
        }
        $spreadsheet->setActiveSheetIndex(2)->setCellValue("E$i", "=IFERROR((D$i/C$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(2)->setCellValue("H$i", "=IFERROR((G$i/F$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(2)->setCellValue("K$i", "=IFERROR((J$i/I$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(2)->setCellValue("N$i", "=IFERROR((M$i/L$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(2)->setCellValue("Q$i", "=IFERROR((P$i/O$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(2)->setCellValue("T$i", "=IFERROR((S$i/R$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(2)->setCellValue("W$i", "=IFERROR((V$i/U$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(2)->setCellValue("Z$i", "=IFERROR((Y$i/X$i)-1,0)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':AA' . $i);
        $column_percen = ['E', 'H', 'K', 'N', 'Q', 'T', 'W', 'Z', 'AA'];
        foreach ($column_percen as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        }
        $column_qty = ['C', 'D', 'F', 'G', 'I', 'J', 'L', 'M'];
        foreach ($column_qty as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        }
        $column_rp = ['O', 'P', 'R', 'S', 'U', 'V', 'X', 'Y'];
        foreach ($column_rp as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        /*** END SALES BY CUSTOMER */

        /*** START SALES BY ITEM */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(3);
        $spreadsheet->getActiveSheet()->setTitle('BY ITEM PRODUCT');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:AB1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:AB2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:AB3");
        $h = 4;
        $hh = 5;
        $hhh = 6;
        $now = format_Y($date_from);
        $last = $now - 1;
        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:O$h");
        $spreadsheet->getActiveSheet()->mergeCells("D$hh:F$hh");
        $spreadsheet->getActiveSheet()->mergeCells("G$hh:I$hh");
        $spreadsheet->getActiveSheet()->mergeCells("J$hh:L$hh");
        $spreadsheet->getActiveSheet()->mergeCells("M$hh:O$hh");
        $spreadsheet->getActiveSheet()->mergeCells("P$hh:R$hh");
        $spreadsheet->getActiveSheet()->mergeCells("S$hh:U$hh");
        $spreadsheet->getActiveSheet()->mergeCells("V$hh:X$hh");
        $spreadsheet->getActiveSheet()->mergeCells("Y$hh:AA$hh");
        $spreadsheet->getActiveSheet()->mergeCells("P$h:AA$h");
        $spreadsheet->getActiveSheet()->mergeCells("AB$h:AB$hhh");
        $spreadsheet->setActiveSheetIndex(3)
            ->setCellValue('A1', 'SALES PERFORMANCE BY ITEM PRODUCT' . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Kode')
            ->setCellValue('C' . $h, 'Nama Barang')
            ->setCellValue('D' . $h, 'Sales Qty (Unit)')
            ->setCellValue('D' . $hh, 'FORECAST')
            ->setCellValue('D' . $hhh, $last)
            ->setCellValue('E' . $hhh, $now)
            ->setCellValue('F' . $hhh, 'Growth')
            ->setCellValue('G' . $hh, 'SPB')
            ->setCellValue('G' . $hhh, $last)
            ->setCellValue('H' . $hhh, $now)
            ->setCellValue('I' . $hhh, 'Growth')
            ->setCellValue('J' . $hh, 'SJ')
            ->setCellValue('J' . $hhh, $last)
            ->setCellValue('K' . $hhh, $now)
            ->setCellValue('L' . $hhh, 'Growth')
            ->setCellValue('M' . $hh, 'PENDING')
            ->setCellValue('M' . $hhh, $last)
            ->setCellValue('N' . $hhh, $now)
            ->setCellValue('O' . $hhh, 'Growth')
            ->setCellValue('P' . $h, 'Net Sales (Rp)')
            ->setCellValue('P' . $hh, 'FORECAST')
            ->setCellValue('P' . $hhh, $last)
            ->setCellValue('Q' . $hhh, $now)
            ->setCellValue('R' . $hhh, 'Growth')
            ->setCellValue('S' . $hh, 'SPB')
            ->setCellValue('S' . $hhh, $last)
            ->setCellValue('T' . $hhh, $now)
            ->setCellValue('U' . $hhh, 'Growth')
            ->setCellValue('V' . $hh, 'SJ')
            ->setCellValue('V' . $hhh, $last)
            ->setCellValue('W' . $hhh, $now)
            ->setCellValue('X' . $hhh, 'Growth')
            ->setCellValue('Y' . $hh, 'PENDING')
            ->setCellValue('Y' . $hhh, $last)
            ->setCellValue('Z' . $hhh, $now)
            ->setCellValue('AA' . $hhh, 'Growth')
            ->setCellValue('AB' . $h, '% Ctr Net Sales (Rp)');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:AB4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':AB' . $hhh);
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':AB' . $hhh)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->freezePane("D" . ($hhh + 1));
        $query = $this->mmaster->get_sales_performance_item($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 7;
        $x = 7;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(3)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->i_product_base)
                ->setCellValue('C' . $i, $row->e_product_basename)
                ->setCellValue('D' . $i, $row->n_fc_last)
                ->setCellValue('E' . $i, $row->n_fc_now)
                ->setCellValue('F' . $i, $row->n_growth_fc / 100)
                ->setCellValue('G' . $i, $row->n_spb_last)
                ->setCellValue('H' . $i, $row->n_spb_now)
                ->setCellValue('I' . $i, $row->n_growth_spb / 100)
                ->setCellValue('J' . $i, $row->n_sj_last)
                ->setCellValue('K' . $i, $row->n_sj_now)
                ->setCellValue('L' . $i, $row->n_growth_sj / 100)
                ->setCellValue('M' . $i, $row->n_pending_last)
                ->setCellValue('N' . $i, $row->n_pending_now)
                ->setCellValue('O' . $i, $row->n_growth_pending / 100)
                ->setCellValue('P' . $i, $row->v_fc_last)
                ->setCellValue('Q' . $i, $row->v_fc_now)
                ->setCellValue('R' . $i, $row->v_growth_fc / 100)
                ->setCellValue('S' . $i, $row->v_spb_last)
                ->setCellValue('T' . $i, $row->v_spb_now)
                ->setCellValue('U' . $i, $row->v_growth_spb / 100)
                ->setCellValue('V' . $i, $row->v_sj_last)
                ->setCellValue('W' . $i, $row->v_sj_now)
                ->setCellValue('X' . $i, $row->v_growth_sj / 100)
                ->setCellValue('Y' . $i, $row->v_pending_last)
                ->setCellValue('Z' . $i, $row->v_pending_now)
                ->setCellValue('AA' . $i, $row->v_growth_pending / 100)
                ->setCellValue('AB' . $i, $row->net / 100)
            ;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':AB' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(3)->setCellValue('A' . $i, '#')->setCellValue('C' . $i, 'TOTAL');
        $column_sum = ['D', 'E', 'G', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'S', 'T', 'V', 'W', 'Y', 'Z'];
        foreach ($column_sum as $column) {
            $spreadsheet->setActiveSheetIndex(3)->setCellValue($column . $i, "=SUM(" . $column . $x . ":" . $column . $last . ")");
        }
        $spreadsheet->setActiveSheetIndex(3)->setCellValue("F$i", "=IFERROR((E$i/D$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(3)->setCellValue("I$i", "=IFERROR((H$i/G$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(3)->setCellValue("L$i", "=IFERROR((K$i/J$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(3)->setCellValue("O$i", "=IFERROR((N$i/M$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(3)->setCellValue("R$i", "=IFERROR((Q$i/P$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(3)->setCellValue("U$i", "=IFERROR((T$i/S$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(3)->setCellValue("X$i", "=IFERROR((W$i/V$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(3)->setCellValue("AA$i", "=IFERROR((Z$i/Y$i)-1,0)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':AB' . $i);
        $column_percen = ['F', 'I', 'L', 'O', 'R', 'U', 'X', 'AA', 'AB'];
        foreach ($column_percen as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        }
        $column_qty = ['D', 'E', 'G', 'H', 'J', 'K', 'M', 'N'];
        foreach ($column_qty as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        }
        $column_rp = ['P', 'Q', 'S', 'T', 'V', 'W', 'Y', 'Z'];
        foreach ($column_rp as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        /*** END SALES BY ITEM */

        /*** START SALES BY ITEM CUSTOMER */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(4);
        $spreadsheet->getActiveSheet()->setTitle('BY ITEM PRODUCT CUSTOMER');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:AC1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:AC2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:AC3");
        $h = 4;
        $hh = 5;
        $hhh = 6;
        $now = format_Y($date_from);
        $last = $now - 1;
        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:D$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("E$h:P$h");
        $spreadsheet->getActiveSheet()->mergeCells("E$hh:G$hh");
        $spreadsheet->getActiveSheet()->mergeCells("H$hh:J$hh");
        $spreadsheet->getActiveSheet()->mergeCells("K$hh:M$hh");
        $spreadsheet->getActiveSheet()->mergeCells("N$hh:P$hh");
        $spreadsheet->getActiveSheet()->mergeCells("Q$hh:S$hh");
        $spreadsheet->getActiveSheet()->mergeCells("T$hh:V$hh");
        $spreadsheet->getActiveSheet()->mergeCells("W$hh:Y$hh");
        $spreadsheet->getActiveSheet()->mergeCells("Z$hh:AB$hh");
        $spreadsheet->getActiveSheet()->mergeCells("Q$h:AB$h");
        $spreadsheet->getActiveSheet()->mergeCells("AC$h:AC$hhh");
        $spreadsheet->setActiveSheetIndex(4)
            ->setCellValue('A1', 'SALES PERFORMANCE BY ITEM PRODUCT CUSTOMER' . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Customer Name')
            ->setCellValue('C' . $h, 'Kode')
            ->setCellValue('D' . $h, 'Nama Barang')
            ->setCellValue('E' . $h, 'Sales Qty (Unit)')
            ->setCellValue('E' . $hh, 'FORECAST')
            ->setCellValue('E' . $hhh, $last)
            ->setCellValue('F' . $hhh, $now)
            ->setCellValue('G' . $hhh, 'Growth')
            ->setCellValue('H' . $hh, 'SPB')
            ->setCellValue('H' . $hhh, $last)
            ->setCellValue('I' . $hhh, $now)
            ->setCellValue('J' . $hhh, 'Growth')
            ->setCellValue('K' . $hh, 'SJ')
            ->setCellValue('K' . $hhh, $last)
            ->setCellValue('L' . $hhh, $now)
            ->setCellValue('M' . $hhh, 'Growth')
            ->setCellValue('N' . $hh, 'PENDING')
            ->setCellValue('N' . $hhh, $last)
            ->setCellValue('O' . $hhh, $now)
            ->setCellValue('P' . $hhh, 'Growth')
            ->setCellValue('Q' . $h, 'Net Sales (Rp)')
            ->setCellValue('Q' . $hh, 'FORECAST')
            ->setCellValue('Q' . $hhh, $last)
            ->setCellValue('R' . $hhh, $now)
            ->setCellValue('S' . $hhh, 'Growth')
            ->setCellValue('T' . $hh, 'SPB')
            ->setCellValue('T' . $hhh, $last)
            ->setCellValue('U' . $hhh, $now)
            ->setCellValue('V' . $hhh, 'Growth')
            ->setCellValue('W' . $hh, 'SJ')
            ->setCellValue('W' . $hhh, $last)
            ->setCellValue('X' . $hhh, $now)
            ->setCellValue('Y' . $hhh, 'Growth')
            ->setCellValue('Z' . $hh, 'PENDING')
            ->setCellValue('Z' . $hhh, $last)
            ->setCellValue('AA' . $hhh, $now)
            ->setCellValue('AB' . $hhh, 'Growth')
            ->setCellValue('AC' . $h, '% Ctr Net Sales (Rp)');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:AC4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':AC' . $hhh);
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':AC' . $hhh)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->freezePane("E" . ($hhh + 1));
        $query = $this->mmaster->get_sales_performance_itemcustomer($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 7;
        $x = 7;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(4)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_customer_name)
                ->setCellValue('C' . $i, $row->i_product_base)
                ->setCellValue('D' . $i, $row->e_product_basename)
                ->setCellValue('E' . $i, $row->n_fc_last)
                ->setCellValue('F' . $i, $row->n_fc_now)
                ->setCellValue('G' . $i, $row->n_growth_fc / 100)
                ->setCellValue('H' . $i, $row->n_spb_last)
                ->setCellValue('I' . $i, $row->n_spb_now)
                ->setCellValue('J' . $i, $row->n_growth_spb / 100)
                ->setCellValue('K' . $i, $row->n_sj_last)
                ->setCellValue('L' . $i, $row->n_sj_now)
                ->setCellValue('M' . $i, $row->n_growth_sj / 100)
                ->setCellValue('N' . $i, $row->n_pending_last)
                ->setCellValue('O' . $i, $row->n_pending_now)
                ->setCellValue('P' . $i, $row->n_growth_pending / 100)
                ->setCellValue('Q' . $i, $row->v_fc_last)
                ->setCellValue('R' . $i, $row->v_fc_now)
                ->setCellValue('S' . $i, $row->v_growth_fc / 100)
                ->setCellValue('T' . $i, $row->v_spb_last)
                ->setCellValue('U' . $i, $row->v_spb_now)
                ->setCellValue('V' . $i, $row->v_growth_spb / 100)
                ->setCellValue('W' . $i, $row->v_sj_last)
                ->setCellValue('X' . $i, $row->v_sj_now)
                ->setCellValue('Y' . $i, $row->v_growth_sj / 100)
                ->setCellValue('Z' . $i, $row->v_pending_last)
                ->setCellValue('AA' . $i, $row->v_pending_now)
                ->setCellValue('AB' . $i, $row->v_growth_pending / 100)
                ->setCellValue('AC' . $i, $row->net / 100)
            ;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':AC' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(4)->setCellValue('A' . $i, '#')->setCellValue('D' . $i, 'TOTAL');
        $column_sum = ['E', 'F', 'H', 'I', 'K', 'L', 'N', 'O', 'Q', 'R', 'T', 'U', 'W', 'X', 'Z', 'AA'];
        foreach ($column_sum as $column) {
            $spreadsheet->setActiveSheetIndex(4)->setCellValue($column . $i, "=SUM(" . $column . $x . ":" . $column . $last . ")");
        }
        $spreadsheet->setActiveSheetIndex(4)->setCellValue("G$i", "=IFERROR((F$i/E$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(4)->setCellValue("J$i", "=IFERROR((I$i/H$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(4)->setCellValue("M$i", "=IFERROR((L$i/K$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(4)->setCellValue("P$i", "=IFERROR((O$i/N$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(4)->setCellValue("S$i", "=IFERROR((R$i/Q$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(4)->setCellValue("V$i", "=IFERROR((U$i/T$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(4)->setCellValue("Y$i", "=IFERROR((X$i/W$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(4)->setCellValue("AB$i", "=IFERROR((AA$i/Z$i)-1,0)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':AC' . $i);
        $column_percen = ['G', 'J', 'M', 'P', 'S', 'V', 'Y', 'AB', 'AC'];
        foreach ($column_percen as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        }
        $column_qty = ['E', 'F', 'H', 'I', 'K', 'L', 'N', 'O'];
        foreach ($column_qty as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        }
        $column_rp = ['Q', 'R', 'T', 'U', 'W', 'X', 'Z', 'AA'];
        foreach ($column_rp as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        /*** END SALES BY ITEM CUSTOMER */

        /*** START SALES BY ITEM CATEGORY */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(5);
        $spreadsheet->getActiveSheet()->setTitle('BY CATEGORY PRODUCT');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:AC1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:AC2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:AC3");
        $h = 4;
        $hh = 5;
        $hhh = 6;
        $now = format_Y($date_from);
        $last = $now - 1;
        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:C$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("D$h:D$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("E$h:P$h");
        $spreadsheet->getActiveSheet()->mergeCells("E$hh:G$hh");
        $spreadsheet->getActiveSheet()->mergeCells("H$hh:J$hh");
        $spreadsheet->getActiveSheet()->mergeCells("K$hh:M$hh");
        $spreadsheet->getActiveSheet()->mergeCells("N$hh:P$hh");
        $spreadsheet->getActiveSheet()->mergeCells("Q$hh:S$hh");
        $spreadsheet->getActiveSheet()->mergeCells("T$hh:V$hh");
        $spreadsheet->getActiveSheet()->mergeCells("W$hh:Y$hh");
        $spreadsheet->getActiveSheet()->mergeCells("Z$hh:AB$hh");
        $spreadsheet->getActiveSheet()->mergeCells("Q$h:AB$h");
        $spreadsheet->getActiveSheet()->mergeCells("AC$h:AC$hhh");
        $spreadsheet->setActiveSheetIndex(5)
            ->setCellValue('A1', 'SALES PERFORMANCE BY CATEGORY PRODUCT' . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Customer Name')
            ->setCellValue('C' . $h, 'Kode')
            ->setCellValue('D' . $h, 'Nama Barang')
            ->setCellValue('E' . $h, 'Sales Qty (Unit)')
            ->setCellValue('E' . $hh, 'FORECAST')
            ->setCellValue('E' . $hhh, $last)
            ->setCellValue('F' . $hhh, $now)
            ->setCellValue('G' . $hhh, 'Growth')
            ->setCellValue('H' . $hh, 'SPB')
            ->setCellValue('H' . $hhh, $last)
            ->setCellValue('I' . $hhh, $now)
            ->setCellValue('J' . $hhh, 'Growth')
            ->setCellValue('K' . $hh, 'SJ')
            ->setCellValue('K' . $hhh, $last)
            ->setCellValue('L' . $hhh, $now)
            ->setCellValue('M' . $hhh, 'Growth')
            ->setCellValue('N' . $hh, 'PENDING')
            ->setCellValue('N' . $hhh, $last)
            ->setCellValue('O' . $hhh, $now)
            ->setCellValue('P' . $hhh, 'Growth')
            ->setCellValue('Q' . $h, 'Net Sales (Rp)')
            ->setCellValue('Q' . $hh, 'FORECAST')
            ->setCellValue('Q' . $hhh, $last)
            ->setCellValue('R' . $hhh, $now)
            ->setCellValue('S' . $hhh, 'Growth')
            ->setCellValue('T' . $hh, 'SPB')
            ->setCellValue('T' . $hhh, $last)
            ->setCellValue('U' . $hhh, $now)
            ->setCellValue('V' . $hhh, 'Growth')
            ->setCellValue('W' . $hh, 'SJ')
            ->setCellValue('W' . $hhh, $last)
            ->setCellValue('X' . $hhh, $now)
            ->setCellValue('Y' . $hhh, 'Growth')
            ->setCellValue('Z' . $hh, 'PENDING')
            ->setCellValue('Z' . $hhh, $last)
            ->setCellValue('AA' . $hhh, $now)
            ->setCellValue('AB' . $hhh, 'Growth')
            ->setCellValue('AC' . $h, '% Ctr Net Sales (Rp)');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:AC4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':AC' . $hhh);
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':AC' . $hhh)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->freezePane("E" . ($hhh + 1));
        $query = $this->mmaster->get_sales_performance_category($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 7;
        $x = 7;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(5)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_category_name)
                ->setCellValue('C' . $i, $row->i_product_base)
                ->setCellValue('D' . $i, $row->e_product_basename)
                ->setCellValue('E' . $i, $row->n_fc_last)
                ->setCellValue('F' . $i, $row->n_fc_now)
                ->setCellValue('G' . $i, $row->n_growth_fc / 100)
                ->setCellValue('H' . $i, $row->n_spb_last)
                ->setCellValue('I' . $i, $row->n_spb_now)
                ->setCellValue('J' . $i, $row->n_growth_spb / 100)
                ->setCellValue('K' . $i, $row->n_sj_last)
                ->setCellValue('L' . $i, $row->n_sj_now)
                ->setCellValue('M' . $i, $row->n_growth_sj / 100)
                ->setCellValue('N' . $i, $row->n_pending_last)
                ->setCellValue('O' . $i, $row->n_pending_now)
                ->setCellValue('P' . $i, $row->n_growth_pending / 100)
                ->setCellValue('Q' . $i, $row->v_fc_last)
                ->setCellValue('R' . $i, $row->v_fc_now)
                ->setCellValue('S' . $i, $row->v_growth_fc / 100)
                ->setCellValue('T' . $i, $row->v_spb_last)
                ->setCellValue('U' . $i, $row->v_spb_now)
                ->setCellValue('V' . $i, $row->v_growth_spb / 100)
                ->setCellValue('W' . $i, $row->v_sj_last)
                ->setCellValue('X' . $i, $row->v_sj_now)
                ->setCellValue('Y' . $i, $row->v_growth_sj / 100)
                ->setCellValue('Z' . $i, $row->v_pending_last)
                ->setCellValue('AA' . $i, $row->v_pending_now)
                ->setCellValue('AB' . $i, $row->v_growth_pending / 100)
                ->setCellValue('AC' . $i, $row->net / 100)
            ;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':AC' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(5)->setCellValue('A' . $i, '#')->setCellValue('D' . $i, 'TOTAL');
        $column_sum = ['E', 'F', 'H', 'I', 'K', 'L', 'N', 'O', 'Q', 'R', 'T', 'U', 'W', 'X', 'Z', 'AA'];
        foreach ($column_sum as $column) {
            $spreadsheet->setActiveSheetIndex(5)->setCellValue($column . $i, "=SUM(" . $column . $x . ":" . $column . $last . ")");
        }
        $spreadsheet->setActiveSheetIndex(5)->setCellValue("G$i", "=IFERROR((F$i/E$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(5)->setCellValue("J$i", "=IFERROR((I$i/H$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(5)->setCellValue("M$i", "=IFERROR((L$i/K$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(5)->setCellValue("P$i", "=IFERROR((O$i/N$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(5)->setCellValue("S$i", "=IFERROR((R$i/Q$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(5)->setCellValue("V$i", "=IFERROR((U$i/T$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(5)->setCellValue("Y$i", "=IFERROR((X$i/W$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(5)->setCellValue("AB$i", "=IFERROR((AA$i/Z$i)-1,0)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':AC' . $i);
        $column_percen = ['G', 'J', 'M', 'P', 'S', 'V', 'Y', 'AB', 'AC'];
        foreach ($column_percen as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        }
        $column_qty = ['E', 'F', 'H', 'I', 'K', 'L', 'N', 'O'];
        foreach ($column_qty as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        }
        $column_rp = ['Q', 'R', 'T', 'U', 'W', 'X', 'Z', 'AA'];
        foreach ($column_rp as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        /*** END SALES BY ITEM CATEGORY */

        /*** START SALES BY BRAND */
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(6);
        $spreadsheet->getActiveSheet()->setTitle('BY BRAND');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:AA1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:AA2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:AA3");
        $h = 4;
        $hh = 5;
        $hhh = 6;
        $now = format_Y($date_from);
        $last = $now - 1;
        $spreadsheet->getActiveSheet()->mergeCells("A$h:A$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("B$h:B$hhh");
        $spreadsheet->getActiveSheet()->mergeCells("C$h:N$h");
        $spreadsheet->getActiveSheet()->mergeCells("C$hh:E$hh");
        $spreadsheet->getActiveSheet()->mergeCells("F$hh:H$hh");
        $spreadsheet->getActiveSheet()->mergeCells("I$hh:K$hh");
        $spreadsheet->getActiveSheet()->mergeCells("L$hh:N$hh");
        $spreadsheet->getActiveSheet()->mergeCells("O$hh:Q$hh");
        $spreadsheet->getActiveSheet()->mergeCells("R$hh:T$hh");
        $spreadsheet->getActiveSheet()->mergeCells("U$hh:W$hh");
        $spreadsheet->getActiveSheet()->mergeCells("X$hh:Z$hh");
        $spreadsheet->getActiveSheet()->mergeCells("O$h:Z$h");
        $spreadsheet->getActiveSheet()->mergeCells("AA$h:AA$hhh");
        $spreadsheet->setActiveSheetIndex(6)
            ->setCellValue('A1', 'SALES PERFORMANCE BY BRAND' . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Periode : " . format_indo($date_from) . " s/d " . format_indo($date_to))
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Brand Name')
            ->setCellValue('C' . $h, 'Sales Qty (Unit)')
            ->setCellValue('C' . $hh, 'FORECAST')
            ->setCellValue('C' . $hhh, $last)
            ->setCellValue('D' . $hhh, $now)
            ->setCellValue('E' . $hhh, 'Growth')
            ->setCellValue('F' . $hh, 'SPB')
            ->setCellValue('F' . $hhh, $last)
            ->setCellValue('G' . $hhh, $now)
            ->setCellValue('H' . $hhh, 'Growth')
            ->setCellValue('I' . $hh, 'SJ')
            ->setCellValue('I' . $hhh, $last)
            ->setCellValue('J' . $hhh, $now)
            ->setCellValue('K' . $hhh, 'Growth')
            ->setCellValue('L' . $hh, 'PENDING')
            ->setCellValue('L' . $hhh, $last)
            ->setCellValue('M' . $hhh, $now)
            ->setCellValue('N' . $hhh, 'Growth')
            ->setCellValue('O' . $h, 'Net Sales (Rp)')
            ->setCellValue('O' . $hh, 'FORECAST')
            ->setCellValue('O' . $hhh, $last)
            ->setCellValue('P' . $hhh, $now)
            ->setCellValue('Q' . $hhh, 'Growth')
            ->setCellValue('R' . $hh, 'SPB')
            ->setCellValue('R' . $hhh, $last)
            ->setCellValue('S' . $hhh, $now)
            ->setCellValue('T' . $hhh, 'Growth')
            ->setCellValue('U' . $hh, 'SJ')
            ->setCellValue('U' . $hhh, $last)
            ->setCellValue('V' . $hhh, $now)
            ->setCellValue('W' . $hhh, 'Growth')
            ->setCellValue('X' . $hh, 'PENDING')
            ->setCellValue('X' . $hhh, $last)
            ->setCellValue('Y' . $hhh, $now)
            ->setCellValue('Z' . $hhh, 'Growth')
            ->setCellValue('AA' . $h, '% Ctr Net Sales (Rp)');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:AA4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':AA' . $hhh);
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':AA' . $hhh)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->freezePane("C" . ($hhh + 1));
        $query = $this->mmaster->get_sales_performance_brand($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 7;
        $x = 7;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(6)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_brand_name)
                ->setCellValue('C' . $i, $row->n_fc_last)
                ->setCellValue('D' . $i, $row->n_fc_now)
                ->setCellValue('E' . $i, $row->n_growth_fc / 100)
                ->setCellValue('F' . $i, $row->n_spb_last)
                ->setCellValue('G' . $i, $row->n_spb_now)
                ->setCellValue('H' . $i, $row->n_growth_spb / 100)
                ->setCellValue('I' . $i, $row->n_sj_last)
                ->setCellValue('J' . $i, $row->n_sj_now)
                ->setCellValue('K' . $i, $row->n_growth_sj / 100)
                ->setCellValue('L' . $i, $row->n_pending_last)
                ->setCellValue('M' . $i, $row->n_pending_now)
                ->setCellValue('N' . $i, $row->n_growth_pending / 100)
                ->setCellValue('O' . $i, $row->v_fc_last)
                ->setCellValue('P' . $i, $row->v_fc_now)
                ->setCellValue('Q' . $i, $row->v_growth_fc / 100)
                ->setCellValue('R' . $i, $row->v_spb_last)
                ->setCellValue('S' . $i, $row->v_spb_now)
                ->setCellValue('T' . $i, $row->v_growth_spb / 100)
                ->setCellValue('U' . $i, $row->v_sj_last)
                ->setCellValue('V' . $i, $row->v_sj_now)
                ->setCellValue('W' . $i, $row->v_growth_sj / 100)
                ->setCellValue('X' . $i, $row->v_pending_last)
                ->setCellValue('Y' . $i, $row->v_pending_now)
                ->setCellValue('Z' . $i, $row->v_growth_pending / 100)
                ->setCellValue('AA' . $i, $row->net / 100)
            ;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':AA' . $i);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(6)->setCellValue('A' . $i, '#')->setCellValue('B' . $i, 'TOTAL');
        $column_sum = ['C', 'D', 'F', 'G', 'I', 'J', 'L', 'M', 'O', 'P', 'R', 'S', 'U', 'V', 'X', 'Y'];
        foreach ($column_sum as $column) {
            $spreadsheet->setActiveSheetIndex(6)->setCellValue($column . $i, "=SUM(" . $column . $x . ":" . $column . $last . ")");
        }
        $spreadsheet->setActiveSheetIndex(6)->setCellValue("E$i", "=IFERROR((D$i/C$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(6)->setCellValue("H$i", "=IFERROR((G$i/F$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(6)->setCellValue("K$i", "=IFERROR((J$i/I$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(6)->setCellValue("N$i", "=IFERROR((M$i/L$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(6)->setCellValue("Q$i", "=IFERROR((P$i/O$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(6)->setCellValue("T$i", "=IFERROR((S$i/R$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(6)->setCellValue("W$i", "=IFERROR((V$i/U$i)-1,0)");
        $spreadsheet->setActiveSheetIndex(6)->setCellValue("Z$i", "=IFERROR((Y$i/X$i)-1,0)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':AA' . $i);
        $column_percen = ['E', 'H', 'K', 'N', 'Q', 'T', 'W', 'Z', 'AA'];
        foreach ($column_percen as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        }
        $column_qty = ['C', 'D', 'F', 'G', 'I', 'J', 'L', 'M'];
        foreach ($column_qty as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        }
        $column_rp = ['O', 'P', 'R', 'S', 'U', 'V', 'X', 'Y'];
        foreach ($column_rp as $column) {
            $spreadsheet->getActiveSheet()
                ->getStyle($column . $x . ':' . $column . $i)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        /*** END SALES BY BRAND */
    }

    private function customer_list($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area_name = $this->db->query("SELECT e_area FROM produksi.tr_area WHERE i_area = '$i_area' AND '$this->id_company' = any(id_company) LIMIT 1 ")->row();
        $e_area_name = ($e_area_name) ? $e_area_name->e_area : 'NASIONAL';
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        /** excel */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        /* $spreadsheet->getActiveSheet()->mergeCells("A1:H1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:H2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:H3"); */
        // $spreadsheet->getActiveSheet()->mergeCells("A3:H3");
        // $spreadsheet->getActiveSheet()->getStyle('A3:AE1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER_CONTINUOUS);
        $h = 4;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "Customer List" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Area : $e_area_name")
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Area')
            ->setCellValue('C' . $h, 'KdLang')
            ->setCellValue('D' . $h, 'Nama')
            ->setCellValue('E' . $h, 'Alamat')
            ->setCellValue('F' . $h, 'Kecamatan')
            ->setCellValue('G' . $h, 'Kota')
            ->setCellValue('H' . $h, 'No Tlp')
            ->setCellValue('I' . $h, 'TOP')
            ->setCellValue('J' . $h, 'Plafon')
            ->setCellValue('K' . $h, 'Disc 1')
            ->setCellValue('L' . $h, 'Disc 2')
            ->setCellValue('M' . $h, 'Disc 3')
            ->setCellValue('N' . $h, 'KS')
            ->setCellValue('O' . $h, 'Contact Person')
            ->setCellValue('P' . $h, 'Tgl Daftar')
            ->setCellValue('Q' . $h, 'Aktif')
            ->setCellValue('R' . $h, 'Klp Harga')
            ->setCellValue('S' . $h, 'Stasus PKP')
            ->setCellValue('T' . $h, 'Nama PKP')
            ->setCellValue('U' . $h, 'Alamat PKP')
            ->setCellValue('V' . $h, 'NPWP')
            ->setCellValue('W' . $h, 'Nama NIK')
            ->setCellValue('X' . $h, 'Alamat NIK')
            ->setCellValue('Y' . $h, 'NIK')
            ->setCellValue('Z' . $h, 'TTL Pemilik')
            ->setCellValue('AA' . $h, 'Jenis Pelanggan')
            ->setCellValue('AB' . $h, 'Status Pelanggan')
            ->setCellValue('AC' . $h, 'Tingkat Pelanggan')
            ->setCellValue('AD' . $h, 'Status Toko')
            ->setCellValue('AE' . $h, 'Pola Pembayaran')
            ->setCellValue('AF' . $h, 'Alamat Kirim');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:AF4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':AF' . $h);
        $query = $this->mmaster->get_customer_list($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 5;
        $x = 5;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_area)
                ->setCellValue('C' . $i, $row->i_customer)
                ->setCellValue('D' . $i, $row->e_customer_name)
                ->setCellValue('E' . $i, $row->e_customer_address)
                ->setCellValue('F' . $i, $row->e_kecamatan)
                ->setCellValue('G' . $i, $row->e_city_name)
                ->setCellValue('H' . $i, $row->e_customer_phone)
                ->setCellValue('I' . $i, $row->n_customer_toplength)
                ->setCellValue('J' . $i, $row->v_plafon)
                ->setCellValue('K' . $i, $row->v_customer_discount)
                ->setCellValue('L' . $i, $row->v_customer_discount2)
                ->setCellValue('M' . $i, $row->v_customer_discount3)
                ->setCellValue('N' . $i, $row->ks)
                ->setCellValue('O' . $i, $row->e_customer_contact)
                ->setCellValue('P' . $i, $row->d_join)
                ->setCellValue('Q' . $i, $row->status)
                ->setCellValue('R' . $i, $row->e_harga)
                ->setCellValue('S' . $i, $row->status_pkp)
                ->setCellValue('T' . $i, $row->e_customer_npwp)
                ->setCellValue('U' . $i, $row->i_customer_npwp_address)
                ->setCellValue('V' . $i, $row->i_customer_npwp)
                ->setCellValue('W' . $i, $row->e_nik_name)
                ->setCellValue('X' . $i, $row->e_nik_alamat)
                ->setCellValue('Y' . $i, $row->i_nik)
                ->setCellValue('Z' . $i, $row->ttl_pemilik)
                ->setCellValue('AA' . $i, $row->jenis_pelanggan)
                ->setCellValue('AB' . $i, $row->status_pelanggan)
                ->setCellValue('AC' . $i, $row->e_level_name)
                ->setCellValue('AD' . $i, $row->status_toko)
                ->setCellValue('AE' . $i, $row->pola_pembayaran)
                ->setCellValue('AF' . $i, $row->e_shipping_address);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':AF' . $last);
        // $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $last . ':AE' . $last);
        $spreadsheet->getActiveSheet()
            ->getStyle('J' . $x . ':J' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('K' . $x . ':M' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        // Set auto-size for all columns
        /* foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        } */
    }

    private function export_spb_perbulan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }


        $sharedTitle = @$shared_styles['sharedTitle'];
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];
        $sharedStyle4 = @$shared_styles['sharedStyle4'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN SPB PER BULAN" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan SPB Per Area');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Area')
            ->setCellValue('C5', 'Kode Lang')
            ->setCellValue('D5', 'Kota/Kab')
            ->setCellValue('E5', 'Jenis')
            ->setCellValue('F5', 'Nama Lang')
            ->setCellValue('G5', 'Alamat');

        // Set kolom bulan secara dinamis berdasarkan periode yang dipilih
        $start_col = 'H';
        $start = new DateTime($date_from);
        $end = new DateTime($date_to);
        $months = [];

        while ($start <= $end) {
            $months[] = $start->format('M');
            $start->modify('+1 month');
        }

        // Set nama bulan pada header
        $col_idx = $start_col;
        foreach ($months as $month) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . '5', $month);
            $col_idx++;
        }

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $col_idx . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:' . $col_idx . '3');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $col_idx . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $col_idx . '3');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:' . $col_idx . '5');

        $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . '5', 'Total SPB');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "H5:$col_idx" . '5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->getSpbPerbulan($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        $total_kota = array_fill(0, count($months), 0);
        $total_area = array_fill(0, count($months), 0);
        $grand_total = array_fill(0, count($months), 0);
        $total_kota_spb = 0;
        $total_area_spb = 0;
        $grand_total_spb = 0;
        $current_kota = null;
        $current_area = null;

        foreach ($query->result() as $row) {
            $v_netto = json_decode($row->v_netto, true);

            if ($current_kota && $current_kota !== $row->e_city_name) {

                // TOTAL PER KOTA
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$kolom", 'Total Kota (' . $current_kota . ')');
                $spreadsheet->getActiveSheet()->mergeCells("A$kolom:G$kolom");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:G$kolom");
                $spreadsheet->getActiveSheet()->getStyle("A$kolom:G$kolom")->getFont();

                $col_idx = $start_col;
                foreach ($total_kota as $total) {
                    // TOTAL KOTA PERBULAN
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                    $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    $col_idx++;
                }

                // TOTAL KOTA SPB
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total_kota_spb);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('e9e9e9');

                $kolom++;
                $total_kota = array_fill(0, count($months), 0);
                $total_kota_spb = 0;
            }

            if ($current_area && $current_area !== $row->e_area) {
                // Total per Area
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$kolom", 'Total Area (' . $current_area . ')');
                $spreadsheet->getActiveSheet()->mergeCells("A$kolom:G$kolom");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:G$kolom");

                $col_idx = $start_col;
                foreach ($total_area as $total) {
                    // TOTAL AREA PERBULAN
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                    $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    $col_idx++;
                }
                // TOTAL AREA SPB
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total_area_spb);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('add8e6');

                $kolom++;
                $total_area = array_fill(0, count($months), 0);
                $total_area_spb = 0;
            }

            $current_kota = $row->e_city_name;
            $current_area = $row->e_area;

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_area)
                ->setCellValue('C' . $kolom, $row->i_customer)
                ->setCellValue('D' . $kolom, $row->e_city_name)
                ->setCellValue('E' . $kolom, $row->e_type_industry_name)
                ->setCellValue('F' . $kolom, $row->e_customer_name)
                ->setCellValue('G' . $kolom, $row->e_customer_address);

            $col_idx = $start_col;
            foreach ($v_netto as $index => $value) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $value);
                $total_kota[$index] += $value;
                $total_area[$index] += $value;
                $grand_total[$index] += $value;
                $col_idx++;
            }

            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $row->total_v_spb);
            $total_kota_spb += $row->total_v_spb;
            $total_area_spb += $row->total_v_spb;
            $grand_total_spb += $row->total_v_spb;

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A$kolom:$col_idx$kolom");
            $spreadsheet->getActiveSheet()->getStyle("H$kolom:$col_idx$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

            $kolom++;
            $nomor++;
        }

        // Grand Total
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$kolom", 'Grand Total');
        $spreadsheet->getActiveSheet()->mergeCells("A$kolom:G$kolom");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:G$kolom");
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:G$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

        $col_idx = $start_col;
        foreach ($grand_total as $total) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total);
            $col_idx++;
        }
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $grand_total_spb);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:$col_idx$kolom");
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('add836');
    }

    private function export_pencapaian_pertoko($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }


        $sharedTitle = @$shared_styles['sharedTitle'];
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];
        $sharedStyle4 = @$shared_styles['sharedStyle4'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN PENCAPAIAN PER TOKO" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan Pencapaian Per n ');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Area')
            ->setCellValue('C5', 'Kode Lang')
            ->setCellValue('D5', 'Kota/Kab')
            ->setCellValue('E5', 'Jenis')
            ->setCellValue('F5', 'Nama Lang')
            ->setCellValue('G5', 'Alamat');

        // Set kolom bulan secara dinamis berdasarkan periode yang dipilih
        $start_col = 'H';
        $start = new DateTime($date_from);
        $end = new DateTime($date_to);
        $months = [];

        while ($start <= $end) {
            $months[] = $start->format('M');
            $start->modify('+1 month');
        }

        // Set nama bulan pada header
        $col_idx = $start_col;
        foreach ($months as $month) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . '5', $month);
            $col_idx++;
        }

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $col_idx . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:' . $col_idx . '3');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $col_idx . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $col_idx . '3');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:' . $col_idx . '5');

        $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . '5', 'Total SPB');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "H5:$col_idx" . '5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->getNotaPerbulan($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        $total_kota = array_fill(0, count($months), 0);
        $total_area = array_fill(0, count($months), 0);
        $grand_total = array_fill(0, count($months), 0);
        $total_kota_spb = 0;
        $total_area_spb = 0;
        $grand_total_spb = 0;
        $current_kota = null;
        $current_area = null;

        foreach ($query->result() as $row) {
            $v_netto = json_decode($row->v_netto, true);

            if ($current_kota && $current_kota !== $row->e_city_name) {

                // TOTAL PER KOTA
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$kolom", 'Total Kota (' . $current_kota . ')');
                $spreadsheet->getActiveSheet()->mergeCells("A$kolom:G$kolom");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:G$kolom");
                $spreadsheet->getActiveSheet()->getStyle("A$kolom:G$kolom")->getFont();

                $col_idx = $start_col;
                foreach ($total_kota as $total) {
                    // TOTAL KOTA PERBULAN
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                    $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    $col_idx++;
                }

                // TOTAL KOTA SPB
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total_kota_spb);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('e9e9e9');

                $kolom++;
                $total_kota = array_fill(0, count($months), 0);
                $total_kota_spb = 0;
            }

            if ($current_area && $current_area !== $row->e_area) {
                // Total per Area
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$kolom", 'Total Area (' . $current_area . ')');
                $spreadsheet->getActiveSheet()->mergeCells("A$kolom:G$kolom");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:G$kolom");

                $col_idx = $start_col;
                foreach ($total_area as $total) {
                    // TOTAL AREA PERBULAN
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                    $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    $col_idx++;
                }
                // TOTAL AREA SPB
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total_area_spb);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('add8e6');

                $kolom++;
                $total_area = array_fill(0, count($months), 0);
                $total_area_spb = 0;
            }

            $current_kota = $row->e_city_name;
            $current_area = $row->e_area;

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_area)
                ->setCellValue('C' . $kolom, $row->i_customer)
                ->setCellValue('D' . $kolom, $row->e_city_name)
                ->setCellValue('E' . $kolom, $row->e_type_industry_name)
                ->setCellValue('F' . $kolom, $row->e_customer_name)
                ->setCellValue('G' . $kolom, $row->e_customer_address);

            $col_idx = $start_col;
            foreach ($v_netto as $index => $value) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $value);
                $total_kota[$index] += $value;
                $total_area[$index] += $value;
                $grand_total[$index] += $value;
                $col_idx++;
            }

            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $row->total_v_spb);
            $total_kota_spb += $row->total_v_spb;
            $total_area_spb += $row->total_v_spb;
            $grand_total_spb += $row->total_v_spb;

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A$kolom:$col_idx$kolom");
            $spreadsheet->getActiveSheet()->getStyle("H$kolom:$col_idx$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

            $kolom++;
            $nomor++;
        }

        // Grand Total
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$kolom", 'Grand Total');
        $spreadsheet->getActiveSheet()->mergeCells("A$kolom:G$kolom");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:G$kolom");
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:G$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

        $col_idx = $start_col;
        foreach ($grand_total as $total) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total);
            $col_idx++;
        }
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $grand_total_spb);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:$col_idx$kolom");
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('add836');
    }

    private function export_pencapaian_pertoko_pareto($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }


        $sharedTitle = @$shared_styles['sharedTitle'];
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];
        $sharedStyle4 = @$shared_styles['sharedStyle4'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN PENCAPAIAN PER TOKO PARETO" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Pencapaian Per Toko Pareto');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Area')
            ->setCellValue('C5', 'Kode Lang')
            ->setCellValue('D5', 'Kota/Kab')
            ->setCellValue('E5', 'Jenis')
            ->setCellValue('F5', 'Nama Lang')
            ->setCellValue('G5', 'Alamat');

        // Set kolom bulan secara dinamis berdasarkan periode yang dipilih
        $start_col = 'H';
        $start = new DateTime($date_from);
        $end = new DateTime($date_to);
        $months = [];

        while ($start <= $end) {
            $months[] = $start->format('M');
            $start->modify('+1 month');
        }

        // Set nama bulan pada header
        $col_idx = $start_col;
        foreach ($months as $month) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . '5', $month);
            $col_idx++;
        }

        $spreadsheet->getActiveSheet()->mergeCells('A1:' . $col_idx . '1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:' . $col_idx . '3');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $col_idx . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $col_idx . '3');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:' . $col_idx . '5');

        $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . '5', 'Total SPB');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "H5:$col_idx" . '5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->getNotaPerbulan_pareto($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        $total_kota = array_fill(0, count($months), 0);
        $total_area = array_fill(0, count($months), 0);
        $grand_total = array_fill(0, count($months), 0);
        $total_kota_spb = 0;
        $total_area_spb = 0;
        $grand_total_spb = 0;
        $current_kota = null;
        $current_area = null;

        foreach ($query->result() as $row) {
            $v_netto = json_decode($row->v_netto, true);

            if ($current_kota && $current_kota !== $row->e_city_name) {

                // TOTAL PER KOTA
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$kolom", 'Total Kota (' . $current_kota . ')');
                $spreadsheet->getActiveSheet()->mergeCells("A$kolom:G$kolom");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:G$kolom");
                $spreadsheet->getActiveSheet()->getStyle("A$kolom:G$kolom")->getFont();

                $col_idx = $start_col;
                foreach ($total_kota as $total) {
                    // TOTAL KOTA PERBULAN
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                    $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    $col_idx++;
                }

                // TOTAL KOTA SPB
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total_kota_spb);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('e9e9e9');

                $kolom++;
                $total_kota = array_fill(0, count($months), 0);
                $total_kota_spb = 0;
            }

            if ($current_area && $current_area !== $row->e_area) {
                // Total per Area
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$kolom", 'Total Area (' . $current_area . ')');
                $spreadsheet->getActiveSheet()->mergeCells("A$kolom:G$kolom");
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:G$kolom");

                $col_idx = $start_col;
                foreach ($total_area as $total) {
                    // TOTAL AREA PERBULAN
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                    $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    $col_idx++;
                }
                // TOTAL AREA SPB
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total_area_spb);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, $col_idx . $kolom);
                $spreadsheet->getActiveSheet()->getStyle($col_idx . $kolom)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

                $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('add8e6');

                $kolom++;
                $total_area = array_fill(0, count($months), 0);
                $total_area_spb = 0;
            }

            $current_kota = $row->e_city_name;
            $current_area = $row->e_area;

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_area)
                ->setCellValue('C' . $kolom, $row->i_customer)
                ->setCellValue('D' . $kolom, $row->e_city_name)
                ->setCellValue('E' . $kolom, $row->e_type_industry_name)
                ->setCellValue('F' . $kolom, $row->e_customer_name)
                ->setCellValue('G' . $kolom, $row->e_customer_address);

            $col_idx = $start_col;
            foreach ($v_netto as $index => $value) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $value);
                $total_kota[$index] += $value;
                $total_area[$index] += $value;
                $grand_total[$index] += $value;
                $col_idx++;
            }

            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $row->total_v_spb);
            $total_kota_spb += $row->total_v_spb;
            $total_area_spb += $row->total_v_spb;
            $grand_total_spb += $row->total_v_spb;

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A$kolom:$col_idx$kolom");
            $spreadsheet->getActiveSheet()->getStyle("H$kolom:$col_idx$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

            $kolom++;
            $nomor++;
        }

        // Grand Total
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A$kolom", 'Grand Total');
        $spreadsheet->getActiveSheet()->mergeCells("A$kolom:G$kolom");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:G$kolom");
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:G$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

        $col_idx = $start_col;
        foreach ($grand_total as $total) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $total);
            $col_idx++;
        }
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $kolom, $grand_total_spb);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$kolom:$col_idx$kolom");
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("A$kolom:$col_idx$kolom")->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('add836');
    }

    private function export_customer_card($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedTitle = @$shared_styles['sharedTitle'];
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];
        $sharedStyle4 = @$shared_styles['sharedStyle4'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN CUSTOMER CARD" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Customer Card');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Area')
            ->setCellValue('C5', 'Kode Lang')
            ->setCellValue('D5', 'Kota/Kab')
            ->setCellValue('E5', 'Jenis')
            ->setCellValue('F5', 'Nama Lang')
            ->setCellValue('G5', 'Sales')
            ->setCellValue('H5', 'Alamat')
            ->setCellValue('I5', 'Kode Product')
            ->setCellValue('J5', 'Nama Product')
            ->setCellValue('K5', 'Supplier');

        foreach (range('A', 'K') as $col) {
            $spreadsheet->getActiveSheet()->mergeCells($col . '5:' . $col . '6');
        }

        // Set kolom bulan secara dinamis berdasarkan periode yang dipilih
        $start_col = 'L';
        $start = new DateTime($date_from);
        $end = new DateTime($date_to);
        $months = [];

        while ($start <= $end) {
            $months[] = $start->format('M');
            $start->modify('+1 month');
        }

        // Set nama bulan pada header
        $col_idx = $start_col;
        foreach ($months as $month) {
            $col_qty = $col_idx;
            $col_rp = ++$col_idx;

            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_qty . '5', $month);
            $spreadsheet->getActiveSheet()->mergeCells($col_qty . '5:' . $col_rp . '5');

            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_qty . '6', 'Qty');
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_rp . '6', 'Rp');

            $col_idx++;
        }

        // Tambahkan Total Qty dan Total Rp setelah bulan terakhir
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . '5', 'Total Qty');
        $spreadsheet->getActiveSheet()->mergeCells($col_idx . '5:' . $col_idx . '6');

        $col_idx++;

        $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . '5', 'Total Rp');
        $spreadsheet->getActiveSheet()->mergeCells($col_idx . '5:' . $col_idx . '6');

        // STYLE HEADER
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:' . $col_idx . '6');

        $rowIndex = 7;

        $query = $this->mmaster->getDataCustomerCard($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);
        $current_kota = null;
        $current_area = null;
        $total_kota = array_fill(0, count($months), [0, 0]);
        $total_area = array_fill(0, count($months), [0, 0]);
        $subtotal_qty_kota = 0;
        $subtotal_qty_area = 0;
        $subtotal_rp_kota = 0;
        $subtotal_rp_area = 0;
        $grand_total = array_fill(0, count($months), [0, 0]);

        foreach ($query->result() as $row) {
            $penjualan = json_decode($row->penjualan, true);

            if ($current_kota && $current_kota !== $row->e_city_name) {
                // Total Kota
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue("A$rowIndex", "Total Kota ($current_kota)")
                    ->mergeCells("A$rowIndex:K$rowIndex");

                $col_idx = $start_col;
                foreach ($total_kota as $total) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $total[0]);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $total[1]);
                    $col_idx++;
                }

                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $subtotal_qty_kota);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $subtotal_rp_kota);

                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$rowIndex:" . $col_idx . $rowIndex);

                // WARNA KOTA
                $spreadsheet->getActiveSheet()->getStyle("A$rowIndex:" . $col_idx . $rowIndex)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('e9e9e9');

                $rowIndex++;

                // Reset total kota
                $total_kota = array_fill(0, count($months), [0, 0]);
                $subtotal_qty_kota = 0;
                $subtotal_rp_kota = 0;
            }

            if ($current_area && $current_area !== $row->e_area) {
                // Total Area
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue("A$rowIndex", "Total Area ($current_area)")
                    ->mergeCells("A$rowIndex:K$rowIndex");

                $col_idx = $start_col;
                foreach ($total_area as $total) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $total[0]);
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $total[1]);
                    $col_idx++;
                }

                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $subtotal_qty_area);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $subtotal_rp_area);

                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$rowIndex:" . $col_idx . $rowIndex);

                // WARNA AREA
                $spreadsheet->getActiveSheet()->getStyle("A$rowIndex:" . $col_idx . $rowIndex)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('add8e6');

                $rowIndex++;

                // Reset total area
                $total_area = array_fill(0, count($months), [0, 0]);
                $subtotal_qty_area = 0;
                $subtotal_rp_area = 0;
            }

            $current_kota = $row->e_city_name;
            $current_area = $row->e_area;

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$rowIndex", $rowIndex - 6)
                ->setCellValue("B$rowIndex", $row->e_area)
                ->setCellValue("C$rowIndex", $row->i_customer)
                ->setCellValue("D$rowIndex", $row->e_city_name)
                ->setCellValue("E$rowIndex", $row->e_type_industry_name)
                ->setCellValue("F$rowIndex", $row->e_customer_name)
                ->setCellValue("G$rowIndex", $row->sales)
                ->setCellValue("H$rowIndex", $row->e_customer_address)
                ->setCellValue("I$rowIndex", $row->i_product_base)
                ->setCellValue("J$rowIndex", $row->e_product_basename)
                ->setCellValue("K$rowIndex", @$row->e_supplier_name);

            // LOOPING DATA SETIAP BULAN
            $col_idx = $start_col;
            foreach ($penjualan as $index => $value) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $value['qty']);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $value['price']);
                $col_idx++;

                $total_kota[$index][0] += (int)$value['qty'];
                $total_kota[$index][1] += (int)$value['price'];
                $total_area[$index][0] += (int)$value['qty'];
                $total_area[$index][1] += (int)$value['price'];
                $grand_total[$index][0] += (int)$value['qty'];
                $grand_total[$index][1] += (int)$value['price'];
            }

            // MENAMPILKAN TOTAL QTY DAN RP SETELAH LOOPING DATA SETIAP BULAN
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $row->total_qty);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $row->total_rp);

            $subtotal_qty_kota += $row->total_qty;
            $subtotal_qty_area += $row->total_qty;
            $subtotal_rp_kota += $row->total_rp;
            $subtotal_rp_area += $row->total_rp;

            // STYLE UNTUK DATA
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A$rowIndex:" . $col_idx . $rowIndex);

            $rowIndex++;
        }

        // Total Kota Terakhir
        if ($current_kota) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$rowIndex", "Total Kota ($current_kota)")
                ->mergeCells("A$rowIndex:K$rowIndex");

            $col_idx = $start_col;
            foreach ($total_kota as $total) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $total[0]);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $total[1]);
                $col_idx++;
            }

            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $subtotal_qty_kota);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $subtotal_rp_kota);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$rowIndex:" . $col_idx . $rowIndex);

            // WARNA KOTA
            $spreadsheet->getActiveSheet()->getStyle("A$rowIndex:" . $col_idx . $rowIndex)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('e9e9e9');

            $rowIndex++;
        }

        // Total Area Terakhir
        if ($current_area) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$rowIndex", "Total Area ($current_area)")
                ->mergeCells("A$rowIndex:K$rowIndex");

            $col_idx = $start_col;
            foreach ($total_area as $total) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $total[0]);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $total[1]);
                $col_idx++;
            }

            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $subtotal_qty_area);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $subtotal_rp_area);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$rowIndex:" . $col_idx . $rowIndex);

            // WARNA AREA
            $spreadsheet->getActiveSheet()->getStyle("A$rowIndex:" . $col_idx . $rowIndex)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('add8e6');

            $rowIndex++;
        }

        // Grand Total
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A$rowIndex", "Grand Total")
            ->mergeCells("A$rowIndex:K$rowIndex");

        $col_idx = $start_col;
        $subtotal_qty_grand = 0;
        $subtotal_rp_grand = 0;

        foreach ($grand_total as $total) {
            $subtotal_qty_grand += $total[0];
            $subtotal_rp_grand += $total[1];

            $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $total[0]); // Qty
            $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $total[1]); // Rp
            $col_idx++;
        }

        $spreadsheet->setActiveSheetIndex(0)->setCellValue($col_idx . $rowIndex, $subtotal_qty_grand);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue(++$col_idx . $rowIndex, $subtotal_rp_grand);

        // FORMAT RUPIAH UNTUK SEMUA KOLOM RP
        $spreadsheet->getActiveSheet()->getStyle("L$rowIndex:" . $col_idx . $rowIndex)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

        // WARNA GRAND TOTAL
        $spreadsheet->getActiveSheet()->getStyle("A$rowIndex:" . $col_idx . $rowIndex)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('add836');

        // SET FORMAT RUPIAH HANYA UNTUK KOLOM RP
        foreach (range('M', $col_idx) as $col) {
            // Cek apakah kolom adalah kolom Rp (indeks genap)
            if (ord($col) % 2 != 0) { // ord() mengubah huruf ke ASCII, lalu cek genap/ganjil
                // Terapkan format mata uang hanya pada kolom Rp
                $spreadsheet->getActiveSheet()->getStyle($col . '7:' . $col . $rowIndex)
                    ->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            }
        }

        // STYLE TITLE
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:' . $col_idx . '3');
        $spreadsheet->getActiveSheet()->mergeCells('A2:' . $col_idx . '2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:' . $col_idx . '3');
    }

    private function export_spb_persalesman($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group)
    {
        $sharedTitle = @$shared_styles['sharedTitle'];
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];
        $sharedStyle4 = @$shared_styles['sharedStyle4'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN SPB PER SALESMAN" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Customer Card');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Area')
            ->setCellValue('C5', 'Sales')
            ->setCellValue('D5', 'Target')
            ->setCellValue('E5', 'Nilai Kotor')
            ->setCellValue('F5', 'Nilai Bersih')
            ->setCellValue('G5', '% Bersih v Target');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:G5');

        $rowIndex = 6;

        $query = $this->mmaster->getSpbPerSalesman($this->id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group);

        $no = 1;
        $subtotal_target = 0;
        $subtotal_kotor = 0;
        $subtotal_bersih = 0;
        $grand_total_target = 0;
        $grand_total_kotor = 0;
        $grand_total_bersih = 0;
        $last_sales = null;

        foreach ($query->result() as $row) {
            if ($last_sales !== null && $last_sales !== $row->e_sales) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->mergeCells("A$rowIndex:C$rowIndex")
                    ->setCellValue("A$rowIndex", "Subtotal")
                    ->setCellValue("D$rowIndex", $subtotal_target)
                    ->setCellValue("E$rowIndex", $subtotal_kotor)
                    ->setCellValue("F$rowIndex", $subtotal_bersih)
                    ->setCellValue("G$rowIndex", $subtotal_target > 0 ? round(($subtotal_bersih / $subtotal_target) * 100, 2) . '%' : 0);

                // $spreadsheet->getActiveSheet()->getStyle("D$rowIndex:F$rowIndex")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$rowIndex:G$rowIndex");
                $spreadsheet->getActiveSheet()->getStyle("A$rowIndex:G$rowIndex")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('add8e6');

                $rowIndex++;

                $grand_total_target += $subtotal_target;
                $grand_total_kotor += $subtotal_kotor;
                $grand_total_bersih += $subtotal_bersih;

                $subtotal_target = 0;
                $subtotal_kotor = 0;
                $subtotal_bersih = 0;
            }

            $subtotal_target += $row->v_target;
            $subtotal_kotor += $row->v_kotor;
            $subtotal_bersih += $row->v_bersih;

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$rowIndex", $no)
                ->setCellValue("B$rowIndex", $row->e_area)
                ->setCellValue("C$rowIndex", $row->e_sales)
                ->setCellValue("D$rowIndex", $row->v_target)
                ->setCellValue("E$rowIndex", $row->v_kotor)
                ->setCellValue("F$rowIndex", $row->v_bersih)
                ->setCellValue("G$rowIndex", $row->bersih_v_target . '%');

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A$rowIndex:G$rowIndex");
            // $spreadsheet->getActiveSheet()->getStyle("D$rowIndex:F$rowIndex")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

            $last_sales = $row->e_sales;

            $rowIndex++;
            $no++;
        }

        if ($last_sales !== null) {
            $spreadsheet->setActiveSheetIndex(0)
                ->mergeCells("A$rowIndex:C$rowIndex")
                ->setCellValue("A$rowIndex", "Subtotal")
                ->setCellValue("D$rowIndex", $subtotal_target)
                ->setCellValue("E$rowIndex", $subtotal_kotor)
                ->setCellValue("F$rowIndex", $subtotal_bersih)
                ->setCellValue("G$rowIndex", $subtotal_target > 0 ? round(($subtotal_bersih / $subtotal_target) * 100, 2) . '%' : 0);

            // $spreadsheet->getActiveSheet()->getStyle("D$rowIndex:F$rowIndex")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$rowIndex:G$rowIndex");
            $spreadsheet->getActiveSheet()->getStyle("A$rowIndex:G$rowIndex")->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('add8e6');

            $rowIndex++;

            $grand_total_target += $subtotal_target;
            $grand_total_kotor += $subtotal_kotor;
            $grand_total_bersih += $subtotal_bersih;
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->mergeCells("A$rowIndex:C$rowIndex")
            ->setCellValue("A$rowIndex", "Grand Total")
            ->setCellValue("D$rowIndex", $grand_total_target)
            ->setCellValue("E$rowIndex", $grand_total_kotor)
            ->setCellValue("F$rowIndex", $grand_total_bersih)
            ->setCellValue("G$rowIndex", $grand_total_target > 0 ? round(($grand_total_bersih / $grand_total_target) * 100, 2) . '%' : 0);

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$rowIndex:G$rowIndex");

        $spreadsheet->getActiveSheet()->getStyle("D6:F$rowIndex")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("A$rowIndex:G$rowIndex")->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('add836');

        $spreadsheet->getActiveSheet()->mergeCells('A1:G1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:G3');
        $spreadsheet->getActiveSheet()->mergeCells('A2:G2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:G3');

        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(4);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(12);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(32);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(12);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(16);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(12);
        $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(32);
    }

    private function export_retur_penjualan($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles, $i_supplier_group)
    {
        $sharedTitle = @$shared_styles['sharedTitle'];
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];
        $sharedStyle4 = @$shared_styles['sharedStyle4'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN RETUR PENJUALAN" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Retur Penjualan');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'No Dokumen')
            ->setCellValue('C5', 'Tgl Dokumen')
            ->setCellValue('D5', 'Kode Area')
            ->setCellValue('E5', 'Nama Area')
            ->setCellValue('F5', 'Kode Pelanggan')
            ->setCellValue('G5', 'Nama Pelanggan')
            ->setCellValue('H5', 'Kode Sales')
            ->setCellValue('I5', 'Nama Sales')
            ->setCellValue('J5', 'Alasan')
            ->setCellValue('K5', 'Keterangan')
            ->setCellValue('L5', 'Harga Retur')
            ->setCellValue('M5', 'No Nota')
            ->setCellValue('N5', 'Tgl Nota')
            ->setCellValue('O5', 'Kode Barang')
            ->setCellValue('P5', 'Nama Barang')
            ->setCellValue('Q5', 'Quantity')
            ->setCellValue('R5', 'Quantity Terima')
            ->setCellValue('S5', 'Harga')
            ->setCellValue('T5', 'Subtotal')
            ->setCellValue('U5', 'Diskon Total')
            ->setCellValue('V5', 'DPP')
            ->setCellValue('W5', 'PPN')
            ->setCellValue('X5', 'Harga Netto');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:X5');

        $rowIndex = 6;

        $query = $this->mmaster->getReturPenjualan($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $no = 1;
        $grand_total_retur = 0;
        $grand_total_quantity = 0;
        $grand_total_quantity_terima = 0;
        $grand_total_price = 0;
        $grand_total_total = 0;
        $grand_total_diskon_total = 0;
        $grand_total_dpp = 0;
        $grand_total_ppn = 0;
        $grand_total_netto = 0;

        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue("A$rowIndex", $no)
                ->setCellValue("B$rowIndex", $row->i_document)
                ->setCellValue("C$rowIndex", $row->d_document)
                ->setCellValue("D$rowIndex", $row->i_area)
                ->setCellValue("E$rowIndex", $row->e_area)
                ->setCellValue("F$rowIndex", $row->i_customer)
                ->setCellValue("G$rowIndex", $row->e_customer_name)
                ->setCellValue("H$rowIndex", $row->i_sales)
                ->setCellValue("I$rowIndex", $row->e_sales)
                ->setCellValue("J$rowIndex", $row->e_alasan_name)
                ->setCellValue("K$rowIndex", $row->e_remark)
                ->setCellValue("L$rowIndex", $row->v_retur)
                ->setCellValue("M$rowIndex", $row->i_nota)
                ->setCellValue("N$rowIndex", $row->d_nota)
                ->setCellValue("O$rowIndex", $row->i_product_base)
                ->setCellValue("P$rowIndex", $row->e_product_basename)
                ->setCellValue("Q$rowIndex", $row->n_quantity)
                ->setCellValue("R$rowIndex", $row->n_quantity_terima)
                ->setCellValue("S$rowIndex", $row->v_price)
                ->setCellValue("T$rowIndex", $row->v_total)
                ->setCellValue("U$rowIndex", $row->v_diskon_total)
                ->setCellValue("V$rowIndex", $row->v_dpp)
                ->setCellValue("W$rowIndex", $row->v_ppn)
                ->setCellValue("X$rowIndex", $row->v_netto);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A$rowIndex:X$rowIndex");

            $grand_total_retur += $row->v_retur;
            $grand_total_quantity += $row->n_quantity;
            $grand_total_quantity_terima += $row->n_quantity_terima;
            $grand_total_price += $row->v_price;
            $grand_total_total += $row->v_total;
            $grand_total_diskon_total += $row->v_diskon_total;
            $grand_total_dpp += $row->v_dpp;
            $grand_total_ppn += $row->v_ppn;
            $grand_total_netto += $row->v_netto;

            $rowIndex++;
            $no++;
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->mergeCells("A$rowIndex:C$rowIndex")
            ->setCellValue("A$rowIndex", "Grand Total")
            ->setCellValue("L$rowIndex", $grand_total_retur)
            ->setCellValue("Q$rowIndex", $grand_total_quantity)
            ->setCellValue("R$rowIndex", $grand_total_quantity_terima)
            ->setCellValue("S$rowIndex", $grand_total_price)
            ->setCellValue("T$rowIndex", $grand_total_total)
            ->setCellValue("U$rowIndex", $grand_total_diskon_total)
            ->setCellValue("V$rowIndex", $grand_total_dpp)
            ->setCellValue("W$rowIndex", $grand_total_ppn)
            ->setCellValue("X$rowIndex", $grand_total_netto);

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle4, "A$rowIndex:X$rowIndex");

        $spreadsheet->getActiveSheet()->getStyle("L6:L$rowIndex")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("S6:X$rowIndex")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("A$rowIndex:X$rowIndex")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('add836');

        $spreadsheet->getActiveSheet()->mergeCells('A1:X1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, 'A1:X3');
        $spreadsheet->getActiveSheet()->mergeCells('A2:X2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:X3');
    }

    private function pencapaian_omset($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        /** excel faktur penjualan detail */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:H1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:H2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:H3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:H4");
        $h = 5;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "PENCAPAIAN OMSET" . $_title)
            ->setCellValue('A2', "Periode : $date_from s/d $date_to")
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Area')
            ->setCellValue('C' . $h, 'Salesman')
            ->setCellValue('D' . $h, 'Target')
            ->setCellValue('E' . $h, 'SPB (Rp)')
            ->setCellValue('F' . $h, 'PERSENTASE SPB (%)')
            ->setCellValue('G' . $h, 'Nota (Rp)')
            ->setCellValue('H' . $h, 'PERSENTASE Nota (%)');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:H4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':H' . $h);
        $query = $this->mmaster->get_pencapaian_omset($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, trim($row->e_area))
                ->setCellValue('C' . $i, trim($row->e_sales))
                ->setCellValue('D' . $i, $row->v_target)
                ->setCellValue('E' . $i, $row->v_spb_netto)
                ->setCellValue('F' . $i, $row->n_spb_netto / 100)
                ->setCellValue('G' . $i, $row->v_nota_netto)
                ->setCellValue('H' . $i, $row->n_nota_netto / 100);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':H' . $i);
            $i++;
            $nomor++;
        }

        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('B' . $i, 'Total')
            ->setCellValue('D' . $i, "=SUM(D$x:D$last)")
            ->setCellValue('E' . $i, "=SUM(E$x:E$last)")
            ->setCellValue('F' . $i, "=(E$i/D$i)")
            ->setCellValue('G' . $i, "=SUM(G$x:G$last)")
            ->setCellValue('H' . $i, "=(G$i/D$i)");

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':H' . $i);

        $spreadsheet->getActiveSheet()
            ->getStyle('D' . $x . ':E' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()
            ->getStyle('G' . $x . ':G' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()
            ->getStyle('H' . $x . ':H' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);

        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function get_jumlah_sj_nota($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        /* excel faktur penjualan */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $spreadsheet->getActiveSheet()->mergeCells("A1:O1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:O2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:O3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:O4");
        $h = 5;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "LAPORAN JUMLAH SJ DAN NOTA" . $_title)
            ->setCellValue('A2', "Periode : $date_from s/d $date_to")
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'Nama Area')
            ->setCellValue('C' . $h, 'Nama Customer')
            ->setCellValue('D' . $h, 'No SJ')
            ->setCellValue('E' . $h, 'Tgl SJ')
            ->setCellValue('F' . $h, 'Jumlah SJ')
            ->setCellValue('G' . $h, 'No Nota')
            ->setCellValue('H' . $h, 'Tgl Nota')
            ->setCellValue('I' . $h, 'Total')
            ->setCellValue('J' . $h, 'Diskon')
            ->setCellValue('K' . $h, 'Harga Jual')
            ->setCellValue('L' . $h, 'DPP')
            ->setCellValue('M' . $h, 'PPN')
            ->setCellValue('N' . $h, 'Nilai Faktur');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:N4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':N' . $h);
        $spreadsheet->getActiveSheet()->freezePane('A' . ($h + 1));
        $query = $this->mmaster->get_jumlah_sj_nota($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 6;
        $x = 6;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->e_area_name)
                ->setCellValue('C' . $i, $row->e_customer_name)
                ->setCellValue('D' . $i, $row->i_document_sj)
                ->setCellValue('E' . $i, Date::PHPToExcel($row->d_document_sj))
                ->setCellValue('F' . $i, $row->v_kotor_sj)
                ->setCellValue('G' . $i, $row->i_document)
                ->setCellValue('H' . $i, Date::PHPToExcel($row->d_document))
                ->setCellValue('I' . $i, $row->v_kotor)
                ->setCellValue('J' . $i, $row->v_diskon)
                ->setCellValue('K' . $i, $row->v_dpp)
                ->setCellValue('L' . $i, $row->v_dpp_new)
                ->setCellValue('M' . $i, $row->v_ppn)
                ->setCellValue('N' . $i, $row->v_bersih);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $i . ':O' . $i);
            $i++;
            $nomor++;
        }

        $last = $i - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $i, '#')
            ->setCellValue('C' . $i, 'TOTAL')
            ->setCellValue('F' . $i, "=SUM(F$x:F$last)")
            ->setCellValue('I' . $i, "=SUM(I$x:I$last)")
            ->setCellValue('J' . $i, "=SUM(J$x:J$last)")
            ->setCellValue('K' . $i, "=SUM(K$x:K$last)")
            ->setCellValue('L' . $i, "=SUM(L$x:L$last)")
            ->setCellValue('M' . $i, "=SUM(M$x:M$last)")
            ->setCellValue('N' . $i, "=SUM(N$x:N$last)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $i . ':N' . $i);

        $spreadsheet->getActiveSheet()
            ->getStyle('E' . $x . ':E' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
        $spreadsheet->getActiveSheet()
            ->getStyle('F' . $x . ':F' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

        $spreadsheet->getActiveSheet()
            ->getStyle('I' . $x . ':N' . $i)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);

        // Set auto-size for all columns
        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function export_customer_spb($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';

        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN CUSTOMER SPB" . $_title)
            ->setCellValue("A3", "Area : $e_area")
            ->setCellValue("A4", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Customer SPB');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A6', 'No')
            ->setCellValue('B6', 'No Doument')
            ->setCellValue('C6', 'Tgl Document')
            ->setCellValue('D6', 'Nama Pelanggan')
            ->setCellValue('E6', 'Area')
            ->setCellValue('F6', 'Sales')
            ->setCellValue('G6', 'Kelompok Harga')
            ->setCellValue('H6', 'Bagian')
            ->setCellValue('I6', 'Status')
            ->setCellValue('J6', 'Jumlah SPB')
            ->setCellValue('K6', 'Referensi')
            ->setCellValue('L6', 'Referensi Turunan')
            ->setCellValue('M6', 'Pemenuhan');

        $spreadsheet->getActiveSheet()->mergeCells('A1:M1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:M2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:M3');
        $spreadsheet->getActiveSheet()->mergeCells('A4:M4');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A6:M6');

        $kolom = 7;
        $nomor = 1;

        $query = $this->mmaster->get_data_customer_spb($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->i_document)
                ->setCellValue('C' . $kolom, $row->d_document)
                ->setCellValue('D' . $kolom, $row->e_customer_name)
                ->setCellValue('E' . $kolom, $row->e_area)
                ->setCellValue('F' . $kolom, $row->e_sales)
                ->setCellValue('G' . $kolom, $row->e_harga)
                ->setCellValue('H' . $kolom, $row->e_bagian_name)
                ->setCellValue('I' . $kolom, $row->status)
                ->setCellValue('J' . $kolom, $row->v_netto)
                ->setCellValue('K' . $kolom, $row->reff)
                ->setCellValue('L' . $kolom, $row->reff_turunan)
                ->setCellValue('M' . $kolom, $row->pemenuhan);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':M' . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', 'M') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function export_customer_card_pareto($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';

        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN CUSTOMER CARD PARETO" . $_title)
            ->setCellValue("A3", "Area : $e_area")
            ->setCellValue("A4", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Customer Card Pareto');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A6', 'No')
            ->setCellValue('B6', 'Tahun')
            ->setCellValue('C6', 'Area')
            ->setCellValue('D6', 'Nama Pelanggan')
            ->setCellValue('E6', 'Kode Barang')
            ->setCellValue('F6', 'Nama Barang')
            ->setCellValue('G7', 'Januari')
            ->setCellValue('H7', 'Februari')
            ->setCellValue('I7', 'Maret')
            ->setCellValue('J7', 'April')
            ->setCellValue('K7', 'Mei')
            ->setCellValue('L7', 'Juni')
            ->setCellValue('M7', 'Juli')
            ->setCellValue('N7', 'Agustus')
            ->setCellValue('O7', 'September')
            ->setCellValue('P7', 'Oktober')
            ->setCellValue('Q7', 'November')
            ->setCellValue('R7', 'Desember');

        $spreadsheet->getActiveSheet()->mergeCells('A1:R1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:R1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:R2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:R3');
        $spreadsheet->getActiveSheet()->mergeCells('A4:R4');

        $spreadsheet->getActiveSheet()->mergeCells('A6:A7');
        $spreadsheet->getActiveSheet()->mergeCells('B6:B7');
        $spreadsheet->getActiveSheet()->mergeCells('C6:C7');
        $spreadsheet->getActiveSheet()->mergeCells('D6:D7');
        $spreadsheet->getActiveSheet()->mergeCells('E6:E7');
        $spreadsheet->getActiveSheet()->mergeCells('F6:F7');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A6:R7');

        $kolom = 8;
        $nomor = 1;

        $query = $this->mmaster->get_data_customer_card_pareto($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->tahun)
                ->setCellValue('C' . $kolom, $row->e_area)
                ->setCellValue('D' . $kolom, $row->e_customer)
                ->setCellValue('E' . $kolom, $row->i_product_base)
                ->setCellValue('F' . $kolom, $row->e_product_basename)
                ->setCellValue('G' . $kolom, $row->january)
                ->setCellValue('H' . $kolom, $row->february)
                ->setCellValue('I' . $kolom, $row->march)
                ->setCellValue('J' . $kolom, $row->april)
                ->setCellValue('K' . $kolom, $row->may)
                ->setCellValue('L' . $kolom, $row->june)
                ->setCellValue('M' . $kolom, $row->july)
                ->setCellValue('N' . $kolom, $row->august)
                ->setCellValue('O' . $kolom, $row->september)
                ->setCellValue('P' . $kolom, $row->october)
                ->setCellValue('Q' . $kolom, $row->november)
                ->setCellValue('R' . $kolom, $row->december);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':R' . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', 'R') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function export_pencapaian_pertoko19($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';

        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN PENCAPAIAN PERTOKO 19" . $_title)
            ->setCellValue("A3", "Area : $e_area")
            ->setCellValue("A4", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Pencapaian Pertoko');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A6', 'No')
            ->setCellValue('B6', 'Tahun')
            ->setCellValue('C6', 'Kode')
            ->setCellValue('D6', 'Nama Pelanggan')
            ->setCellValue('E6', 'Kota')
            ->setCellValue('F6', 'Area')
            ->setCellValue('G6', 'Bulan')
            ->setCellValue('G7', 'Januari')
            ->setCellValue('H7', 'Februari')
            ->setCellValue('I7', 'Maret')
            ->setCellValue('J7', 'April')
            ->setCellValue('K7', 'Mei')
            ->setCellValue('L7', 'Juni')
            ->setCellValue('M7', 'Juli')
            ->setCellValue('N7', 'Agustus')
            ->setCellValue('O7', 'September')
            ->setCellValue('P7', 'Oktober')
            ->setCellValue('Q7', 'November')
            ->setCellValue('R7', 'Desember')
            ->setCellValue('S6', 'Total');

        $spreadsheet->getActiveSheet()->mergeCells('A1:S1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:S1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:S2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:S3');
        $spreadsheet->getActiveSheet()->mergeCells('A4:S4');

        $spreadsheet->getActiveSheet()->mergeCells('A6:A7');
        $spreadsheet->getActiveSheet()->mergeCells('B6:B7');
        $spreadsheet->getActiveSheet()->mergeCells('C6:C7');
        $spreadsheet->getActiveSheet()->mergeCells('D6:D7');
        $spreadsheet->getActiveSheet()->mergeCells('E6:E7');
        $spreadsheet->getActiveSheet()->mergeCells('F6:F7');
        $spreadsheet->getActiveSheet()->mergeCells('G6:R6');
        $spreadsheet->getActiveSheet()->mergeCells('S6:S7');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A6:S7');
        $spreadsheet->getActiveSheet()
            ->getStyle('A6:S7')
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $kolom = 8;
        $nomor = 1;

        $query = $this->mmaster->get_data_pencapaian_pertoko19($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->tahun)
                ->setCellValue('C' . $kolom, $row->i_customer)
                ->setCellValue('D' . $kolom, $row->e_customer_name)
                ->setCellValue('E' . $kolom, $row->e_city_name)
                ->setCellValue('F' . $kolom, $row->e_area)
                ->setCellValue('G' . $kolom, $row->januari)
                ->setCellValue('H' . $kolom, $row->februari)
                ->setCellValue('I' . $kolom, $row->maret)
                ->setCellValue('J' . $kolom, $row->april)
                ->setCellValue('K' . $kolom, $row->mei)
                ->setCellValue('L' . $kolom, $row->juni)
                ->setCellValue('M' . $kolom, $row->juli)
                ->setCellValue('N' . $kolom, $row->agustus)
                ->setCellValue('O' . $kolom, $row->september)
                ->setCellValue('P' . $kolom, $row->oktober)
                ->setCellValue('Q' . $kolom, $row->november)
                ->setCellValue('R' . $kolom, $row->desember)
                ->setCellValue('S' . $kolom, $row->total);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':S' . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', 'S') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function export_pencapaian_pertoko_pareto10($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';

        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN PENCAPAIAN PERTOKO PARETO 10" . $_title)
            ->setCellValue("A3", "Area : $e_area")
            ->setCellValue("A4", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Pencapaian Pertoko Pareto');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A6', 'No')
            ->setCellValue('B6', 'Tahun')
            ->setCellValue('C6', 'Kode')
            ->setCellValue('D6', 'Nama Pelanggan')
            ->setCellValue('E6', 'Kota')
            ->setCellValue('F6', 'Area')
            ->setCellValue('G6', 'Bulan')
            ->setCellValue('G7', 'Januari')
            ->setCellValue('H7', 'Februari')
            ->setCellValue('I7', 'Maret')
            ->setCellValue('J7', 'April')
            ->setCellValue('K7', 'Mei')
            ->setCellValue('L7', 'Juni')
            ->setCellValue('M7', 'Juli')
            ->setCellValue('N7', 'Agustus')
            ->setCellValue('O7', 'September')
            ->setCellValue('P7', 'Oktober')
            ->setCellValue('Q7', 'November')
            ->setCellValue('R7', 'Desember')
            ->setCellValue('S6', 'Total');

        $spreadsheet->getActiveSheet()->mergeCells('A1:S1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:S1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:S2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:S3');
        $spreadsheet->getActiveSheet()->mergeCells('A4:S4');

        $spreadsheet->getActiveSheet()->mergeCells('A6:A7');
        $spreadsheet->getActiveSheet()->mergeCells('B6:B7');
        $spreadsheet->getActiveSheet()->mergeCells('C6:C7');
        $spreadsheet->getActiveSheet()->mergeCells('D6:D7');
        $spreadsheet->getActiveSheet()->mergeCells('E6:E7');
        $spreadsheet->getActiveSheet()->mergeCells('F6:F7');
        $spreadsheet->getActiveSheet()->mergeCells('G6:R6');
        $spreadsheet->getActiveSheet()->mergeCells('S6:S7');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A6:S7');
        $spreadsheet->getActiveSheet()
            ->getStyle('A6:S7')
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $kolom = 8;
        $nomor = 1;

        $query = $this->mmaster->get_data_pencapaian_pertoko_pareto10($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->tahun)
                ->setCellValue('C' . $kolom, $row->i_customer)
                ->setCellValue('D' . $kolom, $row->e_customer_name)
                ->setCellValue('E' . $kolom, $row->e_city_name)
                ->setCellValue('F' . $kolom, $row->e_area)
                ->setCellValue('G' . $kolom, $row->januari)
                ->setCellValue('H' . $kolom, $row->februari)
                ->setCellValue('I' . $kolom, $row->maret)
                ->setCellValue('J' . $kolom, $row->april)
                ->setCellValue('K' . $kolom, $row->mei)
                ->setCellValue('L' . $kolom, $row->juni)
                ->setCellValue('M' . $kolom, $row->juli)
                ->setCellValue('N' . $kolom, $row->agustus)
                ->setCellValue('O' . $kolom, $row->september)
                ->setCellValue('P' . $kolom, $row->oktober)
                ->setCellValue('Q' . $kolom, $row->november)
                ->setCellValue('R' . $kolom, $row->desember)
                ->setCellValue('S' . $kolom, $row->total);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':S' . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', 'S') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
    }

    private function export_spb_detail($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';

        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN SPB DETAIL" . $_title)
            ->setCellValue("A3", "Area : $e_area")
            ->setCellValue("A4", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('SPB Detail');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A6', 'NO')
            ->setCellValue('B6', 'KD AREA')
            ->setCellValue('C6', 'AREA')
            ->setCellValue('D6', 'KD SALES')
            ->setCellValue('E6', 'SALES')
            ->setCellValue('F6', 'PERIODE')
            ->setCellValue('G6', 'NO DOKUMEN SPB')
            ->setCellValue('H6', 'TANGGAL SPB')
            ->setCellValue('I6', 'NO SJ')
            ->setCellValue('J6', 'TANGGAL SJ')
            ->setCellValue('K6', 'NO NOTA')
            ->setCellValue('L6', 'KD CUSTOMER')
            ->setCellValue('M6', 'NAMA CUSTOMER')
            ->setCellValue('N6', 'TIPE CUSTOMER')
            ->setCellValue('O6', 'ALAMAT CUSTOMER')
            ->setCellValue('P6', 'KOTA CUSTOMER')
            ->setCellValue('Q6', 'PLAFOND')
            ->setCellValue('R6', 'KODE PRODUK')
            ->setCellValue('S6', 'NAMA PRODUK')
            ->setCellValue('T6', 'SERIES')
            ->setCellValue('U6', 'KATEGORI')
            ->setCellValue('V6', 'SUBKATEGORI')
            ->setCellValue('W6', 'LAUNCHING')
            ->setCellValue('X6', 'HARGA')
            ->setCellValue('Y6', 'QTY SPB')
            ->setCellValue('Z6', 'QTY SJ')
            ->setCellValue('AA6', 'TOTAL SPB')
            ->setCellValue('AB6', 'TOTAL SJ')
            ->setCellValue('AC6', 'DISKON % SPB')
            ->setCellValue('AD6', 'DISKON SPB')
            ->setCellValue('AE6', 'DISKON SJ')
            ->setCellValue('AF6', 'PPN SPB')
            ->setCellValue('AG6', 'PPN SJ')
            ->setCellValue('AH6', 'NETTO SPB')
            ->setCellValue('AI6', 'NETTO SJ')
            ->setCellValue('AJ6', 'SELISIH QTY')
            ->setCellValue('AK6', 'SELISIH NETTO')
            ->setCellValue('AL6', 'STATUS')
            ->setCellValue('AM6', 'REFERENSI')
            ->setCellValue('AN6', 'KODE PROMO')
            ->setCellValue('AO6', 'ALASAN')
            ->setCellValue('AP6', 'PEMENUHAN')
            ->setCellValue('AQ6', 'BRAND');


        // S ADALAH KOLOM TERAKHIR NANTI SESUAIKAN SESUAI KOLOM TERAKHIR
        $spreadsheet->getActiveSheet()->mergeCells('A1:AQ1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:AQ1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:AQ2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:AQ3');
        $spreadsheet->getActiveSheet()->mergeCells('A4:AQ4');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A6:AQ6');
        $spreadsheet->getActiveSheet()
            ->getStyle('A6:AQ6')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

        $kolom = 7;
        $kolomAwal = 7;
        $nomor = 1;

        $query = $this->mmaster->get_data_spb_detail($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->i_area)
                ->setCellValue('C' . $kolom, $row->e_area)
                ->setCellValue('D' . $kolom, $row->i_sales)
                ->setCellValue('E' . $kolom, $row->e_sales)
                ->setCellValue('F' . $kolom, $row->e_periode)
                ->setCellValue('G' . $kolom, $row->i_document_spb)
                ->setCellValue('H' . $kolom, $row->d_document_spb)
                ->setCellValue('I' . $kolom, $row->i_document_sj)
                ->setCellValue('J' . $kolom, $row->d_document_sj)
                ->setCellValue('K' . $kolom, $row->i_document_nota)
                ->setCellValue('L' . $kolom, $row->i_customer)
                ->setCellValue('M' . $kolom, $row->e_customer_name)
                ->setCellValue('N' . $kolom, $row->type_customer)
                ->setCellValue('O' . $kolom, $row->alamat_customer)
                ->setCellValue('P' . $kolom, $row->kota_customer)
                ->setCellValue('Q' . $kolom, $row->v_plafon)
                ->setCellValue('R' . $kolom, $row->i_product_base)
                ->setCellValue('S' . $kolom, $row->e_product_basename)
                ->setCellValue('T' . $kolom, $row->series)
                ->setCellValue('U' . $kolom, $row->kategori)
                ->setCellValue('V' . $kolom, $row->subkategori)
                ->setCellValue('W' . $kolom, $row->d_launching)
                ->setCellValue('X' . $kolom, $row->v_price)
                ->setCellValue('Y' . $kolom, $row->qty_spb)
                ->setCellValue('Z' . $kolom, $row->qty_sj)
                ->setCellValue('AA' . $kolom, $row->total_spb)
                ->setCellValue('AB' . $kolom, $row->total_sj)
                ->setCellValue('AC' . $kolom, $row->n_diskon_total / 100)
                ->setCellValue('AD' . $kolom, $row->diskon_spb)
                ->setCellValue('AE' . $kolom, $row->diskon_sj)
                ->setCellValue('AF' . $kolom, $row->ppn_spb)
                ->setCellValue('AG' . $kolom, $row->ppn_sj)
                ->setCellValue('AH' . $kolom, $row->netto_spb)
                ->setCellValue('AI' . $kolom, $row->netto_sj)
                ->setCellValue('AJ' . $kolom, $row->selisih_qty)
                ->setCellValue('AK' . $kolom, $row->selisih_netto)
                ->setCellValue('AL' . $kolom, $row->status)
                ->setCellValue('AM' . $kolom, $row->i_referensi)
                ->setCellValue('AN' . $kolom, $row->i_promo_code)
                ->setCellValue('AO' . $kolom, $row->alasan)
                ->setCellValue('AP' . $kolom, $row->pemenuhan)
                ->setCellValue('AQ' . $kolom, $row->e_brand_name);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':AQ' . $kolom);

            $kolom++;
            $nomor++;
        }

        foreach (range('A', 'AQ') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $totalRow = $kolom;
        $kolomformula = $kolom - 1;

        $spreadsheet->setActiveSheetIndex(0)->setCellValue('A' . $totalRow, 'TOTAL');

        $spreadsheet->getActiveSheet()->mergeCells("A{$totalRow}:X{$totalRow}");
        $spreadsheet->getActiveSheet()->setCellValue("Y{$totalRow}", "=SUM(Y$kolomAwal:Y$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("Z{$totalRow}", "=SUM(Z$kolomAwal:Z$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AA{$totalRow}", "=SUM(AA$kolomAwal:AA$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AB{$totalRow}", "=SUM(AB$kolomAwal:AB$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AD{$totalRow}", "=SUM(AD$kolomAwal:AD$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AE{$totalRow}", "=SUM(AE$kolomAwal:AE$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AF{$totalRow}", "=SUM(AF$kolomAwal:AF$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AG{$totalRow}", "=SUM(AG$kolomAwal:AG$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AH{$totalRow}", "=SUM(AH$kolomAwal:AH$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AI{$totalRow}", "=SUM(AI$kolomAwal:AI$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AJ{$totalRow}", "=SUM(AJ$kolomAwal:AJ$kolomformula)");
        $spreadsheet->getActiveSheet()->setCellValue("AK{$totalRow}", "=SUM(AK$kolomAwal:AK$kolomformula)");

        // Style total row
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A{$totalRow}:AQ{$totalRow}");

        // Format angka ribuan tanpa desimal
        $spreadsheet->getActiveSheet()->getStyle("Q$kolomAwal:Q$totalRow")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("X$kolomAwal:X$totalRow")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("AA$kolomAwal:AB$totalRow")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("AD$kolomAwal:AI$totalRow")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("AK$kolomAwal:AK$totalRow")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("AC$kolomAwal:AC$totalRow")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }

    private function export_spb_vs_nota_perarea_salesman($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN SPB VS NOTA PER AREA PER SALESMAN" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->setTitle('Laporan SPB VS NOTA');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Area')
            ->setCellValue('C5', 'Salesman')
            ->setCellValue('D5', 'Nilai TARGET')
            ->setCellValue('E5', 'Nilai SPB')
            ->setCellValue('F5', 'Nilai SJ')
            ->setCellValue('G5', 'Nilai Nota');

        $spreadsheet->getActiveSheet()->mergeCells('A1:G1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:G1');
        $spreadsheet->getActiveSheet()->mergeCells('A2:G2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:G3');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:G5');

        $kolom = 6;
        $nomor = 1;

        $query = $this->mmaster->get_data_spb_vs_nota_perarea_salesman($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->e_area)
                ->setCellValue('C' . $kolom, $row->e_sales)
                ->setCellValue('D' . $kolom, $row->v_target)
                ->setCellValue('E' . $kolom, $row->v_spb)
                ->setCellValue('F' . $kolom, $row->v_sj)
                ->setCellValue('G' . $kolom, $row->v_nota);

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolom . ':G' . $kolom);

            $kolom++;
            $nomor++;
        }

        // total
        $formula_end = $kolom - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $kolom, '#')
            ->setCellValue('B' . $kolom, 'Total')
            ->setCellValue('D' . $kolom, "=SUM(D6:D$formula_end)")
            ->setCellValue('E' . $kolom, "=SUM(E6:E$formula_end)")
            ->setCellValue('F' . $kolom, "=SUM(F6:F$formula_end)")
            ->setCellValue('G' . $kolom, "=SUM(G6:G$formula_end)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$kolom:G$kolom");

        $spreadsheet->getActiveSheet()->mergeCells("B$kolom:C$kolom");


        foreach (range('A', 'G') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("B6:C$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("D6:G$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
    }



    private function customer_npwp($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area_name = $this->db->query("SELECT e_area FROM produksi.tr_area WHERE i_area = '$i_area' AND '$this->id_company' = any(id_company) LIMIT 1 ")->row();
        $e_area_name = ($e_area_name) ? $e_area_name->e_area : 'NASIONAL';
        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        /** excel */
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $h = 4;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', "Customer NPWP" . $_title)
            ->setCellValue('A2', check_constant('NmPerusahaan'))
            ->setCellValue('A3', "Area : $e_area_name")
            ->setCellValue('A' . $h, 'No')
            ->setCellValue('B' . $h, 'KdArea')
            ->setCellValue('C' . $h, 'Area')
            ->setCellValue('D' . $h, 'KdLang')
            ->setCellValue('E' . $h, 'Nama Customer')
            ->setCellValue('F' . $h, 'Status PKP')
            ->setCellValue('G' . $h, 'NPWP')
            ->setCellValue('H' . $h, 'Nama NPWP')
            ->setCellValue('I' . $h, 'Alamat NPWP')
            ->setCellValue('J' . $h, 'NIK')
            ->setCellValue('K' . $h, 'Nama NIK')
            ->setCellValue('L' . $h, 'Alamat NIK')
            ->setCellValue('M' . $h, 'Status Aktif');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:M4');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A' . $h . ':M' . $h);
        $query = $this->mmaster->get_customer_npwp($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);

        $i = 5;
        $x = 5;
        $nomor = 1;
        foreach ($query->result() as $row) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $i, $nomor)
                ->setCellValue('B' . $i, $row->i_area)
                ->setCellValue('C' . $i, $row->e_area)
                ->setCellValue('D' . $i, $row->i_customer)
                ->setCellValue('E' . $i, $row->e_customer_name)
                ->setCellValue('F' . $i, $row->pkp)
                ->setCellValue('G' . $i, $row->i_customer_npwp)
                ->setCellValue('H' . $i, $row->e_customer_npwp)
                ->setCellValue('I' . $i, $row->i_customer_npwp_address)
                ->setCellValue('J' . $i, $row->i_nik)
                ->setCellValue('K' . $i, $row->e_nik_name)
                ->setCellValue('L' . $i, $row->e_nik_alamat)
                ->setCellValue('M' . $i, $row->status_customer);
            $i++;
            $nomor++;
        }
        $last = $i - 1;
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':M' . $last);
    }

    public function get_list_area()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all bagian */
        $all_area[] = [
            'id' => '0',
            'text' => 'ALL - SEMUA AREA',
        ];
        $query = $this->mmaster->get_area_cover($this->id_company, null, $q, $this->username);
        foreach ($query->result() as $row) {
            $all_area[] = [
                'id' => $row->i_area,
                'text' => $row->i_area . ' - ' . $row->e_area,
            ];
        }


        if (count($all_area) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_area;
        }

        echo json_encode($response);
    }

    public function get_list_supplier_group()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all bagian */
        $all_group[] = [
            'id' => '0',
            'text' => 'ALL - SEMUA GROUP',
        ];
        $query = $this->mmaster->get_list_supplier_group($this->id_company);
        foreach ($query->result() as $row) {
            $all_group[] = [
                'id' => $row->i_supplier_group,
                'text' => $row->i_supplier_group . ' - ' . $row->e_supplier_group_name,
            ];
        }


        if (count($all_group) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_group;
        }

        echo json_encode($response);
    }

    public function get_list_customer()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        $i_supplier_group = $this->input->get('i_supplier_group');
        $i_area = $this->input->get('i_area');
        /** custom all bagian */
        $all_customer[] = [
            'id' => '0',
            'text' => 'ALL - SEMUA CUSTOMER',
        ];
        $query = $this->mmaster->get_list_customer($q, $this->id_company, $i_supplier_group, $i_area);
        foreach ($query->result() as $row) {
            $all_customer[] = [
                'id' => $row->id,
                'text' => $row->i_customer . ' - ' . $row->e_customer_name,
            ];
        }


        if (count($all_customer) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_customer;
        }

        echo json_encode($response);
    }

    public function get_list_brand()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        $query = $this->mmaster->get_list_brand($q, $this->id_company);
        foreach ($query->result() as $row) {
            $all_brand[] = [
                'id' => $row->i_brand,
                'text' => $row->e_brand_name,
            ];
        }


        if (count($all_brand) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_brand;
        }

        echo json_encode($response);
    }

    private function get_data_excel_spbsjnota_perarea($spreadsheet, $date_from, $date_to, $i_area, $i_brand, $i_status, $shared_styles = [], $i_supplier_group = null)
    {
        $e_area = 'Nasional';
        if ((int) $i_area > 0) {
            $query = $this->mmaster->get_area($this->id_company, $i_area);
            $e_area = $query->row()->e_area;
        }

        $sharedStyle1 = @$shared_styles['sharedStyle1'];
        $sharedStyle2 = @$shared_styles['sharedStyle2'];
        $sharedStyle3 = @$shared_styles['sharedStyle3'];

        $_title = '';
        if ($i_supplier_group != null && $i_supplier_group != '') {
            $_title = $this->mmaster->get_e_supplier_group_name($this->id_company, $i_supplier_group);
            $_title = " ($_title)";
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "LAPORAN SPB, SJ, NOTA PER AREA" . $_title)
            ->setCellValue("A3", "Periode : $date_from s/d $date_to");

        $spreadsheet->getActiveSheet()->mergeCells('A1:T1');
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:T1');

        $spreadsheet->getActiveSheet()->setTitle('Laporan Per Area');

        $spreadsheet->setActiveSheetIndex(0)
            /* BARIS 1 */
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'Kode Area')
            ->setCellValue('C5', 'Area')
            ->setCellValue('D5', 'Brand')
            ->setCellValue('E5', 'Target')
            ->setCellValue('F5', 'Belum Approve')
            ->setCellValue('J5', 'Sudah Approve')
            ->setCellValue('N5', 'SJ')
            ->setCellValue('O5', 'Tgt/SJ')
            ->setCellValue('P5', 'Nota')
            ->setCellValue('Q5', 'Tgt/Nota')
            ->setCellValue('R5', 'SPB/Nota')
            ->setCellValue('S5', 'Retur')
            ->setCellValue('T5', 'Tgt/Retur')
            /* BARIS 2 */
            ->setCellValue('F6', 'Nilai SPB')
            ->setCellValue('G6', 'Harga Jual')
            ->setCellValue('H6', 'Qty')
            ->setCellValue('I6', 'Tgt/SPB')
            ->setCellValue('J6', 'Nilai SPB')
            ->setCellValue('K6', 'Harga Jual')
            ->setCellValue('L6', 'Qty')
            ->setCellValue('M6', 'Tgt/SPB')
        ;

        /* COLSPAN */
        $spreadsheet->getActiveSheet()->mergeCells('F5:I5');
        $spreadsheet->getActiveSheet()->mergeCells('J5:M5');


        /* ROWSPAN */
        $spreadsheet->getActiveSheet()->mergeCells('A5:A6');
        $spreadsheet->getActiveSheet()->mergeCells('B5:B6');
        $spreadsheet->getActiveSheet()->mergeCells('C5:C6');
        $spreadsheet->getActiveSheet()->mergeCells('D5:D6');
        $spreadsheet->getActiveSheet()->mergeCells('E5:E6');
        $spreadsheet->getActiveSheet()->mergeCells('N5:N6');
        $spreadsheet->getActiveSheet()->mergeCells('O5:O6');
        $spreadsheet->getActiveSheet()->mergeCells('P5:P6');
        $spreadsheet->getActiveSheet()->mergeCells('Q5:Q6');
        $spreadsheet->getActiveSheet()->mergeCells('R5:R6');
        $spreadsheet->getActiveSheet()->mergeCells('S5:S6');
        $spreadsheet->getActiveSheet()->mergeCells('T5:T6');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, 'A5:T6');

        $kolom = 7;
        $kolomAwal = 7;
        $nomor = 1;

        $query = $this->mmaster->get_spbsjnota_perarea($search = "", $offset = null, $limit = null, $date_from, $date_to, $i_area, $i_brand, $i_brand, $no_limit = true, $this->id_company, $i_status, $this->username, $i_supplier_group);
        foreach ($query->result() as $row) {

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $kolom, $nomor)
                ->setCellValue('B' . $kolom, $row->i_area)
                ->setCellValue('C' . $kolom, $row->e_area)
                ->setCellValue('D' . $kolom, $row->e_brand_name)
                ->setCellValue('E' . $kolom, $row->v_target)
                ->setCellValue('F' . $kolom, $row->v_netto_waiting)
                ->setCellValue('G' . $kolom, $row->v_dpp_waiting)
                ->setCellValue('H' . $kolom, $row->n_qty_waiting)
                ->setCellValue('I' . $kolom, $row->v_target_to_spb_waiting / 100)
                ->setCellValue('J' . $kolom, $row->v_netto_final)
                ->setCellValue('K' . $kolom, $row->v_dpp_final)
                ->setCellValue('L' . $kolom, $row->n_qty_final)
                ->setCellValue('M' . $kolom, $row->v_target_to_spb_final / 100)
                ->setCellValue('N' . $kolom, $row->v_netto_sj)
                ->setCellValue('O' . $kolom, $row->v_target_to_sj_final / 100)
                ->setCellValue('P' . $kolom, $row->v_netto_nota)
                ->setCellValue('Q' . $kolom, $row->v_target_to_nota_final / 100)
                ->setCellValue('R' . $kolom, $row->v_spb_to_nota_final / 100)
                ->setCellValue('S' . $kolom, $row->v_netto_kn)
                ->setCellValue('T' . $kolom, $row->v_target_to_kn_final / 100)
            ;
            $kolom++;
            $nomor++;
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $kolomAwal . ':T' . $kolom);

        // total
        $formula_end = $kolom - 1;
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A' . $kolom, '#')
            ->setCellValue('B' . $kolom, 'Total')
            ->setCellValue('E' . $kolom, "=SUM(E$kolomAwal:E$formula_end)")
            ->setCellValue('F' . $kolom, "=SUM(F$kolomAwal:F$formula_end)")
            ->setCellValue('G' . $kolom, "=SUM(G$kolomAwal:G$formula_end)")
            ->setCellValue('H' . $kolom, "=SUM(H$kolomAwal:H$formula_end)")
            ->setCellValue('I' . $kolom, "=F$kolom/E$kolom)")
            ->setCellValue('M' . $kolom, "=J$kolom/E$kolom)")
            ->setCellValue('O' . $kolom, "=N$kolom/E$kolom)")
            ->setCellValue('Q' . $kolom, "=P$kolom/E$kolom)")
            ->setCellValue('R' . $kolom, "=(F$kolom+J$kolom)/P$kolom")
            ->setCellValue('T' . $kolom, "=S$kolom/E$kolom)")
            ->setCellValue('J' . $kolom, "=SUM(J$kolomAwal:J$formula_end)")
            ->setCellValue('K' . $kolom, "=SUM(K$kolomAwal:K$formula_end)")
            ->setCellValue('L' . $kolom, "=SUM(L$kolomAwal:L$formula_end)")
            ->setCellValue('N' . $kolom, "=SUM(N$kolomAwal:N$formula_end)")
            ->setCellValue('P' . $kolom, "=SUM(P$kolomAwal:P$formula_end)")
            ->setCellValue('S' . $kolom, "=SUM(S$kolomAwal:S$formula_end)");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$kolom:T$kolom");


        foreach (range('B', 'T') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle("B$kolomAwal:D$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("E$kolomAwal:G$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("I$kolomAwal:I$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()->getStyle("J$kolomAwal:K$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("M$kolomAwal:M$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()->getStyle("O$kolomAwal:O$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()->getStyle("N$kolomAwal:N$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("P$kolomAwal:P$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("Q$kolomAwal:R$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
        $spreadsheet->getActiveSheet()->getStyle("S$kolomAwal:S$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        $spreadsheet->getActiveSheet()->getStyle("T$kolomAwal:T$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }
}


/* End of file Cform.php */
