<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus fa-lg mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Perusahaan</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm" value="<?= $data->e_bagian_name ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id ?>" readonly>
                                    <input type="text" name="i_document" class="form-control input-sm" value="<?= $data->i_document ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm" value="<?= date('d-m-Y', strtotime($data->d_document)) ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm" value="<?= $data->e_company_name_referensi ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-6">Referensi</label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control input-sm" value="<?= $data->i_document_referensi ?>" readonly>
                            </div>
                            <div class="col-sm-6">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-3">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save fa-lg mr-3"></i>Update</button>
                                </div>
                            <?php } ?>
                                <div class="col-sm-3">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left fa-lg mr-3"></i>Kembali</button>
                                </div>
                            <?php if ($data->i_status == '1') { ?>
                                    <div class="col-sm-3"><button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o fa-lg mr-3"></i>Send</button></div>
                                    <div class="col-sm-3"><button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash fa-lg mr-3"></i>Delete</button></div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                    <div class="col-sm-3"><button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh fa-lg mr-3"></i>Cancel</button></div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="white-box" id="detail">
        <h3 class="box-title m-b-0">Detail Barang</h3>
        <div class="table-responsive">
            <table id="sitabel" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th width="5%">WIP</th>
                        <th width="14%">Nama WIP</th>
                        <th width="5%">Warna</th>
                        <th width="5%">Size</th>
                        <th width="5%">Qty Kirim Product</th>
                        <th width="7%">Material</th>
                        <th width="13%">Nama Material</th>
                        <th width="5%">Satuan</th>
                        <th width="5%">P.Gelar</th>
                        <th width="5%">Qty Kirim Material</th>
                        <th width="9%">Hasil Gelaran</th>
                        <th width="5%">Qty Terima</th>
                        <th width="5%">Gelaran</th>
                        <th width="13%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 0;
                    if ($datadetail->num_rows() > 0) {
                        foreach ($datadetail->result() as $item) { ?>
                            <tr>
                                <td class="text-center"><?= $i + 1; ?></td>
                                <td>
                                    <input type="hidden" class="form-control input-sm" name="id_item<?= $i ?>" value="<?= $item->id ?>">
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
                                    <input readonly class="form-control input-sm" type="text" id="n_quantity_product<?= $i ?>" name="n_quantity_product<?= $i ?>" value="<?= $item->n_quantity_product ?>">
                                </td>
                                <td>
                                    <input class="form-control input-sm" readonly type="text" id="i_material<?= $i ?>" name="i_material<?= $i ?>" value="<?= $item->i_material ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="e_material_name<?= $i ?>" name="e_material_name<?= $i ?>" value="<?= $item->e_material_name ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="e_satuan_name<?= $i ?>" name="e_satuan_name<?= $i ?>" value="<?= $item->e_satuan_name ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="v_gelar<?= $i ?>" name="v_gelar<?= $i ?>" value="<?= $item->v_gelar ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="n_quantity_kirim<?= $i ?>" name="n_quantity_kirim<?= $i ?>" value="<?= $item->n_quantity_kirim ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="n_quantity_hasil_gelar<?= $i ?>" name="n_quantity_hasil_gelar<?= $i ?>" value="<?= $item->n_quantity_hasil_gelar ?>">
                                </td>
                                <td class="table-danger">
                                    <input readonly class="form-control input-sm" type="hidden" id="n_quantity_before<?= $i ?>" value="<?= $item->n_quantity ?>">

                                    <input class="form-control input-sm" type="number" id="n_quantity<?= $i ?>" name="n_quantity<?= $i ?>" value="<?= $item->n_quantity ?>"
                                    onkeyup="hitung_gelar(<?= $i ?>);" onchange="hitung_gelar(<?= $i ?>);">
                                </td>
                                <td class="table-danger">
                                    <input readonly class="form-control input-sm" type="hidden" id="n_quantity_gelaran_before<?= $i ?>" value="<?= $item->n_quantity_gelaran ?>">

                                    <input class="form-control input-sm" type="number" id="n_quantity_gelaran<?= $i ?>" name="n_quantity_gelaran<?= $i ?>" value="<?= $item->n_quantity_gelaran ?>"
                                    onkeyup="hitung_kirim(<?= $i ?>);" onchange="hitung_kirim(<?= $i ?>);">
                                </td>
                                <td>
                                    <input type="text" class="form-control input-sm" placeholder="Isi keterangan jika ada!" name="e_remark_item<?= $i ?>" value="<?= $item->e_remark ?>">
                                </td>
                            </tr>
                        <?php 
                        $i++;
                        }
                    }
                    ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</form>

<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/

    $(document).ready(function() {
        // fixedtable($('#sitabel'));
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        console.log($('#jml').val());
        
        $('.select2').select2();

        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);

        /*----------  VALIDASI SAAT MENEKAN TOMBOL UPDATE  ----------*/
        $("#submit").click(function(event) {
            var valid = $("#cekinputan").valid();
            if (valid) {
                ada = false;
                if ($("#jml").val() == 0) {
                    swal('Isi data item minimal 1 !!!');
                    return false;
                } else {
                    swal({
                        title: "Update Data Ini?",
                        text: "Anda Dapat Membatalkannya Nanti",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Ya, Update!",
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
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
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
                }
            }
            return false;
        });
    });

    /** */
    function hitung_kirim(i) {
        let n_quantity_value = parseFloat($(`#n_quantity${i}`).val()) || 0;
        let n_quantity_kirim_value = parseFloat($(`#n_quantity_kirim${i}`).val()) || 0;

        if (n_quantity_value > n_quantity_kirim_value) {
            swal('Maaf :(', 'Quantity Terima Tidak Boleh Melebihi Quantity Kirim', 'error');
            $(`#n_quantity${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_gelar = $(`#n_quantity_gelaran${i}`).val();
            let n_qty = n_gelar * v_gelar;
            $(`#n_quantity${i}`).val(n_qty.toFixed(3));
        }
    }

    function hitung_gelar(i) {
        let n_quantity_value = parseFloat($(`#n_quantity${i}`).val()) || 0;
        let n_quantity_kirim_value = parseFloat($(`#n_quantity_kirim${i}`).val()) || 0;

        if (n_quantity_value > n_quantity_kirim_value) {
            swal('Maaf :(', 'Quantity Terima Tidak Boleh Melebihi Quantity Kirim', 'error');
            $(`#n_quantity${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_quantity = $(`#n_quantity${i}`).val();
            let n_qty = n_quantity / v_gelar;
            $(`#n_quantity_gelaran${i}`).val(n_qty);
        }
    }

</script>