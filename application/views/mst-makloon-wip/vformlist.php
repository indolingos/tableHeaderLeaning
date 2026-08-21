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
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>

                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah_dari_penerimaan_jasa/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;Harga Makloon WIP dari Penerimaan Jasa</a>
                <?php } ?>

                <?php if (check_role($this->i_menu, 9)) { ?><a href="javascript:void(0)" onclick="return false;" class="btn btn-info btn-sm pull-right" id="btn-show-modal"><i
                            class="fa fa-plus"></i> &nbsp;Upload Data</a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/index/' . $dfrom . '/' . $id_supplier), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-3" for="f_active">Harga Aktif </label>
                        <label class="col-md-9">Supplier</label>
                        <div class="col-sm-3">
                            <?php $is_checked = (@$f_active == 't') ? 'checked' : ''; ?>
                            <input type="checkbox" id="f_active" name="f_active" class="checkbox-custom-sm" <?= $is_checked ?>>
                        </div>
                        <div class="col-sm-6">
                            <select name="id_supplier" id="id_supplier" class="form-control select2">
                                <?php if ($id_supplier == 'ALL') { ?>
                                    <option value="ALL" selected> All Supplier </option>
                                <?php } else { ?>
                                    <option value="<?= $id_supplier ?>" selected><?= $supplier->e_supplier_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" id="submit" onclick="" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                            <button type="button" id="download" class="btn btn-success btn-sm"> <i class="fa fa-download"></i>&nbsp;&nbsp;Export</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <?php if (check_role($this->i_menu, 7)) { ?>
                        <div class="row justify-content-end">
                            <label class="col-12">&nbsp;</label>
                            <button type="button" onclick="show('<?= $folder; ?>/cform/check_multi_approval/','#main'); return false;" class="btn btn-success btn-sm col-6"> <i class="fa fa-lg fa-check"></i>&nbsp;&nbsp;Approval Dokumen</button>
                        </div>
                    <?php } ?>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Supplier</th>
                            <th>Jenis<br />Makloon</th>
                            <th>Kode<br />Produk</th>
                            <th>Nama<br />Produk</th>
                            <th>Warna</th>
                            <th>Size</th>
                            <th>Harga</th>
                            <th>Tgl Berlaku</th>
                            <th>Tgl Berakhir</th>
                            <th>Status<br />Document</th>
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
        datatablemod('#tabledata', base_url + '<?= $folder ?>/Cform/data/<?= $f_active ?>/<?= $id_supplier ?>');

        $(".select2").select2();
        showCalendar2('.date');

        $('#id_supplier').select2({
            placeholder: 'Pilih Supplier',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_supplier'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        var option = '<option value="ALL">All Supplier</option>';
        $("#id_supplier").append(option);

        $(`#download`).on('click', function() {
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export_harga'); ?>',
                data: {
                    f_active: $(`#f_active`).is(':checked'),
                    id_supplier: $(`#id_supplier`).val()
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
                        new swal('Maaf :(', 'Data untuk supplier yang dpilih tidak ada ^_^ ', 'error');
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