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

                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-3">
                                <label for=""><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" value="<?= ($data->d_document ? date('d-m-Y', strtotime($data->d_document)) : '') ?>" class="form-control input-sm" readonly required>
                            </div>
                            <div class="col-md-3">
                                <label for="">Kode Dokumen</label>
                                <input type="text" value="<?= $data->i_document ?>" class="form-control input-sm" readonly required>
                            </div>
                            <div class="col-md-6">
                                <label for="">Keterangan</label>
                                <textarea class="form-control input-sm" placeholder="Keterangan" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>

                    <span><i class="ti-file"></i> <b> DAFTAR ITEM</span>
                    <hr style="margin-top: 2px; background-color: black;">

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                            <table id="tableDetail" class="table color-table inverse-table table-bordered table-striped" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="20%">Kode Produk</th>
                                            <th width="45%">Nama Produk</th>
                                            <th width="10%">Warna Produk</th>
                                            <th width="10%">Size</th>
                                            <th width="10%">Order</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $no = 1;
                                            $total_qty = 0;
                                            foreach($detail->result() as $row) {
                                            $total_qty += $row->n_order ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $row->i_product_base ?></td>
                                                <td><?= $row->e_product_basename ?></td>
                                                <td><?= $row->e_color_name ?></td>
                                                <td><?= $row->e_size_name ?></td>
                                                <td><?= $row->n_order ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="text-right" colspan="5"><b>Total Qty :</b></td>
                                            <td><b><?= $total_qty ?></b></td>
                                        </tr>
                                    </tfoot>
                                </table>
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
                </form>
            </div>
        </div>
    </div>
</div>