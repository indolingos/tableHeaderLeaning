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
                        <label class="col-md-3">Kode Kategori Partner</label>
                        <label class="col-md-3">Nama Kategori Partner</label>
                        <label class="col-md-2 text-center">Customer Group</label>
                        <label class="col-md-2 text-center">Filter Cari (Hanya untuk Customer)</label>
                        <label class="col-md-2 text-center">Supplier Group</label>
                        <div class="col-sm-3">
                            <input type="text" name="isuppliergroup" class="form-control" value="<?= $data->i_supplier_group; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="isuppliergroupname" class="form-control" value="<?= $data->e_supplier_group_name; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="checkbox" name="fcustomer" disabled <?= ($data->f_customer == 't') ? 'checked' : '' ?> class="form-check-input form-control input-sm">
                        </div>
                        <div class="col-sm-2">
                            <input type="checkbox" name="fcari" disabled <?= ($data->f_status_cari == 't') ? 'checked' : '' ?> class="form-check-input form-control input-sm">
                        </div>
                        <div class="col-sm-2">
                            <input type="checkbox" name="fsupplier" disabled <?= ($data->f_supplier == 't') ? 'checked' : '' ?> class="form-check-input form-control input-sm">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-8 col-sm-5">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder;?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>