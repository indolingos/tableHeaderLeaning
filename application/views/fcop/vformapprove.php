<style>
    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r,
    .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before,
    #button-10 .knobs:after,
    #button-10 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-10 .knobs:before {
        content: '';
        left: 0px;
        background-color: #03A9F4;
    }

    #button-10 .knobs:after {
        content: 'Over Budget';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #F44336;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/approval'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Pembuat Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-2">Periode</label>
                        <label class="col-md-4">Keterangan</label>

                        <div class="col-sm-3">
                            <input type="hidden" name="id" id="id" class="form-control" value="<?php if ($head) echo $head->id; ?>" readonly>
                            <input type="hidden" name="ibagian" id="ibagian" class="form-control" value="<?= $bagian->i_bagian; ?>" readonly>
                            <input type="text" name="e_bagian_name" id="e_bagian_name" class="form-control input-sm" value="<?= $bagian->e_bagian_name; ?>" readonly>
                        </div>

                        <div class="col-sm-3">
                            <input type="hidden" name="id_supplier" id="id_supplier" class="form-control" value="<?= $supplier->id; ?>" readonly>
                            <input type="text" name="e_supplier_name" id="e_supplier_name" class="form-control input-sm" value="<?= $supplier->e_supplier_name; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="hidden" name="periode" id="periode" value="<?= $head->periode; ?>" readonly>
                            <?php $e_periode = substr($head->periode, 0, 4) . '-' . substr($head->periode, 4, 2); ?>
                            <input type="text" name="e_periode" id="e_periode" class="form-control input-sm" value="<?= $e_periode; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <textarea name="e_remark" id="e_remark" rows="4" class="form-control" readonly><?= $head->e_remark ?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2">Over Budget</label>
                        <div class="col-sm-2">
                            <div class="toggle-button-cover">
                                <div class="button-cover">
                                    <div class="button b2" id="button-10">
                                        <input type="checkbox" class="checkbox" name="over_budget" id="over_budget" disabled <?php if ($head->f_over_budget == 't') {
                                                                                                                                    echo "checked";
                                                                                                                                } ?>>
                                        <div class="knobs">
                                            <span>Budget</span>
                                        </div>
                                        <div class="layer"></div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="f_over_budget" id="f_over_budget" value="<?= $head->f_over_budget ?>">
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button hidden="true" type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>

                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <button type="button" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $head->id; ?>','3','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                            <button type="button" class="btn btn-danger btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $head->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                            <button type="button" class="btn btn-success btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $head->id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-6">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table tableFixHead inverse-table table-bordered class" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Kode</th>
                        <th class="text-center">Nama Barang</th>
                        <th class="text-center">Kategori Penjualan</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center">Jumlah FC</th>
                        <th class="text-center">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    $tot = 0;
                    foreach ($datadetail as $key) {
                        $i++;
                        $tot += $key["n_quantity"];
                    ?>
                        <tr>
                            <td class="text-center">
                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                            </td>
                            <td><?= $key["i_product_base"]; ?></td>
                            <td><?= $key["e_product_basename"] . ' - ' . $key["e_color_name"] . ' ' . $key['e_size_remark'] ?></td>
                            <td><?= $key["e_class_name"]; ?></td>
                            <td class="text-right"><?= number_format($key["v_harga"]); ?></td>
                            <td class="text-right"><?= $key["n_quantity"]; ?></td>
                            <td><?= $key["e_remark"]; ?></td>
                        </tr>
                    <?php }
                    ?>
                    <input style="width:50px" type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="5">TOTAL</th>
                        <th class="text-right"><?= number_format($tot); ?></th>
                        <th class="text-right"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.floatThead.min.js"></script>
<script>
    $(document).ready(function() {
        var $table = $('table.tableFixHead');
        $table.floatThead({
            responsiveContainer: function($table) {
                return $table.closest('.table-responsive');
            }
        });

        $('.select2').select2();
        $("#class").change(function(event) {
            $("#submit").click();
        });
    });
</script>