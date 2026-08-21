<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

    .bold {
        font-weight: bold;
    }

    .font12 {
        font-size: 12px !important;
        font-weight: 500 !important;
    }

    .nowrap {
        white-space: nowrap !important;
    }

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
        content: 'Stok Daerah';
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

    #button-100 .knobs:before,
    #button-100 .knobs:after,
    #button-100 .knobs span {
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

    #button-100 .knobs:before {
        content: '';
        left: 0px;
        background-color: #03A9F4;
    }

    #button-100 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-100 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-100 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-100 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #F44336;
    }

    #button-100 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-100 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Jenis Jasa</label>
                        <div class="col-sm-3">
                            <input type="hidden" id="id" name="id" readonly="" class="form-control input-sm" value="<?= @$data->id; ?>">
                            <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->e_bagian_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->i_document; ?>">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm date" readonly value="<?= @$data->d_document; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->e_type_makloon_name; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Customer</label>
                        <label class="col-md-3">Nomor Referensi OM</label>
                        <label class="col-md-3">Nomor Referensi SJ</label>
                        <label class="col-md-3">Tanggal Referensi</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" readonly value="<?= @$data->e_customer_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->i_referensi_om; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->i_referensi_sj; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" value="<?= @$data->d_referensi_om; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-12">
                            <textarea class="form-control" readonly=""><?= @$data->e_remark; ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group row">
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                            <?php if ($data->id_referensi_makloon == null) { ?>
                                <div class="col-sm-3">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                            <?php } ?>
                            <div class="col-sm-<?= ($data->id_referensi_makloon != null) ? '4' : '3' ?>">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col-sm-<?= ($data->id_referensi_makloon != null) ? '4' : '3' ?>">
                                <?php $act_label = 'Delete';
                                $act_id = "hapus";
                                if ((int) $data->id_referensi_makloon > 0) {
                                    $act_label = 'Reject';
                                    $act_id = "reject";
                                }
                                ?>
                                <button type="button" id="<?= $act_id ?>" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2"></i><?= $act_label ?></button>
                            </div>
                            <div class="col-sm-<?= ($data->id_referensi_makloon != null) ? '4' : '3' ?>">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                        <?php } elseif ($data->i_status == '2') { ?>
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-6">
                                <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $i = 0;
if ($datadetail) { ?>
    <div class="white-box" id="detail">
        <div class="col-sm-12">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table nowrap success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%">No</th>
                            <th class="text-center">Kode</th>
                            <th class="text-center">Nama Barang</th>
                            <th class="text-center">Warna</th>
                            <th class="text-center">Size</th>
                            <th class="text-center">Qty Order</th>
                            <th class="text-center">Qty Realisasi</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Disc 1(%)</th>
                            <th class="text-center">Disc 2(%)</th>
                            <th class="text-center">Disc 3(%)</th>
                            <th class="text-center">Disc (Rp.)</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="font12">
                        <?php $total_qty = 0;
                        $total_qty_sj = 0;
                        foreach ($datadetail as $key) {
                            $i++;
                            $total_qty += $key->n_quantity;
                            $total_qty_sj += $key->n_quantity_sj; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td><?= $key->i_product_jasa; ?></td>
                                <td><?= $key->e_product_jasa_name; ?></td>
                                <td><?= $key->e_color_name; ?></td>
                                <td><?= $key->e_size_remark ?></td>
                                <td class="text-right"><?= $key->n_quantity; ?></td>
                                <td class="text-right"><?= $key->n_quantity_sj; ?></td>
                                <td class="text-right"><?= number_format($key->v_price); ?></td>
                                <td class="text-right"><?= $key->n_diskon1; ?></td>
                                <td class="text-right"><?= $key->n_diskon2; ?></td>
                                <td class="text-right"><?= $key->n_diskon3; ?></td>
                                <td class="text-right"><?= number_format($key->v_diskon_tambahan); ?></td>
                                <td class="text-right"><?= number_format($key->v_total); ?></td>
                                <td><?= $key->e_remark; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot class="bold">
                        <tr>
                            <th class="text-right" colspan="5">Total Qty :</th>
                            <th class="text-right"><?= number_format($total_qty); ?></th>
                            <th class="text-right"><?= number_format($total_qty_sj); ?></th>
                            <th class="text-right" colspan="5">Total :</th>
                            <th class="text-right"><?= number_format($data->v_bruto); ?></th>
                            <th></th>
                        </tr>
                        <tr>
                            <th class="text-right" colspan="12">Diskon :</th>
                            <th class="text-right"><?= number_format($data->v_discount); ?></th>
                            <th></th>
                        </tr>
                        <tr>
                            <th class="text-right" colspan="12">Harga Jual :</th>
                            <th class="text-right"><?= number_format($data->v_dpp); ?></th>
                            <th></th>
                        </tr>
                        <tr>
                            <th class="text-right" colspan="12">DPP :</th>
                            <th class="text-right"><?= number_format($data->v_dpp_lain); ?></th>
                            <th></th>
                        </tr>
                        <tr <?= ($this->session->userdata('f_plus_ppn') == 't') ? '' : 'hidden' ?>>
                            <th class="text-right" colspan="12">PPN :</th>
                            <th class="text-right"><?= number_format($data->v_ppn); ?></th>
                            <th></th>
                        </tr>
                        <tr>
                            <th class="text-right" colspan="12">Grand Total :</th>
                            <th class="text-right"><b><?= number_format($data->v_netto); ?></b></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="white-box">
        <div class="card card-outline-danger text-center text-dark">
            <div class="card-block">
                <footer>
                    <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                </footer>
            </div>
        </div>
    </div>
<?php } ?>
<script>
    $(document).ready(function() {
        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#reject').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '4', '<?= $dfrom . "','" . $dto; ?>');
        });
    });
</script>