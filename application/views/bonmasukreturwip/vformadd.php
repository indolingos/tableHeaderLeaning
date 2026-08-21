<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-4">Bagian Pembuat</label>
                        <label class="col-md-4">Nomor Dokumen</label>
                        <label class="col-md-4">Tanggal Dokumen</label>
                        <div class="col-sm-4">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->id; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="text" name="idocument" id="i_document_retur" readonly="" autocomplete="off" placeholder="BBM-2010-000001" class="form-control input-sm" value="<?= $number; ?>" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <!-- <span id="notekode" class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span id="notekode" class="notekode" hidden="true"><b> * No. Sudah Ada!</b></span> -->
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" value="<?php echo date("d-m-Y"); ?>" required="" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Pengirim</label>
                        <label class="col-md-4">Nomor Referensi</label>
                        <label class="col-md-4">Tanggal Referensi</label>
                        <div class="col-sm-4">
                            <select name="ipengirim" id="ipengirim" class="form-control select2">
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="ireff" id="ireff" class="form-control select2" onchange="getdataitem(this.value);" disabled>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="" required="" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-12">
                            <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi keterangan jika ada!"></textarea>
                        </div>
                    </div>

                    <?php /** Testing RFID support */ ?>
                    <?php if ($is_rfid) { ?>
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
                                <button type="button" hidden="true" id="send-rfid" onclick="changestatus('<?= $folder; ?>',$('#kode').val(),'15');" class="btn btn-warning btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send (RFID)</button>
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
</div>
<input type="hidden" name="jml" id="jml" value="0">
<div class="white-box" id="detail" hidden="true">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th class="text-center" width="8%;">Kode Barang</th>
                        <th colspan="4" class="text-center" width="45%;">Nama Barang</th>
                        <th class="text-center" width="8%;">Quantity Kirim</th>
                        <th class="text-center" width="8%;">Quantity Terima</th>
                        <th colspan="3" class="text-center">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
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
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);

        // $('#i_document_retur').mask('SSS-0000-000000S');
        //memanggil function untuk penomoran dokumen
        number();
    });

    $('#ibagian, #ddocument').change(function(event) {
        // $('#ipengirim').val(null).trigger('change');
        number();
    });

    const mergeLabel = (data) => {
        let _data = data.reduce((result, item) => {
            if (result[item.name]) {
                result[item.name].children.forEach((e) => {
                    if (e.id !== item.id) {
                        return result[item.name].children.push({
                            id: item.id,
                            text: item.text
                        });
                    }
                })
                return result;
            }

            (result[item.name] ??= {
                text: item.name,
                children: []
            }).children.push({
                id: item.id,
                text: item.text
            })

            return result;
        }, {});

        console.log(Object.values(_data));
        return Object.values(_data);
    }

    $(document).ready(function() {
        $('#ipengirim').select2({
            placeholder: 'Pilih Bagian Pengirim',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/bagianpengirim'); ?>',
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
        }).change(function(event) {
            $("#tabledatax tr:gt(0)").remove();
            $("#jml").val(0);
            $("#ireff").val("");
            $("#ireff").html("");
        });

        $('#ireff').select2({
            placeholder: 'Pilih Referensi',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/referensi'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        iasal: $('#ipengirim').val(),
                        itujuan: $('#ibagian').val()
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
        }).change(function(event) {
            $("#tabledatax tr:gt(0)").remove();
            $("#jml").val(0);
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    //untuk me-generate running number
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
                $('#i_document_retur').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    $("#i_document_retur").keyup(function() {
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
                    $(".notekode").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $(".notekode").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    $("#ipengirim").change(function() {
        $('#ireff').attr("disabled", false);
    });

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#i_document_retur").attr("readonly", false);
        } else {
            $("#i_document_retur").attr("readonly", true);
        }
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "', '" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "', '" . $dto; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
        $("#send-rfid").attr("hidden", false);
    }); */

    function getdataitem(ireff) {
        var idreff = $('#ireff').val();
        var ipengirim = $('#ipengirim').val();
        $.ajax({
            type: "post",
            data: {
                'idreff': idreff,
                'ipengirim': ipengirim,
            },
            url: '<?= base_url($folder . '/cform/getdataitem'); ?>',
            dataType: "json",
            success: function(data) {
                $('#jml').val(data['jmlitem']);
                $("#tabledatax tbody").remove();
                $("#detail").attr("hidden", false);

                var dref = data['datahead']['d_document'];
                $("#dreferensi").val(dref);
                if (data['dataitem'].length > 0) {
                    let i = 0;
                    let j = 0;
                    let group = '';
                    for (let a = 0; a < data['jmlitem']; a++) {
                        var no = i + 1;
                        var idproduct = data['dataitem'][a]['id_product'];
                        var idproductwip = data['dataitem'][a]['id_product_wip'];
                        var idmarker = data['dataitem'][a]['id_marker'];
                        var iproduct = data['dataitem'][a]['i_product_base'];
                        var eproduct = `${data['dataitem'][a]['e_product_basename']} |${data['dataitem'][a]['e_marker_name']}| [${data['dataitem'][a]['e_color_name']}] ${data['dataitem'][a]['e_size_remark']}`;
                        var nquantity = data['dataitem'][a]['n_quantity'];
                        var nquantitysisa = data['dataitem'][a]['n_sisa_retur'];
                        var cols = "";
                        // var newRow = $("<tr class='no tr" + i + "'>");
                        if (group != data['dataitem'][a]['id_product']) {
                            i++;
                            j = 0;
                            cols += '<tr class="no tr' + i + '"><td style="text-align:center;">' + no + '<input readonly type="hidden" id="baris' + i + '" name="baris' + i + '" value="' + no + '"></td>';
                            cols += '<td><input readonly class="form-control input-sm" type="text" id="iproduct' + i + '" name="iproduct[]" value="' + iproduct + '"><input readonly type="hidden" id="idproduct' + i + '" name="idproduct[]" value="' + idproduct + '"> <input readonly type="hidden" id="idproductwip' + i + '" name="idproductwip[]" value="' + idproductwip + '"> <input type="hidden" readonly id="idmarker' + i + '" class="form-control" name="idmarker[]" value="' + idmarker + '"></td>';
                            cols += '<td colspan="4"><input readonly class="form-control input-sm" type="text" id="eproduct' + i + '" name="eproduct' + i + '" value="' + eproduct + '"></td>';
                            cols += '<td><input readonly class="form-control input-sm text-right" type="text" id="nquantity' + i + '" name="nquantity[]" value="' + nquantity + '"></td>';
                            cols += '<td><input class="form-control input-sm inputitem text-right" type="text" id="nquantitymasuk' + i + '" name="nquantitymasuk[]" value="0" oninput="berhitung(' + i + ')" autocomplete="off" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\'  onkeyup="validasi(' + i + ')"></td>';
                            cols += '<td colspan="3"><input class="form-control input-sm" type="text" id="edesc' + i + '" name="edesc[]" value="" placeholder="Isi keterangan jika ada!"></td></tr>';
                            cols += `<tr class="table-active tr_second${i}">
                                    <td class="text-center"><i class="fa fa-hashtag fa-lg"></i></a></td>
                                    <td colspan="5"><b>Bundling Produk</b></td>
                                    <th class="text-center" width="8%;">Quantity Kirim</th>
                                    <th class="text-center" width="8%;">Quantity Terima</th>
                                    <th colspan="3" class="text-center"></th>
                                </tr>`;
                        }
                        let k = 0;
                        for (let x = 0; x < data['jmlbundling']; x++) {
                            if (group != data['dataitem'][a]['id_product'] && data['dataitem'][a]['id_product'] == data['databundling'][x]['id_product']) {
                                cols += `
                                <tr class='no tr_bundling${i}'>
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-success" aria-hidden="true"></i></td>
                                    <td colspan="5">
                                        <input type="hidden" name="id_product_in_bundling[]" id="id_product_in_bundling${i}${k}" value="${data['dataitem'][a]['id_product']}">
                                        <input type="hidden" name="id_product_bundling[]" id="id_product_bundling${i}${k}" value="${data['databundling'][x]['id_product_base_bundling']}">
                                        <input type="text" readonly class="form-control input-sm" name="e_product_bundling[]" id="e_product_bundling${i}${k}" value="${data['databundling'][x]['i_product_base_bundling']} - ${data['databundling'][x]['e_product_basename_bundling']} - ${data['databundling'][x]['e_color_name_bundling']} ${data['databundling'][x]['e_size_remark_bundling']}">
                                    </td>
                                    <td><input type="text" id="n_qty_bundle_kirim_${i}_${k}" class="form-control text-right input-sm qty_bundle_kirim${i}" name="n_qty_bundle_kirim[]" readonly value="${nquantity * data['databundling'][x]['n_qty']}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' onkeyup="angkahungkul(this);validasi(${i});berhitung(${i})"></td>
                                    <td><input type="text" id="n_qty_bundle_terima_${i}_${k}" class="form-control text-right input-sm qty_bundle_terima${i}" name="n_qty_bundle_terima[]" readonly value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' onkeyup="angkahungkul(this);validasi(${i});berhitung(${i})"></td>
                                    <td colspan="3"><input type="hidden" name="n_qty_bundle_master[]" class="qty_bundle_master${i}" id="n_qty_bundle_master_${i}_${k}" value="${data['databundling'][x]['n_qty']}"></td>
                                </tr>
                            `;
                                k++;
                            }
                        }
                        if (group != data['dataitem'][a]['id_product']) {
                            if (data['dataitem'][a]['id_material'] != null) {
                                cols += `<tr class="th${i} bold" data-group="${i}">
                                <td rowspan="2" class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                <td rowspan="2">Kode Material</td>
                                <td rowspan="2">Nama Material</td>
                                <td rowspan="2">Satuan</td>
                                <td rowspan="2" class="text-right">Kebutuhan<br>Per PCs</td>
                                <td colspan="3" class="text-center">Qty Kirim</td>
                                <td colspan="3" class="text-center">Qty Terima</td>
                            </tr>
                            <tr class="th${i} bold" data-group="${i}">
                                <td class="text-right">Qty Total</td>
                                <td class="text-right">Qty Rusak</td>
                                <td class="text-right">Qty Bagus</td>
                                <td class="text-right">Qty Total</td>
                                <td class="text-right">Qty Rusak</td>
                                <td class="text-right">Qty Bagus</td>
                            </tr>`;
                            }
                        }
                        group = data['dataitem'][a]['id_product'];

                        if (data['dataitem'][a]['id_material'] != null) {
                            cols += `<tr class="td${i}" data-group="${i}">
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td>${data['dataitem'][a]['i_material']}</td>
                                    <td>${data['dataitem'][a]['e_material_name']}</td>
                                    <td>${data['dataitem'][a]['e_satuan_name']}</td>
                                    <td class="text-right"><span id="n_kebutuhan_perpcs${i}_${j}">${data['dataitem'][a]['n_kebutuhan']}</span></td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" value="${parseFloat(data['dataitem'][a]['n_quantity_total']).trimZero()}" readonly id="n_quantity_total${i}_${j}" name="n_quantity_total[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" autocomplete="off" value="${data['dataitem'][a]['n_quantity_rusak']}" id="n_quantity_rusak${i}_${j}" name="n_quantity_rusak[]" readonly></td>
                                    <td class="text-right">
                                        <input type="hidden" value="${data['dataitem'][a]['id_product']}" readonly id="id_product${i}_${j}" name="id_product[]">
                                        <input type="hidden" value="${data['dataitem'][a]['id_product_wip']}" readonly id="id_product_wip${i}_${j}" name="id_product_wip[]">
                                        <input type="hidden" value="${data['dataitem'][a]['id_material']}" readonly id="id_material${i}_${j}" name="id_material[]">
                                        <input type="hidden" value="${data['dataitem'][a]['v_gelar']}" readonly id="v_gelar${i}_${j}" name="v_gelar[]">
                                        <input type="hidden" value="${data['dataitem'][a]['v_set']}" readonly id="v_set${i}_${j}" name="v_set[]">
                                        <input type="text" class="form-control input-sm text-right" value="${data['dataitem'][a]['n_quantity_bagus']}" readonly id="n_quantity_bagus${i}_${j}" name="n_quantity_bagus[]">
                                    </td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right n_quantity_terima_total${i}" value="0" readonly id="n_quantity_terima_total${i}_${j}" name="n_quantity_terima_total[]"></td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" autocomplete="off" value="0" onkeyup="angkahungkul(this);berhitung(${i});" onkeypress="angkahungkul(this);berhitung(${i});" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_rusak${i}_${j}" name="n_quantity_terima_rusak[]"></td>
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" autocomplete="off" value="0" onkeyup="angkahungkul(this);berhitung(${i});" onkeypress="angkahungkul(this);berhitung(${i});" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_bagus${i}_${j}" name="n_quantity_terima_bagus[]"></td>
                                </tr>`;
                            /* min="0" step="0.0001"
                            min="0" step="0.0001" */
                            berhitung(i);
                        }
                        j++;
                        // newRow.append(cols);
                        $("#tabledatax").append(cols);
                    }
                }
                max();
                //var a = $('#jml').val();

                function formatSelection(val) {
                    return val.name;
                }

                $("#tabledatax").on("click", ".ibtnDel", function(event) {
                    $(this).closest("tr").remove();
                });

            },
            error: function() {
                alert('Error :)');
            }
        });
    }

    function validasi(i) {
        nquantityma = document.getElementById("nquantity" + i).value;
        nquantitymasuk = document.getElementById("nquantitymasuk" + i).value;
        if (parseFloat(nquantitymasuk) > parseFloat(nquantityma)) {
            swal('Quantity Retur Tidak Boleh Lebih Dari Quantity');
            document.getElementById("nquantitymasuk" + i).value = nquantityma;
            berhitung(i);
        }
    }

    function berhitung(i) {
        var n_quantity_product = parseFloat($('#nquantitymasuk' + i).val());


        if (isNaN(n_quantity_product)) {
            n_quantity_product = 0;
        }

        for (let k = 0; k < $(`#tabledatax .tr_bundling${i}`).length; k++) {
            var n_qty_bundle_master = parseFloat($('#n_qty_bundle_master_' + i + '_' + k).val());
            console.log(n_qty_bundle_master, $(`#tabledatax .tr_bundling${i}`));
            $('#n_qty_bundle_terima_' + i + '_' + k).val(n_quantity_product * n_qty_bundle_master);
        }

        for (let j = 0; j < $(`#tabledatax .td${i}`).length; j++) {
            var n_quantity_terima_total = parseFloat($('#n_quantity_terima_total' + i + '_' + j).val());
            var n_kebutuhan_perpcs = parseFloat($('#n_kebutuhan_perpcs' + i + '_' + j).text());
            var n_quantity_terima_rusak = parseFloat($('#n_quantity_terima_rusak' + i + '_' + j).val());
            if (isNaN(n_quantity_terima_rusak)) {
                n_quantity_terima_rusak = 0;
            }
            if (n_quantity_terima_rusak > n_quantity_terima_total) {
                n_quantity_terima_rusak = n_quantity_terima_total;
                $('#n_quantity_terima_rusak' + i + '_' + j).val(n_quantity_terima_rusak);
            }
            var n_quantity_terima_total = (n_quantity_product * n_kebutuhan_perpcs);
            $('#n_quantity_terima_total' + i + '_' + j).val(n_quantity_terima_total);
            var n_quantity_terima_bagus = (n_quantity_product * n_kebutuhan_perpcs) - n_quantity_terima_rusak;
            $('#n_quantity_terima_bagus' + i + '_' + j).val(n_quantity_terima_bagus);
        }
    }

    function max() {
        $('#ddocument').datepicker('destroy');
        $('#ddocument').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('dreferensi').value,
        });
    }

    $('#ddocument').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('dreferensi').value,
    });

    $("#submit").click(function(event) {
        ada = false;
        if ($('#jml').val() == 0) {
            swal('Isi item minimal 1!');
            return false;
        } else {
            let qty = 0;
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td .inputitem").each(function() {
                    if ($(this).val() != '' || $(this).val() != null) {
                        qty += parseFloat($(this).val());
                    }
                });
            });
            if (qty > 0) {
                return true;
            } else {
                swal('Quantity Tidak Boleh Kosong Atau 0 Semua!');
                return false;
            }
        }
    })
</script>