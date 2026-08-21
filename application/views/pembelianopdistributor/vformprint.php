<html class="loading" lang="en" data-textdirection="ltr">

<head>
    <title>Print <?= $title; ?></title>    
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/print.css" rel="stylesheet">
<style type="text/css">
    body {
        background: white !important;
    }

    .table-bordered>tbody>tr>td,
    .table-bordered>tbody>tr>th,
    .table-bordered>tfoot>tr>td,
    .table-bordered>tfoot>tr>th,
    .table-bordered>thead>tr>td,
    .table-bordered>thead>tr>th {
        border: 1px solid black !important;
    }

    .table-bordered {
        border: 1px solid black !important;
    }

    .card {
        border: 1px solid transparent !important;
    }

    .table.table-borderless, .table.table-borderless td {
        border: 1px solid transparent !important
    }
    
    @media print {
        .page-break {
            display: block;
            page-break-before: always;
        }

        @page {
            size: A4;
            margin: 10mm;
        }
    }
</style>
<style type="text/css" media="print">
    body {
        background: white !important;
    }

    .noDisplay {
            display: none;
        }

    .pagebreak {
        page-break-before: always;
    }
    .style {
        padding: 1px 8px;
        size: portrait;
    }        

    .table-bordered>tbody>tr>td,
    .table-bordered>tbody>tr>th,
    .table-bordered>tfoot>tr>td,
    .table-bordered>tfoot>tr>th,
    .table-bordered>thead>tr>td,
    .table-bordered>thead>tr>th {
        border: 1px solid black !important;
    }

    .table-bordered {
        border: 1px solid black !important;
    }

    .card {
        border: 1px solid transparent !important;
    }
    
    @media print {
        .page-break {
            display: block;
            page-break-before: always;
        }

        @page {
            size: A4;
            margin: 10mm;
        }
    }
    </style>
</head>

<body class="p-4">
    <section class="app-invoice-wrapper">
        <div class="row">
            <div class="col-md-12 col-12 printable-content">
                <!-- using a bootstrap card -->
                <div class="card" style="border: 1px solid transparent !important;">
                    <!-- card body -->
                    <div class="card-body">
                        <!-- card-header -->
                        <input type="hidden" id="id" value="<?= $data->id; ?>">

                        <!-- invoice logo and title -->
                        <div class="invoice-logo-title row mb-4">
                            <div class="col-9 d-flex flex-column justify-content-center align-items-start">
                                <!-- <span>Software Development</span> -->
                                <p class="font-large-2 text-uppercase text-primary">
                                    <span class="font-medium-3 font-weight-bold">OP</span><br>
                                    <span class="font-medium-3 font-weight-bold">NOMOR NOTA : <?= $data->i_document; ?></span>
                                </p>
                            </div>
                            <div class="col-3 d-flex justify-content-end invoice-logo">
                                <img src="<?= base_url(); ?>assets/images/logo/<?= $company->logo; ?>" alt="company-logo" style="height:auto; max-width:128px !important;" >
                            </div>
                        </div>
                        
                        <!-- invoice address and contacts -->
                        <div class="row invoice-adress-info px-0">
                            <div class="col-6 mt-1 from-info">
                                <!-- <div class="info-title mb-1">
                                    <span>Bill From</span>
                                </div> -->
                                <div class="company-name mb-1">
                                    <span class="font-large-1"><b><?= $company->name; ?></b></span><br>
                                    <?php $company_address = $company->e_company_address;
                                    if (@$company_address == '') {
                                        $company_address = constant('AlmtPerusahaan') ?? '';
                                    }
                                    ?>
                                    <span class="font-medium-3 text-capitalize"><?= $company_address; ?></span><br>
                                    <?php 
                                    $npwp = constant('NPWPPerusahaan') ?? '';
                                    ?>
                                    <?php if ($npwp != null) { ?>
                                        <span class="font-medium-3">NPWP - <?= $npwp ?></span><br>
                                    <?php } ?>
                                    <?php 
                                    $phone = constant('TlpPerusahaan') ?? '';
                                    ?>
                                    <?php if ($phone != null) { ?>
                                        <span class="font-medium-3">Telepon - <?= $phone; ?></span>
                                </div>
                            <?php } ?>

                            </div>
                            <div class="col-6 mt-1 to-info text-right">
                                <div class="company-name mb-1">
                                    <span class="font-medium-3">Tanggal Pesanan : <?= $data->d_document; ?></span><br>
                                    <span class="font-medium-3">Tanggal Estimasi : <?= $data->d_batas_pemenuhan; ?></span><br>
                                    <span class="font-large-1"><b><?= $data->e_supplier_name; ?></b></span><br>
                                    <?php $is_pkp = ($data->f_pkp == 't') ? 'PKP' : 'Non PKP'; ?>
                                    <span class="font-medium-3">PPN : <?= $is_pkp; ?></span><br>
                                    <span class="font-medium-3" colspan="4">Masa Pembayaran :
                                        <?= $data->n_top; ?> Hari</span><br>
                                </div>
                            </div>
                        </div>


                        <!--product details table -->
                        <input type="hidden" id="id" value="<?= $data->i_document; ?>">
                        <input type="hidden" id="path" value="<?= base_url($folder); ?>">
                        <div class="product-details-table">
                            <table class="table table-xs table-bordered mt-0 mb-0 px-0 mx-0">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="text-center" width="5%" valign="center">No</th>
                                        <th rowspan="2" class="text-center" width="30%" valign="center">Nama Barang</th>
                                        <th rowspan="2" class="text-center" width="12%" valign="center">Harga</th>
                                        <th rowspan="2" class="text-center" width="8%" valign="center">Qty</th>
                                        <th rowspan="1" class="text-center" colspan="2" width="14%">Diskon1</th>
                                        <th rowspan="1" class="text-center" colspan="2" width="14%">Diskon2</th>
                                        <th rowspan="1" class="text-center" colspan="2" width="14%">Diskon3</th>
                                        <th rowspan="2 " class="text-center" width="14%" valign="center">Total</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center" rowspan="1" colspan="1" width="6%">%</th>
                                        <th class="text-center" rowspan="1" colspan="1" width="8%">Rp</th>
                                        <th class="text-center" rowspan="1" colspan="1" width="6%">%</th>
                                        <th class="text-center" rowspan="1" colspan="1" width="8%">Rp</th>
                                        <th class="text-center" rowspan="1" colspan="1" width="6%">%</th>
                                        <th class="text-center" rowspan="1" colspan="1" width="8%">Rp</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    $totalll = 0;
                                    if (count($data2) > 0) {
                                        foreach ($data2 as $key) { $key = (object) $key;
                                            $i++;
                                    ?>
                                            <tr>
                                                <td class="text-center" width="5%" valign="center"><?= $i; ?></td>
                                                <td class="text-center" width="30%" valign="center"><?= $key->i_product_base . ' - ' . $key->e_product_basename; ?></td>
                                                <td class="text-center" width="12%" valign="center"><?= formatRoundOrInt($key->v_price, 2); ?></td>
                                                <td class="text-center" width="8%" valign="center"><?= $key->n_quantity; ?></td>
                                                <td class="text-center" colspan="1" width="6%"><?= $key->n_diskon_1; ?></td>
                                                <td class="text-center" colspan="1" width="8%"><?= $key->v_diskon_1; ?></td>
                                                <td class="text-center" colspan="1" width="6%"><?= $key->n_diskon_2; ?></td>
                                                <td class="text-center" colspan="1" width="8%"><?= $key->v_diskon_2; ?></td>
                                                <td class="text-center" colspan="1" width="6%"><?= $key->n_diskon_3; ?></td>
                                                <td class="text-center" colspan="1" width="8%"><?= $key->v_diskon_3; ?></td>
                                                <td class="text-center" width="14%" valign="center"><?= formatRoundOrInt($key->v_netto, 2); ?></td>
                                            </tr>
                                    <?php
                                            $totalll += $key->v_netto;
                                        }
                                    } ?>
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="8">&nbsp;</th>
                                        <th class="text-right"><?= $this->lang->line("Total"); ?> Rp.</th>
                                        <td colspan="2" class="text-right text-bold-700"><b><?= formatRoundOrInt($totalll, 2); ?></b></td>
                                    </tr>

                                    <tr>
                                        <th class="text-right" colspan="11"><span class="font-medium-3 text-capitalize"><em>(<?= terbilang($totalll); ?>)</em></span></th>
                                    </tr>

                                </tfoot>
                            </table>


                            <!-- invoice total -->
                            <hr class="mt-0 mb-1">
                            <p>&nbsp;</p>
                            <div class="invoice-total mt-0 mb-0">
                                <div class="row">
                                    <div class="col-sm-12 text-right">
                                        <span class="font-medium-3"><strong>Bandung, <?= date('d', strtotime($data->d_document)) . ' ' . getbulan()[date('m', strtotime($data->d_document))] . ' ' . date('Y', strtotime($data->d_document)); ?></strong></span>
                                    </div><br>
                                    <div class="col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table table-xs table-borderless" width="100%;">
                                                <tbody class="text-center">
                                                    <tr>
                                                        <td width="25%;">
                                                            <p class="mb-3">Penerima</p>
                                                        </td>
                                                        <td width="25%;">
                                                            <p class="mb-3"></p>
                                                        </td>
                                                        <td width="25%;">
                                                            <p class="mb-3"></p>
                                                        </td>
                                                        <td width="25%;">
                                                            <p class="mb-3">Disetujui</p>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-muted">
                                                            <p class="mt-1">( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )</p>
                                                        </td>
                                                        <td class="text-muted">
                                                            <p class="mt-1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                        </td>
                                                        <td class="text-muted">
                                                            <p class="mt-1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                        </td>
                                                        <td class="text-muted">
                                                            <p class="mt-1">( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )</p>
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
                </div>

                <!-- buttons section -->
                <div class="col-md-4 col-6 action-btns m-auto no-print">
                    <div class="card">
                        <div class="card-body text-center">
                            <button class="print-button no-print" onclick="window.print();"><span class="print-icon"></span></button>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</body>
<!-- END: Body-->

<script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js"></script>
<script type="text/javascript">
    window.onafterprint = function() {
        var id = '<?= $data->id ?>';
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