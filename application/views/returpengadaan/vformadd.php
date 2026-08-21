<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Pengirim</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="idocument" id="iretur" readonly="" autocomplete="off" placeholder="SJ-2010-000001" class="form-control input-sm" value="<?= $number; ?>" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <?php /*<span class="notekode">Format : (<?= $number;?>)</span><br>
                            <span class="notekode" hidden="true"><b> * No. Sudah Ada!</b></span>*/ ?>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" value="<?php echo date("d-m-Y"); ?>" required="" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2">
                                <!-- <?php if ($tujuan) {
                                            foreach ($tujuan as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                    <?php endforeach;
                                        } ?> -->
                                <?php if ($tujuan) {
                                    $group = "";
                                    foreach ($tujuan as $row) : ?>
                                        <?php if ($group != $row->name) { ?>
                                            </optgroup>
                                            <optgroup label="<?= strtoupper(str_replace(".", "", $row->name)); ?>">
                                            <?php }
                                        $group = $row->name;
                                            ?>
                                            <option value="<?= "$row->id_company|$row->i_bagian"; ?>">
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-3">Tanggal Referensi</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="ireff" id="ireff" class="form-control select2" onchange="getdataitem(this.value);">
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="" required="" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi keterangan jika ada!"></textarea>
                        </div>
                    </div>
                    <?php /** testing rfid support */ ?>
                    <?php if ($is_rfid) { ?>

                        <div class="row">
                            <div class="col-sm-3">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/','#main'); return false;"><i class="ti-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" disabled="true" id="send" onclick="changestatus('<?= $folder; ?>',$('#id').val(),'2');" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" disabled="true" id="send-rfid" onclick="changestatus('<?= $folder; ?>',$('#id').val(),'2');" class="btn btn-warning btn-block btn-sm mr-2"><i class="fa fa-qrcode mr-2"></i>Send (RFID)</button>
                            </div>
                        </div>

                    <?php } else { ?>

                        <div class="row">
                            <div class="col-sm-4">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/','#main'); return false;"><i class="ti-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" disabled="true" id="send" onclick="changestatus('<?= $folder; ?>',$('#id').val(),'2');" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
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
            <table id="tabledatax" class="table color-table success-table table-bordered class" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th width="8%;">Kode Barang</th>
                        <th width="24%;">Nama Barang</th>
                        <th width="8%;">Warna</th>
                        <th width="8%;">Size</th>
                        <th colspan="2" class="text-right" width="8%">Qty<br />Retur</th>
                        <!-- <th class="text-right" width="10%">Qty Sisa Retur</th> -->
                        <th colspan="2" class="text-right" width="8%">Qty<br />Terima</th>
                        <th colspan="2" class="text-center">Keterangan</th>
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
        /**
         * Tidak boleh lebih dari hari ini, dan maksimal mundur 1830 hari (5 tahun) dari hari ini
         */
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);

        // $('#iretur').mask('SS-0000-000000S');
        //memanggil function untuk penomoran dokumen
        number();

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
                        ipengirim: $('#itujuan').val(),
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

    $("#iretur").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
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
                $('#iretur').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    //menyesuaikan periode di running number sesuai dengan tanggal dokumen
    $("#ddocument").change(function() {
        number()
    });

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#iretur").attr("readonly", false);
        } else {
            $("#iretur").attr("readonly", true);
        }
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "','" . $dto; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("disabled", false);
        $("#send-rfid").attr("disabled", false);
    }); */

    function getdataitem(ireff) {
        var idreff = $('#ireff').val();
        if (idreff == '' || idreff == null) {
            //alert("A");
            $("#tabledatax tr:gt(0)").remove();
            $("#jml").val(0);
        } else {
            $.ajax({
                type: "post",
                data: {
                    'idreff': idreff,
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
                            // var idproduct = data['dataitem'][a]['id_product_wip'];
                            var cols = "";
                            if (group != data['dataitem'][a]['id_product']) {
                                i++;
                                j = 0;
                                cols += '<tr class="no tr' + i + '"><td class="text-center">' + i + '</td>';
                                cols += '<td><input type="hidden" name="idproductwip[]" id="idproductwip' + i + '" value="' + data['dataitem'][a]['id_product_wip'] + '"> <input type="hidden" readonly id="idmarker' + i + '" class="form-control" name="idmarker[]" value="' + data['dataitem'][a]['id_marker'] + '">';
                                /* cols += '<input type="hidden" class="idmaterial" name="idmaterial[]" id="idmaterial'+i+'" value="'+data['dataitem'][a]['id_material']+'">'; */
                                cols += '<input class="form-control input-sm" readonly type="text" value="' + data['dataitem'][a]['i_product_wip'] + '"></td>';
                                cols += '<td><input class="form-control input-sm" readonly type="text" value="' + data['dataitem'][a]['e_product_wipname'] + '"></td>';
                                cols += '<td><input class="form-control input-sm" readonly type="text" value="' + data['dataitem'][a]['e_color_name'] + '"></td>';
                                cols += '<td><input class="form-control input-sm" readonly type="text" value="' + data['dataitem'][a]['e_size_name'] + '"></td>';
                                cols += '<td colspan="2"><input class="form-control qty input-sm text-right" autocomplete="off" type="text"  id="nquantitywipkeluar' + i + '" name="nquantitywipkeluar[]" value="' + data['dataitem'][a]['n_quantity_wip'] + '" readonly onkeyup="angkahungkul(this);"></td>';
                                cols += '<td hidden><input class="form-control qty input-sm text-right" autocomplete="off" type="text"  id="nquantitywipsisa' + i + '" name="nquantitywipsisa[]" value="' + data['dataitem'][a]['n_quantity_wip_sisa'] + '" readonly onkeyup="angkahungkul(this);"></td>';
                                cols += '<td colspan="2"><input class="form-control qty input-sm text-right inputitem" autocomplete="off" type="text" id="nquantitywipmasuk' + i + '" name="nquantitywipmasuk[]" oninput="berhitung(' + i + ')" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="' + data['dataitem'][a]['n_quantity_wip_sisa'] + '" onkeyup="ceksaldo(' + i + ');"></td>';
                                cols += '<td colspan="2"><input class="form-control input-sm" type="text" name="edesc[]" id="edesc' + i + '" value="" placeholder="Isi keterangan jika ada!"></td></tr>';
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
                                    <td class="text-right"><input type="text" class="form-control input-sm text-right" value="0" readonly id="n_quantity_terima_total${i}_${j}" name="n_quantity_terima_total[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" step="0.0001" autocomplete="off" value="0" onkeyup="berhitung(${i});" onkeypress="berhitung(${i});" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_rusak${i}_${j}" name="n_quantity_terima_rusak[]"></td>
                                    <td class="text-right"><input type="number" class="form-control input-sm text-right" min="0" step="0.0001" autocomplete="off" value="0" onkeyup="berhitung(${i});" onkeypress="berhitung(${i});" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" id="n_quantity_terima_bagus${i}_${j}" name="n_quantity_terima_bagus[]"></td>
                                </tr>`;
                                berhitung(i);
                            }
                            j++;
                            // newRow.append(cols);
                            $("#tabledatax").append(cols);
                        }
                    }
                    max_tgl();
                },
                error: function() {
                    alert('Error :)');
                }
            });
        }
    }

    function berhitung(i) {
        var n_quantity_product = parseFloat($('#nquantitywipmasuk' + i).val());

        if (isNaN(n_quantity_product)) {
            n_quantity_product = 0;
        }

        for (let j = 0; j < $(`#tabledatax .td${i}`).length; j++) {
            console.log('bagong', i)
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

    function ceksaldo(i) {
        //alert(i);
        if (parseFloat($('#nquantitywipmasuk' + i).val()) > parseFloat($('#nquantitywipsisa' + i).val())) {
            swal('Quantity tidak boleh lebih dari Quantity Sisa Retur!!!');
            $('#nquantitywipmasuk' + i).val($('#nquantitywipsisa' + i).val());
        }
        if (parseFloat($('#nquantitymaterialmasuk' + i).val()) > parseFloat($('#nquantitymaterialsisa' + i).val())) {
            swal('Quantity tidak boleh lebih dari Quantity Sisa Retur!!!');
            $('#nquantitymaterialmasuk' + i).val($('#nquantitymaterialsisa' + i).val());
        }
        if (parseFloat($('#nquantitywipmasuk' + i).val()) == '0') {
            swal('Quantity Tidak Boleh 0 atau Kosong');
            $("#nquantitywipmasuk" + i).val($('#nquantitywipsisa' + i).val());
        }
        if (parseFloat($('#nquantitymaterialmasuk' + i).val()) == '0') {
            swal('Quantity Tidak Boleh 0 atau Kosong');
            $("#nquantitymaterialmasuk" + i).val($('#nquantitymaterialsisa' + i).val());
        }
    }

    function max_tgl(val) {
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
</script>