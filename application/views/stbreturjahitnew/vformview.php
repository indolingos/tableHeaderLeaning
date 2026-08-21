<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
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
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Tujuan</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" disabled="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="text" name="ibonk" id="ibonk" value="<?= $data->i_document; ?>" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dbonk" name="dbonk" class="form-control input-sm" required="" readonly value="<?= $data->d_document; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" disabled="">
                                <?php if ($tujuan) {
                                    foreach ($tujuan as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->id_bagian_company . '|' . $data->i_tujuan) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Keterangan</label>
                        <label class="col-md-6">Keterangan (RFID)</label>
                        <div class="col-sm-6">
                            <textarea id="eremark" name="eremark" class="form-control" readonly><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-6">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" placeholder="informasi RFID" readonly><?= $data->e_remark_scan ?></textarea>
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
    <div class="row">
        <div class="col-sm-6">
            <h3 class="box-title ml-3 m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-6">
            <h3 class="box-title mr-3 m-b-0 text-right"><?= $this->doc_qe; ?></h3>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th>Kode</th>
                        <th>Nama Barang Jadi</th>
                        <th>Warna</th>
                        <th>Size</th>
                        <th class="text-right">QTY Kirim</th>
                        <th>Bagian</th>
                        <th>Penyebab Retur</th>
                        <th>Detail Retur</th>
                        <!-- <th>Referensi</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    $j = 0;
                    $group = "";
                    if ($detail) {
                        foreach ($detail as $row) {
                            if ($group != $row->id_product) {
                                $i++;
                                $j = 0; ?>
                                <tr>
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                    </td>
                                    <td>
                                        <?= $row->i_product_base; ?>
                                    </td>
                                    <td>
                                        <?= $row->e_product_basename; ?>
                                    </td>
                                    <td><?= $row->e_color_name; ?></td>
                                    <td><?= $row->e_size_remark ?></td>
                                    <td class="text-right">
                                        <?= $row->n_quantity_product; ?>
                                    </td>
                                    <td><?= $row->bagian; ?></td>
                                    <td><?= $row->e_reject_name; ?></td>
                                    <td><?= $row->detail_reject; ?></td>
                                    <?php /*
                                    <td>
                                        <?= $row->e_remark; ?>
                                    </td>
                                    */ ?>
                                </tr>
                                <?php if ($row->id_material != null) { ?>
                                    <tr class="th<?= $i; ?> bold table-active">
                                        <td class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                        <td>Kode Material</td>
                                        <td colspan="2">Nama Material</td>
                                        <td>Satuan</td>
                                        <td class="text-right">Kebutuhan<br>Per PCs</td>
                                        <td class="text-right">Qty Total</td>
                                        <td class="text-right">Qty Rusak</td>
                                        <td class="text-right">Qty Bagus</td>
                                        <!-- <td class="text-center"><i class="fa fa-list-ul fa-lg" aria-hidden="true"></i></td> -->
                                    </tr>
                                <?php } ?>
                            <?php }
                            $group = $row->id_product;
                            ?>
                            <?php if ($row->id_material != null) { ?>
                                <tr>
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td><?= $row->i_material; ?></td>
                                    <td colspan="2"><?= $row->e_material_name; ?></td>
                                    <td><?= $row->e_satuan_name; ?></td>
                                    <td class="text-right"><?= $row->n_kebutuhan; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_total; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_rusak; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_bagus; ?></td>
                                    <!-- <td class="text-center"><i class="fa fa-thumbs-o-up fa-lg text-success" aria-hidden="true"></i></td> -->
                                </tr>
                            <?php } ?>
                    <?php }
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });
        showCalendar('.date');
    });
</script>