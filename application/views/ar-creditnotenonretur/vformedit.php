<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom."/".$dto;?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-2">Bagian Pembuat</label>
                            <label class="col-md-2">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-3">Area</label>
                            <label class="col-md-3">Customer</label>
                            <div class="col-sm-2">
                                <input type="hidden" id="i_bagian" name="i_bagian" value="<?= $data->i_bagian ?>" readonly>
                                <input type="text" id="e_bagian" name="e_bagian" class="form-control input-sm" value="<?= $data->e_bagian_name ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id ?>">
                                    <input type="text" name="i_document" id="i_document" value="<?= $data->i_document ?>" autocomplete="off" class="form-control input-sm" readonly>
                                </div>                                
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="d_document" name="d_document" class="form-control input-sm date" readonly value="<?= $data->d_document ?>">
                            </div>
                            <div class="col-sm-3">
                                <select name="id_area" id="id_area" class="form-control select2" required>
                                    <option value="<?= $data->id_area ?>" selected><?= $data->e_area ?></option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="id_customer" id="id_customer" class="form-control select2" required>
                                    <option value="<?= $data->id_customer ?>" selected><?= $data->e_customer_name ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-3">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="id_sales">Nomor Referensi</label>
                                    <select name="id_sales" id="id_sales" class="form-control select2" required>
                                        <option value="<?= $data->id_sales ?>" selected><?= $data->e_sales ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="e_referensi">Nomor Referensi</label>
                                    <input type="text" name="e_referensi" id="e_referensi" value="<?= $data->e_referensi ?>" class="form-control input-sm" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="d_referensi">Tanggal Referensi</label>
                                    <input type="text" id="d_referensi" placeholder="dd-mm-yyyy" name="d_referensi" class="form-control input-sm date" value="<?= $data->d_referensi ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="f_masalah">Masalah</label>
                                    <?php $is_checked = ($data->f_masalah == 't') ? 'checked' : ''; ?>
                                    <input type="checkbox" name="f_masalah" id="f_masalah" readonly <?= $is_checked ?> class="form-check-input form-control input-sm">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="f_insentif">Insentif</label>
                                    <?php $is_checked = ($data->f_insentif == 't') ? 'checked' : ''; ?>
                                    <input type="checkbox" name="f_insentif" id="f_insentif" readonly <?= $is_checked ?> class="form-check-input form-control input-sm">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Nilai Kotor</label>
                            <label class="col-md-3">Potongan</label>
                            <label class="col-md-3">Nilai Bersih</label>
                            <label class="col-md-3">Sisa</label>
                            <div class="col-sm-3">
                                <input type="text" name="v_kotor" id="v_kotor" placeholder="0" class="form-control input-sm" value="<?= number_format($data->v_kotor, 0, ".", ",") ?>" required> 
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="v_diskon" placeholder="0" name="v_diskon" class="form-control input-sm" value="<?= number_format($data->v_diskon, 0, ".", ",") ?>" required> 
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="v_bersih" placeholder="0" name="v_bersih" class="form-control input-sm" value="<?= number_format($data->v_bersih, 0, ".", ",") ?>" readonly> 
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="v_sisa" placeholder="0" name="v_sisa" class="form-control input-sm" value="<?= number_format($data->v_sisa, 0, ".", ",") ?>" readonly> 
                            </div>                            
                        </div>
                    </div>                    
                    <div class="col-md-12">        
                        <div class="form-group row">
                            <label class="col-12">Keterangan</label>    
                            <div class="col-sm-6">
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>                
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') {?>
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return konfirm();"><i class="fa fa-save" ></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <?php } ?>
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom."/".$dto;?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <?php if ($data->i_status == '1') {?>
                                    <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                    <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                <?php }elseif($data->i_status=='2') {?>
                                    <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/    
    $(document).ready(function () {
        /*----------  Load Form Validation  ----------*/        
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        
        $('.select2').select2();
        
        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date',0,null,<?= date_closing($folder) ?>);
        
        /*----------  Cari Area  ----------*/        
        $('#id_area').select2({
            placeholder: 'Cari Area, Kode / Nama',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/area'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function(event) {
            $("#id_customer").val('');
            $("#id_customer").html('');
            $("#id_sales").val('');
            $("#id_sales").html('');
            /* $("#ireferensi").val('');
            $("#ireferensi").html(''); */
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
        });

        /*----------  Cari Pelanggan  ----------*/        
        $('#id_customer').select2({
            placeholder: 'Cari Customer, Kode / Nama',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/customer'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        iarea : $('#id_area').val(),
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function(event) {
            $("#id_sales").val('');
            $("#id_sales").html('');
            /* $("#ireferensi").val('');
            $("#ireferensi").html(''); */
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
        });

        /*----------  Cari Sales  ----------*/        
        $('#id_sales').select2({
            placeholder: 'Cari Sales, Kode / Nama',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/sales'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        ddocument : $('#d_document').val(),
                        iarea : $('#id_area').val(),
                        icustomer : $('#id_customer').val(),
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function(event) {
            /* $("#ireferensi").val('');
            $("#ireferensi").html(''); */
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
        });

        /*----------  Cari Referensi  ----------*/        
        /* $('#ireferensi').select2({
            placeholder: 'Cari Nota Referensi',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/referensi'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        icustomer : $('#icustomer').val(),
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function(event) {
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
            $.ajax({
                type: "post",
                data: {
                    'id' : $(this).val(),
                },
                url: '<?= base_url($folder.'/cform/getdetailref'); ?>',
                dataType: "json",
                success: function (data) {
                    if (data['detail']!=null) {
                        $('#drefrensi').val(data['head'].d_document)
                        $('#jml').val(data['detail'].length);
                        var group = '';
                        var no    = 0;
                        for (let i = 0; i < data['detail'].length; i++) {
                            no++;
                            var newRow = $("<tr>");
                            var cols   = "";
                            cols += `<td class="text-center">${no}</td>`;
                            cols += `<td>

                                    <select data-nourut="${i}" id="idproduct${i}" class="form-control select2 input-sm" name="idproduct${i}">
                                        <option value="${data['detail'][i]['id_product']}">${data['detail'][i]['i_product']} - ${data['detail'][i]['e_product']}</option>
                                    </select>
                                    </td>`;
                            cols += `<td><input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" name="nquantity${i}" value="${data['detail'][i]['n_quantity']}" readonly></td>`;
                            cols += `<td><input type="text" readonly class="form-control input-sm text-right" name="vharga${i}" id="vharga${i}" value="${data['detail'][i]['v_price']}"/></td>`;
                            cols += `<td>
                                        <div class="row">
                                            <div class="col-sm-4 pudding">
                                                <input type="text" readonly class="form-control input-sm text-right" placeholder="%1" name="ndisc1${i}" id="ndisc1${i}" value="${data['detail'][i]['n_diskon1']}"/>
                                                <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc1${i}" id="vdisc1${i}" value="${data['detail'][i]['v_diskon1']}"/>
                                            </div>
                                            <div class="col-sm-4 pudding">
                                                <input type="text" readonly class="form-control input-sm text-right" placeholder="%2" name="ndisc2${i}" id="ndisc2${i}" value="${data['detail'][i]['n_diskon2']}"/>
                                                <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc2${i}" id="vdisc2${i}" value="${data['detail'][i]['n_diskon2']}"/>
                                            </div>
                                            <div class="col-sm-4 pudding">
                                                <input type="text" readonly class="form-control input-sm text-right" placeholder="%3" name="ndisc3${i}" id="ndisc3${i}" value="${data['detail'][i]['n_diskon3']}"/>
                                                <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc3${i}" id="vdisc3${i}" value="${data['detail'][i]['n_diskon3']}"/>
                                            </div>
                                        </div>
                                    </td>`;
                            cols += `<td><input type="text" class="form-control input-sm text-right" name="vdiscount${i}" id="vdiscount${i}" readonly value="${data['detail'][i]['v_diskon3']}"/></td>`;
                            cols += `<td><input type="text" readonly class="form-control input-sm text-right" name="vtotal${i}" id="vtotal${i}" value="0"/><input type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon${i}" id="vtotaldiskon${i}" value="0"/></td>`;
                            cols += `<td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" value="${data['detail'][i]['e_remark']}" readonly/></td>`;
                            newRow.append(cols);
                            $("#tabledatay").append(newRow);
                            $('#idproduct'+i).select2();
                        }
                        hitungtotal();
                    }
                },
                error: function () {
                    swal('Error :)');
                }
            });
        }); */
        /*----------  End Referensi  ----------*/        
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/    
    $('#i_bagian, #d_document').change(function(event) {
        number();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/    
    function number() {
        if (($('#i_bagian').val() == $('#i_bagianold').val())) {
            $('#ikn').val($('#iknold').val());
        }else{
            $.ajax({
                type: "post",
                data: {
                    'tgl' : $('#d_document').val(),
                    'i_bagian' : $('#i_bagian').val(),
                },
                url: '<?= base_url($folder.'/cform/number'); ?>',
                dataType: "json",
                success: function (data) {
                    $('#ikn').val(data);
                },
                error: function () {
                    swal('Error :)');
                }
            });
        }
    }   

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange('<?= $folder;?>',$('#id').val(),'2','<?= $dfrom."','".$dto;?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder;?>',$('#id').val(),'1','<?= $dfrom."','".$dto;?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder;?>',$('#id').val(),'5','<?= $dfrom."','".$dto;?>');
    });

    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/    
    $('#ceklis').click(function(event) {
        if($('#ceklis').is(':checked')){
            $("#ikn").attr("readonly", false);
        }else{
            $("#ikn").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });


    /*----------  VALIDASI UPDATE DATA  ----------*/    
    $( "#submit" ).click(function(event) {
        var valid = $("#cekinputan").valid();
        if (valid) {
            swal({   
                title: "Update Data Ini?",   
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",   
                showCancelButton: true,   
                confirmButtonColor: "#DD6B55",   
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Update!",   
                closeOnConfirm: false 
            }, function(){
                $.ajax({
                    type: "POST",
                    data: $("form").serialize(),
                    url: '<?= base_url($folder.'/cform/update/'); ?>',
                    dataType: "json",
                    success: function (data) {
                        if (data.sukses==true) {
                            swal("Sukses!", "No Dokumen : "+data.kode+", Berhasil Diupdate :)", "success"); 
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            $("#addrow").attr("disabled", true);
                            $("#send").attr("hidden", false);
                        }else if (data.sukses=='ada') {
                            swal("Maaf :(", "No Dokumen : "+data.kode+", Sudah Ada :(", "error");   
                        }else{
                            swal("Maaf :(", "No Dokumen : "+data.kode+", Gagal Diupdate :(", "error"); 
                        }
                    },
                    error: function () {
                        swal("Maaf", "Data Gagal Diupdate :(", "error");
                    }
                });
            });
        }
        return false;     
    })

    $('#v_kotor, #v_diskon, #v_bersih, #v_sisa')
        .on('focus', function(e) {
            if ($(this).val() == '0') {
                $(this).val('')
            }
        })
        .on('blur', function(e) {
            if ($(this).val() == '') {
                $(this).val('0')
            }
        })
        .on('input', function(e) {
            onlyangka(e.target);    
            reformat(e.target);
            calculate();
        });

    function calculate() {
        let vKotor = parseFloat($('#v_kotor').val().replaceAll(",", ""));
        if (isNaN(vKotor)) {
            vKotor = 0;
        }

        let vDiskon = parseFloat($('#v_diskon').val().replaceAll(",", ""));
        if (isNaN(vDiskon)) {
            vDiskon = 0;
        }

        let vBersih = 0, vSisa = 0;
        vBersih = vKotor - vDiskon;
        $('#v_bersih').val(vBersih.toLocaleString("en"));
        $('#v_sisa').val(vBersih.toLocaleString("en"));
    }

    function onlyangka(x) {
        x.value = x.value.replace(/[^\d.-]/g, '');
    }

    function reformat(input) {
        /* var num = input.value.replace(/\,/g, ""); */
        var num = input.value.replace(/[^\d.-]/g, '');
        if (!isNaN(num)) {
            if (num.indexOf(".") > -1) {
                num = num.split(".");
                num[0] = num[0]
                    .toString()
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/^[\,]/, "");
                if (num[1].length > 2) {
                    alert("maksimum 2 desimal !!!");
                    num[1] = num[1].substring(0, num[1].length - 1);
                }
                input.value = num[0] + "." + num[1];
            } else {
                input.value = num
                    .toString()
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/^[\,]/, "");
            }
        } else {
            alert("input harus numerik !!!");
            input.value = input.value.substring(0, input.value.length - 1);
        }
    }
</script>