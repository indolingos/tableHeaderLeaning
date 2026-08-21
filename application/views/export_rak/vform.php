<style>
    .table-xs>thead>tr>td,
    .table-xs>tbody>tr>td,
    .table-xs>tfoot>tr>td {
        padding: 4px;
    }

    .table-xs>thead>tr>th,
    .table-xs>tbody>tr>th,
    .table-xs>tfoot>tr>th {
        padding: 5px;
    }

    .table-xs tr:nth-child(even) {
        background-color: #e7e9eb;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info shadow">
            <div class="panel-heading">
                <i class="fa fa-download mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
            </div>
            <div class="panel-body">
                <div class="row">
                    <!-- <div class="col-sm-3 text-right">
                        <label class="mt-2">SELECT PERIODE</label>
                    </div>
                    <div class="col-sm-3">
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("01-m-Y"); ?>" id="dfrom" name="dfrom" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-minus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("d-m-Y"); ?>" id="dto" name="dto" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-plus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div> -->
                </div>

                <br>

                <div class="row">
                    <div class="col-sm-3">
                        <label><?= $this->lang->line('Bagian'); ?></label>
                    <!-- <select class="form-control form-control-sm select2" name="i_bagian[]" id="i_bagian" multiple="multiple" data-include-select-all-option="true" data-enable-filtering="true" data-enable-case-insensitive-filtering="true"> -->
                        <select class="form-control form-control-sm select2" id="i_bagian">
                            <option value="0" selected>Semua <?= $this->lang->line('Bagian'); ?></option>
                        </select>
                    </div>

                    <div class="col-sm-3">
                        <label><?= $this->lang->line('Zona'); ?></label>
                        <select class="form-control form-control-sm select2" id="i_zona">
                            <option value="0" selected>Semua <?= $this->lang->line('Zona'); ?></option>
                        </select>
                    </div>

                    <div class="col-sm-3">
                        <label><?= $this->lang->line('Lorong'); ?></label>
                        <select class="form-control form-control-sm select2" id="i_lorong">
                            <option value="0" selected>Semua <?= $this->lang->line('Lorong'); ?></option>
                        </select>
                    </div>

                    <div class="col-sm-3">
                        <label><?= $this->lang->line('Rak'); ?></label>
                        <select class="form-control form-control-sm select2" id="i_rak">
                            <option value="0" selected>Semua <?= $this->lang->line('Rak'); ?></option>
                        </select>
                    </div>
                </div>

                <br>

                <div class="row">

                    <div class="col-sm-6">
                        <label><?= $this->lang->line('Tingkat Rak'); ?></label>
                        <select class="form-control form-control-sm select2" id="i_tingkat_rak">
                            <option value="0" selected>Semua <?= $this->lang->line('Tingkat Rak'); ?></option>
                        </select>
                    </div>

                    <div class="col-sm-6">
                        <label><?= $this->lang->line('Produk'); ?></label>
                        <select class="form-control form-control-sm select2" id="i_product">
                            <option value="0" selected>Semua <?= $this->lang->line('Produk'); ?></option>
                        </select>
                    </div>
                </div>
                
                <br>

                <div class="form-group">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-xs color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="3%">No</th>
                                        <th class="text-center" width="30%">Nama Module</th>
                                        <th class="text-center" colspan="4" width="50%">File Download</th>
                                        <th class="text-center" width="2%"><i class="fa fa-chevron-down" aria-hidden="true"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $data = [
                                        ['params' => 'export_barang_rak', 'title' => 'Inquiry Rak', 'color' => 'success'],
                                    ]; ?>
                                    <tr class="table-active">
                                        <td colspan="2" class="text-center"><strong> L A P O R A N</strong></td>
                                        <td width="25%" colspan="2" class="text-center text-info"><strong> V I E W</strong></td>
                                        <td width="25%" colspan="2" class="text-center text-success"><strong> E X P O R T</strong></td>
                                        <td class="text-center"><span class="badge label-primary"><?= count($data); ?></span><!-- <span class="badge badge-pill">9</span> -->
                                        </td>
                                    </tr>
                                    <?php
                                    $no = 0;
                                    foreach ($data as $key) {
                                        $no++; ?>                                        
                                            <!-- validasi role akses -->                                            
                                            <?php foreach ($all_role->result() as $role) { ?>

                                                <?php if ($role->e_folder == $key['params']) { ?>                                                

                                                    <tr class="<?= $key['params']; ?>">
                                                        <td class="text-center">
                                                            <label class="mt-2"><?= $no; ?></label>
                                                        </td>
                                                        <td>
                                                            <label class="mt-2"><?= $key['title']; ?></label>
                                                        </td>

                                                        <?php 
                                                            $role_string = strtolower($role->e_name);
                                                            $role_string = str_replace(" ", "", $role_string);
                                                            $actions = explode(",", $role_string); 
                                                            rsort($actions); foreach ($actions as $action) { ?>

                                                            <?php if (strtolower(trim($action)) == 'read') { ?>
                                                                        <td class="text-center"><i class="fa fa-file-text-o fa-2x text-info" aria-hidden="true"></i></td>
                                                                        <td>
                                                                            <button type="button" onclick="view_rak('<?= $key['params']; ?>','<?= $key['title']; ?>');" class="btn btn-outline btn-sm btn-block btn-info">
                                                                                <strong><?= $key['title']; ?><i class="fa fa-eye fa-lg ml-2"></i></strong>
                                                                            </button>
                                                                        </td>
                                                            <?php } ?>

                                                            <?php if (strtolower(trim($action)) == 'download') { ?>
                                                                        <td class="text-center"><i class="fa fa-file-excel-o fa-2x text-success" aria-hidden="true"></i></td>
                                                                        <td>
                                                                            <button type="button" onclick="export_rak('<?= $key['params']; ?>');" class="btn btn-outline btn-sm btn-block btn-success">
                                                                                <strong><?= $key['title']; ?><i class="fa fa-download fa-lg ml-2"></i></strong>
                                                                            </button>
                                                                        </td>
                                                            <?php } ?>

                                                        <?php } ?>

                                                        <td></td>
                                                    </tr>

                                                <?php }
                                            } ?>                                            
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url(); ?>assets/js/multiselect/bootstrap_multiselect.js"></script>
<script>
    $(document).ready(function() {
        $('#i_bagian').select2({
            placeholder: 'Pilih Bagian',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_bagian'); ?>',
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
        });

        $('#i_zona').select2({
            placeholder: 'Pilih Zona',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_zona'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        i_bagian: $('#i_bagian').val(),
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
        });

        // i_lorong
        $('#i_lorong').select2({
            placeholder: 'Pilih Lorong',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_lorong'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        i_zona: $('#i_zona').val(),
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
        });

        // i_rak
        $('#i_rak').select2({
            placeholder: 'Pilih Rak',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_rak'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        i_lorong: $('#i_lorong').val(),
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
        });

        // i_tingkat_rak
        $('#i_tingkat_rak').select2({
            placeholder: 'Pilih Tingkat Rak',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_tingkat_rak'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        i_rak: $('#i_rak').val(),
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
        });

        $('#i_product').select2({
            placeholder: 'Pilih Produk',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_produk'); ?>',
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
        });

        // $('.select2').select2();
        Calendar('.date');
    });

    function view_rak(id_laporan, title) {
        var dfrom = $('#dfrom').val();
        var dto = $('#dto').val();
        var i_bagian = $('#i_bagian').val();
        var i_zona = $('#i_zona').val();
        var i_lorong = $('#i_lorong').val();
        var i_rak = $('#i_rak').val();
        var i_tingkat_rak = $('#i_tingkat_rak').val();
        var i_product = $('#i_product').val();

        const src = `<?= base_url($folder . '/cform/view_laporan'); ?>/?date_from=${dfrom}&date_to=${dto}&i_bagian=${i_bagian}&i_zona=${i_zona}&i_lorong=${i_lorong}&i_rak=${i_rak}&i_tingkat_rak=${i_tingkat_rak}&i_product=${i_product}&laporan=${id_laporan}&title=${title}`;
        window.open(src, "Laporan", `width=${screen.availWidth},height=${screen.availHeight}`);
    }

    function export_rak(id_laporan) {
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/export_laporan'); ?>',
            async: false,
            data: {
                'i_bagian': $('#i_bagian').val(),
                'i_zona': $('#i_zona').val(),
                'i_lorong': $('#i_lorong').val(),
                'i_rak': $('#i_rak').val(),
                'i_tingkat_rak': $('#i_tingkat_rak').val(),
                'i_product': $('#i_product').val(),
                'laporan': id_laporan,
            },
            beforeSend: function() {
                showLoadingScreen(id_laporan);
            },
            success: function(data) {
                // console.log(data);
                if (data.data === true) {
                    console.log(data);
                    var $a = $("<a>");
                    $a.attr("href", data.file);
                    $("body").append($a);
                    $a.attr("download", data.nama_file);
                    $a[0].click();
                    $a.remove();
                    $("." + id_laporan + "").unblock();
                } else {
                    // swal('Maaf :(', 'Data yang dipilih tidak ada ^_^ ', 'error');
                    alert('Maaf, Data yang dipilih tidak ada ^_^ ');
                }
            },
            error: function(response) {
                swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                $("." + id_laporan + "").unblock();
            },
            complete: function(data) {
                $("." + id_laporan + "").unblock();
            }
        });
    }

</script>