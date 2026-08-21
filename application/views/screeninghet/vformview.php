<style>
    /* Bikin modal lebar hampir full layar */
    .modal-dialog.modal-xl {
        width: 100%;
        max-width: 1400px;
    }

    div.dataTables_wrapper div.dataTables_filter {
        order: 2;
        margin-left: auto;
    }

    div.dataTables_wrapper div.dt-buttons {
        order: 3;
        margin-left: 10px;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>

                <input type="hidden" id="id" name="id" value="<?= $data->id ?>" readonly>

                <?php if ($data->id_customer_sps_license) { ?>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <input type="hidden" name="f_sps_license" id="f_sps_license" class="form-control input-sm" value="t" required>
                                <input type="checkbox" class="form-check-input form-check-input-primary" id="f_sps_license_toogle" checked disabled>&nbsp;&nbsp;
                                <label for="f_sps_license" id="f_sps_license_text" class="form-check-label text-primary mb-0">
                                    Pilih Dari Customer Lisensi
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="id_customer_sps_license">Nama Pelanggan : <span class="text-danger">*</span></label>
                                <select name="id_customer_sps_license" id="id_customer_sps_license" class="form-control input-sm" data-placeholder="Pilih Pelanggan" disabled>
                                    <option value="<?= $data->id_customer_sps_license ?>"><?= $data->text_customer_sps_license ?></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="e_customer_sps_name">Nama Customer SPS :</label>
                                <input type="text" id="e_customer_sps_name" class="form-control input-sm" value="<?= $data->e_customer_sps_name ?>" placeholder="Nama Customer SPS" required readonly>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label for="id_marketplace">Marketplace</label>
                                <input type="hidden" name="id_marketplace_value" id="id_marketplace_value" class="form-control input-sm" value="<?= $data->id_marketplace ?>" required>
                                <select id="id_marketplace" class="form-control input-sm" data-placeholder="Pilih Marketplace" disabled>
                                    <option value="<?= $data->id_marketplace ?>"><?= $data->text_marketplace ?></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="e_marketplace_name">Nama Marketplace</label>
                                <input type="text" name="e_marketplace_name" id="e_marketplace_name" class="form-control input-sm" value="<?= $data->e_marketplace_name ?>" placeholder="Nama Marketplace" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="e_etalase_name">Nama Etalase</label>
                                <input type="text" name="e_etalase_name" id="e_etalase_name" class="form-control input-sm" value="<?= $data->e_etalase_name ?>" placeholder="Nama Etalase" readonly>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <input type="hidden" name="f_sps_license" id="f_sps_license" class="form-control input-sm" value="f" required>
                                <input type="checkbox" class="form-check-input form-check-input-primary" id="f_sps_license_toogle" disabled>&nbsp;&nbsp;
                                <label for="f_sps_license" id="f_sps_license_text" class="form-check-label text-primary mb-0">
                                    Pilih Dari Customer Lisensi
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="id_customer_sps_license">Nama Pelanggan : <span class="text-danger">*</span></label>
                                <select name="id_customer_sps_license" id="id_customer_sps_license" class="form-control input-sm" data-placeholder="Pilih Pelanggan" disabled>
                                    <option value="<?= $data->id_customer_sps_license ?>"><?= $data->text_customer_sps_license ?></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="e_customer_sps_name">Nama Customer SPS :</label>
                                <input type="text" id="e_customer_sps_name" class="form-control input-sm" value="<?= $data->e_customer_sps_name ?>" placeholder="Nama Customer SPS" required readonly>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label for="id_marketplace">Marketplace</label>
                                <input type="hidden" name="id_marketplace_value" id="id_marketplace_value" class="form-control input-sm" value="<?= $data->id_marketplace ?>" required>
                                <select id="id_marketplace" class="form-control input-sm" data-placeholder="Pilih Marketplace" disabled>
                                    <option value="<?= $data->id_marketplace ?>"><?= $data->text_marketplace ?></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="e_marketplace_name">Nama Marketplace</label>
                                <input type="text" name="e_marketplace_name" id="e_marketplace_name" class="form-control input-sm" value="<?= $data->e_marketplace_name ?>" placeholder="Nama Marketplace" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="e_etalase_name">Nama Etalase</label>
                                <input type="text" name="e_etalase_name" id="e_etalase_name" class="form-control input-sm" value="<?= $data->e_etalase_name ?>" placeholder="Nama Etalase" readonly>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <div class="form-group">
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label for="e_etalase_link">Link Etalase</label>
                            <textarea class="form-control input-sm" name="e_etalase_link" id="e_etalase_link" placeholder="Link Etalase" readonly><?= $data->e_etalase_link ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="e_remark">Keterangan</label>
                            <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan" readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-6">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/view/' . $data->id), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                    <div class="row">
                        <div class="col-md-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-md-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                    </form>
                </div>

                <table id="tabledata" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="12%">User Login</th>
                            <th width="10%">Tanggal</th>
                            <th width="20%">Nama HET</th>
                            <th width="8%">Harga HET</th>
                            <th width="9%">Harga Etalase</th>
                            <th width="10%">Status HET</th>
                            <th width="17%">Keterangan</th>
                            <th width="9%">Bukti File</th>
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
        showCalendar2('.date');
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/dataview/<?= $dfrom . '/' . $dto . '/' . $data->id; ?>');

        $("#id_customer_sps_license").select2();
        $("#id_marketplace").select2();
    });
</script>