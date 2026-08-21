<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-2">Tanggal Dokumen</label>
                        <label class="col-md-3">No Dokumen</label>
                        <label class="col-md-2">Debet</label>
                        <label class="col-md-2">Kredit</label>
                        <div class="col-sm-3">
                            <select name="id_bagian" id="id_bagian" class="form-control select2" disabled>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_bagian) ? 'selected' : ''; ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?= formatdmY($data->d_document); ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" required readonly autocomplete="off" maxlength="17" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                <input type="hidden" name="id" required readonly autocomplete="off" class="form-control input-sm" value="<?= $data->id; ?>">
                                <input type="hidden" id="id" required readonly autocomplete="off" class="form-control input-sm" value="<?= encrypt_url($data->id); ?>">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input-group">
                                <input type="text" readonly id="v_debet" placeholder="Debet" class="form-control input-sm text-right" value="0" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input-group">
                                <input type="text" readonly id="v_kredit" placeholder="kredit" class="form-control input-sm text-right" value="0" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm"
                                onclick="statuschange('<?= $folder . "','" . $id; ?>','3','<?= $dfrom . "','" . $dto . "', 'all"; ?>');">
                                <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm"
                                onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto . "', 'all"; ?>');">
                                <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-success btn-block btn-sm"
                                onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto . "', 'all"; ?>');">
                                <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Transaksi</h3>
                    </div>
                    <div class="col-sm-1" style="text-align: right;">
                        -
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledetail" class="table color-table table-bordered class"
                                cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center table-info" width="5%" valign="center">No</th>
                                        <th class="text-center table-info" width="20%" valign="center">CoA</th>
                                        <th class="text-center table-success" width="20%" valign="center">Debet</th>
                                        <th class="text-center table-danger" width="20%" valign="center">Kredit</th>
                                        <th class="text-center table-info" width="40%" valign="center">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    if ($detail) {
                                        foreach ($detail as $key) {
                                            $i++; ?>
                                            <tr class="item">
                                                <td class="text-center" valign="center">
                                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                                </td>
                                                <td><?= $key->coa; ?></td>
                                                <td class="text-right"><?= number_format($key->v_debet, 2); ?><input type="hidden" autocomplete="off" onfocus="if($(this).val()==0){$(this).val('');};" onblur="if($(this).val()==''){$(this).val(0);};" onkeyup="angkahungkul(this); hetang(); reformat(this);" class="form-control text-right input-sm v_debet" value="<?= $key->v_debet; ?>" id="v_debet_item<?= $i; ?>" name="v_debet_item[]"></td>
                                                <td class="text-right"><?= number_format($key->v_credit, 2); ?><input type="hidden" autocomplete="off" onfocus="if($(this).val()==0){$(this).val('');};" onblur="if($(this).val()==''){$(this).val(0);};" onkeyup="angkahungkul(this); hetang(); reformat(this);" class="form-control text-right input-sm v_kredit" value="<?= $key->v_credit; ?>" id="v_kredit_item<?= $i; ?>" name="v_kredit_item[]"></td>
                                                <td class="text-left"><?= $key->e_remark; ?></td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                                <input type="hidden" id="jml" name="jml" value="<?= $i; ?>">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        hetang();
    });

    function hetang() {
        let v_debet = 0;
        $("#tabledetail tbody tr td .v_debet").each(function() {
            v_debet += parseFloat(formatulang($(this).val()));
        });
        $('#v_debet').val(formatcemua(v_debet));
        let v_kredit = 0;
        $("#tabledetail tbody tr td .v_kredit").each(function() {
            v_kredit += parseFloat(formatulang($(this).val()));
        });
        $('#v_kredit').val(formatcemua(v_kredit));
    }
</script>
