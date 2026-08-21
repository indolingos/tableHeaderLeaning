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
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Kode Size</label>
                        <label class="col-md-3">Nama Size</label>
                        <label class="col-md-6">Keterangan pada dokumen / cetak</label>
                        <div class="col-sm-3">
                            <input type="hidden" readonly="" name="id" value="<?= $data->id; ?>">
                            <input type="text" name="i_size" autocomplete="off" maxlength="20" id="i_size" class="form-control" onkeyup="gede(this); clearcode(this);" required="" value="<?= $data->i_size; ?>">
                            <span class="notekode" hidden="true"><b>* Kode Sudah Ada!</b></span>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_size_name" id="e_size_name" class="form-control" onkeyup="gede(this); clearname(this);" required="" value="<?= $data->e_size_name; ?>">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="e_remark" id="e_remark" class="form-control" placeholder="contoh: SMALL (Usia 6 - 12 Tahun)" value="<?= $data->e_remark ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <span class="note">&nbsp;&nbsp;<b>NOTE :</b></span><br>
                        <span class="note">&nbsp;&nbsp;* Standar Kode terdiri dari 4 (tujuh) kombinasi huruf dan atau angka</span><br>
                        <!-- <span class="note">&nbsp;&nbsp;* Susunan huruf dapat diambil dari singkatan Nama</span><br>
                            <span class="note">&nbsp;&nbsp;* Susunan angka dapat dikombinasikan antara angka 0 (nol) dengan nomor urutan terakhir pada Kode sebelumnya</span><br><br> -->
                        <span class="note">&nbsp;&nbsp;<b>Contoh : S001/ M001/ L001/ XL01 / 03XL</b></span>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $("#e_size_name").focus();
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#i_size").keyup(function() {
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

    $('#e_size_name').on('keyup', function(e) {
        const value = $(this).val();
        let preValue = `(${value})`;
        if (value == null || value === '') {
            preValue = '';
        }
        $('#e_remark').val(preValue);
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>