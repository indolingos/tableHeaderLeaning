<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-3 text-right">
                            <label class="mr-2" for="f_rak_rak"><?= $this->lang->line('Rak Saja'); ?></label>
                            <input type="radio" id="f_rak_rak" name="frak" value="t" onchange="changeLabel('<?= $this->lang->line('Rak Saja'); ?>', 't')" class="mt-4" <?= ($data->f_rak == 't') ? 'checked' : '' ?> disabled>
                        </div>
                        <div class="col-sm-3 text-left">
                            <label class="mr-2" for="f_rak_palet"><?= $this->lang->line('Palete'); ?></label>
                            <input type="radio" id="f_rak_palet" name="frak" value="f" onchange="changeLabel('<?= $this->lang->line('Palete'); ?>', 'f')" class="mt-4" <?= ($data->f_rak == 'f') ? 'checked' : '' ?> disabled>
                        </div>
                        <div class="col-sm-3"></div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4"><?= $this->lang->line('Kode'); ?> <span class="dynamicLabel"><?= $this->lang->line(($data->f_rak == 't') ? 'Rak Saja' : 'Palete'); ?></span></label>
                        <label class="col-md-4"><?= $this->lang->line('Nama'); ?> <span class="dynamicLabel"><?= $this->lang->line(($data->f_rak == 't') ? 'Rak Saja' : 'Palete'); ?></span></label>
                        <label class="col-md-4"><?= $this->lang->line('Lorong'); ?></label>
                        <div class="col-sm-4">
                            <input type="hidden" name="id" id="id" class="form-control" required="" value="<?= $data->id; ?>">
                            <input type="text" name="ikode" id="ikode" class="form-control input-sm" autocomplete="off" required="" placeholder="Standar 5 Digit" maxlength="20" onkeyup="gede(this); clearcode(this);" value="<?= $data->i_rak ?>" readonly>
                            <span class="notekode" hidden="true"><b> * <?= $this->lang->line('Kode'); ?> Sudah Ada!</b></span>
                        </div>
                        <div class="col-sm-4">
                            <script>
                                let f_rak = '<?= $data->f_rak ?>';
                                rak = (f_rak == 't') ? 'rak' : 'palet';
                            </script>
                            <input type="text" name="enama" id="enama" class="form-control input-sm" maxlength="50" onkeyup="gede(this); clearname(this);" onfocus="highlight(rak)" onblur="unhighlight()" placeholder="Maksimal 50 Karakter" value="<?= $data->e_rak_name ?>" required="" readonly>
                        </div>
                        <div class="col-sm-4">
                            <select name="ilorong" id="ilorong" class="form-control select2" disabled>
                                <option value="<?= $data->id_lorong ?>"><?= $data->e_lorong_name ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                <?php $this->load->view('mst-bagianlayoutgudang/index.php'); ?>
                </form>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $(".select2").select2();
        $("#enama").focus();
    });

    function unhighlight() {
        $(`.container-white`).removeClass('lorong');
        $(`.box`).addClass('palet');
        $(`.cell`).addClass('rak');
        $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        $(`.celldus`).addClass('dus');
        $(`.area`).removeClass('area-color');
    }

    function highlight(text) {
        if (text == 'lorong') {
            $(`.container-white`).addClass('lorong');
            $(`.box`).removeClass('palet');
            $(`.cell`).removeClass('rak');
            $(`.celldus`).removeClass('dus');
            $(`.area`).removeClass('area-color');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        } else if (text == 'palet') {
            $(`.box`).addClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.cell`).removeClass('rak');
            $(`.celldus`).removeClass('dus');
            $(`.area`).removeClass('area-color');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        } else if (text == 'rak') {
            $(`.cell`).addClass('rak');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.celldus`).removeClass('dus');
            $(`.area`).removeClass('area-color');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        } else if (text == 'zona') {
            $(`.area`).addClass('area-color');
            $(`.celldus`).removeClass('dus');
            $(`.cell`).removeClass('rak');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        } else if (text == 'tingkat_rak') {
            $(`.cell_tingkat_rak`).addClass('tingkat_rak');
            $(`.celldus`).removeClass('dus');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.area`).removeClass('area-color');
            $(`.cell`).removeClass('rak');
        } else {
            $(`.celldus`).addClass('dus');
            $(`.cell`).removeClass('rak');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.area`).removeClass('area-color');
            $(`.cell_tingkat_rak`).removeClass('tingkat_rak');
        }
    }
</script>