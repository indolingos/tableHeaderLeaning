<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>


            <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div id="pesan"></div>
                    <div class="form-group row">
                        <label class="col-md-4">Kode Group Barang</label>
                        <label class="col-md-4">Nama Group Barang</label>
                        <label class="col-md-2 text-center" for="f_jual">Status Jual</label>
                        <label class="col-md-2 text-center" for="f_persediaan">Status Persediaan (Accounting)</label>
                        <div class="col-sm-4">
                            <input type="text" name="igroupbrg" class="form-control" required="" maxlength="5" onkeyup="gede(this)" value="<?= $data->i_kode_group_barang; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="egroupname" class="form-control" required="" value="<?= $data->e_nama_group_barang; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <?php $checked = $data->f_jual == 't' ? 'checked' : ''; ?>
                            <input type="checkbox" class="form-control" name="f_jual" id="f_jual" <?= $checked ?>>
                        </div>
                        <div class="col-sm-2">
                            <?php $checked = $data->f_persediaan == 't' ? 'checked' : ''; ?>
                            <input type="checkbox" class="form-control" name="f_persediaan" id="f_persediaan" <?= $checked ?>>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-5">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
