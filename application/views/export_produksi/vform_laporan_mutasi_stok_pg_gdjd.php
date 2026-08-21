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
            <ul class="nav nav-pills nav-justified mb-3" id="tab-periode" role="tablist">
                <?php
                $start = new DateTime($d_from);
                $end = new DateTime($d_to);
                
                $end->modify('last day of this month');
                
                $interval = new DateInterval('P1M');
                $period = new DatePeriod($start, $interval, $end);
                
                $first = true;
                
                foreach ($period as $date) {
                    $monthName = $date->format('F Y'); // Contoh: "January 2025"
                    $monthId = $date->format('Ym');   // Format: "202501"
                ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $first ? 'active' : '' ?>" 
                            data-month="<?= $monthId ?>"
                            onclick="rebuild_table('<?= $monthId ?>')">
                        <?= $monthName ?>
                    </button>
                </li>
                <?php
                    $first = false;
                }
                ?>
            </ul>
                <div class="table-responsive">
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="4">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center" rowspan="2" class="table-light">No</th>
                                <th data-field="i_product_base" data-align="left" rowspan="2" class="table-light">Kode</th>
                                <th data-field="e_product_basename" data-align="left" rowspan="2" class="table-light">Nama Barang</th>
                                <th data-field="e_color_name" data-align="left" rowspan="2" class="table-light">Warna</th>
                                <th data-field="e_size_name" data-align="left" rowspan="2" class="table-light">Size</th>
                                <th data-field="i_satuan_code" data-align="left" rowspan="2" class="table-light">Satuan</th>
                                <th data-align="center" colspan="4" class="table-info">Pengadaan</th>
                                <th data-align="center" colspan="4" class="table-primary">Jahit</th>
                                <th data-align="center" colspan="4" class="table-success">Finishing</th>
                                <th data-align="center" colspan="4" class="table-warning">Packing</th>
                                <th data-align="center" colspan="4" class="table-danger">Gudang Jadi</th>
                            </tr>
                            <tr>
                                <th data-field="saldoawal_pengadaan" class="table-info" data-align="center">Saldo Awal</th>
                                <th data-field="masuk_pengadaan" class="table-info" data-align="center">Masuk</th>
                                <th data-field="keluar_pengadaan" class="table-info" data-align="center">Keluar</th>
                                <th data-field="saldoakhir_pengadaan" class="table-info" data-align="center">Saldo Akhir</th>
    
                                <th data-field="saldoawal_jahit" class="table-primary" data-align="center">Saldo Awal</th>
                                <th data-field="masuk_jahit" class="table-primary" data-align="center">Masuk</th>
                                <th data-field="keluar_jahit" class="table-primary" data-align="center">Keluar</th>
                                <th data-field="saldoakhir_jahit" class="table-primary" data-align="center">Saldo Akhir</th>
    
                                <th data-field="saldoawal_finishing" class="table-success" data-align="center">Saldo Awal</th>
                                <th data-field="masuk_finishing" class="table-success" data-align="center">Masuk</th>
                                <th data-field="keluar_finishing" class="table-success" data-align="center">Keluar</th>
                                <th data-field="saldoakhir_finishing" class="table-success" data-align="center">Saldo Akhir</th>
    
                                <th data-field="saldoawal_packing" class="table-warning" data-align="center">Saldo Awal</th>
                                <th data-field="masuk_packing" class="table-warning" data-align="center">Masuk</th>
                                <th data-field="keluar_packing" class="table-warning" data-align="center">Keluar</th>
                                <th data-field="saldoakhir_packing" class="table-warning" data-align="center">Saldo Akhir</th>
    
                                <th data-field="saldoawal_gdjd" class="table-danger" data-align="center">Saldo Awal</th>
                                <th data-field="masuk_gdjd" class="table-danger" data-align="center">Masuk</th>
                                <th data-field="keluar_gdjd" class="table-danger" data-align="center">Keluar</th>
                                <th data-field="saldoakhir_gdjd" class="table-danger" data-align="center">Saldo Akhir</th>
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

    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-fixed-columns.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-locale-all.min.js'; ?>"></script>    

    <script>
        var currentPeriode = '<?= (new DateTime($d_from))->format("Ym") ?>'; // Set default

        function queryParams(params) {
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.i_bagian = '<?= $i_bagian; ?>';
            params.laporan = '<?= $laporan; ?>';
            params.check = '<?= $check; ?>';
            params.filter_packing = '<?= $filter_packing; ?>';
            params.filter_cutting = '<?= $filter_cutting; ?>';
            params.periode = currentPeriode;
            return params
        }

        function rebuild_table(periode) {
            currentPeriode = periode;

            // Dapatkan tab yang aktif
            $('#tab-periode .nav-link').removeClass('active');
            $(`#tab-periode button[data-month="${periode}"]`).addClass('active');

            // Refresh atau rebuild tabel
            $('table').bootstrapTable('refresh', {
                silent: true // opsional, untuk tidak menampilkan loading spinner saat refresh
            });
        }
    </script>
</body>

</html>