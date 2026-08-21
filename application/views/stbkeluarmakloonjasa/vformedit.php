<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $id_bagian; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tgl Dokumen</label>
                        <label class="col-md-3">Gudang Penerima</label>
                        <div class="col-sm-3">
                            <?php $e_bagian_name = ''; ?>
                            <input type="hidden" name="igudangold" id="igudangold" value="<?= $data->id_bagian_pembuat; ?>">
                            <input type="hidden" id="idpenerimaanspb" name="idpenerimaanspb" class="form-control input-sm" required="" value="<?= $data->id_spj; ?>" readonly>
                            <select name="igudang" id="igudang" class="form-control" onchange="number();" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <?php $is_selected = ($row->id == $data->id_bagian_pembuat) ? 'selected' : ''; ?>
                                        <?php if ($is_selected == 'selected') {
                                            $e_bagian_name = $row->e_bagian_name . ' (' . $row->i_bagian . ')';
                                        } ?>
                                        <option value="<?= $row->id; ?>" <?= $is_selected ?>>
                                            <?= $row->e_bagian_name . ' (' . $row->i_bagian . ')'; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <!-- <input type="text" class="form-control input-sm" value="<?= $e_bagian_name ?>" readonly> -->
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                <input type="hidden" name="idocumentold" id="idocumentold" value="<?= $data->i_document; ?>">
                                <input type="text" name="idocument" id="idocument" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button">
                            </div>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                        </div>
                        <div class="col-sm-3">
                            <input id="ddocument" name="ddocument" class="form-control input-sm date date-document" value="<?= $data->d_document; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="xbagian" id="xbagian" value="<?= $data->id_bagian_pembuat; ?>">
                            <select class="form-control select2" id="ibagian" name="ibagian" data-placeholder="Pilih Gudang" required>
                                <option value="<?= $data->id_bagian_penerima ?>"><?= $data->e_bagian_penerima ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Dokumen OM</label>
                        <label class="col-md-3">Tgl Dokumen OM</label>
                        <label class="col-md-3">Nomor SJ</label>
                        <label class="col-md-3">Tgl SJ</label>
                        <div class="col-sm-3">
                            <input type="text" id="ireferensiom" name="ireferensiom" class="form-control input-sm" required="" value="<?= $data->i_referensi_om; ?>" readonly>
                            <input type="hidden" id="idreferensiom" name="idreferensiom" class="form-control input-sm" required="" value="<?= $data->id_document_om; ?>">
                            <input type="hidden" id="etablename" name="etablename" class="form-control input-sm" required="" value="<?= $data->e_table_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dreferensiom" name="dreferensiom" class="form-control input-sm date" required="" value="<?= $data->d_referensi_om; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ireferensisj" name="ireferensisj" class="form-control input-sm" required="" value="<?= $data->i_referensi_sj; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dreferensisj" name="dreferensisj" class="form-control input-sm date" required="" value="<?= $data->d_referensi_om; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Tipe Makloon</label>
                        <label class="col-md-3">Pelanggan</label>
                        <label class="col-sm-6">Keterangan</label>
                        <div class="col-sm-3">
                            <!-- <select class="form-control select2" id="idtypemakloon" name="idtypemakloon" data-placeholder="Pilih Tipe Makloon" required>
                                <option value="<?= $data->id_type_makloon; ?>" selected><?= $data->e_type_makloon_name ?></option>
                            </select> -->
                            <input type="hidden" id="idtypemakloon" name="idtypemakloon" value="<?= $data->id_type_makloon ?>">
                            <input type="text" id="etypemakloon" name="etypemakloon" value="<?= $data->e_type_makloon_name ?>" class="form-control input-sm" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ecustomername" name="ecustomername" class="form-control input-sm" required="" value="<?= $data->e_customer_name; ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm" name="remark" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-5 col-sm-10">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" onclick="return konfirm();" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $id_bagian; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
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
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th style="width: 10%;">Kode Produk/Material</th>
                        <th style="width: 25%;">Nama Produk/Material</th>
                        <th style="width: 10%;">Warna</th>
                        <th style="width: 10%;">Size</th>
                        <th style="width: 10%;">Satuan</th>
                        <th class="text-right" style="width: 8%;">Stok</th>
                        <th class="text-right" style="width: 8%;">Quantity Order</th>
                        <th class="text-right" style="width: 8%;">Quantity Kirim</th>
                        <th>Keterangan</th>
                        <th><label class="custom-control custom-checkbox">
                                <input type="checkbox" id="chkall" name="chkall" checked class="custom-control-input">
                                <span class="custom-control-indicator"></span>
                                <span class="custom-control-description"></span>
                            </label></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    if ($detail) {
                        foreach ($detail as $row) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td>
                                    <input readonly="" type="hidden" name="items[<?= $i ?>][idproduct]" id="idproduct<?= $i; ?>" class="form-control input-sm" value="<?= $row->id_product; ?>">
                                    <input readonly="" type="hidden" name="items[<?= $i ?>][etablename]" id="etablename<?= $i; ?>" class="form-control input-sm" value="<?= $row->e_table_name; ?>">
                                    <input readonly="" type="text" name="items[<?= $i ?>][iproductjasa]" id="iproductjasa<?= $i; ?>" class="form-control input-sm" value="<?= $row->i_product_jasa; ?>">
                                </td>
                                <td>
                                    <input readonly="" type="text" name="items[<?= $i ?>][eproductjasa]" id="eproductjasa<?= $i; ?>" class="form-control input-sm" value="<?= htmlentities($row->e_product_jasa_name); ?>">
                                </td>
                                <td>
                                    <input readonly="" type="text" name="items[<?= $i ?>][ecolorname]" id="ecolorname<?= $i; ?>" class="form-control input-sm" value="<?= htmlentities($row->e_color_name); ?>">
                                </td>
                                <td>
                                    <input readonly="" type="text" name="items[<?= $i ?>][esizename]" id="esizename<?= $i; ?>" class="form-control input-sm" value="<?= htmlentities($row->e_size_name); ?>">
                                </td>
                                <td>
                                    <input type="hidden" id="idsatuan<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="items[<?= $i ?>][idsatuan]" value="<?= $row->id_satuan; ?>" readonly>
                                    <input type="text" id="esatuanname<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="items[<?= $i ?>][esatuanname]" value="<?= $row->e_satuan_name; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="nstok<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="items[<?= $i ?>][nstok]" value="<?= $row->n_stok; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="nquantityorder<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="items[<?= $i ?>][nquantityorder]" value="<?= $row->n_quantity; ?>" readonly>
                                </td>
                                <td>
                                    <input type="hidden" value="<?= $row->n_quantity; ?>" id="nquantityordersisa<?= $i; ?>" name="items[<?= $i ?>][nquantityordersisa]" />
                                    <input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm nquantity" autocomplete="off" name="items[<?= $i ?>][nquantity]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $row->n_quantity; ?>" onkeyup="angkahungkul(this); ceksisa(<?= $i; ?>);">
                                </td>
                                <td>
                                    <input type="text" value="<?= $row->e_remark ?>" id="e_note<?= $i; ?>" class="form-control input-sm" name="items[<?= $i ?>][e_note]">
                                </td>
                                <td>
                                    <label class="custom-control custom-checkbox">
                                        <input type="checkbox" id="chk<?= $i ?>" checked name="items[<?= $i ?>][chk]" class="custom-control-input">
                                        <span class="custom-control-indicator"></span>
                                        <span class="custom-control-description"></span>
                                    </label>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<?php
$return_date_closing = date_closing($folder);
$return_date_closing = json_decode($return_date_closing);
$return_date_closing->min_date = date('d-m-Y', strtotime($data->d_referensi_om));
?>
<script>
    function updateStockItem(el) {
        let idProduct = $(el).closest('tr').find('input[id*="idproduct"]').val();
        let tableName = $(el).closest('tr').find('input[id*="etablename"]').val();

        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/get_stock_jasa'); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    'd_document': $('#ddocument').val(),
                    'id_bagian_pembuat': $('#igudang').val(),
                    'id_product': idProduct,
                    'e_table_name': tableName,
                    'id_type_makloon_base': $('#idtypemakloon').val(),
                },
                success: function(result) {
                    myResolve(result);
                },
                error: function(error) {
                    myReject(error);
                }
            });
        });

        myPromise.then(
            function(response) {
                /** set default chk is disabled */
                $(el).closest('tr').find('input[name^="items"][name$="[chk]"]')
                    .prop('disabled', 'disabled');

                if (response.status == 'true') {
                    const stock = parseFloat(response?.data?.n_saldo_akhir ?? 0);
                    $(el).val(stock);

                    /** update default quantity kirim */
                    let qtyKirim = $(el).closest('tr').find('input[name^="items"][name$="[nquantity]"]').val();
                    let qtySisa = $(el).closest('tr').find('input[name^="items"][name$="[nquantityordersisa]"]').val();
                    let value = parseFloat(stock) > parseFloat(qtySisa) ? qtySisa : stock;
                    $(el).closest('tr').find('input[name^="items"][name$="[nquantity]"]').val(value);
                    if (value > 0) {
                        $(el).closest('tr').find('input[name^="items"][name$="[chk]"]').prop('disabled', false);
                    }
                    // if (parseFloat(qtyKirim) > parseFloat(stock)) {
                    //     /* update style baris */
                    //     // $(el).closest('tr').css({'background-color':'#FB9678'});
                    //     $(el).closest('tr').find('input[name^="items"][name$="[nquantity]"]').val(parseFloat(stock) > parseFloat(qtySisa) ? qtySisa : stock);
                    // } else {
                    //     // $(el).closest('tr').css({'background-color':'unset'});
                    //     $(el).closest('tr').find('input[name^="items"][name$="[nquantity]"]').val(parseFloat(stock) > parseFloat(qtySisa) ? qtySisa : stock);
                    //     $(el).closest('tr').find('input[name^="items"][name$="[chk]"]').prop('disabled', false);
                    // }
                } else {
                    $(el).closest('tr').find('input[name^="items"][name$="[nquantity]"]').val(0);
                }
            },
            function(error) {
                console.log(error)
            }
        );
    }


    function updateStock() {
        // console.log('updateStock');
        /** clear current value */
        $('#tabledatax input[name^="items"][name$="[nstok]"]').each(function() {
            const t = $(this);
            t.val(0);
            updateStockItem(t);
        })
    };


    $(document).ready(function() {
        // showCalendar('.date');
        // Calendar('.date-document', 0, null, <?php /* date_closing($folder) */ ?>);
        // Calendar('.date-document', 0, null, <?= json_encode($return_date_closing) ?>);
        fixedtable($('.table'));
        $('.select2').select2({
            width: '100%',
        });

        /* $('.date-document').on('change', function() {
            const ddocument = $(this).val();
            $('#dsj').val(ddocument);
        }); */

        if ($(`#id`).val() == '') {
            $('#igudang').select2().on('change', updateStock);

            $('#igudang').trigger('change');
        } else {
            $('#igudang').select2()
        }

        updateStock();

        $('#ibagian').select2({
            placeholder: 'Pilih Gudang',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/bagian'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#xbagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        })

        /* $('#idtypemakloon').select2({
            placeholder: 'Pilih Tipe makloon',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/type_makloon'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        }); */

        // master check/uncheck
        $("#chkall").on("change", function() {
            let checked = $(this).is(":checked");
            $("#tabledatax tbody input[type=checkbox]").prop("checked", checked);
        });

        // sinkronisasi kalau user centang/uncentang row manual
        $("#tabledatax tbody").on("change", "input[type=checkbox]", function() {
            let total = $("#tabledatax tbody input[type=checkbox]").length;
            let checked = $("#tabledatax tbody input[type=checkbox]:checked").length;
            $("#chkall").prop("checked", total === checked);
        });
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#ddocument').change(function(event) {
        number();
    });

    $("#idocument").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#igudang').val(),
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

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#igudang').val(),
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

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "/" . $id_bagian; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "/" . $id_bagian; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto . "/" . $id_bagian; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    function getproductbybagianpenerima() {
        $.ajax({
            type: "post",
            data: {
                'idpenerimaanspb': $(`#idpenerimaanspb`).val(),
                'idreferensiom': $(`#idreferensiom`).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/getproductbyibagian'); ?>',
            dataType: "json",
            success: function(data) {
                $(`#tabledatax tbody`).html('');
                let appendTrElement = ``;
                if (data.length > 0) {
                    data.map((val, ind) => {
                        appendTrElement += `
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum${ind+1}">${ind+1}</spanx>
                                </td>
                                <td>
                                    <input readonly="" type="hidden" name="items[${ind+1}][idproduct]" id="idproduct${ind+1}" class="form-control input-sm" value="${val.id_product}">
                                    <input readonly="" type="text" name="items[${ind+1}][iproductjasa]" id="iproductjasa${ind+1}" class="form-control input-sm" value="${val.i_product_jasa}">
                                </td>
                                <td>
                                    <input readonly="" type="text" name="items[${ind+1}][eproductjasa]" id="eproductjasa${ind+1}" class="form-control input-sm" value="${val.e_product_jasa_name}">
                                </td>
                                <td>
                                    <input type="hidden" id="idsatuan${ind+1}" class="form-control input-sm" autocomplete="off" name="items[${ind+1}][idsatuan]" value="${val.id_satuan}" readonly>
                                    <input type="text" id="esatuanname${ind+1}" class="form-control input-sm" autocomplete="off" name="items[${ind+1}][esatuanname]" value="${val.e_satuan_name}" readonly>
                                </td>
                                <td>
                                    <input type="text" id="nstok${ind+1}" class="form-control text-right input-sm" autocomplete="off" name="items[${ind+1}][nstok]" value="${val.n_stok}" readonly>
                                </td>
                                <td>
                                    <input type="text" id="nquantityorder${ind+1}" class="form-control text-right input-sm" autocomplete="off" name="items[${ind+1}][nquantityorder]" value="${val.n_quantity_sisa}" readonly>
                                </td>
                                <td>
                                    <input type="hidden" value="${val.n_quantity_sisa}" id="nquantityordersisa${ind+1}" name="items[${ind+1}][nquantityordersisa]" />
                                    <input type="text" id="nquantity${ind+1}" class="form-control text-right input-sm nquantity" autocomplete="off" name="items[${ind+1}][nquantity]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="${val.n_quantity_sisa}" onkeyup="angkahungkul(this); ceksisa(${ind+1});">
                                </td>
                                <td>
                                    <input type="text" value="" id="e_note${ind+1}" class="form-control input-sm" name="items[${ind+1}][e_note]">
                                </td>
                                <td>
                                    <label class="custom-control custom-checkbox">
                                        <input type="checkbox" id="chk${ind+1}" name="items[${ind+1}][chk]" class="custom-control-input">
                                        <span class="custom-control-indicator"></span>
                                        <span class="custom-control-description"></span>
                                    </label>
                                </td>
                            </tr>
                        `;
                    }).join('')
                }
                $(`#tabledatax tbody`).html(appendTrElement);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function ceksisa(i) {
        let n_stok = parseFloat($('#nstok' + i).val());
        let n_quantity_el = $('#nquantity' + i);
        let n_quantity = parseFloat(n_quantity_el.val());
        let n_sisa = parseFloat($('#nquantityordersisa' + i).val());
        let label = (n_sisa > n_stok) ? 'stok' : 'sisa om';
        if (n_quantity > n_sisa || n_quantity > n_stok) {
            swal(`Qty tidak boleh lebih dari ${label} = ${(n_sisa > n_stok) ? n_stok : n_sisa}`);
            n_quantity_el.val((n_sisa > n_stok) ? n_stok : n_sisa);
        }
    }

    function konfirm() {
        let checked = $("#tabledatax tbody input[type=checkbox]:checked:not(:disabled)");
        if (checked.length <= 0) {
            swal(`Harap ceklis minimal satu produk untuk menyimpan`);
            return false;
        }

        let ada = false;
        checked.each(function(i, e) {
            let iproductjasa = $(this).closest('tr').find(`input[id^=iproductjasa]`).val();
            let nquantity = parseFloat($(this).closest('tr').find(`input.nquantity`).val());
            if (nquantity <= 0) {
                swal(`Qty produk ${iproductjasa} yang terceklis tidak boleh 0`);
                ada = true;
            }
        });

        if (!ada) {
            return true;
        } else {
            return false;
        }
    }
</script>