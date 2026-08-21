<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tgl Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <div class="col-sm-3">
                            <?php $e_bagian_name = ''; ?>
                            <select name="id_bagian_pembuat" id="id_bagian_pembuat" class="form-control select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <?php $is_selected = ($row->id == $data->id_bagian_pembuat) ? 'selected' : ''; ?>
                                        <?php if ($is_selected == 'selected') {
                                            $e_bagian_name = $row->e_bagian_name . ' (' . $row->i_bagian . ')';
                                        } ?>
                                        <option value="<?= $row->id; ?>" <?= $is_selected ?>>
                                            <?= $row->e_bagian_name . ' (' . $row->i_bagian . ')'; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <!-- <input type="text" class="form-control input-sm" value="<?= $e_bagian_name ?>" readonly> -->
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" maxlength="30" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input id="d_document" name="d_document" class="form-control input-sm date date-document" value="<?= date("d-m-Y", strtotime($data->d_document)) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select class="form-control select2" id="id_supplier" name="id_supplier" data-placeholder="Pilih Supplier">
                                <option value="<?= $data->id_supplier ?>" selected><?= $data->i_supplier . ' - ' . $data->e_supplier_name ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Dokumen OM</label>
                        <label class="col-md-3">Tgl Dokumen OM</label>
                        <label class="col-md-3">Nomor SJ</label>
                        <label class="col-md-3">Tgl SJ</label>
                        <div class="col-sm-3">
                            <input type="text" id="i_referensi_om" name="i_referensi_om" class="form-control input-sm" required="" value="<?= $data->i_referensi_om; ?>" readonly>
                            <input type="hidden" id="id_document_om" name="id_document_om" value="<?= $data->id_document_om; ?>">
                            <input type="hidden" id="e_table_name" name="e_table_name" value="<?= $data->e_table_name; ?>">
                            <input type="hidden" id="id" name="id" required value="<?= $data->id; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_referensi_om" name="d_referensi_om" class="form-control input-sm date" required="" value="<?= date("d-m-Y", strtotime($data->d_referensi_om)) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="i_referensi_sj" name="i_referensi_sj" class="form-control input-sm" required="" value="<?= $data->i_referensi_sj; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_referensi_om" name="d_referensi_om" class="form-control input-sm date" required="" value="<?= date("d-m-Y", strtotime($data->d_referensi_om)) ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Tipe Makloon</label>
                        <label class="col-md-3">Gudang Realisai</label>
                        <label class="col-sm-6">Keterangan</label>
                        <?php /*
                        <div class="col-sm-3">
                            <input type="text" id="e_type_makloon_name" name="e_type_makloon_name" class="form-control input-sm" required="" value="<?= $data->e_type_makloon_name ?>" readonly>
                            <input type="hidden" id="id_type_makloon" name="id_type_makloon" class="form-control input-sm" required="" value="<?= $data->id_type_makloon; ?>">
                        </div>
                        */ ?>
                        <div class="col-sm-3">
                            <input type="hidden" name="id_type_makloon_om" id="id_type_makloon_om" value="<?= $data->id_type_makloon_om ?>">
                            <select class="form-control select2" id="id_type_makloon_base" name="id_type_makloon_base" data-placeholder="Pilih Makloon">
                                <option value="<?= $data->id_type_makloon ?>" selected><?= $data->i_type_makloon . ' - ' . $data->e_type_makloon_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select class="form-control select2" id="id_bagian_realisasi" name="id_bagian_realisasi" data-placeholder="Pilih Gudang Realisasi" required>
                                <option value="<?= @$data->id_bagian_realisasi ?>" selected><?= @$data->i_bagian_realisasi . ' - ' . @$data->e_bagian_name_realisasi ?></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm" name="e_remark" placeholder="Isi keterangan jika ada!" rows="4"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return validasi();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th style="width: 10%;">Kode</th>
                        <th style="width: 25%;">Uraian Jasa</th>
                        <th style="width: 8%;">Satuan</th>
                        <th class="text-right" style="width: 4%;">Stock</th>
                        <th class="text-right" style="width: 8%;">Qty Order</th>
                        <th class="text-right" style="width: 8%;">Qty Sisa Order</th>
                        <th class="text-right" style="width: 8%;">Qty Kirim</th>
                        <th style="width:16%;">Keterangan</th>
                        <th class="text-center" style="width:16%;">Harga Jasa</th>
                        <th class="text-center" style="width: 1%">
                            <label class="custom-control custom-checkbox" style="margin-left: auto; margin-right:auto;">
                                <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                                <span class="custom-control-indicator"></span>
                                <span class="custom-control-description"></span>
                            </label>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    if ($detail) {
                        foreach ($detail as $row) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td>
                                    <input readonly="" type="hidden" name="item[<?= $i ?>][id_product]" id="id_product<?= $i; ?>" class="form-control input-sm" value="<?= $row->id_product; ?>">
                                    <input readonly="" type="hidden" name="item[<?= $i ?>][e_table_name]" id="e_table_name<?= $i; ?>" class="form-control input-sm" value="<?= $row->e_table_name; ?>">
                                    <input readonly="" type="text" name="item[<?= $i ?>][i_product_jasa]" id="i_product_jasa<?= $i; ?>" class="form-control input-sm" value="<?= $row->i_product_jasa; ?>">
                                </td>
                                <td>
                                    <input readonly="" type="text" name="item[<?= $i ?>][e_product_jasa_name]" id="e_product_jasa_name<?= $i; ?>" class="form-control input-sm" value="<?= htmlentities($row->e_product_jasa_name); ?>">
                                </td>
                                <td>
                                    <input type="hidden" id="id_satuan<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="item[<?= $i ?>][id_satuan]" value="<?= $row->id_satuan; ?>" readonly>
                                    <input type="text" id="e_satuan_name<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="item[<?= $i ?>][e_satuan_name]" value="<?= $row->e_satuan_name; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="n_quantity_stock<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity_stock]" value="<?= @$row->n_quantity_stock ?? 0 ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="n_quantity_order<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity_order]" value="<?= $row->n_quantity_order; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="n_quantity_order_sisa<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity_order_sisa]" value="<?= $row->n_quantity_sisa; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="n_quantity<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $row->n_quantity; ?>" onkeyup="angkahungkul(this); ceksisa(<?= $i; ?>);">
                                </td>
                                <td>
                                    <input type="text" id="e_remark<?= $i; ?>" class="form-control input-sm" name="item[<?= $i ?>][e_remark]" value="<?= $row->e_remark ?>">
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status = ($row->e_status_harga == 'Tersedia') ? 'success' : 'danger';
                                    $icon = ($row->e_status_harga == 'Tersedia') ? '<i class="fa fa-check-circle"></i>' : '<i class="fa fa-close-circle"></i>';
                                    ?>
                                    <span class="label label-<?= $status ?>" id="e_status_harga_jasa<?php echo $i; ?>"><?= $icon ?> <?= $row->e_status_harga; ?></span>
                                </td>
                                <td>
                                    <label class="custom-control custom-checkbox" style="margin-left: auto; margin-right:auto;">
                                        <input type="checkbox" id="cb<?= $i ?>" name="item[<?= $i ?>][cb]" class="custom-control-input">
                                        <span class="custom-control-indicator"></span>
                                        <span class="custom-control-description"></span>
                                    </label>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<?php
$return_date_closing = date_closing($folder);
$return_date_closing = json_decode($return_date_closing);
$return_date_closing->min_date = date('d-m-Y', strtotime($data->d_referensi_om));
?>
<script>
    function updateStockItem(el) {
        let idProduct = $(el).closest('tr').find('input[id*="id_product"]').val();
        let tableName = $(el).closest('tr').find('input[id*="e_table_name"]').val();

        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/get_stock_jasa'); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    'd_document': $('#d_document').val(),
                    'id_bagian_realisasi': $('#id_bagian_realisasi').val(),
                    'id_product': idProduct,
                    'e_table_name': tableName,
                    'id_type_makloon': $('#id_type_makloon_om').val(),
                },
                success: function(result) {
                    myResolve(result);
                },
                error: function(error) {
                    myReject(error);
                }
            });
        });

        myPromise.then(
            function(response) {
                /** set default CB is disabled */
                $(el).closest('tr').find('input[name^="item"][name$="[cb]"]')
                    .prop('disabled', 'disabled');

                if (response.status == 'true') {
                    const stock = parseFloat(response?.data?.n_saldo_akhir ?? 0);
                    $(el).val(stock);

                    /** update default quantity kirim */
                    let qtyKirim = $(el).closest('tr').find('input[name^="item"][name$="[n_quantity]"]').val();
                    console.log(parseFloat(qtyKirim) > parseFloat(stock));
                    if (parseFloat(qtyKirim) > parseFloat(stock)) {
                        /* update style baris */
                        // $(el).closest('tr').css({'background-color':'#FB9678'});                        
                    } else {
                        // $(el).closest('tr').css({'background-color':'unset'});
                        $(el).closest('tr').find('input[name^="item"][name$="[cb]"]').prop('disabled', false);
                    }
                }
            },
            function(error) {
                console.log(error)
            }
        );
    }

    function ceksisa(i) {

        // tidak bisa melebihi stock
        if (parseFloat($('#n_quantity' + i).val()) > parseFloat($('#n_quantity_stock' + i).val())) {
            swal('Jml tidak boleh lebih dari stock tersedia = ' + $('#n_quantity_stock' + i).val());
            $('#n_quantity' + i).val($('#n_quantity_stock' + i).val());
            return false;
        } else {
            $('#cb' + i).prop('disabled', false);
        }

        // tidak bisa melebihi OM
        if (parseFloat($('#n_quantity' + i).val()) > parseFloat($('#n_quantity_order_sisa' + i).val())) {
            swal('Jml tidak boleh lebih dari sisa om = ' + $('#n_quantity_order_sisa' + i).val());
            $('#n_quantity' + i).val($('#n_quantity_order_sisa' + i).val());
            return false;
        } else {
            $('#cb' + i).prop('disabled', false);
        }
        // console.log(parseFloat($('#n_quantity' + i).val()));

        if (parseFloat($('#n_quantity' + i).val()) == 0) {
            $('#cb' + i).prop('disabled', true);
        }
    }

    function updateStock() {
        // console.log('updateStock');
        /** clear current value */
        $('#tabledatax input[name^="item"][name$="[n_quantity_stock]"]').each(function() {
            const t = $(this);
            t.val(0);
            updateStockItem(t);
        })
    };

    $(document).ready(function() {
        // $('#ibtb').mask('SSS-0000-000000S');
        $('.select2').select2({
            width: '100%',
            minimumResultsForSearch: -1
        });
        fixedtable($('.table'));
        <?php /* Calendar('.date.date-document', 0, null, <?= date_closing($folder) ?>); */ ?>
        Calendar('.date-document', 0, null, <?= json_encode($return_date_closing) ?>);

        setTimeout(() => {
            $('#checkAll').trigger('click');
        }, 250)

        $('#id_bagian_realisasi').select2({
            placeholder: 'Pilih Gudang Realisasi',
            width: '100%',
            allowClear: false,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_bagian_realisasi'); ?>',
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
                        results: data,
                    };
                },
                cache: false
            }
        }).on('change', updateStock);

        $('#id_bagian_realisasi').trigger('change');

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });


    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#submit').click(function(event) {
        for (var i = 1; i <= $('#jml').val(); i++) {
            ceksisa(i);
        }
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    function validasi() {
        // supplier
        let isValid = true;
        if ($('#id_supplier').val() == '') {
            isValid = false;
            swal("Maaf", 'Supplier harus diisi!', 'warning');
            return false;
        }

        // tipe makloon
        if ($('#id_type_makloon_base').val() == '') {
            isValid = false;
            swal("Maaf", 'Jenis Makloon belum dipilih!', 'warning');
            return false;
        }

        // gudang realisasi
        if ($('#id_bagian_realisasi').val() == '') {
            isValid = false;
            swal("Maaf", 'Gudang Realisasi belum dipilih!', 'warning');
            return false;
        }

        // item
        let countChecked = 0;
        $('input[name^="item"][name$="[cb]"]:checkbox:enabled').each(function() {
            if ($(this).is(':checked')) {
                countChecked += 1;
            }
        });

        if (countChecked <= 0) {
            isValid = false;
            swal("Maaf", 'Item belum dipilih!', 'warning');
            return false;
        }

        let isQtyValid = true;
        // quantity
        $('input[name^="item"][name$="[cb]"]:checked').each(function() {
            let inputQty = $(this).closest('tr')
                .children()
                .find('input[name^="item"][name$="[n_quantity]"]')
                .val();
            if (parseFloat(inputQty) <= 0) {
                isQtyValid = false;
            }
        });

        if (!isQtyValid) {
            swal("Maaf", 'Quantity ada yang kosong!', 'warning');
            return false;
        }

        return isValid;
    }

    function updateStatusHarga() {
        let jml = $('#jml').val();
        for (let i = 1; i <= jml; i++) {
            let idProduct = $('#id_product' + i).val();
            let tableName = $('#e_table_name' + i).val();
            $.ajax({
                url: '<?php echo base_url($folder . '/cform/get_status'); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    'd_document': $('#d_document').val(),
                    'id_supplier': $('#id_supplier').val(),
                    'id_product': idProduct,
                    'e_table_name': tableName,
                    'id_type_makloon': $('#id_type_makloon_base').val(),
                },
                success: function(result) {
                    console.log(result['status'], result['data'], i);
                    var badge = $('#e_status_harga_jasa' + i);
                    if (result['status'] == true) {
                        badge.removeClass('label-danger label-inverse').addClass('label-success').html('<i class="fa fa-check-circle"></i> ' + result['data']);
                    } else {
                        badge.removeClass('label-success label-inverse').addClass('label-danger').html('<i class="fa fa-times-circle"></i> ' + result['data']);
                    }
                },
                error: function(error) {
                    console.log(error);
                    $('#e_status_harga_jasa' + i).removeClass('label-success label-danger').addClass('label-inverse').html('<i class="fas fa-exclamation-circle"></i> Error');
                }
            });

        }
    }
</script>