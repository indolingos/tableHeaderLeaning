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
                <h4>Area : <?= $e_area_name; ?></h4>
            </div>
            <div class="card-body">
                <table class="nowrap" data-locale="id-ID" data-toggle="table" 
                        data-height="600" data-search="true" 
                        data-side-pagination="server" data-pagination="true" 
                        data-page-list="[10, 25, 50, 100, all]" 
                        data-query-params="queryParams" 
                        data-url="<?= base_url($folder . '/cform/data'); ?>" 
                        data-fixed-columns="false">
                    <thead>
                        <tr>
                            <th data-field="id" data-align="center">No</th>
                            <th data-field="e_area">Area</th>
                            <th data-field="i_customer">KdLang</th>
                            <th data-field="e_customer_name">Nama</th>
                            <th data-field="e_customer_address">Alamat</th>
                            <th data-field="e_kecamatan">Kecamatan</th>
                            <th data-field="e_city_name">Kota</th>
                            <th data-field="e_customer_phone">No Tlp</th>
                            <th data-field="n_customer_toplength">TOP</th>
                            <th data-field="v_plafon">Plafon</th>
                            <th data-field="v_customer_discount">Disc 1</th>
                            <th data-field="v_customer_discount2">Disc 2</th>
                            <th data-field="v_customer_discount3">Disc 3</th>
                            <th data-field="ks">KS</th>
                            <th data-field="e_customer_contact">Contact Person</th>
                            <th data-field="d_join">Tgl Daftar</th>
                            <th data-field="status">Aktif</th>
                            <th data-field="e_harga">Klp Harga</th>
                            <th data-field="status_pkp">Stasus PKP</th>
                            <th data-field="e_customer_npwp">Nama PKP</th>
                            <th data-field="i_customer_npwp_address">Alamat PKP</th>
                            <th data-field="i_customer_npwp">NPWP</th>
                            <th data-field="e_nik_name">Nama NIK</th>
                            <th data-field="e_nik_alamat">Alamat NIK</th>
                            <th data-field="i_nik">NIK</th>
                            <th data-field="ttl_pemilik">TTL Pemilik</th>
                            <th data-field="jenis_pelanggan">Jenis Pelanggan</th>
                            <th data-field="status_pelanggan">Status Pelanggan</th>
                            <th data-field="e_level_name">Tingkat Pelanggan</th>
                            <th data-field="status_toko">Status Toko</th>
                            <th data-field="pola_pembayaran">Pola Pembayaran</th>
                            <th data-field="e_shipping_address">Alamat Kirim</th>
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
            params.i_supplier_group = '<?= $i_supplier_group; ?>';
            return params
        }

        function numberFormatter(value, row) {
            return new Intl.NumberFormat('en-EN').format(value);
        }

        
    </script>
</body>

</html>