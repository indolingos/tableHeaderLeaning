<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <input type="hidden" name="id" value="<?= $data->id ?>">
                    <div class="form-group row">
                        <label class="col-sm-3">Segmen 1 (7 Digit Pertama)</label>
                        <label class="col-sm-1">Tahun</label>
                        <label class="col-sm-4">No Urut Awal</label>
                        <label class="col-sm-4">No Urut Akhir</label>
                        <div class="col-sm-3">
                            <input type="text" id="e_kode_awal" name="e_kode_awal" class="form-control input-sm" placeholder="010.900" value="<?= $data->e_kode_awal ?>" autocomplete="off">
                        </div>
                        <div class="col-sm-1">
                            <input type="text" id="n_tahun" name="n_tahun" class="form-control input-sm" maxlength="2" placeholder="date('y)" value="<?= $data->n_year ?>" autocomplete="off">
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="n_urut_awal" name="n_urut_awal" class="form-control input-sm" placeholder="24679794" value="<?= $data->n_urut_awal ?>" autocomplete="off">
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="n_urut_akhir" name="n_urut_akhir" class="form-control input-sm" placeholder="24681751" value="<?= $data->n_urut_akhir ?>" autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;&nbsp;
                            <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                            <?php /* <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"><i class="ti-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button> */ ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script type="text/javascript">
    $(document).ready(function() {
        $('.select2').select2();
    })
</script>