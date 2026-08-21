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

        .table-wrapper {
            max-height: 420px;
            overflow: auto;
        }

        .table-fixed {
            table-layout: fixed;
            width: 100%;
        }

        .table-fixed th,
        .table-fixed td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: middle;
        }

        .table-fixed thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #2f3e47;
            color: #fff;
        }

        .table-fixed tfoot th {
            position: sticky;
            bottom: 0;
            z-index: 9;
            background: #f8f9fa;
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

        .bg-grad-masuk-gradeb {
            background-image: linear-gradient(to bottom, #d1e7dd 40%, #fff3cd 100%)
        }

        .bg-grad-keluar-bagus {
            background-image: linear-gradient(to bottom, #f8d7da 40%, #cfe2ff 100%)
        }

        .bg-grad-keluar-gradeb {
            background-image: linear-gradient(to bottom, #f8d7da 40%, #fff3cd 100%)
        }

        .bg-grad-masuk-bagus,
        .bg-grad-masuk-gradeb,
        .bg-grad-keluar-bagus,
        .bg-grad-keluar-gradeb {
            transition: 0.5s;
            background-size: 200% auto;
            color: black;
            text-align: right;
            box-shadow: 0 0 20px #eee;
        }

        .bg-grad-masuk-bagus:hover,
        .bg-grad-masuk-gradeb:hover,
        .bg-grad-keluar-bagus:hover,
        .bg-grad-keluar-gradeb:hover {
            background-position: bottom center;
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
                // var_dump($f_pusat); die;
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
                                <th class="table-light" rowspan="2" data-field="e_bagian_name">Bagian</th>
                                <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Sawal<br>Bagus</th>
                                <th rowspan="2" data-field="n_saldo_awal_gradeb" data-align="right" class="table-warning">Sawal<br>Grade B</th>
                                <?php if ($f_pusat == 't' || $f_pusat == 'f') {
                                    $colspan_in = 7;
                                    $colspan_out = 6;
                                } else {
                                    $colspan_in = 8;
                                    $colspan_out = 7;
                                } ?>
                                <th data-align="center" colspan="<?= $colspan_in ?>" class="table-success">Masuk Dari</th>
                                <th data-align="center" colspan="<?= $colspan_out ?>" class="table-danger">Keluar Ke</th>
                                <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                <th rowspan="2" data-field="n_git_penjualan" data-align="center" class="table-info">GIT<br>Penjualan</th>
                                <?php if ($f_pusat == 't') { ?>
                                    <th rowspan="2" data-field="n_git_internal_pusat" data-align="center" class="table-info">GIT<br>Internal</th>
                                <?php } else if ($f_pusat == 'f') { ?>
                                    <th rowspan="2" data-field="n_git_internal_cabang" data-align="center" class="table-info">GIT<br>Internal</th>
                                <?php } else { ?>
                                    <th rowspan="2" data-field="n_git_internal_pusat" data-align="center" class="table-info">GIT<br>Internal Pusat</th>
                                    <th rowspan="2" data-field="n_git_internal_cabang" data-align="center" class="table-info">GIT<br>Internal Cabang</th>
                                <?php } ?>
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
                                <?php if ($f_pusat == 't') { ?>
                                    <th data-field="n_masuk_retur_pusat" data-align="right" class="table-primary">Retur<br>(Bagus)</th>
                                <?php } else if ($f_pusat == 'f') { ?>
                                    <th data-field="n_masuk_sjp_cabang" data-align="right" class="table-primary">SJP<br>(Bagus)</th>
                                <?php } else { ?>
                                    <th data-field="n_masuk_retur_pusat" data-align="right" class="table-primary">Retur<br>(Bagus)</th>
                                    <th data-field="n_masuk_sjp_cabang" data-align="right" class="table-primary">SJP<br>(Bagus)</th>
                                <?php } ?>
                                <th data-field="n_masuk_konversi" data-align="right" class="table-primary">Konversi<br>Stock</th>
                                <th data-field="n_keluar_bagus" data-align="right" class="table-primary">Pelanggan<br>(Bagus)</th>
                                <th data-field="n_keluar_gradeb" data-align="right" class="table-warning">Pelanggan<br>(Grade B)</th>
                                <th data-field="n_keluar_retur_bagus" data-align="right" class="table-primary">Packing<br>(Retur Bagus)</th>
                                <th data-field="n_keluar_endorse" data-align="right" class="table-primary">Endorse<br>(Bagus)</th>
                                <?php if ($f_pusat == 't') { ?>
                                    <th data-field="n_keluar_sjp_pusat" data-align="right" class="table-primary">SJP<br>(Bagus)</th>
                                <?php } else if ($f_pusat == 'f') { ?>
                                    <th data-field="n_keluar_retur_cabang" data-align="right" class="table-primary">Retur<br>(Bagus)</th>
                                <?php } else { ?>
                                    <th data-field="n_keluar_sjp_pusat" data-align="right" class="table-primary">SJP<br>(Bagus)</th>
                                    <th data-field="n_keluar_retur_cabang" data-align="right" class="table-primary">Retur<br>(Bagus)</th>
                                <?php } ?>
                                <th data-field="n_keluar_konversi" data-align="right" class="table-primary">Konversi<br>Stock</th>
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
                                <th data-align="center" colspan="5" class="table-success text-center">Masuk</th>
                                <th rowspan="2" data-field="n_total_masuk" data-align="center" class="table-success">Total<br />Masuk</th>
                                <th data-align="center" colspan="7" class="table-danger">Keluar</th>
                                <th rowspan="2" data-field="n_total_keluar" data-align="center" class="table-danger">Total<br />Keluar</th>
                                <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Sakhir<br>Bagus</th>
                                <th rowspan="2" data-field="n_so" data-align="right" class="table-success">SO<br>Bagus</th>
                                <th rowspan="2" data-field="n_selisih" data-align="right" class="table-danger">Selisih<br>Bagus</th>
                            </tr>
                            <tr>
                                <th data-field="n_masuk_supplier" data-align="right" class="table-warning text-center">Dari<br>Supplier</th>
                                <th data-field="n_masuk_makloon" data-align="right" class="table-warning text-center">Dari<br>Makloon</th>
                                <th data-field="n_masuk_proses" data-align="right" class="table-warning text-center">Dari<br>Proses</th>
                                <th data-field="n_masuk_gudang_lain" data-align="right" class="table-warning text-center">Dari<br>Gudang<br />Lain</th>
                                <th data-field="n_masuk_gudang_jadi" data-align="right" class="table-warning text-center">Dari<br>Gudang<br />Jadi</th>

                                <th data-field="n_keluar_supplier" data-align="right" class="table-warning text-center">Ke<br>Supplier</th>
                                <th data-field="n_keluar_makloon" data-align="right" class="table-warning text-center">Ke<br>Makloon</th>
                                <th data-field="n_keluar_proses_internal" data-align="right" class="table-warning text-center">Ke<br>Proses<br />Internal</th>
                                <th data-field="n_keluar_proses_STB_material" data-align="right" class="table-warning text-center">Ke<br>Proses<br />STB Material</th>
                                <th data-field="n_keluar_cutting" data-align="right" class="table-warning text-center">Ke<br>Cutting</th>
                                <th data-field="n_keluar_gudang_jadi" data-align="right" class="table-warning text-center">Ke<br>Gudang<br />Jadi</th>
                                <th data-field="n_keluar_pelanggan" data-align="right" class="table-warning text-center">Ke<br>Pelanggan</th>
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
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="720" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data_transaction'); ?>" data-fixed-columns="false" data-fixed-number="1">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">No</th>
                                <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                                <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                                <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="i_document_om">No. Dokumen OM</th>
                                <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                                <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                                <th data-align="left" class="table-light" data-field="e_remark">Keterangan</th>
                                <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                                <th data-align="left" class="table-light" data-field="i_product_base">Kode Barang</th>
                                <th data-align="left" class="table-light" data-field="e_product_basename">Nama Barang</th>
                                <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                                <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                                <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                                <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_sjp') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_area">KODE AREA</th>
                                <th class="table-light" data-field="e_area">NAMA AREA</th>
                                <th class="table-light" data-field="no_spmb">NO. SPMB</th>
                                <th class="table-light" data-field="tgl_spmb">TGL. SPMB</th>
                                <th class="table-light" data-field="no_sjp">NO. SJP</th>
                                <th class="table-light" data-field="tgl_sjp">TGL. SJP</th>
                                <th class="table-light" data-field="d_approve">TGL. APPROVE</th>
                                <th class="table-light" data-field="tgl_terima">TGL. TERIMA</th>
                                <th class="table-light" data-field="kode">KODE BARANG</th>
                                <th class="table-light" data-field="nama">NAMA BARANG</th>
                                <th class="table-light" data-field="warna">WARNA</th>
                                <th class="table-light" data-field="e_remark">KETERANGAN</th>
                                <th data-align="right" class="table-danger" data-field="qty_spmb">QTY SPMB</th>
                                <th data-align="right" class="table-warning" data-field="qty_kirim">QTY SJP</th>
                                <th data-align="right" class="table-success" data-field="qty_terima">QTY TERIMA</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_spmb') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_area">KODE AREA</th>
                                <th class="table-light" data-field="e_area">NAMA AREA</th>
                                <th class="table-light" data-field="i_document">NO. SPMB</th>
                                <th class="table-light" data-field="d_document">TGL. SPMB</th>
                                <th class="table-light" data-field="d_approve">TGL. APPROVE</th>
                                <th class="table-light" data-field="e_remark">KETERANGAN</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th class="table-light" data-field="e_color_name">WARNA</th>
                                <th data-align="right" class="table-success" data-field="n_quantity">QTY PESAN</th>
                            </tr>
                        </thead>
                    </table>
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
                <?php } else if ($laporan == 'exp_spmb_not_realisasi') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="e_area_name">KODE AREA - PROVINSI</th>
                                <th class="table-light" data-field="i_document">NO SPMB</th>
                                <th class="table-light" data-field="d_document">TGL SPMB</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th class="table-light" data-field="e_color_name">WARNA BARANG</th>
                                <th class="table-light" data-field="e_status_produksi">STATUS BARANG</th>
                                <th class="table-light" data-field="e_nama_kelompok">KATEGORI BARANG</th>
                                <th class="table-light" data-field="e_type_name">SUB KATEGORI BARANG</th>
                                <th data-align="right" class="table-light" data-field="n_order">JML PESAN</th>
                                <th data-align="right" class="table-light" data-field="n_acc">JML ACC</th>
                                <th data-align="right" class="table-light" data-field="n_deliver">JML KIRIM</th>
                                <th data-align="right" class="table-light" data-field="n_stock">JML STOK</th>
                                <th class="table-light" data-field="e_remark">KETERANGAN</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_so') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_document">NO DOKUMEN</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th class="table-light" data-field="e_color_name">WARNA BARANG</th>
                                <th class="table-light" data-field="e_size_name">SIZE</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">JUMLAH BAGUS</th>
                                <th data-align="right" class="table-light" data-field="n_quantity_gradeb">JUMLAH GRADE B</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_realisasiitem') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_document">NO DOKUMEN SPB</th>
                                <th class="table-light" data-field="i_document_sj">NO DOKUMEN SJ</th>
                                <th class="table-light" data-field="e_customer_name">NAMA PELANGGAN</th>
                                <th class="table-light" data-field="e_area">AREA</th>
                                <th class="table-light" data-field="e_sales">SALES</th>
                                <th class="table-light" data-field="e_pemenuhan">PEMENUHAN</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th data-align="right" class="table-light" data-field="n_quantity">QTY</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_stock_oh_nasional') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="kategori_penjualan">KATEGORI PENJUALAN</th>
                                <th class="table-light" data-field="e_bagian_name">GUDANG BAGIAN</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th class="table-light" data-field="e_color_name">WARNA</th>
                                <th data-align="left" class="table-light" data-field="grade">GRADE</th>
                                <th data-align="left" class="table-light" data-field="n_saldo_akhir">JUMLAH</th>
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
                                <th class="table-light" data-field="e_customer_name">NAMA LANG</th>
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
                <?php } else if ($laporan == 'exp_spmb_acc') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="620" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" class="table-light" data-align="center">NO</th>
                                <th class="table-light" data-field="i_area">KODE AREA</th>
                                <th class="table-light" data-field="e_area">NAMA AREA</th>
                                <th class="table-light" data-field="i_document">NO. SPMB</th>
                                <th class="table-light" data-field="d_document">TGL. SPMB</th>
                                <th class="table-light" data-field="e_remark">KETERANGAN</th>
                                <th class="table-light" data-field="i_product_base">KODE BARANG</th>
                                <th class="table-light" data-field="e_product_basename">NAMA BARANG</th>
                                <th class="table-light" data-field="e_color_name">WARNA BARANG</th>
                                <th class="table-light" data-field="e_size_name">UKURAN BARANG</th>
                                <th data-align="right" class="table-danger" data-field="n_order">QTY PESAN</th>
                                <th data-align="right" class="table-warning" data-field="n_acc">QTY ACC</th>
                                <th data-align="right" class="table-success" data-field="n_deliver">QTY REALISASI</th>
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

    <div class="modal fade" id="exp_gudang_modal" tabindex="-1" aria-labelledby="exp_gudang_modal_label" aria-hidden="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h4 class="modal-title text-start" id="exp_gudang_modal_label">Surat Jalan</h4>
                </div>
                <div class="modal-body">
                </div>
                <div class="modal-footer">
                    <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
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
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_gudang_jadi.js'; ?>"></script>

    <script>
        var base_url = '<?= base_url(); ?>';

        function queryParams(params) {
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.i_bagian = '<?= $i_bagian; ?>';
            params.laporan = '<?= $laporan; ?>';
            params.check = '<?= $check; ?>';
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

        const show_detail = function(stringParams) {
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
                    removeLoadingScreen(selectorLoading);
                    const data = response?.data;
                    // if (data.length > 0) {
                    let tr = '';
                    let no = 0;
                    let totalQty = 0;

                    let eCustomerName = '';
                    let iDocument = '';

                    for (let i = 0; i < data?.length; i++) {
                        no++;
                        let city = (data[i]['e_city_name'] == 'null') ? '' : data[i]['e_city_name'];
                        tr += `<tr><td>${no}</td>
                                <td class="text-left">${data[i]['i_document']}</td>
                                <td class="text-left">${data[i]['i_customer']}</td>
                                <td class="text-left">${data[i]['e_customer_name']}</td>
                                <td class="text-left">${data[i]['i_area']} - ${data[i]['e_area']}</td>
                                <td class="text-left">${city}</td>
                                <td class="text-left">${data[i]['i_product_base']}</td>
                                <td class="text-left">${data[i]['e_product_basename']} - ${data[i]['e_size_name']}</td>
                                <td class="text-left">${data[i]['e_color_name']}</td>
                                <td class="text-end">${data[i]['n_quantity']}</td>
                                </tr>`;

                        totalQty += parseFloat(data[i]['n_quantity']) || 0;

                        if (eCustomerName == '') {
                            eCustomerName = data[i]['e_customer_name'];
                        }

                        if (iDocument == '') {
                            iDocument = data[i]['i_document'];
                        }
                    }

                    // header 
                    let header1 = `Surat Jalan - ${eCustomerName}`;
                    let header2 = `No. Dokumen: ${iDocument}`;

                    $('#exp_gudang_modal_label').html(`${header1}<br/>${header2}`);
                    $('#exp_gudang_modal .modal-body').html(
                        `<div class="table-wrapper">
                            <table class="table table-bordered table-fixed">
                                <thead>
                                    <tr>
                                        <th style="width:50px">NO</th>
                                        <th style="width:120px">NO SJ</th>
                                        <th style="width:80px">KD LANG</th>
                                        <th style="width:160px">CUSTOMER</th>
                                        <th style="width:120px">AREA</th>
                                        <th style="width:120px">KOTA</th>
                                        <th style="width:100px">KODE BRG</th>
                                        <th style="width:260px">NAMA BARANG</th>
                                        <th style="width:220px">MOTIF/WARNA</th>
                                        <th style="width:80px">QTY</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${tr}
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="9" class="text-end">Total</th>
                                        <th class="text-end">${totalQty}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
`
                    );

                    // create new params 
                    params.export = 1;
                    const newStringParams = encodeURIComponent(JSON.stringify(params));

                    // append button export
                    let buttonExport = `<button type="button" id="btn-export-excel" data-params="${newStringParams}" class="btn btn-success" data-bs-dismiss="modal">Export</button>`;
                    $('#exp_gudang_modal .modal-footer').append(buttonExport);

                    $('#exp_gudang_modal').on('hide.bs.modal', function() {
                        $('#btn-export-excel').remove();
                    });
                    // Show the modal
                    $('#exp_gudang_modal').modal('show');
                    // }
                },
                error: function() {
                    removeLoadingScreen(selectorLoading);
                    console.log('Error :)');
                },
                complete: function(data) {
                    removeLoadingScreen(selectorLoading);
                }
            });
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
                    _gudang_jadi(data);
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
    </script>
</body>

</html>