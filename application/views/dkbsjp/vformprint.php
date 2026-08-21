<html>

<head>
    <title><?= $title; ?></title>
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
    <style type="text/css">
        :root {
            --default-font-size: .75rem;
            --font-size-header: 1rem;
            --default-black: #111;
        }

        body,
        table tbody,
        table th,
        .catatan {
            /* font-family: "Courier New"Arial, sans-serif; */
            font-family: Tahoma, Verdana, Segoe, sans-serif !important;
            font-weight: 500;
            color: var(--default-black);
            font-size: var(--default-font-size);
            background: unset !important;
        }
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family:
                /*"Courier New"*/
                Arial, sans-serif;
        }

        .header {
            font-size: var(--font-size-header);
            padding: 2px 10px !important;
        }

        .border {
            border-collapse: collapse;
            border: 1px solid var(--default-black);
        }
        
        .nowrap {
            white-space: nowrap !important;
        }

        table th {
            padding: 8px 4px !important;
            font-weight: 700 !important;
        }

        .table-border-black * {
            border-color: #000 !important;
        }

        .table-border-transparent * {
            border-color: transparent !important;
        }
        .card {
            border: 1px solid transparent !important;
        }

        @media print {
            body,
            table tbody,
            table th,
            .catatan {
                font-family: Tahoma, Verdana, Segoe, sans-serif !important;
                font-weight: 500 !important;
                color: var(--default-black) !important;
                font-size: var(--default-font-size) !important;
                background: unset !important;
            }
            h1,
            h2,
            h3,
            h4,
            h5,
            h6 {
                font-family:
                    /*"Courier New"*/
                    Arial, sans-serif;
            }

            .header {
                font-size: var(--font-size-header);
                padding: 2px 10px !important;
            }

            .border {
                border-collapse: collapse;
                border: 1px solid var(--default-black) !important;
            }
            
            .nowrap {
                white-space: nowrap !important;
            }

            table th {
                padding: 8px 4px !important;
                font-weight: 700 !important;
            }

            .table-border-black * {
                border-color: #000 !important;
            }

            .table-border-transparent * {
                border-color: transparent !important;
            }
            .card {
                border: 1px solid transparent !important;
            }
            .noDisplay {
                display: none !important;
            }

            .pagebreak {
                page-break-before: always;
            }
        }

        @page {
            size: A4;
            margin: 0mm;
            /* this affects the margin in the printer settings */
        }
    </style>
</head>

<body>
    <section class="white-box printableArea">
        <div class="row">
            <div class="col-12">
                <!-- using a bootstrap card -->
                <div class="card>
                    <!-- card body -->
                    <div class="card-body p-2 area-print">
                        <div class="invoice-logo-title row">
                            <div class="col-9 d-flex flex-column justify-content-center align-items-start">                                
                                <p class="text-uppercase">
                                    <span class="">Daftar Kiriman Barang</span>
                                    <br><span class="">Nomor : <?= $data->i_document; ?></span>
                                </p>
                            </div>
                            <div class="col-3 d-flex justify-content-end invoice-logo">
                                <img src="<?= base_url(); ?>assets/images/logo/<?= @$company->logo; ?>" alt="company-logo" height="94" width="150">
                            </div>
                        </div>
                        <hr class="mt-0 mb-0">

                        <!-- invoice address and contacts -->
                        <div class="row invoice-adress-info px-0">
                            <div class="col-6 mt-1 from-info">
                                <div class="company-name mb-1">
                                    <input type="hidden" id="id" value="<?= $data->id; ?>">
                                    <input type="hidden" id="path" value="<?= base_url($folder); ?>">
                                    <span class="font-bold"><?= $this->session->e_company_name; ?></span>
                                    <br><span class="">Jenis Pengiriman: <b><?= $data->e_shipment_list_name; ?></b></span>
                                    <br><span class="">Kirim Ke: <b><?= '[' . $data->i_area . '] ' . $data->e_area; ?></b></span>
                                </div>


                            </div>
                            <div class="col-6 mt-1 to-info text-right">
                                <div class="company-name mb-1">
                                    <span class="text-muted  ">&nbsp;</span>
                                    <br><span class="">Kirim Via: <b><?= $data->e_shipment_list_via_name; ?></b></span>
                                    <br><span class="">Nama Supir: <b><?= $data->e_sopir_name; ?></b></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-details-table table-responsive">
                            <table class="table table-border-black table-xs table-bordered mt-0 mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" rowspan="2" class="text-center" width="3%">No</th>
                                        <th scope="col" colspan="3" class="text-center">Debitur</th>
                                        <th scope="col" colspan="2" class="text-center">Surat Jalan</th>
                                        <th scope="col" rowspan="2" class="text-center">Keterangan</th>
                                    </tr>
                                    <tr>
                                        <th scope="col" class="text-center">Nama Gudang</th>
                                        <th scope="col" class="text-center">No SJP</th>
                                        <th scope="col" class="text-center">Tgl SJP</th>
                                        <th scope="col" class="text-center">Tgl SPMB</th>
                                        <th scope="col" class="text-center">Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 0;
                                    $total = 0;
                                    if (count(@$datadetail) > 0) {
                                        foreach ($datadetail as $key) {
                                            $i++;
                                    ?>
                                            <tr>
                                                <td class="text-center"><?= $i; ?></td>
                                                <td><?= $key->e_bagian_name_terima; ?></td>
                                                <td><?= $key->i_document; ?></td>
                                                <td><?= date('d-m-Y', strtotime($key->d_document)); ?></td>
                                                <td><?= date('d-m-Y', strtotime(@$key->d_sr)); ?></td>
                                                <td class="text-right"><?= number_format($key->v_total); ?></td>
                                                <td><?= $key->e_remark; ?></td>
                                            </tr>
                                    <?php
                                            $total += $key->v_total;
                                        }
                                    } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="5" class="text-right">Jumlah Rp. </th>
                                        <th colspan="" class="text-right" style="border-right: 1px solid transparent !important;">
                                            <strong><?= number_format($total); ?></strong>
                                        </th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <hr class="mt-0 mb-1">

                        <!-- invoice total -->
                        <div class="invoice-total">
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <span>Bandung, <?= date('d', strtotime($data->d_document)) . ' ' . getbulan()[date('m', strtotime($data->d_document))] . ' ' . date('Y', strtotime($data->d_document)); ?>&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                </div>
                                <div class="col-sm-12">
                                    <table class="table table-border-transparent nowrap table-borderless table-xs">
                                        <tbody>
                                            <tr>
                                                <td class="text-center" colspan="2">Berangkat</td>
                                                <td class="text-center" colspan="2">Kembali</td>
                                                <td class="text-center" colspan="2">Diterima Oleh,</td>
                                            </tr>
                                            <tr height="49">
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">(Kep.Gudang)</td>
                                                <td class="text-center">(Ekspeditur)</td>
                                                <td class="text-center">(Kep.Gudang)</td>
                                                <td class="text-center">(Ekspeditur)</td>
                                                <td class="text-center">(&nbsp;&nbsp;&nbsp;Kasir&nbsp;&nbsp;&nbsp;)</td>
                                                <td class="text-center">(Adm Piutang)</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-sm-12">
                                    <span class="">Putih : Pusat</span>
                                    <br><span class="">Merah : Admin Piutang</span>
                                    <br><span class="">Kuning : Gudang</span>
                                </div>
                                <div class="col-sm-12">
                                    <br><span class="">*Tanggal Cetak : <?= date('d') . ' ' . getbulan()[date('m')] . ' ' . date('Y') . ' ' . date('H:i:s'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
<div class="noDisplay p-2" style="width: 100%; display:flex; justify-content:center;">
    <div class="text-center"> <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button"> <span><i class="fa fa-print"></i> Print</span> </button> </div>
</div>
<!-- END: Body-->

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

</html>