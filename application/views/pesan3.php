<?php

/** mendapatkan response dari backend dengan format
 * 
 * $response = [
 * 		'status' => true,
 * 		'message' => "Pesan dari backend"
 * 		'data' => []
 * ]
 * 
 * 
 */

?>

<?php if (@$status == TRUE && (int) @$data['id'] > 0) { ?>
	<div class="alert alert-success">
		<h4><i class="icon fa fa-check"></i> <b>Berhasil</b></h4>
		<h4>Kode : <b><?= $message ?></b></h4>
		<input type="hidden" id="id" name="id" value="<?= $data['id'] ?>">
	</div>
<?php } elseif (@$status == TRUE) { ?>
	<div class="alert alert-success">
		<h4><i class="icon fa fa-check"></i> <b>Berhasil</b></h4>
		<?php if (@$message != '') { ?>
			<p><?= $message ?></p>
		<?php } ?>
	</div>
<?php } elseif (@$ada == true && $sukses == false) { ?>
	<div class="alert alert-danger">
		<h4><i class="icon fa fa-ban"></i> Gagal!</h4>Maaf, Data Sudah Ada!
		<h4>Kode : <b><?= $kode; ?></b></h4>
	</div>
<?php } else { ?>
	<div class="alert alert-danger">
		<h4><i class="icon fa fa-ban"></i> Gagal!</h4>Maaf, Data Gagal Disimpan!
		<?php if (@$message != '') { ?>
			<p><?= $message ?></p>
		<?php } ?>
		<?php if (@$data['item']) { ?>
			<?php foreach ($data['item'] as $item) { ?>
				<p><?= $item ?></p>
			<?php } ?>
		<?php } ?>
	</div>
<?php } ?>