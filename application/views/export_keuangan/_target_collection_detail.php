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
                <h3><?= $title; ?></h3>
                <?php $text = ''; 
                $_bulan = format_bulan($periode);
                $_bulan = substr($_bulan, 2);
                $text = 'Periode :'. $_bulan;
                ?>
                <h4><?= $text ?></h4>
            </div>
            <div class="card-body">
                <?php if ($type == 'nota') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/target_collection_detail_ajax'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="3" class="text-center">No.</th>
                                <th data-field="e_area" rowspan="3" class="text-left">Area</th>
                                <th data-field="e_customer_name" rowspan="3" class="text-left">Customer</th>
                                <th data-field="d_document" rowspan="3" class="text-left">Tgl Nota</th>
                                <th data-field="i_document" rowspan="3" class="text-left">No. Nota</th>
                                <th data-field="v_target" rowspan="3" class="text-center">Target</th>
                                <th data-field="v_belum_bayar" rowspan="3" class="text-center">Belum Bayar</th>
                                <th colspan="6" class="text-center">Realisasi</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-center">Tidak Telat</th>
                                <th colspan="2" class="text-center">Telat</th>
                                <th colspan="2" class="text-center">Total</th>
                            </tr>
                            <tr>
                                <th data-field="v_bayar" class="text-center">Jumlah</th>
                                <th data-field="n_persen_bayar" class="text-center">Persen</th>
                                <th data-field="v_bayar_telat" class="text-center">Jumlah</th>
                                <th data-field="n_persen_bayar_telat" class="text-center">Persen</th>
                                <th data-field="v_total" class="text-center">Jumlah</th>
                                <th data-field="n_persen_total" class="text-center">Persen</th>
                            </tr>
                        </thead>
                    </table>
                <?php } else { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/target_collection_detail_ajax'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" rowspan="3" class="text-center">No.</th>
                                <th data-field="e_area" rowspan="3" class="text-left">Area</th>
                                <th data-field="e_sales" rowspan="3" class="text-left">Sales</th>
                                <th data-field="v_target" rowspan="3" class="text-center">Target</th>
                                <th data-field="v_belum_bayar" rowspan="3" class="text-center">Belum Bayar</th>
                                <th colspan="6" class="text-center">Realisasi</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-center">Tidak Telat</th>
                                <th colspan="2" class="text-center">Telat</th>
                                <th colspan="2" class="text-center">Total</th>
                            </tr>
                            <tr>
                                <th data-field="v_bayar" class="text-center">Jumlah</th>
                                <th data-field="n_persen_bayar" class="text-center">Persen</th>
                                <th data-field="v_bayar_telat" class="text-center">Jumlah</th>
                                <th data-field="n_persen_bayar_telat" class="text-center">Persen</th>
                                <th data-field="v_total" class="text-center">Jumlah</th>
                                <th data-field="n_persen_total" class="text-center">Persen</th>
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

    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-fixed-columns.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-locale-all.min.js'; ?>"></script>    

    <script>
        function queryParams(params) {
            // params.search = 8;
            params.id_area = '<?= $id_area; ?>';
            params.periode = '<?= $periode ?>';
            params.type = '<?= $type ?>';

            console.log(params);
            return params
        }
    </script>
</body>

</html>