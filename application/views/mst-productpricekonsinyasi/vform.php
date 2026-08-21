<style>
    .modal-dialog.modal-xl {
        width: 100%;
        max-width: 1500px;
    }
</style>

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
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="form-group ml-1">
                    <div class="row">
                        <div class="col-md-2">
                            <label for="d_berlaku">Tanggal Mulai Berlaku</label>
                            <input type="text" name="d_berlaku" id="d_berlaku" value="<?= $d_berlaku ?>" class="form-control input-sm tgl" readonly>
                        </div>
                        <div class="col-md-3">
                            <label for="id_price_group">Kode Harga</label>
                            <select name="id_price_group" id="id_price_group" class="form-control input-sm" required>
                                <option value="<?= $id_price_group ?>" selected><?= $e_price_name ?></option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <br>
                            <button type="submit" id="submit" class="btn btn-info btn-sm mt-2"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                        <div class="col-md-5 text-right">
                            <br>
                            <button type="button" id="exportData" class="btn btn-success btn-sm mt-2"><i class="fa fa-download"></i>&nbsp;&nbsp;Download Template</button>
                            <button type="button" id="importData" class="btn btn-primary btn-sm mt-2"><i class="fa fa-upload"></i>&nbsp;&nbsp;Upload Template</button>
                        </div>
                    </div>
                </div>
                </form>

                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th width="10%">Kode Harga</th>
                            <th width="10%">Kode Produk</th>
                            <th width="18%">Nama Produk</th>
                            <th width="5%">Warna</th>
                            <th width="5%">Size</th>
                            <th width="10%">Tgl<br>Mulai Berlaku</th>
                            <th width="10%">Harga</th>
                            <th width="10%">Harga<br>Counter</th>
                            <th width="10%">Status</th>
                            <th width="10%">Last Update</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Download -->
<div class="modal" id="modalDownload<?= $i_menu ?>" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Download Template harga</b></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Pilih Kode Harga</label>
                    <select class="form-control input-sm" data-placeholder="Pilih Kode Harga" id="id_price_group_modal"></select>
                </div>

                <div class="alert alert-danger alert-bordered mb-1 p-2">
                    <strong>Informasi File Download:</strong><br>
                    • Data harga berdasarkan <strong>tanggal mulai berlaku terbaru</strong>.<br>
                    • Anda dapat <strong>mengubah tanggal berlaku</strong>, <strong>status</strong> serta <strong>harga terbaru</strong> pada file tersebut.<br>
                    • Segala perubahan pada kode harga, product dan tanggal berlaku yang sama akan tersimpan ke <strong>history</strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Cancel</button>
                <button type="button" id="actExportData" class="btn btn-success btn-sm close-modal" data-dismiss="modal">Download</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- Modal Upload -->
<div class="modal" id="modalUpload<?= $i_menu ?>" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Upload Template Harga Konsinyasi</b></h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger alert-bordered mb-2 mt-2" style="text-align:left">
                    <strong>Informasi Upload:</strong>
                    <ul class="mb-0">
                        <li>Gunakan template hasil download sistem.</li>
                        <li>Pastikan kolom <b>Tgl. Berlaku</b> berformat <code>dd-mm-yyyy</code>.</li>
                        <li>Data yang mamiliki tanggal berlaku <strong>tidak kosong</strong> yang akan di proses</li>
                    </ul>
                </div>

                <div class="pt-3">
                    <input type="file" id="uploadFile" class="form-control form-control-sm" accept=".csv, .xls, .xlsx">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Cancel</button>
                <button type="button" id="actUploadData" class="btn btn-success btn-sm close-modal" data-dismiss="modal">Upload</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- Modal History -->
<div class="modal" id="modal-history" role="dialog">
    <div class="modal-dialog modal-xl">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Riwayat Perubahan Harga</b></h4>
            </div>

            <div class="modal-body">
                <table class="table success-table table-bordered" id="serverside_history" style="width: 100%;">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th width="10%">Kode Harga</th>
                            <th width="8%">Kode Produk</th>
                            <th width="13%%">Nama Produk</th>
                            <th width="7%">Warna</th>
                            <th width="7%">Size</th>
                            <th width="12%">Tgl<br>Mulai Berlaku</th>
                            <th width="10%">Harga</th>
                            <th width="10%">Harga<br>Counter</th>
                            <th width="10%">Status</th>
                            <th width="10%">Last Update</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<script>
    $(document).ready(function() {
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $d_berlaku . '/' . $id_price_group; ?>');
        showCalendar2('.tgl', null, 999, null, <?= date_closing($folder) ?>);

        $('#id_price_group').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/getPriceGroupUnion/'); ?>',
                dataType: "json",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    };
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        });

        /** DOWNLOAD */
        $('#exportData').on('click', function(e) {
            $("#modalDownload<?= $i_menu ?>").modal('show');
        });

        // INIT SELECT2 KETIKA MODAL DIBUKA
        $('#modalDownload<?= $i_menu ?>').on('shown.bs.modal', function() {
            $('#id_price_group_modal').select2({
                dropdownParent: $('#modalDownload<?= $i_menu ?>'),
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/getPriceGroup/'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                        };
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                    cache: false,
                },
            });
        });

        // KOSONGKAN KEMBALI PILIHAN KODE HARGA KETIKA MODAL DITUTUP.
        $('#modalDownload<?= $i_menu ?>').on('hide.bs.modal', function() {
            $('#id_price_group_modal').val(null);
        });

        // JALANKAN DOWNLOAD
        $("#actExportData").on("click", function() {

            let id_price_group = $('#id_price_group_modal').val();

            if (!id_price_group) {
                swal("Oops!", "Pilih Kode Harga Terlebih Dahulu.", "warning");
                return false;
            }

            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export'); ?>',
                data: {
                    'id_price_group': id_price_group
                },
                beforeSend: function() {
                    showLoadingScreen(selectorLoading);
                },
                success: function(result) {
                    // console.log(data);
                    if (result?.status === 'success') {
                        var $a = $("<a>");
                        $a.attr("href", result?.data.file);
                        $("body").append($a);
                        $a.attr("download", result?.data.nama_file);
                        $a[0].click();
                        $a.remove();
                        $(selectorLoading).unblock();
                    } else {
                        new swal('Maaf :(', 'Data untuk periode yang dpilih tidak ada ^_^ ', 'error');
                    }
                },
                error: function(response) {
                    new swal('Gagal :(', 'Gagal Download Data ', 'error');
                    $(selectorLoading).unblock();
                },
                complete: function(data) {
                    $(selectorLoading).unblock();
                }
            });
        });
        /** END DOWNLOAD */

        /** UPLOAD */
        $('#importData').on('click', function(e) {
            $("#modalUpload<?= $i_menu ?>").modal('show');
        });

        // KOSONGKAN KEMBALI FILE KETIKA MODAL DITUTUP.
        $('#modalUpload<?= $i_menu ?>').on('hide.bs.modal', function() {
            $('#uploadFile').val("");
        });

        // UPLOAD DATA
        $("#actUploadData").on("click", function() {
            let fileUpload = $("#uploadFile")[0].files[0];

            if (!fileUpload) {
                swal("Oops!", "Pilih file terlebih dahulu.", "warning");
                return;
            }

            let formData = new FormData();
            formData.append("userfile", fileUpload);

            const selectorLoading = '#page-wrapper';

            $.ajax({
                url: '<?= base_url($folder . "/cform/import"); ?>',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    showLoadingScreen(selectorLoading);
                },
                success: function(res) {

                    if (res.status === true) {
                        swal({
                            title: "Berhasil!",
                            text: res.message + "\nTotal diproses: " + res.total,
                            type: "success"
                        });
                        $('#tabledata').DataTable().ajax.reload(null, false);
                    } else {
                        swal({
                            title: "Gagal!",
                            text: res.message ?? "Proses upload gagal",
                            type: "error"
                        });
                    }
                },
                error: function(xhr) {
                    swal("Error", "Terjadi kesalahan pada server.", "error");
                },
                complete: function() {
                    $(selectorLoading).unblock();
                }
            });
        });
    });

    function showHistory(id) {
        $("#modal-history").modal('show');
        datatable_history(id);
    }

    function datatable_history(id) {

        var column = 9;

        if ($.fn.DataTable.isDataTable('#serverside_history')) {
            $('#serverside_history').DataTable().destroy();
        }

        $('#serverside_history').DataTable({
            "serverSide": true,
            "processing": true,
            ajax: {
                url: '<?= base_url($folder . '/cform/serverside_history/'); ?>',
                data: {
                    id: id
                },
                type: "post",
                error: function(data, err) {
                    $(".serverside-error").html("");
                    $('#serverside tbody').empty();
                    $("#serverside").append('<tr><td class="text-center" colspan="' + column + '">No data available in table</td></tr>');
                    $("#serverside_processing").css("display", "none");
                }
            },
            cache: false,
            dataType: "json",
            jQueryUI: false,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            autoWidth: false,
            scrollX: false,
            fixedColumns: true,
            pagingType: "full_numbers",
            dom: '<"datatable-header d-flex justify-content-between"lf><"datatable-scroll"t><"datatable-footer"ip>',
            language: {
                infoPostFix: "",
                search: "<span>Search: &nbsp;</span> _INPUT_",
                searchPlaceholder: "Ketik Untuk Mencari Data...",
                url: "",
                paginate: {
                    'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;',
                    'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;',
                }
            },
        });
    }
</script>