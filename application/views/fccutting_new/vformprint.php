<?php 
/** @$detail Array */

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak <?= $title; ?></title>
    <link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css?v=2" rel="stylesheet">
    <!-- <link href="<?php // base_url('assets/css/print.css'); ?>" rel="stylesheet" type="text/css"> -->
    <style>
        body {
            font-size: 12px !important;
            margin: 0;
            padding: 0 10mm;
            box-sizing: border-box;
            width: 100vw;
        }

        .table-bordered > thead > tr > th,
        .table-bordered > tbody > tr > th,
        .table-bordered > tfoot > tr > th,
        .table-bordered > thead > tr > td,
        .table-bordered > tbody > tr > td,
        .table-bordered > tfoot > tr > td {
            border: 1px solid #333 !important;
        }

        /* Button */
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
            /* background: #fff; */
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
        .page-break {
            page-break-before: always;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }
            body {
                margin: 0;
                padding: 0 10mm;
                box-sizing: border-box;
                width: 100vw;
                font-size: 12pt;
                font-family: Arial, sans-serif;
                overflow: hidden;
            }

            
            .table-bordered > thead > tr > th,
            .table-bordered > tbody > tr > th,
            .table-bordered > tfoot > tr > th,
            .table-bordered > thead > tr > td,
            .table-bordered > tbody > tr > td,
            .table-bordered > tfoot > tr > td {
                border: 1px solid #333 !important;
            }

            .page-break {
                page-break-before: always;
            }
            .noDisplay {
                display: none;
            }
        }
    </style>
</head>
<body>    
    <?php if ($detail->num_rows() >= 1) {
        /** group berdasarkan id_product_wip */
        $grouped = [];            
        foreach($detail->result() as $row) {
            $id = $row->id_product_wip;
            if (!isset($grouped[$id])) {
                $grouped[$id] = [
                    'id' => $id,
                    'd_document' => $row->d_document,
                    'i_periode' => $row->i_periode,
                    'e_remark' => $row->e_remark,
                    'i_product_wip' => $row->i_product_wip,
                    'e_product_wipname' => $row->e_product_wipname,
                    'items' => []
                ];
            }

            $material = [
                'i_material' => $row->i_material,
                'e_material_name' => $row->e_material_name,
                'v_gelar' => $row->v_gelar,
                'v_set' => $row->v_set,
                'n_fc_cutting' => $row->n_fc_cutting,
                'n_stock_pengadaan' => $row->n_stock_pengadaan
            ];
            $grouped[$id]['items'][] = $material;
        }        

        $last_page = end($grouped);
        foreach ($grouped as $data) {
            $page_data = [
                'row' => (object) $data
            ];

            $this->view('fccutting/_print', $page_data); 
            
            if ($data != $last_page) {
                echo '<div class="page-break"></div>';
            }
        }
    } ?>
    

    <div class="noDisplay text-center" style="margin-top: 25px">
        <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
    </div>
</body>
</html>