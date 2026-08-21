<?php

/** default parameter dikirim dari controller
 *
 * $folder
 */

// echo 'template filter export';

?>



<script type="text/javascript">
    // local variables for page export
    let I_MENU, F_KEY, F_TITLE, F_PERIODE, F_SUPPLIER, F_SUPPLIER_NAME, F_CUSTOMER, F_CUSTOMER_NAME, F_TYPE, F_TYPE_NAME, F_BAGIAN, F_BAGIAN_NAME, F_FILTER_PACKING, F_FILTER_JAHIT;
    let modalId = 'dynamicFilterModal';

    function TemplateFilter(i_menu = '', key = '', title = '', params = []) {
        if (key === '') {
            return false;
        }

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
                                <div class="alert alert-danger alert-bordered mb-2 mt-2" style="text-align:left">
                                    <strong>Informasi Upload:</strong>
                                    <ul class="mb-0">
                                        <li>Gunakan template hasil download sistem.</li>
                                        <li>Pastikan Data dan File yang dipilih sudah sesuai.</li>
                                    </ul>
                                </div>
                                <form onsubmit="return false;" id="filterForm" enctype="multipart/form-data">
                                    ${generateInputs()}

                                    <!-- UPLOAD -->
                                    <div class="mt-3">
                                        <label><b>Upload File</b></label>

                                        <div class="upload-box" id="drop_area">
                                            <input type="file" id="file_upload" name="file_upload" accept=".xlsx">
                                            <div class="text-center">
                                                📁 Klik / drag file
                                                <div id="file_name">Belum ada file</div>
                                            </div>
                                        </div>

                                        <div class="progress mt-2" style="display:none;">
                                            <div class="progress-bar" style="width:0%">0%</div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-inverse" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                <button type="button" class="btn btn-info" onclick="applyFilter('download','${params}');"><i class="fa fa-download"></i> Download Template</button>
                                <button type="submit" class="btn btn-primary" onclick="applyFilter('upload','${params}');"><i class="fa fa-upload"></i> Upload Data</button>
                            </div>
                        </div>
                    </div>
                </div>
            `);

            $('body').append(modal);
            /** init function input */
            if (params.includes('periode')) {
                elementSelectDataPeriode();
            }

            if (params.includes('supplier')) {
                elementSelectSupplierFunction();
            }

            if (params.includes('customer')) {
                elementSelectCustomerFunction();
            }

            if (params.includes('type')) {
                elementSelectTypeFunction();
            }

            if (params.includes('bagian')) {
                elementSelectBagianFunction();
            }

            if (params.includes('bagian_gudang')) {
                elementSelectBagianGudangFunction();
            }

            /* $('#downloadTemplate').on('click', applyFilter('download'));
            $('#applyFilter').on('click', applyFilter('upload')); */
        }

        const resetSupplier = () => {
            $('#id_supplier').val('');
            $('#id_supplier').html('');
        }

        const resetCustomer = () => {
            $('#id_customer').val('');
            $('#id_customer').html('');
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

        const elementSelectDataPeriode = () => {
            $('.periode').datepicker({
                language: "id",
                locale: "id",
                autoclose: true,
                todayHighlight: true,
                format: "yyyy-mm",
                // todayBtn: "linked",
                startView: "months", // Start the view from the years
                minViewMode: "months", // Only show years
                minDate: new Date(new Date().getFullYear(), 0), // January of minYear
                maxDate: new Date(new Date().getFullYear() - 3, 11, 31)
            });

            if (F_PERIODE && F_PERIODE !== '') {
                $('#periode').datepicker('update', F_PERIODE); // ✅ ini yang penting
            } else {
                F_PERIODE = $('#periode').val();
                $('#periode').datepicker('update', F_PERIODE);
            }

            $('#periode').on('change', function() {
                F_PERIODE = $(this).val();
            });

            let html = `
                <div class="mb-2">
                    <label class="mt-2">SELECT PERIODE</label>
                    <div class="input-group">
                        <input class="form-control form-control-sm input-sm periode" readonly type="text" name="periode" id="periode" value="<?= date('Y-m') ?>" autocomplete="off" readonly>
                    </div>
                </div>
            `;
            return html;
        }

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
                    url: '<?= base_url($folder . '/cform/get_list_supplier'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                        }
                        return query;
                    },
                    processResults: function(result) {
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

        const elementSelectCustomer = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">Customer</label>
                <select class="form-control" id="id_customer" name="id_customer">
                    <option value="">Pilih customer</option>
                </select>
            </div>`;
            return html;
        }

        const elementSelectCustomerFunction = () => {
            $("#id_customer").select2({
                placeholder: 'Pilih Customer',
                dropdownParent: $('#dynamicFilterModal'),
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_customer'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                        }
                        return query;
                    },
                    processResults: function(result) {
                        // const data = mergeLabelSelect2(result?.data);
                        return {
                            results: result?.data,
                        };
                    },
                    cache: false
                }
            });

            // Ensure F_CUSTOMER is set if it's not available in the options
            if (F_CUSTOMER && F_CUSTOMER !== '') {
                const exists = $('#customer option[value="' + F_CUSTOMER + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_CUSTOMER_NAME, F_CUSTOMER, true, true);
                    $('#id_customer').append(newOption).trigger('change');
                } else {
                    $('#id_customer').val(F_CUSTOMER).trigger('change');
                }
            }

            $('#id_customer').on('change', function() {
                F_CUSTOMER = $(this).val();
                F_CUSTOMER_NAME = $(this).find('option:selected').text();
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
                    url: '<?= base_url($folder . '/cform/get_list_type'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                        }
                        return query;
                    },
                    processResults: function(result) {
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
                    url: '<?= base_url($folder . '/cform/get_list_bagian'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            i_type: $(`#i_type`).val()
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
            });
        }

        const elementSelectBagianGudang = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">Bagian (Gudang)</label>
                <select class="form-control" id="i_bagian" name="i_bagian">
                    <option value="">Pilih Gudang</option>
                </select>
            </div>`;
            return html;
        }

        const elementSelectBagianGudangFunction = () => {
            $("#i_bagian").select2({
                placeholder: 'Pilih Bagian Gudang',
                dropdownParent: $('#dynamicFilterModal'),
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_bagian_gudang'); ?>',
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

            if (F_BAGIAN && F_BAGIAN !== '') {
                const exists = $('#i_bagian option[value="' + F_BAGIAN + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_BAGIAN_NAME, F_BAGIAN, true, true);
                    $('#i_bagian').append(newOption).trigger('change');
                } else {
                    $('#i_bagian').val(F_BAGIAN).trigger('change');
                }
            } else {
                F_BAGIAN = $('#i_bagian').val();
            }

            $('#i_bagian').on('change', function() {
                F_BAGIAN = $(this).val();
                F_BAGIAN_NAME = $(this).find('option:selected').text();
            });
        }

        function generateInputs() {
            return params.map(param => {
                switch (param) {
                    case 'periode': {
                        return elementSelectDataPeriode();
                    }
                    case 'supplier': {
                        return elementSelectSupplier();
                    }
                    case 'customer': {
                        return elementSelectCustomer();
                    }
                    case 'type': {
                        return elementSelectType();
                    }
                    case 'bagian': {
                        return elementSelectBagian();
                    }
                    case 'bagian_gudang': {
                        return elementSelectBagianGudang();
                    }

                    default:
                        break;
                }
            }).join('');
        }

        function show() {
            resetBagian();
            resetType();
            resetSupplier();
            resetCustomer();
            $('#' + modalId).modal('show');
        }

        // Initialize the modal
        createModal();

        // Return an object to expose the `show` method
        return {
            show
        };
    }


    function loadFilter(i_menu = '', key = '', title = '', stringParam = '') {

        let params = stringParam.split(',').map(item => item.trim());
        let templateFilter = $('#modal_template_filter');
        if (templateFilter) {
            templateFilter = new TemplateFilter(i_menu, key, title, params);
            templateFilter.show();
        }

        I_MENU = i_menu;
        F_KEY = key;
        F_TITLE = title;
    }

    function applyFilter(action, params = []) {
        let isValid = true;

        let parameter = Array.isArray(params) ? params : params.split(",");

        parameter.map(p => {
            switch (p) {
                case 'periode':
                    if (!$('#periode').val()) {
                        isValid = false;
                        alert('Periode harus diisi!');
                    }
                    break;

                case 'supplier':
                    if (!$('#id_supplier').val()) {
                        isValid = false;
                        alert('Supplier harus dipilih!');
                    }
                    break;

                case 'customer':
                    if (!$('#id_customer').val()) {
                        isValid = false;
                        alert('Customer harus dipilih!');
                    }
                    break;

                case 'type':
                    if (!$('#i_type').val()) {
                        isValid = false;
                        alert('Type harus dipilih!');
                    }
                    break;

                case 'bagian':
                    if (!$('#i_bagian').val()) {
                        isValid = false;
                        alert('Bagian harus dipilih!');
                    }
                    break;

                case 'bagian_gudang':
                    if (!$('#i_bagian').val()) {
                        isValid = false;
                        alert('Bagian (Gudang) harus dipilih!');
                    }
                    break;
            }
        });

        if (isValid) {
            let formData = $('#filterForm');

            if (action == 'upload') {
                executeUpload(formData.serialize());
            }

            if (action == 'download') {
                executeUnduh();
            }
        }
    }

    function executeUpload(params = '') {

        let fileUpload = $("#file_upload")[0].files[0];

        if (!fileUpload) {
            swal("Oops!", "Pilih file dulu", "warning");
            return;
        }

        let formData = new FormData();
        formData.append("file_upload", fileUpload);
        formData.append("periode", F_PERIODE);
        formData.append("key", F_KEY);
        formData.append("title", F_TITLE);
        formData.append("i_menu", I_MENU);
        formData.append("i_bagian", F_BAGIAN);
        formData.append("i_type", F_TYPE);
        formData.append("i_supplier", F_SUPPLIER);

        $.ajax({
            url: '<?= base_url($folder . "/cform/import"); ?>',
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',

            beforeSend: function() {
                showLoadingScreen('#main');
            },

            success: function(res) {

                let data = (typeof res === 'string') ? JSON.parse(res) : res;

                if (!data.status) {
                    swal("Error", data.message, "error");
                    return;
                }

                $('#modal_result').html(data.html);
            },
            success: function(response) {

                if (!response.status) {
                    swal("Maaf :(", response.message, "info");
                    return;
                }

                $("#main").html(response.html);
                $("#" + modalId).modal('hide');
            },

            error: function() {
                swal("Error", "Upload gagal", "error");
            },

            complete: function() {
                $('#main').unblock();
            }
        });
    }

    function executeUnduh() {
        const selectorLoading = '#page-wrapper';
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/export_template'); ?>',
            data: {
                'periode': F_PERIODE,
                'laporan': F_KEY,
                'filter_packing': F_FILTER_PACKING,
                'filter_jahit': F_FILTER_JAHIT,
                'i_bagian': F_BAGIAN,
                'i_type': F_TYPE,
                'id_supplier': F_SUPPLIER,
                'id_customer': F_CUSTOMER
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
                    new swal('Maaf :(', 'Gagal Export Template', 'error');
                }
            },
            error: function(response) {
                new swal('Gagal :(', 'Gagal Export Template ', 'error');
                $(selectorLoading).unblock();
            },
            complete: function(data) {
                $(selectorLoading).unblock();
            }
        });
    }

    /* ===================== UPLOAD UI ===================== */
    $(document).on('change', '#file_upload', function() {
        handleFile(this.files[0]);
    });

    $(document).on('dragover', '#drop_area', function(e) {
        e.preventDefault();
        $(this).addClass('dragover');
    });

    $(document).on('dragleave', '#drop_area', function() {
        $(this).removeClass('dragover');
    });

    $(document).on('drop', '#drop_area', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');

        let file = e.originalEvent.dataTransfer.files[0];
        $('#file_upload')[0].files = e.originalEvent.dataTransfer.files;

        handleFile(file);
    });

    function handleFile(file) {
        if (!file) return;

        let ext = file.name.split('.').pop().toLowerCase();

        if (!['xls', 'xlsx', 'csv'].includes(ext)) {
            alert('Format salah!');
            resetUpload();
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert('Max 10MB!');
            resetUpload();
            return;
        }

        $('#file_name').text(file.name);
    }

    function resetUpload() {
        $('#file_upload').val('');
        $('#file_name').text('Belum ada file');
    }
</script>
