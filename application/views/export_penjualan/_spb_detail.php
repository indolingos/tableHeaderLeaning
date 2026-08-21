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
                    data-url="<?= base_url($folder . '/cform/data'); ?>">
                    <thead>
                        <tr>
                            <th data-field="id" data-align="center">#</th>
                            <th data-field="i_area">KD AREA</th>
                            <th data-field="e_area">AREA</th>
                            <th data-field="i_sales">KD SALES</th>
                            <th data-field="e_sales">SALES</th>
                            <th data-field="e_periode">PERIODE</th>
                            <th data-field="i_document_spb">NO DOKUMEN SPB</th>
                            <th data-field="d_document_spb">TANGGAL SPB</th>
                            <th data-field="i_document_sj">NO SJ</th>
                            <th data-field="d_document_sj">TANGGAL SJ</th>
                            <th data-field="i_document_nota">NO NOTA</th>
                            <th data-field="i_customer">KD CUSTOMER</th>
                            <th data-field="e_customer_name">NAMA CUSTOMER</th>
                            <th data-field="type_customer">TIPE CUSTOMER</th>
                            <th data-field="alamat_customer">ALAMAT CUSTOMER</th>
                            <th data-field="kota_customer">KOTA CUSTOMER</th>
                            <th data-field="v_plafon" data-align="right" data-formatter="numberFormatter">PLAFOND</th>
                            <th data-field="i_product_base">KODE PRODUK</th>
                            <th data-field="e_product_basename">NAMA PRODUK</th>
                            <th data-field="series">SERIES</th>
                            <th data-field="kategori">KATEGORI</th>
                            <th data-field="subkategori">SUBKATEGORI</th>
                            <th data-field="d_launching">LAUNCHING</th>
                            <th data-field="v_price" data-align="right" data-formatter="numberFormatter">HARGA</th>
                            <th data-field="qty_spb" data-align="right">QTY SPB</th>
                            <th data-field="qty_sj" data-align="right">QTY SJ</th>
                            <th data-field="total_spb" data-align="right" data-formatter="numberFormatter">TOTAL SPB</th>
                            <th data-field="total_sj" data-align="right" data-formatter="numberFormatter">TOTAL SJ</th>
                            <th data-field="n_diskon_total" data-align="right">DISKON % SPB</th>
                            <th data-field="diskon_spb" data-align="right" data-formatter="numberFormatter">DISKON SPB</th>
                            <th data-field="diskon_sj" data-align="right" data-formatter="numberFormatter">DISKON SJ</th>
                            <th data-field="ppn_spb" data-align="right" data-formatter="numberFormatter">PPN SPB</th>
                            <th data-field="ppn_sj" data-align="right" data-formatter="numberFormatter">PPN SJ</th>
                            <th data-field="netto_spb" data-align="right" data-formatter="numberFormatter">NETTO SPB</th>
                            <th data-field="netto_sj" data-align="right" data-formatter="numberFormatter">NETTO SJ</th>
                            <th data-field="selisih_qty" data-align="right">SELISIH QTY</th>
                            <th data-field="selisih_netto" data-align="right" data-formatter="numberFormatter">SELISIH NETTO</th>
                            <th data-field="status">STATUS</th>
                            <th data-field="i_referensi">REFERENSI</th>
                            <th data-field="i_promo_code">KODE PROMO</th>
                            <th data-field="alasan">ALASAN</th>
                            <th data-field="pemenuhan">PEMENUHAN</th>
                            <th data-field="e_brand_name">BRAND</th>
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
            params.i_brand = '<?= $i_brand ?>';
            params.i_supplier_group = '<?= $i_supplier_group ?>';
            return params
        }

        function numberFormatter(value, row) {
            return new Intl.NumberFormat('en-EN').format(value);
        }
    </script>
</body>

</html>
