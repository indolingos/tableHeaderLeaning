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
                        <label class="col-md-3">Pengirim</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <?php $selected = ($row->i_bagian == 'GBG01') ? 'selected' : ''; ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= $selected ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <!-- <span class="notekode">Format : (<?php // $number;
                                                                    ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> -->
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?php echo date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_bagian_pengirim" id="id_bagian_pengirim" class="form-control select2">
                                <?php foreach ($bagian_pengirim as $row) { ?>
                                    <?php $selected = ($row->i_type == '26') ? 'selected' : ''; ?>
                                    <option value="<?= $row->id ?>" <?= $selected ?>>
                                        <?= $row->e_bagian_name; ?>
                                    </option>
                                    <?php if ($selected == 'selected') break; ?>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Referensi</label>
                        <label class="col-md-3">Tanggal Referensi</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="id_document_ref" id="id_document_ref" class="form-control select2" required>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document_ref" name="d_document_ref" class="form-control input-sm" readonly value="-">
                        </div>
                        <div class="col-sm-6">
                            <textarea placeholder="Isi Keterangan Jika Ada!!!" id="e_remark" name="e_remark" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2" disabled><i class="fa fa-plus mr-2"></i>Item</button>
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
        <!-- <div class="m-b-0">
            <div class="form-group row">
                <div class="col-sm-1">
                    <button type="button" id="addrow" class="btn btn-info btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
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
                        <th class="text-center" style="width: 32%;">Jenis Benang</th>
                        <th class="text-center" style="width: 8%;">Satuan</th>
                        <th class="text-center" style="width: 8%;">Quantity<br />Kirim</th>
                        <th class="text-center" style="width: 8%;">Quantity<br />Terima</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
<input type="hidden" name="jml" id="jml" value="0">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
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
        // $('#i_document').mask('SSS-0000-000000S');
        $('.select2').select2();
        showCalendar('.date', 1830, 0, <?= date_closing($folder) ?>);
        number();

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#id_bagian_pengirim').select2({
        allowClear: false,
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
                const data = mergeLabel(result);
                return {
                    results: data
                };
            },
            cache: false
        }
    });

    $('#id_bagian_pengirim, #d_document').change(function(event) {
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
                'id_bagian_pengirim': $('#id_bagian_pengirim').val(),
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

    var counter = 0;

    // var counter = $('#jml').val();
    // var counterx = counter-1;
    $("#addrow").on("click", function() {
        // counter++;
        // counterx++;
        // $("#tabledatax").attr("hidden", false);
        // var iproduct = $('#idproduct'+counterx).val();
        // count=$('#tabledatax spanx').length;
        // if ((iproduct==''||iproduct==null)&&(count>1)) {
        //     // swal('Isi dulu yang masih kosong!!');
        //     counter = counter-1;
        //     counterx = counterx-1;
        //     return false;
        // }
        // $('#jml').val(counter);
        var newRow = $("<tr>");
        var cols = "";

        cols += `<td class="text-center">
                    <spanx id="snum${counter}">${counter+1}</spanx>
                    <input type="hidden" readonly id="idproduct${counter}" class="form-control input-sm" name="idproduct[]">
                    <input type="hidden" readonly id="i_satuan_code${counter}" class="form-control input-sm" name="i_satuan_code[]">
                </td>`;
        cols += '<td><select type="text" id="e_material' + counter + '" class="form-control" name="e_material' + counter + '" onchange="getproduct(' + counter + ');"></select><input type="hidden" id="stok' + counter + '" name="stok' + counter + '"></td>';
        cols += '<td><input type="text" readonly id="e_satuan_name' + counter + '" class="form-control input-sm" name="e_satuan_name' + counter + '"></td>';
        cols += `<td><input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="nquantity${counter}" value="0" onkeypress="return hanyaAngka(event);" name="nquantity[]" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\" onkeyup="validasi(${counter});"></td>`;
        cols += '<td><input type="text" id="edesc' + counter + '" class="form-control input-sm" name="edesc[]"></td>';
        cols += '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';

        newRow.append(cols);
        $("#tabledatax").append(newRow);

        $('#e_material' + counter).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            templateSelection: formatSelection,
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/data_material'); ?>',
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
        $('#e_material' + counter).on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const userdata = data?.userdata;

            let valid = true;
            $('#tabledatax select[id^=e_material]').each(function(e) {
                if ($(this).val() == data.id) {
                    valid = false;
                }
            })

            if (!valid) {
                alert('Material sudah ada');
                return false;
            }

            $(this).closest('tr').find('input[id^="i_satuan_code"]').val(userdata?.i_satuan_code);
            $(this).closest('tr').find('input[id^="e_satuan_name"]').val(userdata?.e_satuan_name);
            $(this).closest('tr').find('input[id^="idproduct"]').val(data.id);
        });

        counter++;
    });

    function formatSelection(val) {
        return val.name;
    }

    function getproduct(id) {
        ada = false;
        var a = $('#e_material' + id).val();
        var x = $('#jml').val();
        for (i = 1; i <= x; i++) {
            if ((a == $('#e_material' + i).val()) && (i != x) && $('#e_material' + i).val() !== '') {
                swal("Barang sudah ada !!!!!");
                ada = true;
                break;
            } else {
                ada = false;
            }
        }

        if (!ada) {
            var e_material = $('#e_material' + id).val();
            return;
        } else {
            $('#idproduct' + id).html('');
            $('#iproduct' + id).html('');
            $('#e_material' + id).html('');
            $('#idcolorproduct' + id).html('');
            $('#ecolorproduct' + id).html('');
            $('#idproduct' + id).val('');
            $('#iproduct' + id).val('');
            $('#e_material' + id).val('');
            $('#idcolorproduct' + id).val('');
            $('#ecolorproduct' + id).val('');
            $('#e_satuan_name' + id).val('');
        }
    }

    function getstok(id) {
        var idproduct = $('#e_material' + id).val();
        var i_bagian = $('#i_bagian').val();
        $.ajax({
            type: "post",
            data: {
                'idproduct': idproduct,
                'i_bagian': i_bagian,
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

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        counter--;
        $(this).closest("tr").remove();
        $('#jml').val(counter);
        del();
    });

    function del() {
        obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function validasi(id) {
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
        // var jml = $('#jml').val();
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
                    id_bagian_pengirim: $('#id_bagian_pengirim').val()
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
        const idBagianPengirim = $('#id_bagian_pengirim').val();
        if (idBagianPengirim == '' || idBagianPengirim == null) {
            alert('Pilih Pengirim terlebih dahulu..');
            $('#id_document_ref').select2('close');
        }
    });
    $('#id_document_ref').on('select2:selecting', function(e) {
        clearItems();

        const idDocumentRef = e.params.args.data.id;
        /** ambil data referensi */
        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                type: "post",
                data: {
                    'id_document_ref': idDocumentRef
                },
                url: '<?= base_url($folder . '/cform/get_document_ref'); ?>',
                dataType: "json",
                success: function(response) {
                    myResolve(response);
                },
                error: function(err) {
                    myReject(err);
                }
            });
        });


        myPromise.then(
            function(response) {
                /** clear table detail */
                clearItems();

                /** apply item detail */
                const data = response.data;
                applyItems(data);
            },
            function(err) {
                console.log(err);
            }
        );

        /** set tanggal dokumen referensi */
        const userdata = e.params.args.data.userdata;
        const dDocument = dateDMY(userdata.d_document);
        $('#d_document_ref').val(dDocument);
    })

    function dateDMY(dateYmd) {
        let parts = dateYmd.split("-");
        return `${parts[2]}-${parts[1]}-${parts[0]}`;
    }

    function clearItems() {
        $('#tabledatax tbody').empty();
    }

    function applyItems(data) {
        data.map((obj, index) => {
            let row = $("<tr>");
            cols = `<td class="text-center">
                        <spanx id="snum${index}">${index+1}</spanx>
                    </td>`;
            cols += `<td>
                        <input type="text" id="e_material${index}" class="form-control input-sm" name="items[${index}][e_material]" value="${obj.i_material}-${obj.e_material_name}" readonly>
                        <input type="hidden" id="id_material${index}" class="form-control input-sm" name="items[${index}][id_material]" value="${obj.id_material}" readonly>
            </td>`;
            cols += `<td>
                        <input type="text" id="e_satuan_name${index}" class="form-control input-sm" name="items[${index}][e_satuan_name]" value="${obj.e_satuan_name}" readonly>
                        <input type="hidden" id="i_satuan_code${index}" class="form-control input-sm" name="items[${index}][i_satuan_code]" value="${obj.i_satuan_code}" readonly>
                    </td>`;
            cols += `<td>
                        <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="n_quantity_ref${index}" name="items[${index}][n_quantity_ref]" value="${obj.n_quantity}" onkeypress="return hanyaAngka(event);" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\" readonly>
                    </td>`;
            cols += `<td>
                        <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="n_quantity${index}" name="items[${index}][n_quantity]" value="${obj.n_quantity}" onkeypress="return hanyaAngka(event);" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\">
                    </td>`;
            cols += `<td>
                        <input type="text" id="e_remark${index}" class="form-control input-sm" name="items[${index}][e_remark]" value="">
                    </td>`;

            row.append(cols);
            $("#tabledatax").append(row);

            //validasi input qty            
            $('#n_quantity' + index).on('input', function() {
                const qtyRef = $(this).closest('tr').find('input[id*="n_quantity_ref"]').val();
                if (parseFloat($(this).val()) > parseFloat(qtyRef)) {
                    swal("error", "Quantity terima tidak bisa lebih besar dari quantity kirim");
                    $(this).val(qtyRef);
                }
            });
        });
    }
</script>