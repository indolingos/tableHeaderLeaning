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
                <table class="nowrap" data-locale="id-ID" data-toggle="table" id="bootstrap-table"
                        data-height="600" data-search="true" 
                        data-side-pagination="server" data-pagination="true" 
                        data-page-list="[10, 25, 50, 100, all]" 
                        data-query-params="queryParams" 
                        data-url="<?= base_url($folder . '/cform/data'); ?>" 
                        data-fixed-columns="true" data-fixed-number="2">
                    <thead>
                        <tr>
                            <th data-field="id" data-align="center">No</th>
                            <th data-field="i_document_spb" data-align="center">No. SPB</th>
                            <th data-field="d_document_spb" data-align="center">Tgl. SPB</th>
                            <th data-field="periode_spb" data-align="center">Periode</th>
                            <th data-field="d_approve_as" data-align="center">Tgl. App Sls</th>
                            <th data-field="e_approve_as">Nama App Sls</th>
                            <th data-field="d_approve_keuangan" data-align="center">Tgl. App AR</th>
                            <th data-field="e_approve_keuangan">Nama App AR</th>
                            <th data-field="i_customer" data-align="center">Kode Lang</th>
                            <th data-field="e_customer_name">Nama Lang</th>
                            <th data-field="e_jenis_customer">Jenis Toko</th>
                            <th data-field="n_customer_toplength" data-align="center">TOP</th>
                            <th data-field="e_area_name">Area</th>
                            <th data-field="e_city_name">Kota</th>
                            <th data-field="e_sales_name">Sales</th>
                            <th data-field="i_product">Kode Barang</th>
                            <th data-field="e_product_name">Nama Barang</th>
                            <th data-field="e_category_name">Kategori</th>
                            <th data-field="e_sub_category_name">Sub Kategori</th>
                            <th data-field="e_seri_name">Seri</th>
                            <th data-field="e_brand_name">Brand</th>
                            <th data-field="d_register" data-align="center">Tgl. Barang Terdaftar</th>
                            <th data-field="e_class_name">Kategori Penjualan</th>
                            <th data-field="n_order" data-align="right">Jml Pesan</th>
                            <th data-field="n_deliver" data-align="right">Jml Kirim</th>
                            <th data-field="n_invoice" data-align="right">Jml Nota</th>
                            <th data-field="n_pending" data-align="right">Jml Pending</th>
                            <th data-field="v_price" data-formatter="numberFormatter"  data-align="right">Harga Jual</th>
                            <th data-field="v_gross_spb" data-formatter="numberFormatter"  data-align="right">Nilai SPB Kotor</th>
                            <th data-field="n_diskon1" data-formatter="numberFormatter"  data-align="right">% Diskon 1</th>
                            <th data-field="n_diskon2" data-formatter="numberFormatter"  data-align="right">% Diskon 2</th>
                            <th data-field="n_diskon3" data-formatter="numberFormatter"  data-align="right">% Diskon 3</th>
                            <th data-field="v_discount1" data-formatter="numberFormatter"  data-align="right">Rp. Diskon 1</th>
                            <th data-field="v_discount2" data-formatter="numberFormatter"  data-align="right">Rp. Diskon 2</th>
                            <th data-field="v_discount3" data-formatter="numberFormatter"  data-align="right">Rp. Diskon 3</th>
                            <th data-field="v_netto" data-formatter="numberFormatter"  data-align="right">Nilai Bersih SPB (+ PPN)</th>
                            <th data-field="i_document_sj" data-align="center">No. SJ</th>
                            <th data-field="d_document_sj" data-align="center">Tgl. SJ</th>
                            <th data-field="i_document_invoice" data-align="center">No. Nota</th>
                            <th data-field="d_document_invoice" data-align="center">Tgl. Nota</th>
                            <th data-field="v_gross_nota" data-formatter="numberFormatter"  data-align="right">Nilai Nota Kotor</th>
                            <th data-field="n_diskon1" data-formatter="numberFormatter"  data-align="right">% Diskon 1</th>
                            <th data-field="n_diskon2" data-formatter="numberFormatter"  data-align="right">% Diskon 2</th>
                            <th data-field="n_diskon3" data-formatter="numberFormatter"  data-align="right">% Diskon 3</th>
                            <th data-field="v_discount_nota1" data-formatter="numberFormatter"  data-align="right">Rp. Diskon 1</th>
                            <th data-field="v_discount_nota2" data-formatter="numberFormatter"  data-align="right">Rp. Diskon 2</th>
                            <th data-field="v_discount_nota3" data-formatter="numberFormatter"  data-align="right">Rp. Diskon 3</th>
                            <th data-field="v_netto_nota" data-formatter="numberFormatter"  data-align="right">Nilai Bersih Nota (+ PPN)</th>
                            <th data-field="v_pending" data-formatter="numberFormatter"  data-align="right">Nilai Pending</th>
                            <th data-field="status">Status SPB</th>
                            <th data-field="e_pemenuhan">Pemenuhan</th>
                            <th data-field="d_receive" data-align="center">Tgl. diterima Lang</th>
                            <th data-field="i_referensi_turunan" data-align="center">Referensi SPB Turunan</th>
                            <th data-field="i_promo_code">Kode Promo</th>
                            <th data-field="e_promo_name">Nama Promo</th>
                            <th data-field="e_remark_item">Keterangan SPB Item</th>
                            <th data-field="d_entry">Tanggal Entry</th>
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
            params.i_status = '<?= $i_status; ?>';
            params.i_supplier_group = '<?= $i_supplier_group ?>';
            return params
        }

        function numberFormatter(value, row) {
            return new Intl.NumberFormat('en-EN').format(value);
        }

    </script>
</body>

</html>