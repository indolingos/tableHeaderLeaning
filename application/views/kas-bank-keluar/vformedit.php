<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Area</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?>
                                            selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_pv" name="d_pv" class="form-control input-sm date" required=""
                                readonly value="<?= formatdmY($data->d_pv); ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $data->i_pv; ?>">
                                <input type="text" name="i_pv_id" id="i_pv_id" readonly autocomplete="off"
                                    maxlength="17" class="form-control input-sm" value="<?= $data->i_pv_id; ?>"
                                    aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <select name="i_area" id="i_area" class="form-control select2" onchange="number();">
                                <?php if ($area) {
                                    foreach ($area as $row): ?>
                                        <option value="<?= $row->id; ?>" <?php if ($row->id == $data->i_area) { ?> selected <?php } ?>><?= "[" . $row->i_area . "] - " . $row->e_area; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Jenis</label>
                        <label class="col-md-3">CoA</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="i_pv_type" id="i_pv_type" class="form-control select2">
                                <option data-type="<?= $data->i_pv_type_id; ?>" value="<?= $data->i_pv_type; ?>"><?= "[" . $data->i_pv_type_id . "] - " . $data->e_pv_type_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="i_coa" id="i_coa" class="form-control select2">
                                <option value="<?= $data->i_coa; ?>"><?= $data->i_coa_id . " - " . $data->e_coa_name; ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea name="e_remark" class="form-control input-sm"
                                placeholder="Note ..."><?= $data->e_remark; ?></textarea>
                        </div>
                    </div>
                    <hr class="mt-0">
                    <div class="row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"
                                    onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm"> <i
                                        class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                            <?php } ?>
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i
                                        class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i
                                        class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i
                                        class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Transaksi</h3>
                    </div>
                    <div class="col-sm-1" style="text-align: right;">
                        -
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledatax" class="table color-table success-table table-bordered class"
                                cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 3%;">No</th>
                                        <th style="width: 15%;">CoA</th>
                                        <th style="width: 7%;">Tgl. Bukti</th>
                                        <th style="width: 10%;">Area</th>
                                        <th class="clear" style="width: 10%;">TF/GR</th>
                                        <th class="clear" style="width: 15%;">Referensi</th>
                                        <th class="clear hll" style="width: 15%;">Referensi HLLPD</th>
                                        <th>Keterangan</th>
                                        <th class="text-right" width="12%">Jumlah</th>
                                        <th class="text-center" style="width: 3%;">Act</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    if ($datadetail) {
                                        foreach ($datadetail as $key) {
                                            $i++; ?>
                                            <tr id="tr<?= $i; ?>">
                                                <td class="text-center">
                                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                                </td>
                                                <td>
                                                    <select data-nourut="<?= $i; ?>" id="i_coa_item_<?= $i; ?>"
                                                        class="form-control input-sm" name="i_coa_item_<?= $i; ?>" required>
                                                        <option value="<?= $key->i_coa; ?>"><?= $key->i_coa_id . ' - ' . $key->e_coa_name; ?></option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" readonly class="form-control input-sm date"
                                                        placeholder="dd-mm-yyyy" name="d_bukti_<?= $i; ?>" id="d_bukti_<?= $i; ?>" value="<?= formatdmY($key->d_bukti); ?>"
                                                        required>
                                                </td>
                                                <td>
                                                    <select id="i_area_item_<?= $i; ?>" class="form-control input-sm"
                                                        name="i_area_item_<?= $i; ?>" required>
                                                        <option value="<?= $key->i_area; ?>"><?= $key->i_area_id . ' - ' . $key->e_area; ?></option>
                                                    </select>
                                                </td>
                                                <td class="clear">
                                                    <select id="i_pv_refference_type_<?= $i; ?>" class="form-control input-sm"
                                                        name="i_pv_refference_type_<?= $i; ?>">
                                                        <option value="<?= $key->i_pv_refference_type; ?>"><?= $key->e_pv_refference_type_name; ?></option>
                                                    </select>
                                                </td>
                                                <td class="clear">
                                                    <select data-no="<?= $i; ?>" id="i_pv_refference_<?= $i; ?>"
                                                        class="form-control input-sm" name="i_pv_refference_<?= $i; ?>">
                                                        <option value="<?= $key->i_pv_refference; ?>"><?= $key->i_referensi; ?></option>
                                                    </select>
                                                </td>
                                                <td width="14%" class="hll" <?php /*($key->i_alokasi_hl_ref != '') ? '' : 'hidden' */ ?>>
                                                    <select data-nourut="<?= $i ?>" class="form-control select2 input-zoom select2-size-sm responsive-input-300" name="i_hl_refference_<?= $i ?>" id="i_hl_refference_<?= $i ?>">
                                                        <option value="<?= $key->i_alokasi_hl_ref ?>" selected><?= $key->name ?></option>
                                                    </select>
                                                    <input type="hidden" data-nourut="<?= $i ?>" class="form-control" name="table_name_<?= $i ?>" id="table_name_<?= $i ?>" value="<?= $key->table_name ?>" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control input-sm w400"
                                                        placeholder="Keterangan Transaksi" name="e_remark_item_<?= $i; ?>"
                                                        id="e_remark_item_<?= $i; ?>" required value="<?= $key->e_remark; ?>">
                                                </td>
                                                <td>
                                                    <input type="hidden" value="<?= $key->v_pv; ?>" id="jum<?= $i; ?>" name="jum<?= $i; ?>">
                                                    <input type="text" class="form-control input-sm text-right v_pv"
                                                        placeholder="Nilai Transaksi" name="v_pv_item_<?= $i; ?>" id="v_pv_item_<?= $i; ?>"
                                                        required value="<?= number_format($key->v_pv, 2); ?>" onkeyup="angkahungkul(this);hetang();reformat(this);juma(<?= $i ?>)">
                                                </td>
                                                <td class="text-center"><button type="button" title="Delete"
                                                        class="ibtnDel btn btn-circle btn-danger"><i
                                                            class="ti-close"></i></button></td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right colay" colspan="8">
                                            Sub Total
                                        </th>
                                        <th><input type="text" class="form-control form-control-sm text-right"
                                                name="v_pv" id="v_pv" value="0" readonly></th>
                                    </tr>
                                    <tr>
                                        <th class="text-right colay" colspan="8">
                                            Saldo
                                        </th>
                                        <th><input type="text" class="form-control form-control-sm text-right"
                                                name="v_saldo" id="v_saldo" value="0" readonly></th>
                                    </tr>
                                    <tr>
                                        <th class="text-right colay" colspan="8">
                                            Sisa Saldo
                                        </th>
                                        <th><input type="text" class="form-control form-control-sm text-right"
                                                name="v_sisa_saldo" id="v_sisa_saldo" value="0" readonly></th>
                                    </tr>
                                </tfoot>
                                <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                                <input type="hidden" id="tex" name="tex" value="<?= $data->i_pv_type_id ?>">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
        setTimeout(function() {
            set();
        }, 500);
        hetang();
        $('.select2').select2();
        Calendar('.date', null, 0, <?= date_closing($folder); ?>);
        $('#i_coa').select2({
            placeholder: 'Cari CoA',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/coa_type/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_pv_type: $('#i_pv_type').val(),
                        i_area: $('#i_area').val(),
                        date_document: $('#d_pv').val(),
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

        $('#i_coa').on('select2:selecting', function(e) {
            $('#v_sisa_saldo, #v_saldo, #v_sisa_saldo').val(0);
            const data = e.params.args.data;

            let _data = {
                i_bagian: $('#i_bagian').val(),
                i_coa: data?.userdata?.i_coa,
                d_pv: $('#d_pv').val(),
            }

            // get saldo dari mutasi coa
            $.ajax({
                url: '<?= base_url($folder . '/cform/coa_get_saldo/'); ?>',
                dataType: 'json',
                type: "POST",
                data: _data,
                success: function(response) {
                    const resp = response?.data;

                    let saldo = resp?.n_saldo_akhir;
                    if (isNaN(saldo) || saldo === '' || saldo === undefined) {
                        saldo = 0;
                    }

                    saldo = number_format(saldo, 2);
                    $('#v_saldo').val(number_format(saldo, 2));
                    hetang();
                }
            });

        });

        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#addrow").attr("disabled", true);
            $("#send").attr("disabled", false);
        }); */

        /* $('#i_pv_type').change(function(event) {
            let type = $(this).find(':selected').data('type');
            if (type != 'BK') {
                if (type == 'KK') {
                    $('.hll').attr("hidden", true);
                    $('.colay').attr('colspan', 5);
                } else {
                    $('.hll').attr("hidden", false);
                    $('.colay').attr('colspan', 6);
                }
                $('.clear').attr("hidden", true);
            } else {
                $('.clear').attr("hidden", false);
                $('.colay').attr('colspan', 8);
            }
            number();
            clear_table();
            $('#i_coa').val('');
            $('#i_coa').html('');
        }); */

        $('#i_area').change(function(event) {
            $('#i_pv_type').val('');
            $('#i_pv_type').html('');
            $('#i_coa').val('');
            $('#i_coa').html('');
            $('#v_saldo').val(0);
            clear_table();
        });


        $('#i_pv_type').select2({
            placeholder: 'Cari CoA',
            allowClear: false,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/type/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_area: $('#i_area').val(),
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

        $('#i_pv_type').on('select2:select', function(e) {
            const data = e.params.data; // data hasil pilihan
            const typeId = data.userdata?.i_pv_type_id ?? '';
            $('#tex').val(typeId);

            // Hapus atribut data-type dari semua option (optional)
            $(this).find('option').removeAttr('data-type');

            // Tambahkan atribut ke option yang terpilih
            $(this).find('option[value="' + data.id + '"]').attr('data-type', typeId);

            if (typeId != 'BK') {
                $('.clear').attr("hidden", true);
                $('.colay').attr('colspan', 5);
                $('.hll').attr("hidden", true);
            } else {
                $('.clear').attr("hidden", false);
                $('.colay').attr('colspan', 8);
                $('.hll').attr("hidden", false);
            }
            number();
            clear_table();
            $('#i_coa').val('');
            $('#i_coa').html('');
            $('#v_saldo').val(0);

            // console.log('Atribut data-type ditambahkan ke option:', data.id, '=>', typeId);
        });

        $('.clear').attr("hidden", false);
        $('.colay').attr('colspan', 7);

        $('#i_bagian, #d_pv, #i_area, #i_pv_type, #i_coa').change(function(event) {
            number();
        });

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "', 'all"; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "', 'all"; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        for (let i = 1; i <= $('#jml').val(); i++) {
            if ($(`#i_hl_refference_${i}`) != '') {
                $('.hll').attr("hidden", false);
            } else {
                $('.hll').attr("hidden", true);
            }

            $('#i_coa_item_' + i).select2({
                placeholder: 'Cari CoA',
                dropdownAutoWidth: true,
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/coa/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            i_pv_type: $('#i_pv_type').val(),
                        }
                        return query;
                    },
                    processResults: function(result) {
                        const data = mergeLabelparams(result);
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            }).on('select2:select', function(e) {
                const data = e.params.data;
                const param = data.param; // Ini adalah f_alokasi_hl dari controller
                $(this).data('alokasi_hl', param);
                var index = $(this).data("nourut");
                let $referensi = $('#i_hl_refference_' + index);
                $referensi.html('');
                $referensi.val('');
                $(`#tabledatax > tfoot input[id=v_pv]`).val(0);
                if (param === true || param === 't') {

                    // Tambahkan class glow ke Select2 container
                    $referensi.next('.select2-container').addClass('select2-fire');

                    // Hilangkan glow setelah 5 detik (opsional)
                    setTimeout(() => {
                        $referensi.next('.select2-container').removeClass('select2-fire');
                    }, 10000);
                    $referensi.attr('required', true);
                } else {
                    $referensi.removeAttr('required');
                }
                hetang();
            });
            $('#i_area_item_' + i).select2({
                placeholder: 'Cari Area',
                dropdownAutoWidth: true,
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/area/'); ?>',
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
            });
            $("#i_pv_refference_type_" + i).select2({
                placeholder: 'Pilih Ref',
                dropdownAutoWidth: true,
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/referensi_type/'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                        };
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                    cache: false,
                },
            }).change(function(event) {
                var z = $(this).data("nourut");
                $("#i_pv_refference_" + i).val("");
                $("#i_pv_refference_" + i).html("");
            });
            $("#i_pv_refference_" + i).select2({
                placeholder: 'Pilih Referensi',
                dropdownAutoWidth: true,
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/referensi/'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            i_area: $("#i_area_item_" + $(this).data("no")).val(),
                            i_pv_refference_type: $("#i_pv_refference_type_" + $(this).data("no")).val(),
                        };
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                    cache: false,
                },
            }).change(function() {
                var h = $(this).data("no");
                $.ajax({
                    type: "post",
                    data: {
                        'id': $(this).val(),
                        'i_pv_refference_type': $('#i_pv_refference_type_' + h).val(),
                    },
                    url: '<?= base_url($folder . '/cform/get_detail_referensi/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data['detail'].length > 0) {
                            $("#v_pv_item_" + h).val(formatdecimal(data["detail"][0]["v_jumlah"]));
                            $("#jum" + h).val(formatdecimal(data["detail"][0]["v_jumlah"]));
                        }
                        hetang();
                    },
                    error: function(err) {
                        console.log(err);
                    }
                });
            });

            $("#i_hl_refference_" + i).select2({
                placeholder: 'Dok Reff Pengembalian',
                dropdownAutoWidth: true,
                width: '100%',
                allowClear: true,
                ajax: {
                    url: "<?= base_url($folder . '/cform/get_hll/'); ?>",
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            f_alokasi_hl: $('#i_coa_item_' + i).data("alokasi_hl"),
                        };
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                    cache: false,
                },
            }).on('select2:select', function(e) {
                const data = e.params.data;
                const param = data.param['param'];
                const table_name = data.param['table_name'];
                console.log(param);
                // Ini adalah f_alokasi_hl dari controller
                var index = $(this).data("nourut");
                $('#v_pv_item_' + index).val(formatdecimal(param));
                $("#table_name_" + index).val(table_name);
                hetang();
            });
        }

        /**
         * Tambah Item
         */
        var i = $('#jml').val();
        $("#addrow").on("click", function() {


            if ($('#i_pv_type').val() == '' || $('#i_pv_type').val() == 'null' || $('#i_pv_type').val() == null) {
                swal('Maaf :(', 'Jenis kas / bank harus dipilih terlebih dahulu!', 'info');
                return false;
            }

            if ($('#i_coa').val() == '' || $('#i_coa').val() == 'null' || $('#i_coa').val() == null) {
                swal('Maaf :(', 'CoA header harus dipilih terlebih dahulu!', 'info');
                return false;
            }
            //alert("tes");
            i++;
            $("#jml").val(i);
            var no = parseInt($('#tabledatax > tbody tr').length + 1);
            var newRow = $('<tr id="tr' + i + '">');
            var cols = "";
            let type = $('#i_pv_type').find(':selected').data('type');
            let hidden = '';
            let hidden2 = '';
            if (type != 'BK') {
                hidden = 'hidden';
                hidden2 = 'hidden';
            }
            console.log(type);
            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>
                    <td>
                        <select data-nourut="${i}" id="i_coa_item_${i}" class="form-control input-sm" name="i_coa_item_${i}" required>
                            <option value=""></option>
                        </select>
                    </td>
                    <td>
                        <input type="text" readonly class="form-control input-sm date" placeholder="dd-mm-yyyy" name="d_bukti_${i}" id="d_bukti_${i}" value="" required>
                    </td>
                    <td>
                        <select id="i_area_item_${i}" class="form-control input-sm" name="i_area_item_${i}" required>
                            <option value=""></option>
                        </select>
                    </td>
                    <td class="clear" ${hidden}>
                        <select id="i_pv_refference_type_${i}" class="form-control input-sm" name="i_pv_refference_type_${i}">
                            <option value=""></option>
                        </select>
                    </td>
                    <td class="clear" ${hidden}>
                        <select data-no="${i}" id="i_pv_refference_${i}" class="form-control input-sm" name="i_pv_refference_${i}">
                            <option value=""></option>
                        </select>
                    </td>
                    <td width="14%" class="hll" ${hidden2}>
                        <select data-nourut="${i}" class="form-control select2 input-zoom select2-size-sm responsive-input-300" name="i_hl_refference_${i}" id="i_hl_refference_${i}"><option value=""></option></select>
                        <input type="hidden" data-nourut="${i}" class="form-control" name="table_name_${i}" id="table_name_${i}"  readonly>
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm w400" placeholder="Keterangan Transaksi" name="e_remark_item_${i}" id="e_remark_item_${i}" required value="">
                    </td>
                    <td>
                        <input type="hidden" data-nourut="${i}" class="form-control  select2-size-sm" name="jum${i}" id="jum${i}"  readonly>
                        <input type="text" class="form-control input-sm text-right v_pv" placeholder="Nilai Transaksi" name="v_pv_item_${i}" id="v_pv_item_${i}" required value="" onkeyup="angkahungkul(this);hetang();reformat(this);juma(${i});">
                    </td>
                    <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
            </tr>`;
            newRow.append(cols);
            $("#tabledatax").append(newRow);
            Calendar('.date', null, 0);
            $('#i_coa_item_' + i).select2({
                placeholder: 'Cari CoA',
                dropdownAutoWidth: true,
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/coa/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            i_pv_type: $('#i_pv_type').val(),
                        }
                        return query;
                    },
                    processResults: function(result) {
                        const data = mergeLabelparams(result);
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            }).on('select2:select', function(e) {
                const data = e.params.data;
                const param = data.param; // Ini adalah f_alokasi_hl dari controller
                $(this).data('alokasi_hl', param);
                var index = $(this).data("nourut");
                let $referensi = $('#i_hl_refference_' + index);
                $referensi.html('');
                $referensi.val('');
                $(`#tabledatax > tfoot input[id=v_pv]`).val(0);
                if (param === true || param === 't') {

                    // Tambahkan class glow ke Select2 container
                    $referensi.next('.select2-container').addClass('select2-fire');

                    // Hilangkan glow setelah 5 detik (opsional)
                    setTimeout(() => {
                        $referensi.next('.select2-container').removeClass('select2-fire');
                    }, 10000);
                    $referensi.attr('required', true);
                } else {
                    $referensi.removeAttr('required');
                }
                hetang();
            });
            $('#i_area_item_' + i).select2({
                placeholder: 'Cari Area',
                dropdownAutoWidth: true,
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/area/'); ?>',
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
            });
            $("#i_pv_refference_type_" + i).select2({
                placeholder: 'Pilih Ref',
                dropdownAutoWidth: true,
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/referensi_type/'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                        };
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                    cache: false,
                },
            }).change(function(event) {
                var z = $(this).data("nourut");
                $("#i_pv_refference" + z).val("");
                $("#i_pv_refference" + z).html("");
            });
            $("#i_pv_refference_" + i).select2({
                placeholder: 'Pilih Referensi',
                dropdownAutoWidth: true,
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/referensi/'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            i_area: $("#i_area_item_" + $(this).data("no")).val(),
                            i_pv_refference_type: $("#i_pv_refference_type_" + $(this).data("no")).val(),
                        };
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                    cache: false,
                },
            }).change(function() {
                var h = $(this).data("no");
                $.ajax({
                    type: "post",
                    data: {
                        'id': $(this).val(),
                        'i_pv_refference_type': $('#i_pv_refference_type_' + h).val(),
                    },
                    url: '<?= base_url($folder . '/cform/get_detail_referensi/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data['detail'].length > 0) {
                            $("#v_pv_item_" + h).val(formatdecimal(data["detail"][0]["v_jumlah"]));
                            $("#jum" + h).val(formatdecimal(data["detail"][0]["v_jumlah"]));
                        }
                        hetang();
                    },
                    error: function(err) {
                        console.log(err);
                    }
                });
            });

            $("#i_hl_refference_" + i).select2({
                placeholder: 'Dok Reff Pengembalian',
                dropdownAutoWidth: true,
                width: '100%',
                allowClear: true,
                ajax: {
                    url: "<?= base_url($folder . '/cform/get_hll/'); ?>",
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            f_alokasi_hl: $('#i_coa_item_' + i).data("alokasi_hl"),
                        };
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                    cache: false,
                },
            }).on('select2:select', function(e) {
                const data = e.params.data;
                const param = data.param['param'];
                const table_name = data.param['table_name'];
                console.log(param);
                // Ini adalah f_alokasi_hl dari controller
                var index = $(this).data("nourut");
                $('#v_pv_item_' + index).val(formatdecimal(param));
                $("#jum" + index).val(formatdecimal(param));
                $("#table_name_" + index).val(table_name);
                hetang();
            });
        });

        /**
         * Hapus Detail Item
         */

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();
            $('#jml').val(i);
            del();
        });

        $('#ceklis').click(function(event) {
            if ($('#ceklis').is(':checked')) {
                $("#i_pv_id").attr("readonly", false);
            } else {
                $("#i_pv_id").attr("readonly", true);
                $("#ada").attr("hidden", true);
                number();
            }
        });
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
        if ($('#id').val() == '') {
            $.ajax({
                type: "post",
                data: {
                    'd_pv': $('#d_pv').val(),
                    'i_bagian': $('#i_bagian').val(),
                    'i_area': $('#i_area').val(),
                    'i_pv_type': $('#i_pv_type').val(),
                    'i_coa': $('#i_coa').val(),
                    'id': $('#id').val(),
                },
                url: '<?= base_url($folder . '/cform/number'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#i_pv_id').val(data);
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }
    }

    function hetang() {
        let v_pv = 0;
        $("#tabledatax tbody tr td .v_pv").each(function() {
            let v = parseFloat(formatulang($(this).val()));
            if (isNaN(v)) {
                v = 0;
            }
            v_pv += v;
        });
        // $('#v_pv').val(formatdecimal(v_pv));
        $('#v_pv').val(number_format(v_pv, 2));

        let vSisaSaldo = formatdecimal(
            number_format(
                parseFloat(formatulang($('#v_saldo').val())) - v_pv, 2)
        );
        $('#v_sisa_saldo').val(vSisaSaldo);
    }

    function konfirm() {
        ada = false;
        var jml = $('#jml').val();
        if (jml == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        }

        for (let i = 1; i <= jml; i++) {
            if ($("#tr" + i).length > 0) {

                let refType = $("#i_pv_refference_type_" + i).val();
                let ref = $("#i_pv_refference_" + i).val();

                // VALIDASI REFERENSI
                if (refType && !ref) {
                    swal("Maaf :(", "Referensi pada baris " + i + " wajib diisi!", "error");
                    $("#i_pv_refference_" + i).focus();
                    return false;
                }

                // VALIDASI JUMLAH
                let jumlahInput = $("#v_pv_item_" + i);
                // console.log(refType, ref, jumlahInput);

                if (jumlahInput.length > 0) {
                    let jumlahStr = jumlahInput.val() || "0";
                    let jumlah = parseFloat(jumlahStr.replace(/,/g, '')) || 0;

                    if (jumlah <= 0) {
                        swal("Maaf :(", "Nilai jumlah pada baris " + i + " tidak boleh 0!", "error");
                        jumlahInput.focus();
                        return false;
                    }
                }
            }
        }

        return true;

    }

    function clear_table() {
        $("#tabledatax > tbody").remove();
        $("#jml").val(0);
        let input_tfoot = $(`#tabledatax > tfoot input`);
        input_tfoot.each((i, el) => {
            $(el).val(0);
        });
    }

    function juma(i) {
        var data = $('#tex').val();
        if (data == 'BK') {
            if (parseFloat(formatulang($('#v_pv_item_' + i).val())) > parseFloat(formatulang($('#jum' + i).val())) && ($(`#i_hl_refference_${i}`).val() != '' || $(`#i_pv_refference_${i}`).val() != '')) {
                swal('Maaf:(', "jumlah = '" + formatdecimal($('#v_pv_item_' + i).val()) + "' melebihi referensi = '" + $('#jum' + i).val() + "'.", 'error');
                $('#v_pv_item_' + i).val(formatdecimal($('#jum' + i).val()));
                hetang();
            }
        }
    }

    function set() {
        let type = $('#i_pv_type').find(':selected').data('type');
        console.log(type);
        if (type != 'BK') {
            $('.hll').attr("hidden", true);
            $('.colay').attr('colspan', 5);
            /* if (type == 'KK') {
            } else {
                $('.hll').attr("hidden", false);
                $('.colay').attr('colspan', 6);
            } */
            $('.clear').attr("hidden", true);
        } else {
            $('.clear').attr("hidden", false);
            $('.colay').attr('colspan', 8);
        }
    }

    $(document).ready(function() {

        let _data = {
            i_bagian: $('#i_bagian').val(),
            i_coa: '<?= $data->i_coa_id ?>',
            d_pv: $('#d_pv').val()
        };

        // console.log(_data);

        $.ajax({
            url: '<?= base_url($folder . '/cform/coa_get_saldo/'); ?>',
            dataType: 'json',
            type: "POST",
            data: _data,
            success: function(response) {
                const resp = response?.data;

                let saldo = resp?.n_saldo_akhir;
                if (isNaN(saldo) || saldo === '' || saldo === undefined) {
                    saldo = 0;
                }

                saldo = number_format(saldo, 2);
                $('#v_saldo').val(formatdecimal(saldo));
                hetang();
            }
        });
    })
</script>
