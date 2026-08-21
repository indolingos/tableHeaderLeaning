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
    <style>
        .nowrap {
            white-space: nowrap !important;
        }

        .no-underline {
            text-decoration: none !important;
        }
    </style>
</head>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?></h3>
                <h4><?= 'Periode :'. format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to) ?></h4>
            </div>
            <div class="card-body">
                <ul class="nav nav nav-pills nav-justified" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="monthly-tab" onclick="rebuild_table('monthly');" data-tab="monthly" data-bs-toggle="pill" data-bs-target="#monthly" type="button" role="tab" aria-controls="monthly" aria-selected="false">MONTHLY</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="perunit-tab" onclick="rebuild_table('perunit');" data-tab="perunit" data-bs-toggle="pill" data-bs-target="#perunit" type="button" role="tab" aria-controls="perunit" aria-selected="false">UNIT</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="perkategoripenjualan-tab" onclick="rebuild_table('perkategoripenjualan');" data-tab="perkategoripenjualan" data-bs-toggle="pill" data-bs-target="#perkategoripenjualan" type="button" role="tab" aria-controls="perkategoripenjualan" aria-selected="false">KATEGORI PENJUALAN</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="persubkategori-tab" onclick="rebuild_table('persubkategori');" data-tab="persubkategori" data-bs-toggle="pill" data-bs-target="#persubkategori" type="button" role="tab" aria-controls="persubkategori" aria-selected="false">SUB KATEGORI</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="perbrand-tab" onclick="rebuild_table('perbrand');" data-tab="perbrand" data-bs-toggle="pill" data-bs-target="#perbrand" type="button" role="tab" aria-controls="perbrand" aria-selected="true">BRAND</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="monthly" role="tabpanel" aria-labelledby="monthly-tab">
                        <div class="table-responsive">
                            <table class="nowrap" data-locale="id-ID" id="table-monthly" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_ppic?report_type=monthly'); ?>" data-fixed-columns="true" data-fixed-number="2">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="left" class="p2">No</th>
                                        <th data-field="periode" data-align="left" class="p2">Periode</th>

                                        <th data-field="b" data-align="center" class="p2">Forecast Produksi</th>
                                        <th data-field="e" data-align="center" class="p2">Saldo Awal Unit</th>

                                        <th data-field="c1" class="p2" data-align="center">STB Pengadaan</th>
                                        <th data-field="c2" class="p2" data-align="center">Terima Retur Dari Pabrikan</th>
                                        <th data-field="c3" class="p2" data-align="center">Dari Finishing ke Unit Jahit</th>

                                        <th data-field="d" class="p2" data-align="center">Penerimaan Finishing</th>
                                        <th data-field="saldo_akhir_unit" class="p2" data-align="center">Sisa Stok Unit</th>
                                        <th data-field="n_adjustment" class="p2" data-align="center">Adjustment</th>
                                        <th data-field="c4_fc" class="p2" data-align="center">% Kirim Bahan Baku vs FC Produksi</th>

                                        <!-- <th data-field="keterangan" class="p2" data-align="center">Keterangan</th> -->
                                        <th data-field="d_c4" class="p2" data-align="center">% Terima Brg Jadi vs Kirim Bahan Baku</th>

                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="perunit" role="tabpanel" aria-labelledby="perunit-tab">
                        <div class="table-responsive">
                            <table class="nowrap" data-locale="id-ID" id="table-perunit" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_ppic?report_type=perunit'); ?>" data-fixed-columns="true" data-fixed-number="2">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="left" class="p2">No</th>
                                        <th data-field="e_bagian_name" data-align="left" class="p2">Nama Unit</th>

                                        <th data-field="e" data-align="center" class="p2">Saldo Awal <br> Unit</th>
                                        <!-- <th data-field="a" data-align="center" class="p2">FC Produksi <br> Pabrikan</th> -->
                                        <th data-field="b" data-align="center" class="p2">Uraian <br> FC Jahit</th>

                                        <th data-field="c1" class="p2" data-align="center">C1 Kirim <br> Bahan Baku Awal</th>
                                        <th data-field="c2" class="p2" data-align="center">C2 Terima <br> Retur BB</th>
                                        <th data-field="c3" class="p2" data-align="center">C3 Kirim <br> Retur BB</th>
                                        <th data-field="c4" class="p2" data-align="center">C4 Kirim <br> Bahan Baku</th>

                                        <th data-field="d" class="p2" data-align="center">D Terima <br> Barang Jadi</th>

                                        <th data-field="x" class="p2" data-align="center">X Kirim Retur <br> Untuk Diperbaiki</th>
                                        <th data-field="y" class="p2" data-align="center">Y terima Retur <br> (Hasil Perbaikan)</th>
                                        <th data-field="n_adjustment" class="p2" data-align="center">Adjustment</th>

                                        <!-- <th data-field="keterangan" class="p2" data-align="center">Keterangan</th> -->
                                        <!-- <th data-field="uraian_jahit_vs_fc_produksi" class="p2" data-align="center">% Uraian Jahit vs <br> FC Produksi</th> -->
                                        <th data-field="kirim_bahan_baku_vs_uraian_fc_jahit" class="p2" data-align="center">% Kirim Bahan Baku vs <br> Uraian FC Jahit</th>
                                        <th data-field="realisasi_hasil_jahit" class="p2" data-align="center">Realisasi <br> Hasil Jahit</th>
                                        <th data-field="retur_vs_realisasi" class="p2" data-align="center">Retur vs <br> Realisasi</th>

                                        <th data-field="saldo_akhir_unit" class="p2" data-align="center">F Saldo Akhir <br> Unit</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="perkategoripenjualan" role="tabpanel" aria-labelledby="perkategoripenjualan-tab">
                        <div class="table-responsive">
                            <table class="nowrap" data-locale="id-ID" id="table-perkategoripenjualan" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_ppic?report_type=perkategoripenjualan'); ?>" data-fixed-columns="true" data-fixed-number="2">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="left" class="p2">No</th>
                                        <th data-field="kategoripenjualan" data-align="left" class="p2">Kategori Penjualan</th>

                                        <th data-field="e" data-align="center" class="p2">Saldo Awal <br> Unit</th>
                                        <th data-field="a" data-align="center" class="p2">FC Produksi <br> Pabrikan</th>
                                        <th data-field="b" data-align="center" class="p2">Uraian <br> FC Jahit</th>

                                        <th data-field="c1" class="p2" data-align="center">C1 Kirim <br> Bahan Baku Awal</th>
                                        <th data-field="c2" class="p2" data-align="center">C2 Terima <br> Retur BB</th>
                                        <th data-field="c3" class="p2" data-align="center">C3 Kirim <br> Retur BB</th>
                                        <th data-field="c4" class="p2" data-align="center">C4 Kirim <br> Bahan Baku</th>

                                        <th data-field="d" class="p2" data-align="center">D Terima <br> Barang Jadi</th>

                                        <th data-field="x" class="p2" data-align="center">X Kirim Retur <br> Untuk Diperbaiki</th>
                                        <th data-field="y" class="p2" data-align="center">Y terima Retur <br> (Hasil Perbaikan)</th>
                                        <th data-field="n_adjustment" class="p2" data-align="center">Adjustment</th>

                                        <!-- <th data-field="keterangan" class="p2" data-align="center">Keterangan</th> -->
                                        <th data-field="uraian_jahit_vs_fc_produksi" class="p2" data-align="center">% Uraian Jahit vs <br> FC Produksi</th>
                                        <th data-field="kirim_bahan_baku_vs_uraian_fc_jahit" class="p2" data-align="center">% Kirim Bahan Baku vs <br> Uraian FC Jahit</th>
                                        <th data-field="realisasi_hasil_jahit" class="p2" data-align="center">Realisasi <br> Hasil Jahit</th>
                                        <th data-field="retur_vs_realisasi" class="p2" data-align="center">Retur vs <br> Realisasi</th>

                                        <th data-field="saldo_akhir_unit" class="p2" data-align="center">F Saldo Akhir <br> Unit</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="persubkategori" role="tabpanel" aria-labelledby="persubkategori-tab">
                        <div class="table-responsive">
                            <table class="nowrap" data-locale="id-ID" id="table-persubkategori" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_ppic?report_type=persubkategori'); ?>" data-fixed-columns="true" data-fixed-number="2">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="left" class="p2">No</th>
                                        <th data-field="subkategori" data-align="left" class="p2">Sub Kategori Produk</th>

                                        <th data-field="e" data-align="center" class="p2">Saldo Awal <br> Unit</th>
                                        <th data-field="a" data-align="center" class="p2">FC Produksi <br> Pabrikan</th>
                                        <th data-field="b" data-align="center" class="p2">Uraian <br> FC Jahit</th>

                                        <th data-field="c1" class="p2" data-align="center">C1 Kirim <br> Bahan Baku Awal</th>
                                        <th data-field="c2" class="p2" data-align="center">C2 Terima <br> Retur BB</th>
                                        <th data-field="c3" class="p2" data-align="center">C3 Kirim <br> Retur BB</th>
                                        <th data-field="c4" class="p2" data-align="center">C4 Kirim <br> Bahan Baku</th>

                                        <th data-field="d" class="p2" data-align="center">D Terima <br> Barang Jadi</th>

                                        <th data-field="x" class="p2" data-align="center">X Kirim Retur <br> Untuk Diperbaiki</th>
                                        <th data-field="y" class="p2" data-align="center">Y terima Retur <br> (Hasil Perbaikan)</th>
                                        <th data-field="n_adjustment" class="p2" data-align="center">Adjustment</th>

                                        <!-- <th data-field="keterangan" class="p2" data-align="center">Keterangan</th> -->
                                        <th data-field="uraian_jahit_vs_fc_produksi" class="p2" data-align="center">% Uraian Jahit vs <br> FC Produksi</th>
                                        <th data-field="kirim_bahan_baku_vs_uraian_fc_jahit" class="p2" data-align="center">% Kirim Bahan Baku vs <br> Uraian FC Jahit</th>
                                        <th data-field="realisasi_hasil_jahit" class="p2" data-align="center">Realisasi <br> Hasil Jahit</th>
                                        <th data-field="retur_vs_realisasi" class="p2" data-align="center">Retur vs <br> Realisasi</th>

                                        <th data-field="saldo_akhir_unit" class="p2" data-align="center">F Saldo Akhir <br> Unit</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="perbrand" role="tabpanel" aria-labelledby="perbrand-tab">
                        <div class="table-responsive">
                            <table class="nowrap" data-locale="id-ID" id="table-perbrand" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_ppic?report_type=perbrand'); ?>" data-fixed-columns="true" data-fixed-number="2">
                                <thead>
                                    <tr>
                                        <th data-field="id" data-align="left" class="p2">No</th>
                                        <th data-field="brand" data-align="left" class="p2">Brand</th>

                                        <th data-field="e" data-align="center" class="p2">Saldo Awal <br> Unit</th>
                                        <th data-field="a" data-align="center" class="p2">FC Produksi <br> Pabrikan</th>
                                        <th data-field="b" data-align="center" class="p2">Uraian <br> FC Jahit</th>

                                        <th data-field="c1" class="p2" data-align="center">C1 <br> Kirim Bahan Baku Awal</th>
                                        <th data-field="c2" class="p2" data-align="center">C2 <br> Terima Retur BB</th>
                                        <th data-field="c3" class="p2" data-align="center">C3 <br> Kirim Retur BB</th>
                                        <th data-field="c4" class="p2" data-align="center">C4 <br> Kirim Bahan Baku</th>

                                        <th data-field="d" class="p2" data-align="center">D Terima <br> Barang Jadi</th>

                                        <th data-field="x" class="p2" data-align="center">X Kirim Retur <br> Untuk Diperbaiki</th>
                                        <th data-field="y" class="p2" data-align="center">Y terima Retur <br> (Hasil Perbaikan)</th>
                                        <th data-field="n_adjustment" class="p2" data-align="center">Adjustment</th>

                                        <!-- <th data-field="keterangan" class="p2" data-align="center">Keterangan</th> -->
                                        <th data-field="uraian_jahit_vs_fc_produksi" class="p2" data-align="center">% Uraian Jahit vs <br> FC Produksi</th>
                                        <th data-field="kirim_bahan_baku_vs_uraian_fc_jahit" class="p2" data-align="center">% Kirim Bahan Baku vs <br> Uraian FC Jahit</th>
                                        <th data-field="realisasi_hasil_jahit" class="p2" data-align="center">Realisasi <br> Hasil Jahit</th>
                                        <th data-field="retur_vs_realisasi" class="p2" data-align="center">Retur vs <br> Realisasi</th>

                                        <th data-field="saldo_akhir_unit" class="p2" data-align="center">F Saldo Akhir <br> Unit</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-muted">
                <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
            </div>            
        </div>
    </div>

    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-fixed-columns.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-locale-all.min.js'; ?>"></script>    

    <script>
        let currentTab = null;
        let loadedTabs = {};

        $(document).ready(function () {
            currentTab = $('#pills-tab .nav-link.active').data('tab');

            // Langsung load tab pertama saat halaman dibuka
            initTable(currentTab);
            loadedTabs[currentTab] = true;

            // Baru load tab lain saat diklik
            $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
                let tab = $(e.target).data('tab');
                currentTab = tab;

                if (!loadedTabs[tab]) {
                    initTable(tab);
                    loadedTabs[tab] = true;
                }
            });
        });

        function initTable(tab) {
            let tableId = '#table-' + tab;
            $(tableId).bootstrapTable({
                locale: 'id-ID',
                queryParams: queryParams,
                silent: true
            });
        }

        function queryParams(params) {
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.laporan = '<?= $laporan; ?>';
            params.tabactive = currentTab;
            return params;
        }

        function rebuild_table(tab) {
            currentTab = tab;
            let tableId = '#table-' + tab;

            if (loadedTabs[tab]) {
                $(tableId).bootstrapTable('refresh', { silent: true });
            } else {
                initTable(tab);
                loadedTabs[tab] = true;
            }
        }
    </script>
</body>

</html>