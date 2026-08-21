<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info shadow">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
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
                            <select name="ibagian" id="ibagian" class="form-control select2">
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
                                <input type="text" name="ibonk" id="ibonk" readonly="" autocomplete="off" placeholder="<?= $number; ?>" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <?php /*<span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>*/ ?>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dbonk" name="dbonk" class="form-control input-sm date" required="" readonly value="<?php echo date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2">
                                <?php if ($tujuan) {
                                    foreach ($tujuan as $row) : ?>
                                        <option value="<?= $row->id; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-12">
                            <textarea placeholder="Isi Keterangan Jika Ada!!!" id="eremark" name="eremark" class="form-control"></textarea>
                        </div>
                    </div>
                    <?php
                    /*<div class="form-group row">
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
                            <!-- <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button> -->
                            <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                        </div>
                    </div>
                    */ ?>
                    <?php /** Testing RFID support */ ?>
                    <?php if (is_rfid()) { ?>
                        <div class="form-group row">
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="ti-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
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
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="ti-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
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
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>

    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 6%;">Kode</th>
                        <th class="text-center" style="width: 25%;">Nama Barang Jadi</th>
                        <th class="text-center" style="width: 7%;">Warna</th>
                        <th class="text-center" style="width: 7%;">Size</th>
                        <th class="text-center" style="width: 7%;">QTY<br>Stok</th>
                        <th class="text-center" style="width: 7%;">QTY<br>Kirim</th>
                        <th class="text-center" style="width: 10%;">Bagian<br>(Optional)</th>
                        <th class="text-center" style="width: 10%;">Penyebab Retur</th>
                        <th class="text-center" style="width: 10%;">Detail<br>Retur</th>
                        <th class="text-center" style="width: 3%;">Action</th>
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
    $(document).ready(function() {
        // $('#ibonk').mask('SS-0000-000000S');
        $('.select2').select2();
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        number();

        $(".cari").click(function() {
            $.ajax({
                type: "post",
                data: {
                    'ibagian': $('#ibagian').val(),
                    'dfrom': $('#dfrom').val(),
                    'dto': $('#dto').val(),
                },
                url: '<?= base_url($folder . '/cform/getdataitem'); ?>',
                dataType: "json",
                success: function(data) {
                    if (data['dataitem'].length > 0) {
                        $("#tabledatax tbody").remove();
                        $('#jml').val(data['dataitem'].length);
                        i = 0;
                        for (let a = 0; a < data['dataitem'].length; a++) {
                            i++;
                            var newRow = $("<tr>");
                            var cols = "";
                            cols += `<td class="text-center"><spanx id="snum${i}">${i}</spanx></td>`;
                            cols += `<td>
                            <input value="${data['dataitem'][a]['id_document']}" type="hidden" readonly id="idreference${i}" class="form-control input-sm" name="idreference[]">
                            <input value="${data['dataitem'][a]['id_product_wip']}" type="hidden" readonly id="idproduct${i}" class="form-control input-sm" name="idproduct[]">
                            <input value="${data['dataitem'][a]['i_product_wip']}" type="text" readonly id="iproduct${i}" class="form-control input-sm" name="iproduct[]">
                            </td>`;
                            cols += `<td><input value="${data['dataitem'][a]['e_product_wipname']}" type="text" readonly id="eproduct${i}" class="form-control input-sm" name="eproduct[]"></td>`;
                            cols += `<td>
                            <input value="${data['dataitem'][a]['id_color']}" type="hidden" readonly id="idcolorproduct${i}" class="form-control input-sm" name="idcolorproduct[]">
                            <input value="${data['dataitem'][a]['e_color_name']}" type="text" readonly id="ecolorproduct${i}" class="form-control input-sm" name="ecolorproduct[]">
                            <input value="${data['dataitem'][a]['e_size_remark']}" type="text" readonly id="e_size_remark${i}" class="form-control input-sm" name="e_size_remark[]">
                            </td>`;
                            cols += `<td><input value="${data['dataitem'][a]['qty_sisa']}" type="hidden" id="nquantityawal${i}" name="nquantityawal[]"><input value="${data['dataitem'][a]['qty_sisa']}" type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="nquantity${i}" value="1" onkeypress="return hanyaAngka(event);" onkeyup="cekqty(${i});" name="nquantity[]" onblur=\"if(this.value==''){this.value='1';}\" onfocus=\"if(this.value=='1'){this.value='';}\"></td>`;
                            cols += `<td><input type="text" id="bagian${i}" class="form-control input-sm" name="bagian[]"></td>`;
                            cols += `<td><select type="text" id="id_reject${i}" class="form-control select2" name="id_reject[]"><option value=""></option></select></td>`;
                            cols += `<td><input type="text" id="detail_reject${i}" class="form-control input-sm" name="detail_reject[]"></td>`;
                            // cols += `<td><input type="text" readonly value="${data['dataitem'][a]['e_remark']} [${data['dataitem'][a]['reff']}]" id="edesc${i}" class="form-control input-sm" name="edesc[]" title="${data['dataitem'][a]['e_remark']} [${data['dataitem'][a]['reff']}]"></td>`;
                            // cols += `<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
                            newRow.append(cols);
                            $("#tabledatax").append(newRow);
                            $('#id_reject' + i).select2({
                                placeholder: 'Pilih Penyebab Reject',
                                allowClear: true,
                                width: "100%",
                                ajax: {
                                    url: '<?= base_url($folder . '/cform/get_reject'); ?>',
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
                        }
                        $("#tabledatax").on("click", ".ibtnDel", function(event) {
                            $(this).closest("tr").remove();
                        });
                    } else {
                        swal("Maaf, tidak ada data pada periode tersebut :(");
                    }
                },
                error: function() {
                    alert('Error :)');
                }
            });
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#ibagian, #dbonk').change(function(event) {
        number();
    });

    $('#ibagian').on("change", function() {
        $(document).find(".ibtnDel").each(function() {
            $(this).trigger('click');
        })
    });

    $("#ibonk").keyup(function() {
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

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#dbonk').val(),
                'ibagian': $('#ibagian').val(),
                'itujuan': $('#itujuan').val(),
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

    function cekqty(i) {
        const nquantity = document.getElementById("nquantity" + i).value;
        const stok = document.getElementById("nquantity_stock" + i).value;
        if (parseFloat(nquantity) > parseFloat(stok)) {
            swal('Maaf :(', 'Quantity Kirim = ' + nquantity + ' Tidak Boleh Melebihi Saldo akhir = ' + stok);
            document.getElementById("nquantity" + i).value = stok;
        }
        berhitung(i);

        // var qtyawal = $("#nquantityawal"+id).val();
        // var qty = $("#nquantity"+id).val();

        // if(qty > qtyawal){
        //     swal('Jumlah QTY Kirim tidak boleh melebihi '+ qtyawal);
        //     $("#nquantity"+id).val(qtyawal);
        // }

    }

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#ibonk").attr("readonly", false);
        } else {
            $("#ibonk").attr("readonly", true);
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
        $("#send").attr("hidden", false);
        $("#send-rfid").attr("hidden", false);
    }); */

    /* $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    }); */


    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "', '" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "', '" . $dto; ?>');
    });

    var counter = 0;

    var counter = $('#jml').val();
    var counterx = counter - 1;
    $("#addrow").on("click", function() {
        counter++;
        counterx++;
        $("#tabledatax").attr("hidden", false);
        var iproduct = $('#iproduct' + counterx).val();
        count = $('#tabledatax .no').length + 1;
        if ((iproduct == '' || iproduct == null) && (count > 1)) {
            swal('Isi dulu yang masih kosong!!');
            counter = counter - 1;
            counterx = counterx - 1;
            return false;
        }
        $('#jml').val(counter);
        var newRow = $(`<tr class="no tr${counter}">`);
        var cols = "";

        cols += '<td class="text-center"><spanx id="snum' + counter + '">' + count + '</spanx></td>';
        cols += `<td>
                    <input type="hidden" readonly id="idproduct${counter}" 
                        class="form-control input-sm" name="idproduct[]">
                    <input type="hidden" readonly id="idmarker${counter}" class="form-control" name="idmarker[]">
                    <input type="text" readonly id="iproduct${counter}" 
                        class="form-control input-sm" name="iproduct${counter}">
                </td>`;
        cols += `<td>
                    <select type="text" data-i="${counter}" id="eproduct${counter}" 
                        class="product form-control" 
                        name="eproduct${counter}" onchange="getmaterialproduct(${counter});">
                    </select>
                    <select type="text" id="emarker${counter}" class="form-control select2" name="emarker${counter}" onchange="getmaterialproduct(${counter});"></select>
                </td>`;
        cols += `<td>
                    <input type="hidden" id="idcolorproduct${counter}" 
                        class="form-control" name="idcolorproduct[]">
                    <input type="text" readonly id="ecolorproduct${counter}" 
                        class="form-control input-sm" name="ecolorproduct${counter}">
                </td>`;
        cols += `<td>
                    <input type="text" readonly id="e_size_remark${counter}" 
                        class="form-control input-sm" name="e_size_remark${counter}">
                </td>`;
        /* cols += `<td><input type="text" id="nquantity${counter}" class="form-control input-sm text-right inputitem" name="nquantity[]" value="0" onkeypress="return hanyaAngka(event);" onblur=\"if(this.value==''){this.value='';}\" onfocus=\"if(this.value=='1'){this.value='';}\"></td>`; */
        cols += `<td>
                    <input type="text" autocomplete="off" 
                        class="form-control input-sm text-right inputitem" 
                        id="nquantity_stock${counter}" 
                        value="" name="nquantity_stok[]" disabled>
                </td>`;
        cols += `<td>
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" 
                        id="nquantity${counter}" value="0" onkeypress="return hanyaAngka(event);" 
                        onkeyup="cekqty(${counter});" name="nquantity[]" 
                        onblur=\"if(this.value==''){this.value='0';}\" 
                        onfocus=\"if(this.value=='0'){this.value='';}\">
                </td>`;
        cols += `<td>
                    <input type="text" id="bagian${counter}" class="form-control input-sm" name="bagian[]">
                </td>`;
        cols += `<td>
                    <select type="text" id="id_reject${counter}" class="form-control" name="id_reject[]">
                        <option value=""></option>
                    </select>
                </td>`;
        cols += `<td>
                    <input type="text" id="detail_reject${counter}" class="form-control input-sm" name="detail_reject[]">
                </td>`;
        // cols += '<td><input type="text" id="edesc' + counter + '" class="form-control input-sm" name="edesc[]"></td>';
        cols += `<td class="text-center">
                    <button type="button" title="Delete" data-i="${counter}" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>`;

        newRow.append(cols);
        $("#tabledatax").append(newRow);

        $('#eproduct' + counter).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            templateSelection: formatSelection,
            allowClear: true,
            width: "70%",
            ajax: {
                url: '<?= base_url($folder . '/cform/dataproduct'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_bagian: $('#ibagian').val(),
                        id_bagian_tujuan: $('#itujuan').val()
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
            }
        });

        // $('#eproduct' + counter).on('select2:select', function(e) {
        //     if($(`#emarker${counter}`).val() != null && $(`#emarker${counter}`).val() != '') {

        //     }
        // });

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
                        id_product_base: $('#eproduct' + counter).val()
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

        $('#id_reject' + counter).select2({
            placeholder: 'Pilih Penyebab Reject',
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_reject'); ?>',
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
    });

    function getmaterialproduct(counter) {
        ada = false;
        const ids = new Set();

        let items = $('#tabledatax').find('.product.form-control');

        items.each(function() {
            let value = $(this).val();

            if (value == null || value === undefined || value == '') {
                return false;
            }

            if (ids.has(value)) {
                swal("Kode Barang sudah ada !!!!!");
                ada = true;
                return false;
            }

            ids.add(value);
        })
        console.log(ids)

        if (!ada) {
            const id = $(`#eproduct${counter}`).val();
            // const no = $(this).data('i');
            $.ajax({
                type: 'POST',
                url: '<?= base_url($folder . '/cform/get_stok'); ?>',
                data: {
                    ibagian: $('#ibagian').val(),
                    tanggal: $('#dbonk').val(),
                    id_product_base: id
                },
                dataType: 'json',
                delay: 250,
                success: function(response) {
                    const data = response;
                    $('#nquantity_stock' + counter).val(data?.saldo_akhir);
                },
                cache: true
            })

            $.ajax({
                type: 'POST',
                url: '<?= base_url($folder . '/cform/getproductmaterial'); ?>',
                data: {
                    id_product_base: id
                },
                dataType: 'json',
                delay: 250,
                success: function(response) {
                    const data = response;
                    if (data.length > 0) {
                        /** insert input */
                        $('#idproduct' + counter).val(data[0]['id_product_base']);
                        // console.log(data[0]['id_marker'],$('#emarker'+counter).val() );

                        if (data[0]['id_marker'] == 'null' || data[0]['id_marker'] == null || data[0]['id_marker'] == '') {
                            // console.log('kesini');

                            $('#idmarker' + counter).val($('#emarker' + counter).val());
                        } else {
                            // console.log('kesana');
                            $('#idmarker' + counter).val(data[0]['id_marker']);
                        }
                        $('#iproduct' + counter).val(data[0]['i_product_base']);
                        // $('#emarker' + counter).html((data[0]['id_marker']) ? `<option value="${data[0]['id_marker']}" selected>${data[0]['e_marker_name']}</option>` : '');
                        $('#idcolorproduct' + counter).val(data[0]['id_color']);
                        $('#ecolorproduct' + counter).val(data[0]['e_color_name']);
                        $('#e_size_remark' + counter).val(data[0]['e_size_remark']);
                        $('#nquantity' + counter).focus();
                        hapus_tr(counter);
                        $(`
                        <tr class="th${counter} bold">
                            <td class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                            <td>Kode Material</td>
                            <td colspan="3">Nama Material</td>
                            <td>Satuan</td>
                            <td class="text-right">Kebutuhan<br>Per PCs</td>
                            <td class="text-right">Qty Total</td>
                            <td class="text-right">Qty Rusak</td>
                            <td class="text-right">Qty Bagus</td>
                            <td class="text-center"><i class="fa fa-list-ul fa-lg" aria-hidden="true"></i></td>
                        </tr>
                        `).insertAfter("#tabledatax .tr" + counter);
                        let newRow;
                        for (let j = 0; j < data.length; j++) {
                            if (data[j]['i_material'] != 'null' && data[j]['e_material_name'] != 'null' && data[j]['n_kebutuhan'] != 'null' && data[j]['id_material'] != 'null') {
                                console.log(data[j]);
                                newRow = `
                                <tr class="td${counter}">
                                <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                <td>${data[j]['i_material']}</td>
                                <td colspan="3">${data[j]['e_material_name']}</td>
                                <td>${data[j]['e_satuan_name']}</td>
                                <td class="text-right"><span id="n_kebutuhan_perpcs${counter}_${j}">${data[j]['n_kebutuhan']}</span></td>
                                <td class="text-right"><input type="text" class="form-control input-sm text-right" value="0" readonly id="n_quantity_total${counter}_${j}" name="n_quantity_total[]"></td>
                                <td class="text-right"><input type="number" class="form-control input-sm text-right" autocomplete="off" value="0" min="0" step="0.0001" onkeyup="berhitung(${counter});" onchange="berhitung(${counter});" onblur="berhitung(${counter});" onkeypress="berhitung(${counter});" id="n_quantity_rusak${counter}_${j}" name="n_quantity_rusak[]"></td>
                                <td class="text-right">
                                <input type="hidden" value="${data[j]['id_product_base']}" readonly id="id_product${counter}_${j}" name="id_product[]">
                                <input type="hidden" value="${data[j]['id_material']}" readonly id="id_material${counter}_${j}" name="id_material[]">
                                <input type="hidden" value="${data[j]['v_gelar']}" readonly id="v_gelar${counter}_${j}" name="v_gelar[]">
                                <input type="hidden" value="${data[j]['v_set']}" readonly id="v_set${counter}_${j}" name="v_set[]">
                                <input type="text" class="form-control input-sm text-right" value="0" step="0.0001" readonly id="n_quantity_bagus${counter}_${j}" name="n_quantity_bagus[]">
                                </td>
                                <td class="text-center"><i class="fa fa-thumbs-o-up fa-lg text-success" aria-hidden="true"></i></td>
                                </tr>`;
                            }
                            console.log(newRow);
                            $(newRow).insertAfter("#tabledatax .th" + counter);
                        }
                    }
                },
                cache: true
            })
        } else {
            $('#idproduct' + counter).html('');
            $('#iproduct' + counter).html('');
            $('#eproduct' + counter).html('');
            $('#idcolorproduct' + counter).html('');
            $('#ecolorproduct' + counter).html('');
            $('#idproduct' + counter).val('');
            $('#iproduct' + counter).val('');
            $('#eproduct' + counter).val('');
            $('#idcolorproduct' + counter).val('');
            $('#ecolorproduct' + counter).val('');
            $('#e_size_remark' + counter).val('');
        }
    }

    function hapus_tr(i) {
        $(`.th${i}`).closest("tr").remove();
        $(`.td${i}`).closest("tr").remove();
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
        // for (i = 1; i <= x; i++) {
        //     if ((a == $('#eproduct' + i).val()) && (i != x)) {
        //         swal("Barang sudah ada !!!!!");
        //         ada = true;
        //         break;
        //     } else {
        //         ada = false;
        //     }
        // }

        if (!ada) {
            var eproduct = $('#eproduct' + id).val();
            $.ajax({
                type: "post",
                data: {
                    'eproduct': eproduct
                },
                url: '<?= base_url($folder . '/cform/getproduct'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#idproduct' + id).val(data[0].id_product);
                    $('#iproduct' + id).val(data[0].i_product_base);
                    $('#idcolorproduct' + id).val(data[0].id_color);
                    $('#ecolorproduct' + id).val(data[0].e_color_name);
                    $('#e_size_remark' + id).val(data[0].e_size_remark);
                    $('#nquantity' + id).focus();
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
            $('#e_size_remark' + id).html('');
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
                        swal('Kode barang atau penyebab reject tidak boleh kosong!');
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

    const mergeLabel = (array) => {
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

    // overriding bagian tujuan
    $('#itujuan').select2({
        placeholder: 'Pilih Tujuan',
        allowClear: true,
        width: "100%",
        ajax: {
            url: '<?= base_url($folder . '/cform/get_bagian_tujuan'); ?>',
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
    }).change(function() {
        /** trigger delete all row */
        $('body .ibtnDel').each(function() {
            $(this).trigger('click');
        })
    });

    $('#itujuan').on('select2:select', function(e) {
        const data = e.params.data;
        console.log(data);
    })
</script>