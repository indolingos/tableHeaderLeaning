<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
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
                            <button type="button" id="exportData" class="btn btn-success btn-sm mt-2"><i class="fa fa-download"></i>&nbsp;&nbsp;Download</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th width="10%">No Document</th>
                            <th width="10%">Tgl Document</th>
                            <th width="10%">Kode Customer</th>
                            <th width="15%">Nama Customer</th>
                            <th width="10%">Netto</th>
                            <th width="9%">Status</th>
                            <th width="9%">Status Transfer</th>
                            <th width="12%">No. Bon K</th>
                            <th width="7%">Last Update</th>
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

<script>
    $(document).ready(function() {
        showCalendar2('.date');
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');

        $('#exportData').on('click', function(e) {
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export'); ?>',
                data: {
                    'dfrom': $('#dfrom').val(),
                    'dto': $('#dto').val()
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
                        new swal('Maaf :(', 'Data untuk periode yang dipilih tidak ada ^_^ ', 'error');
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

    function transferSPB(folder, id) {
        swal({
            title: "Apakah Anda yakin?",
            text: "Dokumen SPB Secara Otomatis Menjadi Final Approve!!",
            html: true,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#00c292",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Batal",
            closeOnConfirm: false
        }, function() {

            // disabled tombol confirm ketika sudah di klik
            $('.sweet-alert button.confirm')
                .prop('disabled', true)
                .html('Processing...');

            $.ajax({
                url: folder + '/cform/transferSPB',
                type: "POST",
                dataType: "json",
                data: {
                    'id': id
                },
                success: function(res) {
                    if (res.status) {
                        swal("Berhasil", res.message, "success");
                        $('#tabledata').DataTable().ajax.reload();
                    } else {
                        swal("Gagal", res.message, "error");
                    }
                },
                error: function() {
                    swal("Error", "Terjadi Kesahalan Tidak Diketahui.", "error");
                }
            });
        });
    }
</script>