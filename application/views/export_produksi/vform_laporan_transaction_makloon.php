<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="<?= base_url() . 'assets/bootstrap-5.1.3/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-icons/bootstrap-icons.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <style>
        .nowrap {
            white-space: nowrap !important;
        }
        .bootstrap-table .fixed-table-container .fixed-table-body  {
            height: auto !important;
        }
    </style>
</head>

<?php 
/* @$report_type string || null 
tipe laporan transaksi, product atau material
*/
?>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?></h3>
                <h4><?= 'Periode :'. format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4>
            </div>
            <div class="card-body">
                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url($folder.'/cform/data_transaction_makloon'); ?>" data-fixed-columns="false" data-fixed-number="1">
                    <thead>
                        <tr>
                            <th data-field="id" class="table-light" data-align="center">No</th>
                            <th data-align="left" class="table-light" data-field="jenis_transaksi">IN/OUT</th>
                            <th data-align="left" class="table-light" data-field="e_bagian_name">Bagian</th>
                            <th data-align="left" class="table-light" data-field="i_document">No. Dokumen</th>
                            <th data-align="left" class="table-light" data-field="d_document">Tgl. Dokumen</th>
                            <th data-align="left" class="table-light" data-field="i_document_om">No. OM</th>
                            <th data-align="left" class="table-light" data-field="i_referensi">No. Referensi</th>
                            <th data-align="left" class="table-light" data-field="i_sj_supplier">No. SJ Supplier</th>
                            <th data-align="left" class="table-light" data-field="d_sj_supplier">Tgl SJ Supplier</th>
                            <th data-align="left" class="table-light" data-field="bagian_tujuan">Pengirim / Penerima</th>
                            <th data-align="left" class="table-light" data-field="e_jenis_name">Jenis Barang</th>
                            <th data-align="left" class="table-light" data-field="e_remark">Keterangan</th>
                            <th data-align="left" class="table-light" data-field="i_product_base">Kode Barang</th>
                            <th data-align="left" class="table-light" data-field="e_product_basename">Nama Barang</th>
                            <th data-align="left" class="table-light" data-field="e_color_name">Warna</th>
                            <th data-align="left" class="table-light" data-field="e_size_name">Size</th>
                            <th data-align="left" class="table-light" data-field="e_remark_item">Keterangan (Item)</th>
                            <th data-align="right" class="table-light" data-field="n_quantity">Quantity</th>
                            <th data-align="left" class="table-light" data-field="e_satuan_name">Satuan</th>
                            <th data-align="left" class="table-light" data-field="e_alasan_name">Alasan (Retur)</th>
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
    </script>
</body>

</html>