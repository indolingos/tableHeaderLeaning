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
                <h4><?= $i_document ?></h4>
            </div>
            <div class="card-body">
                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_keuangan/cform/kreditnotaretur_detail_ajax'); ?>" data-fixed-columns="true" data-fixed-number="2">
                    <thead>
                        <tr>
                            <th data-field="id">No</th>
                            <th data-field="i_product_base">Kode Barang</th>
                            <th data-field="e_product_basename">Nama Barang</th>
                            <th data-field="n_diskon1">Disc 1</th>
                            <th data-field="n_diskon2">Disc 2</th>
                            <th data-field="n_diskon3">Disc 3</th>
                            <th data-field="n_quantity">Qty</th>
                            <th data-field="v_price">Harga</th>
                            <th data-field="i_pajak">Nomor Pajak</th>
                            <th data-field="d_pajak">Tanggal Pajak</th>
                            <th data-field="e_remark">Keterangan</th>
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
            
            params.id_bbm = '<?= $id_bbm; ?>';

            return params
        }
    </script>
</body>

</html>