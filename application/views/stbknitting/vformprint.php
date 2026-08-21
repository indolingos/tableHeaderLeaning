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

    <style>
        .border-top {
            border-top: 1px solid #333;
        }

        .border-side {
            border-left: 1px solid #333;
            border-right: 1px solid #333;
        }

        .border-right {
            border-right: 1px solid #333;
        }

        .border-bottom {
            border-bottom: 1px solid #333;
        }

        table tbody td {
            padding: .25rem .5rem !important;
        }

        .ml--1 {
            margin-left: -15px;
        }

        @media print {

            body,
            section {
                width: 100% !important;
                -webkit-print-color-adjust: exact;
                font-size: inherit !important;
            }

            .row {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                -webkit-flex-wrap: wrap;
                -ms-flex-wrap: wrap;
                flex-wrap: wrap;
                margin-right: -15px;
                margin-left: -15px;
            }

            table tbody td {
                font-size: inherit !important;
            }
        }

        @page {
            size: auto;
            margin: 0mm 0mm 0mm 0mm;
        }

        <?php
        $ua = getBrowser();
        $browser_name = strtolower($ua['name']);
        if (strpos($browser_name, 'mozilla') !== false) { ?>@media print {
            table tbody td {
                font-size: 7pt !important;
            }
        }

        <?php } ?>
    </style>
</head>

<body>
    <div class="container-fluid pt-4">
        <section id="kop" style="border: 1px solid #333; background: #c9c9c9!important">
            <div class="row">
                <div class="col-3 p-1 text-center" style="border-right: 1px solid #333;">
                    <img src="<?= base_url() . 'assets/images/logo/' . $company->logo ?>" width="110" height="55" class="img-fluid" alt="logo-perusahaan" />
                </div>

                <?php if (strpos($data->i_document, 'STB') !== false) { ?>
                    <div class="col-9 p-4 text-center" style="display: flex; justify-content:center; align-items:center;">
                        <h3><b>SERAH TERIMA BARANG (STB)</b></h3>
                    </div>
                <?php } else { ?>
                    <div class="col-9 p-4 text-center">
                        <b>FORMULIR <br />Surat Jalan Pengantar</b>
                    </div>
                <?php } ?>

            </div>
        </section>

        <section id="body" class="border-side border-top">
            <div class="row ml-4 mr-4 mb-4" style="padding-top: 4rem;">
                <div class="col-6">
                    <div class="row">
                        <div class="col-4"><b>No</b></div>
                        <div class="col">: <?= $data->i_document ?></div>
                    </div>
                    <div class="row">
                        <div class="col-4"><b>Untuk Bagian</b></div>
                        <?php $e_bagian_receive = $data->e_bagian_name_tujuan ?>
                        <div class="col">: <?= $e_bagian_receive ?></div>
                    </div>
                    <div class="row">
                        <div class="col-4"><b>Tanggal</b></div>
                        <div class="col">: <?= $data->d_document ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="row">
                        <?php /*<div class="col-3" style="margin-left: 80px"><b style="margin-left: 2px">No. Urut</b></div>
                        <div class="col">: <?= $data->i_document ?></div> */ ?>
                    </div>
                </div>
            </div>
            <div class="row ml-4 mr-4">
                <div class="col-12">
                    <p>Bersama ini dikirimkan barang dengan spesifikasi sebagai berikut:</p>
                </div>
            </div>
            <div class="row ml-4 mr-4">
                <div class="container-fluid table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead style="background: #f8f9fa!important">
                            <tr>
                                <th rowspan="2" class="text-center" style="width: 25px;">No.</th>
                                <th rowspan="2" class="text-center" style="width: 125px;">Kode Barang</th>
                                <th rowspan="2" class="text-center" style="width: 470px">Nama Barang</th>
                                <!-- <th class="text-center" style="width: 20px">Satuan</th> -->
                                <th colspan="2" class="text-center" style="width: 20px">Jumlah</th>
                                <th rowspan="2" class="text-center" style="width: 150px">Keterangan</th>
                            </tr>
                            <tr>
                                <th class="text-center">Roll</th>
                                <th class="text-center">Kg</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $_bundling = "style='font-style: italic;'"; ?>
                            <?php /** group product */
                            $group = [];

                            $index = 0;
                            $total_roll = 0;
                            $total_kg = 0;
                            ?>
                            <?php foreach ($datadetail as $item) {
                                $total_roll += $item->n_quantity_roll;
                                $total_kg += $item->n_quantity;
                                ?>
                                <?php if (in_array($item->id_material, $group)) { continue; } $group[] = $item->id_material; ?>
                                <tr>
                                    <td class="text-center"><?= $index +1 ?></td>
                                    <td class="text-left"><?= $item->i_material ?></td>
                                    <td class="text-left"><?= $item->e_material_name ?></td>
                                    <?php /* <td class="text-center"><?= $item->e_satuan_name ?></td> */ ?>
                                    <td class="text-right"><?= number_format($item->n_quantity_roll, 0, ".", ",") ?></td>
                                    <td class="text-right"><?= number_format($item->n_quantity, 0, ".", ",") ?></td>
                                    <td><?= $item->e_remark; ?></td>
                                </tr>
                            <?php $index++; } ?>
                        </tbody>
                        <tfoot>
                            <tr class="font-weight-bold">
                                <td colspan="3" class="text-right">Total</td>
                                <td class="text-right"><?= number_format($total_roll, 0, ".", ",") ?></td>
                                <td class="text-right"><?= number_format($total_kg, 0, ".", ",") ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="row ml-4">
                <div class="col-12 mb-5">
                    <p>Mohon diperiksa kembali sebelum dilakukan penerimaan barang</p>
                </div>
            </div>
        </section>
        <section id="footer" class="border-side border-bottom pb-5">
            <div class="row justify-content-center">
                <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                    <h5 style="margin-bottom: 80px;">Dibuat Oleh,</h5>
                    <p>( Pengirim Barang )</p>
                </div>
                <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                    <h5 style="margin-bottom: 80px;">Diketahui Oleh,</h5>
                    <p>( Atasan Pengirim Barang )</p>
                </div>
                <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                    <h5 style="margin-bottom: 80px;">Diterima Oleh,</h5>
                    <p>(_________________)</p>
                </div>
            </div>
        </section>
    </div>

    <div class="noDisplay text-center" style="margin-top: 25px">
        <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
    </div>
</body>
</html>
<script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js"></script>
<script type="text/javascript">
    window.onafterprint = function() {
        var id = '<?= $id ?>';
        $.ajax({
            type: "POST",
            url: "<?= site_url($folder . '/cform/updateprint'); ?>",
            data: {
                'id': id,
            },
            success: function(data) {
                opener.window.refreshDataTable();
                setTimeout(window.close, 0);
            },
            error: function(XMLHttpRequest) {
                alert('fail');
            }
        });
    }

</script>
