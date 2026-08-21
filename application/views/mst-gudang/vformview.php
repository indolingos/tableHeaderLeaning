<style>
    .big-check {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: #007bff;
    }

    .big-check:hover {
        filter: brightness(1.1);
    }
</style>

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
                        <label class="col-md-3">Kode Unit</label>
                        <label class="col-md-3">Nama Unit Kerja</label>
                        <label class="col-md-3">Lokasi</label>
                        <label class="col-md-3">Bagian</label>

                        <div class="col-sm-3">
                            <input type="text" readonly name="ikode" id="ikode" class="form-control input-sm" value="<?= $data->i_bagian; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="enama" id="enama" class="form-control input-sm" readonly value="<?= $data->e_bagian_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input readonly type="text" class="form-control input-sm" value="<?= $isi->e_lokasi_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input readonly type="text" name="jenis_bagian" id="jenis_bagian" class="form-control input-sm" value="<?= $isi->e_departement_name; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Sub Bagian</label>
                        <label class="col-md-3">Kategori Barang</label>
                        <label class="col-md-3">Internal/Eksternal</label>
                        <label class="col-md-3">Jenis Bagian</label>
                        <div class="col-sm-3">
                            <select name="ijenis" id="ijenis" required="" disabled class="form-control select2">
                                <option value="<?= $jenisgudang['i_type']; ?>"><?= $jenisgudang['e_type_name']; ?></option>
                            </select>
                            <input type="hidden" name="itype" id="itype">
                        </div>
                        <div class="col-sm-3">
                            <select name="ikelompok[]" id="ikelompok" disabled multiple="multiple" class="form-control select2">
                                <?php if ($detail) {
                                    foreach ($detail as $kuy) { ?>
                                        <option value="<?= $kuy->i_kode_kelompok; ?>" selected><?= $kuy->e_nama_kelompok; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="inter_exter" id="inter_exter" disabled class="form-control input-sm select2">
                                <?php if ($jahit->num_rows() > 0) {
                                    foreach ($jahit->result() as $key) { ?>
                                        <?php $selected = ($key->id == $data->id_kategori_jahit) ? 'selected' : ''; ?>
                                        <option value="<?= $key->id; ?>" <?= $selected ?>><?= $key->e_nama_kategori; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" readonly name="jenis_bagian" id="jenis_bagian" class="form-control input-sm" maxlength="20" onkeyup="gede(this); clearname(this);" placeholder="Maksimal 15 Karakter" value="<?= $data->e_jenis_bagian; ?>">
                        </div>
                    </div>
                    <?php if ($data->i_type == '04') { ?>
                        <div class="form-group row areatea">
                            <div class="col-md-6">
                                <label>Area</label>
                                <select name="iarea[]" id="iarea" disabled multiple="multiple" class="form-control select2">
                                    <?php if ($detailarea) {
                                        foreach ($detailarea as $kuy) { ?>
                                            <option value="<?= $kuy->id_area ?>" selected><?= $kuy->e_area ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="f_pameran">Pameran</label> <br>
                                <input type="checkbox" class="big-check" disabled name="f_pameran" id="f_pameran" <?= $data->f_pameran == 't' ? 'checked' : '' ?> value="<?= $data->f_pameran ?>">
                            </div>
                            <div class="col-md-3">
                                <label for="f_pusat">Pusat</label> <br>
                                <input type="checkbox" class="big-check" disabled name="f_pusat" id="f_pusat" <?= $data->f_pusat == 't' ? 'checked' : '' ?> value="<?= $data->f_pusat ?>">
                                <span class="notepusat" hidden="true"><b> * Pusat Sudah Ada!</b></span>
                            </div>
                        </div>
                    <?php } ?>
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