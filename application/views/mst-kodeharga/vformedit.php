<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-4">Kode Harga</label>
                        <label class="col-md-4">Nama Harga</label>
                        <label class="col-md-4 text-center">Harga Default</label>
                        <div class="col-sm-4">
                            <input type="hidden" readonly="" name="id" id="id" value="<?= $data->id; ?>">
                            <input type="text" name="iharga" id="iharga" class="form-control" required="" maxlength="20" onkeyup="gede(this); clearcode(this);" value="<?= $data->i_harga; ?>">
                            <span class="notekode" hidden="true"><b>* Kode Sudah Ada!</b></span>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="eharga" id="eharga" maxlength="100" class="form-control" required="" onkeyup="gede(this); clearname(this);" value="<?= $data->e_harga; ?>">
                        </div>
                        <div class="col-sm-4">
                            <input type="checkbox" name="fdefault" id="fdefault" onchange="checkdefault(this)" class="form-control input-sm" value="<?= $data->f_default ?>" <?= ($data->f_default == 't') ? 'checked' : '' ?>>
                            <span class="notedefault text-danger" id="ada" hidden="true"><b> *Harga Default Sudah Ada!</b></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <span class="note">&nbsp;&nbsp;<b>NOTE :</b></span><br>
                        <span class="note">&nbsp;&nbsp;* Standar Kode terdiri dari 2 (dua) angka</span><br>
                        <span class="note">&nbsp;&nbsp;<b>Contoh : 00</b></span>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $("#eharga").focus();
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#iharga").keyup(function() {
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

    function checkdefault(val) {
        if ($(val).is(':checked')) {
            $(val).val('t');
            $.ajax({
                type: "post",
                data: {
                    id: $(`#id`).val()
                },
                url: '<?= base_url($folder . '/cform/cekdefault'); ?>',
                dataType: "json",
                success: function(data) {
                    if (data == 1) {
                        $(".notedefault").attr("hidden", false);
                        $("#submit").attr("disabled", true);
                    } else {
                        $(".notedefault").attr("hidden", true);
                        $("#submit").attr("disabled", false);
                    }
                },
                error: function() {
                    swal('Error :)');
                }
            });
        } else {
            $(val).val('f');
            $(".notedefault").attr("hidden", true);
            $("#submit").attr("disabled", false);
        }
    }
</script>