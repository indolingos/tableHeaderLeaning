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
                                        ['params' => 'exp_mutasi_internal_makloon', 'title' => 'Mutasi Proses Internal dan Makloon', 'color' => 'success'],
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
        });
    }

    //GLOBAL VARIABLE
    var T_DFROM, T_DTO, T_I_STATUS, T_I_BAGIAN;

    function initLastOption() {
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

        if (T_I_BAGIAN && T_I_BAGIAN !== '') {
            $("#i_bagian").select2().val(T_I_BAGIAN).trigger("change");
        }

        if (T_I_STATUS && T_I_STATUS !== '') {
            $("#i_status").select2().val(T_I_STATUS).trigger("change");
        }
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
                        <label class="mt-2">Status Document</label>
                    </div>
                    <div class="col-sm-12">
                        <select class="form-control form-control-sm select2" id="i_status">
                            <option value="<?= encrypt_url('1,2,3,6');?>" selected>All Status</option>
                            <option value="<?= encrypt_url('1');?>">Draft</option>
                            <option value="<?= encrypt_url('2');?>">Wait Approval</option>
                            <option value="<?= encrypt_url('6');?>">Final Approve</option>
                        </select>
                    </div>  
                </div>`;
    }

    function getTemplateInputBagian() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Pilih Gudang</label>
                    </div>
                    <div class="col-sm-12">
                        <select class="form-control form-control-sm select2" id="i_bagian">
                            <?php foreach (@$list_bagian->result() as $row) { ?>
                                    <option value="<?= $row->i_bagian ?>"><?= $row->e_bagian_name ?></option>
                            <?php } ?>
                        </select>
                    </div>  
                </div>`;
    }

    function getInputTemplate(id_laporan) {
        let html = ``;
        // kas/bank
        switch (id_laporan) {
            case 'exp_mutasi_internal_makloon': {
                html += getTemplateInputPeriode();
                html += getTemplateInputStatusDokumen();
                // html += getTemplateInputBagian();
                break;
            }

            /* case 'exp_kas_all': {
                html += getTemplateInputPeriode();
                html += getTemplateInputStatusDokumen();
                break;
            }

            case 'exp_opname_nota': {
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
            } */

            default : console.log(id_laporan)
            break;
        }
        
        return html;
    }

    // GLOBAL VARIABLE
    // var T_I_AREA, T_DTO_NOTA, T_DFROM, T_DTO, T_I_STATUS, T_I_STATUS_WAIT, T_I_COA;

    function view(id_laporan, title) {
        // element init
        let el_dfrom;
        let el_dto;
        let el_i_status;
        let el_i_bagian;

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
                const dfrom = document?.getElementById('dfrom')?.value ?? null;
                const dto = document?.getElementById('dto')?.value ?? null;
                const i_bagian = document?.getElementById('i_bagian')?.value ?? null;
                const i_status = document?.getElementById('i_status')?.value ?? null;

                return { dfrom, dto, i_bagian, i_status};
            }
        }).then((result) => {
                /** save option dipilih */
                T_DFROM = result?.value?.dfrom ;
                T_DTO = result?.value?.dto ;
                T_i_bagian = result?.value?.i_bagian;
                T_i_status = result?.value?.i_status;
                /** */

                if (result.isConfirmed) {
                    const dfrom = result?.value?.dfrom ;
                    const dto = result?.value?.dto ;
                    const i_bagian = result?.value?.i_bagian;
                    const i_status = result?.value?.i_status;
              
                    /* if (id_laporan == 'exp_ikhp' && i_area == 0) {
                        Swal.fire('Gagal :(', 'Harap Pilih Satu Area!', 'error');
                        return false;
                    }           */          
    
                    const params = `?date_from=${dfrom}&date_to=${dto}&laporan=${id_laporan}&title=${title}&i_bagian=${i_bagian}&i_status=${i_status}`;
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
                const dfrom = document?.getElementById('dfrom')?.value ?? null;
                const dto = document?.getElementById('dto')?.value ?? null;
                const i_bagian = document?.getElementById('i_bagian')?.value ?? null;
                const i_status = document?.getElementById('i_status')?.value ?? null;

                return { dfrom, dto, i_bagian, i_status};
            }
        }).then((result) => {
                if (result.isConfirmed) {
                    const dfrom = result?.value?.dfrom ;
                    const dto = result?.value?.dto ;
                    const i_bagian = result?.value?.i_bagian;
                    const i_status = result?.value?.i_status;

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
                    'i_status': $('#i_status').val(),
                    'laporan': id_laporan,
                    'i_bagian': $('#i_bagian').val()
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
                        new swal('Maaf :(', 'Data untuk periode yang dpilih tidak ada ^_^ ', 'error');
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