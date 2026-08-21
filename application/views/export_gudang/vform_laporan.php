<!DOCTYPE html>
<html lang="en" class="html">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="<?= base_url(); ?>assets/css/style.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-5.1.3/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-icons/bootstrap-icons.css'; ?>" rel="stylesheet">
    <style>
        .nowrap {
            white-space: nowrap !important;
        }

        .no-underline {
            text-decoration: none !important;
        }

        .modal-xl {
            max-width:
                /* 1140px */
                1440px;
            /* atau sesuai kebutuhan */
        }

        .modal-open .modal {
            padding-top: 0px !important;
        }

        .bg-grad-masuk-bagus {
            background-image: linear-gradient(to bottom, #d1e7dd 40%, #cfe2ff 100%)
        }

        .bg-grad-keluar-bagus {
            background-image: linear-gradient(to bottom, #f8d7da 40%, #cfe2ff 100%)
        }

        .bg-grad-masuk-bagus,
        .bg-grad-keluar-bagus {
            transition: 0.5s;
            background-size: 200% auto;
            color: black;
            text-align: right;
            box-shadow: 0 0 20px #eee;
        }

        .bg-grad-masuk-bagus:hover,
        .bg-grad-keluar-bagus:hover {
            background-position: bottom top;
            /* change the direction of the change here */
            color: #000;
        }

        .highlight {
            background: linear-gradient(45deg, #ff8c00, #ff4500, #ffd700);
            background-size: 400% 400%;
            color: #fff;
            font-weight: bold;
            border-radius: 3px;
            padding: 1px 3px;
            animation: flame 1.5s infinite alternate;
            box-shadow: 0 0 5px rgba(255, 140, 0, 0.8);
        }

        @keyframes flame {
            0% {
                background-position: 0% 50%;
                box-shadow: 0 0 4px rgba(255, 140, 0, 0.7);
            }

            50% {
                background-position: 100% 50%;
                box-shadow: 0 0 18px rgba(255, 69, 0, 1);
            }

            100% {
                background-position: 0% 50%;
                box-shadow: 0 0 4px rgba(255, 140, 0, 0.7);
            }
        }

        .highlight {
            background-color: #FFE082
                /* #7d9f8a */
            ;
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
                <?php if (in_array($laporan, ['exp_hitung_nilai_stock_hpp'])) { ?>
                    <h4><?= 'Periode : ' . format_bulan_tahun(@$periode . '-01')  ?></h4>
                <?php } else { ?>
                    <h4><?= 'Periode :' . format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4>
                <?php } ?>
            </div>
            <div class="card-body">
                <?php
                if ($laporan == 'exp_gudang_jadi') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="720" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                <th class="table-light" rowspan="2" data-field="kode">Kode</th>
                                <th class="table-light" rowspan="2" data-field="nama">Nama Barang</th>
                                <th class="table-light" rowspan="2" data-field="warna">Warna</th>
                                <th class="table-light" rowspan="2" data-field="size">Size</th>
                                <th class="table-light" rowspan="2" data-field="kategori">Kategori Penjualan</th>
                                <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Sawal<br>Bagus</th>
                                <th rowspan="2" data-field="n_saldo_awal_gradeb" data-align="right" class="table-warning">Sawal<br>Grade B</th>
                                <th data-align="center" colspan="5" class="table-success">Masuk Dari</th>
                                <th data-align="center" colspan="4" class="table-danger">Keluar Ke</th>
                                <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-primary">Adjustment</th>
                                <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Sakhir<br>Bagus</th>
                                <th rowspan="2" data-field="n_saldo_akhir_gradeb" data-align="right" class="table-warning">Sakhir<br>Grade B</th>
                                <th rowspan="2" data-field="n_so" data-align="right" class="table-primary">SO<br>Bagus</th>
                                <th rowspan="2" data-field="n_so_gradeb" data-align="right" class="table-warning">SO<br>Grade B</th>
                                <th rowspan="2" data-field="n_selisih" data-align="right" class="table-primary">Selisih<br>Bagus</th>
                                <th rowspan="2" data-field="n_selisih_gradeb" data-align="right" class="table-warning">Selisih<br>Grade B</th>
                            </tr>
                            <tr>
                                <th data-field="n_masuk_supplier" data-align="right" class="table-primary">Dari<br>Supplier</th>
                                <th data-field="n_masuk_bagus" data-align="right" class="table-primary">Packing<br>(Bagus)</th>
                                <th data-field="n_masuk_repair" data-align="right" class="table-primary">Packing<br>(Hasil Perbaikan)</th>
                                <th data-field="n_masuk_gradeb" data-align="right" class="table-warning">Finishing<br>(Grade B)</th>
                                <th data-field="n_masuk_retur" data-align="right" class="table-primary">Pelanggan<br>(Retur)</th>
                                <th data-field="n_keluar_bagus" data-align="right" class="table-primary">Pelanggan<br>(Bagus)</th>
                                <th data-field="n_keluar_gradeb" data-align="right" class="table-warning">Pelanggan<br>(Grade B)</th>
                                <th data-field="n_keluar_retur_bagus" data-align="right" class="table-primary">Packing<br>(Retur Bagus)</th>
                                <th data-field="n_keluar_endorse" data-align="right" class="table-primary">Endorse<br>(Bagus)</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_gudang_material') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="720" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_material'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                <th class="table-light" rowspan="2" data-field="i_material">Kode</th>
                                <th class="table-light" rowspan="2" data-field="e_material_name">Nama Barang</th>
                                <th class="table-light" rowspan="2" data-field="e_satuan_name">Satuan Pemakaian</th>
                                <th class="table-light" rowspan="2" data-field="e_brand_name">Brand</th>
                                <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Saldo<br />Awal</th>
                                <th data-align="center" colspan="8" class="table-success text-center">Masuk</th>
                                <th rowspan="2" data-field="n_total_masuk" data-align="center" class="table-success">Total<br />Masuk</th>
                                <th data-align="center" colspan="8" class="table-danger">Keluar</th>
                                <th rowspan="2" data-field="n_total_keluar" data-align="center" class="table-danger">Total<br />Keluar</th>
                                <th rowspan="2" data-field="n_git_penjualan" data-align="center" class="table-info">GIT<br />Penjualan</th>
                                <th rowspan="2" data-field="n_git_internal" data-align="center" class="table-info">GIT<br />Internal</th>
                                <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Sakhir<br>Bagus</th>
                                <th rowspan="2" data-field="n_so" data-align="right" class="table-success">SO<br>Bagus</th>
                                <th rowspan="2" data-field="n_selisih" data-align="right" class="table-danger">Selisih<br>Bagus</th>
                            </tr>
                            <tr>
                                <th data-field="n_masuk_grey" data-align="right" class="table-warning text-center">Dari<br>Grey</th>
                                <th data-field="n_masuk_supplier" data-align="right" class="table-warning text-center">Dari<br>Supplier</th>
                                <th data-field="n_masuk_makloon" data-align="right" class="table-warning text-center">Dari<br>Makloon</th>
                                <th data-field="n_masuk_proses" data-align="right" class="table-warning text-center">Dari<br>Proses</th>
                                <th data-field="n_masuk_gudang_lain" data-align="right" class="table-warning text-center">Dari<br>Gudang<br />Lain</th>
                                <th data-field="n_masuk_gudang_jadi" data-align="right" class="table-warning text-center">Dari<br>Retur<br />Penjualan</th>
                                <th data-field="n_masuk_pengadaan_finishing" data-align="right" class="table-warning text-center">Dari<br>Pengadaan<br />Finishing</th>
                                <th data-field="n_masuk_retur_cutting" data-align="right" class="table-warning text-center">Dari<br>Retur<br />Cutting</th>

                                <th data-field="n_keluar_supplier" data-align="right" class="table-warning text-center">Ke<br>Supplier</th>
                                <th data-field="n_keluar_makloon" data-align="right" class="table-warning text-center">Ke<br>Makloon</th>
                                <th data-field="n_keluar_proses_internal" data-align="right" class="table-warning text-center">Ke<br>Proses<br />Internal</th>
                                <th data-field="n_keluar_proses_STB_material" data-align="right" class="table-warning text-center">Ke<br>Proses<br />STB Material</th>
                                <th data-field="n_keluar_cutting" data-align="right" class="table-warning text-center">Ke<br>Cutting</th>
                                <th data-field="n_keluar_gudang_jadi" data-align="right" class="table-warning text-center">Ke<br>Gudang<br />Jadi</th>
                                <th data-field="n_keluar_pelanggan" data-align="right" class="table-warning text-center">Ke<br>Pelanggan</th>
                                <th data-field="n_keluar_penggunaan" data-align="right" class="table-warning text-center">Ke<br>Penggunaan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_gudang_benang') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="720" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_material_tekstil'); ?>" data-fixed-columns="false" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                <th class="table-light" rowspan="2" data-field="i_material">Kode</th>
                                <th class="table-light" rowspan="2" data-field="e_material_name">Nama Barang</th>
                                <th class="table-light" rowspan="2" data-field="e_satuan_name">Satuan Pemakaian</th>
                                <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Saldo<br />Awal</th>
                                <th data-align="center" colspan="4" class="table-success text-center">Masuk</th>
                                <th rowspan="2" data-field="n_total_masuk" data-align="center" class="table-success">Total<br />Masuk</th>
                                <th data-align="center" colspan="3" class="table-danger">Keluar</th>
                                <th rowspan="2" data-field="n_total_keluar" data-align="center" class="table-danger">Total<br />Keluar</th>

                                <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Sakhir<br>Bagus</th>
                                <th rowspan="2" data-field="n_so" data-align="right" class="table-success">SO<br>Bagus</th>
                                <th rowspan="2" data-field="n_selisih" data-align="right" class="table-danger">Selisih<br>Bagus</th>
                            </tr>
                            <tr>
                                <th data-field="n_masuk_pembelian" data-align="right" class="table-warning text-center">Dari<br>Pembelian</th>
                                <th data-field="n_masuk_warping" data-align="right" class="table-warning text-center">Dari<br>Warping<br />(Retur)</th>
                                <th data-field="n_masuk_knitting" data-align="right" class="table-warning text-center">Dari<br>Knitting<br />(Retur)</th>
                                <th data-field="n_masuk_makloon" data-align="right" class="table-warning text-center">Dari<br>Makloon</th>

                                <th data-field="n_keluar_warping" data-align="right" class="table-warning text-center">Ke<br>Warping</th>
                                <th data-field="n_keluar_knitting" data-align="right" class="table-warning text-center">Ke<br>Knitting</th>
                                <th data-field="n_keluar_makloon" data-align="right" class="table-warning text-center">Ke<br>Makloon</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_mutasi_makloon') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="2" class="table-light" data-align="center">No</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_supplier_name">Nama Supplier</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="i_product_base">Kode</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_product_basename">Nama Barang</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" rowspan="2" class="table-light" data-field="e_size_name">Ukuran</th>
                                <th data-align="center" colspan="1" class="table-primary">Saldo Awal</th>
                                <th data-align="center" colspan="1" class="table-success">Masuk</th>
                                <th data-align="center" colspan="2" class="table-danger">Keluar</th>
                                <th data-align="center" colspan="3" class="table-primary">Saldo Akhir</th>
                                <th data-align="center" rowspan="2" class="table-light" data-field="action">Action</th>
                            </tr>
                            <tr>
                                <th data-align="right" class="table-primary" data-field="n_saldo_awal">Sawal<br>(Bagus)</th>
                                <th data-align="right" class="table-success" data-field="n_masuk">Masuk<br>(Bagus)</th>
                                <th data-align="right" class="table-danger" data-field="n_keluar">Keluar<br>(Bagus)</th>
                                <th data-align="right" class="table-danger" data-field="n_retur">Keluar<br>(Retur)</th>
                                <th data-align="right" class="table-primary" data-field="n_saldo_akhir">Sahir<br>(Bagus)</th>
                                <th data-align="right" class="table-primary" data-field="n_so">Stock<br>Opname</th>
                                <th data-align="right" class="table-primary" data-field="n_selisih">Selisih</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_service_level') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="false" data-side-pagination="server" data-pagination="false" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <th data-align="center" class="table-warning" data-field="qty_spb">QTY SPB</th>
                                <th data-align="center" class="table-primary" data-field="hari">WAKTU PEMENUHAN</th>
                                <th data-align="center" class="table-danger" data-field="qty_pending">QTY PENDING</th>
                                <th data-align="center" class="table-success" data-field="qty_sj">QTY SJ</th>
                                <th data-align="center" class="table-primary" data-field="persen">% PEMENUHAN</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_service_level_all') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="false" data-side-pagination="server" data-pagination="false" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <th class="table-light" data-field="customer">PELANGGAN</th>
                                <th data-align="center" class="table-warning" data-field="qty_spb">QTY SPB</th>
                                <th data-align="center" class="table-primary" data-field="hari">WAKTU PEMENUHAN</th>
                                <th data-align="center" class="table-danger" data-field="qty_pending">QTY PENDING</th>
                                <th data-align="center" class="table-success" data-field="qty_sj">QTY SJ</th>
                                <th data-align="center" class="table-primary" data-field="persen">% PEMENUHAN</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_transaction') { ?>
                    <?php if ($i_type == $this->GUDANG_BENANG) {
                        /** layout transaksi gudang benang, as material only  */ ?>
                        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="720" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_transaction_material'); ?>" data-fixed-columns="false" data-fixed-number="1">
                            <thead>
                                <tr>
                                    <th data-field="id" class="table-light" data-align="center">No</th>
                                    <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                    <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                    <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                    <th data-align="left" class="table-light" data-field="i_document_om">No. Dokumen OM</th>
                                    <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                    <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                    <th data-align="left" class="table-light" data-field="d_referensi">Tgl. Referensi</th>
                                    <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                    <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl. SJ Supplier</th>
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
                    <?php } else {
                        /** default layout transaksi material */ ?>
                        <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">MATERIAL</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">PRODUCT</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="720" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_transaction_material'); ?>" data-fixed-columns="false" data-fixed-number="1">
                                    <thead>
                                        <tr>
                                            <th data-field="id" class="table-light" data-align="center">No</th>
                                            <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                            <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                            <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                            <th data-align="left" class="table-light" data-field="i_document_om">No. Dokumen OM</th>
                                            <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                            <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                            <th data-align="left" class="table-light" data-field="d_referensi">Tgl. Referensi</th>
                                            <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                            <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl. SJ Supplier</th>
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
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="720" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_transaction_material?report_type=product'); ?>" data-fixed-columns="false" data-fixed-number="1">
                                    <thead>
                                        <tr>
                                            <th data-field="id" class="table-light" data-align="center">No</th>
                                            <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                            <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                            <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                            <th data-align="left" class="table-light" data-field="i_document_om">No. Dokumen OM</th>
                                            <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                            <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                            <th data-align="left" class="table-light" data-field="d_referensi">Tgl. Referensi</th>
                                            <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                                            <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl. SJ Supplier</th>
                                            <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                            <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                                            <th data-align="left" class="table-light" data-field="i_product_base">Kode</th>
                                            <th data-align="left" class="table-light" data-field="e_product_basename">Nama</th>
                                            <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                            <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                            <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                            <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                            <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    <?php } ?>
                <?php } else if ($laporan == 'exp_spb_vs_sj') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_customer">KDLANG</th>
                                <th class="table-light" data-field="e_customer_name">NAMA PELANGGAN</th>
                                <th class="table-light" data-field="e_jenis">GROUP</th>
                                <th class="table-light" data-field="i_referensi">NO. REFERENSI</th>
                                <th class="table-light" data-field="i_document">NO. SPB</th>
                                <th class="table-light" data-field="d_document">TGL. SPB</th>
                                <th class="table-light" data-field="e_remark">KETERANGAN SPB</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th class="table-light" data-field="e_color_name">WARNA</th>
                                <th class="table-light" data-field="e_nama_kelompok">KATEGORI</th>
                                <th class="table-light" data-field="e_type_name">SUB KATEGORI</th>
                                <th data-align="right" class="table-success" data-field="qty_spb">QTY SPB</th>
                                <th class="table-light" data-field="e_remark_item">KETERANGAN ITEM SPB</th>
                                <th data-align="center" class="table-light" data-field="i_document_sj">NO. SJ</th>
                                <th data-align="center" class="table-light" data-field="d_document_sj">TGL. SJ</th>
                                <th class="table-light" data-field="e_remark_sj">KETERANGAN SJ</th>
                                <th data-align="right" class="table-warning" data-field="qty_sj">QTY SJ</th>
                                <th data-align="center" class="table-light" data-field="umur_spb">UMUR SPB</th>
                                <th data-align="right" class="table-danger" data-field="qty_pending">PENDINGAN</th>
                                <th data-align="center" class="table-light" data-field="i_document_nota">NO. NOTA</th>
                                <th data-align="center" class="table-light" data-field="d_document_nota">TGL. NOTA</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_spb_vs_sj_group') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_customer">KDLANG</th>
                                <th class="table-light" data-field="e_customer_name">NAMA PELANGGAN</th>
                                <th class="table-light" data-field="e_jenis">GROUP</th>
                                <th class="table-light" data-field="i_referensi">NO. REFERENSI</th>
                                <th class="table-light" data-field="i_document">NO. SPB</th>
                                <th class="table-light" data-field="d_document">TGL. SPB</th>
                                <th class="table-light" data-field="e_remark">KETERANGAN SPB</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th class="table-light" data-field="e_nama_kelompok">KATEGORI</th>
                                <th class="table-light" data-field="e_type_name">SUB KATEGORI</th>
                                <th data-align="right" class="table-success" data-field="qty_spb">QTY SPB</th>
                                <th data-align="center" class="table-light" data-field="i_document_sj">NO. SJ</th>
                                <th data-align="center" class="table-light" data-field="d_document_sj">TGL. SJ</th>
                                <th class="table-light" data-field="e_remark_sj">KETERANGAN SJ</th>
                                <th data-align="right" class="table-warning" data-field="qty_sj">QTY SJ</th>
                                <th data-align="center" class="table-light" data-field="umur_spb">UMUR SPB</th>
                                <th data-align="right" class="table-danger" data-field="qty_pending">PENDINGAN</th>
                                <th data-align="center" class="table-light" data-field="i_document_nota">NO. NOTA</th>
                                <th data-align="center" class="table-light" data-field="d_document_nota">TGL. NOTA</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_spb_vs_sj_global') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th class="table-light" data-field="e_color_name">WARNA</th>
                                <th data-align="right" class="table-success" data-field="qty_spb">QTY SPB</th>
                                <th data-align="right" class="table-warning" data-field="qty_sj">QTY SJ</th>
                                <th data-align="right" class="table-danger" data-field="qty_pending">PENDINGAN</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_barcode_btb') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_btb">KODE BTB</th>
                                <th class="table-light" data-field="d_btb">TANGGAL BTB</th>
                                <th class="table-light" data-field="e_supplier_name">SUPPLIER</th>
                                <th class="table-light" data-field="barcode">KODE BARCODE</th>
                                <th class="table-light" data-field="i_material">KODE MATERIAL</th>
                                <th class="table-light" data-field="e_material_name">NAMA MATERIAL</th>
                                <th data-align="right" data-field="satuan_per_barcode">SATUAN PER BARCODE</th>
                                <th data-align="right" class="table-success" data-field="qty_awal">QTY</th>
                                <th data-align="right" class="table-danger" data-field="qty_stb">DIGUNAKAN STB</th>
                                <th data-align="right" class="table-danger" data-field="qty_sj">DIGUNAKAN SJ</th>
                                <th data-align="right" class="table-danger" data-field="qty_makloon">DIGUNAKAN MAKLOON</th>
                                <th data-align="right" class="table-warning" data-field="qty_sisa">SISA</th>
                                <th data-align="right" data-field="satuan_produksi">SATUAN PRODUKSI</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_barcode_btb_detail') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="jenis_dokumen">JENIS DOKUMEN</th>
                                <th class="table-light" data-field="no_dokumen">KODE DOKUMEN</th>
                                <th class="table-light" data-align="left" data-field="tanggal_dokumen">TGL DOKUMEN</th>
                                <th class="table-light" data-field="e_bagian_name">BAGIAN</th>
                                <th class="table-light" data-align="right" data-field="barcode">KODE BARCODE</th>
                                <th class="table-light" data-align="left" data-field="i_material">KODE MATERIAL</th>
                                <th class="table-light" data-align="left" data-field="e_material_name">MATERIAL</th>
                                <th class="table-light" data-align="right" data-field="qty_digunakan">QTY DIGUNAKAN</th>
                                <th class="table-light" data-align="right" data-field="e_satuan_name">SATUAN</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_memo_vs_gudang') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_document">NO DOKUMEN MEMO</th>
                                <th class="table-light" data-field="e_bagian_name">BAGIAN PEMBUAT MEMO</th>
                                <th class="table-light" data-field="d_document">TGL MEMO</th>
                                <th class="table-light" data-field="e_type_name">TUJUAN MEMO</th>
                                <th class="table-light" data-field="i_document_stb">NO DOKUMEN STB GUDANG</th>
                                <th class="table-light" data-field="d_document_stb">TANGGAL STB</th>
                                <th class="table-light" data-field="i_product_wip">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_wipname">NAMA BARANG</th>
                                <th class="table-light" data-field="i_material">KODE AKSESORIS</th>
                                <th class="table-light" data-field="e_material_name">NAMA AKSESORIS</th>
                                <th class="table-light" data-field="e_satuan_name">SATUAN</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">QTY MEMO</th>
                                <th data-align="right" class="table-light" data-field="n_quantity_stb">QTY STB</th>
                                <th data-align="right" class="table-light" data-field="n_kekurangan">KEKURANGAN</th>
                                <th class="table-light" data-field="e_remark">KETERANGAN</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_bapb_sjp') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="e_bagian_name">BAGIAN PEMBUAT</th>
                                <th class="table-light" data-field="e_area">AREA</th>
                                <th class="table-light" data-field="i_document">NO BAPB SJP</th>
                                <th class="table-light" data-field="d_document">TGL BAPB SJP</th>
                                <th class="table-light" data-field="v_total">NILAI</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_stock_nasional') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="kategori_penjualan">KATEGORI PENJUALAN</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th class="table-light" data-field="e_color_name">WARNA</th>
                                <th class="table-light" data-field="e_nama_kelompok">KATEGORI BARANG</th>
                                <th class="table-light" data-field="e_type_name">SUBKATEGORI BARANG</th>
                                <th class="table-light" data-field="e_style_name">SERIES</th>
                                <th data-align="left" class="table-light" data-field="n_saldo_akhir">STOCK</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_bbm') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="e_bagian">BAGIAN</th>
                                <th class="table-light" data-field="i_document">NO. BBM</th>
                                <th class="table-light" data-field="d_document">TGL. BBM</th>
                                <th class="table-light" data-field="e_area">AREA</th>
                                <th class="table-light" data-field="i_customer">KODELANG</th>
                                <th class="table-light" data-field="e_customer_name">CUSTOMER</th>
                                <th class="table-light" data-field="i_document_ref">NO. TTB</th>
                                <th class="table-light" data-field="d_document_ref">TGL. TTB</th>
                                <th class="table-light" data-field="e_sales">SALESMAN</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product">NAMA BARANG</th>
                                <th class="table-light" data-field="n_quantity">QTY</th>
                                <th class="table-light" data-field="e_remark">KETERANGAN</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_surat_jalan') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="e_bagian">BAGIAN</th>
                                <th class="table-light" data-field="i_document">NO DOK</th>
                                <th class="table-light" data-field="d_document">TGL DOK</th>
                                <th class="table-light" data-field="i_customer">KODE LANG</th>
                                <th class="table-light" data-field="e_customer_name">CUSTOMER</th>
                                <th class="table-light" data-field="e_area">AREA</th>
                                <th class="table-light" data-field="e_city_name">KOTA</th>
                                <th class="table-light" data-field="e_pemenuhan">PEMENUHAN</th>
                                <th class="table-light" data-field="e_lokasi_name">GUDANG</th>
                                <th class="table-light" data-field="i_document_spb">NO PESANAN</th>
                                <th class="table-light" data-field="d_document_spb">TGL PESANAN</th>
                                <th class="table-light" data-field="d_receive">TGL TERIMA</th>
                                <th class="table-light" data-field="d_receive_to_sj">TGL TERIMA > TGL DOK</th>
                                <th class="table-light" data-field="i_document_dkb">NO DKB</th>
                                <th class="table-light" data-field="d_document_dkb">TGL DKB</th>
                                <th class="table-light" data-field="ekspedisi">EKSPEDISI</th>
                                <th class="table-light" data-field="action">AKSI</th>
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
                <?php } else if ($laporan == 'exp_konsinyasi') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th rowspan="2" data-field="id" class="table-light" data-align="center">NO</th>
                                <th rowspan="2" class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th rowspan="2" class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th rowspan="2" data-align="center" class="table-light" data-field="n_saldo_awal">SALDO AWAL</th>
                                <th colspan="2" data-field="id" class="table-light" data-align="center">MASUK</th>
                                <th colspan="2" data-field="id" class="table-light" data-align="center">KELUAR</th>
                                <th rowspan="2" data-align="center" class="table-light" data-field="n_sahir">SALDO AKHIR</th>
                                <th rowspan="2" data-align="center" class="table-light" data-field="git_in">GIT MASUK</th>
                                <th rowspan="2" data-align="center" class="table-light" data-field="git_out">GIT KELUAR</th>
                            </tr>
                            <tr>
                                <th class="table-light" data-align="center" data-field="sjp_receive">SJP<br>RECEIVE</th>
                                <th class="table-light" data-align="center" data-field="sjrpb_receive">SJRPB<br>RECEIVE</th>
                                <th class="table-light" data-align="center" data-field="sjpb">SJPB</th>
                                <th class="table-light" data-align="center" data-field="sjp_retur">SJP<br>RETUR</th>
                            </tr>
                        </thead>
                    </table>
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
                    <button type="button" id="download" class="btn btn-success"><i class="fa fa-download me-2"></i>Download</button>
                    <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa fa-times me-2"></i>Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModalTransaksi" tabindex="-1" aria-labelledby="exampleModalTransaksiLabel" aria-hidden="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h4 class="modal-title text-center" id="exampleModalTransaksiLabel">Detail Transaksi</h4>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa fa-times me-2"></i>Close</button>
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
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_gudang_material.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_gudang_jadi.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_gudang_material_external.js'; ?>"></script>

    <script>
        var base_url = '<?= base_url(); ?>';

        function queryParams(params) {
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.i_bagian = '<?= $i_bagian; ?>';
            params.i_supplier = '<?= $i_supplier; ?>';
            params.i_type = '<?= $i_type; ?>';
            params.laporan = '<?= $laporan; ?>';
            params.check = '<?= $check; ?>';
            params.i_supplier_group = '<?= $i_supplier_group ?>';
            return params
        }

        function show(page, div) {
            return $.ajax({
                url: base_url + page,
                beforeSend: function() {
                    showLoadingScreen('#exampleModalTransaksi .modal-content');
                },
                /* complete: function () {
                }, */
                success: function(response) {
                    removeLoadingScreen('#exampleModalTransaksi .modal-content');
                    var html = $("<div>").html(response);
                    html.find("script")?.remove();
                    $(div).html(html);
                    $(".dl-trigger").click();
                    setButton();
                    $(`.panel-heading`).remove();
                    $(`.btn.btn-inverse.btn-sm`).remove();
                },
                dataType: "html",
            });
        }

        function setButton() {
            let interval = setInterval(() => {
                let button = $("#submit").has("i.fa-search, span");
                button.on("click", function(e) {
                    removeLocalStorage();
                });
                if (button.length == 0) clearInterval(interval);
            }, 5000);
        }

        function removeLocalStorage() {
            let path = window.location.pathname.split("/")[1];
            localStorage.removeItem(`DataTables_tabledata_/${path}/main`);
        }

        function showLoadingScreen(selector, fs = 'fs-3') {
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

        function removeLoadingScreen(selector) {
            //include block.js for using this
            $(selector).unblock();
        }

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

        function formatRoundOrInt(number, digit = 4) {
            if (isNaN(number) || number === null) return number;

            number = parseFloat(number);

            // Jika memiliki decimal
            if (Math.floor(number) !== number) {

                // pecah integer dan decimal dari hasil toFixed
                let [intPart, decPart] = number.toFixed(digit).split(".");

                // hapus trailing zero decimal
                decPart = decPart.replace(/0+$/, "");

                // format integer (ribuan) → TIDAK menyentuh decimal
                intPart = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                return `${intPart}.${decPart}`;
            }

            // Jika integer → format ribuan saja
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        const show_detail_external = function(params) {
            $('#exampleModal .modal-body').html('');
            $(`#exampleModalLabel`).text(``);
            console.log(params);
            const {
                id_product_material_panel,
                d_from,
                d_to,
                i_bagian,
                i_supplier,
                i_type,
                report_type,
                laporan,
                check
            } = params;
            $.ajax({
                type: "post",
                data: {
                    id_product_material_panel,
                    d_from,
                    d_to,
                    i_bagian,
                    i_supplier,
                    i_type,
                    report_type,
                    laporan,
                    check
                },
                /* beforeSend: function() {
                    // showLoadingScreen('#exampleModal .modal-content');
                }, */
                url: '<?= base_url($folder . '/cform/kartu_stock_external'); ?>',
                dataType: "json",
                success: function(data) {
                    // removeLoadingScreen('#exampleModal .modal-content');
                    switch (true) {
                        case ['01', '02', '03', '27'].includes(i_type): {
                            _gudang_material_external(data);
                            break;
                        }

                        default:
                            break;
                    }
                },
                error: function() {
                    // removeLoadingScreen('#exampleModal .modal-content');
                    console.log('Error :)');
                }
            });

            // Show the modal
            $('#exampleModal').modal('show');

            $(`#download`).on('click', function() {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '<?= base_url($folder . '/cform/export_kartu_stock'); ?>',
                    data: {
                        id_product_material_panel,
                        d_from,
                        d_to,
                        i_bagian,
                        i_supplier,
                        i_type,
                        report_type,
                        laporan,
                        check
                    },
                    /* beforeSend: function() {
                        // showLoadingScreen('#download', 'fs-6');
                    }, */
                    success: function(data) {
                        // removeLoadingScreen('#download');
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
                        // removeLoadingScreen('#download');
                        alert('Gagal :(\nGagal Export Laporan');
                        /* $(selectorLoading).unblock(); */
                    },
                    complete: function(data) {
                        // removeLoadingScreen('#download');
                        /* $(selectorLoading).unblock(); */
                    }
                });
            })
        }

        const _show_detail = function(params) {
            $('#exampleModal .modal-body').html('');
            $(`#exampleModalLabel`).text(``);
            const {
                id_product_material_panel,
                d_from,
                d_to,
                i_bagian,
                i_status
            } = params;
            $.ajax({
                type: "post",
                data: {
                    id_product_material_panel,
                    d_from,
                    d_to,
                    i_bagian,
                    i_status
                },
                beforeSend: function() {
                    showLoadingScreen('#exampleModal .modal-content');
                },
                url: '<?= base_url($folder . '/cform/kartu_stock'); ?>',
                dataType: "json",
                success: function(data) {
                    removeLoadingScreen('#exampleModal .modal-content');
                    _gudang_material(data);
                },
                error: function() {
                    removeLoadingScreen('#exampleModal .modal-content');
                    console.log('Error :)');
                }
            });
            $(`#download`).on('click', function() {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '<?= base_url($folder . '/cform/export_kartu_stock'); ?>',
                    data: {
                        id_product_material_panel,
                        d_from,
                        d_to,
                        i_bagian,
                        i_status
                    },
                    beforeSend: function() {
                        showLoadingScreen('#download', 'fs-6');
                    },
                    success: function(data) {
                        removeLoadingScreen('#download');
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
                        removeLoadingScreen('#download');
                        alert('Gagal :(\nGagal Export Laporan');
                        /* $(selectorLoading).unblock(); */
                    },
                    complete: function(data) {
                        removeLoadingScreen('#download');
                        /* $(selectorLoading).unblock(); */
                    }
                });
            })

            // Show the modal
            $('#exampleModal').modal('show');
        }

        const _show_detail_transaksi = async function(url, params) {
            $('#exampleModalTransaksi .modal-body').html('');
            $('#exampleModalTransaksi').modal('show');
            await show(url, '#exampleModalTransaksi .modal-body');
            showHighlight(params);
        }

        function showHighlight(params) {
            let splitted = params.split(',');
            let kode = splitted[0];
            let warna = splitted[1];
            $(`#exampleModalTransaksi table tbody tr`).each((indx, el) => {
                const $tr = $(el);

                // Ambil teks dari semua td
                const cells = $tr.find('td').map((j, td) => $(td).text().trim()).get();

                const matchKode = cells.some(t => t.includes(kode));
                const matchWarna = cells.some(t => t.toLowerCase().includes(warna.toLowerCase()));

                if (matchKode && matchWarna) {
                    $tr.addClass('highlight'); // highlight warna
                }
            })
        }

        function initDatatable() {
            $("#tabledatakartustock").DataTable({
                paging: true,
                pagingType: "full_numbers",
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                order: [
                    [1, 'asc']
                ],
                columnDefs: [{
                    orderable: false,
                    targets: 0
                }, ],
                initComplete: function() {
                    // $('.dt-buttons > button').removeClass('btn-secondary').addClass('btn-primary');
                    $(".dt-buttons > a.buttons-page-length")
                        .removeClass("btn-success")
                        .addClass("btn-info");
                    const customTooltipElement = document.querySelectorAll(
                        "[data-popup=tooltip-custom]"
                    );
                    if (customTooltipElement) {
                        customTooltipElement.forEach((e) => {
                            new bootstrap.Tooltip(e, {
                                customClass: "tooltip-custom",
                                // template: '<div class="tooltip" role="tooltip"><div class="tooltip-arrow border-teal"></div><div class="tooltip-inner bg-teal text-white"></div></div>'
                            });
                        });
                    }
                },
                language: {
                    decimal: "",
                    emptyTable: "Tidak ada data yang tersedia pada tabel ini",
                    info: "Menampilkan _START_ Sampai _END_ Dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 Sampai 0 Dari 0 Data",
                    infoFiltered: "(disaring dari _MAX_ data keseluruhan)",
                    infoPostFix: "",
                    thousands: ".",
                    lengthMenu: "<span>Tampilkan</span> _MENU_ Data",
                    loadingRecords: "Sedang memproses...",
                    processing: "Sedang memproses...",
                    search: "Cari:",
                    searchPlaceholder: "Cari Data",
                    zeroRecords: "Tidak ditemukan data yang sesuai",
                    paginate: {
                        next: "Selanjutnya",
                        previous: "Sebelumnya",
                    },
                },
            });
            $("#tabledatakartustock").DataTable().on("draw.dt", function() {
                resetNumberTable("#tabledatakartustock");
            });
            resetNumberTable("#tabledatakartustock");
        }

        function resetNumberTable(selectorName) {
            let i = 1;
            $(selectorName).DataTable().column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell) {
                cell.innerHTML = i++;
            });
        }
    </script>
</body>

</html>