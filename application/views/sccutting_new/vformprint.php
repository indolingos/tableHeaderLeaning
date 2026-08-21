<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak <?= $title; ?></title>
    <link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css?v=2" rel="stylesheet">
    <?php /* <link href="<?= base_url('assets/css/print.css'); ?>" rel="stylesheet" type="text/css"> */ ?>
    
    <style>
        button.print-button {
            width: 100px;
            height: 100px;
        }

        span.print-icon,
        span.print-icon::before,
        span.print-icon::after,
        button.print-button:hover .print-icon::after {
            border: solid 4px #333;
        }

        span.print-icon::after {
            border-width: 2px;
        }

        button.print-button {
            position: relative;
            padding: 0;
            border: 0;

            border: none;
            background: transparent;
        }

        span.print-icon,
        span.print-icon::before,
        span.print-icon::after,
        button.print-button:hover .print-icon::after {
            box-sizing: border-box;
            background-color: #fff;
        }

        span.print-icon {
            position: relative;
            display: inline-block;
            padding: 0;
            margin-top: 20%;

            width: 60%;
            height: 35%;
            background: #B3E5FC;
            border-radius: 20% 20% 0 0;
        }

        span.print-icon::before {
            content: "";
            position: absolute;
            bottom: 100%;
            left: 12%;
            right: 12%;
            height: 110%;

            transition: height .2s .15s;
        }

        span.print-icon::after {
            content: "";
            position: absolute;
            top: 55%;
            left: 12%;
            right: 12%;
            height: 0%;
            background: #fff;
            background-repeat: no-repeat;
            background-size: 70% 90%;
            background-position: center;
            background-image: linear-gradient(to top,
                    #fff 0, #fff 14%,
                    #333 14%, #333 28%,
                    #fff 28%, #fff 42%,
                    #333 42%, #333 56%,
                    #fff 56%, #fff 70%,
                    #333 70%, #333 84%,
                    #fff 84%, #fff 100%);

            transition: height .2s, border-width 0s .2s, width 0s .2s;
        }

        button.print-button:hover {
            cursor: pointer;
        }

        button.print-button:hover .print-icon::before {
            height: 0px;
            transition: height .2s;
        }

        button.print-button:hover .print-icon::after {
            height: 120%;
            transition: height .2s .15s, border-width 0s .16s;
        }

        table, thead, tbody, th, tr, td {
            border-width: 1px !important;
            border-color: #000 !important;
        }
        #table-content {
            font-size: 10px !important 
        }
        #table-content thead tr th {
            text-align: center;
            vertical-align: middle;
        }

        @media print {
            @page {
                size: A4 landscape;
            }
            .page-break {
                page-break-before: always;
            }

            .noDisplay{
                display: none !important;
            }

            .table-bordered {
                border: 1px solid #000 !important;
            }

            .table-bordered th,
            .table-bordered td {
                border: 1px solid #000 !important;
            }

            .table-bordered thead th {
                border-bottom-width: 2px;
            }
            #table-content {
                font-size: 10px !important 
            }

        }
    </style>
    
</head>

<body>    
        <?php $header = (object) $data; ?>
        <div class="area-print">
            <div class="container-fluid" style="border: 2px solid #000 !important">
                <div class="row" style="background: #d8d8d8;">
                    <div class="col-3" style="display: flex; padding: 1rem; border-width: 1px 0 1px 1px; border-style: solid; border-color: #000;">
                        <img src="<?= base_url() . 'assets/images/logo/' .$company->logo ?>" class="img-fluid" alt="logo-perusahaan" style="height:4rem; width:auto;"/>
                    </div>
                    <div class="col-9" style="display: flex; justify-content: center; align-items: center; padding: unset; border: 1px solid #000">
                        <h2 class="text-center" style="font-weight: 800;">SCHEDULE CUTTING</h2>
                    </div>
                </div>
                <?php /* hide 
                <div class="row d-none" style="background: #d8d8d8; border-bottom: 1px solid #000;">
                    <div class="col-3" style="padding: 1rem; border-width:0 0 0 1px; border-style:solid; border-color:#000; text-align: center;">
                        <h5>Nomor Dokumen</h5>
                        <h5>STB-xxxx-xxxxxx</h5>
                    </div>
                    <div class="col-3" style="padding: 1rem; border-width:0 0 0 1px; border-style:solid; border-color:#000; text-align: center;">
                        <h5>Revisi</h5>
                        <h5>01</h5>
                    </div>
                    <div class="col-3" style="padding: 1rem; border-width:0 0 0 1px; border-style:solid; border-color:#000; text-align: center;">
                        <h5>Tanggal Efektif</h5>
                        <h5>01 Desember 2024</h5>
                    </div>
                    <div class="col-3" style="padding: 1rem; border-width:0 1px 0 1px; border-style:solid; border-color:#000; text-align: center;">
                        <h5>Halaman</h5>
                        <h5>1 dari 1</h5>
                    </div>
                </div>
                */ ?>
                <div class="row p-2" style="border-left: 1px solid #000; border-right: 1px solid #000 ;">
                    <div class="col-6">
                        <div class="row">
                            <div class="col">
                                <p>
                                    No. Formulir / Dokumen<br/>
                                    Tgl. Formulir / Dokumen
                                </p>
                            </div>
                            <div class="col">
                                <p>
                                    : <?= $header->i_document ?><br/>
                                    : <?= date('d-m-Y', strtotime($header->d_document)) ?>
                                </p>
                            </div>
                            <div class="col">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="row">
                            <div class="col ml-4">
                                <p class="text-right">
                                    Pembuat<br/>
                                    Keterangan
                                </p>
                            </div>
                            <div class="col">
                                <p>
                                    : <?= $header->e_bagian_name; ?><br/>
                                    : <?= $header->e_remark; ?>
                                </p>
                            </div>                          
                        </div>
                    </div>
                </div>
                <!-- table  -->
                <div class="row" style="border-left: 1px solid #000; border-right: 1px solid #000">
                    <div class="col-12 mb-2" style="">
                        <?php /*
                        <div class="text-center" style="background: #ffe699;">
                            <h5>Diisi oleh Perusahaan/Pabrikan(Gudang)</h5>
                        </div>
                        */ ?>
                        <div class="table-wrapper" style="width:100% !important;">
                            <table class="table table-bordered" id="table-content">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Perusahaan</th>
                                        <th>Kode WIP</th>
                                        <th>Nama WIP</th>
                                        <th>Warna</th>
                                        <th>Size</th>
                                        <th>Qty Product</th>
                                        <th>Kode Material</th>  
                                        <th>Nama Material</th>
                                        <th>Satuan</th>
                                        <th>P. Gelar</th>
                                        <th>Qty Schedule</th>
                                        <th>Gelaran Schedule</th>
                                        <th>Tgl Schedule</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 0; foreach ($datadetail->result() as $item) { $i++; ?>
                                        <tr>
                                            <td><?= $i;?></td>
                                            <td><?= $item->company ?></td>
                                            <td><?= $item->i_product_wip ?></td>
                                            <td><?= $item->e_product_wipname ?></td>
                                            <td><?= $item->e_color_name ?></td>
                                            <td><?= $item->e_size_name ?></td>
                                            <td class="text-right"><?= floor($item->n_quantity_product); ?></td>
                                            <td><?= $item->i_material ?></td>
                                            <td><?= $item->e_material_name ?></td>
                                            <td><?= $item->e_satuan_name ?></td>
                                            <td class="text-right"><?= $item->v_gelar ?></td>
                                            <td class="text-right"><?= $item->n_quantity_schedule ?></td>
                                            <td class="text-right"><?= floor($item->n_quantity_gelaran_schedule); ?></td>
                                            <td><?= $item->tgl_schedule ?></td>
                                            <td><?= $item->e_remark_item ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php 
                    $spasi = '';  
                    for ($i=0; $i < 25; $i++) { 
                        $spasi .= '&nbsp;';
                    }
                ?>
                <div class="row" style="border-left:1px solid #000; border-right: 1px solid #000; border-bottom: 1px solid #000;">
                    <div class="col">
                        <p class="text-center">Operator Gudang Material</p>
                        <div style="height: 4rem;"></div>
                        <p class="text-center">(<?= $spasi;?>)</p>
                    </div>
                    <div class="col">
                        <p class="text-center">Digelar Oleh</p>
                        <div style="height: 4rem;">
                        </div>
                        <p class="text-center">(<?= $spasi;?>)</p>
                    </div>
                    <div class="col">
                        <p class="text-center">Dipotong Oleh</p>
                        <div style="height: 4rem;">
                        </div>
                        <p class="text-center">(<?= $spasi;?>)</p>
                    </div>
                    <div class="col">
                        <p class="text-center">Mengetahui</p>
                        <div style="height: 4rem;">
                        </div>
                        <p class="text-center">(<?= $spasi;?>)</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="noDisplay text-center">
            <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
        </div>
        <div class="page-break"></div>    
    
</body>
<!-- <script src="https://use.fontawesome.com/3580279ade.js"></script> -->

</html>