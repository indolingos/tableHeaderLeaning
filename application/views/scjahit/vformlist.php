<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"><i class="fa fa-list fa-lg mr-2"></i><?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah_referensi/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-plus fa-lg mr-2"></i><?= $title; ?></a>
                    <!-- <a href="#" onclick="show('<?= $folder; ?>/cform/tambah_referensi/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-plus fa-lg mr-2"></i><?= $title; ?> Dari Uraian Jahit</a> -->
                <?php } ?>
            </div>
            <div class="panel-body">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-6">
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label>Date From</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <label>Date To</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-6">
                            <label>&nbsp;</label><br>
                            <button type="submit" id="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                            <button type="button"
                                onclick="loadFilter('', 'Export SC Jahit' , '', 'download');"
                                class="btn btn-outline btn-sm btn-info">
                                <strong>Export SC Jahit<i class="fa fa-eye fa-lg ml-2"></i></strong>
                            </button>
                        </div>
                    </div>
                </div>
                </form>
                <div class="table-responsive">
                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th width="3%">No</th>
                                <th>No. Dokumen</th>
                                <th>Tgl. Dokumen</th>
                                <th>Bagian</th>
                                <th>Group Jahit</th>
                                <th>No. Uraian</th>
                                <th>Pabrikan</th>
                                <th>Keterangan</th>
                                <th>Tgl. Input</th>
                                <th>Status Dokumen</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- <script>
    $(document).ready(function() {
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data');
    });
</script> -->
<script type="text/javascript">
    $(document).ready(function() {
        showCalendar2('.date');
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');
    });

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

    let F_KEY, F_DFROM, F_DTO, F_BAGIAN, F_BAGIAN_NAME, F_STATUS_DOCUMENT, F_STATUS_DOCUMENT_NAME, F_FILTER_PACKING;

    function loadFilter(key = '', title = '', stringParam = '', action = '') {
        if (action == '') {
            return false;
        }

        let params = stringParam.split(',').map(item => item.trim());
        templateFilter = new TemplateFilter(key, title, ['daterange', 'bagian', 'status_document'], action);
        templateFilter.show();

        F_KEY = key;
    }


    function TemplateFilter(key = '', title = '', params = [], action = '') {
        if (title === '') {
            title = 'Laporan';
        }

        const mergeLabelSelect2 = (array) => {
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

        let modalId = 'dynamicFilterModal';

        function createModal() {
            $('#' + modalId).remove(); // Remove existing modal if any

            let modal = $(`
                <div class="modal fade" id="${modalId}" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><b>${title}</b></h5>
                                <button type="button" class="close" style="position:absolute; top: 0; right:0; padding:1rem;" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="filterForm">
                                    ${generateInputs()}
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" id="applyFilter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            `);

            $('body').append(modal);
            /** init function input */
            if (params.includes('daterange')) {
                elementSelectDaterangeFunction();
            }

            if (params.includes('bagian')) {
                elementSelectBagianFunction();
            }

            if (params.includes('status_document')) {
                elementSelectStatusDocumentFunction();
            }

            $('#applyFilter').on('click', applyFilter);
        }

        const resetBagian = () => {
            $('#i_bagian').val('');
            $('#i_bagian').html('');
        }

        const elementSelectDatarange = () => {
            let html = `
                <div class="form-group">
                    <label class="mt-2">SELECT PERIODE</label>
                    <div class="d-flex">
                        <div class="col-6" style="padding-left:unset;">                        
                            <div class="input-group mb-3">
                                <input type="text" readonly value="<?= date("01-m-Y"); ?>" id="date_from" name="date_from" class="form-control date input-sm">                        
                            </div>
                        </div>
                        <div class="col-6" style="padding-left:unset; padding-right:unset;">                        
                            <div class="input-group mb-3">
                                <input type="text" readonly value="<?= date("d-m-Y"); ?>" id="date_to" name="date_to" class="form-control date input-sm">                            
                            </div>
                        </div>
                    </div>
                </div>
            `;
            return html;
        }

        const elementSelectDaterangeFunction = () => {
            Calendar('.date');
            if (F_DFROM && F_DFROM !== '') {
                $('#date_from').val(F_DFROM);
            } else {
                F_DFROM = $('#date_from').val();
            }

            if (F_DTO && F_DTO !== '') {
                $('#date_to').val(F_DTO);
            } else {
                F_DTO = $('#date_to').val();
            }

            $('#date_from').on('change', function() {
                F_DFROM = $('#date_from').val();
            })

            $('#date_to').on('change', function() {
                F_DTO = $('#date_to').val();
            });
        };

        const elementSelectBagian = () => {
            let html = `
                <div class="form-group">
                    <label class="mt-2">BAGIAN</label>
                    <select class="form-control" id="i_bagian" name="i_bagian">
                        <option value="">Pilih Bagian</option>
                    </select>                
                </div>`;
            return html;
        }

        const elementSelectBagianFunction = () => {
            F_FILTER_PACKING = $('input[name="filter_packing[i_bagian]"]').val();
            $("#i_bagian").select2({
                placeholder: 'Pilih Bagian',
                dropdownParent: $('#dynamicFilterModal'),
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_bagian'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                        }
                        return query;
                    },
                    processResults: function(result) {
                        const data = mergeLabelSelect2(result?.data);
                        return {
                            results: data,
                        };
                    },
                    cache: false
                }
            });

            // Ensure F_BAGIAN is set if it's not available in the options
            if (F_BAGIAN && F_BAGIAN !== '') {
                const exists = $('#bagian option[value="' + F_BAGIAN + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_BAGIAN_NAME, F_BAGIAN, true, true);
                    $('#i_bagian').append(newOption).trigger('change');
                } else {
                    $('#i_bagian').val(F_BAGIAN).trigger('change');
                }
            }

            $('#i_bagian').on('change', function() {
                F_BAGIAN = $(this).val();
                F_BAGIAN_NAME = $(this).find('option:selected').text();

                const isUnitJahitAll = $(this).val() == 'UJ000';

                // toggle hide filter jahit
                $('#toggle_filter_jahit').hide();
                if (isUnitJahitAll) {
                    $('#toggle_filter_jahit').show();
                }

                $('input[name="filter_jahit[jenis]"]').on('change', function() {
                    const selectedValue = parseInt($(this).val());
                    switch (selectedValue) {
                        case 2:
                        case 0: {
                            $('#filter_jahit_all_eksternal_bagian_wrapper').fadeIn();
                            $('#filter_jahit_all_eksternal_bagian').val(0).trigger('change');
                            break;
                        }

                        default:
                            $('#filter_jahit_all_eksternal_bagian_wrapper').fadeOut();
                            $('#filter_jahit_all_eksternal_bagian').val('').trigger('change');
                            break;
                    }
                });

                $("#filter_jahit_all_eksternal_bagian").select2({
                    placeholder: 'Pilih Bagian Eksternal',
                    width: '100%',
                    allowClear: true,
                    ajax: {
                        url: '<?= base_url($folder . '/cform/get_list_bagian_unit_jahit_eksternal'); ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                                dfrom: $('#date_from').val(),
                                dto: $('#date_to').val(),
                            }
                            return query;
                        },
                        processResults: function(result) {
                            const data = mergeLabelSelect2(result);
                            return {
                                results: data,
                            };
                        },
                        cache: false
                    }
                })

                const isUnitPackingAll = $(this).val() == 'PACK00';

                // toggle hide filter jahit
                $('#toggle_filter_packing').hide();
                if (isUnitPackingAll) {
                    $('#toggle_filter_packing').show();
                }

                $('input[name="filter_packing[jenis]"]').on('change', function() {
                    const selectedValue = parseInt($(this).val());
                    F_FILTER_PACKING = $('input[name="filter_packing[jenis]"]').val();
                    switch (selectedValue) {
                        case 2:
                        case 0: {
                            $('#filter_packing_all_eksternal_bagian_wrapper').fadeIn();
                            $('#filter_packing_all_eksternal_bagian').val(0).trigger('change');
                            break;
                        }

                        default:
                            $('#filter_packing_all_eksternal_bagian_wrapper').fadeOut();
                            $('#filter_packing_all_eksternal_bagian').val('').trigger('change');
                            break;
                    }
                });

                $("#filter_packing_all_eksternal_bagian").select2({
                    placeholder: 'Pilih Bagian Eksternal',
                    width: '100%',
                    allowClear: true,
                    ajax: {
                        url: '<?= base_url($folder . '/cform/get_list_bagian_unit_packing_eksternal'); ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                                dfrom: $('#date_from').val(),
                                dto: $('#date_to').val(),
                            }
                            return query;
                        },
                        processResults: function(result) {
                            const data = mergeLabelSelect2(result);
                            return {
                                results: data,
                            };
                        },
                        cache: false
                    }
                }).change(function() {
                    F_FILTER_PACKING = $(this).val();
                })

            });
        }

        const elementSelectStatusDocument = () => {
            let html = `
                <div class="form-group">
                    <label class="mt-2">STATUS DOKUMEN</label>
                    <select class="form-control" name="check" id="i_status">
                        <option value="<?= encrypt_url('1,2,3,6') ?>">All</option>
                        <option value="<?= encrypt_url('6') ?>" selected>Final Approve</option>
                        <option value="<?= encrypt_url('2') ?>">Wait Approve</option>
                        <option value="<?= encrypt_url('1') ?>">Draft</option>
                    </select>               
                </div>`;
            return html;
        }

        const elementSelectStatusDocumentFunction = () => {
            $('#i_status').select2({
                placeholder: 'Pilih Bagian',
                width: '100%',
                allowClear: true,
                minimumResultsForSearch: 15
            });

            if (F_STATUS_DOCUMENT && F_STATUS_DOCUMENT !== '') {
                const exists = $('#i_status option[value="' + F_STATUS_DOCUMENT + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_STATUS_DOCUMENT_NAME, F_STATUS_DOCUMENT, true, true);
                    $('#i_status').append(newOption).trigger('change');
                } else {
                    $('#i_status').val(F_STATUS_DOCUMENT).trigger('change');
                }
            } else {
                F_STATUS_DOCUMENT = $('#i_status').val();
            }

            $('#i_status').on('change', function() {
                F_STATUS_DOCUMENT = $(this).val();
                F_STATUS_DOCUMENT_NAME = $(this).find('option:selected').text();
            });
        }

        function generateInputs() {
            let elgroup = '';
            elgroup += elementSelectBagian();
            elgroup += elementSelectDatarange();
            elgroup += elementSelectStatusDocument();
            return elgroup;
        }

        function show() {
            resetBagian();
            $('#' + modalId).modal('show');
        }

        function applyFilter() {
            /** validasi input by param */
            let isValid = true;
            params.map(param => {
                switch (param) {
                    case 'daterange': {
                        if ($('#date_from').val() === '' || $('#date_to').val() === '') {
                            isValid = false;
                            alert('Periode harus diisi!');
                        }
                        break;
                    }
                    case 'bagian': {
                        if ($('#i_bagian').val() === '') {
                            isValid = false;
                            alert('Bagian harus dipilih!');
                        }
                        break;
                    }
                    case 'status_document': {
                        if ($('#i_status').val() === '') {
                            isValid = false;
                            alert('Status dokumen harus dipilih!');
                        }
                        break;
                    }

                    default:
                        break;
                }
            });

            if (isValid) {
                let formData = $('#filterForm');
                if (action == 'view') {
                    formData = formData.serialize();
                    executeView(formData);
                }

                if (action == 'download') {
                    executeUnduh();
                    // formData = formData.serializeArray();

                    // let i_bagian, date_from, date_to, check;
                    // params.map(item => {
                    //     if (item.name == 'i_bagian') {
                    //         i_bagian = item.value;
                    //     }
                    //     if (item.name == 'date_from') {
                    //         date_from = item.value;
                    //     }
                    //     if (item.name == 'date_to') {
                    //         date_to = item.value;
                    //     }
                    //     if (item.name == 'check') {
                    //         check = item.value;
                    //     }
                    // });
                    // console.log(key, date_from, date_to, check, i_bagian);
                    // executeDownload(key, date_from, date_to, check, i_bagian);
                    // executeDownload(formData);
                }

                $('#' + modalId).modal('hide');
            }
        }

        function executeView(params = '') {
            const url = '<?= base_url($folder) ?>' + '/cform/view_laporan?' + params + '&laporan=' + key + '&title=' + title;
            window.open(url, "title", "width=" + screen.availWidth + ",height=" + screen.availHeight)
        }

        function executeDownload(id_laporan, date_from, date_to, check, i_bagian) {
            console.log(id_laporan, date_from, date_to, check, i_bagian);
            return false;
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export_laporan'); ?>',
                data: {
                    'date_from': date_from,
                    'date_to': date_to,
                    'laporan': id_laporan,
                    'check': check,
                    'i_bagian': i_bagian
                },
                beforeSend: function() {
                    showLoadingScreen(selectorLoading);
                },
                success: function(data) {
                    console.log(data);
                    if (data.data === true) {
                        console.log(data);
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
                    new swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                    $(selectorLoading).unblock();
                },
                complete: function(data) {
                    $(selectorLoading).unblock();
                }
            });
        }

        // Initialize the modal
        createModal();

        // Return an object to expose the `show` method
        return {
            show
        };
    }

    function executeUnduh() {
        const selectorLoading = '#page-wrapper';
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/export_laporan'); ?>',
            data: {
                'date_from': F_DFROM,
                'date_to': F_DTO,
                'laporan': F_KEY,
                'check': F_STATUS_DOCUMENT,
                'filter_packing': F_FILTER_PACKING,
                // 'check': $('input[name="check"]:checked').val(),
                'i_bagian': F_BAGIAN
            },
            beforeSend: function() {
                showLoadingScreen(selectorLoading);
            },
            success: function(data) {
                console.log(data);
                if (data.data === true) {
                    console.log(data);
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
                new swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                $(selectorLoading).unblock();
            },
            complete: function(data) {
                $(selectorLoading).unblock();
            }
        });
    }

    function showLoadingScreen(selector) {
        //include block.js for using this
        $(selector).block({
            // message: '<img src="' + base_url + '/assets/images/loading1.gif" alt="loading" / style="width:5vh !important;"><h1 class="h5 text-white">L o a d i n g</h1>',
            message: 'L o a d i n g',
            centerX: false,
            centerY: false,
            overlayCSS: {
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
</script>