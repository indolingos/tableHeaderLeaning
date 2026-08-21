<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-lg fa-list mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/tambah'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="form-group ml-1">
                    <div class="row">
                        <div class="col-md-2">
                            <label for="dfrom">Date From</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-md-2">
                            <label for="dto">Date To</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-md-2">
                            <br>
                            <button type="submit" id="submit" class="btn btn-info btn-sm mt-2"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>

                        <div class="col-md-6 text-right">
                            <br>
                            <button type="button" class="btn btn-rounded btn-primary btn-sm" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"> <i class="fa fa-spin fa fa-refresh fa-lg mr-2"></i>Reload Page</button>
                        </div>
                    </div>
                </div>
                </form>

                <br>

                <form>
                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%;">No</th>
                                <th width="12%">No Dokumen</th>
                                <th width="12%">Tgl Dokumen</th>
                                <th width="10%">Kode Customer</th>
                                <th width="15%">Nama Customer</th>
                                <th width="10%">Netto</th>
                                <th width="16%">Keterangan</th>
                                <th width="5%">Total</th>
                                <th width="5%">Sudah Digunakan</th>
                                <th width="5%">Tersedia</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                    <div class="form-group row">
                        <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                            <button type="button" id="proses" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Proses</button>
                            &nbsp;&nbsp;
                            <label class="custom-control custom-checkbox">
                                <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                                <span class="custom-control-indicator"></span>
                                <span class="custom-control-description">Check All</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group-row mt-3">
                        <div class="col-md-12">
                            <div class="alert alert-danger alert-bordered mx-3 mb-3 p-2">
                                <strong>Ketentuan Pembuatan SPB dari Bon Konsinyasi :</strong><br>
                                • SPB dibuat berdasarkan <strong>bon yang dicentang</strong> pada daftar bon.<br>
                                • Dalam satu dokumen SPB, setiap baris harus memiliki <strong>kombinasi unik</strong> dari kode customer dan produk. serta perbedaan nilai harga satuan, disc1, disc2, disc3.<br>
                                • Jika terdapat dua atau lebih baris dengan kombinasi data yang berbeda dari seluruh bon yang dipilih, maka akan dibuat <strong>SPB baru secara otomatis</strong>.<br>
                                • Bon yang sudah pernah digunakan untuk membuat SPB <strong>tidak dapat diproses ulang</strong>.<br>
                                • Pastikan Anda telah memilih bon dengan data yang sesuai sebelum melanjutkan proses pembuatan SPB.<br>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="d_from" value="<?= $dfrom; ?>">
                    <input type="hidden" name="d_to" value="<?= $dto; ?>">
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal" id="modalCreate" role="dialog">
    <div class="modal-dialog modal-medium">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Simpan Bon Konsinyasi Menjadi SPB</b></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Keterangan :</label>
                    <input type="text" id="e_remark" class="form-control" placeholder="Masukkan Keterangan (Opsional)" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
                <button type="button" id="btnSimpan" class="btn btn-primary btn-sm close-modal" data-dismiss="modal">Simpan Data</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<script type="text/javascript">
    $(document).ready(function() {

        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data_list/<?= $dfrom . '/' . $dto; ?>');

        showCalendar2('.date');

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

        $("#checkAll").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });

        $("#proses").click(function(event) {

            if ($("input[type='checkbox']:checked").length <= 0) {
                swal('Maaf :(', 'Pilih data minimal satu!', 'error');
                return false;
            }

            $('#modalCreate').modal('show');
        });

        $("#btnSimpan").click(function() {

            var remark = $("#e_remark").val();
            var id_bon_konsinyasi = [];

            $("input[type='checkbox']:checked").each(function() {
                var idx = $(this).attr('id').replace('chk', '');
                id_bon_konsinyasi.push($("#id_bon_konsinyasi" + idx).val());
            });

            $.ajax({
                url: '<?= base_url($folder . '/cform/simpan/'); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id_bon_konsinyasi: id_bon_konsinyasi,
                    e_remark: remark
                },
                success: function(res) {
                    if (res.sukses == true) {
                        swal({
                            title: "Sukses!",
                            text: res.message + '\nNo Dokumen:\n' + res.i_document,
                            type: "success",
                            confirmButtonText: "OK"
                        }, function() {
                            show('<?= $folder; ?>/cform', '#main');
                        });
                    } else {
                        swal("Maaf :(", res.message, "error");
                    }
                },
                error: function() {
                    swal('Error', 'Gagal menyimpan data', 'error');
                }
            });
        });

    });
</script>