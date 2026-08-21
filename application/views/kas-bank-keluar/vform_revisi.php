<link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css?version=<?= v_js(); ?>" rel="stylesheet">

<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/revisi_pv'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading text-center">
                <h3><?= $title; ?></h3>
            </div>
            <div class="panel-body">
                <div id="pesan">
                    <?php if (@$response != null && !empty($response)) {
                        foreach ($response as $key => $item) { ?>
                            <p class="col-12 text-primary"><?= $item['status'] ?> : <?= $item['message'] ?></p>
                    <?php }
                    } ?>
                </div>
                <div class="col-12 mb-2">
                    <label for="id_company">ID Company</label>
                    <input type="number" name="id_company" id="id_company" class="form-control input-sm" />
                </div>
                <div class="col-12 mb-2">
                    <label for="text_i_pv_id">Text Kode Voucher <span class="font-italic text-secondary">Jika voucher lebih dari satu pisahkan dengan koma (,)</span></label>
                    <textarea name="text_i_pv_id" id="text_i_pv_id" rows="4" class="form-control input-sm"></textarea>
                </div>
                <div class="col-12 mb-2">
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        console.log('ready');
    })
</script>