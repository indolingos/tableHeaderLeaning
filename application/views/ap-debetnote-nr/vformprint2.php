<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<title><?= $title; ?></title>
	<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />

	<style type="text/css" media="all">
		* {
			size: landscape;
		}

		@page {
			size: Letter;
			margin: 0mm;
			/* this affects the margin in the printer settings */
		}

		.huruf {
			FONT-FAMILY: Tahoma, Verdana, Arial, Helvetica, sans-serif;
		}

		.miring {
			font-style: italic;

		}

		.wrap {
			margin: 0 auto;
			text-align: left;
		}

		.ceKotak {
			background-color: #f0f0f0;
			border-bottom: #80c0e0 1px solid;
			border-top: #80c0e0 1px solid;
			border-left: #80c0e0 1px solid;
			border-right: #80c0e0 1px solid;
		}

		.kotak {
            border-collapse: collapse;
            border-bottom-width: 0px;
            border-right-width: 0px;
            border-bottom: #000000 0.1px solid;
            border-left: #000000 0.1px solid;
            border-right: #000000 0.1px solid;
            border-top: #000000 0.1px solid;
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

		.garisy {
			background-color: #000000;
			width: 100%;
			height: 50%;
			border-style: solid;
			border-width: 0.01px;
			border-collapse: collapse;
			spacing: 1px;
		}

		.garisy td {
			background-color: #FFFFFF;
			border-style: solid;
			border-width: 0.01px;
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
			font-size: 12px;
			FONT-WEIGHT: normal;
		}

		.nmper {
			margin-top: 0;
			font-size: 10px;
			FONT-WEIGHT: normal;
		}

		.isi {
			font-size: 10px;
			font-weight: normal;
		}

		.eusinya {
			font-size: 8px;
			font-weight: normal;
		}

		.garisbawah {
			border-bottom: #000000 0.1px solid;
		}

		.garisatas {
			border-top: #000000 0.1px solid;
		}

		.gariskiri {
			border-left: #000000 1px solid;
		}

		.gariskanan {
			border-right: #000000 1px solid;
		}

		.nobawah {
			border-bottom: #000000 0px solid;
		}

		.print-button {
			display: inline-block;
			padding: 10px 20px;
			font-size: 16px;
			font-weight: bold;
			color: white;
			background: linear-gradient(135deg, #6db3f2, #1e69de);
			border: none;
			border-radius: 5px;
			cursor: pointer;
			box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
			transition: all 0.3s ease;
			text-transform: uppercase;
			letter-spacing: 1px;
		}

		.print-button:hover {
			background: linear-gradient(135deg, #1e69de, #6db3f2);
			box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
			transform: translateY(-2px);
		}

		.print-button:active {
			transform: translateY(0);
			box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
		}
	</style>
	<style type="text/css" media="print">
		.noDisplay {
			display: none;
		}

		.pagebreak {
			page-break-before: auto;
		}
	</style>
</head>

<body>
	<?php		
		if ($data->i_supplier_npwp == '' or $data->i_supplier_npwp == null) $data->i_supplier_npwp = '00.000.000.0.000.000';
		if ($data->d_faktur_pajak != '') {
			$tmp = explode("-", $data->d_faktur_pajak);
			$thn = $tmp[0];
			$th = $tmp[0];
			$bl = $tmp[1];
			$hr = $tmp[2];
			$data->d_faktur_pajak = $hr . " " . month($bl) . " " . $th;
		}
		?>
		<table width="80%" class="nmper" border="0" style="margin-left: auto; margin-right: auto;">
			<tr>
				<td colspan="5" class="gariskiri gariskanan garisatas garisbawah" style="padding-top: .75rem;">&nbsp;&nbsp;&nbsp;P E M B E L I<br>
					&nbsp;&nbsp;&nbsp;Nama&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp; <?= strtoupper(check_constant("NmPerusahaan")); ?><br>
					&nbsp;&nbsp;&nbsp;Alamat&nbsp;&nbsp;&nbsp;:&nbsp;<?= check_constant("AlmtPerusahaan"); ?><br>
					&nbsp;&nbsp;&nbsp;NPWP&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?= check_constant("NPWPPerusahaan"); ?><br>
				</td>
			</tr>
			<tr>
				<td colspan=5 align="center" class="judul gariskiri gariskanan" style="padding-top: 4px; padding-bottom: 4px;">D E B E T &nbsp; N O T A
				</td>
			</tr>
			<tr>
				<td colspan=5 align="center" class="gariskiri gariskanan">Nomor <?= $data->i_document; ?></td>
			</tr>
			<tr>
				<td colspan=5 class="gariskiri gariskanan"><br>&nbsp;&nbsp;&nbsp;K E P A D A &nbsp;&nbsp; P E N J U A L<br>
					&nbsp;&nbsp;&nbsp;Nama&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?= $data->e_supplier_name; ?><br>
					&nbsp;&nbsp;&nbsp;Alamat&nbsp;&nbsp;&nbsp;:&nbsp;<?= $data->e_supplier_address . " " . $data->e_supplier_city; ?><br>
					&nbsp;&nbsp;&nbsp;NPWP&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?= $data->i_supplier_npwp; ?><br>
					&nbsp;&nbsp;&nbsp;Sejumlah Rp. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?= number_format($data->v_total); ?>
				</td>
			</tr>
			<?php
			$tmp = explode("-", $data->d_document);
			$th = $tmp[0];
			$bl = $tmp[1];
			$hr = $tmp[2];
			$data->d_document = $hr . " " . month($bl) . " " . $th;
			$kota = check_constant('KotaPerusahaan'). ",  " . $data->d_document . "         ";
			?>
			<tr>				
				<td align="center" colspan="5" class="gariskiri gariskanan garisbawah"><?= $kota; ?><br>
					Pembeli<br><br><br><br>
					(...........................................)
				</td>
			</tr>
		</table>

	<div class="noDisplay">
		<center><button class="print-button" onclick="window.print()">Print</button></center>
	</div>
</body>