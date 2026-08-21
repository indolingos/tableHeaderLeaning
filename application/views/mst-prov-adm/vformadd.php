<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="row mb-3">

                    <div class="col-md-4">
                        <label for="pulau" class="form-label">Pilih Pulau</label>
                        <select id="pulau" required name="pulau" class="form-control select2-lg select2">
                            <option value="">-- PILIH PULAU --</option>
                            <option value="BALI_NUSRA">BALI & NUSA TENGGARA</option>
                            <option value="JAWA">JAWA</option>
                            <option value="KALIMANTAN">KALIMANTAN</option>
                            <option value="MALUKU">MALUKU</option>
                            <option value="PAPUA">PAPUA</option>
                            <option value="SULAWESI">SULAWESI</option>
                            <option value="SUMATERA">SUMATERA</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="kode_provinsi" class="form-label">Kode Provinsi</label>
                        <input
                            required
                            type="text"
                            id="kode_provinsi"
                            name="kode_provinsi"
                            maxlength="2"
                            class="form-control input-sm"
                            placeholder="Standar 2 Digit">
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
                            placeholder="Nama Provinsi Maksimal 50 Karakter">
                    </div>
                </div>
                <hr>
                <div class="form-actions">
                    <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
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