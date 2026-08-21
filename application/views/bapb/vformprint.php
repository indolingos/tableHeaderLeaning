<html>

<head>
    <title>Print <?= $title ?></title>
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/print.css" rel="stylesheet">
    <style type="text/css">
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
    <section class="white-box printabeArea">
        <div class="container-fluid">
            <div class="p-2">
                <table width="695">
                    <tr>
                        <input type="hidden" id="id" value="<?= $data->id; ?>">
                        <td width="457" class="huruf isi"><b><?php echo $company->name; ?></b></td>
                        <td width="226">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="huruf isi"><?= $title ?></td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="huruf isi">No. <?php echo $data->i_document; ?>
                        <td class="huruf ici">Tanggal : <?php echo date('d F Y', strtotime($data->d_document)); ?>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="huruf ici">Kepada YTH</td>
                    </tr>
                    <tr>
                        <td class="huruf ici"><?php echo $data->i_customer . "-" . $data->e_customer_name; ?></td>
                    </tr>
                    <tr>
                        <td class="huruf ici"><?php echo $data->e_customer_address . "-" . $data->e_city_name; ?></td>
                    </tr>
                </table>
                <p class="huruf ici">
                    Kami telah menerima kiriman barang sebagai berikut :<br>
                    1. Melalui :<br>
                    <?php /* string agg semua jasa ekspedisi dipilih */
                    $arr_ekspedisi = [];
                    foreach (@$datadetail_ekspedisi as $row) {
                        $arr_ekspedisi[] = $row->e_sl_ekspedisi;
                    }
                    $text_ekspedisi = join(', ', $arr_ekspedisi);
                    ?>
                    &nbsp;&nbsp;&nbsp;&nbsp;Jasa Angkutan : <b><?= $text_ekspedisi ?></b><br>
                    2. Dengan ball keseluruhan terdiri dari : <b><?php echo $data->n_bal; ?> BALL</b>, dengan rincian Nota/Surat Jalan sbb:<br>
                    <?php
                    /* chunck array per 4 */
                    $chunk4 = array_chunk($datadetail, 4);
                    foreach ($chunk4 as $chunk) {
                        $arr_sj = [];
                        foreach ($chunk as $row) {
                            $arr_sj[] = $row->i_document;
                        }
                        echo '<b/>&nbsp;&nbsp;&nbsp;&nbsp;' . join(', ', $arr_sj) . '</b><br/>';
                    }

                    /*
                    if ($datadetail->num_rows() > 0) {
                        $sj1 = "";
                        $sj2 = "";
                        $sj3 = "";
                        $sj4 = "";
                        $sj5 = "";
                        $index = 0;
                        foreach ($detail->result() as $item) {
                            $index++;
                            if ($sj1 == '') {
                                $sj1 = $sj1 . $item->i_do_id;
                            } elseif ($index < 5) {
                                $sj1 = $sj1 . ',' . $item->i_do_id;
                            } elseif ($sj2 == '') {
                                $sj2 = $sj2 . $item->i_do_id;
                            } elseif ($index < 9) {
                                $sj2 = $sj2 . ',' . $item->i_do_id;
                            } elseif ($sj3 == '') {
                                $sj3 = $sj3 . $item->i_do_id;
                            } elseif ($index < 13) {
                                $sj3 = $sj3 . ',' . $item->i_do_id;
                            } elseif ($sj4 == '') {
                                $sj4 = $sj4 . $item->i_do_id;
                            } elseif ($index < 17) {
                                $sj4 = $sj4 . ',' . $item->i_do_id;
                            } elseif ($sj5 == '') {
                                $sj5 = $sj5 . $item->i_do_id;
                            } elseif ($index < 21) {
                                $sj5 = $sj5 . ',' . $item->i_do_id;
                            }
                        }
                    }
                    echo "&nbsp;&nbsp;&nbsp;&nbsp;" . $sj1 . "\n";
                    if ($sj2 != '') {
                        echo "&nbsp;&nbsp;&nbsp;&nbsp;" . $sj2 . "\n";
                    }
                    if ($sj3 != '') {
                        echo "&nbsp;&nbsp;&nbsp;&nbsp;" . $sj3 . "\n";
                    }
                    if ($sj4 != '') {
                        echo "&nbsp;&nbsp;&nbsp;&nbsp;" . $sj4 . "\n";
                    }
                    if ($sj5 != '') {
                        echo "&nbsp;&nbsp;&nbsp;&nbsp;" . $sj5 . "\n";
                    }
                    */
                    ?>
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
                <table class="garistd" cellspacing="0">
                    <tr>
                        <td width="22" align="center">No</td>
                        <td width="397" align="center">NAMA BARANG</td>
                        <td width="209" align="center">JUMLAH di Nota/SJ</td>
                        <td width="220" align="center">JUMLAH YG DITERIMA</td>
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
                    <tr>
                        <td width="22">&nbsp;</td>
                        <td width="397">&nbsp;</td>
                        <td width="209">&nbsp;</td>
                        <td width="220">&nbsp;</td>
                    </tr>
                </table><br>
                <table class="huruf ici">
                    <tr>
                        <td>KLAIM DILAYANI APABILA BAPB INI DIISI PIHAK PENERIMA DAN DIKIRIM KE <?php echo $company->name; ?></td>
                    </tr>
                </table>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                .......................................<br>
                <table>
                    <table width="736">
                        <tr>
                            <td width="231" rowspan=6>
                                <?= "<img height=150px; style=\"cursor:hand;\" src=\"" . base_url() . "assets/images/bapb.png\" border=\"0\" alt=\"edit\">" ?>
                            </td>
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
    </section>
    <div class="noDisplay p-2" style="width: 100%; display:flex; justify-content:center;">
        <div class="text-center"> <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button"> <span><i class="fa fa-print"></i> Print</span> </button> </div>
    </div>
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