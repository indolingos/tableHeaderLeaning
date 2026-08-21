<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css?v=2" rel="stylesheet">
    <link href="<?= base_url('assets/css/print.css'); ?>" rel="stylesheet" type="text/css">
    <style>
        .bor {
            border: 1px solid black !important;
        }

        .table td,
        .table th {
            padding: 0.5rem !important;
        }

        .card {
            border: 0 !important;
            border-radius: 0.25rem;
        }

        @media print {
            body {
                margin-left: 20mm;
                /* Atur margin kiri untuk halaman cetakan */
            }
        }
    </style>
</head>

<body>
    <section class="app-invoice-wrapper">
        <div class="row">
            <div class="col-md-12 col-12 printable-content">
                <!-- using a bootstrap card -->
                <div class="card">
                    <!-- card body -->
                    <div class="card-body p-2 area-print">



                        <div class="invoice-logo-title row">
                            <div class="col-9 d-flex flex-column justify-content-center align-items-start">
                                <!-- <span>Software Development</span> -->
                                <h1 class="font-large-2 text-uppercase text-primary">
                                    <?= $company->name; ?>
                                    <input type="hidden" id="id" value="<?= $data->i_pv; ?>">
                                    <input type="hidden" id="path" value="<?= base_url($this->global['folder']); ?>">
                                    <!-- <br><span class="font-medium-3 text-capitalize">
                                        <?= check_constant('AlmtPerusahaan'); ?>
                                    </span><br> -->
                                </h1>
                            </div>

                            <div class="col-3 d-flex justify-content-end invoice-logo">
                                <?php if ($company->logo) { ?>
                                    <img src="<?= base_url(); ?>assets/images/logo/<?= $company->logo; ?>" alt="company-logo" height="94" width="149">
                                <?php } ?>
                            </div>
                        </div>
                        <hr class="mt-0 mb-0">


                        <!-- invoice address and contacts -->
                        <div class="row mb-1">
                            <div class="col-12">
                                <div class="info-title text-center">
                                    <h2>
                                        <span class="text-bold-700 font-large-1 text-uppercase"><b>Bukti Pengeluaran
                                                <?= $data->e_coa_name . ' (' . $data->i_pv_type_id . ')'; ?></b>
                                        </span>
                                    </h2>
                                </div>
                            </div>
                        </div>

                        <!-- invoice address and contacts -->
                        <div class="row invoice-adress-info">
                            <div class="col-6 from-info">
                                <div class="info-title">
                                    <!-- <h5><span class="font-medium-3">NO. </span><span class="font-medium-1">
                                        <?= $data->i_pv_id; ?>
                                    </span></h5> -->
                                </div>
                            </div>
                            <div class="col-6 to-info">
                                <div class="info-title text-right mb-1">
                                    <h4>
                                        <p class="font-medium-3 text-capitalize">
                                            No. <?= $data->i_pv_id; ?> ~ <?= format_bulan($data->d_pv); ?>
                                        </p>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <!--product details table -->
                        <div class="product-details-table mt-0 mb-0">
                            <table class="table table-xs mt-0 mb-0 text-capitalize font-medium-3">
                                <thead class="bor">
                                    <tr>
                                        <th width="4%" class="bor text-center">No.</th>
                                        <th class="bor text-center">CoA</th>
                                        <th class="bor text-center">Jumlah</th>
                                    </tr>
                                </thead>

                                <tbody class="bor">
                                    <?php $i = 0;
                                    $subtotal = 0;
                                    $saldo = 0;
                                    $saldoakhir = 0;
                                    if ($detail) {
                                        foreach ($detail as $key) {
                                            $i++; ?>
                                            <tr>
                                                <td class="bor text-center" valign="center">
                                                    <?= $i; ?>
                                                </td>
                                                <td class="bor">
                                                    <?= $key->i_coa_id . ' ~ ' . $key->e_coa_name; ?>
                                                </td>
                                                <td class="bor text-right">
                                                    <?= number_format($key->v_pv, 2); ?>
                                                </td>
                                            </tr>
                                    <?php
                                            $subtotal += $key->v_pv;
                                        }
                                        $saldo = 0;
                                        $saldoakhir = $subtotal + $saldo;
                                    } ?>
                                    <?php for ($j = $i; $j < 10; $j++) { ?>
                                        <tr>
                                            <td class="bor text-center" valign="center">&nbsp;</td>
                                            <td class="bor">&nbsp;</td>
                                            <td class="bor text-right">&nbsp;</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot class="bor">
                                    <tr>
                                        <th colspan="2" class="bor text-right">
                                            TOTAL Rp.
                                        </th>
                                        <th class="bor text-right">
                                            <?= number_format($subtotal, 2); ?>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="bor text-right"><span class="text-capitalize"><em>(Terbilang
                                                    :
                                                    <?= penyebutDecimal($subtotal); ?> Rupiah)
                                                </em></span></th>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>
                        <hr class="mt-0 mb-2">

                        <!-- invoice total -->
                        <div class="invoice-total">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table-xs">
                                        <tbody class="font-medium-3">
                                            <?php if ($data->i_pv_type_id == 'BK') { ?>
                                                <tr>
                                                    <td class="text-center">Dibuat</td>
                                                    <td class="text-center">Diperiksa</td>
                                                </tr>
                                                <tr height="50">
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">
                                                        (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                                                    </td>
                                                    <td class="text-center">
                                                        (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                                                    </td>
                                                </tr>
                                            <?php } else { ?>
                                                <tr>
                                                    <td class="text-center">Dibuat</td>
                                                    <td class="text-center">Diperiksa</td>
                                                    <td class="text-center">Disetujui</td>
                                                    <td class="text-center">Diterima</td>
                                                </tr>
                                                <tr height="50">
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">
                                                        (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                                                    </td>
                                                    <td class="text-center">
                                                        (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                                                    </td>
                                                    <td class="text-center">
                                                        (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                                                    </td>
                                                    <td class="text-center">
                                                        (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- buttons section -->
            <div class="col-md-4 col-6 action-btns m-auto no-print">
                <div class="noDisplay text-center">
                    <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
                </div>
            </div>
        </div>
    </section>
</body>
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
                opener.window.refreshview();
                setTimeout(window.close, 0);
            },
            error: function(XMLHttpRequest) {
                alert('fail');
            }
        });
    }
</script>

</html>