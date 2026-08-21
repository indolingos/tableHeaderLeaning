<style type="text/css">
    .font {
        font-size: 12px;
    }

    #table td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
        text-wrap: wrap !important;
    }

    .middle {
        vertical-align: middle !important;
    }
</style>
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
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-4">Keterangan</label>

                            <!-- HIDDEN ID -->
                            <input type="hidden" name="id" id="id" class="form-control input-sm" value="<?= $data->id ?>" readonly>

                            <div class="col-sm-3">
                                <input type="text" name="i_bagian" id="i_bagian" class="form-control input-sm" value="<?= $data->e_bagian_name ?>" readonly>
                            </div>

                            <div class="col-sm-3">
                                <input type="text" name="i_document" id="i_document" class="form-control input-sm" value="<?= $data->i_document ?>" readonly>
                            </div>

                            <div class="col-sm-2">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm" value="<?= date('d-m-Y', strtotime($data->d_document)) ?>" readonly>
                            </div>

                            <div class="col-sm-4">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                        
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-3">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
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
        <div class="row">
            <div class="col-sm-12">
                <span class="notekode ml-1"><b>Note : </b></span><span class="notekode">* AM = 12 Malam sampai 12 Siang, PM = 12 Siang sampai 12 Malam.</span><br>
            </div>
        </div>
        <div class="row">
            <div style="overflow-x: auto; white-space: nowrap;">
                <div class="table-responsive">
                    <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="1%;">No</th>
                                <th width="5%">Perusahaan</th>
                                <th width="5%">WIP</th>
                                <th width="14%">Nama WIP</th>
                                <th width="5%">Warna</th>
                                <th width="5%">Size</th>
                                <th class="text-center" width="5%">Qty <br>Product</th>
                                <th width="5%">Material</th>
                                <th width="13%">Nama Material</th>
                                <th width="4%">Satuan</th>
                                <th width="4%">P.Gelar</th>
                                <th class="text-center" width="4%">Qty <br> Terima</th>
                                <th class="text-center" width="3%">Gelaran <br>Terima</th>
                                <th width="5%">Qty <br> Schedule</th>
                                <th class="text-center" width="4%">Gelaran <br> Schedule</th>
                                <th class="text-center" width="6%">Tgl <br> Schedule</th>
                                <th width="4%">Jam</th>
                                <th width="13%">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0;
                            if ($datadetail->num_rows() > 0) {
                                foreach ($datadetail->result() as $item) { ?>
                                    <tr>
                                        <td class="text-center"><?= $i + 1; ?></td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="company<?= $i ?>" name="company<?= $i ?>" value="<?= $item->company ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="i_product_wip<?= $i ?>" name="i_product_wip<?= $i ?>" value="<?= $item->i_product_wip ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="e_product_wipname<?= $i ?>" name="e_product_wipname<?= $i ?>" value="<?= $item->e_product_wipname ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="e_color_name<?= $i ?>" name="e_color_name<?= $i ?>" value="<?= $item->e_color_name ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="e_size_name<?= $i ?>" name="e_size_name<?= $i ?>" value="<?= $item->e_size_name ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="n_quantity_product<?= $i ?>" name="n_quantity_product<?= $i ?>" value="<?= $item->n_quantity_product ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="i_material<?= $i ?>" name="i_material<?= $i ?>" value="<?= $item->i_material ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="e_material_name<?= $i ?>" name="e_material_name<?= $i ?>" value="<?= $item->e_material_name ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="e_satuan_name<?= $i ?>" name="e_satuan_name<?= $i ?>" value="<?= $item->e_satuan_name ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="v_gelar<?= $i ?>" name="v_gelar<?= $i ?>" value="<?= $item->v_gelar ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" type="text" readonly id="n_quantity_terima<?= $i ?>" name="n_quantity_terima<?= $i ?>" value="<?= $item->n_quantity_terima ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" type="text" readonly id="n_quantity_gelar_terima<?= $i ?>" name="n_quantity_gelar_terima<?= $i ?>" value="<?= $item->n_quantity_gelar_terima ?>">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="n_quantity<?= $i ?>" name="n_quantity<?= $i ?>" value="<?= $item->n_quantity_schedule ?>" onkeyup="hitung_gelar(<?= $i ?>);" onchange="hitung_gelar(<?= $i ?>);">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="n_quantity_gelaran_schedule<?= $i ?>" name="n_quantity_gelaran_schedule<?= $i ?>" value="<?= $item->n_quantity_gelaran_schedule ?>" onkeyup="hitung_kirim(<?= $i ?>);" onchange="hitung_kirim(<?= $i ?>);">
                                        </td>
                                        <td class="table-danger">
                                            <input readonly value="<?= $item->tgl_schedule ?>" type="text" class="form-control tgl input-sm" name="d_schedule<?= $i; ?>" id="d_schedule<?= $i; ?>"/>
                                        </td>
                                        <td class="table-danger">
                                            <input value="<?= $item->jam_schedule ?>" type="time" id="input-pickuptime" min="00:00" max="23:59" required class="form-control input-sm" name="jam<?= $i; ?>" id="jam<?= $i; ?>"/>
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="e_remark_item<?= $i ?>" name="e_remark_item<?= $i ?>" value="<?= $item->e_remark_item ?>">

                                            <!-- PER HIDDEN AN DUNIAWI -->
                                            <input type="hidden" id="id_schedule_item<?= $i ?>" name="id_schedule_item<?= $i ?>" value="<?= $item->id ?>">
                                            <input type="hidden" id="v_set<?= $i ?>" name="v_set<?= $i ?>" value="<?= $item->v_set ?>">
                                            <input type="hidden" id="n_quantity_before<?= $i ?>" value="<?= $item->n_quantity_schedule ?>">
                                            <input type="hidden" id="n_quantity_gelaran_before<?= $i ?>" name="n_quantity_gelaran_before<?= $i ?>" value="<?= $item->n_quantity_gelaran_schedule ?>" onkeyup="hitung_kirim(<?= $i ?>);" onchange="hitung_kirim(<?= $i ?>);">
                                        </td>
                                    </tr>
                                    <?php 
                                    $i++;
                                }
                            } ?>
                            <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/
    $(document).ready(function() {


        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        $('.select2').select2({
            width: "100%",
        });

        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 999, null, <?= date_closing($folder) ?>);
        showCalendar2('.tgl', 0, 999, null, <?= date_closing($folder) ?>);

        /*----------------  UPDATE STATUS DOKUMEN ----------------*/
        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

    });

    /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
    $("#submit").click(function(event) {
        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;
            swal({
                title: "Perbarui Data Ini?",
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Perbarui!",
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
                            $("#submit").attr("disabled", true);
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
            // }
        }
        return false;
    });

    function hitung_kirim(i) {
        let n_quantity_value = parseFloat($(`#n_quantity${i}`).val()) || 0;
        let n_quantity_terima_value = parseFloat($(`#n_quantity_terima${i}`).val()) || 0;

        if (n_quantity_value > n_quantity_terima_value) {
            swal('Maaf :(', 'Quantity Schedule Tidak Boleh Melebihi Quantity Terima', 'error');
            $(`#n_quantity${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran_schedule${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_gelar = $(`#n_quantity_gelaran_schedule${i}`).val();
            let n_qty = n_gelar * v_gelar;
            $(`#n_quantity${i}`).val(n_qty.toFixed(3));
        }
    }

    function hitung_gelar(i) {
        let n_quantity_value = parseFloat($(`#n_quantity${i}`).val()) || 0;
        let n_quantity_terima_value = parseFloat($(`#n_quantity_terima${i}`).val()) || 0;

        if (n_quantity_value > n_quantity_terima_value) {
            swal('Maaf :(', 'Quantity Schedule Tidak Boleh Melebihi Quantity Terima', 'error');
            $(`#n_quantity${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran_schedule${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_quantity = $(`#n_quantity${i}`).val();
            let n_qty = n_quantity / v_gelar;
            $(`#n_quantity_gelaran_schedule${i}`).val(n_qty);
        }
    }

</script>