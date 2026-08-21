<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-2">Tanggal Dokumen</label>
                        <label class="col-md-2">Tanggal Jatuh Tempo</label>
                        <label class="col-md-2">Tanggal Kirim</label>
                        <div class="col-sm-3">
                            <input type="hidden" name="id" id="id" value="<?= $data->i_giro ?>">
                            <select name="i_bagian" id="i_bagian" onchange="number();" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) {
                                                                                    echo 'selected';
                                                                                } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_giro_id" id="i_giro_id" autocomplete="off"
                                    maxlength="17" class="form-control input-sm" value="<?= $data->i_giro_id ?>"
                                    aria-label="Text input with dropdown button">
                                <input type="hidden" name="i_giro_id_old" id="i_giro_id_old" autocomplete="off"
                                    maxlength="17" class="form-control input-sm" value="<?= $data->i_giro_id ?>"
                                    aria-label="Text input with dropdown button">
                            </div>
                            <span class="notekode" id="ada" hidden="true">* Sudah Ada</span>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="d_giro" name="d_giro" class="form-control input-sm" required=""
                                readonly onchange="number();" value="<?= $data->d_giro ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="d_giro_duedate" name="d_giro_duedate" class="form-control input-sm date" required=""
                                readonly onchange="number();" value="<?= $data->d_giro_duedate ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="d_giro_kirim" name="d_giro_kirim" class="form-control input-sm date" required=""
                                readonly onchange="number();" value="<?= $data->d_giro_kirim ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nama Supplier</label>
                        <label class="col-md-3">Bank</label>
                        <label class="col-md-3">Jumlah</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="i_supplier" id="i_supplier" class="form-control select2">
                                <option value="<?= $data->i_supplier ?>" selected><?= $data->e_supplier_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <!-- <select name="i_bank" id="i_bank" class="form-control select2" onchange="number();">
                                <?php if ($bank) {
                                    foreach ($bank as $row): ?>
                                        <option value="<?= $row->id; ?>"><?= "[" . $row->i_bank . "] - " . $row->e_bank_name; ?>
                                        </option>
                                    <?php endforeach;
                                } ?>
                            </select> -->
                            <input type="text" name="e_giro_bank" id="e_giro_bank" autocomplete="off" placeholder="Bank" class="form-control input-sm" value="<?= $data->e_giro_bank ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="v_jumlah" id="v_jumlah" autocomplete="off"
                                    class="form-control input-sm" placeholder="Input Jumlah Transfer" required value="<?= number_format($data->v_jumlah) ?>"
                                    onkeyup="angkahungkul(this); reformat(this);">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <textarea class="form-control input-sm" name="e_giro_description" placeholder="Note ..."><?= $data->e_giro_description ?></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"
                                    onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <?php } ?>
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i
                                        class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i
                                        class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i
                                        class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#addrow").attr("disabled", true);
            $("#send").attr("disabled", false);
        }); */

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#i_supplier').select2({
            placeholder: 'Cari supplier',
            minimumInputLength: 1,
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/supplier/'); ?>',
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
        }).change(function(event) {});

        $('#i_giro_id').keyup(function() {
            cek_kode();
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    //new script
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_giro').val(),
                'i_bagian': $('#i_bagian').val(),
                'id': $('#id').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_giro_id').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function cek_kode() {
        $.ajax({
            type: "post",
            data: {
                i_giro_id: $('#i_giro_id').val(),
                i_giro_id_old: $('#i_giro_id_old').val(),
            },
            url: '<?= base_url($folder . '/cform/cek_code_edit') ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            /* error: function() {
                Swal.fire("Error :)");
            }, */
        });
    }
</script>