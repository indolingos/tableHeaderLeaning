<!DOCTYPE html>
<html>
<head>
   <title><?= $title;?></title>
   <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
   <style type="text/css">
      .header{
         font-size: 13px; padding: 2px 10px !important;
      }

      .table-bordered tfoot th {
         border: 0 !important;
         font-size: 12px; 
         padding: 0px 8px !important;
      }

      .table-bordered tbody td {
         font-size: 11px; padding: 1px 8px !important;
      }

      .huruf10{
         font-size: 10px !important;
      }

      .huruf11{
         font-size: 11px !important;
      }

      .huruf12{
         font-size: 12px !important;
      }

      .huruf13{
         font-size: 13px !important;
      }

      .juduldok{
         font-size: 18px; line-height: 0px !important;
      }

      .nmperusahaan{
         font-size: 14px; line-height: 10px !important;
      }

      .hrna{
         margin-top: -1rem !important;
         margin-bottom: 0rem !important;
      }

      .hr{
         margin-top: 0rem !important;
         margin-bottom: 0rem !important; 
         font-size: 9px;
      }

      .pna{
         font-size: 12px; 
         margin-top: -0.75rem !important;
         margin-bottom: 0rem !important;
      }

      .p{
         font-size: 12px; 
         margin-top: -1rem !important; 
         margin-bottom: 1rem !important;
      }

      .isi{
         font-size: 11px; padding: 1px 8px !important;
      }
      #kotak {
         border-collapse: collapse;
         font-size: 12px;
         border: 1px solid #e4e7ea;
      }
   </style>
   <style type="text/css" media="print">
      .noDisplay{
         display:none;
      }
      .pagebreak {
         page-break-before: always;
      }
      @media print {
         .page-break { display: block; page-break-before: always; }
      }
      .style {
         padding: 1px 8px;
      }
      {
         size: portrait;
      }
      @page { size: Letter;
         margin: 0mm;  /* this affects the margin in the printer settings */
      }
   </style>
</head>
<body>
   <?php include ("php/fungsi.php");?>
   <?php 
   $hal=1;
   foreach($data->result() as $row){?>
      <!-- color CSS -->
      <div class="white-box printableArea">
         <!-- <table class="isinya" border='0' align="center" width="70%"> -->
            <div class="row">
               <div class="col-sm-12">
                  <div class="row">
                     <div class="col-sm-12">
                        <div class="pull-left">
                           <address style="padding:0px">
                              <h3 class="juduldok"><b>SURAT PERMINTAAN BARANG (SPMB)</b><br></h3>
                           </address>
                        </div>
                        <?php $kota_perusahaan = @check_constant('KotaPerusahaan') != null ? check_constant('KotaPerusahaan') : 'Cimahi'; ?>
                        <?php $kota_perusahaan = ucwords(strtolower($kota_perusahaan)); ?>
                        <div class="pull-right text-right huruf13"> <address><?= $kota_perusahaan ?>,&nbsp;<?= date('d', strtotime($row->d_document)).' '.mbulan(date('m', strtotime($row->d_document))).' '.date('Y', strtotime($row->d_document));?></address></div>
                     </div>
                  </div>
                  <hr class="hrna">
                  <div class="row">
                     <div class="col-sm-12">
                        <div class="pull-left"> 
                           <address>
                              <h4 class="font-bold nmperusahaan"><?= check_constant('NmPerusahaan');?></h4>
                              <table cellpadding="0" cellspacing="0" >
                                 <tr>
                                    <td width="130px" class="text-muted m-l-3 huruf12"><b>Nomor SPMB</b></td> 
                                    <td width="15px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                    <td width="300px" class="text-muted m-l-3 huruf12"><b><?= $row->i_document;?></b></td> 
                                 </tr>
                                 <tr>
                                    <td width="130px" class="text-muted m-l-3 huruf12"><b>Area</b></td> 
                                    <td width="15px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                    <td width="300px" class="text-muted m-l-3 huruf12"><b><?= $row->e_area; ?></b></td> 
                                 </tr>
                              </table>
                           </address>
                        </div>
                     </div>
                  </div>
                  <hr class="hrna">
                  <div class="row">
                     <div class="col-sm-12">
                        <div class="table-responsive m-t-0">
                           <table class="table table-bordered" cellpadding="0" cellspacing="0">
                              <thead>
                                 <tr>
                                    <th width="3%" class="text-center header">No.</th>
                                    <th class="header">Nama Barang</th>
                                    <th class="header">Satuan</th>
                                    <th class="text-right header">Qty</th>
                                    <th class="text-right header">Qty Acc</th>
                                    <th class="text-right header">Qty Pemenuhan</th>
                                    <th class="header">Ket</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                 $no = 0;
                                 if ($datadetail) {
                                    foreach ($datadetail->result() as $rowi) {
                                       $no++;
                                       ?>
                                       <tr>
                                          <td class="text-center"><?= $no;?></td>
                                          <td>
                                             <?php if(strlen($rowi->e_product_basename )>40){
                                                $nam    = substr($rowi->e_product_basename,0,40);
                                             }else{
                                                $nam    = $rowi->e_product_basename.str_repeat(" ",40-strlen($rowi->e_product_basename ));
                                             }
                                             echo $rowi->i_product_base." - ".$nam." - ". $rowi->e_color_name . ' '. $rowi->e_size_remark;
                                             ?>
                                          </td>
                                          <td class="text-left"><?= $rowi->e_satuan_name;?></td>
                                          <td class="text-right">
                                             <?= $rowi->n_quantity;?>
                                          </td>
                                          <td class="text-right">
                                             <?= $rowi->n_acc;?>
                                          </td>
                                          <td class="text-right">
                                             <?= $rowi->n_deliver;?>
                                          </td>
                                          <td><?= $rowi->e_remark;?></td>
                                       </tr>
                                       <?php 
                                    } ?>
                                 </tbody>
                                    <?php 
                                 } ?> 
                           </table>
                        </div>
                     </div>
                     <div class="col-sm-12" >
                        <table id="kotak" width="100%;">
                           <tr>
                              <td colspan="9" class="huruf13">&nbsp;&nbsp;<b>N O T E :</b><br>&nbsp;</td>
                           </tr>
                        </table>
                     </div>
                     <div class="col-sm-12">
                        <div class="row">
                           <div class="col-sm-4">
                              <div class="pull-center m-t-30 text-center">
                                 <p class="p">Pemesan,</p>
                                 <h3 class="huruf12">(...................................)</h3>
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="pull-center m-t-30 text-center">
                                 <p class="p">Mengetahui,</p>
                                 <h3 class="huruf12">(...................................)</h3>
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="pull-center m-t-30 text-center">
                                 <p class="p">Menyetujui,</p>
                                 <h3 class="huruf12">(...................................)</h3>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <hr class="hr">
                  <font size="2">
                     <?php date_default_timezone_set('Asia/Jakarta'); echo "Tanggal Cetak : ".$tgl=date("d")." ".mbulan(date("m"))." ".date("Y").",  Jam : ".date("H:i:s");
                     ?>
                  </font>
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
   </body>
   </html>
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