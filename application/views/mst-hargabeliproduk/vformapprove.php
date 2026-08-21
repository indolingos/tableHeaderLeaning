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
                    <input type="hidden" name="id" value="<?= $data->id; ?>" readonly>
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Berlaku</label>
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">Kode Barang</label>
                        <label class="col-md-3">Nama Barang</label>
                        <div class="col-sm-3">
                            <input type="text" name="dberlaku" id="dberlaku" class="form-control input-sm" readonly value="<?= $data->d_berlaku; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="i_supplier" value="<?= $data->i_supplier; ?>" readonly>
                            <input type="text" name="e_supplier_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_supplier_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_product_base" id="i_product_base" class="form-control input-sm" required="" value="<?= $data->i_product_base; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_product_base_name" id="e_product_base_name" class="form-control input-sm" required="" value="<?= $data->e_product_basename; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Warna</label>
                        <label class="col-md-3">Size</label>
                        <label class="col-md-3">Kategori Barang</label>
                        <label class="col-md-3">Sub Kategori Barang</label>
                        <div class="col-sm-3">
                            <input type="text" name="e_color_name" id="e_color_name" class="form-control input-sm" readonly value="<?= $data->e_color_name ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_size_name" id="e_size_name" class="form-control input-sm" readonly value="<?= $data->e_size_name ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="i_kode_kelompok" name="i_kode_kelompok" value="<?= $data->i_kode_kelompok; ?>" readonly>
                            <input type="text" name="e_nama_kelompok" name="e_nama_kelompok" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_nama_kelompok; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="i_type_code" id="i_type_code" value="<?= $data->i_type_code; ?>" readonly>
                            <input type="text" name="e_type_name" id="e_type_name" class="form-control input-sm" required="" maxlength="30" onkeyup="gede(this)" value="<?= $data->e_type_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Include PPN</label>
                        <label class="col-md-3">Min Order</label>
                        <label class="col-md-3">Harga Exclude</label>
                        <label class="col-md-3">Satuan Pembelian</label>
                        <div class="col-sm-3">
                            <?php $f_ppn = 'Tidak';
                            if ($data->f_ppn == 't') {
                                $f_ppn = 'Ya';
                            }
                            ?>
                            <input type="text" name="f_ppn" id="f_ppn" class="form-control input-sm" required="" value="<?= $f_ppn; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="n_order" id="n_order" class="form-control input-sm" required="" value="<?= $data->n_order; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="v_price" id="v_price" class="form-control input-sm text-right" required="" value="<?= formatRoundOrInt($data->v_price); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="i_satuan_konversi" id="i_satuan_konversi" required="" value="<?= $data->i_satuan_konversi; ?>" readonly>
                            <input type="text" name="e_satuan_name" id="e_satuan_name" class="form-control input-sm" required="" value="<?= $data->e_satuan_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kode Material Supplier</label>
                        <label class="col-md-9">Tanggal Akhir</label>
                        <div class="col-sm-3">
                            <input type="text" readonly name="i_product_base_supplier" id="i_product_base_supplier" class="form-control input-sm" required="" value="<?= $data->i_product_base_supplier; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="dberlaku" id="dberlaku" class="form-control input-sm" readonly value="<?= $data->d_berlaku; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick='show("<?= $folder; ?>/cform/","#main")'><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm mr-2" onclick="statuschange('<?= $folder ?>','<?= $data->id; ?>','3','','');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm mr-2" onclick="statuschange('<?= $folder ?>', '<?= $data->id; ?>','4','','');"> <i class="fa fa-times mr-2"></i>Reject</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder ?>', '<?= $data->id; ?>','6','','');"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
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