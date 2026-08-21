<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i></i>
                <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#"
                        onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;
                        <?= $title; ?>
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="col-md-4">
                    <div class="form-group row" style="display: flex; flex-direction: row;">
                        <label class="mr-2">Periode</label>
                        <input class="form-control form-control-sm input-sm date" type="text" name="periode" id="periode" value="<?= $periode ?>" style="max-width:200px;" autocomplete="off">
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap table-info" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>Kota</th>
                            <th>Telp</th>
                            <th>Aksi</th>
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

        var currentYear = new Date().getFullYear();
        // Calculate the minimum year (3 years prior)
        var minYear = currentYear - 3;

        $('#periode').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "yyyy",
            todayBtn: "linked",
            startView: "years", // Start the view from the years
            minViewMode: "years", // Only show years
            minDate: new Date(minYear, 0), // January of minYear
            maxDate: new Date(currentYear, 11, 31)
        }).on('changeDate', function() {
            const periode = $(this).val();
            const url = '<?= $folder; ?>/cform/index/' + periode;
            show(url, '#main');
        });

        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $periode ?>');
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


    function cetak(id) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $periode ?>', '#main');
    }
</script>