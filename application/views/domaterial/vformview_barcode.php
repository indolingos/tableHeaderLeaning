<style>
    .mw-50-p {
        min-width: 50% !important;
    }
    .input-sm.h33 {
        height: 33px !important;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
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
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" readonly value="<?= $data->e_area; ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="text" class="form-control input-sm" value="<?= $data->i_document; ?>" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" readonly value="<?= $data->d_document; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kota</label>
                        <label class="col-md-3">Customer</label>
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-3">Tanggal Referensi</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" readonly value="<?= $data->e_city_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" readonly value="<?= $data->e_customer_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" readonly value="<?= $data->i_referensi; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" readonly value="<?= $data->d_referensi; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-6">
                            <textarea id="eremark" name="eremark" class="form-control" readonly><?= $data->e_remark; ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th class="text-center" width="12%;">Kode</th>
                        <th class="text-center" width="40%;">Nama Barang</th>
                        <th class="text-center" width="8%;">Warna</th>
                        <th class="text-center" width="8%;">Size</th>
                        <th class="text-center">Saldo</th>
                        <th class="text-center">Qty SPB</th>
                        <th class="text-center">Qty Sisa</th>
                        <th class="text-center">Qty SJ</th>
                        <th class="text-center">Barcodes</th>
                        <th class="text-center" width="20%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($datadetail) {
                        $i = 0;
                        foreach ($datadetail as $row) {
                            $i++;
                    ?>
                            <tr>
                                <td class="text-center"><?= $i; ?></td>
                                <td><?= $row->i_product_base; ?></td>
                                <td><?= $row->e_product_basename; ?></td>
                                <td><?= $row->e_color_name; ?></td>
                                <td><?= $row->e_size_remark ?></td>
                                <td class="text-right"><?= formatRoundOrInt($row->saldo_akhir) ?></td>
                                <td class="text-right"><?= formatRoundOrInt($row->nquantity_permintaan); ?></td>
                                <td class="text-right"><?= formatRoundOrInt($row->nquantity_pemenuhan); ?></td>
                                <td class="text-right"><?= formatRoundOrInt($row->n_quantity); ?></td>
                                <?php $id_barcodes = ''; if (!empty($row->id_barcodes)) {
                                    $id_barcodes = join(', ', json_decode($row->id_barcodes));
                                } ?>                                
                                <td class="text-right"><?= $id_barcodes ?></td>
                                <td><?= $row->e_remark; ?></td>
                            </tr>
                            <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php if (@$packing_list != null) { ?>
    <div class="white-box" id="box_packing_list">
        <div class="col-sm-12 justify-content-between d-flex mb-2">
            <h3 class="box-title m-b-0">Packing List <span class="font-italic">(Opsional)</span></h3>
            <!-- <button type="button" id="btn-addrow-packing-list" class="btn btn-info btn-rounded btn-sm">
                <i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah
            </button> -->
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledata_packing_list" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th class="text-center" width="auto;">Barang</th>
                            <th class="text-center" width="8%;">Quantity</th>
                            <th class="text-center" width="8%;">Satuan</th>
                            <th class="text-center" width="auto;">Deskripsi</th>
                            <!--<th class="text-center" width="8%;">Bruto (KG)</th>
                            <th class="text-center" width="8%;">Netto (KG)</th> -->
                            <!-- <th class="text-center" width="1%;">#</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 0; foreach ($packing_list as $row) { ?>
                            <tr>
                                <td class="text-center"><span class="num"><?= $index +1 ?></span></td>
                                <td>
                                    <?php /*<textarea class="form-control input-sm h33 mw-50-p" name="items[<?= $index ?>][e_deskripsi]" rows="1" required><?= $row->e_deskripsi ?></textarea> */ ?>
                                    <?= $row->i_product_base . ' - ' . $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name; ?>
                                </td>
                                <td class="text-right">
                                    <?php /* <input type="text" class="form-control input-sm h33" name="items[<?= $index ?>][n_quantity]" onkeyup="angkahungkul(this);reformat(this);" value="<?= $row->n_quantity ?>" /> */ ?>
                                    <?= $row->n_quantity ?>
                                </td>
                                <td>
                                    <?php /*<input type="text" class="form-control input-sm h33" name="items[<?= $index ?>][e_satuan]" value="<?= $row->e_satuan ?>"/> */ ?>
                                    <?= $row->e_satuan ?>
                                </td>
                                <td>
                                    <?php /*<input type="text" class="form-control input-sm h33" name="items[<?= $index ?>][e_satuan]" value="<?= $row->e_satuan ?>"/> */ ?>
                                    <?= $row->e_deskripsi ?>
                                </td>
                                
                                <!-- <td><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td> -->
                            </tr>
                        <?php $index++;} ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } ?>

<script>
    $(document).ready(function() {
        fixedtable($('#tabledatax'));
    });
</script>