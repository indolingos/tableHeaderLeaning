<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

    .toggle-button-cover
    {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover
    {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before
    {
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

    .button-cover, .knobs, .layer
    {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button
    {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r, .button.r .layer
    {
        border-radius: 100px;
    }

    .button.b2
    {
        border-radius: 2px;
    }

    .checkbox
    {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs
    {
        z-index: 2;
    }

    .layer
    {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before, #button-10 .knobs:after, #button-10 .knobs span
    {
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

    #button-10 .knobs:before
    {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-10 .knobs:after
    {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span
    {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked + .knobs span
    {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked + .knobs:before
    {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked + .knobs:after
    {
        color: #fff;
    }

    #button-10 .checkbox:checked ~ .layer
    {
        background-color: #fcebeb;
    }
</style>
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto. "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-4">Bagian Pembuat</label>
                            <label class="col-md-4">Nomor Dokumen</label>
                            <label class="col-md-4">Tanggal Dokumen</label>
                            <div class="col-sm-4">
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_bagian) ? 'selected' : '' ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian; ?>">
                            </div>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                    <input type="hidden" name="idocumentold" id="i_spmbold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="idocument" id="i_spmb" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                </div>
                                <?php /*
                                <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                                */ ?>
                            </div>
                            <div class="col-sm-4">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= formatdmY($data->d_document); ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Area</label>
                                <select name="iarea" id="iarea" class="form-control select2" required="">
                                    <option value="<?= $data->id_area ?>" selected><?= $data->e_area ?></option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label>Bagian Penerima</label>
                                <input type="text" readonly name="ebagianreceive" id="ebagianreceive" class="form-control input-sm" value="<?= $data->e_bagian_name_receive ?>">
                                <input type="hidden" readonly name="ibagianreceive" id="ibagianreceive" class="form-control input-sm" value="<?= $data->id_bagian_receive ?>">
                            </div>
                            <div class="col-sm-3">
                                <label>Keterangan</label>
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                            <div class="col-sm-3">
                                <label>Keterangan (RFID)</label>
                                <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" placeholder="Informasi RFID" readonly><?= $data->e_remark_scan ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <?php /** Testing RFID support */ ?>
                    <?php if ($is_rfid) { ?>
                        <div class="col-md-12">
                            <div class="form-group row">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                    <div class="col-sm-2">
                                        <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Update</button>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="button" id="send-rfid" class="btn btn-warning btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send (RFID)</button>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2"></i>Delete</button>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto. "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                    </div>
                                <?php } elseif ($data->i_status == '2' || $data->i_status == '15') { ?>
                                    <div class="col-sm-6">
                                        <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto. "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                    </div>
                                    <div class="col-sm-6">
                                        <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                    <?php } else { ?>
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
                                        <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto. "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                    </div>
                                <?php } elseif ($data->i_status == '2') { ?>
                                    <div class="col-sm-6">
                                        <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto. "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                    </div>
                                    <div class="col-sm-6">
                                        <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Barang</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%">No</th>
                                <!-- <th class="text-center" width="30%;">Barang</th> -->
                                <th class="text-center">Saldo Akhir</th>
                                <th class="text-center">Qty Retur</th>
                                <th class="text-center">Qty Acc</th>
                                <th class="text-center">Keterangan</th>
                                <th class="text-center" width="3%"><a href="#" id="addrow" class="text-white btn btn-circle btn-info rounded-circle px-2"><i class="ti-plus"></i></a></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($datadetail->num_rows() > 0) {
                                foreach ($datadetail->result() as $key) {
                                    $i++; ?>
                                    <tr class="tr<?= $i; ?>">
                                        <td rowspan="2" class="text-center no">
                                            <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                        </td>
                                        <td colspan="4">
                                            <select data-nourut="<?= $i; ?>" id="idproduct<?= $i; ?>" class="form-control input-sm" name="idproduct<?= $i; ?>" onchange="getproduct(<?= $i; ?>);">
                                                <option value="<?= $key->id_product; ?>"><?= $key->i_product_base . ' - ' . $key->e_product_basename. ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?></option>
                                            </select>
                                        </td>

                                        <td rowspan="2" class="text-center"><button data-delete="<?= $i; ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                    </tr>
                                    <tr class="tr<?= $i; ?>">
                                        <td><input type="text" id="nsaldoakhir<?= $i ?>" class="form-control text-right input-sm" autocomplete="off" name="nsaldoakhir<?= $i ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' readonly value="<?= $key->n_saldo_akhir_cabang ?>" onkeyup="angkahungkul(this);"></td>
                                        <td><input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_retur; ?>" onkeyup="angkahungkul(this);"> <input type="hidden" name="vharga<?= $i ?>" id="vharga<?= $i ?>" value="<?= number_format($key->v_price); ?>"></td>
                                        <td><input type="text" class="form-control input-sm text-right" name="nquantityacc<?= $i ?>" id="nquantityacc<?= $i ?>" readonly onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' value="<?= $key->n_acc ?>" onkeyup="angkahungkul(this);"/></td>
                                        <td><input type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>"></td>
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
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        $('.select2').select2();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);

        /*----------  Ganti Barang Pas Edit  ----------*/
        for (var i = 1; i <= $('#jml').val(); i++) {
            $('#idproduct' + i).select2({
                placeholder: 'Cari Kode / Nama Barang',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/product/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            ikategori: $('#ikategori').val(),
                            ijenis: $('#ijenis').val(),
                            ibagian: $('#ibagian').val(),
                            idharga: $('#idkodeharga').val(),
                            id_jenis_barang_keluar: $('#id_jenis_barang_keluar').val(),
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
            })
        }

        /*----------  Cari Area  ----------*/
        $('#iarea').select2({
            placeholder: 'Pilih Area By Bagian',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/area'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        'ibagian': $('#ibagian').val()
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


        /*----------  GANTI AREA ----------*/
        $('#ibagian').change(function(event) {
            $('#iarea').html('');
            $('#iarea').val('');
        });
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    function number() {
        if (($('#ibagian').val() == $('#ibagianold').val())) {
            $('#i_spmb').val($('#i_spmbold').val());
        } else {
            $.ajax({
                type: "post",
                data: {
                    'tgl': $('#ddocument').val(),
                    'ibagian': $('#ibagian').val(),
                },
                url: '<?= base_url($folder . '/cform/number'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#i_spmb').val(data);
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
    });

    /*----------  TAMBAH ITEM SPMBD  ----------*/
    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jml").val(i);
        var no = $('#tabledatay tbody tr .no').length;
        var newRow = $("<tr class='tr" + i + "'>");
        var newRiw = $("<tr class='tr" + i + "'>");
        var closeRow = $("</tr>");
        var cols = "";
        cols += `<td rowspan="2" class="text-center no"><spanx id="snum${i}">${no+1}</spanx></td>`;
        cols += `<td colspan="3"><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" onchange="getproduct(${i});"></select></td>`;
        cols += `<td rowspan="2" class="text-center"><button data-delete="${i}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        cols += `</tr>`;
        newRow.append(cols);
        $("#tabledatay").append(newRow);
        $("#tabledatay").append(closeRow);
        cols += `<tr>`;
        cols += `<td><input type="text" id="nsaldoakhir${i}" class="form-control text-right input-sm" autocomplete="off" name="nsaldoakhir${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' readonly value="0" onkeyup="angkahungkul(this);"><input type="hidden" name="vharga${i}" id="vharga${i}"></td>`;
        cols += `<td><input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
        cols += `<td><input type="text" class="form-control input-sm text-right" name="nquantityacc${i}" id="nquantityacc${i}" readonly value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"/></td>`;
        cols += `<td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Jika Ada!"/></td>`;
        newRiw.append(cols);
        $("#tabledatay").append(newRiw);
        $("#tabledatay").append(closeRow);
        // $("#tabledatay").append(newRiw);
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama Barang',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/product/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#ibagian').val(),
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
        i++;
    });

    /*----------  GET DETAIL PRODUCT  ----------*/
    function getproduct(id) {
        $.ajax({
            type: "post",
            data: {
                'idproduct': $('#idproduct' + id).val(),
                'ddocument': $('#ddocument').val(),
            },
            url: '<?= base_url($folder . '/cform/getproduct'); ?>',
            dataType: "json",
            success: function(data) {
                if (parseInt(data.length) < 1) {
                    swal('Maaf :(', 'Harga Barang Jadi Periode ' + $('#ddocument').val() + ' Masih Kosong, Silahkan Input di Master Harga Jual Barang Jadi!', 'error');
                    $('#idproduct' + id).html('');
                    $('#idproduct' + id).val('');
                    return false;
                }
                if (typeof data[0] != 'undefined') {
                    ada = false;
                    for (var i = 0; i < $('#jml').val(); i++) {
                        if (($('#idproduct' + id).val() == $('#idproduct' + i).val()) && (i != id)) {
                            swal("kode : " + data[0].i_product_base + " sudah ada !!!!!");
                            ada = true;
                            break;
                        } else {
                            ada = false;
                        }
                    }
                    if (!ada) {
                        console.log(data[0].v_price);
                        $('#vharga' + id).val(formatcemua(data[0].v_price));
                        $('#nsaldoakhir' + id).val(data[0].n_saldo_akhir);
                        $('#nquantity' + id).focus();
                    } else {
                        $('#idproduct' + id).html('');
                        $('#iproduct' + id).val('');
                    }
                } else {
                    swal('Data tidak ada!');
                }
            },
            error: function() {
                swal('Ada kesalahan :(');
            }
        });
    }

    /*----------  HAPUS TR  ----------*/
    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        $('#tabledatay tbody .tr' + $(this).data('delete') + '').remove()
        // $(this).closest(".tr"+$(this).data('delete')).remove();
        hitungtotal();
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    })

    /*----------  VALIDASI SIMPAN DATA  ----------*/
    $("#submit").click(function(event) {
        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#iarea').val() != '' || $('#iarea').val() != null)) {
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
                $("#tabledatay tbody tr").each(function() {
                    $(this).find("td select").each(function() {
                        if ($(this).val() == '' || $(this).val() == null) {
                            swal('Barang tidak boleh kosong!');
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
                                    $('#id').val(data.id)
                                    swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
                                    $("#send").attr("hidden", false);
                                    $("#send-rfid").attr("hidden", false);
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
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    })
</script>