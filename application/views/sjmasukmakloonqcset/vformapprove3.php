<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/approve'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main');"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-2">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-2">Tanggal Dokumen</label>
                        <label class="col-md-3">Surat Jalan Dari Supplier</label>
                        <label class="col-md-2">Tanggal Supplier</label>
                        <div class="col-sm-2">
                            <input type="text" readonly="" class="form-control input-sm" name="ibagian" id="ibagian" value="<?= $data->e_bagian_name; ?>">
                            <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian; ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="hidden" name="idocumentold" id="isjold" value="<?= $data->i_document; ?>">
                                <input type="text" name="idocument" id="isj" required="" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" value="<?= $data->d_document; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="idocumentsup" name="idocumentsup" class="form-control input-sm" required="" value="<?= $data->i_document_supplier; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="dsupplier" name="dsupplier" class="form-control input-sm date" required="" value="<?= $data->d_supplier; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3">Partner</label>
                        <label class="col-sm-3">Tipe Makloon</label>
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-3">Nomor OM: <span class="font-italic text-danger">(Opsional)</span></label>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" name="ipartner" id="ipartner" value="<?= $data->e_supplier_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" name="itype" id="itype" value="<?= $data->e_type_makloon_name; ?>">
                            <input type="hidden" name="itypeold" id="itypeold" value="<?= $data->id_type_makloon; ?>">
                        </div>
                        <?php /*
                        <div class="col-sm-3" id="eks">
                            <select name="ireffeks" id="ireffeks" multiple="multiple" class="form-control select2" value="<?= $data->i_document_ref ?>">
                            </select>
                        </div>
                        */ ?>
                        <div class="col-sm-3">
                            <?php $list_document_ref = []; ?>
                            <?php foreach ($datadetail as $row) { ?>
                                <?php if (in_array($row->i_document, $list_document_ref)) continue; ?>
                                <?php array_push($list_document_ref, $row->i_document); ?>
                            <?php }
                            $list_document_ref = join("\n", $list_document_ref);
                            ?>
                            <textarea name="ireffeks" rows="5" class="form-control input-sm" readonly=""><?= @$list_document_ref ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <?php $list_document_om = []; ?>
                            <?php foreach ($datadetail as $row) { ?>
                                <?php if (in_array($row->i_document_om, $list_document_om)) continue; ?>
                                <?php array_push($list_document_om, $row->i_document_om); ?>
                            <?php }
                            $list_document_om = join("\n", $list_document_om);
                            ?>
                            <!-- <input type="text" id="i_document_om" name="i_document_om" class="form-control input-sm" value="<?= @$list_document_om ?>" placeholder="OM-YYMM-PCK-0001" readonly> -->
                            <textarea name="i_document_om" rows="5" class="form-control input-sm" readonly=""><?= @$list_document_om ?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-6">
                            <textarea type="text" name="eremarkh" placeholder="Isi keterangan jika ada!!!" rows="4" class="form-control input-sm" maxlength="250" readonly=""><?= $data->e_remark; ?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <button type="button" id="cr" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                            <button type="button" id="rj" class="btn btn-danger btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                            <button id="submit" type="button" class="btn btn-success btn-rounded btn-sm" onclick="return konfirm();"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $i = 0;
if ($datadetail) { ?>
    <div class="white-box" id="detail">
        <div class="col-sm-3">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3%;">No</th>
                            <th class="text-center" style="width: 15%;">No Dokumen Keluar</th>
                            <th class="text-center" style="width: 35%;">Nama Panel</th>
                            <th class="text-center" style="width: 15%;">Warna</th>
                            <th class="text-center" style="width: 6%;">Qty Penyusun</th>
                            <th class="text-center" style="width: 6%;">Qty Kirim</th>
                            <th class="text-center" style="width: 6%;">Qty Terima</th>
                            <th class="text-center" style="width: 15%;">Ket</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $id_product_wip = null; ?>
                        <?php foreach ($datadetail as $key) {
                            $i++;
                        ?>

                            <?php /** row header, berisi produk WIP */
                            if ($id_product_wip != $key->id_product_wip) { ?>
                                <tr style="background: #f1f1f1; font-weight: 600;" id="tr<?= $i ?>" data-product_wip="<?= $key->id_product_wip ?>" data-key="product_wip">
                                    <td colspan="4"><?= "$key->i_product_wip - $key->e_product_wipname - $key->e_color_name - $key->e_color_name" ?></td>
                                    <td class="text-right"></td>
                                    <td class="text-right"><?= formatRoundOrInt($key->n_quantity_product_wip) ?></td>
                                    <td class="text-right"><?= formatRoundOrInt($key->n_quantity_product_wip) ?></td>
                                    <td></td>
                                </tr>
                            <?php $id_product_wip = $key->id_product_wip;
                            } ?>

                            <tr data-product_wip="<?= $key->id_product_wip ?>" data-key="panel_item">
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td style="text-align: center">
                                    <input type="text" class="form-control  input-sm" readonly id="ireferensi<?= $i; ?>" name="ireferensi<?= $i; ?>" value="<?= $key->i_document; ?>">
                                    <input hidden class="form-control  input-sm" readonly id="id_document<?= $i; ?>" name="id_document<?= $i; ?>" value="<?= $key->id_document_reff; ?>">
                                    <input hidden class="form-control  input-sm" readonly id="id_panel_item<?= $i; ?>" name="id_panel_item<?= $i; ?>" value="<?= $key->id_panel; ?>">
                                    <input hidden class="form-control  input-sm" readonly id="idmarker<?= $i; ?>" name="idmarker<?= $i; ?>" value="<?= $key->id_marker; ?>">
                                </td>
                                <td class="d-flex">
                                    <input class="form-control  input-sm w-75" readonly id="iproduct<?= $i; ?>" name="iproduct<?= $i; ?>" value="<?= $key->i_panel; ?>">
                                    <input class="form-control  input-sm w-25" readonly id="marker<?= $i; ?>" name="marker<?= $i; ?>" value="<?= $key->e_marker_name; ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control  input-sm" id="ecolor<?= $i; ?>" name="ecolor<?= $i; ?>" value="<?= $key->e_color_name; ?>">
                                </td>
                                <td class="text-right"><input class="form-control  input-sm text-right" readonly id="qty_penyusun<?= $i; ?>" name="qty_penyusun<?= $i; ?>" value="<?= $key->n_qty_penyusun; ?>"></td>
                                <td class="text-right"><input class="form-control  input-sm text-right" readonly id="sisa<?= $i; ?>" name="sisa<?= $i; ?>" value="<?= $key->keluar; ?>"></td>
                                <td class="text-right"><input class="form-control  input-sm text-right" id="nquantity<?= $i; ?>" placeholder="0" name="nquantity<?= $i; ?>" value="<?= $key->masuk; ?>" readonly></td>
                                <td><input class="form-control  input-sm" id="eremark<?= $i; ?>" name="eremark<?= $i; ?>" value="<?= $key->e_remark; ?>" readonly></td>
                            </tr>

                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
<?php } ?>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script>
<script type="text/javascript">
    function konfirm() {
        var jml = $('#jml').val();
        var qty = 0;
        var sisa = 0;
        for (i = 1; i <= jml; i++) {

            qty = qty + parseFloat($('#nquantity' + i).val());
            sisa = sisa + parseFloat($('#sisa' + i).val());


        }
        if (qty > sisa) {
            swal('Jumlah Terima Melebihi Jumlah Keluar');
            return false;
        } else {
            statuschange_khusus('<?= $folder . "','" . $data->id; ?>', '6', '<?= $dfrom . "','" . $dto; ?>');
            return true;
        }
    }

    $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#cr").attr("disabled", true);
        $("#rj").attr("disabled", true);
    });
</script>