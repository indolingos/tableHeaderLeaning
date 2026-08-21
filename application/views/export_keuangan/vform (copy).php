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

    .swal2-popup {
            width: 500px; /* Set your desired width */
        }
    .swal2-html-container {
        overflow: hidden !important;
    }
    .select2-container.select2-container--default.select2-container--open {
        z-index: 9999 !important;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info shadow">
            <div class="panel-heading">
                <i class="fa fa-download mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
            </div>
            <?php /*
            <div class="panel-body" style="border-bottom: 1px solid rgba(120, 130, 140, .13);">
                <div class="row justify-content-start mb-4">
                    <div class="col-12">
                        <h5><b>Global Filter</b></h5>
                    </div>
                </div>
                <div class="container-fluid" style="display: flex; padding-bottom: unset !important;">
                    <div class="col-sm-2 text-right">
                        <!-- <span class="text-right">Periode : </span> -->
                        <label class="mt-2">Pilih Periode</label>
                    </div>
                    <div class="col-sm-2">
                        <!-- <input type="text" id="dfrom" name="dfrom" class="form-control input-sm date" readonly value="<?= date("d-m-Y"); ?>"> -->
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("01-m-Y"); ?>" id="dfrom" name="dfrom" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-minus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <!-- <input type="text" id="dto" name="dto" class="form-control input-sm date" readonly value="<?= date("d-m-Y"); ?>"> -->
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("d-m-Y"); ?>" id="dto" name="dto" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-plus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-2 text-right">
                        <!-- <span class="text-right">Periode : </span> -->
                        <label class="mt-2">Pilih CoA</label>
                    </div>
                    <div class="col-sm-3">
                        <select class="form-control form-control-sm select2" id="i_coa">
                            <?php if ($bank->num_rows() > 0) {
                                foreach ($bank->result() as $key) { ?>
                                    <option value="<?= $key->i_coa; ?>"><?= $key->i_coa_id.' ~ '.$key->e_coa_name; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>                        
                </div>
                <div class="container-fluid" style="display: flex; padding-bottom: unset !important;">
                    <div class="col-sm-2 text-right">
                        <label class="mt-2">Status Dokumen</label>
                    </div>
                    <div class="col-sm-2" style="display: flex; align-items: center;">
                        <label class="mr-2 text-muted" for="i_status">Final Approve</label>
                        <input type="radio" id="i_status" name="check" value="<?= encrypt_url('6');?>" class="mb-2" checked>
                    </div>
                    <div class="col-sm-2" style="display: flex; align-items: center;">
                        <label class="mr-2 text-muted" for="i_status_wait">Wait Approve</label>
                        <input type="radio" id="i_status_wait" name="check" value="<?= encrypt_url('1,2,3,6');?>" class="mb-2">
                    </div>
                </div>
            </div>
            <div class="panel-body" style="">   
                <div class="row justify-content-start mb-4">
                    <div class="col-12">
                        <h5><b>Opname Nota</b></h5>
                    </div>
                </div>  
                <div class="container-fluid" style="display: flex; padding-bottom: unset !important;">
                    <div class="col-sm-2 text-right">
                        <label class="mt-2">Berdasarkan Tanggal</label>
                    </div>
                    <div class="col-sm-4">
                        <!-- <input type="text" id="dto" name="dto" class="form-control input-sm date" readonly value="<?= date("d-m-Y"); ?>"> -->
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("d-m-Y"); ?>" id="dto_nota" name="dto_nota" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-plus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-2 text-right">
                        <!-- <span class="text-right">Periode : </span> -->
                        <label class="mt-2">Pilih Area</label>
                    </div>
                    <div class="col-sm-3">
                        <select class="form-control form-control-sm select2" id="i_area">
                            <option value="0" selected>All Area</option>
                            <?php if ($area->num_rows() > 0) {
                                foreach ($area->result() as $key) { ?>
                                    <option value="<?= $key->id; ?>"><?= $key->i_area.' ~ '.$key->e_area; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>                   
                </div>

                <div class="container-fluid" style="display: flex; padding-bottom: unset !important;">
                    <div class="col-sm-2 text-right">
                        <label class="mt-2">Opsi Tanggal</label>
                    </div>
                    <div class="col-sm-2" style="display: flex; align-items: center;">
                        <label class="mr-2 text-muted" for="i_status_nota">Tgl Nota</label>
                        <input type="radio" id="i_status_nota" name="check_nota" value="nota" class="mb-2" checked>
                    </div>
                    <div class="col-sm-2" style="display: flex; align-items: center;">
                        <label class="mr-2 text-muted" for="i_status_nota_jatuh_tempo">Tgl Jatuh Tempo</label>
                        <input type="radio" id="i_status_nota_jatuh_tempo" name="check_nota" value="jatuh_tempo" class="mb-2">
                    </div>
                </div>
            </div>
            */ ?>

            <div class="panel-body">                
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
                                        ['params' => 'exp_kas_bank', 'title' => 'Kas / Bank', 'color' => 'success'],
                                        ['params' => 'exp_kas_all', 'title' => 'All Kas / Bank', 'color' => 'success'],
                                        ['params' => 'exp_opname_nota', 'title' => 'Opname Nota', 'color' => 'success'],
                                        ['params' => 'exp_opname_meterai', 'title' => 'Opname Nota Meterai', 'color' => 'success'],
                                        ['params' => 'alokasi_bm', 'title' => 'Alokasi BM', 'color' => 'success'],
                                        ['params' => 'exp_ikhp', 'title' => 'Ikhtisar Kas Hasil Penjualan (IKHP)', 'color' => 'success'],
                                        ['params' => 'ar-reportkartupiutang', 'title' => 'Report Kartu Piutang', 'color' => 'success'],
                                        ['params' => 'targetcollection', 'title' => 'Target Collection', 'color' => 'success'],
                                        ['params' => 'targetcollectionsalesman', 'title' => 'Target Collection Sales', 'color' => 'success'],
                                        ['params' => 'hitungplafon', 'title' => 'Hitung Plafon', 'color' => 'success'],
                                        ['params' => 'daftar_bayar', 'title' => 'Daftar Bayar', 'color' => 'success'],
<<<<<<< HEAD
                                        ['params' => 'setor_tunai', 'title' => 'Setor Tunai', 'color' => 'success'],
=======
                                        ['params' => 'keterlambatan_percustomer', 'title' => 'Keterlambatan Percustomer', 'color' => 'success'],
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
                                        // ['params' => 'exp_kas_bank_keluar', 'title' => 'Kas / Bank Keluar', 'color' => 'success'],
                                    ]; ?>
                                    <tr class="table-active">
                                        <td colspan="2" class="text-center"><strong> L A P O R A N</strong></td>
                                        <td width="25%" colspan="2" class="text-center text-info"><strong> V I E W</strong></td>
                                        <td width="25%" colspan="2" class="text-center text-success"><strong> E X P O R T</strong></td>
                                        <td class="text-center"><span class="badge label-primary"><?= count($data); ?></span>
                                        </td>
                                    </tr>
                                    <?php
                                    $no = 0;
                                    foreach ($data as $key) {
                                        $no++; ?>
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
                                                                        <button type="button" onclick="view('<?= $key['params']; ?>','<?= $key['title']; ?>');" class="btn btn-outline btn-sm btn-block btn-info">
                                                                            <strong><?= $key['title']; ?><i class="fa fa-eye fa-lg ml-2"></i></strong>
                                                                        </button>
                                                                    </td>
                                                        <?php } ?>

                                                        <?php if (strtolower(trim($action)) == 'download') { ?>
                                                                    <td class="text-center"><i class="fa fa-file-excel-o fa-2x text-success" aria-hidden="true"></i></td>
                                                                    <td>
                                                                        <button type="button" onclick="unduh('<?= $key['params']; ?>');" class="btn btn-outline btn-sm btn-block btn-success">
                                                                            <strong><?= $key['title']; ?><i class="fa fa-download fa-lg ml-2"></i></strong>
                                                                        </button>
                                                                    </td>
                                                        <?php } ?>

                                                    <?php } ?>
                                                    <td></td>
                                                </tr>
                                            <?php }
                                        } ?>
                                    <?php }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        Calendar('.date');
    });

    function disableF5(e) {
        if ((e.which || e.keyCode) == 116) e.preventDefault();
    };

    $(document).on("keydown", disableF5);

    function showLoadingScreen(selector) {
        //include block.js for using this
        $(selector).block({            
            // message: '<img src="' + base_url + '/assets/images/loading1.gif" alt="loading" / style="width:5vh !important;"><h1 class="h5 text-white">L o a d i n g</h1>',
            message: 'L o a d i n g',
            centerX: false,
            centerY: false,
            overlayCSS: {
                // backgroundColor: "#fff",
                opacity: 0.8,
                cursor: "wait",
            },
            css: {
                border: 0,
                padding: 0,
                backgroundColor: "none",
            }
            // css: {
            //     border: '0',
            //     width: '99%',
            //     height: '25px',
            //     padding: '0',
            //     backgroundColor: 'transparent',
            //     '-webkit-border-radius': '10px',
            //     '-moz-border-radius': '10px',
            //     opacity: .5,
            //     color: '#fff'
            // }
        });
    }

    //GLOBAL VARIABLE
    var T_I_AREA, T_DTO_NOTA, T_DFROM, T_DTO, T_I_STATUS, T_I_STATUS_WAIT, T_I_COA, T_PERIODE, T_I_SUPPLIER_GROUP;

    function initLastOption() {
        if (T_I_AREA && T_I_AREA !== ''){
            $("#i_area").select2().val(T_I_AREA).trigger("change");
        }

        $('#i_area')
            .on('select2:selecting', function(e) {
                const value = e.params.args.data.id;
                T_I_AREA = value;
            })

        if (T_DFROM && T_DFROM !== '') {
            $("#dfrom").val(T_DFROM);
        }

        $('#dfrom').on('change', function() {
            T_DFROM = $('#dfrom').val();
        })

        if (T_DTO && T_DTO !== '') {
            $("#dto").val(T_DTO);
        }

        $('#dto').on('change', function() {
            T_DTO = $('#dto').val();
        })

        if (T_DTO_NOTA && T_DTO_NOTA !== '') {
            $("#dto_nota").val(T_DTO_NOTA);
        }

        $('#dto_nota').on('change', function() {
            T_DTO_NOTA = $('#dto_nota').val();
        })

        if (T_I_COA && T_I_COA !== '') {
            $("#i_coa").select2().val(T_I_COA).trigger("change");
        }

        $('#i_coa')
            .on('select2:selecting', function(e) {
                const value = e.params.args.data.id;
                T_I_COA = value;
            })
        
        if (T_PERIODE && T_PERIODE !== '') {
            $('#periode').val(T_PERIODE)
        }

        if (T_I_SUPPLIER_GROUP && T_I_SUPPLIER_GROUP !== '') {
            $("#i_supplier_group").select2().val(T_I_SUPPLIER_GROUP).trigger("change");
        }

        var currentYear = new Date().getFullYear();
        var minYear = currentYear - 3;
        $('#periode, .periode').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "yyyy-mm",
            todayBtn: "linked",
            startView: "months", // Start the view from the years
            minViewMode: "months", // Only show years
            minDate: new Date(minYear, 0), // January of minYear
            maxDate: new Date(currentYear, 11, 31)
        }).on('changeDate', function() {
            const periode = $(this).val();
            T_PERIODE = periode
        });
    }

    function getTemplateInputPeriodeYM() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Pilih Periode</label>
                    </div>
                    <div class="col-md-12"> 
                        <input class="form-control form-control-sm input-sm date" type="text" name="periode" id="periode" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>                        
                    </div>
                </div>`;
    }

    function getTemplateInputPeriodeYMDouble() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Pilih Periode</label>
                    </div>
                    <div class="col-md-6"> 
                        <input class="form-control form-control-sm input-sm date periode" type="text" name="dfrom" id="dfrom" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>                        
                    </div>
                    <div class="col-md-6"> 
                        <input class="form-control form-control-sm input-sm date periode" type="text" name="dto" id="dto" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>                        
                    </div>
                </div>`;
    }

    function getTemplateInputCheckNota() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Opsi Tanggal</label>
                    </div>
                    <div class="col-sm-6" style="display: flex; align-items: center;">
                        <label class="mr-2 text-muted" for="i_status_nota">Tgl Nota</label>
                        <input type="radio" id="i_status_nota" name="check_nota" value="nota" class="mb-2" checked>
                    </div>
                    <div class="col-sm-6" style="display: flex; align-items: center;">
                        <label class="mr-2 text-muted" for="i_status_nota_jatuh_tempo">Tgl Jatuh Tempo</label>
                        <input type="radio" id="i_status_nota_jatuh_tempo" name="check_nota" value="jatuh_tempo" class="mb-2">
                    </div> 
                </div>`;
    }

    function getTemplateInputArea() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Pilih Area</label>
                    </div>
                    <div class="col-sm-12">
                        <select class="form-control form-control-sm select2" id="i_area">
                            <option value="0" selected>All Area</option>
                            <?php if ($area->num_rows() > 0) {
                                foreach ($area->result() as $key) { ?>
                                    <option value="<?= $key->id; ?>"><?= $key->i_area.' ~ '.$key->e_area; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>  
                </div>`;
    }

    function getTemplateInputDateBy() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Berdasarkan Tanggal</label>
                    </div>
                    <div class="col-sm-12">
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("d-m-Y"); ?>" id="dto_nota" name="dto_nota" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-plus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
    }

    function getTemplateInputPeriode() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Pilih Periode</label>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("01-m-Y"); ?>" id="dfrom" name="dfrom" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1" autofocus="false">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-minus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("d-m-Y"); ?>" id="dto" name="dto" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1" autofocus="false">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-plus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
    }

    function getTemplateInputStatusDokumen() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Status Dokumen</label>
                    </div>
                    <div class="col-sm-6" style="display: flex; align-items: center;">
                        <label class="mr-2 text-muted" for="i_status">Final Approve</label>
                        <input type="radio" id="i_status" name="check" value="<?= encrypt_url('6');?>" class="mb-2" checked>
                    </div>
                    <div class="col-sm-6" style="display: flex; align-items: center;">
                        <label class="mr-2 text-muted" for="i_status_wait">Wait Approve</label>
                        <input type="radio" id="i_status_wait" name="check" value="<?= encrypt_url('1,2,3,6');?>" class="mb-2">
                    </div>
                </div>`;
    }

    function getTemplateInputCoa() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Pilih CoA</label>
                    </div>
                    <div class="col-sm-12">
                        <select class="form-control form-control-sm select2" id="i_coa">
                            <?php if ($bank->num_rows() > 0) {
                                foreach ($bank->result() as $key) { ?>
                                    <option value="<?= $key->i_coa; ?>"><?= $key->i_coa_id.' ~ '.$key->e_coa_name; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>  
                </div>`;
    }

    function getTemplateInputSupplierGroup() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Kategori Customer</label>
                    </div>
                    <div class="col-sm-12">
                        <select class="form-control form-control-sm select2" id="i_supplier_group">
                            <option value="">Semua Kategori</option>
                            <?php foreach (@$list_supplier_group->result() as $row) { ?>
                                    <option value="<?= $row->i_supplier_group ?>"><?= $row->e_supplier_group_name ?></option>
                            <?php } ?>
                        </select>
                    </div>  
                </div>`;
    }

    function getInputTemplate(id_laporan) {
        let html = ``;
        // kas/bank
        switch (id_laporan) {
            case 'exp_kas_bank': {
                html += getTemplateInputPeriode();
                html += getTemplateInputStatusDokumen();
                html += getTemplateInputCoa();
                break;
            }

            case 'exp_kas_all': {
                html += getTemplateInputPeriode();
                html += getTemplateInputStatusDokumen();
                break;
            }

            case 'exp_opname_nota':
            case 'exp_opname_meterai':
            case 'keterlambatan_percustomer':    
                {
                html += getTemplateInputDateBy();
                html += getTemplateInputStatusDokumen();
                html += getTemplateInputArea();
                html += getTemplateInputCheckNota();
                html += getTemplateInputSupplierGroup();
                break;
            }

            case 'alokasi_bm':
            case 'exp_ikhp':
            case 'ar-reportkartupiutang':    
            case 'daftar_bayar':    
            case 'setor_tunai':    
            {
                html += getTemplateInputPeriode();
                html += getTemplateInputStatusDokumen();
                html += getTemplateInputArea();
                html += getTemplateInputSupplierGroup();
                break;
            }

            case 'targetcollection':
            case 'targetcollectionsalesman':
            {
                html += getTemplateInputPeriodeYM();
                html += getTemplateInputSupplierGroup();
                break;   
            }

            case 'hitungplafon':
            {
                html += getTemplateInputPeriodeYMDouble();
                html += getTemplateInputStatusDokumen();
                html += getTemplateInputSupplierGroup();
                break;   
            }

            default : console.log(id_laporan)
            break;
        }
        
        return html;
    }

    // GLOBAL VARIABLE
    // var T_I_AREA, T_DTO_NOTA, T_DFROM, T_DTO, T_I_STATUS, T_I_STATUS_WAIT, T_I_COA;

    function view(id_laporan, title) {
        // element init
        let el_i_area;
        let el_dto_nota;
        let el_dfrom;
        let el_dto;
        let el_i_status;
        let el_i_status_wait;
        let el_i_coa;
        let el_i_supplier_group;

        let template = getInputTemplate(id_laporan);        

        Swal.fire({
            title: 'View',
            html: template,
            confirmButtonText: 'Submit',
            focusConfirm: false,
            didOpen: () => {
                // input type date
                Calendar('.date');
                $('.date').blur();
            },
            preConfirm: () => {
                const i_area = document?.getElementById('i_area')?.value ?? null;
                const dto_nota = document?.getElementById('dto_nota')?.value ?? null;
                const dfrom = document?.getElementById('dfrom')?.value ?? null;
                const dto = document?.getElementById('dto')?.value ?? null;
                const i_coa = document?.getElementById('i_coa')?.value ?? null;
                const check = $('input[name="check"]:checked').val() ?? null;
                const check_nota = $('input[name="check_nota"]:checked').val() ?? null;
                const periode = document?.getElementById('periode')?.value ?? null;
                const i_supplier_group = document?.getElementById('i_supplier_group')?.value ?? null;

                return { i_area, dto_nota, dfrom, dto, i_coa, check, check_nota, periode, i_supplier_group};
            }
        }).then((result) => {
                /** save option dipilih */
                T_I_AREA = result?.value?.i_area ;
                T_DTO_NOTA = result?.value?.dto_nota ;
                T_DFROM = result?.value?.dfrom ;
                T_DTO = result?.value?.dto ;
                T_I_COA = result?.value?.i_coa ;
                T_CHECK = result?.value?.check;
                T_PERIODE = result?.value?.periode;
                T_I_SUPPLIER_GROUP = result?.value?.i_supplier_group;
                /** */

                if (result.isConfirmed) {
                    const i_area = result?.value?.i_area ;
                    const dto_nota = result?.value?.dto_nota ;
                    const dfrom = result?.value?.dfrom ;
                    const dto = result?.value?.dto ;
                    const i_coa = result?.value?.i_coa ;
                    const check = result?.value?.check;
                    const check_nota = result?.value?.check_nota;
                    const periode = result?.value?.periode;
                    const i_supplier_group = result?.value?.i_supplier_group;
              
                    if (id_laporan == 'exp_ikhp' && i_area == 0) {
                        Swal.fire('Gagal :(', 'Harap Pilih Satu Area!', 'error');
                        return false;
                    }                    
    
                    const params = `?date_from=${dfrom}&date_to=${dto}&i_coa=${i_coa}&check=${check}&laporan=${id_laporan}&title=${title}&i_area=${i_area}&date_to_nota=${dto_nota}&check_nota=${check_nota}&periode=${periode}&i_supplier_group=${i_supplier_group}`;
                    const src = '<?= base_url($folder . '/cform/view_laporan'); ?>/' + params;                    
                    window.open(src, "title", "width="+screen.availWidth+",height="+screen.availHeight);
                }
        });

        $('.select2').select2({
            dropdownParent: $('.swal2-container'),
            minimumResultsForSearch: 15
        });

        // init opsi terakhir dipilih

        initLastOption();        
    }


    function unduh(id_laporan, title='Export') {
        let template = getInputTemplate(id_laporan);        

        Swal.fire({
            title: title,
            html: template,
            confirmButtonText: 'Submit',
            focusConfirm: false,
            didOpen: () => {
                // input type date
                Calendar('.date');
                $('.date').blur();
            },
            preConfirm: () => {
                const i_area = document?.getElementById('i_area')?.value ?? null;
                const dto_nota = document?.getElementById('dto_nota')?.value ?? null;
                const dfrom = document?.getElementById('dfrom')?.value ?? null;
                const dto = document?.getElementById('dto')?.value ?? null;
                const i_coa = document?.getElementById('i_coa')?.value ?? null;
                const check = $('input[name="check"]:checked').val() ?? null;
                const check_nota = $('input[name="check_nota"]:checked').val() ?? null;
                const periode = document?.getElementById('periode')?.value ?? null;
                const i_supplier_group = document?.getElementById('i_supplier_group')?.value ?? null;

                return { i_area, dto_nota, dfrom, dto, i_coa, check, check_nota, periode, i_supplier_group};
            }
        }).then((result) => {
                if (result.isConfirmed) {
                    const i_area = result?.value?.i_area ;
                    const dto_nota = result?.value?.dto_nota ;
                    const dfrom = result?.value?.dfrom ;
                    const dto = result?.value?.dto ;
                    const i_coa = result?.value?.i_coa ;
                    const check = result?.value?.check;
                    const check_nota = result?.value?.check_nota;
                    const periode = result?.value?.periode;
                    const i_supplier_group = result?.value?.i_supplier_group;
              
                    if (id_laporan == 'exp_ikhp' && i_area == 0) {
                        swal('Gagal :(', 'Harap Pilih Satu Area!', 'error');
                        return false;
                    }                    
                    
                    unduhExecute();
                }

        });

        $('.select2').select2({
            dropdownParent: $('.swal2-container'),
            minimumResultsForSearch: 15
        });

        // init opsi terakhir dipilih

        initLastOption();   

        const unduhExecute = function () {
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export_laporan'); ?>',
                data: {
                    'date_from': $('#dfrom').val(),
                    'date_to': $('#dto').val(),
                    'date_to_nota': $('#dto_nota').val(),
                    'i_coa': $('#i_coa').val(),
                    'i_area': $('#i_area').val(),
                    'laporan': id_laporan,
                    'check': $('input[name="check"]:checked').val(),
                    'check_nota': $('input[name="check_nota"]:checked').val(),
                    'periode': $('#periode').val(),
                    'i_supplier_group': $('#i_supplier_group').val()
                },
                beforeSend: function() {
                    showLoadingScreen(selectorLoading);
                },
                success: function(data) {
                    // console.log(data);
                    if (data.data === true) {
                        // console.log(data);
                        var $a = $("<a>");
                        $a.attr("href", data.file);
                        $("body").append($a);
                        $a.attr("download", data.nama_file);
                        $a[0].click();
                        $a.remove();
                        $(selectorLoading).unblock();
                    } else {
                        new swal('Maaf :(', 'Data untuk periode / supplier yang dpilih tidak ada ^_^ ', 'error');
                    }
                },
                error: function(response) {
                    swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                    $(selectorLoading).unblock();
                },
                complete: function(data) {
                    $(selectorLoading).unblock();
                }
            });            
        } 
    }
</script>