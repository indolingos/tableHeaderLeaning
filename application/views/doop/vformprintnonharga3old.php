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
   * {
      font-family: "Courier", monospace !important;
   }

   /* General styling */
   .header, .table-bordered tfoot th, .table-bordered tbody td, .huruf10, .huruf11, .huruf12, .huruf13, .juduldok, .nmperusahaan, .hrna, .hr, .pna, .p, .isi {
      padding: 2px 6px !important;
      line-height: 1.2 !important; /* Adjust line height for better readability */
   }

   .header {
      font-size: 13px;
   }

   .table-bordered tfoot th {
      font-size: 12px;
      border: 0 !important;
   }

   .table-bordered tbody td, .huruf10 {
      font-size: 10px !important;
   }

   .huruf11 {
      font-size: 11px !important;
   }

   .huruf12 {
      font-size: 12px !important;
   }

   .huruf13 {
      font-size: 13px !important;
   }

   .juduldok {
      font-size: 18px;
      line-height: 1 !important;
   }

   .nmperusahaan {
      font-size: 14px;
      line-height: 1.2 !important;
   }

   /* Adjusting line spacing and margin for consistent layout */
   .hrna {
      margin: 0 !important;
   }

   .hr {
      font-size: 9px;
      margin: 0 !important;
   }

   .pna, .p {
      font-size: 12px;
      margin: 0 !important;
   }

   .isi {
      font-size: 11px;
   }

   /* Border styling for table */
   #kotak {
      border-collapse: collapse;
      border: 1px solid black;
      font-size: 10px;
   }

</style>

<style type="text/css" media="print">
   /* Print-specific styling */
   .noDisplay {
      display: none;
   }

   .pagebreak, .page-break {
      display: block;
      page-break-before: always;
   }

   /* Ensure consistent page size and margins */
   @page {
      size: A4;
      margin: 5mm;
   }

   /* Adjusting padding for better alignment on dot matrix printers */
   .style, .table-bordered tbody td, .table-bordered tfoot th {
      padding: 2px 6px !important;
   }
</style>
<?php include("php/fungsi.php"); ?>
<?php
$hal = 1;
foreach ($data->result() as $row) { ?>
   <!-- color CSS -->
   <div class="white-box printableArea">
      <!-- <table class="isinya" border='0' align="center" width="70%"> -->
      <div class="row">
         <div class="col-sm-12">
            <div class="row">
               <div class="col-sm-12">
                  <div class="pull-left">
                     <address style="padding:0px">
                        <h3 class="juduldok"><b>SURAT JALAN (SJ)</b><br></h3>
                        <!-- <table cellpadding="0" cellspacing="0" >
                              <tr>
                                 <td width="160px" class="text-muted m-l-3 huruf12"><b>Nomor SJ</b></td> 
                                 <td width="10px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                 <td width="300px" class="text-muted m-l-3 huruf12"><b><?= $row->i_document; ?></b></td> 
                              </tr>
                              <tr>
                                 <td width="160px" class="text-muted m-l-3 huruf12"><b>Nomor SPB</b></td> 
                                 <td width="10px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                 <td width="300px" class="text-muted m-l-3 huruf12"><b><?= $row->i_referensi; ?></b></td> 
                              </tr>
                           </table> -->
                     </address>
                  </div>
                  <?php $kota_perusahaan = @check_constant('KotaPerusahaan') != null ? check_constant('KotaPerusahaan') : 'Cimahi'; ?>
                  <?php $kota_perusahaan = ucwords(strtolower($kota_perusahaan)); ?>
                  <div class="pull-right text-right huruf13">
                     <address><?= $kota_perusahaan ?>,&nbsp;<?= date('d', strtotime($row->d_document)) . ' ' . $this->fungsi->mbulan(date('m', strtotime($row->d_document))) . ' ' . date('Y', strtotime($row->d_document)); ?></address>
                  </div>
               </div>
            </div>
            <hr class="hrna">
            <div class="row">
               <div class="col-sm-12">
                  <div class="pull-left">
                     <address>
                        <p>
                           <span class="font-bold nmperusahaan"><?= check_constant('NmPerusahaan'); ?></span><br/>
                           <span class="huruf10"><?= check_constant('AlmtPerusahaan'); ?> </span><br/>
                           <?php if (formatYmd($row->d_document) >= '20240801') { ?>
                              <?php if (@check_constant('NPWPPerusahaan')) { ?>
                                 <span class="huruf10">NPWP : <?= check_constant('NPWPPerusahaan'); ?> </span><br/>
                              <?php } ?>
                              <?php if (@check_constant('TlpPerusahaan')) { ?>
                                 <span class="huruf10">Telp : <?= check_constant('TlpPerusahaan'); ?> </span><br/>
                              <?php } ?>
                              <span class="huruf10"><?= check_constant('KotaPerusahaan'); ?> </span>
                           <?php } ?>
                        </p>
                     </address>
                  </div>
                  <div class="pull-right text-right">
                     <address>
                        <p>
                           <span class="huruf12">Kepada Yth,</span><br/>
                           <span class="font-bold nmperusahaan"><?= $row->e_customer_name; ?></span><br/>
                           <span class="huruf10"><?= $row->e_customer_address; ?> </span><br/>
                           <span class="huruf10"><?= "$row->e_city_name - $row->e_area" ?> </span>
                        </p>
                     </address>
                  </div>
               </div>
            </div>
            <hr class="hrna">
            <div class="row mt-1">
               <div class="col-sm-12">
                  <address style="padding:0px">
                     <table cellpadding="0" cellspacing="0" width="100%">
                        <tr>
                           <td width="150px" class="m-l-3 huruf12" style="padding-bottom: unset !important; padding-top: unset !important;">Nomor Surat Jalan</td>
                           <td width="15px" class="m-l-3 huruf12" style="padding-bottom: unset !important; padding-top: unset !important;">:</td>
                           <td width="300px" class="m-l-3 huruf12" style="padding-bottom: unset !important; padding-top: unset !important;"><?= $row->i_document ?></td>
                           <!-- referensi -->
                           <td width="300px" class="m-l-3 huruf12 text-right">
                              <div style="width: -webkit-fill-available !important;">
                                 Nomor Referensi : <?= $row->i_referensi_spb ?>
                              </div>
                           </td>
                        </tr>
                        <tr>
                           <td width="150px" class="m-l-3 huruf12" style="padding-bottom: unset !important; padding-top: unset !important;">Nomor SPB</td>
                           <td width="15px" class="m-l-3 huruf12" style="padding-bottom: unset !important; padding-top: unset !important;">:</td>
                           <td width="300px" class="m-l-3 huruf12" style="padding-bottom: unset !important; padding-top: unset !important;"><?= $row->i_referensi; ?></td>
                        </tr>
                     </table>
                  </address>
               </div>
               <div class="col-sm-12 mt-2">
                  <p class="pna"> Harap diterima barang-barang berikut ini : </p>
               </div>
               <div class="col-sm-12">
                  <div class="table-responsive m-t-0">
                     <table class="table table-bordered" cellpadding="0" cellspacing="0">
                        <thead>
                           <tr>
                              <th width="3%" class="text-center header">No.</th>
                              <th width="48%" class="header">Nama Barang</th>
                              <th width="8%" class="text-right header">Qty</th>
                              <th width="8%" class="header">Satuan</th>
                              <!-- <th width="24%" class="header">Warna</th> -->
                              <th width="auto"class="header">Ket</th>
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
                                 $hasiltotal = $hasiltotal + $total; ?>
                                 <?php if ($rowi->n_quantity > 0) {
                                    $no++;
                                 ?>
                                    <tr>
                                       <td class="text-center"><?= $no; ?></td>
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
                                       <td><?= substr("$rowi->i_product_base - $rowi->e_product_basename", 0, 50) ?></td>
                                       <td class="text-right">
                                          <?= $rowi->n_quantity; ?>
                                       </td>
                                       <td class="text-left"><?= $rowi->e_satuan_name; ?></td>
                                       <?php /*<td><?= $rowi->e_color_name; ?></td>*/?>
                                       <td><?= $rowi->e_remark; ?></td>
                                    </tr>
                                 <?php } ?>
                              <?php } ?>
                        </tbody>
                     <?php } ?>
                     </table>
                  </div>
               </div>
               <div class="col-sm-12">
                  <div class="row">
                     <div class="col-sm-4">
                        <div class="pull-center m-t-30 text-center">
                           <p class="p">Penerima,</p>&nbsp;&nbsp;&nbsp;
                           <h3 class="huruf12">(.......................)</h3>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="pull-center m-t-30 text-center">
                           <p class="p">Mengetahui,</p>&nbsp;&nbsp;&nbsp;
                           <h3 class="huruf12">(.......................)</h3>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="pull-center m-t-30 text-center">
                           <p class="p">Pengirim,</p>&nbsp;&nbsp;&nbsp;
                           <h3 class="huruf12">(.......................)</h3>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="row mt-4">
               <div class="col-sm-12">
                  <?php $footer_note = ''; ?>
                  <?php if ($row->e_remark != '') { $footer_note .= $row->e_remark; } ?>                  
                  <?php if ((int) $row->jumlah_rfid > 0) { 
                     $footer_note .= " RFID $row->e_customer_name : $row->jumlah_rfid Pcs";
                  } ?>
                  <p><font size="2"><?= $footer_note ?></font></p>
               </div>
            </div>
            <?/*
            <hr class="hr">
            <font size="2">
               <?php date_default_timezone_set('Asia/Jakarta');
               echo "Tanggal Cetak : " . $tgl = date("d") . " " . $this->fungsi->mbulan(date("m")) . " " . date("Y") . ",  Jam : " . date("H:i:s");
               ?>
            </font>
            */ ?>
            <div class="row">
            <?php } ?>
            </div>
            <div class="noDisplay">
               <div class="text-center"> <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button"> <span><i class="fa fa-print"></i> Print</span> </button> </div>
            </div>
         </div>
      </div>
      <!-- </table> -->
   </div>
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