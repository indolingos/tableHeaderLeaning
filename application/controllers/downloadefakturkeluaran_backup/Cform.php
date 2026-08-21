<?php
defined('BASEPATH') or exit('No direct script access allowed');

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

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    public function index()
    {
        $d = new DateTime();
        $one_month = new DateInterval('P1M');
        $one_month_ago = new DateTime();
        $one_month_ago->sub($one_month);

        // Output the microseconds.

        $awal  = $one_month_ago->format('d-m-Y');
        $blalu = $one_month_ago->format('m');
        $tlalu = $one_month_ago->format('Y');

        $akhir = $d->format('d-m-Y');
        $bnow  = $d->format('m');
        $tnow  = $d->format('Y');

        //echo $blalu."'".$tlalu."'".$awal."'".$akhir."'".$bnow."'".$tnow;

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            // 'blalu'         => $blalu,
            // 'tlalu'         => $tlalu,
            'dfrom'         => $awal,
            'dto'           => $akhir,
            'bnow'          => $bnow,
            'tnow'          => $tnow,
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    function data()
    {
        // $pbulan  = $this->input->post('pbulan');
        // $ptahun  = $this->input->post('ptahun');

        //  if($pbulan==''){
        //      $pbulan=$this->uri->segment(4);
        //  }
        //  if($ptahun==''){
        //      $ptahun=$this->uri->segment(5);
        //  }
        //  $datenow = "01-".$pbulan."-".$ptahun;
        //  $d = new DateTime($datenow);
        //  $one_month = new DateInterval('P1M');
        //  $one_month_ago = new DateTime($datenow);
        //  $one_month_ago->sub($one_month);

        //  $awal  = $d->format('01-m-Y');
        //  $akhir = $d->format('t-m-Y');

        //  $blalu = $one_month_ago->format('m');
        //  $tlalu = $one_month_ago->format('Y');

        //  $bnow  = $d->format('m');
        //  $tnow  = $d->format('Y');


        $dto = $this->uri->segment(4);
        $jenis = $this->uri->segment(5);
        $partner = $this->uri->segment(6);

        // var_dump($dfrom, $dto, $partner);
        // die();

        // $from = explode("-", $dfrom);
        // $tgl= $from[0];
        // $bln= $from[1];
        // $thn= $from[2];

        // $to = explode("-", $dto);
        // $tgl2= $to[0];
        // $bln2= $to[1];
        // $thn2= $to[2];


        //$datenow = "01-".$pbulan."-".$ptahun;
        // $d = new DateTime($dto);
        // $one_month = new DateInterval('P1M');
        // $one_month_ago = new DateTime($dfrom);
        // $one_month_ago->sub($one_month);

        // // $awal  = $d->format('01-m-Y');
        // // $akhir = $d->format('d-m-Y');
        // $blalu = $one_month_ago->format('m');
        // $tlalu = $one_month_ago->format('Y');
        // $bnow  = $d->format('m');
        // $tnow  = $d->format('Y');


        // $one_day = new DateInterval('P1D');
        // $one_day_ago = new DateTime($dfrom);
        // $one_day_ago->sub($one_day);

        // $djangka = new DateTime($dfrom);
        // $dawal  = $djangka->format('01-m-Y');
        // $dlalu_j = $one_day_ago->format('d');
        // $blalu_j = $one_day_ago->format('m');
        // $tlalu_j = $one_day_ago->format('Y');

        // $dakhir = $dlalu_j."-".$blalu_j."-".$tlalu_j;
        // $partner2;
        // if ($dawal == $dfrom) {
        //     $partner2 = "xx";
        // } else {
        //     $partner2 = $partner;
        // }


        //var_dump($blalu."'".$tlalu."'".$dfrom."'".$dto."'".$bnow."'".$tnow."'".$partner."'".$dawal."'".$dakhir."'".$partner2);
        //die();
        echo $this->mmaster->data($dto, $jenis, $partner);
    }

    public function partner()
    {
        $filter = [];
        $cari   = $this->input->get('q');
        $data   = $this->mmaster->partner($cari, $this->input->get('jenis'));
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_customer,
                'text' => $key->i_customer . " - " . $key->e_customer_name . " - " . $key->e_customer_npwp,
            );
        }
        echo json_encode($filter);
    }

    public function get_list_document()
    {
        $filter = [];
        $cari   = $this->input->post('q');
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
        // $data = check_role($this->i_menu, 2);
        // if(!$data){
        //     redirect(base_url(),'refresh');
        // }

        $dfrom = $this->uri->segment(4);
        $dto = $this->uri->segment(5);
        $i_document_awal = $this->uri->segment(6);
        $i_document_akhir = $this->uri->segment(7);
        $id_company = $this->session->userdata('id_company');

        // generate i pajak
        $result = $this->mmaster->generate_i_pajak($id_company, $i_document_awal, $i_document_akhir);
        if ($result == 0) {
            echo "Nomor Seri Pajak Habis Terpakai, Silakan menambahkan nomor seri baru atau menghubungi admin";
        }
        $now = gmdate("D, d M Y H:i:s");
        $filename = "efaktur(" . $dfrom . "_" . $dto . ").csv";
        header("Content-Type: text/csv");
        header("Content-Disposition: attachment;filename={$filename}");

        // header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        // header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        // header("Last-Modified: {$now} GMT");

        // // force download  
        // header("Content-Type: application/force-download");
        // header("Content-Type: application/octet-stream");
        // header("Content-Type: application/download");

        // // disposition / encoding on response body
        // header("Content-Disposition: attachment;filename={$filename}");
        // header("Content-Transfer-Encoding: binary");

        $out = fopen('php://output', 'w');
        //$out    = fopen('export/pajakkeluaran/'.$filename,'w');

        // header default
        fputcsv($out, array("FK", "KD_JENIS_TRANSAKSI", "FG_PENGGANTI", "NOMOR_FAKTUR", "MASA_PAJAK", "TAHUN_PAJAK", "TANGGAL_FAKTUR", "NPWP", "NAMA", "ALAMAT_LENGKAP", "JUMLAH_DPP", "JUMLAH_PPN", "JUMLAH_PPNMBM", "ID_KETERANGAN_TAMBAHAN", "FG_UANG_MUKA", "UANG_MUKA_DPP", "UANG_MUKA_PPN", "UANG_MUKA_PPNBM", "REFERENSI", "KODE_DOKUMEN_PENDUKUNG"));
        fputcsv($out, array("LT", "NPWP", "NAMA", "JALAN", "BLOK", "NOMOR", "RT", "RW", "KECAMATAN", "KELURAHAN", "KABUPATEN", "PROPINSI", "KODE_POS", "NOMOR_TELEPON"));
        fputcsv($out, array("OF", "KODE_OBJEK", "NAMA", "HARGA_SATUAN", "JUMLAH_BARANG", "HARGA_TOTAL", "DISKON", "DPP", "PPN", "TARIF_PPNBM", "PPNBM"));

        // data
        $id_headers = [];
        $query = $this->mmaster->get_data_export_csv($id_company, $i_document_awal, $i_document_akhir);
        foreach ($query->result() as $row) {
            // line header
            $header = [
                'FK',
                '1',
                '0',
                $row->i_pajak,
                date('m', strtotime($row->d_terima_faktur)),
                date('Y', strtotime($row->d_terima_faktur)),
                date('d/m/Y', strtotime($row->d_terima_faktur)),
                $row->i_customer_npwp,
                $row->e_customer_name,
                $row->e_customer_address,
                $row->v_dpp,
                $row->v_total_ppn,
                '0',
                '0',
                '0',
                '0',
                '0',
                '0',
                $row->i_faktur_komersial,
                '0'
            ];

            $is_header_exist = array_search($row->id, $id_headers);
            if ($is_header_exist === false) {
                $id_headers[] = $row->id;
                fputcsv($out, $header);
            }

            // line items
            $item = [
                'OF',
                $row->i_product_base,
                "$row->e_product_basename $row->e_color_name $row->e_size_name",
                $row->v_price,
                $row->n_quantity,
                $row->v_total,
                $row->v_diskon_total,
                $row->v_ppn,
                '0',
                '0',
                '0',
                '0',
                '0',
                '0',
                '0',
                '0',
                '0',
                '0',
                '0',
            ];

            fputcsv($out, $item);
        }

        fclose($out);
        //var_dump($out);
        die();
    }

    public function check_and_export()
    {
        $i_document_awal = $this->uri->segment(6);
        $i_document_akhir = $this->uri->segment(7);
        $cb_faktur_pengganti = $this->uri->segment(8);
        $id_company = $this->session->userdata('id_company');

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom' => $this->uri->segment(4),
            'dto' => $this->uri->segment(5),
            'i_document_awal' => $i_document_awal,
            'i_document_akhir' => $i_document_akhir,
            'cb_faktur_pengganti' => $cb_faktur_pengganti
        );

        $message = null;
        // generate i pajak
        $result = $this->mmaster->generate_i_pajak($id_company, $i_document_awal, $i_document_akhir);
        if ($result == 0) {
            $message = "Nomor Seri Pajak Habis Terpakai, Silakan menambahkan nomor seri baru atau menghubungi admin";
            $this->session->set_flashdata('message', $message);
        }

        $data['message'] = $message;
        $this->load->view($this->global['folder'] . '/vformmain_csv', $data);
    }

    public function generate_csv()
    {
        ob_clean();
        $dfrom = $this->uri->segment(4);
        $dto = $this->uri->segment(5);
        $i_document_awal = $this->uri->segment(6);
        $i_document_akhir = $this->uri->segment(7);
        $cb_faktur_pengganti = $this->uri->segment(8);
        $id_company = $this->session->userdata('id_company');

        $faktur_pengganti = '0';
        if ($cb_faktur_pengganti == 't') {
            $faktur_pengganti = '1';
        }

        $now = gmdate("D, d M Y H:i:s");
        $filename = "E-faktur_" . $i_document_awal . "-" . $i_document_akhir . ".csv";
        header("Content-Type: text/csv");
        header("Content-Disposition: attachment;filename={$filename}");
        header("Last-Modified: {$now} GMT");

        $out = fopen('php://output', 'w');

        // header default
        fputcsv($out, array("FK", "KD_JENIS_TRANSAKSI", "FG_PENGGANTI", "NOMOR_FAKTUR", "MASA_PAJAK", "TAHUN_PAJAK", "TANGGAL_FAKTUR", "NPWP", "NAMA", "ALAMAT_LENGKAP", "JUMLAH_DPP", "JUMLAH_PPN", "JUMLAH_PPNMBM", "ID_KETERANGAN_TAMBAHAN", "FG_UANG_MUKA", "UANG_MUKA_DPP", "UANG_MUKA_PPN", "UANG_MUKA_PPNBM", "REFERENSI", "KODE_DOKUMEN_PENDUKUNG"));
        fputcsv($out, array("LT", "NPWP", "NAMA", "JALAN", "BLOK", "NOMOR", "RT", "RW", "KECAMATAN", "KELURAHAN", "KABUPATEN", "PROPINSI", "KODE_POS", "NOMOR_TELEPON"));
        fputcsv($out, array("OF", "KODE_OBJEK", "NAMA", "HARGA_SATUAN", "JUMLAH_BARANG", "HARGA_TOTAL", "DISKON", "DPP", "PPN", "TARIF_PPNBM", "PPNBM"));

        // data
        $query = $this->mmaster->get_data_export_csv($id_company, $i_document_awal, $i_document_akhir);
        foreach ($query->result() as $row) {
            // line header
            $header = [
                'FK',
                '01',
                $faktur_pengganti,
                $row->i_pajak,
                date('m', strtotime($row->d_terima_faktur)),
                date('Y', strtotime($row->d_terima_faktur)),
                date('d/m/Y', strtotime($row->d_terima_faktur)),
                $row->i_customer_npwp,
                $row->e_customer_name,
                $row->e_customer_address,
                $row->v_dpp,
                $row->v_ppn,
                '0',
                '0',
                '0',
                '0',
                '0',
                '0',
                $row->i_faktur_komersial,
                '0'
            ];
            fputcsv($out, $header);
            // // line items
            $query_items = $this->mmaster->get_data_detail_export_csv($row->id, $row->d_terima_faktur);
            foreach ($query_items->result() as $item) {
                $item = [
                    'OF',
                    $item->i_product_base,
                    "$item->e_product_basename",
                    $item->v_price,
                    $item->n_quantity,
                    $item->v_total,
                    $item->v_diskon_total,
                    $item->v_dpp,
                    $item->v_ppn,
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                ];
                fputcsv($out, $item);
            }
        }
        fclose($out);
        //var_dump($out);
        die();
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

    public function export_xml()
    {
        ob_clean();
        $date_from = $this->uri->segment(4);
        $date_to = $this->uri->segment(5);
        $faktur_first = $this->uri->segment(6);
        $faktur_last = $this->uri->segment(7);

        // Nama file untuk unduhan
        $filename = 'efaktur_' . $date_from . '_' . $date_to . '.xml';
        if (strlen(trim($faktur_first)) > 1 &&  strlen(trim($faktur_last)) > 1) {
            $filename = 'efaktur_' . $faktur_first . '_' . $faktur_last . '.xml';
        }
        $TIN = preg_replace('/[^a-zA-Z0-9 ]/', '', check_constant('NPWPPerusahaan'));

        // Inisialisasi string XML
        $xml  = '<?xml version="1.0" encoding="utf-8" ?>' . "\n";
        $xml .= $this->open_tag('TaxInvoiceBulk xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:noNamespaceSchemaLocation="TaxInvoice.xsd"');
        $xml .= $this->additem('TIN', $TIN, 1);
        $xml .= $this->open_tag('ListOfTaxInvoice', 1);

        // Ambil data faktur
        $data = $this->mmaster->get_data($date_from, $date_to, $faktur_first, $faktur_last);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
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
                $xml .= $this->additem('BuyerName', htmlspecialchars($row->buyername), 3);
                $xml .= $this->additem('BuyerAdress', $row->buyeradress, 3);
                $xml .= $this->additem('BuyerEmail', $row->buyeremail, 3);
                $xml .= $this->additem('BuyerIDTKU', $row->buyeridtku, 3);

                // Tambahkan data detail
                $xml .= $this->open_tag('ListOfGoodService', 3);
                $details = $this->mmaster->get_data($date_from, $date_to, $faktur_first, $faktur_last, $row->id);
                foreach ($details->result() as $detail) {
                    $xml .= $this->open_tag('GoodService', 4);
                    $xml .= $this->additem('Opt',  'A', 5);
                    $xml .= $this->additem('Code',  '000000', 5);
                    $xml .= $this->additem('Name',  htmlspecialchars($detail->name), 5);
                    $xml .= $this->additem('Unit',  $detail->unit, 5);
                    // $xml .= $this->additem('Unit',  'UM.0021', 5);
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
}
/* End of file Cform.php */
