<style>
    .btn-grad {
        background-image: linear-gradient(to right, #16A085 0%, #F4D03F 51%, #16A085 100%)
    }

    .btn-grad {
        text-align: center;
        transition: 0.5s;
        background-size: 200% auto;
        color: white;
    }

    .btn-grad:hover {
        background-position: right center;
        /* change the direction of the change here */
        color: #fff;
        text-decoration: none;
    }

    #tabledata>thead th:nth-child(10),
    #tabledata>tbody td:nth-child(10) {
        display: none;
    }

    .modal-xl {
        max-width:
            /* 1140px */
            1440px;
        /* atau sesuai kebutuhan */
    }

    .modal-open .modal {
        padding-top: 0px !important;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?> Transfer
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/"; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-list"></i> &nbsp;<?= $title_list; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/transfer'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-10">
                    <div class="form-group row">
                        <label class="col-md-2">Date OP From</label><label class="col-md-2">Date OP To</label><label class="col-md-8"></label>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" class="btn btn-sm btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#main', 'type' => 'post', 'id' => 'formclose', 'class' => 'form-horizontal')); ?>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;">No</th>
                            <th>No. SPJ</th>
                            <th>Tgl. SPJ</th>
                            <th>No. OM</th>
                            <th>Tgl. OM</th>
                            <th>No. SJ</th>
                            <th>Tgl. SJ</th>
                            <th>Pelanggan</th>
                            <!-- <th>Tgl Terima</th> -->
                            <!-- <th>Status</th> -->
                            <th>Tgl. Terima</th>
                            <th>Data JSON</th>
                            <th width="15%">Gudang</th>
                            <th class="text-center" width="5%">Pilih</th>
                            <th class="text-center" width="5%;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-group row">
                    <div class="col-sm-12 text-center">
                        <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Simpan</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
                </form>
                <div class="col-md-12">
                    <div class="form-group">
                        <span class="notekode"><b>N O T E : </b></span><br>
                        <span class="notekode">* Data Order SPJ (SPJ) Yang Ditampilkan, Hanya Yang Belum Di Transfer !</span><br>
                        <span class="notekode">* Transfer Order SPJ, Tidak Bisa Beda Halaman!</span><br>
                        <span class="notekode">* Untuk Yang Berbeda Halaman, Silahkan Rubah <b>"Tampilkan Jumlah Data"</b> Yang Dimunculkan!</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalDetaiOrderSPJ" tabindex="-1" aria-labelledby="modalDetaiOrderSPJLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="formDetailOrderSPJ">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetaiOrderSPJLabel">Detail Order SPJ <span class="detailOrderSPJTitle"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalDetaiOrderSPJBody">
                    <!-- Konten akan diisi via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    var CART = [];
    $(document).ready(function() {
        let configSelect2 = {
            width: '100%'
        };
        _datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/datatransfer/<?= $dfrom . '/' . $dto . '/'; ?>');
        setTimeout(function() {
            $('.select2').select2(configSelect2);
            showCalendar('.date', null, 0);
        }, 50)
        $("#tabledata").DataTable().on("draw.dt", function() {
            $('.select2').select2(configSelect2);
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

    $("#submit").click(function(event) {
        event.preventDefault();
        event.stopPropagation();
        if ($("#formclose input:checkbox:checked").length > 0) {
            swal({
                title: "Konfirmasi Penerimaan Order SPJ",
                text: "Simpan Dokumen Penerimaan Order SPJ?",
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
                        url: '<?= $folder ?>/cform/simpan',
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
                                    type: "warning",
                                }, function() {
                                    show('<?= $folder ?>/cform/index/transfer/<?= $dfrom ?>/<?= $dto ?>', '#main');
                                });
                            } else if (data.sukses) {
                                swal({
                                    title: "Berhasil!",
                                    text: `${data.kode} berhasil disimpan`,
                                    showConfirmButton: true,
                                    type: "success",
                                }, function() {
                                    show('<?= $folder ?>/cform/index/<?= $dfrom ?>/<?= $dto ?>', '#main');
                                });
                            } else {
                                swal({
                                    title: "Maaf!",
                                    text: `${data.kode} gagal disimpan.`,
                                    showConfirmButton: true,
                                    type: "warning",
                                }, function() {
                                    show('<?= $folder ?>/cform/index/transfer/<?= $dfrom ?>/<?= $dto ?>', '#main');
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

    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

    function showModal(folder, id, data_spj) {
        $(`#modalDetaiOrderSPJBody`).html('');
        let htmlHeader = `
            <div class="row">
                <div class="col-md-4">
                    <label>Bagian Pembuat</label>
                    <input type="text" class="form-control input-sm" name="ibagian" id="ibagian" value="${data_spj[0]?.i_bagian}" readonly>
                </div>
                <div class="col-md-4">
                    <label>No Dokumen</label>
                    <input type="text" class="form-control input-sm" name="idocument" id="idocument" value="${data_spj[0]?.i_document}" readonly>
                </div>
                <div class="col-md-4">
                    <label>Tgl Dokumen</label>
                    <input type="text" class="form-control input-sm" name="ddocument" id="ddocument" value="${data_spj[0]?.d_document}" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <label>No Dokumen OM</label>
                    <input type="text" class="form-control input-sm" name="ireferensiom" id="ireferensiom" value="${data_spj[0]?.i_referensi_om}" readonly>
                </div>
                <div class="col-md-3">
                    <label>No Dokumen SJ</label>
                    <input type="text" class="form-control input-sm" name="ireferensisj" id="ireferensisj" value="${data_spj[0]?.i_referensi_sj}" readonly>
                </div>
                <div class="col-md-3">
                    <label>Tgl Dokumen OM/SJ</label>
                    <input type="text" class="form-control input-sm" name="dreferensiom" id="dreferensiom" value="${data_spj[0]?.d_referensi_om}" readonly>
                </div>
                <div class="col-md-3">
                    <label>Tipe Makloon</label>
                    <input type="text" class="form-control input-sm" name="etypemakloonname" id="etypemakloonname" value="${data_spj[0]?.e_type_makloon_name}" readonly>
                </div>
            </div>  
            <div class="row">
                <div class="col-md-12">
                    <label>Keterangan</label>
                    <textarea name="eremark" class="form-control input-sm" id="eremark" readonly>${data_spj[0]?.e_remark}</textarea>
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
                                    <th>Kode Produk/Material</th>
                                    <th>Nama Produk/Material</th>
                                    <th>Warna</th>
                                    <th>Ukuran</th>
                                    <th>Satuan</th>
                                    <th>Quantity</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${
                                    data_spj[0]?.data_detail.map((d, i) => {
                                        return `
                                            <tr>
                                                <td>${i+1}</td>
                                                <td>${d.i_product_jasa}</td>
                                                <td>${d.e_product_jasa_name}</td>
                                                <td>${d.e_color_name}</td>
                                                <td>${d.e_size_name}</td>
                                                <td>${d.e_satuan_name}</td>
                                                <td>${d.n_quantity}</td>
                                                <td>${d.e_remark}</td>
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

        $(`#modalDetaiOrderSPJBody`).html(htmlHeader);

        $(`#modalDetaiOrderSPJ`).modal('show');

        initDatatable();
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
                    targets: 0,
                    className: "text-center"
                },
                {
                    targets: [6],
                    className: "text-right"
                },
            ],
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