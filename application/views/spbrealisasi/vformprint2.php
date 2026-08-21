<!DOCTYPE html>
<html>
<head>
   <title><?= $title;?></title>
   <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
   <style type="text/css">
      .table thead tr th {
         padding: 2px 10px !important;
      }
      .header{
         font-size: 11px; padding: 2px 10px !important;
         vertical-align: middle !important;
         margin-left: auto;
         margin-right: auto;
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
      #table-ttd td {
         font-size: 11px; 
         text-align: center;
         vertical-align: middle;
         margin-left: auto;
         margin-right: auto;
         border-collapse: collapse;
         padding-top: unset;
         padding-bottom: unset;
      }
      
      .table.table-bordered th {
         height: fit-content;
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
   foreach($data->result() as $row){ ?>
      <!-- color CSS -->
      <div class="white-box printableArea">
         <!-- <table class="isinya" border='0' align="center" width="70%"> -->
            <div class="row">
               <div class="col-sm-12">
                  <div class="row">
                     <div class="col-sm-12">
                        <div class="pull-left">
                           <address style="padding:0px">
                              <h3 class="juduldok"><b><?= check_constant('NmPerusahaan');?></b><br></h3>
                           </address>
                        </div>
                        <div class="pull-right text-right huruf13">
                           <?php $kota_perusahaan = @check_constant('KotaPerusahaan') != null ? check_constant('KotaPerusahaan') : 'Cimahi'; ?>
                           <?php $kota_perusahaan = ucwords(strtolower($kota_perusahaan)); ?>
                           <address><?= $kota_perusahaan ?>,&nbsp;<?= date('d', strtotime($row->d_document)).' '.mbulan(date('m', strtotime($row->d_document))).' '.date('Y', strtotime($row->d_document));?></address>
                        </div>
                     </div>
                  </div>
                  <hr class="hrna">
                  <div class="row">
                     <div class="col-sm-12">
                        <div class="pull-left"> 
                           <address>
                              <h4 class="font-bold nmperusahaan">Formulir Penyiapan SPB</h4>
                              <table cellpadding="0" cellspacing="0" >
                                 <tr>
                                    <td width="130px" class="text-muted m-l-3 huruf12"><b>Data Pelanggan</b></td> 
                                    <td width="15px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                    <td width="300px" class="text-muted m-l-3 huruf12"><b><?= $row->e_customer_name;?></b></td> 
                                 </tr>
                                 <tr>
                                    <td width="130px" class="text-muted m-l-3 huruf12"><b>Area ~ Kota</b></td> 
                                    <td width="15px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                    <td width="300px" class="text-muted m-l-3 huruf12"><b><?= $row->e_area.' ~ '.$row->e_city_name;?></b></td> 
                                 </tr>
                                 <tr>
                                    <td width="130px" class="text-muted m-l-3 huruf12"><b>Dikirim Ke</b></td> 
                                    <td width="15px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                    <td width="300px" class="text-muted m-l-3 huruf12"><b><?= $row->e_customer_address;?></b></td> 
                                 </tr>
                              </table>
                           </address>
                        </div>
                        <div class="pull-right text-right"> 
                           <h4 class="font-bold nmperusahaan" style="visibility: hidden;">Formulir Penyiapan SPB</h4>
                           <address>
                              <table cellpadding="0" cellspacing="0">
                                 <tr>
                                    <td width="130px" class="text-muted m-l-3 huruf12 text-left"><b>Nomor SPB</b></td> 
                                    <td width="15px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                    <td width="300px" class="text-muted m-l-3 huruf12 text-left pl-2"><b><?= $row->i_document;?></b></td> 
                                 </tr>
                                 <tr>
                                    <td width="130px" class="text-muted m-l-3 huruf12 text-left"><b>Tgl Pesan</b></td> 
                                    <td width="15px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                    <td width="300px" class="text-muted m-l-3 huruf12 text-left pl-2"><b><?= $row->d_document; ?></b></td> 
                                 </tr>
                                 <tr>
                                    <td width="130px" class="text-muted m-l-3 huruf12 text-left"><b>Kode Sales</b></td> 
                                    <td width="15px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                    <td width="300px" class="text-muted m-l-3 huruf12 text-left pl-2"><b><?= $row->i_sales; ?></b></td> 
                                 </tr>
                                 <tr>
                                    <td width="130px" class="text-muted m-l-3 huruf12 text-left"><b>Inisial Nama Helper</b></td> 
                                    <td width="15px" class="text-muted m-l-3 huruf12"><b>:</b></td> 
                                    <td width="300px" class="text-muted m-l-3 huruf12 text-left pl-2"><b></b></td> 
                                 </tr>
                              </table>
                        </address> </div>
                     </div>
                  </div>
                  
                  <div class="row" style="margin-top: 1rem;">
                     <div class="col-sm-12">
                        <div class="table-responsive m-t-0">
                           <table class="table table-bordered" cellpadding="0" cellspacing="0">
                              <thead>
                                 <tr>
                                    <th rowspan="2" width="3%" class="text-center header">No.</th>
                                    <th rowspan="2" class="header">Nama Barang</th>
                                    <th rowspan="2" class="header">Warna</th>
                                    <th rowspan="2" class="text-center header">Banyak yang<br>Dipesan</th>
                                    <th rowspan="2" class="text-center header">Banyak yang<br>Diambil di Rak</th>
                                    <th rowspan="2" class="text-center header">Banyak pemenuhan<br>dari Supplier</th>
                                    <th colspan="5" class="text-center header">Ball Ke</th>
                                 </tr>
                                 <tr>
                                    <th style="height: fit-content;">&nbsp;</th>
                                    <th>&nbsp;</th>
                                    <th>&nbsp;</th>
                                    <th>&nbsp;</th>
                                    <th>&nbsp;</th>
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
                                             <?php /*if(strlen($rowi->e_product_basename )> 48){
                                                $nam    = substr($rowi->e_product_basename, 0, 48);
                                             }else{
                                                $nam    = $rowi->e_product_basename.str_repeat(" ", 48-strlen($rowi->e_product_basename ));
                                             }*/
                                             // echo substr($rowi->i_product_base." - ".$rowi->e_product_basename, 0, 50);
                                             echo $rowi->i_product_base . " - " . $rowi->e_product_basename;
                                             ?>
                                          </td>
                                          <td><?= $rowi->e_remark ?></td>
                                          <td class="text-right">
                                             <?= $rowi->n_quantity;?>
                                          </td>
                                          <td class="text-left"></td>
                                          <td></td>
                                          <!-- ball ke -->
                                          <td style="height: fit-content;">&nbsp;</td>
                                          <td>&nbsp;</td>
                                          <td>&nbsp;</td>
                                          <td>&nbsp;</td>
                                          <td>&nbsp;</td>
                                       </tr>
                                       <?php 
                                    } ?>
                                 </tbody>
                                 <?php } ?> 
                           </table>
                        </div>
                     </div>                  
                     
                     <div class="col-sm-12" style="margin-top: 1rem; margin-bottom: 1rem;">
                        <table id="" width="100%;">
                           <tr>
                              <td class="huruf13" style="width: 200px;">&nbsp;<b>Tanggal Approve AR :</b><br>&nbsp;<?= $row->d_approve ?></td>
                              <td colspan="9" class="huruf13">&nbsp;<b>Keterangan :</b><br>&nbsp;<?= $row->e_remark ?></td>
                           </tr>
                        </table>
                     </div>
                     <div class="container" style="margin-bottom: 1rem;">
                        <div class="row">
                           <table id="table-ttd" class="table table-bordered" width="100%;">
                              <tbody>
                                 <tr>
                                    <td colspan="2">Penyiapan Barang Sesuai SPB</td>
                                    <td colspan="3">Gudang</td>
                                    <td>Total Jumlah Packing</td>
                                 </tr>
                                 <tr>
                                    <td>Tgl & Jam Terima</td>
                                    <td>Tgl & Jam Selesai</td>
                                    <td>Cek I</td>
                                    <td>Cek II</td>
                                    <td>Cek III</td>
                                 </tr>
                                 <tr>
                                    <td style="height: 50px;">&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                 </tr>
                              </tbody>
                           </table>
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