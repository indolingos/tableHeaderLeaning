<style>
    /* #tabledata {
        table-layout: fixed;
    } */
    /* #tabledata tbody tr td:nth-child(8) {
        width: 24rem;
        max-width: 24rem;
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    } */

    #tabledata>thead th:nth-child(12),
    #tabledata>tbody td:nth-child(12) {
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
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/transfer/<?= $dfrom . "/" . $dto . "/"; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= "TRANSFER ORDER SPJ"; ?>
                    </a>&nbsp;
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-2">Date From</label>
                        <label class="col-md-2">Date To</label>
                        <label class="col-md-8"></label>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 1%;">No</th>
                            <th style="width: auto;">No. Dokumen</th>
                            <th style="width: auto;">Tgl. Dokumen</th>
                            <th style="width: auto;">Tgl. Terima</th>
                            <th style="width: auto;">Gudang Penerima</th>
                            <th style="width: 10%;">Customer</th>
                            <th style="width: auto;">No. Referensi SPJ</th>
                            <th style="width: auto;">Tgl Referensi SPJ</th>
                            <th style="width: auto;">No. Referensi Customer</th>
                            <th style="width: auto;">Keterangan</th>
                            <th style="width: auto;">Status Dokumen</th>
                            <th style="width: auto;">Data JSON</th>
                            <th style="width: 3%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalDetaiOrderSPJ" tabindex="-1" aria-labelledby="modalDetaiOrderSPJLabel" aria-hidden="true" data-backdrop="false">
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
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        showCalendar2('.date', null, 0);
        $('.select2').select2();
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>', '1');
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

    $('.select2').select2({
        placeholder: "Semua Kategori Partner",
        allowClear: true,
        minimumResultsForSearch: 10
    });

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
    }

    function cetak(id, ddocument, idcustomer, jenis) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak_om/"+id+"/"+ddocument+"/"+idcustomer+"/"+jenis,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function refresh_ulang(id) {
        $.ajax({
            type: "POST",
            data: {
                'id': id,
            },
            url: "<?= site_url($folder); ?>/cform/refresh_ulang",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    refreshDataTable()
                } else {
                    console.log('Error', response.message);
                }
            }
        });
    }

    function refreshDataTable() {
        $('#tabledata').DataTable().destroy();
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>', '1');
    }

    function showModal(folder, id, data_penerimaan_order, status, select_gudang) {
        $(`#modalDetaiOrderSPJBody`).html('');
        $(`.modal-footer`).html('');
        let button = ``;
        let htmlHeader = `
            <div class="row">
                <div class="col-md-3">
                    <label>Bagian Pembuat</label>
                    <input type="text" class="form-control input-sm" name="ibagian" id="ibagian" value="${data_penerimaan_order[0]?.e_bagian_pembuat}" readonly>
                </div>
                <div class="col-md-3">
                    <label>No Dokumen</label>
                    <input type="text" class="form-control input-sm" name="idocument" id="idocument" value="${data_penerimaan_order[0]?.i_document}" readonly>
                </div>
                <div class="col-md-3">
                    <label>Tgl Dokumen</label>
                    <input type="text" class="form-control input-sm" name="ddocument" id="ddocument" value="${data_penerimaan_order[0]?.d_document}" readonly>
                </div>
                <div class="col-md-3">
                    <label>Bagian Penerima</label>
                    <!-- <input type="text" class="form-control input-sm" name="ibagianpenerima" id="ibagianpenerima" value="${data_penerimaan_order[0]?.e_bagian_penerima}" readonly> -->
                    <select name="ibagianpenerima" id="ibagianpenerima" class="form-control select2" required>
                        <option value="">-- Pilih Bagian Penerima --</option>
                        ${select_gudang.map((d) => `<option value="${d.id}" ${d.id == data_penerimaan_order[0]?.id_bagian_penerima ? 'selected' : ''}>${d.text}</option>`).join('')}
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <label>No Dokumen OM</label>
                    <input type="text" class="form-control input-sm" name="ireferensiom" id="ireferensiom" value="${data_penerimaan_order[0]?.i_referensi_om}" readonly>
                </div>
                <div class="col-md-3">
                    <label>No Dokumen SJ</label>
                    <input type="text" class="form-control input-sm" name="ireferensisj" id="ireferensisj" value="${data_penerimaan_order[0]?.i_referensi_sj}" readonly>
                </div>
                <div class="col-md-3">
                    <label>Tgl Dokumen OM/SJ</label>
                    <input type="text" class="form-control input-sm" name="dreferensiom" id="dreferensiom" value="${data_penerimaan_order[0]?.d_referensi_om}" readonly>
                </div>
                <div class="col-md-3">
                    <label>Tipe Makloon</label>
                    <input type="text" class="form-control input-sm" name="etypemakloonname" id="etypemakloonname" value="${data_penerimaan_order[0]?.e_type_makloon_name}" readonly>
                </div>
            </div>  
            <div class="row">
                <div class="col-md-12">
                    <label>Keterangan</label>
                    <textarea name="eremark" class="form-control input-sm" id="eremark" readonly>${data_penerimaan_order[0]?.e_remark}</textarea>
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
                                    <th>Quantity Terima</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${
                                    data_penerimaan_order[0]?.data_detail.map((d, i) => {
                                        return `
                                            <tr>
                                                <td>${i+1}</td>
                                                <td>${d.i_product_jasa}</td>
                                                <td>${d.e_product_jasa_name}</td>
                                                <td>${d.e_color_name}</td>
                                                <td>${d.e_size_name}</td>
                                                <td>${d.e_satuan_name}</td>
                                                <td>${d.n_quantity}</td>
                                                <td>${d.n_quantity_terima}</td>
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

        if (status == 'edit') {
            if (data_penerimaan_order[0]?.i_status == '1' || data_penerimaan_order[0]?.i_status == '3' || data_penerimaan_order[0]?.i_status == '7') {
                button += `
                <button type="button" class="btn btn-inverse btn-sm" data-dismiss="modal"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Tutup</button>
                <button type="button" class="btn btn-success btn-sm" onclick="edit_penerimaanorderspj('${data_penerimaan_order[0]?.id}')"><i class="fa fa-save"></i>&nbsp;&nbsp;Edit</button>
                    <button type="button" id="send" onclick="statuschange('<?= $folder ?>','${data_penerimaan_order[0]?.id}','2','<?= $dfrom . "','" . $dto ?>');" class="btn btn-primary btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>`;
                if (data_penerimaan_order[0]?.is_expired == 'f') {
                    button += `
                    <button type="button" id="hapus" onclick="statuschange('<?= $folder ?>','${data_penerimaan_order[0]?.id}','4','<?= $dfrom . "','" . $dto ?>');" class="btn btn-danger btn-sm"><i class="fa fa-times mr-2"></i>Reject</button>`;
                }
            } else if (data_penerimaan_order[0]?.i_status == '2') {
                button += `
                <button type="button" class="btn btn-inverse btn-sm" data-dismiss="modal"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Tutup</button>
                <button type="button" id="cancel" onclick="statuschange('<?= $folder ?>','${data_penerimaan_order[0]?.id}','1','<?= $dfrom . "','" . $dto ?>');" class="btn btn-primary btn-sm"><i class="fa fa-refresh mr-2"></i>Cancel</button>`;
            }
        } else if (status == 'approve') {
            button += `
            <button type="button" class="btn btn-inverse btn-sm" data-dismiss="modal"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Tutup</button>
            <button type="button" class="btn btn-warning btn-sm" onclick="statuschange('<?= $folder ?>','${data_penerimaan_order[0]?.id}','1','<?= $dfrom . "','" . $dto ?>');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
            <button type="button" class="btn btn-success btn-sm" onclick="statuschange('<?= $folder ?>','${data_penerimaan_order[0]?.id}','6','<?= $dfrom . "','" . $dto ?>')"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>`;
            if (data_penerimaan_order[0]?.is_expired == 'f') {
                button += `
                <button type="button" class="btn btn-danger btn-sm" onclick="statuschange('<?= $folder ?>','${data_penerimaan_order[0]?.id}','4','<?= $dfrom . "','" . $dto ?>');"> <i class="fa fa-times mr-2"></i>Reject</button>`;
            }
        } else {
            button += `<button type="button" class="btn btn-inverse btn-sm" data-dismiss="modal"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Tutup</button>`;
        }

        $(`#modalDetaiOrderSPJBody`).html(htmlHeader);

        $(`#modalDetaiOrderSPJ #ibagianpenerima`).select2({
            width: '100%',
            dropdownParent: $(`#modalDetaiOrderSPJ`)
        });

        $(`.modal-footer`).append(button)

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
                    targets: [0],
                    className: "text-center"
                },
                {
                    orderable: false,
                    targets: [6, 7],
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

    function edit_penerimaanorderspj(id) {
        swal({
            title: "Konfirmasi Update Penerimaan Order SPJ",
            text: "Update Dokumen Penerimaan Order SPJ?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak",
            closeOnConfirm: false,
            closeOnCancel: true
        }, function(isConfirm) {
            if (isConfirm) {
                let id_bagian_penerima = document.getElementById("ibagianpenerima").value;
                let i_document = document.getElementById("idocument").value;
                $.ajax({
                    type: "post",
                    data: {
                        id_bagian_penerima: id_bagian_penerima,
                        id: id,
                        i_document: i_document
                    },
                    url: '<?= $folder ?>/cform/update',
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
                                text: `${data.kode} berhasil diupdate`,
                                showConfirmButton: true,
                                type: "success",
                            }, function() {
                                show('<?= $folder ?>/cform/index/<?= $dfrom ?>/<?= $dto ?>', '#main');
                            });
                        } else {
                            swal({
                                    title: "Maaf!",
                                    text: `${data.kode} gagal diupdate.`,
                                    showConfirmButton: true,
                                    type: "warning",
                                }
                                /* , function() {
                                                                show('<?= $folder ?>/cform/index/transfer/<?= $dfrom ?>/<?= $dto ?>', '#main');
                                                            } */
                            );
                        }
                    }
                });
            }
        });
    }
</script>