<style>
    .swal-button--confirm {
        background-color: #dd6b55;
        /* confirmButtonColor: "#DD6B55", */
    }

    .sweet-alert button.cancel {
        background-color: #00c292 !important;
    }

    .swal-modal .swal2-close {
        position: absolute;
        top: 0;
        right: 0;
        width: 1.2em;
        height: 1.2em;
        transition: color 0.1s ease-out;
        border: none;
        background: transparent;
        color: #cccccc;
        font-family: serif;
        font-size: 40px;
        cursor: pointer;
    }

    .swal-modal .swal2-close:hover {
        color: #f27474;
    }
</style>

<!-- <form id="submit" method="post" action="<?= $folder; ?>/cform/insertspbnew"> -->
<form id="form" action="" method="post">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Area</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm" value="<?= $data->e_bagian_name; ?>" readonly>
                                <input type="hidden" name="ibagianreff" id="ibagianreff" class="form-control" value="<?= $data->ibagian_reff; ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select class="form-control select2 " disabled>
                                    <option value="<?= $data->id_area; ?>"><?= $data->e_area; ?></option>
                                </select>
                                <input type="hidden" name="iarea" id="iarea" value="<?= $data->id_area ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                    <input type="hidden" name="f_jasa" id="f_jasa" value="<?= @$data->f_jasa ?>">
                                    <input type="text" name="isj" id="isj" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->i_document_cetak; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm" required="" readonly value="<?= $data->d_document; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Kota</label>
                            <label class="col-md-3">Customer</label>
                            <label class="col-md-3">Nomor Referensi</label>
                            <label class="col-md-3">Tanggal Referensi</label>
                            <div class="col-sm-3">
                                <input type="text" id="e_city_name" name="e_city_name" class="form-control input-sm" required="" value="<?= $data->e_city_name; ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select class="form-control select2" disabled>
                                    <option value="<?= $data->id_customer; ?>"><?= $data->e_customer_name; ?></option>
                                </select>
                                <input type="hidden" name="icustomer" id="icustomer" value="<?= $data->id_customer ?>">
                                <input type="hidden" id="ndiskontotal" name="ndiskontotal" class="form-control" value="" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select class="form-control select2" disabled>
                                    <option value="<?= $data->id_document_reff; ?>"><?= $data->i_referensi; ?></option>
                                </select>
                                <input type="hidden" name="ireferensi" id="ireferensi" value="<?= $data->id_document_reff ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_referensi; ?>" readonly>
                                <input type="hidden" id="idkodeharga" name="idkodeharga" class="form-control input-sm" value="<?= $data->id_harga_kode; ?>" readonly>
                                <input type="hidden" id="ejenisspb" name="ejenisspb" class="form-control input-sm" value="<?= $data->e_jenis_spb; ?>" readonly>
                                <!-- hitungan u/ spb baru -->
                                <input type="hidden" id="nkotor" name="nkotor" class="form-control" value="" readonly>
                                <input type="hidden" id="nbersih" name="nbersih" class="form-control" value="" readonly>
                                <input type="hidden" id="vdpp" name="vdpp" class="form-control" value="" readonly>
                                <input type="hidden" id="vppn" name="vppn" class="form-control" value="" readonly>

                                <!-- hitungan u/ spb lama -->
                                <input type="hidden" id="nkotorold" name="nkotorold" class="form-control" value="" readonly>
                                <input type="hidden" id="nbersihold" name="nbersihold" class="form-control" value="" readonly>
                                <input type="hidden" id="vdppold" name="vdppold" class="form-control" value="" readonly>
                                <input type="hidden" id="vppnold" name="vppnold" class="form-control" value="" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-6">Keterangan</label>
                            <label class="col-md-6">Keterangan (RFID)</label>
                            <div class="col-sm-6">
                                <textarea id="eremark" name="eremark" class="form-control" readonly><?= $data->e_remark; ?></textarea>
                            </div>
                            <div class="col-sm-6">
                                <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" readonly><?= $data->e_remark_scan ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto . "', '" . $i_supplier_group; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto . "', '" . $i_supplier_group; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="approve" class="btn btn-success btn-block btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="white-box" id="detail">
                <div class="col-sm-5">
                    <h3 class="box-title m-b-0">Detail Barang</h3>
                    <div class="m-b-0">
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                            <thead>
                                <tr>
                                    <th class="text-center" width="3%;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Warna</th>
                                    <th>Size</th>
                                    <th class="text-right">Stock</th>
                                    <th class="text-right">Qty SPB</th>
                                    <th class="text-right">Qty Sisa</th>
                                    <th class="text-right">Qty SJ</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($datadetail) {
                                    $i = 0;
                                    foreach ($datadetail as $row) {
                                        $sisa_b = $row->nquantity_permintaan - $row->n_quantity;
                                        $i++;
                                ?>
                                        <tr>
                                            <td class="text-center"><?= $i; ?></td>
                                            <td><?= $row->i_product_base; ?></td>
                                            <td><?= $row->e_product_basename; ?></td>
                                            <td><?= $row->e_color_name; ?></td>
                                            <td><?= $row->e_size_remark; ?></td>
                                            <td class="text-right">
                                                <?= $row->saldo_akhir; ?>
                                                <input type="hidden" id="n_quantity_stock_<?= $i; ?>" name="n_quantity_stock_<?= $i; ?>" value="<?= $row->saldo_akhir; ?>">
                                            </td>
                                            <td class="text-right">
                                                <?= $row->nquantity_permintaan; ?>
                                                <input type="hidden" id="n_quantity_order_<?= $i; ?>" name="n_quantity_order_<?= $i; ?>" value="<?= $row->nquantity_permintaan; ?>">
                                            </td>
                                            <td class="text-right"><?= $row->nquantity_pemenuhan; ?></td>
                                            <td class="text-right">
                                                <?= $row->n_quantity; ?>
                                                <input type="hidden" class="form-control input-sm text-right" id="n_quantity_realisasi_<?= $i; ?>" name="n_quantity_realisasi_<?= $i; ?>" value="<?= $row->n_quantity; ?>">
                                            </td>
                                            <td><?= $row->e_remark; ?></td>
                                        </tr>

                                    <?php
                                    } ?>
                                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                                <?php
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
</form>
<script>
    $(document).ready(function() {
        fixedtable($('#tabledatax'));
        $('.select2').select2();

        $('#approve').click(function(event) {
            event.preventDefault(); // cegah default dulu

            var valid = true;
            var pesanError = "";
            let isJasa = $('#f_jasa').val() ?? 'f';

            // reset warna baris dulu
            $("#tabledatay tbody tr").css("background-color", "");

            console.log(isJasa);


            // if (isJasa == null || isJasa === 'undefined' || isJasa == '' || isJasa == 'f') {
            $("#tabledatay tbody tr").each(function(index, tr) {
                var i = index + 1;
                var order = parseFloat($("#n_quantity_order_" + i).val()) || 0;
                var stock = parseFloat($("#n_quantity_stock_" + i).val()) || 0;
                var realisasi = parseFloat($("#n_quantity_realisasi_" + i).val()) || 0;

                // Aturan validasi
                if (isJasa == null || isJasa === 'undefined' || isJasa == '' || isJasa == 'f') {
                    if (stock < order) {
                        if (realisasi > stock) {
                            valid = false;
                            pesanError = "Qty Realisasi baris " + i + " tidak boleh lebih besar dari Stok (" + stock + ")";
                            $(tr).css("background-color", "#f8d7da"); // merah muda
                        }
                    } else {
                        if (realisasi > order) {
                            valid = false;
                            pesanError = "Qty Realisasi baris " + i + " tidak boleh lebih besar dari Order (" + order + ")";
                            $(tr).css("background-color", "#f8d7da");
                        }
                    }
                }
            });

            if (!valid) {
                swal("Validasi Gagal!", pesanError, "error");
                return false;
            }

            const selectorLoading = '#page-wrapper';

            /* validasi di backend */
            $.ajax({
                url: '<?= base_url($folder . '/cform/validasi_sj/'); ?>',
                type: "POST", // type of action POST || GET
                dataType: 'json', // data type
                data: {
                    id: $('#id').val(),
                    isJasa: isJasa
                },
                beforeSend: function() {
                    showLoadingScreen(selectorLoading);
                },
                success: function(data) {
                    var msg = String(data.message || "");

                    // Ganti literal \n atau newline dengan <br>
                    msg = msg.replace(/\\n/g, "<br>").replace(/\r\n|\r|\n/g, "<br>");

                    // Bungkus angka/kode tertentu dengan bold + merah
                    // contoh: semua angka -> merah tebal
                    msg = msg.replace(/(\d+)/g, "<b style='color:red'>$1</b>");
                    if (data.status === true) {
                        statuschange_khusus('<?= $folder . "','" . $id; ?>', '6', '<?= $dfrom . "','" . $dto . "','" . $i_supplier_group; ?>');
                    } else if (data.status === false) {
                        return swal({
                            title: "Buat SPB Baru?",
                            text: msg,
                            type: "warning",
                            html: true,
                            showCancelButton: true,
                            showCloseButton: true, // Add this to show close button
                            confirmButtonColor: "#e92902ff",
                            cancelButtonText: "Tidak, hanya Relisasi SJ!",
                            confirmButtonText: "Ya, Buat SPB baru!",
                            closeOnConfirm: false,
                            closeOnCancel: false,
                            allowOutsideClick: true,
                        }, function(isConfirm) {
                            if (isConfirm) {
                                // hide sweet alert while loading to backend
                                modalSweet = $('.sweet-alert.showSweetAlert.visible');
                                if (modalSweet && modalSweet.length > 0) {
                                    modalSweet.hide();
                                }

                                $.ajax({
                                    url: '<?= base_url($folder . '/cform/insertspbnew/'); ?>',
                                    type: "POST", // type of action POST || GET
                                    dataType: 'json', // data type
                                    data: {
                                        id: $('#id').val(),
                                        id_spb: $('#ireferensi').val(),
                                        d_spb: $('#dreferensi').val(),
                                    }, // post data || get data
                                    beforeSend: function() {
                                        showLoadingScreen(selectorLoading);
                                    },
                                    success: function(data) {
                                        modalSweet.show();

                                        if (data?.status == false) {
                                            swal(data?.message);
                                            return false;
                                        }

                                        // you can see the result from the console
                                        // tab of the developer tools
                                        /* statuschange_khusus('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                                        show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group ?>', '#main'); */
                                        //console.log(result);
                                        //return false;
                                        swal({
                                            title: "Success!",
                                            text: 'Data berhasil Di Approve :)',
                                            html: true,
                                            showConfirmButton: true,
                                            type: "warning",
                                        }, function() {
                                            show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group ?>', '#main');
                                        });
                                        $(selectorLoading).unblock();
                                    },
                                    error: function() {
                                        modalSweet.hide();
                                        $(selectorLoading).unblock();
                                        swal("Maaf", "Data gagal insert :(", "error");
                                        //console.log(xhr, resp, text);
                                    },
                                    complete: function(data) {
                                        $(selectorLoading).unblock();
                                    }
                                });
                            } else {
                                /*swal("Dibatalkan", "Anda membatalkan insert spb baru :)", "error");*/
                                statuschange_khusus('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                            }
                        });
                    } else {
                        swal({
                            title: "Maaf!",
                            text: msg,
                            html: true,
                            showConfirmButton: true,
                            type: "warning",
                        });
                    }
                    console.log(data);
                    $(selectorLoading).unblock();
                },
                error: function() {
                    swal("Maaf", "Ada kesalahan :(", "error");
                    $(selectorLoading).unblock();
                },
                complete: function(data) {
                    $(selectorLoading).unblock();
                }
            });

            /* } else {
                statuschange_khusus('<?= $folder . "','" . $id; ?>', '6', '<?= $dfrom . "','" . $dto . "','" . $i_supplier_group; ?>');
            } */
        });
    });
</script>