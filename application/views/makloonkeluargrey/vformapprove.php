<style type="text/css">
    .font {
        font-size: 12px;
        /* background-color: #e1f1e4; */
    }

    #tabledatalistx td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-lg fa-check mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Jenis Keluar</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" required="" class="form-control select2" disabled>
                                <?php if ($bagian) {
                                    foreach ($bagian->result() as $key) { $selected = $key->i_bagian == $data->i_bagian ? 'selected' : ''; ?>
                                        <option value="<?= trim($key->i_bagian); ?>" <?= $selected ?>><?= $key->e_bagian_name; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>                            
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" autocomplete="off" value="<?= $data->i_document ?>" class="form-control input-sm" maxlength="20" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_document" required="" id="d_document" value="<?= date('d-m-Y', strtotime($data->d_document)) ?>" class="form-control input-sm date" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="jenis" id="jenis" required="" class="form-control select2" disabled>
                                <?php if ($jenis) {
                                    foreach ($jenis->result() as $key) { $selected = $key->id == $data->id_kategori_jahit ? 'selected' : ''; ?>
                                        <option value="<?= $key->id; ?>" <?= $selected ?>><?= $key->e_nama_kategori; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Tipe Makloon</label>
                        <label class="col-md-3">Partner/Supplier</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="id_type_makloon" id="id_type_makloon" class="form-control disable select2" data-placeholder="Pilih Tipe Makloon" disabled>
                                <?php if ($data->id_type_makloon != null) { ?>
                                    <option value="<?= $data->id_type_makloon; ?>" selected><?= $data->e_type_makloon_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_supplier" id="id_supplier" required="" class="form-control disable input-sm select2" data-placeholder="Pilih Partner" disabled>
                                <option value="<?= $data->id_supplier ?>" selected><?= $data->e_supplier_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!" disabled><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o mr-2 fa-lg"></i>Change Requested</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times mr-2 fa-lg"></i>Reject</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="approve" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o mr-2 fa-lg"></i>Approve</button>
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
            <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
        </div>
        <?php /* <div class="col-sm-6 text-right"><span class="text-right mr-1"><?= $this->doc_qe; ?></span></div> */ ?>
    </div>
    <div class="table-responsive">
        <table id="sitabel" class="table color-table inverse-table table-bordered class sitabel" cellpadding="8" cellspacing="1" width="100%">
            <thead>
                <tr>
                    <th class="text-center" rowspan="2" style="width: 4%;">No</th>
                    <th colspan="4" class="text-center" style="width: 40%;">Material Keluar</th>
                    <th colspan="4" class="text-center" style="width: 40%;">Material Masuk</th>
                    <th rowspan="2" class="text-center" style="width: 16%">Keterangan</th>
                </tr>
                <tr>
                    <th class="text-center" style="width: auto;">Material</th>
                    <th class="text-center" style="width: 8%;">Satuan</th>
                    <th class="text-center" style="width: 8%;">Qty</th>
                    <th class="text-center" style="width: 8%;">Qty Roll</th>
                    <th class="text-center" style="width: auto;">Material</th>
                    <th class="text-center" style="width: 8%;">Satuan</th>
                    <th class="text-center" style="width: 8%;">Qty</th>
                    <th class="text-center" style="width: 8%;">Qty Roll</th>
                </tr>
            </thead>
            <tbody>
                <?php $index = 0; foreach (@$detail as $row) { ?>
                    <tr>
                        <td class="text-center"><?= $index +1 ?></td>
                        <td>
                            <select id="id_material_out_<?= $index ?>" data-type="material_out" class="select2 form-control input-sm" name="items[<?= $index ?>][id_material_out]" disabled>
                                <option value="<?= $row->id_material_out ?>" selected><?= "[$row->i_material_out] $row->e_material_name_out" ?></option>
                            </select>
                        </td>
                        <td>
                            <input type="hidden" id="i_satuan_code_out_<?= $index ?>" name="items[<?= $index ?>][i_satuan_code_out]" value="<?= $row->i_satuan_code_out ?>">
                            <input type="text" id="e_satuan_out_name_<?= $index ?>" class="form-control input-sm text-center" name="items[<?= $index ?>][e_satuan_out_name]" value="<?= $row->e_satuan_name_out ?>" readonly>
                        </td>
                        <td>
                            <input type="text" id="n_quantity_out_<?= $index ?>" class="form-control input-sm text-right" name="items[<?= $index ?>][n_quantity_out]" value="<?= $row->n_quantity_out ?>" onkeyup="angkahungkul(this);" readonly>
                        </td>
                        <td>
                            <input type="text" id="n_quantity_out_roll_<?= $index ?>" class="form-control input-sm text-right" name="items[<?= $index ?>][n_quantity_out_roll]" value="<?= $row->n_quantity_out_roll ?>" onkeyup="angkahungkul(this);" readonly>
                        </td>
                        <td>
                            <select id="id_material_in_<?= $index ?>" data-type="material_in" class="select2 form-control input-sm" name="items[<?= $index ?>][id_material_in]" disabled>
                                <option value="<?= $row->id_material_in ?>" selected><?= "[$row->i_material_in] $row->e_material_name_in" ?></option>
                            </select>
                        </td>
                        <td>
                            <input type="hidden" id="i_satuan_code_in_<?= $index ?>" class="form-control input-sm" name="items[<?= $index ?>][i_satuan_code_in]" value="<?= $row->i_satuan_code_in ?>" readonly>
                            <input type="text" id="e_satuan_in_name_<?= $index ?>" class="form-control input-sm text-center" name="items[<?= $index ?>][e_satuan_in_name]" value="<?= $row->e_satuan_name_in ?>" readonly>
                        </td>
                        <td>
                            <input type="text" id="n_quantity_in_<?= $index ?>" class="form-control input-sm text-right" name="items[<?= $index ?>][n_quantity_in]" value="<?= $row->n_quantity_in ?>" onkeyup="angkahungkul(this);" readonly>
                        </td>
                        <td>
                            <input type="text" id="n_quantity_in_roll_<?= $index ?>" class="form-control input-sm text-right" name="items[<?= $index ?>][n_quantity_in_roll]" value="<?= $row->n_quantity_in_roll ?>" onkeyup="angkahungkul(this);" readonly>
                        </td>
                        <td><input type="text" id="e_remark_<?= $index ?>" class="form-control input-sm" name="items[<?= $index ?>][e_remark]" value="<?= $row->e_remark ?>" readonly></td>
                        <?php /*
                        <td class="text-center">
                            <button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                        </td>
                        */ ?>
                    </tr>
                <?php $index++; } ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: "100%"
        });        
        
    });

    
</script>