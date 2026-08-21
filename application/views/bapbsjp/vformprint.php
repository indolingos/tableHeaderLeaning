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
    <style type="text/css" media="all">
        {
            size: landscape;
        }

        .lebar {
            margin-left: 10px;
        }
        .huruf {
            FONT-FAMILY: Tahoma, Verdana, Arial, Helvetica, sans-serif;
        }

        .miring {
            font-style: italic;
        }

        .ceKotak {
            background-color: #f0f0f0;
            border-bottom: #000000 1px solid;
            border-top: #000000 1px solid;
            border-left: #000000 1px solid;
            border-right: #000000 1px solid;
        }

        .garis {
            background-color: #000000;
            width: 100%;
            height: 50%;
            font-size: 100px;
            border-style: solid;
            border-width: 0.01px;
            border-collapse: collapse;
            spacing: 1px;
        }

        .garistd {
            border-bottom: 0.01px solid;
            border-left: 0.01px solid;
            font-size: 10px;
        }

        .garistd td {
            border-bottom: 0.01px;
            border-left: 0.01px;
            border-right: 0.01px solid;
            border-top: 0.01px solid;
        }

        .judul {
            font-size: 20px;
            FONT-WEIGHT: normal;
        }

        .nmper {
            font-size: 18px;
            FONT-WEIGHT: normal;
        }

        .isi {
            font-size: 14px;
            font-weight: normal;
            padding: 1px;
        }

        .eusinya {
            font-size: 10px;
            font-weight: normal;
        }

        .ici {
            font-size: 12px;
            font-weight: normal;
        }

        .garisbawah {
            border-top: #000000 0.1px solid;
        }
    </style>
    <style type="text/css" media="print">
        .noDisplay {
            display: none;
        }

        .pagebreak {
            page-break-before: always;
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
                                 BERITA ACARA PENERIMAAN BARANG - SJP (BAPB-SJP)
                                <input type="hidden" id="id" value="<?= $data->id; ?>">
                                <input type="hidden" id="path" value="<?= base_url($this->global['folder']); ?>">
                            </h1>
                            <h3 class="font-large-2 text-uppercase text-primary">
                              NOMOR / TANGGAL : <?= $data->i_document; ?> / <?= date('d-m-Y', strtotime($data->d_document)) ?>
                            </h3>
                        </div>

                        <div class="col-3 d-flex justify-content-end invoice-logo">
                            <img src="<?= base_url(); ?>assets/images/logo/<?= $company->logo; ?>" alt="company-logo" height="94" width="149">
                        </div>
                    </div>
                    <hr class="mt-0 mb-0">
                    
                    <!-- invoice address and contacts -->
                    <div class="row invoice-adress-info">
                        <div class="col-6 to-info">
                            <div class="info-title mb-1">
                                <h4>
                                    <p class="font-medium-3 text-capitalize">
                                       <?= $company->name; ?>
                                    </p>
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="row invoice-adress-info">
                        <div class="col-6 to-info">
                            <div class="info-title mb-1">
                                <h4>
                                    <p class="font-medium-3 text-capitalize">
                                        Kami telah menerima kiriman barang sebagai berikut :<br>
                                        1. Melalui :<br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;Jasa Angkutan : <?php echo $data->e_shipment_list_via_name ?><br>
                                        2. Dengan ball keseluruhan terdiri dari : <?php echo $data->n_bal; ?> BALL,dengan rincian Surat Jalan sbb:<br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;<?= $data->i_sj ?>
                                        <br>
                                        3. Keadaan Pembungkusnya (* <br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;(a) Masih sangat baik dan terjahit rapi <br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;(b) Terjahit, tetapi tidak rapi <br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;(c) Sedikit terbuka (Ada jahitan yang terlepas) <br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;(d) Terbuka jahitannya & pembungkusnya robek <br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;(e) Lain - lainnya (beri penjelasan) <br>
                                        .............................................................................................................................................................................<br>
                                        .............................................................................................................................................................................<br>
                                        .............................................................................................................................................................................<br>
                                        <br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;(* Beri tanda silang pada huruf sesuai kondisi sebenarnya<br>
                                        <br>
                                        4. Barang yang tercantum dibawah ini terdapat ketidaksesuaian<br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;antara Nota/Surat Jalan dengan jumlah yang diterima
                                    </p>
                                </h4>
                            </div>
                        </div>
                    </div>
                    <!--product details table -->
                    <div class="product-details-table mt-0 mb-0">
                        <table class="garistd" cellspacing="0">
                            <thead class="bor">
                                <tr>
                                    <td width="22" align="center">No</td>
                                    <td width="397" align="center">NAMA BARANG</td>
                                    <td width="209" align="center">JUMLAH di SJP</td>
                                    <td width="220" align="center">JUMLAH YG DITERIMA</td>
                                </tr>
                            </thead>

                            <tbody class="bor">
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="22">&nbsp;</td>
                                <td width="397">&nbsp;</td>
                                <td width="209">&nbsp;</td>
                                <td width="220">&nbsp;</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <hr class="mt-0 mb-2">

                        <table class="huruf ici">
                            <tr>
                                <td>KLAIM DILAYANI APABILA BAPB INI DIISI PIHAK PENERIMA DAN DIKIRIM KE <?php echo $company->name; ?></td>
                            </tr>
                        </table>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <br>
                    <!-- invoice total -->
                    <div class="invoice-total">
                        <div class="row">
                            <div class="col-sm-12">
                                <table width="736">
                                    <tr>
                                        <td width="231" rowspan=6><?php echo "<img height=150px; style=\"cursor:hand;\" src=\"" . base_url() . "assets/images/bapb.png\" border=\"0\" alt=\"edit\">"; ?></td>
                                        <td width="159">&nbsp;</td>
                                        <td width="176" align="left" class="huruf ici">Tanda tangan</td>
                                        <td width="150">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td align="center" class="huruf ici">Admin Gudang,</td>
                                        <td align="center" class="huruf ici">pembawa,</td>
                                        <td align="center" class="huruf ici">penerima</td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                    
                                    </tr>
                                    <tr>
                                        <td align="center">(.......................)</td>
                                        <td align="center">(.......................)</td>
                                        <td align="center">(.......................)</td>
                                    </tr>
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