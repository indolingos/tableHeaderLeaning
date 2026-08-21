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
            /*size: Letter; */
            /*margin: 0mm;*/
            /* this affects the margin in the printer settings */
            margin: 0.03in 0.37in 0.07in 0.26in;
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
            font-size: 18px;
            FONT-WEIGHT: normal;
        }

        .catatan {
            font-size: 14px;
            FONT-WEIGHT: normal;
        }

        .nmper {
            margin-top: 0;
            font-size: 11px;
            FONT-WEIGHT: normal;
        }

        .isi {
            font-size: 11px;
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
            border-left: #000000 0.1px solid;
        }

        .gariskanan {
            border-right: #000000 0.1px solid;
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
            page-break-before: always;
        }
    </style>
</head>

<body>
    <table width="100%" class="nmper" border="0">
        <tr>
            <td colspan="3" style="width:50%"><?= strtoupper(check_constant('NmPerusahaan')); ?></td>
            <td>Tgl. :
                <?php
                $tmp = explode("-", $data->d_document);
                $th = $tmp[2];
                $bl = $tmp[1];
                $hr = $tmp[0];
                $dkn = $hr . " " . substr(month($bl), 0, 3) . " " . $th;
                echo $dkn;
                ?>
            </td>
        </tr>
        <tr>
            <td colspan="3" class="huruf judul">K R E D I T &nbsp; N O T A</td>
            <td>Kepada Yth.</td>
        </tr>
        <tr>
            <td colspan="3">No. : <?php echo $data->i_document; ?></td>
            <td><?php echo $data->i_customer . "-" . $data->e_customer_name; ?></td>
        </tr>
        <tr>
            <td colspan="3">KS. : <?php echo $data->i_sales . "  " . $data->e_sales; ?></td>
            <td><?php echo $data->e_customer_address . " " . $data->e_city_name; ?></td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4">
                <table width="100%" class="nmper" border="0">
                    <tr>
                        <td class="gariskiri garisatas"><?php echo "Telah kami Kredit Rekening Saudara atas"; ?>
                        </td>
                        <td width="10px" class="gariskiri garisatas">&nbsp;</td>
                        <td class="gariskanan garisatas">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="gariskiri"><?php echo "Sesuai dengan BBM Nomor " . $data->i_referensi; ?>
                        </td>
                        <td width="10px" class="gariskiri">&nbsp;</td>
                        <td class="gariskanan ">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="gariskiri"><?php echo "Tgl. " . $dkn; ?>
                        </td>
                        <td width="10px" class="gariskiri">Rp.</td>
                        <td width="120px" align="right" class="gariskanan">
                            <?php echo number_format($data->v_bersih); ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="gariskiri">&nbsp;</td>
                        <td width="10px" class="gariskiri">&nbsp;</td>
                        <td class="gariskanan">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="garisbawah gariskiri">&nbsp;</td>
                        <td class="gariskiri garisbawah" width="10px">&nbsp;</td>
                        <td class="gariskanan garisbawah">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td width="10px" class="gariskiri garisbawah">Rp.</td>
                        <td width="120px" align="right" class="gariskanan garisbawah">
                            <?php echo number_format($data->v_bersih); ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <table width="100%" class="nmper" border="0">
                    <tr>
                        <td colspan="3">Terbilang : <?php $kata = ucwords(terbilang($data->v_bersih));
                                                    echo $kata . ' Rupiah' ?> </td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td align="center" style="width:50%">
                            Mengetahui
                        </td>

                        <td align="center" style="width:50%">
                            Hormat Kami,
                        </td>
                    </tr>
                    <tr align="center">
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr align="center">
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr align="center">
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td width="200px" align="center">(&nbsp;&nbsp;&nbsp;&nbsp; <?= check_constant('Mengetahui_KN'); ?>
                            &nbsp;&nbsp;&nbsp;&nbsp;)</td>
                        <td align="center" width="200px" colspan="2">(&nbsp;&nbsp;&nbsp;&nbsp; <?= check_constant('Hormat_KN'); ?>
                            &nbsp;&nbsp;&nbsp;&nbsp;)</td>
                    </tr>
                    <tr>
                        <td colspan="3">TANGGAL CETAK : <?php $tgl = date("d") . " " . month(date("m")) . " " . date("Y") . "  Jam : " . date("H:i:s");
                                                        echo $tgl; ?></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4">&nbsp;</td>
        </tr>
    </table>
    <?php
    $bbm  = $this->mmaster->get_data_referensi($data->id_referensi);
    foreach ($bbm->result() as $rowbbm) { ?>
        <table width="100%" class="nmper" border="0">
            <tr>
                <td colspan="2"><?= strtoupper(check_constant('NmPerusahaan')); ?></td>
            </tr>
            <tr>
                <td style="width:64%">BUKTI BARANG MASUK</td>
                <td>No : <?php echo $data->i_referensi; ?></td>
            </tr>
            <tr>
                <td>( B B M ) - RETUR</td>
                <td>Tgl : <?php
                            $tmp = explode("-", $data->d_referensi);
                            $th = $tmp[2];
                            $bl = $tmp[1];
                            $hr = $tmp[0];
                            $drefference = $hr . " " . substr(month($bl), 0, 3) . " " . $th;
                            echo $drefference; ?></td>
            </tr>
            <tr>
                <td colspan="2">Telah diterima dari : <?php echo $data->e_customer_name; ?></td>
            </tr>
            <tr>
                <td colspan="2">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="2">Referensi &nbsp;&nbsp; : <?php echo $data->i_document; ?></td>
            </tr>
            <tr>
                <td colspan="2">Keterangan : <?php echo $rowbbm->i_ttb_id; ?></td>
            </tr>
            <tr>
                <td colspan="2">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="2">
                    <table width="100%" class="nmper" border="0">
                        <tr align="center">
                            <td width="33px" class="gariskiri garisatas garisbawah">
                                NO. URUT
                            </td>
                            <td width="75px" class="gariskiri garisatas garisbawah">
                                KODE BARANG
                            </td>
                            <td width="350px" class="gariskiri garisatas garisbawah">
                                NAMA BARANG
                            </td>
                            <td width="33px" class="gariskiri garisatas garisbawah">
                                Diskon1
                            </td>
                            <td width="33px" class="gariskiri garisatas garisbawah">
                                Diskon2
                            </td>
                            <td width="33px" class="gariskiri garisatas garisbawah">
                                Diskon3
                            </td>
                            <td width="75px" class="gariskiri garisatas garisbawah">
                                UNIT
                            </td>
                            <td width="75px" class="gariskiri garisatas garisbawah">
                                HARGA (PC)
                            </td>
                            <td colspan="2" width="100px" class="gariskiri gariskanan garisatas garisbawah">
                                NILAI
                            </td>
                        </tr>
                        <?php
                        $bbmi  = $this->mmaster->get_data_detail_referensi($data->id_referensi);
                        $i = 0;
                        $totsub = 0;
                        $jdis = 0;
                        $jds = 0;
                        $dppp = 0;
                        $pppn = 0;
                        foreach ($bbmi->result() as $rowbbmi) {
                            $i++;
                            #			    $hrg	= $hrg+($rowi->n_order*$rowi->v_product_mill);
                        ?>
                            <tr>
                                <td width="25" class="gariskiri" align="center">
                                    <?php echo $i; ?>
                                </td>
                                <td class="gariskiri" align="center">
                                    <?php echo $rowbbmi->i_product_id; ?>
                                </td>
                                <td class="gariskiri">&nbsp;
                                    <?php
                                    if (strlen($rowbbmi->e_product_name) > 50) {
                                        $nam  = substr($rowbbmi->e_product_name, 0, 50);
                                    } else {
                                        $nam  = $rowbbmi->e_product_name . str_repeat(" ", 50 - strlen($rowbbmi->e_product_name));
                                    }
                                    echo $nam; ?>
                                </td>
                                <td class="gariskiri" align="center">
                                    <?php echo number_format($rowbbmi->n_diskon1); ?>
                                </td>
                                <td class="gariskiri" align="center">
                                    <?php echo number_format($rowbbmi->n_diskon2); ?>
                                </td>
                                <td class="gariskiri" align="center">
                                    <?php echo number_format($rowbbmi->n_diskon3); ?>
                                </td>
                                <td class="gariskiri" align="center">
                                    <?php echo number_format($rowbbmi->n_quantity); ?>
                                </td>
                                <td class="gariskiri" width="75px" align="right">
                                    <?php echo number_format($rowbbmi->v_price, 2); ?>
                                </td>
                                <td align="right" colspan="2" class="gariskiri gariskanan">
                                    <?php echo number_format($rowbbmi->v_total); ?>
                                </td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="6" class="garisatas">&nbsp;</td>
                            <td colspan="2" class="garisatas">Jumlah</td>
                            <td width="10px" class="garisatas gariskiri">Rp.</td>
                            <td width="70px" class="garisatas gariskanan" align="right">
                                <?= number_format($data->v_kotor); ?></td>
                        </tr>
                        <tr>
                            <td colspan="6">&nbsp;</td>
                            <td colspan="2">Potongan</td>
                            <td width="10px" class="gariskiri">Rp.</td>
                            <td width="70px" class="gariskanan" align="right"><?php echo number_format($data->v_diskon); ?>
                            </td>
                        </tr>
                        <?php if ($data->v_ppn > 0) { ?>
                            <tr>
                                <td colspan="6">&nbsp;</td>
                                <td colspan="2">DPP</td>
                                <td width="10px" class="gariskiri">Rp.</td>
                                <td width="70px" class="gariskanan" align="right"><?php echo number_format($data->v_dpp); ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">&nbsp;</td>
                                <td colspan="2">PPN</td>
                                <td width="10px" class="gariskiri">Rp.</td>
                                <td width="70px" class="gariskanan" align="right"><?php echo number_format($data->v_ppn); ?>
                                </td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="6">&nbsp;</td>
                            <td colspan="2">Jumlah Bersih</td>
                            <td width="10px" class="gariskiri garisatas garisbawah">Rp.</td>
                            <td width="70px" align="right" class="garisatas gariskanan garisbawah">
                                <?php echo number_format($data->v_bersih); ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <table width="100%" class="nmper" border="0">
                        <tr>
                            <td colspan="5">&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="5">&nbsp;</td>
                        </tr>
                        <tr>
                            <td align="center" style="width:20%">&nbsp;</td>
                            <td align="center" style="width:20%">
                                Mengetahui
                            </td>
                            <td align="center" style="width:20%">&nbsp;</td>
                            <td align="center" style="width:20%">
                                Hormat Kami,
                            </td>
                            <td align="center" style="width:20%">&nbsp;</td>
                        </tr>
                        <tr align="center">
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr align="center">
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr align="center">
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>

                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td width="200px" align="center">(&nbsp;&nbsp;<?= check_constant('Mengetahui_KN'); ?>&nbsp;&nbsp;)</td>
                            <td>&nbsp;</td>
                            <td width="200px" align="center">(&nbsp;&nbsp;<?= check_constant('Hormat_KN'); ?>&nbsp;&nbsp;)</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="5">&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="5">TANGGAL CETAK : <?php $tgl = date("d") . " " . month(date("m")) . " " . date("Y") . "  Jam : " . date("H:i:s");
                                                            echo $tgl; ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="4">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="4">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="4">&nbsp;</td>
            </tr>
        </table>
        <td>
            </tr>
            </table>
        <?php
    }
        ?>
        <div class="noDisplay">
            <center><button class="print-button" onclick="window.print()">Print</button></center>
        </div>
</body>