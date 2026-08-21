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
                        <label for="pulau" class="form-label">Pilih Pulau</label>
                        <select id="pulau" required name="pulau" class="form-control select2-lg select2">
                            <option value="">-- PILIH PULAU --</option>
                            <option value="BALI_NUSRA" <?= (@$data->e_pulau == 'BALI_NUSRA') ? 'selected' : '';  ?>>BALI & NUSA TENGGARA</option>
                            <option value="JAWA" <?= (@$data->e_pulau == 'JAWA') ? 'selected' : '';  ?>>JAWA</option>
                            <option value="KALIMANTAN" <?= (@$data->e_pulau == 'KALIMANTAN') ? 'selected' : '';  ?>>KALIMANTAN</option>
                            <option value="MALUKU" <?= (@$data->e_pulau == 'MALUKU') ? 'selected' : '';  ?>>MALUKU</option>
                            <option value="PAPUA" <?= (@$data->e_pulau == 'PAPUA') ? 'selected' : '';  ?>>PAPUA</option>
                            <option value="SULAWESI" <?= (@$data->e_pulau == 'SULAWESI') ? 'selected' : '';  ?>>SULAWESI</option>
                            <option value="SUMATERA" <?= (@$data->e_pulau == 'SUMATERA') ? 'selected' : '';  ?>>SUMATERA</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="kode_provinsi" class="form-label">Kode Provinsi</label>
                        <input type="hidden" required readonly id="id" name="id" required class="form-control input-sm clear" value="<?= @$data->id; ?>">
                        <input
                            required
                            type="text"
                            id="kode_provinsi"
                            name="kode_provinsi"
                            maxlength="2"
                            class="form-control input-sm"
                            placeholder="Standar 2 Digit" value="<?= @$data->i_kode; ?>" readonly>
                        <span class="notekode" hidden="true"><b> * Kode Sudah Ada!</b></span>
                    </div>

                    <div class="col-md-4">
                        <label for="nama_provinsi" class="form-label">Nama Provinsi</label>
                        <input
                            required
                            type="text"
                            id="nama_provinsi"
                            name="nama_provinsi"
                            maxlength="50"
                            class="form-control input-sm"
                            placeholder="Nama Provinsi Maksimal 50 Karakter"
                            value="<?= @$data->e_provinsi; ?>">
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
        $("#kode_provinsi").focus();

        $('#pulau').select2({
            placeholder: "-- Pilih Pulau --",
            allowClear: true,
            width: "100%"
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#kode_provinsi").keyup(function() {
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