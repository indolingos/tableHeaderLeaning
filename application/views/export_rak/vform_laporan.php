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
                <!-- <h4>Periode : <?= format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4> -->
            </div>

            <div class="card-body">
                <?php if ($laporan == 'export_barang_rak') { ?>
                    <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_rak/cform/data'); ?>" data-fixed-columns="true" data-fixed-number="2">
                        <thead>
                            <tr>
                                <th data-field="id" data-align="center">No</th>
                                <th data-field="bagian"><?= $this->lang->line('Bagian'); ?></th>
                                <th data-field="zona"><?= $this->lang->line('Zona'); ?></th>
                                <th data-field="lorong"><?= $this->lang->line('Lorong'); ?></th>
                                <th data-field="bagian_rak"><?= $this->lang->line('Rak'); ?></th>
                                <th data-field="tingkat_rak"><?= $this->lang->line('Tingkat Rak'); ?></th>
                                <th data-field="i_product_base"><?= $this->lang->line('Kode Produk'); ?></th>
                                <th data-field="e_product_basename"><?= $this->lang->line('Nama Produk'); ?></th>
                                <th data-field="color"><?= $this->lang->line('Warna'); ?></th>
                                <th data-field="e_size_name"><?= $this->lang->line('Size'); ?></th>
                                <th data-field="jumlah"><?= $this->lang->line('Jumlah'); ?></th>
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

    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/fixed-columns/bootstrap-table-fixed-columns.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table-locale-all.min.js"></script>

    <script>
        function queryParams(params) {
            params.laporan = '<?= $laporan; ?>';
            params.i_bagian = '<?= $i_bagian ?>';
            params.i_zona = '<?= $i_zona; ?>';
            params.i_lorong = '<?= $i_lorong; ?>';
            params.i_rak = '<?= $i_rak; ?>';
            params.i_tingkat_rak = '<?= $i_tingkat_rak; ?>';
            params.i_product = '<?= $i_product; ?>';
            console.log(params);
            return params
        }

        function rebuild_table() {
            console.log('a');
            
            // Dapatkan tab yang aktif
            var activeTab = $('.tab-pane.active');
            var table = activeTab.find('table');

            // Refresh atau rebuild tabel
            table.bootstrapTable('refresh', {
                silent: true // opsional, untuk tidak menampilkan loading spinner saat refresh
            });
        }
    </script>
</body>

</html>