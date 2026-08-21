<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-plus mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-4">Bagian Pembuat</label>
                            <label class="col-md-4">Nomor Dokumen</label>
                            <label class="col-md-4">Tanggal Dokumen</label>

                            <div class="col-sm-4">
                                <input type="text" readonly class="form-control input-sm" value="<?= $data->e_bagian_name ?>">
                            </div>
                            <div class="col-sm-4">
                                <input type="text" readonly class="form-control input-sm" name="i_document" value="<?= $data->i_document ?>">
                                <input type="hidden" id="id" name="id" value="<?= $data->id ?>">
                            </div>
                            <div class="col-sm-4">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= formatdmY($data->d_document); ?>" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <label class="col-md-4">Tujuan</label>
                            <label class="col-md-4">Bagian Tujuan</label>
                            <label class="col-md-4">Jenis Barang Keluar</label>

                            <div class="col-md-4">
                                <input type="text" class="form-control input-sm" value="<?= $data->company_tujuan; ?>" readonly>
                            </div>

                            <div class="col-md-4">
                                <select name="i_bagian_tujuan" id="i_bagian_tujuan" required="" class="form-control select2">
                                    <?php if ($bagian_tujuan) {
                                        foreach ($bagian_tujuan->result() as $key) { ?>
                                            <option value="<?= $key->i_bagian; ?>" <?php if ($key->i_bagian == $data->i_bagian_tujuan) { ?> selected <?php } ?>><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <select name="id_jenis_barang_keluar" id="id_jenis_barang_keluar" required="" class="form-control select2">
                                    <?php if ($jenis) {
                                        foreach ($jenis->result() as $key) { ?>
                                            <option value="<?= $key->id; ?>" <?php if ($key->id == $data->id_jenis_barang_keluar) { ?> selected <?php } ?>><?= $key->e_jenis_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <label class="col-md-6">Keterangan</label>
                            <label class="col-md-6">&nbsp;</label>

                            <div class="col-md-6">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">&nbsp;</div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                                <?php } ?>
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                                <?php if ($data->i_status == '1') { ?>
                                    <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                                    <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash mr-2 fa-lg"></i>Delete</button>
                                <?php } elseif ($data->i_status == '2') { ?>
                                    <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh mr-2 fa-lg"></i>Cancel</button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box">
        <div class="row">

            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Detail</th>
                                <th>Kode <br> Material</th>
                                <th>Nama Material</th>
                                <th>Satuan</th>
                                <th>P.Gelar</th>
                                <th>Bagian Panel</th>
                                <th>Qty <br> Penyusun</th>
                                <th>Qty Panel<br> Pcs</th>
                                <th>Qty <br> Kirim</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $group = "";
                            if ($data_detail->num_rows() > 0) {
                                foreach ($data_detail->result() as $key) {
                                    $i++;
                                    if ($group != $key->i_document . $key->id_product_wip . $key->id_material) {; ?>
                                        <tr class="table-active">
                                            <td class="text-center">
                                                <i class="fa fa-check-square-o fa-lg text-success"></i>
                                            </td>

                                            <td class="text-center">
                                                <a href="#" class="btn-detail" data-row-id="<?= $i ?>">
                                                    <i class="fa fa-lg fa-eye"></i>
                                                </a>

                                                <!-- HIDDEN MODAL DUNIAWI -->
                                                <input class="form-control input-sm" readonly type="hidden" id="i_product_wip<?= $i ?>" value="<?= $key->i_product_wip ?>">
                                                <input class="form-control input-sm" readonly type="hidden" id="e_product_wipname<?= $i ?>" value="<?= $key->e_product_wipname ?>">
                                                <input class="form-control input-sm" readonly type="hidden" id="e_color_name<?= $i ?>" value="<?= $key->e_color_name ?>">
                                                <input class="form-control input-sm" readonly type="hidden" id="e_size_name<?= $i ?>" value="<?= $key->e_size_name ?>">
                                                <input class="form-control input-sm" readonly type="hidden" id="n_quantity_product<?= $i ?>" value="<?= formatRoundOrInt($key->n_quantity_product, 2) ?>">
                                                <input class="form-control input-sm" readonly type="hidden" id="i_document_realisasi<?= $i ?>" value="<?= $key->i_document ?>">
                                                <input class="form-control input-sm" readonly type="hidden" id="d_realisasi<?= $i ?>" value="<?= $key->d_realisasi ?>">
                                                <input class="form-control input-sm" readonly type="hidden" id="n_quantity_realisasi<?= $i ?>" value="<?= $key->n_quantity_realisasi ?>">
                                                <input class="form-control input-sm" readonly type="hidden" id="n_quantity_gelaran_realisasi<?= $i ?>" value="<?= $key->n_quantity_gelaran_realisasi ?>">
                                            </td>

                                            <td colspan="2">WIP : <?= $key->i_product_wip; ?></td>
                                            <td colspan="5"><?= $key->e_product_wipname . ' ~ ' . $key->e_size_name ?></td>
                                            <td><input type="number" value="0" class="form-control text-right input-sm" placeholder="Input number" onkeyup="ngetang('<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>',this.value);" onchange="ngetang('<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>',this.value);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                                            <td></td>
                                        </tr>
                                    <?php }
                                    $group = $key->i_document . $key->id_product_wip . $key->id_material;
                                    ?>
                                    <tr>
                                        <td class="text-center middle"><b><?= $i; ?></b></td>
                                        <td>&nbsp;</td>
                                        <td><?= $key->i_material; ?></td>
                                        <td><?= $key->e_material_name; ?></td>
                                        <td><?= $key->e_satuan_name; ?></td>
                                        <td class="text-right"><?= $key->v_gelar; ?></td>
                                        <td>
                                            <input type="hidden" value="<?= $key->id_realisasi_item; ?>" name="id_realisasi_item<?= $i; ?>">
                                            <input type="hidden" value="<?= $key->id_panel_item; ?>" name="id_panel_item<?= $i; ?>">
                                            <input type="hidden" value="<?= $key->id_item; ?>" name="id_item<?= $i; ?>">
                                            <?= $key->bagian_panel; ?>
                                        </td>
                                        <td class="text-center">
                                            <input type="hidden" value="<?= $key->n_qty_penyusun; ?>" id="n_qty_penyusun<?= $i; ?>_<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>">
                                            <?= $key->n_qty_penyusun; ?>
                                        </td>
                                        <td class="text-right">
                                            <input type="hidden" value="<?= $key->qty_panel; ?>" id="qty_panel<?= $i; ?>_<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>">
                                            <?= $key->qty_panel; ?>
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm n_quantity_material text-right" type="text" id="n_quantity<?= $i; ?>_<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>" name="n_quantity<?= $i ?>" value="<?= $key->n_quantity ?>"
                                                onblur="if(this.value==''){this.value='0';}"
                                                onfocus="if(this.value=='0'){this.value='';}">
                                        </td>
                                        <td class="table-danger">
                                            <input class="form-control input-sm" type="text" id="e_remark_item<?= $i ?>" name="e_remark_item<?= $i ?>"
                                                value="<?= $key->e_remark ?>">
                                        </td>
                                    </tr>
                            <?php }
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
                <h4 class="modal-title" style="text-align:center;"><b>Detail Product & Realisasi</b></h4>
            </div>
            <div class="modal-body">
                <h4 class="modal-title" style="text-align:center;"><b>Product</b></h4>
                <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th width="20%">Kode <br> Product</th>
                            <th width="50%">Nama Product</th>
                            <th width="10%">Warna</th>
                            <th width="10%">Size</th>
                            <th width="10%">Qty <br> Product</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input class="form-control input-sm" readonly type="text" id="i_product_wip_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="e_product_wipname_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="e_color_name_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="e_size_name_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="n_quantity_product_modal"></td>
                        </tr>
                    </tbody>
                </table>

                <h4 class="modal-title" style="text-align:center;"><b>Realisasi</b></h4>
                <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th width="25%">Kode Dokumen</th>
                            <th width="25%">Tanggal Document</th>
                            <th width="25%">Quantity Realisasi</th>
                            <th width="25%">Quantity Gelaran Realisasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input class="form-control input-sm" readonly type="text" id="i_document_realisasi_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="d_realisasi_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="n_quantity_realisasi_modal"></td>
                            <td><input class="form-control input-sm" readonly type="text" id="n_quantity_gelaran_realisasi_modal"></td>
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
        fixedtable($('#sitable'));
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        $('.select2').select2({
            width: "100%",
        });

        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);


        /*----------  UPDATE STATUS DOKUMEN ----------*/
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
        $('#i_bagian, #d_document').change(function(event) {
            number();
        });

        /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
        $("#submit").click(function(event) {
            var valid = $("#cekinputan").valid();
            if (valid) {
                let adaMaterialKosong = [];
                $(`.n_quantity_material`).each(function(index, val) {
                    if (parseFloat($(this).val()) == 0) {
                        adaMaterialKosong.push(`${$(this).closest(`tr`).find(`td:nth-child(3)`).text().trim()} - ${$(this).closest(`tr`).find(`td:nth-child(7)`).text().trim()}`);
                    }
                });
                if (adaMaterialKosong.length > 0) {
                    swal({
                        title: "Perhatian",
                        text: `Data material ada yang kosong : \n ${adaMaterialKosong.join('\n')}`,
                        type: "warning",
                        confirmButtonColor: "#DD6B55",
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Okay, mengerti!",
                        closeOnConfirm: false
                    }, function() {
                        swal_edit()
                    });
                } else {
                    swal_edit()
                }
            }
            return false;
        });
    });

    /*----------  BUTTON UNTUK MENAMPILKAN MODAL BERDASARKAN BARIS YANG DI KLIK  ----------*/
    $('.btn-detail').click(function() {
        // Mendapatkan ID baris yang diklik
        var rowId = $(this).data('row-id');

        // Mendapatkan data dari baris yang dipilih
        var i_product_wip = $('#i_product_wip' + rowId).val();
        var e_product_wipname = $('#e_product_wipname' + rowId).val();
        var e_color_name = $('#e_color_name' + rowId).val();
        var e_size_name = $('#e_size_name' + rowId).val();
        var n_quantity_product = $('#n_quantity_product' + rowId).val();
        var i_document_realisasi = $('#i_document_realisasi' + rowId).val();
        var d_realisasi = $('#d_realisasi' + rowId).val();
        var n_quantity_realisasi = $('#n_quantity_realisasi' + rowId).val();
        var n_quantity_gelaran_realisasi = $('#n_quantity_gelaran_realisasi' + rowId).val();

        $('#i_product_wip_modal').val(i_product_wip);
        $('#e_product_wipname_modal').val(e_product_wipname);
        $('#e_color_name_modal').val(e_color_name);
        $('#e_size_name_modal').val(e_size_name);
        $('#n_quantity_product_modal').val(n_quantity_product);
        $('#i_document_realisasi_modal').val(i_document_realisasi);
        $('#d_realisasi_modal').val(d_realisasi);
        $('#n_quantity_realisasi_modal').val(n_quantity_realisasi);
        $('#n_quantity_gelaran_realisasi_modal').val(n_quantity_gelaran_realisasi);

        // Menampilkan modal
        $('#modalDetail').modal('show');
    });

    function swal_edit() {
        return swal({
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

    function ngetang(kode, value) {
        let isError = false;
        /* alert(kode);
        alert(value); */
        for (let i = 1; i <= $('#jml').val(); i++) {
            let quantityItemPanel = parseFloat($('#n_qty_penyusun' + i + '_' + kode).val()) * parseFloat(value);
            if (isNaN(quantityItemPanel)) {
                quantityItemPanel = 0;
            }
            /* validasi quantity panel */
            let qtyPanelMax = parseFloat($('#qty_panel' + i + '_' + kode).val());
            if (quantityItemPanel > qtyPanelMax) {
                quantityItemPanel = qtyPanelMax;
                swal('error', 'Over quantity');
                isError = true;
            }

            $('#n_quantity' + i + '_' + kode).val(quantityItemPanel);

            if (isError) break;
        }

        if (isError) {
            $(event.target).val(0).trigger('keyup');
        }
    }
</script>