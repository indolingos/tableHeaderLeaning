<!DOCTYPE html>
<html>
<head>
   <title><?= $title;?></title>
   <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
   <style type="text/css">
        :root {
            --default-font-size: clamp(13px, 1.5vw, 15px);
        }
       .white-box.printableArea * {
           color: #000;           
           font-family: Tahoma, Verdana, Segoe, sans-serif;
       }
        .td-numeric {
            min-width: 7rem !important;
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
        #footer-table * {
            border: 1px solid transparent;
            padding: 1px 8px;
        }
        tfoot * {
            font-weight: 600;
        }

        @media print {
            #footer-table * {
                border: 1px solid white;
                padding: 1px 8px;
            }   
        }
   </style>
   <style type="text/css" media="print">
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
            font-size: 12px;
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
            margin: 2mm;  /* this affects the margin in the printer settings */
        }

        #footer-table, #footer-table tbody, #footer-table tbody tr,  #footer-table tbody tr th {
            border: 1px solid transparent;
            padding: 1px 8px;
        }

        .mwh-10 {
            width: 8rem !important;
        }
        .mwp-10 {
            width: 9.5rem !important;
        }
        .mwp-5 {
            width: 4.5rem !important;
        }
        .mwp-6 {
            width: 2rem !important;
        }
        .mw-16 {
            min-width: 16rem !important;
        }
      
   </style>
</head>
<body>
<?php include ("php/fungsi.php");?>
<?php 
$hal=1; 

?>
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
                                <b><?= upper($data->e_supplier_name) ?></b><br/>
                                <?= $data->e_supplier_address ?>
                            </p>
                        </div>

                    </div>
                </div>
                
                <h3 class="text-center font-bold">ORDER PEMBELIAN</h3>

                <div class="row">
                    <div class="col-sm-8">
                    </div>
                    <div class="col-sm-4" style="display: flex; justify-content: end">
                        <p style="padding-right: .5rem;">
                            Nomor: <?= $data->i_document ?><br/>
                            Batas Pengiriman: <?= $data->d_batas_pemenuhan ?><br/>
                            Syarat Pembayaran: <?= $data->jenis_pembelian ?> 
                        </p>
                    </div>
                </div>
                
                <div class="row">
                    <p class="col-sm-12">
                        Dengan hormat, <br>Harap dikirimkan kepada kami, barang sebagai berikut : </p>
                    </p>
                    <div class="col-sm-12">
                        <div class="table-responsive m-t-0">
                            <table class="table table-bordered" cellpadding="0" cellspacing="0" id="main-table">
                                <thead>
                                    <tr>
                                        <th width="3%" class="text-center header">No</th>
                                        <th class="header">Kode</th>
                                        <th class="header mw-16">Nama barang</th>
                                        <th class="text-center" style="width: fit-content;">Jumlah</th>
                                        <th class="text-center">Satuan</th>
                                        <th class="text-center mwp-5">Harga</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Ket</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (@$data2) { ?>
                                        <?php                                             
                                        $hasiltotal = 0;
                                        $hasiltotal_plus_ppn = 0;
                                        $total_ppn = 0;
                                        $total = 0;
                                        $qty   = 0;
                                        $diskon = 0;
                                        $total_plus_ppn = 0;
                                        $dpp_lain = 0;
                                        $total_netto = 0;
                                        ?>
                                        <?php $index = 0; foreach ($data2 as $row) { ?>
                                            <?php 
                                            $total = $row->n_quantity * $row->v_price;
                                            $total_plus_ppn = $row->n_quantity * $row->v_price; /** ini harga include */
                                            $qty += $row->n_quantity;

                                            $hasiltotal += $total;
                                            $hasiltotal_plus_ppn += $total_plus_ppn;
                                            ?>
                                            <tr>
                                                <td class="text-center"><?= $index +1 ?></td>
                                                <td>
                                                    <?= $row->i_product_base ?>
                                                </td>
                                                <td>
                                                    <?= $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name ?>
                                                </td>
                                                <td class="text-right">
                                                    <?= formatRoundOrInt($row->n_quantity);?>
                                                </td>
                                                <td class="text-center"><?= $row->e_satuan_name;?></td>
                                                <td class="text-right td-numeric"> Rp. <?= number_format($row->v_price,2);?></td>
                                                <td class="text-right td-numeric"> Rp. <?= number_format($total,2);?></td>
                                                <td class="text-left"><?= $row->remark; ?></td>
                                            </tr>
                                        <?php $index++; } ?>
                                    </tbody>

                                    <?php 
                                    $dpp_lain = (($hasiltotal - $diskon) * 11) / 12;
                                    /** cek selisih hasil plus ppn - hasil  untuk mendapatkan total ppn */
                                    $total_ppn = $hasiltotal_plus_ppn - $hasiltotal;                                    
                                    $total_netto = $hasiltotal + $total_ppn;
                                    ?>

                                    <tfoot>
                                        <tr>
                                            <th colspan="6" class="text-right" style="font-weight: unset; padding-top: .5rem;">Nilai Sebelum Diskon : </th>
                                            <th colspan="1" class="text-right mwp-10" style="padding-top: .5rem; width:10.5rem;">Rp. <?= number_format($hasiltotal,2);?></th>
                                            <th class="mwp-5" style="padding-top: .5rem; width: 5.25rem;"></th>
                                        </tr>
                                        <tr>                                    
                                            <th colspan="6" class="text-right" style="font-weight: unset;">Diskon : </th>
                                            <th colspan="1" class="text-right mwp-10" style="width:10.5rem;"><u>Rp. <?= number_format(@$diskon,2);?></u></th>
                                            <th class="mwp-5" style="width: 5.25rem;"></th>
                                        </tr>
                                        <?php /** kondisi jika supplier f_pkp maka tampilkan baris PPN */ ?>
                                        <tr>                                    
                                            <th colspan="6" class="text-right" style="font-weight: unset;">Nilai Setelah Diskon : </th>
                                            <th colspan="1" class="text-right mwp-10" style="width:10.5rem;">Rp. <?= number_format(($hasiltotal - $diskon),2);?></th>
                                            <th class="mwp-5" style="width: 5.25rem;"></th>
                                        </tr>
                                        <?php /** untuk non pkp dpp lain = 0 dan ppn = 0 */
                                        if (@$data->f_pkp == 'f' || @$total_ppn == 0) {
                                            $dpp_lain = 0;
                                            $total_ppn = 0;
                                        }
                                        ?>
                                        <tr>                                    
                                            <th colspan="6" class="text-right" style="font-weight: unset;">DPP (Lain): </th>
                                            <th colspan="1" class="text-right mwp-10" style="width:10.5rem;">Rp. <?= number_format($dpp_lain,2);?></th>
                                            <th class="mwp-5" style="width: 5.25rem;"></th>
                                        </tr>
                                        <tr>
                                            <?php /* <th colspan="6" class="text-right" style="font-weight: unset;">PPN (<?= number_format(@$data->n_tax);?>%) : </th> */ ?>
                                            <th colspan="6" class="text-right" style="font-weight: unset;">PPN (12%) : </th>
                                            <th colspan="1" class="text-right mwp-10" style="width:10.5rem;"><u>Rp. <?= number_format($total_ppn,2);?></u></th>
                                            <th class="mwp-5" style="width: 5.25rem;"></th>
                                        </tr>
                                        <tr>                                    
                                            <th colspan="6" class="text-right">Grand Total : </th>
                                            <th colspan="1" class="text-right mwp-10" style="width:10.5rem;">Rp. <?= number_format(round($total_netto),2);?></th>
                                            <th class="mwp-5" style="width: 5.25rem;"></th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right font-bold"><i>
                                                (<?php
                                                    $bilangan = new Terbilang;
                                                    $kata=ucwords($bilangan->eja(round($total_netto)));  
                                                    echo $kata." Rupiah";?>)
                                                </i> 
                                            </th>
                                        </tr>
                                    </tfoot>
                            </table>
                            <?php /*
                            <table class="table" cellpadding="0" cellspacing="0" id="footer-table">
                                <tbody>
                                    <tr>
                                        <th colspan="3" class="text-right" style="font-weight: unset; padding-top: .5rem;">Total : </th>
                                        <th colspan="1" class="text-right mwp-10" style="padding-top: .5rem; width:10.5rem;"><?= number_format($qty, 2, ',', '.'); ?></th>
                                        <th class="mwp-5" style="padding-top: .5rem; width: 5.25rem;"></th>
                                        <th colspan="1" class="text-right mwp-10" style="padding-top: .5rem; width:10.5rem;"><?= number_format($hasiltotal, 2, ',', '.'); ?></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Diskon : </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;"><u>Rp. <?= number_format($data->v_total_diskon,2);?></u></th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    */ ?>
                                    <?php /** kondisi jika supplier f_pkp maka tampilkan baris PPN */ ?>                                    
                                    <?php /*
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Nilai Setelah Diskon : </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;">Rp. <?= number_format($data->v_total_dpp,2);?></th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">DPP (Lain): </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;">Rp. <?= number_format($data->v_total_dpp_lain,2);?></th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    <tr>
                                    */ ?>
                                        <?php /* <th colspan="6" class="text-right" style="font-weight: unset;">PPN (<?= number_format(@$data->n_tax);?>%) : </th> */ ?>
                                        <?php /*
                                        <th colspan="6" class="text-right" style="font-weight: unset;">PPN (12%) : </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;"><u>Rp. <?= number_format($data->v_total_ppn,2);?></u></th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right">Grand Total : </th>
                                        <th colspan="1" class="text-right mwp-10" style="width:10.5rem;">Rp. <?= number_format(round($data->v_total_netto),2);?> </th>
                                        <th class="mwp-5" style="width: 5.25rem;"></th>
                                    </tr>
                                    */ ?>                                    
                                    <?php } ?> 
                                </tbody>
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