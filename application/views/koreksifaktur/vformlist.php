<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/referensi/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-md-5">Date From</label><label class="col-md-5">Date To</label>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-sm btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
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
                            <th>Customer</th>
                            <th>Nilai</th>
                            <th>Sisa</th>
                            <th>Keterangan</th>
                            <th>Status Dokumen</th>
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

<script>
    $(document).ready(function() {
        showCalendar2('.date', null, 0);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');
    });

    $(document).ready(function() {
        var table = $('#tabledata').DataTable();
        table.buttons('.dt-buttons').remove();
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
        show('<?= $folder; ?>/cform', '#main');
    }

    function cetak(id, typeharga, id_customer) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id+"/"+typeharga+"/"+id_customer,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function batal_koreksi(id, istatus) {
        return swal({
            title: "Konfirmasi",
            text: "Batalkan akses koreksi dokumen?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Batalkan!",
            cancelButtonText: "Tidak, Tetap izinkan!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "post",
                    data: {
                        'id': id,
                        'istatus': istatus
                    },
                    url: '<?= base_url($folder . '/cform/changestatus_koreksi'); ?>',
                    dataType: "json",
                    success: function(data) {
                        swal("Berhasil!", "Dokumen dapat diakses untuk dikoreksi", "success");
                        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
                    },
                    error: function() {
                        swal("Maaf", "Terjadi Kesalahan :(", "error");
                    }
                });
            } else {
                swal("Dibatalkan", "Anda membatalkan pengubahan :)", "error");
            }
        });
    }

    function batal_faktur(id, istatus) {
        return swal({
            title: "Konfirmasi",
            text: "Batalkan Dokumen Faktur \n(termasuk SJ dan SPB otomatis batal)?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Batalkan!",
            cancelButtonText: "Tidak!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "post",
                    data: {
                        'id': id,
                        'istatus': istatus
                    },
                    url: '<?= base_url($folder . '/cform/changestatus_koreksi'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data.status == true) {
                            swal("Berhasil!", "Dokumen dapat diakses untuk dikoreksi", "success");
                            show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
                        } else {
                            swal("Maaf", data.message, "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Terjadi Kesalahan :(", "error");
                    }
                });
            } else {
                swal("Dibatalkan", "Anda membatalkan pengubahan :)", "error");
            }
        });
    }

    function approve_edit(id) {
        return swal({
            title: "Konfirmasi",
            text: "Izinkan Akses Untuk Pengubahan Dokumen Faktur ?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Izinkan!",
            cancelButtonText: "Tidak!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "post",
                    data: {
                        'id': id,
                        'istatus': 1
                    },
                    url: '<?= base_url($folder . '/cform/approve_edit'); ?>',
                    dataType: "json",
                    success: function(data) {
                        swal("Berhasil!", "Akses Pengubahan Dokumen Berhasil", "success");
                        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
                    },
                    error: function() {
                        swal("Maaf", "Terjadi Kesalahan :(", "error");
                    }
                });
            } else {
                swal("Dibatalkan", "Anda membatalkan pengubahan :)", "error");
            }
        });
    }
</script>