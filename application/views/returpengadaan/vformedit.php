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
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil mr-2"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i><?= $title_list; ?></a>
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
                            <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                <option value="<?= $data->i_bagian; ?>"><?= $data->e_bagian_name; ?></option>
                            </select>
                            <input type="hidden" id="id" name="id" class="form-control" value="<?= $data->id; ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="idocument" id="iretur" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="SJ-2010-000001" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <?php /* <span class="notekode">Format : (<?= $data->i_document; ?>)</span><br>
                            <span class="notekode" hidden="true"><b> * No. Sudah Ada!</b></span>*/ ?>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" value="<?= $data->d_document; ?>" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" required="">
                                <!-- <?php if ($tujuan) {
                                            foreach ($tujuan as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_tujuan) {
                                                                                    echo "selected";
                                                                                } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                    <?php endforeach;
                                        } ?> -->
                                <?php if ($tujuan) {
                                    $group = "";
                                    foreach ($tujuan as $row) : ?>
                                        <?php if ($group != $row->name) { ?>
                                            </optgroup>
                                            <optgroup label="<?= strtoupper(str_replace(".", "", $row->name)); ?>">
                                            <?php }
                                        $group = $row->name;
                                            ?>
                                            <option value="<?= "$row->id_company|$row->i_bagian"; ?>" <?php if ($row->id_company . '|' . $row->i_bagian == $data->i_bagian_referensi) { ?> selected <?php } ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                } ?>
                            </select>
                            <input type="hidden" id="id" name="id" class="form-control" value="<?= $data->id; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-3">Tanggal Referensi</label>
                        <label class="col-md-3">Keterangan</label>
                        <label class="col-md-3">Keterangan (RFID)</label>
                        <div class="col-sm-3">
                            <select name="ireff" id="ireff" class="form-control select2" onchange="getdataitem(this.value);">
                                <option value="<?= $data->id_document_reff; ?>"><?= $data->i_reff; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_reff; ?>" required="" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" placeholder="Informasi RFID" readonly><?= @$data->e_remark_scan ?></textarea>
                        </div>
                    </div>
                    <?php /** testing rfid support  */ ?>
                    <?php if ($is_rfid) { ?>

                        <div class="row">
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            </div>

                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                </div>
                                <!-- <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                                </div> -->
                            <?php } ?>
                            <?php if ($data->i_status == '1') { ?>
                                <div class="col">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                </div>
                                <div class="col">
                                    <button type="button" id="send-rfid" class="btn btn-warning btn-block btn-sm"><i class="fa fa-qrcode"></i>&nbsp;&nbsp;Send (RFID)</button>&nbsp;
                                </div>
                                <div class="col">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                </div>
                            <?php } elseif ($data->i_status == '2' || $data->i_status == '15') { ?>
                                <div class="col">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                </div>
                            <?php } ?>
                        </div>

                    <?php } else { ?>

                        <div class="row">
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            </div>

                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                </div>
                                <!-- <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                                </div> -->
                            <?php } ?>
                            <?php if ($data->i_status == '1') { ?>
                                <div class="col">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                </div>
                                <div class="col">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                </div>
                            <?php } ?>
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
        <div class="col-sm-5">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th width="3%" class="text-center">No</th>
                            <th width="8%">Kode Barang</th>
                            <th width="24%">Nama Barang</th>
                            <th width="8%">Warna</th>
                            <th width="8%">Size</th>
                            <th colspan="2" width="8%" class="text-right">Qty<br />Retur</th>
                            <!-- <th width="15%" class="text-right">Qty Sisa Retur</th> -->
                            <th colspan="2" width="8%" class="text-right">Qty<br />Terima</th>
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
                                    <td>
                                        <input type="hidden" name="idproductwip[]" id="idproductwip<?= $i; ?>" value="<?= $key->id_product_wip; ?>">
                                        <input type="hidden" class="form-control" id="idmarker<?= $i; ?>" name="idmarker[]" value="<?= $key->id_marker; ?>" readonly>
                                        <input class="form-control input-sm" readonly type="text" value="<?= $key->i_product_wip; ?>">
                                    </td>
                                    <td>
                                        <input class="form-control input-sm" readonly type="text" value="<?= $key->e_product_wipname ?>">
                                    </td>
                                    <td><input class="form-control input-sm" readonly type="text" value="<?= $key->e_color_name ?>"></td>
                                    <td><input class="form-control input-sm" readonly type="text" value="<?= $key->e_size_name ?>"></td>
                                    <td colspan="2">
                                        <input readonly class="form-control qty input-sm text-right" autocomplete="off" type="text" name="nquantitywipkeluar[]" id="nquantitywipkeluar<?= $i; ?>" value="<?= $key->n_quantity_wip_keluar; ?>">
                                    </td>
                                    <td hidden>
                                        <input readonly class="form-control qty input-sm text-right" autocomplete="off" type="text" name="nquantitywipsisa[]" id="nquantitywipsisa<?= $i; ?>" value="<?= $key->n_quantity_wip_sisa; ?>">
                                    </td>
                                    <td colspan="2">
                                        <input class="form-control qty input-sm text-right inputitem" autocomplete="off" type="text" name="nquantitywipmasuk[]" id="nquantitywipmasuk<?= $i; ?>" oninput="berhitung(<?= $i; ?>)" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' value="<?= $key->n_quantity_wip_masuk; ?>" onkeyup="angkahungkul(this); ceksaldo(<?= $i; ?>)">
                                    </td>
                                    <td colspan="2">
                                        <input type="text" class="form-control input-sm" name="edesc[]" id="edesc<?= $i; ?>" value="<?= $key->e_remark; ?>" placeholder="Isi keterangan jika ada!" />
                                    </td>
                                </tr>
                                <?php if ($key->id_material != null) { ?>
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
                            <?php if ($key->id_material != null) { ?>
                                <tr class="td<?= $i ?>" data-group="<?= $i ?>">
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td><?= $key->i_material ?></td>
                                    <td><?= $key->e_material_name ?></td>
                                    <td><?= $key->e_satuan_name ?></td>
                                    <td class="text-right"><span id="n_kebutuhan_perpcs<?= $i ?>_<?= $j ?>"><?= trimZero($key->n_kebutuhan) ?></span></td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" value="<?= trimZero($key->n_quantity_total_reff) ?>" readonly id="n_quantity_total<?= $i ?>_<?= $j ?>" name="n_quantity_total[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" autocomplete="off" value="<?= $key->n_quantity_rusak_reff ?>" id="n_quantity_rusak<?= $i ?>_<?= $j ?>" name="n_quantity_rusak[]" readonly></td>
                                    <td class="text-right">
                                        <input type="hidden" value="<?= $key->id_product ?>" readonly id="id_product<?= $i ?>_<?= $j ?>" name="id_product[]">
                                        <input type="hidden" value="<?= $key->id_product_wip ?>" readonly id="id_product_wip<?= $i ?>_<?= $j ?>" name="id_product_wip[]">
                                        <input type="hidden" value="<?= $key->id_material ?>" readonly id="id_material<?= $i ?>_<?= $j ?>" name="id_material[]">
                                        <input type="hidden" value="<?= $key->v_gelar; ?>" readonly id="v_gelar<?= $i; ?>_<?= $j; ?>" name="v_gelar[]">
                                        <input type="hidden" value="<?= $key->v_set; ?>" readonly id="v_set<?= $i; ?>_<?= $j; ?>" name="v_set[]">
                                        <input type="text" class="form-control input-sm text-right" value="<?= $key->n_quantity_bagus_reff ?>" readonly id="n_quantity_bagus<?= $i ?>_<?= $j ?>" name="n_quantity_bagus[]">
                                    </td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" value="<?= trimZero($key->n_quantity_total) ?>" readonly id="n_quantity_terima_total<?= $i ?>_<?= $j ?>" name="n_quantity_terima_total[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" step="0.0001" autocomplete="off" value="<?= $key->n_quantity_rusak ?>" onkeyup="berhitung(<?= $i ?>);" onkeypress="berhitung(<?= $i ?>);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_rusak<?= $i ?>_<?= $j ?>" name="n_quantity_terima_rusak[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" step="0.0001" autocomplete="off" value="<?= $key->n_quantity_bagus ?>" onkeyup="berhitung(<?= $i ?>);" onkeypress="berhitung(<?= $i ?>);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_bagus<?= $i ?>_<?= $j ?>" name="n_quantity_terima_bagus[]"></td>
                                </tr>
                            <?php } ?>
                        <?php $j++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
    </form>
<?php } ?>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        max_tgl();
        // $('#iretur').mask('SS-0000-000000S');

        $('#ireff').select2({
            placeholder: 'Pilih Referensi',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/referensi'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ipengirim: $('#itujuan').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    });

    $("#iretur").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $(".notekode").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $(".notekode").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#iretur").attr("readonly", false);
        } else {
            $("#iretur").attr("readonly", true);
        }
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });
    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
        $("#send-rfid").attr("hidden", false);
    }); */

    function getdataitem(ireff) {
        var idreff = $('#ireff').val();
        if (idreff == '' || idreff == null) {
            //alert("A");
            $("#tabledatax tr:gt(0)").remove();
            $("#jml").val(0);
        } else {
            $.ajax({
                type: "post",
                data: {
                    'idreff': idreff,
                },
                url: '<?= base_url($folder . '/cform/getdataitem'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#jml').val(data['jmlitem']);
                    $("#tabledatax tbody").remove();
                    $("#detail").attr("hidden", false);

                    var dref = data['datahead']['d_document'];
                    $("#dreferensi").val(dref);
                    group = "";
                    i = 0;
                    for (let a = 0; a < data['jmlitem']; a++) {
                        i++;
                        var idproduct = data['dataitem'][a]['id_product_wip'];
                        var newRow = $("<tr>");
                        var cols = "";
                        /* var cols1       = ""; */

                        /* if(group == ""){
                            cols1 += '<td colspan="3"><input type="text" id="iproduct'+a+'" class="form-control input-sm" name="iproduct'+a+'" value="'+data['dataitem'][a]['i_product_wip']+' - '+data['dataitem'][a]['e_product_wipname']+' - '+data['dataitem'][a]['e_color_name']+'" readonly><input type="hidden" id="idproduct'+a+'" class="form-control" name="idproduct'+a+'" value="'+data['dataitem'][a]['id_product_wip']+'" readonly></td>';
                            cols1 += '<td><input class="form-control qty input-sm text-right" autocomplete="off" type="text"  id="nquantitywipkeluar'+a+'" name="nquantitywipkeluar'+a+'" value="'+data['dataitem'][a]['n_quantity_wip']+'" onkeyup="angkahungkul(this);" readonly></td>';
                            cols1 += '<td><input class="form-control qty input-sm text-right" autocomplete="off" type="text"  id="nquantitywipsisa'+a+'" name="nquantitywipsisa'+a+'" value="'+data['dataitem'][a]['n_quantity_wip_sisa']+'" onkeyup="angkahungkul(this);" readonly></td>';
                            cols1 += '<td><input class="form-control qty input-sm text-right inputitem" autocomplete="off" type="text" id="nquantitywipmasuk'+a+'" name="nquantitywipmasuk'+a+'" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="'+data['dataitem'][a]['n_quantity_wip_sisa']+'" onkeyup="ceksaldo('+a+');"></td>';
                            cols1 += '<td></td>';
                        }else{
                            if(group != idproduct){
                                cols1 += '<td colspan="3"><input type="text" id="iproduct" class="form-control input-sm" name="iproduct'+a+'" value="'+data['dataitem'][a]['i_product_wip']+' - '+data['dataitem'][a]['e_product_wipname']+' - '+data['dataitem'][a]['e_color_name']+'" readonly><input type="hidden" id="idproduct'+a+'" class="form-control" name="idproduct'+a+'" value="'+data['dataitem'][a]['id_product_wip']+'" readonly></td>';
                                cols1 += '<td><input class="form-control qty input-sm text-right" autocomplete="off" type="text"  id="nquantitywipkeluar'+a+'" name="nquantitywipkeluar'+a+'" value="'+data['dataitem'][a]['n_quantity_wip']+'" readonly onkeyup="angkahungkul(this);"></td>';
                                cols1 += '<td><input class="form-control qty input-sm text-right" autocomplete="off" type="text"  id="nquantitywipsisa'+a+'" name="nquantitywipsisa'+a+'" value="'+data['dataitem'][a]['n_quantity_wip_sisa']+'" readonly onkeyup="angkahungkul(this);"></td>';
                                cols1 += '<td><input class="form-control qty input-sm text-right inputitem" autocomplete="off" type="text" id="nquantitywipmasuk'+a+'" name="nquantitywipmasuk'+a+'" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="'+data['dataitem'][a]['n_quantity_wip_sisa']+'" onkeyup="ceksaldo('+a+');"></td>';
                                cols1 += '<td></td>';
                                //i = 1;
                            }
                        } */
                        /* newRow.append(cols1);
                        $("#tabledatax").append(newRow); */
                        /* group = idproduct; */
                        var newRow = $("<tr>");
                        cols += '<td class="text-center">' + i + '</td>';
                        cols += '<td><input type="hidden" name="idproductwip[]" id="idproductwip' + a + '" value="' + data['dataitem'][a]['id_product_wip'] + '">';
                        /* cols += '<input type="hidden" class="idmaterial" name="idmaterial[]" id="idmaterial'+a+'" value="'+data['dataitem'][a]['id_material']+'">'; */
                        cols += '<input class="form-control input-sm" readonly type="text" value="' + data['dataitem'][a]['i_product_wip'] + '"></td>';
                        cols += '<td><input class="form-control input-sm" readonly type="text" value="' + data['dataitem'][a]['e_product_wipname'] + '"></td>';
                        /* cols += '<td><input class="form-control qty input-sm text-right" autocomplete="off" type="text" name="nquantitymaterialkeluar[]" id="nquantitymaterialkeluar'+a+'" readonly value="'+data['dataitem'][a]['n_quantity_material']+'"></td>';
                        cols += '<td><input class="form-control qty input-sm text-right" autocomplete="off" type="text" name="nquantitymaterialsisa[]" id="nquantitymaterialsisa'+a+'" readonly value="'+data['dataitem'][a]['n_sisa_material']+'"></td>';
                        cols += '<td><input class="form-control qty input-sm text-right inputitem" autocomplete="off" type="text" name="nquantitymaterialmasuk[]" id="nquantitymaterialmasuk'+a+'" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="'+data['dataitem'][a]['n_sisa_material']+'" onkeyup="ceksaldo('+a+');"></td>'; */
                        cols += '<td><input class="form-control qty input-sm text-right" autocomplete="off" type="text"  id="nquantitywipkeluar' + a + '" name="nquantitywipkeluar[]" value="' + data['dataitem'][a]['n_quantity_wip'] + '" readonly onkeyup="angkahungkul(this);"></td>';
                        cols += '<td hidden><input class="form-control qty input-sm text-right" autocomplete="off" type="text"  id="nquantitywipsisa' + a + '" name="nquantitywipsisa[]" value="' + data['dataitem'][a]['n_quantity_wip_sisa'] + '" readonly onkeyup="angkahungkul(this);"></td>';
                        cols += '<td><input class="form-control qty input-sm text-right inputitem" autocomplete="off" type="text" id="nquantitywipmasuk' + a + '" name="nquantitywipmasuk[]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="' + data['dataitem'][a]['n_quantity_wip_sisa'] + '" onkeyup="ceksaldo(' + a + ');"></td>';
                        cols += '<td colspan="2"><input class="form-control input-sm" type="text" name="edesc[]" id="edesc' + a + '" value="" placeholder="Isi keterangan jika ada!"></td></tr>';
                        newRow.append(cols);
                        $("#tabledatax").append(newRow);
                    }
                    max_tgl();
                },
                error: function() {
                    alert('Error :)');
                }
            });
        }
    }

    function ceksaldo(i) {
        //alert(i);
        if (parseFloat($('#nquantitywipmasuk' + i).val()) > parseFloat($('#nquantitywipsisa' + i).val())) {
            swal('Quantity tidak boleh lebih dari Quantity Sisa Retur!!!');
            $('#nquantitywipmasuk' + i).val($('#nquantitywipsisa' + i).val());
        }
        if (parseFloat($('#nquantitymaterialmasuk' + i).val()) > parseFloat($('#nquantitymaterialsisa' + i).val())) {
            swal('Quantity tidak boleh lebih dari Quantity Sisa Retur!!!');
            $('#nquantitymaterialmasuk' + i).val($('#nquantitymaterialsisa' + i).val());
        }
        if (parseFloat($('#nquantitywipmasuk' + i).val()) == '0') {
            swal('Quantity Tidak Boleh 0 atau Kosong');
            $("#nquantitywipmasuk" + i).val($('#nquantitywipsisa' + i).val());
        }
        if (parseFloat($('#nquantitymaterialmasuk' + i).val()) == '0') {
            swal('Quantity Tidak Boleh 0 atau Kosong');
            $("#nquantitymaterialmasuk" + i).val($('#nquantitymaterialsisa' + i).val());
        }
    }

    function max_tgl(val) {
        $('#ddocument').datepicker('destroy');
        $('#ddocument').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('dreferensi').value,
        });
    }

    function konfirm() {
        var jml = $('#jml').val();
        ada = false;
        if (jml == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td select").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Kode barang tidak boleh kosong!');
                        ada = true;
                    }
                });
                $(this).find("td .inputitem").each(function() {
                    if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                        swal('Quantity Tidak Boleh Kosong Atau 0!');
                        ada = true;
                    }
                });
            });
            if (!ada) {
                return true;
            } else {
                return false;
            }
        }
    }

    function berhitung(i) {
        var n_quantity_product = parseFloat($('#nquantitywipmasuk' + i).val());


        if (isNaN(n_quantity_product)) {
            n_quantity_product = 0;
        }

        for (let j = 0; j < $(`#tabledatax .td${i}`).length; j++) {
            var n_quantity_terima_total = parseFloat($('#n_quantity_terima_total' + i + '_' + j).val());
            var n_kebutuhan_perpcs = parseFloat($('#n_kebutuhan_perpcs' + i + '_' + j).text());
            var n_quantity_terima_rusak = parseFloat($('#n_quantity_terima_rusak' + i + '_' + j).val());
            if (isNaN(n_quantity_terima_rusak)) {
                n_quantity_terima_rusak = 0;
            }
            if (n_quantity_terima_rusak > n_quantity_terima_total) {
                n_quantity_terima_rusak = n_quantity_terima_total;
                $('#n_quantity_terima_rusak' + i + '_' + j).val(n_quantity_terima_rusak);
            }
            var n_quantity_terima_total = (n_quantity_product * n_kebutuhan_perpcs);
            $('#n_quantity_terima_total' + i + '_' + j).val(n_quantity_terima_total);
            var n_quantity_terima_bagus = (n_quantity_product * n_kebutuhan_perpcs) - n_quantity_terima_rusak;
            $('#n_quantity_terima_bagus' + i + '_' + j).val(n_quantity_terima_bagus);
        }
    }
</script>