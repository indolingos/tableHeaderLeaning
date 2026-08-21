<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <input type="hidden" id="id" name="id" value="<?= $data->id ?>" readonly>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Kode Pola Pembayaran</label>
                        <label class="col-md-6">Nama Pola Pembayaran</label>
                        <div class="col-sm-6">
                            <input type="text" name="i_pola_pembayaran" id="i_pola_pembayaran" class="form-control input-sm" autocomplete="off" required placeholder="Standar 2 Digit" minlength="2" maxlength="8" onkeyup="gede(this);" value="<?= $data->i_pola_pembayaran ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="e_pola_pembayaran_name" id="e_pola_pembayaran_name" class="form-control input-sm" maxlength="255" onkeyup="gede(this);" placeholder="contoh: Transfer/Tunai/cek / Giro" value="<?= $data->e_pola_pembayaran_name ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $(".select2").select2();
    });
</script>