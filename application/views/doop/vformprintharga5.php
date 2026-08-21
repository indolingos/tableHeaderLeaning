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
      --default-font: "Arial", sans-serif;
   }

   body{
      background-color: white !important;
      font-family: var(--default-font);
   }

   body,
   table tbody,
   table th,
   .catatan {
      font-family: var(--default-font);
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
      color: var(--default-black) !important;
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

   .no-border {
      border: unset !important;
   }

   .no-border-left {
      border-left: unset !important;
   }

   .no-border-right {
      border-right: unset !important;
   }

   .no-border-top {
      border-top: unset !important;
   }

   .no-border-bottom {
      border-bottom: unset !important;
   }

   .border-bottom-8 {
      border-bottom: 2px solid #888;
   }

   #main-table {
      border-bottom: unset;
   }

   #main-table,
   #main-table thead,
   #main-table thead tr,
   #main-table thead th,
   #main-table tbody,
   #main-table tbody tr,
   #main-table tbody tr td {
      border-left: unset !important;
      border-right: unset !important;
   }

   #main-table thead tr {
      border-top: 2px solid var(--default-black);
      border-bottom: 2px solid var(--default-black);
   }

   #main-table tbody tr,
   #main-table tbody tr td {
      border-top: unset;
      border-bottom: unset;
   }

   #main-table tbody tr:last-child {
      border-bottom: 2px solid var(--default-black);
   }

   #main-table tfoot,
   #main-table tfoot tr,
   #main-table tfoot td {
      border: unset;
      font-size: var(--default-font-size);
      padding: 1px 8px;
   }

   table tfoot tr th {
      padding: 4px !important;
   }


   .line-diskon,
   .line-ppn,
   .line-meterai {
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

   .line-ppn span::before,
   .line-meterai span::before {
      content: "__________";
      font-size: larger;
      position: absolute;
      bottom: 0;
      right: 0;
      transform: translate(-5%, 0%);
   }

   .line-ppn span::after,
   .line-meterai span::after {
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
      color: var(--default-black) !important;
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

      h1,
      h2,
      .section-title {
         page-break-before: avoid;
         page-break-after: avoid;
      }

      body,
      .container,
      .content {
         margin: 0;
         padding: 0;
         font-size: smaller;
      }

      .container,
      .content {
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
$hal = 1;
foreach ($data->result() as $row) { ?>
   <!-- color CSS -->
   <div class="white-box printableArea">
      <!-- <table class="isinya" border='0' align="center" width="70%"> -->
      <div class="row">
         <div class="col-sm-12">
            <div class="row mb-2">
               <div class="col-sm-12" style="display: flex;">
                  <h3 class="juduldok" style="text-decoration: underline"><b>SURAT JALAN (SJ)</b><br></h3>                  
                  <?php $kota_perusahaan = @check_constant('KotaPerusahaan') != null ? check_constant('KotaPerusahaan') : 'Cimahi'; ?>
                  <?php $kota_perusahaan = ucwords(strtolower($kota_perusahaan)); ?>
                  <div class="text-right huruf14" style="flex-grow:1; align-self: flex-end;">
                     <address><?= $kota_perusahaan ?>,&nbsp;<?= date('d', strtotime($row->d_document)) . ' ' . $this->fungsi->mbulan(date('m', strtotime($row->d_document))) . ' ' . date('Y', strtotime($row->d_document)); ?></address>
                  </div>
               </div>
            </div>
            <div class="row mb-4">
               <div class="col-sm-6">
                  <div class="row">
                     <div class="col-sm-12">
                        <?= check_constant('NmPerusahaan'); ?>
                     </div>
                     <div class="col-sm-12">
                        <?= check_constant('AlmtPerusahaan'); ?>
                     </div>
                     <div class="col-sm-12">
                        <?php if (formatYmd($row->d_document) >= '20240801') { ?>
                           <?php if (@check_constant('NPWPPerusahaan')) { ?>
                              NPWP : <?= check_constant('NPWPPerusahaan'); ?>
                           <?php } ?>
                           <?php if (@check_constant('TlpPerusahaan')) { ?>
                              Telp : <?= check_constant('TlpPerusahaan'); ?>
                           <?php } ?>
                        <?php } ?>
                     </div>
                     <div class="col-sm-12">
                        <?= check_constant('KotaPerusahaan'); ?>
                     </div>
                  </div>
               </div>
               <div class="col-6 text-right">
                  <div class="row">
                     <div class="col-12">Kepada Yth,</div>
                     <div class="col-12"><?= $row->e_customer_name; ?></div>
                     <div class="col-12"><?= $row->e_customer_address; ?> </div>
                     <div class="col-12"><?= "$row->e_city_name - $row->e_area" ?> </div>
                  </div>
               </div>

            </div>
            
            <div class="row">
               <div class="col-sm-6 mb-4">
                  <div class="row">
                     <div class="col-sm-5">
                        <span>Nomor Surat Jalan</span><br />
                        <span>Nomor SPB</span>
                     </div>
                     <div class="col-sm-1">
                        <span>:</span><br />
                        <span>:</span><br />
                     </div>
                     <div class="col-sm">
                        <b><?= $row->i_document_cetak ?></b><br />
                        <b><?= $row->i_referensi ?></b>
                     </div>
                  </div>
               </div>  
               <div class="col-6 mb-4">
                  <div class="row">
                     <div class="col-12 text-right">
                        <span>Nomor Referensi : <b><?= $row->i_referensi_spb; ?></b></span>
                     </div>
                  </div>
               </div>               
               <div class="col-sm-12">
                  <p class="pna"> Harap diterima barang-barang berikut ini : </p>
               </div>
               <div class="col-sm-12">
                  <div class="table-responsive m-t-0">
                     <table class="table table-bordered" cellpadding="0" cellspacing="0">
                        <thead>
                           <tr>
                              <th width="3%" class="text-center">NO</th>
                              <th width="auto" class="">NAMA BARANG</th>
                              <th width="6%" class="text-right">QTY</th>
                              <th width="8%" class="">SATUAN</th>
                              <th width="16%" class="text-right">HARGA</th>
                              <th width="16%" class="text-right">JUMLAH</th>
                              <th width="16%" class="text-left">KET</th>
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
                                 $hasiltotal = $hasiltotal + $total;
                           ?>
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
                                       <td class="text-right"> Rp. <?= number_format($rowi->v_price, 2, ',', '.'); ?></td>
                                       <td class="text-right" style="min-width: 100px;"> Rp. <?= number_format($rowi->v_total, 2, ',', '.'); ?></td>
                                       <td><?= $rowi->e_remark; ?></td>
                                    </tr>
                                 <?php } ?>
                              <?php } ?>
                        <?php $rowspan = ($row->f_plus_ppn == 't') ? '5' : '4' ;?>
                           <tr>
                              <th rowspan="<?=  $rowspan; ?>" colspan="2">
                                 <?php if ($is_show_meterai) { ?>
                                    <div class="text-left" style="padding: 0px 8px; border:1px solid #8d99a5; margin-top: 8px;">
                                       <p style="margin-bottom: unset;">Catatan:</p>
                                       <p style="margin-bottom: unset;">Nilai Belum Termasuk Bea Meterai Rp. <?= number_format($company->v_meterai) ?></p>
                                    </div>
                                 <?php } ?>
                              </th>
                           </tr>
                           <tr>
                              <th colspan="3" class="text-right">Total : </th>
                              <th colspan="1" class="text-right">Rp. <?= number_format($row->v_kotor, 2, ',', '.'); ?></th>
                           </tr>
                           <tr>
                              <th colspan="3" class="text-right">Diskon : </th>
                              <th colspan="1" class="text-right"><u>Rp. <?= number_format($row->v_diskon, 2, ',', '.'); ?></u></th>
                           </tr>

                           <?php
                              $label_grand_total = ($row->f_plus_ppn == 't') ? '(Harga Jual, PPN)' : '' ;
                              $hidden = ($row->f_plus_ppn == 't') ? '' : 'hidden' ;
                              $colspan = ($row->f_plus_ppn == 't') ? '5' : '3' ;
                           ?>
                           <tr <?=  $hidden; ?>>
                              <th colspan="3" class="text-right">Harga Jual : </th>
                              <th colspan="1" class="text-right">Rp. <?= number_format($row->v_dpp, 2, ',', '.'); ?></th>
                           </tr>
                           <tr <?=  $hidden; ?>>
                              <th colspan="3" class="text-right">DPP (<?= $current_tax->pengali ?>/<?= $current_tax->pembagi ?> x Harga Jual):</th>
                              <th colspan="1" class="text-right">Rp. <?= number_format($row->v_dpp_new, 2, ',', '.'); ?></th>
                           </tr>
                           <tr <?= $hidden; ?>>
                              <th colspan="<?= $colspan;?>" class="text-right">PPN <?= @$current_tax->pembagi; ?> % : </th>
                              <th colspan="1" class="text-right"><u>Rp. <?= number_format($row->v_ppn, 2, ',', '.'); ?></u></th>
                           </tr>
                           <?php /*<tr <?= $is_show_meterai ? '' : 'hidden' ?>>
                              <th colspan="<?= $colspan;?>" class="text-right">Meterai : </th>
                              <th colspan="1" class="text-right"><u>Rp. <?= number_format($company->v_meterai, 2, ', ', '.') ?></u></th>
                           </tr>*/ ?>
                           <tr>
                              <th colspan="<?= $colspan;?>" class="text-right">Grand Total <?= $label_grand_total ?> :</th>
                              <?php $grand_total = $row->v_bersih //$is_show_meterai ? $row->v_bersih + $company->v_meterai : $row->v_bersih; ?>
                              <th colspan="1" class="text-right">Rp. <?= number_format(round($grand_total), 2, ',', '.'); ?> </th>
                           </tr>
                           <tr>
                              <th colspan="6" style="padding: 0px 8px;border:0;" class="huruf nmper text-right"><i>
                                    (<?php
                                       $bilangan = new Terbilang;
                                       $kata = ucwords($bilangan->eja(round($row->v_bersih)));
                                       $tmp = explode("-", $row->d_document);
                                       $th = $tmp[0];
                                       $bl = $tmp[1];
                                       $hr = $tmp[2];
                                       $d_op = $hr . " " . mbulan($bl) . " " . $th;
                                       echo $kata . " Rupiah"; ?>)
                                 </i>
                              </th>
                           </tr>
                        <?php } ?>
                        </tbody>
                     </table>
                  </div>
               </div>
               <div class="col-sm-12">
                  <div class="row">
                     <div class="col-sm-4">
                        <div class="pull-center m-t-30 text-center">
                           <p class="p mb-4">Penerima,</p>
                           <h3 class="huruf12">(...................................)</h3>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="pull-center m-t-30 text-center">
                           <p class="p mb-4">Mengetahui,</p>
                           <h3 class="huruf12">(...................................)</h3>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="pull-center m-t-30 text-center">
                           <p class="p mb-4">Pengirim,</p>
                           <h3 class="huruf12">(...................................)</h3>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-sm-12">
                  <center>
                     <table id="kotak" class="table table-bordered">
                        <tr>
                           <td class="text-center huruf12">
                              <font size="2px;"> P E N T I N G </font><br><br>KLAIM KEKURANGAN / TOLAKAN BARANG BERLAKU MAKSIMAL 7 HARI DARI BARANG DITERIMA, SURAT JALAN INI BUKAN DOKUMEN PENAGIHAN DAN BUKAN MERUPAKAN BUKTI PEMBAYARAN<br>UNTUK PEMBAYARAN DENGAN GIRO / TRANSFER MOHON DITUJUKAN KE :<br>REKENING <?= check_constant('BkRek'); ?><br><span class="huruf13"><b>A/C : <?= check_constant('NoRek'); ?><br>A/N : <?= check_constant('NmRek'); ?></b></span><br>CALL CENTER : <?= check_constant('CallCenter'); ?> (Telp/WA)<br>MOHON CANTUMKAN NAMA DAN NOMOR SJ
                           </td>
                        </tr>
                     </table>
                  </center>
               </div>
            </div>
            <div class="row">
               <div class="col-sm-12">
                  <p>
                     <font size="2"><?= $row->e_remark ?></font>
                  </p>
               </div>
            </div>
            <?php /*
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