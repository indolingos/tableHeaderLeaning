<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil mr-2"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" name="id" id="id" value="<?= $id ?>">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Surat Jalan Dari Supplier</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : $selected = ($row->i_bagian == $data->i_bagian) ? 'selected' : "'"; ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= $selected ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly autocomplete="off" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" value="<?= date('d-m-Y', strtotime($data->d_document)); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="i_document_supplier" name="i_document_supplier" class="form-control input-sm" placeholder="Surat Jalan Supplier" value="<?= $data->i_document_supplier ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3">Partner</label>
                        <label class="col-md-6">Nomor Referensi</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="id_supplier" id="id_supplier" class="form-control select2" required="">
                                <option value="<?= $data->id_supplier ?>" selected>
                                    <?= $data->e_supplier_name ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <select name="id_document_refs" id="id_document_refs" multiple="multiple" class="form-control select2">
                                <?php foreach (@$id_document_refs as $row) { ?>
                                    <option value="<?= $row['id'] ?>" selected><?= $row['i_document_ref'] . " | " . date('d-m-Y', strtotime($row['d_document_ref'])) ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <textarea type="text" name="e_remark" placeholder="Isi keterangan jika ada!!!" class="form-control input-sm" maxlength="250"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                            <div class="col-sm-3">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Update</button>
                            </div>
                        <?php } ?>
                        <?php if ($data->i_status == '1') { ?>
                            <div class="col-sm-3">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                        <?php } elseif ($data->i_status == '2') { ?>
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-6">
                                <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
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
                        <th class="text-center bg-dark" rowspan="2" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 8%;" rowspan="2">No. Dok Keluar</th>
                        <th class="text-center" style="width: 40%;" colspan="3">Material Keluar</th>
                        <th class="text-center" style="width: 40%;" colspan="6">Material Masuk</th>
                        <th class="text-center" style="width: 8%;" rowspan="2">Keterangan</th>
                    </tr>
                    <tr>
                        <th class="text-center" style="width: auto;">Nama</th>
                        <th class="text-center" style="width: 8%;">Satuan</th>
                        <th class="text-center" style="width: 8%;">Qty</th>
                        <th class="text-center" style="width: auto;">Nama</th>
                        <th class="text-center" style="width: 8%;">Satuan</th>
                        <th class="text-center" style="width: 8%;">Qty Sisa</th>
                        <th class="text-center" style="width: 8%;">Qty Sisa (Roll)</th>
                        <th class="text-center" style="width: 8%;">Qty Terima</th>
                        <th class="text-center" style="width: 8%;">Qty Terima (Roll)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    foreach (@$detail as $row) { ?>
                        <tr>
                            <td class="text-center">
                                <spanx><?= $i + 1 ?></spanx>
                            </td>
                            <td class="text-center">
                                <input type="hidden" id="id_document_ref_<?= $i ?>" name="items[<?= $i ?>][id_document_ref]" value="<?= $row->id_document_ref ?>">
                                <input type="hidden" id="id_material_in_<?= $i ?>" name="items[<?= $i ?>][id_material_in]" value="<?= $row->id_material_in ?>">
                                <input type="hidden" id="id_material_out_<?= $i ?>" name="items[<?= $i ?>][id_material_out]" value="<?= $row->id_material_out ?>">
                                <input type="hidden" id="i_satuan_code_in_<?= $i ?>" name="items[<?= $i ?>][i_satuan_code_in]" value="<?= $row->i_satuan_code_in ?>">
                                <input type="hidden" id="i_satuan_code_out_<?= $i ?>" name="items[<?= $i ?>][i_satuan_code_out]" value="<?= $row->i_satuan_code_out ?>">
                                <input type="hidden" id="i_material_in_<?= $i ?>" name="items[<?= $i ?>][i_material_in]" value="<?= $row->i_material_in ?>">
                                <input type="hidden" id="i_material_out_<?= $i ?>" name="items[<?= $i ?>][i_material_out]" value="<?= $row->i_material_out ?>">
                                <span><?= $row->i_document_ref ?></span>
                            </td>
                            <td><span><?= $row->i_material_out ?> - <?= $row->e_material_name_out ?></span></td>
                            <td><span><?= $row->e_satuan_name_out ?></span></td>
                            <td>
                                <input class="form-control input-sm text-right" id="n_quantity_out_<?= $i ?>" name="items[<?= $i ?>][n_quantity_out]" value="<?= $row->n_quantity_out ?>" readonly>
                            </td>
                            <td><span><?= $row->i_material_in ?> - <?= $row->e_material_name_in ?></span></td>
                            <td><span><?= $row->e_satuan_name_in ?></span></td>
                            <td>
                                <input class="form-control input-sm text-right" id="n_quantity_in_sisa_<?= $i ?>" name="items[<?= $i ?>][n_quantity_in_sisa]" value="<?= $row->n_quantity_in_sisa ?>" readonly>
                            </td>
                            <td>
                                <input class="form-control input-sm text-right inputqty" id="n_quantity_<?= $i ?>" name="items[<?= $i ?>][n_quantity]" value="<?= $row->n_quantity ?>" onkeyup="angkahungkul(this)" autocomplete="off">
                            </td>
                            <td>
                                <input class="form-control input-sm text-right inputqty-roll" id="n_quantity_roll_ref_<?= $i ?>" name="items[<?= $i ?>][n_quantity_roll_ref]" value="<?= $row->n_quantity_in_roll ?>" onkeyup="angkahungkul(this)" autocomplete="off" readonly>
                            </td>
                            <td>
                                <input class="form-control input-sm text-right inputqty-roll" id="n_quantity_roll_<?= $i ?>" name="items[<?= $i ?>][n_quantity_roll]" value="<?= $row->n_quantity_roll ?>" onkeyup="angkahungkul(this)" autocomplete="off">
                            </td>
                            <td>
                                <input class="form-control input-sm" id="e_remark_<?= $i ?>" name="items[<?= $i ?>][e_remark]" value="<?= $row->e_remark ?>">
                            </td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</form>

<script type="text/javascript">
    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    /** global varible */
    var INDEX = $('#tabledatax tbody tr').length ?? 0;

    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        number();

        // validasi quantity
        $('#tabledatax tbody .inputqty').each(function() {
            $(this).on('keyup', function(e) {
                let sisa = $(this).closest('tr').find('input[id*="n_quantity_in_sisa_"]').val();
                sisa = parseFloat(sisa);
                if (sisa < 0 || isNaN(sisa)) {
                    sisa = 0;
                }

                let n = $(this).val();
                n = parseFloat(n);

                if (n > sisa) {
                    $(this).val(sisa);
                    swal("Maaf", "Quantity terima tidak bisa melebihi sisa", "warning");
                    return false;
                }
            })
        })

        // validasi quantity roll
        $('#tabledatax tbody input[name*="[n_quantity_roll]"]').each(function() {
            $(this).on('keyup', function(e) {
                let sisa = $(this).closest('tr').find('input[name*="[n_quantity_roll_ref]"]').val();
                sisa = parseFloat(sisa);
                if (sisa < 0 || isNaN(sisa)) {
                    sisa = 0;
                }

                let n = $(this).val();
                n = parseFloat(n);

                if (n > sisa) {
                    $(this).val(sisa);
                    swal("Maaf", "Quantity terima tidak bisa melebihi sisa (Roll)", "warning");
                    return false;
                }
            })
        })

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#i_bagian, #d_document').change(function(event) {
        // number();
    });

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

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    $(document).ready(function() {
        $('#id_supplier').select2({
            placeholder: 'Pilih Partner',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/partner/'); ?>',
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
        }).change(function(event) {
            $("#id_document_refs").attr("disabled", false);
            $("#tabledatax tbody tr:gt(0)").remove();
            $("#jml").val(0);
            $("#id_document_refs").val("");
            $("#id_document_refs").html("");
        });;

        $('#id_document_refs').select2({
            placeholder: 'Cari No Referensi',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/refeksternal'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_supplier: $('#id_supplier').val(),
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
        });
        $("#id_document_refs").on('select2:selecting', function(e) {
            // console.log(e.params.args.data);
            const id = e.params.args.data.id;

            /** get detail referensi */
            $.ajax({
                type: "post",
                data: {
                    'id': id
                },
                url: '<?= base_url($folder . '/cform/getdetailrefeks'); ?>',
                dataType: "json",
                success: function(data) {
                    // console.log(data);
                    applyReferensi(data);
                },
                error: function() {
                    swal('Data kosong :)');
                }
            });
        });


    });


    $("#id_document_refs").on('select2:unselect', function(e) {
        // console.log(e.params.data);

        /* delete from table detail */
        const id = e.params.data.id;
        $('#tabledatax tbody').find(`input[id*="id_document_ref_"][value="${id}"]`).closest('tr').remove();

    })

    function ceksaldo(i) {
        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#sisa' + i).val())) {
            swal('Quantity Masuk tidak boleh lebih dari Quantity Sisa!!!');
            $('#nquantity' + i).val($('#sisa' + i).val());
        }
        if (parseFloat($('#nquantity' + i).val()) == '0' || parseFloat($('#nquantity' + i).val()) == null) {
            swal('Quantity Masuk tidak boleh 0 atau Kosong!!!');
            $('#nquantity' + i).val($('#sisa' + i).val());
        }
    }

    function konfirm() {
        let valid = true;

        let rows = $("#tabledatax tbody tr");
        if (rows.length <= 0) {
            swal('Belum menambahkan item');
            return false;
        }

        rows.each(function() {
            $(this).find("td .inputqty").each(function() {
                if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                    swal('Quantity Tidak Boleh Kosong Atau 0!');
                    valid = false;
                }
            });
        });

        if (!valid) {
            return false;
        }
    }

    function restartNumber() {
        let number = 1;
        $('#tabledatax tbody spanx').each(function() {
            $(this).html(number);
            number++;
        })
    }

    function applyReferensi(data) {
        if (!data || data?.detail.count == 0) {
            return;
        }

        data?.detail.map((obj) => {
            let i = INDEX;
            /* add into table detail */
            let html = `<tr>
                            <td class="text-center"><spanx></spanx></td>
                            <td class="text-center">
                                <input type="hidden" id="id_document_ref_${i}" name="items[${i}][id_document_ref]" value="${obj.id_document}">
                                <input type="hidden" id="id_material_in_${i}" name="items[${i}][id_material_in]" value="${obj.id_material_in}">
                                <input type="hidden" id="id_material_out_${i}" name="items[${i}][id_material_out]" value="${obj.id_material_out}">
                                <input type="hidden" id="i_satuan_code_in_${i}" name="items[${i}][i_satuan_code_in]" value="${obj.i_satuan_code_in}">
                                <input type="hidden" id="i_satuan_code_out_${i}" name="items[${i}][i_satuan_code_out]" value="${obj.i_satuan_code_out}">
                                <input type="hidden" id="i_material_in_${i}" name="items[${i}][i_material_in]" value="${obj.i_material_in}">
                                <input type="hidden" id="i_material_out_${i}" name="items[${i}][i_material_out]" value="${obj.i_material_out}">
                                <span>${obj.i_document}</span>
                            </td>
                            <td><span>${obj.i_material_out} - ${obj.e_material_name_out}</span></td>
                            <td><span>${obj.e_satuan_name_out}</span></td>
                            <td>
                                <input class="form-control input-sm text-right" id="n_quantity_out_${i}" name="items[${i}][n_quantity_out]" value="${obj.n_quantity_out}" readonly>
                            </td>
                            <td><span>${obj.i_material_in} - ${obj.e_material_name_in}</span></td>
                            <td><span>${obj.e_satuan_name_in}</span></td>
                            <td>
                                <input class="form-control input-sm text-right" id="n_quantity_in_sisa_${i}" name="items[${i}][n_quantity_in_sisa]" value="${obj.n_quantity_in_sisa}" readonly>
                            </td>
                            <td>
                                <input class="form-control input-sm text-right inputqty" id="n_quantity_${i}" name="items[${i}][n_quantity]" value="${obj.n_quantity_in_sisa}" onkeyup="angkahungkul(this)" autocomplete="off">
                            </td>
                            <td>
                                <input class="form-control input-sm" id="e_remark_${i}" name="items[${i}][e_remark]" value="">
                            </td>
                        </tr>`;

            $('#tabledatax tbody').append(html);

            // validasi quantity
            $('#n_quantity_' + i).on('keyup', function(e) {
                let sisa = $(this).closest('tr').find('input[id*="n_quantity_in_sisa_"]').val();
                sisa = parseFloat(sisa);
                if (sisa < 0 || isNaN(sisa)) {
                    sisa = 0;
                }

                let n = $(this).val();
                n = parseFloat(n);

                if (n > sisa) {
                    $(this).val(sisa);
                    swal("Maaf", "Quantity terima tidak bisa melebihi sisa", "warning");
                    return false;
                }
            })

            INDEX++;
        });

        restartNumber();
    }
</script>