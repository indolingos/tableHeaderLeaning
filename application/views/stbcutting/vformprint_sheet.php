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
</head>

<?php // echo '<pre>';print_r($datadetail[1]);echo '</pre>'; ?>

<body>
    <?php foreach (@$datadetail as $item) { ?>
        <?php $header = (object) $item['header']; ?>
        <div class="area-print">
            <table>
                <tr>
                    <td>
                        <h1 class="text-center">CHECKLIST SHEET</h1>
                    </td>
                </tr>
            </table>
            <table class="outer-border">
                <tr>
                    <td>Kode Barang</td>
                    <td>: <?= $header->i_product_wip; ?></td>
                    <td>Jumlah Jenis Material</td>
                    <td>: <?= $header->jumlah_jenis_material; ?></td>
                </tr>
                <tr>
                    <td>Nama Barang</td>
                    <td>: <?= wordwrap($header->e_product_wipname, 80, "<br>\n"); ?></td>
                    <td>Qty Kirim</td>
                    <td>: </td>
                </tr>
                <tr>
                    <td>Warna</td>
                    <td>: <?= $header->e_color_name; ?></td>
                    <td>Nama Perusahaan</td>
                    <td>: <?= $this->session->e_company_name; ?></td>
                </tr>
                <tr>
                    <td>No. Dokumen</td>
                    <td>: <?= $data->i_document; ?></td>
                    <td>Tujuan</td>
                    <td>: <?= $data->e_bagian_receive_name; ?></td>
                </tr>
            </table>
            <br>
            <table class="bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Bagian/<br/>Material</th>
                        <th class="text-center">Quantity<br/>Penyusun</th>
                        <th class="text-center">Jumlah<br/>Gelar</th>
                        <th class="text-center">Quantity<br/>Panel Pcs</th>
                        <th class="text-center">Jumlah<br/>Kirim</th>
                        <th class="text-center">Check Pabrikan</th>
                        <th class="text-center">Check Cutting</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $id_header_material = null; ?>
                    <?php foreach ($item['detail'] as $_row) { $row = (object) $_row; ?>
                        <?php if ($id_header_material != "$row->i_product_wip.$row->i_material") { ?>
                            <tr style="background:#d9edf7;">
                                <td><b><?= $row->i_material; ?></b></td>
                                <td colspan="8"><b><?= $row->e_material_name; ?></b></td>    
                            </tr>
                        <?php $id_header_material = "$row->i_product_wip.$row->i_material"; } ?>

                        <tr>
                            <td><?= $row->i_panel; ?></td>
                            <td><?= $row->bagian; ?></td>
                            <td class="text-right"><?= $row->n_quantity_penyusun; ?></td>
                            <td class="text-right"><?= $row->n_jumlah_gelar; ?></td>
                            <td class="text-right"><?= $row->n_quantity_panel; ?></td>
                            <td class="text-right"><?= $row->n_quantity; ?></td>
                            <td class="text-center"><input class="text-center" type="checkbox"></td>
                            <td class="text-center"><input class="text-center" type="checkbox"></td>
                            <td><?= $row->e_remark ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <?php 
                    /*
                    $material_kode = "";
                    $grup = 'polacutting';
                    if ($row->grup == $grup) {
                        if ($row->id == $key->id) { ?>
                            <tbody>
                                <tr>
                                    <td><?= $row->i_material; ?></td>
                                    <td><?= $row->e_material_name; ?></td>
                                    <td class="text-center"><?= $row->n_qty_penyusun; ?></td>
                                    <td class="text-center"><?= $key->n_quantity_product * $row->n_qty_penyusun; ?></td>
                                    <td class="text-center"><?= $row->e_satuan_name; ?></td>
                                    <td class="text-center"><input class="text-center" type="checkbox"></td>
                                    <td class="text-center"><input class="text-center" type="checkbox"></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        <?php }                                    
                    } 
                    */
                    ?>
            </table>
            <table>
                <tr>
                    <td colspan="5">&nbsp;</td>
                </tr>
                <tr>
                    <?php $kota_perusahaan = @check_constant('KotaPerusahaan') != null ? check_constant('KotaPerusahaan') : 'Cimahi'; ?>
                    <?php $kota_perusahaan = ucwords(strtolower($kota_perusahaan)); ?>
                    <td colspan="4" class="text-right"><?= $kota_perusahaan ?>, <?= format_bulan($data->d_document); ?></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td></td>
                    <td class="text-center">Mengetahui</td>
                    <td></td>
                    <td class="text-center">Menyetujui</td>
                </tr>
                <tr class="height">
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td></td>
                    <td class="text-center">(Checker Pabrikan)</td>
                    <td></td>
                    <td class="text-center">(Checker Cutting)</td>
                </tr>
            </table>
        </div>
        <div class="noDisplay text-center">
            <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
        </div>
        <div class="page-break"></div>
    <?php } ?>
    
</body>
<!-- <script src="https://use.fontawesome.com/3580279ade.js"></script> -->

</html>