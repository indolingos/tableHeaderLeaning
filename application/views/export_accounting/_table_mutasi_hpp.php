<?php $api_url = base_url($folder . '/cform/data'); ?>
<?php
$table_cutting = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                    <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                    <th rowspan="3" data-field="i_material">Kode Produk</th>
                    <th rowspan="3" data-field="e_material_name">Nama Produk</th>
                    <th rowspan="3" data-field="e_satuan_name">Satuan</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="2" class="text-center">Masuk</th>
                    <th colspan="4" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Dari<br/>Gudang</th>

                    <!-- KELUAR -->
                    <th colspan="2" class="text-center">Pengesetan</th>
                    <th colspan="2" class="text-center">Retur<br>Gudang</th>

                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- MASUK -->
                    <th class="text-center" data-field="masuk">QTY</th>
                    <th class="text-center" data-field="v_masuk">RP</th>

                    <!-- KELUAR -->
                    <th class="text-center" data-field="stb">QTY</th>
                    <th class="text-center" data-field="v_stb">RP</th>

                    <th class="text-center" data-field="k_retur">QTY</th>
                    <th class="text-center" data-field="v_k_retur">RP</th>

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;


$table_pengadaan = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                    <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                    <th rowspan="3" data-field="i_product_base">Kode Produk</th>
                    <th rowspan="3" data-field="e_product_basename">Nama Produk</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="4" class="text-center">Masuk</th>
                    <th colspan="6" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Adjustment</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Dari<br/>Pengesetan</th>
                    <th colspan="2" class="text-center">Retur<br/>Unit<br/>Jahit</th>

                    <!-- KELUAR -->
                    <th colspan="2" class="text-center">Unit<br/>Jahit</th>
                    <th colspan="2" class="text-center">Retur<br>Pengesetan</th>
                    <th colspan="2" class="text-center">Packing</th>
                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- MASUK -->
                    <th class="text-center" data-field="masuk_pengadaan">QTY</th>
                    <th class="text-center" data-field="v_masuk_pengadaan_hpp">RP</th>
                    <th class="text-center" data-field="retur_masuk_pengadaan">QTY</th>
                    <th class="text-center" data-field="">RP</th>

                    <!-- KELUAR -->
                    <th class="text-center" data-field="keluar_pengadaan">QTY</th>
                    <th class="text-center" data-field="">RP</th>
                    <th class="text-center" data-field="retur_keluar_pengadaan">QTY</th>
                    <th class="text-center" data-field="">RP</th>
                    <th class="text-center" data-field="keluar_pengadaan_packing">QTY</th>
                    <th class="text-center" data-field="">RP</th>

                    <!-- Adjustment -->
                    <th class="text-center" data-field="adjustment_jadi">QTY</th>
                    <th class="text-center" data-field="v_adjustment_jadi_hpp">RP</th>

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;

$table_pengadaan_aksesoris = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                    <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                    <th rowspan="3" data-field="i_product_base">Kode Produk</th>
                    <th rowspan="3" data-field="e_product_basename">Nama Produk</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="4" class="text-center">Masuk</th>
                    <th colspan="7" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Adjustment</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Dari<br/>Pengesetan</th>
                    <th colspan="2" class="text-center">Retur<br/>Unit<br/>Jahit</th>

                    <!-- KELUAR -->
                    <th colspan="3" class="text-center">Unit<br/>Jahit</th>
                    <th colspan="2" class="text-center">Retur<br>Pengesetan</th>
                    <th colspan="2" class="text-center">Packing</th>
                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- MASUK -->
                    <th class="text-center" data-field="masuk_pengadaan">QTY</th>
                    <th class="text-center" data-field="v_masuk_pengadaan_hpp">RP</th>
                    <th class="text-center" data-field="retur_masuk_pengadaan">QTY</th>
                    <th class="text-center" data-field="">RP</th>

                    <!-- KELUAR -->
                    <th class="text-center" data-field="keluar_pengadaan">QTY</th>
                    <th class="text-center" data-field="v_keluar_pengadaan_hpp">RP</th>
                    <th class="text-center" data-field="v_keluar_pengadaan_acc_hpp">RP
                        <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
                            class="btn btn-default" data-container="body" data-toggle="popover" 
                            data-placement="bottom" title="Nilai Aksesoris Jahit">
                        </i>
                    </th>
                    <th class="text-center" data-field="retur_keluar_pengadaan">QTY</th>
                    <th class="text-center" data-field="">RP</th>
                    <th class="text-center" data-field="keluar_pengadaan_packing">QTY</th>
                    <th class="text-center" data-field="">RP</th>

                    <!-- Adjustment -->
                    <th class="text-center" data-field="adjustment_jadi">QTY</th>
                    <th class="text-center" data-field="v_adjustment_jadi_hpp">RP</th>

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;

$table_unit_jahit = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>                    
                    <th rowspan="3" data-field="i_product_base">Kode Produk</th>
                    <th rowspan="3" data-field="e_product_basename">Nama Produk</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="6" class="text-center">Masuk</th>
                    <th colspan="6" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Adjustment</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Dari<br/>Pengadaan</th>
                    <th colspan="2" class="text-center">Dari<br/>Pengadaan<br/>(Retur BB)</th>
                    <th colspan="2" class="text-center">Retur<br/>Finishing</th>

                    <!-- KELUAR -->
                    <th colspan="2" class="text-center">Kirim<br/>Finishing</th>
                    <th colspan="2" class="text-center">Retur<br>WIP<br/>(Repair)</th>
                    <th colspan="2" class="text-center">Retur<br>Pengadaan</th>

                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- MASUK -->
                    <th class="text-center" data-field="masuk_unit_jahit">QTY</th>
                    <th class="text-center" data-field="v_masuk_unit_jahit_hpp">RP</th>
                    <th class="text-center" data-field="retur_dari_pengadaan">QTY</th>
                    <th class="text-center" data-field="v_retur_dari_pengadaan_hpp">RP</th>
                    <th class="text-center" data-field="retur_dari_finishing">QTY</th>
                    <th class="text-center" data-field="v_retur_dari_finishing_hpp">RP</th>

                    <!-- KELUAR -->
                    <th class="text-center" data-field="keluar_unit_jahit">QTY</th>
                    <th class="text-center" data-field="v_keluar_unit_jahit_hpp">RP</th>
                    <th class="text-center" data-field="retur_wip">QTY</th>
                    <th class="text-center" data-field="v_retur_wip_hpp">RP</th>
                    <th class="text-center" data-field="retur_pengadaan">QTY</th>
                    <th class="text-center" data-field="v_retur_pengadaan_hpp">RP</th>

                    <!-- Adjustment -->
                    <th class="text-center" data-field="adjustment">QTY</th>
                    <th class="text-center" data-field="v_adjustment">RP</th>

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;

$table_pengesetan = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                    <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                    <th rowspan="3" data-field="i_panel">Nama Panel</th>
                    <th rowspan="3" data-field="bagian">Bagian Panel</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="8" class="text-center">Masuk</th>
                    <th colspan="4" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Adjustment</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Dari<br/>Cutting</th>
                    <th colspan="2" class="text-center">Dari<br/>Cutting Pabrikan</th>
                    <th colspan="2" class="text-center">Dari<br/>Retur Pengadaan</th>
                    <th colspan="2" class="text-center">Dari<br/>Makloon Pengesetan</th>
                    <!-- <th colspan="2" class="text-center">Dari<br/>Makloon Pengesetan</th> -->

                    <!-- KELUAR -->
                    <th colspan="2" class="text-center">Pengadaan<br/>Pabrikan</th>
                    <th colspan="2" class="text-center">Makloon</th>

                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- MASUK -->
                    <th class="text-center" data-field="masuk1">QTY</th>
                    <th class="text-center" data-field="v_masuk1">RP</th>
                    <th class="text-center" data-field="masuk2">QTY</th>
                    <th class="text-center" data-field="v_masuk2">RP</th>
                    <th class="text-center" data-field="masuk3">QTY</th>
                    <th class="text-center" data-field="v_masuk3">RP</th>

                    <th class="text-center" data-field="masuk3">QTY</th>
                    <th class="text-center" data-field="v_masuk3">RP</th>
                    <!-- <th class="text-center" data-field="masuk4">QTY</th>
                    <th class="text-center" data-field="v_masuk4">RP</th> -->

                    <!-- KELUAR -->
                    <th class="text-center" data-field="keluar1">QTY</th>
                    <th class="text-center" data-field="v_keluar1">RP</th>
                    <th class="text-center" data-field="keluar2">QTY</th>
                    <th class="text-center" data-field="v_keluar2">RP</th>

                    <!-- Adjustment -->
                    <th class="text-center" data-field="adjustment">QTY</th>
                    <th class="text-center" data-field="v_adjustment">RP</th>

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;

$table_finishing = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                    <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                    <th rowspan="3" data-field="i_product_base">Kode Barang</th>
                    <th rowspan="3" data-field="e_product_basename">Nama Barang</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="6" class="text-center">Masuk</th>
                    <th colspan="7" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Adjustment</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Dari<br/>Jahit</th>
                    <th colspan="2" class="text-center">Dari<br/>Packing (Retur)</th>
                    <th colspan="2" class="text-center">Dari<br/>Makloon</th>
                    
                    <!-- KELUAR -->
                    <th colspan="3" class="text-center">Packing</th>
                    <th colspan="2" class="text-center">Retur Ke Jahit</th>
                    <th colspan="2" class="text-center">Makloon</th>
                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- MASUK -->
                    <th class="text-center" data-field="masuk1">QTY</th>
                    <th class="text-center" data-field="v_masuk1">RP</th>
                    <th class="text-center" data-field="masuk2">QTY</th>
                    <th class="text-center" data-field="v_masuk2">RP</th>
                    <th class="text-center" data-field="masuk3">QTY</th>
                    <th class="text-center" data-field="v_masuk3">RP</th>

                    <!-- KELUAR -->
                    <th class="text-center" data-field="keluar1">QTY</th>
                    <th class="text-center" data-field="v_keluar1">RP</th>
                    <th class="text-center" data-field="v_keluar_qc_acc">RP</th>
                    <th class="text-center" data-field="keluar2">QTY</th>
                    <th class="text-center" data-field="v_keluar2">RP</th>
                    <th class="text-center" data-field="keluar3">QTY</th>
                    <th class="text-center" data-field="v_keluar3">RP</th>

                    <!-- Adjustment -->
                    <th class="text-center" data-field="adjustment">QTY</th>
                    <th class="text-center" data-field="v_adjustment">RP</th>

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;

$table_finishing_aksesoris = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                    <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                    <th rowspan="3" data-field="i_product_base">Kode Barang</th>
                    <th rowspan="3" data-field="e_product_basename">Nama Barang</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="6" class="text-center">Masuk</th>
                    <th colspan="7" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Adjustment</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Dari<br/>Jahit</th>
                    <th colspan="2" class="text-center">Dari<br/>Packing (Retur)</th>
                    <th colspan="2" class="text-center">Dari<br/>Makloon</th>
                    
                    <!-- KELUAR -->
                    <th colspan="3" class="text-center">Packing</th>
                    <th colspan="2" class="text-center">Retur Ke Jahit</th>
                    <th colspan="2" class="text-center">Makloon</th>

                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- MASUK -->
                    <th class="text-center" data-field="masuk1">QTY</th>
                    <th class="text-center" data-field="v_masuk1">RP</th>
                    <th class="text-center" data-field="masuk2">QTY</th>
                    <th class="text-center" data-field="v_masuk2">RP</th>
                    <th class="text-center" data-field="masuk3">QTY</th>
                    <th class="text-center" data-field="v_masuk3">RP</th>

                    <!-- KELUAR -->
                    <th class="text-center" data-field="keluar1">QTY</th>
                    <th class="text-center" data-field="v_keluar1">RP</th>
                    <th class="text-center" data-field="v_keluar_qc_acc">RP
                        <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
                            class="btn btn-default" data-container="body" data-toggle="popover" 
                            data-placement="bottom" title="Nilai Aksesoris Packing">
                        </i>
                    </th>
                    <th class="text-center" data-field="keluar2">QTY</th>
                    <th class="text-center" data-field="v_keluar2">RP</th>
                    <th class="text-center" data-field="keluar3">QTY</th>
                    <th class="text-center" data-field="v_keluar3">RP</th>

                    <!-- Adjustment -->
                    <th class="text-center" data-field="adjustment">QTY</th>
                    <th class="text-center" data-field="v_adjustment">RP</th>

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;

$table_unit_packing = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                    <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                    <th rowspan="3" data-field="i_product_base">Kode Produk</th>
                    <th rowspan="3" data-field="e_product_basename">Nama Produk</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="14" class="text-center">Masuk</th>
                    <th colspan="12" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Adjustment</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Dari<br/>Finishing<br/>(Bagus)</th>
                    <th colspan="2" class="text-center">Dari<br/>Finishing<br/>(Perbaikan)</th>
                    <th colspan="2" class="text-center">Dari<br/>Pengadaan<br/>(Bagus)</th>
                    <th colspan="2" class="text-center">Dari<br/>Pengadaan<br/>(Perbaikan)</th>
                    <th colspan="2" class="text-center">Retur<br/>Gd Jadi</th>
                    <th colspan="2" class="text-center">Dari<br/>Makloon</th>
                    <th colspan="2" class="text-center">Konversi<br/>Repair</th>

                    <!-- KELUAR -->
                    <th colspan="2" class="text-center">Ke<br/>Gd Jadi<br/>(Bagus)</th>
                    <th colspan="2" class="text-center">Ke<br/>Gd Jadi<br/>(Perbaikan)</th>
                    <th colspan="2" class="text-center">Retur<br>Finishing<br/>(Bagus)</th>
                    <th colspan="2" class="text-center">Retur<br>Finishing<br/>(Perbaikan)</th>
                    <th colspan="2" class="text-center">Ke<br/>Makloon</th>
                    <th colspan="2" class="text-center">Konversi<br/>Bagus</th>

                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- MASUK -->
                    <th class="text-center" data-field="masuk1">QTY</th>
                    <th class="text-center" data-field="v_masuk1">RP</th>
                    <th class="text-center" data-field="masuk1_perbaikan">QTY</th>
                    <th class="text-center" data-field="v_masuk1_perbaikan">RP</th>
                    <th class="text-center" data-field="masuk2">QTY</th>
                    <th class="text-center" data-field="v_masuk2">RP</th>
                    <th class="text-center" data-field="masuk2_perbaikan">QTY</th>
                    <th class="text-center" data-field="v_masuk2_perbaikan">RP</th>
                    <th class="text-center" data-field="masuk3">QTY</th>
                    <th class="text-center" data-field="v_masuk3">RP</th>
                    <th class="text-center" data-field="masuk4">QTY</th>
                    <th class="text-center" data-field="v_masuk4">RP</th>
                    <th class="text-center" data-field="masuk5">QTY</th>
                    <th class="text-center" data-field="v_masuk5">RP</th>

                    <!-- KELUAR -->
                    <th class="text-center" data-field="keluar1">QTY</th>
                    <th class="text-center" data-field="v_keluar1">RP</th>
                    <th class="text-center" data-field="keluar1_perbaikan">QTY</th>
                    <th class="text-center" data-field="v_keluar1_perbaikan">RP</th>
                    <th class="text-center" data-field="keluar2">QTY</th>
                    <th class="text-center" data-field="v_keluar2">RP</th>
                    <th class="text-center" data-field="keluar_perbaikan">QTY</th>
                    <th class="text-center" data-field="v_keluar_perbaikan">RP</th>
                    <th class="text-center" data-field="keluar3">QTY</th>
                    <th class="text-center" data-field="v_keluar3">RP</th>
                    <th class="text-center" data-field="keluar4">QTY</th>
                    <th class="text-center" data-field="v_keluar4">RP</th>
                    
                    <!-- Adjustment -->
                    <th class="text-center" data-field="adjustment">QTY</th>
                    <th class="text-center" data-field="v_adjustment">RP</th>

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;

$table_gudang_jadi = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                    <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                    <th rowspan="3" data-field="i_product_base">Kode Produk</th>
                    <th rowspan="3" data-field="e_product_basename">Nama Produk</th>
                    <th rowspan="3" data-field="e_color_name">Warna/Motif</th>
                    <th rowspan="3" data-field="e_size_name">Size</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="12" class="text-center">Masuk</th>
                    <th colspan="10" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Adjustment</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Dari<br/>Packing</th>
                    <th colspan="2" class="text-center">Dari<br/>Finishing</th>
                    <th colspan="2" class="text-center">Retur<br/>Toko/<br/>Distributor</th>
                    <th colspan="2" class="text-center">Dari<br/>Pembelian</th>
                    <th colspan="2" class="text-center">Retur<br/>Dari<br/>Cabang</th>
                    <th colspan="2" class="text-center">Konversi<br/>Stock</th>

                    <!-- KELUAR -->
                    <th colspan="2" class="text-center">Ke<br/>Pelanggan</th>
                    <th colspan="2" class="text-center">Retur<br>Packing</th>
                    <th colspan="2" class="text-center">Retur<br>Supplier</th>
                    <th colspan="2" class="text-center">Ke<br>Cabang</th>
                    <th colspan="2" class="text-center">Konversi<br/>Stock</th>

                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- MASUK -->
                    <th class="text-center" data-field="masuk_gudang_jadi_packing">QTY</th>
                        <th class="text-center" data-field="v_masuk_gudang_jadi_packing_hpp">RP</th>
                    <th class="text-center" data-field="masuk_gudang_jadi_finishing">QTY</th>
                        <th class="text-center" data-field="v_masuk_gudang_jadi_finishing_hpp">RP</th>
                    <th class="text-center" data-field="bbm_retur">QTY</th>
                        <th class="text-center" data-field="v_bbm_retur_hpp">RP</th>
                    <th class="text-center" data-field="btb_distributor">QTY</th>
                        <th class="text-center" data-field="v_btb_distributor_hpp">RP</th>
                    <th class="text-center" data-field="pb">QTY</th>
                        <th class="text-center" data-field="v_pb_hpp">RP</th>
                    <th class="text-center" data-field="konversi_stock_in">QTY</th>
                        <th class="text-center" data-field="v_konversi_stock_in_hpp">RP</th>

                    <!-- KELUAR -->
                    <th class="text-center" data-field="sj">QTY</th>
                        <th class="text-center" data-field="v_sj_hpp">RP</th>
                    <th class="text-center" data-field="retur_gudang_jadi">QTY</th>
                        <th class="text-center" data-field="v_retur_gudang_jadi_hpp">RP</th>
                    <th class="text-center" data-field="retur_pembelian">QTY</th>
                        <th class="text-center" data-field="v_retur_pembelian_hpp">RP</th>
                    <th class="text-center" data-field="sjp">QTY</th>
                        <th class="text-center" data-field="v_sjp_hpp">RP</th>
                    <th class="text-center" data-field="konversi_stock_out">QTY</th>
                        <th class="text-center" data-field="v_konversi_stock_out_hpp">RP</th>

                    <!-- Adjustment -->
                    <th class="text-center" data-field="adjustment">QTY</th>
                    <th class="text-center" data-field="v_adjustment">RP</th>

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;

$table_gudang_bahan_baku_pembantu = <<<HTML
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" 
            data-url="$api_url" data-fixed-columns="true" data-fixed-number="4">
            <thead>
                <tr>
                    <th rowspan="3" class="text-center" data-field="id" data-align="center">No</th>
                    <!-- <th rowspan="3" class="text-center" data-field="i_periode">Periode</th> -->
                    <th rowspan="3" data-field="i_material">Kode Produk</th>
                    <th rowspan="3" data-field="e_material_name">Nama Produk</th>
                    <th rowspan="3" class="text-center" data-field="v_price">Harga</th>
                    <th rowspan="3" class="text-center" data-field="n_discount">Diskon<br/>(%)</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Awal</th>
                    <th colspan="18" class="text-center">Masuk</th>
                    <th colspan="16" class="text-center">Keluar</th>
                    <th colspan="2" rowspan="2" class="text-center">Adjustment</th>
                    <th colspan="2" rowspan="2" class="text-center">Saldo Akhir</th>
                </tr>

                <tr>
                    <!-- MASUK -->
                    <th colspan="2" class="text-center">Pembelian</th>
                    <th colspan="2" class="text-center">Makloon</th>
                    <th colspan="2" class="text-center">Proses<br/>Internal</th>
                    <th colspan="2" class="text-center">Gudang<br/>Lain</th>
                    <th colspan="2" class="text-center">Retur<br/>Penjualan</th>
                    <th colspan="2" class="text-center">Gudang<br/>Tekstil</th>
                    <th colspan="2" class="text-center">Retur<br/>Pengadaan/<br/>Finishing</th>
                    <th colspan="2" class="text-center">Cutting</th>
                    <th colspan="2" class="text-center">Konversi<br/>Barcode</th>

                    <!-- KELUAR -->
                    <th colspan="2" class="text-center">Retur<br/>Supplier</th>
                    <th colspan="2" class="text-center">Makloon</th>
                    <th colspan="2" class="text-center">Proses<br>Internal</th>
                    <th colspan="2" class="text-center">Gudang<br>Lain</th>
                    <th colspan="2" class="text-center">Pelanggan</th>
                    <th colspan="2" class="text-center">Cutting</th>
                    <th colspan="2" class="text-center">Konversi<br/>Barcode</th>
                    <th colspan="2" class="text-center">Penggunaan<br/>Material</th>

                </tr>

                <tr>
                    <!-- SALDO AWAL -->
                    <th class="text-center" data-field="sawal">QTY</th>
                    <th class="text-center" data-field="v_sawal">RP</th>

                    <!-- masuk -->
                    <th class="text-center" data-field="pembelian">QTY</th>
                    <th class="text-center" data-field="v_pembelian_hpp">Rp</th>
                    <th class="text-center" data-field="masuk_makloon">QTY</th>
                    <th class="text-center" data-field="v_masuk_makloon_hpp">Rp</th>
                    <th class="text-center" data-field="masuk_proses_internal">QTY</th>
                    <th class="text-center" data-field="v_masuk_proses_internal_hpp">Rp</th>
                    <th class="text-center" data-field="masuk_material">QTY</th>
                    <th class="text-center" data-field="v_masuk_material_hpp">Rp</th>
                    <th class="text-center" data-field="bbm_retur">QTY</th>
                    <th class="text-center" data-field="v_bbm_retur_hpp">Rp</th>
                    <th class="text-center" data-field="penerimaan_grey">QTY</th>
                    <th class="text-center" data-field="v_penerimaan_grey_hpp">Rp</th>
                    <th class="text-center" data-field="retur_gudang">QTY</th>
                    <th class="text-center" data-field="v_retur_gudang_hpp">Rp</th>
                    <th class="text-center" data-field="masuk_konversi">QTY</th>
                    <th class="text-center" data-field="v_masuk_konversi_hpp">Rp</th>
                    <th class="text-center" data-field="masuk_cutting">QTY</th>
                    <th class="text-center" data-field="v_masuk_cutting_hpp">Rp</th>

                    <!-- Keluar -->
                    <th class="text-center" data-field="retur_supplier">QTY</th>
                    <th class="text-center" data-field="v_retur_supplier_hpp">Rp</th>
                    <th class="text-center" data-field="keluar_makloon">QTY</th>
                    <th class="text-center" data-field="v_keluar_makloon_hpp">Rp</th>
                    <th class="text-center" data-field="keluar_internal_proses">QTY</th>
                    <th class="text-center" data-field="v_keluar_internal_proses_hpp">Rp</th>
                    <th class="text-center" data-field="stb_material">QTY</th>
                    <th class="text-center" data-field="v_stb_material_hpp">Rp</th>
                    <th class="text-center" data-field="sj">QTY</th>
                    <th class="text-center" data-field="v_sj_hpp">Rp</th>
                    <th class="text-center" data-field="stb_material_cutting">QTY</th>
                    <th class="text-center" data-field="v_stb_material_cutting_hpp">Rp</th>
                    <th class="text-center" data-field="keluar_konversi">QTY</th>
                    <th class="text-center" data-field="v_keluar_konversi_hpp">Rp</th>
                    <th class="text-center" data-field="stb_sparepart">QTY</th>
                    <th class="text-center" data-field="v_stb_sparepart_hpp">Rp</th>                    

                    <!-- Adjustment -->
                    <th class="text-center" data-field="adjustment">QTY</th>
                    <th class="text-center" data-field="v_adjustment_hpp">Rp</th>   

                    <!-- Saldo akhir -->
                    <th class="text-center" data-field="sahir">QTY</th>
                    <th class="text-center" data-field="v_sahir">RP</th>
                </tr>
            </thead>
        </table>
    HTML;

?>

<?php
if (@$i_type_group == '') {
    echo 'Invalid Parameter';
    die();
}

$table = '';
/** table mutasi berdasarkan i_type_group */
switch ($i_type_group) {
    case $this->I_TYPE_CUTTING:
        $table = @$table_cutting;
        break;
    case $this->I_TYPE_PENGADAAN:
        $table = @$table_pengadaan_aksesoris;
        break;
    case $this->I_TYPE_PENGESETAN:
        $table = @$table_pengesetan;
        break;
    case $this->I_TYPE_UNIT_JAHIT:
        $table = @$table_unit_jahit;
        break;
    case $this->I_TYPE_FINISHING:
        $table = @$table_finishing_aksesoris;
        break;
    case $this->I_TYPE_UNIT_PACKING:
        $table = @$table_unit_packing;
        break;
    case $this->I_TYPE_GUDANG_JADI:
        $table = @$table_gudang_jadi;
        break;
    case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU:
        $table = @$table_gudang_bahan_baku_pembantu;
        break;
    default:
        break;
}

echo $table;
?>