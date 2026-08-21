<style>
    .dropify-wrapper {
        height: 118px !important;
    }

    .table>tbody>tr>td,
    .table>tbody>tr>th,
    .table>tfoot>tr>td,
    .table>tfoot>tr>th,
    .table>thead>tr>td,
    .table>thead>tr>th {
        padding: 3px 3px !important;
        vertical-align: middle !important;
        white-space: nowrap !important;
    }

    .fa-question-circle:hover {
        cursor: pointer;
    }
</style>

<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?>
                <!-- <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                        <?= $title_list; ?></a> -->
            </div>
            <div class="panel-body">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Periode Forecast Produksi</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id">
                                <input type="text" name="i_document" required="" id="i_document" readonly="" autocomplete="off" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" value="">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" id="id_forecast" name="id_forecast" required="" value="<?= $header->id; ?>">
                            <?php
                            $periode = $header->periode;
                            $year = substr($periode, 0, 4);
                            $month = substr($periode, 4, 2);
                            $month = getBulan()[$month] ?? $month;
                            ?>
                            <input type="text" class="form-control input-sm" readonly value="<?= "$month $year"; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-12">
                            <textarea id="e_remark" name="e_remark" class="form-control input-sm" placeholder="Isi keterangan jika ada!"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-lg mr-2 fa-save"></i>Simpan</button>
                        </div>
                        <div class="col-sm-4">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/indexx/','#main')"> <i class="fa fa-lg mr-2 fa-arrow-circle-left"></i>Kembali</button>
                        </div>
                        <div class="col-sm-4">
                            <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o fa-lg mr-2"></i>Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php /*
        <div class="col-lg-4">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class=""></i><?= "Input With Excel"; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i> <?= $title_list; ?></a>
                </div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-6">Upload File (Optional)</label>
                            <label class="col-md-6 text-right notekode">Formatnya .xls</label>
                            <div class="col-sm-12">
                                <input type="file" id="input-file-now" name="userfile" class="dropify" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <button type="button" id="upload" class="btn btn-success btn-block btn-sm"><i class="fa fa-upload mr-1 mr-2"></i>Upload</button>
                            </div>
                            <div class="col-md-6">
                                <a id="href" onclick="return export_data();"><button type="button" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download mr-2"></i>Download Template</button> </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        */ ?>
</div>

<!-- Item Product -->
<div class="white-box" id="detail">
    <div class="col-sm-6">
        <h3 class="box-title m-b-0">Detail Item Produk</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tbl_product" class="table color-table tableFixHead success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th class="text-center">Kode</th>
                        <th class="text-center">Nama Barang</th>
                        <th class="text-center">Quantity
                            <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Jumlah Forecast Produksi"></i>
                        </th>
                        <th class="text-center">Supplier Makloon</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0;
                    $counter = 1; ?>
                    <?php foreach ($item_product as $row) { ?>
                        <tr>
                            <td class="text-center">
                                <?= $counter ?>
                                <input type="hidden" name="item[product][<?= $index ?>][id_product_base]" value="<?= $row->id_product_base ?>" readonly />
                                <input type="hidden" name="item[product][<?= $index ?>][n_quantity]" value="<?= $row->n_quantity ?>" readonly />
                            </td>
                            <td><?= $row->i_product_base ?></td>
                            <td><?= "$row->e_product_basename - $row->e_color_name" ?></td>
                            <td><?= $row->n_quantity ?></td>
                            <td>
                                <select name="item[product][<?= $index ?>][id_supplier_makloon]" class="form-control select-product"></select>
                            </td>
                            <td style="width: 100px;">
                                <input type="text" name="item[product][<?= $index ?>][v_price]" class="form-control input-sm" readonly />
                            </td>
                            <td style="width: 150px;">
                                <input type="text" name="item[product][<?= $index ?>][e_remark]" class="form-control input-sm" placeholder="Keterangan">
                            </td>
                        </tr>
                    <?php $index++;
                        $counter++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Item Material -->
<div class="white-box" id="detail">
    <div class="col-sm-6">
        <h3 class="box-title m-b-0">Detail Item Material</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tbl_product" class="table color-table tableFixHead success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th class="text-center">Kode</th>
                        <th class="text-center">Nama Material</th>
                        <th class="text-center">Quantity
                            <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Jumlah Forecast / Gelar * Set"></i>
                        </th>
                        <th class="text-center">Supplier Makloon</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $group = []; ?>
                    <?php $index = 0;
                    $counter = 1; ?>
                    <?php foreach ($item_material as $row) { ?>
                        <?php if (!in_array($row->id_product_wip, $group)) { ?>
                            <tr style="background: #00BFFF;">
                                <td colspan="7">
                                    <span style="margin-left:5px"><?= "$row->i_product_wip - $row->e_product_wipname - $row->e_color_name"  ?></span>
                                </td>
                            </tr>
                        <?php array_push($group, $row->id_product_wip);
                            $counter = 1;
                        } ?>
                        <tr>
                            <td class="text-center">
                                <?= $counter ?>
                                <input type="hidden" name="item[material][<?= $index ?>][id_product_base]" value="<?= $row->id_product_base ?>" readonly />
                                <input type="hidden" name="item[material][<?= $index ?>][id_material]" value="<?= $row->id_material ?>" readonly />
                                <input type="hidden" name="item[material][<?= $index ?>][n_quantity]" value="<?= $row->n_quantity ?>" readonly />
                                <input type="hidden" name="item[material][<?= $index ?>][v_gelar]" value="<?= $row->v_gelar ?>" readonly />
                                <input type="hidden" name="item[material][<?= $index ?>][v_set]" value="<?= $row->v_set ?>" readonly />
                                <!-- @params qty_result = n_quantity / v_gelar * v_set -->
                                <input type="hidden" name="item[material][<?= $index ?>][qty_result]" value="<?= $row->qty_result ?>" readonly />
                            </td>
                            <td><?= $row->i_material ?></td>
                            <td><?= $row->e_material_name ?></td>
                            <td><?= $row->qty_result ?></td>
                            <td>
                                <select name="item[material][<?= $index ?>][id_supplier_makloon]" class="form-control select-material"></select>
                            </td>
                            <td style="width: 100px;"><input type="text" name="item[material][<?= $index ?>][v_price]" class="form-control input-sm" readonly /></td>
                            <td style="width: 150px;"><input type="text" name="item[material][<?= $index ?>][e_remark]" class="form-control input-sm" placeholder="Keterangan"></td>
                        </tr>
                    <?php $index++;
                        $counter++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Item Panel -->
<div class="white-box" id="detail">
    <div class="col-sm-6">
        <h3 class="box-title m-b-0">Detail Item Panel</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tbl_product" class="table color-table tableFixHead success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th class="text-center">Kode</th>
                        <th class="text-center">Nama Bagian</th>
                        <th class="text-center">Quantity
                            <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Jumlah Forecast / Qty Penyusun"></i>
                        </th>
                        <th class="text-center">Supplier Makloon</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $group = []; ?>
                    <?php $index = 0;
                    $counter = 1; ?>
                    <?php foreach ($item_panel as $row) { ?>
                        <?php if (!in_array($row->id_product_wip, $group)) { ?>
                            <tr style="background: #00BFFF;">
                                <td colspan="7">
                                    <span style="margin-left:5px"><?= "$row->i_product_wip - $row->e_product_wipname - $row->e_color_name"  ?></span>
                                </td>
                            </tr>
                        <?php array_push($group, $row->id_product_wip);
                            $counter = 1;
                        } ?>
                        <tr>
                            <td class="text-center">
                                <?= $counter ?>
                                <input type="hidden" name="item[panel][<?= $index ?>][id_product_base]" value="<?= $row->id_product_base ?>" readonly />
                                <input type="hidden" name="item[panel][<?= $index ?>][id_panel_item]" value="<?= $row->id_panel_item ?>" readonly />
                                <input type="hidden" name="item[panel][<?= $index ?>][n_quantity]" value="<?= $row->n_quantity ?>" readonly />
                                <input type="hidden" name="item[panel][<?= $index ?>][n_qty_penyusun]" value="<?= $row->n_qty_penyusun ?>" readonly />
                                <!-- @params qty_result = n_quantity * n_qty_penyusun -->
                                <input type="hidden" name="item[panel][<?= $index ?>][qty_result]" value="<?= $row->qty_result ?>" readonly />
                            </td>
                            <td><?= $row->i_panel ?></td>
                            <td><?= $row->bagian ?></td>
                            <td><?= $row->qty_result ?></td>
                            <td>
                                <select name="item[panel][<?= $index ?>][id_supplier_makloon]" class="form-control select-panel"></select>
                            </td>
                            <td style="width: 100px;"><input type="text" name="item[panel][<?= $index ?>][v_price]" class="form-control input-sm" readonly /></td>
                            <td style="width: 150px;"><input type="text" name="item[panel][<?= $index ?>][e_remark]" class="form-control input-sm" placeholder="Keterangan"></td>
                        </tr>
                    <?php $index++;
                        $counter++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {

        function number() {
            $.ajax({
                type: "post",
                data: {
                    'tgl': $('#d_document').val(),
                    'i_bagian': $('#i_bagian').val(),
                },
                url: '<?= base_url($folder . '/cform/number'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#i_document').val(data);
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }

        $('.select2').select2();
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        number();
        popover();

        $('#i_bagian, #d_document').change(function(event) {
            number();
        });

        $('select.select-product').select2({
            placeholder: 'Pilih Supplier Makloon',
            width: "100%",
            allowClear: false,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_supplier_makloon'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function() {
            const value = $(this).val();
            const idProductBase = $(this).closest('tr').find('input[name*="id_product_base"]').val();
            const quantity = $(this).closest('tr').find('input[name*="n_quantity"]').val();
            const ePrice = $(this).closest('tr').find('input[name*="v_price"]');

            let myPromise = new Promise(function(myResolve, myReject) {
                $.ajax({
                    url: '<?= base_url($folder . '/cform/get_product_price'); ?>',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        "id_supplier_makloon": value,
                        "id_product_base": idProductBase
                    },
                    success: function(result) {
                        myResolve(result, 'test');
                    },
                    error: function(error) {
                        myReject(error);
                    }
                });
            });

            myPromise.then(
                function(result) {
                    console.log(result);
                    let price = 0;
                    if (result.message == 'success') {
                        const data = result.data;
                        price = parseFloat(data.v_price);

                        if (isNaN(price)) {
                            price = 0;
                        }
                    }

                    if (price >= 0 && quantity >= 1) {
                        price = parseFloat(price) * parseFloat(quantity);
                    }

                    ePrice.val(price.toLocaleString("en", {
                        maximumFractionDigits: 2
                    }));
                },
                function(error) {
                    console.log(error)
                }
            );
        });

        $('select.select-material').select2({
            placeholder: 'Pilih Supplier Makloon',
            width: "100%",
            allowClear: false,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_supplier_makloon'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function() {
            const value = $(this).val();
            const idMaterial = $(this).closest('tr').find('input[name*="id_material"]').val();
            const quantity = $(this).closest('tr').find('input[name*="n_quantity"]').val();
            const ePrice = $(this).closest('tr').find('input[name*="v_price"]');

            let myPromise = new Promise(function(myResolve, myReject) {
                $.ajax({
                    url: '<?= base_url($folder . '/cform/get_material_price'); ?>',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        "id_supplier_makloon": value,
                        "id_material": idMaterial
                    },
                    success: function(result) {
                        myResolve(result, 'test');
                    },
                    error: function(error) {
                        myReject(error);
                    }
                });
            });

            myPromise.then(
                function(result) {
                    console.log(result);
                    let price = 0;
                    if (result.message == 'success') {
                        const data = result.data;
                        price = parseFloat(data.v_price);

                        if (isNaN(price)) {
                            price = 0;
                        }
                    }

                    if (price >= 0 && quantity >= 1) {
                        price = parseFloat(price) * parseFloat(quantity);
                    }

                    ePrice.val(price.toLocaleString("en", {
                        maximumFractionDigits: 2
                    }));
                },
                function(error) {
                    console.log(error)
                }
            );
        });

        $('select.select-panel').select2({
            placeholder: 'Pilih Supplier Makloon',
            width: "100%",
            allowClear: false,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_supplier_makloon'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function() {
            const value = $(this).val();
            const idPanel = $(this).closest('tr').find('input[name*="id_panel"]').val();
            const quantity = $(this).closest('tr').find('input[name*="n_quantity"]').val();
            const ePrice = $(this).closest('tr').find('input[name*="v_price"]');

            let myPromise = new Promise(function(myResolve, myReject) {
                $.ajax({
                    url: '<?= base_url($folder . '/cform/get_panel_price'); ?>',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        "id_supplier_makloon": value,
                        "id_panel_item": idPanel
                    },
                    success: function(result) {
                        myResolve(result, 'test');
                    },
                    error: function(error) {
                        myReject(error);
                    }
                });
            });

            myPromise.then(
                function(result) {
                    console.log(result);
                    let price = 0;
                    if (result.message == 'success') {
                        const data = result.data;
                        price = parseFloat(data.v_price);

                        if (isNaN(price)) {
                            price = 0;
                        }
                    }

                    if (price >= 0 && quantity >= 1) {
                        price = parseFloat(price) * parseFloat(quantity);
                    }

                    ePrice.val(price.toLocaleString("en", {
                        maximumFractionDigits: 2
                    }));
                },
                function(error) {
                    console.log(error)
                }
            );
        });

        /*----------  VALIDASI UPDATE DATA  ----------*/
        $("#submit").click(function(event) {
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
                    url: '<?= base_url($folder . '/cform/simpan/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data.sukses == true) {
                            swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Disimpan :)", "success");
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            $("#addrow").attr("disabled", true);
                            $("#send").attr("hidden", false);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "No Dokumen : " + data.kode +
                                ", Sudah Ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode +
                                ", Gagal Disimpan :(", "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Disimpan :(", "error");
                    }
                });
            });

            return false;
        });


    });
</script>