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

                    <div class="col-md-3">
                        <label for="provinsi" class="form-label">Pilih Provinsi</label>
                        <select id="provinsi" required name="provinsi" class="form-control select2-lg select2">
                            <?php if ($provinsi) {
                                foreach ($provinsi as $key) { ?>
                                    <option value="<?= $key->id; ?>" <?= ($key->id = @$data->id_provinsi) ? 'selected' : ''; ?>><?= $key->e_provinsi; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="kota" class="form-label">Pilih Kota</label>
                        <select id="kota" required name="kota" class="form-control select2-lg select2">
                            <option value="<?= @$data->id_kota; ?>"><?= @$data->e_kota; ?></option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="kode_kecamatan" class="form-label">Kode Kecamatan</label>
                        <input type="hidden" required readonly id="id" name="id" required class="form-control input-sm clear" value="<?= @$data->id; ?>">
                        <input
                            required
                            readonly
                            type="text"
                            id="kode_kecamatan"
                            name="kode_kecamatan"
                            maxlength="50"
                            class="form-control input-sm"
                            placeholder="Kode Kecamatan Maksimal 50 Karakter" value="<?= @$data->i_kode; ?>">
                        <span class="notekode" hidden="true"><b> * Kode Sudah Ada!</b></span>
                    </div>

                    <div class="col-md-3">
                        <label for="nama_kecamatan" class="form-label">Nama Kecamatan</label>
                        <input
                            required
                            type="text"
                            id="nama_kecamatan"
                            name="nama_kecamatan"
                            maxlength="100"
                            class="form-control input-sm"
                            placeholder="Nama Kecamatan Maksimal 100 Karakter" value="<?= @$data->e_kecamatan; ?>">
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
        $("#kode_kecamatan").focus();

        $('#provinsi').select2({
            placeholder: "-- Pilih Provinsi --",
            allowClear: true,
            width: "100%"
        });

        $('#provinsi').on('select2:selecting', function(e) {
            $('#kota').val('');
            $('#kota').html('');
        });

        $('#kota').select2({
            placeholder: 'Pilih Kota',
            allowClear: false,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_kota/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        provinsi: $('#provinsi').val(),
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

        $("#kode_kecamatan").keyup(function() {
            $.ajax({
                type: "post",
                data: {
                    'kode_kecamatan': $(this).val(),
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

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
        }); */
    });
</script>