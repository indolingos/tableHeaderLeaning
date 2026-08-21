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
                                <input type="text" class="form-control input-sm number-input" value="<?= $data->e_customer_name ?>" readonly>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-2">
                                <label for="d_document">Tanggal Dokumen</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="d_document" id="d_document" value="<?= ($data->d_document ? date('d-m-Y', strtotime($data->d_document)) : '') ?>" class="form-control input-sm tgl" readonly required>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-2">
                                <label for="e_remark">Keterangan</label>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o mr-2 fa-lg"></i>Change Requested</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times mr-2 fa-lg"></i>Reject</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="approve" class="btn btn-success btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o mr-2 fa-lg"></i>Approve</button>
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
                                            <th width="4%">#</th>
                                            <th width="31%">Produk</th>
                                            <th width="15%">Harga</th>
                                            <th width="10%">Qty</th>
                                            <th width="5%">% Disc 1</th>
                                            <th width="5%">% Disc 2</th>
                                            <th width="5%">% Disc 3</th>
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
                                                        <input type="text" class="form-control input-sm number-input" value="<?= $row->e_product_basename ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input" value="<?= $row->e_price_name ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input" name="n_qty[]" id="n_qty<?= $count; ?>" value="<?= $row->n_quantity ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input max100" maxlength="3" name="n_disc1[]" id="n_disc1<?= $count; ?>" value="<?= $row->n_discount1 ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input max100" maxlength="3" name="n_disc2[]" id="n_disc2<?= $count; ?>" value="<?= $row->n_discount2 ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input max100" maxlength="3" name="n_disc3[]" id="n_disc3<?= $count; ?>" value="<?= $row->n_discount3 ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control input-sm number-input" name="n_discrp[]" id="n_discrp<?= $count; ?>" value="<?= number_format($row->v_discount_rp, 0, '.', ',') ?>" readonly>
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
                                            <th colspan="1" id="totalGross" class="text-right bold">Rp <?= number_format($data->v_bruto, 0, '.', ',') ?></th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total Discount :</th>
                                            <th colspan="1" id="totalDiscount" class="text-right bold">Rp <?= number_format($data->v_discount, 0, '.', ',') ?></th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total DPP :</th>
                                            <th colspan="1" id="totalDpp" class="text-right bold">Rp <?= number_format($data->v_dpp, 0, '.', ',') ?></th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total PPN :</th>
                                            <th colspan="1" id="totalPpn" class="text-right bold">Rp <?= number_format($data->v_ppn, 0, '.', ',') ?></th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total Netto :</th>
                                            <th colspan="1" id="totalNetto" class="text-right bold">Rp <?= number_format($data->v_netto, 0, '.', ',') ?></th>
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