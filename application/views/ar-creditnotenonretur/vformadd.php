<style type="text/css">
    .select2-results__options{
        font-size:14px !important;
    }
    .select2-selection__rendered {
      font-size: 12px;
  }
</style>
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
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row):?>
                                            <?php $selected = ($row->e_bagian_name == 'AR' ? 'selected' : ''); ?>
                                            <option value="<?= $row->i_bagian;?>" <?= $selected ?>>
                                                <?= $row->e_bagian_name;?>
                                            </option>
                                        <?php endforeach; 
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id">
                                    <input type="text" name="idocument" required="" id="ikn" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number;?>" maxlength="25" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                    <?php /*
                                    <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                    </span>
                                    */ ?>
                                </div>
                                <?php /*
                                <span class="notekode">Format : (<?= $number;?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                                */ ?>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y"); ?>">
                            </div>
                            <div class="col-sm-3">
                                <select name="iarea" id="iarea" class="form-control select2" required="">
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="icustomer" id="icustomer" class="form-control select2" required="">
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-3">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="isales">Sales</label>
                                    <select name="isales" id="isales" class="form-control select2" required="">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="e_referensi">Nomor Referensi</label>
                                    <input type="text" name="e_referensi" id="e_referensi" class="form-control input-sm" required=/>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="d_referensi">Tanggal Referensi</label>
                                    <input type="text" id="d_referensi" placeholder="dd-mm-yyyy" name="d_referensi" class="form-control input-sm date" readonly value="">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="f_masalah">Masalah</label>
                                    <input type="checkbox" name="f_masalah" id="f_masalah" class="form-check-input form-control input-sm" />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="f_insentif">Insentif</label>
                                    <input type="checkbox" name="f_insentif" id="f_insentif" class="form-check-input form-control input-sm"/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Nilai Kotor</label>
                            <label class="col-md-3">Potongan</label>
                            <label class="col-md-3">Nilai Bersih</label>
                            <label class="col-md-3">Sisa</label>
                            <div class="col-sm-3">
                                <input type="text" name="v_kotor" id="v_kotor" placeholder="0" class="form-control input-sm" required=/>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="v_diskon" placeholder="0" name="v_diskon" class="form-control input-sm" value="">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="v_bersih" placeholder="0" name="v_bersih" class="form-control input-sm" value="" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="v_sisa" placeholder="0" name="v_sisa" class="form-control input-sm" value="" readonly>
                            </div>                            
                        </div>
                    </div>                    
                    <div class="col-md-12">        
                        <div class="form-group row">
                            <label class="col-12">Keterangan</label>    
                            <div class="col-sm-6">
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"></textarea>
                            </div>
                        </div>                
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save" ></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom."/".$dto;?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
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
            /*rules : {
                ddocument : {
                    australianDate : true
                }
            },*/
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        // $('#ikn').mask('SSS-0000-000000S');        
        $('.select2').select2();
        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date',0,null,<?= date_closing($folder);?>);
        number();

        /*----------  Cari Area  ----------*/        
        $('#iarea').select2({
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
            $("#icustomer").val('');
            $("#icustomer").html('');
            $("#isales").val('');
            $("#isales").html('');
            $("#ireferensi").val('');
            $("#ireferensi").html('');
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
        });

        /*----------  Cari Pelanggan  ----------*/        
        $('#icustomer').select2({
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
                        iarea : $('#iarea').val(),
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
            $("#isales").val('');
            $("#isales").html('');
            $("#ireferensi").val('');
            $("#ireferensi").html('');
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
        });

        /*----------  Cari Sales  ----------*/        
        $('#isales').select2({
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
                        ddocument : $('#ddocument').val(),
                        iarea : $('#iarea').val(),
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
            $("#ireferensi").val('');
            $("#ireferensi").html('');
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
        });

        /*----------  Cari Referensi  ----------*/        
        
        /*----------  End Referensi  ----------*/        
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/    
    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/    
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl' : $('#ddocument').val(),
                'ibagian' : $('#ibagian').val(),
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

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange('<?= $folder;?>',$('#id').val(),'2','<?= $dfrom."','".$dto;?>');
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

    /*----------  CEK NO DOKUMEN  ----------*/    
    $( "#ikn" ).keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode' : $(this).val(),
                'ibagian' : $('#ibagian').val(),
            },
            url: '<?= base_url($folder.'/cform/cekkode'); ?>',
            dataType: "json",
            success: function (data) {
                if (data==1) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                }else{
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function () {
                swal('Error :)');
            }
        });
    });


    /*----------  VALIDASI UPDATE DATA  ----------*/    
    $( "#submit" ).click(function(event) {
        var valid = $("#cekinputan").valid();
        if (valid) {
            swal({   
                title: "Simpan Data Ini?",   
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",   
                showCancelButton: true,   
                confirmButtonColor: "#DD6B55",   
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Simpan!",   
                closeOnConfirm: false 
            }, function(){
                $.ajax({
                    type: "POST",
                    data: $("form").serialize(),
                    url: '<?= base_url($folder.'/cform/simpan/'); ?>',
                    dataType: "json",
                    success: function (data) {
                        if (data.sukses==true) {
                            $('#id').val(data.id);
                            swal("Sukses!", "No Dokumen : "+data.kode+", Berhasil Disimpan :)", "success"); 
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            $("#addrow").attr("disabled", true);
                            $("#send").attr("hidden", false);
                        }else if (data.sukses=='ada') {
                            swal("Maaf :(", "No Dokumen : "+data.kode+", Sudah Ada :(", "error");   
                        }else{
                            swal("Maaf :(", "No Dokumen : "+data.kode+", Gagal Disimpan :(", "error"); 
                        }
                    },
                    error: function () {
                        swal("Maaf", "Data Gagal Disimpan :(", "error");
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