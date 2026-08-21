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

    .loader {
        border: 4px solid #f3f3f3; /* Light grey */
        /* border-top: 4px solid #3498db; Blue */
        border-top: 4px solid #AB8CE4; /* Blue */
        border-radius: 50%;
        width: 28px;
        height: 28px;
        animation: spin 2s linear infinite;
        display: none;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info shadow">
            <div class="panel-heading">
                <i class="fa fa-download mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
            </div>
            <div class="panel-body">
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <!-- <h2 class="text-center text-uppercase text-muted"><strong>Laporan Pembelian</strong></h2> -->
                        <table id="tabledatax" class="table color-table inverse-table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                            <thead>
                                <tr>
                                    <th width="5%;" class="text-center">No</th>
                                    <th width="55%">Nama Menu</th>
                                    <th width="20%" class="text-center">View</th>
                                    <th width="20%" class="text-center">Export</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 0;
                                if (get_all_role_laporan($this->i_menu)->num_rows() > 0) { ?>
                                    <?php foreach (get_all_role_laporan($this->i_menu)->result() as $key) {
                                        $action = $key->e_name;
                                        ++$i; ?>
                                        <tr>
                                            <td class="text-center"><label class="mt-2"><?= $i; ?></label></td>
                                            <td><label class="mt-2"><?= $key->e_menu; ?></label></td>
                                            <td>
                                                <?php if (strpos($action, "Read") !== false) { ?>
                                                    <button type="button" onclick="loadFilter('<?= $key->e_folder; ?>', '<?= $key->e_menu; ?>' , '<?= $key->e_filter_type; ?>', 'view');" class="btn btn-outline btn-sm btn-block btn-info">
                                                        <strong><i class="fa fa-file-text-o fa-2x text-info mr-2" aria-hidden="true"></i><?= $key->e_menu; ?><i class="fa fa-eye fa-lg ml-2"></i></strong>
                                                    </button>
                                                <?php } else { ?>
                                                    <strong>Tidak memiliki akses lihat</strong>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php if (strpos($action, "Download") !== false) { ?>
                                                    <button type="button" onclick="loadFilter('<?= $key->e_folder; ?>', '<?= $key->e_menu; ?>' , '<?= $key->e_filter_type; ?>', 'download');" class="btn btn-outline btn-sm btn-block btn-success">
                                                        <strong><i class="fa fa-file-excel-o fa-2x text-success mr-2" aria-hidden="true"></i></i><?= $key->e_menu; ?><i class="fa fa-download fa-lg ml-2"></i></strong>
                                                    </button>
                                                <?php } else { ?>
                                                    <strong>Tidak memiliki akses unduh</strong>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        Calendar('.date');
        popover();
        // initActionSimpanHPP();

        var $table = $('#tabledatax');

        function buildTable(elm) {
            elm.bootstrapTable('destroy').bootstrapTable({
                height: 500,
                // columns          : columns,
                // data             : data,
                search: true,
                showColumns: true,
                // showToggle       : true,
                // clickToSelect    : true,
                /* fixedColumns: true,
                fixedNumber: 2, */
                // fixedRightNumber: 1
            })
        }

        $(function() {
            buildTable($table)
        });
    });

    function disableF5(e) {
        if ((e.which || e.keyCode) == 116) e.preventDefault();
    };

    $(document).on("keydown", disableF5);

    // function unduh(id_laporan) {
    //     const selectorLoading = '#page-wrapper';
    //     let i_area = $('#i_area').val();
    //     if (id_laporan == 'exp_ikhp' && i_area == 0) {
    //         swal('Gagal :(', 'Harap Pilih Satu Area!', 'error');
    //         return false;
    //     }
    //     $.ajax({
    //         type: 'POST',
    //         dataType: 'json',
    //         url: '<?= base_url($folder . '/cform/export_laporan'); ?>',
    //         data: {
    //             'date_from': $('#dfrom').val(),
    //             'date_to': $('#dto').val(),
    //             'date_to_nota': $('#dto_nota').val(),
    //             'i_coa': $('#i_coa').val(),
    //             'i_area': $('#i_area').val(),
    //             'laporan': id_laporan,
    //             'check': $('input[name="check"]:checked').val(),
    //             'check_nota': $('input[name="check_nota"]:checked').val(),
    //             'i_bagian': $('#i_bagian').val(),
    //             'i_supplier_group': $('#i_supplier_group').val(),
    //         },
    //         beforeSend: function() {
    //             showLoadingScreen(selectorLoading);
    //         },
    //         success: function(result) {
    //             // console.log(data);
    //             /*
    //             if (data.data === true) {
    //                 //console.log(data);
    //                 var $a = $("<a>");
    //                 $a.attr("href", data.file);
    //                 $("body").append($a);
    //                 $a.attr("download", data.nama_file);
    //                 $a[0].click();
    //                 $a.remove();
    //                 $(selectorLoading).unblock();
    //             } else {
    //                 new swal('Maaf :(', 'Data untuk periode / kategori yang dipilih tidak ada ^_^ ', 'error');
    //             }
    //             */
    //             if (result?.status === 'success') {
    //                 var $a = $("<a>");
    //                 $a.attr("href", result?.data.file);
    //                 $("body").append($a);
    //                 $a.attr("download", result?.data.nama_file);
    //                 $a[0].click();
    //                 $a.remove();
    //                 $(selectorLoading).unblock();
    //             } else {
    //                 new swal('Maaf :(', 'Data untuk periode / kategori yang dipilih tidak ada ^_^ ', 'error');
    //             }
                
    //         },
    //         error: function(response) {
    //             new swal('Gagal :(', 'Gagal Export Laporan ', 'error');
    //             $(selectorLoading).unblock();
    //         },
    //         complete: function(data) {
    //             $(selectorLoading).unblock();
    //         }
    //     });
    // }

    // function showLoadingScreen(selector) {
    //     //include block.js for using this
    //     $(selector).block({            
    //         // message: '<img src="' + base_url + '/assets/images/loading1.gif" alt="loading" / style="width:5vh !important;"><h1 class="h5 text-white">L o a d i n g</h1>',
    //         message: 'L o a d i n g',
    //         centerX: false,
    //         centerY: false,
    //         overlayCSS: {
    //             // backgroundColor: "#fff",
    //             opacity: 0.8,
    //             cursor: "wait",
    //         },
    //         css: {
    //             border: 0,
    //             padding: 0,
    //             backgroundColor: "none",
    //         }
    //     });
    // }

    // function view(id_laporan, title) {
    //     const src = '<?= base_url($folder . '/cform/view_laporan'); ?>/?date_from='+ $('#dfrom').val() + "&date_to=" + $('#dto').val() + "&i_bagian=" + $('#i_bagian').val() + "&check=" + $('input[name="check"]:checked').val() + "&laporan=" + id_laporan+ "&title=" + title + "&i_supplier_group=" + $('#i_supplier_group').val();
    //     console.log(src);
    //     window.open(src, "title", "width="+screen.availWidth+",height="+screen.availHeight)
    // }

    // function view(id_laporan, title) {
        
    //     // element init
    //     let el_i_area;
    //     let el_dto_nota;
    //     let el_dfrom;
    //     let el_dto;
    //     let el_i_status;
    //     let el_i_status_wait;
    //     let el_i_coa;
    //     let el_i_supplier_group;

    //     let template = getInputTemplate(id_laporan);        
        
    //     Swal.fire({
    //         title: 'View',
    //         html: template,
    //         confirmButtonText: 'View',
    //         focusConfirm: false,
    //         didOpen: () => {
    //             // input type date
    //             Calendar('.date');
    //             $('.date').blur();
    //         },
    //         preConfirm: () => {
    //             const i_area = document?.getElementById('i_area')?.value ?? null;
    //             const dto_nota = document?.getElementById('dto_nota')?.value ?? null;
    //             const dfrom = document?.getElementById('dfrom')?.value ?? null;
    //             const dto = document?.getElementById('dto')?.value ?? null;
    //             const i_coa = document?.getElementById('i_coa')?.value ?? null;
    //             const check = $('input[name="check"]:checked').val() ?? null;
    //             const check_nota = $('input[name="check_nota"]:checked').val() ?? null;
    //             const periode = document?.getElementById('periode')?.value ?? null;
    //             const i_supplier_group = document?.getElementById('i_supplier_group')?.value ?? null;

    //             return { i_area, dto_nota, dfrom, dto, i_coa, check, check_nota, periode, i_supplier_group};
    //         }
    //     }).then((result) => {
    //             /** save option dipilih */
    //             T_I_AREA = result?.value?.i_area ;
    //             T_DTO_NOTA = result?.value?.dto_nota ;
    //             T_DFROM = result?.value?.dfrom ;
    //             T_DTO = result?.value?.dto ;
    //             T_I_COA = result?.value?.i_coa ;
    //             T_CHECK = result?.value?.check;
    //             T_PERIODE = result?.value?.periode;
    //             T_I_SUPPLIER_GROUP = result?.value?.i_supplier_group;
    //             /** */

    //             if (result.isConfirmed) {
    //                 const i_area = result?.value?.i_area ;
    //                 const dto_nota = result?.value?.dto_nota ;
    //                 const dfrom = result?.value?.dfrom ;
    //                 const dto = result?.value?.dto ;
    //                 const i_coa = result?.value?.i_coa ;
    //                 const check = result?.value?.check;
    //                 const check_nota = result?.value?.check_nota;
    //                 const periode = result?.value?.periode;
    //                 const i_supplier_group = result?.value?.i_supplier_group;
              
    //                 if (id_laporan == 'exp_ikhp' && i_area == 0) {
    //                     Swal.fire('Gagal :(', 'Harap Pilih Satu Area!', 'error');
    //                     return false;
    //                 }                    
    
    //                 const params = `?date_from=${dfrom}&date_to=${dto}&i_coa=${i_coa}&check=${check}&laporan=${id_laporan}&title=${title}&i_area=${i_area}&date_to_nota=${dto_nota}&check_nota=${check_nota}&periode=${periode}&i_supplier_group=${i_supplier_group}`;
    //                 const src = '<?php // base_url($folder . '/cform/view_laporan'); ?>/' + params;                    
    //                 window.open(src, "title", "width="+screen.availWidth+",height="+screen.availHeight);
    //             }
    //     });

    //     $('.select2').select2({
    //         dropdownParent: $('.swal2-container'),
    //         minimumResultsForSearch: 15
    //     });

    //     // init opsi terakhir dipilih

    //     initLastOption();

    //     /*** aksi untuk simpan HPP */
    //     initActionSimpanHPP();
        
    //     /** HITUNG MUTASI HPP */
    //     $(document).on('click', '#hitungMutasiHPP', function () {
    //         $.ajax({
    //             type: 'POST',
    //             dataType: 'json',
    //             url: '<?php // base_url($folder . '/cform/hitungMutasiHPP'); ?>',
    //             data: {
    //                 'periode': $('#periode').val()
    //             },
    //             success: function(data) {
    //                 if ($('.popover')) {
    //                     $('.popover').remove();
    //                 }
    //                 $('#hitungMutasiHPP').parent().html(data.message);
    //                 $('#loader').css({"display":"none"});
    //             },
    //             error: function(response) {
    //                 console.log('error');
    //             }
    //         });
    //     });
    // }

    // function showModalUpload(id_laporan, title) {
    //     /** delete old Modal */
    //     const oldModal = $('#myModal');
    //     if (oldModal) {
    //         oldModal.remove();
    //     }

    //     /** params */
    //     let dto = $('#dto').val();
    //     let e_mutasi_periode = formatYm(dto);
    //     let i_bagian = $('#i_bagian').val();
    //     let e_bagian_name = $('#i_bagian').select2('data')[0].text;

    //     let html = `
    //             <div class="modal" id="myModal" role="dialog">
    //                 <div class="modal-dialog modal-lg">
    //                   <!-- Modal content-->
    //                     <div class="modal-content">
    //                         <div class="modal-header">
    //                             <button type="button" class="close" data-dismiss="modal">&times;</button>
    //                             <h4 class="modal-title" style="text-align:center;"><b>Template Import - ${title}</b></h4>
    //                         </div>
    //                         <div class="modal-body">
    //                             <div class="row">
    //                                 <div class="col-6">
    //                                     <label>Periode</label>
    //                                     <input type="text" value="${e_mutasi_periode}" id="e_mutasi_periode" name="e_mutasi_periode" class="form-control date input-sm ym" readonly>
    //                                 </div>   
    //                                 <div class="col-6">
    //                                     <label>Bagian</label>
    //                                     <input type="hidden" value="${i_bagian}" id="i_bagian" name="i_bagian" class="form-control date input-sm" readonly>
    //                                     <input type="text" value="${e_bagian_name}" id="e_bagian_name" name="e_bagian_name" class="form-control date input-sm" readonly>
    //                                 </div>
    //                             </div>                            
    //                         </div>
    //                         <div class="modal-body">
    //                             <div class="row">
    //                                 <div class="col-6">
    //                                     <label style="display:block;">Download template</label>
    //                                     <button type="button" id="download_template" class="btn btn-primary btn-sm">download</button>
    //                                 </div>
    //                             </div>
    //                         </div>
    //                         <div class="modal-body mb-5">
    //                             <div class="row">
    //                                 <div class="col-6">
    //                                     <label>Import file</label>
    //                                     <input type="file" id="fileInput" class="form-control date input-sm">                                        
    //                                 </div>                                    
    //                                 <div class="col-6" style="display:flex; justify-content: flex-start; align-items: flex-end;">
    //                                     <button type="button" id="upload_template" class="btn btn-primary btn-sm" style="height: fit-content">Import</button>
    //                                     <div id="loader" class="loader ml-4"></div>
    //                                 </div>
    //                             </div>
    //                         </div>
    //                     </div>
    //                 </div>
    //             </div>        
    //     `;

        
    //     $('body').append(html);

    //     /** init function  */        
    //     $('.date.ym').datepicker({
    //         format: "yyyy-mm",  
    //         startView: "months", 
    //         minViewMode: "months",
    //         autoclose: true
    //     });

    //     $('#download_template').on('click', function() {
    //         const url = '<?php // base_url($folder . '/cform/download_template'); ?>/?e_mutasi_periode='+ e_mutasi_periode + "&i_bagian=" + i_bagian + "&id_laporan=" + id_laporan+ "&title=" + title;
    //         window.open(url)
    //     });

    //     $('#upload_template').on('click', function() {
    //         const url = '<?php // base_url($folder . '/cform/upload_template'); ?>';
    //         const fileInput = document.getElementById('fileInput');
    //         const file = fileInput.files[0];

    //         if (!file) {
    //             alert("Please select a file to upload.");
    //             return;
    //         }

    //         $('#loader').css({"display":"block"});

    //         const formData = new FormData();
    //         formData.append('file', file);
    //         formData.append('e_mutasi_periode', e_mutasi_periode);
    //         formData.append('i_bagian', i_bagian);
    //         formData.append('id_laporan', id_laporan);

    //         fetch(url, { 
    //             method: 'POST',
    //             body: formData
    //         })
    //         .then(response => response.json())
    //         .then(data => {
    //             console.log('Success:', data);
    //             $('#upload_template').parent().html(data.message);
    //             // $('#upload_template').remove();
    //             $('#loader').css({"display":"none"});
    //         })
    //         .catch(error => {
    //             console.error('Error:', error);
    //             $('#loader').css({"display":"none"});
    //         });
    //     })

    //     $('#myModal').modal('show');
    // }

    // function formatYm(dmY) {
    //     let arr = dmY.split('-');
    //     return `${arr[2]}-${arr[1]}`;
    // }

    // var T_I_AREA, T_DTO_NOTA, T_DFROM, T_DTO, T_I_STATUS, T_I_STATUS_WAIT, T_I_COA, T_PERIODE, T_I_SUPPLIER_GROUP;

    // function initLastOption() {
    //     if (T_I_AREA && T_I_AREA !== ''){
    //         $("#i_area").select2().val(T_I_AREA).trigger("change");
    //     }

    //     $('#i_area')
    //         .on('select2:selecting', function(e) {
    //             const value = e.params.args.data.id;
    //             T_I_AREA = value;
    //         })

    //     if (T_DFROM && T_DFROM !== '') {
    //         $("#dfrom").val(T_DFROM);
    //     }

    //     $('#dfrom').on('change', function() {
    //         T_DFROM = $('#dfrom').val();
    //     })

    //     if (T_DTO && T_DTO !== '') {
    //         $("#dto").val(T_DTO);
    //     }

    //     $('#dto').on('change', function() {
    //         T_DTO = $('#dto').val();
    //     })

    //     if (T_DTO_NOTA && T_DTO_NOTA !== '') {
    //         $("#dto_nota").val(T_DTO_NOTA);
    //     }

    //     $('#dto_nota').on('change', function() {
    //         T_DTO_NOTA = $('#dto_nota').val();
    //     })

    //     if (T_I_COA && T_I_COA !== '') {
    //         $("#i_coa").select2().val(T_I_COA).trigger("change");
    //     }

    //     $('#i_coa')
    //         .on('select2:selecting', function(e) {
    //             const value = e.params.args.data.id;
    //             T_I_COA = value;
    //         })
        
    //     if (T_PERIODE && T_PERIODE !== '') {
    //         $('#periode').val(T_PERIODE)
    //     }

    //     if (T_I_SUPPLIER_GROUP && T_I_SUPPLIER_GROUP !== '') {
    //         $("#i_supplier_group").select2().val(T_I_SUPPLIER_GROUP).trigger("change");
    //     }

    //     var currentYear = new Date().getFullYear();
    //     var minYear = currentYear - 3;
    //     $('#periode, .periode').datepicker({
    //         language: "id",
    //         locale: "id",
    //         autoclose: true,
    //         todayHighlight: true,
    //         format: "yyyy-mm",
    //         todayBtn: "linked",
    //         startView: "months", // Start the view from the years
    //         minViewMode: "months", // Only show years
    //         minDate: new Date(minYear, 0), // January of minYear
    //         maxDate: new Date(currentYear, 11, 31)
    //     }).on('changeDate', function() {
    //         const periode = $(this).val();
    //         T_PERIODE = periode
    //     });
    // }

    // function initActionSimpanHPP() {        
    //     const btn = $('#btn-hitung-hpp');
    //     if (btn) {
    //         btn.on('click', function() {
    //             const url = '<?php // base_url($folder . '/cform/hitung_hpp'); ?>';
    //             const periode = $('#periode').val();

    //             if (!periode) {
    //                 alert("Periode belum dipilih!");
    //                 return;
    //             }

    //             $('#loader').css({"display":"block"});

    //             const formData = new FormData();
    //             formData.append('i_periode', periode);

    //             fetch(url, { 
    //                 method: 'POST',
    //                 body: formData
    //             })
    //             .then(response => response.json())
    //             .then(data => {
    //                 console.log('Success:', data);
    //                 // $('#btn-hitung-hpp').remove();
    //                 if ($('.popover')) {
    //                     $('.popover').remove();
    //                 }
    //                 $('#btn-hitung-hpp').parent().html(data.message);
    //                 $('#loader').css({"display":"none"});
    //             })
    //             .catch(error => {
    //                 console.error('Error:', error);
    //                 $('#loader').css({"display":"none"});
    //             });
    //         });
    //     }
    // }

    // $(document).on('click', '#btn-hitung-hpp', function() {
    // })


    

</script>