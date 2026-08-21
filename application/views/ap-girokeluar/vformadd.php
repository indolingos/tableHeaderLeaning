<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus fa-lg mr-2"></i> &nbsp;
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
                            <select name="i_bagian" id="i_bagian" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= ($row->i_bagian == 'AR' ? 'selected' : '') ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_giro_id" id="i_giro_id" autocomplete="off" placeholder="<?= $number ?>"
                                    maxlength="17" class="form-control input-sm" value=""
                                    aria-label="Text input with dropdown button">
                            </div>
                            <span class="notekode" id="ada" hidden="true">* Sudah Ada</span>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="d_giro" name="d_giro" class="form-control input-sm" required=""
                                readonly value="<?php echo date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="d_giro_duedate" name="d_giro_duedate" class="form-control input-sm date" required=""
                                readonly value="<?php echo date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="d_giro_kirim" name="d_giro_kirim" class="form-control input-sm date" required=""
                                readonly value="<?php echo date("d-m-Y"); ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nama Supplier</label>
                        <label class="col-md-3">Bank</label>
                        <label class="col-md-3">Jumlah</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="i_supplier" id="i_supplier" class="form-control select2">
                                <option value=""></option>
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
                            <input type="text" name="e_giro_bank" id="e_giro_bank" autocomplete="off" placeholder="Bank" class="form-control input-sm" value="">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="v_jumlah" id="v_jumlah" autocomplete="off"
                                    class="form-control input-sm" placeholder="Input Jumlah Transfer" required value=""
                                    onkeyup="angkahungkul(this); reformat(this);">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <textarea class="form-control input-sm" name="e_giro_description" placeholder="Note ..."></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-4">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"><i
                                    class="fa fa-lg fa-save"></i>&nbsp;&nbsp;Simpan</button>
                        </div>
                        <div class="col-sm-4">
                            <button type="button" class="btn btn-inverse btn-block btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i
                                    class="fa fa-lg fa-arrow-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;&nbsp;
                        </div>
                        <div class="col-sm-4">
                            <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm"><i
                                    class="fa fa-lg fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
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
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        // number();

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

        $('#i_supplier').select2({
            placeholder: 'Cari Supplier',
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