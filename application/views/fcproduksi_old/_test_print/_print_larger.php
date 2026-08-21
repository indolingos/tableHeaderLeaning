<?php $uniq = 2;?>

<div class="area-print m-unset">
        <?php
        if($data->num_rows() > 0) { ?>
                <div class="row justify-content-start" style="margin: 3mm !important">

                    <?php $count = 0; ?>
                    <?php foreach($data->result() as $row) { ?>
                        <div class="p-3m" style="border:1px solid rgba(0, 0, 0, .125); margin: 6px;">
                            <table style="width: 34mm !important;">
                                <!-- barcode 1 -->
                                <tr>
                                    <td class="container">
                                        <div class="row">
                                            <svg id="barcode<?= $row->id . $uniq ?>"></svg>
                                            <script>
                                                JsBarcode("#barcode<?= $row->id . $uniq ?>", "<?= $row->id ?>", {
                                                    format: "CODE128",
                                                    width: 1,
                                                    height: 24,
                                                    margin: 0,
                                                    displayValue: false
                                                })
                                            </script>
                                        </div>
                                        <div class="row justify-content-between" style="margin-top: -2px; line-height: 10px !important">
                                            <div class=""><span style="font-size:6px !important"><?= $row->id ?></span></div>
                                            <!-- <div class="mx-2"><span>Proses</span></div> -->
                                        </div>
                                    </td>                                    
                                </tr>
                                <!-- barcode 2 -->
                                <tr>
                                    <td class="container">
                                        <div class="row">
                                            <svg id="barcode<?= $row->i_product . $uniq?>"></svg>
                                            <script>
                                                JsBarcode("#barcode<?= $row->i_product . $uniq ?>", "<?= $row->i_product ?>", {
                                                    format: "CODE128",
                                                    width: 1.27,
                                                    height: 20,
                                                    margin: 0,
                                                    displayValue: false
                                                })
                                            </script>
                                        </div>
                                        <div class="row justify-content-between" style="margin-top: -2px; line-height: 10px !important">
                                            <div class="" style="line-height: 10px !important"><span style="font-size:6px !important"><?= $row->i_product ?></span></div>
                                            <div class=""><span style="font-size:6px !important; margin-right: 2px;"><?= $row->e_color_name ?></span></div>
                                        </div>
                                    </td>    
                                </tr>
                            </table>
                        </div>


                        <?php if ($count % 15 == 0) { ?>
                            <!-- <div style="page-break-before: always;"></div> -->
                        <?php } ?>
                        
                    <?php $count++; } ?>
                </div>
        <?php } ?>
    </div>



