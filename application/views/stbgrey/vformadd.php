<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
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
                            <select name="i_bagian" id="i_bagian" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <?php $selected = ($row->i_bagian == 'KNT01') ? 'selected' : ''; ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= $selected ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" class="form-control input-sm" value="">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?php echo date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_bagian_tujuan" id="id_bagian_tujuan" class="form-control select2" required>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-6">
                            <textarea placeholder="Isi Keterangan Jika Ada!!!" id="e_remark" name="e_remark" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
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
                        <th class="text-center" style="width: 32%;">Kode Kain</th>
                        <th class="text-center" style="width: 8%;">Satuan</th>
                        <th class="text-center" style="width: 8%;">Stok</th>
                        <th class="text-center" style="width: 8%;">Kirim</th>
                        <th class="text-center" style="width: 8%;">Kirim (Roll)</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                        <th class="text-center" style="width: 5%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            minimumResultsForSearch: 15
        });
        showCalendar('.date', 1830, 0, <?= date_closing($folder) ?>);
        number();

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#i_bagian').on('select2:select', function() {
        $('#id_bagian_tujuan').val('').trigger('change');
        number();
    })

    $('#id_bagian_tujuan').select2({
        allowClear: false,
        placeholder: 'Pilih Bagian',
        width: "100%",
        ajax: {
            url: '<?= base_url($folder . '/cform/list_pengirim'); ?>',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                var query = {
                    q: params.term,
                    i_bagian: $('#i_bagian').val()
                }
                return query;
            },
            processResults: function(result) {
                return {
                    results: result
                };
            },
            cache: false
        }
    });
    $('#id_bagian_tujuan').on('select2:selecting', function() {
        clearItems();

        $('#id_document_ref').val('').trigger('change');
    })

    $('#id_document_ref').select2({
        allowClear: false,
        placeholder: 'Pilih Referensi',
        width: "100%",
        ajax: {
            url: '<?= base_url($folder . '/cform/list_document_ref'); ?>',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                var query = {
                    q: params.term,
                    i_bagian: $('#i_bagian').val(),
                    id_bagian_tujuan: $('#id_bagian_tujuan').val()
                }
                return query;
            },
            processResults: function(result) {
                return {
                    results: result
                };
            },
            cache: false
        }
    });
    $('#id_document_ref').on('select2:open', function() {
        const idBagianPengirim = $('#id_bagian_tujuan').val();
        if (idBagianPengirim == '' || idBagianPengirim == null) {
            alert('Pilih Pengirim terlebih dahulu..');
            $('#id_document_ref').select2('close');
        }
    });


    function dateDMY(dateYmd) {
        let parts = dateYmd.split("-");
        return `${parts[2]}-${parts[1]}-${parts[0]}`;
    }

    function clearItems() {
        $('#tabledatax tbody').empty();
    }

    $('#d_document').change(function(event) {
        number();
    });

    $("#i_document").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'i_bagian': $('#i_bagian').val(),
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
                'tgl': $('#d_document').val(),
                'i_bagian': $('#i_bagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_document').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#i_document").attr("readonly", false);
        } else {
            $("#i_document").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        //$("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("disabled", false);
    }); */

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    var index = 0;
    $("#addrow").on("click", function() {
        const tujuan = $('#id_bagian_tujuan').val();
        if (tujuan == '' || tujuan == null) {
            swal('Maaf', 'Pilih tujuan terlebih dahulul', 'info');
            return false;
        }

        var newRow = $("<tr>");
        var cols = "";

        cols += `<td class="text-center">
                    <spanx id="snum${index}">${index+1}</spanx>
                    <input type="hidden" readonly id="i_satuan_code_konversi${index}" name="items[${index}][i_satuan_code_konversi]">
                    <input type="hidden" readonly id="e_operator${index}" name="items[${index}][e_operator]">
                    <input type="hidden" readonly id="n_faktor${index}" name="items[${index}][n_faktor]">
                </td>`;
        cols += `<td>
                    <select type="text" id="id_material${index}" class="form-control" name="items[${index}][id_material]">
                    </select>
                </td>`;
        cols += `<td>
                    <input type="text" readonly id="e_satuan_name${index}" class="form-control input-sm" name="items[${index}][e_satuan_name]">
                    <input type="hidden" readonly id="i_satuan_code${index}" name="items[${index}][i_satuan_code]">
                </td>`;
        cols += `<td>
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="n_stok_${index}" name="items[${index}][n_stok]" value="0" readonly>
                </td>`;
        cols += `<td>
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="n_quantity_${index}" name="items[${index}][n_quantity]" value="0" onkeypress="return hanyaAngka(event);" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\" onkeyup="validasiQuantity(this)">
                </td>`;
        cols += `<td>
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="n_quantity_roll_${index}" name="items[${index}][n_quantity_roll]" value="0" onkeypress="return hanyaAngka(event);" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\" onkeyup="validasiQuantity(this)">
                </td>`;
        cols += `<td>
                    <input type="text" id="e_remark${index}" class="form-control input-sm" name="items[${index}][e_remark]">
                </td>`;
        cols += '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';

        newRow.append(cols);
        $("#tabledatax").append(newRow);

        $('#id_material' + index).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            templateSelection: formatSelection,
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/data_material'); ?>',
                dataType: 'json',
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_bagian: $('#i_bagian').val(),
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
        $('#id_material' + index).on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const userdata = data?.userdata;

            let valid = true;
            $('#tabledatax select[id^=id_material]').each(function(e) {
                if ($(this).val() == data.id) {
                    valid = false;
                }
            })

            if (!valid) {
                alert('Material sudah ada');
                return false;
            }

            $(this).closest('tr').find('input[name$="[i_satuan_code]"]').val(userdata?.i_satuan_code);
            $(this).closest('tr').find('input[id^="e_satuan_name"]').val(userdata?.e_satuan_name);
            $(this).closest('tr').find('input[id^="id_product"]').val(data.id);
            $(this).closest('tr').find('input[id^="i_satuan_code_konversi"]').val(userdata?.i_satuan_code_konversi);
            $(this).closest('tr').find('input[id^="e_operator"]').val(userdata?.e_operator);
            $(this).closest('tr').find('input[id^="n_faktor"]').val(userdata?.n_faktor);
            let stok = userdata?.n_saldo_akhir ?? 0;
            if (isNaN(stok)) {
                stok = 0;
            }
            $(this).closest('tr').find('input[id*="n_stok"]').val(stok);
        });
        $('#id_material' + index).on('select2:select', function(e) {
            $(this).closest('tr').find('input[id*="n_quantity"]').focus();
        })

        index++;

        reIndexNumber();
    });

    function formatSelection(val) {
        return val.name;
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        reIndexNumber();
    });

    function reIndexNumber() {
        let number = 1;
        obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            $(this).html(number);
            number++;
        });
    }

    function validasi(id) {
        var jml = document.getElementById("jml").value;
        if (id === undefined) {
            for (i = 1; i <= jml; i++) {
                var n_quantity = document.getElementById("n_quantity" + i).value;
                var stok = document.getElementById("stok" + i).value;
                if (parseFloat(n_quantity) > parseFloat(stok)) {
                    swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                    document.getElementById("n_quantity" + i).value = stok;
                    return true;
                    break;
                }
                if (parseFloat(n_quantity) == 0 && parseFloat(n_quantity) == '') {
                    swal('Quantity Kirim Tidak Boleh 0 atau Kosong');
                    document.getElementById("n_quantity" + i).value = stok;
                    return true;
                    break;
                }
            }
            return false;
        } else {
            var n_quantity = document.getElementById("n_quantity" + id).value;
            var stok = document.getElementById("stok" + id).value;
            if (parseFloat(n_quantity) > parseFloat(stok)) {
                swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                document.getElementById("n_quantity" + id).value = stok;

            }
            if (parseFloat(n_quantity) == 0 && parseFloat(n_quantity) == '') {
                swal('Quantity Kirim Tidak Boleh 0 atau Kosong');
                document.getElementById("n_quantity" + id).value = stok;

            }
        }
    }

    function konfirm() {
        /** validasi input */
        /** rol tidak boleh kosong */
        let isValid = true;
        $('input[name*="[n_quantity_roll]"]').each(function() {
            const val = parseFloat($(this).val()) || 0;
            if (val <= 0 || isNaN(val)) {
                isValid = false;
            }
        })

        if (!isValid) {
            swal('Maaf', 'Ada Quantity Roll Kosong!', 'warning');
            return false;
        }

        /** validasi input */

        var jml = $('#tabledatax spanx').length;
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

    function validasiQuantity(e) {
        let isQuantityValid = true;
        // validasi stok komposisi material
        allQuantity = $('input[id*="n_quantity_"]');
        allQuantity.each(function() {
            let qty = $(this).val();
            let stok = $(this).closest('tr').find('input[id*="n_stok_"]').val() ?? 0;
            if (parseFloat(qty) > parseFloat(stok)) {
                isQuantityValid = false;
            }

            // reset style row
            $(this).closest('tr').css({
                'background': 'unset'
            });
        });
        if (!isQuantityValid) {
            $(e).val(0);
            let index = $(e).closest('tr').attr('data-index');
            $(`tr[data-index=${index}]`).each(function() {
                $(this).find('input[id*="n_quantity_"]').val(0);
            })
            swal('Maaf', 'Quantity melebihi stok!', 'warning');
        }
    }
</script>