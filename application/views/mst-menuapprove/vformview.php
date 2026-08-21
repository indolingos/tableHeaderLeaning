<style>
.font-11 {
    padding-left: 3px;
    padding-right: 3px;
    font-size: 11px;
    height: 20px;
}

.font-12 {
    padding-left: 3px;
    padding-right: 3px;
    font-size: 12px;
}
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?=$title_list;?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-12">Menu</label>
                        <!-- <label class="col-sm-6">Departement</label> -->

                        <div class="col-sm-12">
                            <select name="imenu" id="imenu" class="form-control select2" required="" disabled>
                                <?php if ($menu) {
                                    foreach ($menu as $row):?>
                                        <option value="<?= $row->i_menu;?>" <?= ($row->i_menu == $data->i_menu) ? 'selected' : '' ?>>
                                            <?= $row->e_menu;?>
                                        </option>
                                <?php endforeach; 
                                } ?>
                            </select>
                        </div>
                        <!-- <div class="col-sm-6">
                            <select name="idepartement" id="idepartement" class="form-control select2" required="">
                            </select>
                        </div> -->
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2"
                                onclick="show('<?= $folder;?>/cform/index/','#main')"> <i
                                    class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Menu Approve</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table font-11 success-table table-bordered class" cellpadding="8"
                cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th class="text-center" style="width: 30%;">Level</th>
                        <th class="text-center" style="width: 30%;">Urut</th>
                        <th class="text-center" style="width: 30%;">Departement</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 0;
                    $count = 0;
                    foreach(json_decode($data->menu_approve_detail) as $key) {
                        $counter++;
                        $count++;
                        ?>
                        <tr>
                            <td style="text-align: center;"><spanx id="snum<?= $counter ?>"><?= $count ?></spanx></td>
                            <td><select data-urut="<?= $counter ?>" id="ilevel<?= $counter ?>" name="ilevel[]" class="form-control input-sm select-level select2" required disabled>
                                <option value="<?= $key->i_level ?>" selected><?= $key->e_level_name ?></option>
                            </select></td>
                            <td><input type="text" readonly id="nurut<?= $counter ?>" name="nurut[]" placeholder="klik untuk pilih" class="form-control input-sm n-urut" value="<?= $key->n_urut ?>" readonly required></td>
                            <td><select data-urut="<?= $counter ?>" id="idepartement<?= $counter ?>" name="idepartement[]" class="form-control input-sm select2" disabled>
                                <option value="<?= $key->i_departement ?>" selected><?= $key->e_departement_name ?></option>
                            </select></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<input type="hidden" name="jml" id="jml" value="<?= $counter ?>">
<script>
$(document).ready(function() {
    $('.select2').select2({
        width: '100%',
    });
});

</script>