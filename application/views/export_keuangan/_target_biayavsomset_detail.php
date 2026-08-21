<!DOCTYPE html>
<html lang="en">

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
    </style>
</head>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?> <?= $e_area ?></h3>
                <h4><?= 'Periode : ' . format_bulan_tahun($d_from) . ' [s/d] ' . format_bulan_tahun($d_to); ?></h4>
            </div>
            <div class="card-body">
                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/target_biaya_vs_omset_detail_ajax'); ?>">
                    <thead>
                        <tr>
                            <th data-field="id">No</th>
                            <th data-field="i_coa">CoA</th>
                            <th data-field="e_coa_name">Nama CoA</th>
                            <th data-field="v_pv">Jumlah Biaya</th>
                        </tr>
                    </thead>
                </table>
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
        function queryParams(params) {
            
            params.id_area = '<?= $id_area; ?>';
            params.d_from = '<?= $d_from ?>';
            params.d_to = '<?= $d_to ?>';

            return params
        }
    </script>
</body>

</html>