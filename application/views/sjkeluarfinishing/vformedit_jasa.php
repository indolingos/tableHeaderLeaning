<?php $is_eksternal = ($data->id_kategori_jahit == '2') ? true : false; ?>

<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-sm-3">Tujuan Makloon</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="" onchange="number();">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian; ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="hidden" name="isjold" id="isjold" value="<?= $data->i_document; ?>">
                                <input type="text" name="idocument" id="isj" required="" readonly="" autocomplete="off" placeholder="<?= $number; ?>" class="form-control input-sm" value="<?= $data->i_document; ?>">
                            </div>
                            <?php /*<span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> */ ?>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" value="<?= $data->d_document; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" onchange="number();clear_partner();" required="">
                                <?php if ($kategori) {
                                    foreach ($kategori as $row) : ?>
                                        <option value="<?= $row->id; ?>" <?php if ($row->id == $data->id_kategori_jahit) { ?> selected <?php } ?>>
                                            <?= $row->e_nama_kategori; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-<?= ($data->id_kategori_jahit == '1') ? '6' : '3' ?> type_makloon">Type Makloon</label>
                        <label class="col-md-3 partner" <?= ($data->id_kategori_jahit == '1') ? 'hidden' : '' ?>>Partner Makloon</label>
                        <label class="col-md-3">Keterangan</label>
                        <label class="col-md-3">Keterangan (RFID)</label>
                        <div class="col-sm-<?= ($data->id_kategori_jahit == '1') ? '6' : '3' ?> type_makloon">
                            <select name="itype" id="itype" class="form-control select2" required="">
                                <?php if ($type) {
                                    foreach ($type as $row) : ?>
                                        <option value="<?= $row->id; ?>" <?php if ($row->id == $data->id_type_makloon) { ?> selected <?php } ?>>
                                            <?= $row->e_type_makloon_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3 partner" <?= ($data->id_kategori_jahit == '1') ? 'hidden' : '' ?>>
                            <select name="ipartner" id="ipartner" class="form-control select2" <?= ($data->id_kategori_jahit == '1') ? '' : 'required' ?>>
                                <option value="<?= $data->id_supplier; ?>"><?= $data->e_supplier_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <textarea type="text" name="eremarkh" placeholder="Isi keterangan jika ada!!!" class="form-control input-sm" maxlength="250"><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control input-sm" placeholder="informasi RFID" readonly><?= $data->e_remark_scan ?></textarea>
                        </div>
                    </div>
                    <?php /*
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
                        </div>
                    </div>
                    */ ?>
                    <?php /** Testing RFID support */ ?>
                    <?php if (is_rfid()) { ?>
                        <div class="form-group row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '6' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                                </div>
                            <?php } ?>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <?php if ($data->i_status == '1' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="send-rfid" class="btn btn-warning btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send (RFID)</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                                </div>
                            <?php } elseif ($data->i_status == '2' || $data->i_status == '15') { ?>
                                <div class="col">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>

                    <?php } else { ?>
                        <div class="form-group row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '6' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                                </div>
                            <?php } ?>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <?php if ($data->i_status == '1' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>

                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $i = 0;
if ($datadetail) { ?>
    <div class="white-box" id="detail">
        <div class="col-sm-3">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3%;">No</th>
                            <th class="text-center" style="width: 55%;">Nama Barang</th>
                            <?php if ($is_eksternal) { ?>
                                <th class="text-center" style="width: 16%">Tipe Jasa</th>
                            <?php } ?>
                            <th class="text-center" style="width: 10%;">Quantity</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center" style="width: 3%;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datadetail as $key) {
                            $i++;
                        ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td>
                                    <select data-nourut="<?= $i; ?>" id="idproduct<?= $i; ?>" class="form-control select2 input-sm" name="idproduct<?= $i; ?>">
                                        <option value="<?= $key->id_product_base; ?>"><?= $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?></option>
                                    </select>
                                </td>
                                <?php if ($is_eksternal) { ?>
                                    <td>
                                        <select id="i_kode_jasa<?= $i; ?>" class="form-control select2 input-sm" name="i_kode_jasa<?= $i; ?>">
                                            <option value="<?= @$key->i_kode_jasa; ?>" selected><?= @$key->i_kode_jasa . ' - ' . @$key->e_nama_jasa ?></option>
                                        </select>
                                    </td>
                                <?php } ?>
                                <td>
                                    <input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_quantity; ?>" onkeyup="angkahungkul(this);cek_stock('<?= $i; ?>');">
                                    <input type="hidden" id="nquantity_stock<?= $i; ?>" name="nquantity_stock<?= $i; ?>" value="<?= $key->n_saldo_akhir; ?>">
                                </td>
                                <td>
                                    <input type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" value="<?= $key->e_remark; ?>" placeholder="Isi keterangan jika ada!">
                                    <input type="hidden" class="form-control input-sm" name="vprice<?= $i; ?>" id="vprice<?= $i; ?>" value="0">
                                </td>
                                <td class="text-center">
                                    <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
<?php } ?>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /**
     * Load Saat Document Ready
     */

    $(document).ready(function() {
        // $('#isj').mask('SS-0000-000000S');
        $('.select2').select2();
        /*Tidak boleh kurang dari hari ini*/
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        showCalendar('.tgl', null, 0, <?= date_closing($folder) ?>);

        for (var i = 1; i <= $('#jml').val(); i++) {
            $('#idproduct' + i).select2({
                placeholder: 'Cari Kode / Nama Barang Jadi',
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
                            itype: $('#itype').val(),
                            ipartner: $('#ipartner').val(),
                            ddocument: $('#ddocument').val(),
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
                var z = $(this).data('nourut');
                var ada = true;
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ($(this).val() != null) {
                        if ((($(this).val()) == $('#idproduct' + x).val()) && (z != x)) {
                            swal("kode barang tersebut sudah ada !!!!!");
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
                            'itype': $('#itype').val(),
                            'ipartner': $('#ipartner').val(),
                            'ddocument': $('#ddocument').val(),
                        },
                        url: '<?= base_url($folder . '/cform/price'); ?>',
                        dataType: "json",
                        success: function(data) {
                            $('#vprice' + z).val(data[0].v_price);
                            $('#nquantity' + z).focus();
                        },
                        error: function() {
                            swal('Data kosong : (');
                        }
                    });
                }
            });

            $('#i_kode_jasa' + i).select2({
                placeholder: 'Cari Kode Jasa',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_kode_jasa/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            itype: $('#itype').val(),
                            ipartner: $('#ipartner').val(),
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                }
            });
        }

        $(`#itujuan`).change(function() {
            if ($('#itujuan').val() == '2') {
                $('.partner').attr('hidden', false);
                $('#ipartner').attr('required', true);
                $('.type_makloon').removeClass('col-md-6').addClass('col-md-3');
            } else {
                $('.partner').attr('hidden', true);
                $('#ipartner').attr('required', false);
                $('#ipartner').val(null).trigger('change');
                $('.type_makloon').removeClass('col-md-3').addClass('col-md-6');
            }
        });

        $('#itype').select2({
            placeholder: 'Type Makloon',
            width: '100%'
        }).change(function() {
            clear_partner();
        });

        $('#ipartner').select2({
            placeholder: 'Pilih Partner',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/partner/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        itype: $('#itype').val(),
                        itujuan: $('#itujuan').val(),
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

    function clear_partner() {
        $('#ipartner').val("");
        $('#ipartner').html("");
    }

    function switchLayoutTable() {
        $('#tabledatax thead').remove();

        let html = `<thead>
                        <tr>
                            <th class="text-center" style="width: 3%;">No</th>
                            <th class="text-center" style="width: 55%;">Nama Barang</th>
                            <th class="text-right" style="width: 10%;">Quantity</th>
                            <th>Keterangan</th>
                            <th class="text-center" style="width: 5%;">Act</th>
                        </tr>
                    </thead>`;
        const itujuan = $('#itujuan').val();
        if (itujuan == '2') {
            html = `<thead>
                        <tr>
                            <th class="text-center" style="width: 3%;">No</th>
                            <th class="text-center" style="width: 55%;">Nama Barang</th>
                            <th style="width: 16%;">Tipe Jasa</th>
                            <th class="text-right" style="width: 10%;">Quantity</th>
                            <th>Keterangan</th>
                            <th class="text-center" style="width: 5%;">Act</th>
                        </tr>
                    </thead>`;
        }

        $('#tabledatax').append(html);
    }

    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "', '" . $dto; ?>');
    });
    $('#send-rfid').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "', '" . $dto; ?>');
    });
    $('#cancel').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "', '" . $dto; ?>');
    });
    $('#hapus').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "', '" . $dto; ?>');
    });

    /**
     * Cek Kode Sudah Ada
     */

    $("#isj").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1 && ($('#isj').val() != $('#isjold').val())) {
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

    /**
     * Input Kode Manual
     */

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#isj").attr("readonly", false);
        } else {
            $("#isj").attr("readonly", true);
            $("#ada").attr("hidden", true);
            $('#isj').val($('#isjold').val());
        }
    });

    /**
     * Running Number
     */

    function number() {
        if (($('#ibagian').val() == $('#ibagianold').val())) {
            $('#isj').val($('#isjold').val());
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
                    $('#isj').val(data);
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }
    }

    /**
     * Tambah Item
     */

    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jml").val(i);
        var no = $('#tabledatax tr').length;
        var newRow = $("<tr>");
        var cols = "";
        cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" ></select></td>`;

        /** check tujuan */
        let itujuan = $('#itujuan').val();
        if (itujuan == '2') {
            cols += `<td><select id="i_kode_jasa${i}" class="form-control input-sm select2" name="i_kode_jasa${i}" ></select></td>`;
        }
        /** check tujuan */

        cols += `<td>
                    <input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);cek_stock(${i});">
                    <input type="hidden" id="nquantity_stock${i}" name="nquantity_stock${i}" value="0">
                </td>`;
        cols += `<td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Isi keterangan jika ada!"/><input type="hidden" name="vprice${i}" id="vprice${i}" value="0"/></td>`;
        cols += `<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        newRow.append(cols);
        $("#tabledatax").append(newRow);
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama WIP',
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
                        itype: $('#itype').val(),
                        ipartner: $('#ipartner').val(),
                        ddocument: $('#ddocument').val(),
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
             * Cek Barang Sudah Ada
             * Get Harga Barang
             */
            var z = $(this).data('nourut');
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if ($(this).val() != null) {
                    if ((($(this).val()) == $('#idproduct' + x).val()) && (z != x)) {
                        swal("Kode barang tersebut sudah ada !!!!!");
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
                        'itype': $('#itype').val(),
                        'ipartner': $('#ipartner').val(),
                        'ddocument': $('#ddocument').val(),
                    },
                    url: '<?= base_url($folder . '/cform/price'); ?>',
                    dataType: "json",
                    success: function(data) {
                        $('#vprice' + z).val(data[0].v_price);
                        $('#nquantity_stock' + z).val(data[0].n_saldo_akhir);
                        $('#nquantity' + z).focus();
                        cek_stock(z);
                    },
                    error: function() {
                        swal('Data kosong : (');
                    }
                });
            }
        });

        $('#i_kode_jasa' + i).select2({
            placeholder: 'Cari Kode Jasa',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_kode_jasa/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        itype: $('#itype').val(),
                        ipartner: $('#ipartner').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });

    });

    /**
     * Hapus Detail Item
     */

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();

        $('#jml').val(i);
        var obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    });

    /**
     * Validasi Simpan Data
     */

    $("#submit").click(function(event) {
        ada = false;
        if ($('#jml').val() == 0) {
            swal('Isi item minimal 1!');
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
    })

    /**
     * After Submit
     */

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    function cek_stock(i) {
        var stock = parseFloat($('#nquantity_stock' + i).val());
        var qty = parseFloat($('#nquantity' + i).val());
        if (qty > stock) {
            swal("Maaf :(", "Jml Kirim tidak boleh lebih besar dari stock = " + stock, "error");
            $('#nquantity' + i).val(stock);
        }
    }
</script>