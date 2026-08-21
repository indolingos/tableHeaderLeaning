<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus fa-lg mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Pengirim</label>
                            <div class="col-sm-3">
                                <input type="text" name="i_bagian" id="i_bagian" class="form-control input-sm" value="<?= $data->e_bagian_name ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $id ?>">
                                    <input type="text" name="i_document" id="i_document" class="form-control input-sm" value="<?= $data->i_document ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= formatdmY($data->d_document); ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="pengirim" id="pengirim" class="form-control input-sm" value="<?= $data->pengirim ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-6">Referensi</label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-sm-6">
                                <input type="text" name="referensi" id="referensi" class="form-control input-sm" value="<?= $data->referensi ?>" readonly>
                            </div>
                            <div class="col-sm-6">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left fa-lg mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o fa-lg mr-2"></i>Change Requested</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times fa-lg mr-2"></i>Reject</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o fa-lg mr-2"></i>Approve</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="0">
    <div class="white-box" id="detail">
        <h3 class="box-title m-b-0">Detail Barang</h3>
        <div class="table-responsive">
            <table id="sitabel" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="1%;">No</th>
                        <th width="5%">WIP</th>
                        <th width="16%">Nama WIP</th>
                        <th width="5%">Warna</th>
                        <th width="5%">Size</th>
                        <th class="text-center" width="5%">Qty <br>Product</th>
                        <th width="5%">Material</th>
                        <th width="17%">Nama Material</th>
                        <th width="4%">Satuan</th>
                        <th width="4%">P.Gelar</th>
                        <th class="text-center" width="5%">Qty<br> Retur</th>
                        <th class="text-center" width="6%">Gelaran<br> Retur</th>
                        <th width="5%">Qty <br>Terima</th>
                        <th class="text-center" width="4%">Gelaran <br> Terima</th>
                        <th width="13%">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="formclose">
                    <?php 
                    $i = 0;
                    if ($datadetail->num_rows() > 0) {
                        foreach ($datadetail->result() as $item) { ?>
                            <tr>
                                <td class="text-center"><?= $i + 1; ?></td>
                                <td>
                                    <input type="hidden" id="id_product_wip<?= $i ?>" name="id_product_wip<?= $i ?>" value="<?= $item->id_product_wip ?>">
                                    <input class="form-control input-sm" readonly type="text" id="i_product_wip<?= $i ?>" name="i_product_wip<?= $i ?>" value="<?= $item->i_product_wip ?>">
                                </td>
                                <td>
                                    <input class="form-control input-sm" readonly type="text" id="e_product_wipname<?= $i ?>" name="e_product_wipname<?= $i ?>" value="<?= $item->e_product_wipname ?>">
                                </td>
                                <td>
                                    <input class="form-control input-sm" readonly type="text" id="e_color_name<?= $i ?>" name="e_color_name<?= $i ?>" value="<?= $item->e_color_name ?>">
                                </td>
                                <td>
                                    <input class="form-control input-sm" readonly type="text" id="e_size_name<?= $i ?>" name="e_size_name<?= $i ?>" value="<?= $item->e_size_name ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="n_quantity_product<?= $i ?>" name="n_quantity_product<?= $i ?>" value="<?= $item->n_quantity_product ?>">
                                </td>
                                <td>
                                    <input type="hidden" id="id_material<?= $i ?>" name="id_material<?= $i ?>" value="<?= $item->id_material ?>">
                                    <input class="form-control input-sm" readonly type="text" id="i_material<?= $i ?>" name="i_material<?= $i ?>" value="<?= $item->i_material ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="e_material_name<?= $i ?>" name="e_material_name<?= $i ?>" value="<?= $item->e_material_name ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="e_satuan_name<?= $i ?>" name="e_satuan_name<?= $i ?>" value="<?= $item->e_satuan_name ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="v_gelar<?= $i ?>" name="v_gelar<?= $i ?>" value="<?= $item->v_gelar ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="n_quantity_retur<?= $i ?>" name="n_quantity_retur<?= $i ?>" value="<?= $item->n_quantity_retur ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="n_quantity_gelar_retur<?= $i ?>" name="n_quantity_gelar_retur<?= $i ?>" value="<?= $item->n_quantity_gelar_retur ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="hidden" id="n_quantity_before<?= $i ?>" name="n_quantity_before<?= $i ?>" value="<?= $item->n_quantity_terima ?>">

                                    <input class="form-control input-sm" type="number" id="n_quantity_terima<?= $i ?>" name="n_quantity_terima<?= $i ?>" value="<?= $item->n_quantity_terima ?>" readonly
                                    onkeyup="hitung_gelar(<?= $i ?>);" onchange="hitung_gelar(<?= $i ?>);">
                                </td>
                                <td>
                                    <input type="hidden" readonly id="v_set<?= $i ?>" name="v_set<?= $i ?>" value="<?= $item->v_set ?>">

                                    <input readonly class="form-control input-sm" type="hidden" id="n_quantity_gelar_before<?= $i ?>" name="n_quantity_gelar_before<?= $i ?>" value="<?= $item->n_quantity_gelar_terima ?>">

                                    <input class="form-control input-sm" type="number" id="n_quantity_gelar_terima<?= $i ?>" name="n_quantity_gelar_terima<?= $i ?>" value="<?= $item->n_quantity_gelar_terima ?>" readonly
                                    onkeyup="hitung_kirim(<?= $i ?>);" onchange="hitung_kirim(<?= $i ?>);">
                                </td>
                                <td>
                                    <input type="hidden" id="id_cutting_retur_item<?= $i ?>" name="id_cutting_retur_item<?= $i ?>" value="<?= $item->id ?>">
                                    <input type="text" class="form-control input-sm" placeholder="Isi keterangan jika ada!" name="e_remark_item<?= $i ?>" value="<?= $item->e_remark ?>" readonly>
                                </td>
                            </tr>
                        <?php 
                        }
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</form>