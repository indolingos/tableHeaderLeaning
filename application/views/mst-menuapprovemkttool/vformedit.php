<style>
    .font-11 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 11px;
        height: 20px;
    }

    .font-12 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 12px;
    }

    .input-with-checkbox {
        position: relative;
        display: inline-block;
        min-width: 100%;
        width: 100%;
    }

    .input-with-checkbox .select-level {
        padding-right: 30px;
        /* kasih ruang untuk checkbox di kanan */
    }

    .input-with-checkbox input[type="checkbox"] {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-12">Jenis Pengajuan</label>
                        <!-- <label class="col-sm-6">Departement</label> -->

                        <div class="col-sm-12">
                            <select name="id_mkt_jenis" id="id_mkt_jenis" class="form-control select2" required="">
                                <?php if ($mkt_jenis) {
                                    foreach ($mkt_jenis as $row): ?>
                                        <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_mkt_jenis) ? 'selected' : '' ?>>
                                            <?= $row->i_mkt_jenis; ?> - <?= $row->e_mkt_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <!-- <div class="col-sm-6">
                            <select name="idepartement" id="idepartement" class="form-control select2" required="">
                            </select>
                        </div> -->
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm mr-2"><i
                                    class="fa fa-save mr-2"></i>Simpan</button>
                            <button type="button" id="addrow" class="btn btn-rounded btn-info btn-sm mr-2"><i
                                    class="fa fa-plus mr-2"></i>Item</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2"
                                onclick="show('<?= $folder; ?>/cform/index/','#main')"> <i
                                    class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Menu Approve</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table font-11 success-table table-bordered class" cellpadding="8"
                cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th class="text-center" style="width: 25%;">Marketing Type</th>
                        <th class="text-center" style="width: 30%;">Level</th>
                        <th class="text-center" style="width: 5%;">Ada Kondisi?</th>
                        <th class="text-center" style="width: 20%">Nilai Kondisi</th>
                        <th class="text-center" style="width: 10%">Operator Kondisi</th>
                        <th class="text-center" style="width: 5%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 0;
                    $count = 0;
                    $index = 0;
                    foreach (json_decode($data->menu_approve_detail) as $key) {
                        $counter++;
                        $count++;
                    ?>
                        <tr>
                            <td style="text-align: center;">
                                <spanx id="snum<?= $counter ?>"><?= $count ?></spanx>
                            </td>
                            <td><input type="hidden" name="items[<?= $index ?>][id]" id="id<?= $counter ?>" value="<?= $key->id ?>"><select data-urut="<?= $counter ?>" id="imkttype<?= $counter ?>" name="items[<?= $index ?>][imkttype]" class="form-control input-sm select-mkttype" required>
                                    <option value="<?= $key->id_mkt_item_type ?>"><?= $key->e_mkt_type_name ?></option>
                                </select></td>
                            <td>
                                <div class="input-with-checkbox"><select data-urut="<?= $counter ?>" id="nurut<?= $counter ?>" name="items[<?= $index ?>][nurut][]" class="form-control input-sm select-level" multiple required>
                                        <?php foreach ($key->level_urut as $row) { ?>
                                            <option value="<?= $row->n_urut ?>" selected><?= $row->e_level_name ?></option>
                                        <?php } ?>
                                    </select><input type="checkbox" data-urut="<?= $counter ?>" id="fallurut<?= $counter ?>" name="items[<?= $index ?>][fallurut]" onchange="selectAll(this, <?= $counter ?>)" title="select all level"></div>
                            </td>
                            <td><input type="checkbox" data-urut="<?= $counter ?>" id="fkondisi<?= $counter ?>" name="items[<?= $index ?>][fkondisi]" onchange="withkondisi(this, <?= $counter ?>)" class="form-control input-sm" <?= ($key->f_mkt_condition == 't') ? 'selected' : '' ?>></td>
                            <td><input type="text" id="nkondisi<?= $counter ?>" name="items[<?= $index ?>][nkondisi]" class="form-control input-sm n-kondisi" placeholder="0" value="<?= $key->n_mkt_condition ?>" disabled></td>
                            <td><input type="text" id="ekondisi<?= $counter ?>" name="items[<?= $index ?>][ekondisi]" class="form-control input-sm e-kondisi" placeholder=">=" value="<?= $key->e_mkt_operator ?>" disabled></td>
                            <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                        </tr>
                    <?php
                        $index++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<input type="hidden" name="jml" id="jml" value="<?= $counter ?>">
</form>
<script>
    $(document).ready(function() {
        $('.select2').select2();

        $(`#id_mkt_jenis`).change(function() {
            clear_table();
        });


        for (let counter = 1; counter <= $(`#jml`).val(); counter++) {
            $('#imkttype' + counter).select2({
                placeholder: 'Cari Berdasarkan Nama Marketing Type',
                allowClear: true,
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/datamkttype'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            id_mkt_jenis: $(`#id_mkt_jenis`).val(),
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
            }).change(function() {
                var z = $(this).data("urut");
                var ada = false;
                for (var x = 1; x <= $("#jml").val(); x++) {
                    if ($(this).val() != null) {
                        if ($(this).val() == $("#imkttype" + x).val() && z != x) {
                            swal("Data already exist : (");
                            ada = true;
                            break;
                        }
                    }
                }
                if (ada) {
                    $(this).val("");
                    $(this).html("");
                    $("#nurut" + z).val("");
                    $("#nurut" + z).html("");
                }
            });

            $('#nurut' + counter).select2({
                placeholder: 'Cari Berdasarkan Nama Level',
                allowClear: true,
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/datalevel'); ?>',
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
                    cache: true
                }
            }).change(function() {
                // var z = $(this).data("urut");
                // var ada = false;
                // for (var x = 1; x <= $("#jml").val(); x++) {
                //     if ($(this).val() != null) {
                //         if ($(this).val() == $("#nurut" + x).val() /* && $("#idepartement" + z).val() == $("#idepartement" + x).val() */ && z != x) {
                //             swal("Data already exist : (");
                //             ada = true;
                //             break;
                //         }
                //     }
                // }
                // if (ada) {
                //     $(this).val("");
                //     $(this).html("");
                //     $("#idepartement" + z).val("");
                //     $("#idepartement" + z).html("");
                // }
            });
        }

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function clear_table() {
        $("#tabledatax > tbody").html('');
        $("#jml").val(0);
    }

    function withkondisi(those, counter) {
        if ($(those).is(':checked')) {
            $(`#nkondisi${counter}`).prop('disabled', false).prop('required', true);
            $(`#ekondisi${counter}`).prop('disabled', false).prop('required', true);
        } else {
            $(`#nkondisi${counter}`).prop('disabled', true).prop('required', false);
            $(`#ekondisi${counter}`).prop('disabled', true).prop('required', false);
        }
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */

    $("#addrow").on("click", function() {
        var counter = $('#jml').val();
        var counterx = counter - 1;
        var index = counter;
        counter++;
        counterx++;

        $("#tabledatax").attr("hidden", false);
        var nurut = $('#nurut' + counterx).val();
        count = $('#tabledatax tbody tr').length + 1;

        $('#jml').val(counter);
        var newRow = $("<tr>");
        var cols = "";

        cols += '<td style="text-align: center;"><spanx id="snum' + counter + '">' + count + '</spanx></td>';
        cols += '<td><input type="hidden" name="items[' + index + '][id]" id="id' + counter + '" value=""><select data-urut="' + counter + '" id="imkttype' + counter + '" name="items[' + index + '][imkttype]" class="form-control input-sm select-mkttype" required></select></td>';
        cols += '<td><div class="input-with-checkbox"><select data-urut="' + counter + '" id="nurut' + counter + '" name="items[' + index + '][nurut][]" class="form-control input-sm select-level" multiple required></select><input type="checkbox" data-urut="' + counter + '" id="fallurut' + counter + '" name="items[' + index + '][fallurut]" onchange="selectAll(this, ' + counter + ')" title="select all level"></div></td>';
        cols += '<td><input type="checkbox" data-urut="' + counter + '" id="fkondisi' + counter + '" name="items[' + index + '][fkondisi]" onchange="withkondisi(this, ' + counter + ')" class="form-control input-sm"></td>';
        cols += '<td><input type="text" id="nkondisi' + counter + '" name="items[' + index + '][nkondisi]" class="form-control input-sm n-kondisi" placeholder="0" disabled></td>';
        cols += '<td><input type="text" id="ekondisi' + counter + '" name="items[' + index + '][ekondisi]" class="form-control input-sm e-kondisi" placeholder=">=" disabled></td>';
        cols += '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';
        newRow.append(cols);
        $("#tabledatax tbody").append(newRow);
        index++;

        $('#imkttype' + counter).select2({
            placeholder: 'Cari Berdasarkan Nama Marketing Type',
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/datamkttype'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_mkt_jenis: $(`#id_mkt_jenis`).val(),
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
        }).change(function() {
            var z = $(this).data("urut");
            var ada = false;
            for (var x = 1; x <= $("#jml").val(); x++) {
                if ($(this).val() != null) {
                    if ($(this).val() == $("#imkttype" + x).val() && z != x) {
                        swal("Data already exist : (");
                        ada = true;
                        break;
                    }
                }
            }
            if (ada) {
                $(this).val("");
                $(this).html("");
                $("#nurut" + z).val("");
                $("#nurut" + z).html("");
            }
        });

        $('#nurut' + counter).select2({
            placeholder: 'Cari Berdasarkan Nama Level',
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/datalevel'); ?>',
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
                cache: true
            }
        }).change(function() {
            // var z = $(this).data("urut");
            // var ada = false;
            // for (var x = 1; x <= $("#jml").val(); x++) {
            //     if ($(this).val() != null) {
            //         if ($(this).val() == $("#nurut" + x).val() /* && $("#idepartement" + z).val() == $("#idepartement" + x).val() */
            &&
            z != x) {
            //             swal("Data already exist : (");
            //             ada = true;
            //             break;
            //         }
            //     }
            // }
            // if (ada) {
            //     $(this).val("");
            //     $(this).html("");
            //     $("#idepartement" + z).val("");
            //     $("#idepartement" + z).html("");
            // }
        });

    });

    function selectAll(those, counter) {
        if ($(those).is(':checked')) {
            $.ajax({
                type: "get",
                url: '<?= base_url($folder . '/cform/datalevel'); ?>',
                dataType: 'json',
                success: function(data) {
                    data.forEach(function(item) {
                        // Kalau option belum ada di DOM, tambahkan manual
                        if ($("#nurut" + counter + " option[value='" + item.id + "']").length == 0) {
                            let newOption = new Option(item.text, item.id, true, true);
                            $("#nurut" + counter).append(newOption);
                        }
                    });

                    // Setelah semua option ada di DOM, baru set value
                    $("#nurut" + counter).trigger('change');
                },
                error: function() {
                    swal('Error :)');
                }
            });
        } else {
            $('#nurut' + counter).val('');
            $('#nurut' + counter).html('');
        }
    }

    function formatSelection(val) {
        return val.name;
    }

    $("#tabledatax tbody").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();

        // $('#jml').val(counter);
        del();
    });

    function del() {
        obj = $('#tabledatax tbody tr:visible').find('spanx');
        nurut = $('#tabledatax tbody tr:visible').find('.n-urut');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
        $.each(nurut, function(key, value) {
            id = value.id;
            console.log(id);

            $('#' + id).val(key + 1);
        });
    }

    $("#submit").click(function(event) {
        ada = false;
        if ($('#jml').val() == 0) {
            swal('Isi item minimal 1!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td .select-level").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Data level tidak boleh kosong!');
                        ada = true;
                    }
                });
            });
            if (!ada) {
                return true;
            } else {
                return false;
            }
        }
    })
</script>