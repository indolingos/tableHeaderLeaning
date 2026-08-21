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

                    <input type="hidden" name="id" id="id" value="<?= $data->id ?>" class="form-control input-sm" readonly>

                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="i_price"><span class="text-danger">*</span> Kode Harga Konsinyasi</label>
                                <input type="text" name="i_price" id="i_price" value="<?= $data->i_price ?>" class="form-control input-sm"  placeholder="Contoh: HK001 - MAX 30 Karakter" maxlength="30" oninput="this.value = this.value.replace(/[^A-Za-z0-9]/g, '').toUpperCase();" required>
                            </div>
                            <div class="col-md-6">
                                <label for="e_price_name"><span class="text-danger">*</span> Nama Harga Konsinyasi</label>
                                <input type="text" name="e_price_name" id="e_price_name" value="<?= $data->e_price_name ?>" class="form-control input-sm" placeholder="Nama Harga MAX 100 Karakter" maxlength="100" required>
                            </div>
                            <div class="col-md-3">
                                <label for="n_margin"><span class="text-danger">*</span> Margin</label>
                                <input type="text" name="n_margin" id="n_margin" value="<?= $data->n_margin ?>" class="form-control input-sm"  placeholder="Contoh: 7.5" oninput="this.value = this.value.replace(/[^0-9\-]/g, '');" onblur="formatDuaDesimal(this)" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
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
    function formatDuaDesimal(inputElement) {
        let value = inputElement.value;
        if (value === '' || value === '.') {
            inputElement.value = '0.00';
            return;
        }
        let num = parseFloat(value);
        if (isNaN(num)) {
            num = 0;
        }
        inputElement.value = num.toFixed(2);
    }

    $("#submit").click(function(event) {
        event.preventDefault();

        let isValid = true;
        $("form [required]").each(function () {
            if ($(this).val().trim() === "") {
                let namaKolom = $("label[for='" + $(this).attr("id") + "']").text().trim();
                swal("Oops!", "Lengkapi Data " + namaKolom, "warning");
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