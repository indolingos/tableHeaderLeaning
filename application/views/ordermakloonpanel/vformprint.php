<!DOCTYPE html>
<html>
<head>
   <title><?= $title;?></title>
   <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
   <style type="text/css">
        :root {
            --default-font-size: clamp(14px, 1.5vw, 16px);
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
                                <?= @check_constant('NmPerusahaan') ?><br/>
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
                                <?= $data->e_supplier_name ?><br/>
                                <?= $data->e_supplier_address ?>
                            </p>
                        </div>

                    </div>
                </div>
                
                <h3 class="text-center font-bold">ORDER MAKLOON</h3>

                <div class="row">
                    <div class="col-sm-8">
                        Dengan Hormat,
                    </div>
                    <div class="col-sm-4">
                        <p>
                            Nomor OM: <?= $data->i_document ?><br/>
                            Proses Makloon: <?= str_replace("MAKLOON", "", $data->e_type_makloon_name) ?><br/>
                            Cara Pembayaran: <?= $data->jenis_pembelian ?> 
                        </p>
                    </div>
                </div>
                
                <div class="row">
                    <p class="col-sm-12">
                        Bersama ini barang untuk dilakukan proses makloon, sebagai berikut:
                    </p>
                    <div class="col-sm-12">
                        <div class="table-responsive m-t-0">
                            <table class="table table-bordered" cellpadding="0" cellspacing="0" id="main-table">
                                <thead>
                                    <tr>
                                        <th width="3%" class="text-center header">No.</th>
                                        <th class="header">Nama Barang</th>
                                        <th class="text-center header">Qty</th>
                                        <th class="text-center header">Satuan</th>
                                        <th class="text-center header">Harga</th>
                                        <th class="text-center header">Diskon</th>
                                        <th class="text-center header">Jumlah</th>
                                        <th class="text-center header">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($detail) { ?>
                                        <?php $index = 0; foreach ($detail->result() as $row) { ?>
                                            <tr>
                                                <td class="text-center"><?= $index +1 ?></td>
                                                <td>
                                                    <?php $concat_product = "$row->i_product_base".@$row->i_kode_jasa." - ". "$row->e_color_name - $row->e_size_name - ". @$row->e_nama_jasa . ' ' .$row->bagian; ?>
                                                    <?php /* echo substr($row->i_product_base." - ".$row->e_color_name . " - " . $row->e_size_name . " - ". $row->bagian, 0, 50); */?>
                                                    <?= substr($concat_product, 0, 50) ?>
                                                </td>
                                                <td class="text-right">
                                                    <?= $row->n_quantity;?>
                                                </td>
                                                <td class="text-left"><?= $row->e_satuan_name;?></td>
                                                <td class="text-right"> Rp. <?= number_format($row->v_price,2,',','.');?></td>
                                                <td class="text-right"> Rp. <?= number_format($row->v_diskon_total,2,',','.');?></td>
                                                <td class="text-right"> Rp. <?= number_format($row->v_total,2,',','.');?></td>
                                                <td></td>
                                            </tr>
                                        <?php $index++; } ?>
                                    </tbody>
                                    <tfoot>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Total : </th>
                                        <th colspan="1" class="text-right">Rp. <?= number_format($data->v_total_bruto,2,',','.');?></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Diskon : </th>
                                        <th colspan="1" class="text-right"><u>Rp. <?= number_format($data->v_total_diskon,2,',','.');?></u></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">Harga Jual : </th>
                                        <th colspan="1" class="text-right">Rp. <?= number_format($data->v_total_dpp,2,',','.');?></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right" style="font-weight: unset;">DPP (Lain): </th>
                                        <th colspan="1" class="text-right">Rp. <?= number_format($data->v_total_dpp_lain,2,',','.');?></th>
                                    </tr>
                                    <tr <?= ($this->session->userdata('f_plus_ppn') == 't') ? '' : 'hidden' ?>>
                                        <th colspan="6" class="text-right" style="font-weight: unset;">PPN (<?= number_format(@$data->n_tax);?>%) : </th>
                                        <th colspan="1" class="text-right"><u>Rp. <?= number_format($data->v_total_ppn,2,',','.');?></u></th>
                                    </tr>
                                    <tr>                                    
                                        <th colspan="6" class="text-right">Grand Total : </th>
                                        <th colspan="1" class="text-right">Rp. <?= number_format(round($data->v_total_netto),2,',','.');?> </th>
                                    </tr>
                                    <tr>
                                        <th colspan="7" style="font-size: 12px; padding: 0px 8px;border:0;" class="huruf nmper text-right"><i>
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
                    <div class="col-sm-6">
                        <p class="text-center">Menyetujui,</p>
                        <div class="row">
                            <div class="col-6 text-center">
                                <span style="height: 4rem;"></span><br/>
                                <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span><br/>
                                <span>Pabrikan</span>
                            </div>
                            <div class="col-6 text-center">
                                <span style="height: 4rem;"></span><br/>
                                <span>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</span><br/>
                                <span>Makloon</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6"></div>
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