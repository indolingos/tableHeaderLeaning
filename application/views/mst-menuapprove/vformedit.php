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
                        <label class="col-sm-12">Menu</label>
                        <!-- <label class="col-sm-6">Departement</label> -->

                        <div class="col-sm-12">
                            <select name="imenu" id="imenu" class="form-control select2" required="">
                                <?php if ($menu) {
                                    foreach ($menu as $row): ?>
                                        <option value="<?= $row->i_menu; ?>" <?= ($row->i_menu == $data->i_menu) ? 'selected' : '' ?>>
                                            <?= $row->e_menu; ?>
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
                        <th class="text-center" style="width: 30%;">Level</th>
                        <th class="text-center" style="width: 30%;">Urut</th>
                        <th class="text-center" style="width: 30%;">Departement</th>
                        <th class="text-center" style="width: 5%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 0;
                    $count = 0;
                    foreach (json_decode($data->menu_approve_detail) as $key) {
                        $counter++;
                        $count++;
                    ?>
                        <tr>
                            <td style="text-align: center;">
                                <spanx id="snum<?= $counter ?>"><?= $count ?></spanx>
                            </td>
                            <td><select data-urut="<?= $counter ?>" id="ilevel<?= $counter ?>" name="ilevel[]" class="form-control input-sm select-level" required>
                                    <option value="<?= $key->i_level ?>" selected><?= $key->e_level_name ?></option>
                                </select></td>
                            <td><input type="text" readonly id="nurut<?= $counter ?>" name="nurut[]" placeholder="klik untuk pilih" class="form-control input-sm n-urut" value="<?= $key->n_urut ?>" readonly required></td>
                            <td><select data-urut="<?= $counter ?>" id="idepartement<?= $counter ?>" name="idepartement[]" class="form-control input-sm">
                                    <option value="<?= $key->i_departement ?>" selected><?= $key->e_departement_name ?></option>
                                </select></td>
                            <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                        </tr>
                    <?php } ?>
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

        for (let counter = 1; counter <= $(`#jml`).val(); counter++) {
            $('#ilevel' + counter).select2({
                placeholder: 'Cari Berdasarkan Nama Level',
                // templateSelection: formatSelection,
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
                var z = $(this).data("urut");
                var ada = false;
                for (var x = 1; x <= $("#jml").val(); x++) {
                    if ($(this).val() != null) {
                        if ($(this).val() == $("#ilevel" + x).val() && $("#idepartement" + z).val() == $("#idepartement" + x).val() && z != x) {
                            swal("Data already exist : (");
                            ada = true;
                            break;
                        }
                    }
                }
                if (ada) {
                    $(this).val("");
                    $(this).html("");
                    $("#idepartement" + z).val("");
                    $("#idepartement" + z).html("");
                }
            });

            $('#idepartement' + counter).select2({
                placeholder: 'Cari Berdasarkan Nama Departement',
                // templateSelection: formatSelection,
                allowClear: true,
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/datadepartement'); ?>',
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
                var z = $(this).data("urut");
                var ada = false;
                for (var x = 1; x <= $("#jml").val(); x++) {
                    if ($(this).val() != null) {
                        if ($(this).val() == $("#idepartement" + x).val() && $("#ilevel" + z).val() == $("#ilevel" + x).val() && z != x) {
                            swal("Data already exist : (");
                            ada = true;
                            break;
                        }
                    }
                }
                if (ada) {
                    $(this).val("");
                    $(this).html("");
                    $("#ilevel" + z).val("");
                    $("#ilevel" + z).html("");
                }
            });
        }

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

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
        counter++;
        counterx++;

        $("#tabledatax").attr("hidden", false);
        var ilevel = $('#ilevel' + counterx).val();
        count = $('#tabledatax tbody tr').length + 1;

        /* if ((ilevel == '' || ilevel == null) && (count > 1)) {
            swal('Isi dulu yang masih kosong!!');
            counter = counter - 1;
            counterx = counterx - 1;
            return false;
        } */

        $('#jml').val(counter);
        var newRow = $("<tr>");
        var cols = "";

        cols += '<td style="text-align: center;"><spanx id="snum' + counter + '">' + count + '</spanx></td>';
        cols += '<td><select data-urut="' + counter + '" id="ilevel' + counter + '" name="ilevel[]" class="form-control input-sm select-level" required></select></td>';
        cols += '<td><input type="text" readonly id="nurut' + counter + '" name="nurut[]" placeholder="klik untuk pilih" class="form-control input-sm n-urut" value="' + count + '" readonly required></td>';
        cols += '<td><select data-urut="' + counter + '" id="idepartement' + counter + '" name="idepartement[]" class="form-control input-sm"></select></td>';
        cols += '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';
        newRow.append(cols);
        $("#tabledatax tbody").append(newRow);

        $('#ilevel' + counter).select2({
            placeholder: 'Cari Berdasarkan Nama Level',
            templateSelection: formatSelection,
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
            var z = $(this).data("urut");
            var ada = false;
            for (var x = 1; x <= $("#jml").val(); x++) {
                if ($(this).val() != null) {
                    if ($(this).val() == $("#ilevel" + x).val() && $("#idepartement" + z).val() == $("#idepartement" + x).val() && z != x) {
                        swal("Data already exist : (");
                        ada = true;
                        break;
                    }
                }
            }
            if (ada) {
                $(this).val("");
                $(this).html("");
                $("#idepartement" + z).val("");
                $("#idepartement" + z).html("");
            }
        });

        $('#idepartement' + counter).select2({
            placeholder: 'Cari Berdasarkan Nama Departement',
            templateSelection: formatSelection,
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/datadepartement'); ?>',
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
            var z = $(this).data("urut");
            var ada = false;
            for (var x = 1; x <= $("#jml").val(); x++) {
                if ($(this).val() != null) {
                    if ($(this).val() == $("#idepartement" + x).val() && $("#ilevel" + z).val() == $("#ilevel" + x).val() && z != x) {
                        swal("Data already exist : (");
                        ada = true;
                        break;
                    }
                }
            }
            if (ada) {
                $(this).val("");
                $(this).html("");
                $("#ilevel" + z).val("");
                $("#ilevel" + z).html("");
            }
        });

    });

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