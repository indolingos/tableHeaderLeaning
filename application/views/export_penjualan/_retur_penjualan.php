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
        /* .table-responsive {
            position: relative;
            overflow: auto;
            height: 700px; 
        }

        .table-responsive thead th {
            position: sticky;
            top: 0;
            background-color: #f8f9fa;
            z-index: 1;
        }

        .table-responsive tbody {
            overflow-y: auto;
        } */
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
                <div class="table-responsive">
                <table class="nowrap" data-locale="id-ID" data-toggle="table" id="bootstrap-table"
                        data-height="600" data-search="true" 
                        data-side-pagination="server" data-pagination="true" 
                        data-page-list="[10, 25, 50, 100, all]" 
                        data-query-params="queryParams" 
                        data-url="<?= base_url($folder . '/cform/data'); ?>" 
                        data-fixed-columns="true" data-fixed-number="3">
                    <thead>
                        <tr>
                            <th class="table-light" data-align="center" data-field="id">No</th>
                            <th class="table-light" data-align="left" data-field="i_document">No Dokumen</th>
                            <th class="table-light" data-align="center" data-field="d_document">Tgl Dokumen</th>
                            <th class="table-light" data-align="center" data-field="i_area">Kode Area</th>
                            <th class="table-light" data-align="left" data-field="e_area">Nama Area</th>
                            <th class="table-light" data-align="center" data-field="i_customer">Kode Pelanggan</th>
                            <th class="table-light" data-align="left" data-field="e_customer_name">Nama Pelanggan</th>
                            <th class="table-light" data-align="center" data-field="i_sales">Kode Sales</th>
                            <th class="table-light" data-align="left" data-field="e_sales">Nama Sales</th>
                            <th class="table-light" data-align="left" data-field="e_alasan_name">Alasan</th>
                            <th class="table-light" data-align="left" data-field="e_remark">Keterangan</th>
                            <th class="table-light" data-align="right" data-formatter="numberFormatter" data-field="v_retur">Harga Retur</th>
                            <th class="table-light" data-align="left" data-field="i_nota">No Nota</th>
                            <th class="table-light" data-align="center" data-field="d_nota">Tgl Nota</th>
                            <th class="table-light" data-align="center" data-field="i_product_base">Kode Barang</th>
                            <th class="table-light" data-align="left" data-field="e_product_basename">Nama Barang</th>
                            <th class="table-light" data-align="right" data-formatter="numberFormatter" data-field="n_quantity">Quantity</th>
                            <th class="table-light" data-align="right" data-formatter="numberFormatter" data-field="n_quantity_terima">Quantity Terima</th>
                            <th class="table-light" data-align="right" data-formatter="numberFormatter" data-field="v_price">Harga</th>
                            <th class="table-light" data-align="right" data-formatter="numberFormatter" data-field="v_total">Subtotal</th>
                            <th class="table-light" data-align="right" data-formatter="numberFormatter" data-field="v_diskon_total">Diskon Total</th>
                            <th class="table-light" data-align="right" data-formatter="numberFormatter" data-field="v_dpp">DPP</th>
                            <th class="table-light" data-align="right" data-formatter="numberFormatter" data-field="v_ppn">PPN</th>
                            <th class="table-light" data-align="right" data-formatter="numberFormatter" data-field="v_netto">Harga Netto</th>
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

    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <!-- <script src="https://unpkg.com/tableexport.jquery.plugin/tableExport.min.js"></script> -->
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/fixed-columns/bootstrap-table-fixed-columns.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table-locale-all.min.js"></script>
    <!-- <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/export/bootstrap-table-export.min.js"></script> -->
</body>

</html>

<script>
    // document.addEventListener("DOMContentLoaded", function() {
    //     const table = document.querySelector('.table-responsive');
    //     const thead = table.querySelector('thead');

    //     table.addEventListener('scroll', function() {
    //         thead.style.transform = `translateY(${table.scrollTop}px)`;
    //     });
    // });

    function numberFormatter(value, row) {
        return new Intl.NumberFormat('en-EN').format(value);
    }

    function queryParams(params) {            
        params.date_from = '<?= $d_from; ?>';
        params.date_to = '<?= $d_to; ?>';
        params.i_area = '<?= $i_area; ?>';
        params.type = '<?= $type; ?>';
        params.i_status = '<?= $i_status; ?>';
        params.i_supplier_group = '<?= $i_supplier_group; ?>';
        return params
    }
</script>