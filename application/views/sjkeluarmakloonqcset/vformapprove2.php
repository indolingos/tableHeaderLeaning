<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-sm-3">Tujuan Makloon</label>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" name="ibagian" id="ibagian" value="<?= $data->e_bagian_name;?>">
                            <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian;?>">
                        </div>                        
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" value="<?= $data->i_document;?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm date" value="<?= $data->d_document;?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm date" value="<?= $data->e_nama_kategori;?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3">Type Makloon</label>
                        <label class="col-md-3">Partner Makloon</label>
                        <label class="col-md-6">Keterangan</label>                        
                        
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" name="itype" id="itype" value="<?= $data->e_type_makloon_name;?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" name="ipartner" id="ipartner" value="<?= $data->e_supplier_name;?>">
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" name="eremarkh" readonly="" class="form-control input-sm" maxlength="250"><?= $data->e_remark;?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $data->id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $i = 0; if ($datadetail) {?>
<div class="white-box" id="detail">
    <div class="col-sm-3">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" rowspan="2" style="width: 3%;">No</th>
                        <th class="text-center" rowspan="2" style="width: 10%;">Kode</th>
                        <th class="text-center" rowspan="2" style="width: 45%;">Nama Barang</th>
                        <th class="text-center" colspan="2" style="width: 10%;">Qty</th>
                        <th class="text-center" rowspan="2">Keterangan</th>
                    </tr>
                    <tr>
                        <th class="text-center" style="width: 10%;">Penyusun</th>
                        <th class="text-center" style="width: 10%;">Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $group = ""; foreach ($datadetail as $key) { $i++; ?>
                        <tr id="tr<?= $i; ?>" class="tdna">
                            <?php if ($group != $key->id_product_wip) { $i = 1; /** restart numbering */ ?>
                                <td colspan="3" class="tdna">
                                    <div class="d-flex justify-content-between">
                                        <span>
                                            <?= $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' ' . $key->e_size_name ?>
                                        </span>
                                        <span><?= $key->e_marker_name ?></span>
                                    </div>
                                </td>
                                <td class="text-right" colspan="2">
                                    <?= formatRoundOrInt(@$key->n_quantity_product_wip); ?>
                                </td>
                                <td></td>
                                <?php $group = $key->id_product_wip;
                            } else {
                                if ($group != $key->id_product_wip) { ?>
                                    <td colspan="3" class="tdna">
                                        <div class="d-flex justify-content-between">
                                            <span>
                                                <?= $key->i_product_wip . ' - ' . $key->e_product_wipname . ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?>
                                            </span>
                                            <span><?= $key->e_marker_name ?></span>
                                        </div>
                                    </td>
                                    <td class="text-right" colspan="2">
                                        <?= $key->n_quantity_product_wip; ?>
                                    </td>
                                    <td></td>
                            <?php }
                            } ?>
                        </tr>
                        <?php $group = $key->id_product_wip; ?>
                        <tr class="del<?= $i; ?>">
                            <td class="text-center"><?= $i; ?></td>
                            <td class="text-left"><?= $key->i_panel; ?></td>
                            <td class="text-left"><?= $key->i_material . ' - ' . $key->e_material_name; ?></td>
                            <td class="text-right"><?= @$key->n_qty_penyusun; ?></td>
                            <td class="text-right"><?= @$key->n_quantity; ?></td>
                            <td><?= $key->e_remark; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<input type="hidden" name="jml" id="jml" value ="<?= $i ;?>">
<?php } ?>