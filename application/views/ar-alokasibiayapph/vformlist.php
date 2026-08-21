<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto . "/" . encrypt_url($istatus); ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;Tambah <?= $title; ?>
                    </a>&nbsp;
                    <a href="#" data-toggle="modal" data-target="#modalUploadTemplate" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-upload"></i> &nbsp;Upload Template
                    </a>&nbsp;
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-3">Date From</label><label class="col-md-3">Date To</label><label class="col-md-4">Status Dokumen</label>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-4">
                            <select name="istatus" id="istatus" class="form-control select2" data-placeholder="Pilih Status Dokumen">
                                <option value=""></option>
                                <?php if ($status) {
                                    foreach ($status as $row) : ?>
                                        <option value="<?= $row->e_status_name; ?>" <?= ($row->e_status_name == $istatus) ? 'selected' : '' ?>>
                                            <?= $row->e_status_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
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
                            <th>No</th>
                            <th>No. Dokumen</th>
                            <th>Tgl. Dokumen</th>
                            <th>Tgl. Bukti Potong</th>
                            <th>Supplier / Customer</th>
                            <th>No. Bukti</th>
                            <th>Jumlah Bukti Potong</th>
                            <th>Jumlah Bayar</th>
                            <th>Keterangan</th>
                            <th>Jenis Alokasi</th>
                            <th>Status Dokumen</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>

                <!--  ============  MODAL UPLOAD TEMPLATE EXCEL  ============  -->
                <div class="modal fade" id="modalUploadTemplate" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form id="formUploadTemplate" enctype="multipart/form-data">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title">Upload Template Alokasi Biaya PPh</h4>
                                </div>
                                <div class="modal-body">
                                    <p>
                                        Belum punya template? &nbsp;
                                        <a href="<?= base_url($folder . '/cform/downloadtemplate'); ?>" target="_blank" class="btn btn-info btn-sm text-white">
                                            <i class="fa fa-download"></i> Download Template Excel
                                        </a>
                                    </p>
                                    <div class="form-group">
                                        <label>Pilih File Excel (.xls / .xlsx)</label>
                                        <input type="file" id="file_upload" name="file_upload" class="dropify" data-allowed-file-extensions="xls xlsx" />
                                    </div>
                                    <input type="hidden" name="dfrom" value="<?= $dfrom; ?>">
                                    <input type="hidden" name="dto" value="<?= $dto; ?>">
                                    <input type="hidden" name="istatus" value="<?= $istatus; ?>">
                                    <p class="text-muted">
                                        Satu file template dapat berisi beberapa dokumen alokasi biaya PPh,
                                        dikelompokkan otomatis berdasarkan kolom <b>NOMOR BUKTI POTONG</b>.
                                        Data akan ditampilkan dulu untuk direview sebelum disimpan.
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                    <button type="button" id="btnProsesUpload" class="btn btn-success"><i class="fa fa-upload mr-2"></i>Proses & Preview</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!--  ============  END MODAL UPLOAD TEMPLATE  ============  -->

            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        showCalendar2('.date', null, 0);
        $('.select2').select2();
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . encrypt_url($istatus); ?>', '1');

        /*----------  INIT DROPIFY  ----------*/
        $('.dropify').dropify();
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

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto . '/' . encrypt_url($istatus); ?>', '#main');
    }

    function cetak(id, ddocument, estatus) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id+"/"+ddocument+"/"+estatus,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    /*----------  PROSES UPLOAD TEMPLATE -> TAMPILKAN PREVIEW  ----------*/
    $(document).on('click', '#btnProsesUpload', function() {
        var fileInput = $('#file_upload')[0];
        if (!fileInput.files || fileInput.files.length === 0) {
            swal('Silakan pilih file excel terlebih dahulu!');
            return;
        }

        var formData = new FormData($('#formUploadTemplate')[0]);
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-2"></i>Memproses...');

        $.ajax({
            type: 'POST',
            url: '<?= base_url($folder . '/cform/upload'); ?>',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'text',
            success: function(response) {
                $btn.prop('disabled', false).html('<i class="fa fa-upload mr-2"></i>Proses & Preview');
                var asJson = null;
                try {
                    asJson = JSON.parse(response);
                } catch (e) {
                    asJson = null;
                }
                if (asJson !== null) {
                    // response berupa JSON = ada error validasi awal (file/format)
                    swal('Maaf :(', asJson.pesan || 'Upload gagal diproses.', 'error');
                } else {
                    $('#modalUploadTemplate').modal('hide');
                    // response berupa HTML view preview
                    swal({
                            title: "Berhasil!",
                            text: 'File berhasil di-upload dan siap direview.',
                            /*timer: 3000,*/
                            showConfirmButton: true,
                            type: "success",
                        },
                        function() {
                            $('#main').html(response);
                        },
                    );
                }
            },
            error: function() {
                $btn.prop('disabled', false).html('<i class="fa fa-upload mr-2"></i>Proses & Preview');
                swal('Maaf', 'Terjadi kesalahan saat upload file.', 'error');
            }
        });
    });
</script>