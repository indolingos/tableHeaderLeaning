<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak BBK Retur</title>
<link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet">
<link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css?v=2" rel="stylesheet">
<link href="<?= base_url('assets/css/print.css'); ?>" rel="stylesheet" type="text/css">
<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
        color: #000;
    }
    .container {
        width: 100%;
        padding: 10px 20px;
    }
    .header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .header-left {
        line-height: 1.5;
    }
    .header-right {
        text-align: right;
        line-height: 1.5;
    }
    .title {
        margin: 15px 0 5px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    thead th {
        border-top: 1px solid #000;
        border-bottom: 1px solid #000;
        padding: 5px;
        text-align: center;
    }
    tbody td {
        padding: 4px 5px;
    }
    .text-left {
        text-align: left;
    }
    .text-right {
        text-align: right;
    }
    .text-center {
        text-align: center;
    }
    tfoot td {
        border-top: 1px solid #000;
        padding: 6px 5px;
        font-weight: bold;
    }
    .signature {
        margin-top: 40px;
        display: flex;
        justify-content: space-between;
        text-align: center;
    }
    .sign-box {
        width: 30%;
    }
    .sign-box span {
        display: block;
        margin-top: 60px;
    }

    <?php
        $ua = getBrowser();
        $browser_name = strtolower($ua['name']);
        if (strpos($browser_name, 'mozilla') !== false) { ?>@media print {
            table tbody td {
                font-size: 7pt !important;
            }
        }
    <?php } ?>
</style>
</head>
<body>

<div class="container">

    <div class="header">
        <div class="header-left">
            <strong><?= $this->session->userdata('e_company_name') ?></strong><br>
            <?= check_constant('AlmtPerusahaan') ?><br>
            No : <?= $data->i_document ?>
        </div>
        <div class="header-right">
            KEPADA Yth.<br>
            <?= $data->e_supplier_name ?>
        </div>
    </div>

    <div class="title">
        Harap diterima barang-barang berikut ini :
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="15%">KD-BARANG</th>
                <th width="40%">NAMA BARANG</th>
                <th width="10%">UNIT</th>
                <th width="15%">HARGA</th>
                <th width="15%">JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            foreach($datadetail as $key => $row) {
                $total += $row->v_price_manual * $row->n_quantity;
                ?>
            <tr>
                <td class="text-center"><?= $key + 1 ?></td>
                <td><?= $row->i_product_base ?></td>
                <td><?= $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name ?></td>
                <td class="text-right"><?= number_format($row->n_quantity, 0, ',', '.') ?></td>
                <td class="text-right"><?= number_format($row->v_price_manual, 0, ',', '.') ?></td>
                <td class="text-right"><?= number_format($row->v_price_manual * $row->n_quantity, 0, ',', '.') ?></td>
            </tr>
            <?php } ?>
            <!-- ulangi row sesuai kebutuhan -->
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right">TOTAL :</td>
                <td class="text-right"><?= number_format($total, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="signature">
        <div class="sign-box">
            Penerima
            <span>( _____________ )</span>
        </div>
        <div class="sign-box">
            Mengetahui
            <span>( _____________ )</span>
        </div>
        <div class="sign-box">
            Pengirim<br>
            Cimahi, <?= date('d F Y') ?>
            <span>( _____________ )</span>
        </div>
    </div>

    <div class="noDisplay text-center" style="margin-top: 25px">
        <button class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
    </div>

</div>

</body>
</html>

<script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js"></script>
<script type="text/javascript">
    window.onafterprint = function() {
        var id = '<?= $id ?>';
        $.ajax({
            type: "POST",
            url: "<?= site_url($folder . '/cform/updateprint'); ?>",
            data: {
                'id': id,
            },
            success: function(data) {
                opener.window.refreshDataTable();
                setTimeout(window.close, 0);
            },
            error: function(XMLHttpRequest) {
                alert('fail');
            }
        });
    }

</script>
