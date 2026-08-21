<?php 

/** default parameter dikirim dari controller 
 * 
 * $folder
*/

// echo 'template filter export';

?>



<script type="text/javascript">

// local variables for page export
let F_KEY, F_DFROM, F_DTO, F_SUPPLIER, F_SUPPLIER_NAME, F_TYPE, F_TYPE_NAME, F_BAGIAN, F_BAGIAN_NAME, F_STATUS_DOCUMENT, F_STATUS_DOCUMENT_NAME, F_FILTER_PACKING, F_FILTER_CUTTING;

function TemplateFilter(key='', title='', params=[], action='') {
    if (key === '') {
        return false;
    }

    if (title === '') {
        title = 'Laporan';
    }

    const mergeLabelSelect2 = (array) => {
        let indexes = [];
        return Object.values(array.reduce((obj, { id: id, name: text, text: item }) => {
            if (indexes.includes(id) == false) {
                (obj[text] ??= { text, children: [] }).children.push({ id, text: item });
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

        if (params.includes('daterangeperiode')) {
            elementSelectDaterangeFunction();
        }

        if (params.includes('supplier')) {
            elementSelectSupplierFunction();
        }
        
        if (params.includes('type')) {
            elementSelectTypeFunction();
        }
        
        if (params.includes('bagian')) {
            elementSelectBagianFunction();
        }

        if (params.includes('status_document')) {
            elementSelectStatusDocumentFunction();
        }

        $('#applyFilter').on('click', applyFilter);
    }

    const resetSupplier = () => {
        $('#id_supplier').val('');
        $('#id_supplier').html('');
    }
    
    const resetBagian = () => {
        $('#i_bagian').val('');
        $('#i_bagian').html('');
    }

    const resetType = () => {
        $('#i_type').val('');
        $('#i_type').html('');
        resetBagian();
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

    const elementSelectDatarangePeriode = () => {
        let html = `
            <div class="form-group">
                <label class="mt-2">SELECT PERIODE</label>
                <div class="d-flex">
                    <div class="col-6" style="padding-left:unset;">                        
                        <div class="input-group mb-3">
                            <input class="form-control form-control-sm input-sm periodate" type="text" name="date_from" id="date_from" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>                      
                        </div>
                    </div>
                    <div class="col-6" style="padding-left:unset; padding-right:unset;">                        
                        <div class="input-group mb-3">
                            <input class="form-control form-control-sm input-sm periodate" type="text" name="date_to" id="date_to" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>                                
                        </div>
                    </div>
                </div>
            </div>
        `;
        return html;
    }

    const elementSelectDaterangeFunction = () => {
        Calendar('.date');

        $('.periodate').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "yyyy-mm",
            todayBtn: "linked",
            startView: "months", // Start the view from the years
            minViewMode: "months", // Only show years
            minDate: new Date(new Date().getFullYear(), 0), // January of minYear
            maxDate: new Date(new Date().getFullYear() -3, 11, 31)
        });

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

    const elementSelectSupplier = () => {
        let html = `
            <div class="form-group">
                <label class="mt-2">Supplier</label>
                <select class="form-control" id="id_supplier" name="id_supplier">
                    <option value="">Pilih supplier</option>
                </select>                
            </div>`;
        return html;
    }

    const elementSelectSupplierFunction = () => {
        $("#id_supplier").select2({
            placeholder: 'Pilih Supplier',
            dropdownParent: $('#dynamicFilterModal'),
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_list_supplier'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function (result) {
                    // const data = mergeLabelSelect2(result?.data);
                    return {
                        results: result?.data,
                    };
                },
                cache: false
            }
        });

        // Ensure F_SUPPLIER is set if it's not available in the options
        if (F_SUPPLIER && F_SUPPLIER !== '') {
            const exists = $('#supplier option[value="' + F_SUPPLIER + '"]').length > 0;
            if (!exists) {
                const newOption = new Option(F_SUPPLIER_NAME, F_SUPPLIER, true, true);
                $('#id_supplier').append(newOption).trigger('change');
            } else {
                $('#id_supplier').val(F_SUPPLIER).trigger('change');
            }
        }

        $('#id_supplier').on('change', function() {
            F_SUPPLIER = $(this).val();
            F_SUPPLIER_NAME = $(this).find('option:selected').text();
        });
    }

    const elementSelectType = () => {
        let html = `
            <div class="form-group">
                <label class="mt-2">Type</label>
                <select class="form-control" id="i_type" name="i_type">
                    <option value="">Pilih type</option>
                </select>                
            </div>`;
        return html;
    }

    const elementSelectTypeFunction = () => {
        $("#i_type").select2({
            placeholder: 'Pilih Type',
            dropdownParent: $('#dynamicFilterModal'),
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_list_type'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function (result) {
                    // const data = mergeLabelSelect2(result?.data);
                    return {
                        results: result?.data,
                    };
                },
                cache: false
            }
        });

        // Ensure F_TYPE is set if it's not available in the options
        if (F_TYPE && F_TYPE !== '') {
            const exists = $('#type option[value="' + F_TYPE + '"]').length > 0;
            if (!exists) {
                const newOption = new Option(F_TYPE_NAME, F_TYPE, true, true);
                $('#i_type').append(newOption).trigger('change');
            } else {
                $('#i_type').val(F_TYPE).trigger('change');
            }
        }

        $('#i_type').on('change', function() {
            F_TYPE = $(this).val();
            F_TYPE_NAME = $(this).find('option:selected').text();
        });
    }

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
        $("#i_bagian").select2({
            placeholder: 'Pilih Bagian',
            dropdownParent: $('#dynamicFilterModal'),
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_list_bagian'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        i_type: $(`#i_type`).val()
                    }
                    return query;
                },
                processResults: function (result) {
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
        return params.map(param => {
            switch (param) {
                case 'daterange': {
                    return elementSelectDatarange();
                }
                case 'daterangeperiode': {
                    return elementSelectDatarangePeriode();
                }
                case 'supplier': {
                    return elementSelectSupplier();
                }
                case 'type': {
                    return elementSelectType();
                }
                case 'bagian': {
                    return elementSelectBagian();
                }
                case 'status_document': {
                    return elementSelectStatusDocument();
                }

                default: break;
            }
        }).join('');
    }

    function show() {
        resetBagian();
        resetType();
        resetSupplier();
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
                case 'supplier': {
                    if ($('#id_supplier').val() === '') {
                        isValid = false;
                        alert('Supplier harus dipilih!');
                    }
                    break;
                }
                case 'type': {
                    if ($('#i_type').val() === '') {
                        isValid = false;
                        alert('Type harus dipilih!');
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

                default: break;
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

    function executeView(params='') {
        const url = '<?= base_url($folder) ?>' + '/cform/view_laporan?' + params + '&laporan=' + key + '&title=' + title;
        window.open(url, "title", "width="+screen.availWidth+",height="+screen.availHeight)
    }

    function executeDownload(id_laporan, date_from, date_to, check, i_bagian) {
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
                if (data.data === true) {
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


function loadFilter(key='', title='', stringParam='', action='') {
    if (action == '') {
        return false;
    }

    let params = stringParam.split(',').map(item => item.trim());
    let templateFilter = $('#modal_template_filter');
    if (templateFilter) {
        templateFilter = new TemplateFilter(key, title, params, action);
        templateFilter.show();
    }

    F_KEY = key;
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
            'filter_cutting': F_FILTER_CUTTING,
            // 'check': $('input[name="check"]:checked').val(),
            'i_bagian': F_BAGIAN,
            'i_type': F_TYPE,
            'id_supplier': F_SUPPLIER
        },
        beforeSend: function() {
            showLoadingScreen(selectorLoading);
        },
        success: function(data) {
            if (data.data === true) {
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


</script>