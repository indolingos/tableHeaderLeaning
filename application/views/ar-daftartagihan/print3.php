<!DOCTYPE html>
<html>

<head>
    <title>Kontrabon</title>
</head>
<!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
<style type="text/css">
    #kotak {
        border-collapse: collapse;
        border: 1px solid black;
        /*font-weight: bold;*/
    }

    .kotak {
        font-family: Helvetica, Geneva, Arial,
            SunSans-Regular, sans-serif;
        font-size: 11px;
        border-collapse: collapse;
        border: 2px solid black;
        font-weight: bold;
    }

    .border {
        border: solid black 1px;
    }

    .empty {
        padding: 5px;
        border-style: solid;
        border-width: 1px;
        border-color: black;
    }

    .style {
        font-size: 14px;
        font-family: Helvetica, Geneva, Arial, SunSans-Regular,
            sans-serif;
    }

    .style1 {
        font-size: 11px;
        font-family: Helvetica, Geneva, Arial, SunSans-Regular,
            sans-serif;
    }

    .isi {
        font-size: 12px;
        margin: 0px;
        padding-top: 2px;
        padding-bottom: 2px;
        font-family: Helvetica, Geneva, Arial, SunSans-Regular,
            sans-serif;
    }

    .style2 {
        font-size: 12px;
        font-family: Helvetica, Geneva, Arial, SunSans-Regular,
            sans-serif;
    }

    .style3 {
        font-size: 14px;
        font-family: Helvetica, Geneva, Arial, SunSans-Regular,
            sans-serif;
    }

    .button {
        background-color: #008CBA;
        /* Green */
        border: none;
        color: white;
        padding: 15px 32px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        margin: 4px 2px;
        cursor: pointer;
    }

    .button1 {
        font-size: 12px;
        border-radius: 8px;
        box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }

    .hr1 {
        border: 0;
        border-top: 1px dashed #8c8c8c;
        text-align: center;
    }

    .hr3 {
        border: 0;
        height: 1px;
        background-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0));
    }

    .hr4 {
        border: none;
        height: 1px;
        color: #333;
        /* old IE */
        background-color: #333;
        /* Modern Browsers */
    }
</style>
<style type="text/css" media="print">
    .noDisplay {
        display: none;
    }

    @page {
        /* size: auto;
        margin: 25.0px; */
        size: A4;
        margin: 0mm;
    }
</style>

<body>
    <?php if ($jml_customer > 1) { ?>
        <center>
            <h1>Pelanggan Tidak Boleh 2 Dalam 1 Kontrabon!</h1>
        </center>
    <?php } else { ?>
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
            <tr>
                <td colspan="3" class="style"><b><?= check_constant('NmPerusahaan'); ?></b></td>
                <td style="width: 15%;">&nbsp;</td>
                <?php
                /** lokalisasi tanggal */
                $bulan = getBulan();
                $_d = date('d', strtotime($data->d_dt));
                $_m = date('m', strtotime($data->d_dt));
                $_m = sprintf('%02d', $_m);
                $_M = $bulan[$_m];
                $_y = date('Y', strtotime($data->d_dt));
                $d_dt = "$_d $_M $_y";
                ?>
                <td colspan="3" class="style2"><?= check_constant("KotaPerusahaan"); ?>, <?= $d_dt; ?></td>
            </tr>
            <tr>
                <td colspan="3" class="style1"><?= check_constant("AlmtPerusahaan"); ?></td>
                <td>&nbsp;</td>
                <td colspan="3"></td>
            </tr>
            <tr>
                <td colspan="3" class="style2"><?php if (strlen(check_constant("TlpPerusahaan")) > 0) {
                                                    echo "Telp." . check_constant("TlpPerusahaan");
                                                } ?></td>
                <td>&nbsp;</td>
                <td colspan="3" class="style2">Kepada Yth.</td>
            </tr>
            <tr>
                <td colspan="3" class="style" style="font-size: 16px;"><b><?= $data->i_dt_id; ?></b></td>
                <td>&nbsp;</td>
                <td colspan="3" class="style"><b><?= $customer->e_customer_name; ?></b></td>
            </tr>
            <tr>
                <td colspan="3" class="style">
                    <table border="2" width="63%" class="kotak">
                        <tr>
                            <td class="style2" align="center">KONTRA BON
                            </td>
                        </tr>
                    </table>
                </td>
                <td>&nbsp;</td>
                <?php
                $alamat = wordwrap($customer->e_customer_address, 50, "<br>\n");
                ?>
                <td colspan="3" class="style1"><?= $alamat; ?></td>
            </tr>
            <tr>
                <td colspan="7">&nbsp;</td>
            </tr>
        </table>
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
            <tr>
                <td colspan="7"></td>
            </tr>
            <tr>
                <td colspan="7" class="style2"><b>Harap diterima Nota Faktur Berikut ini : </b></td>
            </tr>
            <tr>
                <td colspan="6">
                    <table width="100%" id="kotak" border="1" cellpadding="1" cellspacing="0">
                        <tr>
                            <td class="style3" align="center"><b>No.</b></td>
                            <td class="style3" align="center"><b>Tgl. Nota</b></td>
                            <td class="style3" align="center"><b>Tgl. Jth Tempo</b></td>
                            <td class="style3" align="center"><b>No. Nota</b></td>
                            <td class="style3" align="center"><b>No. Faktur Pajak</b></td>
                            <td class="style3" align="center"><b>DPP</b></td>
                            <td class="style3" align="center"><b>PPN</b></td>
                            <td class="style3" align="center"><b>Total</b></td>
                        </tr>
                        <?php
                        $no      = 1;
                        $totalnota = 0;
                        $totalmaterai = 0;
                        if ($detail) {
                            foreach ($detail as $row) {
                                echo "<tr>
                            <td class='isi' align='center'>$no</td>
                            <td class='isi' align='center'>" . date('d-m-Y', strtotime($row->d_document)) . "</td>
                            <td class='isi' align='center'>" . date('d-m-Y', strtotime($row->d_jatuh_tempo)) . "</td>
                            <td class='isi' align='center'>$row->i_document</td>
                            <td class='isi' align='center'>$row->i_pajak</td>
                            <td class='isi' align='right'>" . number_format($row->v_dpp) . "&nbsp;</td>
                            <td class='isi' align='right'>" . number_format($row->v_ppn) . "&nbsp;</td>
                            <td class='isi' align='right'>" . number_format($row->v_bersih) . "&nbsp;</td></tr>";
                                $no++;
                                $totalnota += $row->v_bersih;
                                $totalmaterai += $row->v_meterai;
                            }
                        }
                        ?>
                        <tr>
                            <td colspan="7" class="isi" align="center"><b>TOTAL KONTRA BON</b></td>
                            <td class='isi' align='right'><b><?= number_format($totalnota); ?></b>&nbsp;</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="6" style="font-size: 12px">&nbsp;</td>
            </tr>
        </table>
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="style2" colspan="2" align="center"><b>Hormat Kami</b></td>
                <td class="style2" colspan="2" align="center"><b>Mengetahui</b></td>
                <td class="style2" colspan="2" align="center"><b>Penerima</b></td>
            </tr>
            <tr>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
            </tr>
            <tr>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
            </tr>
            <tr>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
            </tr>
            <tr>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
                <td class="style2" colspan="2" align="center">&nbsp;</td>
            </tr>
            <tr>
                <?php if (check_constant('TtdKontrabon')) { ?>
                    <td class="style2" colspan="2" align="center">(<b>&nbsp;&nbsp;&nbsp;&nbsp;<?= check_constant("TtdKontrabon"); ?>&nbsp;&nbsp;&nbsp;</b>)</td>
                <?php } else { ?>
                    <td class="style2" colspan="2" align="center">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</td>
                <?php } ?>
                <?php if (check_constant('TtdKontrabonSpv')) { ?>
                    <td class="style2" colspan="2" align="center">(<b>&nbsp;&nbsp;&nbsp;&nbsp;<?= check_constant("TtdKontrabonSpv"); ?>&nbsp;&nbsp;&nbsp;</b>)</td>
                <?php } else { ?>
                    <td class="style2" colspan="2" align="center">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</td>
                <?php } ?>
                <td class="style2" colspan="2" align="center">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</td>
            </tr>
            <tr>
                <td colspan="6">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="6" class="style2"><b><i>NB : - Mohon setiap kontrabon yang sudah diterima dicek dan dikonfirmasikan 2-3 hari, sehubungan dengan e-faktur yang berjalan </i></b></td>
            </tr>
        </table>
        <div class="noDisplay">
            <center><b><a href="#" class="button button1" onclick="window.print();" style="font-family:  Tahoma, Verdana, Arial, Helvetica, sans-serif">Print</a></b></center>
        </div>
    <?php } ?>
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
                'f_kontra_bon': 't'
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