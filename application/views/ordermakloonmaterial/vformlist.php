<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php /* if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } */ ?>
            </div>
            <div class="panel-body">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-4">Date From</label>
                        <label class="col-md-4">Date To</label>
                        <label class="col-md-4"></label>
                        <div class="col-sm-4">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= date("d-m-Y", strtotime($dfrom)); ?>">
                        </div>
                        <div class="col-sm-4">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= date("d-m-Y", strtotime($dto)); ?>">
                        </div>
                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col-6">
                                    <button type="submit" id="submit" class="btn btn-info btn-block btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                                </div>
                                <div class="col-6 d-none" style="padding-left: unset">
                                    <button type="button" id="btn-refresh" onclick="refreshview()" class="btn btn-success btn-block btn-sm"><i class="ti-reload"></i>&nbsp;&nbsp;Refresh</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="refresh" name="refresh" value="<?= $refresh ?>">
                </form>
                <div class="table-responsive">
                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Dok</th>
                                <th>Tgl. Dok</th>
                                <th>Jenis Makloon</th>
                                <th>No. Reff</th>
                                <th>Tgl. Reff</th>
                                <th>Gudang</th>
                                <th>Supplier</th>
                                <th>Status Harga</th>
                                <th>Status Dokumen</th>
                                <th>Status Cetak</th>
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
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . $refresh; ?>');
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

    function printx(b, c, d) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?php echo site_url($folder); ?>"+"/cform/cetak/"+b+"/"+c+"/"+d,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
    }

    function refreshview_generate_ulang() {
        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto . '/refresh'; ?>', '#main');
    }

    function cetak(id, typeharga, jenisspb) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function cetak_ulang(id) {
        $.ajax({
            type: "POST",
            data: {
                'id': id,
            },
            url: "<?= site_url($folder); ?>/cform/cetak_ulang",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    refreshview();
                } else {
                    console.log('Error', response.message);
                }
            }
        });
    }

    function generate_ulang(id) {
        $.ajax({
            type: "POST",
            data: {
                'id': id,
            },
            url: "<?= site_url($folder); ?>/cform/generate_ulang",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
                } else {
                    console.log('Error', response.message);
                }
            }
        });
    }

    function cetak_v3(id, typeharga, jenisspb) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak_v3/"+id,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }
</script>