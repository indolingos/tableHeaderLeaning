<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> 
                <?= $title; ?>
                <?php  if(check_role($this->i_menu, 1)){ ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                    class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="2%">No</th>
                            <th>Kode Level Rak</th>
                            <th>Nama Level Rak</th>
                            <th>Kode Level Rak RFID</th>
                            <th>Rak</th>
                            <th>Lorong</th>
                            <th>Area (Ruangan / Brand)</th>
                            <th>Bagian</th>
                            <th>Status Print</th>
                            <th>Status</th>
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
    $(document).ready(function () {
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data');
    });

    function status(id, folder) {
        $.ajax({
            type: "post",
            data: {
                'id': id
            },
            url: folder + '/cform/statusPrint',
            dataType: "json",
            success: function(data) {
                show(folder + '/cform', '#main');
            },
            error: function() {
                show(folder + '/cform', '#main');
            }
        });
    }
</script>