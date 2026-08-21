<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom ?>/<?= $dto ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-list"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>

                <div class="row">
                    <div class="col-md-6">
                        <label for="i_document">Nomor Dokumen</label>
                        <input type="text" class="form-control form-control-sm" readonly value="<?= $data->i_document ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="d_document">Tanggal Dokumen</label>
                        <input type="text" class="form-control form-control-sm" readonly value="<?= date('d-m-Y', strtotime($data->d_document)) ?>">
                    </div>
                </div>

                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/proses_edit'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="table-responsive pb-4 mb-4 mt-4">
                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Voucher</th>
                                <th>Tanggal Voucher</th>
                                <th>Nama Area Provinsi</th>
                                <th>Keterangan</th>
                                <th>Sisa Voucher</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="form-group row">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom ?>/<?= $dto ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        <button type="button" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                        <button type="button" class="btn btn-danger btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times mr-2"></i>Reject</button>
                        <button type="button" class="btn btn-success btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // check boxes cart
    var CART = [];

    function getenabledcancel() {
        $('#send').attr("disabled", true);
        $('#cancel').attr("disabled", true);
        $('#submit-proses').attr("disabled", true);
    }

    function getenabledsend() {
        $('#send').attr("disabled", true);
        $('#cancel').attr("disabled", true);
        $('#submit-proses').attr("disabled", true);
        $('#addrow').attr("disabled", true);
    }

    function getdisabled() {
        $('#ireferensikb').attr("disabled", true);
    }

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
            /* "drawCallback": function() {
                // Restore checkbox states on redraw
                $('input[type="checkbox"]').each(function() {
                    let id = $(this).attr('id');
                    if (CART.includes(id)) {
                        $(this).prop('checked', true);
                    } else {
                        $(this).prop('checked', false);
                    }
                });
            } */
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
        showCalendar2('.date', 1830, 0, <?= date_closing($folder) ?>);
        _datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/list_referensi_data_view/<?= $data->id . '/' . $dfrom . '/' . $dto; ?>');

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

    var submitProsesUrl = null;
    $('#submit-proses').on('click', function() {
        /** validasi supplier harus sama */
        let ids = CART.join(',');
        if (ids == '') {
            swal('Peringatan', 'Anda belum memilih data yang akan diproses!', 'warning');
            return false;
        }

        $('#form-proses').submit();
        $("#send").attr("disabled", false);
        setTimeout(() => {
            $("#submit-proses").attr("disabled", true);
        }, 500);
    });
</script>