<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i></i>
                Detail Target Collection By Nota
                <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $periode ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row" style="display: flex; flex-direction: row;">
                        <label class="mr-2">Periode</label>
                        <input class="form-control form-control-sm input-sm date" type="text" name="periode" id="periode" value="<?= $periode ?>" style="max-width:200px;" autocomplete="off" readonly>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap table-info" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th rowspan="3" class="text-center">No.</th>
                            <th rowspan="3" class="text-center">Area</th>
                            <th rowspan="3" class="text-center">Customer</th>
                            <th rowspan="3" class="text-center">Tgl Nota</th>
                            <th rowspan="3" class="text-center">No. Nota</th>
                            <th rowspan="3" class="text-center">Target</th>
                            <th rowspan="3" class="text-center">Belum Bayar</th>
                            <th colspan="6" class="text-center">Realisasi</th>
                        </tr>
                        <tr>
                            <th colspan="2" class="text-center">Tidak Telat</th>
                            <th colspan="2" class="text-center">Telat</th>
                            <th colspan="2" class="text-center">Total</th>
                        </tr>
                        <tr>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Persen</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Persen</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Persen</th>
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
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/view_detail/<?= $id_area ?>/<?= $periode ?>/<?= $type ?>');
    });
</script>