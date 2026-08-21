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
            padding: 0.25rem !important;
            font-size: 1.25rem;
        }

        .table-berangkat tbody tr {
            font-size: 1.4rem;
        }

        .card {
            border: 0 !important;
            border-radius: 0.25rem;
        }

        @media print {
            /* body {
                margin-left: 20mm;
                Atur margin kiri untuk halaman cetakan
            } */
        }
    </style>
</head>

<body>
    <!-- <section class="app-invoice-wrapper"> -->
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
                                DAFTAR KIRIMAN BARANG (DKB)
                                <input type="hidden" id="id" value="<?= $data->id; ?>">
                                <input type="hidden" id="path" value="<?= base_url($this->global['folder']); ?>">
                            </h1>
                            <h3 class="font-large-2 text-uppercase text-primary">
                                NOMOR / TANGGAL : <?= $data->i_sl; ?> / <?= date('d-m-Y', strtotime($data->d_sl)) ?>
                            </h3>
                        </div>

                        <div class="col-3 d-flex justify-content-end invoice-logo">
                            <img src="<?= base_url(); ?>assets/images/logo/<?= $company->logo; ?>" alt="company-logo" height="94" width="149">
                        </div>
                    </div>
                    <hr class="mt-0 mb-3">


                    <!-- invoice address and contacts -->
                    <!-- <div class="row mb-1">
                        <div class="col-12">
                            <div class="info-title text-center">
                                <h2><span class="text-bold-700 font-large-1 text-uppercase"><b>DAFTAR KIRIMAN BARANG (DKB)</b>
                                    </span></h2>
                            </div>
                        </div>
                    </div> -->

                    <!-- invoice address and contacts -->
                    <div class="row invoice-adress-info">
                        <div class="col-6 to-info">
                            <div class="info-title mb-1">
                                <h4>
                                    <p class="font-medium-3 text-capitalize">
                                        <?= $company->name; ?>
                                    </p>
                                    <p class="font-medium-3 text-capitalize">
                                        Jenis Pengiriman : <?= $data->e_sl_kirim_name; ?>
                                    </p>
                                    <p class="font-medium-3 text-capitalize">
                                        Kirim Ke : <?= ($data->i_area) ? '[' . $data->i_area . ']' : '-'; ?> <?= $data->e_area ?>
                                    </p>
                                </h4>
                            </div>
                        </div>
                        <div class="col-6 to-info">
                            <div class="info-title text-right mb-1">
                                <h4>
                                    <p class="font-medium-3 text-capitalize">
                                        Jumlah Bal : <?= ($data->n_bal) ? $data->n_bal : '0'; ?>
                                    </p>
                                    <p class="font-medium-3 text-capitalize">
                                        Kirim Via : <?= $data->e_sl_via_name; ?>
                                    </p>
                                    <p class="font-medium-3 text-capitalize">
                                        Nama Supir : <?= $data->e_sopir_name; ?> <?= ($data->i_kendaraan) ? '[' . $data->i_kendaraan . ']' : '-' ?>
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
                                    <th width="4%" rowspan="2" class="bor text-center">No.</th>
                                    <th class="bor text-center" colspan="2">Debitur</th>
                                    <th class="bor text-center" colspan="5">Surat Jalan</th>
                                    <th class="bor text-center" rowspan="2">Ket.</th>
                                </tr>
                                <tr>
                                    <th class="bor">Nama</th>
                                    <th class="bor">Kota</th>
                                    <th class="bor">No. SJ</th>
                                    <th class="bor">Tgl. SJ</th>
                                    <th class="bor">No. SPB</th>
                                    <th class="bor">Tgl. SPB</th>
                                    <th class="bor">Nilai</th>
                                </tr>
                            </thead>

                            <tbody class="bor">
                                <?php $i = 0;
                                if ($detail) {
                                    foreach ($detail as $key) {
                                        $i++; ?>
                                        <tr>
                                            <td class="bor text-center" valign="center">
                                                <?= $i; ?>
                                            </td>
                                            <td class="bor">
                                                <?= $key->i_customer; ?> - <?= $key->e_customer_name_aja; ?>
                                            </td>
                                            <td class="bor">
                                                <?= $key->e_city_name; ?>
                                            </td>
                                            <td class="bor">
                                                <?= $key->i_sj; ?>
                                            </td>
                                            <td class="bor">
                                                <?= $key->d_sj_formatted; ?>
                                            </td>
                                            <td class="bor">
                                                <?= $key->i_spb; ?>
                                            </td>
                                            <td class="bor">
                                                <?= $key->d_spb; ?>
                                            </td>
                                            <td class="bor text-right">
                                                <?= number_format($key->v_jumlah); ?>
                                            </td>
                                            <td class="bor">
                                                <?= $key->e_remark; ?>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } ?>
                            </tbody>
                            <tfoot class="bor">
                                <tr>
                                    <th colspan="7" class="bor text-right">
                                        Jumlah Rp.
                                    </th>
                                    <th class="bor text-right">
                                        <?= number_format($data->v_sl); ?>
                                    </th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                    <hr class="mt-0 mb-2">

                    <!-- invoice total -->
                    <div class="invoice-total">
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table-sm table-berangkat">
                                    <tbody class="font-medium-3">
                                        <tr>
                                            <td class="text-center" colspan="2">Berangkat :</td>
                                            <td class="text-center" colspan="2">Kembali :</td>
                                            <td class="text-center" colspan="2">Diterima Oleh :</td>
                                        </tr>
                                        <tr height="50">
                                            <td></td>
                                            <td></td>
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
                                            <td class="text-center">
                                                (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                                            </td>
                                            <td class="text-center">
                                                (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                                            </td>
                                        </tr>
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