<!-- <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-4">Area</label>
                            <div class="col-sm-3">
                                <select name="ibagian" required="" id="ibagian" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->id; ?>">
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id">
                                    <input type="text" name="isjp" id="isjp" required="" readonly="" autocomplete="off" placeholder="<?= $number; ?>" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                    <!-- <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                    </span> -->
                                </div>
                                <?/*<span class="notekode">Format : (<?= $number; ?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>*/ ?>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="ddocument" required="" name="ddocument" class="form-control input-sm date" value="<?= date("d-m-Y"); ?>" readonly>
                            </div>
                            <div class="col-sm-4">
                                <input type="text" id="earea" name="earea" class="form-control input-sm" value="<?= $data->e_area ?>" readonly>
                                <input type="hidden" id="iarea" name="iarea" class="form-control input-sm" value="<?= $data->id_area ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Nomor Referensi</label>
                            <label class="col-md-2">Tanggal Referensi</label>
                            <label class="col-md-3">Bagian Penerima</label>
                            <label class="col-md-4">Keterangan</label>
                            <div class="col-sm-3">
                                <input type="text" id="idokreferensi" name="idokreferensi" class="form-control input-sm" value="<?= $data->i_document ?>" readonly>
                                <input type="hidden" id="ireferensi" name="ireferensi" class="form-control input-sm" value="<?= $data->id ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_document ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly name="ibagianreceive" id="ibagianreceive" class="form-control input-sm" value="<?= $data->e_bagian_name ?>">
                            </div>
                            <div class="col-sm-4">
                                <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi Keterangan Jika Ada!"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Total Harga</label>
                                <input type="text" readonly name="totalharga" id="totalharga" class="form-control input-sm" value="">
                            </div>
                            <div class="col-sm-3">
                                <label>Total Harga Terima</label>
                                <input type="text" readonly name="totalhargareceive" id="totalhargareceive" class="form-control input-sm" value="0">
                            </div>
                        </div>

                        <?php /** Testing RFID support */ ?>
                        <?php if ($is_rfid) { ?>
                            <div class="form-group row">
                                <div class="col-sm-offset-5 col-sm-10">
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                    <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                                    <button type="button" id="send-rfid" hidden="true" class="btn btn-warning btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send (RFID)</button>
                                </div>
                            </div>

                        <?php } else { ?>
                            <div class="form-group row">
                                <div class="col-sm-offset-5 col-sm-10">
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                    <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                                </div>
                            </div>

                        <?php } ?>

                        <div class="col-md-12">
                            <div class="form-group">
                                <span class="notekode"><b>Note : </b></span><br>
                                <span class="notekode">* Tanggal Dokument tidak boleh lebih kecil dari tanggal Referensi.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-5">
                <h3 class="box-title m-b-0">Detail Barang</h3>
                <div class="m-b-0">
                </div>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center" width="8%;">Kode</th>
                                <th class="text-center" width="20%;">Nama Barang</th>
                                <th class="text-center" width="8%;">Warna</th>
                                <th class="text-center" width="8%;">Size</th>
                                <th class="text-right" width="8%;">Jml Acc</th>
                                <th class="text-right" width="8%;">Jml Stock</th>
                                <th class="text-right" width="8%;">Sisa SPMB</th>
                                <th class="text-right" width="8%;">Jml Kirim</th>
                                <th class="text-center" width="20%;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($datadetail->num_rows() > 0) {
                                foreach ($datadetail->result() as $key) {
                                    $i++; ?>
                                    <tr class="tr<?= $i; ?>">
                                        <td class="text-center no">
                                            <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                        </td>
                                        <td colspan="4">
                                            <input type="hidden" readonly name="idproduct[]" id="idproduct<?= $i ?>" data-i="<?= $i ?>" class="form-control input-sm product" value="<?= $key->id_product ?>">
                                            <input type="text" readonly name="iproduct[]" id="iproduct<?= $i ?>" class="form-control input-sm" value="<?= $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?>">
                                        </td>
                                        <td>
                                            <input type="text" id="ndelivref<?= $i; ?>" readonly class="form-control text-right input-sm inputitem" autocomplete="off" name="ndelivref[]" value="<?= $key->n_acc; ?>" onkeyup="angkahungkul(this);">
                                            <input type="hidden" name="vprice[]" id="vprice<?= $i ?>" value="<?= number_format($key->v_price); ?>">
                                        </td>
                                        <td><input type="text" id="n_saldo_akhir<?= $i; ?>" readonly class="form-control text-right input-sm inputitem" autocomplete="off" name="n_saldo_akhir[]" value="<?= $key->n_saldo_akhir ?>"></td>
                                        <td><input type="text" id="sisa_deliver<?= $i; ?>" readonly class="form-control text-right input-sm inputitem" autocomplete="off" name="sisa_deliver[]" value="<?= $key->sisa_deliver ?>"></td>
                                        <td>
                                            <input type="text" class="form-control input-sm text-right" name="ndeliver[]" id="ndeliver<?= $i ?>" value="0" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="angkahungkul(this);cek2(this, <?= $i ?>)" />
                                            <input type="hidden" class="form-control input-sm text-right" name="nsisa[]" id="nsisa<?= $i ?>" value="<?= $key->n_sisa ?>" />
                                        </td>
                                        <td><input type="text" readonly class="form-control input-sm" name="eremarkitem[]" id="eremarkitem<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>"></td>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>
    <input type="hidden" name="jml" id="jml" value="<?= $i ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {
        // $('#isjp').mask('SS-0000-000000S');
        $('.select2').select2();

        showCalendar3('.date', 0, 0, <?= date_closing($folder) ?>);
        let d_doc = "<?= ($data->d_document ? date('Y-m-d', strtotime($data->d_document)) : '') ?>";
        let dateObj = new Date(d_doc);
        let minDate = dateObj;

        $('#ddocument').datepicker('destroy').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            startDate: minDate,
            endDate: today,
        });

        number();
        hitungTotalHarga();
    });

    function cek2(e, i) {
        /*if(parseInt($(e).val()) > parseInt($(`#ndelivref${i}`).val()) || parseInt($(e).val()) > parseInt($(`#n_saldo_akhir${i}`).val()) || parseInt($(e).val()) > parseInt($(`#nsisa${i}`).val())) {
            swal('Maaf :(','Jml Kirim '+$('#iproduct'+i).val()+' Tidak Boleh lebih dari Quantity Acc : '+$('#ndelivref'+i).val()+' dan Saldo Akhir : '+ $(`#n_saldo_akhir${i}`).val() +' dan Quantity Sisa : '+ $(`#nsisa${i}`).val() +' !','error');
            $(e).val((parseInt($(`#ndelivref${i}`).val()) > parseInt($(`#n_saldo_akhir${i}`).val())) ? $(`#n_saldo_akhir${i}`).val() : $(`#nsisa${i}`).val());
        }*/
        let ndeliver = parseInt($(e).val());
        let ndelivref = parseInt($(`#ndelivref${i}`).val());
        let n_saldo_akhir = parseInt($(`#n_saldo_akhir${i}`).val());
        let nsisa = parseInt($(`#nsisa${i}`).val());
        let sisa_deliver = parseInt($(`#sisa_deliver${i}`).val());

        if (ndeliver > ndelivref || ndeliver > n_saldo_akhir || ndeliver > nsisa || ndeliver > sisa_deliver) {
            swal('Maaf :(', 'Jml Kirim ' + $('#iproduct' + i).val() + ' Tidak Boleh lebih dari Quantity Acc : ' + ndelivref + ' , Saldo Akhir : ' + n_saldo_akhir + ' , dan Sisa SPMB : ' + sisa_deliver + ' !', 'error');

            let maxValue = Math.min(ndelivref, n_saldo_akhir, nsisa, sisa_deliver);
            $(e).val(maxValue);
        }
        hitungTotalHarga();
    }

    function hitungTotalHarga() {
        let rows = $(`#tabledatax tbody tr`);
        let total = 0;
        rows.each((i, e) => {
            let qty = parseFloat($(e).find('input[name*="ndeliver"]').val());
            let harga = parseFloat(formatulang($(e).find('input[name*="vprice"]').val()));

            let subtotal = qty * harga;

            total += subtotal;
        });
        console.log(total)
        $(`#totalharga`).val(formatcemua(total));
    }

    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    $('#ibagian').on('change', function() {
        getStock($(this).val());
        // $('#ireferensi').html('');
    });

    function getStock(valBagian) {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'id': $('#ireferensi').val(),
                'ibagian': valBagian,
            },
            url: '<?= base_url($folder . '/cform/getstok'); ?>',
            dataType: "json",
            success: function(data) {
                $(`.product`).each(function(i, e) {
                    let index = $(e).data('i');
                    for (let a = 0; a < data.length; a++) {
                        if (data[a].id_product == $(e).val()) {
                            $(`#n_saldo_akhir${index}`).val(data[a].n_saldo_akhir);
                        }
                    }
                })
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    $("#isjp").keyup(function() {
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

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#isjp").attr("readonly", false);
        } else {
            $("#isjp").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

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
                $('#isjp').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
    });*/

    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "','" . $dto; ?>');
    });

    $("#ireferensi").change(function() {
        $("#ireferensi").val($(this).val());
        $("#tabledatax tbody tr").remove();
        $("#jml").val(0);
        $.ajax({
            type: "post",
            data: {
                'id': $(this).val(),
                'd_document': $('#ddocument').val(),
                'i_customer': $('#icustomer').val(),
            },
            url: '<?= base_url($folder . '/cform/getdetailrefeks'); ?>',
            dataType: "json",
            success: function(data) {
                var dreferensi = data['head']['d_document'];
                var ncustop = data['head']['n_customer_toplength'];
                $('#dreferensi').val(dreferensi);
                $('#ncustop').val(ncustop);
                $('#idharga').val(data['head']['id_harga_kode']);
                $('#ecustomer').val(data['head']['e_customer_name']);
                $('#tabledatax').attr('hidden', false);
                $('#jml').val(data['detail'].length);
                for (let a = 0; a < data['detail'].length; a++) {
                    var no = $('#tabledatax tbody tr').length + 1;
                    var cols = "";
                    var newRow = $("<tr>");
                    cols += '<td style="text-align: center">' + no + '</td>';
                    cols += '<td style="text-align: center"><input hidden readonly id="idproduct' + no + '" name="idproduct[]" value="' + data['detail'][a]['id_product'] + '"><input class="form-control input-sm" readonly id="iproduct' + no + '" name="iproduct' + no + '" value="' + data['detail'][a]['i_product_base'] + '"></td>';
                    cols += '<td><input type="text" class="form-control input-sm" id="eproduct' + no + '" name="eproduct' + no + '" value="' + data['detail'][a]['e_product_basename'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control input-sm" id="ecolor' + no + '" name="ecolor' + no + '" value="' + data['detail'][a]['e_color_name'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control input-sm" id="e_size_remark' + no + '" name="e_size_remark' + no + '" value="' + data['detail'][a]['e_size_remark'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="fc' + no + '" name="fc' + no + '" value="' + data['detail'][a]['n_quantity_fc'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="nsaldo' + no + '" name="nsaldo' + no + '" value="' + data['detail'][a]['n_stock'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="nsaldo_outstanding' + no + '" name="nsaldo_outstanding' + no + '" value="' + data['detail'][a]['n_stock_outstanding'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="nquantityspb' + no + '" name="nquantityspb[]" value="' + data['detail'][a]['n_quantity'] + '" readonly></td>';
                    cols += '<td hidden><input class="form-control text-right input-sm" readonly id="sisa' + no + '" name="sisa[]" value="' + data['detail'][a]['n_quantity_sisa'] + '"></td>';
                    cols += '<td><input class="form-control text-right input-sm inputitem" autocomplete="off" id="nquantity' + no + '" name="nquantity[]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="' + data['detail'][a]['n_do'] + '" onkeyup="ceksaldo(' + no + '); angkahungkul(this);"></td>';
                    cols += '<td><input class="form-control input-sm" id="edesc' + no + '" placeholder="Isi Keterangan Jika Ada!" name="edesc[]" value=""></td>';
                    cols += '<input type = "hidden" name="vprice[]" value="' + data['detail'][a]['v_price'] + '">';
                    cols += '<input type = "hidden" name="ndiskon1[]" value="' + data['detail'][a]['n_diskon1'] + '">';
                    cols += '<input type = "hidden" name="ndiskon2[]" value="' + data['detail'][a]['n_diskon2'] + '">';
                    cols += '<input type = "hidden" name="ndiskon3[]" value="' + data['detail'][a]['n_diskon3'] + '">';
                    cols += '<input type = "hidden" name="vdiskonplus[]" value="' + data['detail'][a]['v_diskon_tambahan'] + '">';
                    newRow.append(cols);
                    $("#tabledatax").append(newRow);
                }
                maxi();
            },
            error: function() {
                swal('Data kosong :)');
            }
        });
    });

    function ceksaldo(i) {
        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#sisa' + i).val())) {
            swal('Maaf :(', 'Quantity Pemenuhan = ' + $('#nquantity' + i).val() + ' tidak boleh lebih dari Quantity Permintaan = ' + $('#sisa' + i).val() + '!!!', 'error');
            set_qty(i);
        } else {
            if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#nsaldo' + i).val())) {
                swal('Maaf :(', 'Quantity Pemenuhan = ' + $('#nquantity' + i).val() + ' tidak boleh lebih dari Quantity Saldo = ' + $('#nsaldo' + i).val() + '!!!', 'error');
                set_qty(i);
            }
        }
    }

    function set_qty(i) {
        if (parseFloat($('#nsaldo' + i).val()) >= parseFloat($('#sisa' + i).val())) {
            $('#nquantity' + i).val($('#sisa' + i).val());
        } else if (parseFloat($('#nsaldo' + i).val()) < parseFloat($('#sisa' + i).val())) {
            $('#nquantity' + i).val($('#nsaldo' + i).val());
        } else {
            $('#nquantity' + i).val(0);
        }
    }

    function maxi() {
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

    $("#submitx").click(function(event) {
        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#iarea').val() != '' || $('#iarea').val() != null) && ($('#ireferensi').val() != '' || $('#ireferensi').val() != null)) {
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
                $("#tabledatax tbody tr").each(function() {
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
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    });

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function(event) {
        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#iarea').val() != '' || $('#iarea').val() != null) && ($('#ireferensi').val() != '' || $('#ireferensi').val() != null)) {
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
                /* $("#tabledatax tbody tr").each(function() {
                    $(this).find("td .inputitem").each(function() {
                        if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                            swal('Maaf :(', 'Quantity Tidak Boleh Kosong Atau 0!', 'error');
                            ada = true;
                        }
                    });
                });
                if (!ada) { */
                swal({
                    title: "Simpan Data Ini?",
                    text: "Anda Dapat Membatalkannya Nanti",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonColor: 'LightSeaGreen',
                    confirmButtonText: "Ya, Simpan!",
                    closeOnConfirm: false
                }, function() {
                    $.ajax({
                        type: "POST",
                        data: $("form").serialize(),
                        url: '<?= base_url($folder . '/cform/simpan/'); ?>',
                        dataType: "json",
                        success: function(data) {
                            if (data.sukses == true) {
                                $('#id').val(data.id);
                                swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Disimpan :)", "success");
                                $("input").attr("disabled", true);
                                $("select").attr("disabled", true);
                                $("#submit").attr("disabled", true);
                                $("#addrow").attr("disabled", true);
                                $("#send").attr("hidden", false);
                                $("#send-rfid").attr("hidden", false);
                            } else if (data.sukses == 'ada') {
                                swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                            } else {
                                swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Disimpan :(", "error");
                            }
                        },
                        error: function() {
                            swal("Maaf", "Data Gagal Disimpan :(", "error");
                        }
                    });
                });
                /* } else {
                    return false;
                } */
            }
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    });
</script>