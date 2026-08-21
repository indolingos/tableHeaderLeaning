<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/save_template_validation_rnd'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; <?= $title; ?>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="id_product">Produk</label>
                        <!-- <input type="text" id="id_product" name="id_product" class="form-control input-sm"/> -->
                        <select name="id_product" class="form-control input-sm select2" id="id_product"></select>
                        <input type="hidden" id="i_product" name="i_product" readonly />
                    </div>
                    <div class="col-md-2">
                        <label for="id_marker">Marker</label>
                        <!-- <input type="text" id="id_marker" name="id_marker" class="form-control input-sm"/> -->
                        <select name="id_marker" class="form-control input-sm select2" id="id_marker"></select>
                    </div>
                    <div class="col-md-2">
                        <label for="f_marker_utama">Marker Utama
                        </label>
                        <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default"
                            data-container="body"
                            data-toggle="popover"
                            data-placement="bottom"
                            title="Set sebagai Marker Utama akan mengganti marker utama yang sudah ada.">
                        </i>
                        <input type="checkbox" id="f_marker_utama" name="f_marker_utama" class="form-control input-sm" style="width:26px; height:24px" />
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="form-group">
                            <label for="input-file-now">Upload File (.xls/.xlsx)</label>
                            <input type="file" id="input-file-now" name="userfile" class="dropify mb-4" data-height="100" />
                        </div>
                        <div class="form-group mb-0" style="margin-left: -15px; margin-right: -15px;">
                            <div class="col-md-6">
                                <button type="button" id="upload" class="btn btn-success btn-block btn-sm"><i class="fa fa-upload mr-1"></i>&nbsp;&nbsp;Upload</button>
                            </div>
                            <!-- <div class="col-md-6">
                                <a id="href" href="<?php // base_url().$folder.'/Cform/download_template';
                                                    ?>"><button type="button" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download"></i>&nbsp;&nbsp;Download Format</button></a>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5" id="wrapper-panel-validation">
    <div class="col-lg-12">
        <div class="panel panel-info" id="panel-validation">
            <div class="panel-heading">
                <i class="fa fa-list mr-3"></i>Result
            </div>
            <div class="panel-body">
                <div class="row d-none" id="row_result_message">
                    <div class="col-md-12">
                        <div id="result_message"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="table-responsive" id="table_redaksi_wrapper">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr />
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive" id="table_panel_wrapper">
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-footer">
                <div class="row">
                    <div class="col-md-3">
                        <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                    </div>
                    <div class="col-sm-3">
                        <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save fa-lg mr-2"></i>Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    /** global variable. scope page */
    let IS_CAN_SUBMIT = true;

    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');
        popover();

        $("#id_product").select2({
            placeholder: 'Pilih Product',
            dropdownParent: '',
            width: '100%',
            allowClear: false,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_product_base_wip'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        });
        $('#id_product').on('select2:select', function(e) {
            const userdata = e.params.data?.userdata;
            $('#i_product').val(userdata?.i_product_base);
        });


        $("#id_marker").select2({
            placeholder: 'Pilih Marker',
            dropdownParent: '',
            minimumResultsForSearch: 15,
            width: '100%',
            allowClear: false,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_marker'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        });

        $("#upload").on("click", function() {
            /** validasi produk */
            $('#id_product').removeClass('is-invalid');
            if ($('#id_product').val() == '' || $('#id_product').val() == null ||
                $('#i_product').val() == '' || $('#i_product').val() == null) {
                $('#id_product').addClass('is-invalid');
                swal('Perhatian', 'Produk belum dipilih!', 'info');
                return false;
            }
            let idProduct = $('#id_product').val();

            /** validasi marker */
            $('#id_marker').removeClass('is-invalid');
            if ($('#id_marker').val() == '' || $('#id_marker').val() == null) {
                $('#id_marker').addClass('is-invalid');
                swal('Perhatian', 'Marker belum dipilih!', 'info');
                return false;
            }
            let idMarker = $('#id_marker').val();

            const userfile = $('input[type=file]')[0].files[0];
            if (userfile == null || userfile == 'undefined' || userfile == '') {
                swal('Perhatian', 'File belum dipilih!', 'info');
                return false;
            }

            /** kosongkan table */
            $('#table_redaksi_wrapper').empty();
            $('#table_panel_wrapper').empty();

            var formData = new FormData();
            formData.append('userfile', $('input[type=file]')[0].files[0]);
            formData.append('id_product', idProduct);
            formData.append('id_marker', idMarker);

            $.ajax({
                type: "POST",
                url: "<?= base_url($folder . '/cform/upload_template_validation_rnd'); ?>",
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                /* async:false, */
                beforeSend: function() {
                    $("#main").block({
                        message: '<img src="assets/images/loading.gif" alt="" /><h1>Please Waiting...</h1>',
                        css: {
                            border: "none",
                            background: "none",
                        },
                    });
                },
                complete: function() {
                    $("#main").unblock();
                },
                success: function(responses) {
                    let response = JSON.parse(responses);
                    console.log(response);

                    /** clear old response */
                    $('#result_message').empty();
                    $('#table_result_wrapper').empty();

                    if (response?.data?.redaksi) {
                        // console.log(response.data.redaksi);
                        buildTableRedaksi(response.data);
                    }

                    if (response?.data?.panel) {
                        // console.log(response.data.panel);
                        buildTablePanel(response.data.panel);
                    }

                    /** initialize event listener */
                    $('#panel-validation [data-toggle="popover"]').popover();
                    $('#panel-validation .select2').select2();
                    $('#panel-validation .f-input-numeric').each(function() {
                        const t = $(this);
                        t.on('focus', function() {
                            if (t.val() == '0') {
                                t.val('');
                            }
                        });
                        t.on('blur', function() {
                            if (t.val() == '') {
                                t.val('0');
                            }
                        });
                        t.on('keyup', function(e) {
                            let val = $(this).val()
                                .replace(/[^\d.-]/g, '')
                                .replace(/(?!^)-/g, '') // only one minus at start
                                .replace(/(\..*)\./g, '$1'); // only one dot

                            $(this).val(val);
                        });

                    });

                    $('#panel-validation select[name$="[id_bisbisan]"]').each(function() {
                        const t = $(this);
                        t.select2({
                            placeholder: 'Pilih Ukuran',
                            allowClear: true,
                            width: "100%",
                            type: "POST",
                            ajax: {
                                url: '<?= base_url($folder . '/cform/get_bisbisan/'); ?>',
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    var query = {
                                        q: params.term,
                                        i_material: t.closest('tr').find('input[name$="[i_material]"]').val(),
                                    }
                                    return query;
                                },
                                processResults: function(data) {
                                    return {
                                        results: data
                                    };
                                },
                                cache: true
                            }
                        });
                    });

                    $('#panel-validation select[name$="[id_type_makloon][]"]').each(function() {
                        const t = $(this);
                        t.select2({
                            placeholder: 'Pilih Type Makloon',
                            allowClear: true,
                            width: "100%",
                            type: "POST",
                            ajax: {
                                url: '<?= base_url($folder . '/cform/get_type_makloon/'); ?>',
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    var query = {
                                        q: params.term,
                                    }
                                    return query;
                                },
                                processResults: function(data) {
                                    return {
                                        results: data
                                    };
                                },
                                cache: true
                            }
                        });
                    });


                    $('#panel-validation .ibtnDel').each(function() {
                        const t = $(this);
                        t.on('click', function() {
                            const iKodeGroupBarang = $(this).closest('tr').data('i_kode_group_barang');
                            t.closest('tr').remove();
                            // redaksi
                            if (iKodeGroupBarang) {
                                const rows = $(`#panel-validation tr[data-i_kode_group_barang="${iKodeGroupBarang}"][data-scale="child"]`);
                                let number = 1;
                                rows.each(function() {
                                    const row = $(this);
                                    row.find("td").first().text(number);
                                    number++;
                                });
                            } else {
                                // panel
                                const rows = $(`#table_panel_wrapper tbody tr`);
                                let number = 1;
                                rows.each(function() {
                                    const row = $(this);
                                    row.find("td").first().text(number);
                                    number++;
                                });
                            }

                        });
                    });


                    $("#main").unblock();
                },
            });
        });

        $('.dropify').dropify();

        const LIST_GROUP_BARANG = [{
                'i_kode_group_barang': 'GRB0001',
                'e_nama_group_barang': 'BAHAN BAKU'
            },
            {
                'i_kode_group_barang': 'GRB0005',
                'e_nama_group_barang': 'ACC JAHIT'
            },
            {
                'i_kode_group_barang': 'GRB0004',
                'e_nama_group_barang': 'ACC PACKING'
            },
        ];

        function simplifyJoinedTextInsideTable(longTextString, delimiter) {
            if (!longTextString) return;

            const _text = longTextString.split(delimiter);
            if (_text.length <= 1) {
                return _text[0];
            }

            const _html = `${_text[0]}...<i class="fa fa-question-circle fa-lg ml-2 text-dark" tabindex="0" data-trigger="focus" class="btn btn-default" 
                                    data-container="body" 
                                    data-toggle="popover" 
                                    data-placement="bottom" 
                                    data-html="true"
                                    data-title="${_text.join('<br>')}">
                                </i>`;
            return _html;
        }

        function buildTableRedaksi(params = []) {
            if (params.length == 0) {
                return;
            }

            let index = 0;

            let html = `<label>Redaksi</label>`;
            html += `<table class="table color-table success-table table-bordered table-hover mb-5">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Material</th>
                                <th class="d-none">Group Barang</th>
                                <th>Bagian</th>
                                <th>Panjang<br/>Gelaran<br/>(cm)</th>
                                <th>Hasil<br/>Gelaran<br/>(Set)</th>
                                <th>Kebutuhan<br/>Bis-bisan</th>
                                <th>Ukuran<br/>Bis-bisan</th>
                                <th>Tipe<br/>Makloon</th>
                                <th>Kain<br/>Utama</th>
                                <th>Dibudgetkan</th>
                                <th>Jahit</th>
                                <th>Packing</th>
                                <th>Act</th>
                            </tr>
                        </thead>
                        <tbody>`;
            /** BAHAN BAKU */
            if (params?.redaksi?.bahan_baku?.length >= 1) {
                html += `<tr class="table-active" data-i_kode_group_barang="GRB0001" data-scale="parent">
                                <td class="text-left font-weight-bold" colspan="13">RAW MATERIAL (BAHAN BAKU & PEMBANTU)</td>                                
                            </tr>`;

                params.redaksi.bahan_baku.map((obj) => {
                    let bgStyle = 'bg-white';
                    let dataPopover = `data-trigger="hover" data-container="body" data-toggle="popover" data-placement="top" data-title=""`;
                    if (obj?.id_material == 0) {
                        IS_CAN_SUBMIT = false;
                        bgStyle = 'bg-danger';
                        dataPopover = `data-trigger="hover" data-container="body" data-toggle="popover" data-placement="top" data-title="Material tidak ditemukan!!"`;
                    }

                    const textGroupBarang = LIST_GROUP_BARANG.find(item => item.i_kode_group_barang == obj.i_kode_group_barang);

                    html += `<tr class="${bgStyle}" ${dataPopover} data-i_kode_group_barang="GRB0001" data-scale="child">
                                            <td>${index+1}</td>
                                            <td>
                                                ${obj.kode_bahan_baku} - ${obj?.e_material_name || ''}
                                                <input type="hidden" name="items[${index}][kode_bahan_baku]" value="${obj.kode_bahan_baku}"/>
                                                <input type="hidden" name="items[${index}][i_material]" value="${obj?.i_material}" />
                                                <input type="hidden" name="items[${index}][id_material]" value="${obj.id_material}"/>
                                                <input type="hidden" name="items[${index}][i_satuan_code]" value="${obj.i_satuan_code}"/>
                                                <input type="hidden" name="items[${index}][panel]" value="${obj.panel}"/>
                                            </td>
                                            <td class="d-none">${textGroupBarang?.e_nama_group_barang ?? ''}</td>
                                            <td>${simplifyJoinedTextInsideTable(obj?.panel, ",") || ''}</td>
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm f-input-numeric text-right" name="items[${index}][panjang_gelaran]" value="${obj?.panjang_gelaran || ''}" required />
                                            </td>
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm f-input-numeric text-right" name="items[${index}][hasil_gelaran]" value="${obj?.hasil_gelaran || ''}" required />
                                            </td>
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm f-input-numeric text-right" name="items[${index}][n_bis_bisan]" value="0" required />
                                            </td>
                                            <td class="">
                                                <select class="form-control input-sm select2 f-input-select" name="items[${index}][id_bisbisan]"></select>
                                            </td>
                                            <td>
                                                <select class="form-control input-sm select2 f-input-select" style="min-width: 16rem;" name="items[${index}][id_type_makloon][]" multiple></select>
                                            </td>
                                            <td class="text-center">
                                                ${(obj.f_kain_utama) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_kain_utama]" checked />`
                                                : `<input type="checkbox" name="items[${index}][f_kain_utama]" />`}
                                            </td>
                                            <td class="text-center">
                                                ${(obj.f_budgeting) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_budgeting]" checked/>`
                                                : `<input type="checkbox" name="items[${index}][f_budgeting]" />`}
                                            </td>
                                            <td class="text-center">
                                                ${(obj.f_jahit) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_jahit]" checked/>`
                                                : `<input type="checkbox" name="items[${index}][f_jahit]" />`}
                                            </td>
                                            <td class="text-center">
                                                ${(obj.f_packing) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_packing]" checked/>`
                                                : `<input type="checkbox" name="items[${index}][f_packing]" />`}
                                            </td>
                                            <td class="text-center">
                                                <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger">
                                                    <i class="ti-close"></i>
                                                </button>
                                            </td>
                                        </tr>`
                    index++;
                });
            }

            /** ACC JAHIT */
            if (params?.redaksi?.acc_jahit?.length >= 1) {
                /** tambah header */
                html += `<tr class="table-active" data-i_kode_group_barang="GRB0005" data-scale="parent">
                                <td class="text-left font-weight-bold" colspan="13">ACC JAHIT</td>                                
                            </tr>`;

                params.redaksi.acc_jahit.map((obj) => {
                    let bgStyle = 'bg-white';
                    let dataPopover = `data-trigger="hover" data-container="body" data-toggle="popover" data-placement="top" data-title=""`;
                    if (obj?.id_material == 0) {
                        IS_CAN_SUBMIT = false;
                        bgStyle = 'bg-danger';
                        dataPopover = `data-trigger="hover" data-container="body" data-toggle="popover" data-placement="top" data-title="Material tidak ditemukan!!"`;
                    }

                    const textGroupBarang = LIST_GROUP_BARANG.find(item => item.i_kode_group_barang == obj.i_kode_group_barang);

                    html += `<tr class="${bgStyle}" ${dataPopover} data-i_kode_group_barang="GRB0005" data-scale="child">
                                            <td>${index+1}</td>
                                            <td>
                                                ${obj.kode_acc_jahit} - ${obj?.e_material_name || ''}
                                                <input type="hidden" name="items[${index}][kode_acc_jahit]" value="${obj.kode_acc_jahit}"/>
                                                <input type="hidden" name="items[${index}][i_material]" value="${obj?.i_material}" />
                                                <input type="hidden" name="items[${index}][id_material]" value="${obj.id_material}"/>
                                                <input type="hidden" name="items[${index}][i_satuan_code]" value="${obj.i_satuan_code}"/>
                                                <input type="hidden" name="items[${index}][panel]" value="${obj.panel}"/>
                                            </td>
                                            <td class="d-none">${textGroupBarang?.e_nama_group_barang ?? ''}</td>
                                            <td>${simplifyJoinedTextInsideTable(obj?.panel, ', ') || ''}</td>
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm f-input-numeric text-right" name="items[${index}][panjang_gelaran]" value="${obj?.qty || '0'}" required />
                                            </td>
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm f-input-numeric text-right" name="items[${index}][hasil_gelaran]" value="${obj?.hasil_gelaran || '1'}" required />
                                            </td>
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm f-input-numeric text-right" name="items[${index}][n_bis_bisan]" value="0" required />
                                            </td>
                                            <td class="">
                                                <select class="form-control input-sm select2 f-input-select" name="items[${index}][id_bisbisan]"></select>
                                            </td>
                                            <td>
                                                <select class="form-control input-sm select2 f-input-select" style="min-width: 16rem;" name="items[${index}][id_type_makloon][]" multiple></select>
                                            </td>
                                            <td class="text-center">                                               
                                                ${(obj.f_kain_utama) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_kain_utama]" checked />`
                                                : `<input type="checkbox" name="items[${index}][f_kain_utama]" />`}
                                            </td>
                                            <td class="text-center">                            
                                                ${(obj.f_budgeting) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_budgeting]" checked/>`
                                                : `<input type="checkbox" name="items[${index}][f_budgeting]" />`}
                                            </td>
                                            <td class="text-center">
                                                ${(obj.f_jahit) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_jahit]" checked/>`
                                                : `<input type="checkbox" name="items[${index}][f_jahit]" />`}
                                            </td>
                                            <td class="text-center">                            
                                                ${(obj.f_packing) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_packing]" checked/>`
                                                : `<input type="checkbox" name="items[${index}][f_packing]" />`}
                                            </td>
                                            <td class="text-center">
                                                <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger">
                                                    <i class="ti-close"></i>
                                                </button>
                                            </td>
                                        </tr>`
                    index++;
                });
            }

            /** ACC PACKING */
            if (params?.redaksi?.acc_packing?.length >= 1) {
                /** tambah header */
                html += `<tr class="table-active" data-i_kode_group_barang="GRB0004" data-scale="parent">
                                <td class="text-left font-weight-bold" colspan="13">ACC PACKING</td>                                
                            </tr>`;

                params.redaksi.acc_packing.map((obj) => {
                    let bgStyle = 'bg-white';
                    let dataPopover = `data-trigger="hover" data-container="body" data-toggle="popover" data-placement="top" data-title=""`;
                    if (obj?.id_material == 0) {
                        IS_CAN_SUBMIT = false;
                        bgStyle = 'bg-danger';
                        dataPopover = `data-trigger="hover" data-container="body" data-toggle="popover" data-placement="top" data-title="Material tidak ditemukan!!"`;
                    }

                    const textGroupBarang = LIST_GROUP_BARANG.find(item => item.i_kode_group_barang == obj.i_kode_group_barang);

                    html += `<tr class="${bgStyle}" ${dataPopover} data-i_kode_group_barang="GRB0004" data-scale="child">
                                            <td>${index+1}</td>
                                            <td>
                                                ${obj.kode_acc_packing} - ${obj?.e_material_name || ''}
                                                <input type="hidden" name="items[${index}][kode_acc_packing]" value="${obj.kode_acc_packing}"/>
                                                <input type="hidden" name="items[${index}][i_material]" value="${obj?.i_material}" />
                                                <input type="hidden" name="items[${index}][id_material]" value="${obj.id_material}"/>
                                                <input type="hidden" name="items[${index}][i_satuan_code]" value="${obj.i_satuan_code}"/>
                                                <input type="hidden" name="items[${index}][panel]" value="${obj.panel}"/>
                                            </td>
                                            <td class="d-none">${textGroupBarang?.e_nama_group_barang ?? ''}</td>
                                            <td>${simplifyJoinedTextInsideTable(obj?.panel, ',') || ''}</td>
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm f-input-numeric text-right" name="items[${index}][panjang_gelaran]" value="${obj?.qty || '0'}" required />
                                            </td>
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm f-input-numeric text-right" name="items[${index}][hasil_gelaran]" value="${obj?.hasil_gelaran || '1'}" required />
                                            </td>
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm f-input-numeric text-right" name="items[${index}][n_bis_bisan]" value="0" required />
                                            </td>
                                            <td class="">
                                                <select class="form-control input-sm select2 f-input-select" name="items[${index}][id_bisbisan]"></select>
                                            </td>
                                            <td>
                                                <select class="form-control input-sm select2 f-input-select" style="min-width: 16rem;" name="items[${index}][id_type_makloon][]" multiple></select>
                                            </td>
                                            <td class="text-center">                            
                                                ${(obj.f_kain_utama) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_kain_utama]" checked />`
                                                : `<input type="checkbox" name="items[${index}][f_kain_utama]" />`}
                                            </td>
                                            <td class="text-center">                            
                                                ${(obj.f_budgeting) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_budgeting]" checked/>`
                                                : `<input type="checkbox" name="items[${index}][f_budgeting]" />`}
                                            </td>
                                            <td class="text-center">
                                                ${(obj.f_jahit) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_jahit]" checked/>`
                                                : `<input type="checkbox" name="items[${index}][f_jahit]" />`}
                                            </td>
                                            <td class="text-center">                            
                                                ${(obj.f_packing) == 't' 
                                                ? `<input type="checkbox" name="items[${index}][f_packing]" checked/>`
                                                : `<input type="checkbox" name="items[${index}][f_packing]" />`}
                                            </td>
                                            <td class="text-center">
                                                <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger">
                                                    <i class="ti-close"></i>
                                                </button>
                                            </td>
                                        </tr>`
                    index++;
                });
            }

            html += `</tbody>
                    </table>`;

            $('#table_redaksi_wrapper').html(html);
        }

        function buildTablePanel(params = []) {
            if (params.length == 0) {
                return;
            }

            let html = `<label>Panel</label>`;
            html += `<table class="table color-table info-table table-bordered table-hover mb-5">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Material</th>
                                <th>Bagian<br/>Panel</th>
                                <th>Kode Panel</br/>(Generated)</th>
                                <th>QTY<br/>Penyusun</th>
                                <th>Panjang<br/>(CM)</th>
                                <th>Lebar<br/>(CM)</th>
                                <th>Panjang<br/>Gelaran</br/>(CM)</th>
                                <th>Lebar<br/>Gelarang<br/>(CM)</th>
                                <th>Hasil<br/>Gelarang<br/>(Set)</th>
                                <th>Efficiency<br/>Marker<br/>(%)</th>
                                <th>Print</th>
                                <th>Bordir</th>
                                <th>Makloon</th>
                            </tr>
                        </thead>
                        <tbody>`;
            const iProduct = $('#i_product').val();
            params.map((obj, index) => {
                let bgStyle = 'bg-white';
                let dataPopover = `data-trigger="hover" data-container="body" data-toggle="popover" data-placement="top" data-title=""`;
                if (obj?.id_material == 0) {
                    IS_CAN_SUBMIT = false;
                    bgStyle = 'bg-danger';
                    dataPopover = `data-trigger="hover" data-container="body" data-toggle="popover" data-placement="top" data-title="Material tidak ditemukan!!"`;
                }

                const textGroupBarang = LIST_GROUP_BARANG.find(item => item.i_kode_group_barang == obj.i_kode_group_barang);
                const iKodePanel = `${iProduct}_${obj.kode_bahan_baku}_${obj.panel}`.trim();

                html += `<tr class="${bgStyle}" ${dataPopover}>
                                        <td>${index+1}</td>
                                        <td>
                                            ${obj?.kode_bahan_baku} - ${obj?.e_material_name || ''}
                                            <input type="hidden" name="items_panel[${index}][kode_bahan_baku]" value="${obj.kode_bahan_baku}"/>
                                            <input type="hidden" name="items_panel[${index}][id_material]" value="${obj.id_material}"/>
                                            <input type="hidden" name="items_panel[${index}][i_satuan_code]" value="${obj.i_satuan_code}"/>
                                            <input type="hidden" name="items_panel[${index}][qty_dalam_1_gelaran]" value="${obj.qty_dalam_1_gelaran}"/>
                                        </td>                                        
                                        <td>
                                            <input type="text" class="form-control input-sm" style="min-width: 28rem;" name="items_panel[${index}][panel]" value="${obj.panel}" readonly/>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input-sm" style="min-width: 42rem;" name="items_panel[${index}][i_kode_panel]" value="${iKodePanel}" readonly/>
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control input-sm f-input-numeric text-right" style="min-width: 8rem;" name="items_panel[${index}][panel_qty]" value="${obj.panel_qty || '0'}" required/>
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control input-sm f-input-numeric text-right" style="min-width: 8rem;" name="items_panel[${index}][panel_panjang_cm]" value="${obj.panel_panjang_cm || '0'}" required/>
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control input-sm f-input-numeric text-right" style="min-width: 8rem;" name="items_panel[${index}][panel_lebar_cm]" value="${obj.panel_lebar_cm || '0'}" required/>
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control input-sm f-input-numeric text-right" style="min-width: 8rem;" name="items_panel[${index}][panjang_gelaran]" value="${obj.panjang_gelaran || '0'}" required/>
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control input-sm f-input-numeric text-right" style="min-width: 8rem;" name="items_panel[${index}][lebar_gelaran]" value="${obj.lebar_gelaran || '0'}" required/>
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control input-sm f-input-numeric text-right" style="min-width: 8rem;" name="items_panel[${index}][hasil_gelaran]" value="${obj.hasil_gelaran || '0'}" required/>
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control input-sm f-input-numeric text-right" style="min-width: 8rem;" name="items_panel[${index}][efficiency_marker]" value="${obj?.efficiency_marker || '0'}" required/>
                                        </td>
                                        <td class="text-center">
                                            ${(obj?.f_print) == 't' 
                                            ? `<input type="checkbox" name="items_panel[${index}][f_print]" checked />`
                                            : `<input type="checkbox" name="items_panel[${index}][f_print]" />`}
                                        </td>
                                        <td class="text-center">
                                            ${(obj?.f_bordir) == 't' 
                                            ? `<input type="checkbox" name="items_panel[${index}][f_bordir]" checked />`
                                            : `<input type="checkbox" name="items_panel[${index}][f_bordir]" />`}
                                        </td>
                                        <td class="text-center">
                                            <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger">
                                                <i class="ti-close"></i>
                                            </button>
                                        </td>
                                    </tr>`
            });

            html += `</tbody>
                    </table>`;

            $('#table_panel_wrapper').html(html);
        }

        $("#submit").click(function(event) {
            console.log('submit ', IS_CAN_SUBMIT);
            /** validasi item */
            const countRowRedaksi = $('#table_redaksi_wrapper tbody tr').length || 0;
            if (countRowRedaksi <= 0) {
                swal('Perhatian', 'Data redaksi tidak ada!', 'info');
                return false;
            }

            const countRowPanel = $('#table_panel_wrapper tbody tr').length || 0;
            if (countRowPanel <= 0) {
                swal('Perhatian', 'Data panel tidak ada!', 'info');
                return false;
            }

            return;

            // if (IS_CAN_SUBMIT) {
            //     return true;
            // }

            // return false;
        })

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });


        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#addrow").attr("disabled", true);
        }); */

    }); /** end of document ready */
</script>