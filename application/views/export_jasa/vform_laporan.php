<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="<?= base_url(); ?>assets/css/style.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-5.1.3/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-icons/bootstrap-icons.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <style>
        .nowrap {
            white-space: nowrap !important;
        }

        /* .bootstrap-table .fixed-table-container .fixed-table-body  {
            height: auto !important;
        } */

        .modal-lg {
            max-width: 90vw !important;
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
                <h4><?= 'Periode :' . format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4>
            </div>
            <div class="card-body">
                <?php if ($laporan == 'exp_transaction_sj_detail') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_transaction'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <!-- <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th> -->
                                <th data-align="left" class="table-light" data-field="bagian_name">Gudang</th>
                                <th data-align="left" class="table-light" data-field="bagian_tujuan">Gudang Cabang</th>
                                <th data-align="left" class="table-light" data-field="i_document">No. SJ</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. SJ</th>
                                <th data-align="left" class="table-light" data-field="i_faktur">No. Faktur</th>
                                <th data-align="left" class="table-light" data-field="d_faktur">Tgl Faktur</th>
                                <th data-align="left" class="table-light" data-field="i_referensi_om">No. OM</th>
                                <th data-align="left" class="table-light" data-field="e_customer_name">Pelanggan</th>
                                <th data-align="left" class="table-light" data-field="i_product_jasa">Kode Barang</th>
                                <th data-align="left" class="table-light" data-field="e_product_jasa_name">Nama Barang</th>
                                <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                <th data-align="left" class="table-light" data-field="e_remark">Keterangan</th>
                                <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                <th data-align="left" class="table-light" data-field="d_entry">Entry Date</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_transaction_stb_kirim_detail') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_transaction'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <!-- <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th> -->
                                <th data-align="left" class="table-light" data-field="bagian_name">Gudang Kirim</th>
                                <th data-align="left" class="table-light" data-field="bagian_tujuan">Gudang Terima</th>
                                <th data-align="left" class="table-light" data-field="i_document">No. STB</th>
                                <th data-align="left" class="table-light" data-field="i_referensi_om">No. OM</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. STB</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. STB Terima</th>
                                <th data-align="left" class="table-light" data-field="i_product_jasa">Kode Barang</th>
                                <th data-align="left" class="table-light" data-field="e_product_jasa_name">Nama Barang</th>
                                <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                <th data-align="left" class="table-light" data-field="e_remark">Keterangan</th>
                                <th data-align="left" class="table-light" data-field="d_entry">Tanggal Dibuat STB</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_transaction_stb_terima_detail') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_transaction'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <!-- <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th> -->
                                <th data-align="left" class="table-light" data-field="bagian_name">Gudang Terima</th>
                                <th data-align="left" class="table-light" data-field="bagian_tujuan">Gudang Kirim</th>
                                <th data-align="left" class="table-light" data-field="i_document">No. STB</th>
                                <th data-align="left" class="table-light" data-field="i_referensi_om">No. OM</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. STB</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. STB Terima</th>
                                <th data-align="left" class="table-light" data-field="i_product_jasa">Kode Barang</th>
                                <th data-align="left" class="table-light" data-field="e_product_jasa_name">Nama Barang</th>
                                <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                <th data-align="left" class="table-light" data-field="e_remark">Keterangan</th>
                                <th data-align="left" class="table-light" data-field="d_entry">Tanggal Dibuat STB</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_transaction_ganda_campuran') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_transaction'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <th data-align="left" class="table-light" data-field="jenis_transaksi">Jenis Transaksi</th>
                                <th data-align="left" class="table-light" data-field="in_out">IN/OUT</th>
                                <th data-align="left" class="table-light" data-field="bagian_name">Gudang Kirim</th>
                                <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="i_referensi_om">No. OM</th>
                                <th data-align="left" class="table-light" data-field="i_referensi_sj">No. Referensi SJ</th>
                                <th data-align="left" class="table-light" data-field="e_supplier_name">Supplier</th>
                                <th data-align="left" class="table-light" data-field="e_remark">Keterangan</th>
                                <th data-align="left" class="table-light" data-field="e_customer_name">Pelanggan</th>
                                <th data-align="left" class="table-light" data-field="bagian_tujuan">Gudang Terima</th>
                                <th data-align="left" class="table-light" data-field="i_product_jasa">Kode Barang</th>
                                <th data-align="left" class="table-light" data-field="e_product_jasa_name">Nama Barang</th>
                                <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_om_detail') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <th data-align="left" class="table-light" data-field="e_customer_name">Pelanggan</th>
                                <th data-align="left" class="table-light" data-field="e_bagian_pembuat">Gudang Pusat</th>
                                <th data-align="left" class="table-light" data-field="e_bagian_penerima">Gudang Cabang</th>
                                <th data-align="left" class="table-light" data-field="i_document">No. SJTB</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. SJTB</th>
                                <th data-align="left" class="table-light" data-field="i_referensi_om">No. OM</th>
                                <th data-align="left" class="table-light" data-field="d_referensi_om">Tgl OM</th>
                                <th data-align="left" class="table-light" data-field="i_sj">No. SJ</th>
                                <th data-align="left" class="table-light" data-field="d_sj">Tgl SJ</th>
                                <th data-align="left" class="table-light" data-field="i_nota">No. Nota</th>
                                <th data-align="left" class="table-light" data-field="d_nota">Tgl Nota</th>
                                <th data-align="left" class="table-light" data-field="i_product_jasa">Kode Barang</th>
                                <th data-align="left" class="table-light" data-field="e_product_jasa_name">Nama Barang</th>
                                <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">Qty Pesanan</th>
                                <th data-align="right" class="table-light" data-field="n_realisasi">Qty Realisasi</th>
                                <th data-align="right" class="table-light" data-field="n_retur">Qty Retur</th>
                                <th data-align="right" class="table-light" data-field="n_sisa">Qty Sisa</th>
                                <th data-align="right" class="table-light" data-field="p_realisasi">Persen</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_omset_pergudang') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="2" class="table-light" data-align="center">No</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_bagian_name">Nama Gudang Jasa</th>
                                <th data-align="center" colspan="2" class="table-light">QTY (pcs)</th>
                                <th data-align="center" colspan="2" class="table-light">Omset Exclude/DPP (Rp)</th>
                                <th data-align="center" colspan="2" class="table-light">Omset Include/Netto (Rp)</th>
                            </tr>
                            <tr>
                                <th data-align="right" class="table-light" data-field="n_qty_sj">DO/SJ</th>
                                <th data-align="right" class="table-light" data-field="n_qty_nota">Nota</th>
                                <th data-align="right" class="table-light" data-field="v_dpp_sj">DO/SJ</th>
                                <th data-align="right" class="table-light" data-field="v_dpp_nota">Nota</th>
                                <th data-align="right" class="table-light" data-field="v_netto_sj">DO/SJ</th>
                                <th data-align="right" class="table-light" data-field="v_netto_nota">Nota</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_omset_perpelanggan') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="2" class="table-light" data-align="center">No</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-align="center" colspan="3" class="table-light">QTY (pcs)</th>
                                <th data-align="center" colspan="3" class="table-light">Omset Exclude/DPP (Rp)</th>
                                <th data-align="center" colspan="3" class="table-light">Omset Include/Netto (Rp)</th>
                            </tr>
                            <tr>
                                <th data-align="right" class="table-light" data-field="n_qty_spj">Bahan Baku Masuk</th>
                                <th data-align="right" class="table-light" data-field="n_qty_sj">DO/SJ</th>
                                <th data-align="right" class="table-light" data-field="n_qty_nota">Nota</th>
                                <th data-align="right" class="table-light" data-field="v_dpp_spj">Bahan Baku Masuk</th>
                                <th data-align="right" class="table-light" data-field="v_dpp_sj">DO/SJ</th>
                                <th data-align="right" class="table-light" data-field="v_dpp_nett">Nota</th>
                                <th data-align="right" class="table-light" data-field="v_netto_spj">Bahan Baku Masuk</th>
                                <th data-align="right" class="table-light" data-field="v_netto_sj">DO/SJ</th>
                                <th data-align="right" class="table-light" data-field="v_netto_nota">Nota</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_omset_pergudang_perpelanggan') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="2" class="table-light" data-align="center">No</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_bagian_name">Nama Gudang Unit Jasa</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-align="center" colspan="2" class="table-light">QTY (pcs)</th>
                                <th data-align="center" colspan="2" class="table-light">Omset Exclude/DPP (Rp)</th>
                                <th data-align="center" colspan="2" class="table-light">Omset Include/Netto (Rp)</th>
                            </tr>
                            <tr>
                                <th data-align="right" class="table-light" data-field="n_qty_sj">DO/SJ</th>
                                <th data-align="right" class="table-light" data-field="n_qty_nota">Nota</th>
                                <th data-align="right" class="table-light" data-field="v_dpp_sj">DO/SJ</th>
                                <th data-align="right" class="table-light" data-field="v_dpp_nota">Nota</th>
                                <th data-align="right" class="table-light" data-field="v_netto_sj">DO/SJ</th>
                                <th data-align="right" class="table-light" data-field="v_netto_nota">Nota</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_mutasi_makloon') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="2" class="table-light" data-align="center">No</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_supplier_name">Nama Supplier</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_company_name">Nama Pelanggan</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="i_product_jasa">Kode</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_product_jasa_name">Nama Barang</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_size_name">Ukuran</th>
                                <th data-align="center" colspan="1" class="table-primary">Saldo Awal</th>
                                <th data-align="center" colspan="1" class="table-success">Masuk</th>
                                <th data-align="center" colspan="1" class="table-danger">Keluar</th>
                                <th data-align="center" colspan="3" class="table-primary">Saldo Akhir</th>
                                <th data-align="center" rowspan="2" class="table-light" data-field="action">Action</th>
                            </tr>
                            <tr>
                                <th data-align="right" class="table-primary" data-field="n_saldo_awal">Sawal<br>(Bagus)</th>
                                <th data-align="right" class="table-success" data-field="n_masuk_1">Terima BBK<br>(Bagus)</th>
                                <th data-align="right" class="table-danger" data-field="n_keluar_1">Kirim ke<br>Supplier</th>
                                <th data-align="right" class="table-primary" data-field="n_saldo_akhir">Sahir<br>(Bagus)</th>
                                <th data-align="right" class="table-primary" data-field="n_stockopname">Stock<br>Opname</th>
                                <th data-align="right" class="table-primary" data-field="n_selisih">Selisih</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_mutasi_internal') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="2" class="table-light" data-align="center">No</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_bagian_name">Gudang</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_company_name">Nama Pelanggan</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="i_product_jasa">Kode</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_product_jasa_name">Nama Barang</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_size_name">Ukuran</th>
                                <th data-align="center" colspan="2" class="table-primary">Saldo Awal</th>
                                <th data-align="center" colspan="3" class="table-success">Masuk</th>
                                <th data-align="center" colspan="4" class="table-danger">Keluar</th>
                                <th data-align="center" colspan="4" class="table-primary">Saldo Akhir</th>
                                <th data-align="center" rowspan="2" class="table-light" data-field="action">Action</th>
                            </tr>
                            <tr>
                                <th data-align="right" class="table-primary" data-field="n_saldo_awal">Saldo<br>Awal</th>
                                <th data-align="right" class="table-primary" data-field="n_git_awal">GIT<br>Awal</th>
                                <th data-align="right" class="table-success" data-field="n_masuk_1">Terima<br />Dari<br>Supplier</th>
                                <th data-align="right" class="table-success" data-field="n_masuk_2">Terima<br />Dari<br>Gudang<br />Lain</th>
                                <th data-align="right" class="table-success" data-field="n_masuk_3">Terima<br />Dari<br>Makloon</th>
                                <th data-align="right" class="table-danger" data-field="n_keluar_1">Kirim<br />ke<br>Supplier</th>
                                <th data-align="right" class="table-danger" data-field="n_keluar_2">Retur<br />BB<br>ke<br />Supplier</th>
                                <th data-align="right" class="table-danger" data-field="n_keluar_3">Keluar<br />ke<br />Gudang<br />Lain</th>
                                <th data-align="right" class="table-danger" data-field="n_keluar_4">Kirim<br />BB<br />ke<br />Makloon</th>
                                <th data-align="right" class="table-primary" data-field="n_saldo_akhir">Saldo<br>Akhir</th>
                                <th data-align="right" class="table-primary" data-field="n_stockopname">Stock<br>Opname</th>
                                <th data-align="right" class="table-primary" data-field="n_git">GIT</th>
                                <th data-align="right" class="table-primary" data-field="n_selisih">Selisih</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else { ?>
                    <h4>Data tidak ditemukan</h4>
                <?php } ?>
            </div>
            <div class="card-footer text-muted">
                <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h4 class="modal-title text-center" id="exampleModalLabel">Detail Alokasi</h4>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" id="download" class="btn btn-success" data-bs-dismiss="modal"><i class='ti-download text-light me-2 fa-lg'></i>Download</button>
                    <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-mutasi-internal" tabindex="-1" aria-labelledby="modal-mutasi-internal" aria-hidden="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h4 class="modal-title text-center" id="modal-mutasi-internal-label">Detail Alokasi</h4>
                </div>
                <div class="modal-body">
                </div>
                <div class="modal-footer">
                    <button type="button" id="download-mutasi-internal" class="btn btn-success" data-bs-dismiss="modal">
                        <i class='ti-download text-light me-2 fa-lg'></i>Download</button>
                    <button type="button" id="close-mutasi-internal" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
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
            params.i_type = '<?= $i_type; ?>';
            params.id_supplier = '<?= $id_supplier; ?>';
            params.laporan = '<?= $laporan; ?>';
            params.check = '<?= $check; ?>';
            params.filter_packing = '<?= $filter_packing; ?>';
            params.filter_cutting = '<?= $filter_cutting; ?>';
            return params
        }

        function number_format(number, decimals, dec_point = ".", thousands_sep = ",") {
            // Strip all characters but numerical ones.
            number = (number + "").replace(/[^0-9+\-Ee.]/g, "");
            var n = !isFinite(+number) ? 0 : +number,
                prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
                sep = typeof thousands_sep === "undefined" ? "," : thousands_sep,
                dec = typeof dec_point === "undefined" ? "." : dec_point,
                s = "",
                toFixedFix = function(n, prec) {
                    var k = Math.pow(10, prec);
                    return "" + Math.round(n * k) / k;
                };
            // Fix for IE parseFloat(0.55).toFixed(0) = 0;
            s = (prec ? toFixedFix(n, prec) : "" + Math.round(n)).split(".");
            if (s[0].length > 3) {
                s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
            }
            if ((s[1] || "").length < prec) {
                s[1] = s[1] || "";
                s[1] += new Array(prec - s[1].length + 1).join("0");
            }
            return s.join(dec);
        }

        const show_detail = function(id_product, e_table_name, i_periode, d_jangka_awal, d_jangka_akhir, dfrom, dto, i_bagian, i_type, id_supplier, i_status, laporan, i_product_jasa, e_product_jasa_name) {
            $.ajax({
                type: "post",
                data: {
                    'id_product': id_product,
                    'e_table_name': e_table_name,
                    'i_periode': i_periode,
                    'd_jangka_awal': d_jangka_awal,
                    'd_jangka_akhir': d_jangka_akhir,
                    'dfrom': dfrom,
                    'dto': dto,
                    'i_bagian': i_bagian,
                    'i_type': i_type,
                    'id_supplier': id_supplier,
                    'i_status': i_status,
                    'laporan': laporan,
                },
                url: '<?= base_url($folder . '/cform/get_detail'); ?>',
                dataType: "json",
                success: function(data) {
                    // if (data.length > 0) {
                    let tr = '';
                    let no = 0;
                    for (let i = 0; i < data.length; i++) {
                        no++;
                        if (i == 0) {
                            tr += `<tr><td>#</td>
                                    <td class="text-end" colspan="4">Saldo Awal</td>
                                    <td style="text-align:right;" class="table-primary">${number_format(data[i]['n_saldo_awal'], 2)}</td></tr>`;
                        }
                        if (parseFloat(data[i]['n_masuk_1']) > 0 || parseFloat(data[i]['n_keluar_1']) > 0) {
                            tr += `<tr><td>${no}</td>
                                    <td class="text-left">${data[i]['i_document']}</td>
                                    <td class="text-left">${data[i]['d_document']}</td>
                                    <td style="text-align:right;" class="table-success">${number_format(data[i]['n_masuk_1'], 2)}</td>
                                    <td style="text-align:right;" class="table-danger">${number_format(data[i]['n_keluar_1'], 2)}</td>
                                    <td style="text-align:right;" class="table-primary">${number_format(data[i]['n_saldo_akhir'], 2)}</td></tr>`;
                        }
                        if (i == (data.length - 1)) {
                            tr += `<tr><td>#</td>
                                    <td class="text-end" colspan="4">Saldo Akhir</td>
                                    <td style="text-align:right;" class="table-primary">${number_format(data[i]['n_saldo_akhir'], 2)}</td></tr>`;
                        }
                    }
                    $('#exampleModalLabel').text(`${i_product_jasa} - ${e_product_jasa_name}`);
                    $('.modal-body').html(
                        /* table color-table inverse-table table-bordered */
                        `<table class="nowrap table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">No. Dokumen</th>
                                        <th class="text-center">Tgl. Dokumen</th>
                                        <th class="text-right table-success">Masuk</th>
                                        <th class="text-right table-danger">Keluar</th>
                                        <th class="text-right table-primary">Saldo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${tr}
                                </tbody>
                            </table>`
                    );

                    // Show the modal
                    $('#exampleModal').modal('show');

                    $(`#download`).on('click', function() {
                        $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '<?= base_url($folder . '/cform/export_kartu_stock'); ?>',
                            data: {
                                id_product,
                                e_table_name,
                                i_periode,
                                d_jangka_awal,
                                d_jangka_akhir,
                                dfrom,
                                dto,
                                i_bagian,
                                i_type,
                                id_supplier,
                                i_status,
                                laporan,
                                i_product_jasa,
                                e_product_jasa_name
                            },
                            /* beforeSend: function() {
                                showLoadingScreen(selectorLoading);
                            }, */
                            success: function(data) {
                                if (data.data === true) {
                                    var $a = $("<a>");
                                    $a.attr("href", data.file);
                                    $("body").append($a);
                                    $a.attr("download", data.nama_file);
                                    $a[0].click();
                                    $a.remove();
                                    /* $(selectorLoading).unblock(); */
                                } else {
                                    alert('Maaf :(\nData export gagal ^_^ ');
                                }
                            },
                            error: function(response) {
                                alert('Gagal :(\nGagal Export Laporan');
                                /* $(selectorLoading).unblock(); */
                            },
                            complete: function(data) {
                                /* $(selectorLoading).unblock(); */
                            }
                        });
                    })
                    // }
                },
                error: function() {
                    console.log('Error :)');
                }
            });
        }

        const show_detail_mutasi_internal = function(id_product, e_table_name, i_periode, d_jangka_awal, d_jangka_akhir, dfrom, dto, i_bagian, i_type, id_supplier, i_status, laporan, i_product_jasa, e_product_jasa_name) {
            $.ajax({
                type: "post",
                data: {
                    'id_product': id_product,
                    'e_table_name': e_table_name,
                    'i_periode': i_periode,
                    'd_jangka_awal': d_jangka_awal,
                    'd_jangka_akhir': d_jangka_akhir,
                    'dfrom': dfrom,
                    'dto': dto,
                    'i_bagian': i_bagian,
                    'i_type': i_type,
                    'id_supplier': id_supplier,
                    'i_status': i_status,
                    'laporan': laporan,
                },
                url: '<?= base_url($folder . '/cform/get_detail_mutasi_internal'); ?>',
                dataType: "json",
                success: function(data) {
                    // console.log(data);
                    // if (data.length > 0) {
                    let tr = '';
                    let no = 0;
                    for (let i = 0; i < data.length; i++) {
                        no++;
                        if (i == 0) {
                            tr += `<tr><td>#</td>
                                    <td class="text-end" colspan=9">Saldo Awal</td>
                                    <td style="text-align:right;" class="table-primary">${number_format(data[i]['n_saldo_awal'], 2)}</td></tr>`;
                        }

                        tr += `<tr><td>${no}</td>
                                <td class="text-left">${data[i]['i_document']}</td>
                                <td class="text-left">${data[i]['d_document']}</td>
                                <td style="text-align:right;" class="table-success">${number_format(data[i]['n_masuk_1'], 2)}</td>
                                <td style="text-align:right;" class="table-success">${number_format(data[i]['n_masuk_2'], 2)}</td>
                                <td style="text-align:right;" class="table-success">${number_format(data[i]['n_masuk_3'], 2)}</td>
                                <td style="text-align:right;" class="table-danger">${number_format(data[i]['n_keluar_1'], 2)}</td>
                                <td style="text-align:right;" class="table-danger">${number_format(data[i]['n_keluar_2'], 2)}</td>
                                <td style="text-align:right;" class="table-danger">${number_format(data[i]['n_keluar_3'], 2)}</td>
                                <td style="text-align:right;" class="table-danger">${number_format(data[i]['n_keluar_4'], 2)}</td>
                                <td style="text-align:right;" class="table-primary">${number_format(data[i]['n_saldo_akhir'], 2)}</td></tr>`;

                        if (i == (data.length - 1)) {
                            tr += `<tr><td>#</td>
                                    <td class="text-end" colspan="9">Saldo Akhir</td>
                                    <td style="text-align:right;" class="table-primary">${number_format(data[i]['n_saldo_akhir'], 2)}</td></tr>`;
                        }
                    }
                    $('#modal-mutasi-internal-label').text(`${i_product_jasa} - ${e_product_jasa_name}`);
                    $('#modal-mutasi-internal .modal-body').html(
                        /* table color-table inverse-table table-bordered */
                        `<table class="nowrap table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="text-center">No</th>
                                        <th rowspan="2" class="text-center">No. Dokumen</th>
                                        <th rowspan="2" class="text-center">Tgl. Dokumen</th>
                                        <th colspan="3" class="text-center table-success">Masuk</th>
                                        <th colspan="4" class="text-center table-danger">Keluar</th>
                                        <th rowspan="2" class="text-center table-primary">Saldo</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center table-success">Terima<br/>Dari<br/>Supplier</th>
                                        <th class="text-center table-success">Terima<br/>Dari<br/>Gudang<br/>Lain</th>
                                        <th class="text-center table-success">Terima<br/>Dari<br/>Makloon</th>
                                        <th class="text-center table-danger">Kirim<br/>ke<br/>Supplier</th>
                                        <th class="text-center table-danger">Retur<br/>BB<br/>ke<br/>Supplier</th>
                                        <th class="text-center table-danger">Keluar<br/>ke<br/>Gudang<br/>Lain</th>
                                        <th class="text-center table-danger">Kirim<br/>BB<br/>ke<br/>Makloon</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${tr}
                                </tbody>
                            </table>`
                    );

                    // Show the modal
                    $('#modal-mutasi-internal').modal('show');

                    $(`#download-mutasi-internal`).on('click', function() {
                        $.ajax({
                            type: 'POST',
                            dataType: 'json',
                            url: '<?= base_url($folder . '/cform/export_kartu_stock'); ?>',
                            data: {
                                id_product,
                                e_table_name,
                                i_periode,
                                d_jangka_awal,
                                d_jangka_akhir,
                                dfrom,
                                dto,
                                i_bagian,
                                i_type,
                                id_supplier,
                                i_status,
                                laporan,
                                i_product_jasa,
                                e_product_jasa_name
                            },
                            /* beforeSend: function() {
                                showLoadingScreen(selectorLoading);
                            }, */
                            success: function(data) {
                                if (data.data === true) {
                                    var $a = $("<a>");
                                    $a.attr("href", data.file);
                                    $("body").append($a);
                                    $a.attr("download", data.nama_file);
                                    $a[0].click();
                                    $a.remove();
                                    /* $(selectorLoading).unblock(); */
                                } else {
                                    alert('Maaf :(\nData export gagal ^_^ ');
                                }
                            },
                            error: function(response) {
                                alert('Gagal :(\nGagal Export Laporan');
                                /* $(selectorLoading).unblock(); */
                            },
                            complete: function(data) {
                                /* $(selectorLoading).unblock(); */
                            }
                        });
                    })
                    // }
                },
                error: function() {
                    console.log('Error :)');
                }
            });
        }
    </script>
</body>

</html>