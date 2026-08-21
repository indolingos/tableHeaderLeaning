<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak <?= $title; ?></title>
    <link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css?v=2" rel="stylesheet">
    <link href="<?= base_url('assets/css/print.css'); ?>" rel="stylesheet" type="text/css">

    <style>       
        .border-top {
            border-top: 1px solid #333;
        }
        .border-side {
            border-left: 1px solid #333; 
            border-right: 1px solid #333;
        }
        .border-right {
            border-right: 1px solid #333;
        }
        .border-bottom {
            border-bottom: 1px solid #333;
        }
        table tbody td {
            padding: .25rem .5rem !important;
        }
        .ml--1 {
            margin-left: -15px;
        }
        @media print {
            body {
                width: 100% !important;
                margin: auto;
            }
            body, section {
                -webkit-print-color-adjust: exact;
                font-size: inherit !important;
            }
            .row {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                -webkit-flex-wrap: wrap;
                    -ms-flex-wrap: wrap;
                        flex-wrap: wrap;
                margin-right: -15px;
                margin-left: -15px;
                }
            table tbody td {
                font-size: inherit !important;            
            }
        }
        @page  { 
            size: auto;
            margin: 0mm 0mm 0mm 0mm;
        } 

        <?php 
        $ua = getBrowser(); 
        $browser_name = strtolower($ua['name']);
        if (strpos($browser_name, 'mozilla') !== false) { ?>           
            @media print {
                table tbody td {
                    font-size: 7pt !important;
                }
            }
        <?php } ?>
    </style>
</head>
<body>

<div class="area-print">
<?php foreach($data->result() as $row) { ?>
            <div class="container-fluid pt-4">
               <section id="kop" style="border: 1px solid #333; background: #c9c9c9!important">
                  <div class="row">
                     <div class="col-3 p-2 text-center" style="border-right: 1px solid #333;">
                        <img src="<?= base_url() . 'assets/images/logo/' .$company->logo ?>" class="img-fluid" alt="logo-perusahaan" style="height:64px; width:auto;"/>
                     </div>
                     <div class="col-9 p-4 text-center">
                        <?php switch ($row->i_document) {
                              case (strpos($row->i_document, 'STB') !== false): {
                                 $t_document = 'Serah Terima Barang (STB)'; break;
                              }
                              case (strpos($row->i_document, 'SJP') !== false): {
                                 $t_document = 'Surat Jalan Pengantar'; break;
                              }
                              default: $t_document = 'Surat Jalan'; break;
                        } ?>
                        <div style="display: flex;width: 100%;justify-content: center;height: 100%;">
                              <h3 style="margin-bottom: unset;align-self: center;"><b><?= $t_document ?></b></h3>
                        </div>
                     </div>
                  </div>
               </section>
               <section id="body" class="border-side">
                  <div class="row">
                        <div class="col-12">
                           <span class="float-right pt-2 pr-4"><b>No Urut</b>: <?= $row->i_document ?></span>
                        </div>
                  </div>
               
                  <!-- header STB -->
                  <?php if (strpos($row->i_referensi, 'STB') !== false) { ?>
                        <div class="row ml-4 mr-4 mb-4" style="padding-top: 1rem;">
                           <div class="col-6">
                              <div class="row">
                                    <div class="col-3"><b>Untuk Bagian</b></div>
                                    <div class="col">: <?= strtoupper($row->e_bagian_receive_name)  ?></div>
                              </div>
                              <div class="row">
                                    <div class="col-3"><b>Tanggal</b></div>
                                    <div class="col">: <?= date('d-m-Y', strtotime($row->d_document)) ?></div>
                              </div>
                           </div>
                        </div>
                  <?php } else { ?>
                  <!-- header SJ / SJP -->
                        <div class="row ml-4 mr-4 mb-4" style="padding-top: 1rem;">
                           <div class="col-6">
                              <div class="row">
                                    <div class="col-2"><b>Dari</b></div>
                                    <div class="col">: <?= strtoupper($row->e_bagian_name . ' / ' . $company->name) ?></div>
                              </div>
                              <div class="row">
                                    <div class="col-2"><b>Untuk</b></div>
                                    <div class="col">: <?= strtoupper($row->ebagian_reff . ' / ' . $row->e_company_reff)  ?></div>
                              </div>
                              <div class="row">
                                    <div class="col-2"><b>Tanggal</b></div>
                                    <div class="col">: <?= date('d-m-Y', strtotime($row->d_document)) ?></div>
                              </div>
                           </div>
                        </div>
                  <?php } ?>

                  <div class="row ml-4 mr-4">
                        <div class="col-12">
                           <p>Bersama ini dikirimkan barang <?= @$is_retur ?> dengan spesifikasi sebagai berikut:</p>
                        </div>
                  </div>
                  
                  <div class="row ml-4 mr-4">
                        <div class="container-fluid table-responsive">
                           <table class="table table-hover table-bordered">
                              <thead style="background: #f8f9fa!important">
                                 <tr>
                                    <th style="width: 35px;">No.</th>
                                    <th style="width: 55px;">Kode</th>
                                    <th style="width: auto;">Nama Barang</th>
                                    <th style="width: 55px;">Jumlah</th>
                                    <th style="width: 55px;">Satuan</th>
                                    <th style="width: 200px;">Keterangan</th>
                                 </tr>      
                              </thead>
                              <tbody>
                                    <?php 
                                    $no = 0;
                                    if ($datadetail) {
                                       foreach ($datadetail->result() as $rowi) { ?>
                                          <?php if($rowi->n_quantity > 0){ $no++; ?>
                                             <tr>
                                                <td class="text-center"><?= $no;?></td>
                                                <td><?= $rowi->i_product_base ?></td>
                                                <td><?= substr($rowi->e_product_basename, 0, 50)?></td>
                                                <td class="text-right">
                                                   <?= $rowi->n_quantity;?>
                                                </td>
                                                <td class="text-left"><?= $rowi->e_satuan_name;?></td>
                                                <td>
                                                   <?= $rowi->e_remark;?>
                                                   &nbsp;
                                                   <?= $rowi->e_color_name ?>
                                                </td>
                                             </tr>
                                          <?php } ?>
                                       <?php } ?>
                                    </tbody>
                                 <?php } ?> 
                           </table>
                        </div>
                  </div>
                  <div class="row ml-4">
                        <div class="col-12 mb-5">
                           <p>Mohon diperiksa kembali sebelum dilakukan penerimaan barang</p>
                        </div>
                  </div>
               </section>
               <section id="footer" class="border-side border-bottom pb-5">
                  <div class="row justify-content-center">
                     <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                        <h5 style="margin-bottom: 80px;">Dibuat Oleh,</h5>
                        <p>(_________________)</p>
                     </div>
                     <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                        <h5 style="margin-bottom: 80px;">Diketahui Oleh,</h5>
                        <p>(<!-- _________________ --><?= $row->e_name ?>)</p>
                     </div>
                     <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                        <h5 style="margin-bottom: 80px;">Diterima Oleh,</h5>
                        <p>(_________________)</p>
                     </div>
                  </div>
               </section>
            </div>          
         </div>
<?php } ?>
         <div class="noDisplay text-center" style="margin-top: 25px">
            <button id="print" class="print-button" onclick="window.print();"><span class="print-icon"></span></button>
         </div>
      </div>
   </div>
</body>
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