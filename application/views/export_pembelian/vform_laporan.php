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
                <h4>Periode : <?= format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4>
            </div>
            <div class="card-body">
                <?php
                if ($laporan == 'exp_pembelian') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true" onclick="rebuild_table()">CREDIT</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false" onclick="rebuild_table()">CASH</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=credit&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_sj_supplier">NO. SJ</th>
                                        <th data-field="d_sj_supplier">TGL. SJ</th>
                                        <th data-field="i_faktur_supplier">NO. FAKTUR</th>
                                        <th data-field="d_faktur_supplier">TGL. FAKTUR</th>
                                        <th data-field="i_material">KODE BARANG</th>
                                        <th data-field="e_material_name">LIST BARANG</th>
                                        <th data-field="e_nama_kelompok">KATEGORI</th>
                                        <th data-field="e_type_name">SUB KATEGORI</th>
                                        <th data-field="i_coa">COA</th>
                                        <th data-field="v_price" data-align="right">HARGA EXCLUDE (RP)</th>
                                        <th data-field="n_quantity" data-align="right">QTY</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="v_price_konversi" data-align="right">HARGA EXCLUDE KONVERSI (RP)</th>
                                        <th data-field="n_quantity_konversi" data-align="right">QTY KONVERSI</th>
                                        <th data-field="e_satuan_name_konversi">SATUAN KONVERSI</th>
                                        <th data-field="total" data-align="right">TOTAL</th>
                                        <th data-field="discount" data-align="right">DISKON</th>
                                        <th data-field="dpp" data-align="right">DPP</th>
                                        <th data-field="ppn" data-align="right">PPN</th>
                                        <th data-field="hutang_dagang" data-align="right">HUTANG DAGANG</th>
                                        <th data-field="bahan_baku" data-align="right">BAHAN BAKU</th>
                                        <th data-field="bahan_pembantu" data-align="right">BAHAN PEMBANTU</th>
                                        <th data-field="wip" data-align="right">BARANG WIP</th>
                                        <th data-field="bj" data-align="right">BARANG JADI</th>
                                        <th data-field="lainnya" data-align="right">BIAYA LAINNYA</th>
                                        <th data-field="status_pkp">STATUS PKP</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=cash&i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_sj_supplier">NO. SJ</th>
                                        <th data-field="d_sj_supplier">TGL. SJ</th>
                                        <th data-field="i_faktur_supplier">NO. FAKTUR</th>
                                        <th data-field="d_faktur_supplier">TGL. FAKTUR</th>
                                        <th data-field="i_material">KODE BARANG</th>
                                        <th data-field="e_material_name">LIST BARANG</th>
                                        <th data-field="e_nama_kelompok">KATEGORI</th>
                                        <th data-field="e_type_name">SUB KATEGORI</th>
                                        <th data-field="i_coa">COA</th>
                                        <th data-field="v_price" data-align="right">HARGA EXCLUDE (RP)</th>
                                        <th data-field="n_quantity" data-align="right">QTY</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="v_price_konversi" data-align="right">HARGA EXCLUDE KONVERSI (RP)</th>
                                        <th data-field="n_quantity_konversi" data-align="right">QTY KONVERSI</th>
                                        <th data-field="e_satuan_name_konversi">SATUAN KONVERSI</th>
                                        <th data-field="total" data-align="right">TOTAL</th>
                                        <th data-field="discount" data-align="right">DISKON</th>
                                        <th data-field="dpp" data-align="right">DPP</th>
                                        <th data-field="ppn" data-align="right">PPN</th>
                                        <th data-field="hutang_dagang" data-align="right">HUTANG DAGANG</th>
                                        <th data-field="bahan_baku" data-align="right">BAHAN BAKU</th>
                                        <th data-field="bahan_pembantu" data-align="right">BAHAN PEMBANTU</th>
                                        <th data-field="wip" data-align="right">BARANG WIP</th>
                                        <th data-field="bj" data-align="right">BARANG JADI</th>
                                        <th data-field="lainnya" data-align="right">BIAYA LAINNYA</th>
                                        <th data-field="status_pkp">STATUS PKP</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } elseif ($laporan == 'exp_kartu') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="i_faktur_supplier">NO. NOTA</th>
                                <th data-field="d_faktur_supplier">TGL. NOTA</th>
                                <th data-field="v_saldo_awal" data-align="right">SALDO AWAL</th>
                                <th data-field="v_pelunasan" data-align="right">PELUNASAN</th>
                                <th data-field="v_dn" data-align="right">D/N</th>
                                <th data-field="v_pembulatan_1" data-align="right">PEMBULATAN</th>
                                <th data-field="v_pembelian" data-align="right">PEMBELIAN</th>
                                <th data-field="v_cn" data-align="right">C/N</th>
                                <th data-field="v_pembulatan_2" data-align="right">PEMBULATAN</th>
                                <th data-field="v_alokasi_pph" data-align="right">ALOKASI PPh</th>
                                <th data-field="v_saldo_akhir" data-align="right">SALDO AKHIR</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_opname') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_faktur_supplier">NO. FAKTUR</th>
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
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data' . '?i_status=' . $i_status) ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="v_saldo_awal" data-align="right">SALDO AWAL</th>
                                <th data-field="v_pembelian" data-align="right">PEMBELIAN</th>
                                <th data-field="v_pembelian_lain" data-align="right">PEMBELIAN LL</th>
                                <th data-field="v_pembelian_makloon" data-align="right">PEMBELIAN MAKLOON</th>
                                <th data-field="v_retur" data-align="right">RETUR</th>
                                <th data-field="v_pelunasan" data-align="right">PELUNASAN A/P</th>
                                <th data-field="v_cn" data-align="right">C/N</th>
                                <th data-field="v_pembulatan" data-align="right">PEMBULATAN</th>
                                <th data-field="v_alokasi_pph" data-align="right">ALOKASI PPh</th>
                                <th data-field="v_saldo_akhir" data-align="right">SALDO AKHIR</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_buku') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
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
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="d_pp">TGL. PP</th>
                                <th data-field="i_pp">NO. PP</th>
                                <th data-field="d_op">TGL. OP</th>
                                <th data-field="i_op">NO. OP</th>
                                <th data-field="d_sj_supplier">TGL. SJ SUPPLIER</th>
                                <th data-field="i_sj_supplier">NO. SJ SUPPLIER</th>
                                <th data-field="d_btb">TGL. BTB</th>
                                <th data-field="i_btb">NO. BTB</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="e_remark">KETERANGAN</th>
                                <th data-field="i_material">KODE BARANG DAN MATERIAL</th>
                                <th data-field="e_material_name">NAMA BARANG DAN MATERIAL</th>
                                <th data-field="e_nama_group_barang">GROUP BARANG</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="n_quantity" data-align="right">QTY OP</th>
                                <th data-field="n_quantity_sj" data-align="right">QTY BTB/SJ</th>
                                <th data-field="n_quantity_sisa" data-align="right">SISA OP - SJ</th>
                                <th data-field="n_toleransi" data-align="right">TOLERANSI</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_omvsbtm') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="d_om">TGL. OM</th>
                                <th data-field="i_om">NO. OM</th>
                                <th data-field="d_btm">TGL. BTM</th>
                                <th data-field="i_btm">NO. BTM</th>
                                <th data-field="d_sj">TGL. SJ SUPPLIER</th>
                                <th data-field="i_sj">NO. SJ SUPPLIER</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="i_product_base">KODE BARANG DAN MATERIAL</th>
                                <th data-field="e_product_basename">NAMA BARANG DAN MATERIAL</th>
                                <th data-field="e_color_name">WARNA / MOTIF</th>
                                <th data-field="e_size_name">SIZE</th>
                                <th data-field="e_nama_group_barang">GROUP BARANG</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="v_price_manual">HARGA</th>
                                <th data-field="n_quantity" data-align="right">QTY OM</th>
                                <th data-field="n_quantity_sj" data-align="right">QTY BTM/SJ</th>
                                <th data-field="n_quantity_sisa" data-align="right">SISA OM</th>
                                <!-- <th data-field="n_toleransi" data-align="right">TOLERANSI</th> -->
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_btb_faktur') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="6">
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
                                <th data-field="i_material">KODE BARANG DAN MATERIAL</th>
                                <th data-field="e_material_name">NAMA BARANG DAN MATERIAL</th>
                                <th data-field="e_nama_group_barang">GROUP BARANG</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="n_quantity_btb" data-align="right">QTY BTB</th>
                                <th data-field="n_quantity_nota" data-align="right">QTY FAKUTR</th>
                                <th data-field="v_price" data-align="right">HARGA</th>
                                <th data-field="v_dpp" data-align="right">DPP</th>
                                <th data-field="v_ppn" data-align="right">PPN</th>
                                <th data-field="v_total" data-align="right">TOTAL</th>
                            </tr>
                        </thead>
                    </table>
                <?php } elseif ($laporan == 'exp_rekap_supplier') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status=' . $i_status ?>" data-fixed-columns="false">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="e_supplier_group_name">JENIS</th>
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=btb&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_btb">TGL. BTB</th>
                                        <th data-field="i_btb">NO. BTB</th>
                                        <th data-field="i_sj_supplier">NO. SJ SUPPLIER</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE BARANG DAN MATERIAL</th>
                                        <th data-field="e_material_name">NAMA BARANG DAN MATERIAL</th>
                                        <th data-field="e_nama_group_barang">GROUP BARANG</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_qty" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=faktur&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="d_nota">TGL. NOTA</th>
                                        <th data-field="i_nota">NO. NOTA</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_material">KODE BARANG DAN MATERIAL</th>
                                        <th data-field="e_material_name">NAMA BARANG DAN MATERIAL</th>
                                        <th data-field="e_nama_group_barang">GROUP BARANG</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="n_qty" data-align="right">QTY</th>
                                        <th data-field="v_price" data-align="right">HARGA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } elseif ($laporan == 'exp_per_kategori') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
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
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=overbudget&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=notoverbudget&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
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
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="6">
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
                                <th data-field="n_quantity_nota" data-align="right">QTY FAKTUR</th>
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_supplier&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_item&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_supplier&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_item&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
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
                                        <th data-field="total" data-align="right">TOTAL</th>
                                        <th data-field="e_remark">KETERANGAN</th>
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_supplier&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="n_budgeting_qty" data-align="right">BUDGETING QTY</th>
                                        <th data-field="n_budgeting_rp" data-align="right">BUDGETING RP</th>
                                        <th data-field="n_realisasi_qty" data-align="right">REALISASI QTY</th>
                                        <th data-field="n_realisasi_rp" data-align="right">REALISASI RP</th>
                                        <th data-field="n_realisasi_persen" data-align="right">REALISASI %</th>
                                        <!-- <th data-field="v_price" data-align="right">HARGA</th> -->
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_item&i_status' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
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
                                        <th data-field="n_realisasi_persen" data-align="right">REALISASI %</th>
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_supplier&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_item&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="5">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_supplier' ?>" data-fixed-columns="true" data-fixed-number="5">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=per_item' ?>" data-fixed-columns="true" data-fixed-number="5">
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
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="6">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data?type=per_supplier'); ?>" data-fixed-columns="true" data-fixed-number="5">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data?type=per_item'); ?>" data-fixed-columns="true" data-fixed-number="5">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data?type=overbudget'); ?>" data-fixed-columns="true" data-fixed-number="3">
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
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data?type=notoverbudget'); ?>" data-fixed-columns="true" data-fixed-number="3">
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
                <?php } else if ($laporan == 'exp_makloon') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?type=credit&i_status=' . $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <!-- <th data-field="i_document">NO. DOKUMEN</th>
                                <th data-field="d_document">TGL. DOKUMEN</th> -->
                                <th data-field="i_faktur_supplier">NO. FAKTUR</th>
                                <th data-field="d_faktur_supplier">TGL. FAKTUR</th>
                                <th data-field="i_sj_supplier">NO. SJ. SUPPLIER</th>
                                <th data-field="d_sj_supplier">TGL. SJ. SUPPLIER</th>
                                <th data-field="kode_barang">KODE BARANG</th>
                                <th data-field="list_barang">LIST BARANG</th>
                                <th data-field="e_nama_kelompok">KATEGORI</th>
                                <th data-field="e_type_name">SUB KATEGORI</th>
                                <th data-field="e_type_makloon_name">JENIS MAKLOON</th>
                                <th data-field="i_coa">COA</th>
                                <th data-field="v_price" data-align="right">HARGA EXCLUDE (RP)</th>
                                <th data-field="n_quantity" data-align="right">QTY</th>
                                <th data-field="e_satuan_name">SATUAN</th>
                                <th data-field="v_subtotal" data-align="right">TOTAL</th>
                                <th data-field="v_diskon" data-align="right">DISKON</th>
                                <th data-field="v_dpp" data-align="right">DPP</th>
                                <th data-field="v_ppn" data-align="right">PPN</th>
                                <th data-field="v_pph" data-align="right">PPH</th>
                                <th data-field="hutang_dagang" data-align="right">HUTANG DAGANG</th>
                                <th data-field="status_pkp">STATUS PKP</th>
                            </tr>
                        </thead>
                    </table>
                    <!-- <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true" onclick="rebuild_table()">CREDIT</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false" onclick="rebuild_table()">CASH</button>
                        </li>
                    </ul> -->
                    <!--<div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data?type=cash'); ?>" data-fixed-columns="true" data-fixed-number="3">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="center">No</th>
                                        <th data-field="i_supplier">KODE SUPPLIER</th>
                                        <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                        <th data-field="i_sj_supplier">NO. SJ</th>
                                        <th data-field="d_sj_supplier">TGL. SJ</th>
                                        <th data-field="i_faktur_supplier">NO. FAKTUR</th>
                                        <th data-field="d_faktur_supplier">TGL. FAKTUR</th>
                                        <th data-field="i_material">KODE BARANG</th>
                                        <th data-field="e_material_name">LIST BARANG</th>
                                        <th data-field="e_nama_kelompok">KATEGORI</th>
                                        <th data-field="e_type_name">SUB KATEGORI</th>
                                        <th data-field="i_coa">COA</th>
                                        <th data-field="v_price" data-align="right">HARGA EXCLUDE (RP)</th>
                                        <th data-field="n_quantity" data-align="right">QTY</th>
                                        <th data-field="e_satuan_name">SATUAN</th>
                                        <th data-field="total" data-align="right">TOTAL</th>
                                        <th data-field="discount" data-align="right">DISKON</th>
                                        <th data-field="dpp" data-align="right">DPP</th>
                                        <th data-field="ppn" data-align="right">PPN</th>
                                        <th data-field="hutang_dagang" data-align="right">HUTANG DAGANG</th>
                                        <th data-field="bahan_baku" data-align="right">BAHAN BAKU</th>
                                        <th data-field="bahan_pembantu" data-align="right">BAHAN PEMBANTU</th>
                                        <th data-field="wip" data-align="right">BARANG WIP</th>
                                        <th data-field="lainnya" data-align="right">BIAYA LAINNYA</th>
                                    </tr>
                                </thead>
                            </table>
                        </div> -->
                    </div>
                <?php } else if ($laporan == 'exp_brgsup') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="tgl_terdaftar">TGL. TERDAFTAR</th>
                                <th data-field="tgl_update">TGL. UPDATE</th>
                                <th data-field="i_product_base">KODE BARANG</th>
                                <th data-field="e_product_basename">NAMA BARANG</th>
                                <th data-field="e_nama_group_barang">GROUP BARANG</th>
                                <th data-field="kategoribarang">KATEGORI BARANG</th>
                                <th data-field="status_produksi">STATUS BARANG</th>
                                <th data-field="status">STATUS</th>
                                <th data-field="e_supplier_name">PEMASOK</th>
                                <th data-field="v_price" data-align="right">HARGA BARANG</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_daftar_harga_beli') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_product_base">KODE BARANG</th>
                                <th data-field="e_product_basename">NAMA BARANG</th>
                                <th data-field="e_color_name">WARNA</th>
                                <th data-field="v_price" data-align="right">HARGA BELI</th>
                                <th data-field="e_brand_name">BRAND</th>
                                <th data-field="kategoribarang">KATEGORI BARANG</th>
                                <th data-field="subkategoribarang">SUBKATEGORI BARANG</th>
                                <th data-field="d_product_entry">TGL. DAFTAR</th>
                                <th data-field="f_status">STATUS</th>
                                <th data-field="e_status_produksi">STATUS BARANG</th>
                                <th data-field="i_supplier">KODE SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="n_stock">STOK</th>
                                <th data-field="e_supplier_group_name">GROUP SUPPLIER</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_realisasi_pembelian') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="e_area">AREA</th>
                                <th data-field="i_document_sp">NO. PERMINTAAN</th>
                                <th data-field="d_document_sp">TGL. PERMINTAAN</th>
                                <th data-field="i_document">NO. PEMBELIAN</th>
                                <th data-field="d_document">TGL. PEMBELIAN</th>
                                <th data-field="i_product_base">KODE BARANG</th>
                                <th data-field="e_product_basename">NAMA BARANG</th>
                                <th data-field="n_order" data-align="right">QTY PEMBELIAN</th>
                                <th data-field="i_document_do">NO. PENERIMAAN</th>
                                <th data-field="d_document_do">TGL. PENERIMAAN</th>
                                <th data-field="n_deliver" data-align="right">QTY PENERIMAAN</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_op_vs_btb_distributor') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="i_document_op">NO OP</th>
                                <th data-field="d_document_op">TGL OP</th>
                                <th data-field="i_document_btb">NO. BTB<br>(PENERIMAAN)</th>
                                <th data-field="d_document_btb">TGL. BTB<br>(PENERIMAAN)</th>
                                <th data-field="i_product_base">KODE BARANG</th>
                                <th data-field="e_product_basename">NAMA BARANG</th>
                                <th data-field="qty_op" data-align="right">QTY OP</th>
                                <th data-field="qty_btb">QTY BTB</th>
                                <th data-field="persen_pemenuhan_qty">PEMENUHAN %</th>
                                <th data-field="e_supplier_name" data-align="right">SUPPLIER</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_pembelian_detail') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">NO</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="i_op">NO. ORDER</th>
                                <th data-field="i_btb">NO. BTB</th>
                                <th data-field="d_btb">TGL. BTB</th>
                                <th data-field="i_do">NO. SJ SUPPLIER</th>
                                <th data-field="d_do">TGL. SJ SUPPLIER</th>
                                <th data-field="i_product">KODE BARANG</th>
                                <th data-field="e_product_name">NAMA BARANG</th>
                                <th data-field="n_do" data-align="right">QTY</th>
                                <th data-field="v_price" data-align="right">HARGA</th>
                                <th data-field="v_do" data-align="right">TOTAL</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_daftar_barang') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="d_daftar">TGL. DAFTAR</th>
                                <th data-field="i_product_base">KODE BARANG</th>
                                <th data-field="e_product_basename">NAMA BARANG</th>
                                <th data-field="e_nama_group_barang">KELOMPOK BARANG</th>
                                <th data-field="e_nama_kelompok">KATEGORI BARANG</th>
                                <th data-field="e_style_name">SERI BARANG</th>
                                <th data-field="e_color_name">MOTIF/WARNA BARANG</th>
                                <th data-field="e_status_produksi">STATUS BARANG</th>
                                <th data-field="f_sellable">STATUS SELLABLE</th>
                                <th data-field="f_buyable">STATUS BUYABLE</th>
                                <th data-field="f_pareto">PARETO</th>
                                <th data-field="f_status">STATUS</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_op_vs_do') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">NO</th>
                                <th data-field="i_product">KODE BARANG</th>
                                <th data-field="e_product_name">NAMA BARANG</th>
                                <th data-field="n_op" data-align="right">QTY OP</th>
                                <th data-field="v_op" data-align="right">TOTAL OP</th>
                                <th data-field="n_do" data-align="right">QTY DO</th>
                                <th data-field="v_do" data-align="right">TOTAL DO</th>
                                <th data-field="persen" data-align="right">PERSEN QTY</th>
                                <th data-field="persen" data-align="right">PERSEN RP</th>
                                <th data-field="e_supplier_name">SUPPLIER</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else if ($laporan == 'exp_rincian_pembelian') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_pembelian/cform/data') . '?i_status='. $i_status ?>" data-fixed-columns="true" data-fixed-number="3">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">NO</th>
                                <th data-field="i_nota_supplier" data-align="center">NO. FAKTUR SUPPLIER</th>
                                <th data-field="d_nota_supplier" data-align="center">TGL. FAKTUR SUPPLIER</th>
                                <th data-field="i_btb" data-align="center">NO. BTB</th>
                                <th data-field="d_btb" data-align="center">TGL. BTB</th>
                                <th data-field="i_sj_supplier" data-align="center">NO. SJ SUPPLIER</th>
                                <th data-field="d_sj_supplier" data-align="center">TGL. SJ SUPPLIER</th>
                                <th data-field="e_supplier_name">NAMA SUPPLIER</th>
                                <th data-field="i_product">KODE BARANG</th>
                                <th data-field="e_product_name">NAMA BARANG</th>
                                <th data-field="n_qty" data-align="right">QTY</th>
                                <th data-field="v_price" data-align="right">HARGA</th>
                                <th data-field="v_subtotal" data-align="right">JUMLAH</th>
                                <th data-field="v_discount" data-align="right">DISKON</th>
                                <th data-field="v_dpp" data-align="right">NILAI SETELAH DISKON</th>
                                <th data-field="v_dpp_lain" data-align="right">DPP LAIN</th>
                                <th data-field="v_ppn" data-align="right">PPN</th>
                                <th data-field="v_netto" data-align="right">TOTAL</th>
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

    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <!-- <script src="https://unpkg.com/tableexport.jquery.plugin/tableExport.min.js"></script> -->
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/fixed-columns/bootstrap-table-fixed-columns.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table-locale-all.min.js"></script>
    <!-- <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/export/bootstrap-table-export.min.js"></script> -->
    <script>
        function queryParams(params) {
            // params.search = 8;
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.i_supplier = '<?= $i_supplier; ?>';
            params.laporan = '<?= $laporan; ?>';
            return params
        }
        // your custom ajax request here
        // function ajaxRequest(params) {
        //     var url = 'https://examples.wenzhixin.net.cn/examples/bootstrap_table/data'
        //     $.get(url + '?' + $.param(params.data)).then(function(res) {
        //         params.success(res)
        //     })
        // }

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
