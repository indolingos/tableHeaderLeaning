<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= $title; ?>
                    </a>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/form_upload?import=1','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-upload"></i> &nbsp;Import
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Warna</th>
                            <th>Size</th>
                            <th>Group Barang</th>
                            <th>Kategori Barang</th>
                            <th>Sub Kategori Barang</th>
                            <th>Status aktif</th>
                            <th>Status Pareto</th>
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
        var folder = '<?= $folder; ?>';
        var download = base_url + '<?= $folder; ?>/Cform/export';
        datatable_export('#tabledata', base_url + '<?= $folder; ?>/Cform/data', folder, download);
    });

    function status_pareto(id) {
        $.ajax({
            url: "<?= base_url($folder . '/cform/status_pareto'); ?>",
            type: "POST",
            dataType: "json",
            data: {
                id: id
            },
            success: function(res) {
                if (res.success) {
                    swal("Berhasil!", "Status Pareto Berhasil Diperbarui.", "success");
                    $('#tabledata').DataTable().ajax.reload(null, false);
                } else {
                    swal("Maaf :(", "Status Pareto Gagal Diperbarui.", "error");
                }
            },
            error: function() {
                console.log("Terjadi kesalahan koneksi ke server.");
            }
        });
    }
</script>