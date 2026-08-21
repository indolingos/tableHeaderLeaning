<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <style>
        .nowrap {
            white-space: nowrap !important;
        }
    </style>
</head>
<link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
<style type="text/css">
    .header {
        font-size: 13px;
        padding: 2px 10px !important;
    }

    .table-bordered tfoot th {
        border: 0 !important;
        font-size: 12px;
        padding: 0px 8px !important;
    }

    .border {
        border-collapse: collapse;
        border: 1px solid #8d9ea7;
    }

    .table-bordered tbody td {
        font-size: 11px;
        padding: 1px 8px !important;
    }

    .huruf10 {
        font-size: 10px !important;
        line-height: 0.8;
    }

    .huruf10normal {
        font-size: 10px !important;
    }

    .huruf11 {
        font-size: 11px !important;
    }

    .huruf12 {
        font-size: 12px !important;
    }

    .huruf13 {
        font-size: 13px !important;
    }

    .juduldok {
        font-size: 30px;
        line-height: 0px !important;
    }

    .nota {
        text-decoration: underline;
        font-weight: 400;
    }

    .nmperusahaan {
        font-size: 14px;
        line-height: 10px !important;
    }

    .hrna {
        margin-top: -1rem !important;
        margin-bottom: 0rem !important;
    }

    .hr {
        margin-top: 0rem !important;
        margin-bottom: 0rem !important;
        font-size: 9px;
    }

    .pna {
        font-size: 12px;
        margin-top: -0.75rem !important;
        margin-bottom: 0rem !important;
    }

    .p {
        font-size: 12px;
        margin-top: -1rem !important;
        margin-bottom: 1rem !important;
    }

    .isi {
        font-size: 11px;
        padding: 1px 8px !important;
    }

    /** custom css */
    .no-border { border: unset !important; }
    .no-border-left { border-left: unset !important; }
    .no-border-right { border-right: unset !important; }
    .no-border-top { border-top: unset !important; }
    .no-border-bottom { border-bottom: unset !important; }
    .border-bottom-8 { border-bottom: 2px solid #888; }
</style>
<style type="text/css" media="print">
    .noDisplay {
        display: none;
    }

    .pagebreak {
        page-break-before: always;
    }

    @media print {
        .page-break {
            display: block;
            page-break-before: always;
        }            
    }

    @page {
        size: Letter;
        margin: 0mm;
        /* this affects the margin in the printer settings */
    }
</style>
<?php $header = $data->row(); ?>
    <!-- color CSS -->
    <div class="white-box printableArea">
        <!-- <table class="isinya" border='0' align="center" width="70%"> -->
        <div class="row">
            <div class="col-sm-12">
                <img src="<?= base_url('/assets/images/logo/' . $header->logo) ?>" alt="" style="width:64px; float:left;">
                <div class="row justify-content-center mb-4">
                    <address style="padding:0px">
                        <h3 class="juduldok"><b><?= $header->name ?></b><br></h3>
                    </address>
                </div>
                <hr class="hrna">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="pull-left">
                            <address>
                                <h4 class="huruf12" style="margin-bottom: unset;">Kepada Yth,</h4>
                                <h4 class="font-bold nmperusahaan" style="margin-top: unset;"><?= $header->e_customer_name; ?></h4>
                                <h5 class="huruf10"><b><?= "$header->e_customer_address, $header->e_city_name" ?><b></h5>
                            </address>
                        </div>
                        <div class="pull-right text-right mt-4">
                            <address>
                                <h4 class="juduldok nota">NOTA PENJUALAN</h4>
                            </address>
                        </div>
                    </div>
                </div>
                <hr class="hrna">
                <div class="row">
                    <div class="col-sm-12">
                        <address style="padding:0px">
                            <div class="d-flex justify-content-between p-0 mt-2">
                                <table cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="145px" class="text-muted m-l-3 huruf12">Kode Lang</td>
                                        <td width="15px" class="text-muted m-l-3 huruf12">:</td>
                                        <td width="auto" class="m-l-3 huruf12" style="width: 50vw;"><b><?= $header->i_customer; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td width="145px" class="text-muted m-l-3 huruf12">Nomor SPB</td>
                                        <td width="15px" class="text-muted m-l-3 huruf12">:</td>
                                        <td width="auto" class="m-l-3 huruf12" style="width: 50vw;"><b><?= $header->i_referensi_op; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td width="130px" class="text-muted m-l-3 huruf12">Nomor SJ</td>
                                        <td width="15px" class="text-muted m-l-3 huruf12">:</td>
                                        <td width="auto" class="m-l-3 huruf12" style="width: 50vw;"><b><?= $header->i_referensi_do; ?></b></td>
                                    </tr>                                    
                                </table>
                                <table cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="130px" class="text-muted m-l-3 huruf12">Nomor Nota</td>
                                        <td width="15px" class="text-muted m-l-3 huruf12">:</td>
                                        <td width="150px" class="m-l-3 huruf12"><b><?= $header->i_document; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td width="130px" class="text-muted m-l-3 huruf12">Tanggal Nota</td>
                                        <td width="15px" class="text-muted m-l-3 huruf12">:</td>
                                        <td width="150px" class="m-l-3 huruf12"><b><?= format_bulan($header->d_document); ?></b></td>
                                    </tr>
                                    <tr>
                                        <?php 
                                        $jatuh_tempo = "";
                                        if ($header->d_jatuh_tempo != null) {
                                            $jatuh_tempo = format_bulan($header->d_jatuh_tempo);
                                        }                                         
                                        ?>
                                        <!-- <td width="145px" class="text-muted m-l-3 huruf12">Tanggal Jatuh Tempo</td> -->
                                        <td width="145px" class="text-muted m-l-3 huruf12">TOP</td>
                                        <td width="15px" class="text-muted m-l-3 huruf12">:</td>
                                        <td width="0" class="m-l-3 huruf12"><b><?= $header->n_customer_toplength ?></b></td>
                                    </tr>
                                </table>                                
                            </div>
                        </address>
                        <!-- </div> -->
                    </div>
                    <!-- <div class="col-sm-12">
                        <p class="text-muted pna"> Harap diterima barang-barang berikut ini : </p>
                    </div> -->
                    <div class="col-sm-12">
                        <div class="table-responsive m-t-0">
                            <table class="table table-bordered" cellpadding="0" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th width="3%" class="text-center header">No.</th>
                                        <th width="auto"class="header">Nama Barang</th>
                                        <th width="8%%" class="text-right header">Qty</th>
                                        <th width="16%" class="text-right header">Harga</th>
                                        <th width="16%" class="text-right header">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 0; if ($datadetail) {
                                            foreach ($datadetail->result() as $rowi) {
                                                $no++;
                                                ?>
                                            <tr>
                                                <td class="text-center"><?= $no; ?></td>
                                                <td>
                                                    <?php if (strlen($rowi->e_product_basename) > 50) {
                                                                    $nam    = substr($rowi->e_product_basename, 0, 50);
                                                                } else {
                                                                    $nam    = $rowi->e_product_basename . str_repeat(" ", 50 - strlen($rowi->e_product_basename));
                                                                }
                                                                echo substr($rowi->i_product_base . " - " . $nam, 0, 50);
                                                                ?>
                                                </td>
                                                <td class="text-right">
                                                    <?= "$rowi->n_quantity $rowi->i_satuan_code" ?>
                                                </td>
                                                <td class="text-right"> Rp. <?= number_format($rowi->v_price, 2, ',', '.'); ?></td>
                                                <td class="text-right"> Rp. <?= number_format($rowi->v_total, 2, ',', '.'); ?></td>
                                                <!-- <td><?= $rowi->e_remark; ?></td> -->
                                            </tr>
                                        <?php } ?>
                                </tbody>
                                
                                <tbody>
                                    <tr>
                                        <td rowspan="9" colspan="2" style="padding-top: .5rem !important; border-right:unset !important; border-bottom:unset !important;">
                                            <div class="border p-1 m-1">
                                                <span class="huruf10normal">
                                                    1. Barang-barang yg sudah dibeli tidak dapat ditukar/dikembalikan, kecuali ada perjanjian terlebih dahulu <br>
                                                    2. Faktur asli merupakan bukti pemayaran yg sah <br>
                                                    3. Pembayaran dgn cek/giro baru dianggap sah setelah diuangkan
                                                </span>
                                            </div>
                                            <div class="border p-1 m-1 text-center">
                                                <span class="font-bold">
                                                    Untuk Pembayaran dengan Giro / Transfer Mohon dibukukan <br> A/N : <?= check_constant('NmPerusahaan'); ?> <br>
                                                    <?= check_constant('BCABandung'); ?> <br>
                                                    A/C :
                                                    Mohon Cantumkan Nama dan Nomor Nota
                                                </span>
                                            </div>
                                        </td>
                                        <td style="padding-top: .5rem; border:unset !important;"></td>
                                        <td class="text-right border-bottom-8"
                                            style="border-left: unset !important; border-right: unset !important; border-top: unset !important; vertical-align: bottom;  padding-top: .5rem !important;">
                                            <div style="display: inline-block;">Total:</div>
                                        </td>
                                        <td class="text-right font-bold" style="border-top: unset !important; border-left: unset !important; vertical-align: bottom; padding-top: .5rem !important;">
                                            Rp. <?= number_format($header->v_kotor, 2, ',', '.'); ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border:unset !important;"></td>
                                        <td class="text-right border-bottom-8"
                                            style="border-left: unset !important; border-right: unset !important; border-top: unset !important;
                                            vertical-align: bottom;">
                                            Diskon:
                                        </td>
                                        <td class="text-right font-bold" style="border-top: unset !important; border-left: unset !important; vertical-align: bottom; padding-top: .5rem !important;">
                                            Rp. <?= number_format($header->v_diskon, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td style="border:unset !important;"></td>
                                        <td class="text-right border-bottom-8"
                                            style="border-left: unset !important; border-right: unset !important; border-top: unset !important;
                                            vertical-align: bottom; ">DPP:</td>
                                        <td class="text-right font-bold" style="border-top: unset !important; border-left: unset !important; vertical-align: bottom; padding-top: .5rem !important;">
                                            Rp. <?= number_format($header->v_dpp, 2, ',', '.'); ?></td>
                                    </tr>                                    
                                    <tr>
                                        <td style="border:unset !important;"></td>
                                        <td class="text-right border-bottom-8"
                                            style="border-left: unset !important; border-right: unset !important; border-top: unset !important;
                                            vertical-align: bottom; ">PPN (<?= $header->n_ppn; ?>%) :</td>
                                        <td class="text-right font-bold" style="border-top: unset !important; border-left: unset !important; vertical-align: bottom; padding-top: .5rem !important;">
                                            Rp. <?= number_format($header->v_ppn, 2, ',', '.'); ?></td>
                                    </tr>
                                    <?php if ($header->v_meterai > 0) { ?>
                                        <tr>
                                            <td style="border:unset !important;"></td>
                                            <td class="text-right border-bottom-8"
                                                style="border-left: unset !important; border-right: unset !important; border-top: unset !important;
                                                vertical-align: bottom; ">Bea Materai</td>
                                            <td class="text-right font-bold" style="border-top: unset !important; border-left: unset !important; vertical-align: bottom; padding-top: .5rem !important;">
                                                Rp. <?= number_format($header->v_meterai, 2, ',', '.'); ?></td>
                                        </tr>
                                    <?php } ?>
                                    <tr>
                                        <td style="border:unset !important;"></td>
                                        <td class="text-right border-bottom-8 font-bold"
                                            style="border-left: unset !important; border-right: unset !important; border-top: unset !important;
                                            vertical-align: bottom;">Grand Total</td>
                                        <td class="text-right font-bold" style="border-top: unset !important; border-left: unset !important; vertical-align: bottom; padding-top: .5rem !important;">
                                            Rp. <?= number_format(round($header->v_bersih + $header->v_meterai), 2, ',', '.'); ?> </td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" 
                                            class="text-right border-bottom-8 huruf nmper text-right"
                                            style="border-left: unset !important; border-right: unset !important; border-top: unset !important;
                                            font-size: 12px; padding: 8px 8px;border:0;">
                                            <i>
                                                (<?php
                                                            $kata = ucwords(terbilang(round($header->v_bersih)));
                                                            $tmp = explode("-", $header->d_document);
                                                            $th = $tmp[0];
                                                            $bl = $tmp[1];
                                                            $hr = $tmp[2];
                                                            $d_op = $hr . " " . month($bl) . " " . $th;
                                                            echo $kata . " Rupiah"; ?>)
                                            </i>
                                        </th>
                                    </tr>
                                </tbody>
                                <?php } ?>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="pull-center m-t-30 text-center">
                                    <p class="p">SE & O</p>
                                    <h3 class="huruf12">(...................................)</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="hr">
                <p class="text-muted huruf12">
                    <?php date_default_timezone_set('Asia/Jakarta');
                        echo "Tanggal Cetak : " . $tgl = format_bulan(date('Y-m-d')) . ",  Jam : " . date("H:i:s");
                        ?>
                </p>
                <div class="row"></div>

                <div class="noDisplay">
                    <div class="text-center"> <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button"> <span><i class="fa fa-print"></i> Print</span> </button> </div>
                </div>
            </div>
        </div>
        <!-- </table> -->
    </div>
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