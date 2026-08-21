<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Material / Kain</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-6">
                            <select name="id_material" id="id_material" class="form-control select2">
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea name="e_remark" class="form-control" placeholder="Keterangan"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm mr-1"
                                onclick=""> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm"
                                onclick='show("<?= $folder; ?>/cform","#main")'><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="col-sm-12" style="display: flex; margin-bottom:20px">
        <h3 class="box-title m-b-0">Komposisi Material Benang</h3>
        <button type="button" id="addrow" class="btn btn-info btn-sm" style="position: absolute; right: 8px; top: 8px">
            <i class="fa fa-plus mr-2"></i> Item
        </button>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8"
                cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width:4%;">No</th>
                        <th class="text-center" style="width:auto;">Material</th>
                        <th class="text-center" style="width:8%;">Persentase</th>
                        <th class="text-center" style="width:24%;">Keterangan</th>
                        <th class="text-center" style="width:4%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            <input type="hidden" name="jml" id="jml" value="0">
        </div>
    </div>
</div>
</form>
<script>
    $(document).ready(function() {
        $(".select2").select2();
        showCalendar('.date', 1835, 30);

        $('#id_material').select2({
            placeholder: 'Pilih Material',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_material'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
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

        $(document).ready(function() {
            $("#ikodebrg").focus();
        });

        var i = $('#jml').val();
        $("#addrow").on("click", function() {
            $('#tabledatax').attr("hidden", false);
            i++;
            $("#jml").val(i);
            var no = $('#tabledatax tr').length;
            var newRow = $("<tr>");
            var cols = "";
            cols += '<td style="text-align: center;"><spanx id="snum' + i + '">' + no + '</spanx></td>';
            cols += '<td><select id="id_material' + i + '" class="form-control input-sm" name="item[' + i + '][id_material]" required><option value=""></option></select></td>';
            cols += '<td><input type="text" id="n_persen' + i + '" class="form-control text-right input-sm inputitem" autocomplete="off" name="item[' + i + '][n_persen]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);" required></td>';
            cols += '<td><input type="text" id="e_remark' + i + '" class="form-control text-right input-sm inputitem" autocomplete="off" name="item[' + i + '][e_remark]"></td>';
            cols += '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';
            newRow.append(cols);
            $("#tabledatax").append(newRow);
            $('#id_material' + i).select2({
                placeholder: 'Cari Material Benang',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_material_benang/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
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
            $('#id_material' + i).on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const id = data?.id;

                let isValid = true;
                $('select[name*="id_material"]').each(function() {
                    const value = $(this).val();
                    if (value == id) {
                        alert('Item sudah ada!');
                        isValid = false;
                    }
                })

                if (isValid === false) {
                    return false;
                }
            })

        });

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();

            //$('#jml').val(i);
            obj = $('#tabledatax tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    });

    function hitungbis(i) {
        var n_bisbisan = parseFloat($('#n_bisbisan' + i).val());
        var v_lebar_kain_awal = parseFloat($('#v_lebar_kain_awal' + i).val());
        var h_lebar = $('#n_hilang_lebar' + i).val();
        var t_panjang = $('#n_tambah_panjang' + i).val();

        var res_lebarjadi = 0;

        if (h_lebar == 0) {
            res_lebarjadi = v_lebar_kain_awal;
        } else {
            res_lebarjadi = v_lebar_kain_awal - (v_lebar_kain_awal * h_lebar / 100)
        }

        var res_jmlrol = res_lebarjadi / n_bisbisan;
        var res_panjangbis = 0;

        if (t_panjang == 0) {
            res_panjangbis = 1;
        } else {
            res_panjangbis = 1 + (1 * t_panjang / 100);
        }

        var total = res_jmlrol * res_panjangbis;

        $('#v_lebar_kain_akhir' + i).val(res_lebarjadi);
        $('#v_jumlah_roll' + i).val(res_jmlrol);
        $('#n_panjang_bis' + i).val(res_panjangbis);
        $('#v_panjang_bis' + i).val(total);
    }

    function cek() {
        for (let i = 1; i <= $('#jml').val(); i++) {
            if (typeof $('#cekdefault' + i).val() != 'undefined') {
                if ($('#cekdefault' + i).is(':checked')) {
                    $('#default' + i).val('t');
                } else {
                    $('#default' + i).val('f');
                }
            }
        }
    }

    $('#ceklis').click(function(event) {
        var ijenisbrg = $('#ijenisbrg').val();
        if ($('#ceklis').is(':checked')) {
            $("#ikodebrg").attr("readonly", true);
            $("#ikodebrg").val('');
            $("#ikodebrg").html('');
            if (ijenisbrg != null || $ijenisbrg != '') {
                getkodebrg();
            }
        } else {
            $("#ikodebrg").attr("readonly", false);
            $("#ada").attr("hidden", true);
            $("#ikodebrg").val('');
            $("#ikodebrg").html('');
        }
    });

    function getkelompok() {
        $("#ikategori").attr("disabled", false);
        $("#isatuan").attr("disabled", false);
        $("#istatusproduksi").attr("disabled", false);
        $("#istyle").attr("disabled", false);
        $("#ibrand").attr("disabled", false);
        $("#isupplier").attr("disabled", false);
    }

    function getjenis() {
        $("#ijenisbrg").attr("disabled", false);
    }

    function getkodebrg() {
        var ijenisbrg = $('#ijenisbrg').val();
        if ($('#ceklis').is(':checked')) {
            $.ajax({
                type: "post",
                data: {
                    'ijenisbrg': $('#ijenisbrg').val(),
                },
                url: '<?= base_url($folder . '/cform/getkode'); ?>',
                dataType: "json",
                success: function(data) {
                    if (data == null || data == '') {
                        var kode = ijenisbrg.substring(0, 3);
                        var kode_a = kode + "0001";
                        $('#ikodebrg').val(kode_a);
                    } else {
                        $('#ikodebrg').val(data);
                    }
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }
    }

    function angka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }

    function ckkode(ikode) {
        //var i = document.getElementById('i_spb_code_hidden').value;
        $.ajax({
            type: "POST",
            url: "<?= base_url($folder . '/cform/cekkode'); ?>",
            data: "ikode=" + ikode,
            success: function(data) {
                $("#confkode").html(data);
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }
        })
    };

    function validasi() {
        var dregister = $('#dregister').val();
        var igroupbrg = $('#igroupbrg').val();
        var ikelompok = $('#ikategori').val();
        var ijenisbrg = $('#ijenisbrg').val();
        var ikodebrg = $('#ikodebrg').val();
        var enamabrg = $('#enamabrg').val();
        var isatuan = $('#isatuan').val();
        if ($('#tabledatax tr').length > 1) {
            if ($("#tabledatax input:radio:checked").length > 0) {
                if (igroupbrg == '' || igroupbrg == null) {
                    swal('Group Barang Belum dipilih');
                    return false;
                } else if (ikelompok == '' || ikelompok == null) {
                    swal('Kategori Barang Belum dipilih');
                    return false;
                } else if (ijenisbrg == '' || ijenisbrg == null) {
                    swal('Jenis Barang Belum dipilih');
                    return false;
                } else if (enamabrg == '') {
                    swal('Nama Barang Belum diisi');
                    return false;
                } else if (isatuan == '' || isatuan == null) {
                    swal('Jenis Satuan Belum dipilih');
                    return false;
                } else {

                    return true;
                }
            } else {
                swal('Maaf :(', 'Pilih salah satu untuk dipakai di pembelian', 'error');
                return false;
            }
        }

    }


    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>