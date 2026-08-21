<style>
    .cursors {
        cursor: pointer;
    }

    .bold {
        font-weight: 600;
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

                    <input type="hidden" name="id" id="id" value="<?= $data->id ?>" class="form-control input-sm" readonly required>

                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-2">
                                <label for="id_customer">No Dokumen</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" name="i_document" id="i_document" value="<?= $data->i_document ?>" class="form-control input-sm" readonly required>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-2">
                                <label for="id_customer">Customer</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" name="e_customer_name" id="e_customer_name" value="<?= $data->e_customer_name ?>" class="form-control input-sm" readonly required>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-2">
                                <label for="d_document">Tanggal Dokumen</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="d_document" id="d_document" value="<?= $data->d_document ?>" class="form-control input-sm" readonly required>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-2">
                                <label for="d_document">Daftar Bon Konsinyasi</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="i_document_bon" id="i_document_bon" value="<?= $data->i_document_bon ?>" class="form-control input-sm" readonly required>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-2">
                                <label for="e_remark">Keterangan</label>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-4">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                                </div>
                                <div class="col-sm-4">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                                </div>
                                <div class="col-sm-4">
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

                    <span><i class="ti-file"></i> <b> DAFTAR ITEM</span>
                    <hr style="margin-top: 2px; background-color: black;">

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <table id="tableItem<?= $i_menu ?>" class="table color-table inverse-table table-bordered table-striped" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="4%">#</th>
                                            <th width="30%">Produk</th>
                                            <th width="10%">Harga</th>
                                            <th width="10%">Qty</th>
                                            <th width="7%">% Disc 1</th>
                                            <th width="7%">% Disc 2</th>
                                            <th width="7%">% Disc 3</th>
                                            <th width="10%">Disc Rp</th>
                                            <th width="15%">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $count = 0;
                                            foreach($detail->result() as $row) { $count++ ?>
                                                <tr>
                                                    <td class="text-center"><spanx id="snum<?= $count; ?>"><?= $count; ?></spanx></td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input" name="id_product[]" id="id_product<?= $count; ?>" value="<?= $row->e_product_basename ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input" name="v_price[]" id="v_price<?= $count; ?>" value="<?= number_format($row->v_price, 0, '.', ',') ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input" name="n_quantity[]" id="n_quantity<?= $count; ?>" value="<?= $row->n_quantity ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input max100" maxlength="3" name="n_discount1[]" id="n_discount1<?= $count; ?>" value="<?= $row->n_discount1 ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input max100" maxlength="3" name="n_discount2[]" id="n_discount2<?= $count; ?>" value="<?= $row->n_discount2 ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input max100" maxlength="3" name="n_discount3[]" id="n_discount3<?= $count; ?>" value="<?= $row->n_discount3 ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input" name="v_discount_rp[]" id="v_discount_rp<?= $count; ?>" value="<?= number_format($row->v_discount_rp, 0, '.', ',') ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <textarea type="text" class="form-control input-sm" name="e_remark_item[]" id="e_remark_item<?= $count; ?>" placeholder="Keterangan" readonly><?= $row->e_remark ?></textarea>
                                                    </td>
                                                </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total Gross :</th>
                                            <th colspan="1" id="totalGross" class="text-right bold">Rp. <?= number_format($data->v_bruto, 0, '.', ',') ?></th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total Discount :</th>
                                            <th colspan="1" id="totalDiscount" class="text-right bold">Rp. <?= number_format($data->v_discount, 0, '.', ',') ?></th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total DPP :</th>
                                            <th colspan="1" id="totalDpp" class="text-right bold">Rp. <?= number_format($data->v_dpp, 0, '.', ',') ?></th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total PPN :</th>
                                            <th colspan="1" id="totalPpn" class="text-right bold">Rp. <?= number_format($data->v_ppn, 0, '.', ',') ?></th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total Netto :</th>
                                            <th colspan="1" id="totalNetto" class="text-right bold">Rp. <?= number_format($data->v_netto, 0, '.', ',') ?></th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <input type="hidden" name="jml" id="jml" value="<?= $count; ?>">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>

    $(document).ready(function () {
        $('#send').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });
        $('#cancel').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });
        $('#hapus').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });
    });

    /** SIMPAN DATA */
    $("#submit").click(function(event) {
        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/update/'); ?>',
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
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });
</script>