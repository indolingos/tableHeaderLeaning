<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak <?= $title; ?></title>
    <link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css?v=2" rel="stylesheet">
    <link href="<?= base_url('assets/css/print.css'); ?>" rel="stylesheet" type="text/css">

    <style>       
        .border-top {
            border-top: 1px solid #333;
        }
        .border-side {
            border-left: 1px solid #333; 
            border-right: 1px solid #333;
        }
        .border-right {
            border-right: 1px solid #333;
        }
        .border-bottom {
            border-bottom: 1px solid #333;
        }
        table tbody td {
            padding: .25rem .5rem !important;
        }
        .ml--1 {
            margin-left: -15px;
        }
        @media print {
            body {
                width: 100% !important;
                margin: auto;
            }
            body, section {
                -webkit-print-color-adjust: exact;
                font-size: inherit !important;
            }
            .row {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                -webkit-flex-wrap: wrap;
                    -ms-flex-wrap: wrap;
                        flex-wrap: wrap;
                margin-right: -15px;
                margin-left: -15px;
                }
            table tbody td {
                font-size: inherit !important;            
            }
        }
        @page  { 
            size: auto;
            margin: 0mm 0mm 0mm 0mm;
        } 

        <?php 
        $ua = getBrowser(); 
        $browser_name = strtolower($ua['name']);
        if (strpos($browser_name, 'mozilla') !== false) { ?>           
            @media print {
                table tbody td {
                    font-size: 7pt !important;
                }
            }
        <?php } ?>
    </style>
</head>
<body class="area-print">
    <section id="kop" style="border: 1px solid #333; background: #c9c9c9!important">
            <div class="row">
                <div class="col-3 p-1 text-center" style="border-right: 1px solid #333; display: flex; align-items: center; justify-content: center;">
                    <img src="<?= base_url() . 'assets/images/logo/' .$company->logo ?>" class="img-fluid" alt="logo-perusahaan" style="width: auto; height: 64px"/>
                </div>
                <div class="col-9 mt-4 p-2 text-center">
                    <?php if (strpos($data->i_document, 'STB') !== false) { ?>
                        <div class="col-12 p-2 text-center text-capitalize">
                            <b>Serah Terima Barang (STB)</b>
                        </div>
                    <?php } else { ?>
                        <div class="col-12 p-2 text-center text-capitalize">
                            <h4><b>Surat Jalan (SJ)</b></h4>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>  
        <section id="body" class="border-side border-top">        
        <div class="row ml-4 mr-4 pt-4 mb-4">
            <div class="col-6">
                <div class="row">
                    <div class="col-2"><b>Dari</b></div>
                    <div class="col">: <?= $data->e_bagian_name ?></div>
                </div>
                <div class="row">
                    <div class="col-2"><b>Untuk</b></div>
                    <?php $e_bagian_receive = $data->e_bagian_receive_name ?>
                    <?php if (strpos($data->i_document, "SJ") !== false) { 
                        $e_bagian_receive .= " - " . strtoupper($data->e_company_receive_name);
                    } ?>
                    <div class="col">: <?= $e_bagian_receive ?></div>
                </div>
                <div class="row">
                    <div class="col-2"><b>Tanggal</b></div>
                    <div class="col">: <?= $data->date_document ?></div>
                </div>
            </div>
            <div class="col-6">
                <div class="row">
                    <div class="col-3" style="margin-left: 80px"><b style="margin-left: 2px">No. Urut</b></div>
                    <div class="col">: <?= $data->i_document ?></div>
                </div>
            </div>
        </div>
        <div class="row ml-4 mr-4">
            <div class="col-12">
                <p>Bersama ini dikirimkan barang dengan spesifikasi sebagai berikut:</p>
            </div>
        </div>
        <div class="row ml-4 mr-4">
            <div class="container-fluid table-responsive">
                <table class="table table-hover table-bordered">
                    <thead style="background: #f8f9fa!important">
                        <tr>
                            <th style="width: 35px;">No.</th>
                            <th style="width: 55px;">Kode</th>
                            <th style="width: auto;">Nama Barang</th>
                            <th style="width: 55px;">Jumlah</th>
                            <th style="width: 55px;">Satuan</th>
                            <th style="width: 200px;">Keterangan</th>
                        </tr>    
                    </thead>
                    <tbody>
                    <?php $no=1; 
                        if ($index > 1) { 
                            $no = ($index-1) * $page_break + 1;
                        }

                        $last_row_id = null;

                        foreach($datadetail as $item) { ?>

                        <?php if (@$item['show_as_product'])  { ?>
                            <tr>
                                <td colspan="2"><b><?= $item['i_product_wip'] ?></b></td>
                                <td colspan="4"><b><?= $item['e_product_wipname']. ' - ' .$item['e_color_name'] . ' ' . $item['e_size_remark'] ?></b></td>
                            </tr>                            
                        <?php } else { ?>
                            <tr>
                                <td><?= @$item['seq'] ?></td>
                                <td><?= $item['i_material'] ?></td>
                                <td><?= $item['e_material_name'] ?></td>
                                <td><?= number_format($item['n_quantity'], 2, ".", ",") ?></td> 
                                <td><?= $item['e_satuan_name']; ?></td>
                                <td><?= $item['e_remark']; ?></td>
                            </tr>
                        <?php } ?>

                    <?php $no++ ; } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row ml-4">
            <div class="col-12 mb-5">
                <p>Mohon diperiksa kembali sebelum dilakukan penerimaan barang</p>
            </div>
        </div>
    </section>
    <section id="footer" class="border-side border-bottom pb-5">
        <div class="row justify-content-center">
            <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                <h5 style="margin-bottom: 80px;">Dibuat Oleh,</h5>
                <p>(_________________)</p>
            </div>
            <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                <h5 style="margin-bottom: 80px;">Diketahui Oleh,</h5>
                <p>(_________________)</p>
            </div>
            <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                <h5 style="margin-bottom: 80px;">Diterima Oleh,</h5>
                <p>(_________________)</p>
            </div>
        </div>
    </section>   
   

    <div class="noDisplay text-center" style="margin-top: 25px">
        <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
    </div>
</body>
</html>