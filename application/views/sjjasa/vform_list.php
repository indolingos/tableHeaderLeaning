<style>
    /* #tabledata {
        table-layout: fixed;
    } */
    #tabledata tbody tr td:nth-child(12) {
        width: 24rem;
        max-width: 24rem;
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }
</style>


<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/transfer/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= $title; ?>
                    </a>&nbsp;
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-md-5">Date From</label>
                        <label class="col-md-5">Date To</label>
                        <label class="col-md-2"></label>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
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
                            <th style="width: 1%;">No</th>
                            <th style="width: auto;">No. Dokumen</th>
                            <th style="width: auto;">Tgl. Dokumen</th>
                            <th style="width: auto;">Gudang Realisasi</th>
                            <th style="width: auto;">Pelanggan</th>
                            <th style="width: auto;">No. Referensi SPJ</th>
                            <th style="width: auto;">Tgl. Referensi SPJ</th>
                            <th style="width: auto;">No. Referensi OM / SJ</th>
                            <th style="width: auto;">Tgl. Referensi</th>
                            <th style="width: auto;">Jenis Jasa</th>
                            <th style="width: auto;">Status Dokumen</th>
                            <th style="width: auto;"><i class="fa fa-print fa-lg"></i></th>
                            <th style="width: auto;">Tanggal Update</th>
                            <th style="width: 3%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        showCalendar2('.date', null, 0);
        $('.select2').select2();
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>', '1');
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

    $('.select2').select2({
        placeholder: "Semua Kategori Partner",
        allowClear: true,
        minimumResultsForSearch: 10
    });

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
    }

    function cetak(id) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function cetak_copy(id) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak_copy/"+id,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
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

    function refreshDataTable() {
        $('#tabledata').DataTable().destroy();
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>', '1');
    }
</script>