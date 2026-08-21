<!DOCTYPE html>
<html lang="en" class="html">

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

        .loader-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 26px 36px;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .18);
            width: 50%;
            position: fixed;
            top: 20%;
            left: 25%;
            z-index: 9999
        }

        .loader {
            width: 52px;
            height: 52px;
            border: 5px solid #e5e7eb;
            border-top: 5px solid #198754;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loader-text {
            margin-top: 14px;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            letter-spacing: .3px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?></h3>
                <?php $text = '';
                if ($laporan == 'exp_opname_nota' || $laporan == 'exp_opname_nota_hutang' || $laporan == 'keterlambatan_percustomer' || $laporan == 'exp_opname_meterai' || $laporan == 'umur_piutang') {
                    $text = 'Berdasarkan : Tgl ' . ucwords(str_replace("_", " ", $check_nota)) . ' (' . $d_to_nota . ')';
                } else if (in_array($laporan, ['opname_giro'])) {
                    $text = 'S.d : Tgl ' .  $d_to_nota;
                } else if (in_array($laporan, ['targetcollection', 'targetcollectionsalesman', 'penjualan_vs_collection', 'exp_hitung_nilai_stock_hpp', 'mutasi_nilai_stock_hpp', 'saldo_hllpd', 'cash_flow'])) {
                    $_bulan = format_bulan($periode);
                    $_bulan = substr($_bulan, 2);
                    $text = 'Periode :' . $_bulan;
                } else if (in_array($laporan, ['exp_stock_nas_harga_beli'])) {
                    $text = 'Periode : ' . format_bulan($d_to);
                } else if ($laporan == 'biaya_vs_omset') {
                    $text = 'Periode : ' . format_bulan_tahun($d_from) . ' [s/d] ' . format_bulan_tahun($d_to);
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
                                <th data-field="e_remark_head">Keterangan Header</th>
                                <th data-field="tanggal_bukti">Tgl. Bukti</th>
                                <th data-field="area_item">Area Transaksi</th>
                                <th data-field="e_remark">Keterangan Item</th>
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
                                <th data-field="tanggal_bukti">Tgl. Bukti</th>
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
                <?php } elseif ($laporan == 'exp_opname_nota_hutang') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data') ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="e_supplier_name">Nama Pemasok</th>
                                <th data-field="i_supplier">Kode Pemasok</th>
                                <th data-field="pkp">PKP</th>
                                <th data-field="n_top">TOP</th>
                                <th data-field="i_op">No. Pesanan</th>
                                <th data-field="d_op">Tgl. Pesanan</th>
                                <th data-field="i_btb">No. Penerimaan</th>
                                <th data-field="d_btb">Tgl. Penerimaan</th>
                                <th data-field="i_nota">Nota Pembelian</th>
                                <th data-field="d_nota">Tgl. Nota Pembelian</th>
                                <th data-field="d_jatuh_tempo">Tgl. Jatuh Tempo</th>
                                <th data-field="v_total" data-align="right">Nilai Nota</th>
                                <th data-field="v_sisa" data-align="right">Sisa Nota</th>
                                <th data-field="status" data-align="center">Status</th>
                                <th data-field="v_lama" data-align="center">Umur Hutang</th>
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
                                <th data-field="nama_sales">Nama Salesman</th>
                                <th data-field="n_top">TOP</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
                                <th data-field="d_receive">Tgl. Terima</th>
                                <th data-field="d_jatuh_tempo">Tgl. J.Tempo</th>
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
                                <th data-field="v_alokasi_pph" data-align="right">ALOKASI PPH</th>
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

                <?php } else if ($laporan == 'setor_tunai') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" class="text-center">No</th>
                                <th data-field="i_area" class="text-center">Kode Area</th>
                                <th data-field="e_area" class="text-center">Nama Area</th>
                                <th data-field="d_st" class="text-left">Tgl. Setor</th>
                                <th data-field="i_st_id" class="text-center">No. Setor</th>
                                <th data-field="d_tunai" class="text-left">No. Tunai</th>
                                <th data-field="i_tunai_id" class="text-center">Tgl. Tunai</th>
                                <th data-field="v_setor" data-align="right">Jumlah Setor</th>
                                <th data-field="v_tunai" data-align="right">Jumlah Tunai</th>
                                <th data-field="v_alokasi" data-align="right">Jumlah Alokasi</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="i_document">No. Nota</th>
                                <th data-field="v_netto" data-align="right">Nilai Nota</th>
                                <th data-field="e_remark" class="text-center">Keterangan</th>
                                <th data-field="d_entry_setor" class="text-center">Tanggal Input Setor</th>
                                <th data-field="d_entry_tunai" class="text-center">Tanggal Input Tunai</th>
                            </tr>
                        </thead>
                    </table>

                <?php } else if ($laporan == 'keterlambatan_percustomer') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" class="text-center">No</th>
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
                            </tr>
                        </thead>
                    </table>

                <?php } else if ($laporan == 'giro_pelanggan') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_giro_id">No Dokumen</th>
                                <th data-field="d_giro">Tgl Dokumen</th>
                                <th data-field="e_area">Area</th>
                                <th data-field="i_customer">Kode Pelanggan</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="d_giro_terima">Terima</th>
                                <th data-field="d_giro_cair">Tanggal Cair</th>
                                <th data-field="d_giro_tolak">Tanggal Tolak</th>
                                <th data-field="d_giro_duedate">Jatuh Tempo</th>
                                <th data-field="e_giro_bank">Bank</th>
                                <th data-field="jml">Jumlah</th>
                                <th data-field="e_giro_description">Keterangan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'stockhargabeli') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_product_base">Kode Produk</th>
                                <th data-field="e_product_basename">Nama Produk</th>
                                <th data-field="e_color_name">Warna</th>
                                <th data-field="n_saldo_akhir">Stock</th>
                                <th data-field="v_price">Harga</th>
                                <th data-field="e_bagian_name">Gudang</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'itembarang_pertoko') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_document">No Nota</th>
                                <th data-field="i_customer">Kode Pelanggan</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="i_product_base">Kode Produk</th>
                                <th data-field="e_product_basename">Nama Produk</th>
                                <th data-field="e_harga">Kelompok Harga</th>
                                <th data-field="v_price">Harga</th>
                                <th data-field="n_quantity">Qty</th>
                                <th data-field="jumlah">Jumlah</th>
                                <th data-field="diskon">Diskon</th>
                                <th data-field="total">Total</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'info_kum') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" class="text-center">No</th>
                                <th data-field="e_area" class="text-center">Nama Area</th>
                                <th data-field="i_kum_id" class="text-center">No. Dokumen</th>
                                <th data-field="i_kum_id_manual" class="text-left">No. KU</th>
                                <th data-field="d_kum" class="text-left">Tgl. Dokumen</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="e_customer_name">Nama Salesman</th>
                                <th data-field="v_jumlah" data-align="right">Jumlah</th>
                            </tr>
                        </thead>
                    </table>

                <?php } elseif ($laporan == 'alokasi_hl') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="area">Area</th>
                                <th data-field="kode">Kode Pelanggan</th>
                                <th data-field="nama">Nama Pelanggan</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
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
                            </tr>
                        </thead>
                    </table>

                <?php } elseif ($laporan == 'info_dt') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="area">Area</th>
                                <th data-field="i_dt_id">No. DT</th>
                                <th data-field="d_dt">Tgl. DT</th>
                                <th data-field="jumlah" data-align="right">Jumlah</th>
                            </tr>
                        </thead>
                    </table>

                <?php } elseif ($laporan == 'info_dt_detail') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="area">Area</th>
                                <th data-field="i_dt_id">No. DT</th>
                                <th data-field="d_dt">Tgl. DT</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
                                <th data-field="nama">Nama Pelanggan</th>
                                <th data-field="jumlah_nota" data-align="right">Jml Nota</th>
                                <th data-field="sisa_nota" data-align="right">Sisa Nota</th>
                            </tr>
                        </thead>
                    </table>

                <?php } else if ($laporan == 'penjualan_vs_collection') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="2" class="text-center">No</th>
                                <th data-field="e_area" rowspan="2" class="text-left">Area</th>
                                <th data-field="e_sales" rowspan="2" class="text-left">Sales</th>
                                <th colspan="8" class="text-center">Penjualan</th>
                                <th colspan="5" class="text-center">Collection</th>
                                <th data-field="v_insentif3" rowspan="2" class="text-center">Total Insentif</th>
                                <th data-field="e_status" rowspan="2" class="text-center">Status</th>
                            </tr>
                            <tr>
                                <th data-field="v_target_jual" class="text-center">Target</th>
                                <th data-field="v_spb" class="text-center">SPB</th>
                                <th data-field="v_retur" class="text-center">Retur</th>
                                <th data-field="v_nota" class="text-center">Nota</th>
                                <th data-field="n_persen1" class="text-center">Persen</th>
                                <th data-field="v_insentif1" class="text-center">Insentif</th>
                                <th data-field="v_pendingan" class="text-center">Pendingan</th>
                                <th data-field="n_persen2" class="text-center">Persen</th>
                                <th data-field="v_target_coll" class="text-center">Target</th>
                                <th data-field="v_coll" class="text-center">Pelunasan</th>
                                <th data-field="n_persen3" class="text-center">Persen</th>
                                <th data-field="v_insentif2" class="text-center">Insentif</th>
                                <th data-field="v_nota90" class="text-center">Nota>90 Hari</th>
                            </tr>
                        </thead>
                    </table>

                <?php } elseif ($laporan == 'alokasi_retur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="area">Area</th>
                                <th data-field="i_document">No. Dokumen</th>
                                <th data-field="d_document">Tgl.Dokumen</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
                                <th data-field="nama">Nama Pelanggan</th>
                                <th data-field="salesman">Salesman</th>
                                <th data-field="i_kn">No. Nota Kredit</th>
                                <th data-field="jumlah_kn" data-align="right">Nilai Nota Kredit</th>
                                <th data-field="jumlah_nota" data-align="right">Nilai Nota</th>
                                <th data-field="jumlah_bayar" data-align="right">Bayar</th>
                                <th data-field="sisa_nota" data-align="right">Sisa Nota</th>
                            </tr>
                        </thead>
                    </table>

                <?php } elseif ($laporan == 'alokasi_bk') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="nama">Nama Pemasok</th>
                                <th data-field="i_pv_id">No. Pembayaran Voucher</th>
                                <th data-field="d_pv">Tgl. Pembayaran Voucher</th>
                                <th data-field="jumlahbk" data-align="right">Jml Pembayaran Voucher</th>
                                <th data-field="i_alokasi_id">No. Alokasi</th>
                                <th data-field="d_alokasi">Tgl. Alokasi</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
                                <th data-field="d_nota">Tgl. Jatuh Tempo</th>
                                <th data-field="jumlahalokasi" data-align="right">Jml Alokasi</th>
                                <th data-field="jumlah_nota" data-align="right">Jml Nota</th>
                                <th data-field="sisa_nota" data-align="right">Sisa Nota</th>
                                <th data-field="i_faktur_supplier">No Nota Pemasok</th>
                                <th data-field="e_remark">Keterangan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'alokasimeterai') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_document">No Nota</th>
                                <th data-field="d_document">Tgl Nota</th>
                                <th data-field="d_jatuh_tempo">Tgl Jatuh Tempo</th>
                                <th data-field="e_area">Area</th>
                                <th data-field="e_city_name">Kota</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="n_customer_toplength">TOP</th>
                                <th data-field="e_sales">Nama Sales</th>
                                <th data-field="v_nota_netto">Nilai Nota</th>
                                <th data-field="v_sisa">Sisa Nota</th>
                                <th data-field="v_jumlah">Nilai Meterai</th>
                                <th data-field="v_meterai_sisa">Sisa Meterai</th>
                                <th data-field="i_document_alokasi">No Alokasi</th>
                                <th data-field="jenis_bayar">Jenis Bayar</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'kreditnotaretur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_document">No KN Retur</th>
                                <th data-field="d_document">Tgl KN Retur</th>
                                <th data-field="i_document_bbm">No BBM</th>
                                <th data-field="d_document_bbm">Tgl BBM</th>
                                <th data-field="e_area">Area</th>
                                <th data-field="i_customer">Kode Pelanggan</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="e_sales">Nama Sales</th>
                                <th data-field="v_bersih">Nilai Bersih</th>
                                <th data-field="v_sisa">Sisa Nota</th>
                                <th data-field="action" data-align="center">Detail</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'kreditnotanonretur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_document">No KN Retur</th>
                                <th data-field="d_document">Tgl KN Retur</th>
                                <!-- <th data-field="i_document_nota">No Nota</th>
                                <th data-field="d_document_nota">Tgl Nota</th> -->
                                <th data-field="e_area">Area</th>
                                <th data-field="i_customer">Kode Pelanggan</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="e_sales">Nama Sales</th>
                                <th data-field="v_bersih">Nilai Bersih</th>
                                <!-- <th data-field="v_sisa">Sisa Nota</th> -->
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'ttdnota') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="e_area">Area</th>
                                <th data-field="i_customer">Kode Pelanggan</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="e_sales">Nama Sales</th>
                                <th data-field="i_document_sj">No SJ</th>
                                <th data-field="d_document_sj">Tgl SJ</th>
                                <th data-field="i_document">No Nota</th>
                                <th data-field="d_document">Tgl Nota</th>
                                <th data-field="v_bersih">Nilai Bersih</th>
                                <th data-field="v_sisa">Sisa Nota</th>
                                <th data-field="n_print">Cetak</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_alokasi_non_retur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="e_area_name">Area</th>
                                <th data-field="i_alokasi">No. Alokasi</th>
                                <th data-field="d_alokasi">Tgl. Alokasi</th>
                                <th data-field="i_kn">No. Referensi</th>
                                <th data-field="d_kn">Tgl. Referensi</th>
                                <th data-field="i_customer">KodeLang</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="e_remark">Keterangan</th>
                                <th data-field="v_jumlah" data-align="right">Jumlah Alokasi</th>
                                <th data-field="v_lebih" data-align="right">Lebih</th>
                                <th data-field="i_nota_id">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
                                <th data-field="v_sisa" data-align="right">Sisa Nota</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'revisibatalnota') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="status_batal">Status Batal</th>
                                <th data-field="d_entry">Tgl Revisi/Batal</th>
                                <th data-field="i_document">Nomor Nota</th>
                                <th data-field="d_document">Tgl Nota</th>
                                <th data-field="i_customer">Kode Pelanggan</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="v_bersih_old">Nota Netto Sebelumnya</th>
                                <th data-field="v_bersih">Nota Netto</th>
                                <th data-field="e_alasan_name">Alasan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_stock_nas_harga_beli') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_product_base">Kode Produk</th>
                                <th data-field="e_product_basename">Nama Produk</th>
                                <th data-field="e_color_name">Warna</th>
                                <th data-field="n_saldo_akhir">Stock</th>
                                <th data-field="v_price">Harga</th>
                                <th data-field="e_bagian_name">Gudang</th>
                                <th data-field="action">Action</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_cash_opname') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_document" data-align="center">No Dokumen</th>
                                <th data-field="d_document" data-align="center">Tanggal Dokumen</th>
                                <th data-field="e_area_name">Area</th>
                                <th data-field="e_coa_name">Perkiraan (CoA)</th>
                                <th data-field="v_saldo" data-align="right">Saldo</th>
                                <th data-field="v_total" data-align="right">Total Cash Opname</th>
                                <th data-field="v_selisih" data-align="right">Selisih</th>
                                <th data-field="e_remark">Keterangan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'biaya_vs_omset') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_area">Kode Area</th>
                                <th data-field="e_area">Area</th>
                                <th data-field="v_kas_kecil" data-align="right">Biaya Kas Kecil</th>
                                <th data-field="v_kas_besar" data-align="right">Biaya Kas Besar</th>
                                <th data-field="v_kas_bank" data-align="right">Biaya Bank</th>
                                <th data-field="v_total_biaya" data-align="right">Jumlah Biaya</th>
                                <th data-field="v_omset" data-align="right">Omset</th>
                                <th data-field="n_percent">Persentase</th>
                                <th data-field="action" data-align="center">Detail</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'pemakaian_meterai') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_document" class="text-center" data-align="center">No. Nota</th>
                                <th data-field="d_document" class="text-center" data-align="center">Tgl. Nota</th>
                                <th data-field="d_jatuh_tempo" class="text-center" data-align="center">Tgl. Jth Tempo</th>
                                <th data-field="e_area">Area</th>
                                <th data-field="i_customer" class="text-center" data-align="center">KdLang</th>
                                <th data-field="e_customer_name">NmLang</th>
                                <th data-field="n_customer_toplength" class="text-center" data-align="center">TOP</th>
                                <th data-field="e_sales">Sales</th>
                                <th data-field="v_bersih" data-align="right">Nilai Nota</th>
                                <th data-field="v_sisa" data-align="right">Sisa Nota</th>
                                <th data-field="v_meterai" data-align="right">Nilai Meterai</th>
                                <th data-field="v_alokasi" data-align="right">Jumlah Dibayar</th>
                                <th data-field="i_alokasi" class="text-center" data-align="center">No. Alokasi</th>
                                <th data-field="d_alokasi" class="text-center" data-align="center">Tgl. Alokasi</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_hitung_nilai_stock_hpp') { ?>
                    <table class="nowrap" data-id="exp_hitung_nilai_stock_hpp" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product">NAMA BARANG</th>
                                <th class="table-light" data-field="e_color_name">MOTIF/WARNA</th>
                                <th class="table-light" data-align="right" data-field="n_quantity_beli">BELI</th>
                                <th class="table-light" data-align="right" data-field="n_saldo_akhir">SALDO AKHIR</th>
                                <th class="table-light" data-align="right" data-field="v_price_manual">HARGA</th>
                                <th class="table-light" data-align="right" data-field="v_total">TOTAL</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'saldo_hllpd') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="area">Area</th>
                                <th data-field="i_document">No. Dokumen</th>
                                <th data-field="d_document">Tgl. Dokumen</th>
                                <th data-field="bank" data-formatter="voucherFormatter">Bank</th>
                                <th data-field="no_voucher">No. Voucher</th>
                                <th data-field="tanggal_voucher">Tgl. Voucher</th>
                                <th data-field="debet" data-align="right">Debet</th>
                                <th data-field="credit" data-align="right">Kredit</th>
                                <th data-field="balance" data-align="right">Saldo</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'umur_piutang') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data') ?>" data-fixed-columns="true" data-fixed-number="4">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="e_area_name">Area</th>
                                <th data-field="codee" data-align="right">Kode Customer</th>
                                <th data-field="e_customer_name">Nama Customer</th>
                                <th data-field="total" data-align="right">Total Piutang</th>
                                <th data-field="kat1" data-align="right">0-30</th>
                                <th data-field="kat2" data-align="right">31-60</th>
                                <th data-field="kat3" data-align="right">61-90</th>
                                <th data-field="kat4" data-align="right">>90</th>
                                <th data-field="kat5" data-align="right">Piutang Berjalan</th>
                                <th data-field="bln0" data-align="right">Tahun Lalu</th>
                                <?php
                                $nbln = (int) substr($d_to_nota, 5, 2);
                                $sbln = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
                                for ($i = 1; $i <= $nbln; $i++) {
                                    $dtfld = 'bln' . $i;
                                    echo '<th data-field="' . trim($dtfld) . '" data-align="right">' . $sbln[$i - 1] . '</th>';
                                }
                                ?>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'dnap_retur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_supplier">Kode Supplier</th>
                                <th data-field="e_supplier_name">Nama Supplier</th>
                                <th data-field="i_document" data-align="center">No DN</th>
                                <th data-field="d_document" data-align="center">Tgl DN</th>
                                <th data-field="i_document_bbm" data-align="center">No. BBK</th>
                                <th data-field="d_document_bbm" data-align="center">Tgl. BBK</th>
                                <th data-field="v_gross" data-align="right">Nilai Kotor</th>
                                <th data-field="v_discount" data-align="right">Diskon</th>
                                <th data-field="v_netto" data-align="right">Nilai Bersih</th>
                                <th data-field="v_sisa" data-align="right">Sisa</th>
                                <th data-field="e_remark">Keterangan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'alokasidnap_retur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_supplier">Kode Supplier</th>
                                <th data-field="e_supplier_name">Nama Pemasok</th>
                                <th data-field="i_alokasi_id">No. Alokasi</th>
                                <th data-field="d_alokasi">Tgl. Alokasi</th>
                                <th data-field="i_dn">No. DN</th>
                                <th data-field="d_dn">Tgl. DN</th>
                                <th data-field="v_dn" data-align="right">Jml Pembayaran</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota">Tgl. Nota</th>
                                <th data-field="d_jatuh_tempo">Tgl. Jatuh Tempo</th>
                                <th data-field="i_faktur_supplier">No Nota Pemasok</th>
                                <th data-field="v_alokasi" data-align="right">Nilai Alokasi</th>
                                <th data-field="v_jumlah_nota" data-align="right">Jml Nota</th>
                                <th data-field="v_sisa_nota" data-align="right">Sisa Nota</th>
                                <th data-field="e_remark">Keterangan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'dnap_nonretur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_document">No DN Non Retur</th>
                                <th data-field="d_document">Tgl DN Non Retur</th>
                                <th data-field="i_supplier">Kode Supplier</th>
                                <th data-field="e_supplier_name">Nama Supplier</th>
                                <th data-field="i_coa">No CoA</th>
                                <th data-field="e_coa_name">Nama CoA</th>
                                <th data-field="i_referensi">No Referensi</th>
                                <th data-field="d_referensi">Tgl Referensi</th>
                                <th data-field="v_gross" data-align="right">Kotor</th>
                                <th data-field="v_disc" data-align="right">Potongan</th>
                                <th data-field="v_total" data-align="right">Nilai Bersih</th>
                                <th data-field="v_sisa" data-align="right">Nilai Sisa</th>
                                <th data-field="e_remark">Keterangan</th>
                                <!-- <th data-field="action" data-align="center">Detail</th> -->
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'alokasidnap_nonretur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_document">No. Alokasi</th>
                                <th data-field="d_document" data-align="center">Tgl. Alokasi</th>
                                <th data-field="i_document_ref">No. DN Non Retur</th>
                                <th data-field="d_document_ref" data-align="center">Tgl. DN Non Retur</th>
                                <th data-field="i_supplier" data-align="center">Kode Supplier</th>
                                <th data-field="e_supplier_name">Nama Supplier</th>
                                <th data-field="e_coa_name">Nama CoA</th>
                                <th data-field="v_alokasi_total" data-align="right">Jml Alokasi Total</th>
                                <th data-field="v_alokasi_total_lebih" data-align="right">Jml Alokasi Total Lebih</th>
                                <th data-field="i_nota">No. Nota</th>
                                <th data-field="d_nota" data-align="center">Tgl. Nota
                                <th data-field="v_nota_alokasi" data-align="right">Nilai Nota</th>
                                <th data-field="v_jumlah" data-align="right">Nilai Bayar</th>
                                <th data-field="v_sisa_nota" data-align="right">Nilai Sisa Nota</th>
                                <th data-field="d_jatuh_tempo" data-align="center">Tgl. Jatuh Tempo</th>
                                <th data-field="i_faktur_supplier" data-align="left">No. Faktur Supplier</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'cnap') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_document">No CN AP</th>
                                <th data-field="d_document">Tgl CN AP</th>
                                <th data-field="e_supplier_name">Nama Supplier</th>
                                <th data-field="v_bersih">Nilai </th>
                                <th data-field="v_sisa">Sisa Nota</th>
                                <th data-field="action" data-align="center">Detail</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'cash_flow') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="auto" data-search="true" data-side-pagination="server" data-pagination="false" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data') ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="icoa" data-align="right">Kode CoA</th>
                                <th data-field="ecoaname">Nama CoA</th>
                                <?php
                                $sbln   = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
                                $tahun  = substr($periode, 0, 4);
                                $nbln   = (int) substr($periode, 5, 2);
                                $tahunx = (int)$tahun - 1;
                                $ntot   = $nbln;

                                echo '<th data-field="bln00" data-align="right">' . $sbln[11] . ' ' . $tahunx . '</th>';

                                for ($i = 1; $i <= $ntot; $i++) {
                                    $dtfld = ($i < 10 ? 'bln0' . $i : 'bln' . $i);
                                    echo '<th data-field="' . trim($dtfld) . '" data-align="right">' . $sbln[$i - 1] . ' ' . $tahun . '</th>';
                                }
                                ?>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'opname_giro') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id">No</th>
                                <th data-field="i_giro_id">No Dokumen</th>
                                <th data-field="d_giro">Tgl Dokumen</th>
                                <th data-field="e_area">Area</th>
                                <th data-field="i_customer">Kode Pelanggan</th>
                                <th data-field="e_customer_name">Nama Pelanggan</th>
                                <th data-field="d_giro_terima">Terima</th>
                                <th data-field="d_giro_cair">Tanggal Cair</th>
                                <th data-field="d_giro_tolak">Tanggal Tolak</th>
                                <th data-field="d_giro_duedate">Jatuh Tempo</th>
                                <th data-field="e_giro_bank">Bank</th>
                                <th data-field="jml" data-align="right">Jumlah</th>
                                <th data-field="e_giro_description">Keterangan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'mutasi_nilai_stock_hpp') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/data') ?>" data-fixed-columns="true" data-fixed-number="4">
                        <thead>
                            <tr>
                                <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                                <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                                <th rowspan="3" data-field="i_product_base">Kode Produk</th>
                                <th rowspan="3" data-field="e_product_basename">Nama Produk</th>
                                <th rowspan="3" class="text-center" data-field="v_price">Harga</th>

                                <th colspan="2" class="text-center">Saldo Awal</th>
                                <th colspan="6" class="text-center">Masuk</th>
                                <th colspan="8" class="text-center">Keluar</th>
                                <th colspan="2" class="text-center">Saldo Akhir</th>
                            </tr>

                            <tr>
                                <!-- SALDO AWAL -->
                                <th rowspan="2" class="text-center" data-field="n_qty_saldo_awal">QTY</th>
                                <th rowspan="2" class="text-center" data-field="v_saldo_awal">RP</th>

                                <!-- MASUK -->
                                <th colspan="2" class="text-center">Beli</th>
                                <th colspan="2" class="text-center">Retur</th>
                                <th colspan="2" class="text-center">Retur<br>Cabang</th>

                                <!-- KELUAR -->
                                <th colspan="2" class="text-center">Jual</th>
                                <th colspan="2" class="text-center">Retur</th>
                                <th colspan="2" class="text-center">Retur<br>Cabang</th>
                                <th colspan="2" class="text-center">BBKH</th>

                                <!-- SALDO AKHIR -->
                                <th rowspan="2" class="text-center" data-field="n_qty_saldo_akhir">QTY</th>
                                <th rowspan="2" class="text-center" data-field="v_saldo_akhir">RP</th>
                            </tr>

                            <tr>
                                <!-- MASUK -->
                                <th data-field="n_qty_beli_masuk">QTY</th>
                                <th data-field="v_beli_masuk">RP</th>

                                <th data-field="n_qty_retur_masuk">QTY</th>
                                <th data-field="v_retur_masuk">RP</th>

                                <th data-field="n_qty_retur_masuk_cab">QTY</th>
                                <th data-field="v_retur_masuk_cab">RP</th>

                                <!-- KELUAR -->
                                <th data-field="n_qty_jual_keluar">QTY</th>
                                <th data-field="v_jual_keluar">RP</th>

                                <th data-field="n_qty_retur_keluar">QTY</th>
                                <th data-field="v_retur_keluar">RP</th>

                                <th data-field="n_qty_retur_keluar_cab">QTY</th>
                                <th data-field="v_retur_keluar_cab">RP</th>

                                <th data-field="n_qty_bbkh_keluar">QTY</th>
                                <th data-field="v_bbkh_keluar">RP</th>
                            </tr>
                        </thead>
                    </table>
                <?php } ?>
            </div>
            <div class="card-footer text-muted">
                <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
                <?php $urlCetak = base_url() . $folder . '/cform/cetak/' . $laporan . '/' . $d_from . '/' . $d_to . '/' . $i_area . '/' . $i_coa . '/' . @$periode ?>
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

    <div class="modal fade" id="exp_keuangan_modal" tabindex="-1" aria-labelledby="exp_keuangan_modal_label" aria-hidden="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h4 class="modal-title text-start" id="exp_keuangan_modal_label">Surat Jalan</h4>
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
    <script src="<?= base_url(); ?>assets/plugins/bower_components/blockUI/jquery.blockUI.js"></script>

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

        /** export Nas stock harga  */
        const show_detail_stock_nas_harga_beli = function(stringParams) {
            let encoded = stringParams;
            // step 1: decode URL-encoded string
            let decoded = decodeURIComponent(encoded);
            // step 2: parse JSON
            let params = JSON.parse(decoded);

            // console.log(params.url);
            // console.log(params.id);
            let _url = '<?= base_url($folder . '/cform'); ?>'
            if (params?.url) {
                _url = params.url;
            }

            let _data = {};
            if (params?.id) {
                _data.id = params.id;
            }

            _data.export = 'f';
            if (params?.export == 't') {
                _data.export = 't';
            }

            const selectorLoading = '.html';

            $.ajax({
                type: "post",
                data: _data,
                url: _url,
                dataType: "json",
                beforeSend: function() {
                    showLoadingScreen(selectorLoading);
                },
                success: function(response) {
                    const data = response?.data;
                    // if (data.length > 0) {
                    let tr = '';
                    let no = 0;
                    let totalNQuantity = 0;
                    let totalVPrice = 0;
                    let totalVTotal = 0;

                    let eProductBasename = '';
                    let iProductBase = '';

                    for (let i = 0; i < data?.length; i++) {
                        no++;
                        tr += `<tr><td>${no}</td>
                                <td class="text-left">${data[i]['i_product_base']}</td>
                                <td class="text-left">${data[i]['e_product_basename']} - ${data[i]['e_size_name']}</td>
                                <td class="text-left">${data[i]['e_color_name']}</td>                                
                                <td class="text-left">${data[i]['e_bagian_name']}</td>
                                <td class="text-end">${data[i]['n_saldo_akhir']}</td>
                                <td class="text-end" style="min-width: 8rem;">Rp. ${formatcemuaminus(data[i]['v_price'])}</td>
                                <td class="text-end" style="min-width: 8rem;">Rp. ${formatcemuaminus(data[i]['v_total'])}</td>
                                </tr>`;

                        totalNQuantity += parseFloat(data[i]['n_saldo_akhir']) || 0;
                        totalVPrice += parseFloat(data[i]['v_price']) || 0;
                        totalVTotal += parseFloat(data[i]['v_total']) || 0;

                        if (eProductBasename == '') {
                            eProductBasename = data[i]['e_product_basename'];
                        }

                        if (iProductBase == '') {
                            iProductBase = data[i]['i_product_base'];
                        }
                    }

                    // header 
                    let header1 = `STOCK NAS + HARGA BELI`;
                    let header2 = `${iProductBase}`;
                    let header3 = `${eProductBasename}`;

                    $('#exp_keuangan_modal_label').html(`${header1}<br/>${header2}<br/>${header3}`);
                    $('#exp_keuangan_modal .modal-body').html(
                        `<table class="table color-table inverse-table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">NO</th>
                                        <th class="text-center">KODE BARANG</th>
                                        <th class="text-center">NAMA BARANG</th>
                                        <th class="text-center">WARNA/MOTIF</th>
                                        <th class="text-center">GUDANG</th>
                                        <th class="text-center">STOK</th>
                                        <th class="text-center">HARGA BELI</th>
                                        <th class="text-center">JUMLAH</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${tr}
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="5" class="text-end" style="padding-right: 2rem;"><b>Total</b></th>
                                        <th colspan="" class="text-end">${totalNQuantity}</th>
                                        <th colspan="" class="text-end">RP. ${formatcemuaminus(totalVPrice)}</th>
                                        <th colspan="" class="text-end">RP. ${formatcemuaminus(totalVTotal)}</th>
                                    </tr>
                                </tfoot>
                            </table>`
                    );

                    // create new params 
                    params.export = 1;
                    const newStringParams = encodeURIComponent(JSON.stringify(params));

                    // append button export
                    $('#exp_keuangan_modal .modal-footer #btn-export-excel').remove();

                    let buttonExport = `<button type="button" id="btn-export-excel" data-params="${newStringParams}" class="btn btn-success" data-bs-dismiss="modal">Export</button>`;
                    $('#exp_keuangan_modal .modal-footer').append(buttonExport);

                    $('#exp_keuangan_modal').on('hide.bs.modal', function() {
                        $('#btn-export-excel').remove();
                    });
                    // Show the modal
                    $('#exp_keuangan_modal').modal('show');
                    // }
                },
                error: function() {
                    console.log('Error :)');
                    $(selectorLoading).unblock();
                },
                complete: function(data) {
                    $(selectorLoading).unblock();
                }
            });
        }

        $(document).on('click', '#btn-export-excel', function() {
            const t = $(this);
            let dataParams = t.attr('data-params');

            let decoded = decodeURIComponent(dataParams);
            console.log('decoded' + decoded);
            // step 2: parse JSON
            let params = JSON.parse(decoded);
            if (params.url) {
                window.open(`${params.url}?id=${params.id}&export=${params.export}`, "_self");
            }
        })

        function formatcemuaminus(input) {
            let isMinus = false;
            var num = input.toString();
            // jika minus, ada tanda strip
            if (num.indexOf("-") > -1) {
                num.replace("-", "");
                isMinus = true;
                num = Math.abs(parseFloat(num)).toString();
            }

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

            if (isMinus) {
                // kembalikan tanda minus
                input = "- " + input;
            }

            return input;
        }

        $(document).ready(function() {
            // jalankan popover
            $('table[data-id="exp_hitung_nilai_stock_hpp"]').on('post-body.bs.table', function() {
                // Destroy old popovers to avoid duplicates
                document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
                    let popover = bootstrap.Popover.getInstance(el);
                    if (popover) popover.dispose();
                });

                // Initialize new popovers
                document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
                    new bootstrap.Popover(el);
                });
                console.log('popover init');
            });

        }) /* end document ready */

        function voucherFormatter(value, row, index) {
            return value; // tampilkan apa adanya
        }

        function removeLoadingScreen() {
            $(selector).unblock();
        }

        function showLoadingScreen(selector) {
            //include block.js for using this
            $(selector).block({
                message: `
                    <div class="loader-wrapper">
                        <div class="loader"></div>
                        <div class="loader-text">Memuat Data...</div>
                    </div>
                `,
                css: {
                    border: 'none',
                    backgroundColor: 'transparent'
                },
                overlayCSS: {
                    backgroundColor: '#000',
                    opacity: 0.4
                }
            });
        }
    </script>

</body>

</html>