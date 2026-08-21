<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Berlaku</label>
                        <label class="col-md-3">Tanggal Akhir</label>
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">Jenis Makloon</label>
                        <div class="col-sm-3">
                            <input type="text" name="d_berlaku" id="d_berlaku" class="form-control input-sm" readonly value="<?= date('d-m-Y', strtotime($data->d_berlaku)) ?>">
                        </div>
                        <div class="col-sm-3">
                            <?php $d_akhir = '-';
                            if ($data->d_akhir != null && $data->d_akhir != '') {
                                $d_akhir = date('d-m-Y', strtotime($data->d_akhir));
                            }
                            ?>
                            <input type="text" name="d_akhir" id="d_akhir" class="form-control input-sm" readonly value="<?= $d_akhir ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_supplier_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_supplier_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_type_makloon_name" class="form-control input-sm" required="" value="<?= $data->e_type_makloon_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kode Material</label>
                        <label class="col-md-3">Nama Barang</label>
                        <label class="col-md-3">Harga</label>
                        <label class="col-md-3">Satuan</label>
                        <div class="col-sm-3">
                            <input type="text" name="kodebrg" id="kodebrg" class="form-control input-sm" required="" value="<?= $data->i_material; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="namabrg" id="namabrg" class="form-control input-sm" required="" value="<?= $data->e_material_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="v_price" id="v_price" class="form-control input-sm" required="" value="<?= number_format($data->v_price, 2, ".", ",") ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_satuan_code" id="i_satuan_code" class="form-control input-sm" required="" value="<?= $data->e_satuan_name ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Cones</label>
                        <label class="col-md-3">Min Order (Cones)</label>
                        <label class="col-md-3">Harga (Cones)</label>
                        <label class="col-md-3"></label>
                        <div class="col-sm-3">
                            <div class="form-check" style="margin-bottom:unset; text-align: left;">
                                <input type="checkbox" class="form-check-input" id="cb" name="item[f_cones]" style="width: 2rem; height: 2rem;" readonly <?= ($data->f_cones == 't') ? 'checked' : '' ?> disabled>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" id="n_min_cones_order" name="item[n_min_cones_order]" value="<?= number_format($data->n_min_cones_order, 0) ?>" placeholder="0" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" id="v_cones_price" name="item[v_cones_price]" value="<?= number_format($data->v_cones_price, 0) ?>" placeholder="0" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2" onclick='show("<?= $folder; ?>/cform/","#main")'><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            <button type="button" class="btn btn-warning btn-rounded btn-sm mr-2" onclick="statuschange('<?= $folder ?>','<?= $data->id; ?>','3','','');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                            <button type="button" class="btn btn-danger btn-rounded btn-sm mr-2" onclick="statuschange('<?= $folder ?>', '<?= $data->id; ?>','4','','');"> <i class="fa fa-times mr-2"></i>Reject</button>
                            <button type="button" class="btn btn-success btn-rounded btn-sm" onclick="statuschange('<?= $folder ?>', '<?= $data->id; ?>','6','','');"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
            showCalendar('.date');
        });
    </script>