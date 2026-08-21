<style>
    .cursors {
        cursor: pointer;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>
                    <input type="hidden" name="id" id="id" value="<?= $data->id ?>" class="form-control input-sm" required readonly>

                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="id_bagian">Gudang</label>
                                <input type="hidden" name="id_bagian" id="id_bagian" value="<?= $data->id_bagian ?>" class="form-control input-sm" required readonly>
                                <input type="text" value="<?= $data->e_bagian_name ?>" class="form-control input-sm" required readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="d_document"><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" name="d_document" id="d_document" value="<?= ($data->d_document ? date('d-m-Y', strtotime($data->d_document)) : '') ?>" class="form-control input-sm tgl" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_customer">Customer</label>
                                <input type="text" value="<?= $data->e_customer_name ?>" class="form-control input-sm" required readonly>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label for="id_order">No Order</label>
                                <input type="text" value="<?= $data->i_document_order ?>" class="form-control input-sm" required readonly>
                            </div>
                            <div class="col-md-8">
                                <label for="e_remark">Keterangan</label>
                                <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                            </div>
                            <div class="col-sm-6">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-check mr-2 fa-lg"></i>Receive</button>
                            </div>
                        </div>
                    </div>

                    <span><i class="ti-file"></i> <b> DAFTAR ITEM</span>
                    <hr style="margin-top: 2px; background-color: black;">

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <table id="tableItem<?= $i_menu ?>" class="table color-table inverse-table table-bordered table-striped" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="35%">Produk</th>
                                            <th width="10%">Qty Order</th>
                                            <th width="10%">Qty Kirim</th>
                                            <th width="10%">Qty Receive</th>
                                            <th width="25%">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $count = 0;
                                            foreach($detail->result() as $row) { $count++ ?>
                                            <tr>
                                                <td class="text-center no"><spanx id="snum<?= $count; ?>"><?= $count; ?></spanx></td>
                                                <td><?= $row->e_product_basename ?></td>
                                                <td>
                                                    <input type="hidden" class="form-control input-sm" name="id_item[]" id="id_item<?= $count; ?>" value="<?= $row->id ?>">
                                                    <input type="text" name="n_order[]" id="n_order<?= $count; ?>" 
                                                        class="form-control input-sm text-right number-input"
                                                        value="<?= number_format($row->n_order, 0, '.', ',') ?>" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="n_quantity[]" id="n_quantity<?= $count; ?>" 
                                                        class="form-control input-sm text-right number-input"
                                                        value="<?= number_format($row->n_quantity, 0, '.', ',') ?>" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="n_quantity_receive[]" id="n_quantity_receive<?= $count; ?>" 
                                                        class="form-control input-sm text-right number-input"
                                                        value="<?= number_format($row->n_quantity, 0, '.', ',') ?>" readonly>
                                                </td>
                                                <td><?= $row->e_remark ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $("#submit").click(function(event) {
        event.preventDefault();

        let invalidReceive = false;
        $('input[name="n_quantity_receive[]"]').each(function() {
            let v = parseFloat($(this).val().replace(/,/g, '')) || 0;
            if (v <= 0) {
                invalidReceive = true;
                return false;
            }
        });

        if (invalidReceive) {
            swal("Oops!", "Kuantitas Receive Tidak Boleh 0.", "warning");
            return;
        }

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/act_receive/'); ?>',
            data: $("form").serialize(),
            dataType: "json",
            success: function (data) {
                if (data.sukses == true) {
                    swal({
                        title: "Sukses!",
                        text: data.message,
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        show('<?= $folder;?>/cform','#main');
                    });
                } else {
                    swal("Maaf :(", data.message, "error");
                }
            },
            error: function () {
                alert("Terjadi kesalahan saat Menerima data.");
            }
        });
    });
</script>