<!DOCTYPE html>
<html lang="en">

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

    <link href="<?= base_url(); ?>assets/plugins/bower_components/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url(); ?>assets/css/fixedColumns.dataTables.min.css" rel="stylesheet">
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

        .bg-grad-masuk-repair {
            background-image: linear-gradient(to bottom, #d1e7dd 40%, #fff3cd 100%)
        }

        .bg-grad-keluar-bagus {
            background-image: linear-gradient(to bottom, #f8d7da 40%, #cfe2ff 100%)
        }

        .bg-grad-keluar-repair {
            background-image: linear-gradient(to bottom, #f8d7da 40%, #fff3cd 100%)
        }

        .bg-grad-masuk-bagus,
        .bg-grad-masuk-repair,
        .bg-grad-keluar-bagus,
        .bg-grad-keluar-repair {
            transition: 0.5s;
            background-size: 200% auto;
            color: black;
            text-align: right;
            box-shadow: 0 0 20px #eee;
        }

        .bg-grad-masuk-bagus:hover,
        .bg-grad-masuk-repair:hover,
        .bg-grad-keluar-bagus:hover,
        .bg-grad-keluar-repair:hover {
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
    </style>
</head>
<?php //echo'<pre>'; var_dump($list_bagian_knitting); echo'</pre>'; die();
?>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?></h3>
                <h4><?= 'Periode :' . format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to) ?></h4>
            </div>
            <div class="card-body">
                <?php
                if ($laporan == 'exp_mutasi') { ?>
                    <!-- layout menurut bagian -->
                    <!-- PENGESETAN -->
                    <?php if (in_array($i_bagian, $list_bagian_unit_pengesetan)) { ?>
                        <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">PANEL</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">PRODUCT</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                    <thead>
                                        <tr>
                                            <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                            <th class="table-light" rowspan="2" data-field="i_product_wip">Kode</th>
                                            <th class="table-light" rowspan="2" data-field="e_product_basename">Nama Barang</th>
                                            <th class="table-light" rowspan="2" data-field="e_color_name">Warna</th>
                                            <th class="table-light" rowspan="2" data-field="e_size_name">Size</th>
                                            <th class="table-light" rowspan="2" data-field="e_class_name">Kategori Penjualan</th>
                                            <th class="table-light" rowspan="2" data-field="i_panel">Kode Panel</th>
                                            <th class="table-light" rowspan="2" data-field="bagian">Bagian</th>
                                            <th class="table-light" rowspan="2" data-field="e_marker_name">Marker</th>
                                            <th class="table-light" rowspan="2" data-field="e_material_name">Jenis Kain</th>
                                            <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Sawal<br>Bagus</th>
                                            <th data-align="center" colspan="5" class="table-success">Masuk Dari</th>
                                            <th data-align="center" colspan="4" class="table-danger">Keluar Ke</th>
                                            <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                            <th rowspan="2" data-field="n_git" data-align="right" class="table-info">GIT</th>
                                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-success">Sakhir<br>Bagus</th>
                                            <th rowspan="2" data-field="n_so" data-align="right" class="table-primary">SO</th>
                                            <th rowspan="2" data-field="n_selisih" data-align="right" class="table-warning">Selisih</th>
                                        </tr>
                                        <tr>
                                            <th data-field="n_masuk_cutting_bagus" data-align="center" class="table-success">Dari Cutting</th>
                                            <th data-field="n_masuk_cutting_repair" data-align="center" class="table-success">Dari Cutting<br />Pihak<br />Pengesetan</th>
                                            <th data-field="n_masuk_retur_pengadaan" data-align="center" class="table-success">Dari <br />Pengadaan</th>
                                            <th data-field="n_masuk_makloon" data-align="center" class="table-success">Dari<br />Makloon</th>
                                            <th data-field="n_masuk_konversi" data-align="center" class="table-success">Konversi<br/>Stok</th>
                                            <th data-field="n_keluar_cutting_baru" data-align="center" class="table-danger">Ke<br />Pengadaan<br />Set (Baru)</th>
                                            <th data-field="n_keluar_cutting_ganti" data-align="center" class="table-danger">Ke<br />Pengadaan<br>Set (Pengganti)</th>
                                            <th data-field="n_keluar_makloon" data-align="center" class="table-danger">ke<br />Makloon</th>
                                            <th data-field="n_keluar_konversi" data-align="center" class="table-danger">Konversi<br/>Stok</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data?report_type=product'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                    <thead>
                                        <tr>
                                            <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                            <th class="table-light" rowspan="2" data-field="i_product_wip">Kode</th>
                                            <th class="table-light" rowspan="2" data-field="e_product_basename">Nama Barang</th>
                                            <th class="table-light" rowspan="2" data-field="e_color_name">Warna</th>
                                            <th class="table-light" rowspan="2" data-field="e_size_name">Size</th>
                                            <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Sawal<br>Bagus</th>
                                            <th data-align="center" colspan="4" class="table-success">Masuk Dari</th>
                                            <th data-align="center" colspan="3" class="table-danger">Keluar Ke</th>
                                            <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                            <th rowspan="2" data-field="n_git" data-align="right" class="table-info">GIT</th>
                                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-success">Sakhir<br>Bagus</th>
                                            <th rowspan="2" data-field="n_so" data-align="right" class="table-primary">SO</th>
                                            <th rowspan="2" data-field="n_selisih" data-align="right" class="table-warning">Selisih</th>
                                        </tr>
                                        <tr>
                                            <th data-field="n_masuk_cutting_bagus" data-align="center" class="table-success">Dari Cutting</th>
                                            <th data-field="n_masuk_cutting_repair" data-align="center" class="table-success">Dari Cutting<br />Pihak<br />Pengesetan</th>
                                            <th data-field="n_masuk_retur_pengadaan" data-align="center" class="table-success">Dari <br />Pengadaan</th>
                                            <th data-field="n_masuk_makloon" data-align="center" class="table-success">Dari Makloon</th>
                                            <th data-field="n_keluar_cutting_baru" data-align="center" class="table-danger">Ke<br />Pengadaan<br />Set (Baru)</th>
                                            <th data-field="n_keluar_cutting_ganti" data-align="center" class="table-danger">Ke<br />Pengadaan<br>Set (Pengganti)</th>
                                            <th data-field="n_keluar_makloon" data-align="center" class="table-danger">ke<br />Makloon</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <!-- PENGADAAN -->
                    <?php } else if (in_array($i_bagian, $list_bagian_unit_pengadaan)) { ?>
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
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                    <thead>
                                        <tr>
                                            <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                            <th class="table-light" rowspan="2" data-field="i_product_wip">Kode</th>
                                            <th class="table-light" rowspan="2" data-field="e_product_wipname">Nama Barang</th>
                                            <th class="table-light" rowspan="2" data-field="e_color_name">Warna</th>
                                            <th class="table-light" rowspan="2" data-field="e_size_name">Size</th>
                                            <th class="table-light" rowspan="2" data-field="e_class_name">Kategori Penjualan</th>
                                            <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Sawal<br>Bagus</th>
                                            <th data-align="center" colspan="3" class="table-success">Masuk</th>
                                            <th data-align="center" colspan="5" class="table-danger">Keluar</th>
                                            <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                            <th rowspan="2" data-field="n_git" data-align="right" class="table-info">GIT</th>
                                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-success">Sakhir<br>Bagus</th>
                                            <th rowspan="2" data-field="n_so_bagus" data-align="right" class="table-primary">SO</th>
                                            <th rowspan="2" data-field="n_selisih" data-align="right" class="table-warning">Selisih</th>
                                        </tr>
                                        <tr>
                                            <th data-field="n_masuk_set_bagus" data-align="center" class="table-success">Dari<br />Pengesetan</br>(Baru)</th>
                                            <th data-field="n_masuk_set_repair" data-align="center" class="table-success">Dari<br />Pengesetan<br />(Pengganti)</th>
                                            <th data-field="n_masuk_retur_jahit" data-align="center" class="table-success">Dari<br />Unit Jahit<br />(Retur BB)</th>
                                            <th data-field="n_keluar_jahit" data-align="center" class="table-danger">Ke Unit Jahit<br />(BB Lengkap)</th>
                                            <th data-field="n_keluar_retur_jahit" data-align="center" class="table-danger">Ke Unit Jahit<br />Kirim Retur BB<br />(Sudah dilengkapi)</th>
                                            <th data-field="n_keluar_packing" data-align="center" class="table-danger">Ke Packing<br />(BB Lengkap)</th>
                                            <th data-field="n_keluar_retur_packing" data-align="center" class="table-danger">Ke Packing<br />Kirim Retur BB<br />(Sudah dilengkapi)</th>
                                            <th data-field="n_keluar_retur_set" data-align="center" class="table-danger">Retur<br />Ke<br />Pengesetan</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data?report_type=material'); ?>" data-fixed-columns="false" data-fixed-number="1">
                                    <thead>
                                        <tr>
                                            <th data-field="id" rowspan="2" class="table-light" data-align="center">No</th>
                                            <th data-align="left" rowspan="2" class="table-light" data-field="i_material">Kode<br />Material</th>
                                            <th data-align="left" rowspan="2" class="table-light" data-field="e_material_name">Nama<br />Material</th>
                                            <th data-align="left" rowspan="2" class="table-light" data-field="e_satuan_name">Satuan</th>
                                            <th data-align="right" rowspan="2" class="table-primary" data-field="n_saldo_awal">Saldo<br />Awal</th>
                                            <th data-align="center" colspan="2" class="table-success">Masuk</th>
                                            <th data-align="center" colspan="3" class="table-danger">Keluar</th>
                                            <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                            <th rowspan="2" data-field="n_git" data-align="right" class="table-info">GIT</th>
                                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-success">Sakhir<br>Bagus</th>
                                            <th rowspan="2" data-field="n_so" data-align="right" class="table-primary">SO</th>
                                            <th rowspan="2" data-field="n_selisih" data-align="right" class="table-warning">Selisih</th>
                                        </tr>
                                        <tr>
                                            <th data-field="n_masuk_1" data-align="right" class="table-success">Dari<br />Gudang</br>Set Lengkap<br />(Baru)</th>
                                            <th data-field="n_masuk_2" data-align="right" class="table-success">Dari<br />Retur</br>Jahit</th>
                                            <th data-field="n_keluar_1" data-align="right" class="table-danger">STB<br />Pengadaan</br></th>
                                            <th data-field="n_keluar_2" data-align="right" class="table-danger">Retur<br />Pengadaan</br>Ke Gudang Acc</th>
                                            <th data-field="n_keluar_3" data-align="right" class="table-danger">Keluar<br />Dari Retur</br>Jahit (Rusak)</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <!-- Finishing -->
                    <?php } else if (in_array($i_bagian, $list_bagian_unit_finishing)) { ?>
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
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                    <thead>
                                        <tr>
                                            <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                            <th class="table-light" rowspan="2" data-field="i_product_wip">Kode</th>
                                            <th class="table-light" rowspan="2" data-field="e_product_basename">Nama Barang</th>
                                            <th class="table-light" rowspan="2" data-field="e_color_name">Warna</th>
                                            <th class="table-light" rowspan="2" data-field="e_size_name">Size</th>
                                            <th class="table-light" rowspan="2" data-field="e_class_name">Kategori Penjualan</th>
                                            <th rowspan="2" data-field="n_saldo_awal" data-align="center" class="table-primary">Saldo<br />Awal<br>Bagus</th>
                                            <th rowspan="2" data-field="n_saldo_awal_repair" data-align="center" class="table-warning">Saldo<br />Awal<br>Perbaikan</th>
                                            <th data-align="center" colspan="8" class="table-success">Masuk</th>
                                            <th data-align="center" colspan="9" class="table-danger">Keluar</th>
                                            <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                            <th rowspan="2" data-field="n_git" data-align="right" class="table-info">GIT</th>
                                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Sakhir<br>Bagus</th>
                                            <th rowspan="2" data-field="n_saldo_akhir_repair" data-align="right" class="table-warning">Sakhir<br>Perbaikan</th>
                                            <th rowspan="2" data-field="n_so" data-align="center" class="table-primary">SO<br>Bagus</th>
                                            <th rowspan="2" data-field="n_so_repair" data-align="center" class="table-warning">SO<br>Perbaikan</th>
                                            <th rowspan="2" data-field="n_selisih" data-align="center" class="table-primary">Selisih<br>Bagus</th>
                                            <th rowspan="2" data-field="n_selisih_repair" data-align="center" class="table-warning">Selisih<br>Perbaikan</th>
                                        </tr>
                                        <tr>
                                            <th data-field="n_masuk_8" data-align="center" class="table-success">Dari<br />Supplier<br>Bagus</th>
                                            <th data-field="n_masuk_1" data-align="center" class="table-success">Dari<br />Unit Jahit<br>Terima BJ</th>
                                            <th data-field="n_masuk_2" data-align="center" class="table-success">Dari<br />Unit Jahit<br>Terima Perbaikan</th>
                                            <th data-field="n_masuk_3" data-align="center" class="table-success">Dari<br>Gudang Jadi</th>
                                            <th data-field="n_masuk_6" data-align="center" class="table-success">Dari<br />Packing<br />Bagus</th>
                                            <th data-field="n_masuk_4" data-align="center" class="table-success">Dari<br />Packing<br />Perbaikan</th>
                                            <th data-field="n_masuk_5" data-align="center" class="table-success">Dari<br>Makloon</th>
                                            <th data-field="n_masuk_7" data-align="center" class="table-success">Dari<br>Konversi<br>Bagus</th>
                                            <th data-field="n_keluar_9" data-align="center" class="table-danger">Ke<br>Supplier<br>Retur</th>
                                            <th data-field="n_keluar_1" data-align="center" class="table-danger">Ke<br>Packing<br>Bagus</th>
                                            <th data-field="n_keluar_7" data-align="center" class="table-danger">Ke<br>Packing<br>Perbaikan</th>
                                            <th data-field="n_keluar_2" data-align="center" class="table-danger">Ke<br>Gudang Jadi</th>
                                            <th data-field="n_keluar_3" data-align="center" class="table-danger">Ke<br>Gudang Jadi<br />Grade B</th>
                                            <th data-field="n_keluar_4" data-align="center" class="table-danger">Ke<br>Unit Jahit</th>
                                            <th data-field="n_keluar_5" data-align="center" class="table-danger">Ke<br>Lain-lain</th>
                                            <th data-field="n_keluar_6" data-align="center" class="table-danger">Ke<br>Makloon</th>
                                            <th data-field="n_keluar_8" data-align="center" class="table-danger">Ke<br>Konversi<br>Perbaikan</th>
                                    </thead>
                                </table>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data?report_type=material'); ?>" data-fixed-columns="false" data-fixed-number="1">
                                    <thead>
                                        <tr>
                                            <th data-field="id" rowspan="2" class="table-light" data-align="center">No</th>
                                            <th data-align="left" rowspan="2" class="table-light" data-field="i_material">Kode<br />Material</th>
                                            <th data-align="left" rowspan="2" class="table-light" data-field="e_material_name">Nama<br />Material</th>
                                            <th data-align="left" rowspan="2" class="table-light" data-field="e_satuan_name">Satuan</th>
                                            <th data-align="left" rowspan="2" class="table-primary" data-field="n_saldo_awal">Saldo<br />Awal</th>
                                            <th data-align="center" colspan="2" class="table-success">Masuk</th>
                                            <th data-align="center" colspan="3" class="table-danger">Keluar</th>
                                            <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                            <th rowspan="2" data-field="n_git" data-align="right" class="table-info">GIT</th>
                                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-success">Sakhir<br>Bagus</th>
                                            <th rowspan="2" data-field="n_so" data-align="right" class="table-primary">SO</th>
                                            <th rowspan="2" data-field="n_selisih" data-align="right" class="table-warning">Selisih</th>
                                        </tr>
                                        <tr>
                                            <th data-field="n_masuk_1" data-align="center" class="table-success">Dari<br />Gudang</br>Acc Packing</th>
                                            <th data-field="n_masuk_2" data-align="center" class="table-success">Dari<br />Retur</br>Packing</th>
                                            <th data-field="n_keluar_1" data-align="center" class="table-danger">STB<br />Finishing</br></th>
                                            <th data-field="n_keluar_2" data-align="center" class="table-danger">Retur<br />Finishing</br>Ke Gudang Acc</th>
                                            <th data-field="n_keluar_3" data-align="center" class="table-danger">Keluar<br />Dari Retur</br>Packing (Rusak)</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <!-- Packing -->
                    <?php } else if (in_array($i_bagian, $list_bagian_unit_packing)) { ?>
                        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                            <thead>
                                <tr>
                                    <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                    <th class="table-light" rowspan="2" data-field="kode">Kode</th>
                                    <th class="table-light" rowspan="2" data-field="nama">Nama Barang</th>
                                    <th class="table-light" rowspan="2" data-field="nama_bagian">Bagian</th>
                                    <th class="table-light" rowspan="2" data-field="warna">Warna</th>
                                    <th class="table-light" rowspan="2" data-field="size">Size</th>
                                    <th class="table-light" rowspan="2" data-field="kategori">Kategori Penjualan</th>
                                    <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Sawal<br>Bagus</th>
                                    <th rowspan="2" data-field="n_saldo_awal_repair" data-align="right" class="table-warning">Sawal<br>Perbaikan</th>
                                    <th data-align="center" colspan="7" class="table-success">Masuk Dari</th>
                                    <th data-align="center" colspan="6" class="table-danger">Keluar Ke</th>
                                    <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                    <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Sakhir<br>Bagus</th>
                                    <th rowspan="2" data-field="n_saldo_akhir_repair" data-align="right" class="table-warning">Sakhir<br>Perbaikan</th>
                                    <th rowspan="2" data-field="n_so" data-align="right" class="table-primary">SO<br>Bagus</th>
                                    <th rowspan="2" data-field="n_so_repair" data-align="right" class="table-warning">SO<br>Perbaikan</th>
                                    <th rowspan="2" data-field="n_selisih" data-align="right" class="table-primary">Selisih<br>Bagus</th>
                                    <th rowspan="2" data-field="n_selisih_repair" data-align="right" class="table-warning">Selisih<br>Perbaikan</th>
                                </tr>
                                <tr>
                                    <th data-field="n_masuk_bagus" data-align="right" class="table-primary">Finishing<br>(Bagus)</th>
                                    <th data-field="n_masuk_repair" data-align="right" class="table-warning">Finishing<br>(Hasil Perbaikan)</th>
                                    <th data-field="n_masuk_pengadaan_bagus" data-align="right" class="table-primary">Pengadaan<br>(Bagus)</th>
                                    <th data-field="n_masuk_pengadaan_repair" data-align="right" class="table-warning">Pengadaan<br>(Hasil Perbaikan)</th>
                                    <th data-field="n_masuk_retur" data-align="right" class="table-warning">Gudang Jadi<br>(Retur)</th>
                                    <th data-field="n_masuk_makloon" data-align="right" class="table-primary">Makloon</th>
                                    <th data-field="n_masuk_konversi_bagus" data-align="right" class="table-primary">Konversi<br>(Bagus)</th>
                                    <th data-field="n_keluar_bagus" data-align="right" class="table-primary">Gudang Jadi<br>(Bagus)</th>
                                    <th data-field="n_keluar_repair" data-align="right" class="table-warning">Gudang Jadi<br>(Hasil Perbaikan)</th>
                                    <th data-field="n_keluar_retur_bagus" data-align="right" class="table-primary">Finishing<br>(Retur Bagus)</th>
                                    <th data-field="n_keluar_retur_repair" data-align="right" class="table-warning">Finishing<br>(Retur Repair)</th>
                                    <th data-field="n_keluar_makloon" data-align="right" class="table-primary">Makloon</th>
                                    <th data-field="n_keluar_konversi_repair" data-align="right" class="table-warning">Konversi<br>(Repair)</th>
                                </tr>
                            </thead>
                        </table>
                        <!-- Jahit -->
                    <?php } else if (in_array($i_bagian, $list_bagian_unit_jahit)) { ?>
                        <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Jahit</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Jahit BS</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="5">
                                    <thead>
                                        <tr>
                                            <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                            <th class="table-light" rowspan="2" data-field="i_product_wip">Kode</th>
                                            <th class="table-light" rowspan="2" data-field="e_product_basename">Nama Barang</th>
                                            <th class="table-light" rowspan="2" data-field="e_color_name">Warna</th>
                                            <th class="table-light" rowspan="2" data-field="e_size_name">Size</th>
                                            <th class="table-light" rowspan="2" data-field="e_class_name">Kategori<br />Penjualan</th>
                                            <th class="table-light" rowspan="2" data-field="e_bagian_name">Bagian</th>
                                            <th rowspan="2" data-field="n_saldo_awal" data-align="center" class="table-primary">Saldo<br />Awal<br>Bagus</th>
                                            <th rowspan="2" data-field="n_saldo_awal_repair" data-align="center" class="table-warning">Saldo<br />Awal<br>Repair</th>
                                            <th data-align="center" colspan="4" class="table-success">Masuk</th>
                                            <th data-align="center" colspan="3" class="table-danger">Keluar</th>
                                            <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                            <th rowspan="2" data-field="saldo_akhir" data-align="right" class="table-primary">Sakhir<br>Bagus</th>
                                            <th rowspan="2" data-field="saldo_akhir_repair" data-align="right" class="table-warning">Sakhir<br>Perbaikan</th>
                                            <th rowspan="2" data-field="so" data-align="center" class="table-primary">SO<br>Bagus</th>
                                            <th rowspan="2" data-field="so_repair" data-align="center" class="table-warning">SO<br>Perbaikan</th>
                                            <th rowspan="2" data-field="selisih" data-align="center" class="table-primary">Selisih<br>Bagus</th>
                                            <th rowspan="2" data-field="selisih_repair" data-align="center" class="table-warning">Selisih<br>Perbaikan</th>
                                        </tr>
                                        <tr>
                                            <th data-field="m_masuk" data-align="center" class="table-success">Dari<br />Pengadaan<br>Terima BB</th>
                                            <th data-field="m_tolakan" data-align="center" class="table-success">Dari<br />Pengadaan<br>Terima<br />Retur BB</th>
                                            <th data-field="m_retur" data-align="center" class="table-success">Dari<br>Finishing<br />Terima<br />Repair</th>
                                            <th data-field="m_sample" data-align="center" class="table-success">Dari<br />Finishing<br />Terima<br />Sample</th>
                                            <th data-field="k_keluar" data-align="center" class="table-danger">Ke<br>Finishing<br />Kirim BJ</th>
                                            <th data-field="k_retur" data-align="center" class="table-danger">Ke<br>Finishing<br />Kirim Repair</th>
                                            <th data-field="k_reject" data-align="center" class="table-danger">Ke<br>Pengadaan<br />Retur BB</th>
                                    </thead>
                                </table>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data?jahit_type=bs'); ?>" data-fixed-columns="false" data-fixed-number="1">
                                    <thead>
                                        <tr>
                                            <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                            <th class="table-light" rowspan="2" data-field="i_product_base">Kode</th>
                                            <th class="table-light" rowspan="2" data-field="e_product_basename">Nama Barang</th>
                                            <th class="table-light" rowspan="2" data-field="e_color_name">Warna</th>
                                            <th class="table-light" rowspan="2" data-field="e_size_name">Size</th>
                                            <th class="table-light" rowspan="2" data-field="e_bagian_name">Bagian</th>
                                            <th rowspan="2" data-field="n_saldo_awal" data-align="center" class="table-primary">Saldo<br />Awal</th>
                                            <th data-align="center" colspan="3" class="table-success">Masuk</th>
                                            <th data-align="center" colspan="1" class="table-danger">Keluar</th>
                                            <th rowspan="2" data-field="n_adjustment" data-align="right" class="table-secondary">Adjustment<br>Bagus</th>
                                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Saldo<br />Akhir</th>
                                            <th rowspan="2" data-field="n_so" data-align="center" class="table-warning">SO</th>
                                            <th rowspan="2" data-field="n_selisih" data-align="center" class="table-danger">Selisih</th>
                                        </tr>
                                        <tr>
                                            <th data-field="m_jahit_bs_bagus" data-align="center" class="table-success">Penerimaan<br>Jahit<br />Hasil Bagus</th>
                                            <th data-field="m_jahit_bs_perbaikan" data-align="center" class="table-success">Penerimaan<br>Jahit<br />Hasil Perbaikan</th>
                                            <th data-field="m_konversi_bs" data-align="center" class="table-success">Konversi<br />Bagus<br />Ke BS</th>
                                            <th data-field="k_pengadaan" data-align="center" class="table-danger">Ke<br>Pengadaan<br />Kirim BS</th>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <!-- Warping -->
                    <?php } else if (in_array($i_bagian, $list_bagian_warping)) { ?>
                        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                            <thead>
                                <tr>
                                    <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                    <th class="table-light" rowspan="2" data-field="i_material">Kode</th>
                                    <th class="table-light" rowspan="2" data-field="e_material_name">Nama Barang</th>
                                    <th class="table-light" rowspan="2" data-field="n_saldo_awal" data-align="center" class="table-primary">Saldo<br>Awal</th>
                                    <th data-align="center" colspan="1" class="table-success">Masuk Dari</th>
                                    <th data-align="center" colspan="2" class="table-danger">Keluar Ke</th>
                                    <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Saldo<br>Akhir</th>
                                    <th rowspan="2" data-field="n_so" data-align="right" class="table-warning">SO<br>Bagus</th>
                                    <th rowspan="2" data-field="n_selisih_repair" data-align="right" class="table-danger">Selisih</th>
                                </tr>
                                <tr>
                                    <th data-field="n_masuk_1" data-align="center" class="table-success">Gudang Benang</th>
                                    <th data-field="n_keluar_1" data-align="center" class="table-danger">Knitting</th>
                                    <th data-field="n_keluar_2" data-align="center" class="table-danger">Gudang Benang<br>(Retur)</th>
                                </tr>
                            </thead>
                        </table>
                        <!-- Knitting -->
                    <?php } else if (in_array($i_bagian, $list_bagian_knitting)) { ?>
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
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data?report_type=benang'); ?>" data-fixed-columns="false" data-fixed-number="2">
                                    <thead>
                                        <tr>
                                            <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                            <th class="table-light" rowspan="2" data-field="i_material">Kode</th>
                                            <th class="table-light" rowspan="2" data-field="e_material_name">Nama Barang</th>
                                            <th class="table-light" rowspan="2" data-field="n_saldo_awal" data-align="center" class="table-primary">Saldo<br>Awal</th>
                                            <th data-align="center" colspan="2" class="table-success">Masuk Dari</th>
                                            <th data-align="center" colspan="3" class="table-danger">Keluar Ke</th>
                                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Saldo<br>Akhir</th>
                                            <th rowspan="2" data-field="n_so" data-align="right" class="table-warning">SO<br>Bagus</th>
                                            <th rowspan="2" data-field="n_selisih_repair" data-align="right" class="table-danger">Selisih</th>
                                        </tr>
                                        <tr>
                                            <th data-field="n_masuk_1" data-align="center" class="table-success">Gudang Benang</th>
                                            <th data-field="n_masuk_2" data-align="center" class="table-success">Warping</th>
                                            <th data-field="n_keluar_1" data-align="center" class="table-danger">Grey</th>
                                            <th data-field="n_keluar_2" data-align="center" class="table-danger">Gudang Benang<br>(Retur)</th>
                                            <th data-field="n_keluar_4" data-align="center" class="table-danger">Konversi Benang<br>(Bagus ke BS)</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <div class="tab-pane fade show active" id="pills-profile" role="tabpanel" aria-labelledby="pills-home-tab">
                                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data?report_type=grey'); ?>" data-fixed-columns="false" data-fixed-number="2">
                                    <thead>
                                        <tr>
                                            <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                            <th class="table-light" rowspan="2" data-field="i_material">Kode</th>
                                            <th class="table-light" rowspan="2" data-field="e_material_name">Nama Barang</th>
                                            <th class="table-light" rowspan="2" data-field="n_saldo_awal" data-align="center" class="table-primary">Saldo<br>Awal</th>
                                            <th data-align="center" colspan="2" class="table-success">Masuk Dari</th>
                                            <th data-align="center" colspan="2" class="table-danger">Keluar Ke</th>
                                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Saldo<br>Akhir</th>
                                            <th rowspan="2" data-field="n_so" data-align="right" class="table-warning">SO<br>Bagus</th>
                                            <th rowspan="2" data-field="n_selisih_repair" data-align="right" class="table-danger">Selisih</th>
                                        </tr>
                                        <tr>
                                            <th data-field="n_masuk_1" data-align="center" class="table-success">Gudang Benang</th>
                                            <th data-field="n_masuk_2" data-align="center" class="table-success">Warping</th>
                                            <th data-field="n_keluar_1" data-align="center" class="table-danger">Grey</th>
                                            <th data-field="n_keluar_2" data-align="center" class="table-danger">Gudang Benang<br>(Retur)</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>


                        <!-- Grey -->
                    <?php } else if (in_array($i_bagian, $list_bagian_grey)) { ?>
                        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="2">
                            <thead>
                                <tr>
                                    <th class="table-light" rowspan="2" data-field="id" data-align="center">No</th>
                                    <th class="table-light" rowspan="2" data-field="i_material">Kode</th>
                                    <th class="table-light" rowspan="2" data-field="e_material_name">Nama Barang</th>
                                    <th class="table-light" rowspan="2" data-field="e_satuan_name">Satuan</th>
                                    <th class="table-light" rowspan="2" data-field="e_nama_group_barang">Group Barang</th>
                                    <th class="table-light" rowspan="2" data-field="n_saldo_awal" data-align="center" class="table-primary">Saldo<br>Awal</th>
                                    <th data-align="center" colspan="2" class="table-success">Masuk Dari</th>
                                    <th data-align="center" colspan="2" class="table-danger">Keluar Ke</th>
                                    <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Saldo<br>Akhir</th>
                                    <th rowspan="2" data-field="n_so" data-align="right" class="table-warning">SO<br>Bagus</th>
                                    <th rowspan="2" data-field="n_selisih_repair" data-align="right" class="table-danger">Selisih</th>
                                </tr>
                                <tr>
                                    <th data-field="n_masuk_1" data-align="center" class="table-success">Knitting</th>
                                    <th data-field="n_masuk_2" data-align="center" class="table-success">Makloon</th>
                                    <th data-field="n_keluar_2" data-align="center" class="table-danger">Makloon</th>
                                    <th data-field="n_keluar_1" data-align="center" class="table-danger">Gudang<br>Bahan Baku</th>
                                </tr>
                            </thead>
                        </table>
                        <!-- Cutting -->
                    <?php } else if (in_array($i_bagian, $list_bagian_unit_cutting)) { ?>
                        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="false" data-fixed-number="1">
                            <thead>
                                <tr>
                                    <th data-field="id" rowspan="2" class="table-light" data-align="center">No</th>
                                    <th data-align="left" rowspan="2" class="table-light" data-field="pengirim">Pengirim</th>
                                    <th data-align="left" rowspan="2" class="table-light" data-field="i_product_wip">Kode<br />Produk</th>
                                    <th data-align="left" rowspan="2" class="table-light" data-field="e_product_name">Nama<br />Produk</th>
                                    <th data-align="left" rowspan="2" class="table-light" data-field="e_bagian_name">Bagian</th>
                                    <th data-align="left" rowspan="2" class="table-light" data-field="i_material">Kode<br />Material</th>
                                    <th data-align="left" rowspan="2" class="table-light" data-field="e_material_name">Nama<br />Material</th>
                                    <th data-align="left" rowspan="2" class="table-light" data-field="e_satuan_name">Satuan</th>
                                    <th data-align="left" rowspan="2" class="table-primary" data-field="n_saldo_awal">Saldo<br />Awal</th>
                                    <th data-align="center" class="table-success">Masuk</th>
                                    <th data-align="center" colspan="2" class="table-danger">Keluar</th>
                                    <th rowspan="2" data-field="n_sahir" data-align="right" class="table-success">Saldo Akhir<br>Material</th>
                                    <th rowspan="2" data-field="n_sahir_product" data-align="right" class="table-primary">Saldo Akhir<br>Product</th>
                                </tr>
                                <tr>
                                    <th data-field="n_masuk" data-align="center" class="table-success">Dari<br />Gudang</br>Bahan Baku</th>
                                    <th data-field="n_stb" data-align="center" class="table-danger">STB<br />Cutting</br></th>
                                    <th data-field="n_retur" data-align="center" class="table-danger">Retur<br />Ke Gudang<br />Bahan Baku</th>
                                </tr>
                            </thead>
                        </table>
                    <?php } else { ?>
                        <h4>Data tidak ditemukan</h4>
                    <?php } ?>

                <?php } elseif ($laporan == 'exp_mutasi_material') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th class="table-light" data-field="i_material">Kode</th>
                                <th class="table-light" data-field="e_material_name">Nama Barang</th>
                                <th data-field="n_saldo_awal" data-align="right" class="table-primary">Saldo Awal</th>
                                <th data-field="n_masuk_1" data-align="right" class="table-success">Masuk</th>
                                <th data-field="n_masuk_2" data-align="right" class="table-success">Masuk Dari Returan</th>
                                <th data-field="n_keluar_1" data-align="right" class="table-danger">Keluar</th>
                                <th data-field="n_keluar_2" data-align="right" class="table-danger">Keluar Ke Gudang Acc</th>
                                <th data-field="n_keluar_3" data-align="right" class="table-danger">Keluar Dari Returan</th>
                                <th data-field="n_saldo_akhir" data-align="right" class="table-primary">Saldo Akhir</th>
                                <th data-field="n_so" data-align="right" class="table-light">StockOpname</th>
                                <th data-field="n_selisih" data-align="right" class="table-warning">Selisih</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_tracing') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder . '/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="no" data-align="center">No</th>
                                <th class="table-light" data-field="i_product_base">Kode<br />Barang</th>
                                <th class="table-light" data-field="e_product_basename">Nama Barang</th>
                                <th class="table-light" data-field="e_color_name">Warna</th>
                                <th class="table-light" data-field="e_status_produksi">Kategori<br />Penjualan</th>
                                <th class="table-light" data-field="e_nama_kelompok">Kategori<br />Produk</th>
                                <th class="table-light" data-field="e_type_name">Sub<br />Kategori Produk</th>
                                <th class="table-light" data-field="e_brand_name">Brand</th>
                                <th class="table-light" data-align="right" data-field="n_fc_distributor">FC Distributor</th>
                                <th class="table-light" data-align="right" data-field="n_fc_produksi">FC Produksi</th>
                                <th class="table-light" data-align="right" data-field="n_uraian_fc_jahit">Uraian<br />FC Jahit</th>
                                <th class="table-light" data-align="right" data-field="n_posisi_pengesetan">Posisi<br />Pengesetan</th>
                                <th class="table-light" data-align="right" data-field="n_posisi_pengadaan">Posisi<br />Pengadaan</th>
                                <th class="table-light" data-align="right" data-field="n_posisi_unit_jahit">Posisi<br />Unit Jahit</th>
                                <th class="table-light" data-align="right" data-field="n_posisi_finishing">Posisi<br />Finishing</th>
                                <th class="table-light" data-align="right" data-field="n_posisi_packing">Posisi<br />Packing</th>
                                <th class="table-light" data-align="right" data-field="n_posisi_gudang_jadi">Posisi<br />Gudang Jadi</th>
                                <th class="table-light" data-align="right" data-field="n_sisa_forecast">Sisa<br />Forecast</th>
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
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_cutting.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_pengesetan.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_pengadaan.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_pengadaan_material.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_jahit.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_finishing.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_finishing_material.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_packing.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_packing_external.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_jahit_external.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_grey.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_pengesetan_external.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_finishing_external.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_warping.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_knitting.js'; ?>"></script>


    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/jquery.dataTables.min.js?version=<?= v_js(); ?>"></script>
    <!-- start - This is for export functionality only -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/dataTables.buttons.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/dataTables.rowGroup.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.flash.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/jszip.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/pdfmake.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/vfs_fonts.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.html5.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.print.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/dataTables.fixedColumns.min.js"></script>

    <script>
        var base_url = '<?= base_url(); ?>';

        const listBagianUnitJahit = JSON.parse('<?= json_encode($list_bagian_unit_jahit) ?>') ?? [];
        const listBagianUnitPacking = JSON.parse('<?= json_encode($list_bagian_unit_packing) ?>') ?? [];
        const listBagianUnitCutting = JSON.parse('<?= json_encode($list_bagian_unit_cutting) ?>') ?? [];
        const listBagianUnitPengesetan = JSON.parse('<?= json_encode($list_bagian_unit_pengesetan) ?>') ?? [];
        const listBagianUnitPengadaan = JSON.parse('<?= json_encode($list_bagian_unit_pengadaan) ?>') ?? [];
        const listBagianUnitFinishing = JSON.parse('<?= json_encode($list_bagian_unit_finishing) ?>') ?? [];
        const listBagianKnitting = JSON.parse('<?= json_encode($list_bagian_knitting) ?> ') ?? [];
        const listBagianWarping = JSON.parse('<?= json_encode($list_bagian_warping) ?> ') ?? [];
        const listBagianGrey = JSON.parse('<?= json_encode($list_bagian_grey) ?> ') ?? [];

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
                // message: '<img src="' + base_url + '/assets/images/loading1.gif" alt="loading" / style="width:5vh !important;"><h1 class="h5 text-white">L o a d i n g</h1>',
                message: `<span class="text-white ${fs} fw-bold">L o a d i n g</span>`,
                centerX: false,
                centerY: false,
                overlayCSS: {
                    // backgroundColor: "#fff",
                    opacity: 0.8,
                    cursor: "wait",
                },
                css: {
                    border: 0,
                    padding: 0,
                    backgroundColor: "none",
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
                        case ['12'].includes(i_type): {
                            _packing_external(data);
                            break;
                        }

                        case ['10'].includes(i_type): {
                            _jahit_external(data);
                            break;
                        }

                        case ['34'].includes(i_type): {
                            _grey(data);
                            break;
                        }

                        case ['08'].includes(i_type): {
                            _pengesetan_external(data);
                            break;
                        }

                        case ['23'].includes(i_type): {
                            _finishing_external(data);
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

        const show_detail = function(params) {
            $('#exampleModal .modal-body').html('');
            $(`#exampleModalLabel`).text(``);
            const {
                id_product_material_panel,
                d_from,
                d_to,
                i_bagian,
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
                    report_type,
                    laporan,
                    check
                },
                beforeSend: function() {
                    showLoadingScreen('#exampleModal .modal-content');
                },
                url: '<?= base_url($folder . '/cform/kartu_stock'); ?>',
                dataType: "json",
                success: function(data) {
                    removeLoadingScreen('#exampleModal .modal-content');
                    switch (true) {
                        // case ['CUT004', 'CT002', 'CUT003', 'CT001', 'CUT002', 'CUT001', 'CUT01', 'CUT00'].includes(data?.i_bagian): {
                        case listBagianUnitCutting.includes(data?.i_bagian): {
                            _cutting(data);
                            break;
                        }

                        // case ['PGS01', 'QC', 'PST02', 'PST01', 'QCS01'].includes(data?.i_bagian): {
                        case listBagianUnitPengesetan.includes(data?.i_bagian): {
                            _pengesetan(data);
                            break;
                        }

                        // case ['PGD05', 'PNG01', 'PNG02'].includes(data?.i_bagian): {
                        case listBagianUnitPengadaan.includes(data?.i_bagian): {
                            if (data?.report_type != null && data?.report_type != '' && data?.report_type == 'material') {
                                _pengadaan_material(data);
                            } else {
                                _pengadaan(data);
                            }
                            break;
                        }

                        // case ['WIP05', 'WIP06'].includes(data?.i_bagian): {
                        case listBagianUnitFinishing.includes(data?.i_bagian): {
                            if (data?.report_type != null && data?.report_type != '' && data?.report_type == 'material') {
                                _finishing_material(data);
                            } else {
                                _finishing(data);
                            }
                            break;
                        }

                        // case ["J11", "JHB102", "JHB103", "JHB104", "JHB204", "JHB304", "P00", "P01", "P02", "PACK01", "PCK001", "PCK002", "PCK003", "PCK004", "UP001"].includes(data?.i_bagian): {
                        case listBagianUnitPacking.includes(data?.i_bagian): {
                            _packing(data);
                            break;
                        }

                        // case ["119", "26", "57", "86", "C001", "C241109", "C241110", "IMMA01", "INT01", "J00", "J09", "JH155", "JHB202", "JHB302", "JHT0003", "MJ05", "MJ06", "MT106", "PRES1", "RND0001", "RND005", "U14", "UJ001", "UJ002", "UJ004", "UJ005", "UJ009", "UJ01", "UJ02", "UJ03", "UJ07", "UJ09", "UJ13", "UJ16", "UJ17", "UJ18", "UJI001", "UNS01", "UR"].includes(data?.i_bagian): {
                        case listBagianUnitJahit.includes(data?.i_bagian): {
                            _jahit(data);
                            break;
                        }

                        case listBagianGrey.includes(data?.i_bagian): {
                            _grey(data);
                            break;
                        }

                        case listBagianWarping.includes(data?.i_bagian): {
                            _warping(data);
                            break;
                        }

                        case listBagianKnitting.includes(data?.i_bagian): {
                            _knitting(data);
                            break;
                        }

                        default:
                            break;
                    }
                },
                error: function() {
                    removeLoadingScreen('#exampleModal .modal-content');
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
                        report_type,
                        laporan,
                        check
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
        }

        const show_detail_transaksi = async function(url, params) {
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