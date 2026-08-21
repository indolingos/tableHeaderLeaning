<style>
    .checkbox-custom-sm {
        width: 2rem;
        height: 2rem;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                    <?php /*<a href="#" onclick="show('<?= $folder; ?>/cform/import/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-upload"></i> &nbsp;<?= $title; ?></a>
                        */ ?>
                <?php } ?>
                <?php if (check_role($this->i_menu, 9)) { ?><a href="javascript:void(0)" onclick="return false;" class="btn btn-info btn-sm pull-right" id="btn-show-modal"><i
                            class="fa fa-plus"></i> &nbsp;Upload Data</a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/view2/' . $dfrom), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-sm-4">
                            <?php $is_checked = (@$f_active == 't') ? 'checked' : ''; ?>
                            <input type="checkbox" id="f_active" name="f_active" class="checkbox-custom-sm" <?= $is_checked ?>>
                            <label style="vertical-align: bottom;" for="f_active">Harga Aktif </label>
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search mr-2"></i>View</button>
                            <button type="button" id="download" class="btn btn-success btn-sm"> <i class="fa fa-download"></i>&nbsp;&nbsp;Export</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
            <div class="panel-body table-responsive">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Warna Barang</th>
                            <th>Size Barang</th>
                            <th>Satuan</th>
                            <th>Kode Harga</th>
                            <th>kelompok Harga</th>
                            <th>Grade Barang</th>
                            <th>Harga</th>
                            <th>Tgl Berlaku</th>
                            <th>Tgl Berakhir</th>
                            <!-- <th>Status</th> -->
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
    $(document).ready(function() {
        datatablemain('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $f_active; ?>/', 8);

        $(".select2").select2();
        showCalendar2('.date');

        $(`#download`).on('click', function() {
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export_harga'); ?>',
                data: {
                    f_active: $(`#f_active`).is(':checked'),
                },
                beforeSend: function() {
                    showLoadingScreen(selectorLoading);
                },
                success: function(data) {
                    if (data.data === true) {
                        var $a = $("<a>");
                        $a.attr("href", data.file);
                        $("body").append($a);
                        $a.attr("download", data.nama_file);
                        $a[0].click();
                        $a.remove();
                        $(selectorLoading).unblock();
                    } else {
                        new swal('Maaf :(', 'Data untuk customer yang dpilih tidak ada ^_^ ', 'error');
                    }
                },
                error: function(response) {
                    new swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                    $(selectorLoading).unblock();
                },
                complete: function(data) {
                    $(selectorLoading).unblock();
                }
            });
        })
    });

    /** section upload */
    $('#btn-show-modal').on('click', function(e) {
        $("#modalUpload<?= $this->i_menu ?>").modal('show');
    });

    // KOSONGKAN KEMBALI FILE KETIKA MODAL DITUTUP.
    $('#modalUpload<?= $this->i_menu ?>').on('hide.bs.modal', function() {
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
                $("#modalUpload<?= $this->i_menu ?>").modal('hide');
            },

            error: function() {
                swal("Error", "Upload gagal", "error");
            },

            complete: function() {
                $('#main').unblock();
            }
        });
    });
</script>