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
                        <div class="col-sm-12">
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
                        <th class="text-center" style="width: 8%;">Quantity</th>
                        <th class="text-center" style="width: 8%;">Satuan</th>
                        <th class="text-center" style="width: 8%;">Quantity Rol</th>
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
    let stockMaterial = new StockMaterial();

    $(document).ready(function() {
        $('.select2').select2();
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
            url: '<?= base_url($folder . '/cform/list_tujuan'); ?>',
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

        newRow = $(`<tr data-index=${index}>`);
        cols = "";
        cols += `<td colspan="7" style="padding-left:2rem !important;" data-index="${index}">
                    <i class="fa fa-hashtag fa-lg"></i>
                    <span style="font-weight:600; margin-left:1rem;">Komposisi</span>
                </td>`;
        newRow.append(cols);
        $("#tabledatax").prepend(newRow);

        var newRow = $(`<tr data-index=${index} style="background: #f1f1f1;">}`);
        var cols = "";

        cols += `<td class="text-center bt-1">
                    <spanx id="snum${index}">${index+1}</spanx>
                </td>`;
        cols += `<td class="bt-1">
                    <select type="text" id="id_material${index}" class="form-control" name="items[${index}][id_material]">
                    </select>
                </td>`;
        cols += `<td class="bt-1">
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="n_quantity${index}" name="items[${index}][n_quantity]" value="0" onkeypress="return hanyaAngka(event);" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\" onkeyup="validasiQuantity(this)">
                </td>`;
        cols += `<td class="bt-1">
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="e_satuan_name${index}" name="items[${index}][e_satuan_name]" value="" readonly>
                </td>`;
        cols += `<td class="bt-1">
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" name="items[${index}][n_quantity_roll]" value="0" onkeypress="return hanyaAngkaBulat(event);" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\">
                </td>`;
        cols += `<td class="bt-1">
                    <input type="text" id="e_remark${index}" class="form-control input-sm" name="items[${index}][e_remark]">
                </td>`;
        cols += `<td class="text-center bt-1">
                    <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger" data-index=${index}><i class="ti-close"></i></button>
                </td>`;
        // <button type="button" title="Add" class="ibtnAdd btn btn-circle btn-info" id="btn_add_row_child${index}" data-index=${index}><i class="ti-plus"></i></button>
        newRow.append(cols);
        $("#tabledatax").prepend(newRow);

        $('#id_material' + index).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            templateSelection: formatSelection,
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/data_material_grey'); ?>',
                dataType: 'json',
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                delay: 250,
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

            $(this).closest('tr').find('input[id^="i_satuan_code"]').val(userdata?.i_satuan_code);
            $(this).closest('tr').find('input[id^="e_satuan_name"]').val(userdata?.e_satuan_name);
            $(this).closest('tr').find('input[id^="id_product"]').val(data.id);
        });
        $('#id_material' + index).on('select2:select', function(e) {
            const data = e.params.data;
            buildComposition($(this), data);
        });

        $('#id_material' + index).on('select2:select', function() {
            $(this).closest('tr').find('input[id*="n_quantity"]').focus();
        })

        $('#n_quantity' + index).on('input', function() {
            const val = parseFloat($(this).val());
            if (isNaN(val)) {
                return;
            }

            const _index = $(this).closest('tr').attr('data-index');
            const idMaterial = $(this).closest('tr').find('select[id*="id_material"]').val();
            let compositors = $(`tr[data-index="${_index}"][data-composition="${idMaterial}"]`);
            compositors.each(function(e) {
                let percentage = $(this).find('input[id*="percentage"]').val();
                percentage = parseFloat(percentage);

                if (isNaN(percentage) || percentage <= 0) {
                    return;
                }

                quantity = val * percentage / 100;
                $(this).find('input[id*="n_quantity"]').val(quantity.toFixed(2));
            })
        })

        // $(`#btn_add_row_child${index}`).on('click', addRowChild);

        index++;

        reIndexNumber();

    });

    function buildComposition(element, data) {
        const _index = $(element).closest('tr').attr('data-index');
        const _id = data.id;

        // console.log(_index, _id);

        // clear old composition
        $(`#tabledatax tr[data-index="${_index}"][data-composition]`).remove();

        // get composition
        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/data_material_grey_composition'); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    "id_material": _id,
                    "i_bagian": $('#i_bagian').val()
                },
                success: function(result) {
                    myResolve(result);
                },
                error: function(error) {
                    myReject(error);
                }
            });
        });

        // append composition
        myPromise.then(
            function(value) {
                // create header
                let newRow = $(`<tr data-index=${_index} data-composition=${_id} >`);
                cols = `<th colspan="2" style="padding-left: 2rem !important;">Benang</th>
                    <th class="text-center">Persentase</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-center">Stok</th>
                    <th colspan="2" class="text-center"></th>`;
                newRow.append(cols);
                $(newRow).insertAfter(`#tabledatax tr[data-index=${_index}]:last`);

                value.map((obj, childIndex) => {
                    let qtyValue = parseFloat($('#n_quantity' + _index).val()) ?? 0;
                    if (isNaN(qtyValue)) {
                        qtyValue = 0
                    }

                    if (qtyValue > 0) {
                        qtyValue = qtyValue * parseFloat(obj.n_persen) / 100;
                        qtyValue = qtyValue.toFixed(2);
                    }

                    // saldo
                    let saldo = obj?.n_saldo_akhir ?? 0;
                    saldo = parseFloat(saldo);

                    let newRow = $(`<tr data-index=${_index} data-composition=${_id} >`);
                    cols = `<td colspan="2" style="padding-left: 2rem !important;">
                                <input type="hidden" name="items[${_index}][childs][${childIndex}][id_material_benang]" value="${obj.id}" required/>
                                <input type="text" value="${obj.i_material}-${obj.e_material_name}" class="form-control input-sm inputitem" readonly/>
                            </td>`;
                    cols += `<td class="text-center">
                                <input type="text" id="percentage_${_index}_${_id}" value="${obj.n_persen}" class="form-control input-sm text-right inputitem" readonly/>
                            </td>`;
                    cols += `<td class="text-center">
                                <input type="text" id="n_quantity_${_index}_${_id}" name="items[${_index}][childs][${childIndex}][n_quantity]" value="${qtyValue}" class="form-control input-sm text-right inputitem" readonly required />
                            </td>`;
                    cols += `<td class="text-center">
                                <input type="text" id="n_stok_${_index}_${_id}" name="items[${_index}][childs][${childIndex}][n_stok]" value="${saldo}" class="form-control input-sm text-right" readonly />
                            </td>`;
                    newRow.append(cols);
                    $(newRow).insertAfter(`#tabledatax tr[data-index=${_index}]:last`);
                });

            },
            function(error) {
                console.log(error);
            }
        );
    }

    /** GLOBAL VAIABLE */
    var childIndex = 0;

    function addRowChild(e) {
        let index = $(e.currentTarget).attr('data-index');

        var newRow = $(`<tr data-index=${index} data-child=${childIndex}>`);
        var cols = "";

        cols += `<td class="text-center">
                    <span></span>
                </td>`;
        cols += `<td>
                    <select type="text" id="id_material_benang${index}_${childIndex}" class="form-control" name="items[${index}][childs][${childIndex}][id_material_benang]">
                    </select>
                </td>`;
        cols += `<td>
                    <input type="text" id="e_satuan_name${index}_${childIndex}" class="form-control input-sm text-right inputitem" name="items[${index}][childs][${childIndex}][e_satuan_name]" readonly>
                </td>`;
        cols += `<td>
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="n_quantity${index}_${childIndex}" name="items[${index}][childs][${childIndex}][n_quantity]" value="0" onkeypress="return hanyaAngka(event);" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\">
                </td>`;
        cols += `<td colspan="2">
                    <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-warning" id="btn_del_child${index}_${childIndex}"><i class="ti-close"></i></button>
                </td>`;

        newRow.append(cols);
        $(newRow).insertAfter(`#tabledatax tr[data-index=${index}]:last`);

        $('#id_material_benang' + index + '_' + childIndex).select2({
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
        $('#id_material_benang' + index + '_' + childIndex).on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const userdata = data?.userdata;
            const _index = index;


            let valid = true;
            $('#tabledatax select[id^=id_material]').each(function(e) {
                let _row_index = $(this).closest('tr').attr('data-index');
                if ($(this).val() == data.id && _index == _row_index) {
                    valid = false;
                }
            })

            if (!valid) {
                alert('Material sudah ada');
                return false;
            }

            $(this).closest('tr').find('input[id^="e_satuan_name"]').val(userdata?.e_satuan_name);
        });

        $(`#btn_del_child${index}_${childIndex}`).on('click', function() {
            $(this).closest('tr').remove();
        });

        childIndex++;
    }

    function formatSelection(val) {
        return val.name;
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        /** get index */
        const _index = $(this).attr('data-index');
        $(`#tabledatax tr[data-index=${_index}]`).remove();
        reIndexNumber();
    });

    function reIndexNumber() {
        let obj = $('#tabledatax spanx');
        let number = obj.length;
        $.each(obj, function(key, value) {
            $(this).html(number);
            number--;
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


        let listNeed = [];
        let listStock = [];
        stockMaterial._listNeed = [];
        stockMaterial._listStock = [];

        // validasi stok komposisi material
        allQuantity = $('input[id*="n_quantity_"]');
        allQuantity.each(function() {
            idMaterial = $(this).closest('tr').find('input[name*="id_material_benang"]').val();
            let need = {
                idMaterial: idMaterial,
                quantity: parseFloat($(this).val())
            };
            listNeed.push(need);


            let qtyStock = $(this).closest('tr').find('input[id*="n_stok_"]').val() ?? 0;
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
            console.log(errorIdMaterial);
            // style input danger
            let allInput = $(`input[name*="id_material_benang"][value="${errorIdMaterial}"]`);

            allInput.each(function() {
                $(this).closest('tr').css({
                    'background': '#FB9678'
                })
            })

            swal('Maaf', 'Quantity benang melebihi stok!', 'warning');
            return false;
        }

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

    const getThumbsIcon = (qty, stok) => {
        return (stok >= qty) ? 'fa-thumbs-o-up fa-lg text-success' : 'fa-thumbs-o-down fa-lg text-danger'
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
            swal('Maaf', 'Quantity benang melebihi stok!', 'warning');
        }
    }
</script>