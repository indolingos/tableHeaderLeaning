<style>
    .modal-xl {
        max-width:
            /* 1140px */
            1440px;
        /* atau sesuai kebutuhan */
    }

    .modal-open .modal {
        padding-top: 0px !important;
    }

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
        content: 'Over Budget';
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
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i>
                <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-list"></i> &nbsp;<?= $title_list; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/daftarfcoptransferperwarna'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-md-5">Date From</label><label class="col-md-5">Date To</label>
                        <div class="col-sm-5">
                            <input class="form-control date input-sm" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-5">
                            <input class="form-control date input-sm" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control date input-sm" readonly="" type="hidden" name="fwarna" id="fwarna" value="<?= $fwarna; ?>">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan_transfer'), 'update' => '#main', 'type' => 'post', 'id' => 'formclose', 'class' => 'form-horizontal')); ?>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="2%;">No</th>
                            <th>Periode</th>
                            <th>Customer</th>
                            <th>Over Budget</th>
                            <th>Kategori Penjualan</th>
                            <th>Keterangan</th>
                            <th>Qty Kirim</th>
                            <th>Qty Sisa</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-group row">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom ?>/<?= $dto ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        <button type="submit" id="submit-simpan" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Proses</button>
                        <label class="custom-control custom-checkbox">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalDetailFCOP" tabindex="-1" aria-labelledby="modalDetailFCOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="formDetailFCOP">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailFCOPLabel">Detail FCOP dari Supplier <span class="detailFCOPTitle"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalDetailFCOPBody">
                    <!-- Konten akan diisi via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    // check boxes cart
    var CART = [];

    function _datatablemod(table, link, callback) {
        var t = $(table).DataTable({
            serverSide: true,
            autoWidth: false,
            processing: true,
            ajax: link,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"],
            ],
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: [0],
                className: "text-center",
            }, ],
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
            "drawCallback": function() {
                // Restore checkbox states on redraw
                $('input[type="checkbox"]').each(function() {
                    let id = $(this).attr('id');
                    if (CART.includes(id)) {
                        $(this).prop('checked', true);
                    } else {
                        $(this).prop('checked', false);
                    }
                });
            }
        });
        t.on("draw.dt", function() {
            var info = t.page.info();
            t.column(0, {
                    search: "applied",
                    order: "applied",
                    page: "applied",
                })
                .nodes()
                .each(function(cell, i) {
                    cell.innerHTML = i + 1 + info.start;
                });
        });
        $("div.dataTables_filter input", t.table().container()).focus();
    }
    $(document).ready(function() {
        showCalendar('.date');
        _datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/datafcoptransfer/<?= $dfrom . '/' . $dto . '/' . $fwarna; ?>');

        $('#tabledata').on('change', 'input[type="checkbox"]', function() {
            let id = $(this).attr('id');
            if ($(this).is(':checked') && !CART.includes(id)) {
                CART.push(id);
            } else {
                CART.splice(CART.indexOf(id), 1);
            }
            // console.log(CART);
        });

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $("#checkAll").click(function() {
            let allCheckBox = $('input:checkbox').not(this);
            let isChecked = $(this).is(':checked');

            allCheckBox.each(function(index, elem) {
                let id = $(elem).attr('id');
                if (isChecked) {
                    if (!CART.includes(id)) {
                        CART.push(id);
                    }
                    $(elem).prop('checked', true);
                } else {
                    CART.splice(CART.indexOf(id), 1);
                    $(elem).prop('checked', false);
                }
            });

            // console.log(CART);
        });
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

    $("#submit-simpan").click(function(event) {
        event.preventDefault();
        event.stopPropagation();
        if ($("#formclose input:checkbox:checked").length > 0) {
            swal({
                title: "Konfirmasi Transfer FC OP",
                text: "Simpan Dokumen Transfer FC OP?",
                html: true,
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Ya",
                cancelButtonText: "Tidak",
                closeOnConfirm: false,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    let form = document.getElementById("formclose");
                    let formData = new FormData(form);
                    $.ajax({
                        type: "post",
                        data: formData,
                        url: '<?= $folder ?>/cform/simpan_transfer',
                        // dataType: "json",
                        processData: false, // penting! biar FormData tidak diubah jadi string query
                        contentType: false, // penting! biar browser set Content-Type otomatis
                        success: function(res) {
                            const data = JSON.parse(res);
                            if (data.sukses == 'ada') {
                                swal({
                                    title: "Maaf!",
                                    text: `${data.kode} sudah pernah diterima.`,
                                    showConfirmButton: true,
                                    html: true,
                                    type: "warning",
                                }, function() {
                                    show('<?= $folder ?>/cform/daftarfcoptransferperwarna/<?= $dfrom ?>/<?= $dto ?>/<?= $fwarna ?>', '#main');
                                });
                            } else if (data.sukses) {
                                swal({
                                    title: "Berhasil!",
                                    text: `${data.kode} berhasil disimpan`,
                                    showConfirmButton: true,
                                    html: true,
                                    type: "success",
                                }, function() {
                                    show('<?= $folder ?>/cform/index/<?= $dfrom ?>/<?= $dto ?>', '#main');
                                });
                            } else {
                                swal({
                                    title: "Maaf!",
                                    text: `${data.kode} gagal disimpan.`,
                                    showConfirmButton: true,
                                    html: true,
                                    type: "warning",
                                }, function() {
                                    show('<?= $folder ?>/cform/daftarfcoptransferperwarna/<?= $dfrom ?>/<?= $dto ?>/<?= $fwarna ?>', '#main');
                                });
                            }
                        }
                    });
                }
            });
        } else {
            swal('Maaf :(', 'Pilih data minimal satu!', 'error');
            return false;
        }
    });

    function showModal(folder, id, idcustomer, fwarna, type_fc) {
        $(`#modalDetailFCOPBody`).html('');
        $.ajax({
            type: "POST",
            data: {
                id: id,
                idcustomer: idcustomer,
                fwarna: fwarna,
                type_fc: type_fc
            },
            url: '<?= base_url($folder . '/cform/get_data_fcop/'); ?>',
            dataType: "json",
            success: function(data) {
                console.log(data);
                let htmlHeader = `
                    <div class="row">
                        <div class="col-md-3">
                            <label>Bagian Pembuat</label>
                            <input type="text" class="form-control input-sm" name="ibagian" id="ibagian" value="${data.header?.e_bagian_name}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label>Periode FC OP</label>
                            <input type="text" class="form-control input-sm" name="periode" id="periode" value="${data.header?.periode}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label>Customer</label>
                            <input type="text" class="form-control input-sm" name="ecustomername" id="ecustomername" value="${data.header?.customer}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label>Supplier</label>
                            <input type="text" class="form-control input-sm" name="esuppliername" id="esuppliername" value="${data.header?.e_supplier_name}" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <label>Over Budget</label>
                            <div class="toggle-button-cover">
                                <div class="button-cover">
                                <div class="button b2" id="button-10">
                                    <input type="checkbox" class="checkbox" name="over_budget" id="over_budget" disabled ${(data.header?.f_over_budget=='t') ? 'checked' : ''}>
                                    <div class="knobs">
                                    <span>Budget</span>
                                    </div>
                                    <div class="layer"></div>
                                </div>
                                </div>
                            </div>
                            <input type="hidden" name="f_over_budget" id="f_over_budget" value="${data.header?.f_over_budget}">
                        </div>
                        <div class="col-md-9">
                            <label>Keterangan</label>
                            <textarea name="eremark" class="form-control input-sm" id="eremark" readonly>${data.header?.e_remark || ''}</textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Kategori Penjualan</th>
                                            <th>Harga</th>
                                            <th>Harga Jual</th>
                                            <th>Quantity FC</th>
                                            <th>Keterangan</th>
                                            <th>Status Harga</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${
                                            data.detail?.map((d, i) => {
                                                return `
                                                    <tr>
                                                        <td>${i+1}</td>
                                                        <td>${d.i_product_base}</td>
                                                        <td>${d.e_product_basename} ${d.e_color_name} ${d.e_size_remark}</td>
                                                        <td>${d.e_class_name}</td>
                                                        <td>${formatcemuaround(d.v_harga)}</td>
                                                        <td>${formatcemuaround(d.v_harga_jual)}</td>
                                                        <td>${d.n_quantity}</td>
                                                        <td>${d.e_remark}</td>
                                                        <td>${d.v_harga != d.v_harga_jual ? '<span class="label label-danger label-rouded">Harga Tidak Sesuai</span>' : '<span class="label label-success label-rouded">Harga Sesuai</span>'}</td>
                                                    </tr>
                                                `;
                                            }).join(' ')
                                        }
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                `;

                $(`#modalDetailFCOPBody`).html(htmlHeader);

                $(`#modalDetailFCOP`).modal('show');

                initDatatable();
            },
            error: function() {
                swal("Maaf", "Data Gagal Diakses :(", "error");
            }
        });
    }

    function initDatatable() {
        $("#tabledatay").DataTable({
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
        $("#tabledatay").DataTable().on("draw.dt", function() {
            resetNumberTable("#tabledatay");
        });
        resetNumberTable("#tabledatay");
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