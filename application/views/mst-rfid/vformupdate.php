<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <a href="#" onclick="show('<?= $folder; ?>/cform/perbarui','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">

                    <div class="form-group row">
                        <label class="col-md-6">Product</label>
                        <label class="col-md-3">Quantity</label>
                        <label class="col-md-3">Keteragan</label>
                        <div class="col-sm-6">
                            <select name="id_product" id="id_product" class="form-control input-sm select2" disabled>
                                <option value="<?= $rfid->id_product_base ?>" selected><?= $rfid->product ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="quantity" name="quantity" class="form-control input-sm" value="<?= $rfid->item ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" id="id" name="id" class="form-control input-sm" value="<?= $rfid->id ?>" readonly>
                            <input type="hidden" id="idproductbase" name="idproductbase" class="form-control input-sm" value="<?= $rfid->id_product_base ?>" readonly>
                            <textarea type="text" id="e_remark" name="e_remark" class="form-control input-sm"><?= $rfid->e_remark ?></textarea>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-sm-6">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                        </div>
                        <div class="col-sm-6">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();

        $('#id_product').select2({
            placeholder: 'Cari Product',
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_product/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
    }); */
</script>