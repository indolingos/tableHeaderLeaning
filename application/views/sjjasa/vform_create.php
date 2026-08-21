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
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                        onclick="show('<?= $folder; ?>/cform/transfer/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Gudang Pembuat</label>
                            <label class="col-md-3">Gudang Realisasai</label>
                            <label class="col-md-3">Nomor Referensi SPJ</label>
                            <label class="col-md-3">Tanggal Referensi SPJ</label>
                            <div class="col-sm-3">
                                <input type="hidden" id="id" name="id" readonly="" class="form-control input-sm">
                                <input type="hidden" id="idspj" name="idspj" value="<?= $id; ?>" readonly="" class="form-control input-sm">
                                <select name="i_bagian" id="i_bagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->i_bagian; ?>">
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select class="form-control select2" id="id_bagian_realisasi" name="id_bagian_realisasi" data-placeholder="Pilih Gudang Realisasi" required>
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->i_document; ?>">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm date" readonly value="<?= @$data->d_document; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Customer</label>
                            <label class="col-md-3">Jenis Jasa</label>
                            <label class="col-md-3">Nomor Referensi OM / SJ</label>
                            <label class="col-md-3">Tanggal Referensi</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm" readonly value="<?= @$data->e_customer_name; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->e_type_makloon_name; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->i_referensi_om . '/' . @$data->i_referensi_sj; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->d_referensi_om; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea class="form-control"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-4">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/transfer/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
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
                            $total_order = 0;
                            $total_qty = 0;
                            $total_stock = 0;
                            $total_realisasi = 0;
                            foreach ($datadetail as $key) {
                                $i++;
                                $total_order += $key->n_quantity;
                                $total_qty += $key->n_quantity_sisa;
                                $total_stock += $key->n_quantity_stock;
                                $total_realisasi += $key->n_quantity_realisasi; ?>
                                <tr>
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                        <input type="hidden" id="id_spj_item_<?= $i; ?>" name="id_spj_item_<?= $i; ?>" value="<?= $key->id; ?>">
                                    </td>
                                    <td><?= $key->i_product_jasa; ?></td>
                                    <td><?= $key->e_product_jasa_name; ?></td>
                                    <td><?= $key->e_color_name; ?></td>
                                    <td><?= $key->e_color_name; ?></td>
                                    <td class="text-right"><?= $key->n_quantity ?></td>
                                    <td class="text-right">
                                        <?= $key->n_quantity_sisa; ?>
                                        <input readonly="" type="hidden" name="item[<?= $i ?>][id_product]" id="id_product<?= $i; ?>" class="form-control input-sm" value="<?= $key->id_product; ?>">
                                        <input readonly="" type="hidden" name="item[<?= $i ?>][e_table_name]" id="e_table_name<?= $i; ?>" class="form-control input-sm" value="<?= $key->e_table_name; ?>">
                                        <input type="hidden" id="n_quantity_order_<?= $i; ?>" name="n_quantity_order_<?= $i; ?>" value="<?= $key->n_quantity_sisa; ?>">
                                    </td>
                                    <td class="text-right">
                                        <span id="stock_display_<?= $i; ?>"><?= $key->n_quantity_stock; ?></span>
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
                                <th class="text-right"><?= number_format($total_order); ?></th>
                                <th class="text-right"><?= number_format($total_qty); ?></th>
                                <th class="text-right t_stock"><?= number_format($total_stock); ?></th>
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
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#id_bagian_realisasi').select2({
            placeholder: 'Pilih Gudang Realisasi',
            width: '100%',
            allowClear: false,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_bagian_realisasi'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        // ✅ Change gudang realisasi → ambil stok baru
        $('#id_bagian_realisasi').on('change', function() {
            let idBagian = $(this).val();
            if (!idBagian) return;

            let idItem = [];
            for (let i = 1; i <= $('#jml').val(); i++) {
                idItem.push($('#id_product' + i).val());
            }

            let idItemStr = idItem.join(","); // hasil: "1,2,3,4"

            $.ajax({
                url: "<?= base_url($folder . '/cform/get_stock_by_gudang'); ?>",
                type: "POST",
                data: {
                    id_bagian: idBagian,
                    d_document: $('#ddocument').val(),
                    id_product: idItemStr,
                    id_spj: $('#idspj').val(),
                },
                dataType: "json",
                success: function(res) {
                    if (res.success) {
                        // Update setiap baris sesuai stok
                        $.each(res.data, function(idProduct, stock) {
                            let row = $("input[name^='item'][value='" + idProduct + "']").closest("tr");

                            // Update kolom Qty Stock + hidden input
                            // Cari ID baris sesuai product
                            let id = row.find("input[id^='n_quantity_stock_']").attr("id").split("_")[3];
                            $("#stock_display_" + id).text(stock);
                            $("#n_quantity_stock_" + id).val(stock);

                            // --- Update qty realisasi otomatis sesuai kondisi ---
                            let order = parseFloat(row.find("input[id^='n_quantity_order_']").val()) || 0;
                            let realisasiInput = row.find("input[id^='n_quantity_realisasi_']");

                            let realisasi = 0;
                            if (stock >= order) {
                                realisasi = order;
                            } else if (stock > 0 && stock < order) {
                                realisasi = stock;
                            } else {
                                realisasi = 0;
                            }
                            realisasiInput.val(realisasi);

                            // --- Update checkbox otomatis ---
                            row.find("input[id^='check_']").prop("checked", realisasi > 0);
                        });

                        // ✅ Update total realisasi + header checkbox
                        updateTotalStock();
                        updateTotalRealisasi();
                        updateHeaderCheck();

                        // swal("Sukses", "Stok berhasil di-update berdasarkan gudang terpilih", "success");
                    } else {
                        swal("Gagal", "Tidak ada data stok ditemukan!", "warning");
                    }
                },
                error: function() {
                    swal("Error", "Gagal ambil data stok", "error");
                }
            });
        });

        // Klik header checkbox
        $("#check_All").on("change", function() {
            if ($(this).is(":checked")) {
                $(".cekbok").each(function() {
                    let id = $(this).attr("id").split("_")[1];
                    let qty = parseFloat($("#n_quantity_realisasi_" + id).val()) || 0;
                    $(this).prop("checked", qty > 0);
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

            let stok = parseFloat($("#n_quantity_stock_" + id).val()) || 0;
            let order = parseFloat($("#n_quantity_order_" + id).val()) || 0;

            let val = parseFloat($(this).val()) || 0;

            let maxAllowed = Math.min(stok, order);

            if (val > maxAllowed) {
                $(this).val(maxAllowed);
                flashError($(this));
                val = maxAllowed;
            }

            if (val === 0) {
                $("#check_" + id).prop("checked", false);
            } else {
                $("#check_" + id).prop("checked", true);
            }

            updateTotalRealisasi();
            updateHeaderCheck();
        });

        // Set kondisi awal saat halaman load
        updateHeaderCheck();
        updateTotalRealisasi();

        /*----------  VALIDASI UPDATE DATA  ----------*/
        $("#submit").click(function(event) {
            event.preventDefault();

            if ($('#id_bagian_realisasi').val() == '') {
                swal("Maaf", 'Gudang Realisasi belum dipilih!', 'warning');
                return false;
            }

            let checked = $(".cekbok:checked").length;
            if (checked === 0) {
                swal("Validasi Gagal", "Minimal 1 item harus dipilih!", "warning");
                return false;
            }

            let totalRealisasi = 0;
            $("input[id^='n_quantity_realisasi_']").each(function() {
                totalRealisasi += parseFloat($(this).val()) || 0;
            });
            if (totalRealisasi <= 0) {
                swal("Validasi Gagal", "Total qty realisasi harus lebih besar dari 0!", "warning");
                return false;
            }

            swal({
                title: "Simpan Data Ini?",
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "LightSeaGreen",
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
                            swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Disimpan :)", "success");
                            $("input, select, #submit, #addrow").attr("disabled", true);
                            $("#send").attr("disabled", false);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Disimpan :(", "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Disimpan :(", "error");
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
            total += parseFloat($(this).val()) || 0;
        });
        $(".t_realisasi").text(total.toLocaleString("id-ID"));
    }

    // Fungsi update total realisasi di footer
    function updateTotalStock() {
        let total = 0;
        $("input[id^='n_quantity_stock_']").each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        $(".t_stock").text(total.toLocaleString("id-ID"));
    }

    // Fungsi highlight merah jika error
    function flashError(el) {
        el.addClass("is-invalid");
        setTimeout(function() {
            el.removeClass("is-invalid");
        }, 1500);
    }
</script>