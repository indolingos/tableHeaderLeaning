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
                            <th class="text-center" rowspan="2">No</th>
                            <th class="text-center" rowspan="2">Area</th>
                            <th class="text-center" rowspan="2">Kode Lang</th>
                            <th class="text-center" rowspan="2">Kota/Kab</th>
                            <th class="text-center" rowspan="2">Jenis</th>
                            <th class="text-center" rowspan="2">Nama Lang</th>
                            <th class="text-center" rowspan="2">Alamat</th>

                            <?php 
                                $start = new DateTime($d_from);
                                $end = new DateTime($d_to);
                                $months = []; 

                                while ($start <= $end) {
                                    $months[] = $start->format('M'); 
                                    $start->modify('+1 month');
                                }
                            ?>
                            <th colspan="<?= count($months) ?>" class="text-center">SPB</th>
                            <th rowspan="2">Total SPB</th>
                        </tr>
                        <tr>
                            <?php foreach ($months as $month) { ?>
                                <th class="text-center"><?= $month ?></th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $no = 1;
                            $current_kota = null;
                            $current_area = null;
                            $total_kota = array_fill(0, count($months), 0);
                            $total_area = array_fill(0, count($months), 0);
                            $grand_total = array_fill(0, count($months), 0);
                            $total_kota_spb = 0;
                            $total_area_spb = 0;
                            $grand_total_spb = 0;

                            foreach ($khusus->result() as $row) {
                                $v_netto = json_decode($row->v_netto, true);

                                if ($current_kota && $current_kota !== $row->e_city_name) { ?>
                                    <tr style="font-weight:600; background-color: #e9e9e9;">
                                        <td colspan="7" class="text-center">Total Kota (<?= $current_kota ?>)</td>
                                        <?php foreach ($total_kota as $total) { ?>
                                            <td class="text-center font-weight-bold"><?= number_format($total, 0, ',', '.') ?></td>
                                        <?php } ?>
                                        <td class="text-center font-weight-bold"><?= number_format($total_kota_spb, 0, ',', '.') ?></td>
                                    </tr>
                                    <?php 
                                    $total_kota = array_fill(0, count($months), 0);
                                    $total_kota_spb = 0;
                                }

                                if ($current_area && $current_area !== $row->e_area) { ?>
                                    <tr style="font-weight:600; background-color: #add8e6;">
                                        <td colspan="7" class="text-center">Total Area (<?= $current_area ?>)</td>
                                        <?php foreach ($total_area as $total) { ?>
                                            <td class="text-center font-weight-bold"><?= number_format($total, 0, ',', '.') ?></td>
                                        <?php } ?>
                                        <td class="text-center font-weight-bold"><?= number_format($total_area_spb, 0, ',', '.') ?></td>
                                    </tr>
                                    <?php 
                                    $total_area = array_fill(0, count($months), 0);
                                    $total_area_spb = 0;
                                }

                                $current_kota = $row->e_city_name;
                                $current_area = $row->e_area;

                                foreach ($v_netto as $index => $value) {
                                    $total_kota[$index] += $value;
                                    $total_area[$index] += $value;
                                    $grand_total[$index] += $value;
                                }

                                $total_kota_spb += $row->total_v_spb;
                                $total_area_spb += $row->total_v_spb;
                                $grand_total_spb += $row->total_v_spb;
                        ?>

                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-left"><?= $row->e_area ?></td>
                            <td class="text-left"><?= $row->i_customer ?></td>
                            <td class="text-left"><?= $row->e_city_name ?></td>
                            <td class="text-left"><?= $row->e_type_industry_name ?></td>
                            <td class="text-left"><?= $row->e_customer_name ?></td>
                            <td class="text-left"><?= wordwrap($row->e_customer_address, 60, "<br>", true) ?></td>

                            <?php foreach ($v_netto as $spb) { ?>
                                <td class="text-center"><?= number_format($spb, 0, ',', '.') ?></td>
                            <?php } ?>
                            
                            <td class="text-center"><?= number_format($row->total_v_spb, 0, ',', '.') ?></td>
                        </tr>

                        <?php } ?>

                        <tr style="font-weight:600; background-color: #e9e9e9;">
                            <td colspan="7" class="text-center">Total Kota (<?= $current_kota ?>)</td>
                            <?php foreach ($total_kota as $total) { ?>
                                <td class="text-center font-weight-bold"><?= number_format($total, 0, ',', '.') ?></td>
                            <?php } ?>
                            <td class="text-center font-weight-bold"><?= number_format($total_kota_spb, 0, ',', '.') ?></td>
                        </tr>

                        <tr style="font-weight:600; background-color: #add8e6;">
                            <td colspan="7" class="text-center">Total Area (<?= $current_area ?>)</td>
                            <?php foreach ($total_area as $total) { ?>
                                <td class="text-center font-weight-bold"><?= number_format($total, 0, ',', '.') ?></td>
                            <?php } ?>
                            <td class="text-center font-weight-bold"><?= number_format($total_area_spb, 0, ',', '.') ?></td>
                        </tr>

                        <!-- GRAND TOTAL -->
                        <tr style="font-weight:700; background-color: #add836;">
                            <td colspan="7" class="text-center">Grand Total</td>
                            <?php foreach ($grand_total as $total) { ?>
                                <td class="text-center font-weight-bold"><?= number_format($total, 0, ',', '.') ?></td>
                            <?php } ?>
                            <td class="text-center font-weight-bold"><?= number_format($grand_total_spb, 0, ',', '.') ?></td>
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