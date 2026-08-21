<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/daftarop/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> &nbsp;<?= $list_title; ?></a>
                <?php } ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/daftaroptransfer/<?= $dfrom . "/" . $dto . "/f"; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> &nbsp;SJ Transfer</a>
                <?php } ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/daftaroptransferperwarna/<?= $dfrom . "/" . $dto . "/t"; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> &nbsp;SJ Transfer Per Warna</a>
                <?php } ?>
            </div>
            <div class="panel-body">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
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
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <div class="table-responsive">
                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th width="2%;">No</th>
                                <th>No. Dokumen</th>
                                <th>Tgl Dokumen</th>
                                <th>No. Referensi</th>
                                <th>Tgl. Referensi</th>
                                <th>Supplier</th>
                                <th>No. Dokumen Supplier</th>
                                <th>Keterangan</th>
                                <th>Status Dok</th>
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
</div>

<script>
    $(document).ready(function() {
        showCalendar2('.date', null, 0);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');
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

    function printnonharga(b) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?php echo site_url($folder); ?>"+"/cform/cetaknonharga/"+b,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function printstb(b) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?php echo site_url($folder); ?>"+"/cform/cetak_stb/"+b,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function status(id, folder) {
        var dto = ($('#dto').val());
        var dfrom = ($('#dfrom').val());

        swal({
            title: "Apakah Anda yakin?",
            text: "Barcode BTB Akan ditandai Sudah Dicetak.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#558edd",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Batal",
            closeOnConfirm: false
        }, function() {
            $.ajax({
                type: "post",
                data: {
                    'id': id
                },
                url: folder + '/cform/statusPrint',
                dataType: "json",
                success: function(data) {
                    swal("Berhasil!", "Status Cetak BTB Barcode Berhasil Diperbarui", "success");
                    show(folder + '/cform/index/' + dfrom + '/' + dto, '#main');
                },
                error: function() {
                    swal("Gagal :(", "Status Cetak BTB Barcode Gagal Diperbarui.", "error");
                    show(folder + '/cform', '#main');
                }
            });
        });

    }
</script>