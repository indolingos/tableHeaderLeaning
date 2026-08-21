<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div id="pesan"></div>
                    <div class="form-group row">
                        <label class="col-md-6">Kode Area Cover</label>
                        <label class="col-md-6">Nama Area Cover</label>
                        <div class="col-sm-6">
                            <input type="hidden" name="id" id="id" value="<?= $data->id ?>">
                            <input type="hidden" name="iareacoverold" id="iareacoverold" value="<?= $data->i_area_cover ?>">
                            <input type="text" id="iareacover" name="iareacover" autocomplete="off" class="form-control" value="<?= $data->i_area_cover ?>" required="" maxlength="20" onkeyup="gede(this);clearcode(this);">
                            <span id="cek" hidden="true">
                                <font size="3" face="Courier New" color="red">Kode Sudah Ada!</font>
                            </span>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="eareacover" class="form-control input-sm" maxlength="35" onkeyup="gede(this);clearname(this);" value="<?= $data->e_area_cover_name ?>" required="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-4 col-sm-6">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <span style="color: #8B0000"><b>NOTE :</b></span><br>
                        <span style="color: #8B0000">* Standar Kode terdiri dari 2-5 (lima) kombinasi huruf atau angka</span><br>
                        <span style="color: #8B0000">* Susunan huruf dapat diambil dari singkatan Nama </span><br>
                        <span style="color: #8B0000">* Susunan angka dapat dikombinasikan antara angka 0 (nol) dengan nomor urutan terakhir pada kode sebelumnya</span><br><br>
                        <span style="color: #8B0000"><b>* Contoh : 01, 02, dst</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail <?= $title ?></h3>
        <br>
        <button type="button" id="addrow" class="btn btn-info btn-sm"><i
                class="fa fa-plus"></i>&nbsp;&nbsp;Item</button><br><br>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8"
                cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width:3%;">No</th>
                        <th class="text-center" style="width:15%;">Area</th>
                        <th class="text-center" style="width:15%;">Kota</th>
                        <th class="text-center" style="width:5%;">Semua Kota</th>
                        <th class="text-center" style="width:2%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach ($datadetail as $row) { ?>
                        <tr>
                            <td class="text-center">
                                <spanx id="snum<?= $i ?>"><?= $i ?></spanx>
                            </td>
                            <td><select class="form-control input-sm select2" required data-urut="<?= $i ?>" id="iarea<?= $i ?>" value="0" name="items[<?= $i ?>][iarea]">
                                    <option value="<?= $row->id_area ?>" selected><?= $row->e_area ?></option>
                                </select></td>
                            <td><select class="form-control input-sm select2" required multiple id="icity<?= $i ?>" value="0" name="items[<?= $i ?>][icity][]">
                                    <?php foreach (json_decode($row->city) as $key) { ?>
                                        <option value="<?= $key->id_city ?>" selected><?= $key->e_city ?></option>
                                    <?php } ?>
                                </select></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input form-control input-sm" name="items[<?= $i ?>][fallcity]" id="fallcity<?= $i ?>" onchange="selectAllCity(<?= $i ?>)">
                            </td>
                            <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>
            <input type="hidden" name="jml" id="jml" value="<?= $i ?>">
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        $(".select2").select2();
        Calendar('.date');

        $("#ilevel").keyup(function() {
            var kode = $(this).val();
            $.ajax({
                type: "post",
                data: {
                    'kode': kode,
                },
                url: '<?= base_url($folder . '/cform/cekkodeedit'); ?>',
                dataType: "json",
                success: function(data) {
                    /*var x = parseInt(kode.length)-1;*/
                    if (data == 1) {
                        $("#cek").attr("hidden", false);
                        $("#submit").attr("disabled", true);
                        /*$('#ibrand').val(kode.substring(0, x));*/
                    } else {
                        $("#cek").attr("hidden", true);
                        $("#submit").attr("disabled", false);
                    }
                },
                error: function() {
                    swal('Error :)');
                }
            });
        });

        var i = $('#jml').val();
        $("#addrow").on("click", function() {
            $('#tabledatax').attr("hidden", false);
            i++;
            $("#jml").val(i);
            var no = $('#tabledatax tr').length;
            var newRow = $("<tr>");
            var cols = "";
            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>
        <td><select class="form-control input-sm select2" required data-urut="${i}" id="iarea${i}" value="0" name="items[${i}][iarea]"></select></td>
        <td><select class="form-control input-sm select2" required multiple id="icity${i}" value="0" name="items[${i}][icity][]"></select></td>
        <td class="text-center">
            <input type="checkbox" class="form-check-input form-control input-sm" name="items[${i}][fallcity]" id="fallcity${i}" onchange="selectAllCity(${i})">
        </td>
        <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
            newRow.append(cols);
            $("#tabledatax").append(newRow);

            /*----------  Cari Area  ----------*/
            $(`#iarea${i}`).select2({
                placeholder: 'Cari Area, Kode / Nama',
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/area'); ?>',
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
                var z = $(this).data("urut");
                var ada = false;
                for (var x = 1; x <= $("#jml").val(); x++) {
                    if ($(this).val() != null) {
                        if ($(this).val() == $("#iarea" + x).val() && z != x) {
                            // swal(g_maaf, g_exist, "error");
                            swal('Maaf :(', 'Area tersebut sudah Ada!', 'error');
                            ada = true;
                            break;
                        }
                    }
                }
                if (ada) {
                    $(this).val("");
                    $(this).html("");
                    $(`#icity${z}`).val('');
                    $(`#icity${z}`).html('');
                }
            });

            /*----------  Cari Pelanggan  ----------*/
            $(`#icity${i}`).select2({
                placeholder: 'Cari Kota, Kode / Nama',
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/city'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            iarea: $(`#iarea${i}`).val(),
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
            }).change(function(event) {});
        });

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();

            //$('#jml').val(i);
            obj = $('#tabledatax tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });
        });
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function handleChecked(i, val) {
        if ($(val).is(':checked')) {
            $(val).val('t');
        } else {
            $(val).val('f');
        }
    }

    function selectAllCity(i) {
        console.log(i, $(`#iarea${i}`).val());
        if ($(`#fallcity${i}`).is(':checked')) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/city'); ?>',
                type: "GET",
                data: {
                    'iarea': $(`#iarea${i}`).val(),
                },
                success: function(data) {
                    let res = JSON.parse(data);
                    let html = '';
                    if (res) {
                        res.map(d => {
                            html += `<option value="${d.id}" selected>${d.text}</option>`;
                        });
                    }
                    $(`#icity${i}`).html(html)
                    // $("#i_department_beli > option").attr("selected","selected");// Select All Options
                    $(`#icity${i}`).trigger("change"); // Trigger change to select 2
                }
            });
        } else {
            $(`#icity${i} > option`).prop("selected", '');
            $(`#icity${i}`).trigger("change"); // Trigger change to select 2
        }
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>