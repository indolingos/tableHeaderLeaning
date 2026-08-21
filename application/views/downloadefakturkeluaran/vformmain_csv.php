<div class="row">
    <div class="col-lg-12">
        <?php if ($message) { ?>
            <?= $message ?>
        <?php } else { ?>
            Otomatis mengunduh file csv. Silakan tutup halaman ini...
        <?php } ?>
    </div>
</div>
<?php $url = site_url($folder. "/cform/generate_csv/") . $dfrom . "/" . $dto . "/" . $i_document_awal . "/" . $i_document_akhir . "/" . $cb_faktur_pengganti;?>
<script type="text/javascript">
    const url = '<?= $url ?>';
    console.log(url);
    window.location = url;
</script>