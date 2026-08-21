<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="col-md-12">
                    <div id="pesan"></div>
                    <div class="form-group row">
                        <label class="col-md-2">Kode Group Bayar</label>
                        <label class="col-md-4">Nama Group Bayar</label>
                        <label class="col-md-6"></label>
                        <div class="col-sm-2">
                            <input type="text" name="i_kode_group_bayar" id="i_kode_group_bayar" class="form-control input-sm" autocomplete="off" required="" maxlength="20" onkeyup="gede(this);clearcode(this)" value="" placeholder="Kode Group Bayar">
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="e_kode_group_bayar_name" class="form-control input-sm" required value="" onkeyup="gede(this);" placeholder="Nama Group Bayar">
                        </div>
                        <div class="col-md-6"></div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-6 col-md-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #8B0000"><b>NOTE :</b></span><br>
                                    <span style="color: #8B0000">* Standar Kode terdiri dari 5 (lima) kombinasi huruf dan angka</span><br>
                                    <span style="color: #8B0000">* Susunan huruf dapat diambil dari singkatan Nama </span><br>
                                    <span style="color: #8B0000">* Susunan angka dapat dikombinasikan antara angka 0 (nol) dengan nomor urutan terakhir pada kode sebelumnya</span><br><br>
                                    <span style="color: #8B0000"><b>* Contoh : AA001, AA002, dst</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>

<script>
    $(document).ready(function() {
        $(".select2").select2();
        Calendar('.date');
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function ceklis() {
        var alamat_utama = $('#ecustomeraddress').val();
        var cek_alamat_kirim = $('input[name="sama_dengan1"]:checked').length > 0;
        var cek_alamat_tagihan = $('input[name="sama_dengan2"]:checked').length > 0;
        if (cek_alamat_kirim === true) {
            $('#e_shipping_address').val(alamat_utama);
        }

        console.log(cek_alamat_tagihan);

        if (cek_alamat_tagihan === true) {
            $('#e_billing_address').val(alamat_utama);
        }
    }

    function cklevel() {
        $("#ilevelcompany").attr("disabled", false);
    }

    function getpusat(id) {
        var isuppliergroup = $('#igroup').val();
        var ilevelcompany = $('#ilevelcompany').val();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getpusat'); ?>",
            data: {
                'isuppliergroup': isuppliergroup,
                'ilevelcompany': ilevelcompany
            },
            dataType: 'json',
            success: function(data) {
                $("#ikepalapusat").html(data.kop);
                if (data.kosong == 'kopong') {} else {
                    $("#ikepalapusat").attr("disabled", false);
                }
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }
        });

        if (ilevelcompany == "PLV00") {
            $("#ikepalapusat").attr("disabled", true);
        } else {
            $("#ikepalapusat").attr("disabled", false);
        }
    }

    function getcity() {
        $("#ecity").attr("disabled", false);
        var iarea = $('#iarea').val();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getcity'); ?>",
            data: {
                'iarea': iarea,
            },
            dataType: 'json',
            success: function(data) {
                $("#ecity").html(data.kop);
                if (data.kosong == 'kopong') {
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ecity").attr("disabled", false);
                }
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }
        });
    }

    function huruf(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if ((charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122) && charCode > 32)
            return false;
        return true;
    }

    function wajibnpwp(id) {
        if ($('#fcustomerpkp').is(':checked')) {
            $("#icustomernpwp").prop('required', true);
            $("#ecustomernpwpname").prop('required', true);
            $("#icustomerpwpaddress").prop('required', true);
            swal("Kolom NPWP Dan Nama NPWP WAJIB DIISI");
        } else {
            $("#icustomernpwp").prop('required', false);
            $("#ecustomernpwpname").prop('required', false);
            $("#icustomerpwpaddress").prop('required', false);
        }
    }

    $("#icustomer").keyup(function() {
        var kode = $(this).val();
        $.ajax({
            type: "post",
            data: {
                'kode': kode,
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $("#cek").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#cek").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */

    function validasi() {
        var icustomer = $('icustomer').val();
        var ecustomername = $('ecustomername').val();
        var igroup = $('#igroup').val();
        var ilevelcompany = $('#ilevelcompany').val();
        var ibank = $('#ibank').val();
        var inorekening = $('#inorekening').val();
        var enamarekening = $('#enamarekening').val();
        var iharga = $('#iharga').val();
        //alert (ibank);
        if (icustomer == '' || ecustomername == '' || igroup == '' || igroup == null || igroup == '' || igroup == null || ilevelcompany == '' || ilevelcompany == null || iharga ==
            '' || iharga == null) {
            swal("Data Belum Lengkap");
            return false;

        } //else if(ibank != '' || ibank != null){
        //     //alert(ibank);
        //     if(inorekening == '' || enamarekening == ''){
        //         //alert(inorekening);
        //         swal("Data Rekening dan Nama Rekening harus diisi");
        //         return false;
        //     }else{
        //         return true;
        //     }
        // }
        else {
            return true;
        }
    }
</script>