<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>
                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="i_spg">Kode SPG</label>
                                <input type="text" name="i_spg" id="i_spg" value="<?= $data->i_spg ?>" class="form-control input-sm" placeholder="Kode SPG" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="e_spg_name">Nama SPG</label>
                                <input type="text" name="e_spg_name" id="e_spg_name" value="<?= $data->e_spg_name ?>" class="form-control input-sm" placeholder="Nama SPG" readonly>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label for="id_Area">Area</label>
                                <input type="text" name="id_area" id="id_area" value="<?= $data->e_area ?>" class="form-control input-sm" placeholder="Area" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="e_telepon">No Telp</label>
                                <input type="text" name="e_telepon" id="e_telepon" value="<?= $data->e_telepon ?>" class="form-control input-sm" placeholder="0812XXXXXXXX" oninput="this.value = this.value.replace(/[^0-9\-]/g, '');" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="e_alamat">Alamat</label>
                                <textarea class="form-control input-sm" name="e_alamat" id="e_alamat" placeholder="Alamat SPG" readonly><?= $data->e_alamat ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>