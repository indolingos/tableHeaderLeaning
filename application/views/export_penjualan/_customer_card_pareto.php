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
            </div>
            <div class="card-body">
                <table class="nowrap" data-locale="id-ID" data-toggle="table" 
                        data-height="600" data-search="true" 
                        data-side-pagination="server" data-pagination="true" 
                        data-page-list="[10, 25, 50, 100, all]" 
                        data-query-params="queryParams" 
                        data-url="<?= base_url($folder . '/cform/data'); ?>" 
                        data-fixed-columns="true" data-fixed-number="2">
                    <thead>
                        <tr>
                            <th rowspan="2" data-field="id" data-align="center">#</th>
                            <th rowspan="2" data-field="tahun">TAHUN</th>
                            <th rowspan="2" data-field="e_area">AREA</th>
                            <th rowspan="2" data-field="e_customer">NAMA PELANGGAN</th>
                            <th rowspan="2" data-field="i_product_base">KODE BARANG</th>
                            <th rowspan="2" data-field="e_product_basename">NAMA BARANG</th>
                            <th colspan="12" class="text-center">Bulan</th>
                        </tr>
                        <tr>
                            <th data-field="january">January</th>
                            <th data-field="february">February</th>
                            <th data-field="march">March</th>
                            <th data-field="april">April</th>
                            <th data-field="may">May</th>
                            <th data-field="june">June</th>
                            <th data-field="july">July</th>
                            <th data-field="august">August</th>
                            <th data-field="september">September</th>
                            <th data-field="october">October</th>
                            <th data-field="november">November</th>
                            <th data-field="december">December</th>
                        </tr>
                    </thead>
                </table>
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
            params.i_status = '<?= $i_status ?>';
            params.i_supplier_group = '<?= $i_supplier_group ?>';
            return params
        }
        console.log('here');
    </script>
</body>

</html>