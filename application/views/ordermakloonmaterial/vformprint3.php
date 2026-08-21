<!DOCTYPE html>
<html>
<head>
   <title><?= $title;?></title>
   <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
   <style type="text/css">
        :root {
            --default-font-size: clamp(12px, 1.5vw, 16px);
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
        #main-table thead th, #main-table tbody td, #main-table tfoot td {
            padding: .125rem .2rem
        }
        #main-table tfoot * {
            border: 1px solid transparent;
        }
        #main-table thead * {
            font-weight: 600;
        }
        .mw-6 { min-width: 6rem; }
        .mw-8 { min-width: 8rem; }
   </style>
   <style type="text/css" media="print">
        body {
            font-size: 12px;
        }
        .noDisplay{
            display:none;
        }
        .pagebreak {
            page-break-before: always;
        }      
        .td-numeric {
            min-width: 7.2rem !important;
        }
        body {
            background: unset;
            color: #000;
        }
        #main-table thead tr th, #main-table tbody tr td {
            border-color: #000 !important;
            border-collapse: collapse
        }
        #main-table tfoot th {
            border-color: transparent !important;
            padding: unset;
        }
        #main-table thead th, #main-table tbody td, #main-table tfoot td {
            padding: .125rem .2rem
        }        
        #main-table thead * {
            font-weight: 600;
        }      
        
        @page { 
            size: A4;
            margin: 0mm;  /* this affects the margin in the printer settings */
        }
        .mw-6 { min-width: 5rem; }
        .mw-8 { min-width: 6rem; }
      
   </style>
</head>
<body>
<?php include ("php/fungsi.php");?>
<?php $hal=1; ?>
    <!-- color CSS -->
    <div class="white-box printableArea">        
        <div class="row">
            <div class="col-sm-12">
                <div class="row mb-4">
                    <div class="col-sm-6" style="display: flex;">
                        <div class="img">
                            <!-- logo -->
                            <img src="<?= base_url() . "assets/images/logo/" . @check_constant('Logo'); ?>" style="width: 4rem;">
                        </div>
                        <div class="row" style="flex-grow: 1;">
                            <p class="col-12">
                                <?= upper(@check_constant('NmPerusahaan')) ?><br/>
                                <?= @check_constant('AlmtPerusahaan') ?><br/>
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6 text-right">
                        <div class="row">
                            <p class="col-12">
                                <!-- tanggal OM -->
                                <?= format_bulan($data->d_document) ?><br/>
                                Kepada Yth.<br/>
                                <?= upper($data->e_supplier_name) ?><br/>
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
                            Nomor: <?= $data->i_document ?><br/>
                            Proses Makloon: <?= str_replace("MAKLOON", "", $data->e_type_makloon_name) ?><br/>
                            Syarat Pembayaran: <?= $data->jenis_pembelian ?> 
                        </p>
                    </div>
                </div>
                
                <div class="row">
                    <p class="col-sm-12">
                        Dengan Hormat,<br/>
                        Bersama ini kami kirimkan barang untuk dilakukan proses makloon, sebagai berikut:
                    </p>
                    <div class="col-sm-12">
                        <div class="table-responsive m-t-0">
                            <table class="table table-bordered" cellpadding="0" cellspacing="0" id="main-table">
                                <thead>
                                    <tr>
                                        <th width="3%" class="text-center header">No</th>
                                        <!-- <th colspan="4" class="text-center">Material masuk</th> -->
                                        <!-- <th rowspan="2" class="text-center header">Diskon</th> -->                                        
                                        <!-- material keluar -->
                                        <th class="header">Kode</th>
                                        <th class="header">Nama Barang</th>
                                        <th class="text-center header">Jumlah</th>
                                        <th class="text-center header">Satuan</th>
                                        <th class="text-center header">Harga</th>
                                        <th class="text-center header">Total</th>
                                        <th class="text-center header">Keterangan</th>
                                        <!-- material masuk -->
                                        <?php /*
                                        <th class="header">Kode</th>
                                        <th class="header">Nama Barang</th>
                                        <th class="text-center header">Jumlah</th>
                                        <th class="text-center header">Satuan</th>
                                        */ ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($detail) { ?>
                                        <?php $index = 0; foreach ($detail->result() as $row) { ?>
                                            <tr>
                                                <td class="text-center"><?= $index +1 ?></td>
                                                <td><?= $row->i_material_keluar ?></td>
                                                <td><?= $row->e_material_name_keluar ?></td>
                                                <td class="text-right"><?= $row->n_quantity_keluar;?></td>
                                                <td class="text-center"><?= $row->e_satuan_name_keluar;?></td>
                                                <?php /*
                                                <td><?= $row->i_material ?></td>
                                                <td><?= $row->e_material_name ?></td>
                                                <td class="text-right"><?= $row->n_quantity;?></td>
                                                <td class="text-center"><?= @$row->e_satuan_name;?></td>
                                                */ ?>
                                                <td class="text-right mw-6"> Rp. <?= number_format($row->v_price,2,',','.');?></td>
                                                <?php /* <td class="text-right"> Rp. <?= number_format($row->v_diskon_total,2,',','.');?></td> */ ?>
                                                <td class="text-right mw-6"> Rp. <?= number_format($row->v_total,2,',','.');?></td>      
                                                <td style="max-width: 8rem;"><?= $row->i_material . ' - ' . $row->e_material_name ?></td>
                                            </tr>
                                        <?php $index++; } ?>
                                    </tbody>
                                    <tfoot>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Nilai Sebelum Diskon : </th>
                                        <th colspan="1" class="text-right">Rp. <?= number_format($data->v_total_bruto,2,',','.');?></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Diskon : </th>
                                        <th colspan="1" class="text-right"><u>Rp. <?= number_format($data->v_total_diskon,2,',','.');?></u></th>
                                    </tr>
                                    <?php /** kondisi jika supplier f_pkp maka tampilkan baris PPN */ ?>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Nilai Setelah Diskon : </th>
                                        <th colspan="1" class="text-right">Rp. <?= number_format($data->v_total_dpp,2);?></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">DPP (Lain): </th>
                                        <th colspan="1" class="text-right">Rp. <?= number_format($data->v_total_dpp_lain,2);?></th>
                                    </tr>
                                    <tr>
                                        <?php /* <th colspan="6" class="text-right" style="font-weight: unset;">PPN (<?= number_format(@$data->n_tax);?>%) : </th> */ ?>
                                        <th colspan="6" class="text-right" style="font-weight: unset;">PPN (12%) : </th>
                                        <th colspan="1" class="text-right"><u>Rp. <?= number_format($data->v_total_ppn,2);?></u></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right">Grand Total : </th>
                                        <th colspan="1" class="text-right">Rp. <?= number_format(round($data->v_total_netto),2,',','.');?> </th>
                                    </tr>
                                    <tr>
                                        <th colspan="7" class="text-right font-bold"><i>
                                            (<?php
                                                $bilangan = new Terbilang;
                                                $kata=ucwords($bilangan->eja(round($data->v_total_netto)));  
                                                echo $kata." Rupiah";?>)
                                            </i> 
                                        </th>
                                    </tr>
                                    <?php } ?> 
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="row" style="border-top: 1px solid rgba(120, 130, 140, 0.13);">
                    <div class="col-sm-8">
                        <div class="row">
                            <div class="col-4 text-center">
                                <p class="text-center">Pelanggan,</p>
                                <span style="height: 4rem;"></span><br/>
                                <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span><br/>
                                <span><?= upper(@check_constant('NmPerusahaan')) ?><br/></span>
                            </div>
                            <div class="col-4 text-center">
                                <p class="text-center">Mengetahui,</p>
                                <span style="height: 4rem;"></span><br/>
                                <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span><br/>
                                <span><?= upper(@$data->e_name_approve) ?><br/></span>
                            </div>
                            <div class="col-4 text-center">
                                <p class="text-center">Menyetujui,</p>
                                <span style="height: 4rem;"></span><br/>
                                <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span><br/>
                                <span><?= upper($data->e_supplier_name) ?><br/></span>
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
    window.onafterprint = function (){
        var id = '<?= $id ?>';
        $.ajax({
        type: "POST",
        url: "<?= site_url($folder.'/cform/updateprint');?>",
        data: {
            'id'  : id,
        },
        success: function(data){
            opener.window.refreshview();
            setTimeout(window.close,0);
        },
        error:function(XMLHttpRequest){
            alert('fail');
        }
        });
    }
</script>