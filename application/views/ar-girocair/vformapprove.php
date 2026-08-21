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
                    <i class="fa fa-check fa-lg"></i> &nbsp;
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
                                <input type="hidden" name="i_area" id="i_area" value="<?=$data->id_area;?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 tolak" <?php if (strlen($data->d_giro_tolak) <= 0) {?>hidden <?php } ?>>
                    <div class="form-group row">
                            <label class="col-md-12">Alasan Tolak</label>
                            <div class="col-md-6">
                                <select name="itolak" disabled id="itolak" class="form-control select2">
                                    <?php 
                                        $f_generate = false;
                                        $i_coa_item = '';
                                        if ($tolak) {
                                            foreach ($tolak as $row) { 
                                                if ($row->f_generate == 't') {
                                                    $f_generate = true;
                                                    $i_coa_item = $row->i_coa_item;
                                                }
                                                ?> 
                                                <option value="<?= $row->id; ?>" <?php if ($row->id == $data->id_alasan_tolak) {?> selected <?php } ?>><?= $row->e_alasan_tolak; ?></option>
                                                <?php } 
                                    }?>
                                </select>
                            </div>
                            <?php 
                            if ($f_generate == true) {?>
                                <div class="col-md-6">
                                    <select name="i_coa_bank" id="i_coa_bank" class="form-control select2">
                                        <?php
                                            if ($bank) {
                                                foreach ($bank as $row) { ?> 
                                                    <option value="<?= $row->id; ?>"><?= $row->i_coa.' - '.$row->e_coa_name; ?></option>
                                                <?php } 
                                        }?>
                                    </select>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-md-12">
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" id="kembali" class="btn btn-inverse btn-block btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm"
                                onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');">
                                <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm"
                                onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');">
                                <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" id="generate" value="<?= $f_generate;?>">
                            <input type="hidden" name="i_coa_item" value="<?= $i_coa_item;?>">
                            <input type="hidden" name="v_rv" value="<?= $data->v_jumlah;?>">
                            <button type="button" id="approve" class="btn btn-success btn-block btn-sm">
                                <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function () {
        $('.select2').select2();
        $('#approve').click(function (event) {
            // let f_generate = $('#f_generate').val();
            let f_generate = false;
            if (f_generate == false) {
                statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');
            }else{
                $.ajax({
                    type: "POST",
                    data: $("form").serialize(),
                    url: '<?= base_url($folder . '/cform/generate_bank/'); ?>',
                    dataType: "json",
                    success: function (data) {
                        if (data.sukses == true) {
                            /* swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Disimpan :)", "success"); */
                            statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            $("button").attr("disabled", true);
                            $("#kembali").attr("disabled", false);
                        }else{
                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diapprove :(", "error");
                        }
                    },
                    error: function () {
                        swal("Maaf", "Data Gagal Diapprove :(", "error");
                    }
                });
            }
        });
    });
</script>