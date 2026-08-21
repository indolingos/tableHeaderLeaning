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
                    <div class="form-group row mb-2">
                        <label class="col-md-3">Perusahaan</label>
                        <label class="col-md-3">Kode / Bagian</label>
                        <label class="col-md-6">Jenis makloon</label>
                        <div class="col-sm-3">
                            <select name="id_company_tujuan" id="id_company_tujuan" class="form-control select2" disabled>
                                <option value="<?= $data->id_company_tujuan ?>" selected><?= $data->name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_bagian" id="id_bagian" class="form-control select2" disabled>
                                <option value="<?= $data->id_bagian ?>" selected><?= $data->i_bagian . ' / ' . $data->e_bagian_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea name="e_type_makloon_name" id="e_type_makloon_name" cols="30" rows="2" class="form-control" disabled><?= $data->e_type_makloon_name ?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-6">Supplier</label>
                        <label class="col-md-6"></label>
                        <div class="col-sm-6">
                            <select name="id_supplier" id="id_supplier" class="form-control select2" disabled>
                                <option value="<?= $data->id_supplier ?>" selected><?= $data->i_supplier . ' - ' . $data->e_supplier_name ?></option>
                            </select>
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