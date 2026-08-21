<?php

/** default parameter dikirim dari controller
 *
 * $folder
 */

// echo 'template filter export';

?>



<script type="text/javascript">
    // local variables for page export
    let F_KEY, F_TITLE, F_DFROM, F_DTO, F_BAGIAN, F_BAGIAN_NAME, F_STATUS_DOCUMENT, F_STATUS_DOCUMENT_NAME, F_FILTER_PACKING, F_FILTER_CUTTING, F_SUPPLIER, F_SUPPLIER_NAME, F_AREA, F_AREA_NAME, F_CATEGORY_CUSTOMER, F_CATEGORY_CUSTOMER_NAME, F_CUSTOMER, F_CUSTOMER_NAME, F_PERIODE, F_TYPE, F_TYPE_NAME, F_TYPE_GROUP, F_TYPE_GROUP_NAME, F_I_COA, F_I_COA_NAME, F_BRAND;

    function TemplateFilter(key = '', title = '', params = [], action = '') {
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
                elementSelectDaterangePeriodeFunction();
            }

            if (params.includes('bagian')) {
                elementSelectBagianFunction();
            }

            if (params.includes('supplier')) {
                elementSelectSupplierFunction();
            }

            if (params.includes('type')) {
                elementSelectTypeFunction();
            }
            if (params.includes('bagian_konsinyasi')) {
                elementSelectKonsinyasiFunction();
            }
            if (params.includes('bagian_gudang')) {
                elementSelectBagianGudangFunction();
            }

            if (params.includes('supplier')) {
                elementSelectSupplierFunction();
            }

            if (params.includes('area')) {
                elementSelectAreaFunction();
            }

            if (params.includes('category_customer')) {
                elementSelectCustomerGroupFunction();
            }

            if (params.includes('customer')) {
                elementSelectCustomerFunction();
            }

            if (params.includes('status_document')) {
                elementSelectStatusDocumentFunction();
            }

            if (params.includes('hitung_hpp_departement_produksi')) {
                getActionButtonHitungHPPDepartementProduksiFunction();
            }

            if (params.includes('hitung_hpp')) {
                getActionButtonHitungHPPFunction();
            }

            if (params.includes('typegroup')) {
                elementSelectTypeGroupFunction();
            }

            if (params.includes('coa')) {
                elementSelectCoaFunction();
            }

            if (params.includes('dfrom')) {
                elementInputDfromFunction();
            }

            if (params.includes('brand')) {
                elementSelectBrandFunction();
            }

            $('#applyFilter').on('click', applyFilter);
        }

        const resetSupplier = () => {
            $('#i_supplier').val('');
            $('#i_supplier').html('');
        }

        const resetBagian = () => {
            $('#i_bagian').val('');
            $('#i_bagian').html('');
        }

        const resetBrand = () => {
            $('#i_brand').val('');
            $('#i_brand').html('');
        }

        const resetType = () => {
            $('#i_type').val('');
            $('#i_type').html('');
            resetBagian();
            resetSupplier();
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

        const elementSelectTypeGroup = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">PILIH TIPE GROUP</label>
                <select class="form-control" id="i_type_group" name="i_type_group">
                    <option value="">Pilih Tipe Grup</option>
                </select>
            </div>
        `;
            return html;
        }

        const elementSelectTypeGroupFunction = () => {
            $("#i_type_group").select2({
                placeholder: 'Pilih Tipe Grup',
                dropdownParent: $('#dynamicFilterModal'),
                width: '100%',
                allowClear: false,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_type_group'); ?>',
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

            if (F_TYPE_GROUP && F_TYPE_GROUP_NAME !== '') {
                const exists = $('#i_type_group option[value="' + F_TYPE_GROUP_NAME + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_TYPE_GROUP_NAME, F_TYPE_GROUP, true, true);
                    $('#i_type_group').append(newOption).trigger('change');
                } else {
                    $('#i_type_group').val(F_TYPE_GROUP).trigger('change');
                }
            } else {
                F_TYPE_GROUP = $('#i_type_group').val();
            }

            $('#i_type_group').on('change', function() {
                F_TYPE_GROUP = $(this).val();
                F_TYPE_GROUP_NAME = $(this).find('option:selected').text();
            });
        }

        // const elementSelectDatarangePeriode = () => {
        //     let html = `
        //         <div class="form-group">
        //             <label class="mt-2">SELECT PERIODE</label>
        //             <div class="d-flex">
        //                 <div class="col-6" style="padding-left:unset;">
        //                     <div class="input-group mb-3">
        //                         <input class="form-control form-control-sm input-sm periodate" type="text" name="date_from" id="date_from" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>
        //                     </div>
        //                 </div>
        //                 <div class="col-6" style="padding-left:unset; padding-right:unset;">
        //                     <div class="input-group mb-3">
        //                         <input class="form-control form-control-sm input-sm periodate" type="text" name="date_to" id="date_to" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>
        //                     </div>
        //                 </div>
        //             </div>
        //         </div>
        //     `;
        //     return html;
        // }

        const elementSelectDatarangePeriode = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">SELECT PERIODE</label>
                <div class="d-flex">
                    <div class="col-6" style="padding-left:unset;">
                        <div class="input-group mb-3">
                            <input class="form-control form-control-sm input-sm periodate" type="text" name="periode" id="periode" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>
                        </div>
                    </div>
                </div>
            </div>
        `;
            return html;
        }

        const elementSelectDaterangeFunction = () => {
            // Calendar('.date');
            const _dates = {
                min_date: '01-01-2010',
                date_closing: null
            }
            // Calendar('.date', minDate = null, maxDate = null, dates = _dates);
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
                maxDate: new Date(new Date().getFullYear() - 3, 11, 31)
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

        const elementSelectDaterangePeriodeFunction = () => {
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

            if (F_PERIODE && F_PERIODE !== '') {
                $('#periode').val(F_PERIODE);
            } else {
                F_PERIODE = $('#periode').val();
            }

            $('#periode').on('change', function() {
                F_PERIODE = $('#periode').val();
                console.log('F_PERIODE', F_PERIODE);
            });
        };

        const elementSelectBagian = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">BAGIAN</label>
                <select class="form-control" id="i_bagian" name="i_bagian">
                    <option value="">Pilih Bagian</option>
                </select>
            </div>
            <div class="form-group" id="toggle_filter_jahit" style="display: none;">
                <label class="mt-2">FILTER JAHIT (ALL)</label>
                <div class="row">
                    <div class="col-12">
                        <input type="radio" id="filter_jahit_all" name="filter_jahit[jenis]" value="0" class="mt-4" checked>
                        <label class="mr-2" for="filter_jahit_all">Internal & Eksternal</label>
                    </div>
                    <div class="col-12">
                        <input type="radio" id="filter_jahit_all_internal" name="filter_jahit[jenis]" value="1" class="mt-4">
                        <label class="mr-2" for="filter_jahit_all_internal">Internal</label>
                    </div>
                    <div class="col-12">
                        <input type="radio" id="filter_jahit_all_eksternal" name="filter_jahit[jenis]" value="2" class="mt-4">
                        <label class="mr-2" for="filter_jahit_all_eksternal">Eksternal</label>
                    </div>
                    <div class="col-12" id="filter_jahit_all_eksternal_bagian_wrapper">
                        <select class="form-control form-control-sm select2" name="filter_jahit[i_bagian]" id="filter_jahit_all_eksternal_bagian"></select>
                    </div>
                </div>
            </div>
            <div class="form-group" id="toggle_filter_packing" style="display: none;">
                <label class="mt-2">FILTER PACKING (ALL)</label>
                <div class="row">
                    <!-- <div class="col-12">
                        <input type="radio" id="filter_packing_all" name="filter_packing[jenis]" value="0" class="mt-4" checked>
                        <label class="mr-2" for="filter_packing_all">Internal & Eksternal</label>
                    </div>
                    <div class="col-12">
                        <input type="radio" id="filter_packing_all_internal" name="filter_packing[jenis]" value="1" class="mt-4">
                        <label class="mr-2" for="filter_packing_all_internal">Internal</label>
                    </div>
                    <div class="col-12">
                        <input type="radio" id="filter_packing_all_eksternal" name="filter_packing[jenis]" value="2" class="mt-4">
                        <label class="mr-2" for="filter_packing_all_eksternal">Eksternal</label>
                    </div> -->
                    <div class="col-12" id="filter_packing_all_eksternal_bagian_wrapper">
                        <select class="form-control form-control-sm select2" name="filter_packing[i_bagian]" id="filter_packing_all_eksternal_bagian"></select>
                    </div>
                </div>
            </div>
            <div class="form-group" id="toggle_filter_cutting" style="display: none;">
                <label class="mt-2">FILTER CUTTING (ALL)</label>
                <div class="row">
                    <!-- <div class="col-12">
                        <input type="radio" id="filter_cutting_all" name="filter_cutting[jenis]" value="0" class="mt-4" checked>
                        <label class="mr-2" for="filter_cutting_all">Internal & Eksternal</label>
                    </div>
                    <div class="col-12">
                        <input type="radio" id="filter_cutting_all_internal" name="filter_cutting[jenis]" value="1" class="mt-4">
                        <label class="mr-2" for="filter_cutting_all_internal">Internal</label>
                    </div>
                    <div class="col-12">
                        <input type="radio" id="filter_cutting_all_eksternal" name="filter_cutting[jenis]" value="2" class="mt-4">
                        <label class="mr-2" for="filter_cutting_all_eksternal">Eksternal</label>
                    </div> -->
                    <div class="col-12" id="filter_cutting_all_eksternal_bagian_wrapper">
                        <select class="form-control form-control-sm select2" name="filter_cutting[i_bagian]" id="filter_cutting_all_eksternal_bagian"></select>
                    </div>
                </div>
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
                    dropdownParent: $('#dynamicFilterModal'),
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


                const isUnitCuttingAll = $(this).val() == 'CUT00';

                // toggle hide filter jahit
                $('#toggle_filter_cutting').hide();
                if (isUnitCuttingAll) {
                    $('#toggle_filter_cutting').show();
                }

                $('input[name="filter_cutting[jenis]"]').on('change', function() {
                    const selectedValue = parseInt($(this).val());
                    F_FILTER_CUTTING = $('input[name="filter_cutting[jenis]"]').val();
                    switch (selectedValue) {
                        case 2:
                        case 0: {
                            $('#filter_cutting_all_eksternal_bagian_wrapper').fadeIn();
                            $('#filter_cutting_all_eksternal_bagian').val(0).trigger('change');
                            break;
                        }

                        default:
                            $('#filter_cutting_all_eksternal_bagian_wrapper').fadeOut();
                            $('#filter_cutting_all_eksternal_bagian').val('').trigger('change');
                            break;
                    }
                });

                $("#filter_cutting_all_eksternal_bagian").select2({
                    placeholder: 'Pilih Bagian Eksternal',
                    width: '100%',
                    allowClear: true,
                    dropdownParent: $('#dynamicFilterModal'),
                    ajax: {
                        url: '<?= base_url($folder . '/cform/get_list_bagian_unit_cutting_eksternal'); ?>',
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
                    F_FILTER_CUTTING = $(this).val();
                })

            });
        }

        const elementSelectKonsinyasi = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">Bagian Konsinyasi</label>
                <select class="form-control" id="i_bagian" name="i_bagian">
                    <option value="">Pilih Area</option>
                </select>
            </div>`;
            return html;
        }

        const elementSelectKonsinyasiFunction = () => {
            $("#i_bagian").select2({
                placeholder: 'Pilih Bagian Konsinyasi',
                dropdownParent: $('#dynamicFilterModal'),
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_bagian_konsinyasi'); ?>',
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

        const elementSelectSupplier = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">SUPPLIER</label>
                <select class="form-control" id="i_supplier" name="i_supplier">
                    <option value="">Pilih Supplier</option>
                </select>
            </div>`;
            return html;
        }

        const elementSelectSupplierFunction = () => {
            $("#i_supplier").select2({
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
                        const data = mergeLabelSelect2(result?.data);
                        return {
                            results: data,
                        };
                    },
                    cache: false
                }
            }).on('change', function() {
                F_SUPPLIER = $(this).val();
                F_SUPPLIER_NAME = $(this).find('option:selected').text();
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

        const elementSelectArea = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">AREA</label>
                <select class="form-control" id="i_area" name="i_area">
                    <option value="">Pilih Area</option>
                </select>
            </div>`;
            return html;
        }

        const elementSelectAreaFunction = () => {
            $("#i_area").select2({
                placeholder: 'Pilih Area',
                dropdownParent: $('#dynamicFilterModal'),
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_area'); ?>',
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

            if (F_AREA && F_AREA !== '') {
                const exists = $('#i_area option[value="' + F_AREA + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_AREA_NAME, F_AREA, true, true);
                    $('#i_area').append(newOption).trigger('change');
                } else {
                    $('#i_area').val(F_AREA).trigger('change');
                }
            } else {
                F_AREA = $('#i_area').val();
            }

            $('#i_area').on('change', function() {
                F_AREA = $(this).val();
                F_AREA_NAME = $(this).find('option:selected').text();
            });
        }

        const elementSelectCustomerGroup = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">GROUP CUSTOMER</label>
                <select class="form-control" id="i_supplier_group" name="i_supplier_group">
                    <option value="">Pilih Group</option>
                </select>
            </div>`;
            return html;
        }

        const elementSelectCustomerGroupFunction = () => {
            $("#i_supplier_group").select2({
                placeholder: 'Pilih Group',
                dropdownParent: $('#dynamicFilterModal'),
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_supplier_group'); ?>',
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

            if (F_CATEGORY_CUSTOMER && F_CATEGORY_CUSTOMER !== '') {
                const exists = $('#i_supplier_group option[value="' + F_CATEGORY_CUSTOMER + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_CATEGORY_CUSTOMER_NAME, F_CATEGORY_CUSTOMER, true, true);
                    $('#i_supplier_group').append(newOption).trigger('change');
                } else {
                    $('#i_supplier_group').val(F_CATEGORY_CUSTOMER).trigger('change');
                }
            } else {
                F_CATEGORY_CUSTOMER = $('#i_supplier_group').val();
            }

            $('#i_supplier_group').on('change', function() {
                F_CATEGORY_CUSTOMER = $(this).val();
                F_CATEGORY_CUSTOMER_NAME = $(this).find('option:selected').text();
            });
        }

        const elementSelectCustomer = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">CUSTOMER</label>
                <select class="form-control" id="i_customer" name="i_customer">
                    <option value="">Pilih Customer</option>
                </select>
            </div>`;
            return html;
        }

        const elementSelectCustomerFunction = () => {
            $("#i_customer").select2({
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
                            i_supplier_group: $(`#i_supplier_group`).val(),
                            i_area: $(`#i_area`).val(),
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

            if (F_CUSTOMER && F_CUSTOMER !== '') {
                const exists = $('#i_customer option[value="' + F_CUSTOMER + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_CUSTOMER_NAME, F_CUSTOMER, true, true);
                    $('#i_customer').append(newOption).trigger('change');
                } else {
                    $('#i_customer').val(F_CUSTOMER).trigger('change');
                }
            } else {
                F_CUSTOMER = $('#i_customer').val();
            }

            $('#i_customer').on('change', function() {
                F_CUSTOMER = $(this).val();
                F_CUSTOMER_NAME = $(this).find('option:selected').text();
            });
        }

        const elementSelectStatusDocument = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">STATUS DOKUMEN</label>
                <select class="form-control" name="check" id="i_status">
                    <option value="<?= encrypt_url('1,2,3,6') ?>">All (Final Approve, Wait Approve, Draft)</option>
                    <option value="<?= encrypt_url('6') ?>" selected>Final Approve</option>
                    <option value="<?= encrypt_url('2') ?>">Wait Approve</option>
                    <option value="<?= encrypt_url('1') ?>">Draft</option>
                    <option value="<?= encrypt_url('9') ?>">Batal</option>
                    <option value="<?= encrypt_url('4') ?>">Reject</option>
                </select>
            </div>`;
            return html;
        }

        function getActionButtonHitungHPPDepartementProduksi() {
            return `<div class="row mb-4">
                    <div class="col-sm-12 text-left" id="btn-hitung-hpp-departement-produksi-wrapper">
                        <button type="button" id="btn-hitung-hpp-departement-produksi" class="swal2-confirm swal2-styled btn-success px-4 py-2" style="display: inline-block;"
                            data-bs-toggle="popover"
                            data-bs-placement="right"
                            data-bs-trigger="hover"
                            data-bs-content="Akan menghitung ulang HPP pada periode teripilih, dan memperbarui saldo awal pada bulan selanjutnya. mulai dari:
                            Gd. Bahan baku
                            Cutting
                            Pengesetan
                            Pengadaan
                            Jahit
                            Finishing
                            Packing
                            Gd. Jadi">
                            <i class="fa fa-calculator text-white mr-2"></i>
                            Hitung HPP Dept. Produksi
                        </button>
                        <div id="loader" class="loader ml-4" style="display: none;"></div>
                    </div>
                </div>`;
        }

        function getActionButtonHitungHPP() {
            return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <button type="button" id="btn-hitung-hpp" class="swal2-confirm swal2-styled btn-danger px-4 py-2" style="display: inline-block;"
                            data-bs-toggle="popover"
                            data-bs-placement="right"
                            data-bs-trigger="hover"
                            data-bs-content="Akan menghitung ulang HPP pada periode teripilih, dan memperbarui saldo awal pada bulan selanjutnya.">
                            <i class="fa fa-calculator text-white mr-2"></i>
                            Hitung HPP
                        </button>
                        <div id="loader" class="loader ml-4" style="display: none;"></div>
                    </div>
                </div>`;
        }

        function getActionButtonHitungMutasiHPP() {
            return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <button type="button" id="hitungMutasiHPP" class="swal2-styled btn-danger px-4 py-2" style="display: inline-block;"
                            data-bs-toggle="popover"
                            data-bs-placement="right"
                            data-bs-trigger="hover"
                            data-bs-content="Akan menghitung ulang HPP pada periode teripilih, dan memperbarui saldo awal pada bulan selanjutnya.">
                            <i class="fa fa-calculator text-white mr-2"></i>
                            Hitung HPP
                        </button>
                        <div id="loader" class="loader ml-4" style="display: none;"></div>
                    </div>
                </div>`;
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

        const getActionButtonHitungHPPDepartementProduksiFunction = () => {
            $('#btn-hitung-hpp-departement-produksi').on('click', function() {
                console.log('chaining function hitung hpp');

                const spinner = `<i class="fa fa-spin fa-refresh mr-2"></i>`;
                const wrapper = $('#btn-hitung-hpp-departement-produksi-wrapper');
                wrapper.empty();

                const listGroup = [{
                        '01': 'BAHAN BAKU DAN PEMBANTU'
                    },
                    {
                        '07': 'CUTTING'
                    },
                    {
                        '08': 'PENGESETAN'
                    },
                    {
                        '09': 'PENGADAAN'
                    },
                    {
                        '10': 'UNIT JAHIT'
                    },
                    {
                        '23': 'FINISHING'
                    },
                    {
                        '12': 'UNIT PACKING'
                    },
                    {
                        '04': 'GUDANG JADI'
                    },
                ];

                async function processGroups() {
                    for (const group of listGroup) {
                        for (const [iGroup, eGroupname] of Object.entries(group)) {
                            let textCurrent = `PROCESSING ${eGroupname}... `;
                            let elCurrent = `<div id="${iGroup}">${textCurrent} ${spinner}</div>`;
                            wrapper.append(elCurrent);
                            try {
                                const response = await $.ajax({
                                    type: 'POST',
                                    dataType: 'json',
                                    url: '<?= base_url($folder . '/cform/hitung_hpp'); ?>',
                                    data: {
                                        periode: F_PERIODE,
                                        i_type_group: iGroup,
                                        d_from: F_DFROM,
                                        d_to: F_DTO
                                    }
                                });

                                textCurrent += response?.message;

                                $(`#${iGroup}`)
                                    .text(textCurrent)
                                    .delay(1000)
                                    .queue(function(next) {
                                        $(this).remove();
                                        next();
                                    });

                                // wait 1 second before next iteration
                                await new Promise(resolve => setTimeout(resolve, 1000));
                            } catch (error) {
                                console.log(error);
                            }
                        }
                    }
                }

                processGroups();
            });
        }

        const getActionButtonHitungHPPFunction = () => {
            $('#btn-hitung-hpp').on('click', function() {

                /** validasi input tipe group */
                if (F_TYPE_GROUP == '' || F_TYPE_GROUP == null) {
                    new swal('Perhatian', 'Tipe Group Belum Dipilih!', 'info');
                    return false;
                }

                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '<?= base_url($folder . '/cform/hitung_hpp'); ?>',
                    data: {
                        periode: F_PERIODE,
                        i_type_group: F_TYPE_GROUP,
                        d_from: F_DFROM,
                        d_to: F_DTO
                    },
                    beforeSend: function() {
                        ShowScreenLoading('.modal.show');
                    },
                    success: function(data) {
                        const status = data?.status || false;
                        const message = data?.message || '';
                        if (status && message) {

                            const timer = 3;
                            const timerInterval = 1000;
                            const startCountDown = (timer) => {

                            }

                            $('#btn-hitung-hpp').parent().html(message);
                        }

                    },
                    error: function(err) {
                        new swal('Gagal :(', 'Gagal Hitung HPP ', 'error');
                    },
                    complete: function(data) {
                        RemoveScreenLoading('.modal.show');
                    }
                });
            });
        }

        const elementSelectCoa = () => {
            let html = `
                    <div class="form-group">
                        <label class="mt-2">Pilih CoA</label>
                        <select class="form-control" id="i_coa" name="i_coa">
                            <option value=''>Pilih CoA</option>
                        </select>
                    </div>`;
            return html;
        }

        const elementSelectCoaFunction = () => {
            $("#i_coa").select2({
                placeholder: 'Pilih CoA',
                dropdownParent: $('#dynamicFilterModal'),
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_coa'); ?>',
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

            if (F_I_COA && F_I_COA !== '') {
                const exists = $('#type option[value="' + F_I_COA + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_I_COA_NAME, F_I_COA, true, true);
                    $('#i_coa').append(newOption).trigger('change');
                } else {
                    $('#i_coa').val(F_I_COA).trigger('change');
                }
            }

            $('#i_coa').on('change', function() {
                F_I_COA = $(this).val();
                F_I_COA_NAME = $(this).find('option:selected').text();
            });
        }

        const elementInputDfrom = () => {
            let html = `
                    <div class="form-group">
                        <label class="mt-2">Berdasarkan Tanggal</label>
                        <input type="text" readonly value="<?= date("01-m-Y"); ?>" id="date_from" name="date_from" class="form-control date input-sm">
                    </div>`;
            return html;
        }

        const elementInputDfromFunction = () => {
            const _dates = {
                min_date: '01-01-2010',
                date_closing: null
            }
            Calendar('.date', minDate = null, maxDate = null, dates = _dates);

            $('#date_from').on('change', function() {
                F_DFROM = $('#date_from').val();
            })
        }

        const elementInputRadioOpsiTanggalNota = () => {
            let html = `
                    <div class="form-group">
                        <label class="mt-2">Opsi Tanggal</label>
                        <div class="row justify-content-around" style="margin-left: unset; margin-right: unset;">
                            <div class="" style="display: flex;align-items: center;padding-left: unset;">
                                <label class="mr-2 text-muted" for="i_status_nota">Tgl Nota</label>
                                <input type="radio" id="i_status_nota" name="check_nota" value="nota" class="mb-2" checked>
                            </div>
                            <div class="" style="display: flex; align-items: center;">
                                <label class="mr-2 text-muted" for="i_status_nota_jatuh_tempo">Tgl Jatuh Tempo</label>
                                <input type="radio" id="i_status_nota_jatuh_tempo" name="check_nota" value="jatuh_tempo" class="mb-2">
                            </div>
                        </div>
                    </div>
                    `;
            return html;
        }

        const elementSelectBrand = () => {
            let html = `
            <div class="form-group">
                <label class="mt-2">BRAND</label>
                <select class="form-control" multiple="multiple" id="i_brand" name="i_brand[]">
                    <option value="">Pilih Brand</option>
                </select>
            </div>`;
            return html;
        }

        const elementSelectBrandFunction = () => {
            $("#i_brand").select2({
                placeholder: 'Pilih Brand',
                dropdownParent: $('#dynamicFilterModal'),
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_brand'); ?>',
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

            // Ensure F_BRAND is set if it's not available in the options
            if (F_BRAND && F_BRAND !== '') {
                const exists = $('#brand option[value="' + F_BRAND + '"]').length > 0;
                if (!exists) {
                    const newOption = new Option(F_BRAND_NAME, F_BRAND, true, true);
                    $('#i_brand').append(newOption).trigger('change');
                } else {
                    $('#i_brand').val(F_BRAND).trigger('change');
                }
            }

            $('#i_brand').on('change', function() {
                F_BRAND = $(this).val();
                F_BRAND_NAME = $(this).find('option:selected').text();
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
                    case 'bagian': {
                        return elementSelectBagian();
                    }
                    case 'bagian_gudang': {
                        return elementSelectBagianGudang();
                    }
                    case 'supplier': {
                        return elementSelectSupplier();
                    }
                    case 'type': {
                        return elementSelectType();
                    }
                    case 'bagian_konsinyasi': {
                        return elementSelectKonsinyasi();
                    }
                    case 'area': {
                        return elementSelectArea();
                    }
                    case 'category_customer': {
                        return elementSelectCustomerGroup();
                    }
                    case 'customer': {
                        return elementSelectCustomer();
                    }
                    case 'status_document': {
                        return elementSelectStatusDocument();
                    }
                    case 'hitung_hpp_departement_produksi': {
                        return getActionButtonHitungHPPDepartementProduksi();
                    }
                    case 'hitung_hpp': {
                        return getActionButtonHitungHPP();
                    }
                    case 'hitung_mutasi_hpp': {
                        return getActionButtonHitungMutasiHPP();
                    }
                    case 'typegroup': {
                        return elementSelectTypeGroup();
                    }
                    case 'coa': {
                        return elementSelectCoa();
                    }
                    case 'opsi_tanggal_nota': {
                        return elementInputRadioOpsiTanggalNota();
                    }
                    case 'dfrom': {
                        return elementInputDfrom();
                    }
                    case 'brand': {
                        return elementSelectBrand();
                    }
                    default:
                        break;
                }
            }).join('');
        }

        function show() {
            resetBagian();
            resetType();
            resetBrand();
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
                    case 'bagian': {
                        if ($('#i_bagian').val() === '') {
                            isValid = false;
                            alert('Bagian harus dipilih!');
                        }
                        break;
                    }
                    case 'supplier': {
                        if ($('#i_supplier').val() === '') {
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
                    /* case 'category_customer': {
                        if ($('#i_supplier_group').val() === '') {
                            isValid = false;
                            alert('Group Customer harus dipilih!');
                        }
                        break;
                    } */
                    /* case 'customer': {
                        if ($('#i_customer').val() === '') {
                            isValid = false;
                            alert('Customer harus dipilih!');
                        }
                        break;
                    } */
                    case 'area': {
                        if ($('#i_area').val() === '') {
                            isValid = false;
                            alert('Area harus dipilih!');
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
                    case 'coa': {
                        if ($('#i_coa').val() === '') {
                            isValid = false;
                            alert('CoA harus dipilih!');
                        }
                        break;
                    }
                    case 'hitung_hpp_departement_produksi': {
                        if ($('#i_type_group').val() === '') {
                            isValid = false;
                            alert('Pilih Tipe Group!');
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
                }

                $('#' + modalId).modal('hide');
            }
        }

        function executeView(params = '') {
            const url = '<?= base_url($folder) ?>' + '/cform/view_laporan?' + params + '&laporan=' + key + '&type=' + key + '&title=' + title;
            window.open(url, "title", "width=" + screen.availWidth + ",height=" + screen.availHeight)
        }

        // Initialize the modal
        createModal();

        // Return an object to expose the `show` method
        return {
            show
        };
    }


    function loadFilter(key = '', title = '', stringParam = '', action = '') {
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
        F_TITLE = title;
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
                'title': F_TITLE,
                'type': F_KEY,
                'check': F_STATUS_DOCUMENT,
                'i_status': F_STATUS_DOCUMENT,
                'filter_packing': F_FILTER_PACKING,
                'filter_cutting': F_FILTER_CUTTING,
                'check_nota': $('input[name="check_nota"]:checked').val(),
                'i_bagian': F_BAGIAN,
                'i_supplier': F_SUPPLIER,
                'i_area': F_AREA,
                'i_type': F_TYPE,
                'i_supplier_group': F_CATEGORY_CUSTOMER,
                'i_customer': F_CUSTOMER,
                'i_type_group': F_TYPE_GROUP,
                'i_coa': F_I_COA,
                'periode': F_PERIODE,
                'i_brand': F_BRAND,
            },
            beforeSend: function() {
                ShowScreenLoading(selectorLoading);
            },
            success: function(data) {
                if (data.data === true) {
                    var $a = $("<a>");
                    $a.attr("href", data.file);
                    $("body").append($a);
                    $a.attr("download", data.nama_file);
                    $a[0].click();
                    $a.remove();
                    RemoveScreenLoading(selectorLoading);
                } else {
                    new swal('Maaf :(', 'Data untuk periode yang dpilih tidak ada ^_^ ', 'error');
                }
            },
            error: function(response) {
                new swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                RemoveScreenLoading(selectorLoading);
            },
            complete: function(data) {
                RemoveScreenLoading(selectorLoading);
            }
        });
    }
</script>
