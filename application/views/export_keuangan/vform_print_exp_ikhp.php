<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan IKHP</title>
    <link href="<?= base_url() . 'assets/bootstrap-5.1.3/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-icons/bootstrap-icons.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
    <style>
        .nowrap {
            white-space: nowrap !important;
        }
        html, body {
            font-family: Arial, Helvetica, sans-serif;
            background: none;
            color: #000 !important;
        }
        table, table thead, table tbody, table thead tr, table tbody tr, table thead tr th, table thead tr th td, table tbody tr td {            
            color: #000 !important;
            border-color: #000 !important;
            font-weight: 500 !important;
        }
        table thead tr th {
            font-weight: 700 !important;
        }
        table thead tr th, table tbody tr td {
            padding: 4px 2px !important;
        }

        @media print {
            html, body {
                font-size: smaller !important;
            }
            h3 {
                font-size: 1rem !important;
                line-height: 1.2rem !important;
            }
            h4 { 
                font-size: .8rem !important;
                line-height: 1rem !important;
            }
            .noDisplay {
                display: none !important;
            }
    
            .pagebreak {
                page-break-before: always;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="card mt-3" style="border: unset;">
            <div class="card-header bg-white text-center" style="border-bottom: unset;">
                <h3>
                    <b><?= $company->name ?><br/>Laporan IKHP<b>
                </h3>
                <h4 style="font-weight: unset;">Periode : <?= format_bulan($d_from) ?> s/d <?= format_bulan($d_to) ?>, Area : <?= @$area->e_area ?></h4>
            </div>
            <div class="card-body bg-white" style="padding-top:unset !important;">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center">No.</th>
                            <th rowspan="2" class="text-center">Tanggal DT</th>
                            <th rowspan="2" class="text-center">Tanggal</th>
                            <th rowspan="2" class="text-center">No. Referensi</th>
                            <th rowspan="2" class="text-center">No/Keterangan DT</th>
                            <th rowspan="2" class="text-center">Uraian</th>
                            <th rowspan="2" class="text-center">No. Perk</th>
                            <th colspan="2" class="text-center">Penerimaan</th>
                            <th colspan="2" class="text-center">Pengeluaran</th>
                            <th colspan="2" class="text-center">Saldo Akhir</th>
                        </tr>
                        <tr>
                            <th class="text-center">Tunai</th>
                            <th class="text-center">Giro</th>
                            <th class="text-center">Tunai</th>
                            <th class="text-center">Giro</th>
                            <th class="text-center">Tunai</th>
                            <th class="text-center">Giro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $awal = array_shift($detail); if (isset($awal['tanggal'])) { ?>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td class="text-center"></td>
                                    <td class="text-center"><?= format_indo($awal['tanggal']) ?></td>
                                    <td></td>
                                    <td class="text-center"><?= $awal['e_remark'] ?></td>
                                    <td></td>
                                    <td class="text-center"></td>
                                    <td style="text-align: right;"><?= $awal['debet_tunai'] ?></td>
                                    <td style="text-align: right;"><?= $awal['debet_giro'] ?></td>
                                    <td style="text-align: right;"><?= $awal['credit_tunai'] ?></td>
                                    <td style="text-align: right;"><?= $awal['credit_giro'] ?></td>
                                    <td style="text-align: right;"><?= $awal['saldo_akhir_tunai'] ?></td>
                                    <td style="text-align: right;"><?= $awal['saldo_akhir_giro'] ?></td>
                                </tr>
                        <?php } ?>
                        <?php $index = 1; foreach ($detail as $row) { if (!isset($row['tanggal'])) { continue; } ?>
                            <tr>
                                <td class="text-center"><?= $index +1 ?></td>
                                <td class="text-center"><?= (!isset($row['tanggal']))? format_indo($row['d_dt']) : '' ; ?></td>
                                <td class="text-center"><?= format_indo($row['tanggal']) ?></td>
                                <td><?= $row['kode'] ?></td>
                                <td class="text-center"><?= $row['i_dt_id'] ?></td>
                                <td><?= $row['e_remark'] ?></td>
                                <td class="text-center"><?= $row['i_coa_area'] ?></td>
                                <td style="text-align: right"><?= $row['debet_tunai'] ?></td>
                                <td style="text-align: right"><?= $row['debet_giro'] ?></td>
                                <td style="text-align: right"><?= $row['credit_tunai'] ?></td>
                                <td style="text-align: right"><?= $row['credit_giro'] ?></td>
                                <td style="text-align: right"><?= $row['saldo_akhir_tunai'] ?></td>
                                <td style="text-align: right"><?= $row['saldo_akhir_giro'] ?></td>
                            </tr>
                        <?php $index++; } ?>

                        <?php /* data kosong */ 
                        if (!isset($awal['tanggal']) and count($detail) <= 0) {?>
                            <tr>
                                <td class="text-center">-</td>
                                <td class="text-center"></td>
                                <td class="text-center"></td>
                                <td></td>
                                <td class="text-center"></td>
                                <td class="text-center">SALDO AWAL (TUNAI & GIRO)</td>
                                <td class="text-center"></td>
                                <td style="text-align: right">0</td>
                                <td style="text-align: right">0</td>
                                <td style="text-align: right">0</td>
                                <td style="text-align: right">0</td>
                                <td style="text-align: right">0</td>
                                <td style="text-align: right">0</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>             
            </div>
            <div class="card-footer bg-white" style="border-top: unset;">
                <div class="row" style="display: flex; justify-content: space-around">
                    <div class="col-3 text-center">
                        <span>Mengetahui</span>
                        <div style="height: 4rem;">&nbsp;</div>
                        <span>Kepala Cabang</span>
                    </div>
                    <div class="col-3 text-center">
                        <span>Dibuat Oleh</span>
                        <div style="height: 4rem;">&nbsp;</div>
                        <span>Kasir Cabang</span>
                    </div>
                </div>
            </div>            
        </div>

    </div>
    <div class="noDisplay" style="width: 100%; display:flex; justify-content:center; margin-bottom: 2rem;">
        <div class="text-center">
            <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button">
                <span><i class="fa fa-print"></i> Print</span> 
            </button>
        </div>
    </div>

    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-fixed-columns.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-locale-all.min.js'; ?>"></script> 
   
</body>

</html>