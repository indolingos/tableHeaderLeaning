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
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <button type="button" id="exportData" class="btn btn-success btn-sm mt-2"><i class="fa fa-download"></i>&nbsp;&nbsp;Download Template</button>&nbsp;&nbsp;
                            <button type="button" id="importData" class="btn btn-primary btn-sm mt-2"><i class="fa fa-upload"></i>&nbsp;&nbsp;Upload Data</button>
                        </div>
                    </div>
                </div>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Kode</th>
                            <th>Nama Bank</th>
                            <th>CoA</th>
                            <th>Area</th>
                            <th>Jenis Bank</th>
                            <th>No. Rekening</th>
                            <th>Nama Rekening</th>
                            <th>Plafond</th>
                            <th>Periode Berlaku</th>
                            <th>Status</th>
                            <th width="3%">Act</th>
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
                <h4 class="modal-title" style="text-align:center;"><b>Upload Template Harga Konsinyasi</b></h4>
            </div>
            <form onsubmit="return false;">
                <div class="modal-body">
                    <div class="alert alert-danger alert-bordered mb-2 mt-2" style="text-align:left">
                        <strong>Informasi Upload:</strong>
                        <ul class="mb-0">
                            <li>Gunakan template hasil download sistem.</li>
                            <li>Pastikan Data sudah sesuai dan kolom <b>Tgl. Mulai Berlaku</b> berformat <code>dd-mm-yyyy</code>.</li>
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
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data');
    });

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
        $("#modalUpload<?= $i_menu ?>").modal('show');
    });

    // KOSONGKAN KEMBALI FILE KETIKA MODAL DITUTUP.
    $('#modalUpload<?= $i_menu ?>').on('hide.bs.modal', function () {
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
                $("#modalUpload<?= $i_menu ?>").modal('hide');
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