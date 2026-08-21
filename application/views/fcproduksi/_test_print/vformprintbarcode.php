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
        table span {
            font-size: .9rem !important;
        }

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

        @page {
            size: 150mm 100mm;
            height: 100mm;
            width: 150mm;
            margin: 0;
        }

        @media print {
            html, body {
                border: 1px solid white;
                height: 99%;
                page-break-after: avoid;
                page-break-before: avoid;
            }
            
            @page {
                size: 150mm 100mm;
                margin: 0;
                min-height: auto;
            }

            /* ... the rest of the rules ... */
            .area-print {
                page-break-after: avoid;
                page-break-before: avoid;
            }
        }        
    </style>
</head>

<body>
    <div class="area-print m-unset">
        <?php if($data->num_rows() > 0) { ?>
            <div class="row justify-content-start" style="margin: 3mm !important">
                <?php $count = 0; ?>
                <?php foreach($data->result() as $row) { ?>
                    <div class="p-3m" style="border:1px solid rgba(0, 0, 0, .125); margin: 6px;">
                        <table style="width: 30mm !important;">
                            <!-- barcode 1 -->
                            <tr>
                                <td class="container">
                                    <div class="row">
                                        <svg id="barcode<?= $row->id ?>"></svg>
                                        <script>
                                            JsBarcode("#barcode<?= $row->id ?>", "<?= $row->id ?>", {
                                                format: "CODE128",
                                                width: 1,
                                                height: 20,
                                                margin: 0,
                                                displayValue: false
                                            })
                                        </script>
                                    </div>
                                    <div class="row justify-content-between" style="margin-top: -2px; line-height: 10px !important">
                                        <div class=""><span style="font-size:6px !important"><?= $row->id ?></span></div>
                                        <!-- <div class="mx-2"><span>Proses</span></div> -->
                                    </div>
                                </td>                                    
                            </tr>
                            <!-- barcode 2 -->
                            <tr>
                                <td class="container">
                                    <div class="row">
                                        <svg id="barcode<?= $row->i_product ?>"></svg>
                                        <script>
                                            JsBarcode("#barcode<?= $row->i_product ?>", "<?= $row->i_product ?>", {
                                                format: "CODE128",
                                                width: 1.1,
                                                height: 20,
                                                margin: 0,
                                                displayValue: false
                                            })
                                        </script>
                                    </div>
                                    <div class="row justify-content-between" style="margin-top: -2px; line-height: 10px !important">
                                        <div class="" style="line-height: 10px !important"><span style="font-size:6px !important"><?= $row->i_product ?></span></div>
                                        <div class=""><span style="font-size:6px !important; margin-right: 2px;"><?= $row->e_color_name ?></span></div>
                                    </div>
                                </td>    
                            </tr>
                        </table>
                    </div>

                    <?php if ($count % 15 == 0) { ?>
                        <!-- <div style="page-break-before: always;"></div> -->
                    <?php } ?>
                    
                <?php $count++; } ?>
            </div>
        <?php } ?>
    </div>

    <div class="page-break"></div>
    
    <div class="noDisplay text-center">
        <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
    </div>
    <!-- <div class="page-break"></div> -->
<script>
    var mmToPixels = function(mm) {
        var dpi = 96; // Assuming a standard screen DPI of 96
        return Math.floor(mm * dpi / 25.4);
    };
</script>
</body>
<!-- <script src="https://use.fontawesome.com/3580279ade.js"></script> -->

</html>