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
                            <label class="col-md-4">Bagian Pembuat</label>
                            <label class="col-md-4">Nomor Dokumen</label>
                            <label class="col-md-4">Tanggal Dokumen</label>

                            <!-- HIDDEN ID -->
                            <input type="hidden" name="id" id="id" class="form-control input-sm" value="<?= $data->id ?>" readonly>

                            <div class="col-sm-4">
                                <input type="text" name="i_bagian" id="i_bagian" class="form-control input-sm" value="<?= $data->e_bagian_name ?>" readonly>
                            </div>

                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="text" name="i_document" required="" id="i_stb_sj" readonly="" autocomplete="off" onkeyup="gede(this);" class="form-control input-sm" value="<?= $data->i_document ?>">
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= formatdmY($data->d_document); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-4">Perusahaan Tujuan</label>
                            <label class="col-md-4">Bagian Tujuan</label>
                            <label class="col-md-4">Keterangan</label>

                            <div class="col-sm-4">
                                <input type="text" required="" class="form-control input-sm" value="<?= $data->company_name ?>" readonly>
                            </div>

                            <div class="col-sm-4">
                            <input type="text" required="" class="form-control input-sm" value="<?= $data->bagian_tujuan ?>" readonly>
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
            <div style="overflow-x: auto; white-space: nowrap;">
                <div class="table-responsive">
                    <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="1%;">No</th>
                                <th width="4%">PT/CV</th>
                                <th width="5%">WIP</th>
                                <th width="14%">Nama WIP</th>
                                <th width="5%">Warna</th>
                                <th width="5%">Size</th>
                                <th class="text-center" width="5%">Qty <br>Product</th>
                                <th width="5%">Material</th>
                                <th width="13%">Nama Material</th>
                                <th width="4%">Satuan</th>
                                <th width="4%">P.Gelar</th>
                                <th class="text-center" width="5%">Qty<br> Tersedia</th>
                                <th class="text-center" width="6%">Gelaran<br> Tersedia</th>
                                <th width="5%">Qty <br>Retur</th>
                                <th class="text-center" width="4%">Gelaran <br> Retur</th>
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
                                            <input class="form-control input-sm" type="text" readonly id="n_quantity<?= $i ?>" name="n_quantity<?= $i ?>" value="<?= $item->qty_bisa_retur ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" type="text" readonly id="n_quantity_gelaran<?= $i ?>" name="n_quantity_gelaran<?= $i ?>" value="<?= $item->gelaran_bisa_retur ?>">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="n_quantity_retur<?= $i ?>" name="n_quantity_retur<?= $i ?>" value="<?= $item->n_quantity_retur ?>" onkeyup="hitung_gelar(<?= $i ?>);" onchange="hitung_gelar(<?= $i ?>);">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="n_quantity_gelaran_retur<?= $i ?>" name="n_quantity_gelaran_retur<?= $i ?>" value="<?= $item->n_quantity_gelaran_retur ?>" onkeyup="hitung_kirim(<?= $i ?>);" onchange="hitung_kirim(<?= $i ?>);">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="e_remark_item<?= $i ?>" name="e_remark_item<?= $i ?>" value="<?= $item->e_remark ?>">

                                            <!-- PER HIDDEN AN DUNIAWI -->
                                            <input type="hidden" id="id_item<?= $i ?>" name="id_item<?= $i ?>" value="<?= $item->id ?>">
                                            <input type="hidden" id="v_set<?= $i ?>" name="v_set<?= $i ?>" value="<?= $item->v_set ?>">
                                            <input type="hidden" id="n_quantity_before<?= $i ?>" value="<?= $item->n_quantity_retur ?>">
                                            <input type="hidden" id="n_quantity_gelaran_before<?= $i ?>" name="n_quantity_gelaran_before<?= $i ?>" value="<?= $item->n_quantity_gelaran_retur ?>" onkeyup="hitung_kirim(<?= $i ?>);" onchange="hitung_kirim(<?= $i ?>);">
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

        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0);
        showCalendar2('.tgl');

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

        /*----------  UPDATE NO DOKUMEN SAAT TANGGAL DOKUMEN DAN BAGIAN PEMBUAT DIRUBAH  ----------*/
        $('#d_document, #i_bagian').change(function(event) {
            number();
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
                        swal("Maaf", "Data Gagal Disimpan :(", "error");
                    }
                });
            });
            // }
        }
        return false;
    });

    function hitung_kirim(i) {
        let n_quantity_retur = parseFloat($(`#n_quantity_retur${i}`).val()) || 0;
        let n_quantity = parseFloat($(`#n_quantity${i}`).val()) || 0;

        if (n_quantity_retur > n_quantity) {
            swal('Maaf :(', 'Quantity Retur Tidak Boleh Melebihi Quantity Tersedia', 'error');
            $(`#n_quantity_retur${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran_retur${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_gelar = $(`#n_quantity_gelaran_retur${i}`).val();
            let n_qty = n_gelar * v_gelar;
            $(`#n_quantity_retur${i}`).val(n_qty.toFixed(3));
        }
    }

    function hitung_gelar(i) {
        let n_quantity_retur = parseFloat($(`#n_quantity_retur${i}`).val()) || 0;
        let n_quantity = parseFloat($(`#n_quantity${i}`).val()) || 0;

        if (n_quantity_retur > n_quantity) {
            swal('Maaf :(', 'Quantity Retur Tidak Boleh Melebihi Quantity Tersedia', 'error');
            $(`#n_quantity_retur${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran_retur${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_quantity = $(`#n_quantity_retur${i}`).val();
            let n_qty = n_quantity / v_gelar;
            $(`#n_quantity_gelaran_retur${i}`).val(n_qty);
        }
    }
</script>