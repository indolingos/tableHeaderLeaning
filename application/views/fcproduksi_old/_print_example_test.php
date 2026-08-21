<style>
    svg {
        z-index: -1 !important;
    }

    table {
        /* margin-top: 1.6mm !important;
        margin-bottom: 1mm !important;
        margin-left: .8mm !important;
        margin-right: .8mm !important; */
        border: 0px solid lightgray;
    }

    /*table.bigger tbody {
        display: block;
        padding-top: 2mm !important;
        padding-bottom: 1mm !important;
        padding-left: 1.5mm !important;
        padding-right: 1.5mm !important;
    }

    table tbody {
        display: block;
        padding-top: 12px !important;
        padding-left: 12px !important;
        padding-right: 8px !important;
    }*/

    .label1 {
        /*width : 263.74px !important;
        margin-top: 16px !important;
        margin-left: 4px !important;
        margin-right: 6px !important;*/
        /*display: inline-block !important;*/
        width : 255.74px !important;
        height: 145.85px !important;
        margin-top: 6px !important;
        margin-bottom: 4px !important;
        margin-left: 12px !important;
        /*padding-left: 50px !important;
        padding-right: 40px !important;*/
    }

    .label2 {
        /*width : 263.74px !important;
        margin-top: 16px !important;
        margin-left: 4px !important;
        margin-right: 6px !important;*/
        /*display: inline-block !important;*/
        width : 255.74px !important;
        height: 145.85px !important;
        margin-top: 6px !important;
        margin-bottom: 4px !important;
        margin-left: 28px !important;
        /*padding-left: 50px !important;
        padding-right: 40px !important;*/
    }

    .paddingtd1 {
        padding-left: 13.58px !important;
        padding-right: 13.58px !important;
        padding-top: 8px !important;
        /*padding-bottom: 4px !important;*/
    }

    .paddingtd2 {
        padding-left: 13.58px !important;
        padding-right: 13.58px !important;
        padding-top: 0px !important;
        /*padding-bottom: 4px !important;*/
    }

    .label-row {
        /*width : 855.15px !important;
        height: 175.85px !important;*/

        /* width : 863.15px !important; 108mm */
        /*width : 855.15px !important; /* 107mm */*/
        /* height: 151.85px !important; 19mm */
        /*height: 175.8px !important; /** 22mm */*/
        /* margin-left: 6px !important;
        margin-right: 6px !important; */
    }


</style>

<<<<<<< HEAD
<?php for($x=1; $x <= 2; $x++) {?>
<div class="label-row justify-content-between" style="display: flex;">
    <div class="area-print m-unset">
        <div class="row" style="margin: unset !important;">       
            <table class="label1">
                <!-- barcode 1 -->
                <tr>
                    <td class="paddingtd1">
                        <svg id="barcode1a"></svg>
                        <script>
                            JsBarcode("#barcode1a", "aZl8N0y", {
                                format: "CODE128",
                                width: 2,
                                height: 40,
                                margin: 0,
                                displayValue: false,
                                font: "sans-serif"
                            })
                        </script>
                        <div style="display:flex; margin-top: -4px; margin-bottom: 5px;">
                            <span style="font-size:12px !important; float: left; color: #000;">aZl8N0y</span>
                        </div>
                    </td>                                    
                </tr>
                <!-- barcode 2 -->
                <tr>
                     <td class="paddingtd2">
                        <div class="row pt-2" style="margin: unset !important;">
                            <svg id="barcode1b"></svg>
                            <script>
                                JsBarcode("#barcode1b", "DGA4209", {   
                                    format: "CODE128",      
                                    text: "COKELAT MUDA",
                                    width: 2,
                                    height: 40,
                                    margin: 0,
                                    displayValue: true,
                                    textAlign: "right",
                                    textMargin: "2",
                                    font: "sans-serif",
                                    fontSize: "11"
                                })
                            </script>
                        </div>
                        <div style="display:flex; margin-top: -11px;">   
                            <span style="font-size:12px !important; float: left; color: #000;">DGA4209</span>
                        </div>
                    </td>
                </tr>
            </table>        
        </div>
    </div>
    
    <div class="area-print m-unset">
        <div class="row" style="margin: unset !important;">       
            <table class="label2">
                <!-- barcode 1 -->
                <tr>
                     <td class="paddingtd1">
                        <svg id="barcode2a"></svg>
                        <script>
                            JsBarcode("#barcode2a", "CDEFGHI", {
                                format: "CODE128",
                                width: 2,
                                height: 40,
                                margin: 0,
                                displayValue: false,
                                font: "sans-serif"
                            })
                        </script>
                        <div style="display:flex; margin-top: -4px; margin-bottom: 5px;">
                            <span style="font-size:12px !important; float: left; color: #000;">CDEFGHI</span>
                        </div>
                    </td>                                    
                </tr>
                <!-- barcode 2 -->
                <tr>
                     <td class="paddingtd2">
                        <div class="row pt-2" style="margin: unset !important;">
                            <svg id="barcode2b"></svg>
                            <script>
                                JsBarcode("#barcode2b", "YTC0012", {   
                                    format: "CODE128",      
                                    text: "COKELAT MUDA",
                                    width: 2,
                                    height: 40,
                                    margin: 0,
                                    displayValue: true,
                                    textAlign: "right",
                                    textMargin: "2",
                                    font: "sans-serif",
                                    fontSize: "11"
                                })
                            </script>
                        </div>
                        <div style="display:flex; margin-top: -11px;">   
                            <span style="font-size:12px !important; float: left; color: #000;">YTC0012</span>
                        </div>
                    </td>
                </tr>
            </table>        
        </div>
    </div>

    <div class="area-print m-unset">
        <div class="row" style="margin: unset !important;">       
            <table class="label2">
                <!-- barcode 1 -->
                <tr>
                     <td class="paddingtd1">
                        <svg id="barcode3a"></svg>
                        <script>
                            JsBarcode("#barcode3a", "ZZZZZZZ", {
                                format: "CODE128",
                                width: 2,
                                height: 40,
                                margin: 0,
                                displayValue: false,
                                font: "sans-serif"
                            })
                        </script>
                        <div style="display:flex; margin-top: -4px; margin-bottom: 5px;">
                            <span style="font-size:12px !important; float: left; color: #000;">ZZZZZZZ</span>
                        </div>
                    </td>                                    
                </tr>
                <!-- barcode 2 -->
                <tr>
                     <td class="paddingtd2">
                        <div class="row pt-2" style="margin: unset !important;">
                            <svg id="barcode3b"></svg>
                            <script>
                                JsBarcode("#barcode3b", "TVB100200", {   
                                    format: "CODE128",      
                                    text: "COKELAT MUDA",
                                    width: 2,
                                    height: 40,
                                    margin: 0,
                                    displayValue: true,
                                    textAlign: "right",
                                    textMargin: "2",
                                    font: "sans-serif",
                                    fontSize: "11"
                                })
                            </script>
                        </div>
                        <div style="display:flex; margin-top: -11px;">   
                            <span style="font-size:12px !important; float: left; color: #000;">TVB100200</span>
                        </div>
                    </td>
                </tr>
            </table>        
        </div>
    </div>
</div>
<?php } ?>
=======
<?php

/** banyaknya jumlah label dibagi 3 (1 baris atau halaman berisi 3 label) */

$data3 = array_chunk($data->result(), 3);

?>

<?php foreach ($data3 as $labels) { ?>

    <div class="label-row justify-content-between" style="display: flex;">

        <?php foreach ($labels as $label) { ?>            

            <div class="area-print m-unset">
                <div class="row" style="margin: unset !important;">       
                    <table class="label33">
                        <!-- barcode 1 -->
                        <tr>
                            <td>
                                <svg id="barcode<?= $label->id ?>"></svg>
                                <script>
                                    JsBarcode("#barcode<?= $label->id ?>", "<?= $label->id ?>", {
                                        format: "CODE128",
                                        width: 2,
                                        height: 40,
                                        margin: 0,
                                        displayValue: false,
                                        font: "sans-serif"
                                    })
                                </script>
                                <div style="display:flex; margin-top: -4px; margin-bottom: 5px;">
                                    <span style="font-size:12px !important; float: left; color: #000;"><?= $label->id ?></span>
                                </div>
                            </td>                                    
                        </tr>
                        <!-- barcode 2 -->
                        <tr>
                            <td>
                                <div class="row pt-2" style="margin: unset !important;">
                                    <svg id="barcode<?= $label->id . $label->id_product_base?>"></svg>
                                    <script>
                                        JsBarcode("#barcode<?= $label->id . $label->id_product_base?>", "<?= $label->i_product?>", {   
                                            format: "CODE128",      
                                            text: "<?= $label->e_color_name?>",
                                            width: 2,
                                            height: 40,
                                            margin: 0,
                                            displayValue: true,
                                            textAlign: "right",
                                            textMargin: "2",
                                            font: "sans-serif",
                                            fontSize: "11"
                                        })
                                    </script>
                                </div>
                                <div style="display:flex; margin-top: -11px;">   
                                    <span style="font-size:12px !important; float: left; color: #000;"><?= $label->i_product?></span>
                                </div>
                            </td>
                        </tr>
                    </table>        
                </div>
            </div>

        <?php } ?>        

    </div>


<?php } ?>



>>>>>>> ce7486322d535dd42b67de168cc18c649b96976e

<!-- <div class="page-break"></div> -->
