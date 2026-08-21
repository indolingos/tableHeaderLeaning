<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan2'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus fa-lg mr-2"></i> &nbsp;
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
                        <label class="col-md-4">Bagian Pembuat</label>
                        <label class="col-md-4">Tanggal Dokumen</label>
                        <label class="col-md-4">Nomor Dokumen</label>
                        <div class="col-sm-4">
                            <select name="ibagian" id="ibagian" onchange="number();" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="d_dt" name="d_dt" class="form-control input-sm date" required=""
                                readonly onchange="number();" value="<?php echo date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="text" name="i_dt_id" id="i_dt_id" readonly autocomplete="off"
                                    placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value=""
                                    aria-label="Text input with dropdown button">
                            </div>
                            <?php /*<span class="notekode">Format : (
                                <?= $number; ?>)
                            </span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> */ ?>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Area</label>
                        <label class="col-md-6">Customer</label>
                        <div class="col-sm-6">
                            <select name="i_area" id="i_area" class="form-control select2"
                                onchange="number();clear_table();">
                                <?php if ($area) {
                                    foreach ($area as $row): ?>
                                        <option value="<?= $row->id; ?>"><?= "[" . $row->i_area . "] - " . $row->e_area; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <select name="icustomer" id="icustomer" class="form-control select2" required="">
                            </select>
                            <input type="hidden" id="ecustomer" name="ecustomer" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"
                                onclick="return konfirm();"><i class="fa fa-lg fa-save"></i>&nbsp;&nbsp;Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"><i
                                    class="fa fa-lg fa-plus"></i>&nbsp;&nbsp;Item</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i
                                    class="fa fa-lg fa-arrow-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm"><i
                                    class="fa fa-lg fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Nota</h3>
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
                                        <th style="width: 30%;">No. Nota</th>
                                        <th style="width: 10%;">Tgl. Nota</th>
                                        <th style="width: 10%;">Tgl. Jatuh Tempo</th>
                                        <th class="text-right" width="13%" valign="center">Jumlah</th>
                                        <th class="text-right" width="13%" valign="center">Sisa</th>
                                        <th class="text-center" style="width: 3%;">Act</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right" colspan="5">Total</th>
                                        <th class="text-right"><span id="jumlah"></span><input type="hidden"
                                                class="form-control form-control-sm text-right" name="v_jumlah"
                                                id="v_jumlah" value="0" readonly></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                                <input type="hidden" name="jml" id="jml" value="0">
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
        $('.select2').select2();
        Calendar('.date', 0, 999, <?= date_closing($folder) ?>);
        number();

        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#addrow").attr("disabled", true);
            $("#send").attr("disabled", false);
        }); */

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        /*----------  GANTI AREA ----------*/
        $('#i_area').change(function(event) {
            $('#icustomer').html('');
            $('#icustomer').val('');
        });

        /*----------  Cari Pelanggan  ----------*/
        $('#icustomer').select2({
            placeholder: 'Pilih Pelanggan',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/customer'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        'iarea': $('#i_area').val()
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
            $("#addrow").attr('hidden', false);
            clear_table();
            $.ajax({
                type: "post",
                data: {
                    'idcustomer': $(this).val()
                },
                url: '<?= base_url($folder . '/cform/getdetailcustomer'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#ecustomer').val(data[0].e_customer_name);
                },
                error: function() {
                    swal('Error :)');
                }
            });
            number();
            /*$("#iarea").select2("val", "1");*/
        });


        /**
         * Tambah Item
         */
        var i = $('#jml').val();
        $("#addrow").on("click", function() {
            //alert("tes");
            i++;
            $("#jml").val(i);
            var no = parseInt($('#tabledatax > tbody tr').length + 1);
            var newRow = $('<tr id="tr' + i + '">');
            var cols = "";
            cols += '<td class="text-center"><spanx id="snum' + i + '">' + no + '</spanx></td>';
            cols += '<td ><select data-nourut="' + i + '" id="i_nota' + i + '" class="form-control input-sm" name="i_nota' + i + '"></select></td>';
            cols += `<td><input type="hidden" name="d_nota_${i}" id="d_nota_${i}" value=""><span class="d_nota_${i}"></span></td>`;
            cols += `<td><input type="hidden" name="d_jatuh_tempo_${i}" id="d_jatuh_tempo_${i}" value=""><span class="d_jatuh_tempo_${i}"></span></td>`;
            cols += `<td class="text-right"><input type="hidden" name="v_nota_${i}" id="v_nota_${i}" value=""><span class="text-right v_nota_${i}"></span></td>`;
            cols += `<td class="text-right"><input type="hidden" class="v_sisa" name="v_sisa_${i}" id="v_sisa_${i}" value=""><span class="text-right v_sisa_${i}"></span></td>`;
            cols += '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';
            cols += `</tr>`;
            newRow.append(cols);
            $("#tabledatax").append(newRow);
            $('#i_nota' + i).select2({
                placeholder: 'Cari Nota',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/nota2/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            i_area: $('#i_area').val(),
                            icustomer: $('#icustomer').val(),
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
                 * Cek Nota apakah Sudah Ada
                 */
                var z = $(this).data('nourut');
                var ada = true;
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ($(this).val() != null) {
                        if ((($(this).val()) == $('#i_nota' + x).val()) && (z != x)) {
                            swal("Nota tersebut sudah ada !!!!!");
                            ada = false;
                            break;
                        }
                    }
                }
                if (!ada) {
                    $(this).val('');
                    $(this).html('');
                } else {
                    $.ajax({
                        type: "post",
                        data: {
                            'id': $(this).val(),
                        },
                        url: '<?= base_url($folder . '/cform/detailnota'); ?>',
                        dataType: "json",
                        success: function(data) {
                            $('#d_nota_' + z).val(data['detail'][0]['d_nota']);
                            $('.d_nota_' + z).text(data['detail'][0]['d_document']);
                            $('#d_jatuh_tempo_' + z).val(data['detail'][0]['d_jatuh_tempo']);
                            $('.d_jatuh_tempo_' + z).text(data['detail'][0]['d_jatuh_tempo']);
                            $('#v_nota_' + z).val(data['detail'][0]['v_bersih']);
                            $('.v_nota_' + z).text(formatcemua(data['detail'][0]['v_bersih']));
                            $('#v_sisa_' + z).val(data['detail'][0]['v_sisa']);
                            $('.v_sisa_' + z).text(formatcemua(data['detail'][0]['v_sisa']));
                            hetang()

                        },
                        error: function() {
                            swal('Data kosong : (');
                        }
                    });
                }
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
                $("#i_dt_id").attr("readonly", false);
            } else {
                $("#i_dt_id").attr("readonly", true);
                $("#ada").attr("hidden", true);
                number();
            }
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function del() {
        obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
        hetang();
    }

    //new script
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_dt').val(),
                'ibagian': $('#ibagian').val(),
                'i_area': $('#i_area').val(),
            },
            url: '<?= base_url($folder . '/cform/number2'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_dt_id').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function getstok(id) {
        var idproduct = $('#idproduct' + id).val();
        $.ajax({
            type: "post",
            data: {
                'idproduct': idproduct,
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/getstok'); ?>',
            dataType: "json",
            success: function(data) {
                //console.log(data.saldo_akhir);
                $('#stok' + id).val(data.saldo_akhir);
            },
            error: function() {
                swal('Error :)');
            }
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
                        swal('Nota tidak boleh kosong!');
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

    function clear_table() {
        $("#tabledatax > tbody").remove();
        $("#jml").val(0);
    }

    function hetang() {
        let v_sisa = 0;
        $("#tabledatax tbody tr td .v_sisa").each(function() {
            let nilai = parseFloat(formatulang($(this).val()));
            if (isNaN(nilai)) {
                nilai = 0;
            }
            v_sisa += nilai;
        });
        $('#jumlah').text(formatcemua(v_sisa));
        $('#v_jumlah').val(v_sisa);
    }
</script>