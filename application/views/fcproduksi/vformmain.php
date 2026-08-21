<style>
    .dropify-wrapper {
        max-height: 107px;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/tambah'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'idform')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; <?= $title; ?><a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                <input type="hidden" id="dfrom" name="dfrom" value="<?= $dfrom; ?>" />
                <input type="hidden" id="dto" name="dto" value="<?= $dto; ?>" />
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm-12 ol-md-6 col-xs-12">
        <div class="white-box">
            <div class="form-group row">
                <label class="col-sm-3">Pembuat</label>
                <label class="col-md-3">Periode</label>
                <label class="col-sm-6">Keterangan</label>
                <div class="col-sm-3">
                    <select name="ibagian" id="ibagian" class="form-control select2" required="">
                        <?php if ($bagian) {
                            foreach ($bagian as $row) : ?>
                                <option value="<?= $row->i_bagian; ?>">
                                    <?= $row->e_bagian_name; ?>
                                </option>
                        <?php endforeach;
                        } ?>
                    </select>
                </div>
                <div class="col-sm-3">
                    <input class="form-control form-control-sm input-sm" type="text" name="periode" id="periode" value="<?= date('Y-m') ?>" autocomplete="off" readonly>
                </div>
                <div class="col-sm-6">
                    <textarea class="form-control" name="e_remark" id="e_remark"></textarea>
                    <!-- <select name="_id_referensi[]" id="_id_referensi" class="form-control select2" required="" multiple></select> -->
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <button type="button" id="submit" class="btn btn-info btn-block btn-sm" onclick="validasi();"> <i class="fa fa-search fa-lg mr-2"></i>View</button>
                </div>
                <div class="col-sm-6">
                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform/","#main")'><i class="fa fa-arrow-circle-left fa-lg mr-2"></i>Kembali</button>
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-12">Upload Untuk Penyesuaian QTY saja</label>
                        <label class="col-md-12 text-right notekode">Formatnya .xlsx</label>
                        <div class="col-sm-12">
                            <input type="file" id="input-file-now" name="userfile" class="dropify" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <button type="button" id="upload" class="btn btn-success btn-block btn-sm"><i class="fa fa-upload mr-1 mr-2"></i>Upload</button>
                        </div>
                        <div class="col-md-6">
                            <a id="href_export" onclick="return export_data();" target="_blank">
                                <button type="button" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download mr-2"></i>Download Template</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</form>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);


        $('#periode').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "yyyy-mm",
            todayBtn: "linked",
            startView: "months", // Start the view from the years
            minViewMode: "months", // Only show years
            minDate: new Date(new Date().getFullYear(), 0), // January of minYear
            maxDate: new Date(new Date().getFullYear() - 3, 11, 31)
        });

    });

    function export_data() {
        var ibagian = $('#ibagian').val();
        var periode = $('#periode').val();
        var dfrom = $('#dfrom').val();
        var dto = $('#dto').val();
        var id = '';
        // var i_kategori_produksi = $('#i_kategori_produksi').val();
        // var _id_referensi = $('#_id_referensi').val();
        // _id_referensi = encodeURIComponent(_id_referensi.join(","));
        // console.log(_id_referensi);

        $('#href_export').attr('href', '<?php echo site_url($folder . '/cform/export_template/'); ?>' + ibagian + '/' + periode + '/' + dfrom + '/' + dto + '/' + id);
        return true;

    }


    function validasi() {
        var ibagian = $('#ibagian').val();
        if (ibagian == '') {
            swal('Data header Belum Lengkap');
        } else {
            $.ajax({
                type: "POST",
                url: "<?php echo site_url($folder . '/Cform/checkfcproduksi'); ?>",
                data: {
                    "periode": $('#periode').val(),
                    "ibagian": $('#ibagian').val(),
                },
                dataType: 'json',
                success: function(data) {
                    //console.log(data);
                    if (data == "1") {
                        swal({
                            title: "Peringatan!",
                            text: "Dokumen FC Produksi Periode " + $('#periode').val() + " sedang dalam proses",
                            type: "warning",
                            showConfirmButton: false,
                            timer: 2500
                        });
                    } else {
                        $('#idform').submit();
                    }
                },
                error: function(XMLHttpRequest) {
                    alert(XMLHttpRequest.responseText);
                }
            });
        }
    }

    $(document).ready(function() {
        $('.select2').select2({
            minimumResultsForSearch: 15
        });
        showCalendar('.date');

        $("#upload").on("click", function() {
            var ibagian = $('#ibagian').val();
            var periode = $('#periode').val();

            if (ibagian == '') {
                swal('Data header Belum Lengkap');
            } else {
                $.ajax({
                    type: "POST",
                    url: "<?php echo site_url($folder . '/Cform/checkfcproduksi'); ?>",
                    data: {
                        "periode": $('#periode').val(),
                        "ibagian": ibagian,
                    },
                    dataType: 'json',
                    success: function(data) {
                        //console.log(data);
                        if (data == "1") {
                            swal({
                                title: "Peringatan!",
                                text: "Dokumen FC Produksi Periode " + $('#periode').val() + " sedang dalam proses",
                                type: "warning",
                                showConfirmButton: false,
                                timer: 2500
                            });
                        } else {
                            var formData = new FormData();
                            formData.append('userfile', $('input[type=file]')[0].files[0]);
                            formData.append('ibagian', ibagian);
                            formData.append('periode', periode);
                            formData.append('e_remark', e_remark);
                            $.ajax({
                                type: "POST",
                                url: "<?= base_url($folder . '/cform/load'); ?>",
                                data: formData,
                                processData: false,
                                contentType: false,
                                cache: false,
                                async: false,
                                success: function(data) {
                                    var json = JSON.parse(data);
                                    var status = json.status;
                                    if (status == 'berhasil') {
                                        var periode = json.periode;
                                        var ibagian = json.ibagian;
                                        show('<?= $folder; ?>/cform/loadview/' + periode + '/' + ibagian, '#main');
                                    } else {
                                        swal({
                                            title: "Gagal!",
                                            text: "File Gagal Diupload :)",
                                            type: "error",
                                            showConfirmButton: false,
                                            timer: 1500
                                        });
                                    }
                                },
                            });
                        }
                    },
                    error: function(XMLHttpRequest) {
                        alert(XMLHttpRequest.responseText);
                    }
                });
            }
        });

        $('.dropify').dropify();
    });

    function getbarang(ikodemaster) {
        $("#approve").attr("disabled", true);
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getbarang'); ?>",
            data: "ikodemaster=" + ikodemaster,
            dataType: 'json',
            success: function(data) {
                $("#ikodebarang").html(data.kop);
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
</script>