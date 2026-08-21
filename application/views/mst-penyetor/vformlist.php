<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <input type="hidden" id="id_menu" value="<?= $i_menu; ?>">
                <input type="hidden" id="path" value="<?= $folder; ?>">
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <button type="button" id="exportData" class="btn btn-success btn-sm mt-2"><i class="fa fa-download"></i>&nbsp;&nbsp;Download Template</button>&nbsp;&nbsp;
                            <button type="button" id="importData" class="btn btn-primary btn-sm mt-2"><i class="fa fa-upload"></i>&nbsp;&nbsp;Upload Data</button>
                        </div>
                    </div>
                </div>
                <table id="serverside_grouping" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Kode Customer</th>
                            <th>Nama Customer</th>
                            <th>Nama Area Customer</th>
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

<!-- Modal Upload -->
<div class="modal" id="modalUpload<?= $this->i_menu ?>" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Upload Template Harga Konsinyasi</b></h4>
            </div>
            <form onsubmit="return false;">
                <div class="modal-body">
                    <div class="alert alert-danger alert-bordered mb-2 mt-2" style="text-align:left">
                        <strong>Informasi Upload:</strong>
                        <ul class="mb-0">
                            <li>Gunakan template hasil download sistem.</li>
                            <li>Pastikan Data dan File yang dipilih sudah sesuai.</li>
                        </ul>
                    </div>

                    <div class="pt-3">
                        <input type="file" id="uploadFile" class="form-control form-control-sm" accept=".csv, .xls, .xlsx">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" id="actUploadData" class="btn btn-success btn-sm close-modal" data-dismiss="modal">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Modal -->

<script>
    $(document).ready(function() {
        // datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data');
        function cetak(id) {
            var lebar = 1024;
            var tinggi = 768;
            eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
        }   

        const reloadDatatable = (serversideTable) => {
            $(`.ph-magnifying-glass`).on('click', function () {
                $(serversideTable).DataTable().ajax.reload();
            })
        }

        const AddLoadingContent = function () {
            const overlayClass = "card-overlay", overlayAnimationClass = "card-overlay-fadeout";
            const parentContainer = document.querySelector("body"),
                overlayElement = document.createElement("div"),
                overlayElementIcon = `
                    <div class="spinner-grow text-primary me-1" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-secondary me-1" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-success me-1" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-danger me-1" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-warning me-1" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-info me-1" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-pink me-1" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="spinner-grow text-dark" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>`;
            overlayElement.classList.add(overlayClass);
            parentContainer.appendChild(overlayElement);
            overlayElement.innerHTML = overlayElementIcon;
        };

        const RemoveLoading = function () {
            const overlayElement = document.querySelector(".card-overlay");
            if (overlayElement) {
                overlayElement.remove();
            }
        };

        function TabelDataGrouping() {
            if (!$().DataTable) {
                console.log('Warning - datatables.min.js is not loaded.');
                return;
            }

            let selectorName = "#serverside_grouping";
            let table = document.querySelector(selectorName);
            let link = document.querySelector("#path");
            let tambah = "";
            let data = {};
            let column = 0;
            let groupColumn = 4;
            let right = "";
            if (table && link) {
                reloadDatatable(selectorName);
                let id_menu = document.querySelector("#id_menu");
                column = table.rows[0].cells.length;
                let dfrom_encrypt = $("#dfrom_encrypt").val();
                let dto_encrypt = $("#dto_encrypt").val();
                let i_area = $("#i_area").val();
                let i_rv_type = $("#i_rv_type").val();
                let i_pv_type = $("#i_pv_type").val();
                let i_coa = $("#i_coa").val();
                
                if (id_menu.value.trim().length > 0 && dfrom_encrypt && dto_encrypt) {
                    tambah = [{
                        text: '<i class="ph-plus me-2"></i> Data',
                        className: "ms-1",
                        action: function (e, dt, node, config) {
                            if (!e.currentTarget.classList.contains('validasi')) {
                                window.location.href =
                                    base_url +
                                    link.value +
                                    "/add/" +
                                    dfrom_encrypt +
                                    "/" +
                                    dto_encrypt +
                                    "/" +
                                    i_area;
                            }
                        },
                    },
                    {
                        text: '<i class="ph-microsoft-excel-logo"></i> Download',
                        className: "ms-1 export",
                        action: function (e, dt, node, config) {
                            $.ajax({
                                beforeSend: function () {
                                    AddLoadingContent();
                                },
                                complete: function () {
                                    RemoveLoading();
                                },
                                type: "post",
                                data: {
                                    dfrom: $("#dfrom").val(),
                                    dto: $("#dto").val(),
                                    year: $("#year").val(),
                                    ifilter: $("#ifilter").val(),
                                    ifilter2: $("#ifilter2").val(),
                                    ifilter3: $("#ifilter3").val(),
                                    ifilter4: $("#ifilter4").val(),
                                    ifilter5: $("#ifilter5").val(),
                                },
                                cache: false,
                                url: base_url + link.value + "/export",
                                dataType: "json",
                                success: function (data) {
                                    RemoveLoading();
                                    var $a = $("<a>");
                                    $a.attr("href", data.file);
                                    $("body").append($a);
                                    $a.attr("download", data.nama_file);
                                    $a[0].click();
                                    $a.remove();
                                },
                            });
                        },
                    }];
                } else if (id_menu.value.trim().length > 0) {
                    tambah = [{
                        text: '<i class="ph-plus me-2"></i> Data',
                        className: "ms-1",
                        action: function (e, dt, node, config) {
                            window.location.href = base_url + link.value + "/add/";
                        },
                    },
                    {
                        text: '<i class="ph-microsoft-excel-logo"></i> Download',
                        className: "ms-1 export",
                        action: function (e, dt, node, config) {
                            $.ajax({
                                beforeSend: function () {
                                    AddLoadingContent();
                                },
                                complete: function () {
                                    RemoveLoading();
                                },
                                type: "post",
                                data: {
                                    dfrom: $("#dfrom").val(),
                                    dto: $("#dto").val(),
                                    year: $("#year").val(),
                                    ifilter: $("#ifilter").val(),
                                    ifilter2: $("#ifilter2").val(),
                                    ifilter3: $("#ifilter3").val(),
                                    ifilter4: $("#ifilter4").val(),
                                    ifilter5: $("#ifilter5").val(),
                                },
                                cache: false,
                                url: base_url + link.value + "/export",
                                dataType: "json",
                                success: function (data) {
                                    RemoveLoading();
                                    var $a = $("<a>");
                                    $a.attr("href", data.file);
                                    $("body").append($a);
                                    $a.attr("download", data.nama_file);
                                    $a[0].click();
                                    $a.remove();
                                },
                            });
                        },
                    }];
                }
                let dfrom = $("#dfrom").val();
                let dto = $("#dto").val();
                let iarea = $("#iarea").val();
                if (
                    typeof dfrom != "undefined" &&
                    typeof dto != "undefined" &&
                    typeof iarea == "undefined"
                ) {
                    data = {
                        dfrom: dfrom,
                        dto: dto,
                    };
                } else if (
                    typeof dfrom != "undefined" &&
                    typeof dto != "undefined" &&
                    typeof iarea != "undefined"
                ) {
                    data = {
                        dfrom: dfrom,
                        dto: dto,
                        iarea: iarea,
                        i_rv_type: i_rv_type,
                        i_pv_type: i_pv_type,
                        i_coa: i_coa,
                    };
                }

                var headerRow = table.querySelector("thead tr");
                var headers = Array.from(headerRow.querySelectorAll("th"));
                var index = [];
                for (let i = 0; i < headers.length; i++) {
                    if (headers[i].classList[0] == "text-right") {
                        index.push(i);
                    }
                }
                if (index) {
                    right = {
                        targets: index,
                        className: "text-right",
                    };
                }
            }
            
            var t = $(selectorName).DataTable({
                serverSide: true,
                autoWidth: false,
                processing: true,
                ajax: {
                    beforeSend: function () {
                        AddLoadingContent();
                    },
                    complete: function () {
                        RemoveLoading();
                    },
                    url: base_url + link.value + "/Cform/data/",
                    type: "post",
                    data,
                    error: function (data, err) {
                        $(".serverside-error").html("");
                        $(`${selectorName} tbody`).empty();
                        $("#serverside_processing").css("display", "none");
                    },
                },
                jQueryUI: false,
                pageLength: 10,
                columnDefs: [
                    {
                        targets: [column - 1],
                        width: "5%",
                        orderable: false,
                        className: "text-center text-nowrap",
                    },
                    {
                        targets: [0],
                        width: "3%",
                        orderable: false,
                        className: "text-center",
                    },
                    { visible: false, targets: groupColumn },
                    right,
                    { orderable: false, targets: [0,1,2,3] }
                ],
                order:false,
                pagingType: "full_numbers",
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"],
                ],
                dom: "lBfrtip",
                buttons: [
                    {
                        text: "<i class='fa fa-download mr-1'></i> Download Data",
                        class: "ml-1",
                        action: function (e, dt, node, config) {
                            window.location.href = base_url + link.value + "/Cform/download"
                        },
                    },
                ],
                initComplete: function () {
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
                    zeroRecords: "Tidak ditemukan data yang sesuai",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya",
                    },
                },
                drawCallback: function (settings) {
                    var api = this.api();
                    var rows = api.rows({ page: 'current' }).nodes();
                    var last = null;

                    api.column(groupColumn, { page: 'current' })
                        .data()
                        .each(function (group, i) {
                            if (last !== group) {
                                $(rows)
                                    .eq(i)
                                    .before(
                                        '<tr class="btn-grad"><td colspan="4">' +
                                        group +
                                        '</td></tr>'
                                    );

                                last = group;
                            }
                        });
                },
                bStateSave: true,
                fnStateSave: function (oSettings, oData) {
                    localStorage.setItem("offersDataTables", JSON.stringify(oData));
                },
                fnStateLoad: function (oSettings) {
                    return JSON.parse(localStorage.getItem("offersDataTables"));
                },
            });
            t.on("draw.dt", function () {
                var info = t.page.info();
                t.column(0, {
                    search: "applied",
                    order: "applied",
                    page: "applied",
                })
                    .nodes()
                    .each(function (cell, i) {
                        cell.innerHTML = i + 1 + info.start;
                    });
            });
            $("div.dataTables_filter input", t.table().container()).focus();
        };

        TabelDataGrouping();

        

    }); /* end document ready */

    function changestatus_aktif(folder, id) {
        console.log('status ganti');
        $.ajax({
            type: "post",
            data: {
                'id': id,
            },
            url: folder + '/cform/statuschange_aktif',
            dataType: "json",
            success: function (data) {
                show(folder + '/cform', '#main');
            },
            error: function () {
                show(folder + '/cform', '#main');
            }
        });
    }

    $("#exportData").on("click", function() {
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/export'); ?>',
            success: function(result) {
                if (result?.status === 'success') {
                    var $a = $("<a>");
                    $a.attr("href", result?.data.file);
                    $("body").append($a);
                    $a.attr("download", result?.data.nama_file);
                    $a[0].click();
                    $a.remove();
                } else {
                    new swal('Maaf :(', 'Data tidak tersedia', 'error');
                }
            },
            error: function() {
                new swal('Gagal :(', 'Gagal Download Data', 'error');
            },
        });
    });
    
    /** UPLOAD */
    $('#importData').on('click', function(e){
        $("#modalUpload<?= $this->i_menu ?>").modal('show');
    });

    // KOSONGKAN KEMBALI FILE KETIKA MODAL DITUTUP.
    $('#modalUpload<?= $this->i_menu ?>').on('hide.bs.modal', function () {
        $('#uploadFile').val("");
    });

    $("#actUploadData").on("click", function () {

        let fileUpload = $("#uploadFile")[0].files[0];

        if (!fileUpload) {
            swal("Oops!", "Pilih file dulu", "warning");
            return;
        }

        let formData = new FormData();
        formData.append("uploadFile", fileUpload);

        $.ajax({
            url: '<?= base_url($folder."/cform/import"); ?>',
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,

            beforeSend: function () {
                showLoadingScreen('#main');
            },

            success: function (html) {
                $("#main").html(html);
                $("#modalUpload<?= $this->i_menu ?>").modal('hide');
            },

            error: function () {
                swal("Error", "Upload gagal", "error");
            },

            complete: function () {
                $('#main').unblock();
            }
        });

    });

</script>