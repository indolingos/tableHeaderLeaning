<?php

/** extract i referensi */


?>

<style>
    .mw-8 {
        min-width: 8rem;
    }

    .mw-16 {
        min-width: 16rem;
    }
</style>

<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan_transfer'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-sm-3">Partner</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="" onchange="number();">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="idocument" id="i_document_bbm" required="" readonly="" autocomplete="off" placeholder="" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <?php /*<span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> */ ?>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" value="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" id="e_partner" value="<?= @$supplier->e_supplier_name ?>" readonly>
                            <input type="hidden" id="ipartner" name="ipartner" value="<?= @$supplier->id ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Surat Jalan Dari Supplier</label>
                        <label class="col-md-3">Tanggal Supplier</label>
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <?php $selected_document_ref = [];
                            $list_i_sj = [];
                            $list_d_sj = []; ?>
                            <?php foreach ($items as $item) {
                                $json = json_decode($item['data_json']);
                                foreach ($json as $key) {
                                    $key = (array) $key;
                                    if (!in_array($key['i_sj'], $selected_document_ref)) {
                                        $list_i_sj[] = $key['i_sj'];
                                        $selected_document_ref[] = $key['i_sj'];
                                    }

                                    if (!in_array($key['d_sj'], $selected_document_ref)) {
                                        $list_d_sj[] = $key['d_sj'];
                                        $selected_document_ref[] = $key['d_sj'];
                                    }
                                }
                            ?>
                            <?php }
                            $list_i_sj_text = join(", ", $list_i_sj);
                            ?>
                            <textarea id="idocumentsup" name="idocumentsup" class="form-control input-sm" required="" onkeyup="gede(this);" readonly><?= $list_i_sj_text ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <?php $list_d_sj_text = join(", ", $list_d_sj); ?>
                            <input type="text" id="dsupplier" name="dsupplier" class="form-control input-sm" required="" value="<?= date('d-m-Y', strtotime($list_d_sj_text)); ?>" readonly>
                        </div>
                        <div class="col-sm-3" id="eks">
                            <select name="ireffeks" id="ireffeks" multiple="multiple" class="form-control select2" disabled="true">
                                <?php $selected_document_ref = []; ?>
                                <?php foreach ($items as $item) { ?>
                                    <?php if (!in_array($item['id_document_ref'], $selected_document_ref)) { ?>
                                        <option value="<?= $item['id_document_ref'] ?>" selected><?= $item['i_document_ref'] ?></option>
                                    <?php $selected_document_ref[] = $item['id_document_ref'];
                                    } ?>
                                <?php } ?>
                            </select>
                            <?php $selected_id_type_makloon = [];
                            $list_id_type_makloon = []; ?>
                            <?php foreach ($items as $item) {
                                $json = json_decode($item['data_json']);
                                foreach ($json as $key) {
                                    $key = (array) $key;
                                    if (!in_array($key['id_type_makloon'], $selected_id_type_makloon)) {
                                        $list_id_type_makloon[] = $key['id_type_makloon'];
                                        $selected_id_type_makloon[] = $key['id_type_makloon'];
                                    }
                                }
                            ?>
                            <?php }
                            $list_id_type_makloon_text = join(", ", $list_id_type_makloon);
                            ?>
                            <input type="hidden" name="itype" value="<?= $list_id_type_makloon[0] ?>">
                            <?php $selected_spb_po = [];
                            $list_i_spb_po = []; ?>
                            <?php foreach ($items as $item) {
                                $json = json_decode($item['data_json']);
                                foreach ($json as $key) {
                                    $key = (array) $key;
                                    if (!in_array($key['i_spb_po'], $selected_spb_po)) {
                                        $list_i_spb_po[] = $key['i_spb_po'];
                                        $selected_spb_po[] = $key['i_spb_po'];
                                    }
                                }
                            ?>
                            <?php }
                            $list_i_spb_po_text = join(", ", $list_i_spb_po);
                            ?>
                            <input type="hidden" name="i_spb_po" value="<?= $list_i_spb_po[0] ?>">
                        </div>
                        <div class="col-sm-3">
                            <textarea type="text" name="eremarkh" placeholder="Isi keterangan jika ada!!!" class="form-control input-sm" maxlength="250"></textarea>
                        </div>
                    </div>

                    <?php /** Testing RFID support */ ?>
                    <?php if (is_rfid()) { ?>
                        <div class="form-group row">
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="ti-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col">
                                <button type="button" hidden="true" id="send" onclick="changestatus('<?= $folder; ?>',$('#kode').val(),'2');" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col">
                                <button type="button" hidden="true" id="send-rfid" onclick="changestatus('<?= $folder; ?>',$('#kode').val(),'2');" class="btn btn-warning btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send (RFID)</button>
                            </div>
                        </div>

                    <?php } else { ?>
                        <div class="form-group row">
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="ti-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col">
                                <button type="button" hidden="true" id="send" onclick="changestatus('<?= $folder; ?>',$('#kode').val(),'2');" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                        </div>

                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="col-sm-3">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive" style="overflow-x: scroll;">
            <table id="tabledatax" class="table color-table success-table table-bordered" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th style="width: 8%;">No. Dok Keluar</th>
                        <th style="width: 8%;">No. SJ Supplier</th>
                        <th style="width: 8%;">No. OM</th>
                        <th style="width: 32%;">Nama Barang</th>
                        <th style="width: 8%;">Warna</th>
                        <th style="width: 8%;">Size</th>
                        <th class="text-right" style="width: 8%;">Qty Penyusun</th>
                        <th class="text-right" style="width: 8%;">Qty Kirim</th>
                        <th class="text-right" style="width: 8%;">Qty Terima</th>
                        <th style="width: 16%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0; ?>
                    <?php $i = 0;
                    $counter_item = 1;
                    foreach ($items as $item) {
                        $id_document_ref = $item['id_document_ref'];
                        $id_type_makloon = $list_id_type_makloon[0];
                        $i_document_ref = $item['i_document_ref'];
                        $json = json_decode($item['data_json']);
                        $group = "";
                        foreach ($json as $key) { ?>
                            <?php if ($group != $key->id_product_wip) {
                                $counter_item = 1;
                                /** restart numbering */ ?>
                                <tr id="tr<?= $i ?>" data-product_wip="<?= $key->id_product_wip ?>" data-key="product_wip">
                                    <td class="text-center text-primary">
                                        <?= /* $index +1 */ '#' ?>
                                    </td>
                                    <td><?= $key->i_document_ref ?></td>
                                    <td><?= $key->i_sj ?></td>
                                    <td><?= $key->i_spb_po ?></td>
                                    <td><?= $key->i_product . ' - ' . $key->e_product_name ?></td>
                                    <td><?= $key->e_color_name ?></td>
                                    <td><?= $key->e_size_name ?></td>
                                    <td colspan="2" class="text-right"><?= $key->n_deliver ?></td>
                                    <td class="text-right">
                                        <input type="hidden" name="items[<?= $index ?>][ndeliver]" readonly
                                            value="<?= $key->n_deliver ?>" />
                                        <input type="text" class="form-control qty input-sm text-right" name="items[<?= $index ?>][nquantity]" oninput="angkahungkul(this); kalikan_new()"
                                            <?php /* value="<?= @$key->n_deliver ?>" */ ?> />
                                    </td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                            <!-- item panel -->
                            <tr data-product_wip="<?= $key->id_product_wip ?>" data-key="panel_item">
                                <td class="text-center"><?= $counter_item ?>
                                    <input type="hidden" id="id_document_ref<?= $index; ?>" name="items[<?= $index ?>][id_document_ref]" value="<?= $id_document_ref ?>" />
                                    <input type="hidden" id="id_type_makloon<?= $index; ?>" name="items[<?= $index ?>][id_type_makloon]" value="<?= $id_type_makloon ?>" />
                                    <input type="hidden" id="id_panel_item<?= $index; ?>" name="items[<?= $index ?>][id_panel_item]" value="<?= $key->id_panel_item; ?>">
                                    <input type="hidden" id="id_product_wip<?= $index; ?>" name="items[<?= $index ?>][id_product_wip]" value="<?= $key->id_product_wip ?>" />
                                    <input type="hidden" id="id_marker<?= $index; ?>" name="items[<?= $index ?>][id_marker]" value="<?= $key->id_marker ?>" />
                                    <input type="hidden" id="i_sj<?= $index; ?>" name="items[<?= $index ?>][i_sj]" value="<?= $key->i_sj ?>" />
                                    <input type="hidden" id="i_document_ref<?= $index; ?>" name="items[<?= $index ?>][i_document_ref]" value="<?= $i_document_ref ?>" />
                                    <input type="hidden" id="i_spb_po<?= $index; ?>" name="items[<?= $index ?>][i_spb_po]" value="<?= $key->i_spb_po ?>" />
                                    <input type="hidden" id="n_deliver<?= $index; ?>" name="items[<?= $index ?>][n_deliver]" value="<?= $key->n_deliver ?>" />
                                    <input type="hidden" id="n_quantity<?= $index; ?>" name="items[<?= $index ?>][n_quantity]" value="<?= @$key->n_deliver ?>" />
                                </td>
                                <td colspan="3">
                                    <input class="form-control input-sm" readonly type="text" value="<?= $key->i_panel; ?>">
                                </td>
                                <td colspan="3">
                                    <input class="form-control input-sm" readonly type="text" value="<?= $key->i_material . ' - ' . $key->e_material_name; ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control qty input-sm text-right" autocomplete="off" type="text"
                                        id="n_qty_penyusun<?= $index; ?>"
                                        name="items[<?= $index ?>][n_qty_penyusun]" value="<?= $key->n_qty_penyusun; ?>">
                                </td>
                                <td>
                                    <input readonly class="form-control qty input-sm text-right" autocomplete="off" type="text"
                                        id="nqtypanel<?= $index; ?>"
                                        name="items[<?= $index ?>][nqtypanel]" value="<?= /* $key->n_quantity_panel; */ $key->n_deliver * $key->n_qty_penyusun ?>"
                                        onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}">
                                </td>
                                <td>
                                    <input readonly class="form-control qty input-sm text-right" autocomplete="off" type="text"
                                        id="nqtysisa<?= $index; ?>"
                                        name="items[<?= $index ?>][nqtysisa]" value="0"
                                        onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"
                                        onkeyup="angkahungkul(this);">
                                </td>
                                <td><input type="text" class="form-control input-sm" name="items[<?= $index ?>][e_remark]" value="<?= $key->e_remark; ?>" placeholder="Isi keterangan jika ada!" autocomplete="off" /></td>
                            </tr>
                        <?php $group = $key->id_product_wip;
                            $i++;
                            $counter_item++;
                            $index++;
                        } ?>
                    <?php }
                    $list_i_sj_text = join(", ", $list_i_sj);
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<input type="hidden" name="jml" id="jml" value="<?= $index ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script type="text/javascript">
    $(document).ready(function() {
        // $('#i_document_bbm').mask('SSS-0000-000000S');
        $('.select2').select2();
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        number();
    });

    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    $("#i_document_bbm").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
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

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#i_document_bbm").attr("readonly", false);
        } else {
            $("#i_document_bbm").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_document_bbm').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }


    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "', '" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "', '" . $dto; ?>');
    });

    $('#submit').on('click', function() {
        console.log('validasi submit');
        let isValid = true;
        $('#tabledatax tbody input[name$="[nquantity]"]').each(function() {
            // init function
            let inputValue = parseFloat($(this).val()) || 0;
            if (inputValue <= 0) {
                isValid = false;
            }
        })

        if (!isValid) {
            swal('Quantity Masuk tidak boleh kosong atau 0!');
            return false;
        }
    })

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
        $("#send-rfid").attr("hidden", false);
    }); */

    $(document).ready(function() {

        $('#ireffeks').select2({
            placeholder: 'Cari No Referensi',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/refeksternal'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ipartner: $('#ipartner').val(),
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

    $("#ireffeks").change(function() {
        /* regenerate nomor dokumen - BTM */
        number();

        $("#ireffeks").val($(this).val());
        $("#tabledatax tr:gt(0)").remove();
        $("#jml").val(0);
        $.ajax({
            type: "post",
            data: {
                'id': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/getdetailrefeks'); ?>',
            dataType: "json",
            success: function(data) {
                $('#tabledatax').attr('hidden', false);
                $('#jml').val(data['detail'].length);
                for (let a = 0; a < data['detail'].length; a++) {
                    var no = a + 1;
                    var cols = "";
                    var newRow = $("<tr>");
                    cols += '<td class="text-center">' + no + '</td>';
                    cols += '<td class="text-center"><input type="text" class="form-control input-sm" readonly id="ireferensi' + no + '" name="ireferensi' + no + '" value="' + data['detail'][a]['i_document'] + '"><input hidden class="form-control input-sm" readonly id="id_document' + no + '" name="id_document' + no + '" value="' + data['detail'][a]['id'] + '"><input hidden class="form-control input-sm" readonly id="id_product' + no + '" name="id_product' + no + '" value="' + data['detail'][a]['id_product_wip'] + '"></td>';
                    cols += '<td><input class="form-control input-sm" readonly id="iproduct' + no + '" name="iproduct' + no + '" value="' + data['detail'][a]['i_product_base'] + ' - ' + data['detail'][a]['e_product_basename'] + '"></td>';
                    cols += '<td><input type="hidden" id="icolor' + no + '" name="icolor' + no + '" value="' + data['detail'][a]['i_color'] + '"><input readonly class="form-control input-sm" id="ecolor' + no + '" name="ecolor' + no + '" value="' + data['detail'][a]['e_color_name'] + '"></td>';
                    cols += '<td><input readonly class="form-control input-sm" id="e_size_remark' + no + '" name="e_size_remark' + no + '" value="' + data['detail'][a]['e_size_remark'] + '"></td>';
                    cols += '<td><input class="form-control input-sm text-right" readonly id="nquantitykeluar' + no + '" name="nquantitykeluar' + no + '" value="' + data['detail'][a]['n_quantity'] + '"></td>';
                    cols += '<td><input class="form-control input-sm text-right" readonly id="sisa' + no + '" name="sisa' + no + '" value="' + data['detail'][a]['n_quantity_sisa'] + '"></td>';
                    cols += '<td><input class="form-control input-sm text-right inputitem" id="nquantity' + no + '" name="nquantity' + no + '" value="' + data['detail'][a]['n_quantity_sisa'] + '" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' onkeypress="return hanyaAngka(event);" onkeyup="ceksaldo(' + no + ');"></td>';
                    cols += '<td><input class="form-control input-sm" id="eremark' + no + '" name="eremark' + no + '" value=""></td>';
                    newRow.append(cols);
                    $("#tabledatax").append(newRow);
                }
            },
            error: function() {
                swal('Data kosong :)');
            }
        });
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    function ceksaldo(i) {
        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#sisa' + i).val())) {
            swal('Quantity Masuk tidak boleh lebih dari Quantity Sisa!!!');
            $('#nquantity' + i).val($('#sisa' + i).val());
        }
        // if (parseFloat($('#nquantity' + i).val()) == '0' || parseFloat($('#nquantity' + i).val()) == null) {
        //     swal('Quantity Masuk tidak boleh 0 atau Kosong!!!');
        //     $('#nquantity' + i).val($('#sisa' + i).val());
        // }
    }

    function konfirm() {
        ada = false;
        if ($('#jml').val() == 0) {
            swal('Isi item minimal 1!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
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

    function validateQuantity(elemenSrc, elemenTarget) {
        src = parseFloat($(elemenSrc).val());
        target = parseFloat($(elemenTarget).val());
        if (isNaN(src) || parseFloat(src) < 0) {
            src = 0;
        }

        if (isNaN(target) || parseFloat(target) < 0) {
            target = 0;
        }

        if (src > target) {
            swal('Maaf', `Tidak bisa melebihi quantity [${target}]`, 'warning');
            $(elemenSrc).val(target);
            return false;
        }
    }

    function kalikan_new(elementReferensi) {
        console.log('kalikan new');
        let inputQty = $(event.target);
        let inputQtyValue = parseFloat(inputQty.val());
        if (isNaN(inputQtyValue) || inputQtyValue < 0) {
            inputQtyValue = 0;
        }

        const idProduct = inputQty.closest('tr').attr('data-product_wip');
        if (idProduct) {
            /** hitung quantity masing-masing item panel */
            let allRowPanel = $(`#tabledatax tr[data-product_wip="${idProduct}"][data-key="panel_item"]`);
            allRowPanel.each(function() {
                $(this).children().find('input[id*="n_quantity"]').val(inputQtyValue);

                let nQtyPenyusun = $(this).children().find('input[id*="n_qty_penyusun"]').val();
                console.log(nQtyPenyusun);
                if (isNaN(nQtyPenyusun) || nQtyPenyusun <= 0) {
                    nQtyPenyusun = 0;
                }

                // $(this).children().find('input[id*="nqtysisa"]').val();
                nQtyAkhir = inputQtyValue * nQtyPenyusun;
                console.log(nQtyAkhir);
                if (typeof nQtyAkhir == undefined || nQtyAkhir == null) {
                    swal("Maaf :(", "Qty tidak valid :(", "error");
                    $(this).children().find('input[id*="nqtysisa"]').val(0);
                    return false;
                }
                $(this).children().find('input[id*="nqtysisa"]').val(nQtyAkhir);
            })
        }
    }

    $(document).ready(function() {
        $('#tabledatax tbody input[name$="[nquantity]"]').each(function() {
            // init function
            $(this).on('keyup', function() {
                console.log('validate qty');
                let target = $(this).closest('tr').children().find('input[name$="[ndeliver]"]');
                validateQuantity($(this), target);
                kalikan_new($(this));
            });
        })
    })
</script>