<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <style>
        .nowrap {
            white-space: nowrap !important;
        }
    </style>
</head>
<link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">

<style type="text/css">
    :root {
        --default-font-size: .9rem;
        --font-size-header: 1.2rem;
        --default-black: #333;
    }

    body, table tbody, table th, .catatan {
        font-family: "Arial", sans-serif;
        font-weight: 500;
        color: var(--default-black);
        font-size: var(--default-font-size);
    }
    .header {
        font-size: var(--font-size-header);
        padding: 2px 10px !important;
    }

    .border {
        border-collapse: collapse;
        border: 1px solid var(--default-black);
    }

    .table-bordered tbody td {
        font-size: var(--default-font-size);
        padding: 1px 8px !important;
    }

    .huruf10 {
        font-size: 10px !important;
        line-height: 0.8;
    }

    .huruf10normal {
        font-size: 10px !important;
    }

    .huruf12 {
        /* font-size: 12px !important; */
        font-size: var(--default-font-size)
    }

    .huruf13 {
        font-size: 13px !important;
    }

    .juduldok {
        font-size: 1.7rem;
        color: var(--default-black)!important;
        /* line-height: 0px !important; */
    }

    .nota {
        /* text-decoration: underline; */
        font-weight: 400;
    }

    .nmperusahaan {
        font-size: 14px;
        line-height: 10px !important;
    }

    .hrna {
        margin-top: -1rem !important;
        margin-bottom: 0rem !important;
    }

    .hr {
        margin-top: 0rem !important;
        margin-bottom: 0rem !important;
        font-size: 9px;
    }

    .pna {
        /* font-size: 12px; */
        font-size: var(--default-font-size);
        margin-top: -0.75rem !important;
        margin-bottom: 0rem !important;
    }

    .p {
        /* font-size: 12px; */
        font-size: var(--default-font-size);
        margin-top: -1rem !important;
        margin-bottom: 1rem !important;
    }

    .isi {
        font-size: var(--default-font-size);
        padding: 1px 8px !important;
    }

    /** custom css */
    table th {
        padding: 8px 4px !important;
        font-weight: 700 !important;
    }
    .no-border { border: unset !important; }
    .no-border-left { border-left: unset !important; }
    .no-border-right { border-right: unset !important; }
    .no-border-top { border-top: unset !important; }
    .no-border-bottom { border-bottom: unset !important; }
    .border-bottom-8 { border-bottom: 2px solid #888; }
    #main-table { border-bottom: unset; }
    #main-table, #main-table thead, #main-table thead tr, #main-table thead th, #main-table tbody, #main-table tbody tr, #main-table tbody tr td {
        border-left: unset !important; border-right: unset !important;
    }
    #main-table thead tr {
        border-top: 2px solid var(--default-black);
        border-bottom: 2px solid var(--default-black);
    }
    #main-table tbody tr, #main-table tbody tr td {
        border-top: unset; border-bottom: unset;
    }
    #main-table tbody tr:last-child {
        border-bottom: 2px solid var(--default-black);
    }
    #main-table tfoot, #main-table tfoot tr, #main-table tfoot td {
        border: unset;
        font-size: var(--default-font-size);
        padding: 1px 8px;
    }
    .line-diskon, .line-ppn, .line-meterai {
        text-align: right;
        display: flex;
        justify-content: end;
        position: relative;
        border-top: unset !important;
        border-left: unset !important;
        border-right: unset !important;
        border-bottom: 1px solid var(--default-black) !important;
        margin-left: 3rem;
        overflow-y: visible;
    }
    .line-diskon span::before {
        content: "__________";
        font-size: larger;
        position: absolute;
        bottom: 0;
        right: 0;
        transform: translate(-5%, 0%);
    }
    .line-diskon span::after {
        content: "-";
        font-size: larger;
        position: absolute;
        bottom: 0;
        right: 0;
        transform: translate(20%, 20%);
    }
    .line-ppn span::before, .line-meterai span::before {
        content: "__________";
        font-size: larger;
        position: absolute;
        bottom: 0;
        right: 0;
        transform: translate(-5%, 0%);
    }
    .line-ppn span::after, .line-meterai span::after {
        content: "+";
        font-size: larger;
        position: absolute;
        bottom: 0;
        right: 0;
        transform: translate(20%, 20%);
    }
    .kop {
        line-height: 1.25rem;
    }
    .kop span {
        font-size: var(--default-font-size);
        color: var(--default-black)!important;
        font-weight: 400;
    }
    .catatan {
        /* font-size: smaller; */
    }
</style>
<style type="text/css" media="print">
    .noDisplay {
        display: none !important;
    }

    .pagebreak {
        page-break-before: always;
    }

    @media print {
        .page-break {
            display: block;
            /* page-break-before: always; */
        }   

        h1, h2, .section-title {
            page-break-before: avoid;
            page-break-after: avoid;
        }

        body, .container, .content {
            margin: 0;
            padding: 0;
            font-size: smaller;
        }

        .container, .content {
            page-break-inside: avoid;
        }

        .container {
            overflow: hidden;
        }
    }

    @page {
        size: A4;
        margin: 0mm;
        /* this affects the margin in the printer settings */
    }
</style>

<?php include("php/fungsi.php"); ?>
<?php 
$hal=1;
foreach($data->result() as $row){?>
   <!-- color CSS -->
   <div class="white-box printableArea">
      <!-- <table class="isinya" border='0' align="center" width="70%"> -->
         <div class="row kop">
            <div class="col-6">
               <div class="row">
                  <div class="col-12 mb-4">
                     <span style="font-weight: 600; font-size: 1.7rem; text-decoration: underline"><b>SURAT JALAN (SJ)</b><br></span>                  
                  </div>
                  <div class="col-12">
                     <?= check_constant('NmPerusahaan'); ?>
                  </div>
                  <div class="col-12">
                     <?= check_constant('AlmtPerusahaan'); ?>
                  </div>
                  <div class="col-12">
                     <?php if (formatYmd($row->d_document) >= '20240801') { ?>
                        <?php if (@check_constant('NPWPPerusahaan')) { ?>
                           <span class="huruf10">NPWP : <?= check_constant('NPWPPerusahaan'); ?> </span><br/>
                        <?php } ?>
                        <?php if (@check_constant('TlpPerusahaan')) { ?>
                           <span class="huruf10">Telp : <?= check_constant('TlpPerusahaan'); ?> </span><br/>
                        <?php } ?>
                        <span class="huruf10"><?= check_constant('KotaPerusahaan'); ?> </span>
                     <?php } ?>
                  </div>
               </div>
            </div>
            <div class="col-6 text-right">
               <div class="row">
                  <div class="col-12">
                     <?php $kota_perusahaan = @check_constant('KotaPerusahaan') != null ? check_constant('KotaPerusahaan') : 'Cimahi'; ?>
                     <?php $kota_perusahaan = ucwords(strtolower($kota_perusahaan)); ?>
                     <?= $kota_perusahaan ?>,&nbsp;<?= date('d', strtotime($row->d_document)) . ' ' . $this->fungsi->mbulan(date('m', strtotime($row->d_document))) . ' ' . date('Y', strtotime($row->d_document)); ?>
                  </div>
                  <div class="col-12" style="height: 48px; display: flex; justify-content: end; align-items: end; padding-bottom: 4px;">
                     <span>Kepada Yth,</span>
                  </div>
                  <div class="col-12">
                     <span><?= $row->e_customer_name ?></span>
                  </div>
                  <div class="col-12">
                     <span><?= $row->e_customer_address; ?> </span>
                  </div>
                  <div class="col-12">
                     <span><?= "$row->e_city_name - $row->e_area" ?> </span>
                  </div>
               </div>
            </div>
         </div>
         <div class="row mb-4">
            <div class="col-6">
               <div class="row">
                  <div class="col-5">
                     <span>Nomor Surat Jalan</span><br/>
                     <span>Nomor SPB</span>
                  </div>
                  <div class="col-1">
                     <span>:</span><br/>
                     <span>:</span><br/>
                  </div>
                  <div class="col">
                     <b><?= $row->i_document ?></b><br/>
                     <b><?= $row->i_referensi ?></b>
                  </div>
               </div>
            </div>
            <div class="col-6">
               <div class="row">
                  <div class="col-12"><br/></div>
                  <div class="col-12 text-right">
                     Nomor Referensi : <b><?= $row->i_referensi_spb ?></b>
                  </div>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-12">
               <div class="row">
                  <div class="col-12">
                     <span>Harap diterima barang-barang berikut ini : </span>
                  </div>
               </div>
            </div>
         </div> 
         <div class="row mb-4">
            <div class="col-12">
               <div class="table-responsive m-t-0">
                  <table class="table table-bordered" cellpadding="0" cellspacing="0">
                     <thead>
                        <tr>
                           <th width="3%" class="text-left">NO</th>
                           <th width="48%" class="text-left">NAMA BARANG</th>
                           <th width="8%" class="text-left">QTY</th>
                           <th width="8%" class="text-left">SATUAN</th>
                           <th width="auto"class="">KETERANGAN</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php 
                        $no = 0;
                        if ($datadetail) {
                           $hasiltotal = 0;
                           $total = 0;
                           $qty   = 0;
                           foreach ($datadetail->result() as $rowi) {
                              $total = $rowi->n_quantity * $rowi->v_price;
                              $total = (int)$total;
                              $qty   = $qty + $rowi->n_quantity;
                              $hasiltotal = $hasiltotal + $total;?>
                              <?php if($rowi->n_quantity > 0){
                                 $no++;
                                 ?>
                                 <tr>
                                    <td class="text-center"><?= $no;?></td>
                                    <?php /*
                                    <td>
                                       <?php if(strlen($rowi->e_product_basename )>50){
                                          $nam    = substr($rowi->e_product_basename,0,50);
                                       }else{
                                          $nam    = $rowi->e_product_basename.str_repeat(" ",50-strlen($rowi->e_product_basename ));
                                       }
                                       echo $rowi->i_product_base." - ".$nam; ?>
                                    </td>
                                    */ ?>
                                    <?php /*<td><?= substr("$rowi->i_product_base - $rowi->e_product_basename", 0, 50)?></td>*/ ?>
                                    <td><?= $rowi->i_product_base." - ".$rowi->e_product_basename;?></td>
                                    <td class="text-right">
                                       <?= $rowi->n_quantity;?>
                                    </td>
                                    <td class="text-left"><?= $rowi->e_satuan_name;?></td>
                                    <td><?= $rowi->e_remark;?></td>
                                 </tr>
                              <?php } ?>
                           <?php } ?>
                        </tbody>
                        <?php } ?> 
                  </table>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-12">
               <div class="row">
                  <div class="col-4 text-center">
                     <p style="margin-bottom: 3rem;">Penerima,</p>
                     <span>(.......................)</span>
                  </div>
                  <div class="col-4 text-center">
                     <p style="margin-bottom: 3rem;">Mengetahui,</p>
                     <span>(.......................)</span>
                  </div>
                  <div class="col-4 text-center">
                     <p style="margin-bottom: 3rem;">Pengirim,</p>
                     <span>(.......................)</span>
                  </div>
               </div>
            </div>
         </div>
         <div class="row mt-4">
            <div class="col-sm-12">
               <?php $footer_note = ''; ?>
               <?php if ($row->e_remark != '') { $footer_note .= $row->e_remark; } ?>                  
               <?php if ((int) @$row->jumlah_rfid > 0) { 
                  $footer_note .= " RFID $row->e_customer_name : $row->jumlah_rfid Pcs";
               } ?>
               <p><font size="2"><?= $footer_note ?></font></p>
            </div>
         </div>
         <div class="row">
         <?php } ?>
         </div>
         <div class="noDisplay">
            <div class="text-center"> <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button"> <span><i class="fa fa-print"></i> Print</span> </button> </div>
         </div>   
      </div>
      <!-- </table> -->
   </div>
   <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js"></script>
   <script type="text/javascript">  
      window.onafterprint = function (){
         var id    = '<?= $id ?>';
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