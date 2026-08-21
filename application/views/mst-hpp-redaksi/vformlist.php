<style>
    .select2-container--open {
        z-index: 9999 !important;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i>
                <?= $title; ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-md-5">Date From</label><label class="col-md-5">Date To</label>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                        <tr>
                            <th>No</th>
                            <th align="center">Nomor HPP</th>
                            <th align="center">Tanggal HPP</th>
                            <th>Barang</th>
                            <th>Warna/Motif</th>
                            <th>Size</th>
                            <th>Marker</th>
                            <th>Nilai</th>
                            <th align="center">Status</th>
                            <th align="center">Status Harga</th>
                            <th align="center">Tanggal Generate</th>
                            <th>Action</th>
                        </tr>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>


        <!-- Modal download -->
        <div class="modal" id="modalDownload" role="dialog">
            <div class="modal-dialog modal-md">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title" style="text-align:center;"><b>Download Detail HPP Produk</b></h4>
                    </div>
                    <form>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="mt-2">Pilih Kode Produk</label>
                                <?php /*
                        <select name="id_product_wip" id="id_product_wip" class="form-control input-sm select2" multiple>
                        </select>
                        */ ?>
                                <select name="id_product_hpp" id="id_product_hpp" class="form-control input-sm select2" multiple>
                                </select>
                            </div>
                            <?php /*
                    <div class="form-group">
                        <label class="mt-2">Pilih Marker</label>
                        <select name="id_marker" id="id_marker" class="form-control input-sm select2" multiple>
                        </select>
                    </div>
                    */ ?>
                            <div class="form-group">
                                <label class="mt-2">Pilih Status</label>
                                <div class="row justify-content-around" style="margin-left: unset; margin-right: unset;">
                                    <div class="" style="display: flex;align-items: center;padding-left: unset;">
                                        <label class="mr-2 text-muted" for="status_all">ALL</label>
                                        <input type="radio" id="status_all" name="status" value="all" class="mb-2">
                                    </div>
                                    <div class="" style="display: flex; align-items: center;">
                                        <label class="mr-2 text-muted" for="status_new">New</label>
                                        <input type="radio" id="status_new" name="status" value="new" class="mb-2" checked>
                                    </div>
                                    <div class="" style="display: flex; align-items: center;">
                                        <label class="mr-2 text-muted" for="status_old">Old</label>
                                        <input type="radio" id="status_old" name="status" value="old" class="mb-2">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Cancel</button>
                            <button type="button" id="btn-submit" class="btn btn-success btn-sm close-modal" data-dismiss="modal">Export</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End Modal -->

        <script type="text/javascript">
            /** overriding function on custom.min.js */
            function createTable(table, link, folder, buttons) {
                var t = $(table).DataTable({
                    serverSide: true,
                    autoWidth: false,
                    processing: true,
                    ajax: link,
                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    columnDefs: [{
                        searchable: false,
                        orderable: false,
                        targets: [0],
                        className: "text-center"
                    }],
                    dom: "lBfrtip",
                    buttons: buttons,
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
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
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
                    var info = t.page.info();
                    t.column(0, {
                            search: "applied",
                            order: "applied",
                            page: "applied"
                        })
                        .nodes()
                        .each(function(cell, i) {
                            cell.innerHTML = i + 1 + info.start;
                        });
                });
                $("div.dataTables_filter input", t.table().container()).focus();
                /*t.on( 'order.dt search.dt', function () {
                		t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                			cell.innerHTML = i+1;
                		} );
                	}).draw();*/
            }

            $(document).ready(function() {
                showCalendar2('.date', null);

                // init select2
                function initSelect2Product() {
                    // const $el = $("#id_product_wip");
                    const $el = $("#id_product_hpp");
                    if ($el.hasClass("select2-hidden-accessible")) return;
                    $el.select2({
                        placeholder: 'Pilih Produk',
                        dropdownParent: $('#modalDownload'),
                        width: '100%',
                        allowClear: true,
                        ajax: {
                            url: '<?= base_url($folder . '/cform/get_list_product_wip'); ?>',
                            dataType: 'json',
                            delay: 250,
                            data: function(params) {
                                return {
                                    q: params.term
                                };
                            },
                            processResults: function(data) {
                                return {
                                    results: data,
                                };
                            },
                            cache: false
                        }
                    });
                }

                // function initSelect2Marker() {            
                //     const $el = $("#id_marker");
                //     if ($el.hasClass("select2-hidden-accessible")) return;
                //     $el.select2({
                //         placeholder: 'Pilih Marker',
                //         dropdownParent: $('#modalDownload'),
                //         width: '100%',
                //         allowClear: true,
                //         ajax: {
                //             url: '<?= base_url($folder . '/cform/get_list_product_marker'); ?>',
                //             dataType: 'json',
                //             delay: 250,
                //             data: function(params) {
                //                 return {
                //                     q: params.term,
                //                     id_product_wip: $('#id_product_wip').val()
                //                 };
                //             },
                //             processResults: function (data) {
                //                 return {
                //                     results: data,
                //                 };
                //             },
                //             cache: false
                //         }
                //     });

                //     // const idProductRef = $('#id_product_wip').val();
                //     $el.on('select2:open', function() {
                //         if ($('#id_product_wip').val() == '' || $('#id_product_wip').val() == null) {
                //             alert('Pilih Produk Terlebih Dulu!!!')
                //             $el.trigger('select2:close');
                //             return false;
                //         }
                //     })
                // }

                $('#modalDownload').on('shown.bs.modal', function() {
                    initSelect2Product();
                    // initSelect2Marker();
                })

                $('#modalDownload').on('hidden.bs.modal', function() {
                    // const $elProduct = $('#id_product_wip');
                    const $elProduct = $('#id_product_hpp');
                    if ($elProduct.hasClass("select2-hidden-accessible")) {
                        $elProduct.select2('destroy');
                    }

                    // const $elMarker = $('#id_marker');
                    // if ($elMarker.hasClass("select2-hidden-accessible")) {
                    //     $elMarker.select2('destroy');
                    // }
                });

                var folder = '<?= $folder; ?>';
                const linkdownload = base_url + '<?= $folder; ?>/Cform/';
                // datatablemodd('#tabledata', base_url + '<?= $folder; ?>/Cform/data',folder,download);

                const buttons = [{
                        text: "<i class='fa fa-download mr-1'></i> Download",
                        class: "ml-1",
                        action: function(e, dt, node, config) {
                            window.location.href = linkdownload + "export_excel_rekap";
                        }
                    },
                    {
                        text: "<i class='fa fa-download mr-1'></i> Download Detail",
                        class: "ml-1",
                        action: function(e, dt, node, config) {
                            $('#modalDownload').modal('show');
                        }
                    },
                ];

                createTable('#tabledata', base_url + '<?= $folder; ?>/Cform/data', folder, buttons);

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


            $(document).on('select2:open', () => {
                document.querySelector('.select2-search__field').focus();
            });

            function buildQuery(params) {
                const query = [];

                Object.keys(params).forEach(key => {
                    const value = params[key];

                    if (Array.isArray(value)) {
                        value.forEach(v => {
                            query.push(`${key}[]=${encodeURIComponent(v)}`);
                        });
                    } else {
                        query.push(`${key}=${encodeURIComponent(value)}`);
                    }
                });

                return query.join('&');
            }

            $('#btn-submit').on('click', function() {
                /* validasi select optoin */
                let isValid = true;
                // if ($('#id_product_wip').val() == '' || $('#id_product_wip').val() == null) {
                //     isValid = false;
                // }

                // if ($('#id_marker').val() == '' || $('#id_marker').val() == null) {
                //     isValid = false;
                // }

                if (!isValid) {
                    alert('Input Salah, Periksa kembali isian anda !!!');
                    return false;
                }

                const params = {
                    // "id_product_wip": $('#id_product_wip').val(),
                    // "id_marker": $('#id_marker').val(),
                    "id_product_hpp": $('#id_product_hpp').val(),
                    "status": $('input[type="radio"]:checked').val()
                };

                let folder = '<?= $folder; ?>';
                const linkdownload = base_url + '<?= $folder; ?>/Cform/export_excel_rekap_detail?' + buildQuery(params);

                return window.location.href = linkdownload;
            })
        </script>