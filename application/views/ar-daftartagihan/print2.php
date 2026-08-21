<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,maximum-scale=1.0">
    <title>Print
        <?= $this->global['title']; ?>
    </title>
    <!-- <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/print/style.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/print/print.css"> -->
    <link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css?v=2" rel="stylesheet">
    <link href="<?= base_url('assets/css/print.css'); ?>" rel="stylesheet" type="text/css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    </style>
    <style>
        html, body {
            font-size: 1rem;
            /* font-family: "Barlow Condensed", sans-serif; */
            font-family: "Arial", sans-serif;
            font-weight: 500;
        }
        table td {
            white-space: nowrrap;
        }
        #table-detail, .text-body{
            font-size: .8rem !important;
            line-height: 1rem;
        }
        #table-detail td {
            padding: 2px 4px;
        }
        .trim-text {
            max-width: 15px;
            overflow: hidden;
            text-wrap: nowrap;
        }
        @page {
            size: A4 landscape;
        }

        /* Size in mm */
        @page {
            size: 100mm 200mm landscape;
        }

        /* Size in inches */
        @page {
            size: 4in 6in landscape;
        }
        @media print {
            * {
                margin: 0 !important;
                padding: 0 !important;
            }

            html, body {
                font-size: 1rem;
            }
            #table-detail, .text-body {
                font-size: .8rem;
                line-height: 1rem;
            }
            #table-detail td {
                padding: 2px 4px !important;
            }
            html,
            body {
                width: 100%;
                height: 100vh;
                overflow: hidden;
                background: #FFF;
                font-size: 1rem;
            }
            h1 {
                margin: 0.67em 0 !important;
            }

            @page {
                size: A4 landscape;
            }

            /* Size in mm */
            @page {
                size: 100mm 200mm landscape;
            }

            /* Size in inches */
            @page {
                size: 4in 6in landscape;
            }
        }
    </style>
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body style="padding:0 1rem !important;">

    <!-- <body> -->
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tbody>
            <tr>
                <td style="width: 50vw;">
                    <div style="display: flex; justify-content: start; vertical-align: center;">
                        <img src="<?= base_url(); ?>assets/images/logo/<?= $company->logo; ?>" alt="company-logo" style="width:64px; margin-right: 15px;">
                        <h1 style=" margin:unset; align-self: center;"><?= $company->name; ?></h1>
                    </div>
                </td>
                <td colspan="2">
                    <div style="display: flex; justify-content: start; vertical-align: center;">
                        <h1 style="text-transform: uppercase; text-decoration: underline; margin:unset; align-self: center;">Daftar Tagihan</h1>                    
                    </div>
                </td>
            </tr>
            <tr><td colspan="3" style="height: .5rem;"></td></tr>
            <tr>
                <td></td>
                <td><?= $data->i_dt_id ?></td>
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
                <td style="text-align: right;"><?= $data->e_area_name . ", " . $d_dt ?></td>
            </tr>
        </tbody>
    </table>

    <input type="hidden" id="id" value="<?= $data->i_dt; ?>">
    <input type="hidden" id="path" value="<?= base_url($this->global['folder']); ?>">

    <table id="table-detail" width="100%" border="1" cellspacing="0" cellpadding="2">
        <thead>
            <tr>
                <th rowspan="3" width="3%" class="text-center">NO</th>
                <th rowspan="2" colspan="3" width="16%" class="text-center">FAKTUR</th>
                <th rowspan="2" colspan="3" width="24%" class="text-center">DEBITUR</th>
                <th rowspan="3" class="text-center" width="8%">JUMLAH</th>
                <!-- <th rowspan="2" class="text-center">Sisa</th> -->
                <th rowspan="3" class="text-center" width="8%">TUNAI</th>
                <th colspan="6" class="text-center">DATA PEMBAYARAN</th>
            </tr>
            <tr>
                <th scope="col" colspan="4" class="text-center">CEK / GIRO BILYET</th>
                <th scope="col" rowspan="2" class="text-center">TOTAL</th>
                <th scope="col" rowspan="2" class="text-center">CATATAN</th>
            </tr>
            <tr>
                <th class="text-center">NO</th>
                <th class="text-center">TGL</th>
                <th class="text-center">JT</th>
                <th class="text-center">KODE</th>
                <th class="text-center">NAMA</th>
                <th class="text-center">KOTA</th>
                <th class="text-center">NO</th>
                <th class="text-center">BANK</th>
                <th class="text-center">JUMLAH</th>
                <th class="text-center">TGL</th>
            </tr>
        </thead>
        <tbody class="font-small-1">
            <?php $i = 0; $total = 0; foreach ($detail as $key) { $i++; 
                $data = $key->i_document;
                $parts = explode('-', $data);
                $lastCode = end($parts); 
                
                ?>
                <tr>
                    <td class="text-center"><?= $i; ?></td>
                    <td><?= $lastCode; ?></td>
                    <td><?= date('d-m-y', strtotime($key->d_nota)); ?></td>
                    <td><?= date('d-m-y', strtotime($key->d_jatuh_tempo)); ?></td>
                    <td><?= $key->i_customer; ?></td>
                    <td><div style="text-wrap: nowrap !important; overflow: hidden; white-space: nowrap; text-overflow: clip"><?= $key->e_customer; ?></div></td>
                    <td><div style="text-wrap: nowrap !important; overflow: hidden; white-space: nowrap; text-overflow: clip"><?= $key->e_city_name; ?></div></td>
                    <td class="text-right"><?= number_format($key->v_bayar); ?></td>
                    <td class="text-right"></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            <?php $total += $key->v_bayar; } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7" class="text-right font">TOTAL</th>
                <th class="text-right font">
                    <?= number_format($total); ?>
                </th>
                <th colspan="8"></th>
            </tr>
        </tfoot>
    </table>

    <div style="margin: .5rem">&nbsp;</div>

    <div class="row">
        <div class="col-md-3">
            <table width="100%;">
                <tbody class="text-body">
                    <tr>
                        <td>Sudah Terima : Tunai</td>
                        <td>= Rp.</td>
                    </tr>
                    <tr>
                        <td>Giro / Cek = ....... lbr</td>
                        <td>= Rp.</td>
                    </tr>
                    <tr>
                        <td class="text-center" colspan="2">
                            <div style="height: 3rem; display:flex; justify-content: center; align-items: flex-end;">
                                (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)                            
                            </div>
                        </td>                        
                    </tr>
                    <tr>
                        <td class="text-center" colspan="2">Kasir</td>
                    </tr>
                </tbody>                
            </table>
        </div>
        <div class="col-md-9">
            <table width="100%;" class="judul2">
                <tbody class="text-body">                    
                    <tr>
                        <td class="text-center">Ditagih Oleh :</td>
                        <td class="text-center">Diserahkan Oleh :</td>
                        <td class="text-center">Dibuat Oleh :</td>
                        <td class="text-center">Diterima Oleh :</td>
                    </tr>
                    <tr>
                        <td class="text-center">
                            <div style="height: 4.2rem; display:flex; justify-content: center; align-items: flex-end;">
                                (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                            </div>
                        </td>
                        <td class="text-center">
                            <div style="height: 4.2rem; display:flex; justify-content: center; align-items: flex-end;">
                                (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                            </div>
                        </td>
                        <td class="text-center">
                            <div style="height: 4.2rem; display:flex; justify-content: center; align-items: flex-end;">
                                (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                            </div>
                        </td>
                        <td class="text-center">
                            <div style="height: 4.2rem; display:flex; justify-content: center; align-items: flex-end;">
                                (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center" colspan="2">Penagih</td>
                        <td class="text-center" colspan="2">Adm Keuangan</td>
                    </tr>
                </tbody>                
            </table>
        </div>
        <div class="col-md-12 text-body">
            <table>
                <tbody class="text-body">                    
                    <tr>
                        <td colspan="6"><span class="judul2"><br></span></td>
                    </tr>
                    <tr>
                        <td colspan="6"><span class="font-12">*Tanggal Cetak :
                                <?= format_bulan(date('Y-m-d')) . ' ' . date('H:i:s'); ?>
                            </span></td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-center">
                            <div class="noDisplay text-center">
                                <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <?php /*
    <table width="100%;" class="judul2">
        <tbody>
            <tr>
                <td>Sudah Terima : Tunai</td>
                <td>= Rp.</td>
            </tr>
            <tr>
                <td>Giro / Cek = ....... lbr</td>
                <td>= Rp.</td>
                <td class="text-center">Ditagih Oleh :</td>
                <td class="text-center">Diserahkan Oleh :</td>
                <td class="text-center">Dibuat Oleh :</td>
                <td class="text-center">Diterima Oleh :</td>
            </tr>
            <tr height="50">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td class="text-center" colspan="2">
                    (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                </td>
                <td class="text-center">
                    (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                </td>
                <td class="text-center">
                    (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                </td>
                <td class="text-center">
                    (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                </td>
                <td class="text-center">
                    (<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>)
                </td>
            </tr>
            <tr>
                <td class="text-center" colspan="2">Kasir</td>
                <td class="text-center" colspan="2">Penagih</td>
                <td class="text-center" colspan="2">Adm Keuangan</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6"><span class="judul2"><br></span></td>
            </tr>
            <tr>
                <td colspan="6"><span class="judul2"><br></span></td>
            </tr>
            <tr>
                <td colspan="6"><span class="judul2"><br></span></td>
            </tr>
            <tr>
                <td colspan="6"><span class="font-12">*Tanggal Cetak :
                        <?= format_bulan(date('Y-m-d')) . ' ' . date('H:i:s'); ?>
                    </span></td>
            </tr>
            <tr>
                <td colspan="6" class="text-center">
                    <div class="noDisplay text-center">
                        <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>
    */ ?>
    <div class="page-break"></div>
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
                'f_kontra_bon': 'f'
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