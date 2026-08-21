<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/approve'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" name="id" id="id" value="<?= $id ?>">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Surat Jalan Dari Supplier</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" required="" disabled>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : $selected = ($row->i_bagian == $data->i_bagian) ? 'selected' : "'"; ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= $selected ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly autocomplete="off" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" value="<?= date('d-m-Y', strtotime($data->d_document)); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="i_document_supplier" name="i_document_supplier" class="form-control input-sm" placeholder="Surat Jalan Supplier" value="<?= $data->i_document_supplier ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3">Partner</label>
                        <label class="col-md-6">Nomor Referensi</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="id_supplier" id="id_supplier" class="form-control select2" required="" disabled>
                                <option value="<?= $data->id_supplier ?>" selected>
                                    <?= $data->e_supplier_name ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <select name="id_document_refs" id="id_document_refs" multiple="multiple" class="form-control select2" disabled>
                                <?php foreach (@$id_document_refs as $row) { ?>
                                    <option value="<?= $row['id'] ?>" selected><?= $row['i_document_ref'] . " | " . date('d-m-Y', strtotime($row['d_document_ref'])) ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <textarea type="text" name="e_remark" placeholder="Isi keterangan jika ada!!!" class="form-control input-sm" maxlength="250" disabled><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="cr" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="rj" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times mr-2"></i>Reject</button>
                        </div>
                        <div class="col-sm-3">
                            <button id="submit" type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="col-sm-3">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center bg-dark" rowspan="2" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 8%;" rowspan="2">No. Dok Keluar</th>
                        <th class="text-center" style="width: 40%;" colspan="4">Material Keluar</th>
                        <th class="text-center" style="width: 40%;" colspan="4">Material Masuk</th>
                        <th class="text-center" style="width: 8%;" rowspan="2">Keterangan</th>
                    </tr>
                    <tr>
                        <th class="text-center" style="width: auto;">Nama</th>
                        <th class="text-center" style="width: 8%;">Satuan</th>
                        <th class="text-center" style="width: 8%;">Qty</th>
                        <th class="text-center" style="width: 8%;">Qty (Roll)</th>
                        <th class="text-center" style="width: auto;">Nama</th>
                        <th class="text-center" style="width: 8%;">Satuan</th>
                        <th class="text-center" style="width: 8%;">Qty Terima</th>
                        <th class="text-center" style="width: 8%;">Qty Terima (Roll)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    foreach (@$detail as $row) { ?>
                        <tr>
                            <td class="text-center">
                                <spanx><?= $i + 1 ?></spanx>
                            </td>
                            <td class="text-center">
                                <input type="hidden" id="id_document_ref_<?= $i ?>" name="items[<?= $i ?>][id_document_ref]" value="<?= $row->id_document_ref ?>">
                                <input type="hidden" id="id_material_in_<?= $i ?>" name="items[<?= $i ?>][id_material_in]" value="<?= $row->id_material_in ?>">
                                <input type="hidden" id="id_material_out_<?= $i ?>" name="items[<?= $i ?>][id_material_out]" value="<?= $row->id_material_out ?>">
                                <input type="hidden" id="i_satuan_code_in_<?= $i ?>" name="items[<?= $i ?>][i_satuan_code_in]" value="<?= $row->i_satuan_code_in ?>">
                                <input type="hidden" id="i_satuan_code_out_<?= $i ?>" name="items[<?= $i ?>][i_satuan_code_out]" value="<?= $row->i_satuan_code_out ?>">
                                <input type="hidden" id="i_material_in_<?= $i ?>" name="items[<?= $i ?>][i_material_in]" value="<?= $row->i_material_in ?>">
                                <input type="hidden" id="i_material_out_<?= $i ?>" name="items[<?= $i ?>][i_material_out]" value="<?= $row->i_material_out ?>">
                                <span><?= $row->i_document_ref ?></span>
                            </td>
                            <td><span><?= $row->i_material_out ?> - <?= $row->e_material_name_out ?></span></td>
                            <td><span><?= $row->e_satuan_name_out ?></span></td>
                            <td>
                                <input class="form-control input-sm text-right" id="n_quantity_out_<?= $i ?>" name="items[<?= $i ?>][n_quantity_out]" value="<?= $row->n_quantity_out ?>" readonly>
                            </td>
                            <td>
                                <input class="form-control input-sm text-right" id="n_quantity_out_roll_<?= $i ?>" name="items[<?= $i ?>][n_quantity_out_roll]" value="<?= $row->n_quantity_out_roll ?>" readonly>
                            </td>
                            <td><span><?= $row->i_material_in ?> - <?= $row->e_material_name_in ?></span></td>
                            <td><span><?= $row->e_satuan_name_in ?></span></td>
                            <?php /*
                            <td>
                                <input class="form-control input-sm text-right" id="n_quantity_in_sisa_<?= $i ?>" name="items[<?= $i ?>][n_quantity_in_sisa]" value="<?= $row->n_quantity_in_sisa ?>" readonly>
                            </td>
                            */ ?>
                            <td>
                                <input class="form-control input-sm text-right inputqty" id="n_quantity_<?= $i ?>" name="items[<?= $i ?>][n_quantity]" value="<?= $row->n_quantity ?>" onkeyup="angkahungkul(this)" autocomplete="off" disabled>
                            </td>
                            <td>
                                <input class="form-control input-sm text-right inputqty-roll" id="n_quantity_roll_<?= $i ?>" name="items[<?= $i ?>][n_quantity_in_roll]" value="<?= $row->n_quantity_roll ?>" onkeyup="angkahungkul(this)" autocomplete="off" disabled>
                            </td>
                            <td>
                                <input class="form-control input-sm" id="e_remark_<?= $i ?>" name="items[<?= $i ?>][e_remark]" value="<?= $row->e_remark ?>" disabled>
                            </td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</form>
<script type="text/javascript">
    function konfirm() {
        ada = false;
        for (var i = 1; i <= $('#jml').val(); i++) {
            if (parseInt($('#nquantity' + i).val()) > parseInt($('#sisa' + i).val())) {
                swal('Dokumen Referensi sudah pernah dibuat, silahkan dicek kembali');
                ada = true;
                return false;
            }
        }
        if (!ada) {
            return true;
        } else {
            return false;
        }
    }

    $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#cr").attr("disabled", true);
        $("#rj").attr("disabled", true);
    });

    $('.select2').select2();
</script>