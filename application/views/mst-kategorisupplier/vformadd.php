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
                        <label class="col-md-3">Kode Kategori Partner</label>
                        <label class="col-md-3">Nama Kategori Partner</label>
                        <label class="col-md-2 text-center">Customer Group</label>
                        <label class="col-md-2 text-center">Filter Cari (Hanya untuk Customer)</label>
                        <label class="col-md-2 text-center">Supplier Group</label>
                        <div class="col-sm-3">
                            <input type="text" id="isuppliergroup" name="isuppliergroup" class="form-control input-sm" autocomplete="off" required="" maxlength="20" onkeyup="gede(this);clearcode(this);" value="">
                            <span id="cek" hidden="true">
                                <font size="3" face="Courier New" color="red">Kode Sudah Ada!</font>
                            </span>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="isuppliergroupname" class="form-control input-sm" maxlength="30" onkeyup="gede(this);clearname(this);" required="" value="">
                        </div>
                        <div class="col-sm-2">
                            <input type="checkbox" name="fcari" class="form-check-input form-control input-sm">
                        </div>
                        <div class="col-sm-2">
                            <input type="checkbox" name="fcustomer" class="form-check-input form-control input-sm">
                        </div>
                        <div class="col-sm-2">
                            <input type="checkbox" name="fsupplier" class="form-check-input form-control input-sm">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-8 col-sm-5">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return check();"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <span style="color: #8B0000"><b>NOTE :</b></span><br>
                        <span style="color: #8B0000">* Standar Kode terdiri dari 5 (lima) kombinasi huruf dan angka</span><br>
                        <span style="color: #8B0000">* Susunan huruf dapat diambil dari singkatan Nama </span><br>
                        <span style="color: #8B0000">* Susunan angka dapat dikombinasikan antara angka 0 (nol) dengan nomor urutan terakhir pada kode sebelumnya</span><br><br>
                        <span style="color: #8B0000"><b>* Contoh : KTG01, KTG02, dst</span>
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
        $("#isuppliergroup").focus();

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#isuppliergroup").keyup(function() {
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

    function check() {
        var el = $("#isuppliergroup").val();
        //alert(el.length);
        if (el.length > 7) {
            swal("Kode Max 7 Karakter");
            return false;
        }
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>