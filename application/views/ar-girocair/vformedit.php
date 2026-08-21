<style type="text/css">
    .select2-results__options {
        font-size: 14px !important;
    }

    .select2-selection__rendered {
        font-size: 12px;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-pencil"></i> &nbsp;
                    <?=$title;?> <a href="#"
                        onclick="show('<?=$folder;?>/cform/index/<?=$dfrom . "/" . $dto;?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                        <?=$title_list;?>
                    </a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-2">Tanggal Jatuh Tempo</label>
                            <label class="col-md-2">Tanggal Terima</label>

                            <div class="col-md-3">
                                <select name="ibagian" id="ibagian" onchange="number();" class="form-control select2">
                                    <?php foreach ($bagian as $row) {?>
                                        <?php /** default bagian adalah AR */?>
                                        <?php $selected = $row->i_bagian == $data->i_bagian ? "selected" : '';?>
                                        <option value="<?=$row->id;?>" <?=$selected?>><?=$row->e_bagian_name;?></option>
                                    <?php }?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="i_document" id="i_document" class="form-control input-sm"
                                    value="<?=$data->i_giro_id;?>" readonly="" autocomplete="off">
                                <input type="hidden" name="id" id="id" value="<?=$data->i_giro;?>" readonly>
                            </div>
                            <div class="col-md-2">
                                <input type="text" id="d_document" name="d_document" class="form-control input-sm date"
                                    required="" readonly value="<?=date("d-m-Y", strtotime($data->d_giro));?>">
                            </div>
                            <div class="col-md-2">
                                <input type="text" id="d_giro_duedate" name="d_giro_duedate"
                                    class="form-control input-sm date" required="" readonly
                                    value="<?=date("d-m-Y", strtotime($data->d_giro_duedate));?>">
                            </div>
                            <div class="col-md-2">
                                <input type="text" id="d_giro_terima" name="d_giro_terima"
                                    class="form-control input-sm date" required="" readonly
                                    value="<?=date("d-m-Y", strtotime($data->d_giro_terima));?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Area</label>
                            <label class="col-md-3">Pelanggan</label>
                            <label class="col-md-3">No. DT</label>
                            <label class="col-md-3">Bank</label>

                            <div class="col-md-3">
                                <input type="text" name="e_area" id="e_area" class="form-control input-sm"
                                    value="<?=$data->e_area;?>" readonly>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="e_customer_name" id="e_customer_name"
                                    class="form-control input-sm" value="<?=$data->e_customer_name;?>" readonly=""
                                    autocomplete="off">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="i_dt" id="i_dt" class="form-control input-sm"
                                    value="<?=$data->i_dt_id . ' - ' . $data->d_dt;?>" readonly="" autocomplete="off">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="e_bank_name" id="e_bank_name" class="form-control input-sm"
                                    value="<?=$data->e_giro_bank;?>" readonly="" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-2">Tanggal Cair</label>
                            <label class="col-md-2">Tanggal Tolak</label>
                            <label class="col-md-2">Jumlah</label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-md-2">
                                <input type="text" name="d_giro_cair" id="d_giro_cair" class="form-control input-sm date"
                                <?php if (strlen($data->d_giro_cair) > 0) {?> value="<?=date('d-m-Y', strtotime($data->d_giro_cair));?>" <?php } else {?>value=""<?php }?> readonly>
                            </div>
                            <div class="col-md-2">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" name="f_giro_tolak"
                                            aria-label="Checkbox for following text input" <?php if (strlen($data->d_giro_tolak) > 0) {?> checked <?php }?>>
                                    </span>
                                    <input type="text" disabled name="d_giro_tolak" id="d_giro_tolak"
                                        class="form-control input-sm date" <?php if (strlen($data->d_giro_tolak) > 0) {?> value="<?=date('d-m-Y', strtotime($data->d_giro_tolak));?>" <?php } else {?>value=""<?php }?> readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="v_jumlah" id="v_jumlah" class="form-control input-sm"
                                    value="<?="Rp. " . number_format($data->v_jumlah);?>" readonly=""
                                    autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="e_giro_description" id="e_giro_description"
                                    class="form-control input-sm" value="<?=$data->e_giro_description;?>" readonly=""
                                    autocomplete="off">
                                <input type="hidden" name="i_giro" id="i_giro" value="<?=$data->i_giro;?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 tolak" <?php if (strlen($data->d_giro_tolak) <= 0) {?>hidden <?php } ?>>
                        <div class="form-group row">
                            <label class="col-md-12">Alasan Tolak</label>
                            <div class="col-md-6">
                                <select name="itolak" id="itolak" class="form-control select2">
                                    <?php 
                                        if ($tolak) {
                                            foreach ($tolak as $row) { ?>                                        
                                                <option value="<?= $row->id; ?>" <?php if ($row->id == $data->id_alasan_tolak) {?> selected <?php } ?>><?= $row->e_alasan_tolak; ?></option>
                                        <?php } 
                                    }?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <?php if ($data->i_status_cair == '1' || $data->i_status_cair == '3' || $data->i_status_cair == '7') {?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm ml-2"
                                    onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <?php }?>
                            <?php if ($data->i_status_cair == '1') {?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i
                                        class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i
                                        class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status_cair == '2') {?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i
                                        class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php }?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm"
                                onclick="show('<?=$folder;?>/cform/index/<?=$dfrom . "/" . $dto;?>','#main'); return false;"><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<script src="<?=base_url();?>assets/js/jquery.validate.min.js"></script>
<script>

    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function () {
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        // $('#ialokasi').mask('SSS-0000-000000S');
        $('.select2').select2({
            width : '100%'
        });
        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', 0, null, <?= date_closing($folder); ?>);
    });

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function (event) {
        statuschange('<?=$folder;?>', $('#id').val(), '2', '<?=$dfrom . "','" . $dto;?>');
    });

    $('#cancel').click(function (event) {
        statuschange('<?=$folder;?>', $('#id').val(), '1', '<?=$dfrom . "','" . $dto;?>');
    });

    $('#hapus').click(function (event) {
        statuschange('<?=$folder;?>', $('#id').val(), '5', '<?=$dfrom . "','" . $dto;?>');
    });

    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/
    $('#ceklis').click(function (event) {
        if ($('#ceklis').is(':checked')) {
            $("#d_giro_tolak").attr("disabled", false);
            $("#d_giro_cair").attr("disabled", true);
            $(".tolak").attr("hidden", false);
            $("#d_giro_cair").val("");
        } else {
            $("#d_giro_tolak").attr("disabled", true);
            $("#d_giro_cair").attr("disabled", false);
            $(".tolak").attr("hidden", true);
            $("#d_giro_tolak").val("");
        }
    });

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function (event) {
        let d_giro_tolak = $('#d_giro_tolak').val();
        let d_giro_cair = $('#d_giro_cair').val();
        let ada = true;
        if ($('#ceklis').is(':checked')) {
            if (d_giro_tolak.length <= 0) {
                swal('Maaf', 'Tanggal Tolak harus diisi!', 'error');
                ada = false;
            }
        }else{
            if (d_giro_cair.length <= 0) {
                swal('Maaf', 'Tanggal Cair harus diisi!', 'error');
                ada = false;
            }
        }
        var valid = $("#cekinputan").valid();
        if (valid && ada) {
            swal({
                title: "Update Data Ini?",
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Update!",
                closeOnConfirm: false
            }, function () {
                $.ajax({
                    type: "POST",
                    data: $("form").serialize(),
                    url: '<?=base_url($folder . '/cform/update/');?>',
                    dataType: "json",
                    success: function (data) {
                        if (data.sukses == true) {
                            swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diupdate :(", "error");
                        }
                    },
                    error: function () {
                        swal("Maaf", "Data Gagal Diupdate :(", "error");
                    }
                });
            });
        }
        return false;
    });
</script>