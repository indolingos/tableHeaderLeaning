<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="<?= base_url() . 'assets/bootstrap-5.1.3/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-icons/bootstrap-icons.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <style>
        .nowrap {
            white-space: nowrap !important;
        }
        .bootstrap-table .fixed-table-container .fixed-table-body  {
            height: auto !important;
        }
    </style>
</head>

<?php 
/* @$report_type string || null 
tipe laporan transaksi, product atau material
*/

?>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?></h3>
                <h4><?= 'Periode :'. format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4>
            </div>
            <div class="card-body">
                <?php if ($report_type != null and $report_type == 'product') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl SJ Supplier</th>
                                <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                                <th data-align="left" class="table-light" data-field="e_remark">Keterangan</th>
                                <th data-align="left" class="table-light" data-field="i_product_base">Kode Barang</th>
                                <th data-align="left" class="table-light" data-field="e_product_basename">Nama Barang</th>
                                <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                <th data-align="left" class="table-light" data-field="e_alasan_name">Alasan (Retur)</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($report_type != null and $report_type == 'material') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <th data-align="left" class="table-light" data-field="company">Perusahaan</th>
                                <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl SJ Supplier</th>
                                <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                                <th data-align="left" class="table-light" data-field="i_material">Kode Material</th>
                                <th data-align="left" class="table-light" data-field="e_material_name">Nama Material</th>
                                <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($report_type != null and $report_type == 'product_material_2') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <th data-align="left" class="table-light" data-field="company">Perusahaan</th>
                                <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="i_document_om">No. Dokumen OM</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="d_referensi">Tgl. Referensi</th>
                                <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                <th data-align="left" class="table-light" data-field="e_pengirim_penerima">Pengirim / Penerima</th>
                                <th data-align="left" class="table-light" data-field="i_product">Kode Barang</th>
                                <th data-align="left" class="table-light" data-field="e_product_name">Nama Barang</th>
                                <th data-align="left" class="table-light" data-field="i_material">Kode Material</th>
                                <th data-align="left" class="table-light" data-field="e_material_name">Nama Material</th>
                                <th data-align="left" class="table-light" data-field="v_gelar">Panjang Gelaran</th>
                                <th data-align="right" class="table-light" data-field="n_quantity_gelaran">Qty Gelar</th>
                                <th data-align="left" class="table-light" data-field="v_set">Qty Set Per Marker</th>
                                <th data-align="left" class="table-light" data-field="v_set_total">Total Qty Set</th>
                                <th data-align="left" class="table-light" data-field="n_quantity">Total Qty Meter</th>
                                <th data-align="left" class="table-light" data-field="jumlah_komponen">Jumlah Komponen</th>
                            </tr>
                        </thead>
                    </table>
                <!-- layout bagian cutting -->
                <?php } else if ($report_type != null and $report_type == 'product_material') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">PRODUCT</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">MATERIAL</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction?report_type=product'); ?>" data-fixed-columns="false" data-fixed-number="1">
                            <thead>
                                <tr>
                                    <th data-field="id" class="table-light" data-align="center">No</th>
                                    <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                    <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                    <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                    <th data-align="left" class="table-light" data-field="i_document_om">No. Dokumen OM</th>
                                    <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                    <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                    <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                    <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl SJ Supplier</th>
                                    <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                    <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                                    <th data-align="left" class="table-light" data-field="e_remark">Keterangan</th>
                                    <th data-align="left" class="table-light" data-field="i_product_base">Kode Barang</th>
                                    <th data-align="left" class="table-light" data-field="e_product_basename">Nama Barang</th>
                                    <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                    <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                    <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                    <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                    <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                    <th data-align="left" class="table-light" data-field="e_alasan_name">Alasan (Retur)</th>
                                </tr>
                            </thead>
                        </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="auto" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction?report_type=material'); ?>" data-fixed-columns="false" data-fixed-number="1">
                            <thead>
                                <tr>
                                    <th data-field="id" class="table-light" data-align="center">No</th>
                                    <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                    <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                    <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                    <th data-align="left" class="table-light" data-field="i_document_om">No. Dokumen OM</th>
                                    <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                    <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                    <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                    <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl SJ Supplier</th>
                                    <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                    <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                                    <th data-align="left" class="table-light" data-field="i_material">Kode Material</th>
                                    <th data-align="left" class="table-light" data-field="e_material_name">Nama Material</th>
                                    <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                    <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                    <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                </tr>
                            </thead>
                        </table>
                        </div>
                    </div>
                <!-- layout bagian pengesettan -->
                <?php } else if ($report_type != null and $report_type == 'pengesetan') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">PANEL</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">BARANG JADI</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction?report_type=pengesetan'); ?>" data-fixed-columns="false" data-fixed-number="1">
                                <thead>
                                    <tr>
                                        <th data-field="id" class="table-light" data-align="center">No</th>
                                        <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                        <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                        <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                        <th data-align="left" class="table-light" data-field="i_document_om">No. Dokumen OM</th>
                                        <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                        <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                        <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                        <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl SJ Supplier</th>
                                        <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                        <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                                        <th data-align="left" class="table-light" data-field="e_type_makloon_name">Jenis Makloon</th>
                                        <th data-align="left" class="table-light" data-field="i_product_base">Kode Barang</th>
                                        <th data-align="left" class="table-light" data-field="e_product_basename">Nama Barang</th>
                                        <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                        <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                        <th data-align="left" class="table-light" data-field="bagian">Bagian</th>
                                        <th data-align="left" class="table-light" data-field="i_material">Kode Material</th>
                                        <th data-align="left" class="table-light" data-field="e_material_name">Material</th>
                                        <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                        <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                        <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction?report_type=pengesetan&is_barang_jadi=1'); ?>" data-fixed-columns="false" data-fixed-number="1">
                                <thead>
                                    <tr>
                                        <th data-field="id" class="table-light" data-align="center">No</th>
                                        <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                        <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                        <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                        <th data-align="left" class="table-light" data-field="i_document_om">No. Dokumen OM</th>
                                        <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                        <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                        <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                        <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl SJ Supplier</th>
                                        <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                        <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                                        <th data-align="left" class="table-light" data-field="e_type_makloon_name">Jenis Makloon</th>
                                        <th data-align="left" class="table-light" data-field="i_product_base">Kode Barang</th>
                                        <th data-align="left" class="table-light" data-field="e_product_basename">Nama Barang</th>
                                        <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                        <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                        <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                        <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                        <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <!-- layout knitting -->
                <?php } else if ($report_type != null and $report_type == 'knitting') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">MATERIAL (BENANG)</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">MATERIAL (KAIN)</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction?report_type=benang'); ?>" data-fixed-columns="false" data-fixed-number="1">
                                <thead>
                                    <tr>
                                        <th data-field="id" class="table-light" data-align="center">No</th>
                                        <th data-align="left" class="table-light" data-field="company">Perusahaan</th>
                                        <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                        <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                        <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                        <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                        <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                        <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                        <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl SJ Supplier</th>
                                        <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                        <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                                        <th data-align="left" class="table-light" data-field="i_material">Kode Material</th>
                                        <th data-align="left" class="table-light" data-field="e_material_name">Nama Material</th>
                                        <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                        <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                        <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction?report_type=grey'); ?>" data-fixed-columns="false" data-fixed-number="1">
                                <thead>
                                    <tr>
                                        <th data-field="id" class="table-light" data-align="center">No</th>
                                        <th data-align="left" class="table-light" data-field="company">Perusahaan</th>
                                        <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                        <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                        <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                        <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                        <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                        <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                        <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl SJ Supplier</th>
                                        <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                        <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                                        <th data-align="left" class="table-light" data-field="i_material">Kode Material</th>
                                        <th data-align="left" class="table-light" data-field="e_material_name">Nama Material</th>
                                        <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                        <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                        <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } else { ?>
                    <h3>Bagian tidak sesuai</h3>
                <?php } ?>
            </div>
            <div class="card-footer text-muted">
                <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
            </div>            
        </div>
    </div>

    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-fixed-columns.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-locale-all.min.js'; ?>"></script>    

    <script>
        function queryParams(params) {
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.i_bagian = '<?= $i_bagian; ?>';
            params.i_supplier = '<?= $i_supplier; ?>';
            params.i_type = '<?= $i_type; ?>';
            params.laporan = '<?= $laporan; ?>';
            params.check = '<?= $check; ?>';
            params.filter_packing = '<?= $filter_packing; ?>';
            params.filter_cutting = '<?= $filter_cutting; ?>';
            return params
        }
    </script>
</body>

</html>