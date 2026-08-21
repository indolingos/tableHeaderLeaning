<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="col-md-12">
                    <div id="pesan"></div>

                    <div class="form-group row">
                        <label class="col-md-2">Kode Makloon</label>
                        <label class="col-md-4">Nama Makloon</label>
                        <label class="col-md-2">Kode Jasa</label>
                        <label class="col-md-4">Nama Jasa</label>
                        <div class="col-sm-2">
                            <input type="text" id="itype" name="itype" class="form-control input-sm" value="<?= @$i_type_makloon ?>" required="" autocomplete="off" maxlength="20" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" onkeyup="gede(this);clearname(this);" name="etype" class="form-control input-sm" maxlength="40" value="" placeholder="Cutting" required>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="i_kode_jasa" name="i_kode_jasa" class="form-control input-sm" value="" required="" onkeyup="gede(this);clearname(this);" placeholder="CT" required>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="e_nama_jasa" name="e_nama_jasa" class="form-control input-sm" maxlength="255" value="" placeholder="Jasa Cutting" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-8 col-sm-5">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>

                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <span style="color: #8B0000"><b>NOTE :</b></span><br>
                        <span style="color: #8B0000"><b>* Kode Makloon otomatis terisi. tidak bisa dirubah</span>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $(".select2").select2();
        $("#itype").focus();
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#itype").keyup(function() {
        return;
        var kode = $(this).val();
        $.ajax({
            type: "post",
            data: {
                'kode': kode,
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                /*var x = parseInt(kode.length)-1;*/
                if (data == 1) {
                    $("#cek").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                    /*$('#ibrand').val(kode.substring(0, x));*/
                } else {
                    $("#cek").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });


    function checklength(el) {
        if (el.value.length != 7) {
            swal("Kode Harus 7 Karakter");
        }
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>