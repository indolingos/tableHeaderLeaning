<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title><?= $title; ?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />

    <style type="text/css" media="all">
        * {
            size: landscape;
        }

        @page {
            size: Letter;
            margin: 0mm;
            /* this affects the margin in the printer settings */
        }

        .huruf {
            FONT-FAMILY: Tahoma, Verdana, Arial, Helvetica, sans-serif;
        }

        .miring {
            font-style: italic;

        }

        .wrap {
            margin: 0 auto;
            text-align: left;
        }

        .ceKotak {
            background-color: #f0f0f0;
            border-bottom: #80c0e0 1px solid;
            border-top: #80c0e0 1px solid;
            border-left: #80c0e0 1px solid;
            border-right: #80c0e0 1px solid;
        }

        .kotak {
            border-collapse: collapse;
            border-bottom-width: 0px;
            border-right-width: 0px;
            border-bottom: #000000 0.1px solid;
            border-left: #000000 0.1px solid;
            border-right: #000000 0.1px solid;
            border-top: #000000 0.1px solid;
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

        .garis td {
            background-color: #FFFFFF;
            border-style: solid;
            border-width: 0.01px;
            font-size: 10px;
            FONT-WEIGHT: normal;
            padding: 1px;
        }

        .garisy {
            background-color: #000000;
            width: 100%;
            height: 50%;
            border-style: solid;
            border-width: 0.01px;
            border-collapse: collapse;
            spacing: 1px;
        }

        .garisy td {
            background-color: #FFFFFF;
            border-style: solid;
            border-width: 0.01px;
            padding: 1px;
        }

        .garisx {
            background-color: #000000;
            width: 100%;
            height: 50%;
            border-style: none;
            border-collapse: collapse;
            spacing: 1px;
        }

        .garisx td {
            background-color: #FFFFFF;
            border-style: none;
            font-size: 10px;
            FONT-WEIGHT: normal;
            padding: 1px;
        }

        .judul {
            font-size: 12px;
            FONT-WEIGHT: normal;
        }

        .nmper {
            margin-top: 0;
            font-size: 10px;
            FONT-WEIGHT: normal;
        }

        .isi {
            font-size: 10px;
            font-weight: normal;
        }

        .eusinya {
            font-size: 8px;
            font-weight: normal;
        }

        .garisbawah {
            border-bottom: #000000 0.1px solid;
        }

        .garisatas {
            border-top: #000000 0.1px solid;
        }

        .gariskiri {
            border-left: #000000 1px solid;
        }

        .gariskanan {
            border-right: #000000 1px solid;
        }

        .nobawah {
            border-bottom: #000000 0px solid;
        }

        .print-button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            color: white;
            background: linear-gradient(135deg, #6db3f2, #1e69de);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .print-button:hover {
            background: linear-gradient(135deg, #1e69de, #6db3f2);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }

        .print-button:active {
            transform: translateY(0);
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
        }
    </style>
    <style type="text/css" media="print">
        .noDisplay {
            display: none;
        }

        .pagebreak {
            page-break-before: auto;
        }
    </style>
</head>

<body>
    <?php
    $i_supplier_npwp = '00.000.000.0.000.000';
    if (@$data->i_supplier_npwp != null) {
        $i_supplier_npwp = $data->i_supplier_npwp;
    }
    if (@$data->d_faktur_pajak != '') {
        $tmp = explode("-", $data->d_faktur_pajak);
        $thn = $tmp[0];
        $th = $tmp[0];
        $bl = $tmp[1];
        $hr = $tmp[2];
        $data->d_faktur_pajak = $hr . " " . month($bl) . " " . $th;
    }
    ?>
    <table width="80%" class="nmper" border="0" style="margin-left: auto; margin-right: auto;">
        <tr>
            <td colspan="5" class="gariskiri gariskanan garisatas garisbawah" style="padding-top: .75rem;">&nbsp;&nbsp;&nbsp;P E M B E L I<br>
                &nbsp;&nbsp;&nbsp;Nama&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp; <?= strtoupper(check_constant("NmPerusahaan")); ?><br>
                &nbsp;&nbsp;&nbsp;Alamat&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;<?= check_constant("AlmtPerusahaan"); ?><br>
                &nbsp;&nbsp;&nbsp;NPWP&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;<?= check_constant("NPWPPerusahaan"); ?><br>
            </td>
        </tr>
        <tr>
            <td colspan=5 align="center" class="judul gariskiri gariskanan" style="padding-top: 4px; padding-bottom: 4px;">D E B E T &nbsp; N O T A
            </td>
        </tr>
        <tr>
            <td colspan=5 align="center" class="gariskiri gariskanan">Nomor <?= $data->i_document; ?></td>
        </tr>
        <tr>
            <?php $i_faktur_pajak = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
            $d_faktur_pajak = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; ?>
            <?php if (@$data->i_faktur_pajak != '') {
                $i_faktur_pajak = $data->i_faktur_pajak;
            }

            if (@$data->d_faktur_pajak != '') {
                $d_faktur_pajak = $data->d_faktur_pajak;
            }
            ?>

            <td align="center" colspan="5" class="gariskiri gariskanan garisbawah">
                &nbsp;&nbsp;&nbsp;(Atas Faktur Pajak No. <?= $i_faktur_pajak; ?> &nbsp;&nbsp;&nbsp;Tanggal <?= $d_faktur_pajak ?>)
            </td>
        </tr>
        <tr>
            <td colspan=5 class="gariskiri gariskanan"><br>&nbsp;&nbsp;&nbsp;K E P A D A &nbsp;&nbsp; P E N J U A L<br>
                &nbsp;&nbsp;&nbsp;Nama&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?= $data->e_supplier_name; ?><br>
                &nbsp;&nbsp;&nbsp;Alamat&nbsp;&nbsp;&nbsp;:&nbsp;<?= $data->e_supplier_address . " " . $data->e_supplier_city; ?><br>
                &nbsp;&nbsp;&nbsp;NPWP&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?= $data->i_supplier_npwp; ?>
            </td>
        </tr>
        <tr>
            <td align="center" class="gariskiri garisbawah garisatas">No <br> Urut
            </td>
            <td align="center" class="gariskiri garisbawah garisatas">Macam dan Jenis BKP
            </td>
            <td align="center" class="gariskiri garisbawah garisatas">Kuantum*
            </td>
            <td align="center" class="gariskiri garisbawah garisatas">Harga Satuan<br>Menurut Faktur Pajak (Rp.)
            </td>
            <td align="center" class="gariskiri garisbawah garisatas gariskanan">Harga jual BKP (Rp.)
            </td>
        </tr>
        <?php
        $i = 0;
        $total = 0;
        $jdis = 0;
        $jds = 0;
        $dppp = 0;
        $pppn = 0;
        $el = 0;
        if (@$detail) {
            foreach ($detail as $rowi) {
                $i++;

        ?>
                <tr>
                    <td align="center" style="width:5%" class="gariskiri"><?= $i; ?>&nbsp;&nbsp;</td>
                    <?php $product = $rowi->e_material_name;
                    if ($rowi->i_product_base != '') {
                        $product = $rowi->i_product_base;
                    }

                    ?>
                    <td align="left" style="width:39%" class="gariskiri">&nbsp;<?= $product; ?></td>
                    <td align="right" style="width:7%" class="gariskiri"><?= $rowi->n_retur . " " . $rowi->i_satuan_code ?>&nbsp;&nbsp;</td>
                    <td align="right" style="width:17%; min-width: 68px;" class="gariskiri"><?= number_format($rowi->v_price, 2); ?>&nbsp;&nbsp;</td>
                    <td align="right" style="width:17%; min-width: 68px;" class="gariskiri gariskanan"><?= number_format($rowi->v_gross, 2); ?>&nbsp;&nbsp;</td>
                </tr>
            <?php }
        }
        do { ?>
            <tr>
                <td align="right" class="gariskiri">&nbsp;</td>
                <td align="left" class="gariskiri">&nbsp;</td>
                <td align="right" class="gariskiri">&nbsp;</td>
                <td align="right" class="gariskiri">&nbsp;</td>
                <td align="right" class="gariskiri gariskanan">&nbsp;</td>
            </tr>
        <?php
            $i++;
        } while ($i <= 25); ?>
        <!-- <tr>
				<td align="right" class="gariskiri">&nbsp;</td>
				<td align="left" class="gariskiri">&nbsp;</td>
				<td align="left" class="gariskiri">&nbsp;Jumlah</td>
				<td align="right" class="gariskiri"><?php //echo number_format($data->v_total, 2) 
                                                    ?>&nbsp;&nbsp;</td>
				<td align="right" class="gariskiri gariskanan">&nbsp;</td>
			</tr> -->
        <!-- <tr>
				<td align="right" class="gariskiri garisbawah">&nbsp;</td>
				<td align="left" class="gariskiri garisbawah">&nbsp;</td>
				<td align="right" class="gariskiri garisbawah">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Potongan</td>
				<td align="right" class="gariskiri garisbawah"><?php // echo number_format($data->v_diskon, 2) 
                                                                ?>&nbsp;&nbsp;</td>
				<td align="left" class="gariskiri garisbawah"></td>
				<td align="right" class="gariskiri gariskanan garisbawah"></td>
			</tr> -->
        <?php
        $tmp = explode("-", $data->d_document);
        $th = $tmp[0];
        $bl = $tmp[1];
        $hr = $tmp[2];
        $data->d_document = $hr . " " . month($bl) . " " . $th;
        $kota = check_constant('KotaPerusahaan') . ",  " . $data->d_document . "         ";
        ?>
        <tr>
            <td colspan="4" class="garisatas gariskiri">&nbsp;&nbsp;&nbsp;Jumlah Harga Jual BKP yang dikembalikan</td>
            <td align="right" class="garisatas gariskiri gariskanan" width="195px"><?= number_format($data->v_gross); ?>&nbsp;&nbsp;</td>
        </tr>
        <?php if ((int) @$data->v_diskon > 0) { ?>
            <tr>
                <td colspan="4" class="garisatas gariskiri">&nbsp;&nbsp;&nbsp;Dikurangi Potongan Harga</td>
                <td align="right" class="garisatas gariskiri gariskanan" width="195px"><?= number_format($data->v_diskon); ?>&nbsp;&nbsp;</td>
            </tr>
        <?php } ?>
        <tr>
            <td colspan="4" class="garisatas gariskiri">&nbsp;&nbsp;&nbsp;PPN yang diminta kembali</td>
            <?php $v_total_ppn = ((int) @$data->v_ppn > 0) ? number_format($data->v_ppn) : '-'; ?>
            <td align="right" class="garisatas gariskiri gariskanan" width="195px"><?= $v_total_ppn ?>&nbsp;&nbsp;</td>
        </tr>
        <tr>
            <?php $v_total_ppn_bm = '-'; ?>
            <td colspan="4" class="garisatas gariskiri garisbawah">&nbsp;&nbsp;&nbsp;PPnBM yang diminta kembali</td>
            <td align="right" class="garisatas gariskiri garisbawah gariskanan" width="195px"><?= $v_total_ppn_bm ?>&nbsp;&nbsp;</td>
        </tr>
        <tr>
            <td align="center" colspan="5" class="gariskiri gariskanan garisbawah"><?= $kota; ?><br>
                Pembeli<br><br><br><br>
                (...........................................)
            </td>
        </tr>
        <tr>
            <td colspan="5" class="gariskanan gariskiri garisbawah">
                &nbsp;&nbsp;&nbsp;Lembar Ke-1 : untuk PKP Penjualan<br />
                &nbsp;&nbsp;&nbsp;Lembar Ke-2 : untuk PKP Pembeli<br />
                &nbsp;&nbsp;&nbsp;Lembar Ke-3 : untuk KPP tempat Pembeli terdaftar (dalam hal pembeli bukan PKP)<br />
            </td>
        </tr>
    </table>

    <div class="noDisplay">
        <center><button class="print-button" onclick="window.print()">Print</button></center>
    </div>
</body>
