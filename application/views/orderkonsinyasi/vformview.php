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
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>

                    <input type="hidden" name="id" id="id" value="<?= $data->id ?>" class="form-control input-sm" readonly required>

                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="d_document"><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" name="d_document" id="d_document" value="<?= ($data->d_document ? date('d-m-Y', strtotime($data->d_document)) : '') ?>" class="form-control input-sm" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_customer">Toko Konsinyasi</label>
                                <input type="text" value="<?= $data->i_customer . ' - ' . $data->e_customer_name ?>" class="form-control input-sm" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_spg">SPG</label>
                                <input type="text" value="<?= $data->i_spg . ' - ' . $data->e_spg_name ?>" class="form-control input-sm" readonly required>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label for="e_remark">Keterangan</label>
                                <textarea class="form-control input-sm" placeholder="Keterangan" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>

                    <span><i class="ti-file"></i> <b> DAFTAR ITEM</span>
                    <hr style="margin-top: 2px; background-color: black;">

                    <!-- TABLE SCREENING ITEM -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <table id="tableItem<?= $i_menu ?>" class="table color-table inverse-table table-bordered table-striped" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="40%">Produk</th>
                                            <th width="15%">Qty Order</th>
                                            <th width="15%">Stok</th>
                                            <th width="25%">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $count = 0;
                                        foreach($detail->result() as $row) { $count++ ?>
                                            <tr>
                                                <td class="text-center"><spanx id="snum<?= $count; ?>"><?= $count; ?></spanx></td>
                                                <td><?= $row->e_product_basename ?></td>
                                                <td><?= number_format($row->n_order, 0, '.', ',') ?></td>
                                                <td><?= number_format($row->n_stok, 0, '.', ',') ?></td>
                                                <td><?= $row->e_remark_item ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <input type="hidden" name="jml" id="jml" value="<?= $count; ?>">
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- TABLE SCREENING ITEM -->

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>