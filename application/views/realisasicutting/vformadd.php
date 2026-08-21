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
                            <input type="hidden" name="id" id="id" class="form-control input-sm" value="" readonly>

                            <div class="col-sm-3">
                                <select name="i_bagian" id="i_bagian" required="" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian->result() as $key) { ?>
                                            <option value="<?= trim($key->i_bagian); ?>"><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>

                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="i_document" required="" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" class="form-control input-sm" value="">
                                </div>
                            </div>

                            <div class="col-sm-2">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= date('d-m-Y'); ?>" readonly>
                            </div>

                            <div class="col-sm-4">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"></textarea>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm-4">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-lg fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" disabled="true" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-lg fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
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
                                <th class="text-center" width="3%">Detail <br>Product</th>
                                <th class="text-center" width="3%">PT/CV</th>
                                <th width="5%">Material</th>
                                <th width="15%">Nama Material</th>
                                <th width="5%">Satuan</th>
                                <th width="5%">P.Gelar</th>
                                <th class="text-center" width="5%">Qty <br> Schedule</th>
                                <th class="text-center" width="5%">Gelaran <br>Schedule</th>
                                <th width="5%">Qty <br>Realisasi</th>
                                <th class="text-center" width="5%">Gelaran <br> Realisasi</th>
                                <th class="text-center" width="6%">Tgl <br> Realisasi</th>
                                <th width="5%">Jam</th>
                                <th width="6%">PIC Gelar</th>
                                <th width="6%">PIC Set</th>
                                <th width="13%">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0;
                            if ($datadetail->num_rows() > 0) {
                                foreach ($datadetail->result() as $item) { ?>
                                    <tr>
                                        <td class="text-center"><?= $i + 1; ?></td>
                                        <td class="text-center">
                                            <a href="#" class="btn-detail" data-row-id="<?= $i ?>">
                                                <i class="fa fa-lg fa-eye"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" id="company<?= $i ?>" name="company<?= $i ?>" value="<?= $item->company ?>">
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
                                            <input class="form-control input-sm" type="text" readonly id="n_quantity_schedule<?= $i ?>" name="n_quantity_schedule<?= $i ?>" value="<?= $item->n_quantity ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" type="text" readonly id="n_quantity_gelar_schedule<?= $i ?>" name="n_quantity_gelar_schedule<?= $i ?>" value="<?= $item->n_quantity_gelaran ?>">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="n_quantity_realisasi<?= $i ?>" name="n_quantity_realisasi<?= $i ?>" value="<?= $item->n_quantity ?>" onkeyup="hitung_gelar(<?= $i ?>);" onchange="hitung_gelar(<?= $i ?>);">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="n_quantity_gelaran_realisasi<?= $i ?>" name="n_quantity_gelaran_realisasi<?= $i ?>" value="<?= $item->n_quantity_gelaran ?>" onkeyup="hitung_kirim(<?= $i ?>);" onchange="hitung_kirim(<?= $i ?>);">
                                        </td>
                                        <td class="table-danger">
                                            <input readonly value="<?= date('d-m-Y', strtotime($item->d_schedule)) ?>" type="text" class="form-control tgl input-sm" name="d_realisasi<?= $i; ?>" id="d_realisasi<?= $i; ?>"/>
                                        </td>
                                        <td class="table-danger">
                                            <input type="time" id="input-pickuptime" min="00:00" max="23:59" value="08:00" required class="form-control input-sm" name="jam<?= $i; ?>" id="jam<?= $i; ?>"/>
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="e_pic_gelar<?= $i ?>" name="e_pic_gelar<?= $i ?>">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="e_pic_set<?= $i ?>" name="e_pic_set<?= $i ?>">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="e_remark_item<?= $i ?>" name="e_remark_item<?= $i ?>" value="<?= $item->e_remark ?>">

                                            <!-- HIDDEN MODAL DUNIAWI -->
                                            <input class="form-control input-sm" readonly type="hidden" id="i_document_schedule<?= $i ?>" value="<?= $item->i_document_schedule ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="d_schedule<?= $i ?>" value="<?= $item->d_schedule ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="i_product_wip<?= $i ?>" name="i_product_wip<?= $i ?>" value="<?= $item->i_product_wip ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="e_product_wipname<?= $i ?>" name="e_product_wipname<?= $i ?>" value="<?= $item->e_product_wipname ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="e_color_name<?= $i ?>" name="e_color_name<?= $i ?>" value="<?= $item->e_color_name ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="e_size_name<?= $i ?>" name="e_size_name<?= $i ?>" value="<?= $item->e_size_name ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="n_quantity_product<?= $i ?>" name="n_quantity_product<?= $i ?>" value="<?= $item->n_quantity_product ?>">


                                            <!-- PER HIDDEN AN POST DUNIAWI -->
                                            <input type="hidden" id="id_company_referensi<?= $i ?>" name="id_company_referensi<?= $i ?>" value="<?= $item->id_company_referensi ?>">
                                            <input type="hidden" id="id_schedule_cutting_item<?= $i ?>" name="id_schedule_cutting_item<?= $i ?>" value="<?= $item->id ?>">
                                            <input type="hidden" id="id_product_wip<?= $i ?>" name="id_product_wip<?= $i ?>" value="<?= $item->id_product_wip ?>">
                                            <input type="hidden" id="id_material<?= $i ?>" name="id_material<?= $i ?>" value="<?= $item->id_material ?>">
                                            <input type="hidden" id="v_set<?= $i ?>" name="v_set<?= $i ?>" value="<?= $item->v_set ?>">
                                            <input type="hidden" id="n_quantity_before<?= $i ?>" value="<?= $item->n_quantity ?>">
                                            <input type="hidden" id="n_quantity_gelaran_before<?= $i ?>" name="n_quantity_gelaran_before<?= $i ?>" value="<?= $item->n_quantity_gelaran ?>" onkeyup="hitung_kirim(<?= $i ?>);" onchange="hitung_kirim(<?= $i ?>);">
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

<!-- Modal -->
<div class="modal" id="modalDetail" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Detail Product</b></h4>
            </div>
            <div class="modal-body">
                <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th width="18%">Dokumen <br> Schedule</th>
                            <th width="17%">Tanggal <br> Schedule</th>
                            <th width="7%">Kode <br> Product</th>
                            <th width="26%">Nama Product</th>
                            <th width="15%">Warna</th>
                            <th width="10%">Size</th>
                            <th width="7%">Qty <br> Product</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input class="form-control input-sm" readonly type="text" id="i_document_schedule_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="d_schedule_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="i_product_wip_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="e_product_wipname_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="e_color_name_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="e_size_name_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="n_quantity_product_modal"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/
    $(document).ready(function() {


        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        number();

        $('.select2').select2({
            width: "100%",
        });

        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        showCalendar2('.tgl', null, 0, null, <?= date_closing($folder) ?>);

        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/
        $('#send').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        /*----------  UPDATE NO DOKUMEN SAAT TANGGAL DOKUMEN DAN BAGIAN PEMBUAT DIRUBAH  ----------*/
        $('#d_document, #i_bagian').change(function(event) {
            number();
        });

        /*----------  BUTTON UNTUK MENAMPILKAN MODAL BERDASARKAN BARIS YANG DI KLIK  ----------*/
        $('.btn-detail').click(function() {
            // Mendapatkan ID baris yang diklik
            var rowId = $(this).data('row-id');
            
            // Mendapatkan data dari baris yang dipilih
            var i_document_schedule = $('#i_document_schedule' + rowId).val();
            var d_schedule = $('#d_schedule' + rowId).val();
            var i_product_wip = $('#i_product_wip' + rowId).val();
            var e_product_wipname = $('#e_product_wipname' + rowId).val();
            var e_color_name = $('#e_color_name' + rowId).val();
            var e_size_name = $('#e_size_name' + rowId).val();
            var n_quantity_product = $('#n_quantity_product' + rowId).val();
            
            
            $('#i_document_schedule_modal').val(i_document_schedule);
            $('#d_schedule_modal').val(d_schedule);
            $('#i_product_wip_modal').val(i_product_wip);
            $('#e_product_wipname_modal').val(e_product_wipname);
            $('#e_color_name_modal').val(e_color_name);
            $('#e_size_name_modal').val(e_size_name);
            $('#n_quantity_product_modal').val(n_quantity_product);

            // Menampilkan modal
            $('#modalDetail').modal('show');
        });

        $('.close-modal').on('click', function() {
            $('#modalDetail').modal('hide');
        });
    });

    /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
    $("#submit").click(function(event) {
        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;
            swal({
                title: "Simpan Data Ini?",
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Simpan!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    data: $("form").serialize(),
                    url: '<?= base_url($folder . '/cform/simpan/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data.sukses == true) {
                            $('#id').val(data.id);
                            swal("Sukses!", "No Dokumen : " + data.kode +
                                ", Berhasil Disimpan :)", "success");
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            $("#addrow").attr("disabled", true);
                            $("#send").attr("disabled", false);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode +
                                ", Gagal Disimpan :(", "error");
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

    /*----------  NOMOR DOKUMEN  ----------*/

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
                swal('Error :(');
            }
        });
    }

    function hitung_kirim(i) {
        let n_quantity_realisasi_value = parseFloat($(`#n_quantity_realisasi${i}`).val()) || 0;
        let n_quantity_schedule_value = parseFloat($(`#n_quantity_schedule${i}`).val()) || 0;

        if (n_quantity_realisasi_value > n_quantity_schedule_value) {
            swal('Maaf :(', 'Quantity Schedule Tidak Boleh Melebihi Quantity Terima', 'error');
            $(`#n_quantity_realisasi${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran_realisasi${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_gelar = $(`#n_quantity_gelaran_realisasi${i}`).val();
            let n_qty = n_gelar * v_gelar;
            $(`#n_quantity_realisasi${i}`).val(n_qty.toFixed(3));
        }
    }

    function hitung_gelar(i) {
        let n_quantity_realisasi_value = parseFloat($(`#n_quantity_realisasi${i}`).val()) || 0;
        let n_quantity_schedule_value = parseFloat($(`#n_quantity_schedule${i}`).val()) || 0;

        if (n_quantity_realisasi_value > n_quantity_schedule_value) {
            swal('Maaf :(', 'Quantity Schedule Tidak Boleh Melebihi Quantity Terima', 'error');
            $(`#n_quantity_realisasi${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran_realisasi${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_quantity = $(`#n_quantity_realisasi${i}`).val();
            let n_qty = n_quantity / v_gelar;
            $(`#n_quantity_gelaran_realisasi${i}`).val(n_qty);
        }
    }

</script>