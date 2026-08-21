<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div class="col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-6">Menu</label>
                        <label class="col-sm-6">Keterangan</label>

                        <div class="col-sm-6">
                            <input type="text" class="form-control" value="<?= $data->i_menu . ' - ' . $data->e_menu; ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" value="<?= $data->e_remark; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Tolerance Item</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table font-11 success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th class="text-center" style="width: 10%;">Priority</th>
                        <th class="text-center" style="width: 30%;">Ref Type</th>
                        <th class="text-center" style="width: 15%;">ID Ref</th>
                        <th class="text-center" style="width: 25%;">Tol Type</th>
                        <th class="text-center" style="width: 15%;">Tolerance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($detail) {
                        $i = 0;
                        foreach ($detail as $item) {
                            $i++;
                    ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td><input type="text" class="form-control input-sm" value="<?= $item->n_priority; ?>" readonly></td>
                                <td><input type="text" class="form-control input-sm" value="<?= $item->reference_type_name; ?>" readonly></td>
                                <td><input type="text" class="form-control input-sm" value="<?= $item->id_reference; ?>" readonly></td>
                                <td><input type="text" class="form-control input-sm" value="<?= $item->e_tolerance_type; ?>" readonly></td>
                                <td><input type="text" class="form-control input-sm" value="<?= $item->n_tolerance; ?>" readonly></td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>