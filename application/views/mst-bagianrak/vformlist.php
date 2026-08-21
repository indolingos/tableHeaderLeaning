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
                            <th><?= $this->lang->line('Kode'); ?> <?= $this->lang->line('Rak'); ?></th>
                            <th><?= $this->lang->line('Nama'); ?> <?= $this->lang->line('Rak'); ?></th>
                            <th><?= $this->lang->line('Lorong'); ?></th>
                            <th><?= $this->lang->line('Zona'); ?></th>
                            <th><?= $this->lang->line('Bagian'); ?></th>
                            <th><?= $this->lang->line('Status'); ?></th>
                            <th><?= $this->lang->line('Action'); ?></th>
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
</script>