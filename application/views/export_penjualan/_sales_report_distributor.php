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
                <?php 
                $now = format_Y($d_from);
                $last = $now - 1;
                ?>
            </div>
            <div class="card-body">
                <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-monthly-tab" data-bs-toggle="pill" data-bs-target="#pills-monthly" type="button" role="tab" aria-controls="pills-monthly" aria-selected="true" onclick="rebuild_table()">Sales Performance by Monthly</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-omset-tab" data-bs-toggle="pill" data-bs-target="#pills-omset" type="button" role="tab" aria-controls="pills-omset" aria-selected="false" onclick="rebuild_table()">Sales Performance by Omset</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-customer-tab" data-bs-toggle="pill" data-bs-target="#pills-customer" type="button" role="tab" aria-controls="pills-customer" aria-selected="false" onclick="rebuild_table()">Sales Performance by Customer</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-item-tab" data-bs-toggle="pill" data-bs-target="#pills-item" type="button" role="tab" aria-controls="pills-item" aria-selected="false" onclick="rebuild_table()">Sales Performance by Item Product</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-itemcustomer-tab" data-bs-toggle="pill" data-bs-target="#pills-itemcustomer" type="button" role="tab" aria-controls="pills-itemcustomer" aria-selected="false" onclick="rebuild_table()">Sales Performance by Item Customer</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-category-tab" data-bs-toggle="pill" data-bs-target="#pills-category" type="button" role="tab" aria-controls="pills-category" aria-selected="false" onclick="rebuild_table()">Sales Performance by Item Category</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-brand-tab" data-bs-toggle="pill" data-bs-target="#pills-brand" type="button" role="tab" aria-controls="pills-brand" aria-selected="false" onclick="rebuild_table()">Sales Performance by Brand</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-monthly" role="tabpanel" aria-labelledby="pills-monthly-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table"
                            data-height="600" data-search="true"
                            data-side-pagination="server" data-pagination="false"
                            data-page-list="[10, 25, 50, 100, all]"
                            data-query-params="queryParams"
                            data-url="<?= base_url($folder . '/cform/data'); ?>"
                            data-fixed-columns="true" data-fixed-number="2">
                            <thead>
                                <tr>
                                    <th data-field="id" data-align="center">No</th>
                                    <th data-field="e_periode">BULAN</th>
                                    <th data-formatter="numberFormatter" data-field="n_target" data-align="right">Qty Target</th>
                                    <th data-formatter="numberFormatter" data-field="v_target" data-align="right">Rp Target</th>
                                    <th data-formatter="numberFormatter" data-field="n_fc" data-align="right">Qty FC</th>
                                    <th data-formatter="numberFormatter" data-field="v_fc" data-align="right">Rp FC</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb" data-align="right">Qty SPB</th>
                                    <th data-formatter="numberFormatter" data-field="v_spb" data-align="right">Rp SPB</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj" data-align="right">Qty SJ</th>
                                    <th data-formatter="numberFormatter" data-field="v_sj" data-align="right">Rp SJ</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending" data-align="right">Qty Pending</th>
                                    <th data-formatter="numberFormatter" data-field="v_pending" data-align="right">Rp Pending</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_to_target" data-align="right">% SPB to Target</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_to_target" data-align="right">% SJ to Target</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_to_fc" data-align="right">% SPB to FC</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_to_fc" data-align="right">% SJ to FC</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_to_spb" data-align="right">% SJ to SPB</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_to_target" data-align="right">% Pending to Target</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_to_fc" data-align="right">% Pending to FC</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_to_spb" data-align="right">% Pending to SPB</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="pills-omset" role="tabpanel" aria-labelledby="pills-omset-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table"
                            data-height="600" data-search="true"
                            data-side-pagination="server" data-pagination="false"
                            data-page-list="[10, 25, 50, 100, all]"
                            data-query-params="queryParams"
                            data-url="<?= base_url($folder . '/cform/data?type_laporan=omset'); ?>"
                            data-fixed-columns="true" data-fixed-number="2">
                            <thead>
                                <tr>
                                    <th data-field="id" data-align="center">No</th>
                                    <th data-field="e_customer_name">CUSTOMER NAME</th>
                                    <th data-formatter="numberFormatter" data-field="n_target" data-align="right">Qty Target</th>
                                    <th data-formatter="numberFormatter" data-field="v_target" data-align="right">Rp Target</th>
                                    <th data-formatter="numberFormatter" data-field="n_fc" data-align="right">Qty FC</th>
                                    <th data-formatter="numberFormatter" data-field="v_fc" data-align="right">Rp FC</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb" data-align="right">Qty SPB</th>
                                    <th data-formatter="numberFormatter" data-field="v_spb" data-align="right">Rp SPB</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj" data-align="right">Qty SJ</th>
                                    <th data-formatter="numberFormatter" data-field="v_sj" data-align="right">Rp SJ</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending" data-align="right">Qty Pending</th>
                                    <th data-formatter="numberFormatter" data-field="v_pending" data-align="right">Rp Pending</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_to_target" data-align="right">% SPB to Target</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_to_target" data-align="right">% SJ to Target</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_to_fc" data-align="right">% SPB to FC</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_to_fc" data-align="right">% SJ to FC</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_to_spb" data-align="right">% SJ to SPB</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_to_target" data-align="right">% Pending to Target</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_to_fc" data-align="right">% Pending to FC</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_to_spb" data-align="right">% Pending to SPB</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="pills-customer" role="tabpanel" aria-labelledby="pills-customer-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table"
                            data-height="600" data-search="true"
                            data-side-pagination="server" data-pagination="false"
                            data-page-list="[10, 25, 50, 100, all]"
                            data-query-params="queryParams"
                            data-url="<?= base_url($folder . '/cform/data?type_laporan=customer'); ?>"
                            data-fixed-columns="true" data-fixed-number="2">
                            <thead>
                                <tr>
                                    <th data-field="id" data-align="center" rowspan="3">NO</th>
                                    <th data-field="e_customer_name" rowspan="3">CUSTOMER NAME</th>
                                    <th data-align="center" colspan="12">Sales Qty (Unit)</th>
                                    <th data-align="center" colspan="12">Net Sales (Rp)</th>
                                    <th data-align="center" data-field="net" rowspan="3">% Ctr Net Sales (Rp.)</th>
                                </tr>
                                <tr>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                </tr>
                                <tr>
                                    <th data-formatter="numberFormatter" data-field="n_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_pending" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_pending" data-align="right">Growth</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="pills-item" role="tabpanel" aria-labelledby="pills-item-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table"
                            data-height="600" data-search="true"
                            data-side-pagination="server" data-pagination="true"
                            data-page-list="[10, 25, 50, 100, all]"
                            data-query-params="queryParams"
                            data-url="<?= base_url($folder . '/cform/data?type_laporan=item'); ?>"
                            data-fixed-columns="true" data-fixed-number="3">
                            <thead>
                                <tr>
                                    <th data-field="id" data-align="center" rowspan="3">NO</th>
                                    <th data-field="i_product_base" rowspan="3">KODE</th>
                                    <th data-field="e_product_basename" rowspan="3">NAMA BARANG</th>
                                    <th data-align="center" colspan="12">Sales Qty (Unit)</th>
                                    <th data-align="center" colspan="12">Net Sales (Rp)</th>
                                    <th data-align="center" data-field="net" rowspan="3">% Ctr Net Sales (Rp.)</th>
                                </tr>
                                <tr>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                </tr>
                                <tr>
                                    <th data-formatter="numberFormatter" data-field="n_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_pending" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_pending" data-align="right">Growth</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="pills-itemcustomer" role="tabpanel" aria-labelledby="pills-itemcustomer-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table"
                            data-height="600" data-search="true"
                            data-side-pagination="server" data-pagination="true"
                            data-page-list="[10, 25, 50, 100, all]"
                            data-query-params="queryParams"
                            data-url="<?= base_url($folder . '/cform/data?type_laporan=itemcustomer'); ?>"
                            data-fixed-columns="true" data-fixed-number="3">
                            <thead>
                                <tr>
                                    <th data-field="id" data-align="center" rowspan="3">NO</th>
                                    <th data-field="e_customer_name" rowspan="3">CUSTOMER NAME</th>
                                    <th data-field="i_product_base" rowspan="3">KODE</th>
                                    <th data-field="e_product_basename" rowspan="3">NAMA BARANG</th>
                                    <th data-align="center" colspan="12">Sales Qty (Unit)</th>
                                    <th data-align="center" colspan="12">Net Sales (Rp)</th>
                                    <th data-align="center" data-field="net" rowspan="3">% Ctr Net Sales (Rp.)</th>
                                </tr>
                                <tr>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                </tr>
                                <tr>
                                    <th data-formatter="numberFormatter" data-field="n_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_pending" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_pending" data-align="right">Growth</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="pills-category" role="tabpanel" aria-labelledby="pills-category-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table"
                            data-height="600" data-search="true"
                            data-side-pagination="server" data-pagination="true"
                            data-page-list="[10, 25, 50, 100, all]"
                            data-query-params="queryParams"
                            data-url="<?= base_url($folder . '/cform/data?type_laporan=category'); ?>"
                            data-fixed-columns="true" data-fixed-number="3">
                            <thead>
                                <tr>
                                    <th data-field="id" data-align="center" rowspan="3">NO</th>
                                    <th data-field="e_category_name" rowspan="3">CATEGORY NAME</th>
                                    <th data-field="i_product_base" rowspan="3">KODE</th>
                                    <th data-field="e_product_basename" rowspan="3">NAMA BARANG</th>
                                    <th data-align="center" colspan="12">Sales Qty (Unit)</th>
                                    <th data-align="center" colspan="12">Net Sales (Rp)</th>
                                    <th data-align="center" data-field="net" rowspan="3">% Ctr Net Sales (Rp.)</th>
                                </tr>
                                <tr>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                </tr>
                                <tr>
                                    <th data-formatter="numberFormatter" data-field="n_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_pending" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_pending" data-align="right">Growth</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="pills-brand" role="tabpanel" aria-labelledby="pills-brand-tab">
                        <table class="nowrap" data-locale="id-ID" data-toggle="table"
                            data-height="600" data-search="true"
                            data-side-pagination="server" data-pagination="false"
                            data-page-list="[10, 25, 50, 100, all]"
                            data-query-params="queryParams"
                            data-url="<?= base_url($folder . '/cform/data?type_laporan=brand'); ?>"
                            data-fixed-columns="true" data-fixed-number="2">
                            <thead>
                                <tr>
                                    <th data-field="id" data-align="center" rowspan="3">NO</th>
                                    <th data-field="e_brand_name" rowspan="3">BRAND</th>
                                    <th data-align="center" colspan="12">Sales Qty (Unit)</th>
                                    <th data-align="center" colspan="12">Net Sales (Rp)</th>
                                    <th data-align="center" data-field="net" rowspan="3">% Ctr Net Sales (Rp.)</th>
                                </tr>
                                <tr>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                    <th data-align="center" colspan="3">FORECAST</th>
                                    <th data-align="center" colspan="3">SPB</th>
                                    <th data-align="center" colspan="3">SJ</th>
                                    <th data-align="center" colspan="3">PENDING</th>
                                </tr>
                                <tr>
                                    <th data-formatter="numberFormatter" data-field="n_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="n_growth_pending" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_fc_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_fc" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_spb_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_spb" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_sj_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_sj" data-align="right">Growth</th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_last" data-align="right"><?= $last;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_pending_now" data-align="right"><?= $now;?></th>
                                    <th data-formatter="numberFormatter" data-field="v_growth_pending" data-align="right">Growth</th>
                                </tr>
                            </thead>
                        </table>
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

            function rebuild_table() {
                console.log('a');

                // Dapatkan tab yang aktif
                var activeTab = $('.tab-pane.active');
                var table = activeTab.find('table');

                // Refresh atau rebuild tabel
                table.bootstrapTable('refresh', {
                    silent: true // opsional, untuk tidak menampilkan loading spinner saat refresh
                });
            }
        </script>
</body>

</html>