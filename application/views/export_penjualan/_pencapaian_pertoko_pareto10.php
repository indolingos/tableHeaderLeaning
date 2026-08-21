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
                        data-fixed-columns="true" data-fixed-number="3">
                    <thead>
                        <tr>
                            <th rowspan="2" data-field="id" data-align="center">#</th>
                            <th rowspan="2" data-field="tahun">TAHUN</th>
                            <th rowspan="2" data-field="i_customer">KODE</th>
                            <th rowspan="2" data-field="e_customer_name">NAMA PELANGGAN</th>
                            <th rowspan="2" data-field="e_city_name">KOTA</th>
                            <th rowspan="2" data-field="e_area">AREA</th>
                            <th colspan="12" class="text-center">BULAN</th>
                            <th rowspan="2" data-field="total">TOTAL</th>
                        </tr>
                        <tr>
                            <th data-field="januari">JANUARI</th>
                            <th data-field="februari">FEBRUARI</th>
                            <th data-field="maret">MARET</th>
                            <th data-field="april">APRIL</th>
                            <th data-field="mei">MEI</th>
                            <th data-field="juni">JUNI</th>
                            <th data-field="juli">JULI</th>
                            <th data-field="agustus">AGUSTUS</th>
                            <th data-field="september">SEPTEMBER</th>
                            <th data-field="oktober">OKTOBER</th>
                            <th data-field="november">NOVEMBER</th>
                            <th data-field="desember">DESEMBER</th>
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