<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Produk Utama</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-6">
                            <!-- <select type="text" id="id_product_base" name="id_product_base" class="form-control input-sm select2"></select> -->
                            <input type="text" class="form-control input-sm" value='<?= "$data_header->i_product_base - $data_header->e_product_basename - $data_header->e_color_name ($data_header->i_size)" ?>' readonly>
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" name="e_remark" rows="3" class="form-control input-sm" value="" placeholder="Isi keterangan jika ada!" readonly><?= $data_header->e_remark ?></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" id="submit" class="btn btn-success btn-block btn-sm" onclick="return validasi();" disabled><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2" disabled><i class="fa fa-lg fa-plus mr-2"></i>Item</button>
                        </div>
                        <div class="col-sm-6">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="row">
        <div class="col-sm-11">
            <h3 class="box-title m-b-0">Item Bundling</h3>
        </div>        
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: 48%;">Produk</th>
                            <th class="text-right" style="width: 8%;">Quantity</th>
                            <th style="width: 36%;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $index = 0; ?>
                    <?php foreach($data_detail as $row) { ?>
                        <tr>
                            <td class="text-center"><span class="counter"><?= $index +1 ?></span></td>
                            <td>
                                <input type="text" class="form-control input-sm" value="<?= "$row->i_product_base - $row->e_product_basename - $row->e_color_name ($row->i_size)" ?>" readonly>
                            </td>
                            <td>
                                <input type="number" name="item[<?= $index ?>}][n_qty]" min="1" value="<?= $row->n_qty ?>" class="form-control input-sm text-right qty" readonly/>
                            </td>
                            <td>
                                <textarea type="text" name="item[<?= $index ?>}][e_remark]" value="<?= $row->e_remark ?>" class="form-control input-sm" placeholder="keterangan" readonly></textarea>
                            </td>
                        </tr>
                    <?php $index++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');
    });
</script>