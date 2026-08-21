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
        content: 'Ya';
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

    .dropify-wrapper {
        height: 135px !important;
    }
</style>

<form>
    <div class="row">
        <div class="col-lg-8">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus mr-2"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
                </div>
                <div class="panel-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Bagian Pembuat</label>
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->id; ?>">
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Nomor Dokumen</label>
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id">
                                    <input type="text" name="idocument" id="i_spmb" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                </div>
                                <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            </div>

                            <div class="col-md-2">
                                <label>Tanggal Dokumen</label>
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y"); ?>">
                            </div>

                            <div class="col-md-4">
                                <label>Area</label>
                                <select name="iarea" id="iarea" class="form-control select2" required="">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label>Keterangan</label>
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label>Retur</label>
                                <div class="toggle-button-cover">
                                    <div class="button-cover">
                                        <div class="button b2" id="button-10">
                                            <input type="checkbox" class="checkbox" name="f_retur">
                                            <div class="knobs">
                                                <span>Tidak</span>
                                            </div>
                                            <div class="layer"></div>
                                        </div>
                                    </div>
                                </div>
                                <br><br>
                                <span class="note">*Ceklis retur jika barang retur akan dijadikan stok cabang</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" id="send" hidden="true" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class=""></i><?= "Upload SPMB"; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i> <?= $title_list; ?></a>
                </div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-6">Upload File (Optional)</label>
                            <label class="col-md-6 text-right notekode">Formatnya .xls</label>
                            <div class="col-sm-12">
                                <input type="file" id="input-file-now" name="userfile" class="dropify" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <button type="button" id="upload-btn" class="btn btn-success btn-block btn-sm"><i class="fa fa-upload mr-1 mr-2"></i>Upload</button>
                            </div>
                            <div class="col-md-6">
                                <button type="button" id="download-btn" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download mr-2"></i>Download</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="jml" id="jml" value="0">
    <div class="white-box" id="detail">
        <div class="col-sm-12 d-flex justify-content-between align-items-center mb-3">
            <h3 class="box-title m-b-0">Detail Barang</h3>

            <button type="button" class="btn btn-info btn-sm text-white" id="addrow">
                <i class="ti-plus"></i>&nbsp; Tambah Barang
            </button>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%">No</th>
                            <th class="text-center" width="30%;">Barang</th>
                            <th class="text-center">Warna</th>
                            <th class="text-center">Size</th>
                            <th class="text-center">Qty</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center" width="3%"></th>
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
    $(document).ready(function() {

        $('.select2').select2();
        $('.dropify').dropify();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        number();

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

    $('#ibagian, #ddocument').change(function(event) {
        number();
        // clear_table();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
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
                $('#i_spmb').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
    });

    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        console.log(i);
        $("#jml").val(parseInt(i) + 1);
        var no = $('#tabledatay tbody tr .no').length;

        var newRow = `
            <tr class='tr${i}'>
                <td class="text-center no"><spanx id="snum${i}">${no+1}</spanx></td>
                <td>
                    <select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" onchange="getproduct(${i});"></select>
                </td>
                <td>
                    <input type="text" id="e_color_name${i}" class="form-control text-right input-sm" name="e_color_name${i}" value="" readonly>
                </td>
                <td>
                    <input type="text" id="e_size_name${i}" class="form-control text-right input-sm" name="e_size_name${i}" value="" readonly>
                </td>
                <td>
                    <input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);">
                    <input type="hidden" name="vharga${i}" id="vharga${i}">
                </td>
                <td>
                    <input type="hidden" class="form-control input-sm text-right" name="nquantityacc${i}" id="nquantityacc${i}" readonly value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"/>
                    <input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Jika Ada!"/>
                </td>
                <td class="text-center">
                    <button data-delete="${i}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>
            </tr>
        `;

        $("#tabledatay").prepend(newRow);
        resetno();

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

    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();

        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    });

    function getproduct(id) {
        console.log(id);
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
                        $('#e_color_name' + id).val(formatcemua(data[0].e_color_name));
                        $('#e_size_name' + id).val(formatcemua(data[0].e_size_name));
                        $('#vharga' + id).val(formatcemua(data[0].v_price));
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

    $("#download-btn").on("click", function() {
        window.open(
            "<?= base_url($folder . '/cform/download'); ?>",
            "_blank"
        );
    });

    $("#upload-btn").on("click", function() {
        let fileInput = $('input[name="userfile"]')[0];

        if (!fileInput || fileInput.files.length === 0) {
            swal("Maaf :(", "Pilih file terlebih dahulu!", "error");
            return;
        }

        let formData = new FormData();
        formData.append("userfile", fileInput.files[0]);

        $.ajax({
            url: '<?= base_url($folder . '/cform/upload_file'); ?>',
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(res) {
                if (res.status) {
                    appendTable(res.data);
                } else {
                    swal("Error", res.message, "error");
                }
            }
        });
    });

    function appendTable(data) {
        clear_table();
        let j = parseInt($("#jml").val());

        data.forEach(function(item) {

            let no = $('#tabledatay tbody tr .no').length;

            let newRow = `
                <tr class='tr${j}'>
                    <td class="text-center no"><spanx id="snum${j}">${no+1}</spanx></td>
                    <td>
                        <select data-nourut="${j}" id="idproduct${j}" class="form-control input-sm" name="idproduct${j}" onchange="getproduct(${j});">
                            <option value="${item.idproduct}" selected>${item.e_product_basename}</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" id="e_color_name${j}" class="form-control input-sm" name="e_color_name${j}" value="${item.e_color_name}" readonly>
                    </td>
                    <td>
                        <input type="text" id="e_size_name${j}" class="form-control input-sm" name="e_size_name${j}" value="${item.e_size_name}" readonly>
                    </td>
                    <td>
                        <input type="text" id="nquantity${j}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${j}" value="${item.nquantityacc}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);">
                        <input type="hidden" name="vharga${j}" id="vharga${j}">
                    </td>
                    <td>
                        <input type="hidden" class="form-control input-sm text-right" name="nquantityacc${j}" id="nquantityacc${j}" readonly onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"/>
                        <input type="text" class="form-control input-sm" name="eremark${j}" id="eremark${j}" value="${item.eremark}" placeholder="Jika Ada!"/>
                    </td>
                    <td class="text-center">
                        <button data-delete="${j}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                    </td>
                </tr>
            `;

            $("#tabledatay tbody").append(newRow);

            $('#idproduct' + j).select2({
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

            getproduct(j);

            j++;
        });

        $("#jml").val(j);
        i = j;
    }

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
                } else {
                    return false;
                }
            }
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    });

    function resetno() {
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function clear_table() {
        $("#tabledatay > tbody > tr").remove();
        $("#jml").val(0);
    }
</script>
