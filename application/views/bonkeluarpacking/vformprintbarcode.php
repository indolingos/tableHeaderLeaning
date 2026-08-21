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

        @page {
            size: auto;
        }
    </style>
</head>

<body>
    <div class="area-print py-4">
        <?php
        if($data->num_rows() > 0) { ?>
                <div class="row justify-content-around mx-4">
                    <?php foreach($data->result() as $row) { ?>
                        <div class="col-xs-1 mr-2 mb-2 p-2" style="border:1px solid rgba(0, 0, 0, .125);">
                            <table>
                                <!-- barcode 1 -->
                                <tr>
                                    <td class="container">
                                        <div class="row">
                                            <svg id="barcode<?= $row->id ?>" class="text-center"></svg>
                                            <script>
                                                JsBarcode("#barcode<?= $row->id ?>", "<?= $row->id ?>", {
                                                    format: "CODE128A",
                                                    width: 1.5,
                                                    height: 20,
                                                    margin: 0,
                                                    displayValue: false
                                                })
                                            </script>
                                        </div>
                                        <div class="row justify-content-between">
                                            <div class="mx-2"><span><?= $row->id ?></span></div>
                                            <div class="mx-2"><span>Proses</span></div>
                                        </div>
                                    </td>                                    
                                </tr>
                                <!-- barcode 2 -->
                                <tr>
                                    <td class="container">
                                        <div class="row">
                                            <svg id="barcode<?= $row->i_product ?>" class="text-center my-2"></svg>
                                            <script>
                                                JsBarcode("#barcode<?= $row->i_product ?>", "<?= $row->i_product ?>", {
                                                    width: 1.5,
                                                    height: 20,
                                                    margin: 0,
                                                    displayValue: false
                                                })
                                            </script>
                                        </div>
                                        <div class="row justify-content-between">
                                            <div class="mx-2"><span><?= $row->i_product ?></span></div>
                                            <div class="mx-2"><span>Product</span></div>
                                        </div>
                                    </td>    
                                </tr>
                            </table>
                        </div>
                    <?php } ?>
                        <?php /*
                        <div class="col-xs-1 mr-4 mb-4">
                            <table>
                                <tr>
                                    <td class="text-center" colspan="2">
                                        <svg id="barcode123456789123456789" class="text-center my-2"></svg>
                                        <script>
                                            JsBarcode("#barcode123456789123456789", "123456789123456789", {
                                                width: 2,
                                                height: 40,
                                                margin: 0,
                                                displayValue: false
                                            })
                                        </script>
                                    </td>                                    
                                </tr>
                                <tr>
                                    <td class="text-left"><div class="mx-2">123456789123456789</div></td>
                                    <td class="text-right"><div class="mx-2">Proses</div></td>
                                </tr>
                            </table>
                        </div>
                        */ ?>
                </div>
        <?php } ?>
    </div>
    <div class="noDisplay text-center">
        <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
    </div>
    <div class="page-break"></div>
</body>
<!-- <script src="https://use.fontawesome.com/3580279ade.js"></script> -->

</html>