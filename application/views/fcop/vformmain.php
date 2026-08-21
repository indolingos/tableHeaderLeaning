<style>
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
        background-color: #03A9F4;
    }

    #button-10 .knobs:after {
        content: 'Over Budget';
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
        background-color: #F44336;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/tambah'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<input type="hidden" id="dfrom" name="dfrom" value="<?= $dfrom ?>">
<input type="hidden" id="dto" name="dto" value="<?= $dto ?>">
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Supplier</label>
                        <label class="col-sm-2">Periode</label>
                        <label class="col-md-4">Keterangan</label>

                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>"><?= $row->e_bagian_name; ?></option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_supplier" id="id_supplier" class="form-control select2" required="">
                                <?php if ($supplier) {
                                    foreach ($supplier as $row) : ?>
                                        <?php $selected = (@$select_id_supplier == $row->id) ? 'selected' : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>>
                                            <?= $row->e_supplier_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control form-control-sm input-sm date" type="text" name="periode" id="periode" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>
                        </div>
                        <div class="col-sm-4">
                            <textarea name="e_remark" id="e_remark" rows="3" class="form-control" maxlength="255"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2">Over Budget</label>
                        <div class="col-sm-2">
                            <div class="toggle-button-cover">
                                <div class="button-cover">
                                    <div class="button b2" id="button-10">
                                        <input type="checkbox" class="checkbox" name="f_over_budget" id="f_over_budget">
                                        <div class="knobs">
                                            <span>Budget</span>
                                        </div>
                                        <div class="layer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <button type="submit" id="submit" onclick="return validasi();" class="btn btn-info btn-block btn-sm"><i class="fa fa-search mr-2"></i>Proses</button>
                        </div>
                        <div class="col-sm-6">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform/","#main")'><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="panel">
            <div class="panel-body">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Upload File Perwarna (Optional)</label>
                        <label class="col-md-3 text-right notekode">Formatnya .xlsx</label>
                        <label class="col-md-3">Upload File (Optional)</label>
                        <label class="col-md-3 text-right notekode">Formatnya .xlsx</label>
                        <div class="col-sm-6">
                            <input type="file" id="input-file-now" name="userfile_warna" class="dropify" />
                        </div>
                        <div class="col-sm-6">
                            <input type="file" id="input-file-now" name="userfile" class="dropify" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <button type="button" id="upload_warna" class="btn btn-warning btn-block btn-sm"><i class="fa fa-upload mr-1 mr-2"></i>Upload Perwarna</button>
                        </div>
                        <div class="col-md-3">
                            <a id="href_warna" onclick="return export_warna();"><button type="button" class="btn btn-danger btn-block btn-sm"><i class="fa fa-download mr-2"></i>Download Perwarna</button> </a>
                        </div>
                        <div class="col-md-3">
                            <button type="button" id="upload" class="btn btn-success btn-block btn-sm"><i class="fa fa-upload mr-1 mr-2"></i>Upload Tanpa Warna</button>
                        </div>
                        <div class="col-md-3">
                            <a id="href_nowarna" onclick="return export_tanpa_warna();"><button type="button" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download mr-2"></i>Download Tanpa Warna</button> </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
<script>
    function export_warna() {
        var ibagian = $('#ibagian').val();
        var periode = $('#periode').val();
        var id_supplier = $('#id_supplier').val();
        if (ibagian == '' && id_supplier == '') {
            swal('Data header Belum Lengkap');
            return false;
        } else {
            $('#href_warna').attr('href', '<?php echo site_url($folder . '/cform/export_warna/'); ?>' + periode + '/' + id_supplier);
            return true;
        }
    }

    function export_tanpa_warna() {
        var ibagian = $('#ibagian').val();
        var periode = $('#periode').val();
        var id_supplier = $('#id_supplier').val();
        var i_kategori_produksi = $('#i_kategori_produksi').val();
        if (ibagian == '' && id_supplier == '') {
            swal('Data header Belum Lengkap');
            return false;
        } else {
            $('#href_nowarna').attr('href', '<?php echo site_url($folder . '/cform/export/'); ?>' + periode + '/' + id_supplier);
            return true;
        }
    }
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            allowClear: true,
            minimumResultsForSearch: 15
        });
        $("#upload").on("click", async function() {
            let myPromise = new Promise(function(myResolve, myReject) {
                let result = validasi();

                myResolve(result); // when successful
                myReject(); // when error
            });

            myPromise.then(
                function(response) {
                    if (response?.status != true) {
                        swal(response?.message);
                        return false;
                    }

                    var ibagian = $('#ibagian').val();
                    var id_supplier = $('#id_supplier').val();
                    var periode = $('#periode').val();
                    var e_remark = $('#e_remark').val();
                    var dfrom = $('#dfrom').val();
                    var dto = $('#dto').val();

                    var formData = new FormData();
                    formData.append('userfile', $('input[type=file]')[1].files[0]);
                    formData.append('ibagian', ibagian);
                    formData.append('id_supplier', id_supplier);
                    formData.append('periode', periode);
                    formData.append('e_remark', e_remark);
                    formData.append('dfrom', dfrom);
                    formData.append('dto', dto);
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
                                id_supplier = json.id_supplier;
                                periode = json.periode;
                                ibagian = json.ibagian;
                                e_remark = json.e_remark;

                                show('<?= $folder; ?>/cform/loadview/' + id_supplier + '/' + periode + '/' + ibagian + '/' + e_remark + '/' + dfrom + '/' + dto, '#main');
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
                },
                function(error) {
                    console.log('error');
                }
            );

        });

        $("#upload_warna").on("click", function() {
            let myPromise = new Promise(function(myResolve, myReject) {
                var result = validasi();

                myResolve(result); // when successful
                myReject(); // when error
            });

            myPromise.then(
                function(response) {
                    if (response?.status != true) {
                        swal(response?.message);
                        return false;
                    }

                    var ibagian = $('#ibagian').val();
                    var id_supplier = $('#id_supplier').val();
                    var e_remark = $('#e_remark').val();
                    var dfrom = $('#dfrom').val();
                    var dto = $('#dto').val();
                    var periode = $('#periode').val();

                    var formData = new FormData();
                    formData.append('userfile_warna', $('input[type=file]')[0].files[0]);
                    formData.append('ibagian', ibagian);
                    formData.append('id_supplier', id_supplier);
                    formData.append('periode', periode);
                    formData.append('e_remark', e_remark);
                    formData.append('dfrom', dfrom);
                    formData.append('dto', dto);
                    $.ajax({
                        type: "POST",
                        url: "<?= base_url($folder . '/cform/load_warna'); ?>",
                        data: formData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        async: false,
                        success: function(data) {
                            var json = JSON.parse(data);
                            var status = json.status;
                            if (status == 'berhasil') {
                                var id_supplier = json.id_supplier;
                                periode = json.periode;
                                ibagian = json.ibagian;
                                e_remark = json.e_remark;

                                show('<?= $folder; ?>/cform/loadview_warna/' + id_supplier + '/' + periode + '/' + ibagian + '/' + e_remark + '/' + dfrom + '/' + dto, '#main');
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
                },
                function(error) {
                    console.log("error");
                }
            );

        });

        $('.dropify').dropify();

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

    function validasi() {
        const i_bagian = $('#ibagian').val();
        const id_supplier = $('#id_supplier').val();
        const periode = $('#periode').val();
        const f_over_budget = $('#f_over_budget').is(':checked') ? 't' : 'f';

        if (id_supplier == '' || id_supplier == null) {
            return {
                status: false,
                message: 'Supplier Harus Dipilih'
            };
        }
        return $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/validasi_tambah_forecast'); ?>",
            data: {
                'i_bagian': i_bagian,
                'id_supplier': id_supplier,
                'periode': periode,
                'f_over_budget': f_over_budget
            },
            dataType: 'json',
            success: function(data) {
                return data;
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }
        })
    }

    $('#submit').click(function(e) {
        e.preventDefault();

        let myPromise = new Promise(function(myResolve, myReject) {
            var result = validasi();

            myResolve(result); // when successful
            myReject(); // when error
        });

        myPromise.then(
            function(response) {
                if (response?.status != true) {
                    swal(response?.message);
                    return false;
                }
                $('form').submit();

            },
            function(error) {
                console.log("error");
            }
        );
    });
</script>