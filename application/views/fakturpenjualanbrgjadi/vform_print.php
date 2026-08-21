<html>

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

<style>
    /* @import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap'); */
</style>

<style type="text/css">
    :root {
        --default-font-size: .9rem;
        --font-size-header: 1.2rem;
        --default-black: #333;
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

    .table-bordered tbody td {
        font-size: var(--default-font-size);
        padding: 1px 8px !important;
    }

    .huruf10 {
        font-size: 10px !important;
        line-height: 0.8;
    }

    .huruf10normal {
        font-size: 10px !important;
    }

@    .huruf12 {
        /* font-size: 12px !important; */
        font-size: var(--default-font-size)
    }

    .huruf13 {
        font-size: 13px !important;
    }

    .juduldok {
        font-size: 1.7rem;
        color: var(--default-black) !important;
        /* line-height: 0px !important; */
    }

    .nota {
        /* text-decoration: underline; */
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
        /* font-size: 12px; */
        font-size: var(--default-font-size);
        margin-top: -0.75rem !important;
        margin-bottom: 0rem !important;
    }

    .p {
        /* font-size: 12px; */
        font-size: var(--default-font-size);
        margin-top: -1rem !important;
        margin-bottom: 1rem !important;
    }

    .isi {
        font-size: var(--default-font-size);
        padding: 1px 8px !important;
    }

    /** custom css */
    table th {
        padding: 8px 4px !important;
        font-weight: 700 !important;
    }

    .no-border {
        border: unset !important;
    }

    .no-border-left {
        border-left: unset !important;
    }

    .no-border-right {
        border-right: unset !important;
    }

    .no-border-top {
        border-top: unset !important;
    }

    .no-border-bottom {
        border-bottom: unset !important;
    }

    .border-bottom-8 {
        border-bottom: 2px solid #888;
    }

    #main-table {
        border-bottom: unset;
    }

    #main-table,
    #main-table thead,
    #main-table thead tr,
    #main-table thead th,
    #main-table tbody,
    #main-table tbody tr,
    #main-table tbody tr td {
        border-left: unset !important;
        border-right: unset !important;
    }

    #main-table thead tr th {
        border-top: 2px solid var(--default-black);
        border-bottom: 2px solid var(--default-black);
    }

    #main-table tbody tr,
    #main-table tbody tr td {
        border-top: unset;
        border-bottom: unset;
    }

    #main-table tbody tr:last-child {
        border-bottom: 2px solid var(--default-black);
    }

    #main-table tfoot,
    #main-table tfoot tr,
    #main-table tfoot td {
        border: unset;
        font-size: var(--default-font-size);
        padding: 1px 8px;
    }

    .line-diskon,
    .line-ppn,
    .line-meterai {
        text-align: right;
        display: flex;
        justify-content: end;
        position: relative;
        border-top: unset !important;
        border-left: unset !important;
        border-right: unset !important;
        border-bottom: 1px solid var(--default-black) !important;
        margin-left: 3rem;
        overflow-y: visible;
    }

    .line-diskon span::before {
        content: "__________";
        font-size: larger;
        position: absolute;
        bottom: 0;
        right: 0;
        transform: translate(-5%, 5%);
    }

    .line-diskon span::after {
        content: "-";
        font-size: larger;
        position: absolute;
        bottom: 0;
        right: 0;
        transform: translate(20%, 20%);
    }

    .line-ppn span::before,
    .line-meterai span::before {
        content: "__________";
        font-size: larger;
        position: absolute;
        bottom: 0;
        right: 0;
        transform: translate(-5%, 5%);
    }

    .line-ppn span::after,
    .line-meterai span::after {
        content: "+";
        font-size: larger;
        position: absolute;
        bottom: 0;
        right: 0;
        transform: translate(20%, 20%);
    }

    .kop {
        line-height: 1.25rem;
    }

    .kop span {
        font-size: var(--default-font-size);
        color: var(--default-black) !important;
        font-weight: 400;
    }

    .catatan {
        /* font-size: smaller; */
    }

    #footer-table .footer-c2 {
        padding: 1px 0px;
        /* padding-right: 4rem; */
    }
</style>
<style type="text/css" media="print">
    .noDisplay {
        display: none !important;
    }

    .pagebreak {
        page-break-before: always;
    }

    @media print {
        .page-break {
            /* display: block; */
            /* page-break-before: always; */
        }

        h1,
        h2,
        .section-title {
            page-break-before: avoid;
            page-break-after: avoid;
        }

        body,
        .container,
        .content {
            margin: 0;
            padding: 0;
            font-size: small;
        }

        .container,
        .content {
            page-break-inside: avoid;
        }

        .container {
            overflow: hidden;
        }

        #footer-table .footer-c2 {
            padding: 1px 0px;
            padding-right: unset;
            min-width: 12.5rem;
        }
    }

    @page {
        size: A4;
        margin: 0mm;
        /* this affects the margin in the printer settings */
    }
</style>
</body>
<?php $header = $data->row(); ?>
<!-- color CSS -->
<div class="white-box printableArea">
    <!-- <table class="isinya" border='0' align="center" width="70%"> -->
    <div class="row kop">
        <div class="col-6">
            <div class="row">
                <div class="col-12" style="display: flex; justify-content: left; align-items:center;">
                    <?php if ($header->logo) { ?>
                        <img src="<?= base_url('/assets/images/logo/' . $header->logo) ?>" alt="" style="width:72px; margin-left: .5rem;">
                    <?php } else { ?>
                        <p>&nbsp;</p>
                    <?php } ?>
                    <h5 style="font-weight: 600 !important; margin-left: .5rem; font-size: 1.25rem"><?= $header->name ?></h5>
                </div>
                <div class="col-12">
                    <div class="row">
                        <div class="col-12">
                            <span><?= $constant['address'] ?><br></span>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <?php if ($constant['telp'] != '') { ?>
                        <div class="row">
                            <div class="col-2"><span>Telp.</span></div>
                            <div class="col"><span>: <?= $constant['telp'] ?></span></div>
                        </div>
                    <?php } ?>
                </div>
                <div class="col-12">
                    <?php if ($constant['fax'] != '') { ?>
                        <div class="row">
                            <div class="col-2"><span>Fax.</span></div>
                            <div class="col"><span>: <?= $constant['fax'] ?></span></div>
                        </div>
                    <?php } ?>
                </div>
                <div class="col-12">
                    <div class="row">
                        <div class="col-2"><span>NPWP</span></div>
                        <div class="col"><span>: <?= $constant['npwp'] ?></span></div>
                    </div>
                </div>
            </div>
            <div class="row">
            </div>
        </div>
        <div class="col-6">
            <div class="row">
                <div class="col-12" style="height: 38px; display: flex; justify-content: right; align-items: end; padding-bottom: 4px;">
                    <span>Kepada Yth,</span>
                </div>
                <div class="col-12 text-right">
                    <span><b><?= $header->e_customer_name ?></b></span>
                </div>
                <div class="col-12 text-right">
                    <span><?= "$header->e_customer_address, $header->e_city_name" ?></h5>
                </div>
                <?php if ($header->i_customer_npwp != '') { ?>
                    <div class="col-12 text-right">
                        <span>NPWP</span>
                        <span>: <?= $header->i_customer_npwp ?></span>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-12 mt-1 text-center">
                    <h5 style="font-weight: 600 !important; color: var(--default-black) !important; margin-bottom:0.25rem; font-size: 1.2rem;">NOTA PENJUALAN</h5>
                </div>
                <div class="col-sm-12 mb-3 ml-3 text-center">
                    <table cellpadding="0" cellspacing="0">
                        <tr>
                            <td></td>
                            <td width="200px" class=" m-l-3">No.Fak</td>
                            <td width="15px" class=" m-l-3">:</td>
                            <td width="auto" class=" m-l-3" style="width: 60vw;"><b><?= $header->i_document ?></b></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td width="200px" class=" m-l-3">No.SJ</td>
                            <td width="15px" class=" m-l-3">:</td>
                            <td width="auto" class=" m-l-3" style="width: 50vw;"><b><?= $header->i_referensi_do; ?></b></td>
                            <td></td>
                        </tr>
                        <?php if (strlen($header->i_referensi_op) > 5) { ?>
                            <tr>
                                <td></td>
                                <td width="200px" class=" m-l-3">No.Order</td>
                                <td width="15px" class=" m-l-3">:</td>
                                <td width="auto" class=" m-l-3" style="width: 50vw;"><b><?= $header->i_referensi_op; ?></b></td>
                                <td></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td></td>
                            <td width="200px" class=" m-l-3">Kode Sales/Kode Lang</td>
                            <td width="15px" class=" m-l-3">:</td>
                            <td width="auto" class=" m-l-3" style="width: 50vw;"><b><?= $header->i_sales . '/' . $header->i_customer; ?></b></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td width="200px" class=" m-l-3">Masa Pembayaran</td>
                            <td width="15px" class=" m-l-3">:</td>
                            <td width="auto" class=" m-l-3" style="width: 50vw;">
                                <b><?= $header->n_top_print ?></b>
                                <span><?= $header->n_top_print == '-' ? '' : 'Hari SETELAH BARANG DITERIMA' ?></span>
                            </td>
                            <td></td>
                        </tr>
                    </table>
                </div>
                <!-- <div class="col-sm-4">
                        <span style="font-size: var(--default-font-size); font-weight: 400; color: var(--default-black) !important; margin-left: 8px;"></span>
                    </div> -->
                <div class="col-sm-12">
                    <div class="table-responsive m-t-0">
                        <table class="table table-bordered" cellpadding="0" cellspacing="0" id="main-table" style="border-left: unset !important; border-right: unset !important;">
                            <thead>
                                <tr>
                                    <th class="text-left" style="width: 3%;">NO</th>
                                    <th width="8%" class="text-center">KODE</th>
                                    <th width="auto" class="text-left">NAMA BARANG</th>
                                    <th width="8%%" class="text-center">UNIT</th>
                                    <th width="16%" class="text-right">HARGA</th>
                                    <th width="20%" class="text-right">JUMLAH</th>
                                </tr>
                            </thead>
                            <tbody class="">
                                <?php $no = 0;
                                if ($datadetail) {
                                    foreach ($datadetail->result() as $rowi) {
                                        $no++;
                                ?>
                                        <tr style="border-top: unset !important; border-bottom: unset !important;">
                                            <td class="text-center" style="border-top: unset !important; border-bottom: unset !important;"><span style="margin-left: 4px;"><?= $no ?></span></td>
                                            <td class="text-center" style="border-top: unset !important; border-bottom: unset !important;"><?= $rowi->i_product_base ?></td>
                                            <td class="text-left" style="border-top: unset !important; border-bottom: unset !important;">
                                                <?php if (strlen($rowi->e_product_basename) > 50) {
                                                    $nam    = substr($rowi->e_product_basename, 0, 50);
                                                } else {
                                                    $nam    = $rowi->e_product_basename . str_repeat(" ", 50 - strlen($rowi->e_product_basename));
                                                }
                                                echo substr($nam, 0, 50);
                                                ?>
                                            </td>
                                            <td class="text-center" style="border-top: unset !important; border-bottom: unset !important;">
                                                <?= formatRoundOrInt($rowi->n_quantity) ?>
                                            </td>
                                            <td class="text-right" style="border-top: unset !important; border-bottom: unset !important;"> <?= formatRoundOrInt($rowi->v_price); ?></td>
                                            <td class="text-right" style="border-top: unset !important; border-bottom: unset !important;"> <?= number_format($rowi->v_total, 2, ',', '.'); ?></td>
                                        </tr>
                                    <?php } ?>
                                    <!-- tambahan baris untuk space -->
                                    <tr>
                                        <td style="height: 5px; border-top: unset !important; border-bottom: unset !important;"></td>
                                    </tr>
                            </tbody>
                    </div>
                <?php } ?>
                </table>
                <?php
                    $hidden = ($header->f_plus_ppn == 't') ? '' : 'hidden' ;
                ?>
                <table class="table" cellpadding="0" cellspacing="0" id="footer-table" style="border-left: unset !important; border-right: unset !important;">
                    <tbody style="border:unset !important">
                        <tr>
                            <td colspan="3" rowspan="11" style="border: unset !important; padding:1px 8px; width: 25rem;">&nbsp;
                                <?php /*
                                <div class="col-sm-12">
                                    <div class="row mt-2">
                                        <div class="col-12" style="display: grid; grid-template-columns: auto 1fr; font-size:smaller">
                                            <div>1.</div>
                                            <div>Barang-barang yang sudah dibeli tidak dapat ditukar/dikembalikan, kecuali ada perjanjian terlebih dahulu.</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12" style="display: grid; grid-template-columns: auto 1fr; font-size:smaller">
                                            <div>2.</div>
                                            <div>Faktur asli merupakan bukti pembayaran yang sah.</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12" style="display: grid; grid-template-columns: auto 1fr; font-size:smaller">
                                            <div>3.</div>
                                            <div>Pembayaran dengan cek/giro berharga baru dianggap sah setelah diuangkan/cair.</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12" style="display: grid; grid-template-columns: auto 1fr; font-size:smaller">
                                            <div>4.</div>
                                            <div>Pembayaran dapat ditransfer ke rekening sebagai berikut :</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12" style="display: grid; grid-template-columns: auto 1fr; font-size:smaller">
                                            <div style="visibility: hidden;">5.</div>
                                            <?php if ($constant['no_rekening'] != '') { ?>
                                                <?php 
                                                if (strpos($constant['no_rekening'], '/', 0) > -1) { ?>
                                                    <div class="box catatan" style="margin-top: .25rem; display: flex; flex-direction: column; border: 2px solid var(--default-black); padding: .5rem; width: fit-content;">
                                                        <span><?= $constant['nama_rekening'] ?></span>
                                                        <?php
                                                        $all_bank_rekening = explode('/', $constant['bank_rekening']);
                                                        $all_nomor_rekening = explode('/', $constant['no_rekening']);

                                                        for ($i = 0; $i < count($all_bank_rekening); $i++) {
                                                            $html = '<div style="display: inline-block;">
                                                                                <span style="margin-bottom: .25rem;">' . $all_bank_rekening[$i] . '</span><span>
                                                                                ' . $all_nomor_rekening[$i] . '</span>
                                                                            </div>';
                                                            echo $html;
                                                        }
                                                        ?>
                                                    </div>

                                                <?php } else { ?>
                                                    <div class="box catatan" style="margin-top: .25rem; display: flex; flex-direction: column; border: 2px solid var(--default-black); padding: .5rem; width: fit-content;">
                                                        <span style="margin-bottom: .25rem;"><?= $constant['nama_rekening'] ?></span>
                                                        <div style="display: inline-block;">
                                                            <span><?= $constant['bank_rekening'] ?> : </span><span><b><?= $constant['no_rekening'] ?></b></span>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div> 
                                */ ?>
                            </td>
                            <td colspan="2" class="footer-c2" style="text-align: right; border: unset !important; font-size: smaller; width: 20 rem;">TOTAL:</td>
                            <td style="text-align: right; border: unset !important; font-weight: 600; padding: 1px 8px;">Rp. <?= number_format($header->v_kotor, 2, ',', '.'); ?></td>
                        </tr>
                        <tr>
                            <!-- <td colspan="4" style="border: unset !important;"></td> -->
                            <td colspan="2" class="footer-c2" style="text-align: right; border: unset !important; font-size: smaller;">DISKON :</td>
                            <td class="line-diskon" style="border: unset !important; overflow: hidden; margin-left: unset; font-weight: 600; padding: 1px 8px;">Rp. <?= number_format($header->v_diskon, 2, ',', '.'); ?><span></span></td>
                        </tr>
                        <tr>
                            <!-- <td colspan="4" style="border: unset !important;"></td> -->
                            <td colspan="2" class="footer-c2" style="text-align: right; border: unset !important; font-size: smaller;">HARGA JUAL :</td>
                            <td style="text-align: right; border: unset !important; font-weight: 600; padding: 1px 8px;">Rp. <?= number_format($header->v_dpp, 2, ',', '.'); ?></td>
                        </tr>
                        <tr <?=  $hidden; ?>>
                            <!-- <td colspan="4" style="border: unset !important;"></td> -->
                            <td colspan="2" class="footer-c2" style="text-align: right; border: unset !important; font-size: smaller;">DPP (<?= @$current_tax->pengali ?>/<?= @$current_tax->pembagi ?> x Harga Jual) :</td>
                            <td style="text-align: right; border: unset !important; font-weight: 600; padding: 1px 8px;">Rp. <?= number_format($header->v_dpp_new, 2, ',', '.'); ?></td>
                        </tr>

                        <?php //$condition_show_meterai = ($header->v_bersih > $header->v_meterai_limit) && ($header->f_plus_meterai == 't') && ($header->f_meterai == 't'); 
                        ?>
                        <?php $condition_show_meterai = $header->v_meterai >= 10000; ?>
                        <?php $style_line_ppn = ($condition_show_meterai) ? '' : 'line-ppn'; ?>
                        <tr <?=  $hidden; ?>>
                            <!-- <td colspan="4" style="border: unset !important;"></td> -->
                            <td colspan="2" class="footer-c2" style="text-align: right; border: unset !important; font-size: smaller;">PPN <?= @$current_tax->pembagi; ?>% :</td>
                            <td class="<?= $style_line_ppn ?>" style="text-align: right; border: unset !important; overflow: hidden; margin-left: unset; font-weight: 600; padding: 1px 8px;">Rp. <?= number_format($header->v_ppn, 2, ',', '.'); ?><span></span></td>
                        </tr>
                        <?php /** kondisi tampilkan & hitung meterai */

                        $label_grand_total = ($header->f_plus_ppn=='t') ? '(Harga Jual, PPN)' : '' ;
                        // $label_grand_total = "(Harga Jual, PPN)";
                        $hitung_meterai = 0;
                        if ($condition_show_meterai) {
                            $label_grand_total = ($header->f_plus_ppn=='t') ? '(Harga Jual, Meterai, PPN)' : '' ;
                            $hitung_meterai = $header->v_meterai;
                        ?>
                            <tr>
                                <!-- <td colspan="4" style="border: unset !important;"></td> -->
                                <td colspan="2" class="footer-c2" style="text-align: right; border: unset !important; font-size: smaller;">BEA METERAI :</td>
                                <td class="line-meterai" style="text-align: right; border: unset !important; overflow: hidden; margin-left: unset; font-weight: 600; padding: 1px 8px;">Rp. <?= number_format($header->v_meterai, 2, ',', '.'); ?><span></span></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <!-- <td colspan="4" style="border: unset !important;"></td> -->
                            <td colspan="2" class="footer-c2" style="text-align: right; border: unset !important; font-size: smaller; font-weight: 600;">NILAI FAKTUR <?= $label_grand_total ?> :</td>
                            <td style="text-align: right; border: unset !important; font-weight: 600; padding: 1px 8px;">Rp. <?= number_format($header->v_bersih + $hitung_meterai, 2, ".", ","); ?> </td>
                        </tr>
                        <!-- penyeimbang -->
                        <!-- <tr><td style="border: unset !important;">&nbsp;</td></tr>
                                <tr><td style="border: unset !important;">&nbsp;</td></tr> -->
                        <!-- <tr><td style="border: unset !important;">&nbsp;</td></tr>
                                <tr><td style="border: unset !important;">&nbsp;</td></tr> -->
                    </tbody>
                </table>
                <div class="col-md-12 text-right">
                    <?php
                    $kata = ucwords(terbilang(round($header->v_bersih)));
                    $tmp = explode("-", $header->d_document);
                    $th = $tmp[0];
                    $bl = $tmp[1];
                    $hr = $tmp[2];
                    $d_op = $hr . " " . month($bl) . " " . $th; ?>
                    <b style="font-size:smaller">(<?= $kata . " Rupiah" ?>)</b>
                </div>
                </div>
                <div class="col-sm-12">
                    <div class="row" style="justify-content: space-between;">
                        <div class="col-sm-9">
                            <div class="col-sm-12">
                                <div class="row mt-2">
                                    <div class="col-12" style="display: grid; grid-template-columns: auto 1fr; font-size:smaller">
                                        <div>1.</div>
                                        <div>Barang-barang yang sudah dibeli tidak dapat ditukar/dikembalikan, kecuali ada perjanjian terlebih dahulu.</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12" style="display: grid; grid-template-columns: auto 1fr; font-size:smaller">
                                        <div>2.</div>
                                        <div>Faktur asli merupakan bukti pembayaran yang sah.</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12" style="display: grid; grid-template-columns: auto 1fr; font-size:smaller">
                                        <div>3.</div>
                                        <div>Pembayaran dengan cek/giro berharga baru dianggap sah setelah diuangkan/cair.</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12" style="display: grid; grid-template-columns: auto 1fr;">
                                        <div>4.</div>
                                        <div>Mohon untuk konfirmasi apabila sudah melakukan pembayaran ke :<br />
                                            <b>HP. <?= $constant['no_telp'] ?> / WA. <?= $constant['no_whatsapp'] ?> UP. <?= $constant['up_nama'] ?></b>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12" style="display: grid; grid-template-columns: auto 1fr;">
                                        <div>5.</div>
                                        <div>Pembayaran dapat ditransfer atas nama : <b><?= $constant['nama_rekening'] ?></b>
                                            <p>Ke rekening :
                                                <b><?= $constant['bank_rekening'] ?> - <?= $constant['no_rekening'] ?></b>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="pull-center m-t-30 text-center">
                                <?php
                                /** lokalisasi tanggal */
                                $tanggal_dokumen = format_bulan($header->d_document);
                                ?>
                                <p class="p" style="font-size: var(--default-font-size); font-weight: 400;"><?= ucwords(strtolower($constant['kota'])) ?>, <?= $tanggal_dokumen ?></p>
                                <p class="p" style="font-size: var(--default-font-size); font-weight: 400; height: 4rem;">SE & O</p>
                                <?php if ($constant['TtdNota']) { ?>
                                    <h5 style="font-size: var(--default-font-size); font-weight: 400; height: 2rem; padding-top: 2.4rem;">(<?= $constant['TtdNota']; ?>)</h5>
                                <?php } else { ?>
                                    <h5 style="font-size: var(--default-font-size); font-weight: 400; height: 2rem; padding-top: 2.4rem;">(...................)</h5>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <?php /*
                <hr class="hr">
                <p class="">
                    <?php date_default_timezone_set('Asia/Jakarta');
                        echo "Tanggal Cetak : " . $tgl = format_bulan(date('Y-m-d')) . ",  Jam : " . date("H:i:s");
                        ?>
                </p>
                */ ?>
        </div>
    </div>
</div>
<div class="noDisplay" style="width: 100%; display:flex; justify-content:center;">
    <div class="text-center"> <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button"> <span><i class="fa fa-print"></i> Print</span> </button> </div>
</div>
<!-- <div class="pagebreak"></div> -->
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
</body>

</html>