<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <input type="hidden" name="id" id="id" value="<?= $data->i_transfer_keluar ?>" />
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Bank</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" onchange="number();" class="form-control select2" readonly>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <?php $selected = ($row->i_bagian == $data->i_bagian) ? "selected" : '';  ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= $selected ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_transfer_keluar_id" id="i_transfer_keluar_id" readonly autocomplete="off" class="form-control input-sm" value="<?= $data->i_transfer_keluar_id ?>">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_transfer_keluar" name="d_transfer_keluar" class="form-control input-sm date" readonly value="<?= date('d-m-Y', strtotime($data->d_transfer_keluar)) ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="i_bank" id="i_bank" class="form-control select2" readonly>
                                <?php if ($bank) {
                                    foreach ($bank as $row): ?>
                                        <?php $selected = ($row->id == $data->i_bank) ? 'selected' : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>>
                                            <?= "[$row->i_bank] $row->e_bank_name"; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nama Supplier</label>
                        <label class="col-md-3">Jumlah</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="i_supplier" id="i_supplier" class="form-control select2" readonly>
                                <option value="<?= $data->i_supplier ?>"><?= $data->e_supplier_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="v_jumlah" id="v_jumlah" class="form-control input-sm" placeholder="Input Jumlah Transfer" value="<?= number_format($data->v_jumlah, 0, ".", ",") ?>" readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm" name="e_remark" placeholder="Note ..." readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm"
                                onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');">
                                <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm"
                                onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');">
                                <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-success btn-block btn-sm"
                                onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');">
                                <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>