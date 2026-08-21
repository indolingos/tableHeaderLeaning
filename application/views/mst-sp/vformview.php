<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Kode SP</label>
                            <label class="col-md-3">Nama SP</label>
                            <label class="col-md-3">Keterangan SP</label>
                            <label class="col-md-3">Nomor Urut SP</label>

                            <div class="col-sm-3">
                                <input type="hidden" class="form-control text-capitalize" id="id" name="id" value="<?= $data->id ?>" readonly>
                                <input type="text" class="form-control text-capitalize mb-2" placeholder="Kode SP" id="i_sp_id" name="i_sp_id" value="<?= $data->i_sp_id ?>" readonly>

                                <div class="form-check form-switch d-flex align-items-center">
                                    <input type="hidden" name="f_sp_order" id="f_sp_order" value="t" readonly>
                                    <?php if ($data->f_sp_order == 't') { ?>
                                        <input type="checkbox" class="form-check-input form-check-input-primary" id="f_order" checked disabled>&nbsp;&nbsp;
                                        <label for="f_order" id="f_sp_order_text" class="form-check-label text-primary mb-0">
                                            Dapat Melakukan Order
                                        </label>
                                    <?php } else { ?>
                                        <input type="checkbox" class="form-check-input form-check-input-danger" id="f_order" disabled>&nbsp;&nbsp;
                                        <label for="f_order" id="f_sp_order_text" class="form-check-label text-danger mb-0">
                                            Tidak Dapat Melakukan Order
                                        </label>
                                    <?php } ?>
                                </div>
                            </div>

                            
                            <div class="col-sm-3">
                                <input type="text" class="form-control" placeholder="Nama SP" id="e_sp_name" name="e_sp_name" value="<?= $data->e_sp_name ?>" readonly>
                            </div>

                            <div class="col-sm-3">
                                <textarea class="form-control" placeholder="Keterangan SP" id="e_sp_note" name="e_sp_note" readonly><?= $data->e_sp_note ?></textarea>
                            </div>

                            <div class="col-sm-3">
                                <input type="text" class="form-control" placeholder="No Urut SP" id="n_sp_urut" name="n_sp_urut" value="<?= $data->n_sp_urut ?>" readonly>
                                <span class="text-danger" style="margin-top: 20px;"><b>*</b> SP ditampilkan Berdasarkan Nomor Urut Tertinggi</span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm-6">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url(); ?>assets/ckeditor/ckeditor_classic.js"></script>
<script>

    $(document).ready(function () {

        $('#f_order').on('change', function() {
        
            var textElement = document.getElementById('f_sp_order_text');

            if (this.checked) {
                textElement.textContent = 'Dapat Melakukan Order';
                textElement.classList.remove('text-danger');
                textElement.classList.add('text-primary');
                $('#f_sp_order').val('t');
            } else {
                textElement.textContent = 'Tidak Dapat Melakukan Order';
                textElement.classList.remove('text-primary');
                textElement.classList.add('text-danger');
                $('#f_sp_order').val('f');
            }
        });
    });

    $("#submit").click(function(event) {
        event.preventDefault();

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/update/'); ?>',
            data: $("form").serialize(),
            dataType: "json",
            success: function (data) {
                if (data.sukses == true) {
                    swal({
                        title: "Sukses!",
                        text: "Data Surat Peringatan Berhasil Diperbarui.",
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        $("input").attr("disabled", true);
                        $("#submit").attr("disabled", true);
                    });
                } else {
                    swal("Maaf :(", "Data Surat Peringatan Gagal Diperbarui :(", "error");
                }
            },
            error: function () {
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });
</script>