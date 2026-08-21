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
                <input type="hidden" name="id" id="id" value="<?= $id ?>">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Berlaku</label>
                        <label class="col-md-3">Customer (ERP)</label>
                        <label class="col-md-3">Kode Makloon</label>
                        <label class="col-md-3">Jenis Makloon</label>
                        <div class="col-sm-3">
                            <input type="text" name="d_berlaku" id="d_berlaku" class="form-control input-sm" readonly value="<?= date('d-m-Y', strtotime($data->d_berlaku)) ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_customer_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_customer_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_type_makloon" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->i_type_makloon; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_type_makloon_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_type_makloon_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kode Jasa</label>
                        <label class="col-md-3">Nama Jasa</label>
                        <label class="col-md-3">Harga</label>
                        <label class="col-md-3">Tanggal Akhir</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_kode_jasa" id="i_kode_jasa" class="form-control input-sm" required="" value="<?= $data->i_kode_jasa; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_nama_jasa" id="e_nama_jasa" class="form-control input-sm" required="" value="<?= $data->e_nama_jasa; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="v_price" id="v_price" class="form-control input-sm" required="" value="<?= number_format($data->v_price, 2, ".", ",") ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <?php $d_akhir = '-';
                            if ($data->d_akhir != null && $data->d_akhir != '') {
                                $d_akhir = date('d-m-Y', strtotime($data->d_akhir));
                            }
                            ?>
                            <input type="text" name="d_akhir" id="d_akhir" class="form-control input-sm" required="" value="<?= $d_akhir ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Nama Produk</label>
                        <div class="col-sm-12">
                            <input type="text" name="e_product" id="e_product" class="form-control input-sm" required="" value="<?= $data->e_product; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block mr-2" onclick='show("<?= $folder; ?>/cform/","#main")'><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block mr-2" onclick="statuschange('<?= $folder ?>','<?= $id; ?>','3','','');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block mr-2" onclick="statuschange('<?= $folder ?>', '<?= $id; ?>','4','','');"> <i class="fa fa-times mr-2"></i>Reject</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-success btn-block" onclick="statuschange('<?= $folder ?>', '<?= $id; ?>','6','','');"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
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