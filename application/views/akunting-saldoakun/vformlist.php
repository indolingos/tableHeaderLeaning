<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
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
                        <tr class="table-info">
                            <th width="2%;">No</th>
                            <th>Kode CoA</th>
                            <th>Nama CoA</th>
                            <th>Saldo Awal</th>
                            <th>Debet</th>
                            <th>Kredit</th>
                            <th>Saldo Akhir</th>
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
        showCalendar4('.date', null, 0);
        datatablenoorderable('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dto; ?>', [3, 4, 5, 6]);
    });
</script>