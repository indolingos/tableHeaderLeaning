<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #ddd;
    }
</style>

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
        background-color: #F44336;
    }

    #button-10 .knobs:after {
        content: 'Ya';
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
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }

    /* Button 11 */
    #button-11 .knobs:before,
    #button-11 .knobs:after,
    #button-11 .knobs span {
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

    #button-11 .knobs:before {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-11 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-11 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-11 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-11 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-11 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-11 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>

<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?> -->
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
                </div>
                <div class="panel-body">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <?php if ($head) {
                        ?>
                            <div class="form-group row">
                                <label class="col-md-3">Bagian Pembuat</label>
                                <label class="col-md-3">Nomor Dokumen</label>
                                <label class="col-md-3">Tanggal Dokumen</label>
                                <label class="col-md-3">Customer</label>
                                <div class="col-md-3">
                                    <input type="text" readonly="" class="form-control input-sm" value="<?= $head->e_bagian_name; ?>">
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" readonly="" class="form-control input-sm" value="<?= $head->i_document; ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control input-sm date" readonly value="<?= $head->d_document; ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control input-sm" readonly value="<?= $head->e_customer_name; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3">Area</label>
                                <label class="col-md-3">Salesman</label>
                                <label class="col-md-3">Nomor Pajak</label>
                                <label class="col-md-3">Tanggal Pajak</label>
                                <div class="col-sm-3">
                                    <input type="text" name="e_area_name" id="e_area_name" class="form-control input-sm" value="<?= $head->e_area; ?>" readonly>
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" name="e_salesman_name" id="e_salesman_name" class="form-control input-sm" value="<?= $head->e_sales; ?>" readonly>
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" name="ipajak" id="ipajak" class="form-control input-sm" value="<?= $head->i_pajak; ?>" readonly>
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" name="dpajak" id="dpajak" class="form-control input-sm" value="<?= $head->d_pajak; ?>" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Keterangan</label>
                                <label class="col-md-3">Insentif</label>
                                <label class="col-md-3">Masalah</label>
                                <?php /*
                                <label class="col-md-2">Tgl Terima Faktur</label>
                                <label class="col-md-2">Tgl Jatuh Tempo</label>
                                <div class="col-sm-2">
                                    <input type="text" name="dreceivefaktur" id="dreceivefaktur" class="form-control input-sm" value="<?= $head->d_terima_faktur; ?>" readonly="">
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" name="djatuhtempo" id="djatuhtempo" class="form-control input-sm" value="<?= $head->d_jatuh_tempo; ?>" readonly>
                                </div>
                                */ ?>
                                <div class="col-sm-6">
                                    <textarea class="form-control input-sm" name="eremark" placeholder="Isi keterangan jika ada!" readonly><?= $head->e_remark; ?></textarea>
                                </div>
                                <div class="col-sm-3">
                                    <div class="toggle-button-cover">
                                        <div class="button-cover">
                                            <div class="button b2" id="button-10">
                                                <input type="checkbox" class="checkbox" name="f_insentif" id="f_insentif" <?= ($head->f_insentif == 't') ? 'checked' : '' ?> disabled>
                                                <div class="knobs">
                                                    <span>Tidak</span>
                                                </div>
                                                <div class="layer"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="toggle-button-cover">
                                        <div class="button-cover">
                                            <div class="button b2" id="button-10">
                                                <input type="checkbox" class="checkbox" name="f_masalah" id="f_masalah" <?= ($head->f_masalah == 't') ? 'checked' : '' ?> disabled>
                                                <div class="knobs">
                                                    <span>Tidak</span>
                                                </div>
                                                <div class="layer"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if (@$head->id_jenis_pph != null) { ?>

                                <div class="form-group row">
                                    <div class="col-md-2">
                                        <label for="id_jenis_pph">Jenis PPH</label>
                                        <input type="hidden" name="id_jenis_pph" id="id_jenis_pph" value="<?= $head->id_jenis_pph ?>" readonly>
                                        <input type="text" class="form-control input-sm" name="e_jenis_name" id="e_jenis_name" value="<?= $head->e_jenis_name ?>" readonly>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="n_tarif_pph">Tarif PPH (%)</label>
                                        <input type="text" class="form-control input-sm text-right" name="n_tarif_pph" id="n_tarif_pph" value="<?= formatRoundOrInt($head->n_tarif_pph, 2) ?>" readonly>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="v_tarif_pph">Tarif PPH (Rp)</label>
                                        <input type="text" class="form-control input-sm text-right" name="v_tarif_pph" id="v_tarif_pph" value="<?= formatRoundOrInt($head->v_tarif_pph, 2) ?>" readonly>
                                    </div>
                                </div>

                            <?php } ?>


                            <div class="row">
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                </div>
                            </div>
                    </div>
                    <div class="col-md-12">
                    <?php
                        } else {
                            $read = "disabled";
                            echo "<table class=\"table table-striped bottom\" style=\"width:100%;\"><tr><td colspan=\"6\" style=\"text-align:center;\">Maaf Tidak Ada Data!</td></tr></table>";
                        } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    if ($detail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Barang</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%">No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Harga</th>
                                <th class="text-right">Disc 1</th>
                                <th class="text-right">Disc 2</th>
                                <th class="text-right">Disc 3</th>
                                <th class="text-right">Total</th>
                                <th class="text-right">Harga Jual</th>
                                <th class="text-right">DPP</th>
                                <th class="text-right">PPN</th>
                                <th class="text-right">Netto</th>
                                <th class="text-center">Keterangan</th>
                                <!--  <th class="text-center" width="3%">Act</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $no = 1;
                            $group = "";
                            if ($detail) {
                                foreach ($detail as $key) {
                                    if ($group != $key->id_document_sj) { ?>
                                        <tr class="pudding">
                                            <td colspan="16">Nomor Order : <b><?= $key->i_referensi_opom; ?></b> / Nomor SJ : <b><?= $key->i_document; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal SJ : <b><?= $key->d_document; ?></b></td>
                                        </tr>
                                    <?php $no = 1;
                                    }
                                    $group = $key->id_document_sj;
                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $no; ?>
                                            <input type="hidden" name="id_item_<?= $i; ?>" value="<?= $key->id; ?>">
                                        </td>
                                        <td><?= $key->i_product; ?></td>
                                        <td><?= $key->e_product_name; ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->n_quantity, 4); ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->v_price, 4); ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->n_diskon1, 4); ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->n_diskon2, 4); ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->n_diskon3, 4); ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->v_total, 4); ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->v_dpp, 4); ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->v_dpp_new, 4); ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->v_ppn, 4); ?></td>
                                        <td class="text-right"><?= formatRoundOrInt($key->v_netto, 4); ?></td>
                                        <td><?= $key->e_remark; ?></td>
                                    </tr>
                            <?php ++$i;
                                    ++$no;
                                }
                            } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">Total :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_kotor); ?>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">Diskon :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_diskon); ?></td>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">Harga Jual :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_dpp); ?></td>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">DPP :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_dpp_new); ?></td>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">PPN :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_ppn); ?></td>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">Grand Total :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_bersih); ?></td>
                                <td colspan="6"></td>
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
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>