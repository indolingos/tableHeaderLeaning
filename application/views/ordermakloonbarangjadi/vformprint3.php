<!DOCTYPE html>
<html>

<head>
    <title><?= @$data->e_supplier_name . ' - ' . @$data->i_document . ' - ' . @$this->session->userdata('short'); ?></title>
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
    <style type="text/css">
        :root {
            --default-font-size: clamp(11px, 1vw, 13px);
        }

        .white-box.printableArea * {
            color: #000;
            font-family: Tahoma, Verdana, Segoe, sans-serif;
        }

        .td-numeric {
            min-width: 7.2rem !important;
        }

        body {
            background: unset !important;
            color: #000 !important;
            font-size: var(--default-font-size);
        }

        #main-table * {
            border-color: #000;
            border-collapse: collapse
        }

        #main-table tfoot th {
            padding: unset;
        }

        #main-table thead th,
        #main-table tbody td,
        #main-table tfoot td {
            padding: .125rem .2rem
        }

        #main-table tfoot * {
            border: 1px solid transparent;
        }

        #main-table thead * {
            font-weight: 600;
        }

        #footer-table * {
            border: 1px solid transparent;
            padding: 1px 8px;
        }

        .stempel {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            height: 160px !important;
            opacity: .5;
        }

        .signature {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            height: 80px !important;
            opacity: .8;            
        }

        .watermark-asli {
            position: relative;
        }

        .watermark-asli::after {
            content: "ASLI";
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            width: 50vw;
            font-size: 10vw;
            font-weight: bold;
            text-align: center;
            letter-spacing: 0.25em;
            color: rgba(0, 0, 0, 0.125);
            border: 5px solid rgba(0, 0, 0, 0.125);
            border-radius: 10px;
            pointer-events: none;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: transparent;
        }
        
    </style>
    
    <style type="text/css" media="print">
        @page {
            size: A4 portrait;
            margin: 10mm; /* Menambah sedikit margin agar tidak terlalu mepet tepi kertas */
        }

        html {
            /* Mengembalikan ukuran font dasar agar proporsional sebelum di-zoom */
            font-size: 12px !important; 
        }

        body {
            background: unset;
            color: #000;
            zoom: 75%; /* SKALA CETAK: Sesuaikan persentase ini (misal 70% - 85%) agar pas di kertas */
        }

        /* Memaksa Grid Bootstrap tetap horizontal (tidak numpuk ke bawah saat cetak) */
        .row {
            display: flex !important;
            flex-wrap: wrap !important;
        }
        .col-sm-12 { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; }
        .col-sm-8  { width: 66.666667% !important; flex: 0 0 66.666667% !important; max-width: 66.666667% !important; }
        .col-sm-6  { width: 50% !important; flex: 0 0 50% !important; max-width: 50% !important; }
        .col-sm-4  { width: 33.333333% !important; flex: 0 0 33.333333% !important; max-width: 33.333333% !important; }
        .col-3     { width: 25% !important; flex: 0 0 25% !important; max-width: 25% !important; }
        .col-12    { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; }        
        
        /* Sembunyikan elemen yang tidak perlu dicetak */
        .filter-card, .app-header, .btn-tool, .dataTables_filter, .dataTables_paginate, .noDisplay {
            display: none !important;
        }

        .pagebreak {
            page-break-before: always;
        }

        .td-numeric {
            min-width: 7.2rem !important;
        }

        #main-table {
            width: 100% !important;
        }

        #main-table thead tr th,
        #main-table tbody tr td {
            border-color: #000 !important;
            border-collapse: collapse;
        }

        #main-table tfoot th {
            border-color: transparent !important;
            padding: unset;
        }

        #main-table thead th,
        #main-table tbody td,
        #main-table tfoot td {
            padding: .125rem .2rem;
        }

        #main-table thead * {
            font-weight: 600;
        }

        #footer-table,
        #footer-table tbody,
        #footer-table tbody tr,
        #footer-table tbody tr th {
            border: 1px solid transparent;
            padding: 1px 8px;
        }

        .mwh-10 { width: 8rem; }
        .mwp-10 { width: 9.5rem; }
        .mwp-5  { width: 4.5rem; }
    </style>
</head>

<body class="watermark-asli">
    <?php include("php/fungsi.php"); ?>
    <?php $hal = 1; ?>
    <div class="white-box printableArea">
        <div class="row">
            <div class="col-sm-12">
                <div class="row mb-4">
                    <div class="col-sm-6" style="display: flex;">
                        <div class="img">
                            <img src="<?= base_url() . "assets/images/logo/" . @check_constant('Logo'); ?>" style="width: 4rem;">
                        </div>
                        <div class="row" style="flex-grow: 1;">
                            <p class="col-12">
                                <?= upper(@check_constant('NmPerusahaan')) ?><br />
                                <?= @check_constant('AlmtPerusahaan') ?><br />
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6 text-right">
                        <div class="row">
                            <p class="col-12">
                                <?= format_bulan($data->d_document) ?><br />
                                Kepada Yth.<br />
                                <?= upper($data->e_supplier_name) ?><br />
                                <?= $data->e_supplier_address ?>
                            </p>
                        </div>

                    </div>
                </div>

                <h3 class="text-center font-bold">ORDER MAKLOON</h3>

                <div class="row">
                    <div class="col-sm-8">
                    </div>
                    <div class="col-sm-4" style="display: flex; justify-content: end">
                        <p style="padding-right: .5rem;">
                            Nomor: <?= $data->i_document ?><br />
                            Proses Makloon: <?= str_replace("MAKLOON", "", $data->e_type_makloon_name) ?><br />
                            Syarat Pembayaran: <?= $data->jenis_pembelian ?>
                        </p>
                    </div>
                </div>

                <div class="row">
                    <p class="col-sm-12">
                        Dengan Hormat,<br />
                        Bersama ini kami kirimkan barang untuk dilakukan proses makloon, sebagai berikut:
                    </p>
                    <div class="col-sm-12">
                        <div class="table-responsive m-t-0">
                            <table class="table table-bordered" cellpadding="0" cellspacing="0" id="main-table">
                                <thead>
                                    <tr>
                                        <th width="3%" class="text-center header">No</th>
                                        <th class="header">Kode</th>
                                        <th class="header">Nama barang</th>
                                        <th class="text-center header">Jumlah</th>
                                        <th class="text-center header">Satuan</th>
                                        <th class="text-center header">Harga</th>
                                        <th class="text-center header mwh-10">Total</th>
                                        <th class="text-center header mwp-5" style="width:5rem;">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($detail) { ?>
                                        <?php $index = 0;
                                        foreach ($detail->result() as $row) { ?>
                                            <tr>
                                                <td class="text-center"><?= $index + 1 ?></td>
                                                <td>
                                                    <?= $row->i_product_base ?>
                                                </td>
                                                <td><?= htmlentities($row->e_product_basename) . ' - ' ?>
                                                    <span class="break-on-print-preview"><?= htmlentities($row->e_color_name) . ' - ' . htmlentities($row->e_size_name) ?></span>
                                                </td>
                                                <td class="text-right">
                                                    <?= formatRoundOrInt($row->n_quantity); ?>
                                                </td>
                                                <td class="text-center"><?= $row->e_satuan_name; ?></td>
                                                <td class="text-right td-numeric"> Rp. <?= number_format($row->v_price, 2); ?></td>
                                                <td class="text-right td-numeric"> Rp. <?= number_format($row->v_total, 2); ?></td>
                                                <td></td>
                                            </tr>
                                        <?php $index++;
                                        } ?>
                                </tbody>
                            </table>
                            <table class="table" cellpadding="0" cellspacing="0" id="footer-table">
                                <tbody>
                                    <tr>
                                        <th colspan="6" class="text-right" style="font-weight: unset; padding-top: .5rem;">Nilai Sebelum Diskon : </th>
                                        <th colspan="1" class="text-right mwp-10" style="padding-top: .5rem; width:10.5rem;">Rp. <?= number_format($data->v_total_bruto, 2); ?></th>
                                        <th class="mwp-5" style="padding-top: .5rem; width: 5.25rem;"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Diskon : </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;"><u style="padding-right: unset !important;">Rp. <?= number_format($data->v_total_diskon, 2); ?></u></th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    <?php /** kondisi jika supplier f_pkp maka tampilkan baris PPN */ ?>
                                    <tr>
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Nilai Setelah Diskon : </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;">Rp. <?= number_format($data->v_total_dpp, 2); ?></th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="6" class="text-right" style="font-weight: unset;">DPP (Lain): </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;">Rp. <?= number_format($data->v_total_dpp_lain, 2); ?></th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    <tr>
                                        <?php /* <th colspan="6" class="text-right" style="font-weight: unset;">PPN (<?= number_format(@$data->n_tax);?>%) : </th> */ ?>
                                        <th colspan="6" class="text-right" style="font-weight: unset;">PPN (12%) : </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;"><u style="padding-right: unset !important;">Rp. <?= number_format($data->v_total_ppn, 2); ?></u></th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="6" class="text-right">Grand Total : </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;">Rp. <?= number_format(round($data->v_total_netto), 2); ?> </th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="7" class="text-right font-bold"><i>
                                                (<?php
                                                    $bilangan = new Terbilang;
                                                    $kata = ucwords($bilangan->eja(round($data->v_total_netto)));
                                                    echo $kata . " Rupiah"; ?>)
                                            </i>
                                        </th>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php
                function extract_json($json, $key)
                {
                    $array_json = json_decode($json);
                    foreach ($array_json as $obj) {
                        foreach ($obj as $_key => $_value) {
                            if (strtolower($key) == strtolower($_key)) {
                                return $_value;
                            }
                        }
                    }
                }
                ?>
                <div class="row" style="border-top: 1px solid rgba(120, 130, 140, 0.13);">
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-3 text-center">
                                <?php if (@$company->e_path_stempel != '') { ?>
                                    <img class="stempel" src="<?= base_url() . "assets/stempel/" . $company->e_path_stempel; ?>">
                                <?php } ?>

                                <?php $signature = extract_json(@$data->data_json, 'staff_signature');
                                if ($signature != null) { ?>
                                    <img class="signature" src="<?= base_url() . "assets/signature/" . $signature; ?>">
                                <?php } ?>

                                <p class="text-center">Pelanggan,</p>
                                <span style="height: 4rem;"></span><br />
                                <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span><br />
                                <span><?= upper(@check_constant('NmPerusahaan')) ?><br /></span>
                            </div>
                            <div class="col-3 text-center">

                                <?php $signature = extract_json(@$data->data_json, 'supervisor_signature');
                                if ($signature != null) { ?>
                                    <img class="signature" src="<?= base_url() . "assets/signature/" . $signature; ?>">
                                <?php } ?>

                                <p class="text-center">Mengetahui ke-1,</p>
                                <span style="height: 4rem;"></span><br />
                                <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span><br />
                                <span><?= upper(extract_json(@$data->data_json, 'supervisor')) ?><br /></span>
                            </div>
                            <div class="col-3 text-center">

                                <?php $signature = extract_json(@$data->data_json, 'manager_signature');
                                if ($signature != null) { ?>
                                    <img class="signature" src="<?= base_url() . "assets/signature/" . $signature; ?>">
                                <?php } ?>

                                <p class="text-center">Mengetahui ke-2,</p>
                                <span style="height: 4rem;"></span><br />
                                <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span><br />
                                <span><?= upper(extract_json(@$data->data_json, 'manager')) ?><br /></span>
                            </div>                            
                            <div class="col-3 text-center">
                                <?php if (@$company_jasa->i_status == '6') { ?>
                                    <?php if (@$company_jasa->e_path_stempel != '') { ?>
                                        <img class="stempel" src="<?= base_url() . "assets/stempel/" . $company_jasa->e_path_stempel; ?>">
                                    <?php } ?>

                                    <?php $signature = extract_json(@$data->data_json, 'staff_spj_signature');
                                    if ($signature != null) { ?>
                                        <img class="signature" src="<?= base_url() . "assets/signature/" . $signature; ?>">
                                    <?php } ?>

                                <?php } ?>
                                <p class="text-center">Menyetujui,</p>
                                <span style="height: 4rem;"></span><br />
                                <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span><br />
                                <span><?= upper($data->e_supplier_name) ?><br /></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="noDisplay">
            <div class="text-center"> <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button"> <span><i class="fa fa-print"></i> Print</span> </button> </div>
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
                opener.window.refreshview();
                setTimeout(window.close, 0);
            },
            error: function(XMLHttpRequest) {
                alert('fail');
            }
        });
    }
</script>