<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php  if(check_role($this->i_menu, 1)){ ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                        class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
                <?php  if(check_role($this->i_menu, 9)){ ?><a href="javascript:void(0)" onclick="return false;" class="btn btn-info btn-sm pull-right" id="btn-show-modal"><i
                        class="fa fa-plus"></i> &nbsp;Upload Data</a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="2%">No</th>
                            <th>Kode Size</th>
                            <th>Nama Size</th>
                            <th>Keterangan Dokumen/ Cetak</th>
                            <th>Tanggal Input</th>                           
                            <th>Status</th>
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
                <h4 class="modal-title" style="text-align:center;"><b>Upload <?= $title ?></b></h4>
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
                    <div class="py-3">
                        <button type="button" id="btn-download-template" class="btn btn-primary btn-sm">Download Template</button>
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
    $(document).ready(function () {
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data');
    });

    /** section upload */
    $('#btn-show-modal').on('click', function(e){
        $("#modalUpload<?= $this->i_menu ?>").modal('show');
    });

    // KOSONGKAN KEMBALI FILE KETIKA MODAL DITUTUP.
    $('#modalUpload<?= $this->i_menu ?>').on('hide.bs.modal', function () {
        $('#uploadFile').val("");
    });

    /** download template */
    $("#btn-download-template").on("click", function() {
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/download_template'); ?>',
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