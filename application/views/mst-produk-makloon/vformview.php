<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= encrypt_url($search) ?>/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Produk Utama</label>
                        <label class="col-md-6">Jenis Makloon</label>
                        <div class="col-sm-6">
                            <input type="text" id="id_product_base" name="id_product_base" class="form-control input-sm" value="<?= $data_header[0]->text_product_header ?>">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" id="id_type_makloon" name="id_type_makloon" class="form-control input-sm" value="<?= $data_header[0]->text_type_makloon ?>">
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <!-- <div class="col-sm-3">
                            <button type="button" id="submit" class="btn btn-success btn-block btn-sm" onclick="return validasi();" disabled><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2" disabled><i class="fa fa-lg fa-plus mr-2"></i>Item</button>
                        </div> -->
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform/index/<?= encrypt_url($search) ?>","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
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
            <h3 class="box-title m-b-0">Item Produk Makloon</h3>
        </div>        
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: 40%;">Perusahaan</th>
                            <th style="width: 52%;">Produk</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $index = 0; ?>
                    <?php foreach($data_header as $row) { ?>
                        <tr>
                            <td class="text-center"><span class="counter"><?= $index +1 ?></span></td>
                            <td>
                                <input name="item[<?= $index ?>][id_company_customer]" class="form-control input-sm select_company" value="<?= $row->text_company ?>" readonly>
                            </td>
                            <td>
                                <input name="item[<?= $index ?>][id_product_customer]" class="form-control input-sm select_product" value="<?= $row->text_product_item ?>" readonly>
                                <input type="hidden" name="item[<?= $index ?>][e_tabel_name]" value="<?= $row->e_tabel_name ?>" />
                                <input type="hidden" name="item[<?= $index ?>][id]" value="<?= $row->id ?>" />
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
        $('.select2').select2({
            width: "100%",
        });
        showCalendar('.date');
    });
</script>