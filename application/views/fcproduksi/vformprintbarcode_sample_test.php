<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak <?= $title; ?></title>
    <link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css?v=2" rel="stylesheet">
    <link href="<?= base_url('assets/css/print.css'); ?>" rel="stylesheet" type="text/css">
    <script src="<?= base_url() . 'assets/js/jsbarcode.all.min.js'; ?>"></script>
    <style>
        .barcode {
            border: 1px solid black;
        }
        svg {
            margin: 0;
        }

        table {
            width: 100px !important;
        }
        /* table span {
            font-size: .9rem !important;
        } */

        .p-3m {
            padding-top: 1mm !important;
            padding-left: 2mm !important;
            padding-right: 2mm !important;
            padding-bottom: 0.5mm !important;
        }
        .p-unset {
            padding: unset !important;
        }
        .m-unset {
            margin: unset !important;
        }

        table tbody tr td {
            padding: unset;
        }

        @page {
            size: 33mm 22mm;
            height: 22mm;
            width: 33mm;
            margin: 1.6mm;
            page-break-after: avoid;
            page-break-before: avoid;
        }

        @media print {
            html, body {
                height: 99%;
            }
            
            @page {
                size: 855.15px 175.8px !important;
                width : 855.15px !important;
                height: 175.85px !important;
                /* size: 33mm 19mm !important;
                height: 19mm !important;
                width: 33mm !important; */
                margin: unset;
                min-height: auto;
            }

            .area-print {
                page-break-after: avoid;
                page-break-before: avoid;
            }
        }        
    </style>
</head>

<body>

    <?php include("_print_example_test.php"); ?>
    
    <div class="noDisplay text-center">
        <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
    </div>
    <!-- <div class="page-break"></div> -->
<script>
    var mmToPixels = function(mm) {
        var dpi = 203; // Assuming a standard screen DPI of 96
        return Math.floor(mm * dpi / 25.4);
    };
</script>
</body>
<!-- <script src="https://use.fontawesome.com/3580279ade.js"></script> -->

</html>