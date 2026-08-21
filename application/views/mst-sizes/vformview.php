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
                        <label class="col-md-3">Kode Size</label>
                        <label class="col-md-3">Nama Size</label>
                        <label class="col-md-6">Keterangan pada dokumen / cetak</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_size" class="form-control" onkeyup="gede(this)" required=""  value="<?= $data->i_size; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_size_name" class="form-control" required="" value="<?= $data->e_size_name; ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="e_remark" id="e_remark" class="form-control" placeholder="contoh: SMALL (Usia 6 - 12 Tahun)" value="<?= $data->e_remark ?>" readonly>
                        </div> 
                    </div>  
                    <div class="form-group row">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>  
                </div>
            </div>
        </div>
    </div>
</div>