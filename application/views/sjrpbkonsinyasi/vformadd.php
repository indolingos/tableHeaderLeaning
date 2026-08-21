<style>
    .cursors {
        cursor: pointer;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>
                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="d_document"><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" name="d_document" id="d_document" value="<?= date('d-m-Y') ?>" class="form-control input-sm tgl" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_customer">Customer</label>
                                <select name="id_customer" id="id_customer" class="form-control input-sm" data-placeholder="Pilih Toko Konsinyasi" required></select>
                            </div>
                            <div class="col-md-4">
                                <label for="id_spg">SPG</label>
                                <select name="id_spg" id="id_spg" class="form-control input-sm" data-placeholder="Pilih SPG" required></select>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label for="id_bagian">Gudang Tujuan</label>
                                <select name="id_bagian" id="id_bagian" class="form-control input-sm" data-placeholder="Pilih Gudang Bagian" required></select>
                            </div>
                            <div class="col-md-8">
                                <label for="e_remark">Keterangan</label>
                                <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan"></textarea>
                            </div>
                        </div>
                    </div>

                    <span><i class="ti-file"></i> <b> DAFTAR ITEM</span>
                    <hr style="margin-top: 2px; background-color: black;">

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <table id="tableItem<?= $i_menu ?>" class="table color-table inverse-table table-bordered table-striped" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="40%">Produk</th>
                                            <th width="10%">Qty Retur</th>
                                            <th width="15%">Alasan Retur</th>
                                            <th width="25%">Keterangan</th>
                                            <th width="5%" class="text-center"><i class="fa fa-plus-circle cursors" id="addrow"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                                <input type="hidden" name="jml" id="jml" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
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
        // showCalendar2('.tgl', 0, 0, null, <?= date_closing($folder) ?>);

        $('#id_bagian').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_bagian/'); ?>',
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
        });

        $('#id_customer').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_customer/'); ?>',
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
        });

        $('#id_spg').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_spg/'); ?>',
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
        });

        var i = $("#jml").val();
        $("#addrow").on("click", function() {
            i++;
            $("#jml").val(i);

            var no = $("#tableItem<?= $i_menu ?> tbody tr").length;
            no++;
            
            var newRow = $("<tr>");
            var cols = "";

            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
            cols += `<td>
                        <select data-urut="${i}" class="form-control select2 select-product"
                                name="id_product[]" 
                                id="id_product${i}" 
                                data-fouc
                                data-placeholder="Pilih Produk"
                                required>
                        </select>
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input" data-row="${i}" name="n_retur[]" id="n_retur${i}" placeholder="Qty Order">
                    </td>`;
            cols += `<td>
                        <select data-urut="${i}" class="form-control select2 select-alasan"
                                name="id_alasan_retur[]" 
                                id="id_alasan_retur${i}" 
                                data-fouc
                                data-placeholder="Pilih Alasan Retur"
                                required>
                        </select>
                    </td>`;
            cols += `<td>
                        <textarea type="text" class="form-control input-sm" data-row="${i}" name="e_remark_item[]" id="e_remark_item${i}" placeholder="Keterangan"></textarea>
                    </td>`;
            cols += `<td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

            newRow.append(cols);
            $("#tableItem<?= $i_menu ?>").append(newRow);

            setupFormattedNumberInput('.number-input');

            $("#id_product" + i).select2({
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_product/'); ?>',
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
                }
            });

            $("#id_alasan_retur" + i).select2({
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_alasan_retur/'); ?>',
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
                }
            });
        });

        $("#tableItem<?= $i_menu ?>").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();

            var obj = $("#tableItem<?= $i_menu ?> tr:visible").find("spanx");
            $.each(obj, function(key, value) {
                id = value.id;
                $("#" + id).html(key + 1);
            });
        });
    });

    /** VALIDASI PRODUK DAN ALASAN RETUR */
    $('#tableItem<?= $i_menu ?>').on('change', '.select-alasan, .select-product', function() {
        console.log('aw');
        const $row = $(this).closest('tr');
        const id_product = $row.find('select[name="id_product[]"]').val();
        const id_alasan = $row.find('select[name="id_alasan_retur[]"]').val();

        if (!id_product || !id_alasan) return;

        let isDuplicate = false;

        $('#tableItem<?= $i_menu ?> tbody tr').not($row).each(function() {
            const otherProduct = $(this).find('select[name="id_product[]"]').val();
            const otherAlasan = $(this).find('select[name="id_alasan_retur[]"]').val();

            if (otherProduct === id_product && otherAlasan === id_alasan) {
                isDuplicate = true;
                return false; // break
            }
        });

        console.log(isDuplicate);
        if (isDuplicate) {
            swal({
                title: "Maaf :(",
                text: "Produk dengan alasan retur yang sama sudah dipilih di baris lain.",
                type: "error",
                html: true
            });
            $row.find('select[name="id_alasan_retur[]"]').val(null).trigger('change');
        }
    });

    /** SIMPAN DATA */
    $("#submit").click(function(event) {
        event.preventDefault();

        let RowItem = $('#tableItem<?= $i_menu ?> tbody tr').length;
        if (RowItem == 0) {
            swal("Oops!", "Tambahkan Minimal 1 Item Produk", "warning");
            return false;
        }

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

        let invalidQty = false;
        $('input[name="n_retur[]"]').each(function() {
            let v = parseFloat($(this).val().replace(/,/g, '')) || 0;
            if (v <= 0) {
                invalidQty = true;
                return false;
            }
        });

        if (invalidQty) {
            swal("Oops!", "Kuantitas Retur Tidak Boleh 0.", "warning");
            return;
        }

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/simpan/'); ?>',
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