<style type="text/css">
    .is-invalid {
        border: 2px solid red !important;
        background-color: #ffe5e5;
    }
</style>
<form class="form-horizontal">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                        onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Gudang Pembuat</label>
                            <label class="col-md-3">Gudang Realisasi</label>
                            <label class="col-md-2">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-2">Jenis Jasa</label>
                            <div class="col-sm-3">
                                <input type="hidden" id="id_sj" name="id" value="<?= $id; ?>" readonly="" class="form-control input-sm">
                                <input type="hidden" id="idspj" name="idspj" value="<?= @$data->id_document_reff; ?>" readonly="" class="form-control input-sm">
                                <input type="text" readonly class="form-control input-sm" value="<?= @$data->e_bagian_name; ?>">

                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly class="form-control input-sm" value="<?= @$data->e_bagian_realisasi_name; ?>">
                            </div>
                            <div class="col-sm-2">
                                <div class="input-group">
                                    <input type="text" readonly="" name="idocument" class="form-control input-sm" value="<?= @$data->i_document; ?>">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" class="form-control input-sm date" readonly value="<?= @$data->d_document; ?>">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->e_type_makloon_name; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Customer</label>
                            <label class="col-md-3">Nomor/Tanggal Referensi SPJ</label>
                            <label class="col-md-3">Nomor Referensi OM / SJ</label>
                            <label class="col-md-3">Tanggal Referensi</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm" readonly value="<?= @$data->e_customer_name; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->i_document_spj . " / " . @$data->d_document_spj; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->i_referensi_om . " / " . @$data->i_referensi_sj; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->d_referensi_om; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea class="form-control" name="e_remark_head"><?= @$data->e_remark; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-3">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                </div>
                            <?php } ?>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            </div>
                            <?php if ($data->i_status == '1') { ?>
                                <div class="col-sm-3">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" disabled class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col-sm-3">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <h3 class="box-title m-b-0">Detail Barang</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table table-sm color-table nowrap success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%">No</th>
                                <th class="text-center">Kode</th>
                                <th class="text-center">Nama Barang</th>
                                <th class="text-center">Warna</th>
                                <th class="text-center">Size</th>
                                <th class="text-center">Qty Order</th>
                                <th class="text-center">Qty Sisa</th>
                                <th class="text-center">Qty Stock</th>
                                <th class="text-center" width="10%">Qty Realisasi</th>
                                <th class="text-center">Keterangan</th>
                                <th class="text-center" width="3%"><input type="checkbox" class="form-control input-sm" id="check_All" name="check_All"></th>
                            </tr>
                        </thead>
                        <tbody class="font12">
                            <?php
                            $total_qty = 0;
                            $total_sisa = 0;
                            $total_stock = 0;
                            $total_realisasi = 0;
                            foreach ($datadetail as $key) {
                                $i++;
                                $total_qty += $key->n_quantity;
                                $total_sisa += $key->n_quantity_sisa;
                                $total_stock += $key->n_quantity_stock;
                                $total_realisasi += $key->n_quantity_realisasi; ?>
                                <tr>
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                        <input type="hidden" id="id_sj_item_<?= $i; ?>" name="id_sj_item_<?= $i; ?>" value="<?= $key->id_item; ?>">
                                    </td>
                                    <td><?= $key->i_product_jasa; ?></td>
                                    <td><?= $key->e_product_jasa_name; ?></td>
                                    <td><?= $key->e_color_name; ?></td>
                                    <td><?= $key->e_size_remark ?></td>
                                    <td class="text-right">
                                        <?= $key->n_quantity; ?>
                                        <input type="hidden" id="n_quantity_order_<?= $i; ?>" name="n_quantity_order_<?= $i; ?>" value="<?= $key->n_quantity; ?>">
                                    </td>
                                    <td class="text-right">
                                        <?= $key->n_quantity_sisa; ?>
                                    </td>
                                    <td class="text-right">
                                        <?= $key->n_quantity_stock; ?>
                                        <input type="hidden" id="n_quantity_stock_<?= $i; ?>" name="n_quantity_stock_<?= $i; ?>" value="<?= $key->n_quantity_stock; ?>">
                                    </td>
                                    <td class="text-right">
                                        <input autocomplete="off" onkeyup="angkahungkul(this);" onfocus="if($(this).val() == '0'){ $(this).val('');}" onblur="if($(this).val() == ''){ $(this).val('0');}" type="text" class="form-control input-sm text-right" id="n_quantity_realisasi_<?= $i; ?>" name="n_quantity_realisasi_<?= $i; ?>" value="<?= $key->n_quantity_realisasi; ?>">
                                    </td>
                                    <td><input type="text" class="form-control input-sm" id="e_remark_item_<?= $i; ?>" name="e_remark_item_<?= $i; ?>" value="<?= $key->e_remark; ?>"></td>
                                    <td><input type="checkbox" class="form-control input-sm cekbok" id="check_<?= $i; ?>" name="check_<?= $i; ?>" <?= ($key->n_quantity_realisasi > 0) ? 'checked' : ''; ?>></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot class="bold">
                            <tr>
                                <th class="text-right" colspan="5">Total Qty :</th>
                                <th class="text-right"><?= number_format($total_qty); ?></th>
                                <th class="text-right"><?= number_format($total_sisa); ?></th>
                                <th class="text-right"><?= number_format($total_stock); ?></th>
                                <th class="text-right t_realisasi"><?= number_format($total_realisasi); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#send').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id_sj').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id_sj').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id_sj').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        // Klik header checkbox
        $("#check_All").on("change", function() {
            if ($(this).is(":checked")) {
                $(".cekbok").each(function() {
                    let id = $(this).attr("id").split("_")[1];
                    let qty = parseFloat($("#n_quantity_realisasi_" + id).val()) || 0;

                    if (qty > 0) {
                        $(this).prop("checked", true);
                    } else {
                        $(this).prop("checked", false);
                    }
                });
            } else {
                $(".cekbok").prop("checked", false);
            }
        });

        // Klik item checkbox → update header
        $(".cekbok").on("change", function() {
            validasi_checkbox();
            updateHeaderCheck();
        });

        function validasi_checkbox() {
            $(".cekbok").each(function() {
                let id = $(this).attr("id").split("_")[1];
                let qty = parseFloat($("#n_quantity_realisasi_" + id).val()) || 0;

                // Jika qty = 0 → uncheck
                if (qty === 0) {
                    $(this).prop("checked", false);
                }
            });
        }

        // Validasi input qty realisasi
        $("input[id^='n_quantity_realisasi_']").on("input", function() {
            let id = $(this).attr("id").split("_")[3];

            // Ambil nilai stok & order
            let stok = parseFloat($("#n_quantity_stock_" + id).val()) || 0;
            let order = parseFloat($("#n_quantity_order_" + id).val()) || 0;

            // Ambil nilai input (ganti koma → titik)
            let val = $(this).val();
            val = parseFloat(val) || 0;

            // Tentukan batas maksimum
            let maxAllowed;
            if (stok < order) {
                maxAllowed = stok;
            } else {
                maxAllowed = order;
            }



            // Jika melebihi batas → paksa jadi maxAllowed
            if (val > maxAllowed) {
                console.log(maxAllowed);
                $(this).val(maxAllowed);
                flashError($(this));
                val = maxAllowed;
            }

            // Update checkbox sesuai qty
            if (val === 0) {
                $("#check_" + id).prop("checked", false);
            } else {
                $("#check_" + id).prop("checked", true);
            }

            // Update total realisasi di footer
            updateTotalRealisasi();

            // Update header checkbox
            updateHeaderCheck();
        });

        // Set kondisi awal saat halaman load
        updateHeaderCheck();
        updateTotalRealisasi();

        /*----------  VALIDASI UPDATE DATA  ----------*/
        $("#submit").click(function(event) {
            event.preventDefault();

            // ✅ Cek minimal 1 checkbox tercentang
            let checked = $(".cekbok:checked").length;
            if (checked === 0) {
                swal("Validasi Gagal", "Minimal 1 item harus dipilih!", "warning");
                return false;
            }

            // ✅ Cek total realisasi > 0
            let totalRealisasi = 0;
            $("input[id^='n_quantity_realisasi_']").each(function() {
                let val = parseFloat($(this).val()) || 0;
                totalRealisasi += val;
            });
            if (totalRealisasi <= 0) {
                swal("Validasi Gagal", "Total qty realisasi harus lebih besar dari 0!", "warning");
                return false;
            }

            // ✅ Jika lolos validasi → tampilkan swal konfirmasi
            swal({
                title: "Update Data Ini?",
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "LightSeaGreen",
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
                            swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                            $("input, select, #submit, #addrow").attr("disabled", true);
                            $("#send").attr("disabled", false);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diupdate :(", "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Diupdate :(", "error");
                    }
                });
            });
        });

    });

    // Fungsi update header checkbox
    function updateHeaderCheck() {
        let total = $(".cekbok").length;
        let checked = $(".cekbok:checked").length;
        $("#check_All").prop("checked", total > 0 && total === checked);
    }

    // Fungsi update total realisasi di footer
    function updateTotalRealisasi() {
        let total = 0;
        $("input[id^='n_quantity_realisasi_']").each(function() {
            let val = parseFloat($(this).val()) || 0;
            total += val;
        });
        $(".t_realisasi").text(total.toLocaleString("id-ID"));
    }

    // Fungsi highlight merah jika error
    function flashError(el) {
        el.addClass("is-invalid");
        setTimeout(function() {
            el.removeClass("is-invalid");
        }, 1500);
    }
</script>