<style type="text/css">
    .select2-results__options {
        font-size: 14px !important;
    }

    .select2-selection__rendered {
        font-size: 12px;
    }

    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #ddd;
    }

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

    .nowrap {
        white-space: nowrap !important;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                        <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Periode Forecast Produksi</label>
                            <div class="col-sm-3">
                                <input type="text" id="i_bagian" name="i_bagian" class="form-control input-sm" required="" value="<?= $data_header->i_bagian ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="i_document" id="i_document"  class="form-control input-sm" value="<?= $data_header->i_document ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="d_document" name="d_document" class="form-control input-sm " required="" value="<?= $data_header->d_document ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <?php 
                                $_array = explode("-", $data_header->d_document);
                                $year = $_array[0];
                                $month = $_array[1];
                                $month = getBulan()[$month] ?? $month;
                                ?>
                                <input type="text" class="form-control input-sm" readonly value="<?= "$month $year"; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea id="e_remark" name="e_remark" class="form-control input-sm" placeholder="Isi keterangan jika ada!" readonly><?= $data_header->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','3','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Item Product -->
    <div class="white-box" id="detail">
        <div class="col-sm-6">
            <h3 class="box-title m-b-0">Detail Item Produk</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tbl_product" class="table color-table tableFixHead success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th class="text-center">Kode</th>
                            <th class="text-center">Nama Barang</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Supplier Makloon</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 0; $counter = 1; ?>
                        <?php foreach ($item_product as $row) { ?>
                            <tr>
                                <td class="text-center">
                                    <?= $counter ?>
                                    <input type="hidden" name="item[product][<?= $index ?>][id_product_base]" value="<?= $row->id_product_base ?>" readonly />
                                    <input type="hidden" name="item[product][<?= $index ?>][n_quantity]" value="<?= $row->n_qty ?>" readonly />
                                </td>
                                <td><?= $row->i_product_base ?></td>
                                <td><?= "$row->e_product_basename - $row->e_color_name" ?></td>
                                <td><?= $row->n_qty ?></td>
                                <td>
                                    <?php /*    
                                    <select name="item[product][<?= $index ?>][id_supplier_makloon]" class="form-control select-product"></select>
                                    */ ?>
                                    <input type="text" name="item[material][<?= $index ?>][e_supplier_name]" class="form-control input-sm" value="<?= $row->e_supplier_name ?>" readonly />
                                </td>
                                <td style="width: 100px;"><input type="text" name="item[product][<?= $index ?>][v_price]" class="form-control input-sm" value="<?= number_format($row->v_price, 2, ".", ",") ?>" readonly/></td>
                                <td style="width: 150px;"><input type="text" name="item[product][<?= $index ?>][e_remark]" class="form-control input-sm" placeholder="Keterangan" readonly></td>
                            </tr>
                        <?php $index++; $counter++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Item Material -->
    <div class="white-box" id="detail">
        <div class="col-sm-6">
            <h3 class="box-title m-b-0">Detail Item Material</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tbl_product" class="table color-table tableFixHead success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th class="text-center">Kode</th>
                            <th class="text-center">Nama Material</th>
                            <th class="text-center">Quantity
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Jumlah Forecast / Gelar * Set"></i>
                            </th>
                            <th class="text-center">Supplier Makloon</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $group = []; ?>
                        <?php $index = 0; $counter = 1; ?>
                        <?php foreach ($item_material as $row) { ?>
                            <?php if (!in_array($row->id_product_base, $group)) { ?>
                                <tr style="background: #00BFFF;">
                                    <td colspan="7">
                                        <span style="margin-left:5px"><?= "$row->i_product_base - $row->e_product_basename - $row->e_color_name"  ?></span>
                                    </td>
                                </tr>
                            <?php array_push($group, $row->id_product_base); $counter = 1; } ?>
                            <tr>
                                <td class="text-center">
                                    <?= $counter ?>
                                    <input type="hidden" name="item[material][<?= $index ?>][id_material]" value="<?= $row->id_material ?>" readonly />
                                    <input type="hidden" name="item[material][<?= $index ?>][n_quantity]" value="<?= $row->n_qty ?>" readonly />
                                    <input type="hidden" name="item[material][<?= $index ?>][v_gelar]" value="<?= $row->v_gelar ?>" readonly />
                                    <input type="hidden" name="item[material][<?= $index ?>][v_set]" value="<?= $row->v_set ?>" readonly />
                                    <!-- @params qty_result = n_quantity / v_gelar * v_set -->
                                    <input type="hidden" name="item[material][<?= $index ?>][qty_result]" value="<?= $row->qty_result ?>" readonly />
                                </td>
                                <td><?= $row->i_material ?></td>
                                <td><?= $row->e_material_name ?></td>
                                <td><?= $row->qty_result ?></td>
                                <td>
                                    <?php /*
                                    <select name="item[material][<?= $index ?>][id_supplier_makloon]" class="form-control select-material"></select>
                                    */ ?>
                                    <input type="text" name="item[material][<?= $index ?>][e_supplier_name]" value="<?= $row->e_supplier_name ?>" class="form-control input-sm" readonly />
                                </td>
                                <td style="width: 100px;"><input type="text" name="item[material][<?= $index ?>][v_price]" value="<?= number_format($row->v_price, 2, ".", ",") ?>" class="form-control input-sm" readonly/></td>
                                <td style="width: 150px;"><input type="text" name="item[material][<?= $index ?>][e_remark]" value="<?= $row->e_remark ?>" class="form-control input-sm" placeholder="Keterangan" readonly></td>
                            </tr>
                        <?php $index++; $counter++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Item Panel -->
    <div class="white-box" id="detail">
        <div class="col-sm-6">
            <h3 class="box-title m-b-0">Detail Item Panel</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tbl_product" class="table color-table tableFixHead success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th class="text-center">Kode</th>
                            <th class="text-center">Nama Bagian</th>
                            <th class="text-center">Quantity
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Jumlah Forecast / Qty Penyusun"></i>
                            </th>
                            <th class="text-center">Supplier Makloon</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $group = []; ?>
                        <?php $index = 0; $counter = 1; ?>
                        <?php foreach ($item_panel as $row) { ?>
                            <?php if (!in_array($row->id_product_base, $group)) { ?>
                                <tr style="background: #00BFFF;">
                                    <td colspan="7">
                                        <span style="margin-left:5px"><?= "$row->i_product_base - $row->e_product_basename - $row->e_color_name"  ?></span>
                                    </td>
                                </tr>
                            <?php array_push($group, $row->id_product_base); $counter = 1; } ?>
                            <tr>
                                <td class="text-center">
                                    <?= $counter ?>
                                    <input type="hidden" name="item[panel][<?= $index ?>][id_product_base]" value="<?= $row->id_product_base ?>" readonly />
                                    <input type="hidden" name="item[panel][<?= $index ?>][id_panel_item]" value="<?= $row->id_panel_item ?>" readonly />
                                    <input type="hidden" name="item[panel][<?= $index ?>][n_quantity]" value="<?= $row->n_qty ?>" readonly />
                                    <input type="hidden" name="item[panel][<?= $index ?>][n_qty_penyusun]" value="<?= $row->n_qty_penyusun ?>" readonly />
                                    <!-- @params qty_result = n_quantity * n_qty_penyusun -->
                                    <input type="hidden" name="item[panel][<?= $index ?>][qty_result]" value="<?= $row->qty_result ?>" readonly />
                                </td>
                                <td><?= $row->i_panel ?></td>
                                <td><?= $row->bagian ?></td>
                                <td><?= $row->qty_result ?></td>
                                <td>
                                    <?php /* <select name="item[panel][<?= $index ?>][id_supplier_makloon]" class="form-control select-panel"></select> */?>
                                    <input type="text" name="item[material][<?= $index ?>][e_supplier_name]" value="<?= $row->e_supplier_name ?>" class="form-control input-sm" readonly />
                                </td>
                                <td style="width: 100px;"><input type="text" name="item[panel][<?= $index ?>][v_price]" value="<?= number_format($row->v_price, 2, ".", ",") ?>" class="form-control input-sm" readonly/></td>
                                <td style="width: 150px;"><input type="text" name="item[panel][<?= $index ?>][e_remark]" value="<?= $row->e_remark ?>" class="form-control input-sm" placeholder="Keterangan" readonly></td>
                            </tr>
                        <?php $index++; $counter++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
</form>
<script>
    $(function() {
        popover();
        $(".table_fixed").freezeTable({
          'columnNum' : 3,
          'scrollable': true,
        });
    })
</script>