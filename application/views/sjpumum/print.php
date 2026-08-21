<?php
require("php/fungsi.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
  <title>SJP Umum</title>
</head>

<body>
  <style type="text/css" media="all">
    /*
@page land {size: landscape;}
*/
    * {
      size: landscape;
    }

    .huruf {
      FONT-FAMILY: Tahoma, Verdana, Arial, Helvetica, sans-serif;
    }

    .miring {
      font-style: italic;

    }

    .ceKotak {
      - background-color: #f0f0f0;
      border-bottom: #000000 1px solid;
      border-top: #000000 1px solid;
      border-left: #000000 1px solid;
      border-right: #000000 1px solid;
    }

    .garis {
      background-color: #000000;
      width: 100%;
      height: 50%;
      font-size: 100px;
      border-style: solid;
      border-width: 0.01px;
      border-collapse: collapse;
      spacing: 1px;
    }

    .garis td {
      background-color: #FFFFFF;
      border-style: solid;
      border-width: 0.01px;
      font-size: 10px;
      FONT-WEIGHT: normal;
      padding: 1px;
    }

    .garisx {
      background-color: #000000;
      width: 100%;
      height: 50%;
      border-style: none;
      border-collapse: collapse;
      spacing: 1px;
    }

    .garisx td {
      background-color: #FFFFFF;
      border-style: none;
      font-size: 10px;
      FONT-WEIGHT: normal;
      padding: 1px;
    }

    .judul {
      font-size: 18px;
      FONT-WEIGHT: normal;
    }

    .nmper {
      font-size: 18px;
      FONT-WEIGHT: normal;
    }

    .isi {
      font-size: 14px;
      font-weight: normal;
      padding: 1px;
    }

    .eusinya {
      font-size: 12px;
      font-weight: normal;
    }

    .ici {
      font-size: 12px;
      font-weight: normal;
    }

    .garisbawah {
      border-top: #000000 0.1px solid;
    }
  </style>
  <style type="text/css" media="print">
    .noDisplay {
      display: none;
    }

    .pagebreak {
      page-break-before: always;
    }
  </style>

  <table style="border-collapse: collapse;" width="100%" border="1">
    <tr>
      <td width='20%'>
        <center>
            <?php 
            $img_source = base_url() . 'assets/logo/default.png';
            if ($company->logo != null) {
                $img_source = base_url() . 'assets/logo/' . $company->logo; 
            }
            ?>           
            <img src="<?= $img_source ?>" border="0" height="64px">
        </center>
      </td>
      <td colspan="3" style="text-align:center" class="judul"><strong>FORMULIR </br> Surat Jalan Pengantar</strong></td>
    </tr>
    <tr>
      <td style="text-align:center">Nomor Dokumen: </br> Form/QAS/034/01</td>
      <td style="text-align:center">Revisi </br> 00</td>
      <td style="text-align:center">Tanggal Efektif </br> -</td>
      <td style="text-align:center">Halaman </br> 1 dari 1</td>
    </tr>
  </table>

  <table style="border-collapse: collapse;" width="100%" border="0" class="isi">
    <tr>
      <td colspan="3">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td style="text-align:center;"></br>No. Urut: <?= $data_header->i_sjp ?></td>
    </tr>
    <tr>
      <td>Dari</td>
      <td>:</td>
      <td><?= $data_header->e_sender ?> / <?= $data_header->e_sender_company ?></td>
      <td></td>
    </tr>
    <tr>
      <td>Untuk</td>
      <td>:</td>
      <td><?= $data_header->e_recipient ?> / <?= $data_header->e_recipient_company ?></td>
      <td></td>
    </tr>
    <tr>
      <td>Tanggal</td>
      <td>:</td>
      <td><?= $data_header->d_sjp ?></td>
      <td></td>
    </tr>
  </table>

  </br>
  Bersama ini dikirimkan barang dengan spesifikasi sebagai berikut :
  <table style="border-collapse: collapse;" width="100%" border="1" class="isi">
    <thead>
      <th>No</th>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Jumlah</th>
      <th>Satuan</th>
      <th>Keterangan</th>
    </thead>
    <?php $no = 0; foreach ($data_detail as $row) { ?>      
        <tr>
            <td style=text-align:center><?= $no +1 ?></td>
            <td><?= $row->i_product ?></td>
            <td><?= $row->e_product ?></td>
            <td style="text-align:center"><?= $row->n_qty ?></td>
            <td style="text-align:center"><?= $row->e_uom ?></td>
            <td><?= $row->e_remark ?></td>
        </tr>
    <?php $no++; } ?>    
  </table>
  Mohon diperiksa kembali sebelum dilakukan penerimaan barang
  </br>
  </br>
  <table align="center">
    <tr>
      <td class="ceKotak" style="text-align:center">
        Dibuat oleh, </br></br></br></br></br>
        (Penyerah Barang) </br>
        (<?= $data_header->e_sender ?>)
      </td>
      <td style="text-align:center;"></td>
      <td class="ceKotak" style="text-align:center">
        Diketahui oleh, </br></br></br></br></br>
        &nbsp;(Atasan Penyerah Barang)&nbsp; </br>
        ( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        )
      </td>
      <td style="text-align:center;"></td>
      <td class="ceKotak" style="text-align:center">
        Diterima oleh, </br></br></br></br></br>
        (Penerima Barang) </br>
        <?php if ($data_header->e_receive != null) { ?>
            (<?= $data_header->e_receive ?>)
        <?php } else { ?> 
            ( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)
        <?php }
        
        ?>
      </td>
    </tr>
  </table></br>

  <div class="noDisplay">
    <center>
      <b>
        <button onClick="window.print()">Print</button>
      </b>
    </center>
  </div>

  <script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-3.5.1.js"></script>
  <script type="text/javascript">
    window.onafterprint = function() {
        console.log('afterprint');
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('sjpumum/cform/updatecetak'); ?>",
            data: {
                'id': '<?= $data_header->id ?>'
            },
            success: function(data) {
                setTimeout(window.close, 500);
            },
            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }
        });
    }

    // only allow 1 page/document print
    // Function to generate a random unique identifier
    function generateUniqueID() {
        return Math.random().toString(36).substr(2, 9);
    }

    // Check if the unique identifier cookie exists
    function isOtherTabOpen() {
        return localStorage.getItem("uniqueID") !== null;
    }

    // Set the unique identifier as a cookie when the page loads
    window.addEventListener("load", () => {
        setTimeout(() => {
            if (!isOtherTabOpen()) {
                const uniqueID = generateUniqueID();
                localStorage.setItem("uniqueID", uniqueID);
            } 
        }, 500)
    });

    // Remove the unique identifier cookie when the page is closed
    window.addEventListener("beforeunload", () => {
        localStorage.removeItem("uniqueID");
    });

  </script>