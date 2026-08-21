<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/view'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Dari Tanggal</label>
                        <label class="col-md-3">Sampai Tanggal</label>
                        <label class="col-md-6">Bagian</label>
                        <div class="col-sm-3">
                            <input type="text" id="dfrom" name="dfrom" class="form-control input-sm date" readonly value="<?php echo date("01-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dto" name="dto" class="form-control input-sm date" readonly value="<?php echo date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-6">
                            <select name="ibagian" id="ibagian" class="form-control select2">
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kategori Barang</label>
                        <label class="col-md-3">Sub Kategori Barang</label>
                        <label class="col-md-6">Barang</label>
                        <div class="col-sm-3">
                            <select name="ikelompok" id="ikelompok" class="form-control select2">
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="jnsbarang" id="jnsbarang" class="form-control select2">
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <select name="i_product" id="i_product" class="form-control select2">
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="button" id="submit" class="btn btn-inverse btn-block btn-sm" onclick="print()"> <i class="fa fa-search"></i>&nbsp;&nbsp;View</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- import -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; Import Mutasi Stok
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/view'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-6">Periode</label>
                        <label class="col-md-6">Bagian</label>
                        <div class="col-sm-6">
                            <input type="text" id="e_mutasi_periode" name="e_mutasi_periode" class="form-control input-sm" readonly value="<?php echo date("Y-m"); ?>">
                        </div>
                        <div class="col-sm-6">
                            <select name="i_bagian_2" id="i_bagian_2" class="form-control select2">
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group row">
                        <div class="col-md-12" style="display: flex; justify-content:space-between; margin-bottom:.5rem;">
                            <span style="font-weight:600;">Import mutasi stok</span>
                            <span class="text-right notekode">Formatnya .xls</span>
                        </div>
                        <div class="col-sm-12">
                            <input type="file" id="input-file-now" name="userfile" class="dropify" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <button type="button" id="upload" class="btn btn-success btn-block btn-sm"><i class="fa fa-upload mr-1 mr-2"></i>Upload</button>
                        </div>
                        <div class="col-md-6">
                            <a id="href_export" onclick="return export_data();"><button type="button" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download mr-2"></i>Download Template</button> </a>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        Calendar('.date');

        $('.dropify').dropify();

        /** init function  */
        $('#e_mutasi_periode').datepicker({
            format: "yyyy-mm",
            startView: "months",
            minViewMode: "months",
            autoclose: true
        });

    });

    $(document).ready(function() {
        function mergeLabel(array) {
            let indexes = [];
            return Object.values(array.reduce((obj, {
                id: id,
                name: text,
                text: item
            }) => {
                if (indexes.includes(id) == false) {
                    (obj[text] ??= {
                        text,
                        children: []
                    }).children.push({
                        id,
                        text: item
                    });
                }
                indexes.push(id);
                return obj;
            }, {}));
        }

        $('#ibagian').select2({
            placeholder: 'Pilih Gudang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/gudang'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        search: params.term,
                    }
                    return query;
                },
                processResults: function(result) {
                    let data = mergeLabel(result);
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        $('#ikelompok').select2({
            placeholder: 'Pilih Kategori',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getkategori'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        search: params.term,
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
        }).change(function() {
            $('#jnsbarang').val("");
            $('#jnsbarang').html("");
            $('#i_product').val("");
            $('#i_product').html("");
        });

        $('#jnsbarang').select2({
            placeholder: 'Pilih Sub Kategori',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getjenis'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        search: params.term,
                        ikodekelompok: $('#ikelompok').val()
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
        }).change(function() {
            $('#i_product').val("");
            $('#i_product').html("");
        });

        $('#i_product').select2({
            placeholder: 'Pilih Barang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_product'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        search: params.term,
                        kategori: $('#ikelompok').val(),
                        sub_kategori: $('#jnsbarang').val(),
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

        $('#i_bagian_2').select2({
            placeholder: 'Pilih Gudang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/gudang_import'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        search: params.term,
                    }
                    return query;
                },
                processResults: function(result) {
                    let data = mergeLabel(result);
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

    });

    function getkategori(ikodemaster) {
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getkategori'); ?>",
            data: "ibagian=" + ikodemaster,
            dataType: 'json',
            success: function(data) {
                $("#ikelompok").html(data.kop);
                getjenis();
                if (data.kosong == 'kopong') {
                    $("#submit").attr("disabled", true);
                } else {
                    $("#submit").attr("disabled", false);
                }
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }

        })
    }

    function getjenis($ikelompok) {
        var ikelompok = $('#ikelompok').val();
        var ibagian = $('#ibagian').val();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getjenis'); ?>",
            data: {
                'ikelompok': ikelompok,
                'ibagian': ibagian
            },
            dataType: 'json',
            success: function(data) {
                $("#jnsbarang").html(data.kop);
                if (data.kosong == 'kopong') {
                    $("#submit").attr("disabled", true);
                } else {
                    $("#submit").attr("disabled", false);
                }
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }

        })
    }

    $("#dfrom").change(function() {
        var dfrom = splitdate($(this).val());
        var dto = splitdate($('#dto').val());
        if (dfrom != null && dto != null) {
            if (dfrom > dto) {
                swal('Tanggal Mulai Tidak Boleh Lebih Besar Dari Tanggal Sampai!!!');
                $('#dfrom').val('');
            }
        }
    });

    $("#dto").change(function() {
        var dto = splitdate($(this).val());
        var dfrom = splitdate($('#dfrom').val());
        if (dfrom != null && dto != null) {
            if (dfrom > dto) {
                swal('Tanggal Sampai Tidak Boleh Lebih Kecil Dari Tanggal Mulai!!!');
                $('#dto').val('');
            }
        }
    });

    function print() {
        var ibagian = $('#ibagian').val();
        if (ibagian == '' || ibagian == null) {
            swal('Pilih Bagian!');
            return false;
        }

        var lebar = 1024;
        var tinggi = 768;


        var jnsbarang = $('#jnsbarang').val();
        var ikelompok = $('#ikelompok').val();
        var i_product = $('#i_product').val();

        var dfrom = $('#dfrom').val();
        var dto = $('#dto').val();
        if (ibagian == "" || jnsbarang == "" || ikelompok == "" || dfrom == "" || dto == "") {
            swal("Data Header belum Lengkap !!!");
        } else {
            eval('window.open("<?php echo site_url($folder); ?>"+"/cform/cetak/"+ibagian+"/"+jnsbarang+"/"+ikelompok+"/"+dfrom+"/"+dto+"/"+i_product,"","screenX=0,screenY=0,left=0,top=0,fullscreen=yes,width="+(screen.availWidth-5)+",height="+(screen.availHeight-(55)))');

            //window.open("about:blank", "", "screenX=0,screenY=0,left=0,top=0,fullscreen=yes,width="+(screen.availWidth-5)+",height="+(screen.availHeight-(55)));
        }

    }



    function export_data() {
        let i_bagian = $('#i_bagian_2').val();
        let e_mutasi_periode = $('#e_mutasi_periode').val();

        if (i_bagian == null || i_bagian == '') {
            alert('Pilih Bagian untuk import!');
            return;
        }

        $('#href_export').attr('href', '<?= site_url($folder . '/cform/download_template/') ?>' + i_bagian + '/' + e_mutasi_periode);
        return true;
    }

    $("#upload").on("click", function() {
        let i_bagian = $('#i_bagian_2').val();
        let e_mutasi_periode = $('#e_mutasi_periode').val();

        if (i_bagian == null || i_bagian == '') {
            alert('Pilih Bagian untuk import!');
            return;
        }

        var formData = new FormData();
        formData.append('file', $('input[type=file]')[0].files[0]);
        formData.append('i_bagian', i_bagian);
        formData.append('e_mutasi_periode', e_mutasi_periode);
        $.ajax({
            type: "POST",
            url: "<?= base_url($folder . '/cform/upload_template'); ?>",
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            async: false,
            success: function(data) {
                const response = JSON.parse(data);
                if (response.status == 'success') {
                    swal({
                        title: "Success",
                        text: "File Updated Successfully",
                        type: "success",
                        showConfirmButton: false,
                        timer: 2500
                    });
                } else {
                    swal({
                        title: "Gagal!",
                        text: "File Gagal Diupload",
                        type: "error",
                        showConfirmButton: false,
                        timer: 2500
                    });
                }
            },
        });
    });
</script>