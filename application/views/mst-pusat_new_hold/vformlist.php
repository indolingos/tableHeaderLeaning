<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= $title; ?>
                    </a>
                <?php } ?>
                <?php if (check_role($this->i_menu, 9)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/import/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-upload"></i> &nbsp;Import <?= $title; ?>
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Kode Customer</th>
                            <th>Nama Customer</th>
                            <th>Kategori Partner</th>
                            <th>Level Partner</th>
                            <th>Kota</th>
                            <th>Telepon</th>
                            <th>Kode Harga</th>
                            <th>Diskon</th>
                            <th>TOP</th>
                            <th>Plafon</th>
                            <th>Status</th>
                            <th>Status Customer</th>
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
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data');
    });

    function cetak(id) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }
</script>