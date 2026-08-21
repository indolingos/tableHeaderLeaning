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
                            <div class="col-md-3">
                                <label for="id_price_group">Kode Harga</label>
                                <input type="hidden" name="id_price_group" id="id_price_group" value="<?= $data->id_price_group ?>" class="form-control input-sm number-input" required readonly>
                                <input type="text" value="<?= $data->e_price_group ?>" class="form-control input-sm number-input" required readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="d_berlaku"><span class="text-danger">*</span> Tanggal Mulai Berlaku</label>
                                <input type="text" name="d_berlaku" id="d_berlaku" value="<?= ($data->d_berlaku ? date('d-m-Y', strtotime($data->d_berlaku)) : '') ?>" class="form-control input-sm" readonly required>
                            </div>
                            <div class="col-md-6">
                                <label for="id_product"><span class="text-danger">*</span> Produk</label>
                                <input type="hidden" name="id_product" id="id_product" value="<?= $data->id_product ?>" class="form-control input-sm number-input" required readonly>
                                <input type="text" value="<?= $data->e_product_basename ?>" class="form-control input-sm number-input" required readonly>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-3">
                                <label for="v_price"><span class="text-danger">*</span> Harga Utama</label>
                                <input type="text" name="v_price" id="v_price" value="<?= number_format($data->v_price, 0, '.', ',') ?>" class="form-control input-sm number-input" required>
                            </div>
                            <div class="col-md-3">
                                <label for="v_price_counter"><span class="text-danger">*</span> Harga Counter</label>
                                <input type="text" name="v_price_counter" id="v_price_counter" value="<?= number_format($data->v_price_counter, 0, '.', ',') ?>" class="form-control input-sm number-input" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        showCalendar2('.tgl', 0, 999, null, <?= date_closing($folder) ?>);

        setupFormattedNumberInput('.number-input');

        // $('#id_price_group').select2({
        //     width: "100%",
        //     ajax: {
        //         url: '<?= base_url($folder . '/cform/getPriceGroup/'); ?>',
        //         dataType: "json",
        //         delay: 250,
        //         data: function (params) {
        //             var query = {
        //                 q: params.term,
        //             };
        //             return query;
        //         },
        //         processResults: function (data) {
        //             return {
        //                 results: data,
        //             };
        //         },
        //         cache: false,
        //     },
        // });

        // $('#id_product').select2({
        //     width: "100%",
        //     ajax: {
        //         url: '<?= base_url($folder . '/cform/getProduct/'); ?>',
        //         dataType: "json",
        //         delay: 250,
        //         data: function (params) {
        //             var query = {
        //                 q: params.term,
        //             };
        //             return query;
        //         },
        //         processResults: function (data) {
        //             return {
        //                 results: data,
        //             };
        //         },
        //         cache: false,
        //     },
        // });
    });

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
        $("form [required]").each(function() {
            let val = $(this).val();

            if (!val || val.length === 0) {
                let label = $("label[for='" + this.id + "']").text().trim();
                swal("Oops!", "Lengkapi Data " + label, "warning");
                isValid = false;
                return false;
            }
        });
        if (!isValid) return;

        let v_price = $('#v_price').val();
        let v_price_counter = $('#v_price_counter').val();

        if (v_price == 0 || v_price_counter == 0) {
            swal("Oops!", "Harga Utama Dan Harga Counter Tidak Boleh 0", "warning");
            return false;
        }

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/simpan/'); ?>',
            data: $("form").serialize(),
            dataType: "json",
            success: function(data) {
                if (data.sukses == true) {
                    swal({
                        title: "Sukses!",
                        text: data.message,
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        show('<?= $folder; ?>/cform', '#main');
                    });
                } else {
                    swal("Maaf :(", data.message, "error");
                }
            },
            error: function() {
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });
</script>