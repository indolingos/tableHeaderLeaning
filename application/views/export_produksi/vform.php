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
            border: 4px solid #f3f3f3;
            /* Light grey */
            /* border-top: 4px solid #3498db; Blue */
            border-top: 4px solid #AB8CE4;
            /* Blue */
            border-radius: 50%;
            width: 28px;
            height: 28px;
            animation: spin 2s linear infinite;
            display: none;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info shadow">
                <div class="panel-heading">
                    <i class="fa fa-download mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
                </div>
                <div class="panel-body justify-content-center">

                    <?php /*
                <div class="d-none row justify-content-center mb-2">
                    <div class="col-sm-2 text-right">
                        <!-- <span class="text-right">Periode : </span> -->
                        <label class="mt-2">SELECT PERIODE</label>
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
                    <div class="col-sm-3">
                        <select class="form-control form-control-sm select2" id="i_bagian">
                            <?php /* if ($bagian->num_rows() > 0) {
                                foreach ($bagian->result() as $key) { ?>
                                    <option value="<?= $key->i_bagian; ?>"><?= $key->i_bagian.' ~ '.$key->e_bagian_name; ?></option>
                            <?php }
                            } */ /*
                            foreach (@$bagian as $row) { ?>
                                <option value="<?= $row['i_bagian'] ?>"><?= $row['i_bagian'] . ' ~ '. $row['e_bagian_name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <!-- dynamic filter -->
                <!-- unit jahit all -->
                <div class="d-none row justify-content-center mb-4" id="toggle_filter_jahit" style="display: none;">
                    <div class="col-sm-2" style="display: flex; justify-content: flex-end;">
                        <label class="mt-2" style="align-self: self-end;">FILTER JAHIT (ALL)</label>
                    </div>
                    <div class="col-sm-2 text-right">
                        <label class="mr-2" for="filter_jahit_all">Internal & Eksternal</label>
                        <input type="radio" id="filter_jahit_all" name="filter_jahit[jenis]" value="0" class="mt-4" checked>
                    </div>
                    <div class="col-sm-1 text-center">
                        <label class="mr-2" for="filter_jahit_all_internal">Internal</label>
                        <input type="radio" id="filter_jahit_all_internal" name="filter_jahit[jenis]" value="1" class="mt-4">
                    </div>
                    <div class="col-sm-1 text-left">
                        <label class="mr-2" for="filter_jahit_all_eksternal">Eksternal</label>
                        <input type="radio" id="filter_jahit_all_eksternal" name="filter_jahit[jenis]" value="2" class="mt-4">
                    </div>
                    <div class="col-sm-3 text-left" id="filter_jahit_all_eksternal_bagian_wrapper">
                        <select class="form-control form-control-sm select2" name="filter_jahit[i_bagian]" id="filter_jahit_all_eksternal_bagian"></select>
                    </div>
                </div>
                <!-- end dynamic filter -->
                <div class="d-none row justify-content-center mb-2">
                    <div class="col-sm-2 text-right">
                        <label class="mt-2">STATUS DOCUMENT</label>
                    </div>
                    <div class="col-sm-3">
                        <select class="form-control form-control-sm select2" name="check" id="i_status">
                            <option value="<?= encrypt_url('1,2,3,6') ?>">All</option>
                            <option value="<?= encrypt_url('6') ?>" selected>Final Approve</option>
                            <option value="<?= encrypt_url('2') ?>">Wait Approve</option>
                            <option value="<?= encrypt_url('1') ?>">Draft</option>
                        </select>
                    </div>
                </div>
                */ ?>

                    <div class="form-group">
                        <div class="col-sm-12">
                            <div class="table-responsive">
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
    </div>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                minimumResultsForSearch: 15
            });
            Calendar('.date');
            popover();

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

            // $('#i_bagian').change(function(event) {
            //     const isUnitJahitAll = $(this).val() == 'UJ000';

            //     // toggle hide filter jahit
            //     $('#toggle_filter_jahit').hide();
            //     if (isUnitJahitAll) {
            //         $('#toggle_filter_jahit').show();
            //     }
            // });

            // $('input[name="filter_jahit[jenis]"]').on('change', function() {
            //     const selectedValue = parseInt($(this).val());
            //     switch (selectedValue) {
            //         case 2: {
            //             $('#filter_jahit_all_eksternal_bagian_wrapper').fadeIn();
            //             $('#filter_jahit_all_eksternal_bagian').val(0).trigger('change');
            //             break;
            //         }

            //         default:
            //             $('#filter_jahit_all_eksternal_bagian_wrapper').fadeOut();
            //             $('#filter_jahit_all_eksternal_bagian').val('').trigger('change');
            //         break;
            //     }
            // });

            // $("#filter_jahit_all_eksternal_bagian").select2({
            //     placeholder: 'Pilih Bagian Eksternal',
            //     width: '100%',
            //     allowClear: true,
            //     ajax: {
            //         url: '<?= base_url($folder . '/cform/get_list_bagian_unit_jahit_eksternal'); ?>',
            //         dataType: 'json',
            //         delay: 250,
            //         data: function (params) {
            //             var query = {
            //                 q: params.term,
            //                 dfrom : $('#dfrom').val(),
            //                 dto : $('#dto').val(),
            //             }
            //             return query;
            //         },
            //         processResults: function (result) {
            //             const data = mergeLabel(result);
            //             return {
            //                 results: data,
            //             };
            //         },
            //         cache: false
            //     }
            // })

        });

        function disableF5(e) {
            if ((e.which || e.keyCode) == 116) e.preventDefault();
        };

        $(document).on("keydown", disableF5);

        // function unduh(id_laporan) {
        //     const selectorLoading = '#page-wrapper';
        //     $.ajax({
        //         type: 'POST',
        //         dataType: 'json',
        //         url: '<?= base_url($folder . '/cform/export_laporan'); ?>',
        //         data: {
        //             'date_from': $('#dfrom').val(),
        //             'date_to': $('#dto').val(),
        //             'laporan': id_laporan,
        //             'check': $('select[name="check"]').val(),
        //             // 'check': $('input[name="check"]:checked').val(),
        //             'i_bagian': $('#i_bagian').val()
        //         },
        //         beforeSend: function() {
        //             showLoadingScreen(selectorLoading);
        //         },
        //         success: function(data) {
        //             console.log(data);
        //             if (data.data === true) {
        //                 console.log(data);
        //                 var $a = $("<a>");
        //                 $a.attr("href", data.file);
        //                 $("body").append($a);
        //                 $a.attr("download", data.nama_file);
        //                 $a[0].click();
        //                 $a.remove();
        //                 $(selectorLoading).unblock();
        //             } else {
        //                 new swal('Maaf :(', 'Data untuk periode / supplier yang dpilih tidak ada ^_^ ', 'error');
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
        //     const src = '<?= base_url($folder . '/cform/view_laporan'); ?>/?date_from='+ $('#dfrom').val() + "&date_to=" + $('#dto').val() + "&i_bagian=" + $('#i_bagian').val() + "&i_supplier=" + $('#i_supplier').val() + "&i_type=" + $('#i_type').val() + "&check=" + $('select[name="check"]').val() + "&laporan=" + id_laporan+ "&title=" + title;
        //     console.log(src);
        //     window.open(src, "title", "width="+screen.availWidth+",height="+screen.availHeight)
        // }

        // function showModalUpload(id_laporan, title) {
        //     /** delete old Modal */
        //     const oldModal = $('#myModal');
        //     if (oldModal) {
        //         oldModal.remove();
        //     }

        //     /** params */
        //     let dto = $('#dto').val();
        //     if (!dto) {
        //         let today = new Date();
        //         dto = today.toLocaleDateString('id-ID', {
        //             day: '2-digit',
        //             month: '2-digit',
        //             year: 'numeric'
        //         }).split('/').join('-');
        //     }
        //     console.log(dto); 
        //     let e_mutasi_periode = formatYm(dto);
        //     let i_bagian;
        //     let i_supplier;
        //     let i_type;
        //     // let i_bagian = $('#i_bagian').val();
        //     // let e_bagian_name = $('#i_bagian').select2('data')[0].text;

        //     let selectSupplierOrBagian = `
        //         <div class="col-6">
        //             <label>Bagian</label>
        //             <select class="form-control input-sm select2" id="u_i_bagian" name="u_i_bagian">
        //                 <option value="">Pilih Bagian</option>
        //             </select>                
        //         </div>
        //     `;

        //     if(title.toLowerCase().includes('makloon')) {
        //         selectSupplierOrBagian = `
        //             <div class="col-3">
        //                 <label>Type</label>
        //                 <select class="form-control input-sm select2" id="u_i_type" name="u_i_type">
        //                     <option value="">Pilih Type</option>
        //                 </select>                
        //             </div>
        //             <div class="col-3">
        //                 <label>Supplier</label>
        //                 <select class="form-control input-sm select2" id="u_i_supplier" name="u_i_supplier">
        //                     <option value="">Pilih Supplier</option>
        //                 </select>                
        //             </div>
        //         `;
        //     }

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
        //                                 <div class="col-3">
        //                                     <label>Periode</label>
        //                                     <input type="text" value="${e_mutasi_periode}" id="e_mutasi_periode" name="e_mutasi_periode" class="form-control date input-sm ym" readonly>
        //                                 </div>
        //                                 ${selectSupplierOrBagian}
        //                                 <div class="col-3">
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
        //     }).on('change', function() {
        //         // console.log($(this).val());
        //         e_mutasi_periode = $(this).val();
        //     });

        //     $("#u_i_bagian").select2({
        //         placeholder: 'Pilih Bagian',
        //         width: '100%',
        //         allowClear: false,
        //         ajax: {
        //             url: "<?= base_url($folder . '/cform/get_list_bagian_import'); ?>",
        //             dataType: 'json',
        //             delay: 250,
        //             data: function (params) {
        //                 var query = {
        //                     q: params.term,
        //                 }
        //                 return query;
        //             },
        //             processResults: function (result) {
        //                 const data = mergeLabel(result?.data);
        //                 return {
        //                     results: data,
        //                 };
        //             },
        //             cache: false
        //         }
        //     });
        //     $('#u_i_bagian').on('change', function() {
        //         i_bagian = $(this).val();
        //     })

        //     $("#u_i_type").select2({
        //         placeholder: 'Pilih Type',
        //         width: '100%',
        //         allowClear: false,
        //         ajax: {
        //             url: "<?= base_url($folder . '/cform/get_list_type_import'); ?>",
        //             dataType: 'json',
        //             delay: 250,
        //             data: function (params) {
        //                 var query = {
        //                     q: params.term,
        //                 }
        //                 return query;
        //             },
        //             processResults: function (result) {
        //                 const data = mergeLabel(result?.data);
        //                 return {
        //                     results: data,
        //                 };
        //             },
        //             cache: false
        //         }
        //     });
        //     $('#u_i_type').on('change', function() {
        //         i_type = $(this).val();
        //     })

        //     $("#u_i_supplier").select2({
        //         placeholder: 'Pilih Supplier',
        //         width: '100%',
        //         allowClear: false,
        //         ajax: {
        //             url: "<?= base_url($folder . '/cform/get_list_supplier_import'); ?>",
        //             dataType: 'json',
        //             delay: 250,
        //             data: function (params) {
        //                 var query = {
        //                     q: params.term,
        //                 }
        //                 return query;
        //             },
        //             processResults: function (result) {
        //                 const data = mergeLabel(result?.data);
        //                 return {
        //                     results: data,
        //                 };
        //             },
        //             cache: false
        //         }
        //     });
        //     $('#u_i_supplier').on('change', function() {
        //         i_supplier = $(this).val();
        //     })

        //     $('#download_template').on('click', function() {
        //         if(title.toLowerCase().includes('makloon')) {
        //             if (i_supplier == null || i_supplier == '') {
        //                 alert("Pilih Supplier terlebih dahulu.");
        //                 return;
        //             }
        //             if (i_type == null || i_type == '') {
        //                 alert("Pilih Type terlebih dahulu.");
        //                 return;
        //             }
        //         } else {
        //             if (i_bagian == null || i_bagian == '') {
        //                 alert("Pilih Bagian terlebih dahulu.");
        //                 return;
        //             }
        //         }
        //         const url = '<?= base_url($folder . '/cform/download_template'); ?>/?e_mutasi_periode='+ e_mutasi_periode + "&i_bagian=" + i_bagian + "&id_laporan=" + id_laporan+ "&title=" + title + "&i_supplier=" + i_supplier + "&i_type=" + i_type;
        //         window.open(url)
        //     });

        //     $('#upload_template').on('click', function() {
        //         if(title.toLowerCase().includes('makloon')) {
        //             if (i_supplier == null || i_supplier == '') {
        //                 alert("Pilih Supplier terlebih dahulu.");
        //                 return;
        //             }
        //             if (i_type == null || i_type == '') {
        //                 alert("Pilih Type terlebih dahulu.");
        //                 return;
        //             }
        //         } else {
        //             if (i_bagian == null || i_bagian == '') {
        //                 alert("Pilih Bagian terlebih dahulu.");
        //                 return;
        //             }
        //         }

        //         const url = '<?= base_url($folder . '/cform/upload_template'); ?>';
        //         const fileInput = document.getElementById('fileInput');
        //         const file = fileInput.files[0];

        //         if (!file) {
        //             alert("Please select a file to upload.");
        //             return;
        //         }

        //         $('#loader').css({"display":"block"});

        //         const eMutasiPeriode = $('#e_mutasi_periode').val();

        //         const formData = new FormData();
        //         formData.append('file', file);
        //         formData.append('e_mutasi_periode', eMutasiPeriode);
        //         formData.append('i_bagian', i_bagian);
        //         formData.append('i_supplier', i_supplier);
        //         formData.append('i_type', i_type);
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

        // const mergeLabel = (data) => {
        //     let _data = data.reduce((result, item) => {
        //         if (result[item.name]) {
        //             result[item.name].children.forEach((e) => {
        //                 if (e.id !== item.id) {
        //                     return result[item.name].children.push({
        //                         id:item.id, text:item.text
        //                     });
        //                 }
        //             })
        //             return result;
        //         }

        //         (result[item.name] ??= { text:item.name, children: [] }).children.push({
        //             id:item.id, text:item.text
        //         })

        //         return result;
        //     }, {});

        //     console.log(Object.values(_data));
        //     return Object.values(_data);
        // }   

        // const mergeLabel = (array) => {
        //     let indexes = [];
        //     return Object.values(array.reduce((obj, { id: id, name: text, text: item }) => {
        //         if (indexes.includes(id) == false) {
        //             (obj[text] ??= { text, children: [] }).children.push({ id, text: item });
        //         }
        //         indexes.push(id);
        //         return obj;
        //     }, {}));
        // }
    </script>