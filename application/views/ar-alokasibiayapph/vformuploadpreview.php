<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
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
        background-color: #F44336;
    }

    #button-10 .knobs:after {
        content: 'Penjualan';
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
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }

    .modal-lg {
        max-width:
            /* 1140px */
            1440px;
        /* atau sesuai kebutuhan */
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye mr-2"></i> <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                    <i class="fa fa-list mr-2"></i> <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body table-responsive">

                <div class="alert alert-warning">
                    Ditemukan <b><?= count($preview); ?></b> dokumen dari file yang diupload.
                    <b class="text-success"><?= $total_ok; ?> siap disimpan</b>,
                    <b class="text-danger"><?= $total_error; ?> memiliki error</b> (baris berwarna merah tidak akan disimpan).
                </div>

                <table id="tabledatapreview" class="display nowrap table table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Bukti Potong</th>
                            <th>Tgl. Bukti Potong</th>
                            <th>Supplier / Customer</th>
                            <th>Jenis</th>
                            <th>Jumlah Bukti Potong</th>
                            <th>Jumlah Bayar</th>
                            <th>Sisa</th>
                            <th>Jml Item</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                <div class="form-group row" style="margin-top:15px;">
                    <div class="col-sm-4">
                        <button type="button" id="btnSimpanBatch" class="btn btn-success btn-block btn-sm" <?= ($total_ok == 0) ? 'disabled' : ''; ?>>
                            <i class="fa fa-save mr-2"></i>Simpan <?= $total_ok; ?> Dokumen
                        </button>
                    </div>
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main')">
                            <i class="fa fa-arrow-circle-left mr-2"></i>Batal / Kembali
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!--  ============  MODAL DETAIL ITEM NOTA  ============  -->
<div class="modal fade" id="modalDetailItem" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Detail Item Nota - <span id="detailNomorBukti"></span></h4>
            </div>
            <div class="modal-body">
                <div class="data-header col-md-12">
                </div>
                <div class="table-responsive">
                    <table id="tabledetailitem" class="display nowrap table table-bordered" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Nota</th>
                                <th>No. Faktur</th>
                                <th>Tgl. Faktur</th>
                                <th>Nilai Nota</th>
                                <th>Biaya PPh</th>
                                <th>Sisa Nota</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!--  ============  END MODAL DETAIL ITEM  ============  -->

<script type="text/javascript">
    var previewData = <?= json_encode($preview); ?>;
    var batchId = '<?= $batch_id; ?>';
    var folderPreview = '<?= $folder; ?>';
    var dfromPreview = '<?= $dfrom; ?>';
    var dtoPreview = '<?= $dto; ?>';
    var istatusPreview = '<?= $istatus; ?>';

    $(document).ready(function() {
        var tbl = $('#tabledatapreview').DataTable({
            data: previewData,
            paging: true,
            searching: true,
            info: true,
            columns: [{
                    data: 'no'
                },
                {
                    data: 'nomor_bukti'
                },
                {
                    data: 'tanggal_bukti',
                    render: function(d) {
                        return d ? formatTanggalIndo(d) : '-';
                    }
                },
                {
                    data: 'nama'
                },
                {
                    data: 'jenis'
                },
                {
                    data: 'v_bukti_potong',
                    className: 'text-right',
                    render: function(d) {
                        return formatAngka(d);
                    }
                },
                {
                    data: 'v_bayar',
                    className: 'text-right',
                    render: function(d) {
                        return formatAngka(d);
                    }
                },
                {
                    data: 'v_sisa',
                    className: 'text-right',
                    render: function(d) {
                        return formatAngka(d);
                    }
                },
                {
                    data: 'jml_item',
                    className: 'text-center'
                },
                {
                    data: 'has_error',
                    className: 'text-center',
                    render: function(d, type, row) {
                        if (d) {
                            var pesan = row.errors.join('<br>');
                            return '<span class="label label-danger" data-toggle="tooltip" title="' + row.errors.join(' | ') + '">Error</span>';
                        }
                        return '<span class="label label-success">Siap Simpan</span>';
                    }
                },
                {
                    data: null,
                    orderable: false,
                    className: 'text-center',
                    render: function(d, type, row) {
                        return '<a href="#" class="btnDetailItem" data-index="' + (row.no - 1) + '" title="Detail Item"><i class="ti-eye text-success fa-lg"></i></a>';
                    }
                }
            ],
            createdRow: function(row, data) {
                if (data.has_error) {
                    $(row).addClass('danger');
                }
            }
        });

        $('#tabledatapreview').on('click', '.btnDetailItem', function(e) {
            e.preventDefault();
            var idx = $(this).data('index');
            bukaDetailItem(previewData[idx]);
        });

        $('#btnSimpanBatch').click(function() {
            swal({
                title: "Simpan Semua Dokumen Ini?",
                text: "Data yang error tidak akan ikut disimpan. Anda tidak dapat membatalkan aksi ini nanti.",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Simpan!",
                closeOnConfirm: false,
                showLoaderOnConfirm: true
            }, function() {
                $.ajax({
                    type: 'POST',
                    url: '<?= base_url($folder . '/cform/simpanbatch'); ?>',
                    data: {
                        batch_id: batchId
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.sukses) {
                            swal("Sukses!", data.pesan, "success");
                            show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>', '#main');
                        } else {
                            swal("Maaf :(", data.pesan, "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Disimpan :(", "error");
                    }
                });
            });
        });
    });

    function bukaDetailItem(headerData) {
        $('#detailNomorBukti').text(headerData.nomor_bukti);
        var tbody = $('#tabledetailitem tbody');
        tbody.empty();

        if ($.fn.DataTable.isDataTable('#tabledetailitem')) {
            let initDatatable = $('#tabledetailitem').DataTable();
            initDatatable.clear().draw()
            initDatatable.destroy();
        }

        $('.data-header').html(`
            <div class="form-group row">
                <label class="col-md-3">Tanggal Bukti Potong</label>
                <label class="col-md-3">Jenis</label>
                <label class="col-md-3 label-supplier-customer">Supplier</label>
                <label class="col-md-3">Nomor Bukti</label>
                <div class="col-sm-3">
                    <input type="text" id="d_bukti_potong" name="d_bukti_potong" class="form-control input-sm date" required="" readonly value="${headerData.tanggal_bukti}">
                </div>
                <div class="col-sm-3">
                    <div class="toggle-button-cover">
                        <div class="button-cover">
                            <div class="button b2" id="button-10">
                                <input type="checkbox" class="checkbox" name="f_jenis_alokasi" id="f_jenis_alokasi" ${(headerData.jenis == 'Penjualan' ? 'checked' : '')} disabled>
                                <div class="knobs">
                                    <span>Pembelian</span>
                                </div>
                                <div class="layer"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <input type="text" id="supplier_name" name="supplier_name" class="form-control input-sm" required="" value="${headerData.nama}" readonly>
                </div>
                <div class="col-sm-3">
                    <input type="text" id="i_bukti" name="i_bukti" class="form-control input-sm" required="" value="${headerData.nomor_bukti}" readonly>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-4">Jumlah Bukti Potong</label>
                <label class="col-md-4">Jumlah Bayar
                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                        class="btn btn-default"
                        data-container="body"
                        data-toggle="popover"
                        data-placement="bottom"
                        title="Total Jumlah Biaya PPh">
                    </i>
                </label>
                <label class="col-md-4">Sisa Bukti Potong
                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                        class="btn btn-default"
                        data-container="body"
                        data-toggle="popover"
                        data-placement="bottom"
                        title="Jumlah Bukti Potong - Jumlah Bayar">
                    </i>
                </label>
                <div class="col-sm-4">
                    <input type="text" id="v_bukti_potong" name="v_bukti_potong" class="form-control input-sm" required="" value="${headerData.v_bukti_potong}" readonly>
                </div>
                <div class="col-sm-4">
                    <input type="text" id="v_bayar" name="v_bayar" class="form-control input-sm" required="" readonly value="${headerData.v_bayar}">
                </div>
                <div class="col-sm-4">
                    <input type="text" id="v_sisa" name="v_sisa" class="form-control input-sm" required="" readonly value="${headerData.v_sisa}">
                </div>
            </div>
        `);

        headerData.items.map(function(it, i) {
            var statusBadge = it.error ?
                '<span class="label label-danger">' + it.error + '</span>' :
                '<span class="label label-success">OK</span>';

            tbody.append(
                '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + (it.nomor_nota || '-') + '</td>' +
                '<td>' + (it.nomor_faktur || '-') + '</td>' +
                '<td>' + (it.tanggal_faktur ? formatTanggalIndo(it.tanggal_faktur) : '-') + '</td>' +
                '<td class="text-right">' + (it.v_nota_netto !== null ? formatAngka(it.v_nota_netto) : '-') + '</td>' +
                '<td class="text-right">' + formatAngka(it.v_biaya_pph) + '</td>' +
                '<td class="text-right">' + (it.v_nota_sisa !== null ? formatAngka(it.v_nota_sisa) : '-') + '</td>' +
                '<td>' + (it.keterangan || '-') + '</td>' +
                '<td>' + statusBadge + '</td>' +
                '</tr>'
            );
        });

        $('#tabledetailitem').DataTable({
            paging: true,
            searching: true,
            info: true,
            autoWidth: false
        });

        $('#modalDetailItem').modal('show');

        popover();
    }

    function formatAngka(n) {
        if (n === null || n === undefined) return '-';
        return Number(n).toLocaleString('id-ID');
    }

    function formatTanggalIndo(ymd) {
        // input format 'Y-m-d' -> tampilkan 'd-m-Y'
        var parts = ymd.split('-');
        if (parts.length !== 3) return ymd;
        return parts[2] + '-' + parts[1] + '-' + parts[0];
    }
</script>