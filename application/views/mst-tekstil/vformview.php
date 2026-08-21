<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
        
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Material / Kain</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-6">
                            <select name="id_material" id="id_material" class="form-control select2" disabled>
                                <option value="<?= $data->id_material ?>" selected><?= "$data->i_material - $data->e_material_name" ?></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea name="e_remark" class="form-control" placeholder="Keterangan" disabled><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <!-- <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm mr-1"
                                onclick=""> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button> -->
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm"
                                onclick='show("<?= $folder; ?>/cform","#main")'><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="col-sm-12" style="display: flex; margin-bottom:20px">
        <h3 class="box-title m-b-0">Komposisi Material Benang</h3>
        <!-- <button type="button" id="addrow" class="btn btn-info btn-sm" style="position: absolute; right: 8px; top: 8px">
            <i class="fa fa-plus mr-2"></i> Item
        </button> -->
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8"
                cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width:4%;">No</th>
                        <th class="text-center" style="width:auto;">Material</th>
                        <th class="text-center" style="width:8%;">Persentase</th>
                        <th class="text-center" style="width:24%;">Keterangan</th>
                        <!-- <th class="text-center" style="width:4%;">Act</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0; ?>
                    <?php foreach ($detail->result() as $row) { ?>
                        <tr>
                            <td style="text-align: center;">
                                <spanx id="snum'<?= $index ?>'"><?= $index +1 ?></spanx>
                            </td>
                            <td>
                                <select id="id_material<?= $index ?>" class="form-control input-sm select2" name="item[<?= $index ?>][id_material]" required disabled>
                                    <option value="<?= $row->id_material ?>" selected><?= "$row->i_material - $row->e_material_name" ?></option>
                                </select>
                            </td>
                            <td>
                                <input type="text" id="n_persen'<?= $index ?>'" class="form-control text-right input-sm inputitem" autocomplete="off" name="item[<?= $index ?>][n_persen]" value="<?= $row->n_persen ?>" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);" required disabled>
                            </td>
                            <td>
                                <input type="text" id="e_remark'<?= $index ?>'" class="form-control text-right input-sm inputitem" autocomplete="off" name="item[<?= $index ?>][e_remark]" value="<?= $row->e_remark ?>" disabled>
                            </td>
                        </tr>
                    <?php $index++; } ?>
                </tbody>
            </table>
            <input type="hidden" name="jml" id="jml" value="0">
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $(".select2").select2();
});
</script>
