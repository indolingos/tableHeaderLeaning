<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
/* use PhpOffice\PhpSpreadsheet\Style\Fill; */
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment; */
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '20710';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->id_company = $this->session->userdata('id_company');
        $this->username = $this->session->userdata('username');

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    public function index()
    {
        $i_document_column = 'COALESCE(i_document_new, i_document)';
        /* if ($this->id_company == '30') {
            $i_document_column = 'i_document_new';
        } */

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
        
        $f_filter = $this->input->post('f_filter', true);
        if ($f_filter == '') {
            $f_filter = $this->uri->segment(6);
        }

        $i_nota_mulai = $this->input->post('i_nota_mulai', TRUE);
        if ($i_nota_mulai == '') {
            $i_nota_mulai = $this->uri->segment(7);
            if ($i_nota_mulai == '') {
                $i_nota_mulai = '0';
            }
        }
        $i_nota_akhir = $this->input->post('i_nota_akhir', TRUE);
        if ($i_nota_akhir == '') {
            $i_nota_akhir = $this->uri->segment(8);
            if ($i_nota_akhir == '') {
                $i_nota_akhir = '0';
            }
        }

        $i_nota_satuan = $this->input->post('i_nota_satuan', true);
        if ($i_nota_satuan == '') {
            $i_nota_satuan = $this->uri->segment(9);
            if($i_nota_satuan == '') {
                $i_nota_satuan = null;
            }
        }

        // var_dump($i_nota_mulai, $i_nota_akhir);
        $i_nota_id_mulai = '( Pilih Nota )';
        if ($i_nota_mulai != '0') {
            $i_nota_id_mulai = $this->db->query("SELECT $i_document_column ||' ( '||to_char(d_document, 'dd-mm-yyyy')||' )' AS i_nota_id  FROM tm_nota_penjualan WHERE ('$i_nota_mulai' = ANY (ARRAY[i_document, i_document_new])) AND i_status = '6' AND id_company = '$this->id_company' ")->row()->i_nota_id;
        }

        $i_nota_id_akhir = '( Pilih Nota )';
        if ($i_nota_akhir != '0') {
            $i_nota_id_akhir = $this->db->query("SELECT $i_document_column ||' ( '||to_char(d_document, 'dd-mm-yyyy')||' )' AS i_nota_id FROM tm_nota_penjualan WHERE ('$i_nota_akhir' = ANY (ARRAY[i_document, i_document_new])) AND i_status = '6' AND id_company = '$this->id_company' ")->row()->i_nota_id;
        }

        $data_nota = $this->mmaster->data_nota($dfrom, $dto, $f_filter, $i_nota_mulai, $i_nota_akhir, $i_nota_satuan);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'i_nota_mulai'      => $i_nota_mulai,
            'i_nota_akhir'      => $i_nota_akhir,
            'i_nota_id_mulai'   => $i_nota_id_mulai,
            'i_nota_id_akhir'   => $i_nota_id_akhir,
            'f_filter'           => $f_filter,
            'i_nota_satuan'     => $i_nota_satuan,
            'data_nota'         => $data_nota
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    public function get_nota()
    {
        $filter = [];
        $dfrom = $this->input->get('dfrom');
        $dto = $this->input->get('dto');
        $data = $this->mmaster->get_nota($dfrom, $dto);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->i_nota_id,
                'text' => $row->i_nota_id,
            );
        }

        echo json_encode($filter);
    }

    public function get_list_document()
    {
        $filter = [];
        $cari   = $this->input->post('q');
        $cari = trim($cari);
        $dfrom = $this->input->post('dfrom');
        $d_from = date('Y-m-d', strtotime($dfrom));

        $dto = $this->input->post('dto');
        $d_to = date('Y-m-d', strtotime($dto));

        $id_company = $this->session->userdata('id_company');
        $data   = $this->mmaster->get_list_document($id_company, $d_from, $d_to, $cari);
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_document,
                'text' => $key->i_document,
            );
        }
        echo json_encode($filter);
    }

    public function export()
    {
        ob_clean();
        $i_nota_mulai = ($this->input->post('i_nota_mulai', TRUE) != '' ? $this->input->post('i_nota_mulai', TRUE) : $this->uri->segment(3));
        $i_nota_akhir = ($this->input->post('i_nota_akhir', TRUE) != '' ? $this->input->post('i_nota_akhir', TRUE) : $this->uri->segment(4));
        $i_nota_satuan = ($this->input->post('i_nota_satuan', TRUE) != '' ? $this->input->post('i_nota_satuan', TRUE) : $this->uri->segment(5));
        $dfrom = formatYMD($this->input->post('dfrom'));
		$dto = formatYMD($this->input->post('dto'));
		$data_nota = json_decode(base64_decode($this->input->post('data_nota')));

        // Nama file untuk unduhan
        if($i_nota_mulai != '0' && $i_nota_akhir != '0') {
            $filename = 'efaktur_' . $this->id_company . '_' . $dfrom . '_' . $dto . '_' . $i_nota_mulai . '_' . $i_nota_akhir . '.xml';
        } else if ($i_nota_satuan != '') {
            $filename = 'efaktur_' . $this->id_company . '_' . $dfrom . '_' . $dto . '_' . $i_nota_satuan . '.xml';
        } else {
            $filename = 'efaktur_' . $this->id_company . '_' . $dfrom . '_' . $dto . '.xml';
        }

        $npwp = check_constant('NPWPPerusahaan');
        if ($npwp == null || $npwp == '') {
            echo 'NPWP tidak ditemukan. Harap tambahkan NPWP Perusahaan terlebih dahulu'; die;
        }

        $TIN = preg_replace('/[^a-zA-Z0-9 ]/', '', $npwp);

        // Inisialisasi string XML
        $xml  = '<?xml version="1.0" encoding="utf-8" ?>' . "\n";
        $xml .= $this->open_tag('TaxInvoiceBulk xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:noNamespaceSchemaLocation="TaxInvoice.xsd"');
        $xml .= $this->additem('TIN', $TIN, 1);
        $xml .= $this->open_tag('ListOfTaxInvoice', 1);

        // Ambil data faktur
        // $data = $this->mmaster->data_header_xml($dfrom, $dto, $i_nota_mulai, $i_nota_akhir);
        if (!empty($data_nota)/* $data->num_rows() > 0 */) {
            foreach ($data_nota as $row) {
                if(json_decode($row) == null) {
                    continue;
                }
                $row = json_decode($row)[0];
                $xml .= $this->open_tag('TaxInvoice', 2);
                $xml .= $this->additem('TaxInvoiceDate', $row->taxinvoicedate, 3);
                $xml .= $this->additem('TaxInvoiceOpt', 'Normal', 3);
                $xml .= $this->additem('TrxCode', '04', 3);
                $xml .= $this->additem('AddInfo', '', 3);
                $xml .= $this->additem('CustomDoc', '', 3);
                $xml .= $this->additem('RefDesc', $row->refdesc, 3);
                $xml .= $this->additem('FacilityStamp', '', 3);
                $xml .= $this->additem('SellerIDTKU', $row->selleridtku, 3);
                $xml .= $this->additem('BuyerTin', $row->buyertin, 3);
                $xml .= $this->additem('BuyerDocument', $row->buyerdocument, 3);
                $xml .= $this->additem('BuyerCountry', $row->buyercountry, 3);
                $xml .= $this->additem('BuyerDocumentNumber', $row->buyerdocumentnumber, 3);
                $xml .= $this->additem('BuyerName', $row->buyername, 3);
                $xml .= $this->additem('BuyerAdress', $row->buyeradress, 3);
                $xml .= $this->additem('BuyerEmail', $row->buyeremail, 3);
                $xml .= $this->additem('BuyerIDTKU', $row->buyeridtku, 3);

                // Tambahkan data detail
                $xml .= $this->open_tag('ListOfGoodService', 3);
                // $details = $this->mmaster->data_detail_xml($row->i_nota);
                foreach ($row->detailnota as $detail/* $details->result() as $detail */) {
                    $xml .= $this->open_tag('GoodService', 4);
                    $xml .= $this->additem('Opt',  $detail->opt, 5);
                    $xml .= $this->additem('Code',  $detail->code, 5);
                    $xml .= $this->additem('Name',  htmlspecialchars($detail->name), 5);
                    $xml .= $this->additem('Unit',  $detail->unit, 5);
                    $xml .= $this->additem('Price',  $detail->price, 5);
                    $xml .= $this->additem('Qty',  $detail->qty, 5);
                    $xml .= $this->additem('TotalDiscount',  $detail->totaldiscount, 5);
                    $xml .= $this->additem('TaxBase',  $detail->taxbase, 5);
                    $xml .= $this->additem('OtherTaxBase',  $detail->othertaxbase, 5);
                    $xml .= $this->additem('VATRate',  $detail->vatrate, 5);
                    $xml .= $this->additem('VAT',  $detail->vat, 5);
                    $xml .= $this->additem('STLGRate',  0, 5);
                    $xml .= $this->additem('STLG',  0, 5);
                    $xml .= $this->close_tag('GoodService', 4);
                }
                $xml .= $this->close_tag('ListOfGoodService', 3);

                $xml .= $this->close_tag('TaxInvoice', 2);
            }
        }

        $xml .= $this->close_tag('ListOfTaxInvoice', 1);
        $xml .= $this->close_tag('TaxInvoiceBulk');

        // Set header agar file langsung terdownload
        header('Content-Type: application/xml');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($xml));
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Output XML
        echo $xml;

        // Hentikan eksekusi
        exit;
    }

    private function open_tag($tag, $indent = 0)
    {
        $tag  = trim($tag);
        return str_repeat("\t", $indent) . "<$tag>" . "\n";
    }

    private function close_tag($tag, $indent = 0)
    {
        $tag  = trim($tag);
        return str_repeat("\t", $indent) . "</$tag>" . "\n";
    }

    private function additem($tag, $text = '', $indent = 0)
    {
        $tag  = trim($tag);
        $text = trim($text);
        if ($text != '') {
            return str_repeat("\t", $indent) . "<$tag>$text</$tag>" . "\n";
        } else {
            return str_repeat("\t", $indent) . "<$tag/>" . "\n";
        }
    }

    public function load()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $filename = $this->id_company . "_xml_tax_load.xls";
        $aray = array();
        $aray_detail = array();
        $aray_header = array();

        $config = array(
            'upload_path'   => FCPATH . "/import/export_xml/",
            'allowed_types' => "xls|xlsx",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("uploadfile")) {
            $data = array('upload_data' => $this->upload->data());

            $inputFileName = "./import/export_xml/" . $filename;
            $spreadsheet   = IOFactory::load($inputFileName);
            $worksheet     = $spreadsheet->getActiveSheet();
            $sheet         = $spreadsheet->getSheet(0);
            $hrow          = $sheet->getHighestDataRow('A');
            $hcolumn       = $sheet->getHighestDataColumn();
            $abjad = [];
            foreach (excelColumnRange('A', 'ZZ') as $row) {
                $abjad[] = $row;
            }
            $index_high_column = array_search($hcolumn, $abjad);
            for ($n = 1; $n <= $hrow; $n++) {
                if($n > 1) {
                    for ($m = 0; $m <= $index_high_column; $m++) {
                        $cell = $abjad[$m] . $n;
                        $cell_value = strtoupper($spreadsheet->getActiveSheet()->getCell($cell)->getValue());
                        $aray[$m] = $cell_value;
                    }
                    $aray_detail[] = $aray;
                } else {
                    for ($m = 0; $m <= $index_high_column; $m++) {
                        $cell = $abjad[$m] . $n;
                        $cell_value = strtoupper($spreadsheet->getActiveSheet()->getCell($cell)->getValue());
                        $aray_header[$m] = $cell_value;
                    }
                }
            }

            $data = array(
                'header' => $aray_header,
                'detail' => $aray_detail
            );

            $param = array(
                'folder'        => $this->global['folder'],
                'title'         => "Upload " . $this->global['title'],
                'title_list'    => $this->global['title'],
                'data'    	    => $data,
                'status'        => 'berhasil',
                'sama'          => true,
            );
            echo json_encode($param);
        } else {
            $param =  array(
                'status'        => 'gagal',
                'data'          => $data,
                'sama'          => false
            );
            echo json_encode($param);
        }
    }

    public function update_nota()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data_nota = json_decode($this->input->post('data_nota'));

        $this->db->trans_begin();
        if(!empty($data_nota)) {
            foreach($data_nota as $row) {
                $i_seri_pajak = $row->i_seri_pajak;
                $d_seri_pajak = substr($row->d_seri_pajak, 0, 10);
                $i_referensi_nota = $row->i_referensi_nota;
                if($i_seri_pajak != '' && $d_seri_pajak != '' && $i_referensi_nota != '') {
                    $check_nota = $this->mmaster->check_nota($i_referensi_nota);
                    if($check_nota->num_rows() > 0) {
                        $this->mmaster->update_nota($i_seri_pajak, $d_seri_pajak, $i_referensi_nota);
                    } else {
                        $data = array(
                            'sukses' => false,
                            'ada'	 => true,
                            'message'=> "Tidak ada referensi nota ".$i_referensi_nota." dalam database, silahkan cek terlebih dahulu"
                        );
                        echo json_encode($data);
                        return;
                    }
                }
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'ada'	 => true,
                    'message'=> 'Data seri pajak nota gagal di update!'
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Nota : ' . $i_referensi_nota);
                $data = array(
                    'sukses' => true,
                    'ada'	 => true,
                    'message'=> 'Data seri pajak nota berhasil di update!'
                );
            }
        } else {
            $data = array(
                'sukses' => false,
                'ada'	 => false,
                'message'=> 'Tidak ada data yang akan di update! Harap periksa tabel preview apakah ada data atau tidak'
            );
        }
		echo json_encode($data);
    }
}
/* End of file Cform.php */
