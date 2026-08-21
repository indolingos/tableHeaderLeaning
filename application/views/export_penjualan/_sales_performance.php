<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/fixed-columns/bootstrap-table-fixed-columns.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.css">
    <style>
        .nowrap {
            white-space: nowrap !important;
        }
        .nav-scroll-wrapper {
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }

        .nav-scroll-wrapper::-webkit-scrollbar {
            height: 6px;
        }

        .nav-scroll-wrapper::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?></h3>
                <?php if (@$title_supplier_group != null && $title_supplier_group != '') { ?>
                    <h4><?= $title_supplier_group ?></h4>
                <?php } ?>
                <h4>Periode : <?= format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4>
            </div>
            <div class="card-body">
                <div class="nav-scroll-wrapper">
                    <!-- <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist"> -->
                    <ul class="nav nav-pills mb-3 flex-nowrap" id="pills-tab" role="tablist" style="display: flex;">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-performance-penjualan-tab" data-bs-toggle="pill" data-bs-target="#pills-performance-penjualan" type="button" role="tab" aria-controls="pills-performance-penjualan" aria-selected="true">Sales Performance</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-pulau-tab" data-bs-toggle="pill" data-bs-target="#pills-pulau" type="button" role="tab" aria-controls="pills-pulau" aria-selected="false">Sales Performance By Island</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-area-tab" data-bs-toggle="pill" data-bs-target="#pills-area" type="button" role="tab" aria-controls="pills-area" aria-selected="false">Sales Performance By Area</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-kota-tab" data-bs-toggle="pill" data-bs-target="#pills-kota" type="button" role="tab" aria-controls="pills-kota" aria-selected="false">Sales Performance By City</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-sales-tab" data-bs-toggle="pill" data-bs-target="#pills-sales" type="button" role="tab" aria-controls="pills-sales" aria-selected="false">Sales Performance By Salesman</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-kecenderungan-toko-peritem-tab" data-bs-toggle="pill" data-bs-target="#pills-kecenderungan-toko-peritem" type="button" role="tab" aria-controls="pills-kecenderungan-toko-peritem" aria-selected="false">Sales Performance By Trend Toko Per Item</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-kecenderungan-toko-tab" data-bs-toggle="pill" data-bs-target="#pills-kecenderungan-toko" type="button" role="tab" aria-controls="pills-kecenderungan-toko" aria-selected="false">Sales Performance By Trend Toko</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-klasifikasi-toko-tab" data-bs-toggle="pill" data-bs-target="#pills-klasifikasi-toko" type="button" role="tab" aria-controls="pills-klasifikasi-toko" aria-selected="false">Sales Performance By Klasifikasi Outlet</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-bulanan-tab" data-bs-toggle="pill" data-bs-target="#pills-bulanan" type="button" role="tab" aria-controls="pills-bulanan" aria-selected="false">Sales Performance By Monthly</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-merek-tab" data-bs-toggle="pill" data-bs-target="#pills-merek" type="button" role="tab" aria-controls="pills-merek" aria-selected="false">Sales Performance By Brand</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-kategori-tab" data-bs-toggle="pill" data-bs-target="#pills-kategori" type="button" role="tab" aria-controls="pills-kategori" aria-selected="false">Sales Performance By Category</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-barang-tab" data-bs-toggle="pill" data-bs-target="#pills-barang" type="button" role="tab" aria-controls="pills-barang" aria-selected="false">Sales Performance By Item Product</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-spb-vs-sj-nasional-tab" data-bs-toggle="pill" data-bs-target="#pills-spb-vs-sj-nasional" type="button" role="tab" aria-controls="pills-spb-vs-sj-nasional" aria-selected="false">SPB Vs SJ Nasional</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-performance-penjualan" role="tabpanel" aria-labelledby="pills-performance-penjualan-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th data-field="id" data-align="center">No</th>
                                    <th data-field="e_periode">BULAN</th>
                                    <th data-field="v_target" data-align="right">TARGET</th>
                                    <th data-field="v_spb" data-align="right">SPB (Rp)</th>
                                    <th data-field="v_sj" data-align="right">SJ (Rp)</th>
                                    <th data-field="v_nota" data-align="right">NOTA (Rp)</th>
                                    <th data-field="v_lost" data-align="right">LOST (Rp)</th>
                                    <th data-field="n_nota_to_target" data-align="right">NOTA TO TARGET (%)</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-pulau" role="tabpanel" aria-labelledby="pills-pulau-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=pulau'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_area_island" data-align="left">PULAU</th>
                                    <th rowspan="2" data-field="ob" data-align="right" class="text-center">OB</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-area" role="tabpanel" aria-labelledby="pills-area-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=area'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_area_name" data-align="left">AREA</th>
                                    <th rowspan="2" data-field="e_area_island" data-align="left">PULAU</th>
                                    <th rowspan="2" data-field="ob" data-align="right" class="text-center">OB</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-kota" role="tabpanel" aria-labelledby="pills-kota-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=kota'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_city_name" data-align="left">KOTA</th>
                                    <th rowspan="2" data-field="e_area_name" data-align="left">AREA</th>
                                    <th rowspan="2" data-field="e_area_island" data-align="left">PULAU</th>
                                    <th rowspan="2" data-field="ob" data-align="right" class="text-center">OB</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-sales" role="tabpanel" aria-labelledby="pills-sales-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=salesman'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_area_name" data-align="left">NAMA AREA</th>
                                    <th rowspan="2" data-field="e_salesman_name" data-align="left">NAMA SALES</th>
                                    <th colspan="3" data-align="right" class="text-center">COLLECTION</th>
                                    <th colspan="3" data-align="right" class="text-center">SELLING OUT</th>
                                    <th rowspan="2" data-field="ob" data-align="right" class="text-center">OB</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="v_target_coll" data-align="right">TARGET</th>
                                    <th data-field="v_real_coll" data-align="right">REALISASI</th>
                                    <th data-field="p_coll" data-align="right">%</th>
                                    <th data-field="v_target" data-align="right">TARGET</th>
                                    <th data-field="v_realisasi" data-align="right">REALISASI</th>
                                    <th data-field="p_target" data-align="right">%</th>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-kecenderungan-toko-peritem" role="tabpanel" aria-labelledby="pills-kecenderungan-toko-peritem-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=kecenderungan_toko_peritem'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_area_name" data-align="left">AREA</th>
                                    <th rowspan="2" data-field="i_customer_id" data-align="left">KODELANG</th>
                                    <th rowspan="2" data-field="e_customer_name" data-align="left">NAMA PELANGGAN</th>
                                    <th rowspan="2" data-field="i_product_id" data-align="left">KODE BARANG</th>
                                    <th rowspan="2" data-field="e_product_name" data-align="left">NAMA BARANG</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-kecenderungan-toko" role="tabpanel" aria-labelledby="pills-kecenderungan-toko-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=kecenderungan_toko'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_area_name" data-align="left">AREA</th>
                                    <th rowspan="2" data-field="i_customer_id" data-align="left">KODELANG</th>
                                    <th rowspan="2" data-field="e_customer_name" data-align="left">NAMA PELANGGAN</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-klasifikasi-toko" role="tabpanel" aria-labelledby="pills-klasifikasi-toko-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=klasifikasi_toko'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_customer_typename" data-align="left">KLASIFIKASI TOKO</th>
                                    <th rowspan="2" data-field="ob" data-align="right" class="text-center">OB</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-bulanan" role="tabpanel" aria-labelledby="pills-bulanan-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=bulanan'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_periode" class="text-center">PERIODE</th>
                                    <th rowspan="2" data-field="ob" data-align="right" class="text-center">OB</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-merek" role="tabpanel" aria-labelledby="pills-merek-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=merek'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_product_groupname" data-align="left">BRAND</th>
                                    <th rowspan="2" data-field="ob" data-align="right" class="text-center">OB</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-kategori" role="tabpanel" aria-labelledby="pills-kategori-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=kategori'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="e_product_categoryname" data-align="left">KATEGORI</th>
                                    <th rowspan="2" data-field="ob" data-align="right" class="text-center">OB</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-barang" role="tabpanel" aria-labelledby="pills-barang-tab">
                        <table class="nowrap" data-locale="id-ID" 
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=barang'); ?>" 
                                data-fixed-columns="false">
                            <thead>
                                <tr>
                                    <th rowspan="2" data-field="id" data-align="center">No</th>
                                    <th rowspan="2" data-field="i_product_id" data-align="left">KODE BARANG</th>
                                    <th rowspan="2" data-field="e_product_name" data-align="left">NAMA BARANG</th>
                                    <th rowspan="2" data-field="ob" data-align="right" class="text-center">OB</th>
                                    <th colspan="3" data-align="right" class="text-center">OA</th>
                                    <th colspan="3" data-align="right" class="text-center">SALES QTY (Unit)</th>
                                    <th colspan="3" data-align="right" class="text-center">NET SALES (Rp.)</th>
                                    <th rowspan="2" data-field="p_ctr" data-align="right" class="text-center">%CTR NET SALES (Rp)</th>
                                </tr>
                                <tr>
                                    <th data-field="prev_oa" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="oa" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_oa" data-align="right">%</th>
                                    <th data-field="prev_qty" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="qty" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_qty" data-align="right">%</th>
                                    <th data-field="prev_nett" data-align="right"><?= date('Y', strtotime('-1 year', strtotime($d_from))) ?></th>
                                    <th data-field="nett" data-align="right"><?= date('Y', strtotime($d_from)) ?></th>
                                    <th data-field="p_nett" data-align="right">%</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade show" id="pills-spb-vs-sj-nasional" role="tabpanel" aria-labelledby="pills-spb-vs-sj-nasional-tab">
                        <table class="nowrap" data-locale="id-ID" id="bootstrap-table"
                                data-height="600" data-search="true" 
                                data-side-pagination="server" data-pagination="true" 
                                data-page-list="[10, 25, 50, 100, all]" 
                                data-query-params="queryParams" 
                                data-url="<?= base_url($folder . '/cform/data?type_laporan=spb_vs_sj_nasional'); ?>" 
                                data-fixed-columns="true" data-fixed-number="2">
                            <thead>
                                <tr>
                                    <th data-field="id" data-align="center">No</th>
                                    <th data-field="e_customer">Customer</th>
                                    <th data-field="status">Status</th>
                                    <th data-field="e_area">Area</th>
                                    <th data-field="e_city_name">Kota</th>
                                    <th data-field="i_spb">No. SPB</th>
                                    <th data-field="d_spb">Tgl. SPB</th>
                                    <th data-field="d_approve_sales">Tgl. App Sls</th>
                                    <th data-field="d_approve_ar">Tgl. App AR</th>
                                    <th data-field="d_spb_as">SPB ~ AS</th>
                                    <th data-field="d_spb_ar">SPB ~ AR</th>
                                    <th data-field="i_sj">No. SJ</th>
                                    <th data-field="d_sj">Tgl. SJ</th>
                                    <th data-field="d_spb_sj">SPB ~ SJ</th>
                                    <th data-field="i_nota">No. Nota</th>
                                    <th data-field="d_nota">Tgl. Nota</th>
                                    <th data-field="d_spb_nota">SPB ~ Nota</th>
                                    <th data-align="right" data-formatter="numberFormatter" data-field="v_spb">SPB (Rp)</th>
                                    <th data-align="right" data-formatter="numberFormatter" data-field="v_nota">Nota (Rp)</th>
                                    <!-- <th data-field="e_sales">Sales</th>
                                    <th data-align="right" data-formatter="numberFormatter" data-field="v_pendingan">Pendingan (Rp)</th>
                                    <th data-align="right" data-field="persentase">Pendingan (%)</th>
                                    <th data-field="d_dkb">Tgl. DKB</th>
                                    <th data-field="d_receive">Tgl. Terima Toko</th>
                                    <th data-field="i_reff_salesforce">No. SPB SF</th>
                                    <th data-field="i_spb_turunan">No. SPB Turunan</th>
                                    <th data-field="d_spb_dkb">SPB ~ DKB</th>
                                    <th data-field="d_spb_receive">SPB ~ SJR</th>
                                    <th data-field="d_sj_dkb">SJ ~ DKB</th>
                                    <th data-field="d_dkb_receive">DKB ~ SJR</th> -->
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer text-muted">
                <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <!-- <script src="https://unpkg.com/tableexport.jquery.plugin/tableExport.min.js"></script> -->
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/fixed-columns/bootstrap-table-fixed-columns.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table-locale-all.min.js"></script>
    <!-- <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/export/bootstrap-table-export.min.js"></script> -->
    <script>
        function queryParams(params) {            
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.i_area = '<?= $i_area; ?>';
            params.type = '<?= $type; ?>';
            params.i_status = '<?= $i_status; ?>';
            params.i_supplier_group = '<?= $i_supplier_group; ?>';
            return params
        }

        function numberFormatter(value, row) {
            return new Intl.NumberFormat('en-EN').format(value);
        }

        $(document).ready(function() {
            // Inisialisasi bootstrapTable hanya untuk tab aktif
            $('#pills-tabContent .tab-pane.active table').each(function() {
                $(this).bootstrapTable();
                $(this).attr('data-loaded', 'true');
            });

            // Event saat tab diaktifkan
            $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
                var target = $(e.target).data('bs-target'); // contoh "#pills-pulau"
                var table = $(target).find('table');

                if (!table.attr('data-loaded')) {
                    table.bootstrapTable();
                    table.attr('data-loaded', 'true');
                }
            });
        });

        
    </script>
</body>

</html>