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
                        <label class="col-sm-3">Customer</label>
                        <label class="col-sm-2">Periode</label>
                        <?php /*
                        <label class="col-md-2">Bulan</label>
                        <label class="col-md-2">Tahun</label>
                        <label class="col-md-3">Kategori Forecast</label>
                        */ ?>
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
                            <select name="id_customer" id="id_customer" class="form-control select2" required="">
                                <?php if ($customer) {
                                    foreach ($customer as $row) : ?>
                                        <?php $selected = (@$select_id_customer == $row->id) ? 'selected' : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>>
                                            <?= $row->e_customer_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control form-control-sm input-sm date" type="text" name="periode" id="periode" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>
                        </div>
                        <?php /*
                        <div class="col-sm-2">
                            <select class="form-control select2" id="bulan" name="bulan">
                                <?php
                                $bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

                                $jlh_bln = count($bulan);
                                for ($c = 0; $c < $jlh_bln; $c += 1) {
                                    $sel = "";
                                    $i = $c + 1;
                                    if ($i <= 9) {
                                        $i = '0' . $i;
                                    }
                                    if ($i == date('m')) $sel = "selected";

                                    if (@$select_bulan == $i) $sel = "selected";

                                    echo "<option value=$i $sel> $bulan[$c] </option>";
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <?php $option_tahun = ''; if (@$select_tahun != null) {
                                $option_tahun = '<option value="' . $select_tahun . '" selected></option>';
                            } ?>
                            <select class="form-control select2" name="tahun" id="tahun"><?= $option_tahun ?></select>
                        </div>
                        <div class="col-sm-3">
                            <select class="form-control select2" name="i_kategori_produksi" id="i_kategori_produksi" placeholder="Kategori Produksi">
                                <?php foreach (@$list_kategori_produksi->result() as $key => $value) { ?>
                                    <?php $selected = (@$select_kategori_produksi == $key) ? 'selected' : ''; ?>
                                    <option value="<?= $value->i_class_group ?>" <?= $selected ?>><?= $value->e_class_group ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        */ ?>
                        <div class="col-sm-4">
                            <textarea name="e_remark" id="e_remark" rows="4" class="form-control" maxlength="255"></textarea>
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
        var id_customer = $('#id_customer').val();
        var i_kategori_produksi = $('#i_kategori_produksi').val();
        if (ibagian == '' && id_customer == '') {
            swal('Data header Belum Lengkap');
            return false;
        } else {
            $('#href_warna').attr('href', '<?php echo site_url($folder . '/cform/export_warna/'); ?>' + periode + '/' + i_kategori_produksi + '/' + id_customer);
            return true;
        }
    }

    function export_tanpa_warna() {
        var ibagian = $('#ibagian').val();
        var periode = $('#periode').val();
        var id_customer = $('#id_customer').val();
        var i_kategori_produksi = $('#i_kategori_produksi').val();
        if (ibagian == '' && id_customer == '') {
            swal('Data header Belum Lengkap');
            return false;
        } else {
            $('#href_nowarna').attr('href', '<?php echo site_url($folder . '/cform/export/'); ?>' + periode + '/' + i_kategori_produksi + '/' + id_customer);
            return true;
        }
    }
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            allowClear: true,
            minimumResultsForSearch: 15
        });
        // showCalendar('.date');

        // var min = new Date().getFullYear() - 1,
        //     max = min + 2,
        //     select = document.getElementById('tahun');

        // for (var i = min; i <= max; i++) {
        //     var opt = document.createElement('option');
        //     if (i == new Date().getFullYear()) {
        //         opt.selected = true;
        //     }
        //     opt.value = i;
        //     opt.innerHTML = i;
        //     select.appendChild(opt);
        // }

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
                    var id_customer = $('#id_customer').val();
                    var periode = $('#periode').val();
                    var i_kategori_produksi = $('#i_kategori_produksi').val() ?? '';
                    var e_remark = $('#e_remark').val();
                    var dfrom = $('#dfrom').val();
                    var dto = $('#dto').val();

                    var formData = new FormData();
                    formData.append('userfile', $('input[type=file]')[1].files[0]);
                    formData.append('ibagian', ibagian);
                    formData.append('id_customer', id_customer);
                    formData.append('periode', periode);
                    formData.append('i_kategori_produksi', i_kategori_produksi);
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
                            //console.log($('input[type=file]')[0].files[0]);
                            var json = JSON.parse(data);
                            var status = json.status;
                            if (status == 'berhasil') {
                                id_customer = json.id_customer;
                                periode = json.periode;
                                ibagian = json.ibagian;
                                e_remark = json.e_remark;

                                show('<?= $folder; ?>/cform/loadview/' + id_customer + '/' + periode + '/' + ibagian + '/' + e_remark + '/' + dfrom + '/' + dto, '#main');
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
                    var id_customer = $('#id_customer').val();
                    var i_kategori_produksi = $('#i_kategori_produksi').val();
                    var e_remark = $('#e_remark').val();
                    var dfrom = $('#dfrom').val();
                    var dto = $('#dto').val();
                    var periode = $('#periode').val();

                    var formData = new FormData();
                    formData.append('userfile_warna', $('input[type=file]')[0].files[0]);
                    formData.append('ibagian', ibagian);
                    formData.append('id_customer', id_customer);
                    formData.append('periode', periode);
                    formData.append('i_kategori_produksi', i_kategori_produksi);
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
                            //console.log($('input[type=file]')[0].files[0]);
                            var json = JSON.parse(data);
                            var status = json.status;
                            if (status == 'berhasil') {
                                var id_customer = json.id_customer;
                                periode = json.periode;
                                ibagian = json.ibagian;
                                e_remark = json.e_remark;

                                show('<?= $folder; ?>/cform/loadview_warna/' + id_customer + '/' + periode + '/' + ibagian + '/' + e_remark + '/' + dfrom + '/' + dto, '#main');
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
        const id_customer = $('#id_customer').val();
        const i_kategori_produksi = $('#i_kategori_produksi').val();
        const periode = $('#periode').val();

        return $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/validasi_tambah_forecast'); ?>",
            data: {
                'i_bagian': i_bagian,
                'id_customer': id_customer,
                'periode': periode,
                'i_kategori_produksi': i_kategori_produksi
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