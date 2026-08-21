<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Tujuan Makloon</label>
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
                                <input type="hidden" name="ibonkold" id="ibonkold" value="<?= $data->i_document; ?>">
                                <input type="text" name="ibonk" id="ibonk" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                <?php /*
                                <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span>
                                */ ?>
                            </div>
                            <?php /*
                            <span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            */ ?>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dbonk" name="dbonk" class="form-control input-sm" required="" readonly value="<?= $data->d_document; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" onchange="number();clear_partner();" required="">
                                <?php if ($kategori) {
                                    foreach ($kategori as $row) : ?>
                                        <?php $selected = ($row->id = $data->id_kategori_jahit) ? 'selected' : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>>
                                            <?= $row->e_nama_kategori; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3">Type Makloon</label>
                        <label class="col-md-3">Partner Makloon</label>
                        <label class="col-md-6">Keterangan</label>

                        <div class="col-sm-3">
                            <select name="itype" id="itype" class="form-control select2" required="">
                                <?php if ($type) {
                                    foreach ($type as $row) : ?>
                                        <?php $selected = ($row->id == $data->id_type_makloon) ? 'selected' : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>>
                                            <?= $row->e_type_makloon_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="ipartner" id="ipartner" class="form-control select2" required="">
                                <option value="<?= $data->id_supplier ?>" selected><?= $data->e_supplier_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" name="eremarkh" placeholder="Isi keterangan jika ada!!!" class="form-control input-sm" maxlength="250"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '17') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm" onclick="getproduct();"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                            <?php } ?>

                            <?php if ($data->i_status == '1' || $data->i_status == '17') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>

                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php $i = 0;
        $counter_item = 1;
        if ($datadetail) { ?>
            <div class="white-box" id="detail">
                <div class="col-sm-3">
                    <h3 class="box-title m-b-0">Detail Barang</h3>
                </div>
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 3%;">No</th>
                                    <th class="text-center" style="width: 25%;">Kode</th>
                                    <th class="text-center" style="width: 25%;">Nama Barang</th>
                                    <th class="text-right" style="width: 5%;">Qty</th>
                                    <th class="text-right" style="width: 8%;">Qty<br />Penyusun</th>
                                    <th class="text-right" style="width: 8%;">Qty<br />Stock</th>
                                    <th class="text-right" style="width: 8%;">Qty<br />Akhir</th>
                                    <th class="text-center">Keterangan</th>
                                    <th class="text-center" style="width: 3%;">Act</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $group = "";
                                foreach ($datadetail as $key) { ?>
                                    <?php if ($group != $key->id_product_wip) {
                                        $counter_item = 1; ?>
                                        <!-- item product -->
                                        <tr id="tr<?= $i ?>" data-product_wip="<?= $key->id_product_wip ?>" data-key="product_wip">
                                            <td colspan="3">
                                                <select data-nourut="<?= $i; ?>" id="idproduct_header<?= $i; ?>" class="form-control input-sm select2" name="idproduct_header<?= $i; ?>">
                                                    <option value="<?= $key->id_product_wip; ?>"><?= $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name; ?></option>
                                                </select>
                                                <select data-nourut="<?= $i; ?>" id="idmarker_header<?= $i; ?>" class="form-control input-sm select2" name="idmarker_header<?= $i; ?>">
                                                    <option value="<?= $key->id_marker; ?>"><?= $key->e_marker_name; ?></option>
                                                </select>
                                            </td>
                                            <td>
                                                <input class="form-control qty input-sm text-right" autocomplete="off" type="text" name="items[<?= $i; ?>][nquantity]" id="nquantity<?= $i; ?>" onblur='if(this.value==""){this.value="0";kalikan_new();}' onfocus='if(this.value=="0"){this.value="";}' value="<?= formatRoundOrInt(@$key->n_quantity_product_wip); ?>" onkeyup="angkahungkul(this); kalikan_new();">
                                            </td>
                                            <td colspan="4"></td>
                                            <td class="text-center">
                                                <button type="button" title="Delete" onclick="hapusdetail(<?= $key->id_product_wip ?>);" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                    <!-- item panel -->
                                    <tr data-product_wip="<?= $key->id_product_wip ?>" data-key="panel_item">
                                        <td class="text-center"><?= $counter_item ?>
                                            <input type="hidden" name="items[<?= $i ?>][idpanel]" value="<?= $key->id_panel_item; ?>">
                                            <input type="hidden" name="items[<?= $i ?>][idproductwip]" value="<?= $key->id_product_wip; ?>">
                                            <input type="hidden" name="items[<?= $i ?>][idmarker]" value="<?= $key->id_marker; ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" value="<?= $key->i_panel; ?>">
                                        </td>
                                        <td>
                                            <input class="form-control input-sm" readonly type="text" value="<?= $key->i_material . ' - ' . $key->e_material_name; ?>">
                                        </td>
                                        <td></td>
                                        <td>
                                            <input readonly class="form-control qty input-sm text-right" autocomplete="off" type="text"
                                                onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"
                                                id="n_qty_penyusun<?= $i; ?>"
                                                name="items[<?= $i ?>][n_qty_penyusun]"
                                                value="<?= $key->n_qty_penyusun; ?>"
                                                onkeyup="angkahungkul(this); kalikan_new();">
                                        </td>
                                        <td>
                                            <input readonly class="form-control qty input-sm text-right" type="text" id="n_stock<?= $i; ?>" name="n_stock[]" value="<?= $key->n_saldo_akhir; ?>">
                                        </td>
                                        <td>
                                            <input readonly class="form-control qty input-sm text-right" autocomplete="off" type="text"
                                                id="nqtysisa<?= $i; ?>"
                                                name="items[<?= $i ?>][nqtysisa]" value="<?= $key->n_quantity; ?>"
                                                onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"
                                                onkeyup="angkahungkul(this);">
                                        </td>
                                        <td colspan="2"><input type="text" class="form-control input-sm" name="items[<?= $i ?>][eremark]" value="<?= $key->e_remark; ?>" placeholder="Isi keterangan jika ada!" autocomplete="off" /></td>
                                    </tr>
                                <?php $group = $key->id_product_wip;
                                    $i++;
                                    $counter_item++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
        <?php } ?>
    </div>
</div>
</form>
<script>
    /** global variable */
    var KEY_ITERATOR = 0;
    let ALL_PRODUCT = [];
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);

        $('#ipartner').select2({
            placeholder: 'Pilih Partner',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/partner/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        itype: $('#itype').val(),
                        itujuan: $('#itujuan').val(),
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

        $('#tabledatax select[id*="idproduct_header"]').each(function() {
            const t = $(this);
            t.select2({
                placeholder: 'Cari Kode / Nama WIP',
                allowClear: true,
                width: "75%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/product_wip/'); ?>',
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
                            results: data
                        };
                    },
                    cache: true
                }
            }).on('change', function() {
                deletePanelItem(t.closest('tr').attr('data-product_wip'));
                t.closest('tr').children().find('select[id*="idmarker_header"]').val('').trigger('change');

                const value = t.val();
                t.closest('tr').attr('data-product_wip', value);

                const noUrut = t.attr('data-nourut');
                getdetail(noUrut);
            })
        })

        $('#tabledatax select[id*="idmarker"]').each(function() {
            const t = $(this);
            t.select2({
                placeholder: 'Cari Nama Marker',
                allowClear: true,
                width: "25%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/marker/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            ipartner: $('#ipartner').val(),
                            ddocument: $('#ddocument').val(),
                            id_product_wip: t.closest('tr').children().find('select[id*="idproduct"]').val()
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
            }).on('change', function() {
                deletePanelItem(t.closest('tr').attr('data-product_wip'));
                const noUrut = t.attr('data-nourut');
                getdetail(noUrut);
            })
        })

        /** tambah ke ALL_PRODUCT */
        $('#tabledatax select[id*="idproduct"]').each(function() {
            const value = $(this).val();
            const idMarker = $(this).closest('tr').children().find('select[id*="idmarker"]').val();
            const uniq = value + idMarker;
            ALL_PRODUCT.push(uniq);
        })

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */


    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });


    function getproduct() {
        let i = $('#tabledatax tr[data-key="panel_item"]').length;

        if ($('#idproduct_header' + i).length >= 1) {
            swal("Perhatian", "Isi Baris Kosong Terlebih Dahulu", "warning");
            return false;
        }

        let html = `
            <!-- item product -->
            <tr id="tr${i}" data-product_wip="" data-key="product_wip">
                <td colspan="3">
                    <select data-nourut="${i}" id="idproduct_header${i}" class="form-control input-sm select2" name="idproduct_header${i}" onchange="getdetail(${i});">
                        <option value=""></option>
                    </select>
                    <select data-nourut="${i}" id="idmarker_header${i}" class="form-control input-sm select2" name="idmarker_header${i}" onchange="getdetail(${i});">
                        <option value=""></option>
                    </select>
                </td>
                <td>
                    <input class="form-control qty input-sm text-right" autocomplete="off" type="text" name="items[${i}][nquantity]" id="nquantity${i}" onblur='if(this.value==""){this.value="0";kalikan_new();}' onfocus='if(this.value=="0"){this.value="";}' value="" onkeyup="angkahungkul(this); kalikan_new();">
                </td>
                <td colspan="4"></td>
                <td class="text-center">
                    <button type="button" title="Delete" onclick="hapusdetail();" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>
            </tr>
        `;

        $("#tabledatax").append(html);
        $('#idproduct_header' + i).select2({
            placeholder: 'Cari Kode / Nama WIP',
            allowClear: true,
            width: "75%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/product_wip/'); ?>',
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
                        results: data
                    };
                },
                cache: true
            }
        })
        /** validasi product sudah ada */
        $('#idproduct_header' + i).on('select2:selecting', function(e) {
            let listProduct = [];

            let value = e.params.args.data.id;
            let idMarker = $(this).closest('tr').children().find('select[id*="idmarker"]').val() ?? '';
            let product = value + idMarker;

            listProduct.push(product);

            let isExists = false;
            $('#tabledatax tbody select[id*="idproduct"]').each(function() {
                const t = $(this);
                let idProduct = t.val();
                let idMarker = t.closest('tr').children().find('select[id*="idmarker"]').val() ?? '';

                if (listProduct.includes(idProduct + idMarker)) {
                    isExists = true;
                } else {
                    listProduct.push(idProduct + idMarker);
                }
            })

            if (isExists) {
                swal('Perhatian', 'Kode Product Sudah Ada!!', 'warning')
                return false;
            }

            //update attributes
            $(this).closest('tr').attr('data-product_wip', value);
        })
        $('#idmarker_header' + i).select2({
            placeholder: 'Cari Nama Marker',
            allowClear: true,
            width: "25%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/marker/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: $('#idmarker_header' + i).closest('tr').children().find('select[id*="idproduct"]').val()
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
        $('#idmarker_header' + i).on('select2:selecting', function(e) {
            let listProduct = [];

            let value = e.params.args.data.id;
            let idProduct = $(this).closest('tr').children().find('select[id*="idproduct"]').val() ?? '';
            let product = idProduct + value;
            listProduct.push(product);

            let isExists = false;
            $('#tabledatax tbody select[id*="idproduct"]').each(function() {
                const t = $(this);
                let idProduct = t.val();
                let idMarker = t.closest('tr').children().find('select[id*="idmarker"]').val() ?? '';

                if (listProduct.includes(idProduct + idMarker)) {
                    isExists = true;
                } else {
                    listProduct.push(idProduct + idMarker);
                }
            })

            if (isExists) {
                swal('Perhatian', 'Kode Product Sudah Ada!!', 'warning')
                return false;
            }
        })
    }

    function getdetail(z) {
        KEY_ITERATOR = z;
        console.log(KEY_ITERATOR);
        /**
         * Cek Barang Sudah Ada
         * Get Harga Barang
         */
        // var z = $(this).data('nourut');
        var idproduct = $("#idproduct_header" + z).val();
        var idmarker = $("#idmarker_header" + z).val();
        var ada = true;
        if (idproduct != '' && idmarker != '') {
            for (var x = 1; x <= $('#jml').val(); x++) {
                if (idproduct != null) {
                    if (((idproduct) == $('#idproduct_header' + x).val()) && (z != x)) {
                        swal("kode barang tersebut sudah ada !!!!!");
                        ada = false;
                        break;
                    }
                }
            }
            if (!ada) {
                $("#idproduct_header" + z).val('');
                $("#idproduct_header" + z).html('');
            } else {
                $.ajax({
                    type: "post",
                    data: {
                        'id': idproduct,
                        'id_marker': idmarker,
                        'i_bagian': $('#ibagian').val(),
                        'id_type_makloon': $('#itype').val(),
                        'd_document': $('#dbonk').val()
                    },
                    url: '<?= base_url($folder . '/cform/detailproduct'); ?>',
                    dataType: "json",
                    success: function(data) {
                        // $("#tabledatax tbody").each(function() {
                        //     $("tr.del" + z).remove();
                        //     $("#nquantity"+z).val(0);
                        // });
                        var xx = 0;
                        var netr = "";
                        /*for (let x = 0; x < data['detail'].length; x++) {*/
                        for (let x = data['detail'].length; x > 0; x--) {
                            var newRow1 = $('<tr class="del' + z + '" data-product_wip="' + idproduct + '" data-key="panel_item">');
                            var cols = "";
                            cols += '<td class="text-center">' + x + '<input type="hidden" name="items[' + KEY_ITERATOR + '][idpanel]" value="' + data['detail'][xx]['id'] + '"></td>';
                            cols += '<td><input type="hidden" name="items[' + KEY_ITERATOR + '][idproductwip]" value="' + data['detail'][xx]['id_product_wip'] + '">';
                            cols += '<input type="hidden" class="idmaterial" name="items[' + KEY_ITERATOR + '][idmaterial]" value="' + data['detail'][xx]['id_material'] + '">';
                            cols += '<input class="form-control input-sm" readonly type="text" value="' + data['detail'][xx]['i_panel'] + '"></td>';
                            cols += '<td><input class="form-control input-sm" readonly type="text" value="' + data['detail'][xx]['i_material'] + ' - ' + htmlEntities(data['detail'][xx]['e_material_name']) + '"></td>';
                            // cols += '<td><input class="form-control qty input-sm text-right inputitem" autocomplete="off" type="hidden" name="nqty" id="nqty'+z+'" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>';
                            cols += '<td></td>';
                            cols += '<td><input readonly class="form-control qty input-sm text-right inputqty_' + idproduct + ' material_' + idproduct + '_' + x + '" data-noqty="' + x + '"  autocomplete="off" type="text" id="n_qty_penyusun' + x + '" name="items[' + KEY_ITERATOR + '][n_qty_penyusun]" value="' + data['detail'][xx]['n_qty_penyusun'] + '" onkeyup="angkahungkul(this); kalikan_new();"></td>';
                            cols += '<td><input readonly class="form-control qty input-sm text-right stock_' + idproduct + '_' + x + '" type="text" id="n_stock' + x + '" name="n_stock[]" value="' + data['detail'][xx]['n_saldo_akhir'] + '"></td>';
                            cols += '<td><input readonly class="form-control qty input-sm text-right akhir_' + idproduct + ' inputitem sisa_' + idproduct + '_' + x + '" autocomplete="off" type="text" id="nqtysisa' + x + '" name="items[' + KEY_ITERATOR + '][nqtysisa]" value="0" onkeyup="angkahungkul(this);"></td>';
                            cols += `<td colspan="2">
                                        <input class="form-control input-sm" type="text" name="items[${KEY_ITERATOR}][eremark]" value="" placeholder="Isi keterangan jika ada!" autocomplete="off">
                                        <input type="hidden" name="items[${KEY_ITERATOR}][idmarker]" value="${idmarker}"/>
                                        <input type="hidden" class="panel-iterator" value="${KEY_ITERATOR}" />
                                    </td>
                                </tr>`;
                            newRow1.append(cols);
                            $('#nquantity' + z).focus();
                            /*$("#tabledatax #tr"+z).insertAfter(newRow1);*/
                            $(newRow1).insertAfter("#tabledatax #tr" + z);
                            xx++;
                            KEY_ITERATOR++;
                        }
                    },
                    error: function() {
                        swal('Data kosong : (');
                    }
                });
            }
        }

    }

    /**
     * Hapus Detail Item
     */

    function hapusdetail(x) {
        if (x) {
            $(`#tabledatax tbody tr[data-product_wip="${x}"]`).each(function() {
                $(this).remove();
            });
        } else {
            $(event.target).closest('tr').remove();
        }

        let idProduct = $(event.target).closest('tr').children().find('select[id*="idproduct"]').val();
        let idMarker = $(event.target).closest('tr').children().find('select[id*="idmarker"]').val();
        let uniq = idProduct + idMarker;
        if (ALL_PRODUCT.includes(uniq)) {
            ALL_PRODUCT = ALL_PRODUCT.filter(x => x != uniq);
        }
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
    });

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

    function htmlEntities(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function kalikan() {
        /* var id = $("#nquantity"+id).data('noqty');
        var qtyparent = $("#nquantity"+id).val();
        var limiter = $("#limiter"+id).val();
        var penyusun = $(".del"+id+" .npenyusun").val(); */
        // console.log(penyusun);
        // $("#nqty"+id).val(qtyparent)

        // var jml = $("#jml").val();
        var jml = $('#tabledatax tbody tr[data-key="product_wip"]').length;
        for (i = 0; i < jml; i++) {
            var product = parseFloat($("#idproduct" + i).val());
            var qtywip = parseFloat($("#nquantity" + i).val());
            if (isNaN(qtywip)) {
                qtywip = 0;
            }
            // console.log(product + " / " + qtywip);
            var x = 1;
            var n_stock = [];
            $("#tabledatax tbody tr td .inputqty_" + product).each(function() {
                var npenyusun = $(".material_" + product + "_" + x).val();
                var stock = parseFloat($(".stock_" + product + "_" + x).val());
                n_stock.push(stock);
                var kali = qtywip * npenyusun;
                if (kali > stock) {
                    swal("Maaf :(", "Qty Akhir tidak boleh lebih besar dari Qty Stock :(", "error");
                    $(".akhir_" + product).val(0);
                    $("#nquantity" + i).val(0);
                    return false;
                }
                $(".sisa_" + product + "_" + x).val(kali);
                x++;
            });
            // console.log(n_stock);
            var Numbers = n_stock;
            var l = Numbers.length;
            var min = Infinity;
            var j;
            for (j = 0; l > j; j++) {
                if (Numbers[j] < min) {
                    // console.log(i + ' lowest number' + Numbers[j]);
                    min = Numbers[j];
                }
            }
            if (min <= 0) {
                min = 0;
            }
            if (qtywip > min) {
                $("#nquantity" + i).val(min);
                $(".akhir_" + product).val(min);
            }
            // console.info(max);
        }
    }

    function kalikan_new() {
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
                let nQtyPenyusun = $(this).children().find('input[id*="n_qty_penyusun"]').val();
                console.log(nQtyPenyusun);
                if (isNaN(nQtyPenyusun) || nQtyPenyusun <= 0) {
                    nQtyPenyusun = 0;
                }

                let nStock = $(this).children().find('input[id*="n_stock"]').val();
                if (isNaN(nStock) || nStock <= 0) {
                    nStock = 0;
                }
                console.log(nStock);

                // $(this).children().find('input[id*="nqtysisa"]').val();
                nQtyAkhir = inputQtyValue * nQtyPenyusun;
                console.log(nQtyAkhir);
                if (nQtyAkhir > nStock) {
                    nQtyAkhir = nStock;
                    swal("Maaf :(", "Qty Akhir tidak boleh lebih besar dari Qty Stock :(", "error");
                    $(this).children().find('input[id*="nqtysisa"]').val(nQtyAkhir);
                    return false;
                }
                $(this).children().find('input[id*="nqtysisa"]').val(nQtyAkhir);
            })
        }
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

    function deletePanelItem(idProductWip) {
        console.log(idProductWip);
        $('#tabledatax tr[data-product_wip="' + idProductWip + '"][data-key="panel_item"]').remove();
    }
</script>