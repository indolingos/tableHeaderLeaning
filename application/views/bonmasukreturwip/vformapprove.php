<?php

/** custom function */

function trimZero($number)
{
    $numberString = strval((float)$number);

    // Remove all trailing zeros after the decimal point
    $formattedNumber = preg_replace('/(\.[0-9]*[1-9])0*$/', '$1', $numberString);

    // If there are no digits after the decimal point, remove it
    $formattedNumber = rtrim($formattedNumber, '.');

    return $formattedNumber;
}


?>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-4">Bagian Pembuat</label>
                        <label class="col-md-4">Nomor Dokumen</label>
                        <label class="col-md-4">Tanggal Dokumen</label>
                        <div class="col-sm-4">
                            <select name="ibagian" id="ibagian" class="form-control select2" disabled="">
                                <option value="<?= $data->i_bagian; ?>"><?= $data->e_bagian_name; ?></option>
                            </select>
                            <input type="hidden" id="id" name="id" class="form-control" value="<?= $data->id; ?>">
                        </div>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="text" name="idocument" id="idocument" readonly="" class="form-control input-sm" value="<?= $data->i_document; ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm" value="<?= $data->d_document; ?>" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Pengirim</label>
                        <label class="col-md-4">Nomor Referensi</label>
                        <label class="col-md-4">Tanggal Referensi</label>
                        <div class="col-sm-4">
                            <select name="ipengirim" id="ipengirim" class="form-control select2" disabled>
                                <option value="<?= $data->i_bagian_pengirim; ?>">
                                    <?= $data->e_bagian_pengirim ?> - <?= $data->name ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="ireff" id="ireff" class="form-control select2" disabled="">
                                <option value="<?= $data->id_reff; ?>"><?= $data->i_reff; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_reff; ?>" required="" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Keterangan</label>
                        <label class="col-md-6">Keterangan (RFID)</label>
                        <div class="col-sm-6">
                            <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-6">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= @$data->e_remark_scan ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-warning btn-block btn-sm mr-2" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-danger btn-block btn-sm mr-2" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times mr-2"></i>Reject</button>
                        </div>
                        <div class="col">
                            <button type="button" id="approve" class="btn btn-success btn-block btn-sm mr-2"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th class="text-center" width="8%;">Kode Barang</th>
                        <th colspan="4" class="text-center" width="45%;">Nama Barang</th>
                        <th class="text-center" width="8%;">Quantity Kirim</th>
                        <th class="text-center" width="8%;">Quantity Terima</th>
                        <th colspan="3" class="text-center">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($datadetail) {
                        $i = 0;
                        $j = 0;
                        $group = '';
                        $lastproduct = '';
                        foreach ($datadetail as $row) {
                            if ($group != $row->id_product) {
                                $i++;
                                $j = 0;
                    ?>
                                <tr>
                                    <td class="text-center"><?= $i; ?>
                                        <input type="hidden" class="form-control" readonly id="baris<?= $i; ?>" name="baris[]" value="<?= $i; ?>">
                                    </td>
                                    <td>
                                        <input type="hidden" class="form-control" id="idproduct<?= $i; ?>" name="idproduct[]" value="<?= $row->id_product; ?>" readonly>
                                        <input type="hidden" class="form-control" id="idproductwip<?= $i; ?>" name="idproductwip[]" value="<?= $row->id_product_wip; ?>" readonly>
                                        <input type="hidden" class="form-control" id="idmarker<?= $i; ?>" name="idmarker[]" value="<?= $row->id_marker; ?>" readonly>
                                        <input type="text" class="form-control input-sm" id="iproduct<?= $i; ?>" name="iproduct[]" value="<?= $row->i_product_base; ?>" readonly>
                                    </td>
                                    <td colspan="4">
                                        <input type="text" class="form-control input-sm" id="eproduct<?= $i; ?>" name="eproduct[]"
                                            value='<?= "$row->e_product_basename |$row->e_marker_name| [$row->e_color_name] $row->e_size_remark" ?>' readonly>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control input-sm text-right" id="nquantity<?= $i; ?>" name="nquantity[]" value="<?= $row->n_quantity_reff; ?>" readonly>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control input-sm text-right inputitem" id="nquantitymasuk<?= $i; ?>" name="nquantitymasuk[]" value="<?= $row->n_quantity; ?>" oninput="berhitung(<?= $i; ?>)" onblur='if(this.value==""){this.value="0";}' readonly onfocus='if(this.value=="0"){this.value="";}' onkeyup="validasi(<?= $i; ?>);">
                                    </td>
                                    <td colspan="3">
                                        <input type="text" class="form-control input-sm" id="edesc<?= $i; ?>" readonly name="edesc[]" value="<?= $row->e_remark; ?>">
                                    </td>
                                </tr>
                                <tr class="table-active tr_second<?= $i ?>">
                                    <td class="text-center"><i class="fa fa-hashtag fa-lg"></i></a></td>
                                    <td colspan="5"><b>Bundling Produk</b></td>
                                    <th class="text-center" width="8%;">Quantity Kirim</th>
                                    <th class="text-center" width="8%;">Quantity Terima</th>
                                    <th colspan="3" class="text-center"></th>
                                </tr>
                            <?php } ?>
                            <?php if ($databundling) {
                                $k = 0;
                                foreach ($databundling as $key) {
                                    if ($group != $row->id_product && $row->id_product == $key->id_product) { ?>
                                        <tr class='no tr_bundling<?= $i ?>'>
                                            <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-success" aria-hidden="true"></i></td>
                                            <td colspan="5">
                                                <input type="hidden" name="id_product_in_bundling[]" id="id_product_in_bundling<?= $i ?><?= $k ?>" value="<?= $row->id_product ?>">
                                                <input type="hidden" name="id_product_bundling[]" id="id_product_bundling<?= $i ?><?= $k ?>" value="<?= $key->id_product_base_bundling ?>">
                                                <input type="text" readonly class="form-control input-sm" name="e_product_bundling[]" id="e_product_bundling<?= $i ?><?= $k ?>" value="<?= $key->i_product_base_bundling ?> - <?= $key->e_product_basename_bundling ?> - <?= $key->e_color_name_bundling ?> <?= $key->e_size_remark_bundling ?>">
                                            </td>
                                            <td><input type="text" id="n_qty_bundle_kirim_<?= $i ?>_<?= $k ?>" class="form-control text-right input-sm qty_bundle_kirim<?= $i ?>" name="n_qty_bundle_kirim[]" readonly value="<?= $key->n_quantity_bundling_kirim ?>" onblur=\'if(this.value=="" ){this.value="0" ;}\' onfocus=\'if(this.value=="0" ){this.value="" ;}\' onkeyup="angkahungkul(this);validasi(<?= $i ?>);berhitung(<?= $i ?>)"></td>
                                            <td><input type="text" id="n_qty_bundle_terima_<?= $i ?>_<?= $k ?>" class="form-control text-right input-sm qty_bundle_terima<?= $i ?>" name="n_qty_bundle_terima[]" readonly value="<?= $key->n_quantity_bundling_terima ?>" onblur=\'if(this.value=="" ){this.value="0" ;}\' onfocus=\'if(this.value=="0" ){this.value="" ;}\' onkeyup="angkahungkul(this);validasi(<?= $i ?>);berhitung(<?= $i ?>)"></td>
                                            <td colspan="3"><input type="hidden" name="n_qty_bundle_master[]" class="qty_bundle_master<?= $i ?>" id="n_qty_bundle_master_<?= $i ?>_<?= $k ?>" value="<?= $key->n_qty ?>"></td>
                                        </tr>
                            <?php $k++;
                                    }
                                }
                            } ?>
                            <?php if ($group != $row->id_product) {
                                if ($row->id_material != null) { ?>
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
                            $group = $row->id_product;
                            ?>
                            <?php if ($row->id_material != null) { ?>
                                <tr class="td<?= $i ?>" data-group="<?= $i ?>">
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td><?= $row->i_material ?></td>
                                    <td><?= $row->e_material_name ?></td>
                                    <td><?= $row->e_satuan_name ?></td>
                                    <td class="text-right"><span id="n_kebutuhan_perpcs<?= $i ?>_<?= $j ?>"><?= trimZero($row->n_kebutuhan) ?></span></td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" value="<?= trimZero($row->n_quantity_total_reff) ?>" readonly id="n_quantity_total<?= $i ?>_<?= $j ?>" name="n_quantity_total[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" autocomplete="off" value="<?= $row->n_quantity_rusak_reff ?>" id="n_quantity_rusak<?= $i ?>_<?= $j ?>" name="n_quantity_rusak[]" readonly></td>
                                    <td class="text-right">
                                        <input type="hidden" value="<?= $row->id_product ?>" readonly id="id_product<?= $i ?>_<?= $j ?>" name="id_product[]">
                                        <input type="hidden" value="<?= $row->id_product_wip ?>" readonly id="id_product_wip<?= $i ?>_<?= $j ?>" name="id_product_wip[]">
                                        <input type="hidden" value="<?= $row->id_material ?>" readonly id="id_material<?= $i ?>_<?= $j ?>" name="id_material[]">
                                        <input type="text" class="form-control input-sm text-right" value="<?= $row->n_quantity_bagus_reff ?>" readonly id="n_quantity_bagus<?= $i ?>_<?= $j ?>" name="n_quantity_bagus[]">
                                    </td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" value="<?= trimZero($row->n_quantity_total) ?>" readonly id="n_quantity_terima_total<?= $i ?>_<?= $j ?>" name="n_quantity_terima_total[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" autocomplete="off" value="<?= $row->n_quantity_rusak ?>" onkeyup="berhitung(<?= $i ?>);" onkeypress="berhitung(<?= $i ?>);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_rusak<?= $i ?>_<?= $j ?>" name="n_quantity_terima_rusak[]" readonly></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" autocomplete="off" value="<?= $row->n_quantity_bagus ?>" onkeyup="berhitung(<?= $i ?>);" onkeypress="berhitung(<?= $i ?>);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_bagus<?= $i ?>_<?= $j ?>" name="n_quantity_terima_bagus[]" readonly></td>
                                </tr>
                            <?php } ?>
                            <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                    <?php
                            $j++;
                        }
                    } else {
                        $i = 0;
                        $read = "disabled";
                        echo "<table class=\"table table-striped bottom\" style=\"width:100%;\"><tr><td colspan=\"16\" style=\"text-align:center;\">Maaf Tidak Ada  Bon Masuk!</td></tr></table>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        /**
         * Tidak boleh lebih dari hari ini, dan maksimal mundur 1830 hari (5 tahun) dari hari ini
         */
        showCalendar('.date', 1830, 0);
    });

    $('#approve').click(function(event) {
        ada = false;
        for (var i = 1; i <= $('#jml').val(); i++) {
            if (parseInt($('#nquantitymsk' + i).val()) > parseInt($('#nquantitysisa' + i).val())) {
                swal('Dokumen Referensi sudah pernah dibuat, silahkan dicek kembali');
                //$('#nquantitymsk'+i).val($('#nquantitysisa'+i).val());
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