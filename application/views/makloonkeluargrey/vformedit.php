<style type="text/css">
    .font {
        font-size: 12px;
        /* background-color: #e1f1e4; */
    }

    #tabledatalistx td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }
</style>
<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-pencil mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <input type="hidden" name="id" id="id" value="<?= $id ?>">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Jenis Keluar</label>
                            <div class="col-sm-3">
                                <select name="i_bagian" id="i_bagian" required="" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian->result() as $key) {
                                            if ($key->i_bagian != $data->i_bagian) continue;
                                            $selected = $key->i_bagian == $data->i_bagian ? 'selected' : ''; ?>
                                            <option value="<?= trim($key->i_bagian); ?>" <?= $selected ?>><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="i_document" id="i_document" autocomplete="off" value="<?= $data->i_document ?>" class="form-control input-sm" maxlength="20" readonly>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_document" required="" id="d_document" value="<?= date('d-m-Y', strtotime($data->d_document))  ?>" class="form-control input-sm" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select name="id_kategori_jahit" id="id_kategori_jahit" required="" class="form-control select2">
                                    <?php if ($jenis) {
                                        foreach ($jenis->result() as $key) {
                                            if ($key->id != $data->id_kategori_jahit) continue;
                                            $selected = $key->id == $data->id_kategori_jahit ? 'selected' : ''; ?>
                                            <option value="<?= $key->id; ?>" <?= $selected ?>><?= $key->e_nama_kategori; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Tipe Makloon</label>
                            <label class="col-md-3">Partner/Supplier</label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-sm-3">
                                <select name="id_type_makloon" id="id_type_makloon" class="form-control disable select2" data-placeholder="Pilih Tipe Makloon">
                                    <?php if ($type) {
                                        foreach ($type->result() as $key) {
                                            if ($key->id != $data->id_type_makloon) continue;
                                            $selected = $key->id == $data->id_type_makloon ? 'selected' : ''; ?>
                                            <option value="<?= $key->id; ?>" <?= $selected ?>><?= $key->e_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="id_supplier" id="id_supplier" class="form-control disable input-sm select2" data-placeholder="Pilih Partner">
                                    <option value="<?= $data->id_supplier ?>" selected><?= $data->e_supplier_name ?></option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-2">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" class="btn btn-info btn-block btn-sm mr-2" id="addrow"> <i class="fa fa-plus fa-lg mr-2"></i>Item</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2 fa-lg"></i>Delete</button>
                                </div>
                                <div class="col-sm-2">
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
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <div class="col-sm-3">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 2%;">No</th>
                            <th class="text-center" style="width: auto;">Material Keluar</th>
                            <th class="text-center" style="width: 8%;">Satuan</th>
                            <th class="text-center" style="width: 8%;">Stock</th>
                            <th class="text-center" style="width: 8%;">Qty</th>
                            <th class="text-center" style="width: 8%;">Qty Roll</th>
                            <th class="text-center" style="width: auto;">Material Masuk</th>
                            <th class="text-center" style="width: 8%;">Satuan</th>
                            <th class="text-center" style="width: 8%;">Qty</th>
                            <th class="text-center" style="width: 8%;">Qty Roll</th>
                            <th class="text-center" style="width: 16%;">Keterangan</th>
                            <th colspan="2" class="text-center" style="width: 4%;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 0;
                        foreach (@$detail as $row) { ?>
                            <tr>
                                <td class="text-center">
                                    <spanx><?= $index + 1 ?></spanx>
                                </td>
                                <td>
                                    <select id="id_material_out_<?= $index ?>" data-type="material_out" class="select2 form-control input-sm" name="items[<?= $index ?>][id_material_out]">
                                        <option value="<?= $row->id_material_out ?>" selected><?= "[$row->i_material_out] $row->e_material_name_out" ?></option>
                                    </select>
                                </td>
                                <td>
                                    <input type="hidden" id="i_satuan_code_out_<?= $index ?>" name="items[<?= $index ?>][i_satuan_code_out]" value="<?= $row->i_satuan_code_out ?>">
                                    <input type="text" id="e_satuan_out_name_<?= $index ?>" class="form-control input-sm" name="items[<?= $index ?>][e_satuan_out_name]" value="<?= $row->e_satuan_name_out ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="n_stock_out<?= $index ?>" class="form-control input-sm text-right" name="items[<?= $index ?>][n_stock_out]" value="<?= formatRoundOrInt($row->n_saldo_akhir) ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="n_quantity_out_<?= $index ?>" class="form-control input-sm text-right" name="items[<?= $index ?>][n_quantity_out]" value="<?= formatRoundOrInt($row->n_quantity_out) ?>" onkeyup="angkahungkul(this);reformat(this);">
                                </td>
                                <td>
                                    <input type="text" id="n_quantity_out_roll_<?= $index ?>" class="form-control input-sm text-right" name="items[<?= $index ?>][n_quantity_out_roll]" value="<?= formatRoundOrInt($row->n_quantity_out_roll) ?>" onkeyup="angkahungkul(this);reformat(this);">
                                </td>
                                <td>
                                    <select id="id_material_in_<?= $index ?>" data-type="material_in" class="select2 form-control input-sm" name="items[<?= $index ?>][id_material_in]">
                                        <option value="<?= $row->id_material_in ?>" selected><?= "[$row->i_material_in] $row->e_material_name_in" ?></option>
                                    </select>
                                </td>
                                <td>
                                    <input type="hidden" id="i_satuan_code_in_<?= $index ?>" class="form-control input-sm" name="items[<?= $index ?>][i_satuan_code_in]" value="<?= $row->i_satuan_code_in ?>" readonly>
                                    <input type="text" id="e_satuan_in_name_<?= $index ?>" class="form-control input-sm" name="items[<?= $index ?>][e_satuan_in_name]" value="<?= $row->e_satuan_name_in ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="n_quantity_in_<?= $index ?>" class="form-control input-sm text-right" name="items[<?= $index ?>][n_quantity_in]" value="<?= formatRoundOrInt($row->n_quantity_in) ?>" onkeyup="angkahungkul(this);reformat(this);">
                                </td>
                                <td>
                                    <input type="text" id="n_quantity_in_roll_<?= $index ?>" class="form-control input-sm text-right" name="items[<?= $index ?>][n_quantity_in_roll]" value="<?= formatRoundOrInt($row->n_quantity_in_roll) ?>" onkeyup="angkahungkul(this);reformat(this);">
                                </td>
                                <td><input type="text" id="e_remark_<?= $index ?>" class="form-control input-sm" name="items[<?= $index ?>][e_remark]" value="<?= $row->e_remark ?>"></td>
                                <td class="text-center">
                                    <button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                        <?php $index++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/
    $(document).ready(function() {
        $('.select2').select2({
            width: "100%"
        });

        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);

        $('#tabledatax tbody select').each(function() {
            $(this).select2();
            // initSelect2Material($(this), () => {});
        });

        // validasi stock
        $('#tabledatax tbody input[name*="[n_quantity_out]"]').each(function() {
            $(this).on('keyup', function(event) {
                const elemStock = $(this).closest('tr').find('input[id*="n_stock_out"]');
                const nStock = parseFloat(formatulang(elemStock.val())) || 0;
                const nQuantity = parseFloat(formatulang($(this).val())) || 0;
                if (nQuantity > nStock) {
                    swal('Perhatian', 'Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + nStock, 'info');
                    $(this).val(nStock);
                    return false;
                }
            });
        });

        $("#submit").click(function(event) {
            var valid = $("#cekinputan").valid();
            if (valid) {
                ada = false;
                swal({
                    title: "Update Data Ini?",
                    text: "Anda Dapat Membatalkannya Nanti",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonColor: 'LightSeaGreen',
                    confirmButtonText: "Ya, Update!",
                    closeOnConfirm: false
                }, function() {
                    $.ajax({
                        type: "POST",
                        data: $("form").serialize(),
                        url: '<?= base_url($folder . '/cform/update/'); ?>',
                        dataType: "json",
                        success: function(data) {
                            if (data.sukses == true) {
                                $('#id').val(data.id);
                                swal("Sukses!", "No Dokumen : " + data.kode +
                                    ", Berhasil Disimpan :)", "success");
                                $("input").attr("disabled", true);
                                $("select").attr("disabled", true);
                                $("#submit").attr("disabled", true);
                                $("#addrow").attr("disabled", true);
                                $("#send").attr("disabled", false);
                            } else {
                                swal("Maaf :(", "No Dokumen : " + data.kode +
                                    ", Gagal Upadate :(", "error");
                            }
                        },
                        error: function() {
                            swal("Maaf", "Data Gagal Upadate :(", "error");
                        }
                    });
                });
                // }
            }
            return false;
        });

    });

    var INDEX = null;
    $("#addrow").on("click", function() {
        if (INDEX == null) {
            INDEX = $('#tabledatax tbody tr').length;;
        }

        iter = INDEX;

        var newRow = $('<tr>');
        var html = `<td class="text-center"><spanx id="snum${iter}">${iter +1}</td>
                    <td>
                        <select id="id_material_out_${iter}" data-type="material_out" class="form-control input-sm" name="items[${iter}][id_material_out]"></select>
                    </td>
                    <td>
                        <input type="hidden" id="i_satuan_code_out_${iter}" name="items[${iter}][i_satuan_code_out]">
                        <input type="text" id="e_satuan_out_name_${iter}" class="form-control input-sm" name="items[${iter}][e_satuan_out_name]" readonly>
                    </td>
                    <td>
                        <input type="text" id="n_stock_out${iter}" class="form-control input-sm text-right" name="items[${iter}][n_stock_out]" value="0" readonly>
                    </td>
                    <td><input type="text" id="n_quantity_out_${iter}" class="form-control input-sm text-right" name="items[${iter}][n_quantity_out]" onkeyup="angkahungkul(this);" required></td>
                    <td>
                        <select id="id_material_in_${iter}" data-type="material_in" class="form-control input-sm" name="items[${iter}][id_material_in]"></select>
                    </td>
                    <td>
                        <input type="hidden" id="i_satuan_code_in_${iter}" class="form-control input-sm" name="items[${iter}][i_satuan_code_in]" readonly>
                        <input type="text" id="e_satuan_in_name_${iter}" class="form-control input-sm" name="items[${iter}][e_satuan_in_name]" readonly>
                    </td>
                    <td><input type="text" id="n_quantity_in_${iter}" class="form-control input-sm text-right" name="items[${iter}][n_quantity_in]" onkeyup="angkahungkul(this);" required></td>
                    <td><input type="text" id="e_remark_${iter}" class="form-control input-sm" name="items[${iter}][e_remark]"></td>
                    <td class="text-center">
                        <button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                    </td>`;
        newRow.append(html);
        $('#tabledatax tbody').append(newRow);

        const selectMaterialIn = $(`#id_material_in_${iter}`);
        let params = {
            inOutType: 'in',
            idMaterialOut: `#id_material_out_${iter}`
        }
        initSelect2Material(selectMaterialIn, params, () => {});

        initSelect2Material($(`#id_material_out_${iter}`), false, function(data) {
            // console.log(data);
            // cek stok
            let params = {
                id_material: data?.id,
                d_document: $('#d_document').val(),
                i_bagian: $('#i_bagian').val(),
                id_type_makloon: $('#id_type_makloon').val()
            };

            $.ajax({
                type: "POST",
                data: params,
                url: '<?= base_url($folder . '/cform/get_stock/'); ?>',
                dataType: "json",
                success: function(response) {
                    console.log('response', response);
                    $(`#n_quantity_out_${iter}`).attr('readonly', false).val(0);
                    if (response.message == 'success') {
                        $(`#n_stock_out${iter}`).val(response?.data?.n_saldo_akhir);
                    }
                },
            });
            // default material in sama dengan material out
            // const materialIn = selectMaterialIn.val();
            // if (materialIn == '' || materialIn == null) {
            //     const text = data?.text;
            //     const id = data?.id;
            //     const newOption = new Option(text, id, false, false);
            //     selectMaterialIn.append(newOption);
            //     selectMaterialIn.val(id).trigger('change');
            // }

            // cek stok
            $(`#n_quantity_out_${iter}`).on('keyup', function() {
                const nStock = parseFloat($(`#n_stock_out${iter}`).val()) || 0;
                const nQuantity = parseFloat(formatulang($(this).val())) || 0;
                if (nQuantity > nStock) {
                    swal('Perhatian', 'Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + nStock, 'info');
                    $(`#n_quantity_out_${iter}`).val(nStock);
                    return false;
                }
            })
        });

        // cek stok
        $(`#n_quantity_out_${iter}`).on('keyup', function() {
            const nStock = parseFloat($(`#n_stock_out${iter}`).val()) || 0;
            const nQuantity = parseFloat(formatulang($(this).val())) || 0;
            if (nQuantity > nStock) {
                swal('Perhatian', 'Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + nStock, 'info');
                $(`#n_quantity_out_${iter}`).val(nStock);
                return false;
            }
        })

        INDEX++;

        restartNumber();
    });

    function initSelect2Material(elem, params, callback) {
        elem.select2({
            placeholder: 'Pilih Material',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_material_grey_garment'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(param) {
                    var query = {
                        q: param.term,
                    }

                    if (params?.inOutType) {
                        query.inOutType = params.inOutType;
                    }

                    if (params?.idMaterialOut) {
                        const idMaterialOut = $(params?.idMaterialOut).val();
                        query.idMaterialOut = idMaterialOut;
                    }

                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        });

        elem.on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const id = data.id;
            let currentUniqId;
            let isValid = true;

            /** concat current row to get uniq two select2 #format = out + in */
            const inOutType = elem.attr('data-type');
            if (inOutType == 'material_out') {
                const otherSelect = elem.closest('tr').find('select[data-type="material_in"]');
                otherSelectVal = otherSelect.val() || 0;
                currentUniqId = `${id}${otherSelectVal}`;
            } else {
                const otherSelect = elem.closest('tr').find('select[data-type="material_out"]');
                otherSelectVal = otherSelect.val() || 0;
                currentUniqId = `${otherSelectVal}${id}`;
            }

            $(`#tabledatax tbody tr`).each(function() {
                let selectOut = $(this).find('select[data-type="material_out"]').val() || 0;
                let selectIn = $(this).find('select[data-type="material_in"]').val() || 0;
                let selectId = `${selectOut}${selectIn}`;
                if (selectId == currentUniqId) {
                    isValid = false;
                }
            })

            if (!isValid) {
                alert('Material In & Material Out sudah ada!');
                return false;
            }

            // apply satuan
            // elem.closest('tr').find('input[id*="e_satuan_name"]').val(data?.userdata?.e_satuan_name ?? '');
            elem.parent().next().find('input[id*="i_satuan"]').val(data?.userdata?.i_satuan_code ?? '');
            elem.parent().next().find('input[id*="e_satuan"]').val(data?.userdata?.e_satuan_name ?? '');

            callback(data);
        });
        elem.on('select2:select', function(e) {
            elem.parent().next().next().find('input[id*="n_quantity"]').focus();
        })
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        restartNumber();
    });

    function restartNumber() {
        var obj = $('#tabledatax tbody tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });
</script>