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

<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Tujuan</label>
                        <div class="col-sm-3">
                            <input type="hidden" name="xbagian" id="xbagian" value="<?= $data->i_bagian; ?>">
                            <select name="ibagian" id="ibagian" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="hidden" name="ireturold" id="ireturold" value="<?= $data->i_retur; ?>">
                                <input type="text" name="iretur" id="iretur" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value="<?= $data->i_retur; ?>" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <!-- <span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> -->
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dretur" name="dretur" class="form-control input-sm date" required="" readonly value="<?= $data->d_retur; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" onchange="number();">
                                <?php if ($tujuan) {
                                    $group = "";
                                    foreach ($tujuan as $row) : ?>
                                        <?php if ($group != $row->name) { ?>
                                            </optgroup>
                                            <optgroup label="<?= strtoupper(str_replace(".", "", $row->name)); ?>">
                                            <?php }
                                        $group = $row->name;
                                            ?>
                                            <?php $selected = $row->id_bagian == $data->id_bagian_tujuan ? 'selected' : ''; ?>
                                            <option value="<?= $row->id_bagian ?>" <?= $selected ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Jenis Barang Keluar</label>
                        <label class="col-md-9">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="ijenis" id="ijenis" class="form-control select2">
                                <?php if ($jenisbarang) {
                                    foreach ($jenisbarang as $row) : ?>
                                        <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_jenis_barang_keluar) ? 'selected' : ''; ?>>
                                            <?= $row->e_jenis_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-9">
                            <textarea id="eremarkh" name="eremarkh" class="form-control"><?= $data->e_remark; ?></textarea>
                        </div>
                    </div>

                    <?php /** Testing RFID support */ ?>
                    <?php if ($is_rfid) { ?>
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                            <?php } ?>
                            <?php if ($data->i_status == '2' || $data->i_status == '15') { ?>
                                <div class="col d-none">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
                                </div>
                            <?php } else { ?>
                                <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
                                </div>
                            <?php } ?>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <?php if ($data->i_status == '1') { ?>
                                <div class="col">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="send-rfid" class="btn btn-warning btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send (RFID)</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                                </div>
                            <?php } elseif ($data->i_status == '2' || $data->i_status == '15') { ?>
                                <div class="col">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>

                    <?php } else { ?>
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                            <?php } ?>
                            <?php if ($data->i_status == '2') { ?>
                                <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2" hidden="true"><i class="fa fa-plus mr-2"></i>Item</button>
                                </div>
                            <?php } else { ?>
                                <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
                                </div>
                            <?php } ?>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <?php if ($data->i_status == '1') { ?>
                                <div class="col">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col">
                                    <button type="button" id="cancel" class="btn btn-primary btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>

                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
        <!-- <div class="m-b-0">
            <div class="form-group row">
                <div class="col-sm-1">
                
                </div>
            </div>
        </div> -->
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 15%;">Kode Barang</th>
                        <th class="text-center" style="width: 35%;">Nama Barang Jadi</th>
                        <th class="text-center" style="width: 8%;">Warna</th>
                        <th class="text-center" style="width: 8%;">Size</th>
                        <th class="text-center" style="width: 8%;">Stok</th>
                        <th class="text-center" style="width: 8%;">Quantity</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                        <th class="text-center" style="width: 3%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    $j = 0;
                    $group = "";
                    if ($datadetail) {
                        foreach ($datadetail as $row) {
                            if ($group != $row->id_product) {
                                $i++;
                                $j = 0; ?>
                                <tr class="no tr<?= $i; ?>" data-group="<?= $i ?>">
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                    </td>
                                    <td>
                                        <input type="hidden" value="<?= $row->id_product; ?>" id="idproduct<?= $i; ?>" name="idproduct[]">
                                        <input type="text" value="<?= $row->i_product_base; ?>" readonly id="iproduct<?= $i; ?>" name="iproduct[]" class="form-control input-sm">
                                    </td>
                                    <td>
                                        <select id="eproduct<?= $i; ?>" class="form-control input-sm" name="eproduct[]" onchange="getproduct(<?= $i; ?>);">
                                            <option value="<?= $row->id_product; ?>"><?= $row->e_product_basename; ?></option>
                                        </select>
                                        <select id="id_marker<?= $i; ?>" class="form-control input-sm" name="id_marker[]" onchange="getproduct(<?= $i; ?>);">
                                            <option value="<?= $row->id_marker; ?>" selected><?= $row->e_marker_name; ?></option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="hidden" value="<?= $row->id_color; ?>" id="idcolorproduct<?= $i; ?>" name="idcolorproduct[]">
                                        <input type="text" value="<?= $row->e_color_name; ?>" readonly id="ecolorproduct<?= $i; ?>" name="ecolorproduct[]" class="form-control input-sm">
                                    </td>
                                    <td><input type="text" value="<?= $row->e_size_remark; ?>" readonly id="e_size_remark<?= $i; ?>" name="e_size_remark[]" class="form-control input-sm"></td>
                                    <td>
                                        <input type="number" id="nquantity_stok<?= $i; ?>" value="<?= $row->n_saldo_akhir; ?>" class="form-control input-sm input-stock-repair" readonly>
                                    </td>
                                    <td>
                                        <input type="number" value="<?= $row->n_quantity; ?>" id="nquantity<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="nquantity[]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="0" onkeyup="angkahungkul(this);hetang(<?= $i; ?>);" onchange="angkahungkul(this);hetang(<?= $i; ?>);">
                                    </td>
                                    <td>
                                        <input type="text" id="edesc<?= $i; ?>" class="form-control input-sm" value="<?= $row->e_remark; ?>" name="edesc[]">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" title="Delete" data-i="<?= $i ?>" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                    </td>
                                </tr>
                                <?php if ($row->id_material != null) { ?>
                                    <tr class="th<?= $i; ?> bold" data-group="<?= $i ?>">
                                        <td class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                        <td>Kode Material</td>
                                        <td>Nama Material</td>
                                        <td>Satuan</td>
                                        <td class="text-right">Kebutuhan<br>Per PCs</td>
                                        <td class="text-right">Qty Total</td>
                                        <td class="text-right">Qty Rusak</td>
                                        <td class="text-right">Qty Bagus</td>
                                        <td class="text-center"><i class="fa fa-list-ul fa-lg" aria-hidden="true"></i></td>
                                    </tr>
                                <?php } ?>
                            <?php }
                            $group = $row->id_product;
                            ?>
                            <?php if ($row->id_material != null) { ?>
                                <tr class="td<?= $i; ?>" data-group="<?= $i ?>">
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td><?= $row->i_material; ?></td>
                                    <td><?= $row->e_material_name; ?></td>
                                    <td><?= $row->e_satuan_name; ?></td>
                                    <td class="text-right"><span id="n_kebutuhan_perpcs<?= $i; ?>_<?= $j; ?>"><?= trimZero($row->n_kebutuhan) ?></span></td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" value="<?= trimZero($row->n_quantity_total) ?>" readonly id="n_quantity_total<?= $i; ?>_<?= $j; ?>" name="n_quantity_total[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" step="0.0001" autocomplete="off" value="<?= $row->n_quantity_rusak; ?>" onkeyup="berhitung(<?= $i; ?>);" onchange="berhitung(<?= $i; ?>);" onblur="berhitung(<?= $i; ?>);" onkeypress="berhitung(<?= $i; ?>);" id="n_quantity_rusak<?= $i; ?>_<?= $j; ?>" name="n_quantity_rusak[]"></td>
                                    <td class="text-right">
                                        <input type="hidden" value="<?= $row->id_product; ?>" readonly id="id_product<?= $i; ?>_<?= $j; ?>" name="id_product[]">
                                        <input type="hidden" value="<?= $row->id_material; ?>" readonly id="id_material<?= $i; ?>_<?= $j; ?>" name="id_material[]">
                                        <input type="hidden" value="<?= $row->v_gelar; ?>" readonly id="v_gelar<?= $i; ?>_<?= $j; ?>" name="v_gelar[]">
                                        <input type="hidden" value="<?= $row->v_set; ?>" readonly id="v_set<?= $i; ?>_<?= $j; ?>" name="v_set[]">
                                        <input type="text" class="form-control input-sm text-right" value="<?= $row->n_quantity_bagus; ?>" step="0.0001" readonly id="n_quantity_bagus<?= $i; ?>_<?= $j; ?>" name="n_quantity_bagus[]">
                                    </td>
                                    <td class="text-center"><i class="fa fa-thumbs-o-up fa-lg text-success" aria-hidden="true"></i></td>
                                </tr>
                            <?php } ?>
                    <?php
                            $j++;
                        }
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>

<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    // trim trailing zeros
    Number.prototype.trimZero = function() {
        // Convert the number to a string
        const numberString = this.toString();

        // Check if the number has a trailing zero in its decimal part
        if (/\.\d0$/.test(numberString)) {
            return numberString; // Return the number as-is with a single trailing zero
        }

        // Otherwise, remove trailing zeros
        const formattedNumber = numberString.replace(/(\.[0-9]*[1-9])0+$/, '$1');

        return formattedNumber;
    };
</script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', 0, 0, <?= date_closing($folder) ?>);
        getStockEach();

        $('select[name*="eproduct"]').each(function() {
            $(this).select2({
                placeholder: 'Cari Nama Product',
                allowClear: false,
                width: "70%"
            });
        })

        $('select[name*="id_marker"]').each(function() {
            $(this).select2({
                placeholder: 'Cari Nama Marker',
                allowClear: false,
                width: "30%"
            });
        })

        $('#ijenis').change(function(event) {
            resetTable();
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function getStockEach() {
        $('.input-stock-repair').each(function() {
            let elementSelect = $(this).closest('tr').find('.select2');
            elementSelect.trigger('change');
        });
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
        $("#send-rfid").attr("hidden", false);
    }); */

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

    for (let counter = 1; counter <= $('#jml').val(); counter++) {
        $('#eproduct' + counter).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            /* templateSelection: formatSelection, */
            width: "100%",
        });
    }


    /**
     * Tambah Item
     */

    //var counterx = counter-1;
    $("#addrow").on("click", function() {
        var counter = $('#jml').val();
        counter++;
        $("#tabledatax").attr("hidden", false);
        //  var iproduct = $('#iproduct'+counterx).val();
        count = $('#tabledatax tr').length;
        // if ((iproduct==''||iproduct==null)&&(count>1)) {
        //     swal('Isi dulu yang masih kosong!!');
        //     counter = counter-1;
        //     counterx = counterx-1;
        //     return false;
        // }
        $('#jml').val(counter);
        var newRow = $("<tr>");
        var cols = "";

        cols += '<td class="text-center"><spanx id="snum' + counter + '">' + count + '</spanx></td>';
        cols += '<td><input type="hidden" readonly id="idproduct' + counter + '" class="form-control" name="idproduct[]"><input type="text" readonly id="iproduct' + counter + '" class="form-control input-sm" name="iproduct' + counter + '"></td>';
        cols += '<td><select type="text" id="eproduct' + counter + '" class="form-control select2" name="eproduct' + counter + '" onchange="getproduct(' + counter + ');"></select> <select type="text" id="id_marker' + counter + '}" class="form-control select2" name="id_marker[]" onchange="getproduct(' + counter + '});"></select></td>';
        cols += '<td><input type="hidden" id="idcolorproduct' + counter + '" class="form-control" name="idcolorproduct[]"><input type="text" readonly id="ecolorproduct' + counter + '" class="form-control input-sm" name="ecolorproduct' + counter + '"></td>';
        cols += '<td><input type="text" id="nquantity_stok' + counter + '" value="" class="form-control input-sm" readonly></td>';
        cols += '<td><input type="number" id="nquantity' + counter + '" class="form-control text-right input-sm" name="nquantity[]" value="" placeholder="0" onkeyup="hetang(' + counter + ');" onchange="hetang(' + counter + ');"></td>';
        cols += '<td><input type="text" id="edesc' + counter + '" class="form-control input-sm" name="edesc[]" placeholder="Isi keterangan jika ada!"></td>';
        cols += '<td class="text-center"><button type="button" title="Delete" data-i = "' + counter + '" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';

        newRow.append(cols);
        $("#tabledatax").append(newRow);

        $('#eproduct' + counter).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            templateSelection: formatSelection,
            width: "70%",
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/dataproduct?itujuan='); ?>' + getItujuan(),
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#emarker' + counter).select2({
            placeholder: 'Cari Nama Marker',
            allowClear: true,
            type: 'POST',
            width: "30%",
            ajax: {
                url: '<?= base_url($folder . '/cform/marker/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: $('#eproduct' + counter).val()
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#nquantity' + counter).on('blur', function() {
            if ($(this).val() == '') {
                $(this).val('0')
            }
        }).on('focus', function() {
            if ($(this).val() == '0') {
                $(this).val('')
            }
        }).on('keypress', function() {
            return hanyaAngka($(this));
        }).on('keyup', function() {
            hetang(counter)
            berhitung(counter)
        })
    });

    function hetang(params) {
        var qty = parseFloat($('#nquantity' + params).val());
        var stok = parseFloat($('#nquantity_stok' + params).val());
        if (qty > stok) {
            swal("Maaf :(", "Quantity Kirim tidak boleh lebih besar dari Stok = " + stok, "error");
            $('#nquantity' + params).val(stok);
        }
        berhitung(counter)
    }

    function berhitung(i) {
        var n_quantity_product = parseFloat($('#nquantity' + i).val());


        if (isNaN(n_quantity_product)) {
            n_quantity_product = 0;
        }

        for (let j = 0; j < $(`#tabledatax .td${i}`).length; j++) {
            var n_quantity_total = parseFloat($('#n_quantity_total' + i + '_' + j).val());
            var n_kebutuhan_perpcs = parseFloat($('#n_kebutuhan_perpcs' + i + '_' + j).text());
            var n_quantity_rusak = parseFloat($('#n_quantity_rusak' + i + '_' + j).val());
            if (isNaN(n_quantity_rusak)) {
                n_quantity_rusak = 0;
            }
            if (n_quantity_rusak > n_quantity_total) {
                n_quantity_rusak = n_quantity_total;
                $('#n_quantity_rusak' + i + '_' + j).val(n_quantity_rusak);
            }
            var n_quantity_total = (n_quantity_product * n_kebutuhan_perpcs);
            $('#n_quantity_total' + i + '_' + j).val(n_quantity_total);
            var n_quantity_bagus = (n_quantity_product * n_kebutuhan_perpcs) - n_quantity_rusak;
            $('#n_quantity_bagus' + i + '_' + j).val(n_quantity_bagus);
        }
    }

    function formatSelection(val) {
        return val.name;
    }

    function getproduct(id) {
        ada = false;
        var a = $('#eproduct' + id).val();
        var x = $('#jml').val();
        for (i = 1; i <= x; i++) {
            var b = $('#iproduct' + i).val();
            //alert(b);
            if ((a == $('#eproduct' + i).val()) && (i != x)) {
                swal("kode Barang : " + b + " sudah ada !!!!!");
                ada = true;
                break;
            } else {
                ada = false;
            }
        }

        if (!ada) {
            var eproduct = $('#eproduct' + id).val();
            $.ajax({
                type: "post",
                data: {
                    'eproduct': eproduct,
                    'ibagian': $('#ibagian').val(),
                    'dretur': $('#dretur').val(),
                    'ijenis': $('#ijenis').val(),
                    'itujuan': getItujuan()
                },
                url: '<?= base_url($folder . '/cform/getproduct'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#idproduct' + id).val(data[0].id_product);
                    $('#id_marker' + id).html((data['data'][0].id_marker) ? `<option value="${data['data'][0].id_marker}" selected>${data['data'][0].e_marker_name}</option>` : '');
                    $('#iproduct' + id).val(data[0].i_product_base);
                    $('#idcolorproduct' + id).val(data[0].id_color);
                    $('#ecolorproduct' + id).val(data[0].e_color_name);
                    $('#nquantity_stok' + id).val(data[0].n_saldo_akhir);
                    $('#nquantity' + id).focus();
                    if (data['detail'].length > 0) {
                        hapus_tr(id);
                        $(`
                        <tr class="th${id} bold">
                            <td class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                            <td>Kode Material</td>
                            <td>Nama Material</td>
                            <td>Satuan</td>
                            <td class="text-right">Kebutuhan<br>Per PCs</td>
                            <td class="text-right">Qty Total</td>
                            <td class="text-right">Qty Rusak</td>
                            <td class="text-right">Qty Bagus</td>
                            <td class="text-center"><i class="fa fa-list-ul fa-lg" aria-hidden="true"></i></td>
                        </tr>
                        `).insertAfter("#tabledatax .tr" + id);
                        for (let j = 0; j < data['detail'].length; j++) {
                            var newRow = $(`<tr class="td${id}">`);
                            var cols = "";

                            let kebutuhanPerPcs = data['detail'][j]['n_kebutuhan'];
                            kebutuhanPerPcs = parseFloat(kebutuhanPerPcs).trimZero();

                            cols += `
                                <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                <td>${data['detail'][j]['i_material']}</td>
                                <td>${data['detail'][j]['e_material_name']}</td>
                                <td>${data['detail'][j]['e_satuan_name']}</td>
                                <td class="text-right"><span id="n_kebutuhan_perpcs${id}_${j}">${kebutuhanPerPcs}</span></td>
                                <td class="text-right"><input type="text" class="form-control input-sm text-right" value="0" readonly id="n_quantity_total${id}_${j}" name="n_quantity_total[]"></td>
                                <td class="text-right"><input type="number" class="form-control input-sm text-right" autocomplete="off" value="0" min="0" onkeyup="berhitung(${id});" onchange="berhitung(${id});" onblur="berhitung(${id});" onkeypress="berhitung(${id});" id="n_quantity_rusak${id}_${j}" name="n_quantity_rusak[]"></td>
                                <td class="text-right">
                                    <input type="hidden" value="${data['detail'][j]['id_product_base']}" readonly id="id_product${id}_${j}" name="id_product[]">
                                    <input type="hidden" value="${data['detail'][j]['id_material']}" readonly id="id_material${id}_${j}" name="id_material[]">
                                    <input type="hidden" value="${data['detail'][j]['v_gelar']}" readonly id="v_gelar${id}_${j}" name="v_gelar[]">
                                    <input type="hidden" value="${data['detail'][j]['v_set']}" readonly id="v_set${id}_${j}" name="v_set[]">
                                    <input type="text" class="form-control input-sm text-right" value="0" step="0.0001" readonly id="n_quantity_bagus${id}_${j}" name="n_quantity_bagus[]">
                                </td>
                                <td class="text-center"><i class="fa fa-thumbs-o-up fa-lg text-success" aria-hidden="true"></i></td>
                            `;
                            newRow.append(cols);
                            $(newRow).insertAfter("#tabledatax .th" + id);
                            // $("#tabledatax").append(newRow);         
                        }
                    };
                },
                error: function() {
                    swal('Error :)');
                }
            });
        } else {
            $('#idproduct' + id).html('');
            $('#iproduct' + id).html('');
            $('#eproduct' + id).html('');
            $('#idcolorproduct' + id).html('');
            $('#ecolorproduct' + id).html('');
            $('#idproduct' + id).val('');
            $('#iproduct' + id).val('');
            $('#eproduct' + id).val('');
            $('#idcolorproduct' + id).val('');
            $('#ecolorproduct' + id).val('');
        }
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        $('#jml').val(counter);
        del();
        hapus_tr($(this).data('i'));
    });

    function del() {
        obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    //new script
    function number() {
        if (($('#ibagian').val() == $('#ibagianold').val())) {
            $('#isj').val($('#isjold').val());
        } else {
            $.ajax({
                type: "post",
                data: {
                    'tgl': $('#ddocument').val(),
                    'ibagian': $('#ibagian').val(),
                },
                url: '<?= base_url($folder . '/cform/number'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#idocument').val(data);
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }

        clearDetailBarang();
    }

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#idocument").attr("readonly", false);
        } else {
            $("#idocument").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    $("#idocument").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'kodeold': $('#idocumentold').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkodeedit'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    function konfirm() {
        let valid = true;
        $(document).find('input[name*=n_quantity_rusak]').each(function() {
            if ($(this).val() == '' || isNaN($(this).val())) {
                valid = false;
            }
        });

        if (!valid) {
            swal('Input quantity rusak tidak boleh kosong')
            return false;
        }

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
                // $(this).find("td .inputitem").each(function() {
                //     if ($(this).val()=='' || $(this).val()==null || $(this).val()==0) {
                //         swal('Quantity Tidak Boleh Kosong Atau 0!');
                //         ada = true;
                //     }
                // });
            });
            if (!ada) {
                return true;
            } else {
                return false;
            }
        }

    }

    function clearDetailBarang() {
        // trigger click delete button
        const allButton = $("body .ibtnDel");
        allButton.each(function() {
            $(this).trigger('click');
            counter--;
            counterx--;
            $('#jml').val(counter);
        })
    }

    function getItujuan() {
        return $('#itujuan').val()
    }

    function resetTable() {
        $('#tabledatax tr:not(:first)').remove();
        $('#jml').val(0);
        counter = 0;
    }
</script>