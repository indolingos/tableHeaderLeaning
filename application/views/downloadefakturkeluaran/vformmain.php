<style>
    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r,
    .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before,
    #button-10 .knobs:after,
    #button-10 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-10 .knobs:before {
        content: '';
        left: 0px;
        background-color: #03A9F4;
    }

    #button-10 .knobs:after {
        content: 'Satuan';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #F44336;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }

    .autoComplete_wrapper {
        position: relative;
        width: 100%;
    }

    .autoComplete_wrapper>input {
        width: 100% !important;
        color: #c7c7c7 !important;
        /* teks hitam */
        border: 1px solid #c7c7c7 !important;
        border-radius: 4px !important;
        /* radius tidak terlalu melengkung */
        box-sizing: border-box;
        padding: 6px 10px;
    }

    /* .autoComplete_wrapper>ul {
        z-index: 999 !important;
    } */

    .ui-autocomplete,
    .autocomplete-items {
        z-index: 9999 !important;
    }

    .autoComplete_wrapper>input::placeholder,
    .autoComplete_wrapper>input:focus,
    .autoComplete_wrapper>input:hover {
        color: #363636 !important;
        /* placeholder abu-abu */
    }

    .autoComplete_wrapper>input:focus,
    .autoComplete_wrapper>input:hover {
        border: 1px solid #363636 !important;
    }

    .bootbox-xl .modal-dialog {
        max-width: 90% !important;
        /* sama dengan modal-xl Bootstrap */
    }

    #serverside-referensi-nota th,
    #serverside-referensi-nota td {
        cursor: grab;
    }

    .dropzone {
        border: 2px dashed #aaa;
        border-radius: 6px;
        padding: 8px;
        min-height: 38px;
    }

    .dropzone.dropping {
        border-color: #0d6efd;
        background: #eef6ff;
    }

    #serverside-export-href thead th:nth-child(10),
    #serverside-export-href tbody td:nth-child(10),
    #serverside-export-href thead th:nth-child(11),
    #serverside-export-href tbody td:nth-child(11),
    #serverside-export-href thead th:nth-child(12),
    #serverside-export-href tbody td:nth-child(12),
    #serverside-export-href thead th:nth-child(13),
    #serverside-export-href tbody td:nth-child(13),
    #serverside-export-href thead th:nth-child(14),
    #serverside-export-href tbody td:nth-child(14) {
        display: none;
    }

    .modal-header {
        display: flex;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom ?>/<?= $dto ?>/<?= $f_filter ?>/<?= $i_nota_mulai ?>/<?= $i_nota_akhir ?>/<?= $i_nota_satuan ?>/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="form-group row justify-content-center">
                    <div class="col-md-3">
                        <label>Dari Tanggal</label>
                        <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                    </div>
                    <div class="col-sm-3">
                        <label>Sampai Tanggal</label>
                        <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                    </div>
                </div>
                <div class="form-group row justify-content-center">
                    <div class="col-sm-2">
                        <label>Filter by</label>
                        <div class="toggle-button-cover">
                            <div class="button-cover">
                                <div class="button b2" id="button-10">
                                    <input type="checkbox" class="checkbox" name="f_filter" id="f_filter" onchange="changeFilterMode()" <?= ($f_filter == 'on') ? 'checked' : '' ?>>
                                    <div class="knobs">
                                        <span><?= ($f_filter == 'on') ? 'Satuan' : 'Range' ?></span>
                                    </div>
                                    <div class="layer"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2 filter_range_tambah <?= ($f_filter == 'on') ? 'd-none' : '' ?>">
                        <label>Dokumen Awal</label>
                        <select name="i_nota_mulai" id="i_nota_mulai" data-placeholder="No Nota Awal" class="form-control select2">
                            <option value="<?= $i_nota_mulai; ?>"><?= $i_nota_id_mulai; ?></option>
                        </select>
                    </div>
                    <div class="col-sm-2 filter_range_tambah <?= ($f_filter == 'on') ? 'd-none' : '' ?>">
                        <label>Dokumen Akhir</label>
                        <select name="i_nota_akhir" id="i_nota_akhir" data-placeholder="No Nota Akhir" class="form-control select2">
                            <option value="<?= $i_nota_akhir; ?>"><?= $i_nota_id_akhir; ?></option>
                        </select>
                    </div>
                    <div class="col-sm-4 filter_satuan_tambah <?= ($f_filter == 'on') ? '' : 'd-none' ?>">
                        <label>Dokumen (Satuan)</label>
                        <input type="text" name="i_nota_satuan" id="i_nota_satuan" autocomplete="new-search" class="form-control" placeholder="Tambah Nota" value="<?= $i_nota_satuan ?>">
                    </div>
                </div>
                <div class="form-group row justify-content-center">
                    <div class="col-sm-2">
                        <button type="submit" id="submit" class="btn btn-block btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                    </div>
                    <div class="col-sm-2">
                        <button type="button" id="submitupload" class="btn btn-block btn-primary btn-sm" onclick="uploadFileCoretax()"><i class="fa fa-upload"></i>&nbsp;&nbsp;Upload</button>
                    </div>
                    <div class="col-sm-2">
                        <button type="button" id="submitdownload" class="btn btn-block btn-success btn-sm" onclick="downloadXMLCoretax()"><i class="fa fa-download"></i>&nbsp;&nbsp;Download</button>
                    </div>
                </div>
                </form>
                <div class="table-responsive table_nota rounded">
                    <!-- <table id="serverside-export-href" class="table color-table success-table table-bordered class"> -->
                    <table id="serverside-export-href" class="display nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Seri Pajak</th>
                                <th>No Nota</th>
                                <th>Tgl Nota</th>
                                <th>No SJ</th>
                                <th>Tgl SJ</th>
                                <th>Nama Pelanggan</th>
                                <th>Nama Area Provinsi</th>
                                <th>Status</th>
                                <th>Buyer Dokumen</th>
                                <th>Buyer Dokumen Full</th>
                                <th>Data Tin Customer</th>
                                <th>Nota Array</th>
                                <th>Nota ID</th>
                                <th>Buyer Dokumen</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($data_nota->num_rows() > 0) {
                                foreach ($data_nota->result() as $key => $row) { ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= $row->i_seri_pajak ?></td>
                                        <td><?= $row->i_nota_id ?></td>
                                        <td><?= $row->d_nota ?></td>
                                        <td><?= $row->i_do_id ?></td>
                                        <td><?= $row->d_do ?></td>
                                        <td><?= $row->customer ?></td>
                                        <td><?= $row->e_area_name ?></td>
                                        <td class="text-center">
                                            <span class="label label-<?= $row->status_name == 'Belum Upload' ? 'danger' : 'success' ?> label-rounded"><?= $row->status_name ?></span>
                                        </td>
                                        <td><?= $row->buyerdocument ?></td>
                                        <td><?= $row->buyerdocumentfull ?></td>
                                        <td><?= $row->data_tin_customer ?></td>
                                        <td><?= $row->nota_array ?></td>
                                        <td><?= $row->id ?></td>
                                        <td>
                                            <select class="form-control buyerdocument" name="buyerdocument" id="buyerdocument<?= $row->id ?>" data-placeholder="Pilih Buyer Dokumen">
                                                <?php foreach (json_decode($row->option_select) as $key) { ?>
                                                    <option value="<?= $key->value ?>" <?= $key->selected ?>><?= $key->text ?></option>
                                                <?php } ?>
                                            </select>
                                        </td>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const TabelDataExportHrefXml = function() {
        if (!$().DataTable) {
            // console.warn('Warning - datatables.min.js is not loaded.');
            return;
        }
        let selectorName = "#serverside-export-href";
        let table = document.querySelector(selectorName);
        var t = $(selectorName).DataTable({
            autoWidth: false,
            // pageLength: 10,
            order: [
                [1, "desc"]
            ],
            columnDefs: [{
                    targets: [0],
                    width: "3%",
                    orderable: false,
                    className: "text-center",
                },
                /* {
                    targets: [9, 10, 11, 12],
                    visible: false,
                }, */
            ],
            lengthMenu: [
                [10, 25, 50, -1],
                ["10", "25", "50", "All"],
            ],
            language: {
                decimal: "",
                emptyTable: "Tidak ada data yang tersedia pada tabel ini",
                info: "Menampilkan _START_ Sampai _END_ Dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 Sampai 0 Dari 0 Data",
                infoFiltered: "(disaring dari _MAX_ data keseluruhan)",
                infoPostFix: "",
                thousands: ".",
                lengthMenu: "<span>Tampilkan</span> _MENU_ Data",
                loadingRecords: "Sedang memproses...",
                processing: "Sedang memproses...",
                search: "Cari:",
                searchPlaceholder: "Cari Data",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    next: "Selanjutnya",
                    previous: "Sebelumnya",
                },
            },
            bStateSave: true,
            fnStateSave: function(oSettings, oData) {
                localStorage.setItem("offersDataTables", JSON.stringify(oData));
            },
            fnStateLoad: function(oSettings) {
                return JSON.parse(localStorage.getItem("offersDataTables"));
            },
        });
        t.on("draw.dt", function() {
            initSelectBuyerDocument();
        });
        $("div.dataTables_filter input", t.table().container()).focus();
        // initSelectBuyerDocument(t);
    };

    $(document).ready(function() {
        TabelDataExportHrefXml();
        $('.select2').select2();
        Calendar('.date');
        initSelectBuyerDocument();
    });

    $(document).ready(function() {
        $('#i_nota_mulai, #i_nota_akhir').select2({
            allowClear: true,
            width: '100%',
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_document'); ?>',
                dataType: 'json',
                type: "POST",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        dfrom: $('#dfrom').val(),
                        dto: $('#dto').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        // Basic
        const tambahnota = new autoComplete({
            selector: "#i_nota_satuan",
            data: {
                src: async (query) => {
                    try {
                        const req = await fetch(`${base_url}<?= $folder ?>/cform/get_nota?dfrom=${$("#dfrom").val()}&dto=${$("#dto").val()}`);
                        const res = await req.json();
                        // Update maxResults berdasarkan panjang data
                        tambahnota.resultsList.maxResults = res.length;
                        return res;
                    } catch (error) {
                        console.error(error);
                        return [];
                    }
                },
                filter: (list) => {
                    // Filter duplicates
                    // incase of multiple data keys usage
                    const filteredResults = Array.from(
                        new Set(list.map((value) => value.match))
                    ).map((nota) => {
                        return list.find((value) => value.match === nota);
                    });

                    return filteredResults;
                },
                keys: ['text']
            },
            resultItem: {
                highlight: true,
            },
            resultsList: {
                maxResults: 10,
            },
            query: (query) => {
                // Split query into array
                const querySplit = query.split(",");
                // Get last query value index
                const lastQuery = querySplit.length - 1;
                // Trim new query
                const newQuery = querySplit[lastQuery].trim();

                return newQuery;
            },
            events: {
                input: {
                    selection: function(event) {
                        const feedback = event.detail;
                        const input = tambahnota.input;
                        // Trim selected Value
                        const selection = feedback.selection.value.text.trim();
                        // Split query into array and trim each value
                        const query = input.value.split(",").map(item => item.trim());
                        // Remove last query
                        query.pop();
                        // Add selected value
                        query.push(selection);
                        // Replace Input value with the new query
                        input.value = query.join(", ") + ", ";
                    },
                },
                list: {
                    scroll: (event) => {
                        console.log("Results List scrolled!");
                    }
                }
            }
        });
    });

    function changeFilterMode() {
        console.log($(`#f_filter`).is(':checked'));
        if ($(`#f_filter`).is(':checked') == true) {
            $(`.knobs>span`).text('Range');
            $(`.filter_satuan_tambah`).removeClass('d-none');
            // $(`.autoComplete_wrapper`).css('display', 'block');
            $(`.filter_range_tambah`).addClass('d-none');
        } else {
            // $(`.knobs>span`).text('Range');
            $(`.filter_satuan_tambah`).addClass('d-none');
            // $(`.autoComplete_wrapper`).css('display', 'none');
            $(`.filter_range_tambah`).removeClass('d-none');
        }
    }

    function downloadXMLCoretax() {
        if ($(`#serverside-export-href`).DataTable().column(12).data().toArray().length > 0) {
            let allCol12 = JSON.stringify($(`#serverside-export-href`).DataTable().column(12).data().toArray());
            let encoded = btoaUnicode(allCol12);
            let form = document.createElement("form");
            form.method = "POST";
            form.action = base_url + "<?= $folder ?>/cform/export";
            form.target = "_blank";

            form.innerHTML = `
                <input type="hidden" name="dfrom" value="${$("#dfrom").val()}">
                <input type="hidden" name="dto" value="${$("#dto").val()}">
                <input type="hidden" name="i_nota_mulai" value="${$("#i_nota_mulai").val()}">
                <input type="hidden" name="i_nota_akhir" value="${$("#i_nota_akhir").val()}">
                <input type="hidden" name="i_nota_satuan" value="${$("#i_nota_satuan").val()}">
                <input type="hidden" name="data_nota" value='${encoded}'>
            `;
            let table_nota = document.querySelector('.table_nota');
            table_nota.appendChild(form);
            form.submit();
            form.remove();
        } else {
            swal({
                title: "Maaf :(",
                text: `data nota dalam tabel kosong, silahkan cari di periode yang lain`,
                type: "error",
                timer: 1500,
                timerProgressBar: true,
                showConfirmButton: false,
            });
            return false;
        }
    }

    function uploadFileCoretax() {
        bootbox.dialog({
            title: 'Upload File From Coretax',
            keyboard: true,
            size: 'large',
            message: `<form action="" id="form-upload-coretax">
                        <div class="row mb-3">
                            <label class="col-md-6">Upload File </label>
                            <label class="col-md-6 text-right" for="input-file-now">Extention nya harus .xlsx</label>
                            <input type="file" id="input-file-now" name="fileupload" class="dropify" /><br>
                            <div class="form-text text-danger">*File is required to upload</div>
                        </div>
                    </form>`,
            backdrop: true,
            onEscape: true,
            animate: false,
            buttons: {
                success: {
                    label: 'Upload',
                    className: 'btn btn-success',
                    callback: function() {
                        let uploadfile = $('input[name=fileupload]')[0].files[0];

                        if (typeof uploadfile == 'undefined') {
                            bootbox_alerta("File harus diisi sebelum diupload!");
                            return false;
                        }

                        let formData = new FormData();
                        formData.append('uploadfile', uploadfile);
                        uploadProcess(formData);
                    }
                }
            },
            onShown: function(e) {
                // cari header modal                
                let header = $(e.currentTarget).find(".modal-header");
                // pastikan belum ada tombol close
                if (header.find(".bootbox-close-button").length > 0) {
                    header.find(".bootbox-close-button").addClass(`btn btn-danger btn-sm btn-rounded`).html('<i class="fa fa-close text-white"></i>');
                }
            }
        });

        $('.dropify').dropify();
    }

    function uploadProcess(formData) {
        $.ajax({
            type: "POST",
            url: base_url + '<?= $folder ?>/cform/load',
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            async: false,
            success: function(res) {
                let json = JSON.parse(res);
                let sama = json.sama;
                let status = json.status;
                let data = json.data;
                if (sama == true) {
                    if (status == 'berhasil') {
                        setToTable(data);
                    } else {
                        bootbox_alerta('File gagal di upload!');
                    }
                } else {
                    bootbox_alerta('File gagal di upload!');
                }
            }
        })
    }

    function setToTable(data) {
        let no = 0;
        bootbox.dialog({
            title: 'Preview File Uploaded',
            className: 'bootbox-xl',
            animate: false,
            message: `<form action="" id="form-input-coretax">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Nomor Faktur Cell</label>
                                <input id="i_seri_pajak" name="i_seri_pajak" type="text" class="form-control dropzone" placeholder="Tarik header cell kesini" required readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Faktur Cell</label>
                                <input id="d_seri_pajak" name="d_seri_pajak" type="text" class="form-control dropzone" placeholder="Tarik header cell kesini" required readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Referensi Faktur Cell</label>
                                <input id="i_referensi_nota" name="i_referensi_nota" type="text" class="form-control dropzone" placeholder="Tarik header cell kesini" required readonly>
                            </div>
                        </div>
                    </form>
                    <span class="text-danger form-text"><em>*Tarik Cell Header/Item ke dalam inputan sesuai dengan namanya</em></span>
                    <div class="table-responsive rounded">
                        <table id="serverside-referensi-nota" class="display nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    ${
                                        (data.header.length > 0) 
                                        ? data.header.map((d, ind) => `<th draggable="true" data-col-index="${ind}">${d} - (${ind})</th>`).join('')
                                        : `<th>Nothing to show</th>`
                                    }
                                </tr>
                            </thead>
                            <tbody>
                                ${
                                    (data.detail.length > 0)
                                    ? data.detail.map((row, ind) => {
                                        no++;
                                        return `<tr>
                                            <td>${no}</td>
                                            ${row.map((col, index) => `<td draggable="true" data-col-index="${index}">${col}</td>`).join('')}
                                        </tr>`
                                    }).join('')
                                    : `
            `
                                }
                            </tbody>
                        </table>
                    </div>`,
            buttons: {
                success: {
                    label: 'Submit',
                    className: 'btn-success',
                    callback: function() {
                        let i_seri_pajak = $('#i_seri_pajak').val();
                        let d_seri_pajak = $('#d_seri_pajak').val();
                        let i_referensi_nota = $('#i_referensi_nota').val();
                        if (i_seri_pajak == '' || d_seri_pajak == '' || i_referensi_nota == '') {
                            bootbox_alerta('Nomor Faktur, Tanggal Faktur, dan Referensi Faktur belum terisi!!');
                            return false;
                        }

                        updateNota(i_seri_pajak, d_seri_pajak, i_referensi_nota);
                        return false;
                    }
                },
            },
            onShown: function(e) {
                // cari header modal                
                let header = $(e.currentTarget).find(".modal-header");
                // pastikan belum ada tombol close
                if (header.find(".bootbox-close-button").length > 0) {
                    header.find(".bootbox-close-button").addClass(`btn btn-danger btn-sm btn-rounded`).html('<i class="fa fa-close text-white"></i>');
                }
            }
        });

        $("#serverside-referensi-nota").DataTable({
            paging: true,
            pagingType: "full_numbers",
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            order: [
                [1, 'asc']
            ],
            columnDefs: [{
                orderable: false,
                targets: 0
            }, ],
            initComplete: function() {
                // $('.dt-buttons > button').removeClass('btn-secondary').addClass('btn-primary');
                $(".dt-buttons > a.buttons-page-length")
                    .removeClass("btn-success")
                    .addClass("btn-info");
                const customTooltipElement = document.querySelectorAll(
                    "[data-popup=tooltip-custom]"
                );
                if (customTooltipElement) {
                    customTooltipElement.forEach((e) => {
                        new bootstrap.Tooltip(e, {
                            customClass: "tooltip-custom",
                            // template: '<div class="tooltip" role="tooltip"><div class="tooltip-arrow border-teal"></div><div class="tooltip-inner bg-teal text-white"></div></div>'
                        });
                    });
                }
            },
            language: {
                decimal: "",
                emptyTable: "Tidak ada data yang tersedia pada tabel ini",
                info: "Menampilkan _START_ Sampai _END_ Dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 Sampai 0 Dari 0 Data",
                infoFiltered: "(disaring dari _MAX_ data keseluruhan)",
                infoPostFix: "",
                thousands: ".",
                lengthMenu: "<span>Tampilkan</span> _MENU_ Data",
                loadingRecords: "Sedang memproses...",
                processing: "Sedang memproses...",
                search: "Cari:",
                searchPlaceholder: "Cari Data",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    next: "Selanjutnya",
                    previous: "Sebelumnya",
                },
            },
        });
        $("#serverside-referensi-nota").DataTable().on("draw.dt", function() {
            resetNumberTable("#serverside-referensi-nota");
        });

        resetNumberTable("#serverside-referensi-nota");

        const table = document.querySelector("#serverside-referensi-nota");
        const i_seri_pajak = document.getElementById("i_seri_pajak");
        const d_seri_pajak = document.getElementById("d_seri_pajak");
        const i_referensi_nota = document.getElementById("i_referensi_nota");

        table.addEventListener("dragstart", (e) => {
            const el = e.target;
            if (!(el instanceof HTMLElement)) return;
            const colIndex = el.dataset.colIndex;

            if (!colIndex) return;
            const isHeader = el.tagName === "TH";
            const payload = {
                type: isHeader ? "column" : "cell",
                colIndex: Number(colIndex),
                text: el.textContent.trim(),
            };
            e.dataTransfer.setData("application/x-tabledrag", JSON.stringify(payload));
            e.dataTransfer.setData("text/plain", payload.text);
            e.dataTransfer.effectAllowed = "copy";
        });

        [i_seri_pajak, d_seri_pajak, i_referensi_nota].forEach((zone) => {
            zone.addEventListener("dragover", (e) => {
                e.preventDefault();
                zone.classList.add("dropping");
            });
            zone.addEventListener("dragleave", () =>
                zone.classList.remove("dropping")
            );
            zone.addEventListener("drop", (e) => {
                e.preventDefault();
                zone.classList.remove("dropping");
                let data = null;
                const custom = e.dataTransfer.getData("application/x-tabledrag");
                if (custom) {
                    try {
                        data = JSON.parse(custom);
                    } catch {}
                }
                const fallback = e.dataTransfer.getData("text/plain");
                let i_seri_pajak_current = document.getElementById("i_seri_pajak");
                let d_seri_pajak_current = document.getElementById("d_seri_pajak");
                let i_referensi_nota_current = document.getElementById("i_referensi_nota");

                switch (true) {
                    case data?.colIndex == parseInt(i_seri_pajak_current.value) && i_seri_pajak_current.id != zone.id:
                        swal_alert(data);
                        /* return; */
                        break;
                    case data?.colIndex == parseInt(d_seri_pajak_current.value) && d_seri_pajak_current.id != zone.id:
                        swal_alert(data);
                        /* return; */
                        break;
                    case data?.colIndex == parseInt(i_referensi_nota_current.value) && i_referensi_nota_current.id != zone.id:
                        swal_alert(data);
                        /* return; */
                        break;
                    default:
                        zone.value = data?.colIndex /* || fallback || "" */ ;
                        break;
                }
            });
        });
    }

    function updateNota(i_seri_pajak, d_seri_pajak, i_referensi_nota) {
        swal({
            title: "Are you sure?",
            text: "update nomor faktur pajak nota",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak",
            closeOnConfirm: true,
            closeOnCancel: true
        }, function(isConfirm) {
            if (isConfirm) {
                let tr_element = $(`#serverside-referensi-nota`).DataTable();
                let data_nota = [];

                if (tr_element.rows()[0].length > 0) {
                    tr_element.rows().every(function() {
                        let $row = $(this.node());
                        let val_i_seri_pajak = $row.find(`td[data-col-index="${i_seri_pajak}"]`).text().trim();
                        let val_d_seri_pajak = $row.find(`td[data-col-index="${d_seri_pajak}"]`).text().trim();
                        let val_i_referensi_nota = $row.find(`td[data-col-index="${i_referensi_nota}"]`).text().trim();
                        data_nota.push({
                            'i_seri_pajak': val_i_seri_pajak,
                            'd_seri_pajak': val_d_seri_pajak,
                            'i_referensi_nota': val_i_referensi_nota,
                        });
                    })
                }

                if (data_nota.length > 0) {
                    let formData = new FormData();
                    formData.append('data_nota', JSON.stringify(data_nota));
                    $.ajax({
                        type: "POST",
                        url: base_url + '<?= $folder ?>/cform/update_nota',
                        data: formData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        async: false,
                        success: function(res) {
                            let json = JSON.parse(res);
                            if (json.sukses == true && json.ada == true) {
                                bootbox.hideAll();
                                show('<?= $folder; ?>/cform/index/<?= $dfrom ?>/<?= $dto ?>/<?= $f_filter ?>/<?= $i_nota_mulai ?>/<?= $i_nota_akhir ?>/<?= $i_nota_satuan ?>/', '#main');
                                bootbox_alerta(json.message);
                            } else if (json.sukses == false && json.ada == true) {
                                bootbox_alerta(json.message);
                            } else {
                                bootbox_alerta(json.message);
                            }
                        }
                    })
                } else {
                    bootbox_alerta('Data table kosong!');
                }
            }
        });
    }

    function bootbox_alerta(message) {
        return bootbox.alert({
            title: 'Alerta!',
            message: message,
            backdrop: true,
            keyboard: true,
            animate: false,
            buttons: {
                ok: {
                    className: "btn-info" // kasih class ke tombol
                }
            },
            onShown: function(e) {
                // cari header modal                
                let header = $(e.currentTarget).find(".modal-header");
                // pastikan belum ada tombol close
                if (header.find(".bootbox-close-button").length > 0) {
                    header.find(".bootbox-close-button").addClass(`btn btn-danger btn-sm btn-rounded`).html('<i class="fa fa-close text-white"></i>');
                }
            }
        });
    }

    function swal_alert(data) {
        return swal({
            title: "Maaf :(",
            text: `${data?.text} / index ${data?.colIndex} sudah ada di inputan lain`,
            type: "error",
            timer: 1500,
            timerProgressBar: true,
            showConfirmButton: false,
        })
    }

    function getColumnValues(tbl, index) {
        return Array.from(tbl.tBodies[0].rows).map((row) =>
            (row.cells[index]?.textContent || "").trim()
        );
    }

    function btoaUnicode(str) {
        return btoa(unescape(encodeURIComponent(str)));
    }

    function atobUnicode(str) {
        return decodeURIComponent(escape(atob(str)));
    }

    function initSelectBuyerDocument() {
        $(".buyerdocument").select2({
            width: '100%',
        }).change(function() {
            let data = $(this).select2('data')[0];
            let buyerdocumentvalue = data.id;
            let buyerdocumenttext = data.text;

            // Ambil row DataTables dari select2 yang sedang di-change
            let row = $(`#serverside-export-href`).DataTable().row($(this).closest('tr'));
            let rowData = row.data(); // seluruh data di row

            // Ambil index row
            let rowIndex = row.index();

            // Ambil value di kolom tertentu (misalnya col ke-10, 11, 12)
            let datatincustomer = JSON.parse(rowData[11])[0];
            let notaArray = JSON.parse(rowData[12]);

            let notaArrayNew = notaArray.map(item => {
                let datatin;
                if (buyerdocumenttext == datatincustomer.tinnpwp.tinbuyerdocumentfull) {
                    datatin = datatincustomer.tinnpwp;
                } else if (buyerdocumenttext == datatincustomer.tinnik.tinbuyerdocumentfull) {
                    datatin = datatincustomer.tinnik;
                } else if (buyerdocumenttext == datatincustomer.tinnatid.tinbuyerdocumentfull) {
                    datatin = datatincustomer.tinnatid;
                } else if (buyerdocumenttext == datatincustomer.tinotid.tinbuyerdocumentfull) {
                    datatin = datatincustomer.tinotid;
                } else {
                    return item;
                }
                return {
                    ...item,
                    buyertin: datatin.tinbuyertin,
                    buyerdocument: buyerdocumentvalue,
                    buyerdocumentnumber: datatin.tinbuyerdocumentnumber,
                    buyername: datatin.tinbuyername,
                    buyeradress: datatin.tinbuyeradress,
                    buyeridtku: datatin.tinbuyeridtku,
                };
            });

            $(`#serverside-export-href`).DataTable().cell(rowIndex, 12).data(JSON.stringify(notaArrayNew)).invalidate();
        });
    }

    function resetNumberTable(selectorName) {
        let i = 1;
        $(selectorName).DataTable().column(0, {
            search: 'applied',
            order: 'applied'
        }).nodes().each(function(cell) {
            cell.innerHTML = i++;
        });
    }
</script>