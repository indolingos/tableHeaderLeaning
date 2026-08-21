<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <input type="hidden" id="id" name="id" value="<?= $data->id ?>" readonly>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Kode Pola Pembayaran</label>
                        <label class="col-md-6">Nama Pola Pembayaran</label>
                        <div class="col-sm-6">
                            <input type="text" name="i_pola_pembayaran" id="i_pola_pembayaran" class="form-control input-sm" autocomplete="off" required placeholder="Standar 2 Digit" minlength="2" maxlength="8" onkeyup="gede(this);" value="<?= $data->i_pola_pembayaran ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="e_pola_pembayaran_name" id="e_pola_pembayaran_name" class="form-control input-sm" maxlength="255" onkeyup="gede(this);" placeholder="contoh: Transfer/Tunai/cek / Giro" value="<?= $data->e_pola_pembayaran_name ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-5 col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $(".select2").select2();
        $("#enama").focus();

        if ($(`#ijenis`).val() == '04') {
            console.log($(this).val());
            $(`.areatea`).show();
        } else {
            $(`.areatea`).hide();
        }

        $('#ibagian').select2({
            placeholder: 'Pilih Bagian',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/bagian'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        //lokasi : $('#ilokasi').val(),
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

        $('#ikelompok').select2({
            placeholder: 'Pilih Kategori Barang',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/kelompok'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        igroup: $('#itype').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });
        $('#iarea').select2({
            placeholder: 'Pilih Area',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/area'); ?>',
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

    $('#ijenis').select2({
        placeholder: 'Pilih Jenis Bagian',
        width: '100%',
        allowClear: true,
        ajax: {
            url: '<?= base_url($folder . '/cform/jenis'); ?>',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                var query = {
                    q: params.term,
                    head: $('#ibagian').val(),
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

    $("#ijenis").change(function() {
        $("#ikelompok").val("");
        $("#ikelompok").html("");
        $("#itype").val($(this).val());
        if ($(this).val() == '04') {
            console.log($(this).val());
            $(`.areatea`).show();
        } else {
            $(`.areatea`).hide();
        }
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/group'); ?>',
            dataType: "json",
            success: function(data) {
                $('#itype').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    $("#ikode").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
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

    $('#f_konsinyasi').change(function() {
        if ($(this).is(':checked')) {
            $(this).val('t');
        } else {
            $(this).val('f');
        }
    });


    $(`#f_pusat`).change(function() {
        if ($(this).is(':checked')) {
            $(this).val('t');
            $.ajax({
                type: "post",
                url: '<?= base_url($folder . '/cform/cekpusat'); ?>',
                data: {
                    id: $(`#id`).val(),
                },
                dataType: "json",
                success: function(data) {
                    if (data == 1) {
                        $(".notepusat").attr("hidden", false);
                        $("#submit").attr("disabled", true);
                    } else {
                        $(".notepusat").attr("hidden", true);
                        $("#submit").attr("disabled", false);
                    }
                },
                error: function() {
                    swal('Error :)');
                }
            });
        } else {
            $(this).val('f');
            $(".notepusat").attr("hidden", true);
            $("#submit").attr("disabled", false);
        }
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>