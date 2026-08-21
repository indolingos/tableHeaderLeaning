<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-3 text-right">
                            <label class="mr-2" for="f_tingkat_rak_rak"><?= $this->lang->line('Tingkat Rak Saja'); ?></label>
                            <input type="radio" id="f_tingkat_rak_rak" name="ftingkatrak" value="t" onchange="changeLabel('<?= $this->lang->line('Tingkat Rak Saja'); ?>', 't')" class="mt-4" <?= ($data->f_tingkat_rak == 't') ? 'checked' : '' ?>>
                        </div>
                        <div class="col-sm-3 text-left">
                            <label class="mr-2" for="f_tingkat_rak_box"><?= $this->lang->line('Box'); ?></label>
                            <input type="radio" id="f_tingkat_rak_box" name="ftingkatrak" value="f" onchange="changeLabel('<?= $this->lang->line('Box'); ?>', 'f')" class="mt-4" <?= ($data->f_tingkat_rak == 'f') ? 'checked' : '' ?>>
                        </div>
                        <div class="col-sm-3"></div>
                    </div>
                    <div class="form-group row">
                        <label class="<?= ($data->f_tingkat_rak == 't') ? 'col-md-4' : 'col-md-3' ?>">Rak</label>
                        <label class="<?= ($data->f_tingkat_rak == 't') ? 'col-md-4' : 'col-md-3' ?>"><?= $this->lang->line('Nama'); ?> <span class="dynamicLabel"><?= $this->lang->line(($data->f_tingkat_rak == 't') ? 'Tingkat Rak Saja' : 'Box'); ?></span></label>
                        <label class="<?= ($data->f_tingkat_rak == 't') ? 'col-md-4' : 'col-md-3' ?>"><span class="dynamicLabel"><?= $this->lang->line(($data->f_tingkat_rak == 't') ? 'Tingkat Rak Saja' : 'Box'); ?></span> RFID</label>
                        <label class="<?= ($data->f_tingkat_rak == 't') ? 'col-md-4' : 'col-md-3' ?> parent" style="<?= ($data->f_tingkat_rak == 't') ? 'display: none' : '' ?>"><?= $this->lang->line('Tingkat Rak Saja'); ?></label>
                        <div class="<?= ($data->f_tingkat_rak == 't') ? 'col-md-4' : 'col-md-3' ?>">
                            <input type="hidden" name="id" id="id" class="form-control" required="" value="<?= $data->id; ?>">
                            <input type="hidden" name="ibagian" id="ibagian" value="<?= $data->id_bagian; ?>">
                            <input type="hidden" name="izona" id="izona" value="<?= $data->id_zona; ?>">
                            <select name="irak" id="irak" class="form-control select2">
                                <option value="<?= $data->id_rak ?>"><?= $data->e_rak_name ?></option>
                            </select>
                        </div>
                        <div class="<?= ($data->f_tingkat_rak == 't') ? 'col-md-4' : 'col-md-3' ?>">
                            <script>
                                let f_tingkat_rak = '<?= $data->f_tingkat_rak ?>';
                                tingkat_rak = (f_tingkat_rak == 't') ? 'tingkat_rak' : 'box';
                            </script>
                            <input type="text" name="enama" id="enama" class="form-control input-sm" maxlength="50" onkeyup="gede(this); clearname(this);" onfocus="highlight(tingkat_rak)" onblur="unhighlight()" placeholder="Maksimal 50 Karakter" value="<?= $data->e_tingkat_rak_name ?>" required="">
                        </div>
                        <div class="<?= ($data->f_tingkat_rak == 't') ? 'col-md-4' : 'col-md-3' ?>">
                            <input type="text" name="itingkatrakrfid" id="itingkatrakrfid" class="form-control input-sm" onkeyup="angkahungkul(this)" value="<?= $data->i_tingkat_rak_rfid ?>" readonly>
                        </div>
                        <div class="<?= ($data->f_tingkat_rak == 't') ? 'col-md-4' : 'col-md-3' ?> parent" style="<?= ($data->f_tingkat_rak == 't') ? 'display: none' : '' ?>">
                            <select name="iparent" id="iparent" class="form-control select2">
                                <option value="<?= $data->id_parent ?>"><?= $data->i_tingkat_rak_parent . ' - ' . $data->e_tingkat_rak_name_parent ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-5 col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                <?php $this->load->view('mst-bagianlayoutgudang/index.php'); ?>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $(".select2").select2();
        $("#enama").focus();

        $('#irak').select2({
            placeholder: 'Pilih Rak',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/rak'); ?>',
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
        }).change(function() {
            $(`#izona`).val($(`#irak`).select2('data')[0].id_zona)
            $(`#ibagian`).val($(`#irak`).select2('data')[0].id_bagian)
            $(`#iparent`).html('');
            $(`#iparent`).val('');
        });

        $('#iparent').select2({
            placeholder: 'Pilih Level',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/parent'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        rak: $('#irak').val(),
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
        }).change(function() {});

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function changeLabel(text, val) {
        $(`.dynamicLabel`).text(text);
        if (val == 't') {
            $(`.parent`).hide();
            $(`.col-md-3`).removeClass('col-md-3').addClass('col-md-4')
        } else {
            $(`.parent`).show();
            $(`.col-md-4`).removeClass('col-md-4').addClass('col-md-3')
        }
    }

    function unhighlight() {
        $(`.container-white`).removeClass('lorong');
        $(`.box`).addClass('palet');
        $(`.cell`).addClass('rak');
        $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        $(`.celldus`).addClass('dus');
        $(`.area`).removeClass('area-color');
    }

    function highlight(text) {
        if (text == 'lorong') {
            $(`.container-white`).addClass('lorong');
            $(`.box`).removeClass('palet');
            $(`.cell`).removeClass('rak');
            $(`.celldus`).removeClass('dus');
            $(`.area`).removeClass('area-color');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        } else if (text == 'palet') {
            $(`.box`).addClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.cell`).removeClass('rak');
            $(`.celldus`).removeClass('dus');
            $(`.area`).removeClass('area-color');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        } else if (text == 'rak') {
            $(`.cell`).addClass('rak');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.celldus`).removeClass('dus');
            $(`.area`).removeClass('area-color');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        } else if (text == 'zona') {
            $(`.area`).addClass('area-color');
            $(`.celldus`).removeClass('dus');
            $(`.cell`).removeClass('rak');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        } else if (text == 'tingkat_rak') {
            $(`.cell_tingkat_rak`).addClass('tingkat_rak');
            $(`.celldus`).removeClass('dus');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.area`).removeClass('area-color');
            $(`.cell`).removeClass('rak');
        } else {
            $(`.celldus`).addClass('dus');
            $(`.cell`).removeClass('rak');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.area`).removeClass('area-color');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        }
    }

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

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>