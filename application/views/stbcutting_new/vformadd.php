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
                                <select name="i_bagian" id="i_bagian" required="" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian->result() as $key) { ?>
                                            <option value="<?= trim($key->i_bagian); ?>"><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="text" name="i_document" required="" id="i_stb_sj" readonly="" autocomplete="off" onkeyup="gede(this);" class="form-control input-sm" value="">
                                </div>
                                <input type="hidden" id="id" name="id" value="">
                            </div>
                            <div class="col-sm-4">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= date('d-m-Y'); ?>" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <label class="col-md-4">Tujuan</label>
                            <label class="col-md-4">Bagian Tujuan</label>
                            <label class="col-md-4">Jenis Barang Keluar</label>

                            <div class="col-md-4">
                                <input type="hidden" name="id_company_tujuan" id="id_company_tujuan" value="<?= $company->id; ?>">
                                <input type="text" class="form-control input-sm" value="<?= $company->name; ?>" readonly>
                            </div>

                            <div class="col-md-4">
                                <select name="i_bagian_tujuan" id="i_bagian_tujuan" required="" class="form-control select2">
                                    <?php if ($bagian_tujuan) {
                                        foreach ($bagian_tujuan->result() as $key) { ?>
                                            <option value="<?= $key->i_bagian; ?>"><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <select name="id_jenis_barang_keluar" id="id_jenis_barang_keluar" required="" class="form-control select2">
                                    <?php if ($jenis) {
                                        foreach ($jenis->result() as $key) { ?>
                                            <option value="<?= $key->id; ?>"><?= $key->e_jenis_name; ?></option>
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
                                        <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">&nbsp;</div>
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
    <div class="white-box">
        <div class="row">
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
                        $d = 0;
                        $group = "";
                        if ($data_detail->num_rows() > 0) {
                            foreach ($data_detail->result() as $key) {
                                $i++;
                                if ($group != $key->i_document . $key->id_product_wip . $key->id_material) {
                                    $d++; ?>
                                    <tr class="table-active">
                                        <td class="text-center">
                                            <i class="fa fa-check-square-o fa-lg text-success"></i>
                                        </td>

                                        <td class="text-center">
                                            <a href="#" class="btn-detail" data-row-id="<?= $d ?>">
                                                <i class="fa fa-lg fa-eye"></i>
                                            </a>

                                            <!-- HIDDEN MODAL DUNIAWI -->
                                            <input class="form-control input-sm" readonly type="hidden" id="i_product_wip<?= $d ?>" value="<?= $key->i_product_wip ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="e_product_wipname<?= $d ?>" value="<?= $key->e_product_wipname ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="e_color_name<?= $d ?>" value="<?= $key->e_color_name ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="e_size_name<?= $d ?>" value="<?= $key->e_size_name ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="n_quantity_product<?= $d ?>" value="<?= formatRoundOrInt($key->n_quantity_product, 2) ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="i_document_realisasi<?= $d ?>" value="<?= $key->i_document ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="d_realisasi<?= $d ?>" value="<?= $key->d_realisasi ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="n_quantity_realisasi<?= $d ?>" value="<?= $key->n_quantity_realisasi ?>">
                                            <input class="form-control input-sm" readonly type="hidden" id="n_quantity_gelaran_realisasi<?= $d ?>" value="<?= $key->n_quantity_gelaran_realisasi ?>">
                                        </td>

                                        <td colspan="1">WIP : <?= $key->i_product_wip; ?></td>
                                        <td colspan="5" class="text-left"><?= $key->e_product_wipname . ' - ' . $key->e_color_name . ' - ' . $key->e_size_name ?></td>
                                        <td><input type="number" value="0" class="form-control text-right input-sm" placeholder="Input number" onkeyup="ngetang('<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>',this.value);" onchange="ngetang('<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>',this.value);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                                        <td colspan="2" class="text-right text-secondary"><small>Realisasi: <?= $key->i_document . ' - ' . $key->d_realisasi ?></small></td>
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
                                        <input type="hidden" value="<?= $key->id; ?>" name="id_realisasi_item<?= $i; ?>">
                                        <input type="hidden" value="<?= $key->id_panel_item; ?>" name="id_panel_item<?= $i; ?>">
                                        <?= $key->bagian_panel; ?>
                                    </td>
                                    <td>
                                        <input type="hidden" value="<?= $key->n_qty_penyusun; ?>" id="n_qty_penyusun<?= $i; ?>_<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>">
                                        <?= $key->n_qty_penyusun; ?>
                                    </td>
                                    <td class="text-right">
                                        <input type="hidden" value="<?= $key->qty_panel; ?>" id="qty_panel<?= $i; ?>_<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>">
                                        <?= formatRoundOrInt($key->qty_panel, 2); ?>
                                    </td>
                                    <td class="table-danger">
                                        <input class="form-control input-sm text-right n_quantity_material" type="text" id="n_quantity<?= $i; ?>_<?= $key->i_document . $key->id_product_wip . $key->id_material; ?>" name="n_quantity<?= $i ?>" value="0"
                                            onblur="if(this.value==''){this.value='0';}"
                                            onfocus="if(this.value=='0'){this.value='';}">
                                    </td>
                                    <td class="table-danger">
                                        <input class="form-control input-sm" type="text" id="e_remark_item<?= $i ?>" name="e_remark_item<?= $i ?>"
                                            value="">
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
                            <th width="25%">Tanggal Realisasi</th>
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
        number();
        $('.select2').select2({
            width: "100%",
        });
        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        showCalendar2('.tgl', 0, 0, <?= date_closing($folder) ?>);


        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        /*----------  UPDATE NO DOKUMEN SAAT TANGGAL DOKUMEN DAN BAGIAN PEMBUAT DIRUBAH  ----------*/
        $('#i_bagian').on('change', number);
        $('#d_document').on('change', number);
        $('#id_jenis_barang_keluar').on('change', number);


        /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
        $("#submit").click(function(event) {
            var valid = $("#cekinputan").valid();
            if (valid) {
                ada = false;
                /* if ($('#jml').val() == 0) {
                    swal('Isi item minimal 1!');
                    return false;
                } else { */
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
                        swal_save()
                    });
                } else {
                    swal_save()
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

    function swal_save() {
        return swal({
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
    }

    /*----------  NOMOR DOKUMEN  ----------*/
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_document').val(),
                'i_bagian': $('#i_bagian').val(),
                'id_company_tujuan': $('#id_company_tujuan').val(),
                'id_jenis_barang_keluar': $('#id_jenis_barang_keluar').val()
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_stb_sj').val(data);
            },
            error: function() {
                swal('Error :(');
            }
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