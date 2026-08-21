<link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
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

    @media print {
        .page-break {
            display: block;
            page-break-before: always;
        }

        /* scale out ke 85% */
        /* body {
            transform: scale(0.85);
            transform-origin: center top;
            width: 100vw;
            height: 100vh;
            margin: 0 auto;
        } */

        @page {
            size: A4;
            margin: 10mm;
        }
    }

    .style {
        padding: 1px 8px;
        size: portrait;
    }

    @page {
        size: Letter;
        margin: 0mm;
        /* margin: 4mm 2mm 2mm 4mm; */
        /* this affects the margin in the printer settings */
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
</style>
<?php
include("php/fungsi.php");
?>
<?php
$hal = 1;
foreach ($data as $row) { ?>
    <!-- color CSS -->
    <div class="white-box printableArea">
        <!-- <table class="isinya" border='0' align="center" width="70%"> -->
        <div class="row">
            <div class="col-sm-12">
                <!--  <hr style="margin-top: -1rem;
                    margin-bottom: 0rem;"> -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="pull-left" style="max-width: 50%;">
                            <address style="display: flex;">     
                                <?php if (check_constant('Logo') != '') { ?>
                                    <img src="<?= base_url(); ?>assets/images/logo/<?= check_constant('Logo'); ?>" alt="company-logo" height="90" width="150" style="margin-right: .5rem;">
                                <?php } ?>
                                <div>
                                    <h4 class="font-bold" style="font-size: 12px; line-height: 10px;margin-top: 3px !important"><?= check_constant('NmPerusahaan'); ?></h4>
                                    <h5 style="font-size: 12px;"><?= check_constant('AlmtPerusahaan'); ?>  </h5>
                                    <h5 style="font-size: 12px;">Telp/Fax : <?= check_constant('TlpPerusahaan') . " / " . check_constant('FaxPerusahaan'); ?>  </h5>
                                    <h5 style="font-size: 12px;"><?= check_constant('KotaPerusahaan'); ?>  </h5>
                                </div>
                            </address>
                        </div>

                        <div class="pull-right text-right" style="max-width: 50%;">
                            <address>
                                <?php $kota_perusahaan = @check_constant('KotaPerusahaan') != null ? check_constant('KotaPerusahaan') : 'Cimahi'; ?>
                                <?php $kota_perusahaan = ucwords(strtolower($kota_perusahaan)); ?>
                                <h4 style="font-size: 12px; line-height: 10px;margin-top: 3px !important"><?= $kota_perusahaan ?>,&nbsp;<?= date('d', strtotime($row->d_op)) . ' ' . $this->fungsi->mbulan(date('m', strtotime($row->d_op))) . ' ' . date('Y', strtotime($row->d_op)); ?></h4>
                                <h5 style="font-size: 12px;">Kepada Yth,</h4>
                                    <h5 class="font-bold" style="font-size: 14px;"><?= $row->e_supplier_name; ?></h4>
                                        <h5 style="font-size: 12px;"><?= $row->e_supplier_address; ?></h5>
                            </address>
                        </div>
                    </div>


                    <div class="col-sm-12">
                        <div class="pull-left">
                            <address style="padding:0px;margin-bottom: 0px !important">
                                <table cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="170px" class="xx text-muted m-l-3" style="font-size: 12px">Tanggal Batas Pengiriman</td>
                                        <td width="10px" class="xx huruf2 text-muted m-l-3" style="font-size: 12px">:</td>
                                        <td width="300px" class="xx huruf2 text-muted m-l-3" style="font-size: 12px"><b><?= $row->d_deliv; ?></b></td>
                                    </tr>
                                </table>
                            </address>
                        </div>
                    </div>

                    <div class="col-sm-12" align="center" style="margin-bottom: 0.5rem; margin-top: 0.5rem !important">
                        <h3 style="font-size: 16px; line-height: 0px;"><b> ORDER PEMBELIAN</b><br></h3>
                    </div>



                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-sm-8">
                                <p class="text-muted" style="font-size: 12px;
                                    margin-bottom: 0rem;"> Dengan hormat, <br>Harap dikirimkan kepada kami, barang sebagai berikut : </p>
                            </div>

                            <div class="col-sm-4">
                                <p class="text-muted" style="font-size: 12px;
                                    margin-bottom: 0rem;"> Cara Pembayaran : <b> <?= ucwords(strtolower($row->jenis_pembelian)); ?> </b><br>Nomor OP : <b> <?= $row->i_op; ?></b> </p>
                            </div>
                        </div>


                    </div>
                    <div class="col-sm-12">
                        <div class="table-responsive m-t-0">
                            <table class="table table-bordered" cellpadding="0" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th style="font-size: 13px; padding: 2px 10px; width: 3%;" class="text-center">No.</th>
                                        <th style="font-size: 13px; padding: 2px 10px;">Nama Barang</th>
                                        <th style="font-size: 13px; padding: 2px 10px;">Satuan</th>
                                        <th style="font-size: 13px; padding: 2px 10px;" class="text-right">Jml</th>
                                        <th style="font-size: 13px; padding: 2px 10px;" class="text-right">Harga</th>
                                        <th style="font-size: 13px; padding: 2px 10px;" class="text-right">Total</th>
                                        <th style="font-size: 13px; padding: 2px 10px;">Ket</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $counter = 0;
                                    if ($data2) {
                                        $hasiltotal = 0;
                                        $total = 0;
                                        $qty   = 0;
                                        foreach ($data2 as $rowi) {
                                            $counter++;
                                            $total = $rowi->n_quantity * $rowi->v_price;
                                            $total = $total;
                                            $qty   = $qty + $rowi->n_quantity;
                                            $hasiltotal = $hasiltotal + $total; ?>

                                            <?php $break = ''; /** page break jika item lebih dari 40 */
                                            if (($counter > 10) && ($counter -1) % 40 == 0) {
                                                $break = 'page-break';
                                            } ?>

                                            <tr>
                                                <td style="font-size: 11px; padding: 1px 8px;" class="text-center <?= $break ?>">
                                                    <?= $counter; ?>
                                                </td>
                                                <td style="font-size: 11px; padding: 1px 8px;">
                                                    <?php
                                                    if (strlen($rowi->e_material_name) > 50) {
                                                        $nam    = substr($rowi->e_material_name, 0, 50);
                                                    } else {
                                                        $nam    = $rowi->e_material_name . str_repeat(" ", 50 - strlen($rowi->e_material_name));
                                                    }
                                                    echo $rowi->i_material . " - " . $nam;
                                                    ?>
                                                </td>
                                                <td style="font-size: 11px; padding: 1px 8px;" class="text-left">
                                                    <?= $rowi->e_satuan_name; ?>
                                                </td>
                                                <td style="font-size: 11px; padding: 1px 8px;" class="text-right">
                                                    <?= $rowi->n_quantity; ?>
                                                </td>
                                                <td style="font-size: 11px; padding: 1px 8px;" class="text-right"> Rp.
                                                    <?= number_format($rowi->v_price, 2, ',', '.'); ?>
                                                </td>
                                                <td style="font-size: 11px; padding: 1px 8px" class="text-right"> Rp.
                                                    <?= number_format($total, 2, ',', '.'); ?>
                                                </td>
                                                <td style="font-size: 11px; padding: 1px 8px;">
                                                    <?= $rowi->remark; ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        <tr>
                                            <td colspan="3" class="text-right" style="font-size: 12px; padding: 0px 8px;border:0;">Total : </td>
                                            <td colspan="1" class="text-right" style="font-size: 12px; padding: 0px 8px;border:0;">
                                                <?= number_format($qty, 2, ',', '.'); ?>
                                            </td>
                                            <td colspan="1" style="font-size: 12px; padding: 0px 8px;border:0;"></td>
                                            <td colspan="1" class="text-right" style="font-size: 12px; padding: 0px 8px;border:0;">Rp.
                                                <?= number_format($hasiltotal, 2, ',', '.'); ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6" style="font-size: 12px; padding: 0px 8px;border:0;" class="huruf nmper text-right"><i>(<?php
                                                                                                                                                    $bilangan = new Terbilang;
                                                                                                                                                    $kata = ucwords($bilangan->eja(round($hasiltotal, 2)));
                                                                                                                                                    $tmp = explode("-", $rowi->d_op);
                                                                                                                                                    $th = $tmp[0];
                                                                                                                                                    $bl = $tmp[1];
                                                                                                                                                    $hr = $tmp[2];
                                                                                                                                                    $d_op = $hr . " " . mbulan($bl) . " " . $th;
                                                                                                                                                    echo $kata . " Rupiah"; ?>)
                                                </i> </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <p class="text-muted" style="font-size: 12px; margin-top: -0.5rem;
                            margin-bottom: -3.5rem;">Demikian surat ini kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih</p> <br>
                    </div>

                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="pull-center m-t-30 text-center">
                                    <p style="font-size: 12px; margin-top: -1rem; margin-bottom: 1rem;">Hormat Kami,</p>
                                    <p style="font-size: 12px; margin-top: -1rem; margin-bottom: 2rem;">Pembuat,</p>
                                    <?php if ($row->e_created != '') { ?>
                                        <h3 style="font-size: 12px;">(&nbsp;&nbsp;&nbsp; <?= $row->e_created; ?> &nbsp;&nbsp;&nbsp;)</h3>
                                    <?php } else { ?>
                                        <h3 style="font-size: 12px;">(...................................)</h3>
                                    <?php } ?>
                                </div>
                            </div>
                            <!--  <div class="col-sm-3">
                                    <div class="pull-center m-t-30 text-center">
                                        <p style="font-size: 12px; margin-top: -1rem; margin-bottom: 1rem;">Tanda Terima,</p>
                                        <h3 style="font-size: 12px;">(...................................)</h3>
                                    </div>
                                </div>-->
                            <div class="col-sm-4">
                                <div class="pull-center m-t-30 text-center">
                                    <p style="font-size: 12px; margin-top: -1rem; margin-bottom: 1rem;">&nbsp;</p>
                                    <p style="font-size: 12px; margin-top: -1rem; margin-bottom: 1rem;">Mengetahui,</p>
                                    <p style="font-size: 12px; margin-top: -1rem; margin-bottom: 1rem;">&nbsp;</p>
                                    <?php switch (true) {
                                        /** kondisi kkn */
                                        case ($_SESSION['id_company'] == 12) : {
                                            ?> <h3 style="font-size: 12px;">(&nbsp;&nbsp;&nbsp; <?= @$row->e_approve; ?> &nbsp;&nbsp;&nbsp;)</h3> <?php 
                                            break;
                                        }

                                        /** kondisi default */
                                        default: 
                                            ?> <h3 style="font-size: 12px;">(...................................)</h3> <?php 
                                        break;
                                    } ?>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="pull-center m-t-30 text-center">
                                    <p style="font-size: 12px; margin-top: -1rem; margin-bottom: 1rem;">&nbsp;</p>
                                    <p style="font-size: 12px; margin-top: -1rem; margin-bottom: 2rem;">Menyetujui,</p> 
                                    <!-- Tirai request dikosongkan aja -->
                                    <?php switch (true) {
                                        /** kondisi kkn */
                                        case ($_SESSION['id_company'] == 12) : {
                                            /** menyetujui oleh Santi atau user atasan dari peng-aprove */
                                            ?> <h3 style="font-size: 12px;">(&nbsp;&nbsp;&nbsp; <?= @$row->e_approve_2; ?> &nbsp;&nbsp;&nbsp;)</h3> <?php 
                                            break;
                                        }

                                        /* kondisi umum */
                                        case (@$row->e_approve != '' && !in_array($_SESSION['id_company'], ['6', '9'])) : {
                                            ?> <h3 style="font-size: 12px;">(&nbsp;&nbsp;&nbsp; <?= $row->e_approve; ?> &nbsp;&nbsp;&nbsp;)</h3> <?php 
                                            break;
                                        }

                                        /** kondisi default */
                                        default: 
                                            ?> <h3 style="font-size: 12px;">(...................................)</h3> <?php 
                                        break;
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <?php /*<hr style="margin-top: 0rem;
                    margin-bottom: 0rem; font-size: 10px;">
                <font face="Courier New" size="2"><?php date_default_timezone_set('Asia/Jakarta');
                                                    echo "Tanggal Cetak : " . $tgl = date("d") . " " . $this->fungsi->mbulan(date("m")) . " " . date("Y") . ",  Jam : " . date("H:i:s"); ?></font>
                */?>
                <div class="row">
                    <span><?= $row->e_remark;?></span>
                <?php } ?>
                </div>
                <div class="noDisplay">
                    <div class="text-center"> <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button"> <span><i class="fa fa-print"></i> Print</span> </button> </div>
                </div>
            </div>
        </div>
        <!-- </table> -->
    </div>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js"></script>
    <script>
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