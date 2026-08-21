<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kas Harian</title>
    <link href="<?= base_url() . 'assets/bootstrap-5.1.3/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-icons/bootstrap-icons.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
    <style>
        .parent {
            align-items: center !important;
            /* vertical */
            justify-content: center !important;
            /* horizontal (optional) */
            vertical-align: middle !important;
        }

        .nowrap {
            white-space: nowrap !important;
        }

        html,
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: none;
            color: #000 !important;
        }

        table,
        table thead,
        table tbody,
        table thead tr,
        table tbody tr,
        table thead tr th,
        table thead tr th td,
        table tbody tr td {
            color: #000 !important;
            border-color: #000 !important;
            font-weight: 500 !important;
        }

        table thead tr th {
            font-weight: 700 !important;
        }

        table thead tr th,
        table tbody tr td {
            padding: 4px 2px !important;
        }

        @media print {

            html,
            body {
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
                <h3 class="text-uppercase">
                    <b><?= $company->name ?><br />Laporan Kas Harian<br> Area <?= $area->e_area ?><b>
                </h3>
                <h4 style="font-weight: unset;">PERIODE : <?= format_bulan($d_from) ?> s/d <?= format_bulan($d_to) ?></h4>
            </div>
            <div class="card-body bg-white" style="padding-top:unset !important;">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center parent">NO.</th>
                            <th rowspan="2" class="text-center parent">TANGGAL</th>
                            <th rowspan="2" class="text-center parent">KETERANGAN</th>
                            <th class="text-center parent">DEBET</th>
                            <th class="text-center parent">KREDIT</th>
                            <th rowspan="2" class="text-center parent">SALDO</th>
                        </tr>
                        <tr>
                            <th class="text-center parent">Rp.</th>
                            <th class="text-center parent">Rp.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $awal = array_shift($detail);
                        if (isset($awal['tanggal'])) { ?>
                            <tr>
                                <td class="text-center">1</td>
                                <td class="text-center"><?= format_indo($awal['tanggal']) ?></td>
                                <td><?= $awal['e_remark'] ?></td>
                                <td style="text-align: right"><?= $awal['debet'] ?></td>
                                <td style="text-align: right"><?= $awal['credit'] ?></td>
                                <td style="text-align: right"><?= $awal['belance'] ?></td>
                            </tr>
                        <?php } ?>
                        <?php $index = 1;
                        foreach ($detail as $row) {
                            if (!isset($row['tanggal'])) {
                                continue;
                            } ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td class="text-center"><?= format_indo($row['tanggal']) ?></td>
                                <td><?= $row['e_remark'] ?></td>
                                <td style="text-align: right"><?= $row['debet'] ?></td>
                                <td style="text-align: right"><?= $row['credit'] ?></td>
                                <td style="text-align: right"><?= $row['belance'] ?></td>
                            </tr>
                        <?php $index++;
                        } ?>

                        <?php /* data kosong */
                        if (!isset($awal['tanggal']) and count($detail) <= 0) { ?>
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
                        <span>Diperiksa Oleh,</span>
                        <div style="height: 4rem;">&nbsp;</div>
                        <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span>
                    </div>
                    <div class="col-3 text-center">
                        <span>Disetujui Oleh</span>
                        <div style="height: 4rem;">&nbsp;</div>
                        <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span>
                    </div>
                    <div class="col-3 text-center">
                        <span>Dibuat Oleh,</span>
                        <div style="height: 4rem;">&nbsp;</div>
                        <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span>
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