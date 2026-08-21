<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-6">Menu</label>
                        <label class="col-sm-6">Keterangan</label>

                        <div class="col-sm-6">
                            <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                            <input type="hidden" name="imenu" id="imenu" value="<?= $data->i_menu; ?>">
                            <input type="text" class="form-control" value="<?= $data->i_menu . ' - ' . $data->e_menu; ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="eremark" id="eremark" class="form-control" value="<?= $data->e_remark; ?>" maxlength="255">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm mr-2"><i class="fa fa-save mr-2"></i>Update</button>
                            <button type="button" id="addrow" class="btn btn-rounded btn-info btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Tolerance Item</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table font-11 success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th class="text-center" style="width: 5%;">Priority</th>
                        <th class="text-center" style="width: 20%;">Ref Type</th>
                        <th class="text-center" style="width: 30%;">ID Ref</th>
                        <th class="text-center" style="width: 20%;">Tol Type</th>
                        <th class="text-center" style="width: 15%;">Tolerance</th>
                        <th class="text-center" style="width: 5%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($detail) {
                        $i = 0;
                        foreach ($detail as $item) {
                            $i++;
                    ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td><input type="number" id="npriority<?= $i; ?>" name="items[<?= $i ?>][npriority]" class="form-control input-sm n-urut" value="<?= $item->n_priority; ?>" required></td>
                                <td>
                                    <select data-urut="<?= $i; ?>" id="ereferencetype<?= $i; ?>" name="items[<?= $i ?>][ereferencetype]" class="form-control input-sm select2-ref" required>
                                        <option value="<?= $item->e_reference_type; ?>" selected><?= $item->reference_type_name; ?></option>
                                    </select>
                                    <input type="hidden" name="items[<?= $i ?>][etablename]" value="<?= $item->e_table_name; ?>" id="etablename<?= $i; ?>">
                                    <input type="hidden" name="items[<?= $i ?>][ffillreference]" value="<?= $item->f_fill_reference; ?>" id="ffillreference<?= $i; ?>">
                                </td>
                                <td>
                                    <select data-urut="<?= $i; ?>" id="idreference<?= $i; ?>" name="items[<?= $i ?>][idreference]" <?= ($item->f_fill_reference == 't') ? 'required' : 'hidden' ?> class="form-control input-sm select2-id-ref">
                                        <option value="<?= $item->id_reference; ?>" selected><?= $item->reference_name; ?></option>
                                    </select>
                                </td>
                                <td>
                                    <select id="etolerancetype<?= $i; ?>" name="items[<?= $i ?>][etolerancetype]" class="form-control input-sm" required>
                                        <option value="PERSEN" <?= ($item->e_tolerance_type == 'PERSEN') ? 'selected' : ''; ?>>PERSEN</option>
                                        <option value="QTY" <?= ($item->e_tolerance_type == 'QTY') ? 'selected' : ''; ?>>QTY</option>
                                    </select>
                                </td>
                                <td><input type="number" id="ntolerance<?= $i; ?>" name="items[<?= $i ?>][ntolerance]" class="form-control input-sm" value="<?= $item->n_tolerance; ?>" required></td>
                                <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<input type="hidden" name="jml" id="jml" value="<?= isset($i) ? $i : 0; ?>">
</form>

<script>
    $(document).ready(function() {
        for (var a = 1; a <= $('#jml').val(); a++) {
            if ($('#ffillreference' + a).val() == 't') {
                $('#idreference' + a).attr('hidden', false);
                $('#idreference' + a).attr('required', 'required');
                $('#idreference' + a).select2({
                    placeholder: 'Pilih Reference',
                    width: "100%",
                    type: "POST",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/reference'); ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                                e_table_name: $(this).closest('tr').find('input[id*="etablename"]').val()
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
                })
            } else {
                if ($('#idreference' + a).hasClass('select2-hidden-accessible')) {
                    $("#idreference" + a).select2('destroy');
                }
                $('#idreference' + a).attr('hidden', true);
                $('#idreference' + a).removeAttr('required');
            }

            $('#ereferencetype' + a).select2({
                placeholder: 'Pilih Reference Type',
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/referencetype'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term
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
            }).on('select2:selecting', function(e) {
                let urut = $(this).data('urut');
                let data = JSON.parse(e.params.args.data.data);
                if (data.f_fill_reference == 't') {
                    $('#idreference' + urut).attr('hidden', false);
                    $('#idreference' + urut).attr('required', 'required');
                    $('#etablename' + urut).val(data.e_table_name);
                    $('#ffillreference' + urut).val(data.f_fill_reference);

                    $('#idreference' + urut).select2({
                        placeholder: 'Pilih Reference',
                        width: "100%",
                        type: "POST",
                        ajax: {
                            url: '<?= base_url($folder . '/cform/reference'); ?>',
                            dataType: 'json',
                            delay: 250,
                            data: function(params) {
                                var query = {
                                    q: params.term,
                                    e_table_name: $(this).closest('tr').find('input[id*="etablename"]').val()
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
                    })
                } else {
                    if ($('#idreference' + urut).hasClass('select2-hidden-accessible')) {
                        $("#idreference" + urut).select2('destroy');
                    }
                    $('#idreference' + urut).attr('hidden', true);
                    $('#idreference' + urut).removeAttr('required');
                    $('#etablename' + urut).val(data.e_table_name);
                    $('#ffillreference' + urut).val(data.f_fill_reference);
                }
            }).change(function() {
                let urut = $(this).data('urut');
                let ada = false;
                for (var i = 1; i < $('#jml').val(); i++) {
                    if (($('#ereferencetype' + urut).val() == $('#ereferencetype' + i).val()) && (i != urut)) {
                        swal("kode reference sudah ada !!!!!");
                        ada = true;
                        break;
                    } else {
                        ada = false;
                    }
                }
                if (ada) {
                    $('#ereferencetype' + urut).val('');
                    $('#ereferencetype' + urut).focus();
                    $('#ereferencetype' + urut).html('');
                    $(`#idreference${urut}`).val('');
                    $(`#idreference${urut}`).html('');
                    if ($('#idreference' + urut).hasClass('select2-hidden-accessible')) {
                        $("#idreference" + urut).select2('destroy');
                    }
                    $('#idreference' + urut).attr('hidden', true);
                    $('#etablename' + urut).val('');
                    $('#ffillreference' + urut).val('');
                    return false;
                }
            });

            $('#etolerancetype' + a).select2({
                placeholder: 'Pilih Tolerance Type',
                width: "100%",
            });
        }

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#addrow").on("click", function() {
        var counter = $('#jml').val();
        var counterx = counter - 1;
        counter++;
        counterx++;

        $('#jml').val(counter);
        var count = $('#tabledatax tbody tr').length + 1;
        var newRow = $("<tr>");
        var cols = "";

        cols += '<td class="text-center"><spanx id="snum' + counter + '">' + count + '</spanx></td>';
        cols += '<td><input type="number" id="npriority' + counter + '" name="items[' + counter + '][npriority]" min="0" class="form-control input-sm n-urut" value="' + count + '" required></td>';
        cols += '<td><select data-urut="' + counter + '" id="ereferencetype' + counter + '" name="items[' + counter + '][ereferencetype]" class="form-control input-sm select2-ref" required></select><input type="hidden" name="items[' + counter + '][etablename]" value="" id="etablename' + counter + '"><input type="hidden" name="items[' + counter + '][ffillreference]" value="" id="ffillreference' + counter + '"></td>';

        cols += '<td><select data-urut="' + counter + '" id="idreference' + counter + '" name="items[' + counter + '][idreference]" hidden class="form-control input-sm select2-id-ref"></select></td>';

        cols += '<td><select id="etolerancetype' + counter + '" name="items[' + counter + '][etolerancetype]" class="form-control input-sm" required><option value="PERSEN">PERSEN</option><option value="QTY">QTY</option></select></td>';

        cols += '<td><input type="number" id="ntolerance' + counter + '" name="items[' + counter + '][ntolerance]" class="form-control input-sm" placeholder="Tolerance" required></td>';

        cols += '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';

        newRow.append(cols);
        $("#tabledatax tbody").append(newRow);

        $('#ereferencetype' + counter).select2({
            placeholder: 'Pilih Reference Type',
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/referencetype'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term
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
        }).on('select2:selecting', function(e) {
            let urut = $(this).data('urut');
            let data = JSON.parse(e.params.args.data.data);
            if (data.f_fill_reference == 't') {
                $('#idreference' + urut).attr('hidden', false);
                $('#idreference' + urut).attr('required', 'required');
                $('#etablename' + urut).val(data.e_table_name);
                $('#ffillreference' + urut).val(data.f_fill_reference);

                $('#idreference' + urut).select2({
                    placeholder: 'Pilih Reference',
                    width: "100%",
                    type: "POST",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/reference'); ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                                e_table_name: $(this).closest('tr').find('input[id*="etablename"]').val()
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
                })
            } else {
                if ($('#idreference' + urut).hasClass('select2-hidden-accessible')) {
                    $("#idreference" + urut).select2('destroy');
                }
                $('#idreference' + urut).attr('hidden', true);
                $('#idreference' + urut).removeAttr('required');
                $('#etablename' + urut).val(data.e_table_name);
                $('#ffillreference' + urut).val(data.f_fill_reference);
            }
        }).change(function() {
            let urut = $(this).data('urut');
            let ada = false;
            for (var i = 1; i < $('#jml').val(); i++) {
                if (($('#ereferencetype' + urut).val() == $('#ereferencetype' + i).val()) && (i != urut)) {
                    swal("kode reference sudah ada !!!!!");
                    ada = true;
                    break;
                } else {
                    ada = false;
                }
            }
            if (ada) {
                $('#ereferencetype' + urut).val('');
                $('#ereferencetype' + urut).focus();
                $('#ereferencetype' + urut).html('');
                $(`#idreference${urut}`).val('');
                $(`#idreference${urut}`).html('');
                if ($('#idreference' + urut).hasClass('select2-hidden-accessible')) {
                    $("#idreference" + urut).select2('destroy');
                }
                $('#idreference' + urut).attr('hidden', true);
                $('#etablename' + urut).val('');
                $('#ffillreference' + urut).val('');
                return false;
            }
        });

        $('#etolerancetype' + counter).select2({
            placeholder: 'Pilih Tolerance Type',
            width: "100%",
        });
    });

    $("#tabledatax tbody").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        del();
    });

    function del() {
        var obj = $('#tabledatax tbody tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    $("#submit").click(function(event) {
        if ($('#jml').val() == 0 || $('#tabledatax tbody tr').length == 0) {
            swal('Isi item minimal 1!');
            return false;
        }
        return true;
    });
</script>