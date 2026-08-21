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
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="i_spg">Kode SPG</label>
                                <input type="hidden" name="id" id="id" value="<?= $data->id ?>" class="form-control input-sm" placeholder="Kode SPG" required>
                                <input type="text" name="i_spg" id="i_spg" value="<?= $data->i_spg ?>" class="form-control input-sm" placeholder="Kode SPG" required>
                            </div>
                            <div class="col-md-6">
                                <label for="e_spg_name">Nama SPG</label>
                                <input type="text" name="e_spg_name" id="e_spg_name" value="<?= $data->e_spg_name ?>" class="form-control input-sm" placeholder="Nama SPG" required>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label for="id_Area">Area</label>
                                <select name="id_area" id="id_area" class="form-control input-sm" data-placeholder="Pilih Area" required>
                                    <option value="<?= $data->id_area ?>" selected><?= $data->e_area ?></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="e_telepon">No Telp</label>
                                <input type="text" name="e_telepon" id="e_telepon" value="<?= $data->e_telepon ?>" class="form-control input-sm" placeholder="0812XXXXXXXX" oninput="this.value = this.value.replace(/[^0-9\-]/g, '');">
                            </div>
                            <div class="col-md-4">
                                <label for="e_alamat">Alamat</label>
                                <textarea class="form-control input-sm" name="e_alamat" id="e_alamat" placeholder="Alamat SPG"><?= $data->e_alamat ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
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

<script>
    $(document).ready(function () {
        $('#id_area').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/getArea/'); ?>',
                dataType: "json",
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                    };
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        })
    });

    $("#submit").click(function(event) {
        event.preventDefault();

        let isValid = true;
        $("form [required]").each(function () {
            let val = $(this).val(); 

            if (!val || val.length === 0) {
                let label = $("label[for='" + this.id + "']").text().trim();
                swal("Oops!", "Lengkapi Data " + label, "warning");
                isValid = false;
                return false;
            }
        });
        if (!isValid) return;

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/update/'); ?>',
            data: $("form").serialize(),
            dataType: "json",
            success: function (data) {
                if (data.sukses == true) {
                    swal({
                        title: "Sukses!",
                        text: data.message,
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        show('<?= $folder;?>/cform','#main');
                    });
                } else {
                    swal("Maaf :(", data.message, "error");
                }
            },
            error: function () {
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });
</script>