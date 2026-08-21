<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/fixed-columns/bootstrap-table-fixed-columns.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.css">
    <style>
        .table-responsive {
            position: relative;
            overflow: auto;
            height: 700px; 
        }

        .table-responsive thead th {
            position: sticky;
            top: 0;
            background-color: #f8f9fa;
            z-index: 1;
        }

        .table-responsive tbody {
            overflow-y: auto;
        }
        .nowrap {
            white-space: nowrap !important;
        }
    </style>
</head>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?></h3>
                <?php if (@$title_supplier_group != null && $title_supplier_group != '') { ?>
                    <h4><?= $title_supplier_group ?></h4>
                <?php } ?>
                
                <h4>Periode : <?= format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                <table class="nowrap" data-locale="id-ID" data-toggle="table">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Area</th>
                            <th class="text-center">Sales</th>
                            <th class="text-center">Target</th>
                            <th class="text-center">Nilai Kotor</th>
                            <th class="text-center">Nilai Bersih</th>
                            <th class="text-center">Bersih v Target</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $no = 1;
                            $subtotal_target = 0;
                            $subtotal_kotor = 0;
                            $subtotal_bersih = 0;
                            $grand_total_target = 0;
                            $grand_total_kotor = 0;
                            $grand_total_bersih = 0;
                            $last_sales = null;
                            
                            foreach ($salesman->result() as $row) {
                                
                                if ($last_sales !== null && $last_sales !== $row->e_sales) {
                                    $bersih_v_target = $subtotal_target > 0 ? ($subtotal_bersih / $subtotal_target) * 100 : 0; ?>

                                        <tr style="font-weight:600; background-color: #add8e6;">
                                            <td colspan="3" class="text-center"><strong>Subtotal</strong></td>
                                            <td class="text-left"><strong>Rp. <?= number_format($subtotal_target, 0, ',', '.') ?></strong></td>
                                            <td class="text-left"><strong>Rp. <?= number_format($subtotal_kotor, 0, ',', '.') ?></strong></td>
                                            <td class="text-left"><strong>Rp. <?= number_format($subtotal_bersih, 0, ',', '.') ?></strong></td>
                                            <td class="text-left"><strong><?= number_format($bersih_v_target, 2, ',', '.') ?>%</strong></td>
                                        </tr>
                                    <?php
                                    $grand_total_target += $subtotal_target;
                                    $grand_total_kotor += $subtotal_kotor;
                                    $grand_total_bersih += $subtotal_bersih;
                                    
                                    $subtotal_target = 0;
                                    $subtotal_kotor = 0;
                                    $subtotal_bersih = 0;
                                }

                                $subtotal_target += $row->v_target;
                                $subtotal_kotor += $row->v_kotor;
                                $subtotal_bersih += $row->v_bersih;

                                ?>

                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-left"><?= $row->e_area ?></td>
                                    <td class="text-left"><?= $row->e_sales ?></td>
                                    <td class="text-left">Rp. <?= number_format($row->v_target, 0, ',', '.') ?></td>
                                    <td class="text-left">Rp. <?= number_format($row->v_kotor, 0, ',', '.') ?></td>
                                    <td class="text-left">Rp. <?= number_format($row->v_bersih, 0, ',', '.') ?></td>
                                    <td class="text-left"><?= $row->bersih_v_target ?>%</td>
                                </tr>
                                
                                <?php
                                $last_sales = $row->e_sales;
                            }

                            if ($last_sales !== null) {
                                $bersih_v_target = $subtotal_target > 0 ? ($subtotal_bersih / $subtotal_target) * 100 : 0; ?>
                                <tr style="font-weight:600; background-color: #add8e6;">
                                    <td colspan="3" class="text-right"><strong>Subtotal</strong></td>
                                    <td class="text-left"><strong>Rp. <?= number_format($subtotal_target, 0, ',', '.') ?></strong></td>
                                    <td class="text-left"><strong>Rp. <?= number_format($subtotal_kotor, 0, ',', '.') ?></strong></td>
                                    <td class="text-left"><strong>Rp. <?= number_format($subtotal_bersih, 0, ',', '.') ?></strong></td>
                                    <td class="text-left"><strong><?= number_format($bersih_v_target, 2, ',', '.') ?>%</strong></td>
                                </tr>
                                <?php
                                $grand_total_target += $subtotal_target;
                                $grand_total_kotor += $subtotal_kotor;
                                $grand_total_bersih += $subtotal_bersih;
                            }

                            $grand_bersih_v_target = $grand_total_target > 0 ? ($grand_total_bersih / $grand_total_target) * 100 : 0; ?>
                            
                            <tr style="font-weight:700; background-color: #add836;">
                                <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                                <td class="text-left"><strong>Rp. <?= number_format($grand_total_target, 0, ',', '.') ?></strong></td>
                                <td class="text-left"><strong>Rp. <?= number_format($grand_total_kotor, 0, ',', '.') ?></strong></td>
                                <td class="text-left"><strong>Rp. <?= number_format($grand_total_bersih, 0, ',', '.') ?></strong></td>
                                <td class="text-left"><strong><?= number_format($grand_bersih_v_target, 2, ',', '.') ?>%</strong></td>
                            </tr>
                    </tbody>
                </table>
                </div>           
            </div>
            <div class="card-footer text-muted">
                <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <!-- <script src="https://unpkg.com/tableexport.jquery.plugin/tableExport.min.js"></script> -->
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/fixed-columns/bootstrap-table-fixed-columns.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table-locale-all.min.js"></script>
    <!-- <script src="https://unpkg.com/bootstrap-table@1.21.2/dist/extensions/export/bootstrap-table-export.min.js"></script> -->
</body>

</html>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const table = document.querySelector('.table-responsive');
        const thead = table.querySelector('thead');

        table.addEventListener('scroll', function() {
            thead.style.transform = `translateY(${table.scrollTop}px)`;
        });
    });
</script>