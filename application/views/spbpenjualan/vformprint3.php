<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        @page {
            size: 241mm 279mm;
            margin: 7mm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Tahoma, Verdana, Arial, Helvetica, sans-serif;
            font-size: 10pt;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        td {
            vertical-align: top;
        }

        .line {
            border-bottom: 1px solid #000;
        }

        .header td {
            padding: 2px;
        }

        .detail {
            padding-top: 15px;
        }

        .detail th {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 4px;
            /* text-align: center; */
            /* font-weight: bold; */
        }

        .detail td {
            height: 22px;
            padding: 2px;
        }

        .footer {
            margin-top: 0px;
        }

        .sign {
            border: 1px solid #000;
            margin-top: 8px;
        }

        .sign th,
        .sign td {
            border: 1px solid #000;
            text-align: center;
            height: 20px;
            font-size: 10px;
        }

        .right {
            text-align: right;
        }

        .left {
            text-align: left;
        }

        .center {
            text-align: center;
        }

        .border {
            border: 1px solid #000;
        }

        .bold {
            font-weight: bold;
        }

        .small {
            font-size: 9pt;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .detail thead {
            display: table-header-group;
        }

        .detail tr {
            page-break-inside: avoid;
        }

        .sign {
            page-break-inside: avoid;
        }

        #kotak {
            border-collapse: collapse;
            font-size: 12px;
            border: 1px solid black;
        }

        .kotak {
            border-collapse: collapse;
            font-size: 12px;
            border: 1px solid black;
        }

        .btn-print {

            position: fixed;
            top: 15px;
            right: 15px;

            display: flex;
            align-items: center;
            gap: 12px;

            padding: 10px 20px;

            border: none;
            border-radius: 30px;

            background: #1976D2;
            color: #fff;

            cursor: pointer;

            font-size: 14px;
            font-weight: bold;

            transition: .3s;

            box-shadow: 0 8px 20px rgba(0, 0, 0, .25);

            z-index: 9999;

        }

        .btn-print:hover {

            background: #1565C0;

            transform: translateY(-2px);

            box-shadow: 0 12px 25px rgba(0, 0, 0, .3);

        }

        /* ========================= */
        /* PRINTER */
        /* ========================= */

        .printer {

            position: relative;

            width: 28px;
            height: 24px;

        }

        /* Kertas */

        .paper {

            position: absolute;

            left: 4px;
            top: -2px;

            width: 20px;
            height: 14px;

            background: #fff;

            border-radius: 2px;

            z-index: 1;

            transition: .35s;

        }

        /* Garis pada kertas */

        .paper:before {

            content: "";

            position: absolute;

            top: 3px;
            left: 3px;

            width: 14px;
            height: 2px;

            background: #bdbdbd;

            box-shadow:
                0 4px #bdbdbd,
                0 8px #bdbdbd;

        }

        /* Body Printer */

        .body {

            position: absolute;

            bottom: 0;

            width: 28px;
            height: 18px;

            background: #424242;

            border-radius: 3px;

            z-index: 2;

        }

        .body:before {

            content: "";

            position: absolute;

            left: 3px;
            right: 3px;
            top: 3px;

            height: 5px;

            background: #616161;

        }

        .body:after {

            content: "";

            position: absolute;

            width: 5px;
            height: 5px;

            right: 4px;
            top: 5px;

            background: #4CAF50;

            border-radius: 50%;

        }

        /* ========================= */
        /* ANIMASI */
        /* ========================= */

        .btn-print:hover .paper {

            animation: printPaper .8s infinite;

        }

        .btn-print:hover .body {

            animation: printerShake .8s infinite;

        }

        @keyframes printPaper {

            0% {

                transform: translateY(0);

            }

            40% {

                transform: translateY(-8px);

            }

            60% {

                transform: translateY(6px);

            }

            100% {

                transform: translateY(0);

            }

        }

        @keyframes printerShake {

            0% {

                transform: translateX(0);

            }

            25% {

                transform: translateX(-1px);

            }

            50% {

                transform: translateX(1px);

            }

            75% {

                transform: translateX(-1px);

            }

            100% {

                transform: translateX(0);

            }

        }

        .btn-print:active {

            transform: scale(.96);

        }

        @media print {

            .btn-print {

                display: none;

            }

            .spb-page {

                page-break-after: always;
                break-after: page;

                page-break-inside: avoid;

            }

            .spb-page:last-child {

                page-break-after: auto;

            }

            table {

                page-break-inside: auto;

            }

            tr {

                page-break-inside: avoid;

            }

            td {

                page-break-inside: avoid;

            }

            /* footer {
                page-break-after: always;
            } */

            /* pre,
            blockquote {
                page-break-inside: avoid;
            } */

        }
    </style>

</head>

<body>
    <div class="spb-page">
        <table class="header">

            <tr>

                <td width="55%">

                    <b><?= strtoupper(check_constant('NmPerusahaan')); ?></b><br>

                    <b>Surat Pemesanan Barang</b><br>

                    (SPB)

                    <br><br>

                    Data Pelanggan

                    <table>

                        <tr>
                            <td width="150">Nama Perusahaan</td>
                            <td width="10">:</td>
                            <td><?= $row->e_customer_name ?></td>
                        </tr>

                        <tr>
                            <td>Alamat</td>
                            <td>:</td>
                            <td><?= $row->e_customer_address ?></td>
                        </tr>

                    </table>

                </td>

                <td width="45%">

                    <table>

                        <tr>
                            <td width="120">No. SPB</td>
                            <td width="10">:</td>
                            <td><?= $row->i_document; ?></td>
                        </tr>

                        <tr>
                            <td>Tgl. Pesan</td>
                            <td>:</td>
                            <td><?= date('d', strtotime($row->d_document)) . ' ' . mbulan(date('m', strtotime($row->d_document))) . ' ' . date('Y', strtotime($row->d_document)); ?></td>
                        </tr>

                        <tr>
                            <td>Kode Sales</td>
                            <td>:</td>
                            <td><?= $row->e_sales; ?></td>
                        </tr>

                        <tr>
                            <td>TOP</td>
                            <td>:</td>
                            <td><?= $row->n_top_print; ?> Hari</td>
                        </tr>

                    </table>

                </td>

            </tr>

        </table>

        <table class="detail">

            <thead>

                <tr>

                    <th width="3%" class="right">No<br>Urut</th>
                    <th width="7%" class="left">Kode<br>Barang</th>
                    <th width="23%" class="left">Nama Barang</th>
                    <th width="9%" class="right">Banyak yang<br>dipesan</th>
                    <th width="10%" class="right">Harga<br>Satuan</th>
                    <th width="10%" class="right">Diskon</th>
                    <th width="9%" class="right">Banyak yang<br>dipenuhi</th>
                    <th class="left">Motif</th>
                </tr>
            </thead>
            <tbody>

                <?php
                $no = 0;
                if ($datadetail) {
                    foreach ($datadetail->result() as $rowi) {
                        $no++;
                ?>
                        <tr>
                            <td class="right"><?= $no; ?></td>
                            <td><?= $rowi->i_product_base; ?></td>
                            <td><?= substr($rowi->e_product_basename, 0, 50); ?></td>
                            <td class="right"><?= $rowi->n_quantity; ?></td>
                            <td class="right"><?= number_format($rowi->v_price, 2); ?></td>
                            <td class="right"><?= number_format($rowi->v_diskon_total, 2); ?></td>
                            <td class="right">________</td>
                            <td><?= $rowi->e_remark; ?></td>
                        </tr>
                <?php
                    }
                } ?>

                <tr>
                    <td colspan="8" style="border-top:1px solid #000;"></td>
                </tr>

            </tbody>

        </table>

        <table class="footer">

            <tr>

                <td width="55%">

                    <table>

                        <tr>
                            <td width="200">Tanggal Daftar</td>
                            <td width="10">:</td>
                            <td><?= ($row->d_join != null or $row->d_join != '') ? date('d', strtotime($row->d_join)) . ' ' . mbulan(date('m', strtotime($row->d_join))) . ' ' . date('Y', strtotime($row->d_join)) : ''; ?></td>
                        </tr>

                        <tr>
                            <td>Plafon</td>
                            <td>:</td>
                            <td>Rp.<?= number_format($row->v_plafon, 2); ?></td>
                        </tr>

                        <tr>
                            <td>Rata-rata Keterlambatan Pelunasan</td>
                            <td>:</td>
                            <td><?= "- Hari"; ?></td>
                        </tr>

                        <tr>
                            <td>Saldo Piutang</td>
                            <td>:</td>
                            <td>Rp. <?= number_format($piutang, 2); ?></td>
                        </tr>

                        <tr>
                            <td>Penjualan</td>
                            <td>:</td>
                            <td></td>
                        </tr>

                    </table>

                </td>

                <td width="45%">

                    <table>

                        <tr>

                            <td width="180" class="right">NILAI KOTOR</td>
                            <td width="10">:</td>
                            <td class="right">Rp. <?= number_format($row->v_kotor, 2); ?></td>
                            <td width="70">&nbsp;</td>

                        </tr>

                        <tr>

                            <td class="right">POTONGAN</td>
                            <td>:</td>
                            <td class="right">Rp. <?= number_format($row->v_diskon, 2); ?></td>

                        </tr>

                        <tr>

                            <td class="right">DPP</td>
                            <td>:</td>
                            <td class="right">Rp. <?= number_format($row->v_dpp, 2); ?></td>

                        </tr>

                        <tr <?= ($this->session->userdata('f_plus_ppn') == 't') ? '' : 'hidden' ?>>

                            <td class="right">PPN (<?= number_format($row->n_ppn); ?>%)</td>
                            <td>:</td>
                            <td class="right">Rp. <?= number_format($row->v_ppn, 2); ?></td>

                        </tr>

                        <tr>

                            <td class="right">NILAI BERSIH</td>
                            <td>:</td>
                            <td class="right">Rp. <?= number_format(round($row->v_bersih), 2); ?></td>

                        </tr>

                    </table>

                </td>

            </tr>

        </table>
        <table width="100%" id="kotak" border="0">
            <tr>
                <td width="10%;">&nbsp;&nbsp;<?= mbulan(date('m', strtotime('-1 month', strtotime($dhistory)))) . " " . date('Y', strtotime('-1 month', strtotime($dhistory))); ?></td>
                <td width="2%;">:</td>
                <td width="14%;">Rp. <?= number_format($history->v_total1, 2); ?></td>
                <td width="10%;">&nbsp;&nbsp;<?= mbulan(date('m', strtotime('-2 month', strtotime($dhistory)))) . " " . date('Y', strtotime('-2 month', strtotime($dhistory))); ?></td>
                <td width="2%;">:</td>
                <td width="14%;">Rp. <?= number_format($history->v_total2, 2); ?></td>
                <td width="10%;">&nbsp;&nbsp;<?= mbulan(date('m', strtotime('-3 month', strtotime($dhistory)))) . " " . date('Y', strtotime('-3 month', strtotime($dhistory))); ?></td>
                <td width="2%;">:</td>
                <td width="14%;">Rp. <?= number_format($history->v_total3, 2); ?></td>
            </tr>
            <tr>
                <td width="10%;">&nbsp;&nbsp;<?= mbulan(date('m', strtotime('-4 month', strtotime($dhistory)))) . " " . date('Y', strtotime('-4 month', strtotime($dhistory))); ?></td>
                <td width="2%;">:</td>
                <td width="14%;">Rp. <?= number_format($history->v_total4, 2); ?></td>
                <td width="10%;">&nbsp;&nbsp;<?= mbulan(date('m', strtotime('-5 month', strtotime($dhistory)))) . " " . date('Y', strtotime('-5 month', strtotime($dhistory))); ?></td>
                <td width="2%;">:</td>
                <td width="14%;">Rp. <?= number_format($history->v_total5, 2); ?></td>
                <td width="10%;">&nbsp;&nbsp;<?= mbulan(date('m', strtotime('-6 month', strtotime($dhistory)))) . " " . date('Y', strtotime('-6 month', strtotime($dhistory))); ?></td>
                <td width="2%;">:</td>
                <td width="14%;">Rp. <?= number_format($history->v_total6, 2); ?></td>
            </tr>
        </table>

        <table class="sign kotak">

            <tr>

                <th rowspan="2" width="12%">Tgl & Jam<br>Terima SPB</th>

                <th colspan="3">Gudang</th>

                <th colspan="3">Serah Terima Gudang</th>

                <th width="8%">MD</th>

                <th colspan="3">Trf & Terima Nota</th>

                <th width="8%">AR</th>

                <th width="8%">FADH</th>

                <th width="8%">SDH</th>

            </tr>

            <tr>


                <th>Cek I</th>
                <th>Cek II</th>
                <th>Cek III</th>

                <th>I</th>
                <th>II</th>
                <th>III</th>

                <th></th>

                <th>I</th>
                <th>II</th>
                <th>III</th>

                <th></th>
                <th></th>
                <th></th>

            </tr>

            <tr style="height:45px;">

                <td></td>

                <td></td>
                <td></td>
                <td></td>

                <td></td>
                <td></td>
                <td></td>

                <td></td>

                <td></td>
                <td></td>
                <td></td>

                <td></td>
                <td></td>
                <td></td>

            </tr>

        </table>
        <button class="btn-print" onclick="printSPB()">

            <span class="printer">

                <span class="paper"></span>

                <span class="body"></span>

            </span>

            <span>Cetak SPB</span>

        </button>
    </div>
</body>

</html>
<script>
    function printSPB() {

        const btn = document.querySelector('.btn-print');

        btn.disabled = true;

        btn.innerHTML = `
        <span class="printer">
            <span class="paper"></span>
            <span class="body"></span>
        </span>
        <span>Mencetak...</span>
    `;

        setTimeout(function() {

            window.print();

            btn.disabled = false;

            btn.innerHTML = `
            <span class="printer">
                <span class="paper"></span>
                <span class="body"></span>
            </span>
            <span>Cetak SPB</span>
        `;

        }, 300);

    }
</script>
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
