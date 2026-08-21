<?php 

/** custom function */

function trimZero($number) {
    $numberString = strval((float)$number);

    // Remove all trailing zeros after the decimal point
    $formattedNumber = preg_replace('/(\.[0-9]*[1-9])0*$/', '$1', $numberString);

    // If there are no digits after the decimal point, remove it
    $formattedNumber = rtrim($formattedNumber, '.');

    return $formattedNumber;
}


?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Pengirim</label>
                        <div class="col-sm-3">
                            <!-- <select name="ibagian" id="ibagian" class="form-control select2" required="" disabled="">
                                <option value="<?= $data->i_bagian; ?>"><?= $data->e_bagian_name; ?></option>
                            </select> -->
                            <input type="hidden" id="id" name="id" class="form-control" value="<?= $id; ?>">
                            <input type="text" id="e_bagian" name="ibagian" class="form-control input-sm" value="<?= $data->e_bagian_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="idocument" id="idocument" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="SJ-2010-000001" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm" value="<?= $data->d_document; ?>" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_tujuan" name="itujuan" class="form-control input-sm" value="<?= $data->e_tujuan_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-3">Tanggal Referensi</label>
                        <label class="col-md-3">Keterangan</label>
                        <label class="col-md-3">Keterangan (RFID)</label>
                        <div class="col-sm-3">
                            <!-- <select name="ireff" id="ireff" class="form-control select2" onchange="getdataitem(this.value);" disabled> 
                                <option value="<?= $data->id_document_reff; ?>"><?= $data->i_reff; ?></option>
                            </select> -->
                            <input type="text" id="reff" name="reff" class="form-control input-sm" value="<?= $data->i_reff; ?>" readonly>
                            <input type="hidden" id="idreff" name="idreff" class="form-control" value="<?= $data->id_document_reff; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_reff; ?>" required="" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi keterangan jika ada!" readonly=""><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" placeholder="Informasi RFID" readonly><?= @$data->e_remark_scan ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm mr-2" onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm mr-2" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times mr-2"></i>Reject</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="approve" class="btn btn-success btn-block btn-sm mr-2"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
                        </div>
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
        <div class="col-sm-5">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Warna</th>
                            <th>Size</th>
                            <th colspan="2" class="text-right">Qty<br/>Retur</th>
                            <!-- <th class="text-right">Qty Sisa Retur</th> -->
                            <th colspan="2" class="text-right">Qty<br/>Terima</th>
                            <th colspan="2">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $z = 0;
                        $i = 0;
                        $j = 0;
                        $group = '';
                        foreach ($datadetail as $key) {
                            if ($group != $key->id_product) {
                                $i++;      
                                $j = 0; ?>
                                <tr class="no tr<?= $i ?> del<?= $i; ?>">
                                    <td class="text-center">
                                        <?= $i; ?>
                                    </td>
                                    <td><?= $key->i_product_wip; ?>
                                        <input type="hidden" name="idproductwip[]" id="idproductwip<?= $i; ?>" value="<?= $key->id_product_wip; ?>">
                                        <input type="hidden" class="form-control" id="idmarker<?=$i;?>" name="idmarker[]"value="<?= $key->id_marker; ?>" readonly>
                                    </td>
                                    <td><?= $key->e_product_wipname ?></td>
                                    <td><?= $key->e_color_name ?></td>
                                    <td><?= $key->e_size_name ?></td>
                                    <td colspan="2" class="text-right"><?= $key->n_quantity_wip_keluar; ?>
                                        <input style="width:100px;" readonly class="form-control qty input-sm text-right" autocomplete="off" type="hidden" name="nquantitywipkeluar<?= $i; ?>" id="nquantitywipkeluar<?= $i; ?>" value="<?= $key->n_quantity_wip_keluar; ?>">
                                    </td>
                                    <td hidden class="text-right"><?= $key->n_quantity_wip_sisa; ?>
                                        <input style="width:100px;" readonly class="form-control qty input-sm text-right" autocomplete="off" type="hidden" name="nquantitywipsisa<?= $i; ?>" id="nquantitywipsisa<?= $i; ?>" value="<?= $key->n_quantity_wip_sisa; ?>">
                                    </td>
                                    <td colspan="2" class="text-right"><?= $key->n_quantity_wip_masuk; ?>
                                        <input style="width:100px;" class="form-control qty input-sm text-right inputitem" autocomplete="off" type="hidden" name="nquantitywipmasuk<?= $i; ?>" id="nquantitywipmasuk<?= $i; ?>" value="<?= $key->n_quantity_wip_masuk; ?>" readonly>
                                    </td>
                                    <td colspan="2"><?= $key->e_remark; ?></td>
                                </tr>
                                <?php if($key->id_material != null) { ?>
                                    <tr class="th<?= $i ?> bold" data-group="<?= $i ?>">
                                        <td rowspan="2" class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                        <td rowspan="2">Kode Material</td>
                                        <td rowspan="2">Nama Material</td>
                                        <td rowspan="2">Satuan</td>
                                        <td rowspan="2" class="text-right">Kebutuhan<br>Per PCs</td>
                                        <td colspan="3" class="text-center">Qty Kirim</td>
                                        <td colspan="3" class="text-center">Qty Terima</td>
                                    </tr>
                                    <tr class="th<?= $i ?> bold" data-group="<?= $i ?>">
                                        <td class="text-right">Qty Total</td>
                                        <td class="text-right">Qty Rusak</td>
                                        <td class="text-right">Qty Bagus</td>
                                        <td class="text-right">Qty Total</td>
                                        <td class="text-right">Qty Rusak</td>
                                        <td class="text-right">Qty Bagus</td>
                                    </tr>
                                <?php } ?>
                            <?php } 
                                $group = $key->id_product;
                            ?>
                            <?php if($key->id_material != null) { ?>
                                <tr class="td<?= $i ?>" data-group="<?= $i ?>">
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td><?= $key->i_material ?></td>
                                    <td><?= $key->e_material_name ?></td>
                                    <td><?= $key->e_satuan_name ?></td>
                                    <td class="text-right"><span id="n_kebutuhan_perpcs<?= $i ?>_<?= $j ?>"><?= trimZero($key->n_kebutuhan) ?></span></td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" value="<?= trimZero($key->n_quantity_total_reff)?>" readonly id="n_quantity_total<?= $i ?>_<?= $j ?>" name="n_quantity_total[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" autocomplete="off" value="<?= $key->n_quantity_rusak_reff ?>" id="n_quantity_rusak<?= $i ?>_<?= $j ?>" name="n_quantity_rusak[]" readonly></td>
                                    <td class="text-right">
                                        <input type="hidden" value="<?= $key->id_product ?>" readonly id="id_product<?= $i ?>_<?= $j ?>" name="id_product[]">
                                        <input type="hidden" value="<?= $key->id_product_wip ?>" readonly id="id_product_wip<?= $i ?>_<?= $j ?>" name="id_product_wip[]">
                                        <input type="hidden" value="<?= $key->id_material ?>" readonly id="id_material<?= $i ?>_<?= $j ?>" name="id_material[]">
                                        <input type="hidden" value="<?= $key->v_gelar;?>" readonly id="v_gelar<?= $i; ?>_<?= $j; ?>" name="v_gelar[]">
                                        <input type="hidden" value="<?= $key->v_set;?>" readonly id="v_set<?= $i; ?>_<?= $j; ?>" name="v_set[]">
                                        <input type="text" class="form-control input-sm text-right" value="<?= $key->n_quantity_bagus_reff ?>" readonly id="n_quantity_bagus<?= $i ?>_<?= $j ?>" name="n_quantity_bagus[]">
                                    </td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" value="<?= trimZero($key->n_quantity_total)?>" readonly id="n_quantity_terima_total<?= $i ?>_<?= $j ?>" name="n_quantity_terima_total[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" step="0.0001" autocomplete="off" value="<?= $key->n_quantity_rusak ?>" onkeyup="berhitung(<?= $i ?>);" onkeypress="berhitung(<?= $i ?>);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_rusak<?= $i ?>_<?= $j ?>" name="n_quantity_terima_rusak[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" step="0.0001" autocomplete="off" value="<?= $key->n_quantity_bagus ?>" onkeyup="berhitung(<?= $i ?>);" onkeypress="berhitung(<?= $i ?>);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_bagus<?= $i ?>_<?= $j ?>" name="n_quantity_terima_bagus[]"></td>
                                </tr>
                            <?php } ?>
                    <?php $j++; } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </form>
<?php } ?>
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });

    $('#approve').click(function(event) {
        ada = false;
        for (var i = 1; i <= $('#jml').val(); i++) {
            //alert($('#nquantitywipsisa'+i).val());
            if (parseInt($('#nquantitywipmasuk' + i).val()) > parseInt($('#nquantitywipsisa' + i).val())) {
                swal('Dokumen Referensi sudah pernah dibuat, silahkan dicek kembali');
                //$('#nquantitywipmasuk'+i).val($('#nquantitywipsisa'+i).val());
                //$('#nquantitymaterialmasuk'+i).val($('#nquantitymaterialsisa'+i).val());
                ada = true;
                return false;
            }
        }
        if (!ada) {
            statuschange('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
        } else {
            return false;
        }
    });
</script>