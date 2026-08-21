<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/proses2'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <input type="hidden" id="dfrom" name="dfrom" value="<?= $dfrom ?>">
                <input type="hidden" id="dto" name="dto" value="<?= $dto ?>">
                <div class="table-responsive">
                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th width="2%;">No</th>
                                <th>Kode Area</th>
                                <th>Nama Area</th>
                                <th>Kode Customer</th>
                                <th>Nama Customer</th>
                                <th>No SJ</th>
                                <th>Tgl SJ</th>
                                <th>Nomor SPB</th>
                                <th>Tgl SPB</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="form-group row">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Proses</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <input type="hidden" id="id" name="id">
                            <input type="hidden" id="iarea" name="iarea">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        datatablemodcekbok('#tabledata', base_url + '<?= $folder; ?>/Cform/awalnext');
        showCalendar('.date');
        $(".select2").select2();
    });

    $(document).ready(function() {
        var table = $('#tabledata').DataTable();
        table.buttons('.dt-buttons').remove();
    });

    function refreshview() {
        show('<?= $folder; ?>/cform', '#main');
    }

    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });
</script>