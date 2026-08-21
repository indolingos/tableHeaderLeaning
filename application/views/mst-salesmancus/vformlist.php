<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $year . '/' . $month ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="form-group">

                    <!-- Label di atas -->
                    <label>Periode</label>

                    <!-- Row isi -->
                    <div class="row align-items-center">

                        <!-- Tahun -->
                        <div class="col-md-2">
                            <select name="year" id="year" class="form-control select2 input-sm">
                                <?php
                                $year_start = date('Y') - 3;
                                $year_end   = date('Y');
                                for ($i = $year_start; $i <= $year_end; $i++) {
                                    $selected = ($i == $year) ? 'selected' : ''; ?>
                                    <option value="<?= $i ?>" <?= $selected ?>><?= $i ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Bulan -->
                        <div class="col-md-2">
                            <select name="month" id="month" class="form-control select2 input-sm">
                                <?php
                                $months = [
                                    '01' => 'Januari',
                                    '02' => 'Februari',
                                    '03' => 'Maret',
                                    '04' => 'April',
                                    '05' => 'Mei',
                                    '06' => 'Juni',
                                    '07' => 'Juli',
                                    '08' => 'Agustus',
                                    '09' => 'September',
                                    '10' => 'Oktober',
                                    '11' => 'November',
                                    '12' => 'Desember'
                                ];
                                foreach ($months as $key => $val) {
                                    $selected = ($month == $key) ? 'selected' : '';
                                    echo "<option value='$key' $selected>$val</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Tombol Cari -->
                        <div class="col-md-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm">
                                <i class="fa fa-search"></i> Cari
                            </button>
                        </div>

                        <!-- Spacer -->
                        <div class="col-md-2"></div>

                        <!-- Tombol kanan -->
                        <div class="col-md-4 text-right">
                            <button type="button" id="exportData" class="btn btn-success btn-sm">
                                <i class="fa fa-download"></i> Download Template (All Salesman)
                            </button>
                            <button type="button" id="importData" class="btn btn-primary btn-sm">
                                <i class="fa fa-upload"></i> Upload Template
                            </button>
                        </div>

                    </div>
                </div>
                </form>

                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 35px;">No</th>
                            <th>Kode Salesman</th>
                            <th>Nama Salesman</th>
                            <th>Jumlah Customer</th>
                            <th>Area Customer</th>
                            <th style="width: 100px;">Action</th>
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
<div class="modal" id="modalUpload<?= $i_menu ?>" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Upload Template Customer Salesman</b></h4>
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

<script>
    $("#exportData").on("click", function() {
        let year = $("#year").val();
        let month = $("#month").val();
        let monthText = $("#month option:selected").text();

        swal({
            title: "Anda yakin?",
            text: "Anda yakin ingin mendownload template berdasarkan periode <b>" +
                monthText + " " + year + "</b> ?",
            type: "warning",
            html: true, // <-- WAJIB untuk swal v1
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            confirmButtonText: "Ya, Download",
            cancelButtonText: "Batal",
            closeOnConfirm: false
        }, function(isConfirm) {

            if (isConfirm) {

                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '<?= base_url($folder . '/cform/export_all'); ?>',
                    data: {
                        year: year,
                        month: month
                    },
                    success: function(result) {
                        if (result?.status === 'success') {

                            swal.close(); // tutup dialog

                            var $a = $("<a>");
                            $a.attr("href", result?.data.file);
                            $("body").append($a);
                            $a.attr("download", result?.data.nama_file);
                            $a[0].click();
                            $a.remove();

                        } else {
                            swal("Maaf :(", result?.message ?? "Data tidak tersedia", "error");
                        }
                    },
                    error: function() {
                        swal("Gagal :(", "Gagal Download Data", "error");
                    },
                });

            }

        });

    });

    $('#importData').on('click', function(e) {
        $("#modalUpload<?= $i_menu ?>").modal('show');
    });

    $('#modalUpload<?= $i_menu ?>').on('hide.bs.modal', function() {
        $('#uploadFile').val("");
    });

    $("#actUploadData").on("click", function() {

        let fileUpload = $("#uploadFile")[0].files[0];

        if (!fileUpload) {
            swal("Oops!", "Pilih file dulu", "warning");
            return;
        }

        let formData = new FormData();
        formData.append("uploadFile", fileUpload);
        $.ajax({
            url: '<?= base_url($folder . "/cform/import"); ?>',
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                showLoadingScreen('#main');
            },
            success: function(html) {
                $("#main").html(html);
                $("#modalUpload<?= $i_menu ?>").modal('hide');
            },
            error: function() {
                swal("Error", "Upload gagal", "error");
            },
            complete: function() {
                $('#main').unblock();
            }
        });
    });

    function get_datatable(table, link) {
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
            /*dom: "lBfrtip",
                        buttons: ["copy", "csv", "excel", "pdf", "print"],*/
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
            }
            /* bStateSave: true,
                fnStateSave: function(oSettings, oData) {
                    localStorage.setItem("offersDataTables", JSON.stringify(oData));
                },
                fnStateLoad: function(oSettings) {
                    return JSON.parse(localStorage.getItem("offersDataTables"));
                }, */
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
        get_datatable('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $year . '/' . $month ?>');

        $('.select2').select2();
    });

    function cancelData(idsalesman, periode) {
        swal({
            title: "Apakah Anda yakin?",
            text: "Ingin Menghapus Data ??",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal",
            closeOnConfirm: false
        }, function() {
            $.ajax({
                url: "<?= base_url($folder . '/cform/cancelData'); ?>",
                type: "POST",
                dataType: "json",
                data: {
                    idsalesman: idsalesman,
                    periode: periode
                },
                success: function(res) {
                    if (res.sukses) {
                        swal("Terhapus!", "Data Berhasil Dihapus.", "success");
                        show('<?= $folder; ?>/cform', '#main');
                    } else {
                        swal("Gagal :(", "Data Gagal Dihapus.", "error");
                    }
                },
                error: function() {
                    swal("Error", "Terjadi kesalahan koneksi ke server.", "error");
                }
            });
        });
    }
</script>