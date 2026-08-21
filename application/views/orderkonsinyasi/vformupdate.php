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
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>

                    <input type="hidden" name="id" id="id" value="<?= $data->id ?>" class="form-control input-sm" readonly required>

                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="d_document"><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" name="d_document" id="d_document" value="<?= ($data->d_document ? date('d-m-Y', strtotime($data->d_document)) : '') ?>" class="form-control input-sm" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_customer">Toko Konsinyasi</label>
                                <select name="id_customer" id="id_customer" class="form-control input-sm" data-placeholder="Pilih Toko Konsinyasi" required>
                                    <option value="<?= $data->id_customer ?>" selected><?= $data->i_customer . ' - ' . $data->e_customer_name ?></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="id_spg">SPG</label>
                                <select name="id_spg" id="id_spg" class="form-control input-sm" data-placeholder="Pilih SPG" required>
                                    <option value="<?= $data->id_spg ?>" selected><?= $data->i_spg . ' - ' . $data->e_spg_name ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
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
                                            <th width="35%">Produk</th>
                                            <th width="15%">Qty Order</th>
                                            <th width="15%">Stok</th>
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
                                                    <select data-urut="<?= $count; ?>" class="form-control select2"
                                                            name="id_product[]" 
                                                            id="id_product<?= $count; ?>" 
                                                            data-fouc
                                                            data-placeholder="Pilih Produk"
                                                            required>
                                                            <option value="<?= $row->id_product ?>"><?= $row->e_product_basename ?></option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control input-sm number-input" data-row="<?= $count; ?>" name="n_order[]" id="n_order<?= $count; ?>" value="<?= number_format($row->n_order, 0, '.', ',') ?>" placeholder="Qty Order">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control input-sm number-input" data-row="<?= $count; ?>" name="n_stok[]" id="n_stok<?= $count; ?>" value="<?= number_format($row->n_stok, 0, '.', ',') ?>" placeholder="Stok">
                                                </td>
                                                <td>
                                                    <textarea type="text" class="form-control input-sm" data-row="<?= $count; ?>" name="e_remark_item[]" id="e_remark_item<?= $count; ?>" placeholder="Keterangan"><?= $row->e_remark_item ?></textarea>
                                                </td>
                                                <td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <input type="hidden" name="jml" id="jml" value="<?= $count; ?>">
                                </table>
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
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendar2MaxDate('.tgl',0,null,maxDateTransaksi,true);
        },500);

        $(`#id_bagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendar2MaxDate('.tgl',0,null,maxDateTransaksi,false);
        });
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
        }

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
                        <select data-urut="${i}" class="form-control select2"
                                name="id_product[]" 
                                id="id_product${i}" 
                                data-fouc
                                data-placeholder="Pilih Produk"
                                required>
                        </select>
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input" data-row="${i}" name="n_order[]" id="n_order${i}" placeholder="Qty Order">
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input" data-row="${i}" name="n_stok[]" id="n_stok${i}" placeholder="Stok">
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
        });

        // Cek duplikasi produk setiap kali select2 memilih data
        $('#tableItem<?= $i_menu ?>').on('select2:select', 'select[name="id_product[]"]', function (e) {
            let selectedValue = $(this).val();
            let duplicate = false;

            $('select[name="id_product[]"]').not(this).each(function () {
                if ($(this).val() === selectedValue) {
                    duplicate = true;
                }
            });

            if (duplicate) {
                swal("Oops!", "Produk Sudah Dipilih Dibaris Lain.", "warning");
                $(this).val(null).trigger('change');
            }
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

        let itemCount = $("#tableItem<?= $i_menu ?> tbody tr").length;
        if (itemCount === 0) {
            swal("Oops!", "Item Produk Tidak Ditemukan, Tambahkan Produk Untuk Menyimpan Data.", "warning");
            return;
        }

        let invalidOrder = false;
        $('input[name="n_order[]"]').each(function() {
            let v = parseFloat($(this).val().replace(/,/g, '')) || 0;
            if (v <= 0) {
                invalidOrder = true;
                return false;
            }
        });

        if (invalidOrder) {
            swal("Oops!", "Kuantitas Order Tidak Boleh 0.", "warning");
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