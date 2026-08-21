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
                            <input type="text" name="ibonk" id="ibonk" readonly="" autocomplete="off" maxlength="17" class="form-control input-sm" value="<?= $data->i_keluar_pengadaan; ?>" aria-label="Text input with dropdown button">
                            <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                            <input type="hidden" name="ibonkold" id="ibonkold" value="<?= $data->i_keluar_pengadaan; ?>">
                            <?php /*
                            <div class="input-group">
                                <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                <span class="input-group-addon">
                                </span>
                            </div>
                            <span class="notekode">Format : (<?= "SJ-" . date('ym') . "-123456"; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            */ ?>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dbonk" name="dbonk" class="form-control input-sm date" onchange="number();" required="" readonly value="<?= $data->d_keluar_pengadaan; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" onchange="number();">
                                <!-- <?php if ($tujuan) {
                                            $group = "";
                                            foreach ($tujuan as $row) : ?>
                                    <?php if ($group != $row->name) { ?>
                                        </optgroup>
                                        <optgroup label="<?= strtoupper(str_replace(".", "", $row->name)); ?>">
                                    <?php }
                                                $group = $row->name;
                                    ?>
                                        <option value="<?= "$row->id_company|$row->i_bagian"; ?>" <?php if ($row->id_company . '|' . $row->i_bagian == $data->id_company_bagian . '|' . $data->i_tujuan) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                        } ?> -->
                                <option value="<?= "$data->id_company_bagian|$data->i_tujuan"; ?>">
                                    <?= $data->bagian_tujuan; ?>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Jenis Barang Keluar</label>
                        <!-- <label class="col-md-2">Plus Packing</label> -->
                        <label class="col-md-4">Keterangan</label>
                        <label class="col-md-4">Keterangan (RFID)</label>

                        <div class="col-sm-4">
                            <select name="ijenis" id="ijenis" class="form-control select2">
                                <?php if ($jenisbarang) {
                                    foreach ($jenisbarang as $row) : ?>
                                        <option value="<?= $row->id; ?>" <?php if ($row->id == $data->id_jenis_barang_keluar) { ?> selected <?php } ?>>
                                            <?= $row->e_jenis_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>

                        <!-- <div class="col-sm-2"> -->
                        <input type="hidden" id="f_plus_packing" name="f_plus_packing" aria-label="Checkbox for following text input" value="<?= $data->f_plus_packing ?>" <?= $data->f_plus_packing == 't' ? 'checked' : '' ?>>
                        <span style="display: none;" id="text-packing" class="ml-2"> <?= $data->f_plus_packing == 't' ? 'Ya' : 'Tidak' ?></span>
                        <!-- </div> -->

                        <div class="col-sm-4">
                            <textarea id="eremarkh" name="eremarkh" placeholder="Isi Keterangan Jika Ada!!!" class="form-control"><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-4">
                            <textarea id="e_remark_scan" name="e_remark_scan" placeholder="Informasi RFID" class="form-control" readonly><?= @$data->e_remark_scan; ?></textarea>
                        </div>
                    </div>

                    <?php /** testing rfid support  */ ?>
                    <?php if ($is_rfid) { ?>

                        <div class="row">
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            </div>

                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                </div>
                                <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                                </div>
                            <?php } ?>
                            <?php if ($data->i_status == '1' || $data->i_status == '17') { ?>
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

                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                </div>
                                <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                                </div>
                            <?php } ?>
                            <?php if ($data->i_status == '1' || $data->i_status == '17') { ?>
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

        <?php $i = 0;
        if ($datadetail) { ?>
            <div class="white-box" id="detail">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-11">
                            <h3 class="box-title m-b-0">Detail Barang</h3>
                        </div>
                        <div class="col-sm-1" style="text-align: right;">
                            <?= $doc; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="table-responsive">
                                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 3%;">No</th>
                                            <th colspan="3" style="width: 55%;">Barang</th>
                                            <th class="text-center" style="width: 20%;">Tipe Jasa</th>
                                            <th class="text-right" style="width: 10%;"><span class="mr-3">Qty</span></th>
                                            <th class="text-center" style="width: 10%;">Periode</th>
                                            <th>Keterangan</th>
                                            <th class="text-center" style="width: 3%;">Act</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $z = 0;
                                        $group = "";
                                        foreach ($datadetail as $key) {
                                            $i++;
                                        ?>
                                            <?php if ($group != $key->id_product_wip) {
                                                $z++;
                                            ?>
                                                <tr id="tr<?= $z; ?>">
                                                    <td class="text-center">
                                                        <spanx id="snum<?= $z; ?>"><?= $z; ?></spanx>
                                                    </td>
                                                    <td colspan="3">
                                                        <select data-nourut="<?= $z; ?>" id="idproduct<?= $z; ?>" class="form-control input-sm" name="idproduct<?= $z; ?>">
                                                            <option value="<?= $key->id_product_wip . ' - ' . $key->id; ?>"><?= $key->i_product_wip . ' - ' . $key->e_product_wipname . ' - ' . $key->e_color_name; ?></option>
                                                        </select>
                                                        <input type="hidden" id="stok<?= $z; ?>" name="stok<?= $z; ?>" value="<?= $key->saldo_akhir; ?>">
                                                    </td>
                                                    <td>
                                                        <select id="i_kode_jasa<?= $z ?>" class="form-control input-sm select2" name="i_kode_jasa<?= $z ?>">
                                                            <option value="<?= $key->i_kode_jasa ?>" selected><?= @$key->e_nama_jasa ?></option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input class="form-control qty input-sm text-right" autocomplete="off" type="text" name="nquantity<?= $z; ?>" id="nquantity<?= $z; ?>" onkeyup="angkahungkul(this); validasi(<?= $z ?>); berhitung(<?= $z ?>);" onchange="angkahungkul(this); validasi(<?= $z ?>); berhitung(<?= $z ?>);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_quantity_wip; ?>">
                                                    </td>
                                                    <td><input data-urut="<?= $z; ?>" class="form-control text-center periode input-sm" readonly type="text" id="periode<?= $z; ?>" name="periode<?= $z; ?>" value="<?= $key->i_periode; ?>" placeholder="Pilih Periode"></td>
                                                    <td><input class="form-control input-sm" type="text" name="eremark<?= $z; ?>" value="<?= $key->e_remark; ?>" placeholder="Isi keterangan jika ada!"></td>
                                                    <td class="text-center">
                                                        <button type="button" title="Delete" data-urut="<?= $z ?>" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                                    </td>
                                                </tr>
                                                <tr class="th<?= $z; ?> bold">
                                                    <td class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                                    <td>Kode Material</td>
                                                    <td>Nama Material</td>
                                                    <td>Satuan</td>
                                                    <td class="text-right">Kebutuhan<br>Per PCs</td>
                                                    <td class="text-right">Stock Acc<br>Jahit</td>
                                                    <td class="text-right">Kebutuhan<br>Material</td>
                                                    <td class="text-center"><i class="fa fa-list-ul fa-lg" aria-hidden="true"></i></td>
                                                </tr>
                                            <?php $i = 1;
                                            }
                                            ?>
                                            <?php $group = $key->id_product_wip; ?>
                                            <tr class="td<?= $z; ?>">
                                                <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                                <td><?= $key->i_material; ?></td>
                                                <td><?= $key->e_material_name; ?></td>
                                                <td><?= $key->e_satuan_name; ?></td>
                                                <td class="text-right">
                                                    <span id="n_kebutuhan_perpcs<?= $z; ?>_<?= $i ?>">
                                                        <?= number_format($key->n_kebutuhan, 5, ".", "") ?>
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <span id="n_stock_material<?= $z ?>_<?= $i ?>">
                                                        <?= number_format($key->n_saldo_akhir, 4, ".", "") ?>
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <span class="reset_<?= $z; ?>" id="n_kebutuhan_material<?= $z; ?>_<?= $i ?>">
                                                        <?= number_format($key->n_kebutuhan_material, 4, ".", "") ?>
                                                    </span>
                                                </td>
                                                <td class="text-center"><i class="fa <?= ($key->n_saldo_akhir > 0) ? 'fa-thumbs-o-up fa-lg text-success' : 'fa-thumbs-o-down fa-lg text-danger'; ?>" aria-hidden="true"></i></td>
                                            </tr>
                                            <!-- <tr class="del<?= $z; ?>">
                                <td class="text-center"><?= $i; ?></td>
                                <td>
                                    <input type="hidden" name="idproductwip[]" value="<?= $key->id_product_wip; ?>">
                                    <input type="hidden" class="idmaterial" name="idmaterial[]" value="<?= $key->id_material; ?>">
                                    <input class="form-control input-sm" readonly type="text" value="<?= $key->i_material; ?>">
                                </td>
                                <td>
                                    <input class="form-control input-sm" readonly type="text" value="<?= $key->e_material_name; ?>">
                                </td>
                                <td><input type="text" class="form-control qty text-right input-sm inputitem" autocomplete="off" name="nquantity[]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_quantity_material; ?>" onkeyup="angkahungkul(this);"></td>
                                <td colspan="2"><input type="text" class="form-control input-sm" name="eremark[]" value="<?= $key->e_remark; ?>" placeholder="Isi keterangan jika ada!"/></td>
                            </tr> -->
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="jml" id="jml" value="<?= $z; ?>">
        <?php } ?>
    </div>
</div>
</form>
<script>
    let stockMaterial = new StockMaterial();

    function mergeLabel(array) {
        let indexes = [];
        return Object.values(array.reduce((obj, {
            id: id,
            name: text,
            text: item
        }) => {
            if (indexes.includes(id) == false) {
                (obj[text] ??= {
                    text,
                    children: []
                }).children.push({
                    id,
                    text: item
                });
            }
            indexes.push(id);
            return obj;
        }, {}));
    }

    $(document).ready(function() {
        $('#f_plus_packing').on('change', function() {
            if (this.checked) {
                this.value = "t";
                $('#text-packing').text('Ya');
            } else {
                this.value = "f";
                $('#text-packing').text('Tidak');
            }

            for (let i = 1; i <= $('#jml').val(); i++) {
                let productId = $('#idproduct' + i).val();
                if (productId) {
                    updateProductDetails(i, productId);
                }
            }
        });

        $('.select2').select2();
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        $(".periode").datepicker({
            format: "yyyy-mm",
            startView: "months",
            minViewMode: "months",
            autoclose: true
        }).change(function(event) {
            var z = $(this).data('urut');
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if ($(this).val() != null) {
                    if (($('#idproduct' + z).val() == $('#idproduct' + x).val()) && ($('#periode' + z).val() == $('#periode' + x).val()) && (z != x)) {
                        swal("kode barang tersebut sudah ada !!!!!");
                        ada = false;
                        break;
                    }
                }
            }
            if (!ada) {
                $('#idproduct' + z).val('');
                $('#idproduct' + z).html('');
                $(this).val('');
                $(this).html('');
            };
            validasi(z);
        });

        for (var i = 1; i <= $('#jml').val(); i++) {
            $('#idproduct' + i).select2({
                placeholder: 'Cari Kode / Nama WIP',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/product/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            ibagian: $('#ibagian').val(),
                            itujuan: $('#itujuan').val()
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
            }).change(function(event) {
                /**
                 * Cek Barang Sudah Ada
                 * Get Detail Barang
                 */
                var z = $(this).data('nourut');
                var ada = true;
                for (var y = 1; y <= $('#jml').val(); y++) {
                    if ($(this).val() != null) {
                        if ((($(this).val()) == $('#idproduct' + y).val()) && (z != y)) {
                            swal("kode barang tersebut sudah ada !!!!!");
                            ada = false;
                            break;
                        }
                    }
                }
                if (!ada) {
                    $(this).val('');
                    $(this).html('');
                    $("#tabledatax tbody").each(function() {
                        $("tr.del" + z).remove();
                    });
                }
                // else{
                //     $.ajax({
                //         type: "post",
                //         data: {
                //             'id'       : $(this).val(),
                //         },
                //         url: '<?= base_url($folder . '/cform/detailproduct'); ?>',
                //         dataType: "json",
                //         success: function (data) {
                //             $("#tabledatax tbody").each(function() {
                //                 $("tr.del"+z).remove();
                //             });
                //             var xx = 0;
                //             var netr = "";
                //             var cols1   = "";
                //             for (let x = data['detail'].length; x > 0 ; x--) {
                //                 var newRow1 = $('<tr class="del'+z+'">');
                //                 cols1 += '<td class="text-center">'+x+'</td>';
                //                 cols1 += '<td><input type="hidden" name="idproductwip[]" value="'+data['detail'][xx]['id_product_wip']+'">';
                //                 cols1 += '<input type="hidden" class="idmaterial" name="idmaterial[]" value="'+data['detail'][xx]['id_material']+'">';
                //                 cols1 += '<input class="form-control input-sm" readonly type="text" value="'+data['detail'][xx]['i_material']+'"></td>';
                //                 cols1 += '<td><input class="form-control input-sm" readonly type="text" value="'+data['detail'][xx]['e_material_name']+'"></td>';
                //                 cols1 += '<td><input class="form-control qty input-sm text-right" autocomplete="off" type="text" name="nquantity[]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>';
                //                 cols1 += '<td colspan="2"><input class="form-control input-sm" type="text" name="eremark[]" value="" placeholder="Isi keterangan jika ada!"></td></tr>';
                //                 newRow1.append(cols1);
                //                 $('#nquantity'+z).focus();
                //                 /*$("#tabledatax #tr"+z).insertAfter(newRow1);*/
                //                 $(newRow1).insertAfter("#tabledatax #tr"+z);
                //                 xx ++;
                //             }
                //         },
                //         error: function () {
                //             swal('Data kosong : (');
                //         }
                //     });
                // }
            });

            $('#i_kode_jasa' + i).select2({
                placeholder: 'Cari Kode Jasa',
                allowClear: true,
                width: "100%",
                type: "POST",
                minimumResultsForSearch: 15,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_kode_jasa/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            itujuan: $('#itujuan').val(),
                            id_product: $(this).closest('tr').children().find('select[id*="idproduct"]').val()
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                }
            });
            $('#i_kode_jasa' + i).on('select2:open', function(e) {
                const id_product = $(this).closest('tr').children().find('select[id*="idproduct"]').val();
                console.log(id_product);
                if (id_product == null) {
                    swal("Pilih produk terlebih dulu!");
                    return false;
                }
            });

        }
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#itujuan').select2({
        allowClear: false,
        width: "100%",
        ajax: {
            url: '<?= base_url($folder . '/cform/tujuan_by_bagian'); ?>',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                var query = {
                    q: params.term,
                    ibagian: $('#ibagian').val()
                }
                return query;
            },
            processResults: function(result) {
                const data = mergeLabel(result);
                return {
                    results: data
                };
            },
            cache: false
        }
    });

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
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });


    /**
     * Tambah Item
     */

    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        //alert("tes");
        i++;
        $("#jml").val(i);
        var no = $('#tabledatax tr').length;
        var newRow = $('<tr id="tr' + i + '">');
        var cols = "";
        cols += '<td class="text-center"><spanx id="snum' + i + '">' + i + '</spanx></td>';
        cols += `<td colspan="3"><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" onchange="getstok(${i});"></select><input type="hidden" id="stok${i}" name="stok${i}"></td>`;
        cols += `<td ><input class="form-control qty input-sm text-right" autocomplete="off" type="text" name="nquantity${i}" id="nquantity${i}" onkeyup="angkahungkul(this); validasi(${i}); berhitung(${i});" onchange="angkahungkul(this); validasi(${i}); berhitung(${i});" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' data-qty="${i}"></td>`;
        cols += `<td ><input data-urut="${i}" class="form-control text-center periode input-sm" readonly type="text" id="periode${i}" name="periode${i}" value="" placeholder="Pilih Periode"></td>`;
        cols += `<td ><input class="form-control input-sm" type="text" name="eremark${i}" value="" placeholder="Isi keterangan jika ada!"></td>`;
        cols += `<td class="text-center"><button type="button" title="Delete" data-urut="${i}" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        cols += `</tr>`;
        newRow.prepend(cols);
        $("#tabledatax").prepend(newRow);
        del();
        $(".periode").datepicker({
            format: "yyyy-mm",
            startView: "months",
            minViewMode: "months",
            autoclose: true
        }).change(function(event) {
            var z = $(this).data('urut');
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if ($(this).val() != null) {
                    if (($('#idproduct' + z).val() == $('#idproduct' + x).val()) && ($('#periode' + z).val() == $('#periode' + x).val()) && (z != x)) {
                        swal("kode barang tersebut sudah ada !!!!!");
                        ada = false;
                        break;
                    }
                }
            }
            if (!ada) {
                $('#idproduct' + z).val('');
                $('#idproduct' + z).html('');
                $(this).val('');
                $(this).html('');
            };
            validasi(z);
        });
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama WIP',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/product/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#ibagian').val(),
                        itujuan: $('#itujuan').val()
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
        }).change(function(event) {
            /**
             * Cek Barang Sudah Ada
             * Get Harga Barang
             */
            var z = $(this).data('nourut');
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if ($(this).val() != null) {
                    if ((($(this).val()) == $('#idproduct' + x).val()) && (z != x)) {
                        swal("kode barang tersebut sudah ada !!!!!");
                        ada = false;
                        break;
                    }
                }
            }
            if (!ada) {
                $(this).val('');
                $(this).html('');
                // getstok(z);
            } else {
                updateProductDetails(i, $(this).val());
            }
            validasi(z);
        });

        $("#nquantity" + i).keyup(function() {
            var id = $(this).data('qty');
            validasi(id);
        });
    });

    /**
     * Hapus Detail Item
     */

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        let i = $(this).data('urut');
        hapus_tr(i)
        // var close = i - 1;
        // $('#jml').val(close);
        del();
    });

    function updateProductDetails(index, productId) {
        console.log(index, productId);
        $.ajax({
            type: "post",
            data: {
                'id': productId,
                'ibagian': $('#ibagian').val(),
                'f_plus_packing': $('#f_plus_packing').val(),
            },
            url: '<?= base_url($folder . '/cform/detailproduct'); ?>',
            dataType: "json",
            success: function(data) {
                if (data['detail'].length > 0) {
                    hapus_tr(index);
                    $(`
                    <tr class="th${index} bold">
                        <td class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                        <td>Kode Material</td>
                        <td>Nama Material</td>
                        <td>Satuan</td>
                        <td class="text-right">Kebutuhan<br>Per PCs</td>
                        <td class="text-right">Stock Acc<br>Jahit</td>
                        <td class="text-right">Kebutuhan<br>Material</td>
                        <td class="text-center"><i class="fa fa-list-ul fa-lg" aria-hidden="true"></i></td>
                    </tr>
                    `).insertAfter("#tabledatax #tr" + index + ":last");
                    for (let j = 0; j < data['detail'].length; j++) {
                        var newRow = $(`<tr class="td${index}">`);
                        var cols = "";

                        var nStokMaterial = parseFloat(data['detail'][j]['n_stock']).toFixed(4);
                        <?php /** kebutuhan material di fungsi berhitung */ ?>

                        cols += `
                            <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                            <td>${data['detail'][j]['i_material']}</td>
                            <td>${data['detail'][j]['e_material_name']}</td>
                            <td>${data['detail'][j]['e_satuan_name']}</td>
                            <td class="text-right"><span id="n_kebutuhan_perpcs${index}_${j}">${data['detail'][j]['n_kebutuhan']}</span></td>
                            <td class="text-right"><span id="n_stock_material${index}_${j}">${nStokMaterial}</span></td>
                            <td class="text-right"><span class="reset_${index}" id="n_kebutuhan_material${index}_${j}">0</span></td>
                            <td class="text-center"><i class="fa ${(data['detail'][j]['n_stock']) > 0 ? 'fa-thumbs-o-up fa-lg text-success' : 'fa-thumbs-o-down fa-lg text-danger'}" aria-hidden="true"></i></td>
                        `;
                        newRow.append(cols);
                        $(newRow).insertAfter("#tabledatax .th" + index);
                        // $("#tabledatax").append(newRow);         
                    }
                } else {
                    hapus_tr(i);
                }
            },
            error: function() {
                swal('Data kosong : (');
            }
        });
    }

    function berhitung(i) {
        console.log(i);
        var n_quantity_product = parseFloat($('#nquantity' + i).val());
        if (isNaN(n_quantity_product)) {
            n_quantity_product = 0;
        }
        var ada = 0;
        // console.log($(`#tabledatax .td${i}`).length);
        for (let j = 1; j <= $(`#tabledatax .td${i}`).length; j++) {
            var n_kebutuhan_perpcs = parseFloat($('#n_kebutuhan_perpcs' + i + '_' + j).text());
            var n_stock_material = parseFloat($('#n_stock_material' + i + '_' + j).text());

            let nilaiMaterial = n_quantity_product * n_kebutuhan_perpcs;
            nilaiMaterial = parseFloat(nilaiMaterial).toFixed(4);

            $('#n_kebutuhan_material' + i + '_' + j).text(nilaiMaterial);

            var n_kebutuhan_material = parseFloat($('#n_kebutuhan_material' + i + '_' + j).text());
            if (n_kebutuhan_material > n_stock_material) {
                ada = 1;
                break;
            }
        }

        if (ada > 0) {
            swal("Maaf :(", "Jumlah kebutuhan material tidak boleh melebihi stok, mohon untuk dicek kembali :)", "error");
            $('.reset_' + i).text(0);
            $(`#nquantity${i}`).val(0);
            return ada;
        }
    }

    function hapus_tr(i) {
        $(`.th${i}`).closest("tr").remove();
        $(`.td${i}`).closest("tr").remove();
    }

    function del() {
        obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    //new script
    function number() {
        return false;
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#dbonk').val(),
                'ibagian': $('#ibagian').val(),
                'itujuan': $('#itujuan').val(),
                'id': $('#id').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#ibonk').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });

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

    function getstok(id) {

        var idproduct = $('#idproduct' + id).val();
        var ibagian = $('#ibagian').val();
        $.ajax({
            type: "post",
            data: {
                'idproduct': idproduct,
                'ibagian': ibagian,
            },
            url: '<?= base_url($folder . '/cform/getstok'); ?>',
            dataType: "json",
            success: function(data) {
                $('#stok' + id).val(data.saldo_akhir);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function validasi(id) {
        var jml = document.getElementById("jml").value;
        if (id === undefined) {
            for (i = 1; i <= jml; i++) {
                var nquantity = document.getElementById("nquantity" + i).value;
                var stok = document.getElementById("stok" + i).value;

                var material = $('#idproduct' + i).val();
                var qty = parseFloat($('#nquantity' + i).val());
                for (let j = 1; j <= $('#jml').val(); j++) {
                    if (material == $('#idproduct' + j).val() && i != j) {
                        qty += parseFloat($('#nquantity' + j).val());
                    }
                }
                if (parseFloat(qty) > parseFloat(stok)) {
                    swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                    document.getElementById("nquantity" + i).value = 0;
                    return true;
                    break;
                }
                // if (parseFloat(nquantity) == 0 && parseFloat(nquantity) == '') {
                //     swal('Quantity Kirim Tidak Boleh 0 atau Kosong');
                //     document.getElementById("nquantity" + i).value = stok;
                //     berhitung(i);
                //     return true;
                //     break;
                // }
            }
            return false;
        } else {
            var material = $('#idproduct' + id).val();
            var nquantity = parseFloat(document.getElementById("nquantity" + id).value);
            var stok = parseFloat(document.getElementById("stok" + id).value);
            var qty = parseFloat($('#nquantity' + id).val());
            for (let i = 1; i <= $('#jml').val(); i++) {
                if (material == $('#idproduct' + i).val() && id != i) {
                    qty += parseFloat($('#nquantity' + i).val());
                }
            }
            // console.log(qty);
            if (parseFloat(qty) > parseFloat(stok)) {
                swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                document.getElementById("nquantity" + id).value = 0;
            }
            // if (parseFloat(qty) == 0 && parseFloat(qty) == '') {
            //     swal('Quantity Kirim Tidak Boleh 0 atau Kosong');
            //     document.getElementById("nquantity" + id).value = 0;
            // }
        }
    }

    function validasi_old(id) {
        var jml = document.getElementById("jml").value;
        if (id === undefined) {
            for (i = 1; i <= jml; i++) {
                var nquantity = document.getElementById("nquantity" + i).value;
                var stok = document.getElementById("stok" + i).value;
                if (parseFloat(nquantity) > parseFloat(stok)) {
                    swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                    document.getElementById("nquantity" + i).value = stok;
                    return true;
                    break;
                }
                if (parseFloat(nquantity) == 0 && parseFloat(nquantity) == '') {
                    swal('Quantity Kirim Tidak Boleh 0 atau Kosong');
                    document.getElementById("nquantity" + i).value = stok;
                    return true;
                    break;
                }
            }
            return false;
        } else {
            var nquantity = document.getElementById("nquantity" + id).value;
            var stok = document.getElementById("stok" + id).value;
            if (parseFloat(nquantity) > parseFloat(stok)) {
                swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                document.getElementById("nquantity" + id).value = stok;

            }
            if (parseFloat(nquantity) == 0 && parseFloat(nquantity) == '') {
                swal('Quantity Kirim Tidak Boleh 0 atau Kosong');
                document.getElementById("nquantity" + id).value = stok;

            }
        }
    }

    function konfirm() {
        let listNeed = [];
        let listStock = [];
        stockMaterial._listNeed = [];
        stockMaterial._listStock = [];

        // validasi stok komposisi material
        allQuantity = $('span[id*="n_kebutuhan_material"]');
        allQuantity.each(function() {
            idMaterial = $(this).closest('tr').find('td:nth-child(2)').text();
            let need = {
                idMaterial: idMaterial,
                quantity: parseFloat($(this).text())
            };
            listNeed.push(need);


            let qtyStock = $(this).closest('tr').find('span[id*="n_stock_material"]').text() ?? 0;
            let stock = {
                idMaterial: idMaterial,
                quantity: qtyStock
            }
            listStock.push(stock);
        });
        stockMaterial.addStock(listStock);
        stockMaterial.addMaterial(listNeed);

        if (!stockMaterial.validate()) {
            let errorIdMaterial = stockMaterial.errorIdMaterial;
            // console.log(errorIdMaterial);
            // style input danger
            let allInput = $('td:contains("' + errorIdMaterial + '")').closest('tr');
            // console.log(allInput.length);
            allInput.each(function() {
                $(this).closest('tr').css({
                    'background': '#FB9678'
                })
            })

            swal('Maaf', 'Total quantity material melebihi stok!', 'warning');
            return false;
        }

        var jml = $('#jml').val();
        var count = 0;
        for (let i = 1; i <= jml; i++) {
            berhitung(i);
            if (berhitung(i) > 0) {
                count = 1;
            };
        }
        ada = false;
        var valid = validasi();
        if (jml == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        } else {
            if (count == 0) {
                $("#tabledatax tbody tr").each(function() {
                    $(this).find("td select[id*='idproduct']").each(function() {
                        if ($(this).val() == '' || $(this).val() == null) {
                            swal('Kode barang tidak boleh kosong!');
                            ada = true;
                        }
                    });
                    $(this).find("td .qty").each(function() {
                        if ($(this).val() == '' || $(this).val() == null || $(this).val() == '0') {
                            swal('Quantity Tidak Boleh Kosong Atau 0!');
                            ada = true;
                        }
                    });
                    $(this).find("td .periode").each(function() {
                        if ($(this).val() == '' || $(this).val() == null) {
                            // console.log('Kecini');
                            swal('Periode tidak boleh kosong!');
                            ada = true;
                        }
                    });
                });

                if (!ada && valid == false) {
                    return true;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        }

    }
</script>