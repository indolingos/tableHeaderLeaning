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
	<?php if ($data->f_pkp == 't') { ?>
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
		<table width="95%" class="nmper" border="0">
			<tr>
				<td colspan="10" class="gariskiri gariskanan garisatas garisbawah" style="padding-top: .75rem;">&nbsp;&nbsp;&nbsp;P E M B E L I<br>
					&nbsp;&nbsp;&nbsp;Nama&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp; <?php echo strtoupper(check_constant("NmPerusahaan")); ?><br>
					&nbsp;&nbsp;&nbsp;Alamat&nbsp;&nbsp;&nbsp;:&nbsp;<?php echo check_constant("AlmtPerusahaan"); ?><br>
					&nbsp;&nbsp;&nbsp;NPWP&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?php echo check_constant("NPWPPerusahaan"); ?><br>
				</td>
			</tr>
			<tr>
				<td colspan=10 align="center" class="judul gariskiri gariskanan"><br>D E B E T &nbsp; N O T A
				</td>
			</tr>
			<tr>
				<td colspan=10 align="right" class="gariskiri gariskanan">Nomor <?php echo $data->i_document; ?>&nbsp;&nbsp;
				</td>
			</tr>
			<tr>
				<td align="left" colspan="6" class="gariskiri garisbawah">&nbsp;&nbsp;&nbsp;(Atas Faktur Pajak No. <?php echo $data->i_faktur_pajak; ?></td>
				<?php if ($data->d_faktur_pajak == '') { ?>
					<td align="right" colspan="4" class="gariskanan garisbawah">Tanggal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)&nbsp;&nbsp;
					<?php } else { ?>
					<td align="right" colspan="4" class="gariskanan garisbawah">Tanggal <?php echo $data->d_faktur_pajak . ' )'; ?><?php } ?>&nbsp;&nbsp;
					</td>
			</tr>
			<tr>
				<td colspan=10 class="gariskiri gariskanan"><br>&nbsp;&nbsp;&nbsp;K E P A D A &nbsp;&nbsp; P E N J U A L<br>
					&nbsp;&nbsp;&nbsp;Nama&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?php echo $data->e_supplier_name; ?><br>
					&nbsp;&nbsp;&nbsp;Alamat&nbsp;&nbsp;&nbsp;:&nbsp;<?php echo $data->e_supplier_address . " " . $data->e_supplier_city; ?><br>
					&nbsp;&nbsp;&nbsp;NPWP&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?php echo $data->i_supplier_npwp; ?>
				</td>
			</tr>
			<tr>
				<td align="center" class="gariskiri garisbawah garisatas">No <br> Urut
				</td>
				<td align="center" class="gariskiri garisbawah garisatas">Nama Barang Kena Pajak/<br>Barang Mewah yang<br>Dikembalikan
				</td>
				<td align="center" class="gariskiri garisbawah garisatas">Diskon 1
				</td>
				<td align="center" class="gariskiri garisbawah garisatas">Diskon 2
				</td>
				<td align="center" class="gariskiri garisbawah garisatas">Diskon 3
				</td>
				<td align="center" class="gariskiri garisbawah garisatas">Kuantitas
				</td>
				<td align="center" class="gariskiri garisbawah garisatas">Harga Satuan<br>Menurut Faktur Pajak<br>(Rp.)
				</td>
				<td align="center" class="gariskiri garisbawah garisatas">Harga jual yang<br>dikembalikan<br>(Rp.)
				</td>
				<td align="center" class="gariskiri garisbawah garisatas">DPP (Rp.)
				</td>
				<td align="center" class="gariskiri garisbawah garisatas gariskanan">PPN (Rp.)
				</td>
			</tr>
			<?php
			$i = 0;
			$total = 0;
			$jdis = 0;
			$jds = 0;
			$dppp = 0;
			$pppn = 0;
			$el = 0;
			if (@$detail) {
				foreach ($detail as $rowi) {
					$i++;

			?>
					<tr>
						<td align="center" style="width:5%" class="gariskiri"><?php echo $i; ?>&nbsp;&nbsp;</td>
						<td align="left" style="width:39%" class="gariskiri">&nbsp;<?php echo $rowi->e_material_name; ?></td>
						<td align="right" style="width:5%" class="gariskiri"><?php echo $rowi->n_diskon1; ?>&nbsp;&nbsp;</td>
						<td align="right" style="width:5%" class="gariskiri"><?php echo $rowi->n_diskon2; ?>&nbsp;&nbsp;</td>
						<td align="right" style="width:5%" class="gariskiri"><?php echo $rowi->n_diskon3; ?>&nbsp;&nbsp;</td>
						<td align="right" style="width:7%" class="gariskiri"><?php echo $rowi->n_quantity; ?>&nbsp;&nbsp;</td>
						<td align="right" style="width:17%; min-width: 68px;" class="gariskiri"><?php echo formatRoundOrInt($rowi->v_price); ?>&nbsp;&nbsp;</td>
						<td align="right" style="width:17%; min-width: 68px;" class="gariskiri"><?php echo formatRoundOrInt($rowi->v_price_total); ?>&nbsp;&nbsp;</td>
						<td align="right" style="width:17%; min-width: 68px;" class="gariskiri"><?php echo formatRoundOrInt($rowi->v_dpp); ?>&nbsp;&nbsp;</td>
						<td align="right" style="width:17%; min-width: 68px;" class="gariskiri gariskanan"><?php echo formatRoundOrInt($rowi->v_ppn); ?>&nbsp;&nbsp;</td>
					</tr>
				<?php }
			}
			do { ?>
				<tr>
					<td align="right" class="gariskiri">&nbsp;</td>
					<td align="left" class="gariskiri">&nbsp;</td>
					<td align="right" class="gariskiri">&nbsp;</td>
					<td align="right" class="gariskiri">&nbsp;</td>
					<td align="right" class="gariskiri">&nbsp;</td>
					<td align="right" class="gariskiri">&nbsp;</td>
					<td align="right" class="gariskiri">&nbsp;</td>
					<td align="right" class="gariskiri">&nbsp;</td>
					<td align="right" class="gariskiri">&nbsp;</td>
					<td align="right" class="gariskiri gariskanan">&nbsp;</td>
				</tr>
			<?php
				$i++;
			} while ($i <= 25); ?>
			<tr>
				<td align="right" class="gariskiri">&nbsp;</td>
				<td align="left" class="gariskiri">&nbsp;</td>
				<td align="right" class="gariskiri">&nbsp;</td>
				<td align="right" class="gariskiri">&nbsp;</td>
				<td align="right" class="gariskiri">&nbsp;</td>
				<td align="right" class="gariskiri">&nbsp;</td>
				<td align="left" class="gariskiri">&nbsp;Jumlah</td>
				<td align="right" class="gariskiri"><?php echo formatRoundOrInt($data->v_total) ?>&nbsp;&nbsp;</td>
				<td align="right" class="gariskiri">&nbsp;</td>
				<td align="right" class="gariskiri gariskanan">&nbsp;</td>
			</tr>
			<tr>
				<td align="right" class="gariskiri garisbawah">&nbsp;</td>
				<td align="left" class="gariskiri garisbawah">&nbsp;</td>
				<td align="right" class="gariskiri garisbawah">&nbsp;</td>
				<td align="right" class="gariskiri garisbawah">&nbsp;</td>
				<td align="right" class="gariskiri garisbawah">&nbsp;</td>
				<td align="right" class="gariskiri garisbawah">&nbsp;</td>
				<td align="right" class="gariskiri garisbawah">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Potongan</td>
				<td align="right" class="gariskiri garisbawah"><?php echo formatRoundOrInt($data->v_diskon) ?>&nbsp;&nbsp;</td>
				<td align="left" class="gariskiri garisbawah"></td>
				<td align="right" class="gariskiri gariskanan garisbawah"></td>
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
				<td colspan="7" class="gariskiri garisbawah">&nbsp;&nbsp;&nbsp;Jumlah Harga Jual yang dikembalikan :</td>
				<td align="right" class="gariskiri garisbawah" width="195px"><?php echo formatRoundOrInt($data->v_total); ?>&nbsp;&nbsp;</td>
				<td align="right" class="gariskiri garisbawah" width="195px"><?php echo formatRoundOrInt($data->v_total_dpp); ?>&nbsp;&nbsp;</td>
				<td align="right" class="gariskanan gariskiri garisbawah" width="195px"><?php echo formatRoundOrInt($data->v_total_ppn); ?>&nbsp;&nbsp;</td>
			</tr>
			<?php if ($data->v_total_ppn > 0) { ?>
				<tr>
					<td colspan="7" class="gariskiri garisbawah">&nbsp;&nbsp;&nbsp;Jumlah pajak yang dikurangkan :<br>
						&nbsp;&nbsp;&nbsp;a. Pajak Pertambahan Nilai<br>
						&nbsp;&nbsp;&nbsp;b. Pajak Penjualan atas Barang Mewah</td>
					<td align="right" width="195px" class="gariskiri gariskanan garisbawah"><br><?php echo formatRoundOrInt($data->v_total_ppn); ?>&nbsp;&nbsp;<br></td>
					<td align="right" width="195px" class="gariskiri gariskanan garisbawah"><br><?php echo formatRoundOrInt(0); ?>&nbsp;&nbsp;<br></td>
					<td align="right" width="195px" class="gariskiri gariskanan garisbawah"><br><?php echo formatRoundOrInt(0); ?>&nbsp;&nbsp;<br></td>
				</tr>
				<tr>
					<td colspan="7" class="gariskiri garisbawah">&nbsp;&nbsp;&nbsp;Total :</td>
					<td align="right" class="gariskanan gariskiri garisbawah" width="195px"><?php echo formatRoundOrInt($data->v_bersih); ?>&nbsp;&nbsp;</td>
					<td align="right" width="195px" class="gariskiri gariskanan garisbawah"><br><?php echo formatRoundOrInt(0); ?>&nbsp;&nbsp;<br></td>
					<td align="right" width="195px" class="gariskiri gariskanan garisbawah"><br><?php echo formatRoundOrInt(0); ?>&nbsp;&nbsp;<br></td>
				</tr>
			<?php } ?>
			<tr>
				<td colspan="5" class="gariskiri">&nbsp;</td>
				<td colspan="5" class="gariskanan">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="7" class="gariskiri garisbawah">&nbsp;</td>
				<td align="center" colspan="3" class="gariskanan garisbawah"><?php echo $kota; ?><br>
					Pembeli<br><br><br><br>
					(...........................................)
				</td>
			</tr>
			<tr>
				<td colspan="10" class="gariskanan gariskiri garisbawah">&nbsp;&nbsp;&nbsp;Lembar Ke.1 : untuk Pengusaha Kena Pajak yang menerbitkan Faktur Pajak<br>
					&nbsp;&nbsp;&nbsp;Lembar Ke.2 : untuk Pembeli
				</td>
			</tr>
		</table>
	<?php } else { ?>
		<table width="100%" class="nmper" border="0">
			<!-- START TABLE -->
			<tr>
				<td colspan="4">
					<!-- TD AWAL -->
					<!-- START TABEL 1 -->
					<table width="100%" class="nmper kotak" border="0">
						<tr>
							<td rowspan="2" width='50%'>
								<center>
									<img src="<?= base_url(); ?>assets/images/logo/<?= check_constant("Logo"); ?>" alt="company-logo" height="70" width="100">
								</center>
							</td>

							<td colspan='3' style="padding-top:20px;" class="gariskiri garisatas gariskanan judul">
								<center>
									<b>DEBET NOTA<b>
											<hr>
								</center>
							</td>
						</tr>

						<tr class="header-kanan">
							<td class="gariskiri col1">Nomor</td>
							<td class="col2">:</td>
							<td width="120px">&nbsp; <?php echo $data->i_document; ?></td>
						</tr>

						<tr class="header-kanan">
							<td rowspan="2" class="font-company">
								<center>
									<?php echo strtoupper(check_constant("NmPerusahaan")); ?>
									<center>
							</td>

							<td class="gariskiri col1">No. Faktur Pajak</td>
							<td class="col2">:</td>
							<td width="90px">&nbsp; <?php echo $data->i_faktur_pajak; ?></td>
						</tr>

						<tr class="header-kanan">
							<td class="gariskiri col1">Tanggal F.Pajak</td>
							<td class="col2">:</td>
							<td width="90px">&nbsp; <?php if ($data->d_faktur_pajak != "") echo formatdmY($data->d_faktur_pajak); ?></td>
						</tr>
					</table>
					<!-- END TABEL 1 -->

					<!-- TABEL 2 -->
					<table width="100%" border="0" class="gariskanan gariskiri">
						<!-- ------------------------------------START PEMBELI BKP-------------------------------- -->
						<tr>
							<td colspan='3'>
								<h3>PEMBELI BKP</h3>
							</td>
						</tr>

						<tr class="isi">
							<td style="width:100px">Nama</td>
							<td style="width:2px">:</td>
							<td>
								<?php echo $data->e_supplier_name; ?>
							</td>
						</tr>

						<tr>
							<td></td>
							<td></td>
							<td>
								<hr style="height:1px;margin-top: 0px;margin-bottom: 0px;width:95%" align="left">
							</td>
						</tr>

						<tr class="isi">
							<td>Alamat</td>
							<td>:</td>
							<td><?php echo $data->e_supplier_address . " " . $data->e_supplier_city; ?></td>
						</tr>

						<tr>
							<td></td>
							<td></td>
							<td>
								<hr style="height:1px;margin-top: 0px;margin-bottom: 0px;width:95%" align="left">
							</td>
						</tr>

						<tr class="isi">
							<td>N.P.W.P / N.I.K</td>
							<td>:</td>
							<td><?php echo $data->i_supplier_npwp; ?></td>
						</tr>

						<tr>
							<td></td>
							<td></td>
							<td>
								<hr style="height:1px;margin-top: 0px;margin-bottom: 0px;width:95%" align="left">
							</td>
						</tr>

						<!-- ------------------------------------END PEMBELI BKP-------------------------------- -->

						<!-- ------------------------------------START PEMBERI BKP-------------------------------- -->
						<tr>
							<td colspan='3'>
								<h3>PEMBERI BKP</h3>
							</td>
						</tr>

						<tr class="isi">
							<td style="width:100px">Nama</td>
							<td style="width:2px">:</td>
							<td><?php echo strtoupper(check_constant("NmPerusahaan")); ?></td>

						</tr>

						<tr>
							<td></td>
							<td></td>
							<td>
								<hr style="height:1px;margin-top: 0px;margin-bottom: 0px;width:95%" align="left">
							</td>
						</tr>

						<tr class="isi">
							<td>Alamat</td>
							<td>:</td>
							<td><?php echo check_constant("AlmtPerusahaan"); ?></td>
						</tr>

						<tr>
							<td></td>
							<td></td>
							<td>
								<hr style="height:1px;margin-top: 0px;margin-bottom: 0px;width:95%" align="left">
							</td>
						</tr>

						<tr class="isi">
							<td>N.P.W.P</td>
							<td>:</td>
							<td><?php echo check_constant("NPWPPerusahaan"); ?></td>
						</tr>

						<tr>
							<td></td>
							<td></td>
							<td>
								<hr style="height:1px;margin-top: 0px;margin-bottom: 0px;width:95%" align="left">
							</td>
						</tr>

						<tr>
							<td colspan="3"></td>
						</tr>

						<tr>
							<td colspan="3"></td>
						</tr>

						<tr>
							<td colspan="3"></td>
						</tr>

						<tr>
							<td colspan="3"></td>
						</tr>

						<!-- ------------------------------------END PEMBERI BKP-------------------------------- -->
					</table>
					<!-- END TABEL 2 -->

					<!-- START TABEL 3 -->
					<!-- HEADER ITEM -->
					<table width="100%" border="1" class="kotak">
						<tr>
							<th rowspan="2" style="width: 5%">NO.</th>
							<th colspan="2">MACAM DAN JENIS PKP</th>
							<th rowspan="2" style="width: 13%">KUANTITAS</th>
							<th rowspan="2" style="width: 15%">HARGA SATUAN MENURUT FAKTUR PAJAK</th>
							<th rowspan="2">HARGA JUAL BKP</th>
						</tr>
						<tr>
							<th style="width: 13%">KODE PRODUK</th>
							<th style="width: 40%">NAMA PRODUK</th>
						</tr>
					</table>
					<!-- END HEADER ITEM -->

					<!-- DETAIL ITEM -->
					<?php
					$i      = 0;
					$total  = 0;
					$gtotal = 0;
					$vppn   = 0;
					foreach ($detail as $rowi) {
						$i++;
					?>
						<table width="100%" border="0" class="gariskiri gariskanan" style="border-collapse: collapse">
							<tr align="center">
								<td width="4.8%" class="huruf nmper"><?php echo  $i; ?></td>
								<td align="left" width="12.9%" class="huruf nmper gariskiri">&nbsp;<?php echo $rowi->i_material; ?></td>
								<td align="left" width="39.9%" class="huruf nmper gariskiri">&nbsp;
									<?php									
									echo $rowi->e_material_name;
									?>
								</td>
								<td width="7%" class="huruf nmper gariskiri"><?php echo $rowi->n_quantity; ?></td>
								<td width="6%" class="huruf nmper">pcs</td>

								<td width="4%" class="huruf nmper gariskiri" style="text-align: left;">&nbsp;Rp</td>
								<td width="11%" class="huruf nmper" style="text-align: right;"><?php echo formatRoundOrInt($rowi->v_price, 2); ?></td>

								<td width="4%" class="huruf nmper gariskiri" style="text-align: left;">&nbsp;Rp</td>
								<td width="11%" class="huruf nmper" style="text-align: right;"><?php echo formatRoundOrInt($rowi->v_total,2); ?></td>
							</tr>
						</table>
					<?php
					}

					if ($i < 25) {
						$jmlbaris = 27 - $i;
					?>
						<table width="99.9%" border="0" class="gariskiri gariskanan garisbawah" style="border-collapse: collapse">
							<tr align="center">
								<td width='4.8%' rowspan="<?= $jmlbaris; ?>" class="huruf nmper gariskiri">&nbsp;</td>
								<?php
								for ($jml = $i + 1; $jml <= 24; $jml++) {
									echo "<tr> 
                                            <td width='12.9%' class='huruf nmper gariskiri '></td>
                                            <td align='left' width='39.9%' class='huruf nmper gariskiri'>&nbsp;</td>
                                            <td width='7%' class='huruf nmper gariskiri'></td>
                                            <td width='6%' class='huruf nmper'></td>
                                            
                                            <td width='4%' class='huruf nmper gariskiri' style='text-align: left;'>&nbsp;</td>
                                            <td width='11%' class='huruf nmper' style = 'text-align: right;'></td>
                                            
                                            <td width='4%' class='huruf nmper gariskiri' style='text-align: left;'></td>
                                            <td width='11%' class='huruf nmper' style = 'text-align: right;'></td>
                                        </tr>";
								}
								?>
							</tr>

							<tr align="center">
								<td width='4.8%' class="huruf nmper gariskiri"></td>
								<td align='left' width='39.9%' class='huruf nmper gariskiri'>&nbsp;</td>
								<td width='7%' class='huruf nmper gariskiri'></td>
								<td width='6%' class='huruf nmper'></td>

								<td colspan='2' width='15%' class='huruf nmper gariskiri' style='text-align: left;'>&nbsp;Jumlah</td>

								<td width='4%' class='huruf nmper gariskiri' style='text-align: left;'>&nbsp;&nbsp;Rp</td>
								<td width='11%' class='huruf nmper' style='text-align: right;'><?php echo formatRoundOrInt($data->v_bersih, 2); ?></td>

								<?php
								echo "<tr> 
                                <td width='12.9%' class='huruf nmper gariskiri '></td>
                                <td align='left' width='39.9%' class='huruf nmper gariskiri'>&nbsp;</td>
                                <td width='7%' class='huruf nmper gariskiri'></td>
                                <td width='6%' class='huruf nmper'></td>
                                
                                <td colspan='2' width='15%' class='huruf nmper gariskiri' style='text-align: left;'>&nbsp;Potongan</td>
                                
                                <td width='4%' class='huruf nmper gariskiri' style='text-align: left;'>&nbsp;&nbsp;Rp</td>
                                <td width='11%' class='huruf nmper' style = 'text-align: right;'>" . formatRoundOrInt($data->v_diskon, 2) . "</td>
                            </tr>";
								?>
							</tr>
						</table>
					<?php } ?>
					<!-- END DETAIL ITEM -->
					<!-- END TABEL 3 -->

					<!-- START TABEL 4 -->
					<table width="100%" border="0" class="gariskiri gariskanan garisbawah" style="border-collapse: collapse">
						<tr>
							<td class="huruf nmper gariskiri" style="width: 85.7%">
								<i>Jumlah Penggantian BKP Yang Dibatalkan</i>
							</td>
							<td class="huruf nmper gariskiri" style="width: 4%">&nbsp; Rp</td>
							<td class="huruf nmper" style="text-align: right"><?= formatRoundOrInt($data->v_total, 2); ?></td>
						</tr>

						<tr>
							<td class="huruf nmper">
								<i>PPN Yang Diminta Kembali</i>
							</td>
							<td class="huruf nmper gariskiri">&nbsp; Rp</td>
							<td class="huruf nmper" style="text-align: right"><?= formatRoundOrInt($data->v_total_ppn, 2); ?></td>
						</tr>

						<tr>
							<td class="huruf nmper">
								<i>PPNBM Yang Diminta Kembali</i>
							</td>
							<td class="huruf nmper gariskiri">&nbsp; Rp</td>
							<td class="huruf nmper" style="text-align: right">-</td>
						</tr>
					</table>
					<!-- END TABEL 4 -->

					<!-- START TABEL 5 -->
					<table width="100%" border="0" class="gariskiri gariskanan garisbawah" style="border-collapse: collapse">
						<tr>
							<td class="huruf nmper gariskiri" style="width: 80%;text-align: right">
								<?php echo $data->e_supplier_city; ?>, &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							</td>
							<td class="huruf nmper" style="width: 13.7%">
								<?php
								echo $data->d_document; ?>
							</td>
						</tr>

						<?php
						for ($i = 0; $i < 5; $i++) {
							echo "  <tr>
                                        <td colspan = '2'>&nbsp;</td>
                                    </tr>";
						}
						?>

						<tr>
							<td colspan="2" class="huruf nmper gariskiri" style="text-align: right;">
								(..............................................................)
							</td>
						</tr>

						<tr>
							<td colspan="2"></td>
						</tr>

						<tr>
							<td colspan="2"></td>
						</tr>
					</table> <br>
					<!-- END TABEL 5 -->
					<p class="huruf nmper">
						catatan : <br>
						dibuat rangkap 3 (tiga), sebagai berikut : <br>
						lembar 1 : perusahaan <br>
						lembar 2 : pembeli / pelanggan / toko <br>
						lembar 3 : kantor pajak terdekat dari lokasi pembeli ( dimasukkan ke customer service dan dimintakan tanda terima surat )
					</p>
				</td> <!-- END TD AWAL -->
			</tr>
		</table> <!-- END TABLE AWAL -->

		<br class="pagebreak">
	<?php } ?>
	<div class="noDisplay">
		<center><button class="print-button" onclick="window.print()">Print</button></center>
	</div>
</body>