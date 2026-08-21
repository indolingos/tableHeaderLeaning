<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-4">Kode Perusahaan</label>
                        <label class="col-md-4">Nama Perusahaan</label>
                        <label class="col-md-4">Alamat Perusahaan</label>
                        <div class="col-sm-4">
                            <input type="hidden" name="icompany" value="<?= $data->id ?>">
                            <input type="text" name="short" class="form-control" required="" onkeyup="gede(this); clearcode(this);" maxlength="5" value="<?= $data->short ?>">
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="ecompany" class="form-control" value="<?= $data->name ?>" onkeyup="clearname(this);" maxlength="50">
                        </div>
                        <div class="col-sm-4">
                            <textarea name="ecompanyaddress" class="form-control" onkeyup="clearname(this);" maxlength="50"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Tarif PPh</label>
                        <label class="col-md-6">Jenis PPh</label>
                        <div class="col-sm-6">
                            <input type="text" name="ntarif" class="form-control" required="" onkeyup="angkahungkul(this)" value="<?= $data->n_tarif ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                        </div>
                        <div class="col-sm-6">
                            <select name="idjenispph">
                                <?php foreach ($jenis_pph as $row) { ?>
                                    <option value="<?= $row->id ?>" <?= ($row->id == $data->id_jenis_pph) ? 'selected' : '' ?>><?= $row->e_jenis_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-3 col-sm-12">
                            <button type="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $(`select`).select2({
            width: '100%'
        });
    })
</script>