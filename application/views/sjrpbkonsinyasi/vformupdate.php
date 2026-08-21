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

                    <input type="hidden" name="id" id="id" value="<?= $data->id ?>" class="form-control input-sm" readonly required>

                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="i_document"><span class="text-danger">*</span> Nomor Dokumen</label>
                                <input type="text" name="i_document" id="i_document" value="<?= $data->i_document ?>" class="form-control input-sm" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="d_document"><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" name="d_document" id="d_document" value="<?= ($data->d_document ? date('d-m-Y', strtotime($data->d_document)) : '') ?>" class="form-control input-sm tgl" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_customer">Customer</label>
                                <select name="id_customer" id="id_customer" class="form-control input-sm" data-placeholder="Pilih Toko Konsinyasi" required>
                                    <option value="<?= $data->id_customer ?>" selected><?= $data->e_customer_name ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label for="id_spg">SPG</label>
                                <select name="id_spg" id="id_spg" class="form-control input-sm" data-placeholder="Pilih SPG" required>
                                    <option value="<?= $data->id_spg ?>" selected><?= $data->e_spg_name ?></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="id_bagian">Gudang Tujuan</label>
                                <select name="id_bagian" id="id_bagian" class="form-control input-sm" data-placeholder="Pilih Gudang Bagian" required>
                                    <option value="<?= $data->id_bagian ?>" selected><?= $data->e_bagian_name ?></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="e_remark">Keterangan</label>
                                <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-4">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                                </div>
                                <div class="col-sm-4">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                                </div>
                                <div class="col-sm-4">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col-sm-6">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                                </div>
                                <div class="col-sm-6">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2 fa-lg"></i>Cancel</button>
                                </div>
                            <?php } ?>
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
                                        <?php $count = 0;
                                            foreach($detail->result() as $row) { $count++ ?>
                                                <tr>
                                                    <td class="text-center"><spanx id="snum<?= $count; ?>"><?= $count; ?></spanx></td>
                                                    <td>
                                                        <select data-urut="<?= $count; ?>" class="form-control select2 select-product"
                                                                name="id_product[]" 
                                                                id="id_product<?= $count; ?>" 
                                                                data-fouc
                                                                data-placeholder="Pilih Produk"
                                                                required>
                                                                <option value="<?= $row->id_product ?>" selected><?= $row->e_product_basename ?></option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input" data-row="<?= $count; ?>" name="n_retur[]" id="n_retur<?= $count; ?>" value="<?= $row->n_retur ?>" placeholder="Qty Order">
                                                    </td>
                                                    <td>
                                                        <select data-urut="<?= $count; ?>" class="form-control select2 select-alasan"
                                                                name="id_alasan_retur[]" 
                                                                id="id_alasan_retur<?= $count; ?>" 
                                                                data-fouc
                                                                data-placeholder="Pilih Alasan Retur"
                                                                required>
                                                                <option value="<?= $row->id_alasan_retur ?>" selected><?= $row->e_alasan_name ?></option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <textarea type="text" class="form-control input-sm" data-row="<?= $count; ?>" name="e_remark_item[]" id="e_remark_item<?= $count; ?>" placeholder="Keterangan"><?= $row->e_remark ?></textarea>
                                                    </td>
                                                    <td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                                </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <input type="hidden" name="jml" id="jml" value="<?= $count; ?>">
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
        // showCalendar2('.tgl', null, 999, null, <?= date_closing($folder) ?>);

        // let d_doc = "<?= ($data->d_document ? date('Y-m-d', strtotime($data->d_document)) : '') ?>";
        // let dateObj = new Date(d_doc);
        // let minDate = dateObj;
        // let maxDate = new Date(dateObj.getFullYear(), dateObj.getMonth() + 1, 0);
        // $('#d_document').datepicker('destroy').datepicker({
        //     format: 'dd-mm-yyyy',
        //     autoclose: true,
        //     startDate: minDate,
        //     endDate: maxDate
        // });

        setupFormattedNumberInput('.number-input');

        $('#send').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });
        $('#cancel').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });
        $('#hapus').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        for (let i = 1; i <= $("#jml").val(); i++) {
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
        }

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