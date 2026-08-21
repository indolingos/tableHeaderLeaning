<style type="text/css">
    .font {
        font-size: 12px;
        /* background-color: #e1f1e4; */
    }

    #tabledetail td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }

    #tabledetail tr:hover {
        font-weight: unset !important;
    }
</style>

<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-plus mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-4">Bagian Pembuat</label>
                            <label class="col-md-4">Nomor Dokumen</label>
                            <label class="col-md-4">Tanggal Dokumen</label>

                            <div class="col-sm-4">
                                <input type="text" class="form-control input-sm" value="<?= $data->e_bagian_name ?>" readonly>
                                <input type="hidden" id="ibagian" class="form-control input-sm" value="<?= $data->i_bagian ?>">
                            </div>

                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="text" name="idocument" class="form-control input-sm" value="<?= $data->i_document ?>" readonly>
                                </div>
                                <input type="hidden" id="id" name="id" value="<?= $data->id ?>">
                            </div>

                            <div class="col-sm-4">
                                <input type="text" name="ddocument" required id="ddocument" class="form-control input-sm date" value="<?= formatdmY($data->d_document); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4">Material</label>
                            <label class="col-md-2">Stok Material</label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-sm-4">
                                <select name="id_material" id="id_material" class="form-control select2" required>
                                    <option value="<?= $data->id_material ?>" selected><?= $data->material ?></option>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="stokmaterial" class="form-control input-sm" value="<?= $data->n_stock ?>" readonly required>
                            </div>
                            <div class="col-sm-6">
                                <textarea type="text" id="eremark" name="eremark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-3">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm" onclick="return simpan();"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2 fa-lg"></i>Delete</button>
                                </div>
                                <div class="col-sm-3">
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
        <div class="form-group row">
            <div class="col-sm-2">
                <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
            </div>
            <div class="col-sm-2 text-right"><span class="text-right mr-1"></span></div>
            <div class="col-sm-2 ml-auto">
                <button type="button" class="btn btn-info btn-block btn-sm mr-2" id="addrowlist"> <i class="fa fa-plus fa-lg mr-2"></i>Item</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="tabledetail" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 30%;">Material</th>
                        <th class="text-center" style="width: 35%;">Product</th>
                        <th class="text-center" style="width: 7%;">Qty <br>Material</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                        <th colspan="2" class="text-center" style="width: 5%;">Act</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                    $i = 0;
                    if ($datadetail->num_rows() > 0) {
                        foreach ($datadetail->result() as $key) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanlistx class="row-number"><b></b></spanlistx>
                                </td>
                                <td>
                                    <select name="id_material_item[]" id="id_material_item<?= $i ?>" data-row="<?= $i ?>" class="form-control input-sm" required>
                                        <option value="<?= $key->id_material; ?>" selected><?= $key->material; ?></option>
                                    </select>
                                </td>
                                <td>
                                    <select id="id_product_set<?= $i ?>" data-row="<?= $i ?>" class="form-control input-sm" required>
                                        <option value="<?= $key->id_product_base; ?>" selected><?= $key->product; ?></option>
                                    </select>
                                    <input type="hidden" name="id_product_item[]" id="id_product_item<?= $i ?>" data-row="<?= $i ?>" value="<?= $key->id_product_base; ?>" class="form-control input-sm" readonly>
                                </td>
                                <td>
                                    <input type="number" name="qty_item[]" id="qty_item<?= $i ?>" data-row="<?= $i ?>" class="form-control input-sm" value="<?= $key->n_qty; ?>" required>
                                </td>
                                <td>
                                    <textarea name="e_remark_item[]" id="e_remark_item<?= $i ?>" data-row="<?= $i ?>" class="form-control input-sm"> <?= $key->e_remark; ?> </textarea>
                                </td>
                                <td class="text-center">
                                    <button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/

    $(document).ready(function() {
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 999, <?= date_closing($folder) ?>);

        /*Tidak boleh kurang dari hari ini*/
        showCalendar('.tgl', $(`#ddocument`).val(), 999);

        /*----------  UPDATE STATUS DOKUMEN ----------*/
        $('#send').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        $("#idtype, #idpartner, #dfrom, #dto").change(function(event) {
            clear_table();
        });

        /** SELECT2 */
        $('#id_material').select2({
            placeholder: 'Cari Material',
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_material/'); ?>',
                dataType: 'json',
                type: "POST",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        material_header: null
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }).on('select2:select', function(e) {
            $('#tabledetail tbody').empty();

            $.ajax({
                type: "post",
                data: {
                    'id_material': e.params.data.id,
                    'ibagian': $('#ibagian').val(),
                },
                url: '<?= base_url($folder . '/cform/cekStockMaterial'); ?>',
                dataType: "json",
                success: function(response) {
                    $('#stokmaterial').val(response);
                },
                error: function() {
                    swal('Error :(');
                }
            });
        });

        $("#tabledetail tbody tr").each(function(index) {

            let row = index + 1;

            checkidProductBaseMaterial(row);

            validasiNumberDanStock(row);

            select2MaterialItem(row);

            select2ProductItem(row);

            $("#tabledetail tbody").on("click", ".ibtnDel", function() {
                $(this).closest("tr").remove();
                updateRowNumbers();
            });
        });

        updateRowNumbers();

        /** ADD ROW ITEM */
        var row = $('#jml').val();
        $("#addrowlist").on("click", function() {

            // CEK APAKAH MATERIAL HEADER SUDAH DI ISI
            if (!$('#id_material').val()) {
                swal('Pilih Material Diatas Terlebih Dahulu!!');
                return;
            }

            row++;
            $("#jml").val(row);

            var newRow = $('<tr>');
            var cols = "";

            cols += `<td class="text-center">
                        <spanlistx class="row-number"><b></b></spanlistx>
                    </td>`;
            cols += `<td>
                        <select name="id_material_item[]" id="id_material_item${row}" data-row="${row}" class="form-control input-sm" required></select>
                    </td>`;
            cols += `<td>
                        <select id="id_product_set${row}" data-row="${row}" class="form-control input-sm" required></select>
                        <input type="hidden" name="id_product_item[]" id="id_product_item${row}" data-row="${row}" class="form-control input-sm" readonly>
                    </td>`;
            cols += `<td>
                        <input type="text" name="qty_item[]" id="qty_item${row}" data-row="${row}" class="form-control input-sm" value="0" required>
                    </td>`;
            cols += `<td>
                    <textarea type="text" name="e_remark_item[]" id="e_remark_item${row}" data-row="${row}" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"></textarea>
                    </td>`;
            cols += `<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

            newRow.append(cols);
            $("#tabledetail tbody").append(newRow);
            updateRowNumbers();

            // HANYA DAPAT INPUT NUMBER
            validasiNumberDanStock(row);

            select2MaterialItem(row);

            select2ProductItem(row);

            $("#tabledetail tbody").on("click", ".ibtnDel", function() {
                $(this).closest("tr").remove();
                updateRowNumbers();
            });
        });

        function updateRowNumbers() {
            $("#tabledetail tbody tr").each(function(index) {
                $(this).find(".row-number").html(`<b>${index + 1}</b>`);
            });
        }

        function checkidProductBaseMaterial(row) {
            $.ajax({
                type: "post",
                data: {
                    'id_material_item': $('#id_material_item' + row).val()
                },
                url: '<?= base_url($folder . '/cform/getProductByMaterial'); ?>',
                dataType: "json",
                success: function(res) {
                    console.log(res);

                    if (res !== null) {
                        // KOSONGKAN FORM SELECT2 PRODUCT
                        $('#id_product_set' + row).val(null).trigger('change');

                        // SET OPTION KEDALAM SELECT2 PRODUCT
                        let newOption = new Option(res.e_product_basename, res.id, true, true);
                        $('#id_product_set' + row).append(newOption).trigger('change');

                        // DISABLED SELECT2 PRODUCT
                        $('#id_product_set' + row).prop('disabled', true);

                        // SET KE ID PRODUCT YANG AKAN DIKIRIMKAN KE CONTROLLER
                        $('#id_product_item' + row).val(res.id)
                    } else {
                        $('#id_product_set' + row).prop('disabled', false);
                    }
                },
                error: function() {
                    swal('Error :(');
                }
            });
        }

        function select2MaterialItem(row) {
            $('#id_material_item' + row).select2({
                placeholder: 'Cari Material',
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_material/'); ?>',
                    dataType: 'json',
                    type: "POST",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            material_header: $('#id_material').val()
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            }).on('select2:select', function(e) {
                let id_material_item = e.params.data.id;
                let currentRow = $(this).data("row");

                $.ajax({
                    type: "post",
                    data: {
                        'id_material_item': id_material_item
                    },
                    url: '<?= base_url($folder . '/cform/getProductByMaterial'); ?>',
                    dataType: "json",
                    success: function(res) {
                        console.log(res);

                        if (res !== null) {
                            // KOSONGKAN FORM SELECT2 PRODUCT
                            $('#id_product_set' + currentRow).val(null).trigger('change');

                            // SET OPTION KEDALAM SELECT2 PRODUCT
                            let newOption = new Option(res.e_product_basename, res.id, true, true);
                            $('#id_product_set' + currentRow).append(newOption).trigger('change');

                            // DISABLED SELECT2 PRODUCT
                            $('#id_product_set' + currentRow).prop('disabled', true);

                            // SET KE ID PRODUCT YANG AKAN DIKIRIMKAN KE CONTROLLER
                            $('#id_product_item' + currentRow).val(res.id)
                        } else {
                            $('#id_product_set' + currentRow).prop('disabled', false);
                            $('#id_product_set' + currentRow).val(null).trigger('change');
                        }
                    },
                    error: function() {
                        swal('Error :(');
                    }
                });
            });
        }

        function select2ProductItem(row) {
            console.log(row);
            $('#id_product_set' + row).select2({
                placeholder: 'Cari Product',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_product/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            id_material_item: $('#id_material_item' + row).val()
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            }).on('select2:select', function(e) {
                let id_product_item = e.params.data.id;
                let currentRow = $(this).data("row");

                let duplicate = false;
                $("input[name='id_product_item[]']").not(this).each(function() {
                    if ($(this).val() == id_product_item) {
                        duplicate = true;
                    }
                });

                if (duplicate) {
                    swal('Product sudah dipilih di baris lain!');
                    $(this).val(null).trigger('change');
                    $('#id_product_item' + currentRow).val('');
                } else {
                    $('#id_product_item' + currentRow).val(id_product_item);
                }
            });
        }

        function validasiNumberDanStock(row) {
            $("#qty_item" + row).on("input", function() {
                this.value = this.value.replace(/[^0-9]/g, "");

                let qty = parseInt(this.value, 10) || 0;
                let stok = parseInt($('#stokmaterial').val(), 10) || 0;

                if (qty > stok) {
                    swal('Kuantitas Tidak Boleh Melebihi Stok Material');
                    $(this).val(0);
                }
            });
        }
    });

    /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
    $("#submit").click(function(event) {
        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;
            swal({
                title: "Simpan Data Ini?",
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Simpan!",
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
                                ", Berhasil Diperbarui :)", "success");
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            $("#addrowlist").attr("disabled", true);
                            $("#send").attr("disabled", false);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode +
                                ", Gagal Diperbarui :(", "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Diperbarui :(", "error");
                    }
                });
            });
        }
        return false;
    });
</script>