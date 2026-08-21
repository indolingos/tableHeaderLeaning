<html class="loading" lang="en" data-textdirection="ltr">

<head>
      <title>Print <?= $title; ?></title>
      <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="<?= base_url(); ?>assets/css/print.css" rel="stylesheet">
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
            body {
               overflow: hidden;
               width: 100%;
               height: auto;
            }
            /* table {
               width: 100%;
               table-layout: fixed;
               /* word-wrap: break-word; */
            } */
            .page-break { display: block; page-break-before: always; }
            /* * {
               page-break-before: auto;
               page-break-after: auto;
               page-break-inside: avoid;
               margin-bottom: 0;
            } */
         }
         .style {
            padding: 1px 8px;
            size: portrait;
         }
         @page { size: Letter;
            size: A4;
            margin: 10mm;  /* this affects the margin in the printer settings */
         }
      </style>
</head>

<body style="margin-left:.5rem; margin-right: .5rem;">
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
            <td colspan="2" class="text-left">
                <p class="text-bold-700" style="font-size: 26;"><?= $company->name; ?></p>
            </td>
        </tr>
        <tr>
            <td colspan="2">
               <hr style="background-color: gray!important">
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-left"><span class="text-bold-700 mb-4 mt-0 fs-18">Formulir Penyiapan SPMB</span></td>
        </tr>
        <tr>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td width="70%"><span class="text-bold-700"><?= "Data Cabang"; ?> :</span></td>
            <td class="text-right judul"><span>No. SPMB : <?= $data->i_document; ?></span></td>
        </tr>
        <tr>
            <td><span class="judul"><?= $data->i_bagian . ' ~ ' . $data->e_bagian_name; ?></span></td>
            <td class="text-right judul"><span>Tgl. Permintaan : <?= format_bulan(@$data->d_document); ?></span></td>
        </tr>
        <?php /*
        <tr>
            <td><span class="judul"><?= @$data->e_customer_address; ?></span></td>
            <td class="text-right judul"><span>Kode Sales : <?= @$data->i_salesman_id; ?></span></td>
        </tr>
        */ ?>
        <tr>
            <td><span class="judul">&nbsp;</span></td>
            <td class="text-left"><span class="judul">Inisial Nama <i>Helper</i> :</span></td>
        </tr>
    </table>
    <p></p>
    <table class="judul" width="100%" border="1" cellspacing="0" cellpadding="1">
        <thead>
            <tr>
                <th rowspan="2" scope="col" class="text-center" width="3%">No Urut.</th>
                <th width="7%" class="text-center" rowspan="2" scope="col">Kode<br>Barang</th>
                <th class="text-center" rowspan="2" scope="col">Nama Barang</th>
                <th class="text-center" rowspan="2" scope="col">Motif</th>
                <th width="7%" class="text-center" rowspan="2" scope="col">Banyak<br>yang<br>dipesan</th>
                <th width="7%" class="text-center" rowspan="2" scope="col">Banyak yang<br>diambil di<br>Rak</th>
                <th width="7%" class="text-center" rowspan="2" scope="col">Banyak<br>pemenuhan<br>dari <i>Supplier</i></th>
                <th class="text-center" colspan="5">Ball ke-</th>
            </tr>
            <tr>
                <?php for ($i = 1; $i <= 5; $i++) { ?>
                    <th class="text-center"><?= $i; ?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $n = 0;            
                foreach (@$detail->result() as $key) {
                    $n++;
            ?>
                    <tr>
                        <td class="text-center"><?= $n; ?></td>
                        <td class="text-center"><?= $key->i_product_base; ?></td>
                        <td><?= $key->e_product_basename . " - " . $key->e_color_name . " - " . $key->e_size_name ?></td>
                        <td><?= $key->e_remark_realisasi; ?></td>
                        <td class="text-center"><?= $key->n_quantity; ?></td>
                        <td></td>
                        <td></td>
                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                            <td width="3%">&nbsp;</td>
                        <?php } ?>
                    </tr>
            <?php } ?>
            <!-- <tr>
                                        <td colspan="6"><li class="dropdown-divider mt-0 mb-0"></li></td>
                                    </tr> -->
        </tbody>
    </table>
    <br>
    <table class="judul" width="100%" border="0" cellspacing="0" cellpadding="0">
        <tfoot>
            <tr>
                <td width="62%"><strong>KETERANGAN : <?= @$data->e_remark; ?></strong></td>
            </tr>
        </tfoot>
    </table>
    <br>
    <table class="judul ms-4" width="80%" border="1" cellspacing="0" cellpadding="2">
        <tbody class="text-center">
            <tr>
                <td colspan="2">Penyiapan Barang Sesuai SPMB</td>
                <td colspan="3">Gudang</td>
                <td>Total Jumlah Packing</td>
            </tr>
            <tr>
                <td>Tgl & Jam Terima</td>
                <td>Tgl & Jam Selesai</td>
                <td>Cek I</td>
                <td>Cek II</td>
                <td>Cek III</td>
                <td rowspan="2">&nbsp;</td>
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
    <table width="100%" class="noDisplay">
        <tr>
            <td><span class="font-12">*Tanggal Cetak : <?= date('d') . ' ' . getBulan()[date('m')] . ' ' . date('Y') . ' ' . date('H:i:s'); ?></span></td>
        </tr>
        <tr>
            <td class="text-center"><button class="print-button no-print" onclick="window.print();"><span class="print-icon"></span></button></td>
        </tr>
    </table>
    <input type="hidden" id="id" value="<?= @$data->i_sr; ?>">
    <input type="hidden" id="path" value="<?= base_url($folder); ?>">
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