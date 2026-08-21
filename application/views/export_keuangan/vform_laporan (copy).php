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
    </style>
</head>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?></h3>
                <?php /* ?>
                <h4><?= ($laporan == 'exp_opname_nota') ? 'Berdasarkan : Tgl '. ucwords(str_replace("_", " ", $check_nota)).' ('.$d_to_nota.')' : 'Periode :'. format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4>
                <?php */ ?>
                <?php $text = '';
                if ($laporan == 'exp_opname_nota' || $laporan == 'keterlambatan_percustomer' || $laporan == 'exp_opname_meterai') {
                    $text = 'Berdasarkan : Tgl ' . ucwords(str_replace("_", " ", $check_nota)) . ' (' . $d_to_nota . ')';
                } else if ($laporan == 'targetcollection' || $laporan == 'targetcollectionsalesman') {
                    $_bulan = format_bulan($periode);
                    $_bulan = substr($_bulan, 2);
                    $text = 'Periode :' . $_bulan;
                } else {
                    $text = 'Periode :' . format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to);
                }
                ?>
                <h4><?= $text ?></h4>
            </div>
            <div class="card-body">
                <?php
                if ($laporan == 'exp_kas_bank') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="area">Area</th>
                                <th data-field="kode">No. Voucher</th>
                                <th data-field="tanggal">Tgl. Voucher</th>
                                <th data-field="tanggal_bukti">Tgl. Bukti</th>
                                <th data-field="area_item">Area Transaksi</th>
                                <th data-field="e_remark">Keterangan</th>
                                <th data-field="i_coa">Kode CoA</th>
                                <th data-field="e_coa_name">Nama CoA</th>
                                <th data-field="debet" data-align="right">Debet</th>
                                <th data-field="credit" data-align="right">Kredit</th>
                                <th data-field="belance" data-align="right">Saldo</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_kas_all') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th data-field="bln" data-align="center">Bln</th>
                                <th data-field="e_coa_name_header" data-align="center">Post</th>
                                <th data-field="area">Area</th>
                                <th data-field="tanggal">Tgl. Voucher</th>
                                <th data-field="kode">No. Voucher</th>
                                <th data-field="e_remark">Keterangan</th>
                                <th data-field="i_coa">Kode CoA</th>
                                <th data-field="e_coa_name">Nama CoA</th>
                                <th data-field="debet" data-align="right">Debet</th>
                                <th data-field="credit" data-align="right">Kredit</th>
                                <th data-field="belance" data-align="right">Saldo</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_opname_nota') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data') ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="e_area_name">Area</th>
                                <th data-field="i_sj">No. SJ</th>
                                <th data-field="d_sj">TGL. SJ</th>
                                <th data-field="d_receive">TGL. Terima SJ</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
                                <th data-field="n_customer_toplength" data-align="right">T.O.P</th>
                                <!-- <th data-field="n_toleransi_pusat" data-align="right">Toleransi</th> -->
                                <th data-field="d_jatuh_tempo_top">Tgl. Jatuh Tempo</th>
                                <th data-field="e_salesman_name">Nama Sales</th>
                                <th data-field="codee">Kode Customer</th>
                                <th data-field="e_customer_name">Nama Customer</th>
                                <th data-field="pkp">PKP</th>
                                <th data-field="netto" data-align="right">Nilai Bersih</th>
                                <th data-field="sisa" data-align="right">Nilai Sisa</th>
                                <th data-field="e_remark">Info</th>
                                <th data-field="status">Utuh</th>
                                <th data-field="v_lama" data-align="right">Lama</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_opname_meterai') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data') ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="e_area_name">Area</th>
                                <th data-field="i_sj">No. SJ</th>
                                <th data-field="d_sj">TGL. SJ</th>
                                <th data-field="d_receive">TGL. Terima SJ</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
                                <th data-field="n_customer_toplength" data-align="right">T.O.P</th>
                                <!-- <th data-field="n_toleransi_pusat" data-align="right">Toleransi</th> -->
                                <th data-field="d_jatuh_tempo_top">Tgl. Jatuh Tempo</th>
                                <th data-field="e_salesman_name">Nama Sales</th>
                                <th data-field="codee">Kode Customer</th>
                                <th data-field="e_customer_name">Nama Customer</th>
                                <th data-field="pkp">PKP</th>
                                <th data-field="netto" data-align="right">Nilai Meterai</th>
                                <th data-field="sisa" data-align="right">Nilai Meterai Sisa</th>
                                <th data-field="e_remark">Info</th>
                                <th data-field="status">Utuh</th>
                                <th data-field="v_lama" data-align="right">Lama</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_ikhp') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="no" data-align="center" rowspan="2">No</th>
                                <th data-field="d_dt" data-align="center" rowspan="2">Tanggal DT</th>
                                <th data-field="tanggal" data-align="center" rowspan="2">Tanggal</th>
                                <th data-field="kode" data-align="center" rowspan="2">No. Referensi</th>
                                <th data-field="i_dt_id" data-align="center" rowspan="2">No/Keterangan DT</th>
                                <th data-field="e_remark" data-align="center" rowspan="2">Uraian</th>
                                <th data-field="i_coa_area" data-align="center" rowspan="2">No. Perk</th>
                                <th data-align="center" colspan="2">Penerimaan</th>
                                <th data-align="center" colspan="2">Pengeluaran</th>
                                <th data-align="center" colspan="2">Saldo Akhir</th>
                            </tr>
                            <tr>
                                <th data-field="debet_tunai" data-align="right">Tunai</th>
                                <th data-field="debet_giro" data-align="right">Giro</th>
                                <th data-field="credit_tunai" data-align="right">Tunai</th>
                                <th data-field="credit_giro" data-align="right">Giro</th>
                                <th data-field="saldo_akhir_tunai" data-align="right">Tunai</th>
                                <th data-field="saldo_akhir_giro" data-align="right">Giro</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'alokasi_bm') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="area">Area</th>
                                <th data-field="kode">Kode Pelanggan</th>
                                <th data-field="nama">Nama Pelanggan</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
                                <th data-field="e_rv_refference_type_name">Jenis Pembayaran</th>
                                <th data-field="tf">Transfer</th>
                                <th data-field="tn">Tunai</th>
                                <th data-field="gr">Giro</th>
                                <th data-field="i_rv_id">No. Terima Voucher</th>
                                <th data-field="d_rv">Tgl. Terima Voucher</th>
                                <th data-field="i_alokasi_id">No. Alokasi</th>
                                <th data-field="d_alokasi">Tgl. Alokasi</th>
                                <th data-field="jumlahbm" data-align="right">Jml Terima Voucher</th>
                                <th data-field="jumlahalokasi" data-align="right">Jml Alokasi</th>
                                <th data-field="v_lebih" data-align="right">Jml Lebih</th>
                                <th data-field="jumlah_nota" data-align="right">Jml Nota</th>
                                <th data-field="sisa_nota" data-align="right">Sisa Nota</th>
                                <th data-field="e_remark">Keterangan</th>
                                <th data-field="i_dt_id">No. DT</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_opname') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="d_faktur_supplier">TGL. FAKTUR</th>
                                <th data-field="n_top">T.O.P</th>
                                <th data-field="d_jatuh_tempo">TGL. JT. TEMPO</th>
                                <th data-field="i_sj_supplier">NO. SJ</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="e_supplier_group_name">JENIS</th>
                                <th data-field="v_sisa" data-align="right">TOTAL (Rp.)</th>
                                <th data-field="v_total" data-align="right">SUB TOTAL (Rp.)</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_rekapitulasi') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="v_saldo_awal" data-align="right">SALDO AWAL</th>
                                <th data-field="v_pembelian" data-align="right">PEMBELIAN BB/BP</th>
                                <th data-field="v_pembelian_lain" data-align="right">PEMBELIAN LL</th>
                                <th data-field="v_pembelian_makloon" data-align="right">PEMBELIAN MAKLOON</th>
                                <th data-field="v_retur" data-align="right">RETUR</th>
                                <th data-field="v_pelunasan" data-align="right">PELUNASAN A/P</th>
                                <th data-field="v_cn" data-align="right">C/N</th>
                                <th data-field="v_pembulatan" data-align="right">PEMBULATAN</th>
                                <th data-field="v_saldo_akhir" data-align="right">SALDO AKHIR</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_buku') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="e_supplier_name">SUPPLIER</th>
                                <th data-field="coa">COA</th>
                                <th data-field="v_ap" data-align="right">AP</th>
                                <th data-field="v_dpp" data-align="right">DPP</th>
                                <th data-field="v_ppn" data-align="right">PPN</th>
                                <th data-field="v_retur" data-align="right">RETUR</th>
                                <th data-field="v_pph21" data-align="right">PPH 21</th>
                                <th data-field="v_pph23" data-align="right">PPH 23</th>
                                <th data-field="v_skb" data-align="right">SKB</th>
                                <th data-field="v_total" data-align="right">HUTANG DAGANG</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_opvsbtb') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="d_op">TGL. OP</th>
                                <th data-field="i_op">NO. OP</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="i_material">KODE MATERIAL</th>
                                <th data-field="e_material_name">NAMA MATERIAL</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="n_quantity" data-align="right">QTY OP</th>
                                <th data-field="n_quantity_sj" data-align="right">QTY BTB/SJ</th>
                                <th data-field="n_quantity_sisa" data-align="right">SISA OP</th>
                                <th data-field="n_toleransi" data-align="right">TOLERANSI</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_btb_faktur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="6">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="d_btb">TGL. BTB</th>
                                <th data-field="i_btb">NO. BTB</th>
                                <th data-field="i_sj_supplier">SJ SUPPLIER</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="d_nota">TGL. NOTA</th>
                                <th data-field="i_nota">NO. NOTA</th>
                                <th data-field="i_material">KODE MATERIAL</th>
                                <th data-field="e_material_name">NAMA MATERIAL</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="n_quantity_btb" data-align="right">QTY BTB</th>
                                <th data-field="n_quantity_nota" data-align="right">QTY FAKUTR</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_rekap_supplier') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="v_dpp" data-align="right">DPP</th>
                                <th data-field="v_ppn" data-align="right">PPN</th>
                                <th data-field="v_total" data-align="right">TOTAL</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_btb_dan_faktur') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">BTB</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">FAKTUR</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=btb'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_btb">TGL. BTB</th>
                                        <th data-field="i_btb">NO. BTB</th>
                                        <th data-field="i_sj_supplier">NO. SJ SUPPLIER</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_qty" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=faktur'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_nota">TGL. NOTA</th>
                                        <th data-field="i_nota">NO. NOTA</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_qty" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } elseif ($laporan == 'exp_per_kategori') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_material">KODE MATERIAL</th>
                                <th data-field="e_material_name">NAMA MATERIAL</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="e_kelompok_barang_name">KATEGORI BARANG</th>
                                <th data-field="e_type_name">SUB KATEGORI BARANG</th>
                                <th data-field="n_qty" data-align="right">QTY</th>
                                <th data-field="v_price" data-align="right">HARGA</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_pp') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="d_pp">TGL. PP</th>
                                <th data-field="i_pp">NO. PP</th>
                                <th data-field="e_bagian_name">BAGIAN</th>
                                <th data-field="i_material">KODE MATERIAL</th>
                                <th data-field="e_material_name">NAMA MATERIAL</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="n_quantity" data-align="right">QTY PP</th>
                                <th data-field="n_op" data-align="right">QTY OP</th>
                                <th data-field="n_sisa" data-align="right">QTY SISA PP BELUM OP</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_obpp') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">OVER BUDGET</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">BUKAN OVER BUDGET</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=overbudget'); ?>" data-fixed-columns="true" data-fixed-number="3">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">NO</th>
                                        <th data-field="d_pp">TGL. PP</th>
                                        <th data-field="i_pp">NO. PP</th>
                                        <th data-field="e_nama_group_barang">NAMA GROUP BARANG</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_quantity" data-align="right">QTY PP</th>
                                        <th data-field="n_quantity_sj" data-align="right">QTY OP</th>
                                        <th data-field="n_quantity_sisa" data-align="right">SISA PP</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="f_budgeting">OVER BUDGETING</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=notoverbudget'); ?>" data-fixed-columns="true" data-fixed-number="3">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">NO</th>
                                        <th data-field="d_pp">TGL. PP</th>
                                        <th data-field="i_pp">NO. PP</th>
                                        <th data-field="e_nama_group_barang">NAMA GROUP BARANG</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_quantity" data-align="right">QTY PP</th>
                                        <th data-field="n_quantity_sj" data-align="right">QTY OP</th>
                                        <th data-field="n_quantity_sisa" data-align="right">SISA PP</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="f_budgeting">OVER BUDGETING</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } elseif ($laporan == 'exp_op_faktur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="6">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="d_op">TGL. OP</th>
                                <th data-field="i_op">NO. OP</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="d_nota">TGL. NOTA</th>
                                <th data-field="i_nota">NO. NOTA</th>
                                <th data-field="i_material">KODE MATERIAL</th>
                                <th data-field="e_material_name">NAMA MATERIAL</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="n_quantity_op" data-align="right">QTY OP</th>
                                <th data-field="n_quantity_nota" data-align="right">QTY FAKUTR</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_btb') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Per Supplier</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Rinci Per Item</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_supplier'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="i_bagian">KODE BAGIAN</th>
                                        <th data-field="e_bagian_name">NAMA BAGIAN</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="n_qty" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_item'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_btb">TGL. BTB</th>
                                        <th data-field="i_btb">NO. BTB</th>
                                        <th data-field="i_bagian">KODE BAGIAN</th>
                                        <th data-field="e_bagian_name">NAMA BAGIAN</th>
                                        <th data-field="i_sj_supplier">NO. SJ SUPPLIER</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_quantity_btb" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } else if ($laporan == 'exp_op') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Per Supplier</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Rinci Per Item</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_supplier'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="i_bagian">KODE BAGIAN</th>
                                        <th data-field="e_bagian_name">NAMA BAGIAN</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="n_qty" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_item'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_op">TGL. OP</th>
                                        <th data-field="i_op">NO. OP</th>
                                        <th data-field="i_bagian">KODE BAGIAN</th>
                                        <th data-field="e_bagian_name">NAMA BAGIAN</th>
                                        <!-- <th data-field="i_sj_supplier">NO. SJ SUPPLIER</th> -->
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_quantity_op" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } else if ($laporan == 'exp_budgeting_realisasi') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Per Supplier</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Rinci Per Item</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_supplier'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="n_budgeting_qty" data-align="right">BUDGETING QTY</th>
                                        <th data-field="n_budgeting_rp" data-align="right">BUDGETING RP</th>
                                        <th data-field="n_realisasi_qty" data-align="right">REALISASI QTY</th>
                                        <th data-field="n_realisasi_rp" data-align="right">REALISASI RP</th>
                                        <!-- <th data-field="v_price" data-align="right">HARGA</th> -->
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_item'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_budgeting_qty" data-align="right">BUDGETING QTY</th>
                                        <th data-field="n_budgeting_rp" data-align="right">BUDGETING RP</th>
                                        <th data-field="n_realisasi_qty" data-align="right">REALISASI QTY</th>
                                        <th data-field="n_realisasi_rp" data-align="right">REALISASI RP</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } else if ($laporan == 'exp_budgeting_rupiah') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Per Supplier</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Rinci Per Item</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_supplier'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_document">TANGGAL DOKUMEN</th>
                                        <th data-field="i_document">NOMOR DOKUMEN</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="n_budgeting_qty" data-align="right">BUDGETING QTY</th>
                                        <th data-field="n_budgeting_rp" data-align="right">BUDGETING RP</th>
                                        <!-- <th data-field="v_price" data-align="right">HARGA</th> -->
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_item'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_document">TANGGAL DOKUMEN</th>
                                        <th data-field="i_document">NOMOR DOKUMEN</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_budgeting_qty" data-align="right">BUDGETING QTY</th>
                                        <th data-field="n_budgeting_rp" data-align="right">BUDGETING RP</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } else if ($laporan == 'exp_budgeting_rupiah_dibatalkan') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Per Supplier</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Rinci Per Item</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_supplier'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_document">TANGGAL DOKUMEN</th>
                                        <th data-field="i_document">NOMOR DOKUMEN</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="n_budgeting_qty" data-align="right">BUDGETING QTY</th>
                                        <th data-field="n_budgeting_rp" data-align="right">BUDGETING RP</th>
                                        <!-- <th data-field="v_price" data-align="right">HARGA</th> -->
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_item'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_document">TANGGAL DOKUMEN</th>
                                        <th data-field="i_document">NOMOR DOKUMEN</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_budgeting_qty" data-align="right">BUDGETING QTY</th>
                                        <th data-field="n_budgeting_rp" data-align="right">BUDGETING RP</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } else if ($laporan == 'exp_btb_dibatalkan') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="6">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="d_btb">TGL. BTB</th>
                                <th data-field="i_btb">NO. BTB</th>
                                <th data-field="i_sj_supplier">NO. SJ SUPPLIER</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="i_material">KODE MATERIAL</th>
                                <th data-field="e_material_name">NAMA MATERIAL</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="n_quantity_btb" data-align="right">QTY</th>
                                <th data-field="v_price" data-align="right">HARGA</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_op_dibatalkan') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Per Supplier</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Rinci Per Item</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_supplier'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="i_bagian">KODE BAGIAN</th>
                                        <th data-field="e_bagian_name">NAMA BAGIAN</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="n_qty" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=per_item'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_op">TGL. OP</th>
                                        <th data-field="i_op">NO. OP</th>
                                        <th data-field="i_bagian">KODE BAGIAN</th>
                                        <th data-field="e_bagian_name">NAMA BAGIAN</th>
                                        <!-- <th data-field="i_sj_supplier">NO. SJ SUPPLIER</th> -->
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_quantity_op" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } elseif ($laporan == 'exp_obpp_dibatalkan') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">OVER BUDGET</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">BUKAN OVER BUDGET</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=overbudget'); ?>" data-fixed-columns="true" data-fixed-number="3">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">NO</th>
                                        <th data-field="d_pp">TGL. PP</th>
                                        <th data-field="i_pp">NO. PP</th>
                                        <th data-field="e_nama_group_barang">NAMA GROUP BARANG</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_quantity" data-align="right">QTY PP</th>
                                        <th data-field="n_quantity_sj" data-align="right">QTY OP</th>
                                        <th data-field="n_quantity_sisa" data-align="right">SISA PP</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="f_budgeting">OVER BUDGETING</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data?type=notoverbudget'); ?>" data-fixed-columns="true" data-fixed-number="3">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">NO</th>
                                        <th data-field="d_pp">TGL. PP</th>
                                        <th data-field="i_pp">NO. PP</th>
                                        <th data-field="e_nama_group_barang">NAMA GROUP BARANG</th>
                                        <th data-field="i_material">KODE MATERIAL</th>
                                        <th data-field="e_material_name">NAMA MATERIAL</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_quantity" data-align="right">QTY PP</th>
                                        <th data-field="n_quantity_sj" data-align="right">QTY OP</th>
                                        <th data-field="n_quantity_sisa" data-align="right">SISA PP</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="f_budgeting">OVER BUDGETING</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } else if ($laporan == 'ar-reportkartupiutang') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="e_area">AREA</th>
                                <th data-field="i_customer">KODE LANG</th>
                                <th data-field="e_customer_name">CUSTOMER</th>
                                <th data-field="v_saldo_awal" data-align="right">SALDO AWAL</th>
                                <th data-field="v_nota" data-align="right">PENJUALAN</th>
                                <th data-field="v_alokasi_bm" data-align="right">ALOKASI BM</th>
                                <th data-field="v_alokasi_kn_retur" data-align="right">ALOKASI KN RETUR</th>
                                <th data-field="v_alokasi_kn" data-align="right">ALOKASI KN</th>
                                <th data-field="v_alokasi_hl" data-align="right">ALOKASI HL</th>
                                <th data-field="v_saldo_akhir" data-align="right">SALDO AKHIR</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'targetcollection') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="3" class="text-center">No</th>
                                <th data-field="e_area" rowspan="3" class="text-left">Area</th>
                                <th data-field="v_target" rowspan="3" class="text-center">Target</th>
                                <th data-field="v_belum_bayar" rowspan="3" class="text-center">Belum Bayar</th>
                                <th colspan="6" class="text-center">Realisasi</th>
                                <th data-field="action" rowspan="3" class="text-center">Detail</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-center">Tidak Telat</th>
                                <th colspan="2" class="text-center">Telat</th>
                                <th colspan="2" class="text-center">Total</th>
                            </tr>
                            <tr>
                                <th data-field="v_bayar" class="text-center">Jumlah</th>
                                <th data-field="n_persen_bayar" class="text-center">Persen</th>
                                <th data-field="v_bayar_telat" class="text-center">Jumlah</th>
                                <th data-field="n_persen_bayar_telat" class="text-center">Persen</th>
                                <th data-field="v_total" class="text-center">Jumlah</th>
                                <th data-field="n_persen_total" class="text-center">Persen</th>
                            </tr>
                        </thead>
                    </table>

                <?php } else if ($laporan == 'targetcollectionsalesman') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="3" class="text-center">No</th>
                                <th data-field="e_area" rowspan="3" class="text-left">Sales</th>
                                <th data-field="v_target" rowspan="3" class="text-center">Target</th>
                                <th data-field="v_belum_bayar" rowspan="3" class="text-center">Belum Bayar</th>
                                <th colspan="6" class="text-center">Realisasi</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-center">Tidak Telat</th>
                                <th colspan="2" class="text-center">Telat</th>
                                <th colspan="2" class="text-center">Total</th>
                            </tr>
                            <tr>
                                <th data-field="v_bayar" class="text-center">Jumlah</th>
                                <th data-field="n_persen_bayar" class="text-center">Persen</th>
                                <th data-field="v_bayar_telat" class="text-center">Jumlah</th>
                                <th data-field="n_persen_bayar_telat" class="text-center">Persen</th>
                                <th data-field="v_total" class="text-center">Jumlah</th>
                                <th data-field="n_persen_total" class="text-center">Persen</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'hitungplafon') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id_area" class="text-center">No</th>
                                <th data-field="e_area" class="text-left">Area</th>
                                <th data-field="i_customer" class="text-left">Kode Customer</th>
                                <th data-field="e_customer_name" class="text-left">Customer</th>
                                <th data-field="d_signin" class="text-left">Tgl Join</th>
                                <th data-field="n_customer_toplength" class="text-center">top</th>
                                <th data-field="e_kategori" class="text-left">Kategori</th>
                                <th data-field="n_index" class="text-center">Index</th>
                                <th data-field="n_ratatelat" class="text-center">Rata Telat</th>
                                <th data-field="v_totalpenjualan" class="text-center">Total Penjualan</th>
                                <th data-field="v_maxpenjualan" class="text-center">Max Penjualan</th>
                                <th data-field="v_ratapenjualan" class="text-center">Rata Penjualan</th>
                                <th data-field="v_plafonn" class="text-center">Plafon Program</th>
                                <th data-field="v_plafonsblmnya" class="text-center">Plafon Sebelumnya</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'daftar_bayar') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" class="text-center">No</th>
                                <th data-field="e_area" class="text-center">Area</th>
                                <th data-field="i_nota" class="text-left">No. Nota</th>
                                <th data-field="d_nota" class="text-center">Tgl. Nota</th>
                                <th data-field="i_sj" class="text-left">No. SJ</th>
                                <th data-field="d_sj" class="text-center">Tgl. SJ</th>
                                <th data-field="i_spb" class="text-left">No. SPB</th>
                                <th data-field="d_spb" class="text-center">Tgl. SPB</th>
                                <th data-field="e_customer" class="text-center">Customer</th>
                                <th data-field="v_diskon" data-align="right">Diskon</th>
                                <th data-field="v_bersih" data-align="right">Nilai Nota</th>
                                <th data-field="v_sisa" data-align="right">Sisa Nota</th>
                                <th data-field="action" class="text-center">Detail</th>
                            </tr>
                        </thead>
                    </table>

<<<<<<< HEAD
                <?php } else if ($laporan == 'setor_tunai') { ?>
=======
                <?php } else if ($laporan == 'keterlambatan_percustomer') { ?>
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" class="text-center">No</th>
<<<<<<< HEAD
                                <th data-field="i_area" class="text-center">Kode Area</th>
                                <th data-field="e_area" class="text-center">Nama Area</th>
                                <th data-field="d_st" class="text-left">Tgl. Setor</th>
                                <th data-field="i_st_id" class="text-center">No. Setor</th>
                                <th data-field="d_tunai" class="text-left">No. Tunai</th>
                                <th data-field="i_tunai_id" class="text-center">Tgl. Tunai</th>
                                <th data-field="v_setor" data-align="right">Jumlah Setor</th>
                                <th data-field="v_tunai" data-align="right">Jumlah Tunai</th>
                                <th data-field="v_alokasi" data-align="right">Jumlah Alokasi</th>
                                <th data-field="e_customer_name" >Nama Pelanggan</th>
                                <th data-field="i_document" >No. Nota</th>
                                <th data-field="v_netto" data-align="right">Nilai Nota</th>
                                <th data-field="e_remark" class="text-center">Keterangan</th>
                                <th data-field="d_entry_setor" class="text-center">Tanggal Input Setor</th>
                                <th data-field="d_entry_tunai" class="text-center">Tanggal Input Tunai</th>
=======
                                <th data-field="i_customer" class="text-center">Kode Pelanggan</th>
                                <th data-field="e_customer_name" class="text-center">Nama Pelanggan</th>
                                <th data-field="n_customer_toplength" class="text-right">TOP</th>
                                <th data-field="sisa_piutang" class="text-right">Saldo Piutang</th>
                                <th data-field="n_jt" class="text-right">Belum JT</th>
                                <th data-field="n_1_7" class="text-right">1-7</th>
                                <th data-field="n_8_30" class="text-right">8-30</th>
                                <th data-field="n_31_60" class="text-right">31-60</th>
                                <th data-field="n_61_90" class="text-right">61-90</th>
                                <th data-field="n_greater_90" class="text-right">>90</th>
                                <th data-field="e_type_industry_name" class="text-right">Jenis Pelanggan</th>
                                <th data-field="action" class="text-center">Detail</th>
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
                            </tr>
                        </thead>
                    </table>

                <?php } ?>
            </div>
            <div class="card-footer text-muted">
                <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
                <?php $urlCetak = base_url() . $folder . '/cform/cetak/' . $laporan . '/' . $d_from . '/' . $d_to . '/' . $i_area. '/' . $i_coa; ?>
                <a href="<?= $urlCetak ?>" class="btn btn-block btn-primary mx-1">Cetak</a>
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
                    <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
            // params.search = 8;
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.date_to_nota = '<?= $d_to_nota; ?>';
            params.i_coa = '<?= $i_coa; ?>';
            params.i_area = '<?= $i_area; ?>';
            params.laporan = '<?= $laporan; ?>';
            params.check = '<?= $check; ?>';
            params.check_nota = '<?= $check_nota; ?>';
            params.periode = '<?= $periode ?>';
            params.i_supplier_group = '<?= $i_supplier_group ?>';
            return params
        }
        // your custom ajax request here
        // function ajaxRequest(params) {
        //     var url = 'https://examples.wenzhixin.net.cn/examples/bootstrap_table/data'
        //     $.get(url + '?' + $.param(params.data)).then(function(res) {
        //         params.success(res)
        //     })
        // }

        function formatcemua(input) {
            var num = input.toString();
            if (!isNaN(num)) {
                if (num.indexOf(".") > -1) {
                    num = num.split(".");
                    num[0] = num[0]
                        .toString()
                        .split("")
                        .reverse()
                        .join("")
                        .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                        .split("")
                        .reverse()
                        .join("")
                        .replace(/^[\,]/, "");
                    if (num[1].length > 2) {
                        while (num[1].length > 2) {
                            num[1] = num[1].substring(0, num[1].length - 1);
                        }
                    }
                    input = num[0];
                } else {
                    input = num
                        .toString()
                        .split("")
                        .reverse()
                        .join("")
                        .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                        .split("")
                        .reverse()
                        .join("")
                        .replace(/^[\,]/, "");
                }
            }
            return input;
        }

        const show_detail = function(i_nota, no_nota) {
            $.ajax({
                type: "post",
                data: {
                    'id_nota': i_nota,
                },
                url: '<?= base_url($folder . '/cform/get_info'); ?>',
                dataType: "json",
                success: function(data) {
                    // if (data.length > 0) {
                        let tr = '';
                        let no = 0;
                        for (let i = 0; i < data.length; i++) {
                            no++;
                            tr += `<tr><td>${no}</td>
                                <td class="text-left">${data[i]['i_document']}</td>
                                <td class="text-left">${data[i]['d_document']}</td>
                                <td style="text-align:right;">${formatcemua(data[i]['v_bersih'])}</td>
                                <td class="text-left">${data[i]['i_alokasi_id']}</td>
                                <td class="text-left">${data[i]['d_alokasi']}</td>
                                <td class="text-left">${data[i]['i_rv_id']}</td>
                                <td class="text-left">${data[i]['e_coa_name']}</td>
                                <td style="text-align:right;">${formatcemua(data[i]['v_jumlah'])}</td>
                                <td style="text-align:right;">${formatcemua(data[i]['v_sisa'])}</td>
                                </tr>`;
                        }
                        $('#exampleModalLabel').text(no_nota);
                        $('.modal-body').html(
                            `<table class="table color-table inverse-table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">No. Nota</th>
                                        <th class="text-center">Tgl. Nota</th>
                                        <th class="text-right">Jumlah</th>
                                        <th class="text-center">No. Alokasi</th>
                                        <th class="text-center">Tgl. Alokasi</th>
                                        <th class="text-center">No. Referensi</th>
                                        <th class="text-center">Bank</th>
                                        <th class="text-right">Jumlah Bayar</th>
                                        <th class="text-right">Sisa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${tr}
                                </tbody>
                            </table>`
                        );

                        // Show the modal
                        $('#exampleModal').modal('show');
                    // }
                },
                error: function() {
                    console.log('Error :)');
                }
            });
        }

        const show_detail_keterlambatan_percustomer = function(id_customer, i_customer, e_customer_name, date_to_nota, check_nota, check) {
            $.ajax({
                type: "post",
                data: {
                    'id_customer': id_customer,
                    'date_to_nota': date_to_nota,
                    'check_nota': check_nota,
                    'check': check,
                },
                url: '<?= base_url($folder . '/cform/get_info_keterlambatan_percustomer'); ?>',
                dataType: "json",
                success: function(data) {
                    // if (data.length > 0) {
                        let tr = '';
                        let no = 0;
                        let t_netto = 0;
                        let t_sisa = 0;
                        for (let i = 0; i < data.length; i++) {
                            no++;
                            tr += `<tr><td>${no}</td>
                                <td class="text-center">${data[i]['i_nota']}</td>
                                <td class="text-center">${data[i]['d_nota']}</td>
                                <td class="text-center">${data[i]['d_jatuh_tempo_top']}</td>
                                <td class="text-center">${data[i]['i_sj']}</td>
                                <td style="text-align:right;">${formatcemua(data[i]['netto'])}</td>
                                <td style="text-align:right;">${formatcemua(data[i]['sisa'])}</td>
                                <td style="text-align:right;">${formatcemua(data[i]['lama'])}</td>
                                <td style="text-align:right;">${formatcemua(data[i]['n_customer_toplength'])}</td>
                                <td class="text-center">${data[i]['e_type_industry_name']}</td>
                                </tr>`;
                            t_netto += parseFloat(data[i]['netto']);
                            t_sisa += parseFloat(data[i]['sisa']);
                        }
                        tr += `<tr><td colspan="5" class="text-center">Total</td>
                                <td style="text-align:right;">${formatcemua(t_netto)}</td>
                                <td style="text-align:right;">${formatcemua(t_sisa)}</td>
                                <td style="text-align:right;"></td>
                                <td style="text-align:right;"></td>
                                <td class="text-center"></td>
                                </tr>`
                        $('#exampleModalLabel').text(`${i_customer} - ${e_customer_name}`);
                        $('.modal-body').html(
                            `<table class="table color-table inverse-table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">No. Nota</th>
                                        <th class="text-center">Tgl. Nota</th>
                                        <th class="text-center">Tgl. JT</th>
                                        <th class="text-center">No. SJ</th>
                                        <th class="text-right">Jumlah Bayar</th>
                                        <th class="text-right">Sisa</th>
                                        <th class="text-right">Lama</th>
                                        <th class="text-right">TOP</th>
                                        <th class="text-center">Jenis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${tr}
                                </tbody>
                            </table>`
                        );

                        // Show the modal
                        $('#exampleModal').modal('show');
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