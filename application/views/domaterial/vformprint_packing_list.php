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
         <div class="row kop mb-4">
            <div class="col-12 justify-content-around" style="display: flex;">
               <div class="logo" style="align-self: center;">
                  <img src="<?= base_url('/assets/images/logo/' . check_constant('Logo')) ?>" style="width: 72px; height:auto;">
               </div>
               <div class="text-center" style="max-width: 60%;">
                  <h3><?= check_constant('NmPerusahaan'); ?></h3>
                  <h5><?= check_constant('AlmtPerusahaan'); ?>, Telp. <?= check_constant('no_telp'); ?></h5>
               </div>
               <div style="width: 72px; height:auto;"></div>
            </div>
            <div class="col-12">
               <hr style="border-color: #0f0f0f !important; border-width:2px;"/>
            </div>

            <div class="col-12 mb-2 text-center">
               <h3><strong>PACKING LIST</strong></h3>
            </div>
            
            <div class="col-12 d-flex justify-content-between">
               <div class="col-4">
                  <span>Kepada Yth,</span><br/>
                  <span><strong><?= $row->e_customer_name ?></strong></span><br/>
                  <span><?= $row->e_customer_address; ?> </span><br/>
                  <span><?= "$row->e_city_name - $row->e_area" ?></span>
               </div>
               <div class="col-2"></div>
               <div class="col-4 d-flex justify-content-start">
                  <div class="">
                     <span></span><br/>
                     <span style="padding-right: 4px;">No. SJ</span><br/>
                     <span style="padding-right: 4px;">No. SPB</span><br/>
                     <span style="padding-right: 4px;">No. Ref</span>
                  </div>
                  <div class="">
                     <span></span><br/>
                     <span>:</span><br/>
                     <span>:</span><br/>
                     <span>:</span>
                  </div>
                  <div>
                     <span></span><br/>
                     <span style="padding-left: 4px;"><b><?= $row->i_document ?></b></span><br/>
                     <span style="padding-left: 4px;"><b><?= $row->i_referensi ?></b></span><br/>
                     <span style="padding-left: 4px;"><b><?= $row->i_referensi_spb ?></b></span>
                  </div>
               </div>
            </div>

         </div> <!-- end row kop -->
         
         <div class="row mb-4">
            <div class="col-12">
               <div class="col-12">
                  <div class="table-responsive m-t-0">
                     <table class="table table-bordered" cellpadding="0" cellspacing="0">
                        <thead>
                           <tr>
                              <th rowspan="2" width="1%" class="text-center">NO</th>
                              <th rowspan="2" width="auto" class="text-center">Barang</th>
                              <th rowspan="2" width="8%" class="text-center">Quantity</th>
                              <th rowspan="2" width="8%" class="text-center">Satuan</th>
                              <th rowspan="2" width="auto" class="text-center">Deskripsi</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php $index = 0; foreach ($packing_list as $_row) { ?>
                              <tr>
                                <td><?= $index +1 ?></td>
                                <td><?= $_row->i_product_base . ' - ' . $_row->e_product_basename . ' - ' . $_row->e_color_name . ' - ' . $_row->e_size_name ?></td>
                                <td class="text-right"><?= $_row->n_quantity;  ?></td>
                                <td class="text-left"><?= $_row->e_satuan;  ?></td>                                 
                                <td class="text-left"><?= $_row->e_deskripsi; ?></td>
                              </tr>
                           <?php $index++; } ?>                              
                        </tbody>
                     </table>
                  </div>
               </div>

               
            </div>
         </div>

         <div class="row">
            <div class="col-12">
               <div class="row">
                  <div class="col-4 text-center"></div>
                  <div class="col-4 text-center"></div>
                  <div class="col-4 text-center">
                     <?php $kota_perusahaan = @check_constant('KotaPerusahaan') != null ? check_constant('KotaPerusahaan') : 'Cimahi'; ?>
                     <?php $kota_perusahaan = ucwords(strtolower($kota_perusahaan)); ?>
                     <p style="margin-bottom: 3rem;">
                           <?= $kota_perusahaan ?>,&nbsp;<?= date('d', strtotime($row->d_document)) . ' ' . $this->fungsi->mbulan(date('m', strtotime($row->d_document))) . ' ' . date('Y', strtotime($row->d_document)); ?>
                     </p>
                     <span>(.......................)</span>
                  </div>
               </div>
            </div>
         </div>
         
      
<?php } ?>
      
         <div class="noDisplay">
            <div class="text-center"> <button id="print" class="btn btn-info btn-outline" onclick="window.print();" type="button"> <span><i class="fa fa-print"></i> Print</span> </button> </div>
         </div>   
   