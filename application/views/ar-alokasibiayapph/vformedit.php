<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r,
    .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before,
    #button-10 .knobs:after,
    #button-10 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-10 .knobs:before {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-10 .knobs:after {
        content: 'Penjualan';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus mr-2"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Tanggal Bukti Potong</label>
                            <label class="col-md-3">Jenis</label>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->i_alokasi ?>">
                                    <input type="hidden" name="i_alokasi_id_old" id="i_alokasi_id_old" value="<?= $data->i_alokasi_id ?>">
                                    <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian ?>">
                                    <input type="text" name="i_alokasi_id" id="i_alokasi_id" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $data->i_alokasi_id; ?>" value="<?= $data->i_alokasi_id ?>" maxlength="25" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                </div>
                                <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="d_alokasi" name="d_alokasi" class="form-control input-sm date" required="" readonly value="<?= $data->d_alokasi; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="d_bukti_potong" name="d_bukti_potong" class="form-control input-sm date" required="" readonly value="<?= $data->d_bukti_potong; ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="toggle-button-cover">
                                    <div class="button-cover">
                                        <div class="button b2" id="button-10">
                                            <input type="checkbox" class="checkbox" name="f_jenis_alokasi" <?= $data->f_jenis_alokasi == 't' ? 'checked' : '' ?> id="f_jenis_alokasi">
                                            <div class="knobs">
                                                <span>Pembelian</span>
                                            </div>
                                            <div class="layer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3 label-supplier-customer">Supplier</label>
                            <label class="col-md-3">Nomor Bukti</label>
                            <label class="col-md-2">Jumlah Bukti Potong</label>
                            <label class="col-md-2">Jumlah Bayar
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                    class="btn btn-default"
                                    data-container="body"
                                    data-toggle="popover"
                                    data-placement="bottom"
                                    title="Total Jumlah Biaya PPh">
                                </i>
                            </label>
                            <label class="col-md-2">Sisa Bukti Potong
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                    class="btn btn-default"
                                    data-container="body"
                                    data-toggle="popover"
                                    data-placement="bottom"
                                    title="Jumlah Bukti Potong - Jumlah Bayar">
                                </i>
                            </label>
                            <div class="col-sm-3">
                                <select name="id_supplier_customer" id="id_supplier_customer" class="form-control select2" required="">
                                    <option value="<?= $data->id_supplier_customer ?>" selected><?= $data->e_supplier_customer_name ?></option>
                                </select>
                                <input type="hidden" name="e_table_name" id="e_table_name" value="<?= $data->e_table_name ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="i_bukti" name="i_bukti" class="form-control input-sm" required="" value="<?= $data->i_bukti ?>">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="v_bukti_potong" name="v_bukti_potong" class="form-control input-sm" required="" oninput="angkahungkul(this);reformat(this);hitung();" value="<?= number_format($data->v_bukti_potong) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="v_bayar" name="v_bayar" class="form-control input-sm" required="" readonly oninput="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_bayar) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="v_sisa" name="v_sisa" class="form-control input-sm" required="" readonly oninput="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_sisa) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <label>Keterangan</label>
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-3">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2"></i>Delete</button>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col-sm-6">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                </div>
                                <div class="col-sm-6">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="white-box" id="detail">
        <div class="col-sm-12">
            <h3 class="box-title m-b-0">Detail Nota</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%">No</th>
                            <th class="text-center" width="20%;">No Nota</th>
                            <th class="text-center" width="10%;">Tgl Nota</th>
                            <th class="text-center">Nilai Nota</th>
                            <th class="text-center">Biaya PPh
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                    class="btn btn-default"
                                    data-container="body"
                                    data-toggle="popover"
                                    data-placement="bottom"
                                    title="(Nota DPP*Tarif)/100">
                                </i>
                            </th>
                            <th class="text-center">Sisa Nota
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                    class="btn btn-default"
                                    data-container="body"
                                    data-toggle="popover"
                                    data-placement="bottom"
                                    title="Sisa Nota - Biaya PPh">
                                </i>
                            </th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center" width="3%"><a href="#" id="addrow" class="text-white btn btn-circle btn-warning rounded-circle px-2"><i class="ti-plus"></i></a></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datadetail->result() as $key => $row) { ?>
                            <tr class='tr<?= $key ?>'>
                                <td class="text-center no">
                                    <spanx id="snum<?= $key ?>"><?= $key + 1 ?></spanx>
                                </td>
                                <td><select data-nourut="<?= $key ?>" id="idnota<?= $key ?>" class="form-control input-sm" name="items[<?= $key ?>][idnota]">
                                        <option value="<?= $row->id_nota ?>" selected><?= $row->i_document . ' - ' . $row->d_nota ?></option>
                                    </select><input type="hidden" name="items[<?= $key ?>][etablename]" id="etablename<?= $key ?>" value="<?= $row->e_table_name ?>"></td>
                                <td><input type="text" id="dnota<?= $key ?>" class="form-control text-right input-sm" autocomplete="off" name="items[<?= $key ?>][dnota]" readonly value="<?= $row->d_nota ?>"></td>
                                <td><input type="text" id="vnotanetto<?= $key ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[<?= $key ?>][vnotanetto]" readonly value="<?= number_format($row->v_jumlah) ?>"></td>
                                <td><input type="text" id="vbiayapph<?= $key ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[<?= $key ?>][vbiayapph]" readonly value="<?= number_format($row->v_biaya_pph, 2) ?>"></td>
                                <td><input type="text" id="vnotasisa<?= $key ?>" class="form-control text-right input-sm" autocomplete="off" name="items[<?= $key ?>][vnotasisa]" readonly value="<?= number_format($row->v_sisa) ?>"></td>
                                <td><input type="text" class="form-control input-sm" name="items[<?= $key ?>][eremark]" id="eremark<?= $key ?>" placeholder="Jika Ada!" value="<?= $row->e_remark ?>" /></td>
                                <td class="text-center"><button data-delete="<?= $key ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $key ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        popover();
        $('.select2').select2();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', null, null, /* <?= date_closing($folder) ?> */ );
        // number();

        for (let i = 0; i <= $(`#jml`).val(); i++) {
            $('#idnota' + i).select2({
                placeholder: 'Cari Nota',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/nota/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            f_jenis_alokasi: $('#f_jenis_alokasi').is(':checked'),
                            id_supplier_customer: $('#id_supplier_customer').val(),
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
            }).on('select2:selecting', function(e) {
                let userdata = e.params.args.data.userdata;
                var z = $(this).data("nourut");
                console.log(userdata, z);
                $("#etablename" + z).val(userdata.e_table_name);
                $("#dnota" + z).val(userdata.d_document);
                $("#vnotanetto" + z).val(formatcemua(userdata.v_nota_netto));
                $("#vbiayapph" + z).val(formatcemua(userdata.v_biaya_pph));
                $("#vnotasisa" + z).val(formatcemua(userdata.v_nota_sisa));
            }).on('change', function(e) {
                var z = $(this).data("nourut");
                var ada = false;
                for (var x = 0; x < parseFloat($("#jml").val()); x++) {
                    if ($(this).val() != null) {
                        if ($(this).val() == $("#idnota" + x).val() && z != x) {
                            // swal(g_maaf, g_exist, "error");
                            swal('Nota sudah ada!!');
                            ada = true;
                            break;
                        }
                    }
                }
                if (ada) {
                    $(this).val("");
                    $(this).html("");
                    $("#etablename" + z).val("");
                    $("#dnota" + z).val("");
                    $("#vnotanetto" + z).val("");
                    $("#vbiayapph" + z).val("");
                    $("#vnotasisa" + z).val("");
                } else {
                    hitung();
                }
            });
        }

        /*----------  Cari Supplier / Customer  ----------*/
        $('#id_supplier_customer').select2({
            // placeholder: 'Pilih Supplier',
            width: '100%',
            ajax: {
                url: '<?= base_url($folder . '/cform/supplier_customer'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        f_jenis_alokasi: $('#f_jenis_alokasi').is(':checked')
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
        }).on('select2:selecting', function(e) {
            let userdata = e.params.args.data.userdata;
            $(`#e_table_name`).val(userdata.e_table_name);
        });

        /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
        $('#d_alokasi').change(function(event) {
            number();
            clear_table();
        });

        $(`#f_jenis_alokasi`).change(function(event) {
            number();
            clear_table();
            $(`#id_supplier_customer`).val('');
            $(`#id_supplier_customer`).html('');
            $(`.label-supplier-customer`).text($(this).is(':checked') ? `Pelanggan` : 'Supplier')
        });

        $('#id_supplier_customer').change(function(event) {
            $(`#addrow`).prop('hidden', false);
            clear_table();
        });

        /*----------  TAMBAH ITEM ALOKASI BIAYA PPH  ----------*/
        $("#addrow").on("click", function() {
            var i = parseFloat($('#jml').val()) + 1;
            $("#jml").val(parseInt(i));
            var no = $('#tabledatay tbody tr .no').length;
            var newRow = `<tr class='tr${i}'>
                                <td class="text-center no"><spanx id="snum${i}">${no+1}</spanx></td>
                                <td><select data-nourut="${i}" id="idnota${i}" class="form-control input-sm" name="items[${i}][idnota]"></select><input type="hidden" name="items[${i}][etablename]" id="etablename${i}"></td>
                                <td><input type="text" id="dnota${i}" class="form-control text-right input-sm" autocomplete="off" name="items[${i}][dnota]" readonly></td>
                                <td><input type="text" id="vnotanetto${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[${i}][vnotanetto]" readonly></td>
                                <td><input type="text" id="vbiayapph${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[${i}][vbiayapph]" readonly></td>
                                <td><input type="text" id="vnotasisa${i}" class="form-control text-right input-sm" autocomplete="off" name="items[${i}][vnotasisa]" readonly></td>
                                <td><input type="text" class="form-control input-sm" name="items[${i}][eremark]" id="eremark${i}" placeholder="Jika Ada!"/></td>
                                <td class="text-center"><button data-delete="${i}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                            </tr>
                        `;
            $("#tabledatay").prepend(newRow);
            resetno();
            // $("#tabledatay").append(newRiw);
            $('#idnota' + i).select2({
                placeholder: 'Cari Nota',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/nota/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            f_jenis_alokasi: $('#f_jenis_alokasi').is(':checked'),
                            id_supplier_customer: $('#id_supplier_customer').val(),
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
            }).on('select2:selecting', function(e) {
                let userdata = e.params.args.data.userdata;
                var z = $(this).data("nourut");
                console.log(userdata, z);
                $("#etablename" + z).val(userdata.e_table_name);
                $("#dnota" + z).val(userdata.d_document);
                $("#vnotanetto" + z).val(formatcemua(userdata.v_nota_netto));
                $("#vbiayapph" + z).val(formatcemua(userdata.v_biaya_pph));
                $("#vnotasisa" + z).val(formatcemua(userdata.v_nota_sisa));
            }).on('change', function(e) {
                var z = $(this).data("nourut");
                var ada = false;
                for (var x = 0; x < parseFloat($("#jml").val()); x++) {
                    if ($(this).val() != null) {
                        if ($(this).val() == $("#idnota" + x).val() && z != x) {
                            // swal(g_maaf, g_exist, "error");
                            swal('Nota sudah ada!!');
                            ada = true;
                            break;
                        }
                    }
                }
                if (ada) {
                    $(this).val("");
                    $(this).html("");
                    $("#etablename" + z).val("");
                    $("#dnota" + z).val("");
                    $("#vnotanetto" + z).val("");
                    $("#vbiayapph" + z).val("");
                    $("#vnotasisa" + z).val("");
                } else {
                    hitung();
                }
            });
            i++;
        });

        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
        });

        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
        });

        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
        });

        /*----------  HAPUS TR  ----------*/
        $("#tabledatay").on("click", ".ibtnDel", function(event) {
            $('#tabledatay tbody .tr' + $(this).data('delete') + '').remove()
            // $(this).closest(".tr"+$(this).data('delete')).remove();
            hitung();
            resetno();
        })

        /*----------  VALIDASI UPDATE DATA  ----------*/
        $("#submit").click(function(event) {
            ada = false;
            if (($('#id').val() != '' || $('#id').val() != null) && ($('#i_alokasi_id').val() != '' || $('#i_alokasi_id').val() != null) && ($('#d_alokasi').val() != '' || $('#d_alokasi').val() != null) && ($('#d_bukti_potong').val() != '' || $('#d_bukti_potong').val() != null) && ($('#id_supplier_customer').val() != '' || $('#id_supplier_customer').val() != null) && ($('#i_bukti').val() != '' || $('#i_bukti').val() != null)) {
                if ((parseFloat($('#v_sisa').val()) >= 0)) {
                    if ($('#jml').val() == 0) {
                        swal('Isi item minimal 1!');
                        return false;
                    } else {
                        $("#tabledatay tbody tr").each(function() {
                            $(this).find("td select").each(function() {
                                if ($(this).val() == '' || $(this).val() == null) {
                                    swal('Nota tidak boleh kosong!');
                                    ada = true;
                                }
                            });
                            $(this).find("td .inputitem").each(function() {
                                if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                                    swal('Nilai Nota Tidak Boleh Kosong Atau 0!');
                                    ada = true;
                                }
                            });
                        });
                        if (!ada) {
                            swal({
                                title: "Update Data Ini?",
                                text: "Anda Dapat Membatalkannya Nanti",
                                type: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#DD6B55",
                                confirmButtonColor: 'LightSeaGreen',
                                confirmButtonText: "Ya, Update!",
                                closeOnConfirm: false
                            }, function() {
                                $.ajax({
                                    type: "POST",
                                    data: $("form").serialize(),
                                    url: '<?= base_url($folder . '/cform/update/'); ?>',
                                    dataType: "json",
                                    success: function(data) {
                                        if (data.sukses == true) {
                                            $('#id').val(data.id);
                                            swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                                            $("input").attr("disabled", true);
                                            $("textarea").attr("disabled", true);
                                            $("select").attr("disabled", true);
                                            $("#submit").attr("disabled", true);
                                            $("#addrow").attr("disabled", true);
                                            $("#send").attr("hidden", false);
                                        } else if (data.sukses == 'ada') {
                                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                                        } else {
                                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diupdate :(", "error");
                                        }
                                    },
                                    error: function() {
                                        swal("Maaf", "Data Gagal Diupdate :(", "error");
                                    }
                                });
                            });
                        } else {
                            return false;
                        }
                    }
                } else {
                    swal('Sisa bukti potong tidak boleh minus!!');
                    return false;
                }
            } else {
                swal('Data Header Masih Ada yang Kosong!');
                return false;
            }
        });
    });


    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_alokasi').val(),
                'f_jenis_alokasi': $('#f_jenis_alokasi').is(':checked')
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_alokasi_id').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }


    function resetno() {
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function hitung() {
        let buktipotong = parseFloat(formatulang($(`#v_bukti_potong`).val()));
        let jumlahBayar = 0;
        $(`input[name*="[vbiayapph]"]`).each(function() {
            if ($(this).val() != '' && $(this).val() != 'undefined') {
                jumlahBayar += parseFloat(formatulang($(this).val()));
            }
        });
        $(`#v_bayar`).val(formatcemua(jumlahBayar));
        $(`#v_sisa`).val(formatcemua(buktipotong - jumlahBayar));
    }

    function clear_table() {
        $("#tabledatay > tbody").remove();
        $("#jml").val(0);
        $(`#v_bukti_potong`).val(0);
        $(`#v_bayar`).val(0);
        $(`#v_sisa`).val(0);
    }
</script>