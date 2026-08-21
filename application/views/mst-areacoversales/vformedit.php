<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div id="pesan"></div>
                    <div class="form-group row">
                        <label class="col-md-6">Area Cover</label>
                        <label class="col-md-6">Sales</label>
                        <div class="col-sm-6">
                            <input type="hidden" name="id" id="id" value="<?= $data->id ?>">
                            <select name="idareacover" id="idareacover" class="form-control input-sm select2" required>
                                <?php foreach ($areacover as $row) { ?>
                                    <option value="<?= $row->id ?>" <?= ($data->id_area_cover == $row->id) ? 'selected' : '' ?>><?= $row->e_area_cover_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <select name="idsales" id="idsales" class="form-control input-sm select2" required>
                                <?php foreach ($salesman as $row) { ?>
                                    <option value="<?= $row->id ?>" <?= ($data->id_sales == $row->id) ? 'selected' : '' ?>><?= $row->e_sales ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Tanggal Awal</label>
                        <label class="col-md-6">Tanggal Akhir</label>
                        <div class="col-sm-6">
                            <input type="text" name="dstart" class="form-control input-sm date" readonly maxlength="35" value="<?= formatdmY($data->d_start) ?>" required="">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="dfinish" class="form-control input-sm date" readonly maxlength="35" value="<?= formatdmY($data->d_finish) ?>" required="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-4 col-sm-6">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        $(".select2").select2();
        Calendar('.date');
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>