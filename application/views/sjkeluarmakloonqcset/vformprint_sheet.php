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
                    <td>Nama Perusahaan</td>
                    <td>: <b><?= $this->session->e_company_name; ?></b></td>
                    <td>No. Dokumen</td>
                    <td>: <b><?= $data->i_document; ?></b></td>
                </tr>
                <tr>
                    <td>Tujuan</td>
                    <td>: <b><?= $data->e_supplier_name; ?></b></td>
                    <td>No. Dokumen OM</td>
                    <td>: <b><?= @$data->i_document_om ?></b></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td>Jenis Makloon</td>
                    <td>: <b><?= str_replace('MAKLOON ', '', @$data->e_type_makloon_name) ?></b></td>
                </tr>
            </table>
            <br>
            <table class="bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Bagian/<br/>Material</th>
                        <th class="text-center">Quantity<br/>Penyusun</th>
                        <th class="text-center">Jumlah<br/>Kirim</th>
                        <th class="text-center">Check Pabrikan</th>
                        <th class="text-center">Check Unit</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $id_header_material = null; ?>
                    <?php foreach ($detail as $row) {
                        ?>
                        <?php if ($id_header_material != $row->id_product_wip) { ?>
                            <tr style="background:#d9edf7;">
                                <td><b><?= $row->i_product_base; ?></b></td>
                                <td colspan="2"><b><?= $row->e_product_basename; ?></b></td>    
                                <td class="text-right"><b><?= $row->n_quantity_wip; ?></b></td>    
                                <td colspan="3"></td>    
                            </tr>
                        <?php $id_header_material = $row->id_product_wip; } ?>

                        <tr>
                            <td><?= $row->i_panel; ?></td>
                            <td><?= $row->bagian; ?></td>
                            <td class="text-right"><?= $row->n_qty_penyusun; ?></td>
                            <td class="text-right"><?= $row->n_quantity; ?></td>
                            <td class="text-center"><input class="text-center" type="checkbox"></td>
                            <td class="text-center"><input class="text-center" type="checkbox"></td>
                            <td><?= $row->e_remark ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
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
                    <td class="text-center">(Checker Unit)</td>
                </tr>
            </table>
        </div>
        <div class="noDisplay text-center">
            <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
        </div>
        <div class="page-break"></div>    
</body>
<!-- <script src="https://use.fontawesome.com/3580279ade.js"></script> -->

</html>