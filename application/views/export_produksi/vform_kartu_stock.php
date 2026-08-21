<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="<?= base_url(); ?>assets/css/style.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-5.1.3/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-icons/bootstrap-icons.css'; ?>" rel="stylesheet">
    <style>
        .nowrap {
            white-space: nowrap !important;
        }
        .no-underline {
            text-decoration: none !important;
        }
        .bt-3 {
            border-top: 3px solid #333 !important;
        }

        /* table thead tr:nth-child(1) th:nth-child(7), 
        table tbody tr:not(:last-child) td:nth-child(7), 
        table tbody tr:not(:last-child) td:nth-child(11),
        table tbody tr:not(:last-child) td:nth-child(15){
            border-right: 1px solid rgb(228, 231, 234);
        } */
    </style>
</head>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <?php switch (true) {
                case in_array($i_bagian, ['CUT004', 'CT002', 'CUT003', 'CT001', 'CUT002', 'CUT001', 'CUT01']): {
                    include '_cutting.php';
                    break;
                }

                case in_array($i_bagian, ['PGS01', 'QC', 'PST02', 'PST01', 'QCS01']): {
                    include '_pengesetan.php';
                    break;
                }

                case in_array($i_bagian, ['PGD05', 'PNG01', 'PNG02']): {
                    if (@$report_type != null && $report_type == 'material') {
                        include '_pengadaan_material.php';
                    } else {
                        include '_pengadaan.php';
                    }
                    break;
                }

                case in_array($i_bagian, ['WIP05', 'WIP06']): {
                    if (@$report_type != null && $report_type == 'material') {
                        include '_finishing_material.php';
                    } else {
                        include '_finishing.php';
                    }
                    break;
                }

            default : break;
        } ?>        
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
            params.laporan = '<?= $laporan; ?>';
            params.check = '<?= $check; ?>';
            return params
        }
    </script>
</body>

</html>