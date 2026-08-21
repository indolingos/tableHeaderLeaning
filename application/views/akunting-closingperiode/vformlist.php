<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="form-group col-md-12">
                    <div class="row">
                        <label class="col-md-4">Periode</label>
                    </div>
                    <div class="row">
                        <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $prev ?>','#main'); return false;" class="btn btn-sm pull-right"><i class="fa fa-arrow-left mr-2"></i>Prev</a>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <button type="submit" id="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $next ?>','#main'); return false;" class="btn btn-sm pull-right"><i class="fa fa-arrow-right mr-2"></i>Next</a>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="2%;">No</th>
                            <th>Jenis Transaksi</th>
                            <th>Status Closing</th>
                            <th>Status Open</th>
                            <th>Terakhir Diclosing Oleh</th>
                            <th>Terakhir Dibuka Closing Oleh</th>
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

<div class="modal fade" id="modalFilterClosing" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><b>Modal Title</b></h5>
                <button type="button" class="close" style="position:absolute; top: 0; right:0; padding:1rem;" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-filter-closing">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="applyFilter">Apply</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        showCalendar4('.date', null, 0);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dto; ?>');
    });

    function showfilterperiode(id, name) {
        $('.modal-title').text(`Closing ${name} with Range Periode`);
        $('#modal-filter-closing').html('');

        let formModal = $(`
            <form id="filterForm">
                <div class="form-group">
                    <label class="mt-2">SELECT PERIODE</label>
                    <div class="d-flex">
                        <div class="col-6" style="padding-left:unset;">                        
                            <div class="input-group mb-3">
                                <input class="form-control form-control-sm input-sm" type="text" name="periode_awal" id="periode_awal" value="<?= $dto; ?>" autocomplete="off" readonly>
                            </div>
                        </div>
                        <div class="col-6" style="padding-left:unset;">                        
                            <div class="input-group mb-3">
                                <input class="form-control form-control-sm input-sm" type="text" name="periode_akhir" id="periode_akhir" value="<?= $dto; ?>" autocomplete="off" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        `);

        $('#modal-filter-closing').html(formModal);

        $('#modalFilterClosing').modal('show');

        $('#periode_awal').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "mm-yyyy",
            todayBtn: "linked",
            startView: "months", // Start the view from the years
            minViewMode: "months", // Only show years
        }).on('changeDate', function(e) {
            // set minimum end date = start date
            $('#periode_akhir').datepicker('setStartDate', e.date);

            // kalau end lebih kecil dari start → kosongkan
            let endDate = $('#periode_akhir').datepicker('getDate');
            if (endDate && endDate < e.date) {
                $('#periode_akhir').val('');
            }
        });

        $('#periode_akhir').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "mm-yyyy",
            todayBtn: "linked",
            startView: "months", // Start the view from the years
            minViewMode: "months", // Only show years
        }).on('changeDate', function(e) {

            // set maximum start date = end date
            $('#periode_awal').datepicker('setEndDate', e.date);

            let startDate = $('#periode_awal').datepicker('getDate');
            if (startDate && startDate > e.date) {
                $('#periode_awal').val('');
            }
        })

        $(`#applyFilter`).on('click', function() {
            $('#modalFilterClosing').modal('hide');
            sweetclosingperiode('<?= $folder ?>', id, '<?= $dto ?>', $('#periode_awal').val(), $('#periode_akhir').val(), 'closing', name);
        })
    }
</script>