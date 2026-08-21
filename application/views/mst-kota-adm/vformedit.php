<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="row mb-3">

                    <div class="col-md-4">
                        <label for="provinsi" class="form-label">Pilih Provinsi</label>
                        <select id="provinsi" required name="provinsi" class="form-control select2-lg select2">
                            <?php if ($provinsi) {
                                foreach ($provinsi as $key) { ?>
                                    <option value="<?= $key->id; ?>" <?= ($key->id = @$data->id_provinsi) ? 'selected' : ''; ?>><?= $key->e_provinsi; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="kode_kota" class="form-label">Kode Kota</label>
                        <input type="hidden" required readonly id="id" name="id" required class="form-control input-sm clear" value="<?= @$data->id; ?>">
                        <input
                            required
                            readonly
                            type="text"
                            id="kode_kota"
                            name="kode_kota"
                            maxlength="2"
                            class="form-control input-sm"
                            placeholder="Standar 2 Digit"
                            value="<?= @$data->i_kode; ?>">
                        <span class="notekode" hidden="true"><b> * Kode Sudah Ada!</b></span>
                    </div>

                    <div class="col-md-4">
                        <label for="nama_kota" class="form-label">Nama kota</label>
                        <input
                            required
                            type="text"
                            id="nama_kota"
                            name="nama_kota"
                            maxlength="50"
                            class="form-control input-sm"
                            placeholder="Nama kota Maksimal 50 Karakter"
                            value="<?= @$data->e_kota; ?>">
                    </div>
                </div>
                <hr>
                <div class="form-actions">
                    <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $("#kode_kota").focus();

        $('#provinsi').select2({
            placeholder: "-- Pilih Provinsi --",
            allowClear: true,
            width: "100%"
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#kode_kota").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode_provinsi': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $(".notekode").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $(".notekode").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>